<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_ditolak_bila_jumlah_melebihi_stok(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 2, 'price' => 25_000]);
        CartItem::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 3,
        ]);

        $response = $this->actingAs($user)->post(route('checkout.store'), [
            'shipping_address' => 'Jl. Uji Stok No. 1, Kota Uji',
        ]);

        $response->assertSessionHasErrors('cart');
        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(2, $product->fresh()->stock);
    }

    public function test_checkout_mengurangi_stok_dan_menghitung_total_di_backend(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 5, 'price' => 25_000]);
        CartItem::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $response = $this->actingAs($user)->post(route('checkout.store'), [
            'shipping_address' => 'Jl. Uji Total No. 2, Kota Uji',
        ]);

        $response->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame(50_000, $order->total_price);
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertSame(25_000, $order->items()->first()->price_at_purchase);
    }

    public function test_manipulasi_harga_dan_total_lewat_request_diabaikan(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 5, 'price' => 25_000]);
        CartItem::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        // Payload menyusupkan harga & total palsu; backend wajib mengabaikannya.
        $this->actingAs($user)->post(route('checkout.store'), [
            'shipping_address' => 'Jl. Uji Manipulasi No. 3, Kota Uji',
            'total_price' => 1,
            'price' => 1,
            'items' => [['product_id' => $product->id, 'price' => 1, 'quantity' => 2]],
        ])->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame(50_000, $order->total_price);
        $this->assertSame(25_000, $order->items()->first()->price_at_purchase);
        $this->assertSame(2, $order->items()->first()->quantity);
    }

    public function test_harga_diambil_dari_database_bukan_dari_keranjang(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 5, 'price' => 10_000]);
        CartItem::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        // Harga berubah setelah masuk keranjang: backend harus memakai harga terbaru di DB.
        $product->update(['price' => 30_000]);

        $this->actingAs($user)->post(route('checkout.store'), [
            'shipping_address' => 'Jl. Uji Harga No. 4, Kota Uji',
        ])->assertRedirect();

        $this->assertSame(30_000, Order::firstOrFail()->total_price);
    }

    public function test_update_quantity_melebihi_stok_ditolak(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 2]);
        $cartItem = CartItem::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)->patch(route('cart.update', $cartItem), [
            'quantity' => 999,
        ])->assertSessionHas('error');

        $this->assertSame(1, $cartItem->fresh()->quantity);
    }

    public function test_quantity_negatif_ditolak_validasi(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 5]);
        $cartItem = CartItem::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)->patch(route('cart.update', $cartItem), [
            'quantity' => -5,
        ])->assertSessionHasErrors('quantity');

        $this->assertSame(1, $cartItem->fresh()->quantity);
    }
}

<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelanggan_tidak_bisa_melihat_pesanan_pelanggan_lain(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other)
            ->get(route('orders.show', $order))
            ->assertForbidden();
    }

    public function test_pelanggan_tidak_bisa_membayar_pesanan_pelanggan_lain(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other)
            ->post(route('orders.simulatePay', $order), ['payment_method' => 'E-Wallet Simulasi'])
            ->assertForbidden();

        $this->assertSame(Order::PAYMENT_UNPAID, $order->fresh()->payment_status);
    }

    public function test_pelanggan_tidak_bisa_membatalkan_pesanan_pelanggan_lain(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other)
            ->post(route('orders.cancel', $order))
            ->assertForbidden();

        $this->assertSame(Order::STATUS_PENDING_PAYMENT, $order->fresh()->status);
    }

    public function test_pelanggan_tidak_bisa_mengubah_keranjang_pelanggan_lain(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $cartItem = CartItem::factory()->create([
            'user_id' => $owner->id,
            'product_id' => Product::factory(),
            'quantity' => 1,
        ]);

        $this->actingAs($other)
            ->patch(route('cart.update', $cartItem), ['quantity' => 2])
            ->assertForbidden();
    }

    public function test_pelanggan_ditolak_mengakses_halaman_admin(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.products.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.reports.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.logs.index'))->assertForbidden();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $order = Order::factory()->create();

        $this->get(route('orders.show', $order))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }
}

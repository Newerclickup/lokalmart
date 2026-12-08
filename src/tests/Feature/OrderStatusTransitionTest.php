<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderStatusTransitionTest extends TestCase
{
    use RefreshDatabase;

    public function test_transisi_status_tidak_valid_ditolak_422(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create(['status' => Order::STATUS_PENDING_PAYMENT]);

        // pending_payment tidak boleh langsung ke completed/shipped/processing.
        foreach ([Order::STATUS_COMPLETED, Order::STATUS_SHIPPED, Order::STATUS_PROCESSING] as $target) {
            $this->actingAs($admin)
                ->patch(route('admin.orders.updateStatus', $order), ['status' => $target])
                ->assertStatus(422);

            $this->assertSame(Order::STATUS_PENDING_PAYMENT, $order->fresh()->status);
        }
    }

    public function test_transisi_status_tidak_dikenal_ditolak_validasi(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create(['status' => Order::STATUS_PENDING_PAYMENT]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.updateStatus', $order), ['status' => 'status_ngawur'])
            ->assertSessionHasErrors('status');

        $this->assertSame(Order::STATUS_PENDING_PAYMENT, $order->fresh()->status);
    }

    public function test_transisi_valid_dari_pending_ke_cancelled_mengembalikan_stok(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['stock' => 0]);
        $order = Order::factory()->create(['status' => Order::STATUS_PENDING_PAYMENT]);
        $order->items()->create([
            'product_id' => $product->id,
            'quantity' => 3,
            'price_at_purchase' => $product->price,
            'subtotal' => $product->price * 3,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.updateStatus', $order), ['status' => Order::STATUS_CANCELLED])
            ->assertRedirect();

        $this->assertSame(Order::STATUS_CANCELLED, $order->fresh()->status);
        $this->assertSame(3, $product->fresh()->stock);
    }

    public function test_transisi_valid_processing_ke_shipped(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->paid()->create(['status' => Order::STATUS_PROCESSING]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.updateStatus', $order), ['status' => Order::STATUS_SHIPPED])
            ->assertRedirect();

        $this->assertSame(Order::STATUS_SHIPPED, $order->fresh()->status);
    }
}

<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'order_code' => 'LM-' . now()->format('Ymd') . '-' . strtoupper(fake()->bothify('????')),
            'user_id' => User::factory(),
            'total_price' => fake()->numberBetween(20_000, 500_000),
            'status' => Order::STATUS_PENDING_PAYMENT,
            'payment_status' => Order::PAYMENT_UNPAID,
            'shipping_address' => fake()->address(),
        ];
    }

    public function paid(): static
    {
        return $this->state(fn () => [
            'status' => Order::STATUS_PROCESSING,
            'payment_status' => Order::PAYMENT_PAID_SIMULATED,
            'paid_at' => now(),
        ]);
    }
}

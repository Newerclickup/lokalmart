<?php

namespace App\Services;

use App\Models\Order;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function createSnapToken(Order $order): string
    {
        $params = [
            'transaction_details' => [
                'order_id' => $order->order_code,
                'gross_amount' => $order->total_price,
            ],
            'customer_details' => [
                'first_name' => $order->user->name,
                'email' => $order->user->email,
                'phone' => $order->user->phone ?? '08123456789', // ponytail: fallback phone
                'shipping_address' => [
                    'address' => $order->shipping_address,
                ],
            ],
            'item_details' => $order->items->map(fn($item) => [
                'id' => $item->product_id,
                'price' => $item->price_at_purchase,
                'quantity' => $item->quantity,
                'name' => $item->product->name ?? 'Produk',
            ])->toArray(),
        ];

        return Snap::getSnapToken($params);
    }
}

<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    /**
     * Proses checkout keranjang belanja menjadi pesanan dalam transaksi atomik.
     *
     * @throws ValidationException
     */
    public function placeOrder(User $user, string $shippingAddress): Order
    {
        return DB::transaction(function () use ($user, $shippingAddress): Order {
            $cartItems = CartItem::where('user_id', $user->id)
                ->orderBy('product_id')
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang belanja Anda masih kosong.',
                ]);
            }

            $productIds = $cartItems->pluck('product_id')->all();

            // Kunci baris produk secara berurutan untuk mencegah race condition & deadlock
            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $totalPrice = 0;
            $preparedItems = [];

            foreach ($cartItems as $cartItem) {
                /** @var Product|null $product */
                $product = $products->get($cartItem->product_id);

                if (! $product) {
                    throw ValidationException::withMessages([
                        'cart' => 'Salah satu produk di keranjang sudah tidak tersedia.',
                    ]);
                }

                if ($cartItem->quantity < 1) {
                    throw ValidationException::withMessages([
                        'cart' => "Jumlah untuk produk \"{$product->name}\" tidak valid.",
                    ]);
                }

                if ($product->stock < $cartItem->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok produk \"{$product->name}\" tidak mencukupi. Tersisa {$product->stock} unit.",
                    ]);
                }

                // Hitung ulang subtotal dan total di sisi server dari harga database
                $priceAtPurchase = (int) $product->price;
                $subtotal = $priceAtPurchase * (int) $cartItem->quantity;
                $totalPrice += $subtotal;

                $preparedItems[] = [
                    'product' => $product,
                    'quantity' => (int) $cartItem->quantity,
                    'price_at_purchase' => $priceAtPurchase,
                    'subtotal' => $subtotal,
                ];
            }

            $order = Order::create([
                'order_code' => $this->generateUniqueOrderCode(),
                'user_id' => $user->id,
                'total_price' => $totalPrice,
                'status' => Order::STATUS_PENDING_PAYMENT,
                'payment_status' => Order::PAYMENT_UNPAID,
                'shipping_address' => trim($shippingAddress),
            ]);

            foreach ($preparedItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'price_at_purchase' => $item['price_at_purchase'],
                    'subtotal' => $item['subtotal'],
                ]);

                // Kurangi stok saat order dibuat; pakai update() agar observer log stok tercatat
                $item['product']->update(['stock' => $item['product']->stock - $item['quantity']]);
            }

            CartItem::where('user_id', $user->id)->delete();

            return $order;
        });
    }

    private function generateUniqueOrderCode(): string
    {
        do {
            $code = 'LM-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (Order::where('order_code', $code)->exists());

        return $code;
    }
}

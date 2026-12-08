<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;

class OrderStatusService
{
    public const SIMULATION_METHODS = [
        'Transfer Bank VA Simulasi',
        'E-Wallet Simulasi',
        'QRIS Simulasi',
    ];

    /**
     * Daftar status tujuan yang dapat dipilih oleh Admin sesuai state machine.
     */
    public function allowedAdminTransitions(string $currentStatus): array
    {
        return match ($currentStatus) {
            Order::STATUS_PENDING_PAYMENT => [Order::STATUS_CANCELLED],
            Order::STATUS_PROCESSING => [Order::STATUS_SHIPPED, Order::STATUS_CANCELLED],
            Order::STATUS_SHIPPED => [Order::STATUS_COMPLETED],
            default => [],
        };
    }

    /**
     * Simulasi pembayaran oleh pelanggan pemilik pesanan (pending_payment -> processing).
     */
    public function simulatePayment(Order $order, User $actor, string $method): Order
    {
        if ($order->user_id !== $actor->id) {
            abort(403, 'Anda tidak berhak mengakses atau membayar pesanan ini.');
        }

        if (! in_array($method, self::SIMULATION_METHODS, true)) {
            throw new HttpException(422, 'Metode simulasi pembayaran tidak valid.');
        }

        return DB::transaction(function () use ($order, $method): Order {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($lockedOrder->status !== Order::STATUS_PENDING_PAYMENT || $lockedOrder->payment_status !== Order::PAYMENT_UNPAID) {
                throw new HttpException(422, 'Transisi tidak valid: hanya pesanan dengan status Menunggu Pembayaran yang dapat dibayar.');
            }

            $lockedOrder->update([
                'status' => Order::STATUS_PROCESSING,
                'payment_status' => Order::PAYMENT_PAID_SIMULATED,
                'payment_method_simulation' => $method,
                'paid_at' => now(),
            ]);

            return $lockedOrder->fresh();
        });
    }

    /**
     * Pembatalan pesanan oleh pelanggan pemilik pesanan (hanya dari pending_payment).
     */
    public function cancelByCustomer(Order $order, User $actor): Order
    {
        if ($order->user_id !== $actor->id) {
            abort(403, 'Anda tidak berhak membatalkan pesanan milik pengguna lain.');
        }

        return DB::transaction(function () use ($order): Order {
            $lockedOrder = Order::with('items')->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($lockedOrder->status !== Order::STATUS_PENDING_PAYMENT) {
                throw new HttpException(422, 'Pesanan tidak dapat dibatalkan karena statusnya bukan Menunggu Pembayaran.');
            }

            return $this->performCancellation($lockedOrder);
        });
    }

    /**
     * Pembaruan status pesanan oleh Admin Toko sesuai aturan state machine.
     */
    public function transitionByAdmin(Order $order, User $actor, string $targetStatus): Order
    {
        if (! $actor->isAdmin()) {
            abort(403, 'Hanya Administrator Toko yang dapat mengubah status pesanan.');
        }

        return DB::transaction(function () use ($order, $targetStatus): Order {
            $lockedOrder = Order::with('items')->whereKey($order->id)->lockForUpdate()->firstOrFail();

            $allowed = $this->allowedAdminTransitions($lockedOrder->status);
            if (! in_array($targetStatus, $allowed, true)) {
                throw new HttpException(
                    422,
                    "Transisi status dari \"{$lockedOrder->status_label}\" ke \"" . (Order::statusLabels()[$targetStatus] ?? $targetStatus) . '" tidak diizinkan.'
                );
            }

            if ($targetStatus === Order::STATUS_CANCELLED) {
                return $this->performCancellation($lockedOrder);
            }

            $lockedOrder->update([
                'status' => $targetStatus,
            ]);

            return $lockedOrder->fresh();
        });
    }

    /**
     * Batalkan pesanan dan kembalikan stok produk secara atomik.
     */
    private function performCancellation(Order $lockedOrder): Order
    {
        if ($lockedOrder->status === Order::STATUS_CANCELLED) {
            throw new HttpException(422, 'Pesanan ini sudah berstatus Dibatalkan.');
        }

        $productIds = $lockedOrder->items->pluck('product_id')->unique()->sort()->values()->all();
        $products = Product::whereIn('id', $productIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($lockedOrder->items as $item) {
            if ($product = $products->get($item->product_id)) {
                $product->update(['stock' => $product->stock + $item->quantity]);
            }
        }

        $lockedOrder->update([
            'status' => Order::STATUS_CANCELLED,
            'payment_status' => Order::PAYMENT_CANCELLED,
        ]);

        return $lockedOrder->fresh();
    }
}

<?php

/**
 * Smoke check aktivitas log (observers). Jalankan: php tests/smoke.php
 * Aman: semua perubahan dibungkus transaksi lalu di-rollback.
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

function check(bool $ok, string $message): void
{
    if (! $ok) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
    echo "ok: {$message}\n";
}

DB::beginTransaction();

try {
    $product = Product::first();
    check($product !== null, 'ada produk untuk diuji');

    $before = (int) $product->stock;
    $product->update(['stock' => $before + 5]);

    $log = ActivityLog::where('subject_type', Product::class)
        ->where('subject_id', $product->id)
        ->latest()
        ->first();

    check($log !== null, 'log perubahan stok tercatat');
    check($log->action === 'stock_updated', 'aksi log = stock_updated');
    check((int) $log->old_value === $before && (int) $log->new_value === $before + 5, 'nilai lama/baru stok benar');

    $user = User::first();
    $order = Order::create([
        'order_code' => 'SMOKE-' . uniqid(),
        'user_id' => $user->id,
        'total_price' => 10000,
        'status' => Order::STATUS_PENDING_PAYMENT,
        'payment_status' => Order::PAYMENT_UNPAID,
        'shipping_address' => 'Jl Smoke No 1, Kota Smoke',
    ]);
    $order->update(['status' => Order::STATUS_PROCESSING]);

    $orderLog = ActivityLog::where('subject_type', Order::class)
        ->where('subject_id', $order->id)
        ->latest()
        ->first();

    check($orderLog !== null, 'log perubahan status pesanan tercatat');
    check($orderLog->old_value === Order::STATUS_PENDING_PAYMENT && $orderLog->new_value === Order::STATUS_PROCESSING, 'nilai lama/baru status benar');

    echo "SEMUA OK\n";
} finally {
    DB::rollBack();
}


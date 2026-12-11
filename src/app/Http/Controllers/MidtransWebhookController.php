<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Notification;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request): JsonResponse
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production', false);

        try {
            $notification = new Notification();

            $orderCode = $notification->order_id;
            $transactionStatus = $notification->transaction_status;
            $fraudStatus = $notification->fraud_status ?? 'accept';
            $paymentType = $notification->payment_type;
            $transactionId = $notification->transaction_id;

            $order = Order::where('order_code', $orderCode)->first();

            if (!$order) {
                Log::warning("Midtrans webhook: order not found", ['order_code' => $orderCode]);
                return response()->json(['status' => 'error', 'message' => 'Order not found'], 404);
            }

            DB::transaction(function () use ($order, $transactionStatus, $fraudStatus, $paymentType, $transactionId) {
                if ($transactionStatus == 'capture' || $transactionStatus == 'settlement') {
                    if ($fraudStatus == 'accept') {
                        $order->update([
                            'payment_status' => 'paid',
                            'status' => Order::STATUS_PROCESSING,
                            'payment_method' => $paymentType,
                            'midtrans_transaction_id' => $transactionId,
                            'paid_at' => now(),
                        ]);
                    }
                } elseif ($transactionStatus == 'pending') {
                    // Tunggu pembayaran
                } elseif ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
                    $order->update([
                        'payment_status' => 'cancelled',
                        'status' => Order::STATUS_CANCELLED,
                    ]);
                    // ponytail: stok dikembalikan via observer atau manual restore logic
                }
            });

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            Log::error('Midtrans webhook error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}

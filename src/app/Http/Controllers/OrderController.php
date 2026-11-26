<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('orders.index', [
            'orders' => $orders,
        ]);
    }

    public function show(Order $order): View
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak melihat detail pesanan pengguna lain.');
        }

        $order->load('items.product');

        return view('orders.show', [
            'order' => $order,
        ]);
    }

    public function payment(Order $order): View|RedirectResponse
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengakses halaman pembayaran pesanan ini.');
        }

        if ($order->status !== Order::STATUS_PENDING_PAYMENT) {
            return redirect()->route('orders.show', $order)
                ->with('info', 'Pesanan ini tidak lagi berada pada tahap Menunggu Pembayaran.');
        }

        $order->load('items.product');

        return view('orders.payment', [
            'order' => $order,
            'methods' => OrderStatusService::SIMULATION_METHODS,
        ]);
    }

    public function simulatePay(Request $request, Order $order, OrderStatusService $orderStatusService): RedirectResponse
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak melakukan pembayaran untuk pesanan pengguna lain.');
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'string', 'in:' . implode(',', OrderStatusService::SIMULATION_METHODS)],
        ], [
            'payment_method.required' => 'Silakan pilih metode simulasi pembayaran.',
            'payment_method.in' => 'Metode simulasi pembayaran yang dipilih tidak valid.',
        ]);

        $updatedOrder = $orderStatusService->simulatePayment($order, $request->user(), $validated['payment_method']);

        return redirect()->route('orders.show', $updatedOrder)
            ->with('success', 'Simulasi pembayaran berhasil! Pesanan Anda kini sedang diproses oleh toko.');
    }

    public function cancel(Request $request, Order $order, OrderStatusService $orderStatusService): RedirectResponse
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak membatalkan pesanan milik pengguna lain.');
        }

        $updatedOrder = $orderStatusService->cancelByCustomer($order, $request->user());

        return redirect()->route('orders.show', $updatedOrder)
            ->with('success', 'Pesanan berhasil dibatalkan dan stok produk telah dikembalikan.');
    }
}

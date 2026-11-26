<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with('user')->withCount('items');

        if ($status = $request->input('status')) {
            if (array_key_exists($status, Order::statusLabels())) {
                $query->where('status', $status);
            }
        }

        if ($search = trim((string) $request->input('q', ''))) {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('order_code', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $query->latest()->paginate(12)->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statusLabels' => Order::statusLabels(),
            'activeStatus' => $status,
        ]);
    }

    public function show(Order $order, OrderStatusService $orderStatusService): View
    {
        $order->load(['user', 'items.product']);

        $allowedTransitions = $orderStatusService->allowedAdminTransitions($order->status);

        return view('admin.orders.show', [
            'order' => $order,
            'allowedTransitions' => $allowedTransitions,
            'statusLabels' => Order::statusLabels(),
        ]);
    }

    public function updateStatus(
        Request $request,
        Order $order,
        OrderStatusService $orderStatusService
    ): RedirectResponse {
        $validStatuses = implode(',', array_keys(Order::statusLabels()));

        $validated = $request->validate([
            'status' => ['required', 'string', "in:{$validStatuses}"],
        ], [
            'status.required' => 'Status tujuan wajib dipilih.',
            'status.in' => 'Status pesanan tidak valid.',
        ]);

        $updatedOrder = $orderStatusService->transitionByAdmin($order, $request->user(), $validated['status']);

        return redirect()->route('admin.orders.show', $updatedOrder)
            ->with('success', "Status pesanan {$updatedOrder->order_code} berhasil diubah menjadi \"{$updatedOrder->status_label}\".");
    }
}

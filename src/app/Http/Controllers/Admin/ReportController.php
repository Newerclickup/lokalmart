<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ], [
            'dari.date' => 'Format tanggal awal tidak valid.',
            'sampai.date' => 'Format tanggal akhir tidak valid.',
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
        ]);

        $fromDate = isset($validated['dari'])
            ? Carbon::parse($validated['dari'])->startOfDay()
            : now()->startOfMonth()->startOfDay();

        $toDate = isset($validated['sampai'])
            ? Carbon::parse($validated['sampai'])->endOfDay()
            : now()->endOfDay();

        $baseQuery = Order::query()
            ->where('payment_status', Order::PAYMENT_PAID_SIMULATED)
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->whereBetween('created_at', [$fromDate, $toDate]);

        $totalTransactions = (clone $baseQuery)->count();
        $totalRevenue = (int) (clone $baseQuery)->sum('total_price');

        $topProducts = OrderItem::query()
            ->select(
                'order_items.product_id',
                DB::raw('SUM(order_items.quantity) as total_qty'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.payment_status', Order::PAYMENT_PAID_SIMULATED)
            ->where('orders.status', '!=', Order::STATUS_CANCELLED)
            ->whereBetween('orders.created_at', [$fromDate, $toDate])
            ->groupBy('order_items.product_id')
            ->orderByDesc('total_qty')
            ->with('product.category')
            ->take(10)
            ->get();

        $orders = (clone $baseQuery)
            ->with('user')
            ->withCount('items')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.reports.index', [
            'fromDate' => $fromDate->toDateString(),
            'toDate' => $toDate->toDateString(),
            'totalTransactions' => $totalTransactions,
            'totalRevenue' => $totalRevenue,
            'topProducts' => $topProducts,
            'orders' => $orders,
        ]);
    }
}

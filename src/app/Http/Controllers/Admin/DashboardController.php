<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProducts = Product::count();
        $lowStockProducts = Product::with('category')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->get();

        $totalOrders = Order::count();
        $pendingOrdersCount = Order::where('status', Order::STATUS_PENDING_PAYMENT)->count();
        $processingOrdersCount = Order::where('status', Order::STATUS_PROCESSING)->count();

        // Omzet hanya dihitung dari pesanan dengan pembayaran paid_simulated dan status bukan cancelled
        $totalRevenue = (int) Order::where('payment_status', Order::PAYMENT_PAID_SIMULATED)
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->sum('total_price');

        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'totalProducts' => $totalProducts,
            'lowStockProducts' => $lowStockProducts,
            'totalOrders' => $totalOrders,
            'pendingOrdersCount' => $pendingOrdersCount,
            'processingOrdersCount' => $processingOrdersCount,
            'totalRevenue' => $totalRevenue,
            'recentOrders' => $recentOrders,
        ]);
    }
}

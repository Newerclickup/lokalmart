<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $this->validateFilters($request);

        [$fromDate, $toDate] = $this->dateRange($validated);
        $productId = $validated['product_id'] ?? null;

        $baseQuery = $this->ordersQuery($fromDate, $toDate, $productId);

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
            ->when($productId, fn ($q, $id) => $q->where('order_items.product_id', $id))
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
            'productId' => $productId,
            'products' => Product::orderBy('name')->get(['id', 'name']),
            'totalTransactions' => $totalTransactions,
            'totalRevenue' => $totalRevenue,
            'topProducts' => $topProducts,
            'orders' => $orders,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $validated = $this->validateFilters($request);

        [$fromDate, $toDate] = $this->dateRange($validated);

        $orders = $this->ordersQuery($fromDate, $toDate, $validated['product_id'] ?? null)
            ->with('user')
            ->withCount('items')
            ->latest()
            ->get();

        $filename = 'laporan-penjualan-' . $fromDate->toDateString() . '-sd-' . $toDate->toDateString() . '.csv';

        return response()->streamDownload(function () use ($orders): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8 dengan benar
            fputcsv($out, ['Kode Pesanan', 'Tanggal', 'Pelanggan', 'Email', 'Jumlah Item', 'Status', 'Total (Rp)']);

            foreach ($orders as $order) {
                fputcsv($out, [
                    $order->order_code,
                    $order->created_at->format('Y-m-d H:i'),
                    $this->csvSafe($order->user?->name),
                    $this->csvSafe($order->user?->email),
                    $order->items_count,
                    $order->status_label,
                    $order->total_price,
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function csvSafe(?string $value): string
    {
        $value = (string) $value;

        // Cegah CSV/formula injection pada spreadsheet
        return preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
    }

    private function validateFilters(Request $request): array
    {
        return $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
        ], [
            'dari.date' => 'Format tanggal awal tidak valid.',
            'sampai.date' => 'Format tanggal akhir tidak valid.',
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
            'product_id.exists' => 'Produk tidak ditemukan.',
        ]);
    }

    private function dateRange(array $validated): array
    {
        $fromDate = isset($validated['dari'])
            ? Carbon::parse($validated['dari'])->startOfDay()
            : now()->startOfMonth()->startOfDay();

        $toDate = isset($validated['sampai'])
            ? Carbon::parse($validated['sampai'])->endOfDay()
            : now()->endOfDay();

        return [$fromDate, $toDate];
    }

    private function ordersQuery(Carbon $fromDate, Carbon $toDate, ?int $productId): Builder
    {
        return Order::query()
            ->where('payment_status', Order::PAYMENT_PAID_SIMULATED)
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->when($productId, fn ($q, $id) => $q->whereHas(
                'items',
                fn ($sub) => $sub->where('product_id', $id)
            ));
    }
}

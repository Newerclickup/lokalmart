@extends('layouts.admin')

@section('title', 'Ringkasan Toko — Admin LokalMart')
@section('page_title', 'Ringkasan Toko')

@section('content')
    {{-- Kartu Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-gray-500 uppercase">Total Produk</div>
            <div class="text-3xl font-black text-gray-900 mt-1">{{ $totalProducts }}</div>
            <div class="text-xs text-gray-500 mt-1">Produk terdaftar di katalog</div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-gray-500 uppercase">Stok Menipis (&le; 5)</div>
            <div class="text-3xl font-black {{ $lowStockProducts->count() > 0 ? 'text-amber-600' : 'text-emerald-600' }} mt-1">
                {{ $lowStockProducts->count() }}
            </div>
            <div class="text-xs text-gray-500 mt-1">Perlu restock segera</div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-gray-500 uppercase">Total Pesanan Masuk</div>
            <div class="text-3xl font-black text-gray-900 mt-1">{{ $totalOrders }}</div>
            <div class="text-xs text-gray-500 mt-1">
                {{ $pendingOrdersCount }} menunggu bayar &bull; {{ $processingOrdersCount }} diproses
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-gray-500 uppercase">Total Omzet (Lunas)</div>
            <div class="text-2xl font-black text-brand-600 mt-1">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </div>
            <div class="text-xs text-gray-500 mt-1">Hanya dari pembayaran simulasi lunas</div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        {{-- Produk Stok Menipis --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="font-bold text-gray-900 text-base">Daftar Produk Stok Menipis (&le; 5)</h2>
                <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-brand-600 hover:underline">Kelola Produk</a>
            </div>

            @if($lowStockProducts->isEmpty())
                <div class="p-6 text-sm text-gray-500 text-center">Semua produk memiliki stok aman (&gt; 5 unit).</div>
            @else
                <div class="divide-y divide-gray-100">
                    @foreach($lowStockProducts as $product)
                        <div class="px-5 py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="font-semibold text-sm text-gray-900 truncate">{{ $product->name }}</div>
                                <div class="text-xs text-gray-500">{{ $product->category?->name }} &bull; {{ $product->formatted_price }}</div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $product->stock === 0 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800' }}">
                                    Stok: {{ $product->stock }}
                                </span>
                                <a href="{{ route('admin.products.edit', $product) }}" class="text-xs font-semibold text-brand-600 hover:underline">
                                    Ubah
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Pesanan Terbaru --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="font-bold text-gray-900 text-base">Pesanan Terbaru</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-brand-600 hover:underline">Semua Pesanan</a>
            </div>

            @if($recentOrders->isEmpty())
                <div class="p-6 text-sm text-gray-500 text-center">Belum ada pesanan masuk.</div>
            @else
                <div class="divide-y divide-gray-100">
                    @foreach($recentOrders as $order)
                        <a href="{{ route('admin.orders.show', $order) }}" class="px-5 py-3 flex items-center justify-between gap-3 hover:bg-gray-50 transition">
                            <div>
                                <div class="font-bold text-sm text-gray-900">{{ $order->order_code }}</div>
                                <div class="text-xs text-gray-500">{{ $order->user?->name }} &bull; {{ $order->created_at->format('d M Y H:i') }}</div>
                            </div>
                            <div class="text-right">
                                <div class="font-bold text-sm text-brand-600">{{ $order->formatted_total_price }}</div>
                                <span class="inline-block mt-0.5 px-2 py-0.5 rounded-full text-[11px] font-bold border {{ $order->status_badge_class }}">
                                    {{ $order->status_label }}
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection

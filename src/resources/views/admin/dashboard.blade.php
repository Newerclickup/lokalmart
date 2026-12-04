@extends('layouts.admin')

@section('title', 'Ringkasan Toko — Admin LokalMart')
@section('page_title', 'Ringkasan Toko')

@section('content')
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-t-4 border-gray-200 border-t-blue-500 bg-white p-5 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wide text-gray-500">Total Produk</div>
            <div class="mt-2 text-2xl font-black text-gray-900 sm:text-3xl">{{ $totalProducts }}</div>
            <p class="mt-1 text-xs text-gray-500">Produk terdaftar di katalog</p>
        </div>

        <div class="rounded-2xl border border-t-4 border-gray-200 border-t-amber-500 bg-white p-5 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wide text-gray-500">Stok Menipis (&le; 5)</div>
            <div class="mt-2 text-2xl font-black {{ $lowStockProducts->count() > 0 ? 'text-amber-600' : 'text-emerald-600' }} sm:text-3xl">
                {{ $lowStockProducts->count() }}
            </div>
            <p class="mt-1 text-xs text-gray-500">Perlu restock segera</p>
        </div>

        <div class="rounded-2xl border border-t-4 border-gray-200 border-t-brand-500 bg-white p-5 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wide text-gray-500">Total Pesanan Masuk</div>
            <div class="mt-2 text-2xl font-black text-gray-900 sm:text-3xl">{{ $totalOrders }}</div>
            <p class="mt-1 text-xs text-gray-500">
                {{ $pendingOrdersCount }} menunggu bayar &bull; {{ $processingOrdersCount }} diproses
            </p>
        </div>

        <div class="rounded-2xl border border-t-4 border-gray-200 border-t-emerald-500 bg-white p-5 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wide text-gray-500">Total Omzet (Lunas)</div>
            <div class="mt-2 text-xl font-black text-brand-600 sm:text-2xl">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </div>
            <p class="mt-1 text-xs text-gray-500">Hanya dari pembayaran simulasi lunas</p>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-2">
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-5 py-4">
                <h2 class="text-base font-bold text-gray-900">Pesanan Terbaru</h2>
                <x-button :href="route('admin.orders.index')" variant="secondary">Semua Pesanan</x-button>
            </div>

            @if($recentOrders->isEmpty())
                <div class="p-6 text-center text-sm text-gray-500">Belum ada pesanan masuk.</div>
            @else
                <ul class="divide-y divide-gray-100">
                    @foreach($recentOrders as $order)
                        <li>
                            <a href="{{ route('admin.orders.show', $order) }}" class="flex items-center justify-between gap-3 px-5 py-3 transition hover:bg-gray-50">
                                <div class="min-w-0">
                                    <div class="text-sm font-bold text-gray-900">{{ $order->order_code }}</div>
                                    <div class="truncate text-xs text-gray-500">
                                        {{ $order->user?->name }} &bull; {{ $order->created_at->format('d M Y H:i') }}
                                    </div>
                                </div>
                                <div class="shrink-0 text-right">
                                    <div class="text-sm font-bold text-brand-600">{{ $order->formatted_total_price }}</div>
                                    <div class="mt-1 flex justify-end">
                                        <x-order-status-badge :status="$order->status" :label="$order->status_label" />
                                    </div>
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 px-5 py-4">
                <h2 class="text-base font-bold text-gray-900">Stok Menipis (&le; 5)</h2>
                <x-button :href="route('admin.products.index')" variant="secondary">Kelola Produk</x-button>
            </div>

            @if($lowStockProducts->isEmpty())
                <div class="p-6 text-center text-sm text-gray-500">Semua produk memiliki stok aman (&gt; 5 unit).</div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[560px] text-left text-sm">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                            <tr>
                                <th scope="col" class="px-5 py-3">Produk</th>
                                <th scope="col" class="px-5 py-3">Kategori</th>
                                <th scope="col" class="px-5 py-3 text-right">Harga</th>
                                <th scope="col" class="px-5 py-3 text-center">Stok</th>
                                <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($lowStockProducts as $product)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-3 font-semibold text-gray-900">{{ $product->name }}</td>
                                    <td class="px-5 py-3 text-gray-500">{{ $product->category?->name ?? '-' }}</td>
                                    <td class="px-5 py-3 text-right text-gray-700">{{ $product->formatted_price }}</td>
                                    <td class="px-5 py-3 text-center">
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-bold {{ $product->stock === 0 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800' }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $product->stock === 0 ? 'bg-red-500' : 'bg-amber-500' }}"></span>
                                            {{ $product->stock === 0 ? 'Stok Habis' : 'Sisa ' . $product->stock }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 text-right">
                                        <x-button :href="route('admin.products.edit', $product)" variant="secondary">Ubah</x-button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection

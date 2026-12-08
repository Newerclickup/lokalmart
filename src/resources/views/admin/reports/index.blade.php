@extends('layouts.admin')

@section('title', 'Laporan Penjualan — Admin LokalMart')
@section('page_title', 'Laporan Penjualan')

@section('content')
    @php
        $topProduct = $topProducts->first();
        $periodLabel = \Carbon\Carbon::parse($fromDate)->format('d M Y') . ' – ' . \Carbon\Carbon::parse($toDate)->format('d M Y');
    @endphp

    <form action="{{ route('admin.reports.index') }}" method="GET" class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:items-end">
            <x-input type="date" name="dari" label="Dari Tanggal" :value="old('dari', $fromDate)" />
            <x-input type="date" name="sampai" label="Sampai Tanggal" :value="old('sampai', $toDate)" />
            <x-select name="product_id" label="Filter Produk" placeholder="Semua Produk" :selected="$productId">
                <option value="">Semua Produk</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" @selected((string) old('product_id', $productId) === (string) $product->id)>{{ $product->name }}</option>
                @endforeach
            </x-select>

            <div class="flex flex-col gap-2 sm:flex-row">
                <x-button type="submit" class="w-full sm:w-auto">Tampilkan</x-button>
                <x-button :href="route('admin.reports.index')" variant="secondary" class="w-full sm:w-auto">Reset</x-button>
            </div>
        </div>

        <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
            <p class="text-xs text-gray-500">
                Default menampilkan awal bulan sampai hari ini. Hanya transaksi lunas (simulasi) dan tidak dibatalkan yang dihitung.
            </p>
            <x-button :href="route('admin.reports.export', request()->only(['dari', 'sampai', 'product_id']))" variant="secondary" size="sm" class="whitespace-nowrap">
                Ekspor CSV
            </x-button>
        </div>
    </form>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-t-4 border-gray-200 border-t-blue-500 bg-white p-5 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wide text-gray-500">Total Transaksi</div>
            <div class="mt-2 text-2xl font-black text-gray-900 sm:text-3xl">{{ number_format($totalTransactions, 0, ',', '.') }}</div>
            <p class="mt-1 text-xs text-gray-500">Transaksi lunas pada periode {{ $periodLabel }}</p>
        </div>

        <div class="rounded-2xl border border-t-4 border-gray-200 border-t-emerald-500 bg-white p-5 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wide text-gray-500">Total Omzet</div>
            <div class="mt-2 text-xl font-black text-brand-600 sm:text-2xl">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            <p class="mt-1 text-xs text-gray-500">Dari pembayaran simulasi lunas dan tidak dibatalkan</p>
        </div>

        <div class="rounded-2xl border border-t-4 border-gray-200 border-t-amber-500 bg-white p-5 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wide text-gray-500">Produk Terlaris</div>
            <div class="mt-2 line-clamp-1 text-lg font-black text-gray-900">{{ $topProduct?->product?->name ?? '-' }}</div>
            <p class="mt-1 text-xs text-gray-500">
                {{ $topProduct ? number_format($topProduct->total_qty, 0, ',', '.') . ' unit terjual' : 'Belum ada penjualan' }}
            </p>
        </div>
    </div>

    @if($topProducts->isEmpty())
        <x-empty-state
            title="Belum ada data penjualan"
            description="Tidak ada produk terjual pada rentang tanggal ini."
        />
    @else
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-100 px-5 py-4">
                <h2 class="text-base font-bold text-gray-900">Produk Terlaris</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th scope="col" class="px-4 py-3 sm:px-5">Peringkat</th>
                            <th scope="col" class="px-4 py-3 sm:px-5">Produk</th>
                            <th scope="col" class="hidden px-5 py-3 md:table-cell">Kategori</th>
                            <th scope="col" class="px-4 py-3 text-center sm:px-5">Terjual (Unit)</th>
                            <th scope="col" class="px-4 py-3 text-right sm:px-5">Total Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($topProducts as $row)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 sm:px-5">
                                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold {{ $loop->iteration === 1 ? 'bg-amber-100 text-amber-800' : ($loop->iteration === 2 ? 'bg-gray-200 text-gray-700' : ($loop->iteration === 3 ? 'bg-orange-100 text-orange-800' : 'bg-gray-100 text-gray-600')) }}">
                                        {{ $loop->iteration }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 font-semibold text-gray-900 sm:px-5">{{ $row->product?->name ?? 'Produk' }}</td>
                                <td class="hidden px-5 py-3 text-gray-600 md:table-cell">{{ $row->product?->category?->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-center font-bold text-gray-900 sm:px-5">{{ number_format($row->total_qty, 0, ',', '.') }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-right font-bold text-brand-700 sm:px-5">Rp {{ number_format($row->total_revenue, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if($orders->isEmpty())
        <x-empty-state
            title="Tidak ada transaksi lunas"
            description="Tidak ada transaksi lunas pada rentang tanggal ini. Coba ubah filter tanggal."
        />
    @else
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 px-5 py-4">
                <h2 class="text-base font-bold text-gray-900">Daftar Transaksi Penjualan</h2>
                <span class="text-xs text-gray-500">{{ number_format($totalTransactions, 0, ',', '.') }} transaksi</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th scope="col" class="px-4 py-3 sm:px-5">Kode Pesanan</th>
                            <th scope="col" class="hidden px-5 py-3 md:table-cell">Pelanggan</th>
                            <th scope="col" class="hidden px-5 py-3 md:table-cell">Tanggal</th>
                            <th scope="col" class="px-4 py-3 sm:px-5">Status</th>
                            <th scope="col" class="px-4 py-3 text-right sm:px-5">Total</th>
                            <th scope="col" class="px-4 py-3 text-right sm:px-5">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($orders as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="whitespace-nowrap px-4 py-3 font-bold sm:px-5">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-brand-700 hover:underline">{{ $order->order_code }}</a>
                                    <div class="mt-0.5 truncate text-xs font-medium text-gray-500 md:hidden">{{ $order->user?->name }}</div>
                                </td>
                                <td class="hidden px-5 py-3 text-gray-700 md:table-cell">{{ $order->user?->name }}</td>
                                <td class="hidden whitespace-nowrap px-5 py-3 text-gray-500 md:table-cell">{{ $order->created_at->format('d M Y, H:i') }}</td>
                                <td class="px-4 py-3 sm:px-5">
                                    <x-order-status-badge :status="$order->status" :label="$order->status_label" />
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right font-bold text-gray-900 sm:px-5">{{ $order->formatted_total_price }}</td>
                                <td class="px-4 py-3 text-right sm:px-5">
                                    <x-button :href="route('admin.orders.show', $order)" variant="secondary" size="sm" class="whitespace-nowrap">
                                        Lihat
                                    </x-button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($orders->hasPages())
                {{ $orders->links('pagination::tailwind') }}
            @endif
        </div>
    @endif
@endsection

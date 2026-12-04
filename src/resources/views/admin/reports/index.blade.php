@extends('layouts.admin')

@section('title', 'Laporan Penjualan — Admin LokalMart')
@section('page_title', 'Laporan Penjualan')

@section('content')
    {{-- Filter Rentang Tanggal --}}
    <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-wrap items-end gap-4 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
        <div>
            <label for="dari" class="mb-1 block text-xs font-semibold text-gray-700">Dari Tanggal</label>
            <input type="date" id="dari" name="dari" value="{{ $fromDate }}" class="min-h-[44px] rounded-lg border border-gray-300 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-brand-500">
        </div>
        <div>
            <label for="sampai" class="mb-1 block text-xs font-semibold text-gray-700">Sampai Tanggal</label>
            <input type="date" id="sampai" name="sampai" value="{{ $toDate }}" class="min-h-[44px] rounded-lg border border-gray-300 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-brand-500">
        </div>
        <x-button type="submit">Tampilkan Laporan</x-button>
    </form>

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-gray-500 uppercase">Jumlah Transaksi Lunas</div>
            <div class="text-3xl font-black text-gray-900 mt-1">{{ $totalTransactions }}</div>
            <div class="text-xs text-gray-500 mt-1">Periode {{ $fromDate }} s.d. {{ $toDate }}</div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
            <div class="text-xs font-semibold text-gray-500 uppercase">Total Omzet Penjualan</div>
            <div class="text-3xl font-black text-brand-600 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
            <div class="text-xs text-gray-500 mt-1">Status pembayaran lunas (simulasi) &amp; tidak dibatalkan</div>
        </div>
    </div>

    {{-- Produk Terlaris --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="font-bold text-gray-900 text-base">Produk Terlaris</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 sm:px-5">Peringkat</th>
                        <th class="px-4 py-3 sm:px-5">Produk</th>
                        <th class="hidden px-5 py-3 md:table-cell">Kategori</th>
                        <th class="px-4 py-3 text-center sm:px-5">Terjual (Unit)</th>
                        <th class="px-4 py-3 text-right sm:px-5">Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($topProducts as $row)
                        <tr>
                            <td class="px-4 py-3 font-bold text-gray-700 sm:px-5">#{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 font-semibold text-gray-900 sm:px-5">{{ $row->product?->name ?? 'Produk' }}</td>
                            <td class="hidden px-5 py-3 text-gray-600 md:table-cell">{{ $row->product?->category?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-center font-bold text-gray-900 sm:px-5">{{ $row->total_qty }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-right font-bold text-brand-700 sm:px-5">Rp {{ number_format($row->total_revenue, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-gray-500">Belum ada data penjualan pada rentang tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Daftar Transaksi Penjualan --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="font-bold text-gray-900 text-base">Daftar Transaksi Penjualan</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 sm:px-5">Kode Pesanan</th>
                        <th class="hidden px-5 py-3 md:table-cell">Pelanggan</th>
                        <th class="hidden px-5 py-3 md:table-cell">Tanggal</th>
                        <th class="px-4 py-3 sm:px-5">Status</th>
                        <th class="px-4 py-3 text-right sm:px-5">Total</th>
                        <th class="px-4 py-3 text-right sm:px-5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="whitespace-nowrap px-4 py-3 font-bold sm:px-5">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-brand-700 hover:underline">{{ $order->order_code }}</a>
                                <div class="mt-0.5 truncate text-xs font-medium text-gray-500 md:hidden">{{ $order->user?->name }}</div>
                            </td>
                            <td class="hidden px-5 py-3 text-gray-700 md:table-cell">{{ $order->user?->name }}</td>
                            <td class="hidden whitespace-nowrap px-5 py-3 text-gray-500 md:table-cell">{{ $order->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-4 py-3 sm:px-5">
                                <span class="whitespace-nowrap rounded-full border px-2.5 py-0.5 text-xs font-bold {{ $order->status_badge_class }}">
                                    {{ $order->status_label }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right font-bold text-gray-900 sm:px-5">{{ $order->formatted_total_price }}</td>
                            <td class="px-4 py-3 text-right sm:px-5">
                                <x-button :href="route('admin.orders.show', $order)" variant="secondary" size="sm" class="whitespace-nowrap">
                                    Lihat
                                </x-button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-gray-500">Tidak ada transaksi lunas pada rentang tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $orders->links() }}
    </div>
@endsection

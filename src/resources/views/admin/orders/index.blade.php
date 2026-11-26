@extends('layouts.admin')

@section('title', 'Kelola Pesanan — Admin LokalMart')
@section('page_title', 'Kelola Pesanan')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.orders.index') }}"
               class="px-3.5 py-1.5 rounded-full text-xs font-bold border {{ empty($activeStatus) ? 'bg-brand-500 text-white border-brand-500' : 'bg-white text-gray-700 border-gray-300' }}">
                Semua
            </a>
            @foreach($statusLabels as $key => $label)
                <a href="{{ route('admin.orders.index', ['status' => $key, 'q' => request('q')]) }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $activeStatus === $key ? 'bg-brand-500 text-white border-brand-500' : 'bg-white text-gray-700 border-gray-300' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex items-center gap-2">
            @if($activeStatus)
                <input type="hidden" name="status" value="{{ $activeStatus }}">
            @endif
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode / nama pelanggan..."
                   class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm bg-white focus:ring-2 focus:ring-brand-500 outline-none">
            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-slate-800 text-white text-xs font-bold">Cari</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b border-gray-200">
                    <tr>
                        <th class="px-5 py-3.5">Kode Pesanan</th>
                        <th class="px-5 py-3.5">Pelanggan</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5">Status Pesanan</th>
                        <th class="px-5 py-3.5">Pembayaran</th>
                        <th class="px-5 py-3.5 text-right">Total</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3.5 font-bold text-gray-900">{{ $order->order_code }}</td>
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-gray-900">{{ $order->user?->name }}</div>
                                <div class="text-xs text-gray-400">{{ $order->user?->email }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-gray-500 text-xs">{{ $order->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold border {{ $order->status_badge_class }}">
                                    {{ $order->status_label }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-gray-600">{{ $order->payment_status_label }}</td>
                            <td class="px-5 py-3.5 text-right font-bold text-brand-600">{{ $order->formatted_total_price }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" class="px-3 py-1.5 rounded-lg bg-brand-50 text-brand-600 hover:bg-brand-100 text-xs font-bold transition">
                                    Kelola
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-gray-500">Belum ada pesanan yang sesuai.</td>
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

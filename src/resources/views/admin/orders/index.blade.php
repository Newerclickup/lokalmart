@extends('layouts.admin')

@section('title', 'Kelola Pesanan — Admin LokalMart')
@section('page_title', 'Kelola Pesanan')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.orders.index') }}"
               class="inline-flex min-h-[40px] items-center rounded-full border px-3.5 text-xs font-bold {{ empty($activeStatus) ? 'border-primary-600 bg-primary-600 text-white' : 'border-gray-300 bg-white text-gray-700' }}">
                Semua
            </a>
            @foreach($statusLabels as $key => $label)
                <a href="{{ route('admin.orders.index', ['status' => $key, 'q' => request('q')]) }}"
                   class="inline-flex min-h-[40px] items-center rounded-full border px-3.5 text-xs font-bold {{ $activeStatus === $key ? 'border-primary-600 bg-primary-600 text-white' : 'border-gray-300 bg-white text-gray-700' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex items-center gap-2">
            @if($activeStatus)
                <input type="hidden" name="status" value="{{ $activeStatus }}">
            @endif
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode / nama pelanggan..."
                   class="min-h-[44px] rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-brand-500">
            <x-button type="submit" size="md">Cari</x-button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3.5 sm:px-5">Kode Pesanan</th>
                        <th class="hidden px-5 py-3.5 md:table-cell">Pelanggan</th>
                        <th class="hidden px-5 py-3.5 md:table-cell">Tanggal</th>
                        <th class="px-4 py-3.5 sm:px-5">Status Pesanan</th>
                        <th class="hidden px-5 py-3.5 lg:table-cell">Pembayaran</th>
                        <th class="px-4 py-3.5 text-right sm:px-5">Total</th>
                        <th class="px-4 py-3.5 text-right sm:px-5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3.5 font-bold text-gray-900 sm:px-5">
                                <div class="whitespace-nowrap">{{ $order->order_code }}</div>
                                <div class="mt-0.5 truncate text-xs font-medium text-gray-500 md:hidden">{{ $order->user?->name }}</div>
                            </td>
                            <td class="hidden px-5 py-3.5 md:table-cell">
                                <div class="font-semibold text-gray-900">{{ $order->user?->name }}</div>
                                <div class="text-xs text-gray-400">{{ $order->user?->email }}</div>
                            </td>
                            <td class="hidden whitespace-nowrap px-5 py-3.5 text-xs text-gray-500 md:table-cell">{{ $order->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-4 py-3.5 sm:px-5">
                                <span class="whitespace-nowrap rounded-full border px-2.5 py-1 text-xs font-bold {{ $order->status_badge_class }}">
                                    {{ $order->status_label }}
                                </span>
                            </td>
                            <td class="hidden px-5 py-3.5 text-xs text-gray-600 lg:table-cell">{{ $order->payment_status_label }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-right font-bold text-brand-700 sm:px-5">{{ $order->formatted_total_price }}</td>
                            <td class="px-4 py-3.5 text-right sm:px-5">
                                <x-button :href="route('admin.orders.show', $order)" size="sm" class="whitespace-nowrap">
                                    Kelola
                                </x-button>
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

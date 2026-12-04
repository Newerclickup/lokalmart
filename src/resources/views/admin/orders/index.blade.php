@extends('layouts.admin')

@section('title', 'Kelola Pesanan — Admin LokalMart')
@section('page_title', 'Kelola Pesanan')

@section('content')
    <div class="rounded-2xl border border-gray-200 bg-white p-3 shadow-sm">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-col gap-2 sm:flex-row sm:items-end">
            @if($activeStatus)
                <input type="hidden" name="status" value="{{ $activeStatus }}">
            @endif
            <div class="w-full sm:max-w-sm">
                <x-input name="q" label="Cari pesanan" :value="request('q')" placeholder="Kode / nama / email pelanggan..." />
            </div>
            <div class="flex gap-2">
                <x-button type="submit">Cari</x-button>
                @if(request()->filled('q'))
                    <x-button :href="route('admin.orders.index', array_filter(['status' => $activeStatus]))" variant="secondary">Reset</x-button>
                @endif
            </div>
        </form>

        <div class="mt-3 flex flex-wrap gap-2 border-t border-gray-100 pt-3">
            <a href="{{ route('admin.orders.index', array_filter(['q' => request('q')])) }}"
               @if(empty($activeStatus)) aria-current="page" @endif
               class="inline-flex min-h-[44px] items-center rounded-full border px-3.5 text-xs font-bold {{ empty($activeStatus) ? 'border-primary-600 bg-primary-600 text-white' : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50' }}">
                Semua
            </a>
            @foreach($statusLabels as $key => $label)
                <a href="{{ route('admin.orders.index', array_filter(['status' => $key, 'q' => request('q')])) }}"
                   @if($activeStatus === $key) aria-current="page" @endif
                   class="inline-flex min-h-[44px] items-center rounded-full border px-3.5 text-xs font-bold {{ $activeStatus === $key ? 'border-primary-600 bg-primary-600 text-white' : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    @if($orders->isEmpty())
        <x-empty-state
            :title="request()->filled('q') ? 'Pesanan tidak ditemukan' : 'Belum ada pesanan'"
            :description="request()->filled('q') ? 'Coba kata kunci lain atau ubah filter status.' : 'Belum ada pesanan yang sesuai dengan filter atau pencarian Anda.'"
        />
    @else
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b border-gray-200">
                        <tr>
                            <th scope="col" class="px-4 py-3.5 sm:px-5">Kode Pesanan</th>
                            <th scope="col" class="hidden px-5 py-3.5 md:table-cell">Pelanggan</th>
                            <th scope="col" class="hidden px-5 py-3.5 md:table-cell">Tanggal</th>
                            <th scope="col" class="px-4 py-3.5 sm:px-5">Status Pesanan</th>
                            <th scope="col" class="hidden px-5 py-3.5 lg:table-cell">Pembayaran</th>
                            <th scope="col" class="px-4 py-3.5 text-right sm:px-5">Total</th>
                            <th scope="col" class="px-4 py-3.5 text-right sm:px-5">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($orders as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3.5 font-bold text-gray-900 sm:px-5">
                                    <div class="whitespace-nowrap">{{ $order->order_code }}</div>
                                    <div class="mt-0.5 truncate text-xs font-medium text-gray-500 md:hidden">{{ $order->user?->name }}</div>
                                </td>
                                <td class="hidden px-5 py-3.5 md:table-cell">
                                    <div class="font-semibold text-gray-900">{{ $order->user?->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $order->user?->email }}</div>
                                </td>
                                <td class="hidden whitespace-nowrap px-5 py-3.5 text-xs text-gray-500 md:table-cell">{{ $order->created_at->format('d M Y, H:i') }}</td>
                                <td class="px-4 py-3.5 sm:px-5">
                                    <x-order-status-badge :status="$order->status" :label="$order->status_label" />
                                </td>
                                <td class="hidden px-5 py-3.5 text-xs text-gray-600 lg:table-cell">{{ $order->payment_status_label }}</td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-right font-bold text-brand-700 sm:px-5">{{ $order->formatted_total_price }}</td>
                                <td class="px-4 py-3.5 text-right sm:px-5">
                                    <x-button :href="route('admin.orders.show', $order)" size="sm" class="whitespace-nowrap">
                                        Kelola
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

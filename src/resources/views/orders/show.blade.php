@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_code . ' — LokalMart')

@section('content')
    <div class="mb-4">
        <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-brand-600 hover:underline">
            &larr; Kembali ke Pesanan Saya
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm space-y-6">
        {{-- Header Order --}}
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-gray-100 pb-5">
            <div>
                <div class="text-xs text-gray-500">Kode Pesanan</div>
                <h1 class="text-2xl font-extrabold text-gray-900">{{ $order->order_code }}</h1>
                <div class="text-xs text-gray-500 mt-1">
                    Dibuat pada {{ $order->created_at->format('d M Y, H:i') }} WIB
                </div>
            </div>
            <div class="flex flex-col sm:items-end gap-1.5">
                <span class="px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $order->status_badge_class }}">
                    {{ $order->status_label }}
                </span>
                <span class="text-xs text-gray-500">
                    Status Pembayaran: <strong class="text-gray-800">{{ $order->payment_status_label }}</strong>
                </span>
            </div>
        </div>

        {{-- Pelacakan Status --}}
        <div>
            <h2 class="text-sm font-bold text-gray-900 mb-3">Pelacakan Status Pesanan</h2>
            @if($order->status === \App\Models\Order::STATUS_CANCELLED)
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-sm text-red-700 font-medium">
                    Pesanan ini telah dibatalkan. Seluruh stok produk telah dikembalikan ke etalase toko.
                </div>
            @else
                @php
                    $steps = [
                        \App\Models\Order::STATUS_PENDING_PAYMENT => 'Menunggu Pembayaran',
                        \App\Models\Order::STATUS_PROCESSING => 'Diproses',
                        \App\Models\Order::STATUS_SHIPPED => 'Dikirim',
                        \App\Models\Order::STATUS_COMPLETED => 'Selesai',
                    ];
                    $keys = array_keys($steps);
                    $currentIdx = array_search($order->status, $keys, true);
                @endphp
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach($steps as $key => $label)
                        @php
                            $idx = array_search($key, $keys, true);
                            $reached = $currentIdx !== false && $idx <= $currentIdx;
                        @endphp
                        <div class="p-3 rounded-xl border text-center {{ $reached ? 'bg-orange-50 border-brand-300 text-brand-700' : 'bg-gray-50 border-gray-200 text-gray-400' }}">
                            <div class="text-xs font-extrabold">{{ $loop->iteration }}. {{ $label }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Informasi Pengiriman & Pembayaran --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                <h3 class="text-xs font-bold uppercase text-gray-500 mb-1.5">Alamat Pengiriman</h3>
                <p class="text-sm text-gray-800 whitespace-pre-line">{{ $order->shipping_address }}</p>
            </div>
            <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                <h3 class="text-xs font-bold uppercase text-gray-500 mb-1.5">Info Pembayaran Simulasi</h3>
                <p class="text-sm text-gray-800">
                    Metode: <strong>{{ $order->payment_method_simulation ?? 'Belum dipilih' }}</strong>
                </p>
                <p class="text-xs text-gray-500 mt-1">
                    Waktu Bayar: {{ $order->paid_at ? $order->paid_at->format('d M Y, H:i') . ' WIB' : '-' }}
                </p>
            </div>
        </div>

        {{-- Daftar Item --}}
        <div>
            <h2 class="text-sm font-bold text-gray-900 mb-3">Rincian Produk</h2>
            <div class="overflow-x-auto border border-gray-200 rounded-xl">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Produk</th>
                            <th class="px-4 py-3 text-right">Harga Satuan</th>
                            <th class="px-4 py-3 text-center">Jumlah</th>
                            <th class="px-4 py-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($order->items as $item)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-gray-900">
                                    {{ $item->product?->name ?? 'Produk' }}
                                </td>
                                <td class="px-4 py-3 text-right text-gray-600">{{ $item->formatted_price }}</td>
                                <td class="px-4 py-3 text-center text-gray-600">{{ $item->quantity }}</td>
                                <td class="px-4 py-3 text-right font-bold text-gray-900">{{ $item->formatted_subtotal }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-orange-50/60">
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-right font-bold text-gray-800">Total Pembayaran</td>
                            <td class="px-4 py-3 text-right font-black text-lg text-brand-600">{{ $order->formatted_total_price }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- Aksi Pelanggan saat pending_payment --}}
        @if($order->status === \App\Models\Order::STATUS_PENDING_PAYMENT)
            <div class="flex flex-wrap items-center justify-end gap-3 pt-2 border-t border-gray-100">
                <form action="{{ route('orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini? Stok produk akan dikembalikan.');">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 rounded-xl border border-red-300 text-red-600 hover:bg-red-50 text-sm font-bold transition">
                        Batalkan Pesanan
                    </button>
                </form>

                <a href="{{ route('orders.payment', $order) }}" class="px-6 py-2.5 rounded-xl bg-brand-500 hover:bg-brand-600 text-white text-sm font-bold transition shadow-sm">
                    Bayar Sekarang (Simulasi)
                </a>
            </div>
        @endif
    </div>
@endsection

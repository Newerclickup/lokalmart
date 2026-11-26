@extends('layouts.app')

@section('title', 'Pesanan Saya — LokalMart')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900">Pesanan Saya</h1>
            <p class="text-sm text-gray-500">Pantau status pesanan dan riwayat transaksi Anda di LokalMart.</p>
        </div>
        <a href="{{ route('home') }}" class="px-4 py-2 rounded-lg bg-brand-500 hover:bg-brand-600 text-white text-sm font-bold transition">
            Belanja Lagi
        </a>
    </div>

    @if($orders->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-200 p-10 text-center shadow-sm">
            <h2 class="text-lg font-bold text-gray-900">Belum ada pesanan</h2>
            <p class="text-sm text-gray-500 mt-1">Anda belum pernah membuat pesanan. Yuk mulai belanja produk UMKM!</p>
            <a href="{{ route('home') }}" class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-brand-500 hover:bg-brand-600 text-white text-sm font-bold transition">
                Lihat Katalog Produk
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 pb-3">
                        <div>
                            <span class="text-xs text-gray-500">Kode Pesanan:</span>
                            <span class="font-extrabold text-gray-900 ml-1">{{ $order->order_code }}</span>
                            <span class="text-xs text-gray-400 ml-2">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $order->status_badge_class }}">
                                {{ $order->status_label }}
                            </span>
                        </div>
                    </div>

                    <div class="py-3 space-y-2">
                        @foreach($order->items as $item)
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-700">
                                    {{ $item->product?->name ?? 'Produk' }}
                                    <span class="text-gray-400">&times; {{ $item->quantity }}</span>
                                </span>
                                <span class="font-semibold text-gray-900">{{ $item->formatted_subtotal }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-gray-100 pt-3 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <span class="text-xs text-gray-500">Total Pembayaran:</span>
                            <span class="text-lg font-extrabold text-brand-600 ml-1">{{ $order->formatted_total_price }}</span>
                            <span class="block sm:inline sm:ml-2 text-xs text-gray-500">({{ $order->payment_status_label }})</span>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            @if($order->status === \App\Models\Order::STATUS_PENDING_PAYMENT)
                                <a href="{{ route('orders.payment', $order) }}" class="px-4 py-2 rounded-lg bg-brand-500 hover:bg-brand-600 text-white text-xs font-bold transition">
                                    Bayar (Simulasi)
                                </a>
                            @endif
                            <a href="{{ route('orders.show', $order) }}" class="px-4 py-2 rounded-lg border border-gray-300 hover:bg-gray-50 text-gray-700 text-xs font-bold transition">
                                Detail Pesanan
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif
@endsection

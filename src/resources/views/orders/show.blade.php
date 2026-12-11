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
                <x-order-status-badge :status="$order->status" :label="$order->status_label" />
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
                <div class="grid grid-cols-1 gap-2 sm:grid-cols-4 sm:gap-3">
                    @foreach($steps as $key => $label)
                        @php
                            $idx = array_search($key, $keys, true);
                            $isCurrent = $idx === $currentIdx;
                            $isReached = $currentIdx !== false && $idx < $currentIdx;
                        @endphp
                        <div
                            @if($isCurrent) aria-current="step" @endif
                            class="flex items-center gap-3 rounded-xl border p-3 {{ $isCurrent ? 'border-brand-500 bg-brand-600 text-white shadow-md ring-2 ring-brand-200' : ($isReached ? 'border-brand-200 bg-orange-50 text-brand-700' : 'border-gray-200 bg-gray-50 text-gray-600') }}"
                        >
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-extrabold {{ $isCurrent ? 'bg-white text-brand-700' : ($isReached ? 'bg-brand-100 text-brand-700' : 'bg-gray-200 text-gray-600') }}">
                                {{ $isReached ? '✓' : $loop->iteration }}
                            </span>
                            <div class="min-w-0">
                                <div class="text-xs font-extrabold sm:text-sm">{{ $label }}</div>
                                <div class="text-[11px] {{ $isCurrent ? 'text-white' : ($isReached ? 'text-brand-700' : 'text-gray-600') }}">
                                    {{ $isCurrent ? 'Status saat ini' : ($isReached ? 'Selesai' : 'Belum tercapai') }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Peta Pelacakan saat Dikirim --}}
        @if($order->status === \App\Models\Order::STATUS_SHIPPED && $order->origin_lat && $order->destination_lat)
            <div>
                <h2 class="text-sm font-bold text-gray-900 mb-3">Pelacakan Pengiriman</h2>
                <div id="tracking-map" class="h-80 rounded-xl border border-gray-200 overflow-hidden"></div>
            </div>
        @endif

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
                            <th scope="col" class="px-4 py-3">Produk</th>
                            <th scope="col" class="px-4 py-3 text-right">Harga Satuan</th>
                            <th scope="col" class="px-4 py-3 text-center">Jumlah</th>
                            <th scope="col" class="px-4 py-3 text-right">Subtotal</th>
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
                <x-button type="button" variant="danger" data-confirm-open="cancel-order-{{ $order->id }}">
                    Batalkan Pesanan
                </x-button>

                <x-button :href="route('orders.payment', $order)">
                    Bayar Sekarang (Simulasi)
                </x-button>
            </div>

            <x-confirm-modal
                id="cancel-order-{{ $order->id }}"
                title="Batalkan pesanan?"
                description="Pesanan {{ $order->order_code }} akan dibatalkan dan stok seluruh item dikembalikan ke etalase toko."
                confirm-label="Ya, batalkan pesanan"
                :action="route('orders.cancel', $order)"
                method="POST"
            />
        @endif
    </div>

    @if($order->status === \App\Models\Order::STATUS_SHIPPED && $order->origin_lat && $order->destination_lat)
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            const map = L.map('tracking-map').setView([{{ ($order->origin_lat + $order->destination_lat) / 2 }}, {{ ($order->origin_lng + $order->destination_lng) / 2 }}], 10);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            const originIcon = L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
                iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
            });
            const destIcon = L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
                iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
            });

            L.marker([{{ $order->origin_lat }}, {{ $order->origin_lng }}], {icon: originIcon}).addTo(map).bindPopup('Asal');
            L.marker([{{ $order->destination_lat }}, {{ $order->destination_lng }}], {icon: destIcon}).addTo(map).bindPopup('Tujuan');
            L.polyline([
                [{{ $order->origin_lat }}, {{ $order->origin_lng }}],
                [{{ $order->destination_lat }}, {{ $order->destination_lng }}]
            ], {color: '#ff6b35', weight: 3, dashArray: '10, 10'}).addTo(map);
        </script>
    @endif
@endsection

@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $order->order_code . ' — Admin LokalMart')
@section('page_title', 'Detail Pesanan ' . $order->order_code)

@section('content')
    <div>
        <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-brand-600 hover:underline">
            &larr; Kembali ke Daftar Pesanan
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Detail Utama --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 pb-4">
                    <div>
                        <div class="text-xs text-gray-500">Pelanggan</div>
                        <div class="font-bold text-gray-900 text-base">{{ $order->user?->name }}</div>
                        <div class="text-xs text-gray-500">{{ $order->user?->email }}</div>
                    </div>
                    <div class="text-right">
                        <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $order->status_badge_class }}">
                            {{ $order->status_label }}
                        </span>
                        <div class="text-xs text-gray-500 mt-1">{{ $order->payment_status_label }}</div>
                    </div>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase text-gray-500 mb-1">Alamat Pengiriman</h3>
                    <p class="text-sm text-gray-800 whitespace-pre-line bg-gray-50 p-3 rounded-xl border border-gray-200">{{ $order->shipping_address }}</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <div class="p-3 rounded-xl bg-gray-50 border border-gray-200">
                        <div class="text-xs text-gray-500">Metode Pembayaran Simulasi</div>
                        <div class="font-semibold text-gray-900">{{ $order->payment_method_simulation ?? '-' }}</div>
                    </div>
                    <div class="p-3 rounded-xl bg-gray-50 border border-gray-200">
                        <div class="text-xs text-gray-500">Waktu Bayar Simulasi</div>
                        <div class="font-semibold text-gray-900">{{ $order->paid_at ? $order->paid_at->format('d M Y, H:i') . ' WIB' : '-' }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100">
                    <h2 class="font-bold text-gray-900 text-base">Daftar Item Pesanan</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="px-5 py-3">Produk</th>
                                <th class="px-5 py-3 text-right">Harga</th>
                                <th class="px-5 py-3 text-center">Qty</th>
                                <th class="px-5 py-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="px-5 py-3 font-semibold text-gray-900">{{ $item->product?->name ?? 'Produk' }}</td>
                                    <td class="px-5 py-3 text-right text-gray-600">{{ $item->formatted_price }}</td>
                                    <td class="px-5 py-3 text-center text-gray-600">{{ $item->quantity }}</td>
                                    <td class="px-5 py-3 text-right font-bold text-gray-900">{{ $item->formatted_subtotal }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-orange-50/70">
                            <tr>
                                <td colspan="3" class="px-5 py-3 text-right font-bold text-gray-900">Total Tagihan</td>
                                <td class="px-5 py-3 text-right font-black text-lg text-brand-600">{{ $order->formatted_total_price }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- Form Pembaruan Status Pesanan (State Machine) --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm space-y-4">
                <h2 class="font-bold text-gray-900 text-base border-b border-gray-100 pb-3">Perbarui Status Pesanan</h2>

                <div class="text-xs text-gray-600">
                    Status saat ini:
                    <span class="font-bold text-gray-900">{{ $order->status_label }}</span>
                </div>

                @if(empty($allowedTransitions))
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 text-xs text-gray-600">
                        Pesanan berada pada status akhir (terminal) dan tidak dapat diubah lagi.
                    </div>
                @else
                    <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="status" class="block text-xs font-semibold text-gray-700 mb-1.5">Pilih Status Tujuan yang Valid</label>
                            <select id="status" name="status" required class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm bg-white focus:ring-2 focus:ring-brand-500 outline-none">
                                @foreach($allowedTransitions as $targetStatus)
                                    <option value="{{ $targetStatus }}">{{ $statusLabels[$targetStatus] ?? $targetStatus }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
                            Jika status diubah menjadi <strong>Dibatalkan</strong>, stok seluruh item pada pesanan ini akan otomatis dikembalikan.
                        </div>

                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-brand-500 hover:bg-brand-600 text-white text-sm font-bold transition shadow-sm">
                            Perbarui Status
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection

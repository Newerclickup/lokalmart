@extends('layouts.app')

@section('title', 'Simulasi Pembayaran ' . $order->order_code . ' — LokalMart')

@section('content')
    <div class="max-w-2xl mx-auto space-y-5">
        {{-- Banner Disclaimer Wajib --}}
        <div class="bg-amber-50 border-2 border-amber-300 rounded-2xl p-5 shadow-sm">
            <div class="flex items-start gap-3">
                <div class="px-2.5 py-1 rounded-lg bg-amber-700 text-white text-xs font-black uppercase shrink-0">
                    Demo
                </div>
                <div>
                    <h1 class="font-extrabold text-amber-900 text-base">
                        SIMULASI PEMBAYARAN - Bukan transaksi uang sungguhan
                    </h1>
                    <p class="text-xs sm:text-sm text-amber-800 mt-1">
                        Halaman ini hanya mensimulasikan alur pembayaran e-commerce untuk keperluan pengujian sistem LokalMart. Tidak ada dana nyata yang dipotong dan tidak terhubung ke rekening bank atau e-wallet sungguhan.
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm space-y-5">
            <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                <div>
                    <div class="text-xs text-gray-500">Kode Pesanan</div>
                    <div class="text-lg font-extrabold text-gray-900">{{ $order->order_code }}</div>
                </div>
                <div class="text-right">
                    <div class="text-xs text-gray-500">Total Tagihan</div>
                    <div class="text-2xl font-black text-brand-600">{{ $order->formatted_total_price }}</div>
                </div>
            </div>

            <form action="{{ route('orders.simulatePay', $order) }}" method="POST" class="space-y-4">
                @csrf
                <fieldset>
                    <legend class="block text-sm font-bold text-gray-800 mb-3">Pilih Metode Pembayaran Simulasi:</legend>
                    <div class="space-y-2.5">
                        @foreach($methods as $method)
                            <label class="flex items-center gap-3 p-4 rounded-xl border border-gray-200 hover:border-brand-400 cursor-pointer transition has-[:checked]:border-brand-500 has-[:checked]:bg-orange-50/50">
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="{{ $method }}"
                                    @checked($loop->first || old('payment_method') === $method)
                                    class="text-brand-500 focus:ring-2 focus:ring-brand-500"
                                >
                                <div>
                                    <div class="font-bold text-sm text-gray-900">{{ $method }}</div>
                                    <div class="text-xs text-gray-500">Konfirmasi instan untuk mode simulasi LokalMart</div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <div class="pt-3 flex flex-wrap items-center justify-between gap-3">
                    <a href="{{ route('orders.show', $order) }}" class="px-4 py-2.5 rounded-xl border border-gray-300 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2">
                        Kembali ke Detail
                    </a>
                    <button type="submit" class="px-6 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-extrabold transition shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-700 focus-visible:ring-offset-2">
                        Simulasikan Pembayaran Berhasil
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

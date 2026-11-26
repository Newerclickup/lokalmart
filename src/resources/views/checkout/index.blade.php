@extends('layouts.app')

@section('title', 'Checkout Pesanan — LokalMart')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-gray-900">Checkout Pesanan</h1>
        <p class="text-sm text-gray-500">Lengkapi alamat pengiriman untuk membuat pesanan Anda.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Form Alamat Pengiriman --}}
        <div class="lg:col-span-2">
            <form action="{{ route('checkout.store') }}" method="POST" class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm space-y-5">
                @csrf
                <div>
                    <h2 class="font-bold text-gray-900 text-base mb-1">Informasi Pengiriman (Data Fiktif Demo)</h2>
                    <p class="text-xs text-gray-500 mb-4">Gunakan alamat fiktif/contoh untuk keperluan pengujian aplikasi.</p>

                    <div class="mb-4 p-3 rounded-lg bg-gray-50 border border-gray-200 text-sm">
                        <span class="text-gray-500">Penerima:</span>
                        <span class="font-bold text-gray-900">{{ auth()->user()->name }}</span>
                        <span class="text-gray-400">({{ auth()->user()->email }})</span>
                    </div>

                    <label for="shipping_address" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Alamat Lengkap Pengiriman <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        id="shipping_address"
                        name="shipping_address"
                        rows="4"
                        required
                        placeholder="Contoh: Jl. Merdeka Fiktif No. 45, Kel. Sukamaju, Kec. Coblong, Kota Bandung, Jawa Barat 40132"
                        class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none"
                    >{{ old('shipping_address') }}</textarea>
                </div>

                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-xs text-amber-800">
                    <strong>Catatan Stok:</strong> Saat Anda menekan tombol <em>Buat Pesanan</em>, stok produk akan langsung dialokasikan untuk pesanan Anda. Lanjutkan ke halaman simulasi pembayaran setelahnya.
                </div>

                <div class="flex items-center justify-between gap-3 pt-2">
                    <a href="{{ route('cart.index') }}" class="px-4 py-2.5 rounded-xl border border-gray-300 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                        &larr; Kembali ke Keranjang
                    </a>
                    <button type="submit" class="px-6 py-3 rounded-xl bg-brand-500 hover:bg-brand-600 text-white text-sm font-bold transition shadow-sm">
                        Buat Pesanan Sekarang
                    </button>
                </div>
            </form>
        </div>

        {{-- Ringkasan Barang --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm space-y-4">
                <h2 class="font-bold text-gray-900 text-base border-b border-gray-100 pb-3">Ringkasan Barang</h2>

                <div class="space-y-3 divide-y divide-gray-100">
                    @foreach($cartItems as $item)
                        <div class="pt-3 first:pt-0 flex items-start justify-between gap-3 text-sm">
                            <div class="min-w-0">
                                <div class="font-semibold text-gray-900 truncate">{{ $item->product->name }}</div>
                                <div class="text-xs text-gray-500">{{ $item->quantity }} x {{ $item->product->formatted_price }}</div>
                            </div>
                            <div class="font-bold text-gray-900 shrink-0">
                                Rp {{ number_format($item->quantity * $item->product->price, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-gray-100 pt-3 flex items-center justify-between font-extrabold text-gray-900">
                    <span>Total Tagihan</span>
                    <span class="text-xl text-brand-600">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection

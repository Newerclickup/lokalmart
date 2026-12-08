@extends('layouts.app')

@section('title', 'Checkout Pesanan — LokalMart')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-gray-900">Checkout Pesanan</h1>
        <p class="text-sm text-gray-500">Lengkapi alamat pengiriman untuk membuat pesanan Anda.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Form Alamat Pengiriman --}}
        <div class="min-w-0 lg:col-span-2">
            <form action="{{ route('checkout.store') }}" method="POST" class="space-y-5 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
                @csrf
                <div>
                    <h2 class="font-bold text-gray-900 text-base mb-1">Informasi Pengiriman (Data Fiktif Demo)</h2>
                    <p class="text-xs text-gray-500 mb-4">Gunakan alamat fiktif/contoh untuk keperluan pengujian aplikasi.</p>

                    <div class="mb-4 break-words rounded-lg border border-gray-200 bg-gray-50 p-3 text-sm">
                        <span class="text-gray-500">Penerima:</span>
                        <span class="font-bold text-gray-900">{{ auth()->user()->name }}</span>
                        <span class="break-all text-gray-600">({{ auth()->user()->email }})</span>
                    </div>

                    <label for="shipping_address" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Alamat Lengkap Pengiriman <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        id="shipping_address"
                        name="shipping_address"
                        rows="4"
                        required
                        autocomplete="street-address"
                        placeholder="Contoh: Jl. Merdeka Fiktif No. 45, Kel. Sukamaju, Kec. Coblong, Kota Bandung, Jawa Barat 40132"
                        class="min-h-[120px] w-full resize-y rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500"
                    >{{ old('shipping_address', $defaultAddress) }}</textarea>
                    @unless($hasProfileAddress)
                        <p class="mt-1 text-xs text-gray-500">
                            Belum ada alamat tersimpan.
                            <a href="{{ route('profile.edit') }}" class="font-semibold text-brand-700 hover:underline">Simpan alamat di profil</a>
                            agar otomatis terisi saat checkout.
                        </p>
                    @endunless
                </div>

                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-xs text-amber-800">
                    <strong>Catatan Stok:</strong> Saat Anda menekan tombol <em>Buat Pesanan</em>, stok produk akan langsung dialokasikan untuk pesanan Anda. Lanjutkan ke halaman simulasi pembayaran setelahnya.
                </div>

                <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:items-center sm:justify-between">
                    <x-button :href="route('cart.index')" variant="secondary" class="w-full sm:w-auto">
                        &larr; Kembali ke Keranjang
                    </x-button>
                    <x-button type="submit" size="lg" class="w-full sm:w-auto">
                        Buat Pesanan Sekarang
                    </x-button>
                </div>
            </form>
        </div>

        {{-- Ringkasan Checkout --}}
        <div class="min-w-0 lg:col-span-1">
            <div class="space-y-5 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
                <h2 class="font-bold text-gray-900 text-base border-b border-gray-100 pb-3">Ringkasan Checkout</h2>

                <section class="space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wide text-gray-500">Daftar Item</h3>
                    @foreach($cartItems as $item)
                        @php $product = $item->product; @endphp
                        <div class="flex items-start gap-3 text-sm">
                            <div class="h-14 w-14 shrink-0 overflow-hidden rounded-lg border border-gray-200 bg-gray-100">
                                <img
                                    src="{{ $product->image_url }}"
                                    alt="{{ $product->name }}"
                                    loading="lazy"
                                    decoding="async"
                                    onerror="this.onerror=null;this.src='{{ \App\Models\Product::fallbackImageUrl() }}';"
                                    class="h-full w-full object-cover"
                                >
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="line-clamp-2 font-semibold text-gray-900">{{ $product->name }}</div>
                                <div class="text-xs text-gray-500">{{ $item->quantity }} x {{ $product->formatted_price }}</div>
                            </div>
                            <div class="shrink-0 font-bold text-gray-900">
                                Rp {{ number_format($item->quantity * $product->price, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                </section>

                <section class="rounded-xl border border-gray-200 bg-gray-50 p-3">
                    <h3 class="text-xs font-bold uppercase tracking-wide text-gray-500">Alamat Pengiriman</h3>
                    <p class="mt-1 text-xs text-gray-500">
                        Penerima: <span class="font-bold text-gray-900">{{ auth()->user()->name }}</span>
                    </p>
                    <p
                        data-checkout-address-preview
                        data-placeholder="Alamat diisi pada formulir pengiriman."
                        class="mt-1 break-words text-sm text-gray-600"
                    >{{ old('shipping_address', $defaultAddress) ?: 'Alamat diisi pada formulir pengiriman.' }}</p>
                </section>

                <section class="space-y-2">
                    <h3 class="text-xs font-bold uppercase tracking-wide text-gray-500">Metode Pembayaran Simulasi</h3>
                    <p class="text-xs text-gray-500">Metode dipilih pada halaman simulasi pembayaran setelah pesanan dibuat.</p>
                    <div class="space-y-2">
                        @foreach(\App\Services\OrderStatusService::SIMULATION_METHODS as $method)
                            <div class="flex items-center gap-3 rounded-xl border border-gray-200 p-3 text-sm">
                                <span class="h-4 w-4 shrink-0 rounded-full border border-gray-400" aria-hidden="true"></span>
                                <span class="font-semibold text-gray-800">{{ $method }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>

                <div class="flex items-center justify-between gap-3 border-t border-gray-100 pt-3 font-extrabold text-gray-900">
                    <span>Total Tagihan</span>
                    <span class="text-right text-xl text-brand-700">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection

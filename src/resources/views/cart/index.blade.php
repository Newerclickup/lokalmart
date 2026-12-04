@extends('layouts.app')

@section('title', 'Keranjang Belanja — LokalMart')

@section('content')
    <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-extrabold text-gray-900">Keranjang Belanja</h1>
            <p class="text-sm text-gray-500">Periksa kembali produk pilihan Anda sebelum melanjutkan ke checkout.</p>
        </div>
        <a href="{{ route('home') }}" class="inline-flex min-h-[44px] shrink-0 items-center text-sm font-semibold text-brand-700 hover:underline">
            &larr; Lanjut Belanja
        </a>
    </div>

    @if($cartItems->isEmpty())
        <x-empty-state
            title="Keranjang Anda masih kosong"
            description="Yuk jelajahi berbagai produk UMKM unggulan di LokalMart."
        >
            <x-button :href="route('home')">Mulai Belanja</x-button>
        </x-empty-state>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Daftar Item --}}
            <div class="min-w-0 space-y-3 lg:col-span-2">
                @foreach($cartItems as $item)
                    @php
                        $product = $item->product;
                        $subtotal = $item->quantity * ($product?->price ?? 0);
                    @endphp
                    <div class="flex flex-col gap-4 rounded-xl border border-gray-200 bg-white p-3 shadow-sm sm:flex-row sm:items-center sm:p-4">
                        <a href="{{ route('products.show', $product) }}" class="h-20 w-20 shrink-0 overflow-hidden rounded-lg border border-gray-200 bg-gray-100">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                        </a>

                        <div class="min-w-0 flex-1">
                            <span class="block truncate text-[11px] font-semibold text-brand-700">{{ $product->category?->name }}</span>
                            <a href="{{ route('products.show', $product) }}" class="block truncate font-bold text-gray-900 hover:text-brand-700">
                                {{ $product->name }}
                            </a>
                            <div class="mt-0.5 text-sm font-bold text-gray-700">{{ $product->formatted_price }}</div>
                            <div class="mt-0.5 text-xs text-gray-500">Stok tersedia: {{ $product->stock }}</div>
                        </div>

                        <div class="flex w-full flex-col gap-3 sm:w-auto sm:min-w-[220px]">
                            <div class="flex items-center justify-between gap-2 sm:justify-end">
                                <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input
                                        type="number"
                                        name="quantity"
                                        value="{{ $item->quantity }}"
                                        min="1"
                                        max="{{ max(1, $product->stock) }}"
                                        inputmode="numeric"
                                        aria-label="Jumlah {{ $product->name }}"
                                        class="min-h-[44px] w-16 rounded-lg border border-gray-300 px-2 text-center text-sm font-semibold outline-none focus:ring-2 focus:ring-brand-500"
                                    >
                                    <x-button type="submit" variant="secondary" size="md">Ubah</x-button>
                                </form>

                                <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" variant="danger" size="md" aria-label="Hapus {{ $product->name }}">Hapus</x-button>
                                </form>
                            </div>

                            <div class="flex items-center justify-between gap-2 rounded-lg bg-gray-50 px-3 py-2 sm:justify-end sm:bg-transparent sm:px-0 sm:py-0">
                                <span class="text-xs text-gray-400">Subtotal</span>
                                <span class="text-sm font-extrabold text-brand-700">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Ringkasan Belanja --}}
            <div class="min-w-0 lg:col-span-1">
                <div class="space-y-4 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5 lg:sticky lg:top-28">
                    <h2 class="border-b border-gray-100 pb-3 text-base font-bold text-gray-900">Ringkasan Belanja</h2>

                    <div class="flex items-center justify-between text-sm text-gray-600">
                        <span>Total Item</span>
                        <span class="font-semibold text-gray-900">{{ $cartItems->sum('quantity') }} produk</span>
                    </div>

                    <div class="flex items-center justify-between gap-3 border-t border-gray-100 pt-3 text-base font-extrabold text-gray-900">
                        <span>Estimasi Total</span>
                        <span class="text-right text-xl text-brand-700">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                    </div>

                    <x-button :href="route('checkout.index')" size="lg" class="w-full">
                        Lanjut ke Checkout
                    </x-button>
                </div>
            </div>
        </div>
    @endif
@endsection

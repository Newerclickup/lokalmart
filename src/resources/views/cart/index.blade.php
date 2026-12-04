@extends('layouts.app')

@section('title', 'Keranjang Belanja — LokalMart')

@section('content')
    <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0">
            <h1 class="text-2xl font-extrabold text-gray-900">Keranjang Belanja</h1>
            <p class="text-sm text-gray-500">Periksa kembali produk pilihan Anda sebelum melanjutkan ke checkout.</p>
        </div>
        <x-button :href="route('home')" variant="secondary">Lanjut Belanja</x-button>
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
                        $maxQuantity = max(1, (int) $product->stock);
                    @endphp
                    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                            <a href="{{ route('products.show', $product) }}" class="h-20 w-20 shrink-0 overflow-hidden rounded-lg border border-gray-200 bg-gray-100 sm:h-24 sm:w-24">
                                <img
                                    src="{{ $product->image_url }}"
                                    alt="{{ $product->name }}"
                                    loading="lazy"
                                    decoding="async"
                                    onerror="this.onerror=null;this.src='{{ \App\Models\Product::fallbackImageUrl() }}';"
                                    class="h-full w-full object-cover"
                                >
                            </a>

                            <div class="min-w-0 flex-1">
                                <span class="block truncate text-[11px] font-semibold text-brand-700">{{ $product->category?->name }}</span>
                                <a href="{{ route('products.show', $product) }}" class="mt-0.5 line-clamp-2 text-sm font-bold text-gray-900 hover:text-brand-700">
                                    {{ $product->name }}
                                </a>
                                <div class="mt-1 text-sm font-bold text-gray-700">{{ $product->formatted_price }}</div>
                                <div class="mt-0.5 text-xs text-gray-500">Stok tersedia: {{ $product->stock }}</div>
                            </div>

                            <div class="flex flex-col gap-3 sm:min-w-[220px]">
                                <div class="flex flex-wrap items-center justify-between gap-2 sm:justify-end">
                                    <div class="flex items-center gap-2">
                                        <form action="{{ route('cart.update', $item) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="quantity" value="{{ max(1, $item->quantity - 1) }}">
                                            <x-button
                                                type="submit"
                                                variant="secondary"
                                                :disabled="$item->quantity <= 1"
                                                aria-label="Kurangi jumlah {{ $product->name }}"
                                            >-</x-button>
                                        </form>

                                        <span class="min-w-[2rem] text-center text-sm font-extrabold text-gray-900">{{ $item->quantity }}</span>

                                        <form action="{{ route('cart.update', $item) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="quantity" value="{{ min($maxQuantity, $item->quantity + 1) }}">
                                            <x-button
                                                type="submit"
                                                variant="secondary"
                                                :disabled="$item->quantity >= $maxQuantity"
                                                aria-label="Tambah jumlah {{ $product->name }}"
                                            >+</x-button>
                                        </form>
                                    </div>

                                    <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <x-button type="submit" variant="danger" aria-label="Hapus {{ $product->name }}">Hapus</x-button>
                                    </form>
                                </div>

                                <div class="flex items-center justify-between gap-3 rounded-lg bg-gray-50 px-3 py-2 sm:bg-transparent sm:px-0 sm:py-0">
                                    <span class="text-xs text-gray-500">Subtotal item</span>
                                    <span class="text-sm font-extrabold text-brand-700">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div>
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

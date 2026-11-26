@extends('layouts.app')

@section('title', 'Keranjang Belanja — LokalMart')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-900">Keranjang Belanja</h1>
            <p class="text-sm text-gray-500">Periksa kembali produk pilihan Anda sebelum melanjutkan ke checkout.</p>
        </div>
        <a href="{{ route('home') }}" class="text-sm font-semibold text-brand-600 hover:underline">
            &larr; Lanjut Belanja
        </a>
    </div>

    @if($cartItems->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-200 p-10 text-center shadow-sm">
            <h2 class="text-lg font-bold text-gray-900">Keranjang Anda masih kosong</h2>
            <p class="text-sm text-gray-500 mt-1">Yuk jelajahi berbagai produk UMKM unggulan di LokalMart.</p>
            <a href="{{ route('home') }}" class="inline-block mt-5 px-6 py-2.5 rounded-xl bg-brand-500 hover:bg-brand-600 text-white text-sm font-bold transition">
                Mulai Belanja
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Daftar Item --}}
            <div class="lg:col-span-2 space-y-3">
                @foreach($cartItems as $item)
                    @php
                        $product = $item->product;
                        $subtotal = $item->quantity * ($product?->price ?? 0);
                    @endphp
                    <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm flex flex-col sm:flex-row items-start sm:items-center gap-4">
                        <a href="{{ route('products.show', $product) }}" class="w-20 h-20 rounded-lg overflow-hidden bg-gray-100 border border-gray-200 shrink-0">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        </a>

                        <div class="flex-1 min-w-0">
                            <span class="text-[11px] font-semibold text-brand-600">{{ $product->category?->name }}</span>
                            <a href="{{ route('products.show', $product) }}" class="block font-bold text-gray-900 hover:text-brand-600 truncate">
                                {{ $product->name }}
                            </a>
                            <div class="text-sm font-bold text-gray-700 mt-0.5">{{ $product->formatted_price }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">Stok tersedia: {{ $product->stock }}</div>
                        </div>

                        <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto justify-between sm:justify-end">
                            <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-1.5">
                                @csrf
                                @method('PATCH')
                                <input
                                    type="number"
                                    name="quantity"
                                    value="{{ $item->quantity }}"
                                    min="1"
                                    max="{{ max(1, $product->stock) }}"
                                    class="w-16 rounded-lg border border-gray-300 px-2 py-1.5 text-sm text-center font-semibold focus:ring-2 focus:ring-brand-500 outline-none"
                                >
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-xs font-semibold text-gray-700 transition">
                                    Ubah
                                </button>
                            </form>

                            <div class="text-right min-w-[100px]">
                                <div class="text-xs text-gray-400">Subtotal</div>
                                <div class="font-extrabold text-brand-600 text-sm">
                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                </div>
                            </div>

                            <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 rounded-lg text-red-500 hover:bg-red-50 transition text-xs font-semibold" title="Hapus item">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Ringkasan Belanja --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm sticky top-28 space-y-4">
                    <h2 class="font-bold text-gray-900 text-base border-b border-gray-100 pb-3">Ringkasan Belanja</h2>

                    <div class="flex items-center justify-between text-sm text-gray-600">
                        <span>Total Item</span>
                        <span class="font-semibold text-gray-900">{{ $cartItems->sum('quantity') }} produk</span>
                    </div>

                    <div class="flex items-center justify-between text-base font-extrabold text-gray-900 border-t border-gray-100 pt-3">
                        <span>Estimasi Total</span>
                        <span class="text-brand-600 text-xl">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="block w-full text-center py-3 px-4 rounded-xl bg-brand-500 hover:bg-brand-600 text-white font-bold text-sm transition shadow-sm">
                        Lanjut ke Checkout
                    </a>
                </div>
            </div>
        </div>
    @endif
@endsection

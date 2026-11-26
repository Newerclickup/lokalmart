@extends('layouts.app')

@section('title', $product->name . ' — LokalMart')

@section('content')
    <nav class="text-xs sm:text-sm text-gray-500 mb-4 flex items-center gap-2 flex-wrap">
        <a href="{{ route('home') }}" class="hover:text-brand-600">Beranda</a>
        <span>/</span>
        @if($product->category)
            <a href="{{ route('home', ['kategori' => $product->category->slug]) }}" class="hover:text-brand-600">
                {{ $product->category->name }}
            </a>
            <span>/</span>
        @endif
        <span class="text-gray-800 font-medium truncate">{{ $product->name }}</span>
    </nav>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 sm:p-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            {{-- Gambar Produk --}}
            <div class="aspect-square rounded-xl overflow-hidden bg-gray-100 border border-gray-200">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
            </div>

            {{-- Informasi Produk --}}
            <div class="flex flex-col">
                <span class="inline-block self-start px-3 py-1 rounded-full bg-orange-50 text-brand-600 text-xs font-bold border border-orange-200">
                    {{ $product->category?->name ?? 'Produk UMKM' }}
                </span>

                <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold text-gray-900">
                    {{ $product->name }}
                </h1>

                <div class="mt-4 p-4 rounded-xl bg-orange-50/70 border border-orange-100">
                    <div class="text-xs text-gray-500">Harga Satuan</div>
                    <div class="text-3xl font-black text-brand-600 mt-0.5">
                        {{ $product->formatted_price }}
                    </div>
                </div>

                <div class="mt-4 flex items-center gap-3 text-sm">
                    <span class="font-semibold text-gray-700">Ketersediaan Stok:</span>
                    @if($product->stock > 0)
                        <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">
                            Tersedia {{ $product->stock }} unit
                        </span>
                    @else
                        <span class="px-2.5 py-1 rounded-full bg-red-100 text-red-700 text-xs font-bold">
                            Stok Habis
                        </span>
                    @endif
                </div>

                <div class="mt-6 border-t border-gray-100 pt-5">
                    <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wide mb-2">Deskripsi Produk</h2>
                    <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-line">{{ $product->description }}</p>
                </div>

                <div class="mt-auto pt-6 border-t border-gray-100">
                    @auth
                        <form action="{{ route('cart.store') }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <div class="flex items-center gap-2">
                                <label for="quantity" class="text-sm font-semibold text-gray-700">Jumlah:</label>
                                <input
                                    type="number"
                                    id="quantity"
                                    name="quantity"
                                    value="1"
                                    min="1"
                                    max="{{ max(1, $product->stock) }}"
                                    @disabled($product->stock < 1)
                                    class="w-24 rounded-lg border border-gray-300 px-3 py-2.5 text-sm font-semibold text-center focus:ring-2 focus:ring-brand-500 outline-none"
                                >
                            </div>

                            <button
                                type="submit"
                                @disabled($product->stock < 1)
                                class="flex-1 py-3 px-6 rounded-xl font-bold text-sm transition shadow-sm {{ $product->stock > 0 ? 'bg-brand-500 hover:bg-brand-600 text-white' : 'bg-gray-200 text-gray-500 cursor-not-allowed' }}"
                            >
                                {{ $product->stock > 0 ? '+ Tambah ke Keranjang' : 'Stok Sedang Habis' }}
                            </button>
                        </form>
                    @else
                        <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 flex flex-col sm:flex-row items-center justify-between gap-3">
                            <span class="text-sm text-gray-600">Masuk ke akun Anda untuk menambahkan produk ke keranjang.</span>
                            <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-lg bg-brand-500 hover:bg-brand-600 text-white text-sm font-bold shrink-0 transition">
                                Masuk Sekarang
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    @if($relatedProducts->isNotEmpty())
        <section class="mt-10">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Produk Serupa Lainnya</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach($relatedProducts as $related)
                    <a href="{{ route('products.show', $related) }}" class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-md hover:border-brand-300 transition flex flex-col">
                        <div class="aspect-square bg-gray-100">
                            <img src="{{ $related->image_url }}" alt="{{ $related->name }}" class="w-full h-full object-cover">
                        </div>
                        <div class="p-3">
                            <div class="text-sm font-bold text-gray-900 line-clamp-2">{{ $related->name }}</div>
                            <div class="mt-1 text-sm font-extrabold text-brand-600">{{ $related->formatted_price }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endsection

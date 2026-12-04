@extends('layouts.app')

@section('title', $product->name . ' — LokalMart')

@section('content')
    <nav aria-label="Breadcrumb" class="mb-4 flex min-w-0 flex-wrap items-center gap-2 text-xs text-gray-500 sm:text-sm">
        <a href="{{ route('home') }}" class="hover:text-brand-600">Beranda</a>
        <span>/</span>
        @if($product->category)
            <a href="{{ route('home', ['kategori' => $product->category->slug]) }}" class="hover:text-brand-600">
                {{ $product->category->name }}
            </a>
            <span>/</span>
        @endif
        <span class="min-w-0 truncate font-medium text-gray-800">{{ $product->name }}</span>
    </nav>

    <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:p-8">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 md:gap-8">
            {{-- Gambar Produk --}}
            <div class="aspect-square rounded-xl overflow-hidden bg-gray-100 border border-gray-200">
                <img
                    src="{{ $product->image_url }}"
                    alt="{{ $product->name }}"
                    loading="lazy"
                    decoding="async"
                    onerror="this.onerror=null;this.src='{{ \App\Models\Product::fallbackImageUrl() }}';"
                    class="w-full h-full object-cover"
                >
            </div>

            {{-- Informasi Produk --}}
            <div class="flex flex-col">
                <span class="inline-block max-w-full self-start break-words rounded-full border border-orange-200 bg-orange-50 px-3 py-1 text-xs font-bold text-brand-700">
                    {{ $product->category?->name ?? 'Produk UMKM' }}
                </span>

                <h1 class="mt-3 break-words text-2xl font-extrabold text-gray-900 sm:text-3xl">
                    {{ $product->name }}
                </h1>

                <div class="mt-4 rounded-xl border border-orange-100 bg-orange-50/70 p-3.5 sm:p-4">
                    <div class="text-xs text-gray-500">Harga Satuan</div>
                    <div class="text-3xl font-black text-brand-600 mt-0.5">
                        {{ $product->formatted_price }}
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-2 text-sm sm:gap-3">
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
                    <p class="whitespace-pre-line break-words text-sm leading-relaxed text-gray-600">{{ $product->description }}</p>
                </div>

                <div class="mt-auto pt-6 border-t border-gray-100">
                    @auth
                        <form action="{{ route('cart.store') }}" method="POST" class="flex flex-col items-stretch gap-3 sm:flex-row sm:items-center">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <div class="flex items-center justify-between gap-3 sm:justify-start">
                                <label for="quantity" class="text-sm font-semibold text-gray-700">Jumlah:</label>
                                <input
                                    type="number"
                                    id="quantity"
                                    name="quantity"
                                    value="1"
                                    min="1"
                                    max="{{ max(1, $product->stock) }}"
                                    inputmode="numeric"
                                    @disabled($product->stock < 1)
                                    class="min-h-[44px] w-24 rounded-lg border border-gray-300 px-3 py-2.5 text-center text-sm font-semibold outline-none focus:ring-2 focus:ring-brand-500"
                                >
                            </div>

                            <x-button
                                type="submit"
                                size="lg"
                                class="flex-1"
                                :disabled="$product->stock < 1"
                            >
                                {{ $product->stock > 0 ? '+ Tambah ke Keranjang' : 'Stok Sedang Habis' }}
                            </x-button>
                        </form>
                    @else
                        <div class="flex flex-col items-stretch gap-3 rounded-xl border border-gray-200 bg-gray-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                            <span class="text-sm text-gray-600">Masuk ke akun Anda untuk menambahkan produk ke keranjang.</span>
                            <x-button :href="route('login')" class="w-full sm:w-auto">Masuk Sekarang</x-button>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    @if($relatedProducts->isNotEmpty())
        <section class="mt-10">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Produk Serupa Lainnya</h2>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4">
                @foreach($relatedProducts as $related)
                    <x-product-card :product="$related" variant="compact" :show-add-to-cart="false" />
                @endforeach
            </div>
        </section>
    @endif
@endsection

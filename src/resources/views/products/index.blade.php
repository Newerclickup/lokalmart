@extends('layouts.app')

@section('title', 'LokalMart — Belanja Produk UMKM Nusantara')

@section('content')
    {{-- Banner Promo UMKM --}}
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-brand-600 via-brand-500 to-amber-500 text-white p-6 sm:p-8 shadow-sm mb-6">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-block px-3 py-1 rounded-full bg-white/20 text-xs font-bold tracking-wide uppercase mb-3">
                Festival UMKM Nusantara
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold leading-tight">
                Produk Lokal Berkualitas Langsung dari Perajin &amp; Pelaku UMKM Indonesia
            </h1>
            <p class="mt-2 text-sm sm:text-base text-orange-50">
                Temukan kopi sangrai pilihan, camilan tradisional, batik &amp; tenun, hingga kerajinan tangan asli daerah.
            </p>
            <div class="mt-4 flex flex-wrap gap-2 text-xs font-semibold">
                <span class="px-3 py-1.5 rounded-lg bg-white/15 backdrop-blur-sm">100% Karya UMKM Lokal</span>
                <span class="px-3 py-1.5 rounded-lg bg-white/15 backdrop-blur-sm">Stok Terpantau Real-Time</span>
                <span class="px-3 py-1.5 rounded-lg bg-white/15 backdrop-blur-sm">Checkout Aman &amp; Transparan</span>
            </div>
        </div>
        <div class="hidden md:block absolute -right-10 -bottom-10 w-64 h-64 rounded-full bg-white/10"></div>
        <div class="hidden md:block absolute right-16 -top-12 w-40 h-40 rounded-full bg-amber-300/20"></div>
    </section>

    {{-- Pill Kategori Cepat --}}
    <section class="mb-6">
        <div class="flex items-center gap-2 overflow-x-auto pb-2">
            <a href="{{ route('home', array_filter(['q' => $filters['q'], 'harga_min' => $filters['harga_min'], 'harga_max' => $filters['harga_max'], 'urut' => $filters['urut']])) }}"
               class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold whitespace-nowrap border transition {{ empty($filters['kategori']) ? 'bg-brand-500 text-white border-brand-500 shadow-sm' : 'bg-white text-gray-700 border-gray-200 hover:border-brand-300' }}">
                Semua Kategori
            </a>
            @foreach($categories as $category)
                <a href="{{ route('home', array_filter(['kategori' => $category->slug, 'q' => $filters['q'], 'harga_min' => $filters['harga_min'], 'harga_max' => $filters['harga_max'], 'urut' => $filters['urut']])) }}"
                   class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold whitespace-nowrap border transition {{ $filters['kategori'] === $category->slug ? 'bg-brand-500 text-white border-brand-500 shadow-sm' : 'bg-white text-gray-700 border-gray-200 hover:border-brand-300' }}">
                    {{ $category->name }}
                    <span class="opacity-75 text-[11px]">({{ $category->products_count }})</span>
                </a>
            @endforeach
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        {{-- Sidebar Filter --}}
        <aside class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm sticky top-28">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-gray-900 text-sm uppercase tracking-wider">Filter Produk</h2>
                    @if($filters['q'] || $filters['kategori'] || $filters['harga_min'] || $filters['harga_max'] || ($filters['urut'] && $filters['urut'] !== 'terbaru'))
                        <a href="{{ route('home') }}" class="text-xs text-brand-600 font-semibold hover:underline">Reset</a>
                    @endif
                </div>

                <form action="{{ route('home') }}" method="GET" class="space-y-4">
                    @if($filters['q'])
                        <input type="hidden" name="q" value="{{ $filters['q'] }}">
                    @endif

                    <div>
                        <label for="kategori" class="block text-xs font-semibold text-gray-700 mb-1.5">Kategori</label>
                        <select id="kategori" name="kategori" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->slug }}" @selected($filters['kategori'] === $category->slug)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Rentang Harga (Rp)</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="harga_min" min="0" step="1000" value="{{ $filters['harga_min'] }}" placeholder="Min"
                                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none">
                            <input type="number" name="harga_max" min="0" step="1000" value="{{ $filters['harga_max'] }}" placeholder="Maks"
                                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none">
                        </div>
                    </div>

                    <div>
                        <label for="urut" class="block text-xs font-semibold text-gray-700 mb-1.5">Urutkan</label>
                        <select id="urut" name="urut" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none">
                            <option value="terbaru" @selected($filters['urut'] === 'terbaru')>Terbaru</option>
                            <option value="termurah" @selected($filters['urut'] === 'termurah')>Harga Termurah</option>
                            <option value="termahal" @selected($filters['urut'] === 'termahal')>Harga Termahal</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-lg bg-brand-500 hover:bg-brand-600 text-white font-bold text-sm transition shadow-sm">
                        Terapkan Filter
                    </button>
                </form>
            </div>
        </aside>

        {{-- Grid Produk --}}
        <div class="lg:col-span-3 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 bg-white rounded-xl border border-gray-200 px-4 py-3 text-sm">
                <div class="text-gray-600">
                    Menampilkan <span class="font-bold text-gray-900">{{ $products->total() }}</span> produk UMKM
                    @if($filters['q'])
                        untuk pencarian "<span class="font-semibold text-brand-600">{{ $filters['q'] }}</span>"
                    @endif
                </div>
            </div>

            @if($products->isEmpty())
                <div class="bg-white rounded-2xl border border-gray-200 p-10 text-center">
                    <p class="text-gray-700 font-semibold text-base">Belum ada produk yang sesuai dengan filter Anda.</p>
                    <p class="text-gray-500 text-sm mt-1">Coba ubah kata kunci pencarian atau rentang harga.</p>
                    <a href="{{ route('home') }}" class="inline-block mt-4 px-4 py-2 rounded-lg bg-brand-500 text-white text-sm font-semibold hover:bg-brand-600 transition">
                        Tampilkan Semua Produk
                    </a>
                </div>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @foreach($products as $product)
                        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md hover:border-brand-300 transition flex flex-col group">
                            <a href="{{ route('products.show', $product) }}" class="relative aspect-square bg-gray-100 overflow-hidden block">
                                <img
                                    src="{{ $product->image_url }}"
                                    alt="{{ $product->name }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                >
                                @if($product->stock === 0)
                                    <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                                        <span class="px-3 py-1 rounded-full bg-red-600 text-white text-xs font-bold">Stok Habis</span>
                                    </div>
                                @elseif($product->stock <= 5)
                                    <span class="absolute top-2 left-2 px-2 py-0.5 rounded-md bg-amber-500 text-white text-[11px] font-bold shadow">
                                        Sisa {{ $product->stock }}
                                    </span>
                                @endif
                            </a>

                            <div class="p-3.5 flex-1 flex flex-col">
                                <span class="text-[11px] font-semibold text-brand-600 uppercase tracking-wide">
                                    {{ $product->category?->name }}
                                </span>
                                <a href="{{ route('products.show', $product) }}" class="mt-1 font-bold text-gray-900 text-sm line-clamp-2 hover:text-brand-600 transition">
                                    {{ $product->name }}
                                </a>

                                <div class="mt-auto pt-3">
                                    <div class="text-base sm:text-lg font-extrabold text-brand-600">
                                        {{ $product->formatted_price }}
                                    </div>
                                    <div class="mt-1 flex items-center justify-between text-xs text-gray-500">
                                        <span>Stok: {{ $product->stock }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="px-3.5 pb-3.5">
                                @auth
                                    <form action="{{ route('cart.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button
                                            type="submit"
                                            @disabled($product->stock < 1)
                                            class="w-full py-2 rounded-lg text-xs font-bold transition {{ $product->stock > 0 ? 'bg-orange-50 text-brand-600 border border-brand-200 hover:bg-brand-500 hover:text-white' : 'bg-gray-100 text-gray-400 cursor-not-allowed' }}"
                                        >
                                            {{ $product->stock > 0 ? '+ Keranjang' : 'Stok Habis' }}
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('products.show', $product) }}" class="block text-center w-full py-2 rounded-lg text-xs font-bold bg-orange-50 text-brand-600 border border-brand-200 hover:bg-brand-500 hover:text-white transition">
                                        Lihat Detail
                                    </a>
                                @endauth
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="pt-4">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

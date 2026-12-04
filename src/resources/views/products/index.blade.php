@extends('layouts.app')

@section('title', 'LokalMart — Belanja Produk UMKM Nusantara')

@section('content')
    {{-- Banner Promo UMKM --}}
    <section class="relative mb-6 overflow-hidden rounded-2xl bg-gradient-to-r from-brand-600 via-brand-500 to-amber-500 p-5 text-white shadow-sm sm:p-8">
        <div class="relative z-10 max-w-2xl">
            <span class="mb-3 inline-block rounded-full bg-white/20 px-3 py-1 text-xs font-bold uppercase tracking-wide">
                Festival UMKM Nusantara
            </span>
            <h1 class="text-2xl font-extrabold leading-tight sm:text-3xl">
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
        <div class="-mx-4 flex items-center gap-2 overflow-x-auto px-4 pb-2 sm:mx-0 sm:px-0">
            <a href="{{ route('home', array_filter(['q' => $filters['q'], 'harga_min' => $filters['harga_min'], 'harga_max' => $filters['harga_max'], 'urut' => $filters['urut']])) }}"
               class="inline-flex min-h-[44px] shrink-0 items-center whitespace-nowrap rounded-full border px-4 text-xs font-semibold transition sm:text-sm {{ empty($filters['kategori']) ? 'border-primary-600 bg-primary-600 text-white shadow-sm' : 'border-gray-200 bg-white text-gray-700 hover:border-primary-300' }}">
                Semua Kategori
            </a>
            @foreach($categories as $category)
                <a href="{{ route('home', array_filter(['kategori' => $category->slug, 'q' => $filters['q'], 'harga_min' => $filters['harga_min'], 'harga_max' => $filters['harga_max'], 'urut' => $filters['urut']])) }}"
                   class="inline-flex min-h-[44px] shrink-0 items-center whitespace-nowrap rounded-full border px-4 text-xs font-semibold transition sm:text-sm {{ $filters['kategori'] === $category->slug ? 'border-primary-600 bg-primary-600 text-white shadow-sm' : 'border-gray-200 bg-white text-gray-700 hover:border-primary-300' }}">
                    {{ $category->name }}
                    <span class="ml-1 text-[11px] opacity-75">({{ $category->products_count }})</span>
                </a>
            @endforeach
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        {{-- Sidebar Filter --}}
        <aside class="min-w-0 lg:col-span-1">
            <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5 lg:sticky lg:top-28">
                <div class="mb-4 flex items-center justify-between gap-2">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-gray-900">Filter Produk</h2>
                    @if($filters['q'] || $filters['kategori'] || $filters['harga_min'] || $filters['harga_max'] || ($filters['urut'] && $filters['urut'] !== 'terbaru'))
                        <a href="{{ route('home') }}" class="inline-flex min-h-[44px] items-center text-xs font-semibold text-brand-700 hover:underline">Reset</a>
                    @endif
                </div>

                <form action="{{ route('home') }}" method="GET" class="space-y-4">
                    @if($filters['q'])
                        <input type="hidden" name="q" value="{{ $filters['q'] }}">
                    @endif

                    <x-select
                        name="kategori"
                        label="Kategori"
                        placeholder="Semua Kategori"
                        :options="$categories->pluck('name', 'slug')->all()"
                        :selected="$filters['kategori']"
                    />

                    <div>
                        <span class="mb-1.5 block text-xs font-semibold text-gray-700">Rentang Harga (Rp)</span>
                        <div class="grid grid-cols-2 gap-2">
                            <x-input name="harga_min" type="number" inputmode="numeric" min="0" step="1000" :value="$filters['harga_min']" placeholder="Min" />
                            <x-input name="harga_max" type="number" inputmode="numeric" min="0" step="1000" :value="$filters['harga_max']" placeholder="Maks" />
                        </div>
                    </div>

                    <x-select
                        name="urut"
                        label="Urutkan"
                        :options="['terbaru' => 'Terbaru', 'termurah' => 'Harga Termurah', 'termahal' => 'Harga Termahal']"
                        :selected="$filters['urut']"
                    />

                    <x-button type="submit" class="w-full">Terapkan Filter</x-button>
                </form>
            </div>
        </aside>

        {{-- Grid Produk --}}
        <div class="min-w-0 space-y-4 lg:col-span-3">
            <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm">
                <div class="break-words text-gray-600">
                    Menampilkan <span class="font-bold text-gray-900">{{ $products->total() }}</span> produk UMKM
                    @if($filters['q'])
                        untuk pencarian "<span class="font-semibold text-brand-700">{{ $filters['q'] }}</span>"
                    @endif
                </div>
            </div>

            @if($products->isEmpty())
                <x-empty-state
                    title="Belum ada produk yang sesuai dengan filter Anda."
                    description="Coba ubah kata kunci pencarian atau rentang harga."
                >
                    <x-button :href="route('home')">Tampilkan Semua Produk</x-button>
                </x-empty-state>
            @else
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4">
                    @foreach($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                <div class="w-full overflow-x-auto pt-4">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

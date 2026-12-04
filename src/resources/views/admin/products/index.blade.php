@extends('layouts.admin')

@section('title', 'Kelola Produk — Admin LokalMart')
@section('page_title', 'Kelola Produk')

@section('content')
    <div class="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
        <form action="{{ route('admin.products.index') }}" method="GET" class="w-full rounded-2xl border border-gray-200 bg-white p-3 shadow-sm lg:max-w-3xl">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end">
                <div class="w-full sm:max-w-xs">
                    <x-input name="q" label="Cari produk" :value="request('q')" placeholder="Nama produk..." />
                </div>
                <div class="w-full sm:w-48">
                    <x-select
                        name="category_id"
                        label="Kategori"
                        placeholder="Semua Kategori"
                        :options="$categories->pluck('name', 'id')->all()"
                        :selected="request('category_id')"
                    />
                </div>
                <div class="flex gap-2">
                    <x-button type="submit">Cari</x-button>
                    @if(request()->filled('q') || request()->filled('category_id'))
                        <x-button :href="route('admin.products.index')" variant="secondary">Reset</x-button>
                    @endif
                </div>
            </div>
        </form>

        <x-button :href="route('admin.products.create')" class="w-full shrink-0 sm:w-auto">+ Tambah Produk</x-button>
    </div>

    @if($products->isEmpty())
        <x-empty-state
            :title="request()->filled('q') || request()->filled('category_id') ? 'Produk tidak ditemukan' : 'Belum ada produk'"
            :description="request()->filled('q') || request()->filled('category_id') ? 'Coba ubah kata kunci atau kategori filter.' : 'Tambahkan produk baru untuk mulai berjualan.'"
        />
    @else
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b border-gray-200">
                        <tr>
                            <th scope="col" class="px-4 py-3.5 sm:px-5">Produk</th>
                            <th scope="col" class="hidden px-5 py-3.5 md:table-cell">Kategori</th>
                            <th scope="col" class="px-4 py-3.5 text-right sm:px-5">Harga</th>
                            <th scope="col" class="hidden px-5 py-3.5 lg:table-cell">Manajemen Stok Cepat</th>
                            <th scope="col" class="px-4 py-3.5 text-right sm:px-5">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($products as $product)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3.5 sm:px-5">
                                    <div class="flex items-center gap-3">
                                        <div class="h-12 w-12 shrink-0 overflow-hidden rounded-lg border border-gray-200 bg-gray-100">
                                            <img
                                                src="{{ $product->image_url }}"
                                                alt="{{ $product->name }}"
                                                loading="lazy"
                                                decoding="async"
                                                onerror="this.onerror=null;this.src='{{ \App\Models\Product::fallbackImageUrl() }}';"
                                                class="h-full w-full object-cover"
                                            >
                                        </div>
                                        <div class="min-w-0">
                                            <div class="font-bold text-gray-900">{{ $product->name }}</div>
                                            <div class="hidden font-mono text-xs text-gray-500 sm:block">{{ $product->slug }}</div>
                                            <div class="mt-0.5 text-xs font-semibold text-gray-500 lg:hidden">Stok: {{ $product->stock }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="hidden px-5 py-3.5 text-gray-600 md:table-cell">{{ $product->category?->name }}</td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-right font-bold text-gray-900 sm:px-5">{{ $product->formatted_price }}</td>
                                <td class="hidden px-5 py-3.5 lg:table-cell">
                                    <form action="{{ route('admin.products.updateStock', $product) }}" method="POST" class="flex items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="stock" value="{{ $product->stock }}" min="0"
                                               aria-label="Stok {{ $product->name }}"
                                               class="min-h-[36px] w-20 rounded-lg border border-gray-300 px-2 text-center text-sm font-semibold focus:ring-2 focus:ring-primary-500 {{ $product->stock <= 5 ? 'border-amber-400 bg-amber-50' : '' }}">
                                        <x-button type="submit" variant="secondary" size="sm">Simpan</x-button>
                                    </form>
                                </td>
                                <td class="px-4 py-3.5 text-right sm:px-5">
                                    <div class="flex items-center justify-end gap-2 whitespace-nowrap">
                                        <x-button :href="route('admin.products.edit', $product)" variant="secondary" size="sm">
                                            Ubah
                                        </x-button>
                                        <x-button type="button" variant="danger" size="sm" data-confirm-open="delete-product-{{ $product->id }}">
                                            Hapus
                                        </x-button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($products->hasPages())
                {{ $products->links('pagination::tailwind') }}
            @endif
        </div>
    @endif

    @foreach($products as $product)
        <x-confirm-modal
            id="delete-product-{{ $product->id }}"
            title="Hapus produk?"
            description="Produk {{ $product->name }} akan dihapus permanen dari etalase LokalMart."
            confirm-label="Ya, hapus produk"
            :action="route('admin.products.destroy', $product)"
            method="DELETE"
        />
    @endforeach
@endsection

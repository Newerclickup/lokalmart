@extends('layouts.admin')

@section('title', 'Kelola Produk — Admin LokalMart')
@section('page_title', 'Kelola Produk')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama produk..."
                   class="min-h-[44px] rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-brand-500">
            <select name="category_id" class="min-h-[44px] rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-brand-500">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <x-button type="submit" variant="secondary" size="md">Filter</x-button>
        </form>

        <x-button :href="route('admin.products.create')">+ Tambah Produk</x-button>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3.5 sm:px-5">Produk</th>
                        <th class="hidden px-5 py-3.5 md:table-cell">Kategori</th>
                        <th class="px-4 py-3.5 text-right sm:px-5">Harga</th>
                        <th class="hidden px-5 py-3.5 lg:table-cell">Manajemen Stok Cepat</th>
                        <th class="px-4 py-3.5 text-right sm:px-5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3.5 sm:px-5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-12 w-12 shrink-0 rounded-lg border border-gray-200 object-cover">
                                    <div class="min-w-0">
                                        <div class="font-bold text-gray-900">{{ $product->name }}</div>
                                        <div class="hidden font-mono text-xs text-gray-400 sm:block">{{ $product->slug }}</div>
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
                                           class="min-h-[36px] w-20 rounded-lg border border-gray-300 px-2 text-center text-sm font-semibold {{ $product->stock <= 5 ? 'border-amber-400 bg-amber-50' : '' }}">
                                    <x-button type="submit" variant="secondary" size="sm">Simpan</x-button>
                                </form>
                            </td>
                            <td class="px-4 py-3.5 text-right sm:px-5">
                                <div class="flex items-center justify-end gap-2 whitespace-nowrap">
                                    <x-button :href="route('admin.products.edit', $product)" variant="secondary" size="sm">
                                        Ubah
                                    </x-button>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk {{ $product->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <x-button type="submit" variant="danger" size="sm">Hapus</x-button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-gray-500">Belum ada produk ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $products->links() }}
    </div>
@endsection

@extends('layouts.admin')

@section('title', 'Ubah Produk — Admin LokalMart')
@section('page_title', 'Ubah Produk')

@section('content')
    <div class="max-w-2xl bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                <select id="category_id" name="category_id" required class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm bg-white focus:ring-2 focus:ring-brand-500 outline-none">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nama Produk <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required
                       class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="price" class="block text-sm font-semibold text-gray-700 mb-1">Harga (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" min="100" required
                           class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label for="stock" class="block text-sm font-semibold text-gray-700 mb-1">Stok <span class="text-red-500">*</span></label>
                    <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required
                           class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi Produk <span class="text-red-500">*</span></label>
                <textarea id="description" name="description" rows="4" required
                          class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">{{ old('description', $product->description) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Gambar Saat Ini</label>
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-28 h-28 rounded-xl object-cover border border-gray-200 mb-3">

                <label for="image" class="block text-sm font-semibold text-gray-700 mb-1">Ganti Gambar (Opsional, JPG/JPEG/PNG/WEBP maks 2MB)</label>
                <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp"
                       class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-brand-600 hover:file:bg-orange-100">
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-brand-500 hover:bg-brand-600 text-white text-sm font-bold">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection

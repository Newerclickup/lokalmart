@extends('layouts.admin')

@section('title', 'Ubah Produk — Admin LokalMart')
@section('page_title', 'Ubah Produk')

@section('content')
    <div class="max-w-2xl space-y-4">
        <div>
            <h2 class="text-base font-bold text-gray-900">Informasi Produk</h2>
            <p class="mt-1 text-sm text-gray-500">Perbarui data produk. Kosongkan gambar jika tidak ingin menggantinya.</p>
        </div>

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-5 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
            @csrf
            @method('PUT')

            <x-select
                name="category_id"
                label="Kategori"
                :options="$categories->pluck('name', 'id')->all()"
                :selected="old('category_id', $product->category_id)"
                required
            />

            <x-input
                name="name"
                label="Nama Produk"
                :value="old('name', $product->name)"
                required
                maxlength="150"
                placeholder="Contoh: Keripik Pisang Cokelat"
            />

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <x-input
                    name="price"
                    type="number"
                    label="Harga (Rp)"
                    :value="old('price', $product->price)"
                    required
                    min="100"
                    step="1"
                    inputmode="numeric"
                />

                <x-input
                    name="stock"
                    type="number"
                    label="Stok"
                    :value="old('stock', $product->stock)"
                    required
                    min="0"
                    step="1"
                    inputmode="numeric"
                />
            </div>

            <x-textarea
                name="description"
                label="Deskripsi Produk"
                :value="$product->description"
                rows="4"
                minlength="10"
                required
                hint="Minimal 10 karakter."
                placeholder="Jelaskan bahan, rasa, ukuran, atau keunggulan produk..."
            />

            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Gambar Saat Ini</p>
                <div class="mt-2 h-28 w-28 overflow-hidden rounded-xl border border-gray-200 bg-gray-100">
                    <img
                        src="{{ $product->image_url }}"
                        alt="{{ $product->name }}"
                        loading="lazy"
                        decoding="async"
                        onerror="this.onerror=null;this.src='{{ \App\Models\Product::fallbackImageUrl() }}';"
                        class="h-full w-full object-cover"
                    >
                </div>
            </div>

            <div>
                <label for="image" class="mb-1 block text-sm font-semibold text-neutral-700">Ganti Gambar (Opsional)</label>
                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                    aria-describedby="image-hint{{ $errors->has('image') ? ' image-error' : '' }}"
                    @error('image') aria-invalid="true" @enderror
                    class="block w-full cursor-pointer rounded-lg border bg-white text-sm text-neutral-600 file:mr-4 file:border-0 file:bg-primary-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-primary-700 hover:file:bg-primary-100 focus:outline-none focus:ring-2 focus:ring-primary-500 {{ $errors->has('image') ? 'border-danger-400' : 'border-neutral-300' }}"
                >
                <p id="image-hint" class="mt-1 text-xs text-neutral-500">Format JPG/PNG/WEBP, maksimal 2 MB. Biarkan kosong jika tidak mengganti gambar.</p>
                @error('image')
                    <p id="image-error" class="mt-1 text-xs font-medium text-danger-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                <x-button :href="route('admin.products.index')" variant="secondary" class="w-full sm:w-auto">Batal</x-button>
                <x-button type="submit" class="w-full sm:w-auto">Simpan Perubahan</x-button>
            </div>
        </form>
    </div>
@endsection

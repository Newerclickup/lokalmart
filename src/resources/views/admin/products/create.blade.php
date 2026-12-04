@extends('layouts.admin')

@section('title', 'Tambah Produk — Admin LokalMart')
@section('page_title', 'Tambah Produk')

@section('content')
    <div class="max-w-2xl space-y-4">
        <div>
            <h2 class="text-base font-bold text-gray-900">Informasi Produk</h2>
            <p class="mt-1 text-sm text-gray-500">Lengkapi data produk UMKM yang akan tampil di etalase LokalMart.</p>
        </div>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
            @csrf

            <x-select
                name="category_id"
                label="Kategori"
                placeholder="-- Pilih Kategori --"
                :options="$categories->pluck('name', 'id')->all()"
                :selected="old('category_id')"
                required
            />

            <x-input
                name="name"
                label="Nama Produk"
                :value="old('name')"
                required
                maxlength="150"
                placeholder="Contoh: Keripik Pisang Cokelat"
            />

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <x-input
                    name="price"
                    type="number"
                    label="Harga (Rp)"
                    :value="old('price')"
                    required
                    min="100"
                    step="1"
                    inputmode="numeric"
                    placeholder="Contoh: 15000"
                />

                <x-input
                    name="stock"
                    type="number"
                    label="Stok Awal"
                    :value="old('stock', 10)"
                    required
                    min="0"
                    step="1"
                    inputmode="numeric"
                />
            </div>

            <x-textarea
                name="description"
                label="Deskripsi Produk"
                :value="old('description')"
                rows="4"
                minlength="10"
                required
                hint="Minimal 10 karakter."
                placeholder="Jelaskan bahan, rasa, ukuran, atau keunggulan produk..."
            />

            <div>
                <label for="image" class="mb-1 block text-sm font-semibold text-neutral-700">Gambar Produk</label>
                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                    aria-describedby="image-hint{{ $errors->has('image') ? ' image-error' : '' }}"
                    @error('image') aria-invalid="true" @enderror
                    class="block w-full cursor-pointer rounded-lg border bg-white text-sm text-neutral-600 file:mr-4 file:border-0 file:bg-primary-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-primary-700 hover:file:bg-primary-100 focus:outline-none focus:ring-2 focus:ring-primary-500 {{ $errors->has('image') ? 'border-danger-400' : 'border-neutral-300' }}"
                >
                <p id="image-hint" class="mt-1 text-xs text-neutral-500">Format JPG/PNG/WEBP, maksimal 2 MB. Gambar akan dipotong persegi di etalase.</p>
                @error('image')
                    <p id="image-error" class="mt-1 text-xs font-medium text-danger-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                <x-button :href="route('admin.products.index')" variant="secondary" class="w-full sm:w-auto">Batal</x-button>
                <x-button type="submit" class="w-full sm:w-auto">Simpan Produk</x-button>
            </div>
        </form>
    </div>
@endsection

@extends('layouts.admin')

@section('title', 'Ubah Kategori — Admin LokalMart')
@section('page_title', 'Ubah Kategori')

@section('content')
    <div class="max-w-xl space-y-4">
        <div>
            <h2 class="text-base font-bold text-gray-900">Informasi Kategori</h2>
            <p class="mt-1 text-sm text-gray-500">Perbarui nama atau deskripsi kategori. Nama kategori harus tetap unik.</p>
        </div>

        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-5 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
            @csrf
            @method('PUT')

            <x-input
                name="name"
                label="Nama Kategori"
                :value="old('name', $category->name)"
                required
                maxlength="100"
                placeholder="Contoh: Makanan Ringan"
            />

            <x-textarea
                name="description"
                label="Deskripsi Singkat"
                :value="$category->description"
                rows="3"
                maxlength="500"
                hint="Maksimal 500 karakter."
                placeholder="Jelaskan singkat kategori ini..."
            />

            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
                <x-button :href="route('admin.categories.index')" variant="secondary" class="w-full sm:w-auto">Batal</x-button>
                <x-button type="submit" class="w-full sm:w-auto">Simpan Perubahan</x-button>
            </div>
        </form>
    </div>
@endsection

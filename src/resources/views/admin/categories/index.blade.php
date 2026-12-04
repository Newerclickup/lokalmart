@extends('layouts.admin')

@section('title', 'Kelola Kategori — Admin LokalMart')
@section('page_title', 'Kelola Kategori')

@section('content')
    <p class="text-sm text-gray-600">Atur kategori produk UMKM yang ditampilkan di etalase.</p>

    <div class="mt-4 flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
        <form action="{{ route('admin.categories.index') }}" method="GET" class="w-full rounded-2xl border border-gray-200 bg-white p-3 shadow-sm lg:max-w-xl">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end">
                <div class="w-full">
                    <x-input name="q" label="Cari kategori" :value="request('q')" placeholder="Nama kategori..." />
                </div>
                <div class="flex gap-2">
                    <x-button type="submit">Cari</x-button>
                    @if(request()->filled('q'))
                        <x-button :href="route('admin.categories.index')" variant="secondary">Reset</x-button>
                    @endif
                </div>
            </div>
            @if(request()->filled('q'))
                <p class="mt-2 text-xs font-medium text-amber-700">Pencarian kategori belum didukung backend; daftar belum difilter.</p>
            @endif
        </form>

        <x-button :href="route('admin.categories.create')" class="w-full shrink-0 sm:w-auto">+ Tambah Kategori</x-button>
    </div>

    @if($categories->isEmpty())
        <x-empty-state
            :title="request()->filled('q') ? 'Kategori tidak ditemukan' : 'Belum ada kategori'"
            :description="request()->filled('q') ? 'Coba kata kunci lain.' : 'Tambahkan kategori pertama untuk mengelompokkan produk UMKM di etalase.'"
        />
    @else
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b border-gray-200">
                        <tr>
                            <th scope="col" class="px-4 py-3.5 sm:px-5">Nama Kategori</th>
                            <th scope="col" class="hidden px-5 py-3.5 md:table-cell">Slug</th>
                            <th scope="col" class="hidden px-5 py-3.5 lg:table-cell">Deskripsi</th>
                            <th scope="col" class="hidden px-5 py-3.5 text-center md:table-cell">Jumlah Produk</th>
                            <th scope="col" class="px-4 py-3.5 text-right sm:px-5">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($categories as $category)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3.5 font-bold text-gray-900 sm:px-5">
                                    <div class="max-w-[180px] truncate sm:max-w-none">{{ $category->name }}</div>
                                    <div class="mt-0.5 text-xs text-gray-500 md:hidden">{{ $category->products_count }} produk</div>
                                </td>
                                <td class="hidden px-5 py-3.5 font-mono text-xs text-gray-500 md:table-cell">{{ $category->slug }}</td>
                                <td class="hidden max-w-xs truncate px-5 py-3.5 text-gray-600 lg:table-cell">{{ $category->description ?? '-' }}</td>
                                <td class="hidden px-5 py-3.5 text-center md:table-cell">
                                    <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-bold text-gray-800">
                                        {{ $category->products_count }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-right sm:px-5">
                                    <div class="flex items-center justify-end gap-2 whitespace-nowrap">
                                        <x-button :href="route('admin.categories.edit', $category)" variant="secondary" size="sm">
                                            Ubah
                                        </x-button>
                                        <x-button type="button" variant="danger" size="sm" data-confirm-open="delete-category-{{ $category->id }}">
                                            Hapus
                                        </x-button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($categories->hasPages())
                {{ $categories->links('pagination::tailwind') }}
            @endif
        </div>
    @endif

    @foreach($categories as $category)
        <x-confirm-modal
            id="delete-category-{{ $category->id }}"
            title="Hapus kategori?"
            description="Kategori {{ $category->name }} akan dihapus permanen. Pastikan tidak ada produk yang masih memakainya."
            confirm-label="Ya, hapus kategori"
            :action="route('admin.categories.destroy', $category)"
            method="DELETE"
        />
    @endforeach
@endsection

@extends('layouts.admin')

@section('title', 'Kelola Kategori — Admin LokalMart')
@section('page_title', 'Kelola Kategori')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-gray-600">Atur kategori produk UMKM yang ditampilkan di etalase.</p>
        <x-button :href="route('admin.categories.create')">+ Tambah Kategori</x-button>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3.5 sm:px-5">Nama Kategori</th>
                        <th class="hidden px-5 py-3.5 md:table-cell">Slug</th>
                        <th class="hidden px-5 py-3.5 lg:table-cell">Deskripsi</th>
                        <th class="hidden px-5 py-3.5 text-center md:table-cell">Jumlah Produk</th>
                        <th class="px-4 py-3.5 text-right sm:px-5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($categories as $category)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3.5 font-bold text-gray-900 sm:px-5">
                                <div class="max-w-[180px] truncate sm:max-w-none">{{ $category->name }}</div>
                                <div class="mt-0.5 text-xs text-gray-400 md:hidden">{{ $category->products_count }} produk</div>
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
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori {{ $category->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <x-button type="submit" variant="danger" size="sm">Hapus</x-button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-gray-500">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $categories->links() }}
    </div>
@endsection

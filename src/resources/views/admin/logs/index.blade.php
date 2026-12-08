@extends('layouts.admin')

@section('title', 'Log Aktivitas — Admin LokalMart')
@section('page_title', 'Log Aktivitas')

@section('content')
    <form action="{{ route('admin.logs.index') }}" method="GET" class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-end">
            <x-select name="action" label="Jenis Aktivitas" :selected="$actionFilter" placeholder="Semua Aktivitas">
                <option value="">Semua Aktivitas</option>
                <option value="stock_updated" @selected($actionFilter === 'stock_updated')>Perubahan Stok</option>
                <option value="status_changed" @selected($actionFilter === 'status_changed')>Perubahan Status Pesanan</option>
            </x-select>
            <div class="flex flex-col gap-2 sm:flex-row">
                <x-button type="submit" class="w-full sm:w-auto">Tampilkan</x-button>
                <x-button :href="route('admin.logs.index')" variant="secondary" class="w-full sm:w-auto">Reset</x-button>
            </div>
        </div>
    </form>

    @if($logs->isEmpty())
        <x-empty-state
            title="Belum ada log aktivitas"
            description="Log akan muncul saat stok produk diubah atau status pesanan diperbarui."
        />
    @else
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500">
                        <tr>
                            <th scope="col" class="px-4 py-3 sm:px-5">Waktu</th>
                            <th scope="col" class="px-4 py-3 sm:px-5">Aktivitas</th>
                            <th scope="col" class="px-4 py-3 sm:px-5">Objek</th>
                            <th scope="col" class="px-4 py-3 sm:px-5">Perubahan</th>
                            <th scope="col" class="hidden px-5 py-3 md:table-cell">Oleh</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($logs as $log)
                            @php
                                $objectLabel = match ($log->subject_type) {
                                    \App\Models\Product::class => $log->subject?->name ?? 'Produk dihapus',
                                    \App\Models\Order::class => $log->subject?->order_code ?? 'Pesanan dihapus',
                                    default => class_basename($log->subject_type) . ' #' . $log->subject_id,
                                };
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="whitespace-nowrap px-4 py-3 text-gray-500 sm:px-5">{{ $log->created_at->format('d M Y, H:i') }}</td>
                                <td class="px-4 py-3 sm:px-5">
                                    <span class="inline-flex rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $log->action === 'stock_updated' ? 'border-blue-200 bg-blue-50 text-blue-700' : 'border-indigo-200 bg-indigo-50 text-indigo-700' }}">
                                        {{ $log->action === 'stock_updated' ? 'Perubahan Stok' : 'Perubahan Status' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 font-semibold text-gray-900 sm:px-5">{{ $objectLabel }}</td>
                                <td class="px-4 py-3 text-gray-600 sm:px-5">
                                    <span class="text-gray-400 line-through">{{ $log->old_value ?? '—' }}</span>
                                    <span class="mx-1 text-gray-400">&rarr;</span>
                                    <span class="font-semibold text-gray-900">{{ $log->new_value ?? '—' }}</span>
                                </td>
                                <td class="hidden px-5 py-3 text-gray-700 md:table-cell">{{ $log->user?->name ?? 'Sistem' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($logs->hasPages())
                {{ $logs->links('pagination::tailwind') }}
            @endif
        </div>
    @endif
@endsection

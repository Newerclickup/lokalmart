@props([
    'dismissible' => true,
])

@php
    $types = [
        'success' => [
            'classes' => 'border-success-200 bg-success-50 text-success-800',
            'role' => 'status',
        ],
        'error' => [
            'classes' => 'border-danger-200 bg-danger-50 text-danger-800',
            'role' => 'alert',
        ],
        'warning' => [
            'classes' => 'border-warning-200 bg-warning-50 text-warning-800',
            'role' => 'alert',
        ],
        'info' => [
            'classes' => 'border-primary-200 bg-primary-50 text-primary-700',
            'role' => 'status',
        ],
    ];
@endphp

<div {{ $attributes->merge(['class' => 'space-y-2']) }}>
    @foreach($types as $key => $type)
        @if(session()->has($key))
            <div
                data-alert-box
                role="{{ $type['role'] }}"
                class="flex items-start justify-between gap-3 rounded-xl border px-4 py-3 text-sm shadow-sm {{ $type['classes'] }}"
            >
                <span>{{ session($key) }}</span>
                @if($dismissible)
                    <button type="button" data-dismiss-alert class="shrink-0 font-bold transition hover:opacity-75" aria-label="Tutup notifikasi">
                        &times;
                    </button>
                @endif
            </div>
        @endif
    @endforeach

    @if($errors->any())
        <div data-alert-box role="alert" class="flex items-start justify-between gap-3 rounded-xl border border-danger-200 bg-danger-50 px-4 py-3 text-sm text-danger-800 shadow-sm">
            <div>
                <div class="mb-1 font-semibold">Periksa kembali isian Anda:</div>
                <ul class="list-inside list-disc space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @if($dismissible)
                <button type="button" data-dismiss-alert class="shrink-0 font-bold transition hover:opacity-75" aria-label="Tutup notifikasi">
                    &times;
                </button>
            @endif
        </div>
    @endif
</div>

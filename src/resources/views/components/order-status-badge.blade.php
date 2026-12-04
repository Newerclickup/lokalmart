@props([
    'status' => null,
    'label' => null,
])

@php
    $styles = [
        \App\Models\Order::STATUS_PENDING_PAYMENT => 'bg-warning-100 text-warning-800 border-warning-200',
        \App\Models\Order::STATUS_PROCESSING => 'bg-primary-100 text-primary-700 border-primary-200',
        \App\Models\Order::STATUS_SHIPPED => 'bg-secondary-100 text-secondary-700 border-secondary-200',
        \App\Models\Order::STATUS_COMPLETED => 'bg-success-100 text-success-800 border-success-200',
        \App\Models\Order::STATUS_CANCELLED => 'bg-danger-100 text-danger-800 border-danger-200',
    ];

    $text = $label
        ?? (\App\Models\Order::statusLabels()[$status] ?? ucfirst(str_replace('_', ' ', (string) $status)));

    $classes = $styles[$status] ?? 'bg-neutral-100 text-neutral-700 border-neutral-200';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 whitespace-nowrap rounded-full border px-2.5 py-1 text-xs font-bold ' . $classes]) }}>
    {{ $text }}
</span>

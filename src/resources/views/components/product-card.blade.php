@props([
    'product',
    'variant' => 'default',
    'showAddToCart' => true,
])

@php
    $compact = $variant === 'compact';
    $isOutOfStock = $product->stock < 1;
    $lowStock = $product->stock > 0 && $product->stock <= 5;

    $stockTone = $isOutOfStock
        ? 'border-danger-200 bg-danger-50 text-danger-700'
        : ($lowStock
            ? 'border-warning-200 bg-warning-50 text-warning-800'
            : 'border-success-200 bg-success-50 text-success-700');

    $stockText = $isOutOfStock
        ? 'Stok Habis'
        : ($lowStock ? 'Sisa ' . $product->stock : 'Stok ' . $product->stock);
@endphp

<div class="group flex flex-col overflow-hidden rounded-xl border border-neutral-200 bg-white shadow-sm transition hover:border-primary-300 hover:shadow-md">
    <a href="{{ route('products.show', $product) }}" class="relative block aspect-square overflow-hidden bg-neutral-100">
        <img
            src="{{ $product->image_url }}"
            alt="{{ $product->name }}"
            loading="lazy"
            decoding="async"
            onerror="this.onerror=null;this.src='{{ \App\Models\Product::fallbackImageUrl() }}';"
            class="h-full w-full object-cover transition duration-300 {{ $isOutOfStock ? 'opacity-60' : '' }} {{ $compact ? '' : 'group-hover:scale-105' }}"
        >
    </a>

    <div class="flex flex-1 flex-col p-3.5">
        <span class="block truncate text-[11px] font-semibold uppercase tracking-wide text-primary-700">
            {{ $product->category?->name }}
        </span>
        <a
            href="{{ route('products.show', $product) }}"
            class="mt-1 line-clamp-2 text-sm font-bold text-neutral-900 transition hover:text-primary-700"
        >
            {{ $product->name }}
        </a>

        <div class="mt-auto pt-3">
            <div class="text-base font-extrabold text-primary-700 sm:text-lg">
                {{ $product->formatted_price }}
            </div>
            <div class="mt-2">
                <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[11px] font-bold {{ $stockTone }}">
                    {{ $stockText }}
                </span>
            </div>
        </div>
    </div>

    @if($showAddToCart && ! $compact)
        <div class="px-3.5 pb-3.5">
            @auth
                <form action="{{ route('cart.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <x-button
                        type="submit"
                        :variant="$isOutOfStock ? 'secondary' : 'primary'"
                        size="md"
                        class="w-full"
                        :disabled="$isOutOfStock"
                    >
                        {{ $isOutOfStock ? 'Stok Habis' : '+ Keranjang' }}
                    </x-button>
                </form>
            @else
                <x-button :href="route('products.show', $product)" variant="secondary" size="md" class="w-full">
                    Lihat Detail
                </x-button>
            @endauth
        </div>
    @endif
</div>

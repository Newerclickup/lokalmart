@props([
    'product',
    'variant' => 'default',
    'showAddToCart' => true,
])

@php
    $compact = $variant === 'compact';
    $isOutOfStock = $product->stock < 1;
@endphp

<div class="group flex flex-col overflow-hidden rounded-xl border border-neutral-200 bg-white shadow-sm transition hover:border-primary-300 hover:shadow-md">
    <a href="{{ route('products.show', $product) }}" class="relative block aspect-square overflow-hidden bg-neutral-100">
        <img
            src="{{ $product->image_url }}"
            alt="{{ $product->name }}"
            loading="lazy"
            class="h-full w-full object-cover transition duration-300 {{ $compact ? '' : 'group-hover:scale-105' }}"
        >

        @unless($compact)
            @if($product->stock === 0)
                <div class="absolute inset-0 flex items-center justify-center bg-black/50">
                    <span class="rounded-full bg-danger-600 px-3 py-1 text-xs font-bold text-white">Stok Habis</span>
                </div>
            @elseif($product->stock <= 5)
                <span class="absolute left-2 top-2 rounded-md bg-warning-700 px-2 py-0.5 text-[11px] font-bold text-white shadow">
                    Sisa {{ $product->stock }}
                </span>
            @endif
        @endunless
    </a>

    <div class="flex flex-1 flex-col p-3.5">
        <span class="block truncate text-[11px] font-semibold uppercase tracking-wide text-primary-700">
            {{ $product->category?->name }}
        </span>
        <a
            href="{{ route('products.show', $product) }}"
            class="mt-1 font-bold text-neutral-900 transition hover:text-primary-700 {{ $compact ? 'line-clamp-1 text-sm' : 'line-clamp-2 text-sm' }}"
        >
            {{ $product->name }}
        </a>

        <div class="mt-auto pt-3">
            <div class="text-base font-extrabold text-primary-700 sm:text-lg">
                {{ $product->formatted_price }}
            </div>
            @unless($compact)
                <div class="mt-1 flex items-center justify-between text-xs text-neutral-500">
                    <span>Stok: {{ $product->stock }}</span>
                </div>
            @endunless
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

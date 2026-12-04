@props([
    'title',
    'description' => null,
    'icon' => null,
])

<div class="rounded-2xl border border-neutral-200 bg-white p-10 text-center shadow-sm">
    @if($icon)
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-primary-50 text-primary-700">
            {{ $icon }}
        </div>
    @endif

    <h2 class="text-lg font-bold text-neutral-900">{{ $title }}</h2>

    @if($description)
        <p class="mx-auto mt-1 max-w-md text-sm text-neutral-500">{{ $description }}</p>
    @endif

    @if($slot->isNotEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>

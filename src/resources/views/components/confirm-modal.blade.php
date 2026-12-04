@props([
    'id',
    'title',
    'description' => null,
    'confirmLabel' => 'Ya, lanjutkan',
    'cancelLabel' => 'Batal',
    'variant' => 'danger',
    'action' => null,
    'method' => 'POST',
])

<dialog
    id="{{ $id }}"
    data-confirm-modal
    role="dialog"
    aria-modal="true"
    aria-labelledby="{{ $id }}-title"
    @if($description) aria-describedby="{{ $id }}-description" @endif
    class="m-auto w-[calc(100%-2rem)] max-w-md"
>
    <div class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-xl">
        <h2 id="{{ $id }}-title" class="text-lg font-bold text-neutral-900">{{ $title }}</h2>

        @if($description)
            <p id="{{ $id }}-description" class="mt-2 text-sm text-neutral-500">{{ $description }}</p>
        @endif

        <div class="mt-6 flex flex-wrap items-center justify-end gap-3">
            <x-button type="button" variant="secondary" data-confirm-close>
                {{ $cancelLabel }}
            </x-button>

            @if($action)
                <form action="{{ $action }}" method="POST">
                    @csrf
                    @if(! in_array(strtoupper($method), ['GET', 'POST'], true))
                        @method($method)
                    @endif
                    <x-button type="submit" :variant="$variant">
                        {{ $confirmLabel }}
                    </x-button>
                </form>
            @else
                {{ $slot }}
            @endif
        </div>
    </div>
</dialog>

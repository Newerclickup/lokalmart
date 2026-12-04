@props([
    'name',
    'label' => null,
    'options' => [],
    'selected' => null,
    'placeholder' => null,
    'hint' => null,
    'error' => null,
])

@php
    $id = $attributes->get('id', $name);
    $current = old($name, $selected);
    $message = $error ?? $errors->first($name);
    $hasError = filled($message);
    $hintId = $id . '-hint';
    $errorId = $id . '-error';
    $describedBy = trim(
        ($hint && ! $hasError ? $hintId . ' ' : '') .
        ($hasError ? $errorId : '')
    );

    $classes = 'min-h-[44px] w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-neutral-900 outline-none transition focus:ring-2 ' .
        ($hasError
            ? 'border-danger-400 focus:border-danger-600 focus:ring-danger-500'
            : 'border-neutral-300 focus:border-primary-600 focus:ring-primary-500');
@endphp

<div>
    @if($label)
        <label for="{{ $id }}" class="mb-1 block text-sm font-semibold text-neutral-700">
            {{ $label }}
            @if($attributes->get('required'))
                <span class="text-danger-600" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <select
        id="{{ $id }}"
        name="{{ $name }}"
        @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
        @if($hasError) aria-invalid="true" @endif
        {{ $attributes->except(['id', 'selected'])->merge(['class' => $classes]) }}
    >
        @if($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif

        @if($slot->isNotEmpty())
            {{ $slot }}
        @else
            @foreach($options as $value => $text)
                <option value="{{ $value }}" @selected((string) $current === (string) $value)>{{ $text }}</option>
            @endforeach
        @endif
    </select>

    @if($hint && ! $hasError)
        <p id="{{ $hintId }}" class="mt-1 text-xs text-neutral-500">{{ $hint }}</p>
    @endif

    @if($hasError)
        <p id="{{ $errorId }}" class="mt-1 text-xs font-medium text-danger-600">{{ $message }}</p>
    @endif
</div>

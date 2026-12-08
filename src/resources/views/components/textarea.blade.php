@props([
    'name',
    'label' => null,
    'rows' => 3,
    'hint' => null,
    'error' => null,
    'value' => null,
])

@php
    $id = $attributes->get('id', $name);
    $current = old($name, $value);
    $message = $error ?? $errors->first($name);
    $hasError = filled($message);
    $hintId = $id . '-hint';
    $errorId = $id . '-error';
    $describedBy = trim(
        ($hint && ! $hasError ? $hintId . ' ' : '') .
        ($hasError ? $errorId : '')
    );

    $classes = 'w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-neutral-900 outline-none transition placeholder:text-neutral-500 focus:ring-2 ' .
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

    <textarea
        id="{{ $id }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
        @if($hasError) aria-invalid="true" @endif
        {{ $attributes->except(['id', 'rows'])->merge(['class' => $classes]) }}
    >{{ $current }}</textarea>

    @if($hint && ! $hasError)
        <p id="{{ $hintId }}" class="mt-1 text-xs text-neutral-500">{{ $hint }}</p>
    @endif

    @if($hasError)
        <p id="{{ $errorId }}" class="mt-1 text-xs font-medium text-danger-600">{{ $message }}</p>
    @endif
</div>

@props([
    'label' => null,
    'name' => null,
    'value' => null,
    'error' => null,
    'rows' => 4,
])

@php
    $inputId = $attributes->get('id') ?? ($name ? str_replace(['[', ']'], ['-', ''], $name) : null);
    $errorMessage = $error ?? ($name ? $errors->first($name) : null);
@endphp

<div class="space-y-2">
    @if ($label)
        <x-ui.label :for="$inputId">{{ $label }}</x-ui.label>
    @endif

    <textarea
        @if ($inputId) id="{{ $inputId }}" @endif
        @if ($name) name="{{ $name }}" @endif
        rows="{{ $rows }}"
        {{ $attributes->merge(['class' => 'w-full rounded-xl border border-input bg-card px-4 py-3 text-sm text-foreground shadow-soft placeholder:text-muted-foreground focus-visible:border-ring']) }}
    >{{ $value ?? $slot }}</textarea>

    @if ($errorMessage)
        <p class="text-xs text-destructive" role="alert">{{ $errorMessage }}</p>
    @endif
</div>

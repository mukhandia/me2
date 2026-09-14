@props([
    'label' => null,
    'name' => null,
    'type' => 'text',
    'value' => null,
    'error' => null,
    'hint' => null,
])

@php
    $inputId = $attributes->get('id') ?? ($name ? str_replace(['[', ']'], ['-', ''], $name) : null);
    $errorMessage = $error ?? ($name ? $errors->first($name) : null);
@endphp

<div {{ $attributes->only('class')->merge(['class' => 'space-y-2']) }}>
    @if ($label)
        <x-ui.label :for="$inputId">{{ $label }}</x-ui.label>
    @endif

    <input
        @if ($inputId) id="{{ $inputId }}" @endif
        @if ($name) name="{{ $name }}" @endif
        type="{{ $type }}"
        @if ($value !== null) value="{{ $value }}" @endif
        {{ $attributes->except('class')->merge([
            'class' => 'min-h-11 w-full rounded-xl border border-input bg-card px-4 text-sm text-foreground shadow-soft placeholder:text-muted-foreground focus-visible:border-ring',
        ]) }}
    >

    @if ($hint && ! $errorMessage)
        <p class="text-xs text-muted-foreground">{{ $hint }}</p>
    @endif

    @if ($errorMessage)
        <p class="text-xs text-destructive" role="alert">{{ $errorMessage }}</p>
    @endif
</div>

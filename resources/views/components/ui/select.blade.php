@props([
    'label' => null,
    'name' => null,
    'error' => null,
    'hint' => null,
])

@php
    $inputId = $attributes->get('id') ?? ($name ? str_replace(['[', ']'], ['-', ''], $name) : null);
    $errorMessage = $error ?? ($name ? $errors->first($name) : null);
@endphp

<div class="space-y-2">
    @if ($label)
        <x-ui.label :for="$inputId">{{ $label }}</x-ui.label>
    @endif

    <select
        @if ($inputId) id="{{ $inputId }}" @endif
        @if ($name) name="{{ $name }}" @endif
        {{ $attributes->except('hint')->merge(['class' => 'min-h-11 w-full rounded-xl border border-input bg-card px-4 text-sm text-foreground shadow-soft focus-visible:border-ring']) }}
    >
        {{ $slot }}
    </select>

    @if ($hint && ! $errorMessage)
        <p class="text-xs text-muted-foreground">{{ $hint }}</p>
    @endif

    @if ($errorMessage)
        <p class="text-xs text-destructive" role="alert">{{ $errorMessage }}</p>
    @endif
</div>

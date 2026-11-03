@props([
    'label' => null,
    'name' => null,
    'type' => 'text',
    'value' => null,
    'error' => null,
    'hint' => null,
    'required' => false,
])

@php
    $inputId = $attributes->get('id') ?? ($name ? str_replace(['[', ']'], ['-', ''], $name) : null);
    $errorMessage = $error ?? ($name ? $errors->first($name) : null);
    $isRequired = filter_var($required, FILTER_VALIDATE_BOOLEAN);
    $isPassword = $type === 'password';
    $inputClass = 'min-h-11 w-full rounded-xl border border-input bg-card text-sm text-foreground shadow-soft placeholder:text-muted-foreground focus-visible:border-ring '.($isPassword ? 'px-4 pr-12' : 'px-4');
@endphp

<div {{ $attributes->only('class')->merge(['class' => 'space-y-2']) }}>
    @if ($label)
        <x-ui.label :for="$inputId">
            {{ $label }}@if ($isRequired)<span class="text-destructive" aria-hidden="true">*</span><span class="sr-only"> (required)</span>@endif
        </x-ui.label>
    @endif

    <div @class(['relative' => $isPassword])>
        <input
            @if ($inputId) id="{{ $inputId }}" @endif
            @if ($name) name="{{ $name }}" @endif
            type="{{ $type }}"
            @if ($value !== null) value="{{ $value }}" @endif
            @if ($isRequired) required @endif
            @if ($isPassword) data-password-input @endif
            {{ $attributes->except('class')->merge([
                'class' => $inputClass,
            ]) }}
        >

        @if ($isPassword)
            <button
                type="button"
                data-password-toggle
                class="absolute inset-y-0 right-0 grid w-11 place-items-center rounded-r-xl text-muted-foreground transition-colors hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring/25"
                aria-label="Show password"
                aria-pressed="false"
            >
                <span data-password-icon="show" class="grid place-items-center">
                    <x-icon name="eye" class="size-5" />
                </span>
                <span data-password-icon="hide" class="hidden place-items-center">
                    <x-icon name="eye-off" class="size-5" />
                </span>
            </button>
        @endif
    </div>

    @if ($hint && ! $errorMessage)
        <p class="text-xs text-muted-foreground">{{ $hint }}</p>
    @endif

    @if ($errorMessage)
        <p class="text-xs text-destructive" role="alert">{{ $errorMessage }}</p>
    @endif
</div>

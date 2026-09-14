@props([
    'variant' => 'muted',
])

@php
    $variants = [
        'muted' => 'bg-muted text-muted-foreground',
        'primary' => 'bg-primary/12 text-primary',
        'secondary' => 'bg-secondary/12 text-secondary',
        'accent' => 'bg-accent/30 text-accent-foreground',
        'ink' => 'bg-ink text-ink-foreground',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-3 py-1 text-xs font-medium '.($variants[$variant] ?? $variants['muted'])]) }}>
    {{ $slot }}
</span>

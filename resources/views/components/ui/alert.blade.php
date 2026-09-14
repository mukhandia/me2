@props([
    'variant' => 'info',
])

@php
    $variants = [
        'info' => 'border-primary/20 bg-primary/8 text-foreground',
        'success' => 'border-secondary/25 bg-secondary/10 text-foreground',
        'warning' => 'border-accent/40 bg-accent/15 text-accent-foreground',
        'danger' => 'border-destructive/25 bg-destructive/10 text-destructive',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-xl border px-4 py-3 text-sm '.($variants[$variant] ?? $variants['info']), 'role' => 'status']) }}>
    {{ $slot }}
</div>

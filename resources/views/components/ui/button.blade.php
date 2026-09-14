@props([
    'variant' => 'primary',
    'type' => 'button',
    'href' => null,
    'size' => 'md',
])

@php
    $base = 'inline-flex min-h-11 items-center justify-center gap-2 font-medium transition-colors focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50';
    $sizes = [
        'sm' => 'rounded-full px-4 text-sm',
        'md' => 'rounded-full px-5 text-sm',
        'lg' => 'rounded-full px-6 text-base',
    ];
    $variants = [
        'primary' => 'bg-primary text-primary-foreground hover:bg-primary/90',
        'secondary' => 'bg-secondary text-secondary-foreground hover:bg-secondary/90',
        'accent' => 'bg-accent text-accent-foreground hover:bg-accent/90',
        'outline' => 'border border-border bg-card text-foreground hover:bg-muted',
        'ghost' => 'text-foreground hover:bg-muted',
        'destructive' => 'bg-destructive text-destructive-foreground hover:bg-destructive/90',
        'ink' => 'bg-ink text-ink-foreground hover:bg-ink/90',
    ];
    $classes = $base.' '.($sizes[$size] ?? $sizes['md']).' '.($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif

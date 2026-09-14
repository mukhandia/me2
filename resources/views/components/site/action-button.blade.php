@props([
    'variant' => 'primary',
    'type' => 'submit',
    'class' => '',
])

@php
$base = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-full px-7 py-3.5 text-[0.95rem] font-medium transition-all duration-200 hover:-translate-y-0.5';
$variants = [
    'primary' => 'bg-primary text-primary-foreground shadow-soft hover:shadow-lift',
    'accent' => 'bg-accent text-accent-foreground shadow-soft hover:shadow-lift',
    'secondary' => 'bg-secondary text-secondary-foreground shadow-soft hover:shadow-lift',
    'outline' => 'border border-border bg-card text-foreground hover:border-primary/50',
    'ghostOnInk' => 'border border-ink-foreground/30 text-ink-foreground hover:border-accent hover:bg-ink-foreground/10',
];
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $base.' '.($variants[$variant] ?? $variants['primary']).' '.$class]) }}>
    {{ $slot }}
</button>

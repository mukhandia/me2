@props(['tone' => 'neutral'])

@php
$tones = [
    'neutral' => 'bg-surface text-muted-foreground',
    'good' => 'bg-secondary/12 text-secondary',
    'warn' => 'bg-accent/25 text-accent-foreground',
];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex rounded-full px-3 py-1 text-xs font-medium '.($tones[$tone] ?? $tones['neutral'])]) }}>
    {{ $slot }}
</span>

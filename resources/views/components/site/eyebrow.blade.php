@props(['tone' => 'primary'])

@php
$tones = [
    'primary' => 'text-primary',
    'accent' => 'text-accent',
    'secondary' => 'text-secondary',
];
@endphp

<p {{ $attributes->merge(['class' => 'eyebrow flex items-center gap-3 '.($tones[$tone] ?? $tones['primary'])]) }}>
    <span class="h-px w-8 shrink-0 bg-current opacity-60" aria-hidden="true"></span>
    <span class="min-w-0">{{ $slot }}</span>
</p>

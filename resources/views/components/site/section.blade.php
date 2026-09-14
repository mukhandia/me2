@props([
    'id' => null,
    'tone' => 'paper',
    'size' => 'default',
    'class' => '',
])

@php
$tones = [
    'paper' => 'bg-background text-foreground',
    'surface' => 'bg-surface text-foreground',
    'card' => 'bg-card text-card-foreground',
    'ink' => 'bg-ink text-ink-foreground',
];
$sizes = [
    'tight' => 'py-14 sm:py-16',
    'default' => 'py-20 sm:py-28 lg:py-32',
    'roomy' => 'py-24 sm:py-32 lg:py-40',
];
@endphp

<section @if($id) id="{{ $id }}" @endif {{ $attributes->merge(['class' => ($tones[$tone] ?? $tones['paper']).' '.($sizes[$size] ?? $sizes['default']).' '.$class]) }}>
    <x-site.container>
        {{ $slot }}
    </x-site.container>
</section>

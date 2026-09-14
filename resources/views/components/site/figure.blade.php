@props([
    'src',
    'alt',
    'ratio' => '4/3',
    'caption' => null,
    'priority' => false,
    'class' => '',
])

@php
$ratios = [
    '4/3' => 'aspect-[4/3]',
    '3/4' => 'aspect-[3/4]',
    '16/9' => 'aspect-video',
    '1/1' => 'aspect-square',
    '5/4' => 'aspect-[5/4]',
];
@endphp

<figure {{ $attributes->merge(['class' => $class]) }}>
    <div class="overflow-hidden rounded-2xl bg-surface shadow-lift">
        <img
            src="{{ $src }}"
            alt="{{ $alt }}"
            width="1600"
            height="1200"
            @if (! $priority) loading="lazy" @endif
            class="{{ $ratios[$ratio] ?? $ratios['4/3'] }} w-full object-cover transition-transform duration-[1200ms] ease-out hover:scale-[1.03]"
        >
    </div>
    @if ($caption)
        <figcaption class="mt-4 text-sm text-muted-foreground">{{ $caption }}</figcaption>
    @endif
</figure>

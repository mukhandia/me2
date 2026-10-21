@props([
    'src',
    'alt',
    'ratio' => '4/3',
    'caption' => null,
    'priority' => false,
    'essential' => false,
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
        @if (($lowDataMode ?? false) && ! $essential)
            <div class="{{ $ratios[$ratio] ?? $ratios['4/3'] }} grid place-items-center px-4 text-center text-sm text-muted-foreground" role="img" aria-label="{{ $alt }}">
                {{ __('security.image_hidden') }}
            </div>
        @else
            <img
                src="{{ $src }}"
                srcset="{{ $src }} 800w, {{ $src }} 1600w"
                sizes="(min-width: 1024px) 50vw, 100vw"
                alt="{{ $alt }}"
                width="1600"
                height="1200"
                @if (! $priority) loading="lazy" decoding="async" @else fetchpriority="high" @endif
                @if ($essential) data-essential="true" @endif
                class="{{ $ratios[$ratio] ?? $ratios['4/3'] }} w-full object-cover transition-transform duration-[1200ms] ease-out hover:scale-[1.03]"
            >
        @endif
    </div>
    @if ($caption)
        <figcaption class="mt-4 text-sm text-muted-foreground">{{ $caption }}</figcaption>
    @endif
</figure>

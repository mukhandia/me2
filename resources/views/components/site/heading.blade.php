@props([
    'as' => 'h2',
    'size' => 'lg',
    'class' => '',
])

@php
$sizes = [
    'sm' => 'text-2xl sm:text-3xl',
    'md' => 'text-3xl sm:text-4xl',
    'lg' => 'text-[2.125rem] sm:text-5xl lg:text-[3.5rem]',
    'xl' => 'text-[2.5rem] sm:text-6xl lg:text-[4.5rem]',
];
$tag = in_array($as, ['h1', 'h2', 'h3', 'h4'], true) ? $as : 'h2';
@endphp

<{{ $tag }} {{ $attributes->merge(['class' => 'font-display '.($sizes[$size] ?? $sizes['lg']).' '.$class]) }}>
    {{ $slot }}
</{{ $tag }}>

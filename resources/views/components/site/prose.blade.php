@props(['tone' => 'muted', 'class' => ''])

@php
$tones = [
    'muted' => 'text-muted-foreground',
    'ink' => 'text-ink-foreground/85',
];
@endphp

<div {{ $attributes->merge(['class' => 'measure space-y-6 text-[1.0625rem] leading-[1.85] '.($tones[$tone] ?? $tones['muted']).' '.$class]) }}>
    {{ $slot }}
</div>

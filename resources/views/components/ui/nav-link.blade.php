@props([
    'href',
    'active' => false,
])

<a
    href="{{ $href }}"
    @if ($active) aria-current="page" @endif
    {{ $attributes->merge([
        'class' => 'flex min-h-11 items-center gap-3 rounded-xl px-4 text-sm transition-colors '.($active
            ? 'bg-sidebar-accent text-sidebar-foreground'
            : 'text-sidebar-foreground/70 hover:bg-sidebar-accent/60'),
    ]) }}
>
    {{ $slot }}
</a>

@props([
    'tabs' => [],
    'active' => null,
    'label' => 'Filter by status',
])

@php
    /** @var list<array{value: string, label: string, href: string, count?: int|null}> $tabs */
@endphp

<nav
    {{ $attributes->merge(['class' => 'inline-flex max-w-full flex-wrap gap-1 rounded-2xl border border-border bg-muted/70 p-1']) }}
    role="tablist"
    aria-label="{{ $label }}"
>
    @foreach ($tabs as $tab)
        @php
            $value = (string) ($tab['value'] ?? '');
            $isActive = $active === $value;
            $count = $tab['count'] ?? null;
            $href = (string) ($tab['href'] ?? '#');
            $tabLabel = (string) ($tab['label'] ?? ucfirst($value));
        @endphp
        <a
            href="{{ $href }}"
            role="tab"
            aria-selected="{{ $isActive ? 'true' : 'false' }}"
            @class([
                'inline-flex min-h-10 items-center gap-2 rounded-xl px-3.5 text-sm font-medium transition-colors',
                'bg-primary text-primary-foreground shadow-sm' => $isActive,
                'text-muted-foreground hover:bg-card hover:text-foreground' => ! $isActive,
            ])
        >
            <span>{{ $tabLabel }}</span>
            @if ($count !== null)
                <span
                    @class([
                        'inline-flex min-w-5 items-center justify-center rounded-full px-1.5 py-0.5 text-[11px] font-semibold tabular-nums leading-none',
                        'bg-primary-foreground/20 text-primary-foreground' => $isActive,
                        'bg-background/80 text-foreground ring-1 ring-inset ring-border' => ! $isActive,
                    ])
                >
                    {{ $count }}
                </span>
            @endif
        </a>
    @endforeach
</nav>

@props(['current' => null, 'showStatus' => false])

@php
    $icons = [
        'assess' => 'clipboard-list',
        'diagnose' => 'search',
        'design' => 'lightbulb',
        'capacity' => 'graduation-cap',
        'implement' => 'settings',
        'measure' => 'chart-bar',
        'improve' => 'trending-up',
        'accelerate' => 'rocket',
    ];
@endphp

<ol
    class="relative grid gap-4 sm:grid-cols-2 lg:grid-cols-4"
    aria-label="{{ __('Assess, Diagnose, Design, Build Capacity, Implement, Measure, Improve, Accelerate with Technology') }}"
>
    @foreach (\App\Comic\ComicPracticeCycle::steps() as $step)
        @php
            $state = $current === $step['key'] ? 'current' : 'other';
            $icon = $icons[$step['key']] ?? 'compass';
            $isLast = $loop->last;
        @endphp
        <li
            data-cycle="{{ $step['key'] }}"
            data-phase="{{ $step['number'] }}"
            @class([
                'group relative flex h-full flex-col overflow-hidden rounded-2xl border p-5 shadow-soft transition-all duration-300',
                'border-primary bg-primary text-primary-foreground shadow-lift ring-2 ring-primary/20' => $state === 'current',
                'border-border bg-card text-foreground hover:-translate-y-1 hover:border-primary/40 hover:shadow-lift' => $state !== 'current',
            ])
        >
            <div
                @class([
                    'absolute inset-x-0 top-0 h-1',
                    'bg-accent' => $state === 'current',
                    'bg-gradient-to-r from-primary via-secondary to-accent opacity-80 transition-opacity group-hover:opacity-100' => $state !== 'current',
                ])
                aria-hidden="true"
            ></div>

            <div class="flex items-start justify-between gap-3">
                <span
                    @class([
                        'grid size-12 place-items-center rounded-2xl transition-colors',
                        'bg-primary-foreground/15 text-primary-foreground' => $state === 'current',
                        'bg-primary/8 text-primary group-hover:bg-primary group-hover:text-primary-foreground' => $state !== 'current',
                    ])
                >
                    <x-icon :name="$icon" class="size-5" />
                </span>

                <span
                    @class([
                        'font-display text-3xl leading-none tracking-tight',
                        'text-primary-foreground/35' => $state === 'current',
                        'text-primary/15 group-hover:text-primary/25' => $state !== 'current',
                    ])
                    aria-hidden="true"
                >
                    {{ str_pad((string) $step['number'], 2, '0', STR_PAD_LEFT) }}
                </span>
            </div>

            <p
                @class([
                    'mt-5 text-[0.7rem] font-medium tracking-[0.16em] uppercase',
                    'text-primary-foreground/70' => $state === 'current',
                    'text-muted-foreground' => $state !== 'current',
                ])
            >
                {{ __('Phase :number', ['number' => $step['number']]) }}
            </p>

            <p
                @class([
                    'mt-2 font-display text-xl leading-snug',
                    'text-primary-foreground' => $state === 'current',
                    'text-foreground' => $state !== 'current',
                ])
            >
                {{ __($step['label']) }}
            </p>

            @if ($showStatus && $state === 'current')
                <p class="mt-auto inline-flex items-center gap-2 pt-5 text-xs font-medium text-accent">
                    <span class="size-1.5 rounded-full bg-accent" aria-hidden="true"></span>
                    {{ __('Current phase') }}
                </p>
            @else
                <div class="mt-auto flex items-center justify-between pt-5">
                    <span
                        @class([
                            'h-px flex-1',
                            'bg-primary-foreground/20' => $state === 'current',
                            'bg-border' => $state !== 'current',
                        ])
                        aria-hidden="true"
                    ></span>
                    <span
                        @class([
                            'ml-3 grid size-8 place-items-center rounded-full border transition-colors',
                            'border-primary-foreground/25 text-primary-foreground/70' => $state === 'current',
                            'border-border text-muted-foreground group-hover:border-primary/40 group-hover:text-primary' => $state !== 'current',
                        ])
                        aria-hidden="true"
                    >
                        @if ($isLast)
                            <x-icon name="sparkles" class="size-3.5" />
                        @else
                            <x-icon name="arrow-right" class="size-3.5 transition-transform group-hover:translate-x-0.5" />
                        @endif
                    </span>
                </div>
            @endif
        </li>
    @endforeach
</ol>

@props(['current' => null])

<ol class="flex flex-wrap items-center gap-2" aria-label="{{ __('Assess, Design, Build, Implement, Measure, Improve') }}">
    @foreach (\App\Comic\ComicPracticeCycle::steps() as $step)
        <li
            data-cycle="{{ $step['key'] }}"
            @class([
                'rounded-full border px-4 py-2 text-sm font-medium',
                'border-secondary bg-secondary/15 text-foreground' => $current === $step['key'],
                'border-border text-muted-foreground' => $current !== $step['key'],
            ])
        >
            {{ __($step['label']) }}
        </li>
        @if (! $loop->last)
            <li aria-hidden="true" class="text-muted-foreground">→</li>
        @endif
    @endforeach
</ol>

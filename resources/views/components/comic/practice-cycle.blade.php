@props(['current' => null, 'showStatus' => false])

<ol class="grid gap-3 md:grid-cols-4" aria-label="{{ __('Assess, Diagnose, Design, Build Capacity, Implement, Measure, Improve, Accelerate with Technology') }}">
    @foreach (\App\Comic\ComicPracticeCycle::steps() as $step)
        @php
            $state = $current === $step['key'] ? 'current' : 'other';
        @endphp
        <li
            data-cycle="{{ $step['key'] }}"
            data-phase="{{ $step['number'] }}"
            @class([
                'rounded-xl border p-4',
                'border-secondary bg-secondary/15 text-foreground' => $state === 'current',
                'border-border text-muted-foreground' => $state !== 'current',
            ])
        >
            <p class="text-xs">{{ __('Phase :number', ['number' => $step['number']]) }}</p>
            <p class="mt-1 text-sm font-medium text-foreground">{{ __($step['label']) }}</p>
            @if ($showStatus && $state === 'current')
                <p class="mt-2 text-xs">{{ __('Current phase') }}</p>
            @endif
        </li>
    @endforeach
</ol>

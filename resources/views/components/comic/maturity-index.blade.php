@props(['maturity' => null])

@if (is_array($maturity) && ($maturity['score'] ?? null) !== null)
    <x-ui.card title="{{ __('CoMiC Maturity Index') }}">
        <p class="font-display text-3xl">{{ $maturity['stage'] }}</p>
        <p class="mt-2 text-sm text-muted-foreground">{{ number_format((float) $maturity['score'], 2) }} / 5 @if ($maturity['description']) · {{ $maturity['description'] }} @endif</p>
        <ul class="mt-4 space-y-1 text-sm">
            @foreach ($maturity['dimensions'] as $dimension)
                <li>{{ __($dimension['label']) }}: {{ $dimension['score'] === null ? __('Not measured') : number_format((float) $dimension['score'], 2) }}</li>
            @endforeach
        </ul>
    </x-ui.card>
@endif

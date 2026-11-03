@props(['entries' => []])

@foreach ($entries as $entry)
    <article id="guidance-{{ $entry['slug'] ?? 'item' }}" class="mt-4 rounded-xl border border-border bg-background p-4 text-sm">
        <h3 class="font-medium">{{ __($entry['title']) }}</h3>
        <p class="mt-2 text-xs text-muted-foreground">{{ __('CoMiC does not sell or supply equipment. This guidance helps the church decide. Any partner listed is independent.') }}</p>

        <h4 class="mt-4 font-medium">{{ __('Communication need') }}</h4>
        <p class="mt-1">{{ __($entry['purpose']) }}</p>

        <h4 class="mt-4 font-medium">{{ __('Minimum specification') }}</h4>
        <ul class="mt-1 list-disc space-y-1 pl-5">
            @foreach ($entry['checklist'] as $line)
                <li>{{ __($line) }}</li>
            @endforeach
        </ul>

        <h4 class="mt-4 font-medium">{{ __('Possible use cases') }}</h4>
        <ul class="mt-1 list-disc space-y-1 pl-5">
            @foreach ($entry['use_cases'] as $line)
                <li>{{ __($line) }}</li>
            @endforeach
        </ul>

        <h4 class="mt-4 font-medium">{{ __('Supporting equipment') }}</h4>
        <ul class="mt-1 list-disc space-y-1 pl-5">
            @foreach ($entry['equipment'] as $line)
                <li>{{ __($line) }}</li>
            @endforeach
        </ul>

        <h4 class="mt-4 font-medium">{{ __('Skills required') }}</h4>
        <ul class="mt-1 list-disc space-y-1 pl-5">
            @foreach ($entry['skills'] as $line)
                <li>{{ __($line) }}</li>
            @endforeach
        </ul>

        <h4 class="mt-4 font-medium">{{ __('Implementation pathway') }}</h4>
        <ol class="mt-1 list-decimal space-y-1 pl-5">
            @foreach ($entry['pathway'] as $line)
                <li>{{ __($line) }}</li>
            @endforeach
        </ol>

        <h4 class="mt-4 font-medium">{{ __('Trusted service partners') }}</h4>
        @if (($entry['partners'] ?? []) === [])
            <p class="mt-1 text-muted-foreground">{{ __('No trusted partner is approved for this area.') }}</p>
        @else
            <ul class="mt-1 space-y-1">
                @foreach ($entry['partners'] as $partner)
                    <li>
                        {{ $partner['name'] }}
                        <span class="text-muted-foreground">· {{ $partner['kind'] === 'expert' ? __('Approved expert') : __('Approved partner') }}</span>
                        @if (! empty($partner['url']))
                            · <a href="{{ $partner['url'] }}" class="underline">{{ $partner['url'] }}</a>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </article>
@endforeach

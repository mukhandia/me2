<x-layouts.site
    :title="__('Search').' | ME2 Foundation'"
    :description="__('Search CoMiC resources, courses, churches, trainers, mentors, events, tools, articles, and case studies.')"
>
    <div class="mx-auto w-full max-w-3xl px-4 py-12 sm:px-6 sm:py-16">
        <h1 class="font-display text-4xl text-foreground">{{ __('Search') }}</h1>
        <form method="GET" action="{{ route('search') }}" class="mt-6 space-y-4" role="search">
            <x-ui.input :label="__('Search')" name="q" :value="$term" required minlength="2" />
            <x-ui.select :label="__('Type')" name="type">
                @foreach ($types as $value => $label)
                    <option value="{{ $value }}" @selected($type === $value)>{{ $label }}</option>
                @endforeach
            </x-ui.select>
            <x-ui.button type="submit">{{ __('Search') }}</x-ui.button>
        </form>

        @if (mb_strlen($term) < 2)
            <p class="mt-8 text-sm text-muted-foreground">{{ __('Enter at least two characters.') }}</p>
        @else
            <p class="mt-8 text-sm text-muted-foreground">{{ __(':count results', ['count' => $results->count()]) }}</p>
            <ul class="mt-4 space-y-3">
                @forelse ($results as $result)
                    <li class="rounded-2xl border border-border bg-card p-4">
                        <p class="text-xs uppercase tracking-wide text-muted-foreground">{{ $result->typeLabel }}</p>
                        @if ($result->url)
                            <a href="{{ $result->url }}" class="mt-1 block font-medium hover:text-primary">{{ $result->title }}</a>
                        @else
                            <p class="mt-1 font-medium">{{ $result->title }}</p>
                        @endif
                        @if ($result->excerpt !== '')
                            <p class="mt-1 text-sm text-muted-foreground">{{ $result->excerpt }}</p>
                        @endif
                    </li>
                @empty
                    <li class="text-sm text-muted-foreground">{{ __('Nothing matched that search.') }}</li>
                @endforelse
            </ul>
        @endif
    </div>
</x-layouts.site>

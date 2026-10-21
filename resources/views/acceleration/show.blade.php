<x-layouts.site
    :title="$technology->name.' | '.__('CoMiC')"
    :description="$technology->summary ?: __('CoMiC technology guidance')"
>
    <article class="mx-auto w-full max-w-3xl px-4 py-12 sm:px-6 sm:py-16">
        <p class="text-sm text-muted-foreground">
            <a href="{{ route('comic.acceleration') }}" class="hover:text-primary">{{ __('Acceleration') }}</a>
            @if ($technology->category)
                <span> · {{ $technology->category->name }}</span>
            @endif
        </p>
        <h1 class="mt-3 font-display text-4xl text-foreground">{{ $technology->name }}</h1>
        @if ($technology->summary)
            <p class="mt-4 text-base text-muted-foreground">{{ $technology->summary }}</p>
        @endif
        @if ($technology->body)
            <div class="mt-6 whitespace-pre-line text-sm leading-relaxed text-foreground">{{ $technology->body }}</div>
        @endif
        @if ($technology->applications)
            <h2 class="mt-8 text-lg font-medium">{{ __('Where this helps') }}</h2>
            <ul class="mt-3 list-disc space-y-2 pl-5 text-sm text-muted-foreground">
                @foreach ($technology->applications as $application)
                    <li>{{ $application }}</li>
                @endforeach
            </ul>
        @endif
    </article>
</x-layouts.site>

<x-layouts.site
    :title="__('Acceleration').' | CoMiC'"
    :description="__('Guidance on AI, digital media, analytics, and automation for church communication.')"
>
    <div class="mx-auto w-full max-w-4xl px-4 py-12 sm:px-6 sm:py-16">
        <h1 class="font-display text-4xl text-foreground">{{ __('Acceleration technologies') }}</h1>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-muted-foreground">
            {{ __('Practical guidance churches can use as they adopt communication technology. Administrators can add new technologies without a code change.') }}
        </p>

        <div class="mt-10 space-y-10">
            @forelse ($categories as $category)
                <section>
                    <h2 class="text-2xl font-medium">{{ $category->name }}</h2>
                    @if ($category->summary)
                        <p class="mt-2 text-sm text-muted-foreground">{{ $category->summary }}</p>
                    @endif
                    <ul class="mt-4 space-y-3">
                        @forelse ($category->technologies as $technology)
                            <li>
                                <a href="{{ route('comic.acceleration.show', $technology) }}" class="block rounded-2xl border border-border bg-card p-4 hover:border-primary">
                                    <span class="font-medium">{{ $technology->name }}</span>
                                    @if ($technology->summary)
                                        <span class="mt-1 block text-sm text-muted-foreground">{{ $technology->summary }}</span>
                                    @endif
                                </a>
                            </li>
                        @empty
                            <li class="text-sm text-muted-foreground">{{ __('Guidance for this category is being prepared.') }}</li>
                        @endforelse
                    </ul>
                </section>
            @empty
                <p class="text-sm text-muted-foreground">{{ __('No technology guidance has been published yet.') }}</p>
            @endforelse
        </div>
    </div>
</x-layouts.site>

<x-layouts.site
    :title="__('Case studies').' | CoMiC'"
    :description="__('Stories of how CoMiC interventions have helped churches.')"
>
    <div class="mx-auto w-full max-w-4xl px-4 py-12 sm:px-6 sm:py-16">
        <h1 class="font-display text-4xl text-foreground">{{ __('Case studies and impact stories') }}</h1>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-muted-foreground">
            {{ __('Published stories include a recorded consent. Identifiable church information is not shown without that consent.') }}
        </p>
        <div class="mt-8 space-y-4">
            @forelse ($studies as $study)
                <a href="{{ route('comic.case-studies.show', $study) }}" class="block rounded-2xl border border-border bg-card p-5 hover:border-primary">
                    <h2 class="text-xl font-medium">{{ $study->title }}</h2>
                    <p class="mt-2 text-sm text-muted-foreground">{{ \Illuminate\Support\Str::limit($study->results, 180) }}</p>
                </a>
            @empty
                <p class="text-sm text-muted-foreground">{{ __('No published case studies yet.') }}</p>
            @endforelse
        </div>
    </div>
</x-layouts.site>

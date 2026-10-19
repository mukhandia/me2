<x-layouts.site
    title="CoMiC | ME2 Foundation"
    description="Public information about the CoMiC church communication programme."
>
    <div class="mx-auto w-full max-w-3xl px-4 py-12 sm:px-6 sm:py-16">
        <p class="eyebrow text-muted-foreground">Church communication</p>
        <h1 class="mt-3 font-display text-4xl text-foreground sm:text-5xl">CoMiC</h1>
        <p class="mt-4 max-w-2xl text-base leading-relaxed text-muted-foreground">
            CoMiC helps churches strengthen communication teams, training, and programme reporting.
            Public visitors can read this introduction and apply for their church to join.
        </p>

        <div class="mt-8 flex flex-wrap gap-3">
            <x-ui.button href="{{ route('comic.join') }}">Apply to join</x-ui.button>
            <x-ui.button href="{{ route('comic.home') }}" variant="outline">Programme overview</x-ui.button>
        </div>
    </div>
</x-layouts.site>

@props([
    'eyebrow',
    'title',
    'primaryHref',
    'primaryLabel',
    'secondaryHref' => null,
    'secondaryLabel' => null,
])

<section class="bg-ink text-ink-foreground">
    <x-site.container class="py-20 sm:py-24">
        <div class="mx-auto max-w-3xl text-center">
            <p class="eyebrow text-accent">{{ $eyebrow }}</p>
            <x-site.heading as="h2" size="lg" class="mt-6">{{ $title }}</x-site.heading>
            @isset($body)
                <div class="mx-auto mt-8 space-y-5 text-[1.0625rem] leading-[1.85] text-ink-foreground/85">
                    {{ $body }}
                </div>
            @endisset
            <div class="mt-10 flex flex-wrap justify-center gap-4">
                <x-site.action-link :href="$primaryHref" variant="accent">{{ $primaryLabel }}</x-site.action-link>
                @if ($secondaryHref && $secondaryLabel)
                    <x-site.action-link :href="$secondaryHref" variant="ghostOnInk">{{ $secondaryLabel }}</x-site.action-link>
                @endif
            </div>
        </div>
    </x-site.container>
</section>

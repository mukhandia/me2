@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'image' => null,
    'imageAlt' => '',
])

<section class="border-b border-border bg-surface">
    <x-site.container class="py-16 sm:py-20 lg:py-24">
        <div class="grid gap-12 lg:grid-cols-12 lg:items-center lg:gap-16">
            <div class="{{ $image ? 'lg:col-span-7' : 'lg:col-span-9' }}">
                @if ($eyebrow)
                    <div class="rise">
                        <x-site.eyebrow>{{ $eyebrow }}</x-site.eyebrow>
                    </div>
                @endif
                <x-site.heading as="h1" size="xl" class="rise {{ $eyebrow ? 'mt-6' : '' }}">{{ $title }}</x-site.heading>
                @if ($subtitle)
                    <p class="rise mt-6 font-display text-2xl italic text-primary sm:text-3xl">{{ $subtitle }}</p>
                @endif
                @isset($intro)
                    <div class="rise measure mt-7 space-y-5 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                        {{ $intro }}
                    </div>
                @endisset
                @isset($actions)
                    <div class="rise mt-9 flex flex-wrap gap-4">{{ $actions }}</div>
                @endisset
            </div>

            @if ($image)
                <div class="lg:col-span-5">
                    <div class="overflow-hidden rounded-2xl shadow-lift">
                        @if ($lowDataMode ?? false)
                            <div class="grid aspect-[4/3] place-items-center bg-surface px-4 text-center text-sm text-muted-foreground lg:aspect-[5/4]" role="img" aria-label="{{ $imageAlt }}">
                                {{ __('security.image_hidden') }}
                            </div>
                        @else
                            <img
                                src="{{ $image }}"
                                srcset="{{ $image }} 800w, {{ $image }} 1600w"
                                sizes="(min-width: 1024px) 40vw, 100vw"
                                alt="{{ $imageAlt }}"
                                width="1600"
                                height="1200"
                                loading="lazy"
                                decoding="async"
                                class="aspect-[4/3] w-full object-cover lg:aspect-[5/4]"
                            >
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </x-site.container>
</section>

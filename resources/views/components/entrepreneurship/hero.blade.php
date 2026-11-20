@props([
    'image' => null,
    'imageAlt' => null,
    'headline' => null,
    'subCopy' => null,
])

@php
    $image ??= asset('images/entrepreneurship.jpg');
    $imageAlt ??= __('A young entrepreneur reviewing her products with a business mentor');
    $headline ??= \App\Entrepreneurship\Content\EntrepreneurshipPage::headline();
    $subCopy ??= \App\Entrepreneurship\Content\EntrepreneurshipPage::subCopy();
    $philosophy = \App\Entrepreneurship\Content\EntrepreneurshipPage::philosophy();
@endphp

<section
    {{ $attributes->merge(['class' => 'relative isolate overflow-hidden bg-ink text-ink-foreground']) }}
    data-site-hero-ink
    aria-labelledby="entrepreneurship-hero-heading"
>
    <img
        src="{{ $image }}"
        alt="{{ $imageAlt }}"
        width="1920"
        height="1280"
        class="ent-hero-media absolute inset-0 size-full object-cover object-center"
        fetchpriority="high"
        decoding="async"
    >

    {{-- Navy gradient scrim: type stays readable; image remains the dominant plane --}}
    <div
        class="absolute inset-0 bg-gradient-to-b from-ink/92 via-ink/78 to-ink/96 lg:bg-gradient-to-r lg:from-ink/96 lg:via-ink/78 lg:to-ink/38"
        aria-hidden="true"
    ></div>

    {{-- Atmospheric navy overlays: depth without floating badges or chips --}}
    <div
        class="ent-atmosphere pointer-events-none absolute inset-0"
        aria-hidden="true"
    ></div>
    <div
        class="pointer-events-none absolute -left-1/4 top-0 h-[70%] w-[70%] bg-[radial-gradient(ellipse_at_center,color-mix(in_oklab,var(--color-accent)_14%,transparent)_0%,transparent_68%)] opacity-70"
        aria-hidden="true"
    ></div>
    <div
        class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-ink via-ink/80 to-transparent"
        aria-hidden="true"
    ></div>

    @isset($breadcrumb)
        <div class="absolute inset-x-0 top-0 z-10">
            {{ $breadcrumb }}
        </div>
    @endisset

    <x-site.container class="relative flex min-h-[min(88vh,52rem)] flex-col justify-end pb-14 pt-28 sm:pb-16 sm:pt-32 lg:justify-center lg:pb-24 lg:pt-36">
        <div class="max-w-2xl">
            <p class="ent-fade-up font-display text-[1.65rem] leading-none tracking-tight text-ink-foreground sm:text-[1.85rem] lg:text-[2.05rem]">
                {{ __('Entrepreneurship') }}
            </p>

            <p class="ent-fade-up ent-fade-up-delay-1 mt-4 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-[0.7rem] font-semibold tracking-[0.24em] text-ink-foreground/65 uppercase sm:text-[0.75rem]">
                @foreach ($philosophy as $word)
                    <span>{{ $word }}</span>
                    @unless ($loop->last)
                        <span class="text-accent/70" aria-hidden="true">·</span>
                    @endunless
                @endforeach
            </p>

            <span class="ent-rule mt-6 block h-px w-20 bg-accent" aria-hidden="true"></span>

            <h1
                id="entrepreneurship-hero-heading"
                class="ent-fade-up ent-fade-up-delay-2 mt-6 font-display text-[1.95rem] leading-[1.15] tracking-tight text-balance text-ink-foreground/95 sm:text-[2.65rem] lg:text-[3.1rem]"
            >
                {{ $headline }}
            </h1>

            <p class="ent-fade-up ent-fade-up-delay-2 mt-5 max-w-xl text-[1.05rem] leading-[1.75] text-ink-foreground/75 sm:text-[1.125rem]">
                {{ $subCopy }}
            </p>

            <div class="ent-fade-up ent-fade-up-delay-3 mt-10 flex flex-wrap items-center gap-3 sm:gap-4">
                <a
                    href="#skills-camps"
                    class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full bg-ink-foreground px-8 py-3.5 text-[0.95rem] font-semibold text-ink shadow-soft transition-all duration-200 hover:-translate-y-0.5 hover:bg-white hover:shadow-lift focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                >
                    {{ __('Join a Skills Camp') }}
                </a>
                <a
                    href="#submit-idea"
                    class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full border border-ink-foreground/25 bg-ink-foreground/[0.04] px-7 py-3.5 text-[0.95rem] font-medium text-ink-foreground/90 backdrop-blur-[2px] transition-all duration-200 hover:-translate-y-0.5 hover:border-ink-foreground/50 hover:bg-ink-foreground/10 hover:text-ink-foreground focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink-foreground"
                >
                    {{ __('Submit an Enterprise Idea') }}
                </a>
            </div>
        </div>
    </x-site.container>
</section>

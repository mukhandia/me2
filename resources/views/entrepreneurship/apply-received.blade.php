<x-layouts.site
    :title="__('Submission received')"
    palette="entrepreneurship"
    :navy-hero="true"
>
    <section class="relative isolate overflow-hidden bg-ink text-ink-foreground" data-site-hero-ink>
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top,color-mix(in_oklab,var(--color-primary)_22%,transparent),transparent_60%)]" aria-hidden="true"></div>
        <x-site.container class="relative flex min-h-[min(70vh,36rem)] flex-col items-center justify-center py-20 text-center sm:py-24">
            <p class="ent-fade-up eyebrow text-accent">{{ __('Entrepreneurship') }}</p>
            <span class="ent-rule mx-auto mt-5 block h-px w-14 bg-accent/80" aria-hidden="true"></span>
            <h1 class="ent-fade-up ent-fade-up-delay-1 mt-6 max-w-2xl font-display text-[2.15rem] leading-[1.12] tracking-tight text-balance sm:text-5xl">
                {{ __('Submission received') }}
            </h1>
            <p class="ent-fade-up ent-fade-up-delay-2 mt-6 max-w-xl text-[1.05rem] leading-[1.75] text-ink-foreground/78">
                {{ __('Thank you, :name. Your reference is :ref.', ['name' => $application->full_name, 'ref' => $application->reference]) }}
            </p>

            <div class="ent-fade-up ent-fade-up-delay-2 mt-8 w-full max-w-md overflow-hidden rounded-2xl border border-ink-foreground/15 bg-ink-foreground/5 px-6 py-6 shadow-soft">
                <p class="text-[0.7rem] font-semibold tracking-[0.18em] text-accent uppercase">{{ __('Reference') }}</p>
                <p class="mt-2 font-display text-2xl tracking-wide text-ink-foreground sm:text-3xl">{{ $application->reference }}</p>
                <p class="mt-3 text-sm leading-relaxed text-ink-foreground/60">
                    {{ __('Keep this reference for your records and any follow-up with ME2.') }}
                </p>
            </div>

            <p class="ent-fade-up ent-fade-up-delay-3 mt-8 max-w-xl text-[0.95rem] leading-relaxed text-ink-foreground/65">
                {{ __('This confirms receipt only. Submission does not constitute approval or a promise of funding. Programme staff will review completeness and may contact you for further information.') }}
            </p>

            <div class="ent-fade-up ent-fade-up-delay-3 mt-10 flex flex-wrap items-center justify-center gap-3 sm:gap-4">
                <x-site.action-link :href="route('pillars.entrepreneurship')" variant="accent">{{ __('Return to Entrepreneurship') }}</x-site.action-link>
                <a
                    href="{{ route('pillars.entrepreneurship').'#skills-camps' }}"
                    class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full border border-ink-foreground/40 px-7 py-3.5 text-[0.95rem] font-medium text-ink-foreground transition-all duration-200 hover:-translate-y-0.5 hover:border-ink-foreground hover:bg-ink-foreground/10"
                >
                    {{ __('Explore Skills Camps') }}
                </a>
            </div>
        </x-site.container>
    </section>
</x-layouts.site>

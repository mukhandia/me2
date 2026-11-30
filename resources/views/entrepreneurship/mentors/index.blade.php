<x-layouts.site
    :title="__('Entrepreneurship Mentors')"
    palette="entrepreneurship"
    :navy-hero="true"
>
    <section class="relative isolate overflow-hidden bg-ink text-ink-foreground" data-site-hero-ink>
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,color-mix(in_oklab,var(--color-primary)_26%,transparent),transparent_55%)]" aria-hidden="true"></div>
        <x-site.container class="relative pt-16 pb-14 sm:pt-20 sm:pb-16">
            <nav aria-label="{{ __('Breadcrumb') }}" class="ent-fade-up">
                <ol class="flex flex-wrap items-center gap-2 text-[0.8rem] text-ink-foreground/65">
                    <li><a href="{{ route('pillars.entrepreneurship') }}" class="hover:text-ink-foreground">{{ __('Entrepreneurship') }}</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="font-medium text-ink-foreground">{{ __('Mentors') }}</li>
                </ol>
            </nav>

            <p class="ent-fade-up ent-fade-up-delay-1 eyebrow mt-8 text-accent">{{ __('Mentorship') }}</p>
            <span class="ent-rule mt-5 block h-px w-14 bg-accent/80" aria-hidden="true"></span>
            <h1 class="ent-fade-up ent-fade-up-delay-2 mt-6 max-w-3xl font-display text-[2.15rem] leading-[1.12] tracking-tight text-balance sm:text-5xl lg:text-[3.25rem]">
                {{ __('Book a Session with a Mentor') }}
            </h1>
            <p class="ent-fade-up ent-fade-up-delay-2 mt-5 max-w-2xl text-[1.05rem] leading-[1.75] text-ink-foreground/78 sm:text-[1.125rem]">
                {{ __('Connect with mentors for personalised guidance. Session fees and availability are set by ME2. Booking is confirmed only after successful payment.') }}
            </p>
        </x-site.container>
    </section>

    <x-site.section tone="paper" size="tight" class="border-b border-border">
        <form method="GET" class="mx-auto flex max-w-4xl flex-col gap-4 rounded-2xl border border-border/80 bg-surface/70 p-4 shadow-soft sm:flex-row sm:flex-wrap sm:items-end sm:p-5">
            <div class="min-w-0 flex-1 sm:min-w-[14rem]">
                <x-ui.input name="q" :label="__('Search')" :value="$q" />
            </div>
            <div class="min-w-0 flex-1 sm:min-w-[14rem]">
                <x-ui.input name="expertise" :label="__('Expertise / topic')" :value="$expertise" />
            </div>
            <x-ui.button type="submit" variant="primary">{{ __('Filter') }}</x-ui.button>
        </form>
    </x-site.section>

    <x-site.section tone="surface" size="default">
        <div class="mx-auto max-w-4xl">
            <div class="mb-8 flex items-end justify-between gap-4">
                <div>
                    <p class="eyebrow text-primary">{{ __('Directory') }}</p>
                    <h2 class="mt-2 font-display text-2xl text-foreground sm:text-3xl">{{ __('Available mentors') }}</h2>
                </div>
                @if ($mentors->count())
                    <p class="rounded-full border border-primary/15 bg-primary/[0.05] px-3.5 py-1.5 text-sm text-primary">
                        {{ trans_choice(':count mentor|:count mentors', $mentors->count(), ['count' => $mentors->count()]) }}
                    </p>
                @endif
            </div>

            <div class="space-y-4">
                @forelse ($mentors as $mentor)
                    <article class="group grid gap-5 rounded-2xl border border-border/80 bg-card px-5 py-5 shadow-soft transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/35 hover:shadow-lift sm:grid-cols-[minmax(0,1fr)_auto] sm:items-center sm:gap-8 sm:px-6 sm:py-6">
                        <div class="min-w-0">
                            <div class="flex items-start gap-4">
                                <span class="mt-0.5 flex size-11 shrink-0 items-center justify-center rounded-full bg-primary/10 font-display text-lg text-primary" aria-hidden="true">
                                    {{ strtoupper(mb_substr($mentor->name, 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <h3 class="font-display text-xl text-foreground transition-colors group-hover:text-primary sm:text-2xl">
                                        <a href="{{ route('entrepreneurship.mentors.show', $mentor) }}" class="focus-visible:outline-none">
                                            {{ $mentor->name }}
                                        </a>
                                    </h3>
                                    <div class="mt-3 flex flex-wrap gap-2">
                                        <span class="rounded-full border border-border bg-surface px-3 py-1 text-xs font-medium text-foreground">
                                            {{ $mentor->duration_minutes }} {{ __('min') }}
                                        </span>
                                        <span class="rounded-full border border-border bg-surface px-3 py-1 text-xs font-medium text-foreground">
                                            {{ __(ucfirst($mentor->session_format)) }}
                                        </span>
                                        <span class="rounded-full border border-primary/20 bg-primary/[0.06] px-3 py-1 text-xs font-semibold text-primary">
                                            {{ $mentor->fee }} {{ $mentor->currency }}
                                        </span>
                                    </div>
                                    @if ($mentor->expertise)
                                        <p class="mt-3 max-w-2xl text-[0.95rem] leading-relaxed text-muted-foreground">
                                            {{ implode(' · ', $mentor->expertise) }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="shrink-0 sm:self-center">
                            <x-site.action-link :href="route('entrepreneurship.mentors.show', $mentor)" variant="primary" class="!px-6 !py-3 !text-sm">
                                {{ __('View profile') }}
                            </x-site.action-link>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-primary/25 bg-primary/[0.03] px-6 py-14 text-center">
                        <p class="mx-auto max-w-md text-[1.05rem] leading-relaxed text-muted-foreground">
                            {{ __('No published mentors are available yet.') }}
                        </p>
                        <div class="mt-7">
                            <x-site.action-link :href="route('pillars.entrepreneurship')" variant="primary">
                                {{ __('Back to Entrepreneurship') }}
                            </x-site.action-link>
                        </div>
                    </div>
                @endforelse
            </div>

        </div>
    </x-site.section>
</x-layouts.site>

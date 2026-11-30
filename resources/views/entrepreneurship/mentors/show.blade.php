<x-layouts.site
    :title="$mentor->name"
    palette="entrepreneurship"
    :navy-hero="true"
>
    <section class="relative isolate overflow-hidden bg-ink text-ink-foreground" data-site-hero-ink>
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,color-mix(in_oklab,var(--color-primary)_22%,transparent),transparent_55%)]" aria-hidden="true"></div>
        <x-site.container class="relative pt-16 pb-14 sm:pt-20 sm:pb-16">
            <a href="{{ route('entrepreneurship.mentors.index') }}" class="ent-fade-up inline-flex text-sm text-ink-foreground/70 underline-offset-4 transition-colors hover:text-ink-foreground hover:underline">
                {{ __('All mentors') }}
            </a>

            <p class="ent-fade-up ent-fade-up-delay-1 eyebrow mt-8 text-accent">{{ __('Mentor profile') }}</p>
            <span class="ent-rule mt-5 block h-px w-14 bg-accent/80" aria-hidden="true"></span>
            <h1 class="ent-fade-up ent-fade-up-delay-2 mt-6 max-w-3xl font-display text-[2.15rem] leading-[1.12] tracking-tight text-balance sm:text-5xl lg:text-[3.1rem]">
                {{ $mentor->name }}
            </h1>
            <div class="ent-fade-up ent-fade-up-delay-2 mt-6 flex flex-wrap gap-2">
                <span class="rounded-full border border-ink-foreground/20 bg-ink-foreground/8 px-3.5 py-1.5 text-sm text-ink-foreground/90">
                    {{ $mentor->duration_minutes }} {{ __('minutes') }}
                </span>
                <span class="rounded-full border border-ink-foreground/20 bg-ink-foreground/8 px-3.5 py-1.5 text-sm text-ink-foreground/90">
                    {{ __(ucfirst($mentor->session_format)) }}
                </span>
                <span class="rounded-full border border-accent/35 bg-accent/15 px-3.5 py-1.5 text-sm font-medium text-accent">
                    {{ $mentor->fee }} {{ $mentor->currency }}
                </span>
            </div>
        </x-site.container>
    </section>

    <x-site.section tone="paper" size="default">
        <div class="mx-auto grid max-w-4xl gap-10 lg:grid-cols-[minmax(0,1.4fr)_minmax(15rem,0.75fr)] lg:gap-12">
            <div class="space-y-8">
                @if ($mentor->background)
                    <div class="rounded-2xl border border-border/80 bg-surface/50 px-5 py-6 shadow-soft sm:px-6 sm:py-7">
                        <h2 class="font-display text-2xl text-foreground sm:text-3xl">{{ __('Background') }}</h2>
                        <p class="mt-4 text-[1.0625rem] leading-[1.85] text-muted-foreground">{{ $mentor->background }}</p>
                    </div>
                @endif

                @if ($mentor->expertise)
                    <div>
                        <h2 class="font-display text-xl text-foreground sm:text-2xl">{{ __('Expertise') }}</h2>
                        <ul class="mt-4 flex flex-wrap gap-2" role="list">
                            @foreach ($mentor->expertise as $item)
                                <li class="rounded-full border border-primary/15 bg-primary/[0.05] px-3.5 py-1.5 text-sm text-foreground">{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($mentor->guidance_areas)
                    <div>
                        <h2 class="font-display text-xl text-foreground sm:text-2xl">{{ __('Guidance areas') }}</h2>
                        <ul class="mt-4 space-y-2.5" role="list">
                            @foreach ($mentor->guidance_areas as $area)
                                <li class="flex gap-3 rounded-xl border border-border/70 bg-card/80 px-4 py-3 text-[0.95rem] leading-relaxed text-muted-foreground">
                                    <span class="mt-[0.55em] size-1.5 shrink-0 rotate-45 bg-primary" aria-hidden="true"></span>
                                    <span>{{ $area }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <aside class="h-fit overflow-hidden rounded-2xl border border-border/80 bg-card shadow-soft">
                <div class="border-b border-border/70 bg-primary/[0.05] px-6 py-5">
                    <p class="text-[0.7rem] font-semibold tracking-[0.18em] text-primary uppercase">{{ __('Session') }}</p>
                    <p class="mt-2 font-display text-2xl text-foreground">{{ $mentor->fee }} {{ $mentor->currency }}</p>
                </div>
                <dl class="space-y-4 px-6 py-5 text-sm">
                    <div>
                        <dt class="text-muted-foreground">{{ __('Duration') }}</dt>
                        <dd class="mt-1 font-medium text-foreground">{{ $mentor->duration_minutes }} {{ __('minutes') }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">{{ __('Format') }}</dt>
                        <dd class="mt-1 font-medium text-foreground">{{ __(ucfirst($mentor->session_format)) }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">{{ __('Fee') }}</dt>
                        <dd class="mt-1 font-medium text-foreground">{{ $mentor->fee }} {{ $mentor->currency }}</dd>
                    </div>
                </dl>
                <p class="border-t border-border/70 px-6 py-4 text-xs leading-relaxed text-muted-foreground">
                    {{ __('Booking is confirmed only after successful payment.') }}
                </p>
            </aside>
        </div>
    </x-site.section>

    <x-site.section tone="surface" size="default">
        <div class="mx-auto max-w-4xl">
            <header class="mb-6">
                <p class="eyebrow text-primary">{{ __('Availability') }}</p>
                <h2 class="mt-2 font-display text-2xl text-foreground sm:text-3xl">{{ __('Available sessions') }}</h2>
            </header>

            <div class="space-y-3">
                @forelse ($slots as $slot)
                    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-border/80 bg-card px-5 py-4 shadow-soft transition-colors hover:border-primary/30 sm:px-6">
                        <div>
                            <p class="font-medium text-foreground">{{ $slot->starts_at->timezone(config('app.timezone'))->toDayDateTimeString() }}</p>
                            <p class="mt-1 text-sm text-muted-foreground">{{ __('Until') }} {{ $slot->ends_at->format('H:i') }}</p>
                        </div>
                        <x-site.action-link :href="route('entrepreneurship.mentors.book', [$mentor, $slot])" variant="primary" class="!px-6 !py-3 !text-sm">
                            {{ __('Book this slot') }}
                        </x-site.action-link>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-primary/25 bg-primary/[0.03] px-6 py-10 text-center">
                        <p class="text-muted-foreground">{{ __('No open slots right now.') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </x-site.section>
</x-layouts.site>

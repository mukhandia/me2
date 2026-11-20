<x-layouts.site
    :title="__('My mentorship bookings')"
    palette="entrepreneurship"
    :navy-hero="true"
>
    <section class="relative isolate overflow-hidden bg-ink text-ink-foreground" data-site-hero-ink>
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,color-mix(in_oklab,var(--color-primary)_22%,transparent),transparent_55%)]" aria-hidden="true"></div>
        <x-site.container class="relative pt-16 pb-12 sm:pt-20 sm:pb-14">
            <nav aria-label="{{ __('Breadcrumb') }}" class="ent-fade-up">
                <ol class="flex flex-wrap items-center gap-2 text-[0.8rem] text-ink-foreground/65">
                    <li><a href="{{ route('entrepreneurship.mentors.index') }}" class="hover:text-ink-foreground">{{ __('Mentors') }}</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="font-medium text-ink-foreground">{{ __('My bookings') }}</li>
                </ol>
            </nav>

            <p class="ent-fade-up ent-fade-up-delay-1 eyebrow mt-8 text-accent">{{ __('Mentorship') }}</p>
            <span class="ent-rule mt-5 block h-px w-14 bg-accent/80" aria-hidden="true"></span>
            <h1 class="ent-fade-up ent-fade-up-delay-2 mt-6 max-w-2xl font-display text-[2.15rem] leading-[1.12] tracking-tight text-balance sm:text-4xl lg:text-5xl">
                {{ __('My mentorship bookings') }}
            </h1>
            <p class="ent-fade-up ent-fade-up-delay-2 mt-5 max-w-xl text-[1.05rem] leading-[1.75] text-ink-foreground/78">
                {{ __('Track session status and open a booking for details, payment, or policy actions.') }}
            </p>
        </x-site.container>
    </section>

    <x-site.section tone="paper" size="default" class="!pt-10 sm:!pt-12">
        <div class="mx-auto max-w-3xl">
            <div class="space-y-4">
                @forelse ($bookings as $booking)
                    <article class="flex flex-col gap-4 rounded-2xl border border-border/80 bg-card px-5 py-5 shadow-soft transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/30 hover:shadow-lift sm:flex-row sm:items-center sm:justify-between sm:gap-8 sm:px-6 sm:py-6">
                        <div class="min-w-0">
                            <h2 class="font-display text-xl text-foreground sm:text-2xl">{{ $booking->mentor->name }}</h2>
                            <p class="mt-1.5 text-sm text-muted-foreground">
                                <span class="font-medium text-foreground">{{ $booking->reference }}</span>
                                <span class="mx-2 text-border" aria-hidden="true">·</span>
                                <span>{{ $booking->starts_at->toDayDateTimeString() }}</span>
                            </p>
                            <p class="mt-3 flex flex-wrap gap-2 text-xs">
                                <span class="rounded-full border border-primary/20 bg-primary/[0.06] px-3 py-1 font-medium text-primary">
                                    {{ __('Booking') }}: {{ $booking->booking_status->value }}
                                </span>
                                <span class="rounded-full border border-border bg-surface px-3 py-1 text-foreground">
                                    {{ __('Payment') }}: {{ $booking->payment_status->value }}
                                </span>
                            </p>
                        </div>
                        <x-site.action-link
                            :href="route('entrepreneurship.mentors.booking.show', $booking)"
                            variant="primary"
                            class="!shrink-0 !px-5 !py-2.5 !text-sm"
                        >
                            {{ __('View') }}
                        </x-site.action-link>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-primary/25 bg-primary/[0.03] px-6 py-14 text-center">
                        <p class="text-[1.05rem] text-muted-foreground">{{ __('No bookings yet.') }}</p>
                        <div class="mt-7">
                            <x-site.action-link :href="route('entrepreneurship.mentors.index')" variant="primary">
                                {{ __('Browse mentors') }}
                            </x-site.action-link>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </x-site.section>
</x-layouts.site>

@php
    use Illuminate\Support\Facades\URL;
    $successUrl = URL::temporarySignedRoute(
        'entrepreneurship.mentors.payment.complete',
        now()->addHours(2),
        ['booking' => $booking],
    );
    $failUrl = $successUrl;
@endphp

<x-layouts.site
    :title="__('Complete mentorship payment')"
    palette="entrepreneurship"
    :navy-hero="true"
>
    <section class="relative isolate overflow-hidden bg-ink text-ink-foreground" data-site-hero-ink>
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,color-mix(in_oklab,var(--color-primary)_22%,transparent),transparent_55%)]" aria-hidden="true"></div>
        <x-site.container class="relative pt-16 pb-12 sm:pt-20 sm:pb-14">
            <p class="ent-fade-up eyebrow text-accent">{{ __('Step 2 of 2') }}</p>
            <span class="ent-rule mt-5 block h-px w-14 bg-accent/80" aria-hidden="true"></span>
            <h1 class="ent-fade-up ent-fade-up-delay-1 mt-6 max-w-2xl font-display text-[2.15rem] leading-[1.12] tracking-tight text-balance sm:text-4xl lg:text-5xl">
                {{ __('Complete payment') }}
            </h1>
            <p class="ent-fade-up ent-fade-up-delay-2 mt-5 max-w-xl text-[1.05rem] leading-[1.75] text-ink-foreground/78">
                {{ __('Your session stays pending until payment succeeds. Keep your reference for records.') }}
            </p>
        </x-site.container>
    </section>

    <x-site.section tone="paper" size="default" class="!pt-10 sm:!pt-12">
        <div class="mx-auto max-w-2xl">
            <div class="overflow-hidden rounded-2xl border border-border/80 bg-card shadow-soft">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-border/70 bg-primary/[0.05] px-5 py-5 sm:px-7">
                    <div>
                        <p class="text-[0.7rem] font-semibold tracking-[0.18em] text-primary uppercase">{{ __('Reference') }}</p>
                        <p class="mt-2 font-display text-2xl tracking-wide text-foreground">{{ $booking->reference }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-muted-foreground">{{ __('Amount due') }}</p>
                        <p class="mt-1 font-display text-3xl text-primary">{{ $booking->fee }} {{ $booking->currency }}</p>
                    </div>
                </div>

                <dl class="grid gap-4 px-5 py-6 sm:grid-cols-2 sm:px-7">
                    <div>
                        <dt class="text-sm text-muted-foreground">{{ __('Mentor') }}</dt>
                        <dd class="mt-1 font-medium text-foreground">{{ $booking->mentor->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-muted-foreground">{{ __('Payment method') }}</dt>
                        <dd class="mt-1 font-medium text-foreground">{{ $driver->name() }}</dd>
                    </div>
                </dl>

                <p class="mx-5 mb-5 rounded-xl border border-primary/15 bg-primary/[0.06] px-4 py-3 text-sm text-foreground sm:mx-7">
                    {{ __('Booking stays pending until payment succeeds.') }}
                </p>
            </div>

            <div class="mt-5 rounded-2xl border border-border/80 bg-surface/70 px-5 py-5 sm:px-6 sm:py-6">
                <p class="text-sm font-medium text-foreground">{{ __('Booking policy') }}</p>
                <p class="mt-2 text-sm leading-relaxed whitespace-pre-line text-muted-foreground">
                    {{ $settings['policy_text'] ?? '' }}
                </p>
            </div>

            @if ($driver->name() === 'fake')
                <div class="mt-10 space-y-4 rounded-2xl border border-border/80 bg-surface/50 px-5 py-6 shadow-soft sm:px-7">
                    <p class="text-sm text-muted-foreground">{{ __('Test payment (development driver)') }}</p>
                    <div class="flex flex-wrap gap-3">
                        <form method="POST" action="{{ $successUrl }}">
                            @csrf
                            <input type="hidden" name="outcome" value="success">
                            <x-ui.button type="submit" variant="primary" size="lg">{{ __('Simulate successful payment') }}</x-ui.button>
                        </form>
                        <form method="POST" action="{{ $failUrl }}">
                            @csrf
                            <input type="hidden" name="outcome" value="fail">
                            <x-ui.button type="submit" variant="outline" size="lg">{{ __('Simulate failed payment') }}</x-ui.button>
                        </form>
                    </div>
                </div>
            @else
                <div class="mt-10 rounded-2xl border border-dashed border-primary/25 bg-primary/[0.03] px-5 py-7">
                    <p class="text-sm leading-relaxed text-muted-foreground">
                        {{ __('Manual payment is pending ME2 confirmation. This booking is not confirmed.') }}
                    </p>
                </div>
            @endif
        </div>
    </x-site.section>
</x-layouts.site>

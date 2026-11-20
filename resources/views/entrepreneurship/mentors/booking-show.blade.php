@php
    $statusValue = $booking->booking_status->value;
    $isConfirmed = $booking->isConfirmed();
    $headline = match (true) {
        $isConfirmed => __('Booking confirmed'),
        $statusValue === 'pending_payment' => __('Payment pending'),
        $statusValue === 'failed' => __('Booking not confirmed'),
        $statusValue === 'cancelled' => __('Booking cancelled'),
        default => __('Booking status'),
    };
@endphp

<x-layouts.site
    :title="__('Booking :ref', ['ref' => $booking->reference])"
    palette="entrepreneurship"
    :navy-hero="true"
>
    <section class="relative isolate overflow-hidden bg-ink text-ink-foreground" data-site-hero-ink>
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top,color-mix(in_oklab,var(--color-primary)_22%,transparent),transparent_60%)]" aria-hidden="true"></div>
        <x-site.container class="relative py-16 text-center sm:py-20">
            <p class="ent-fade-up eyebrow text-accent">{{ __('Mentorship') }}</p>
            <span class="ent-rule mx-auto mt-5 block h-px w-14 bg-accent/80" aria-hidden="true"></span>
            <h1 class="ent-fade-up ent-fade-up-delay-1 mt-6 font-display text-[2.15rem] leading-[1.12] tracking-tight sm:text-5xl">
                {{ $headline }}
            </h1>
            <p class="ent-fade-up ent-fade-up-delay-2 mt-5 text-ink-foreground/75">
                {{ __('Reference') }}: <span class="font-medium text-ink-foreground">{{ $booking->reference }}</span>
            </p>
            <p class="ent-fade-up ent-fade-up-delay-2 mt-2 text-ink-foreground/70">
                {{ $booking->mentor->name }} · {{ $booking->starts_at->toDayDateTimeString() }}
            </p>
        </x-site.container>
    </section>

    <x-site.section tone="paper" size="default" class="!pt-10">
        <div class="mx-auto max-w-2xl space-y-5">
            <div class="overflow-hidden rounded-2xl border border-border/80 bg-card shadow-soft">
                <div class="border-b border-border/70 bg-primary/[0.05] px-5 py-4 sm:px-7">
                    <p class="text-[0.7rem] font-semibold tracking-[0.18em] text-primary uppercase">{{ __('Session details') }}</p>
                </div>
                <dl class="grid gap-5 px-5 py-6 sm:grid-cols-2 sm:px-7">
                    <div>
                        <dt class="text-sm text-muted-foreground">{{ __('Booking status') }}</dt>
                        <dd class="mt-1.5">
                            <span class="inline-flex rounded-full border border-primary/20 bg-primary/[0.06] px-3 py-1 text-sm font-medium text-primary">
                                {{ $booking->booking_status->value }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm text-muted-foreground">{{ __('Payment status') }}</dt>
                        <dd class="mt-1.5">
                            <span class="inline-flex rounded-full border border-border bg-surface px-3 py-1 text-sm font-medium text-foreground">
                                {{ $booking->payment_status->value }}
                            </span>
                        </dd>
                    </div>
                </dl>

                @unless ($isConfirmed)
                    <p class="mx-5 mb-5 rounded-xl border border-primary/15 bg-primary/[0.06] px-4 py-3 text-sm text-foreground sm:mx-7">
                        {{ __('This booking is not confirmed. Confirmation requires successful payment.') }}
                    </p>
                @endunless
            </div>

            @if ($errors->has('policy'))
                <x-ui.alert variant="danger">
                    {{ $errors->first('policy') }}
                </x-ui.alert>
            @endif

            @if (session('status'))
                <p class="rounded-2xl border border-border/80 bg-surface px-4 py-3 text-sm text-foreground">{{ session('status') }}</p>
            @endif

            @if ($isConfirmed)
                <div class="space-y-5">
                    <div class="rounded-2xl border border-border/80 bg-surface/70 px-5 py-5 sm:px-6 sm:py-6">
                        <p class="text-sm font-medium text-foreground">{{ __('Booking policy') }}</p>
                        <p class="mt-2 text-sm leading-relaxed whitespace-pre-line text-muted-foreground">
                            {{ $settings['policy_text'] ?? '' }}
                        </p>
                    </div>

                    @if (! ($settings['policy_enabled'] ?? false))
                        <p class="text-sm text-muted-foreground">
                            {{ __('Cancellation and rescheduling are pending ME2 policy approval.') }}
                        </p>
                    @elseif ($settings['allow_cancel'] ?? false)
                        <form method="POST" action="{{ route('entrepreneurship.mentors.booking.cancel', $booking) }}">
                            @csrf
                            <x-ui.button type="submit" variant="outline">{{ __('Cancel booking') }}</x-ui.button>
                        </form>
                    @endif
                </div>
            @endif

            <div class="flex flex-wrap items-center gap-4 pt-2">
                <x-site.action-link :href="route('entrepreneurship.mentors.index')" variant="primary">
                    {{ __('Back to mentors') }}
                </x-site.action-link>
            </div>
        </div>
    </x-site.section>
</x-layouts.site>

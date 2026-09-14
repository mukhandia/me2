@php
$supports = [
    'Education',
    'Child Sponsorship',
    'Entrepreneurship & Economic Empowerment',
    'Church Communication & Digital Engagement',
    'Community Initiatives',
    'General Foundation Fund',
];
$amounts = ['1,000', '2,500', '5,000', '10,000'];
@endphp

<x-layouts.site
    title="Give — Every Gift Creates Opportunity | ME2 Foundation"
    description="Giving is more than making a donation, it is investing in people, ideas, and sustainable change. Support the Foundation's mission or a specific pillar."
>
    <x-site.page-hero eyebrow="Give" title="Every Gift Creates Opportunity">
        <x-slot:intro>
            <p>
                Giving is more than making a donation, it is investing in people, ideas, and sustainable
                change.
            </p>
        </x-slot:intro>
    </x-site.page-hero>

    <x-site.section>
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-6">
                <x-site.prose>
                    <p>
                        Your generosity helps educate children, mentor entrepreneurs, strengthen churches,
                        mobilize volunteers, and support program that transform lives and build resilient
                        communities.
                    </p>
                    <p>
                        You may choose to support the Foundation's overall mission or invest in a specific
                        pillar that reflects your passion.
                    </p>
                </x-site.prose>
                <p class="mt-8 inline-flex items-center gap-2 text-sm font-medium text-secondary">
                    <x-icon name="shield-check" class="size-5" />
                    Secure Giving
                </p>
            </div>

            <div class="lg:col-span-6">
                <x-site.panel>
                    <x-site.heading as="h2" size="sm">Support</x-site.heading>
                    <span class="mt-4 block h-px w-12 bg-accent" aria-hidden="true"></span>

                    @if (session('status'))
                        <div class="mt-6">
                            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-6">
                            <x-ui.alert variant="danger">{{ $errors->first() }}</x-ui.alert>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('give.store') }}" class="mt-7 space-y-7" data-give-form>
                        @csrf
                        <input type="hidden" name="frequency" value="{{ old('frequency', 'monthly') }}" data-give-frequency>
                        <input type="hidden" name="amount" value="{{ old('amount', '2500') }}" data-give-amount>

                        <fieldset>
                            <legend class="eyebrow text-muted-foreground">Choose a cause</legend>
                            <div class="mt-4 grid gap-2">
                                @foreach ($supports as $index => $support)
                                    <label
                                        data-cause-label
                                        class="flex min-h-12 cursor-pointer items-center gap-3 rounded-xl border px-5 py-3 text-[0.95rem] transition-colors {{ old('cause', $supports[0]) === $support ? 'border-primary bg-primary/5 text-foreground' : 'border-border bg-surface text-muted-foreground hover:border-primary/40' }}"
                                    >
                                        <input
                                            type="radio"
                                            name="cause"
                                            value="{{ $support }}"
                                            @checked(old('cause', $supports[0]) === $support)
                                            class="size-4 shrink-0 accent-[var(--color-primary)]"
                                        >
                                        <span class="min-w-0">{{ $support }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>

                        <fieldset>
                            <legend class="eyebrow text-muted-foreground">Frequency</legend>
                            <div class="mt-4 grid grid-cols-2 gap-2">
                                <button type="button" data-give-group="frequency" data-give-value="one-time" aria-pressed="{{ old('frequency', 'monthly') === 'one-time' ? 'true' : 'false' }}" class="min-h-12 rounded-xl border px-4 text-[0.95rem] capitalize transition-colors {{ old('frequency', 'monthly') === 'one-time' ? 'border-primary bg-primary text-primary-foreground' : 'border-border bg-surface text-muted-foreground hover:border-primary/40' }}">
                                    One-time
                                </button>
                                <button type="button" data-give-group="frequency" data-give-value="monthly" aria-pressed="{{ old('frequency', 'monthly') === 'monthly' ? 'true' : 'false' }}" class="min-h-12 rounded-xl border px-4 text-[0.95rem] capitalize transition-colors {{ old('frequency', 'monthly') === 'monthly' ? 'border-primary bg-primary text-primary-foreground' : 'border-border bg-surface text-muted-foreground hover:border-primary/40' }}">
                                    Monthly
                                </button>
                            </div>
                        </fieldset>

                        <fieldset>
                            <legend class="eyebrow text-muted-foreground">Amount (KES)</legend>
                            <div class="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-4">
                                @foreach ($amounts as $index => $amount)
                                    <button
                                        type="button"
                                        data-give-group="amount"
                                        data-give-value="{{ $amount }}"
                                        aria-pressed="{{ old('custom_amount', '2,500') === $amount ? 'true' : 'false' }}"
                                        class="min-h-12 rounded-xl border px-3 text-[0.95rem] transition-colors {{ old('custom_amount', '2,500') === $amount ? 'border-primary bg-primary/5 text-foreground' : 'border-border bg-surface text-muted-foreground hover:border-primary/40' }}"
                                    >
                                        {{ $amount }}
                                    </button>
                                @endforeach
                            </div>
                            <label for="custom-amount" class="mt-4 block text-sm text-muted-foreground">Custom amount</label>
                            <input
                                id="custom-amount"
                                name="custom_amount"
                                type="text"
                                inputmode="numeric"
                                maxlength="12"
                                value="{{ old('custom_amount', '2,500') }}"
                                class="mt-2 min-h-12 w-full rounded-xl border border-border bg-surface px-5 text-[0.95rem] focus:border-primary focus:outline-none"
                            >
                        </fieldset>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="give-name" class="text-sm font-medium">Full name</label>
                                <input id="give-name" name="name" type="text" maxlength="120" autocomplete="name" value="{{ old('name') }}" class="mt-2 min-h-12 w-full rounded-xl border border-border bg-surface px-5 text-[0.95rem] focus:border-primary focus:outline-none">
                            </div>
                            <div>
                                <label for="give-email" class="text-sm font-medium">Email address</label>
                                <input id="give-email" name="email" type="email" maxlength="255" autocomplete="email" value="{{ old('email') }}" class="mt-2 min-h-12 w-full rounded-xl border border-border bg-surface px-5 text-[0.95rem] focus:border-primary focus:outline-none">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="give-phone" class="text-sm font-medium">M-Pesa phone</label>
                                <input id="give-phone" name="phone" type="tel" maxlength="20" autocomplete="tel" value="{{ old('phone') }}" placeholder="07XXXXXXXX" class="mt-2 min-h-12 w-full rounded-xl border border-border bg-surface px-5 text-[0.95rem] focus:border-primary focus:outline-none">
                            </div>
                        </div>

                        <x-site.action-button variant="accent" class="w-full">
                            <x-icon name="heart-handshake" class="size-5" />
                            Donate
                        </x-site.action-button>
                    </form>
                </x-site.panel>
            </div>
        </div>
    </x-site.section>

    <x-site.cta-band
        eyebrow="Inspire Change"
        title="Your legacy begins here"
        :primary-href="route('sponsorship')"
        primary-label="Sponsor a Child"
        :secondary-href="route('volunteer')"
        secondary-label="Volunteer"
    >
        <x-slot:body>
            <p>
                ME2 Foundation is more than an organization. It is a growing community of people
                committed to creating lasting change.
            </p>
            <p class="font-display text-xl italic text-accent sm:text-2xl">
                Together, we are transforming communities and empowering futures. Volunteer. Mentor.
                Partner. Give. Inspire Change.
            </p>
        </x-slot:body>
    </x-site.cta-band>
</x-layouts.site>

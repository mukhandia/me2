<x-layouts.site
    :title="__('Book mentorship session')"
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
                    <li><a href="{{ route('entrepreneurship.mentors.show', $mentor) }}" class="hover:text-ink-foreground">{{ $mentor->name }}</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="font-medium text-ink-foreground">{{ __('Book') }}</li>
                </ol>
            </nav>

            <p class="ent-fade-up ent-fade-up-delay-1 eyebrow mt-8 text-accent">{{ __('Step 1 of 2') }}</p>
            <span class="ent-rule mt-5 block h-px w-14 bg-accent/80" aria-hidden="true"></span>
            <h1 class="ent-fade-up ent-fade-up-delay-2 mt-6 max-w-2xl font-display text-[2.15rem] leading-[1.12] tracking-tight text-balance sm:text-4xl lg:text-5xl">
                {{ __('Review session details') }}
            </h1>
            <p class="ent-fade-up ent-fade-up-delay-2 mt-5 max-w-xl text-[1.05rem] leading-[1.75] text-ink-foreground/78">
                {{ __('Confirm your details, then continue to secure payment. Booking is confirmed only after payment succeeds.') }}
            </p>
        </x-site.container>
    </section>

    <x-site.section tone="paper" size="default" class="!pt-10 sm:!pt-12">
        <div class="mx-auto max-w-2xl">
            <div class="overflow-hidden rounded-2xl border border-border/80 bg-card shadow-soft">
                <div class="border-b border-border/70 bg-primary/[0.05] px-5 py-5 sm:px-7">
                    <p class="text-[0.7rem] font-semibold tracking-[0.18em] text-primary uppercase">{{ __('Session summary') }}</p>
                </div>
                <dl class="grid gap-5 px-5 py-6 sm:grid-cols-2 sm:px-7 sm:py-7">
                    <div>
                        <dt class="text-sm text-muted-foreground">{{ __('Mentor') }}</dt>
                        <dd class="mt-1 font-medium text-foreground">{{ $mentor->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-muted-foreground">{{ __('When') }}</dt>
                        <dd class="mt-1 font-medium text-foreground">{{ $slot->starts_at->toDayDateTimeString() }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-muted-foreground">{{ __('Duration') }}</dt>
                        <dd class="mt-1 font-medium text-foreground">{{ $mentor->duration_minutes }} {{ __('minutes') }} · {{ __(ucfirst($mentor->session_format)) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-muted-foreground">{{ __('Fee') }}</dt>
                        <dd class="mt-1 font-display text-2xl text-primary">{{ $mentor->fee }} {{ $mentor->currency }}</dd>
                    </div>
                </dl>
            </div>

            <div class="mt-5 rounded-2xl border border-border/80 bg-surface/70 px-5 py-5 sm:px-6 sm:py-6">
                <p class="text-sm font-medium text-foreground">{{ __('Booking policy') }}</p>
                <p class="mt-2 text-sm leading-relaxed whitespace-pre-line text-muted-foreground">
                    {{ $settings['policy_text'] ?? '' }}
                </p>
            </div>

            @if ($errors->any())
                <x-ui.alert variant="danger" class="mt-6">
                    {{ $errors->first() }}
                </x-ui.alert>
            @endif

            <form method="POST" action="{{ route('entrepreneurship.mentors.book.store', [$mentor, $slot]) }}" class="mt-10 space-y-5 rounded-2xl border border-border/80 bg-surface/50 px-5 py-6 shadow-soft sm:px-7 sm:py-8">
                @csrf
                <h2 class="font-display text-xl text-foreground sm:text-2xl">{{ __('Your details') }}</h2>
                <x-ui.input name="entrepreneur_name" :label="__('Your name') .' *'" :value="old('entrepreneur_name', auth()->user()?->name)" required />
                <x-ui.input type="email" name="entrepreneur_email" :label="__('Email') .' *'" :value="old('entrepreneur_email', auth()->user()?->email)" required />
                <x-ui.input name="entrepreneur_phone" :label="__('Telephone')" :value="old('entrepreneur_phone')" />
                <x-ui.textarea name="notes" :label="__('Notes for the mentor')" :value="old('notes')" />
                <label class="flex items-start gap-3 rounded-xl border border-primary/15 bg-primary/[0.04] px-4 py-3.5 text-sm text-foreground">
                    <input type="checkbox" name="policy_accepted" value="1" class="mt-1 size-4 rounded border-input text-primary focus-visible:ring-ring" @checked(old('policy_accepted')) required>
                    <span>{{ __('I have read the booking policy above. *') }}</span>
                </label>
                <p class="text-sm leading-relaxed text-muted-foreground">
                    {{ __('You will proceed to payment next. Booking is confirmed only after successful payment.') }}
                </p>
                <div class="flex flex-wrap items-center gap-4 border-t border-border/70 pt-5">
                    <x-ui.button type="submit" variant="primary" size="lg">{{ __('Continue to payment') }}</x-ui.button>
                    <a href="{{ route('entrepreneurship.mentors.show', $mentor) }}" class="text-sm text-muted-foreground underline-offset-4 hover:text-foreground hover:underline">
                        {{ __('Back to profile') }}
                    </a>
                </div>
            </form>
        </div>
    </x-site.section>
</x-layouts.site>

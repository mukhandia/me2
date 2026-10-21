@php
$explore = [
    ['to' => route('who-we-are'), 'label' => __('Who We Are')],
    ['to' => route('pillars.index'), 'label' => __('Our Pillars')],
    ['to' => route('volunteer'), 'label' => __('Volunteer')],
    ['to' => route('partner'), 'label' => __('Partner With Us')],
    ['to' => route('give'), 'label' => __('Give')],
];

$programs = [
    ['to' => route('pillars.education'), 'label' => __('Education')],
    ['to' => route('pillars.entrepreneurship'), 'label' => __('Entrepreneurship')],
    ['to' => route('comic.home'), 'label' => __('CoMiC')],
    ['to' => route('news'), 'label' => __('News & Media')],
];

$socials = [
    ['icon' => 'facebook', 'label' => 'Facebook'],
    ['icon' => 'instagram', 'label' => 'Instagram'],
    ['icon' => 'linkedin', 'label' => 'LinkedIn'],
    ['icon' => 'youtube', 'label' => 'YouTube'],
];
@endphp

<footer class="bg-ink text-ink-foreground">
    <x-site.container class="py-16 sm:py-20">
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-8">
            <div class="lg:col-span-4">
                <div class="flex items-center gap-3">
                    <img
                        src="{{ asset('images/me2-logo.png') }}"
                        alt="ME2 Foundation logo"
                        width="420"
                        height="112"
                        loading="lazy"
                        data-essential="true"
                        class="h-28 w-auto max-w-[420px] shrink-0 rounded-xl bg-white object-contain px-4 py-2"
                    >
                </div>
                <p class="mt-5 font-display text-2xl leading-tight text-accent">
                    {{ __('Transforming Communities. Empowering Futures.') }}
                </p>
                <form method="POST" action="{{ route('newsletter.store') }}" class="mt-8 max-w-sm">
                    @csrf
                    <label for="newsletter-email" class="eyebrow block text-ink-foreground/70">
                        {{ __('Newsletter') }}
                    </label>
                    @if (session('status'))
                        <p class="mt-3 text-sm text-accent">{{ session('status') }}</p>
                    @endif
                    <div class="mt-3 flex flex-col gap-3 sm:flex-row">
                        <input
                            id="newsletter-email"
                            name="email"
                            type="email"
                            required
                            autocomplete="email"
                            maxlength="255"
                            placeholder="{{ __('Your email address') }}"
                            class="min-h-11 min-w-0 flex-1 rounded-full border border-ink-foreground/25 bg-ink-foreground/5 px-5 text-sm text-ink-foreground placeholder:text-ink-foreground/50 focus:border-accent focus:outline-none"
                        >
                        <button
                            type="submit"
                            class="min-h-11 shrink-0 rounded-full bg-accent px-6 text-sm font-medium text-accent-foreground transition-transform hover:-translate-y-0.5"
                        >
                            {{ __('Subscribe') }}
                        </button>
                    </div>
                </form>
            </div>

            <nav class="lg:col-span-2" aria-label="{{ __('Explore') }}">
                <h2 class="eyebrow text-accent">{{ __('Explore') }}</h2>
                <ul class="mt-5 space-y-3">
                    @foreach ($explore as $link)
                        <li>
                            <a href="{{ $link['to'] }}" class="text-sm text-ink-foreground/75 transition-colors hover:text-accent">
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <nav class="lg:col-span-3" aria-label="{{ __('Programs') }}">
                <h2 class="eyebrow text-accent">{{ __('Programs') }}</h2>
                <ul class="mt-5 space-y-3">
                    @foreach ($programs as $link)
                        <li>
                            <a href="{{ $link['to'] }}" class="text-sm leading-snug text-ink-foreground/75 transition-colors hover:text-accent">
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="lg:col-span-3">
                <h2 class="eyebrow text-accent">{{ __('Contact') }}</h2>
                <ul class="mt-5 space-y-3 text-sm text-ink-foreground/75">
                    <li class="flex gap-3">
                        <x-icon name="map-pin" class="mt-0.5 size-4 shrink-0 text-accent" />
                        {{ __('Nairobi, Kenya') }}
                    </li>
                    <li class="flex gap-3">
                        <x-icon name="mail" class="mt-0.5 size-4 shrink-0 text-accent" />
                        <a href="mailto:info@me2foundation.org" class="hover:text-accent">info@me2foundation.org</a>
                    </li>
                </ul>
                <div class="mt-7 flex flex-wrap gap-3">
                    @foreach ($socials as $social)
                        <a
                            href="/#"
                            aria-label="{{ $social['label'] }}"
                            class="grid size-11 place-items-center rounded-xl border border-ink-foreground/25 text-ink-foreground/80 transition-colors hover:border-accent hover:text-accent"
                        >
                            <x-icon :name="$social['icon']" class="size-5" />
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mt-14 flex flex-col gap-3 border-t border-ink-foreground/15 pt-6 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-xs text-ink-foreground/60">
                © {{ date('Y') }} ME2 Foundation. All rights reserved.
            </p>
            <nav class="flex flex-wrap gap-x-4 gap-y-2 text-xs" aria-label="{{ __('security.privacy_policy') }}">
                <a href="{{ route('legal.privacy') }}" class="text-ink-foreground/75 hover:text-accent">{{ __('security.privacy_policy') }}</a>
                <a href="{{ route('legal.retention') }}" class="text-ink-foreground/75 hover:text-accent">{{ __('security.data_retention') }}</a>
                @auth
                    <a href="{{ route('account.security') }}" class="text-ink-foreground/75 hover:text-accent">{{ __('security.security_link') }}</a>
                    <a href="{{ route('account.privacy') }}" class="text-ink-foreground/75 hover:text-accent">{{ __('security.privacy_link') }}</a>
                @endauth
            </nav>
        </div>
    </x-site.container>
</footer>

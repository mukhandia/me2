@props([
    /** Header chrome: `ink` (navy) or `comic` (teal + mustard). */
    'theme' => 'ink',
    /** Kept for callers; ink theme always uses navy chrome. */
    'navyHero' => true,
])

@php
$isComic = $theme === 'comic';

$nav = [
    ['to' => route('who-we-are'), 'label' => __('Who We Are')],
    ['to' => route('pillars.education'), 'label' => __('Education')],
    ['to' => route('pillars.entrepreneurship'), 'label' => __('Entrepreneurship')],
    ['to' => route('comic.home'), 'label' => __('CoMiC')],
    [
        'to' => route('volunteer'),
        'label' => __('Get Involved'),
        'children' => [
            ['to' => route('volunteer'), 'label' => __('Volunteer')],
            ['to' => route('partner'), 'label' => __('Partner With Us')],
        ],
    ],
    ['to' => route('news'), 'label' => __('News & Media')],
    ['to' => route('contact'), 'label' => __('Contact')],
];

$navLinkBase = 'inline-flex min-h-9 rounded-full px-3.5 text-sm transition-colors';
$navLinkIdle = $isComic
    ? 'text-secondary-foreground/80 hover:text-accent'
    : 'text-ink-foreground/75 hover:text-accent';
$navLinkCurrent = 'text-accent';

$headerChrome = $isComic
    ? 'border-secondary-foreground/15 bg-secondary text-secondary-foreground'
    : 'border-ink-foreground/10 bg-ink text-ink-foreground';

$searchChrome = $isComic
    ? 'border-secondary-foreground/30 bg-secondary-foreground/10 text-secondary-foreground placeholder:text-secondary-foreground/55 focus-visible:border-accent'
    : 'border-ink-foreground/25 bg-ink-foreground/5 text-ink-foreground placeholder:text-ink-foreground/50 focus-visible:border-accent';

$menuButtonChrome = $isComic
    ? 'border-secondary-foreground/30 bg-transparent text-secondary-foreground hover:bg-secondary-foreground/10'
    : 'border-ink-foreground/25 bg-transparent text-ink-foreground hover:bg-ink-foreground/10';
@endphp

<header
    id="site-header"
    class="group/header sticky top-0 z-50 border-b {{ $headerChrome }}"
    data-site-header
    data-header-theme="{{ $isComic ? 'comic' : 'ink' }}"
    data-header-surface="{{ $isComic ? 'comic' : 'ink' }}"
    data-navy-hero="{{ $isComic ? '0' : '1' }}"
>
    <a
        href="#main"
        class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-3 focus:z-50 focus:rounded-full focus:bg-accent focus:px-5 focus:py-2 focus:text-sm focus:text-accent-foreground"
    >
        {{ __('Skip to content') }}
    </a>

    <x-site.container class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-4 py-2 sm:py-2.5">
        <a href="{{ route('home') }}" class="flex min-w-0 shrink-0 items-center">
            {{--
                Logo variants: `me2-logo.png` is the primary mark (transparent). It reads clearly on navy and teal.
            --}}
            <img
                src="{{ asset('images/me2-logo.png') }}"
                alt="{{ __('ME2 Foundation logo') }}"
                width="220"
                height="56"
                class="h-12 max-h-12 w-auto max-w-[min(100%,12rem)] object-contain object-left sm:h-14 sm:max-h-14"
                decoding="async"
            >
        </a>

        <div class="flex items-center gap-1.5 sm:gap-2">
            <form action="{{ route('search') }}" method="GET" role="search" class="hidden items-center md:flex">
                <label for="header-search" class="sr-only">{{ __('Search') }}</label>
                <input
                    id="header-search"
                    name="q"
                    type="search"
                    value="{{ request('q') }}"
                    placeholder="{{ __('Search') }}"
                    class="h-9 w-36 rounded-full border px-3 text-sm focus-visible:outline-none lg:w-44 {{ $searchChrome }}"
                >
            </form>
            <nav class="hidden items-center gap-0.5 xl:flex" aria-label="{{ __('Primary') }}">
                @foreach ($nav as $item)
                    @if (! empty($item['children']))
                        <div class="group relative">
                            <a
                                href="{{ $item['to'] }}"
                                class="{{ $navLinkBase }} items-center gap-1.5 {{ request()->url() === $item['to'] ? $navLinkCurrent : $navLinkIdle }}"
                            >
                                {{ $item['label'] }}
                                <x-icon name="chevron-down" class="size-3.5" />
                            </a>
                            <div class="invisible absolute left-0 top-full z-50 w-80 translate-y-1 pt-2 opacity-0 transition-all duration-200 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100">
                                <ul class="overflow-hidden rounded-2xl border border-border bg-card p-2 shadow-lift">
                                    @foreach ($item['children'] as $child)
                                        <li>
                                            <a
                                                href="{{ $child['to'] }}"
                                                class="block rounded-xl px-4 py-3 text-sm leading-snug text-muted-foreground transition-colors hover:bg-surface hover:text-secondary"
                                            >
                                                {{ $child['label'] }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @else
                        <a
                            href="{{ $item['to'] }}"
                            class="{{ $navLinkBase }} items-center {{ request()->url() === $item['to'] ? $navLinkCurrent : $navLinkIdle }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    @endif
                @endforeach
            </nav>

            <div class="site-header-bell-slot">
                <x-notifications.bell />
            </div>
            <a
                href="{{ route('give') }}"
                class="hidden min-h-9 items-center rounded-full bg-accent px-5 text-sm font-medium text-accent-foreground shadow-soft transition-transform hover:-translate-y-0.5 sm:inline-flex"
            >
                {{ __('Give') }}
            </a>

            <button
                type="button"
                data-mobile-menu-toggle
                aria-label="{{ __('Open menu') }}"
                aria-expanded="false"
                class="grid size-10 place-items-center rounded-xl border transition-colors xl:hidden {{ $menuButtonChrome }}"
            >
                <x-icon name="menu" class="size-5" data-icon-open />
                <x-icon name="x" class="size-5 hidden" data-icon-close />
            </button>
        </div>
    </x-site.container>

    <nav
        data-mobile-menu
        class="hidden max-h-[75vh] overflow-y-auto border-t border-border bg-card xl:hidden"
        aria-label="{{ __('Mobile') }}"
    >
        <x-site.container class="py-4">
            <form action="{{ route('search') }}" method="GET" role="search" class="mb-4">
                <label for="mobile-search" class="sr-only">{{ __('Search') }}</label>
                <input
                    id="mobile-search"
                    name="q"
                    type="search"
                    value="{{ request('q') }}"
                    placeholder="{{ __('Search CoMiC') }}"
                    class="min-h-11 w-full rounded-full border border-border bg-background px-4 text-sm"
                >
            </form>
            <ul class="divide-y divide-border">
                @foreach ($nav as $item)
                    <li class="py-1">
                        <a href="{{ $item['to'] }}" class="flex min-h-12 items-center text-base font-medium text-foreground">
                            {{ $item['label'] }}
                        </a>
                        @if (! empty($item['children']))
                            <ul class="mb-2 space-y-1 pl-4">
                                @foreach ($item['children'] as $child)
                                    <li>
                                        <a href="{{ $child['to'] }}" class="flex min-h-11 items-center text-sm leading-snug text-muted-foreground">
                                            {{ $child['label'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
            <a
                href="{{ route('give') }}"
                class="mt-5 flex min-h-12 items-center justify-center rounded-full bg-accent px-6 text-base font-medium text-accent-foreground"
            >
                {{ __('Give') }}
            </a>
        </x-site.container>
    </nav>
</header>

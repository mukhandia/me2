@props([
    'title' => 'ME2 Foundation',
    'description' => 'ME2 Foundation: a faith-inspired development foundation transforming communities and empowering futures.',
    'role' => 'Sponsor',
    'userName' => 'User',
    'groups' => [],
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $currentLocale ?? app()->getLocale()) }}" @class(['low-data' => $lowDataMode ?? false])>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="robots" content="noindex">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="/favicon.png" type="image/png">
    <style>
        html.low-data img:not([data-essential]),
        html.low-data video,
        html.low-data iframe,
        html.low-data [data-heavy] { display: none !important; }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="flex min-h-dvh bg-surface" data-dashboard>
        <div
            data-dashboard-backdrop
            class="fixed inset-0 z-40 bg-ink/50 opacity-0 pointer-events-none transition-opacity duration-200 data-[open]:pointer-events-auto data-[open]:opacity-100 lg:hidden"
            aria-hidden="true"
        ></div>

        <aside
            id="dashboard-sidebar"
            data-dashboard-sidebar
            class="fixed inset-y-0 left-0 z-50 flex h-dvh w-[min(20rem,88vw)] -translate-x-full flex-col bg-sidebar text-sidebar-foreground transition-transform duration-200 ease-out data-[open]:translate-x-0 lg:sticky lg:top-0 lg:z-auto lg:w-72 lg:translate-x-0 lg:self-start"
            aria-label="{{ $role }} sidebar"
        >
            <div class="flex shrink-0 items-start justify-between gap-3 px-5 py-4 sm:px-6 sm:py-5">
                <a href="{{ route('home') }}" class="flex min-w-0 flex-col gap-2">
                    <img
                        src="{{ asset('images/me2-logo.png') }}"
                        alt="ME2 Foundation logo"
                        width="160"
                        height="40"
                        data-essential="true"
                        class="h-10 w-auto max-w-[160px] rounded-lg bg-white object-contain px-2 py-1"
                    >
                    <span class="eyebrow block truncate text-sidebar-foreground/60">{{ $role }}</span>
                </a>
                <button
                    type="button"
                    data-dashboard-nav-close
                    class="grid size-11 shrink-0 place-items-center rounded-xl text-sidebar-foreground/80 transition-colors hover:bg-sidebar-accent lg:hidden"
                    aria-label="Close navigation"
                >
                    <x-icon name="x" class="size-5" />
                </button>
            </div>

            <nav class="min-h-0 flex-1 space-y-6 overflow-y-auto overscroll-contain px-4 pb-4 sm:px-5" aria-label="{{ $role }} navigation">
                @foreach ($groups as $group)
                    <div class="min-w-0">
                        <p class="eyebrow px-3 text-sidebar-foreground/50">{{ $group['label'] }}</p>
                        <ul class="mt-2 space-y-1">
                            @foreach ($group['items'] as $item)
                                <li>
                                    <a
                                        href="{{ $item['href'] ?? '#' }}"
                                        data-dashboard-nav-link
                                        @if (! empty($item['active'])) aria-current="page" @endif
                                        class="flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm transition-colors {{ ! empty($item['active']) ? 'bg-sidebar-accent text-sidebar-foreground' : 'text-sidebar-foreground/70 hover:bg-sidebar-accent/60' }}"
                                    >
                                        <x-icon :name="$item['icon']" class="size-5 shrink-0" />
                                        <span class="min-w-0 truncate">{{ $item['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>

            <div class="mt-auto shrink-0 space-y-3 border-t border-sidebar-border px-4 py-5 sm:px-5">
                <x-preferences.bar id="dashboard-locale" />
                <a href="{{ route('account.security') }}" class="inline-flex min-h-11 w-full items-center justify-center rounded-full border border-sidebar-border px-5 text-sm text-sidebar-foreground/80">{{ __('security.security_link') }}</a>
                <a href="{{ route('account.privacy') }}" class="inline-flex min-h-11 w-full items-center justify-center rounded-full border border-sidebar-border px-5 text-sm text-sidebar-foreground/80">{{ __('security.privacy_link') }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-full border border-sidebar-border px-5 text-sm text-sidebar-foreground/80 transition-colors hover:border-accent hover:text-accent">
                        Log out
                    </button>
                </form>
                <a
                    href="{{ route('home') }}"
                    data-dashboard-nav-link
                    class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-full border border-sidebar-border px-5 text-sm text-sidebar-foreground/80 transition-colors hover:border-accent hover:text-accent"
                >
                    <x-icon name="chevron-left" class="size-4 shrink-0" />
                    Back to website
                </a>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 border-b border-border bg-background/92 backdrop-blur-xl">
                <div class="flex items-center justify-between gap-3 px-4 py-3 sm:gap-4 sm:px-6 sm:py-4 lg:px-8">
                    <div class="flex min-w-0 items-center gap-2 sm:gap-3">
                        <button
                            type="button"
                            data-dashboard-nav-open
                            class="grid size-11 shrink-0 place-items-center rounded-xl border border-border bg-card text-foreground transition-colors hover:bg-muted lg:hidden"
                            aria-controls="dashboard-sidebar"
                            aria-expanded="false"
                            aria-label="Open navigation"
                        >
                            <x-icon name="menu" class="size-5" />
                        </button>
                        <div class="min-w-0">
                            @if (session('status'))
                                <p class="truncate rounded-full bg-secondary/12 px-3 py-1.5 text-xs text-secondary sm:px-4 sm:py-2 sm:text-sm">{{ session('status') }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="flex min-w-0 items-center gap-2 sm:gap-3">
                        <x-notifications.bell />
                        <span class="flex min-w-0 items-center gap-2 sm:gap-3">
                            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-primary/10 font-display text-sm text-primary sm:size-11 sm:text-base">
                                {{ mb_substr($userName, 0, 1) }}
                            </span>
                            <span class="hidden min-w-0 max-w-[12rem] sm:block lg:max-w-[16rem]">
                                <span class="block truncate text-sm font-medium">{{ $userName }}</span>
                                <span class="block truncate text-xs text-muted-foreground">{{ $role }}</span>
                            </span>
                        </span>
                        <form method="POST" action="{{ route('logout') }}" class="lg:hidden">
                            @csrf
                            <button type="submit" class="min-h-11 rounded-full border border-border px-3 text-sm sm:px-4">Log out</button>
                        </form>
                    </div>
                </div>
            </header>

            <main id="main" class="flex-1 px-4 py-6 sm:px-6 sm:py-8 lg:px-8 lg:py-10">
                <div class="mx-auto w-full max-w-[80rem] space-y-6 sm:space-y-8">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
</body>
</html>

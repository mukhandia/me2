@props([
    'title' => 'ME2 Foundation',
    'description' => 'ME2 Foundation: a faith-inspired development foundation transforming communities and empowering futures.',
    'robots' => null,
    /** When true, first paint matches a navy/ink hero under the header (avoids a light flash before JS). */
    'navyHero' => false,
    /** Site header chrome: `ink` (navy, default) or `comic` (teal + mustard accents). */
    'headerTheme' => 'ink',
    /** Optional page palette. `comic` = teal/mustard CoMiC; `entrepreneurship` = navy/blue only (no mustard/teal). */
    'palette' => null,
])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="author" content="ME2 Foundation">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta name="twitter:card" content="summary_large_image">
    @if ($robots)
        <meta name="robots" content="{{ $robots }}">
    @endif
    <link rel="icon" href="/favicon.png" type="image/png">
    <link rel="apple-touch-icon" href="/favicon.png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div
        @class([
            'flex min-h-dvh flex-col bg-background',
            'comic-palette' => $palette === 'comic',
            'entrepreneurship-palette' => $palette === 'entrepreneurship',
        ])
    >
        <x-site.header :theme="$headerTheme" :navy-hero="$navyHero" />
        <main id="main" class="flex-1">
            {{ $slot }}
        </main>
        <x-site.footer />
    </div>
</body>
</html>

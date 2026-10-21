@props([
    'title' => 'ME2 Foundation',
    'description' => 'ME2 Foundation: a faith-inspired development foundation transforming communities and empowering futures.',
    'robots' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $currentLocale ?? app()->getLocale()) }}" @class(['low-data' => $lowDataMode ?? false])>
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
    <style>
        html.low-data img:not([data-essential]),
        html.low-data video,
        html.low-data iframe,
        html.low-data [data-heavy] { display: none !important; }
    </style>
    <link rel="apple-touch-icon" href="/favicon.png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="flex min-h-dvh flex-col bg-background">
        <x-site.header />
        <x-site.floating-language-switcher />
        <main id="main" class="flex-1">
            {{ $slot }}
        </main>
        <x-site.footer />
    </div>
</body>
</html>

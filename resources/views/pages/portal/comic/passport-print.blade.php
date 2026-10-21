<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('CoMiC Church Communication Passport') }} · {{ $church->name }}</title>
    <style>
        body { font-family: sans-serif; font-size: 15px; color: #1c1c1c; margin: 32px; line-height: 1.5; }
        h1 { font-size: 28px; margin: 0 0 4px; }
        h2 { font-size: 18px; margin: 22px 0 6px; }
        .muted { color: #555; }
        .score { font-size: 22px; font-weight: bold; }
        .bar { background: #e6e6e6; height: 8px; width: 100%; margin: 3px 0 8px; }
        .bar span { display: block; background: #1f4d3a; height: 8px; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
    <p class="no-print"><button type="button" onclick="window.print()">{{ __('Print') }}</button></p>
    @include('pages.portal.comic.partials.passport-plain')
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ __('CoMiC Church Communication Passport') }} · {{ $church->name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1c1c1c; margin: 28px; line-height: 1.45; }
        h1 { font-size: 22px; margin: 0 0 4px; }
        h2 { font-size: 15px; margin: 18px 0 6px; border-bottom: 1px solid #ccc; padding-bottom: 3px; }
        .muted { color: #555; }
        .score { font-size: 18px; font-weight: bold; }
        .bar { background: #e6e6e6; height: 8px; width: 100%; margin: 3px 0 8px; }
        .bar span { display: block; background: #1f4d3a; height: 8px; }
    </style>
</head>
<body>
    @include('pages.portal.comic.partials.passport-plain')
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Print CoMiC assessment ·') }} {{ $church->name ?? __('Church') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white; }
        }
    </style>
</head>
<body class="bg-surface text-foreground">
    <main class="mx-auto max-w-4xl space-y-6 px-4 py-8">
        <div class="no-print flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-muted-foreground">{{ __('Print-friendly Communication Status Assessment') }}</p>
            <button type="button" onclick="window.print()" class="inline-flex min-h-11 items-center rounded-full bg-primary px-5 text-sm text-primary-foreground">{{ __('Print this report') }}</button>
        </div>
        <header>
            <p class="text-sm text-muted-foreground">{{ __('CoMiC · Communications Mission for Churches') }}</p>
            <h1 class="mt-2 font-display text-3xl">{{ __('Communication Status Assessment') }}</h1>
            <p class="mt-2 text-sm">{{ $church->name ?? __('Church') }} · {{ optional($assessment->completed_at)->format('d M Y') }}</p>
        </header>
        <x-comic.report-body :report="$report" :church-name="$church->name ?? __('Church')" />
        <x-comic.maturity-index :maturity="$maturity ?? null" />
    </main>
</body>
</html>

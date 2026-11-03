<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ __('CoMiC assessment ·') }} {{ $church->name ?? __('Church') }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1c1c1c; margin: 28px; line-height: 1.45; }
        h1 { font-size: 22px; margin: 0 0 4px; }
        h2 { font-size: 15px; margin: 18px 0 6px; border-bottom: 1px solid #ccc; padding-bottom: 3px; }
        h3 { font-size: 13px; margin: 0 0 4px; }
        .muted { color: #555; }
        .score { font-size: 18px; font-weight: bold; }
        .bar { background: #e6e6e6; height: 8px; width: 100%; margin: 3px 0 8px; }
        .bar span { display: block; background: #1f4d3a; height: 8px; }
        article { margin: 0 0 10px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 3px 0; vertical-align: top; }
    </style>
</head>
<body>
    @php
        $max = (float) ($report['max_scale'] ?? 5);
        $percent = function ($score) use ($max) {
            if ($score === null || $max <= 0) {
                return 0;
            }

            return (int) max(0, min(100, round(((float) $score / $max) * 100)));
        };
    @endphp

    <p class="muted">{{ __('CoMiC · Communications Mission for Churches') }}</p>
    <h1>{{ __('Communication Status Assessment') }}</h1>
    <p class="muted">{{ $church->name ?? __('Church') }} · {{ optional($assessment->completed_at)->format('d M Y') }}</p>
    <p class="muted">{{ __('This report is for the church and the leaders it authorizes. It is not a public document.') }}</p>

    @if (isset($maturity['score']) && $maturity['score'] !== null)
        <h2>{{ __('CoMiC Maturity Index') }}</h2>
        <p class="score">{{ $maturity['stage'] }} · {{ number_format((float) $maturity['score'], 2) }}</p>
        @if (! empty($maturity['description']))
            <p class="muted">{{ $maturity['description'] }}</p>
        @endif
    @endif

    <h2>{{ __('Overall CoMiC score') }}</h2>
    <p class="score">{{ $report['overall'] === null ? '—' : number_format((float) $report['overall'], 2) }}</p>
    <div class="bar"><span style="width: {{ $percent($report['overall'] ?? null) }}%"></span></div>

    <h2>{{ __('Level scores') }}</h2>
    @foreach ($report['levels'] ?? [] as $level)
        <p><strong>{{ $level['name'] }}</strong> {{ number_format((float) $level['score'], 2) }}</p>
        <div class="bar"><span style="width: {{ $percent($level['score']) }}%"></span></div>
        <table>
            @foreach ($level['categories'] as $category)
                <tr>
                    <td>{{ $category['name'] }}</td>
                    <td style="width: 70px; text-align: right;">{{ number_format((float) $category['score'], 2) }}</td>
                </tr>
            @endforeach
        </table>
    @endforeach

    @foreach ([
        'strengths' => 'Strengths',
        'gaps' => 'Communication gaps',
        'priorities' => 'Priority areas',
    ] as $key => $heading)
        <h2>{{ $heading }}</h2>
        @forelse ($report[$key] ?? [] as $item)
            <p>{{ $item['level'] }} · {{ $item['category'] }} · {{ number_format((float) $item['score'], 2) }}</p>
        @empty
            <p class="muted">{{ __('No categories meet the configured threshold for this section.') }}</p>
        @endforelse
    @endforeach

    @foreach ([
        'interventions' => __('Recommended interventions'),
        'training' => __('Suggested CoMiC training'),
        'infrastructure' => __('Recommended infrastructure'),
        'next_steps' => __('Suggested next steps'),
    ] as $key => $heading)
        <h2>{{ $heading }}</h2>
        @forelse ($report[$key] ?? [] as $item)
            <article>
                <h3>{{ $item['title'] }}</h3>
                @if ($key === 'infrastructure' && ! empty($item['guidance']))
                    <x-infrastructure.guidance :entries="$item['guidance']" />
                @else
                    <p>{{ $item['body'] }}</p>
                    <p class="muted">{{ __('Where the church takes part:') }} {{ $item['participation'] }}</p>
                @endif
            </article>
        @empty
            <p class="muted">{{ __('No CoMiC recommendation is configured for this score range.') }}</p>
        @endforelse
    @endforeach

    <h2>{{ __('Technology readiness') }}</h2>
    @if (($report['technology_readiness']['score'] ?? null) === null)
        <p class="muted">{{ __('No category is marked as the technology readiness measure, or that category was not scored.') }}</p>
    @else
        <p class="score">{{ number_format((float) $report['technology_readiness']['score'], 2) }}</p>
        <p class="muted">{{ $report['technology_readiness']['category'] }} @if ($report['technology_readiness']['band']) · {{ $report['technology_readiness']['band'] }} @endif</p>
        <div class="bar"><span style="width: {{ $percent($report['technology_readiness']['score']) }}%"></span></div>
        @foreach ($report['technology_readiness']['narratives'] as $item)
            <article>
                <h3>{{ $item['title'] }}</h3>
                <p>{{ $item['body'] }}</p>
                <p class="muted">{{ __('Where the church takes part:') }} {{ $item['participation'] }}</p>
                @if (! empty($item['guidance']))
                    <x-infrastructure.guidance :entries="$item['guidance']" />
                @endif
            </article>
        @endforeach
    @endif
</body>
</html>

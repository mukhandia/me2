@php
    $profile = $passport['profile'];
    $capacity = $passport['capacity'];
    $maturity = $passport['maturity'];
    $scoreText = function ($score) {
        return $score === null ? '—' : number_format((float) $score, 1);
    };
@endphp

<p class="muted">{{ __('CoMiC · Communications Mission for Churches') }}</p>
<h1>{{ __('CoMiC Church Communication Passport') }}</h1>
<p class="muted">{{ $profile['name'] }} · {{ __('A living record for authorized leaders. It is not a public document.') }}</p>

<h2>{{ __('Profile') }}</h2>
<p>{{ $profile['name'] }}</p>
@if ($profile['denomination'])<p>{{ $profile['denomination'] }}</p>@endif
@if ($profile['place'])<p>{{ $profile['place'] }}</p>@endif
@if ($profile['website'])<p>{{ $profile['website'] }}</p>@endif
@if ($profile['contact_person'])<p>{{ __('Contact') }}: {{ $profile['contact_person'] }}</p>@endif
@if ($profile['communication_lead'])<p>{{ __('Communication lead') }}: {{ $profile['communication_lead'] }}</p>@endif
@if ($profile['team_size'])<p>{{ __('Communication team size') }}: {{ $profile['team_size'] }}</p>@endif

<h2>{{ __('Communication environment') }}</h2>
@if ($profile['channels'] === [])
    <p>{{ __('None recorded yet.') }}</p>
@else
    <p>{{ implode(', ', $profile['channels']) }}</p>
@endif

<h2>{{ __('Current score') }}</h2>
<p class="score">{{ $scoreText($passport['score']) }} / 5</p>

<h2>{{ __('Levels') }}</h2>
@foreach ($passport['levels'] as $level)
    <p>{{ __($level['label']) }}: {{ $scoreText($level['score']) }}</p>
@endforeach

<h2>{{ __('CoMiC Maturity Index') }}</h2>
@if (($maturity['score'] ?? null) === null)
    <p>{{ __('Not enough maturity data yet.') }}</p>
@else
    <p class="score">{{ $maturity['stage'] }} · {{ number_format((float) $maturity['score'], 1) }} / 5</p>
@endif

<h2>{{ __('Team capacity') }}</h2>
@if (($capacity['score'] ?? null) === null)
    <p>{{ __('No team capacity data yet.') }}</p>
@else
    <p class="score">{{ number_format((float) $capacity['score'], 1) }} / 5</p>
    @foreach ($capacity['dimensions'] as $dimension)
        @if ($dimension['score'] !== null && $dimension['active'])
            <p>{{ __($dimension['label']) }}: {{ number_format((float) $dimension['score'], 1) }}</p>
        @endif
    @endforeach
@endif

<h2>{{ __('Strengths') }}</h2>
@forelse ($passport['strengths'] as $item)
    <p>{{ $item['label'] }}@if ($item['score'] !== null) · {{ number_format($item['score'], 1) }}@endif</p>
@empty
    <p>{{ __('None recorded yet.') }}</p>
@endforelse

<h2>{{ __('Gaps') }}</h2>
@forelse ($passport['gaps'] as $item)
    <p>{{ $item['label'] }}@if ($item['score'] !== null) · {{ number_format($item['score'], 1) }}@endif</p>
@empty
    <p>{{ __('None recorded yet.') }}</p>
@endforelse

<h2>{{ __('Priority areas') }}</h2>
@forelse ($passport['priorities'] as $item)
    <p>{{ $item['label'] }}@if ($item['score'] !== null) · {{ number_format($item['score'], 1) }}@endif</p>
@empty
    <p>{{ __('None recorded yet.') }}</p>
@endforelse

<h2>{{ __('Recommended next steps') }}</h2>
@forelse ($passport['next_steps'] as $step)
    <p>{{ $step }}</p>
@empty
    <p>{{ __('None recorded yet.') }}</p>
@endforelse

<h2>{{ __('Training completed') }}</h2>
@forelse ($passport['training'] as $course)
    <p>{{ $course['title'] }}@if ($course['completed_on']) · {{ $course['completed_on'] }}@endif</p>
@empty
    <p>{{ __('None recorded yet.') }}</p>
@endforelse

<h2>{{ __('Certifications') }}</h2>
@forelse ($passport['certifications'] as $certificate)
    <p>{{ $certificate['title'] }} · {{ $certificate['number'] }}@if ($certificate['issued_on']) · {{ $certificate['issued_on'] }}@endif</p>
@empty
    <p>{{ __('None recorded yet.') }}</p>
@endforelse

<h2>{{ __('Interventions') }}</h2>
@forelse ($passport['interventions'] as $intervention)
    <p>{{ $intervention['name'] }} · {{ __($intervention['status']) }}</p>
@empty
    <p>{{ __('None recorded yet.') }}</p>
@endforelse

<h2>{{ __('Progress over time') }}</h2>
@if ($passport['progress'] === [])
    <p>{{ __('No completed assessment yet.') }}</p>
@else
    @foreach ($passport['progress'] as $point)
        @php
            $width = $point['score'] === null ? 0 : (int) max(0, min(100, round(((float) $point['score'] / 5) * 100)));
        @endphp
        <p>{{ $point['label'] }} · {{ $scoreText($point['score']) }}</p>
        <div class="bar"><span style="width: {{ $width }}%"></span></div>
    @endforeach
@endif

@if ($passport['comparison'])
    <h2>{{ __('Compare assessments') }}</h2>
    @if ($passport['comparison']['missing_earlier'])
        <p>{{ __('No earlier assessment was found for that period.') }}</p>
    @elseif ($passport['comparison']['earlier'] && $passport['comparison']['later'])
        <p>{{ __('Earlier assessment') }}: {{ $passport['comparison']['earlier']['label'] }} · {{ $scoreText($passport['comparison']['earlier']['score']) }}</p>
        <p>{{ __('Latest assessment') }}: {{ $passport['comparison']['later']['label'] }} · {{ $scoreText($passport['comparison']['later']['score']) }}</p>
        @if ($passport['comparison']['overall_delta'] !== null)
            <p>{{ __('Change') }}: {{ number_format((float) $passport['comparison']['overall_delta'], 1) }}</p>
        @endif
        @foreach ($passport['comparison']['level_deltas'] as $delta)
            @if ($delta['delta'] !== null)
                <p>{{ __($delta['label']) }} {{ __('Change') }}: {{ number_format((float) $delta['delta'], 1) }}</p>
            @endif
        @endforeach
    @endif
@endif

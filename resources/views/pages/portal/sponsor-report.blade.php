<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Sponsorship report — {{ $child->full_name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; margin: 28px; line-height: 1.45; }
        h1 { font-size: 20px; margin: 0 0 4px; }
        h2 { font-size: 14px; margin: 0 0 6px; border-bottom: 1px solid #ccc; padding-bottom: 4px; }
        .muted { color: #555; margin: 0 0 18px; }
        table { width: 100%; border-collapse: collapse; margin: 8px 0 0; }
        th, td { text-align: left; padding: 5px 4px; border-bottom: 1px solid #ddd; vertical-align: top; }
        th { width: 32%; color: #333; font-weight: bold; }
        section { margin-top: 18px; }
        p { margin: 6px 0; }
    </style>
</head>
<body>
    <h1>Sponsorship report</h1>
    <p class="muted">{{ $child->full_name }} · Prepared for {{ $user->name }} · {{ now()->format('d M Y') }}</p>

    <section>
        <h2>Child profile</h2>
        <table>
            <tr><th>Programme</th><td>{{ $child->programme }}</td></tr>
            <tr><th>School</th><td>{{ $child->school ?: '—' }}</td></tr>
            <tr><th>Grade</th><td>{{ $child->grade ?: '—' }}</td></tr>
            <tr><th>Attendance</th><td>{{ $child->attendance_percent }}%</td></tr>
            <tr><th>Health</th><td>{{ $child->health_percent }}%</td></tr>
            <tr><th>Mentorship</th><td>{{ $child->mentorship_percent }}%</td></tr>
            <tr><th>Sponsorship started</th><td>{{ optional($sponsorship->started_at)->format('d M Y') }}</td></tr>
        </table>
        <p>{{ $child->public_story ?: $child->bio }}</p>
    </section>

    <section>
        <h2>Academic scores</h2>
        <table>
            @forelse ($child->academicScores as $score)
                <tr><th>{{ $score->term_label }}</th><td>{{ $score->score }}</td></tr>
            @empty
                <tr><td colspan="2">No scores yet.</td></tr>
            @endforelse
        </table>
    </section>

    <section>
        <h2>Education support</h2>
        @forelse ($educationSupports as $support)
            <p><strong>{{ $support->school_name }}</strong> ({{ $support->term_label ?: 'ongoing' }}) — fees {{ $support->school_fees_status }}, welfare {{ $support->welfare_status ?: 'n/a' }}</p>
        @empty
            <p>No education support records.</p>
        @endforelse
    </section>

    <section>
        <h2>Termly evaluations</h2>
        @forelse ($evaluations as $evaluation)
            <p><strong>{{ $evaluation->term_label }}</strong>: {{ $evaluation->summary }}</p>
        @empty
            <p>No evaluations yet.</p>
        @endforelse
    </section>

    <section>
        <h2>Communications</h2>
        <table>
            @forelse ($communications as $item)
                <tr><th>{{ $item->occurred_at->format('d M Y') }}</th><td>{{ $item->type }} — {{ $item->summary }}</td></tr>
            @empty
                <tr><td colspan="2">No communications.</td></tr>
            @endforelse
        </table>
    </section>

    <section>
        <h2>Contribution history</h2>
        <table>
            @forelse ($donations as $donation)
                <tr><th>{{ optional($donation->donated_at)->format('d M Y') }}</th><td>{{ $donation->fund }} — KES {{ number_format((float) $donation->amount, 0) }}</td></tr>
            @empty
                <tr><td colspan="2">No contributions recorded.</td></tr>
            @endforelse
        </table>
    </section>
</body>
</html>

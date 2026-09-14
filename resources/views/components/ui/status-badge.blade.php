@props([
    'status' => '',
    'label' => null,
])

@php
    if ($status instanceof \BackedEnum) {
        $status = $status->value;
    }

    $key = strtolower(str_replace([' ', '-'], '_', (string) $status));

    $tones = [
        // Sponsorship agreement statuses
        'pending' => 'bg-amber-500/15 text-amber-900 ring-amber-600/20',
        'active' => 'bg-secondary/15 text-secondary ring-secondary/25',
        'completed' => 'bg-primary/12 text-primary ring-primary/20',
        'cancelled' => 'bg-destructive/12 text-destructive ring-destructive/20',
        'paused' => 'bg-destructive/12 text-destructive ring-destructive/20',
        'ended' => 'bg-primary/12 text-primary ring-primary/20',

        // Intake / child pipeline statuses
        'scouted' => 'bg-muted text-muted-foreground ring-border',
        'needs_assessment' => 'bg-amber-500/15 text-amber-900 ring-amber-600/20',
        'profiled' => 'bg-primary/12 text-primary ring-primary/20',
        'in_review' => 'bg-accent/40 text-accent-foreground ring-accent/50',
        'under_review' => 'bg-accent/40 text-accent-foreground ring-accent/50',
        'approved' => 'bg-secondary/15 text-secondary ring-secondary/25',
        'awaiting_match' => 'bg-secondary/15 text-secondary ring-secondary/25',
        'matched' => 'bg-secondary/15 text-secondary ring-secondary/25',
        'rejected' => 'bg-destructive/12 text-destructive ring-destructive/20',

        // Volunteer / misc
        'engaged' => 'bg-secondary/15 text-secondary ring-secondary/25',
        'declined' => 'bg-destructive/12 text-destructive ring-destructive/20',
        'pipeline' => 'bg-ink/10 text-ink ring-ink/15',
    ];

    $tone = $tones[$key] ?? 'bg-muted text-muted-foreground ring-border';
    $text = $label ?? ucwords(str_replace('_', ' ', (string) $status));
@endphp

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold tracking-wide ring-1 ring-inset '.$tone,
]) }}>
    {{ $text }}
</span>

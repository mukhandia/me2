@props(['items' => [], 'max' => 5, 'caption' => null])

@php
    $count = count($items);
    $cx = 160;
    $cy = 150;
    $radius = 96;
    $rings = [];
    $axes = [];
    $points = [];
    $labels = [];
    if ($count >= 3) {
        for ($ring = 1; $ring <= 4; $ring++) {
            $ringPoints = [];
            for ($i = 0; $i < $count; $i++) {
                $angle = -M_PI / 2 + (2 * M_PI * $i / $count);
                $distance = $radius * ($ring / 4);
                $ringPoints[] = round($cx + cos($angle) * $distance, 1).','.round($cy + sin($angle) * $distance, 1);
            }
            $rings[] = implode(' ', $ringPoints);
        }
        foreach ($items as $i => $item) {
            $angle = -M_PI / 2 + (2 * M_PI * $i / $count);
            $axes[] = [
                'x' => round($cx + cos($angle) * $radius, 1),
                'y' => round($cy + sin($angle) * $radius, 1),
            ];
            $ratio = $max > 0 ? min(max(((float) $item['score']) / $max, 0), 1) : 0;
            $points[] = round($cx + cos($angle) * $radius * $ratio, 1).','.round($cy + sin($angle) * $radius * $ratio, 1);
            $labels[] = [
                'x' => round($cx + cos($angle) * ($radius + 18), 1),
                'y' => round($cy + sin($angle) * ($radius + 18), 1),
                'text' => $item['label'],
            ];
        }
    }
@endphp

@if ($count >= 3)
    <figure>
        <svg viewBox="0 0 320 300" class="mx-auto h-auto w-full max-w-md" role="img" aria-label="{{ $caption ?: __('Category scores') }}">
            @foreach ($rings as $ring)
                <polygon points="{{ $ring }}" fill="none" stroke="currentColor" class="text-border" stroke-width="1"></polygon>
            @endforeach
            @foreach ($axes as $axis)
                <line x1="{{ $cx }}" y1="{{ $cy }}" x2="{{ $axis['x'] }}" y2="{{ $axis['y'] }}" stroke="currentColor" class="text-border" stroke-width="1"></line>
            @endforeach
            <polygon points="{{ implode(' ', $points) }}" fill="currentColor" class="text-primary/30" stroke="currentColor" stroke-width="2"></polygon>
            @foreach ($labels as $label)
                <text x="{{ $label['x'] }}" y="{{ $label['y'] }}" text-anchor="middle" dominant-baseline="middle" class="fill-current text-[9px]">{{ $label['text'] }}</text>
            @endforeach
        </svg>
        @if ($caption)
            <figcaption class="mt-2 text-center text-xs text-muted-foreground">{{ $caption }}</figcaption>
        @endif
    </figure>
@endif

@props(['items' => [], 'max' => 5, 'caption' => null])

<figure>
    <div class="space-y-3">
        @foreach ($items as $item)
            @php
                $score = (float) ($item['score'] ?? 0);
                $percent = $max > 0 ? max(0, min(100, (int) round(($score / $max) * 100))) : 0;
            @endphp
            <div>
                <div class="flex items-center justify-between gap-3 text-sm">
                    <span class="min-w-0 truncate">{{ $item['label'] }}</span>
                    <span class="shrink-0 font-medium">{{ number_format($score, 2) }}</span>
                </div>
                <div class="mt-1 h-2 overflow-hidden rounded-full bg-surface" role="presentation">
                    <div class="h-full rounded-full bg-primary" style="width: {{ $percent }}%"></div>
                </div>
            </div>
        @endforeach
    </div>
    @if ($caption)
        <figcaption class="mt-3 text-xs text-muted-foreground">{{ $caption }}</figcaption>
    @endif
</figure>

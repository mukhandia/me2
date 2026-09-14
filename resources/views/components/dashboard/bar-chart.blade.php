@props(['data' => [], 'caption'])

@php
    $max = max(array_merge(array_column($data, 'value') ?: [], [1]));
@endphp

<figure>
    <div class="flex h-40 items-stretch gap-2 sm:h-48 sm:gap-3">
        @foreach ($data as $item)
            <div class="flex min-w-0 flex-1 flex-col items-center justify-end gap-2">
                <div
                    class="w-full rounded-t-lg bg-primary/85"
                    style="height: {{ max((int) round(($item['value'] / $max) * 88), 4) }}%"
                    role="presentation"
                ></div>
                <span class="truncate text-[0.7rem] text-muted-foreground">{{ $item['label'] }}</span>
            </div>
        @endforeach
    </div>
    <figcaption class="mt-4 text-xs text-muted-foreground">{{ $caption }}</figcaption>
</figure>

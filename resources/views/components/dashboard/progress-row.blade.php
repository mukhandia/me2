@props(['label', 'value'])

<div>
    <div class="flex items-center justify-between gap-4 text-sm">
        <span class="min-w-0 truncate text-muted-foreground">{{ $label }}</span>
        <span class="shrink-0 font-medium">{{ $value }}%</span>
    </div>
    <div class="mt-2 h-2 overflow-hidden rounded-full bg-surface">
        <div class="h-full rounded-full bg-secondary" style="width: {{ $value }}%"></div>
    </div>
</div>

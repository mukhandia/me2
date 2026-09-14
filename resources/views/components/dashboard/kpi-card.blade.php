@props(['label', 'value', 'delta' => null, 'icon'])

<div class="rounded-2xl border border-border bg-card p-4 shadow-soft sm:p-6">
    <div class="flex items-start justify-between gap-3 sm:gap-4">
        <p class="min-w-0 text-sm leading-snug text-muted-foreground">{{ $label }}</p>
        <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-primary/8 text-primary sm:size-10">
            <x-icon :name="$icon" class="size-4 sm:size-5" />
        </span>
    </div>
    <p class="mt-3 font-display text-3xl leading-none sm:mt-4 sm:text-4xl">{{ $value }}</p>
    @if ($delta)
        <p class="mt-2 text-xs text-secondary">{{ $delta }}</p>
    @endif
</div>

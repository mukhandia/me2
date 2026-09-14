@props(['value', 'label'])

<div class="rounded-2xl border border-border bg-card px-7 py-8 text-center shadow-soft">
    <p class="font-display text-4xl text-primary sm:text-5xl">{{ $value }}</p>
    <p class="mt-3 text-sm text-muted-foreground">{{ $label }}</p>
</div>

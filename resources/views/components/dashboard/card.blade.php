@props(['title', 'action' => null, 'class' => ''])

<section {{ $attributes->merge(['class' => 'flex h-full flex-col rounded-2xl border border-border bg-card p-4 shadow-soft sm:p-6 '.$class]) }}>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="font-display text-xl leading-tight sm:text-2xl">{{ $title }}</h2>
        @if ($action)
            <button type="button" class="min-h-11 text-sm font-medium text-primary">{{ $action }}</button>
        @endif
    </div>
    <div class="mt-4 flex-1 sm:mt-6">{{ $slot }}</div>
</section>

@props([
    'title',
    'items' => [],
    'columns' => 1,
])

<x-site.panel>
    <h3 class="font-display text-2xl">{{ $title }}</h3>
    <span class="mt-4 block h-px w-12 bg-accent" aria-hidden="true"></span>
    <ul class="mt-6 grid gap-x-8 gap-y-3 {{ $columns === 2 ? 'sm:grid-cols-2' : '' }}" role="list">
        @foreach ($items as $item)
            <li class="flex gap-3 text-[0.95rem] leading-relaxed text-muted-foreground">
                <span class="mt-[0.6em] size-1.5 shrink-0 rotate-45 bg-secondary" aria-hidden="true"></span>
                <span class="min-w-0">{{ $item }}</span>
            </li>
        @endforeach
    </ul>
</x-site.panel>

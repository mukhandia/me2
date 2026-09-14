@props([
    'title' => null,
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'space-y-2']) }}>
    @if ($title)
        <h1 class="font-display text-2xl leading-tight sm:text-3xl lg:text-4xl">{{ $title }}</h1>
    @endif
    @if ($description)
        <p class="max-w-2xl text-sm text-muted-foreground sm:text-base">{{ $description }}</p>
    @endif
    {{ $slot }}
</div>

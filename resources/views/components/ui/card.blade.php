@props([
    'title' => null,
    'padding' => true,
])

<section {{ $attributes->merge(['class' => 'rounded-2xl border border-border bg-card text-card-foreground shadow-soft']) }}>
    @if ($title || isset($header))
        <header class="border-b border-border px-4 py-3.5 sm:px-6 sm:py-4">
            @if (isset($header))
                {{ $header }}
            @else
                <h2 class="font-display text-lg leading-tight sm:text-xl">{{ $title }}</h2>
            @endif
        </header>
    @endif

    <div @class(['px-4 py-4 sm:px-6 sm:py-5' => $padding])>
        {{ $slot }}
    </div>

    @isset($footer)
        <footer class="border-t border-border px-4 py-3.5 sm:px-6 sm:py-4">
            {{ $footer }}
        </footer>
    @endisset
</section>

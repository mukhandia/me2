@props(['pillars'])

<div class="grid grid-cols-1 gap-5 md:grid-cols-3">
    @foreach ($pillars as $index => $pillar)
        <a
            href="{{ $pillar['to'] }}"
            class="rise group flex h-full flex-col overflow-hidden rounded-2xl border border-border bg-card text-foreground shadow-soft motion-safe:transition motion-safe:duration-300 motion-safe:hover:-translate-y-1 motion-safe:hover:border-primary/40 motion-safe:hover:shadow-lift focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
            style="animation-delay: {{ 80 + ($index * 80) }}ms"
        >
            <div class="relative aspect-[16/9] overflow-hidden">
                <img
                    src="{{ $pillar['image'] }}"
                    srcset="{{ $pillar['image'] }} 800w, {{ $pillar['image'] }} 1600w"
                    sizes="(min-width: 768px) 33vw, 100vw"
                    alt="{{ $pillar['alt'] }}"
                    width="1600"
                    height="900"
                    loading="lazy"
                    decoding="async"
                    class="size-full object-cover motion-safe:transition-transform motion-safe:duration-500 motion-safe:group-hover:scale-[1.04]"
                >
                <span class="absolute bottom-3 left-3 grid size-12 place-items-center rounded-full bg-accent text-accent-foreground shadow-soft">
                    <x-icon :name="$pillar['icon']" class="size-5" />
                </span>
            </div>
            <div class="flex flex-1 flex-col p-7">
                <h2 class="font-display text-2xl leading-snug">{{ $pillar['eyebrow'] }}</h2>
                <p class="mt-3 text-[0.95rem] font-medium leading-snug text-primary">{{ $pillar['title'] }}</p>
                <p class="mt-4 line-clamp-4 text-[0.95rem] leading-relaxed text-muted-foreground">{{ $pillar['body'] }}</p>
                <span class="mt-auto inline-flex min-h-11 items-center gap-2 pt-6 text-[0.95rem] font-medium text-primary">
                    Learn More
                    <x-icon name="arrow-right" class="size-4 motion-safe:transition-transform motion-safe:group-hover:translate-x-1" />
                </span>
            </div>
        </a>
    @endforeach
</div>

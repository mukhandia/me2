@props([
    'supports' => [
        ['title' => 'Regular business coaching', 'description' => 'Review priorities, decisions, and lessons with a trusted guide.'],
        ['title' => 'Customer development', 'description' => 'Understand customers better and strengthen the value offered to them.'],
        ['title' => 'Sales and marketing', 'description' => 'Build practical ways to reach, serve, and retain the right customers.'],
        ['title' => 'Operations improvement', 'description' => 'Make everyday processes more reliable, efficient, and consistent.'],
        ['title' => 'Financial management', 'description' => 'Use records and cash-flow information to make more informed decisions.'],
        ['title' => 'Quality and compliance', 'description' => 'Improve standards and understand relevant responsibilities as the enterprise develops.'],
        ['title' => 'Networks and partnerships', 'description' => 'Develop useful relationships across markets, professions, and support ecosystems.'],
        ['title' => 'Team and leadership growth', 'description' => 'Strengthen responsible leadership as roles and opportunities expand.'],
    ],
    'progression' => [
        ['stage' => 'START-UP', 'description' => 'Test the offer and establish the basics.'],
        ['stage' => 'SURVIVAL', 'description' => 'Build dependable activity and manage cash carefully.'],
        ['stage' => 'STABILITY', 'description' => 'Create consistent systems, customers, and decisions.'],
        ['stage' => 'GROWTH', 'description' => 'Expand responsibly from a stronger foundation.'],
    ],
    'ctaHref' => '#',
])

<x-site.section id="grow" tone="surface">
    <div class="max-w-3xl">
        <x-site.eyebrow tone="primary">Grow</x-site.eyebrow>
        <x-site.heading as="h2" size="md" class="mt-5">Strengthen the enterprise at every stage</x-site.heading>
        <p class="mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
            Growth is not a single leap. Support changes as an enterprise learns to operate consistently,
            serve customers well, withstand pressure, and expand without losing its purpose.
        </p>
    </div>

    <ol class="mt-12 grid gap-3 lg:grid-cols-4" aria-label="Enterprise growth progression">
        @foreach ($progression as $index => $step)
            <li class="relative overflow-hidden rounded-2xl bg-ink p-6 text-ink-foreground shadow-soft">
                <div
                    class="pointer-events-none absolute inset-0 bg-gradient-to-br from-primary/25 via-transparent to-accent/10"
                    aria-hidden="true"
                ></div>
                <div class="relative flex items-center justify-between gap-4">
                    <span class="font-display text-2xl text-accent">
                        {{ is_array($step) ? ($step['stage'] ?? '') : $step }}
                    </span>
                    <span class="text-xs font-medium tracking-wide text-ink-foreground/55">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                </div>
                @if (is_array($step) && ! empty($step['description']))
                    <p class="relative mt-4 text-sm leading-relaxed text-ink-foreground/80">{{ $step['description'] }}</p>
                @endif
            </li>
        @endforeach
    </ol>

    <div class="mt-10 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($supports as $index => $support)
            <article class="reveal group rounded-2xl border border-border/80 bg-background p-5 transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/25 hover:shadow-[0_8px_24px_color-mix(in_oklab,var(--color-ink)_8%,transparent)] sm:p-6">
                <span class="font-display text-lg text-primary">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                <h3 class="mt-3 font-display text-xl leading-snug text-foreground">
                    {{ is_array($support) ? ($support['title'] ?? '') : $support }}
                </h3>
                @if (is_array($support) && ! empty($support['description']))
                    <p class="mt-2.5 text-sm leading-relaxed text-muted-foreground">{{ $support['description'] }}</p>
                @endif
            </article>
        @endforeach
    </div>

    <div class="mt-10">
        <x-site.action-link :href="$ctaHref" variant="primary" class="!bg-ink !text-ink-foreground">
            Explore Growth Support
            <x-icon name="arrow-right" class="size-4" />
        </x-site.action-link>
    </div>
</x-site.section>

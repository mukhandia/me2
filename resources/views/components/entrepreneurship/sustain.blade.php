@props([
    'monitoringAreas' => [
        'Customer activity and feedback',
        'Sales and income patterns',
        'Costs, cash flow, and records',
        'Product or service quality',
        'Stock, tools, and other resources',
        'Operations and delivery',
        'Team wellbeing and responsibilities',
        'Legal, safety, and ethical responsibilities',
        'Community and environmental impact',
        'Goals, risks, and next steps',
    ],
    'interventions' => [
        ['title' => 'Focused coaching', 'description' => 'Work through a specific decision, challenge, or capability gap.'],
        ['title' => 'Refresher learning', 'description' => 'Revisit practical skills such as records, pricing, customer care, or planning.'],
        ['title' => 'Specialist referral', 'description' => 'Connect to an appropriate independent professional or partner where available.'],
        ['title' => 'Plan adjustment', 'description' => 'Revise priorities, timelines, or methods when evidence shows that change is needed.'],
        ['title' => 'Peer connection', 'description' => 'Learn from entrepreneurs facing similar stages or challenges.'],
    ],
    'ctaHref' => '#',
])

<x-site.section id="sustain">
    <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
        <div class="lg:col-span-5">
            <x-site.eyebrow tone="primary">Sustain</x-site.eyebrow>
            <x-site.heading as="h2" size="md" class="mt-5">Supportive monitoring that helps enterprises adapt</x-site.heading>
            <p class="mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                Monitoring is a respectful check-in, not a fault-finding exercise. It creates space to notice
                progress, understand pressures early, learn from evidence, and agree on practical next steps.
            </p>

            <div class="mt-8 rounded-2xl bg-ink p-6 text-ink-foreground shadow-soft">
                <h3 class="font-display text-xl text-ink-foreground">A shared learning process</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-foreground/75">
                    Findings guide conversation and appropriate support. They do not replace the
                    entrepreneur’s ownership, judgement, or responsibility.
                </p>
            </div>

            <div class="mt-8">
                <x-site.action-link :href="$ctaHref" variant="primary" class="!bg-ink !text-ink-foreground">
                    Learn About Ongoing Support
                    <x-icon name="arrow-right" class="size-4" />
                </x-site.action-link>
            </div>
        </div>

        <div class="lg:col-span-7">
            <h3 class="font-display text-2xl">What check-ins may explore</h3>
            <ol class="mt-6 grid gap-2.5 sm:grid-cols-2" role="list">
                @foreach ($monitoringAreas as $index => $area)
                    <li class="flex items-center gap-3 rounded-xl border border-border/80 bg-surface px-4 py-3.5 text-sm leading-relaxed transition-colors hover:border-primary/25 hover:bg-primary/[0.05]">
                        <span class="font-display text-lg text-primary">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <span>{{ is_array($area) ? ($area['title'] ?? $area['label'] ?? '') : $area }}</span>
                    </li>
                @endforeach
            </ol>

            <div class="mt-10">
                <h3 class="font-display text-2xl">Possible interventions</h3>
                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    @foreach ($interventions as $intervention)
                        <article class="rounded-2xl border border-border/80 bg-gradient-to-br from-surface to-background p-5 transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/25">
                            <h4 class="font-display text-lg text-foreground">
                                {{ is_array($intervention) ? ($intervention['title'] ?? '') : $intervention }}
                            </h4>
                            @if (is_array($intervention) && ! empty($intervention['description']))
                                <p class="mt-2 text-sm leading-relaxed text-muted-foreground">{{ $intervention['description'] }}</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-site.section>

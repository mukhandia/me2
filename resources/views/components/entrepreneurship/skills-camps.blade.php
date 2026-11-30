@props([
    'capabilities' => [
        ['title' => 'Opportunity spotting', 'description' => 'Notice unmet needs and practical opportunities within the community.'],
        ['title' => 'Problem definition', 'description' => 'Listen carefully and define the real problem before proposing a solution.'],
        ['title' => 'Creative problem-solving', 'description' => 'Generate and compare useful responses with the resources already available.'],
        ['title' => 'Customer discovery', 'description' => 'Speak with the people affected and test whether a solution creates value.'],
        ['title' => 'Product and service design', 'description' => 'Turn an idea into a simple offer that can be demonstrated and improved.'],
        ['title' => 'Costing and pricing', 'description' => 'Understand basic costs and set a fair, sustainable price.'],
        ['title' => 'Money management', 'description' => 'Keep simple records and make responsible decisions about income and expenses.'],
        ['title' => 'Communication and teamwork', 'description' => 'Explain ideas clearly, share responsibilities, and learn through feedback.'],
        ['title' => 'Testing and improvement', 'description' => 'Start small, measure what works, and strengthen the solution over time.'],
    ],
    'communityProblems' => [
        'Reducing food waste in a local market',
        'Improving access to useful services',
        'Creating value from reusable materials',
    ],
    'ctaHref' => '#',
])

<x-site.section id="skills-camps" class="relative overflow-hidden">
    <div class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top_right,color-mix(in_oklch,var(--color-primary)_10%,transparent),transparent_55%)]" aria-hidden="true"></div>

    <div class="grid gap-12 lg:grid-cols-12 lg:gap-14 lg:items-start">
        <div class="lg:col-span-5 lg:sticky lg:top-28">
            <x-site.eyebrow tone="primary">Skills Camps</x-site.eyebrow>
            <x-site.heading as="h2" size="md" class="mt-5">Build skills by solving real community problems</x-site.heading>
            <p class="mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                Skills Camps are practical learning spaces where young people work together, listen to their
                communities, and develop useful responses to challenges they can see around them.
            </p>

            <div class="mt-8 rounded-2xl border border-primary/15 bg-[linear-gradient(160deg,color-mix(in_oklch,var(--color-ink)_92%,transparent),color-mix(in_oklch,var(--color-primary)_85%,transparent))] p-6 text-ink-foreground shadow-soft sm:p-7">
                <h3 class="font-display text-2xl text-ink-foreground">Practice starts close to home</h3>
                <ul class="mt-5 grid gap-3.5" role="list">
                    @foreach ($communityProblems as $problem)
                        <li class="flex gap-3 text-[0.95rem] leading-relaxed text-ink-foreground/80">
                            <span class="mt-1.5 grid size-5 shrink-0 place-items-center rounded-full bg-accent/25 text-accent" aria-hidden="true">
                                <span class="size-1.5 rounded-full bg-accent"></span>
                            </span>
                            <span>{{ is_array($problem) ? ($problem['label'] ?? $problem['title'] ?? '') : $problem }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="mt-8">
                <x-site.action-link
                    :href="$ctaHref"
                    variant="primary"
                    class="!bg-ink !text-ink-foreground transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lift focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
                >
                    Join a Skills Camp
                    <x-icon name="arrow-right" class="size-4" />
                </x-site.action-link>
            </div>
        </div>

        <ol class="grid gap-3 sm:grid-cols-2 lg:col-span-7" role="list">
            @foreach ($capabilities as $index => $capability)
                <li class="reveal group rounded-2xl border border-primary/10 bg-background/90 p-5 shadow-soft transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/25 hover:shadow-lift sm:p-6">
                    <div class="flex items-start gap-4">
                        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-ink text-[0.8rem] font-semibold tracking-wide text-ink-foreground transition-transform duration-200 group-hover:scale-105" aria-hidden="true">
                            {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <div class="min-w-0">
                            <h3 class="font-display text-xl leading-snug text-foreground">
                                {{ is_array($capability) ? ($capability['title'] ?? '') : $capability }}
                            </h3>
                            @if (is_array($capability) && ! empty($capability['description']))
                                <p class="mt-2 text-sm leading-relaxed text-muted-foreground">{{ $capability['description'] }}</p>
                            @endif
                        </div>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</x-site.section>

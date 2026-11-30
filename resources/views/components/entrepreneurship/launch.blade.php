@props([
    'supportTypes' => [
        ['title' => 'Business planning', 'description' => 'Clarify the offer, customer, operating plan, and immediate priorities.'],
        ['title' => 'Mentorship', 'description' => 'Learn alongside experienced people who can ask useful questions and share perspective.'],
        ['title' => 'Product testing', 'description' => 'Test a simple version of the product or service with intended customers.'],
        ['title' => 'Registration guidance', 'description' => 'Understand relevant formalization steps and where to obtain authoritative help.'],
        ['title' => 'Financial practices', 'description' => 'Set up simple budgeting, pricing, cash-flow, and record-keeping habits.'],
        ['title' => 'Market connections', 'description' => 'Build relationships with potential customers, peers, suppliers, and partners.'],
        ['title' => 'Resource linkages', 'description' => 'Where appropriate, connect with independent partners offering relevant resources.'],
    ],
    'ctaHref' => '#',
])

<x-site.section id="launch">
    <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
        <div class="lg:col-span-4">
            <x-site.eyebrow tone="primary">Launch</x-site.eyebrow>
            <x-site.heading as="h2" size="md" class="mt-5">Move from a tested idea to a responsible start</x-site.heading>
            <p class="mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
                Launch support is practical and tailored. It helps an entrepreneur prepare, test assumptions,
                and begin at a scale they can understand and manage.
            </p>

            <div class="mt-8 rounded-2xl border border-primary/15 bg-primary/[0.06] p-5 sm:p-6">
                <p class="eyebrow text-primary">Important to know</p>
                <p class="mt-3 text-sm leading-relaxed text-muted-foreground">
                    Participation is not an automatic grant or a promise of funding. Any resource support depends
                    on assessment, programme fit, partner availability, and the requirements attached to that support.
                </p>
            </div>

            <div class="mt-8">
                <x-site.action-link :href="$ctaHref" variant="primary" class="!bg-ink !text-ink-foreground">
                    Explore Launch Support
                    <x-icon name="arrow-right" class="size-4" />
                </x-site.action-link>
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 lg:col-span-8">
            @foreach ($supportTypes as $index => $support)
                <article class="reveal group rounded-2xl border border-border/80 bg-surface p-5 transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/25 hover:bg-gradient-to-br hover:from-surface hover:to-primary/[0.06] sm:p-6">
                    <div class="flex items-start gap-4">
                        <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-ink/90 font-display text-sm text-ink-foreground">
                            {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <div>
                            <h3 class="font-display text-xl leading-snug text-foreground">
                                {{ is_array($support) ? ($support['title'] ?? '') : $support }}
                            </h3>
                            @if (is_array($support) && ! empty($support['description']))
                                <p class="mt-2.5 text-sm leading-relaxed text-muted-foreground">{{ $support['description'] }}</p>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</x-site.section>

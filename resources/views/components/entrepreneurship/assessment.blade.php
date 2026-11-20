@props([
    'areas' => [
        ['title' => 'The problem', 'description' => 'Is the need clear, specific, and grounded in the community?'],
        ['title' => 'The proposed solution', 'description' => 'Does the idea offer a practical and useful response to that need?'],
        ['title' => 'The people served', 'description' => 'Is there evidence that intended customers or users value the solution?'],
        ['title' => 'The plan and capacity', 'description' => 'Can the entrepreneur explain the next steps, responsibilities, and resources required?'],
        ['title' => 'Responsible potential', 'description' => 'Can the initiative grow in an ethical, financially aware, and community-minded way?'],
    ],
    'ctaHref' => '#',
])

<x-site.section id="assessment" tone="surface" class="relative overflow-hidden">
    <div class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_bottom_left,color-mix(in_oklch,var(--color-primary)_12%,transparent),transparent_50%)]" aria-hidden="true"></div>

    <div class="mx-auto max-w-3xl text-center">
        <x-site.eyebrow tone="primary" class="justify-center">Public Assessment Explainer</x-site.eyebrow>
        <x-site.heading as="h2" size="md" class="mt-5">How ideas are considered</x-site.heading>
        <p class="mt-6 text-[1.0625rem] leading-[1.85] text-muted-foreground">
            Assessment is a conversation about readiness, evidence, and the support an entrepreneur may need
            next. It helps everyone understand an initiative more clearly; it is not a public scorecard.
        </p>
    </div>

    <ol class="mt-12 grid gap-3 sm:grid-cols-2 lg:grid-cols-6" role="list">
        @foreach ($areas as $index => $area)
            @php
                $isSecondRowStart = count($areas) === 5 && $index === 3;
            @endphp
            <li class="reveal group flex flex-col rounded-2xl border border-primary/10 bg-background/90 p-6 shadow-soft transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/25 hover:shadow-lift lg:col-span-2 {{ $isSecondRowStart ? 'lg:col-start-2' : '' }}">
                <span class="grid size-11 place-items-center rounded-full bg-ink text-base font-semibold text-ink-foreground transition-transform duration-200 group-hover:scale-105" aria-hidden="true">
                    {{ $index + 1 }}
                </span>
                <h3 class="mt-5 font-display text-xl leading-snug text-foreground">
                    {{ is_array($area) ? ($area['title'] ?? '') : $area }}
                </h3>
                @if (is_array($area) && ! empty($area['description']))
                    <p class="mt-3 flex-1 text-sm leading-relaxed text-muted-foreground">{{ $area['description'] }}</p>
                @endif
            </li>
        @endforeach
    </ol>

    <div class="mt-12 flex flex-col gap-6 rounded-2xl border border-primary/15 bg-[linear-gradient(135deg,color-mix(in_oklch,var(--color-ink)_96%,transparent)_0%,color-mix(in_oklch,var(--color-primary)_88%,transparent)_100%)] p-6 text-ink-foreground shadow-soft sm:flex-row sm:items-center sm:justify-between sm:gap-8 sm:p-8">
        <div class="flex gap-4">
            <span class="grid size-11 shrink-0 place-items-center rounded-full bg-accent/20 text-accent" aria-hidden="true">
                <x-icon name="lightbulb" class="size-5" />
            </span>
            <div>
                <h3 class="font-display text-xl text-ink-foreground">An idea is a starting point</h3>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-ink-foreground/75">
                    Having an idea alone does not guarantee programme support, resources, partnership, or funding.
                    Decisions also consider evidence, readiness, fit, and available capacity.
                </p>
            </div>
        </div>
        <a
            href="{{ $ctaHref }}"
            class="mt-0 inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-full bg-ink-foreground px-7 py-3.5 text-[0.95rem] font-semibold text-ink shadow-soft transition-all duration-200 hover:-translate-y-0.5 hover:bg-white hover:shadow-lift focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent sm:mt-0"
        >
            Learn About Assessment
        </a>
    </div>
</x-site.section>

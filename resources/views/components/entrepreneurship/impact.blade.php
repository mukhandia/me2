@props([
    'centralQuestion',
    'groups' => [],
    'eyebrow' => __('Measuring what matters'),
])

<section
    id="impact"
    {{ $attributes->merge(['class' => 'bg-surface py-20 text-foreground sm:py-28 lg:py-32']) }}
    aria-labelledby="impact-heading"
>
    <x-site.container>
        <div class="mx-auto max-w-3xl text-center">
            <p class="eyebrow text-primary">{{ $eyebrow }}</p>
            <x-site.heading id="impact-heading" as="h2" size="md" class="mt-5">
                {{ $centralQuestion }}
            </x-site.heading>
        </div>

        <div class="mt-12 grid gap-4 lg:grid-cols-3">
            @foreach ($groups as $group)
                <div class="rounded-2xl border border-border/80 bg-background p-6 shadow-[0_1px_0_color-mix(in_oklab,var(--color-ink)_4%,transparent)] sm:p-7 lg:p-8">
                    <div class="flex items-center gap-3">
                        <span class="size-2.5 shrink-0 rounded-full bg-primary" aria-hidden="true"></span>
                        <h3 class="font-display text-2xl text-foreground">
                            {{ $group['name'] ?? '' }}
                        </h3>
                    </div>

                    <dl class="mt-6 grid gap-3">
                        @foreach (($group['indicators'] ?? []) as $indicator)
                            @php($value = $indicator['value'] ?? null)
                            <div class="flex items-start justify-between gap-5 rounded-xl bg-surface/90 px-4 py-3.5">
                                <dt class="text-sm leading-6 text-muted-foreground">
                                    {{ $indicator['label'] ?? '' }}
                                </dt>
                                <dd class="shrink-0 font-display text-2xl leading-6 text-primary">
                                    {{ is_null($value) ? '—' : $value }}
                                </dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            @endforeach
        </div>

        <p class="mt-8 text-center text-sm text-muted-foreground">
            {{ __('These indicators will be updated as ME2 supplies verified data.') }}
        </p>
    </x-site.container>
</section>

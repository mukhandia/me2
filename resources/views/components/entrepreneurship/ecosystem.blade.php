@props(['nodes' => []])

@if (! empty($nodes))
    <div {{ $attributes }}>
        <p class="mb-8 eyebrow text-primary">
            {{ __('Connected development pathway') }}
        </p>

        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
            @foreach ($nodes as $node)
                <details class="group min-w-0 overflow-hidden rounded-2xl border border-border/80 bg-surface shadow-[0_1px_0_color-mix(in_oklab,var(--color-ink)_4%,transparent)] open:border-primary/25 open:bg-gradient-to-b open:from-primary/[0.07] open:to-surface transition-colors">
                    <summary class="flex min-h-20 cursor-pointer list-none items-center justify-between gap-3 px-5 py-4 text-left transition-colors hover:bg-primary/[0.05] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary [&::-webkit-details-marker]:hidden">
                        <span class="font-display text-base leading-snug text-foreground">
                            {{ $node['name'] }}
                        </span>
                        <span class="grid size-8 shrink-0 place-items-center rounded-full bg-ink text-ink-foreground transition-transform duration-200 group-open:rotate-45" aria-hidden="true">
                            <span class="text-xl leading-none">+</span>
                        </span>
                    </summary>

                    <div class="px-5 pb-5 pt-1">
                        <p class="text-sm leading-relaxed text-muted-foreground">
                            {{ $node['purpose'] }}
                        </p>

                        @if (! empty($node['subtopics']))
                            <ul class="mt-4 grid gap-2.5">
                                @foreach ($node['subtopics'] as $subtopic)
                                    <li class="flex gap-2.5 text-sm leading-relaxed text-foreground">
                                        <span class="mt-2 size-1.5 shrink-0 rounded-full bg-primary" aria-hidden="true"></span>
                                        <span>
                                            @if (is_array($subtopic))
                                                <span class="font-medium">{{ $subtopic['title'] ?? '' }}</span>
                                                @if (! empty($subtopic['body']))
                                                    <span class="mt-1 block text-muted-foreground">{{ $subtopic['body'] }}</span>
                                                @endif
                                            @else
                                                {{ $subtopic }}
                                            @endif
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <a
                            href="{{ $node['ctaHref'] ?? '#' }}"
                            class="mt-5 inline-flex min-h-11 items-center gap-2 rounded-full bg-ink px-5 py-2.5 text-sm font-semibold text-ink-foreground transition-all duration-200 hover:-translate-y-0.5 hover:shadow-soft focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
                        >
                            {{ $node['ctaLabel'] ?? $node['cta'] ?? __('Learn more') }}
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </details>
            @endforeach
        </div>
    </div>
@endif

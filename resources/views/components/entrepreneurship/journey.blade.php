@props(['stages' => []])

@php
    /**
     * Expected stage shape:
     * array{key: string, number: int|string, title: string, body: string}
     *
     * The key may be supplied as each item's `key` value or as its array key.
     *
     * @var array<int|string, array{key?: string, number: int|string, title: string, body: string}> $stages
     */
    if (class_exists(\App\Entrepreneurship\Content\EntrepreneurshipPage::class)) {
        $stages = \App\Entrepreneurship\Content\EntrepreneurshipPage::journeyStages();
    }

    $journeyId = 'entrepreneurship-journey-'.\Illuminate\Support\Str::uuid();
@endphp

<section
    {{ $attributes->merge(['class' => 'overflow-hidden']) }}
    aria-labelledby="{{ $journeyId }}-heading"
    data-entrepreneurship-journey
>
    <div class="max-w-2xl">
        <p class="eyebrow text-primary">
            {{ __('The entrepreneurship journey') }}
        </p>
        <x-site.heading
            :id="$journeyId.'-heading'"
            as="h2"
            size="md"
            class="mt-5 text-foreground"
        >
            {{ __('From discovery to lasting growth') }}
        </x-site.heading>
        <p class="mt-5 leading-7 text-muted-foreground">
            {{ __('Explore each stage of the path from a promising idea to a resilient, impact-led enterprise.') }}
        </p>
    </div>

    @if (count($stages) > 0)
        <div
            class="mt-12 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5"
            role="tablist"
            aria-label="{{ __('Entrepreneurship journey stages') }}"
        >
            @foreach ($stages as $key => $stage)
                @php
                    $stageKey = (string) ($stage['key'] ?? $key);
                    $tabId = $journeyId.'-tab-'.$stageKey;
                    $panelId = $journeyId.'-panel-'.$stageKey;
                @endphp
                <button
                    id="{{ $tabId }}"
                    type="button"
                    role="tab"
                    aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                    aria-controls="{{ $panelId }}"
                    data-journey-tab
                    class="group relative min-h-32 overflow-hidden rounded-2xl border border-border/80 bg-surface px-4 py-5 text-left shadow-[0_1px_0_color-mix(in_oklab,var(--color-ink)_4%,transparent)] transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/25 hover:bg-primary/[0.06] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary aria-selected:border-ink aria-selected:bg-ink aria-selected:text-ink-foreground aria-selected:shadow-soft"
                >
                    <span class="block text-[0.7rem] font-semibold tracking-[0.16em] text-primary uppercase group-aria-selected:text-accent">
                        {{ __('Stage :number', ['number' => $stage['number'] ?? $loop->iteration]) }}
                    </span>
                    <span class="mt-3 block font-display text-xl leading-tight">
                        {{ __($stage['title'] ?? $stageKey) }}
                    </span>
                    @unless ($loop->last)
                        <span class="absolute right-3 bottom-3 text-primary/45 transition group-hover:text-primary group-aria-selected:text-accent/80" aria-hidden="true">
                            &rarr;
                        </span>
                    @endunless
                </button>
            @endforeach
        </div>

        <div class="mt-4">
            @foreach ($stages as $key => $stage)
                @php
                    $stageKey = (string) ($stage['key'] ?? $key);
                    $tabId = $journeyId.'-tab-'.$stageKey;
                    $panelId = $journeyId.'-panel-'.$stageKey;
                @endphp
                <div
                    id="{{ $panelId }}"
                    role="tabpanel"
                    aria-labelledby="{{ $tabId }}"
                    data-journey-panel
                    class="rounded-2xl border border-border/80 bg-gradient-to-br from-surface via-background to-primary/[0.04] p-6 shadow-[0_1px_0_color-mix(in_oklab,var(--color-ink)_4%,transparent)] sm:p-8"
                    @if (! $loop->first) hidden @endif
                >
                    <div class="flex items-start gap-4 sm:gap-5">
                        <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-ink font-display text-xl text-ink-foreground shadow-soft">
                            {{ str_pad((string) ($stage['number'] ?? $loop->iteration), 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <div>
                            <h3 class="font-display text-2xl text-foreground sm:text-3xl">
                                {{ $stage['title'] ?? $stageKey }}
                            </h3>
                            @if (! empty($stage['subtitle']))
                                <p class="mt-2 text-sm font-medium text-primary">{{ $stage['subtitle'] }}</p>
                            @endif
                            <p class="mt-3 max-w-3xl leading-7 text-muted-foreground">
                                {{ $stage['body'] ?? '' }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="mt-8 rounded-2xl border border-dashed border-border bg-surface/70 p-6 text-muted-foreground">
            {{ __('Journey stages will be available soon.') }}
        </p>
    @endif

    <div class="mt-10 flex flex-col gap-5 rounded-2xl bg-ink p-6 text-ink-foreground sm:flex-row sm:items-end sm:justify-between sm:p-8">
        <div>
            <p class="eyebrow text-accent">{{ __('Outcome') }}</p>
            <p class="mt-2 font-display text-3xl text-ink-foreground">{{ __('Impact') }}</p>
        </div>
        <p class="max-w-2xl leading-7 text-ink-foreground/75">
            {{ __('Stronger enterprises create sustainable livelihoods, resilient communities, and meaningful change.') }}
        </p>
    </div>
</section>

<script>
    (() => {
        const root = document.currentScript.previousElementSibling;

        root?.addEventListener('click', (event) => {
            const selectedTab = event.target.closest('[data-journey-tab]');

            if (! selectedTab || ! root.contains(selectedTab)) return;

            root.querySelectorAll('[data-journey-tab]').forEach((tab) => {
                tab.setAttribute('aria-selected', String(tab === selectedTab));
            });

            root.querySelectorAll('[data-journey-panel]').forEach((panel) => {
                panel.hidden = panel.id !== selectedTab.getAttribute('aria-controls');
            });
        });
    })();
</script>

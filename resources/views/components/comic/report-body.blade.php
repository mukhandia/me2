@props(['report', 'churchName' => 'Church'])

@php
    $max = (float) ($report['max_scale'] ?? 5);
    $percent = function ($score) use ($max) {
        if ($score === null || $max <= 0) {
            return 0;
        }

        return (int) max(0, min(100, round(((float) $score / $max) * 100)));
    };
    $levelItems = collect($report['levels'] ?? [])->map(fn ($level) => ['label' => $level['name'], 'score' => $level['score']])->all();
@endphp

<div class="space-y-8">
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.card title="Overall CoMiC score">
            <p class="font-display text-4xl">{{ $report['overall'] === null ? '—' : number_format((float) $report['overall'], 2) }}</p>
            <div class="mt-4">
                <x-dashboard.progress-row label="Overall" :value="$percent($report['overall'] ?? null)" />
            </div>
        </x-ui.card>
        @foreach ($report['levels'] ?? [] as $level)
            <x-ui.card :title="$level['name'].' score'">
                <p class="font-display text-4xl">{{ number_format((float) $level['score'], 2) }}</p>
                <div class="mt-4">
                    <x-dashboard.progress-row :label="$level['name']" :value="$percent($level['score'])" />
                </div>
            </x-ui.card>
        @endforeach
    </section>

    <x-ui.card title="Scores by level">
        <x-comic.score-bars :items="$levelItems" :max="$max" caption="Each bar is the weighted level score on the configured scale." />
    </x-ui.card>

    @foreach ($report['levels'] ?? [] as $level)
        @php
            $categoryItems = collect($level['categories'])->map(fn ($category) => ['label' => $category['name'], 'score' => $category['score']])->all();
        @endphp
        <x-ui.card :title="$level['name'].' categories'">
            <div class="grid gap-6 lg:grid-cols-2">
                <x-comic.radar-chart :items="$categoryItems" :max="$max" :caption="$level['name'].' radar'" />
                <x-comic.score-bars :items="$categoryItems" :max="$max" :caption="$level['name'].' category scores'" />
            </div>
        </x-ui.card>
    @endforeach

    @foreach ([
        'strengths' => 'Strengths',
        'gaps' => 'Communication gaps',
        'priorities' => 'Priority areas',
    ] as $key => $heading)
        <x-ui.card :title="$heading">
            @if (empty($report[$key]))
                <p class="text-sm text-muted-foreground">No categories meet the configured threshold for this section.</p>
            @else
                <ul class="space-y-2 text-sm">
                    @foreach ($report[$key] as $item)
                        <li class="flex items-center justify-between gap-3">
                            <span>{{ $item['level'] }} · {{ $item['category'] }}</span>
                            <span class="font-medium">{{ number_format((float) $item['score'], 2) }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-ui.card>
    @endforeach

    @foreach ([
        'interventions' => 'Recommended interventions',
        'training' => 'Suggested CoMiC training',
        'infrastructure' => 'Recommended infrastructure',
        'next_steps' => 'Suggested next steps',
    ] as $key => $heading)
        <x-ui.card :title="$heading">
            @if (empty($report[$key]))
                <p class="text-sm text-muted-foreground">No CoMiC recommendation is configured for this score range.</p>
            @else
                <div class="space-y-5">
                    @foreach ($report[$key] as $item)
                        <article>
                            <h3 class="font-medium">{{ $item['title'] }}</h3>
                            @if ($item['category'] || $item['level'])
                                <p class="mt-1 text-xs text-muted-foreground">
                                    {{ $item['level'] }}@if ($item['category']) · {{ $item['category'] }}@endif
                                    · {{ number_format((float) $item['score'], 2) }}
                                </p>
                            @endif
                            <p class="mt-2 text-sm">{{ $item['body'] }}</p>
                            <p class="mt-2 text-sm text-muted-foreground">Where the church takes part: {{ $item['participation'] }}</p>
                        </article>
                    @endforeach
                </div>
            @endif
        </x-ui.card>
    @endforeach

    <x-ui.card title="Technology readiness">
        @if (($report['technology_readiness']['score'] ?? null) === null)
            <p class="text-sm text-muted-foreground">No category is marked as the technology readiness measure, or that category was not scored.</p>
        @else
            <p class="font-display text-3xl">{{ number_format((float) $report['technology_readiness']['score'], 2) }}</p>
            <p class="mt-2 text-sm text-muted-foreground">
                {{ $report['technology_readiness']['category'] }}
                @if ($report['technology_readiness']['band'])
                    · {{ $report['technology_readiness']['band'] }}
                @endif
            </p>
            <div class="mt-4">
                <x-dashboard.progress-row label="Technology readiness" :value="$percent($report['technology_readiness']['score'])" />
            </div>
            <div class="mt-5 space-y-4">
                @forelse ($report['technology_readiness']['narratives'] as $item)
                    <article>
                        <h3 class="font-medium">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-sm">{{ $item['body'] }}</p>
                        <p class="mt-2 text-sm text-muted-foreground">Where the church takes part: {{ $item['participation'] }}</p>
                    </article>
                @empty
                    <p class="text-sm text-muted-foreground">No technology readiness narrative is configured for this score.</p>
                @endforelse
            </div>
        @endif
    </x-ui.card>
</div>

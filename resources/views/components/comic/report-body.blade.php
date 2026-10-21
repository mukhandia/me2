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
    $categorySlug = function (?string $name): ?string {
        if ($name === null || $name === '' || ! \Illuminate\Support\Facades\Schema::hasTable('comic_categories')) {
            return null;
        }

        return \App\Models\ComicCategory::query()->where('name', $name)->value('slug');
    };
    $toolkitItems = \Illuminate\Support\Facades\Schema::hasTable('toolkit_items')
        ? \App\Toolkit\Models\ToolkitItem::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug'])
        : collect();
    $libraryItems = \Illuminate\Support\Facades\Schema::hasTable('library_resources')
        ? \App\Resources\Models\LibraryResource::query()->where('is_published', true)->orderBy('title')->get(['id', 'title', 'slug'])
        : collect();
    $linkedTools = function (array $item) use ($toolkitItems, $libraryItems): array {
        $haystack = strtolower(trim(($item['title'] ?? '').' '.($item['body'] ?? '')));
        $links = [];

        foreach ($toolkitItems as $tool) {
            if (strlen($tool->name) >= 10 && str_contains($haystack, strtolower($tool->name))) {
                $links[] = ['label' => $tool->name, 'href' => route('toolkit.show', $tool)];
            }
        }

        foreach ($libraryItems as $resource) {
            if (strlen($resource->title) >= 10 && str_contains($haystack, strtolower($resource->title))) {
                $links[] = ['label' => $resource->title, 'href' => route('resources.show', $resource)];
            }
        }

        return $links;
    };
@endphp

<div class="space-y-8">
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.card :title="__('Overall CoMiC score')">
            <p class="font-display text-4xl">{{ $report['overall'] === null ? '—' : number_format((float) $report['overall'], 2) }}</p>
            <div class="mt-4">
                <x-dashboard.progress-row :label="__('Overall')" :value="$percent($report['overall'] ?? null)" />
            </div>
        </x-ui.card>
        @foreach ($report['levels'] ?? [] as $level)
            <x-ui.card :title="__(':name score', ['name' => $level['name']])">
                <p class="font-display text-4xl">{{ number_format((float) $level['score'], 2) }}</p>
                <div class="mt-4">
                    <x-dashboard.progress-row :label="$level['name']" :value="$percent($level['score'])" />
                </div>
            </x-ui.card>
        @endforeach
    </section>

    <x-ui.card :title="__('Scores by level')">
        <x-comic.score-bars :items="$levelItems" :max="$max" :caption="__('Each bar is the weighted level score on the configured scale.')" />
    </x-ui.card>

    @foreach ($report['levels'] ?? [] as $level)
        @php
            $categoryItems = collect($level['categories'])->map(fn ($category) => ['label' => $category['name'], 'score' => $category['score']])->all();
        @endphp
        <x-ui.card :title="__(':name categories', ['name' => $level['name']])">
            <div class="grid gap-6 lg:grid-cols-2">
                <x-comic.radar-chart :items="$categoryItems" :max="$max" :caption="__(':name radar', ['name' => $level['name']])" />
                <x-comic.score-bars :items="$categoryItems" :max="$max" :caption="__(':name category scores', ['name' => $level['name']])" />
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
                <p class="text-sm text-muted-foreground">{{ __('No categories meet the configured threshold for this section.') }}</p>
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
        'interventions' => __('Recommended interventions'),
        'training' => __('Suggested CoMiC training'),
        'infrastructure' => __('Recommended infrastructure'),
        'next_steps' => __('Suggested next steps'),
    ] as $key => $heading)
        <x-ui.card :title="$heading">
            @if (empty($report[$key]))
                <p class="text-sm text-muted-foreground">{{ __('No CoMiC recommendation is configured for this score range.') }}</p>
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
                            @if ($key === 'infrastructure' && ! empty($item['guidance']))
                                <x-infrastructure.guidance :entries="$item['guidance']" />
                            @else
                                <p class="mt-2 text-sm">{{ $item['body'] }}</p>
                                <p class="mt-2 text-sm text-muted-foreground">{{ __('Where the church takes part:') }} {{ $item['participation'] }}</p>
                            @endif
                            @if ($key === 'training')
                                @php $trainingSlug = $item['category_slug'] ?? $categorySlug($item['category'] ?? null); @endphp
                                @if ($trainingSlug)
                                    <p class="mt-2 text-sm">
                                        <a href="{{ route('learning.catalogue', ['assessment' => $trainingSlug]) }}" class="font-medium text-primary underline">{{ __('Open suggested training') }}</a>
                                    </p>
                                    @php $suggestedCourses = \App\Models\Learning\Course::query()->published()->forAssessmentCategory($trainingSlug)->orderBy('title')->get(); @endphp
                                    @if ($suggestedCourses->isNotEmpty())
                                        <ul class="mt-2 space-y-1 text-sm">
                                            @foreach ($suggestedCourses as $course)
                                                <li><a href="{{ route('learning.courses.show', $course) }}" class="underline">{{ $course->title }}</a></li>
                                            @endforeach
                                        </ul>
                                    @endif
                                @endif
                            @endif
                            @php $toolLinks = $linkedTools($item); @endphp
                            @if ($toolLinks !== [])
                                <ul class="mt-2 space-y-1 text-sm">
                                    @foreach ($toolLinks as $link)
                                        <li><a href="{{ $link['href'] }}" class="underline">{{ $link['label'] }}</a></li>
                                    @endforeach
                                </ul>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </x-ui.card>
    @endforeach

    <x-ui.card :title="__('Technology readiness')">
        @if (($report['technology_readiness']['score'] ?? null) === null)
            <p class="text-sm text-muted-foreground">{{ __('No category is marked as the technology readiness measure, or that category was not scored.') }}</p>
        @else
            <p class="font-display text-3xl">{{ number_format((float) $report['technology_readiness']['score'], 2) }}</p>
            <p class="mt-2 text-sm text-muted-foreground">
                {{ $report['technology_readiness']['category'] }}
                @if ($report['technology_readiness']['band'])
                    · {{ $report['technology_readiness']['band'] }}
                @endif
            </p>
            <div class="mt-4">
                <x-dashboard.progress-row :label="__('Technology readiness')" :value="$percent($report['technology_readiness']['score'])" />
            </div>
            <div class="mt-5 space-y-4">
                @forelse ($report['technology_readiness']['narratives'] as $item)
                    <article>
                        <h3 class="font-medium">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-sm">{{ $item['body'] }}</p>
                        <p class="mt-2 text-sm text-muted-foreground">{{ __('Where the church takes part:') }} {{ $item['participation'] }}</p>
                        @if (! empty($item['guidance']))
                            <x-infrastructure.guidance :entries="$item['guidance']" />
                        @endif
                    </article>
                @empty
                    <p class="text-sm text-muted-foreground">{{ __('No technology readiness narrative is configured for this score.') }}</p>
                @endforelse
            </div>
        @endif
    </x-ui.card>
</div>

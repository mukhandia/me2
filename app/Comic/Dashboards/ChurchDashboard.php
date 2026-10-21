<?php

namespace App\Comic\Dashboards;

use App\Comic\ComicJourneySync;
use App\Comic\ComicMaturityIndex;
use App\Comic\ComicTeamCapacity;
use App\Enums\ComicAssessmentStatus;
use App\Enums\ComicInfrastructureStatus;
use App\Enums\ComicRecommendationKind;
use App\Geography\Models\HubCalendarEntry;
use App\Geography\Models\HubEvent;
use App\Infrastructure\InfraGuidanceLibrary;
use App\Models\Church;
use App\Models\ComicAssessment;
use App\Models\ComicAssessmentScore;
use App\Models\ComicCategory;
use App\Models\ComicInfraArea;
use App\Models\ComicInfraRating;
use App\Models\ComicJourney;
use App\Models\ComicLevel;
use App\Models\ComicRecommendationRule;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ChurchDashboard
{
    public function __construct(private ProgrammeFacts $facts) {}

    /**
     * @return list<Widget>
     */
    public function widgets(Church $church): array
    {
        $assessment = $this->latestCompleted($church);

        return [
            $this->assessmentScore($assessment),
            $this->developmentLevel($church, $assessment),
            $this->interventionProgress($church),
            $this->trainingProgress($church),
            $this->certifications($church),
            $this->projects($church),
            $this->content($church),
            $this->teamCapacity($church),
            $this->infrastructure($church),
            $this->maturity($church),
            $this->upcomingActivities($church),
            $this->recommendedActions($church, $assessment),
            $this->communicationPerformance($church, $assessment),
            $this->supportEngagements($church),
            $this->toolkitProgress($church),
            $this->availableResources($church),
        ];
    }

    private function latestCompleted(Church $church): ?ComicAssessment
    {
        if (! Schema::hasTable('comic_assessments')) {
            return null;
        }

        return ComicAssessment::query()
            ->where('church_id', $church->id)
            ->where('status', ComicAssessmentStatus::Completed->value)
            ->latest('completed_at')
            ->latest('id')
            ->first();
    }

    private function assessmentScore(?ComicAssessment $assessment): Widget
    {
        if (! Schema::hasTable('comic_assessments')) {
            return new Widget('assessment_score', __('CoMiC assessment score'), 'unavailable', detail: __('Assessments are not available yet.'));
        }

        if ($assessment?->overall_score === null) {
            return new Widget('assessment_score', __('CoMiC assessment score'), 'empty', detail: __('No assessment yet.'));
        }

        $score = (float) $assessment->overall_score;

        return new Widget(
            'assessment_score',
            __('CoMiC assessment score'),
            'ready',
            number_format($score, 1).' / 5',
            $this->scaleLabel($score),
            $this->percent($score),
        );
    }

    private function developmentLevel(Church $church, ?ComicAssessment $assessment): Widget
    {
        if (Schema::hasTable('comic_journeys') && ComicJourney::query()->where('church_id', $church->id)->exists()) {
            app(ComicJourneySync::class)->sync($church);
        }

        $journey = $this->journeyFromModule($church);

        if ($journey !== null) {
            return new Widget('development_level', __('Development level'), 'ready', $journey['value'], $journey['detail'], $journey['progress']);
        }

        if ($assessment?->overall_score === null) {
            return new Widget('development_level', __('Development level'), 'empty', detail: __('No development level until an assessment is completed.'));
        }

        $score = (float) $assessment->overall_score;
        $level = $this->weakestLevel($assessment);

        return new Widget(
            'development_level',
            __('Development level'),
            'ready',
            $level ?? $this->scaleLabel($score),
            $this->journeyTitle($score),
            $this->percent($score),
        );
    }

    private function interventionProgress(Church $church): Widget
    {
        $facts = $this->facts->interventions([$church->id]);

        if ($facts === null) {
            return new Widget('intervention_progress', __('Intervention progress'), 'unavailable', detail: __('Interventions are not available yet.'));
        }

        if ($facts['count'] === 0) {
            return new Widget('intervention_progress', __('Intervention progress'), 'empty', detail: __('No interventions are recorded for this church.'));
        }

        return new Widget(
            'intervention_progress',
            __('Intervention progress'),
            'ready',
            __(':count active', ['count' => $facts['active']]),
            __(':percent% complete', ['percent' => $facts['progress']]),
            $facts['progress'],
        );
    }

    private function trainingProgress(Church $church): Widget
    {
        $facts = $this->facts->training([$church->id]);

        if ($facts === null) {
            return new Widget('training_progress', __('Training progress'), 'unavailable', detail: __('Training is not available yet.'));
        }

        if ($facts['count'] === 0) {
            return new Widget('training_progress', __('Training progress'), 'empty', detail: __('No training records for this church.'));
        }

        return new Widget(
            'training_progress',
            __('Training progress'),
            'ready',
            $facts['completed'].' / '.$facts['count'],
            __(':percent% complete', ['percent' => $facts['progress']]),
            $facts['progress'],
        );
    }

    private function certifications(Church $church): Widget
    {
        $count = $this->facts->certificates([$church->id]);

        if ($count === null) {
            return new Widget('certifications', __('Certifications'), 'unavailable', detail: __('Certifications are not available yet.'));
        }

        if ($count === 0) {
            return new Widget('certifications', __('Certifications'), 'empty', detail: __('No certificates for this church.'));
        }

        return new Widget('certifications', __('Certifications'), 'ready', (string) $count, __('Issued certificates'));
    }

    private function projects(Church $church): Widget
    {
        $facts = $this->facts->projects([$church->id]);

        if ($facts === null) {
            return new Widget('communication_projects', __('Communication projects'), 'unavailable', detail: __('Communication projects are not available yet.'));
        }

        if ($facts['count'] === 0) {
            return new Widget('communication_projects', __('Communication projects'), 'empty', detail: __('No communication projects for this church.'));
        }

        $names = DB::table('communication_projects')
            ->where('church_id', $church->id)
            ->orderBy('name')
            ->limit(5)
            ->pluck('name')
            ->map(fn ($name) => (string) $name)
            ->all();

        return new Widget(
            'communication_projects',
            __('Communication projects'),
            'ready',
            __(':count active', ['count' => $facts['active']]),
            implode('; ', $names),
        );
    }

    private function content(Church $church): Widget
    {
        $facts = $this->facts->content([$church->id]);

        if ($facts === null) {
            return new Widget('content', __('Content'), 'unavailable', detail: __('Content management is not available yet.'));
        }

        if ($facts['count'] === 0) {
            return new Widget('content', __('Content'), 'empty', detail: __('No content items for this church.'));
        }

        return new Widget('content', __('Content'), 'ready', (string) $facts['count'], __(':count scheduled', ['count' => $facts['scheduled']]));
    }

    private function teamCapacity(Church $church): Widget
    {
        if (! Schema::hasTable('comic_team_capacity_weights') && ! Schema::hasTable('comic_team_members')) {
            return new Widget('team_capacity', __('Team capacity'), 'unavailable', detail: __('Team capacity is not available yet.'));
        }

        $result = app(ComicTeamCapacity::class)->forChurch($church);

        if ($result['score'] === null) {
            return new Widget('team_capacity', __('Team capacity'), 'empty', detail: __('No team capacity data yet.'));
        }

        return new Widget(
            'team_capacity',
            __('Team capacity'),
            'ready',
            number_format((float) $result['score'], 1).' / 5',
            __('Church communication team capacity. People are not ranked.'),
            (int) round(((float) $result['score'] / 5) * 100),
        );
    }

    private function infrastructure(Church $church): Widget
    {
        if (! Schema::hasTable('comic_infra_areas')) {
            return new Widget('infrastructure', __('Infrastructure status'), 'unavailable', detail: __('Infrastructure areas are not available yet.'));
        }

        $areas = ComicInfraArea::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $ratings = ComicInfraRating::query()->where('church_id', $church->id)->get()->keyBy('comic_infra_area_id');

        if ($ratings->isEmpty()) {
            return new Widget('infrastructure', __('Infrastructure status'), 'empty', detail: __('No infrastructure areas have been rated yet.'));
        }

        $counts = [];

        foreach (ComicInfrastructureStatus::cases() as $status) {
            $counts[$status->value] = $ratings->filter(fn (ComicInfraRating $rating) => $rating->status === $status)->count();
        }

        $series = $areas->map(function (ComicInfraArea $area) use ($ratings) {
            $rating = $ratings->get($area->id);

            return [
                'label' => $area->name,
                'value' => $rating ? $rating->status->score() : 0,
            ];
        })->all();

        return new Widget(
            'infrastructure',
            __('Infrastructure status'),
            'ready',
            $ratings->count().' / '.$areas->count(),
            __(':existing existing, :partial partially developed, :missing not available, :improve require improvement', [
                'existing' => $counts[ComicInfrastructureStatus::Existing->value] ?? 0,
                'partial' => $counts[ComicInfrastructureStatus::PartiallyDeveloped->value] ?? 0,
                'missing' => $counts[ComicInfrastructureStatus::NotAvailable->value] ?? 0,
                'improve' => $counts[ComicInfrastructureStatus::RequiresImprovement->value] ?? 0,
            ]),
            $areas->isEmpty() ? 0 : (int) round(($ratings->count() / $areas->count()) * 100),
            $series,
        );
    }

    private function maturity(Church $church): Widget
    {
        if (! Schema::hasTable('comic_maturity_stages')) {
            return new Widget('maturity_index', __('CoMiC Maturity Index'), 'unavailable', detail: __('The maturity index is not available yet.'));
        }

        $result = app(ComicMaturityIndex::class)->forChurch($church);

        if ($result['score'] === null || $result['stage'] === null) {
            return new Widget('maturity_index', __('CoMiC Maturity Index'), 'empty', detail: __('Not enough maturity data yet.'));
        }

        return new Widget(
            'maturity_index',
            __('CoMiC Maturity Index'),
            'ready',
            $result['stage'],
            number_format((float) $result['score'], 1).' / 5',
            (int) round(((float) $result['score'] / 5) * 100),
        );
    }

    private function upcomingActivities(Church $church): Widget
    {
        if (! Schema::hasTable('hub_events') && ! Schema::hasTable('hub_calendar_entries') && ! Schema::hasTable('content_items')) {
            return new Widget('upcoming_activities', __('Upcoming activities'), 'unavailable', detail: __('Activities are not available yet.'));
        }

        $hubIds = Schema::hasTable('hub_church')
            ? DB::table('hub_church')->where('church_id', $church->id)->pluck('hub_id')->all()
            : [];

        $items = [];

        if ($hubIds !== [] && Schema::hasTable('hub_events')) {
            $items = array_merge($items, HubEvent::query()
                ->whereIn('hub_id', $hubIds)
                ->where('starts_at', '>=', now())
                ->orderBy('starts_at')
                ->limit(5)
                ->get()
                ->map(fn (HubEvent $event) => $event->title.' · '.$event->starts_at?->format('d M Y'))
                ->all());
        }

        if ($hubIds !== [] && Schema::hasTable('hub_calendar_entries')) {
            $items = array_merge($items, HubCalendarEntry::query()
                ->whereIn('hub_id', $hubIds)
                ->where('starts_at', '>=', now())
                ->orderBy('starts_at')
                ->limit(5)
                ->get()
                ->map(fn (HubCalendarEntry $entry) => $entry->title.' · '.$entry->starts_at?->format('d M Y'))
                ->all());
        }

        if (Schema::hasTable('content_items')) {
            $items = array_merge($items, DB::table('content_items')
                ->where('church_id', $church->id)
                ->whereNotNull('scheduled_for')
                ->where('scheduled_for', '>=', now())
                ->orderBy('scheduled_for')
                ->limit(5)
                ->get(['title', 'scheduled_for'])
                ->map(fn ($item) => $item->title.' · '.Carbon::parse($item->scheduled_for)->format('d M Y'))
                ->all());
        }

        if ($items === []) {
            return new Widget('upcoming_activities', __('Upcoming activities'), 'empty', detail: __('No upcoming activities.'));
        }

        return new Widget('upcoming_activities', __('Upcoming activities'), 'ready', (string) count($items), implode('; ', $items));
    }

    private function recommendedActions(Church $church, ?ComicAssessment $assessment): Widget
    {
        $guidance = app(InfraGuidanceLibrary::class)->gapsFor($church);
        $title = $assessment?->overall_score === null ? null : $this->journeyTitle((float) $assessment->overall_score);

        if ($guidance !== []) {
            return new Widget(
                'recommended_actions',
                __('Recommended actions'),
                'ready',
                (string) count($guidance),
                $title
                    ? __(':title. These infrastructure gaps include a need, a checklist, and a pathway. CoMiC does not supply the equipment.', ['title' => $title])
                    : __('These infrastructure gaps include a need, a checklist, and a pathway. CoMiC does not supply the equipment.'),
                null,
                [],
                null,
                $guidance,
            );
        }

        if ($assessment?->overall_score === null) {
            return new Widget('recommended_actions', __('Recommended actions'), 'empty', detail: __('Recommendations appear after a completed assessment.'));
        }

        if ($title === null) {
            return new Widget('recommended_actions', __('Recommended actions'), 'empty', detail: __('No recommendation matches this score.'));
        }

        return new Widget('recommended_actions', __('Recommended actions'), 'ready', $title, __('Matched from the assessment score.'));
    }

    private function communicationPerformance(Church $church, ?ComicAssessment $assessment): Widget
    {
        $metrics = $this->contentMetricSeries($church);

        if ($metrics !== null) {
            return new Widget(
                'communication_performance',
                __('Communication performance'),
                'ready',
                __(':count reach', ['count' => number_format($metrics['reach'])]),
                __('Reach :reach, engagement :engagement, clicks :clicks across published content.', [
                    'reach' => number_format($metrics['reach']),
                    'engagement' => number_format($metrics['engagement']),
                    'clicks' => number_format($metrics['clicks']),
                ]),
                null,
                $metrics['series'],
                __('Reach by channel'),
            );
        }

        $series = $this->communicationSeries($assessment);

        if ($series === []) {
            return new Widget('communication_performance', __('Communication performance'), 'empty', detail: __('No communication category scores yet.'));
        }

        $average = array_sum(array_column($series, 'value')) / count($series);

        return new Widget(
            'communication_performance',
            __('Communication performance'),
            'ready',
            number_format($average, 1).' / 5',
            __('Average of communication category scores'),
            $this->percent($average),
            $series,
        );
    }

    /**
     * @return array{reach: int, engagement: int, clicks: int, series: list<array{label: string, value: int}>}|null
     */
    private function contentMetricSeries(Church $church): ?array
    {
        if (! Schema::hasTable('content_metrics') || ! Schema::hasTable('content_items')) {
            return null;
        }

        $rows = DB::table('content_metrics')
            ->join('content_items', 'content_items.id', '=', 'content_metrics.content_item_id')
            ->where('content_items.church_id', $church->id)
            ->groupBy('content_metrics.channel')
            ->orderBy('content_metrics.channel')
            ->get([
                'content_metrics.channel',
                DB::raw('sum(content_metrics.reach) as reach'),
                DB::raw('sum(content_metrics.engagement) as engagement'),
                DB::raw('sum(content_metrics.clicks) as clicks'),
            ]);

        if ($rows->isEmpty()) {
            return null;
        }

        return [
            'reach' => (int) $rows->sum('reach'),
            'engagement' => (int) $rows->sum('engagement'),
            'clicks' => (int) $rows->sum('clicks'),
            'series' => $rows->map(fn ($row): array => [
                'label' => (string) $row->channel,
                'value' => (int) $row->reach,
            ])->all(),
        ];
    }

    /**
     * @return array{value: string, detail: ?string, progress: ?int}|null
     */
    private function journeyFromModule(Church $church): ?array
    {
        $journey = $this->facts->journeyForChurch((int) $church->id);

        if ($journey === null) {
            return null;
        }

        return [
            'value' => $journey['phase'],
            'detail' => __('From the implementation journey.'),
            'progress' => $journey['progress'],
        ];
    }

    private function weakestLevel(?ComicAssessment $assessment): ?string
    {
        if ($assessment === null || ! Schema::hasTable('comic_assessment_scores') || ! Schema::hasTable('comic_levels')) {
            return null;
        }

        $scores = ComicAssessmentScore::query()->where('comic_assessment_id', $assessment->id)->get();

        if ($scores->isEmpty()) {
            return null;
        }

        $levels = ComicLevel::query()->with('categories')->orderBy('sort_order')->get();
        $weakest = null;
        $weakestScore = null;

        foreach ($levels as $level) {
            $slugs = $level->categories->pluck('slug')->all();
            $matched = $scores->whereIn('slug', $slugs)->pluck('score')->filter(fn ($score) => $score !== null);

            if ($matched->isEmpty()) {
                continue;
            }

            $average = (float) $matched->avg();

            if ($weakestScore === null || $average < $weakestScore) {
                $weakestScore = $average;
                $weakest = $level->name;
            }
        }

        return $weakest;
    }

    private function technologyScore(?ComicAssessment $assessment): ?float
    {
        if ($assessment === null || ! Schema::hasTable('comic_categories')) {
            return null;
        }

        $slugs = ComicCategory::query()->where('is_technology_readiness', true)->pluck('slug');

        if ($slugs->isEmpty() || ! Schema::hasTable('comic_assessment_scores')) {
            return null;
        }

        $scores = ComicAssessmentScore::query()
            ->where('comic_assessment_id', $assessment->id)
            ->whereIn('slug', $slugs)
            ->pluck('score')
            ->filter(fn ($score) => $score !== null);

        if ($scores->isEmpty()) {
            return null;
        }

        return (float) $scores->avg();
    }

    /**
     * @return list<array{label: string, value: float}>
     */
    private function communicationSeries(?ComicAssessment $assessment): array
    {
        if ($assessment === null || ! Schema::hasTable('comic_assessment_scores')) {
            return [];
        }

        return ComicAssessmentScore::query()
            ->where('comic_assessment_id', $assessment->id)
            ->where(function ($query) {
                $query->where('slug', 'like', '%communication%')
                    ->orWhere('name', 'like', '%Communication%');
            })
            ->orderBy('name')
            ->get()
            ->map(fn (ComicAssessmentScore $score) => [
                'label' => $score->name,
                'value' => (float) $score->score,
            ])
            ->all();
    }

    private function journeyTitle(float $score): ?string
    {
        if (! Schema::hasTable('comic_recommendation_rules')) {
            return null;
        }

        return ComicRecommendationRule::query()
            ->where('is_active', true)
            ->where('kind', ComicRecommendationKind::NextStep->value)
            ->whereNull('comic_level_id')
            ->where('min_score', '<=', $score)
            ->where('max_score', '>=', $score)
            ->orderBy('sort_order')
            ->value('title');
    }

    private function scaleLabel(float $score): string
    {
        $band = max(1, min(5, (int) round($score)));

        return match ($band) {
            1 => __('Beginning'),
            2 => __('Developing'),
            3 => __('Functional'),
            4 => __('Established'),
            5 => __('Advanced'),
        };
    }

    private function percent(float $score): int
    {
        return max(0, min(100, (int) round(($score / 5) * 100)));
    }

    private function supportEngagements(Church $church): Widget
    {
        if (! Schema::hasTable('support_requests')) {
            return new Widget('support_engagements', __('Support engagements'), 'unavailable', detail: __('Mentorship is not available yet.'));
        }

        $rows = DB::table('support_requests')->where('church_id', $church->id)->get(['area', 'status']);

        if ($rows->isEmpty()) {
            return new Widget('support_engagements', __('Support engagements'), 'empty', detail: __('No support engagements for this church.'));
        }

        $assigned = $rows->where('status', 'assigned')->count();
        $open = $rows->count() - $assigned;
        $series = $rows->groupBy('area')->map(fn ($group, string $area) => [
            'label' => __((string) config('mentorship.areas.'.$area, $area)),
            'value' => $group->count(),
        ])->values()->all();

        return new Widget(
            'support_engagements',
            __('Support engagements'),
            'ready',
            (string) $rows->count(),
            __(':open open, :assigned assigned', ['open' => $open, 'assigned' => $assigned]),
            (int) round(($assigned / $rows->count()) * 100),
            $series,
        );
    }

    private function toolkitProgress(Church $church): Widget
    {
        if (! Schema::hasTable('toolkit_submissions')) {
            return new Widget('toolkit_progress', __('Toolkit progress'), 'unavailable', detail: __('The toolkit is not available yet.'));
        }

        $statuses = DB::table('toolkit_submissions')->where('church_id', $church->id)->pluck('status');

        if ($statuses->isEmpty()) {
            return new Widget('toolkit_progress', __('Toolkit progress'), 'empty', detail: __('No toolkit submissions for this church.'));
        }

        $submitted = $statuses->reject(fn ($status) => $status === 'draft')->count();

        return new Widget(
            'toolkit_progress',
            __('Toolkit progress'),
            'ready',
            $submitted.' / '.$statuses->count(),
            __('Submitted toolkit items'),
            (int) round(($submitted / $statuses->count()) * 100),
        );
    }

    private function availableResources(Church $church): Widget
    {
        if (! Schema::hasTable('library_resources')) {
            return new Widget('available_resources', __('Available resources'), 'unavailable', detail: __('The resource library is not available yet.'));
        }

        $titles = $this->resourceTitles([$church->id]);

        if ($titles === []) {
            return new Widget('available_resources', __('Available resources'), 'empty', detail: __('No published resources are available to this church yet.'));
        }

        return new Widget(
            'available_resources',
            __('Available resources'),
            'ready',
            (string) count($titles),
            implode('; ', array_slice($titles, 0, 5)),
        );
    }

    /**
     * @param  list<int>|null  $churchIds
     * @return list<string>
     */
    private function resourceTitles(?array $churchIds): array
    {
        $query = DB::table('library_resources')->where('is_published', true);

        if ($churchIds !== null) {
            $granted = Schema::hasTable('library_access_grants')
                ? DB::table('library_access_grants')->whereIn('church_id', $churchIds === [] ? [0] : $churchIds)->pluck('library_resource_id')
                : collect();

            $query->where(function ($resources) use ($granted) {
                $resources->where('access_mode', 'open');

                if ($granted->isNotEmpty()) {
                    $resources->orWhereIn('id', $granted->all());
                }
            });
        }

        return $query->orderBy('title')->pluck('title')->map(fn ($title) => (string) $title)->all();
    }
}

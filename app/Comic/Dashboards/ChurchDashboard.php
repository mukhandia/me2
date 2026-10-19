<?php

namespace App\Comic\Dashboards;

use App\Comic\Access\ComicRoleAssignment;
use App\Enums\ComicAssessmentStatus;
use App\Enums\ComicRecommendationKind;
use App\Geography\Models\HubCalendarEntry;
use App\Geography\Models\HubEvent;
use App\Models\Church;
use App\Models\ComicAssessment;
use App\Models\ComicAssessmentScore;
use App\Models\ComicCategory;
use App\Models\ComicLevel;
use App\Models\ComicRecommendationRule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ChurchDashboard
{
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
            $this->teamCapacity($church),
            $this->infrastructure($assessment),
            $this->upcomingActivities($church),
            $this->recommendedActions($assessment),
            $this->communicationPerformance($assessment),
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
            return new Widget('assessment_score', 'CoMiC assessment score', 'unavailable', detail: 'Assessments are not available yet.');
        }

        if ($assessment?->overall_score === null) {
            return new Widget('assessment_score', 'CoMiC assessment score', 'empty', detail: 'No assessment yet.');
        }

        $score = (float) $assessment->overall_score;

        return new Widget(
            'assessment_score',
            'CoMiC assessment score',
            'ready',
            number_format($score, 1).' / 5',
            $this->scaleLabel($score),
            $this->percent($score),
        );
    }

    private function developmentLevel(Church $church, ?ComicAssessment $assessment): Widget
    {
        $journey = $this->journeyFromModule($church);

        if ($journey !== null) {
            return new Widget('development_level', 'Development level', 'ready', $journey['value'], $journey['detail'], $journey['progress']);
        }

        if ($assessment?->overall_score === null) {
            return new Widget('development_level', 'Development level', 'empty', detail: 'No development level until an assessment is completed.');
        }

        $score = (float) $assessment->overall_score;
        $level = $this->weakestLevel($assessment);

        return new Widget(
            'development_level',
            'Development level',
            'ready',
            $level ?? $this->scaleLabel($score),
            $this->journeyTitle($score),
            $this->percent($score),
        );
    }

    private function interventionProgress(Church $church): Widget
    {
        return $this->progressWidget(
            ModuleSignals::interventions(),
            $church,
            'intervention_progress',
            'Intervention progress',
            'Interventions are not available yet.',
            'No interventions are recorded for this church.',
        );
    }

    private function trainingProgress(Church $church): Widget
    {
        return $this->progressWidget(
            ModuleSignals::training(),
            $church,
            'training_progress',
            'Training progress',
            'Training is not available yet.',
            'No training records for this church.',
        );
    }

    private function teamCapacity(Church $church): Widget
    {
        if (! Schema::hasTable('comic_role_assignments')) {
            return new Widget('team_capacity', 'Team capacity', 'unavailable', detail: 'Role assignments are not available yet.');
        }

        $count = ComicRoleAssignment::query()->where('church_id', $church->id)->count();

        if ($count === 0) {
            return new Widget('team_capacity', 'Team capacity', 'empty', detail: 'No communication team roles are assigned to this church.');
        }

        return new Widget('team_capacity', 'Team capacity', 'ready', (string) $count, $count === 1 ? 'Assigned role' : 'Assigned roles');
    }

    private function infrastructure(?ComicAssessment $assessment): Widget
    {
        $score = $this->technologyScore($assessment);

        if ($score === null) {
            return new Widget('infrastructure', 'Infrastructure status', 'empty', detail: 'No technology readiness score yet.');
        }

        return new Widget(
            'infrastructure',
            'Infrastructure status',
            'ready',
            number_format($score, 1).' / 5',
            'Technology readiness',
            $this->percent($score),
        );
    }

    private function upcomingActivities(Church $church): Widget
    {
        if (! Schema::hasTable('hub_events') && ! Schema::hasTable('hub_calendar_entries')) {
            return new Widget('upcoming_activities', 'Upcoming activities', 'unavailable', detail: 'Activities are not available yet.');
        }

        $hubIds = Schema::hasTable('hub_church')
            ? DB::table('hub_church')->where('church_id', $church->id)->pluck('hub_id')->all()
            : [];

        if ($hubIds === []) {
            return new Widget('upcoming_activities', 'Upcoming activities', 'empty', detail: 'This church is not linked to a regional hub yet.');
        }

        $items = [];

        if (Schema::hasTable('hub_events')) {
            $items = array_merge($items, HubEvent::query()
                ->whereIn('hub_id', $hubIds)
                ->where('starts_at', '>=', now())
                ->orderBy('starts_at')
                ->limit(5)
                ->get()
                ->map(fn (HubEvent $event) => $event->title.' · '.$event->starts_at?->format('d M Y'))
                ->all());
        }

        if (Schema::hasTable('hub_calendar_entries')) {
            $items = array_merge($items, HubCalendarEntry::query()
                ->whereIn('hub_id', $hubIds)
                ->where('starts_at', '>=', now())
                ->orderBy('starts_at')
                ->limit(5)
                ->get()
                ->map(fn (HubCalendarEntry $entry) => $entry->title.' · '.$entry->starts_at?->format('d M Y'))
                ->all());
        }

        if ($items === []) {
            return new Widget('upcoming_activities', 'Upcoming activities', 'empty', detail: 'No upcoming hub activities.');
        }

        return new Widget('upcoming_activities', 'Upcoming activities', 'ready', (string) count($items), implode('; ', $items));
    }

    private function recommendedActions(?ComicAssessment $assessment): Widget
    {
        if ($assessment?->overall_score === null) {
            return new Widget('recommended_actions', 'Recommended actions', 'empty', detail: 'Recommendations appear after a completed assessment.');
        }

        $title = $this->journeyTitle((float) $assessment->overall_score);

        if ($title === null) {
            return new Widget('recommended_actions', 'Recommended actions', 'empty', detail: 'No recommendation matches this score.');
        }

        return new Widget('recommended_actions', 'Recommended actions', 'ready', $title, 'Matched from the assessment score.');
    }

    private function communicationPerformance(?ComicAssessment $assessment): Widget
    {
        $series = $this->communicationSeries($assessment);

        if ($series === []) {
            return new Widget('communication_performance', 'Communication performance', 'empty', detail: 'No communication category scores yet.');
        }

        $average = array_sum(array_column($series, 'value')) / count($series);

        return new Widget(
            'communication_performance',
            'Communication performance',
            'ready',
            number_format($average, 1).' / 5',
            'Average of communication category scores',
            $this->percent($average),
            $series,
        );
    }

    /**
     * @param  array{classes: list<string>, tables: list<string>}  $signal
     */
    private function progressWidget(array $signal, Church $church, string $key, string $title, string $unavailable, string $empty): Widget
    {
        if (! ModuleSignals::available($signal)) {
            return new Widget($key, $title, 'unavailable', detail: $unavailable);
        }

        $table = ModuleSignals::table($signal);

        if ($table === null || ! Schema::hasColumn($table, 'church_id')) {
            return new Widget($key, $title, 'unavailable', detail: $unavailable);
        }

        $query = DB::table($table)->where('church_id', $church->id);
        $count = (clone $query)->count();

        if ($count === 0) {
            return new Widget($key, $title, 'empty', detail: $empty);
        }

        $column = collect(['progress_percent', 'progress', 'percent'])->first(fn (string $name) => Schema::hasColumn($table, $name));
        $progress = $column ? (int) round((float) (clone $query)->avg($column)) : null;

        return new Widget($key, $title, 'ready', $count.' '.($count === 1 ? 'record' : 'records'), $progress === null ? null : $progress.'% complete', $progress);
    }

    /**
     * @return array{value: string, detail: ?string, progress: ?int}|null
     */
    private function journeyFromModule(Church $church): ?array
    {
        $signal = ModuleSignals::journeys();

        if (! ModuleSignals::available($signal)) {
            return null;
        }

        $table = ModuleSignals::table($signal);

        if ($table === null || ! Schema::hasColumn($table, 'church_id')) {
            return null;
        }

        $labelColumn = collect(['phase', 'name', 'title'])->first(fn (string $name) => Schema::hasColumn($table, $name));

        if ($labelColumn === null) {
            return null;
        }

        $row = DB::table($table)->where('church_id', $church->id)->orderByDesc('id')->first();

        if ($row === null) {
            return null;
        }

        $progressColumn = collect(['progress_percent', 'progress'])->first(fn (string $name) => Schema::hasColumn($table, $name));

        return [
            'value' => (string) $row->{$labelColumn},
            'detail' => 'From the implementation journey.',
            'progress' => $progressColumn ? (int) round((float) $row->{$progressColumn}) : null,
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
            1 => 'Beginning',
            2 => 'Developing',
            3 => 'Functional',
            4 => 'Established',
            5 => 'Advanced',
        };
    }

    private function percent(float $score): int
    {
        return max(0, min(100, (int) round(($score / 5) * 100)));
    }

    private function supportEngagements(Church $church): Widget
    {
        if (! Schema::hasTable('support_requests')) {
            return new Widget('support_engagements', 'Support engagements', 'unavailable', detail: 'Mentorship is not available yet.');
        }

        $rows = DB::table('support_requests')->where('church_id', $church->id)->get(['area', 'status']);

        if ($rows->isEmpty()) {
            return new Widget('support_engagements', 'Support engagements', 'empty', detail: 'No support engagements for this church.');
        }

        $assigned = $rows->where('status', 'assigned')->count();
        $open = $rows->count() - $assigned;
        $series = $rows->groupBy('area')->map(fn ($group, string $area) => [
            'label' => (string) config('mentorship.areas.'.$area, $area),
            'value' => $group->count(),
        ])->values()->all();

        return new Widget(
            'support_engagements',
            'Support engagements',
            'ready',
            (string) $rows->count(),
            $open.' open, '.$assigned.' assigned',
            (int) round(($assigned / $rows->count()) * 100),
            $series,
        );
    }

    private function toolkitProgress(Church $church): Widget
    {
        if (! Schema::hasTable('toolkit_submissions')) {
            return new Widget('toolkit_progress', 'Toolkit progress', 'unavailable', detail: 'The toolkit is not available yet.');
        }

        $statuses = DB::table('toolkit_submissions')->where('church_id', $church->id)->pluck('status');

        if ($statuses->isEmpty()) {
            return new Widget('toolkit_progress', 'Toolkit progress', 'empty', detail: 'No toolkit submissions for this church.');
        }

        $submitted = $statuses->reject(fn ($status) => $status === 'draft')->count();

        return new Widget(
            'toolkit_progress',
            'Toolkit progress',
            'ready',
            $submitted.' / '.$statuses->count(),
            'Submitted toolkit items',
            (int) round(($submitted / $statuses->count()) * 100),
        );
    }

    private function availableResources(Church $church): Widget
    {
        if (! Schema::hasTable('library_resources')) {
            return new Widget('available_resources', 'Available resources', 'unavailable', detail: 'The resource library is not available yet.');
        }

        $titles = $this->resourceTitles([$church->id]);

        if ($titles === []) {
            return new Widget('available_resources', 'Available resources', 'empty', detail: 'No published resources are available to this church yet.');
        }

        return new Widget(
            'available_resources',
            'Available resources',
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

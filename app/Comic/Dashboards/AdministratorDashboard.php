<?php

namespace App\Comic\Dashboards;

use App\Comic\Access\ComicScope;
use App\Comic\ComicMaturityIndex;
use App\Enums\ComicAssessmentStatus;
use App\Enums\ComicInfrastructureStatus;
use App\Enums\ComicTechAssessmentStatus;
use App\Geography\Models\ChurchPlacement;
use App\Geography\Models\Region;
use App\Models\Church;
use App\Models\ComicAssessment;
use App\Models\ComicAssessmentScore;
use App\Models\ComicCategory;
use App\Models\ComicInfraRating;
use App\Models\ComicTechAssessment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdministratorDashboard
{
    public function __construct(private ComicScope $scope, private ProgrammeFacts $facts) {}

    /**
     * @return list<Widget>
     */
    public function widgets(User $user): array
    {
        $churchIds = $this->scope->seesAll($user)
            ? null
            : $this->scope->churches($user)->pluck('id')->map(fn ($id) => (int) $id)->all();

        return [
            $this->registeredChurches($churchIds),
            $this->churchesByRegion($churchIds),
            $this->assessmentCompletion($churchIds),
            $this->averageScores($churchIds),
            $this->trainingParticipation($churchIds),
            $this->certifications($churchIds),
            $this->activeInterventions($churchIds),
            $this->regionalPerformance($churchIds),
            $this->capacityTrends($churchIds),
            $this->technologyAdoption($churchIds),
            $this->maturityDistribution($churchIds),
            $this->teamRegister($churchIds),
            $this->infrastructureGrid($churchIds),
            $this->programmeImpact($churchIds),
            $this->supportEngagements($churchIds),
            $this->toolkitAdoption($churchIds),
            $this->resourceLibrary($churchIds),
            $this->projects($churchIds),
            $this->content($churchIds),
            $this->maturity($churchIds),
        ];
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function maturity(?array $churchIds): Widget
    {
        if (! Schema::hasTable('comic_maturity_stages')) {
            return new Widget('maturity_index', __('CoMiC Maturity Index'), 'unavailable', detail: __('The maturity index is not available yet.'));
        }

        $scored = $this->scoredMaturity($churchIds);

        if ($scored === []) {
            return new Widget('maturity_index', __('CoMiC Maturity Index'), 'empty', detail: __('Not enough maturity data in scope yet.'));
        }

        $scores = array_column($scored, 'score');
        $stages = [];

        foreach ($scored as $row) {
            $stages[$row['stage']] = ($stages[$row['stage']] ?? 0) + 1;
        }

        $series = collect($stages)->map(fn ($count, $stage) => ['label' => $stage, 'value' => $count])->values()->all();
        $average = array_sum($scores) / count($scores);

        return new Widget(
            'maturity_index',
            __('CoMiC Maturity Index'),
            'ready',
            number_format($average, 1).' / 5',
            __(':count churches scored', ['count' => count($scores)]),
            (int) round(($average / 5) * 100),
            $series,
        );
    }

    /**
     * @param  list<int>|null  $churchIds
     * @return list<array{stage: string, score: float}>
     */
    private function scoredMaturity(?array $churchIds): array
    {
        $ids = $churchIds === null
            ? Church::query()->pluck('id')->map(fn ($id) => (int) $id)->all()
            : $churchIds;

        $index = app(ComicMaturityIndex::class);
        $rows = [];

        foreach (Church::query()->whereIn('id', $ids === [] ? [0] : $ids)->get() as $church) {
            $result = $index->forChurch($church);

            if ($result['score'] === null || $result['stage'] === null) {
                continue;
            }

            $rows[] = [
                'stage' => (string) $result['stage'],
                'score' => (float) $result['score'],
            ];
        }

        return $rows;
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function trainingParticipation(?array $churchIds): Widget
    {
        $facts = $this->facts->training($churchIds);

        if ($facts === null) {
            return new Widget('training_participation', __('Training participation'), 'unavailable', detail: __('Training is not available yet.'));
        }

        if ($facts['count'] === 0) {
            return new Widget('training_participation', __('Training participation'), 'empty', detail: __('No training records in scope.'));
        }

        return new Widget(
            'training_participation',
            __('Training participation'),
            'ready',
            $facts['completed'].' / '.$facts['count'],
            __(':percent% average progress', ['percent' => $facts['progress']]),
            $facts['progress'],
        );
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function certifications(?array $churchIds): Widget
    {
        $count = $this->facts->certificates($churchIds);

        if ($count === null) {
            return new Widget('certifications', __('Certifications'), 'unavailable', detail: __('Certifications are not available yet.'));
        }

        if ($count === 0) {
            return new Widget('certifications', __('Certifications'), 'empty', detail: __('No certifications in scope.'));
        }

        return new Widget('certifications', __('Certifications'), 'ready', (string) $count, __('Issued certificates in scope'));
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function activeInterventions(?array $churchIds): Widget
    {
        $facts = $this->facts->interventions($churchIds);

        if ($facts === null) {
            return new Widget('active_interventions', __('Active interventions'), 'unavailable', detail: __('Interventions are not available yet.'));
        }

        if ($facts['active'] === 0) {
            return new Widget('active_interventions', __('Active interventions'), 'empty', detail: __('No active interventions in scope.'));
        }

        return new Widget(
            'active_interventions',
            __('Active interventions'),
            'ready',
            (string) $facts['active'],
            __(':percent% average progress', ['percent' => $facts['progress']]),
            $facts['progress'],
        );
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function projects(?array $churchIds): Widget
    {
        $facts = $this->facts->projects($churchIds);

        if ($facts === null) {
            return new Widget('communication_projects', __('Communication projects'), 'unavailable', detail: __('Communication projects are not available yet.'));
        }

        if ($facts['count'] === 0) {
            return new Widget('communication_projects', __('Communication projects'), 'empty', detail: __('No communication projects in scope.'));
        }

        return new Widget('communication_projects', __('Communication projects'), 'ready', (string) $facts['active'], __('Active or planning'));
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function content(?array $churchIds): Widget
    {
        $facts = $this->facts->content($churchIds);

        if ($facts === null) {
            return new Widget('content', __('Content'), 'unavailable', detail: __('Content management is not available yet.'));
        }

        if ($facts['count'] === 0) {
            return new Widget('content', __('Content'), 'empty', detail: __('No content items in scope.'));
        }

        return new Widget('content', __('Content'), 'ready', (string) $facts['count'], __(':count scheduled', ['count' => $facts['scheduled']]));
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function registeredChurches(?array $churchIds): Widget
    {
        $count = $churchIds === null ? Church::query()->count() : count($churchIds);

        return new Widget(
            'registered_churches',
            __('Registered churches'),
            'ready',
            (string) $count,
            $count === 1 ? __('Church in scope') : __('Churches in scope'),
        );
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function churchesByRegion(?array $churchIds): Widget
    {
        if (! Schema::hasTable('church_placements') || ! Schema::hasTable('regions')) {
            return new Widget('churches_by_region', __('Churches by region'), 'unavailable', detail: __('Geography is not available yet.'));
        }

        $query = ChurchPlacement::query()->whereNotNull('region_id');

        if ($churchIds !== null) {
            $query->whereIn('church_id', $churchIds === [] ? [0] : $churchIds);
        }

        $counts = $query->selectRaw('region_id, count(*) as total')->groupBy('region_id')->pluck('total', 'region_id');

        if ($counts->isEmpty()) {
            return new Widget('churches_by_region', __('Churches by region'), 'empty', detail: __('No churches are placed in a region yet.'));
        }

        $names = Region::query()->whereIn('id', $counts->keys())->pluck('name', 'id');
        $series = $counts->map(fn ($total, $regionId) => [
            'label' => (string) ($names[$regionId] ?? __('Region :id', ['id' => $regionId])),
            'value' => (int) $total,
        ])->values()->all();

        return new Widget('churches_by_region', __('Churches by region'), 'ready', (string) array_sum(array_column($series, 'value')), __('Placed churches'), null, $series);
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function assessmentCompletion(?array $churchIds): Widget
    {
        if (! Schema::hasTable('comic_assessments')) {
            return new Widget('assessment_completion', __('Assessment completion'), 'unavailable', detail: __('Assessments are not available yet.'));
        }

        $query = $this->assessments($churchIds);
        $total = (clone $query)->count();
        $completed = (clone $query)->where('status', ComicAssessmentStatus::Completed->value)->count();

        if ($total === 0) {
            return new Widget('assessment_completion', __('Assessment completion'), 'empty', detail: __('No completed assessments.'));
        }

        $percent = (int) round(($completed / $total) * 100);

        return new Widget('assessment_completion', __('Assessment completion'), 'ready', $completed.' / '.$total, __(':percent% completed', ['percent' => $percent]), $percent);
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function averageScores(?array $churchIds): Widget
    {
        if (! Schema::hasTable('comic_assessments')) {
            return new Widget('average_scores', __('Average scores'), 'unavailable', detail: __('Assessments are not available yet.'));
        }

        $average = $this->assessments($churchIds)
            ->where('status', ComicAssessmentStatus::Completed->value)
            ->whereNotNull('overall_score')
            ->avg('overall_score');

        if ($average === null) {
            return new Widget('average_scores', __('Average scores'), 'empty', detail: __('No completed assessments.'));
        }

        $score = (float) $average;

        return new Widget('average_scores', __('Average scores'), 'ready', number_format($score, 1).' / 5', __('Completed assessments in scope'), (int) round(($score / 5) * 100));
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function regionalPerformance(?array $churchIds): Widget
    {
        if (! Schema::hasTable('comic_assessments') || ! Schema::hasTable('church_placements')) {
            return new Widget('regional_performance', __('Regional performance'), 'unavailable', detail: __('Regional scores need assessments and geography.'));
        }

        $scores = $this->assessments($churchIds)
            ->where('status', ComicAssessmentStatus::Completed->value)
            ->whereNotNull('overall_score')
            ->get(['church_id', 'overall_score']);

        if ($scores->isEmpty()) {
            return new Widget('regional_performance', __('Regional performance'), 'empty', detail: __('No completed assessments.'));
        }

        $regions = ChurchPlacement::query()->whereIn('church_id', $scores->pluck('church_id'))->pluck('region_id', 'church_id');
        $names = Region::query()->whereIn('id', $regions->filter()->unique())->pluck('name', 'id');
        $grouped = [];

        foreach ($scores as $score) {
            $regionId = $regions[$score->church_id] ?? null;
            $label = $regionId ? (string) ($names[$regionId] ?? __('Region :id', ['id' => $regionId])) : __('Unplaced');
            $grouped[$label][] = (float) $score->overall_score;
        }

        $series = collect($grouped)->map(fn (array $values, string $label) => [
            'label' => $label,
            'value' => round(array_sum($values) / count($values), 1),
        ])->values()->all();

        return new Widget('regional_performance', __('Regional performance'), 'ready', __(':count regions', ['count' => count($series)]), __('Average completed score'), null, $series);
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function capacityTrends(?array $churchIds): Widget
    {
        if (! Schema::hasTable('comic_assessments')) {
            return new Widget('capacity_trends', __('Communication capacity trends'), 'unavailable', detail: __('Assessments are not available yet.'));
        }

        $rows = $this->assessments($churchIds)
            ->where('status', ComicAssessmentStatus::Completed->value)
            ->whereNotNull('overall_score')
            ->whereNotNull('completed_at')
            ->orderBy('completed_at')
            ->get(['completed_at', 'overall_score']);

        if ($rows->isEmpty()) {
            return new Widget('capacity_trends', __('Communication capacity trends'), 'empty', detail: __('No completed assessments.'));
        }

        $series = $rows
            ->groupBy(fn (ComicAssessment $assessment) => $assessment->completed_at?->format('M Y'))
            ->map(fn ($group, string $label) => [
                'label' => $label,
                'value' => round((float) $group->avg('overall_score'), 1),
            ])
            ->values()
            ->all();

        return new Widget('capacity_trends', __('Communication capacity trends'), 'ready', number_format((float) $rows->avg('overall_score'), 1).' / 5', __('Average score by month'), null, $series);
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function technologyAdoption(?array $churchIds): Widget
    {
        if (Schema::hasTable('comic_tech_assessments')) {
            $query = ComicTechAssessment::query()
                ->where('status', ComicTechAssessmentStatus::Completed)
                ->whereNotNull('overall_score');

            if ($churchIds !== null) {
                $query->whereIn('church_id', $churchIds === [] ? [0] : $churchIds);
            }

            $rows = $query->get(['church_id', 'overall_score']);

            if ($rows->isNotEmpty()) {
                $score = (float) $rows->avg('overall_score');
                $churches = $rows->pluck('church_id')->unique()->count();

                return new Widget(
                    'technology_adoption',
                    __('Technology adoption'),
                    'ready',
                    number_format($score, 1).' / 5',
                    __(':count churches with a technology assessment', ['count' => $churches]),
                    (int) round(($score / 5) * 100),
                );
            }
        }

        if (! Schema::hasTable('comic_assessment_scores') || ! Schema::hasTable('comic_categories')) {
            return new Widget('technology_adoption', __('Technology adoption'), 'unavailable', detail: __('Assessment scores are not available yet.'));
        }

        $slugs = ComicCategory::query()->where('is_technology_readiness', true)->pluck('slug');
        $assessmentIds = $this->assessments($churchIds)->where('status', ComicAssessmentStatus::Completed->value)->pluck('id');

        if ($slugs->isEmpty() || $assessmentIds->isEmpty()) {
            return new Widget('technology_adoption', __('Technology adoption'), 'empty', detail: __('No technology readiness scores yet.'));
        }

        $average = ComicAssessmentScore::query()
            ->whereIn('comic_assessment_id', $assessmentIds)
            ->whereIn('slug', $slugs)
            ->avg('score');

        if ($average === null) {
            return new Widget('technology_adoption', __('Technology adoption'), 'empty', detail: __('No technology readiness scores yet.'));
        }

        $score = (float) $average;

        return new Widget('technology_adoption', __('Technology adoption'), 'ready', number_format($score, 1).' / 5', __('Technology readiness'), (int) round(($score / 5) * 100));
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function programmeImpact(?array $churchIds): Widget
    {
        if (! Schema::hasTable('learning_courses')) {
            return new Widget('programme_impact', __('Programme impact'), 'unavailable', detail: __('CoMiC programmes are not available yet.'));
        }

        $programmes = DB::table('learning_courses')->whereNull('archived_at')->count();
        $churches = $churchIds === null ? Church::query()->count() : count($churchIds);
        $assessed = Schema::hasTable('comic_assessments')
            ? $this->assessments($churchIds)->where('status', ComicAssessmentStatus::Completed->value)->distinct()->count('church_id')
            : 0;
        $percent = $churches === 0 ? 0 : (int) round(($assessed / $churches) * 100);

        if ($programmes === 0 && $assessed === 0) {
            return new Widget('programme_impact', __('Programme impact'), 'empty', detail: __('No CoMiC programmes in scope.'));
        }

        return new Widget(
            'programme_impact',
            __('Programme impact'),
            'ready',
            __(':count programmes', ['count' => $programmes]),
            __(':assessed of :churches churches have a completed assessment', ['assessed' => $assessed, 'churches' => $churches]),
            $percent,
        );
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function maturityDistribution(?array $churchIds): Widget
    {
        if (Schema::hasTable('comic_maturity_stages')) {
            $scored = $this->scoredMaturity($churchIds);

            if ($scored === []) {
                return new Widget('maturity_distribution', __('Maturity distribution'), 'empty', detail: __('No maturity scores in scope.'));
            }

            $series = collect($scored)
                ->groupBy('stage')
                ->map(fn ($group, string $stage) => [
                    'label' => $stage,
                    'value' => $group->count(),
                ])
                ->values()
                ->all();

            return new Widget(
                'maturity_distribution',
                __('Maturity distribution'),
                'ready',
                (string) count($scored),
                __('Churches by maturity stage'),
                null,
                $series,
            );
        }

        $table = $this->firstTable(['comic_maturity_indices', 'comic_maturity_scores', 'church_maturity_indices']);

        if ($table === null || ! Schema::hasColumn($table, 'church_id')) {
            return new Widget('maturity_distribution', __('Maturity distribution'), 'unavailable', detail: __('The maturity index is not available yet.'));
        }

        $stageColumn = $this->firstColumn($table, ['stage', 'maturity_stage', 'band', 'level']);

        if ($stageColumn === null) {
            return new Widget('maturity_distribution', __('Maturity distribution'), 'unavailable', detail: __('The maturity index is not available yet.'));
        }

        $query = DB::table($table);

        if ($churchIds !== null) {
            $query->whereIn('church_id', $churchIds === [] ? [0] : $churchIds);
        }

        $rows = $query->get(['church_id', $stageColumn]);

        if ($rows->isEmpty()) {
            return new Widget('maturity_distribution', __('Maturity distribution'), 'empty', detail: __('No maturity scores in scope.'));
        }

        $series = $rows->groupBy($stageColumn)->map(fn ($group, string $stage) => [
            'label' => $stage !== '' ? $stage : __('Unscored'),
            'value' => $group->pluck('church_id')->unique()->count(),
        ])->values()->all();

        return new Widget('maturity_distribution', __('Maturity distribution'), 'ready', (string) $rows->pluck('church_id')->unique()->count(), __('Churches by maturity stage'), null, $series);
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function teamRegister(?array $churchIds): Widget
    {
        $table = $this->firstTable(['comic_team_members', 'communication_team_members', 'church_team_members']);

        if ($table === null || ! Schema::hasColumn($table, 'church_id')) {
            return new Widget('team_register', __('Communication teams'), 'unavailable', detail: __('The team register is not available yet.'));
        }

        $query = DB::table($table);

        if (Schema::hasColumn($table, 'is_active')) {
            $query->where('is_active', true);
        }

        if ($churchIds !== null) {
            $query->whereIn('church_id', $churchIds === [] ? [0] : $churchIds);
        }

        $churchCount = (clone $query)->distinct()->count('church_id');
        $people = (clone $query)->count();

        if ($people === 0) {
            return new Widget('team_register', __('Communication teams'), 'empty', detail: __('No communication team members in scope.'));
        }

        return new Widget('team_register', __('Communication teams'), 'ready', (string) $churchCount, __(':count team members in scope', ['count' => $people]));
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function infrastructureGrid(?array $churchIds): Widget
    {
        if (Schema::hasTable('comic_infra_ratings')) {
            $query = ComicInfraRating::query();

            if ($churchIds !== null) {
                $query->whereIn('church_id', $churchIds === [] ? [0] : $churchIds);
            }

            $ratings = $query->get(['church_id', 'status']);

            if ($ratings->isEmpty()) {
                return new Widget('infrastructure_grid', __('Infrastructure grid'), 'empty', detail: __('No infrastructure records in scope.'));
            }

            $existing = $ratings->filter(fn (ComicInfraRating $rating) => $rating->status === ComicInfrastructureStatus::Existing)->count();
            $series = collect(ComicInfrastructureStatus::cases())
                ->map(fn (ComicInfrastructureStatus $status) => [
                    'label' => $status->label(),
                    'value' => $ratings->filter(fn (ComicInfraRating $rating) => $rating->status === $status)->count(),
                ])
                ->filter(fn (array $row) => $row['value'] > 0)
                ->values()
                ->all();

            return new Widget(
                'infrastructure_grid',
                __('Infrastructure grid'),
                'ready',
                (string) $ratings->pluck('church_id')->unique()->count(),
                __(':count areas rated, :existing existing', ['count' => $ratings->count(), 'existing' => $existing]),
                null,
                $series,
            );
        }

        $table = $this->firstTable(['comic_infrastructure_items', 'comic_infrastructure_responses', 'church_infrastructure_items']);

        if ($table === null || ! Schema::hasColumn($table, 'church_id')) {
            return new Widget('infrastructure_grid', __('Infrastructure grid'), 'unavailable', detail: __('The infrastructure grid is not available yet.'));
        }

        $scoped = function () use ($table, $churchIds) {
            $query = DB::table($table);

            if ($churchIds !== null) {
                $query->whereIn('church_id', $churchIds === [] ? [0] : $churchIds);
            }

            return $query;
        };

        $rows = $scoped()->count();

        if ($rows === 0) {
            return new Widget('infrastructure_grid', __('Infrastructure grid'), 'empty', detail: __('No infrastructure records in scope.'));
        }

        $ready = Schema::hasColumn($table, 'status')
            ? $scoped()->whereIn('status', ['existing', 'ready', 'established', 'available'])->count()
            : null;

        return new Widget(
            'infrastructure_grid',
            __('Infrastructure grid'),
            'ready',
            (string) $rows,
            $ready === null ? __('Infrastructure records in scope') : __(':count recorded as in place', ['count' => $ready]),
        );
    }

    /**
     * @param  list<string>  $tables
     */
    private function firstTable(array $tables): ?string
    {
        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                return $table;
            }
        }

        return null;
    }

    /**
     * @param  list<string>  $columns
     */
    private function firstColumn(string $table, array $columns): ?string
    {
        foreach ($columns as $column) {
            if (Schema::hasColumn($table, $column)) {
                return $column;
            }
        }

        return null;
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function supportEngagements(?array $churchIds): Widget
    {
        if (! Schema::hasTable('support_requests')) {
            return new Widget('support_engagements', __('Support engagements'), 'unavailable', detail: __('Mentorship is not available yet.'));
        }

        $query = DB::table('support_requests');

        if ($churchIds !== null) {
            $query->whereIn('church_id', $churchIds === [] ? [0] : $churchIds);
        }

        $rows = $query->get(['area', 'status']);

        if ($rows->isEmpty()) {
            return new Widget('support_engagements', __('Support engagements'), 'empty', detail: __('No support engagements in scope.'));
        }

        $series = $rows->groupBy('area')->map(fn ($group, string $area) => [
            'label' => __((string) config('mentorship.areas.'.$area, $area)),
            'value' => $group->count(),
        ])->values()->all();

        return new Widget('support_engagements', __('Support engagements'), 'ready', (string) $rows->count(), __('Engagements in scope'), null, $series);
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function toolkitAdoption(?array $churchIds): Widget
    {
        if (! Schema::hasTable('toolkit_submissions')) {
            return new Widget('toolkit_adoption', __('Toolkit adoption'), 'unavailable', detail: __('The toolkit is not available yet.'));
        }

        $query = DB::table('toolkit_submissions')->where('status', '!=', 'draft');

        if ($churchIds !== null) {
            $query->whereIn('church_id', $churchIds === [] ? [0] : $churchIds);
        }

        $churches = (clone $query)->distinct()->count('church_id');
        $scope = $churchIds === null ? Church::query()->count() : count($churchIds);

        if ($churches === 0) {
            return new Widget('toolkit_adoption', __('Toolkit adoption'), 'empty', detail: __('No submitted toolkit items in scope.'));
        }

        $percent = $scope === 0 ? 0 : (int) round(($churches / $scope) * 100);

        return new Widget('toolkit_adoption', __('Toolkit adoption'), 'ready', __(':count churches', ['count' => $churches]), __('Churches with a submitted toolkit item'), $percent);
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function resourceLibrary(?array $churchIds): Widget
    {
        if (! Schema::hasTable('library_resources')) {
            return new Widget('resource_library', __('Resource library'), 'unavailable', detail: __('The resource library is not available yet.'));
        }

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

        $count = $query->count();

        if ($count === 0) {
            return new Widget('resource_library', __('Resource library'), 'empty', detail: __('No published resources in scope.'));
        }

        return new Widget('resource_library', __('Resource library'), 'ready', (string) $count, __('Published resources in scope'));
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function assessments(?array $churchIds)
    {
        $query = ComicAssessment::query();

        if ($churchIds !== null) {
            $query->whereIn('church_id', $churchIds === [] ? [0] : $churchIds);
        }

        return $query;
    }
}

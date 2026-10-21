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
            count($scores).' '.__('churches scored'),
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
            return new Widget('training_participation', 'Training participation', 'unavailable', detail: 'Training is not available yet.');
        }

        if ($facts['count'] === 0) {
            return new Widget('training_participation', 'Training participation', 'empty', detail: 'No training records in scope.');
        }

        return new Widget(
            'training_participation',
            'Training participation',
            'ready',
            $facts['completed'].' / '.$facts['count'],
            $facts['progress'].'% average progress',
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
            return new Widget('certifications', 'Certifications', 'unavailable', detail: 'Certifications are not available yet.');
        }

        if ($count === 0) {
            return new Widget('certifications', 'Certifications', 'empty', detail: 'No certifications in scope.');
        }

        return new Widget('certifications', 'Certifications', 'ready', (string) $count, 'Issued certificates in scope');
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function activeInterventions(?array $churchIds): Widget
    {
        $facts = $this->facts->interventions($churchIds);

        if ($facts === null) {
            return new Widget('active_interventions', 'Active interventions', 'unavailable', detail: 'Interventions are not available yet.');
        }

        if ($facts['active'] === 0) {
            return new Widget('active_interventions', 'Active interventions', 'empty', detail: 'No active interventions in scope.');
        }

        return new Widget(
            'active_interventions',
            'Active interventions',
            'ready',
            (string) $facts['active'],
            $facts['progress'].'% average progress',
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
            return new Widget('communication_projects', 'Communication projects', 'unavailable', detail: 'Communication projects are not available yet.');
        }

        if ($facts['count'] === 0) {
            return new Widget('communication_projects', 'Communication projects', 'empty', detail: 'No communication projects in scope.');
        }

        return new Widget('communication_projects', 'Communication projects', 'ready', (string) $facts['active'], 'Active or planning');
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function content(?array $churchIds): Widget
    {
        $facts = $this->facts->content($churchIds);

        if ($facts === null) {
            return new Widget('content', 'Content', 'unavailable', detail: 'Content management is not available yet.');
        }

        if ($facts['count'] === 0) {
            return new Widget('content', 'Content', 'empty', detail: 'No content items in scope.');
        }

        return new Widget('content', 'Content', 'ready', (string) $facts['count'], $facts['scheduled'].' scheduled');
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function registeredChurches(?array $churchIds): Widget
    {
        $count = $churchIds === null ? Church::query()->count() : count($churchIds);

        return new Widget(
            'registered_churches',
            'Registered churches',
            'ready',
            (string) $count,
            $count === 1 ? 'Church in scope' : 'Churches in scope',
        );
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function churchesByRegion(?array $churchIds): Widget
    {
        if (! Schema::hasTable('church_placements') || ! Schema::hasTable('regions')) {
            return new Widget('churches_by_region', 'Churches by region', 'unavailable', detail: 'Geography is not available yet.');
        }

        $query = ChurchPlacement::query()->whereNotNull('region_id');

        if ($churchIds !== null) {
            $query->whereIn('church_id', $churchIds === [] ? [0] : $churchIds);
        }

        $counts = $query->selectRaw('region_id, count(*) as total')->groupBy('region_id')->pluck('total', 'region_id');

        if ($counts->isEmpty()) {
            return new Widget('churches_by_region', 'Churches by region', 'empty', detail: 'No churches are placed in a region yet.');
        }

        $names = Region::query()->whereIn('id', $counts->keys())->pluck('name', 'id');
        $series = $counts->map(fn ($total, $regionId) => [
            'label' => (string) ($names[$regionId] ?? 'Region '.$regionId),
            'value' => (int) $total,
        ])->values()->all();

        return new Widget('churches_by_region', 'Churches by region', 'ready', (string) array_sum(array_column($series, 'value')), 'Placed churches', null, $series);
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function assessmentCompletion(?array $churchIds): Widget
    {
        if (! Schema::hasTable('comic_assessments')) {
            return new Widget('assessment_completion', 'Assessment completion', 'unavailable', detail: 'Assessments are not available yet.');
        }

        $query = $this->assessments($churchIds);
        $total = (clone $query)->count();
        $completed = (clone $query)->where('status', ComicAssessmentStatus::Completed->value)->count();

        if ($total === 0) {
            return new Widget('assessment_completion', 'Assessment completion', 'empty', detail: 'No completed assessments.');
        }

        $percent = (int) round(($completed / $total) * 100);

        return new Widget('assessment_completion', 'Assessment completion', 'ready', $completed.' / '.$total, $percent.'% completed', $percent);
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function averageScores(?array $churchIds): Widget
    {
        if (! Schema::hasTable('comic_assessments')) {
            return new Widget('average_scores', 'Average scores', 'unavailable', detail: 'Assessments are not available yet.');
        }

        $average = $this->assessments($churchIds)
            ->where('status', ComicAssessmentStatus::Completed->value)
            ->whereNotNull('overall_score')
            ->avg('overall_score');

        if ($average === null) {
            return new Widget('average_scores', 'Average scores', 'empty', detail: 'No completed assessments.');
        }

        $score = (float) $average;

        return new Widget('average_scores', 'Average scores', 'ready', number_format($score, 1).' / 5', 'Completed assessments in scope', (int) round(($score / 5) * 100));
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function regionalPerformance(?array $churchIds): Widget
    {
        if (! Schema::hasTable('comic_assessments') || ! Schema::hasTable('church_placements')) {
            return new Widget('regional_performance', 'Regional performance', 'unavailable', detail: 'Regional scores need assessments and geography.');
        }

        $scores = $this->assessments($churchIds)
            ->where('status', ComicAssessmentStatus::Completed->value)
            ->whereNotNull('overall_score')
            ->get(['church_id', 'overall_score']);

        if ($scores->isEmpty()) {
            return new Widget('regional_performance', 'Regional performance', 'empty', detail: 'No completed assessments.');
        }

        $regions = ChurchPlacement::query()->whereIn('church_id', $scores->pluck('church_id'))->pluck('region_id', 'church_id');
        $names = Region::query()->whereIn('id', $regions->filter()->unique())->pluck('name', 'id');
        $grouped = [];

        foreach ($scores as $score) {
            $regionId = $regions[$score->church_id] ?? null;
            $label = $regionId ? (string) ($names[$regionId] ?? 'Region '.$regionId) : 'Unplaced';
            $grouped[$label][] = (float) $score->overall_score;
        }

        $series = collect($grouped)->map(fn (array $values, string $label) => [
            'label' => $label,
            'value' => round(array_sum($values) / count($values), 1),
        ])->values()->all();

        return new Widget('regional_performance', 'Regional performance', 'ready', count($series).' regions', 'Average completed score', null, $series);
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function capacityTrends(?array $churchIds): Widget
    {
        if (! Schema::hasTable('comic_assessments')) {
            return new Widget('capacity_trends', 'Communication capacity trends', 'unavailable', detail: 'Assessments are not available yet.');
        }

        $rows = $this->assessments($churchIds)
            ->where('status', ComicAssessmentStatus::Completed->value)
            ->whereNotNull('overall_score')
            ->whereNotNull('completed_at')
            ->orderBy('completed_at')
            ->get(['completed_at', 'overall_score']);

        if ($rows->isEmpty()) {
            return new Widget('capacity_trends', 'Communication capacity trends', 'empty', detail: 'No completed assessments.');
        }

        $series = $rows
            ->groupBy(fn (ComicAssessment $assessment) => $assessment->completed_at?->format('M Y'))
            ->map(fn ($group, string $label) => [
                'label' => $label,
                'value' => round((float) $group->avg('overall_score'), 1),
            ])
            ->values()
            ->all();

        return new Widget('capacity_trends', 'Communication capacity trends', 'ready', number_format((float) $rows->avg('overall_score'), 1).' / 5', 'Average score by month', null, $series);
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
                    $churches.' '.__('churches with a technology assessment'),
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
            return new Widget('programme_impact', 'Programme impact', 'unavailable', detail: 'CoMiC programmes are not available yet.');
        }

        $programmes = DB::table('learning_courses')->whereNull('archived_at')->count();
        $churches = $churchIds === null ? Church::query()->count() : count($churchIds);
        $assessed = Schema::hasTable('comic_assessments')
            ? $this->assessments($churchIds)->where('status', ComicAssessmentStatus::Completed->value)->distinct()->count('church_id')
            : 0;
        $percent = $churches === 0 ? 0 : (int) round(($assessed / $churches) * 100);

        if ($programmes === 0 && $assessed === 0) {
            return new Widget('programme_impact', 'Programme impact', 'empty', detail: 'No CoMiC programmes in scope.');
        }

        return new Widget(
            'programme_impact',
            'Programme impact',
            'ready',
            $programmes.' programmes',
            $assessed.' of '.$churches.' churches have a completed assessment',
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

        return new Widget('team_register', __('Communication teams'), 'ready', (string) $churchCount, $people.' '.__('team members in scope'));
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
                    'label' => __($status->label()),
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
            $ready === null ? __('Infrastructure records in scope') : $ready.' '.__('recorded as in place'),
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
            return new Widget('support_engagements', 'Support engagements', 'unavailable', detail: 'Mentorship is not available yet.');
        }

        $query = DB::table('support_requests');

        if ($churchIds !== null) {
            $query->whereIn('church_id', $churchIds === [] ? [0] : $churchIds);
        }

        $rows = $query->get(['area', 'status']);

        if ($rows->isEmpty()) {
            return new Widget('support_engagements', 'Support engagements', 'empty', detail: 'No support engagements in scope.');
        }

        $series = $rows->groupBy('area')->map(fn ($group, string $area) => [
            'label' => (string) config('mentorship.areas.'.$area, $area),
            'value' => $group->count(),
        ])->values()->all();

        return new Widget('support_engagements', 'Support engagements', 'ready', (string) $rows->count(), 'Engagements in scope', null, $series);
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function toolkitAdoption(?array $churchIds): Widget
    {
        if (! Schema::hasTable('toolkit_submissions')) {
            return new Widget('toolkit_adoption', 'Toolkit adoption', 'unavailable', detail: 'The toolkit is not available yet.');
        }

        $query = DB::table('toolkit_submissions')->where('status', '!=', 'draft');

        if ($churchIds !== null) {
            $query->whereIn('church_id', $churchIds === [] ? [0] : $churchIds);
        }

        $churches = (clone $query)->distinct()->count('church_id');
        $scope = $churchIds === null ? Church::query()->count() : count($churchIds);

        if ($churches === 0) {
            return new Widget('toolkit_adoption', 'Toolkit adoption', 'empty', detail: 'No submitted toolkit items in scope.');
        }

        $percent = $scope === 0 ? 0 : (int) round(($churches / $scope) * 100);

        return new Widget('toolkit_adoption', 'Toolkit adoption', 'ready', $churches.' churches', 'Churches with a submitted toolkit item', $percent);
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function resourceLibrary(?array $churchIds): Widget
    {
        if (! Schema::hasTable('library_resources')) {
            return new Widget('resource_library', 'Resource library', 'unavailable', detail: 'The resource library is not available yet.');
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
            return new Widget('resource_library', 'Resource library', 'empty', detail: 'No published resources in scope.');
        }

        return new Widget('resource_library', 'Resource library', 'ready', (string) $count, 'Published resources in scope');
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

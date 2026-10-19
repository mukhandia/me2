<?php

namespace App\Comic\Dashboards;

use App\Comic\Access\ComicScope;
use App\Enums\ComicAssessmentStatus;
use App\Geography\Models\ChurchPlacement;
use App\Geography\Models\Region;
use App\Models\Church;
use App\Models\ComicAssessment;
use App\Models\ComicAssessmentScore;
use App\Models\ComicCategory;
use App\Models\Programme;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdministratorDashboard
{
    public function __construct(private ComicScope $scope) {}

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
            $this->countedModule(ModuleSignals::training(), $churchIds, 'training_participation', 'Training participation', 'Training is not available yet.', 'No training records in scope.'),
            $this->countedModule(ModuleSignals::certifications(), $churchIds, 'certifications', 'Certifications', 'Certifications are not available yet.', 'No certifications in scope.'),
            $this->countedModule(ModuleSignals::interventions(), $churchIds, 'active_interventions', 'Active interventions', 'Interventions are not available yet.', 'No active interventions in scope.', activeOnly: true),
            $this->regionalPerformance($churchIds),
            $this->capacityTrends($churchIds),
            $this->technologyAdoption($churchIds),
            $this->programmeImpact($churchIds),
            $this->supportEngagements($churchIds),
            $this->toolkitAdoption($churchIds),
            $this->resourceLibrary($churchIds),
        ];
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
        if (! Schema::hasTable('comic_assessment_scores') || ! Schema::hasTable('comic_categories')) {
            return new Widget('technology_adoption', 'Technology adoption', 'unavailable', detail: 'Assessment scores are not available yet.');
        }

        $slugs = ComicCategory::query()->where('is_technology_readiness', true)->pluck('slug');
        $assessmentIds = $this->assessments($churchIds)->where('status', ComicAssessmentStatus::Completed->value)->pluck('id');

        if ($slugs->isEmpty() || $assessmentIds->isEmpty()) {
            return new Widget('technology_adoption', 'Technology adoption', 'empty', detail: 'No technology readiness scores yet.');
        }

        $average = ComicAssessmentScore::query()
            ->whereIn('comic_assessment_id', $assessmentIds)
            ->whereIn('slug', $slugs)
            ->avg('score');

        if ($average === null) {
            return new Widget('technology_adoption', 'Technology adoption', 'empty', detail: 'No technology readiness scores yet.');
        }

        $score = (float) $average;

        return new Widget('technology_adoption', 'Technology adoption', 'ready', number_format($score, 1).' / 5', 'Technology readiness', (int) round(($score / 5) * 100));
    }

    /**
     * @param  list<int>|null  $churchIds
     */
    private function programmeImpact(?array $churchIds): Widget
    {
        if (! Schema::hasTable('programmes')) {
            return new Widget('programme_impact', 'Programme impact', 'unavailable', detail: 'Programmes are not available yet.');
        }

        $programmes = Programme::query()->count();
        $churches = $churchIds === null ? Church::query()->count() : count($churchIds);
        $assessed = Schema::hasTable('comic_assessments')
            ? $this->assessments($churchIds)->where('status', ComicAssessmentStatus::Completed->value)->distinct()->count('church_id')
            : 0;
        $percent = $churches === 0 ? 0 : (int) round(($assessed / $churches) * 100);

        return new Widget(
            'programme_impact',
            'Programme impact',
            $programmes === 0 && $assessed === 0 ? 'empty' : 'ready',
            $programmes.' programmes',
            $assessed.' of '.$churches.' churches have a completed assessment',
            $percent,
        );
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
     * @param  array{classes: list<string>, tables: list<string>}  $signal
     * @param  list<int>|null  $churchIds
     */
    private function countedModule(array $signal, ?array $churchIds, string $key, string $title, string $unavailable, string $empty, bool $activeOnly = false): Widget
    {
        if (! ModuleSignals::available($signal)) {
            return new Widget($key, $title, 'unavailable', detail: $unavailable);
        }

        $table = ModuleSignals::table($signal);

        if ($table === null || ! Schema::hasColumn($table, 'church_id')) {
            return new Widget($key, $title, 'unavailable', detail: $unavailable);
        }

        $query = DB::table($table);

        if ($churchIds !== null) {
            $query->whereIn('church_id', $churchIds === [] ? [0] : $churchIds);
        }

        if ($activeOnly && Schema::hasColumn($table, 'status')) {
            $query->where('status', 'active');
        }

        $count = $query->count();

        if ($count === 0) {
            return new Widget($key, $title, 'empty', detail: $empty);
        }

        return new Widget($key, $title, 'ready', (string) $count, $count === 1 ? 'Record in scope' : 'Records in scope');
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

<?php

namespace App\Comic;

use App\Enums\ComicInterventionStatus;
use App\Enums\Learning\EnrollmentStatus;
use App\Models\Church;
use App\Models\ComicInfraArea;
use App\Models\ComicInfraRating;
use App\Models\ComicSkillRating;
use App\Models\ComicTeamCapacityWeight;
use App\Models\ComicTeamMember;
use App\Models\ComicTeamRole;
use App\Models\Learning\Certificate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Church-level Communication Team Capacity Score.
 * Skills, training, role clarity, systems, implementation, and communication outcomes
 * are averaged with administrator weights. The result never names or ranks a person.
 */
class ComicTeamCapacity
{
    /**
     * @return array{score: float|null, dimensions: array<string, array{label: string, score: float|null, weight: float, active: bool}>}
     */
    public function forChurch(Church $church): array
    {
        $weights = $this->weights();
        $scores = [
            'skills' => $this->skills($church),
            'training' => $this->training($church),
            'role_clarity' => $this->roleClarity($church),
            'systems' => $this->systems($church),
            'implementation' => $this->implementation($church),
            'outcomes' => $this->outcomes($church),
        ];

        $dimensions = [];
        $numerator = 0.0;
        $denominator = 0.0;

        foreach ($weights as $dimension => $weight) {
            $score = $scores[$dimension] ?? null;
            $dimensions[$dimension] = [
                'label' => $weight['label'],
                'score' => $score,
                'weight' => $weight['weight'],
                'active' => $weight['active'],
            ];

            if ($score === null || ! $weight['active'] || $weight['weight'] <= 0) {
                continue;
            }

            $numerator += $score * $weight['weight'];
            $denominator += $weight['weight'];
        }

        return [
            'score' => $denominator > 0 ? round($numerator / $denominator, 1) : null,
            'dimensions' => $dimensions,
        ];
    }

    /**
     * @return array<string, array{label: string, weight: float, active: bool}>
     */
    private function weights(): array
    {
        $defaults = [
            'skills' => 'Skills',
            'training' => 'Training',
            'role_clarity' => 'Role clarity',
            'systems' => 'Systems',
            'implementation' => 'Implementation',
            'outcomes' => 'Communication outcomes',
        ];

        if (! Schema::hasTable('comic_team_capacity_weights')) {
            return collect($defaults)->map(fn (string $label) => [
                'label' => $label,
                'weight' => 1.0,
                'active' => true,
            ])->all();
        }

        $stored = ComicTeamCapacityWeight::query()->orderBy('sort_order')->get();

        if ($stored->isEmpty()) {
            return collect($defaults)->map(fn (string $label) => [
                'label' => $label,
                'weight' => 1.0,
                'active' => true,
            ])->all();
        }

        $weights = [];

        foreach ($stored as $weight) {
            $weights[$weight->dimension] = [
                'label' => $weight->label,
                'weight' => (float) $weight->weight,
                'active' => (bool) $weight->is_active,
            ];
        }

        return $weights;
    }

    private function skills(Church $church): ?float
    {
        if (! Schema::hasTable('comic_skill_ratings') || ! Schema::hasTable('comic_team_members')) {
            return null;
        }

        $memberIds = ComicTeamMember::query()->where('church_id', $church->id)->where('is_active', true)->pluck('id');

        if ($memberIds->isEmpty()) {
            return null;
        }

        $scores = ComicSkillRating::query()->whereIn('comic_team_member_id', $memberIds)->pluck('score');

        if ($scores->isEmpty()) {
            return null;
        }

        return round((float) $scores->avg(), 2);
    }

    /**
     * Average of the enrolment completion ratio (times 5) and min(5, certificate count),
     * using whichever of those signals exists.
     */
    private function training(Church $church): ?float
    {
        $parts = [];

        if (Schema::hasTable('learning_enrollments')) {
            $enrollments = DB::table('learning_enrollments')
                ->where('church_id', $church->id)
                ->where('status', '!=', EnrollmentStatus::Withdrawn->value);
            $total = (clone $enrollments)->count();

            if ($total > 0) {
                $completed = (clone $enrollments)->where('status', EnrollmentStatus::Completed->value)->count();
                $parts[] = ($completed / $total) * 5;
            }
        }

        if (Schema::hasTable('certificates')) {
            $certificates = Certificate::query()->where('church_id', $church->id)->count();

            if ($certificates > 0) {
                $parts[] = min(5, $certificates);
            }
        }

        if ($parts === []) {
            return null;
        }

        return round(array_sum($parts) / count($parts), 2);
    }

    private function roleClarity(Church $church): ?float
    {
        if (! Schema::hasTable('comic_team_roles') || ! Schema::hasTable('comic_team_members')) {
            return null;
        }

        $roleIds = ComicTeamRole::query()->where('is_active', true)->pluck('id');

        if ($roleIds->isEmpty()) {
            return null;
        }

        $filled = ComicTeamMember::query()
            ->where('church_id', $church->id)
            ->where('is_active', true)
            ->whereIn('comic_team_role_id', $roleIds)
            ->pluck('comic_team_role_id')
            ->unique()
            ->count();

        if ($filled === 0) {
            return null;
        }

        return round(($filled / $roleIds->count()) * 5, 2);
    }

    private function systems(Church $church): ?float
    {
        if (! Schema::hasTable('comic_infra_ratings') || ! Schema::hasTable('comic_infra_areas')) {
            return null;
        }

        $areaIds = ComicInfraArea::query()->where('is_active', true)->pluck('id');
        $ratings = ComicInfraRating::query()
            ->where('church_id', $church->id)
            ->whereIn('comic_infra_area_id', $areaIds)
            ->get();

        if ($ratings->isEmpty()) {
            return null;
        }

        $average = $ratings->avg(fn (ComicInfraRating $rating) => $rating->status->score());

        return round((float) $average, 2);
    }

    /**
     * Average of the intervention completion ratio and the share of projects that are active or completed.
     */
    private function implementation(Church $church): ?float
    {
        $parts = [];

        if (Schema::hasTable('comic_interventions')) {
            $interventions = DB::table('comic_interventions')->where('church_id', $church->id)->get(['status']);

            if ($interventions->isNotEmpty()) {
                $completed = $interventions->where('status', ComicInterventionStatus::Completed->value)->count();
                $parts[] = ($completed / $interventions->count()) * 5;
            }
        }

        if (Schema::hasTable('communication_projects')) {
            $projects = DB::table('communication_projects')->where('church_id', $church->id);
            $total = (clone $projects)->count();

            if ($total > 0) {
                $done = (clone $projects)->whereIn('status', ['active', 'completed'])->count();
                $parts[] = ($done / $total) * 5;
            }
        }

        if ($parts === []) {
            return null;
        }

        return round(array_sum($parts) / count($parts), 2);
    }

    /**
     * Each recorded metric scores from 1 to 5 using engagement and clicks against reach.
     * A row with no reach still counts: 2 when engagement or clicks exist, otherwise 1.
     */
    private function outcomes(Church $church): ?float
    {
        if (! Schema::hasTable('content_metrics') || ! Schema::hasTable('content_items')) {
            return null;
        }

        $metrics = DB::table('content_metrics')
            ->join('content_items', 'content_items.id', '=', 'content_metrics.content_item_id')
            ->where('content_items.church_id', $church->id)
            ->get(['content_metrics.reach', 'content_metrics.engagement', 'content_metrics.clicks']);

        if ($metrics->isEmpty()) {
            return null;
        }

        $scores = $metrics->map(function (object $metric) {
            $reach = (int) $metric->reach;
            $engagement = (int) $metric->engagement;
            $clicks = (int) $metric->clicks;

            if ($reach <= 0) {
                return ($engagement > 0 || $clicks > 0) ? 2.0 : 1.0;
            }

            $engagementPart = min(4, ($engagement / $reach) * 4);
            $clickPart = min(2, ($clicks / $reach) * 2);

            return min(5, 1 + $engagementPart + $clickPart);
        });

        return round((float) $scores->avg(), 2);
    }
}

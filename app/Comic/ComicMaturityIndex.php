<?php

namespace App\Comic;

use App\Enums\ComicAssessmentStatus;
use App\Enums\ComicTechAssessmentStatus;
use App\Models\Church;
use App\Models\ComicAssessment;
use App\Models\ComicAssessmentScore;
use App\Models\ComicInfraArea;
use App\Models\ComicInfraRating;
use App\Models\ComicIntervention;
use App\Models\ComicMaturityStage;
use App\Models\ComicMaturityWeight;
use App\Models\ComicSkillRating;
use App\Models\ComicTeamMember;
use App\Models\ComicTeamRole;
use App\Models\ComicTechAssessment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ComicMaturityIndex
{
    /**
     * @return array{
     *     score: ?float,
     *     stage: ?string,
     *     stage_key: ?string,
     *     description: ?string,
     *     dimensions: list<array{key: string, label: string, score: ?float, weight: float}>
     * }
     */
    public function forChurch(Church $church): array
    {
        $weights = Schema::hasTable('comic_maturity_weights')
            ? ComicMaturityWeight::query()->orderBy('sort_order')->orderBy('id')->get()
            : collect();

        $scores = [
            'foundation' => $this->levelScore($church, 'foundation'),
            'systems' => $this->levelScore($church, 'systems'),
            'capacity' => $this->capacityScore($church),
            'infrastructure' => $this->infrastructureScore($church),
            'technology' => $this->technologyScore($church),
            'implementation' => $this->implementationScore($church),
        ];

        $dimensions = [];
        $weighted = 0.0;
        $weightTotal = 0.0;

        $defaults = [
            'foundation' => 'Foundation',
            'systems' => 'Systems',
            'capacity' => 'Capacity',
            'infrastructure' => 'Infrastructure',
            'technology' => 'Technology',
            'implementation' => 'Implementation',
        ];

        foreach ($defaults as $key => $label) {
            $weight = $weights->firstWhere('dimension', $key);
            $active = $weight === null || $weight->is_active;
            $value = $active ? $scores[$key] : null;
            $amount = $weight === null ? 1.0 : (float) $weight->weight;

            if ($value !== null && $amount > 0) {
                $weighted += $value * $amount;
                $weightTotal += $amount;
            }

            $dimensions[] = [
                'key' => $key,
                'label' => $weight?->label ?: $label,
                'score' => $value,
                'weight' => $amount,
            ];
        }

        $score = $weightTotal > 0 ? round($weighted / $weightTotal, 2) : null;
        $stage = $score === null ? null : $this->stageFor($score);

        return [
            'score' => $score,
            'stage' => $stage?->name,
            'stage_key' => $stage?->key,
            'description' => $stage?->description,
            'dimensions' => $dimensions,
        ];
    }

    private function levelScore(Church $church, string $slug): ?float
    {
        if (! Schema::hasTable('comic_assessment_scores') || ! Schema::hasTable('comic_assessments')) {
            return null;
        }

        $assessmentId = ComicAssessment::query()
            ->where('church_id', $church->id)
            ->where('status', ComicAssessmentStatus::Completed)
            ->latest('completed_at')
            ->latest('id')
            ->value('id');

        if ($assessmentId === null) {
            return null;
        }

        $score = ComicAssessmentScore::query()
            ->where('comic_assessment_id', $assessmentId)
            ->where('subject_type', 'level')
            ->where('slug', $slug)
            ->value('score');

        return $score === null ? null : (float) $score;
    }

    private function capacityScore(Church $church): ?float
    {
        if (Schema::hasTable('comic_skill_ratings') && Schema::hasTable('comic_team_members')) {
            $memberIds = ComicTeamMember::query()->where('church_id', $church->id)->where('is_active', true)->pluck('id');
            $ratings = $memberIds->isEmpty()
                ? collect()
                : ComicSkillRating::query()->whereIn('comic_team_member_id', $memberIds)->pluck('score');

            if ($ratings->isNotEmpty()) {
                return round((float) $ratings->avg(), 2);
            }
        }

        if (Schema::hasTable('comic_team_members') && Schema::hasTable('comic_team_roles')) {
            $members = ComicTeamMember::query()->where('church_id', $church->id)->where('is_active', true)->get();
            $roles = ComicTeamRole::query()->where('is_active', true)->count();

            if ($members->isNotEmpty() && $roles > 0) {
                return round(($members->pluck('comic_team_role_id')->unique()->count() / $roles) * 5, 2);
            }
        }

        if (! Schema::hasTable('learning_enrollments')) {
            return null;
        }

        $rows = DB::table('learning_enrollments')
            ->where('church_id', $church->id)
            ->where('status', '!=', 'withdrawn')
            ->get(['status']);

        if ($rows->isEmpty()) {
            return null;
        }

        $completed = $rows->where('status', 'completed')->count();

        return round(($completed / $rows->count()) * 5, 2);
    }

    private function infrastructureScore(Church $church): ?float
    {
        if (! Schema::hasTable('comic_infra_ratings')) {
            return null;
        }

        $activeIds = Schema::hasTable('comic_infra_areas')
            ? ComicInfraArea::query()->where('is_active', true)->pluck('id')
            : collect();

        $ratings = ComicInfraRating::query()
            ->where('church_id', $church->id)
            ->when($activeIds->isNotEmpty(), fn ($query) => $query->whereIn('comic_infra_area_id', $activeIds))
            ->get();

        if ($ratings->isEmpty()) {
            return null;
        }

        return round((float) $ratings->avg(fn (ComicInfraRating $rating) => $rating->status->score()), 2);
    }

    private function technologyScore(Church $church): ?float
    {
        if (Schema::hasTable('comic_tech_assessments')) {
            $score = ComicTechAssessment::query()
                ->where('church_id', $church->id)
                ->where('status', ComicTechAssessmentStatus::Completed)
                ->latest('completed_at')
                ->latest('id')
                ->value('overall_score');

            if ($score !== null) {
                return (float) $score;
            }
        }

        if (! Schema::hasTable('comic_assessment_scores')) {
            return null;
        }

        $assessmentId = ComicAssessment::query()
            ->where('church_id', $church->id)
            ->where('status', ComicAssessmentStatus::Completed)
            ->latest('completed_at')
            ->latest('id')
            ->value('id');

        if ($assessmentId === null) {
            return null;
        }

        $fallback = ComicAssessmentScore::query()
            ->where('comic_assessment_id', $assessmentId)
            ->where('slug', 'technology-readiness')
            ->value('score');

        return $fallback === null ? null : (float) $fallback;
    }

    private function implementationScore(Church $church): ?float
    {
        $signals = [];

        if (Schema::hasTable('comic_interventions')) {
            $progress = ComicIntervention::query()->where('church_id', $church->id)->pluck('progress');

            if ($progress->isNotEmpty()) {
                $signals[] = ((float) $progress->avg()) / 20;
            }
        }

        if (Schema::hasTable('communication_projects')) {
            $projects = DB::table('communication_projects')
                ->where('church_id', $church->id)
                ->whereIn('status', ['planning', 'active', 'completed'])
                ->pluck('status');

            if ($projects->isNotEmpty()) {
                $signals[] = (float) $projects->avg(fn ($status) => match ($status) {
                    'completed' => 5,
                    'active' => 4,
                    default => 3,
                });
            }
        }

        if (Schema::hasTable('support_requests')) {
            $requests = DB::table('support_requests')->where('church_id', $church->id)->get(['status', 'assigned_expert_profile_id']);

            if ($requests->isNotEmpty()) {
                $signals[] = (float) $requests->avg(function ($request) {
                    if ($request->assigned_expert_profile_id !== null || $request->status !== 'open') {
                        return 4;
                    }

                    return 2;
                });
            }
        }

        if ($signals === []) {
            return null;
        }

        return round(array_sum($signals) / count($signals), 2);
    }

    private function stageFor(float $score): ?ComicMaturityStage
    {
        if (! Schema::hasTable('comic_maturity_stages')) {
            return null;
        }

        return ComicMaturityStage::query()
            ->orderByDesc('min_score')
            ->orderByDesc('sort_order')
            ->get()
            ->first(fn (ComicMaturityStage $stage) => $score >= (float) $stage->min_score);
    }
}

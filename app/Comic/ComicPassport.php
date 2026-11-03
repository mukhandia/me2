<?php

namespace App\Comic;

use App\Enums\ComicAssessmentStatus;
use App\Enums\Learning\EnrollmentStatus;
use App\Models\Church;
use App\Models\ComicAssessment;
use App\Models\ComicIntervention;
use App\Models\Learning\Certificate;
use App\Models\Learning\Enrollment;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

/**
 * Living church record for the Communication Passport.
 * Scores and lists stay at church level. Member names are not included.
 */
class ComicPassport
{
    public function __construct(
        private ComicMaturityIndex $maturity,
        private ComicTeamCapacity $capacity,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function present(Church $church, ?ComicAssessment $earlier = null, ?ComicAssessment $later = null, bool $missingEarlier = false, ?int $months = null): array
    {
        $assessments = ComicAssessment::query()
            ->with('scores')
            ->where('church_id', $church->id)
            ->where('status', ComicAssessmentStatus::Completed)
            ->orderBy('completed_at')
            ->orderBy('id')
            ->get();

        $latest = $assessments->last();
        $earlier = $this->owned($church, $earlier);
        $later = $this->owned($church, $later);

        return [
            'profile' => $this->profile($church),
            'score' => $latest?->overall_score === null ? null : (float) $latest->overall_score,
            'levels' => $latest ? $this->levels($latest) : $this->emptyLevels(),
            'strengths' => $this->namedList($latest?->report['strengths'] ?? []),
            'gaps' => $this->namedList($latest?->report['gaps'] ?? []),
            'priorities' => $this->namedList($latest?->report['priorities'] ?? []),
            'next_steps' => $this->titles($latest?->report['next_steps'] ?? []),
            'training' => $this->training($church),
            'certifications' => $this->certifications($church),
            'interventions' => $this->interventions($church),
            'maturity' => $this->maturity->forChurch($church),
            'capacity' => $this->capacity->forChurch($church),
            'progress' => $assessments->map(fn (ComicAssessment $assessment) => [
                'id' => $assessment->id,
                'label' => optional($assessment->completed_at)->format('d M Y') ?: __('Assessment'),
                'score' => $assessment->overall_score === null ? null : (float) $assessment->overall_score,
            ])->all(),
            'comparison' => $this->comparison($earlier, $later, $missingEarlier, $months),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function profile(Church $church): array
    {
        $checklist = $church->communicationChannelChecklist();
        $labels = Church::communicationChannelLabels();
        $channels = [];

        foreach ($checklist as $key => $active) {
            if ($active) {
                $channels[] = $labels[$key] ?? $key;
            }
        }

        $place = collect([$church->town, $church->county, $church->region, $church->country])->filter()->implode(', ');

        return [
            'name' => $church->name,
            'denomination' => $church->denomination,
            'place' => $place,
            'website' => $church->website,
            'contact_person' => $church->contact_person,
            'communication_lead' => $church->communication_lead,
            'team_size' => $church->communication_team_size,
            'channels' => $channels,
        ];
    }

    /**
     * @return list<array{label: string, score: float|null}>
     */
    private function levels(ComicAssessment $assessment): array
    {
        $wanted = [
            'foundation' => 'Foundation',
            'systems' => 'Systems',
            'acceleration' => 'Acceleration',
        ];
        $scores = $assessment->scores->where('subject_type', 'level')->keyBy('slug');
        $fromReport = collect($assessment->report['levels'] ?? [])->keyBy('slug');
        $levels = [];

        foreach ($wanted as $slug => $label) {
            $score = $scores->get($slug)?->score;

            if ($score === null && $fromReport->has($slug)) {
                $score = $fromReport->get($slug)['score'] ?? null;
            }

            $levels[] = [
                'label' => $label,
                'score' => $score === null ? null : (float) $score,
            ];
        }

        return $levels;
    }

    /**
     * @return list<array{label: string, score: null}>
     */
    private function emptyLevels(): array
    {
        return [
            ['label' => 'Foundation', 'score' => null],
            ['label' => 'Systems', 'score' => null],
            ['label' => 'Acceleration', 'score' => null],
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $items
     * @return list<array{label: string, score: float|null}>
     */
    private function namedList(array $items): array
    {
        return collect($items)->map(function (array $item) {
            $label = $item['category'] ?? $item['name'] ?? $item['title'] ?? null;

            if (! is_string($label) || $label === '') {
                return null;
            }

            return [
                'label' => $label,
                'score' => isset($item['score']) ? (float) $item['score'] : null,
            ];
        })->filter()->values()->all();
    }

    /**
     * @param  list<array<string, mixed>>  $items
     * @return list<string>
     */
    private function titles(array $items): array
    {
        return collect($items)
            ->map(fn (array $item) => $item['title'] ?? null)
            ->filter(fn ($title) => is_string($title) && $title !== '')
            ->values()
            ->all();
    }

    /**
     * @return list<array{title: string, completed_on: string|null}>
     */
    private function training(Church $church): array
    {
        if (! Schema::hasTable('learning_enrollments')) {
            return [];
        }

        return Enrollment::query()
            ->with('course')
            ->where('church_id', $church->id)
            ->where('status', EnrollmentStatus::Completed)
            ->orderByDesc('completed_at')
            ->get()
            ->map(fn (Enrollment $enrollment) => [
                'title' => $enrollment->course?->title ?: __('Training'),
                'completed_on' => optional($enrollment->completed_at)->format('d M Y'),
            ])
            ->all();
    }

    /**
     * @return list<array{title: string, number: string, issued_on: string|null}>
     */
    private function certifications(Church $church): array
    {
        if (! Schema::hasTable('certificates')) {
            return [];
        }

        return Certificate::query()
            ->where('church_id', $church->id)
            ->orderByDesc('issued_at')
            ->get()
            ->map(fn (Certificate $certificate) => [
                'title' => $certificate->course_title,
                'number' => $certificate->certificate_number,
                'issued_on' => optional($certificate->issued_at)->format('d M Y'),
            ])
            ->all();
    }

    /**
     * @return list<array{name: string, status: string}>
     */
    private function interventions(Church $church): array
    {
        if (! Schema::hasTable('comic_interventions')) {
            return [];
        }

        return ComicIntervention::query()
            ->where('church_id', $church->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (ComicIntervention $intervention) => [
                'name' => $intervention->name,
                'status' => $intervention->status->label(),
            ])
            ->all();
    }

    /**
     * @return array<string, mixed>|null
     */
    private function comparison(?ComicAssessment $earlier, ?ComicAssessment $later, bool $missingEarlier, ?int $months): ?array
    {
        if ($earlier === null && $later === null && ! $missingEarlier) {
            return null;
        }

        $earlierSnapshot = $earlier ? $this->snapshot($earlier) : null;
        $laterSnapshot = $later ? $this->snapshot($later) : null;
        $deltas = [];

        if ($earlierSnapshot && $laterSnapshot) {
            foreach ($laterSnapshot['levels'] as $index => $level) {
                $before = $earlierSnapshot['levels'][$index]['score'] ?? null;
                $after = $level['score'];
                $deltas[] = [
                    'label' => $level['label'],
                    'delta' => ($before === null || $after === null) ? null : round($after - $before, 2),
                ];
            }
        }

        return [
            'earlier' => $earlierSnapshot,
            'later' => $laterSnapshot,
            'overall_delta' => ($earlierSnapshot && $laterSnapshot && $earlierSnapshot['score'] !== null && $laterSnapshot['score'] !== null)
                ? round($laterSnapshot['score'] - $earlierSnapshot['score'], 2)
                : null,
            'level_deltas' => $deltas,
            'months' => $months,
            'missing_earlier' => $missingEarlier,
        ];
    }

    /**
     * @return array{label: string, score: float|null, levels: list<array{label: string, score: float|null}>, strengths: list<array{label: string, score: float|null}>, gaps: list<array{label: string, score: float|null}>}
     */
    private function snapshot(ComicAssessment $assessment): array
    {
        $assessment->loadMissing('scores');

        return [
            'label' => optional($assessment->completed_at)->format('d M Y') ?: __('Assessment'),
            'score' => $assessment->overall_score === null ? null : (float) $assessment->overall_score,
            'levels' => $this->levels($assessment),
            'strengths' => $this->namedList($assessment->report['strengths'] ?? []),
            'gaps' => $this->namedList($assessment->report['gaps'] ?? []),
        ];
    }

    private function owned(Church $church, ?ComicAssessment $assessment): ?ComicAssessment
    {
        if ($assessment === null || (int) $assessment->church_id !== (int) $church->id || ! $assessment->isCompleted()) {
            return null;
        }

        return $assessment;
    }

    /**
     * @param  Collection<int, ComicAssessment>  $assessments
     * @return array{earlier: ?ComicAssessment, later: ?ComicAssessment, missing_earlier: bool, months: ?int}
     */
    public function comparisonFromRequest(Church $church, ?int $fromId, ?int $toId, ?int $months): array
    {
        $completed = ComicAssessment::query()
            ->where('church_id', $church->id)
            ->where('status', ComicAssessmentStatus::Completed)
            ->orderByDesc('completed_at')
            ->orderByDesc('id')
            ->get();

        $latest = $completed->first();

        if (in_array($months, [6, 12], true)) {
            $earlier = $latest === null
                ? null
                : $completed->first(function (ComicAssessment $assessment) use ($latest, $months) {
                    return $assessment->id !== $latest->id
                        && $assessment->completed_at !== null
                        && $assessment->completed_at->lte(now()->subMonths($months));
                });

            return [
                'earlier' => $earlier,
                'later' => $latest,
                'missing_earlier' => $latest !== null && $earlier === null,
                'months' => $months,
            ];
        }

        if ($fromId === null && $toId === null) {
            return ['earlier' => null, 'later' => null, 'missing_earlier' => false, 'months' => null];
        }

        return [
            'earlier' => $fromId ? $completed->firstWhere('id', $fromId) : null,
            'later' => $toId ? $completed->firstWhere('id', $toId) : null,
            'missing_earlier' => false,
            'months' => null,
        ];
    }
}

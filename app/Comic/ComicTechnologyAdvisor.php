<?php

namespace App\Comic;

use App\Enums\ComicTechAssessmentStatus;
use App\Models\ComicTechAssessment;
use App\Models\ComicTechRule;

class ComicTechnologyAdvisor
{
    public function complete(ComicTechAssessment $assessment): ComicTechAssessment
    {
        $assessment->load('responses.area');
        $scores = $assessment->responses->pluck('score')->filter(fn ($score) => $score !== null);

        $assessment->overall_score = $scores->isEmpty()
            ? null
            : round((float) $scores->avg(), 2);
        $assessment->recommendations = $this->recommendations($assessment);
        $assessment->status = ComicTechAssessmentStatus::Completed;
        $assessment->completed_at = now();
        $assessment->save();

        return $assessment;
    }

    /**
     * @return list<array{area: string, slug: ?string, score: int, title: string, body: string}>
     */
    public function recommendations(ComicTechAssessment $assessment): array
    {
        $rules = ComicTechRule::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $items = [];

        foreach ($assessment->responses as $response) {
            foreach ($rules as $rule) {
                if (! $rule->matches($response)) {
                    continue;
                }

                $area = $response->area?->name ?? 'Technology';
                $items[] = [
                    'area' => $area,
                    'slug' => $response->area?->slug,
                    'score' => (int) $response->score,
                    'title' => $this->fill($rule->title, $area, (int) $response->score),
                    'body' => $this->fill($rule->body, $area, (int) $response->score),
                ];
            }
        }

        return $items;
    }

    private function fill(string $text, string $area, int $score): string
    {
        return strtr($text, [
            '{area}' => $area,
            '{score}' => (string) $score,
        ]);
    }
}

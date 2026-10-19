<?php

namespace App\Comic;

use App\Models\ComicAssessment;
use App\Models\ComicLevel;

class ComicScorer
{
    /**
     * Category scores are rounded to two decimals before they are weighted into a level.
     * Level scores are rounded before they are weighted into the overall score.
     *
     * @param  list<array{id?: int|null, name: string, slug: string, weight: float|int|string, categories?: list<array{id?: int|null, name: string, slug: string, weight: float|int|string, questions?: list<array{id?: int|null, prompt?: string, weight: float|int|string, score?: float|int|string|null}>}>}>  $levels
     * @return array{overall: float|null, levels: list<array{id: int|null, name: string, slug: string, weight: float, score: float, categories: list<array{id: int|null, name: string, slug: string, weight: float, score: float, questions: list<array{id: int|null, prompt: string, weight: float, score: float}>}>}>}
     */
    public function aggregate(array $levels): array
    {
        $levelResults = [];
        $overallWeighted = 0.0;
        $overallWeight = 0.0;

        foreach ($levels as $level) {
            $categoryResults = [];
            $levelWeighted = 0.0;
            $levelWeight = 0.0;

            foreach ($level['categories'] ?? [] as $category) {
                $categoryWeight = (float) ($category['weight'] ?? 0);
                if ($categoryWeight <= 0) {
                    continue;
                }

                $questionResults = [];
                $questionWeighted = 0.0;
                $questionWeight = 0.0;

                foreach ($category['questions'] ?? [] as $question) {
                    if (! array_key_exists('score', $question) || $question['score'] === null || $question['score'] === '') {
                        continue;
                    }

                    $weight = (float) $question['weight'];
                    if ($weight <= 0) {
                        continue;
                    }

                    $score = (float) $question['score'];
                    $questionWeighted += $score * $weight;
                    $questionWeight += $weight;
                    $questionResults[] = [
                        'id' => isset($question['id']) ? (int) $question['id'] : null,
                        'prompt' => (string) ($question['prompt'] ?? ''),
                        'weight' => $this->round($weight),
                        'score' => $this->round($score),
                    ];
                }

                if ($questionWeight <= 0) {
                    continue;
                }

                $categoryScore = $this->round($questionWeighted / $questionWeight);
                $categoryResults[] = [
                    'id' => isset($category['id']) ? (int) $category['id'] : null,
                    'name' => $category['name'],
                    'slug' => $category['slug'],
                    'weight' => $this->round($categoryWeight),
                    'score' => $categoryScore,
                    'questions' => $questionResults,
                ];
                $levelWeighted += $categoryScore * $categoryWeight;
                $levelWeight += $categoryWeight;
            }

            $levelWeightValue = (float) ($level['weight'] ?? 0);
            if ($levelWeight <= 0 || $levelWeightValue <= 0) {
                continue;
            }

            $levelScore = $this->round($levelWeighted / $levelWeight);
            $levelResults[] = [
                'id' => isset($level['id']) ? (int) $level['id'] : null,
                'name' => $level['name'],
                'slug' => $level['slug'],
                'weight' => $this->round($levelWeightValue),
                'score' => $levelScore,
                'categories' => $categoryResults,
            ];
            $overallWeighted += $levelScore * $levelWeightValue;
            $overallWeight += $levelWeightValue;
        }

        return [
            'overall' => $overallWeight > 0 ? $this->round($overallWeighted / $overallWeight) : null,
            'levels' => $levelResults,
        ];
    }

    /**
     * @return array{overall: float|null, levels: list<array<string, mixed>>}
     */
    public function scoreAssessment(ComicAssessment $assessment): array
    {
        $assessment->loadMissing('responses');
        $responses = $assessment->responses->keyBy('comic_question_id');

        $levels = ComicLevel::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->with(['categories' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->with(['questions' => function ($query) {
                        $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
                    }]);
            }])
            ->get();

        $payload = $levels->map(function (ComicLevel $level) use ($responses) {
            return [
                'id' => $level->id,
                'name' => $level->name,
                'slug' => $level->slug,
                'weight' => $level->weight,
                'categories' => $level->categories->map(function ($category) use ($responses) {
                    return [
                        'id' => $category->id,
                        'name' => $category->name,
                        'slug' => $category->slug,
                        'weight' => $category->weight,
                        'questions' => $category->questions->map(function ($question) use ($responses) {
                            $response = $responses->get($question->id);

                            return [
                                'id' => $question->id,
                                'prompt' => $question->prompt,
                                'weight' => $question->weight,
                                'score' => $response?->score,
                            ];
                        })->all(),
                    ];
                })->all(),
            ];
        })->all();

        return $this->aggregate($payload);
    }

    private function round(float $value): float
    {
        return round($value, 2);
    }
}

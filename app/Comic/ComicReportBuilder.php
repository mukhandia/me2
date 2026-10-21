<?php

namespace App\Comic;

use App\Enums\ComicRecommendationKind;
use App\Infrastructure\InfraGuidanceLibrary;
use App\Models\ComicAssessment;
use App\Models\ComicCategory;
use App\Models\ComicRecommendationRule;
use App\Models\ComicScaleOption;
use App\Models\ComicThreshold;

class ComicReportBuilder
{
    public function __construct(private ComicScorer $scorer) {}

    /**
     * @param  array{overall: float|null, levels: list<array<string, mixed>>}  $scorecard
     * @param  list<array<string, mixed>>  $thresholds
     * @param  list<array<string, mixed>>  $rules
     * @param  list<array<string, mixed>>  $scale
     * @return array<string, mixed>
     */
    public function compose(array $scorecard, array $thresholds, array $rules, array $scale = []): array
    {
        $strengths = [];
        $gaps = [];
        $priorities = [];
        $strengthRule = $this->threshold($thresholds, 'strength');
        $gapRule = $this->threshold($thresholds, 'gap');
        $priorityRule = $this->threshold($thresholds, 'priority');

        foreach ($scorecard['levels'] as $level) {
            foreach ($level['categories'] as $category) {
                $entry = $this->categoryEntry($level, $category);
                $score = (float) $category['score'];

                if ($this->meets($strengthRule, $score)) {
                    $strengths[] = $entry;
                }
                if ($this->meets($gapRule, $score)) {
                    $gaps[] = $entry;
                }
                if ($this->meets($priorityRule, $score)) {
                    $priorities[] = $entry;
                }
            }
        }

        usort($strengths, fn (array $a, array $b) => $b['score'] <=> $a['score']);
        usort($gaps, fn (array $a, array $b) => $a['score'] <=> $b['score']);
        usort($priorities, fn (array $a, array $b) => $a['score'] <=> $b['score']);

        $scaleValues = array_map(fn (array $option) => (float) $option['value'], $scale);

        return [
            'overall' => $scorecard['overall'],
            'max_scale' => $scaleValues === [] ? 5.0 : max($scaleValues),
            'levels' => $scorecard['levels'],
            'strengths' => $strengths,
            'gaps' => $gaps,
            'priorities' => $priorities,
            'interventions' => $this->collect($scorecard, $rules, ComicRecommendationKind::Intervention->value),
            'training' => $this->collect($scorecard, $rules, ComicRecommendationKind::Training->value),
            'infrastructure' => $this->collect($scorecard, $rules, ComicRecommendationKind::Infrastructure->value),
            'next_steps' => $this->collect($scorecard, $rules, ComicRecommendationKind::NextStep->value),
            'technology_readiness' => $this->technologyReadiness($scorecard, $rules, $scale),
            'thresholds' => array_values($thresholds),
            'scale' => array_values($scale),
            'generated_at' => date(DATE_ATOM),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function forAssessment(ComicAssessment $assessment): array
    {
        $scorecard = $this->scorer->scoreAssessment($assessment);
        $thresholds = ComicThreshold::query()->get()->map(fn (ComicThreshold $threshold) => [
            'key' => $threshold->key->value,
            'label' => $threshold->label,
            'comparison' => $threshold->comparison->value,
            'score' => (float) $threshold->score,
            'description' => $threshold->description,
        ])->all();
        $rules = ComicRecommendationRule::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (ComicRecommendationRule $rule) => [
                'id' => $rule->id,
                'category_id' => $rule->comic_category_id,
                'level_id' => $rule->comic_level_id,
                'kind' => $rule->kind->value,
                'min_score' => (float) $rule->min_score,
                'max_score' => (float) $rule->max_score,
                'title' => $rule->title,
                'body' => $rule->body,
                'participation' => $rule->participation,
                'sort_order' => $rule->sort_order,
                'is_active' => $rule->is_active,
            ])->all();
        $scale = ComicScaleOption::query()->orderBy('sort_order')->orderBy('value')->get()->map(fn (ComicScaleOption $option) => [
            'value' => (float) $option->value,
            'label' => $option->label,
            'description' => $option->description,
        ])->all();

        $categoryFlags = ComicCategory::query()
            ->where('is_technology_readiness', true)
            ->orderBy('sort_order')
            ->pluck('id')
            ->all();
        $report = $this->compose($scorecard, $thresholds, $rules, $scale);
        $report['technology_readiness'] = $this->technologyReadiness($scorecard, $rules, $scale, $categoryFlags);

        return app(InfraGuidanceLibrary::class)->attachToReport($report);
    }

    /**
     * @param  array<string, mixed>  $level
     * @param  array<string, mixed>  $category
     * @return array<string, mixed>
     */
    private function categoryEntry(array $level, array $category): array
    {
        return [
            'category_id' => $category['id'],
            'category' => $category['name'],
            'slug' => $category['slug'],
            'level_id' => $level['id'],
            'level' => $level['name'],
            'level_slug' => $level['slug'],
            'score' => $category['score'],
        ];
    }

    /**
     * @param  array<string, mixed>|null  $threshold
     */
    private function meets(?array $threshold, float $score): bool
    {
        if ($threshold === null) {
            return false;
        }

        $comparison = (string) $threshold['comparison'];
        $cutoff = (float) $threshold['score'];

        return match ($comparison) {
            'gte' => $score >= $cutoff,
            'lte' => $score <= $cutoff,
            default => false,
        };
    }

    /**
     * @param  list<array<string, mixed>>  $thresholds
     * @return array<string, mixed>|null
     */
    private function threshold(array $thresholds, string $key): ?array
    {
        foreach ($thresholds as $threshold) {
            if (($threshold['key'] ?? null) === $key) {
                return $threshold;
            }
        }

        return null;
    }

    /**
     * @param  array{overall: float|null, levels: list<array<string, mixed>>}  $scorecard
     * @param  list<array<string, mixed>>  $rules
     * @return list<array<string, mixed>>
     */
    private function collect(array $scorecard, array $rules, string $kind): array
    {
        $items = [];

        foreach ($scorecard['levels'] as $level) {
            foreach ($level['categories'] as $category) {
                foreach ($rules as $rule) {
                    if (($rule['kind'] ?? null) !== $kind || ($rule['category_id'] ?? null) === null) {
                        continue;
                    }
                    if (! $this->ruleMatches($rule, (int) $category['id'], (int) $level['id'], (float) $category['score'])) {
                        continue;
                    }
                    $items[] = $this->presentRule($rule, $category, $level, (float) $category['score']);
                }
            }

            foreach ($rules as $rule) {
                if (($rule['kind'] ?? null) !== $kind || ($rule['category_id'] ?? null) !== null) {
                    continue;
                }
                if (($rule['level_id'] ?? null) === null || (int) $rule['level_id'] !== (int) $level['id']) {
                    continue;
                }
                if (! $this->inRange((float) $level['score'], $rule) || ! $this->active($rule)) {
                    continue;
                }
                $items[] = $this->presentRule($rule, null, $level, (float) $level['score']);
            }
        }

        if ($scorecard['overall'] !== null) {
            foreach ($rules as $rule) {
                if (($rule['kind'] ?? null) !== $kind) {
                    continue;
                }
                if (($rule['category_id'] ?? null) !== null || ($rule['level_id'] ?? null) !== null) {
                    continue;
                }
                if (! $this->inRange((float) $scorecard['overall'], $rule) || ! $this->active($rule)) {
                    continue;
                }
                $items[] = $this->presentRule($rule, null, null, (float) $scorecard['overall']);
            }
        }

        usort($items, fn (array $a, array $b) => [$a['sort_order'], $a['title']] <=> [$b['sort_order'], $b['title']]);

        return $items;
    }

    /**
     * @param  array{overall: float|null, levels: list<array<string, mixed>>}  $scorecard
     * @param  list<array<string, mixed>>  $rules
     * @param  list<array<string, mixed>>  $scale
     * @param  list<int>|null  $flaggedCategoryIds
     * @return array<string, mixed>
     */
    private function technologyReadiness(array $scorecard, array $rules, array $scale, ?array $flaggedCategoryIds = null): array
    {
        $flaggedCategoryIds ??= [];
        $match = null;

        foreach ($scorecard['levels'] as $level) {
            foreach ($level['categories'] as $category) {
                $flagged = in_array((int) $category['id'], $flaggedCategoryIds, true)
                    || ($category['slug'] ?? null) === 'technology-readiness';
                if ($flagged) {
                    $match = ['category' => $category, 'level' => $level];
                    break 2;
                }
            }
        }

        if ($match === null) {
            return [
                'score' => null,
                'source' => null,
                'category' => null,
                'level' => null,
                'band' => null,
                'narratives' => [],
            ];
        }

        $score = (float) $match['category']['score'];
        $narratives = [];
        foreach ($rules as $rule) {
            if (($rule['kind'] ?? null) !== ComicRecommendationKind::TechnologyReadiness->value) {
                continue;
            }
            if (! $this->ruleMatches($rule, (int) $match['category']['id'], (int) $match['level']['id'], $score)) {
                continue;
            }
            $narratives[] = $this->presentRule($rule, $match['category'], $match['level'], $score);
        }

        return [
            'score' => $score,
            'source' => 'category',
            'category' => $match['category']['name'],
            'level' => $match['level']['name'],
            'band' => $this->scaleLabel($scale, $score),
            'narratives' => $narratives,
        ];
    }

    /**
     * @param  array<string, mixed>  $rule
     */
    private function ruleMatches(array $rule, int $categoryId, int $levelId, float $score): bool
    {
        if (! $this->active($rule) || ! $this->inRange($score, $rule)) {
            return false;
        }

        $ruleCategory = $rule['category_id'] ?? null;
        $ruleLevel = $rule['level_id'] ?? null;

        if ($ruleCategory !== null) {
            return (int) $ruleCategory === $categoryId;
        }

        if ($ruleLevel !== null) {
            return (int) $ruleLevel === $levelId;
        }

        return true;
    }

    /**
     * @param  array<string, mixed>  $rule
     */
    private function active(array $rule): bool
    {
        return (bool) ($rule['is_active'] ?? true);
    }

    /**
     * @param  array<string, mixed>  $rule
     */
    private function inRange(float $score, array $rule): bool
    {
        return $score >= (float) $rule['min_score'] && $score <= (float) $rule['max_score'];
    }

    /**
     * @param  array<string, mixed>  $rule
     * @param  array<string, mixed>|null  $category
     * @param  array<string, mixed>|null  $level
     * @return array<string, mixed>
     */
    private function presentRule(array $rule, ?array $category, ?array $level, float $score): array
    {
        return [
            'title' => $rule['title'],
            'body' => $rule['body'],
            'participation' => $rule['participation'],
            'kind' => $rule['kind'],
            'category' => $category['name'] ?? null,
            'category_slug' => $category['slug'] ?? null,
            'level' => $level['name'] ?? null,
            'score' => $score,
            'sort_order' => (int) ($rule['sort_order'] ?? 0),
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $scale
     */
    private function scaleLabel(array $scale, float $score): ?string
    {
        $closest = null;
        $distance = null;

        foreach ($scale as $option) {
            $value = (float) $option['value'];
            $gap = abs($value - $score);
            if ($distance === null || $gap < $distance || ($gap === $distance && $value > (float) $closest['value'])) {
                $distance = $gap;
                $closest = $option;
            }
        }

        return $closest['label'] ?? null;
    }
}

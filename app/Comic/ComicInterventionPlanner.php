<?php

namespace App\Comic;

use App\Enums\ComicInterventionStatus;
use App\Models\ComicAssessment;
use App\Models\ComicIntervention;
use App\Models\ComicInterventionRule;
use Illuminate\Support\Collection;

class ComicInterventionPlanner
{
    /**
     * Create the plan once for a completed assessment. Later admin edits to
     * the plan are kept until an administrator rebuilds it.
     *
     * @return Collection<int, ComicIntervention>
     */
    public function plan(ComicAssessment $assessment): Collection
    {
        $existing = ComicIntervention::query()
            ->where('comic_assessment_id', $assessment->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($existing->isNotEmpty()) {
            return $existing;
        }

        return $this->createFromReport($assessment);
    }

    /**
     * @return Collection<int, ComicIntervention>
     */
    public function rebuild(ComicAssessment $assessment): Collection
    {
        ComicIntervention::query()->where('comic_assessment_id', $assessment->id)->delete();

        return $this->createFromReport($assessment);
    }

    /**
     * @return Collection<int, ComicIntervention>
     */
    private function createFromReport(ComicAssessment $assessment): Collection
    {
        $report = $assessment->report ?? [];
        $items = $this->items($report);
        $rules = ComicInterventionRule::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $created = collect();

        foreach ($items as $index => $item) {
            $rule = $this->ruleFor($rules, $item);

            if ($rule === null) {
                continue;
            }

            $created->push(ComicIntervention::query()->create([
                'church_id' => $assessment->church_id,
                'comic_assessment_id' => $assessment->id,
                'comic_intervention_rule_id' => $rule->id,
                'comic_category_id' => $item['category_id'],
                'name' => $item['category'],
                'problem' => $this->fill($rule->problem, $item),
                'objective' => $this->fill($rule->objective, $item),
                'recommended_action' => $this->fill($rule->recommended_action, $item),
                'responsible' => $this->fill($rule->responsible, $item),
                'required_resources' => $this->fill($rule->required_resources, $item),
                'estimated_duration' => $rule->estimated_duration,
                'priority_level' => $item['source'] === 'priority' ? 'High' : $rule->priority_level,
                'target_outcome' => $this->fill($rule->target_outcome, $item),
                'status' => ComicInterventionStatus::NotStarted,
                'review_date' => now()->addDays((int) $rule->review_after_days)->toDateString(),
                'sort_order' => $index + 1,
            ]));
        }

        return $created;
    }

    /**
     * Priorities win when a category is both a gap and a priority.
     *
     * @param  array<string, mixed>  $report
     * @return list<array{category_id: int, category: string, level_id: int, level: string, score: float, source: string}>
     */
    private function items(array $report): array
    {
        $items = [];

        foreach ($report['priorities'] ?? [] as $entry) {
            $items[(int) $entry['category_id']] = $this->entry($entry, 'priority');
        }

        foreach ($report['gaps'] ?? [] as $entry) {
            $id = (int) $entry['category_id'];

            if (! isset($items[$id])) {
                $items[$id] = $this->entry($entry, 'gap');
            }
        }

        return array_values($items);
    }

    /**
     * @param  array<string, mixed>  $entry
     * @return array{category_id: int, category: string, level_id: int, level: string, score: float, source: string}
     */
    private function entry(array $entry, string $source): array
    {
        return [
            'category_id' => (int) $entry['category_id'],
            'category' => (string) $entry['category'],
            'level_id' => (int) $entry['level_id'],
            'level' => (string) ($entry['level'] ?? ''),
            'score' => (float) $entry['score'],
            'source' => $source,
        ];
    }

    /**
     * @param  Collection<int, ComicInterventionRule>  $rules
     * @param  array{category_id: int, category: string, level_id: int, level: string, score: float, source: string}  $item
     */
    private function ruleFor(Collection $rules, array $item): ?ComicInterventionRule
    {
        $matches = $rules->filter(fn (ComicInterventionRule $rule) => $rule->matches($item));
        $specific = $matches->first(fn (ComicInterventionRule $rule) => $rule->comic_category_id !== null);

        return $specific ?? $matches->first();
    }

    /**
     * @param  array{category: string, level: string, score: float}  $item
     */
    private function fill(string $template, array $item): string
    {
        return strtr($template, [
            '{category}' => $item['category'],
            '{level}' => $item['level'],
            '{score}' => number_format($item['score'], 2),
        ]);
    }
}

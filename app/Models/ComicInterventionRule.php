<?php

namespace App\Models;

use App\Enums\ComicInterventionSource;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'code',
    'source',
    'comic_category_id',
    'comic_level_id',
    'min_score',
    'max_score',
    'problem',
    'objective',
    'recommended_action',
    'responsible',
    'required_resources',
    'estimated_duration',
    'priority_level',
    'target_outcome',
    'review_after_days',
    'sort_order',
    'is_active',
])]
class ComicInterventionRule extends Model
{
    protected $attributes = [
        'source' => 'both',
        'priority_level' => 'High',
        'review_after_days' => 90,
        'sort_order' => 0,
        'is_active' => true,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'source' => ComicInterventionSource::class,
            'min_score' => 'decimal:2',
            'max_score' => 'decimal:2',
            'review_after_days' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ComicCategory::class, 'comic_category_id');
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(ComicLevel::class, 'comic_level_id');
    }

    /**
     * @param  array{category_id: int, level_id: int, score: float, source: string}  $item
     */
    public function matches(array $item): bool
    {
        if (! $this->is_active || ! $this->source->matches($item['source'])) {
            return false;
        }

        if ($this->comic_category_id !== null && (int) $this->comic_category_id !== (int) $item['category_id']) {
            return false;
        }

        if ($this->comic_level_id !== null && (int) $this->comic_level_id !== (int) $item['level_id']) {
            return false;
        }

        $score = (float) $item['score'];

        if ($this->min_score !== null && $score < (float) $this->min_score) {
            return false;
        }

        if ($this->max_score !== null && $score > (float) $this->max_score) {
            return false;
        }

        return true;
    }
}

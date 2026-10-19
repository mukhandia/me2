<?php

namespace App\Models;

use App\Enums\ComicRecommendationKind;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'code',
    'comic_category_id',
    'comic_level_id',
    'kind',
    'min_score',
    'max_score',
    'title',
    'body',
    'participation',
    'sort_order',
    'is_active',
])]
class ComicRecommendationRule extends Model
{
    protected $attributes = [
        'sort_order' => 0,
        'is_active' => true,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kind' => ComicRecommendationKind::class,
            'min_score' => 'decimal:2',
            'max_score' => 'decimal:2',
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
}

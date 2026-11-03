<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'comic_level_id',
    'name',
    'slug',
    'description',
    'weight',
    'sort_order',
    'is_active',
    'is_technology_readiness',
])]
class ComicCategory extends Model
{
    protected $attributes = [
        'weight' => 1,
        'sort_order' => 0,
        'is_active' => true,
        'is_technology_readiness' => false,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'weight' => 'decimal:2',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
            'is_technology_readiness' => 'boolean',
        ];
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(ComicLevel::class, 'comic_level_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(ComicQuestion::class)->orderBy('sort_order')->orderBy('id');
    }

    public function recommendationRules(): HasMany
    {
        return $this->hasMany(ComicRecommendationRule::class);
    }
}

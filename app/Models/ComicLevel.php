<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'description', 'weight', 'sort_order', 'is_active'])]
class ComicLevel extends Model
{
    protected $attributes = [
        'weight' => 1,
        'sort_order' => 0,
        'is_active' => true,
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
        ];
    }

    public function categories(): HasMany
    {
        return $this->hasMany(ComicCategory::class)->orderBy('sort_order')->orderBy('id');
    }

    public function recommendationRules(): HasMany
    {
        return $this->hasMany(ComicRecommendationRule::class);
    }
}

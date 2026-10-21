<?php

namespace App\Infrastructure;

use App\Models\ComicInfraArea;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'comic_infra_area_id',
    'purpose',
    'checklist',
    'use_cases',
    'equipment',
    'skills',
    'pathway',
    'match_slugs',
    'is_active',
])]
class InfraGuidance extends Model
{
    protected $table = 'infra_guidance';

    protected $attributes = [
        'is_active' => true,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'checklist' => 'array',
            'use_cases' => 'array',
            'equipment' => 'array',
            'skills' => 'array',
            'pathway' => 'array',
            'match_slugs' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(ComicInfraArea::class, 'comic_infra_area_id');
    }

    public function partners(): HasMany
    {
        return $this->hasMany(InfraGuidePartner::class);
    }
}

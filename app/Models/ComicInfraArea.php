<?php

namespace App\Models;

use App\Infrastructure\InfraGuidance;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['name', 'slug', 'description', 'sort_order', 'is_active'])]
class ComicInfraArea extends Model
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
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(ComicInfraRating::class);
    }

    public function guidance(): HasOne
    {
        return $this->hasOne(InfraGuidance::class);
    }
}

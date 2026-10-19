<?php

namespace App\Geography\Models;

use App\Geography\Models\Concerns\Activates;
use Database\Factories\Geography\RegionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['country_id', 'name', 'code', 'is_active'])]
class Region extends Model
{
    /** @use HasFactory<RegionFactory> */
    use Activates, HasFactory;

    protected $attributes = [
        'is_active' => true,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function newFactory(): RegionFactory
    {
        return RegionFactory::new();
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function counties(): HasMany
    {
        return $this->hasMany(County::class);
    }

    public function hubs(): HasMany
    {
        return $this->hasMany(Hub::class);
    }

    public function placements(): HasMany
    {
        return $this->hasMany(ChurchPlacement::class);
    }

    /**
     * @param  Builder<Region>  $query
     * @return Builder<Region>
     */
    public function scopeInCountry(Builder $query, Country|int $country): Builder
    {
        $countryId = $country instanceof Country ? $country->id : $country;

        return $query->where('country_id', $countryId);
    }
}

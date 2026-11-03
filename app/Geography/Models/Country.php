<?php

namespace App\Geography\Models;

use App\Geography\Models\Concerns\Activates;
use Database\Factories\Geography\CountryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'iso_code', 'is_active'])]
class Country extends Model
{
    /** @use HasFactory<CountryFactory> */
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

    protected static function newFactory(): CountryFactory
    {
        return CountryFactory::new();
    }

    public function counties(): HasMany
    {
        return $this->hasMany(County::class);
    }

    public function regions(): HasMany
    {
        return $this->hasMany(Region::class);
    }

    public function hubs(): HasMany
    {
        return $this->hasMany(Hub::class);
    }

    public function placements(): HasMany
    {
        return $this->hasMany(ChurchPlacement::class);
    }
}

<?php

namespace App\Geography\Models;

use App\Geography\Models\Concerns\Activates;
use Database\Factories\Geography\CountyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['country_id', 'region_id', 'name', 'code', 'is_active'])]
class County extends Model
{
    /** @use HasFactory<CountyFactory> */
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

    protected static function newFactory(): CountyFactory
    {
        return CountyFactory::new();
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function placements(): HasMany
    {
        return $this->hasMany(ChurchPlacement::class);
    }
}

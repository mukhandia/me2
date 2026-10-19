<?php

namespace App\Geography\Models;

use App\Geography\Models\Concerns\Activates;
use Database\Factories\Geography\DenominationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'is_active'])]
class Denomination extends Model
{
    /** @use HasFactory<DenominationFactory> */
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

    protected static function newFactory(): DenominationFactory
    {
        return DenominationFactory::new();
    }

    public function placements(): HasMany
    {
        return $this->hasMany(ChurchPlacement::class);
    }
}

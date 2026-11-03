<?php

namespace App\Acceleration;

use Database\Factories\Acceleration\AccelerationCategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['name', 'slug', 'summary', 'position', 'is_active'])]
class AccelerationCategory extends Model
{
    /** @use HasFactory<AccelerationCategoryFactory> */
    use HasFactory;

    protected $attributes = [
        'position' => 0,
        'is_active' => true,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function newFactory(): AccelerationCategoryFactory
    {
        return AccelerationCategoryFactory::new();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function technologies(): HasMany
    {
        return $this->hasMany(AccelerationTechnology::class)->orderBy('position')->orderBy('name');
    }

    /**
     * @param  Builder<AccelerationCategory>  $query
     * @return Builder<AccelerationCategory>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'technology';
        $slug = $base;
        $suffix = 2;

        while (static::query()
            ->when($ignoreId, fn (Builder $query) => $query->whereKeyNot($ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}

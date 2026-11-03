<?php

namespace App\Acceleration;

use Database\Factories\Acceleration\AccelerationTechnologyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'acceleration_category_id',
    'name',
    'slug',
    'summary',
    'body',
    'applications',
    'position',
    'is_published',
])]
class AccelerationTechnology extends Model
{
    /** @use HasFactory<AccelerationTechnologyFactory> */
    use HasFactory;

    protected $attributes = [
        'position' => 0,
        'is_published' => false,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'applications' => 'array',
            'position' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    protected static function newFactory(): AccelerationTechnologyFactory
    {
        return AccelerationTechnologyFactory::new();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(AccelerationCategory::class, 'acceleration_category_id');
    }

    /**
     * @param  Builder<AccelerationTechnology>  $query
     * @return Builder<AccelerationTechnology>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'guidance';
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

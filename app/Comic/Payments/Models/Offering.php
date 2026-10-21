<?php

namespace App\Comic\Payments\Models;

use App\Comic\Payments\OfferingKind;
use App\Models\Learning\Course;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'slug',
    'kind',
    'name',
    'summary',
    'currency',
    'price_amount',
    'price_set',
    'seats',
    'course_id',
    'is_active',
    'sort_order',
])]
class Offering extends Model
{
    protected $table = 'comic_offerings';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kind' => OfferingKind::class,
            'price_set' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function purchasable(): bool
    {
        return $this->is_active
            && $this->kind->transactional()
            && $this->price_set
            && $this->price_amount > 0;
    }

    public function priceLabel(): string
    {
        if (! $this->price_set || $this->price_amount < 1) {
            return __('Price not set');
        }

        return $this->currency.' '.number_format($this->price_amount);
    }
}

<?php

namespace App\Mentorship\Models;

use App\Geography\Models\Region;
use App\Models\User;
use Database\Factories\Mentorship\ExpertProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'region_id', 'support_capacity', 'availability', 'is_approved', 'bio'])]
class ExpertProfile extends Model
{
    /** @use HasFactory<ExpertProfileFactory> */
    use HasFactory;

    protected $attributes = [
        'availability' => 'available',
        'is_approved' => false,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
        ];
    }

    protected static function newFactory(): ExpertProfileFactory
    {
        return ExpertProfileFactory::new();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function expertises(): HasMany
    {
        return $this->hasMany(ExpertExpertise::class)->orderBy('position');
    }

    public function capacityLabel(): string
    {
        return __(config('mentorship.capacities.'.$this->support_capacity, $this->support_capacity));
    }

    /**
     * Approved directory entries. CoMiC role checks happen when the profile
     * is saved; matching uses expertise, region, and availability.
     *
     * @param  Builder<ExpertProfile>  $query
     * @return Builder<ExpertProfile>
     */
    public function scopeApprovedSupport(Builder $query): Builder
    {
        return $query->where('is_approved', true);
    }
}

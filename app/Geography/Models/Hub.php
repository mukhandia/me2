<?php

namespace App\Geography\Models;

use App\Models\Church;
use App\Models\User;
use App\Resources\Models\LibraryResource;
use Database\Factories\Geography\HubFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection as SupportCollection;

/**
 * Regional learning hub and organisation hub.
 *
 * Other modules scope through region() and this table (`hubs`):
 * - region_id and country_id place the hub in the configurable geography
 * - churches() are the participating churches
 * - coordinator() is the hub coordinator user
 * - trainers() are users assigned to train in the hub
 *
 * Communication projects stay in the projects module. Set
 * config('geography.communication_project_model') to a model that stores hub_id.
 */
#[Fillable([
    'country_id',
    'region_id',
    'coordinator_user_id',
    'name',
    'slug',
    'description',
    'is_active',
])]
class Hub extends Model
{
    /** @use HasFactory<HubFactory> */
    use HasFactory;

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

    protected static function newFactory(): HubFactory
    {
        return HubFactory::new();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function coordinator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'coordinator_user_id');
    }

    public function churches(): BelongsToMany
    {
        return $this->belongsToMany(Church::class, 'hub_church')->withTimestamps();
    }

    public function trainers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'hub_trainer')->withTimestamps();
    }

    public function libraryResources(): BelongsToMany
    {
        return $this->belongsToMany(LibraryResource::class, 'hub_library_resource')->withTimestamps();
    }

    public function programmes(): HasMany
    {
        return $this->hasMany(HubProgramme::class);
    }

    public function upcomingProgrammes(): HasMany
    {
        return $this->programmes()->where('status', 'upcoming')->orderBy('starts_on');
    }

    public function calendarEntries(): HasMany
    {
        return $this->hasMany(HubCalendarEntry::class)->orderBy('starts_at');
    }

    public function events(): HasMany
    {
        return $this->hasMany(HubEvent::class)->orderBy('starts_at');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(HubReport::class)->latest();
    }

    /**
     * Projects recorded against this hub by the communication projects module.
     *
     * @return SupportCollection<int, Model>
     */
    public function linkedCommunicationProjects(): SupportCollection
    {
        $model = config('geography.communication_project_model');

        if (! is_string($model) || $model === '' || ! class_exists($model) || ! is_subclass_of($model, Model::class)) {
            return new Collection;
        }

        return $model::query()->where('hub_id', $this->id)->orderBy('id')->get();
    }

    /**
     * @param  Builder<Hub>  $query
     * @return Builder<Hub>
     */
    public function scopeInRegion(Builder $query, Region|int $region): Builder
    {
        $regionId = $region instanceof Region ? $region->id : $region;

        return $query->where($this->getTable().'.region_id', $regionId);
    }

    /**
     * @param  Builder<Hub>  $query
     * @return Builder<Hub>
     */
    public function scopeInCountry(Builder $query, Country|int $country): Builder
    {
        $countryId = $country instanceof Country ? $country->id : $country;

        return $query->where($this->getTable().'.country_id', $countryId);
    }

    /**
     * @param  Builder<Hub>  $query
     * @return Builder<Hub>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where($this->getTable().'.is_active', true);
    }
}

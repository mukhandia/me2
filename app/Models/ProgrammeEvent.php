<?php

namespace App\Models;

use App\Enums\Events\CalendarLayer;
use App\Enums\Events\ProgrammeEventStatus;
use App\Enums\Events\ProgrammeEventType;
use App\Geography\Models\Hub;
use App\Geography\Models\HubCalendarEntry;
use App\Geography\Models\HubEvent;
use App\Models\Learning\Course;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'type',
    'title',
    'slug',
    'summary',
    'description',
    'starts_at',
    'ends_at',
    'location',
    'hub_id',
    'course_id',
    'hub_event_id',
    'hub_calendar_entry_id',
    'status',
    'created_by',
    'layer',
    'church_id',
    'is_public',
])]
class ProgrammeEvent extends Model
{
    protected $table = 'programme_events';

    protected $attributes = [
        'layer' => 'comic',
        'is_public' => true,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => ProgrammeEventType::class,
            'status' => ProgrammeEventStatus::class,
            'layer' => CalendarLayer::class,
            'is_public' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function hub(): BelongsTo
    {
        return $this->belongsTo(Hub::class);
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function hubEvent(): BelongsTo
    {
        return $this->belongsTo(HubEvent::class);
    }

    public function hubCalendarEntry(): BelongsTo
    {
        return $this->belongsTo(HubCalendarEntry::class, 'hub_calendar_entry_id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(ProgrammeEventRegistration::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', ProgrammeEventStatus::Published);
    }

    public function subjectKey(): string
    {
        return 'programme:'.$this->id;
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'event';
        $slug = $base;
        $suffix = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn (Builder $query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    /**
     * Keep agent C's hub event row in step with this calendar item.
     */
    public function syncHubEvent(): void
    {
        if ($this->hub_id === null) {
            return;
        }

        $payload = [
            'hub_id' => $this->hub_id,
            'title' => $this->title,
            'description' => $this->description,
            'starts_at' => $this->starts_at,
            'ends_at' => $this->ends_at,
            'location' => $this->location,
        ];

        if ($this->hub_event_id) {
            HubEvent::query()->whereKey($this->hub_event_id)->update($payload);

            return;
        }

        $hubEvent = HubEvent::query()->create($payload);
        $this->hub_event_id = $hubEvent->id;
        $this->save();
    }
}

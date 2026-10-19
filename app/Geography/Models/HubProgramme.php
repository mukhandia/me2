<?php

namespace App\Geography\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['hub_id', 'title', 'description', 'starts_on', 'ends_on', 'status'])]
class HubProgramme extends Model
{
    protected $attributes = [
        'status' => 'upcoming',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
        ];
    }

    public function hub(): BelongsTo
    {
        return $this->belongsTo(Hub::class);
    }

    public function calendarEntries(): HasMany
    {
        return $this->hasMany(HubCalendarEntry::class);
    }
}

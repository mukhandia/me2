<?php

namespace App\Models;

use App\Geography\Models\HubCalendarEntry;
use App\Geography\Models\HubEvent;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'subject_key',
    'programme_event_id',
    'hub_event_id',
    'hub_calendar_entry_id',
    'church_id',
])]
class ProgrammeEventRegistration extends Model
{
    protected $table = 'programme_event_registrations';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function programmeEvent(): BelongsTo
    {
        return $this->belongsTo(ProgrammeEvent::class);
    }

    public function hubEvent(): BelongsTo
    {
        return $this->belongsTo(HubEvent::class);
    }

    public function hubCalendarEntry(): BelongsTo
    {
        return $this->belongsTo(HubCalendarEntry::class, 'hub_calendar_entry_id');
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }
}

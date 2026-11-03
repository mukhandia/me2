<?php

namespace App\Geography\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['hub_id', 'hub_programme_id', 'title', 'starts_at', 'ends_at', 'location', 'notes'])]
class HubCalendarEntry extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function hub(): BelongsTo
    {
        return $this->belongsTo(Hub::class);
    }

    public function programme(): BelongsTo
    {
        return $this->belongsTo(HubProgramme::class, 'hub_programme_id');
    }
}

<?php

namespace App\Models\Crisis;

use App\Models\User;
use Database\Factories\Crisis\CrisisIncidentLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['crisis_incident_id', 'user_id', 'entry'])]
class CrisisIncidentLog extends Model
{
    /** @use HasFactory<CrisisIncidentLogFactory> */
    use HasFactory;

    public function incident(): BelongsTo
    {
        return $this->belongsTo(CrisisIncident::class, 'crisis_incident_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

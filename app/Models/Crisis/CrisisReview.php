<?php

namespace App\Models\Crisis;

use App\Models\User;
use Database\Factories\Crisis\CrisisReviewFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'crisis_incident_id',
    'conducted_by',
    'conducted_at',
    'summary',
    'what_worked',
    'what_to_improve',
    'follow_up_actions',
])]
class CrisisReview extends Model
{
    /** @use HasFactory<CrisisReviewFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'conducted_at' => 'datetime',
        ];
    }

    public function incident(): BelongsTo
    {
        return $this->belongsTo(CrisisIncident::class, 'crisis_incident_id');
    }

    public function conductor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'conducted_by');
    }
}

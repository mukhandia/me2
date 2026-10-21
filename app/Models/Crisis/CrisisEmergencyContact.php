<?php

namespace App\Models\Crisis;

use App\Models\Church;
use App\Models\Communication\Concerns\ScopesCommunication;
use Database\Factories\Crisis\CrisisEmergencyContactFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'church_id',
    'hub_id',
    'crisis_plan_id',
    'name',
    'role',
    'organization',
    'phone',
    'email',
    'availability',
    'priority',
    'notes',
])]
class CrisisEmergencyContact extends Model
{
    /** @use HasFactory<CrisisEmergencyContactFactory> */
    use HasFactory, ScopesCommunication;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'phone' => 'encrypted',
            'priority' => 'integer',
        ];
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(CrisisPlan::class, 'crisis_plan_id');
    }
}

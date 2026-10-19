<?php

namespace App\Models\Crisis;

use App\Models\Church;
use App\Models\Communication\Concerns\ScopesCommunication;
use App\Models\User;
use Database\Factories\Crisis\CrisisApprovalStepFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'church_id',
    'hub_id',
    'crisis_plan_id',
    'level',
    'title',
    'user_id',
    'responsibility',
])]
class CrisisApprovalStep extends Model
{
    /** @use HasFactory<CrisisApprovalStepFactory> */
    use HasFactory, ScopesCommunication;

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(CrisisPlan::class, 'crisis_plan_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

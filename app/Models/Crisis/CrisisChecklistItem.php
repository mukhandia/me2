<?php

namespace App\Models\Crisis;

use App\Models\User;
use Database\Factories\Crisis\CrisisChecklistItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'crisis_plan_id',
    'label',
    'details',
    'is_complete',
    'completed_by',
    'completed_at',
    'sort_order',
])]
class CrisisChecklistItem extends Model
{
    /** @use HasFactory<CrisisChecklistItemFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_complete' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(CrisisPlan::class, 'crisis_plan_id');
    }

    public function completedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by');
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\CounsellingRecordFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'child_id',
    'recorded_by',
    'session_date',
    'counsellor',
    'status',
    'notes',
    'follow_up',
    'follow_up_date',
    'term_label',
])]
class CounsellingRecord extends Model
{
    /** @use HasFactory<CounsellingRecordFactory> */
    use Auditable, HasFactory, SoftDeletes;

    public const STATUSES = ['scheduled', 'completed', 'on_track', 'needs_attention', 'cancelled'];

    protected $attributes = [
        'status' => 'completed',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'session_date' => 'date',
            'follow_up_date' => 'date',
        ];
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}

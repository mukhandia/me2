<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\SchoolFeeSupportFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'child_id',
    'recorded_by',
    'amount',
    'currency',
    'status',
    'term_label',
    'paid_at',
    'notes',
])]
class SchoolFeeSupport extends Model
{
    /** @use HasFactory<SchoolFeeSupportFactory> */
    use Auditable, HasFactory, SoftDeletes;

    public const STATUSES = ['pending', 'partial', 'paid', 'overdue', 'waived'];

    protected $attributes = [
        'currency' => 'KES',
        'status' => 'pending',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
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

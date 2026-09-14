<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\WelfareSupportRecordFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'child_id',
    'recorded_by',
    'recorded_on',
    'category',
    'status',
    'notes',
    'term_label',
])]
class WelfareSupportRecord extends Model
{
    /** @use HasFactory<WelfareSupportRecordFactory> */
    use Auditable, HasFactory, SoftDeletes;

    public const CATEGORIES = ['food', 'clothing', 'housing', 'transport', 'psychosocial', 'other'];

    public const STATUSES = ['open', 'in_progress', 'stable', 'needs_attention', 'closed'];

    protected $attributes = [
        'status' => 'open',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'recorded_on' => 'date',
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

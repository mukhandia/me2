<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'user_id',
    'business_name',
    'sector',
    'cohort',
    'stage',
    'location',
    'progress_percent',
    'notes',
])]
class EntrepreneurshipParticipant extends Model
{
    use Auditable, SoftDeletes;

    protected $attributes = [
        'stage' => 'enrolled',
        'progress_percent' => 0,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

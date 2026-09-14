<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'child_id',
    'from_status',
    'to_status',
    'actor_user_id',
    'notes',
    'rejection_reason',
])]
class ChildStatusTransition extends Model
{
    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }
}

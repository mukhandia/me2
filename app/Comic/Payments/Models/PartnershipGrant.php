<?php

namespace App\Comic\Payments\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'offering_id',
    'partner_name',
    'title',
    'notes',
    'amount',
    'currency',
    'churches_covered',
    'recorded_by',
])]
class PartnershipGrant extends Model
{
    protected $table = 'comic_partnership_grants';

    public function offering(): BelongsTo
    {
        return $this->belongsTo(Offering::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}

<?php

namespace App\Models\Communication;

use App\Models\Church;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['church_id', 'name'])]
class AudienceGroup extends Model
{
    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function observations(): HasMany
    {
        return $this->hasMany(AudienceObservation::class);
    }
}

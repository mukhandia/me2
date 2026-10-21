<?php

namespace App\Models\Communication;

use App\Models\Church;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'church_id',
    'user_id',
    'title',
    'source',
    'transcript',
    'audio_path',
    'audio_original_name',
    'language',
])]
class SermonPack extends Model
{
    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ContentItem::class)->orderBy('id');
    }
}

<?php

namespace App\Models\Crisis;

use App\Models\Church;
use App\Models\Communication\Concerns\ScopesCommunication;
use Database\Factories\Crisis\CrisisResponseTemplateFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['church_id', 'hub_id', 'title', 'channel', 'scenario', 'body'])]
class CrisisResponseTemplate extends Model
{
    /** @use HasFactory<CrisisResponseTemplateFactory> */
    use HasFactory, ScopesCommunication;

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }
}

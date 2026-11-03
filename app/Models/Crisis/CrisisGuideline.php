<?php

namespace App\Models\Crisis;

use App\Crisis\GuidelineKind;
use App\Models\Church;
use App\Models\Communication\Concerns\ScopesCommunication;
use Database\Factories\Crisis\CrisisGuidelineFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['church_id', 'hub_id', 'kind', 'title', 'body'])]
class CrisisGuideline extends Model
{
    /** @use HasFactory<CrisisGuidelineFactory> */
    use HasFactory, ScopesCommunication;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kind' => GuidelineKind::class,
        ];
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }
}

<?php

namespace App\Models\Communication;

use App\Models\Church;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'church_id',
    'audience_group_id',
    'channel',
    'content_type',
    'campaign',
    'reach',
    'engagement',
    'clicks',
    'recorded_on',
    'recorded_by',
])]
class AudienceObservation extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'reach' => 'integer',
            'engagement' => 'integer',
            'clicks' => 'integer',
            'recorded_on' => 'date',
        ];
    }

    public function church(): BelongsTo
    {
        return $this->belongsTo(Church::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(AudienceGroup::class, 'audience_group_id');
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}

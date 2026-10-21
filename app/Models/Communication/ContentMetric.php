<?php

namespace App\Models\Communication;

use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'content_item_id',
    'channel',
    'reach',
    'engagement',
    'clicks',
    'recorded_on',
    'source',
    'import_payload',
    'recorded_by',
])]
class ContentMetric extends Model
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
            'import_payload' => 'array',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(ContentItem::class, 'content_item_id');
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /**
     * Shared shape for manual entry and a future analytics import.
     *
     * @param  array<string, mixed>  $raw
     * @return array<string, mixed>
     */
    public static function payload(string $channel, int $reach, int $engagement, int $clicks, string $recordedOn, string $provider, ?string $externalId = null, array $raw = []): array
    {
        return [
            'provider' => $provider,
            'external_id' => $externalId,
            'channel' => $channel,
            'period_start' => $recordedOn,
            'period_end' => $recordedOn,
            'metrics' => [
                'reach' => $reach,
                'engagement' => $engagement,
                'clicks' => $clicks,
            ],
            'raw' => $raw,
        ];
    }
}

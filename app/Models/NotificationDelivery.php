<?php

namespace App\Models;

use App\Notifications\Comic\ComicNoticeType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'type', 'dedupe_key', 'sent_at'])]
class NotificationDelivery extends Model
{
    protected $table = 'notification_deliveries';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => ComicNoticeType::class,
            'sent_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function alreadySent(int $userId, ComicNoticeType $type, string $dedupeKey): bool
    {
        return static::query()
            ->where('user_id', $userId)
            ->where('type', $type->value)
            ->where('dedupe_key', $dedupeKey)
            ->exists();
    }

    public static function record(int $userId, ComicNoticeType $type, string $dedupeKey): void
    {
        static::query()->create([
            'user_id' => $userId,
            'type' => $type,
            'dedupe_key' => $dedupeKey,
            'sent_at' => now(),
        ]);
    }
}

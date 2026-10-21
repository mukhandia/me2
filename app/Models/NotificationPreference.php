<?php

namespace App\Models;

use App\Notifications\Comic\ComicNoticeType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'type', 'mail_enabled', 'database_enabled', 'sms_enabled', 'whatsapp_enabled'])]
class NotificationPreference extends Model
{
    protected $table = 'notification_preferences';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => ComicNoticeType::class,
            'mail_enabled' => 'boolean',
            'database_enabled' => 'boolean',
            'sms_enabled' => 'boolean',
            'whatsapp_enabled' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function resolveFor(User $user, ComicNoticeType $type): self
    {
        $preference = static::query()->firstOrNew([
            'user_id' => $user->id,
            'type' => $type->value,
        ]);

        if (! $preference->exists) {
            $preference->mail_enabled = true;
            $preference->database_enabled = true;
            $preference->sms_enabled = false;
            $preference->whatsapp_enabled = false;
        }

        return $preference;
    }
}

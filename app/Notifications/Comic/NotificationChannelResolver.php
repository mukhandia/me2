<?php

namespace App\Notifications\Comic;

use App\Models\NotificationPreference;
use App\Models\User;
use App\Notifications\Channels\SmsChannel;
use App\Notifications\Channels\WhatsappChannel;

class NotificationChannelResolver
{
    /**
     * @return list<string|class-string>
     */
    public function channels(object $notifiable, ComicNoticeType $type): array
    {
        if (! $notifiable instanceof User) {
            return ['mail', 'database'];
        }

        $preference = NotificationPreference::resolveFor($notifiable, $type);
        $channels = [];

        if ($preference->mail_enabled && filled($notifiable->email)) {
            $channels[] = 'mail';
        }

        if ($preference->database_enabled) {
            $channels[] = 'database';
        }

        if ($preference->sms_enabled && config('comic-notifications.sms.enabled')) {
            $channels[] = SmsChannel::class;
        }

        if ($preference->whatsapp_enabled && config('comic-notifications.whatsapp.enabled')) {
            $channels[] = WhatsappChannel::class;
        }

        return $channels;
    }
}

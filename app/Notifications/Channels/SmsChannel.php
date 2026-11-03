<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;

/**
 * Disabled unless comic-notifications.sms.enabled is true.
 * No gateway is attached. Extra charges apply when a provider is added.
 */
class SmsChannel
{
    public function send(object $notifiable, Notification $notification): void
    {
        if (! config('comic-notifications.sms.enabled')) {
            return;
        }
    }
}

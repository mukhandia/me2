<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;

/**
 * Disabled unless comic-notifications.whatsapp.enabled is true.
 * No gateway is attached. Extra charges apply when a provider is added.
 */
class WhatsappChannel
{
    public function send(object $notifiable, Notification $notification): void
    {
        if (! config('comic-notifications.whatsapp.enabled')) {
            return;
        }
    }
}

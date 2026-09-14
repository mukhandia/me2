<?php

namespace App\Notifications;

use App\Models\Child;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SponsorshipProgressNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Child $child,
        public string $message,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'sponsorship_progress',
            'child_id' => $this->child->id,
            'child_name' => $this->child->full_name,
            'message' => $this->message,
        ];
    }
}

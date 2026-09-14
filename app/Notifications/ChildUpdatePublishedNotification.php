<?php

namespace App\Notifications;

use App\Models\ChildUpdate;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ChildUpdatePublishedNotification extends Notification
{
    use Queueable;

    public function __construct(public ChildUpdate $update) {}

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
        $child = $this->update->child;
        $url = route('portal.sponsor.updates');

        if ($notifiable instanceof User && $notifiable->isBeneficiary()) {
            $url = route('portal.beneficiary.notifications');
        }

        return [
            'type' => 'child_update',
            'child_id' => $child?->id,
            'child_name' => $child?->full_name,
            'update_id' => $this->update->id,
            'title' => $this->update->title,
            'message' => 'New progress update: '.$this->update->title,
            'url' => $url,
        ];
    }
}

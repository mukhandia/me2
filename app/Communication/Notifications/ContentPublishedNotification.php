<?php

namespace App\Communication\Notifications;

use App\Models\Communication\ContentItem;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ContentPublishedNotification extends Notification
{
    use Queueable;

    public function __construct(public ContentItem $item) {}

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
            'type' => 'content_published',
            'content_item_id' => $this->item->id,
            'title' => $this->item->title,
            'message' => __('":title" was published on its scheduled date.', ['title' => $this->item->title]),
            'url' => route('communication.content.show', $this->item),
        ];
    }
}

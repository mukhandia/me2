<?php

namespace App\Communication;

use App\Communication\Notifications\ContentPublishedNotification;
use App\Communication\Notifications\ContentScheduleReminderNotification;
use App\Models\Communication\ContentItem;
use App\Models\User;
use App\Notifications\Comic\ComicNotifier;
use Illuminate\Support\Facades\Notification;

class ScheduleNotifications
{
    public function published(ContentItem $item): void
    {
        $this->send($item, 'published', ContentPublishedNotification::class);
    }

    public function reminder(ContentItem $item): void
    {
        $this->send($item, 'reminder', ContentScheduleReminderNotification::class);
    }

    /**
     * @param  class-string  $fallback
     */
    private function send(ContentItem $item, string $kind, string $fallback): void
    {
        $item->loadMissing(['creator', 'church.user']);

        $recipients = collect([$item->creator, $item->church?->user])
            ->filter(fn ($user): bool => $user instanceof User)
            ->unique(fn (User $user): int => $user->id)
            ->values();

        if ($recipients->isEmpty()) {
            return;
        }

        $configured = config('communication.notifications.'.$kind);

        if (is_string($configured) && $configured !== '' && class_exists($configured)) {
            Notification::send($recipients, new $configured($item));

            return;
        }

        if (class_exists(ComicNotifier::class)) {
            $notifier = app(ComicNotifier::class);
            $url = route('communication.content.show', $item);
            $body = $kind === 'published'
                ? __('":title" was published on its scheduled date.', ['title' => $item->title])
                : __('":title" is scheduled to publish within a day.', ['title' => $item->title]);
            $title = $kind === 'published'
                ? __('Content published')
                : __('Content schedule reminder');

            $notifier->event($recipients, $title, $body, $url, ['title' => $item->title]);

            return;
        }

        Notification::send($recipients, new $fallback($item));
    }
}

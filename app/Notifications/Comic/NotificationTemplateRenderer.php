<?php

namespace App\Notifications\Comic;

use App\Models\NotificationTemplate;

class NotificationTemplateRenderer
{
    /**
     * @return array{subject: string, body: string, url: ?string}
     */
    public function render(object $notifiable, ComicMessageNotification $notification): array
    {
        $template = NotificationTemplate::query()
            ->where('key', $notification->type->value)
            ->first();

        $replacements = [
            '{{name}}' => (string) ($notifiable->name ?? ''),
            '{{title}}' => $notification->title,
            '{{body}}' => $notification->body,
            '{{url}}' => (string) ($notification->url ?? ''),
        ];

        foreach ($notification->placeholders as $key => $value) {
            $replacements['{{'.$key.'}}'] = (string) ($value ?? '');
        }

        return [
            'subject' => strtr($template->subject ?? '{{title}}', $replacements),
            'body' => strtr($template->body ?? '{{body}}', $replacements),
            'url' => $notification->url,
        ];
    }
}

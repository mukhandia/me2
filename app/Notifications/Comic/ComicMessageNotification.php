<?php

namespace App\Notifications\Comic;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Shared mail and in-platform payload. Callers should use a typed subclass
 * or ComicNotifier. See docs/NOTIFICATIONS.md.
 */
class ComicMessageNotification extends Notification
{
    use Queueable;

    /**
     * @var array<int|string, array{subject: string, body: string, url: ?string}>
     */
    private array $renderedCache = [];

    /**
     * @param  array<string, scalar|null>  $placeholders
     */
    public function __construct(
        public readonly ComicNoticeType $type,
        public readonly string $title,
        public readonly string $body,
        public readonly ?string $url = null,
        public readonly array $placeholders = [],
    ) {}

    /**
     * @return list<string|class-string>
     */
    public function via(object $notifiable): array
    {
        return app(NotificationChannelResolver::class)->channels($notifiable, $this->type);
    }

    public function toMail(object $notifiable): MailMessage
    {
        $rendered = $this->rendered($notifiable);

        $mail = (new MailMessage)
            ->subject($rendered['subject'])
            ->line($rendered['body']);

        if ($rendered['url']) {
            $mail->action(__('Open'), $rendered['url']);
        }

        return $mail;
    }

    /**
     * @return array{type: string, title: string, message: string, url: ?string}
     */
    public function toArray(object $notifiable): array
    {
        $rendered = $this->rendered($notifiable);

        return [
            'type' => $this->type->value,
            'title' => $rendered['subject'],
            'message' => $rendered['body'],
            'url' => $rendered['url'],
        ];
    }

    public function toSms(object $notifiable): string
    {
        return $this->rendered($notifiable)['body'];
    }

    public function toWhatsapp(object $notifiable): string
    {
        return $this->toSms($notifiable);
    }

    /**
     * @return array{subject: string, body: string, url: ?string}
     */
    public function rendered(object $notifiable): array
    {
        $key = $notifiable instanceof User ? $notifiable->id : spl_object_id($notifiable);

        return $this->renderedCache[$key] ??= app(NotificationTemplateRenderer::class)->render($notifiable, $this);
    }
}

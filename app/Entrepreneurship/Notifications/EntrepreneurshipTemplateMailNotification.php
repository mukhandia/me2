<?php

namespace App\Entrepreneurship\Notifications;

use App\Entrepreneurship\Models\EntrepreneurshipNotificationTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EntrepreneurshipTemplateMailNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @param  array<string, scalar|null>  $vars
     */
    public function __construct(
        public string $templateKey,
        public array $vars,
        public ?string $fallbackSubject = null,
        public ?string $fallbackBody = null,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $rendered = EntrepreneurshipNotificationTemplate::render($this->templateKey, $this->vars);

        $subject = $rendered['subject'] ?? $this->fallbackSubject ?? __('ME2 Entrepreneurship update');
        $body = $rendered['body'] ?? $this->fallbackBody ?? '';

        $message = (new MailMessage)->subject($subject);

        foreach (preg_split("/\r\n|\n|\r/", $body) as $line) {
            $message->line($line);
        }

        return $message;
    }
}

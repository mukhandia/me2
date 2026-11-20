<?php

namespace App\Entrepreneurship\Notifications;

use App\Entrepreneurship\Models\EntrepreneurshipApplication;
use App\Entrepreneurship\Models\EntrepreneurshipNotificationTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationReceiptNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public EntrepreneurshipApplication $application) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $rendered = EntrepreneurshipNotificationTemplate::render('application_receipt', [
            'full_name' => $this->application->full_name,
            'reference' => $this->application->reference,
        ]);

        $subject = $rendered['subject'] ?? __('We received your enterprise idea submission');
        $body = $rendered['body'] ?? __(
            'We received your submission (:reference). Submission does not constitute approval or a promise of funding.',
            ['reference' => $this->application->reference],
        );

        $message = (new MailMessage)->subject($subject);

        foreach (preg_split("/\r\n|\n|\r/", $body) as $line) {
            $message->line($line);
        }

        return $message;
    }
}

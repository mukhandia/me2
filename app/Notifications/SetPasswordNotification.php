<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SetPasswordNotification extends Notification
{
    use Queueable;

    public function __construct(public string $token) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = url(route('password.set', [
            'token' => $this->token,
            'email' => $notifiable->email,
        ], false));

        return (new MailMessage)
            ->subject('Set your ME2 Foundation account password')
            ->greeting('Welcome to ME2 Foundation')
            ->line('Your sponsor account is ready. Choose a password to sign in at /signin.')
            ->action('Set password', $url)
            ->line('If you did not request this, you can ignore this message.');
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'set_password',
            'message' => 'Set your account password to access the sponsor portal.',
        ];
    }
}

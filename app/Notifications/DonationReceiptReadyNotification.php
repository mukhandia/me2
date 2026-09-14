<?php

namespace App\Notifications;

use App\Models\Donation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DonationReceiptReadyNotification extends Notification
{
    use Queueable;

    public function __construct(public Donation $donation) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your ME2 donation receipt '.$this->donation->receipt_number)
            ->greeting('Asante, '.$notifiable->name)
            ->line('We received your gift of KES '.number_format((float) $this->donation->amount, 2).' toward '.$this->donation->fund.'.')
            ->action('Download receipt', route('give.receipt', $this->donation))
            ->line('Receipt number: '.$this->donation->receipt_number);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'donation_receipt',
            'donation_id' => $this->donation->id,
            'receipt_number' => $this->donation->receipt_number,
            'amount' => (float) $this->donation->amount,
            'fund' => $this->donation->fund,
            'message' => 'Your donation receipt is ready.',
        ];
    }
}

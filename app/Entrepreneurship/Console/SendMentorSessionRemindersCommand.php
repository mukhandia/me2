<?php

namespace App\Entrepreneurship\Console;

use App\Entrepreneurship\Enums\MentorBookingStatus;
use App\Entrepreneurship\Enums\MentorPaymentStatus;
use App\Entrepreneurship\Models\EntrepreneurshipMentorBooking;
use App\Entrepreneurship\Models\EntrepreneurshipNotificationTemplate;
use App\Entrepreneurship\Notifications\EntrepreneurshipTemplateMailNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class SendMentorSessionRemindersCommand extends Command
{
    protected $signature = 'entrepreneurship:send-mentor-session-reminders
                            {--hours=24 : Remind for sessions starting within this many hours}';

    protected $description = 'Send entrepreneurship mentorship session reminders to entrepreneurs and mentors';

    public function handle(): int
    {
        $hours = max(1, (int) $this->option('hours'));
        $windowStart = now();
        $windowEnd = now()->addHours($hours);

        $bookings = EntrepreneurshipMentorBooking::query()
            ->with(['mentor.user'])
            ->where('booking_status', MentorBookingStatus::Confirmed)
            ->where('payment_status', MentorPaymentStatus::Paid)
            ->whereNull('reminder_sent_at')
            ->whereBetween('starts_at', [$windowStart, $windowEnd])
            ->orderBy('starts_at')
            ->get();

        $sent = 0;

        foreach ($bookings as $booking) {
            $this->notifyParties($booking);
            $booking->forceFill(['reminder_sent_at' => now()])->save();
            $sent++;
        }

        $this->info("Sent {$sent} mentorship session reminder(s).");

        return self::SUCCESS;
    }

    private function notifyParties(EntrepreneurshipMentorBooking $booking): void
    {
        $vars = [
            'full_name' => $booking->entrepreneur_name,
            'reference' => $booking->reference,
            'mentor_name' => $booking->mentor?->name ?? '',
            'starts_at' => $booking->starts_at->toDayDateTimeString(),
            'session_format' => $booking->session_format,
            'duration_minutes' => (string) $booking->duration_minutes,
        ];

        $entrepreneur = EntrepreneurshipNotificationTemplate::render('mentor_session_reminder', $vars)
            ?? [
                'subject' => __('Reminder: mentorship session :ref', ['ref' => $booking->reference]),
                'body' => __('Reminder: your mentorship session with :mentor is on :when (reference :ref).', [
                    'mentor' => $booking->mentor?->name,
                    'when' => $booking->starts_at->toDayDateTimeString(),
                    'ref' => $booking->reference,
                ]),
            ];

        Notification::route('mail', $booking->entrepreneur_email)
            ->notify(new EntrepreneurshipTemplateMailNotification(
                'mentor_session_reminder',
                $vars,
                $entrepreneur['subject'],
                $entrepreneur['body'],
            ));

        $mentorEmail = $booking->mentor?->user?->email;
        if (filled($mentorEmail)) {
            $mentor = EntrepreneurshipNotificationTemplate::render('mentor_session_reminder_mentor', $vars)
                ?? [
                    'subject' => __('Reminder: mentorship session :ref', ['ref' => $booking->reference]),
                    'body' => __('Reminder: you have a mentorship session with :name on :when (reference :ref).', [
                        'name' => $booking->entrepreneur_name,
                        'when' => $booking->starts_at->toDayDateTimeString(),
                        'ref' => $booking->reference,
                    ]),
                ];

            Notification::route('mail', $mentorEmail)
                ->notify(new EntrepreneurshipTemplateMailNotification(
                    'mentor_session_reminder_mentor',
                    $vars,
                    $mentor['subject'],
                    $mentor['body'],
                ));
        }
    }
}

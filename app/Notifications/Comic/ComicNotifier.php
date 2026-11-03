<?php

namespace App\Notifications\Comic;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;

/**
 * Entry point for other modules. Typed methods match docs/NOTIFICATIONS.md.
 */
class ComicNotifier
{
    /**
     * @param  User|iterable<int, User>  $recipients
     * @param  array<string, scalar|null>  $placeholders
     */
    public function assessmentReminder(User|iterable $recipients, string $title, string $body, ?string $url = null, array $placeholders = []): void
    {
        $this->send($recipients, new AssessmentReminderNotification($title, $body, $url, $placeholders));
    }

    /**
     * @param  User|iterable<int, User>  $recipients
     * @param  array<string, scalar|null>  $placeholders
     */
    public function trainingRegistration(User|iterable $recipients, string $title, string $body, ?string $url = null, array $placeholders = []): void
    {
        $this->send($recipients, new TrainingRegistrationNotification($title, $body, $url, $placeholders));
    }

    /**
     * @param  User|iterable<int, User>  $recipients
     * @param  array<string, scalar|null>  $placeholders
     */
    public function courseDeadline(User|iterable $recipients, string $title, string $body, ?string $url = null, array $placeholders = []): void
    {
        $this->send($recipients, new CourseDeadlineNotification($title, $body, $url, $placeholders));
    }

    /**
     * @param  User|iterable<int, User>  $recipients
     * @param  array<string, scalar|null>  $placeholders
     */
    public function certification(User|iterable $recipients, string $title, string $body, ?string $url = null, array $placeholders = []): void
    {
        $this->send($recipients, new CertificationNotification($title, $body, $url, $placeholders));
    }

    /**
     * @param  User|iterable<int, User>  $recipients
     * @param  array<string, scalar|null>  $placeholders
     */
    public function interventionMilestone(User|iterable $recipients, string $title, string $body, ?string $url = null, array $placeholders = []): void
    {
        $this->send($recipients, new InterventionMilestoneNotification($title, $body, $url, $placeholders));
    }

    /**
     * @param  User|iterable<int, User>  $recipients
     * @param  array<string, scalar|null>  $placeholders
     */
    public function mentorAppointment(User|iterable $recipients, string $title, string $body, ?string $url = null, array $placeholders = []): void
    {
        $this->send($recipients, new MentorAppointmentNotification($title, $body, $url, $placeholders));
    }

    /**
     * @param  User|iterable<int, User>  $recipients
     * @param  array<string, scalar|null>  $placeholders
     */
    public function event(User|iterable $recipients, string $title, string $body, ?string $url = null, array $placeholders = []): void
    {
        $this->send($recipients, new EventNotification($title, $body, $url, $placeholders));
    }

    /**
     * @param  User|iterable<int, User>  $recipients
     * @param  array<string, scalar|null>  $placeholders
     */
    public function announce(User|iterable $recipients, string $title, string $body, ?string $url = null, array $placeholders = []): void
    {
        $this->send($recipients, new SystemAnnouncementNotification($title, $body, $url, $placeholders));
    }

    /**
     * @param  User|iterable<int, User>  $recipients
     */
    public function send(User|iterable $recipients, ComicMessageNotification $notification): void
    {
        $users = $recipients instanceof User
            ? collect([$recipients])
            : Collection::wrap($recipients)->filter(fn ($user) => $user instanceof User)->values();

        if ($users->isEmpty()) {
            return;
        }

        Notification::send($users, $notification);
    }
}

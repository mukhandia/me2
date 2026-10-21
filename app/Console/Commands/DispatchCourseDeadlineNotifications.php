<?php

namespace App\Console\Commands;

use App\Enums\Learning\EnrollmentStatus;
use App\Models\Learning\Assignment;
use App\Models\Learning\Enrollment;
use App\Models\NotificationDelivery;
use App\Notifications\Comic\ComicNoticeType;
use App\Notifications\Comic\ComicNotifier;
use Illuminate\Console\Command;

class DispatchCourseDeadlineNotifications extends Command
{
    protected $signature = 'notifications:course-deadlines';

    protected $description = 'Email and inbox reminders for assignment deadlines in the coming days';

    public function handle(ComicNotifier $notifier): int
    {
        $days = max(1, (int) config('comic-notifications.deadline_days', 3));
        $until = now()->addDays($days);

        $assignments = Assignment::query()
            ->whereNotNull('due_at')
            ->where('due_at', '>=', now())
            ->where('due_at', '<=', $until)
            ->with('course')
            ->get();

        $sent = 0;

        foreach ($assignments as $assignment) {
            $enrollments = Enrollment::query()
                ->where('course_id', $assignment->course_id)
                ->where('status', '!=', EnrollmentStatus::Withdrawn->value)
                ->with('user')
                ->get();

            foreach ($enrollments as $enrollment) {
                if ($enrollment->user === null) {
                    continue;
                }

                $submitted = $enrollment->submissions()
                    ->where('assignment_id', $assignment->id)
                    ->exists();

                if ($submitted) {
                    continue;
                }

                $dedupe = 'assignment:'.$assignment->id;

                if (NotificationDelivery::alreadySent($enrollment->user_id, ComicNoticeType::CourseDeadline, $dedupe)) {
                    continue;
                }

                $notifier->courseDeadline(
                    $enrollment->user,
                    __('Course deadline'),
                    __(':assignment for :course is due :date.', [
                        'assignment' => $assignment->title,
                        'course' => $assignment->course?->title ?? '',
                        'date' => $assignment->due_at?->toFormattedDateString() ?? '',
                    ]),
                    route('learning.learn', $enrollment),
                    [
                        'assignment' => $assignment->title,
                        'course' => $assignment->course?->title ?? '',
                        'due_at' => $assignment->due_at?->toDateTimeString() ?? '',
                    ],
                );

                NotificationDelivery::record($enrollment->user_id, ComicNoticeType::CourseDeadline, $dedupe);
                $sent++;
            }
        }

        $this->info(__('Sent :count course deadline notifications.', ['count' => $sent]));

        return self::SUCCESS;
    }
}

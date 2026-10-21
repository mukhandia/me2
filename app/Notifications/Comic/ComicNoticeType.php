<?php

namespace App\Notifications\Comic;

enum ComicNoticeType: string
{
    case AssessmentReminder = 'assessment_reminder';
    case TrainingRegistration = 'training_registration';
    case CourseDeadline = 'course_deadline';
    case Certification = 'certification';
    case InterventionMilestone = 'intervention_milestone';
    case MentorAppointment = 'mentor_appointment';
    case Event = 'event';
    case SystemAnnouncement = 'system_announcement';

    public function label(): string
    {
        return match ($this) {
            self::AssessmentReminder => __('Assessment reminders'),
            self::TrainingRegistration => __('Training registration'),
            self::CourseDeadline => __('Course deadlines'),
            self::Certification => __('Certification'),
            self::InterventionMilestone => __('Intervention milestones'),
            self::MentorAppointment => __('Mentor appointments'),
            self::Event => __('Events'),
            self::SystemAnnouncement => __('System announcements'),
        };
    }

    /**
     * @return list<self>
     */
    public static function ordered(): array
    {
        return self::cases();
    }
}

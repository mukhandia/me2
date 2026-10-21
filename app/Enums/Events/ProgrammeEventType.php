<?php

namespace App\Enums\Events;

enum ProgrammeEventType: string
{
    case Training = 'training';
    case Workshop = 'workshop';
    case Conference = 'conference';
    case Webinar = 'webinar';
    case RegionalHubActivity = 'regional_hub_activity';
    case AssessmentDay = 'assessment_day';
    case MentorshipSession = 'mentorship_session';

    public function label(): string
    {
        return match ($this) {
            self::Training => __('Training'),
            self::Workshop => __('Workshop'),
            self::Conference => __('Conference'),
            self::Webinar => __('Webinar'),
            self::RegionalHubActivity => __('Regional hub activity'),
            self::AssessmentDay => __('Assessment day'),
            self::MentorshipSession => __('Mentorship session'),
        };
    }
}

<?php

namespace App\Internships;

enum InternshipTrack: string
{
    case ChurchCommunications = 'church_communications';
    case MediaProduction = 'media_production';
    case DigitalPlatforms = 'digital_platforms';
    case ContentWriting = 'content_writing';
    case ResearchSupport = 'research_support';
    case LearningSupport = 'learning_support';
    case ProgrammeAdmin = 'programme_admin';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::ChurchCommunications => __('Church Communications'),
            self::MediaProduction => __('Media Production'),
            self::DigitalPlatforms => __('Digital Platforms and Social Media'),
            self::ContentWriting => __('Content Writing and Editorial'),
            self::ResearchSupport => __('Research and Assessment Support'),
            self::LearningSupport => __('Learning and Training Support'),
            self::ProgrammeAdmin => __('Programme Administration'),
            self::Other => __('Other'),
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

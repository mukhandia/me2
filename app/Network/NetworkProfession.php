<?php

namespace App\Network;

enum NetworkProfession: string
{
    case Trainer = 'trainer';
    case CommunicationProfessional = 'communication_professional';
    case Designer = 'designer';
    case Developer = 'developer';
    case Photographer = 'photographer';
    case Videographer = 'videographer';
    case Journalist = 'journalist';
    case Strategist = 'strategist';
    case AiSpecialist = 'ai_specialist';
    case DigitalMediaExpert = 'digital_media_expert';

    public function label(): string
    {
        return match ($this) {
            self::Trainer => __('Trainer'),
            self::CommunicationProfessional => __('Communication professional'),
            self::Designer => __('Designer'),
            self::Developer => __('Developer'),
            self::Photographer => __('Photographer'),
            self::Videographer => __('Videographer'),
            self::Journalist => __('Journalist'),
            self::Strategist => __('Strategist'),
            self::AiSpecialist => __('AI specialist'),
            self::DigitalMediaExpert => __('Digital media expert'),
        };
    }

    public function supportCapacity(): string
    {
        return match ($this) {
            self::Trainer => 'trainer',
            self::Designer, self::Developer, self::Photographer, self::Videographer, self::AiSpecialist, self::DigitalMediaExpert => 'technical_expert',
            default => 'mentor_consultant',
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

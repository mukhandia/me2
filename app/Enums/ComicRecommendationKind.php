<?php

namespace App\Enums;

enum ComicRecommendationKind: string
{
    case Intervention = 'intervention';
    case Training = 'training';
    case Infrastructure = 'infrastructure';
    case NextStep = 'next_step';
    case TechnologyReadiness = 'technology_readiness';

    public function label(): string
    {
        return match ($this) {
            self::Intervention => 'Recommended interventions',
            self::Training => 'Suggested training',
            self::Infrastructure => 'Recommended infrastructure',
            self::NextStep => 'Suggested next steps',
            self::TechnologyReadiness => 'Technology readiness',
        };
    }

    /**
     * @return list<self>
     */
    public static function ordered(): array
    {
        return [
            self::Intervention,
            self::Training,
            self::Infrastructure,
            self::NextStep,
            self::TechnologyReadiness,
        ];
    }
}

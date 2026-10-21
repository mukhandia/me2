<?php

namespace App\Comic\Payments;

enum OfferingKind: string
{
    case AdvancedCourse = 'advanced_course';
    case Certification = 'certification';
    case Consultancy = 'consultancy';
    case Strategy = 'strategy';
    case Institutional = 'institutional';
    case Sponsored = 'sponsored';
    case Grant = 'grant';

    public function label(): string
    {
        return match ($this) {
            self::AdvancedCourse => __('Advanced course'),
            self::Certification => __('Certification programme'),
            self::Consultancy => __('Consultancy and technical support'),
            self::Strategy => __('Communication strategy and digital transformation'),
            self::Institutional => __('Institutional or denominational package'),
            self::Sponsored => __('Sponsored training'),
            self::Grant => __('Grant or partnership'),
        };
    }

    public function transactional(): bool
    {
        return $this !== self::Grant;
    }

    public function needsSeats(): bool
    {
        return $this === self::Institutional || $this === self::Sponsored;
    }

    public function needsChurch(): bool
    {
        return $this === self::Consultancy || $this === self::Strategy || $this === self::Institutional;
    }
}

<?php

namespace App\Internships;

enum EducationStatus: string
{
    case Secondary = 'secondary';
    case CertificateDiploma = 'certificate_diploma';
    case Undergraduate = 'undergraduate';
    case RecentGraduate = 'recent_graduate';
    case Postgraduate = 'postgraduate';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Secondary => __('Secondary school'),
            self::CertificateDiploma => __('Certificate or diploma'),
            self::Undergraduate => __('Undergraduate student'),
            self::RecentGraduate => __('Recent graduate'),
            self::Postgraduate => __('Postgraduate'),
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

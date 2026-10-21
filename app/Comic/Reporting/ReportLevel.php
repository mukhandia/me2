<?php

namespace App\Comic\Reporting;

use App\Comic\Access\ComicPermission;

enum ReportLevel: string
{
    case Church = 'church';
    case Regional = 'regional';
    case Denominational = 'denominational';
    case Programme = 'programme';
    case National = 'national';

    public function label(): string
    {
        return match ($this) {
            self::Church => __('Church'),
            self::Regional => __('Regional'),
            self::Denominational => __('Denominational'),
            self::Programme => __('Programme'),
            self::National => __('National'),
        };
    }

    public function permission(): string
    {
        return match ($this) {
            self::Church => ComicPermission::REPORTS_CHURCH,
            self::Regional => ComicPermission::REPORTS_REGIONAL,
            self::Denominational => ComicPermission::REPORTS_DENOMINATIONAL,
            self::Programme => ComicPermission::REPORTS_PROGRAMME,
            self::National => ComicPermission::REPORTS_NATIONAL,
        };
    }

    public function anonymizeIndividuals(): bool
    {
        return true;
    }

    public function includeChurchNames(): bool
    {
        return $this === self::Church || $this === self::Regional;
    }
}

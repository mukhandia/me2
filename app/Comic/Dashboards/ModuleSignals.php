<?php

namespace App\Comic\Dashboards;

use App\Learning\Models\Certificate;
use App\Learning\Models\Enrollment;
use App\Models\Certification;
use App\Models\ComicCertification;
use App\Models\ComicIntervention;
use App\Models\ComicJourney;
use App\Models\CourseEnrollment;
use App\Models\ImplementationJourney;
use App\Models\Intervention;
use App\Models\TrainingEnrollment;
use Illuminate\Support\Facades\Schema;

/**
 * Optional CoMiC modules. A widget stays unavailable until one of these
 * classes or tables exists, then it reads rows that can be limited by church.
 */
class ModuleSignals
{
    /**
     * @return array{classes: list<string>, tables: list<string>}
     */
    public static function interventions(): array
    {
        return [
            'classes' => [
                ComicIntervention::class,
                Intervention::class,
            ],
            'tables' => ['comic_interventions', 'interventions'],
        ];
    }

    /**
     * @return array{classes: list<string>, tables: list<string>}
     */
    public static function training(): array
    {
        return [
            'classes' => [
                CourseEnrollment::class,
                TrainingEnrollment::class,
                Enrollment::class,
            ],
            'tables' => ['course_enrollments', 'training_enrollments', 'learning_enrollments', 'comic_enrollments'],
        ];
    }

    /**
     * @return array{classes: list<string>, tables: list<string>}
     */
    public static function certifications(): array
    {
        return [
            'classes' => [
                Certification::class,
                ComicCertification::class,
                Certificate::class,
            ],
            'tables' => ['certifications', 'comic_certifications', 'certificates'],
        ];
    }

    /**
     * @return array{classes: list<string>, tables: list<string>}
     */
    public static function journeys(): array
    {
        return [
            'classes' => [
                ComicJourney::class,
                ImplementationJourney::class,
            ],
            'tables' => ['comic_journeys', 'implementation_journeys', 'journey_phases'],
        ];
    }

    /**
     * @param  array{classes: list<string>, tables: list<string>}  $signal
     */
    public static function available(array $signal): bool
    {
        foreach ($signal['classes'] as $class) {
            if (class_exists($class)) {
                return true;
            }
        }

        foreach ($signal['tables'] as $table) {
            if (Schema::hasTable($table)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array{classes: list<string>, tables: list<string>}  $signal
     */
    public static function table(array $signal): ?string
    {
        foreach ($signal['tables'] as $table) {
            if (Schema::hasTable($table)) {
                return $table;
            }
        }

        return null;
    }
}

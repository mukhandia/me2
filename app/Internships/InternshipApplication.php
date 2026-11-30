<?php

namespace App\Internships;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'full_name',
    'email',
    'phone',
    'city',
    'country',
    'education_status',
    'institution',
    'field_of_study',
    'area_of_interest',
    'availability',
    'preferred_start',
    'hours_per_week',
    'church_affiliation',
    'motivation',
    'skills_experience',
    'learning_goals',
    'reference_name',
    'reference_email',
    'reference_relationship',
    'consent',
    'status',
])]
class InternshipApplication extends Model
{
    protected $attributes = [
        'status' => 'pending',
        'consent' => false,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'education_status' => EducationStatus::class,
            'area_of_interest' => InternshipTrack::class,
            'availability' => InternshipAvailability::class,
            'hours_per_week' => 'integer',
            'consent' => 'boolean',
        ];
    }
}

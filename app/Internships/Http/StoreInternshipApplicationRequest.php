<?php

namespace App\Internships\Http;

use App\Internships\EducationStatus;
use App\Internships\InternshipAvailability;
use App\Internships\InternshipTrack;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInternshipApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'city' => ['nullable', 'string', 'max:80'],
            'country' => ['nullable', 'string', 'max:80'],
            'education_status' => ['required', Rule::enum(EducationStatus::class)],
            'institution' => ['nullable', 'string', 'max:160'],
            'field_of_study' => ['nullable', 'string', 'max:160'],
            'area_of_interest' => ['required', Rule::enum(InternshipTrack::class)],
            'availability' => ['required', Rule::enum(InternshipAvailability::class)],
            'preferred_start' => ['nullable', 'string', 'max:80'],
            'hours_per_week' => ['nullable', 'integer', 'min:1', 'max:40'],
            'church_affiliation' => ['nullable', 'string', 'max:160'],
            'motivation' => ['required', 'string', 'max:3000'],
            'skills_experience' => ['required', 'string', 'max:3000'],
            'learning_goals' => ['required', 'string', 'max:3000'],
            'reference_name' => ['nullable', 'string', 'max:120'],
            'reference_email' => ['nullable', 'email', 'max:255'],
            'reference_relationship' => ['nullable', 'string', 'max:120'],
            'consent' => ['accepted'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower((string) $this->input('email')),
            'reference_email' => filled($this->input('reference_email'))
                ? strtolower((string) $this->input('reference_email'))
                : null,
        ]);
    }
}

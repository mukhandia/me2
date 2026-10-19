<?php

namespace App\Http\Requests\Portal;

use App\Models\EducationSupport;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEducationSupportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isProgrammeStaff() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'child_id' => ['required', 'exists:children,id'],
            'school_name' => ['required', 'string', 'max:160'],
            'grade_level' => ['nullable', 'string', 'max:80'],
            'enrollment_status' => ['required', Rule::in(EducationSupport::ENROLLMENT_STATUSES)],
            'enrollment_date' => ['nullable', 'date'],
            'placement_notes' => ['nullable', 'string', 'max:2000'],
            'school_fees_amount' => ['nullable', 'numeric', 'min:0'],
            'school_fees_status' => ['required', Rule::in(EducationSupport::FEE_STATUSES)],
            'welfare_status' => ['nullable', Rule::in(EducationSupport::SUPPORT_STATUSES)],
            'health_status' => ['nullable', Rule::in(EducationSupport::SUPPORT_STATUSES)],
            'counselling_status' => ['nullable', Rule::in(EducationSupport::SUPPORT_STATUSES)],
            'academic_monitoring_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'support_notes' => ['nullable', 'string', 'max:2000'],
            'term_label' => ['nullable', 'string', 'max:40'],
        ];
    }
}

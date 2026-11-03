<?php

namespace App\Http\Requests\Learning;

use App\Enums\Learning\DeliveryMode;
use App\Support\Learning\LearningAccess;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return LearningAccess::canManage($this->user());
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'summary' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:10000'],
            'programme_label' => ['nullable', 'string', 'max:180'],
            'category_id' => ['nullable', 'integer', 'exists:learning_course_categories,id'],
            'new_category_name' => ['nullable', 'string', 'max:180'],
            'new_assessment_category_key' => ['nullable', 'string', 'max:80', 'regex:/^[a-z0-9_-]+$/'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:learning_course_tags,id'],
            'new_tag_name' => ['nullable', 'string', 'max:180'],
            'new_tag_assessment_category_key' => ['nullable', 'string', 'max:80', 'regex:/^[a-z0-9_-]+$/'],
            'delivery_mode' => ['required', Rule::enum(DeliveryMode::class)],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'duration_hours' => ['nullable', 'integer', 'min:1', 'max:500'],
            'lessons_required_percent' => ['required', 'integer', 'min:0', 'max:100'],
            'require_quiz_pass' => ['nullable', 'boolean'],
            'quiz_pass_score' => ['required', 'integer', 'min:1', 'max:100'],
            'require_assignments' => ['nullable', 'boolean'],
            'require_attendance' => ['nullable', 'boolean'],
            'attendance_required_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'church_id' => ['nullable', 'integer', 'exists:churches,id'],
            'hub_id' => ['nullable', 'integer', 'exists:hubs,id'],
            'is_paid' => ['nullable', 'boolean'],
            'price_amount' => ['nullable', 'integer', 'min:0'],
            'price_currency' => ['nullable', 'string', 'size:3'],
        ];
    }
}

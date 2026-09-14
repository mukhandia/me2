<?php

namespace App\Http\Requests\Portal\Intake;

use App\Enums\ChildStatus;
use App\Models\Child;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class TransitionIntakeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isProgrammeStaff() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $next = $this->string('status')->toString();

        return [
            'status' => ['required', Rule::in(ChildStatus::allValues())],
            'needs_assessment' => [
                Rule::requiredIf(in_array($next, [
                    ChildStatus::NeedsAssessment->value,
                    ChildStatus::Profiled->value,
                ], true) && blank($this->childNeedsAssessment())),
                'nullable',
                'string',
                'max:5000',
            ],
            'profile_notes' => [
                Rule::requiredIf(in_array($next, [
                    ChildStatus::Profiled->value,
                    ChildStatus::InReview->value,
                ], true) && blank($this->childProfileNotes())),
                'nullable',
                'string',
                'max:5000',
            ],
            'intake_notes' => ['nullable', 'string', 'max:5000'],
            'rejection_reason' => [
                Rule::requiredIf($next === ChildStatus::Rejected->value),
                'nullable',
                'string',
                'max:500',
            ],
            'public_story' => ['nullable', 'string', 'max:2000'],
            'is_featured' => ['sometimes', 'boolean'],
            'photo_consent' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                /** @var Child $child */
                $child = $this->route('child');
                $current = ChildStatus::from($child->status)->normalize();
                $next = ChildStatus::from($this->string('status')->toString())->normalize();

                if ($current === $next) {
                    return;
                }

                if (! $current->canTransitionTo($next)) {
                    $validator->errors()->add(
                        'status',
                        "Cannot transition from {$current->label()} to {$next->label()}.",
                    );
                }
            },
        ];
    }

    private function childNeedsAssessment(): ?string
    {
        /** @var Child|null $child */
        $child = $this->route('child');

        return $child?->needs_assessment;
    }

    private function childProfileNotes(): ?string
    {
        /** @var Child|null $child */
        $child = $this->route('child');

        return $child?->profile_notes;
    }
}

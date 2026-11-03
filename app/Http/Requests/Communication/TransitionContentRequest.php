<?php

namespace App\Http\Requests\Communication;

use App\Communication\ContentStatus;
use App\Models\Communication\ContentItem;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransitionContentRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if ($this->input('scheduled_for') === '') {
            $this->merge(['scheduled_for' => null]);
        }
    }

    public function authorize(): bool
    {
        $user = $this->user();
        $contentItem = $this->route('contentItem');

        return $user instanceof User
            && $contentItem instanceof ContentItem
            && $user->can('view', $contentItem);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'to_status' => ['required', Rule::enum(ContentStatus::class)],
            'notes' => ['nullable', 'string', 'max:5000'],
            'scheduled_for' => ['nullable', 'date'],
        ];
    }

    protected function failedAuthorization(): void
    {
        abort(404);
    }
}

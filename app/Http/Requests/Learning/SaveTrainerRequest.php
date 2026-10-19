<?php

namespace App\Http\Requests\Learning;

use App\Support\Learning\LearningAccess;
use Illuminate\Foundation\Http\FormRequest;

class SaveTrainerRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:180'],
            'email' => ['nullable', 'email', 'max:255'],
            'bio' => ['nullable', 'string', 'max:5000'],
            'specialty' => ['nullable', 'string', 'max:180'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'church_id' => ['nullable', 'integer', 'exists:churches,id'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}

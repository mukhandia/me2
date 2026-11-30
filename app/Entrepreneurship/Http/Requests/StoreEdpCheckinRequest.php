<?php

namespace App\Entrepreneurship\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEdpCheckinRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'checked_at' => ['required', 'date'],
            'progress_notes' => ['nullable', 'string', 'max:5000'],
            'changes' => ['nullable', 'string', 'max:5000'],
            'intervention_notes' => ['nullable', 'string', 'max:5000'],
        ];
    }
}

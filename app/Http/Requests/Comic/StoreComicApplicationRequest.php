<?php

namespace App\Http\Requests\Comic;

use App\Comic\Access\ComicApplication;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreComicApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique(ComicApplication::class, 'email')],
            'church_name' => ['required', 'string', 'max:160'],
            'message' => ['nullable', 'string', 'max:2000'],
        ];
    }
}

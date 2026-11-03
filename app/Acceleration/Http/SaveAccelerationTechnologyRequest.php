<?php

namespace App\Acceleration\Http;

use App\Comic\Access\ComicPermission;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class SaveAccelerationTechnologyRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user instanceof User && $user->can(ComicPermission::ACCELERATION_MANAGE);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'acceleration_category_id' => ['required', 'integer', 'exists:acceleration_categories,id'],
            'name' => ['required', 'string', 'max:160'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'body' => ['nullable', 'string', 'max:20000'],
            'applications' => ['nullable', 'string', 'max:10000'],
            'position' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    /**
     * @return list<string>
     */
    public function applicationLines(): array
    {
        $raw = (string) $this->input('applications', '');

        return array_values(array_filter(array_map(
            trim(...),
            preg_split("/\r\n|\n|\r/", $raw) ?: [],
        )));
    }
}

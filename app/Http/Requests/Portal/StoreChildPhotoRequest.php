<?php

namespace App\Http\Requests\Portal;

use App\Models\Child;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreChildPhotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', \App\Models\ChildPhoto::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'child_id' => ['required', 'integer', Rule::exists(Child::class, 'id')],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'caption' => ['nullable', 'string', 'max:240'],
            'taken_on' => ['nullable', 'date'],
            'visible_to_sponsors' => ['sometimes', 'boolean'],
        ];
    }
}

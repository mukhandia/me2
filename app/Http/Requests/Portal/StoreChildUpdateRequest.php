<?php

namespace App\Http\Requests\Portal;

use App\Models\Child;
use App\Models\ChildPhoto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreChildUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', \App\Models\ChildUpdate::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'child_id' => ['required', 'integer', Rule::exists(Child::class, 'id')],
            'title' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string', 'max:5000'],
            'published_at' => ['nullable', 'date'],
            'child_photo_id' => [
                'nullable',
                'integer',
                Rule::exists(ChildPhoto::class, 'id')->where(fn ($query) => $query->where('child_id', $this->integer('child_id'))),
            ],
            'notify_sponsors' => ['sometimes', 'boolean'],
        ];
    }
}

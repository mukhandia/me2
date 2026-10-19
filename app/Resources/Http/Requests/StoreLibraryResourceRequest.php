<?php

namespace App\Resources\Http\Requests;

use Illuminate\Validation\Rule;

class StoreLibraryResourceRequest extends LibraryRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'library_category_id' => ['required', 'integer', 'exists:library_categories,id'],
            'type' => ['required', Rule::in(array_keys(config('resources.types')))],
            'summary' => ['nullable', 'string'],
            'body' => ['nullable', 'string'],
            'external_url' => ['nullable', 'url', 'max:2048', 'required_if:type,external_link'],
            'file' => ['nullable', 'file', 'max:20480'],
            'tags' => ['nullable', 'string', 'max:500'],
            'is_published' => ['sometimes', 'boolean'],
            'access_mode' => ['required', Rule::in(array_keys(config('resources.access_modes')))],
        ];
    }
}

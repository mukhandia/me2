<?php

namespace App\Resources\Http\Requests;

class StoreLibraryCategoryRequest extends LibraryRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:library_categories,name'],
            'description' => ['nullable', 'string'],
        ];
    }
}

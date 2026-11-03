<?php

namespace App\Geography\Http\Requests;

use Illuminate\Validation\Rule;

class StoreRegionRequest extends StructureRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('regions', 'name')->where(fn ($query) => $query->where('country_id', $this->input('country_id'))),
            ],
            'code' => ['nullable', 'string', 'max:32'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}

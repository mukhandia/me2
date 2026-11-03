<?php

namespace App\Geography\Http\Requests;

use Illuminate\Validation\Rule;

class StoreCountryRequest extends StructureRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'iso_code' => ['required', 'string', 'size:2', Rule::unique('countries', 'iso_code')],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('iso_code')) {
            $this->merge([
                'iso_code' => strtoupper((string) $this->input('iso_code')),
            ]);
        }
    }
}

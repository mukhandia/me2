<?php

namespace App\Geography\Http\Requests;

use App\Geography\Models\Region;
use Illuminate\Validation\Rule;

class StoreCountyRequest extends StructureRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'region_id' => ['nullable', 'integer', 'exists:regions,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('counties', 'name')->where(fn ($query) => $query->where('country_id', $this->input('country_id'))),
            ],
            'code' => ['nullable', 'string', 'max:32'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            if (! $this->filled('region_id') || ! $this->filled('country_id')) {
                return;
            }

            $matches = Region::query()
                ->whereKey($this->integer('region_id'))
                ->where('country_id', $this->integer('country_id'))
                ->exists();

            if (! $matches) {
                $validator->errors()->add('region_id', 'Choose a region in the selected country.');
            }
        });
    }
}

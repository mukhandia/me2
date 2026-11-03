<?php

namespace App\Geography\Http\Requests;

use App\Geography\Models\County;
use App\Geography\Models\Region;

class StoreChurchPlacementRequest extends StructureRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'church_id' => ['required', 'integer', 'exists:churches,id'],
            'country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'county_id' => ['nullable', 'integer', 'exists:counties,id'],
            'region_id' => ['nullable', 'integer', 'exists:regions,id'],
            'denomination_id' => ['nullable', 'integer', 'exists:denominations,id'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $countryId = $this->filled('country_id') ? $this->integer('country_id') : null;

            if ($this->filled('region_id')) {
                $region = Region::query()->find($this->integer('region_id'));

                if ($region && $countryId && $region->country_id !== $countryId) {
                    $validator->errors()->add('region_id', 'Choose a region in the selected country.');
                }
            }

            if ($this->filled('county_id')) {
                $county = County::query()->find($this->integer('county_id'));

                if ($county && $countryId && $county->country_id !== $countryId) {
                    $validator->errors()->add('county_id', 'Choose a county in the selected country.');
                }

                if ($county && $this->filled('region_id') && $county->region_id && $county->region_id !== $this->integer('region_id')) {
                    $validator->errors()->add('county_id', 'Choose a county in the selected region.');
                }
            }
        });
    }
}

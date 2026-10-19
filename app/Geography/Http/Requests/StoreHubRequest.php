<?php

namespace App\Geography\Http\Requests;

use App\Geography\Models\Region;

class StoreHubRequest extends StructureRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'region_id' => ['required', 'integer', 'exists:regions,id'],
            'coordinator_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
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

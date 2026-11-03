<?php

namespace App\Geography\Http\Requests;

use App\Geography\Models\Hub;
use Illuminate\Validation\Rule;

class StoreHubCalendarEntryRequest extends StructureRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Hub $hub */
        $hub = $this->route('hub');

        return [
            'hub_programme_id' => [
                'nullable',
                'integer',
                Rule::exists('hub_programmes', 'id')->where(fn ($query) => $query->where('hub_id', $hub->id)),
            ],
            'title' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'location' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ];
    }
}

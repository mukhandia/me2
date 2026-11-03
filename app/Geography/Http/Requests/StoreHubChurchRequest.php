<?php

namespace App\Geography\Http\Requests;

class StoreHubChurchRequest extends StructureRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'church_id' => ['required', 'integer', 'exists:churches,id'],
        ];
    }
}

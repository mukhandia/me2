<?php

namespace App\Geography\Http\Requests;

class StoreDenominationRequest extends StructureRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:denominations,name'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}

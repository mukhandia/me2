<?php

namespace App\Geography\Http\Requests;

class StoreHubReportRequest extends StructureRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'period' => ['nullable', 'string', 'max:64'],
            'body' => ['nullable', 'string'],
        ];
    }
}

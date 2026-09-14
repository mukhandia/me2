<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSponsorMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSponsor() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'summary' => ['required', 'string', 'max:500'],
            'type' => ['required', Rule::in(['letter', 'message'])],
        ];
    }
}

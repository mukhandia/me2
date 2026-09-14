<?php

namespace App\Http\Requests\Site;

use Illuminate\Foundation\Http\FormRequest;

class StoreSponsorshipApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $rules = [
            'message' => ['nullable', 'string', 'max:2000'],
            'agreement' => ['accepted'],
        ];

        if (! $this->user()?->isSponsor()) {
            $rules['name'] = ['required', 'string', 'max:120'];
            $rules['email'] = ['required', 'email', 'max:255'];
            $rules['organization'] = ['nullable', 'string', 'max:160'];
            $rules['phone'] = ['nullable', 'string', 'max:40'];
            $rules['country'] = ['nullable', 'string', 'max:80'];
        }

        return $rules;
    }
}

<?php

namespace App\Http\Requests\Portal\Matching;

use Illuminate\Foundation\Http\FormRequest;

class ActivateSponsorshipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [];
    }
}

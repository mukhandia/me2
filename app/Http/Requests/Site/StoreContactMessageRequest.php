<?php

namespace App\Http\Requests\Site;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactMessageRequest extends FormRequest
{
    public const INTERESTS = [
        'Volunteer',
        'Become a Mentor',
        'Partner With Us',
        'Sponsor a Child',
        'Church Communication Support',
        'Entrepreneurship Programs',
        'General Enquiry',
    ];

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'interest' => ['required', 'string', Rule::in(self::INTERESTS)],
            'message' => ['required', 'string', 'max:2000'],
        ];
    }
}

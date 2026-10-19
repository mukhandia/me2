<?php

namespace App\Http\Requests\Portal;

use App\Models\Church;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateChurchProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isChurch() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:160'],
            'denomination' => ['required', 'string', 'max:120'],
            'country' => ['required', 'string', 'max:80'],
            'county' => ['required', 'string', 'max:80'],
            'region' => ['required', 'string', 'max:80'],
            'town' => ['required', 'string', 'max:80'],
            'location' => ['required', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->user()?->id),
            ],
            'phone' => ['required', 'string', 'max:40'],
            'congregations_count' => ['required', 'integer', 'min:1', 'max:10000'],
            'membership_approx' => ['required', 'integer', 'min:1', 'max:1000000'],
            'contact_person' => ['required', 'string', 'max:120'],
            'senior_pastor' => ['required', 'string', 'max:120'],
            'senior_pastor_contact' => ['required', 'string', 'max:80'],
            'communication_lead' => ['required', 'string', 'max:120'],
            'communication_lead_contact' => ['required', 'string', 'max:80'],
            'communication_team_size' => ['required', 'integer', 'min:0', 'max:500'],
            'communication_channels' => ['required', 'array'],
            'communication_channels.*' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'That email is already used by another account.',
            'location.required' => 'Please provide the church physical location.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $channels = [];

        foreach (Church::COMMUNICATION_CHANNEL_KEYS as $key) {
            $channels[$key] = $this->boolean("communication_channels.{$key}");
        }

        $this->merge([
            'email' => strtolower((string) $this->input('email')),
            'communication_channels' => $channels,
            'website' => filled($this->input('website')) ? $this->input('website') : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function churchAttributes(): array
    {
        /** @var array<string, mixed> $data */
        $data = $this->safe()->all();

        return $data;
    }
}

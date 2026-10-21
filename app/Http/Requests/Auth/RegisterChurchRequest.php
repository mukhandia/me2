<?php

namespace App\Http\Requests\Auth;

use App\Geography\Support\RegistrationGeography;
use App\Http\Requests\Concerns\RequiresDataConsent;
use App\Models\Church;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterChurchRequest extends FormRequest
{
    use RequiresDataConsent;

    /**
     * @return array<string, string>
     */
    public static function communicationChannelLabels(): array
    {
        return Church::communicationChannelLabels();
    }

    public function authorize(): bool
    {
        return true;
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
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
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
            'country_id' => ['nullable', 'integer'],
            'county_id' => ['nullable', 'integer'],
            'region_id' => ['nullable', 'integer'],
            'denomination_id' => ['nullable', 'integer'],
            'password' => ['required', 'confirmed', Password::defaults()],
            ...$this->consentRules(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'An account with this email already exists. Please sign in instead.',
            'location.required' => 'Please provide the church physical location.',
            ...$this->consentMessages(),
        ];
    }

    protected function prepareForValidation(): void
    {
        $named = app(RegistrationGeography::class)->applyNames($this->all());
        $channels = [];

        foreach (Church::COMMUNICATION_CHANNEL_KEYS as $key) {
            $channels[$key] = $this->boolean("communication_channels.{$key}");
        }

        $this->merge([
            ...$named,
            'email' => strtolower((string) ($named['email'] ?? $this->input('email'))),
            'communication_channels' => $channels,
            'website' => filled($named['website'] ?? $this->input('website')) ? ($named['website'] ?? $this->input('website')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function churchAttributes(): array
    {
        /** @var array<string, mixed> $data */
        $data = $this->safe()->except([
            'password',
            'password_confirmation',
            'country_id',
            'county_id',
            'region_id',
            'denomination_id',
            'privacy_consent',
            'data_processing_consent',
        ]);

        return $data;
    }
}

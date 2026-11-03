<?php

namespace App\Http\Requests\Comic;

use App\Comic\Access\ComicApplication;
use App\Geography\Models\Region;
use App\Geography\Support\RegistrationGeography;
use App\Http\Requests\Concerns\RequiresDataConsent;
use App\Network\NetworkProfession;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreComicApplicationRequest extends FormRequest
{
    use RequiresDataConsent;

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
            'email' => ['required', 'email', 'max:255', Rule::unique(ComicApplication::class, 'email')],
            'church_name' => ['nullable', 'string', 'max:160'],
            'message' => ['nullable', 'string', 'max:2000'],
            'profession' => ['required', Rule::enum(NetworkProfession::class)],
            'expertise' => ['required', 'string', 'max:2000'],
            'experience' => ['required', 'string', 'max:5000'],
            'country' => ['required', 'string', 'max:80'],
            'county' => ['nullable', 'string', 'max:80'],
            'region' => ['required', 'string', 'max:80'],
            'country_id' => ['nullable', 'integer'],
            'county_id' => ['nullable', 'integer'],
            'region_id' => ['nullable', 'integer'],
            'availability' => ['required', Rule::in(array_keys(config('mentorship.availability')))],
            'support_areas' => ['required', 'array', 'min:1'],
            'support_areas.*' => ['string', Rule::in(array_keys(config('mentorship.areas')))],
            ...$this->consentRules(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return $this->consentMessages();
    }

    protected function prepareForValidation(): void
    {
        $input = app(RegistrationGeography::class)->applyNames($this->all());
        $areas = $input['support_areas'] ?? [];

        $this->merge([
            ...$input,
            'email' => strtolower((string) $this->input('email')),
            'church_name' => filled($this->input('church_name')) ? $this->input('church_name') : null,
            'support_areas' => is_array($areas) ? array_values($areas) : [],
        ]);
    }

    public function regionId(): ?int
    {
        $posted = $this->input('region_id');

        if (is_numeric($posted) && Region::query()->whereKey((int) $posted)->exists()) {
            return (int) $posted;
        }

        $resolved = app(RegistrationGeography::class)->regionIdFor(
            $this->string('country')->toString(),
            $this->string('region')->toString(),
        );

        return $resolved ? (int) $resolved : null;
    }
}

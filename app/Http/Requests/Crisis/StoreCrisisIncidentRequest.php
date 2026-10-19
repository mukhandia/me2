<?php

namespace App\Http\Requests\Crisis;

use App\Communication\Access;
use App\Communication\Permissions;
use App\Crisis\IncidentSeverity;
use App\Http\Requests\Communication\AuthorizesCommunicationScope;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCrisisIncidentRequest extends FormRequest
{
    use AuthorizesCommunicationScope;

    protected function prepareForValidation(): void
    {
        $this->prepareCommunicationScope();

        if ($this->input('crisis_plan_id') === '') {
            $this->merge(['crisis_plan_id' => null]);
        }

        if (is_string($this->input('channels_affected'))) {
            $this->merge(['channels_affected' => $this->lines('channels_affected')]);
        }
    }

    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && Access::allows($user, $this->permission(), $this->churchId(), $this->hubId());
    }

    protected function permission(): string
    {
        return Permissions::CRISIS_INCIDENTS_LOG;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:10000'],
            'severity' => ['required', Rule::enum(IncidentSeverity::class)],
            'occurred_at' => ['required', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'channels_affected' => ['nullable', 'array'],
            'channels_affected.*' => ['string', 'max:80'],
            'actions_taken' => ['nullable', 'string', 'max:10000'],
            'crisis_plan_id' => ['nullable', 'integer', 'exists:crisis_plans,id'],
            'church_id' => ['nullable', 'integer', 'exists:churches,id'],
            'hub_id' => ['nullable', 'integer'],
        ];
    }
}

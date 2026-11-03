<?php

namespace App\Http\Requests\Crisis;

use App\Communication\Access;
use App\Communication\Permissions;
use App\Crisis\PlanStatus;
use App\Http\Requests\Communication\AuthorizesCommunicationScope;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveCrisisPlanRequest extends FormRequest
{
    use AuthorizesCommunicationScope;

    protected function prepareForValidation(): void
    {
        $this->prepareCommunicationScope();
    }

    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && Access::allows($user, $this->permission(), $this->churchId(), $this->hubId());
    }

    protected function permission(): string
    {
        return Permissions::CRISIS_MANAGE;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'status' => ['required', Rule::enum(PlanStatus::class)],
            'purpose' => ['nullable', 'string', 'max:5000'],
            'spokesperson' => ['nullable', 'string', 'max:180'],
            'holding_statement' => ['nullable', 'string', 'max:10000'],
            'internal_alert_process' => ['nullable', 'string', 'max:10000'],
            'audience_notes' => ['nullable', 'string', 'max:5000'],
            'church_id' => ['nullable', 'integer', 'exists:churches,id'],
            'hub_id' => ['nullable', 'integer'],
        ];
    }
}

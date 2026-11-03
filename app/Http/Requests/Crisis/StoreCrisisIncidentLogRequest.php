<?php

namespace App\Http\Requests\Crisis;

use App\Crisis\IncidentStatus;
use App\Models\Crisis\CrisisIncident;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCrisisIncidentLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $incident = $this->route('incident');

        return $user instanceof User
            && $incident instanceof CrisisIncident
            && $user->can('log', $incident);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'entry' => ['required', 'string', 'max:10000'],
            'status' => ['nullable', Rule::enum(IncidentStatus::class)],
            'actions_taken' => ['nullable', 'string', 'max:10000'],
        ];
    }

    protected function failedAuthorization(): void
    {
        $user = $this->user();
        $incident = $this->route('incident');

        if ($user instanceof User && $incident instanceof CrisisIncident && $user->can('view', $incident)) {
            abort(403);
        }

        abort(404);
    }
}

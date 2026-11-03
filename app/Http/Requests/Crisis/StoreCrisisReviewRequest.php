<?php

namespace App\Http\Requests\Crisis;

use App\Models\Crisis\CrisisIncident;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class StoreCrisisReviewRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if ($this->input('conducted_at') === '') {
            $this->merge(['conducted_at' => null]);
        }
    }

    public function authorize(): bool
    {
        $user = $this->user();
        $incident = $this->route('incident');

        return $user instanceof User
            && $incident instanceof CrisisIncident
            && $user->can('review', $incident);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'summary' => ['required', 'string', 'max:10000'],
            'what_worked' => ['nullable', 'string', 'max:10000'],
            'what_to_improve' => ['nullable', 'string', 'max:10000'],
            'follow_up_actions' => ['nullable', 'string', 'max:10000'],
            'conducted_at' => ['nullable', 'date'],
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

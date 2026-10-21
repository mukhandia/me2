<?php

namespace App\Http\Requests\Ai;

use App\Ai\AiTask;
use App\Comic\Access\ComicPermission;
use App\Comic\Access\ComicScope;
use App\Models\User;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GenerateAiDraftRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user instanceof User && $user->can(ComicPermission::AI_USE);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'task' => ['required', Rule::in(AiTask::values())],
            'input' => ['required', 'string', 'max:20000'],
            'church_id' => ['nullable', 'integer', 'exists:churches,id'],
            'language' => ['nullable', 'string', 'max:40'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator): void {
            $task = AiTask::tryFrom((string) $this->input('task'));
            $user = $this->user();

            if (! $task instanceof AiTask || ! $user instanceof User) {
                return;
            }

            if ($task->needsChurchAggregates() && ! $this->filled('church_id')) {
                $validator->errors()->add('church_id', __('Choose a church so the assistant can use that church\'s aggregated results.'));
            }

            if ($this->filled('church_id') && ! app(ComicScope::class)->allowsChurch($user, $this->integer('church_id'))) {
                $validator->errors()->add('church_id', __('That church is outside your scope.'));
            }
        });
    }

    protected function failedAuthorization(): void
    {
        abort(403);
    }
}

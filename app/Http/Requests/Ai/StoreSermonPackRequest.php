<?php

namespace App\Http\Requests\Ai;

use App\Comic\Access\ComicPermission;
use App\Comic\Access\ComicScope;
use App\Models\User;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class StoreSermonPackRequest extends FormRequest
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
        $max = (int) config('ai.speech.max_kilobytes', 20480);

        return [
            'church_id' => ['required', 'integer', 'exists:churches,id'],
            'transcript' => ['nullable', 'string', 'max:20000'],
            'audio' => ['nullable', 'file', 'extensions:mp3,m4a,wav', 'max:'.$max],
            'language' => ['nullable', 'string', 'max:40'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'audio.extensions' => __('The sermon audio must be an MP3, M4A, or WAV file.'),
            'audio.max' => __('The sermon audio must be :max kilobytes or smaller.'),
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $user = $this->user();

            if (! $this->filled('transcript') && ! $this->hasFile('audio')) {
                $validator->errors()->add('transcript', __('Provide a transcript or an audio file.'));
            }

            if ($user instanceof User && $this->filled('church_id') && ! app(ComicScope::class)->allowsChurch($user, $this->integer('church_id'))) {
                $validator->errors()->add('church_id', __('That church is outside your scope.'));
            }
        });
    }

    protected function failedAuthorization(): void
    {
        abort(403);
    }
}

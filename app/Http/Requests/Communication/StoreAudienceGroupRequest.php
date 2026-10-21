<?php

namespace App\Http\Requests\Communication;

use App\Comic\Access\ComicScope;
use App\Communication\Access;
use App\Communication\Permissions;
use App\Models\User;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAudienceGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->canRecord();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'church_id' => ['required', 'integer', 'exists:churches,id'],
            'name' => [
                'required',
                'string',
                'max:80',
                'not_regex:/@/',
                Rule::unique('audience_groups', 'name')->where('church_id', $this->integer('church_id')),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.not_regex' => __('Use a broad group name, not a person\'s contact.'),
            'name.unique' => __('That audience group already exists for this church.'),
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $user = $this->user();

            if ($user instanceof User && $this->filled('church_id') && ! app(ComicScope::class)->allowsChurch($user, $this->integer('church_id'))) {
                $validator->errors()->add('church_id', __('That church is outside your scope.'));
            }
        });
    }

    protected function failedAuthorization(): void
    {
        abort(403);
    }

    private function canRecord(): bool
    {
        $user = $this->user();

        if (! $user instanceof User) {
            return false;
        }

        $churchId = $this->filled('church_id') ? $this->integer('church_id') : null;

        return Access::allows($user, Permissions::CONTENT_DRAFT, $churchId)
            || Access::allows($user, Permissions::CONTENT_ANALYTICS, $churchId);
    }
}

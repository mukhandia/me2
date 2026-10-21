<?php

namespace App\Http\Requests\Communication;

use App\Comic\Access\ComicScope;
use App\Communication\Access;
use App\Communication\Permissions;
use App\Models\Communication\AudienceGroup;
use App\Models\User;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class StoreAudienceObservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user instanceof User) {
            return false;
        }

        $churchId = $this->filled('church_id') ? $this->integer('church_id') : null;

        return Access::allows($user, Permissions::CONTENT_DRAFT, $churchId)
            || Access::allows($user, Permissions::CONTENT_ANALYTICS, $churchId);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'church_id' => ['required', 'integer', 'exists:churches,id'],
            'audience_group_id' => ['nullable', 'integer', 'exists:audience_groups,id'],
            'channel' => ['required', 'string', 'max:80'],
            'content_type' => ['required', 'string', 'max:80'],
            'campaign' => ['nullable', 'string', 'max:120'],
            'reach' => ['required', 'integer', 'min:0'],
            'engagement' => ['required', 'integer', 'min:0'],
            'clicks' => ['required', 'integer', 'min:0'],
            'recorded_on' => ['required', 'date'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $user = $this->user();

            if ($user instanceof User && $this->filled('church_id') && ! app(ComicScope::class)->allowsChurch($user, $this->integer('church_id'))) {
                $validator->errors()->add('church_id', __('That church is outside your scope.'));
            }

            if (! $this->filled('audience_group_id') || ! $this->filled('church_id')) {
                return;
            }

            $belongs = AudienceGroup::query()
                ->whereKey($this->integer('audience_group_id'))
                ->where('church_id', $this->integer('church_id'))
                ->exists();

            if (! $belongs) {
                $validator->errors()->add('audience_group_id', __('That group is outside this church.'));
            }
        });
    }

    protected function failedAuthorization(): void
    {
        abort(403);
    }
}

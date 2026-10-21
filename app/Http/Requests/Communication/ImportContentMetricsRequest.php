<?php

namespace App\Http\Requests\Communication;

use App\Communication\Access;
use App\Communication\Permissions;
use App\Models\Communication\ContentItem;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class ImportContentMetricsRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $item = $this->route('contentItem');

        return $user instanceof User
            && $item instanceof ContentItem
            && Access::allows($user, Permissions::CONTENT_ANALYTICS, $item->church_id, $item->hub_id);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'rows' => ['required', 'array', 'min:1', 'max:100'],
            'rows.*.channel' => ['required', 'string', 'max:80'],
            'rows.*.reach' => ['required', 'integer', 'min:0'],
            'rows.*.engagement' => ['required', 'integer', 'min:0'],
            'rows.*.clicks' => ['required', 'integer', 'min:0'],
            'rows.*.recorded_on' => ['required', 'date'],
            'rows.*.provider' => ['nullable', 'string', 'max:80'],
            'rows.*.external_id' => ['nullable', 'string', 'max:120'],
        ];
    }

    protected function failedAuthorization(): void
    {
        abort(403);
    }
}

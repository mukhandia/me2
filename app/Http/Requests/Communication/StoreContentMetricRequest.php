<?php

namespace App\Http\Requests\Communication;

use App\Communication\Access;
use App\Communication\Permissions;
use App\Models\Communication\ContentItem;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class StoreContentMetricRequest extends FormRequest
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
            'channel' => ['required', 'string', 'max:80'],
            'reach' => ['required', 'integer', 'min:0'],
            'engagement' => ['required', 'integer', 'min:0'],
            'clicks' => ['required', 'integer', 'min:0'],
            'recorded_on' => ['required', 'date'],
        ];
    }

    protected function failedAuthorization(): void
    {
        $user = $this->user();
        $item = $this->route('contentItem');

        if ($user instanceof User && $item instanceof ContentItem && $user->can('view', $item)) {
            abort(403);
        }

        abort(404);
    }
}

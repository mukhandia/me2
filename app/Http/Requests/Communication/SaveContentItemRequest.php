<?php

namespace App\Http\Requests\Communication;

use App\Communication\Access;
use App\Communication\HubLocator;
use App\Communication\Permissions;
use App\Models\Communication\CommunicationProject;
use App\Models\Communication\ContentItem;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class SaveContentItemRequest extends FormRequest
{
    use AuthorizesCommunicationScope;

    protected function prepareForValidation(): void
    {
        $this->prepareCommunicationScope();

        if ($this->input('communication_project_id') === '') {
            $this->merge(['communication_project_id' => null]);
        }
    }

    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user instanceof User) {
            return false;
        }

        $contentItem = $this->route('contentItem');

        if ($contentItem instanceof ContentItem) {
            return $user->can('update', $contentItem)
                && Access::allows($user, Permissions::CONTENT_VIEW, $this->targetChurchId($contentItem), $this->targetHubId($contentItem));
        }

        return Access::allows($user, Permissions::CONTENT_DRAFT, $this->churchId(), $this->hubId());
    }

    protected function permission(): string
    {
        return $this->route('contentItem') instanceof ContentItem
            ? Permissions::CONTENT_VIEW
            : Permissions::CONTENT_DRAFT;
    }

    protected function failedAuthorization(): void
    {
        $user = $this->user();
        $contentItem = $this->route('contentItem');

        if ($user instanceof User && $contentItem instanceof ContentItem && $user->can('view', $contentItem)) {
            abort(403);
        }

        parent::failedAuthorization();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'channel' => ['required', 'string', 'max:80'],
            'audience' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'body' => ['nullable', 'string', 'max:20000'],
            'scheduled_for' => ['nullable', 'date'],
            'analytics_notes' => ['nullable', 'string', 'max:10000'],
            'communication_project_id' => ['nullable', 'integer', 'exists:communication_projects,id'],
            'church_id' => ['nullable', 'integer', 'exists:churches,id'],
            'hub_id' => HubLocator::idRules(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function contentAttributes(ContentItem|CommunicationProject|null $existing = null): array
    {
        $attributes = $this->safe()->only([
            'title',
            'channel',
            'audience',
            'summary',
            'body',
            'scheduled_for',
            'analytics_notes',
            'communication_project_id',
            'church_id',
            'hub_id',
        ]);

        if ($existing instanceof ContentItem) {
            $attributes['church_id'] = $this->exists('church_id') ? $attributes['church_id'] : $existing->church_id;
            $attributes['hub_id'] = $this->exists('hub_id') ? $attributes['hub_id'] : $existing->hub_id;
        }

        return $attributes;
    }

    private function targetChurchId(ContentItem $contentItem): ?int
    {
        return $this->exists('church_id') ? $this->churchId() : $contentItem->church_id;
    }

    private function targetHubId(ContentItem $contentItem): ?int
    {
        return $this->exists('hub_id') ? $this->hubId() : $contentItem->hub_id;
    }
}

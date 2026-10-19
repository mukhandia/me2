<?php

namespace App\Policies\Communication;

use App\Communication\Access;
use App\Communication\ContentStatus;
use App\Communication\Permissions;
use App\Models\Communication\ContentItem;
use App\Models\User;
use App\Policies\Communication\Concerns\AuthorizesScopedRecord;

class ContentItemPolicy
{
    use AuthorizesScopedRecord;

    public function viewAny(User $user): bool
    {
        return Access::canAny($user, Permissions::CONTENT_VIEW);
    }

    public function view(User $user, ContentItem $contentItem): bool
    {
        return $this->allows($user, Permissions::CONTENT_VIEW, $contentItem);
    }

    public function create(User $user): bool
    {
        return Access::canAny($user, Permissions::CONTENT_DRAFT);
    }

    public function update(User $user, ContentItem $contentItem): bool
    {
        $permission = match ($contentItem->status) {
            ContentStatus::Idea, ContentStatus::Draft => Permissions::CONTENT_DRAFT,
            ContentStatus::Review => Permissions::CONTENT_REVIEW,
            ContentStatus::Approval => Permissions::CONTENT_APPROVE,
            ContentStatus::Scheduled => Permissions::CONTENT_PUBLISH,
            ContentStatus::Published, ContentStatus::Analytics => Permissions::CONTENT_ANALYTICS,
        };

        return $this->allows($user, $permission, $contentItem);
    }

    public function archive(User $user, ContentItem $contentItem): bool
    {
        return $this->allows($user, Permissions::CONTENT_ARCHIVE, $contentItem);
    }
}

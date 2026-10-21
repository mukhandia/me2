<?php

namespace App\Communication;

use App\Models\Communication\ContentItem;
use App\Models\Communication\ContentTransition;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class ContentWorkflow
{
    public const ACTION_DRAFTED = 'drafted';

    public const ACTION_SUBMITTED = 'submitted_for_review';

    public const ACTION_REVIEWED = 'reviewed';

    public const ACTION_CHANGES_REQUESTED = 'changes_requested';

    public const ACTION_APPROVED = 'approved';

    public const ACTION_REJECTED = 'approval_rejected';

    public const ACTION_PUBLISHED = 'published';

    public const ACTION_UNSCHEDULED = 'unscheduled';

    public const ACTION_ANALYTICS = 'analytics_recorded';

    public const ACTION_ARCHIVED = 'archived';

    public const ACTION_RESTORED = 'restored';

    /**
     * @var array<string, list<string>>
     */
    public const TRANSITIONS = [
        'idea' => ['draft'],
        'draft' => ['review'],
        'review' => ['approval', 'draft'],
        'approval' => ['scheduled', 'draft'],
        'scheduled' => ['published', 'approval'],
        'published' => ['analytics'],
        'analytics' => [],
    ];

    public function permissionFor(ContentStatus $from, ContentStatus $to): ?string
    {
        return match ($from->value.'->'.$to->value) {
            'idea->draft', 'draft->review' => Permissions::CONTENT_DRAFT,
            'review->approval', 'review->draft' => Permissions::CONTENT_REVIEW,
            'approval->scheduled', 'approval->draft' => Permissions::CONTENT_APPROVE,
            'scheduled->published', 'scheduled->approval' => Permissions::CONTENT_PUBLISH,
            'published->analytics' => Permissions::CONTENT_ANALYTICS,
            default => null,
        };
    }

    public function actionFor(ContentStatus $from, ContentStatus $to): string
    {
        return match ($from->value.'->'.$to->value) {
            'idea->draft' => self::ACTION_DRAFTED,
            'draft->review' => self::ACTION_SUBMITTED,
            'review->approval' => self::ACTION_REVIEWED,
            'review->draft' => self::ACTION_CHANGES_REQUESTED,
            'approval->scheduled' => self::ACTION_APPROVED,
            'approval->draft' => self::ACTION_REJECTED,
            'scheduled->published' => self::ACTION_PUBLISHED,
            'scheduled->approval' => self::ACTION_UNSCHEDULED,
            'published->analytics' => self::ACTION_ANALYTICS,
            default => 'transitioned',
        };
    }

    public function transition(ContentItem $item, ContentStatus $to, User $user, ?string $notes = null, ?Carbon $scheduledFor = null): ContentItem
    {
        $from = $item->status;

        if ($item->archived_at !== null) {
            throw ValidationException::withMessages([
                'to_status' => 'Restore this content before changing its workflow status.',
            ]);
        }

        if (! in_array($to->value, self::TRANSITIONS[$from->value] ?? [], true)) {
            throw InvalidContentTransition::forStatuses($from, $to);
        }

        $permission = $this->permissionFor($from, $to);

        if ($permission === null || ! Access::allows($user, $permission, $item->church_id, $item->hub_id)) {
            throw new AuthorizationException('You cannot move this content to that status.');
        }

        if ($to === ContentStatus::Draft && blank($item->body)) {
            throw ValidationException::withMessages([
                'body' => 'Add the content body before moving it to draft.',
            ]);
        }

        if ($to === ContentStatus::Scheduled) {
            $when = $scheduledFor ?? $item->scheduled_for;

            if ($when === null) {
                throw ValidationException::withMessages([
                    'scheduled_for' => 'Choose a publish date before scheduling this content.',
                ]);
            }

            $item->scheduled_for = $when;
        }

        if ($to === ContentStatus::Published) {
            $this->guardAiPublication($item);
            $item->published_at = now();
        }

        if ($from === ContentStatus::Approval && $to === ContentStatus::Scheduled) {
            $item->human_approved_at = now();
        }

        if ($to === ContentStatus::Analytics && filled($notes)) {
            $item->analytics_notes = $notes;
        }

        $item->status = $to;
        $item->updated_by = $user->id;
        $item->save();

        $this->log($item, $user, $from, $to, $this->actionFor($from, $to), $notes);

        return $item->refresh();
    }

    public function publishByScheduler(ContentItem $item): ContentItem
    {
        $this->guardAiPublication($item);

        $from = $item->status;
        $item->status = ContentStatus::Published;
        $item->published_at = now();
        $item->save();

        $this->log($item, null, $from, ContentStatus::Published, self::ACTION_PUBLISHED, __('Published on the scheduled date.'));

        return $item->refresh();
    }

    public function archive(ContentItem $item, User $user, ?string $notes = null): ContentItem
    {
        if (! Access::allows($user, Permissions::CONTENT_ARCHIVE, $item->church_id, $item->hub_id)) {
            throw new AuthorizationException('You cannot archive this content.');
        }

        if ($item->archived_at === null) {
            $item->archived_at = now();
            $item->updated_by = $user->id;
            $item->save();
            $this->log($item, $user, $item->status, $item->status, self::ACTION_ARCHIVED, $notes);
        }

        return $item->refresh();
    }

    public function restore(ContentItem $item, User $user, ?string $notes = null): ContentItem
    {
        if (! Access::allows($user, Permissions::CONTENT_ARCHIVE, $item->church_id, $item->hub_id)) {
            throw new AuthorizationException('You cannot restore this content.');
        }

        if ($item->archived_at !== null) {
            $item->archived_at = null;
            $item->updated_by = $user->id;
            $item->save();
            $this->log($item, $user, $item->status, $item->status, self::ACTION_RESTORED, $notes);
        }

        return $item->refresh();
    }

    private function guardAiPublication(ContentItem $item): void
    {
        if ($item->ai_generated && $item->human_approved_at === null) {
            throw ValidationException::withMessages([
                'to_status' => __('AI-generated content must be reviewed and approved by a person before it can be published.'),
            ]);
        }
    }

    private function log(ContentItem $item, ?User $user, ContentStatus $from, ContentStatus $to, string $action, ?string $notes): void
    {
        ContentTransition::query()->create([
            'content_item_id' => $item->id,
            'user_id' => $user?->id,
            'from_status' => $from,
            'to_status' => $to,
            'action' => $action,
            'notes' => $notes,
        ]);
    }
}

<?php

namespace App\Communication;

use App\Models\Communication\ContentItem;
use Illuminate\Validation\ValidationException;

class PublishDueContent
{
    public function __construct(
        private ContentWorkflow $workflow,
        private ScheduleNotifications $notifications,
    ) {}

    public function publishDue(): int
    {
        $published = 0;

        ContentItem::query()
            ->where('status', ContentStatus::Scheduled->value)
            ->whereNotNull('scheduled_for')
            ->where('scheduled_for', '<=', now())
            ->whereNull('archived_at')
            ->orderBy('id')
            ->each(function (ContentItem $item) use (&$published): void {
                try {
                    $this->workflow->publishByScheduler($item);
                } catch (ValidationException) {
                    return;
                }

                $this->notifications->published($item->fresh());
                $published++;
            });

        return $published;
    }
}

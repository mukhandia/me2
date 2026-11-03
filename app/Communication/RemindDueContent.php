<?php

namespace App\Communication;

use App\Models\Communication\ContentItem;

class RemindDueContent
{
    public function __construct(private ScheduleNotifications $notifications) {}

    public function remindDue(): int
    {
        $sent = 0;

        ContentItem::query()
            ->with(['creator', 'church.user'])
            ->where('status', ContentStatus::Scheduled->value)
            ->whereNull('archived_at')
            ->whereNull('schedule_reminded_at')
            ->whereBetween('scheduled_for', [now(), now()->addDay()])
            ->orderBy('id')
            ->each(function (ContentItem $item) use (&$sent): void {
                $this->notifications->reminder($item);
                $item->forceFill(['schedule_reminded_at' => now()])->save();
                $sent++;
            });

        return $sent;
    }
}

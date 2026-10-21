<?php

namespace App\Services\Events;

use App\Enums\Events\ProgrammeEventType;
use App\Geography\Models\HubCalendarEntry;
use App\Geography\Models\HubEvent;
use App\Models\ProgrammeEvent;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * One calendar over programme events plus hub events and hub calendar
 * entries that are not already linked to a programme event.
 */
class ProgrammeCalendar
{
    /**
     * @return Collection<int, array{key: string, title: string, type: string, type_label: string, starts_at: CarbonInterface, ends_at: ?CarbonInterface, location: ?string, summary: ?string, hub_name: ?string, hub_url: ?string, course_title: ?string, course_url: ?string, show_url: string, register_url: ?string}>
     */
    public function items(?CarbonInterface $from = null, ?CarbonInterface $until = null): Collection
    {
        $from ??= now()->startOfMonth();
        $until ??= now()->addMonths(3)->endOfMonth();

        $linkedHubEvents = ProgrammeEvent::query()->whereNotNull('hub_event_id')->pluck('hub_event_id');
        $linkedCalendar = ProgrammeEvent::query()->whereNotNull('hub_calendar_entry_id')->pluck('hub_calendar_entry_id');

        $items = ProgrammeEvent::query()
            ->published()
            ->with(['hub', 'course'])
            ->where('starts_at', '>=', $from)
            ->where('starts_at', '<=', $until)
            ->get()
            ->map(fn (ProgrammeEvent $event) => [
                'key' => $event->subjectKey(),
                'title' => $event->title,
                'type' => $event->type->value,
                'type_label' => $event->type->label(),
                'starts_at' => $event->starts_at,
                'ends_at' => $event->ends_at,
                'location' => $event->location,
                'summary' => $event->summary,
                'hub_name' => $event->hub?->name,
                'hub_url' => $event->hub ? route('hubs.show', $event->hub) : null,
                'course_title' => $event->course?->title,
                'course_url' => $event->course ? route('learning.courses.show', $event->course) : null,
                'show_url' => route('events.show', $event),
                'register_url' => route('events.register', $event),
            ]);

        $hubEvents = HubEvent::query()
            ->with('hub')
            ->whereNotIn('id', $linkedHubEvents->all() ?: [0])
            ->where('starts_at', '>=', $from)
            ->where('starts_at', '<=', $until)
            ->get()
            ->map(fn (HubEvent $event) => [
                'key' => 'hub-event:'.$event->id,
                'title' => $event->title,
                'type' => ProgrammeEventType::RegionalHubActivity->value,
                'type_label' => ProgrammeEventType::RegionalHubActivity->label(),
                'starts_at' => $event->starts_at,
                'ends_at' => $event->ends_at,
                'location' => $event->location,
                'summary' => $event->description,
                'hub_name' => $event->hub?->name,
                'hub_url' => $event->hub ? route('hubs.show', $event->hub) : null,
                'course_title' => null,
                'course_url' => null,
                'show_url' => route('events.hub-event', $event),
                'register_url' => route('events.hub-event.register', $event),
            ]);

        $calendarEntries = HubCalendarEntry::query()
            ->with('hub')
            ->whereNotIn('id', $linkedCalendar->all() ?: [0])
            ->where('starts_at', '>=', $from)
            ->where('starts_at', '<=', $until)
            ->get()
            ->map(fn (HubCalendarEntry $entry) => [
                'key' => 'hub-calendar:'.$entry->id,
                'title' => $entry->title,
                'type' => ProgrammeEventType::RegionalHubActivity->value,
                'type_label' => ProgrammeEventType::RegionalHubActivity->label(),
                'starts_at' => $entry->starts_at,
                'ends_at' => $entry->ends_at,
                'location' => $entry->location,
                'summary' => $entry->notes,
                'hub_name' => $entry->hub?->name,
                'hub_url' => $entry->hub ? route('hubs.show', $entry->hub) : null,
                'course_title' => null,
                'course_url' => null,
                'show_url' => route('events.hub-calendar', $entry),
                'register_url' => route('events.hub-calendar.register', $entry),
            ]);

        return $items->concat($hubEvents)->concat($calendarEntries)->sortBy('starts_at')->values();
    }
}

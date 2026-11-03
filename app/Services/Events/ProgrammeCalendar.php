<?php

namespace App\Services\Events;

use App\Enums\Events\CalendarFilter;
use App\Enums\Events\CalendarLayer;
use App\Enums\Events\ProgrammeEventType;
use App\Geography\Models\ChurchPlacement;
use App\Geography\Models\HubCalendarEntry;
use App\Geography\Models\HubEvent;
use App\Mentorship\Models\MentorshipSession;
use App\Models\ProgrammeEvent;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

/**
 * One calendar over platform events, church events, hub activities,
 * and mentorship sessions the viewer is allowed to see.
 */
class ProgrammeCalendar
{
    public function __construct(private readonly CalendarVisibility $visibility) {}

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function items(?User $viewer, CalendarFilter $filter, ?CarbonInterface $from = null, ?CarbonInterface $until = null): Collection
    {
        $from ??= now()->startOfMonth();
        $until ??= now()->addMonths(3)->endOfMonth();

        $items = $this->programmeEvents($viewer, $from, $until)
            ->concat($this->hubEvents($from, $until))
            ->concat($this->hubCalendarEntries($from, $until))
            ->concat($this->mentorshipSessions($viewer, $from, $until));

        return $items
            ->filter(fn (array $item) => $this->matches($item, $filter, $viewer))
            ->sortBy('starts_at')
            ->values();
    }

    /**
     * @return list<array{date: Carbon, in_month: bool, items: Collection<int, array<string, mixed>>}>
     */
    public function monthCells(CarbonInterface $month, Collection $items): array
    {
        $start = $month->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY);
        $end = $month->copy()->endOfMonth()->endOfWeek(Carbon::MONDAY);
        $byDay = $items->groupBy(fn (array $item) => $item['starts_at']->toDateString());
        $cells = [];

        for ($day = $start->copy(); $day->lte($end); $day->addDay()) {
            $cells[] = [
                'date' => $day->copy(),
                'in_month' => $day->month === $month->month,
                'items' => $byDay->get($day->toDateString(), collect()),
            ];
        }

        return $cells;
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function programmeEvents(?User $viewer, CarbonInterface $from, CarbonInterface $until): Collection
    {
        $churchIds = $viewer ? $this->visibility->churchIds($viewer) : [];
        $seesAll = $viewer ? $this->visibility->seesAll($viewer) : false;

        $events = ProgrammeEvent::query()
            ->published()
            ->with(['hub', 'course', 'church'])
            ->where('type', '!=', ProgrammeEventType::MentorshipSession->value)
            ->where('starts_at', '>=', $from)
            ->where('starts_at', '<=', $until)
            ->where(function ($query) use ($churchIds, $seesAll) {
                $query->where('is_public', true)
                    ->orWhere('layer', '!=', CalendarLayer::Church->value);

                if ($seesAll) {
                    $query->orWhere('layer', CalendarLayer::Church->value);
                } elseif ($churchIds !== []) {
                    $query->orWhere(function ($inner) use ($churchIds) {
                        $inner->where('layer', CalendarLayer::Church->value)
                            ->whereIn('church_id', $churchIds);
                    });
                }
            })
            ->get()
            ->filter(fn (ProgrammeEvent $event) => $this->visibility->canSeeProgrammeEvent($viewer, $event));

        $regions = $this->churchRegions($events->pluck('church_id')->filter()->all());

        return $events->map(function (ProgrammeEvent $event) use ($regions) {
            $regionId = $event->hub?->region_id
                ? (int) $event->hub->region_id
                : ($regions[(int) $event->church_id] ?? null);

            return $this->row(
                key: $event->subjectKey(),
                title: $event->title,
                type: $event->type->value,
                typeLabel: $event->type->label(),
                layer: $event->layer->value,
                layerLabel: $event->layer->label(),
                startsAt: $event->starts_at,
                endsAt: $event->ends_at,
                location: $event->location,
                summary: $event->summary,
                hubName: $event->hub?->name,
                hubUrl: $event->hub ? route('hubs.show', $event->hub) : null,
                courseTitle: $event->course?->title,
                courseUrl: $event->course ? route('learning.courses.show', $event->course) : null,
                showUrl: route('events.show', $event),
                registerUrl: route('events.register', $event),
                churchId: $event->church_id ? (int) $event->church_id : null,
                churchName: $event->church?->name,
                regionId: $regionId,
            );
        })->values();
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function hubEvents(CarbonInterface $from, CarbonInterface $until): Collection
    {
        $linked = ProgrammeEvent::query()->whereNotNull('hub_event_id')->pluck('hub_event_id');

        return HubEvent::query()
            ->with('hub')
            ->whereNotIn('id', $linked->all() ?: [0])
            ->where('starts_at', '>=', $from)
            ->where('starts_at', '<=', $until)
            ->get()
            ->map(fn (HubEvent $event) => $this->row(
                key: 'hub-event:'.$event->id,
                title: $event->title,
                type: ProgrammeEventType::RegionalHubActivity->value,
                typeLabel: ProgrammeEventType::RegionalHubActivity->label(),
                layer: CalendarLayer::Region->value,
                layerLabel: CalendarLayer::Region->label(),
                startsAt: $event->starts_at,
                endsAt: $event->ends_at,
                location: $event->location,
                summary: $event->description,
                hubName: $event->hub?->name,
                hubUrl: $event->hub ? route('hubs.show', $event->hub) : null,
                courseTitle: null,
                courseUrl: null,
                showUrl: route('events.hub-event', $event),
                registerUrl: route('events.hub-event.register', $event),
                churchId: null,
                churchName: null,
                regionId: $event->hub?->region_id ? (int) $event->hub->region_id : null,
            ));
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function hubCalendarEntries(CarbonInterface $from, CarbonInterface $until): Collection
    {
        $linked = ProgrammeEvent::query()->whereNotNull('hub_calendar_entry_id')->pluck('hub_calendar_entry_id');

        return HubCalendarEntry::query()
            ->with('hub')
            ->whereNotIn('id', $linked->all() ?: [0])
            ->where('starts_at', '>=', $from)
            ->where('starts_at', '<=', $until)
            ->get()
            ->map(fn (HubCalendarEntry $entry) => $this->row(
                key: 'hub-calendar:'.$entry->id,
                title: $entry->title,
                type: ProgrammeEventType::RegionalHubActivity->value,
                typeLabel: ProgrammeEventType::RegionalHubActivity->label(),
                layer: CalendarLayer::Region->value,
                layerLabel: CalendarLayer::Region->label(),
                startsAt: $entry->starts_at,
                endsAt: $entry->ends_at,
                location: $entry->location,
                summary: $entry->notes,
                hubName: $entry->hub?->name,
                hubUrl: $entry->hub ? route('hubs.show', $entry->hub) : null,
                courseTitle: null,
                courseUrl: null,
                showUrl: route('events.hub-calendar', $entry),
                registerUrl: route('events.hub-calendar.register', $entry),
                churchId: null,
                churchName: null,
                regionId: $entry->hub?->region_id ? (int) $entry->hub->region_id : null,
            ));
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function mentorshipSessions(?User $viewer, CarbonInterface $from, CarbonInterface $until): Collection
    {
        if ($viewer === null) {
            return collect();
        }

        return MentorshipSession::query()
            ->with('supportRequest.assignee')
            ->where('starts_at', '>=', $from)
            ->where('starts_at', '<=', $until)
            ->whereHas('supportRequest', function ($query) use ($viewer) {
                $query->where('user_id', $viewer->id)
                    ->orWhereHas('assignee', fn ($assignee) => $assignee->where('user_id', $viewer->id));
            })
            ->get()
            ->filter(fn (MentorshipSession $session) => $this->visibility->canSeeSession($viewer, $session))
            ->map(function (MentorshipSession $session) {
                $request = $session->supportRequest;

                return $this->row(
                    key: 'mentorship:'.$session->id,
                    title: $session->displayTitle(),
                    type: ProgrammeEventType::MentorshipSession->value,
                    typeLabel: ProgrammeEventType::MentorshipSession->label(),
                    layer: 'mentorship',
                    layerLabel: __('Mentorship'),
                    startsAt: $session->starts_at,
                    endsAt: $session->ends_at,
                    location: $session->location ?: $request?->location,
                    summary: $session->notes,
                    hubName: null,
                    hubUrl: null,
                    courseTitle: null,
                    courseUrl: null,
                    showUrl: route('events.mentorship', $session),
                    registerUrl: null,
                    churchId: $request?->church_id ? (int) $request->church_id : null,
                    churchName: null,
                    regionId: $request?->region_id ? (int) $request->region_id : null,
                );
            })
            ->values();
    }

    /**
     * @param  list<int>  $churchIds
     * @return array<int, int>
     */
    private function churchRegions(array $churchIds): array
    {
        if ($churchIds === [] || ! Schema::hasTable('church_placements')) {
            return [];
        }

        return ChurchPlacement::query()
            ->whereIn('church_id', $churchIds)
            ->whereNotNull('region_id')
            ->pluck('region_id', 'church_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /**
     * @param  array<string, mixed>  $item
     */
    private function matches(array $item, CalendarFilter $filter, ?User $viewer): bool
    {
        $churchIds = $viewer ? $this->visibility->churchIds($viewer) : [];
        $regionIds = $viewer ? $this->visibility->regionIds($viewer) : [];

        return match ($filter) {
            CalendarFilter::All => true,
            CalendarFilter::Me2 => $item['layer'] === CalendarLayer::Me2->value,
            CalendarFilter::Comic => $item['layer'] === CalendarLayer::Comic->value,
            CalendarFilter::Church => $item['layer'] === CalendarLayer::Church->value
                && $item['church_id'] !== null
                && in_array($item['church_id'], $churchIds, true),
            CalendarFilter::Region => $item['region_id'] !== null && in_array($item['region_id'], $regionIds, true),
            CalendarFilter::Training => $item['type'] === ProgrammeEventType::Training->value
                || $item['layer'] === CalendarLayer::Training->value,
            CalendarFilter::Events => $item['type'] !== ProgrammeEventType::Training->value
                && $item['type'] !== ProgrammeEventType::MentorshipSession->value
                && $item['layer'] !== CalendarLayer::Training->value
                && $item['layer'] !== 'mentorship',
            CalendarFilter::Mentorship => $item['layer'] === 'mentorship',
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function row(
        string $key,
        string $title,
        string $type,
        string $typeLabel,
        string $layer,
        string $layerLabel,
        mixed $startsAt,
        mixed $endsAt,
        ?string $location,
        ?string $summary,
        ?string $hubName,
        ?string $hubUrl,
        ?string $courseTitle,
        ?string $courseUrl,
        string $showUrl,
        ?string $registerUrl,
        ?int $churchId,
        ?string $churchName,
        ?int $regionId,
    ): array {
        return [
            'key' => $key,
            'title' => $title,
            'type' => $type,
            'type_label' => $typeLabel,
            'layer' => $layer,
            'layer_label' => $layerLabel,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'location' => $location,
            'summary' => $summary,
            'hub_name' => $hubName,
            'hub_url' => $hubUrl,
            'course_title' => $courseTitle,
            'course_url' => $courseUrl,
            'show_url' => $showUrl,
            'register_url' => $registerUrl,
            'church_id' => $churchId,
            'church_name' => $churchName,
            'region_id' => $regionId,
        ];
    }
}

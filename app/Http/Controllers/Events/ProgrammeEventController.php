<?php

namespace App\Http\Controllers\Events;

use App\Enums\Events\ProgrammeEventStatus;
use App\Enums\Events\ProgrammeEventType;
use App\Geography\Models\Hub;
use App\Geography\Models\HubCalendarEntry;
use App\Geography\Models\HubEvent;
use App\Http\Controllers\Controller;
use App\Models\Learning\Course;
use App\Models\ProgrammeEvent;
use App\Models\ProgrammeEventRegistration;
use App\Models\User;
use App\Notifications\Comic\ComicNotifier;
use App\Services\Events\ProgrammeCalendar;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProgrammeEventController extends Controller
{
    public function index(Request $request, ProgrammeCalendar $calendar): View
    {
        $month = $request->string('month')->toString();
        $parsed = preg_match('/^\d{4}-\d{2}$/', $month) === 1 ? Carbon::createFromFormat('Y-m', $month) : null;
        $start = $parsed instanceof Carbon ? $parsed->startOfMonth() : now()->startOfMonth();

        return view('events.calendar', [
            'items' => $calendar->items($start, $start->copy()->endOfMonth()),
            'month' => $start,
        ]);
    }

    public function show(ProgrammeEvent $event): View
    {
        abort_unless($event->status === ProgrammeEventStatus::Published, 404);
        $event->load(['hub', 'course']);

        return view('events.show', [
            'title' => $event->title,
            'type' => $event->type->label(),
            'startsAt' => $event->starts_at,
            'endsAt' => $event->ends_at,
            'location' => $event->location,
            'summary' => $event->summary,
            'description' => $event->description,
            'hubName' => $event->hub?->name,
            'hubUrl' => $event->hub ? route('hubs.show', $event->hub) : null,
            'courseTitle' => $event->course?->title,
            'courseUrl' => $event->course ? route('learning.courses.show', $event->course) : null,
            'registerUrl' => route('events.register', $event),
        ]);
    }

    public function showHubEvent(HubEvent $hubEvent): View
    {
        $hubEvent->load('hub');

        return view('events.show', $this->hubPayload(
            $hubEvent->title,
            $hubEvent->description,
            $hubEvent->starts_at,
            $hubEvent->ends_at,
            $hubEvent->location,
            $hubEvent->hub,
            route('events.hub-event.register', $hubEvent),
        ));
    }

    public function showHubCalendar(HubCalendarEntry $entry): View
    {
        $entry->load('hub');

        return view('events.show', $this->hubPayload(
            $entry->title,
            $entry->notes,
            $entry->starts_at,
            $entry->ends_at,
            $entry->location,
            $entry->hub,
            route('events.hub-calendar.register', $entry),
        ));
    }

    public function register(Request $request, ProgrammeEvent $event): RedirectResponse
    {
        abort_unless($event->status === ProgrammeEventStatus::Published, 404);

        $this->storeRegistration($request->user(), $event->subjectKey(), [
            'programme_event_id' => $event->id,
            'hub_event_id' => $event->hub_event_id,
            'hub_calendar_entry_id' => $event->hub_calendar_entry_id,
        ], $event->title, route('events.show', $event));

        return back()->with('status', __('You are registered for :event.', ['event' => $event->title]));
    }

    public function registerHubEvent(Request $request, HubEvent $hubEvent): RedirectResponse
    {
        $this->storeRegistration($request->user(), 'hub-event:'.$hubEvent->id, [
            'hub_event_id' => $hubEvent->id,
        ], $hubEvent->title, route('events.hub-event', $hubEvent));

        return back()->with('status', __('You are registered for :event.', ['event' => $hubEvent->title]));
    }

    public function registerHubCalendar(Request $request, HubCalendarEntry $entry): RedirectResponse
    {
        $this->storeRegistration($request->user(), 'hub-calendar:'.$entry->id, [
            'hub_calendar_entry_id' => $entry->id,
        ], $entry->title, route('events.hub-calendar', $entry));

        return back()->with('status', __('You are registered for :event.', ['event' => $entry->title]));
    }

    public function adminIndex(): View
    {
        return view('events.admin.index', [
            'events' => ProgrammeEvent::query()->with(['hub', 'course'])->orderByDesc('starts_at')->get(),
        ]);
    }

    public function create(): View
    {
        return view('events.admin.form', $this->formData(new ProgrammeEvent([
            'status' => ProgrammeEventStatus::Published,
            'type' => ProgrammeEventType::Training,
            'starts_at' => now()->addWeek(),
        ])));
    }

    public function store(Request $request): RedirectResponse
    {
        $event = new ProgrammeEvent($this->validated($request));
        $event->slug = ProgrammeEvent::uniqueSlug($event->title);
        $event->created_by = $request->user()?->id;
        $event->save();
        $event->syncHubEvent();

        return redirect()->route('events.admin.index')->with('status', __('Event saved.'));
    }

    public function edit(ProgrammeEvent $event): View
    {
        return view('events.admin.form', $this->formData($event));
    }

    public function update(Request $request, ProgrammeEvent $event): RedirectResponse
    {
        $event->fill($this->validated($request));
        $event->slug = ProgrammeEvent::uniqueSlug($event->title, $event->id);
        $event->save();
        $event->syncHubEvent();

        return redirect()->route('events.admin.index')->with('status', __('Event saved.'));
    }

    public function cancel(ProgrammeEvent $event): RedirectResponse
    {
        $event->status = ProgrammeEventStatus::Cancelled;
        $event->save();

        return back()->with('status', __('Event cancelled.'));
    }

    /**
     * @param  array<string, int|null>  $links
     */
    private function storeRegistration(User $user, string $subjectKey, array $links, string $title, string $url): void
    {
        $registration = ProgrammeEventRegistration::query()->firstOrCreate(
            ['user_id' => $user->id, 'subject_key' => $subjectKey],
            array_merge($links, ['church_id' => $user->churchProfile?->id]),
        );

        if ($registration->wasRecentlyCreated) {
            app(ComicNotifier::class)->event(
                $user,
                __('Event registration'),
                __('You are registered for :event.', ['event' => $title]),
                $url,
                ['event' => $title],
            );
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'type' => ['required', Rule::enum(ProgrammeEventType::class)],
            'status' => ['required', Rule::enum(ProgrammeEventStatus::class)],
            'summary' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:10000'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'location' => ['nullable', 'string', 'max:180'],
            'hub_id' => ['nullable', 'integer', 'exists:hubs,id'],
            'course_id' => ['nullable', 'integer', 'exists:learning_courses,id'],
        ]);

        $data['hub_id'] = $data['hub_id'] ?? null;
        $data['course_id'] = $data['course_id'] ?? null;

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(ProgrammeEvent $event): array
    {
        return [
            'event' => $event,
            'types' => ProgrammeEventType::cases(),
            'statuses' => ProgrammeEventStatus::cases(),
            'hubs' => Hub::query()->orderBy('name')->get(),
            'courses' => Course::query()->published()->orderBy('title')->get(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function hubPayload(string $title, ?string $description, mixed $startsAt, mixed $endsAt, ?string $location, ?Hub $hub, string $registerUrl): array
    {
        return [
            'title' => $title,
            'type' => ProgrammeEventType::RegionalHubActivity->label(),
            'startsAt' => $startsAt,
            'endsAt' => $endsAt,
            'location' => $location,
            'summary' => null,
            'description' => $description,
            'hubName' => $hub?->name,
            'hubUrl' => $hub ? route('hubs.show', $hub) : null,
            'courseTitle' => null,
            'courseUrl' => null,
            'registerUrl' => $registerUrl,
        ];
    }
}

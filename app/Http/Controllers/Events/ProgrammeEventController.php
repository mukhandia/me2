<?php

namespace App\Http\Controllers\Events;

use App\Enums\Events\CalendarFilter;
use App\Enums\Events\CalendarLayer;
use App\Enums\Events\ProgrammeEventStatus;
use App\Enums\Events\ProgrammeEventType;
use App\Geography\Models\Hub;
use App\Geography\Models\HubCalendarEntry;
use App\Geography\Models\HubEvent;
use App\Http\Controllers\Controller;
use App\Mentorship\Models\MentorshipSession;
use App\Models\Church;
use App\Models\Learning\Course;
use App\Models\ProgrammeEvent;
use App\Models\ProgrammeEventRegistration;
use App\Models\User;
use App\Notifications\Comic\ComicNotifier;
use App\Services\Events\CalendarIcs;
use App\Services\Events\CalendarVisibility;
use App\Services\Events\ProgrammeCalendar;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class ProgrammeEventController extends Controller
{
    public function index(Request $request, ProgrammeCalendar $calendar, CalendarVisibility $visibility): View
    {
        [$month, $filter, $view, $items] = $this->window($request, $calendar, $visibility);
        $user = $request->user();

        return view('events.calendar', [
            'items' => $items,
            'month' => $month,
            'filter' => $filter,
            'view' => $view,
            'filters' => $this->filtersFor($user),
            'cells' => $view === 'month' ? $calendar->monthCells($month, $items) : [],
            'weekdays' => $this->weekdays(),
            'canAddChurch' => $user !== null && $visibility->canManageChurchEvents($user),
        ]);
    }

    public function export(Request $request, ProgrammeCalendar $calendar, CalendarVisibility $visibility, CalendarIcs $ics): Response
    {
        [$month, $filter, , $items] = $this->window($request, $calendar, $visibility);
        $body = $ics->render($items, __('Events and training calendar').' · '.$filter->label().' · '.$month->translatedFormat('F Y'));

        return response($body, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="comic-calendar-'.$filter->value.'.ics"',
        ]);
    }

    public function show(ProgrammeEvent $event, CalendarVisibility $visibility): View
    {
        abort_unless($visibility->canSeeProgrammeEvent(auth()->user(), $event), 404);
        $event->load(['hub', 'course', 'church']);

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

    public function showSession(MentorshipSession $session, CalendarVisibility $visibility): View
    {
        $user = $this->authenticatedUser();
        abort_unless($visibility->canSeeSession($user, $session), 404);
        $session->load('supportRequest.church');

        return view('events.session', [
            'session' => $session,
            'requestModel' => $session->supportRequest,
        ]);
    }

    public function register(Request $request, ProgrammeEvent $event, CalendarVisibility $visibility): RedirectResponse
    {
        abort_unless($visibility->canSeeProgrammeEvent($request->user(), $event), 404);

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
            'events' => ProgrammeEvent::query()->with(['hub', 'course', 'church'])->orderByDesc('starts_at')->get(),
        ]);
    }

    public function create(): View
    {
        return view('events.admin.form', $this->formData(new ProgrammeEvent([
            'status' => ProgrammeEventStatus::Published,
            'type' => ProgrammeEventType::Training,
            'layer' => CalendarLayer::Training,
            'starts_at' => now()->addWeek(),
            'is_public' => true,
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

    public function createChurch(CalendarVisibility $visibility): View
    {
        $user = $this->authenticatedUser();
        abort_unless($visibility->canManageChurchEvents($user), 404);

        return view('events.church.form', [
            'event' => new ProgrammeEvent([
                'type' => ProgrammeEventType::Workshop,
                'starts_at' => now()->addWeek(),
                'is_public' => false,
                'church_id' => $visibility->churchIds($user)[0] ?? null,
            ]),
            'types' => $this->churchTypes(),
            'churches' => Church::query()->whereIn('id', $visibility->churchIds($user))->orderBy('name')->get(),
        ]);
    }

    public function storeChurch(Request $request, CalendarVisibility $visibility): RedirectResponse
    {
        $user = $this->authenticatedUser();
        abort_unless($visibility->canManageChurchEvents($user), 404);
        $data = $this->churchPayload($request, $visibility->churchIds($user));

        $event = new ProgrammeEvent($data);
        $event->slug = ProgrammeEvent::uniqueSlug($event->title);
        $event->layer = CalendarLayer::Church;
        $event->status = ProgrammeEventStatus::Published;
        $event->created_by = $user->id;
        $event->save();

        return redirect()->route('events.index', ['filter' => CalendarFilter::Church->value])
            ->with('status', __('Church event saved.'));
    }

    public function editChurch(ProgrammeEvent $event, CalendarVisibility $visibility): View
    {
        $user = $this->authenticatedUser();
        $this->guardChurchEvent($user, $event, $visibility);

        return view('events.church.form', [
            'event' => $event,
            'types' => $this->churchTypes(),
            'churches' => Church::query()->whereIn('id', $visibility->churchIds($user))->orderBy('name')->get(),
        ]);
    }

    public function updateChurch(Request $request, ProgrammeEvent $event, CalendarVisibility $visibility): RedirectResponse
    {
        $user = $this->authenticatedUser();
        $this->guardChurchEvent($user, $event, $visibility);
        $event->fill($this->churchPayload($request, $visibility->churchIds($user)));
        $event->slug = ProgrammeEvent::uniqueSlug($event->title, $event->id);
        $event->layer = CalendarLayer::Church;
        $event->save();

        return redirect()->route('events.index', ['filter' => CalendarFilter::Church->value])
            ->with('status', __('Church event saved.'));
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
     * @return array{0: Carbon, 1: CalendarFilter, 2: string, 3: Collection<int, array<string, mixed>>}
     */
    private function window(Request $request, ProgrammeCalendar $calendar, CalendarVisibility $visibility): array
    {
        $month = $request->string('month')->toString();
        $parsed = preg_match('/^\d{4}-\d{2}$/', $month) === 1 ? Carbon::createFromFormat('Y-m', $month) : null;
        $start = $parsed instanceof Carbon ? $parsed->startOfMonth() : now()->startOfMonth();
        $filter = CalendarFilter::tryFrom($request->string('filter')->toString()) ?? CalendarFilter::All;

        if ($filter->requiresAccount() && $request->user() === null) {
            abort(404);
        }

        $view = $request->string('view')->toString() === 'month' ? 'month' : 'list';
        $items = $calendar->items($request->user(), $filter, $start->copy(), $start->copy()->endOfMonth());

        return [$start, $filter, $view, $items];
    }

    /**
     * @return list<CalendarFilter>
     */
    private function filtersFor(?User $user): array
    {
        return array_values(array_filter(
            CalendarFilter::cases(),
            fn (CalendarFilter $filter) => $user !== null || ! $filter->requiresAccount(),
        ));
    }

    /**
     * @return list<string>
     */
    private function weekdays(): array
    {
        return [
            __('Monday'),
            __('Tuesday'),
            __('Wednesday'),
            __('Thursday'),
            __('Friday'),
            __('Saturday'),
            __('Sunday'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'type' => ['required', Rule::enum(ProgrammeEventType::class)],
            'layer' => ['nullable', Rule::enum(CalendarLayer::class)],
            'status' => ['required', Rule::enum(ProgrammeEventStatus::class)],
            'summary' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:10000'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'location' => ['nullable', 'string', 'max:180'],
            'hub_id' => ['nullable', 'integer', 'exists:hubs,id'],
            'course_id' => ['nullable', 'integer', 'exists:learning_courses,id'],
            'church_id' => ['nullable', 'integer', 'exists:churches,id', 'required_if:layer,church'],
        ]);

        $type = ProgrammeEventType::from($data['type']);
        $data['layer'] = $data['layer'] ?? CalendarLayer::forType($type)->value;
        $data['hub_id'] = $data['hub_id'] ?? null;
        $data['course_id'] = $data['course_id'] ?? null;
        $data['church_id'] = $data['church_id'] ?? null;
        $data['is_public'] = true;

        return $data;
    }

    /**
     * @param  list<int>  $churchIds
     * @return array<string, mixed>
     */
    private function churchPayload(Request $request, array $churchIds): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'type' => ['required', Rule::enum(ProgrammeEventType::class), Rule::notIn([ProgrammeEventType::MentorshipSession->value])],
            'summary' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:10000'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'location' => ['nullable', 'string', 'max:180'],
            'church_id' => ['nullable', 'integer', Rule::in($churchIds)],
            'is_public' => ['required', 'boolean'],
        ]);

        $data['church_id'] = (int) (($data['church_id'] ?? null) ?: $churchIds[0]);
        $data['is_public'] = (bool) $data['is_public'];

        return $data;
    }

    /**
     * @return list<ProgrammeEventType>
     */
    private function churchTypes(): array
    {
        return array_values(array_filter(
            ProgrammeEventType::cases(),
            fn (ProgrammeEventType $type) => $type !== ProgrammeEventType::MentorshipSession,
        ));
    }

    private function guardChurchEvent(User $user, ProgrammeEvent $event, CalendarVisibility $visibility): void
    {
        abort_unless($visibility->canManageChurchEvents($user), 404);
        abort_unless($event->layer === CalendarLayer::Church, 404);
        abort_unless(in_array((int) $event->church_id, $visibility->churchIds($user), true), 404);
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(ProgrammeEvent $event): array
    {
        return [
            'event' => $event,
            'types' => ProgrammeEventType::cases(),
            'layers' => CalendarLayer::cases(),
            'statuses' => ProgrammeEventStatus::cases(),
            'hubs' => Hub::query()->orderBy('name')->get(),
            'courses' => Course::query()->published()->orderBy('title')->get(),
            'churches' => Church::query()->orderBy('name')->get(['id', 'name']),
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

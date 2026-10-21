<?php

namespace App\Geography\Http\Controllers;

use App\Comic\Access\ComicScope;
use App\Geography\Authorization\StructureAccess;
use App\Geography\Http\Requests\StoreHubCalendarEntryRequest;
use App\Geography\Http\Requests\StoreHubChurchRequest;
use App\Geography\Http\Requests\StoreHubEventRequest;
use App\Geography\Http\Requests\StoreHubProgrammeRequest;
use App\Geography\Http\Requests\StoreHubReportRequest;
use App\Geography\Http\Requests\StoreHubRequest;
use App\Geography\Http\Requests\StoreHubTrainerRequest;
use App\Geography\Http\Requests\UpdateHubRequest;
use App\Geography\Models\Country;
use App\Geography\Models\Hub;
use App\Geography\Models\HubCalendarEntry;
use App\Geography\Models\HubEvent;
use App\Geography\Models\HubReport;
use App\Geography\Support\StructureNav;
use App\Http\Controllers\Controller;
use App\Models\Church;
use App\Models\User;
use App\Resources\Access\LibraryAccess;
use App\Resources\Models\LibraryResource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HubController extends Controller
{
    public function index(StructureAccess $access): View
    {
        $user = $this->authenticatedUser();
        $canManage = $access->manage($user);

        $hubs = Hub::query()
            ->with(['country', 'region', 'coordinator'])
            ->withCount(['churches', 'trainers', 'programmes'])
            ->orderBy('name');

        if ($access->viewAnyHub($user)) {
            app(ComicScope::class)->apply($hubs, $user);
        } else {
            $churchId = $user->churchProfile?->id;

            $hubs->where(function ($query) use ($user, $churchId): void {
                $query->where('coordinator_user_id', $user->id)
                    ->orWhereHas('trainers', fn ($trainers) => $trainers->where('users.id', $user->id));

                if ($churchId) {
                    $query->orWhereHas('churches', fn ($churches) => $churches->where('churches.id', $churchId));
                }
            });
        }

        return view('hubs.index', [
            'user' => $user,
            'groups' => StructureNav::groups($user, 'hubs'),
            'hubs' => $hubs->get(),
            'canManage' => $canManage,
            'countries' => $canManage ? Country::query()->with('regions')->orderBy('name')->get() : collect(),
            'coordinators' => $canManage ? User::query()->orderBy('name')->get(['id', 'name', 'email']) : collect(),
        ]);
    }

    public function store(StoreHubRequest $request): RedirectResponse
    {
        $name = $request->string('name')->toString();

        $hub = Hub::query()->create([
            'country_id' => $request->integer('country_id'),
            'region_id' => $request->integer('region_id'),
            'coordinator_user_id' => $request->input('coordinator_user_id'),
            'name' => $name,
            'slug' => $this->uniqueSlug($name),
            'description' => $request->input('description'),
            'is_active' => $request->exists('is_active') ? $request->boolean('is_active') : true,
        ]);

        return redirect()
            ->route('hubs.show', $hub)
            ->with('status', 'Learning hub saved.');
    }

    public function show(Hub $hub, StructureAccess $access): View
    {
        $user = $this->authenticatedUser();

        if (! $access->viewHub($user, $hub)) {
            abort(404);
        }

        $hub->load([
            'country',
            'region',
            'coordinator',
            'churches',
            'trainers',
            'programmes',
            'calendarEntries.programme',
            'events',
            'reports.author',
            'libraryResources.category',
        ]);

        $canManage = $access->manage($user);
        $library = app(LibraryAccess::class);

        if (! $canManage && ! $library->manage($user)) {
            $visibleIds = LibraryResource::query()->visibleTo($user)->pluck('id');
            $hub->setRelation(
                'libraryResources',
                $hub->libraryResources->whereIn('id', $visibleIds->all())->values(),
            );
        }

        return view('hubs.show', [
            'user' => $user,
            'groups' => StructureNav::groups($user, 'hubs'),
            'hub' => $hub,
            'canManage' => $canManage,
            'projects' => $hub->linkedCommunicationProjects(),
            'churches' => $canManage ? Church::query()->orderBy('name')->get() : collect(),
            'trainers' => $canManage ? User::query()->orderBy('name')->get(['id', 'name', 'email']) : collect(),
            'countries' => $canManage ? Country::query()->with('regions')->orderBy('name')->get() : collect(),
            'coordinators' => $canManage ? User::query()->orderBy('name')->get(['id', 'name', 'email']) : collect(),
            'libraryChoices' => $canManage ? LibraryResource::query()->orderBy('title')->get() : collect(),
        ]);
    }

    public function update(UpdateHubRequest $request, Hub $hub): RedirectResponse
    {
        $hub->update([
            'country_id' => $request->integer('country_id'),
            'region_id' => $request->integer('region_id'),
            'coordinator_user_id' => $request->input('coordinator_user_id'),
            'name' => $request->string('name')->toString(),
            'description' => $request->input('description'),
            'is_active' => $request->exists('is_active') ? $request->boolean('is_active') : true,
        ]);

        return back()->with('status', 'Learning hub updated.');
    }

    public function storeChurch(StoreHubChurchRequest $request, Hub $hub): RedirectResponse
    {
        $hub->churches()->syncWithoutDetaching([$request->integer('church_id')]);

        return back()->with('status', 'Church added to the hub.');
    }

    public function destroyChurch(Hub $hub, Church $church): RedirectResponse
    {
        $this->ensureCanManage();
        $hub->churches()->detach($church->id);

        return back()->with('status', 'Church removed from the hub.');
    }

    public function storeTrainer(StoreHubTrainerRequest $request, Hub $hub): RedirectResponse
    {
        $hub->trainers()->syncWithoutDetaching([$request->integer('user_id')]);

        return back()->with('status', 'Trainer added to the hub.');
    }

    public function destroyTrainer(Hub $hub, User $user): RedirectResponse
    {
        $this->ensureCanManage();
        $hub->trainers()->detach($user->id);

        return back()->with('status', 'Trainer removed from the hub.');
    }

    public function storeProgramme(StoreHubProgrammeRequest $request, Hub $hub): RedirectResponse
    {
        $hub->programmes()->create([
            'title' => $request->string('title')->toString(),
            'description' => $request->input('description'),
            'starts_on' => $request->input('starts_on'),
            'ends_on' => $request->input('ends_on'),
            'status' => $request->string('status')->toString(),
        ]);

        return back()->with('status', 'Programme saved.');
    }

    public function storeCalendarEntry(StoreHubCalendarEntryRequest $request, Hub $hub): RedirectResponse
    {
        HubCalendarEntry::query()->create([
            'hub_id' => $hub->id,
            'hub_programme_id' => $request->input('hub_programme_id'),
            'title' => $request->string('title')->toString(),
            'starts_at' => $request->input('starts_at'),
            'ends_at' => $request->input('ends_at'),
            'location' => $request->input('location'),
            'notes' => $request->input('notes'),
        ]);

        return back()->with('status', 'Calendar entry saved.');
    }

    public function storeEvent(StoreHubEventRequest $request, Hub $hub): RedirectResponse
    {
        HubEvent::query()->create([
            'hub_id' => $hub->id,
            'title' => $request->string('title')->toString(),
            'description' => $request->input('description'),
            'starts_at' => $request->input('starts_at'),
            'ends_at' => $request->input('ends_at'),
            'location' => $request->input('location'),
        ]);

        return back()->with('status', 'Event saved.');
    }

    public function storeReport(StoreHubReportRequest $request, Hub $hub): RedirectResponse
    {
        HubReport::query()->create([
            'hub_id' => $hub->id,
            'author_user_id' => $request->user()?->id,
            'title' => $request->string('title')->toString(),
            'period' => $request->input('period'),
            'body' => $request->input('body'),
        ]);

        return back()->with('status', 'Report saved.');
    }

    private function ensureCanManage(): void
    {
        $user = $this->authenticatedUser();

        if (! app(StructureAccess::class)->manage($user)) {
            abort(404);
        }
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'hub';
        $slug = $base;
        $suffix = 2;

        while (Hub::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}

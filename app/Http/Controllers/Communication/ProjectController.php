<?php

namespace App\Http\Controllers\Communication;

use App\Communication\Access;
use App\Communication\Navigation;
use App\Communication\Permissions;
use App\Http\Controllers\Controller;
use App\Http\Requests\Communication\SaveCommunicationProjectRequest;
use App\Models\Communication\CommunicationProject;
use App\Models\Communication\CommunicationProjectTemplate;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->authenticatedUser();
        abort_unless($user->can('viewAny', CommunicationProject::class), 403);

        $churchId = $request->filled('church_id') ? $request->integer('church_id') : null;

        if ($request->filled('church_id')) {
            Access::authorize($user, Permissions::PROJECTS_VIEW, $churchId, null);
        }

        $projects = CommunicationProject::query()
            ->with(['church', 'template'])
            ->tap(fn ($query) => Access::constrain($query, $user, Permissions::PROJECTS_VIEW))
            ->when($request->filled('church_id'), fn ($query) => $query->forScope($churchId))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('pages.communication.projects.index', [
            'projects' => $projects,
            'templates' => CommunicationProjectTemplate::query()->orderBy('name')->get(),
            'churches' => Access::churchesFor($user, Permissions::PROJECTS_VIEW),
            'active' => 'projects',
            'user' => $user,
            'groups' => Navigation::groups($user, 'projects'),
        ]);
    }

    public function create(Request $request): View
    {
        $user = $this->authenticatedUser();
        abort_unless($user->can('create', CommunicationProject::class), 403);

        $template = null;

        if ($request->filled('template')) {
            $template = CommunicationProjectTemplate::query()->where('slug', $request->string('template'))->first();
        }

        return view('pages.communication.projects.form', [
            'project' => null,
            'template' => $template,
            'templates' => CommunicationProjectTemplate::query()->orderBy('name')->get(),
            'churches' => Access::churchesFor($user, Permissions::PROJECTS_CREATE),
            'allowPlatform' => Access::allows($user, Permissions::PROJECTS_CREATE, null, null),
            'active' => 'projects',
            'user' => $user,
            'groups' => Navigation::groups($user, 'projects'),
        ]);
    }

    public function store(SaveCommunicationProjectRequest $request): RedirectResponse
    {
        $project = CommunicationProject::query()->create([
            ...$request->projectAttributes(),
            'created_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('communication.projects.show', $project)
            ->with('status', 'Communication project created.');
    }

    public function storeFromTemplate(Request $request, CommunicationProjectTemplate $template): RedirectResponse
    {
        $user = $this->authenticatedUser();
        $churchId = $request->filled('church_id') ? $request->integer('church_id') : $this->defaultChurchId($user, Permissions::PROJECTS_CREATE);
        $hubId = $request->filled('hub_id') ? $request->integer('hub_id') : null;

        Access::authorize($user, Permissions::PROJECTS_CREATE, $churchId, $hubId);

        $project = CommunicationProject::query()->create([
            'church_id' => $churchId,
            'hub_id' => $hubId,
            'template_id' => $template->id,
            'created_by' => $user->id,
            'name' => $template->name,
            'status' => 'planning',
            'campaign_objective' => $template->campaign_objective,
            'target_audience' => $template->target_audience,
            'key_message' => $template->key_message,
            'communication_channels' => $template->communication_channels,
            'content_plan' => $template->content_plan,
            'responsible_team' => $template->responsible_team ?: 'Communication team',
            'timeline_notes' => $template->timeline_notes,
            'budget_notes' => $template->budget_notes,
            'performance_indicators' => $template->performance_indicators,
            'budget_currency' => 'KES',
        ]);

        return redirect()
            ->route('communication.projects.edit', $project)
            ->with('status', 'Project started from the '.$template->name.' template.');
    }

    public function show(CommunicationProject $project): View
    {
        $this->authorizeVisible($project);
        $user = $this->authenticatedUser();
        $project->load(['church', 'template', 'creator', 'contentItems']);

        return view('pages.communication.projects.show', [
            'project' => $project,
            'active' => 'projects',
            'user' => $user,
            'groups' => Navigation::groups($user, 'projects'),
        ]);
    }

    public function edit(CommunicationProject $project): View
    {
        $this->authorizeVisible($project);
        $user = $this->authenticatedUser();
        abort_unless($user->can('update', $project), 403);

        return view('pages.communication.projects.form', [
            'project' => $project,
            'template' => $project->template,
            'templates' => CommunicationProjectTemplate::query()->orderBy('name')->get(),
            'churches' => Access::churchesFor($user, Permissions::PROJECTS_UPDATE),
            'allowPlatform' => Access::allows($user, Permissions::PROJECTS_UPDATE, null, null),
            'active' => 'projects',
            'user' => $user,
            'groups' => Navigation::groups($user, 'projects'),
        ]);
    }

    public function update(SaveCommunicationProjectRequest $request, CommunicationProject $project): RedirectResponse
    {
        $project->update($request->projectAttributes());

        return redirect()
            ->route('communication.projects.show', $project)
            ->with('status', 'Communication project updated.');
    }

    public function destroy(CommunicationProject $project): RedirectResponse
    {
        $this->authorizeVisible($project);
        $user = $this->authenticatedUser();
        abort_unless($user->can('delete', $project), 403);

        $project->delete();

        return redirect()
            ->route('communication.projects.index')
            ->with('status', 'Communication project deleted.');
    }

    private function authorizeVisible(CommunicationProject $project): void
    {
        $user = $this->authenticatedUser();

        if ($user->can('view', $project)) {
            return;
        }

        abort(Access::canAny($user, Permissions::PROJECTS_VIEW) ? 404 : 403);
    }

    private function defaultChurchId(User $user, string $permission): ?int
    {
        if (Access::coversAllScopes($user, $permission)) {
            return null;
        }

        $churchIds = Access::churchIds($user, $permission);

        return count($churchIds) === 1 ? $churchIds[0] : null;
    }
}

<?php

namespace App\Http\Controllers\Communication;

use App\Communication\Access;
use App\Communication\ContentStatus;
use App\Communication\ContentWorkflow;
use App\Communication\InvalidContentTransition;
use App\Communication\Navigation;
use App\Communication\Permissions;
use App\Http\Controllers\Controller;
use App\Http\Requests\Communication\SaveContentItemRequest;
use App\Http\Requests\Communication\TransitionContentRequest;
use App\Models\Communication\CommunicationProject;
use App\Models\Communication\ContentItem;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ContentItemController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->authenticatedUser();
        abort_unless($user->can('viewAny', ContentItem::class), 403);

        $status = $request->string('status')->toString();
        $statusFilter = in_array($status, ContentStatus::values(), true) ? $status : null;

        $items = $this->visibleQuery($user)
            ->with(['project', 'church'])
            ->whereNull('archived_at')
            ->when($statusFilter, fn ($query) => $query->where('status', $statusFilter))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = $this->visibleQuery($user)
            ->whereNull('archived_at')
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        return view('pages.communication.content.index', [
            'items' => $items,
            'status' => $statusFilter ?? '',
            'counts' => $counts,
            'active' => 'content',
            'user' => $user,
            'groups' => Navigation::groups($user, 'content'),
        ]);
    }

    public function calendar(Request $request): View
    {
        $user = $this->authenticatedUser();
        abort_unless($user->can('viewAny', ContentItem::class), 403);

        $month = $this->month($request);

        $items = $this->visibleQuery($user)
            ->whereNull('archived_at')
            ->where(function ($query) use ($month): void {
                $query->whereBetween('scheduled_for', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
                    ->orWhereBetween('published_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()]);
            })
            ->orderByRaw('coalesce(scheduled_for, published_at)')
            ->get();

        return view('pages.communication.content.calendar', [
            'items' => $items,
            'month' => $month,
            'active' => 'calendar',
            'user' => $user,
            'groups' => Navigation::groups($user, 'calendar'),
        ]);
    }

    public function archiveIndex(): View
    {
        $user = $this->authenticatedUser();
        abort_unless($user->can('viewAny', ContentItem::class), 403);

        $items = $this->visibleQuery($user)
            ->with(['project', 'church'])
            ->whereNotNull('archived_at')
            ->latest('archived_at')
            ->paginate(15);

        return view('pages.communication.content.archive', [
            'items' => $items,
            'active' => 'archive',
            'user' => $user,
            'groups' => Navigation::groups($user, 'archive'),
        ]);
    }

    public function create(): View
    {
        $user = $this->authenticatedUser();
        abort_unless($user->can('create', ContentItem::class), 403);

        return view('pages.communication.content.form', [
            'item' => null,
            'projects' => $this->projectOptions($user),
            'churches' => Access::churchesFor($user, Permissions::CONTENT_DRAFT),
            'allowPlatform' => Access::allows($user, Permissions::CONTENT_DRAFT, null, null),
            'active' => 'content',
            'user' => $user,
            'groups' => Navigation::groups($user, 'content'),
        ]);
    }

    public function store(SaveContentItemRequest $request): RedirectResponse
    {
        $attributes = $this->alignedProjectScope($request->contentAttributes(), $request->user());

        $item = ContentItem::query()->create([
            ...$attributes,
            'status' => ContentStatus::Idea,
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('communication.content.show', $item)
            ->with('status', 'Content idea saved.');
    }

    public function show(ContentItem $contentItem): View
    {
        $this->authorizeVisible($contentItem);
        $user = $this->authenticatedUser();
        $contentItem->load(['project', 'church', 'creator', 'transitions.user', 'metrics']);

        $workflow = app(ContentWorkflow::class);
        $nextStatuses = collect(ContentWorkflow::TRANSITIONS[$contentItem->status->value] ?? [])
            ->map(fn (string $status): ContentStatus => ContentStatus::from($status))
            ->filter(function (ContentStatus $status) use ($workflow, $contentItem, $user): bool {
                $permission = $workflow->permissionFor($contentItem->status, $status);

                return $permission !== null && Access::allows($user, $permission, $contentItem->church_id, $contentItem->hub_id);
            })
            ->values();

        return view('pages.communication.content.show', [
            'item' => $contentItem,
            'transitions' => $nextStatuses,
            'canArchive' => $user->can('archive', $contentItem),
            'canRecordMetrics' => in_array($contentItem->status, [ContentStatus::Published, ContentStatus::Analytics], true)
                && Access::allows($user, Permissions::CONTENT_ANALYTICS, $contentItem->church_id, $contentItem->hub_id),
            'active' => $contentItem->archived_at ? 'archive' : 'content',
            'user' => $user,
            'groups' => Navigation::groups($user, $contentItem->archived_at ? 'archive' : 'content'),
        ]);
    }

    public function edit(ContentItem $contentItem): View
    {
        $this->authorizeVisible($contentItem);
        $user = $this->authenticatedUser();
        abort_unless($user->can('update', $contentItem), 403);

        return view('pages.communication.content.form', [
            'item' => $contentItem,
            'projects' => $this->projectOptions($user),
            'churches' => Access::churchesFor($user, Permissions::CONTENT_VIEW),
            'allowPlatform' => Access::allows($user, Permissions::CONTENT_DRAFT, null, null),
            'active' => 'content',
            'user' => $user,
            'groups' => Navigation::groups($user, 'content'),
        ]);
    }

    public function update(SaveContentItemRequest $request, ContentItem $contentItem): RedirectResponse
    {
        $attributes = $this->alignedProjectScope($request->contentAttributes($contentItem), $request->user());
        unset($attributes['analytics_notes']);

        if ($request->user()->can('update', $contentItem) && $contentItem->status === ContentStatus::Analytics) {
            $attributes['analytics_notes'] = $request->validated('analytics_notes');
        }

        $contentItem->update([
            ...$attributes,
            'updated_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('communication.content.show', $contentItem)
            ->with('status', 'Content updated.');
    }

    public function transition(TransitionContentRequest $request, ContentItem $contentItem, ContentWorkflow $workflow): RedirectResponse
    {
        $to = ContentStatus::from($request->validated('to_status'));
        $scheduledFor = $request->filled('scheduled_for')
            ? Carbon::parse($request->validated('scheduled_for'))
            : null;

        try {
            $workflow->transition($contentItem, $to, $request->user(), $request->validated('notes'), $scheduledFor);
        } catch (AuthorizationException) {
            abort(403);
        } catch (InvalidContentTransition $exception) {
            throw ValidationException::withMessages([
                'to_status' => $exception->getMessage(),
            ]);
        }

        return redirect()
            ->route('communication.content.show', $contentItem)
            ->with('status', 'Content moved to '.$to->label().'.');
    }

    public function archive(Request $request, ContentItem $contentItem, ContentWorkflow $workflow): RedirectResponse
    {
        $this->authorizeVisible($contentItem);

        try {
            $workflow->archive($contentItem, $request->user(), $request->string('notes')->toString() ?: null);
        } catch (AuthorizationException) {
            abort(403);
        }

        return redirect()
            ->route('communication.content.archive')
            ->with('status', 'Content archived.');
    }

    public function restore(Request $request, ContentItem $contentItem, ContentWorkflow $workflow): RedirectResponse
    {
        $this->authorizeVisible($contentItem);

        try {
            $workflow->restore($contentItem, $request->user(), $request->string('notes')->toString() ?: null);
        } catch (AuthorizationException) {
            abort(403);
        }

        return redirect()
            ->route('communication.content.show', $contentItem)
            ->with('status', 'Content restored from the archive.');
    }

    private function authorizeVisible(ContentItem $contentItem): void
    {
        $user = $this->authenticatedUser();

        if ($user->can('view', $contentItem)) {
            return;
        }

        abort(Access::canAny($user, Permissions::CONTENT_VIEW) ? 404 : 403);
    }

    /**
     * @return Builder<ContentItem>
     */
    private function visibleQuery(User $user): Builder
    {
        return ContentItem::query()->tap(fn ($query) => Access::constrain($query, $user, Permissions::CONTENT_VIEW));
    }

    /**
     * @return Collection<int, CommunicationProject>
     */
    private function projectOptions(User $user): Collection
    {
        return CommunicationProject::query()
            ->tap(fn ($query) => Access::constrain($query, $user, Permissions::PROJECTS_VIEW))
            ->orderBy('name')
            ->get();
    }

    private function month(Request $request): Carbon
    {
        $value = $request->string('month')->toString();

        if (preg_match('/^\d{4}-\d{2}$/', $value) === 1) {
            $parsed = Carbon::createFromFormat('Y-m', $value);

            if ($parsed !== false) {
                return $parsed->startOfMonth();
            }
        }

        return now()->startOfMonth();
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    private function alignedProjectScope(array $attributes, User $user): array
    {
        $projectId = $attributes['communication_project_id'] ?? null;

        if (! $projectId) {
            return $attributes;
        }

        $project = CommunicationProject::query()->find($projectId);

        if ($project === null || ! $user->can('view', $project)) {
            throw ValidationException::withMessages([
                'communication_project_id' => 'Choose a communication project you can use.',
            ]);
        }

        if (($attributes['church_id'] ?? null) !== null && (int) $attributes['church_id'] !== (int) $project->church_id) {
            throw ValidationException::withMessages([
                'communication_project_id' => 'Choose a project in the same church scope.',
            ]);
        }

        $attributes['church_id'] = $project->church_id;
        $attributes['hub_id'] = $attributes['hub_id'] ?? $project->hub_id;

        return $attributes;
    }
}

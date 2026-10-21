<?php

namespace App\Http\Controllers\Communication;

use App\Ai\AiAssistant;
use App\Ai\AiTask;
use App\Ai\AiUnavailable;
use App\Comic\Access\ComicPermission;
use App\Comic\Access\ComicScope;
use App\Communication\Access;
use App\Communication\AudienceInsights;
use App\Communication\Navigation;
use App\Communication\Permissions;
use App\Http\Controllers\Controller;
use App\Http\Requests\Communication\StoreAudienceGroupRequest;
use App\Http\Requests\Communication\StoreAudienceObservationRequest;
use App\Models\Church;
use App\Models\Communication\AudienceGroup;
use App\Models\Communication\AudienceObservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AudienceInsightController extends Controller
{
    public function index(Request $request, ComicScope $scope, AudienceInsights $insights): View
    {
        $user = $this->authenticatedUser();
        abort_unless(Access::canAny($user, Permissions::CONTENT_VIEW), 403);

        $church = $this->selectedChurch($request, $scope);
        $groups = $church === null
            ? collect()
            : AudienceGroup::query()->where('church_id', $church->id)->orderBy('name')->get();

        return view('pages.communication.audience.index', [
            'churches' => $scope->churches($user)->orderBy('name')->get(),
            'church' => $church,
            'groups' => $groups,
            'observations' => $church === null
                ? collect()
                : AudienceObservation::query()->with('group')->where('church_id', $church->id)->latest('recorded_on')->limit(20)->get(),
            'suggestions' => $church === null ? [] : $insights->suggestions($church->id),
            'canRecord' => $church !== null && (
                Access::allows($user, Permissions::CONTENT_DRAFT, $church->id)
                || Access::allows($user, Permissions::CONTENT_ANALYTICS, $church->id)
            ),
            'canAskAi' => config('ai.assistant_enabled') && $user->can(ComicPermission::AI_USE),
            'user' => $user,
            'nav' => Navigation::groups($user, 'audience'),
        ]);
    }

    public function storeGroup(StoreAudienceGroupRequest $request): RedirectResponse
    {
        AudienceGroup::query()->create([
            'church_id' => $request->integer('church_id'),
            'name' => $request->validated('name'),
        ]);

        return redirect()
            ->route('communication.audience.index', ['church' => $request->integer('church_id')])
            ->with('status', __('Audience group saved.'));
    }

    public function storeObservation(StoreAudienceObservationRequest $request): RedirectResponse
    {
        AudienceObservation::query()->create([
            ...$request->safe()->only([
                'church_id',
                'audience_group_id',
                'channel',
                'content_type',
                'campaign',
                'reach',
                'engagement',
                'clicks',
                'recorded_on',
            ]),
            'recorded_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('communication.audience.index', ['church' => $request->integer('church_id')])
            ->with('status', __('Aggregated result saved.'));
    }

    public function suggest(Request $request, ComicScope $scope, AudienceInsights $insights, AiAssistant $assistant): RedirectResponse
    {
        abort_unless(config('ai.assistant_enabled'), 404);
        $user = $this->authenticatedUser();
        abort_unless($user->can(ComicPermission::AI_USE), 403);

        $churchId = $request->integer('church_id');
        abort_unless($scope->allowsChurch($user, $churchId), 404);
        $church = Church::query()->findOrFail($churchId);

        try {
            $item = $assistant->draft(
                $user,
                AiTask::AnalyzeAudience,
                $insights->brief($church->id),
                $church,
            );
        } catch (AiUnavailable $exception) {
            return back()->withErrors(['ai' => $exception->getMessage()]);
        }

        return redirect()
            ->route('communication.content.show', $item)
            ->with('status', __('AI-generated draft saved for review.'));
    }

    private function selectedChurch(Request $request, ComicScope $scope): ?Church
    {
        $user = $this->authenticatedUser();
        $churches = $scope->churches($user)->orderBy('name')->get();

        if ($request->filled('church')) {
            $church = $churches->firstWhere('id', $request->integer('church'));

            return $church instanceof Church ? $church : $churches->first();
        }

        return $churches->first();
    }
}

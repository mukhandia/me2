<?php

namespace App\Http\Controllers\Portal\Church;

use App\Comic\ComicJourneySync;
use App\Comic\ComicProgrammeAccess;
use App\Enums\ComicInterventionStatus;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Portal\Concerns\ResolvesComicChurch;
use App\Http\Controllers\Portal\Concerns\UpdatesComicIntervention;
use App\Models\ComicIntervention;
use App\Support\Comic\ComicNavigation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComicInterventionController extends Controller
{
    use ResolvesComicChurch;
    use UpdatesComicIntervention;

    public function __construct(
        private ComicProgrammeAccess $access,
        private ComicJourneySync $journeys,
    ) {}

    public function index(): View
    {
        $user = $this->authenticatedUser();
        $church = $this->churchFor($user);
        abort_unless($this->access->viewPlan($user, $church), 404);

        return view('pages.portal.comic.interventions', [
            'user' => $user,
            'groups' => ComicNavigation::church('interventions'),
            'interventions' => $church->hasMany(ComicIntervention::class)->orderBy('sort_order')->orderBy('id')->get(),
            'church' => $church,
            'canEdit' => $this->access->editPlan($user, $church),
            'editRoute' => 'portal.church.interventions.edit',
            'updateRoute' => 'portal.church.interventions.update',
        ]);
    }

    public function edit(ComicIntervention $intervention): View
    {
        $intervention->loadMissing('church');
        $user = $this->authenticatedUser();
        abort_unless($intervention->church && $this->access->viewPlan($user, $intervention->church), 403);

        return view('pages.portal.comic.intervention', [
            'user' => $user,
            'groups' => ComicNavigation::church('interventions'),
            'intervention' => $intervention,
            'statuses' => ComicInterventionStatus::cases(),
            'canEdit' => $this->access->editPlan($user, $intervention->church),
            'updateRoute' => 'portal.church.interventions.update',
            'backRoute' => route('portal.church.interventions.index'),
        ]);
    }

    public function update(Request $request, ComicIntervention $intervention): RedirectResponse
    {
        $intervention->loadMissing('church');
        $user = $this->authenticatedUser();
        abort_unless($intervention->church && $this->access->editPlan($user, $intervention->church), 403);

        $this->saveIntervention($intervention, $request);
        $this->journeys->sync($intervention->church);

        return redirect()
            ->route('portal.church.interventions.edit', $intervention)
            ->with('status', 'Intervention saved.');
    }
}

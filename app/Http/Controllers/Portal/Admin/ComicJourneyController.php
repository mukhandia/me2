<?php

namespace App\Http\Controllers\Portal\Admin;

use App\Comic\Access\ComicPermission;
use App\Comic\Access\ComicScope;
use App\Comic\ComicJourneySync;
use App\Comic\ComicPracticeCycle;
use App\Comic\ComicProgrammeAccess;
use App\Enums\ComicJourneyPhase;
use App\Http\Controllers\Controller;
use App\Models\Church;
use App\Models\ComicJourney;
use App\Models\ComicProgrammeStage;
use App\Support\Comic\ComicNavigation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ComicJourneyController extends Controller
{
    public function __construct(
        private ComicProgrammeAccess $access,
        private ComicScope $scope,
        private ComicJourneySync $journeys,
    ) {}

    public function index(): View
    {
        $user = $this->authenticatedUser();
        abort_unless($user->can(ComicPermission::JOURNEY_VIEW) || $user->can(ComicPermission::JOURNEY_MANAGE), 404);

        $query = ComicJourney::query()->with('church')->orderBy('phase_number')->orderBy('id');

        if (! $this->scope->seesAll($user)) {
            $query->whereIn('church_id', $this->scope->churches($user)->select('churches.id'));
        }

        return view('pages.portal.comic.journeys', [
            'user' => $user,
            'groups' => ComicNavigation::admin('comic-journey'),
            'journeys' => $query->paginate(20),
        ]);
    }

    public function show(Church $church): View
    {
        $user = $this->authenticatedUser();
        abort_unless($this->access->viewJourney($user, $church), 403);

        $journey = $this->journeys->sync($church);

        return view('pages.portal.comic.journey', [
            'user' => $user,
            'groups' => ComicNavigation::admin('comic-journey'),
            'church' => $church,
            'journey' => $journey,
            'phases' => ComicJourneyPhase::cases(),
            'stages' => ComicProgrammeStage::query()->orderBy('phase_number')->get(),
            'cycle' => ComicPracticeCycle::current($journey->phaseEnum()),
            'accelerated' => $this->journeys->accelerateAchieved($church),
            'canOverride' => $this->access->overrideJourney($user, $church),
            'overrideRoute' => route('portal.admin.comic.journey.override', $church),
        ]);
    }

    public function override(Request $request, Church $church): RedirectResponse
    {
        $user = $this->authenticatedUser();
        abort_unless($this->access->overrideJourney($user, $church), 403);

        $data = $request->validate([
            'phase' => ['required', 'integer', Rule::in(array_map(fn (ComicJourneyPhase $phase) => $phase->value, ComicJourneyPhase::cases()))],
        ]);

        $this->journeys->override($church, ComicJourneyPhase::fromNumber((int) $data['phase']), $user);

        return redirect()
            ->route('portal.admin.comic.journey.show', $church)
            ->with('status', 'Journey phase updated.');
    }
}

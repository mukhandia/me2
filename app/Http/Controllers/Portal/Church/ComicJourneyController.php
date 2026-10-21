<?php

namespace App\Http\Controllers\Portal\Church;

use App\Comic\ComicJourneySync;
use App\Comic\ComicPracticeCycle;
use App\Comic\ComicProgrammeAccess;
use App\Enums\ComicJourneyPhase;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Portal\Concerns\ResolvesComicChurch;
use App\Models\ComicProgrammeStage;
use App\Support\Comic\ComicNavigation;
use Illuminate\View\View;

class ComicJourneyController extends Controller
{
    use ResolvesComicChurch;

    public function __construct(
        private ComicProgrammeAccess $access,
        private ComicJourneySync $journeys,
    ) {}

    public function show(): View
    {
        $user = $this->authenticatedUser();
        $church = $this->churchFor($user);
        abort_unless($this->access->viewJourney($user, $church), 404);

        $journey = $this->journeys->sync($church);

        return view('pages.portal.comic.journey', [
            'user' => $user,
            'groups' => ComicNavigation::church('journey'),
            'church' => $church,
            'journey' => $journey,
            'phases' => ComicJourneyPhase::cases(),
            'stages' => ComicProgrammeStage::query()->orderBy('phase_number')->get(),
            'cycle' => ComicPracticeCycle::current($journey->phaseEnum()),
            'accelerated' => $this->journeys->accelerateAchieved($church),
            'canOverride' => false,
            'overrideRoute' => null,
        ]);
    }
}

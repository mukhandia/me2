<?php

namespace App\Http\Controllers\Portal\Church;

use App\Comic\ComicJourneySync;
use App\Comic\ComicProgrammeAccess;
use App\Enums\ComicInfrastructureStatus;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Portal\Concerns\ResolvesComicChurch;
use App\Models\Church;
use App\Models\ComicInfraArea;
use App\Models\ComicInfraRating;
use App\Models\User;
use App\Support\Comic\ComicNavigation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ComicInfrastructureController extends Controller
{
    use ResolvesComicChurch;

    public function __construct(
        private ComicProgrammeAccess $access,
        private ComicJourneySync $journeys,
    ) {}

    public function show(): View
    {
        $user = $this->authenticatedUser();

        return $this->render($user, $this->churchFor($user), false);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $this->authenticatedUser();

        return $this->save($request, $user, $this->churchFor($user), 'portal.church.infrastructure');
    }

    public function admin(Church $church): View
    {
        return $this->render($this->authenticatedUser(), $church, true);
    }

    public function adminUpdate(Request $request, Church $church): RedirectResponse
    {
        return $this->save(
            $request,
            $this->authenticatedUser(),
            $church,
            'portal.admin.comic.programme.churches.infrastructure',
            $church,
        );
    }

    private function render(User $user, Church $church, bool $admin): View
    {
        abort_unless($this->access->viewInfrastructure($user, $church) || $this->access->editInfrastructure($user, $church), $admin ? 403 : 404);

        $areas = ComicInfraArea::query()->with('guidance.partners.partnership', 'guidance.partners.expert.user')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $ratings = ComicInfraRating::query()->where('church_id', $church->id)->get()->keyBy('comic_infra_area_id');

        return view('pages.portal.comic.infrastructure', [
            'user' => $user,
            'groups' => $admin ? ComicNavigation::admin('comic-programme') : ComicNavigation::church('infrastructure'),
            'church' => $church,
            'areas' => $areas,
            'ratings' => $ratings,
            'statuses' => ComicInfrastructureStatus::cases(),
            'canEdit' => $this->access->editInfrastructure($user, $church),
            'updateRoute' => $admin
                ? route('portal.admin.comic.programme.churches.infrastructure.update', $church)
                : route('portal.church.infrastructure.update'),
        ]);
    }

    private function save(Request $request, User $user, Church $church, string $redirect, mixed $parameter = null): RedirectResponse
    {
        abort_unless($this->access->editInfrastructure($user, $church), 403);

        $data = $request->validate([
            'ratings' => ['required', 'array'],
            'ratings.*' => ['nullable', Rule::in(ComicInfrastructureStatus::values())],
            'notes' => ['nullable', 'array'],
            'notes.*' => ['nullable', 'string', 'max:500'],
        ]);

        $areas = ComicInfraArea::query()->where('is_active', true)->pluck('id');

        foreach ($areas as $areaId) {
            $status = $data['ratings'][$areaId] ?? $data['ratings'][(string) $areaId] ?? null;

            if (! is_string($status) || $status === '') {
                continue;
            }

            ComicInfraRating::query()->updateOrCreate(
                ['church_id' => $church->id, 'comic_infra_area_id' => $areaId],
                [
                    'status' => $status,
                    'notes' => $data['notes'][$areaId] ?? $data['notes'][(string) $areaId] ?? null,
                    'rated_by' => $user->id,
                ],
            );
        }

        $this->journeys->sync($church);

        return redirect()->route($redirect, $parameter)->with('status', __('Infrastructure status saved.'));
    }
}

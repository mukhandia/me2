<?php

namespace App\Http\Controllers\Portal\Church;

use App\Comic\ComicProgrammeAccess;
use App\Comic\ComicTechnologyAdvisor;
use App\Enums\ComicTechAssessmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Portal\Concerns\ResolvesComicChurch;
use App\Infrastructure\InfraGuidanceLibrary;
use App\Models\Church;
use App\Models\ComicScaleOption;
use App\Models\ComicTechArea;
use App\Models\ComicTechAssessment;
use App\Models\ComicTechResponse;
use App\Models\User;
use App\Support\Comic\ComicNavigation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ComicTechnologyController extends Controller
{
    use ResolvesComicChurch;

    public function __construct(
        private ComicProgrammeAccess $access,
        private ComicTechnologyAdvisor $advisor,
    ) {}

    public function show(): View
    {
        $user = $this->authenticatedUser();

        return $this->render($user, $this->churchFor($user), false);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $this->authenticatedUser();

        return $this->save($request, $user, $this->churchFor($user), 'portal.church.technology');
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
            'portal.admin.comic.programme.churches.technology',
            $church,
        );
    }

    private function render(User $user, Church $church, bool $admin): View
    {
        abort_unless($this->access->viewTechnology($user, $church) || $this->access->editTechnology($user, $church), $admin ? 403 : 404);

        $draft = ComicTechAssessment::query()
            ->where('church_id', $church->id)
            ->where('status', ComicTechAssessmentStatus::Draft)
            ->latest('id')
            ->first();
        $completed = ComicTechAssessment::query()
            ->where('church_id', $church->id)
            ->where('status', ComicTechAssessmentStatus::Completed)
            ->latest('completed_at')
            ->latest('id')
            ->first();
        $responses = $draft ? $draft->responses()->get()->keyBy('comic_tech_area_id') : collect();

        return view('pages.portal.comic.technology', [
            'user' => $user,
            'groups' => $admin ? ComicNavigation::admin('comic-programme') : ComicNavigation::church('technology'),
            'church' => $church,
            'areas' => ComicTechArea::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'draft' => $draft,
            'completed' => $completed,
            'responses' => $responses,
            'scale' => $this->scale(),
            'canEdit' => $this->access->editTechnology($user, $church),
            'guidanceBySlug' => app(InfraGuidanceLibrary::class)->byMatchSlug(),
            'updateRoute' => $admin
                ? route('portal.admin.comic.programme.churches.technology.update', $church)
                : route('portal.church.technology.update'),
        ]);
    }

    private function save(Request $request, User $user, Church $church, string $redirect, mixed $parameter = null): RedirectResponse
    {
        abort_unless($this->access->editTechnology($user, $church), 403);

        $areas = ComicTechArea::query()->where('is_active', true)->pluck('id');
        $data = $request->validate([
            'scores' => ['required', 'array'],
            'scores.*' => ['nullable', 'integer', 'between:1,5'],
            'complete' => ['nullable', 'boolean'],
        ]);

        $assessment = ComicTechAssessment::query()
            ->where('church_id', $church->id)
            ->where('status', ComicTechAssessmentStatus::Draft)
            ->latest('id')
            ->first();

        if ($assessment === null) {
            $assessment = ComicTechAssessment::query()->create([
                'church_id' => $church->id,
                'user_id' => $user->id,
                'status' => ComicTechAssessmentStatus::Draft,
            ]);
        }

        DB::transaction(function () use ($assessment, $areas, $data, $request) {
            foreach ($areas as $areaId) {
                $score = $data['scores'][$areaId] ?? $data['scores'][(string) $areaId] ?? null;

                if ($score === null || $score === '') {
                    continue;
                }

                ComicTechResponse::query()->updateOrCreate(
                    ['comic_tech_assessment_id' => $assessment->id, 'comic_tech_area_id' => $areaId],
                    ['score' => (int) $score],
                );
            }

            if ($request->boolean('complete')) {
                $assessment->load('responses.area');
                $this->advisor->complete($assessment);
            }
        });

        return redirect()
            ->route($redirect, $parameter)
            ->with('status', $request->boolean('complete') ? __('Technology readiness assessment completed.') : __('Technology readiness draft saved.'));
    }

    /**
     * @return list<array{value: int, label: string}>
     */
    private function scale(): array
    {
        $options = ComicScaleOption::query()->orderBy('sort_order')->get();

        if ($options->isNotEmpty()) {
            return $options->map(fn (ComicScaleOption $option) => [
                'value' => (int) $option->value,
                'label' => $option->label,
            ])->all();
        }

        return [
            ['value' => 1, 'label' => 'Beginning'],
            ['value' => 2, 'label' => 'Developing'],
            ['value' => 3, 'label' => 'Functional'],
            ['value' => 4, 'label' => 'Established'],
            ['value' => 5, 'label' => 'Advanced'],
        ];
    }
}

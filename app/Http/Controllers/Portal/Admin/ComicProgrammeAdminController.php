<?php

namespace App\Http\Controllers\Portal\Admin;

use App\Comic\ComicProgrammeAccess;
use App\Http\Controllers\Controller;
use App\Models\ComicInfraArea;
use App\Models\ComicMaturityStage;
use App\Models\ComicMaturityWeight;
use App\Models\ComicProgrammeStage;
use App\Models\ComicSkillArea;
use App\Models\ComicTeamCapacityWeight;
use App\Models\ComicTeamRole;
use App\Models\ComicTechArea;
use App\Models\ComicTechRule;
use App\Support\Comic\ComicNavigation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ComicProgrammeAdminController extends Controller
{
    public function __construct(private ComicProgrammeAccess $access) {}

    public function index(): View
    {
        $this->ensureCatalogue();

        return view('pages.portal.comic.programme', [
            'user' => $this->authenticatedUser(),
            'groups' => ComicNavigation::admin('comic-programme'),
        ]);
    }

    public function infrastructure(): View
    {
        $this->ensureCatalogue();

        return view('pages.portal.comic.infrastructure-areas', [
            'user' => $this->authenticatedUser(),
            'groups' => ComicNavigation::admin('comic-programme'),
            'areas' => ComicInfraArea::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function storeInfrastructure(Request $request): RedirectResponse
    {
        $this->ensureCatalogue();
        $data = $this->areaData($request);
        ComicInfraArea::query()->create([
            ...$data,
            'slug' => $this->slug(ComicInfraArea::class, $data['name']),
        ]);

        return back()->with('status', __('Infrastructure area added.'));
    }

    public function updateInfrastructure(Request $request, ComicInfraArea $area): RedirectResponse
    {
        $this->ensureCatalogue();
        $area->update($this->areaData($request));

        return back()->with('status', __('Infrastructure area saved.'));
    }

    public function team(): View
    {
        $this->ensureCatalogue();

        return view('pages.portal.comic.team-catalog', [
            'user' => $this->authenticatedUser(),
            'groups' => ComicNavigation::admin('comic-programme'),
            'roles' => ComicTeamRole::query()->orderBy('sort_order')->orderBy('id')->get(),
            'skills' => ComicSkillArea::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function storeRole(Request $request): RedirectResponse
    {
        $this->ensureCatalogue();
        $data = $this->areaData($request);
        ComicTeamRole::query()->create([...$data, 'slug' => $this->slug(ComicTeamRole::class, $data['name'])]);

        return back()->with('status', __('Team role added.'));
    }

    public function updateRole(Request $request, ComicTeamRole $role): RedirectResponse
    {
        $this->ensureCatalogue();
        $role->update($this->areaData($request));

        return back()->with('status', __('Team role saved.'));
    }

    public function storeSkill(Request $request): RedirectResponse
    {
        $this->ensureCatalogue();
        $data = $this->areaData($request);
        ComicSkillArea::query()->create([...$data, 'slug' => $this->slug(ComicSkillArea::class, $data['name'])]);

        return back()->with('status', __('Skill area added.'));
    }

    public function updateSkill(Request $request, ComicSkillArea $skill): RedirectResponse
    {
        $this->ensureCatalogue();
        $skill->update($this->areaData($request));

        return back()->with('status', __('Skill area saved.'));
    }

    public function stages(): View
    {
        abort_unless($this->access->configureStages($this->authenticatedUser()), 404);

        return view('pages.portal.comic.programme-stages', [
            'user' => $this->authenticatedUser(),
            'groups' => ComicNavigation::admin('comic-journey'),
            'stages' => ComicProgrammeStage::query()->orderBy('phase_number')->get(),
        ]);
    }

    public function updateStage(Request $request, ComicProgrammeStage $stage): RedirectResponse
    {
        abort_unless($this->access->configureStages($this->authenticatedUser()), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:2000'],
            'threshold' => ['nullable', 'integer', 'min:0', 'max:100'],
        ]);

        $stage->update($data);

        return back()->with('status', __('Programme stage saved.'));
    }

    public function technology(): View
    {
        $this->ensureCatalogue();

        return view('pages.portal.comic.technology-admin', [
            'user' => $this->authenticatedUser(),
            'groups' => ComicNavigation::admin('comic-programme'),
            'areas' => ComicTechArea::query()->orderBy('sort_order')->orderBy('id')->get(),
            'rules' => ComicTechRule::query()->with('area')->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function storeTechnologyArea(Request $request): RedirectResponse
    {
        $this->ensureCatalogue();
        $data = $this->areaData($request);
        ComicTechArea::query()->create([...$data, 'slug' => $this->slug(ComicTechArea::class, $data['name'])]);

        return back()->with('status', __('Technology area added.'));
    }

    public function updateTechnologyArea(Request $request, ComicTechArea $area): RedirectResponse
    {
        $this->ensureCatalogue();
        $area->update($this->areaData($request));

        return back()->with('status', __('Technology area saved.'));
    }

    public function storeTechnologyRule(Request $request): RedirectResponse
    {
        $this->ensureCatalogue();
        ComicTechRule::query()->create($this->ruleData($request));

        return back()->with('status', __('Technology recommendation rule added.'));
    }

    public function updateTechnologyRule(Request $request, ComicTechRule $rule): RedirectResponse
    {
        $this->ensureCatalogue();
        $rule->update($this->ruleData($request, $rule));

        return back()->with('status', __('Technology recommendation rule saved.'));
    }

    public function destroyTechnologyRule(ComicTechRule $rule): RedirectResponse
    {
        $this->ensureCatalogue();
        $rule->delete();

        return back()->with('status', __('Technology recommendation rule removed.'));
    }

    public function maturity(): View
    {
        $this->ensureCatalogue();

        return view('pages.portal.comic.maturity', [
            'user' => $this->authenticatedUser(),
            'groups' => ComicNavigation::admin('comic-programme'),
            'weights' => ComicMaturityWeight::query()->orderBy('sort_order')->get(),
            'stages' => ComicMaturityStage::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function updateMaturity(Request $request): RedirectResponse
    {
        $this->ensureCatalogue();

        $data = $request->validate([
            'weights' => ['required', 'array'],
            'weights.*.weight' => ['required', 'numeric', 'min:0', 'max:100'],
            'weights.*.label' => ['required', 'string', 'max:80'],
            'stages' => ['required', 'array'],
            'stages.*.name' => ['required', 'string', 'max:80'],
            'stages.*.description' => ['nullable', 'string', 'max:1000'],
            'stages.*.min_score' => ['required', 'numeric', 'min:0', 'max:5'],
        ]);

        foreach ($data['weights'] as $id => $weight) {
            $active = $request->input('weights.'.$id.'.is_active');

            ComicMaturityWeight::query()->whereKey($id)->update([
                'label' => $weight['label'],
                'weight' => $weight['weight'],
                'is_active' => $active === '1' || $active === 1 || (is_array($active) && in_array('1', $active, true)),
            ]);
        }

        foreach ($data['stages'] as $id => $stage) {
            ComicMaturityStage::query()->whereKey($id)->update([
                'name' => $stage['name'],
                'description' => $stage['description'] ?? null,
                'min_score' => $stage['min_score'],
            ]);
        }

        return back()->with('status', __('Maturity index settings saved.'));
    }

    public function capacity(): View
    {
        $this->ensureCatalogue();

        return view('pages.portal.comic.capacity-weights', [
            'user' => $this->authenticatedUser(),
            'groups' => ComicNavigation::admin('comic-programme'),
            'weights' => ComicTeamCapacityWeight::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function updateCapacity(Request $request): RedirectResponse
    {
        $this->ensureCatalogue();

        $data = $request->validate([
            'weights' => ['required', 'array'],
            'weights.*.weight' => ['required', 'numeric', 'min:0', 'max:100'],
            'weights.*.label' => ['required', 'string', 'max:80'],
        ]);

        foreach ($data['weights'] as $id => $weight) {
            $active = $request->input('weights.'.$id.'.is_active');

            ComicTeamCapacityWeight::query()->whereKey($id)->update([
                'label' => $weight['label'],
                'weight' => $weight['weight'],
                'is_active' => $active === '1' || $active === 1 || (is_array($active) && in_array('1', $active, true)),
            ]);
        }

        return back()->with('status', __('Team capacity weights saved.'));
    }

    private function ensureCatalogue(): void
    {
        abort_unless($this->access->configureCatalogue($this->authenticatedUser()), 404);
    }

    /**
     * @return array{name: string, description: ?string, sort_order: int, is_active: bool}
     */
    private function areaData(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        return [
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function ruleData(Request $request, ?ComicTechRule $rule = null): array
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:80', Rule::unique('comic_tech_rules', 'code')->ignore($rule)],
            'comic_tech_area_id' => ['nullable', 'integer', 'exists:comic_tech_areas,id'],
            'min_score' => ['nullable', 'numeric', 'min:1', 'max:5'],
            'max_score' => ['nullable', 'numeric', 'min:1', 'max:5'],
            'title' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        return [
            ...$data,
            'comic_tech_area_id' => $data['comic_tech_area_id'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ];
    }

    /**
     * @param  class-string  $model
     */
    private function slug(string $model, string $name): string
    {
        $base = Str::slug($name) ?: 'item';
        $slug = $base;
        $suffix = 2;

        while ($model::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}

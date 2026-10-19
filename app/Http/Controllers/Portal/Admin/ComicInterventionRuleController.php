<?php

namespace App\Http\Controllers\Portal\Admin;

use App\Comic\ComicProgrammeAccess;
use App\Enums\ComicInterventionSource;
use App\Http\Controllers\Controller;
use App\Models\ComicCategory;
use App\Models\ComicInterventionRule;
use App\Models\ComicLevel;
use App\Support\Comic\ComicNavigation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ComicInterventionRuleController extends Controller
{
    public function __construct(private ComicProgrammeAccess $access) {}

    public function index(): View
    {
        $this->ensureAdmin();

        return view('pages.portal.comic.intervention-rules', [
            'user' => $this->authenticatedUser(),
            'groups' => ComicNavigation::admin('comic-interventions'),
            'rules' => ComicInterventionRule::query()->with(['category', 'level'])->orderBy('sort_order')->orderBy('id')->paginate(25),
            'sources' => ComicInterventionSource::cases(),
            'levels' => ComicLevel::query()->orderBy('sort_order')->get(),
            'categories' => ComicCategory::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        ComicInterventionRule::query()->create($this->data($request));

        return redirect()->route('portal.admin.comic.interventions.rules.index')->with('status', 'Intervention rule added.');
    }

    public function edit(ComicInterventionRule $rule): View
    {
        $this->ensureAdmin();

        return view('pages.portal.comic.intervention-rule-edit', [
            'user' => $this->authenticatedUser(),
            'groups' => ComicNavigation::admin('comic-interventions'),
            'rule' => $rule,
            'sources' => ComicInterventionSource::cases(),
            'levels' => ComicLevel::query()->orderBy('sort_order')->get(),
            'categories' => ComicCategory::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, ComicInterventionRule $rule): RedirectResponse
    {
        $this->ensureAdmin();
        $rule->update($this->data($request));

        return redirect()->route('portal.admin.comic.interventions.rules.index')->with('status', 'Intervention rule saved.');
    }

    public function destroy(ComicInterventionRule $rule): RedirectResponse
    {
        $this->ensureAdmin();
        $rule->delete();

        return redirect()->route('portal.admin.comic.interventions.rules.index')->with('status', 'Intervention rule removed.');
    }

    private function ensureAdmin(): void
    {
        if (! $this->access->configureRules($this->authenticatedUser())) {
            abort(404);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function data(Request $request): array
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:120', Rule::unique('comic_intervention_rules', 'code')->ignore($request->route('rule'))],
            'source' => ['required', Rule::enum(ComicInterventionSource::class)],
            'comic_category_id' => ['nullable', 'exists:comic_categories,id'],
            'comic_level_id' => ['nullable', 'exists:comic_levels,id'],
            'min_score' => ['nullable', 'numeric'],
            'max_score' => ['nullable', 'numeric'],
            'problem' => ['required', 'string'],
            'objective' => ['required', 'string'],
            'recommended_action' => ['required', 'string'],
            'responsible' => ['required', 'string', 'max:255'],
            'required_resources' => ['required', 'string'],
            'estimated_duration' => ['required', 'string', 'max:255'],
            'priority_level' => ['required', 'string', 'max:40'],
            'target_outcome' => ['required', 'string'],
            'review_after_days' => ['required', 'integer', 'min:1', 'max:3650'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['comic_category_id'] = $data['comic_category_id'] ?: null;
        $data['comic_level_id'] = $data['comic_level_id'] ?: null;
        $data['min_score'] = $data['min_score'] === null || $data['min_score'] === '' ? null : $data['min_score'];
        $data['max_score'] = $data['max_score'] === null || $data['max_score'] === '' ? null : $data['max_score'];
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}

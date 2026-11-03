<?php

namespace App\Http\Controllers\Portal\Admin;

use App\Comic\ComicAccess;
use App\Enums\ComicRecommendationKind;
use App\Http\Controllers\Controller;
use App\Models\ComicCategory;
use App\Models\ComicLevel;
use App\Models\ComicRecommendationRule;
use App\Support\Comic\ComicNavigation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ComicRecommendationRuleController extends Controller
{
    public function __construct(private ComicAccess $access) {}

    public function index(Request $request): View
    {
        $this->ensureAdmin();
        $kind = $request->string('kind')->toString();

        $rules = ComicRecommendationRule::query()
            ->with(['category', 'level'])
            ->when($kind !== '', fn ($query) => $query->where('kind', $kind))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        return view('pages.portal.comic.rules', [
            'user' => $this->authenticatedUser(),
            'groups' => ComicNavigation::admin('comic-assessment'),
            'rules' => $rules,
            'kinds' => ComicRecommendationKind::cases(),
            'levels' => ComicLevel::query()->orderBy('sort_order')->get(),
            'categories' => ComicCategory::query()->orderBy('sort_order')->get(),
            'kind' => $kind,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        ComicRecommendationRule::query()->create($this->data($request));

        return redirect()->route('portal.admin.comic.rules.index')->with('status', 'Recommendation rule added.');
    }

    public function edit(ComicRecommendationRule $rule): View
    {
        $this->ensureAdmin();

        return view('pages.portal.comic.rule-edit', [
            'user' => $this->authenticatedUser(),
            'groups' => ComicNavigation::admin('comic-assessment'),
            'rule' => $rule,
            'kinds' => ComicRecommendationKind::cases(),
            'levels' => ComicLevel::query()->orderBy('sort_order')->get(),
            'categories' => ComicCategory::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, ComicRecommendationRule $rule): RedirectResponse
    {
        $this->ensureAdmin();
        $rule->update($this->data($request));

        return redirect()->route('portal.admin.comic.rules.index')->with('status', 'Recommendation rule saved.');
    }

    public function destroy(ComicRecommendationRule $rule): RedirectResponse
    {
        $this->ensureAdmin();
        $rule->delete();

        return redirect()->route('portal.admin.comic.rules.index')->with('status', 'Recommendation rule removed.');
    }

    private function ensureAdmin(): void
    {
        if (! $this->access->configureFramework($this->authenticatedUser())) {
            abort(404);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function data(Request $request): array
    {
        $data = $request->validate([
            'comic_category_id' => ['nullable', 'exists:comic_categories,id'],
            'comic_level_id' => ['nullable', 'exists:comic_levels,id'],
            'kind' => ['required', Rule::enum(ComicRecommendationKind::class)],
            'min_score' => ['required', 'numeric', 'min:0', 'max:999'],
            'max_score' => ['required', 'numeric', 'min:0', 'max:999', 'gte:min_score'],
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'participation' => ['required', 'string'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['required', 'boolean'],
        ]);
        $data['comic_category_id'] = $data['comic_category_id'] ?: null;
        $data['comic_level_id'] = $data['comic_level_id'] ?: null;

        return $data;
    }
}

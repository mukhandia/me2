<?php

namespace App\Http\Controllers\Portal\Admin;

use App\Comic\ComicAccess;
use App\Enums\ComicThresholdComparison;
use App\Enums\ComicThresholdKey;
use App\Http\Controllers\Controller;
use App\Models\ComicCategory;
use App\Models\ComicLevel;
use App\Models\ComicQuestion;
use App\Models\ComicScaleOption;
use App\Models\ComicThreshold;
use App\Support\Comic\ComicNavigation;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ComicFrameworkController extends Controller
{
    public function __construct(private ComicAccess $access) {}

    public function index(): View
    {
        $this->ensureAdmin();

        return view('pages.portal.comic.framework', [
            'user' => $this->authenticatedUser(),
            'groups' => ComicNavigation::admin('comic-assessment'),
            'levels' => ComicLevel::query()->withCount('categories')->orderBy('sort_order')->orderBy('id')->get(),
            'scale' => ComicScaleOption::query()->orderBy('sort_order')->orderBy('value')->get(),
            'thresholds' => ComicThreshold::query()->orderBy('id')->get(),
            'comparisons' => ComicThresholdComparison::cases(),
        ]);
    }

    public function updateThresholds(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'thresholds' => ['required', 'array'],
            'thresholds.*.label' => ['required', 'string', 'max:255'],
            'thresholds.*.comparison' => ['required', Rule::enum(ComicThresholdComparison::class)],
            'thresholds.*.score' => ['required', 'numeric', 'min:0', 'max:999'],
            'thresholds.*.description' => ['nullable', 'string'],
        ]);

        foreach (ComicThresholdKey::cases() as $key) {
            $payload = $data['thresholds'][$key->value] ?? null;
            if ($payload === null) {
                continue;
            }

            ComicThreshold::query()->updateOrCreate(
                ['key' => $key->value],
                [
                    'label' => $payload['label'],
                    'comparison' => $payload['comparison'],
                    'score' => $payload['score'],
                    'description' => $payload['description'] ?? null,
                ],
            );
        }

        return back()->with('status', 'Score thresholds saved.');
    }

    public function storeScale(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        ComicScaleOption::query()->create($this->scaleData($request));

        return back()->with('status', 'Scale option added.');
    }

    public function updateScale(Request $request, ComicScaleOption $option): RedirectResponse
    {
        $this->ensureAdmin();
        $option->update($this->scaleData($request, $option));

        return back()->with('status', 'Scale option updated.');
    }

    public function destroyScale(ComicScaleOption $option): RedirectResponse
    {
        $this->ensureAdmin();
        if (ComicScaleOption::query()->count() <= 1) {
            return back()->withErrors(['scale' => 'Keep at least one scale option.']);
        }

        $option->delete();

        return back()->with('status', 'Scale option removed.');
    }

    public function storeLevel(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        $level = ComicLevel::query()->create($this->levelData($request));

        return redirect()
            ->route('portal.admin.comic.levels.show', $level)
            ->with('status', 'Level added.');
    }

    public function showLevel(ComicLevel $level): View
    {
        $this->ensureAdmin();
        $level->load(['categories.questions']);

        return view('pages.portal.comic.level', [
            'user' => $this->authenticatedUser(),
            'groups' => ComicNavigation::admin('comic-assessment'),
            'level' => $level,
        ]);
    }

    public function updateLevel(Request $request, ComicLevel $level): RedirectResponse
    {
        $this->ensureAdmin();
        $level->update($this->levelData($request, $level));

        return back()->with('status', 'Level saved.');
    }

    public function destroyLevel(ComicLevel $level): RedirectResponse
    {
        $this->ensureAdmin();

        try {
            $level->delete();
        } catch (QueryException) {
            return back()->withErrors(['level' => 'Deactivate this level instead. Assessment responses still use its questions.']);
        }

        return redirect()->route('portal.admin.comic.framework')->with('status', 'Level removed.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        $category = ComicCategory::query()->create($this->categoryData($request));
        $this->syncTechnologyFlag($category);

        return redirect()
            ->route('portal.admin.comic.levels.show', $category->comic_level_id)
            ->with('status', 'Category added.');
    }

    public function updateCategory(Request $request, ComicCategory $category): RedirectResponse
    {
        $this->ensureAdmin();
        $category->update($this->categoryData($request, $category));
        $this->syncTechnologyFlag($category);

        return back()->with('status', 'Category saved.');
    }

    public function destroyCategory(ComicCategory $category): RedirectResponse
    {
        $this->ensureAdmin();
        $levelId = $category->comic_level_id;

        try {
            $category->delete();
        } catch (QueryException) {
            return back()->withErrors(['category' => 'Deactivate this category instead. Assessment responses still use its questions.']);
        }

        return redirect()->route('portal.admin.comic.levels.show', $levelId)->with('status', 'Category removed.');
    }

    public function storeQuestion(Request $request): RedirectResponse
    {
        $this->ensureAdmin();
        ComicQuestion::query()->create($this->questionData($request));

        return back()->with('status', 'Question added.');
    }

    public function updateQuestion(Request $request, ComicQuestion $question): RedirectResponse
    {
        $this->ensureAdmin();
        $question->update($this->questionData($request, $question));

        return back()->with('status', 'Question saved.');
    }

    public function destroyQuestion(ComicQuestion $question): RedirectResponse
    {
        $this->ensureAdmin();

        try {
            $question->delete();
        } catch (QueryException) {
            return back()->withErrors(['question' => 'Deactivate this question instead. Churches have already answered it.']);
        }

        return back()->with('status', 'Question removed.');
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
    private function scaleData(Request $request, ?ComicScaleOption $option = null): array
    {
        $data = $request->validate([
            'value' => ['required', 'numeric', 'min:0', 'max:999', Rule::unique('comic_scale_options', 'value')->ignore($option)],
            'label' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function levelData(Request $request, ?ComicLevel $level = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('comic_levels', 'slug')->ignore($level)],
            'description' => ['nullable', 'string'],
            'weight' => ['required', 'numeric', 'min:0', 'max:999'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['required', 'boolean'],
        ]);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['name'], 'comic_levels', $level?->id);

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function categoryData(Request $request, ?ComicCategory $category = null): array
    {
        $data = $request->validate([
            'comic_level_id' => ['required', 'exists:comic_levels,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('comic_categories', 'slug')->ignore($category)],
            'description' => ['nullable', 'string'],
            'weight' => ['required', 'numeric', 'min:0', 'max:999'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['required', 'boolean'],
            'is_technology_readiness' => ['required', 'boolean'],
        ]);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['name'], 'comic_categories', $category?->id);

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function questionData(Request $request, ?ComicQuestion $question = null): array
    {
        return $request->validate([
            'comic_category_id' => ['required', 'exists:comic_categories,id'],
            'prompt' => ['required', 'string'],
            'help_text' => ['nullable', 'string'],
            'weight' => ['required', 'numeric', 'min:0', 'max:999'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['required', 'boolean'],
        ]);
    }

    private function syncTechnologyFlag(ComicCategory $category): void
    {
        if (! $category->is_technology_readiness) {
            return;
        }

        ComicCategory::query()
            ->whereKeyNot($category->id)
            ->where('is_technology_readiness', true)
            ->update(['is_technology_readiness' => false]);
    }

    private function uniqueSlug(string $source, string $table, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'item';
        $slug = $base;
        $suffix = 2;

        while (
            DB::table($table)
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}

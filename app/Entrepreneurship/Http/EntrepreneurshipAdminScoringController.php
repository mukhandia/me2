<?php

namespace App\Entrepreneurship\Http;

use App\Entrepreneurship\Models\EntrepreneurshipScoringConfig;
use App\Entrepreneurship\Support\EntrepreneurshipAdminNavigation;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EntrepreneurshipAdminScoringController extends Controller
{
    public function edit(): View
    {
        $config = EntrepreneurshipScoringConfig::active()
            ?? EntrepreneurshipScoringConfig::query()->latest('version')->first();

        return view('entrepreneurship.admin.scoring', [
            'user' => auth()->user(),
            'groups' => EntrepreneurshipAdminNavigation::groups('scoring'),
            'config' => $config,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'dimensions' => ['required', 'array', 'min:1'],
            'dimensions.*.key' => ['required', 'string', 'max:100'],
            'dimensions.*.label' => ['required', 'string', 'max:255'],
            'dimensions.*.weight' => ['required', 'numeric', 'min:0'],
            'dimensions.*.rating_labels' => ['required', 'string', 'max:1000'],
            'dimensions.*.rating_values' => ['required', 'string', 'max:1000'],
            'threshold_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $dimensions = collect($data['dimensions'])
            ->map(function (array $dimension) {
                $labels = collect(explode(',', $dimension['rating_labels']))
                    ->map(fn (string $item) => trim($item))
                    ->filter()
                    ->values()
                    ->all();
                $values = collect(explode(',', $dimension['rating_values']))
                    ->map(fn (string $item) => (float) trim($item))
                    ->values()
                    ->all();

                return [
                    'key' => $dimension['key'],
                    'label' => $dimension['label'],
                    'weight' => (float) $dimension['weight'],
                    'rating_labels' => $labels,
                    'rating_values' => $values,
                ];
            })
            ->all();

        $current = EntrepreneurshipScoringConfig::active()
            ?? EntrepreneurshipScoringConfig::query()->latest('version')->first();
        $nextVersion = ((int) ($current?->version ?? 0)) + 1;

        DB::transaction(function () use ($data, $dimensions, $nextVersion) {
            EntrepreneurshipScoringConfig::query()->update(['is_active' => false]);

            EntrepreneurshipScoringConfig::query()->create([
                'version' => $nextVersion,
                'name' => $data['name'],
                'is_active' => true,
                'dimensions' => $dimensions,
                'thresholds' => [
                    'notes' => $data['threshold_notes'] ?? null,
                ],
                // Auto-decision stays off until ME2 explicitly unlocks thresholds.
                'auto_decision_enabled' => false,
            ]);
        });

        return redirect()
            ->route('portal.admin.entrepreneurship.scoring')
            ->with('status', __('Scoring configuration saved as version :version. Auto-decision remains disabled until ME2 approves thresholds.', [
                'version' => $nextVersion,
            ]));
    }
}

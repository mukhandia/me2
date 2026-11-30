<?php

namespace App\Entrepreneurship\Http;

use App\Entrepreneurship\Content\EntrepreneurshipCopy;
use App\Entrepreneurship\Content\EntrepreneurshipPage;
use App\Entrepreneurship\Support\EntrepreneurshipAdminNavigation;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EntrepreneurshipAdminController extends Controller
{
    public function content(): View
    {
        $user = auth()->user();
        $storedBlocks = DB::table('entrepreneurship_content_blocks')
            ->pluck('body', 'block_key');

        $blocks = collect($this->contentBlocks())
            ->map(fn (array $block, string $key) => [
                'key' => $key,
                'label' => $block['label'],
                'body' => $storedBlocks->get($key, $block['default']),
            ])
            ->values()
            ->all();

        return view('entrepreneurship.admin.content', [
            'user' => $user,
            'groups' => $this->navigationGroups('content'),
            'blocks' => $blocks,
        ]);
    }

    public function updateContent(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'blocks' => ['required', 'array'],
            'blocks.*' => ['nullable', 'string', 'max:5000'],
        ]);

        foreach ($this->contentBlocks() as $key => $block) {
            if (! array_key_exists($key, $data['blocks'])) {
                continue;
            }

            $body = trim((string) $data['blocks'][$key]);

            if ($body === '' || $body === $block['default']) {
                DB::table('entrepreneurship_content_blocks')
                    ->where('block_key', $key)
                    ->delete();

                continue;
            }

            DB::table('entrepreneurship_content_blocks')->updateOrInsert(
                ['block_key' => $key],
                ['body' => $body, 'updated_at' => now(), 'created_at' => now()],
            );
        }

        return redirect()
            ->route('portal.admin.entrepreneurship.content')
            ->with('status', __('Entrepreneurship content saved.'));
    }

    public function impact(): View
    {
        $user = auth()->user();
        $storedIndicators = DB::table('entrepreneurship_impact_indicators')
            ->get()
            ->keyBy('indicator_key');

        $groups = collect($this->impactDefinitions())
            ->map(function (array $group) use ($storedIndicators) {
                $group['indicators'] = collect($group['indicators'])
                    ->map(function (array $indicator) use ($storedIndicators) {
                        $stored = $storedIndicators->get($indicator['key']);

                        return [
                            ...$indicator,
                            'value' => $stored?->value,
                            'is_public' => $stored === null || (bool) $stored->is_public,
                        ];
                    })
                    ->all();

                return $group;
            })
            ->all();

        return view('entrepreneurship.admin.impact', [
            'user' => $user,
            'groups' => $this->navigationGroups('impact'),
            'impactGroups' => $groups,
        ]);
    }

    public function updateImpact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'indicators' => ['required', 'array'],
            'indicators.*' => ['array'],
            'indicators.*.value' => ['nullable', 'string', 'max:255'],
            'indicators.*.is_public' => ['nullable', 'boolean'],
        ]);

        $payloads = $data['indicators'];

        foreach ($this->impactDefinitions() as $group) {
            foreach ($group['indicators'] as $indicator) {
                $payload = $payloads[$indicator['key']] ?? [];
                $value = trim((string) ($payload['value'] ?? ''));

                DB::table('entrepreneurship_impact_indicators')->updateOrInsert(
                    ['indicator_key' => $indicator['key']],
                    [
                        'group_key' => $group['key'],
                        'label' => $indicator['label'],
                        'value' => $value !== '' ? $value : null,
                        'is_public' => filter_var($payload['is_public'] ?? false, FILTER_VALIDATE_BOOLEAN),
                        'sort_order' => $indicator['sort_order'],
                        'updated_at' => now(),
                        'created_at' => now(),
                    ],
                );
            }
        }

        return redirect()
            ->route('portal.admin.entrepreneurship.impact')
            ->with('status', __('Impact indicators saved.'));
    }

    /**
     * @return array<string, array{label: string, default: string}>
     */
    private function contentBlocks(): array
    {
        if (class_exists(EntrepreneurshipCopy::class) && method_exists(EntrepreneurshipCopy::class, 'blocks')) {
            return EntrepreneurshipCopy::blocks();
        }

        return [
            'headline' => [
                'label' => __('Headline'),
                'default' => EntrepreneurshipPage::headline(),
            ],
            'sub_copy' => [
                'label' => __('Introduction'),
                'default' => EntrepreneurshipPage::subCopy(),
            ],
            'impact_outcome' => [
                'label' => __('Impact outcome'),
                'default' => EntrepreneurshipPage::impactOutcome(),
            ],
        ];
    }

    /**
     * @return list<array{
     *     key: string,
     *     name: string,
     *     indicators: list<array{key: string, label: string, sort_order: int}>
     * }>
     */
    private function impactDefinitions(): array
    {
        return [
            [
                'key' => 'reach_activity',
                'name' => __('Reach & Activity'),
                'indicators' => [
                    ['key' => 'young_people_participating_in_skills_camps', 'label' => __('Young people participating in Skills Camps'), 'sort_order' => 0],
                    ['key' => 'business_ideas_developed', 'label' => __('Business ideas developed'), 'sort_order' => 1],
                    ['key' => 'entrepreneurs_assessed', 'label' => __('Entrepreneurs assessed'), 'sort_order' => 2],
                    ['key' => 'start_ups_supported', 'label' => __('Start-ups supported'), 'sort_order' => 3],
                    ['key' => 'mentors_and_partners_engaged', 'label' => __('Mentors and partners engaged'), 'sort_order' => 4],
                ],
            ],
            [
                'key' => 'enterprise_progress',
                'name' => __('Enterprise Progress'),
                'indicators' => [
                    ['key' => 'enterprises_launched', 'label' => __('Enterprises launched'), 'sort_order' => 0],
                    ['key' => 'enterprises_still_operating', 'label' => __('Enterprises still operating'), 'sort_order' => 1],
                    ['key' => 'enterprises_reaching_stability', 'label' => __('Enterprises reaching stability'), 'sort_order' => 2],
                    ['key' => 'businesses_generating_revenue', 'label' => __('Businesses generating revenue'), 'sort_order' => 3],
                    ['key' => 'market_linkages_established', 'label' => __('Market linkages established'), 'sort_order' => 4],
                ],
            ],
            [
                'key' => 'economic_community',
                'name' => __('Economic & Community Impact'),
                'indicators' => [
                    ['key' => 'young_people_earning_sustainable_income', 'label' => __('Young people earning sustainable income'), 'sort_order' => 0],
                    ['key' => 'jobs_created', 'label' => __('Jobs created'), 'sort_order' => 1],
                    ['key' => 'livelihoods_strengthened', 'label' => __('Livelihoods strengthened'), 'sort_order' => 2],
                    ['key' => 'enterprises_demonstrating_resilience_and_growth', 'label' => __('Enterprises demonstrating resilience and growth'), 'sort_order' => 3],
                    ['key' => 'community_needs_addressed_through_enterprise_solutions', 'label' => __('Community needs addressed through enterprise solutions'), 'sort_order' => 4],
                ],
            ],
        ];
    }

    /**
     * @return list<array{label: string, items: list<array{label: string, icon: string, href: string, active: bool}>}>
     */
    protected function navigationGroups(string $active): array
    {
        return EntrepreneurshipAdminNavigation::groups($active);
    }
}

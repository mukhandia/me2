<?php

namespace App\Infrastructure;

use App\Enums\ComicInfrastructureStatus;
use App\Mentorship\Models\ExpertProfile;
use App\Models\Church;
use App\Models\ComicInfraRating;
use App\Partnerships\PartnershipApplication;
use App\Partnerships\PartnershipStatus;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class InfraGuidanceLibrary
{
    /**
     * @return Collection<int, InfraGuidance>
     */
    public function active(): Collection
    {
        if (! Schema::hasTable('infra_guidance')) {
            return collect();
        }

        return InfraGuidance::query()
            ->with(['area', 'partners.partnership', 'partners.expert.user'])
            ->where('is_active', true)
            ->get();
    }

    /**
     * @return array<string, list<array<string, mixed>>>
     */
    public function byMatchSlug(): array
    {
        $grouped = [];

        foreach ($this->active() as $guidance) {
            foreach ((array) $guidance->match_slugs as $slug) {
                if (! is_string($slug) || $slug === '') {
                    continue;
                }

                $grouped[$slug][] = $this->present($guidance);
            }
        }

        return $grouped;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function gapsFor(Church $church): array
    {
        if (! Schema::hasTable('comic_infra_ratings')) {
            return [];
        }

        $gapIds = ComicInfraRating::query()
            ->where('church_id', $church->id)
            ->get()
            ->filter(fn (ComicInfraRating $rating) => $rating->status !== ComicInfrastructureStatus::Existing)
            ->pluck('comic_infra_area_id');

        return $this->active()
            ->filter(fn (InfraGuidance $guidance) => $gapIds->contains($guidance->comic_infra_area_id))
            ->sortBy(fn (InfraGuidance $guidance) => $guidance->area?->sort_order ?? 0)
            ->map(fn (InfraGuidance $guidance) => $this->present($guidance))
            ->values()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $report
     * @return array<string, mixed>
     */
    public function attachToReport(array $report): array
    {
        $grouped = $this->byMatchSlug();

        if (isset($report['infrastructure']) && is_array($report['infrastructure'])) {
            $report['infrastructure'] = array_map(
                fn (array $item) => $this->withMatches($item, $grouped),
                $report['infrastructure'],
            );
        }

        if (isset($report['technology_readiness']['narratives']) && is_array($report['technology_readiness']['narratives'])) {
            $report['technology_readiness']['narratives'] = array_map(
                fn (array $item) => $this->withMatches($item, $grouped),
                $report['technology_readiness']['narratives'],
            );
        }

        return $report;
    }

    /**
     * @return array<string, mixed>
     */
    public function present(InfraGuidance $guidance): array
    {
        return [
            'slug' => $guidance->area?->slug,
            'title' => (string) ($guidance->area?->name ?? ''),
            'purpose' => $guidance->purpose,
            'checklist' => array_values((array) $guidance->checklist),
            'use_cases' => array_values((array) $guidance->use_cases),
            'equipment' => array_values((array) $guidance->equipment),
            'skills' => array_values((array) $guidance->skills),
            'pathway' => array_values((array) $guidance->pathway),
            'partners' => $this->visiblePartners($guidance),
        ];
    }

    /**
     * @return list<array{name: string, url: ?string, kind: string}>
     */
    public function visiblePartners(InfraGuidance $guidance): array
    {
        return $guidance->partners
            ->filter(fn (InfraGuidePartner $link) => $this->linkIsVisible($link))
            ->map(function (InfraGuidePartner $link): array {
                if ($link->partnership instanceof PartnershipApplication) {
                    return [
                        'name' => $link->partnership->organization_name,
                        'url' => $link->partnership->website,
                        'kind' => 'partner',
                    ];
                }

                return [
                    'name' => (string) ($link->expert?->user?->name ?? ''),
                    'url' => null,
                    'kind' => 'expert',
                ];
            })
            ->filter(fn (array $partner) => $partner['name'] !== '')
            ->values()
            ->all();
    }

    public function linkIsVisible(InfraGuidePartner $link): bool
    {
        if (! $link->is_approved) {
            return false;
        }

        if ($link->partnership instanceof PartnershipApplication) {
            return $link->partnership->status === PartnershipStatus::Approved;
        }

        return $link->expert instanceof ExpertProfile && $link->expert->is_approved;
    }

    /**
     * @param  array<string, mixed>  $item
     * @param  array<string, list<array<string, mixed>>>  $grouped
     * @return array<string, mixed>
     */
    private function withMatches(array $item, array $grouped): array
    {
        $slug = $item['category_slug'] ?? null;
        $item['guidance'] = is_string($slug) ? ($grouped[$slug] ?? []) : [];

        return $item;
    }
}

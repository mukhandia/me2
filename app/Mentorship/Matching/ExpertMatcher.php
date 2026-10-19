<?php

namespace App\Mentorship\Matching;

use App\Mentorship\Models\ExpertProfile;
use App\Mentorship\Models\SupportMatchSuggestion;
use App\Mentorship\Models\SupportRequest;

class ExpertMatcher
{
    /**
     * Rank approved experts for a request.
     *
     * Order is fixed: the need must match an expertise area, then primary
     * expertise outranks secondary expertise, then the same region outranks
     * the same country and other locations, then availability.
     *
     * @return list<array{profile: ExpertProfile, expertise_rank: int, region_rank: int, availability_rank: int}>
     */
    public function rank(SupportRequest $request): array
    {
        $request->loadMissing('region');

        $profiles = ExpertProfile::query()
            ->approvedSupport()
            ->with(['expertises', 'region', 'user'])
            ->whereHas('expertises', fn ($query) => $query->where('area', $request->area))
            ->get();

        return $profiles
            ->map(function (ExpertProfile $profile) use ($request) {
                $expertise = $profile->expertises->firstWhere('area', $request->area);
                $expertiseRank = $expertise?->is_primary ? 0 : (int) ($expertise?->position ?? 99);

                $regionRank = 2;

                if ($request->region_id && $profile->region_id === $request->region_id) {
                    $regionRank = 0;
                } elseif ($request->region && $profile->region && $profile->region->country_id === $request->region->country_id) {
                    $regionRank = 1;
                }

                $availabilityRank = match ($profile->availability) {
                    'available' => 0,
                    'limited' => 1,
                    default => 2,
                };

                return [
                    'profile' => $profile,
                    'expertise_rank' => $expertiseRank,
                    'region_rank' => $regionRank,
                    'availability_rank' => $availabilityRank,
                ];
            })
            ->sort(function (array $left, array $right) {
                return [
                    $left['expertise_rank'],
                    $left['region_rank'],
                    $left['availability_rank'],
                    $left['profile']->id,
                ] <=> [
                    $right['expertise_rank'],
                    $right['region_rank'],
                    $right['availability_rank'],
                    $right['profile']->id,
                ];
            })
            ->values()
            ->all();
    }

    public function record(SupportRequest $request): void
    {
        $request->suggestions()->delete();

        $matches = $this->rank($request);

        foreach ($matches as $index => $match) {
            SupportMatchSuggestion::query()->create([
                'support_request_id' => $request->id,
                'expert_profile_id' => $match['profile']->id,
                'rank' => $index + 1,
                'expertise_rank' => $match['expertise_rank'],
                'region_rank' => $match['region_rank'],
                'availability_rank' => $match['availability_rank'],
            ]);
        }

        if ($request->status !== 'assigned') {
            $request->update([
                'status' => $matches === [] ? 'open' : 'suggested',
            ]);
        }
    }
}

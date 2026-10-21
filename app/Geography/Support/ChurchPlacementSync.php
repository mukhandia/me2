<?php

namespace App\Geography\Support;

use App\Geography\Models\ChurchPlacement;
use App\Geography\Models\Country;
use App\Geography\Models\County;
use App\Geography\Models\Denomination;
use App\Geography\Models\Region;
use App\Models\Church;

/**
 * Links a church's stored location names to configurable geography when they match.
 * Names that are not in the lists stay on the church row and do not create a placement.
 */
class ChurchPlacementSync
{
    public function sync(Church $church): void
    {
        $country = filled($church->country)
            ? Country::query()->where('name', $church->country)->first()
            : null;

        $region = $country && filled($church->region)
            ? Region::query()->where('country_id', $country->id)->where('name', $church->region)->first()
            : null;

        $countyQuery = $country && filled($church->county)
            ? County::query()->where('country_id', $country->id)->where('name', $church->county)
            : null;

        if ($countyQuery && $region) {
            $countyQuery->where('region_id', $region->id);
        }

        $county = $countyQuery?->first();
        $denomination = filled($church->denomination)
            ? Denomination::query()->where('name', $church->denomination)->first()
            : null;

        if (! $country && ! $region && ! $county && ! $denomination) {
            return;
        }

        ChurchPlacement::query()->updateOrCreate(
            ['church_id' => $church->id],
            [
                'country_id' => $country?->id,
                'region_id' => $region?->id,
                'county_id' => $county?->id,
                'denomination_id' => $denomination?->id,
            ],
        );
    }
}

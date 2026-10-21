<?php

namespace App\Geography\Support;

use App\Geography\Models\Country;
use App\Geography\Models\County;
use App\Geography\Models\Denomination;
use App\Geography\Models\Region;
use Illuminate\Support\Collection;

/**
 * Configurable geography lists for dependent selects.
 * Submitted values stay as the existing name strings.
 */
class RegistrationGeography
{
    /**
     * @return array{
     *     countries: Collection<int, Country>,
     *     regions: Collection<int, Region>,
     *     counties: Collection<int, County>,
     *     denominations: Collection<int, Denomination>
     * }
     */
    public function lists(): array
    {
        return [
            'countries' => Country::query()->active()->orderBy('name')->get(['id', 'name']),
            'regions' => Region::query()->active()->orderBy('name')->get(['id', 'name', 'country_id']),
            'counties' => County::query()->active()->orderBy('name')->get(['id', 'name', 'country_id', 'region_id']),
            'denominations' => Denomination::query()->active()->orderBy('name')->get(['id', 'name']),
        ];
    }

    /**
     * Replace posted names with the canonical geography name when an id is present.
     *
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public function applyNames(array $input): array
    {
        $country = $this->country($input['country_id'] ?? null);

        if ($country) {
            $input['country'] = $country->name;
        }

        $region = $this->region($input['region_id'] ?? null, $country);

        if ($region) {
            $input['region'] = $region->name;
            $input['region_id'] = $region->id;

            if (! $country) {
                $input['country'] = $region->country?->name ?? $input['country'] ?? null;
            }
        }

        $county = $this->county($input['county_id'] ?? null, $country, $region);

        if ($county) {
            $input['county'] = $county->name;
        }

        $denomination = $this->denomination($input['denomination_id'] ?? null);

        if ($denomination) {
            $input['denomination'] = $denomination->name;
        }

        return $input;
    }

    public function regionIdFor(?string $countryName, ?string $regionName): ?int
    {
        if (! filled($countryName) || ! filled($regionName)) {
            return null;
        }

        $country = Country::query()->where('name', $countryName)->first();

        if (! $country) {
            return null;
        }

        return Region::query()
            ->where('country_id', $country->id)
            ->where('name', $regionName)
            ->value('id');
    }

    private function country(mixed $id): ?Country
    {
        if (! is_numeric($id)) {
            return null;
        }

        return Country::query()->find((int) $id);
    }

    private function region(mixed $id, ?Country $country): ?Region
    {
        if (! is_numeric($id)) {
            return null;
        }

        $region = Region::query()->with('country')->find((int) $id);

        if (! $region) {
            return null;
        }

        if ($country && $region->country_id !== $country->id) {
            return null;
        }

        return $region;
    }

    private function county(mixed $id, ?Country $country, ?Region $region): ?County
    {
        if (! is_numeric($id)) {
            return null;
        }

        $county = County::query()->find((int) $id);

        if (! $county) {
            return null;
        }

        if ($country && $county->country_id !== $country->id) {
            return null;
        }

        if ($region && $county->region_id !== $region->id) {
            return null;
        }

        return $county;
    }

    private function denomination(mixed $id): ?Denomination
    {
        if (! is_numeric($id)) {
            return null;
        }

        return Denomination::query()->find((int) $id);
    }
}

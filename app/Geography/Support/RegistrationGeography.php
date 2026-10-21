<?php

namespace App\Geography\Support;

use App\Geography\Models\Country;
use App\Geography\Models\County;
use App\Geography\Models\Denomination;
use App\Geography\Models\Region;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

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
            $input['country_id'] = $country->id;
        } else {
            $country = Country::query()->active()->where('name', (string) ($input['country'] ?? ''))->first();

            if ($country) {
                $input['country'] = $country->name;
                $input['country_id'] = $country->id;
            }
        }

        $region = $this->region($input['region_id'] ?? null, $country);

        if ($region) {
            $input['region'] = $region->name;
            $input['region_id'] = $region->id;

            if (! $country) {
                $input['country'] = $region->country?->name ?? $input['country'] ?? null;
                $country = $region->country;
            }
        } elseif ($country) {
            $region = Region::query()->active()
                ->where('country_id', $country->id)
                ->where('name', (string) ($input['region'] ?? ''))
                ->first();

            if ($region) {
                $input['region'] = $region->name;
                $input['region_id'] = $region->id;
            }
        }

        $county = $this->county($input['county_id'] ?? null, $country, $region);

        if ($county) {
            $input['county'] = $county->name;
            $input['county_id'] = $county->id;
        } elseif ($country && $region) {
            $county = County::query()->active()
                ->where('country_id', $country->id)
                ->where('region_id', $region->id)
                ->where('name', (string) ($input['county'] ?? ''))
                ->first();

            if ($county) {
                $input['county'] = $county->name;
                $input['county_id'] = $county->id;
            }
        }

        $denomination = $this->denomination($input['denomination_id'] ?? null);

        if ($denomination) {
            $input['denomination'] = $denomination->name;
            $input['denomination_id'] = $denomination->id;
        } else {
            $denomination = Denomination::query()->active()->where('name', (string) ($input['denomination'] ?? ''))->first();

            if ($denomination) {
                $input['denomination'] = $denomination->name;
                $input['denomination_id'] = $denomination->id;
            }
        }

        return $input;
    }

    /**
     * Catalogue-backed rules when geography rows exist. Empty catalogues keep the original string fields.
     *
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public function registrationRules(array $input): array
    {
        if (! Country::query()->active()->exists()) {
            return [
                'denomination' => ['required', 'string', 'max:120'],
                'country' => ['required', 'string', 'max:80'],
                'county' => ['required', 'string', 'max:80'],
                'region' => ['required', 'string', 'max:80'],
                'country_id' => ['nullable', 'integer'],
                'county_id' => ['nullable', 'integer'],
                'region_id' => ['nullable', 'integer'],
                'denomination_id' => ['nullable', 'integer'],
            ];
        }

        $countryId = Country::query()->active()->where('name', (string) ($input['country'] ?? ''))->value('id');
        $regionId = $countryId
            ? Region::query()->active()->where('country_id', $countryId)->where('name', (string) ($input['region'] ?? ''))->value('id')
            : null;
        $denominationRule = Denomination::query()->active()->exists()
            ? ['required', 'string', 'max:120', Rule::exists('denominations', 'name')->where(fn ($query) => $query->where('is_active', true))]
            : ['required', 'string', 'max:120'];

        return [
            'denomination' => $denominationRule,
            'country' => ['required', 'string', 'max:80', Rule::exists('countries', 'name')->where(fn ($query) => $query->where('is_active', true))],
            'region' => ['required', 'string', 'max:80', Rule::exists('regions', 'name')->where(fn ($query) => $query->where('is_active', true)->where('country_id', $countryId ?? 0))],
            'county' => ['required', 'string', 'max:80', Rule::exists('counties', 'name')->where(fn ($query) => $query->where('is_active', true)->where('country_id', $countryId ?? 0)->where('region_id', $regionId ?? 0))],
            'country_id' => ['nullable', 'integer', Rule::exists('countries', 'id')->where(fn ($query) => $query->where('is_active', true))],
            'region_id' => ['nullable', 'integer', Rule::exists('regions', 'id')->where(fn ($query) => $query->where('is_active', true)->where('country_id', $countryId ?? 0))],
            'county_id' => ['nullable', 'integer', Rule::exists('counties', 'id')->where(fn ($query) => $query->where('is_active', true)->where('country_id', $countryId ?? 0)->where('region_id', $regionId ?? 0))],
            'denomination_id' => ['nullable', 'integer', Rule::exists('denominations', 'id')->where(fn ($query) => $query->where('is_active', true))],
        ];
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

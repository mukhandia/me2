<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Geography\Models\ChurchPlacement;
use App\Geography\Models\Country;
use App\Geography\Models\County;
use App\Geography\Models\Denomination;
use App\Geography\Models\Hub;
use App\Geography\Models\Region;
use App\Models\Church;
use App\Models\User;
use Illuminate\Database\Seeder;

class GeographySeeder extends Seeder
{
    public function run(): void
    {
        /** @var array{country: array{name: string, iso_code: string}, regions: array<string, list<array{name: string, code: string}>>, denominations: list<string>} $data */
        $data = require __DIR__.'/data/kenya_geography.php';

        $country = Country::query()->updateOrCreate(
            ['iso_code' => $data['country']['iso_code']],
            ['name' => $data['country']['name'], 'is_active' => true],
        );

        foreach ($data['regions'] as $regionName => $counties) {
            $region = Region::query()->updateOrCreate(
                ['country_id' => $country->id, 'name' => $regionName],
                ['is_active' => true],
            );

            foreach ($counties as $county) {
                County::query()->updateOrCreate(
                    ['country_id' => $country->id, 'name' => $county['name']],
                    ['region_id' => $region->id, 'code' => $county['code'], 'is_active' => true],
                );
            }
        }

        foreach ($data['denominations'] as $name) {
            Denomination::query()->updateOrCreate(
                ['name' => $name],
                ['is_active' => true],
            );
        }

        $nairobi = Region::query()->where('country_id', $country->id)->where('name', 'Nairobi')->first();
        $admin = User::query()->where('role', UserRole::Admin)->orderBy('id')->first();

        if ($nairobi) {
            $hub = Hub::query()->updateOrCreate(
                ['slug' => 'nairobi-communication-learning-hub'],
                [
                    'country_id' => $country->id,
                    'region_id' => $nairobi->id,
                    'coordinator_user_id' => $admin?->id,
                    'name' => 'Nairobi Communication Learning Hub',
                    'description' => 'Default regional learning hub for Nairobi churches.',
                    'is_active' => true,
                ],
            );

            $church = Church::query()->where('name', 'Grace Chapel Nairobi')->first();
            $county = County::query()->where('country_id', $country->id)->where('name', 'Nairobi')->first();
            $denomination = Denomination::query()->where('name', 'Independent')->first();

            if ($church) {
                $hub->churches()->syncWithoutDetaching([$church->id]);

                ChurchPlacement::query()->updateOrCreate(
                    ['church_id' => $church->id],
                    [
                        'country_id' => $country->id,
                        'region_id' => $nairobi->id,
                        'county_id' => $county?->id,
                        'denomination_id' => $denomination?->id,
                    ],
                );
            }
        }
    }
}

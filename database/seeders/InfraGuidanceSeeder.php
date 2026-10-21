<?php

namespace Database\Seeders;

use App\Infrastructure\InfraGuidance;
use App\Models\ComicInfraArea;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class InfraGuidanceSeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasTable('infra_guidance') || ! Schema::hasTable('comic_infra_areas')) {
            return;
        }

        /** @var array<string, array<string, mixed>> $catalogue */
        $catalogue = require database_path('seeders/data/infra_guidance.php');

        foreach ($catalogue as $slug => $entry) {
            $area = ComicInfraArea::query()->where('slug', $slug)->first();

            if ($area === null) {
                continue;
            }

            InfraGuidance::query()->firstOrCreate(
                ['comic_infra_area_id' => $area->id],
                [
                    'purpose' => $entry['purpose']['en'],
                    'checklist' => $this->english($entry['checklist']),
                    'use_cases' => $this->english($entry['use_cases']),
                    'equipment' => $this->english($entry['equipment']),
                    'skills' => $this->english($entry['skills']),
                    'pathway' => $this->english($entry['pathway']),
                    'match_slugs' => array_values(array_unique([$slug, ...$entry['match']])),
                    'is_active' => true,
                ],
            );
        }
    }

    /**
     * @param  list<array{en: string, sw: string}>  $lines
     * @return list<string>
     */
    private function english(array $lines): array
    {
        return array_values(array_map(fn (array $line) => $line['en'], $lines));
    }
}

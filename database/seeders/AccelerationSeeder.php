<?php

namespace Database\Seeders;

use App\Acceleration\AccelerationCategory;
use App\Acceleration\AccelerationTechnology;
use Illuminate\Database\Seeder;

class AccelerationSeeder extends Seeder
{
    public function run(): void
    {
        /** @var list<array{name: string, slug: string, summary: string, technologies: list<array{0: string, 1: string}>}> $categories */
        $categories = require __DIR__.'/data/acceleration.php';

        foreach ($categories as $position => $category) {
            $record = AccelerationCategory::query()->updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'summary' => $category['summary'],
                    'position' => $position,
                    'is_active' => true,
                ],
            );

            foreach ($category['technologies'] as $index => [$name, $summary]) {
                AccelerationTechnology::query()->updateOrCreate(
                    ['slug' => $record->slug.'-'.str($name)->slug()],
                    [
                        'acceleration_category_id' => $record->id,
                        'name' => $name,
                        'summary' => $summary,
                        'body' => $summary,
                        'applications' => [$summary],
                        'position' => $index,
                        'is_published' => true,
                    ],
                );
            }
        }
    }
}

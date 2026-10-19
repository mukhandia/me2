<?php

namespace Database\Seeders;

use App\Resources\Models\LibraryCategory;
use App\Resources\Support\Slugs;
use Illuminate\Database\Seeder;

class ResourceLibrarySeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('resources.categories') as $name) {
            LibraryCategory::query()->updateOrCreate(
                ['name' => $name],
                ['slug' => LibraryCategory::query()->where('name', $name)->value('slug') ?: Slugs::unique(LibraryCategory::class, $name), 'is_active' => true],
            );
        }
    }
}

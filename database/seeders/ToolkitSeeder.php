<?php

namespace Database\Seeders;

use App\Resources\Support\Slugs;
use App\Toolkit\Models\ToolkitItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ToolkitSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('toolkit.items') as $item) {
            $existing = ToolkitItem::query()->where('name', $item['name'])->first();
            $slug = $existing?->slug ?: Slugs::unique(ToolkitItem::class, $item['name']);
            $path = 'toolkit/'.$slug.'.txt';

            Storage::disk('local')->put($path, $item['name']."\nCoMiC communication toolkit template.\n");

            ToolkitItem::query()->updateOrCreate(
                ['name' => $item['name']],
                [
                    'slug' => $slug,
                    'description' => $item['name'].' for church communication teams.',
                    'delivery' => $existing?->delivery ?: $item['delivery'],
                    'file_path' => $path,
                    'schema' => ['fields' => $item['fields']],
                    'is_active' => true,
                ],
            );
        }
    }
}

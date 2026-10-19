<?php

namespace Database\Seeders;

use App\Models\ComicCategory;
use App\Models\ComicInterventionRule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ComicInterventionRuleSeeder extends Seeder
{
    /**
     * Default plan rules for gaps and priorities. Later admin edits are kept
     * because this seeder is not called from DatabaseSeeder.
     */
    public function run(): void
    {
        if (! Schema::hasTable('comic_categories') || ! Schema::hasTable('comic_intervention_rules')) {
            return;
        }

        $catalog = collect(ComicFrameworkCatalog::categories())->keyBy('slug');

        ComicCategory::query()->orderBy('sort_order')->each(function (ComicCategory $category) use ($catalog): void {
            $data = $catalog->get($category->slug, []);
            $focus = $data['focus'] ?? $category->name;
            $programme = $data['programme'] ?? 'a CoMiC intervention designed from this category';
            $resources = $data['infrastructure'] ?? 'CoMiC facilitator time and the church communication team';

            ComicInterventionRule::query()->updateOrCreate(
                ['code' => $category->slug.'-plan'],
                [
                    'source' => 'both',
                    'comic_category_id' => $category->id,
                    'comic_level_id' => $category->comic_level_id,
                    'min_score' => 0,
                    'max_score' => 2.5,
                    'problem' => 'The assessment records a gap in {category}: '.$focus.'.',
                    'objective' => 'CoMiC and the church raise {category} until the practice is functional.',
                    'recommended_action' => 'CoMiC delivers '.$programme.' for {category}.',
                    'responsible' => 'Church communication lead, with a CoMiC facilitator',
                    'required_resources' => 'CoMiC provides '.$resources.'.',
                    'estimated_duration' => '12 weeks',
                    'priority_level' => 'High',
                    'target_outcome' => 'The church practises {category} consistently and reviews it with CoMiC.',
                    'review_after_days' => 90,
                    'sort_order' => $category->sort_order,
                    'is_active' => true,
                ],
            );
        });
    }
}

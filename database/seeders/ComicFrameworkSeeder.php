<?php

namespace Database\Seeders;

use App\Models\ComicCategory;
use App\Models\ComicLevel;
use App\Models\ComicQuestion;
use App\Models\ComicRecommendationRule;
use App\Models\ComicScaleOption;
use App\Models\ComicThreshold;
use Illuminate\Database\Seeder;

class ComicFrameworkSeeder extends Seeder
{
    public function run(): void
    {
        foreach (ComicFrameworkCatalog::scale() as $index => $option) {
            ComicScaleOption::query()->updateOrCreate(
                ['value' => $option['value']],
                [
                    'label' => $option['label'],
                    'description' => $option['description'],
                    'sort_order' => $index + 1,
                ],
            );
        }

        foreach (ComicFrameworkCatalog::thresholds() as $threshold) {
            ComicThreshold::query()->updateOrCreate(
                ['key' => $threshold['key']],
                [
                    'label' => $threshold['label'],
                    'comparison' => $threshold['comparison'],
                    'score' => $threshold['score'],
                    'description' => $threshold['description'],
                ],
            );
        }

        $levels = [];
        foreach (ComicFrameworkCatalog::levels() as $level) {
            $levels[$level['slug']] = ComicLevel::query()->updateOrCreate(
                ['slug' => $level['slug']],
                [
                    'name' => $level['name'],
                    'description' => $level['description'],
                    'weight' => 1,
                    'sort_order' => $level['sort_order'],
                    'is_active' => true,
                ],
            );
        }

        foreach (ComicFrameworkCatalog::categories() as $index => $categoryData) {
            $level = $levels[$categoryData['level']];
            $category = ComicCategory::query()->updateOrCreate(
                ['slug' => $categoryData['slug']],
                [
                    'comic_level_id' => $level->id,
                    'name' => $categoryData['name'],
                    'description' => $categoryData['description'],
                    'weight' => 1,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                    'is_technology_readiness' => $categoryData['technology_readiness'],
                ],
            );

            foreach ($categoryData['questions'] as $questionIndex => $prompt) {
                ComicQuestion::query()->updateOrCreate(
                    ['code' => $category->slug.'-'.($questionIndex + 1)],
                    [
                        'comic_category_id' => $category->id,
                        'prompt' => $prompt,
                        'help_text' => null,
                        'weight' => 1,
                        'sort_order' => $questionIndex + 1,
                        'is_active' => true,
                    ],
                );
            }

            $this->seedCategoryRules($category, $categoryData);
        }

        foreach ($levels as $level) {
            $this->rule([
                'code' => 'next-'.$level->slug.'-low',
                'comic_level_id' => $level->id,
                'kind' => 'next_step',
                'min_score' => 0,
                'max_score' => 2.5,
                'title' => 'CoMiC '.$level->name.' pathway',
                'body' => 'CoMiC prioritises the '.$level->name.' level when the score shows the church is still beginning or developing. CoMiC delivers the cohort, mentorship, and systems support for this level.',
                'participation' => 'Church leaders take part by enrolling the communication team in the CoMiC '.$level->name.' pathway and attending the intervention design session for this level.',
                'sort_order' => 40,
            ]);
        }

        $this->rule([
            'code' => 'next-overall-low',
            'kind' => 'next_step',
            'min_score' => 0,
            'max_score' => 2.49,
            'title' => 'CoMiC Phase 2: Intervention Design',
            'body' => 'CoMiC designs the intervention from this Communication Status Assessment, using the gaps and priority areas it records. Intervention design is the next phase in the CoMiC implementation approach.',
            'participation' => 'Church leadership takes part in a CoMiC intervention design session and agrees the first Foundation or Systems cohort.',
            'sort_order' => 10,
        ]);
        $this->rule([
            'code' => 'next-overall-mid',
            'kind' => 'next_step',
            'min_score' => 2.5,
            'max_score' => 3.49,
            'title' => 'CoMiC Phases 3 and 4: Capacity Building and Infrastructure',
            'body' => 'CoMiC delivers training and certification of the communication team, then installs the digital communication systems those scores still need.',
            'participation' => 'The church takes part by enrolling its team in CoMiC training and adopting the CoMiC infrastructure package for categories still below Established.',
            'sort_order' => 11,
        ]);
        $this->rule([
            'code' => 'next-overall-high',
            'kind' => 'next_step',
            'min_score' => 3.5,
            'max_score' => 5,
            'title' => 'CoMiC Phases 5 and 6: Implementation Support and Continuous Improvement',
            'body' => 'CoMiC stays with the church for implementation support and a continuous improvement cycle through its regional learning hubs.',
            'participation' => 'The church takes part in a CoMiC regional learning hub and schedules a follow-up Communication Status Assessment.',
            'sort_order' => 12,
        ]);
    }

    /**
     * @param  array{name: string, slug: string, focus: string, programme: string, training: string, infrastructure: string, technology_readiness: bool}  $data
     */
    private function seedCategoryRules(ComicCategory $category, array $data): void
    {
        $name = $data['name'];

        $this->rule([
            'code' => $category->slug.'-intervention-gap',
            'comic_category_id' => $category->id,
            'kind' => 'intervention',
            'min_score' => 0,
            'max_score' => 2.5,
            'title' => 'CoMiC communication audit: '.$name,
            'body' => 'CoMiC delivers '.$data['programme'].' to address '.$data['focus'].'. This is a CoMiC intervention designed from the Communication Status Assessment.',
            'participation' => 'The church takes part by enrolling its leaders in '.$data['programme'].' and completing the CoMiC exercises for '.$name.'.',
            'sort_order' => 10,
        ]);
        $this->rule([
            'code' => $category->slug.'-training-gap',
            'comic_category_id' => $category->id,
            'kind' => 'training',
            'min_score' => 0,
            'max_score' => 2.5,
            'title' => 'CoMiC training: '.$name,
            'body' => 'CoMiC training for this gap is '.$data['training'].'. CoMiC delivers the course, mentorship, and certification of the communication team.',
            'participation' => 'The church takes part by registering pastors and communication volunteers in '.$data['training'].'.',
            'sort_order' => 20,
        ]);
        $this->rule([
            'code' => $category->slug.'-infrastructure-gap',
            'comic_category_id' => $category->id,
            'kind' => 'infrastructure',
            'min_score' => 0,
            'max_score' => 2.5,
            'title' => 'CoMiC infrastructure: '.$name,
            'body' => 'CoMiC supplies '.$data['infrastructure'].' so '.$name.' is carried by a system the church can keep using. CoMiC installs it with the church.',
            'participation' => 'The church takes part by adopting '.$data['infrastructure'].' and naming the people who will operate it with CoMiC implementation support.',
            'sort_order' => 30,
        ]);

        $this->rule([
            'code' => $category->slug.'-intervention-high',
            'comic_category_id' => $category->id,
            'kind' => 'intervention',
            'min_score' => 4,
            'max_score' => 5,
            'title' => 'CoMiC continuous improvement: '.$name,
            'body' => 'CoMiC offers a continuous-improvement review for '.$name.' through a regional learning hub, so an established practice stays credible as media and digital culture change.',
            'participation' => 'The church takes part as a CoMiC practice site, hosts the review, and contributes one '.$name.' example to the regional learning hub.',
            'sort_order' => 50,
        ]);
        $this->rule([
            'code' => $category->slug.'-training-high',
            'comic_category_id' => $category->id,
            'kind' => 'training',
            'min_score' => 4,
            'max_score' => 5,
            'title' => 'CoMiC train-the-trainer: '.$name,
            'body' => 'CoMiC invites established churches into train-the-trainer support for '.$name.', so their leads can help the next CoMiC cohort.',
            'participation' => 'A church communication lead takes part as a CoMiC peer facilitator for '.$name.'.',
            'sort_order' => 51,
        ]);
        $this->rule([
            'code' => $category->slug.'-infrastructure-high',
            'comic_category_id' => $category->id,
            'kind' => 'infrastructure',
            'min_score' => 4,
            'max_score' => 5,
            'title' => 'CoMiC shared standard: '.$name,
            'body' => 'CoMiC keeps the shared infrastructure standard for '.$name.' current and available to churches that have already installed it.',
            'participation' => 'The church takes part by staying on the CoMiC standard and reporting one improvement back to CoMiC.',
            'sort_order' => 52,
        ]);

        if ($data['technology_readiness']) {
            $this->rule([
                'code' => 'technology-readiness-beginning',
                'comic_category_id' => $category->id,
                'kind' => 'technology_readiness',
                'min_score' => 0,
                'max_score' => 2,
                'title' => 'CoMiC technology readiness pathway',
                'body' => 'CoMiC delivers its technology readiness pathway: an introduction to emerging technologies through a regional learning hub, before any tool is installed.',
                'participation' => 'Church leadership and the communication team take part in the CoMiC technology readiness pathway and name a sponsor for later tools.',
                'sort_order' => 60,
            ]);
            $this->rule([
                'code' => 'technology-readiness-functional',
                'comic_category_id' => $category->id,
                'kind' => 'technology_readiness',
                'min_score' => 2.01,
                'max_score' => 3.5,
                'title' => 'CoMiC emerging-technology pilot',
                'body' => 'CoMiC delivers a bounded pilot for analytics or automation, using its emerging-technologies tools and implementation support.',
                'participation' => 'The church takes part by running one CoMiC pilot and reviewing it with CoMiC before anything else is added.',
                'sort_order' => 61,
            ]);
            $this->rule([
                'code' => 'technology-readiness-advanced',
                'comic_category_id' => $category->id,
                'kind' => 'technology_readiness',
                'min_score' => 3.51,
                'max_score' => 5,
                'title' => 'CoMiC technology mentoring',
                'body' => 'CoMiC offers technology mentoring through a regional learning hub so a ready church can help others adopt tools with the same ethical boundaries.',
                'participation' => 'The church takes part as a CoMiC mentoring site for technology readiness.',
                'sort_order' => 62,
            ]);
        }
    }

    /**
     * @param  array{code: string, kind: string, min_score: float, max_score: float, title: string, body: string, participation: string, sort_order: int, comic_category_id?: int, comic_level_id?: int}  $attributes
     */
    private function rule(array $attributes): void
    {
        $code = $attributes['code'];
        unset($attributes['code']);

        ComicRecommendationRule::query()->updateOrCreate(
            ['code' => $code],
            [
                'comic_category_id' => $attributes['comic_category_id'] ?? null,
                'comic_level_id' => $attributes['comic_level_id'] ?? null,
                'kind' => $attributes['kind'],
                'min_score' => $attributes['min_score'],
                'max_score' => $attributes['max_score'],
                'title' => $attributes['title'],
                'body' => $attributes['body'],
                'participation' => $attributes['participation'],
                'sort_order' => $attributes['sort_order'],
                'is_active' => true,
            ],
        );
    }
}

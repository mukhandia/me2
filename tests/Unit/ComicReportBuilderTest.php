<?php

use App\Comic\ComicReportBuilder;
use App\Comic\ComicScorer;

test('report sections follow configurable thresholds and score ranges', function () {
    $scorecard = [
        'overall' => 2.0,
        'levels' => [
            [
                'id' => 1,
                'name' => 'Foundation',
                'slug' => 'foundation',
                'weight' => 1,
                'score' => 4.0,
                'categories' => [
                    [
                        'id' => 10,
                        'name' => 'Theology',
                        'slug' => 'theology',
                        'weight' => 1,
                        'score' => 4.0,
                        'questions' => [],
                    ],
                ],
            ],
            [
                'id' => 3,
                'name' => 'Acceleration',
                'slug' => 'acceleration',
                'weight' => 1,
                'score' => 1.0,
                'categories' => [
                    [
                        'id' => 30,
                        'name' => 'Technology readiness',
                        'slug' => 'technology-readiness',
                        'weight' => 1,
                        'score' => 1.0,
                        'questions' => [],
                    ],
                ],
            ],
        ],
    ];

    $report = (new ComicReportBuilder(new ComicScorer))->compose(
        $scorecard,
        [
            ['key' => 'strength', 'comparison' => 'gte', 'score' => 4, 'label' => 'Strength'],
            ['key' => 'gap', 'comparison' => 'lte', 'score' => 2.5, 'label' => 'Gap'],
            ['key' => 'priority', 'comparison' => 'lte', 'score' => 2, 'label' => 'Priority'],
        ],
        [
            comicRecommendationRule(10, null, 'intervention', 0, 2.5, 'Gap intervention'),
            comicRecommendationRule(10, null, 'intervention', 4, 5, 'Strength intervention'),
            comicRecommendationRule(null, 1, 'next_step', 0, 2.5, 'Level next step'),
            comicRecommendationRule(null, null, 'next_step', 0, 2.49, 'Overall next step'),
            comicRecommendationRule(30, null, 'technology_readiness', 0, 2, 'Readiness pathway'),
            comicRecommendationRule(99, null, 'training', 0, 5, 'Other category'),
        ],
        [
            ['value' => 1, 'label' => 'Beginning'],
            ['value' => 5, 'label' => 'Advanced'],
        ],
    );

    expect($report['strengths'])->toHaveCount(1)
        ->and($report['strengths'][0]['category'])->toBe('Theology')
        ->and($report['gaps'][0]['category'])->toBe('Technology readiness')
        ->and($report['priorities'][0]['slug'])->toBe('technology-readiness')
        ->and(collect($report['interventions'])->pluck('title')->all())->toBe(['Strength intervention'])
        ->and(collect($report['next_steps'])->pluck('title')->all())->toContain('Overall next step')
        ->and($report['technology_readiness']['score'])->toBe(1.0)
        ->and($report['technology_readiness']['band'])->toBe('Beginning')
        ->and($report['technology_readiness']['narratives'][0]['title'])->toBe('Readiness pathway')
        ->and($report['training'])->toBe([]);
});

test('raising the strength threshold removes a category from strengths', function () {
    $scorecard = [
        'overall' => 4,
        'levels' => [[
            'id' => 1,
            'name' => 'Foundation',
            'slug' => 'foundation',
            'weight' => 1,
            'score' => 4,
            'categories' => [[
                'id' => 10,
                'name' => 'Theology',
                'slug' => 'theology',
                'weight' => 1,
                'score' => 4,
                'questions' => [],
            ]],
        ]],
    ];

    $builder = new ComicReportBuilder(new ComicScorer);
    $included = $builder->compose($scorecard, [
        ['key' => 'strength', 'comparison' => 'gte', 'score' => 4],
    ], []);
    $excluded = $builder->compose($scorecard, [
        ['key' => 'strength', 'comparison' => 'gte', 'score' => 4.5],
    ], []);

    expect($included['strengths'])->toHaveCount(1)
        ->and($excluded['strengths'])->toBe([]);
});

/**
 * @return array<string, mixed>
 */
function comicRecommendationRule(?int $categoryId, ?int $levelId, string $kind, float $min, float $max, string $title): array
{
    return [
        'category_id' => $categoryId,
        'level_id' => $levelId,
        'kind' => $kind,
        'min_score' => $min,
        'max_score' => $max,
        'title' => $title,
        'body' => 'CoMiC delivers '.$title.'.',
        'participation' => 'The church takes part in '.$title.'.',
        'sort_order' => 1,
        'is_active' => true,
    ];
}

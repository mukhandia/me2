<?php

use App\Comic\ComicScorer;

test('category scores use question weights and level scores use category weights', function () {
    $scorecard = (new ComicScorer)->aggregate([
        [
            'id' => 1,
            'name' => 'Foundation',
            'slug' => 'foundation',
            'weight' => 1,
            'categories' => [
                [
                    'id' => 10,
                    'name' => 'Theology',
                    'slug' => 'theology',
                    'weight' => 1,
                    'questions' => [
                        ['id' => 1, 'prompt' => 'A', 'weight' => 1, 'score' => 2],
                        ['id' => 2, 'prompt' => 'B', 'weight' => 3, 'score' => 4],
                    ],
                ],
                [
                    'id' => 11,
                    'name' => 'Communication ethics',
                    'slug' => 'communication-ethics',
                    'weight' => 1,
                    'questions' => [
                        ['id' => 3, 'prompt' => 'C', 'weight' => 1, 'score' => 5],
                    ],
                ],
            ],
        ],
        [
            'id' => 2,
            'name' => 'Systems',
            'slug' => 'systems',
            'weight' => 3,
            'categories' => [
                [
                    'id' => 20,
                    'name' => 'Website',
                    'slug' => 'website',
                    'weight' => 1,
                    'questions' => [
                        ['id' => 4, 'prompt' => 'D', 'weight' => 1, 'score' => 1],
                    ],
                ],
            ],
        ],
    ]);

    expect($scorecard['levels'][0]['categories'][0]['score'])->toBe(3.5)
        ->and($scorecard['levels'][0]['score'])->toBe(4.25)
        ->and($scorecard['levels'][1]['score'])->toBe(1.0)
        ->and($scorecard['overall'])->toBe(1.81);
});

test('zero weights and unanswered questions are left out of the score', function () {
    $scorecard = (new ComicScorer)->aggregate([
        [
            'name' => 'Foundation',
            'slug' => 'foundation',
            'weight' => 1,
            'categories' => [
                [
                    'name' => 'Theology',
                    'slug' => 'theology',
                    'weight' => 0,
                    'questions' => [
                        ['prompt' => 'Ignored', 'weight' => 1, 'score' => 1],
                    ],
                ],
                [
                    'name' => 'Media literacy',
                    'slug' => 'media-literacy',
                    'weight' => 2,
                    'questions' => [
                        ['prompt' => 'Answered', 'weight' => 1, 'score' => 4],
                        ['prompt' => 'Blank', 'weight' => 5, 'score' => null],
                        ['prompt' => 'Weightless', 'weight' => 0, 'score' => 1],
                    ],
                ],
            ],
        ],
        [
            'name' => 'Systems',
            'slug' => 'systems',
            'weight' => 0,
            'categories' => [
                [
                    'name' => 'Website',
                    'slug' => 'website',
                    'weight' => 1,
                    'questions' => [
                        ['prompt' => 'D', 'weight' => 1, 'score' => 1],
                    ],
                ],
            ],
        ],
    ]);

    expect($scorecard['levels'])->toHaveCount(1)
        ->and($scorecard['levels'][0]['categories'])->toHaveCount(1)
        ->and($scorecard['levels'][0]['score'])->toBe(4.0)
        ->and($scorecard['overall'])->toBe(4.0);
});

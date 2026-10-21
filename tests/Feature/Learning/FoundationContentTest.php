<?php

use App\Models\Learning\Course;
use App\Models\Learning\Lesson;
use Database\Seeders\FoundationLearningSeeder;
use Database\Seeders\LearningCentreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('foundation modules are tagged by level and seeded videos are placeholders', function () {
    $this->seed(LearningCentreSeeder::class);
    $this->seed(FoundationLearningSeeder::class);

    expect(Lesson::query()->where('video_url', 'like', '%example.com%')->count())->toBe(0)
        ->and(Lesson::query()->where('body', 'like', '%Video placeholder%')->count())->toBeGreaterThan(10);

    $theology = Course::query()->where('title', 'Foundation: Theology')->first();
    $literacy = Course::query()->where('title', 'Foundation: Literacy')->first();

    expect($theology)->not->toBeNull()
        ->and($theology->framework_level)->toBe('foundation')
        ->and($theology->lessons)->toHaveCount(8)
        ->and($literacy?->lessons)->toHaveCount(10)
        ->and(Course::query()->where('title', 'Media Literacy')->value('framework_level'))->toBe('foundation');

    $this->get(route('learning.courses.show', $theology))
        ->assertOk()
        ->assertSee('Biblical communication')
        ->assertSee('Video placeholder')
        ->assertDontSee('example.com');

    $this->get(route('comic.home'))
        ->assertOk()
        ->assertSee('Foundation: Theology')
        ->assertSee('Foundation: Literacy');
});

<?php

use App\Enums\Learning\CourseStatus;
use App\Models\Learning\Course;
use App\Models\Learning\CourseCategory;
use App\Models\Learning\CourseTag;
use App\Models\Learning\Trainer;
use App\Models\User;
use Database\Seeders\LearningCentreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Learning\LearningHttp;

uses(RefreshDatabase::class);

test('admins can create, update, and archive courses', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('learning.admin.courses.store'), LearningHttp::coursePayload())
        ->assertRedirect();

    $course = Course::query()->where('title', 'Media Literacy Lab')->first();

    expect($course)->not->toBeNull()
        ->and($course->status)->toBe(CourseStatus::Published)
        ->and($course->category?->assessment_category_key)->toBe('media-literacy')
        ->and($course->slug)->not->toBeEmpty();

    $this->actingAs($admin)
        ->put(route('learning.admin.courses.update', $course), LearningHttp::coursePayload([
            'title' => 'Media Literacy Studio',
            'category_id' => $course->category_id,
            'new_category_name' => null,
            'new_assessment_category_key' => null,
        ]))
        ->assertRedirect(route('learning.admin.courses.edit', $course));

    expect($course->fresh()->title)->toBe('Media Literacy Studio');

    $this->get(route('learning.catalogue'))
        ->assertOk()
        ->assertSee('Media Literacy Studio');

    $this->actingAs($admin)
        ->post(route('learning.admin.courses.archive', $course))
        ->assertRedirect();

    expect($course->fresh()->status)->toBe(CourseStatus::Archived)
        ->and($course->fresh()->archived_at)->not->toBeNull();

    $this->get(route('learning.catalogue'))
        ->assertOk()
        ->assertDontSee('Media Literacy Studio');

    $this->actingAs($admin)
        ->post(route('learning.admin.courses.restore', $course))
        ->assertRedirect();

    expect($course->fresh()->status)->toBe(CourseStatus::Published);

    $this->get(route('learning.catalogue'))
        ->assertOk()
        ->assertSee('Media Literacy Studio');
});

test('course management is refused to guests and non managers', function () {
    $sponsor = User::factory()->sponsor()->create();

    $this->get(route('learning.admin.courses.index'))
        ->assertNotFound();

    $this->actingAs($sponsor)
        ->get(route('learning.admin.courses.index'))
        ->assertNotFound();

    $this->actingAs($sponsor)
        ->post(route('learning.admin.courses.store'), LearningHttp::coursePayload())
        ->assertNotFound();
});

test('course creation validates the title', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('learning.admin.courses.store'), LearningHttp::coursePayload([
            'title' => '',
        ]))
        ->assertSessionHasErrors('title');
});

test('assessment categories and tags link suggested training to courses', function () {
    $category = CourseCategory::query()->create([
        'name' => 'Crisis',
        'slug' => 'crisis',
        'assessment_category_key' => 'crisis-communication',
    ]);

    $tagged = Course::factory()->published()->create(['title' => 'Tagged ethics lab']);
    $tag = CourseTag::query()->create([
        'name' => 'Ethics',
        'slug' => 'ethics',
        'assessment_category_key' => 'ethics',
    ]);
    $tagged->tags()->attach($tag);

    Course::factory()->published()->create([
        'title' => 'Crisis studio',
        'category_id' => $category->id,
    ]);

    $this->get(route('learning.catalogue', ['assessment' => 'crisis-communication']))
        ->assertOk()
        ->assertSee('Crisis studio')
        ->assertDontSee('Tagged ethics lab');

    expect(Course::query()->forAssessmentCategory('ethics')->pluck('title'))
        ->toContain('Tagged ethics lab');
});

test('the learning centre seeder publishes the catalogue courses', function () {
    $this->seed(LearningCentreSeeder::class);
    $this->seed(LearningCentreSeeder::class);

    expect(Course::query()->count())->toBe(count(LearningCentreSeeder::COURSES))
        ->and(Trainer::query()->where('email', 'faculty@comic.me2foundation.org')->count())->toBe(1);

    foreach (LearningCentreSeeder::COURSES as $definition) {
        $course = Course::query()->where('title', $definition['title'])->first();

        expect($course)->not->toBeNull()
            ->and($course->status)->toBe(CourseStatus::Published)
            ->and($course->category?->assessment_category_key)->toBe($definition['key'])
            ->and($course->category?->comic_category_id)->not->toBeNull()
            ->and($course->lessons)->toHaveCount(1)
            ->and($course->quizzes)->toHaveCount(1)
            ->and($course->resources)->toHaveCount(1);

        expect(Course::query()->published()->forAssessmentCategory($definition['key'])->pluck('id'))
            ->toContain($course->id);
    }
});

test('admins can add a trainer', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('learning.admin.trainers.store'), [
            'name' => 'Amina Otieno',
            'email' => 'amina@example.com',
            'specialty' => 'Video',
            'is_active' => '1',
        ])
        ->assertRedirect(route('learning.admin.trainers.index'));

    $trainer = Trainer::query()->where('email', 'amina@example.com')->first();

    expect($trainer)->not->toBeNull()->and($trainer->is_active)->toBeTrue();

    $this->actingAs($admin)
        ->put(route('learning.admin.trainers.update', $trainer), [
            'name' => 'Amina Otieno',
            'email' => 'amina@example.com',
            'specialty' => 'Video',
        ])
        ->assertRedirect();

    expect($trainer->fresh()->is_active)->toBeFalse();
});

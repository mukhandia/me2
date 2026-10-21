<?php

use App\Models\Church;
use App\Models\ComicIntervention;
use App\Models\Learning\Course;
use App\Models\ProgrammeFeedback;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Learning\LearningHttp;

uses(RefreshDatabase::class);

test('a participant can record course feedback and an administrator can read the rollup', function () {
    $course = Course::factory()->published()->create();
    $participant = LearningHttp::participant();
    $admin = User::factory()->admin()->create();

    $this->actingAs($participant)
        ->post(route('learning.courses.register', $course))
        ->assertRedirect();

    $this->actingAs($participant)
        ->post(route('feedback.courses.store', $course), [
            'role' => 'participant',
            'rating' => 4,
            'effectiveness' => 2,
            'improvement_areas' => 'Shorter videos for the theology lessons.',
            'comments' => 'Useful overall.',
        ])
        ->assertRedirect();

    expect(ProgrammeFeedback::query()->count())->toBe(1);

    $this->actingAs($participant)
        ->get(route('feedback.rollup'))
        ->assertNotFound();

    $this->actingAs($admin)
        ->get(route('feedback.rollup'))
        ->assertOk()
        ->assertSee('Shorter videos for the theology lessons.')
        ->assertSee('2');

    $stranger = User::factory()->sponsor()->create();
    $this->actingAs($stranger)
        ->get(route('feedback.courses.create', $course))
        ->assertNotFound();
});

test('church feedback can be recorded against an intervention', function () {
    $owner = User::factory()->church()->create();
    $church = Church::query()->create([
        'user_id' => $owner->id,
        'name' => 'Feedback Chapel',
    ]);
    $intervention = ComicIntervention::query()->create([
        'church_id' => $church->id,
        'name' => 'Foundation cohort',
        'status' => 'in_progress',
    ]);

    $this->actingAs($owner)
        ->post(route('feedback.interventions.store', $intervention), [
            'role' => 'church',
            'rating' => 5,
            'effectiveness' => 3,
            'improvement_areas' => 'Clearer review dates.',
        ])
        ->assertRedirect();

    expect(ProgrammeFeedback::query()->where('comic_intervention_id', $intervention->id)->count())->toBe(1);
});

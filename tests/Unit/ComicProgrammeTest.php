<?php

use App\Comic\ComicInterventionPlanner;
use App\Comic\ComicJourneySync;
use App\Enums\ComicInterventionStatus;
use App\Enums\ComicJourneyPhase;
use App\Models\Church;
use App\Models\ComicAssessment;
use App\Models\ComicCategory;
use App\Models\ComicIntervention;
use App\Models\ComicInterventionRule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

test('an intervention plan is built from priorities and gaps using the matching rule', function () {
    $theology = ComicCategory::query()->where('slug', 'theology')->first();
    $ethics = ComicCategory::query()->where('slug', 'communication-ethics')->first();
    $user = User::factory()->church()->create();
    $church = Church::query()->create([
        'user_id' => $user->id,
        'name' => 'Plan Chapel',
        'contact_person' => $user->name,
        'status' => 'active',
    ]);

    ComicInterventionRule::query()->where('comic_category_id', $ethics->id)->update(['priority_level' => 'Medium']);

    $assessment = ComicAssessment::query()->create([
        'church_id' => $church->id,
        'user_id' => $user->id,
        'status' => 'completed',
        'overall_score' => 1,
        'completed_at' => now(),
        'report' => [
            'priorities' => [[
                'category_id' => $theology->id,
                'category' => 'Theology',
                'level_id' => $theology->comic_level_id,
                'level' => 'Foundation',
                'score' => 1,
            ]],
            'gaps' => [
                [
                    'category_id' => $theology->id,
                    'category' => 'Theology',
                    'level_id' => $theology->comic_level_id,
                    'level' => 'Foundation',
                    'score' => 1,
                ],
                [
                    'category_id' => $ethics->id,
                    'category' => 'Communication ethics',
                    'level_id' => $ethics->comic_level_id,
                    'level' => 'Foundation',
                    'score' => 2.5,
                ],
                [
                    'category_id' => $ethics->id,
                    'category' => 'Communication ethics',
                    'level_id' => $ethics->comic_level_id,
                    'level' => 'Foundation',
                    'score' => 4,
                ],
            ],
        ],
    ]);

    $plan = app(ComicInterventionPlanner::class)->plan($assessment);

    expect($plan)->toHaveCount(2)
        ->and($plan->pluck('name')->all())->toBe(['Theology', 'Communication ethics'])
        ->and($plan->first()->priority_level)->toBe('High')
        ->and($plan->last()->priority_level)->toBe('Medium')
        ->and($plan->first()->problem)->toContain('Theology')
        ->and($plan->first()->status)->toBe(ComicInterventionStatus::NotStarted);

    expect(app(ComicInterventionPlanner::class)->plan($assessment))->toHaveCount(2);
});

test('a category outside every rule is left out of the plan', function () {
    $theology = ComicCategory::query()->where('slug', 'theology')->first();
    ComicInterventionRule::query()->where('comic_category_id', $theology->id)->update([
        'min_score' => 0,
        'max_score' => 1,
    ]);

    $user = User::factory()->church()->create();
    $church = Church::query()->create([
        'user_id' => $user->id,
        'name' => 'Quiet Plan',
        'contact_person' => $user->name,
        'status' => 'active',
    ]);
    $assessment = ComicAssessment::query()->create([
        'church_id' => $church->id,
        'user_id' => $user->id,
        'status' => 'completed',
        'report' => [
            'priorities' => [[
                'category_id' => $theology->id,
                'category' => 'Theology',
                'level_id' => $theology->comic_level_id,
                'level' => 'Foundation',
                'score' => 2,
            ]],
            'gaps' => [],
        ],
    ]);

    expect(app(ComicInterventionPlanner::class)->plan($assessment))->toHaveCount(0);
});

test('the journey follows assessment and intervention progress and keeps an admin override', function () {
    $user = User::factory()->church()->create();
    $admin = User::factory()->admin()->create();
    $church = Church::query()->create([
        'user_id' => $user->id,
        'name' => 'Journey Chapel',
        'contact_person' => $user->name,
        'status' => 'active',
    ]);
    $sync = app(ComicJourneySync::class);

    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Assessment);

    ComicAssessment::query()->create([
        'church_id' => $church->id,
        'user_id' => $user->id,
        'status' => 'completed',
        'overall_score' => 1,
        'completed_at' => now(),
        'report' => ['priorities' => [], 'gaps' => []],
    ]);

    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Intervention);

    $held = $sync->override($church, ComicJourneyPhase::Assessment, $admin);
    expect($held->overridden)->toBeTrue()
        ->and($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Assessment);

    ComicIntervention::query()->create([
        'church_id' => $church->id,
        'name' => 'Theology',
        'problem' => 'Gap',
        'objective' => 'Raise it',
        'recommended_action' => 'CoMiC delivers the audit.',
        'responsible' => 'Church communication lead',
        'required_resources' => 'CoMiC facilitator',
        'estimated_duration' => '12 weeks',
        'priority_level' => 'High',
        'target_outcome' => 'Functional practice',
        'status' => ComicInterventionStatus::Completed,
    ]);

    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Assessment);

    $openUser = User::factory()->church()->create();
    $open = Church::query()->create([
        'user_id' => $openUser->id,
        'name' => 'Open Chapel',
        'contact_person' => $openUser->name,
        'status' => 'active',
    ]);
    ComicAssessment::query()->create([
        'church_id' => $open->id,
        'user_id' => $openUser->id,
        'status' => 'completed',
        'overall_score' => 1,
        'completed_at' => now(),
        'report' => [],
    ]);
    ComicIntervention::query()->create([
        'church_id' => $open->id,
        'name' => 'Theology',
        'status' => ComicInterventionStatus::Completed,
    ]);

    $advanced = $sync->sync($open);
    expect($advanced->phaseEnum())->toBe(ComicJourneyPhase::Capacity)
        ->and($advanced->overridden)->toBeFalse()
        ->and($advanced->progress_percent)->toBe(50);

    $override = $sync->override($church, ComicJourneyPhase::Improvement, $admin);
    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Improvement)
        ->and($override->overridden)->toBeTrue();
});

<?php

use App\Comic\ComicJourneySync;
use App\Comic\ComicMaturityIndex;
use App\Comic\ComicPracticeCycle;
use App\Comic\ComicTechnologyAdvisor;
use App\Enums\ComicInfrastructureStatus;
use App\Enums\ComicInterventionStatus;
use App\Enums\ComicJourneyPhase;
use App\Enums\ComicTechAssessmentStatus;
use App\Enums\Learning\EnrollmentStatus;
use App\Models\Church;
use App\Models\ComicAssessment;
use App\Models\ComicAssessmentScore;
use App\Models\ComicInfraArea;
use App\Models\ComicInfraRating;
use App\Models\ComicIntervention;
use App\Models\ComicMaturityStage;
use App\Models\ComicMaturityWeight;
use App\Models\ComicProgrammeStage;
use App\Models\ComicSkillArea;
use App\Models\ComicSkillRating;
use App\Models\ComicTeamMember;
use App\Models\ComicTeamRole;
use App\Models\ComicTechArea;
use App\Models\ComicTechAssessment;
use App\Models\ComicTechResponse;
use App\Models\Communication\CommunicationProject;
use App\Models\Learning\Enrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

function capacityChurch(string $name): array
{
    $user = User::factory()->church()->create();
    $church = Church::query()->create([
        'user_id' => $user->id,
        'name' => $name,
        'contact_person' => $user->name,
        'status' => 'active',
    ]);

    return [$user, $church];
}

function completeDesign(Church $church, User $user): void
{
    ComicAssessment::query()->create([
        'church_id' => $church->id,
        'user_id' => $user->id,
        'status' => 'completed',
        'overall_score' => 2,
        'completed_at' => now(),
        'report' => [],
    ]);
    ComicIntervention::query()->create([
        'church_id' => $church->id,
        'name' => 'Theology',
        'status' => ComicInterventionStatus::Completed,
    ]);
}

test('the journey advances through all six phases from real work and keeps an override', function () {
    [$user, $church] = capacityChurch('Journey Chapel');
    $sync = app(ComicJourneySync::class);

    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Assessment);

    completeDesign($church, $user);
    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Capacity);

    ComicProgrammeStage::query()->where('key', 'capacity')->update(['name' => 'Team learning']);
    expect($sync->sync($church)->phase)->toBe('Team learning');

    Enrollment::factory()->create([
        'church_id' => $church->id,
        'user_id' => $user->id,
        'status' => EnrollmentStatus::Completed,
        'completed_at' => now(),
    ]);
    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Infrastructure);

    $areas = ComicInfraArea::query()->where('is_active', true)->orderBy('sort_order')->get();
    expect($areas)->toHaveCount(14);
    ComicProgrammeStage::query()->where('key', 'infrastructure')->update(['threshold' => 100]);

    foreach ($areas->take(7) as $area) {
        ComicInfraRating::query()->create([
            'church_id' => $church->id,
            'comic_infra_area_id' => $area->id,
            'status' => ComicInfrastructureStatus::Existing,
        ]);
    }

    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Infrastructure);

    ComicProgrammeStage::query()->where('key', 'infrastructure')->update(['threshold' => 50]);
    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Implementation);

    CommunicationProject::factory()->create([
        'church_id' => $church->id,
        'created_by' => $user->id,
        'status' => 'active',
    ]);

    $journey = $sync->sync($church);
    expect($journey->phaseEnum())->toBe(ComicJourneyPhase::Improvement)
        ->and($sync->reassessed($church))->toBeFalse()
        ->and(ComicPracticeCycle::current($journey->phaseEnum(), false))->toBe('measure');

    ComicAssessment::query()->create([
        'church_id' => $church->id,
        'user_id' => $user->id,
        'status' => 'completed',
        'overall_score' => 4,
        'completed_at' => now()->addMinute(),
        'report' => [],
    ]);

    expect($sync->reassessed($church))->toBeTrue()
        ->and(ComicPracticeCycle::current($sync->sync($church)->phaseEnum(), true))->toBe('improve');

    $admin = User::factory()->admin()->create();
    $sync->override($church, ComicJourneyPhase::Assessment, $admin);
    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Assessment);
});

test('mentorship completes implementation support when the church has no project', function () {
    [$user, $church] = capacityChurch('Mentored Chapel');
    completeDesign($church, $user);
    Enrollment::factory()->create([
        'church_id' => $church->id,
        'user_id' => $user->id,
        'status' => EnrollmentStatus::Completed,
        'completed_at' => now(),
    ]);

    foreach (ComicInfraArea::query()->where('is_active', true)->get() as $area) {
        ComicInfraRating::query()->create([
            'church_id' => $church->id,
            'comic_infra_area_id' => $area->id,
            'status' => ComicInfrastructureStatus::PartiallyDeveloped,
        ]);
    }

    $sync = app(ComicJourneySync::class);
    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Implementation);

    DB::table('support_requests')->insert([
        'church_id' => $church->id,
        'user_id' => $user->id,
        'area' => 'training',
        'status' => 'assigned',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Improvement);
});

test('technology recommendations follow the configured score range', function () {
    [$user, $church] = capacityChurch('Tech Chapel');
    $low = ComicTechArea::query()->where('slug', 'internet-connectivity')->firstOrFail();
    $high = ComicTechArea::query()->where('slug', 'devices')->firstOrFail();
    $assessment = ComicTechAssessment::query()->create([
        'church_id' => $church->id,
        'user_id' => $user->id,
        'status' => ComicTechAssessmentStatus::Draft,
    ]);
    ComicTechResponse::query()->create([
        'comic_tech_assessment_id' => $assessment->id,
        'comic_tech_area_id' => $low->id,
        'score' => 1,
    ]);
    ComicTechResponse::query()->create([
        'comic_tech_assessment_id' => $assessment->id,
        'comic_tech_area_id' => $high->id,
        'score' => 5,
    ]);

    $completed = app(ComicTechnologyAdvisor::class)->complete($assessment->fresh('responses.area'));

    expect((float) $completed->overall_score)->toBe(3.0)
        ->and(collect($completed->recommendations)->pluck('area')->all())->toBe(['Internet connectivity']);
});

test('the maturity index uses configurable weights and thresholds', function () {
    [$user, $church] = capacityChurch('Mature Chapel');
    $assessment = ComicAssessment::query()->create([
        'church_id' => $church->id,
        'user_id' => $user->id,
        'status' => 'completed',
        'overall_score' => 5,
        'completed_at' => now(),
        'report' => [],
    ]);
    foreach (['foundation' => 'Foundation', 'systems' => 'Systems'] as $slug => $name) {
        ComicAssessmentScore::query()->create([
            'comic_assessment_id' => $assessment->id,
            'subject_type' => 'level',
            'slug' => $slug,
            'name' => $name,
            'score' => 5,
        ]);
    }

    $member = ComicTeamMember::query()->create([
        'church_id' => $church->id,
        'comic_team_role_id' => ComicTeamRole::query()->value('id'),
        'name' => 'Amina',
    ]);
    ComicSkillRating::query()->create([
        'comic_team_member_id' => $member->id,
        'comic_skill_area_id' => ComicSkillArea::query()->value('id'),
        'score' => 5,
    ]);

    foreach (ComicInfraArea::query()->where('is_active', true)->get() as $area) {
        ComicInfraRating::query()->create([
            'church_id' => $church->id,
            'comic_infra_area_id' => $area->id,
            'status' => ComicInfrastructureStatus::Existing,
        ]);
    }

    $tech = ComicTechAssessment::query()->create([
        'church_id' => $church->id,
        'user_id' => $user->id,
        'status' => ComicTechAssessmentStatus::Completed,
        'overall_score' => 5,
        'completed_at' => now(),
    ]);
    expect($tech->overall_score)->not->toBeNull();

    ComicIntervention::query()->create([
        'church_id' => $church->id,
        'name' => 'Done',
        'status' => ComicInterventionStatus::Completed,
    ]);

    $index = app(ComicMaturityIndex::class)->forChurch($church);
    expect($index['stage_key'])->toBe('multiplying')
        ->and($index['score'])->toBe(5.0);

    ComicMaturityStage::query()->where('key', 'multiplying')->update(['min_score' => 5.1]);
    $shifted = app(ComicMaturityIndex::class)->forChurch($church);
    expect($shifted['stage_key'])->toBe('strategic');

    ComicMaturityWeight::query()->where('dimension', '!=', 'foundation')->update(['is_active' => false]);
    ComicAssessmentScore::query()->where('slug', 'foundation')->update(['score' => 1]);
    $foundationOnly = app(ComicMaturityIndex::class)->forChurch($church->fresh());
    expect($foundationOnly['score'])->toBe(1.0)
        ->and($foundationOnly['stage_key'])->toBe('emerging');
});

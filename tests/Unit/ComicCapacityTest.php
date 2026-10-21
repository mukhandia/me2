<?php

use App\Comic\ComicEightStepMigration;
use App\Comic\ComicJourneySync;
use App\Comic\ComicMaturityIndex;
use App\Comic\ComicPracticeCycle;
use App\Comic\ComicTeamCapacity;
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
use App\Models\ComicTeamCapacityWeight;
use App\Models\ComicTeamMember;
use App\Models\ComicTeamRole;
use App\Models\ComicTechArea;
use App\Models\ComicTechAssessment;
use App\Models\ComicTechResponse;
use App\Models\Communication\ContentItem;
use App\Models\Communication\ContentMetric;
use App\Models\Learning\Certificate;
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

test('the journey advances through the eight steps from real work and keeps an override', function () {
    [$user, $church] = capacityChurch('Journey Chapel');
    $sync = app(ComicJourneySync::class);

    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Assess);

    ComicAssessment::query()->create([
        'church_id' => $church->id,
        'user_id' => $user->id,
        'status' => 'completed',
        'overall_score' => 2,
        'completed_at' => now()->subDay(),
        'report' => null,
    ]);
    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Diagnose);

    $open = ComicAssessment::query()->where('church_id', $church->id)->first();
    $open->update(['report' => []]);
    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Design);

    ComicIntervention::query()->create([
        'church_id' => $church->id,
        'name' => 'Theology',
        'status' => ComicInterventionStatus::Completed,
    ]);
    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Capacity);

    ComicProgrammeStage::query()->where('key', 'capacity')->update(['name' => 'Team learning']);
    expect($sync->sync($church)->phase)->toBe('Team learning');

    Enrollment::factory()->create([
        'church_id' => $church->id,
        'user_id' => $user->id,
        'status' => EnrollmentStatus::Completed,
        'completed_at' => now(),
    ]);
    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Implement);

    $areas = ComicInfraArea::query()->where('is_active', true)->orderBy('sort_order')->get();
    expect($areas)->toHaveCount(14);
    ComicProgrammeStage::query()->where('key', 'implement')->update(['threshold' => 100]);

    foreach ($areas->take(7) as $area) {
        ComicInfraRating::query()->create([
            'church_id' => $church->id,
            'comic_infra_area_id' => $area->id,
            'status' => ComicInfrastructureStatus::Existing,
        ]);
    }

    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Implement)
        ->and($sync->accelerateAchieved($church))->toBeFalse();

    ComicProgrammeStage::query()->where('key', 'implement')->update(['threshold' => 50]);
    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Measure);

    $item = ContentItem::factory()->create([
        'church_id' => $church->id,
        'created_by' => $user->id,
    ]);
    ContentMetric::query()->create([
        'content_item_id' => $item->id,
        'channel' => 'WhatsApp',
        'reach' => 100,
        'engagement' => 40,
        'clicks' => 10,
        'recorded_on' => now()->toDateString(),
    ]);
    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Improve);

    ComicAssessment::query()->create([
        'church_id' => $church->id,
        'user_id' => $user->id,
        'status' => 'completed',
        'overall_score' => 4,
        'completed_at' => now(),
        'report' => [],
    ]);

    $journey = $sync->sync($church);
    expect($journey->phaseEnum())->toBe(ComicJourneyPhase::Accelerate)
        ->and($sync->reassessed($church))->toBeTrue()
        ->and(ComicPracticeCycle::current($journey->phaseEnum()))->toBe('accelerate');

    $admin = User::factory()->admin()->create();
    $sync->override($church, ComicJourneyPhase::Assess, $admin);
    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Assess);
});

test('mentorship or technology does not skip earlier journey steps', function () {
    [$user, $church] = capacityChurch('Mentored Chapel');
    $sync = app(ComicJourneySync::class);

    ComicTechAssessment::query()->create([
        'church_id' => $church->id,
        'user_id' => $user->id,
        'status' => ComicTechAssessmentStatus::Completed,
        'overall_score' => 4,
        'completed_at' => now(),
    ]);
    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Assess)
        ->and($sync->accelerateAchieved($church))->toBeTrue();

    completeDesign($church, $user);
    Enrollment::factory()->create([
        'church_id' => $church->id,
        'user_id' => $user->id,
        'status' => EnrollmentStatus::Completed,
        'completed_at' => now(),
    ]);
    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Implement);

    DB::table('support_requests')->insert([
        'church_id' => $church->id,
        'user_id' => $user->id,
        'area' => 'training',
        'status' => 'assigned',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    expect($sync->sync($church)->phaseEnum())->toBe(ComicJourneyPhase::Measure);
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

test('team capacity averages church signals and never names a person', function () {
    [$user, $church] = capacityChurch('Capacity Chapel');
    ComicTeamRole::query()->where('slug', '!=', 'content-creator')->update(['is_active' => false]);
    $member = ComicTeamMember::query()->create([
        'church_id' => $church->id,
        'comic_team_role_id' => ComicTeamRole::query()->where('slug', 'content-creator')->value('id'),
        'name' => 'Amina',
        'email' => 'amina@example.com',
    ]);
    ComicSkillRating::query()->create([
        'comic_team_member_id' => $member->id,
        'comic_skill_area_id' => ComicSkillArea::query()->value('id'),
        'score' => 4,
    ]);

    $result = app(ComicTeamCapacity::class)->forChurch($church);

    expect($result['score'])->toBe(4.5)
        ->and($result['dimensions']['skills']['score'])->toBe(4.0)
        ->and($result['dimensions']['role_clarity']['score'])->toBe(5.0)
        ->and(json_encode($result))->not->toContain('Amina')
        ->and(json_encode($result))->not->toContain('amina@example.com');

    ComicTeamCapacityWeight::query()->where('dimension', 'skills')->update(['is_active' => false]);
    expect(app(ComicTeamCapacity::class)->forChurch($church)['score'])->toBe(5.0);

    $enrollment = Enrollment::factory()->create([
        'church_id' => $church->id,
        'user_id' => $user->id,
        'status' => EnrollmentStatus::Completed,
        'completed_at' => now(),
    ]);
    Certificate::query()->create([
        'enrollment_id' => $enrollment->id,
        'user_id' => $user->id,
        'course_id' => $enrollment->course_id,
        'church_id' => $church->id,
        'certificate_number' => 'COMIC-100',
        'verification_code' => 'ABCD1234EFGH5678',
        'participant_name' => 'Hidden Person',
        'course_title' => 'Writing workshop',
        'programme_name' => 'CoMiC',
        'issued_at' => now(),
    ]);
    ComicTeamCapacityWeight::query()->where('dimension', '!=', 'training')->update(['is_active' => false]);
    ComicTeamCapacityWeight::query()->where('dimension', 'training')->update(['is_active' => true]);
    expect(app(ComicTeamCapacity::class)->forChurch($church)['score'])->toBe(3.0);

    $item = ContentItem::factory()->create(['church_id' => $church->id, 'created_by' => $user->id]);
    ContentMetric::query()->create([
        'content_item_id' => $item->id,
        'channel' => 'WhatsApp',
        'reach' => 100,
        'engagement' => 50,
        'clicks' => 10,
        'recorded_on' => now()->toDateString(),
    ]);
    ComicTeamCapacityWeight::query()->where('dimension', '!=', 'outcomes')->update(['is_active' => false]);
    ComicTeamCapacityWeight::query()->where('dimension', 'outcomes')->update(['is_active' => true, 'weight' => 2]);
    expect(app(ComicTeamCapacity::class)->forChurch($church)['dimensions']['outcomes']['score'])->toBe(3.2)
        ->and(app(ComicTeamCapacity::class)->forChurch($church)['score'])->toBe(3.2);
});

test('existing six-step journey rows move onto the eight steps without losing an override', function () {
    [$user, $church] = capacityChurch('Legacy Chapel');
    [$otherUser, $other] = capacityChurch('Legacy Two');
    DB::table('comic_journeys')->delete();
    DB::table('comic_programme_stages')->delete();

    $old = [
        ['assessment', 1, 'Communication Status Assessment', 'The church completes the Communication Status Assessment.', null],
        ['intervention', 2, 'Intervention Design', 'The church works through the intervention plan until every item is completed.', null],
        ['capacity', 3, 'Capacity Building', 'The church completes at least one CoMiC training enrolment.', null],
        ['infrastructure', 4, 'Custom grid', 'The infrastructure grid improves until the configured share of areas is Existing or Partially Developed.', 50],
        ['implementation', 5, 'Implementation Support', 'The church has a communication project underway or an assigned mentorship engagement.', null],
        ['improvement', 6, 'Continuous Improvement', 'A later assessment shows the church measuring and improving its communication practice.', null],
    ];

    foreach ($old as [$key, $number, $name, $description, $threshold]) {
        DB::table('comic_programme_stages')->insert([
            'key' => $key,
            'phase_number' => $number,
            'name' => $name,
            'description' => $description,
            'threshold' => $threshold,
            'sort_order' => $number,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    DB::table('comic_journeys')->insert([
        'church_id' => $church->id,
        'phase' => 'Intervention Design',
        'phase_number' => 2,
        'automatic_phase' => 2,
        'progress_percent' => 33,
        'overridden' => false,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    DB::table('comic_journeys')->insert([
        'church_id' => $other->id,
        'phase' => 'Continuous Improvement',
        'phase_number' => 6,
        'automatic_phase' => 4,
        'progress_percent' => 100,
        'overridden' => true,
        'overridden_by' => $otherUser->id,
        'overridden_at' => now(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    app(ComicEightStepMigration::class)->migrate();

    expect(ComicProgrammeStage::query()->orderBy('phase_number')->pluck('name', 'key')->all())->toMatchArray([
        'assessment' => 'Assess',
        'diagnose' => 'Diagnose',
        'design' => 'Design',
        'capacity' => 'Build Capacity',
        'implement' => 'Implement',
        'measure' => 'Measure',
        'improve' => 'Improve',
        'accelerate' => 'Custom grid',
    ]);
    expect(ComicProgrammeStage::query()->where('key', 'implement')->value('threshold'))->toBe(50);

    $moved = DB::table('comic_journeys')->where('church_id', $church->id)->first();
    $held = DB::table('comic_journeys')->where('church_id', $other->id)->first();

    expect((int) $moved->phase_number)->toBe(3)
        ->and($moved->phase)->toBe('Design')
        ->and((int) $moved->automatic_phase)->toBe(3)
        ->and((int) $held->phase_number)->toBe(7)
        ->and($held->phase)->toBe('Improve')
        ->and((int) $held->automatic_phase)->toBe(5)
        ->and((bool) $held->overridden)->toBeTrue();
});

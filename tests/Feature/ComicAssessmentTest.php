<?php

use App\Models\Church;
use App\Models\ComicAssessment;
use App\Models\ComicAssessmentScore;
use App\Models\ComicCategory;
use App\Models\ComicLevel;
use App\Models\ComicQuestion;
use App\Models\ComicRecommendationRule;
use App\Models\ComicScaleOption;
use App\Models\ComicThreshold;
use App\Models\User;
use Database\Seeders\ComicFrameworkSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the default CoMiC framework is seeded and can be seeded again', function () {
    expect(ComicLevel::query()->count())->toBe(3)
        ->and(ComicCategory::query()->count())->toBe(23)
        ->and(ComicQuestion::query()->count())->toBe(46)
        ->and(ComicScaleOption::query()->orderBy('value')->pluck('label')->all())
        ->toBe(['Beginning', 'Developing', 'Functional', 'Established', 'Advanced'])
        ->and(ComicThreshold::query()->get()->map(fn (ComicThreshold $threshold) => $threshold->key->value)->sort()->values()->all())
        ->toBe(['gap', 'priority', 'strength']);

    (new ComicFrameworkSeeder)->run();

    expect(ComicLevel::query()->count())->toBe(3)
        ->and(ComicQuestion::query()->count())->toBe(46)
        ->and(ComicRecommendationRule::query()->where('code', 'theology-intervention-gap')->count())->toBe(1);
});

test('a church completes an assessment and receives a CoMiC report', function () {
    [$user] = assessmentChurch();

    $this->actingAs($user)
        ->post(route('portal.church.assessments.store'))
        ->assertRedirect();

    $assessment = ComicAssessment::query()->first();
    $this->actingAs($user)
        ->put(route('portal.church.assessments.update', $assessment), [
            'intent' => 'complete',
            'answers' => assessmentAnswers(1),
        ])
        ->assertRedirect(route('portal.church.assessments.report', $assessment));

    $assessment->refresh();
    expect((float) $assessment->overall_score)->toBe(1.0)
        ->and($assessment->report['levels'])->toHaveCount(3)
        ->and(collect($assessment->report['priorities'])->pluck('slug'))->toContain('theology')
        ->and(collect($assessment->report['interventions'])->pluck('title'))->toContain('CoMiC communication audit: Theology')
        ->and(collect($assessment->report['training'])->pluck('title'))->toContain('CoMiC training: Theology')
        ->and(collect($assessment->report['infrastructure'])->pluck('title'))->toContain('CoMiC infrastructure: Theology')
        ->and(collect($assessment->report['next_steps'])->pluck('title'))->toContain('CoMiC Phase 2: Intervention Design')
        ->and($assessment->report['technology_readiness']['narratives'][0]['title'])->toBe('CoMiC technology readiness pathway');

    expect(ComicAssessmentScore::query()->where('subject_type', 'level')->pluck('slug')->sort()->values()->all())
        ->toBe(['acceleration', 'foundation', 'systems']);

    $this->actingAs($user)
        ->get(route('portal.church.assessments.report', $assessment))
        ->assertOk()
        ->assertSee('CoMiC communication audit: Theology', false)
        ->assertSee('Where the church takes part', false);

    $pdf = $this->actingAs($user)->get(route('portal.church.assessments.pdf', $assessment));
    $pdf->assertOk();
    expect($pdf->headers->get('content-type'))->toContain('pdf')
        ->and(substr($pdf->getContent(), 0, 4))->toBe('%PDF');

    $this->actingAs($user)
        ->get(route('portal.church.assessments.print', $assessment))
        ->assertOk()
        ->assertSee('Print this report', false)
        ->assertSee('Technology readiness', false);
});

test('draft answers can be saved and an incomplete assessment cannot be completed', function () {
    [$user] = assessmentChurch();
    $this->actingAs($user)->post(route('portal.church.assessments.store'));
    $assessment = ComicAssessment::query()->first();
    $questionId = ComicQuestion::query()->value('id');

    $this->actingAs($user)
        ->put(route('portal.church.assessments.update', $assessment), [
            'intent' => 'draft',
            'answers' => [$questionId => 3],
        ])
        ->assertRedirect(route('portal.church.assessments.edit', $assessment));

    expect($assessment->fresh()->isDraft())->toBeTrue()
        ->and($assessment->responses()->count())->toBe(1);

    $this->actingAs($user)
        ->from(route('portal.church.assessments.edit', $assessment))
        ->put(route('portal.church.assessments.update', $assessment), [
            'intent' => 'complete',
            'answers' => [$questionId => 3],
        ])
        ->assertSessionHasErrors('answers');
});

test('admin scoring settings change later reports', function () {
    $admin = User::factory()->admin()->create();
    [$user] = assessmentChurch();

    $this->actingAs($admin)
        ->get(route('portal.admin.comic.framework'))
        ->assertOk()
        ->assertSee('Foundation', false)
        ->assertSee('Beginning', false)
        ->assertSee('Strength', false);

    $thresholds = ComicThreshold::query()->get()->mapWithKeys(fn (ComicThreshold $threshold) => [
        $threshold->key->value => [
            'label' => $threshold->label,
            'comparison' => $threshold->comparison->value,
            'score' => $threshold->key->value === 'strength' ? 4.5 : $threshold->score,
            'description' => $threshold->description,
        ],
    ])->all();

    $this->actingAs($admin)
        ->put(route('portal.admin.comic.thresholds.update'), ['thresholds' => $thresholds])
        ->assertRedirect();

    ComicLevel::query()->where('slug', '!=', 'foundation')->update(['weight' => 0]);
    ComicRecommendationRule::query()->create([
        'kind' => 'training',
        'min_score' => 0,
        'max_score' => 5,
        'title' => 'Custom CoMiC cohort',
        'body' => 'CoMiC delivers the custom cohort for this church.',
        'participation' => 'The church takes part by joining the custom CoMiC cohort.',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    $assessment = completeChurchAssessment($this, $user, 4);
    $report = $assessment->report;

    expect((float) $assessment->overall_score)->toBe(4.0)
        ->and(collect($report['levels'])->pluck('slug')->all())->toBe(['foundation'])
        ->and($report['strengths'])->toBe([])
        ->and(collect($report['training'])->pluck('title'))->toContain('Custom CoMiC cohort');
});

test('assessment reports are shared only with the granted signed-in user', function () {
    [$owner] = assessmentChurch('Grace Chapel');
    [$otherOwner] = assessmentChurch('Hope Chapel');
    $leader = User::factory()->caseWorker()->create(['email' => 'leader@example.com']);
    $sponsor = User::factory()->sponsor()->create(['email' => 'sponsor@example.com']);
    $assessment = completeChurchAssessment($this, $owner, 2);

    $this->actingAs($otherOwner)
        ->get(route('portal.church.assessments.report', $assessment))
        ->assertForbidden();

    $this->actingAs($sponsor)
        ->get(route('portal.church.assessments.index'))
        ->assertNotFound();

    $this->actingAs($owner)
        ->post(route('portal.church.assessments.shares.store', $assessment), [
            'email' => 'missing@example.com',
        ])
        ->assertSessionHasErrors('email');

    $this->actingAs($owner)
        ->post(route('portal.church.assessments.shares.store', $assessment), [
            'email' => $leader->email,
        ])
        ->assertRedirect();

    $token = $assessment->shares()->first()->token;
    $shareUrl = route('portal.comic.share.show', $token);

    auth()->logout();
    $this->get($shareUrl)->assertNotFound();
    $this->actingAs($leader)->get($shareUrl)->assertOk()->assertSee('Grace Chapel', false);
    $this->actingAs($otherOwner)->get($shareUrl)->assertForbidden();
    $this->actingAs($sponsor)->get($shareUrl)->assertForbidden();

    $share = $assessment->shares()->first();
    $share->update(['expires_at' => now()->subMinute()]);
    $this->actingAs($leader)->get($shareUrl)->assertNotFound();

    $share->update(['expires_at' => null]);
    $this->actingAs($owner)
        ->delete(route('portal.church.assessments.shares.destroy', [$assessment, $share]))
        ->assertRedirect();
    $this->actingAs($leader)->get($shareUrl)->assertNotFound();

    $admin = User::factory()->admin()->create();
    $this->actingAs($admin)
        ->get(route('portal.admin.comic.assessments.show', $assessment))
        ->assertOk();
    $this->actingAs($owner)->get(route('portal.admin.comic.framework'))->assertNotFound();
});

function assessmentChurch(string $name = 'Grace Chapel'): array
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

function assessmentAnswers(int|float $score): array
{
    return ComicQuestion::query()
        ->where('is_active', true)
        ->pluck('id')
        ->mapWithKeys(fn ($id) => [$id => $score])
        ->all();
}

function completeChurchAssessment(mixed $testCase, User $user, int|float $score): ComicAssessment
{
    $testCase->actingAs($user)->post(route('portal.church.assessments.store'))->assertRedirect();
    $assessment = ComicAssessment::query()->where('status', 'draft')->latest('id')->first();

    $testCase->actingAs($user)
        ->put(route('portal.church.assessments.update', $assessment), [
            'intent' => 'complete',
            'answers' => assessmentAnswers($score),
        ])
        ->assertRedirect();

    return $assessment->fresh();
}

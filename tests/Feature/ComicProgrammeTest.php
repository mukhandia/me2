<?php

use App\Comic\Access\ComicRole;
use App\Enums\UserRole;
use App\Geography\Models\Region;
use App\Models\ComicIntervention;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('completing an assessment creates a plan and moves the church to intervention design', function () {
    $church = comicChurch('Plan Chapel');
    $owner = $church->user;
    $assessment = completeChurchAssessment($this, $owner, 1);

    $this->actingAs($owner)
        ->get(route('portal.church.interventions.index'))
        ->assertOk()
        ->assertSee('Theology')
        ->assertSee('Not Started');

    $intervention = ComicIntervention::query()->where('name', 'Theology')->first();
    expect($intervention->comic_assessment_id)->toBe($assessment->id)
        ->and($intervention->problem)->toContain('Theology')
        ->and($intervention->recommended_action)->toContain('CoMiC');

    $this->actingAs($owner)
        ->put(route('portal.church.interventions.update', $intervention), [
            'problem' => $intervention->problem,
            'objective' => $intervention->objective,
            'recommended_action' => $intervention->recommended_action,
            'responsible' => 'Pastor Ann',
            'required_resources' => $intervention->required_resources,
            'estimated_duration' => $intervention->estimated_duration,
            'priority_level' => 'High',
            'target_outcome' => $intervention->target_outcome,
            'status' => 'in_progress',
            'review_date' => now()->addMonth()->toDateString(),
        ])
        ->assertRedirect();

    expect($intervention->fresh()->status->value)->toBe('in_progress')
        ->and($intervention->fresh()->responsible)->toBe('Pastor Ann')
        ->and($intervention->fresh()->progress)->toBe(50);

    $this->actingAs($owner)
        ->get(route('portal.church.journey'))
        ->assertOk()
        ->assertSee('Intervention Design')
        ->assertSee('Current phase');
});

test('intervention plans and journey overrides follow role scope', function () {
    $region = Region::factory()->create();
    $church = comicChurch('Scoped Chapel', $region->id);
    $owner = $church->user;
    $other = comicChurch('Other Chapel');
    completeChurchAssessment($this, $owner, 1);
    completeChurchAssessment($this, $other->user, 1);
    $intervention = ComicIntervention::query()->where('church_id', $church->id)->first();

    $this->actingAs($other->user)
        ->get(route('portal.church.interventions.edit', $intervention))
        ->assertForbidden();

    $this->actingAs(User::factory()->sponsor()->create())
        ->get(route('portal.church.interventions.index'))
        ->assertNotFound();

    $coordinator = comicRoleUser(ComicRole::RegionalCoordinator, ['region_id' => $region->id]);
    $this->actingAs($coordinator)
        ->get(route('portal.admin.comic.interventions.index'))
        ->assertOk()
        ->assertSee('Scoped Chapel')
        ->assertDontSee('Other Chapel');

    $this->actingAs($coordinator)
        ->put(route('portal.admin.comic.journey.override', $church), ['phase' => 6])
        ->assertNotFound();

    $admin = User::factory()->admin()->create();
    $this->actingAs($admin)
        ->get(route('portal.admin.comic.interventions.rules.index'))
        ->assertOk()
        ->assertSee('Theology');

    $this->actingAs($admin)
        ->put(route('portal.admin.comic.journey.override', $church), ['phase' => 6])
        ->assertRedirect();

    $this->actingAs($owner)
        ->get(route('portal.church.journey'))
        ->assertOk()
        ->assertSee('Continuous Improvement');

    $this->actingAs($owner)
        ->get(route('portal.admin.comic.interventions.rules.index'))
        ->assertNotFound();
});

test('a church administrator can track the plan for the assigned church', function () {
    $church = comicChurch('Assigned Chapel');
    completeChurchAssessment($this, $church->user, 1);
    $administrator = comicRoleUser(ComicRole::ChurchAdministrator, ['church_id' => $church->id], UserRole::PartnerOrganization);
    $intervention = ComicIntervention::query()->where('church_id', $church->id)->where('name', 'Theology')->first();

    $this->actingAs($administrator)
        ->put(route('portal.admin.comic.interventions.update', $intervention), [
            'problem' => $intervention->problem,
            'objective' => $intervention->objective,
            'recommended_action' => $intervention->recommended_action,
            'responsible' => 'Communication team',
            'required_resources' => $intervention->required_resources,
            'estimated_duration' => $intervention->estimated_duration,
            'priority_level' => 'High',
            'target_outcome' => $intervention->target_outcome,
            'status' => 'requires_review',
        ])
        ->assertRedirect();

    expect($intervention->fresh()->status->value)->toBe('requires_review')
        ->and($intervention->fresh()->progress)->toBe(80);
});

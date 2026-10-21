<?php

use App\Comic\Access\ComicRole;
use App\Enums\UserRole;
use App\Models\ComicAssessment;
use App\Models\ComicAssessmentScore;
use App\Models\ComicInfraArea;
use App\Models\ComicProgrammeStage;
use App\Models\ComicSkillArea;
use App\Models\ComicTeamActivity;
use App\Models\ComicTeamGoal;
use App\Models\ComicTeamMember;
use App\Models\ComicTeamRole;
use App\Models\ComicTechArea;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a church rates infrastructure and the dashboard grid follows that rating', function () {
    $church = comicChurch('Grid Chapel');
    $owner = User::query()->findOrFail($church->user_id);
    $administrator = comicRoleUser(ComicRole::ChurchAdministrator, ['church_id' => $church->id], UserRole::Church);
    $area = ComicInfraArea::query()->where('slug', 'website-systems')->firstOrFail();

    $this->actingAs($owner)
        ->put(route('portal.church.infrastructure.update'), [
            'ratings' => [$area->id => 'existing'],
            'notes' => [$area->id => 'The public site is live.'],
        ])
        ->assertRedirect(route('portal.church.infrastructure'));

    $this->actingAs($owner)
        ->get(route('portal.church.profile'))
        ->assertOk()
        ->assertSee('Website systems')
        ->assertSee('Existing');

    $this->actingAs($administrator)
        ->get(route('comic.church.dashboard'))
        ->assertOk()
        ->assertSee('Infrastructure status')
        ->assertSee('1 / 14')
        ->assertSee('Website systems')
        ->assertSee('Team capacity')
        ->assertSee('No communication team members are registered for this church.');

    $this->actingAs(comicRoleUser(ComicRole::Participant))
        ->get(route('portal.church.infrastructure'))
        ->assertNotFound();
});

test('an administrator can rename infrastructure areas and programme stages', function () {
    $church = comicChurch('Stage Chapel');
    $administrator = comicRoleUser(ComicRole::ChurchAdministrator, ['church_id' => $church->id], UserRole::Church);
    $comicAdmin = comicRoleUser(ComicRole::ComicAdministrator);
    $area = ComicInfraArea::query()->where('slug', 'website-systems')->firstOrFail();
    $stage = ComicProgrammeStage::query()->where('key', 'assessment')->firstOrFail();

    $this->actingAs($comicAdmin)
        ->put(route('portal.admin.comic.programme.infrastructure.update', $area), [
            'name' => 'Sanctuary website',
            'sort_order' => 1,
            'is_active' => '1',
        ])
        ->assertRedirect();

    $this->actingAs($comicAdmin)
        ->put(route('portal.admin.comic.journey.stages.update', $stage), [
            'name' => 'Listening phase',
            'description' => 'Start by listening.',
            'threshold' => null,
        ])
        ->assertRedirect();

    $this->actingAs($administrator)
        ->get(route('portal.church.journey'))
        ->assertOk()
        ->assertSee('Listening phase')
        ->assertSee('data-cycle="assess"', false)
        ->assertSee('Assess')
        ->assertSee('Improve');

    $this->actingAs($administrator)
        ->get(route('portal.church.infrastructure'))
        ->assertOk()
        ->assertSee('Sanctuary website');

    $this->actingAs($administrator)
        ->get(route('portal.admin.comic.programme.index'))
        ->assertNotFound();
});

test('team members log work and a church administrator reviews it', function () {
    $church = comicChurch('Team Chapel');
    $administrator = comicRoleUser(ComicRole::ChurchAdministrator, ['church_id' => $church->id], UserRole::Church);
    $memberUser = comicRoleUser(ComicRole::CommunicationTeamMember, ['church_id' => $church->id]);
    $roleId = ComicTeamRole::query()->where('slug', 'content-creator')->value('id');

    $this->actingAs($administrator)
        ->post(route('portal.church.team.store'), [
            'name' => 'Grace Otieno',
            'email' => $memberUser->email,
            'comic_team_role_id' => $roleId,
        ])
        ->assertRedirect();

    $member = ComicTeamMember::query()->where('email', $memberUser->email)->firstOrFail();
    $skillId = ComicSkillArea::query()->where('slug', 'writing-and-editing')->value('id');

    $this->actingAs($memberUser)
        ->put(route('portal.church.team.skills', $member), ['scores' => [$skillId => 4]])
        ->assertRedirect();

    $this->actingAs($memberUser)
        ->post(route('portal.church.team.goals.store', $member), ['title' => 'Publish the welcome series'])
        ->assertRedirect();

    $this->actingAs($memberUser)
        ->post(route('portal.church.team.activities.store', $member), ['title' => 'Drafted the first welcome post'])
        ->assertRedirect();

    $this->actingAs($memberUser)
        ->post(route('portal.church.team.cpd.store', $member), [
            'title' => 'Media literacy workshop',
            'provider' => 'CoMiC',
            'hours' => 3,
        ])
        ->assertRedirect();

    $goal = ComicTeamGoal::query()->where('title', 'Publish the welcome series')->firstOrFail();
    $activity = ComicTeamActivity::query()->where('title', 'Drafted the first welcome post')->firstOrFail();

    $this->actingAs($memberUser)
        ->put(route('portal.church.team.goals.review', $goal), ['status' => 'met'])
        ->assertForbidden();

    $this->actingAs($administrator)
        ->put(route('portal.church.team.goals.review', $goal), [
            'status' => 'met',
            'review_notes' => 'Met for this quarter.',
        ])
        ->assertRedirect();

    $this->actingAs($administrator)
        ->put(route('portal.church.team.activities.review', $activity), [
            'review_status' => 'accepted',
            'review_notes' => 'Accepted.',
        ])
        ->assertRedirect();

    $this->actingAs($administrator)
        ->get(route('comic.church.dashboard'))
        ->assertOk()
        ->assertSee('1 role filled')
        ->assertDontSee($memberUser->email);

    $this->actingAs(comicRoleUser(ComicRole::ChurchAdministrator, ['church_id' => comicChurch('Other Chapel')->id], UserRole::Church))
        ->get(route('portal.church.team.show', $member))
        ->assertForbidden();
});

test('technology readiness generates recommendations and the maturity index shows on the report and dashboards', function () {
    $church = comicChurch('Ready Chapel');
    $administrator = comicRoleUser(ComicRole::ChurchAdministrator, ['church_id' => $church->id], UserRole::Church);
    $low = ComicTechArea::query()->where('slug', 'cybersecurity-awareness')->firstOrFail();
    $high = ComicTechArea::query()->where('slug', 'devices')->firstOrFail();

    $this->actingAs($administrator)
        ->put(route('portal.church.technology.update'), [
            'scores' => [
                $low->id => 2,
                $high->id => 5,
            ],
            'complete' => '1',
        ])
        ->assertRedirect();

    $this->actingAs($administrator)
        ->get(route('portal.church.technology'))
        ->assertOk()
        ->assertSee('Strengthen Cybersecurity awareness')
        ->assertDontSee('Strengthen Devices');

    $assessment = ComicAssessment::query()->create([
        'church_id' => $church->id,
        'user_id' => $administrator->id,
        'status' => 'completed',
        'overall_score' => 5,
        'completed_at' => now(),
        'report' => ['overall' => 5, 'levels' => [], 'max_scale' => 5],
    ]);
    ComicAssessmentScore::query()->create([
        'comic_assessment_id' => $assessment->id,
        'subject_type' => 'level',
        'slug' => 'foundation',
        'name' => 'Foundation',
        'score' => 5,
    ]);
    ComicAssessmentScore::query()->create([
        'comic_assessment_id' => $assessment->id,
        'subject_type' => 'level',
        'slug' => 'systems',
        'name' => 'Systems',
        'score' => 5,
    ]);

    $this->actingAs($administrator)
        ->get(route('portal.church.assessments.report', $assessment))
        ->assertOk()
        ->assertSee('CoMiC Maturity Index')
        ->assertSee('Multiplying');

    $this->actingAs($administrator)
        ->get(route('comic.church.dashboard'))
        ->assertOk()
        ->assertSee('Multiplying');

    $this->actingAs(comicRoleUser(ComicRole::ComicAdministrator))
        ->get(route('comic.admin.dashboard'))
        ->assertOk()
        ->assertSee('CoMiC Maturity Index')
        ->assertSee('Multiplying');
});

test('the public comic page shows the practice cycle', function () {
    $this->get(route('comic.home'))
        ->assertOk()
        ->assertSee('data-cycle="assess"', false)
        ->assertSee('data-cycle="design"', false)
        ->assertSee('data-cycle="build"', false)
        ->assertSee('data-cycle="implement"', false)
        ->assertSee('data-cycle="measure"', false)
        ->assertSee('data-cycle="improve"', false);
});

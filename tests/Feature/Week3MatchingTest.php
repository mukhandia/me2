<?php

use App\Enums\ChildStatus;
use App\Enums\SponsorshipStatus;
use App\Models\Child;
use App\Models\Sponsorship;
use App\Models\User;
use App\Services\Intake\IntakeWorkflow;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('homepage preserves approved ME2 messaging', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Transforming Communities. Empowering Futures.', false)
        ->assertSee('Faith', false)
        ->assertSee('Skill', false)
        ->assertSee('Strategy', false)
        ->assertSee('Preparing Learners for Life, Leadership and Purpose', false)
        ->assertSee('Education', false)
        ->assertSee('Entrepreneurship', false)
        ->assertSee('Church Communication', false);
});

test('the homepage hero presents the three transformation pillars', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSeeInOrder([
            'Preparing Learners for Life, Leadership and Purpose',
            'Cultivating a Generation of Job Creators',
            'Equipping Churches for Effective Ministry in a Digital World',
            'Practical pathways to lasting change',
        ], false)
        ->assertSee('Education should do more than prepare young people to pass examinations', false)
        ->assertSee('ME2 Foundation believes entrepreneurship is more than a career choice', false)
        ->assertSee('The Church remains one of the most influential institutions', false)
        ->assertSee('Learn More', false)
        ->assertSee(route('pillars.education'), false)
        ->assertSee(route('pillars.entrepreneurship'), false)
        ->assertSee(route('pillars.church-communication'), false);
});

test('who we are and pillars include impact and involvement sections', function () {
    $this->get(route('who-we-are'))
        ->assertOk()
        ->assertSee('Our Mission', false)
        ->assertSee('Our Vision', false)
        ->assertSee('Faith. Skill. Strategy.', false);

    $this->get(route('pillars.education'))
        ->assertOk()
        ->assertSee('How We Create Impact', false)
        ->assertSee('Who Can Get Involved', false);

    $this->get(route('pillars.entrepreneurship'))
        ->assertOk()
        ->assertSee('How We Create Impact', false)
        ->assertSee('Who Can Get Involved', false);

    $this->get(route('pillars.church-communication'))
        ->assertOk()
        ->assertSee('How We Create Impact', false)
        ->assertSee('Who Can Get Involved', false);
});

test('intake to approval publishes a sponsor-visible profile', function () {
    $admin = User::factory()->admin()->create();
    $workflow = app(IntakeWorkflow::class);

    $child = $workflow->scout([
        'first_name' => 'Naomi',
        'last_name' => 'Achieng',
        'community_name' => 'Kibuye',
        'location' => 'Kisumu',
        'scout_notes' => 'Identified during community scouting.',
    ], $admin);

    expect($child->status)->toBe(ChildStatus::Scouted->value);

    $this->actingAs($admin)
        ->post(route('portal.admin.intake.transition', $child), [
            'status' => ChildStatus::NeedsAssessment->value,
            'needs_assessment' => 'School fees and mentorship support required.',
        ])
        ->assertRedirect();

    $this->actingAs($admin)
        ->post(route('portal.admin.intake.transition', $child->fresh()), [
            'status' => ChildStatus::Profiled->value,
            'profile_notes' => 'Profile complete for review.',
            'public_story' => 'Naomi enjoys science and wants to become a nurse.',
        ])
        ->assertRedirect();

    $this->actingAs($admin)
        ->post(route('portal.admin.intake.transition', $child->fresh()), [
            'status' => ChildStatus::InReview->value,
            'intake_notes' => 'Ready for approval committee.',
        ])
        ->assertRedirect();

    $this->actingAs($admin)
        ->post(route('portal.admin.intake.transition', $child->fresh()), [
            'status' => ChildStatus::Approved->value,
            'is_featured' => '1',
            'photo_consent' => '0',
            'public_story' => 'Naomi enjoys science and wants to become a nurse.',
        ])
        ->assertRedirect();

    $child = $child->fresh();

    expect($child->status)->toBe(ChildStatus::Approved->value)
        ->and($child->public_slug)->not->toBeEmpty()
        ->and($child->is_featured)->toBeTrue();

    $this->get(route('sponsorship.children.show', $child->public_slug))
        ->assertOk()
        ->assertSee('Naomi', false)
        ->assertSee('Apply to sponsor', false);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Naomi', false)
        ->assertSee('Featured sponsorship opportunities', false);
});

test('public sponsorship application creates pending match and blocks double active match', function () {
    $admin = User::factory()->admin()->create();
    $sponsor = User::factory()->sponsor()->create();
    $child = Child::factory()->approved(true)->create([
        'first_name' => 'Brian',
        'public_slug' => 'brian-week3',
    ]);

    $this->actingAs($sponsor)
        ->post(route('sponsorship.children.apply', $child->public_slug), [
            'message' => 'I would like to sponsor Brian.',
            'agreement' => '1',
        ])
        ->assertRedirect(route('sponsorship.children.show', $child->public_slug));

    $this->assertDatabaseHas('sponsorships', [
        'user_id' => $sponsor->id,
        'child_id' => $child->id,
        'status' => SponsorshipStatus::Pending->value,
    ]);

    $pending = Sponsorship::query()->where('child_id', $child->id)->firstOrFail();

    $this->actingAs($admin)
        ->post(route('portal.admin.matching.activate', $pending))
        ->assertRedirect();

    expect($child->fresh()->status)->toBe(ChildStatus::Matched->value)
        ->and($pending->fresh()->status)->toBe(SponsorshipStatus::Active->value)
        ->and($child->fresh()->matched_at)->not->toBeNull();

    $this->assertDatabaseHas('child_status_transitions', [
        'child_id' => $child->id,
        'from_status' => ChildStatus::Approved->value,
        'to_status' => ChildStatus::Matched->value,
        'actor_user_id' => $admin->id,
    ]);

    $secondSponsor = User::factory()->sponsor()->create();

    $this->actingAs($secondSponsor)
        ->post(route('sponsorship.children.apply', $child->public_slug), [
            'message' => 'Another attempt',
            'agreement' => '1',
        ])
        ->assertSessionHasErrors();
});

test('draft intake children are not publicly visible', function () {
    $child = Child::factory()->scouted()->create([
        'first_name' => 'Hidden',
        'last_name' => 'Draft',
    ]);

    $this->get(route('sponsorship.children'))
        ->assertOk()
        ->assertDontSee('Hidden', false);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Hidden', false);

    expect($child->public_slug)->toBeNull();
});

test('admins can open intake and matching desks', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('portal.admin.intake'))
        ->assertOk()
        ->assertSee('Intake pipeline', false);

    $this->actingAs($admin)
        ->get(route('portal.admin.matching'))
        ->assertOk()
        ->assertSee('Matching desk', false);
});

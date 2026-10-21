<?php

use App\Comic\Access\ComicRole;
use App\Enums\UserRole;
use App\Infrastructure\InfraGuidance;
use App\Infrastructure\InfraGuidePartner;
use App\Mentorship\Models\ExpertProfile;
use App\Models\ComicInfraArea;
use App\Models\ComicTechArea;
use App\Models\User;
use App\Partnerships\PartnershipApplication;
use App\Partnerships\PartnershipStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the catalogue seeds actionable guidance for every infrastructure area', function () {
    $areas = ComicInfraArea::query()->where('is_active', true)->pluck('id');
    $guidance = InfraGuidance::query()->whereIn('comic_infra_area_id', $areas)->get();

    expect($areas)->toHaveCount(14)
        ->and($guidance)->toHaveCount(14);

    $banned = ['Canon', 'Sony', 'Yamaha', 'Shure', 'Blackmagic', 'KSh', 'USD', '$'];

    foreach ($guidance as $entry) {
        $text = json_encode([
            $entry->purpose,
            $entry->checklist,
            $entry->use_cases,
            $entry->equipment,
            $entry->skills,
            $entry->pathway,
        ]);

        expect($entry->checklist)->not->toBeEmpty()
            ->and($entry->use_cases)->not->toBeEmpty()
            ->and($entry->equipment)->not->toBeEmpty()
            ->and($entry->skills)->not->toBeEmpty()
            ->and($entry->pathway)->not->toBeEmpty()
            ->and($entry->purpose)->not->toBe('');

        foreach ($banned as $term) {
            expect($text)->not->toContain($term);
        }
    }
});

test('infrastructure gaps show the guidance on the grid, report, and recommended actions', function () {
    $church = comicChurch('Guidance Chapel');
    $owner = $church->user;
    $area = ComicInfraArea::query()->where('slug', 'website-systems')->firstOrFail();
    $purpose = InfraGuidance::query()->where('comic_infra_area_id', $area->id)->firstOrFail()->purpose;

    $this->actingAs($owner)
        ->put(route('portal.church.infrastructure.update'), [
            'ratings' => [$area->id => 'existing'],
        ])
        ->assertRedirect();

    $this->actingAs($owner)
        ->get(route('portal.church.infrastructure'))
        ->assertOk()
        ->assertDontSee($purpose);

    $this->actingAs($owner)
        ->put(route('portal.church.infrastructure.update'), [
            'ratings' => [$area->id => 'not_available'],
        ])
        ->assertRedirect();

    $this->actingAs($owner)
        ->get(route('portal.church.infrastructure'))
        ->assertOk()
        ->assertSee(__('Communication need'), false)
        ->assertSee(__('Minimum specification'), false)
        ->assertSee(__('Implementation pathway'), false)
        ->assertSee($purpose, false)
        ->assertSee(__('CoMiC does not sell or supply equipment. This guidance helps the church decide. Any partner listed is independent.'), false);

    $administrator = comicRoleUser(ComicRole::ChurchAdministrator, ['church_id' => $church->id], UserRole::Church);

    $this->actingAs($administrator)
        ->get(route('comic.church.dashboard'))
        ->assertOk()
        ->assertSee(__('Recommended actions'), false)
        ->assertSee($purpose, false)
        ->assertSee(__('CoMiC does not supply the equipment.'), false);

    $assessment = completeChurchAssessment($this, $owner, 1);

    $this->actingAs($owner)
        ->get(route('portal.church.assessments.report', $assessment))
        ->assertOk()
        ->assertSee($purpose, false)
        ->assertDontSee('CoMiC supplies the CoMiC website checklist');
});

test('technology readiness recommendations use the matching guidance', function () {
    $church = comicChurch('Signal Chapel');
    $administrator = comicRoleUser(ComicRole::ChurchAdministrator, ['church_id' => $church->id], UserRole::Church);
    $website = ComicTechArea::query()->where('slug', 'website')->firstOrFail();
    $purpose = InfraGuidance::query()->whereHas('area', fn ($query) => $query->where('slug', 'website-systems'))->firstOrFail()->purpose;

    $this->actingAs($administrator)
        ->put(route('portal.church.technology.update'), [
            'scores' => [$website->id => 1],
            'complete' => '1',
        ])
        ->assertRedirect();

    $this->actingAs($administrator)
        ->get(route('portal.church.technology'))
        ->assertOk()
        ->assertSee('Strengthen Website', false)
        ->assertSee($purpose, false)
        ->assertSee(__('Skills required'), false);
});

test('trusted partners stay hidden until an administrator approves them', function () {
    $admin = comicRoleUser(ComicRole::ComicAdministrator);
    $guidance = InfraGuidance::query()->whereHas('area', fn ($query) => $query->where('slug', 'video-production'))->firstOrFail();
    $pending = PartnershipApplication::factory()->create([
        'organization_name' => 'Pending Media Collective',
        'email' => 'pending.partner@example.com',
        'status' => PartnershipStatus::Pending,
    ]);
    $approved = PartnershipApplication::factory()->create([
        'organization_name' => 'Approved Media Collective',
        'email' => 'approved.partner@example.com',
        'status' => PartnershipStatus::Approved,
    ]);
    $expertUser = User::factory()->create([
        'name' => 'Expert Amina',
        'email' => 'expert.amina@example.com',
    ]);
    $expert = ExpertProfile::factory()->create([
        'user_id' => $expertUser->id,
        'is_approved' => true,
    ]);

    $this->actingAs($admin)
        ->post(route('portal.admin.comic.programme.guidance.partners.store', $guidance), [
            'partnership_application_id' => $pending->id,
        ])
        ->assertSessionHasErrors('partnership_application_id');

    $this->actingAs($admin)
        ->post(route('portal.admin.comic.programme.guidance.partners.store', $guidance), [
            'partnership_application_id' => $approved->id,
        ])
        ->assertRedirect();

    $this->actingAs($admin)
        ->post(route('portal.admin.comic.programme.guidance.partners.store', $guidance), [
            'expert_profile_id' => $expert->id,
        ])
        ->assertRedirect();

    $church = comicChurch('Partner Chapel');
    $area = $guidance->area;
    $this->actingAs($church->user)
        ->put(route('portal.church.infrastructure.update'), [
            'ratings' => [$area->id => 'requires_improvement'],
        ]);

    $this->actingAs($church->user)
        ->get(route('portal.church.infrastructure'))
        ->assertOk()
        ->assertDontSee('Approved Media Collective')
        ->assertDontSee('Expert Amina')
        ->assertDontSee('approved.partner@example.com');

    $links = InfraGuidePartner::query()->where('infra_guidance_id', $guidance->id)->get();
    expect($links)->toHaveCount(2);

    foreach ($links as $link) {
        $this->actingAs($admin)
            ->post(route('portal.admin.comic.programme.guidance.partners.approve', $link))
            ->assertRedirect();
    }

    $this->actingAs($church->user)
        ->get(route('portal.church.infrastructure'))
        ->assertOk()
        ->assertSee('Approved Media Collective', false)
        ->assertSee('Expert Amina', false)
        ->assertSee(__('Approved partner'), false)
        ->assertSee(__('Approved expert'), false)
        ->assertDontSee('approved.partner@example.com')
        ->assertDontSee('expert.amina@example.com');

    $approved->update(['status' => PartnershipStatus::Rejected]);

    $this->actingAs($church->user)
        ->get(route('portal.church.infrastructure'))
        ->assertOk()
        ->assertDontSee('Approved Media Collective')
        ->assertSee('Expert Amina', false);
});

test('an administrator can edit guidance without a code change', function () {
    $admin = comicRoleUser(ComicRole::ComicAdministrator);
    $guidance = InfraGuidance::query()->whereHas('area', fn ($query) => $query->where('slug', 'graphic-design'))->firstOrFail();

    $this->actingAs($admin)
        ->get(route('portal.admin.comic.programme.guidance.index'))
        ->assertOk()
        ->assertSee(__('CoMiC is not an equipment supplier'), false);

    $this->actingAs($admin)
        ->put(route('portal.admin.comic.programme.guidance.update', $guidance), [
            'purpose' => 'A consistent visual system helps people recognise church notices.',
            'checklist' => "Readable church name\nA reusable announcement layout",
            'use_cases' => 'A service slide with the sermon title',
            'equipment' => 'A layout tool the team can learn',
            'skills' => 'Keeping text short enough to read',
            'pathway' => "Agree the church name and colours\nUse the layout for a month",
            'match_slugs' => 'graphic-design, content-production',
            'is_active' => '1',
        ])
        ->assertRedirect();

    $guidance->refresh();

    expect($guidance->purpose)->toBe('A consistent visual system helps people recognise church notices.')
        ->and($guidance->checklist)->toBe(['Readable church name', 'A reusable announcement layout'])
        ->and($guidance->pathway)->toHaveCount(2)
        ->and($guidance->match_slugs)->toBe(['graphic-design', 'content-production']);
});

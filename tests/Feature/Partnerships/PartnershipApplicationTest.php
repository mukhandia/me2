<?php

use App\Comic\Access\ComicRole;
use App\Comic\Access\ComicRoleAssignment;
use App\Enums\UserRole;
use App\Models\User;
use App\Partnerships\PartnershipApplication;
use App\Partnerships\PartnershipStatus;
use App\Partnerships\PartnerType;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

test('the partner page keeps its content and links to the CoMiC application', function () {
    $this->get(route('partner'))
        ->assertOk()
        ->assertSee('Greater Impact Happens Together', false)
        ->assertSee('Who We Work With', false)
        ->assertSee(route('comic.partner', absolute: false), false);

    $this->get(route('comic.home'))
        ->assertOk()
        ->assertSee(route('comic.partner', absolute: false), false);
});

test('a guest can submit each partner type and an admin can review statuses', function () {
    $this->get(route('comic.partner'))
        ->assertOk()
        ->assertSee('Partner with CoMiC', false);

    foreach (PartnerType::cases() as $type) {
        $this->get(route('comic.partner'))->assertSee($type->label(), false);
    }

    $admin = User::factory()->admin()->create();

    $this->post(route('comic.partner.store'), [
        'organization_name' => 'Nairobi Media House',
        'contact_name' => 'Jane Achieng',
        'email' => 'jane.partner@example.com',
        'phone' => '+254700000000',
        'partner_type' => PartnerType::MediaOrganization->value,
        'website' => 'https://example.org',
        'country' => 'Kenya',
        'region' => 'Nairobi',
        'proposal' => 'We can host training documentaries.',
    ])->assertRedirect(route('comic.partner'));

    $application = PartnershipApplication::query()->where('email', 'jane.partner@example.com')->first();

    expect($application)->not->toBeNull()
        ->and($application->status)->toBe(PartnershipStatus::Pending)
        ->and($application->partner_type)->toBe(PartnerType::MediaOrganization)
        ->and($admin->fresh()->notifications()->count())->toBe(1);

    $this->actingAs($admin)
        ->get(route('comic.partnerships.index'))
        ->assertOk()
        ->assertSee('Nairobi Media House', false)
        ->assertSee('In review', false);

    $this->actingAs($admin)
        ->put(route('comic.partnerships.update', $application), ['status' => PartnershipStatus::Approved->value])
        ->assertRedirect();

    expect($application->refresh()->status)->toBe(PartnershipStatus::Approved)
        ->and($application->reviewed_by)->toBe($admin->id);

    $this->actingAs(User::factory()->sponsor()->create())
        ->get(route('comic.partnerships.index'))
        ->assertNotFound();

    $visitor = User::factory()->role(UserRole::PartnerOrganization)->create();
    ComicRoleAssignment::factory()->create([
        'user_id' => $visitor->id,
        'role' => ComicRole::PublicVisitor,
    ]);

    $this->actingAs($visitor)->get(route('comic.partnerships.index'))->assertNotFound();
});

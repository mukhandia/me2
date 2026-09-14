<?php

use App\Models\Child;
use App\Models\Donor;
use App\Models\MeIndicator;
use App\Models\Sponsor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admins can list children via ajax api', function () {
    $admin = User::factory()->admin()->create();
    Child::factory()->count(3)->create();

    $this->actingAs($admin)
        ->getJson(route('portal.admin.api.resources.index', 'children'))
        ->assertOk()
        ->assertJsonStructure([
            'data',
            'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            'links',
        ])
        ->assertJsonPath('meta.total', 3);
});

test('admins can create update and delete a programme via ajax api', function () {
    $admin = User::factory()->admin()->create();

    $create = $this->actingAs($admin)
        ->postJson(route('portal.admin.api.resources.store', 'programmes'), [
            'name' => 'Education Hub',
            'progress_percent' => 40,
        ])
        ->assertCreated()
        ->assertJsonPath('data.name', 'Education Hub');

    $id = $create->json('data.id');

    $this->actingAs($admin)
        ->putJson(route('portal.admin.api.resources.update', ['resource' => 'programmes', 'id' => $id]), [
            'name' => 'Education Hub+',
            'progress_percent' => 55,
        ])
        ->assertOk()
        ->assertJsonPath('data.progress_percent', 55);

    $this->actingAs($admin)
        ->deleteJson(route('portal.admin.api.resources.destroy', ['resource' => 'programmes', 'id' => $id]))
        ->assertOk();

    $this->assertDatabaseMissing('programmes', ['id' => $id]);
});

test('admins can manage me indicators via ajax api', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->postJson(route('portal.admin.api.resources.store', 'me-indicators'), [
            'code' => 'EDU-01',
            'name' => 'School attendance',
            'pillar' => 'Education',
            'unit' => '%',
            'baseline_value' => 60,
            'target_value' => 90,
            'current_value' => 72,
            'frequency' => 'quarterly',
            'status' => 'active',
        ])
        ->assertCreated();

    expect(MeIndicator::query()->where('code', 'EDU-01')->exists())->toBeTrue();
});

test('audit logs ajax api is read only', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->getJson(route('portal.admin.api.resources.index', 'audit-logs'))
        ->assertOk();

    $this->actingAs($admin)
        ->postJson(route('portal.admin.api.resources.store', 'audit-logs'), [
            'action' => 'noop',
        ])
        ->assertMethodNotAllowed();
});

test('admin ajax table pages render for major resources', function () {
    $admin = User::factory()->admin()->create();

    foreach (['users', 'children', 'donations', 'safeguarding', 'documents', 'audit-logs', 'school-enrollments', 'termly-evaluations'] as $resource) {
        $this->actingAs($admin)
            ->get(route('portal.admin.tables.show', $resource))
            ->assertOk()
            ->assertSee('data-ajax-table', false);
    }
});

test('admin ajax table field config includes visible labels for modal forms', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('portal.admin.tables.show', 'children'))
        ->assertOk()
        ->assertSee('"label":"First name"', false)
        ->assertSee('"label":"Linked beneficiary user"', false)
        ->assertSee('"type":"relation"', false);
});

test('education support admin form renders visible field labels', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('portal.admin.education'))
        ->assertOk()
        ->assertSee('School name', false)
        ->assertSee('Enrollment status', false)
        ->assertSee('Placement notes', false)
        ->assertSee('Enrollment date', false)
        ->assertSee('Academic monitoring %', false)
        ->assertSee('for="create-school_name"', false)
        ->assertSee('for="create-placement_notes"', false)
        ->assertSee('for="create-academic_monitoring_percent"', false);
});

test('sponsors receive 404 for admin ajax api', function () {
    $sponsor = User::factory()->sponsor()->create();

    $this->actingAs($sponsor)
        ->getJson(route('portal.admin.api.resources.index', 'children'))
        ->assertNotFound();

    $this->actingAs($sponsor)
        ->postJson(route('portal.admin.api.resources.store', 'programmes'), [
            'name' => 'Denied',
            'progress_percent' => 10,
        ])
        ->assertNotFound();
});

test('guests receive 404 for admin ajax table pages', function () {
    $this->get(route('portal.admin.tables.show', 'children'))
        ->assertNotFound();
});

test('admins cannot delete their own user via ajax api', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->deleteJson(route('portal.admin.api.resources.destroy', [
            'resource' => 'users',
            'id' => $admin->id,
        ]))
        ->assertStatus(422)
        ->assertJsonPath('message', 'You cannot delete your own account.');
});

test('sponsor profile create rejects wrong role user', function () {
    $admin = User::factory()->admin()->create();
    $donor = User::factory()->donor()->create();

    $this->actingAs($admin)
        ->postJson(route('portal.admin.api.resources.store', 'sponsors'), [
            'user_id' => $donor->id,
            'organization' => 'Wrong role org',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['user_id']);
});

test('sponsor profile create accepts eligible sponsor user', function () {
    $admin = User::factory()->admin()->create();
    $sponsor = User::factory()->sponsor()->create();

    $this->actingAs($admin)
        ->postJson(route('portal.admin.api.resources.store', 'sponsors'), [
            'user_id' => $sponsor->id,
            'organization' => 'Hope Partners',
            'country' => 'Kenya',
        ])
        ->assertCreated()
        ->assertJsonPath('data.user_id', $sponsor->id)
        ->assertJsonPath('data.organization', 'Hope Partners');

    $this->assertDatabaseHas('sponsors', [
        'user_id' => $sponsor->id,
        'organization' => 'Hope Partners',
    ]);
});

test('profile user_id cannot be cross linked to another profile type', function () {
    $admin = User::factory()->admin()->create();
    $sponsor = User::factory()->sponsor()->create();

    // Simulate a corrupted / legacy row linking this sponsor user to a donor profile.
    Donor::query()->create([
        'user_id' => $sponsor->id,
        'organization' => 'Legacy mismatch',
    ]);

    $this->actingAs($admin)
        ->postJson(route('portal.admin.api.resources.store', 'sponsors'), [
            'user_id' => $sponsor->id,
            'organization' => 'Should fail',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['user_id']);
});

test('duplicate sponsor profile for same user is rejected', function () {
    $admin = User::factory()->admin()->create();
    $sponsor = User::factory()->sponsor()->create();

    Sponsor::query()->create([
        'user_id' => $sponsor->id,
        'organization' => 'First',
    ]);

    $this->actingAs($admin)
        ->postJson(route('portal.admin.api.resources.store', 'sponsors'), [
            'user_id' => $sponsor->id,
            'organization' => 'Second',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['user_id']);
});

test('admin options users endpoint filters by role and auth', function () {
    $admin = User::factory()->admin()->create();
    $sponsor = User::factory()->sponsor()->create(['name' => 'Eligible Sponsor']);
    User::factory()->donor()->create(['name' => 'Other Donor']);

    $this->actingAs($admin)
        ->getJson(route('portal.admin.api.options.users', [
            'role' => 'sponsor',
            'unassigned' => 'sponsors',
            'q' => 'Eligible',
        ]))
        ->assertOk()
        ->assertJsonPath('data.0.id', $sponsor->id)
        ->assertJsonFragment(['email' => $sponsor->email]);

    $guest = User::factory()->sponsor()->create();
    $this->actingAs($guest)
        ->getJson(route('portal.admin.api.options.users', ['role' => 'sponsor']))
        ->assertNotFound();

    $this->getJson(route('portal.admin.api.options.children'))
        ->assertNotFound();
});

test('donor options only return unassigned donor-role users', function () {
    $admin = User::factory()->admin()->create();
    $availableDonor = User::factory()->donor()->create(['name' => 'Available Donor', 'email' => 'available-donor@example.com']);
    $assignedDonor = User::factory()->donor()->create(['name' => 'Assigned Donor']);
    $sponsor = User::factory()->sponsor()->create(['name' => 'Sponsor User']);
    $otherAdmin = User::factory()->admin()->create(['name' => 'Other Admin']);

    Donor::query()->create([
        'user_id' => $assignedDonor->id,
        'organization' => 'Already linked',
    ]);

    $response = $this->actingAs($admin)
        ->getJson(route('portal.admin.api.options.users', [
            'role' => 'donor',
            'unassigned' => 'donors',
        ]))
        ->assertOk()
        ->assertJsonPath('meta.empty_message', 'No available donors');

    $ids = collect($response->json('data'))->pluck('id')->all();

    expect($ids)->toContain($availableDonor->id)
        ->and($ids)->not->toContain($assignedDonor->id)
        ->and($ids)->not->toContain($sponsor->id)
        ->and($ids)->not->toContain($otherAdmin->id)
        ->and($ids)->not->toContain($admin->id);

    $response->assertJsonFragment([
        'id' => $availableDonor->id,
        'label' => 'Available Donor <available-donor@example.com> · Donor',
    ]);
});

test('donor options include currently selected user when editing', function () {
    $admin = User::factory()->admin()->create();
    $linkedDonor = User::factory()->donor()->create(['name' => 'Linked Donor']);

    $profile = Donor::query()->create([
        'user_id' => $linkedDonor->id,
        'organization' => 'Current profile',
    ]);

    $this->actingAs($admin)
        ->getJson(route('portal.admin.api.options.users', [
            'role' => 'donor',
            'unassigned' => 'donors',
            'include' => $linkedDonor->id,
        ]))
        ->assertOk()
        ->assertJsonFragment(['id' => $linkedDonor->id]);

    expect($profile->id)->toBeInt();
});

test('donation giver options only return donor or sponsor users', function () {
    $admin = User::factory()->admin()->create();
    $donor = User::factory()->donor()->create(['name' => 'Donation Donor']);
    $sponsor = User::factory()->sponsor()->create(['name' => 'Donation Sponsor']);
    $beneficiary = User::factory()->beneficiary()->create(['name' => 'Beneficiary User']);

    $response = $this->actingAs($admin)
        ->getJson(route('portal.admin.api.options.users', [
            'role' => 'donor,sponsor',
        ]))
        ->assertOk();

    $ids = collect($response->json('data'))->pluck('id')->all();

    expect($ids)->toContain($donor->id)
        ->and($ids)->toContain($sponsor->id)
        ->and($ids)->not->toContain($admin->id)
        ->and($ids)->not->toContain($beneficiary->id);
});

test('donor profile create rejects wrong role user', function () {
    $admin = User::factory()->admin()->create();
    $sponsor = User::factory()->sponsor()->create();

    $this->actingAs($admin)
        ->postJson(route('portal.admin.api.resources.store', 'donors'), [
            'user_id' => $sponsor->id,
            'organization' => 'Wrong role org',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['user_id'])
        ->assertJsonPath('errors.user_id.0', 'The selected user must have the Donor role.');
});

test('donor profile create accepts eligible donor user', function () {
    $admin = User::factory()->admin()->create();
    $donor = User::factory()->donor()->create();

    $this->actingAs($admin)
        ->postJson(route('portal.admin.api.resources.store', 'donors'), [
            'user_id' => $donor->id,
            'organization' => 'Hope Givers',
            'country' => 'Kenya',
        ])
        ->assertCreated()
        ->assertJsonPath('data.user_id', $donor->id)
        ->assertJsonPath('data.organization', 'Hope Givers');

    $this->assertDatabaseHas('donors', [
        'user_id' => $donor->id,
        'organization' => 'Hope Givers',
    ]);
});

test('donor table page exposes donor-only relation params', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('portal.admin.tables.show', 'donors'))
        ->assertOk()
        ->assertSee('"type":"relation"', false)
        ->assertSee('"role":"donor"', false)
        ->assertSee('"unassigned":"donors"', false)
        ->assertSee('Linked donor user', false)
        ->assertSee('api\/options\/users', false);
});

test('donations table page exposes donor and sponsor relation params', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('portal.admin.tables.show', 'donations'))
        ->assertOk()
        ->assertSee('"role":"donor,sponsor"', false);
});

test('admin options children endpoint returns labelled children', function () {
    $admin = User::factory()->admin()->create();
    $child = Child::factory()->create(['first_name' => 'Amina', 'last_name' => 'Otieno']);

    $this->actingAs($admin)
        ->getJson(route('portal.admin.api.options.children', ['q' => 'Amina']))
        ->assertOk()
        ->assertJsonPath('data.0.id', $child->id)
        ->assertJsonFragment(['id' => $child->id]);
});

test('admin table page exposes relation field config without raw user id labels', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('portal.admin.tables.show', 'sponsors'))
        ->assertOk()
        ->assertSee('"type":"relation"', false)
        ->assertSee('optionsEndpoint', false)
        ->assertSee('api\/options\/users', false)
        ->assertDontSee('"label":"User ID"', false);
});

test('donation create rejects admin user as giver', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->postJson(route('portal.admin.api.resources.store', 'donations'), [
            'user_id' => $admin->id,
            'amount' => 1000,
            'fund' => 'General',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['user_id']);
});

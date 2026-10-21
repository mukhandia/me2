<?php

use App\Enums\UserRole;
use App\Models\Church;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function churchRegistrationPayload(array $overrides = []): array
{
    $channels = collect(Church::COMMUNICATION_CHANNEL_KEYS)
        ->mapWithKeys(fn (string $key) => [$key => false])
        ->all();

    $channels['website'] = true;
    $channels['whatsapp'] = true;

    return array_merge([
        'name' => 'Light House Chapel',
        'denomination' => 'Pentecostal',
        'country' => 'Kenya',
        'county' => 'Nairobi',
        'region' => 'Nairobi Metro',
        'town' => 'Nairobi',
        'location' => 'Ngong Road',
        'website' => 'https://example.com/lighthouse',
        'email' => 'lighthouse.comic@example.com',
        'phone' => '+254711223344',
        'congregations_count' => 2,
        'membership_approx' => 320,
        'contact_person' => 'Jane Achieng',
        'senior_pastor' => 'Rev. Samuel Otieno',
        'senior_pastor_contact' => '+254711223345',
        'communication_lead' => 'Mercy Wanjiru',
        'communication_lead_contact' => '+254711223346',
        'communication_team_size' => 5,
        'communication_channels' => $channels,
        'password' => 'password',
        'password_confirmation' => 'password',
        'privacy_consent' => '1',
        'data_processing_consent' => '1',
    ], $overrides);
}

test('guests can view the church registration form', function () {
    $this->get(route('register.church'))
        ->assertOk()
        ->assertSee('Register Your Church', false)
        ->assertSee('Church information', false)
        ->assertSee('Leadership information', false)
        ->assertSee('Communication information', false);
});

test('guests can register a church and receive a CoMiC profile', function () {
    $this->post(route('register.church.store'), churchRegistrationPayload())
        ->assertRedirect(route('portal.church'));

    $user = User::query()->where('email', 'lighthouse.comic@example.com')->first();

    expect($user)->not->toBeNull()
        ->and($user->role)->toBe(UserRole::Church)
        ->and($user->name)->toBe('Jane Achieng');

    $this->assertAuthenticatedAs($user);

    $church = $user->churchProfile;

    expect($church)->not->toBeNull()
        ->and($church->name)->toBe('Light House Chapel')
        ->and($church->county)->toBe('Nairobi')
        ->and($church->registered_at)->not->toBeNull()
        ->and($church->communicationChannelChecklist()['website'])->toBeTrue()
        ->and($church->communicationChannelChecklist()['facebook'])->toBeFalse();
});

test('church registration validates required fields', function () {
    $this->from(route('register.church'))
        ->post(route('register.church.store'), [])
        ->assertRedirect(route('register.church'))
        ->assertSessionHasErrors([
            'name',
            'denomination',
            'country',
            'county',
            'email',
            'password',
            'contact_person',
        ]);

    $this->assertGuest();
    expect(Church::query()->count())->toBe(0);
});

test('church registration rejects duplicate emails', function () {
    User::factory()->church()->create([
        'email' => 'taken@example.com',
    ]);

    $this->from(route('register.church'))
        ->post(route('register.church.store'), churchRegistrationPayload([
            'email' => 'taken@example.com',
        ]))
        ->assertRedirect(route('register.church'))
        ->assertSessionHasErrors('email');
});

test('guests and non-church users cannot access the church portal', function () {
    $this->get(route('portal.church'))->assertNotFound();
    $this->get(route('portal.church.profile'))->assertNotFound();
    $this->get(route('portal.church.profile.edit'))->assertNotFound();

    $sponsor = User::factory()->sponsor()->create();

    $this->actingAs($sponsor)->get(route('portal.church'))->assertNotFound();
    $this->actingAs($sponsor)->get(route('portal.church.profile'))->assertNotFound();
});

test('church users can view their CoMiC profile', function () {
    $user = User::factory()->church()->create([
        'name' => 'Grace Chapel Contact',
        'email' => 'grace.portal@example.com',
    ]);

    $church = Church::factory()->create([
        'user_id' => $user->id,
        'name' => 'Grace Chapel Nairobi',
        'email' => 'grace.portal@example.com',
        'contact_person' => 'Grace Chapel Contact',
        'communication_lead' => 'Peter Otieno',
    ]);

    $this->actingAs($user)
        ->get(route('portal.church'))
        ->assertOk()
        ->assertSee('Grace Chapel Nairobi', false)
        ->assertSee('View CoMiC Profile', false)
        ->assertSee('CoMiC Profile', false)
        ->assertSee('Church Dashboard', false)
        ->assertSee(route('portal.church.assessments.index', absolute: false), false)
        ->assertSee(route('portal.church.passport', absolute: false), false);

    $this->actingAs($user)
        ->get(route('portal.church.dashboard'))
        ->assertRedirect(route('portal.church'));

    $this->actingAs($user)
        ->get(route('portal.church.profile'))
        ->assertOk()
        ->assertSee('Church CoMiC Profile', false)
        ->assertSee('Grace Chapel Nairobi', false)
        ->assertSee('Peter Otieno', false)
        ->assertSee('Edit profile', false)
        ->assertSee($church->senior_pastor, false);
});

test('church users can update their CoMiC profile', function () {
    $user = User::factory()->church()->create([
        'name' => 'Original Contact',
        'email' => 'original.church@example.com',
    ]);

    Church::factory()->create([
        'user_id' => $user->id,
        'name' => 'Original Chapel',
        'email' => 'original.church@example.com',
        'contact_person' => 'Original Contact',
        'membership_approx' => 100,
        'communication_channels' => collect(Church::COMMUNICATION_CHANNEL_KEYS)
            ->mapWithKeys(fn (string $key) => [$key => false])
            ->all(),
    ]);

    $payload = churchRegistrationPayload([
        'name' => 'Updated Chapel',
        'email' => 'updated.church@example.com',
        'contact_person' => 'Updated Contact',
        'membership_approx' => 550,
        'communication_channels' => collect(Church::COMMUNICATION_CHANNEL_KEYS)
            ->mapWithKeys(fn (string $key) => [$key => $key === 'youtube'])
            ->all(),
    ]);
    unset($payload['password'], $payload['password_confirmation']);

    $this->actingAs($user)
        ->put(route('portal.church.profile.update'), $payload)
        ->assertRedirect(route('portal.church.profile'))
        ->assertSessionHas('status');

    $user->refresh();
    $church = $user->churchProfile()->first();

    expect($user->name)->toBe('Updated Contact')
        ->and($user->email)->toBe('updated.church@example.com')
        ->and($church->name)->toBe('Updated Chapel')
        ->and($church->membership_approx)->toBe(550)
        ->and($church->communicationChannelChecklist()['youtube'])->toBeTrue()
        ->and($church->communicationChannelChecklist()['website'])->toBeFalse();
});

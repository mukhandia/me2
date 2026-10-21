<?php

use App\Comic\Access\ComicRole;
use App\Comic\ComicAssessmentPublisher;
use App\Communication\Permissions;
use App\Models\AuditLog;
use App\Models\Church;
use App\Models\ComicAssessment;
use App\Models\Crisis\CrisisEmergencyContact;
use App\Models\DataConsent;
use App\Models\DataSubjectRequest;
use App\Models\Document;
use App\Models\LegalDocument;
use App\Models\User;
use App\Security\Totp;
use App\Security\TwoFactorAuthentication;
use App\Toolkit\Models\ToolkitItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\Support\CommunicationWorld;

uses(RefreshDatabase::class);

test('registration stores privacy and data processing consent with version and time', function () {
    $channels = collect(Church::COMMUNICATION_CHANNEL_KEYS)
        ->mapWithKeys(fn (string $key) => [$key => false])
        ->all();
    $channels['website'] = true;

    $payload = [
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
    ];

    $this->post(route('register.church.store'), $payload)
        ->assertRedirect(route('portal.church'));

    $user = User::query()->where('email', 'lighthouse.comic@example.com')->firstOrFail();
    $version = LegalDocument::findBySlug(LegalDocument::PRIVACY)->version;

    $userConsents = DataConsent::query()->whereMorphedTo('consentable', $user)->get();
    $churchConsents = DataConsent::query()->whereMorphedTo('consentable', $user->churchProfile)->get();

    expect($userConsents)->toHaveCount(2)
        ->and($userConsents->pluck('purpose')->sort()->values()->all())->toBe(['data_processing', 'privacy'])
        ->and($userConsents->every(fn (DataConsent $consent) => $consent->version === $version && $consent->accepted_at !== null))->toBeTrue()
        ->and($churchConsents)->toHaveCount(2);

    auth()->logout();

    $this->from(route('register.church'))
        ->post(route('register.church.store'), [
            ...$payload,
            'email' => 'missing-consent@example.com',
            'privacy_consent' => null,
            'data_processing_consent' => null,
        ])
        ->assertSessionHasErrors(['privacy_consent', 'data_processing_consent']);
});

test('public policies are readable and administrators can edit them', function () {
    $this->get(route('legal.privacy'))
        ->assertOk()
        ->assertSee('Pending legal review', false)
        ->assertSee('Data Protection Act, 2019', false);

    $this->get(route('legal.retention'))
        ->assertOk()
        ->assertSee('Data Retention Policy', false);

    $sponsor = User::factory()->sponsor()->create();
    $this->actingAs($sponsor)->get(route('admin.legal.edit', 'privacy-policy'))->assertNotFound();

    $admin = User::factory()->admin()->create();
    $this->actingAs($admin)
        ->put(route('admin.legal.update', 'privacy-policy'), [
            'title' => 'Privacy Policy',
            'version' => '2026-10-22',
            'body' => 'Updated draft still **pending counsel**.',
            'pending_legal_review' => '1',
        ])
        ->assertRedirect(route('legal.show', 'privacy-policy'));

    expect(LegalDocument::findBySlug('privacy-policy')->version)->toBe('2026-10-22');
});

test('a person can request an export and an administrator prepares a private download', function () {
    Storage::fake('private');
    $person = User::factory()->create(['name' => 'Achieng Data', 'email' => 'achieng.data@example.com']);
    $admin = User::factory()->admin()->create();
    $other = User::factory()->create();

    $this->actingAs($person)
        ->post(route('account.privacy.requests.store'), [
            'type' => 'export',
            'note' => 'Please send my file.',
        ])
        ->assertRedirect();

    $request = DataSubjectRequest::query()->firstOrFail();

    $this->actingAs($admin)
        ->post(route('admin.data-requests.export', $request))
        ->assertRedirect();

    $request->refresh();
    expect($request->status)->toBe('completed')
        ->and($request->export_path)->not->toBeNull();

    $this->actingAs($other)
        ->get(route('account.privacy.requests.download', $request))
        ->assertNotFound();

    expect(Storage::disk('private')->get($request->export_path))->toContain('achieng.data@example.com');

    $this->actingAs($person)
        ->get(route('account.privacy.requests.download', $request))
        ->assertOk()
        ->assertHeader('x-content-type-options', 'nosniff');

    $this->actingAs($person)
        ->post(route('account.privacy.requests.store'), ['type' => 'deletion'])
        ->assertRedirect();

    $deletion = DataSubjectRequest::query()->where('type', 'deletion')->firstOrFail();

    $this->actingAs($admin)
        ->post(route('admin.data-requests.delete', $deletion))
        ->assertRedirect();

    expect($person->fresh()->email)->toBe('deleted-'.$person->id.'@anonymized.invalid')
        ->and($person->fresh()->name)->toBe('Deleted user')
        ->and(AuditLog::query()->where('event', 'comic.data.deleted')->exists())->toBeTrue();
});

test('sensitive comic actions are written to the audit log', function () {
    $admin = User::factory()->admin()->create();
    $target = User::factory()->create();

    $this->actingAs($admin)
        ->post(route('comic.roles.store'), [
            'user_id' => $target->id,
            'role' => ComicRole::Participant->value,
        ])
        ->assertRedirect();

    expect(AuditLog::query()->where('event', 'comic.role.assigned')->exists())->toBeTrue();

    [, $church] = CommunicationWorld::church('Audit Chapel');
    $crisisUser = User::factory()->church()->create();
    CommunicationWorld::grant($crisisUser, $church, Permissions::crisis());

    $this->actingAs($crisisUser)->get(route('crisis.index'))->assertOk();
    expect(AuditLog::query()->where('event', 'comic.crisis.accessed')->exists())->toBeTrue();

    $owner = User::factory()->church()->create();
    $profile = Church::query()->create([
        'user_id' => $owner->id,
        'name' => 'Published Chapel',
        'status' => 'active',
    ]);
    $assessment = ComicAssessment::query()->create([
        'church_id' => $profile->id,
        'user_id' => $owner->id,
        'status' => 'draft',
    ]);

    app(ComicAssessmentPublisher::class)->publish($assessment, [
        'overall' => 3,
        'levels' => [],
    ]);

    expect(AuditLog::query()->where('event', 'comic.assessment.published')->exists())->toBeTrue();

    $reporter = User::factory()->create();
    $reporter->comicRoleAssignments()->create(['role' => ComicRole::ComicAdministrator]);
    $this->actingAs($reporter)->get(route('comic.reports.csv', 'national'))->assertOk();
    expect(AuditLog::query()->where('event', 'comic.report.exported')->exists())->toBeTrue();
});

test('emergency contact phone numbers are encrypted at rest', function () {
    $contact = CrisisEmergencyContact::query()->create([
        'name' => 'Night lead',
        'role' => 'Spokesperson',
        'phone' => '+254700111222',
        'priority' => 1,
    ]);

    expect($contact->fresh()->phone)->toBe('+254700111222')
        ->and(DB::table('crisis_emergency_contacts')->where('id', $contact->id)->value('phone'))->not->toBe('+254700111222');
});

test('login attempts are rate limited and two-factor can be required by role', function () {
    config([
        'comic-security.login.max_attempts' => 2,
        'comic-security.login.decay_seconds' => 60,
    ]);

    User::factory()->create([
        'email' => 'limited@example.com',
        'password' => Hash::make('password'),
    ]);

    $this->post(route('login.store'), ['email' => 'limited@example.com', 'password' => 'nope']);
    $this->post(route('login.store'), ['email' => 'limited@example.com', 'password' => 'nope']);
    $this->post(route('login.store'), ['email' => 'limited@example.com', 'password' => 'nope'])
        ->assertSessionHasErrors('email');

    $user = User::factory()->create([
        'email' => 'otp@example.com',
        'password' => Hash::make('password'),
    ]);
    $twoFactor = app(TwoFactorAuthentication::class);
    $secret = $twoFactor->begin($user);
    $twoFactor->confirm($user, app(Totp::class)->code($secret));

    $this->post(route('login.store'), [
        'email' => 'otp@example.com',
        'password' => 'password',
    ])->assertRedirect(route('two-factor.challenge'));

    $this->assertGuest();

    $this->post(route('two-factor.verify'), [
        'code' => app(Totp::class)->code($user->fresh()->two_factor_secret),
    ])->assertRedirect();

    $this->assertAuthenticatedAs($user);

    auth()->logout();

    config(['comic-security.two_factor.required_comic_roles' => [ComicRole::ComicAdministrator->value]]);
    $administrator = User::factory()->create();
    $administrator->comicRoleAssignments()->create(['role' => ComicRole::ComicAdministrator]);

    $this->actingAs($administrator)
        ->get(route('comic.workspace'))
        ->assertRedirect(route('account.security'));

    $this->actingAs($administrator)
        ->get(route('account.security'))
        ->assertOk()
        ->assertSee('Account security', false);
});

test('file downloads reject unsafe paths and check permission', function () {
    $admin = User::factory()->admin()->create();
    $document = Document::query()->create([
        'uploaded_by' => $admin->id,
        'disk' => 'private',
        'path' => '../.env',
        'original_name' => 'env',
        'mime_type' => 'text/plain',
        'size' => 4,
        'category' => 'safeguarding',
        'visibility' => 'private',
    ]);

    $this->actingAs($admin)
        ->get(route('portal.documents.download', $document))
        ->assertNotFound();

    Storage::fake('local');
    Storage::disk('local')->put('toolkit/policy.txt', 'church media policy');
    $item = ToolkitItem::query()->create([
        'name' => 'Secure policy',
        'slug' => 'secure-policy',
        'delivery' => 'download',
        'file_path' => 'toolkit/policy.txt',
        'is_active' => true,
    ]);

    $this->actingAs(User::factory()->donor()->create())
        ->get(route('toolkit.download', $item))
        ->assertNotFound();

    $this->actingAs(User::factory()->church()->create())
        ->get(route('toolkit.download', $item))
        ->assertOk()
        ->assertHeader('x-content-type-options', 'nosniff');
});

test('low data mode and language follow the session and the user', function () {
    $this->get(route('comic.home'))
        ->assertOk()
        ->assertSee('width=device-width', false)
        ->assertSee('loading="lazy"', false)
        ->assertSee('srcset=', false);

    $this->get(route('register.church'))
        ->assertOk()
        ->assertSee('name="privacy_consent"', false)
        ->assertSee('min-h-12', false);

    $this->get(route('learning.verify'))
        ->assertOk()
        ->assertSee('min-h-12 w-full', false);

    $this->post(route('preferences.low-data'), ['enabled' => '1'])
        ->assertRedirect();

    $this->get(route('comic.home'))
        ->assertOk()
        ->assertSee('class="low-data"', false);

    $user = User::factory()->create();
    $this->actingAs($user)
        ->post(route('preferences.locale'), ['locale' => 'sw'])
        ->assertRedirect();

    expect($user->fresh()->locale)->toBe('sw');

    $this->actingAs($user)
        ->get(route('learning.verify'))
        ->assertOk()
        ->assertSee('lang="sw"', false)
        ->assertSee('Thibitisha cheti', false);
});

test('database backups are scheduled onto a private disk', function () {
    expect(config('backup.backup.destination.disks'))->toBe(['backups'])
        ->and(config('filesystems.disks.backups.serve'))->toBeFalse()
        ->and(config('backup.backup.source.databases'))->not->toBeEmpty();

    $this->artisan('schedule:list')
        ->assertOk()
        ->expectsOutputToContain('backup:run');
});

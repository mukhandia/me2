<?php

use App\Enums\UserRole;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

/**
 * @return array<string, array{0: UserRole, 1: string}>
 */
function roleHomes(): array
{
    return [
        'admin' => [UserRole::Admin, 'portal.admin'],
        'case_worker' => [UserRole::CaseWorker, 'portal.admin.education'],
        'sponsor' => [UserRole::Sponsor, 'portal.sponsor'],
        'donor' => [UserRole::Donor, 'portal.donor'],
        'beneficiary' => [UserRole::Beneficiary, 'portal.beneficiary'],
        'youth_participant' => [UserRole::YouthParticipant, 'portal.youth'],
        'church' => [UserRole::Church, 'portal.church'],
        'partner_organization' => [UserRole::PartnerOrganization, 'portal.partner'],
    ];
}

test('each role can sign in and reach only their home', function () {
    foreach (roleHomes() as $label => [$role, $homeRoute]) {
        $user = User::factory()->role($role)->create([
            'email' => "{$label}@example.com",
            'password' => 'password',
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route($homeRoute));

        $this->actingAs($user)
            ->get(route($homeRoute))
            ->assertOk();

        foreach (roleHomes() as $otherLabel => [$otherRole, $otherHome]) {
            if ($otherHome === $homeRoute) {
                continue;
            }

            // Admins also use case-worker education routes; skip that shared home.
            if ($role === UserRole::Admin && $otherHome === 'portal.admin.education') {
                continue;
            }

            $this->actingAs($user)
                ->get(route($otherHome))
                ->assertNotFound();
        }

        $this->post(route('logout'));
    }
});

test('sponsors cannot access admin routes and admins cannot access sponsor routes', function () {
    $admin = User::factory()->admin()->create();
    $sponsor = User::factory()->sponsor()->create();

    $this->actingAs($sponsor)->get(route('portal.admin'))->assertNotFound();
    $this->actingAs($admin)->get(route('portal.sponsor'))->assertNotFound();
});

test('guests still receive not found for all role homes', function () {
    foreach (roleHomes() as [, $homeRoute]) {
        $this->get(route($homeRoute))->assertNotFound();
    }
});

test('sensitive documents are only downloadable through authorized routes', function () {
    Storage::fake('private');

    $admin = User::factory()->admin()->create();
    $outsider = User::factory()->donor()->create();

    Storage::disk('private')->put('safeguarding/case-notes.txt', 'confidential');

    $document = Document::query()->create([
        'uploaded_by' => $admin->id,
        'disk' => 'private',
        'path' => 'safeguarding/case-notes.txt',
        'original_name' => 'case-notes.txt',
        'mime_type' => 'text/plain',
        'size' => 12,
        'category' => 'safeguarding',
        'visibility' => 'private',
    ]);

    $this->get(route('portal.documents.download', $document))->assertNotFound();

    $this->actingAs($outsider)
        ->get(route('portal.documents.download', $document))
        ->assertForbidden();

    $this->actingAs($admin)
        ->get(route('portal.documents.download', $document))
        ->assertOk();
});

test('admin reports stub is available to administrators only', function () {
    $admin = User::factory()->admin()->create();
    $donor = User::factory()->donor()->create();

    $this->actingAs($admin)
        ->get(route('portal.admin.reports'))
        ->assertOk()
        ->assertSee('Reporting engine');

    $this->actingAs($donor)
        ->get(route('portal.admin.reports'))
        ->assertNotFound();
});

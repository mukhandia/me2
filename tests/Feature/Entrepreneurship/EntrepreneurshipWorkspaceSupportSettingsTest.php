<?php

use App\Entrepreneurship\Enums\ApplicationStage;
use App\Entrepreneurship\Enums\ApplicationStatus;
use App\Entrepreneurship\Models\EntrepreneurshipApplication;
use App\Entrepreneurship\Models\EntrepreneurshipApplicationSetting;
use App\Entrepreneurship\Models\EntrepreneurshipSupportRecord;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function makeWorkspaceEntrepreneurshipApplication(User $owner, array $overrides = []): EntrepreneurshipApplication
{
    return EntrepreneurshipApplication::query()->create(array_merge([
        'reference' => 'ENT-TEST-'.uniqid(),
        'user_id' => $owner->id,
        'status' => ApplicationStatus::Submitted,
        'stage' => ApplicationStage::Completeness,
        'full_name' => $owner->name,
        'telephone' => '+254700000099',
        'email' => $owner->email,
        'country' => 'Kenya',
        'county_region' => 'Nairobi',
        'town_community' => 'Westlands',
        'skills_experience' => 'Retail experience',
        'motivation_readiness' => 'Committed to learning',
        'problem_need' => 'Local market gap',
        'proposed_solution' => 'Community kiosk',
        'target_customers' => 'Nearby households',
        'current_stage' => 'idea',
        'support_types' => ['business_planning'],
        'support_justification' => 'Need planning support',
        'privacy_accepted_at' => now(),
        'declaration_accepted_at' => now(),
        'submitted_at' => now(),
    ], $overrides));
}

test('application owner can view workspace submission', function () {
    $owner = User::factory()->create();
    $application = makeWorkspaceEntrepreneurshipApplication($owner);

    $this->actingAs($owner)
        ->get(route('entrepreneurship.workspace.show', $application))
        ->assertOk()
        ->assertSee($application->reference)
        ->assertSee(ucwords(str_replace('_', ' ', $application->status->value)))
        ->assertDontSee('internal_decision_notes');
});

test('other authenticated users cannot view another entrepreneurs workspace submission', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $application = makeWorkspaceEntrepreneurshipApplication($owner);

    $this->actingAs($other)
        ->get(route('entrepreneurship.workspace.show', $application))
        ->assertNotFound();
});

test('admin can save a support record for an application', function () {
    Storage::fake('local');
    $admin = User::factory()->admin()->create();
    $owner = User::factory()->create();
    $application = makeWorkspaceEntrepreneurshipApplication($owner, [
        'status' => ApplicationStatus::Approved,
        'stage' => ApplicationStage::Edp,
    ]);

    $this->actingAs($admin)
        ->put(route('portal.admin.entrepreneurship.applications.support.update', $application), [
            'support_types' => ['equipment', 'business_planning'],
            'amount' => '12500.50',
            'currency' => 'KES',
            'disbursement_method' => 'bank transfer',
            'disbursement_schedule' => 'two tranches',
            'conditions' => 'Equipment for approved EDP activities only.',
            'milestones' => "Register business\nOpen trading account",
            'repayment_status' => null,
            'status' => 'active',
            'change_note' => 'Initial support commitment',
            'agreement' => UploadedFile::fake()->create('agreement.pdf', 120, 'application/pdf'),
        ])
        ->assertRedirect(route('portal.admin.entrepreneurship.applications.support', $application));

    $record = EntrepreneurshipSupportRecord::query()->where('application_id', $application->id)->first();

    expect($record)->not->toBeNull()
        ->and($record->support_types)->toBe(['equipment', 'business_planning'])
        ->and((string) $record->amount)->toBe('12500.50')
        ->and($record->currency)->toBe('KES')
        ->and($record->disbursement)->toMatchArray([
            'method' => 'bank transfer',
            'schedule' => 'two tranches',
        ])
        ->and($record->repayment_status)->toBeNull()
        ->and($record->status)->toBe('active')
        ->and($record->agreement_path)->not->toBeNull()
        ->and($record->change_log)->toBeArray()
        ->and($record->change_log)->not->toBeEmpty();

    Storage::disk('local')->assertExists($record->agreement_path);
});

test('settings update enables amount field validation on the public application form', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->put(route('portal.admin.entrepreneurship.settings.update'), [
            'mandatory_fields' => [
                'full_name',
                'telephone',
                'email',
                'country',
                'county_region',
                'town_community',
                'skills_experience',
                'motivation_readiness',
                'problem_need',
                'proposed_solution',
                'target_customers',
                'current_stage',
                'support_types',
                'support_justification',
            ],
            'support_type_options' => "funding\nequipment\nbusiness_planning",
            'amount_field_enabled' => '1',
            'max_attachments' => 3,
            'max_attachment_kb' => 5120,
            'allowed_mimes' => 'pdf, jpg, jpeg, png',
            'privacy_notice' => 'Updated privacy notice for testing.',
            'retention_days' => 365,
            'edit_window_hours' => 48,
        ])
        ->assertRedirect(route('portal.admin.entrepreneurship.settings'));

    $settings = EntrepreneurshipApplicationSetting::current();
    expect($settings['amount_field_enabled'])->toBeTrue()
        ->and($settings['edit_window_hours'])->toBe(48)
        ->and($settings['privacy_notice'])->toBe('Updated privacy notice for testing.');

    $this->get(route('entrepreneurship.apply'))
        ->assertOk()
        ->assertSee('Amount requested');

    $this->post(route('entrepreneurship.apply.store'), [
        'full_name' => 'Amina Otieno',
        'telephone' => '+254700000001',
        'email' => 'amina@example.com',
        'country' => 'Kenya',
        'county_region' => 'Nairobi',
        'town_community' => 'Kibera',
        'skills_experience' => 'Retail training.',
        'motivation_readiness' => 'Ready to learn.',
        'problem_need' => 'Need',
        'proposed_solution' => 'Solution',
        'target_customers' => 'Customers',
        'current_stage' => 'idea',
        'support_types' => ['funding'],
        'support_justification' => 'Need start-up support.',
        'amount_requested' => '5000',
        'privacy_accepted' => '1',
        'declaration_accepted' => '1',
    ])->assertRedirect();

    expect(EntrepreneurshipApplication::query()->where('email', 'amina@example.com')->exists())->toBeTrue()
        ->and((string) EntrepreneurshipApplication::query()->where('email', 'amina@example.com')->value('amount_requested'))
        ->toBe('5000.00');
});

test('public entrepreneurship page does not show funding amounts from support records', function () {
    $owner = User::factory()->create();
    $application = makeWorkspaceEntrepreneurshipApplication($owner, [
        'status' => ApplicationStatus::Approved,
    ]);

    EntrepreneurshipSupportRecord::query()->create([
        'application_id' => $application->id,
        'support_types' => ['funding'],
        'amount' => '987654.32',
        'currency' => 'USD',
        'conditions' => 'SECRET_SUPPORT_CONDITION_MARKER',
        'status' => 'active',
        'agreement_path' => 'entrepreneurship/support/secret-agreement.pdf',
        'change_log' => [],
    ]);

    $this->get(route('pillars.entrepreneurship'))
        ->assertOk()
        ->assertDontSee('987654.32')
        ->assertDontSee('987654')
        ->assertDontSee('SECRET_SUPPORT_CONDITION_MARKER')
        ->assertDontSee('secret-agreement.pdf');
});

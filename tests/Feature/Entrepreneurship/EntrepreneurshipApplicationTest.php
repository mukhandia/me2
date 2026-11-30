<?php

use App\Entrepreneurship\Models\EntrepreneurshipApplication;
use App\Entrepreneurship\Notifications\ApplicationReceiptNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('guests can view the enterprise idea application form', function () {
    $this->get(route('entrepreneurship.apply'))
        ->assertOk()
        ->assertSee('Submit an Enterprise Idea')
        ->assertSee('does not constitute approval');
});

test('applicants can submit an enterprise idea and receive a reference receipt', function () {
    Notification::fake();
    Storage::fake('local');

    $payload = [
        'full_name' => 'Amina Otieno',
        'telephone' => '+254700000001',
        'email' => 'amina@example.com',
        'country' => 'Kenya',
        'county_region' => 'Nairobi',
        'town_community' => 'Kibera',
        'skills_experience' => 'Retail and basic bookkeeping training.',
        'motivation_readiness' => 'Ready to learn and attend mentorship.',
        'problem_need' => 'Limited access to affordable clean water containers.',
        'proposed_solution' => 'Community refill station with reusable containers.',
        'target_customers' => 'Households in the local community.',
        'current_stage' => 'idea',
        'support_types' => ['business_planning', 'equipment'],
        'support_justification' => 'Planning support and starter equipment for the refill station.',
        'privacy_accepted' => '1',
        'declaration_accepted' => '1',
        'attachments' => [
            UploadedFile::fake()->create('note.pdf', 100, 'application/pdf'),
        ],
    ];

    $response = $this->post(route('entrepreneurship.apply.store'), $payload);

    $application = EntrepreneurshipApplication::query()->first();

    expect($application)->not->toBeNull()
        ->and($application->reference)->toStartWith('ENT-')
        ->and($application->email)->toBe('amina@example.com')
        ->and($application->support_types)->toBe(['business_planning', 'equipment'])
        ->and($application->amount_requested)->toBeNull()
        ->and($application->attachments)->toHaveCount(1);

    $response->assertRedirect(route('entrepreneurship.apply.received', $application));

    $this->followRedirects($response)
        ->assertOk()
        ->assertSee($application->reference)
        ->assertSee('does not constitute approval');

    Notification::assertSentOnDemand(ApplicationReceiptNotification::class);
});

test('amount requested is rejected when funding amount field is disabled', function () {
    $this->from(route('entrepreneurship.apply'))
        ->post(route('entrepreneurship.apply.store'), [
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
        ])
        ->assertRedirect(route('entrepreneurship.apply'))
        ->assertSessionHasErrors('amount_requested');

    expect(EntrepreneurshipApplication::query()->count())->toBe(0);
});

test('workflow tables exist after entrepreneurship migrations', function () {
    expect(Schema::hasTable('entrepreneurship_applications'))->toBeTrue()
        ->and(Schema::hasTable('entrepreneurship_assessments'))->toBeTrue()
        ->and(Schema::hasTable('entrepreneurship_enterprise_development_plans'))->toBeTrue()
        ->and(Schema::hasTable('entrepreneurship_support_records'))->toBeTrue();
});

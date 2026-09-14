<?php

use App\Enums\DonationStatus;
use App\Models\Donation;
use App\Models\MeIndicator;
use App\Models\User;
use App\Reporting\DonationsSummaryReport;
use App\Reporting\MeIndicatorsSnapshotReport;
use App\Reporting\ReportRegistry;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admins can open the reporting engine index without skeleton copy', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('portal.admin.reports'))
        ->assertOk()
        ->assertSee('Reporting engine')
        ->assertSee('Donations summary')
        ->assertSee('M&E indicators snapshot')
        ->assertSee('View report')
        ->assertDontSee('Plug-in skeleton')
        ->assertDontSee('report skeletons');
});

test('donations summary report aggregates completed year to date gifts from the database', function () {
    $admin = User::factory()->admin()->create();
    $donor = User::factory()->donor()->create(['name' => 'Asha Donor']);
    $other = User::factory()->sponsor()->create();

    Donation::factory()->create([
        'user_id' => $donor->id,
        'amount' => 5000,
        'fund' => 'Education',
        'frequency' => 'one-time',
        'status' => DonationStatus::Completed->value,
        'donated_at' => now()->startOfYear()->addDays(10),
        'currency' => 'KES',
    ]);

    Donation::factory()->create([
        'user_id' => $other->id,
        'amount' => 2500,
        'fund' => 'Education',
        'frequency' => 'monthly',
        'status' => DonationStatus::Completed->value,
        'donated_at' => now()->startOfYear()->addMonths(2),
        'currency' => 'KES',
    ]);

    Donation::factory()->create([
        'user_id' => $donor->id,
        'amount' => 1000,
        'fund' => 'General Foundation Fund',
        'frequency' => 'one-time',
        'status' => DonationStatus::Completed->value,
        'donated_at' => now()->startOfYear()->addDays(20),
        'currency' => 'KES',
    ]);

    Donation::factory()->pending()->create([
        'user_id' => $donor->id,
        'amount' => 9999,
        'fund' => 'Education',
        'donated_at' => now(),
    ]);

    Donation::factory()->create([
        'user_id' => $donor->id,
        'amount' => 8000,
        'fund' => 'Education',
        'status' => DonationStatus::Completed->value,
        'donated_at' => now()->subYear(),
        'currency' => 'KES',
    ]);

    $data = app(DonationsSummaryReport::class)->generate(['user' => $admin]);

    expect($data['donation_count'])->toBe(3)
        ->and($data['grand_total'])->toBe(8500.0)
        ->and($data['currency'])->toBe('KES')
        ->and($data['by_fund'])->toHaveCount(2)
        ->and(collect($data['by_fund'])->firstWhere('fund', 'Education')['total'])->toBe(7500.0)
        ->and(collect($data['by_fund'])->firstWhere('fund', 'Education')['donation_count'])->toBe(2)
        ->and(collect($data['by_frequency'])->firstWhere('frequency', 'one-time')['donation_count'])->toBe(2);

    $this->actingAs($admin)
        ->get(route('portal.admin.reports.show', 'donations-summary'))
        ->assertOk()
        ->assertSee('8,500')
        ->assertSee('Education')
        ->assertSee('Asha Donor')
        ->assertDontSee('No donations yet');
});

test('donations summary report scopes donor data to their own gifts', function () {
    $donor = User::factory()->donor()->create();
    $other = User::factory()->sponsor()->create();

    Donation::factory()->create([
        'user_id' => $donor->id,
        'amount' => 3000,
        'fund' => 'Health',
        'status' => DonationStatus::Completed->value,
        'donated_at' => now(),
    ]);

    Donation::factory()->create([
        'user_id' => $other->id,
        'amount' => 7000,
        'fund' => 'Health',
        'status' => DonationStatus::Completed->value,
        'donated_at' => now(),
    ]);

    $data = app(DonationsSummaryReport::class)->generate(['user' => $donor]);

    expect($data['scoped'])->toBeTrue()
        ->and($data['donation_count'])->toBe(1)
        ->and($data['grand_total'])->toBe(3000.0);
});

test('donations summary report shows an empty state when there are no completed gifts', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('portal.admin.reports.show', 'donations-summary'))
        ->assertOk()
        ->assertSee('No donations yet')
        ->assertDontSee('Plug-in skeleton');
});

test('me indicators snapshot report reads active indicators from the database', function () {
    $admin = User::factory()->admin()->create();

    MeIndicator::query()->create([
        'code' => 'EDU-01',
        'name' => 'School attendance',
        'pillar' => 'Education',
        'unit' => '%',
        'baseline_value' => 60,
        'target_value' => 90,
        'current_value' => 72,
        'frequency' => 'quarterly',
        'status' => 'active',
    ]);

    MeIndicator::query()->create([
        'code' => 'HEA-01',
        'name' => 'Clinic visits',
        'pillar' => 'Health',
        'unit' => 'visits',
        'baseline_value' => 10,
        'target_value' => 40,
        'current_value' => 25,
        'frequency' => 'monthly',
        'status' => 'archived',
    ]);

    $data = app(MeIndicatorsSnapshotReport::class)->generate();

    expect($data['count'])->toBe(1)
        ->and($data['indicators'][0]['code'])->toBe('EDU-01')
        ->and($data['indicators'][0]['current_value'])->toBe(72.0)
        ->and($data['indicators'][0]['target_value'])->toBe(90.0)
        ->and($data['indicators'][0]['updated_at'])->not->toBeNull();

    $this->actingAs($admin)
        ->get(route('portal.admin.reports.show', 'me-indicators-snapshot'))
        ->assertOk()
        ->assertSee('EDU-01')
        ->assertSee('School attendance')
        ->assertSee('72.00')
        ->assertSee('90.00')
        ->assertDontSee('HEA-01')
        ->assertDontSee('No active M&E indicators yet');
});

test('me indicators snapshot report shows an empty state when no active indicators exist', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('portal.admin.reports.show', 'me-indicators-snapshot'))
        ->assertOk()
        ->assertSee('No active M&E indicators yet');
});

test('report registry returns only role-allowed reports for non-admins', function () {
    $donor = User::factory()->donor()->create();
    $partner = User::factory()->partnerOrganization()->create();
    $registry = app(ReportRegistry::class);

    expect($registry->forUser($donor)->map->key()->all())
        ->toBe(['donations-summary'])
        ->and($registry->forUser($partner)->map->key()->all())
        ->toBe(['me-indicators-snapshot']);
});

test('sponsors cannot open admin report routes', function () {
    $sponsor = User::factory()->sponsor()->create();

    $this->actingAs($sponsor)
        ->get(route('portal.admin.reports'))
        ->assertNotFound();

    $this->actingAs($sponsor)
        ->get(route('portal.admin.reports.show', 'donations-summary'))
        ->assertNotFound();
});

<?php

use App\Comic\Access\ComicPermission;
use App\Comic\Access\ComicRole;
use App\Comic\Reporting\ComicReport;
use App\Comic\Reporting\ReportLevel;
use App\Enums\UserRole;
use App\Geography\Models\ChurchPlacement;
use App\Geography\Models\Region;
use App\Mentorship\Models\SupportRequest;
use App\Models\ComicAssessment;
use App\Models\ComicAssessmentScore;
use App\Resources\Models\LibraryAccessGrant;
use App\Resources\Models\LibraryResource;
use App\Toolkit\Models\ToolkitItem;
use App\Toolkit\Models\ToolkitSubmission;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

test('the church dashboard renders empty and unavailable widgets without module data', function () {
    $church = comicChurch('Quiet Chapel');
    $administrator = comicRoleUser(ComicRole::ChurchAdministrator, ['church_id' => $church->id], UserRole::Church);

    $this->actingAs($administrator)
        ->get(route('comic.church.dashboard'))
        ->assertOk()
        ->assertSee('Quiet Chapel')
        ->assertSee('No assessment yet')
        ->assertSee('No development level until an assessment is completed.')
        ->assertSee('No interventions are recorded for this church.')
        ->assertSee('No training records for this church.')
        ->assertSee('No infrastructure areas have been rated yet.')
        ->assertSee('No communication category scores yet.');

    $this->actingAs($administrator)
        ->get(route('comic.admin.dashboard'))
        ->assertNotFound();
});

test('the church dashboard shows assessment score, level, and journey when data exists', function () {
    $church = comicChurch('Scored Chapel');
    $administrator = comicRoleUser(ComicRole::ChurchAdministrator, ['church_id' => $church->id], UserRole::Church);

    $assessment = ComicAssessment::query()->create([
        'church_id' => $church->id,
        'user_id' => $administrator->id,
        'status' => 'completed',
        'overall_score' => 3.2,
        'completed_at' => now(),
    ]);

    ComicAssessmentScore::query()->create([
        'comic_assessment_id' => $assessment->id,
        'subject_type' => 'category',
        'slug' => 'communication-understanding',
        'name' => 'Communication understanding',
        'score' => 3.0,
    ]);
    ComicAssessmentScore::query()->create([
        'comic_assessment_id' => $assessment->id,
        'subject_type' => 'category',
        'slug' => 'technology-readiness',
        'name' => 'Technology readiness',
        'score' => 2.0,
    ]);

    $this->actingAs($administrator)
        ->get(route('comic.church.dashboard'))
        ->assertOk()
        ->assertSee('3.2 / 5')
        ->assertSee('Functional')
        ->assertSee('Capacity Building')
        ->assertSee('No infrastructure areas have been rated yet.')
        ->assertSee('Communication understanding')
        ->assertDontSee($administrator->email);
});

test('an intervention table wires the church widget once the module exists', function () {
    if (! Schema::hasTable('comic_interventions')) {
        Schema::create('comic_interventions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('church_id');
            $table->string('name');
            $table->unsignedTinyInteger('progress')->default(0);
            $table->string('status')->default('active');
            $table->timestamps();
        });
    }

    $church = comicChurch('Active Chapel');
    $administrator = comicRoleUser(ComicRole::ChurchAdministrator, ['church_id' => $church->id]);

    DB::table('comic_interventions')->insert([
        'church_id' => $church->id,
        'name' => 'Foundation cohort',
        'progress' => 40,
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs($administrator)
        ->get(route('comic.church.dashboard'))
        ->assertOk()
        ->assertSee('40% complete')
        ->assertDontSee('Interventions are not available yet.');
});

test('the administrator dashboard is empty without assessments and scoped by region', function () {
    $alphaRegion = Region::factory()->create(['name' => 'Nairobi Region']);
    $coastRegion = Region::factory()->create(['name' => 'Coast Region', 'country_id' => $alphaRegion->country_id]);
    $alpha = comicChurch('Alpha Chapel');
    $beta = comicChurch('Beta Chapel');

    ChurchPlacement::query()->create([
        'church_id' => $alpha->id,
        'country_id' => $alphaRegion->country_id,
        'region_id' => $alphaRegion->id,
    ]);
    ChurchPlacement::query()->create([
        'church_id' => $beta->id,
        'country_id' => $coastRegion->country_id,
        'region_id' => $coastRegion->id,
    ]);

    $administrator = comicRoleUser(ComicRole::ComicAdministrator);
    $coordinator = comicRoleUser(ComicRole::RegionalCoordinator, ['region_id' => $alphaRegion->id]);
    $participant = comicRoleUser(ComicRole::Participant);

    $this->actingAs($administrator)
        ->get(route('comic.admin.dashboard'))
        ->assertOk()
        ->assertSee('Registered churches')
        ->assertSee('No completed assessments.')
        ->assertSee('No training records in scope.')
        ->assertSee('No certifications in scope.')
        ->assertSee('Nairobi Region')
        ->assertSee('Coast Region');

    $this->actingAs($coordinator)
        ->get(route('comic.admin.dashboard'))
        ->assertOk()
        ->assertSee('Nairobi Region')
        ->assertDontSee('Coast Region')
        ->assertDontSee('Beta Chapel');

    $this->actingAs($participant)
        ->get(route('comic.admin.dashboard'))
        ->assertNotFound();
});

test('the administrator dashboard summarises completed assessment scores', function () {
    $region = Region::factory()->create(['name' => 'Central Region']);
    $church = comicChurch('Measured Chapel');
    ChurchPlacement::query()->create([
        'church_id' => $church->id,
        'country_id' => $region->country_id,
        'region_id' => $region->id,
    ]);

    ComicAssessment::query()->create([
        'church_id' => $church->id,
        'status' => 'completed',
        'overall_score' => 4.0,
        'completed_at' => now(),
    ]);

    $administrator = comicRoleUser(ComicRole::ComicAdministrator);

    $this->actingAs($administrator)
        ->get(route('comic.admin.dashboard'))
        ->assertOk()
        ->assertSee('4.0 / 5')
        ->assertSee('Central Region')
        ->assertDontSee('No completed assessments.');
});

test('reports export csv and pdf and anonymize individual identification', function () {
    $region = Region::factory()->create(['name' => 'Rift Region']);
    $other = Region::factory()->create(['name' => 'Lake Region', 'country_id' => $region->country_id]);
    $church = comicChurch('Named Chapel');
    $church->forceFill([
        'contact_person' => 'Secret Person',
        'phone' => '+254700999111',
    ])->save();
    $hidden = comicChurch('Hidden Chapel');

    ChurchPlacement::query()->create([
        'church_id' => $church->id,
        'country_id' => $region->country_id,
        'region_id' => $region->id,
    ]);
    ChurchPlacement::query()->create([
        'church_id' => $hidden->id,
        'country_id' => $other->country_id,
        'region_id' => $other->id,
    ]);

    ComicAssessment::query()->create([
        'church_id' => $church->id,
        'status' => 'completed',
        'overall_score' => 4.5,
        'completed_at' => now(),
    ]);

    $coordinator = comicRoleUser(ComicRole::RegionalCoordinator, ['region_id' => $region->id]);
    $national = comicRoleUser(ComicRole::ComicAdministrator);
    $participant = comicRoleUser(ComicRole::Participant);

    $regional = app(ComicReport::class)->build($coordinator, ReportLevel::Regional);
    $encodedRegional = json_encode($regional);
    expect($encodedRegional)->toContain('Named Chapel')
        ->and($encodedRegional)->not->toContain('Secret Person')
        ->and($encodedRegional)->not->toContain('+254700999111')
        ->and($encodedRegional)->not->toContain('Hidden Chapel');

    $nationalReport = app(ComicReport::class)->build($national, ReportLevel::National);
    $encodedNational = json_encode($nationalReport);
    expect($encodedNational)->not->toContain('Secret Person')
        ->and($encodedNational)->not->toContain('Named Chapel')
        ->and($encodedNational)->not->toContain('+254700999111')
        ->and($encodedNational)->toContain('Rift Region');

    $this->actingAs($coordinator)
        ->get(route('comic.reports.csv', 'regional'))
        ->assertOk()
        ->assertHeader('content-type', 'text/csv; charset=UTF-8')
        ->assertSee('Named Chapel')
        ->assertDontSee('Secret Person')
        ->assertDontSee('Hidden Chapel');

    $this->actingAs($national)
        ->get(route('comic.reports.pdf', 'national'))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    expect($this->actingAs($national)->get(route('comic.reports.pdf', 'national'))->getContent())
        ->toStartWith('%PDF');

    $this->actingAs($participant)
        ->get(route('comic.reports.index'))
        ->assertNotFound();

    $this->actingAs($coordinator)
        ->get(route('comic.reports.show', 'national'))
        ->assertNotFound();

    expect($coordinator->can(ComicPermission::REPORTS_EXPORT))->toBeTrue()
        ->and($coordinator->can(ComicPermission::REPORTS_NATIONAL))->toBeFalse();
});

test('dashboards and reports count mentorship and toolkit rows inside scope without identifying people', function () {
    $region = Region::factory()->create(['name' => 'Mentorship Region']);
    $other = Region::factory()->create(['name' => 'Other Mentorship Region', 'country_id' => $region->country_id]);
    $church = comicChurch('Engaged Chapel');
    $hidden = comicChurch('Private Chapel');

    ChurchPlacement::query()->create([
        'church_id' => $church->id,
        'country_id' => $region->country_id,
        'region_id' => $region->id,
    ]);
    ChurchPlacement::query()->create([
        'church_id' => $hidden->id,
        'country_id' => $other->country_id,
        'region_id' => $other->id,
    ]);

    $administrator = comicRoleUser(ComicRole::ChurchAdministrator, ['church_id' => $church->id], UserRole::Church);
    $coordinator = comicRoleUser(ComicRole::RegionalCoordinator, ['region_id' => $region->id]);

    SupportRequest::query()->create([
        'church_id' => $church->id,
        'user_id' => $administrator->id,
        'area' => 'digital_media',
        'region_id' => $region->id,
        'details' => 'Requester secret: Ada Lovelace ada@hidden.test',
        'status' => 'assigned',
    ]);
    SupportRequest::query()->create([
        'church_id' => $hidden->id,
        'user_id' => $administrator->id,
        'area' => 'crisis_communication',
        'region_id' => $other->id,
        'details' => 'Other church secret request',
        'status' => 'open',
    ]);

    $item = ToolkitItem::factory()->interactive()->create();
    ToolkitSubmission::query()->create([
        'toolkit_item_id' => $item->id,
        'church_id' => $church->id,
        'user_id' => $administrator->id,
        'answers' => ['notes' => 'Private toolkit answer'],
        'status' => 'submitted',
    ]);

    $open = LibraryResource::factory()->create([
        'title' => 'Open Strategy Guide',
        'is_published' => true,
        'access_mode' => 'open',
    ]);
    $restricted = LibraryResource::factory()->create([
        'title' => 'Restricted Coast Manual',
        'is_published' => true,
        'access_mode' => 'restricted',
    ]);
    LibraryAccessGrant::query()->create([
        'library_resource_id' => $restricted->id,
        'grant_type' => 'church',
        'church_id' => $hidden->id,
    ]);

    $this->actingAs($administrator)
        ->get(route('comic.church.dashboard'))
        ->assertOk()
        ->assertSee('Digital media')
        ->assertSee('1 / 1')
        ->assertSee('Open Strategy Guide')
        ->assertDontSee('Ada Lovelace')
        ->assertDontSee('ada@hidden.test')
        ->assertDontSee('Private toolkit answer')
        ->assertDontSee('Restricted Coast Manual')
        ->assertDontSee('Crisis communication');

    expect($open->is_published)->toBeTrue();

    $this->actingAs($coordinator)
        ->get(route('comic.admin.dashboard'))
        ->assertOk()
        ->assertSee('Digital media')
        ->assertDontSee('Crisis communication')
        ->assertDontSee('Ada Lovelace')
        ->assertDontSee('Restricted Coast Manual');

    $report = app(ComicReport::class)->build($coordinator, ReportLevel::Regional);
    $encoded = json_encode($report);

    expect($encoded)->toContain('Support engagements')
        ->and($encoded)->toContain('Toolkit submissions')
        ->and($encoded)->not->toContain('Ada Lovelace')
        ->and($encoded)->not->toContain('ada@hidden.test')
        ->and($encoded)->not->toContain('Private toolkit answer')
        ->and($encoded)->not->toContain('Other church secret request');
});

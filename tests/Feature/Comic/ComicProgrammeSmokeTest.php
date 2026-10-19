<?php

use App\Comic\Access\ComicRole;
use App\Communication\ContentStatus;
use App\Enums\UserRole;
use App\Geography\Models\ChurchPlacement;
use App\Geography\Models\Region;
use App\Models\ComicAssessment;
use App\Models\ComicJourney;
use App\Models\Communication\CommunicationProject;
use App\Models\Communication\ContentItem;
use App\Models\Learning\Course;
use App\Models\Learning\CourseCategory;
use App\Models\Learning\Enrollment;
use App\Models\Learning\Lesson;
use App\Resources\Models\LibraryResource;
use App\Toolkit\Models\ToolkitItem;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a church moves from assessment to a certificate and an administrator exports the national report', function () {
    [$user, $church] = assessmentChurch('Smoke Chapel');
    $user->comicRoleAssignments()->create([
        'role' => ComicRole::ChurchAdministrator,
        'church_id' => $church->id,
    ]);
    $user->comicRoleAssignments()->create([
        'role' => ComicRole::Participant,
        'church_id' => $church->id,
    ]);

    $region = Region::factory()->create(['name' => 'Smoke Region']);
    ChurchPlacement::query()->create([
        'church_id' => $church->id,
        'country_id' => $region->country_id,
        'region_id' => $region->id,
    ]);

    $category = CourseCategory::query()->create([
        'name' => 'Theology of Christian Communication',
        'slug' => 'theology-of-christian-communication',
        'assessment_category_key' => 'theology',
    ]);
    $course = Course::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Theology of Christian Communication',
        'require_quiz_pass' => false,
        'require_assignments' => false,
        'require_attendance' => false,
        'lessons_required_percent' => 100,
    ]);
    $lesson = Lesson::factory()->create([
        'course_id' => $course->id,
        'is_required' => true,
    ]);
    $toolkit = ToolkitItem::factory()->create([
        'name' => 'CoMiC message framework',
        'slug' => 'comic-message-framework',
    ]);
    $resource = LibraryResource::factory()->create([
        'title' => 'content production system',
        'slug' => 'content-production-system',
        'is_published' => true,
        'access_mode' => 'open',
    ]);

    CommunicationProject::factory()->create([
        'church_id' => $church->id,
        'name' => 'Harvest invitation',
        'responsible_team' => 'Secret Team Lead',
    ]);
    ContentItem::factory()->create([
        'church_id' => $church->id,
        'title' => 'Sunday invitation reel',
        'body' => 'Private sermon draft',
        'status' => ContentStatus::Scheduled,
        'scheduled_for' => now()->addWeek(),
    ]);

    $assessment = completeChurchAssessment($this, $user, 1);

    expect($assessment->status->value)->toBe('completed')
        ->and(ComicJourney::query()->where('church_id', $church->id)->value('phase_number'))->toBe(2);

    $this->actingAs($user)
        ->get(route('portal.church.assessments.report', $assessment))
        ->assertOk()
        ->assertSee('Open suggested training', false)
        ->assertSee('Theology of Christian Communication', false)
        ->assertSee(route('learning.catalogue', ['assessment' => 'theology']), false)
        ->assertSee(route('learning.courses.show', $course), false)
        ->assertSee(route('toolkit.show', $toolkit), false)
        ->assertSee(route('resources.show', $resource), false);

    $pdf = $this->actingAs($user)->get(route('portal.church.assessments.pdf', $assessment));
    $pdf->assertOk();
    expect($pdf->headers->get('content-type'))->toContain('pdf')
        ->and(substr($pdf->getContent(), 0, 4))->toBe('%PDF');

    $this->actingAs($user)
        ->get(route('portal.church.interventions.index'))
        ->assertOk()
        ->assertSee('Theology', false)
        ->assertSee('Not Started', false);

    $this->actingAs($user)
        ->get(route('portal.church.journey'))
        ->assertOk()
        ->assertSee('Intervention Design', false)
        ->assertSee('Phase 2', false)
        ->assertSee('Current phase', false);

    $this->actingAs($user)
        ->get(route('comic.church.dashboard'))
        ->assertOk()
        ->assertSee('Intervention Design', false)
        ->assertSee('Harvest invitation', false)
        ->assertSee('Sunday invitation reel', false)
        ->assertDontSee('Secret Team Lead')
        ->assertDontSee('Private sermon draft')
        ->assertDontSee($user->email);

    $this->actingAs($user)
        ->post(route('learning.courses.register', $course))
        ->assertRedirect();

    $enrollment = Enrollment::query()->where('user_id', $user->id)->where('course_id', $course->id)->first();
    expect($enrollment)->not->toBeNull()
        ->and($enrollment->church_id)->toBe($church->id);

    $this->actingAs($user)
        ->post(route('learning.lessons.complete', [$enrollment, $lesson]))
        ->assertRedirect();

    $enrollment->refresh();
    $certificate = $enrollment->certificate;

    expect($enrollment->progress_percent)->toBe(100)
        ->and($certificate)->not->toBeNull();

    auth()->logout();

    $this->get(route('learning.verify.show', ['code' => $certificate->verification_code]))
        ->assertOk()
        ->assertSee('This certificate is valid.', false)
        ->assertSee('Theology of Christian Communication', false)
        ->assertSee($certificate->certificate_number, false);

    $this->actingAs($user)
        ->get(route('comic.church.dashboard'))
        ->assertOk()
        ->assertSee('100% complete', false)
        ->assertSee('Issued certificates', false)
        ->assertDontSee($user->email);

    $administrator = comicRoleUser(ComicRole::ComicAdministrator, [], UserRole::PartnerOrganization);

    $this->actingAs($administrator)
        ->get(route('comic.admin.dashboard'))
        ->assertOk()
        ->assertSee('Registered churches', false)
        ->assertSee('Smoke Region', false)
        ->assertSee('1 / 1', false)
        ->assertDontSee('Secret Team Lead')
        ->assertDontSee($user->email);

    $csv = $this->actingAs($administrator)->get(route('comic.reports.csv', 'national'));
    $csv->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
    expect($csv->getContent())
        ->toContain('Training enrollments')
        ->toContain('Certificates')
        ->toContain('Active interventions')
        ->toContain('Smoke Region')
        ->not->toContain('Smoke Chapel')
        ->not->toContain('Secret Team Lead')
        ->not->toContain('Private sermon draft')
        ->not->toContain($user->email)
        ->not->toContain($user->name);

    $national = $this->actingAs($administrator)->get(route('comic.reports.pdf', 'national'));
    $national->assertOk();
    expect($national->headers->get('content-type'))->toContain('pdf')
        ->and(substr($national->getContent(), 0, 4))->toBe('%PDF');

    expect(ComicAssessment::query()->whereKey($assessment->id)->exists())->toBeTrue();
});

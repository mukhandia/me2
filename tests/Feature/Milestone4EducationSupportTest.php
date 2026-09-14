<?php

use App\Models\AcademicMonitoringEntry;
use App\Models\Child;
use App\Models\CounsellingRecord;
use App\Models\EducationSupport;
use App\Models\HealthSupportRecord;
use App\Models\SchoolEnrollment;
use App\Models\SchoolFeeSupport;
use App\Models\TermlyEvaluation;
use App\Models\User;
use App\Models\WelfareSupportRecord;
use App\Services\Education\TermlyEvaluationService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('education support can be created updated and reflected in termly evaluation report', function () {
    $admin = User::factory()->admin()->create();
    $child = Child::factory()->create([
        'first_name' => 'Brian',
        'last_name' => 'Kamau',
        'school' => 'Bright Future Academy',
        'attendance_percent' => 88,
    ]);

    $this->actingAs($admin)
        ->post(route('portal.admin.education.store'), [
            'child_id' => $child->id,
            'school_name' => 'Bright Future Academy',
            'grade_level' => 'Grade 4',
            'enrollment_status' => 'enrolled',
            'enrollment_date' => '2026-01-15',
            'placement_notes' => 'Priority placement near guardian.',
            'school_fees_amount' => 12000,
            'school_fees_status' => 'pending',
            'welfare_status' => 'monitoring',
            'health_status' => 'good',
            'counselling_status' => 'on_track',
            'academic_monitoring_percent' => 72,
            'term_label' => '2026-T2',
            'support_notes' => 'Initial placement.',
        ])
        ->assertRedirect();

    $support = EducationSupport::query()->where('child_id', $child->id)->first();
    expect($support)->not->toBeNull()
        ->and($support->school_fees_status)->toBe('pending')
        ->and($support->placement_notes)->toBe('Priority placement near guardian.')
        ->and(optional($support->enrollment_date)?->toDateString())->toBe('2026-01-15');

    $this->actingAs($admin)
        ->put(route('portal.admin.education.update', $support), [
            'school_name' => 'Bright Future Academy',
            'grade_level' => 'Grade 4',
            'enrollment_status' => 'enrolled',
            'enrollment_date' => '2026-01-15',
            'placement_notes' => 'Priority placement near guardian.',
            'school_fees_status' => 'paid',
            'welfare_status' => 'stable',
            'health_status' => 'good',
            'counselling_status' => 'on_track',
            'academic_monitoring_percent' => 80,
            'term_label' => '2026-T2',
            'support_notes' => 'Fees cleared for the term.',
        ])
        ->assertRedirect();

    expect($support->fresh()->school_fees_status)->toBe('paid')
        ->and($support->fresh()->welfare_status)->toBe('stable');

    $evaluation = app(TermlyEvaluationService::class)->createOrUpdate($child, [
        'term_label' => '2026-T2',
        'education_support_id' => $support->id,
        'academic_score' => 78,
        'attendance_percent' => 91,
        'welfare_score' => 82,
        'health_score' => 88,
        'counselling_score' => 80,
        'welfare_summary' => 'Stable home support this term.',
        'health_summary' => 'No outstanding health concerns.',
        'counselling_summary' => 'On track with mentorship goals.',
        'summary' => 'Brian Kamau made solid progress at Bright Future Academy.',
        'recommendations' => 'Continue fee support.',
    ], $admin);

    expect($evaluation)->toBeInstanceOf(TermlyEvaluation::class)
        ->and($evaluation->education_support_id)->toBe($support->id)
        ->and($evaluation->academic_score)->toBe(78)
        ->and($evaluation->welfare_summary)->toBe('Stable home support this term.')
        ->and($evaluation->snapshot['education_support']['school_fees_status'])->toBe('paid')
        ->and($evaluation->summary)->toContain('Brian Kamau')
        ->and($evaluation->summary)->toContain('Bright Future Academy');

    $this->actingAs($admin)
        ->get(route('portal.admin.education.evaluations.show', $evaluation))
        ->assertOk()
        ->assertSee('2026-T2')
        ->assertSee('Brian Kamau')
        ->assertSee('Paid')
        ->assertSee('Stable home support this term.')
        ->assertSee('No outstanding health concerns.');

    $this->actingAs($admin)
        ->put(route('portal.admin.education.evaluations.update', $evaluation), [
            'term_label' => '2026-T2',
            'education_support_id' => $support->id,
            'academic_score' => 84,
            'attendance_percent' => 93,
            'welfare_score' => 85,
            'health_score' => 90,
            'counselling_score' => 82,
            'welfare_summary' => 'Updated welfare narrative.',
            'health_summary' => 'Updated health narrative.',
            'counselling_summary' => 'Updated counselling narrative.',
            'summary' => 'Updated overall summary for Brian Kamau.',
            'recommendations' => 'Maintain counselling cadence.',
        ])
        ->assertRedirect(route('portal.admin.education.evaluations.show', $evaluation));

    expect($evaluation->fresh()->academic_score)->toBe(84)
        ->and($evaluation->fresh()->welfare_summary)->toBe('Updated welfare narrative.');
});

test('structured education records can be managed via ajax and feed termly evaluation snapshot', function () {
    $admin = User::factory()->admin()->create();
    $child = Child::factory()->create([
        'first_name' => 'Amina',
        'last_name' => 'Njeri',
        'attendance_percent' => 90,
    ]);

    $this->actingAs($admin)
        ->postJson(route('portal.admin.api.resources.store', 'school-enrollments'), [
            'child_id' => $child->id,
            'school_name' => 'Hope Primary School',
            'grade_level' => 'Grade 5',
            'status' => 'enrolled',
            'enrollment_date' => '2026-02-01',
            'placement_notes' => 'Near community centre.',
            'term_label' => '2026-T2',
        ])
        ->assertCreated();

    $this->actingAs($admin)
        ->postJson(route('portal.admin.api.resources.store', 'school-fee-supports'), [
            'child_id' => $child->id,
            'amount' => 15000,
            'currency' => 'KES',
            'status' => 'paid',
            'term_label' => '2026-T2',
            'notes' => 'Fees paid in full.',
        ])
        ->assertCreated();

    $this->actingAs($admin)
        ->postJson(route('portal.admin.api.resources.store', 'welfare-supports'), [
            'child_id' => $child->id,
            'recorded_on' => '2026-03-01',
            'category' => 'food',
            'status' => 'stable',
            'term_label' => '2026-T2',
            'notes' => 'Food basket delivered.',
        ])
        ->assertCreated();

    $this->actingAs($admin)
        ->postJson(route('portal.admin.api.resources.store', 'health-supports'), [
            'child_id' => $child->id,
            'recorded_on' => '2026-03-02',
            'category' => 'checkup',
            'status' => 'good',
            'term_label' => '2026-T2',
            'notes' => 'Healthy weight gain.',
        ])
        ->assertCreated();

    $this->actingAs($admin)
        ->postJson(route('portal.admin.api.resources.store', 'counselling-records'), [
            'child_id' => $child->id,
            'session_date' => '2026-03-05',
            'counsellor' => 'Grace Wanjiku',
            'status' => 'completed',
            'notes' => 'Positive engagement.',
            'follow_up' => 'Review next term.',
            'term_label' => '2026-T2',
        ])
        ->assertCreated();

    $this->actingAs($admin)
        ->postJson(route('portal.admin.api.resources.store', 'academic-monitoring'), [
            'child_id' => $child->id,
            'term_label' => '2026-T2',
            'subject' => 'Math',
            'attendance_percent' => 94,
            'score' => 81,
            'monitoring_percent' => 85,
            'notes' => 'Improving numeracy.',
            'recorded_on' => '2026-03-10',
        ])
        ->assertCreated();

    expect(SchoolEnrollment::query()->where('child_id', $child->id)->exists())->toBeTrue()
        ->and(SchoolFeeSupport::query()->where('child_id', $child->id)->exists())->toBeTrue()
        ->and(WelfareSupportRecord::query()->where('child_id', $child->id)->exists())->toBeTrue()
        ->and(HealthSupportRecord::query()->where('child_id', $child->id)->exists())->toBeTrue()
        ->and(CounsellingRecord::query()->where('child_id', $child->id)->exists())->toBeTrue()
        ->and(AcademicMonitoringEntry::query()->where('child_id', $child->id)->exists())->toBeTrue();

    foreach ([
        'school-enrollments',
        'school-fee-supports',
        'welfare-supports',
        'health-supports',
        'counselling-records',
        'academic-monitoring',
        'education-supports',
        'termly-evaluations',
    ] as $resource) {
        $this->actingAs($admin)
            ->get(route('portal.admin.tables.show', $resource))
            ->assertOk()
            ->assertSee('data-ajax-table', false);
    }

    $evaluation = app(TermlyEvaluationService::class)->createOrUpdate($child, [
        'term_label' => '2026-T2',
        'summary' => 'Structured case history reflected for Amina Njeri.',
    ], $admin);

    expect($evaluation->academic_score)->toBe(81)
        ->and($evaluation->attendance_percent)->toBe(94)
        ->and($evaluation->snapshot['school_enrollment']['school_name'])->toBe('Hope Primary School')
        ->and($evaluation->snapshot['school_fee_support']['status'])->toBe('paid')
        ->and($evaluation->snapshot['welfare_record']['category'])->toBe('food')
        ->and($evaluation->snapshot['health_record']['status'])->toBe('good')
        ->and($evaluation->snapshot['counselling_record']['counsellor'])->toBe('Grace Wanjiku')
        ->and($evaluation->snapshot['academic_monitoring']['score'])->toBe(81)
        ->and($evaluation->welfare_summary)->toContain('food');

    $this->actingAs($admin)
        ->get(route('portal.admin.education.evaluations.show', $evaluation))
        ->assertOk()
        ->assertSee('Hope Primary School')
        ->assertSee('Grace Wanjiku')
        ->assertSee('KES')
        ->assertSee('15000');
});

test('education hub renders full create fields and desk links', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('portal.admin.education'))
        ->assertOk()
        ->assertSee('School name', false)
        ->assertSee('Enrollment date', false)
        ->assertSee('Placement notes', false)
        ->assertSee('Academic score', false)
        ->assertSee('Welfare summary', false)
        ->assertSee('School enrollments', false)
        ->assertSee('for="create-placement_notes"', false)
        ->assertSee('for="create-enrollment_date"', false)
        ->assertSee('for="eval-academic_score"', false);
});

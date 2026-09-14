<?php

use App\Models\Child;
use App\Models\EducationSupport;
use App\Models\TermlyEvaluation;
use App\Models\User;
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
        ->and($support->school_fees_status)->toBe('pending');

    $this->actingAs($admin)
        ->put(route('portal.admin.education.update', $support), [
            'school_name' => 'Bright Future Academy',
            'grade_level' => 'Grade 4',
            'enrollment_status' => 'enrolled',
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
    ], $admin);

    expect($evaluation)->toBeInstanceOf(TermlyEvaluation::class)
        ->and($evaluation->education_support_id)->toBe($support->id)
        ->and($evaluation->snapshot['education_support']['school_fees_status'])->toBe('paid')
        ->and($evaluation->summary)->toContain('Brian Kamau')
        ->and($evaluation->summary)->toContain('Bright Future Academy');

    $this->actingAs($admin)
        ->get(route('portal.admin.education.evaluations.show', $evaluation))
        ->assertOk()
        ->assertSee('2026-T2')
        ->assertSee('Brian Kamau')
        ->assertSee('paid');
});

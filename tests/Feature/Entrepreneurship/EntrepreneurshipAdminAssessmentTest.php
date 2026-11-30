<?php

use App\Entrepreneurship\Enums\ApplicationStage;
use App\Entrepreneurship\Enums\ApplicationStatus;
use App\Entrepreneurship\Enums\AssessmentStatus;
use App\Entrepreneurship\Enums\CompletenessStatus;
use App\Entrepreneurship\Enums\DecisionAction;
use App\Entrepreneurship\Models\EntrepreneurshipAccessLog;
use App\Entrepreneurship\Models\EntrepreneurshipApplication;
use App\Entrepreneurship\Models\EntrepreneurshipAssessment;
use App\Entrepreneurship\Models\EntrepreneurshipAssessmentLog;
use App\Entrepreneurship\Models\EntrepreneurshipScoringConfig;
use App\Entrepreneurship\Notifications\EntrepreneurshipTemplateMailNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

function makeAdminAssessmentApplication(array $overrides = []): EntrepreneurshipApplication
{
    return EntrepreneurshipApplication::query()->create(array_merge([
        'reference' => 'ENT-ADMIN-'.uniqid(),
        'status' => ApplicationStatus::Submitted,
        'stage' => ApplicationStage::Completeness,
        'full_name' => 'Amina Otieno',
        'telephone' => '+254700000001',
        'email' => 'amina@example.com',
        'country' => 'Kenya',
        'county_region' => 'Nairobi',
        'town_community' => 'Kibera',
        'skills_experience' => 'Retail training',
        'motivation_readiness' => 'Ready to learn',
        'problem_need' => 'Water access',
        'proposed_solution' => 'Refill station',
        'target_customers' => 'Households',
        'current_stage' => 'idea',
        'support_types' => ['business_planning'],
        'support_justification' => 'Need planning support',
        'privacy_accepted_at' => now(),
        'declaration_accepted_at' => now(),
        'submitted_at' => now(),
    ], $overrides));
}

test('admin can list and open applications', function () {
    $admin = User::factory()->admin()->create();
    $application = makeAdminAssessmentApplication();

    $this->actingAs($admin)
        ->get(route('portal.admin.entrepreneurship.applications.index'))
        ->assertOk()
        ->assertSee($application->reference)
        ->assertSee($application->status->value)
        ->assertSee($application->stage->value)
        ->assertSee('Kibera');

    $this->actingAs($admin)
        ->get(route('portal.admin.entrepreneurship.applications.show', $application))
        ->assertOk()
        ->assertSee($application->full_name)
        ->assertSee('Assessment workspace');

    expect(
        EntrepreneurshipAccessLog::query()
            ->where('subject_id', $application->id)
            ->where('action', 'view')
            ->exists()
    )->toBeTrue();
});

test('guest and non-admin cannot access applications inbox', function () {
    $application = makeAdminAssessmentApplication();

    $this->get(route('portal.admin.entrepreneurship.applications.index'))
        ->assertForbidden();

    $this->get(route('portal.admin.entrepreneurship.applications.show', $application))
        ->assertForbidden();

    $sponsor = User::factory()->sponsor()->create();

    $this->actingAs($sponsor)
        ->get(route('portal.admin.entrepreneurship.applications.index'))
        ->assertForbidden();
});

test('completeness update works', function () {
    $admin = User::factory()->admin()->create();
    $application = makeAdminAssessmentApplication();

    $this->actingAs($admin)
        ->put(route('portal.admin.entrepreneurship.applications.completeness', $application), [
            'completeness_status' => CompletenessStatus::Complete->value,
        ])
        ->assertRedirect(route('portal.admin.entrepreneurship.applications.show', $application));

    $application->refresh();

    expect($application->completeness_status)->toBe(CompletenessStatus::Complete)
        ->and($application->status)->toBe(ApplicationStatus::InReview)
        ->and($application->stage)->toBe(ApplicationStage::Assessment);
});

test('assessment save records scores and log', function () {
    $admin = User::factory()->admin()->create();
    $application = makeAdminAssessmentApplication([
        'completeness_status' => CompletenessStatus::Complete,
        'status' => ApplicationStatus::InReview,
        'stage' => ApplicationStage::Assessment,
    ]);

    $config = EntrepreneurshipScoringConfig::active();
    expect($config)->not->toBeNull();

    $ratings = [];
    foreach ($config->dimensions as $dimension) {
        $ratings[$dimension['key']] = 2;
    }

    $this->actingAs($admin)
        ->put(route('portal.admin.entrepreneurship.applications.assessment', $application), [
            'status' => AssessmentStatus::Complete->value,
            'dimension_ratings' => $ratings,
            'evidence' => ['entrepreneur_readiness' => 'Interview notes'],
            'comments' => ['opportunity' => 'Clear demand'],
            'follow_ups' => [],
            'recommendation' => 'Proceed with mentorship',
            'proposed_support' => ['business_planning'],
            'conditions' => 'Attend Skills Camp',
        ])
        ->assertRedirect(route('portal.admin.entrepreneurship.applications.show', $application));

    $assessment = EntrepreneurshipAssessment::query()->where('application_id', $application->id)->first();

    expect($assessment)->not->toBeNull()
        ->and((float) $assessment->total_score)->toBe(10.0)
        ->and($assessment->status)->toBe(AssessmentStatus::Complete)
        ->and((float) $assessment->dimension_ratings['entrepreneur_readiness'])->toBe(2.0);

    expect(
        EntrepreneurshipAssessmentLog::query()->where('assessment_id', $assessment->id)->exists()
    )->toBeTrue();

    $application->refresh();
    expect($application->stage)->toBe(ApplicationStage::Recommendation)
        ->and($application->status)->toBe(ApplicationStatus::InReview);
});

test('decision approve does not expose internal notes in notification body', function () {
    Notification::fake();

    $admin = User::factory()->admin()->create();
    $application = makeAdminAssessmentApplication([
        'status' => ApplicationStatus::InReview,
        'stage' => ApplicationStage::Decision,
    ]);

    $secret = 'INTERNAL-ONLY-SECRET-NOTES-NEVER-EMAIL';

    $this->actingAs($admin)
        ->post(route('portal.admin.entrepreneurship.applications.decision', $application), [
            'decision' => DecisionAction::Approve->value,
            'decision_rationale' => 'Approved for mentorship support.',
            'internal_decision_notes' => $secret,
        ])
        ->assertRedirect(route('portal.admin.entrepreneurship.applications.show', $application));

    $application->refresh();

    expect($application->status)->toBe(ApplicationStatus::Approved)
        ->and($application->decision)->toBe(DecisionAction::Approve)
        ->and($application->internal_decision_notes)->toBe($secret);

    Notification::assertSentOnDemand(
        EntrepreneurshipTemplateMailNotification::class,
        function (EntrepreneurshipTemplateMailNotification $notification) use ($secret) {
            $mail = $notification->toMail((object) []);
            $body = implode("\n", array_merge($mail->introLines, $mail->outroLines));

            return $notification->templateKey === 'decision_outcome'
                && ! str_contains($body, $secret)
                && ! array_key_exists('internal_decision_notes', $notification->vars)
                && str_contains($body, 'Approved for mentorship support.');
        },
    );
});

test('auto decision does not fire when scoring config enables it', function () {
    $admin = User::factory()->admin()->create();
    $application = makeAdminAssessmentApplication([
        'status' => ApplicationStatus::InReview,
        'stage' => ApplicationStage::Assessment,
        'completeness_status' => CompletenessStatus::Complete,
    ]);

    $config = EntrepreneurshipScoringConfig::active();
    $config->update([
        'auto_decision_enabled' => true,
        'thresholds' => ['approve_at' => 1],
    ]);

    $ratings = [];
    foreach ($config->fresh()->dimensions as $dimension) {
        $ratings[$dimension['key']] = 3;
    }

    $this->actingAs($admin)
        ->put(route('portal.admin.entrepreneurship.applications.assessment', $application), [
            'status' => AssessmentStatus::Complete->value,
            'dimension_ratings' => $ratings,
            'recommendation' => 'High score but still human decision',
        ])
        ->assertRedirect();

    $application->refresh();

    expect($application->status)->toBe(ApplicationStatus::InReview)
        ->and($application->decision)->toBeNull()
        ->and($config->fresh()->auto_decision_enabled)->toBeTrue();
});

test('admins can filter applications and export csv', function () {
    $admin = User::factory()->admin()->create();
    makeAdminAssessmentApplication([
        'reference' => 'ENT-EXPORT-1',
        'country' => 'Kenya',
        'status' => ApplicationStatus::Submitted,
    ]);
    makeAdminAssessmentApplication([
        'reference' => 'ENT-EXPORT-2',
        'country' => 'Uganda',
        'status' => ApplicationStatus::Approved,
    ]);

    $this->actingAs($admin)
        ->get(route('portal.admin.entrepreneurship.applications.index', [
            'status' => ApplicationStatus::Submitted->value,
            'location' => 'Kenya',
        ]))
        ->assertOk()
        ->assertSee('ENT-EXPORT-1')
        ->assertDontSee('ENT-EXPORT-2');

    $export = $this->actingAs($admin)
        ->get(route('portal.admin.entrepreneurship.applications.export', [
            'status' => ApplicationStatus::Submitted->value,
        ]))
        ->assertOk();

    $csv = $export->streamedContent();

    expect($csv)->toContain('ENT-EXPORT-1')
        ->and($csv)->not->toContain('ENT-EXPORT-2');
});

test('admins can save a new scoring configuration version with auto-decision forced off', function () {
    $admin = User::factory()->admin()->create();
    $active = EntrepreneurshipScoringConfig::active();
    expect($active)->not->toBeNull();

    $dimensions = [];
    foreach ($active->dimensions as $index => $dimension) {
        $dimensions[$index] = [
            'key' => $dimension['key'],
            'label' => $dimension['label'],
            'weight' => $dimension['weight'],
            'rating_labels' => implode(', ', $dimension['rating_labels']),
            'rating_values' => implode(', ', $dimension['rating_values']),
        ];
    }

    $this->actingAs($admin)
        ->put(route('portal.admin.entrepreneurship.scoring.update'), [
            'name' => 'ME2 draft rubric v2',
            'threshold_notes' => 'Pending ME2 approval',
            'dimensions' => $dimensions,
        ])
        ->assertRedirect(route('portal.admin.entrepreneurship.scoring'));

    $latest = EntrepreneurshipScoringConfig::active();

    expect($latest->name)->toBe('ME2 draft rubric v2')
        ->and($latest->version)->toBeGreaterThan($active->version)
        ->and($latest->auto_decision_enabled)->toBeFalse();
});

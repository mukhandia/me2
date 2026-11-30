<?php

use App\Entrepreneurship\Applications\ApplicationFieldCatalog;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entrepreneurship_application_settings', function (Blueprint $table) {
            $table->id();
            $table->json('config');
            $table->timestamps();
        });

        Schema::create('entrepreneurship_applications', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status')->default('submitted');
            $table->string('stage')->default('submission');
            $table->string('full_name');
            $table->string('telephone');
            $table->string('email');
            $table->string('age_range')->nullable();
            $table->string('country');
            $table->string('county_region');
            $table->string('town_community');
            $table->text('skills_experience')->nullable();
            $table->text('motivation_readiness')->nullable();
            $table->string('enterprise_name')->nullable();
            $table->text('problem_need')->nullable();
            $table->text('proposed_solution')->nullable();
            $table->text('target_customers')->nullable();
            $table->text('market_evidence')->nullable();
            $table->string('current_stage')->nullable();
            $table->text('business_model')->nullable();
            $table->text('competitors')->nullable();
            $table->text('operational_prospects')->nullable();
            $table->text('skills_needed')->nullable();
            $table->text('equipment_needed')->nullable();
            $table->string('estimated_startup_costs')->nullable();
            $table->string('estimated_operating_costs')->nullable();
            $table->json('support_types')->nullable();
            $table->decimal('amount_requested', 12, 2)->nullable();
            $table->text('support_justification')->nullable();
            $table->text('known_risks')->nullable();
            $table->text('legal_requirements')->nullable();
            $table->text('implementation_barriers')->nullable();
            $table->timestamp('privacy_accepted_at')->nullable();
            $table->timestamp('declaration_accepted_at')->nullable();
            $table->string('completeness_status')->nullable();
            $table->foreignId('assigned_assessor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('decision')->nullable();
            $table->text('decision_rationale')->nullable();
            $table->text('internal_decision_notes')->nullable();
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('decided_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'stage']);
            $table->index('email');
        });

        Schema::create('entrepreneurship_application_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('entrepreneurship_applications')->cascadeOnDelete();
            $table->string('disk')->default('local');
            $table->string('path');
            $table->string('original_name');
            $table->string('mime')->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->timestamps();
        });

        Schema::create('entrepreneurship_scoring_configs', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('version')->default(1);
            $table->string('name');
            $table->boolean('is_active')->default(false);
            $table->json('dimensions');
            $table->json('thresholds')->nullable();
            $table->boolean('auto_decision_enabled')->default(false);
            $table->timestamps();
        });

        Schema::create('entrepreneurship_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('entrepreneurship_applications')->cascadeOnDelete();
            $table->foreignId('scoring_config_id')->nullable()->constrained('entrepreneurship_scoring_configs')->nullOnDelete();
            $table->foreignId('assessor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status')->default('incomplete');
            $table->json('dimension_ratings')->nullable();
            $table->json('evidence')->nullable();
            $table->json('comments')->nullable();
            $table->json('follow_ups')->nullable();
            $table->decimal('total_score', 8, 2)->nullable();
            $table->text('recommendation')->nullable();
            $table->json('proposed_support')->nullable();
            $table->text('conditions')->nullable();
            $table->timestamps();
        });

        Schema::create('entrepreneurship_assessment_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained('entrepreneurship_assessments')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action');
            $table->json('changes')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('entrepreneurship_workflow_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('entrepreneurship_applications')->cascadeOnDelete();
            $table->string('from_stage')->nullable();
            $table->string('to_stage');
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('note')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('entrepreneurship_enterprise_development_plans', function (Blueprint $table) {
            $table->id();
            // Short FK name: MySQL identifier limit is 64 chars.
            $table->foreignId('application_id');
            $table->foreign('application_id', 'ent_edp_application_id_foreign')
                ->references('id')
                ->on('entrepreneurship_applications')
                ->cascadeOnDelete();
            $table->json('objectives')->nullable();
            $table->json('activities')->nullable();
            $table->json('support')->nullable();
            $table->json('responsibilities')->nullable();
            $table->json('milestones')->nullable();
            $table->json('review_dates')->nullable();
            $table->string('status')->default('draft');
            $table->timestamps();
        });

        Schema::create('entrepreneurship_edp_checkins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('edp_id')->constrained('entrepreneurship_enterprise_development_plans')->cascadeOnDelete();
            $table->timestamp('checked_at');
            $table->text('progress_notes')->nullable();
            $table->text('changes')->nullable();
            $table->text('intervention_notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('entrepreneurship_support_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('entrepreneurship_applications')->cascadeOnDelete();
            $table->json('support_types')->nullable();
            $table->decimal('amount', 12, 2)->nullable();
            $table->string('currency', 3)->default('USD');
            $table->json('disbursement')->nullable();
            $table->text('conditions')->nullable();
            $table->json('milestones')->nullable();
            $table->string('repayment_status')->nullable();
            $table->string('agreement_path')->nullable();
            $table->timestamp('agreement_accepted_at')->nullable();
            $table->string('status')->default('active');
            $table->json('change_log')->nullable();
            $table->timestamps();
        });

        Schema::create('entrepreneurship_access_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('subject_type');
            $table->unsignedBigInteger('subject_id');
            $table->string('action');
            $table->string('ip', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['subject_type', 'subject_id']);
        });

        Schema::create('entrepreneurship_notification_templates', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('subject');
            $table->text('body');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();

        DB::table('entrepreneurship_application_settings')->insert([
            'config' => json_encode(ApplicationFieldCatalog::defaultSettings()),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('entrepreneurship_notification_templates')->insert([
            [
                'key' => 'application_receipt',
                'subject' => 'We received your enterprise idea submission',
                'body' => "Hello {{full_name}},\n\nWe received your submission (reference {{reference}}). This confirms receipt only. Submission does not constitute approval or a promise of funding.\n\nME2 Entrepreneurship",
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'decision_outcome',
                'subject' => 'Update on your enterprise application {{reference}}',
                'body' => "Hello {{full_name}},\n\nYour application {{reference}} has an update: {{decision}}.\n\n{{applicant_message}}\n\nME2 Entrepreneurship",
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'info_request',
                'subject' => 'Further information needed for {{reference}}',
                'body' => "Hello {{full_name}},\n\nWe need further information for application {{reference}}:\n\n{{applicant_message}}\n\nME2 Entrepreneurship",
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'assessor_assigned',
                'subject' => 'Assessment assigned: {{reference}}',
                'body' => "You have been assigned to assess entrepreneurship application {{reference}}.\n\nME2 Entrepreneurship",
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('entrepreneurship_scoring_configs')->insert([
            'version' => 1,
            'name' => 'Default framework dimensions (weights pending ME2)',
            'is_active' => true,
            'dimensions' => json_encode([
                [
                    'key' => 'entrepreneur_readiness',
                    'label' => 'Entrepreneur readiness',
                    'weight' => 1,
                    'rating_labels' => ['Not assessed', 'Emerging', 'Developing', 'Ready'],
                    'rating_values' => [0, 1, 2, 3],
                ],
                [
                    'key' => 'opportunity',
                    'label' => 'Opportunity',
                    'weight' => 1,
                    'rating_labels' => ['Not assessed', 'Emerging', 'Developing', 'Ready'],
                    'rating_values' => [0, 1, 2, 3],
                ],
                [
                    'key' => 'enterprise_feasibility',
                    'label' => 'Enterprise feasibility',
                    'weight' => 1,
                    'rating_labels' => ['Not assessed', 'Emerging', 'Developing', 'Ready'],
                    'rating_values' => [0, 1, 2, 3],
                ],
                [
                    'key' => 'resources_support_need',
                    'label' => 'Resources and support need',
                    'weight' => 1,
                    'rating_labels' => ['Not assessed', 'Emerging', 'Developing', 'Ready'],
                    'rating_values' => [0, 1, 2, 3],
                ],
                [
                    'key' => 'risks_compliance',
                    'label' => 'Risks and compliance',
                    'weight' => 1,
                    'rating_labels' => ['Not assessed', 'Emerging', 'Developing', 'Ready'],
                    'rating_values' => [0, 1, 2, 3],
                ],
            ]),
            'thresholds' => json_encode(null),
            'auto_decision_enabled' => false,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('entrepreneurship_notification_templates');
        Schema::dropIfExists('entrepreneurship_access_logs');
        Schema::dropIfExists('entrepreneurship_support_records');
        Schema::dropIfExists('entrepreneurship_edp_checkins');
        Schema::dropIfExists('entrepreneurship_enterprise_development_plans');
        Schema::dropIfExists('entrepreneurship_workflow_events');
        Schema::dropIfExists('entrepreneurship_assessment_logs');
        Schema::dropIfExists('entrepreneurship_assessments');
        Schema::dropIfExists('entrepreneurship_scoring_configs');
        Schema::dropIfExists('entrepreneurship_application_attachments');
        Schema::dropIfExists('entrepreneurship_applications');
        Schema::dropIfExists('entrepreneurship_application_settings');
    }
};

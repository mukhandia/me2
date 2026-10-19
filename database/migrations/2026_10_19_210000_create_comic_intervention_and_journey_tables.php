<?php

use Database\Seeders\ComicInterventionRuleSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comic_intervention_rules', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('source');
            $table->foreignId('comic_category_id')->nullable()->constrained('comic_categories')->nullOnDelete();
            $table->foreignId('comic_level_id')->nullable()->constrained('comic_levels')->nullOnDelete();
            $table->decimal('min_score', 8, 2)->nullable();
            $table->decimal('max_score', 8, 2)->nullable();
            $table->text('problem');
            $table->text('objective');
            $table->text('recommended_action');
            $table->string('responsible');
            $table->text('required_resources');
            $table->string('estimated_duration');
            $table->string('priority_level');
            $table->text('target_outcome');
            $table->unsignedInteger('review_after_days')->default(90);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('comic_interventions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->constrained()->cascadeOnDelete();
            $table->foreignId('comic_assessment_id')->nullable()->constrained('comic_assessments')->nullOnDelete();
            $table->foreignId('comic_intervention_rule_id')->nullable()->constrained('comic_intervention_rules')->nullOnDelete();
            $table->foreignId('comic_category_id')->nullable()->constrained('comic_categories')->nullOnDelete();
            $table->string('name');
            $table->text('problem')->nullable();
            $table->text('objective')->nullable();
            $table->text('recommended_action')->nullable();
            $table->string('responsible')->nullable();
            $table->text('required_resources')->nullable();
            $table->string('estimated_duration')->nullable();
            $table->string('priority_level')->default('Medium');
            $table->text('target_outcome')->nullable();
            $table->string('status')->default('not_started');
            $table->unsignedTinyInteger('progress')->default(0);
            $table->date('review_date')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['church_id', 'status']);
        });

        Schema::create('comic_journeys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('phase');
            $table->unsignedTinyInteger('phase_number');
            $table->unsignedTinyInteger('automatic_phase');
            $table->unsignedTinyInteger('progress_percent')->default(0);
            $table->boolean('overridden')->default(false);
            $table->foreignId('overridden_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('overridden_at')->nullable();
            $table->timestamps();
        });

        (new ComicInterventionRuleSeeder)->run();
    }

    public function down(): void
    {
        Schema::dropIfExists('comic_journeys');
        Schema::dropIfExists('comic_interventions');
        Schema::dropIfExists('comic_intervention_rules');
    }
};

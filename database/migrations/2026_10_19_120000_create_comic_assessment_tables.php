<?php

use Database\Seeders\ComicFrameworkSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comic_levels', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('weight', 8, 2)->default(1);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('comic_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comic_level_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('weight', 8, 2)->default(1);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_technology_readiness')->default(false);
            $table->timestamps();
        });

        Schema::create('comic_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comic_category_id')->constrained()->cascadeOnDelete();
            $table->string('code')->nullable()->unique();
            $table->text('prompt');
            $table->text('help_text')->nullable();
            $table->decimal('weight', 8, 2)->default(1);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('comic_scale_options', function (Blueprint $table) {
            $table->id();
            $table->decimal('value', 8, 2)->unique();
            $table->string('label');
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('comic_thresholds', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('label');
            $table->string('comparison');
            $table->decimal('score', 8, 2);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('comic_recommendation_rules', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable()->unique();
            $table->foreignId('comic_category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('comic_level_id')->nullable()->constrained()->nullOnDelete();
            $table->string('kind')->index();
            $table->decimal('min_score', 8, 2);
            $table->decimal('max_score', 8, 2);
            $table->string('title');
            $table->text('body');
            $table->text('participation');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('comic_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status')->default('draft')->index();
            $table->decimal('overall_score', 8, 2)->nullable();
            $table->json('report')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['church_id', 'status']);
        });

        Schema::create('comic_assessment_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comic_assessment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('comic_question_id')->constrained()->restrictOnDelete();
            $table->decimal('score', 8, 2);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['comic_assessment_id', 'comic_question_id'], 'comic_responses_unique');
        });

        Schema::create('comic_assessment_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comic_assessment_id')->constrained()->cascadeOnDelete();
            $table->string('subject_type')->index();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('slug');
            $table->string('name');
            $table->decimal('score', 8, 2)->nullable();
            $table->decimal('weight', 8, 2)->nullable();
            $table->timestamps();

            $table->index(['comic_assessment_id', 'subject_type'], 'comic_scores_subject_index');
        });

        Schema::create('comic_assessment_shares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comic_assessment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('granted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('token')->unique();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->unique(['comic_assessment_id', 'user_id'], 'comic_shares_user_unique');
        });

        (new ComicFrameworkSeeder)->run();
    }

    public function down(): void
    {
        Schema::dropIfExists('comic_assessment_shares');
        Schema::dropIfExists('comic_assessment_scores');
        Schema::dropIfExists('comic_assessment_responses');
        Schema::dropIfExists('comic_assessments');
        Schema::dropIfExists('comic_recommendation_rules');
        Schema::dropIfExists('comic_thresholds');
        Schema::dropIfExists('comic_scale_options');
        Schema::dropIfExists('comic_questions');
        Schema::dropIfExists('comic_categories');
        Schema::dropIfExists('comic_levels');
    }
};

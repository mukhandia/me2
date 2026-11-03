<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('learning_attendance_records');
        Schema::dropIfExists('learning_attendance_sessions');
        Schema::dropIfExists('learning_quiz_attempts');
        Schema::dropIfExists('learning_assignment_submissions');
        Schema::dropIfExists('learning_lesson_progress');
        Schema::dropIfExists('learning_enrollments');
        Schema::dropIfExists('learning_quiz_questions');
        Schema::dropIfExists('learning_quizzes');
        Schema::dropIfExists('learning_assignments');
        Schema::dropIfExists('learning_resources');
        Schema::dropIfExists('learning_lessons');
        Schema::dropIfExists('learning_course_trainer');
        Schema::dropIfExists('learning_trainers');
        Schema::dropIfExists('learning_course_tag');
        Schema::dropIfExists('learning_courses');
        Schema::dropIfExists('learning_course_tags');
        Schema::dropIfExists('learning_course_categories');

        Schema::create('learning_course_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('assessment_category_key')->nullable()->index();
            $table->foreignId('comic_category_id')->nullable()->constrained('comic_categories')->nullOnDelete();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('learning_course_tags', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('assessment_category_key')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('learning_courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('learning_course_categories')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('summary', 500)->nullable();
            $table->text('description')->nullable();
            $table->string('programme_label')->nullable();
            $table->string('status')->default('draft')->index();
            $table->string('delivery_mode')->default('online')->index();
            $table->unsignedSmallInteger('duration_hours')->nullable();
            $table->unsignedTinyInteger('lessons_required_percent')->default(100);
            $table->boolean('require_quiz_pass')->default(true);
            $table->unsignedTinyInteger('quiz_pass_score')->default(70);
            $table->boolean('require_assignments')->default(false);
            $table->boolean('require_attendance')->default(false);
            $table->unsignedTinyInteger('attendance_required_percent')->nullable();
            $table->foreignId('church_id')->nullable()->constrained('churches')->nullOnDelete();
            $table->foreignId('hub_id')->nullable()->constrained('hubs')->nullOnDelete();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamp('archived_at')->nullable()->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('learning_course_tag', function (Blueprint $table) {
            $table->foreignId('course_id')->constrained('learning_courses')->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained('learning_course_tags')->cascadeOnDelete();
            $table->primary(['course_id', 'tag_id']);
        });

        Schema::create('learning_trainers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('email')->nullable();
            $table->text('bio')->nullable();
            $table->string('specialty')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->foreignId('church_id')->nullable()->constrained('churches')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('learning_course_trainer', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('learning_courses')->cascadeOnDelete();
            $table->foreignId('trainer_id')->constrained('learning_trainers')->cascadeOnDelete();
            $table->string('role')->default('lead');
            $table->timestamps();
            $table->unique(['course_id', 'trainer_id']);
        });

        Schema::create('learning_lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('learning_courses')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug');
            $table->unsignedInteger('position')->default(0);
            $table->string('type')->default('text');
            $table->string('video_url')->nullable();
            $table->text('body')->nullable();
            $table->unsignedSmallInteger('duration_minutes')->nullable();
            $table->boolean('is_required')->default(true);
            $table->timestamps();
            $table->unique(['course_id', 'slug']);
        });

        Schema::create('learning_resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('learning_courses')->cascadeOnDelete();
            $table->foreignId('lesson_id')->nullable()->constrained('learning_lessons')->nullOnDelete();
            $table->string('title');
            $table->string('kind')->default('pdf');
            $table->string('disk')->nullable();
            $table->string('path')->nullable();
            $table->string('external_url')->nullable();
            $table->string('mime_type')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::create('learning_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('learning_courses')->cascadeOnDelete();
            $table->foreignId('lesson_id')->nullable()->constrained('learning_lessons')->nullOnDelete();
            $table->string('title');
            $table->text('instructions')->nullable();
            $table->timestamp('due_at')->nullable();
            $table->unsignedSmallInteger('max_score')->default(100);
            $table->boolean('is_required')->default(true);
            $table->timestamps();
        });

        Schema::create('learning_quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('learning_courses')->cascadeOnDelete();
            $table->foreignId('lesson_id')->nullable()->constrained('learning_lessons')->nullOnDelete();
            $table->string('title');
            $table->unsignedTinyInteger('pass_score')->default(70);
            $table->boolean('is_required')->default(true);
            $table->timestamps();
        });

        Schema::create('learning_quiz_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained('learning_quizzes')->cascadeOnDelete();
            $table->text('prompt');
            $table->json('options');
            $table->unsignedTinyInteger('correct_index');
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::create('learning_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('learning_courses')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('church_id')->nullable()->constrained('churches')->nullOnDelete();
            $table->string('status')->default('registered')->index();
            $table->unsignedTinyInteger('progress_percent')->default(0);
            $table->timestamp('registered_at')->index();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable()->index();
            $table->timestamp('withdrawn_at')->nullable();
            $table->timestamps();
            $table->unique(['course_id', 'user_id']);
        });

        Schema::create('learning_lesson_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained('learning_enrollments')->cascadeOnDelete();
            $table->foreignId('lesson_id')->constrained('learning_lessons')->cascadeOnDelete();
            $table->string('status')->default('not_started')->index();
            $table->unsignedTinyInteger('watched_percent')->default(0);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['enrollment_id', 'lesson_id']);
        });

        Schema::create('learning_assignment_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained('learning_enrollments')->cascadeOnDelete();
            $table->foreignId('assignment_id')->constrained('learning_assignments')->cascadeOnDelete();
            $table->text('body');
            $table->unsignedSmallInteger('score')->nullable();
            $table->string('status')->default('submitted')->index();
            $table->timestamp('submitted_at');
            $table->timestamp('graded_at')->nullable();
            $table->foreignId('graded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['enrollment_id', 'assignment_id'], 'las_enrollment_assignment_unique');
        });

        Schema::create('learning_quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained('learning_enrollments')->cascadeOnDelete();
            $table->foreignId('quiz_id')->constrained('learning_quizzes')->cascadeOnDelete();
            $table->unsignedTinyInteger('score');
            $table->boolean('passed')->index();
            $table->json('answers');
            $table->timestamp('submitted_at')->index();
            $table->timestamps();
            $table->index(['enrollment_id', 'quiz_id']);
        });

        Schema::create('learning_attendance_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('learning_courses')->cascadeOnDelete();
            $table->foreignId('trainer_id')->nullable()->constrained('learning_trainers')->nullOnDelete();
            $table->string('title');
            $table->date('held_on')->index();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('learning_attendance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('learning_attendance_sessions')->cascadeOnDelete();
            $table->foreignId('enrollment_id')->constrained('learning_enrollments')->cascadeOnDelete();
            $table->string('status')->default('present');
            $table->timestamps();
            $table->unique(['session_id', 'enrollment_id']);
        });

        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->unique()->constrained('learning_enrollments')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('learning_courses')->cascadeOnDelete();
            $table->foreignId('church_id')->nullable()->constrained('churches')->nullOnDelete();
            $table->string('certificate_number')->unique();
            $table->string('verification_code', 16)->unique();
            $table->string('participant_name');
            $table->string('course_title');
            $table->string('programme_name');
            $table->timestamp('issued_at')->index();
            $table->string('pdf_path')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'issued_at']);
            $table->index(['course_id', 'issued_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('learning_attendance_records');
        Schema::dropIfExists('learning_attendance_sessions');
        Schema::dropIfExists('learning_quiz_attempts');
        Schema::dropIfExists('learning_assignment_submissions');
        Schema::dropIfExists('learning_lesson_progress');
        Schema::dropIfExists('learning_enrollments');
        Schema::dropIfExists('learning_quiz_questions');
        Schema::dropIfExists('learning_quizzes');
        Schema::dropIfExists('learning_assignments');
        Schema::dropIfExists('learning_resources');
        Schema::dropIfExists('learning_lessons');
        Schema::dropIfExists('learning_course_trainer');
        Schema::dropIfExists('learning_trainers');
        Schema::dropIfExists('learning_course_tag');
        Schema::dropIfExists('learning_courses');
        Schema::dropIfExists('learning_course_tags');
        Schema::dropIfExists('learning_course_categories');
    }
};

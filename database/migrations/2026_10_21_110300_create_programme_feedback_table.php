<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programme_feedback', function (Blueprint $table) {
            $table->id();
            $table->string('subject_type', 32)->index();
            $table->string('subject_key', 80);
            $table->foreignId('course_id')->nullable()->constrained('learning_courses')->cascadeOnDelete();
            $table->foreignId('comic_intervention_id')->nullable()->constrained('comic_interventions')->cascadeOnDelete();
            $table->foreignId('support_request_id')->nullable()->constrained('support_requests')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role', 32);
            $table->foreignId('church_id')->nullable()->constrained('churches')->nullOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->unsignedTinyInteger('effectiveness');
            $table->text('improvement_areas')->nullable();
            $table->text('comments')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'role', 'subject_key'], 'feedback_once_uq');
            $table->index(['subject_type', 'effectiveness'], 'feedback_type_effect_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programme_feedback');
    }
};

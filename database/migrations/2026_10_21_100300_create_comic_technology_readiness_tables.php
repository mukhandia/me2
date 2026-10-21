<?php

use Database\Seeders\ComicCapacitySeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comic_tech_areas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('comic_tech_rules', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('comic_tech_area_id')->nullable()->constrained('comic_tech_areas')->nullOnDelete();
            $table->decimal('min_score', 4, 2)->nullable();
            $table->decimal('max_score', 4, 2)->nullable();
            $table->string('title');
            $table->text('body');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('comic_tech_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status')->default('draft');
            $table->decimal('overall_score', 4, 2)->nullable();
            $table->json('recommendations')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['church_id', 'status'], 'tech_assessment_church_status_idx');
        });

        Schema::create('comic_tech_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comic_tech_assessment_id')->constrained('comic_tech_assessments', 'id', 'tech_resp_assessment_fk')->cascadeOnDelete();
            $table->foreignId('comic_tech_area_id')->constrained('comic_tech_areas', 'id', 'tech_resp_area_fk')->cascadeOnDelete();
            $table->unsignedTinyInteger('score');
            $table->timestamps();
            $table->unique(['comic_tech_assessment_id', 'comic_tech_area_id'], 'tech_response_area_uq');
        });

        (new ComicCapacitySeeder)->technology();
    }

    public function down(): void
    {
        Schema::dropIfExists('comic_tech_responses');
        Schema::dropIfExists('comic_tech_assessments');
        Schema::dropIfExists('comic_tech_rules');
        Schema::dropIfExists('comic_tech_areas');
    }
};

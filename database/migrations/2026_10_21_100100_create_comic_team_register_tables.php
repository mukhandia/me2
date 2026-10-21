<?php

use Database\Seeders\ComicCapacitySeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comic_team_roles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('comic_skill_areas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('comic_team_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('comic_team_role_id')->constrained('comic_team_roles')->restrictOnDelete();
            $table->string('name');
            $table->string('email')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['church_id', 'is_active'], 'team_member_church_active_idx');
        });

        Schema::create('comic_skill_ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comic_team_member_id')->constrained('comic_team_members')->cascadeOnDelete();
            $table->foreignId('comic_skill_area_id')->constrained('comic_skill_areas')->cascadeOnDelete();
            $table->unsignedTinyInteger('score');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['comic_team_member_id', 'comic_skill_area_id'], 'skill_rating_member_area_uq');
        });

        Schema::create('comic_cpd_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comic_team_member_id')->constrained('comic_team_members')->cascadeOnDelete();
            $table->string('title');
            $table->string('provider')->nullable();
            $table->date('completed_on')->nullable();
            $table->decimal('hours', 5, 1)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('comic_team_goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comic_team_member_id')->constrained('comic_team_members')->cascadeOnDelete();
            $table->string('title');
            $table->text('detail')->nullable();
            $table->date('target_date')->nullable();
            $table->string('status')->default('open');
            $table->text('review_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('comic_team_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comic_team_member_id')->constrained('comic_team_members')->cascadeOnDelete();
            $table->string('title');
            $table->date('occurred_on')->nullable();
            $table->text('notes')->nullable();
            $table->string('review_status')->default('logged');
            $table->text('review_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        (new ComicCapacitySeeder)->team();
    }

    public function down(): void
    {
        Schema::dropIfExists('comic_team_activities');
        Schema::dropIfExists('comic_team_goals');
        Schema::dropIfExists('comic_cpd_records');
        Schema::dropIfExists('comic_skill_ratings');
        Schema::dropIfExists('comic_team_members');
        Schema::dropIfExists('comic_skill_areas');
        Schema::dropIfExists('comic_team_roles');
    }
};

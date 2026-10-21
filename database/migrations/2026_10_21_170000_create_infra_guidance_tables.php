<?php

use Database\Seeders\InfraGuidanceSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('infra_guide_partners');
        Schema::dropIfExists('infra_guidance');

        Schema::create('infra_guidance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comic_infra_area_id')
                ->unique('infra_guide_area_uq')
                ->constrained('comic_infra_areas', 'id', 'infra_guide_area_fk')
                ->cascadeOnDelete();
            $table->text('purpose');
            $table->json('checklist');
            $table->json('use_cases');
            $table->json('equipment');
            $table->json('skills');
            $table->json('pathway');
            $table->json('match_slugs')->nullable();
            $table->boolean('is_active')->default(true)->index('infra_guide_active_idx');
            $table->timestamps();
        });

        Schema::create('infra_guide_partners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('infra_guidance_id')
                ->constrained('infra_guidance', 'id', 'infra_gp_guide_fk')
                ->cascadeOnDelete();
            $table->foreignId('partnership_application_id')
                ->nullable()
                ->constrained('partnership_applications', 'id', 'infra_gp_partner_fk')
                ->nullOnDelete();
            $table->foreignId('expert_profile_id')
                ->nullable()
                ->constrained('expert_profiles', 'id', 'infra_gp_expert_fk')
                ->nullOnDelete();
            $table->boolean('is_approved')->default(false)->index('infra_gp_approved_idx');
            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users', 'id', 'infra_gp_reviewer_fk')
                ->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->unique(['infra_guidance_id', 'partnership_application_id'], 'infra_gp_partner_uq');
            $table->unique(['infra_guidance_id', 'expert_profile_id'], 'infra_gp_expert_uq');
        });

        (new InfraGuidanceSeeder)->run();
    }

    public function down(): void
    {
        Schema::dropIfExists('infra_guide_partners');
        Schema::dropIfExists('infra_guidance');
    }
};

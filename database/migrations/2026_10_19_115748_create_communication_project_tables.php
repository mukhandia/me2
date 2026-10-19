<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('communication_project_templates', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->text('campaign_objective');
            $table->text('target_audience');
            $table->text('key_message');
            $table->json('communication_channels');
            $table->text('content_plan');
            $table->string('responsible_team')->nullable();
            $table->text('timeline_notes')->nullable();
            $table->text('budget_notes')->nullable();
            $table->json('performance_indicators');
            $table->timestamps();
        });

        Schema::create('communication_projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedBigInteger('hub_id')->nullable();
            $table->foreignId('template_id')->nullable()->constrained('communication_project_templates')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('status')->default('planning');
            $table->text('campaign_objective');
            $table->text('target_audience');
            $table->text('key_message');
            $table->json('communication_channels');
            $table->text('content_plan');
            $table->text('responsible_team');
            $table->date('timeline_start')->nullable();
            $table->date('timeline_end')->nullable();
            $table->text('timeline_notes')->nullable();
            $table->decimal('budget_amount', 12, 2)->nullable();
            $table->string('budget_currency', 3)->default('KES');
            $table->text('budget_notes')->nullable();
            $table->json('performance_indicators');
            $table->text('results')->nullable();
            $table->timestamps();

            $table->index(['church_id', 'status']);
            $table->index('hub_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('communication_projects');
        Schema::dropIfExists('communication_project_templates');
    }
};

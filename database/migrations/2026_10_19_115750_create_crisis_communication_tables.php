<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crisis_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->nullable()->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('hub_id')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('status')->default('draft');
            $table->text('purpose')->nullable();
            $table->string('spokesperson')->nullable();
            $table->text('holding_statement')->nullable();
            $table->text('internal_alert_process')->nullable();
            $table->text('audience_notes')->nullable();
            $table->timestamps();

            $table->index(['church_id', 'status']);
            $table->index('hub_id');
        });

        Schema::create('crisis_checklist_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('crisis_plan_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->text('details')->nullable();
            $table->boolean('is_complete')->default(false);
            $table->foreignId('completed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('crisis_emergency_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->nullable()->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('hub_id')->nullable();
            $table->foreignId('crisis_plan_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('role');
            $table->string('organization')->nullable();
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('availability')->nullable();
            $table->unsignedSmallInteger('priority')->default(1);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['church_id', 'priority']);
            $table->index('hub_id');
        });

        Schema::create('crisis_approval_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->nullable()->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('hub_id')->nullable();
            $table->foreignId('crisis_plan_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('level');
            $table->string('title');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('responsibility');
            $table->timestamps();

            $table->index(['church_id', 'level']);
        });

        Schema::create('crisis_response_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->nullable()->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('hub_id')->nullable();
            $table->string('title');
            $table->string('channel');
            $table->string('scenario');
            $table->text('body');
            $table->timestamps();

            $table->index('church_id');
            $table->index('hub_id');
        });

        Schema::create('crisis_guidelines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->nullable()->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('hub_id')->nullable();
            $table->string('kind');
            $table->string('title');
            $table->text('body');
            $table->timestamps();

            $table->index(['church_id', 'kind']);
            $table->index('hub_id');
        });

        Schema::create('crisis_incidents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedBigInteger('hub_id')->nullable();
            $table->foreignId('crisis_plan_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('logged_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('severity');
            $table->string('status')->default('open');
            $table->timestamp('occurred_at');
            $table->string('location')->nullable();
            $table->json('channels_affected')->nullable();
            $table->text('actions_taken')->nullable();
            $table->timestamps();

            $table->index(['church_id', 'status']);
            $table->index('hub_id');
        });

        Schema::create('crisis_incident_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('crisis_incident_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('entry');
            $table->timestamps();
        });

        Schema::create('crisis_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('crisis_incident_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('conducted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('conducted_at');
            $table->text('summary');
            $table->text('what_worked')->nullable();
            $table->text('what_to_improve')->nullable();
            $table->text('follow_up_actions')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crisis_reviews');
        Schema::dropIfExists('crisis_incident_logs');
        Schema::dropIfExists('crisis_incidents');
        Schema::dropIfExists('crisis_guidelines');
        Schema::dropIfExists('crisis_response_templates');
        Schema::dropIfExists('crisis_approval_steps');
        Schema::dropIfExists('crisis_emergency_contacts');
        Schema::dropIfExists('crisis_checklist_items');
        Schema::dropIfExists('crisis_plans');
    }
};

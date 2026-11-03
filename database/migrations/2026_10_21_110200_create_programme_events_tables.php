<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programme_events', function (Blueprint $table) {
            $table->id();
            $table->string('type', 40)->index();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('summary', 500)->nullable();
            $table->text('description')->nullable();
            $table->dateTime('starts_at')->index();
            $table->dateTime('ends_at')->nullable();
            $table->string('location')->nullable();
            $table->foreignId('hub_id')->nullable()->constrained('hubs')->nullOnDelete();
            $table->foreignId('course_id')->nullable()->constrained('learning_courses')->nullOnDelete();
            $table->foreignId('hub_event_id')->nullable()->constrained('hub_events')->nullOnDelete();
            $table->foreignId('hub_calendar_entry_id')->nullable()->constrained('hub_calendar_entries')->nullOnDelete();
            $table->string('status', 20)->default('published')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique('hub_event_id', 'prog_event_hub_event_uq');
            $table->unique('hub_calendar_entry_id', 'prog_event_hub_cal_uq');
        });

        Schema::create('programme_event_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('subject_key', 80);
            $table->foreignId('programme_event_id')->nullable()->constrained('programme_events')->cascadeOnDelete();
            $table->foreignId('hub_event_id')->nullable()->constrained('hub_events')->cascadeOnDelete();
            $table->foreignId('hub_calendar_entry_id')->nullable()->constrained('hub_calendar_entries')->cascadeOnDelete();
            $table->foreignId('church_id')->nullable()->constrained('churches')->nullOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'subject_key'], 'event_reg_user_subject_uq');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programme_event_registrations');
        Schema::dropIfExists('programme_events');
    }
};

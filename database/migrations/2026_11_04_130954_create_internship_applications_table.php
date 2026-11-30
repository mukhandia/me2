<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internship_applications', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email')->index();
            $table->string('phone')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->string('education_status');
            $table->string('institution')->nullable();
            $table->string('field_of_study')->nullable();
            $table->string('area_of_interest');
            $table->string('availability');
            $table->string('preferred_start')->nullable();
            $table->unsignedTinyInteger('hours_per_week')->nullable();
            $table->string('church_affiliation')->nullable();
            $table->text('motivation');
            $table->text('skills_experience');
            $table->text('learning_goals');
            $table->string('reference_name')->nullable();
            $table->string('reference_email')->nullable();
            $table->string('reference_relationship')->nullable();
            $table->boolean('consent')->default(false);
            $table->string('status')->default('pending')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internship_applications');
    }
};

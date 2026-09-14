<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('children', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('programme')->default('Education')->index();
            $table->string('school')->nullable();
            $table->string('grade')->nullable();
            $table->unsignedTinyInteger('attendance_percent')->default(0);
            $table->unsignedTinyInteger('health_percent')->default(0);
            $table->unsignedTinyInteger('mentorship_percent')->default(0);
            $table->string('photo_path')->nullable();
            $table->text('bio')->nullable();
            $table->string('status')->default('awaiting_match')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('children');
    }
};

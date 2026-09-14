<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_monitoring_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained()->cascadeOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('term_label')->index();
            $table->string('subject')->nullable();
            $table->unsignedTinyInteger('attendance_percent')->nullable();
            $table->unsignedTinyInteger('score')->nullable();
            $table->unsignedTinyInteger('monitoring_percent')->nullable();
            $table->text('notes')->nullable();
            $table->date('recorded_on')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['child_id', 'term_label']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_monitoring_entries');
    }
};

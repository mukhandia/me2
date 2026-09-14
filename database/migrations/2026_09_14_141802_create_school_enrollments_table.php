<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained()->cascadeOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('school_name');
            $table->string('grade_level')->nullable();
            $table->string('status')->default('enrolled')->index();
            $table->date('enrollment_date')->nullable();
            $table->date('ended_at')->nullable();
            $table->text('placement_notes')->nullable();
            $table->string('term_label')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['child_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_enrollments');
    }
};

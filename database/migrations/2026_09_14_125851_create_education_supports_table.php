<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('education_supports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained()->cascadeOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('school_name');
            $table->string('grade_level')->nullable();
            $table->string('enrollment_status')->default('enrolled')->index();
            $table->date('enrollment_date')->nullable();
            $table->string('placement_notes')->nullable();
            $table->decimal('school_fees_amount', 12, 2)->nullable();
            $table->string('school_fees_status')->default('pending')->index();
            $table->string('welfare_status')->nullable();
            $table->string('health_status')->nullable();
            $table->string('counselling_status')->nullable();
            $table->unsignedTinyInteger('academic_monitoring_percent')->default(0);
            $table->text('support_notes')->nullable();
            $table->string('term_label')->nullable()->index();
            $table->timestamps();

            $table->index(['child_id', 'term_label']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('education_supports');
    }
};

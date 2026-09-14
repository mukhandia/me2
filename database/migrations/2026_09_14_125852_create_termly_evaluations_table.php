<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('termly_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained()->cascadeOnDelete();
            $table->foreignId('education_support_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('prepared_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('term_label')->index();
            $table->unsignedTinyInteger('academic_score')->nullable();
            $table->unsignedTinyInteger('attendance_percent')->nullable();
            $table->unsignedTinyInteger('welfare_score')->nullable();
            $table->unsignedTinyInteger('health_score')->nullable();
            $table->unsignedTinyInteger('counselling_score')->nullable();
            $table->text('summary')->nullable();
            $table->text('recommendations')->nullable();
            $table->json('snapshot')->nullable();
            $table->timestamp('evaluated_at')->nullable()->index();
            $table->timestamps();

            $table->unique(['child_id', 'term_label']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('termly_evaluations');
    }
};

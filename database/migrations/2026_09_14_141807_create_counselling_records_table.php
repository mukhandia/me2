<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('counselling_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained()->cascadeOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('session_date');
            $table->string('counsellor')->nullable();
            $table->string('status')->default('completed')->index();
            $table->text('notes')->nullable();
            $table->text('follow_up')->nullable();
            $table->date('follow_up_date')->nullable();
            $table->string('term_label')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['child_id', 'session_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('counselling_records');
    }
};

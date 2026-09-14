<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('welfare_support_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained()->cascadeOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('recorded_on');
            $table->string('category')->index();
            $table->string('status')->default('open')->index();
            $table->text('notes')->nullable();
            $table->string('term_label')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['child_id', 'recorded_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('welfare_support_records');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('safeguarding_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('reported_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reference_code')->unique();
            $table->string('category')->index();
            $table->string('severity')->default('confidential')->index();
            $table->string('status')->default('open')->index();
            $table->timestamp('occurred_at')->nullable();
            $table->text('summary');
            $table->text('actions_taken')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('safeguarding_records');
    }
};

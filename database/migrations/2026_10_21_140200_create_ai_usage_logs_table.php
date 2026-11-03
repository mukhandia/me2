<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_usage_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('church_id')->nullable()->constrained('churches')->nullOnDelete();
            $table->foreignId('content_item_id')->nullable()->constrained('content_items')->nullOnDelete();
            $table->string('task', 40);
            $table->string('driver', 40);
            $table->string('label', 40);
            $table->text('input_excerpt');
            $table->text('output_excerpt');
            $table->timestamps();

            $table->index(['user_id', 'created_at'], 'ai_usage_user_idx');
            $table->index(['church_id', 'task'], 'ai_usage_church_task_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_usage_logs');
    }
};

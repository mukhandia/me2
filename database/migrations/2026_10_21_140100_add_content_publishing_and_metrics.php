<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('content_items', function (Blueprint $table) {
            $table->boolean('ai_generated')->default(false);
            $table->string('ai_task', 40)->nullable();
            $table->timestamp('human_approved_at')->nullable();
            $table->timestamp('schedule_reminded_at')->nullable();
        });

        Schema::create('content_metrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('content_item_id')->constrained('content_items')->cascadeOnDelete();
            $table->string('channel', 80);
            $table->unsignedInteger('reach')->default(0);
            $table->unsignedInteger('engagement')->default(0);
            $table->unsignedInteger('clicks')->default(0);
            $table->date('recorded_on');
            $table->string('source', 20)->default('manual');
            $table->json('import_payload')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['content_item_id', 'recorded_on'], 'content_metric_lookup_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_metrics');

        Schema::table('content_items', function (Blueprint $table) {
            $table->dropColumn(['ai_generated', 'ai_task', 'human_approved_at', 'schedule_reminded_at']);
        });
    }
};

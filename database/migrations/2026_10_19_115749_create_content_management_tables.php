<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedBigInteger('hub_id')->nullable();
            $table->foreignId('communication_project_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('channel');
            $table->string('audience')->nullable();
            $table->text('summary')->nullable();
            $table->text('body')->nullable();
            $table->string('status')->default('idea');
            $table->timestamp('scheduled_for')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->text('analytics_notes')->nullable();
            $table->timestamps();

            $table->index(['church_id', 'status']);
            $table->index('scheduled_for');
            $table->index('hub_id');
        });

        Schema::create('content_transitions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('content_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('from_status');
            $table->string('to_status');
            $table->string('action');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['content_item_id', 'action']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_transitions');
        Schema::dropIfExists('content_items');
    }
};

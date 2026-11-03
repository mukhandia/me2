<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('programme_events', function (Blueprint $table) {
            $table->string('layer', 32)->default('comic')->index('prog_event_layer_idx');
            $table->foreignId('church_id')->nullable()->constrained('churches')->nullOnDelete();
            $table->boolean('is_public')->default(true);
        });

        Schema::create('mentorship_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('support_request_id')->constrained()->cascadeOnDelete();
            $table->string('title')->nullable();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at')->nullable();
            $table->string('location')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index('starts_at', 'mentor_session_start_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mentorship_sessions');

        Schema::table('programme_events', function (Blueprint $table) {
            $table->dropConstrainedForeignId('church_id');
            $table->dropIndex('prog_event_layer_idx');
            $table->dropColumn(['layer', 'is_public']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sermon_packs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->nullable()->constrained('churches')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('source', 20);
            $table->text('transcript');
            $table->string('audio_path')->nullable();
            $table->string('audio_original_name')->nullable();
            $table->string('language', 40)->nullable();
            $table->timestamps();

            $table->index('church_id', 'sermon_pack_church_idx');
        });

        Schema::table('content_items', function (Blueprint $table) {
            $table->foreignId('sermon_pack_id')->nullable()->constrained('sermon_packs')->nullOnDelete();
            $table->index('sermon_pack_id', 'content_sermon_pack_idx');
        });

        Schema::create('audience_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->constrained('churches')->cascadeOnDelete();
            $table->string('name', 80);
            $table->timestamps();

            $table->unique(['church_id', 'name'], 'aud_grp_name_uq');
        });

        Schema::create('audience_observations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->constrained('churches')->cascadeOnDelete();
            $table->foreignId('audience_group_id')->nullable()->constrained('audience_groups')->nullOnDelete();
            $table->string('channel', 80);
            $table->string('content_type', 80);
            $table->string('campaign', 120)->nullable();
            $table->unsignedInteger('reach')->default(0);
            $table->unsignedInteger('engagement')->default(0);
            $table->unsignedInteger('clicks')->default(0);
            $table->date('recorded_on');
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['church_id', 'recorded_on'], 'aud_obs_church_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audience_observations');
        Schema::dropIfExists('audience_groups');

        Schema::table('content_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('sermon_pack_id');
        });

        Schema::dropIfExists('sermon_packs');
    }
};

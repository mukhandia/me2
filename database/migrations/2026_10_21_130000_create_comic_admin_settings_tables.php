<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comic_role_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('role_key');
            $table->string('label')->nullable();
            $table->text('summary')->nullable();
            $table->boolean('is_custom')->default(false);
            $table->json('permissions');
            $table->timestamps();

            $table->unique('role_key', 'comic_role_profiles_key_uq');
        });

        Schema::create('comic_content_blocks', function (Blueprint $table) {
            $table->id();
            $table->string('block_key');
            $table->text('body');
            $table->timestamps();

            $table->unique('block_key', 'comic_content_blocks_key_uq');
        });

        Schema::create('comic_report_settings', function (Blueprint $table) {
            $table->id();
            $table->string('level');
            $table->string('title')->nullable();
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();

            $table->unique('level', 'comic_report_settings_level_uq');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comic_report_settings');
        Schema::dropIfExists('comic_content_blocks');
        Schema::dropIfExists('comic_role_profiles');
    }
};

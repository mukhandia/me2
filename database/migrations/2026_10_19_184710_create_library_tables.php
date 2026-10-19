<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('library_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('library_tags', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('library_resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('library_category_id')->constrained()->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->text('body')->nullable();
            $table->string('type')->index();
            $table->string('file_path')->nullable();
            $table->string('external_url')->nullable();
            $table->boolean('is_published')->default(false)->index();
            $table->string('access_mode')->default('open')->index();
            $table->timestamps();
        });

        Schema::create('library_resource_tag', function (Blueprint $table) {
            $table->foreignId('library_resource_id')->constrained()->cascadeOnDelete();
            $table->foreignId('library_tag_id')->constrained()->cascadeOnDelete();

            $table->primary(['library_resource_id', 'library_tag_id']);
        });

        Schema::create('library_access_grants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('library_resource_id')->constrained()->cascadeOnDelete();
            $table->string('grant_type')->index();
            $table->string('role')->nullable()->index();
            $table->foreignId('hub_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('church_id')->nullable()->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('hub_library_resource', function (Blueprint $table) {
            $table->foreignId('hub_id')->constrained()->cascadeOnDelete();
            $table->foreignId('library_resource_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->primary(['hub_id', 'library_resource_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hub_library_resource');
        Schema::dropIfExists('library_access_grants');
        Schema::dropIfExists('library_resource_tag');
        Schema::dropIfExists('library_resources');
        Schema::dropIfExists('library_tags');
        Schema::dropIfExists('library_categories');
    }
};

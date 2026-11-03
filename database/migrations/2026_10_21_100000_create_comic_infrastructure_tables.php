<?php

use Database\Seeders\ComicCapacitySeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comic_infra_areas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('comic_infra_ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->constrained()->cascadeOnDelete();
            $table->foreignId('comic_infra_area_id')->constrained('comic_infra_areas')->cascadeOnDelete();
            $table->string('status');
            $table->text('notes')->nullable();
            $table->foreignId('rated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['church_id', 'comic_infra_area_id'], 'infra_rating_church_area_uq');
        });

        (new ComicCapacitySeeder)->infrastructure();
    }

    public function down(): void
    {
        Schema::dropIfExists('comic_infra_ratings');
        Schema::dropIfExists('comic_infra_areas');
    }
};

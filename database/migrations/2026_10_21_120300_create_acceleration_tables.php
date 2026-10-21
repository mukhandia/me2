<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('acceleration_technologies');
        Schema::dropIfExists('acceleration_categories');

        Schema::create('acceleration_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_active')->default(true)->index('accel_category_active_idx');
            $table->timestamps();
        });

        Schema::create('acceleration_technologies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('acceleration_category_id')
                ->constrained('acceleration_categories', 'id', 'accel_tech_category_fk')
                ->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->text('body')->nullable();
            $table->json('applications')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_published')->default(false)->index('accel_tech_published_idx');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('acceleration_technologies');
        Schema::dropIfExists('acceleration_categories');
    }
};

<?php

use Database\Seeders\ComicCapacitySeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comic_maturity_weights', function (Blueprint $table) {
            $table->id();
            $table->string('dimension')->unique();
            $table->string('label');
            $table->decimal('weight', 8, 2)->default(1);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('comic_maturity_stages', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('min_score', 8, 2)->default(0);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        (new ComicCapacitySeeder)->maturity();
    }

    public function down(): void
    {
        Schema::dropIfExists('comic_maturity_stages');
        Schema::dropIfExists('comic_maturity_weights');
    }
};

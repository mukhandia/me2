<?php

use Database\Seeders\ComicCapacitySeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comic_programme_stages', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->unsignedTinyInteger('phase_number')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('threshold')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        (new ComicCapacitySeeder)->stages();
    }

    public function down(): void
    {
        Schema::dropIfExists('comic_programme_stages');
    }
};

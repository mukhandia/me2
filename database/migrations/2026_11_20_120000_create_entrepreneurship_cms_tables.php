<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entrepreneurship_content_blocks', function (Blueprint $table) {
            $table->id();
            $table->string('block_key')->unique();
            $table->text('body');
            $table->timestamps();
        });

        Schema::create('entrepreneurship_impact_indicators', function (Blueprint $table) {
            $table->id();
            $table->string('indicator_key')->unique();
            $table->string('group_key');
            $table->string('label');
            $table->string('value')->nullable();
            $table->boolean('is_public')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['group_key', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entrepreneurship_impact_indicators');
        Schema::dropIfExists('entrepreneurship_content_blocks');
    }
};

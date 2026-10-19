<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('toolkit_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('delivery')->default('download')->index();
            $table->string('file_path')->nullable();
            $table->json('schema')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('toolkit_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('toolkit_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('church_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->json('answers');
            $table->string('status')->default('draft')->index();
            $table->timestamps();

            $table->unique(['toolkit_item_id', 'church_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('toolkit_submissions');
        Schema::dropIfExists('toolkit_items');
    }
};

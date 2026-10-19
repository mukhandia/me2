<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comic_role_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role')->index();
            $table->unsignedBigInteger('church_id')->nullable()->index();
            $table->unsignedBigInteger('region_id')->nullable()->index();
            $table->unsignedBigInteger('hub_id')->nullable()->index();
            $table->unsignedBigInteger('denomination_id')->nullable()->index();
            $table->timestamps();

            $table->unique(['user_id', 'role']);
        });

        Schema::create('comic_scope_links', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('church_id')->nullable()->index();
            $table->unsignedBigInteger('region_id')->nullable()->index();
            $table->unsignedBigInteger('hub_id')->nullable()->index();
            $table->unsignedBigInteger('denomination_id')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('comic_applications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('church_name');
            $table->text('message')->nullable();
            $table->string('status')->default('pending')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comic_applications');
        Schema::dropIfExists('comic_scope_links');
        Schema::dropIfExists('comic_role_assignments');
    }
};

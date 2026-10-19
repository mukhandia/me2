<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('communication_access_grants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('scope');
            $table->foreignId('church_id')->nullable()->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('hub_id')->nullable();
            $table->json('permissions');
            $table->timestamps();

            $table->index(['user_id', 'scope']);
            $table->index('hub_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('communication_access_grants');
    }
};

<?php

use App\Comic\ComicEightStepMigration;
use Database\Seeders\ComicCapacitySeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comic_team_capacity_weights', function (Blueprint $table) {
            $table->id();
            $table->string('dimension')->unique('team_capacity_dimension_uq');
            $table->string('label');
            $table->decimal('weight', 8, 2)->default(1);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('comic_passport_shares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->constrained('churches', 'id', 'passport_share_church_fk')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users', 'id', 'passport_share_user_fk')->cascadeOnDelete();
            $table->foreignId('granted_by')->nullable()->constrained('users', 'id', 'passport_share_grantor_fk')->nullOnDelete();
            $table->string('token', 48)->unique('passport_share_token_uq');
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->unique(['church_id', 'user_id'], 'passport_share_church_user_uq');
        });

        (new ComicCapacitySeeder)->capacityWeights();
        (new ComicEightStepMigration)->migrate();
    }

    public function down(): void
    {
        Schema::dropIfExists('comic_passport_shares');
        Schema::dropIfExists('comic_team_capacity_weights');
    }
};

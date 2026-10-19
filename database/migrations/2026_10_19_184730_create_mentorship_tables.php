<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('support_match_suggestions');
        Schema::dropIfExists('support_requests');
        Schema::dropIfExists('expert_expertises');
        Schema::dropIfExists('expert_profiles');

        Schema::create('expert_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('region_id')->nullable()->constrained()->nullOnDelete();
            $table->string('support_capacity')->index();
            $table->string('availability')->default('available')->index();
            $table->boolean('is_approved')->default(false)->index();
            $table->text('bio')->nullable();
            $table->timestamps();
        });

        Schema::create('expert_expertises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expert_profile_id')->constrained()->cascadeOnDelete();
            $table->string('area')->index();
            $table->boolean('is_primary')->default(false);
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();

            $table->unique(['expert_profile_id', 'area']);
        });

        Schema::create('support_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('area')->index();
            $table->foreignId('region_id')->nullable()->constrained()->nullOnDelete();
            $table->string('location')->nullable();
            $table->text('details')->nullable();
            $table->string('status')->default('open')->index();
            $table->foreignId('assigned_expert_profile_id')->nullable()->constrained('expert_profiles')->nullOnDelete();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('support_match_suggestions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('support_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('expert_profile_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('rank');
            $table->unsignedInteger('expertise_rank');
            $table->unsignedInteger('region_rank');
            $table->unsignedInteger('availability_rank');
            $table->timestamps();

            $table->unique(['support_request_id', 'expert_profile_id'], 'sms_request_expert_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('support_match_suggestions');
        Schema::dropIfExists('support_requests');
        Schema::dropIfExists('expert_expertises');
        Schema::dropIfExists('expert_profiles');
    }
};

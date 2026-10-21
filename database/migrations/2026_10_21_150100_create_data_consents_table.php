<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_consents', function (Blueprint $table) {
            $table->id();
            $table->string('consentable_type');
            $table->unsignedBigInteger('consentable_id');
            $table->string('purpose', 40);
            $table->string('version', 40);
            $table->timestamp('accepted_at');
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->foreignId('accepted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['consentable_type', 'consentable_id'], 'consents_subject_idx');
            $table->index(['purpose', 'version'], 'consents_purpose_version_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_consents');
    }
};

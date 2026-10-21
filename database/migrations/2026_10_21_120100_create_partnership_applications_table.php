<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('partnership_applications');

        Schema::create('partnership_applications', function (Blueprint $table) {
            $table->id();
            $table->string('organization_name');
            $table->string('contact_name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('partner_type')->index('partner_app_type_idx');
            $table->string('website')->nullable();
            $table->string('country')->nullable();
            $table->string('region')->nullable();
            $table->text('proposal');
            $table->string('status')->default('pending')->index('partner_app_status_idx');
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users', 'id', 'partner_app_reviewer_fk')
                ->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partnership_applications');
    }
};

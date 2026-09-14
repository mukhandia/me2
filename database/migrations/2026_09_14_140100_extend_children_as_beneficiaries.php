<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Children remain the education-beneficiary records (no table rename).
     * Soft deletes and optional portal user link support privacy + beneficiary login.
     */
    public function up(): void
    {
        Schema::table('children', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->date('date_of_birth')->nullable()->after('last_name');
            $table->string('guardian_name')->nullable()->after('bio');
            $table->string('location')->nullable()->after('guardian_name');
            $table->softDeletes();

            $table->unique('user_id');
        });
    }

    public function down(): void
    {
        Schema::table('children', function (Blueprint $table) {
            $table->dropUnique(['user_id']);
            $table->dropConstrainedForeignId('user_id');
            $table->dropSoftDeletes();
            $table->dropColumn(['date_of_birth', 'guardian_name', 'location']);
        });
    }
};

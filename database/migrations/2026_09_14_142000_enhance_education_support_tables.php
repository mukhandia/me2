<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('education_supports', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('termly_evaluations', function (Blueprint $table) {
            $table->text('welfare_summary')->nullable()->after('counselling_score');
            $table->text('health_summary')->nullable()->after('welfare_summary');
            $table->text('counselling_summary')->nullable()->after('health_summary');
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('termly_evaluations', function (Blueprint $table) {
            $table->dropColumn(['welfare_summary', 'health_summary', 'counselling_summary']);
            $table->dropSoftDeletes();
        });

        Schema::table('education_supports', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};

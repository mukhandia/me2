<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('learning_courses', function (Blueprint $table) {
            $table->string('framework_level', 32)->nullable()->index('learn_courses_level_idx');
        });
    }

    public function down(): void
    {
        Schema::table('learning_courses', function (Blueprint $table) {
            $table->dropIndex('learn_courses_level_idx');
            $table->dropColumn('framework_level');
        });
    }
};

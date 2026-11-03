<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Raw statements avoid a SQLite grammar quoting issue with dropColumn.
        if (Schema::hasColumn('users', 'locale')) {
            DB::statement('ALTER TABLE users DROP COLUMN locale');
        }

        if (Schema::hasColumn('users', 'low_data_mode')) {
            DB::statement('ALTER TABLE users DROP COLUMN low_data_mode');
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('locale', 8)->nullable();
            $table->boolean('low_data_mode')->default(false);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('children') || Schema::hasColumn('children', 'matched_at')) {
            return;
        }

        Schema::table('children', function (Blueprint $table) {
            // Prefer after approved_at when present; otherwise after status (always on children).
            $after = Schema::hasColumn('children', 'approved_at') ? 'approved_at' : 'status';
            $table->timestamp('matched_at')->nullable()->after($after);
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('children') || ! Schema::hasColumn('children', 'matched_at')) {
            return;
        }

        Schema::table('children', function (Blueprint $table) {
            $table->dropColumn('matched_at');
        });
    }
};

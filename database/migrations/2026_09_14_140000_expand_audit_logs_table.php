<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->string('event')->nullable()->after('action')->index();
            $table->nullableMorphs('auditable');
            $table->json('old_values')->nullable()->after('auditable_id');
            $table->json('new_values')->nullable()->after('old_values');
            $table->string('ip_address', 45)->nullable()->after('new_values');
            $table->text('user_agent')->nullable()->after('ip_address');
        });
    }

    public function down(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropMorphs('auditable');
            $table->dropColumn(['event', 'old_values', 'new_values', 'ip_address', 'user_agent']);
        });
    }
};

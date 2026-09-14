<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('children', function (Blueprint $table) {
            $table->string('public_slug')->nullable()->unique()->after('status');
            $table->boolean('is_featured')->default(false)->after('public_slug');
            $table->boolean('photo_consent')->default(false)->after('is_featured');
            $table->string('community_name')->nullable()->after('location');
            $table->text('scout_notes')->nullable()->after('community_name');
            $table->text('needs_assessment')->nullable()->after('scout_notes');
            $table->text('profile_notes')->nullable()->after('needs_assessment');
            $table->text('intake_notes')->nullable()->after('profile_notes');
            $table->text('public_story')->nullable()->after('bio');
            $table->string('rejection_reason')->nullable()->after('intake_notes');
            $table->timestamp('scouted_at')->nullable()->after('rejection_reason');
            $table->timestamp('assessed_at')->nullable()->after('scouted_at');
            $table->timestamp('profiled_at')->nullable()->after('assessed_at');
            $table->timestamp('reviewed_at')->nullable()->after('profiled_at');
            $table->timestamp('approved_at')->nullable()->after('reviewed_at');
            $table->foreignId('intake_owner_id')->nullable()->after('approved_at')->constrained('users')->nullOnDelete();
            $table->index(['is_featured', 'status']);
        });

        Schema::table('sponsors', function (Blueprint $table) {
            $table->unsignedTinyInteger('max_active_sponsorships')->default(1)->after('preferred_contact');
            $table->string('preferred_location')->nullable()->after('max_active_sponsorships');
            $table->string('preferred_programme')->nullable()->after('preferred_location');
            $table->string('preferred_grade')->nullable()->after('preferred_programme');
        });

        Schema::table('sponsorships', function (Blueprint $table) {
            $table->text('application_message')->nullable()->after('status');
            $table->string('agreement_version')->nullable()->after('application_message');
            $table->timestamp('agreement_accepted_at')->nullable()->after('agreement_version');
            $table->timestamp('activated_at')->nullable()->after('agreement_accepted_at');
            $table->timestamp('ended_at')->nullable()->after('activated_at');
            $table->foreignId('reviewed_by')->nullable()->after('ended_at')->constrained('users')->nullOnDelete();
            $table->text('admin_notes')->nullable()->after('reviewed_by');
        });

        DB::table('children')->where('status', 'awaiting_match')->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        DB::table('children')->where('status', 'under_review')->update([
            'status' => 'in_review',
            'reviewed_at' => now(),
        ]);

        DB::table('sponsorships')->where('status', 'paused')->update(['status' => 'cancelled']);
        DB::table('sponsorships')->where('status', 'ended')->update(['status' => 'completed']);
    }

    public function down(): void
    {
        Schema::table('sponsorships', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reviewed_by');
            $table->dropColumn([
                'application_message',
                'agreement_version',
                'agreement_accepted_at',
                'activated_at',
                'ended_at',
                'admin_notes',
            ]);
        });

        Schema::table('sponsors', function (Blueprint $table) {
            $table->dropColumn([
                'max_active_sponsorships',
                'preferred_location',
                'preferred_programme',
                'preferred_grade',
            ]);
        });

        Schema::table('children', function (Blueprint $table) {
            $table->dropConstrainedForeignId('intake_owner_id');
            $table->dropIndex(['is_featured', 'status']);
            $table->dropColumn([
                'public_slug',
                'is_featured',
                'photo_consent',
                'community_name',
                'scout_notes',
                'needs_assessment',
                'profile_notes',
                'intake_notes',
                'public_story',
                'rejection_reason',
                'scouted_at',
                'assessed_at',
                'profiled_at',
                'reviewed_at',
                'approved_at',
            ]);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('churches', function (Blueprint $table) {
            $table->string('country')->nullable()->after('denomination')->index();
            $table->string('county')->nullable()->after('country')->index();
            $table->string('region')->nullable()->after('county')->index();
            $table->string('town')->nullable()->after('region');
            $table->string('website')->nullable()->after('location');
            $table->string('email')->nullable()->after('website');
            $table->unsignedInteger('congregations_count')->nullable()->after('phone');
            $table->unsignedInteger('membership_approx')->nullable()->after('congregations_count');
            $table->string('senior_pastor')->nullable()->after('membership_approx');
            $table->string('senior_pastor_contact')->nullable()->after('senior_pastor');
            $table->string('communication_lead')->nullable()->after('senior_pastor_contact');
            $table->string('communication_lead_contact')->nullable()->after('communication_lead');
            $table->unsignedSmallInteger('communication_team_size')->nullable()->after('communication_lead_contact');
            $table->json('communication_channels')->nullable()->after('communication_team_size');
            $table->timestamp('registered_at')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('churches', function (Blueprint $table) {
            $table->dropColumn([
                'country',
                'county',
                'region',
                'town',
                'website',
                'email',
                'congregations_count',
                'membership_approx',
                'senior_pastor',
                'senior_pastor_contact',
                'communication_lead',
                'communication_lead_contact',
                'communication_team_size',
                'communication_channels',
                'registered_at',
            ]);
        });
    }
};

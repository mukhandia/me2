<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

test('entrepreneurship application workflow tables migrate', function () {
    $tables = [
        'entrepreneurship_application_settings',
        'entrepreneurship_applications',
        'entrepreneurship_application_attachments',
        'entrepreneurship_scoring_configs',
        'entrepreneurship_assessments',
        'entrepreneurship_assessment_logs',
        'entrepreneurship_workflow_events',
        'entrepreneurship_enterprise_development_plans',
        'entrepreneurship_edp_checkins',
        'entrepreneurship_support_records',
        'entrepreneurship_access_logs',
        'entrepreneurship_notification_templates',
    ];

    foreach ($tables as $table) {
        expect(Schema::hasTable($table))->toBeTrue();
    }

    $this->assertDatabaseHas('entrepreneurship_notification_templates', [
        'key' => 'application_receipt',
        'is_active' => true,
    ]);

    $this->assertDatabaseHas('entrepreneurship_notification_templates', [
        'key' => 'decision_outcome',
    ]);

    $this->assertDatabaseHas('entrepreneurship_notification_templates', [
        'key' => 'info_request',
    ]);

    $this->assertDatabaseHas('entrepreneurship_notification_templates', [
        'key' => 'assessor_assigned',
    ]);

    $this->assertDatabaseHas('entrepreneurship_scoring_configs', [
        'version' => 1,
        'is_active' => true,
        'auto_decision_enabled' => false,
    ]);

    $this->assertDatabaseCount('entrepreneurship_application_settings', 1);
});

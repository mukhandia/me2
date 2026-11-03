<?php

use App\Integrations\IntegrationRegistry;

test('every integration stub is inactive', function () {
    $integrations = app(IntegrationRegistry::class)->all();

    expect($integrations)->toHaveCount(12);

    $keys = [];

    foreach ($integrations as $integration) {
        expect($integration->enabled())->toBeFalse();
        $keys[] = $integration->key();
    }

    expect($keys)->toBe([
        'social_media',
        'email_marketing',
        'sms',
        'whatsapp',
        'video',
        'analytics',
        'payments',
        'lms',
        'ai',
        'chms',
        'cloud_storage',
        'calendar',
    ]);
});

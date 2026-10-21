<?php

use App\Security\Totp;

test('totp matches the rfc 6238 sha1 vectors', function () {
    $secret = 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ';
    $totp = new Totp;

    expect($totp->code($secret, 59))->toBe('287082')
        ->and($totp->code($secret, 1111111109))->toBe('081804')
        ->and($totp->code($secret, 1111111111))->toBe('050471')
        ->and($totp->verify($secret, '287082', 59, 0))->toBeTrue()
        ->and($totp->verify($secret, '000000', 59, 0))->toBeFalse();
});

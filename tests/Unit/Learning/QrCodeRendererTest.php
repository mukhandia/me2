<?php

use App\Services\Learning\QrCodeRenderer;

test('the verification qr is a png', function () {
    $png = (new QrCodeRenderer)->png('https://example.test/learning/verify/AB23CD45EF');

    expect($png)->toStartWith("\x89PNG\r\n\x1a\n");
    expect((new QrCodeRenderer)->dataUri('https://example.test/learning/verify/AB23CD45EF'))
        ->toStartWith('data:image/png;base64,');
});

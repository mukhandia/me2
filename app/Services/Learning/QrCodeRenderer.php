<?php

namespace App\Services\Learning;

use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QrCodeRenderer
{
    public function png(string $contents): string
    {
        $options = new QROptions([
            'outputType' => QROutputInterface::GDIMAGE_PNG,
            'outputBase64' => false,
            'scale' => 6,
            'quietzoneSize' => 2,
        ]);

        return (new QRCode($options))->render($contents);
    }

    public function dataUri(string $contents): string
    {
        return 'data:image/png;base64,'.base64_encode($this->png($contents));
    }
}

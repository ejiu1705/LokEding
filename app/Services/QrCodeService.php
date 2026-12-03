<?php

namespace App\Services;

use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QrCodeService
{
    public function svgDataUri(string $payload, int $scale = 5): string
    {
        $options = new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'outputBase64' => true,
            'scale' => $scale,
            'quietzoneSize' => 2,
            'drawLightModules' => false,
            'svgAddXmlHeader' => true,
        ]);

        return (new QRCode($options))->render($payload);
    }
}

<?php

namespace App\Services;

use chillerlan\QRCode\Output\QRGdImagePNG;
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

    public function pngDataUri(string $payload, int $scale = 5): string
    {
        if (! extension_loaded('gd')) {
            return $this->svgDataUri($payload, $scale);
        }

        $options = new QROptions([
            'outputInterface' => QRGdImagePNG::class,
            'outputBase64' => true,
            'scale' => $scale,
            'quietzoneSize' => 2,
        ]);

        return (new QRCode($options))->render($payload);
    }
}

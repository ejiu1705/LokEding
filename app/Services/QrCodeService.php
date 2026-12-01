<?php

namespace App\Services;

use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

/**
 * [Tambahan di Luar Modul]
 * Generator QR Code SVG resmi LokEding untuk halaman verifikasi keaslian sertifikat
 * dan dokumen CV/Portofolio cetak milik mahasiswa.
 */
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

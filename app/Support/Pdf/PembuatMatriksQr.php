<?php

declare(strict_types=1);

namespace App\Support\Pdf;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Common\Version;
use chillerlan\QRCode\Data\QRMatrix;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class PembuatMatriksQr
{
    /**
     * Menghasilkan matriks QR boolean 2D (true = modul gelap, false = modul terang)
     * tanpa quiet zone agar margin quiet zone bisa diatur presisi di kanvas PDF.
     *
     * @return list<list<bool>>
     */
    public static function buat(string $isi, int $eccLevel = EccLevel::M): array
    {
        $opsi = new QROptions([
            'version' => Version::AUTO,
            'eccLevel' => $eccLevel,
            'addQuietzone' => false,
        ]);

        $matriks = (new QRCode($opsi))
            ->addByteSegment($isi)
            ->getQRMatrix();

        $ukuran = $matriks->moduleCount;
        $hasil = [];

        for ($y = 0; $y < $ukuran; $y++) {
            $baris = [];
            for ($x = 0; $x < $ukuran; $x++) {
                $baris[] = $matriks->checkType($x, $y, QRMatrix::IS_DARK);
            }
            $hasil[] = $baris;
        }

        return $hasil;
    }
}

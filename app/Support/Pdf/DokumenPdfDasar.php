<?php

declare(strict_types=1);

namespace App\Support\Pdf;

abstract class DokumenPdfDasar
{
    /**
     * @param  array{0: float, 1: float, 2: float}  $rgb
     */
    protected function tulisTeks(string &$stream, float $x, float $y, string $teks, float $ukuran, bool $tebal = false, array $rgb = [0.125, 0.145, 0.133]): void
    {
        $font = $tebal ? '/F2' : '/F1';
        $stream .= sprintf(
            "BT %s %.2f Tf %.3f %.3f %.3f rg 1 0 0 1 %.2f %.2f Tm (%s) Tj ET\n",
            $font,
            $ukuran,
            $rgb[0],
            $rgb[1],
            $rgb[2],
            $x,
            $y,
            $this->escapePdfString($teks)
        );
    }

    /**
     * @param  array{0: float, 1: float, 2: float}  $rgb
     */
    protected function tulisTeksKanan(string &$stream, float $xKanan, float $y, string $teks, float $ukuran, bool $tebal = false, array $rgb = [0.125, 0.145, 0.133]): void
    {
        $this->tulisTeks($stream, $xKanan - $this->estimasiLebarTeks($teks, $ukuran, $tebal), $y, $teks, $ukuran, $tebal, $rgb);
    }

    /**
     * @param  array{0: float, 1: float, 2: float}  $rgb
     */
    protected function tulisTeksTengah(string &$stream, float $xTengah, float $y, string $teks, float $ukuran, bool $tebal = false, array $rgb = [0.125, 0.145, 0.133]): void
    {
        $this->tulisTeks($stream, $xTengah - ($this->estimasiLebarTeks($teks, $ukuran, $tebal) / 2), $y, $teks, $ukuran, $tebal, $rgb);
    }

    /**
     * @param  array{0: float, 1: float, 2: float}  $rgb
     */
    protected function tulisKotakIsi(string &$stream, float $x, float $y, float $w, float $h, array $rgb): void
    {
        $stream .= sprintf(
            "%.3f %.3f %.3f rg %.2f %.2f %.2f %.2f re f\n",
            $rgb[0],
            $rgb[1],
            $rgb[2],
            $x,
            $y,
            $w,
            $h
        );
    }

    /**
     * @param  array{0: float, 1: float, 2: float}  $rgbIsi
     * @param  array{0: float, 1: float, 2: float}  $rgbGaris
     */
    protected function tulisKotakIsiDanGaris(string &$stream, float $x, float $y, float $w, float $h, array $rgbIsi, array $rgbGaris, float $tebalGaris = 0.6): void
    {
        $stream .= sprintf(
            "%.2f w %.3f %.3f %.3f rg %.3f %.3f %.3f RG %.2f %.2f %.2f %.2f re B\n",
            $tebalGaris,
            $rgbIsi[0],
            $rgbIsi[1],
            $rgbIsi[2],
            $rgbGaris[0],
            $rgbGaris[1],
            $rgbGaris[2],
            $x,
            $y,
            $w,
            $h
        );
    }

    /**
     * @param  array{0: float, 1: float, 2: float}  $rgb
     */
    protected function tulisGaris(string &$stream, float $x1, float $y1, float $x2, float $y2, array $rgb, float $tebal = 0.6): void
    {
        $stream .= sprintf(
            "%.2f w %.3f %.3f %.3f RG %.2f %.2f m %.2f %.2f l S\n",
            $tebal,
            $rgb[0],
            $rgb[1],
            $rgb[2],
            $x1,
            $y1,
            $x2,
            $y2
        );
    }

    /**
     * Membungkus teks panjang menjadi beberapa baris sesuai batas lebar poin,
     * termasuk memecah kata tunggal yang terlalu panjang agar tidak keluar batas margin.
     *
     * @return list<string>
     */
    protected function bungkusTeks(string $teks, float $lebarMaks, float $ukuran, bool $tebal): array
    {
        $bersih = trim(preg_replace('/\s+/', ' ', $teks) ?? $teks);
        if ($bersih === '') {
            return [];
        }

        $kata = explode(' ', $bersih);
        $baris = [];
        $barisAktif = '';

        foreach ($kata as $k) {
            if ($this->estimasiLebarTeks($k, $ukuran, $tebal) > $lebarMaks) {
                if ($barisAktif !== '') {
                    $baris[] = $barisAktif;
                    $barisAktif = '';
                }
                foreach ($this->pecahKataPanjang($k, $lebarMaks, $ukuran, $tebal) as $potongan) {
                    $baris[] = $potongan;
                }

                continue;
            }

            $kandidat = $barisAktif === '' ? $k : $barisAktif.' '.$k;
            if ($this->estimasiLebarTeks($kandidat, $ukuran, $tebal) <= $lebarMaks) {
                $barisAktif = $kandidat;
            } else {
                if ($barisAktif !== '') {
                    $baris[] = $barisAktif;
                }
                $barisAktif = $k;
            }
        }

        if ($barisAktif !== '') {
            $baris[] = $barisAktif;
        }

        return $baris;
    }

    /**
     * @return list<string>
     */
    private function pecahKataPanjang(string $kata, float $lebarMaks, float $ukuran, bool $tebal): array
    {
        $hasil = [];
        $buf = '';
        $panjang = mb_strlen($kata);

        for ($i = 0; $i < $panjang; $i++) {
            $kar = mb_substr($kata, $i, 1);
            $kandidat = $buf.$kar;
            if ($buf !== '' && $this->estimasiLebarTeks($kandidat, $ukuran, $tebal) > $lebarMaks) {
                $hasil[] = $buf;
                $buf = $kar;
            } else {
                $buf = $kandidat;
            }
        }

        if ($buf !== '') {
            $hasil[] = $buf;
        }

        return $hasil;
    }

    protected function potongTeks(string $teks, int $maks): string
    {
        $bersih = trim(preg_replace('/\s+/', ' ', $teks) ?? $teks);
        if (mb_strlen($bersih) <= $maks) {
            return $bersih;
        }

        return rtrim(mb_substr($bersih, 0, max(1, $maks - 3))).'...';
    }

    /**
     * Estimasi lebar teks terkalibrasi terhadap metrik font Core14 Helvetica / Helvetica-Bold.
     */
    protected function estimasiLebarTeks(string $teks, float $ukuran, bool $tebal): float
    {
        $ansi = $this->konversiWinAnsi($teks);
        $total = 0.0;
        $panjang = strlen($ansi);

        for ($i = 0; $i < $panjang; $i++) {
            $ch = $ansi[$i];
            if ($ch === ' ') {
                $total += 0.278;
            } elseif (str_contains('ilI|!.,:;\'"', $ch)) {
                $total += $tebal ? 0.278 : 0.250;
            } elseif (str_contains('fjrt()-/', $ch)) {
                $total += $tebal ? 0.345 : 0.320;
            } elseif (str_contains('MW', $ch)) {
                $total += $tebal ? 0.900 : 0.870;
            } elseif (str_contains('mw@%', $ch)) {
                $total += $tebal ? 0.820 : 0.780;
            } elseif (str_contains('OQCGDU', $ch)) {
                $total += $tebal ? 0.745 : 0.722;
            } elseif (ctype_upper($ch)) {
                $total += $tebal ? 0.675 : 0.650;
            } elseif (ctype_digit($ch)) {
                $total += 0.556;
            } else {
                $total += $tebal ? 0.556 : 0.525;
            }
        }

        return $total * $ukuran;
    }

    protected function konversiWinAnsi(string $teks): string
    {
        $normal = str_replace(
            ['–', '—', '•', '“', '”', '‘', '’', '∞'],
            ['-', '-', '|', '"', '"', "'", "'", 'Tak Terbatas'],
            $teks
        );
        $normal = preg_replace('/[\x00-\x1F\x7F]+/', ' ', $normal) ?? $normal;
        $hasil = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $normal);

        return $hasil !== false ? $hasil : (preg_replace('/[^\x20-\x7E]/', '', $normal) ?? '');
    }

    protected function escapePdfString(string $teks): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $this->konversiWinAnsi($teks));
    }

    /**
     * Merakit array objek PDF (berindeks 1..N) menjadi berkas PDF 1.4 lengkap dengan xref & trailer.
     *
     * @param  array<int, string>  $objek
     */
    protected function rakitBerkasPdf(array $objek): string
    {
        ksort($objek);

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [0 => 0];

        foreach ($objek as $id => $isi) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$isi}\nendobj\n";
        }

        $posisiXref = strlen($pdf);
        $jumlahObjek = count($objek) + 1;

        $pdf .= "xref\n0 {$jumlahObjek}\n0000000000 65535 f\r\n";
        for ($id = 1; $id < $jumlahObjek; $id++) {
            $pdf .= sprintf("%010d 00000 n\r\n", $offsets[$id]);
        }
        $pdf .= "trailer\n<< /Size {$jumlahObjek} /Root 1 0 R >>\nstartxref\n{$posisiXref}\n%%EOF\n";

        return $pdf;
    }
}

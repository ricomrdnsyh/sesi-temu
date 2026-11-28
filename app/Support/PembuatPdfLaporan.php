<?php

namespace App\Support;

use App\Models\Tema;
use App\Models\Transaksi;
use Illuminate\Support\Collection;

class PembuatPdfLaporan
{
    private const LEBAR_HALAMAN = 595.28;

    private const TINGGI_HALAMAN = 841.89;

    private const MARGIN_X = 36.0;

    private const MARGIN_ATAS = 36.0;

    private const MARGIN_BAWAH = 44.0;

    /** @var array<int, string> */
    private array $halamanStreams = [];

    private string $streamAktif = '';

    private float $y = 0.0;

    private string $judulPeriode = 'Semua Periode';

    private string $waktuCetak = '';

    /**
     * Membuat dokumen PDF 1.4 siap unduh untuk Laporan & Analitik Admin SesiTemu.
     *
     * @param  array<string, mixed>  $data
     * @param  Collection<int, Transaksi>  $daftarTransaksi
     */
    public static function buat(array $data, Collection $daftarTransaksi): string
    {
        $pembuat = new self;

        return $pembuat->susun($data, $daftarTransaksi);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  Collection<int, Transaksi>  $daftarTransaksi
     */
    private function susun(array $data, Collection $daftarTransaksi): string
    {
        $sedangFilterBulan = (bool) ($data['sedangFilterBulan'] ?? false);
        $labelBulanAcuan = (string) ($data['labelBulanAcuan'] ?? now()->translatedFormat('F Y'));
        $labelBulanPendek = (string) ($data['labelBulanAcuanPendek'] ?? now()->translatedFormat('M Y'));
        $rentang6BulanLabel = (string) ($data['rentang6BulanLabel'] ?? '6 Bulan Terakhir');

        $this->judulPeriode = $sedangFilterBulan ? "Periode {$labelBulanAcuan}" : 'Semua Periode';
        $this->waktuCetak = now()->translatedFormat('d M Y, H:i').' WIB';

        $this->mulaiHalamanBaru(true);

        // 1. Ringkasan 4 KPI Utama (mengikuti filter aktif)
        $this->judulBagian('1. Ringkasan Kinerja Utama ('.$this->judulPeriode.')');

        $totalOmzet = (int) ($data['totalOmzet'] ?? 0);
        $omzetBulanIni = (int) ($data['omzetBulanIni'] ?? 0);
        $transaksiLunasCount = (int) ($data['transaksiLunasCount'] ?? 0);
        $transaksiLunasPeriodeCount = (int) ($data['transaksiLunasPeriodeCount'] ?? 0);
        $rataRataOrder = (int) ($data['rataRataOrder'] ?? 0);
        $nominalPending = (int) ($data['nominalPending'] ?? 0);
        $transaksiMandiri = (int) ($data['transaksiMandiri'] ?? 0);
        $transaksiTerimaBeres = (int) ($data['transaksiTerimaBeres'] ?? 0);

        $kartuKpi = [
            [
                'judul' => $sedangFilterBulan ? "Omzet Lunas ({$labelBulanPendek})" : 'Total Omzet Lunas',
                'nilai' => Tema::formatRupiah($totalOmzet),
                'sub' => $sedangFilterBulan
                    ? "{$transaksiLunasCount} transaksi di {$labelBulanPendek}"
                    : "{$transaksiLunasCount} transaksi keseluruhan",
                'aksen' => [0.294, 0.388, 0.345],
            ],
            [
                'judul' => $sedangFilterBulan ? "Transaksi Lunas ({$labelBulanPendek})" : 'Omzet Bulan Ini',
                'nilai' => $sedangFilterBulan
                    ? "{$transaksiLunasCount} transaksi"
                    : Tema::formatRupiah($omzetBulanIni),
                'sub' => $sedangFilterBulan
                    ? 'Rata-rata '.Tema::formatRupiah($rataRataOrder).' / order'
                    : "{$transaksiLunasPeriodeCount} transaksi - {$labelBulanPendek}",
                'aksen' => [0.294, 0.388, 0.345],
            ],
            [
                'judul' => 'Tagihan Menunggu Lunas',
                'nilai' => Tema::formatRupiah($nominalPending),
                'sub' => $nominalPending > 0 ? 'Perlu tindak lanjut' : 'Tidak ada tagihan tertunda',
                'aksen' => [0.706, 0.325, 0.035],
            ],
            [
                'judul' => 'Mandiri vs Terima Beres',
                'nilai' => "{$transaksiMandiri} / {$transaksiTerimaBeres}",
                'sub' => $sedangFilterBulan ? "Order lunas {$labelBulanPendek}" : 'Order lunas keseluruhan',
                'aksen' => [0.541, 0.427, 0.200],
            ],
        ];

        $this->gambarBarisKpi($kartuKpi);
        $this->y -= 14.0;

        // 2. Rekap Tren 6 Bulan
        $judulTren = $sedangFilterBulan
            ? "2. Tren Bulanan 6 Bulan ({$rentang6BulanLabel})"
            : '2. Tren Bulanan 6 Bulan Terakhir';
        $this->judulBagian($judulTren);

        /** @var array<int, array{label: string, undangan: int, omzet: int}> $rekapBulanan */
        $rekapBulanan = $data['rekapBulanan'] ?? [];
        $this->gambarTabelTren($rekapBulanan);
        $this->y -= 14.0;

        // 3. Distribusi Kategori & Ranking Tema Terlaris
        $this->pastikanRuang(135.0);
        $this->judulBagian('3. Distribusi Kategori & Performa Tema ('.$this->judulPeriode.')');

        $totalUndangan = (int) ($data['totalUndangan'] ?? 0);
        $totalClient = (int) ($data['totalClient'] ?? 0);
        $totalUcapan = (int) ($data['totalUcapan'] ?? 0);
        $this->teks(
            self::MARGIN_X,
            $this->y,
            "Ringkasan Aktivitas: {$totalUndangan} Undangan  |  {$totalClient} Client  |  {$totalUcapan} Ucapan Tamu",
            8.5,
            false,
            [0.36, 0.36, 0.36]
        );
        $this->y -= 14.0;

        /** @var Collection<int, Tema> $temaTerlaris */
        $temaTerlaris = $data['temaTerlaris'] ?? collect();
        $this->gambarTabelTema($temaTerlaris);
        $this->y -= 14.0;

        // 4. Rincian Transaksi
        $this->pastikanRuang(90.0);
        $this->judulBagian('4. Rincian Transaksi ('.$daftarTransaksi->count().' data - '.$this->judulPeriode.')');
        $this->gambarTabelTransaksi($daftarTransaksi);

        // Simpan halaman terakhir
        $this->halamanStreams[] = $this->streamAktif;

        return $this->rakitDokumenPdf();
    }

    private function mulaiHalamanBaru(bool $denganBannerUtama = false): void
    {
        if ($this->streamAktif !== '') {
            $this->halamanStreams[] = $this->streamAktif;
        }

        $this->streamAktif = '';

        if ($denganBannerUtama) {
            // Banner Header Deep Sage + Aksen Garis Champagne
            $tinggiBanner = 74.0;
            $yBanner = self::TINGGI_HALAMAN - $tinggiBanner;

            $this->kotakIsi(0.0, $yBanner, self::LEBAR_HALAMAN, $tinggiBanner, [0.165, 0.243, 0.208]);
            $this->kotakIsi(0.0, $yBanner, self::LEBAR_HALAMAN, 3.0, [0.749, 0.631, 0.373]);

            $this->teks(self::MARGIN_X, self::TINGGI_HALAMAN - 29.0, 'SesiTemu', 17.0, true, [0.961, 0.894, 0.745]);
            $this->teks(self::MARGIN_X, self::TINGGI_HALAMAN - 46.0, 'LAPORAN & ANALITIK PLATFORM', 9.5, true, [1.0, 1.0, 1.0]);
            $this->teks(self::MARGIN_X, self::TINGGI_HALAMAN - 59.0, 'Ringkasan keuangan, performa tema, dan transaksi undangan digital', 8.0, false, [0.85, 0.89, 0.86]);

            // Info Periode & Waktu Cetak (Kanan)
            $kananX = self::LEBAR_HALAMAN - self::MARGIN_X;
            $this->teksKanan($kananX, self::TINGGI_HALAMAN - 30.0, $this->judulPeriode, 11.0, true, [1.0, 1.0, 1.0]);
            $this->teksKanan($kananX, self::TINGGI_HALAMAN - 46.0, 'Dicetak: '.$this->waktuCetak, 8.0, false, [0.88, 0.90, 0.88]);

            $this->y = $yBanner - 20.0;
        } else {
            // Mini header lanjutan halaman 2+
            $yGaris = self::TINGGI_HALAMAN - 34.0;
            $this->teks(self::MARGIN_X, self::TINGGI_HALAMAN - 26.0, 'SesiTemu - Laporan & Analitik ('.$this->judulPeriode.')', 8.5, true, [0.294, 0.388, 0.345]);
            $this->teksKanan(self::LEBAR_HALAMAN - self::MARGIN_X, self::TINGGI_HALAMAN - 26.0, 'Dicetak: '.$this->waktuCetak, 7.5, false, [0.48, 0.48, 0.48]);
            $this->garis(self::MARGIN_X, $yGaris, self::LEBAR_HALAMAN - self::MARGIN_X, $yGaris, [0.84, 0.81, 0.74], 0.75);

            $this->y = $yGaris - 18.0;
        }
    }

    private function pastikanRuang(float $butuhTinggi): bool
    {
        if (($this->y - $butuhTinggi) < self::MARGIN_BAWAH) {
            $this->mulaiHalamanBaru(false);

            return true;
        }

        return false;
    }

    private function judulBagian(string $judul): void
    {
        $this->pastikanRuang(28.0);
        $this->teks(self::MARGIN_X, $this->y, $judul, 10.5, true, [0.17, 0.17, 0.17]);
        $this->y -= 5.0;
        $this->garis(self::MARGIN_X, $this->y, self::LEBAR_HALAMAN - self::MARGIN_X, $this->y, [0.749, 0.631, 0.373], 0.8);
        $this->y -= 12.0;
    }

    /**
     * @param  array<int, array{judul: string, nilai: string, sub: string, aksen: array{0: float, 1: float, 2: float}}>  $kartuKpi
     */
    private function gambarBarisKpi(array $kartuKpi): void
    {
        $lebarKonten = self::LEBAR_HALAMAN - (2 * self::MARGIN_X);
        $gap = 8.0;
        $lebarKartu = ($lebarKonten - (3 * $gap)) / 4;
        $tinggiKartu = 58.0;

        $this->pastikanRuang($tinggiKartu + 6.0);
        $yBawah = $this->y - $tinggiKartu;

        foreach ($kartuKpi as $idx => $kartu) {
            $x = self::MARGIN_X + $idx * ($lebarKartu + $gap);
            $this->kotakIsiDanGaris($x, $yBawah, $lebarKartu, $tinggiKartu, [0.985, 0.980, 0.968], [0.86, 0.83, 0.76], 0.6);
            $this->kotakIsi($x, $yBawah + $tinggiKartu - 2.5, $lebarKartu, 2.5, $kartu['aksen']);

            $this->teks($x + 8.0, $yBawah + $tinggiKartu - 15.0, $this->potongTeks($kartu['judul'], 23), 7.2, true, [0.42, 0.42, 0.42]);
            $this->teks($x + 8.0, $yBawah + $tinggiKartu - 34.0, $this->potongTeks($kartu['nilai'], 18), 11.5, true, $kartu['aksen']);
            $this->teks($x + 8.0, $yBawah + 9.0, $this->potongTeks($kartu['sub'], 26), 6.8, false, [0.48, 0.48, 0.48]);
        }

        $this->y = $yBawah - 6.0;
    }

    /**
     * @param  array<int, array{label: string, undangan: int, omzet: int}>  $rekapBulanan
     */
    private function gambarTabelTren(array $rekapBulanan): void
    {
        $lebarKonten = self::LEBAR_HALAMAN - (2 * self::MARGIN_X);
        $x0 = self::MARGIN_X;
        $tinggiHeader = 20.0;
        $tinggiBaris = 18.0;

        $this->pastikanRuang($tinggiHeader + ($tinggiBaris * (count($rekapBulanan) + 1)) + 8.0);

        // Header tabel
        $yHeader = $this->y - $tinggiHeader;
        $this->kotakIsi($x0, $yHeader, $lebarKonten, $tinggiHeader, [0.945, 0.935, 0.910]);
        $this->garis($x0, $yHeader, $x0 + $lebarKonten, $yHeader, [0.82, 0.79, 0.72], 0.7);

        $this->teks($x0 + 8.0, $yHeader + 6.5, 'BULAN', 7.5, true, [0.32, 0.32, 0.32]);
        $this->teks($x0 + 115.0, $yHeader + 6.5, 'VISUAL OMZET', 7.5, true, [0.32, 0.32, 0.32]);
        $this->teksKanan($x0 + 390.0, $yHeader + 6.5, 'UNDANGAN BARU', 7.5, true, [0.32, 0.32, 0.32]);
        $this->teksKanan($x0 + $lebarKonten - 8.0, $yHeader + 6.5, 'OMZET LUNAS', 7.5, true, [0.32, 0.32, 0.32]);

        $this->y = $yHeader;
        $maksOmzet = max(1, (int) collect($rekapBulanan)->max('omzet'));
        $totalUndangan6 = 0;
        $totalOmzet6 = 0;

        foreach ($rekapBulanan as $idx => $baris) {
            $omzet = (int) ($baris['omzet'] ?? 0);
            $undangan = (int) ($baris['undangan'] ?? 0);
            $totalUndangan6 += $undangan;
            $totalOmzet6 += $omzet;

            $yBaris = $this->y - $tinggiBaris;
            if ($idx % 2 === 1) {
                $this->kotakIsi($x0, $yBaris, $lebarKonten, $tinggiBaris, [0.985, 0.982, 0.974]);
            }
            $this->garis($x0, $yBaris, $x0 + $lebarKonten, $yBaris, [0.91, 0.89, 0.85], 0.45);

            $this->teks($x0 + 8.0, $yBaris + 5.5, (string) ($baris['label'] ?? '-'), 8.2, true, [0.18, 0.18, 0.18]);

            // Mini visual bar omzet
            $lebarTrack = 180.0;
            $xTrack = $x0 + 115.0;
            $yTrack = $yBaris + 6.0;
            $this->kotakIsi($xTrack, $yTrack, $lebarTrack, 6.0, [0.93, 0.91, 0.87]);
            if ($omzet > 0) {
                $lebarIsi = max(4.0, ($omzet / $maksOmzet) * $lebarTrack);
                $this->kotakIsi($xTrack, $yTrack, $lebarIsi, 6.0, [0.294, 0.388, 0.345]);
            }

            $this->teksKanan($x0 + 390.0, $yBaris + 5.5, "{$undangan} undangan", 8.0, false, [0.32, 0.32, 0.32]);
            $this->teksKanan($x0 + $lebarKonten - 8.0, $yBaris + 5.5, Tema::formatRupiah($omzet), 8.2, true, $omzet > 0 ? [0.294, 0.388, 0.345] : [0.48, 0.48, 0.48]);

            $this->y = $yBaris;
        }

        // Baris Total 6 Bulan
        $yTotal = $this->y - 20.0;
        $this->kotakIsi($x0, $yTotal, $lebarKonten, 20.0, [0.93, 0.95, 0.94]);
        $this->garis($x0, $yTotal, $x0 + $lebarKonten, $yTotal, [0.294, 0.388, 0.345], 0.7);
        $this->teks($x0 + 8.0, $yTotal + 6.5, 'TOTAL 6 BULAN', 8.0, true, [0.165, 0.243, 0.208]);
        $this->teksKanan($x0 + 390.0, $yTotal + 6.5, "{$totalUndangan6} undangan", 8.2, true, [0.165, 0.243, 0.208]);
        $this->teksKanan($x0 + $lebarKonten - 8.0, $yTotal + 6.5, Tema::formatRupiah($totalOmzet6), 8.5, true, [0.165, 0.243, 0.208]);
        $this->y = $yTotal;
    }

    /**
     * @param  Collection<int, Tema>  $temaTerlaris
     */
    private function gambarTabelTema(Collection $temaTerlaris): void
    {
        $lebarKonten = self::LEBAR_HALAMAN - (2 * self::MARGIN_X);
        $x0 = self::MARGIN_X;
        $tinggiHeader = 19.0;
        $tinggiBaris = 17.5;

        $gambarHeader = function () use ($x0, $lebarKonten, $tinggiHeader): void {
            $yH = $this->y - $tinggiHeader;
            $this->kotakIsi($x0, $yH, $lebarKonten, $tinggiHeader, [0.945, 0.935, 0.910]);
            $this->garis($x0, $yH, $x0 + $lebarKonten, $yH, [0.82, 0.79, 0.72], 0.7);
            $this->teks($x0 + 8.0, $yH + 6.0, '#', 7.5, true, [0.32, 0.32, 0.32]);
            $this->teks($x0 + 28.0, $yH + 6.0, 'NAMA TEMA', 7.5, true, [0.32, 0.32, 0.32]);
            $this->teks($x0 + 250.0, $yH + 6.0, 'KATEGORI', 7.5, true, [0.32, 0.32, 0.32]);
            $this->teksKanan($x0 + 425.0, $yH + 6.0, 'HARGA JUAL', 7.5, true, [0.32, 0.32, 0.32]);
            $this->teksKanan($x0 + $lebarKonten - 8.0, $yH + 6.0, 'PEMAKAIAN', 7.5, true, [0.32, 0.32, 0.32]);
            $this->y = $yH;
        };

        $this->pastikanRuang($tinggiHeader + $tinggiBaris + 8.0);
        $gambarHeader();

        if ($temaTerlaris->isEmpty()) {
            $yBaris = $this->y - 20.0;
            $this->teks($x0 + 8.0, $yBaris + 6.0, 'Belum ada data tema terdaftar.', 8.0, false, [0.48, 0.48, 0.48]);
            $this->y = $yBaris;

            return;
        }

        foreach ($temaTerlaris->values() as $idx => $tema) {
            if ($this->pastikanRuang($tinggiBaris + 6.0)) {
                $gambarHeader();
            }

            $yBaris = $this->y - $tinggiBaris;
            if ($idx % 2 === 1) {
                $this->kotakIsi($x0, $yBaris, $lebarKonten, $tinggiBaris, [0.985, 0.982, 0.974]);
            }
            $this->garis($x0, $yBaris, $x0 + $lebarKonten, $yBaris, [0.91, 0.89, 0.85], 0.45);

            $jumlahPakai = (int) ($tema->undangan_count ?? 0);
            $this->teks($x0 + 8.0, $yBaris + 5.5, (string) ($idx + 1), 8.0, true, [0.42, 0.42, 0.42]);
            $this->teks($x0 + 28.0, $yBaris + 5.5, $this->potongTeks($tema->nama_tema, 38), 8.2, true, [0.17, 0.17, 0.17]);
            $this->teks($x0 + 250.0, $yBaris + 5.5, $this->potongTeks($tema->kategoriLabel(), 18), 8.0, false, [0.34, 0.34, 0.34]);
            $this->teksKanan($x0 + 425.0, $yBaris + 5.5, $tema->hargaFormatted(), 8.0, false, [0.22, 0.22, 0.22]);
            $this->teksKanan($x0 + $lebarKonten - 8.0, $yBaris + 5.5, "{$jumlahPakai} undangan", 8.0, true, $jumlahPakai > 0 ? [0.294, 0.388, 0.345] : [0.50, 0.50, 0.50]);

            $this->y = $yBaris;
        }
    }

    /**
     * @param  Collection<int, Transaksi>  $daftarTransaksi
     */
    private function gambarTabelTransaksi(Collection $daftarTransaksi): void
    {
        $lebarKonten = self::LEBAR_HALAMAN - (2 * self::MARGIN_X);
        $x0 = self::MARGIN_X;
        $tinggiHeader = 19.0;
        $tinggiBaris = 18.0;

        $gambarHeader = function () use ($x0, $lebarKonten, $tinggiHeader): void {
            $yH = $this->y - $tinggiHeader;
            $this->kotakIsi($x0, $yH, $lebarKonten, $tinggiHeader, [0.945, 0.935, 0.910]);
            $this->garis($x0, $yH, $x0 + $lebarKonten, $yH, [0.82, 0.79, 0.72], 0.7);
            $this->teks($x0 + 6.0, $yH + 6.0, 'INVOICE', 7.2, true, [0.32, 0.32, 0.32]);
            $this->teks($x0 + 108.0, $yH + 6.0, 'TANGGAL', 7.2, true, [0.32, 0.32, 0.32]);
            $this->teks($x0 + 168.0, $yH + 6.0, 'CLIENT & TEMA', 7.2, true, [0.32, 0.32, 0.32]);
            $this->teks($x0 + 322.0, $yH + 6.0, 'PAKET', 7.2, true, [0.32, 0.32, 0.32]);
            $this->teksKanan($x0 + 448.0, $yH + 6.0, 'TOTAL', 7.2, true, [0.32, 0.32, 0.32]);
            $this->teksKanan($x0 + $lebarKonten - 6.0, $yH + 6.0, 'STATUS', 7.2, true, [0.32, 0.32, 0.32]);
            $this->y = $yH;
        };

        $this->pastikanRuang($tinggiHeader + $tinggiBaris + 8.0);
        $gambarHeader();

        if ($daftarTransaksi->isEmpty()) {
            $yBaris = $this->y - 24.0;
            $this->kotakIsi($x0, $yBaris, $lebarKonten, 24.0, [0.985, 0.982, 0.974]);
            $this->garis($x0, $yBaris, $x0 + $lebarKonten, $yBaris, [0.90, 0.88, 0.83], 0.5);
            $this->teks($x0 + 8.0, $yBaris + 8.0, 'Tidak ada transaksi pada periode yang dipilih.', 8.0, false, [0.46, 0.46, 0.46]);
            $this->y = $yBaris;

            return;
        }

        foreach ($daftarTransaksi->values() as $idx => $trx) {
            if ($this->pastikanRuang($tinggiBaris + 6.0)) {
                $gambarHeader();
            }

            $yBaris = $this->y - $tinggiBaris;
            if ($idx % 2 === 1) {
                $this->kotakIsi($x0, $yBaris, $lebarKonten, $tinggiBaris, [0.985, 0.982, 0.974]);
            }
            $this->garis($x0, $yBaris, $x0 + $lebarKonten, $yBaris, [0.91, 0.89, 0.85], 0.45);

            $tanggal = $trx->created_at?->format('d/m/Y') ?? '-';
            $clientTema = trim(($trx->pengguna?->nama ?? '-').' - '.($trx->tema?->nama_tema ?? '-'));
            $warnaStatus = match ($trx->status) {
                'lunas' => [0.294, 0.388, 0.345],
                'ditolak' => [0.72, 0.15, 0.18],
                default => [0.706, 0.325, 0.035],
            };

            $this->teks($x0 + 6.0, $yBaris + 5.5, $this->potongTeks((string) $trx->kode_invoice, 19), 7.4, true, [0.17, 0.17, 0.17]);
            $this->teks($x0 + 108.0, $yBaris + 5.5, $tanggal, 7.5, false, [0.34, 0.34, 0.34]);
            $this->teks($x0 + 168.0, $yBaris + 5.5, $this->potongTeks($clientTema, 30), 7.5, false, [0.22, 0.22, 0.22]);
            $this->teks($x0 + 322.0, $yBaris + 5.5, $this->potongTeks($trx->labelPaket(), 14), 7.4, false, [0.34, 0.34, 0.34]);
            $this->teksKanan($x0 + 448.0, $yBaris + 5.5, Tema::formatRupiah((int) $trx->total_bayar), 7.6, true, [0.17, 0.17, 0.17]);
            $this->teksKanan($x0 + $lebarKonten - 6.0, $yBaris + 5.5, $this->potongTeks($trx->labelStatus(), 14), 7.3, true, $warnaStatus);

            $this->y = $yBaris;
        }
    }

    /**
     * @param  array{0: float, 1: float, 2: float}  $rgb
     */
    private function teks(float $x, float $y, string $teks, float $ukuran, bool $tebal = false, array $rgb = [0.17, 0.17, 0.17]): void
    {
        $font = $tebal ? '/F2' : '/F1';
        $encoded = $this->escapePdfString($teks);
        $this->streamAktif .= sprintf(
            "BT %s %.2f Tf %.3f %.3f %.3f rg 1 0 0 1 %.2f %.2f Tm (%s) Tj ET\n",
            $font,
            $ukuran,
            $rgb[0],
            $rgb[1],
            $rgb[2],
            $x,
            $y,
            $encoded
        );
    }

    /**
     * @param  array{0: float, 1: float, 2: float}  $rgb
     */
    private function teksKanan(float $xKanan, float $y, string $teks, float $ukuran, bool $tebal = false, array $rgb = [0.17, 0.17, 0.17]): void
    {
        $lebar = $this->estimasiLebarTeks($teks, $ukuran, $tebal);
        $this->teks($xKanan - $lebar, $y, $teks, $ukuran, $tebal, $rgb);
    }

    /**
     * @param  array{0: float, 1: float, 2: float}  $rgb
     */
    private function kotakIsi(float $x, float $y, float $w, float $h, array $rgb): void
    {
        $this->streamAktif .= sprintf(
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
    private function kotakIsiDanGaris(float $x, float $y, float $w, float $h, array $rgbIsi, array $rgbGaris, float $tebalGaris = 0.6): void
    {
        $this->streamAktif .= sprintf(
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
    private function garis(float $x1, float $y1, float $x2, float $y2, array $rgb, float $tebal = 0.6): void
    {
        $this->streamAktif .= sprintf(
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

    private function potongTeks(string $teks, int $maksKarakter): string
    {
        $bersih = trim(preg_replace('/\s+/', ' ', $teks) ?? $teks);
        if (mb_strlen($bersih) <= $maksKarakter) {
            return $bersih;
        }

        return rtrim(mb_substr($bersih, 0, max(1, $maksKarakter - 3))).'...';
    }

    private function estimasiLebarTeks(string $teks, float $ukuran, bool $tebal): float
    {
        $winAnsi = $this->konversiWinAnsi($teks);
        $total = 0.0;
        $panjang = strlen($winAnsi);

        for ($i = 0; $i < $panjang; $i++) {
            $ch = $winAnsi[$i];
            if (str_contains('ilIj1.,:;|!\'" ', $ch)) {
                $total += 0.28;
            } elseif (str_contains('ftr()-/', $ch)) {
                $total += 0.34;
            } elseif (str_contains('mwMW@%', $ch)) {
                $total += 0.80;
            } elseif (ctype_upper($ch)) {
                $total += 0.66;
            } elseif (ctype_digit($ch)) {
                $total += 0.56;
            } else {
                $total += 0.52;
            }
        }

        return $total * $ukuran * ($tebal ? 1.05 : 1.0);
    }

    private function konversiWinAnsi(string $teks): string
    {
        $normal = str_replace(['–', '—', '•', '“', '”', '‘', '’', '∞'], ['-', '-', '-', '"', '"', "'", "'", 'Tak Terbatas'], $teks);
        $hasil = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $normal);

        return $hasil !== false ? $hasil : preg_replace('/[^\x20-\x7E]/', '', $normal) ?? '';
    }

    private function escapePdfString(string $teks): string
    {
        $ansi = $this->konversiWinAnsi($teks);

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $ansi);
    }

    private function rakitDokumenPdf(): string
    {
        $totalHalaman = count($this->halamanStreams);

        // Tambahkan footer nomor halaman ke setiap stream halaman
        foreach ($this->halamanStreams as $idx => $stream) {
            $nomor = $idx + 1;
            $yFooter = 24.0;
            $footer = sprintf(
                "0.50 w 0.850 0.820 0.760 RG %.2f %.2f m %.2f %.2f l S\n",
                self::MARGIN_X,
                $yFooter + 10.0,
                self::LEBAR_HALAMAN - self::MARGIN_X,
                $yFooter + 10.0
            );
            $footer .= sprintf(
                "BT /F1 7.50 Tf 0.480 0.480 0.480 rg 1 0 0 1 %.2f %.2f Tm (%s) Tj ET\n",
                self::MARGIN_X,
                $yFooter,
                $this->escapePdfString('Dokumen dibuat otomatis oleh Panel Admin SesiTemu')
            );
            $labelHal = "Halaman {$nomor} dari {$totalHalaman}";
            $lebarHal = $this->estimasiLebarTeks($labelHal, 7.5, false);
            $footer .= sprintf(
                "BT /F1 7.50 Tf 0.480 0.480 0.480 rg 1 0 0 1 %.2f %.2f Tm (%s) Tj ET\n",
                self::LEBAR_HALAMAN - self::MARGIN_X - $lebarHal,
                $yFooter,
                $this->escapePdfString($labelHal)
            );
            $this->halamanStreams[$idx] = $stream.$footer;
        }

        // Objek 1: Catalog, 2: Pages, 3: Helvetica, 4: Helvetica-Bold
        $objek = [];
        $objek[1] = '<< /Type /Catalog /Pages 2 0 R >>';

        $kidsRefs = [];
        $nomorObjek = 5;
        $objekHalaman = [];

        foreach ($this->halamanStreams as $stream) {
            $idPage = $nomorObjek++;
            $idContent = $nomorObjek++;
            $kidsRefs[] = "{$idPage} 0 R";

            $objekHalaman[$idPage] = sprintf(
                '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2f %.2f] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents %d 0 R >>',
                self::LEBAR_HALAMAN,
                self::TINGGI_HALAMAN,
                $idContent
            );
            $panjangStream = strlen($stream);
            $objekHalaman[$idContent] = "<< /Length {$panjangStream} >>\nstream\n{$stream}endstream";
        }

        $objek[2] = sprintf('<< /Type /Pages /Kids [%s] /Count %d >>', implode(' ', $kidsRefs), $totalHalaman);
        $objek[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objek[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';

        foreach ($objekHalaman as $id => $isi) {
            $objek[$id] = $isi;
        }
        ksort($objek);

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [0 => 0];

        foreach ($objek as $id => $isi) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$isi}\nendobj\n";
        }

        $posisiXref = strlen($pdf);
        $jumlahObjek = count($objek) + 1;

        $pdf .= "xref\n0 {$jumlahObjek}\n";
        $pdf .= "0000000000 65535 f \r\n";

        for ($id = 1; $id < $jumlahObjek; $id++) {
            $pdf .= sprintf("%010d 00000 n \r\n", $offsets[$id]);
        }

        $pdf .= "trailer\n<< /Size {$jumlahObjek} /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$posisiXref}\n%%EOF\n";

        return $pdf;
    }
}

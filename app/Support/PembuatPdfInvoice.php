<?php

namespace App\Support;

use App\Models\Tema;
use App\Models\Transaksi;
use App\Support\Pdf\DokumenPdfDasar;
use App\Support\Pdf\PembuatMatriksQr;
use Illuminate\Support\Facades\Cache;
use Throwable;

class PembuatPdfInvoice extends DokumenPdfDasar
{
    private const LEBAR = 595.28;

    private const TINGGI = 841.89;

    private const MARGIN_X = 44.0;

    // Palet warna editorial SesiTemu
    private const WARNA_HIJAU_TUA = [0.122, 0.231, 0.180];     // #1F3B2E

    private const WARNA_SAGE = [0.294, 0.388, 0.345];          // #4B6358

    private const WARNA_EMAS = [0.718, 0.561, 0.208];          // #B78F35

    private const WARNA_EMAS_TUA = [0.580, 0.443, 0.153];      // #947127

    private const WARNA_GARIS_HALUS = [0.902, 0.871, 0.812];   // #E6DECf

    private const WARNA_IVORY = [0.980, 0.973, 0.957];         // #FAF8F4

    private const WARNA_HEADER_TABEL = [0.953, 0.941, 0.914];  // #F3F0E9

    private const WARNA_TINTA = [0.125, 0.145, 0.133];         // #202522

    private const WARNA_REDUP = [0.369, 0.400, 0.384];         // #5E6662

    private const WARNA_ABU = [0.525, 0.553, 0.537];           // #868D89

    /**
     * Cache logo horizontal siap-embed dalam memori proses.
     *
     * @var array{lebar: int, tinggi: int, data: string}|null
     */
    private static ?array $cacheLogoHorizontal = null;

    private static bool $logoSudahDicoba = false;

    private string $stream = '';

    /**
     * @var array{lebar: int, tinggi: int, data: string}|null
     */
    private ?array $logoEmbed = null;

    /**
     * Daftar anotasi tautan URI yang dapat diklik langsung pada PDF.
     *
     * @var list<array{x1: float, y1: float, x2: float, y2: float, uri: string}>
     */
    private array $tautanPdf = [];

    /**
     * Menghasilkan dokumen kuitansi / invoice PDF 1.4 resmi untuk satu transaksi.
     */
    public static function buat(Transaksi $transaksi): string
    {
        $pembuat = new self;

        return $pembuat->susun($transaksi);
    }

    private function susun(Transaksi $transaksi): string
    {
        $transaksi->loadMissing(['undangan', 'pengguna', 'tema', 'promo', 'verifikator']);

        $this->logoEmbed = $this->muatLogoHorizontal();

        $lebarKonten = self::LEBAR - (2 * self::MARGIN_X);
        $kananX = self::LEBAR - self::MARGIN_X;
        $sudahLunas = $transaksi->status === 'lunas';

        // 1. Garis aksen tipis di tepi atas halaman
        $this->kotakIsi(0.0, self::TINGGI - 5.0, self::LEBAR, 5.0, self::WARNA_HIJAU_TUA);
        $this->kotakIsi(0.0, self::TINGGI - 6.8, self::LEBAR, 1.8, self::WARNA_EMAS);

        // 2. Header Bersih (Logo SesiTemu di kiri, Info Dokumen & Status di kanan)
        if ($this->logoEmbed !== null) {
            $lebarLogoPt = 156.0;
            $tinggiLogoPt = $lebarLogoPt * ($this->logoEmbed['tinggi'] / max(1, $this->logoEmbed['lebar']));
            $yLogo = self::TINGGI - 30.0 - $tinggiLogoPt;
            $this->gambarLogo(self::MARGIN_X, $yLogo, $lebarLogoPt, $tinggiLogoPt);

            $this->teks(self::MARGIN_X, $yLogo - 14.0, 'Platform Undangan Digital', 8.4, false, self::WARNA_REDUP);
            $this->teks(self::MARGIN_X, $yLogo - 27.0, 'sesitemu.id   |   WhatsApp CS: '.$this->formatNomorWa(PengaturanSesiTemu::nomorWaAdmin()), 7.8, false, self::WARNA_ABU);
        } else {
            $this->teks(self::MARGIN_X, self::TINGGI - 48.0, 'SesiTemu', 22.0, true, self::WARNA_HIJAU_TUA);
            $this->teks(self::MARGIN_X, self::TINGGI - 65.0, 'Platform Undangan Digital', 8.6, false, self::WARNA_REDUP);
            $this->teks(self::MARGIN_X, self::TINGGI - 78.0, 'sesitemu.id   |   WhatsApp CS: '.$this->formatNomorWa(PengaturanSesiTemu::nomorWaAdmin()), 7.8, false, self::WARNA_ABU);
        }

        $judulDokumen = $sudahLunas ? 'KUITANSI PEMBAYARAN' : 'INVOICE TAGIHAN';
        $this->teksKanan($kananX, self::TINGGI - 41.0, $judulDokumen, 8.6, true, self::WARNA_EMAS_TUA);
        $this->teksKanan($kananX, self::TINGGI - 61.0, (string) $transaksi->kode_invoice, 15.0, true, self::WARNA_TINTA);

        $tanggalTerbit = $transaksi->created_at
            ? $transaksi->created_at->translatedFormat('d M Y, H:i').' WIB'
            : '-';
        $this->teksKanan($kananX, self::TINGGI - 76.5, 'Diterbitkan: '.$tanggalTerbit, 8.0, false, self::WARNA_REDUP);

        // Lencana Status Pill di bawah tanggal terbit
        [$bgStatus, $borderStatus, $teksStatus] = match ($transaksi->status) {
            'lunas' => [[0.922, 0.957, 0.937], [0.722, 0.839, 0.780], [0.122, 0.318, 0.231]],
            'menunggu_verifikasi' => [[0.996, 0.965, 0.902], [0.941, 0.824, 0.565], [0.604, 0.357, 0.047]],
            'ditolak' => [[0.996, 0.949, 0.949], [0.973, 0.706, 0.706], [0.725, 0.110, 0.110]],
            default => [[0.957, 0.957, 0.961], [0.831, 0.831, 0.847], [0.247, 0.247, 0.275]],
        };
        $this->lencanaStatusKanan($kananX, self::TINGGI - 103.0, strtoupper($transaksi->labelStatus()), $bgStatus, $borderStatus, $teksStatus);

        // Garis pemisah header
        $yPemisahHeader = self::TINGGI - 122.0;
        $this->garis(self::MARGIN_X, $yPemisahHeader, $kananX, $yPemisahHeader, self::WARNA_GARIS_HALUS, 0.8);

        // 3. Dua Kartu Informasi (Client & Undangan)
        $y = $yPemisahHeader - 20.0;
        $jarakKolom = 16.0;
        $lebarKolom = ($lebarKonten - $jarakKolom) / 2;
        $tinggiKartu = 98.0;
        $yKartu = $y - $tinggiKartu;

        // Kartu Kiri: Ditagihkan Kepada
        $this->kotakMembulat(self::MARGIN_X, $yKartu, $lebarKolom, $tinggiKartu, 8.0, self::WARNA_IVORY, self::WARNA_GARIS_HALUS, 0.65);
        $xKiriDalam = self::MARGIN_X + 15.0;
        $this->teks($xKiriDalam, $yKartu + $tinggiKartu - 19.0, 'DITAGIHKAN KEPADA', 7.2, true, self::WARNA_EMAS_TUA);
        $this->teks($xKiriDalam, $yKartu + $tinggiKartu - 37.0, $this->potongTeks($transaksi->pengguna?->nama ?? '-', 32), 11.0, true, self::WARNA_TINTA);
        $this->teks($xKiriDalam, $yKartu + $tinggiKartu - 53.0, $this->potongTeks($transaksi->pengguna?->email ?? '-', 38), 8.5, false, self::WARNA_REDUP);
        $waClientTampil = $transaksi->pengguna?->nomor_wa ? $this->formatNomorWa($transaksi->pengguna->nomor_wa) : '-';
        $this->teks($xKiriDalam, $yKartu + $tinggiKartu - 68.0, 'WhatsApp: '.$waClientTampil, 8.5, false, self::WARNA_REDUP);
        $this->teks($xKiriDalam, $yKartu + $tinggiKartu - 83.0, 'Layanan: '.$this->labelPaketRingkas($transaksi), 8.2, false, self::WARNA_ABU);

        // Kartu Kanan: Detail Undangan
        $xKananKartu = self::MARGIN_X + $lebarKolom + $jarakKolom;
        $this->kotakMembulat($xKananKartu, $yKartu, $lebarKolom, $tinggiKartu, 8.0, self::WARNA_IVORY, self::WARNA_GARIS_HALUS, 0.65);
        $xKananDalam = $xKananKartu + 15.0;
        $this->teks($xKananDalam, $yKartu + $tinggiKartu - 19.0, 'DETAIL UNDANGAN', 7.2, true, self::WARNA_EMAS_TUA);

        $pasangan = $transaksi->undangan
            ? trim($transaksi->undangan->nama_panggilan_pria.' & '.$transaksi->undangan->nama_panggilan_wanita)
            : '-';
        $slug = $transaksi->undangan ? 'sesitemu.id/'.$transaksi->undangan->slug : '-';
        $namaTema = $transaksi->tema?->nama_tema ?? '-';
        $masaAktifTeks = $transaksi->undangan?->berlaku_sampai
            ? 'Berlaku s.d. '.$transaksi->undangan->berlaku_sampai->translatedFormat('d M Y')
            : 'Durasi '.PengaturanSesiTemu::masaAktifBulan().' bulan setelah aktif';

        $this->teks($xKananDalam, $yKartu + $tinggiKartu - 37.0, $this->potongTeks($pasangan, 32), 11.0, true, self::WARNA_TINTA);
        $this->teks($xKananDalam, $yKartu + $tinggiKartu - 53.0, $this->potongTeks($slug, 38), 8.6, true, self::WARNA_SAGE);
        $this->teks($xKananDalam, $yKartu + $tinggiKartu - 68.0, 'Tema: '.$this->potongTeks($namaTema, 30), 8.5, false, self::WARNA_REDUP);
        $this->teks($xKananDalam, $yKartu + $tinggiKartu - 83.0, $this->potongTeks($masaAktifTeks, 36), 8.2, false, self::WARNA_ABU);

        // 4. Tabel Rincian Layanan & Pembayaran
        $y = $yKartu - 28.0;
        $this->teks(self::MARGIN_X, $y, 'Rincian Layanan & Pembayaran', 10.5, true, self::WARNA_TINTA);
        $y -= 11.0;

        $tinggiHeader = 25.0;
        $yHeader = $y - $tinggiHeader;
        $this->kotakMembulat(self::MARGIN_X, $yHeader, $lebarKonten, $tinggiHeader, 5.5, self::WARNA_HEADER_TABEL, null, 0.0);
        $this->teks(self::MARGIN_X + 14.0, $yHeader + 9.0, 'DESKRIPSI LAYANAN', 7.6, true, self::WARNA_REDUP);
        $this->teksKanan($kananX - 14.0, $yHeader + 9.0, 'NOMINAL', 7.6, true, self::WARNA_REDUP);

        $y = $yHeader - 2.0;
        $masaAktifBulan = PengaturanSesiTemu::masaAktifBulan();

        $barisRincian = [
            [
                'judul' => 'Tema Undangan - '.($transaksi->tema?->nama_tema ?? 'Tema Pilihan'),
                'subjudul' => $this->labelPaketRingkas($transaksi).'  |  Masa aktif '.$masaAktifBulan.' bulan',
                'nominal' => Tema::formatRupiah((int) $transaksi->harga_tema),
                'warnaNominal' => self::WARNA_TINTA,
            ],
        ];

        if ((int) $transaksi->biaya_jasa > 0) {
            $barisRincian[] = [
                'judul' => 'Jasa Input & Tata Letak Admin',
                'subjudul' => 'Layanan bantuan pengisian penuh (Paket Terima Beres)',
                'nominal' => Tema::formatRupiah((int) $transaksi->biaya_jasa),
                'warnaNominal' => self::WARNA_TINTA,
            ];
        }

        if ((int) $transaksi->potongan_promo > 0) {
            $kodePromo = $transaksi->promo?->kode ? 'Kode voucher: '.$transaksi->promo->kode : 'Potongan harga promo';
            $barisRincian[] = [
                'judul' => 'Potongan Voucher / Promo',
                'subjudul' => $kodePromo,
                'nominal' => '- '.Tema::formatRupiah((int) $transaksi->potongan_promo),
                'warnaNominal' => self::WARNA_SAGE,
            ];
        }

        foreach ($barisRincian as $item) {
            $tinggiBaris = 40.0;
            $yBaris = $y - $tinggiBaris;
            $this->garis(self::MARGIN_X, $yBaris, $kananX, $yBaris, [0.925, 0.910, 0.878], 0.55);
            $this->teks(self::MARGIN_X + 14.0, $yBaris + 23.0, $this->potongTeks($item['judul'], 56), 9.4, true, self::WARNA_TINTA);
            $this->teks(self::MARGIN_X + 14.0, $yBaris + 10.0, $this->potongTeks($item['subjudul'], 66), 8.0, false, self::WARNA_ABU);
            $this->teksKanan($kananX - 14.0, $yBaris + 17.5, $item['nominal'], 9.6, true, $item['warnaNominal']);
            $y = $yBaris;
        }

        // 5. Ringkasan Total Pembayaran (Kiri: Info Metode Singkat, Kanan: Subtotal & Total)
        $y -= 16.0;
        $lebarRingkasan = 248.0;
        $xRingkasan = $kananX - $lebarRingkasan;

        // Kiri sejajar ringkasan: metadata pembayaran ringkas
        $this->teks(self::MARGIN_X + 2.0, $y - 2.0, 'METODE PEMBAYARAN', 7.2, true, self::WARNA_ABU);
        $this->teks(self::MARGIN_X + 2.0, $y - 16.0, 'Transfer Bank ('.PengaturanSesiTemu::ambil('nama_bank_pembayaran').')', 8.6, false, self::WARNA_REDUP);
        $this->teks(self::MARGIN_X + 2.0, $y - 30.0, 'Mata Uang: Rupiah (IDR)', 8.2, false, self::WARNA_ABU);

        // Kanan: Subtotal, Diskon (bila ada), dan Kartu Total
        $subtotal = (int) $transaksi->harga_tema + (int) $transaksi->biaya_jasa;
        $yRingkasan = $y - 2.0;

        $this->teks($xRingkasan + 12.0, $yRingkasan, 'Subtotal', 8.6, false, self::WARNA_REDUP);
        $this->teksKanan($kananX - 12.0, $yRingkasan, Tema::formatRupiah($subtotal), 8.8, false, self::WARNA_TINTA);
        $yRingkasan -= 16.0;

        if ((int) $transaksi->potongan_promo > 0) {
            $this->teks($xRingkasan + 12.0, $yRingkasan, 'Diskon Promo', 8.6, false, self::WARNA_SAGE);
            $this->teksKanan($kananX - 12.0, $yRingkasan, '- '.Tema::formatRupiah((int) $transaksi->potongan_promo), 8.8, true, self::WARNA_SAGE);
            $yRingkasan -= 16.0;
        }

        $tinggiTotal = 36.0;
        $yTotal = $yRingkasan - $tinggiTotal + 6.0;
        $this->kotakMembulat($xRingkasan, $yTotal, $lebarRingkasan, $tinggiTotal, 7.0, [0.925, 0.957, 0.941], [0.745, 0.847, 0.796], 0.75);
        $this->teks($xRingkasan + 12.0, $yTotal + 14.0, 'TOTAL BAYAR', 9.0, true, self::WARNA_HIJAU_TUA);
        $this->teksKanan($kananX - 12.0, $yTotal + 12.5, Tema::formatRupiah((int) $transaksi->total_bayar), 13.5, true, self::WARNA_HIJAU_TUA);

        $y = min($y - 44.0, $yTotal) - 24.0;

        // 6. Kartu Status Verifikasi (Lunas) atau Informasi Rekening Pembayaran (Belum Lunas)
        if ($sudahLunas) {
            $barisDetail = [];
            $tglVerif = $transaksi->diverifikasi_pada
                ? $transaksi->diverifikasi_pada->translatedFormat('d M Y, H:i').' WIB'
                : ($transaksi->created_at?->translatedFormat('d M Y, H:i').' WIB' ?? '-');
            $barisDetail[] = [
                'teks' => "Diverifikasi pada {$tglVerif}",
                'tebal' => false,
                'warna' => self::WARNA_REDUP,
            ];
            if ($transaksi->undangan?->berlaku_sampai) {
                $barisDetail[] = [
                    'teks' => 'Masa aktif undangan berlaku sampai '.$transaksi->undangan->berlaku_sampai->translatedFormat('d M Y'),
                    'tebal' => true,
                    'warna' => self::WARNA_HIJAU_TUA,
                ];
            }

            $tinggiKartuInfo = 46.0 + (count($barisDetail) * 16.5);
            $yInfo = $y - $tinggiKartuInfo;

            $this->kotakMembulat(self::MARGIN_X, $yInfo, $lebarKonten, $tinggiKartuInfo, 8.5, [0.949, 0.976, 0.961], [0.745, 0.847, 0.796], 0.75);

            // Ikon lingkaran centang vektor di kiri kartu
            $this->ikonCentang(self::MARGIN_X + 27.0, $yInfo + ($tinggiKartuInfo / 2), 11.5, self::WARNA_HIJAU_TUA);

            // Teks verifikasi
            $xTeksInfo = self::MARGIN_X + 49.0;
            $yBarisInfo = $yInfo + $tinggiKartuInfo - 22.0;
            $this->teks($xTeksInfo, $yBarisInfo, 'PEMBAYARAN TERVERIFIKASI LUNAS', 9.3, true, self::WARNA_HIJAU_TUA);

            foreach ($barisDetail as $baris) {
                $yBarisInfo -= 16.5;
                $this->teks($xTeksInfo, $yBarisInfo, $this->potongTeks($baris['teks'], 62), 8.5, $baris['tebal'], $baris['warna']);
            }

            // Stempel resmi "LUNAS" minimal di sisi kanan kartu
            $lebarStempel = 74.0;
            $tinggiStempel = 30.0;
            $xStempel = $kananX - $lebarStempel - 16.0;
            $yStempel = $yInfo + (($tinggiKartuInfo - $tinggiStempel) / 2);
            $this->kotakMembulat($xStempel, $yStempel, $lebarStempel, $tinggiStempel, 5.0, [0.985, 0.996, 0.990], self::WARNA_SAGE, 1.15);
            $this->kotakMembulat($xStempel + 2.5, $yStempel + 2.5, $lebarStempel - 5.0, $tinggiStempel - 5.0, 3.5, null, [0.722, 0.839, 0.780], 0.55);
            $this->teksTengah($xStempel + ($lebarStempel / 2), $yStempel + 16.0, 'LUNAS', 9.5, true, self::WARNA_HIJAU_TUA);
            $this->teksTengah($xStempel + ($lebarStempel / 2), $yStempel + 6.8, 'TERVERIFIKASI', 5.6, true, self::WARNA_SAGE);

            $y = $yInfo - 16.0;
        } else {
            $catatanBayar = trim((string) PengaturanSesiTemu::ambil('catatan_pembayaran'));
            $barisCatatanBayar = $catatanBayar !== ''
                ? array_slice($this->bungkusTeks($catatanBayar, $lebarKonten - 34.0, 8.0, false), 0, 2)
                : [];

            $tinggiKartuInfo = 68.0 + (count($barisCatatanBayar) * 13.0);
            $yInfo = $y - $tinggiKartuInfo;

            $this->kotakMembulat(self::MARGIN_X, $yInfo, $lebarKonten, $tinggiKartuInfo, 8.5, [0.992, 0.980, 0.949], [0.875, 0.784, 0.569], 0.75);
            $this->kotakMembulat(self::MARGIN_X + 1.0, $yInfo + 8.0, 3.2, $tinggiKartuInfo - 16.0, 1.6, self::WARNA_EMAS, null, 0.0);

            $xTeksInfo = self::MARGIN_X + 16.0;
            $yBarisInfo = $yInfo + $tinggiKartuInfo - 21.0;
            $this->teks($xTeksInfo, $yBarisInfo, 'INFORMASI REKENING PEMBAYARAN', 8.2, true, self::WARNA_EMAS_TUA);

            $bank = PengaturanSesiTemu::ambil('nama_bank_pembayaran');
            $norek = PengaturanSesiTemu::ambil('nomor_rekening_pembayaran');
            $atasNama = PengaturanSesiTemu::ambil('atas_nama_rekening');

            $yBarisInfo -= 19.0;
            $this->teks($xTeksInfo, $yBarisInfo, "{$bank}   |   {$norek}", 11.0, true, self::WARNA_TINTA);

            $yBarisInfo -= 15.0;
            $this->teks($xTeksInfo, $yBarisInfo, "Atas Nama: {$atasNama}", 8.5, false, self::WARNA_REDUP);

            foreach ($barisCatatanBayar as $barisCatatan) {
                $yBarisInfo -= 13.0;
                $this->teks($xTeksInfo, $yBarisInfo, $barisCatatan, 8.0, false, self::WARNA_ABU);
            }

            $y = $yInfo - 16.0;
        }

        // 7. Blok TTD Elektronik QR Code (khusus kuitansi lunas) & Catatan Admin / Alasan Penolakan
        if ($sudahLunas) {
            $this->gambarBlokTtdElektronik($transaksi, $y, $lebarKonten, $kananX);
        } elseif ($transaksi->catatan_admin) {
            $barisCatatan = array_slice($this->bungkusTeks((string) $transaksi->catatan_admin, $lebarKonten - 32.0, 8.5, false), 0, 4);
            $tinggiCatatan = 34.0 + (count($barisCatatan) * 13.5);
            $yCatatan = $y - $tinggiCatatan;

            $adalahDitolak = $transaksi->status === 'ditolak';
            $bgCatatan = $adalahDitolak ? [0.996, 0.949, 0.949] : self::WARNA_IVORY;
            $borderCatatan = $adalahDitolak ? [0.965, 0.741, 0.741] : self::WARNA_GARIS_HALUS;
            $warnaJudulCatatan = $adalahDitolak ? [0.725, 0.110, 0.110] : self::WARNA_EMAS_TUA;
            $judulCatatan = $adalahDitolak ? 'ALASAN PENOLAKAN PEMBAYARAN' : 'CATATAN ADMIN';

            $this->kotakMembulat(self::MARGIN_X, $yCatatan, $lebarKonten, $tinggiCatatan, 7.5, $bgCatatan, $borderCatatan, 0.65);
            $this->teks(self::MARGIN_X + 14.0, $yCatatan + $tinggiCatatan - 18.5, $judulCatatan, 7.6, true, $warnaJudulCatatan);

            $yTeksCatatan = $yCatatan + $tinggiCatatan - 33.5;
            foreach ($barisCatatan as $baris) {
                $this->teks(self::MARGIN_X + 14.0, $yTeksCatatan, $baris, 8.5, false, self::WARNA_TINTA);
                $yTeksCatatan -= 13.5;
            }
        }

        // 8. Footer Editorial Bersih di Bagian Bawah Halaman
        $this->garis(self::MARGIN_X, 58.0, $kananX, 58.0, self::WARNA_GARIS_HALUS, 0.65);
        $this->teks(self::MARGIN_X, 42.0, 'SesiTemu - Platform Undangan Digital', 8.2, true, self::WARNA_HIJAU_TUA);
        $this->teks(self::MARGIN_X, 30.0, 'Terima kasih telah mempercayakan momen spesial Anda kepada SesiTemu.', 7.6, false, self::WARNA_ABU);

        $this->teksKanan($kananX, 42.0, 'sesitemu.id', 8.2, true, self::WARNA_EMAS_TUA);
        $this->teksKanan(
            $kananX,
            30.0,
            $sudahLunas
                ? 'Dokumen elektronik sah - pindai QR untuk verifikasi keaslian'
                : 'Dokumen elektronik resmi & sah tanpa tanda tangan basah',
            7.6,
            false,
            self::WARNA_ABU
        );

        // Garis tipis penutup di tepi bawah halaman
        $this->kotakIsi(0.0, 0.0, self::LEBAR, 3.0, self::WARNA_HIJAU_TUA);

        return $this->rakitPdfSatuHalaman();
    }

    private function labelPaketRingkas(Transaksi $transaksi): string
    {
        return $transaksi->paket === 'terima_beres'
            ? 'Paket Terima Beres'
            : 'Paket Mandiri (Input Sendiri)';
    }

    private function formatNomorWa(string $nomor): string
    {
        $digit = preg_replace('/\D+/', '', $nomor) ?? '';
        if ($digit === '') {
            return '-';
        }
        if (str_starts_with($digit, '0')) {
            $digit = '62'.substr($digit, 1);
        }

        return '+'.$digit;
    }

    /**
     * Memuat logo horizontal resmi SesiTemu dan mengonversinya menjadi RGB lossless terkompresi FlateDecode.
     * Hasil disimpan di Laravel Cache (dengan mtime berkas) + memori proses agar tidak mengulang pixel loop per request.
     *
     * @return array{lebar: int, tinggi: int, data: string}|null
     */
    private function muatLogoHorizontal(): ?array
    {
        if (self::$logoSudahDicoba) {
            return self::$cacheLogoHorizontal;
        }
        self::$logoSudahDicoba = true;

        $pathLogo = public_path('logo/logo-horizontal.webp');
        if (! is_file($pathLogo) || ! function_exists('imagecreatefromwebp') || ! function_exists('gzcompress')) {
            return null;
        }

        $mtime = (int) (@filemtime($pathLogo) ?: 0);
        $cacheKey = "sesitemu.pdf_logo_horizontal_v1.{$mtime}";

        $tercache = Cache::remember($cacheKey, now()->addDays(7), static function () use ($pathLogo): ?array {
            $sumber = @imagecreatefromwebp($pathLogo);
            if ($sumber === false) {
                return null;
            }

            $lebarAsli = imagesx($sumber);
            $tinggiAsli = imagesy($sumber);
            if ($lebarAsli <= 0 || $tinggiAsli <= 0) {
                imagedestroy($sumber);

                return null;
            }

            $lebarTarget = min(560, $lebarAsli);
            $tinggiTarget = max(1, (int) round($tinggiAsli * ($lebarTarget / $lebarAsli)));

            $kanvas = imagecreatetruecolor($lebarTarget, $tinggiTarget);
            $putih = imagecolorallocate($kanvas, 255, 255, 255);
            imagefilledrectangle($kanvas, 0, 0, $lebarTarget, $tinggiTarget, $putih);
            imagealphablending($kanvas, true);
            imagecopyresampled($kanvas, $sumber, 0, 0, 0, 0, $lebarTarget, $tinggiTarget, $lebarAsli, $tinggiAsli);
            imagedestroy($sumber);

            $rgb = '';
            for ($y = 0; $y < $tinggiTarget; $y++) {
                $baris = '';
                for ($x = 0; $x < $lebarTarget; $x++) {
                    $warna = imagecolorat($kanvas, $x, $y);
                    $baris .= chr(($warna >> 16) & 0xFF).chr(($warna >> 8) & 0xFF).chr($warna & 0xFF);
                }
                $rgb .= $baris;
            }
            imagedestroy($kanvas);

            $terkompresi = gzcompress($rgb, 6);
            if ($terkompresi === false) {
                return null;
            }

            return [
                'lebar' => $lebarTarget,
                'tinggi' => $tinggiTarget,
                'data' => base64_encode($terkompresi),
            ];
        });

        if (! is_array($tercache) || ! isset($tercache['data'])) {
            return null;
        }

        $biner = base64_decode((string) $tercache['data'], true);
        if ($biner === false) {
            return null;
        }

        self::$cacheLogoHorizontal = [
            'lebar' => (int) $tercache['lebar'],
            'tinggi' => (int) $tercache['tinggi'],
            'data' => $biner,
        ];

        return self::$cacheLogoHorizontal;
    }

    private function gambarLogo(float $x, float $y, float $w, float $h): void
    {
        $this->stream .= sprintf("q %.2f 0 0 %.2f %.2f %.2f cm /ImLogo Do Q\n", $w, $h, $x, $y);
    }

    /**
     * @param  array{0: float, 1: float, 2: float}  $rgbBg
     * @param  array{0: float, 1: float, 2: float}  $rgbBorder
     * @param  array{0: float, 1: float, 2: float}  $rgbTeks
     */
    private function lencanaStatusKanan(float $xKanan, float $yBawah, string $label, array $rgbBg, array $rgbBorder, array $rgbTeks): void
    {
        $ukuranTeks = 7.4;
        $lebarTeks = $this->estimasiLebarTeks($label, $ukuranTeks, true);
        $tinggiPill = 19.0;
        $lebarPill = $lebarTeks + 22.0;
        $xPill = $xKanan - $lebarPill;

        $this->kotakMembulat($xPill, $yBawah, $lebarPill, $tinggiPill, $tinggiPill / 2, $rgbBg, $rgbBorder, 0.7);
        $this->teksTengah($xPill + ($lebarPill / 2), $yBawah + 6.7, $label, $ukuranTeks, true, $rgbTeks);
    }

    /**
     * Menggambar lingkaran isi dengan ikon centang putih di tengah.
     *
     * @param  array{0: float, 1: float, 2: float}  $rgbLingkaran
     */
    private function ikonCentang(float $cx, float $cy, float $r, array $rgbLingkaran): void
    {
        $k = $r * 0.55228475;
        $this->stream .= sprintf(
            "%.3f %.3f %.3f rg %.2f %.2f m %.2f %.2f %.2f %.2f %.2f %.2f c %.2f %.2f %.2f %.2f %.2f %.2f c %.2f %.2f %.2f %.2f %.2f %.2f c %.2f %.2f %.2f %.2f %.2f %.2f c f\n",
            $rgbLingkaran[0],
            $rgbLingkaran[1],
            $rgbLingkaran[2],
            $cx + $r,
            $cy,
            $cx + $r,
            $cy + $k,
            $cx + $k,
            $cy + $r,
            $cx,
            $cy + $r,
            $cx - $k,
            $cy + $r,
            $cx - $r,
            $cy + $k,
            $cx - $r,
            $cy,
            $cx - $r,
            $cy - $k,
            $cx - $k,
            $cy - $r,
            $cx,
            $cy - $r,
            $cx + $k,
            $cy - $r,
            $cx + $r,
            $cy - $k,
            $cx + $r,
            $cy
        );

        // Garis centang putih
        $this->stream .= sprintf(
            "q 1 J 1 j 1.75 w 1.000 1.000 1.000 RG %.2f %.2f m %.2f %.2f l %.2f %.2f l S Q\n",
            $cx - ($r * 0.42),
            $cy - ($r * 0.02),
            $cx - ($r * 0.10),
            $cy - ($r * 0.34),
            $cx + ($r * 0.44),
            $cy + ($r * 0.32)
        );
    }

    /**
     * Menggambar persegi panjang bersudut membulat menggunakan kurva Bezier kubik PDF.
     *
     * @param  array{0: float, 1: float, 2: float}|null  $rgbIsi
     * @param  array{0: float, 1: float, 2: float}|null  $rgbGaris
     */
    private function kotakMembulat(float $x, float $y, float $w, float $h, float $r, ?array $rgbIsi = null, ?array $rgbGaris = null, float $tebal = 0.65): void
    {
        $r = min($r, $w / 2, $h / 2);
        $k = $r * 0.55228475;
        $x2 = $x + $w;
        $y2 = $y + $h;

        $cmd = '';
        if ($rgbIsi !== null) {
            $cmd .= sprintf('%.3f %.3f %.3f rg ', $rgbIsi[0], $rgbIsi[1], $rgbIsi[2]);
        }
        if ($rgbGaris !== null) {
            $cmd .= sprintf('%.2f w %.3f %.3f %.3f RG ', $tebal, $rgbGaris[0], $rgbGaris[1], $rgbGaris[2]);
        }

        $path = sprintf(
            '%.2f %.2f m %.2f %.2f l %.2f %.2f %.2f %.2f %.2f %.2f c %.2f %.2f l %.2f %.2f %.2f %.2f %.2f %.2f c %.2f %.2f l %.2f %.2f %.2f %.2f %.2f %.2f c %.2f %.2f l %.2f %.2f %.2f %.2f %.2f %.2f c',
            $x + $r,
            $y,
            $x2 - $r,
            $y,
            $x2 - $r + $k,
            $y,
            $x2,
            $y + $r - $k,
            $x2,
            $y + $r,
            $x2,
            $y2 - $r,
            $x2,
            $y2 - $r + $k,
            $x2 - $r + $k,
            $y2,
            $x2 - $r,
            $y2,
            $x + $r,
            $y2,
            $x + $r - $k,
            $y2,
            $x,
            $y2 - $r + $k,
            $x,
            $y2 - $r,
            $x,
            $y + $r,
            $x,
            $y + $r - $k,
            $x + $r - $k,
            $y,
            $x + $r,
            $y
        );

        $op = match (true) {
            $rgbIsi !== null && $rgbGaris !== null => 'B',
            $rgbIsi !== null => 'f',
            default => 'S',
        };

        $this->stream .= "{$cmd}{$path} {$op}\n";
    }

    /**
     * @param  array{0: float, 1: float, 2: float}  $rgb
     */
    private function teks(float $x, float $y, string $teks, float $ukuran, bool $tebal = false, array $rgb = [0.125, 0.145, 0.133]): void
    {
        $this->tulisTeks($this->stream, $x, $y, $teks, $ukuran, $tebal, $rgb);
    }

    /**
     * @param  array{0: float, 1: float, 2: float}  $rgb
     */
    private function teksKanan(float $xKanan, float $y, string $teks, float $ukuran, bool $tebal = false, array $rgb = [0.125, 0.145, 0.133]): void
    {
        $this->tulisTeksKanan($this->stream, $xKanan, $y, $teks, $ukuran, $tebal, $rgb);
    }

    /**
     * @param  array{0: float, 1: float, 2: float}  $rgb
     */
    private function teksTengah(float $xTengah, float $y, string $teks, float $ukuran, bool $tebal = false, array $rgb = [0.125, 0.145, 0.133]): void
    {
        $this->tulisTeksTengah($this->stream, $xTengah, $y, $teks, $ukuran, $tebal, $rgb);
    }

    /**
     * @param  array{0: float, 1: float, 2: float}  $rgb
     */
    private function kotakIsi(float $x, float $y, float $w, float $h, array $rgb): void
    {
        $this->tulisKotakIsi($this->stream, $x, $y, $w, $h, $rgb);
    }

    /**
     * @param  array{0: float, 1: float, 2: float}  $rgb
     */
    private function garis(float $x1, float $y1, float $x2, float $y2, array $rgb, float $tebal = 0.6): void
    {
        $this->tulisGaris($this->stream, $x1, $y1, $x2, $y2, $rgb, $tebal);
    }

    /**
     * Menggambar blok dua kolom untuk verifikasi keaslian dokumen (kiri) dan
     * Tanda Tangan Elektronik berbasis QR Code vektor (kanan) pada kuitansi lunas.
     */
    private function gambarBlokTtdElektronik(Transaksi $transaksi, float $yAtas, float $lebarKonten, float $kananX): void
    {
        $lebarBlokTtd = 178.0;
        $jarakKolom = 18.0;
        $lebarKiri = $lebarKonten - $lebarBlokTtd - $jarakKolom;
        $xBlokTtd = $kananX - $lebarBlokTtd;
        $cxTtd = $xBlokTtd + ($lebarBlokTtd / 2);

        $penandaTangan = PengaturanSesiTemu::penandaTanganKuitansi();
        $kodeVerifikasi = $transaksi->kodeVerifikasiDokumen();
        $urlVerifikasi = $transaksi->urlVerifikasiKuitansi();
        $tglPengesahan = ($transaksi->diverifikasi_pada ?? $transaksi->created_at)?->translatedFormat('d M Y') ?? '-';

        $tinggiTtd = 138.0;
        $yTtdBawah = max(68.0, $yAtas - $tinggiTtd);
        $yTtdAtas = $yTtdBawah + $tinggiTtd;

        // Kolom Kanan: Blok Tanda Tangan Elektronik QR Code
        $this->teksTengah($cxTtd, $yTtdAtas - 10.0, 'Disahkan secara elektronik,', 7.8, false, self::WARNA_REDUP);
        $this->teksTengah($cxTtd, $yTtdAtas - 21.0, $tglPengesahan, 7.5, false, self::WARNA_ABU);

        $ukuranKotakQr = 76.0;
        $paddingQr = 5.5;
        $xKotakQr = $cxTtd - ($ukuranKotakQr / 2);
        $yKotakQr = $yTtdAtas - 28.0 - $ukuranKotakQr;

        $this->kotakMembulat(
            $xKotakQr,
            $yKotakQr,
            $ukuranKotakQr,
            $ukuranKotakQr,
            6.0,
            [1.0, 1.0, 1.0],
            [0.835, 0.757, 0.569],
            0.85
        );

        if ($urlVerifikasi !== null && $urlVerifikasi !== '') {
            $this->gambarQrCode(
                $urlVerifikasi,
                $xKotakQr + $paddingQr,
                $yKotakQr + $paddingQr,
                $ukuranKotakQr - (2 * $paddingQr),
                self::WARNA_HIJAU_TUA
            );
            $this->tambahTautanPdf(
                $xKotakQr,
                $yKotakQr,
                $xKotakQr + $ukuranKotakQr,
                $yKotakQr + $ukuranKotakQr,
                $urlVerifikasi
            );
        }

        $yGarisTtd = $yKotakQr - 7.5;
        $this->garis($cxTtd - 68.0, $yGarisTtd, $cxTtd + 68.0, $yGarisTtd, self::WARNA_GARIS_HALUS, 0.7);
        $this->teksTengah($cxTtd, $yGarisTtd - 12.0, $this->potongTeks($penandaTangan['nama'], 28), 9.0, true, self::WARNA_TINTA);
        $this->teksTengah($cxTtd, $yGarisTtd - 23.0, $this->potongTeks($penandaTangan['jabatan'], 34), 7.5, false, self::WARNA_REDUP);

        // Kolom Kiri: Catatan Admin (bila ada) + Kartu Info Verifikasi Keaslian
        $yKiriAktif = $yTtdAtas;
        if ($transaksi->catatan_admin) {
            $barisCatatan = array_slice($this->bungkusTeks((string) $transaksi->catatan_admin, $lebarKiri - 28.0, 8.0, false), 0, 2);
            $tinggiCatatan = 28.0 + (count($barisCatatan) * 12.0);
            $yCatatan = $yKiriAktif - $tinggiCatatan;

            $this->kotakMembulat(self::MARGIN_X, $yCatatan, $lebarKiri, $tinggiCatatan, 7.5, self::WARNA_IVORY, self::WARNA_GARIS_HALUS, 0.65);
            $this->teks(self::MARGIN_X + 13.0, $yCatatan + $tinggiCatatan - 16.5, 'CATATAN ADMIN', 7.2, true, self::WARNA_EMAS_TUA);

            $yTeksCatatan = $yCatatan + $tinggiCatatan - 29.5;
            foreach ($barisCatatan as $baris) {
                $this->teks(self::MARGIN_X + 13.0, $yTeksCatatan, $baris, 8.0, false, self::WARNA_TINTA);
                $yTeksCatatan -= 12.0;
            }

            $yKiriAktif = $yCatatan - 8.0;
            $tinggiVerif = max(72.0, $yKiriAktif - $yTtdBawah);
            $yVerif = $yKiriAktif - $tinggiVerif;
        } else {
            $tinggiVerif = 88.0;
            $yVerif = $yKotakQr - 6.0;
        }

        $this->kotakMembulat(self::MARGIN_X, $yVerif, $lebarKiri, $tinggiVerif, 7.5, self::WARNA_IVORY, self::WARNA_GARIS_HALUS, 0.65);
        $xDalamKiri = self::MARGIN_X + 13.0;
        $yDalamKiri = $yVerif + $tinggiVerif - 17.0;

        $this->teks($xDalamKiri, $yDalamKiri, 'VERIFIKASI KEASLIAN DOKUMEN', 7.3, true, self::WARNA_EMAS_TUA);
        $this->teks($xDalamKiri, $yDalamKiri - 15.5, 'Kode Verifikasi: '.$kodeVerifikasi, 8.6, true, self::WARNA_HIJAU_TUA);
        $this->teks($xDalamKiri, $yDalamKiri - 31.0, 'Pindai QR Code di samping atau klik kotak QR untuk', 7.8, false, self::WARNA_REDUP);
        $this->teks($xDalamKiri, $yDalamKiri - 42.5, 'memverifikasi keaslian kuitansi di portal resmi sesitemu.id.', 7.8, false, self::WARNA_REDUP);
        if ($tinggiVerif >= 82.0) {
            $this->teks($xDalamKiri, $yDalamKiri - 58.0, 'Tanda tangan elektronik sah sesuai catatan transaksi SesiTemu.', 7.3, false, self::WARNA_ABU);
        }
    }

    /**
     * Menggambar QR Code sebagai vektor tajam langsung ke stream PDF dengan penggabungan run horizontal.
     *
     * @param  array{0: float, 1: float, 2: float}  $rgb
     */
    private function gambarQrCode(string $isi, float $x, float $y, float $ukuranPt, array $rgb): void
    {
        try {
            $matriks = PembuatMatriksQr::buat($isi);
        } catch (Throwable) {
            return;
        }

        $jumlahModul = count($matriks);
        if ($jumlahModul <= 0) {
            return;
        }

        $ukuranModul = $ukuranPt / $jumlahModul;
        $potonganPath = '';

        for ($baris = 0; $baris < $jumlahModul; $baris++) {
            $yPdf = $y + (($jumlahModul - 1 - $baris) * $ukuranModul);
            $kolom = 0;

            while ($kolom < $jumlahModul) {
                if (! $matriks[$baris][$kolom]) {
                    $kolom++;

                    continue;
                }

                $awal = $kolom;
                while ($kolom < $jumlahModul && $matriks[$baris][$kolom]) {
                    $kolom++;
                }

                $xPdf = $x + ($awal * $ukuranModul);
                $lebarRun = ($kolom - $awal) * $ukuranModul;
                $potonganPath .= sprintf('%.3f %.3f %.3f %.3f re ', $xPdf, $yPdf, $lebarRun, $ukuranModul);
            }
        }

        if ($potonganPath !== '') {
            $this->stream .= sprintf(
                "q %.3f %.3f %.3f rg %sf Q\n",
                $rgb[0],
                $rgb[1],
                $rgb[2],
                $potonganPath
            );
        }
    }

    private function tambahTautanPdf(float $x1, float $y1, float $x2, float $y2, string $uri): void
    {
        $this->tautanPdf[] = [
            'x1' => $x1,
            'y1' => $y1,
            'x2' => $x2,
            'y2' => $y2,
            'uri' => $uri,
        ];
    }

    private function rakitPdfSatuHalaman(): string
    {
        $panjangStream = strlen($this->stream);
        $sumberXObject = $this->logoEmbed !== null ? ' /XObject << /ImLogo 7 0 R >>' : '';
        $idBerikutnya = $this->logoEmbed !== null ? 8 : 7;

        $daftarIdAnotasi = [];
        $objekAnotasi = [];
        foreach ($this->tautanPdf as $tautan) {
            $idAnotasi = $idBerikutnya++;
            $daftarIdAnotasi[] = "{$idAnotasi} 0 R";
            $objekAnotasi[$idAnotasi] = sprintf(
                '<< /Type /Annot /Subtype /Link /Rect [%.2f %.2f %.2f %.2f] /Border [0 0 0] /A << /S /URI /URI (%s) >> >>',
                $tautan['x1'],
                $tautan['y1'],
                $tautan['x2'],
                $tautan['y2'],
                $this->escapePdfString($tautan['uri'])
            );
        }

        $bagianAnnots = $daftarIdAnotasi !== []
            ? ' /Annots ['.implode(' ', $daftarIdAnotasi).']'
            : '';

        $objek = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [5 0 R] /Count 1 >>',
            3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
            5 => sprintf(
                '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2f %.2f] /Resources << /Font << /F1 3 0 R /F2 4 0 R >>%s >> /Contents 6 0 R%s >>',
                self::LEBAR,
                self::TINGGI,
                $sumberXObject,
                $bagianAnnots
            ),
            6 => "<< /Length {$panjangStream} >>\nstream\n{$this->stream}endstream",
        ];

        if ($this->logoEmbed !== null) {
            $panjangLogo = strlen($this->logoEmbed['data']);
            $objek[7] = sprintf(
                "<< /Type /XObject /Subtype /Image /Width %d /Height %d /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /FlateDecode /Length %d >>\nstream\n%s\nendstream",
                $this->logoEmbed['lebar'],
                $this->logoEmbed['tinggi'],
                $panjangLogo,
                $this->logoEmbed['data']
            );
        }

        foreach ($objekAnotasi as $idAnotasi => $isiAnotasi) {
            $objek[$idAnotasi] = $isiAnotasi;
        }

        return $this->rakitBerkasPdf($objek);
    }
}

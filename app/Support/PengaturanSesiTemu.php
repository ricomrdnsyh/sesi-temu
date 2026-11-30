<?php

namespace App\Support;

use App\Models\PengaturanPlatform;
use App\Models\Tema;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

class PengaturanSesiTemu
{
    private const CACHE_KEY = 'sesitemu.pengaturan_platform';

    private const MEMO_BINDING = 'sesitemu.pengaturan_platform.memo';

    /**
     * Nilai bawaan platform bila belum ada baris konfigurasi di database.
     *
     * @var array<string, string>
     */
    public const BAWAAN = [
        'nomor_wa_admin' => '6281234567890',
        'masa_aktif_bulan' => '3',
        'biaya_terima_beres' => '50000',
        'nama_bank_pembayaran' => 'BCA',
        'nomor_rekening_pembayaran' => '1234567890',
        'atas_nama_rekening' => 'PT SesiTemu Digital',
        'catatan_pembayaran' => 'Cantumkan slug undangan pada berita acara transfer lalu unggah bukti transfer atau konfirmasi ke WhatsApp Admin.',
        'qris_pembayaran' => '',
        'nama_penanda_tangan_kuitansi' => 'Tim Keuangan SesiTemu',
        'jabatan_penanda_tangan_kuitansi' => 'Finance & Operations SesiTemu',
    ];

    /**
     * @return array<string, string>
     */
    public static function semua(): array
    {
        $app = app();
        if ($app->bound(self::MEMO_BINDING)) {
            /** @var array<string, string> $memo */
            $memo = $app->make(self::MEMO_BINDING);

            return $memo;
        }

        try {
            /** @var array<string, string> $tersimpan */
            $tersimpan = Cache::remember(self::CACHE_KEY, now()->addHours(12), function (): array {
                return PengaturanPlatform::query()
                    ->pluck('nilai', 'kunci')
                    ->map(static fn ($nilai): string => (string) ($nilai ?? ''))
                    ->all();
            });

            $hasil = array_merge(self::BAWAAN, array_filter(
                $tersimpan,
                static fn (string $nilai): bool => $nilai !== ''
            ));

            $app->instance(self::MEMO_BINDING, $hasil);

            return $hasil;
        } catch (Throwable) {
            return self::BAWAAN;
        }
    }

    public static function ambil(string $kunci, ?string $bawaan = null): string
    {
        $semua = self::semua();

        if (array_key_exists($kunci, $semua) && $semua[$kunci] !== '') {
            return $semua[$kunci];
        }

        return $bawaan ?? (self::BAWAAN[$kunci] ?? '');
    }

    /**
     * @param  array<string, string|int|null>  $pasangan
     */
    public static function simpanBulk(array $pasangan): void
    {
        if ($pasangan === []) {
            return;
        }

        $sekarang = now();
        $baris = [];
        foreach ($pasangan as $kunci => $nilai) {
            $baris[] = [
                'kunci' => (string) $kunci,
                'nilai' => (string) ($nilai ?? ''),
                'created_at' => $sekarang,
                'updated_at' => $sekarang,
            ];
        }

        DB::transaction(static function () use ($baris): void {
            PengaturanPlatform::upsert($baris, ['kunci'], ['nilai', 'updated_at']);
        });

        self::bersihkanCache();
    }

    public static function bersihkanCache(): void
    {
        app()->forgetInstance(self::MEMO_BINDING);
        Cache::forget(self::CACHE_KEY);
    }

    public static function nomorWaAdmin(): string
    {
        $bersih = preg_replace('/[^0-9]/', '', self::ambil('nomor_wa_admin')) ?: self::BAWAAN['nomor_wa_admin'];

        if (str_starts_with($bersih, '0')) {
            return '62'.substr($bersih, 1);
        }

        return $bersih;
    }

    public static function sapaanWaktu(): string
    {
        $jam = (int) now()->format('H');

        return match (true) {
            $jam >= 4 && $jam < 11 => 'pagi',
            $jam >= 11 && $jam < 15 => 'siang',
            $jam >= 15 && $jam < 18 => 'sore',
            default => 'malam',
        };
    }

    public static function urlWa(string $nomor, string $pesan = ''): string
    {
        $nomorBersih = preg_replace('/[^0-9]/', '', $nomor) ?: '';
        if ($nomorBersih !== '' && str_starts_with($nomorBersih, '0')) {
            $nomorBersih = '62'.substr($nomorBersih, 1);
        }

        if ($pesan === '') {
            return 'https://api.whatsapp.com/send?phone='.$nomorBersih;
        }

        $pesanCrlf = preg_replace("/\r\n|\r|\n/", "\r\n", trim($pesan)) ?? trim($pesan);

        return 'https://api.whatsapp.com/send?phone='.$nomorBersih.'&text='.rawurlencode($pesanCrlf);
    }

    public static function urlWaAdmin(string $pesan = ''): string
    {
        $url = 'https://wa.me/'.self::nomorWaAdmin();

        if ($pesan !== '') {
            return $url.'?text='.urlencode($pesan);
        }

        return $url;
    }

    public static function masaAktifBulan(): int
    {
        $bulan = (int) self::ambil('masa_aktif_bulan');

        return $bulan > 0 ? $bulan : 3;
    }

    public static function biayaTerimaBeres(): int
    {
        $biaya = (int) self::ambil('biaya_terima_beres', (string) Tema::BIAYA_JASA_TERIMA_BERES);

        return $biaya >= 0 ? $biaya : Tema::BIAYA_JASA_TERIMA_BERES;
    }

    /**
     * @return array{bank: string, rekening: string, atas_nama: string, catatan: string, qris_url: ?string}
     */
    public static function infoRekening(): array
    {
        $qrisPath = self::ambil('qris_pembayaran');

        return [
            'bank' => self::ambil('nama_bank_pembayaran'),
            'rekening' => self::ambil('nomor_rekening_pembayaran'),
            'atas_nama' => self::ambil('atas_nama_rekening'),
            'catatan' => self::ambil('catatan_pembayaran'),
            'qris_url' => MediaPublik::url($qrisPath !== '' ? $qrisPath : null),
        ];
    }

    /**
     * @return array{nama: string, jabatan: string}
     */
    public static function penandaTanganKuitansi(): array
    {
        return [
            'nama' => self::ambil('nama_penanda_tangan_kuitansi'),
            'jabatan' => self::ambil('jabatan_penanda_tangan_kuitansi'),
        ];
    }
}

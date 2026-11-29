<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\MusikLatar;
use App\Models\Undangan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SanitasiPengaturanUndangan
{
    /**
     * @var list<string>
     */
    public const KUNCI_TEKS_DIIZINKAN = [
        'sampul_judul',
        'sampul_tombol',
        'sampul_sapaan',
        'sampul_catatan',
        'judul_mempelai',
        'pengantar_mempelai',
        'label_pria',
        'label_wanita',
        'judul_hitung_mundur',
        'pengantar_hitung_mundur',
        'judul_acara',
        'judul_cerita',
        'judul_galeri',
        'judul_amplop',
        'pengantar_amplop',
        'judul_buku_tamu',
        'doa_judul',
        'doa_arab',
        'doa_latin',
        'doa_isi',
        'judul_turut_mengundang',
        'judul_penutup',
        'ucapan_penutup',
        'label_penutup',
    ];

    /**
     * @var array<string, string>
     */
    public const DOA_BAWAAN = [
        'doa_judul' => 'Doa Untuk Pengantin',
        'doa_arab' => 'بَارَكَ اللّٰهُ لَكَ وَبَارَكَ عَلَيْكَ وَجَمَعَ بَيْنَكُمَا فِي خَيْرٍ',
        'doa_latin' => 'Baarakallahu laka wa baaraka ‘alaika wa jama‘a bainakuma fii khair.',
        'doa_isi' => 'Semoga Allah memberkahimu di waktu bahagia dan memberkahimu di waktu susah, serta semoga Allah mempersatukan kalian berdua dalam kebaikan. (HR. Abu Daud)',
    ];

    /**
     * @var list<string>
     */
    public const TAB_EDITOR_VALID = [
        'tema',
        'ayat',
        'mempelai',
        'hitung_mundur',
        'acara',
        'dress_code',
        'live_streaming',
        'cerita',
        'galeri',
        'amplop',
        'buku_tamu',
        'doa_pengantin',
        'turut_mengundang',
        'penutup',
        'aktivasi',
    ];

    /**
     * @var list<string>
     */
    public const FOKUS_BAGIAN_VALID = [
        'tema',
        'ayat',
        'mempelai',
        'hitung_mundur',
        'acara',
        'dress_code',
        'live_streaming',
        'cerita',
        'galeri',
        'amplop',
        'buku_tamu',
        'doa_pengantin',
        'turut_mengundang',
        'penutup',
    ];

    public const MAKS_BAB_CERITA = 12;

    /**
     * Menyaring array teks kustom dari request terhadap daftar kunci aman dan teks bawaan tema.
     *
     * @param  array<string, mixed>  $teksTersimpan
     * @param  array<string, mixed>  $inputTeks
     * @return array<string, mixed>
     */
    public function gabungkanTeksKustom(
        Undangan $undangan,
        array $teksTersimpan,
        array $inputTeks,
        bool $doaDisertakan = false
    ): array {
        $teksBawaanTema = $undangan->teksBawaanTema();

        foreach (self::KUNCI_TEKS_DIIZINKAN as $kunciTeks) {
            if (! array_key_exists($kunciTeks, $inputTeks)) {
                continue;
            }

            $nilaiBaru = Str::limit(trim((string) ($inputTeks[$kunciTeks] ?? '')), 1000, '');
            $bawaanKunci = $teksBawaanTema[$kunciTeks] ?? null;
            $teksTersimpan[$kunciTeks] = ($bawaanKunci !== null && $nilaiBaru === $bawaanKunci)
                ? ''
                : $nilaiBaru;
        }

        if ($doaDisertakan) {
            $doaBerubah = false;
            foreach (self::DOA_BAWAAN as $kunciDoa => $nilaiBawaanDoa) {
                if (
                    array_key_exists($kunciDoa, $inputTeks)
                    && trim((string) ($teksTersimpan[$kunciDoa] ?? '')) !== $nilaiBawaanDoa
                ) {
                    $doaBerubah = true;
                    break;
                }
            }

            if ($doaBerubah || ! empty($teksTersimpan['doa_kustom'])) {
                $teksTersimpan['doa_kustom'] = true;
            }
        }

        return $teksTersimpan;
    }

    /**
     * @param  array<int|string, mixed>  $warnaMentah
     * @return array{catatan: string, warna: list<string>}
     */
    public function sanitasiDressCode(string $catatan, array $warnaMentah): array
    {
        $warnaBersih = [];
        foreach ($warnaMentah as $hex) {
            $kode = strtoupper(trim((string) $hex));
            if (preg_match('/^#[0-9A-F]{6}$/', $kode) === 1 && ! in_array($kode, $warnaBersih, true)) {
                $warnaBersih[] = $kode;
            }
            if (count($warnaBersih) >= 5) {
                break;
            }
        }

        return [
            'catatan' => Str::limit(trim($catatan), 300, ''),
            'warna' => $warnaBersih,
        ];
    }

    /**
     * @return array{instagram_pria: string, instagram_wanita: string}
     */
    public function sanitasiSosialMedia(string $igPria, string $igWanita): array
    {
        return [
            'instagram_pria' => Undangan::bersihkanUsernameInstagram($igPria),
            'instagram_wanita' => Undangan::bersihkanUsernameInstagram($igWanita),
        ];
    }

    public function sanitasiHashtag(string $input, ?Undangan $undanganUntukBawaan = null): string
    {
        $hashtagBersih = ltrim(trim($input), '# ');
        $hashtagFinal = $hashtagBersih !== '' ? '#'.Str::limit($hashtagBersih, 79, '') : '';

        if ($undanganUntukBawaan !== null && $hashtagFinal === $undanganUntukBawaan->hashtagBawaan()) {
            return '';
        }

        return $hashtagFinal;
    }

    /**
     * @return array{aktif: bool, platform: string, link: string}
     */
    public function sanitasiLiveStreaming(bool $aktif, string $platform, string $link): array
    {
        $linkAman = Undangan::urlAman($link) ?? '';

        return [
            'aktif' => $aktif,
            'platform' => Str::limit(trim($platform) !== '' ? trim($platform) : 'Instagram / YouTube', 100, ''),
            'link' => Str::limit($linkAman, 500, ''),
        ];
    }

    /**
     * @return array{pihak_wanita: string, pihak_pria: string}
     */
    public function sanitasiTurutMengundang(string $pihakWanita, string $pihakPria): array
    {
        return [
            'pihak_wanita' => Str::limit(trim($pihakWanita), 1500, ''),
            'pihak_pria' => Str::limit(trim($pihakPria), 1500, ''),
        ];
    }

    /**
     * Memvalidasi bahwa jalur musik latar yang dipilih berasal dari katalog aktif,
     * berkas bawaan public/musik/, atau musik kustom milik undangan itu sendiri.
     */
    public function musikLatarDiizinkan(?string $jalur, Undangan $undangan, ?string $pathKustomTersedia = null): ?string
    {
        $bersih = trim((string) $jalur);
        if ($bersih === '') {
            return null;
        }

        if ($pathKustomTersedia !== null && $pathKustomTersedia !== '' && $bersih === $pathKustomTersedia) {
            return $bersih;
        }

        $kustomModel = $undangan->musikKustom();
        if ($kustomModel !== null && $bersih === $kustomModel['path']) {
            return $bersih;
        }

        $daftarDiizinkan = array_column($this->ambilDaftarMusikTersedia(), 'path');
        if (in_array($bersih, $daftarDiizinkan, true)) {
            return $bersih;
        }

        // Izinkan jalur katalog bawaan atau berkas audio statis langsung di public/musik/ (tanpa traversal/subdirektori)
        $katalogBawaan = array_column(\App\Models\Tema::katalogMusikBawaan(), 'path_file');
        if (in_array($bersih, $katalogBawaan, true)) {
            return $bersih;
        }

        if (preg_match('#^musik/[A-Za-z0-9._-]+\.(mp3|m4a|ogg|wav)$#i', $bersih) === 1 && ! str_contains($bersih, '..')) {
            return $bersih;
        }

        return null;
    }

    /**
     * @return list<array{path: string, label: string}>
     */
    public function ambilDaftarMusikTersedia(): array
    {
        $musikDb = MusikLatar::daftarAktifTercache();
        if ($musikDb->isNotEmpty()) {
            return $musikDb->map(static function (MusikLatar $musik): array {
                $label = $musik->artis ? "{$musik->judul} — {$musik->artis}" : $musik->judul;

                return [
                    'path' => $musik->path_file,
                    'label' => $label,
                ];
            })->values()->all();
        }

        $direktori = public_path('musik');
        if (! is_dir($direktori)) {
            return [];
        }

        $daftar = [];
        $files = glob($direktori.DIRECTORY_SEPARATOR.'*.mp3') ?: [];

        foreach ($files as $file) {
            $namaFile = basename($file);
            $daftar[] = [
                'path' => 'musik/'.$namaFile,
                'label' => Str::title(str_replace(['-', '.mp3'], [' ', ''], $namaFile)),
            ];
        }

        return $daftar;
    }

    /**
     * Memproses bab cerita cinta pada mode pratinjau langsung (tanpa menyentuh storage).
     *
     * @param  array<string, mixed>  $pengaturan
     * @return list<array{judul: string, tanggal: string, cerita: string, foto?: string}>
     */
    public function sanitasiCeritaPratinjau(Request $request, array $pengaturan): array
    {
        $fotoCeritaLama = collect((array) data_get($pengaturan, 'cerita_cinta', []))
            ->pluck('foto')
            ->filter(static fn ($path): bool => is_string($path) && $path !== '')
            ->all();

        $ceritaBersih = [];
        $daftarInput = array_slice((array) $request->input('cerita_cinta', []), 0, self::MAKS_BAB_CERITA);

        foreach ($daftarInput as $item) {
            if (! is_array($item)) {
                continue;
            }

            $judul = Str::limit(trim((string) ($item['judul'] ?? '')), 100, '');
            $tanggal = Str::limit(trim((string) ($item['tanggal'] ?? '')), 50, '');
            $cerita = Str::limit(trim((string) ($item['cerita'] ?? '')), 1000, '');
            $fotoPath = trim((string) ($item['foto'] ?? ''));
            $fotoUrlBlob = trim((string) ($item['foto_url'] ?? ''));
            $hapusFoto = ! empty($item['hapus_foto']);

            if ($hapusFoto) {
                $fotoFinal = '';
            } elseif (preg_match('/^blob:https?:\/\/[^\s"\'<>]+$/', $fotoUrlBlob) === 1) {
                $fotoFinal = $fotoUrlBlob;
            } elseif ($fotoPath !== '' && in_array($fotoPath, $fotoCeritaLama, true)) {
                $fotoFinal = $fotoPath;
            } else {
                $fotoFinal = '';
            }

            if ($judul !== '' || $cerita !== '' || $fotoFinal !== '') {
                $entri = ['judul' => $judul, 'tanggal' => $tanggal, 'cerita' => $cerita];
                if ($fotoFinal !== '') {
                    $entri['foto'] = $fotoFinal;
                }
                $ceritaBersih[] = $entri;
            }
        }

        return $ceritaBersih;
    }
}

<?php

namespace App\Services;

use App\Models\Undangan;
use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class PengolahGambarService
{
    private const LEBAR_MAKSIMAL = 1200;

    private const KUALITAS_WEBP = 80;

    private const MAKS_DIMENSI_SUMBER = 8000;

    private const MAKS_TOTAL_PIKSEL_SUMBER = 25_000_000;

    public function simpanGambarUndangan(UploadedFile $berkas, int $undanganId, string $awalan = 'foto'): string
    {
        $namaBerkas = Str::slug($awalan).'-'.Str::lower(Str::random(10)).'.webp';
        $jalurTujuan = "undangan/{$undanganId}/{$namaBerkas}";

        return $this->prosesDanSimpanWebp($berkas, $jalurTujuan);
    }

    public function simpanBuktiPembayaran(UploadedFile $berkas): string
    {
        $namaBerkas = 'bukti-'.Str::lower(Str::random(16)).'.webp';
        $jalurTujuan = "bukti-pembayaran/{$namaBerkas}";

        return $this->prosesDanSimpanWebp($berkas, $jalurTujuan);
    }

    public function simpanGambarTema(UploadedFile $berkas, string $slugTema): string
    {
        $namaBerkas = Str::slug($slugTema).'-'.Str::lower(Str::random(8)).'.webp';
        $jalurTujuan = "tema/{$namaBerkas}";

        return $this->prosesDanSimpanWebp($berkas, $jalurTujuan);
    }

    public function simpanQris(UploadedFile $berkas): string
    {
        $namaBerkas = 'qris-'.Str::lower(Str::random(12)).'.webp';
        $jalurTujuan = "pengaturan/{$namaBerkas}";

        return $this->prosesDanSimpanWebp($berkas, $jalurTujuan);
    }

    public function hapusBerkasJikaAda(?string $jalur): void
    {
        if (! is_string($jalur)) {
            return;
        }

        $bersih = ltrim(trim($jalur), '/');
        if ($bersih === '' || Str::startsWith($bersih, ['http://', 'https://', 'aset-demo/', 'aset-tema/'])) {
            return;
        }

        if (Str::startsWith($bersih, 'storage/')) {
            $bersih = substr($bersih, 8);
        }

        if ($bersih !== '' && Storage::disk('public')->exists($bersih)) {
            Storage::disk('public')->delete($bersih);
        }
    }

    /**
     * Mengumpulkan seluruh jalur berkas milik undangan (foto, galeri, cerita, musik kustom, bukti transaksi)
     * untuk dihapus secara aman setelah catatan database terhapus.
     *
     * @return array{berkas: list<string>, direktori: string}
     */
    public function kumpulkanJalurAsetUndangan(Undangan $undangan, bool $sertakanBuktiTransaksi = true): array
    {
        $daftar = [];
        $pengaturan = is_array($undangan->pengaturan) ? $undangan->pengaturan : [];

        foreach ([
            $undangan->foto_pria,
            $undangan->foto_wanita,
            data_get($pengaturan, 'foto_sampul'),
            data_get($pengaturan, 'foto_pembuka'),
            data_get($pengaturan, 'foto_penutup'),
            data_get($pengaturan, 'musik_kustom.path'),
        ] as $jalur) {
            if (is_string($jalur) && $jalur !== '') {
                $daftar[] = $jalur;
            }
        }

        foreach ($undangan->daftarPathFotoHitungMundur() as $jalur) {
            $daftar[] = $jalur;
        }

        foreach ((array) data_get($pengaturan, 'cerita_cinta', []) as $cerita) {
            if (is_array($cerita) && is_string($cerita['foto'] ?? null) && $cerita['foto'] !== '') {
                $daftar[] = $cerita['foto'];
            }
        }

        $galeriPaths = $undangan->relationLoaded('daftarGaleri')
            ? $undangan->daftarGaleri->pluck('lokasi_foto')->all()
            : $undangan->daftarGaleri()->pluck('lokasi_foto')->all();
        foreach ($galeriPaths as $jalur) {
            if (is_string($jalur) && $jalur !== '') {
                $daftar[] = $jalur;
            }
        }

        if ($sertakanBuktiTransaksi) {
            $buktiPaths = $undangan->relationLoaded('transaksi')
                ? $undangan->transaksi->pluck('bukti_pembayaran')->all()
                : $undangan->transaksi()->pluck('bukti_pembayaran')->all();
            foreach ($buktiPaths as $jalur) {
                if (is_string($jalur) && $jalur !== '') {
                    $daftar[] = $jalur;
                }
            }
        }

        return [
            'berkas' => array_values(array_unique($daftar)),
            'direktori' => "undangan/{$undangan->id}",
        ];
    }

    /**
     * Menghapus aset berkas & direktori undangan dari array yang dikumpulkan sebelum hapus DB.
     *
     * @param  array{berkas: list<string>, direktori: string}  $aset
     */
    public function hapusKumpulanAsetUndangan(array $aset): void
    {
        foreach ($aset['berkas'] as $jalur) {
            $this->hapusBerkasJikaAda($jalur);
        }

        $direktori = $aset['direktori'];
        if ($direktori !== '' && Storage::disk('public')->exists($direktori)) {
            Storage::disk('public')->deleteDirectory($direktori);
        }
    }

    private function prosesDanSimpanWebp(UploadedFile $berkas, string $jalurTujuan): string
    {
        $sumber = $this->muatGambarDariFile($berkas);
        $lebarAsli = imagesx($sumber);
        $tinggiAsli = imagesy($sumber);

        $kanvas = $sumber;

        $dimensiTerbesar = max($lebarAsli, $tinggiAsli);
        if ($dimensiTerbesar > self::LEBAR_MAKSIMAL) {
            $skala = self::LEBAR_MAKSIMAL / $dimensiTerbesar;
            $lebarBaru = max(1, (int) round($lebarAsli * $skala));
            $tinggiBaru = max(1, (int) round($tinggiAsli * $skala));

            $kanvasBaru = imagecreatetruecolor($lebarBaru, $tinggiBaru);
            imagealphablending($kanvasBaru, false);
            imagesavealpha($kanvasBaru, true);
            $transparan = imagecolorallocatealpha($kanvasBaru, 0, 0, 0, 127);
            imagefill($kanvasBaru, 0, 0, $transparan);

            imagecopyresampled($kanvasBaru, $sumber, 0, 0, 0, 0, $lebarBaru, $tinggiBaru, $lebarAsli, $tinggiAsli);
            imagedestroy($sumber);
            $kanvas = $kanvasBaru;
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'webp_');
        if ($tempPath === false) {
            imagedestroy($kanvas);
            throw new RuntimeException('Gagal membuat berkas sementara untuk konversi WebP.');
        }

        try {
            $berhasil = imagewebp($kanvas, $tempPath, self::KUALITAS_WEBP);
            if (! $berhasil) {
                throw new RuntimeException('Gagal mengonversi gambar ke format WebP.');
            }

            $konten = file_get_contents($tempPath);
            if ($konten === false) {
                throw new RuntimeException('Gagal membaca hasil gambar WebP.');
            }

            Storage::disk('public')->put($jalurTujuan, $konten);
        } finally {
            imagedestroy($kanvas);
            if (file_exists($tempPath)) {
                unlink($tempPath);
            }
        }

        return $jalurTujuan;
    }

    private function muatGambarDariFile(UploadedFile $berkas): GdImage
    {
        $path = $berkas->getRealPath();
        if ($path === false || ! file_exists($path)) {
            throw new RuntimeException('Berkas gambar yang diunggah tidak ditemukan.');
        }

        $info = @getimagesize($path);
        if (! is_array($info)) {
            throw new RuntimeException('Berkas gambar rusak atau tidak valid. Gunakan JPG, PNG, atau WebP.');
        }

        $lebarSumber = (int) ($info[0] ?? 0);
        $tinggiSumber = (int) ($info[1] ?? 0);
        if (
            $lebarSumber < 1
            || $tinggiSumber < 1
            || $lebarSumber > self::MAKS_DIMENSI_SUMBER
            || $tinggiSumber > self::MAKS_DIMENSI_SUMBER
            || ($lebarSumber * $tinggiSumber) > self::MAKS_TOTAL_PIKSEL_SUMBER
        ) {
            throw new RuntimeException('Resolusi gambar melebihi batas aman server (maks. 8000×8000 px / 25 MP).');
        }

        $mime = strtolower((string) ($info['mime'] ?? ''));

        $gambar = match ($mime) {
            'image/jpeg', 'image/jpg' => $this->muatJpegDenganOrientasi($path),
            'image/png' => @imagecreatefrompng($path),
            'image/webp' => @imagecreatefromwebp($path),
            default => false,
        };

        if (! $gambar instanceof GdImage) {
            throw new RuntimeException('Format gambar tidak didukung. Gunakan JPG, PNG, atau WebP.');
        }

        if (! imageistruecolor($gambar)) {
            imagepalettetotruecolor($gambar);
        }

        imagealphablending($gambar, true);
        imagesavealpha($gambar, true);

        return $gambar;
    }

    private function muatJpegDenganOrientasi(string $path): GdImage|false
    {
        $gambar = @imagecreatefromjpeg($path);
        if (! $gambar instanceof GdImage) {
            return false;
        }

        if (! function_exists('exif_read_data')) {
            return $gambar;
        }

        $exif = @exif_read_data($path);
        $orientasi = $exif['Orientation'] ?? null;

        $sudut = match ($orientasi) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        if ($sudut === 0) {
            return $gambar;
        }

        $diputar = @imagerotate($gambar, $sudut, 0);
        if ($diputar instanceof GdImage) {
            imagedestroy($gambar);

            return $diputar;
        }

        return $gambar;
    }
}

<?php

namespace App\Console\Commands;

use App\Models\Undangan;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BersihkanUndanganKedaluwarsa extends Command
{
    protected $signature = 'undangan:bersihkan-kedaluwarsa';

    protected $description = 'Menghapus direktori foto undangan yang telah melewati masa berlaku (berlaku_sampai).';

    public function handle(): int
    {
        $jumlahDibersihkan = 0;

        Undangan::query()
            ->whereNotNull('berlaku_sampai')
            ->where('berlaku_sampai', '<', now())
            ->where(static function (Builder $sub): void {
                $sub->where('status_publikasi', true)
                    ->orWhere('foto_pria', 'like', 'undangan/%')
                    ->orWhere('foto_wanita', 'like', 'undangan/%')
                    ->orWhere('musik_latar', 'like', 'undangan/%')
                    ->orWhere('musik_latar', 'like', 'storage/undangan/%')
                    ->orWhere('pengaturan', 'like', '%undangan/%')
                    ->orWhere('pengaturan', 'like', '%undangan\\\\/%')
                    ->orWhereHas('daftarGaleri', static function (Builder $galeri): void {
                        $galeri->where('lokasi_foto', 'like', 'undangan/%')
                            ->orWhere('lokasi_foto', 'like', 'storage/undangan/%');
                    });
            })
            ->chunkById(100, function ($daftarKedaluwarsa) use (&$jumlahDibersihkan): void {
                foreach ($daftarKedaluwarsa as $kandidat) {
                    $direktori = "undangan/{$kandidat->id}";
                    $awalan = $direktori.'/';
                    $awalanStorage = 'storage/'.$awalan;
                    $milikUndangan = static fn (mixed $jalur): bool => is_string($jalur)
                        && (Str::startsWith($jalur, $awalan) || Str::startsWith($jalur, $awalanStorage));

                    $hasilBersih = DB::transaction(static function () use ($kandidat, $awalan, $awalanStorage, $milikUndangan): array {
                        /** @var Undangan|null $undangan */
                        $undangan = Undangan::whereKey($kandidat->id)->lockForUpdate()->first();
                        if ($undangan === null || ! $undangan->sudahKedaluwarsa()) {
                            return ['layak_hapus_dir' => false, 'db_berubah' => false];
                        }

                        $perluSimpan = false;

                        if ($milikUndangan($undangan->foto_pria)) {
                            $undangan->foto_pria = null;
                            $perluSimpan = true;
                        }

                        if ($milikUndangan($undangan->foto_wanita)) {
                            $undangan->foto_wanita = null;
                            $perluSimpan = true;
                        }

                        if ($milikUndangan($undangan->musik_latar)) {
                            $undangan->musik_latar = null;
                            $perluSimpan = true;
                        }

                        $pengaturan = is_array($undangan->pengaturan) ? $undangan->pengaturan : [];
                        $pengaturanBerubah = false;

                        foreach (['foto_sampul', 'foto_pembuka', 'foto_penutup'] as $kunciFoto) {
                            if ($milikUndangan($pengaturan[$kunciFoto] ?? null)) {
                                $pengaturan[$kunciFoto] = null;
                                $pengaturanBerubah = true;
                            }
                        }

                        if (is_array($pengaturan['foto_hitung_mundur'] ?? null)) {
                            $sisa = array_values(array_filter(
                                $pengaturan['foto_hitung_mundur'],
                                static fn ($jalur): bool => is_string($jalur) && ! $milikUndangan($jalur)
                            ));
                            if ($sisa !== $pengaturan['foto_hitung_mundur']) {
                                $pengaturan['foto_hitung_mundur'] = $sisa;
                                $pengaturanBerubah = true;
                            }
                        } elseif ($milikUndangan($pengaturan['foto_hitung_mundur'] ?? null)) {
                            $pengaturan['foto_hitung_mundur'] = [];
                            $pengaturanBerubah = true;
                        }

                        if (is_array($pengaturan['cerita_cinta'] ?? null)) {
                            foreach ($pengaturan['cerita_cinta'] as $idx => $cerita) {
                                if (is_array($cerita) && $milikUndangan($cerita['foto'] ?? null)) {
                                    $pengaturan['cerita_cinta'][$idx]['foto'] = null;
                                    $pengaturanBerubah = true;
                                }
                            }
                        }

                        if (is_array($pengaturan['musik_kustom'] ?? null)
                            && $milikUndangan($pengaturan['musik_kustom']['path'] ?? null)
                        ) {
                            $pengaturan['musik_kustom'] = null;
                            $pengaturanBerubah = true;
                        }

                        if ($pengaturanBerubah) {
                            $undangan->pengaturan = $pengaturan;
                            $perluSimpan = true;
                        }

                        if ($undangan->status_publikasi) {
                            $undangan->status_publikasi = false;
                            $perluSimpan = true;
                        }

                        if ($perluSimpan) {
                            $undangan->save();
                        }

                        $galeriTerhapus = $undangan->daftarGaleri()
                            ->where(static function (Builder $q) use ($awalan, $awalanStorage): void {
                                $q->where('lokasi_foto', 'like', $awalan.'%')
                                    ->orWhere('lokasi_foto', 'like', $awalanStorage.'%');
                            })
                            ->delete();

                        return [
                            'layak_hapus_dir' => true,
                            'db_berubah' => $perluSimpan || $galeriTerhapus > 0,
                        ];
                    });

                    if (! $hasilBersih['layak_hapus_dir']) {
                        continue;
                    }

                    $dirTerhapus = false;
                    if (Storage::disk('public')->exists($direktori)) {
                        Storage::disk('public')->deleteDirectory($direktori);
                        $dirTerhapus = true;
                    }

                    if ($hasilBersih['db_berubah'] || $dirTerhapus) {
                        $jumlahDibersihkan++;
                    }
                }
            });

        $this->info("Pembersihan selesai. {$jumlahDibersihkan} undangan kedaluwarsa telah diproses.");

        return self::SUCCESS;
    }
}

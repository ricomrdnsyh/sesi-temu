<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\KategoriTamu;
use App\Models\TamuUndangan;
use App\Models\Undangan;
use App\Support\EksporSpreadsheetTamu;
use Generator;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImporTamuService
{
    public const MAKS_IMPOR_CSV = 500;

    public const MAKS_IMPOR_MASSAL = 200;

    /**
     * Mem-parsing dan mengimpor tamu dari berkas CSV menggunakan batch code generation & bulk insert.
     *
     * @return array{
     *     status: 'kosong'|'gagal'|'sebagian'|'sukses',
     *     baru: int,
     *     diperbarui: int,
     *     gagal: int,
     *     ringkas_berhasil: string,
     *     ringkas_gagal: list<string>
     * }
     */
    public function imporDariCsv(Undangan $undangan, UploadedFile $fileCsv, ?int $kategoriDefaultId): array
    {
        $realPath = $fileCsv->getRealPath();
        $laporanCsv = $realPath !== false
            ? EksporSpreadsheetTamu::bacaCsvTamuDariFile($realPath, self::MAKS_IMPOR_CSV)
            : ['valid' => [], 'gagal' => [], 'total_gagal' => 0];

        $tamuDariCsv = $laporanCsv['valid'];
        $barisGagalCsv = $laporanCsv['gagal'];
        $jumlahBerhasil = count($tamuDariCsv);
        $jumlahGagal = (int) ($laporanCsv['total_gagal'] ?? count($barisGagalCsv));

        if ($jumlahBerhasil === 0 && $jumlahGagal === 0) {
            return [
                'status' => 'kosong',
                'baru' => 0,
                'diperbarui' => 0,
                'gagal' => 0,
                'ringkas_berhasil' => '',
                'ringkas_gagal' => [],
            ];
        }

        $ringkasGagal = array_map(
            static fn (array $item): string => $item['alasan'],
            array_slice($barisGagalCsv, 0, 5)
        );
        if ($jumlahGagal > 5) {
            $sisaGagal = $jumlahGagal - 5;
            $ringkasGagal[] = "...dan {$sisaGagal} data gagal lainnya.";
        }

        if ($jumlahBerhasil === 0) {
            return [
                'status' => 'gagal',
                'baru' => 0,
                'diperbarui' => 0,
                'gagal' => $jumlahGagal,
                'ringkas_berhasil' => '',
                'ringkas_gagal' => array_merge(
                    ["Impor CSV gagal: 0 data berhasil, {$jumlahGagal} data gagal."],
                    $ringkasGagal
                ),
            ];
        }

        $jumlahBaru = 0;
        $jumlahDiperbarui = 0;

        DB::transaction(static function () use ($undangan, $tamuDariCsv, $kategoriDefaultId, &$jumlahBaru, &$jumlahDiperbarui): void {
            // Kunci baris undangan agar impor paralel & pembuatan kategori tidak berbenturan
            Undangan::whereKey($undangan->id)->lockForUpdate()->first();

            // Hanya muat tamu eksisting yang relevan dengan WA/nama pada CSV (hemat RAM pada 10k-100k tamu)
            $daftarWaCsv = [];
            $daftarNamaAsliCsv = [];
            $daftarNamaLowerCsv = [];
            foreach ($tamuDariCsv as $itemCsv) {
                if ($itemCsv['nomor_wa'] !== null && $itemCsv['nomor_wa'] !== '') {
                    $daftarWaCsv[$itemCsv['nomor_wa']] = true;
                }
                $namaTrim = trim($itemCsv['nama_tamu']);
                if ($namaTrim !== '') {
                    $daftarNamaAsliCsv[$namaTrim] = true;
                    $daftarNamaLowerCsv[Str::lower($namaTrim)] = true;
                }
            }

            /** @var array<int, object{id: int, nama_tamu: string, nomor_wa: ?string, kategori_tamu_id: ?int}> $tamuEksistingById */
            $tamuEksistingById = [];
            $kumpulkanBaris = static function (iterable $baris) use (&$tamuEksistingById): void {
                foreach ($baris as $tamuLama) {
                    $idTamu = (int) $tamuLama->id;
                    $tamuEksistingById[$idTamu] ??= (object) [
                        'id' => $idTamu,
                        'nama_tamu' => (string) $tamuLama->nama_tamu,
                        'nomor_wa' => $tamuLama->nomor_wa !== null && $tamuLama->nomor_wa !== '' ? (string) $tamuLama->nomor_wa : null,
                        'kategori_tamu_id' => $tamuLama->kategori_tamu_id !== null ? (int) $tamuLama->kategori_tamu_id : null,
                    ];
                }
            };

            foreach (array_chunk(array_keys($daftarWaCsv), 250) as $potonganWa) {
                $kumpulkanBaris(
                    DB::table('tamu_undangan')
                        ->where('undangan_id', $undangan->id)
                        ->whereIn('nomor_wa', $potonganWa)
                        ->select(['id', 'nama_tamu', 'nomor_wa', 'kategori_tamu_id'])
                        ->get()
                );
            }

            $driverDb = DB::connection()->getDriverName();
            if (in_array($driverDb, ['sqlite', 'pgsql'], true)) {
                foreach (array_chunk(array_keys($daftarNamaLowerCsv), 200) as $potonganNamaLower) {
                    $placeholder = implode(',', array_fill(0, count($potonganNamaLower), '?'));
                    $kumpulkanBaris(
                        DB::table('tamu_undangan')
                            ->where('undangan_id', $undangan->id)
                            ->whereRaw("LOWER(nama_tamu) IN ({$placeholder})", $potonganNamaLower)
                            ->select(['id', 'nama_tamu', 'nomor_wa', 'kategori_tamu_id'])
                            ->get()
                    );
                }
            } else {
                foreach (array_chunk(array_keys($daftarNamaAsliCsv), 250) as $potonganNama) {
                    $kumpulkanBaris(
                        DB::table('tamu_undangan')
                            ->where('undangan_id', $undangan->id)
                            ->whereIn('nama_tamu', $potonganNama)
                            ->select(['id', 'nama_tamu', 'nomor_wa', 'kategori_tamu_id'])
                            ->get()
                    );
                }
            }

            /** @var array<string, object{id: int, nama_tamu: string, nomor_wa: ?string, kategori_tamu_id: ?int}> $petaByWa */
            $petaByWa = [];
            /** @var array<string, object{id: int, nama_tamu: string, nomor_wa: ?string, kategori_tamu_id: ?int}> $petaByNama */
            $petaByNama = [];

            foreach ($tamuEksistingById as $tamuObj) {
                if ($tamuObj->nomor_wa !== null) {
                    $petaByWa[$tamuObj->nomor_wa] ??= $tamuObj;
                }
                $kunciNama = Str::lower(trim($tamuObj->nama_tamu));
                if ($kunciNama !== '') {
                    $petaByNama[$kunciNama] ??= $tamuObj;
                }
            }

            $petaKategoriByNama = [];
            $urutanKategori = 0;
            foreach ($undangan->daftarKategoriTamu()->get(['id', 'nama', 'urutan']) as $katEksisting) {
                $kunciKat = Str::lower(trim((string) $katEksisting->nama));
                if ($kunciKat !== '') {
                    $petaKategoriByNama[$kunciKat] ??= (int) $katEksisting->id;
                }
                $urutanKategori = max($urutanKategori, (int) $katEksisting->urutan);
            }

            /** @var list<array{nama_tamu: string, nomor_wa: ?string, kategori_tamu_id: ?int}> $antreanInsert */
            $antreanInsert = [];
            /** @var array<string, int> $petaInsertByWa */
            $petaInsertByWa = [];
            /** @var array<string, int> $petaInsertByNama */
            $petaInsertByNama = [];
            /** @var array<int, array{nama_tamu: string, nomor_wa: ?string, kategori_tamu_id: ?int}> $antreanUpdate */
            $antreanUpdate = [];
            /** @var array<int, true> $idTamuDiperbarui */
            $idTamuDiperbarui = [];

            foreach ($tamuDariCsv as $item) {
                $waBaru = $item['nomor_wa'];
                $namaBaru = $item['nama_tamu'];
                $kunciNamaBaru = Str::lower(trim($namaBaru));

                $kategoriBarisId = $kategoriDefaultId;
                $namaKatCsv = trim(Str::limit(trim((string) ($item['kategori'] ?? '')), 60, ''));
                if ($namaKatCsv !== '') {
                    $kunciKatCsv = Str::lower($namaKatCsv);
                    if (isset($petaKategoriByNama[$kunciKatCsv])) {
                        $kategoriBarisId = $petaKategoriByNama[$kunciKatCsv];
                    } elseif (count($petaKategoriByNama) < 30) {
                        $urutanKategori++;
                        $warnaBaru = KategoriTamu::WARNA_BAWAAN[count($petaKategoriByNama) % count(KategoriTamu::WARNA_BAWAAN)];
                        try {
                            $katBaru = KategoriTamu::create([
                                'undangan_id' => $undangan->id,
                                'nama' => $namaKatCsv,
                                'warna' => $warnaBaru,
                                'urutan' => $urutanKategori,
                            ]);
                        } catch (UniqueConstraintViolationException) {
                            $katBaru = KategoriTamu::where('undangan_id', $undangan->id)
                                ->where('nama', $namaKatCsv)
                                ->first();
                        }
                        if ($katBaru !== null) {
                            $petaKategoriByNama[$kunciKatCsv] = (int) $katBaru->id;
                            $kategoriBarisId = (int) $katBaru->id;
                        }
                    }
                }

                // 1. Cek kecocokan terhadap tamu yang sudah ada di DB
                $tamuCocok = ($waBaru !== null ? ($petaByWa[$waBaru] ?? null) : null)
                    ?? ($petaByNama[$kunciNamaBaru] ?? null);

                if ($tamuCocok !== null) {
                    $waLama = $tamuCocok->nomor_wa;
                    $kunciNamaLama = Str::lower(trim($tamuCocok->nama_tamu));

                    if ($waBaru !== null && $waLama !== null && ($petaByWa[$waLama] ?? null)?->id === $tamuCocok->id) {
                        unset($petaByWa[$waLama]);
                    }
                    if (($petaByNama[$kunciNamaLama] ?? null)?->id === $tamuCocok->id) {
                        unset($petaByNama[$kunciNamaLama]);
                    }

                    $berubah = false;
                    if ($tamuCocok->nama_tamu !== $namaBaru) {
                        $tamuCocok->nama_tamu = $namaBaru;
                        $berubah = true;
                    }
                    if ($waBaru !== null && $tamuCocok->nomor_wa !== $waBaru) {
                        $tamuCocok->nomor_wa = $waBaru;
                        $berubah = true;
                    }
                    if ($kategoriBarisId !== null && $tamuCocok->kategori_tamu_id !== $kategoriBarisId) {
                        $tamuCocok->kategori_tamu_id = $kategoriBarisId;
                        $berubah = true;
                    }

                    if ($berubah) {
                        $antreanUpdate[$tamuCocok->id] = [
                            'nama_tamu' => $tamuCocok->nama_tamu,
                            'nomor_wa' => $tamuCocok->nomor_wa,
                            'kategori_tamu_id' => $tamuCocok->kategori_tamu_id,
                        ];
                    }

                    if ($tamuCocok->nomor_wa !== null) {
                        $petaByWa[$tamuCocok->nomor_wa] = $tamuCocok;
                    }
                    $petaByNama[$kunciNamaBaru] = $tamuCocok;
                    $idTamuDiperbarui[$tamuCocok->id] = true;

                    continue;
                }

                // 2. Cek kecocokan terhadap tamu baru dalam batch CSV yang sama
                $idxInsertCocok = ($waBaru !== null ? ($petaInsertByWa[$waBaru] ?? null) : null)
                    ?? ($petaInsertByNama[$kunciNamaBaru] ?? null);

                if ($idxInsertCocok !== null) {
                    $lamaInsert = $antreanInsert[$idxInsertCocok];
                    $waInsertLama = $lamaInsert['nomor_wa'];
                    $namaInsertLamaKey = Str::lower(trim($lamaInsert['nama_tamu']));

                    if ($waBaru !== null && $waInsertLama !== null && ($petaInsertByWa[$waInsertLama] ?? null) === $idxInsertCocok) {
                        unset($petaInsertByWa[$waInsertLama]);
                    }
                    if (($petaInsertByNama[$namaInsertLamaKey] ?? null) === $idxInsertCocok) {
                        unset($petaInsertByNama[$namaInsertLamaKey]);
                    }

                    $antreanInsert[$idxInsertCocok]['nama_tamu'] = $namaBaru;
                    if ($waBaru !== null) {
                        $antreanInsert[$idxInsertCocok]['nomor_wa'] = $waBaru;
                    }
                    if ($kategoriBarisId !== null) {
                        $antreanInsert[$idxInsertCocok]['kategori_tamu_id'] = $kategoriBarisId;
                    }

                    if ($antreanInsert[$idxInsertCocok]['nomor_wa'] !== null) {
                        $petaInsertByWa[$antreanInsert[$idxInsertCocok]['nomor_wa']] = $idxInsertCocok;
                    }
                    $petaInsertByNama[$kunciNamaBaru] = $idxInsertCocok;

                    continue;
                }

                // 3. Antrekan untuk bulk insert
                $idxBaru = count($antreanInsert);
                $antreanInsert[] = [
                    'nama_tamu' => $namaBaru,
                    'nomor_wa' => $waBaru,
                    'kategori_tamu_id' => $kategoriBarisId,
                ];
                if ($waBaru !== null) {
                    $petaInsertByWa[$waBaru] = $idxBaru;
                }
                $petaInsertByNama[$kunciNamaBaru] = $idxBaru;
            }

            $sekarang = now();

            // Eksekusi pembaruan tamu yang berubah
            foreach ($antreanUpdate as $idTamu => $kolomUpdate) {
                DB::table('tamu_undangan')
                    ->where('id', $idTamu)
                    ->where('undangan_id', $undangan->id)
                    ->update([
                        'nama_tamu' => $kolomUpdate['nama_tamu'],
                        'nomor_wa' => $kolomUpdate['nomor_wa'],
                        'kategori_tamu_id' => $kolomUpdate['kategori_tamu_id'],
                        'updated_at' => $sekarang,
                    ]);
            }

            // Eksekusi bulk insert tamu baru dengan kode unik batch
            if ($antreanInsert !== []) {
                $daftarKode = TamuUndangan::buatBanyakKodeUnik(count($antreanInsert));
                $barisInsert = [];

                foreach ($antreanInsert as $idx => $entri) {
                    $barisInsert[] = [
                        'undangan_id' => $undangan->id,
                        'kode_tamu' => $daftarKode[$idx],
                        'nama_tamu' => $entri['nama_tamu'],
                        'nomor_wa' => $entri['nomor_wa'],
                        'kategori_tamu_id' => $entri['kategori_tamu_id'],
                        'jumlah_dibuka' => 0,
                        'created_at' => $sekarang,
                        'updated_at' => $sekarang,
                    ];
                }

                foreach (array_chunk($barisInsert, 250) as $potongan) {
                    TamuUndangan::insert($potongan);
                }
            }

            $jumlahBaru = count($antreanInsert);
            $jumlahDiperbarui = count($idTamuDiperbarui);
        });

        $jumlahDiproses = $jumlahBaru + $jumlahDiperbarui;
        $ringkasBerhasil = match (true) {
            $jumlahBaru > 0 && $jumlahDiperbarui > 0 => "{$jumlahDiproses} data berhasil ({$jumlahBaru} baru, {$jumlahDiperbarui} diperbarui)",
            $jumlahDiperbarui > 0 => "{$jumlahDiperbarui} data berhasil diperbarui",
            default => "{$jumlahBaru} data baru berhasil diimpor",
        };

        return [
            'status' => $jumlahGagal > 0 ? 'sebagian' : 'sukses',
            'baru' => $jumlahBaru,
            'diperbarui' => $jumlahDiperbarui,
            'gagal' => $jumlahGagal,
            'ringkas_berhasil' => $ringkasBerhasil,
            'ringkas_gagal' => $ringkasGagal,
        ];
    }

    /**
     * Mem-parsing teks daftar massal (1 tamu per baris) dan menyimpan via batch bulk insert.
     *
     * @return array{ok: bool, jumlah: int, pesan_galat: ?string}
     */
    public function imporDariTeksMassal(Undangan $undangan, string $daftarBulk, ?int $kategoriId): array
    {
        $barisDaftar = preg_split('/\r\n|\r|\n/', $daftarBulk) ?: [];
        $tamuBaru = [];
        $galatBaris = [];
        $jumlahBarisTerisi = 0;

        foreach ($barisDaftar as $indeks => $baris) {
            $barisBersih = trim($baris);
            if ($barisBersih === '') {
                continue;
            }

            $noBaris = $indeks + 1;
            $jumlahBarisTerisi++;

            if ($jumlahBarisTerisi > self::MAKS_IMPOR_MASSAL) {
                $galatBaris[] = 'Maksimal 200 tamu per sekali simpan. Kurangi jumlah baris atau gunakan Import CSV (hingga 500 tamu).';
                break;
            }

            if (preg_match('/^(.*)\s*[,|;\t]\s*([^,|;\t]*)$/', $barisBersih, $cocokPemisah) === 1) {
                $namaTamu = trim($cocokPemisah[1]);
                $nomorMentah = trim($cocokPemisah[2]);

                if ($namaTamu === '') {
                    $galatBaris[] = "Baris {$noBaris}: Nama tamu kosong sebelum tanda pemisah.";
                    continue;
                }

                $nomorNormal = null;
                if ($nomorMentah !== '') {
                    if (preg_match('/^[\d\s+\-().]+$/', $nomorMentah) !== 1) {
                        $galatBaris[] = "Baris {$noBaris}: Format nomor WA \"{$nomorMentah}\" tidak valid. Pisahkan nama & nomor WA dengan koma (,).";
                        continue;
                    }

                    $nomorNormal = TamuUndangan::normalisasiNomorWa($nomorMentah);
                    if ($nomorNormal === null) {
                        $galatBaris[] = "Baris {$noBaris}: Nomor WA \"{$nomorMentah}\" tidak valid (minimal 8–16 digit, contoh: 081234567890).";
                        continue;
                    }
                }

                $tamuBaru[] = [
                    'nama_tamu' => Str::limit($namaTamu, 120, ''),
                    'nomor_wa' => $nomorNormal,
                ];

                continue;
            }

            if (preg_match('/^(?:\+?62|0|8)[\d\s\-().]{6,}$/', $barisBersih) === 1) {
                $galatBaris[] = "Baris {$noBaris}: Hanya berisi nomor WA tanpa nama tamu (\"{$barisBersih}\"). Tulis nama tamu lalu koma dan nomor WA.";
                continue;
            }

            if (preg_match('/^(.+?)\s*([.:\/\-])\s*((?:\+?62|0|8)[\d\s\-().]{6,})$/', $barisBersih, $cocokSalahPemisah) === 1) {
                $namaSaran = trim($cocokSalahPemisah[1]);
                $pemisahSalah = $cocokSalahPemisah[2];
                $nomorSaran = trim($cocokSalahPemisah[3]);
                $labelPemisah = match ($pemisahSalah) {
                    '.' => 'titik (.)',
                    ':' => 'titik dua (:)',
                    '/' => 'garis miring (/)',
                    '-' => 'tanda hubung (-)',
                    default => "karakter ({$pemisahSalah})",
                };
                $galatBaris[] = "Baris {$noBaris}: Terdeteksi {$labelPemisah} sebelum nomor WA. Gunakan koma (,) → {$namaSaran}, {$nomorSaran}.";
                continue;
            }

            if (preg_match('/^(.+?)\s+((?:\+?62|08)[\d\s\-().]{6,})$/', $barisBersih, $cocokTanpaKoma) === 1) {
                $namaSaran = trim($cocokTanpaKoma[1]);
                $nomorSaran = trim($cocokTanpaKoma[2]);
                $galatBaris[] = "Baris {$noBaris}: Nomor WA belum dipisahkan koma (,) → {$namaSaran}, {$nomorSaran}.";
                continue;
            }

            $tamuBaru[] = [
                'nama_tamu' => Str::limit($barisBersih, 120, ''),
                'nomor_wa' => null,
            ];
        }

        if ($galatBaris !== []) {
            $ringkasGalat = array_slice($galatBaris, 0, 4);
            if (count($galatBaris) > 4) {
                $sisa = count($galatBaris) - 4;
                $ringkasGalat[] = "...dan {$sisa} baris lainnya perlu diperbaiki.";
            }

            return [
                'ok' => false,
                'jumlah' => 0,
                'pesan_galat' => implode(' ', $ringkasGalat),
            ];
        }

        if ($tamuBaru === []) {
            return [
                'ok' => false,
                'jumlah' => 0,
                'pesan_galat' => 'Tidak ada nama tamu yang valid untuk disimpan.',
            ];
        }

        DB::transaction(static function () use ($undangan, $tamuBaru, $kategoriId): void {
            $daftarKode = TamuUndangan::buatBanyakKodeUnik(count($tamuBaru));
            $sekarang = now();
            $barisInsert = [];

            foreach ($tamuBaru as $idx => $item) {
                $barisInsert[] = [
                    'undangan_id' => $undangan->id,
                    'kode_tamu' => $daftarKode[$idx],
                    'nama_tamu' => $item['nama_tamu'],
                    'nomor_wa' => $item['nomor_wa'],
                    'kategori_tamu_id' => $kategoriId,
                    'jumlah_dibuka' => 0,
                    'created_at' => $sekarang,
                    'updated_at' => $sekarang,
                ];
            }

            foreach (array_chunk($barisInsert, 250) as $potongan) {
                TamuUndangan::insert($potongan);
            }
        });

        return [
            'ok' => true,
            'jumlah' => count($tamuBaru),
            'pesan_galat' => null,
        ];
    }

    /**
     * Ekspor daftar tamu ke CSV atau XLSX secara streaming (memori konstan untuk ribuan–puluhan ribu tamu).
     */
    public function ekspor(Undangan $undangan, string $format): StreamedResponse|BinaryFileResponse
    {
        $headers = [
            'No',
            'Nama Tamu',
            'Nomor WhatsApp',
            'Kategori',
            'Status Kirim',
            'Waktu Dikirim',
            'Status Buka',
            'Jumlah Dibuka',
            'Terakhir Dibuka',
            'Link Undangan Personal',
        ];

        $urlPublik = Route::has('undangan.tampil')
            ? route('undangan.tampil', $undangan->slug)
            : url('/'.$undangan->slug);

        $slugAman = preg_replace('/[^a-z0-9-]+/i', '-', (string) $undangan->slug) ?: 'undangan';
        $tanggal = now()->format('Y-m-d');

        // Peta kategori (maks 30 kategori per undangan) agar tidak perlu JOIN/eager-load per chunk
        $petaKategori = KategoriTamu::where('undangan_id', $undangan->id)
            ->pluck('nama', 'id')
            ->all();

        $generatorBaris = function () use ($undangan, $urlPublik, $petaKategori): Generator {
            $nomor = 0;

            foreach (
                TamuUndangan::where('undangan_id', $undangan->id)
                    ->lazyByIdDesc(500) as $tamu
            ) {
                $nomor++;
                $urlPersonal = $urlPublik
                    .'?to='.rawurlencode((string) $tamu->nama_tamu)
                    .'&g='.rawurlencode((string) $tamu->kode_tamu);

                yield [
                    $nomor,
                    (string) $tamu->nama_tamu,
                    (string) ($tamu->nomor_wa ?? ''),
                    (string) ($petaKategori[$tamu->kategori_tamu_id] ?? ''),
                    $tamu->sudahDikirim() ? 'Sudah Dikirim' : 'Belum Dikirim',
                    $tamu->dikirim_pada ? $tamu->dikirim_pada->locale('id')->translatedFormat('d M Y, H:i') : '-',
                    $tamu->sudahDibuka() ? 'Sudah Dibuka' : 'Belum Dibuka',
                    (int) $tamu->jumlah_dibuka,
                    $tamu->terakhir_dibuka_pada ? $tamu->terakhir_dibuka_pada->locale('id')->translatedFormat('d M Y, H:i') : '-',
                    $urlPersonal,
                ];
            }
        };

        if ($format === 'xlsx') {
            $namaFile = "daftar-tamu-{$slugAman}-{$tanggal}.xlsx";
            $pathXlsx = EksporSpreadsheetTamu::buatFileXlsxSementara(
                $headers,
                $generatorBaris(),
                [6, 28, 18, 18, 16, 20, 16, 15, 20, 52],
                [2],
                'Daftar Tamu'
            );

            return response()->download($pathXlsx, $namaFile, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])->deleteFileAfterSend(true);
        }

        $namaFile = "daftar-tamu-{$slugAman}-{$tanggal}.csv";

        return response()->streamDownload(static function () use ($headers, $generatorBaris): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $headers);

            foreach ($generatorBaris() as $baris) {
                fputcsv($handle, array_map(
                    static fn ($sel): string => is_int($sel) ? (string) $sel : EksporSpreadsheetTamu::amankanSelCsv((string) $sel),
                    $baris
                ));
            }

            fclose($handle);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}

<?php

namespace App\Services;

use App\Models\Pengguna;
use App\Models\Promo;
use App\Models\Tema;
use App\Models\Transaksi;
use App\Models\Undangan;
use App\Support\PengaturanSesiTemu;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class LayananTransaksiService
{
    public function __construct(
        private readonly PengolahGambarService $pengolahGambar,
    ) {}

    /**
     * @return array{harga_tema: int, biaya_jasa: int, potongan_promo: int, total_bayar: int}
     */
    public function hitungRincian(Tema $tema, string $paket, ?Promo $promo = null): array
    {
        $hargaTema = $tema->hargaNominal();
        $biayaJasa = $paket === 'terima_beres' ? PengaturanSesiTemu::biayaTerimaBeres() : 0;
        $subtotal = $hargaTema + $biayaJasa;
        $potongan = $promo ? $promo->hitungPotongan($subtotal) : 0;
        $total = max(0, $subtotal - $potongan);

        return [
            'harga_tema' => $hargaTema,
            'biaya_jasa' => $biayaJasa,
            'potongan_promo' => $potongan,
            'total_bayar' => $total,
        ];
    }

    /**
     * @return array{promo: ?Promo, error: ?string}
     */
    public function validasiKodePromo(?string $kodePromo): array
    {
        $kode = Str::upper(trim((string) $kodePromo));
        if ($kode === '') {
            return ['promo' => null, 'error' => null];
        }

        $promo = Promo::where('kode', $kode)->first();
        if (! $promo) {
            return ['promo' => null, 'error' => "Kode promo \"{$kode}\" tidak ditemukan."];
        }

        if (! $promo->layakDigunakan()) {
            return ['promo' => null, 'error' => "Kode promo \"{$kode}\" sudah kedaluwarsa, nonaktif, atau kuota habis."];
        }

        return ['promo' => $promo, 'error' => null];
    }

    public function buatKodeInvoice(): string
    {
        do {
            $kode = 'INV-'.now()->format('Ymd').'-'.strtoupper(bin2hex(random_bytes(4)));
        } while (Transaksi::where('kode_invoice', $kode)->exists());

        return $kode;
    }

    public function buatTransaksi(
        Undangan $undangan,
        Pengguna $pengguna,
        Tema $tema,
        string $paket,
        ?Promo $promo = null,
        ?UploadedFile $bukti = null,
        bool $langsungLunas = false,
        ?Pengguna $verifikator = null,
        ?string $catatanAdmin = null,
        bool $dariClient = false,
    ): Transaksi {
        $pathBukti = $bukti ? $this->pengolahGambar->simpanBuktiPembayaran($bukti) : null;

        try {
            return DB::transaction(function () use (
                $undangan,
                $pengguna,
                $tema,
                $promo,
                $paket,
                $pathBukti,
                $langsungLunas,
                $verifikator,
                $catatanAdmin,
                $dariClient
            ): Transaksi {
                /** @var Undangan $undanganTerkunci */
                $undanganTerkunci = Undangan::whereKey($undangan->id)->lockForUpdate()->firstOrFail();

                if ($dariClient) {
                    if ($undanganTerkunci->sudahAktifPublik()) {
                        throw ValidationException::withMessages([
                            'pembayaran' => 'Undangan ini sudah berstatus aktif publik.',
                        ]);
                    }

                    if ($undanganTerkunci->transaksi()->where('status', 'menunggu_verifikasi')->exists()) {
                        throw ValidationException::withMessages([
                            'pembayaran' => 'Pengajuan pembayaran sebelumnya masih menunggu verifikasi Admin.',
                        ]);
                    }
                }

                $promoAktif = null;
                if ($promo !== null) {
                    $promoTerkunci = Promo::whereKey($promo->id)->lockForUpdate()->first();
                    if ($promoTerkunci === null || ! $promoTerkunci->layakDigunakan()) {
                        throw ValidationException::withMessages([
                            'kode_promo' => 'Kode promo sudah kedaluwarsa, nonaktif, atau kuotanya baru saja habis.',
                        ]);
                    }
                    $promoAktif = $promoTerkunci;
                }

                $rincian = $this->hitungRincian($tema, $paket, $promoAktif);

                $statusAwal = ($pathBukti !== null || $rincian['total_bayar'] === 0)
                    ? 'menunggu_verifikasi'
                    : 'menunggu_pembayaran';

                $transaksi = Transaksi::create([
                    'kode_invoice' => $this->buatKodeInvoice(),
                    'undangan_id' => $undanganTerkunci->id,
                    'pengguna_id' => $pengguna->id,
                    'tema_id' => $tema->id,
                    'promo_id' => $promoAktif?->id,
                    'paket' => $paket,
                    'harga_tema' => $rincian['harga_tema'],
                    'biaya_jasa' => $rincian['biaya_jasa'],
                    'potongan_promo' => $rincian['potongan_promo'],
                    'total_bayar' => $rincian['total_bayar'],
                    'status' => $statusAwal,
                    'bukti_pembayaran' => $pathBukti,
                    'catatan_admin' => $catatanAdmin,
                ]);

                if ($langsungLunas && $verifikator !== null) {
                    return $this->verifikasiLunas($transaksi, $verifikator, $catatanAdmin);
                }

                return $transaksi;
            });
        } catch (Throwable $e) {
            if ($pathBukti !== null) {
                $this->pengolahGambar->hapusBerkasJikaAda($pathBukti);
            }

            throw $e;
        }
    }

    public function unggahBukti(Transaksi $transaksi, UploadedFile $bukti): Transaksi
    {
        $pathBaru = $this->pengolahGambar->simpanBuktiPembayaran($bukti);
        $pathLama = null;

        try {
            $hasil = DB::transaction(function () use ($transaksi, $pathBaru, &$pathLama): Transaksi {
                // Kunci baris Undangan terlebih dahulu agar urutan lock konsisten dengan alur hapus/verifikasi
                $undanganTerkunci = $transaksi->undangan_id !== null
                    ? Undangan::whereKey($transaksi->undangan_id)->lockForUpdate()->first()
                    : null;

                /** @var Transaksi $terkunci */
                $terkunci = Transaksi::lockForUpdate()->findOrFail($transaksi->id);

                if ($undanganTerkunci === null || $undanganTerkunci->sudahAktifPublik()) {
                    throw new DomainException('Undangan sudah aktif atau tidak ditemukan sehingga bukti tidak perlu diunggah.');
                }

                if ($terkunci->status !== 'menunggu_pembayaran' || filled($terkunci->bukti_pembayaran)) {
                    throw new DomainException('Bukti pembayaran hanya dapat diunggah pada transaksi yang menunggu pembayaran.');
                }

                if (
                    Transaksi::where('undangan_id', $undanganTerkunci->id)
                        ->where('id', '!=', $terkunci->id)
                        ->where('status', 'menunggu_verifikasi')
                        ->exists()
                ) {
                    throw new DomainException('Sudah ada transaksi lain pada undangan ini yang sedang menunggu verifikasi Admin.');
                }

                $pathLama = $terkunci->bukti_pembayaran;

                $terkunci->update([
                    'bukti_pembayaran' => $pathBaru,
                    'status' => 'menunggu_verifikasi',
                    'catatan_admin' => null,
                ]);

                return $terkunci->fresh();
            });
        } catch (Throwable $e) {
            $this->pengolahGambar->hapusBerkasJikaAda($pathBaru);

            throw $e;
        }

        if (is_string($pathLama) && $pathLama !== '' && $pathLama !== $pathBaru) {
            $this->pengolahGambar->hapusBerkasJikaAda($pathLama);
        }

        return $hasil;
    }

    public function verifikasiLunas(Transaksi $transaksi, Pengguna $admin, ?string $catatan = null): Transaksi
    {
        $bulanAktif = PengaturanSesiTemu::masaAktifBulan();

        return DB::transaction(function () use ($transaksi, $admin, $catatan, $bulanAktif): Transaksi {
            // Kunci Undangan terlebih dahulu sebelum Transaksi untuk mencegah deadlock & race perpanjangan masa aktif
            $undanganTerkunci = $transaksi->undangan_id !== null
                ? Undangan::whereKey($transaksi->undangan_id)->lockForUpdate()->first()
                : null;

            /** @var Transaksi $terkunci */
            $terkunci = Transaksi::lockForUpdate()->findOrFail($transaksi->id);

            if ($terkunci->status === 'lunas') {
                return $terkunci->fresh(['undangan', 'tema', 'pengguna', 'promo']);
            }

            $terkunci->update([
                'status' => 'lunas',
                'catatan_admin' => $catatan ?: $terkunci->catatan_admin,
                'diverifikasi_oleh' => $admin->id,
                'diverifikasi_pada' => now(),
            ]);

            if ($terkunci->promo_id !== null) {
                $promoTerkunci = Promo::whereKey($terkunci->promo_id)->lockForUpdate()->first();
                if ($promoTerkunci !== null && ($promoTerkunci->kuota === null || $promoTerkunci->jumlah_terpakai < $promoTerkunci->kuota)) {
                    $promoTerkunci->increment('jumlah_terpakai');
                }
            }

            if ($undanganTerkunci !== null) {
                $dasarBerlaku = ($undanganTerkunci->berlaku_sampai !== null && $undanganTerkunci->berlaku_sampai->isFuture())
                    ? $undanganTerkunci->berlaku_sampai->copy()
                    : now();

                $undanganTerkunci->update([
                    'tema_id' => $terkunci->tema_id,
                    'status_publikasi' => true,
                    'berlaku_sampai' => $dasarBerlaku->addMonths($bulanAktif),
                ]);
            }

            return $terkunci->fresh(['undangan', 'tema', 'pengguna', 'promo']);
        });
    }

    public function tolakTransaksi(Transaksi $transaksi, Pengguna $admin, string $alasan): Transaksi
    {
        return DB::transaction(function () use ($transaksi, $admin, $alasan): Transaksi {
            /** @var Transaksi $terkunci */
            $terkunci = Transaksi::lockForUpdate()->findOrFail($transaksi->id);

            if ($terkunci->status === 'lunas') {
                throw new DomainException('Transaksi yang sudah berstatus Lunas tidak dapat ditolak.');
            }

            $terkunci->update([
                'status' => 'ditolak',
                'catatan_admin' => $alasan,
                'diverifikasi_oleh' => $admin->id,
                'diverifikasi_pada' => now(),
            ]);

            return $terkunci->fresh();
        });
    }
}

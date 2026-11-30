<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitasAdmin;
use App\Models\Promo;
use App\Models\Tema;
use App\Models\Testimoni;
use App\Models\Transaksi;
use App\Models\Undangan;
use App\Services\LayananTransaksiService;
use App\Services\PengolahGambarService;
use App\Support\PembuatPdfInvoice;
use App\Support\PengaturanSesiTemu;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminTransaksiController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'semua');
        $pencarian = trim((string) $request->query('q', ''));

        $query = Transaksi::with([
            'undangan:id,slug,nama_panggilan_pria,nama_panggilan_wanita,berlaku_sampai',
            'pengguna:id,nama,email,nomor_wa',
            'tema:id,nama_tema',
            'promo:id,kode,nama_promo',
        ])->latest();

        if (array_key_exists($status, Transaksi::STATUS_TERSEDIA)) {
            $query->where('status', $status);
        }

        if ($pencarian !== '') {
            $query->where(static function ($sub) use ($pencarian): void {
                $sub->where('kode_invoice', 'like', "%{$pencarian}%")
                    ->orWhereHas('pengguna', static function ($q) use ($pencarian): void {
                        $q->where('nama', 'like', "%{$pencarian}%")
                            ->orWhere('email', 'like', "%{$pencarian}%");
                    })
                    ->orWhereHas('undangan', static function ($q) use ($pencarian): void {
                        $q->where('slug', 'like', "%{$pencarian}%");
                    });
            });
        }

        $daftarTransaksi = $query->paginate(50)->withQueryString();

        $ringkas = DB::table('transaksi')
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN status = ? THEN total_bayar ELSE 0 END), 0) as total_omzet_lunas, '
                    . 'SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as jumlah_menunggu_verifikasi, '
                    . 'SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as jumlah_menunggu_bayar, '
                    . 'SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as jumlah_lunas',
                ['lunas', 'menunggu_verifikasi', 'menunggu_pembayaran', 'lunas']
            )
            ->first();

        $daftarUndangan = Undangan::with('pengguna:id,nama')
            ->latest()
            ->limit(300)
            ->get(['id', 'pengguna_id', 'tema_id', 'slug', 'nama_panggilan_pria', 'nama_panggilan_wanita']);
        $daftarTema = Tema::daftarAktifTercache();
        $daftarPromo = Promo::where('aktif', true)
            ->orderBy('kode')
            ->limit(200)
            ->get(['id', 'kode', 'nama_promo', 'tipe_diskon', 'nilai_diskon', 'maksimal_diskon']);

        return view('admin.transaksi.index', [
            'daftarTransaksi' => $daftarTransaksi,
            'status' => $status,
            'pencarian' => $pencarian,
            'totalOmzetLunas' => (int) ($ringkas->total_omzet_lunas ?? 0),
            'jumlahMenungguVerifikasi' => (int) ($ringkas->jumlah_menunggu_verifikasi ?? 0),
            'jumlahMenungguBayar' => (int) ($ringkas->jumlah_menunggu_bayar ?? 0),
            'jumlahLunas' => (int) ($ringkas->jumlah_lunas ?? 0),
            'daftarUndangan' => $daftarUndangan,
            'daftarTema' => $daftarTema,
            'daftarPromo' => $daftarPromo,
        ]);
    }

    public function store(Request $request, LayananTransaksiService $layanan): RedirectResponse
    {
        $tervalidasi = $request->validate([
            'undangan_id' => ['required', 'integer', 'exists:undangan,id'],
            'tema_id' => ['required', 'integer', Rule::exists('tema', 'id')->where('aktif', true)],
            'paket' => ['required', Rule::in(['mandiri', 'terima_beres'])],
            'kode_promo' => ['nullable', 'string', 'max:40'],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
            'langsung_lunas' => ['nullable', 'boolean'],
        ], [
            'undangan_id.required' => 'Pilih undangan client terlebih dahulu.',
            'tema_id.required' => 'Pilih tema undangan.',
            'tema_id.exists' => 'Tema tidak valid atau sedang tidak aktif.',
        ]);

        $hasilPromo = $layanan->validasiKodePromo($tervalidasi['kode_promo'] ?? null);
        if ($hasilPromo['error'] !== null) {
            return back()->withErrors(['kode_promo' => $hasilPromo['error']])->withInput();
        }

        $undangan = Undangan::with('pengguna')->findOrFail((int) $tervalidasi['undangan_id']);
        $tema = Tema::findOrFail((int) $tervalidasi['tema_id']);

        $transaksi = $layanan->buatTransaksi(
            $undangan,
            $undangan->pengguna,
            $tema,
            $tervalidasi['paket'],
            $hasilPromo['promo'],
            null,
            $request->boolean('langsung_lunas'),
            $request->user(),
            $tervalidasi['catatan_admin'] ?? null
        );

        LogAktivitasAdmin::catat(
            'buat',
            'transaksi',
            "Mencatat order manual {$transaksi->kode_invoice} ({$undangan->slug}) sebesar " . Tema::formatRupiah((int) $transaksi->total_bayar),
            $transaksi->id,
            ['status' => $transaksi->status, 'paket' => $transaksi->paket],
            $request->user()
        );

        return back()->with('sukses', "Transaksi {$transaksi->kode_invoice} berhasil dicatat (" . Tema::formatRupiah($transaksi->total_bayar) . ').');
    }

    public function invoicePdf(Transaksi $transaksi): Response
    {
        $kontenPdf = PembuatPdfInvoice::buat($transaksi);
        $namaFile = 'invoice-' . strtolower(preg_replace('/[^A-Za-z0-9\-]/', '-', (string) $transaksi->kode_invoice) ?: (string) $transaksi->id) . '.pdf';

        return response($kontenPdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $namaFile . '"',
            'Content-Length' => (string) strlen($kontenPdf),
        ]);
    }

    public function kuitansiPublik(Transaksi $transaksi): Response
    {
        abort_if($transaksi->status !== 'lunas', 404);

        $kontenPdf = PembuatPdfInvoice::buat($transaksi);
        $namaFile = 'kuitansi-' . strtolower(preg_replace('/[^A-Za-z0-9\-]/', '-', (string) $transaksi->kode_invoice) ?: (string) $transaksi->id) . '.pdf';

        return response($kontenPdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $namaFile . '"',
            'Content-Length' => (string) strlen($kontenPdf),
        ]);
    }

    public function verifikasiKuitansiPublik(Request $request, int $transaksi): Response
    {
        $tampilkanLinkTestimoni = (Testimoni::daftarLandingTercache()['total_tayang'] ?? 0) > 0;

        if (! $request->hasValidSignature()) {
            return response()
                ->view('kuitansi-verifikasi', [
                    'valid' => false,
                    'alasanTidakValid' => 'Tanda tangan digital pada tautan verifikasi tidak valid atau telah dimodifikasi.',
                    'tampilkanLinkTestimoni' => $tampilkanLinkTestimoni,
                ], 403)
                ->header('Cache-Control', 'no-store, private');
        }

        $model = Transaksi::with(['undangan', 'pengguna', 'tema', 'promo', 'verifikator'])->find($transaksi);

        if ($model === null || $model->status !== 'lunas') {
            return response()
                ->view('kuitansi-verifikasi', [
                    'valid' => false,
                    'alasanTidakValid' => 'Kuitansi tidak ditemukan atau status transaksi belum diverifikasi lunas.',
                    'tampilkanLinkTestimoni' => $tampilkanLinkTestimoni,
                ], 404)
                ->header('Cache-Control', 'no-store, private');
        }

        return response()
            ->view('kuitansi-verifikasi', [
                'valid' => true,
                'transaksi' => $model,
                'penandaTangan' => PengaturanSesiTemu::penandaTanganKuitansi(),
                'kodeVerifikasi' => $model->kodeVerifikasiDokumen(),
                'urlKuitansiPdf' => $model->urlKuitansiPublik(),
                'emailTersamarkan' => $model->emailTersamarkan(),
                'waTersamarkan' => $model->nomorWaTersamarkan(),
                'tampilkanLinkTestimoni' => $tampilkanLinkTestimoni,
            ], 200)
            ->header('Cache-Control', 'no-store, private');
    }

    public function verifikasi(
        Request $request,
        Transaksi $transaksi,
        LayananTransaksiService $layanan
    ): RedirectResponse {
        $tervalidasi = $request->validate([
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        $catatan = isset($tervalidasi['catatan_admin']) && trim((string) $tervalidasi['catatan_admin']) !== ''
            ? trim((string) $tervalidasi['catatan_admin'])
            : null;

        $layanan->verifikasiLunas($transaksi, $request->user(), $catatan);

        LogAktivitasAdmin::catat(
            'verifikasi',
            'transaksi',
            "Memverifikasi lunas invoice {$transaksi->kode_invoice} (" . Tema::formatRupiah((int) $transaksi->total_bayar) . ')',
            $transaksi->id,
            ['undangan_id' => $transaksi->undangan_id],
            $request->user()
        );

        return back()->with('sukses', "Transaksi {$transaksi->kode_invoice} diverifikasi Lunas & undangan otomatis aktif!");
    }

    public function tolak(
        Request $request,
        Transaksi $transaksi,
        LayananTransaksiService $layanan
    ): RedirectResponse {
        $tervalidasi = $request->validate([
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        $alasan = trim((string) ($tervalidasi['catatan_admin'] ?? '')) ?: 'Bukti pembayaran belum valid atau dana belum diterima.';

        try {
            $layanan->tolakTransaksi($transaksi, $request->user(), $alasan);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        LogAktivitasAdmin::catat(
            'tolak',
            'transaksi',
            "Menolak invoice {$transaksi->kode_invoice}: {$alasan}",
            $transaksi->id,
            ['alasan' => $alasan],
            $request->user()
        );

        return back()->with('sukses', "Transaksi {$transaksi->kode_invoice} ditandai Ditolak.");
    }

    public function destroy(
        Request $request,
        Transaksi $transaksi,
        PengolahGambarService $pengolahGambar
    ): RedirectResponse {
        $hasil = DB::transaction(static function () use ($transaksi): ?array {
            /** @var Transaksi|null $terkunci */
            $terkunci = Transaksi::with('pengguna:id,nama')
                ->lockForUpdate()
                ->find($transaksi->id);

            if ($terkunci === null || $terkunci->status === 'lunas') {
                return null;
            }

            $info = [
                'id' => $terkunci->id,
                'kode_invoice' => (string) $terkunci->kode_invoice,
                'nama_client' => $terkunci->pengguna?->nama ?? '-',
                'total_bayar' => Tema::formatRupiah((int) $terkunci->total_bayar),
                'bukti_path' => $terkunci->bukti_pembayaran,
            ];

            $terkunci->delete();

            return $info;
        });

        if ($hasil === null) {
            return back()->with('error', 'Transaksi yang sudah lunas tidak dapat dihapus demi integritas laporan keuangan.');
        }

        $pengolahGambar->hapusBerkasJikaAda($hasil['bukti_path']);

        LogAktivitasAdmin::catat(
            'hapus',
            'transaksi',
            "Menghapus transaksi {$hasil['kode_invoice']} ({$hasil['nama_client']}, {$hasil['total_bayar']})",
            $hasil['id'],
            ['kode_invoice' => $hasil['kode_invoice']],
            $request->user()
        );

        return back()->with('sukses', "Transaksi {$hasil['kode_invoice']} berhasil dihapus.");
    }
}

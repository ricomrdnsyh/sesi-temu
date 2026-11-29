<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitasAdmin;
use App\Models\Promo;
use App\Models\Tema;
use App\Models\Transaksi;
use App\Models\Undangan;
use App\Services\LayananTransaksiService;
use App\Support\PembuatPdfInvoice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminTransaksiController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'semua');

        $query = Transaksi::with(['undangan', 'pengguna', 'tema', 'promo', 'verifikator'])->latest();

        if (array_key_exists($status, Transaksi::STATUS_TERSEDIA)) {
            $query->where('status', $status);
        }

        $daftarTransaksi = $query->get();

        $totalOmzetLunas = (int) Transaksi::where('status', 'lunas')->sum('total_bayar');
        $jumlahMenungguVerifikasi = Transaksi::where('status', 'menunggu_verifikasi')->count();
        $jumlahMenungguBayar = Transaksi::where('status', 'menunggu_pembayaran')->count();
        $jumlahLunas = Transaksi::where('status', 'lunas')->count();

        $daftarUndangan = Undangan::with(['pengguna', 'tema'])->latest()->get();
        $daftarTema = Tema::where('aktif', true)->orderBy('id')->get();
        $daftarPromo = Promo::where('aktif', true)->orderBy('kode')->get();

        return view('admin.transaksi.index', [
            'daftarTransaksi' => $daftarTransaksi,
            'status' => $status,
            'totalOmzetLunas' => $totalOmzetLunas,
            'jumlahMenungguVerifikasi' => $jumlahMenungguVerifikasi,
            'jumlahMenungguBayar' => $jumlahMenungguBayar,
            'jumlahLunas' => $jumlahLunas,
            'daftarUndangan' => $daftarUndangan,
            'daftarTema' => $daftarTema,
            'daftarPromo' => $daftarPromo,
        ]);
    }

    public function store(Request $request, LayananTransaksiService $layanan): RedirectResponse
    {
        $tervalidasi = $request->validate([
            'undangan_id' => ['required', 'exists:undangan,id'],
            'tema_id' => ['required', 'exists:tema,id'],
            'paket' => ['required', Rule::in(['mandiri', 'terima_beres'])],
            'kode_promo' => ['nullable', 'string', 'max:40'],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
            'langsung_lunas' => ['nullable', 'boolean'],
        ], [
            'undangan_id.required' => 'Pilih undangan client terlebih dahulu.',
            'tema_id.required' => 'Pilih tema undangan.',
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
            "Mencatat order manual {$transaksi->kode_invoice} ({$undangan->slug}) sebesar ".Tema::formatRupiah((int) $transaksi->total_bayar),
            $transaksi->id,
            ['status' => $transaksi->status, 'paket' => $transaksi->paket],
            $request->user()
        );

        return back()->with('sukses', "Transaksi {$transaksi->kode_invoice} berhasil dicatat (".Tema::formatRupiah($transaksi->total_bayar).').');
    }

    public function invoicePdf(Transaksi $transaksi): Response
    {
        $kontenPdf = PembuatPdfInvoice::buat($transaksi);
        $namaFile = 'invoice-'.strtolower(preg_replace('/[^A-Za-z0-9\-]/', '-', (string) $transaksi->kode_invoice) ?: (string) $transaksi->id).'.pdf';

        return response($kontenPdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$namaFile.'"',
            'Content-Length' => (string) strlen($kontenPdf),
        ]);
    }

    public function kuitansiPublik(Transaksi $transaksi): Response
    {
        abort_if($transaksi->status !== 'lunas', 404);

        $kontenPdf = PembuatPdfInvoice::buat($transaksi);
        $namaFile = 'kuitansi-'.strtolower(preg_replace('/[^A-Za-z0-9\-]/', '-', (string) $transaksi->kode_invoice) ?: (string) $transaksi->id).'.pdf';

        return response($kontenPdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$namaFile.'"',
            'Content-Length' => (string) strlen($kontenPdf),
        ]);
    }

    public function verifikasi(
        Request $request,
        Transaksi $transaksi,
        LayananTransaksiService $layanan
    ): RedirectResponse {
        $layanan->verifikasiLunas(
            $transaksi,
            $request->user(),
            $request->input('catatan_admin') ? trim((string) $request->input('catatan_admin')) : null
        );

        LogAktivitasAdmin::catat(
            'verifikasi',
            'transaksi',
            "Memverifikasi lunas invoice {$transaksi->kode_invoice} (".Tema::formatRupiah((int) $transaksi->total_bayar).')',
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

        $layanan->tolakTransaksi($transaksi, $request->user(), $alasan);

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

    public function destroy(Request $request, Transaksi $transaksi): RedirectResponse
    {
        if ($transaksi->status === 'lunas') {
            return back()->with('error', 'Transaksi yang sudah lunas tidak dapat dihapus demi integritas laporan keuangan.');
        }

        $kodeInvoice = (string) $transaksi->kode_invoice;
        $namaClient = $transaksi->pengguna?->nama ?? '-';
        $totalBayar = Tema::formatRupiah((int) $transaksi->total_bayar);
        $transaksiId = $transaksi->id;
        $buktiPath = $transaksi->bukti_pembayaran;

        $transaksi->delete();

        if ($buktiPath && ! str_starts_with($buktiPath, 'http')) {
            Storage::disk('public')->delete(ltrim($buktiPath, '/'));
        }

        LogAktivitasAdmin::catat(
            'hapus',
            'transaksi',
            "Menghapus transaksi {$kodeInvoice} ({$namaClient}, {$totalBayar})",
            $transaksiId,
            ['kode_invoice' => $kodeInvoice],
            $request->user()
        );

        return back()->with('sukses', "Transaksi {$kodeInvoice} berhasil dihapus.");
    }
}

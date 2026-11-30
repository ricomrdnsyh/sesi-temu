<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitasAdmin;
use App\Rules\BerkasUnggahanAman;
use App\Services\PengolahGambarService;
use App\Support\MediaPublik;
use App\Support\PengaturanSesiTemu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class AdminPengaturanController extends Controller
{
    public function index(): View
    {
        $pengaturan = PengaturanSesiTemu::semua();
        $qrisPath = $pengaturan['qris_pembayaran'] ?? '';

        return view('admin.pengaturan.index', [
            'pengaturan' => $pengaturan,
            'qrisUrl' => MediaPublik::url($qrisPath !== '' ? $qrisPath : null),
        ]);
    }

    public function update(Request $request, PengolahGambarService $pengolahGambar): RedirectResponse
    {
        $tervalidasi = $request->validate([
            'nomor_wa_admin' => ['required', 'string', 'min:9', 'max:20'],
            'masa_aktif_bulan' => ['required', 'integer', 'min:1', 'max:36'],
            'biaya_terima_beres' => ['required', 'integer', 'min:0', 'max:10000000'],
            'nama_bank_pembayaran' => ['required', 'string', 'max:80'],
            'nomor_rekening_pembayaran' => ['required', 'string', 'max:80'],
            'atas_nama_rekening' => ['required', 'string', 'max:120'],
            'catatan_pembayaran' => ['nullable', 'string', 'max:500'],
            'nama_penanda_tangan_kuitansi' => ['nullable', 'string', 'max:100'],
            'jabatan_penanda_tangan_kuitansi' => ['nullable', 'string', 'max:100'],
            'qris_pembayaran' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', BerkasUnggahanAman::gambar(2048)],
            'hapus_qris' => ['nullable', 'boolean'],
        ], [
            'nomor_wa_admin.required' => 'Nomor WhatsApp admin wajib diisi.',
            'masa_aktif_bulan.required' => 'Masa aktif bawaan wajib diisi.',
            'biaya_terima_beres.required' => 'Biaya Paket Terima Beres wajib diisi.',
            'nama_bank_pembayaran.required' => 'Nama bank pembayaran wajib diisi.',
            'nomor_rekening_pembayaran.required' => 'Nomor rekening pembayaran wajib diisi.',
            'atas_nama_rekening.required' => 'Atas nama rekening wajib diisi.',
            'nama_penanda_tangan_kuitansi.max' => 'Nama penanda tangan kuitansi maksimal 100 karakter.',
            'jabatan_penanda_tangan_kuitansi.max' => 'Jabatan penanda tangan kuitansi maksimal 100 karakter.',
            'qris_pembayaran.image' => 'File QRIS harus berupa gambar.',
            'qris_pembayaran.mimes' => 'Format gambar QRIS harus JPG, PNG, atau WebP.',
            'qris_pembayaran.max' => 'Ukuran gambar QRIS maksimal 2 MB.',
        ]);

        unset($tervalidasi['qris_pembayaran'], $tervalidasi['hapus_qris']);

        foreach (['nama_penanda_tangan_kuitansi', 'jabatan_penanda_tangan_kuitansi'] as $kunciTtd) {
            if ($request->has($kunciTtd)) {
                $nilaiTtd = trim((string) ($tervalidasi[$kunciTtd] ?? ''));
                $tervalidasi[$kunciTtd] = $nilaiTtd !== '' ? $nilaiTtd : PengaturanSesiTemu::BAWAAN[$kunciTtd];
            } else {
                unset($tervalidasi[$kunciTtd]);
            }
        }

        $waBersih = preg_replace('/[^0-9]/', '', (string) $tervalidasi['nomor_wa_admin']) ?? '';
        if (str_starts_with($waBersih, '0')) {
            $waBersih = '62'.substr($waBersih, 1);
        } elseif (str_starts_with($waBersih, '8')) {
            $waBersih = '62'.$waBersih;
        }

        if (strlen($waBersih) < 8 || strlen($waBersih) > 16) {
            throw ValidationException::withMessages([
                'nomor_wa_admin' => 'Nomor WhatsApp admin harus terdiri dari 8 hingga 16 digit angka yang valid.',
            ]);
        }

        $tervalidasi['nomor_wa_admin'] = $waBersih;

        $qrisLama = PengaturanSesiTemu::ambil('qris_pembayaran');
        $qrisBaru = null;
        $hapusQrisLama = false;

        if ($request->hasFile('qris_pembayaran')) {
            $qrisBaru = $pengolahGambar->simpanQris($request->file('qris_pembayaran'));
            $tervalidasi['qris_pembayaran'] = $qrisBaru;
            $hapusQrisLama = $qrisLama !== '' && $qrisLama !== $qrisBaru;
        } elseif ($request->boolean('hapus_qris')) {
            $tervalidasi['qris_pembayaran'] = '';
            $hapusQrisLama = $qrisLama !== '';
        }

        try {
            PengaturanSesiTemu::simpanBulk($tervalidasi);
        } catch (Throwable $e) {
            if ($qrisBaru !== null) {
                $pengolahGambar->hapusBerkasJikaAda($qrisBaru);
            }
            throw $e;
        }

        if ($hapusQrisLama) {
            $pengolahGambar->hapusBerkasJikaAda($qrisLama);
        }

        LogAktivitasAdmin::catat(
            'ubah',
            'pengaturan',
            'Memperbarui pengaturan platform (WA CS, masa aktif, tarif Terima Beres, rekening & QRIS)',
            null,
            ['masa_aktif_bulan' => $tervalidasi['masa_aktif_bulan'], 'biaya_terima_beres' => $tervalidasi['biaya_terima_beres']],
            $request->user()
        );

        return back()->with('sukses', 'Pengaturan platform SesiTemu berhasil diperbarui.');
    }
}

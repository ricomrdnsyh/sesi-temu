<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitasAdmin;
use App\Support\MediaPublik;
use App\Support\PengaturanSesiTemu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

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

    public function update(Request $request): RedirectResponse
    {
        $tervalidasi = $request->validate([
            'nomor_wa_admin' => ['required', 'string', 'min:9', 'max:20'],
            'masa_aktif_bulan' => ['required', 'integer', 'min:1', 'max:36'],
            'biaya_terima_beres' => ['required', 'integer', 'min:0', 'max:10000000'],
            'nama_bank_pembayaran' => ['required', 'string', 'max:80'],
            'nomor_rekening_pembayaran' => ['required', 'string', 'max:80'],
            'atas_nama_rekening' => ['required', 'string', 'max:120'],
            'catatan_pembayaran' => ['nullable', 'string', 'max:500'],
            'qris_pembayaran' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_qris' => ['nullable', 'boolean'],
        ], [
            'nomor_wa_admin.required' => 'Nomor WhatsApp admin wajib diisi.',
            'masa_aktif_bulan.required' => 'Masa aktif bawaan wajib diisi.',
            'biaya_terima_beres.required' => 'Biaya Paket Terima Beres wajib diisi.',
            'nama_bank_pembayaran.required' => 'Nama bank pembayaran wajib diisi.',
            'nomor_rekening_pembayaran.required' => 'Nomor rekening pembayaran wajib diisi.',
            'atas_nama_rekening.required' => 'Atas nama rekening wajib diisi.',
            'qris_pembayaran.image' => 'File QRIS harus berupa gambar.',
            'qris_pembayaran.mimes' => 'Format gambar QRIS harus JPG, PNG, atau WebP.',
            'qris_pembayaran.max' => 'Ukuran gambar QRIS maksimal 2 MB.',
        ]);

        unset($tervalidasi['qris_pembayaran'], $tervalidasi['hapus_qris']);

        $waBersih = preg_replace('/[^0-9]/', '', (string) $tervalidasi['nomor_wa_admin']);
        if ($waBersih && str_starts_with($waBersih, '0')) {
            $waBersih = '62'.substr($waBersih, 1);
        }

        $tervalidasi['nomor_wa_admin'] = $waBersih ?: PengaturanSesiTemu::BAWAAN['nomor_wa_admin'];

        $qrisLama = PengaturanSesiTemu::ambil('qris_pembayaran');
        if ($request->hasFile('qris_pembayaran')) {
            $pathBaru = $request->file('qris_pembayaran')->store('pengaturan', 'public');
            $tervalidasi['qris_pembayaran'] = $pathBaru;

            if ($qrisLama !== '' && ! str_starts_with($qrisLama, 'http')) {
                Storage::disk('public')->delete(ltrim($qrisLama, '/'));
            }
        } elseif ($request->boolean('hapus_qris')) {
            $tervalidasi['qris_pembayaran'] = '';

            if ($qrisLama !== '' && ! str_starts_with($qrisLama, 'http')) {
                Storage::disk('public')->delete(ltrim($qrisLama, '/'));
            }
        }

        PengaturanSesiTemu::simpanBulk($tervalidasi);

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

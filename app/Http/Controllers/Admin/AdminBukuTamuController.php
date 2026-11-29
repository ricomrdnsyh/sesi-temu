<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BukuTamu;
use App\Models\LogAktivitasAdmin;
use App\Models\Undangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminBukuTamuController extends Controller
{
    public function index(Request $request): View
    {
        $statusKehadiran = (string) $request->query('status', 'semua');
        $undanganId = (int) $request->query('undangan_id', 0);
        $pencarian = trim((string) $request->query('q', ''));

        $query = BukuTamu::with('undangan:id,slug,nama_panggilan_pria,nama_panggilan_wanita')->latest();

        if (in_array($statusKehadiran, ['hadir', 'tidak_hadir', 'ragu'], true)) {
            $query->where('status_kehadiran', $statusKehadiran);
        }

        if ($undanganId > 0) {
            $query->where('undangan_id', $undanganId);
        }

        if ($pencarian !== '') {
            $query->where(static function ($sub) use ($pencarian): void {
                $sub->where('nama_tamu', 'like', "%{$pencarian}%")
                    ->orWhere('ucapan_doa', 'like', "%{$pencarian}%");
            });
        }

        $daftarUcapan = $query->paginate(50)->withQueryString();
        $daftarUndangan = Undangan::orderBy('nama_panggilan_pria')
            ->limit(500)
            ->get(['id', 'slug', 'nama_panggilan_pria', 'nama_panggilan_wanita']);

        $rekap = DB::table('buku_tamu')
            ->select('status_kehadiran', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('status_kehadiran')
            ->pluck('jumlah', 'status_kehadiran');

        $totalHadir = (int) ($rekap['hadir'] ?? 0);
        $totalRagu = (int) ($rekap['ragu'] ?? 0);
        $totalTidakHadir = (int) ($rekap['tidak_hadir'] ?? 0);

        return view('admin.buku-tamu.index', [
            'daftarUcapan' => $daftarUcapan,
            'daftarUndangan' => $daftarUndangan,
            'statusKehadiran' => $statusKehadiran,
            'undanganId' => $undanganId,
            'pencarian' => $pencarian,
            'totalUcapan' => $totalHadir + $totalRagu + $totalTidakHadir,
            'totalHadir' => $totalHadir,
            'totalRagu' => $totalRagu,
            'totalTidakHadir' => $totalTidakHadir,
        ]);
    }

    public function destroy(Request $request, BukuTamu $ucapan): RedirectResponse
    {
        $namaTamu = $ucapan->nama_tamu;
        $ucapanId = $ucapan->id;
        $ucapan->delete();

        LogAktivitasAdmin::catat(
            'hapus',
            'buku_tamu',
            "Menghapus ucapan buku tamu dari \"{$namaTamu}\"",
            $ucapanId,
            null,
            $request->user()
        );

        return back()->with('sukses', "Ucapan dari \"{$namaTamu}\" berhasil dihapus dari buku tamu.");
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitasAdmin;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminLogAktivitasController extends Controller
{
    public function index(Request $request): View
    {
        $entitas = (string) $request->query('entitas', 'semua');
        $pencarian = trim((string) $request->query('q', ''));

        $query = LogAktivitasAdmin::with('admin:id,nama,email')->latest('created_at')->latest('id');

        if (array_key_exists($entitas, LogAktivitasAdmin::ENTITAS_TERSEDIA)) {
            $query->where('entitas', $entitas);
        }

        if ($pencarian !== '') {
            $query->where(static function ($sub) use ($pencarian): void {
                $sub->where('ringkasan', 'like', "%{$pencarian}%")
                    ->orWhere('aksi', 'like', "%{$pencarian}%")
                    ->orWhere('ip_address', 'like', "%{$pencarian}%")
                    ->orWhereHas('admin', static function ($q) use ($pencarian): void {
                        $q->where('nama', 'like', "%{$pencarian}%");
                    });
            });
        }

        $daftarLog = $query->paginate(50)->withQueryString();

        return view('admin.aktivitas.index', [
            'daftarLog' => $daftarLog,
            'entitas' => $entitas,
            'pencarian' => $pencarian,
            'kataCari' => $pencarian,
            'totalHariIni' => LogAktivitasAdmin::where('created_at', '>=', today()->startOfDay())->count(),
            'totalKeseluruhan' => LogAktivitasAdmin::count(),
        ]);
    }
}

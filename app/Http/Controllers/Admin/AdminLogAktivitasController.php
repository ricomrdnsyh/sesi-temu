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

        $query = LogAktivitasAdmin::with('admin')->latest('created_at')->latest('id');

        if (array_key_exists($entitas, LogAktivitasAdmin::ENTITAS_TERSEDIA)) {
            $query->where('entitas', $entitas);
        }

        $daftarLog = $query->limit(500)->get();

        return view('admin.aktivitas.index', [
            'daftarLog' => $daftarLog,
            'entitas' => $entitas,
            'totalHariIni' => LogAktivitasAdmin::whereDate('created_at', today())->count(),
            'totalKeseluruhan' => LogAktivitasAdmin::count(),
        ]);
    }
}

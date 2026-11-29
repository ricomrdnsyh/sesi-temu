<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitasAdmin;
use App\Models\MusikLatar;
use App\Models\Undangan;
use App\Rules\BerkasUnggahanAman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class AdminMusikController extends Controller
{
    public function index(): View
    {
        $daftarMusik = MusikLatar::orderBy('urutan')->orderBy('judul')->get();
        $daftarPath = $daftarMusik->pluck('path_file')->filter()->values()->all();

        $pemakaianMusik = $daftarPath !== []
            ? Undangan::query()
                ->select('musik_latar', DB::raw('count(*) as total'))
                ->whereIn('musik_latar', $daftarPath)
                ->groupBy('musik_latar')
                ->pluck('total', 'musik_latar')
            : collect();

        return view('admin.musik.index', [
            'daftarMusik' => $daftarMusik,
            'pemakaianMusik' => $pemakaianMusik,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $tervalidasi = $request->validate([
            'judul' => ['required', 'string', 'max:120'],
            'artis' => ['nullable', 'string', 'max:120'],
            'kategori' => ['nullable', 'string', 'max:50'],
            'urutan' => ['nullable', 'integer', 'min:1', 'max:999'],
            'file_audio' => ['required', 'file', 'mimes:mp3,wav,ogg,m4a', 'max:15360', BerkasUnggahanAman::musik(15360)],
        ], [
            'judul.required' => 'Judul lagu wajib diisi.',
            'file_audio.required' => 'File audio musik wajib diunggah.',
            'file_audio.mimes' => 'Format audio harus MP3, WAV, OGG, atau M4A.',
            'file_audio.max' => 'Ukuran file audio maksimal 15 MB.',
        ]);

        $pathTersimpan = $request->file('file_audio')->store('musik', 'public');

        try {
            $musik = MusikLatar::create([
                'judul' => trim($tervalidasi['judul']),
                'artis' => isset($tervalidasi['artis']) && trim((string) $tervalidasi['artis']) !== '' ? trim((string) $tervalidasi['artis']) : null,
                'kategori' => isset($tervalidasi['kategori']) && trim((string) $tervalidasi['kategori']) !== '' ? trim((string) $tervalidasi['kategori']) : 'Umum',
                'path_file' => 'storage/'.$pathTersimpan,
                'aktif' => true,
                'urutan' => (int) ($tervalidasi['urutan'] ?? (((int) MusikLatar::max('urutan')) + 1)),
            ]);
        } catch (Throwable $e) {
            Storage::disk('public')->delete($pathTersimpan);
            throw $e;
        }

        LogAktivitasAdmin::catat(
            'buat',
            'musik',
            "Menambahkan musik latar \"{$musik->judul}\"",
            $musik->id,
            null,
            $request->user()
        );

        return back()->with('sukses', "Musik \"{$musik->judul}\" berhasil ditambahkan ke katalog audio.");
    }

    public function update(Request $request, MusikLatar $musik): RedirectResponse
    {
        $tervalidasi = $request->validate([
            'judul' => ['required', 'string', 'max:120'],
            'artis' => ['nullable', 'string', 'max:120'],
            'kategori' => ['nullable', 'string', 'max:50'],
            'urutan' => ['nullable', 'integer', 'min:1', 'max:999'],
            'file_audio' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a', 'max:15360', BerkasUnggahanAman::musik(15360)],
        ], [
            'judul.required' => 'Judul lagu wajib diisi.',
            'file_audio.mimes' => 'Format audio harus MP3, WAV, OGG, atau M4A.',
            'file_audio.max' => 'Ukuran file audio maksimal 15 MB.',
        ]);

        $pathLama = (string) $musik->path_file;
        $pathBaruRelatif = null;
        $pathBaru = $pathLama;

        if ($request->hasFile('file_audio')) {
            $pathBaruRelatif = $request->file('file_audio')->store('musik', 'public');
            $pathBaru = 'storage/'.$pathBaruRelatif;
        }

        $artisBaru = array_key_exists('artis', $tervalidasi)
            ? (trim((string) $tervalidasi['artis']) !== '' ? trim((string) $tervalidasi['artis']) : null)
            : $musik->artis;
        $kategoriBaru = array_key_exists('kategori', $tervalidasi)
            ? (trim((string) $tervalidasi['kategori']) !== '' ? trim((string) $tervalidasi['kategori']) : 'Umum')
            : $musik->kategori;

        try {
            DB::transaction(static function () use ($musik, $tervalidasi, $artisBaru, $kategoriBaru, $pathLama, $pathBaru): void {
                $musik->update([
                    'judul' => trim($tervalidasi['judul']),
                    'artis' => $artisBaru,
                    'kategori' => $kategoriBaru,
                    'path_file' => $pathBaru,
                    'urutan' => isset($tervalidasi['urutan']) ? (int) $tervalidasi['urutan'] : $musik->urutan,
                ]);

                if ($pathBaru !== $pathLama && $pathLama !== '') {
                    Undangan::where('musik_latar', $pathLama)->update([
                        'musik_latar' => $pathBaru,
                    ]);
                }
            });
        } catch (Throwable $e) {
            if ($pathBaruRelatif !== null) {
                Storage::disk('public')->delete($pathBaruRelatif);
            }
            throw $e;
        }

        if ($pathBaru !== $pathLama && str_starts_with($pathLama, 'storage/')) {
            Storage::disk('public')->delete(substr($pathLama, 8));
        }

        LogAktivitasAdmin::catat(
            'ubah',
            'musik',
            "Memperbarui metadata musik latar \"{$musik->judul}\"",
            $musik->id,
            null,
            $request->user()
        );

        return back()->with('sukses', "Musik \"{$musik->judul}\" berhasil diperbarui.");
    }

    public function toggle(Request $request, MusikLatar $musik): RedirectResponse
    {
        $musik->update([
            'aktif' => ! $musik->aktif,
        ]);

        $statusLabel = $musik->aktif ? 'diaktifkan' : 'dinonaktifkan';

        LogAktivitasAdmin::catat(
            $musik->aktif ? 'aktifkan' : 'nonaktifkan',
            'musik',
            "Musik latar \"{$musik->judul}\" {$statusLabel}",
            $musik->id,
            null,
            $request->user()
        );

        return back()->with('sukses', "Musik \"{$musik->judul}\" berhasil {$statusLabel}.");
    }

    public function destroy(Request $request, MusikLatar $musik): RedirectResponse
    {
        $jumlahDipakai = Undangan::where('musik_latar', $musik->path_file)->count();
        if ($jumlahDipakai > 0) {
            return back()->with(
                'error',
                "Musik \"{$musik->judul}\" tidak dapat dihapus karena sedang digunakan oleh {$jumlahDipakai} undangan. Silakan nonaktifkan saja agar tidak muncul untuk undangan baru."
            );
        }

        $judul = $musik->judul;
        $musikId = $musik->id;
        $pathFile = (string) $musik->path_file;

        $musik->delete();

        if (str_starts_with($pathFile, 'storage/')) {
            Storage::disk('public')->delete(substr($pathFile, 8));
        }

        LogAktivitasAdmin::catat(
            'hapus',
            'musik',
            "Menghapus musik latar \"{$judul}\"",
            $musikId,
            null,
            $request->user()
        );

        return back()->with('sukses', "Musik \"{$judul}\" berhasil dihapus dari daftar.");
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitasAdmin;
use App\Models\MusikLatar;
use App\Models\Undangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminMusikController extends Controller
{
    public function index(): View
    {
        $daftarMusik = MusikLatar::orderBy('urutan')->orderBy('judul')->get();

        $pemakaianMusik = Undangan::query()
            ->select('musik_latar', DB::raw('count(*) as total'))
            ->whereNotNull('musik_latar')
            ->groupBy('musik_latar')
            ->pluck('total', 'musik_latar');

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
            'file_audio' => ['required', 'file', 'mimes:mp3,wav,ogg,m4a', 'max:15360'],
        ], [
            'judul.required' => 'Judul lagu wajib diisi.',
            'file_audio.required' => 'File audio musik wajib diunggah.',
            'file_audio.mimes' => 'Format audio harus MP3, WAV, OGG, atau M4A.',
            'file_audio.max' => 'Ukuran file audio maksimal 15 MB.',
        ]);

        $pathTersimpan = $request->file('file_audio')->store('musik', 'public');

        $musik = MusikLatar::create([
            'judul' => $tervalidasi['judul'],
            'artis' => $tervalidasi['artis'] ?? null,
            'kategori' => $tervalidasi['kategori'] ?? 'Umum',
            'path_file' => 'storage/'.$pathTersimpan,
            'aktif' => true,
            'urutan' => (int) ($tervalidasi['urutan'] ?? (MusikLatar::max('urutan') + 1)),
        ]);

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
            'file_audio' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a', 'max:15360'],
        ], [
            'judul.required' => 'Judul lagu wajib diisi.',
            'file_audio.mimes' => 'Format audio harus MP3, WAV, OGG, atau M4A.',
            'file_audio.max' => 'Ukuran file audio maksimal 15 MB.',
        ]);

        $pathBaru = $musik->path_file;
        if ($request->hasFile('file_audio')) {
            if (str_starts_with((string) $musik->path_file, 'storage/')) {
                Storage::disk('public')->delete(substr((string) $musik->path_file, 8));
            }
            $pathBaru = 'storage/'.$request->file('file_audio')->store('musik', 'public');
        }

        $musik->update([
            'judul' => $tervalidasi['judul'],
            'artis' => $tervalidasi['artis'] ?: null,
            'kategori' => $tervalidasi['kategori'] ?: 'Umum',
            'path_file' => $pathBaru,
            'urutan' => isset($tervalidasi['urutan']) ? (int) $tervalidasi['urutan'] : $musik->urutan,
        ]);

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

        if (str_starts_with($musik->path_file, 'storage/')) {
            Storage::disk('public')->delete(substr($musik->path_file, 8));
        }

        $musik->delete();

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

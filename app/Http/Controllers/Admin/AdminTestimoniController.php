<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitasAdmin;
use App\Models\Tema;
use App\Models\Testimoni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminTestimoniController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = (string) $request->query('status', 'semua');
        if (! in_array($statusFilter, ['semua', 'menunggu', 'disetujui', 'disembunyikan'], true)) {
            $statusFilter = 'semua';
        }

        $pencarian = trim((string) $request->query('q', ''));

        $query = Testimoni::query()
            ->with([
                'pengguna:id,nama,email',
                'undangan:id,slug,nama_panggilan_pria,nama_panggilan_wanita',
                'tema:id,nama_tema',
            ]);

        if ($statusFilter !== 'semua') {
            $query->where('status', $statusFilter);
        }

        if ($pencarian !== '') {
            $query->where(static function ($sub) use ($pencarian): void {
                $sub->where('nama_tampilan', 'like', "%{$pencarian}%")
                    ->orWhere('keterangan', 'like', "%{$pencarian}%")
                    ->orWhere('isi', 'like', "%{$pencarian}%")
                    ->orWhereHas('pengguna', static function ($u) use ($pencarian): void {
                        $u->where('nama', 'like', "%{$pencarian}%")
                            ->orWhere('email', 'like', "%{$pencarian}%");
                    })
                    ->orWhereHas('tema', static function ($t) use ($pencarian): void {
                        $t->where('nama_tema', 'like', "%{$pencarian}%");
                    });
            });
        }

        $daftarTestimoni = $query
            ->orderByRaw("CASE WHEN status = 'menunggu' THEN 0 WHEN status = 'disetujui' AND unggulan = 1 THEN 1 WHEN status = 'disetujui' THEN 2 ELSE 3 END")
            ->latest()
            ->paginate(50)
            ->withQueryString();

        $daftarTema = Tema::query()
            ->orderBy('nama_tema')
            ->get(['id', 'nama_tema', 'aktif']);

        return view('admin.testimoni.index', [
            'daftarTestimoni' => $daftarTestimoni,
            'daftarTema' => $daftarTema,
            'statusFilter' => $statusFilter,
            'pencarian' => $pencarian,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasiDataTestimoni($request);

        $testimoni = Testimoni::create([
            ...$data,
            'pengguna_id' => null,
            'undangan_id' => null,
            'sumber' => 'admin',
            'disetujui_pada' => $data['status'] === 'disetujui' ? now() : null,
        ]);

        LogAktivitasAdmin::catat(
            'buat',
            'testimoni',
            "Menambahkan testimoni manual atas nama {$testimoni->nama_tampilan} ({$testimoni->rating}/5)",
            $testimoni->id,
            ['status' => $testimoni->status, 'unggulan' => $testimoni->unggulan],
            $request->user()
        );

        return back()->with('sukses', "Testimoni {$testimoni->nama_tampilan} berhasil ditambahkan.");
    }

    public function update(Request $request, Testimoni $testimoni): RedirectResponse
    {
        $data = $this->validasiDataTestimoni($request);

        $disetujuiPada = $data['status'] === 'disetujui'
            ? ($testimoni->disetujui_pada ?? now())
            : null;

        $testimoni->update([
            ...$data,
            'disetujui_pada' => $disetujuiPada,
        ]);

        LogAktivitasAdmin::catat(
            'ubah',
            'testimoni',
            "Memperbarui testimoni {$testimoni->nama_tampilan} (status: {$testimoni->labelStatus()})",
            $testimoni->id,
            ['status' => $testimoni->status, 'unggulan' => $testimoni->unggulan],
            $request->user()
        );

        return back()->with('sukses', "Testimoni {$testimoni->nama_tampilan} berhasil diperbarui.");
    }

    public function ubahStatus(Request $request, Testimoni $testimoni): RedirectResponse
    {
        $tervalidasi = $request->validate([
            'status' => ['required', Rule::in(['menunggu', 'disetujui', 'disembunyikan'])],
        ]);

        $statusBaru = (string) $tervalidasi['status'];
        $testimoni->update([
            'status' => $statusBaru,
            'disetujui_pada' => $statusBaru === 'disetujui' ? ($testimoni->disetujui_pada ?? now()) : null,
        ]);

        $aksiLog = $statusBaru === 'disetujui' ? 'setujui' : ($statusBaru === 'disembunyikan' ? 'sembunyikan' : 'ubah');
        $ringkasan = $statusBaru === 'disetujui'
            ? "Menyetujui & menayangkan testimoni {$testimoni->nama_tampilan}"
            : ($statusBaru === 'disembunyikan'
                ? "Menyembunyikan testimoni {$testimoni->nama_tampilan}"
                : "Mengembalikan testimoni {$testimoni->nama_tampilan} ke antrean moderasi");

        LogAktivitasAdmin::catat(
            $aksiLog,
            'testimoni',
            $ringkasan,
            $testimoni->id,
            ['status' => $statusBaru],
            $request->user()
        );

        $pesan = $statusBaru === 'disetujui'
            ? "Testimoni {$testimoni->nama_tampilan} kini tayang di halaman utama."
            : ($statusBaru === 'disembunyikan'
                ? "Testimoni {$testimoni->nama_tampilan} berhasil disembunyikan dari halaman utama."
                : "Status testimoni {$testimoni->nama_tampilan} dikembalikan ke menunggu moderasi.");

        return back()->with('sukses', $pesan);
    }

    public function toggleUnggulan(Request $request, Testimoni $testimoni): RedirectResponse
    {
        $unggulanBaru = ! $testimoni->unggulan;
        $testimoni->update([
            'unggulan' => $unggulanBaru,
        ]);

        LogAktivitasAdmin::catat(
            'unggulan',
            'testimoni',
            ($unggulanBaru ? 'Menyematkan' : 'Melepas sematan')." unggulan testimoni {$testimoni->nama_tampilan}",
            $testimoni->id,
            ['unggulan' => $unggulanBaru],
            $request->user()
        );

        return back()->with(
            'sukses',
            $unggulanBaru
                ? "Testimoni {$testimoni->nama_tampilan} disematkan sebagai unggulan."
                : "Sematan unggulan testimoni {$testimoni->nama_tampilan} dilepas."
        );
    }

    public function destroy(Request $request, Testimoni $testimoni): RedirectResponse
    {
        $nama = $testimoni->nama_tampilan;
        $id = $testimoni->id;
        $testimoni->delete();

        LogAktivitasAdmin::catat(
            'hapus',
            'testimoni',
            "Menghapus testimoni {$nama}",
            $id,
            null,
            $request->user()
        );

        return back()->with('sukses', "Testimoni {$nama} berhasil dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validasiDataTestimoni(Request $request): array
    {
        $tervalidasi = $request->validate([
            'nama_tampilan' => ['required', 'string', 'min:2', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:100'],
            'tema_id' => ['nullable', 'integer', Rule::exists('tema', 'id')],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'isi' => ['required', 'string', 'min:15', 'max:500'],
            'status' => ['required', Rule::in(['menunggu', 'disetujui', 'disembunyikan'])],
            'unggulan' => ['nullable', 'boolean'],
        ], [
            'nama_tampilan.required' => 'Nama pasangan atau client wajib diisi.',
            'nama_tampilan.min' => 'Nama tampilan minimal 2 karakter.',
            'nama_tampilan.max' => 'Nama tampilan maksimal 100 karakter.',
            'keterangan.max' => 'Keterangan tambahan maksimal 100 karakter.',
            'tema_id.exists' => 'Tema yang dipilih tidak ditemukan.',
            'rating.required' => 'Rating bintang wajib dipilih.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'isi.required' => 'Isi testimoni wajib diisi.',
            'isi.min' => 'Isi testimoni minimal 15 karakter.',
            'isi.max' => 'Isi testimoni maksimal 500 karakter.',
            'status.in' => 'Status testimoni tidak valid.',
        ]);

        $nama = preg_replace('/\s+/', ' ', trim((string) $tervalidasi['nama_tampilan'])) ?? '';
        $keterangan = trim((string) ($tervalidasi['keterangan'] ?? ''));

        return [
            'nama_tampilan' => $nama,
            'keterangan' => $keterangan !== '' ? $keterangan : null,
            'tema_id' => ! empty($tervalidasi['tema_id']) ? (int) $tervalidasi['tema_id'] : null,
            'rating' => (int) $tervalidasi['rating'],
            'isi' => trim((string) $tervalidasi['isi']),
            'status' => (string) $tervalidasi['status'],
            'unggulan' => $request->boolean('unggulan'),
        ];
    }
}

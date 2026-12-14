<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitasAdmin;
use App\Models\Tema;
use App\Rules\BerkasUnggahanAman;
use App\Services\PengolahGambarService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class AdminTemaController extends Controller
{
    public function index(): View
    {
        $daftarTema = Tema::withCount('undangan')->orderBy('id')->get();
        $jumlahTemaDiskon = $daftarTema->filter(fn (Tema $tema): bool => $tema->adaDiskon())->count();

        return view('admin.tema.index', [
            'daftarTema' => $daftarTema,
            'jumlahTemaDiskon' => $jumlahTemaDiskon,
            'daftarLokasiView' => Tema::daftarLokasiViewTersedia(),
        ]);
    }

    public function create(): View
    {
        $daftarLokasiView = Tema::daftarLokasiViewTersedia();
        $lokasiBawaan = array_key_exists('tema.classic-floral.index', $daftarLokasiView)
            ? 'tema.classic-floral.index'
            : (array_key_first($daftarLokasiView) ?? 'tema.classic-floral.index');

        return view('admin.tema.form', [
            'tema' => new Tema([
                'kategori' => 'adat',
                'tier' => 'basic',
                'harga' => Tema::HARGA_BAWAAN_TIER['basic'],
                'lokasi_view' => $lokasiBawaan,
                'aktif' => true,
            ]),
            'modeEdit' => false,
            'daftarLokasiView' => $daftarLokasiView,
        ]);
    }

    public function store(Request $request, PengolahGambarService $pengolahGambar): RedirectResponse
    {
        $data = $this->validasiDataTema($request);

        $pathGambar = null;
        if ($request->hasFile('gambar_pratinjau')) {
            $pathGambar = $pengolahGambar->simpanGambarTema($request->file('gambar_pratinjau'), $data['slug']);
        }

        try {
            $temaBaru = Tema::create([
                ...$data,
                'gambar_pratinjau' => $pathGambar,
            ]);
        } catch (Throwable $e) {
            $pengolahGambar->hapusBerkasJikaAda($pathGambar);
            throw $e;
        }

        LogAktivitasAdmin::catat(
            'buat',
            'tema',
            "Menambahkan tema baru \"{$temaBaru->nama_tema}\" (".Tema::formatRupiah($temaBaru->hargaNominal()).')',
            $temaBaru->id,
            null,
            $request->user()
        );

        return redirect()
            ->route('admin.tema.index')
            ->with('sukses', 'Tema baru berhasil ditambahkan ke katalog.');
    }

    public function edit(Tema $tema): View
    {
        return view('admin.tema.form', [
            'tema' => $tema,
            'modeEdit' => true,
            'daftarLokasiView' => Tema::daftarLokasiViewTersedia(),
        ]);
    }

    public function update(Request $request, Tema $tema, PengolahGambarService $pengolahGambar): RedirectResponse
    {
        $data = $this->validasiDataTema($request, $tema);

        $gambarLama = $tema->gambar_pratinjau;
        $gambarBaru = null;
        if ($request->hasFile('gambar_pratinjau')) {
            $gambarBaru = $pengolahGambar->simpanGambarTema($request->file('gambar_pratinjau'), $data['slug']);
        }

        try {
            $tema->update([
                ...$data,
                'gambar_pratinjau' => $gambarBaru ?? $gambarLama,
            ]);
        } catch (Throwable $e) {
            $pengolahGambar->hapusBerkasJikaAda($gambarBaru);
            throw $e;
        }

        if ($gambarBaru !== null && $gambarLama !== $gambarBaru) {
            $pengolahGambar->hapusBerkasJikaAda($gambarLama);
        }

        LogAktivitasAdmin::catat(
            'ubah',
            'tema',
            "Memperbarui tema \"{$tema->nama_tema}\" (harga {$tema->hargaFormatted()})",
            $tema->id,
            null,
            $request->user()
        );

        return redirect()
            ->route('admin.tema.index')
            ->with('sukses', "Tema {$tema->nama_tema} berhasil diperbarui.");
    }

    /**
     * Memvalidasi input tema sekaligus menormalkan slug, tier, harga, dan diskon katalog.
     *
     * @return array{
     *     nama_tema: string,
     *     slug: string,
     *     kategori: string,
     *     tier: string,
     *     harga: int,
     *     diskon_tipe: ?string,
     *     diskon_nilai: int,
     *     lokasi_view: string,
     *     aktif: bool
     * }
     */
    private function validasiDataTema(Request $request, ?Tema $tema = null): array
    {
        $daftarViewValid = array_keys(Tema::daftarLokasiViewTersedia());

        $tervalidasi = $request->validate([
            'nama_tema' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:120'],
            'kategori' => ['required', Rule::in(array_keys(Tema::KATEGORI_TERSEDIA))],
            'tier' => ['nullable', Rule::in(array_keys(Tema::TIER_TERSEDIA))],
            'harga' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'diskon_tipe' => ['nullable', Rule::in(['nominal', 'persen'])],
            'diskon_nilai' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'lokasi_view' => [
                'required',
                'string',
                'max:150',
                Rule::in($daftarViewValid),
            ],
            'gambar_pratinjau' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', BerkasUnggahanAman::gambar(5120)],
        ], [
            'lokasi_view.in' => 'Template Blade tema tidak valid atau tidak ditemukan di folder resources/views/tema/.',
        ]);

        $slugMentah = trim((string) ($tervalidasi['slug'] ?? ''));
        $slug = Str::slug($slugMentah !== '' ? $slugMentah : $tervalidasi['nama_tema']);
        if ($slug === '') {
            throw ValidationException::withMessages([
                'slug' => 'Slug tema tidak valid.',
            ]);
        }

        $duplikat = Tema::where('slug', $slug)
            ->when($tema !== null, static fn ($q) => $q->whereKeyNot($tema->id))
            ->exists();
        if ($duplikat) {
            throw ValidationException::withMessages([
                'slug' => "Slug tema {$slug} sudah terdaftar.",
            ]);
        }

        $tier = $tervalidasi['tier'] ?? ($tema?->tierKode() ?? 'basic');
        $harga = array_key_exists('harga', $tervalidasi) && $tervalidasi['harga'] !== null
            ? (int) $tervalidasi['harga']
            : ($tema ? $tema->hargaAsliNominal() : Tema::hargaBawaanTier($tier));

        $diskonTipe = $tervalidasi['diskon_tipe'] ?? null;
        $diskonNilai = (int) ($tervalidasi['diskon_nilai'] ?? 0);

        if ($diskonTipe === 'persen' && $diskonNilai > 100) {
            throw ValidationException::withMessages([
                'diskon_nilai' => 'Diskon persentase maksimal 100%.',
            ]);
        }

        if ($diskonTipe === null || $diskonNilai <= 0) {
            $diskonTipe = null;
            $diskonNilai = 0;
        }

        return [
            'nama_tema' => $tervalidasi['nama_tema'],
            'slug' => $slug,
            'kategori' => $tervalidasi['kategori'],
            'tier' => $tier,
            'harga' => $harga,
            'diskon_tipe' => $diskonTipe,
            'diskon_nilai' => $diskonNilai,
            'lokasi_view' => $tervalidasi['lokasi_view'],
            'aktif' => $request->boolean('aktif'),
        ];
    }

    public function terapkanDiskonMassal(Request $request): RedirectResponse
    {
        $tervalidasi = $request->validate([
            'target_kategori' => ['required', Rule::in(['semua', ...array_keys(Tema::KATEGORI_TERSEDIA)])],
            'diskon_tipe' => ['required', Rule::in(['nominal', 'persen'])],
            'diskon_nilai' => ['required', 'integer', 'min:1', 'max:100000000'],
        ], [
            'diskon_nilai.required' => 'Nilai diskon massal wajib diisi.',
            'diskon_nilai.min' => 'Nilai diskon minimal 1.',
        ]);

        if ($tervalidasi['diskon_tipe'] === 'persen' && (int) $tervalidasi['diskon_nilai'] > 100) {
            return back()
                ->withErrors(['diskon_nilai' => 'Diskon persentase maksimal 100%.'])
                ->withInput();
        }

        $query = Tema::query();
        if ($tervalidasi['target_kategori'] !== 'semua') {
            $query->where('kategori', $tervalidasi['target_kategori']);
        }

        $jumlahTerpengaruh = $query->update([
            'diskon_tipe' => $tervalidasi['diskon_tipe'],
            'diskon_nilai' => (int) $tervalidasi['diskon_nilai'],
        ]);
        Cache::forget(Tema::CACHE_AKTIF_KEY);

        $labelTarget = $tervalidasi['target_kategori'] === 'semua'
            ? 'semua tema katalog'
            : 'tema kategori '.(Tema::KATEGORI_TERSEDIA[$tervalidasi['target_kategori']] ?? $tervalidasi['target_kategori']);

        LogAktivitasAdmin::catat(
            'diskon_massal',
            'tema',
            "Menerapkan diskon massal ke {$jumlahTerpengaruh} {$labelTarget}",
            null,
            ['tipe' => $tervalidasi['diskon_tipe'], 'nilai' => (int) $tervalidasi['diskon_nilai']],
            $request->user()
        );

        return redirect()
            ->route('admin.tema.index')
            ->with('sukses', "Diskon berhasil diterapkan ke {$jumlahTerpengaruh} {$labelTarget}.");
    }

    public function resetDiskonMassal(Request $request): RedirectResponse
    {
        $tervalidasi = $request->validate([
            'target_kategori' => ['nullable', Rule::in(['semua', ...array_keys(Tema::KATEGORI_TERSEDIA)])],
        ]);
        $targetKategori = (string) ($tervalidasi['target_kategori'] ?? 'semua');

        $query = Tema::query();
        if (array_key_exists($targetKategori, Tema::KATEGORI_TERSEDIA)) {
            $query->where('kategori', $targetKategori);
        }

        $jumlah = $query->update([
            'diskon_tipe' => null,
            'diskon_nilai' => 0,
        ]);
        Cache::forget(Tema::CACHE_AKTIF_KEY);

        LogAktivitasAdmin::catat(
            'reset_diskon',
            'tema',
            "Mereset diskon katalog pada {$jumlah} tema ke harga normal",
            null,
            ['target_kategori' => $targetKategori],
            $request->user()
        );

        return redirect()
            ->route('admin.tema.index')
            ->with('sukses', "Diskon katalog pada {$jumlah} tema berhasil dikembalikan ke harga normal.");
    }

    public function destroy(Request $request, Tema $tema, PengolahGambarService $pengolahGambar): RedirectResponse
    {
        if ($tema->undangan()->exists()) {
            return back()->withErrors(['tema' => 'Tema tidak dapat dihapus karena masih digunakan oleh undangan client.']);
        }

        if ($tema->transaksi()->exists()) {
            return back()->withErrors(['tema' => 'Tema tidak dapat dihapus karena tercatat pada riwayat transaksi.']);
        }

        $namaTema = $tema->nama_tema;
        $temaId = $tema->id;
        $gambarPratinjau = $tema->gambar_pratinjau;

        $tema->delete();
        $pengolahGambar->hapusBerkasJikaAda($gambarPratinjau);

        LogAktivitasAdmin::catat(
            'hapus',
            'tema',
            "Menghapus tema \"{$namaTema}\" dari katalog",
            $temaId,
            null,
            $request->user()
        );

        return redirect()
            ->route('admin.tema.index')
            ->with('sukses', 'Tema berhasil dihapus dari katalog.');
    }
}

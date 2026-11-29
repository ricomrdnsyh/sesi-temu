<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitasAdmin;
use App\Models\Pengguna;
use App\Models\Transaksi;
use App\Services\PengolahGambarService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminPenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $pencarian = trim((string) $request->query('q', ''));
        $peran = (string) $request->query('peran', 'semua');

        $query = Pengguna::withCount('undangan')->latest();

        if (in_array($peran, ['admin', 'client'], true)) {
            $query->where('peran', $peran);
        }

        if ($pencarian !== '') {
            $query->where(function ($sub) use ($pencarian): void {
                $sub->where('nama', 'like', "%{$pencarian}%")
                    ->orWhere('email', 'like', "%{$pencarian}%")
                    ->orWhere('nomor_wa', 'like', "%{$pencarian}%");
            });
        }

        $daftarPengguna = $query->paginate(50)->withQueryString();

        $rekapPeran = DB::table('pengguna')
            ->select('peran', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('peran')
            ->pluck('jumlah', 'peran');

        $totalAdmin = (int) ($rekapPeran['admin'] ?? 0);
        $totalClient = (int) ($rekapPeran['client'] ?? 0);

        $editId = (int) $request->query('edit', 0);
        $penggunaEditAwal = $editId > 0 ? Pengguna::find($editId) : null;

        return view('admin.pengguna.index', [
            'daftarPengguna' => $daftarPengguna,
            'pencarian' => $pencarian,
            'peran' => $peran,
            'totalSemua' => $totalAdmin + $totalClient,
            'totalAdmin' => $totalAdmin,
            'totalClient' => $totalClient,
            'penggunaEditAwal' => $penggunaEditAwal,
        ]);
    }

    public function create(): View
    {
        return view('admin.pengguna.form', [
            'pengguna' => new Pengguna(['peran' => 'client']),
            'modeEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->has('email')) {
            $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);
        }

        $tervalidasi = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:pengguna,email'],
            'nomor_wa' => ['nullable', 'string', 'max:20'],
            'peran' => ['required', Rule::in(['admin', 'client'])],
            'kata_sandi' => ['required', 'string', 'min:8'],
        ], [
            'nama.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar pada akun lain.',
            'peran.required' => 'Silakan pilih peran pengguna.',
            'kata_sandi.required' => 'Kata sandi wajib diisi saat membuat akun baru.',
            'kata_sandi.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $pengguna = Pengguna::create([
            'nama' => trim($tervalidasi['nama']),
            'email' => $tervalidasi['email'],
            'nomor_wa' => Pengguna::normalisasiNomorWa($tervalidasi['nomor_wa'] ?? null),
            'peran' => $tervalidasi['peran'],
            'kata_sandi' => $tervalidasi['kata_sandi'],
        ]);

        LogAktivitasAdmin::catat(
            'buat',
            'pengguna',
            "Menambahkan akun {$pengguna->peran} \"{$pengguna->nama}\" ({$pengguna->email})",
            $pengguna->id,
            null,
            $request->user()
        );

        return redirect()
            ->route('admin.pengguna.index')
            ->with('sukses', "Akun {$pengguna->peran} \"{$pengguna->nama}\" berhasil ditambahkan.");
    }

    public function show(Pengguna $pengguna): View
    {
        $pengguna->load([
            'undangan' => static fn ($query) => $query->with('tema:id,nama_tema')->latest(),
            'transaksi' => static fn ($query) => $query->with(['undangan:id,slug', 'tema:id,nama_tema', 'promo:id,kode']),
        ]);

        return view('admin.pengguna.show', [
            'pengguna' => $pengguna,
        ]);
    }

    public function edit(Pengguna $pengguna): View
    {
        return view('admin.pengguna.form', [
            'pengguna' => $pengguna,
            'modeEdit' => true,
        ]);
    }

    public function update(Request $request, Pengguna $pengguna): RedirectResponse
    {
        if ($request->has('email')) {
            $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);
        }

        $tervalidasi = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('pengguna', 'email')->ignore($pengguna->id)],
            'nomor_wa' => ['nullable', 'string', 'max:20'],
            'peran' => ['required', Rule::in(['admin', 'client'])],
            'kata_sandi' => ['nullable', 'string', 'min:8'],
        ], [
            'nama.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah digunakan akun lain.',
            'kata_sandi.min' => 'Kata sandi baru minimal 8 karakter.',
        ]);

        if ($request->user()->id === $pengguna->id && $tervalidasi['peran'] !== 'admin') {
            return back()
                ->withErrors(['peran' => 'Anda tidak dapat menurunkan peran akun yang sedang digunakan.'])
                ->withInput();
        }

        $dataUpdate = [
            'nama' => trim($tervalidasi['nama']),
            'email' => $tervalidasi['email'],
            'nomor_wa' => Pengguna::normalisasiNomorWa($tervalidasi['nomor_wa'] ?? null),
            'peran' => $tervalidasi['peran'],
        ];

        if ($request->filled('kata_sandi')) {
            $dataUpdate['kata_sandi'] = (string) $tervalidasi['kata_sandi'];
        }

        $gagalTurunAdmin = false;
        DB::transaction(static function () use ($pengguna, $dataUpdate, &$gagalTurunAdmin): void {
            /** @var Pengguna $terkunci */
            $terkunci = Pengguna::lockForUpdate()->findOrFail($pengguna->id);

            if (
                $terkunci->peran === 'admin'
                && $dataUpdate['peran'] !== 'admin'
                && Pengguna::where('peran', 'admin')->lockForUpdate()->count() <= 1
            ) {
                $gagalTurunAdmin = true;

                return;
            }

            $terkunci->update($dataUpdate);
        });

        if ($gagalTurunAdmin) {
            return back()
                ->withErrors(['peran' => 'Platform minimal harus memiliki 1 akun Admin aktif.'])
                ->withInput();
        }

        $pengguna->refresh();
        $pesanSandi = $request->filled('kata_sandi') ? ' beserta kata sandi baru' : '';

        LogAktivitasAdmin::catat(
            'ubah',
            'pengguna',
            "Memperbarui data akun \"{$pengguna->nama}\" ({$pengguna->email}){$pesanSandi}",
            $pengguna->id,
            null,
            $request->user()
        );

        return redirect()
            ->route('admin.pengguna.index')
            ->with('sukses', "Data {$pengguna->nama} berhasil diperbarui{$pesanSandi}.");
    }

    public function destroy(
        Request $request,
        Pengguna $pengguna,
        PengolahGambarService $pengolahGambar
    ): RedirectResponse {
        if ($request->user()->id === $pengguna->id) {
            return back()->withErrors(['pengguna' => 'Anda tidak dapat menghapus akun Anda sendiri yang sedang login.']);
        }

        if ($pengguna->transaksi()->where('status', 'lunas')->exists()) {
            return back()->withErrors(['pengguna' => 'Akun ini memiliki riwayat transaksi berstatus Lunas dan tidak dapat dihapus demi integritas keuangan.']);
        }

        $daftarAset = [];
        $buktiLepas = [];
        $galatHapus = null;
        $nama = $pengguna->nama;
        $email = $pengguna->email;
        $penggunaId = $pengguna->id;

        DB::transaction(static function () use ($pengguna, $pengolahGambar, &$daftarAset, &$buktiLepas, &$galatHapus): void {
            /** @var Pengguna|null $terkunci */
            $terkunci = Pengguna::with(['undangan.daftarGaleri', 'undangan.transaksi', 'transaksi'])
                ->lockForUpdate()
                ->find($pengguna->id);

            if ($terkunci === null) {
                return;
            }

            if ($terkunci->peran === 'admin' && Pengguna::where('peran', 'admin')->lockForUpdate()->count() <= 1) {
                $galatHapus = 'Tidak dapat menghapus satu-satunya akun Admin yang tersisa.';

                return;
            }

            if ($terkunci->transaksi->contains(static fn ($trx): bool => $trx->status === 'lunas')) {
                $galatHapus = 'Akun ini memiliki riwayat transaksi berstatus Lunas dan tidak dapat dihapus demi integritas keuangan.';

                return;
            }

            foreach ($terkunci->undangan as $undangan) {
                $daftarAset[] = $pengolahGambar->kumpulkanJalurAsetUndangan($undangan);
            }
            foreach ($terkunci->transaksi as $trx) {
                if (is_string($trx->bukti_pembayaran) && $trx->bukti_pembayaran !== '') {
                    $buktiLepas[] = $trx->bukti_pembayaran;
                }
            }

            $terkunci->delete();
        });

        if ($galatHapus !== null) {
            return back()->withErrors(['pengguna' => $galatHapus]);
        }

        Cache::forget(Transaksi::CACHE_ANTREAN_KEY);

        foreach ($daftarAset as $aset) {
            $pengolahGambar->hapusKumpulanAsetUndangan($aset);
        }
        foreach (array_unique($buktiLepas) as $jalurBukti) {
            $pengolahGambar->hapusBerkasJikaAda($jalurBukti);
        }

        LogAktivitasAdmin::catat(
            'hapus',
            'pengguna',
            "Menghapus akun \"{$nama}\" ({$email})",
            $penggunaId,
            null,
            $request->user()
        );

        return back()->with('sukses', "Akun \"{$nama}\" berhasil dihapus.");
    }

    public function impersonate(Request $request, Pengguna $pengguna): RedirectResponse
    {
        if ($pengguna->peran !== 'client') {
            return back()->with('error', 'Hanya akun client yang dapat dimasuki sebagai impersonate.');
        }

        $admin = $request->user();

        LogAktivitasAdmin::catat(
            'impersonate',
            'pengguna',
            "Masuk sebagai client \"{$pengguna->nama}\" ({$pengguna->email})",
            $pengguna->id,
            null,
            $admin
        );

        Auth::login($pengguna);
        $request->session()->regenerate();
        $request->session()->put('admin_impersonator_id', $admin->id);

        return redirect()
            ->route('dashboard.index')
            ->with('sukses', "Anda sekarang melihat dashboard sebagai {$pengguna->nama}.");
    }

    public function kembaliKeAdmin(Request $request): RedirectResponse
    {
        $clientAktif = $request->user();
        $adminId = (int) $request->session()->get('admin_impersonator_id', 0);
        $admin = $adminId > 0
            ? Pengguna::where('id', $adminId)->where('peran', 'admin')->first()
            : null;

        if (! $admin) {
            $request->session()->forget('admin_impersonator_id');
            abort(403, 'Sesi impersonate administrator tidak valid.');
        }

        $request->session()->forget('admin_impersonator_id');

        Auth::login($admin);
        $request->session()->regenerate();

        LogAktivitasAdmin::catat(
            'kembali_admin',
            'pengguna',
            'Kembali ke sesi Administrator dari impersonate '.($clientAktif?->email ?? '-'),
            $clientAktif?->id,
            null,
            $admin
        );

        return redirect()
            ->route('admin.pengguna.index')
            ->with('sukses', 'Kembali ke sesi Administrator.');
    }
}

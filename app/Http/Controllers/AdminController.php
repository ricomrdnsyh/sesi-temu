<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitasAdmin;
use App\Models\Pengguna;
use App\Models\Tema;
use App\Models\Transaksi;
use App\Models\Undangan;
use App\Services\PengolahGambarService;
use App\Support\PengaturanSesiTemu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function ringkasan(): View
    {
        $sekarang = now();
        $sekarangSql = $sekarang->format('Y-m-d H:i:s');
        $awalBulanSql = $sekarang->copy()->startOfMonth()->format('Y-m-d H:i:s');
        $akhirBulanSql = $sekarang->copy()->endOfMonth()->format('Y-m-d H:i:s');

        $totalClient = Pengguna::where('peran', 'client')->count();

        $ringkasUndangan = DB::table('undangan')
            ->selectRaw(
                'SUM(CASE WHEN status_publikasi = 1 AND (berlaku_sampai IS NULL OR berlaku_sampai >= ?) THEN 1 ELSE 0 END) as total_aktif, '
                .'SUM(CASE WHEN status_publikasi = 0 AND (berlaku_sampai IS NULL OR berlaku_sampai >= ?) THEN 1 ELSE 0 END) as total_draft, '
                .'SUM(CASE WHEN berlaku_sampai IS NOT NULL AND berlaku_sampai < ? THEN 1 ELSE 0 END) as total_kedaluwarsa',
                [$sekarangSql, $sekarangSql, $sekarangSql]
            )
            ->first();

        $ringkasTransaksi = DB::table('transaksi')
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN status = ? AND created_at BETWEEN ? AND ? THEN total_bayar ELSE 0 END), 0) as omzet_bulan_ini, '
                .'SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as jumlah_menunggu',
                ['lunas', $awalBulanSql, $akhirBulanSql, 'menunggu_verifikasi']
            )
            ->first();

        $antreanVerifikasi = Transaksi::with([
            'undangan:id,slug,nama_panggilan_pria,nama_panggilan_wanita',
            'pengguna:id,nama,email',
            'tema:id,nama_tema',
        ])
            ->where('status', 'menunggu_verifikasi')
            ->latest()
            ->limit(5)
            ->get();

        $aktivitasTerbaru = LogAktivitasAdmin::with('admin:id,nama')
            ->latest('created_at')
            ->latest('id')
            ->limit(6)
            ->get();

        $undanganTerbaru = Undangan::with(['pengguna:id,nama,email', 'tema:id,nama_tema'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.ringkasan', [
            'totalClient' => $totalClient,
            'totalUndanganAktif' => (int) ($ringkasUndangan->total_aktif ?? 0),
            'totalDraft' => (int) ($ringkasUndangan->total_draft ?? 0),
            'totalKedaluwarsa' => (int) ($ringkasUndangan->total_kedaluwarsa ?? 0),
            'omzetBulanIni' => (int) ($ringkasTransaksi->omzet_bulan_ini ?? 0),
            'jumlahMenungguVerifikasi' => (int) ($ringkasTransaksi->jumlah_menunggu ?? 0),
            'antreanVerifikasi' => $antreanVerifikasi,
            'aktivitasTerbaru' => $aktivitasTerbaru,
            'undanganTerbaru' => $undanganTerbaru,
        ]);
    }

    public function daftarUndangan(Request $request): View
    {
        $pencarian = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'semua');

        $query = Undangan::with(['pengguna:id,nama,email,nomor_wa', 'tema:id,nama_tema,kategori,tier,harga,diskon_tipe,diskon_nilai'])
            ->latest();

        if ($pencarian !== '') {
            $query->where(function ($sub) use ($pencarian): void {
                $sub->where('slug', 'like', "%{$pencarian}%")
                    ->orWhere('nama_panggilan_pria', 'like', "%{$pencarian}%")
                    ->orWhere('nama_panggilan_wanita', 'like', "%{$pencarian}%")
                    ->orWhereHas('pengguna', function ($penggunaQuery) use ($pencarian): void {
                        $penggunaQuery->where('nama', 'like', "%{$pencarian}%")
                            ->orWhere('email', 'like', "%{$pencarian}%");
                    });
            });
        }

        if ($status === 'draft') {
            $query->draftMurni();
        } elseif ($status === 'aktif') {
            $query->aktifPublik();
        } elseif ($status === 'kedaluwarsa') {
            $query->kedaluwarsa();
        }

        $daftarUndangan = $query->paginate(50)->withQueryString();
        $daftarClient = Pengguna::where('peran', 'client')->orderBy('nama')->limit(500)->get(['id', 'nama', 'email']);
        $daftarTema = Tema::daftarAktifTercache();

        return view('admin.undangan.index', [
            'daftarUndangan' => $daftarUndangan,
            'daftarClient' => $daftarClient,
            'daftarTema' => $daftarTema,
            'pencarian' => $pencarian,
            'status' => $status,
        ]);
    }

    public function simpanUndangan(Request $request): RedirectResponse
    {
        $tervalidasi = $request->validate([
            'pengguna_id' => ['required', 'integer', Rule::exists('pengguna', 'id')->where('peran', 'client')],
            'tema_id' => ['required', 'integer', Rule::exists('tema', 'id')->where('aktif', true)],
            'slug' => ['required', 'string', 'max:100'],
            'nama_panggilan_pria' => ['required', 'string', 'max:80'],
            'nama_lengkap_pria' => ['required', 'string', 'max:150'],
            'nama_panggilan_wanita' => ['required', 'string', 'max:80'],
            'nama_lengkap_wanita' => ['required', 'string', 'max:150'],
        ], [
            'pengguna_id.required' => 'Client pemilik undangan wajib dipilih.',
            'pengguna_id.exists' => 'Akun client tidak ditemukan atau bukan akun client.',
            'tema_id.required' => 'Tema undangan wajib dipilih.',
            'tema_id.exists' => 'Tema tidak valid atau sedang tidak aktif.',
            'slug.required' => 'Slug link undangan wajib diisi.',
        ]);

        $slug = Str::slug($tervalidasi['slug']);

        if ($slug === '' || Undangan::adalahSlugTercadang($slug)) {
            return back()->withErrors(['slug' => 'Nama link tidak valid atau merupakan kata yang dicadangkan sistem.'])->withInput();
        }

        if (Undangan::where('slug', $slug)->exists()) {
            return back()->withErrors(['slug' => "Link sesitemu.id/{$slug} sudah dipakai. Gunakan nama link lain."])->withInput();
        }

        $client = Pengguna::findOrFail((int) $tervalidasi['pengguna_id']);
        $temaDipilih = Tema::findOrFail((int) $tervalidasi['tema_id']);

        $undangan = Undangan::create([
            'pengguna_id' => $client->id,
            'tema_id' => $temaDipilih->id,
            'slug' => $slug,
            'nama_panggilan_pria' => $tervalidasi['nama_panggilan_pria'],
            'nama_lengkap_pria' => $tervalidasi['nama_lengkap_pria'],
            'nama_panggilan_wanita' => $tervalidasi['nama_panggilan_wanita'],
            'nama_lengkap_wanita' => $tervalidasi['nama_lengkap_wanita'],
            'musik_latar' => Tema::musikBawaanUntukSlug($temaDipilih->slug),
            'pengaturan' => Undangan::pengaturanBawaan(),
            'status_publikasi' => false,
        ]);

        LogAktivitasAdmin::catat(
            'buat',
            'undangan',
            "Membuatkan draft undangan sesitemu.id/{$undangan->slug} untuk client {$client->nama}",
            $undangan->id,
            ['client_id' => $client->id, 'tema_id' => $temaDipilih->id],
            $request->user()
        );

        return redirect()
            ->route('dashboard.undangan.kelola', $undangan)
            ->with('sukses', "Draft undangan untuk {$client->nama} berhasil dibuat! Silakan lengkapi isian undangan.");
    }

    public function aktifkanUndangan(Request $request, Undangan $undangan): RedirectResponse
    {
        $durasiBulan = PengaturanSesiTemu::masaAktifBulan();
        $batasBaru = now()->addMonths($durasiBulan);
        $berlakuSampai = ($undangan->berlaku_sampai !== null && $undangan->berlaku_sampai->greaterThan($batasBaru))
            ? $undangan->berlaku_sampai
            : $batasBaru;

        $undangan->update([
            'status_publikasi' => true,
            'berlaku_sampai' => $berlakuSampai,
        ]);

        LogAktivitasAdmin::catat(
            'aktifkan',
            'undangan',
            "Mengaktifkan undangan sesitemu.id/{$undangan->slug} selama {$durasiBulan} bulan",
            $undangan->id,
            null,
            $request->user()
        );

        return back()->with('sukses', "Undangan sesitemu.id/{$undangan->slug} berhasil diaktifkan selama {$durasiBulan} bulan.");
    }

    public function perpanjangUndangan(Request $request, Undangan $undangan): RedirectResponse
    {
        $durasiBawaan = PengaturanSesiTemu::masaAktifBulan();
        $tervalidasi = $request->validate([
            'tambahan_bulan' => ['nullable', 'integer', 'min:1', 'max:36'],
        ]);

        $tambahanBulan = (int) ($tervalidasi['tambahan_bulan'] ?? $durasiBawaan);
        $basisTanggal = ($undangan->berlaku_sampai && $undangan->berlaku_sampai->isFuture())
            ? $undangan->berlaku_sampai->copy()
            : now();

        $masaBaru = $basisTanggal->addMonths($tambahanBulan);

        $undangan->update([
            'status_publikasi' => true,
            'berlaku_sampai' => $masaBaru,
        ]);

        LogAktivitasAdmin::catat(
            'perpanjang',
            'undangan',
            "Memperpanjang undangan sesitemu.id/{$undangan->slug} (+{$tambahanBulan} bulan, berlaku s.d. {$masaBaru->translatedFormat('d M Y')})",
            $undangan->id,
            ['tambahan_bulan' => $tambahanBulan],
            $request->user()
        );

        return back()->with('sukses', "Masa aktif sesitemu.id/{$undangan->slug} diperpanjang +{$tambahanBulan} bulan (s.d. {$masaBaru->translatedFormat('d M Y')}).");
    }

    public function nonaktifkanUndangan(Request $request, Undangan $undangan): RedirectResponse
    {
        $undangan->update([
            'status_publikasi' => false,
        ]);

        LogAktivitasAdmin::catat(
            'nonaktifkan',
            'undangan',
            "Menonaktifkan undangan sesitemu.id/{$undangan->slug} kembali ke mode Draft",
            $undangan->id,
            null,
            $request->user()
        );

        return back()->with('sukses', "Undangan sesitemu.id/{$undangan->slug} dikembalikan ke mode Draft.");
    }

    public function hapusUndangan(Request $request, Undangan $undangan, PengolahGambarService $pengolahGambar): RedirectResponse
    {
        $hasil = DB::transaction(static function () use ($undangan, $pengolahGambar): ?array {
            /** @var Undangan|null $terkunci */
            $terkunci = Undangan::whereKey($undangan->id)->lockForUpdate()->first();
            if ($terkunci === null) {
                return null;
            }

            if ($terkunci->transaksi()->where('status', 'lunas')->lockForUpdate()->exists()) {
                return ['ditolak' => true, 'slug' => $terkunci->slug];
            }

            $terkunci->load(['daftarGaleri', 'transaksi']);
            $info = [
                'ditolak' => false,
                'id' => $terkunci->id,
                'slug' => $terkunci->slug,
                'pasangan' => trim($terkunci->nama_panggilan_pria.' & '.$terkunci->nama_panggilan_wanita),
                'aset' => $pengolahGambar->kumpulkanJalurAsetUndangan($terkunci),
            ];

            $terkunci->delete();

            return $info;
        });

        if ($hasil === null) {
            return back()->with('error', 'Undangan tidak ditemukan atau sudah dihapus.');
        }

        if (! empty($hasil['ditolak'])) {
            return back()->with('error', "Undangan sesitemu.id/{$hasil['slug']} memiliki transaksi berstatus Lunas dan tidak dapat dihapus demi menjaga riwayat keuangan.");
        }

        Cache::forget(Transaksi::CACHE_ANTREAN_KEY);
        $pengolahGambar->hapusKumpulanAsetUndangan($hasil['aset']);

        LogAktivitasAdmin::catat(
            'hapus',
            'undangan',
            "Menghapus undangan {$hasil['pasangan']} (sesitemu.id/{$hasil['slug']}) beserta aset terlampir",
            $hasil['id'],
            null,
            $request->user()
        );

        return back()->with('sukses', "Undangan sesitemu.id/{$hasil['slug']} berhasil dihapus permanen.");
    }

    public function bersihkanKedaluwarsa(Request $request): RedirectResponse
    {
        Artisan::call('undangan:bersihkan-kedaluwarsa');
        $pesan = trim(Artisan::output()) ?: 'Pembersihan storage kedaluwarsa selesai dijalankan.';

        LogAktivitasAdmin::catat(
            'bersihkan',
            'undangan',
            $pesan,
            null,
            null,
            $request->user()
        );

        return back()->with('sukses', $pesan);
    }

    public function resetSandiPengguna(Request $request, Pengguna $pengguna): RedirectResponse
    {
        $tervalidasi = $request->validate([
            'kata_sandi_baru' => ['required', 'string', 'min:8'],
        ], [
            'kata_sandi_baru.required' => 'Kata sandi baru wajib diisi.',
            'kata_sandi_baru.min' => 'Kata sandi baru minimal 8 karakter.',
        ]);

        $pengguna->update([
            'kata_sandi' => $tervalidasi['kata_sandi_baru'],
        ]);

        LogAktivitasAdmin::catat(
            'ganti_sandi',
            'pengguna',
            "Mereset kata sandi akun \"{$pengguna->nama}\" ({$pengguna->email})",
            $pengguna->id,
            null,
            $request->user()
        );

        return back()->with('sukses', "Kata sandi untuk {$pengguna->nama} ({$pengguna->email}) berhasil direset.");
    }
}

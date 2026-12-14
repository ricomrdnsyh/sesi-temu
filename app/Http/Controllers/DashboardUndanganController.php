<?php

namespace App\Http\Controllers;

use App\Models\AcaraUndangan;
use App\Models\AmplopDigital;
use App\Models\BukuTamu;
use App\Models\GaleriUndangan;
use App\Models\KategoriTamu;
use App\Models\Pengguna;
use App\Models\TamuUndangan;
use App\Models\Tema;
use App\Models\Testimoni;
use App\Models\Transaksi;
use App\Models\Undangan;
use App\Rules\BerkasUnggahanAman;
use App\Services\ImporTamuService;
use App\Services\LayananTransaksiService;
use App\Services\PengolahGambarService;
use App\Services\SanitasiPengaturanUndangan;
use App\Support\EksporSpreadsheetTamu;
use App\Support\GayaKartuBank;
use App\Support\MediaPublik;
use App\Support\PengaturanSesiTemu;
use DomainException;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class DashboardUndanganController extends Controller
{
    public const BATAS_TAMU_INLINE = 250;

    public function __construct(
        private readonly SanitasiPengaturanUndangan $sanitasi,
        private readonly ImporTamuService $imporTamu,
    ) {}

    public function index(Request $request): View
    {
        $daftarUndangan = $request->user()
            ->undangan()
            ->with([
                'tema',
                'daftarAcara',
                'daftarGaleri',
                'daftarAmplop',
                'transaksi.tema',
                'transaksi.promo',
            ])
            ->withCount([
                'daftarTamu',
                'daftarTamu as tamu_dibuka_count' => static fn($q) => $q->whereNotNull('dibuka_pada'),
                'bukuTamu',
                'bukuTamu as buku_tamu_hadir_count' => static fn($q) => $q->where('status_kehadiran', 'hadir'),
                'daftarAcara',
            ])
            ->latest()
            ->paginate(24)
            ->withQueryString();

        $daftarTema = Tema::daftarAktifTercache();

        $koleksiHalaman = $daftarUndangan->getCollection();
        if ($daftarUndangan->hasPages()) {
            $sekarangSql = now()->format('Y-m-d H:i:s');
            $penggunaId = (int) $request->user()->id;

            $statUndangan = DB::table('undangan')
                ->where('pengguna_id', $penggunaId)
                ->selectRaw(
                    'SUM(CASE WHEN berlaku_sampai IS NOT NULL AND berlaku_sampai < ? THEN 1 ELSE 0 END) as jumlah_kedaluwarsa, '
                        . 'SUM(CASE WHEN status_publikasi = 1 AND (berlaku_sampai IS NULL OR berlaku_sampai >= ?) THEN 1 ELSE 0 END) as jumlah_aktif, '
                        . 'SUM(CASE WHEN status_publikasi = 0 AND (berlaku_sampai IS NULL OR berlaku_sampai >= ?) THEN 1 ELSE 0 END) as jumlah_draft',
                    [$sekarangSql, $sekarangSql, $sekarangSql]
                )
                ->first();

            $statTamu = DB::table('tamu_undangan')
                ->join('undangan', 'undangan.id', '=', 'tamu_undangan.undangan_id')
                ->where('undangan.pengguna_id', $penggunaId)
                ->selectRaw(
                    'COUNT(*) as total_tamu, '
                        . 'SUM(CASE WHEN tamu_undangan.dibuka_pada IS NOT NULL THEN 1 ELSE 0 END) as tamu_dibuka'
                )
                ->first();

            $statUcapan = DB::table('buku_tamu')
                ->join('undangan', 'undangan.id', '=', 'buku_tamu.undangan_id')
                ->where('undangan.pengguna_id', $penggunaId)
                ->selectRaw(
                    'COUNT(*) as total_ucapan, '
                        . 'SUM(CASE WHEN buku_tamu.status_kehadiran = ? THEN 1 ELSE 0 END) as tamu_hadir',
                    ['hadir']
                )
                ->first();

            $ringkasanDashboard = [
                'jumlah_semua' => $daftarUndangan->total(),
                'jumlah_aktif' => (int) ($statUndangan->jumlah_aktif ?? 0),
                'jumlah_draft' => (int) ($statUndangan->jumlah_draft ?? 0),
                'jumlah_kedaluwarsa' => (int) ($statUndangan->jumlah_kedaluwarsa ?? 0),
                'total_daftar_tamu' => (int) ($statTamu->total_tamu ?? 0),
                'total_tamu_dibuka' => (int) ($statTamu->tamu_dibuka ?? 0),
                'total_tamu_hadir' => (int) ($statUcapan->tamu_hadir ?? 0),
                'total_ucapan' => (int) ($statUcapan->total_ucapan ?? 0),
            ];
        } else {
            $ringkasanDashboard = [
                'jumlah_semua' => $daftarUndangan->total(),
                'jumlah_aktif' => $koleksiHalaman->filter(static fn(Undangan $u): bool => $u->sudahAktifPublik())->count(),
                'jumlah_draft' => $koleksiHalaman->filter(static fn(Undangan $u): bool => ! $u->status_publikasi && ! $u->sudahKedaluwarsa())->count(),
                'jumlah_kedaluwarsa' => $koleksiHalaman->filter(static fn(Undangan $u): bool => $u->sudahKedaluwarsa())->count(),
                'total_daftar_tamu' => (int) $koleksiHalaman->sum('daftar_tamu_count'),
                'total_tamu_dibuka' => (int) $koleksiHalaman->sum('tamu_dibuka_count'),
                'total_tamu_hadir' => (int) $koleksiHalaman->sum('buku_tamu_hadir_count'),
                'total_ucapan' => (int) $koleksiHalaman->sum('buku_tamu_count'),
            ];
        }

        return view('dashboard.undangan', [
            'daftarUndangan' => $daftarUndangan,
            'daftarTema' => $daftarTema,
            'ringkasanDashboard' => $ringkasanDashboard,
            'infoRekening' => PengaturanSesiTemu::infoRekening(),
            'biayaTerimaBeres' => PengaturanSesiTemu::biayaTerimaBeres(),
            'durasiAktifBulan' => PengaturanSesiTemu::masaAktifBulan(),
        ]);
    }

    public function daftarUndangan(Request $request): RedirectResponse
    {
        return redirect()->route('dashboard.index', $request->query());
    }

    public function tamu(Request $request): RedirectResponse
    {
        return $this->arahkanKeRuangTamuAtauRsvp($request, 'tamu');
    }

    public function rsvp(Request $request): RedirectResponse
    {
        return $this->arahkanKeRuangTamuAtauRsvp($request, 'rsvp');
    }

    private function arahkanKeRuangTamuAtauRsvp(Request $request, string $tujuanDefault): RedirectResponse
    {
        $pengguna = $request->user();
        $tujuan = $request->query('subtab') === 'rsvp' ? 'rsvp' : $tujuanDefault;
        $namaRute = $tujuan === 'rsvp' ? 'dashboard.undangan.rsvp' : 'dashboard.undangan.tamu';

        $undanganDipilihId = (int) $request->query('undangan', 0);
        if ($undanganDipilihId > 0) {
            $undangan = Undangan::findOrFail($undanganDipilihId);
            Gate::authorize('kelola', $undangan);

            if ($terkunci = $this->responsJikaTamuRsvpTerkunci($request, $undangan)) {
                return $terkunci;
            }

            return redirect()->route($namaRute, $undangan);
        }

        $target = $pengguna->undangan()->aktifPublik()->latest()->first()
            ?? $pengguna->undangan()->latest()->first();

        if (! $target) {
            return redirect()
                ->route('dashboard.index')
                ->with('peringatan', 'Buat draft undangan terlebih dahulu untuk mulai mengelola Tamu & RSVP.');
        }

        if ($terkunci = $this->responsJikaTamuRsvpTerkunci($request, $target)) {
            return $terkunci;
        }

        return redirect()->route($namaRute, $target);
    }

    public function tamuUndangan(Request $request, Undangan $undangan): View|RedirectResponse
    {
        Gate::authorize('kelola', $undangan);

        if ($terkunci = $this->responsJikaTamuRsvpTerkunci($request, $undangan)) {
            return $terkunci;
        }

        $subtab = (string) ($request->session()->get('subtab_tamu') ?: $request->query('subtab', 'tamu'));
        if ($subtab === 'rsvp') {
            return redirect()->route('dashboard.undangan.rsvp', $undangan);
        }

        $undangan->pastikanKategoriTamuBawaan();
        $undangan->load(['tema', 'daftarKategoriTamu', 'transaksi'])->loadCount(['bukuTamu', 'daftarTamu']);

        [$statServer, $hitungPerKategori] = $this->hitungStatistikTamu($undangan);
        $modeServerPaginasi = $statServer['total'] > self::BATAS_TAMU_INLINE;

        // Untuk undangan berskala besar (>250 tamu), kirim 50 data awal lalu lanjutkan via AJAX paginasi
        $daftarTamuAwal = $undangan->daftarTamu()
            ->with('kategori')
            ->when($modeServerPaginasi, static fn($q) => $q->limit(50))
            ->get();

        $undangan->setRelation('daftarTamu', $daftarTamuAwal);

        return view('dashboard.tamu', [
            'undangan' => $undangan,
            'statServer' => $statServer,
            'hitungPerKategori' => $hitungPerKategori,
            'modeServerPaginasi' => $modeServerPaginasi,
            'urlDataTamu' => route('dashboard.tamu.data', $undangan, false),
        ]);
    }

    /**
     * Endpoint JSON terpaginasi untuk pencarian, filter, dan sorting ribuan data tamu secara server-side.
     */
    public function dataTamu(Request $request, Undangan $undangan): JsonResponse
    {
        Gate::authorize('kelola', $undangan);

        if ($terkunci = $this->responsJikaTamuRsvpTerkunci($request, $undangan, true)) {
            return $terkunci;
        }

        $pencarian = trim((string) $request->query('q', ''));
        $filter = (string) $request->query('filter', 'semua');
        $kategori = (string) $request->query('kategori', 'semua');
        $urutan = (string) $request->query('urutan', 'terbaru');
        $perHalaman = min(100, max(10, (int) $request->query('per_page', 50)));
        $halaman = max(1, (int) $request->query('page', 1));

        $query = TamuUndangan::where('undangan_id', $undangan->id);

        if ($pencarian !== '') {
            $digitCari = preg_replace('/[^0-9]/', '', $pencarian) ?: '';
            $waAlternatif = $digitCari !== '' && str_starts_with($digitCari, '0')
                ? '62' . substr($digitCari, 1)
                : null;

            $query->where(static function ($sub) use ($pencarian, $waAlternatif): void {
                $sub->where('nama_tamu', 'like', "%{$pencarian}%")
                    ->orWhere('nomor_wa', 'like', "%{$pencarian}%")
                    ->orWhereHas('kategori', static function ($q) use ($pencarian): void {
                        $q->where('nama', 'like', "%{$pencarian}%");
                    });

                if ($waAlternatif !== null && strlen($waAlternatif) >= 4) {
                    $sub->orWhere('nomor_wa', 'like', "%{$waAlternatif}%");
                }
            });
        }

        match ($filter) {
            'belum_dikirim' => $query->whereNull('dikirim_pada'),
            'sudah_dikirim' => $query->whereNotNull('dikirim_pada'),
            'sudah_dibuka' => $query->whereNotNull('dibuka_pada'),
            'belum_dibuka' => $query->whereNull('dibuka_pada'),
            'ada_wa' => $query->whereNotNull('nomor_wa')->where('nomor_wa', '!=', ''),
            'tanpa_wa' => $query->where(static fn($q) => $q->whereNull('nomor_wa')->orWhere('nomor_wa', '')),
            default => null,
        };

        if ($kategori === 'tanpa') {
            $query->whereNull('kategori_tamu_id');
        } elseif ($kategori !== 'semua' && ctype_digit($kategori)) {
            $query->where('kategori_tamu_id', (int) $kategori);
        }

        match ($urutan) {
            'nama_az', 'nama_asc' => $query->orderBy('nama_tamu')->orderBy('id'),
            'nama_za', 'nama_desc' => $query->orderByDesc('nama_tamu')->orderByDesc('id'),
            'sering_dibuka' => $query->orderByDesc('jumlah_dibuka')->orderByDesc('id'),
            default => $query->latest()->orderByDesc('id'),
        };

        $paginasi = $query->paginate($perHalaman, ['*'], 'page', $halaman);

        $items = $paginasi->getCollection()->map(static function (TamuUndangan $tamu) use ($undangan): array {
            return [
                'id' => (int) $tamu->id,
                'kode_tamu' => (string) $tamu->kode_tamu,
                'nama_tamu' => (string) $tamu->nama_tamu,
                'nomor_wa' => $tamu->nomor_wa,
                'kategori_tamu_id' => $tamu->kategori_tamu_id !== null ? (int) $tamu->kategori_tamu_id : null,
                'sudah_dikirim' => $tamu->sudahDikirim(),
                'dikirim_pada_label' => $tamu->dikirim_pada
                    ? $tamu->dikirim_pada->locale('id')->translatedFormat('d M, H:i')
                    : null,
                'sudah_dibuka' => $tamu->sudahDibuka(),
                'dibuka_pada_label' => $tamu->dibuka_pada
                    ? $tamu->dibuka_pada->locale('id')->translatedFormat('d M, H:i')
                    : null,
                'terakhir_dibuka_label' => $tamu->terakhir_dibuka_pada
                    ? $tamu->terakhir_dibuka_pada->locale('id')->translatedFormat('d M, H:i')
                    : null,
                'jumlah_dibuka' => (int) $tamu->jumlah_dibuka,
                'url_status_kirim' => route('dashboard.tamu.status-kirim', [$undangan, $tamu]),
                'url_perbarui' => route('dashboard.tamu.perbarui', [$undangan, $tamu]),
                'url_hapus' => route('dashboard.tamu.hapus', [$undangan, $tamu]),
                'tersalin' => false,
                'sedang_proses_kirim' => false,
            ];
        })->values()->all();

        [$statServer, $hitungPerKategori] = $this->hitungStatistikTamu($undangan);

        return response()->json([
            'ok' => true,
            'items' => $items,
            'meta' => [
                'page' => $paginasi->currentPage(),
                'last_page' => $paginasi->lastPage(),
                'per_page' => $paginasi->perPage(),
                'total' => $paginasi->total(),
                'from' => $paginasi->firstItem() ?? 0,
                'to' => $paginasi->lastItem() ?? 0,
            ],
            'stat' => $statServer,
            'hitungPerKategori' => $hitungPerKategori,
        ]);
    }

    /**
     * @return array{
     *     0: array{total: int, sudahDikirim: int, belumDikirim: int, sudahDibuka: int, adaWa: int, persenKirim: int, persenBuka: int},
     *     1: array<string, int>
     * }
     */
    private function hitungStatistikTamu(Undangan $undangan): array
    {
        $ringkas = DB::table('tamu_undangan')
            ->where('undangan_id', $undangan->id)
            ->selectRaw(
                'COUNT(*) as total, '
                    . 'SUM(CASE WHEN dikirim_pada IS NOT NULL THEN 1 ELSE 0 END) as dikirim, '
                    . 'SUM(CASE WHEN dibuka_pada IS NOT NULL THEN 1 ELSE 0 END) as dibuka, '
                    . 'SUM(CASE WHEN nomor_wa IS NOT NULL AND nomor_wa != ? THEN 1 ELSE 0 END) as ada_wa',
                ['']
            )
            ->first();

        $total = (int) ($ringkas->total ?? 0);
        $dikirim = (int) ($ringkas->dikirim ?? 0);
        $dibuka = (int) ($ringkas->dibuka ?? 0);
        $adaWa = (int) ($ringkas->ada_wa ?? 0);

        $stat = [
            'total' => $total,
            'sudahDikirim' => $dikirim,
            'belumDikirim' => max(0, $total - $dikirim),
            'sudahDibuka' => $dibuka,
            'adaWa' => $adaWa,
            'persenKirim' => $total > 0 ? (int) round(($dikirim / $total) * 100) : 0,
            'persenBuka' => $total > 0 ? (int) round(($dibuka / $total) * 100) : 0,
        ];

        $perKategori = DB::table('tamu_undangan')
            ->where('undangan_id', $undangan->id)
            ->select('kategori_tamu_id', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('kategori_tamu_id')
            ->get();

        $hitungPerKategori = ['tanpa' => 0];
        foreach ($perKategori as $baris) {
            if ($baris->kategori_tamu_id === null) {
                $hitungPerKategori['tanpa'] = (int) $baris->jumlah;
            } else {
                $hitungPerKategori[(string) $baris->kategori_tamu_id] = (int) $baris->jumlah;
            }
        }

        return [$stat, $hitungPerKategori];
    }

    public function rsvpUndangan(Request $request, Undangan $undangan): View|RedirectResponse
    {
        Gate::authorize('kelola', $undangan);

        if ($terkunci = $this->responsJikaTamuRsvpTerkunci($request, $undangan)) {
            return $terkunci;
        }

        $undangan->load(['tema', 'transaksi'])->loadCount(['daftarTamu', 'bukuTamu']);

        $statusFilter = (string) $request->query('status', 'semua');
        $pencarian = trim((string) $request->query('q', ''));

        $agregatRsvp = DB::table('buku_tamu')
            ->where('undangan_id', $undangan->id)
            ->selectRaw(
                'SUM(CASE WHEN status_kehadiran = ? THEN 1 ELSE 0 END) as hadir, '
                    . 'SUM(CASE WHEN status_kehadiran = ? THEN 1 ELSE 0 END) as tidak_hadir, '
                    . 'SUM(CASE WHEN status_kehadiran = ? THEN 1 ELSE 0 END) as ragu, '
                    . 'COALESCE(SUM(CASE WHEN status_kehadiran = ? THEN jumlah_tamu ELSE 0 END), 0) as total_orang_hadir',
                ['hadir', 'tidak_hadir', 'ragu', 'hadir']
            )
            ->first();

        $rekapRsvp = [
            'hadir' => (int) ($agregatRsvp->hadir ?? 0),
            'tidak_hadir' => (int) ($agregatRsvp->tidak_hadir ?? 0),
            'ragu' => (int) ($agregatRsvp->ragu ?? 0),
            'total_orang_hadir' => (int) ($agregatRsvp->total_orang_hadir ?? 0),
        ];

        $queryUcapan = $undangan->bukuTamu();
        if (in_array($statusFilter, ['hadir', 'tidak_hadir', 'ragu'], true)) {
            $queryUcapan->where('status_kehadiran', $statusFilter);
        }
        if ($pencarian !== '') {
            $queryUcapan->where(static function ($sub) use ($pencarian): void {
                $sub->where('nama_tamu', 'like', "%{$pencarian}%")
                    ->orWhere('ucapan_doa', 'like', "%{$pencarian}%");
            });
        }

        $daftarUcapan = $queryUcapan->paginate(50)->withQueryString();

        return view('dashboard.rsvp', [
            'undangan' => $undangan,
            'rekapRsvp' => $rekapRsvp,
            'daftarUcapan' => $daftarUcapan,
            'statusFilter' => $statusFilter,
            'pencarian' => $pencarian,
        ]);
    }

    private function responsJikaTamuRsvpTerkunci(Request $request, Undangan $undangan, bool $paksaJson = false): RedirectResponse|JsonResponse|null
    {
        if ($undangan->sudahAktifPublik()) {
            return null;
        }

        $pesan = $undangan->sudahKedaluwarsa()
            ? 'Masa aktif undangan telah berakhir. Perpanjang aktivasi terlebih dahulu untuk membuka menu Tamu & RSVP.'
            : ($undangan->transaksi()->where('status', 'menunggu_verifikasi')->exists()
                ? 'Bukti pembayaran sedang diverifikasi Admin. Menu Tamu & RSVP otomatis terbuka setelah aktivasi selesai.'
                : 'Menu Tamu & RSVP dikunci sebelum pembayaran & aktivasi undangan selesai.');

        if ($paksaJson || $request->expectsJson()) {
            return response()->json([
                'ok' => false,
                'pesan' => $pesan,
            ], 403);
        }

        return redirect()
            ->route('dashboard.undangan.kelola', [$undangan, 'tab' => 'aktivasi'])
            ->with('peringatan', $pesan);
    }

    public function katalog(Request $request): View
    {
        $daftarTema = Tema::daftarAktifTercache();
        $ringkasanKategori = Tema::ringkasanKategori($daftarTema);
        $daftarUndanganSaya = $request->user()
            ->undangan()
            ->with(['tema', 'transaksi'])
            ->latest()
            ->limit(100)
            ->get();

        $idPrepilih = (int) ($request->old('tema_id') ?: $request->query('pakai') ?: $request->query('tema', 0));
        $temaPrepilih = $idPrepilih > 0 ? $daftarTema->firstWhere('id', $idPrepilih) : null;

        return view('dashboard.katalog', [
            'daftarTema' => $daftarTema,
            'ringkasanKategori' => $ringkasanKategori,
            'daftarUndanganSaya' => $daftarUndanganSaya,
            'temaPrepilih' => $temaPrepilih,
            'durasiAktifBulan' => PengaturanSesiTemu::masaAktifBulan(),
        ]);
    }

    public function terapkanTema(Request $request): RedirectResponse
    {
        $tervalidasi = $request->validate([
            'undangan_id' => ['required', 'integer', 'exists:undangan,id'],
            'tema_id' => ['required', 'integer', Rule::exists('tema', 'id')->where('aktif', true)],
        ], [
            'undangan_id.required' => 'Silakan pilih undangan yang ingin diperbarui.',
            'tema_id.required' => 'Tema tidak valid atau sedang tidak aktif.',
        ]);

        $undangan = Undangan::findOrFail((int) $tervalidasi['undangan_id']);
        Gate::authorize('kelola', $undangan);

        if (! $undangan->bolehGantiTemaOleh($request->user())) {
            return back()
                ->withErrors([
                    'undangan_id' => $undangan->alasanTemaTerkunci() ?? 'Tema undangan yang sudah aktif tidak dapat diubah oleh client.',
                ])
                ->withInput();
        }

        $tema = Tema::findOrFail((int) $tervalidasi['tema_id']);
        $undangan->update(['tema_id' => $tema->id]);

        return redirect()
            ->route('dashboard.undangan.kelola', [$undangan, 'tab' => 'tema'])
            ->with('sukses', "Tema \"{$tema->nama_tema}\" berhasil diterapkan ke undangan {$undangan->nama_panggilan_pria} & {$undangan->nama_panggilan_wanita}. Lanjutkan melengkapi data undangan!");
    }

    public function pratinjauTema(Request $request, Undangan $undangan, Tema $tema): View
    {
        Gate::authorize('kelola', $undangan);

        if (! $tema->aktif && (int) $undangan->tema_id !== (int) $tema->id) {
            abort(404);
        }

        $undangan->load([
            'daftarAcara',
            'daftarGaleri',
            'daftarAmplop',
            'bukuTamu' => static fn($q) => $q->limit(15),
        ])->loadCount('bukuTamu');

        $pratinjau = clone $undangan;
        $pratinjau->tema_id = $tema->id;
        $pratinjau->setRelation('tema', $tema);

        $lokasiView = $tema->lokasi_view ?: 'tema.classic-floral.index';

        return view($lokasiView, [
            'undangan' => $pratinjau,
            'namaTamu' => 'Tamu Undangan',
            'modeDemo' => false,
            'modePratinjau' => false,
            'modePratinjauIframe' => true,
            'totalBukuTamu' => (int) $undangan->buku_tamu_count,
            'adaLebihBanyakUcapan' => false,
        ]);
    }

    public function pratinjauLangsung(Request $request, Undangan $undangan): View
    {
        Gate::authorize('kelola', $undangan);

        $undangan->load([
            'tema',
            'daftarAcara',
            'daftarGaleri',
            'daftarAmplop',
            'bukuTamu' => static fn($q) => $q->limit(15),
        ])->loadCount('bukuTamu');

        $pratinjau = clone $undangan;
        $pengaturan = array_replace_recursive(Undangan::pengaturanBawaan(), $pratinjau->pengaturan ?? []);

        foreach (
            [
                'nama_panggilan_pria' => 80,
                'nama_lengkap_pria' => 150,
                'nama_panggilan_wanita' => 80,
                'nama_lengkap_wanita' => 150,
            ] as $kolomWajib => $batas
        ) {
            if ($request->has($kolomWajib)) {
                $nilai = trim((string) $request->input($kolomWajib, ''));
                if ($nilai !== '') {
                    $pratinjau->{$kolomWajib} = Str::limit($nilai, $batas, '');
                }
            }
        }

        foreach (
            [
                'nama_ayah_pria' => 150,
                'nama_ibu_pria' => 150,
                'nama_ayah_wanita' => 150,
                'nama_ibu_wanita' => 150,
                'kutipan_ayat' => 2000,
            ] as $kolomOpsional => $batas
        ) {
            if ($request->has($kolomOpsional)) {
                $nilai = trim((string) $request->input($kolomOpsional, ''));
                $pratinjau->{$kolomOpsional} = $nilai !== '' ? Str::limit($nilai, $batas, '') : null;
            }
        }

        if ($request->has('gaya_font')) {
            $gayaFont = (string) $request->input('gaya_font', 'bawaan');
            if (array_key_exists($gayaFont, Undangan::GAYA_FONT_TERSEDIA)) {
                $pengaturan['gaya_font'] = $gayaFont;
            }
        }

        if ($request->has('tanpa_foto')) {
            $pengaturan['tanpa_foto'] = $request->boolean('tanpa_foto');
        }

        if (is_array($request->input('fitur_aktif'))) {
            $fiturMasuk = $request->input('fitur_aktif', []);
            foreach (Undangan::KUNCI_FITUR_AKTIF as $kunciFitur) {
                if (array_key_exists($kunciFitur, $fiturMasuk)) {
                    $pengaturan['fitur_aktif'][$kunciFitur] = (bool) $fiturMasuk[$kunciFitur];
                }
            }
            if (array_key_exists('live_streaming', $fiturMasuk)) {
                $pengaturan['live_streaming']['aktif'] = (bool) $fiturMasuk['live_streaming'];
            }
        }

        if (is_array($request->input('teks'))) {
            $pengaturan['teks'] = $this->sanitasi->gabungkanTeksKustom(
                $pratinjau,
                (array) ($pengaturan['teks'] ?? []),
                $request->input('teks', []),
                $request->boolean('doa_disertakan')
            );
        }

        if ($request->has('instagram_pria') || $request->has('instagram_wanita')) {
            $pengaturan['sosial_media'] = $this->sanitasi->sanitasiSosialMedia(
                (string) $request->input('instagram_pria', data_get($pengaturan, 'sosial_media.instagram_pria', '')),
                (string) $request->input('instagram_wanita', data_get($pengaturan, 'sosial_media.instagram_wanita', ''))
            );
        }

        if ($request->has('hashtag')) {
            $pengaturan['hashtag'] = $this->sanitasi->sanitasiHashtag((string) $request->input('hashtag', ''));
        }

        if ($request->has('dress_code_catatan') || $request->has('dress_code_warna')) {
            $pengaturan['dress_code'] = $this->sanitasi->sanitasiDressCode(
                (string) $request->input('dress_code_catatan', ''),
                (array) $request->input('dress_code_warna', [])
            );
        }

        if ($request->has('live_aktif') || $request->has('live_platform') || $request->has('live_link')) {
            $liveAktifPratinjau = $request->has('live_aktif')
                ? $request->boolean('live_aktif')
                : (bool) data_get($pengaturan, 'fitur_aktif.live_streaming', data_get($pengaturan, 'live_streaming.aktif', false));
            $pengaturan['live_streaming'] = $this->sanitasi->sanitasiLiveStreaming(
                $liveAktifPratinjau,
                (string) $request->input('live_platform', 'Instagram / YouTube'),
                (string) $request->input('live_link', '')
            );
            $pengaturan['fitur_aktif']['live_streaming'] = $liveAktifPratinjau;
        }

        if ($request->has('alamat_kado_fisik')) {
            $pengaturan['alamat_kado_fisik'] = Str::limit(trim((string) $request->input('alamat_kado_fisik', '')), 500, '');
        }

        if ($request->has('turut_mengundang_wanita') || $request->has('turut_mengundang_pria')) {
            $pengaturan['turut_mengundang'] = $this->sanitasi->sanitasiTurutMengundang(
                (string) $request->input('turut_mengundang_wanita', ''),
                (string) $request->input('turut_mengundang_pria', '')
            );
        }

        if (is_array($request->input('cerita_cinta'))) {
            $pengaturan['cerita_cinta'] = $this->sanitasi->sanitasiCeritaPratinjau($request, $pengaturan);
        }

        $fotoLive = (array) $request->input('foto_live', []);
        foreach (['foto_pria', 'foto_wanita'] as $kolomFotoMempelai) {
            $blob = trim((string) ($fotoLive[$kolomFotoMempelai] ?? ''));
            if (preg_match('/^blob:https?:\/\/[^\s"\'<>]+$/', $blob) === 1) {
                $pratinjau->{$kolomFotoMempelai} = $blob;
            }
        }
        foreach (
            [
                'foto_sampul' => 'hapus_foto_sampul',
                'foto_pembuka' => 'hapus_foto_pembuka',
                'foto_penutup' => 'hapus_foto_penutup',
            ] as $kunciFoto => $kunciHapus
        ) {
            $blob = trim((string) ($fotoLive[$kunciFoto] ?? ''));
            if (preg_match('/^blob:https?:\/\/[^\s"\'<>]+$/', $blob) === 1) {
                $pengaturan[$kunciFoto] = $blob;
            } elseif ($request->boolean($kunciHapus)) {
                $pengaturan[$kunciFoto] = null;
            }
        }

        if ($request->boolean('foto_hitung_mundur_disertakan') || is_array($request->input('foto_hitung_mundur_live'))) {
            $fotoHitungMundurLama = $undangan->daftarPathFotoHitungMundur();
            $hasilLiveHitungMundur = [];
            foreach (array_slice((array) $request->input('foto_hitung_mundur_live', []), 0, Undangan::MAKS_FOTO_HITUNG_MUNDUR) as $itemLive) {
                if (! is_array($itemLive)) {
                    continue;
                }
                $urlLive = trim((string) ($itemLive['url'] ?? ''));
                $pathLive = trim((string) ($itemLive['path'] ?? ''));
                if (preg_match('/^blob:https?:\/\/[^\s"\'<>]+$/', $urlLive) === 1) {
                    $hasilLiveHitungMundur[] = $urlLive;
                } elseif ($pathLive !== '' && in_array($pathLive, $fotoHitungMundurLama, true)) {
                    $hasilLiveHitungMundur[] = $pathLive;
                }
            }
            $pengaturan['foto_hitung_mundur'] = $hasilLiveHitungMundur;
        } elseif ($request->boolean('hapus_foto_hitung_mundur')) {
            $pengaturan['foto_hitung_mundur'] = [];
        } else {
            $blobHitungMundur = trim((string) ($fotoLive['foto_hitung_mundur'] ?? ''));
            if (preg_match('/^blob:https?:\/\/[^\s"\'<>]+$/', $blobHitungMundur) === 1) {
                $pengaturan['foto_hitung_mundur'] = [$blobHitungMundur];
            }
        }

        $pratinjau->pengaturan = $pengaturan;

        if ($request->boolean('galeri_disertakan') || is_array($request->input('galeri_live'))) {
            $galeriLamaById = $undangan->daftarGaleri->keyBy('id');
            $galeriLamaPaths = $undangan->daftarGaleri->pluck('lokasi_foto')->filter()->all();
            $koleksiGaleriLive = [];
            $urutanLive = 1;

            foreach (array_slice((array) $request->input('galeri_live', []), 0, 10) as $itemGaleri) {
                if (! is_array($itemGaleri)) {
                    continue;
                }
                $idItem = (int) ($itemGaleri['id'] ?? 0);
                $urlItem = trim((string) ($itemGaleri['url'] ?? ''));
                $pathItem = trim((string) ($itemGaleri['path'] ?? ''));
                $keteranganItem = Str::limit(trim((string) ($itemGaleri['keterangan'] ?? '')), 255, '');

                $lokasiFinal = '';
                if (preg_match('/^blob:https?:\/\/[^\s"\'<>]+$/', $urlItem) === 1) {
                    $lokasiFinal = $urlItem;
                } elseif ($idItem > 0 && $galeriLamaById->has($idItem)) {
                    $lokasiFinal = (string) $galeriLamaById->get($idItem)->lokasi_foto;
                } elseif ($pathItem !== '' && in_array($pathItem, $galeriLamaPaths, true)) {
                    $lokasiFinal = $pathItem;
                }

                if ($lokasiFinal === '') {
                    continue;
                }

                $modelGaleri = new GaleriUndangan([
                    'undangan_id' => $undangan->id,
                    'lokasi_foto' => $lokasiFinal,
                    'keterangan' => $keteranganItem !== '' ? $keteranganItem : null,
                    'urutan' => $urutanLive++,
                ]);
                if ($idItem > 0) {
                    $modelGaleri->id = $idItem;
                }
                $koleksiGaleriLive[] = $modelGaleri;
            }

            $pratinjau->setRelation('daftarGaleri', new EloquentCollection($koleksiGaleriLive));
        }

        $fokusBagian = (string) $request->input('fokus_bagian', '');
        if (! in_array($fokusBagian, SanitasiPengaturanUndangan::FOKUS_BAGIAN_VALID, true)) {
            $fokusBagian = '';
        }

        $lokasiView = $pratinjau->tema?->lokasi_view ?: 'tema.classic-floral.index';

        return view($lokasiView, [
            'undangan' => $pratinjau,
            'namaTamu' => 'Tamu Undangan',
            'modeDemo' => false,
            'modePratinjau' => ! $pratinjau->status_publikasi,
            'modePratinjauIframe' => true,
            'totalBukuTamu' => (int) $undangan->buku_tamu_count,
            'adaLebihBanyakUcapan' => false,
            'livePreviewState' => [
                'bukaSampul' => $request->boolean('buka_sampul'),
                'scrollY' => max(0, (int) $request->input('scroll_y', 0)),
                'fokusBagian' => $fokusBagian,
            ],
        ]);
    }

    public function gantiTema(Request $request, Undangan $undangan): RedirectResponse
    {
        Gate::authorize('kelola', $undangan);

        $tabKembali = (string) $request->input('tab_kembali', 'tema');
        if ($tabKembali !== '' && ! in_array($tabKembali, SanitasiPengaturanUndangan::TAB_EDITOR_VALID, true)) {
            $tabKembali = 'tema';
        }

        if (! $undangan->bolehGantiTemaOleh($request->user())) {
            return redirect()
                ->route('dashboard.undangan.kelola', $undangan)
                ->with('tab_aktif', $tabKembali)
                ->withErrors([
                    'tema_id' => $undangan->alasanTemaTerkunci() ?? 'Tema undangan yang sudah aktif tidak dapat diubah oleh client.',
                ]);
        }

        $tervalidasi = $request->validate([
            'tema_id' => ['required', 'integer', Rule::exists('tema', 'id')->where('aktif', true)],
        ], [
            'tema_id.required' => 'Silakan pilih tema terlebih dahulu.',
            'tema_id.exists' => 'Tema tidak valid atau sedang tidak aktif.',
        ]);

        $tema = Tema::findOrFail((int) $tervalidasi['tema_id']);
        $undangan->update(['tema_id' => $tema->id]);

        return redirect()
            ->route('dashboard.undangan.kelola', $undangan)
            ->with('tab_aktif', $tabKembali)
            ->with('sukses', "Tema berhasil diganti ke \"{$tema->nama_tema}\". Seluruh data undangan Anda tetap tersimpan aman.");
    }

    public function profil(Request $request): View
    {
        $pengguna = $request->user();
        $totalUndangan = $pengguna->undangan()->count();
        $totalUndanganAktif = $pengguna->undangan()->aktifPublik()->count();

        $totalTransaksi = $pengguna->transaksi()->count();
        $riwayatTransaksi = $pengguna->transaksi()
            ->with(['undangan:id,slug,nama_panggilan_pria,nama_panggilan_wanita,berlaku_sampai', 'tema:id,nama_tema', 'promo:id,kode'])
            ->take(5)
            ->get();

        $testimoniSaya = $pengguna->testimoni()
            ->with(['undangan:id,slug,nama_panggilan_pria,nama_panggilan_wanita', 'tema:id,nama_tema'])
            ->first();
        $undanganLayakTestimoni = $pengguna->daftarUndanganLayakTestimoni();

        return view('dashboard.profil', [
            'pengguna' => $pengguna,
            'totalUndangan' => $totalUndangan,
            'totalUndanganAktif' => $totalUndanganAktif,
            'totalTransaksi' => $totalTransaksi,
            'riwayatTransaksi' => $riwayatTransaksi,
            'testimoniSaya' => $testimoniSaya,
            'undanganLayakTestimoni' => $undanganLayakTestimoni,
            'bolehKirimTestimoni' => $undanganLayakTestimoni->isNotEmpty(),
        ]);
    }

    public function simpanTestimoni(Request $request): RedirectResponse
    {
        $pengguna = $request->user();
        $undanganLayak = $pengguna->daftarUndanganLayakTestimoni();

        if ($undanganLayak->isEmpty()) {
            return redirect()->back(fallback: route('dashboard.index'))
                ->with('error', 'Fitur testimoni tersedia setelah minimal satu undangan Anda berstatus aktif atau lunas.');
        }

        $tervalidasi = $request->validate([
            'undangan_id' => ['nullable', 'integer'],
            'nama_tampilan' => ['required', 'string', 'min:2', 'max:100'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'isi' => ['required', 'string', 'min:15', 'max:500'],
        ], [
            'nama_tampilan.required' => 'Nama pasangan atau nama tampilan wajib diisi.',
            'nama_tampilan.min' => 'Nama tampilan minimal 2 karakter.',
            'nama_tampilan.max' => 'Nama tampilan maksimal 100 karakter.',
            'rating.required' => 'Silakan pilih rating bintang 1 sampai 5.',
            'rating.integer' => 'Rating harus berupa angka 1 sampai 5.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'isi.required' => 'Isi testimoni wajib ditulis.',
            'isi.min' => 'Isi testimoni minimal 15 karakter agar informatif.',
            'isi.max' => 'Isi testimoni maksimal 500 karakter.',
        ]);

        $undanganTerpilih = null;
        if (! empty($tervalidasi['undangan_id'])) {
            $undanganTerpilih = $undanganLayak->firstWhere('id', (int) $tervalidasi['undangan_id']);
            if (! $undanganTerpilih) {
                throw ValidationException::withMessages([
                    'undangan_id' => 'Undangan yang dipilih belum aktif atau bukan milik akun Anda.',
                ]);
            }
        } else {
            $undanganTerpilih = $undanganLayak->first();
        }

        $namaTampilan = preg_replace('/\s+/', ' ', trim((string) $tervalidasi['nama_tampilan'])) ?? '';
        $isiTestimoni = trim((string) $tervalidasi['isi']);

        $testimoniLama = $pengguna->testimoni()->first();

        if ($testimoniLama) {
            $testimoniLama->update([
                'undangan_id' => $undanganTerpilih?->id,
                'tema_id' => $undanganTerpilih?->tema_id,
                'nama_tampilan' => $namaTampilan,
                'rating' => (int) $tervalidasi['rating'],
                'isi' => $isiTestimoni,
                'status' => 'menunggu',
                'sumber' => 'client',
                'disetujui_pada' => null,
            ]);

            return redirect()->back(fallback: route('dashboard.index'))
                ->with('sukses', 'Terima kasih! Testimoni Anda berhasil diperbarui.');
        }

        Testimoni::create([
            'pengguna_id' => $pengguna->id,
            'undangan_id' => $undanganTerpilih?->id,
            'tema_id' => $undanganTerpilih?->tema_id,
            'nama_tampilan' => $namaTampilan,
            'keterangan' => null,
            'rating' => (int) $tervalidasi['rating'],
            'isi' => $isiTestimoni,
            'status' => 'menunggu',
            'unggulan' => false,
            'sumber' => 'client',
            'disetujui_pada' => null,
        ]);

        return redirect()->back(fallback: route('dashboard.index'))
            ->with('sukses', 'Terima kasih! Testimoni Anda berhasil dikirim.');
    }

    public function perbaruiProfil(Request $request): RedirectResponse
    {
        $pengguna = $request->user();
        $bagian = (string) $request->input('bagian', 'biodata');

        if ($bagian === 'kata_sandi') {
            $tervalidasi = $request->validate([
                'kata_sandi_lama' => ['required', 'string'],
                'kata_sandi_baru' => ['required', 'string', 'min:8', 'confirmed'],
            ], [
                'kata_sandi_lama.required' => 'Kata sandi saat ini wajib diisi.',
                'kata_sandi_baru.required' => 'Kata sandi baru wajib diisi.',
                'kata_sandi_baru.min' => 'Kata sandi baru minimal 8 karakter.',
                'kata_sandi_baru.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            ]);

            if (! Hash::check($tervalidasi['kata_sandi_lama'], $pengguna->kata_sandi)) {
                return back()
                    ->withErrors(['kata_sandi_lama' => 'Kata sandi saat ini tidak sesuai.']);
            }

            $pengguna->update([
                'kata_sandi' => $tervalidasi['kata_sandi_baru'],
            ]);

            $request->session()->regenerate();

            return redirect()
                ->route('dashboard.profil.tampil')
                ->with('sukses', 'Kata sandi akun berhasil diperbarui.');
        }

        if ($request->has('email')) {
            $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);
        }

        $tervalidasi = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('pengguna', 'email')->ignore($pengguna->id)],
            'nomor_wa' => ['nullable', 'string', 'max:20'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan oleh akun lain.',
        ]);

        $pengguna->update([
            'nama' => trim($tervalidasi['nama']),
            'email' => $tervalidasi['email'],
            'nomor_wa' => Pengguna::normalisasiNomorWa($tervalidasi['nomor_wa'] ?? null),
        ]);

        return redirect()
            ->route('dashboard.profil.tampil')
            ->with('sukses', 'Profil akun Anda berhasil diperbarui.');
    }

    public function simpanUndanganBaru(Request $request): RedirectResponse
    {
        $tervalidasi = $request->validate([
            'tema_id' => ['required', 'integer', Rule::exists('tema', 'id')->where('aktif', true)],
            'slug' => ['required', 'string', 'max:100'],
            'nama_panggilan_pria' => ['required', 'string', 'max:80'],
            'nama_lengkap_pria' => ['required', 'string', 'max:150'],
            'nama_panggilan_wanita' => ['required', 'string', 'max:80'],
            'nama_lengkap_wanita' => ['required', 'string', 'max:150'],
        ], [
            'tema_id.required' => 'Tema wajib dipilih.',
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

        $temaDipilih = Tema::findOrFail((int) $tervalidasi['tema_id']);

        $undangan = Undangan::create([
            'pengguna_id' => $request->user()->id,
            'tema_id' => $temaDipilih->id,
            'slug' => $slug,
            'nama_panggilan_pria' => trim($tervalidasi['nama_panggilan_pria']),
            'nama_lengkap_pria' => trim($tervalidasi['nama_lengkap_pria']),
            'nama_panggilan_wanita' => trim($tervalidasi['nama_panggilan_wanita']),
            'nama_lengkap_wanita' => trim($tervalidasi['nama_lengkap_wanita']),
            'musik_latar' => Tema::musikBawaanUntukSlug($temaDipilih->slug),
            'pengaturan' => Undangan::pengaturanBawaan(),
            'status_publikasi' => false,
        ]);

        return redirect()
            ->route('dashboard.undangan.kelola', $undangan)
            ->with('sukses', 'Draft undangan berhasil dibuat! Silakan lengkapi detail undangan Anda.');
    }

    public function hapusUndangan(
        Request $request,
        Undangan $undangan,
        PengolahGambarService $pengolahGambar
    ): RedirectResponse {
        Gate::authorize('hapus', $undangan);

        $hasil = DB::transaction(static function () use ($undangan, $pengolahGambar): ?array {
            /** @var Undangan|null $terkunci */
            $terkunci = Undangan::with(['daftarGaleri', 'transaksi'])
                ->lockForUpdate()
                ->find($undangan->id);

            if ($terkunci === null || ! $terkunci->bolehDihapusClient()) {
                return null;
            }

            $slugDihapus = $terkunci->slug;
            $aset = $pengolahGambar->kumpulkanJalurAsetUndangan($terkunci);
            $terkunci->delete();

            return [
                'slug' => $slugDihapus,
                'aset' => $aset,
            ];
        });

        if ($hasil === null) {
            return back()->withErrors([
                'undangan' => 'Undangan yang sudah aktif atau sedang diverifikasi tidak dapat dihapus.',
            ]);
        }

        Cache::forget(Transaksi::CACHE_ANTREAN_KEY);
        $pengolahGambar->hapusKumpulanAsetUndangan($hasil['aset']);

        return redirect()
            ->route('dashboard.index')
            ->with('sukses', "Draft undangan sesitemu.id/{$hasil['slug']} berhasil dihapus.");
    }

    public function resetUndangan(
        Undangan $undangan,
        PengolahGambarService $pengolahGambar
    ): RedirectResponse {
        Gate::authorize('kelola', $undangan);

        $aset = DB::transaction(static function () use ($undangan, $pengolahGambar): array {
            /** @var Undangan $terkunci */
            $terkunci = Undangan::with(['tema', 'daftarGaleri'])
                ->lockForUpdate()
                ->findOrFail($undangan->id);

            $asetKonten = $pengolahGambar->kumpulkanJalurAsetUndangan($terkunci, false);
            $pengaturanLama = is_array($terkunci->pengaturan) ? $terkunci->pengaturan : [];
            $pengaturanBaru = Undangan::pengaturanBawaan();

            if (! empty($pengaturanLama['kategori_tamu_diinisialisasi'])) {
                $pengaturanBaru['kategori_tamu_diinisialisasi'] = true;
            }
            if (is_string($pengaturanLama['template_pesan_wa'] ?? null) && $pengaturanLama['template_pesan_wa'] !== '') {
                $pengaturanBaru['template_pesan_wa'] = $pengaturanLama['template_pesan_wa'];
            }

            $terkunci->update([
                'nama_ayah_pria' => null,
                'nama_ibu_pria' => null,
                'foto_pria' => null,
                'nama_ayah_wanita' => null,
                'nama_ibu_wanita' => null,
                'foto_wanita' => null,
                'kutipan_ayat' => null,
                'musik_latar' => Tema::musikBawaanUntukSlug($terkunci->tema?->slug),
                'pengaturan' => $pengaturanBaru,
            ]);

            $terkunci->daftarAcara()->delete();
            $terkunci->daftarGaleri()->delete();
            $terkunci->daftarAmplop()->delete();

            return $asetKonten;
        });

        $pengolahGambar->hapusKumpulanAsetUndangan($aset);
        Undangan::lupakanCachePublik($undangan->slug);

        return redirect()
            ->route('dashboard.undangan.kelola', $undangan)
            ->with('sukses', 'Seluruh isi undangan berhasil direset ke bawaan awal tema.');
    }

    public function kelola(Request $request, Undangan $undangan): View|RedirectResponse
    {
        Gate::authorize('kelola', $undangan);

        $tabAktif = (string) ($request->session()->get('tab_aktif') ?: $request->query('tab', ''));

        if ($tabAktif === 'tamu') {
            return redirect()->route('dashboard.undangan.tamu', $undangan);
        }

        if ($tabAktif === 'rsvp') {
            return redirect()->route('dashboard.undangan.rsvp', $undangan);
        }

        if ($tabAktif === '' && $request->session()->has('errors')) {
            $bagianLama = (string) $request->old('bagian', '');
            $tabAktif = match (true) {
                $bagianLama === 'mempelai' => 'mempelai',
                $bagianLama === 'acara_tambahan' || $request->old('nama_acara') !== null => 'acara',
                $bagianLama === 'cerita' || $bagianLama === 'cerita_streaming' => 'cerita',
                $bagianLama === 'kado_fisik' || $request->old('nama_bank') !== null => 'amplop',
                $bagianLama === 'penutup' => 'penutup',
                $request->old('paket') !== null => 'aktivasi',
                default => 'tema',
            };
        }

        if ($tabAktif !== '' && ! in_array($tabAktif, SanitasiPengaturanUndangan::TAB_EDITOR_VALID, true)) {
            $tabAktif = '';
        }

        $undangan->load([
            'tema',
            'daftarAcara',
            'daftarGaleri',
            'daftarAmplop',
            'transaksi.tema',
            'transaksi.promo',
        ])->loadCount(['bukuTamu', 'daftarTamu']);

        $daftarTema = Tema::daftarAktifTercache();
        $daftarMusik = $this->sanitasi->ambilDaftarMusikTersedia();

        return view('dashboard.kelola', [
            'undangan' => $undangan,
            'daftarTema' => $daftarTema,
            'daftarMusik' => $daftarMusik,
            'daftarGayaFont' => Undangan::GAYA_FONT_TERSEDIA,
            'daftarAcaraEditor' => $this->formatDaftarAcara($undangan),
            'daftarAmplopEditor' => $this->formatDaftarAmplop($undangan),
            'tabAktif' => $tabAktif,
            'infoRekening' => PengaturanSesiTemu::infoRekening(),
            'biayaTerimaBeres' => PengaturanSesiTemu::biayaTerimaBeres(),
            'durasiAktifBulan' => PengaturanSesiTemu::masaAktifBulan(),
        ]);
    }

    public function perbaruiDataUtama(
        Request $request,
        Undangan $undangan,
        PengolahGambarService $pengolahGambar
    ): RedirectResponse|JsonResponse {
        Gate::authorize('kelola', $undangan);

        $bagian = (string) $request->input('bagian', 'semua');

        if ($bagian === 'fitur') {
            $tervalidasiFitur = $request->validate([
                'kunci' => ['required', Rule::in(Undangan::KUNCI_FITUR_AKTIF)],
                'aktif' => ['required', 'boolean'],
            ]);

            $kunciFitur = (string) $tervalidasiFitur['kunci'];
            $aktifFitur = (bool) $tervalidasiFitur['aktif'];

            DB::transaction(static function () use ($undangan, $kunciFitur, $aktifFitur): void {
                $terbaru = Undangan::whereKey($undangan->id)->lockForUpdate()->firstOrFail();
                $pengaturanTerkini = array_replace_recursive(Undangan::pengaturanBawaan(), $terbaru->pengaturan ?? []);
                $pengaturanTerkini['fitur_aktif'][$kunciFitur] = $aktifFitur;
                if ($kunciFitur === 'live_streaming') {
                    $pengaturanTerkini['live_streaming']['aktif'] = $aktifFitur;
                }
                $terbaru->pengaturan = $pengaturanTerkini;
                $terbaru->save();
            });

            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => true,
                    'kunci' => $kunciFitur,
                    'aktif' => $aktifFitur,
                ]);
            }

            return back()->with('sukses', 'Status fitur undangan berhasil diperbarui.');
        }

        // Tahap 1: Validasi seluruh bagian yang relevan terlebih dahulu SEBELUM menyentuh disk / database
        $aturanGambar = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', BerkasUnggahanAman::gambar(5120)];
        $aturanValidasi = [];
        $pesanValidasi = [];

        if ($request->has('teks') && is_array($request->input('teks'))) {
            $aturanValidasi['teks'] = ['array'];
            $aturanValidasi['teks.*'] = ['nullable', 'string', 'max:1000'];
        }

        if ($bagian === 'tema' || $bagian === 'semua') {
            $aturanValidasi += [
                'tema_id' => ['nullable', 'integer', 'exists:tema,id'],
                'slug' => ['nullable', 'string', 'max:100'],
                'musik_latar' => ['nullable', 'string', 'max:255'],
                'sumber_musik' => ['nullable', Rule::in(['katalog', 'kustom'])],
                'file_musik_kustom' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a', 'max:15360', BerkasUnggahanAman::musik(15360)],
                'hapus_musik_kustom' => ['nullable', 'boolean'],
                'gaya_font' => ['nullable', Rule::in(array_keys(Undangan::GAYA_FONT_TERSEDIA))],
            ];
            $pesanValidasi += [
                'file_musik_kustom.file' => 'Berkas musik kustom tidak valid.',
                'file_musik_kustom.mimes' => 'Format musik harus MP3, WAV, OGG, atau M4A.',
                'file_musik_kustom.max' => 'Ukuran file musik maksimal 15 MB.',
            ];
        }

        if ($bagian === 'mempelai' || $bagian === 'semua') {
            $aturanValidasi += [
                'nama_panggilan_pria' => ['required', 'string', 'max:80'],
                'nama_lengkap_pria' => ['required', 'string', 'max:150'],
                'nama_ayah_pria' => ['nullable', 'string', 'max:150'],
                'nama_ibu_pria' => ['nullable', 'string', 'max:150'],
                'foto_pria' => $aturanGambar,
                'nama_panggilan_wanita' => ['required', 'string', 'max:80'],
                'nama_lengkap_wanita' => ['required', 'string', 'max:150'],
                'nama_ayah_wanita' => ['nullable', 'string', 'max:150'],
                'nama_ibu_wanita' => ['nullable', 'string', 'max:150'],
                'foto_wanita' => $aturanGambar,
                'instagram_pria' => ['nullable', 'string', 'max:120'],
                'instagram_wanita' => ['nullable', 'string', 'max:120'],
                'kutipan_ayat' => ['nullable', 'string', 'max:2000'],
            ];
        }

        if (in_array($bagian, ['tema', 'mempelai', 'acara_teks', 'acara_tambahan', 'penutup', 'semua'], true)) {
            $aturanValidasi += [
                'foto_sampul' => $aturanGambar,
                'hapus_foto_sampul' => ['nullable', 'boolean'],
                'foto_pembuka' => $aturanGambar,
                'hapus_foto_pembuka' => ['nullable', 'boolean'],
                'foto_hitung_mundur_disertakan' => ['nullable', 'boolean'],
                'foto_hitung_mundur_items' => ['nullable', 'array', 'max:' . Undangan::MAKS_FOTO_HITUNG_MUNDUR],
                'foto_hitung_mundur_items.*.path' => ['nullable', 'string', 'max:255'],
                'foto_hitung_mundur_items.*.file' => $aturanGambar,
                'hapus_foto_hitung_mundur' => ['nullable', 'boolean'],
                'foto_penutup' => $aturanGambar,
                'hapus_foto_penutup' => ['nullable', 'boolean'],
                'hashtag' => ['nullable', 'string', 'max:80'],
            ];

            if ($request->hasFile('foto_hitung_mundur')) {
                if (is_array($request->file('foto_hitung_mundur'))) {
                    $aturanValidasi['foto_hitung_mundur'] = ['array', 'max:' . Undangan::MAKS_FOTO_HITUNG_MUNDUR];
                    $aturanValidasi['foto_hitung_mundur.*'] = ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120', BerkasUnggahanAman::gambar(5120)];
                } else {
                    $aturanValidasi['foto_hitung_mundur'] = ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120', BerkasUnggahanAman::gambar(5120)];
                }
            }
        }

        if (in_array($bagian, ['cerita', 'acara_tambahan', 'penutup', 'cerita_streaming', 'live_streaming', 'dress_code', 'turut_mengundang', 'semua'], true)) {
            $aturanValidasi += [
                'cerita_cinta' => ['nullable', 'array', 'max:' . SanitasiPengaturanUndangan::MAKS_BAB_CERITA],
                'cerita_cinta.*.judul' => ['nullable', 'string', 'max:100'],
                'cerita_cinta.*.tanggal' => ['nullable', 'string', 'max:50'],
                'cerita_cinta.*.cerita' => ['nullable', 'string', 'max:1000'],
                'cerita_cinta.*.foto' => ['nullable', 'string', 'max:255'],
                'cerita_cinta.*.hapus_foto' => ['nullable', 'boolean'],
                'cerita_cinta.*.foto_file' => $aturanGambar,
                'live_platform' => ['nullable', 'string', 'max:100'],
                'live_link' => ['nullable', 'url:http,https', 'max:500'],
                'dress_code_catatan' => ['nullable', 'string', 'max:300'],
                'dress_code_warna' => ['nullable', 'array', 'max:5'],
                'dress_code_warna.*' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
                'turut_mengundang_wanita' => ['nullable', 'string', 'max:1500'],
                'turut_mengundang_pria' => ['nullable', 'string', 'max:1500'],
            ];
            $pesanValidasi['live_link.url'] = 'Tautan live streaming harus diawali http:// atau https:// yang valid.';
        }

        if ($bagian === 'kado_fisik' || $bagian === 'semua') {
            $aturanValidasi['alamat_kado_fisik'] = ['nullable', 'string', 'max:500'];
        }

        $sertakanGaleri = in_array($bagian, ['galeri', 'semua'], true) && (
            $request->boolean('galeri_disertakan')
            || $request->has('galeri_items')
            || $request->hasFile('galeri_items')
        );
        if ($sertakanGaleri) {
            $aturanValidasi += [
                'galeri_disertakan' => ['nullable', 'boolean'],
                'galeri_items' => ['nullable', 'array', 'max:10'],
                'galeri_items.*.id' => ['nullable', 'integer'],
                'galeri_items.*.keterangan' => ['nullable', 'string', 'max:255'],
                'galeri_items.*.file' => $aturanGambar,
            ];
        }

        $tervalidasi = $aturanValidasi !== []
            ? $request->validate($aturanValidasi, $pesanValidasi)
            : [];

        // Tahap 2: Validasi aturan bisnis slug & tema sebelum mengunggah berkas ke disk
        $slugBaruTervalidasi = null;
        $temaBaruIdTervalidasi = null;

        if ($bagian === 'tema' || $bagian === 'semua') {
            if ($request->filled('slug')) {
                $slugBaru = Str::slug((string) ($tervalidasi['slug'] ?? ''));

                if ($slugBaru !== $undangan->slug) {
                    $slugTerkunci = ($undangan->status_publikasi || $undangan->transaksiMenungguVerifikasi() !== null)
                        && ! $request->user()->adalahAdmin();

                    if ($slugTerkunci) {
                        $pesanSlugTerkunci = $undangan->status_publikasi
                            ? 'Slug undangan yang sudah aktif tidak dapat diubah oleh client.'
                            : 'Slug undangan sedang dikunci sementara selama pembayaran menunggu verifikasi Admin.';

                        if ($request->expectsJson()) {
                            throw ValidationException::withMessages(['slug' => $pesanSlugTerkunci]);
                        }

                        return back()->withErrors(['slug' => $pesanSlugTerkunci])->with('tab_aktif', 'tema');
                    }

                    if ($slugBaru === '' || Undangan::adalahSlugTercadang($slugBaru)) {
                        $pesanSlug = 'Format slug tidak valid atau dicadangkan oleh sistem.';
                        if ($request->expectsJson()) {
                            throw ValidationException::withMessages(['slug' => $pesanSlug]);
                        }

                        return back()->withErrors(['slug' => $pesanSlug])->with('tab_aktif', 'tema')->withInput();
                    }

                    if (Undangan::where('slug', $slugBaru)->whereKeyNot($undangan->id)->exists()) {
                        $pesanDuplikat = "Link sesitemu.id/{$slugBaru} sudah dipakai pasangan lain.";
                        if ($request->expectsJson()) {
                            throw ValidationException::withMessages(['slug_normalisasi' => $pesanDuplikat, 'slug' => $pesanDuplikat]);
                        }

                        return back()->withErrors(['slug_normalisasi' => $pesanDuplikat])->with('tab_aktif', 'tema')->withInput();
                    }

                    $slugBaruTervalidasi = $slugBaru;
                }
            }

            if (isset($tervalidasi['tema_id'])) {
                $temaBaruId = (int) $tervalidasi['tema_id'];
                if ($temaBaruId !== (int) $undangan->tema_id) {
                    if (! $undangan->bolehGantiTemaOleh($request->user())) {
                        $pesanKunciTema = $undangan->alasanTemaTerkunci() ?? 'Tema undangan yang sudah aktif tidak dapat diubah oleh client.';
                        if ($request->expectsJson()) {
                            throw ValidationException::withMessages(['tema_id' => $pesanKunciTema]);
                        }

                        return back()->withErrors(['tema_id' => $pesanKunciTema])->with('tab_aktif', 'tema');
                    }

                    if (! Tema::where('id', $temaBaruId)->where('aktif', true)->exists()) {
                        if ($request->expectsJson()) {
                            throw ValidationException::withMessages(['tema_id' => 'Tema yang dipilih sedang tidak aktif.']);
                        }

                        return back()->withErrors(['tema_id' => 'Tema yang dipilih sedang tidak aktif.'])->with('tab_aktif', 'tema');
                    }

                    $temaBaruIdTervalidasi = $temaBaruId;
                }
            }
        }

        // Tahap 3: Proses unggahan berkas baru di luar lock DB; hapus berkas lama HANYA setelah commit sukses
        $berkasBaruDiunggah = [];
        $berkasLamaUntukDihapus = [];

        try {
            $undangan->loadMissing('tema');
            $pengaturanAwal = array_replace_recursive(Undangan::pengaturanBawaan(), $undangan->pengaturan ?? []);
            $pengaturan = $pengaturanAwal;
            $kolomUpdate = [];

            if ($request->has('teks') && is_array($request->input('teks'))) {
                $pengaturan['teks'] = $this->sanitasi->gabungkanTeksKustom(
                    $undangan,
                    (array) ($pengaturan['teks'] ?? []),
                    $request->input('teks', []),
                    $request->boolean('doa_disertakan')
                );
            }

            if ($bagian === 'tema' || $bagian === 'semua') {
                if ($slugBaruTervalidasi !== null) {
                    $kolomUpdate['slug'] = $slugBaruTervalidasi;
                }
                if ($temaBaruIdTervalidasi !== null) {
                    $kolomUpdate['tema_id'] = $temaBaruIdTervalidasi;
                }

                $musikKustomLama = is_array($pengaturan['musik_kustom'] ?? null) ? $pengaturan['musik_kustom'] : null;
                $pathKustomLama = is_string($musikKustomLama['path'] ?? null) ? trim($musikKustomLama['path']) : '';

                if ($request->boolean('hapus_musik_kustom')) {
                    if ($pathKustomLama !== '' && str_starts_with($pathKustomLama, 'storage/')) {
                        $berkasLamaUntukDihapus[] = $pathKustomLama;
                    }
                    $pengaturan['musik_kustom'] = null;
                    if ($undangan->musik_latar === $pathKustomLama) {
                        $kolomUpdate['musik_latar'] = null;
                    }
                    $pathKustomLama = '';
                }

                if ($request->hasFile('file_musik_kustom')) {
                    if ($pathKustomLama !== '' && str_starts_with($pathKustomLama, 'storage/')) {
                        $berkasLamaUntukDihapus[] = $pathKustomLama;
                    }

                    $fileMusik = $request->file('file_musik_kustom');
                    $extMusikAman = strtolower((string) $fileMusik->getClientOriginalExtension());
                    if (! in_array($extMusikAman, ['mp3', 'wav', 'ogg', 'm4a'], true)) {
                        $extMusikAman = 'mp3';
                    }
                    $namaAcakMusik = 'musik-' . Str::lower(Str::random(16)) . '.' . $extMusikAman;
                    $pathRelatif = $fileMusik->storeAs("undangan/{$undangan->id}/musik", $namaAcakMusik, 'public');
                    $pathPublik = 'storage/' . $pathRelatif;
                    $berkasBaruDiunggah[] = $pathPublik;

                    $namaAsli = Str::limit(trim((string) $fileMusik->getClientOriginalName()), 120, '');
                    $pengaturan['musik_kustom'] = [
                        'path' => $pathPublik,
                        'nama' => $namaAsli !== '' ? $namaAsli : 'Musik Kustom',
                    ];
                    $kolomUpdate['musik_latar'] = $pathPublik;
                } elseif ($request->input('sumber_musik') === 'kustom') {
                    $pathKustomAktif = is_string(data_get($pengaturan, 'musik_kustom.path'))
                        ? trim((string) data_get($pengaturan, 'musik_kustom.path'))
                        : '';
                    $kolomUpdate['musik_latar'] = $pathKustomAktif !== '' ? $pathKustomAktif : null;
                } elseif ($request->has('musik_latar')) {
                    $pathKustomAktif = is_string(data_get($pengaturan, 'musik_kustom.path'))
                        ? trim((string) data_get($pengaturan, 'musik_kustom.path'))
                        : null;
                    $kolomUpdate['musik_latar'] = $this->sanitasi->musikLatarDiizinkan(
                        $tervalidasi['musik_latar'] ?? null,
                        $undangan,
                        $pathKustomAktif
                    );
                }

                if ($bagian === 'tema' || $request->has('gaya_font')) {
                    $pengaturan['gaya_font'] = $tervalidasi['gaya_font'] ?? ($pengaturan['gaya_font'] ?? 'bawaan');
                }
                if ($bagian === 'tema' || $request->has('tanpa_foto')) {
                    $pengaturan['tanpa_foto'] = $request->boolean('tanpa_foto');
                }
                foreach (Undangan::KUNCI_FITUR_AKTIF as $kunciFitur) {
                    if ($request->has("fitur_{$kunciFitur}")) {
                        $pengaturan['fitur_aktif'][$kunciFitur] = $request->boolean("fitur_{$kunciFitur}");
                    }
                }
                if ($request->has('fitur_live_streaming')) {
                    $pengaturan['live_streaming']['aktif'] = $request->boolean('fitur_live_streaming');
                }
            }

            if ($bagian === 'mempelai' || $bagian === 'semua') {
                $kolomUpdate += [
                    'nama_panggilan_pria' => $tervalidasi['nama_panggilan_pria'],
                    'nama_lengkap_pria' => $tervalidasi['nama_lengkap_pria'],
                    'nama_ayah_pria' => $tervalidasi['nama_ayah_pria'] ?? null,
                    'nama_ibu_pria' => $tervalidasi['nama_ibu_pria'] ?? null,
                    'nama_panggilan_wanita' => $tervalidasi['nama_panggilan_wanita'],
                    'nama_lengkap_wanita' => $tervalidasi['nama_lengkap_wanita'],
                    'nama_ayah_wanita' => $tervalidasi['nama_ayah_wanita'] ?? null,
                    'nama_ibu_wanita' => $tervalidasi['nama_ibu_wanita'] ?? null,
                    'kutipan_ayat' => $tervalidasi['kutipan_ayat'] ?? null,
                ];

                if ($request->hasFile('foto_pria')) {
                    $pathBaru = $pengolahGambar->simpanGambarUndangan($request->file('foto_pria'), $undangan->id, 'mempelai-pria');
                    $berkasBaruDiunggah[] = $pathBaru;
                    if (is_string($undangan->foto_pria) && $undangan->foto_pria !== '') {
                        $berkasLamaUntukDihapus[] = $undangan->foto_pria;
                    }
                    $kolomUpdate['foto_pria'] = $pathBaru;
                }

                if ($request->hasFile('foto_wanita')) {
                    $pathBaru = $pengolahGambar->simpanGambarUndangan($request->file('foto_wanita'), $undangan->id, 'mempelai-wanita');
                    $berkasBaruDiunggah[] = $pathBaru;
                    if (is_string($undangan->foto_wanita) && $undangan->foto_wanita !== '') {
                        $berkasLamaUntukDihapus[] = $undangan->foto_wanita;
                    }
                    $kolomUpdate['foto_wanita'] = $pathBaru;
                }

                if ($request->has('instagram_pria') || $request->has('instagram_wanita')) {
                    $pengaturan['sosial_media'] = $this->sanitasi->sanitasiSosialMedia(
                        (string) $request->input('instagram_pria', data_get($pengaturan, 'sosial_media.instagram_pria', '')),
                        (string) $request->input('instagram_wanita', data_get($pengaturan, 'sosial_media.instagram_wanita', ''))
                    );
                }
            }

            if (in_array($bagian, ['tema', 'mempelai', 'acara_teks', 'acara_tambahan', 'penutup', 'semua'], true)) {
                foreach (
                    [
                        'foto_sampul' => ['hapus' => 'hapus_foto_sampul', 'awalan' => 'foto-sampul'],
                        'foto_pembuka' => ['hapus' => 'hapus_foto_pembuka', 'awalan' => 'foto-pembuka'],
                        'foto_penutup' => ['hapus' => 'hapus_foto_penutup', 'awalan' => 'foto-penutup'],
                    ] as $kunciFoto => $metaFoto
                ) {
                    $fotoLama = data_get($pengaturan, $kunciFoto);
                    if ($request->boolean($metaFoto['hapus']) && is_string($fotoLama) && $fotoLama !== '') {
                        $berkasLamaUntukDihapus[] = $fotoLama;
                        $pengaturan[$kunciFoto] = null;
                    }

                    if ($request->hasFile($kunciFoto)) {
                        $pathBaru = $pengolahGambar->simpanGambarUndangan($request->file($kunciFoto), $undangan->id, $metaFoto['awalan']);
                        $berkasBaruDiunggah[] = $pathBaru;
                        if (is_string($fotoLama) && $fotoLama !== '') {
                            $berkasLamaUntukDihapus[] = $fotoLama;
                        }
                        $pengaturan[$kunciFoto] = $pathBaru;
                    }
                }

                // Slideshow Foto Hitung Mundur (hingga 4 foto)
                $fotoHitungMundurLama = $undangan->daftarPathFotoHitungMundur();
                if ($request->boolean('foto_hitung_mundur_disertakan') || $request->has('foto_hitung_mundur_items') || $request->hasFile('foto_hitung_mundur_items')) {
                    $inputItems = (array) $request->input('foto_hitung_mundur_items', []);
                    $fileItems = (array) $request->file('foto_hitung_mundur_items', []);
                    $daftarIndeks = array_values(array_unique(array_merge(array_keys($inputItems), array_keys($fileItems))));
                    usort($daftarIndeks, static fn($a, $b): int => (int) $a <=> (int) $b);

                    $daftarFinal = [];
                    foreach ($daftarIndeks as $idx) {
                        if (count($daftarFinal) >= Undangan::MAKS_FOTO_HITUNG_MUNDUR) {
                            break;
                        }

                        if ($request->hasFile("foto_hitung_mundur_items.{$idx}.file")) {
                            $pathBaru = $pengolahGambar->simpanGambarUndangan(
                                $request->file("foto_hitung_mundur_items.{$idx}.file"),
                                $undangan->id,
                                'foto-hitung-mundur-' . (count($daftarFinal) + 1)
                            );
                            $berkasBaruDiunggah[] = $pathBaru;
                            $daftarFinal[] = $pathBaru;
                            continue;
                        }

                        $jalurPertahankan = trim((string) data_get($inputItems, "{$idx}.path", ''));
                        if (
                            $jalurPertahankan !== ''
                            && in_array($jalurPertahankan, $fotoHitungMundurLama, true)
                            && ! in_array($jalurPertahankan, $daftarFinal, true)
                        ) {
                            $daftarFinal[] = $jalurPertahankan;
                        }
                    }

                    foreach ($fotoHitungMundurLama as $jalurLama) {
                        if (! in_array($jalurLama, $daftarFinal, true)) {
                            $berkasLamaUntukDihapus[] = $jalurLama;
                        }
                    }

                    $pengaturan['foto_hitung_mundur'] = $daftarFinal;
                } else {
                    if ($request->boolean('hapus_foto_hitung_mundur') && ! empty($fotoHitungMundurLama)) {
                        array_push($berkasLamaUntukDihapus, ...$fotoHitungMundurLama);
                        $fotoHitungMundurLama = [];
                        $pengaturan['foto_hitung_mundur'] = [];
                    }

                    if ($request->hasFile('foto_hitung_mundur')) {
                        $berkasMasuk = $request->file('foto_hitung_mundur');
                        $daftarBerkas = is_array($berkasMasuk) ? array_values($berkasMasuk) : [$berkasMasuk];
                        $daftarBerkas = array_slice($daftarBerkas, 0, Undangan::MAKS_FOTO_HITUNG_MUNDUR);

                        array_push($berkasLamaUntukDihapus, ...$fotoHitungMundurLama);

                        $daftarFinal = [];
                        foreach ($daftarBerkas as $idx => $berkas) {
                            $pathBaru = $pengolahGambar->simpanGambarUndangan(
                                $berkas,
                                $undangan->id,
                                'foto-hitung-mundur-' . ($idx + 1)
                            );
                            $berkasBaruDiunggah[] = $pathBaru;
                            $daftarFinal[] = $pathBaru;
                        }
                        $pengaturan['foto_hitung_mundur'] = $daftarFinal;
                    }
                }

                if ($request->has('hashtag')) {
                    $pengaturan['hashtag'] = $this->sanitasi->sanitasiHashtag(
                        (string) $request->input('hashtag', ''),
                        $undangan
                    );
                }
            }

            if (in_array($bagian, ['cerita', 'acara_tambahan', 'penutup', 'cerita_streaming', 'live_streaming', 'dress_code', 'turut_mengundang', 'semua'], true)) {
                if ($bagian === 'cerita' || $request->has('cerita_cinta')) {
                    $fotoCeritaLama = collect((array) data_get($pengaturan, 'cerita_cinta', []))
                        ->pluck('foto')
                        ->filter(static fn($path): bool => is_string($path) && $path !== '')
                        ->values()
                        ->all();

                    $ceritaBersih = [];
                    $fotoCeritaDipertahankan = [];
                    $urutanBab = 0;

                    foreach (array_slice((array) $request->input('cerita_cinta', []), 0, SanitasiPengaturanUndangan::MAKS_BAB_CERITA, true) as $idx => $item) {
                        if (! is_array($item)) {
                            continue;
                        }
                        $urutanBab++;
                        $judul = trim((string) ($item['judul'] ?? ''));
                        $tanggal = trim((string) ($item['tanggal'] ?? ''));
                        $cerita = trim((string) ($item['cerita'] ?? ''));
                        $fotoPath = trim((string) ($item['foto'] ?? ''));
                        $hapusFotoBab = ! empty($item['hapus_foto']);

                        if ($fotoPath !== '' && ! in_array($fotoPath, $fotoCeritaLama, true)) {
                            $fotoPath = '';
                        }

                        if ($hapusFotoBab) {
                            $fotoPath = '';
                        }

                        if ($request->hasFile("cerita_cinta.{$idx}.foto_file")) {
                            $fotoPath = $pengolahGambar->simpanGambarUndangan(
                                $request->file("cerita_cinta.{$idx}.foto_file"),
                                $undangan->id,
                                'cerita-' . $urutanBab
                            );
                            $berkasBaruDiunggah[] = $fotoPath;
                        }

                        if ($judul !== '' || $cerita !== '' || $fotoPath !== '') {
                            $entriCerita = [
                                'judul' => $judul,
                                'tanggal' => $tanggal,
                                'cerita' => $cerita,
                            ];
                            if ($fotoPath !== '') {
                                $entriCerita['foto'] = $fotoPath;
                                $fotoCeritaDipertahankan[] = $fotoPath;
                            }
                            $ceritaBersih[] = $entriCerita;
                        }
                    }

                    foreach ($fotoCeritaLama as $jalurLama) {
                        if (! in_array($jalurLama, $fotoCeritaDipertahankan, true)) {
                            $berkasLamaUntukDihapus[] = $jalurLama;
                        }
                    }
                    $pengaturan['cerita_cinta'] = $ceritaBersih;
                }

                if ($bagian === 'acara_tambahan' || $bagian === 'live_streaming' || $request->has('live_aktif') || $request->has('live_platform') || $request->has('live_link')) {
                    $liveAktifFinal = $request->has('live_aktif')
                        ? $request->boolean('live_aktif')
                        : (bool) data_get($pengaturan, 'fitur_aktif.live_streaming', data_get($pengaturan, 'live_streaming.aktif', false));
                    $pengaturan['live_streaming'] = $this->sanitasi->sanitasiLiveStreaming(
                        $liveAktifFinal,
                        (string) $request->input('live_platform', 'Instagram / YouTube'),
                        (string) $request->input('live_link', '')
                    );
                    $pengaturan['fitur_aktif']['live_streaming'] = $liveAktifFinal;
                }

                if ($bagian === 'acara_tambahan' || $bagian === 'dress_code' || $request->has('dress_code_catatan') || $request->has('dress_code_warna') || $request->has('dress_code_disertakan')) {
                    $pengaturan['dress_code'] = $this->sanitasi->sanitasiDressCode(
                        (string) $request->input('dress_code_catatan', ''),
                        (array) $request->input('dress_code_warna', [])
                    );
                }

                if ($bagian === 'penutup' || $bagian === 'turut_mengundang' || $request->has('turut_mengundang_wanita') || $request->has('turut_mengundang_pria')) {
                    $pengaturan['turut_mengundang'] = $this->sanitasi->sanitasiTurutMengundang(
                        (string) $request->input('turut_mengundang_wanita', ''),
                        (string) $request->input('turut_mengundang_pria', '')
                    );
                }
            }

            if ($bagian === 'kado_fisik' || $bagian === 'semua') {
                if ($request->has('alamat_kado_fisik')) {
                    $pengaturan['alamat_kado_fisik'] = trim((string) $request->input('alamat_kado_fisik', ''));
                }
            }

            // Siapkan unggahan galeri sebelum membuka transaksi DB
            $galeriOperasi = null;
            if ($sertakanGaleri) {
                $galeriLama = $undangan->daftarGaleri()->get()->keyBy('id');
                $inputGaleri = (array) $request->input('galeri_items', []);
                $fileGaleri = (array) $request->file('galeri_items', []);
                $daftarIndeksGaleri = array_values(array_unique(array_merge(array_keys($inputGaleri), array_keys($fileGaleri))));
                usort($daftarIndeksGaleri, static fn($a, $b): int => (int) $a <=> (int) $b);

                $barisTerproses = [];
                $urutanGaleri = 1;
                foreach ($daftarIndeksGaleri as $idx) {
                    if ($urutanGaleri > 10) {
                        break;
                    }

                    $idLama = (int) data_get($inputGaleri, "{$idx}.id", 0);
                    $ketBersih = trim((string) data_get($inputGaleri, "{$idx}.keterangan", ''));
                    $ketFinal = $ketBersih !== '' ? Str::limit($ketBersih, 255, '') : null;
                    $adaBerkasBaru = $request->hasFile("galeri_items.{$idx}.file");

                    if ($idLama > 0 && $galeriLama->has($idLama) && ! isset($barisTerproses['id_' . $idLama])) {
                        $pathBaru = null;
                        if ($adaBerkasBaru) {
                            $pathBaru = $pengolahGambar->simpanGambarUndangan($request->file("galeri_items.{$idx}.file"), $undangan->id, 'galeri');
                            $berkasBaruDiunggah[] = $pathBaru;
                            $berkasLamaUntukDihapus[] = (string) $galeriLama->get($idLama)->lokasi_foto;
                        }
                        $barisTerproses['id_' . $idLama] = [
                            'aksi' => 'update',
                            'id' => $idLama,
                            'lokasi_foto' => $pathBaru,
                            'keterangan' => $ketFinal,
                            'urutan' => $urutanGaleri++,
                        ];
                    } elseif ($adaBerkasBaru) {
                        $pathBaru = $pengolahGambar->simpanGambarUndangan($request->file("galeri_items.{$idx}.file"), $undangan->id, 'galeri');
                        $berkasBaruDiunggah[] = $pathBaru;
                        $barisTerproses['baru_' . $urutanGaleri] = [
                            'aksi' => 'create',
                            'lokasi_foto' => $pathBaru,
                            'keterangan' => $ketFinal,
                            'urutan' => $urutanGaleri++,
                        ];
                    }
                }

                $galeriOperasi = $barisTerproses;
            }

            // Hitung hanya kunci pengaturan yang benar-benar berubah agar penulisan paralel tidak saling menimpa
            $perubahanPengaturan = [];
            foreach ($pengaturan as $kunci => $nilai) {
                if (! array_key_exists($kunci, $pengaturanAwal)) {
                    $perubahanPengaturan[$kunci] = $nilai;
                } elseif ($nilai !== $pengaturanAwal[$kunci]) {
                    if (in_array($kunci, ['teks', 'fitur_aktif'], true) && is_array($nilai) && is_array($pengaturanAwal[$kunci])) {
                        $subBerubah = [];
                        foreach ($nilai as $subKunci => $subNilai) {
                            if (! array_key_exists($subKunci, $pengaturanAwal[$kunci]) || $subNilai !== $pengaturanAwal[$kunci][$subKunci]) {
                                $subBerubah[$subKunci] = $subNilai;
                            }
                        }
                        if ($subBerubah !== []) {
                            $perubahanPengaturan[$kunci] = ['__merge_sub__' => $subBerubah];
                        }
                    } else {
                        $perubahanPengaturan[$kunci] = $nilai;
                    }
                }
            }

            // Tahap 4: Simpan seluruh perubahan secara atomik dengan lock baris undangan
            DB::transaction(static function () use ($undangan, $kolomUpdate, $perubahanPengaturan, $galeriOperasi, &$berkasLamaUntukDihapus): void {
                /** @var Undangan $terkunci */
                $terkunci = Undangan::whereKey($undangan->id)->lockForUpdate()->firstOrFail();

                foreach ($kolomUpdate as $kolom => $nilai) {
                    $terkunci->{$kolom} = $nilai;
                }

                $pengaturanTerkunci = array_replace_recursive(
                    Undangan::pengaturanBawaan(),
                    is_array($terkunci->pengaturan) ? $terkunci->pengaturan : []
                );
                foreach ($perubahanPengaturan as $kunci => $nilai) {
                    if (is_array($nilai) && array_key_exists('__merge_sub__', $nilai)) {
                        $pengaturanTerkunci[$kunci] = array_merge(
                            is_array($pengaturanTerkunci[$kunci] ?? null) ? $pengaturanTerkunci[$kunci] : [],
                            $nilai['__merge_sub__']
                        );
                    } else {
                        $pengaturanTerkunci[$kunci] = $nilai;
                    }
                }
                $terkunci->pengaturan = $pengaturanTerkunci;
                $terkunci->save();

                if ($galeriOperasi !== null) {
                    $galeriLamaDb = $terkunci->daftarGaleri()->get()->keyBy('id');
                    $idDipertahankan = [];

                    foreach ($galeriOperasi as $op) {
                        if ($op['aksi'] === 'update' && $galeriLamaDb->has($op['id'])) {
                            $baris = $galeriLamaDb->get($op['id']);
                            if ($op['lokasi_foto'] !== null) {
                                $baris->lokasi_foto = $op['lokasi_foto'];
                            }
                            $baris->keterangan = $op['keterangan'];
                            $baris->urutan = $op['urutan'];
                            $baris->save();
                            $idDipertahankan[] = $baris->id;
                        } elseif ($op['aksi'] === 'create') {
                            $barisBaru = GaleriUndangan::create([
                                'undangan_id' => $terkunci->id,
                                'lokasi_foto' => $op['lokasi_foto'],
                                'keterangan' => $op['keterangan'],
                                'urutan' => $op['urutan'],
                            ]);
                            $idDipertahankan[] = $barisBaru->id;
                        }
                    }

                    foreach ($galeriLamaDb as $barisLama) {
                        if (! in_array($barisLama->id, $idDipertahankan, true)) {
                            if (is_string($barisLama->lokasi_foto) && $barisLama->lokasi_foto !== '') {
                                $berkasLamaUntukDihapus[] = $barisLama->lokasi_foto;
                            }
                            $barisLama->deleteQuietly();
                        }
                    }
                }
            });
        } catch (Throwable $e) {
            foreach (array_unique($berkasBaruDiunggah) as $jalurBaru) {
                $pengolahGambar->hapusBerkasJikaAda($jalurBaru);
            }
            throw $e;
        }

        // Tahap 5: Bersihkan berkas lama hanya setelah transaksi DB berhasil di-commit
        foreach (array_unique($berkasLamaUntukDihapus) as $jalurLama) {
            if (! in_array($jalurLama, $berkasBaruDiunggah, true)) {
                $pengolahGambar->hapusBerkasJikaAda($jalurLama);
            }
        }

        if ($request->expectsJson()) {
            $undangan->refresh();
            $undangan->load('daftarGaleri');
            $musikKustom = $undangan->musikKustom();
            $galeriTersimpan = $undangan->daftarGaleri
                ->map(static fn(GaleriUndangan $item): array => [
                    'id' => (int) $item->id,
                    'path' => (string) $item->lokasi_foto,
                    'url' => $item->urlFoto(),
                    'keterangan' => (string) ($item->keterangan ?? ''),
                    'urutan' => (int) $item->urutan,
                ])
                ->values()
                ->all();
            $ceritaTersimpan = collect((array) data_get($undangan->pengaturan, 'cerita_cinta', []))
                ->map(static function (array $item): array {
                    $jalurFoto = is_string($item['foto'] ?? null) ? trim($item['foto']) : '';

                    return [
                        'judul' => (string) ($item['judul'] ?? ''),
                        'tanggal' => (string) ($item['tanggal'] ?? ''),
                        'cerita' => (string) ($item['cerita'] ?? ''),
                        'foto' => $jalurFoto,
                        'foto_url' => $jalurFoto !== '' ? (MediaPublik::url($jalurFoto) ?? '') : '',
                        'hapus_foto' => false,
                    ];
                })
                ->values()
                ->all();

            return response()->json([
                'ok' => true,
                'pesan' => 'Semua perubahan undangan berhasil disimpan.',
                'slug' => $undangan->slug,
                'url_publik' => Route::has('undangan.tampil')
                    ? route('undangan.tampil', $undangan->slug)
                    : url('/' . $undangan->slug),
                'url_publik_relatif' => Route::has('undangan.tampil')
                    ? route('undangan.tampil', $undangan->slug, false)
                    : '/' . $undangan->slug,
                'fitur_aktif' => collect(Undangan::KUNCI_FITUR_AKTIF)
                    ->mapWithKeys(static fn(string $kunci): array => [$kunci => $undangan->fiturAktif($kunci)])
                    ->all(),
                'foto' => [
                    'foto_sampul' => $undangan->urlFotoSampulKhususDashboard(),
                    'foto_pembuka' => $undangan->urlFotoPembukaKhususDashboard(),
                    'foto_hitung_mundur' => $undangan->urlFotoHitungMundurKhususDashboard(),
                    'foto_pria' => $undangan->urlFotoPria(),
                    'foto_wanita' => $undangan->urlFotoWanita(),
                    'foto_penutup' => $undangan->urlFotoPenutupKhususDashboard(),
                ],
                'foto_hitung_mundur' => $undangan->daftarFotoHitungMundurKhususDashboard(),
                'galeri' => $galeriTersimpan,
                'musik_kustom' => [
                    'url' => $undangan->urlMusikKustom() ?? '',
                    'nama' => (string) ($musikKustom['nama'] ?? ''),
                    'aktif' => $undangan->pakaiMusikKustom(),
                ],
                'cerita_cinta' => $ceritaTersimpan,
            ]);
        }

        $tabTujuan = match ($bagian) {
            'tema' => 'mempelai',
            'mempelai' => 'acara',
            'acara_teks' => 'acara',
            'acara_tambahan' => 'cerita',
            'cerita' => 'galeri',
            'galeri' => 'galeri',
            'amplop_teks' => 'amplop',
            'cerita_streaming' => 'amplop',
            'kado_fisik' => 'penutup',
            'penutup' => 'aktivasi',
            default => 'tema',
        };

        return redirect()
            ->route('dashboard.undangan.kelola', $undangan)
            ->with('tab_aktif', $tabTujuan)
            ->with('sukses', 'Perubahan undangan berhasil disimpan.');
    }

    public function simpanAcara(Request $request, Undangan $undangan): RedirectResponse|JsonResponse
    {
        Gate::authorize('kelola', $undangan);

        $tervalidasi = $request->validate([
            'acara_id' => ['nullable', 'integer'],
            'nama_acara' => ['required', 'string', 'max:120'],
            'tanggal_acara' => ['required', 'date'],
            'waktu_mulai' => ['required', 'string', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'waktu_selesai' => ['nullable', 'string', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'zona_waktu' => ['required', Rule::in(['WIB', 'WITA', 'WIT'])],
            'nama_tempat' => ['required', 'string', 'max:180'],
            'alamat_lengkap' => ['required', 'string', 'max:1000'],
            'link_maps' => ['nullable', 'url:http,https', 'max:500'],
        ], [
            'waktu_mulai.regex' => 'Format waktu mulai harus HH:MM (contoh: 08:00).',
            'waktu_selesai.regex' => 'Format waktu selesai harus HH:MM (contoh: 10:00).',
            'link_maps.url' => 'Tautan Google Maps harus diawali http:// atau https:// yang valid.',
        ]);

        $payloadAcara = [
            'nama_acara' => trim($tervalidasi['nama_acara']),
            'tanggal_acara' => $tervalidasi['tanggal_acara'],
            'waktu_mulai' => $tervalidasi['waktu_mulai'],
            'waktu_selesai' => $tervalidasi['waktu_selesai'] ?? null,
            'zona_waktu' => $tervalidasi['zona_waktu'],
            'nama_tempat' => trim($tervalidasi['nama_tempat']),
            'alamat_lengkap' => trim($tervalidasi['alamat_lengkap']),
            'link_maps' => $tervalidasi['link_maps'] ?? null,
        ];

        if (! empty($tervalidasi['acara_id'])) {
            $acara = $undangan->daftarAcara()->findOrFail((int) $tervalidasi['acara_id']);
            $acara->update($payloadAcara);
            $pesan = 'Data acara berhasil diperbarui.';
        } else {
            AcaraUndangan::create([
                'undangan_id' => $undangan->id,
                ...$payloadAcara,
            ]);
            $pesan = 'Jadwal acara baru berhasil ditambahkan.';
        }

        if ($request->expectsJson()) {
            $undangan->load('daftarAcara');

            return response()->json([
                'ok' => true,
                'pesan' => $pesan,
                'daftar_acara' => $this->formatDaftarAcara($undangan),
            ]);
        }

        return redirect()
            ->route('dashboard.undangan.kelola', $undangan)
            ->with('tab_aktif', 'acara')
            ->with('sukses', $pesan);
    }

    public function hapusAcara(Request $request, Undangan $undangan, AcaraUndangan $acara): RedirectResponse|JsonResponse
    {
        Gate::authorize('kelola', $undangan);

        if ($acara->undangan_id !== $undangan->id) {
            abort(404);
        }

        $acara->delete();

        if ($request->expectsJson()) {
            $undangan->load('daftarAcara');

            return response()->json([
                'ok' => true,
                'pesan' => 'Jadwal acara berhasil dihapus.',
                'daftar_acara' => $this->formatDaftarAcara($undangan),
            ]);
        }

        return redirect()
            ->route('dashboard.undangan.kelola', $undangan)
            ->with('tab_aktif', 'acara')
            ->with('sukses', 'Jadwal acara berhasil dihapus.');
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function formatDaftarAcara(Undangan $undangan): array
    {
        $hariIni = now()->startOfDay();

        return $undangan->daftarAcara
            ->values()
            ->map(static function (AcaraUndangan $acara, int $idx) use ($undangan, $hariIni): array {
                $selisihHari = (int) $hariIni->diffInDays($acara->tanggal_acara->copy()->startOfDay(), false);
                $badgeHari = match (true) {
                    $selisihHari > 0 => "H-{$selisihHari} Hari",
                    $selisihHari === 0 => 'Hari Ini',
                    default => 'Sudah Lewat',
                };
                $waktuMulai = substr((string) $acara->waktu_mulai, 0, 5);
                $waktuSelesai = $acara->waktu_selesai ? substr((string) $acara->waktu_selesai, 0, 5) : '';

                return [
                    'id' => (int) $acara->id,
                    'label_urutan' => 'Acara #' . ($idx + 1),
                    'nama_acara' => (string) $acara->nama_acara,
                    'tanggal_acara' => $acara->tanggal_acara->format('Y-m-d'),
                    'bulan_singkat' => Str::upper($acara->tanggal_acara->locale('id')->translatedFormat('M')),
                    'hari_angka' => $acara->tanggal_acara->format('d'),
                    'tahun' => $acara->tanggal_acara->format('Y'),
                    'tanggal_label' => $acara->tanggal_acara->locale('id')->translatedFormat('l, d F Y'),
                    'waktu_mulai' => $waktuMulai,
                    'waktu_selesai' => $waktuSelesai,
                    'waktu_label' => $waktuSelesai !== ''
                        ? "{$waktuMulai} - {$waktuSelesai} {$acara->zona_waktu}"
                        : "{$waktuMulai} {$acara->zona_waktu}",
                    'zona_waktu' => (string) $acara->zona_waktu,
                    'nama_tempat' => (string) $acara->nama_tempat,
                    'alamat_lengkap' => (string) $acara->alamat_lengkap,
                    'link_maps' => (string) ($acara->link_maps ?? ''),
                    'selisih_hari' => $selisihHari,
                    'badge_hari' => $badgeHari,
                    'url_hapus' => route('dashboard.acara.hapus', [$undangan, $acara], false),
                ];
            })
            ->all();
    }

    public function unggahGaleri(
        Request $request,
        Undangan $undangan,
        PengolahGambarService $pengolahGambar
    ): RedirectResponse {
        Gate::authorize('kelola', $undangan);

        if ($undangan->daftarGaleri()->count() >= 10) {
            return redirect()
                ->route('dashboard.undangan.kelola', $undangan)
                ->with('tab_aktif', 'galeri')
                ->withErrors(['foto' => 'Maksimal 10 foto galeri per undangan.']);
        }

        $tervalidasi = $request->validate([
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', BerkasUnggahanAman::gambar(5120)],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'foto.required' => 'Silakan pilih file foto untuk diunggah.',
            'foto.image' => 'Berkas harus berupa gambar (JPG, PNG, atau WebP).',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $pathWebp = $pengolahGambar->simpanGambarUndangan($request->file('foto'), $undangan->id, 'galeri');

        try {
            DB::transaction(static function () use ($undangan, $pathWebp, $tervalidasi): void {
                Undangan::whereKey($undangan->id)->lockForUpdate()->firstOrFail();
                if ($undangan->daftarGaleri()->count() >= 10) {
                    throw ValidationException::withMessages(['foto' => 'Maksimal 10 foto galeri per undangan.']);
                }
                $urutanBerikut = ((int) $undangan->daftarGaleri()->max('urutan')) + 1;

                GaleriUndangan::create([
                    'undangan_id' => $undangan->id,
                    'lokasi_foto' => $pathWebp,
                    'keterangan' => $tervalidasi['keterangan'] ?? null,
                    'urutan' => $urutanBerikut,
                ]);
            });
        } catch (Throwable $e) {
            $pengolahGambar->hapusBerkasJikaAda($pathWebp);
            throw $e;
        }

        return redirect()
            ->route('dashboard.undangan.kelola', $undangan)
            ->with('tab_aktif', 'galeri')
            ->with('sukses', 'Foto galeri berhasil dikompresi ke WebP dan disimpan.');
    }

    public function hapusGaleri(Undangan $undangan, GaleriUndangan $galeri): RedirectResponse
    {
        Gate::authorize('kelola', $undangan);

        if ($galeri->undangan_id !== $undangan->id) {
            abort(404);
        }

        $galeri->delete();

        return redirect()
            ->route('dashboard.undangan.kelola', $undangan)
            ->with('tab_aktif', 'galeri')
            ->with('sukses', 'Foto galeri berhasil dihapus.');
    }

    public function simpanAmplop(Request $request, Undangan $undangan): RedirectResponse|JsonResponse
    {
        Gate::authorize('kelola', $undangan);

        $tervalidasi = $request->validate([
            'nama_bank' => ['required', 'string', 'max:80'],
            'nomor_rekening' => ['required', 'string', 'max:80'],
            'atas_nama' => ['required', 'string', 'max:150'],
        ]);

        AmplopDigital::create([
            'undangan_id' => $undangan->id,
            'nama_bank' => trim($tervalidasi['nama_bank']),
            'nomor_rekening' => trim($tervalidasi['nomor_rekening']),
            'atas_nama' => trim($tervalidasi['atas_nama']),
        ]);

        if ($request->expectsJson()) {
            $undangan->load('daftarAmplop');

            return response()->json([
                'ok' => true,
                'pesan' => 'Rekening amplop digital berhasil ditambahkan.',
                'daftar_amplop' => $this->formatDaftarAmplop($undangan),
            ]);
        }

        return redirect()
            ->route('dashboard.undangan.kelola', $undangan)
            ->with('tab_aktif', 'amplop')
            ->with('sukses', 'Rekening amplop digital berhasil ditambahkan.');
    }

    public function hapusAmplop(Request $request, Undangan $undangan, AmplopDigital $amplop): RedirectResponse|JsonResponse
    {
        Gate::authorize('kelola', $undangan);

        if ($amplop->undangan_id !== $undangan->id) {
            abort(404);
        }

        $amplop->delete();

        if ($request->expectsJson()) {
            $undangan->load('daftarAmplop');

            return response()->json([
                'ok' => true,
                'pesan' => 'Rekening amplop digital berhasil dihapus.',
                'daftar_amplop' => $this->formatDaftarAmplop($undangan),
            ]);
        }

        return redirect()
            ->route('dashboard.undangan.kelola', $undangan)
            ->with('tab_aktif', 'amplop')
            ->with('sukses', 'Rekening amplop digital berhasil dihapus.');
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function formatDaftarAmplop(Undangan $undangan): array
    {
        return $undangan->daftarAmplop
            ->values()
            ->map(static function (AmplopDigital $amplop) use ($undangan): array {
                $gaya = GayaKartuBank::untukNamaBank($amplop->nama_bank);

                return [
                    'id' => (int) $amplop->id,
                    'nama_bank' => (string) $amplop->nama_bank,
                    'nomor_rekening' => (string) $amplop->nomor_rekening,
                    'nomor_tampil' => GayaKartuBank::formatNomor($amplop->nomor_rekening),
                    'atas_nama' => (string) $amplop->atas_nama,
                    'subjudul' => (string) $gaya['subjudul'],
                    'warna_utama' => (string) $gaya['warna_utama'],
                    'logo_url' => (string) ($gaya['logo_url'] ?? ''),
                    'url_hapus' => route('dashboard.amplop.hapus', [$undangan, $amplop], false),
                ];
            })
            ->all();
    }

    public function simpanTamu(Request $request, Undangan $undangan): RedirectResponse|JsonResponse
    {
        Gate::authorize('kelola', $undangan);

        if ($terkunci = $this->responsJikaTamuRsvpTerkunci($request, $undangan)) {
            return $terkunci;
        }

        $mode = (string) $request->input('mode', 'satuan');

        if ($mode === 'csv') {
            $request->validate([
                'file_csv' => ['required', 'file', 'max:2048', BerkasUnggahanAman::csv(2048)],
            ], [
                'file_csv.required' => 'Silakan pilih file CSV yang ingin diimpor.',
                'file_csv.file' => 'Berkas yang diunggah tidak valid.',
                'file_csv.max' => 'Ukuran file CSV maksimal 2 MB.',
            ]);

            $fileCsv = $request->file('file_csv');
            if ($fileCsv === null || Str::lower((string) $fileCsv->getClientOriginalExtension()) !== 'csv') {
                return redirect()
                    ->route('dashboard.undangan.tamu', $undangan)
                    ->withErrors(['file_csv' => 'Format file harus .csv (Comma Separated Values).'])
                    ->withInput();
            }

            $kategoriDefaultId = $this->ambilKategoriTamuValidId($undangan, $request->input('kategori_tamu_id'));
            $hasil = $this->imporTamu->imporDariCsv($undangan, $fileCsv, $kategoriDefaultId);

            if ($hasil['status'] === 'kosong') {
                return redirect()
                    ->route('dashboard.undangan.tamu', $undangan)
                    ->withErrors(['file_csv' => 'File CSV kosong atau belum memiliki baris data tamu.'])
                    ->withInput();
            }

            if ($hasil['status'] === 'gagal') {
                return redirect()
                    ->route('dashboard.undangan.tamu', $undangan)
                    ->withErrors(['file_csv' => $hasil['ringkas_gagal']])
                    ->withInput();
            }

            if ($hasil['status'] === 'sebagian') {
                return redirect()
                    ->route('dashboard.undangan.tamu', $undangan)
                    ->with('peringatan_judul', 'Impor CSV Selesai Sebagian')
                    ->with('peringatan', "{$hasil['ringkas_berhasil']}, {$hasil['gagal']} data gagal dilewati.")
                    ->with('peringatan_detail', $hasil['ringkas_gagal']);
            }

            return redirect()
                ->route('dashboard.undangan.tamu', $undangan)
                ->with('sukses', "{$hasil['ringkas_berhasil']}, 0 data gagal.");
        }

        if ($mode === 'massal') {
            $tervalidasi = $request->validate([
                'daftar_bulk' => ['required', 'string', 'max:20000'],
            ], [
                'daftar_bulk.required' => 'Masukkan minimal satu nama tamu pada kolom daftar tamu.',
            ]);

            $kategoriMassalId = $this->ambilKategoriTamuValidId($undangan, $request->input('kategori_tamu_id'));
            $hasil = $this->imporTamu->imporDariTeksMassal($undangan, $tervalidasi['daftar_bulk'], $kategoriMassalId);

            if (! $hasil['ok']) {
                return redirect()
                    ->route('dashboard.undangan.tamu', $undangan)
                    ->withErrors(['daftar_bulk' => $hasil['pesan_galat']])
                    ->withInput();
            }

            return redirect()
                ->route('dashboard.undangan.tamu', $undangan)
                ->with('sukses', "{$hasil['jumlah']} tamu undangan berhasil ditambahkan ke daftar sebar.");
        }

        $tervalidasi = $request->validate([
            'nama_tamu' => ['required', 'string', 'max:120'],
            'nomor_wa' => ['nullable', 'string', 'max:30'],
            'kategori_tamu_id' => ['nullable', 'integer'],
        ], [
            'nama_tamu.required' => 'Nama tamu wajib diisi.',
            'nama_tamu.max' => 'Nama tamu maksimal 120 karakter.',
        ]);

        $nomorMentah = trim((string) ($tervalidasi['nomor_wa'] ?? ''));
        $nomorNormal = $nomorMentah !== '' ? TamuUndangan::normalisasiNomorWa($nomorMentah) : null;

        if ($nomorMentah !== '' && $nomorNormal === null) {
            return redirect()
                ->route('dashboard.undangan.tamu', $undangan)
                ->withErrors(['nomor_wa' => 'Format nomor WhatsApp tidak valid. Contoh: 081234567890 atau 6281234567890.'])
                ->withInput();
        }

        $kategoriSatuanId = $this->ambilKategoriTamuValidId($undangan, $tervalidasi['kategori_tamu_id'] ?? null);

        TamuUndangan::create([
            'undangan_id' => $undangan->id,
            'kode_tamu' => TamuUndangan::buatKodeUnik(),
            'nama_tamu' => trim($tervalidasi['nama_tamu']),
            'nomor_wa' => $nomorNormal,
            'kategori_tamu_id' => $kategoriSatuanId,
        ]);

        return redirect()
            ->route('dashboard.undangan.tamu', $undangan)
            ->with('sukses', "Tamu \"{$tervalidasi['nama_tamu']}\" berhasil ditambahkan.");
    }

    public function perbaruiTamu(Request $request, Undangan $undangan, TamuUndangan $tamu): RedirectResponse|JsonResponse
    {
        Gate::authorize('kelola', $undangan);

        if ($terkunci = $this->responsJikaTamuRsvpTerkunci($request, $undangan)) {
            return $terkunci;
        }

        if ($tamu->undangan_id !== $undangan->id) {
            abort(404);
        }

        $tervalidasi = $request->validate([
            'nama_tamu' => ['required', 'string', 'max:120'],
            'nomor_wa' => ['nullable', 'string', 'max:30'],
            'kategori_tamu_id' => ['nullable', 'integer'],
        ], [
            'nama_tamu.required' => 'Nama tamu wajib diisi.',
        ]);

        $nomorMentah = trim((string) ($tervalidasi['nomor_wa'] ?? ''));
        $nomorNormal = $nomorMentah !== '' ? TamuUndangan::normalisasiNomorWa($nomorMentah) : null;

        if ($nomorMentah !== '' && $nomorNormal === null) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'pesan' => 'Format nomor WhatsApp tidak valid. Contoh: 081234567890.',
                ], 422);
            }

            return redirect()
                ->route('dashboard.undangan.tamu', $undangan)
                ->withErrors(['nomor_wa' => 'Format nomor WhatsApp tidak valid. Contoh: 081234567890.']);
        }

        $dataUpdate = [
            'nama_tamu' => trim($tervalidasi['nama_tamu']),
            'nomor_wa' => $nomorNormal,
        ];
        if ($request->exists('kategori_tamu_id')) {
            $dataUpdate['kategori_tamu_id'] = $this->ambilKategoriTamuValidId($undangan, $tervalidasi['kategori_tamu_id'] ?? null);
        }

        $tamu->update($dataUpdate);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'tamu' => [
                    'id' => $tamu->id,
                    'nama_tamu' => $tamu->nama_tamu,
                    'nomor_wa' => $tamu->nomor_wa,
                    'kategori_tamu_id' => $tamu->kategori_tamu_id,
                ],
            ]);
        }

        return redirect()
            ->route('dashboard.undangan.tamu', $undangan)
            ->with('sukses', "Data tamu \"{$tamu->nama_tamu}\" berhasil diperbarui.");
    }

    public function simpanKategoriTamu(Request $request, Undangan $undangan): JsonResponse|RedirectResponse
    {
        Gate::authorize('kelola', $undangan);

        if ($terkunci = $this->responsJikaTamuRsvpTerkunci($request, $undangan)) {
            return $terkunci;
        }

        $tervalidasi = $request->validate([
            'nama' => ['required', 'string', 'max:60'],
            'warna' => ['nullable', 'string', 'max:16'],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.max' => 'Nama kategori maksimal 60 karakter.',
        ]);

        $namaBersih = trim((string) $tervalidasi['nama']);
        $galatKategori = null;
        $kategori = null;

        if ($namaBersih === '') {
            $galatKategori = 'Nama kategori tidak boleh kosong.';
        } else {
            try {
                DB::transaction(static function () use ($undangan, $namaBersih, $tervalidasi, &$galatKategori, &$kategori): void {
                    Undangan::whereKey($undangan->id)->lockForUpdate()->first();
                    $kategoriEksisting = $undangan->daftarKategoriTamu()->get();

                    if ($kategoriEksisting->count() >= 30) {
                        $galatKategori = 'Maksimal 30 kategori tamu per undangan.';

                        return;
                    }

                    if ($kategoriEksisting->contains(static fn(KategoriTamu $k): bool => Str::lower(trim((string) $k->nama)) === Str::lower($namaBersih))) {
                        $galatKategori = "Kategori \"{$namaBersih}\" sudah ada.";

                        return;
                    }

                    $urutanBaru = ((int) ($kategoriEksisting->max('urutan') ?? 0)) + 1;
                    $kategori = KategoriTamu::create([
                        'undangan_id' => $undangan->id,
                        'nama' => $namaBersih,
                        'warna' => KategoriTamu::warnaAman($tervalidasi['warna'] ?? null),
                        'urutan' => $urutanBaru,
                    ]);
                });
            } catch (UniqueConstraintViolationException) {
                $galatKategori = "Kategori \"{$namaBersih}\" sudah ada.";
            }
        }

        if ($galatKategori !== null || $kategori === null) {
            $galatFinal = $galatKategori ?? 'Gagal menyimpan kategori tamu.';
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'pesan' => $galatFinal,
                ], 422);
            }

            return redirect()
                ->route('dashboard.undangan.tamu', $undangan)
                ->withErrors(['nama' => $galatFinal]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'pesan' => "Kategori \"{$kategori->nama}\" ditambahkan.",
                'kategori' => [
                    'id' => $kategori->id,
                    'nama' => $kategori->nama,
                    'warna' => $kategori->warna,
                    'url_hapus' => route('dashboard.tamu.kategori.hapus', [$undangan, $kategori], false),
                ],
            ], 201);
        }

        return redirect()
            ->route('dashboard.undangan.tamu', $undangan)
            ->with('sukses', "Kategori \"{$kategori->nama}\" ditambahkan.");
    }

    public function hapusKategoriTamu(Request $request, Undangan $undangan, KategoriTamu $kategori): JsonResponse|RedirectResponse
    {
        Gate::authorize('kelola', $undangan);

        if ($terkunci = $this->responsJikaTamuRsvpTerkunci($request, $undangan)) {
            return $terkunci;
        }

        if ($kategori->undangan_id !== $undangan->id) {
            abort(404);
        }

        $idTerhapus = $kategori->id;
        $namaTerhapus = $kategori->nama;
        $kategori->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'id' => $idTerhapus,
                'pesan' => "Kategori \"{$namaTerhapus}\" dihapus.",
            ]);
        }

        return redirect()
            ->route('dashboard.undangan.tamu', $undangan)
            ->with('sukses', "Kategori \"{$namaTerhapus}\" dihapus.");
    }

    private function ambilKategoriTamuValidId(Undangan $undangan, mixed $idMentah): ?int
    {
        if ($idMentah === null || $idMentah === '') {
            return null;
        }

        $id = (int) $idMentah;
        if ($id <= 0) {
            return null;
        }

        return KategoriTamu::where('undangan_id', $undangan->id)
            ->where('id', $id)
            ->value('id');
    }

    public function simpanTemplatePesanTamu(Request $request, Undangan $undangan): RedirectResponse|JsonResponse
    {
        Gate::authorize('kelola', $undangan);

        if ($terkunci = $this->responsJikaTamuRsvpTerkunci($request, $undangan)) {
            return $terkunci;
        }

        $tervalidasi = $request->validate([
            'template_pesan_wa' => ['required', 'string', 'max:2500'],
        ], [
            'template_pesan_wa.required' => 'Isi template pesan tidak boleh kosong.',
            'template_pesan_wa.max' => 'Template pesan maksimal 2.500 karakter.',
        ]);

        $isiBersih = str_replace(["\r\n", "\r"], "\n", trim((string) $tervalidasi['template_pesan_wa']));

        if (! str_contains($isiBersih, '{nama}') || ! str_contains($isiBersih, '{link}')) {
            $pesanGalat = 'Template pesan wajib menyertakan kode {nama} dan {link}.';

            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'pesan' => $pesanGalat,
                    'errors' => [
                        'template_pesan_wa' => [$pesanGalat],
                    ],
                ], 422);
            }

            return redirect()
                ->route('dashboard.undangan.tamu', $undangan)
                ->withErrors(['template_pesan_wa' => $pesanGalat]);
        }

        DB::transaction(static function () use ($undangan, $isiBersih): void {
            $terkunci = Undangan::whereKey($undangan->id)->lockForUpdate()->firstOrFail();
            $pengaturan = array_replace_recursive(Undangan::pengaturanBawaan(), $terkunci->pengaturan ?? []);
            $pengaturan['template_pesan_wa'] = $isiBersih;
            $terkunci->pengaturan = $pengaturan;
            $terkunci->save();
        });

        $undangan->refresh();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'pesan' => 'Template pesan WhatsApp berhasil disimpan.',
                'template_pesan_wa' => $undangan->templatePesanWa(),
            ]);
        }

        return redirect()
            ->route('dashboard.undangan.tamu', $undangan)
            ->with('sukses', 'Template pesan WhatsApp berhasil disimpan.');
    }

    public function unduhTemplateCsvTamu(Request $request, Undangan $undangan): Response|RedirectResponse|JsonResponse
    {
        Gate::authorize('kelola', $undangan);

        if ($terkunci = $this->responsJikaTamuRsvpTerkunci($request, $undangan)) {
            return $terkunci;
        }

        return response(EksporSpreadsheetTamu::contohCsv(), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template-import-tamu-sesitemu.csv"',
        ]);
    }

    public function eksporTamu(Request $request, Undangan $undangan): Response|StreamedResponse|BinaryFileResponse|RedirectResponse|JsonResponse
    {
        Gate::authorize('kelola', $undangan);

        if ($terkunci = $this->responsJikaTamuRsvpTerkunci($request, $undangan)) {
            return $terkunci;
        }

        $format = Str::lower((string) $request->query('format', 'csv'));
        if (! in_array($format, ['csv', 'xlsx'], true)) {
            $format = 'csv';
        }

        return $this->imporTamu->ekspor($undangan, $format);
    }

    public function tandaiStatusKirimTamu(Request $request, Undangan $undangan, TamuUndangan $tamu): RedirectResponse|JsonResponse
    {
        Gate::authorize('kelola', $undangan);

        if ($terkunci = $this->responsJikaTamuRsvpTerkunci($request, $undangan)) {
            return $terkunci;
        }

        if ($tamu->undangan_id !== $undangan->id) {
            abort(404);
        }

        $terkirim = $request->boolean('terkirim', true);

        $tamu->update([
            'dikirim_pada' => $terkirim ? ($tamu->dikirim_pada ?? now()) : null,
        ]);

        $tamu->refresh();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'id' => $tamu->id,
                'sudah_dikirim' => $tamu->sudahDikirim(),
                'dikirim_pada_label' => $tamu->dikirim_pada
                    ? $tamu->dikirim_pada->locale('id')->translatedFormat('d M, H:i')
                    : null,
            ]);
        }

        return redirect()
            ->route('dashboard.undangan.tamu', $undangan)
            ->with('sukses', $terkirim ? "Tamu \"{$tamu->nama_tamu}\" ditandai sudah dikirim." : "Status kirim tamu \"{$tamu->nama_tamu}\" direset ke Belum Dikirim.");
    }

    public function hapusTamu(Request $request, Undangan $undangan, TamuUndangan $tamu): RedirectResponse|JsonResponse
    {
        Gate::authorize('kelola', $undangan);

        if ($terkunci = $this->responsJikaTamuRsvpTerkunci($request, $undangan)) {
            return $terkunci;
        }

        if ($tamu->undangan_id !== $undangan->id) {
            abort(404);
        }

        $namaTamu = $tamu->nama_tamu;
        $tamu->delete();

        return redirect()
            ->route('dashboard.undangan.tamu', $undangan)
            ->with('sukses', "Tamu \"{$namaTamu}\" berhasil dihapus dari daftar sebar.");
    }

    public function hapusUcapan(Request $request, Undangan $undangan, BukuTamu $ucapan): RedirectResponse|JsonResponse
    {
        Gate::authorize('kelola', $undangan);

        if ($terkunci = $this->responsJikaTamuRsvpTerkunci($request, $undangan)) {
            return $terkunci;
        }

        if ($ucapan->undangan_id !== $undangan->id) {
            abort(404);
        }

        $ucapan->delete();

        return redirect()
            ->route('dashboard.undangan.rsvp', $undangan)
            ->with('sukses', 'Ucapan buku tamu berhasil dihapus.');
    }

    public function cekPromo(
        Request $request,
        Undangan $undangan,
        LayananTransaksiService $layanan
    ): JsonResponse {
        Gate::authorize('kelola', $undangan);

        $tervalidasi = $request->validate([
            'paket' => ['required', Rule::in(['mandiri', 'terima_beres'])],
            'tema_id' => ['nullable', 'integer', Rule::exists('tema', 'id')->where('aktif', true)],
            'kode_promo' => ['nullable', 'string', 'max:40'],
        ]);

        $penawaran = $this->hitungPenawaranTransaksi($undangan, $tervalidasi, $layanan);
        if (isset($penawaran['error_message'])) {
            return response()->json([
                'valid' => false,
                'field' => $penawaran['error_field'],
                'pesan' => $penawaran['error_message'],
            ], 422);
        }

        $promo = $penawaran['promo'];
        $rincian = $penawaran['rincian'];

        return response()->json([
            'valid' => true,
            'kode' => $promo?->kode,
            'nama_promo' => $promo?->nama_promo,
            'label_diskon' => $promo?->labelDiskon(),
            'harga_tema' => $rincian['harga_tema'],
            'biaya_jasa' => $rincian['biaya_jasa'],
            'potongan_promo' => $rincian['potongan_promo'],
            'total_bayar' => $rincian['total_bayar'],
            'perlu_bukti' => $rincian['total_bayar'] > 0,
            'pesan' => $promo
                ? "Voucher {$promo->kode} ({$promo->nama_promo}) berhasil diterapkan!"
                : 'Rincian pembayaran tanpa kode promo.',
        ]);
    }

    public function ajukanTransaksi(
        Request $request,
        Undangan $undangan,
        LayananTransaksiService $layanan
    ): RedirectResponse {
        Gate::authorize('kelola', $undangan);

        $dariDashboard = $request->input('asal_halaman') === 'dashboard';
        if ($dariDashboard) {
            $request->session()->flash('buka_aktivasi_undangan_id', $undangan->id);
        }

        if ($undangan->sudahAktifPublik()) {
            return back()
                ->withErrors(['pembayaran' => 'Undangan ini sudah aktif sehingga tidak perlu mengajukan pembayaran lagi.'])
                ->with('tab_aktif', 'aktivasi');
        }

        $transaksiMenunggu = $undangan->transaksiMenungguVerifikasi();
        if ($transaksiMenunggu !== null) {
            return back()
                ->withErrors([
                    'pembayaran' => "Bukti pembayaran untuk invoice {$transaksiMenunggu->kode_invoice} sudah dikirim dan sedang menunggu verifikasi Admin. Mohon tunggu hingga verifikasi selesai.",
                ])
                ->with('tab_aktif', 'aktivasi');
        }

        $tervalidasi = $request->validate([
            'paket' => ['required', Rule::in(['mandiri', 'terima_beres'])],
            'tema_id' => ['nullable', 'integer', Rule::exists('tema', 'id')->where('aktif', true)],
            'kode_promo' => ['nullable', 'string', 'max:40'],
            'bukti_pembayaran' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096', BerkasUnggahanAman::gambar(4096)],
        ], [
            'paket.required' => 'Silakan pilih paket aktivasi undangan.',
            'tema_id.exists' => 'Tema yang dipilih sedang tidak aktif.',
            'bukti_pembayaran.image' => 'Bukti pembayaran harus berupa file gambar (JPG/PNG/WebP).',
            'bukti_pembayaran.max' => 'Ukuran gambar bukti pembayaran maksimal 4 MB.',
        ]);

        $penawaran = $this->hitungPenawaranTransaksi($undangan, $tervalidasi, $layanan);
        if (isset($penawaran['error_message'])) {
            return back()
                ->withErrors([$penawaran['error_field'] => $penawaran['error_message']])
                ->withInput()
                ->with('tab_aktif', 'aktivasi');
        }

        if ($penawaran['rincian']['total_bayar'] > 0 && ! $request->hasFile('bukti_pembayaran')) {
            return back()
                ->withErrors(['bukti_pembayaran' => 'Bukti transfer wajib diunggah sebelum mengajukan aktivasi.'])
                ->withInput()
                ->with('tab_aktif', 'aktivasi');
        }

        $undangan->loadMissing('pengguna');
        $pemilikUndangan = $undangan->pengguna ?? $request->user();

        $transaksi = $layanan->buatTransaksi(
            $undangan,
            $pemilikUndangan,
            $penawaran['tema'],
            $tervalidasi['paket'],
            $penawaran['promo'],
            $request->file('bukti_pembayaran'),
            false,
            null,
            null,
            true
        );

        $pesanSukses = "Order {$transaksi->kode_invoice} berhasil diajukan dengan total " . Tema::formatRupiah($transaksi->total_bayar) . ' dan menunggu verifikasi Admin.';

        if ($dariDashboard) {
            return redirect()
                ->route('dashboard.index')
                ->with('buka_aktivasi_undangan_id', $undangan->id)
                ->with('sukses', $pesanSukses);
        }

        return redirect()
            ->route('dashboard.undangan.kelola', $undangan)
            ->with('tab_aktif', 'aktivasi')
            ->with('sukses', $pesanSukses);
    }

    /**
     * Evaluasi tema, promo, dan rincian biaya aktivasi undangan secara seragam.
     *
     * @param  array<string, mixed>  $tervalidasi
     * @return array<string, mixed>
     */
    private function hitungPenawaranTransaksi(
        Undangan $undangan,
        array $tervalidasi,
        LayananTransaksiService $layanan
    ): array {
        $tema = isset($tervalidasi['tema_id'])
            ? Tema::findOrFail((int) $tervalidasi['tema_id'])
            : $undangan->tema;

        if (! $tema) {
            return [
                'error_field' => 'paket',
                'error_message' => 'Tema undangan belum dipilih.',
            ];
        }

        $hasilPromo = $layanan->validasiKodePromo($tervalidasi['kode_promo'] ?? null);
        if ($hasilPromo['error'] !== null) {
            return [
                'error_field' => 'kode_promo',
                'error_message' => $hasilPromo['error'],
            ];
        }

        return [
            'tema' => $tema,
            'promo' => $hasilPromo['promo'],
            'rincian' => $layanan->hitungRincian($tema, $tervalidasi['paket'], $hasilPromo['promo']),
        ];
    }

    public function unggahBuktiTransaksi(
        Request $request,
        Transaksi $transaksi,
        LayananTransaksiService $layanan
    ): RedirectResponse {
        abort_if($transaksi->undangan === null, 404);
        Gate::authorize('kelola', $transaksi->undangan);

        $dariDashboard = $request->input('asal_halaman') === 'dashboard';
        if ($dariDashboard) {
            $request->session()->flash('buka_aktivasi_undangan_id', $transaksi->undangan_id);
        }

        if ($transaksi->status !== 'menunggu_pembayaran' || $transaksi->bukti_pembayaran !== null) {
            return back()
                ->withErrors([
                    'bukti_pembayaran' => "Bukti pembayaran untuk invoice {$transaksi->kode_invoice} sudah dikirim dan tidak dapat diunggah ulang.",
                ])
                ->with('tab_aktif', 'aktivasi');
        }

        $request->validate([
            'bukti_pembayaran' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096', BerkasUnggahanAman::gambar(4096)],
        ], [
            'bukti_pembayaran.required' => 'Pilih file gambar bukti pembayaran terlebih dahulu.',
            'bukti_pembayaran.image' => 'Bukti pembayaran harus berupa gambar.',
        ]);

        try {
            $layanan->unggahBukti($transaksi, $request->file('bukti_pembayaran'));
        } catch (DomainException $e) {
            return back()
                ->withErrors(['bukti_pembayaran' => $e->getMessage()])
                ->with('tab_aktif', 'aktivasi');
        }

        $pesanSukses = "Bukti pembayaran untuk invoice {$transaksi->kode_invoice} berhasil diunggah.";

        if ($dariDashboard) {
            return redirect()
                ->route('dashboard.index')
                ->with('buka_aktivasi_undangan_id', $transaksi->undangan_id)
                ->with('sukses', $pesanSukses);
        }

        return redirect()
            ->route('dashboard.undangan.kelola', $transaksi->undangan)
            ->with('tab_aktif', 'aktivasi')
            ->with('sukses', $pesanSukses);
    }
}

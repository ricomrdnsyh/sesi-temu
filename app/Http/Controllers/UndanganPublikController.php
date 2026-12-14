<?php

namespace App\Http\Controllers;

use App\Models\BukuTamu;
use App\Models\TamuUndangan;
use App\Models\Undangan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UndanganPublikController extends Controller
{
    public const JUMLAH_UCAPAN_PER_HALAMAN = 25;

    public function tampil(string $slug, Request $request): View
    {
        $undangan = Undangan::muatPublikTercache($slug, self::JUMLAH_UCAPAN_PER_HALAMAN);

        if ($undangan === null) {
            abort(404);
        }

        if ($undangan->sudahKedaluwarsa()) {
            return view('undangan-kedaluwarsa', [
                'undangan' => $undangan,
            ]);
        }

        if (! $undangan->status_publikasi && ! $undangan->bolehDipratinjauOleh($request->user())) {
            return view('undangan-belum-aktif', [
                'undangan' => $undangan,
            ]);
        }

        // Untuk undangan draft (pratinjau pemilik/admin) yang belum di-cache, muat relasi secara langsung.
        if (! $undangan->relationLoaded('daftarAcara')) {
            $undangan->load([
                'daftarAcara',
                'daftarGaleri',
                'daftarAmplop',
                'bukuTamu' => static fn ($q) => $q->limit(self::JUMLAH_UCAPAN_PER_HALAMAN),
            ])->loadCount('bukuTamu');
        }

        $kodeTamu = Str::limit(trim((string) $request->query('g', '')), 32, '');
        $namaTamu = Str::limit(trim((string) $request->query('to', '')), 100, '');

        $tamuTerdeteksi = null;
        if ($kodeTamu !== '') {
            $tamuTerdeteksi = TamuUndangan::where('undangan_id', $undangan->id)
                ->where('kode_tamu', $kodeTamu)
                ->first();
        } elseif ($namaTamu !== '') {
            $tamuTerdeteksi = TamuUndangan::where('undangan_id', $undangan->id)
                ->where('nama_tamu', $namaTamu)
                ->first();

            // MySQL/MariaDB collation sudah case-insensitive; fallback LOWER() hanya untuk SQLite/PostgreSQL
            if (
                $tamuTerdeteksi === null
                && in_array(DB::connection()->getDriverName(), ['sqlite', 'pgsql'], true)
            ) {
                $tamuTerdeteksi = TamuUndangan::where('undangan_id', $undangan->id)
                    ->whereRaw('LOWER(nama_tamu) = ?', [Str::lower($namaTamu)])
                    ->first();
            }
        }

        if ($namaTamu === '' && $tamuTerdeteksi !== null) {
            $namaTamu = Str::limit((string) $tamuTerdeteksi->nama_tamu, 100, '');
        }

        if ($namaTamu === '') {
            $namaTamu = 'Tamu Undangan';
        }

        $adalahPratinjauEmbed = $request->boolean('embed') || $request->has('_preview');

        if (! $adalahPratinjauEmbed && $tamuTerdeteksi !== null && $undangan->sudahAktifPublik() && ! $this->adalahBotPratinjau($request->userAgent())) {
            $tamuTerdeteksi->catatkanDibuka();
        }

        $lokasiView = $undangan->tema?->lokasi_view ?: 'tema.classic-floral.index';
        $totalBukuTamu = (int) $undangan->buku_tamu_count;

        return view($lokasiView, [
            'undangan' => $undangan,
            'namaTamu' => $namaTamu,
            'modeDemo' => false,
            'modePratinjau' => ! $undangan->status_publikasi,
            'modePratinjauIframe' => $adalahPratinjauEmbed,
            'totalBukuTamu' => $totalBukuTamu,
            'adaLebihBanyakUcapan' => $totalBukuTamu > $undangan->bukuTamu->count(),
        ]);
    }

    /**
     * Endpoint JSON terpaginasi untuk tombol "Muat Lebih Banyak" ucapan tamu pada undangan aktif.
     */
    public function daftarUcapan(string $slug, Request $request): JsonResponse
    {
        $undangan = Undangan::where('slug', $slug)->firstOrFail();

        if ($undangan->sudahKedaluwarsa() || (! $undangan->status_publikasi && ! $undangan->bolehDipratinjauOleh($request->user()))) {
            abort(403, 'Undangan tidak tersedia.');
        }

        $halaman = max(1, (int) $request->query('page', 1));
        $paginasi = $undangan->bukuTamu()
            ->paginate(self::JUMLAH_UCAPAN_PER_HALAMAN, ['id', 'nama_tamu', 'status_kehadiran', 'jumlah_tamu', 'ucapan_doa', 'created_at'], 'page', $halaman);

        return response()->json([
            'ok' => true,
            'page' => $paginasi->currentPage(),
            'has_more' => $paginasi->hasMorePages(),
            'total' => $paginasi->total(),
            'items' => $paginasi->getCollection()->map(static fn(BukuTamu $ucapan): array => [
                'id' => (int) $ucapan->id,
                'nama_tamu' => (string) $ucapan->nama_tamu,
                'status_kehadiran' => (string) $ucapan->status_kehadiran,
                'jumlah_tamu' => (int) ($ucapan->jumlah_tamu ?? 1),
                'ucapan_doa' => (string) $ucapan->ucapan_doa,
                'waktu' => $ucapan->created_at
                    ? $ucapan->created_at->locale('id')->diffForHumans()
                    : 'Baru saja',
            ])->values()->all(),
        ]);
    }

    private function adalahBotPratinjau(?string $userAgent): bool
    {
        if (! is_string($userAgent) || trim($userAgent) === '') {
            return false;
        }

        $ua = Str::lower($userAgent);
        foreach (
            [
                'whatsapp',
                'facebookexternalhit',
                'facebot',
                'twitterbot',
                'telegrambot',
                'discordbot',
                'slackbot',
                'linkedinbot',
                'googlebot',
                'bingbot',
                'applebot',
                'pinterest',
                'embedly',
                'skypeuripreview',
                'headlesschrome',
                'lighthouse',
                'curl/',
                'wget/',
                'python-requests',
                'crawler',
                'spider',
            ] as $tandaBot
        ) {
            if (str_contains($ua, $tandaBot)) {
                return true;
            }
        }

        return false;
    }

    public function simpanUcapan(string $slug, Request $request): RedirectResponse
    {
        $undangan = Undangan::where('slug', $slug)->firstOrFail();

        if ($undangan->sudahKedaluwarsa()) {
            abort(403, 'Masa aktif undangan telah berakhir.');
        }

        if (! $undangan->status_publikasi) {
            abort(403, 'Undangan belum aktif. Fitur RSVP dan ucapan hanya tersedia setelah undangan diaktifkan.');
        }

        $tervalidasi = $request->validate([
            'nama_tamu' => ['required', 'string', 'max:100'],
            'status_kehadiran' => ['required', Rule::in(['hadir', 'tidak_hadir', 'ragu'])],
            'jumlah_tamu' => ['nullable', 'required_if:status_kehadiran,hadir', 'integer', 'min:1', 'max:20'],
            'ucapan_doa' => ['required', 'string', 'max:1000'],
        ], [
            'nama_tamu.required' => 'Nama tamu wajib diisi.',
            'status_kehadiran.required' => 'Konfirmasi kehadiran wajib dipilih.',
            'jumlah_tamu.required_if' => 'Jumlah tamu wajib diisi jika memilih hadir.',
            'ucapan_doa.required' => 'Ucapan & doa restu wajib diisi.',
        ]);

        BukuTamu::create([
            'undangan_id' => $undangan->id,
            'nama_tamu' => trim($tervalidasi['nama_tamu']),
            'status_kehadiran' => $tervalidasi['status_kehadiran'],
            'jumlah_tamu' => $tervalidasi['status_kehadiran'] === 'hadir'
                ? (int) ($tervalidasi['jumlah_tamu'] ?? 1)
                : 0,
            'ucapan_doa' => trim($tervalidasi['ucapan_doa']),
        ]);

        return back()->with('sukses_ucapan', 'Terima kasih! Konfirmasi kehadiran dan ucapan doa Anda telah tersimpan.');
    }
}

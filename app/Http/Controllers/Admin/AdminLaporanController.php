<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BukuTamu;
use App\Models\Pengguna;
use App\Models\Tema;
use App\Models\Transaksi;
use App\Models\Undangan;
use App\Support\EksporSpreadsheetTamu;
use App\Support\PembuatPdfLaporan;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminLaporanController extends Controller
{
    public function index(Request $request): View
    {
        $bulanTerpilih = $this->parseBulanFilter($request);

        return view('admin.laporan.index', $this->kumpulkanDataLaporan($bulanTerpilih, false));
    }

    public function eksporPdf(Request $request): Response
    {
        $bulanTerpilih = $this->parseBulanFilter($request);
        $dataLaporan = $this->kumpulkanDataLaporan($bulanTerpilih, true);

        $queryTransaksi = Transaksi::query();
        if ($bulanTerpilih !== null) {
            $queryTransaksi->whereBetween('created_at', [
                $bulanTerpilih->copy()->startOfMonth(),
                $bulanTerpilih->copy()->endOfMonth(),
            ]);
        }

        $dataLaporan['totalTransaksiPdf'] = (clone $queryTransaksi)->count();
        $daftarTransaksi = $queryTransaksi
            ->with(['pengguna:id,nama', 'tema:id,nama_tema'])
            ->latest()
            ->limit(PembuatPdfLaporan::MAKS_BARIS_TRANSAKSI)
            ->get(['id', 'kode_invoice', 'pengguna_id', 'tema_id', 'paket', 'total_bayar', 'status', 'created_at']);

        $kontenPdf = PembuatPdfLaporan::buat($dataLaporan, $daftarTransaksi);
        $namaFile = $bulanTerpilih
            ? 'laporan-sesitemu-'.$bulanTerpilih->format('Y-m').'.pdf'
            : 'laporan-sesitemu-'.now()->format('Y-m-d').'.pdf';

        return response($kontenPdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$namaFile.'"',
            'Content-Length' => (string) strlen($kontenPdf),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function kumpulkanDataLaporan(?Carbon $bulanTerpilih, bool $untukPdf = false): array
    {
        $sedangFilterBulan = $bulanTerpilih !== null;
        $bulanAcuan = $bulanTerpilih ? $bulanTerpilih->copy() : now()->startOfMonth();
        $awalBulanAcuan = $bulanAcuan->copy()->startOfMonth();
        $akhirBulanAcuan = $bulanAcuan->copy()->endOfMonth();
        $awalSql = $awalBulanAcuan->format('Y-m-d H:i:s');
        $akhirSql = $akhirBulanAcuan->format('Y-m-d H:i:s');

        // 1 kueri agregat tunggal untuk seluruh KPI transaksi (semua waktu + periode terpilih)
        $agregatTrx = DB::table('transaksi')
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN status = ? THEN total_bayar ELSE 0 END), 0) as omzet_semua, '
                .'SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as lunas_semua, '
                .'COALESCE(SUM(CASE WHEN status = ? AND created_at BETWEEN ? AND ? THEN total_bayar ELSE 0 END), 0) as omzet_periode, '
                .'SUM(CASE WHEN status = ? AND created_at BETWEEN ? AND ? THEN 1 ELSE 0 END) as lunas_periode, '
                .'COALESCE(SUM(CASE WHEN status IN (?, ?)'.($sedangFilterBulan ? ' AND created_at BETWEEN ? AND ?' : '').' THEN total_bayar ELSE 0 END), 0) as nominal_pending, '
                .'SUM(CASE WHEN status = ? AND paket = ?'.($sedangFilterBulan ? ' AND created_at BETWEEN ? AND ?' : '').' THEN 1 ELSE 0 END) as jumlah_mandiri, '
                .'SUM(CASE WHEN status = ? AND paket = ?'.($sedangFilterBulan ? ' AND created_at BETWEEN ? AND ?' : '').' THEN 1 ELSE 0 END) as jumlah_terima_beres',
                $sedangFilterBulan
                    ? [
                        'lunas', 'lunas',
                        'lunas', $awalSql, $akhirSql,
                        'lunas', $awalSql, $akhirSql,
                        'menunggu_pembayaran', 'menunggu_verifikasi', $awalSql, $akhirSql,
                        'lunas', 'mandiri', $awalSql, $akhirSql,
                        'lunas', 'terima_beres', $awalSql, $akhirSql,
                    ]
                    : [
                        'lunas', 'lunas',
                        'lunas', $awalSql, $akhirSql,
                        'lunas', $awalSql, $akhirSql,
                        'menunggu_pembayaran', 'menunggu_verifikasi',
                        'lunas', 'mandiri',
                        'lunas', 'terima_beres',
                    ]
            )
            ->first();

        $totalOmzetSemua = (int) ($agregatTrx->omzet_semua ?? 0);
        $transaksiLunasSemuaCount = (int) ($agregatTrx->lunas_semua ?? 0);
        $omzetBulanIni = (int) ($agregatTrx->omzet_periode ?? 0);
        $transaksiLunasPeriodeCount = (int) ($agregatTrx->lunas_periode ?? 0);

        $totalOmzet = $sedangFilterBulan ? $omzetBulanIni : $totalOmzetSemua;
        $transaksiLunasCount = $sedangFilterBulan ? $transaksiLunasPeriodeCount : $transaksiLunasSemuaCount;
        $rataRataOrder = $transaksiLunasCount > 0 ? (int) round($totalOmzet / $transaksiLunasCount) : 0;

        $nominalPending = (int) ($agregatTrx->nominal_pending ?? 0);
        $transaksiMandiri = (int) ($agregatTrx->jumlah_mandiri ?? 0);
        $transaksiTerimaBeres = (int) ($agregatTrx->jumlah_terima_beres ?? 0);

        $temaTerlaris = $sedangFilterBulan
            ? Tema::withCount([
                'undangan' => static fn ($query) => $query->whereBetween('created_at', [$awalBulanAcuan, $akhirBulanAcuan]),
            ])->orderByDesc('undangan_count')->orderBy('id')->get()
            : Tema::withCount('undangan')->orderByDesc('undangan_count')->orderBy('id')->get();

        $distribusiKategori = collect(Tema::KATEGORI_TERSEDIA)->map(function (string $label, string $kode) use ($temaTerlaris): array {
            $temaDiKategori = $temaTerlaris->filter(fn (Tema $tema): bool => $tema->kategoriKode() === $kode);

            return [
                'kode' => $kode,
                'label' => $label,
                'jumlah_tema' => $temaDiKategori->count(),
                'jumlah_undangan' => (int) $temaDiKategori->sum('undangan_count'),
            ];
        });

        // Tren 6 bulan menggunakan SQL GROUP BY langsung di database (skala ratusan ribu baris tanpa muat ke PHP)
        $batasAwal6Bulan = $bulanAcuan->copy()->subMonths(5)->startOfMonth();
        $batasAkhir6Bulan = $bulanAcuan->copy()->endOfMonth();
        $ekspresiBulan = $this->ekspresiFormatBulanSql('created_at');

        $undanganPerBulan = DB::table('undangan')
            ->selectRaw("{$ekspresiBulan} as bulan, COUNT(*) as total")
            ->whereBetween('created_at', [$batasAwal6Bulan, $batasAkhir6Bulan])
            ->groupByRaw($ekspresiBulan)
            ->pluck('total', 'bulan');

        $omzetPerBulan = DB::table('transaksi')
            ->selectRaw("{$ekspresiBulan} as bulan, COALESCE(SUM(total_bayar), 0) as total")
            ->where('status', 'lunas')
            ->whereBetween('created_at', [$batasAwal6Bulan, $batasAkhir6Bulan])
            ->groupByRaw($ekspresiBulan)
            ->pluck('total', 'bulan');

        $rekapBulanan = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = $bulanAcuan->copy()->subMonths($i);
            $kunciBulan = $bulan->format('Y-m');

            $rekapBulanan[] = [
                'kode' => $kunciBulan,
                'label' => $bulan->translatedFormat('M Y'),
                'undangan' => (int) ($undanganPerBulan[$kunciBulan] ?? 0),
                'omzet' => (int) ($omzetPerBulan[$kunciBulan] ?? 0),
            ];
        }

        $totalClient = $sedangFilterBulan
            ? Pengguna::where('peran', 'client')->whereBetween('created_at', [$awalBulanAcuan, $akhirBulanAcuan])->count()
            : Pengguna::where('peran', 'client')->count();
        $totalUndangan = $sedangFilterBulan
            ? Undangan::whereBetween('created_at', [$awalBulanAcuan, $akhirBulanAcuan])->count()
            : Undangan::count();
        $totalUcapan = $sedangFilterBulan
            ? BukuTamu::whereBetween('created_at', [$awalBulanAcuan, $akhirBulanAcuan])->count()
            : BukuTamu::count();

        $undanganAkanKedaluwarsa = $untukPdf
            ? collect()
            : Undangan::with(['pengguna:id,nama,nomor_wa', 'tema:id,nama_tema'])
                ->where('status_publikasi', true)
                ->whereNotNull('berlaku_sampai')
                ->where('berlaku_sampai', '<=', now()->addDays(14))
                ->orderBy('berlaku_sampai')
                ->limit(100)
                ->get(['id', 'pengguna_id', 'tema_id', 'slug', 'nama_panggilan_pria', 'nama_panggilan_wanita', 'berlaku_sampai']);

        $daftarTahun = [];
        if (! $untukPdf) {
            $tahunSekarang = (int) now()->year;
            $tahunTertua = collect([
                Transaksi::min('created_at'),
                Undangan::min('created_at'),
            ])->filter()->map(fn ($tanggal): int => (int) Carbon::parse($tanggal)->year)->min() ?? $tahunSekarang;

            $tahunAwal = min($tahunTertua, $tahunSekarang - 2, (int) $bulanAcuan->year);
            $tahunAkhir = max($tahunSekarang, (int) $bulanAcuan->year);
            $daftarTahun = range($tahunAkhir, $tahunAwal);
        }

        return [
            'totalOmzet' => $totalOmzet,
            'omzetBulanIni' => $omzetBulanIni,
            'rataRataOrder' => $rataRataOrder,
            'nominalPending' => $nominalPending,
            'transaksiLunasCount' => $transaksiLunasCount,
            'transaksiLunasSemuaCount' => $transaksiLunasSemuaCount,
            'transaksiLunasPeriodeCount' => $transaksiLunasPeriodeCount,
            'transaksiMandiri' => $transaksiMandiri,
            'transaksiTerimaBeres' => $transaksiTerimaBeres,
            'totalClient' => $totalClient,
            'totalUndangan' => $totalUndangan,
            'totalUcapan' => $totalUcapan,
            'temaTerlaris' => $temaTerlaris,
            'distribusiKategori' => $distribusiKategori,
            'rekapBulanan' => $rekapBulanan,
            'undanganAkanKedaluwarsa' => $undanganAkanKedaluwarsa,
            'sedangFilterBulan' => $sedangFilterBulan,
            'bulanFilter' => $bulanTerpilih?->format('Y-m'),
            'bulanAngkaDipilih' => $bulanTerpilih?->format('m') ?? '',
            'tahunDipilih' => (int) $bulanAcuan->year,
            'daftarTahun' => $daftarTahun,
            'labelBulanAcuan' => $bulanAcuan->translatedFormat('F Y'),
            'labelBulanAcuanPendek' => $bulanAcuan->translatedFormat('M Y'),
            'rentang6BulanLabel' => $batasAwal6Bulan->translatedFormat('M Y').' – '.$bulanAcuan->translatedFormat('M Y'),
        ];
    }

    public function eksporCsv(Request $request): StreamedResponse
    {
        $bulanTerpilih = $this->parseBulanFilter($request);
        $namaFile = $bulanTerpilih
            ? 'laporan-transaksi-sesitemu-'.$bulanTerpilih->format('Y-m').'.csv'
            : 'laporan-transaksi-sesitemu-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($bulanTerpilih): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'Kode Invoice',
                'Tanggal',
                'Client',
                'Email',
                'Slug Undangan',
                'Tema',
                'Paket',
                'Harga Tema',
                'Biaya Jasa',
                'Promo',
                'Potongan',
                'Total Bayar',
                'Status',
            ]);

            $query = Transaksi::with([
                'pengguna:id,nama,email',
                'undangan:id,slug',
                'tema:id,nama_tema',
                'promo:id,kode',
            ]);

            if ($bulanTerpilih !== null) {
                $query->whereBetween('created_at', [
                    $bulanTerpilih->copy()->startOfMonth(),
                    $bulanTerpilih->copy()->endOfMonth(),
                ]);
            }

            foreach ($query->lazyByIdDesc(500) as $transaksi) {
                fputcsv($handle, [
                    EksporSpreadsheetTamu::amankanSelCsv((string) $transaksi->kode_invoice),
                    $transaksi->created_at?->format('Y-m-d H:i:s') ?? '-',
                    EksporSpreadsheetTamu::amankanSelCsv((string) ($transaksi->pengguna?->nama ?? '-')),
                    EksporSpreadsheetTamu::amankanSelCsv((string) ($transaksi->pengguna?->email ?? '-')),
                    EksporSpreadsheetTamu::amankanSelCsv((string) ($transaksi->undangan?->slug ?? '-')),
                    EksporSpreadsheetTamu::amankanSelCsv((string) ($transaksi->tema?->nama_tema ?? '-')),
                    EksporSpreadsheetTamu::amankanSelCsv($transaksi->labelPaket()),
                    (int) $transaksi->harga_tema,
                    (int) $transaksi->biaya_jasa,
                    EksporSpreadsheetTamu::amankanSelCsv((string) ($transaksi->promo?->kode ?? '-')),
                    (int) $transaksi->potongan_promo,
                    (int) $transaksi->total_bayar,
                    EksporSpreadsheetTamu::amankanSelCsv($transaksi->labelStatus()),
                ]);
            }

            fclose($handle);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function ekspresiFormatBulanSql(string $kolom): string
    {
        return match (DB::connection()->getDriverName()) {
            'sqlite' => "strftime('%Y-%m', {$kolom})",
            'pgsql' => "to_char({$kolom}, 'YYYY-MM')",
            default => "DATE_FORMAT({$kolom}, '%Y-%m')",
        };
    }

    private function parseBulanFilter(Request $request): ?Carbon
    {
        $nilai = trim((string) $request->query('bulan', ''));

        if (preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', $nilai, $cocok) !== 1) {
            return null;
        }

        $tahun = (int) $cocok[1];
        $tahunMaks = (int) now()->year + 2;
        if ($tahun < 2020 || $tahun > $tahunMaks) {
            return null;
        }

        return Carbon::createFromFormat('Y-m-d', $nilai.'-01')->startOfMonth();
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BukuTamu;
use App\Models\Pengguna;
use App\Models\Tema;
use App\Models\Transaksi;
use App\Models\Undangan;
use App\Support\PembuatPdfLaporan;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminLaporanController extends Controller
{
    public function index(Request $request): View
    {
        $bulanTerpilih = $this->parseBulanFilter($request);

        return view('admin.laporan.index', $this->kumpulkanDataLaporan($bulanTerpilih));
    }

    public function eksporPdf(Request $request): Response
    {
        $bulanTerpilih = $this->parseBulanFilter($request);
        $dataLaporan = $this->kumpulkanDataLaporan($bulanTerpilih);

        $queryTransaksi = Transaksi::with(['pengguna', 'undangan', 'tema', 'promo'])->latest();
        if ($bulanTerpilih !== null) {
            $queryTransaksi->whereBetween('created_at', [
                $bulanTerpilih->copy()->startOfMonth(),
                $bulanTerpilih->copy()->endOfMonth(),
            ]);
        }

        $kontenPdf = PembuatPdfLaporan::buat($dataLaporan, $queryTransaksi->get());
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
    private function kumpulkanDataLaporan(?Carbon $bulanTerpilih): array
    {
        $sedangFilterBulan = $bulanTerpilih !== null;
        $bulanAcuan = $bulanTerpilih ? $bulanTerpilih->copy() : now()->startOfMonth();
        $awalBulanAcuan = $bulanAcuan->copy()->startOfMonth();
        $akhirBulanAcuan = $bulanAcuan->copy()->endOfMonth();

        $totalOmzetSemua = (int) Transaksi::where('status', 'lunas')->sum('total_bayar');
        $transaksiLunasSemuaCount = Transaksi::where('status', 'lunas')->count();

        $omzetBulanIni = (int) Transaksi::where('status', 'lunas')
            ->whereBetween('created_at', [$awalBulanAcuan, $akhirBulanAcuan])
            ->sum('total_bayar');
        $transaksiLunasPeriodeCount = Transaksi::where('status', 'lunas')
            ->whereBetween('created_at', [$awalBulanAcuan, $akhirBulanAcuan])
            ->count();

        // Saat filter bulan aktif, seluruh kartu KPI mengikuti bulan terpilih
        $totalOmzet = $sedangFilterBulan ? $omzetBulanIni : $totalOmzetSemua;
        $transaksiLunasCount = $sedangFilterBulan ? $transaksiLunasPeriodeCount : $transaksiLunasSemuaCount;
        $rataRataOrder = $transaksiLunasCount > 0 ? (int) round($totalOmzet / $transaksiLunasCount) : 0;

        $queryPending = Transaksi::whereIn('status', ['menunggu_pembayaran', 'menunggu_verifikasi']);
        $queryMandiri = Transaksi::where('status', 'lunas')->where('paket', 'mandiri');
        $queryTerimaBeres = Transaksi::where('status', 'lunas')->where('paket', 'terima_beres');

        if ($sedangFilterBulan) {
            $queryPending->whereBetween('created_at', [$awalBulanAcuan, $akhirBulanAcuan]);
            $queryMandiri->whereBetween('created_at', [$awalBulanAcuan, $akhirBulanAcuan]);
            $queryTerimaBeres->whereBetween('created_at', [$awalBulanAcuan, $akhirBulanAcuan]);
        }

        $nominalPending = (int) $queryPending->sum('total_bayar');
        $transaksiMandiri = $queryMandiri->count();
        $transaksiTerimaBeres = $queryTerimaBeres->count();

        $temaTerlaris = $sedangFilterBulan
            ? Tema::withCount([
                'undangan' => fn ($query) => $query->whereBetween('created_at', [$awalBulanAcuan, $akhirBulanAcuan]),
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

        $batasAwal6Bulan = $bulanAcuan->copy()->subMonths(5)->startOfMonth();
        $batasAkhir6Bulan = $bulanAcuan->copy()->endOfMonth();

        $undangan6Bulan = Undangan::whereBetween('created_at', [$batasAwal6Bulan, $batasAkhir6Bulan])
            ->get(['id', 'created_at']);
        $transaksi6Bulan = Transaksi::where('status', 'lunas')
            ->whereBetween('created_at', [$batasAwal6Bulan, $batasAkhir6Bulan])
            ->get(['id', 'total_bayar', 'created_at']);

        $rekapBulanan = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = $bulanAcuan->copy()->subMonths($i);
            $kunciBulan = $bulan->format('Y-m');

            $jumlahUndangan = $undangan6Bulan->filter(
                fn (Undangan $u): bool => $u->created_at?->format('Y-m') === $kunciBulan
            )->count();

            $omzet = (int) $transaksi6Bulan->filter(
                fn (Transaksi $t): bool => $t->created_at?->format('Y-m') === $kunciBulan
            )->sum('total_bayar');

            $rekapBulanan[] = [
                'kode' => $kunciBulan,
                'label' => $bulan->translatedFormat('M Y'),
                'undangan' => $jumlahUndangan,
                'omzet' => $omzet,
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

        $undanganAkanKedaluwarsa = Undangan::with(['pengguna', 'tema'])
            ->where('status_publikasi', true)
            ->whereNotNull('berlaku_sampai')
            ->where('berlaku_sampai', '<=', now()->addDays(14))
            ->orderBy('berlaku_sampai')
            ->get();

        $tahunSekarang = (int) now()->year;
        $tahunTertua = collect([
            Transaksi::min('created_at'),
            Undangan::min('created_at'),
        ])->filter()->map(fn ($tanggal): int => (int) Carbon::parse($tanggal)->year)->min() ?? $tahunSekarang;

        $tahunAwal = min($tahunTertua, $tahunSekarang - 2, (int) $bulanAcuan->year);
        $tahunAkhir = max($tahunSekarang, (int) $bulanAcuan->year);
        $daftarTahun = range($tahunAkhir, $tahunAwal);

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

            $query = Transaksi::with(['pengguna', 'undangan', 'tema', 'promo'])->latest();
            if ($bulanTerpilih !== null) {
                $query->whereBetween('created_at', [
                    $bulanTerpilih->copy()->startOfMonth(),
                    $bulanTerpilih->copy()->endOfMonth(),
                ]);
            }

            $query->chunk(200, function ($daftarTransaksi) use ($handle): void {
                foreach ($daftarTransaksi as $transaksi) {
                    fputcsv($handle, [
                        $transaksi->kode_invoice,
                        $transaksi->created_at?->format('Y-m-d H:i:s') ?? '-',
                        $transaksi->pengguna?->nama ?? '-',
                        $transaksi->pengguna?->email ?? '-',
                        $transaksi->undangan?->slug ?? '-',
                        $transaksi->tema?->nama_tema ?? '-',
                        $transaksi->labelPaket(),
                        $transaksi->harga_tema,
                        $transaksi->biaya_jasa,
                        $transaksi->promo?->kode ?? '-',
                        $transaksi->potongan_promo,
                        $transaksi->total_bayar,
                        $transaksi->labelStatus(),
                    ]);
                }
            });

            fclose($handle);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function parseBulanFilter(Request $request): ?Carbon
    {
        $nilai = trim((string) $request->query('bulan', ''));

        if (preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $nilai) !== 1) {
            return null;
        }

        return Carbon::createFromFormat('Y-m-d', $nilai.'-01')->startOfMonth();
    }
}

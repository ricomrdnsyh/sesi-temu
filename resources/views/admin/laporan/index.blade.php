@extends('admin.kerangka')

@section('judul', 'Laporan & Analitik — Admin SesiTemu')

@section('isi_admin')
@php
    $totalOmzet6Bulan = (int) collect($rekapBulanan)->sum('omzet');
    $totalUndangan6Bulan = (int) collect($rekapBulanan)->sum('undangan');
    $totalPaketLunas = $transaksiMandiri + $transaksiTerimaBeres;
    $persenMandiri = $totalPaketLunas > 0 ? (int) round(($transaksiMandiri / $totalPaketLunas) * 100) : 0;
    $persenTerimaBeres = $totalPaketLunas > 0 ? 100 - $persenMandiri : 0;
    $totalDipakaiKategori = max(1, (int) $distribusiKategori->sum('jumlah_undangan'));
    $totalTemaDipakai = max(1, (int) $temaTerlaris->sum('undangan_count'));

    $bulanTertinggi = collect($rekapBulanan)->sortByDesc('omzet')->first();
    $labelPuncakOmzet = ($bulanTertinggi && ($bulanTertinggi['omzet'] ?? 0) > 0)
        ? $bulanTertinggi['label']
        : '-';

    $daftarBulanIndonesia = [
        '01' => 'Januari',
        '02' => 'Februari',
        '03' => 'Maret',
        '04' => 'April',
        '05' => 'Mei',
        '06' => 'Juni',
        '07' => 'Juli',
        '08' => 'Agustus',
        '09' => 'September',
        '10' => 'Oktober',
        '11' => 'November',
        '12' => 'Desember',
    ];
    $urlEksporCsv = $sedangFilterBulan && $bulanFilter
        ? route('admin.laporan.ekspor', ['bulan' => $bulanFilter])
        : route('admin.laporan.ekspor');
    $urlEksporPdf = $sedangFilterBulan && $bulanFilter
        ? route('admin.laporan.ekspor-pdf', ['bulan' => $bulanFilter])
        : route('admin.laporan.ekspor-pdf');
@endphp

<div
    x-data="{
        modeGrafik: 'omzet',
        bulanPilih: @js($bulanAngkaDipilih),
        tahunPilih: @js((string) $tahunDipilih),
        urlLaporanBase: @js(route('admin.laporan.index')),
        dataBulan: [],
        indeksAktif: null,
        lebarView: 600,
        tinggiView: 232,
        padKiri: 64,
        padKanan: 24,
        padAtas: 18,
        padBawah: 36,
        init() {
            const el = document.getElementById('laporan-tren-data');
            if (el) {
                this.dataBulan = JSON.parse(el.textContent || '[]');
            }

            this.$el.addEventListener('click', (event) => {
                const tombol = event.target.closest('[data-salin-pesan-wa]');
                if (!tombol) {
                    return;
                }
                const teks = tombol.dataset.pesan || '';
                if (!teks) {
                    return;
                }
                this.salinPesanWa(teks);
            });
        },
        async salinPesanWa(teks) {
            try {
                if (navigator.clipboard?.writeText) {
                    await navigator.clipboard.writeText(teks);
                } else {
                    const area = document.createElement('textarea');
                    area.value = teks;
                    area.style.position = 'fixed';
                    area.style.opacity = '0';
                    document.body.appendChild(area);
                    area.select();
                    document.execCommand('copy');
                    document.body.removeChild(area);
                }
                window.Swal?.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Pesan WA disalin',
                    showConfirmButton: false,
                    timer: 1800,
                    timerProgressBar: true,
                });
            } catch {}
        },
        terapkanFilterPeriode(dariTahun = false) {
            if (!this.bulanPilih) {
                if (!dariTahun) {
                    window.location.href = this.urlLaporanBase;
                }
                return;
            }
            window.location.href = `${this.urlLaporanBase}?bulan=${this.tahunPilih}-${this.bulanPilih}`;
        },
        areaLebar() {
            return this.lebarView - this.padKiri - this.padKanan;
        },
        areaTinggi() {
            return this.tinggiView - this.padAtas - this.padBawah;
        },
        nilaiBaris(item) {
            return this.modeGrafik === 'omzet' ? Number(item.omzet || 0) : Number(item.undangan || 0);
        },
        skalaY() {
            const maksData = Math.max(0, ...this.dataBulan.map((d) => this.nilaiBaris(d)));
            if (this.modeGrafik === 'undangan') {
                const langkah = Math.max(1, Math.ceil(maksData / 3));
                const maks = langkah * 3;
                return { maks, ticks: [0, langkah, langkah * 2, maks] };
            }
            if (maksData <= 0) {
                return { maks: 75000, ticks: [0, 25000, 50000, 75000] };
            }
            const rawStep = maksData / 3;
            const pangkat = Math.pow(10, Math.floor(Math.log10(rawStep)));
            const norm = rawStep / pangkat;
            let faktor = 1;
            if (norm <= 1) faktor = 1;
            else if (norm <= 1.5) faktor = 1.5;
            else if (norm <= 2) faktor = 2;
            else if (norm <= 2.5) faktor = 2.5;
            else if (norm <= 5) faktor = 5;
            else faktor = 10;
            const langkah = Math.max(1000, Math.ceil((faktor * pangkat) / 1000) * 1000);
            const maks = langkah * 3;
            return { maks, ticks: [0, langkah, langkah * 2, maks] };
        },
        formatTickY(nilai) {
            if (this.modeGrafik === 'undangan') {
                return String(nilai);
            }
            if (nilai <= 0) return 'Rp 0';
            if (nilai >= 1000000) {
                const jt = nilai / 1000000;
                return 'Rp ' + (Number.isInteger(jt) ? jt : jt.toFixed(1).replace('.', ',')) + ' jt';
            }
            if (nilai >= 1000) {
                const rb = nilai / 1000;
                return 'Rp ' + (Number.isInteger(rb) ? rb : rb.toFixed(1).replace('.', ',')) + ' rb';
            }
            return 'Rp ' + nilai;
        },
        formatRupiah(nominal) {
            return 'Rp ' + Number(nominal || 0).toLocaleString('id-ID');
        },
        titikGrafik() {
            const n = this.dataBulan.length;
            if (n === 0) return [];
            const { maks } = this.skalaY();
            const baseline = this.tinggiView - this.padBawah;
            const tinggi = this.areaTinggi();
            const lebar = this.areaLebar();
            const stepX = n > 1 ? lebar / (n - 1) : 0;

            return this.dataBulan.map((item, idx) => {
                const nilai = this.nilaiBaris(item);
                const x = n > 1 ? this.padKiri + idx * stepX : this.padKiri + lebar / 2;
                const rasio = maks > 0 ? Math.min(1, nilai / maks) : 0;
                const y = baseline - rasio * tinggi;
                return {
                    idx,
                    x,
                    y,
                    nilai,
                    label: item.label,
                    labelPendek: String(item.label || '').split(' ')[0] || item.label,
                    omzet: Number(item.omzet || 0),
                    undangan: Number(item.undangan || 0),
                    tinggiBatang: Math.max(0, baseline - y),
                };
            });
        },
        posisiYTick(tick) {
            const { maks } = this.skalaY();
            const baseline = this.tinggiView - this.padBawah;
            const rasio = maks > 0 ? tick / maks : 0;
            return baseline - rasio * this.areaTinggi();
        },
        nilaiTick(idx) {
            return this.skalaY().ticks[idx] ?? 0;
        },
        posisiYTickIdx(idx) {
            return this.posisiYTick(this.nilaiTick(idx));
        },
        titikDi(idx) {
            return this.titikGrafik()[idx] ?? {
                idx,
                x: this.padKiri,
                y: this.tinggiView - this.padBawah,
                nilai: 0,
                label: '',
                labelPendek: '',
                omzet: 0,
                undangan: 0,
                tinggiBatang: 0,
            };
        },
        pathGaris() {
            const pts = this.titikGrafik();
            const n = pts.length;
            if (n === 0) return '';
            if (n === 1) return `M ${pts[0].x} ${pts[0].y}`;

            const d = [];
            for (let i = 0; i < n - 1; i++) {
                const dx = pts[i + 1].x - pts[i].x;
                d.push(dx === 0 ? 0 : (pts[i + 1].y - pts[i].y) / dx);
            }

            const m = new Array(n).fill(0);
            m[0] = d[0];
            m[n - 1] = d[n - 2];
            for (let i = 1; i < n - 1; i++) {
                m[i] = d[i - 1] * d[i] <= 0 ? 0 : (d[i - 1] + d[i]) / 2;
            }

            for (let i = 0; i < n - 1; i++) {
                if (d[i] === 0) {
                    m[i] = 0;
                    m[i + 1] = 0;
                } else {
                    const alpha = m[i] / d[i];
                    const beta = m[i + 1] / d[i];
                    const h = Math.hypot(alpha, beta);
                    if (h > 3) {
                        const tau = 3 / h;
                        m[i] = tau * alpha * d[i];
                        m[i + 1] = tau * beta * d[i];
                    }
                }
            }

            let path = `M ${pts[0].x.toFixed(2)} ${pts[0].y.toFixed(2)}`;
            for (let i = 0; i < n - 1; i++) {
                const dx = (pts[i + 1].x - pts[i].x) / 3;
                const cx1 = pts[i].x + dx;
                const cy1 = pts[i].y + m[i] * dx;
                const cx2 = pts[i + 1].x - dx;
                const cy2 = pts[i + 1].y - m[i + 1] * dx;
                path += ` C ${cx1.toFixed(2)} ${cy1.toFixed(2)}, ${cx2.toFixed(2)} ${cy2.toFixed(2)}, ${pts[i + 1].x.toFixed(2)} ${pts[i + 1].y.toFixed(2)}`;
            }
            return path;
        },
        pathArea() {
            const pts = this.titikGrafik();
            if (pts.length === 0) return '';
            const baseline = this.tinggiView - this.padBawah;
            return `${this.pathGaris()} L ${pts[pts.length - 1].x.toFixed(2)} ${baseline.toFixed(2)} L ${pts[0].x.toFixed(2)} ${baseline.toFixed(2)} Z`;
        },
        titikAktif() {
            if (this.indeksAktif === null) return null;
            return this.titikGrafik()[this.indeksAktif] ?? null;
        },
        gayaTooltip() {
            const aktif = this.titikAktif();
            if (!aktif) return '';
            const persenX = (aktif.x / this.lebarView) * 100;
            const clampX = Math.max(16, Math.min(84, persenX));
            return `left: ${clampX}%;`;
        },
    }"
    class="min-w-0 max-w-full space-y-4 sm:space-y-6"
>
    <script type="application/json" id="laporan-tren-data">{!! json_encode($rekapBulanan, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>

    <h1 class="sr-only">Laporan &amp; Analitik</h1>

    {{-- Baris Filter Periode Bulan & Tombol Ekspor --}}
    <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center sm:justify-between gap-2.5 sm:gap-3">
        <div class="flex items-stretch gap-2 w-full sm:w-auto">
            {{-- Filter Bulan & Tahun --}}
            <div class="flex-1 sm:flex-none flex items-center gap-1.5 rounded-lg bg-white px-3 py-2 sm:px-2.5 sm:py-1.5 shadow-xs ring-1 ring-champagne/30 min-w-0">
                <svg class="h-3.5 w-3.5 text-sage shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                    <line x1="16" x2="16" y1="2" y2="6"/>
                    <line x1="8" x2="8" y1="2" y2="6"/>
                    <line x1="3" x2="21" y1="10" y2="10"/>
                </svg>

                <select
                    id="filter_bulan_laporan"
                    aria-label="Pilih bulan laporan"
                    x-model="bulanPilih"
                    @change="terapkanFilterPeriode(false)"
                    class="flex-1 sm:flex-none min-w-0 bg-transparent text-xs font-semibold text-charcoal focus:outline-none cursor-pointer pr-1"
                >
                    <option value="">Semua Periode</option>
                    @foreach ($daftarBulanIndonesia as $kodeBln => $namaBln)
                        <option value="{{ $kodeBln }}">{{ $namaBln }}</option>
                    @endforeach
                </select>

                <span class="h-3.5 w-px bg-champagne/35 shrink-0" aria-hidden="true"></span>

                <select
                    id="filter_tahun_laporan"
                    aria-label="Pilih tahun laporan"
                    x-model="tahunPilih"
                    @change="terapkanFilterPeriode(true)"
                    class="shrink-0 bg-transparent text-xs font-semibold text-charcoal/85 focus:outline-none cursor-pointer"
                >
                    @foreach ($daftarTahun as $thn)
                        <option value="{{ $thn }}">{{ $thn }}</option>
                    @endforeach
                </select>
            </div>

            @if ($sedangFilterBulan)
                <a
                    href="{{ route('admin.laporan.index') }}"
                    class="inline-flex items-center justify-center gap-1 rounded-lg border border-charcoal/20 bg-charcoal/[0.06] px-3 text-xs font-semibold text-charcoal/80 hover:bg-charcoal/[0.11] transition shrink-0"
                >
                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18"/>
                        <path d="m6 6 12 12"/>
                    </svg>
                    <span>Reset</span>
                </a>
            @endif
        </div>

        <div class="grid grid-cols-2 sm:flex sm:items-center gap-2 w-full sm:w-auto">
            <a
                href="{{ $urlEksporPdf }}"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 rounded-lg px-3 py-2 sm:px-3.5 text-xs border border-rose-200 bg-rose-50 font-semibold text-rose-700 hover:bg-rose-100 active:scale-[0.98] transition shrink-0 shadow-xs whitespace-nowrap"
            >
                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" x2="8" y1="13" y2="13"/>
                    <line x1="16" x2="8" y1="17" y2="17"/>
                    <polyline points="10 9 9 9 8 9"/>
                </svg>
                <span>{{ $sedangFilterBulan ? "PDF ({$labelBulanAcuanPendek})" : 'Unduh PDF' }}</span>
            </a>

            <a
                href="{{ $urlEksporCsv }}"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 rounded-lg px-3 py-2 sm:px-3.5 text-xs bg-sage font-semibold text-white hover:bg-[#3b5047] active:scale-[0.98] transition shrink-0 shadow-xs whitespace-nowrap"
            >
                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" x2="12" y1="15" y2="3"/>
                </svg>
                <span>{{ $sedangFilterBulan ? "CSV ({$labelBulanAcuanPendek})" : 'Unduh CSV' }}</span>
            </a>
        </div>
    </div>

    @if ($sedangFilterBulan)
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1.5 sm:gap-2 rounded-xl border border-sage/25 bg-sage/[0.07] px-3.5 sm:px-4 py-2.5 text-xs text-charcoal">
            <p class="leading-relaxed">
                Menampilkan laporan periode <strong class="text-sage">{{ $labelBulanAcuan }}</strong>
                <span class="text-charcoal/65">(grafik tren: {{ $rentang6BulanLabel }}).</span>
            </p>
            <a href="{{ route('admin.laporan.index') }}" class="font-semibold text-sage hover:underline shrink-0">
                Tampilkan Semua Periode &rarr;
            </a>
        </div>
    @endif

    {{-- 4 KPI Keuangan & Platform --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4">
        <div class="min-w-0 rounded-xl bg-white p-3.5 sm:p-5 shadow-sm ring-1 ring-champagne/25 flex flex-col justify-between gap-2.5 sm:gap-3">
            <div class="flex items-start justify-between gap-1.5">
                <p class="text-[11px] sm:text-xs font-semibold text-charcoal/65 leading-snug">{{ $sedangFilterBulan ? "Omzet ({$labelBulanAcuanPendek})" : 'Total Omzet Lunas' }}</p>
                <span class="inline-flex h-7 w-7 sm:h-8 sm:w-8 items-center justify-center rounded-lg bg-sage/12 text-sage shrink-0">
                    <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="20" height="14" x="2" y="5" rx="2"/>
                        <line x1="2" x2="22" y1="10" y2="10"/>
                    </svg>
                </span>
            </div>
            <div class="min-w-0">
                <p class="font-sans tabular-nums text-base sm:text-xl lg:text-2xl font-bold text-charcoal tracking-tight truncate">{{ \App\Models\Tema::formatRupiah($totalOmzet) }}</p>
                <p class="mt-1 text-[10px] sm:text-[11px] text-charcoal/55 leading-snug truncate">
                    {{ $sedangFilterBulan ? "{$transaksiLunasCount} transaksi • {$labelBulanAcuanPendek}" : "{$transaksiLunasSemuaCount} transaksi keseluruhan" }}
                </p>
            </div>
        </div>

        <div class="min-w-0 rounded-xl bg-white p-3.5 sm:p-5 shadow-sm ring-1 ring-sage/25 flex flex-col justify-between gap-2.5 sm:gap-3">
            <div class="flex items-start justify-between gap-1.5">
                <p class="text-[11px] sm:text-xs font-semibold text-charcoal/65 leading-snug">{{ $sedangFilterBulan ? 'Transaksi Lunas' : 'Omzet Bulan Ini' }}</p>
                <span class="inline-flex h-7 w-7 sm:h-8 sm:w-8 items-center justify-center rounded-lg bg-emerald-50 text-sage shrink-0">
                    <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/>
                        <polyline points="16 7 22 7 22 13"/>
                    </svg>
                </span>
            </div>
            <div class="min-w-0">
                @if ($sedangFilterBulan)
                    <p class="font-sans tabular-nums text-base sm:text-xl lg:text-2xl font-bold text-sage tracking-tight truncate">{{ $transaksiLunasCount }} transaksi</p>
                    <p class="mt-1 text-[10px] sm:text-[11px] text-charcoal/55 leading-snug truncate">Rata-rata {{ \App\Models\Tema::formatRupiah($rataRataOrder) }}</p>
                @else
                    <p class="font-sans tabular-nums text-base sm:text-xl lg:text-2xl font-bold text-sage tracking-tight truncate">{{ \App\Models\Tema::formatRupiah($omzetBulanIni) }}</p>
                    <p class="mt-1 text-[10px] sm:text-[11px] text-charcoal/55 leading-snug truncate">{{ $transaksiLunasPeriodeCount }} transaksi • {{ $labelBulanAcuanPendek }}</p>
                @endif
            </div>
        </div>

        <div class="min-w-0 rounded-xl bg-white p-3.5 sm:p-5 shadow-sm ring-1 ring-amber-200/80 flex flex-col justify-between gap-2.5 sm:gap-3">
            <div class="flex items-start justify-between gap-1.5">
                <p class="text-[11px] sm:text-xs font-semibold text-charcoal/65 leading-snug">Menunggu Lunas</p>
                <span class="inline-flex h-7 w-7 sm:h-8 sm:w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-700 shrink-0">
                    <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                </span>
            </div>
            <div class="min-w-0">
                <p class="font-sans tabular-nums text-base sm:text-xl lg:text-2xl font-bold text-amber-700 tracking-tight truncate">{{ \App\Models\Tema::formatRupiah($nominalPending) }}</p>
                <p class="mt-1 text-[10px] sm:text-[11px] text-charcoal/55 leading-snug truncate">
                    @if ($sedangFilterBulan)
                        {{ $nominalPending > 0 ? "Tertunda • {$labelBulanAcuanPendek}" : "Nihil di {$labelBulanAcuanPendek}" }}
                    @else
                        {{ $nominalPending > 0 ? 'Menunggu verifikasi' : 'Tidak ada tertunda' }}
                    @endif
                </p>
            </div>
        </div>

        <div class="min-w-0 rounded-xl bg-white p-3.5 sm:p-5 shadow-sm ring-1 ring-champagne/25 flex flex-col justify-between gap-2.5 sm:gap-3">
            <div class="flex items-start justify-between gap-1.5">
                <p class="text-[11px] sm:text-xs font-semibold text-charcoal/65 leading-snug">Mandiri / Terima Beres</p>
                <span class="inline-flex h-7 w-7 sm:h-8 sm:w-8 items-center justify-center rounded-lg bg-champagne/18 text-[#8A6D33] shrink-0">
                    <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 2 2 7l10 5 10-5-10-5Z"/>
                        <path d="m2 17 10 5 10-5"/>
                        <path d="m2 12 10 5 10-5"/>
                    </svg>
                </span>
            </div>
            <div class="min-w-0">
                <div class="flex items-baseline gap-1.5 min-w-0">
                    <p class="font-sans tabular-nums text-base sm:text-xl lg:text-2xl font-bold text-charcoal tracking-tight">{{ $transaksiMandiri }} / {{ $transaksiTerimaBeres }}</p>
                    <span class="text-[10px] sm:text-[11px] text-charcoal/55 truncate">{{ $sedangFilterBulan ? $labelBulanAcuanPendek : 'lunas' }}</span>
                </div>
                <div class="mt-2 h-1.5 w-full rounded-full bg-ivory overflow-hidden flex">
                    @if ($totalPaketLunas > 0)
                        <div class="h-full bg-sage" style="width: {{ $persenMandiri }}%" title="Mandiri: {{ $persenMandiri }}%"></div>
                        <div class="h-full bg-champagne" style="width: {{ $persenTerimaBeres }}%" title="Terima Beres: {{ $persenTerimaBeres }}%"></div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Grafik Tren 6 Bulan & Distribusi Kategori --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6 items-stretch">
        {{-- Kolom Kiri (7/12): Grafik Tren Bulanan Interaktif --}}
        <div class="lg:col-span-7 min-w-0 rounded-2xl bg-white p-4 sm:p-6 shadow-sm ring-1 ring-champagne/20 flex flex-col justify-between overflow-hidden">
            <div>
                <div class="flex flex-wrap items-start justify-between gap-2.5 pb-3.5 sm:pb-4 border-b border-champagne/20">
                    <div class="min-w-0">
                        <h2 class="text-sm sm:text-base font-bold text-charcoal">{{ $sedangFilterBulan ? "Tren 6 Bulan ({$rentang6BulanLabel})" : 'Tren 6 Bulan Terakhir' }}</h2>
                        <p class="text-[11px] sm:text-xs text-charcoal/60 mt-0.5" x-text="modeGrafik === 'omzet' ? 'Grafik omzet transaksi lunas per bulan' : 'Grafik pertumbuhan undangan baru per bulan'"></p>
                    </div>

                    <div class="inline-flex rounded-lg bg-ivory p-1 ring-1 ring-champagne/25 shrink-0">
                        <button
                            type="button"
                            @click="modeGrafik = 'omzet'; indeksAktif = null"
                            :class="modeGrafik === 'omzet' ? 'bg-white text-sage shadow-xs font-bold ring-1 ring-champagne/25' : 'text-charcoal/65 font-semibold hover:text-charcoal'"
                            class="rounded-md px-2.5 sm:px-3 py-1 text-[11px] sm:text-xs transition cursor-pointer"
                        >
                            Omzet
                        </button>
                        <button
                            type="button"
                            @click="modeGrafik = 'undangan'; indeksAktif = null"
                            :class="modeGrafik === 'undangan' ? 'bg-white text-sage shadow-xs font-bold ring-1 ring-champagne/25' : 'text-charcoal/65 font-semibold hover:text-charcoal'"
                            class="rounded-md px-2.5 sm:px-3 py-1 text-[11px] sm:text-xs transition cursor-pointer"
                        >
                            Undangan
                        </button>
                    </div>
                </div>

                {{-- Ringkasan Cepat 6 Bulan --}}
                <div class="mt-3.5 sm:mt-4 grid grid-cols-3 gap-2 sm:gap-2.5">
                    <div class="min-w-0 rounded-lg bg-ivory/75 px-2.5 py-2 sm:px-3 ring-1 ring-champagne/20">
                        <p class="text-[10px] sm:text-[11px] text-charcoal/55 truncate">Total 6 Bulan</p>
                        <p class="mt-0.5 font-sans tabular-nums text-xs sm:text-sm font-bold text-charcoal truncate">{{ \App\Models\Tema::formatRupiah($totalOmzet6Bulan) }}</p>
                    </div>
                    <div class="min-w-0 rounded-lg bg-ivory/75 px-2.5 py-2 sm:px-3 ring-1 ring-champagne/20">
                        <p class="text-[10px] sm:text-[11px] text-charcoal/55 truncate">Undangan Baru</p>
                        <p class="mt-0.5 font-sans tabular-nums text-xs sm:text-sm font-bold text-sage truncate">{{ $totalUndangan6Bulan }} undangan</p>
                    </div>
                    <div class="min-w-0 rounded-lg bg-ivory/75 px-2.5 py-2 sm:px-3 ring-1 ring-champagne/20">
                        <p class="text-[10px] sm:text-[11px] text-charcoal/55 truncate">Puncak Omzet</p>
                        <p class="mt-0.5 text-xs sm:text-sm font-bold text-charcoal truncate">{{ $labelPuncakOmzet }}</p>
                    </div>
                </div>

                {{-- Kanvas Grafik SVG Interaktif --}}
                <div
                    class="relative mt-4 sm:mt-5 select-none w-full"
                    @mouseleave="indeksAktif = null"
                >
                    {{-- Tooltip Melayang Saat Hover / Tap Bulan --}}
                    <div
                        x-show="titikAktif() !== null"
                        x-cloak
                        x-transition.opacity.duration.120ms
                        :style="gayaTooltip()"
                        class="pointer-events-none absolute -top-2 z-20 -translate-x-1/2 rounded-lg bg-charcoal px-3 py-2 text-white shadow-lg ring-1 ring-white/15 min-w-[148px]"
                    >
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-champagne" x-text="titikAktif()?.label"></p>
                        <div class="mt-1 space-y-0.5 text-xs">
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-white/70">Omzet</span>
                                <span class="font-sans tabular-nums font-bold text-white" x-text="formatRupiah(titikAktif()?.omzet)"></span>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-white/70">Undangan</span>
                                <span class="font-sans tabular-nums font-semibold text-emerald-300" x-text="(titikAktif()?.undangan ?? 0) + ' baru'"></span>
                            </div>
                        </div>
                    </div>

                    <svg
                        viewBox="0 0 600 232"
                        class="block w-full h-auto max-w-full"
                        role="img"
                        aria-label="Grafik tren 6 bulan terakhir"
                    >
                        <defs>
                            <linearGradient id="gradAreaTrenSage" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#4B6358" stop-opacity="0.28" />
                                <stop offset="100%" stop-color="#4B6358" stop-opacity="0.01" />
                            </linearGradient>
                            <linearGradient id="gradAreaTrenChampagne" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#BFA15F" stop-opacity="0.32" />
                                <stop offset="100%" stop-color="#BFA15F" stop-opacity="0.02" />
                            </linearGradient>
                        </defs>

                        {{-- Garis Grid Horizontal & Label Sumbu Y --}}
                        @for ($idxTick = 0; $idxTick < 4; $idxTick++)
                            <g>
                                <line
                                    :x1="padKiri"
                                    :x2="lebarView - padKanan"
                                    :y1="posisiYTickIdx({{ $idxTick }})"
                                    :y2="posisiYTickIdx({{ $idxTick }})"
                                    stroke="{{ $idxTick === 0 ? '#D8D2C5' : '#ECE7DC' }}"
                                    @if ($idxTick > 0) stroke-dasharray="4 4" @endif
                                    stroke-width="1"
                                />
                                <text
                                    :x="padKiri - 10"
                                    :y="posisiYTickIdx({{ $idxTick }}) + 3.5"
                                    text-anchor="end"
                                    fill="#7A766E"
                                    font-size="10.5"
                                    font-weight="500"
                                    x-text="formatTickY(nilaiTick({{ $idxTick }}))"
                                ></text>
                            </g>
                        @endfor

                        {{-- Batang Latar Halus Per Bulan --}}
                        @foreach ($rekapBulanan as $idxB => $barisB)
                            <rect
                                :x="titikDi({{ $idxB }}).x - 16"
                                :y="titikDi({{ $idxB }}).y"
                                width="32"
                                :height="titikDi({{ $idxB }}).tinggiBatang"
                                rx="6"
                                :fill="indeksAktif === {{ $idxB }}
                                    ? (modeGrafik === 'omzet' ? 'rgba(75, 99, 88, 0.22)' : 'rgba(191, 161, 95, 0.28)')
                                    : (modeGrafik === 'omzet' ? 'rgba(75, 99, 88, 0.08)' : 'rgba(191, 161, 95, 0.12)')"
                                class="transition-all duration-150"
                            />
                        @endforeach

                        {{-- Area Gradien & Garis Tren Halus --}}
                        <path
                            :d="pathArea()"
                            :fill="modeGrafik === 'omzet' ? 'url(#gradAreaTrenSage)' : 'url(#gradAreaTrenChampagne)'"
                        />
                        <path
                            :d="pathGaris()"
                            fill="none"
                            :stroke="modeGrafik === 'omzet' ? '#4B6358' : '#A6833E'"
                            stroke-width="2.75"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />

                        {{-- Garis Panduan Vertikal Saat Hover --}}
                        <line
                            x-show="indeksAktif !== null"
                            :x1="titikAktif()?.x ?? 0"
                            :x2="titikAktif()?.x ?? 0"
                            :y1="padAtas"
                            :y2="tinggiView - padBawah"
                            stroke="#BFA15F"
                            stroke-width="1.25"
                            stroke-dasharray="3 3"
                        />

                        {{-- Titik Data, Label Sumbu X, & Area Sentuh Hover --}}
                        @foreach ($rekapBulanan as $idxB => $barisB)
                            @php
                                $labelPendekBulan = explode(' ', (string) ($barisB['label'] ?? ''))[0] ?: ($barisB['label'] ?? '');
                            @endphp
                            <g
                                class="cursor-pointer"
                                @mouseenter="indeksAktif = {{ $idxB }}"
                                @click="indeksAktif = (indeksAktif === {{ $idxB }} ? null : {{ $idxB }})"
                            >
                                <rect
                                    :x="Math.max(0, Math.min(lebarView - 48, titikDi({{ $idxB }}).x - 24))"
                                    :y="padAtas - 6"
                                    width="48"
                                    :height="areaTinggi() + padBawah + 6"
                                    fill="transparent"
                                />

                                <circle
                                    x-show="indeksAktif === {{ $idxB }}"
                                    :cx="titikDi({{ $idxB }}).x"
                                    :cy="titikDi({{ $idxB }}).y"
                                    r="9"
                                    :fill="modeGrafik === 'omzet' ? 'rgba(75, 99, 88, 0.16)' : 'rgba(191, 161, 95, 0.22)'"
                                />

                                <circle
                                    :cx="titikDi({{ $idxB }}).x"
                                    :cy="titikDi({{ $idxB }}).y"
                                    :r="indeksAktif === {{ $idxB }} ? 5.5 : 4"
                                    fill="#FFFFFF"
                                    :stroke="modeGrafik === 'omzet' ? '#4B6358' : '#A6833E'"
                                    stroke-width="2.5"
                                />

                                <text
                                    :x="titikDi({{ $idxB }}).x"
                                    :y="tinggiView - 12"
                                    text-anchor="middle"
                                    :fill="indeksAktif === {{ $idxB }} || {{ $idxB }} === dataBulan.length - 1 ? '#2B2B2B' : '#7A766E'"
                                    :font-weight="indeksAktif === {{ $idxB }} || {{ $idxB }} === dataBulan.length - 1 ? '700' : '500'"
                                    font-size="11"
                                >{{ $labelPendekBulan }}</text>
                            </g>
                        @endforeach
                    </svg>
                </div>
            </div>

            <div class="mt-3 pt-3 border-t border-champagne/15 flex flex-wrap items-center justify-between gap-2 text-[11px] text-charcoal/55">
                <div class="inline-flex items-center gap-3">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full" :class="modeGrafik === 'omzet' ? 'bg-sage' : 'bg-[#A6833E]'"></span>
                        <span x-text="modeGrafik === 'omzet' ? 'Omzet Lunas (Rp)' : 'Jumlah Undangan Baru'"></span>
                    </span>
                </div>
                <span class="sm:hidden">Ketuk titik bulan untuk detail</span>
                <span class="hidden sm:inline">Arahkan kursor atau ketuk titik bulan untuk melihat detail</span>
            </div>
        </div>

        {{-- Kolom Kanan (5/12): Distribusi Kategori Katalog Tema --}}
        <div class="lg:col-span-5 min-w-0 rounded-2xl bg-white p-4 sm:p-6 shadow-sm ring-1 ring-champagne/20 flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between gap-3 pb-3.5 sm:pb-4 border-b border-champagne/20">
                    <div class="min-w-0">
                        <h2 class="text-sm sm:text-base font-bold text-charcoal">Distribusi Kategori Tema</h2>
                        <p class="text-[11px] sm:text-xs text-charcoal/60 mt-0.5">{{ $sedangFilterBulan ? "Pemakaian desain khusus {$labelBulanAcuan}" : 'Sebaran pemakaian desain berdasarkan kategori' }}</p>
                    </div>
                    <span class="rounded-full bg-sage/12 px-2.5 py-1 text-[11px] font-bold text-sage shrink-0">
                        {{ $totalUndangan }} {{ $sedangFilterBulan ? $labelBulanAcuanPendek : 'total' }}
                    </span>
                </div>

                {{-- Mini Statistik Platform --}}
                <div class="mt-3.5 sm:mt-4 grid grid-cols-3 gap-2 sm:gap-2.5">
                    <div class="min-w-0 rounded-lg bg-ivory/75 px-2.5 py-2 sm:px-3 text-center ring-1 ring-champagne/20">
                        <p class="font-sans tabular-nums text-sm sm:text-base font-bold text-charcoal">{{ $totalUndangan }}</p>
                        <p class="text-[10px] sm:text-[11px] text-charcoal/55 truncate">Undangan</p>
                    </div>
                    <div class="min-w-0 rounded-lg bg-ivory/75 px-2.5 py-2 sm:px-3 text-center ring-1 ring-champagne/20">
                        <p class="font-sans tabular-nums text-sm sm:text-base font-bold text-charcoal">{{ $totalClient }}</p>
                        <p class="text-[10px] sm:text-[11px] text-charcoal/55 truncate">Client</p>
                    </div>
                    <div class="min-w-0 rounded-lg bg-ivory/75 px-2.5 py-2 sm:px-3 text-center ring-1 ring-champagne/20">
                        <p class="font-sans tabular-nums text-sm sm:text-base font-bold text-charcoal">{{ $totalUcapan }}</p>
                        <p class="text-[10px] sm:text-[11px] text-charcoal/55 truncate">Ucapan</p>
                    </div>
                </div>

                {{-- Daftar Proporsi Kategori --}}
                <div class="mt-5 space-y-3.5">
                    @foreach ($distribusiKategori as $kategoriItem)
                        @php
                            $jumlahDipakaiKat = (int) $kategoriItem['jumlah_undangan'];
                            $persenKat = $totalUndangan > 0 ? (int) round(($jumlahDipakaiKat / $totalDipakaiKategori) * 100) : 0;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between gap-2 text-xs mb-1.5">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="font-bold text-charcoal truncate">{{ $kategoriItem['label'] }}</span>
                                    <span class="text-[11px] text-charcoal/50 shrink-0">{{ $kategoriItem['jumlah_tema'] }} desain</span>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="font-sans tabular-nums font-bold {{ $jumlahDipakaiKat > 0 ? 'text-sage' : 'text-charcoal/45' }}">
                                        {{ $jumlahDipakaiKat }} dipakai
                                    </span>
                                    <span class="font-sans tabular-nums text-[11px] text-charcoal/50 w-8 text-right">{{ $persenKat }}%</span>
                                </div>
                            </div>
                            <div class="h-2 w-full rounded-full bg-ivory overflow-hidden ring-1 ring-champagne/15">
                                <div
                                    class="h-full rounded-full transition-all duration-300 {{ $jumlahDipakaiKat > 0 ? 'bg-sage' : 'bg-charcoal/10' }}"
                                    style="width: {{ $jumlahDipakaiKat > 0 ? max(6, $persenKat) : 0 }}%"
                                ></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-champagne/15 flex items-center justify-between text-[11px] text-charcoal/55">
                <span>Total {{ $temaTerlaris->count() }} tema terdaftar di katalog</span>
                <a href="{{ route('admin.tema.index') }}" class="font-semibold text-sage hover:underline">Kelola Katalog &rarr;</a>
            </div>
        </div>
    </div>

    {{-- Ranking Tema Terlaris --}}
    <div class="min-w-0 overflow-hidden rounded-2xl bg-white p-4 sm:p-6 shadow-sm ring-1 ring-champagne/20">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3.5 sm:pb-4 mb-4 sm:mb-5 border-b border-champagne/20">
            <div>
                <h2 class="text-sm sm:text-base font-bold text-charcoal">Ranking Tema Terlaris</h2>
                <p class="text-[11px] sm:text-xs text-charcoal/60 mt-0.5">{{ $sedangFilterBulan ? "Performa pemakaian desain pada periode {$labelBulanAcuan}." : 'Urutan performa desain berdasarkan jumlah undangan yang menggunakannya.' }}</p>
            </div>
            <span class="self-start sm:self-auto rounded-full bg-ivory px-3 py-1 text-xs font-semibold text-charcoal/70 ring-1 ring-champagne/25">
                {{ $sedangFilterBulan ? $labelBulanAcuanPendek : $temaTerlaris->count().' tema' }}
            </span>
        </div>

        <div class="w-full overflow-x-auto">
        <table data-datatable data-page-length="10" data-disable-last-sort="false" data-empty-message="Belum ada data tema." class="w-full text-sm">
            <thead>
                <tr class="border-b border-champagne/20 text-left text-xs uppercase text-charcoal/60">
                    <th class="py-3 pr-4">Nama Tema</th>
                    <th class="py-3 pr-4">Kategori</th>
                    <th class="py-3 pr-4">Harga Jual</th>
                    <th class="py-3 pr-4 dt-left">Pemakaian</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-champagne/15">
                @foreach ($temaTerlaris as $idxTema => $tema)
                    @php
                        $infoKatTema = $tema->infoKategori();
                        $persenPakaiTema = $tema->undangan_count > 0 ? (int) round(($tema->undangan_count / $totalTemaDipakai) * 100) : 0;
                    @endphp
                    <tr>
                        <td class="py-3 pr-4">
                            <div class="flex items-center gap-2.5">
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-md text-[11px] font-bold shrink-0 {{ $idxTema === 0 && $tema->undangan_count > 0 ? 'bg-champagne/25 text-[#7A5E22]' : 'bg-ivory text-charcoal/60 ring-1 ring-champagne/20' }}">
                                    {{ $idxTema + 1 }}
                                </span>
                                <span class="font-semibold text-charcoal">{{ $tema->nama_tema }}</span>
                            </div>
                        </td>
                        <td class="py-3 pr-4">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider {{ $infoKatTema['badge_class'] }}">
                                {{ $infoKatTema['label'] }}
                            </span>
                        </td>
                        <td class="py-3 pr-4 font-sans tabular-nums font-medium text-charcoal">{{ $tema->hargaFormatted() }}</td>
                        <td class="py-3 pr-4 dt-left">
                            <div class="flex items-center gap-2.5">
                                <span class="font-sans tabular-nums font-bold {{ $tema->undangan_count > 0 ? 'text-sage' : 'text-charcoal/45' }}">{{ $tema->undangan_count }}</span>
                                <div class="hidden sm:block h-1.5 w-20 rounded-full bg-ivory overflow-hidden">
                                    <div class="h-full rounded-full bg-sage" style="width: {{ $persenPakaiTema }}%"></div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    </div>

    {{-- Undangan Mendekati / Lewat Kedaluwarsa --}}
    <div class="min-w-0 overflow-hidden rounded-2xl bg-white p-4 sm:p-6 shadow-sm ring-1 ring-champagne/20">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3.5 sm:pb-4 mb-4 sm:mb-5 border-b border-champagne/20">
            <div>
                <h2 class="text-sm sm:text-base font-bold text-charcoal">Undangan Mendekati / Melewati Kedaluwarsa</h2>
                <p class="text-[11px] sm:text-xs text-charcoal/60 mt-0.5">Daftar undangan aktif dengan masa berlaku kurang dari 14 hari atau sudah lewat.</p>
            </div>
            <span class="self-start sm:self-auto rounded-full px-3 py-1 text-xs font-semibold {{ $undanganAkanKedaluwarsa->isEmpty() ? 'bg-sage/12 text-sage' : 'bg-amber-100 text-amber-800' }}">
                {{ $undanganAkanKedaluwarsa->isEmpty() ? 'Semua Aman' : $undanganAkanKedaluwarsa->count().' perlu perhatian' }}
            </span>
        </div>

        <div class="w-full overflow-x-auto">
        <table data-datatable data-page-length="5" data-empty-message="Tidak ada undangan yang mendekati kedaluwarsa saat ini." class="w-full text-sm">
            <thead>
                <tr class="border-b border-champagne/20 text-left text-xs uppercase text-charcoal/60">
                    <th data-no-sort class="py-3 dt-center text-center">Aksi</th>
                    <th class="py-3 pr-4">Undangan</th>
                    <th class="py-3 pr-4">Client</th>
                    <th class="py-3 pr-4">Tema</th>
                    <th class="py-3 pr-4">Berlaku Sampai</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-champagne/15">
                @foreach ($undanganAkanKedaluwarsa as $item)
                    @php
                        $waExp = \App\Models\Pengguna::normalisasiNomorWa($item->pengguna?->nomor_wa);
                        $namaExp = $item->pengguna?->nama ?? 'Kak';
                        $pasanganExp = trim($item->nama_panggilan_pria.' & '.$item->nama_panggilan_wanita);
                        $temaExp = $item->tema?->nama_tema ?? '-';
                        $tglExp = $item->berlaku_sampai?->translatedFormat('d M Y') ?? '-';
                        $sapaanWaExp = \App\Support\PengaturanSesiTemu::sapaanWaktu();
                        $pesanWaExp = $item->sudahKedaluwarsa()
                            ? implode("\r\n", [
                                "Halo Kak {$namaExp}, selamat {$sapaanWaExp} :)",
                                '',
                                'Kami dari tim *SesiTemu* ingin menginformasikan bahwa masa aktif undangan digital Kakak saat ini telah berakhir:',
                                '',
                                "• Pasangan: *{$pasanganExp}*",
                                "• Tema: {$temaExp}",
                                "• Link: sesitemu.id/{$item->slug}",
                                "• Berakhir pada: {$tglExp}",
                                '',
                                'Seluruh data undangan, galeri foto, dan ucapan tamu Kakak tetap tersimpan aman di sistem kami.',
                                '',
                                'Jika Kakak ingin memperpanjang masa aktifnya agar link undangan bisa dibuka kembali, langsung balas pesan ini ya, Kak. Kami siap bantu prosesnya.',
                                '',
                                'Salam hangat,',
                                'Tim *SesiTemu*',
                            ])
                            : implode("\r\n", [
                                "Halo Kak {$namaExp}, selamat {$sapaanWaExp} :)",
                                '',
                                'Sekadar mengingatkan dari tim *SesiTemu*, masa aktif undangan digital Kakak akan segera berakhir:',
                                '',
                                "• Pasangan: *{$pasanganExp}*",
                                "• Tema: {$temaExp}",
                                "• Link: sesitemu.id/{$item->slug}",
                                "• Aktif sampai: {$tglExp}",
                                '',
                                'Kalau acara masih berlangsung atau Kakak ingin link undangan dan buku tamunya tetap bisa diakses lebih lama, Kakak bisa memperpanjang masa aktifnya kapan saja.',
                                '',
                                'Langsung balas pesan ini ya, Kak, kalau ingin kami bantu proses perpanjangannya.',
                                '',
                                'Salam hangat,',
                                'Tim *SesiTemu*',
                            ]);
                    @endphp
                    <tr>
                        <td class="py-3 dt-center text-center whitespace-nowrap">
                            <div class="inline-flex items-center justify-center gap-1.5">
                                <a href="{{ route('admin.undangan.index', ['q' => $item->slug]) }}" class="inline-flex items-center gap-1 rounded-lg border border-champagne/50 bg-champagne/10 px-2.5 py-1.5 sm:px-2 sm:py-1 text-xs font-semibold text-charcoal hover:bg-champagne/25 transition">
                                    <span>Kelola</span>
                                </a>
                                @if ($waExp)
                                    <a
                                        href="{{ \App\Support\PengaturanSesiTemu::urlWa($waExp, $pesanWaExp) }}"
                                        target="_blank"
                                        rel="noopener"
                                        title="Kirim Pengingat WA"
                                        class="inline-flex items-center gap-1 rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1.5 sm:px-2 sm:py-1 text-xs font-semibold text-emerald-700 hover:bg-emerald-100 transition"
                                    >
                                        <span>WA</span>
                                    </a>
                                @endif
                                <button
                                    type="button"
                                    data-salin-pesan-wa
                                    data-pesan="{{ $pesanWaExp }}"
                                    title="Salin Pesan WA"
                                    aria-label="Salin Pesan WA {{ $pasanganExp }}"
                                    class="inline-flex items-center gap-1 rounded-lg border border-charcoal/15 bg-white px-2.5 py-1.5 sm:px-2 sm:py-1 text-xs font-semibold text-charcoal/80 hover:bg-ivory hover:text-charcoal cursor-pointer transition"
                                >
                                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect width="14" height="14" x="8" y="8" rx="2" ry="2"/>
                                        <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>
                                    </svg>
                                    <span>Salin WA</span>
                                </button>
                            </div>
                        </td>
                        <td class="py-3 pr-4">
                            <p class="font-semibold text-charcoal">{{ $item->nama_panggilan_pria }} &amp; {{ $item->nama_panggilan_wanita }}</p>
                            <p class="text-xs font-mono text-sage">sesitemu.id/{{ $item->slug }}</p>
                        </td>
                        <td class="py-3 pr-4">{{ $item->pengguna?->nama ?? '-' }}</td>
                        <td class="py-3 pr-4">{{ $item->tema?->nama_tema ?? '-' }}</td>
                        <td class="py-3 pr-4 text-xs font-semibold {{ $item->sudahKedaluwarsa() ? 'text-red-700' : 'text-amber-700' }}">
                            {{ $item->berlaku_sampai?->translatedFormat('d M Y') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    </div>
</div>
@endsection

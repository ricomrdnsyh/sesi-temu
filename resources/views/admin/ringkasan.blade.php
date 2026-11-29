@extends('admin.kerangka')

@section('judul', 'Dashboard Admin — SesiTemu')

@section('isi_admin')
@php
    $jamWib = (int) now()->format('H');
    $sapaanWaktu = match (true) {
        $jamWib >= 4 && $jamWib < 11 => 'Selamat Pagi,',
        $jamWib >= 11 && $jamWib < 15 => 'Selamat Siang,',
        $jamWib >= 15 && $jamWib < 18 => 'Selamat Sore,',
        default => 'Selamat Malam,',
    };

    $namaPengguna = auth()->user()?->nama ?? 'Administrator';
    $hurufAwal = strtoupper(mb_substr($namaPengguna, 0, 1));
@endphp

{{-- Welcome Banner --}}
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#23362E] via-[#344C41] to-[#435D51] p-6 sm:p-8 text-white shadow-sm border border-champagne/25">
    <div aria-hidden="true" class="pointer-events-none absolute -right-12 -top-12 w-56 h-56 rounded-full bg-champagne/10 blur-3xl"></div>

    <div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="space-y-2.5 max-w-2xl">
            <div class="flex items-center gap-3.5">
                <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/10 ring-1 ring-white/20 text-lg font-bold text-champagne">
                    {{ $hurufAwal }}
                </span>
                <div>
                    <p class="text-xs text-ivory/75">{{ $sapaanWaktu }}</p>
                    <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-white">{{ $namaPengguna }}</h1>
                </div>
            </div>

            <p class="text-xs sm:text-sm text-ivory/75 leading-relaxed">
                Selamat datang di Dashboard Admin SesiTemu. Pantau statistik client, aktivasi undangan, kelola katalog tema, dan bersihkan storage kedaluwarsa dengan mudah dalam satu tempat.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <form
                action="{{ route('admin.undangan.bersihkan') }}"
                method="POST"
                data-swal-title="Bersihkan Storage Kedaluwarsa?"
                data-swal-confirm="Jalankan pembersihan foto untuk seluruh undangan yang sudah kedaluwarsa?"
                data-swal-icon="warning"
                data-swal-confirm-button="Ya, Bersihkan"
                data-swal-confirm-color="#BFA15F"
                data-swal-loading-title="Membersihkan Storage..."
                data-swal-loading-text="Sedang menghapus foto undangan yang kedaluwarsa..."
            >
                @csrf
                <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs bg-champagne font-semibold text-[#203029] hover:brightness-105 transition shadow-sm cursor-pointer">
                    <svg class="w-4 h-4 sm:w-3.5 sm:h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    <span>Bersihkan Storage Kedaluwarsa ({{ $totalKedaluwarsa }})</span>
                </button>
            </form>
        </div>
    </div>
</div>

{{-- Kartu Statistik Utama (5 KPI: Hero + 2x2 di Mobile, 2+3 di Laptop, 5 Sejajar di Desktop) --}}
<div class="grid grid-cols-2 lg:grid-cols-6 xl:grid-cols-5 gap-3 sm:gap-4">
    <a href="{{ route('admin.laporan.index') }}" class="group col-span-2 lg:col-span-3 xl:col-span-1 min-w-0 rounded-2xl bg-gradient-to-br from-sage/[0.09] via-white to-white p-4 sm:p-5 shadow-sm ring-1 ring-sage/25 hover:ring-sage/55 hover:-translate-y-0.5 hover:shadow-md transition-all duration-200 flex flex-col justify-between gap-3">
        <div class="flex items-center justify-between gap-2">
            <span class="inline-flex h-9 w-9 sm:h-10 sm:w-10 shrink-0 items-center justify-center rounded-xl bg-sage text-white shadow-xs">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
                    <polyline points="16 7 22 7 22 13" />
                </svg>
            </span>
            <svg class="w-4 h-4 text-sage/45 group-hover:text-sage group-hover:translate-x-0.5 transition shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </div>
        <div class="min-w-0">
            <p class="text-xs font-medium text-charcoal/65 truncate">Omzet Bulan Ini</p>
            <p class="font-sans tabular-nums text-xl sm:text-2xl font-bold tracking-tight text-sage leading-tight mt-0.5 truncate">{{ \App\Models\Tema::formatRupiah($omzetBulanIni ?? 0) }}</p>
            <p class="text-[11px] text-charcoal/50 mt-1 truncate">Transaksi lunas bulan ini</p>
        </div>
    </a>

    <a href="{{ route('admin.transaksi.index', ['status' => 'menunggu_verifikasi']) }}" class="group lg:col-span-3 xl:col-span-1 min-w-0 rounded-2xl p-4 sm:p-5 shadow-sm hover:-translate-y-0.5 hover:shadow-md transition-all duration-200 flex flex-col justify-between gap-3 {{ ($jumlahMenungguVerifikasi ?? 0) > 0 ? 'bg-gradient-to-br from-amber-50 via-white to-white ring-1 ring-amber-300/90 hover:ring-amber-400' : 'bg-white ring-1 ring-champagne/25 hover:ring-champagne/55' }}">
        <div class="flex items-center justify-between gap-2">
            <span class="inline-flex h-9 w-9 sm:h-10 sm:w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
            </span>
            @if (($jumlahMenungguVerifikasi ?? 0) > 0)
                <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-800">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                    Perlu cek
                </span>
            @else
                <svg class="w-4 h-4 text-charcoal/25 group-hover:text-amber-700 group-hover:translate-x-0.5 transition shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            @endif
        </div>
        <div class="min-w-0">
            <p class="text-xs font-medium text-amber-900/75 truncate">Menunggu Verifikasi</p>
            <p class="font-sans tabular-nums text-xl sm:text-2xl font-bold tracking-tight text-amber-800 leading-tight mt-0.5">{{ $jumlahMenungguVerifikasi ?? 0 }}</p>
            <p class="text-[11px] text-charcoal/50 mt-1 truncate">{{ ($jumlahMenungguVerifikasi ?? 0) > 0 ? 'Bukti transfer perlu ditinjau' : 'Semua sudah terverifikasi' }}</p>
        </div>
    </a>

    <a href="{{ route('admin.pengguna.index', ['peran' => 'client']) }}" class="group lg:col-span-2 xl:col-span-1 min-w-0 rounded-2xl bg-white p-4 sm:p-5 shadow-sm ring-1 ring-champagne/25 hover:ring-charcoal/30 hover:-translate-y-0.5 hover:shadow-md transition-all duration-200 flex flex-col justify-between gap-3">
        <div class="flex items-center justify-between gap-2">
            <span class="inline-flex h-9 w-9 sm:h-10 sm:w-10 shrink-0 items-center justify-center rounded-xl bg-charcoal/[0.08] text-charcoal">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </span>
            <svg class="w-4 h-4 text-charcoal/25 group-hover:text-charcoal group-hover:translate-x-0.5 transition shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </div>
        <div class="min-w-0">
            <p class="text-xs font-medium text-charcoal/65 truncate">Total Client</p>
            <p class="font-sans tabular-nums text-xl sm:text-2xl font-bold tracking-tight text-charcoal leading-tight mt-0.5">{{ $totalClient }}</p>
            <p class="text-[11px] text-charcoal/50 mt-1 truncate">Akun client terdaftar</p>
        </div>
    </a>

    <a href="{{ route('admin.undangan.index', ['status' => 'aktif']) }}" class="group lg:col-span-2 xl:col-span-1 min-w-0 rounded-2xl bg-gradient-to-br from-emerald-50/80 via-white to-white p-4 sm:p-5 shadow-sm ring-1 ring-emerald-200/80 hover:ring-emerald-400/80 hover:-translate-y-0.5 hover:shadow-md transition-all duration-200 flex flex-col justify-between gap-3">
        <div class="flex items-center justify-between gap-2">
            <span class="inline-flex h-9 w-9 sm:h-10 sm:w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </span>
            <svg class="w-4 h-4 text-emerald-700/35 group-hover:text-emerald-700 group-hover:translate-x-0.5 transition shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </div>
        <div class="min-w-0">
            <p class="text-xs font-medium text-emerald-800/80 truncate">Undangan Aktif</p>
            <p class="font-sans tabular-nums text-xl sm:text-2xl font-bold tracking-tight text-emerald-900 leading-tight mt-0.5">{{ $totalUndanganAktif }}</p>
            <p class="text-[11px] text-emerald-900/55 mt-1 truncate">Tayang &amp; siap diakses</p>
        </div>
    </a>

    <a href="{{ route('admin.undangan.index', ['status' => 'draft']) }}" class="group lg:col-span-2 xl:col-span-1 min-w-0 rounded-2xl bg-gradient-to-br from-amber-50/75 via-white to-white p-4 sm:p-5 shadow-sm ring-1 ring-amber-200/80 hover:ring-amber-400/80 hover:-translate-y-0.5 hover:shadow-md transition-all duration-200 flex flex-col justify-between gap-3">
        <div class="flex items-center justify-between gap-2">
            <span class="inline-flex h-9 w-9 sm:h-10 sm:w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </span>
            <svg class="w-4 h-4 text-amber-700/35 group-hover:text-amber-700 group-hover:translate-x-0.5 transition shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </div>
        <div class="min-w-0">
            <p class="text-xs font-medium text-amber-900/80 truncate">Draft Aktivasi</p>
            <p class="font-sans tabular-nums text-xl sm:text-2xl font-bold tracking-tight text-amber-950 leading-tight mt-0.5">{{ $totalDraft }}</p>
            <p class="text-[11px] text-amber-950/55 mt-1 truncate">Menunggu publikasi</p>
        </div>
    </a>
</div>

{{-- Antrean Verifikasi Pembayaran & Log Aktivitas Admin Terbaru --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6">
    <div class="lg:col-span-7 min-w-0 rounded-2xl bg-white p-4 sm:p-6 shadow-sm ring-1 ring-champagne/20 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between gap-2 pb-3.5 border-b border-champagne/20">
                <div>
                    <h2 class="text-sm sm:text-base font-bold text-charcoal">Antrean Verifikasi Pembayaran</h2>
                    <p class="text-xs text-charcoal/60">Bukti transfer client yang menunggu persetujuan admin</p>
                </div>
                <a href="{{ route('admin.transaksi.index', ['status' => 'menunggu_verifikasi']) }}" class="text-xs font-semibold text-sage hover:underline shrink-0">Kelola &rarr;</a>
            </div>

            @if (($antreanVerifikasi ?? collect())->isEmpty())
                <div class="mt-4 rounded-xl bg-sage/[0.06] border border-sage/20 px-4 py-6 text-center">
                    <p class="text-xs sm:text-sm font-semibold text-sage">Semua pembayaran sudah terverifikasi</p>
                    <p class="mt-1 text-xs text-charcoal/60">Tidak ada bukti transfer yang menunggu verifikasi saat ini.</p>
                </div>
            @else
                <div class="mt-3 divide-y divide-champagne/15">
                    @foreach ($antreanVerifikasi as $trxPending)
                        <div class="py-3 flex flex-wrap items-center justify-between gap-2.5">
                            <div class="min-w-0">
                                <p class="text-xs sm:text-sm font-bold text-charcoal truncate">
                                    {{ $trxPending->pengguna?->nama ?? '-' }}
                                    <span class="font-mono text-xs font-semibold text-sage ml-1">{{ $trxPending->kode_invoice }}</span>
                                </p>
                                <p class="text-[11px] text-charcoal/60 truncate">
                                    {{ $trxPending->tema?->nama_tema ?? '-' }} &bull; {{ \App\Models\Tema::formatRupiah((int) $trxPending->total_bayar) }} &bull; {{ $trxPending->created_at?->diffForHumans() }}
                                </p>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                @if ($trxPending->urlBukti())
                                    <a href="{{ $trxPending->urlBukti() }}" target="_blank" rel="noopener" class="rounded-lg border border-charcoal/15 bg-white px-2.5 py-1 text-xs font-semibold text-charcoal hover:border-sage/40 hover:text-sage transition">
                                        Bukti
                                    </a>
                                @endif
                                <a href="{{ route('admin.transaksi.index', ['status' => 'menunggu_verifikasi']) }}" class="rounded-lg bg-sage px-2.5 py-1 text-xs font-semibold text-white hover:bg-[#3b5047] transition">
                                    Tinjau
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="lg:col-span-5 min-w-0 rounded-2xl bg-white p-4 sm:p-6 shadow-sm ring-1 ring-champagne/20 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between gap-2 pb-3.5 border-b border-champagne/20">
                <div>
                    <h2 class="text-sm sm:text-base font-bold text-charcoal">Aktivitas Admin Terbaru</h2>
                    <p class="text-xs text-charcoal/60">Rekam jejak tindakan terakhir</p>
                </div>
                <a href="{{ route('admin.aktivitas.index') }}" class="text-xs font-semibold text-sage hover:underline shrink-0">Semua &rarr;</a>
            </div>

            @if (($aktivitasTerbaru ?? collect())->isEmpty())
                <div class="mt-4 rounded-xl bg-ivory/75 border border-champagne/20 px-4 py-6 text-center">
                    <p class="text-xs text-charcoal/60">Belum ada aktivitas admin yang tercatat.</p>
                </div>
            @else
                <div class="mt-3 space-y-2.5">
                    @foreach ($aktivitasTerbaru as $logItem)
                        <div class="flex items-start justify-between gap-2 text-xs pb-2.5 border-b border-champagne/15 last:border-b-0 last:pb-0">
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $logItem->badgeAksiClass() }}">{{ $logItem->labelAksi() }}</span>
                                    <span class="text-[11px] font-semibold text-charcoal/75 truncate">{{ $logItem->admin?->nama ?? 'Sistem' }}</span>
                                </div>
                                <p class="mt-1 text-xs text-charcoal/80 leading-snug line-clamp-2">{{ $logItem->ringkasan }}</p>
                            </div>
                            <span class="text-[10px] text-charcoal/45 whitespace-nowrap shrink-0">{{ $logItem->created_at?->diffForHumans() }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Pintasan Cepat --}}
<div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-champagne/20 space-y-4">
    <div class="flex items-center gap-3">
        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-champagne/15 text-champagne">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
        </span>
        <div>
            <h2 class="text-base font-bold text-charcoal">Pintasan Cepat</h2>
            <p class="text-xs text-charcoal/60">Akses cepat ke fitur utama pengelolaan platform SesiTemu</p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.undangan.index', ['status' => 'draft']) }}" class="group rounded-xl border border-charcoal/10 bg-ivory/40 p-4 hover:border-champagne hover:bg-ivory transition flex items-center gap-3.5">
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-charcoal group-hover:text-sage transition truncate">Aktivasi Undangan</p>
                <p class="text-xs text-charcoal/60 truncate">{{ $totalDraft }} draft menunggu</p>
            </div>
        </a>

        <a href="{{ route('admin.tema.index') }}" class="group rounded-xl border border-charcoal/10 bg-ivory/40 p-4 hover:border-champagne hover:bg-ivory transition flex items-center gap-3.5">
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-100 text-sky-700">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-charcoal group-hover:text-sage transition truncate">Katalog Tema</p>
                <p class="text-xs text-charcoal/60 truncate">Atur kategori &amp; harga tema</p>
            </div>
        </a>

        <a href="{{ route('admin.pengguna.index') }}" class="group rounded-xl border border-charcoal/10 bg-ivory/40 p-4 hover:border-champagne hover:bg-ivory transition flex items-center gap-3.5">
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-charcoal group-hover:text-sage transition truncate">Manajemen Client</p>
                <p class="text-xs text-charcoal/60 truncate">Follow-up WA &amp; reset sandi</p>
            </div>
        </a>

        <a href="{{ route('admin.tema.index', ['tambah' => 1]) }}" class="group rounded-xl border border-charcoal/10 bg-ivory/40 p-4 hover:border-champagne hover:bg-ivory transition flex items-center gap-3.5">
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-champagne/20 text-champagne">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-charcoal group-hover:text-sage transition truncate">Tambah Tema Baru</p>
                <p class="text-xs text-charcoal/60 truncate">Unggah desain tema baru</p>
            </div>
        </a>
    </div>
</div>

{{-- Undangan Terbaru --}}
<div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-champagne/20">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h2 class="text-base font-bold text-charcoal">Undangan Terbaru</h2>
            <p class="text-xs text-charcoal/60">Data undangan digital terbaru yang terdaftar</p>
        </div>
        <a href="{{ route('admin.undangan.index') }}" class="text-xs sm:text-sm font-semibold text-sage hover:underline">Lihat Semua →</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-champagne/20 text-left text-xs uppercase text-charcoal/60">
                    <th class="py-3 pr-4 text-center">Aksi</th>
                    <th class="py-3 pr-4">Pasangan &amp; Link</th>
                    <th class="py-3 pr-4">Client</th>
                    <th class="py-3 pr-4">Tema</th>
                    <th class="py-3 pr-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-champagne/15">
                @forelse ($undanganTerbaru as $item)
                    @php
                        $urlPublik = Route::has('undangan.tampil') ? route('undangan.tampil', $item->slug) : url('/'.$item->slug);
                    @endphp
                    <tr class="hover:bg-champagne/5 transition">
                        <td class="py-3 pr-4 text-center whitespace-nowrap">
                            <div class="inline-flex items-center justify-center gap-1.5">
                                <a
                                    href="{{ $urlPublik }}"
                                    target="_blank"
                                    rel="noopener"
                                    title="Preview Undangan"
                                    class="inline-flex items-center gap-1 rounded-lg border border-charcoal/15 bg-white px-2.5 py-1.5 sm:px-2 sm:py-1 text-xs font-semibold text-charcoal hover:border-sage/40 hover:bg-sage/5 hover:text-sage transition"
                                >
                                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <span>Preview</span>
                                </a>
                                <a
                                    href="{{ route('dashboard.undangan.kelola', $item) }}"
                                    title="Edit Isian Client"
                                    class="inline-flex items-center gap-1 rounded-lg border border-champagne/50 bg-champagne/10 px-2.5 py-1.5 sm:px-2 sm:py-1 text-xs font-semibold text-charcoal hover:bg-champagne/25 transition"
                                >
                                    <svg class="h-3.5 w-3.5 text-amber-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"/>
                                    </svg>
                                    <span>Edit Isian</span>
                                </a>
                            </div>
                        </td>
                        <td class="py-3 pr-4">
                            <p class="font-semibold text-charcoal">{{ $item->nama_panggilan_pria }} &amp; {{ $item->nama_panggilan_wanita }}</p>
                            <p class="text-xs font-mono text-sage">sesitemu.id/{{ $item->slug }}</p>
                        </td>
                        <td class="py-3 pr-4 text-charcoal/80">{{ $item->pengguna?->nama ?? '-' }}</td>
                        <td class="py-3 pr-4 text-charcoal/80">{{ $item->tema?->nama_tema ?? '-' }}</td>
                        <td class="py-3 pr-4">
                            @if ($item->sudahKedaluwarsa())
                                <span class="rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-700">Kedaluwarsa</span>
                            @elseif ($item->status_publikasi)
                                <span class="rounded-full bg-sage/15 px-2.5 py-0.5 text-xs font-semibold text-sage">Aktif</span>
                            @else
                                <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">Draft</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-sm text-charcoal/55">
                            Belum ada data undangan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

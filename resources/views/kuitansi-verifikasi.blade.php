@extends('layouts.aplikasi')

@section('judul', ($valid ?? false) ? 'Verifikasi Kuitansi Resmi — SesiTemu' : 'Verifikasi Kuitansi Tidak Valid — SesiTemu')

@section('konten')
    @php
        $tampilLinkTestimoni = (bool) ($tampilkanLinkTestimoni ?? true);
    @endphp

    <div class="min-h-screen flex flex-col bg-ivory text-charcoal">
        @include('partials._navbar-publik', [
            'dalamBeranda' => false,
            'halamanAktif' => '',
            'tampilkanLinkTestimoni' => $tampilLinkTestimoni,
        ])

        <main class="flex-1 relative overflow-hidden py-10 sm:py-14 px-4 sm:px-6 lg:px-8">
            <div aria-hidden="true"
                class="pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 h-64 w-[38rem] rounded-full bg-champagne/12 blur-3xl">
            </div>

            <div class="relative max-w-3xl mx-auto">
                @if ($valid)
                    @php
                        $pasangan = $transaksi->undangan
                            ? trim($transaksi->undangan->nama_panggilan_pria.' & '.$transaksi->undangan->nama_panggilan_wanita)
                            : '-';
                        $slugUndangan = $transaksi->undangan ? 'sesitemu.id/'.$transaksi->undangan->slug : '-';
                        $tglTerbit = $transaksi->created_at
                            ? $transaksi->created_at->locale('id')->translatedFormat('d M Y, H:i').' WIB'
                            : '-';
                        $tglVerifikasi = $transaksi->diverifikasi_pada
                            ? $transaksi->diverifikasi_pada->locale('id')->translatedFormat('d M Y, H:i').' WIB'
                            : $tglTerbit;
                        $masaAktif = $transaksi->undangan?->berlaku_sampai
                            ? 'Berlaku s.d. '.$transaksi->undangan->berlaku_sampai->locale('id')->translatedFormat('d M Y')
                            : 'Aktif sesuai ketentuan layanan';
                        $subtotal = (int) $transaksi->harga_tema + (int) $transaksi->biaya_jasa;
                    @endphp

                    <div class="overflow-hidden rounded-3xl bg-white shadow-lg shadow-sage/10 ring-1 ring-champagne/30">
                        <div class="relative overflow-hidden bg-gradient-to-br from-[#2B3D35] via-[#364B41] to-[#24342D] px-6 py-7 sm:px-8 sm:py-8 text-ivory">
                            <div aria-hidden="true"
                                class="pointer-events-none absolute -top-20 right-0 h-48 w-48 rounded-full bg-[#E5CE9A]/15 blur-3xl">
                            </div>

                            <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-start gap-3.5">
                                    <span
                                        class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-400/15 text-emerald-200 ring-1 ring-emerald-300/35">
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                                            <path d="m9 12 2 2 4-4" />
                                        </svg>
                                    </span>
                                    <div>
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-emerald-400/15 px-2.5 py-0.5 text-[10.5px] font-bold uppercase tracking-[0.14em] text-emerald-200 ring-1 ring-emerald-300/30">
                                            Dokumen Asli &amp; Terverifikasi
                                        </span>
                                        <h1 class="mt-1.5 font-logo text-2xl sm:text-3xl font-bold text-white tracking-tight">
                                            Kuitansi Pembayaran Sah
                                        </h1>
                                        <p class="mt-1 text-xs sm:text-sm text-ivory/75">
                                            Tercatat resmi pada sistem SesiTemu dan telah diverifikasi lunas.
                                        </p>
                                    </div>
                                </div>

                                <div class="sm:text-right shrink-0 rounded-2xl bg-white/10 px-4 py-3 ring-1 ring-white/15">
                                    <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-[#EAD49E]">Nomor Kuitansi</p>
                                    <p class="mt-0.5 font-sans text-sm sm:text-base font-bold text-white tracking-wide">
                                        {{ $transaksi->kode_invoice }}
                                    </p>
                                    <p class="mt-1 text-[11px] font-mono text-ivory/75">
                                        Kode: {{ $kodeVerifikasi }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 sm:p-8 space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="rounded-2xl bg-ivory/75 p-4 sm:p-5 ring-1 ring-champagne/25 space-y-2.5">
                                    <p class="text-[10.5px] font-bold uppercase tracking-[0.16em] text-[#8A6D33]">
                                        Informasi Pemesan
                                    </p>
                                    <dl class="space-y-1.5 text-xs sm:text-sm">
                                        <div class="flex justify-between gap-3">
                                            <dt class="text-charcoal/55">Nama</dt>
                                            <dd class="font-semibold text-charcoal text-right">{{ $transaksi->pengguna?->nama ?? '-' }}</dd>
                                        </div>
                                        <div class="flex justify-between gap-3">
                                            <dt class="text-charcoal/55">Email</dt>
                                            <dd class="font-medium text-charcoal/80 text-right">{{ $emailTersamarkan }}</dd>
                                        </div>
                                        <div class="flex justify-between gap-3">
                                            <dt class="text-charcoal/55">WhatsApp</dt>
                                            <dd class="font-medium text-charcoal/80 text-right">{{ $waTersamarkan }}</dd>
                                        </div>
                                        <div class="flex justify-between gap-3">
                                            <dt class="text-charcoal/55">Layanan</dt>
                                            <dd class="font-medium text-charcoal/85 text-right">{{ $transaksi->labelPaket() }}</dd>
                                        </div>
                                    </dl>
                                    <p class="pt-1 text-[11px] text-charcoal/45">
                                        Email &amp; nomor WhatsApp disamarkan sebagian untuk menjaga privasi pemesan.
                                    </p>
                                </div>

                                <div class="rounded-2xl bg-ivory/75 p-4 sm:p-5 ring-1 ring-champagne/25 space-y-2.5">
                                    <p class="text-[10.5px] font-bold uppercase tracking-[0.16em] text-[#8A6D33]">
                                        Detail Undangan
                                    </p>
                                    <dl class="space-y-1.5 text-xs sm:text-sm">
                                        <div class="flex justify-between gap-3">
                                            <dt class="text-charcoal/55">Pasangan</dt>
                                            <dd class="font-semibold text-charcoal text-right">{{ $pasangan }}</dd>
                                        </div>
                                        <div class="flex justify-between gap-3">
                                            <dt class="text-charcoal/55">Link Undangan</dt>
                                            <dd class="font-semibold text-sage text-right break-all">{{ $slugUndangan }}</dd>
                                        </div>
                                        <div class="flex justify-between gap-3">
                                            <dt class="text-charcoal/55">Tema Pilihan</dt>
                                            <dd class="font-medium text-charcoal/85 text-right">{{ $transaksi->tema?->nama_tema ?? '-' }}</dd>
                                        </div>
                                        <div class="flex justify-between gap-3">
                                            <dt class="text-charcoal/55">Masa Aktif</dt>
                                            <dd class="font-medium text-charcoal/85 text-right">{{ $masaAktif }}</dd>
                                        </div>
                                    </dl>
                                </div>
                            </div>

                            <div class="rounded-2xl border border-champagne/25 overflow-hidden">
                                <div class="bg-[#F6F2E9] px-4 sm:px-5 py-3 flex items-center justify-between text-[11px] font-bold uppercase tracking-[0.14em] text-charcoal/65">
                                    <span>Rincian Pembayaran</span>
                                    <span>Nominal</span>
                                </div>

                                <div class="divide-y divide-champagne/20 bg-white px-4 sm:px-5 text-xs sm:text-sm">
                                    <div class="py-3 flex items-center justify-between gap-3">
                                        <div>
                                            <p class="font-semibold text-charcoal">Tema Undangan — {{ $transaksi->tema?->nama_tema ?? 'Tema Pilihan' }}</p>
                                            <p class="text-xs text-charcoal/55">{{ $transaksi->labelPaket() }}</p>
                                        </div>
                                        <span class="font-semibold tabular-nums text-charcoal shrink-0">
                                            {{ \App\Models\Tema::formatRupiah((int) $transaksi->harga_tema) }}
                                        </span>
                                    </div>

                                    @if ((int) $transaksi->biaya_jasa > 0)
                                        <div class="py-3 flex items-center justify-between gap-3">
                                            <div>
                                                <p class="font-semibold text-charcoal">Jasa Input &amp; Tata Letak Admin</p>
                                                <p class="text-xs text-charcoal/55">Layanan bantuan pengisian penuh (Paket Terima Beres)</p>
                                            </div>
                                            <span class="font-semibold tabular-nums text-charcoal shrink-0">
                                                {{ \App\Models\Tema::formatRupiah((int) $transaksi->biaya_jasa) }}
                                            </span>
                                        </div>
                                    @endif

                                    @if ((int) $transaksi->potongan_promo > 0)
                                        <div class="py-3 flex items-center justify-between gap-3">
                                            <div>
                                                <p class="font-semibold text-sage">Potongan Voucher / Promo</p>
                                                <p class="text-xs text-charcoal/55">
                                                    {{ $transaksi->promo?->kode ? 'Kode voucher: '.$transaksi->promo->kode : 'Potongan harga promo' }}
                                                </p>
                                            </div>
                                            <span class="font-semibold tabular-nums text-sage shrink-0">
                                                - {{ \App\Models\Tema::formatRupiah((int) $transaksi->potongan_promo) }}
                                            </span>
                                        </div>
                                    @endif

                                    <div class="py-3.5 flex flex-wrap items-center justify-between gap-2 bg-sage/[0.06] -mx-4 sm:-mx-5 px-4 sm:px-5">
                                        <div>
                                            <p class="text-xs font-bold uppercase tracking-wider text-sage">Total Dibayar (Lunas)</p>
                                            <p class="text-[11px] text-charcoal/55">Subtotal {{ \App\Models\Tema::formatRupiah($subtotal) }} &bull; Terbit {{ $tglTerbit }}</p>
                                        </div>
                                        <p class="text-lg sm:text-xl font-bold tabular-nums text-[#1F3B2E]">
                                            {{ \App\Models\Tema::formatRupiah((int) $transaksi->total_bayar) }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-2xl bg-gradient-to-b from-[#FFFFFF] via-[#FDFBF7] to-[#F7F1E4] p-2 ring-1 ring-champagne/40">
                                <div class="rounded-xl bg-white/95 border border-champagne/35 px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div class="space-y-1">
                                        <p class="text-[10.5px] font-bold uppercase tracking-[0.16em] text-[#8A6D33]">
                                            Pengesahan Tanda Tangan Elektronik
                                        </p>
                                        <p class="font-logo text-lg font-bold text-charcoal leading-tight">
                                            {{ $penandaTangan['nama'] }}
                                        </p>
                                        <p class="text-xs font-medium text-sage">
                                            {{ $penandaTangan['jabatan'] }}
                                        </p>
                                        <p class="pt-1 text-[11.5px] text-charcoal/60">
                                            Diverifikasi pada <span class="font-semibold text-charcoal/80">{{ $tglVerifikasi }}</span>
                                        </p>
                                    </div>

                                    <div class="sm:text-right shrink-0">
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-xl border border-sage/35 bg-sage/8 px-3.5 py-2 text-xs font-bold tracking-wide text-[#1F3B2E]">
                                            <svg class="h-4 w-4 text-sage shrink-0" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M20 6 9 17l-5-5" />
                                            </svg>
                                            <span>LUNAS &bull; SAH</span>
                                        </span>
                                        <p class="mt-1.5 text-[11px] font-mono text-charcoal/50">
                                            ID: {{ $kodeVerifikasi }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-1">
                                @if (!empty($urlKuitansiPdf))
                                    <a href="{{ $urlKuitansiPdf }}" target="_blank" rel="noopener"
                                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-sage px-5 py-3 text-xs sm:text-sm font-semibold text-white shadow-sm hover:bg-[#3b5047] transition">
                                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                            <path d="M14 2v6h6" />
                                            <path d="M12 18v-6" />
                                            <path d="m9 15 3 3 3-3" />
                                        </svg>
                                        <span>Buka / Unduh PDF Kuitansi Asli</span>
                                    </a>
                                @endif

                                <a href="{{ route('beranda') }}"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-champagne/45 bg-white px-5 py-3 text-xs sm:text-sm font-semibold text-charcoal hover:bg-ivory transition">
                                    <span>Kembali ke Beranda</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="overflow-hidden rounded-3xl bg-white shadow-lg shadow-charcoal/5 ring-1 ring-rose-200/80 p-7 sm:p-10 text-center space-y-4">
                        <span
                            class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-rose-50 text-rose-600 ring-1 ring-rose-200">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                                <path d="m14.5 9.5-5 5" />
                                <path d="m9.5 9.5 5 5" />
                            </svg>
                        </span>

                        <div class="space-y-1.5">
                            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-rose-600">
                                Verifikasi Gagal
                            </p>
                            <h1 class="font-logo text-2xl sm:text-3xl font-bold text-charcoal">
                                Dokumen Kuitansi Tidak Valid
                            </h1>
                            <p class="text-xs sm:text-sm text-charcoal/70 max-w-md mx-auto leading-relaxed">
                                {{ $alasanTidakValid ?? 'Tautan verifikasi kuitansi tidak valid, sudah diubah, atau dokumen tidak tercatat sebagai kuitansi lunas resmi SesiTemu.' }}
                            </p>
                        </div>

                        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-3">
                            <a href="{{ \App\Support\PengaturanSesiTemu::urlWaAdmin('Halo Admin SesiTemu, saya ingin memastikan keaslian dokumen kuitansi pembayaran.') }}"
                                target="_blank" rel="noopener"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-sage px-5 py-2.5 text-xs sm:text-sm font-semibold text-white hover:bg-[#3b5047] transition">
                                <span>Hubungi CS WhatsApp</span>
                            </a>
                            <a href="{{ route('beranda') }}"
                                class="w-full sm:w-auto inline-flex items-center justify-center rounded-xl border border-champagne/45 bg-white px-5 py-2.5 text-xs sm:text-sm font-semibold text-charcoal hover:bg-ivory transition">
                                <span>Kembali ke Beranda</span>
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </main>

        @include('partials._footer-publik', ['halamanAktif' => ''])

        <x-bottom-nav-publik halaman="" :dalam-beranda="false" />
    </div>
@endsection

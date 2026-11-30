@extends('layouts.aplikasi')

@section('judul', 'Profil Akun — Client SesiTemu')

@section('konten')
    @php
        $pesanWaBantuan = "Halo Admin SesiTemu, saya {$pengguna->nama} ({$pengguna->email}) butuh bantuan terkait akun saya.";
    @endphp

    <div x-data="{
        detailTransaksi: null,
        bukaDetailTransaksi(data) {
            this.detailTransaksi = data;
        },
        tutupDetailTransaksi() {
            this.detailTransaksi = null;
        },
    }" @keydown.escape.window="if (!window.Swal?.isVisible()) tutupDetailTransaksi()"
        class="min-h-screen flex bg-ivory">
        @include('dashboard._client-sidebar', ['halamanAktif' => 'profil'])

        <div class="flex-1 min-w-0 flex flex-col">
            @include('dashboard._top-nav', ['halamanAktif' => 'profil'])

            <main class="flex-1 w-full px-4 sm:px-6 lg:px-8 xl:px-10 pt-4 sm:pt-6 pb-28 md:py-8 space-y-5 sm:space-y-6">
                <section
                    class="relative overflow-hidden rounded-[1.75rem] bg-white shadow-[0_18px_42px_-24px_rgba(24,38,31,0.35)] ring-1 ring-champagne/30">
                    <div
                        class="relative overflow-hidden bg-gradient-to-br from-[#1F3129] via-[#2F463C] to-[#3E584C] px-5 sm:px-8 pt-7 pb-6 sm:pt-8 sm:pb-7 text-center">
                        <div aria-hidden="true"
                            class="pointer-events-none absolute left-1/2 top-6 -translate-x-1/2 h-44 w-72 rounded-full bg-champagne/22 blur-3xl">
                        </div>
                        <div aria-hidden="true"
                            class="pointer-events-none absolute -left-16 -top-16 h-56 w-56 rounded-full border border-white/[0.08]">
                        </div>
                        <div aria-hidden="true"
                            class="pointer-events-none absolute -left-6 -bottom-24 h-44 w-44 rounded-full border border-[#F5E3B8]/[0.10]">
                        </div>
                        <div aria-hidden="true"
                            class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full border border-white/[0.08]">
                        </div>
                        <div aria-hidden="true"
                            class="pointer-events-none absolute -right-6 -bottom-24 h-44 w-44 rounded-full border border-[#F5E3B8]/[0.10]">
                        </div>
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-[#F5E3B8]/40 to-transparent">
                        </div>

                        <div class="relative z-10 flex flex-col items-center">
                            <div class="relative inline-flex">
                                <div
                                    class="h-20 w-20 sm:h-[5.25rem] sm:w-[5.25rem] rounded-full bg-gradient-to-br from-[#FFFDF9] via-[#FAF3E3] to-[#EFE0BC] text-[#273B32] font-logo text-2xl sm:text-3xl font-bold tracking-wide flex items-center justify-center border border-white/90 ring-4 ring-white/15 shadow-[0_14px_30px_-10px_rgba(0,0,0,0.4)] select-none">
                                    {{ $pengguna->inisialNama() }}
                                </div>
                                <span
                                    class="absolute bottom-0.5 right-0.5 h-3.5 w-3.5 rounded-full bg-emerald-400 ring-[2.5px] ring-[#2D4339] shadow-xs"
                                    title="Akun Aktif"></span>
                            </div>

                            <div class="mt-4 space-y-1 max-w-xl">
                                <div class="flex flex-wrap items-center justify-center gap-2">
                                    <h1
                                        class="font-sans text-xl sm:text-[1.65rem] font-bold text-white tracking-tight leading-snug">
                                        {{ $pengguna->nama }}
                                    </h1>
                                </div>
                                <p class="text-xs sm:text-sm text-ivory/70">
                                    {{ $pengguna->email }}
                                </p>
                            </div>

                            <div class="mt-4 flex flex-wrap items-center justify-center gap-2 text-xs">
                                @if ($pengguna->nomor_wa)
                                    @php
                                        $nomorWaTampil =
                                            str_starts_with((string) $pengguna->nomor_wa, '0') ||
                                            str_starts_with((string) $pengguna->nomor_wa, '+')
                                                ? (string) $pengguna->nomor_wa
                                                : '+' . $pengguna->nomor_wa;
                                    @endphp
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-white/[0.09] backdrop-blur-xs px-3 py-1.5 font-mono text-[11.5px] font-medium text-ivory ring-1 ring-white/15">
                                        <svg class="h-3.5 w-3.5 text-[#F5E3B8] shrink-0" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                                        </svg>
                                        <span>{{ $nomorWaTampil }}</span>
                                    </span>
                                @endif

                                <span
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-white/[0.09] backdrop-blur-xs px-3 py-1.5 text-[11.5px] font-medium text-ivory/90 ring-1 ring-white/15">
                                    <svg class="h-3.5 w-3.5 text-[#F5E3B8] shrink-0" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                                        <line x1="16" x2="16" y1="2" y2="6" />
                                        <line x1="8" x2="8" y1="2" y2="6" />
                                        <line x1="3" x2="21" y1="10" y2="10" />
                                    </svg>
                                    <span>Bergabung
                                        {{ $pengguna->created_at?->translatedFormat('M Y') ?? 'Baru' }}</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 divide-x divide-champagne/20 bg-white">
                        <div
                            class="flex flex-col sm:flex-row items-center justify-center gap-1.5 sm:gap-3 px-3 py-4 sm:py-4.5 text-center sm:text-left">
                            <span
                                class="inline-flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-xl bg-ivory text-charcoal/75 ring-1 ring-champagne/30 shrink-0">
                                <svg class="h-4 w-4 sm:h-[18px] sm:w-[18px]" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2" />
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <p class="font-sans tabular-nums text-lg sm:text-xl font-bold text-charcoal leading-none">
                                    {{ $totalUndangan }}
                                </p>
                                <p class="mt-1 text-[11px] sm:text-xs font-medium text-charcoal/55 truncate">
                                    Undangan</p>
                            </div>
                        </div>

                        <div
                            class="flex flex-col sm:flex-row items-center justify-center gap-1.5 sm:gap-3 px-3 py-4 sm:py-4.5 text-center sm:text-left">
                            <span
                                class="inline-flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-xl bg-sage/10 text-sage ring-1 ring-sage/20 shrink-0">
                                <svg class="h-4 w-4 sm:h-[18px] sm:w-[18px]" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="m9 12 2 2 4-4" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <p class="font-sans tabular-nums text-lg sm:text-xl font-bold text-sage leading-none">
                                    {{ $totalUndanganAktif }}
                                </p>
                                <p class="mt-1 text-[11px] sm:text-xs font-medium text-charcoal/55 truncate">
                                    Aktif</p>
                            </div>
                        </div>

                        <div
                            class="flex flex-col sm:flex-row items-center justify-center gap-1.5 sm:gap-3 px-3 py-4 sm:py-4.5 text-center sm:text-left">
                            <span
                                class="inline-flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-xl bg-champagne/15 text-[#8A6D33] ring-1 ring-champagne/30 shrink-0">
                                <svg class="h-4 w-4 sm:h-[18px] sm:w-[18px]" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                                    <path d="M8 7h8" />
                                    <path d="M8 11h8" />
                                    <path d="M8 15h5" />
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <p class="font-sans tabular-nums text-lg sm:text-xl font-bold text-[#8A6D33] leading-none">
                                    {{ $totalTransaksi }}
                                </p>
                                <p class="mt-1 text-[11px] sm:text-xs font-medium text-charcoal/55 truncate">
                                    Transaksi</p>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-stretch">
                    <section
                        class="order-1 lg:col-span-7 h-full rounded-[1.5rem] bg-white p-5 sm:p-6 shadow-xs ring-1 ring-champagne/25 flex flex-col justify-between">
                        <div class="flex items-center gap-3 pb-4 border-b border-champagne/15">
                            <span
                                class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-sage/10 text-sage ring-1 ring-sage/20 shrink-0">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M20 21a8 8 0 0 0-16 0" />
                                </svg>
                            </span>
                            <div>
                                <h2 class="font-sans text-base sm:text-lg font-bold text-charcoal tracking-tight">
                                    Data Profil Saya
                                </h2>
                                <p class="text-xs text-charcoal/60">Perbarui nama tampilan, email masuk, dan nomor WhatsApp
                                    aktif.</p>
                            </div>
                        </div>

                        <form action="{{ route('dashboard.profil.perbarui') }}" method="POST"
                            class="mt-4 flex-1 flex flex-col justify-between gap-4" data-swal-loading
                            data-swal-loading-title="Menyimpan Profil..."
                            data-swal-loading-text="Sedang memperbarui data akun Anda...">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="bagian" value="biodata">

                            <div class="space-y-4">
                                <div>
                                    <label for="profil_nama"
                                        class="block text-xs sm:text-sm font-semibold text-charcoal/85">Nama
                                        Lengkap</label>
                                    <div class="relative mt-1.5">
                                        <svg class="h-4 w-4 text-charcoal/40 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="8" r="4" />
                                            <path d="M20 21a8 8 0 0 0-16 0" />
                                        </svg>
                                        <input id="profil_nama" name="nama" type="text"
                                            value="{{ old('nama', $pengguna->nama) }}" required
                                            class="w-full rounded-xl border border-charcoal/15 bg-ivory/60 pl-10 pr-4 py-2.5 text-sm text-charcoal focus:border-sage focus:bg-white focus:ring-2 focus:ring-sage/15 focus:outline-none transition">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="profil_email"
                                            class="block text-xs sm:text-sm font-semibold text-charcoal/85">Alamat
                                            Email</label>
                                        <div class="relative mt-1.5">
                                            <svg class="h-4 w-4 text-charcoal/40 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                aria-hidden="true">
                                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                            </svg>
                                            <input id="profil_email" name="email" type="email"
                                                value="{{ old('email', $pengguna->email) }}" required
                                                class="w-full rounded-xl border border-charcoal/15 bg-ivory/60 pl-10 pr-4 py-2.5 text-sm text-charcoal focus:border-sage focus:bg-white focus:ring-2 focus:ring-sage/15 focus:outline-none transition">
                                        </div>
                                    </div>

                                    <div>
                                        <label for="profil_nomor_wa"
                                            class="block text-xs sm:text-sm font-semibold text-charcoal/85">Nomor
                                            WhatsApp</label>
                                        <div class="relative mt-1.5">
                                            <svg class="h-4 w-4 text-charcoal/40 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                aria-hidden="true">
                                                <path
                                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                                            </svg>
                                            <input id="profil_nomor_wa" name="nomor_wa" type="text"
                                                value="{{ old('nomor_wa', $pengguna->nomor_wa) }}"
                                                placeholder="Contoh: 081234567890"
                                                class="w-full rounded-xl border border-charcoal/15 bg-ivory/60 pl-10 pr-4 py-2.5 text-sm font-mono text-charcoal focus:border-sage focus:bg-white focus:ring-2 focus:ring-sage/15 focus:outline-none transition">
                                        </div>
                                        <p class="mt-1 text-[11px] text-charcoal/55">Awalan 0 otomatis disimpan ke format
                                            62.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-1 flex justify-end">
                                <button type="submit"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-sage px-5 py-2.5 text-xs sm:text-sm font-semibold text-white shadow-xs hover:bg-[#3b5047] active:scale-95 transition cursor-pointer">
                                    <svg class="h-4 w-4 text-[#F5E3B8] shrink-0" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M15.2 3a2 2 0 0 1 1.4.6l3.8 3.8a2 2 0 0 1 .6 1.4V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z" />
                                        <path d="M17 21v-7a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v7" />
                                        <path d="M7 3v4a1 1 0 0 0 1 1h7" />
                                    </svg>
                                    <span>Simpan Perubahan Profil</span>
                                </button>
                            </div>
                        </form>
                    </section>

                    <section
                        class="order-3 lg:order-2 lg:col-span-5 h-full rounded-[1.5rem] bg-white shadow-xs ring-1 ring-champagne/25 overflow-hidden flex flex-col">
                        <div class="px-5 py-4 border-b border-champagne/15 flex items-center gap-3">
                            <span
                                class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-ivory text-sage ring-1 ring-champagne/25 shrink-0">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="7" height="7" x="3" y="3" rx="1.5" />
                                    <rect width="7" height="7" x="14" y="3" rx="1.5" />
                                    <rect width="7" height="7" x="14" y="14" rx="1.5" />
                                    <rect width="7" height="7" x="3" y="14" rx="1.5" />
                                </svg>
                            </span>
                            <div>
                                <h2 class="font-sans text-base sm:text-lg font-bold text-charcoal tracking-tight">Menu Akun
                                    &amp; Bantuan</h2>
                                <p class="text-xs text-charcoal/60">Navigasi cepat &amp; layanan bantuan SesiTemu.</p>
                            </div>
                        </div>

                        <div class="flex-1 flex flex-col justify-between p-3.5 sm:p-4 gap-2.5">
                            <a href="{{ route('dashboard.index') }}"
                                class="group flex items-center justify-between gap-3 rounded-2xl bg-ivory/65 px-3.5 py-3 ring-1 ring-champagne/20 hover:bg-sage/[0.08] hover:ring-sage/35 hover:-translate-y-0.5 hover:shadow-xs active:scale-[0.99] transition-all duration-200">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <span
                                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-sage/10 text-sage ring-1 ring-sage/20 group-hover:bg-sage group-hover:text-white group-hover:scale-105 group-hover:shadow-xs transition-all duration-200 shrink-0">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <rect width="20" height="16" x="2" y="4" rx="2" />
                                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p
                                            class="text-sm font-semibold text-charcoal group-hover:text-sage transition-colors">
                                            Undangan Saya</p>
                                        <p class="text-xs text-charcoal/60 truncate">Kelola {{ $totalUndangan }} undangan
                                            digital Anda</p>
                                    </div>
                                </div>
                                <span
                                    class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-white text-charcoal/40 ring-1 ring-champagne/25 group-hover:bg-sage group-hover:text-white group-hover:ring-sage group-hover:translate-x-0.5 transition-all duration-200 shrink-0">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                                        aria-hidden="true">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                </span>
                            </a>

                            <a href="{{ route('dashboard.katalog') }}"
                                class="group flex items-center justify-between gap-3 rounded-2xl bg-ivory/65 px-3.5 py-3 ring-1 ring-champagne/20 hover:bg-champagne/12 hover:ring-champagne/55 hover:-translate-y-0.5 hover:shadow-xs active:scale-[0.99] transition-all duration-200">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <span
                                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-champagne/15 text-[#8A6D33] ring-1 ring-champagne/30 group-hover:bg-[#8A6D33] group-hover:text-white group-hover:scale-105 group-hover:shadow-xs transition-all duration-200 shrink-0">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <circle cx="13.5" cy="6.5" r=".5" fill="currentColor" />
                                            <circle cx="17.5" cy="10.5" r=".5" fill="currentColor" />
                                            <circle cx="8.5" cy="7.5" r=".5" fill="currentColor" />
                                            <circle cx="6.5" cy="12.5" r=".5" fill="currentColor" />
                                            <path
                                                d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p
                                            class="text-sm font-semibold text-charcoal group-hover:text-[#8A6D33] transition-colors">
                                            Jelajahi Katalog Tema</p>
                                        <p class="text-xs text-charcoal/60 truncate">Lihat demo desain &amp; promo katalog
                                        </p>
                                    </div>
                                </div>
                                <span
                                    class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-white text-charcoal/40 ring-1 ring-champagne/25 group-hover:bg-[#8A6D33] group-hover:text-white group-hover:ring-[#8A6D33] group-hover:translate-x-0.5 transition-all duration-200 shrink-0">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                                        aria-hidden="true">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                </span>
                            </a>

                            <a href="{{ \App\Support\PengaturanSesiTemu::urlWaAdmin($pesanWaBantuan) }}" target="_blank"
                                rel="noopener"
                                class="group flex items-center justify-between gap-3 rounded-2xl bg-ivory/65 px-3.5 py-3 ring-1 ring-champagne/20 hover:bg-emerald-50/90 hover:ring-emerald-300/80 hover:-translate-y-0.5 hover:shadow-xs active:scale-[0.99] transition-all duration-200">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <span
                                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/70 group-hover:bg-emerald-600 group-hover:text-white group-hover:scale-105 group-hover:shadow-xs transition-all duration-200 shrink-0">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path
                                                d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2Zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.313-4.984-4.359-5.141-4.563-.156-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375.203 0 .406 0 .578.016.188.016.438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.172-.328.391-.469.516-.156.156-.313.328-.141.641.172.313.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.438 1.5.313.156.484.125.672-.078.188-.203.781-.906.984-1.219.203-.313.406-.266.688-.156.281.109 1.797.844 2.109 1 .313.156.516.234.594.359.078.125.078.734-.172 1.438Z" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p
                                            class="text-sm font-semibold text-charcoal group-hover:text-emerald-700 transition-colors">
                                            Customer Service WhatsApp</p>
                                        <p class="text-xs text-charcoal/60 truncate">
                                            +{{ \App\Support\PengaturanSesiTemu::nomorWaAdmin() }}</p>
                                    </div>
                                </div>
                                <span
                                    class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-white text-charcoal/40 ring-1 ring-champagne/25 group-hover:bg-emerald-600 group-hover:text-white group-hover:ring-emerald-600 group-hover:translate-x-0.5 transition-all duration-200 shrink-0">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                                        aria-hidden="true">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                </span>
                            </a>

                            @if ($pengguna->adalahAdmin())
                                <a href="{{ route('admin.ringkasan') }}"
                                    class="group flex items-center justify-between gap-3 rounded-2xl bg-ivory/65 px-3.5 py-3 ring-1 ring-champagne/20 hover:bg-sage/[0.08] hover:ring-sage/35 hover:-translate-y-0.5 hover:shadow-xs active:scale-[0.99] transition-all duration-200">
                                    <div class="flex items-center gap-3.5 min-w-0">
                                        <span
                                            class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-sage text-[#F5E3B8] group-hover:scale-105 transition-transform duration-200 shrink-0">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                        </span>
                                        <div class="min-w-0">
                                            <p
                                                class="text-sm font-semibold text-charcoal group-hover:text-sage transition-colors">
                                                Panel Administrator</p>
                                            <p class="text-xs text-charcoal/60 truncate">Kelola seluruh platform SesiTemu
                                            </p>
                                        </div>
                                    </div>
                                    <span
                                        class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-white text-charcoal/40 ring-1 ring-champagne/25 group-hover:bg-sage group-hover:text-white group-hover:ring-sage group-hover:translate-x-0.5 transition-all duration-200 shrink-0">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="m9 18 6-6-6-6" />
                                        </svg>
                                    </span>
                                </a>
                            @endif

                            <form action="{{ route('keluar') }}" method="POST"
                                data-swal-confirm="Yakin ingin keluar dari akun SesiTemu Anda?"
                                data-swal-title="Keluar dari Akun" data-swal-confirm-button="Ya, Keluar"
                                data-swal-confirm-color="#DC2626" data-swal-loading-title="Keluar dari Akun..."
                                data-swal-loading-text="Sedang mengakhiri sesi akun Anda...">
                                @csrf
                                <button type="submit"
                                    class="group w-full flex items-center justify-between gap-3 rounded-2xl bg-red-50/45 px-3.5 py-3 text-left ring-1 ring-red-100 hover:bg-red-50 hover:ring-red-200 hover:-translate-y-0.5 hover:shadow-xs active:scale-[0.99] transition-all duration-200 cursor-pointer">
                                    <div class="flex items-center gap-3.5 min-w-0">
                                        <span
                                            class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-red-600 ring-1 ring-red-200/70 group-hover:bg-red-600 group-hover:text-white group-hover:scale-105 group-hover:shadow-xs transition-all duration-200 shrink-0">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                                <polyline points="16 17 21 12 16 7" />
                                                <line x1="21" x2="9" y1="12" y2="12" />
                                            </svg>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="text-sm font-semibold text-red-700">Keluar dari Akun</p>
                                            <p class="text-xs text-red-500/80">Akhiri sesi login perangkat ini</p>
                                        </div>
                                    </div>
                                    <span
                                        class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-white text-red-400 ring-1 ring-red-100 group-hover:bg-red-600 group-hover:text-white group-hover:ring-red-600 group-hover:translate-x-0.5 transition-all duration-200 shrink-0">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="m9 18 6-6-6-6" />
                                        </svg>
                                    </span>
                                </button>
                            </form>
                        </div>
                    </section>

                    <section
                        class="order-2 lg:order-3 lg:col-span-7 h-full rounded-[1.5rem] bg-white p-5 sm:p-6 shadow-xs ring-1 ring-champagne/25 flex flex-col justify-between">
                        <div class="flex items-center gap-3 pb-4 border-b border-champagne/15">
                            <span
                                class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-champagne/15 text-[#8A6D33] ring-1 ring-champagne/30 shrink-0">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                </svg>
                            </span>
                            <div>
                                <h2 class="font-sans text-base sm:text-lg font-bold text-charcoal tracking-tight">Keamanan
                                    &amp; Kata Sandi</h2>
                                <p class="text-xs text-charcoal/60">Ganti kata sandi secara berkala untuk menjaga keamanan
                                    akun.</p>
                            </div>
                        </div>

                        <form action="{{ route('dashboard.profil.perbarui') }}" method="POST"
                            class="mt-4 flex-1 flex flex-col justify-between gap-4" data-swal-loading
                            data-swal-loading-title="Memperbarui Kata Sandi..."
                            data-swal-loading-text="Sedang mengenkripsi dan menyimpan kata sandi baru...">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="bagian" value="kata_sandi">

                            <div class="space-y-4">
                                <div>
                                    <label for="kata_sandi_lama"
                                        class="block text-xs sm:text-sm font-semibold text-charcoal/85">Kata Sandi Saat
                                        Ini</label>
                                    <div class="relative mt-1.5">
                                        <svg class="h-4 w-4 text-charcoal/40 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect width="18" height="11" x="3" y="11" rx="2"
                                                ry="2" />
                                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                        </svg>
                                        <input id="kata_sandi_lama" name="kata_sandi_lama" type="password" required
                                            placeholder="Masukkan kata sandi lama"
                                            class="w-full rounded-xl border border-charcoal/15 bg-ivory/60 pl-10 pr-4 py-2.5 text-sm text-charcoal focus:border-sage focus:bg-white focus:ring-2 focus:ring-sage/15 focus:outline-none transition">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="kata_sandi_baru"
                                            class="block text-xs sm:text-sm font-semibold text-charcoal/85">Kata Sandi
                                            Baru</label>
                                        <div class="relative mt-1.5">
                                            <svg class="h-4 w-4 text-charcoal/40 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                aria-hidden="true">
                                                <path d="m15.5 7.5 2.3 2.3a1 1 0 0 0 1.4 0l2.1-2.1a1 1 0 0 0 0-1.4L19 4" />
                                                <path d="m21 2-9.6 9.6" />
                                                <circle cx="7.5" cy="15.5" r="5.5" />
                                            </svg>
                                            <input id="kata_sandi_baru" name="kata_sandi_baru" type="password"
                                                minlength="8" required placeholder="Minimal 8 karakter"
                                                class="w-full rounded-xl border border-charcoal/15 bg-ivory/60 pl-10 pr-4 py-2.5 text-sm text-charcoal focus:border-sage focus:bg-white focus:ring-2 focus:ring-sage/15 focus:outline-none transition">
                                        </div>
                                    </div>

                                    <div>
                                        <label for="kata_sandi_baru_confirmation"
                                            class="block text-xs sm:text-sm font-semibold text-charcoal/85">Ulangi Kata
                                            Sandi
                                            Baru</label>
                                        <div class="relative mt-1.5">
                                            <svg class="h-4 w-4 text-charcoal/40 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                aria-hidden="true">
                                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                                                <path d="m9 12 2 2 4-4" />
                                            </svg>
                                            <input id="kata_sandi_baru_confirmation" name="kata_sandi_baru_confirmation"
                                                type="password" minlength="8" required
                                                placeholder="Ketik ulang kata sandi baru"
                                                class="w-full rounded-xl border border-charcoal/15 bg-ivory/60 pl-10 pr-4 py-2.5 text-sm text-charcoal focus:border-sage focus:bg-white focus:ring-2 focus:ring-sage/15 focus:outline-none transition">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-1 flex justify-end">
                                <button type="submit"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-sage px-5 py-2.5 text-xs sm:text-sm font-semibold text-white shadow-xs hover:bg-[#3b5047] active:scale-95 transition cursor-pointer">
                                    <svg class="h-4 w-4 text-[#F5E3B8] shrink-0" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                                        <path d="m9 12 2 2 4-4" />
                                    </svg>
                                    <span>Perbarui Kata Sandi</span>
                                </button>
                            </div>
                        </form>
                    </section>

                    <section
                        class="order-4 lg:col-span-5 h-full rounded-[1.5rem] bg-white p-5 sm:p-6 shadow-xs ring-1 ring-champagne/25 flex flex-col">
                        <div class="flex items-center justify-between pb-4 border-b border-champagne/15">
                            <div class="flex items-center gap-3">
                                <span
                                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-sage/10 text-sage ring-1 ring-sage/20 shrink-0">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        aria-hidden="true">
                                        <path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                                        <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8" />
                                        <path d="M12 17.5v-11" />
                                    </svg>
                                </span>
                                <div>
                                    <h2 class="font-sans text-base sm:text-lg font-bold text-charcoal tracking-tight">
                                        Transaksi
                                        Terbaru</h2>
                                    <p class="text-xs text-charcoal/60">Riwayat aktivasi &amp; pembayaran undangan.</p>
                                </div>
                            </div>
                            <span
                                class="rounded-full bg-ivory px-2.5 py-0.5 font-sans tabular-nums text-[11px] font-semibold text-charcoal/65 ring-1 ring-champagne/25 shrink-0">{{ $totalTransaksi }}
                                total</span>
                        </div>

                        <div class="mt-4 flex-1 flex flex-col gap-3">
                            @forelse ($riwayatTransaksi as $trx)
                                @php
                                    $pasanganTrx = $trx->undangan
                                        ? trim(
                                            $trx->undangan->nama_panggilan_pria .
                                                ' & ' .
                                                $trx->undangan->nama_panggilan_wanita,
                                        )
                                        : '-';
                                    $pesanWaTrxClient =
                                        "Halo Admin SesiTemu, saya {$pengguna->nama} ingin mengonfirmasi pembayaran invoice {$trx->kode_invoice} sebesar " .
                                        \App\Models\Tema::formatRupiah($trx->total_bayar) .
                                        '.';
                                    $payloadDetailTrx = [
                                        'kode_invoice' => $trx->kode_invoice,
                                        'status' => $trx->status,
                                        'label_status' => $trx->labelStatus(),
                                        'pasangan' => $pasanganTrx,
                                        'slug' => $trx->undangan?->slug,
                                        'tema' => $trx->tema?->nama_tema ?? '-',
                                        'paket' => $trx->labelPaket(),
                                        'harga_tema' => \App\Models\Tema::formatRupiah($trx->harga_tema),
                                        'biaya_jasa_angka' => (int) $trx->biaya_jasa,
                                        'biaya_jasa' => \App\Models\Tema::formatRupiah($trx->biaya_jasa),
                                        'potongan_promo_angka' => (int) $trx->potongan_promo,
                                        'potongan_promo' => \App\Models\Tema::formatRupiah($trx->potongan_promo),
                                        'kode_promo' => $trx->promo?->kode,
                                        'total_bayar_angka' => (int) $trx->total_bayar,
                                        'total_bayar' => \App\Models\Tema::formatRupiah($trx->total_bayar),
                                        'waktu_pengajuan' =>
                                            $trx->created_at?->locale('id')->translatedFormat('d M Y, H:i') . ' WIB',
                                        'diverifikasi_pada' => $trx->diverifikasi_pada
                                            ? $trx->diverifikasi_pada->locale('id')->translatedFormat('d M Y, H:i') .
                                                ' WIB'
                                            : null,
                                        'berlaku_sampai' => $trx->undangan?->berlaku_sampai
                                            ?->locale('id')
                                            ->translatedFormat('d M Y'),
                                        'catatan_admin' => $trx->catatan_admin,
                                        'url_bukti' => $trx->urlBukti(),
                                        'url_kuitansi' => $trx->urlKuitansiPublik(),
                                        'url_kelola' => $trx->undangan
                                            ? route('dashboard.undangan.kelola', $trx->undangan)
                                            : null,
                                        'url_wa_admin' => \App\Support\PengaturanSesiTemu::urlWaAdmin(
                                            $pesanWaTrxClient,
                                        ),
                                    ];
                                @endphp
                                <div class="rounded-2xl bg-ivory/80 p-3.5 ring-1 ring-champagne/25 space-y-2">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <p class="font-mono text-xs font-bold text-charcoal">{{ $trx->kode_invoice }}
                                            </p>
                                            <p class="text-xs text-charcoal/70 truncate">
                                                {{ $trx->undangan?->nama_panggilan_pria }} &amp;
                                                {{ $trx->undangan?->nama_panggilan_wanita }} &bull;
                                                {{ $trx->tema?->nama_tema }}
                                            </p>
                                        </div>
                                        <span
                                            class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold shrink-0 {{ $trx->status === 'lunas' ? 'bg-sage/15 text-sage' : ($trx->status === 'ditolak' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800') }}">
                                            {{ $trx->labelStatus() }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between pt-1">
                                        <span
                                            class="font-sans tabular-nums text-sm font-bold text-charcoal">{{ \App\Models\Tema::formatRupiah($trx->total_bayar) }}</span>
                                        <button type="button" data-buka-detail-pembayaran
                                            data-detail="{{ json_encode($payloadDetailTrx, JSON_UNESCAPED_UNICODE) }}"
                                            @click="bukaDetailTransaksi(JSON.parse($el.dataset.detail || '{}'))"
                                            class="inline-flex items-center gap-1 text-xs font-semibold text-sage hover:underline cursor-pointer">
                                            <span>Detail Pembayaran</span>
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="m9 18 6-6-6-6" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            @empty
                                <div
                                    class="flex-1 flex flex-col items-center justify-center rounded-2xl bg-ivory/60 py-8 px-4 text-center ring-1 ring-champagne/20 space-y-2">
                                    <span
                                        class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-sage ring-1 ring-champagne/25 shadow-2xs">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <path
                                                d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z" />
                                            <path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8" />
                                            <path d="M12 17.5v-11" />
                                        </svg>
                                    </span>
                                    <div class="space-y-1">
                                        <p class="text-xs sm:text-sm font-semibold text-charcoal/80">Belum Ada Riwayat
                                            Transaksi</p>
                                        <p class="text-[11px] sm:text-xs text-charcoal/55 max-w-xs mx-auto">Riwayat
                                            pembayaran
                                            aktivasi undangan Anda akan muncul di sini.</p>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </section>
                </div>

                @php
                    $opsiUndanganTestimoni = ($undanganLayakTestimoni ?? collect())
                        ->map(static function ($u): array {
                            $pasangan = trim(
                                ($u->nama_panggilan_pria ?? '') . ' & ' . ($u->nama_panggilan_wanita ?? ''),
                            );
                            if ($pasangan === '&' || $pasangan === '') {
                                $pasangan = $u->slug;
                            }

                            return [
                                'id' => (int) $u->id,
                                'label' => $pasangan,
                                'slug' => (string) $u->slug,
                                'nama_tema' => (string) ($u->tema?->nama_tema ?? ''),
                            ];
                        })
                        ->values();

                    $undanganDefaultTestimoni = $opsiUndanganTestimoni->first();
                    $adaGalatTestimoni = $errors->hasAny(['undangan_id', 'nama_tampilan', 'rating', 'isi']);
                    $undanganTerpilihAwal = (string) old(
                        'undangan_id',
                        $testimoniSaya?->undangan_id ?? ($undanganDefaultTestimoni['id'] ?? ''),
                    );
                    $namaTampilanAwal = (string) old(
                        'nama_tampilan',
                        $testimoniSaya?->nama_tampilan ?? ($undanganDefaultTestimoni['label'] ?? $pengguna->nama),
                    );
                    $ratingAwal = (int) old('rating', $testimoniSaya?->rating ?? 5);
                    $isiTestimoniAwal = (string) old('isi', $testimoniSaya?->isi ?? '');
                    $bukaFormTestimoniAwal = !$testimoniSaya || $adaGalatTestimoni;
                @endphp

                <section id="testimoni-saya" x-data="{
                    modeForm: {{ $bukaFormTestimoniAwal ? 'true' : 'false' }},
                    rating: {{ max(1, min(5, $ratingAwal)) }},
                    hoverRating: 0,
                    undanganId: @js($undanganTerpilihAwal),
                    namaTampilan: @js($namaTampilanAwal),
                    isiTestimoni: @js($isiTestimoniAwal),
                    daftarUndangan: @js($opsiUndanganTestimoni),
                    labelRating: {
                        1: 'Kurang Puas',
                        2: 'Cukup',
                        3: 'Baik',
                        4: 'Puas',
                        5: 'Sangat Memuaskan',
                    },
                    pilihUndanganBaru(idBaru) {
                        const cocok = this.daftarUndangan.find((item) => String(item.id) === String(idBaru));
                        const namaBawaan = this.daftarUndangan.map((item) => item.label);
                        if (cocok && (!this.namaTampilan.trim() || namaBawaan.includes(this.namaTampilan.trim()))) {
                            this.namaTampilan = cocok.label;
                        }
                    },
                    get temaTerpilihLabel() {
                        const cocok = this.daftarUndangan.find((item) => String(item.id) === String(this.undanganId));
                        return cocok ? cocok.nama_tema : '';
                    },
                }"
                    class="rounded-[1.5rem] bg-white p-5 sm:p-6 shadow-xs ring-1 ring-champagne/25">
                    <div
                        class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-champagne/15">
                        <div class="flex items-center gap-3">
                            <span
                                class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-champagne/18 text-[#8A6D33] ring-1 ring-champagne/30 shrink-0">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M12 2.75l2.76 5.59 6.17.9-4.46 4.35 1.05 6.14L12 16.83l-5.52 2.9 1.05-6.14L3.07 9.24l6.17-.9L12 2.75z" />
                                </svg>
                            </span>
                            <div>
                                <h2 class="font-sans text-base sm:text-lg font-bold text-charcoal tracking-tight">
                                    Testimoni Saya
                                </h2>
                                <p class="text-xs text-charcoal/60">
                                    Bagikan pengalaman Anda menggunakan SesiTemu.
                                </p>
                            </div>
                        </div>
                    </div>

                    @if (!($bolehKirimTestimoni ?? false) && !$testimoniSaya)
                        <div
                            class="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 rounded-2xl bg-ivory/70 p-4 sm:p-5 ring-1 ring-champagne/25">
                            <div class="space-y-1">
                                <p class="text-sm font-semibold text-charcoal">
                                    Testimoni Terbuka Setelah Undangan Aktif
                                </p>
                                <p class="text-xs text-charcoal/65 leading-relaxed max-w-2xl">
                                    Untuk menjaga keaslian ulasan di halaman utama, fitur kirim testimoni aktif otomatis
                                    setelah minimal satu undangan Anda berstatus aktif atau lunas.
                                </p>
                            </div>
                            <a href="{{ route('dashboard.index') }}"
                                class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-sage px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#3b5047] transition shrink-0">
                                <span>Lihat Undangan Saya</span>
                            </a>
                        </div>
                    @else
                        @if ($testimoniSaya)
                            <div x-show="!modeForm" x-cloak class="mt-4 space-y-4">
                                <div class="rounded-2xl bg-ivory/75 p-4 sm:p-5 ring-1 ring-champagne/25 space-y-3.5">
                                    <div class="flex flex-wrap items-center justify-between gap-3">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <span
                                                class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-br from-[#273B32] to-[#3E584C] text-sm font-bold text-[#F5E3B8] ring-2 ring-champagne/30 shrink-0 select-none">
                                                {{ $testimoniSaya->inisialNama() }}
                                            </span>
                                            <div class="min-w-0">
                                                <p class="text-sm font-bold text-charcoal truncate">
                                                    {{ $testimoniSaya->nama_tampilan }}
                                                </p>
                                                <div class="mt-0.5 flex flex-wrap items-center gap-1.5">
                                                    @if ($testimoniSaya->tema?->nama_tema)
                                                        <span
                                                            class="inline-flex items-center rounded-full bg-sage/10 px-2.5 py-0.5 text-[11px] font-semibold text-sage">
                                                            {{ $testimoniSaya->tema->nama_tema }}
                                                        </span>
                                                    @endif
                                                    <span class="text-[11px] text-charcoal/50">
                                                        Dikirim
                                                        {{ $testimoniSaya->updated_at?->locale('id')->translatedFormat('d M Y') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-0.5 text-amber-500"
                                            aria-label="Rating {{ $testimoniSaya->rating }} dari 5 bintang">
                                            @for ($bintang = 1; $bintang <= 5; $bintang++)
                                                <svg class="h-4 w-4 {{ $bintang <= $testimoniSaya->rating ? 'text-amber-400' : 'text-charcoal/15' }}"
                                                    viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                    <path
                                                        d="M12 2.75l2.76 5.59 6.17.9-4.46 4.35 1.05 6.14L12 16.83l-5.52 2.9 1.05-6.14L3.07 9.24l6.17-.9L12 2.75z" />
                                                </svg>
                                            @endfor
                                        </div>
                                    </div>

                                    <p class="text-sm text-charcoal/85 leading-relaxed">
                                        &ldquo;{{ $testimoniSaya->isi }}&rdquo;
                                    </p>
                                </div>

                                @if ($bolehKirimTestimoni ?? false)
                                    <div class="flex justify-end">
                                        <button type="button" @click="modeForm = true"
                                            class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 rounded-xl border border-sage/30 bg-sage/5 px-4 py-2 text-xs font-semibold text-sage hover:bg-sage/10 transition cursor-pointer shrink-0">
                                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                                <path
                                                    d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z" />
                                            </svg>
                                            <span>Edit Testimoni</span>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if ($bolehKirimTestimoni ?? false)
                            <form x-show="modeForm" @if ($testimoniSaya) x-cloak @endif
                                action="{{ route('dashboard.testimoni.simpan') }}" method="POST" class="mt-4 space-y-4"
                                data-swal-loading data-swal-loading-title="Mengirim Testimoni..."
                                data-swal-loading-text="Sedang menyimpan testimoni Anda...">
                                @csrf

                                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                                    <div class="lg:col-span-5 space-y-4">
                                        <div>
                                            <span class="block text-xs sm:text-sm font-semibold text-charcoal/85">
                                                Rating Kepuasan <span class="text-rose-500">*</span>
                                            </span>
                                            <input type="hidden" name="rating" :value="rating">
                                            <div
                                                class="mt-2 flex items-center gap-2 rounded-xl border border-charcoal/15 bg-ivory/60 px-3.5 py-2.5">
                                                <div class="flex items-center gap-1" @mouseleave="hoverRating = 0">
                                                    @for ($bintang = 1; $bintang <= 5; $bintang++)
                                                        <button type="button" @click="rating = {{ $bintang }}"
                                                            @mouseenter="hoverRating = {{ $bintang }}"
                                                            aria-label="Beri {{ $bintang }} bintang"
                                                            class="p-0.5 transition-transform hover:scale-110 cursor-pointer focus:outline-none">
                                                            <svg class="h-6 w-6 transition-colors"
                                                                :class="(hoverRating || rating) >= {{ $bintang }} ?
                                                                    'text-amber-400' : 'text-charcoal/20'"
                                                                viewBox="0 0 24 24" fill="currentColor"
                                                                aria-hidden="true">
                                                                <path
                                                                    d="M12 2.75l2.76 5.59 6.17.9-4.46 4.35 1.05 6.14L12 16.83l-5.52 2.9 1.05-6.14L3.07 9.24l6.17-.9L12 2.75z" />
                                                            </svg>
                                                        </button>
                                                    @endfor
                                                </div>
                                                <span class="ml-auto text-xs font-semibold text-charcoal/70"
                                                    x-text="labelRating[hoverRating || rating] || 'Sangat Memuaskan'"></span>
                                            </div>
                                            @error('rating')
                                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        @if ($opsiUndanganTestimoni->count() > 1)
                                            <div>
                                                <label for="testimoni_undangan_id"
                                                    class="block text-xs sm:text-sm font-semibold text-charcoal/85">
                                                    Pilih Undangan
                                                </label>
                                                <select id="testimoni_undangan_id" name="undangan_id"
                                                    x-model="undanganId" @change="pilihUndanganBaru($event.target.value)"
                                                    class="mt-1.5 w-full rounded-xl border border-charcoal/15 bg-ivory/60 px-3.5 py-2.5 text-sm text-charcoal focus:border-sage focus:bg-white focus:ring-2 focus:ring-sage/15 focus:outline-none transition">
                                                    @foreach ($opsiUndanganTestimoni as $itemUnd)
                                                        <option value="{{ $itemUnd['id'] }}">
                                                            {{ $itemUnd['label'] }}{{ $itemUnd['nama_tema'] !== '' ? ' — ' . $itemUnd['nama_tema'] : '' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('undangan_id')
                                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        @elseif ($undanganDefaultTestimoni)
                                            <input type="hidden" name="undangan_id"
                                                value="{{ $undanganDefaultTestimoni['id'] }}">
                                        @endif

                                        <div>
                                            <label for="testimoni_nama_tampilan"
                                                class="block text-xs sm:text-sm font-semibold text-charcoal/85">
                                                Nama Pasangan / Tampilan <span class="text-rose-500">*</span>
                                            </label>
                                            <input id="testimoni_nama_tampilan" name="nama_tampilan" type="text"
                                                x-model="namaTampilan" required maxlength="100"
                                                placeholder="Contoh: Dodi & Windy"
                                                class="mt-1.5 w-full rounded-xl border border-charcoal/15 bg-ivory/60 px-3.5 py-2.5 text-sm text-charcoal focus:border-sage focus:bg-white focus:ring-2 focus:ring-sage/15 focus:outline-none transition">
                                            <p class="mt-1 text-[11px] text-charcoal/55" x-show="temaTerpilihLabel">
                                                Tema yang ditampilkan: <span class="font-semibold text-sage"
                                                    x-text="temaTerpilihLabel"></span>
                                            </p>
                                            @error('nama_tampilan')
                                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="lg:col-span-7 flex flex-col">
                                        <div class="flex items-center justify-between gap-2">
                                            <label for="testimoni_isi"
                                                class="block text-xs sm:text-sm font-semibold text-charcoal/85">
                                                Isi Testimoni <span class="text-rose-500">*</span>
                                            </label>
                                            <span class="text-[11px] font-medium tabular-nums"
                                                :class="isiTestimoni.trim().length < 15 ? 'text-charcoal/45' : 'text-sage'"
                                                x-text="`${isiTestimoni.length}/500`"></span>
                                        </div>
                                        <textarea id="testimoni_isi" name="isi" rows="5" required minlength="15" maxlength="500"
                                            x-model="isiTestimoni"
                                            placeholder="Ceritakan pengalaman Anda membuat undangan digital di SesiTemu, tampilan tema, kemudahan sebar tamu, atau respon tamu undangan..."
                                            class="mt-1.5 flex-1 w-full rounded-xl border border-charcoal/15 bg-ivory/60 px-3.5 py-2.5 text-sm text-charcoal leading-relaxed focus:border-sage focus:bg-white focus:ring-2 focus:ring-sage/15 focus:outline-none transition resize-y"></textarea>
                                        @error('isi')
                                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                        @enderror
                                        <p class="mt-1.5 text-[11px] text-charcoal/55">
                                            Minimal 15 karakter.
                                        </p>
                                    </div>
                                </div>

                                <div class="pt-1 flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-2.5">
                                    @if ($testimoniSaya)
                                        <button type="button" @click="modeForm = false"
                                            class="w-full sm:w-auto inline-flex items-center justify-center rounded-xl border border-charcoal/15 bg-white px-4 py-2.5 text-xs sm:text-sm font-semibold text-charcoal/75 hover:bg-ivory transition cursor-pointer">
                                            Batal
                                        </button>
                                    @endif
                                    <button type="submit"
                                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-sage px-5 py-2.5 text-xs sm:text-sm font-semibold text-white shadow-xs hover:bg-[#3b5047] active:scale-95 transition cursor-pointer">
                                        <svg class="h-4 w-4 text-[#F5E3B8] shrink-0" viewBox="0 0 24 24"
                                            fill="currentColor" aria-hidden="true">
                                            <path
                                                d="M12 2.75l2.76 5.59 6.17.9-4.46 4.35 1.05 6.14L12 16.83l-5.52 2.9 1.05-6.14L3.07 9.24l6.17-.9L12 2.75z" />
                                        </svg>
                                        <span>{{ $testimoniSaya ? 'Simpan Perubahan Testimoni' : 'Kirim Testimoni' }}</span>
                                    </button>
                                </div>
                            </form>
                        @endif
                    @endif
                </section>
            </main>
        </div>

        @include('dashboard._bottom-nav', ['halamanAktif' => 'profil', 'modalBuatOnPage' => false])

        @include('dashboard._modal-detail-pembayaran', [
            'ekspresiTerbuka' => 'detailTransaksi !== null',
            'aksiTutup' => 'tutupDetailTransaksi()',
            'idJudul' => 'judul-modal-detail-pembayaran-profil',
            'adalahModalAktivasi' => false,
        ])
    </div>
@endsection

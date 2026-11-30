@extends('layouts.aplikasi')

@push('kepala')
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet" />
    <style>
        .admin-sidebar-scroll::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }
        .admin-sidebar-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .admin-sidebar-scroll::-webkit-scrollbar-thumb {
            background: rgba(191, 161, 95, 0.35);
            border-radius: 9999px;
        }
        .admin-sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(191, 161, 95, 0.65);
        }
        @supports not selector(::-webkit-scrollbar) {
            .admin-sidebar-scroll {
                scrollbar-width: thin;
                scrollbar-color: rgba(191, 161, 95, 0.4) transparent;
            }
        }
    </style>
    <script>
        try {
            if (localStorage.getItem('sesitemu_admin_sidebar_ringkas') === '1') {
                document.documentElement.dataset.adminSidebarRingkas = '1';
            }
        } catch {}
    </script>
@endpush

@section('konten')
@php
    $judulHeaderAdmin = match (true) {
        request()->routeIs('admin.undangan.*') => 'Undangan',
        request()->routeIs('admin.transaksi.*') => 'Transaksi & Pembayaran',
        request()->routeIs('admin.buku-tamu.*') => 'Buku Tamu & RSVP',
        request()->routeIs('admin.testimoni.*') => 'Testimoni',
        request()->routeIs('admin.tema.*') => 'Katalog Tema',
        request()->routeIs('admin.musik.*') => 'Musik Latar',
        request()->routeIs('admin.promo.*') => 'Promo & Voucher',
        request()->routeIs('admin.laporan.*') => 'Laporan & Analitik',
        request()->routeIs('admin.aktivitas.*') => 'Log Aktivitas',
        request()->routeIs('admin.pengguna.*') => 'Pengguna',
        request()->routeIs('admin.pengaturan.*') => 'Pengaturan Platform',
        default => 'Dashboard',
    };

    $adminAktif = auth()->user();
    $namaAdmin = $adminAktif?->nama ?? 'Administrator';
    $galatProfilAdmin = $errors->getBag('profilAdmin')->any();
    $galatSandiAdmin = $errors->getBag('sandiAdmin')->any();
    $tabProfilAdminAwal = $galatSandiAdmin ? 'sandi' : 'profil';

    $jumlahTransaksiPending = (int) ($jumlahAntreanVerifikasi ?? 0);
    $jumlahTestimoniPending = (int) ($jumlahAntreanTestimoni ?? 0);
@endphp

<div
    x-data="{
        sidebarTerbuka: false,
        sidebarRingkas: document.documentElement.dataset.adminSidebarRingkas === '1',
        modalProfilAdminTerbuka: {{ ($galatProfilAdmin || $galatSandiAdmin) ? 'true' : 'false' }},
        tabProfilAdmin: '{{ $tabProfilAdminAwal }}',
        bukaModalProfilAdmin(tab = 'profil') {
            this.tabProfilAdmin = tab;
            this.modalProfilAdminTerbuka = true;
        },
        toggleSidebarRingkas() {
            this.sidebarRingkas = !this.sidebarRingkas;
            document.documentElement.dataset.adminSidebarRingkas = this.sidebarRingkas ? '1' : '0';
            try {
                localStorage.setItem('sesitemu_admin_sidebar_ringkas', this.sidebarRingkas ? '1' : '0');
            } catch {}
        }
    }"
    data-admin-panel
    class="min-h-screen w-full bg-ivory flex overflow-x-clip"
>
    <div
        x-show="sidebarTerbuka"
        x-cloak
        @click="sidebarTerbuka = false"
        aria-hidden="true"
        class="fixed inset-0 z-30 bg-black/50 backdrop-blur-xs md:hidden"
    ></div>

    <aside
        aria-label="Navigasi Panel Admin"
        data-admin-sidebar
        :class="sidebarTerbuka ? 'translate-x-0 shadow-2xl' : '-translate-x-full md:translate-x-0'"
        class="fixed inset-y-0 left-0 z-40 w-64 xl:w-72 shrink-0 bg-gradient-to-b from-[#2A3E35] to-[#203029] text-ivory border-r border-champagne/25 flex flex-col justify-between transition-[transform,width] duration-200 ease-in-out md:sticky md:top-0 md:h-screen md:translate-x-0"
    >
        <button
            type="button"
            data-sidebar-toggle
            @click="toggleSidebarRingkas()"
            :title="sidebarRingkas ? 'Perbesar sidebar' : 'Perkecil sidebar'"
            :aria-label="sidebarRingkas ? 'Perbesar sidebar' : 'Perkecil sidebar'"
            :aria-expanded="(!sidebarRingkas).toString()"
            class="hidden md:inline-flex items-center justify-center absolute -right-3.5 top-8 -translate-y-1/2 z-50 h-7 w-7 rounded-full bg-white text-[#203029] border border-champagne/45 shadow-sm hover:bg-champagne hover:border-champagne transition cursor-pointer"
        >
            <svg
                class="w-3.5 h-3.5 transition-transform duration-200"
                :class="sidebarRingkas ? 'rotate-180' : ''"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="2.2"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <path d="m15 18-6-6 6-6" />
            </svg>
        </button>

        <div class="flex flex-col flex-1 min-h-0">
            <div data-sidebar-brand class="h-16 shrink-0 px-5 border-b border-champagne/25 flex items-center justify-center relative">
                <a href="{{ route('admin.ringkasan') }}" title="Dashboard Admin SesiTemu" class="inline-flex items-center justify-center gap-2.5 leading-none">
                    <img
                        src="{{ asset('logo/logo-ikon-gelap.webp') }}"
                        alt="Logo SesiTemu"
                        class="h-9 w-9 object-contain shrink-0"
                    >
                    <span
                        data-sidebar-label
                        class="text-[22px] font-bold tracking-tight text-white whitespace-nowrap"
                        style="font-family: 'Playfair Display', Georgia, serif;"
                    >Sesi<span class="text-champagne">Temu</span></span>
                </a>

                <button
                    type="button"
                    @click="sidebarTerbuka = false"
                    aria-label="Tutup menu admin"
                    class="md:hidden absolute right-3 rounded-lg p-1.5 text-ivory/70 hover:bg-white/10 hover:text-white cursor-pointer"
                >
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div data-sidebar-profil title="{{ $namaAdmin }} — Administrator" class="mx-4 mt-4 rounded-xl bg-white/[0.04] border border-white/10 px-4 py-3.5 text-center shrink-0">
                <div data-sidebar-avatar class="relative mx-auto w-12 h-12 rounded-full bg-white/15 flex items-center justify-center text-ivory/80">
                    <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm0 2c-4.42 0-8 2.24-8 5v1h16v-1c0-2.76-3.58-5-8-5Z" />
                    </svg>
                    <span class="absolute bottom-0 right-0 w-3 h-3 rounded-full bg-emerald-500 ring-2 ring-[#25372F]" title="Online"></span>
                </div>
                <p data-sidebar-label class="mt-2.5 text-sm font-semibold text-white truncate">{{ $namaAdmin }}</p>
                <p data-sidebar-label class="mt-0.5 text-xs text-ivory/60">Administrator</p>
            </div>

            <nav class="admin-sidebar-scroll flex-1 px-4 pt-6 pb-4 space-y-1 overflow-y-auto text-[13px]">
                <p data-sidebar-label class="px-3 pb-0.5 text-[10px] font-semibold uppercase tracking-[0.2em] text-ivory/45">
                    MAIN
                </p>

                <a
                    href="{{ route('admin.ringkasan') }}"
                    title="Dashboard"
                    class="flex items-center gap-3 rounded-xl px-3.5 py-2 transition {{ request()->routeIs('admin.ringkasan') ? 'bg-champagne text-[#203029] font-semibold shadow-sm' : 'text-ivory/80 hover:bg-white/10 hover:text-white' }}"
                >
                    <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path d="M3 3a2 2 0 0 1 2-2h3a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3Zm8-1a1 1 0 0 1 1-1h5a2 2 0 0 1 2 2v5a1 1 0 0 1-1 1h-6a1 1 0 0 1-1-1V2Zm-9 9a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v5a2 2 0 0 1-2 2H3a1 1 0 0 1-1-1v-6Zm10 0a1 1 0 0 1 1-1h5a1 1 0 0 1 1 1v4a2 2 0 0 1-2 2h-4a1 1 0 0 1-1-1v-5Z" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                <div class="pt-2.5 mt-2.5 border-t border-white/10 space-y-1">
                    <p data-sidebar-label class="px-3 pb-0.5 text-[10px] font-semibold uppercase tracking-[0.2em] text-ivory/45">
                        LAYANAN
                    </p>

                    <a
                        href="{{ route('admin.transaksi.index') }}"
                        title="Transaksi"
                        class="relative flex items-center justify-between gap-2 rounded-xl px-3.5 py-2 transition {{ request()->routeIs('admin.transaksi.*') ? 'bg-champagne text-[#203029] font-semibold shadow-sm' : 'text-ivory/80 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span data-sidebar-item class="flex items-center gap-3 min-w-0">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                            <span class="truncate">Transaksi</span>
                        </span>
                        @if ($jumlahTransaksiPending > 0)
                            <span data-sidebar-badge class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-rose-500 px-1.5 text-[10px] font-bold text-white">
                                {{ $jumlahTransaksiPending }}
                            </span>
                        @endif
                    </a>

                    <a
                        href="{{ route('admin.undangan.index') }}"
                        title="Undangan"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2 transition {{ request()->routeIs('admin.undangan.*') ? 'bg-champagne text-[#203029] font-semibold shadow-sm' : 'text-ivory/80 hover:bg-white/10 hover:text-white' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>Undangan</span>
                    </a>

                    <a
                        href="{{ route('admin.buku-tamu.index') }}"
                        title="Buku Tamu &amp; RSVP"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2 transition {{ request()->routeIs('admin.buku-tamu.*') ? 'bg-champagne text-[#203029] font-semibold shadow-sm' : 'text-ivory/80 hover:bg-white/10 hover:text-white' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                        </svg>
                        <span>Buku Tamu &amp; RSVP</span>
                    </a>

                    <a
                        href="{{ route('admin.testimoni.index') }}"
                        title="Testimoni"
                        class="relative flex items-center justify-between gap-2 rounded-xl px-3.5 py-2 transition {{ request()->routeIs('admin.testimoni.*') ? 'bg-champagne text-[#203029] font-semibold shadow-sm' : 'text-ivory/80 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span data-sidebar-item class="flex items-center gap-3 min-w-0">
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                            </svg>
                            <span class="truncate">Testimoni</span>
                        </span>
                        @if ($jumlahTestimoniPending > 0)
                            <span data-sidebar-badge class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-amber-500 px-1.5 text-[10px] font-bold text-white">
                                {{ $jumlahTestimoniPending }}
                            </span>
                        @endif
                    </a>
                </div>

                <div class="pt-2.5 mt-2.5 border-t border-white/10 space-y-1">
                    <p data-sidebar-label class="px-3 pb-0.5 text-[10px] font-semibold uppercase tracking-[0.2em] text-ivory/45">
                        KATALOG &amp; ASET
                    </p>

                    <a
                        href="{{ route('admin.tema.index') }}"
                        title="Tema"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2 transition {{ request()->routeIs('admin.tema.*') ? 'bg-champagne text-[#203029] font-semibold shadow-sm' : 'text-ivory/80 hover:bg-white/10 hover:text-white' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                        </svg>
                        <span>Katalog Tema</span>
                    </a>

                    <a
                        href="{{ route('admin.musik.index') }}"
                        title="Musik Latar"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2 transition {{ request()->routeIs('admin.musik.*') ? 'bg-champagne text-[#203029] font-semibold shadow-sm' : 'text-ivory/80 hover:bg-white/10 hover:text-white' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
                        </svg>
                        <span>Musik Latar</span>
                    </a>

                    <a
                        href="{{ route('admin.promo.index') }}"
                        title="Promo &amp; Voucher"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2 transition {{ request()->routeIs('admin.promo.*') ? 'bg-champagne text-[#203029] font-semibold shadow-sm' : 'text-ivory/80 hover:bg-white/10 hover:text-white' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        <span>Promo &amp; Voucher</span>
                    </a>
                </div>

                <div class="pt-2.5 mt-2.5 border-t border-white/10 space-y-1">
                    <p data-sidebar-label class="px-3 pb-0.5 text-[10px] font-semibold uppercase tracking-[0.2em] text-ivory/45">
                        SISTEM &amp; LAPORAN
                    </p>

                    <a
                        href="{{ route('admin.laporan.index') }}"
                        title="Laporan &amp; Analitik"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2 transition {{ request()->routeIs('admin.laporan.*') ? 'bg-champagne text-[#203029] font-semibold shadow-sm' : 'text-ivory/80 hover:bg-white/10 hover:text-white' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span>Laporan &amp; Analitik</span>
                    </a>

                    <a
                        href="{{ route('admin.aktivitas.index') }}"
                        title="Log Aktivitas"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2 transition {{ request()->routeIs('admin.aktivitas.*') ? 'bg-champagne text-[#203029] font-semibold shadow-sm' : 'text-ivory/80 hover:bg-white/10 hover:text-white' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Log Aktivitas</span>
                    </a>

                    <a
                        href="{{ route('admin.pengguna.index') }}"
                        title="Pengguna"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2 transition {{ request()->routeIs('admin.pengguna.*') ? 'bg-champagne text-[#203029] font-semibold shadow-sm' : 'text-ivory/80 hover:bg-white/10 hover:text-white' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Pengguna</span>
                    </a>

                    <a
                        href="{{ route('admin.pengaturan.index') }}"
                        title="Pengaturan"
                        class="flex items-center gap-3 rounded-xl px-3.5 py-2 transition {{ request()->routeIs('admin.pengaturan.*') ? 'bg-champagne text-[#203029] font-semibold shadow-sm' : 'text-ivory/80 hover:bg-white/10 hover:text-white' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Pengaturan</span>
                    </a>
                </div>
            </nav>
        </div>

        <div data-sidebar-footer class="p-3.5 border-t border-white/10 bg-black/15">
            <form action="{{ route('keluar') }}" method="POST">
                @csrf
                <button
                    type="submit"
                    title="Keluar"
                    class="w-full flex items-center justify-center gap-1.5 rounded-xl px-3.5 py-2 sm:rounded-lg sm:px-3 sm:py-1.5 border border-ivory/25 text-xs font-semibold text-ivory hover:bg-white/10 hover:text-white transition cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span data-sidebar-label>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 min-w-0 flex flex-col">
        <header aria-label="Header Panel Admin" class="sticky top-0 z-20 h-16 shrink-0 bg-white/95 backdrop-blur-md border-b border-champagne/25">
            <div class="w-full h-full px-4 sm:px-6 lg:px-8 xl:px-10 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        @click="sidebarTerbuka = true"
                        aria-label="Buka menu admin"
                        class="md:hidden inline-flex items-center justify-center rounded-xl border border-charcoal/15 p-2 text-charcoal hover:bg-ivory transition cursor-pointer"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div class="min-w-0 leading-tight">
                        <p class="text-base font-bold text-charcoal truncate">
                            @yield('header_admin', $judulHeaderAdmin)
                        </p>
                        <p class="text-xs text-charcoal/55 truncate">
                            Administrator
                        </p>
                    </div>
                </div>

                <div
                    x-data="{ menuProfilTerbuka: false }"
                    @click.outside="menuProfilTerbuka = false"
                    @keydown.escape.window="menuProfilTerbuka = false"
                    class="relative shrink-0"
                >
                    <button
                        type="button"
                        @click="menuProfilTerbuka = !menuProfilTerbuka"
                        aria-label="Menu profil admin"
                        :aria-expanded="menuProfilTerbuka.toString()"
                        class="inline-flex items-center gap-2.5 rounded-xl px-2 py-1 hover:bg-ivory transition cursor-pointer"
                    >
                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-charcoal/10 text-charcoal/65">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm0 2c-4.42 0-8 2.24-8 5v1h16v-1c0-2.76-3.58-5-8-5Z" />
                            </svg>
                        </span>
                        <span class="hidden sm:block text-left leading-tight">
                            <span class="block text-xs font-semibold text-charcoal">{{ $namaAdmin }}</span>
                            <span class="block text-[11px] text-charcoal/55">Administrator</span>
                        </span>
                    </button>

                    <div
                        x-show="menuProfilTerbuka"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                        class="absolute right-0 mt-2 w-60 rounded-xl bg-white shadow-xl ring-1 ring-black/10 p-3 z-30"
                    >
                        <div class="flex items-center gap-3 px-1 pb-3 border-b border-charcoal/10">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-charcoal/10 text-charcoal/65">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm0 2c-4.42 0-8 2.24-8 5v1h16v-1c0-2.76-3.58-5-8-5Z" />
                                </svg>
                            </span>
                            <div class="min-w-0 leading-tight">
                                <p class="text-xs font-semibold text-charcoal truncate">{{ $namaAdmin }}</p>
                                <p class="text-[11px] text-charcoal/55 mt-0.5">Administrator</p>
                            </div>
                        </div>

                        <div class="mt-2 space-y-1">
                            <button
                                type="button"
                                @click="menuProfilTerbuka = false; bukaModalProfilAdmin('profil')"
                                data-buka-modal-profil-admin
                                class="w-full flex items-center gap-2 text-left rounded-lg px-2.5 py-2 text-xs font-medium text-charcoal hover:bg-ivory transition cursor-pointer"
                            >
                                <svg class="h-3.5 w-3.5 text-sage shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                                <span>Profil Saya</span>
                            </button>

                            <button
                                type="button"
                                @click="menuProfilTerbuka = false; bukaModalProfilAdmin('sandi')"
                                data-buka-modal-sandi-admin
                                class="w-full flex items-center gap-2 text-left rounded-lg px-2.5 py-2 text-xs font-medium text-charcoal hover:bg-ivory transition cursor-pointer"
                            >
                                <svg class="h-3.5 w-3.5 text-amber-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                                <span>Ganti Kata Sandi</span>
                            </button>

                            <div class="border-t border-charcoal/10 my-1"></div>

                            <form action="{{ route('keluar') }}" method="POST">
                                @csrf
                                <button
                                    type="submit"
                                    class="w-full flex items-center gap-2 text-left rounded-lg px-2.5 py-2 text-xs font-medium text-rose-700 hover:bg-rose-50 transition cursor-pointer"
                                >
                                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                        <polyline points="16 17 21 12 16 7"/>
                                        <line x1="21" x2="9" y1="12" y2="12"/>
                                    </svg>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 min-w-0 w-full px-4 sm:px-6 lg:px-8 xl:px-10 py-5 sm:py-8 space-y-5 sm:space-y-6">
            @yield('isi_admin')
        </main>
    </div>

    <div
        x-show="modalProfilAdminTerbuka"
        x-cloak
        x-transition.opacity.duration.150ms
        @click.self="modalProfilAdminTerbuka = false"
        @keydown.escape.window="if (modalProfilAdminTerbuka && !window.Swal?.isVisible()) modalProfilAdminTerbuka = false"
        role="dialog"
        aria-modal="true"
        aria-labelledby="judul-modal-profil-admin"
        class="fixed inset-0 z-50 flex items-center justify-center bg-charcoal/60 backdrop-blur-xs p-3 sm:p-4 overflow-y-auto"
    >
        <div class="relative w-full max-w-md rounded-xl bg-white p-5 sm:p-6 shadow-2xl ring-1 ring-champagne/30 my-auto">
            <div class="flex items-start justify-between gap-4 pb-4 border-b border-champagne/20">
                <div>
                    <h2 id="judul-modal-profil-admin" class="font-sans text-base sm:text-lg font-bold text-charcoal tracking-tight">Akun Administrator</h2>
                    <p class="text-xs text-charcoal/60 mt-0.5">Kelola informasi profil dan keamanan kata sandi akun Anda.</p>
                </div>

                <button
                    type="button"
                    @click="modalProfilAdminTerbuka = false"
                    aria-label="Tutup modal akun admin"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-ivory text-charcoal/60 hover:bg-champagne/15 hover:text-charcoal cursor-pointer transition shrink-0"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18"/>
                        <path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>

            <div class="mt-4 grid grid-cols-2 rounded-lg bg-ivory p-1 ring-1 ring-champagne/25">
                <button
                    type="button"
                    @click="tabProfilAdmin = 'profil'"
                    :class="tabProfilAdmin === 'profil' ? 'bg-white text-sage shadow-xs font-bold ring-1 ring-champagne/25' : 'text-charcoal/65 font-semibold hover:text-charcoal'"
                    class="rounded-md py-1.5 text-xs transition cursor-pointer"
                >
                    Profil Saya
                </button>
                <button
                    type="button"
                    @click="tabProfilAdmin = 'sandi'"
                    :class="tabProfilAdmin === 'sandi' ? 'bg-white text-sage shadow-xs font-bold ring-1 ring-champagne/25' : 'text-charcoal/65 font-semibold hover:text-charcoal'"
                    class="rounded-md py-1.5 text-xs transition cursor-pointer"
                >
                    Ganti Kata Sandi
                </button>
            </div>

            <form
                x-show="tabProfilAdmin === 'profil'"
                action="{{ route('admin.profil.update') }}"
                method="POST"
                class="mt-4 space-y-3.5"
                data-swal-loading
                data-swal-loading-title="Menyimpan Profil..."
            >
                @csrf
                @method('PUT')

                <div>
                    <label for="admin_profil_nama" class="block text-xs font-semibold text-charcoal/80 mb-1">Nama Lengkap</label>
                    <input
                        id="admin_profil_nama"
                        type="text"
                        name="nama"
                        value="{{ $galatProfilAdmin ? old('nama') : ($adminAktif?->nama ?? '') }}"
                        required
                        class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                    >
                    @error('nama', 'profilAdmin')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="admin_profil_email" class="block text-xs font-semibold text-charcoal/80 mb-1">Email</label>
                    <input
                        id="admin_profil_email"
                        type="email"
                        name="email"
                        value="{{ $galatProfilAdmin ? old('email') : ($adminAktif?->email ?? '') }}"
                        required
                        class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                    >
                    @error('email', 'profilAdmin')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="admin_profil_wa" class="block text-xs font-semibold text-charcoal/80 mb-1">Nomor WhatsApp (Opsional)</label>
                    <input
                        id="admin_profil_wa"
                        type="text"
                        name="nomor_wa"
                        value="{{ $galatProfilAdmin ? old('nomor_wa') : ($adminAktif?->nomor_wa ?? '') }}"
                        placeholder="08xxxxxxxxxx"
                        class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                    >
                    @error('nomor_wa', 'profilAdmin')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-3 border-t border-champagne/20 flex items-center justify-end gap-2">
                    <button
                        type="button"
                        @click="modalProfilAdminTerbuka = false"
                        class="inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/20 bg-charcoal/[0.06] font-semibold text-charcoal/85 hover:bg-charcoal/[0.11] transition cursor-pointer"
                    >
                        <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                        <span>Batal</span>
                    </button>
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-sm sm:rounded-lg sm:px-3.5 sm:py-1.5 sm:text-xs bg-sage font-semibold text-white hover:bg-[#3b5047] transition cursor-pointer"
                    >
                        <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M15.2 3a2 2 0 0 1 1.4.6l3.8 3.8a2 2 0 0 1 .6 1.4V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z" />
                            <path d="M17 21v-7a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v7" />
                            <path d="M7 3v4a1 1 0 0 0 1 1h7" />
                        </svg>
                        <span>Simpan Profil</span>
                    </button>
                </div>
            </form>

            <form
                x-show="tabProfilAdmin === 'sandi'"
                x-cloak
                action="{{ route('admin.profil.sandi') }}"
                method="POST"
                class="mt-4 space-y-3.5"
                data-swal-loading
                data-swal-loading-title="Memperbarui Kata Sandi..."
            >
                @csrf
                @method('PUT')

                <div>
                    <label for="admin_sandi_saat_ini" class="block text-xs font-semibold text-charcoal/80 mb-1">Kata Sandi Saat Ini</label>
                    <input
                        id="admin_sandi_saat_ini"
                        type="password"
                        name="sandi_saat_ini"
                        required
                        autocomplete="current-password"
                        class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                    >
                    @error('sandi_saat_ini', 'sandiAdmin')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="admin_sandi_baru" class="block text-xs font-semibold text-charcoal/80 mb-1">Kata Sandi Baru (min. 8 karakter)</label>
                    <input
                        id="admin_sandi_baru"
                        type="password"
                        name="sandi_baru"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                    >
                    @error('sandi_baru', 'sandiAdmin')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="admin_sandi_baru_konfirmasi" class="block text-xs font-semibold text-charcoal/80 mb-1">Konfirmasi Kata Sandi Baru</label>
                    <input
                        id="admin_sandi_baru_konfirmasi"
                        type="password"
                        name="sandi_baru_confirmation"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        class="w-full rounded-xl px-3.5 py-2.5 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/15 bg-ivory/60 focus:border-sage focus:bg-white focus:outline-none"
                    >
                </div>

                <div class="pt-3 border-t border-champagne/20 flex items-center justify-end gap-2">
                    <button
                        type="button"
                        @click="modalProfilAdminTerbuka = false"
                        class="inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-sm sm:rounded-lg sm:px-3 sm:py-1.5 sm:text-xs border border-charcoal/20 bg-charcoal/[0.06] font-semibold text-charcoal/85 hover:bg-charcoal/[0.11] transition cursor-pointer"
                    >
                        <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                        <span>Batal</span>
                    </button>
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-sm sm:rounded-lg sm:px-3.5 sm:py-1.5 sm:text-xs bg-sage font-semibold text-white hover:bg-[#3b5047] transition cursor-pointer"
                    >
                        <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M15.2 3a2 2 0 0 1 1.4.6l3.8 3.8a2 2 0 0 1 .6 1.4V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z" />
                            <path d="M17 21v-7a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v7" />
                            <path d="M7 3v4a1 1 0 0 0 1 1h7" />
                        </svg>
                        <span>Perbarui Sandi</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

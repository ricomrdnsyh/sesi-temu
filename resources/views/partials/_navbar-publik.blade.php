@php
    $dalamBerandaNav = (bool) ($dalamBeranda ?? false);
    $halamanAktifNav = (string) ($halamanAktif ?? ($dalamBerandaNav ? 'beranda' : ''));
    $tampilTestimoniNav = (bool) ($tampilkanLinkTestimoni ?? true);
@endphp

<header class="sticky top-0 z-40 bg-ivory/95 backdrop-blur-md border-b border-champagne/20 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto h-14 md:h-16 flex items-center justify-between gap-3">
        <a href="{{ route('beranda') }}" class="flex items-center group shrink-0">
            <img src="{{ asset('logo/logo-horizontal.webp') }}" alt="Logo SesiTemu"
                class="h-9 sm:h-11 w-auto object-contain transition-transform duration-200 group-hover:scale-[1.03]">
            <span class="sr-only">SesiTemu</span>
        </a>

        <div class="flex md:hidden items-center gap-2 shrink-0">
            @if ($dalamBerandaNav)
                <button type="button" @click="sheetBuatTerbuka = true"
                    class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1.5 text-[11px] font-semibold text-charcoal ring-1 ring-champagne/35 shadow-2xs hover:border-sage transition cursor-pointer">
                    <svg class="w-3.5 h-3.5 text-sage" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                        <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                    </svg>
                    <span>Cek Link</span>
                </button>
            @else
                <a href="{{ route('beranda', ['buat' => 1]) }}"
                    class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1.5 text-[11px] font-semibold text-charcoal ring-1 ring-champagne/35 shadow-2xs hover:border-sage transition">
                    <svg class="w-3.5 h-3.5 text-sage" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                        <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                    </svg>
                    <span>Cek Link</span>
                </a>
            @endif
        </div>

        <nav class="hidden md:flex items-center gap-6 lg:gap-7 text-sm font-medium text-charcoal/80">
            @if ($dalamBerandaNav)
                <a href="#beranda" @click="seksiAktif = 'beranda'"
                    :class="seksiAktif === 'beranda' ? 'text-sage font-semibold' : ''"
                    class="hover:text-sage transition">Beranda</a>
                <a href="#keunggulan" @click="seksiAktif = 'fitur'"
                    :class="seksiAktif === 'fitur' ? 'text-sage font-semibold' : ''"
                    class="hover:text-sage transition">Fitur</a>
                @if ($tampilTestimoniNav)
                    <a href="#testimoni" @click="seksiAktif = 'testimoni'"
                        :class="seksiAktif === 'testimoni' ? 'text-sage font-semibold' : ''"
                        class="hover:text-sage transition">Testimoni</a>
                @endif
                <a href="#katalog-tema" @click="seksiAktif = 'tema'"
                    :class="seksiAktif === 'tema' ? 'text-sage font-semibold' : ''"
                    class="hover:text-sage transition">Katalog Tema</a>
                <a href="#paket-harga" @click="seksiAktif = 'harga'"
                    :class="seksiAktif === 'harga' ? 'text-sage font-semibold' : ''"
                    class="hover:text-sage transition">Paket Harga</a>
                <a href="#faq" @click="seksiAktif = 'faq'"
                    :class="seksiAktif === 'faq' ? 'text-sage font-semibold' : ''"
                    class="hover:text-sage transition">FAQ</a>
            @else
                <a href="{{ route('beranda') }}"
                    class="hover:text-sage transition {{ $halamanAktifNav === 'beranda' ? 'text-sage font-semibold' : '' }}">Beranda</a>
                <a href="{{ route('beranda') }}#keunggulan"
                    class="hover:text-sage transition">Fitur</a>
                @if ($tampilTestimoniNav)
                    <a href="{{ route('halaman.testimoni') }}"
                        class="hover:text-sage transition {{ $halamanAktifNav === 'testimoni' ? 'text-sage font-semibold' : '' }}">Testimoni</a>
                @endif
                <a href="{{ route('beranda') }}#katalog-tema"
                    class="hover:text-sage transition">Katalog Tema</a>
                <a href="{{ route('beranda') }}#paket-harga"
                    class="hover:text-sage transition">Paket Harga</a>
                <a href="{{ route('beranda') }}#faq"
                    class="hover:text-sage transition">FAQ</a>
            @endif
        </nav>

        <div class="hidden md:flex items-center gap-2 sm:gap-3 shrink-0">
            @auth
                <a href="{{ auth()->user()->adalahAdmin() ? '/admin' : '/dashboard' }}"
                    class="rounded-xl bg-sage px-3.5 sm:px-4 py-1.5 sm:py-2 text-xs sm:text-sm font-semibold text-white hover:bg-sage/90 transition">
                    {{ auth()->user()->adalahAdmin() ? 'Panel Admin' : 'Dashboard Saya' }}
                </a>
            @else
                <a href="{{ route('daftar') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-sage px-4 py-2 text-xs sm:text-sm font-semibold text-white shadow-sm hover:bg-sage/90 hover:-translate-y-0.5 transition">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 shrink-0" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <line x1="12" x2="12" y1="5" y2="19" />
                        <line x1="5" x2="19" y1="12" y2="12" />
                    </svg>
                    <span>Buat Undangan</span>
                </a>
                <a href="{{ route('login') }}"
                    class="inline-flex items-center gap-1.5 rounded-xl border-[1.5px] border-sage bg-white/85 px-3 sm:px-4 py-1.5 sm:py-2 text-xs sm:text-sm font-semibold text-sage hover:bg-sage/10 hover:-translate-y-0.5 transition shadow-2xs">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 shrink-0" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                        <polyline points="10 17 15 12 10 7" />
                        <line x1="15" x2="3" y1="12" y2="12" />
                    </svg>
                    <span>Masuk</span>
                </a>
            @endauth
        </div>
    </div>
</header>

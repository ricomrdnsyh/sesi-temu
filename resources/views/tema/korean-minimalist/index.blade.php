@php
    $asetKorean = [
        'latar' => asset('aset-tema/korean-minimalist/latar-utama.webp'),
    ];

    $dataTema = \App\Support\DataTemaUndangan::siapkan(
        $undangan,
        $modeDemo ?? false,
        $modePratinjau ?? false,
        'premium',
        $asetKorean['latar'],
    );
    extract($dataTema, EXTR_SKIP);

    $tanggalAcaraUtama = $acaraPertama?->tanggal_acara ?? now()->addDays(64);
    $bulanKalender = (int) $tanggalAcaraUtama->format('n');
    $tahunKalender = (int) $tanggalAcaraUtama->format('Y');
    $hariWedding = (int) $tanggalAcaraUtama->format('j');
    $awalBulan = \Carbon\Carbon::create($tahunKalender, $bulanKalender, 1);
    $offsetHariAwal = $awalBulan->dayOfWeek;
    $jumlahHariBulan = $awalBulan->daysInMonth;
    $namaBulanId = strtoupper($awalBulan->locale('id')->translatedFormat('F'));
    $angkaBulanDuaDigit = $awalBulan->format('m');
    $angkaHariDuaDigit = str_pad((string) $hariWedding, 2, '0', STR_PAD_LEFT);
    $namaHariId = strtoupper($tanggalAcaraUtama->locale('id')->translatedFormat('l'));
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .kr-serif {
            font-family: var(--font-tema-judul, 'Cormorant Garamond', Georgia, serif);
        }
        .kr-sans {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }

        /* Modern Korean Minimalist Envelope / Paper-Fade Reveal (Distinct from Elegan Slide-Up) */
        .tirai-fade-halus.tirai-seoul-belah {
            opacity: 1;
            transform: scale(1);
            clip-path: inset(0% 0% 0% 0%);
            visibility: visible;
            transition:
                clip-path 1.65s cubic-bezier(0.76, 0, 0.24, 1),
                opacity 0.55s ease 1.15s,
                transform 1.65s cubic-bezier(0.76, 0, 0.24, 1),
                visibility 0s linear 0s;
            will-change: clip-path, transform, opacity;
        }
        .tirai-fade-halus.tirai-seoul-belah.tirai-terbuka {
            clip-path: inset(0% 0% 100% 0%);
            transform: scale(1.03);
            opacity: 0;
            visibility: hidden;
            transition:
                clip-path 1.65s cubic-bezier(0.76, 0, 0.24, 1),
                opacity 0.55s ease 1.15s,
                transform 1.65s cubic-bezier(0.76, 0, 0.24, 1),
                visibility 0s linear 1.7s;
        }

        @keyframes krHeroZoom {
            0% { transform: scale(1.09); filter: brightness(1.06); }
            100% { transform: scale(1.01); filter: brightness(1); }
        }
        @keyframes krTextReveal {
            0% { opacity: 0; transform: translate3d(0, 22px, 0); }
            100% { opacity: 1; transform: translate3d(0, 0, 0); }
        }
        @keyframes krLineExpand {
            0% { transform: scaleX(0); opacity: 0; }
            100% { transform: scaleX(1); opacity: 1; }
        }
        @keyframes krScrollLine {
            0% { transform: translateY(-100%); opacity: 0; }
            35% { opacity: 1; }
            100% { transform: translateY(115%); opacity: 0; }
        }
        @keyframes krHariPulse {
            0%, 100% { transform: scale(1); opacity: 0.45; }
            50% { transform: scale(1.24); opacity: 0.12; }
        }
        @keyframes krSunDrift {
            0%, 100% { opacity: 0.35; transform: translate3d(-4%, -2%, 0); }
            50% { opacity: 0.65; transform: translate3d(4%, 3%, 0); }
        }

        .kr-foto-hero-masuk { animation: krHeroZoom 2.2s cubic-bezier(0.16, 1, 0.3, 1) 0.35s both; will-change: transform, filter; }
        .kr-reveal-1 { animation: krTextReveal 0.95s cubic-bezier(0.16, 1, 0.3, 1) 0.72s both; }
        .kr-reveal-2 { animation: krTextReveal 1.05s cubic-bezier(0.16, 1, 0.3, 1) 0.9s both; }
        .kr-reveal-3 { animation: krTextReveal 1s cubic-bezier(0.16, 1, 0.3, 1) 1.08s both; }
        .kr-line-grow { animation: krLineExpand 1.1s cubic-bezier(0.16, 1, 0.3, 1) 0.85s both; transform-origin: left center; }
        .kr-scroll-track { animation: krScrollLine 2.2s cubic-bezier(0.45, 0, 0.55, 1) infinite; }
        .kr-hari-pulse { animation: krHariPulse 2.8s ease-in-out infinite; }
        .kr-sun-drift { animation: krSunDrift 11s ease-in-out infinite; }

        /* Seamless Flat Editorial Paper — ZERO Elegan stacked cards */
        main[data-sinema-gsap="korean-minimalist"] {
            transform: none !important;
            perspective: none !important;
            transform-style: flat !important;
            overflow: visible !important;
        }

        @media (prefers-reduced-motion: reduce) {
            .kr-foto-hero-masuk,
            .kr-reveal-1,
            .kr-reveal-2,
            .kr-reveal-3,
            .kr-line-grow { animation: none !important; opacity: 1 !important; transform: none !important; filter: none !important; }
            .kr-scroll-track,
            .kr-hari-pulse,
            .kr-sun-drift { animation: none !important; }
            .tirai-fade-halus.tirai-seoul-belah,
            .tirai-fade-halus.tirai-seoul-belah.tirai-terbuka { transition: none !important; clip-path: none !important; transform: none !important; }
            .tirai-fade-halus.tirai-seoul-belah.tirai-terbuka { opacity: 0; visibility: hidden; }
        }
    </style>
</head>
<body
    x-data="temaUndangan()"
    :class="undanganTerbuka ? 'overflow-x-hidden' : 'overflow-hidden h-screen'"
    class="kr-sans bg-[#ECE5DC] text-[#262220] antialiased relative selection:bg-[#D4A5A5]/35 selection:text-[#262220]"
>
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.korean-minimalist.partials._panggung-desktop')

        <div data-kolom-undangan class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_54px_rgba(38,34,32,0.12)] lg:border-x border-[#E4DBD1] bg-[#FDFBF7]">
            {{-- Ultra-Minimalist Floating Inset Top Header (Clear of Rounded Phone Bezel Corners!) --}}
            <header
                x-show="undanganTerbuka && !galeriModalTerbuka"
                x-cloak
                x-transition.opacity.duration.350ms
                x-data="{
                    menuTerbuka: false,
                    lompat(id) {
                        this.menuTerbuka = false;
                        if (window.SesiTemuSinema?.gulirKeSeksi) {
                            window.SesiTemuSinema.gulirKeSeksi('#' + id);
                            return;
                        }
                        document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }"
                class="fixed top-4 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] px-5 z-[55] pointer-events-none"
            >
                <div class="pointer-events-auto relative overflow-hidden rounded-xl bg-[#FDFBF7]/92 backdrop-blur-md border border-[#E3D9CE] shadow-[0_10px_28px_-14px_rgba(38,34,32,0.18)]">
                    <div class="flex items-center justify-between px-4 py-2">
                        <button type="button" @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                            class="text-[9.5px] font-medium uppercase tracking-[0.26em] text-[#262220] cursor-pointer">
                            {{ $undangan->nama_panggilan_pria }} &middot; {{ $undangan->nama_panggilan_wanita }}
                        </button>
                        <div class="flex items-center gap-2.5">
                            <span class="text-[9px] tracking-[0.2em] text-[#8B7D76] tabular-nums">{{ $angkaBulanDuaDigit }}.{{ $angkaHariDuaDigit }}</span>
                            <button type="button" @click="menuTerbuka = !menuTerbuka" aria-label="Menu bagian undangan"
                                class="inline-flex items-center gap-1 rounded-md border border-[#DDD3C8] bg-white px-2.5 py-0.5 text-[8.5px] font-semibold uppercase tracking-[0.2em] text-[#262220] hover:bg-[#262220] hover:text-[#FDFBF7] transition cursor-pointer">
                                <span x-text="menuTerbuka ? 'TUTUP' : 'MENU'">MENU</span>
                            </button>
                        </div>
                    </div>
                    <div class="h-[2px] w-full bg-[#262220]/8">
                        <div class="h-full bg-[#262220] transition-all duration-150" :style="'width: ' + scrollPersen + '%'"></div>
                    </div>
                </div>

                {{-- Minimalist Korean Paper Drop-Down Menu --}}
                <div x-show="menuTerbuka" x-cloak
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-2"
                    class="pointer-events-auto mt-1.5 rounded-xl bg-[#FDFBF7]/98 backdrop-blur-lg border border-[#E3D9CE] px-3.5 py-3.5 shadow-lg">
                    <div class="grid grid-cols-3 gap-2 text-center">
                        <button type="button" @click="lompat('kr-mempelai')" class="border border-[#EAE2D8] bg-white py-2 text-[9.5px] font-medium uppercase tracking-[0.18em] text-[#262220] hover:bg-[#262220] hover:text-white transition cursor-pointer">Mempelai</button>
                        <button type="button" @click="lompat('kr-kalender')" class="border border-[#EAE2D8] bg-white py-2 text-[9.5px] font-medium uppercase tracking-[0.18em] text-[#262220] hover:bg-[#262220] hover:text-white transition cursor-pointer">Tanggal</button>
                        <button type="button" @click="lompat('kr-acara')" class="border border-[#EAE2D8] bg-white py-2 text-[9.5px] font-medium uppercase tracking-[0.18em] text-[#262220] hover:bg-[#262220] hover:text-white transition cursor-pointer">Acara</button>
                        @if (!$tanpaFoto)
                            <button type="button" @click="lompat('kr-galeri')" class="border border-[#EAE2D8] bg-white py-2 text-[9.5px] font-medium uppercase tracking-[0.18em] text-[#262220] hover:bg-[#262220] hover:text-white transition cursor-pointer">Galeri</button>
                        @endif
                        <button type="button" @click="lompat('kr-amplop')" class="border border-[#EAE2D8] bg-white py-2 text-[9.5px] font-medium uppercase tracking-[0.18em] text-[#262220] hover:bg-[#262220] hover:text-white transition cursor-pointer">Amplop</button>
                        <button type="button" @click="lompat('buku-tamu')" class="border border-[#EAE2D8] bg-white py-2 text-[9.5px] font-medium uppercase tracking-[0.18em] text-[#262220] hover:bg-[#262220] hover:text-white transition cursor-pointer">RSVP</button>
                    </div>
                </div>
            </header>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.korean-minimalist.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="korean-minimalist" class="panggung-3d relative z-10 bg-[#FDFBF7] {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.korean-minimalist.partials._hero-dan-pembuka')
                @include('tema.korean-minimalist.partials._konten-utama')
                @include('tema.korean-minimalist.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.korean-minimalist.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>
</html>

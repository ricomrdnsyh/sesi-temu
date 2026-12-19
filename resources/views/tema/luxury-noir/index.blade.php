@php
    $asetNoir = [
        'latar' => asset('aset-tema/luxury-noir/latar-utama.webp'),
        'bingkai' => asset('aset-tema/luxury-noir/bingkai-artdeco.webp'),
        'emas' => asset('aset-tema/luxury-noir/ornamen-emas.webp'),
        'chandelier' => asset('aset-tema/luxury-noir/hero-chandelier.webp'),
        'floralBawah' => asset('aset-tema/luxury-noir/hero-floral-bawah.webp'),
        'sudutEmas' => asset('aset-tema/luxury-noir/hero-sudut-emas.webp'),
    ];

    $dataTema = \App\Support\DataTemaUndangan::siapkan(
        $undangan,
        $modeDemo ?? false,
        $modePratinjau ?? false,
        'eksklusif',
        $asetNoir['latar'],
    );
    extract($dataTema, EXTR_SKIP);
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        @keyframes noirDecoMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 26px, 0) scale(0.86);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes noirChandelierTurun {
            0% {
                opacity: 0;
                transform: translate3d(0, -64px, 0) scale(0.88);
            }

            100% {
                opacity: 0.96;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes noirHeroLensaMasuk {
            0% {
                transform: scale(1.15);
                filter: brightness(0.6) blur(6px);
            }

            100% {
                transform: scale(1);
                filter: brightness(1) blur(0);
            }
        }

        @keyframes noirFadeNaik {
            0% {
                opacity: 0;
                transform: translate3d(0, 30px, 0) scale(0.95);
                filter: blur(4px);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
                filter: blur(0);
            }
        }

        @keyframes noirNamaKiri {
            0% {
                opacity: 0;
                transform: translate3d(-44px, 10px, 0);
                filter: blur(4px);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0);
                filter: blur(0);
            }
        }

        @keyframes noirNamaKanan {
            0% {
                opacity: 0;
                transform: translate3d(44px, 10px, 0);
                filter: blur(4px);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0);
                filter: blur(0);
            }
        }

        @keyframes noirNamaDan {
            0% {
                opacity: 0;
                transform: scale(0.45) rotate(-14deg);
            }

            100% {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }
        }

        @keyframes noirSampulMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 22px, 0) scale(0.97);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes noirPitaEmasNaik {
            0% {
                opacity: 0;
                transform: translate3d(0, 100%, 0);
            }

            18% {
                opacity: 0.92;
            }

            72% {
                opacity: 0.8;
            }

            100% {
                opacity: 0;
                transform: translate3d(0, -110%, 0);
            }
        }

        @keyframes noirAuroraNafas {
            0%, 100% {
                opacity: 0.55;
                transform: translate3d(-4%, -2%, 0) scale(1);
            }

            50% {
                opacity: 0.9;
                transform: translate3d(5%, 4%, 0) scale(1.12);
            }
        }

        @keyframes noirFoilSweep {
            0% {
                transform: translate3d(-145%, -10%, 0) rotate(22deg);
                opacity: 0;
            }

            16% {
                opacity: 0.72;
            }

            48% {
                opacity: 0.35;
            }

            62%, 100% {
                transform: translate3d(240%, 10%, 0) rotate(22deg);
                opacity: 0;
            }
        }

        @keyframes noirAyunHalus {
            0%, 100% {
                transform: translateX(-50%) rotate(-1.4deg);
            }

            50% {
                transform: translateX(-50%) rotate(1.4deg);
            }
        }

        @keyframes noirBungaNaik {
            0% {
                opacity: 0;
                transform: translate3d(0, 38px, 0) scale(0.95);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes noirBungaNafas {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
            }

            50% {
                transform: translate3d(0, -4px, 0) scale(1.018);
            }
        }

        @keyframes noirSudutMasuk {
            0% {
                opacity: 0;
                transform: translate3d(-16px, -16px, 0) scale(0.92);
            }

            100% {
                opacity: 0.96;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes noirSudutMasukKanan {
            0% {
                opacity: 0;
                transform: scaleX(-1) translate3d(-16px, -16px, 0) scale(0.92);
            }

            100% {
                opacity: 0.96;
                transform: scaleX(-1) translate3d(0, 0, 0) scale(1);
            }
        }

        .noir-bunga-masuk {
            animation: noirBungaNaik 1.35s cubic-bezier(0.16, 1, 0.3, 1) 1.05s both;
            will-change: transform, opacity;
        }

        .noir-bunga-nafas {
            animation: noirBungaNafas 7.5s ease-in-out infinite;
            transform-origin: bottom center;
        }

        .noir-sudut-kiri {
            animation: noirSudutMasuk 1.2s cubic-bezier(0.16, 1, 0.3, 1) 1.35s both;
            will-change: transform, opacity;
        }

        .noir-sudut-kanan {
            animation: noirSudutMasukKanan 1.2s cubic-bezier(0.16, 1, 0.3, 1) 1.35s both;
            will-change: transform, opacity;
        }

        .noir-aurora-1 {
            animation: noirAuroraNafas 11s ease-in-out infinite;
            will-change: transform, opacity;
        }

        .noir-aurora-2 {
            animation: noirAuroraNafas 14s ease-in-out -4s infinite reverse;
            will-change: transform, opacity;
        }

        .noir-foil-sweep {
            animation: noirFoilSweep 8.5s cubic-bezier(0.37, 0, 0.63, 1) 2.8s infinite;
            will-change: transform, opacity;
        }

        .noir-chandelier-ayun {
            transform-origin: top center;
            animation: noirAyunHalus 6.8s ease-in-out infinite;
        }

        .noir-tirai-masuk-1 {
            animation: noirSampulMasuk 0.95s cubic-bezier(0.16, 1, 0.3, 1) 0.1s both;
        }

        .noir-tirai-masuk-2 {
            animation: noirSampulMasuk 1s cubic-bezier(0.16, 1, 0.3, 1) 0.28s both;
        }

        .noir-deco-masuk {
            animation: noirDecoMasuk 1.35s cubic-bezier(0.16, 1, 0.3, 1) 1.05s both;
            will-change: transform, opacity;
        }

        .noir-chandelier-turun {
            animation: noirChandelierTurun 1.2s cubic-bezier(0.16, 1, 0.3, 1) 1.55s both;
            will-change: transform, opacity;
        }

        .noir-hero-lensa-masuk {
            animation: noirHeroLensaMasuk 2.2s cubic-bezier(0.16, 1, 0.3, 1) 0.55s both;
            will-change: transform, filter;
        }

        .noir-hero-baris-1 {
            animation: noirFadeNaik 1.05s cubic-bezier(0.16, 1, 0.3, 1) 1.45s both;
        }

        .noir-hero-baris-2 {
            opacity: 1;
        }

        .noir-nama-kiri {
            animation: noirNamaKiri 1.1s cubic-bezier(0.16, 1, 0.3, 1) 1.6s both;
        }

        .noir-nama-dan {
            animation: noirNamaDan 0.9s cubic-bezier(0.22, 1.25, 0.36, 1) 1.75s both;
        }

        .noir-nama-kanan {
            animation: noirNamaKanan 1.1s cubic-bezier(0.16, 1, 0.3, 1) 1.68s both;
        }

        .noir-hero-baris-3 {
            animation: noirFadeNaik 1s cubic-bezier(0.16, 1, 0.3, 1) 1.95s both;
        }

        .noir-hero-bawah {
            animation: noirFadeNaik 1s cubic-bezier(0.22, 1.16, 0.36, 1) 1.25s both;
        }

        .noir-pita-cahaya-aktif {
            animation: noirPitaEmasNaik 2.35s cubic-bezier(0.42, 0, 0.22, 1) 0.05s both;
            will-change: transform, opacity;
        }

        .noir-font-judul {
            font-family: {!! $undangan->kodeGayaFontTerpilih() === 'bawaan' ? "'Cinzel', Georgia, serif" : 'var(--font-tema-judul)' !!};
        }

        .noir-tombol-emas {
            background: linear-gradient(135deg, #C59B38 0%, #F3E5AB 48%, #C59B38 100%);
            color: #0B0B0F;
            box-shadow: 0 12px 26px -10px rgba(212, 175, 55, 0.55);
        }

        .noir-tombol-emas:hover {
            filter: brightness(1.08);
        }

        .noir-tombol-obsidian {
            background: linear-gradient(135deg, #211F29 0%, #14131A 55%, #0B0B0F 100%);
            color: #F3E5AB;
            border: 1px solid rgba(212, 175, 55, 0.58);
            box-shadow: 0 10px 24px -10px rgba(0, 0, 0, 0.78);
        }

        .noir-tombol-obsidian:hover {
            filter: brightness(1.12);
        }

        main[data-sinema-gsap="luxury-noir"] {
            transform: none !important;
            perspective: none !important;
            transform-style: flat !important;
            overflow: visible !important;
        }

        .noir-kartu-tumpuk {
            border-top-left-radius: 1.85rem;
            border-top-right-radius: 1.85rem;
            border-top: 1px solid rgba(212, 175, 55, 0.48);
            box-shadow: 0 -24px 52px -12px rgba(0, 0, 0, 0.88);
            will-change: transform;
        }

        .tirai-fade-halus.tirai-gulir-atas {
            opacity: 1;
            transform: translate3d(0, 0, 0);
            visibility: visible;
            transition:
                transform 2.35s cubic-bezier(0.42, 0, 0.22, 1),
                visibility 0s linear 0s;
            will-change: transform;
            backface-visibility: hidden;
        }

        .tirai-fade-halus.tirai-gulir-atas > div {
            box-shadow: 0 28px 56px -10px rgba(0, 0, 0, 0.78);
        }

        .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka {
            opacity: 1;
            transform: translate3d(0, -105%, 0);
            visibility: hidden;
            transition:
                transform 2.35s cubic-bezier(0.42, 0, 0.22, 1),
                visibility 0s linear 2.38s;
        }

        .noir-isi-sampul {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        @media (prefers-reduced-motion: reduce) {

            .noir-tirai-masuk-1,
            .noir-tirai-masuk-2,
            .noir-deco-masuk,
            .noir-chandelier-turun,
            .noir-hero-lensa-masuk,
            .noir-hero-baris-1,
            .noir-hero-baris-2,
            .noir-nama-kiri,
            .noir-nama-dan,
            .noir-nama-kanan,
            .noir-hero-baris-3,
            .noir-hero-bawah,
            .noir-pita-cahaya-aktif {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
                filter: none !important;
            }

            .noir-pita-cahaya-aktif,
            .noir-foil-sweep {
                display: none !important;
            }

            .noir-aurora-1,
            .noir-aurora-2,
            .noir-chandelier-ayun,
            .noir-bunga-nafas {
                animation: none !important;
            }

            .noir-bunga-masuk,
            .noir-sudut-kiri,
            .noir-sudut-kanan {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
            }

            .noir-sudut-kanan {
                transform: scaleX(-1) !important;
            }

            .tirai-fade-halus.tirai-gulir-atas,
            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka {
                transition: none !important;
                transform: none !important;
            }

            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka {
                opacity: 0;
                visibility: hidden;
            }
        }
    </style>
</head>

<body x-data="temaUndangan()" :class="undanganTerbuka ? 'overflow-x-hidden' : 'overflow-hidden h-screen'"
    class="bg-[#09090D] text-[#F5EFE6] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.luxury-noir.partials._panggung-desktop')

        <div
            data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_70px_rgba(0,0,0,0.65)] lg:border-x border-[#D4AF37]/40 bg-[#0B0B0F]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-black/50">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#B88928] via-[#F3E5AB] to-[#D4AF37]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#09090D]">
                <img src="{{ $urlFotoLatar }}" alt=""
                    class="w-full h-full object-cover object-center opacity-30">
                <div class="absolute inset-0 bg-gradient-to-b from-[#09090D]/80 via-[#0B0B0F]/65 to-[#09090D]/90"></div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.luxury-noir.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="luxury-noir" class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.luxury-noir.partials._hero-dan-pembuka')
                @include('tema.luxury-noir.partials._konten-utama')
                @include('tema.luxury-noir.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.luxury-noir.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.navigasi-elegan', ['varian' => 'noir', 'tanpaFoto' => $tanpaFoto])
    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

@php
    $asetBurgundy = [
        'latar' => asset('aset-tema/burgundy-elegance/latar-utama.webp'),
        'crest' => asset('aset-tema/burgundy-elegance/ornamen-crest.webp'),
        'chandelier' => asset('aset-tema/burgundy-elegance/hero-chandelier.webp'),
        'floralBawah' => asset('aset-tema/burgundy-elegance/hero-floral-bawah.webp'),
        'sudutEmas' => asset('aset-tema/burgundy-elegance/hero-sudut-emas.webp'),
    ];

    $dataTema = \App\Support\DataTemaUndangan::siapkan(
        $undangan,
        $modeDemo ?? false,
        $modePratinjau ?? false,
        'eksklusif',
        $asetBurgundy['latar'],
    );
    extract($dataTema, EXTR_SKIP);
    $angkaRomawi = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">
    <style>
        @keyframes burgundyTiraiMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 26px, 0) scale(0.97);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes burgundyHeroLensa {
            0% {
                transform: scale(1.16);
                filter: brightness(0.76);
            }

            100% {
                transform: scale(1.02);
                filter: brightness(1);
            }
        }

        @keyframes burgundyFadeNaik {
            0% {
                opacity: 0;
                transform: translate3d(0, 20px, 0);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        @keyframes burgundyCrestMekar {
            0% {
                opacity: 0;
                transform: scale(0.84) translate3d(0, -10px, 0);
            }

            100% {
                opacity: 1;
                transform: scale(1) translate3d(0, 0, 0);
            }
        }

        @keyframes burgundyPitaNaik {
            0% {
                opacity: 0;
                transform: translate3d(0, 45%, 0);
            }

            16% {
                opacity: 0.9;
            }

            74% {
                opacity: 0.55;
            }

            100% {
                opacity: 0;
                transform: translate3d(0, -105dvh, 0);
            }
        }

        @keyframes burgundyAuroraNafas {
            0%, 100% { opacity: 0.5; transform: translate3d(-4%, -2%, 0) scale(1); }
            50% { opacity: 0.86; transform: translate3d(5%, 4%, 0) scale(1.1); }
        }

        @keyframes burgundyFoilSweep {
            0% { transform: translate3d(-145%, -10%, 0) rotate(22deg); opacity: 0; }
            16% { opacity: 0.68; }
            48% { opacity: 0.32; }
            62%, 100% { transform: translate3d(240%, 10%, 0) rotate(22deg); opacity: 0; }
        }

        @keyframes burgundyChandelierTurun {
            0% { opacity: 0; transform: translate3d(0, -48px, 0) scale(0.9); }
            100% { opacity: 0.96; transform: translate3d(0, 0, 0) scale(1); }
        }

        @keyframes burgundyAyunHalus {
            0%, 100% { transform: translateX(-50%) rotate(-1.4deg); }
            50% { transform: translateX(-50%) rotate(1.4deg); }
        }

        @keyframes burgundyBungaNaik {
            0% { opacity: 0; transform: translate3d(0, 36px, 0) scale(0.95); }
            100% { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
        }

        @keyframes burgundyBungaNafas {
            0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
            50% { transform: translate3d(0, -3px, 0) scale(1.016); }
        }

        @keyframes burgundySudutKiri {
            0% { opacity: 0; transform: translate3d(-14px, -14px, 0) scale(0.92); }
            100% { opacity: 0.95; transform: translate3d(0, 0, 0) scale(1); }
        }

        @keyframes burgundySudutKanan {
            0% { opacity: 0; transform: scaleX(-1) translate3d(-14px, -14px, 0) scale(0.92); }
            100% { opacity: 0.95; transform: scaleX(-1) translate3d(0, 0, 0) scale(1); }
        }

        .burgundy-aurora-1 { animation: burgundyAuroraNafas 11s ease-in-out infinite; will-change: transform, opacity; }
        .burgundy-aurora-2 { animation: burgundyAuroraNafas 14s ease-in-out -4s infinite reverse; will-change: transform, opacity; }
        .burgundy-foil-sweep { animation: burgundyFoilSweep 8.8s cubic-bezier(0.37, 0, 0.63, 1) 2.8s infinite; will-change: transform, opacity; }
        .burgundy-chandelier-ayun { transform-origin: top center; animation: burgundyAyunHalus 6.8s ease-in-out infinite; }
        .burgundy-chandelier-turun { animation: burgundyChandelierTurun 1.2s cubic-bezier(0.16, 1, 0.3, 1) 1.5s both; will-change: transform, opacity; }
        .burgundy-bunga-masuk { animation: burgundyBungaNaik 1.35s cubic-bezier(0.16, 1, 0.3, 1) 1.05s both; will-change: transform, opacity; }
        .burgundy-bunga-nafas { animation: burgundyBungaNafas 7.5s ease-in-out infinite; transform-origin: bottom center; }
        .burgundy-sudut-kiri { animation: burgundySudutKiri 1.2s cubic-bezier(0.16, 1, 0.3, 1) 1.3s both; will-change: transform, opacity; }
        .burgundy-sudut-kanan { animation: burgundySudutKanan 1.2s cubic-bezier(0.16, 1, 0.3, 1) 1.3s both; will-change: transform, opacity; }

        .burgundy-tirai-masuk-1 {
            animation: burgundyTiraiMasuk 0.92s cubic-bezier(0.16, 1, 0.3, 1) 0.1s both;
        }

        .burgundy-tirai-masuk-2 {
            animation: burgundyTiraiMasuk 0.98s cubic-bezier(0.16, 1, 0.3, 1) 0.26s both;
        }

        .burgundy-hero-lensa-masuk {
            animation: burgundyHeroLensa 2.2s cubic-bezier(0.16, 1, 0.3, 1) 0.55s both;
            will-change: transform, filter;
        }

        .burgundy-crest-masuk {
            animation: burgundyCrestMekar 1.2s cubic-bezier(0.16, 1, 0.3, 1) 1.48s both;
            will-change: transform, opacity;
        }

        .burgundy-hero-baris-1 {
            animation: burgundyFadeNaik 1s cubic-bezier(0.16, 1, 0.3, 1) 1.48s both;
        }

        .burgundy-hero-baris-2 {
            animation: burgundyFadeNaik 1.05s cubic-bezier(0.16, 1, 0.3, 1) 1.62s both;
        }

        .burgundy-hero-baris-3 {
            animation: burgundyFadeNaik 1s cubic-bezier(0.16, 1, 0.3, 1) 1.88s both;
        }

        .burgundy-hero-bawah {
            animation: burgundyFadeNaik 1s cubic-bezier(0.22, 1.16, 0.36, 1) 1.28s both;
        }

        .burgundy-pita-cahaya-aktif {
            animation: burgundyPitaNaik 2.35s cubic-bezier(0.42, 0, 0.22, 1) 0.05s both;
            will-change: transform, opacity;
        }

        .burgundy-font-judul {
            font-family: var(--font-tema-judul, 'Cormorant Garamond', Georgia, serif);
        }

        .burgundy-tombol-emas {
            background: linear-gradient(135deg, #C49B56 0%, #F5E6C4 48%, #C49B56 100%);
            color: #24080F;
            box-shadow: 0 12px 26px -10px rgba(230, 200, 140, 0.52);
        }

        .burgundy-tombol-emas:hover {
            filter: brightness(1.07);
        }

        .burgundy-tombol-velvet {
            background: linear-gradient(135deg, #6A1D30 0%, #4A1220 55%, #2D0912 100%);
            color: #FBF6F0;
            border: 1px solid rgba(230, 200, 140, 0.55);
            box-shadow: 0 12px 26px -10px rgba(38, 9, 16, 0.58);
        }

        .burgundy-tombol-velvet:hover {
            filter: brightness(1.1);
        }

        main[data-sinema-gsap="burgundy-elegance"] {
            transform: none !important;
            perspective: none !important;
            transform-style: flat !important;
            overflow: visible !important;
        }

        .burgundy-kartu-tumpuk {
            border-top-left-radius: 1.85rem;
            border-top-right-radius: 1.85rem;
            border-top: 1px solid rgba(230, 200, 140, 0.48);
            box-shadow: 0 -24px 52px -12px rgba(20, 4, 8, 0.72);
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
            box-shadow: 0 28px 56px -10px rgba(18, 3, 7, 0.8);
        }

        .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka {
            opacity: 1;
            transform: translate3d(0, -105%, 0);
            visibility: hidden;
            transition:
                transform 2.35s cubic-bezier(0.42, 0, 0.22, 1),
                visibility 0s linear 2.38s;
        }

        .burgundy-isi-sampul {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        @media (prefers-reduced-motion: reduce) {
            .burgundy-tirai-masuk-1,
            .burgundy-tirai-masuk-2,
            .burgundy-hero-lensa-masuk,
            .burgundy-crest-masuk,
            .burgundy-hero-baris-1,
            .burgundy-hero-baris-2,
            .burgundy-hero-baris-3,
            .burgundy-hero-bawah,
            .burgundy-pita-cahaya-aktif {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
                filter: none !important;
            }

            .burgundy-pita-cahaya-aktif,
            .burgundy-foil-sweep {
                display: none !important;
            }

            .burgundy-aurora-1,
            .burgundy-aurora-2,
            .burgundy-chandelier-ayun,
            .burgundy-bunga-nafas {
                animation: none !important;
            }

            .burgundy-chandelier-turun,
            .burgundy-bunga-masuk,
            .burgundy-sudut-kiri,
            .burgundy-sudut-kanan {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
            }

            .burgundy-sudut-kanan {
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
    class="bg-[#1D070C] text-[#FBF6F0] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.burgundy-elegance.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_70px_rgba(18,3,7,0.72)] lg:border-x border-[#E6C88C]/40 bg-[#260910]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-[#1A050A]/60">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#C49B56] via-[#F5E6C4] to-[#E6C88C]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#1D070C]">
                <img src="{{ $urlFotoLatar }}" alt=""
                    class="w-full h-full object-cover object-center opacity-28">
                <div class="absolute inset-0 bg-gradient-to-b from-[#260910]/82 via-[#2B0A13]/68 to-[#1D070C]/92"></div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.burgundy-elegance.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="burgundy-elegance"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.burgundy-elegance.partials._hero-dan-pembuka')
                @include('tema.burgundy-elegance.partials._konten-utama')
                @include('tema.burgundy-elegance.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.burgundy-elegance.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.navigasi-elegan', ['varian' => 'burgundy', 'tanpaFoto' => $tanpaFoto])
    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

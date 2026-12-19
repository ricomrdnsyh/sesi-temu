@php
    $asetPearl = [
        'latar' => asset('aset-tema/pearl-elegance/latar-utama.webp'),
        'crest' => asset('aset-tema/pearl-elegance/ornamen-crest.webp'),
        'tiraiMutiara' => asset('aset-tema/pearl-elegance/hero-tirai-mutiara.webp'),
        'floralBawah' => asset('aset-tema/pearl-elegance/hero-floral-bawah.webp'),
        'sudutMutiara' => asset('aset-tema/pearl-elegance/hero-sudut-mutiara.webp'),
    ];

    $dataTema = \App\Support\DataTemaUndangan::siapkan(
        $undangan,
        $modeDemo ?? false,
        $modePratinjau ?? false,
        'eksklusif',
        $asetPearl['latar'],
    );
    extract($dataTema, EXTR_SKIP);
    $angkaRomawi = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Parisienne&display=swap" rel="stylesheet">
    <style>
        @keyframes pearlTiraiMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 26px, 0) scale(0.97);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes pearlHeroLensa {
            0% {
                transform: scale(1.14);
                filter: brightness(0.92);
            }

            100% {
                transform: scale(1.02);
                filter: brightness(1);
            }
        }

        @keyframes pearlFadeNaik {
            0% {
                opacity: 0;
                transform: translate3d(0, 20px, 0);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        @keyframes pearlCrestMekar {
            0% {
                opacity: 0;
                transform: scale(0.84) translate3d(0, -10px, 0);
            }

            100% {
                opacity: 1;
                transform: scale(1) translate3d(0, 0, 0);
            }
        }

        @keyframes pearlPitaNaik {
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

        @keyframes pearlAuroraDrift {
            0%, 100% {
                opacity: 0.55;
                transform: translate3d(-4%, -3%, 0) scale(1);
            }

            50% {
                opacity: 0.92;
                transform: translate3d(6%, 4%, 0) scale(1.12);
            }
        }

        @keyframes pearlFoilSweep {
            0% {
                transform: translate3d(-150%, -8%, 0) rotate(24deg);
                opacity: 0;
            }

            18% {
                opacity: 0.85;
            }

            52% {
                opacity: 0.35;
            }

            66%, 100% {
                transform: translate3d(245%, 8%, 0) rotate(24deg);
                opacity: 0;
            }
        }

        @keyframes pearlArchDraw {
            0% {
                stroke-dashoffset: 1850;
                opacity: 0.2;
            }

            100% {
                stroke-dashoffset: 0;
                opacity: 0.92;
            }
        }

        @keyframes pearlKilapOrb {
            0%, 100% {
                transform: scale(1);
                opacity: 0.82;
            }

            50% {
                transform: scale(1.24);
                opacity: 1;
            }
        }

        @keyframes pearlTiraiTurun {
            0% {
                opacity: 0;
                transform: translate3d(0, -26px, 0) scale(0.95);
            }

            100% {
                opacity: 0.96;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes pearlBungaNaik {
            0% {
                opacity: 0;
                transform: translate3d(0, 34px, 0) scale(0.96);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes pearlBungaNafas {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
            }

            50% {
                transform: translate3d(0, -3px, 0) scale(1.015);
            }
        }

        @keyframes pearlSudutKiri {
            0% {
                opacity: 0;
                transform: translate3d(-14px, -14px, 0) scale(0.92);
            }

            100% {
                opacity: 0.92;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes pearlSudutKanan {
            0% {
                opacity: 0;
                transform: scaleX(-1) translate3d(-14px, -14px, 0) scale(0.92);
            }

            100% {
                opacity: 0.92;
                transform: scaleX(-1) translate3d(0, 0, 0) scale(1);
            }
        }

        .pearl-tirai-masuk {
            animation: pearlTiraiTurun 1.25s cubic-bezier(0.16, 1, 0.3, 1) 1.35s both;
            will-change: transform, opacity;
        }

        .pearl-bunga-masuk {
            animation: pearlBungaNaik 1.35s cubic-bezier(0.16, 1, 0.3, 1) 1.05s both;
            will-change: transform, opacity;
        }

        .pearl-bunga-nafas {
            animation: pearlBungaNafas 7.5s ease-in-out infinite;
            transform-origin: bottom center;
        }

        .pearl-sudut-kiri {
            animation: pearlSudutKiri 1.2s cubic-bezier(0.16, 1, 0.3, 1) 1.25s both;
            will-change: transform, opacity;
        }

        .pearl-sudut-kanan {
            animation: pearlSudutKanan 1.2s cubic-bezier(0.16, 1, 0.3, 1) 1.25s both;
            will-change: transform, opacity;
        }

        .pearl-aurora-1 {
            animation: pearlAuroraDrift 12s ease-in-out infinite;
            will-change: transform, opacity;
        }

        .pearl-aurora-2 {
            animation: pearlAuroraDrift 15s ease-in-out -5s infinite reverse;
            will-change: transform, opacity;
        }

        .pearl-foil-sweep {
            animation: pearlFoilSweep 9s cubic-bezier(0.37, 0, 0.63, 1) 2.8s infinite;
            will-change: transform, opacity;
        }

        .pearl-arch-garis {
            stroke-dasharray: 1850;
            animation: pearlArchDraw 2.2s cubic-bezier(0.22, 1, 0.36, 1) 1.05s both;
        }

        .pearl-orb-kilap {
            animation: pearlKilapOrb 4.2s ease-in-out infinite;
        }

        .pearl-tirai-masuk-1 {
            animation: pearlTiraiMasuk 0.92s cubic-bezier(0.16, 1, 0.3, 1) 0.1s both;
        }

        .pearl-tirai-masuk-2 {
            animation: pearlTiraiMasuk 0.98s cubic-bezier(0.16, 1, 0.3, 1) 0.26s both;
        }

        .pearl-hero-lensa-masuk {
            animation: pearlHeroLensa 2.2s cubic-bezier(0.16, 1, 0.3, 1) 0.55s both;
            will-change: transform, filter;
        }

        .pearl-crest-masuk {
            animation: pearlCrestMekar 1.2s cubic-bezier(0.16, 1, 0.3, 1) 1.5s both;
            will-change: transform, opacity;
        }

        .pearl-hero-baris-2 {
            animation: pearlFadeNaik 1.05s cubic-bezier(0.16, 1, 0.3, 1) 1.62s both;
        }

        .pearl-hero-baris-3 {
            animation: pearlFadeNaik 1s cubic-bezier(0.16, 1, 0.3, 1) 1.9s both;
        }

        .pearl-hero-bawah {
            animation: pearlFadeNaik 1s cubic-bezier(0.22, 1.16, 0.36, 1) 1.25s both;
        }

        .pearl-pita-cahaya-aktif {
            animation: pearlPitaNaik 2.35s cubic-bezier(0.42, 0, 0.22, 1) 0.05s both;
            will-change: transform, opacity;
        }

        .pearl-font-judul {
            font-family: var(--font-tema-judul, 'Marcellus', Georgia, serif);
        }

        .pearl-orb {
            background: radial-gradient(circle at 32% 28%, #FFFFFF 0%, #EEF2F7 48%, #B9C4D4 100%);
            box-shadow: inset -2px -2px 4px rgba(30, 37, 48, 0.18), 0 6px 14px -4px rgba(30, 37, 48, 0.28);
        }

        .pearl-tombol-slate {
            background: linear-gradient(135deg, #2F394B 0%, #1E2530 55%, #12171F 100%);
            color: #F7F9FC;
            border: 1px solid rgba(199, 208, 220, 0.55);
            box-shadow: 0 12px 26px -10px rgba(30, 37, 48, 0.45);
        }

        .pearl-tombol-slate:hover {
            filter: brightness(1.1);
        }

        .pearl-tombol-perak {
            background: linear-gradient(135deg, #FFFFFF 0%, #EEF2F7 52%, #D7E0EC 100%);
            color: #1E2530;
            border: 1px solid rgba(141, 153, 171, 0.65);
            box-shadow: 0 12px 24px -10px rgba(30, 37, 48, 0.24);
        }

        .pearl-tombol-perak:hover {
            filter: brightness(1.03);
        }

        main[data-sinema-gsap="pearl-elegance"] {
            transform: none !important;
            perspective: none !important;
            transform-style: flat !important;
            overflow: visible !important;
        }

        .pearl-kartu-tumpuk {
            border-top-left-radius: 1.85rem;
            border-top-right-radius: 1.85rem;
            border-top: 1px solid rgba(168, 180, 198, 0.55);
            box-shadow: 0 -20px 44px -14px rgba(30, 37, 48, 0.18);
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
            box-shadow: 0 28px 56px -12px rgba(30, 37, 48, 0.36);
        }

        .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka {
            opacity: 1;
            transform: translate3d(0, -105%, 0);
            visibility: hidden;
            transition:
                transform 2.35s cubic-bezier(0.42, 0, 0.22, 1),
                visibility 0s linear 2.38s;
        }

        .pearl-isi-sampul {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        @media (prefers-reduced-motion: reduce) {
            .pearl-tirai-masuk-1,
            .pearl-tirai-masuk-2,
            .pearl-hero-lensa-masuk,
            .pearl-crest-masuk,
            .pearl-hero-baris-2,
            .pearl-hero-baris-3,
            .pearl-hero-bawah,
            .pearl-pita-cahaya-aktif {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
                filter: none !important;
            }

            .pearl-pita-cahaya-aktif,
            .pearl-foil-sweep {
                display: none !important;
            }

            .pearl-aurora-1,
            .pearl-aurora-2,
            .pearl-arch-garis,
            .pearl-orb-kilap,
            .pearl-bunga-nafas {
                animation: none !important;
                stroke-dashoffset: 0 !important;
                opacity: 1 !important;
            }

            .pearl-tirai-masuk,
            .pearl-bunga-masuk,
            .pearl-sudut-kiri,
            .pearl-sudut-kanan {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
            }

            .pearl-sudut-kanan {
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
    class="bg-[#EEF2F7] text-[#1E2530] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.pearl-elegance.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_70px_rgba(30,37,48,0.16)] lg:border-x border-[#C7D0DC] bg-[#F7F9FC]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-[#DCE3ED]/80">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#556173] via-[#1E2530] to-[#8D99AB]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#F7F9FC]">
                <img src="{{ $urlFotoLatar }}" alt=""
                    class="w-full h-full object-cover object-center opacity-22">
                <div class="absolute inset-0 bg-gradient-to-b from-[#FFFFFF]/82 via-[#F7F9FC]/75 to-[#EBF0F7]/92"></div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.pearl-elegance.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="pearl-elegance"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.pearl-elegance.partials._hero-dan-pembuka')
                @include('tema.pearl-elegance.partials._konten-utama')
                @include('tema.pearl-elegance.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.pearl-elegance.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.navigasi-elegan', ['varian' => 'pearl', 'tanpaFoto' => $tanpaFoto])
    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

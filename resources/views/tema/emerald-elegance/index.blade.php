@php
    $asetEmerald = [
        'latar' => asset('aset-tema/emerald-elegance/latar-utama.webp'),
        'crest' => asset('aset-tema/emerald-elegance/ornamen-crest.webp'),
        'chandelier' => asset('aset-tema/emerald-elegance/hero-chandelier.webp'),
        'floralBawah' => asset('aset-tema/emerald-elegance/hero-floral-bawah.webp?v=2'),
        'sudut' => asset('aset-tema/emerald-elegance/hero-sudut-emerald.webp'),
    ];

    $dataTema = \App\Support\DataTemaUndangan::siapkan(
        $undangan,
        $modeDemo ?? false,
        $modePratinjau ?? false,
        'eksklusif',
        $asetEmerald['latar'],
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
        @keyframes emeraldTiraiMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 26px, 0) scale(0.97);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes emeraldHeroLensa {
            0% {
                transform: scale(1.16);
                filter: brightness(0.75);
            }

            100% {
                transform: scale(1.02);
                filter: brightness(1);
            }
        }

        @keyframes emeraldFadeNaik {
            0% {
                opacity: 0;
                transform: translate3d(0, 20px, 0);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        @keyframes emeraldCrestMekar {
            0% {
                opacity: 0;
                transform: scale(0.84) translate3d(0, -10px, 0);
            }

            100% {
                opacity: 1;
                transform: scale(1) translate3d(0, 0, 0);
            }
        }

        @keyframes emeraldPitaNaik {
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

        @keyframes emeraldAuroraNafas {
            0%, 100% { opacity: 0.5; transform: translate3d(-4%, -2%, 0) scale(1); }
            50% { opacity: 0.88; transform: translate3d(5%, 4%, 0) scale(1.1); }
        }

        @keyframes emeraldFoilSweep {
            0% { transform: translate3d(-145%, -10%, 0) rotate(22deg); opacity: 0; }
            16% { opacity: 0.68; }
            48% { opacity: 0.32; }
            62%, 100% { transform: translate3d(240%, 10%, 0) rotate(22deg); opacity: 0; }
        }

        @keyframes emeraldChandelierTurun {
            0% { opacity: 0; transform: translate3d(0, -48px, 0) scale(0.9); }
            100% { opacity: 0.96; transform: translate3d(0, 0, 0) scale(1); }
        }

        @keyframes emeraldAyunHalus {
            0%, 100% { transform: translateX(-50%) rotate(-1.4deg); }
            50% { transform: translateX(-50%) rotate(1.4deg); }
        }

        .emerald-chandelier-ayun { transform-origin: top center; animation: emeraldAyunHalus 6.8s ease-in-out infinite; }
        .emerald-chandelier-turun { animation: emeraldChandelierTurun 1.2s cubic-bezier(0.16, 1, 0.3, 1) 1.48s both; will-change: transform, opacity; }

        @keyframes emeraldBungaNaik {
            0% { opacity: 0; transform: translate3d(0, 36px, 0) scale(0.95); }
            100% { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
        }

        @keyframes emeraldBungaNafas {
            0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
            50% { transform: translate3d(0, -3px, 0) scale(1.016); }
        }

        @keyframes emeraldSudutKiri {
            0% { opacity: 0; transform: translate3d(-14px, -14px, 0) scale(0.92); }
            100% { opacity: 0.95; transform: translate3d(0, 0, 0) scale(1); }
        }

        @keyframes emeraldSudutKanan {
            0% { opacity: 0; transform: scaleX(-1) translate3d(-14px, -14px, 0) scale(0.92); }
            100% { opacity: 0.95; transform: scaleX(-1) translate3d(0, 0, 0) scale(1); }
        }

        .emerald-aurora-1 { animation: emeraldAuroraNafas 11s ease-in-out infinite; will-change: transform, opacity; }
        .emerald-aurora-2 { animation: emeraldAuroraNafas 14s ease-in-out -4s infinite reverse; will-change: transform, opacity; }
        .emerald-foil-sweep { animation: emeraldFoilSweep 8.8s cubic-bezier(0.37, 0, 0.63, 1) 2.8s infinite; will-change: transform, opacity; }
        .emerald-bunga-masuk { animation: emeraldBungaNaik 1.35s cubic-bezier(0.16, 1, 0.3, 1) 1.05s both; will-change: transform, opacity; }
        .emerald-bunga-nafas { animation: emeraldBungaNafas 7.5s ease-in-out infinite; transform-origin: bottom center; }
        .emerald-sudut-kiri { animation: emeraldSudutKiri 1.2s cubic-bezier(0.16, 1, 0.3, 1) 1.28s both; will-change: transform, opacity; }
        .emerald-sudut-kanan { animation: emeraldSudutKanan 1.2s cubic-bezier(0.16, 1, 0.3, 1) 1.28s both; will-change: transform, opacity; }

        .emerald-tirai-masuk-1 {
            animation: emeraldTiraiMasuk 0.92s cubic-bezier(0.16, 1, 0.3, 1) 0.1s both;
        }

        .emerald-tirai-masuk-2 {
            animation: emeraldTiraiMasuk 0.98s cubic-bezier(0.16, 1, 0.3, 1) 0.26s both;
        }

        .emerald-hero-lensa-masuk {
            animation: emeraldHeroLensa 2.2s cubic-bezier(0.16, 1, 0.3, 1) 0.55s both;
            will-change: transform, filter;
        }

        .emerald-crest-masuk {
            animation: emeraldCrestMekar 1.2s cubic-bezier(0.16, 1, 0.3, 1) 1.48s both;
            will-change: transform, opacity;
        }

        .emerald-hero-baris-2 {
            animation: emeraldFadeNaik 1.05s cubic-bezier(0.16, 1, 0.3, 1) 1.62s both;
        }

        .emerald-hero-baris-3 {
            animation: emeraldFadeNaik 1s cubic-bezier(0.16, 1, 0.3, 1) 1.88s both;
        }

        .emerald-hero-bawah {
            animation: emeraldFadeNaik 1s cubic-bezier(0.22, 1.16, 0.36, 1) 1.28s both;
        }

        .emerald-pita-cahaya-aktif {
            animation: emeraldPitaNaik 2.35s cubic-bezier(0.42, 0, 0.22, 1) 0.05s both;
            will-change: transform, opacity;
        }

        .emerald-font-judul {
            font-family: var(--font-tema-judul, 'Cormorant Garamond', Georgia, serif);
        }

        .emerald-okta-potret {
            clip-path: polygon(14% 0%, 86% 0%, 100% 10.5%, 100% 89.5%, 86% 100%, 14% 100%, 0% 89.5%, 0% 10.5%);
        }

        .emerald-okta-lencana {
            clip-path: polygon(28% 0%, 72% 0%, 100% 28%, 100% 72%, 72% 100%, 28% 100%, 0% 72%, 0% 28%);
        }

        .emerald-tombol-emas {
            background: linear-gradient(135deg, #C29E52 0%, #F7E8C3 48%, #C29E52 100%);
            color: #071D17;
            box-shadow: 0 12px 26px -10px rgba(229, 201, 139, 0.56);
        }

        .emerald-tombol-emas:hover {
            filter: brightness(1.06);
        }

        .emerald-tombol-zamrud {
            background: linear-gradient(135deg, #1B4E3F 0%, #0E3127 55%, #071D17 100%);
            color: #F4E4BC;
            border: 1px solid rgba(229, 201, 139, 0.62);
            box-shadow: 0 12px 26px -10px rgba(4, 16, 12, 0.78);
        }

        .emerald-tombol-zamrud:hover {
            filter: brightness(1.12);
        }

        main[data-sinema-gsap="emerald-elegance"] {
            transform: none !important;
            perspective: none !important;
            transform-style: flat !important;
            overflow: visible !important;
        }

        .emerald-kartu-tumpuk {
            border-top-left-radius: 1.85rem;
            border-top-right-radius: 1.85rem;
            border-top: 1px solid rgba(229, 201, 139, 0.45);
            box-shadow: 0 -24px 52px -12px rgba(3, 14, 11, 0.86);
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
            box-shadow: 0 28px 56px -10px rgba(3, 14, 11, 0.84);
        }

        .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka {
            opacity: 1;
            transform: translate3d(0, -105%, 0);
            visibility: hidden;
            transition:
                transform 2.35s cubic-bezier(0.42, 0, 0.22, 1),
                visibility 0s linear 2.38s;
        }

        .emerald-isi-sampul {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        @media (prefers-reduced-motion: reduce) {
            .emerald-tirai-masuk-1,
            .emerald-tirai-masuk-2,
            .emerald-hero-lensa-masuk,
            .emerald-crest-masuk,
            .emerald-hero-baris-2,
            .emerald-hero-baris-3,
            .emerald-hero-bawah,
            .emerald-pita-cahaya-aktif {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
                filter: none !important;
            }

            .emerald-pita-cahaya-aktif,
            .emerald-foil-sweep {
                display: none !important;
            }

            .emerald-aurora-1,
            .emerald-aurora-2,
            .emerald-chandelier-ayun,
            .emerald-bunga-nafas {
                animation: none !important;
            }

            .emerald-chandelier-turun,
            .emerald-bunga-masuk,
            .emerald-sudut-kiri,
            .emerald-sudut-kanan {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
            }

            .emerald-sudut-kanan {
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
    class="bg-[#071D17] text-[#F6F8F5] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.emerald-elegance.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_70px_rgba(3,14,11,0.78)] lg:border-x border-[#E5C98B]/35 bg-[#0B2A22]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-[#051510]/65">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#B89348] via-[#F4E4BC] to-[#E5C98B]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#071D17]">
                <img src="{{ $urlFotoLatar }}" alt=""
                    class="w-full h-full object-cover object-center opacity-28">
                <div class="absolute inset-0 bg-gradient-to-b from-[#0B2A22]/84 via-[#0E3228]/68 to-[#071D17]/94"></div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.emerald-elegance.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="emerald-elegance"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.emerald-elegance.partials._hero-dan-pembuka')
                @include('tema.emerald-elegance.partials._konten-utama')
                @include('tema.emerald-elegance.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.emerald-elegance.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.navigasi-elegan', ['varian' => 'emerald', 'tanpaFoto' => $tanpaFoto])
    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

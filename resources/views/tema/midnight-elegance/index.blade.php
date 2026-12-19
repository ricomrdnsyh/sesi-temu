@php
    $asetMidnight = [
        'latar' => asset('aset-tema/midnight-elegance/latar-utama.webp'),
        'crest' => asset('aset-tema/midnight-elegance/ornamen-crest.webp'),
        'tirai' => asset('aset-tema/midnight-elegance/hero-tirai-midnight.webp'),
        'floralBawah' => asset('aset-tema/midnight-elegance/hero-floral-bawah.webp?v=2'),
        'sudut' => asset('aset-tema/midnight-elegance/hero-sudut-midnight.webp'),
    ];

    $dataTema = \App\Support\DataTemaUndangan::siapkan(
        $undangan,
        $modeDemo ?? false,
        $modePratinjau ?? false,
        'eksklusif',
        $asetMidnight['latar'],
    );
    extract($dataTema, EXTR_SKIP);
    $angkaRomawi = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">
    <style>
        @keyframes midnightTiraiMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 26px, 0) scale(0.97);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes midnightHeroLensa {
            0% {
                transform: scale(1.16);
                filter: brightness(0.75);
            }

            100% {
                transform: scale(1.02);
                filter: brightness(1);
            }
        }

        @keyframes midnightFadeNaik {
            0% {
                opacity: 0;
                transform: translate3d(0, 20px, 0);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        @keyframes midnightCrestMekar {
            0% {
                opacity: 0;
                transform: scale(0.84) translate3d(0, -10px, 0);
            }

            100% {
                opacity: 1;
                transform: scale(1) translate3d(0, 0, 0);
            }
        }

        @keyframes midnightPitaNaik {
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

        @keyframes midnightAuroraNafas {
            0%, 100% { opacity: 0.5; transform: translate3d(-4%, -2%, 0) scale(1); }
            50% { opacity: 0.88; transform: translate3d(5%, 4%, 0) scale(1.1); }
        }

        @keyframes midnightFoilSweep {
            0% { transform: translate3d(-145%, -10%, 0) rotate(22deg); opacity: 0; }
            16% { opacity: 0.68; }
            48% { opacity: 0.32; }
            62%, 100% { transform: translate3d(240%, 10%, 0) rotate(22deg); opacity: 0; }
        }

        @keyframes midnightTiraiTurun {
            0% { opacity: 0; transform: translate3d(0, -24px, 0) scale(0.95); }
            100% { opacity: 0.94; transform: translate3d(0, 0, 0) scale(1); }
        }

        @keyframes midnightBungaNaik {
            0% { opacity: 0; transform: translate3d(0, 36px, 0) scale(0.95); }
            100% { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
        }

        @keyframes midnightBungaNafas {
            0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
            50% { transform: translate3d(0, -3px, 0) scale(1.016); }
        }

        @keyframes midnightSudutKiri {
            0% { opacity: 0; transform: translate3d(-14px, -14px, 0) scale(0.92); }
            100% { opacity: 0.95; transform: translate3d(0, 0, 0) scale(1); }
        }

        @keyframes midnightSudutKanan {
            0% { opacity: 0; transform: scaleX(-1) translate3d(-14px, -14px, 0) scale(0.92); }
            100% { opacity: 0.95; transform: scaleX(-1) translate3d(0, 0, 0) scale(1); }
        }

        .midnight-aurora-1 { animation: midnightAuroraNafas 11s ease-in-out infinite; will-change: transform, opacity; }
        .midnight-aurora-2 { animation: midnightAuroraNafas 14s ease-in-out -4s infinite reverse; will-change: transform, opacity; }
        .midnight-foil-sweep { animation: midnightFoilSweep 8.8s cubic-bezier(0.37, 0, 0.63, 1) 2.8s infinite; will-change: transform, opacity; }
        @keyframes midnightBintangKelip {
            0%, 100% { opacity: 0.45; transform: scale(0.88); }
            50% { opacity: 1; transform: scale(1.16); }
        }

        @keyframes midnightJuntaiAyun {
            0%, 100% { transform: rotate(-1.2deg); }
            50% { transform: rotate(1.2deg); }
        }

        .midnight-bintang-kelip {
            transform-box: fill-box;
            transform-origin: center;
            animation: midnightBintangKelip 3.8s ease-in-out infinite;
        }

        .midnight-juntai-ayun {
            transform-origin: top center;
            animation: midnightJuntaiAyun 5.8s ease-in-out infinite;
        }

        .midnight-tirai-masuk { animation: midnightTiraiTurun 1.25s cubic-bezier(0.16, 1, 0.3, 1) 1.32s both; will-change: transform, opacity; }
        .midnight-bunga-masuk { animation: midnightBungaNaik 1.35s cubic-bezier(0.16, 1, 0.3, 1) 1.05s both; will-change: transform, opacity; }
        .midnight-bunga-nafas { animation: midnightBungaNafas 7.5s ease-in-out infinite; transform-origin: bottom center; }
        .midnight-sudut-kiri { animation: midnightSudutKiri 1.2s cubic-bezier(0.16, 1, 0.3, 1) 1.28s both; will-change: transform, opacity; }
        .midnight-sudut-kanan { animation: midnightSudutKanan 1.2s cubic-bezier(0.16, 1, 0.3, 1) 1.28s both; will-change: transform, opacity; }

        .midnight-tirai-masuk-1 {
            animation: midnightTiraiMasuk 0.92s cubic-bezier(0.16, 1, 0.3, 1) 0.1s both;
        }

        .midnight-tirai-masuk-2 {
            animation: midnightTiraiMasuk 0.98s cubic-bezier(0.16, 1, 0.3, 1) 0.26s both;
        }

        .midnight-hero-lensa-masuk {
            animation: midnightHeroLensa 2.2s cubic-bezier(0.16, 1, 0.3, 1) 0.55s both;
            will-change: transform, filter;
        }

        .midnight-crest-masuk {
            animation: midnightCrestMekar 1.2s cubic-bezier(0.16, 1, 0.3, 1) 1.48s both;
            will-change: transform, opacity;
        }

        .midnight-hero-baris-2 {
            animation: midnightFadeNaik 1.05s cubic-bezier(0.16, 1, 0.3, 1) 1.62s both;
        }

        .midnight-hero-baris-3 {
            animation: midnightFadeNaik 1s cubic-bezier(0.16, 1, 0.3, 1) 1.88s both;
        }

        .midnight-hero-bawah {
            animation: midnightFadeNaik 1s cubic-bezier(0.22, 1.16, 0.36, 1) 1.28s both;
        }

        .midnight-pita-cahaya-aktif {
            animation: midnightPitaNaik 2.35s cubic-bezier(0.42, 0, 0.22, 1) 0.05s both;
            will-change: transform, opacity;
        }

        .midnight-font-judul {
            font-family: var(--font-tema-judul, 'Playfair Display', Georgia, serif);
        }

        .midnight-tombol-platinum {
            background: linear-gradient(135deg, #B5C8E4 0%, #F4F8FF 48%, #B5C8E4 100%);
            color: #071022;
            box-shadow: 0 12px 26px -10px rgba(197, 212, 234, 0.55);
        }

        .midnight-tombol-platinum:hover {
            filter: brightness(1.06);
        }

        .midnight-tombol-navy {
            background: linear-gradient(135deg, #1E3561 0%, #11203E 55%, #071022 100%);
            color: #F2F6FC;
            border: 1px solid rgba(197, 212, 234, 0.55);
            box-shadow: 0 12px 26px -10px rgba(4, 9, 20, 0.78);
        }

        .midnight-tombol-navy:hover {
            filter: brightness(1.12);
        }

        main[data-sinema-gsap="midnight-elegance"] {
            transform: none !important;
            perspective: none !important;
            transform-style: flat !important;
            overflow: visible !important;
        }

        .midnight-kartu-tumpuk {
            border-top-left-radius: 1.85rem;
            border-top-right-radius: 1.85rem;
            border-top: 1px solid rgba(197, 212, 234, 0.45);
            box-shadow: 0 -24px 52px -12px rgba(3, 8, 18, 0.86);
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
            box-shadow: 0 28px 56px -10px rgba(3, 8, 18, 0.84);
        }

        .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka {
            opacity: 1;
            transform: translate3d(0, -105%, 0);
            visibility: hidden;
            transition:
                transform 2.35s cubic-bezier(0.42, 0, 0.22, 1),
                visibility 0s linear 2.38s;
        }

        .midnight-isi-sampul {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        @media (prefers-reduced-motion: reduce) {
            .midnight-tirai-masuk-1,
            .midnight-tirai-masuk-2,
            .midnight-hero-lensa-masuk,
            .midnight-crest-masuk,
            .midnight-hero-baris-2,
            .midnight-hero-baris-3,
            .midnight-hero-bawah,
            .midnight-pita-cahaya-aktif {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
                filter: none !important;
            }

            .midnight-pita-cahaya-aktif,
            .midnight-foil-sweep {
                display: none !important;
            }

            .midnight-aurora-1,
            .midnight-aurora-2,
            .midnight-bunga-nafas,
            .midnight-bintang-kelip,
            .midnight-juntai-ayun {
                animation: none !important;
            }

            .midnight-tirai-masuk,
            .midnight-bunga-masuk,
            .midnight-sudut-kiri,
            .midnight-sudut-kanan {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
            }

            .midnight-sudut-kanan {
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
    class="bg-[#060D1C] text-[#F2F6FC] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.midnight-elegance.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_70px_rgba(3,8,18,0.78)] lg:border-x border-[#C5D4EA]/35 bg-[#0A1428]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-[#050B18]/65">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#8BA7CE] via-[#F2F6FC] to-[#E2D3B3]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#060D1C]">
                <img src="{{ $urlFotoLatar }}" alt=""
                    class="w-full h-full object-cover object-center opacity-28">
                <div class="absolute inset-0 bg-gradient-to-b from-[#0A1428]/84 via-[#0D1B36]/68 to-[#060D1C]/94"></div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.midnight-elegance.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="midnight-elegance"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.midnight-elegance.partials._hero-dan-pembuka')
                @include('tema.midnight-elegance.partials._konten-utama')
                @include('tema.midnight-elegance.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.midnight-elegance.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.navigasi-elegan', ['varian' => 'midnight', 'tanpaFoto' => $tanpaFoto])
    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

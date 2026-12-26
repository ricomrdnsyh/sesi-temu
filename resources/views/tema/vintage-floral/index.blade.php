@php
    $jalurVideoVintageWebm = public_path('aset-tema/vintage-floral/hero-video.webm');
    $jalurVideoVintage = public_path('aset-tema/vintage-floral/hero-video.mp4');
    $asetVintage = [
        'latar' => asset('aset-tema/vintage-floral/latar-utama.webp?v=1'),
        'latarHeroPolos' => asset('aset-tema/vintage-floral/latar-hero-polos.webp?v=1'),
        'mahkota' => asset('aset-tema/vintage-floral/mahkota-vintage.webp?v=2'),
        'garland' => asset('aset-tema/vintage-floral/garland-vintage.webp?v=2'),
        'bingkaiSampul' => asset('aset-tema/vintage-floral/bingkai-vintage-sampul.webp?v=2'),
        'bingkaiMempelai' => asset('aset-tema/vintage-floral/bingkai-vintage-mempelai.webp?v=2'),
        'sudut' => asset('aset-tema/vintage-floral/bunga-sudut-vintage.webp?v=2'),
        'bungaPenutup' => asset('aset-tema/vintage-floral/bunga-penutup-vintage.webp?v=2'),
        'kupu' => asset('aset-tema/vintage-floral/kupu-vintage.webp?v=2'),
        'aksenBunga' => asset('aset-tema/vintage-floral/bunga-aksen-vintage.webp?v=2'),
        'heroPoster' => asset('aset-tema/vintage-floral/hero-poster.webp?v=1'),
        'videoHeroWebm' => file_exists($jalurVideoVintageWebm)
            ? asset('aset-tema/vintage-floral/hero-video.webm?v=1')
            : null,
        'videoHero' => file_exists($jalurVideoVintage)
            ? asset('aset-tema/vintage-floral/hero-video.mp4?v=1')
            : null,
    ];

    $dataTema = \App\Support\DataTemaUndangan::siapkan(
        $undangan,
        $modeDemo ?? false,
        $modePratinjau ?? false,
        'eksklusif',
        $asetVintage['latar'],
    );
    extract($dataTema, EXTR_SKIP);
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        .vintage-serif {
            font-family: 'Libre Baskerville', Georgia, serif;
        }

        /* Pola Kertas Perkamen Herbarium Berlian Sepia Halus pada Latar Terang */
        .vintage-kertas-perkamen {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cg fill='none' stroke='%238B6752' stroke-opacity='0.14' stroke-width='0.9'%3E%3Cpath d='M60 4L116 60L60 116L4 60Z'/%3E%3Cpath d='M60 22L98 60L60 98L22 60Z' stroke='%23B49894' stroke-opacity='0.15'/%3E%3Cpath d='M60 44C64 54 66 56 76 60C66 64 64 66 60 76C56 66 54 64 44 60C54 56 56 54 60 44Z' stroke='%23C67342' stroke-opacity='0.14'/%3E%3Ccircle cx='60' cy='60' r='2' fill='%23C67342' fill-opacity='0.24' stroke='none'/%3E%3Ccircle cx='0' cy='0' r='8' stroke-opacity='0.1'/%3E%3Ccircle cx='120' cy='0' r='8' stroke-opacity='0.1'/%3E%3Ccircle cx='0' cy='120' r='8' stroke-opacity='0.1'/%3E%3Ccircle cx='120' cy='120' r='8' stroke-opacity='0.1'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 120px 120px;
            background-repeat: repeat;
        }

        /* Pola Filigree Konservatori Tembaga-Krem pada Latar Espresso-Sepia Gelap */
        .vintage-pola-gelap {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cg fill='none' stroke='%23E8D5C0' stroke-opacity='0.10' stroke-width='0.9'%3E%3Cpath d='M60 4L116 60L60 116L4 60Z'/%3E%3Cpath d='M60 24L96 60L60 96L24 60Z' stroke='%23E5B48A' stroke-opacity='0.10'/%3E%3Cpath d='M60 46C63 55 65 57 74 60C65 63 63 65 60 74C57 65 55 63 46 60C55 57 57 55 60 46Z' stroke='%23D5BEBA' stroke-opacity='0.12'/%3E%3Ccircle cx='60' cy='60' r='1.8' fill='%23E5B48A' fill-opacity='0.24' stroke='none'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 120px 120px;
            background-repeat: repeat;
        }

        .vintage-tombol-sepia {
            background: linear-gradient(135deg, #6E4E3B 0%, #4E372A 58%, #36241B 100%);
            color: #FAF6F0;
            border: 1px solid rgba(229, 180, 138, 0.54);
            box-shadow: 0 12px 26px -12px rgba(46, 31, 23, 0.56);
        }

        .vintage-tombol-sepia:hover {
            filter: brightness(1.08);
        }

        .vintage-tombol-perkamen {
            background: linear-gradient(135deg, #FFFDF9 0%, #FAF6F0 55%, #EFE4D6 100%);
            color: #4E372A;
            border: 1px solid rgba(213, 188, 167, 0.85);
            box-shadow: 0 12px 24px -10px rgba(46, 31, 23, 0.36);
        }

        .vintage-tombol-perkamen:hover {
            filter: brightness(1.02);
        }

        .vintage-tombol-kilau::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 42%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.52), transparent);
            transform: translate3d(-140%, 0, 0) skewX(-20deg);
            animation: vintageTombolKilau 5.8s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes vintageTombolKilau {
            0%, 30% {
                transform: translate3d(-140%, 0, 0) skewX(-20deg);
            }
            62%, 100% {
                transform: translate3d(260%, 0, 0) skewX(-20deg);
            }
        }

        @keyframes vintageSampulMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 16px, 0) scale(0.985);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        .vintage-masuk-1 {
            animation: vintageSampulMasuk 0.72s cubic-bezier(0.22, 1, 0.36, 1) 0.06s both;
        }

        .vintage-masuk-2 {
            animation: vintageSampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.18s both;
        }

        .vintage-masuk-3 {
            animation: vintageSampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.32s both;
        }

        .tirai-fade-halus.tirai-gulir-atas {
            opacity: 1;
            transform: translate3d(0, 0, 0);
            visibility: visible;
            transition:
                transform 2.25s cubic-bezier(0.42, 0, 0.22, 1),
                visibility 0s linear 0s;
            will-change: transform;
            backface-visibility: hidden;
        }

        .tirai-fade-halus.tirai-gulir-atas>div {
            box-shadow: 0 26px 52px -12px rgba(46, 31, 23, 0.48);
        }

        .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka {
            opacity: 1;
            transform: translate3d(0, -105%, 0);
            visibility: hidden;
            transition:
                transform 2.25s cubic-bezier(0.42, 0, 0.22, 1),
                visibility 0s linear 2.28s;
        }

        .tirai-fade-halus.tirai-terbuka *,
        .tirai-fade-halus.tirai-terbuka *::before,
        .tirai-fade-halus.tirai-terbuka *::after {
            animation-play-state: paused !important;
        }

        .vintage-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        html.desktop-triptych [data-kolom-undangan] .vintage-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .vintage-hero-layar-penuh {
            height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
            min-height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
        }

        .diorama-kamera-3d.vintage-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        .vintage-video-teks {
            will-change: opacity, transform;
        }

        .vintage-hero-kartu {
            transform: translate3d(0, 34px, 0) scale(0.985);
            transition: transform 0.96s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .vintage-hero-kartu.vintage-hero-terbuka {
            transform: translate3d(0, 0, 0) scale(1);
        }

        .vintage-hero-stagger-1,
        .vintage-hero-stagger-2,
        .vintage-hero-stagger-3 {
            transform: translate3d(0, 18px, 0);
            transition: transform 0.88s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .vintage-hero-stagger-2 {
            transition-delay: 0.12s;
        }

        .vintage-hero-stagger-3 {
            transition-delay: 0.22s;
        }

        .vintage-hero-terbuka .vintage-hero-stagger-1,
        .vintage-hero-terbuka .vintage-hero-stagger-2,
        .vintage-hero-terbuka .vintage-hero-stagger-3 {
            transform: translate3d(0, 0, 0);
        }

        [data-layout-cerita="vintage"] .alur-titik.is-terlewati {
            background: linear-gradient(180deg, #C67342 0%, #5B4031 100%);
            color: #FAF6F0;
            border-color: #E5B48A;
            transform: scale(1.12);
            box-shadow: 0 0 0 6px rgba(198, 115, 66, 0.22), 0 10px 22px -6px rgba(58, 39, 29, 0.45);
        }

        [data-layout-cerita="vintage"] .alur-kartu.is-aktif-alur {
            border-color: rgba(198, 115, 66, 0.78);
            box-shadow: 0 24px 48px -16px rgba(58, 39, 29, 0.28), 0 0 0 1px rgba(229, 180, 138, 0.72);
            transform: translate3d(0, -3px, 0);
        }

        [data-layout-cerita="vintage"] .alur-akhir.is-terlewati {
            transform: scale(1.1);
            box-shadow: 0 0 0 8px rgba(198, 115, 66, 0.22), 0 12px 24px -6px rgba(58, 39, 29, 0.48);
        }

        @media (prefers-reduced-motion: reduce) {
            .tirai-fade-halus.tirai-gulir-atas,
            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka,
            .vintage-video-teks,
            .vintage-hero-kartu,
            .vintage-hero-stagger-1,
            .vintage-hero-stagger-2,
            .vintage-hero-stagger-3,
            .vintage-masuk-1,
            .vintage-masuk-2,
            .vintage-masuk-3,
            .vintage-tombol-kilau::after {
                transition: none !important;
                animation: none !important;
                transform: none !important;
            }

            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka {
                opacity: 0;
            }
        }
    </style>
</head>

<body x-data="temaUndangan()" :class="undanganTerbuka ? 'overflow-x-hidden' : 'overflow-hidden h-screen'"
    class="bg-[#EFE5D8] text-[#4E372A] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.vintage-floral.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_64px_rgba(78,55,42,0.24)] lg:border-x border-[#D5BCA7]/65 bg-[#FAF6F0]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-black/10">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#5B4031] via-[#C67342] to-[#768664]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#FAF6F0]">
                <div data-latar-zoom class="relative w-full h-full overflow-hidden">
                    <img src="{{ empty($urlFotoLatarCustom) ? $asetVintage['latarHeroPolos'] : $urlFotoLatar }}" alt=""
                        decoding="async" class="w-full h-full object-cover object-center">
                </div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.vintage-floral.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="vintage-floral"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.vintage-floral.partials._hero-dan-pembuka')
                @include('tema.vintage-floral.partials._konten-utama')
                @include('tema.vintage-floral.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.vintage-floral.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

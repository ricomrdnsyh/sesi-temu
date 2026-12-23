@php
    $jalurVideoPalembangWebm = public_path('aset-tema/palembang-ampera/hero-video.webm');
    $jalurVideoPalembang = public_path('aset-tema/palembang-ampera/hero-video.mp4');
    $asetPalembang = [
        'latar' => asset('aset-tema/palembang-ampera/latar-utama.webp?v=2'),
        'latarHeroPolos' => asset('aset-tema/palembang-ampera/latar-hero-polos.webp?v=2'),
        'mahkota' => asset('aset-tema/palembang-ampera/mahkota-palembang.webp?v=1'),
        'garland' => asset('aset-tema/palembang-ampera/garland-palembang.webp?v=1'),
        'bingkaiSampul' => asset('aset-tema/palembang-ampera/bingkai-palembang-sampul.webp?v=1'),
        'bingkaiMempelai' => asset('aset-tema/palembang-ampera/bingkai-palembang-mempelai.webp?v=1'),
        'sudut' => asset('aset-tema/palembang-ampera/bunga-sudut-palembang.webp?v=1'),
        'bungaPenutup' => asset('aset-tema/palembang-ampera/bunga-penutup-palembang.webp?v=1'),
        'limas' => asset('aset-tema/palembang-ampera/limas-palembang.webp?v=1'),
        'heroPoster' => asset('aset-tema/palembang-ampera/hero-poster.webp?v=1'),
        'videoHeroWebm' => file_exists($jalurVideoPalembangWebm)
            ? asset('aset-tema/palembang-ampera/hero-video.webm?v=1')
            : null,
        'videoHero' => file_exists($jalurVideoPalembang)
            ? asset('aset-tema/palembang-ampera/hero-video.mp4?v=1')
            : null,
    ];

    $dataTema = \App\Support\DataTemaUndangan::siapkan(
        $undangan,
        $modeDemo ?? false,
        $modePratinjau ?? false,
        'eksklusif',
        $asetPalembang['latar'],
    );
    extract($dataTema, EXTR_SKIP);
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    <style>
        .palembang-serif {
            font-family: 'Playfair Display', Georgia, serif;
        }

        /* Tenun Songket Lepus Bintang Berantai Emas di Atas Beludru Marun Palembang */
        .palembang-songket-gelap {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='96' height='96' viewBox='0 0 96 96'%3E%3Cg fill='none' stroke='%23E8C56E' stroke-opacity='0.10' stroke-width='0.9'%3E%3Cpath d='M48 4L92 48L48 92L4 48Z'/%3E%3Cpath d='M48 16L80 48L48 80L16 48Z' stroke-dasharray='2 2'/%3E%3Cpath d='M48 28L60 48L48 68L36 48Z' stroke-opacity='0.13'/%3E%3Cpath d='M28 48L48 36L68 48L48 60Z' stroke-opacity='0.13'/%3E%3Ccircle cx='48' cy='48' r='3.2' fill='%23F4DC94' fill-opacity='0.16' stroke='none'/%3E%3Cpath d='M0 0L14 14M96 0L82 14M0 96L14 82M96 96L82 82' stroke-opacity='0.09'/%3E%3Cpolygon points='48,1 51,6 48,11 45,6' fill='%23E8C56E' fill-opacity='0.12' stroke='none'/%3E%3Cpolygon points='48,85 51,90 48,95 45,90' fill='%23E8C56E' fill-opacity='0.12' stroke='none'/%3E%3Cpolygon points='1,48 6,45 11,48 6,51' fill='%23E8C56E' fill-opacity='0.12' stroke='none'/%3E%3Cpolygon points='85,48 90,45 95,48 90,51' fill='%23E8C56E' fill-opacity='0.12' stroke='none'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 96px 96px;
            background-repeat: repeat;
        }

        /* Tenun Songket Gading Halus pada Latar Terang */
        .palembang-songket-terang {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='96' height='96' viewBox='0 0 96 96'%3E%3Cg fill='none' stroke='%23B8892E' stroke-opacity='0.06' stroke-width='0.85'%3E%3Cpath d='M48 4L92 48L48 92L4 48Z'/%3E%3Cpath d='M48 18L78 48L48 78L18 48Z' stroke='%238B1D2C' stroke-opacity='0.04'/%3E%3Cpath d='M48 32L58 48L48 64L38 48Z' stroke-opacity='0.08'/%3E%3Ccircle cx='48' cy='48' r='2.4' fill='%23C89B3C' fill-opacity='0.10' stroke='none'/%3E%3Cpolygon points='0,0 8,0 0,8' fill='%23C89B3C' fill-opacity='0.05' stroke='none'/%3E%3Cpolygon points='96,0 88,0 96,8' fill='%23C89B3C' fill-opacity='0.05' stroke='none'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 96px 96px;
            background-repeat: repeat;
        }

        /* Lis Rumbai Tumpal Pucuk Rebung Songket Emas Khas Palembang (Selaras Video Hero) */
        .palembang-lis-tumpal {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='22' viewBox='0 0 40 22'%3E%3Crect x='0' y='0' width='40' height='2.5' fill='%23E8C56E' fill-opacity='0.90'/%3E%3Crect x='0' y='4' width='40' height='1' fill='%23F6E2A2' fill-opacity='0.58'/%3E%3Cpath d='M4 5L20 20L36 5Z' fill='%23D6A43D' fill-opacity='0.88'/%3E%3Cpath d='M10 5L20 15L30 5Z' fill='%234D0B16' fill-opacity='0.78'/%3E%3Cpolygon points='20,7 23,10.5 20,14 17,10.5' fill='%23F7E3A4'/%3E%3Ccircle cx='20' cy='20.5' r='1.3' fill='%23F7E3A4'/%3E%3Ccircle cx='2' cy='9' r='1.1' fill='%23E8C56E' fill-opacity='0.75'/%3E%3Ccircle cx='38' cy='9' r='1.1' fill='%23E8C56E' fill-opacity='0.75'/%3E%3C/svg%3E");
            background-repeat: repeat-x;
            background-position: top center;
            background-size: 40px 22px;
        }

        .palembang-lis-tumpal-bawah {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='22' viewBox='0 0 40 22'%3E%3Crect x='0' y='19.5' width='40' height='2.5' fill='%23E8C56E' fill-opacity='0.90'/%3E%3Crect x='0' y='17' width='40' height='1' fill='%23F6E2A2' fill-opacity='0.58'/%3E%3Cpath d='M4 17L20 2L36 17Z' fill='%23D6A43D' fill-opacity='0.88'/%3E%3Cpath d='M10 17L20 7L30 17Z' fill='%234D0B16' fill-opacity='0.78'/%3E%3Cpolygon points='20,8 23,11.5 20,15 17,11.5' fill='%23F7E3A4'/%3E%3Ccircle cx='20' cy='1.5' r='1.3' fill='%23F7E3A4'/%3E%3C/svg%3E");
            background-repeat: repeat-x;
            background-position: bottom center;
            background-size: 40px 22px;
        }

        /* Tombol Emas Songket Diraja (Untuk Latar Beludru Marun Gelap) */
        .palembang-tombol-diraja {
            background: linear-gradient(135deg, #F8E3A0 0%, #DCA83E 52%, #B58120 100%);
            color: #360710;
            border: 1px solid rgba(255, 246, 212, 0.88);
            box-shadow: 0 12px 26px -8px rgba(24, 3, 7, 0.65);
        }

        .palembang-tombol-diraja:hover {
            filter: brightness(1.06);
        }

        /* Tombol Beludru Marun Berlis Emas (Untuk Latar Gading Songket Terang) */
        .palembang-tombol-marun {
            background: linear-gradient(135deg, #8F1B2B 0%, #6B1120 56%, #4B0A15 100%);
            color: #FFF8E8;
            border: 1px solid rgba(232, 197, 110, 0.84);
            box-shadow: 0 12px 24px -10px rgba(75, 10, 21, 0.56);
        }

        .palembang-tombol-marun:hover {
            filter: brightness(1.07);
        }

        .palembang-tombol-kilau::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 42%;
            background: linear-gradient(90deg, transparent, rgba(255, 248, 224, 0.48), transparent);
            transform: translate3d(-140%, 0, 0) skewX(-20deg);
            animation: palembangTombolKilau 5.4s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes palembangTombolKilau {
            0%, 28% {
                transform: translate3d(-140%, 0, 0) skewX(-20deg);
            }
            62%, 100% {
                transform: translate3d(260%, 0, 0) skewX(-20deg);
            }
        }

        @keyframes palembangSampulMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 16px, 0) scale(0.985);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        .palembang-masuk-1 {
            animation: palembangSampulMasuk 0.72s cubic-bezier(0.22, 1, 0.36, 1) 0.06s both;
        }

        .palembang-masuk-2 {
            animation: palembangSampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.18s both;
        }

        .palembang-masuk-3 {
            animation: palembangSampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.32s both;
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
            box-shadow: 0 28px 56px -10px rgba(32, 4, 9, 0.82);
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

        .palembang-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        html.desktop-triptych [data-kolom-undangan] .palembang-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .palembang-hero-layar-penuh {
            height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
            min-height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
        }

        .diorama-kamera-3d.palembang-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        .palembang-video-teks {
            will-change: opacity, transform;
        }

        .palembang-hero-kartu {
            transform: translate3d(0, 34px, 0) scale(0.985);
            transition: transform 0.96s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .palembang-hero-kartu.palembang-hero-terbuka {
            transform: translate3d(0, 0, 0) scale(1);
        }

        .palembang-hero-stagger-1,
        .palembang-hero-stagger-2,
        .palembang-hero-stagger-3 {
            transform: translate3d(0, 18px, 0);
            transition: transform 0.88s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .palembang-hero-stagger-2 {
            transition-delay: 0.12s;
        }

        .palembang-hero-stagger-3 {
            transition-delay: 0.22s;
        }

        .palembang-hero-terbuka .palembang-hero-stagger-1,
        .palembang-hero-terbuka .palembang-hero-stagger-2,
        .palembang-hero-terbuka .palembang-hero-stagger-3 {
            transform: translate3d(0, 0, 0);
        }

        [data-layout-cerita="palembang"] .alur-titik.is-terlewati {
            background: linear-gradient(180deg, #9C2232 0%, #5B0F1A 100%);
            color: #F8E3A0;
            border-color: #E8C56E;
            transform: scale(1.12);
            box-shadow: 0 0 0 6px rgba(200, 155, 60, 0.28), 0 10px 22px -6px rgba(74, 18, 28, 0.32);
        }

        [data-layout-cerita="palembang"] .alur-kartu.is-aktif-alur {
            border-color: rgba(139, 29, 44, 0.65);
            box-shadow: 0 24px 48px -16px rgba(74, 18, 28, 0.22), 0 0 0 1px rgba(200, 155, 60, 0.90);
            transform: translate3d(0, -3px, 0);
        }

        [data-layout-cerita="palembang"] .alur-akhir.is-terlewati {
            transform: scale(1.1);
            box-shadow: 0 0 0 8px rgba(200, 155, 60, 0.28), 0 12px 24px -6px rgba(74, 18, 28, 0.32);
        }

        @media (prefers-reduced-motion: reduce) {
            .tirai-fade-halus.tirai-gulir-atas,
            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka,
            .palembang-video-teks,
            .palembang-hero-kartu,
            .palembang-hero-stagger-1,
            .palembang-hero-stagger-2,
            .palembang-hero-stagger-3,
            .palembang-masuk-1,
            .palembang-masuk-2,
            .palembang-masuk-3,
            .palembang-tombol-kilau::after {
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
    class="bg-[#380810] text-[#4A121C] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.palembang-ampera.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_64px_rgba(24,3,7,0.48)] lg:border-x border-[#E8C56E]/55 bg-[#4B0B16]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-[#2D050C]/40">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#B58120] via-[#F4DC94] to-[#C89B3C]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#4B0B16]">
                <div data-latar-zoom class="relative w-full h-full overflow-hidden">
                    <img src="{{ empty($urlFotoLatarCustom) ? $asetPalembang['latarHeroPolos'] : $urlFotoLatar }}" alt=""
                        decoding="async" class="w-full h-full object-cover object-center">
                </div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.palembang-ampera.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="palembang-ampera"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.palembang-ampera.partials._hero-dan-pembuka')
                @include('tema.palembang-ampera.partials._konten-utama')
                @include('tema.palembang-ampera.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.palembang-ampera.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

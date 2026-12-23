@php
    $jalurVideoDayakWebm = public_path('aset-tema/dayak-borneo/hero-video.webm');
    $jalurVideoDayak = public_path('aset-tema/dayak-borneo/hero-video.mp4');
    $asetDayak = [
        'latar' => asset('aset-tema/dayak-borneo/latar-utama.webp?v=1'),
        'latarHeroPolos' => asset('aset-tema/dayak-borneo/latar-hero-polos.webp?v=1'),
        'mahkota' => asset('aset-tema/dayak-borneo/mahkota-dayak.webp?v=1'),
        'garland' => asset('aset-tema/dayak-borneo/garland-dayak.webp?v=1'),
        'bingkaiMempelai' => asset('aset-tema/dayak-borneo/bingkai-dayak-mempelai.webp?v=2'),
        'sudut' => asset('aset-tema/dayak-borneo/bunga-sudut-dayak.webp?v=1'),
        'bungaPenutup' => asset('aset-tema/dayak-borneo/bunga-penutup-dayak.webp?v=1'),
        'betang' => asset('aset-tema/dayak-borneo/betang-dayak.webp?v=2'),
        'heroPoster' => asset('aset-tema/dayak-borneo/hero-poster.webp?v=1'),
        'videoHeroWebm' => file_exists($jalurVideoDayakWebm)
            ? asset('aset-tema/dayak-borneo/hero-video.webm?v=1')
            : null,
        'videoHero' => file_exists($jalurVideoDayak)
            ? asset('aset-tema/dayak-borneo/hero-video.mp4?v=1')
            : null,
    ];

    $dataTema = \App\Support\DataTemaUndangan::siapkan(
        $undangan,
        $modeDemo ?? false,
        $modePratinjau ?? false,
        'eksklusif',
        $asetDayak['latar'],
    );
    extract($dataTema, EXTR_SKIP);
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    <style>
        .dayak-serif {
            font-family: 'Playfair Display', Georgia, serif;
        }

        /* Motif Manik-Manik & Ukiran Kalalawit Dayak Halus pada Latar Kayu Ulin Gelap */
        .dayak-manik-gelap {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='96' height='96' viewBox='0 0 96 96'%3E%3Cg fill='none' stroke='%23DFB85E' stroke-opacity='0.09' stroke-width='0.9'%3E%3Cpath d='M48 6L90 48L48 90L6 48Z'/%3E%3Cpath d='M48 18L78 48L48 78L18 48Z' stroke-dasharray='2.5 2.5'/%3E%3Cpath d='M48 30C55 30 60 35 60 42C60 47 56 50 52 50C49 50 48 48 48 45C48 48 47 50 44 50C40 50 36 47 36 42C36 35 41 30 48 30Z' stroke-opacity='0.11'/%3E%3Cpath d='M48 66C55 66 60 61 60 54C60 49 56 46 52 46M48 66C41 66 36 61 36 54C36 49 40 46 44 46' stroke-opacity='0.10'/%3E%3Cpolygon points='48,43 53,48 48,53 43,48' fill='%23DFB85E' fill-opacity='0.14' stroke='none'/%3E%3Cpolygon points='48,2 51,7 48,12 45,7' fill='%23B5352E' fill-opacity='0.14' stroke='none'/%3E%3Cpolygon points='48,84 51,89 48,94 45,89' fill='%23B5352E' fill-opacity='0.14' stroke='none'/%3E%3Cpolygon points='2,48 7,45 12,48 7,51' fill='%23DFB85E' fill-opacity='0.11' stroke='none'/%3E%3Cpolygon points='84,48 89,45 94,48 89,51' fill='%23DFB85E' fill-opacity='0.11' stroke='none'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 96px 96px;
            background-repeat: repeat;
        }

        /* Motif Manik-Manik Gading Halus pada Latar Terang */
        .dayak-manik-terang {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='96' height='96' viewBox='0 0 96 96'%3E%3Cg fill='none' stroke='%239A742B' stroke-opacity='0.055' stroke-width='0.85'%3E%3Cpath d='M48 6L90 48L48 90L6 48Z'/%3E%3Cpath d='M48 20L76 48L48 76L20 48Z' stroke='%238F2324' stroke-opacity='0.038'/%3E%3Cpolygon points='48,42 54,48 48,54 42,48' fill='%23C69738' fill-opacity='0.08' stroke='none'/%3E%3Ccircle cx='48' cy='48' r='2' fill='%238F2324' fill-opacity='0.07' stroke='none'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 96px 96px;
            background-repeat: repeat;
        }

        /* Lis Ukiran Kalalawit & Perisai Talawang Emas Khas Dayak (Selaras Video Hero) */
        .dayak-lis-kalalawit {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='22' viewBox='0 0 48 22'%3E%3Crect x='0' y='0' width='48' height='2.4' fill='%23DFB85E' fill-opacity='0.92'/%3E%3Crect x='0' y='4' width='48' height='1' fill='%23F3DC96' fill-opacity='0.55'/%3E%3Cpath d='M24 5.5L31 12.5L24 20L17 12.5Z' fill='%23C69738' fill-opacity='0.92'/%3E%3Cpath d='M24 8L28 12.5L24 17L20 12.5Z' fill='%231D1713' fill-opacity='0.88'/%3E%3Cpolygon points='24,9.8 26.2,12.5 24,15.2 21.8,12.5' fill='%239E2A2B'/%3E%3Cpath d='M16 11C12 11 9.5 14 7 14C4.5 14 3 12 4.5 10C5.8 8.5 8 9 8.2 10.6' fill='none' stroke='%23DFB85E' stroke-width='1.5' stroke-linecap='round'/%3E%3Cpath d='M32 11C36 11 38.5 14 41 14C43.5 14 45 12 43.5 10C42.2 8.5 40 9 39.8 10.6' fill='none' stroke='%23DFB85E' stroke-width='1.5' stroke-linecap='round'/%3E%3Ccircle cx='24' cy='20.8' r='1.15' fill='%23F3DC96'/%3E%3C/svg%3E");
            background-repeat: repeat-x;
            background-position: top center;
            background-size: 48px 22px;
        }

        .dayak-lis-kalalawit-bawah {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='22' viewBox='0 0 48 22'%3E%3Crect x='0' y='19.6' width='48' height='2.4' fill='%23DFB85E' fill-opacity='0.92'/%3E%3Crect x='0' y='17' width='48' height='1' fill='%23F3DC96' fill-opacity='0.55'/%3E%3Cpath d='M24 16.5L31 9.5L24 2L17 9.5Z' fill='%23C69738' fill-opacity='0.92'/%3E%3Cpath d='M24 14L28 9.5L24 5L20 9.5Z' fill='%231D1713' fill-opacity='0.88'/%3E%3Cpolygon points='24,12.2 26.2,9.5 24,6.8 21.8,9.5' fill='%239E2A2B'/%3E%3Cpath d='M16 11C12 11 9.5 8 7 8C4.5 8 3 10 4.5 12C5.8 13.5 8 13 8.2 11.4' fill='none' stroke='%23DFB85E' stroke-width='1.5' stroke-linecap='round'/%3E%3Cpath d='M32 11C36 11 38.5 8 41 8C43.5 8 45 10 43.5 12C42.2 13.5 40 13 39.8 11.4' fill='none' stroke='%23DFB85E' stroke-width='1.5' stroke-linecap='round'/%3E%3Ccircle cx='24' cy='1.2' r='1.15' fill='%23F3DC96'/%3E%3C/svg%3E");
            background-repeat: repeat-x;
            background-position: bottom center;
            background-size: 48px 22px;
        }

        /* Tombol Emas Talawang (Untuk Latar Kayu Ulin Gelap) */
        .dayak-tombol-emas {
            background: linear-gradient(135deg, #F5DE98 0%, #D4A13B 52%, #A8791D 100%);
            color: #1F1711;
            border: 1px solid rgba(255, 246, 212, 0.88);
            box-shadow: 0 12px 26px -8px rgba(12, 9, 6, 0.65);
        }

        .dayak-tombol-emas:hover {
            filter: brightness(1.06);
        }

        /* Tombol Ebony Kayu Ulin Berlis Emas (Untuk Latar Gading Borneo Terang) */
        .dayak-tombol-ulin {
            background: linear-gradient(135deg, #33271E 0%, #231A14 55%, #16110D 100%);
            color: #FBF5E8;
            border: 1px solid rgba(223, 184, 94, 0.86);
            box-shadow: 0 12px 24px -10px rgba(24, 18, 13, 0.56);
        }

        .dayak-tombol-ulin:hover {
            filter: brightness(1.1);
        }

        .dayak-tombol-kilau::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 42%;
            background: linear-gradient(90deg, transparent, rgba(255, 248, 224, 0.45), transparent);
            transform: translate3d(-140%, 0, 0) skewX(-20deg);
            animation: dayakTombolKilau 5.4s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes dayakTombolKilau {
            0%, 28% {
                transform: translate3d(-140%, 0, 0) skewX(-20deg);
            }
            62%, 100% {
                transform: translate3d(260%, 0, 0) skewX(-20deg);
            }
        }

        @keyframes dayakSampulMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 16px, 0) scale(0.985);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        .dayak-masuk-1 {
            animation: dayakSampulMasuk 0.72s cubic-bezier(0.22, 1, 0.36, 1) 0.06s both;
        }

        .dayak-masuk-2 {
            animation: dayakSampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.18s both;
        }

        .dayak-masuk-3 {
            animation: dayakSampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.32s both;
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
            box-shadow: 0 28px 56px -10px rgba(16, 12, 8, 0.82);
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

        .dayak-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        html.desktop-triptych [data-kolom-undangan] .dayak-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .dayak-hero-layar-penuh {
            height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
            min-height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
        }

        .diorama-kamera-3d.dayak-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        .dayak-video-teks {
            will-change: opacity, transform;
        }

        .dayak-hero-kartu {
            transform: translate3d(0, 34px, 0) scale(0.985);
            transition: transform 0.96s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .dayak-hero-kartu.dayak-hero-terbuka {
            transform: translate3d(0, 0, 0) scale(1);
        }

        .dayak-hero-stagger-1,
        .dayak-hero-stagger-2,
        .dayak-hero-stagger-3 {
            transform: translate3d(0, 18px, 0);
            transition: transform 0.88s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .dayak-hero-stagger-2 {
            transition-delay: 0.12s;
        }

        .dayak-hero-stagger-3 {
            transition-delay: 0.22s;
        }

        .dayak-hero-terbuka .dayak-hero-stagger-1,
        .dayak-hero-terbuka .dayak-hero-stagger-2,
        .dayak-hero-terbuka .dayak-hero-stagger-3 {
            transform: translate3d(0, 0, 0);
        }

        [data-layout-cerita="dayak"] .alur-titik.is-terlewati {
            background: linear-gradient(180deg, #9E2A2B 0%, #231A14 100%);
            color: #F5DE98;
            border-color: #DFB85E;
            transform: scale(1.12);
            box-shadow: 0 0 0 6px rgba(198, 151, 56, 0.28), 0 10px 22px -6px rgba(24, 18, 13, 0.32);
        }

        [data-layout-cerita="dayak"] .alur-kartu.is-aktif-alur {
            border-color: rgba(158, 42, 43, 0.65);
            box-shadow: 0 24px 48px -16px rgba(24, 18, 13, 0.22), 0 0 0 1px rgba(198, 151, 56, 0.90);
            transform: translate3d(0, -3px, 0);
        }

        [data-layout-cerita="dayak"] .alur-akhir.is-terlewati {
            transform: scale(1.1);
            box-shadow: 0 0 0 8px rgba(198, 151, 56, 0.28), 0 12px 24px -6px rgba(24, 18, 13, 0.32);
        }

        @media (prefers-reduced-motion: reduce) {
            .tirai-fade-halus.tirai-gulir-atas,
            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka,
            .dayak-video-teks,
            .dayak-hero-kartu,
            .dayak-hero-stagger-1,
            .dayak-hero-stagger-2,
            .dayak-hero-stagger-3,
            .dayak-masuk-1,
            .dayak-masuk-2,
            .dayak-masuk-3,
            .dayak-tombol-kilau::after {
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
    class="bg-[#181310] text-[#261C16] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.dayak-borneo.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_64px_rgba(12,9,6,0.52)] lg:border-x border-[#DFB85E]/55 bg-[#1D1713]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-[#14100D]/45">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#9E2A2B] via-[#F3DC96] to-[#C69738]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#1D1713]">
                <div data-latar-zoom class="relative w-full h-full overflow-hidden">
                    <img src="{{ empty($urlFotoLatarCustom) ? $asetDayak['latarHeroPolos'] : $urlFotoLatar }}" alt=""
                        decoding="async" class="w-full h-full object-cover object-center">
                </div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.dayak-borneo.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="dayak-borneo"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.dayak-borneo.partials._hero-dan-pembuka')
                @include('tema.dayak-borneo.partials._konten-utama')
                @include('tema.dayak-borneo.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.dayak-borneo.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

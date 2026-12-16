@php
    $jalurVideoRoseWebm = public_path('aset-tema/rose-floral/hero-video.webm');
    $jalurVideoRose = public_path('aset-tema/rose-floral/hero-video.mp4');
    $asetRose = [
        'latar' => asset('aset-tema/rose-floral/latar-utama.webp?v=2'),
        'latarHeroPolos' => asset('aset-tema/rose-floral/latar-hero-polos.webp?v=2'),
        'mahkota' => asset('aset-tema/rose-floral/mahkota-rose.webp?v=1'),
        'garland' => asset('aset-tema/rose-floral/garland-rose.webp?v=1'),
        'bingkaiSampul' => asset('aset-tema/rose-floral/bingkai-rose-sampul.webp?v=1'),
        'bingkaiMempelai' => asset('aset-tema/rose-floral/bingkai-rose-mempelai.webp?v=1'),
        'sudut' => asset('aset-tema/rose-floral/bunga-sudut-rose.webp?v=1'),
        'bungaPenutup' => asset('aset-tema/rose-floral/bunga-penutup-rose.webp?v=1'),
        'kupu' => asset('aset-tema/rose-floral/kupu-rose.webp?v=1'),
        'heroPoster' => asset('aset-tema/rose-floral/hero-poster.webp?v=1'),
        'videoHeroWebm' => file_exists($jalurVideoRoseWebm)
            ? asset('aset-tema/rose-floral/hero-video.webm?v=1')
            : null,
        'videoHero' => file_exists($jalurVideoRose)
            ? asset('aset-tema/rose-floral/hero-video.mp4?v=1')
            : null,
    ];

    $dataTema = \App\Support\DataTemaUndangan::siapkan(
        $undangan,
        $modeDemo ?? false,
        $modePratinjau ?? false,
        'eksklusif',
        $asetRose['latar'],
    );
    extract($dataTema, EXTR_SKIP);
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&display=swap" rel="stylesheet">
    <style>
        .rose-serif {
            font-family: 'Cormorant Garamond', Georgia, serif;
        }

        /* Pola Damask Medali Mawar Prancis Halus pada Latar Blush Terang */
        .rose-kertas-blush {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cg fill='none' stroke='%23B97C8D' stroke-opacity='0.14' stroke-width='0.9'%3E%3Cpath d='M60 6C74 26 94 46 114 60C94 74 74 94 60 114C46 94 26 74 6 60C26 46 46 26 60 6Z'/%3E%3Ccircle cx='60' cy='60' r='16' stroke='%23C7A36B' stroke-opacity='0.13'/%3E%3Cpath d='M60 49L65 60L60 71L55 60Z' stroke='%23C95880' stroke-opacity='0.13'/%3E%3Cpath d='M49 60L60 55L71 60L60 65Z' stroke='%23C95880' stroke-opacity='0.13'/%3E%3Ccircle cx='60' cy='60' r='2' fill='%23C7A36B' fill-opacity='0.2' stroke='none'/%3E%3Ccircle cx='0' cy='0' r='12' stroke-opacity='0.1'/%3E%3Ccircle cx='120' cy='0' r='12' stroke-opacity='0.1'/%3E%3Ccircle cx='0' cy='120' r='12' stroke-opacity='0.1'/%3E%3Ccircle cx='120' cy='120' r='12' stroke-opacity='0.1'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 120px 120px;
            background-repeat: repeat;
        }

        /* Pola Damask Medali Mawar Champagne-Blush pada Latar Velvet Rosewood Gelap */
        .rose-pola-gelap {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cg fill='none' stroke='%23DFCCA4' stroke-opacity='0.11' stroke-width='0.9'%3E%3Cpath d='M60 6C74 26 94 46 114 60C94 74 74 94 60 114C46 94 26 74 6 60C26 46 46 26 60 6Z'/%3E%3Ccircle cx='60' cy='60' r='16' stroke='%23F0B6C8' stroke-opacity='0.12'/%3E%3Cpath d='M60 50L64 60L60 70L56 60Z' stroke='%23F0B6C8' stroke-opacity='0.14'/%3E%3Ccircle cx='60' cy='60' r='1.8' fill='%23DFCCA4' fill-opacity='0.18' stroke='none'/%3E%3Ccircle cx='0' cy='0' r='12' stroke-opacity='0.08'/%3E%3Ccircle cx='120' cy='0' r='12' stroke-opacity='0.08'/%3E%3Ccircle cx='0' cy='120' r='12' stroke-opacity='0.08'/%3E%3Ccircle cx='120' cy='120' r='12' stroke-opacity='0.08'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 120px 120px;
            background-repeat: repeat;
        }

        .rose-tombol-velvet {
            background: linear-gradient(135deg, #C06D8B 0%, #9C4766 58%, #7E304E 100%);
            color: #FBF3F5;
            border: 1px solid rgba(223, 204, 164, 0.48);
            box-shadow: 0 12px 26px -12px rgba(125, 47, 77, 0.48);
        }

        .rose-tombol-velvet:hover {
            filter: brightness(1.07);
        }

        .rose-tombol-pearl {
            background: linear-gradient(135deg, #FFFFFF 0%, #FBF3F5 55%, #F2DFE6 100%);
            color: #923E5D;
            border: 1px solid rgba(216, 185, 130, 0.68);
            box-shadow: 0 12px 24px -10px rgba(117,41,70, 0.34);
        }

        .rose-tombol-pearl:hover {
            filter: brightness(1.02);
        }

        .rose-tombol-kilau::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 42%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.48), transparent);
            transform: translate3d(-140%, 0, 0) skewX(-20deg);
            animation: roseTombolKilau 5.8s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes roseTombolKilau {
            0%, 30% {
                transform: translate3d(-140%, 0, 0) skewX(-20deg);
            }
            62%, 100% {
                transform: translate3d(260%, 0, 0) skewX(-20deg);
            }
        }

        @keyframes roseSampulMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 16px, 0) scale(0.985);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        .rose-masuk-1 {
            animation: roseSampulMasuk 0.72s cubic-bezier(0.22, 1, 0.36, 1) 0.06s both;
        }

        .rose-masuk-2 {
            animation: roseSampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.18s both;
        }

        .rose-masuk-3 {
            animation: roseSampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.32s both;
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
            box-shadow: 0 26px 52px -12px rgba(125, 47, 77, 0.38);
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

        .rose-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        html.desktop-triptych [data-kolom-undangan] .rose-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .rose-hero-layar-penuh {
            height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
            min-height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
        }

        .diorama-kamera-3d.rose-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        .rose-video-teks {
            will-change: opacity, transform;
        }

        .rose-hero-kartu {
            transform: translate3d(0, 34px, 0) scale(0.985);
            transition: transform 0.96s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .rose-hero-kartu.rose-hero-terbuka {
            transform: translate3d(0, 0, 0) scale(1);
        }

        .rose-hero-stagger-1,
        .rose-hero-stagger-2,
        .rose-hero-stagger-3 {
            transform: translate3d(0, 18px, 0);
            transition: transform 0.88s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .rose-hero-stagger-2 {
            transition-delay: 0.12s;
        }

        .rose-hero-stagger-3 {
            transition-delay: 0.22s;
        }

        .rose-hero-terbuka .rose-hero-stagger-1,
        .rose-hero-terbuka .rose-hero-stagger-2,
        .rose-hero-terbuka .rose-hero-stagger-3 {
            transform: translate3d(0, 0, 0);
        }

        [data-layout-cerita="rose"] .alur-titik.is-terlewati {
            background: linear-gradient(180deg, #C06D8B 0%, #8A3755 100%);
            color: #FBF3F5;
            border-color: #DFCCA4;
            transform: scale(1.12);
            box-shadow: 0 0 0 6px rgba(201, 88, 128, 0.24), 0 10px 22px -6px rgba(125, 47, 77, 0.42);
        }

        [data-layout-cerita="rose"] .alur-kartu.is-aktif-alur {
            border-color: rgba(184, 74, 109, 0.72);
            box-shadow: 0 24px 48px -16px rgba(125, 47, 77, 0.28), 0 0 0 1px rgba(223, 204, 164, 0.58);
            transform: translate3d(0, -3px, 0);
        }

        [data-layout-cerita="rose"] .alur-akhir.is-terlewati {
            transform: scale(1.1);
            box-shadow: 0 0 0 8px rgba(201, 88, 128, 0.26), 0 12px 24px -6px rgba(125, 47, 77, 0.44);
        }

        @media (prefers-reduced-motion: reduce) {
            .tirai-fade-halus.tirai-gulir-atas,
            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka,
            .rose-video-teks,
            .rose-hero-kartu,
            .rose-hero-stagger-1,
            .rose-hero-stagger-2,
            .rose-hero-stagger-3,
            .rose-masuk-1,
            .rose-masuk-2,
            .rose-masuk-3,
            .rose-tombol-kilau::after {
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
    class="bg-[#F2DFE6] text-[#833553] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.rose-floral.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_64px_rgba(131,53,83,0.24)] lg:border-x border-[#D8B982]/45 bg-[#FBF3F5]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-black/10">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#B66180] via-[#C95880] to-[#DFCCA4]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#FBF3F5]">
                <div data-latar-zoom class="relative w-full h-full overflow-hidden">
                    <img src="{{ empty($urlFotoLatarCustom) ? $asetRose['latarHeroPolos'] : $urlFotoLatar }}" alt=""
                        decoding="async" class="w-full h-full object-cover object-center">
                </div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.rose-floral.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="rose-floral"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.rose-floral.partials._hero-dan-pembuka')
                @include('tema.rose-floral.partials._konten-utama')
                @include('tema.rose-floral.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.rose-floral.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

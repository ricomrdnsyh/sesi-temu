@php
    $jalurVideoClassicWebm = public_path('aset-tema/classic-floral/classic-floral-motion-hero.webm');
    $jalurVideoClassic = public_path('aset-tema/classic-floral/classic-floral-motion-hero.mp4');
    $asetClassic = [
        'latar' => asset('aset-tema/classic-floral/latar-utama.webp?v=1'),
        'sudut' => asset('aset-tema/classic-floral/ornamen-sudut.webp?v=1'),
        'bingkaiMempelai' => asset('aset-tema/classic-floral/bingkai-bunga-mempelai.webp?v=1'),
        'bungaPenutup' => asset('aset-tema/classic-floral/bunga-depan-penutup.webp?v=1'),
        'garland' => asset('aset-tema/classic-floral/garland-bunga-klasik.webp?v=1'),
        'wisteria' => asset('aset-tema/classic-floral/wisteria-gantung.webp?v=1'),
        'mahkota' => asset('aset-tema/classic-floral/mahkota-klasik.webp?v=1'),
        'kupu' => asset('aset-tema/classic-floral/kupu-kupu-pastel.webp?v=1'),
        'heroPoster' => asset('aset-tema/classic-floral/hero-poster.webp?v=1'),
        'latarHeroPolos' => asset('aset-tema/classic-floral/latar-hero-polos.webp?v=1'),
        'videoHeroWebm' => file_exists($jalurVideoClassicWebm)
            ? asset('aset-tema/classic-floral/classic-floral-motion-hero.webm?v=1')
            : null,
        'videoHero' => file_exists($jalurVideoClassic)
            ? asset('aset-tema/classic-floral/classic-floral-motion-hero.mp4?v=1')
            : null,
    ];

    $dataTema = \App\Support\DataTemaUndangan::siapkan(
        $undangan,
        $modeDemo ?? false,
        $modePratinjau ?? false,
        'basic',
        $asetClassic['latar'],
    );
    extract($dataTema, EXTR_SKIP);
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&display=swap" rel="stylesheet">
    <style>
        .classic-serif-halus {
            font-family: 'Cormorant Garamond', Georgia, serif;
        }

        .classic-kertas-halus {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='96' height='96' viewBox='0 0 96 96'%3E%3Cg fill='none' stroke='%238D9F85' stroke-opacity='0.18' stroke-width='0.85'%3E%3Cpath d='M48 0L96 48L48 96L0 48Z'/%3E%3Cpath d='M48 14L82 48L48 82L14 48Z' stroke='%23B89E6B' stroke-opacity='0.15' stroke-dasharray='2 3'/%3E%3C/g%3E%3Cg fill='none' stroke='%23B89E6B' stroke-opacity='0.22' stroke-width='0.85'%3E%3Cpath d='M48 36C51 43 53 45 60 48C53 51 51 53 48 60C45 53 43 51 36 48C43 45 45 43 48 36Z'/%3E%3Ccircle cx='48' cy='48' r='2.1' fill='%23B89E6B' fill-opacity='0.2' stroke='none'/%3E%3Cpath d='M0 0C5 3 8 6 10 10M96 0C91 3 88 6 86 10M0 96C5 93 8 90 10 86M96 96C91 93 88 90 86 86' stroke='%238D9F85' stroke-opacity='0.19'/%3E%3Ccircle cx='0' cy='0' r='2.2' fill='%23B36D82' fill-opacity='0.14' stroke='none'/%3E%3Ccircle cx='96' cy='0' r='2.2' fill='%23B36D82' fill-opacity='0.14' stroke='none'/%3E%3Ccircle cx='0' cy='96' r='2.2' fill='%23B36D82' fill-opacity='0.14' stroke='none'/%3E%3Ccircle cx='96' cy='96' r='2.2' fill='%23B36D82' fill-opacity='0.14' stroke='none'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 96px 96px;
            background-repeat: repeat;
        }

        .classic-pola-gelap {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='96' height='96' viewBox='0 0 96 96'%3E%3Cg fill='none' stroke='%23EDE0C2' stroke-opacity='0.12' stroke-width='0.85'%3E%3Cpath d='M48 0L96 48L48 96L0 48Z'/%3E%3Cpath d='M48 14L82 48L48 82L14 48Z' stroke-opacity='0.08' stroke-dasharray='2 3'/%3E%3Cpath d='M48 36C51 43 53 45 60 48C53 51 51 53 48 60C45 53 43 51 36 48C43 45 45 43 48 36Z' stroke-opacity='0.16'/%3E%3Ccircle cx='48' cy='48' r='1.9' fill='%23EDE0C2' fill-opacity='0.16' stroke='none'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 96px 96px;
            background-repeat: repeat;
        }

        .classic-tombol-botani {
            background: linear-gradient(135deg, #4E6854 0%, #3E5544 58%, #314536 100%);
            color: #FBF9F5;
            border: 1px solid rgba(200, 176, 126, 0.45);
            box-shadow: 0 12px 26px -12px rgba(49, 69, 54, 0.52);
        }

        .classic-tombol-botani:hover {
            filter: brightness(1.06);
        }

        .classic-tombol-mawar {
            background: linear-gradient(135deg, #B36D82 0%, #965469 58%, #7B4154 100%);
            color: #FBF9F5;
            border: 1px solid rgba(235, 206, 215, 0.48);
            box-shadow: 0 12px 26px -12px rgba(123, 65, 84, 0.46);
        }

        .classic-tombol-mawar:hover {
            filter: brightness(1.06);
        }

        .classic-tombol-ivory {
            background: linear-gradient(135deg, #FFFFFF 0%, #FBF8F2 55%, #F2ECE0 100%);
            color: #2B3D30;
            border: 1px solid rgba(200, 176, 126, 0.65);
            box-shadow: 0 12px 24px -10px rgba(38, 55, 43, 0.25);
        }

        .classic-tombol-ivory:hover {
            filter: brightness(1.02);
        }

        .classic-tombol-kilau::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 42%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.42), transparent);
            transform: translate3d(-140%, 0, 0) skewX(-20deg);
            animation: classicTombolKilau 5.8s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes classicTombolKilau {
            0%, 30% {
                transform: translate3d(-140%, 0, 0) skewX(-20deg);
            }
            62%, 100% {
                transform: translate3d(260%, 0, 0) skewX(-20deg);
            }
        }

        @keyframes classicSampulMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 16px, 0) scale(0.985);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        .classic-masuk-1 {
            animation: classicSampulMasuk 0.72s cubic-bezier(0.22, 1, 0.36, 1) 0.06s both;
        }

        .classic-masuk-2 {
            animation: classicSampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.18s both;
        }

        .classic-masuk-3 {
            animation: classicSampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.32s both;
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
            box-shadow: 0 26px 52px -12px rgba(40, 57, 45, 0.32);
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

        .classic-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        html.desktop-triptych [data-kolom-undangan] .classic-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .classic-hero-layar-penuh {
            height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
            min-height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
        }

        .diorama-kamera-3d.classic-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        .classic-video-teks {
            will-change: opacity, transform;
        }

        .classic-hero-kartu {
            transform: translate3d(0, 34px, 0) scale(0.985);
            transition: transform 0.96s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .classic-hero-kartu.classic-hero-terbuka {
            transform: translate3d(0, 0, 0) scale(1);
        }

        .classic-hero-stagger-1,
        .classic-hero-stagger-2,
        .classic-hero-stagger-3 {
            transform: translate3d(0, 18px, 0);
            transition: transform 0.88s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .classic-hero-stagger-2 {
            transition-delay: 0.12s;
        }

        .classic-hero-stagger-3 {
            transition-delay: 0.22s;
        }

        .classic-hero-terbuka .classic-hero-stagger-1,
        .classic-hero-terbuka .classic-hero-stagger-2,
        .classic-hero-terbuka .classic-hero-stagger-3 {
            transform: translate3d(0, 0, 0);
        }

        [data-layout-cerita="klasik"] .alur-titik.is-terlewati {
            background: linear-gradient(180deg, #435B4A 0%, #2B3E31 100%);
            color: #FBF9F5;
            border-color: #DFCCA4;
            transform: scale(1.12);
            box-shadow: 0 0 0 6px rgba(179, 109, 130, 0.22), 0 10px 22px -6px rgba(40, 57, 45, 0.44);
        }

        [data-layout-cerita="klasik"] .alur-kartu.is-aktif-alur {
            border-color: transparent;
            box-shadow: none;
            transform: translate3d(0, -3px, 0);
        }

        [data-layout-cerita="klasik"] .alur-kartu.is-aktif-alur .kartu-3d {
            box-shadow: 0 26px 52px -16px rgba(32, 48, 37, 0.36), 0 0 0 1px rgba(223, 204, 164, 0.65);
        }

        [data-layout-cerita="klasik"] .alur-akhir.is-terlewati {
            transform: scale(1.1);
            box-shadow: 0 0 0 8px rgba(179, 109, 130, 0.24), 0 12px 24px -6px rgba(40, 57, 45, 0.46);
        }

        @media (prefers-reduced-motion: reduce) {
            .tirai-fade-halus.tirai-gulir-atas,
            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka,
            .classic-video-teks,
            .classic-hero-kartu,
            .classic-hero-stagger-1,
            .classic-hero-stagger-2,
            .classic-hero-stagger-3,
            .classic-masuk-1,
            .classic-masuk-2,
            .classic-masuk-3,
            .classic-tombol-kilau::after {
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
    class="bg-[#EAE7DF] text-[#28392D] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.classic-floral.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_64px_rgba(40,57,45,0.26)] lg:border-x border-[#C8B07E]/45 bg-[#FBF9F5]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-black/10">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#4E6854] via-[#B36D82] to-[#8A6F99]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#FBF9F5]">
                <div data-latar-zoom class="relative w-full h-full overflow-hidden">
                    <img src="{{ empty($urlFotoLatarCustom) ? $asetClassic['latarHeroPolos'] : $urlFotoLatar }}" alt=""
                        decoding="async" class="w-full h-full object-cover object-center">
                </div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.classic-floral.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="classic-floral"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.classic-floral.partials._hero-dan-pembuka')
                @include('tema.classic-floral.partials._konten-utama')
                @include('tema.classic-floral.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.classic-floral.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

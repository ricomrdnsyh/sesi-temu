@php
    $jalurVideoGoldenWebm = public_path('aset-tema/golden-floral/hero-video.webm');
    $jalurVideoGolden = public_path('aset-tema/golden-floral/hero-video.mp4');
    $asetGolden = [
        'latar' => asset('aset-tema/golden-floral/latar-utama.webp?v=1'),
        'latarHeroPolos' => asset('aset-tema/golden-floral/latar-hero-polos.webp?v=1'),
        'mahkota' => asset('aset-tema/golden-floral/mahkota-golden.webp?v=2'),
        'garland' => asset('aset-tema/golden-floral/garland-golden.webp?v=2'),
        'bingkaiSampul' => asset('aset-tema/golden-floral/bingkai-golden-sampul.webp?v=2'),
        'bingkaiMempelai' => asset('aset-tema/golden-floral/bingkai-golden-mempelai.webp?v=2'),
        'sudut' => asset('aset-tema/golden-floral/bunga-sudut-golden.webp?v=2'),
        'bungaPenutup' => asset('aset-tema/golden-floral/bunga-penutup-golden.webp?v=2'),
        'merak' => asset('aset-tema/golden-floral/merak-golden.webp?v=2'),
        'bungaAksen' => asset('aset-tema/golden-floral/bunga-aksen-golden.webp?v=2'),
        'heroPoster' => asset('aset-tema/golden-floral/hero-poster.webp?v=1'),
        'videoHeroWebm' => file_exists($jalurVideoGoldenWebm)
            ? asset('aset-tema/golden-floral/hero-video.webm?v=1')
            : null,
        'videoHero' => file_exists($jalurVideoGolden)
            ? asset('aset-tema/golden-floral/hero-video.mp4?v=1')
            : null,
    ];

    $dataTema = \App\Support\DataTemaUndangan::siapkan(
        $undangan,
        $modeDemo ?? false,
        $modePratinjau ?? false,
        'eksklusif',
        $asetGolden['latar'],
    );
    extract($dataTema, EXTR_SKIP);
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    <style>
        .golden-serif {
            font-family: 'Playfair Display', Georgia, serif;
        }

        /* Pola Kisi Medali Kuning Emas & Kelopak Halus pada Latar Ivory Cerah */
        .golden-kertas-sunlit {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cg fill='none' stroke='%23CFA23B' stroke-opacity='0.18' stroke-width='0.9'%3E%3Cpath d='M60 10L110 60L60 110L10 60Z'/%3E%3Ccircle cx='60' cy='60' r='16' stroke='%23DFB958' stroke-opacity='0.22'/%3E%3Cpath d='M60 48Q67 56 60 64Q53 56 60 48Z' stroke='%23C7962B' stroke-opacity='0.2'/%3E%3Ccircle cx='60' cy='60' r='2.2' fill='%23CFA23B' fill-opacity='0.28' stroke='none'/%3E%3Ccircle cx='0' cy='0' r='9' stroke-opacity='0.12'/%3E%3Ccircle cx='120' cy='0' r='9' stroke-opacity='0.12'/%3E%3Ccircle cx='0' cy='120' r='9' stroke-opacity='0.12'/%3E%3Ccircle cx='120' cy='120' r='9' stroke-opacity='0.12'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 120px 120px;
            background-repeat: repeat;
        }

        /* Pola Filigree Emboss pada Latar Soft Butter-Yellow Rose */
        .golden-pola-gelap {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cg fill='none' stroke='%23FFFDF6' stroke-opacity='0.34' stroke-width='0.95'%3E%3Cpath d='M60 10L110 60L60 110L10 60Z'/%3E%3Ccircle cx='60' cy='60' r='16' stroke='%23B88B28' stroke-opacity='0.2'/%3E%3Cpath d='M60 49Q66 56 60 63Q54 56 60 49Z' stroke='%23FFFDF6' stroke-opacity='0.36'/%3E%3Ccircle cx='60' cy='60' r='2' fill='%23B88B28' fill-opacity='0.24' stroke='none'/%3E%3Ccircle cx='0' cy='0' r='9' stroke-opacity='0.22'/%3E%3Ccircle cx='120' cy='0' r='9' stroke-opacity='0.22'/%3E%3Ccircle cx='0' cy='120' r='9' stroke-opacity='0.22'/%3E%3Ccircle cx='120' cy='120' r='9' stroke-opacity='0.22'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 120px 120px;
            background-repeat: repeat;
        }

        .golden-tombol-emas {
            background: linear-gradient(135deg, #D9AE47 0%, #C2922B 56%, #A0751A 100%);
            color: #FFFDF6;
            border: 1px solid rgba(255, 248, 224, 0.8);
            box-shadow: 0 12px 26px -12px rgba(146, 106, 22, 0.52);
        }

        .golden-tombol-emas:hover {
            filter: brightness(1.06);
        }

        .golden-tombol-amber {
            background: linear-gradient(135deg, #C7972E 0%, #A97B1D 58%, #886112 100%);
            color: #FFFDF6;
            border: 1px solid rgba(255, 245, 212, 0.72);
            box-shadow: 0 12px 26px -12px rgba(124, 88, 18, 0.48);
        }

        .golden-tombol-amber:hover {
            filter: brightness(1.07);
        }

        .golden-tombol-pearl {
            background: linear-gradient(135deg, #FFFFFF 0%, #FFFDF6 55%, #F6ECCE 100%);
            color: #4E3912;
            border: 1px solid rgba(207, 168, 76, 0.85);
            box-shadow: 0 12px 24px -10px rgba(132, 96, 22, 0.28);
        }

        .golden-tombol-pearl:hover {
            filter: brightness(1.02);
        }

        .golden-tombol-kilau::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 42%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255, 0.54), transparent);
            transform: translate3d(-140%, 0, 0) skewX(-20deg);
            animation: goldenTombolKilau 5.8s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes goldenTombolKilau {
            0%, 30% {
                transform: translate3d(-140%, 0, 0) skewX(-20deg);
            }
            62%, 100% {
                transform: translate3d(260%, 0, 0) skewX(-20deg);
            }
        }

        @keyframes goldenSampulMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 16px, 0) scale(0.985);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        .golden-masuk-1 {
            animation: goldenSampulMasuk 0.72s cubic-bezier(0.22, 1, 0.36, 1) 0.06s both;
        }

        .golden-masuk-2 {
            animation: goldenSampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.18s both;
        }

        .golden-masuk-3 {
            animation: goldenSampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.32s both;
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
            box-shadow: 0 26px 52px -12px rgba(63,53,36, 0.48);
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

        .golden-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        html.desktop-triptych [data-kolom-undangan] .golden-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .golden-hero-layar-penuh {
            height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
            min-height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
        }

        .diorama-kamera-3d.golden-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        .golden-video-teks {
            will-change: opacity, transform;
        }

        .golden-hero-kartu {
            transform: translate3d(0, 34px, 0) scale(0.985);
            transition: transform 0.96s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .golden-hero-kartu.golden-hero-terbuka {
            transform: translate3d(0, 0, 0) scale(1);
        }

        .golden-hero-stagger-1,
        .golden-hero-stagger-2,
        .golden-hero-stagger-3 {
            transform: translate3d(0, 18px, 0);
            transition: transform 0.88s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .golden-hero-stagger-2 {
            transition-delay: 0.12s;
        }

        .golden-hero-stagger-3 {
            transition-delay: 0.22s;
        }

        .golden-hero-terbuka .golden-hero-stagger-1,
        .golden-hero-terbuka .golden-hero-stagger-2,
        .golden-hero-terbuka .golden-hero-stagger-3 {
            transform: translate3d(0, 0, 0);
        }

        [data-layout-cerita="golden"] .alur-titik.is-terlewati {
            background: linear-gradient(180deg, #E2BE5B 0%, #B88B28 100%);
            color: #FFFDF6;
            border-color: #FAF0CE;
            transform: scale(1.12);
            box-shadow: 0 0 0 6px rgba(226, 190, 91, 0.32), 0 10px 22px -6px rgba(154, 114, 24, 0.42);
        }

        [data-layout-cerita="golden"] .alur-kartu.is-aktif-alur {
            border-color: rgba(207, 168, 76, 0.9);
            box-shadow: 0 24px 48px -16px rgba(146, 108, 24, 0.24), 0 0 0 1px rgba(243, 223, 159, 0.85);
            transform: translate3d(0, -3px, 0);
        }

        [data-layout-cerita="golden"] .alur-akhir.is-terlewati {
            transform: scale(1.1);
            box-shadow: 0 0 0 8px rgba(226, 190, 91, 0.32), 0 12px 24px -6px rgba(154, 114, 24, 0.42);
        }

        @media (prefers-reduced-motion: reduce) {
            .tirai-fade-halus.tirai-gulir-atas,
            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka,
            .golden-video-teks,
            .golden-hero-kartu,
            .golden-hero-stagger-1,
            .golden-hero-stagger-2,
            .golden-hero-stagger-3,
            .golden-masuk-1,
            .golden-masuk-2,
            .golden-masuk-3,
            .golden-tombol-kilau::after {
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
    class="bg-[#F6E8BC] text-[#4E3912] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.golden-floral.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_64px_rgba(146,108,24,0.22)] lg:border-x border-[#DFC378]/75 bg-[#FFFDF6]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-black/10">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#C2922B] via-[#E2BE5B] to-[#F5E4AE]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#FFFDF6]">
                <div data-latar-zoom class="relative w-full h-full overflow-hidden">
                    <img src="{{ empty($urlFotoLatarCustom) ? $asetGolden['latarHeroPolos'] : $urlFotoLatar }}" alt=""
                        decoding="async" class="w-full h-full object-cover object-center">
                </div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.golden-floral.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="golden-floral"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.golden-floral.partials._hero-dan-pembuka')
                @include('tema.golden-floral.partials._konten-utama')
                @include('tema.golden-floral.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.golden-floral.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

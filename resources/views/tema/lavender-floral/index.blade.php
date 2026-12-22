@php
    $jalurVideoLavenderWebm = public_path('aset-tema/lavender-floral/hero-video.webm');
    $jalurVideoLavender = public_path('aset-tema/lavender-floral/hero-video.mp4');
    $asetLavender = [
        'latar' => asset('aset-tema/lavender-floral/latar-utama.webp?v=1'),
        'latarHeroPolos' => asset('aset-tema/lavender-floral/latar-hero-polos.webp?v=1'),
        'mahkota' => asset('aset-tema/lavender-floral/mahkota-lavender.webp?v=1'),
        'garland' => asset('aset-tema/lavender-floral/garland-lavender.webp?v=1'),
        'bingkaiSampul' => asset('aset-tema/lavender-floral/bingkai-lavender-sampul.webp?v=1'),
        'bingkaiMempelai' => asset('aset-tema/lavender-floral/bingkai-lavender-mempelai.webp?v=1'),
        'sudut' => asset('aset-tema/lavender-floral/bunga-sudut-lavender.webp?v=1'),
        'bungaPenutup' => asset('aset-tema/lavender-floral/bunga-penutup-lavender.webp?v=1'),
        'airmancur' => asset('aset-tema/lavender-floral/airmancur-lavender.webp?v=1'),
        'bungaAksen' => asset('aset-tema/lavender-floral/bunga-aksen-lavender.webp?v=1'),
        'heroPoster' => asset('aset-tema/lavender-floral/hero-poster.webp?v=1'),
        'videoHeroWebm' => file_exists($jalurVideoLavenderWebm)
            ? asset('aset-tema/lavender-floral/hero-video.webm?v=1')
            : null,
        'videoHero' => file_exists($jalurVideoLavender)
            ? asset('aset-tema/lavender-floral/hero-video.mp4?v=1')
            : null,
    ];

    $dataTema = \App\Support\DataTemaUndangan::siapkan(
        $undangan,
        $modeDemo ?? false,
        $modePratinjau ?? false,
        'eksklusif',
        $asetLavender['latar'],
    );
    extract($dataTema, EXTR_SKIP);
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    <style>
        .lavender-serif {
            font-family: 'Playfair Display', Georgia, serif;
        }

        /* Pola Kisi Medali Putih Gading & Wisteria Halus pada Latar Marmer Cerah */
        .lavender-kertas-ivory {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cg fill='none' stroke='%23C4A56D' stroke-opacity='0.14' stroke-width='0.9'%3E%3Cpath d='M60 10L110 60L60 110L10 60Z'/%3E%3Ccircle cx='60' cy='60' r='16' stroke='%239B6AA8' stroke-opacity='0.14'/%3E%3Cpath d='M60 48Q67 56 60 64Q53 56 60 48Z' stroke='%237C458A' stroke-opacity='0.16'/%3E%3Ccircle cx='60' cy='60' r='2.2' fill='%23C4A56D' fill-opacity='0.26' stroke='none'/%3E%3Ccircle cx='0' cy='0' r='9' stroke-opacity='0.09'/%3E%3Ccircle cx='120' cy='0' r='9' stroke-opacity='0.09'/%3E%3Ccircle cx='0' cy='120' r='9' stroke-opacity='0.09'/%3E%3Ccircle cx='120' cy='120' r='9' stroke-opacity='0.09'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 120px 120px;
            background-repeat: repeat;
        }

        /* Pola Filigree Lilac-Ivory Halus pada Panggung Taman Wisteria */
        .lavender-pola-marmer {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cg fill='none' stroke='%23B89862' stroke-opacity='0.16' stroke-width='0.9'%3E%3Cpath d='M60 10L110 60L60 110L10 60Z'/%3E%3Ccircle cx='60' cy='60' r='16' stroke='%238A4E99' stroke-opacity='0.16'/%3E%3Cpath d='M60 49Q66 56 60 63Q54 56 60 49Z' stroke='%236B397A' stroke-opacity='0.16'/%3E%3Ccircle cx='60' cy='60' r='2' fill='%23C4A56D' fill-opacity='0.28' stroke='none'/%3E%3Ccircle cx='0' cy='0' r='9' stroke-opacity='0.10'/%3E%3Ccircle cx='120' cy='0' r='9' stroke-opacity='0.10'/%3E%3Ccircle cx='0' cy='120' r='9' stroke-opacity='0.10'/%3E%3Ccircle cx='120' cy='120' r='9' stroke-opacity='0.10'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 120px 120px;
            background-repeat: repeat;
        }

        .lavender-tombol-ungu {
            background: linear-gradient(135deg, #9A5DA8 0%, #7E438E 56%, #643074 100%);
            color: #FFFFFF;
            border: 1px solid rgba(238, 220, 244, 0.72);
            box-shadow: 0 12px 24px -12px rgba(100, 48, 116, 0.50);
        }

        .lavender-tombol-ungu:hover {
            filter: brightness(1.06);
        }

        .lavender-tombol-plum {
            background: linear-gradient(135deg, #6E3A7A 0%, #552861 56%, #3E1B49 100%);
            color: #FFFFFF;
            border: 1px solid rgba(235, 218, 190, 0.72);
            box-shadow: 0 12px 24px -12px rgba(62, 27, 73, 0.46);
        }

        .lavender-tombol-plum:hover {
            filter: brightness(1.06);
        }

        .lavender-tombol-kilau::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 42%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.48), transparent);
            transform: translate3d(-140%, 0, 0) skewX(-20deg);
            animation: lavenderTombolKilau 5.8s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes lavenderTombolKilau {
            0%, 30% {
                transform: translate3d(-140%, 0, 0) skewX(-20deg);
            }
            62%, 100% {
                transform: translate3d(260%, 0, 0) skewX(-20deg);
            }
        }

        @keyframes lavenderSampulMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 16px, 0) scale(0.985);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        .lavender-masuk-1 {
            animation: lavenderSampulMasuk 0.72s cubic-bezier(0.22, 1, 0.36, 1) 0.06s both;
        }

        .lavender-masuk-2 {
            animation: lavenderSampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.18s both;
        }

        .lavender-masuk-3 {
            animation: lavenderSampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.32s both;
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
            box-shadow: 0 26px 52px -12px rgba(59, 32, 70, 0.24);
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

        .lavender-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        html.desktop-triptych [data-kolom-undangan] .lavender-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .lavender-hero-layar-penuh {
            height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
            min-height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
        }

        .diorama-kamera-3d.lavender-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        .lavender-video-teks {
            will-change: opacity, transform;
        }

        .lavender-hero-kartu {
            transform: translate3d(0, 34px, 0) scale(0.985);
            transition: transform 0.96s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .lavender-hero-kartu.lavender-hero-terbuka {
            transform: translate3d(0, 0, 0) scale(1);
        }

        .lavender-hero-stagger-1,
        .lavender-hero-stagger-2,
        .lavender-hero-stagger-3 {
            transform: translate3d(0, 18px, 0);
            transition: transform 0.88s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .lavender-hero-stagger-2 {
            transition-delay: 0.12s;
        }

        .lavender-hero-stagger-3 {
            transition-delay: 0.22s;
        }

        .lavender-hero-terbuka .lavender-hero-stagger-1,
        .lavender-hero-terbuka .lavender-hero-stagger-2,
        .lavender-hero-terbuka .lavender-hero-stagger-3 {
            transform: translate3d(0, 0, 0);
        }

        [data-layout-cerita="lavender"] .alur-titik.is-terlewati {
            background: linear-gradient(180deg, #9A5DA8 0%, #753A84 100%);
            color: #FFFFFF;
            border-color: #F3E6C8;
            transform: scale(1.12);
            box-shadow: 0 0 0 6px rgba(138, 78, 153, 0.24), 0 10px 22px -6px rgba(59, 32, 70, 0.24);
        }

        [data-layout-cerita="lavender"] .alur-kartu.is-aktif-alur {
            border-color: rgba(138, 78, 153, 0.65);
            box-shadow: 0 24px 48px -16px rgba(59, 32, 70, 0.18), 0 0 0 1px rgba(210, 184, 135, 0.85);
            transform: translate3d(0, -3px, 0);
        }

        [data-layout-cerita="lavender"] .alur-akhir.is-terlewati {
            transform: scale(1.1);
            box-shadow: 0 0 0 8px rgba(138, 78, 153, 0.24), 0 12px 24px -6px rgba(59, 32, 70, 0.24);
        }

        @media (prefers-reduced-motion: reduce) {
            .tirai-fade-halus.tirai-gulir-atas,
            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka,
            .lavender-video-teks,
            .lavender-hero-kartu,
            .lavender-hero-stagger-1,
            .lavender-hero-stagger-2,
            .lavender-hero-stagger-3,
            .lavender-masuk-1,
            .lavender-masuk-2,
            .lavender-masuk-3,
            .lavender-tombol-kilau::after {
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
    class="bg-[#EFE6F3] text-[#3B2046] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.lavender-floral.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_64px_rgba(59,32,70,0.16)] lg:border-x border-[#D2B887]/65 bg-[#FAF5FC]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-[#3B2046]/10">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#643074] via-[#9A5DA8] to-[#D2B887]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#FAF5FC]">
                <div data-latar-zoom class="relative w-full h-full overflow-hidden">
                    <img src="{{ empty($urlFotoLatarCustom) ? $asetLavender['latarHeroPolos'] : $urlFotoLatar }}" alt=""
                        decoding="async" class="w-full h-full object-cover object-center">
                </div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.lavender-floral.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="lavender-floral"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.lavender-floral.partials._hero-dan-pembuka')
                @include('tema.lavender-floral.partials._konten-utama')
                @include('tema.lavender-floral.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.lavender-floral.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

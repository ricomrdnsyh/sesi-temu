@php
    $jalurVideoBlossomWebm = public_path('aset-tema/blossom-floral/hero-video.webm');
    $jalurVideoBlossom = public_path('aset-tema/blossom-floral/hero-video.mp4');
    $asetBlossom = [
        'latar' => asset('aset-tema/blossom-floral/latar-utama.webp?v=1'),
        'latarHeroPolos' => asset('aset-tema/blossom-floral/latar-hero-polos.webp?v=1'),
        'mahkota' => asset('aset-tema/blossom-floral/mahkota-blossom.webp?v=1'),
        'garland' => asset('aset-tema/blossom-floral/garland-blossom.webp?v=1'),
        'bingkaiSampul' => asset('aset-tema/blossom-floral/bingkai-blossom-sampul.webp?v=1'),
        'bingkaiMempelai' => asset('aset-tema/blossom-floral/bingkai-blossom-mempelai.webp?v=1'),
        'sudut' => asset('aset-tema/blossom-floral/bunga-sudut-blossom.webp?v=1'),
        'bungaPenutup' => asset('aset-tema/blossom-floral/bunga-penutup-blossom.webp?v=1'),
        'airmancur' => asset('aset-tema/blossom-floral/airmancur-blossom.webp?v=1'),
        'bungaAksen' => asset('aset-tema/blossom-floral/bunga-aksen-blossom.webp?v=1'),
        'heroPoster' => asset('aset-tema/blossom-floral/hero-poster.webp?v=1'),
        'videoHeroWebm' => file_exists($jalurVideoBlossomWebm)
            ? asset('aset-tema/blossom-floral/hero-video.webm?v=1')
            : null,
        'videoHero' => file_exists($jalurVideoBlossom)
            ? asset('aset-tema/blossom-floral/hero-video.mp4?v=1')
            : null,
    ];

    $dataTema = \App\Support\DataTemaUndangan::siapkan(
        $undangan,
        $modeDemo ?? false,
        $modePratinjau ?? false,
        'eksklusif',
        $asetBlossom['latar'],
    );
    extract($dataTema, EXTR_SKIP);
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    <style>
        .blossom-serif {
            font-family: 'Playfair Display', Georgia, serif;
        }

        /* Pola Kisi Medali Putih Gading & Sage Halus pada Latar Marmer Cerah */
        .blossom-kertas-ivory {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cg fill='none' stroke='%23C4A56D' stroke-opacity='0.14' stroke-width='0.9'%3E%3Cpath d='M60 10L110 60L60 110L10 60Z'/%3E%3Ccircle cx='60' cy='60' r='16' stroke='%23648266' stroke-opacity='0.14'/%3E%3Cpath d='M60 48Q67 56 60 64Q53 56 60 48Z' stroke='%23C97A8F' stroke-opacity='0.16'/%3E%3Ccircle cx='60' cy='60' r='2.2' fill='%23C4A56D' fill-opacity='0.26' stroke='none'/%3E%3Ccircle cx='0' cy='0' r='9' stroke-opacity='0.09'/%3E%3Ccircle cx='120' cy='0' r='9' stroke-opacity='0.09'/%3E%3Ccircle cx='0' cy='120' r='9' stroke-opacity='0.09'/%3E%3Ccircle cx='120' cy='120' r='9' stroke-opacity='0.09'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 120px 120px;
            background-repeat: repeat;
        }

        /* Pola Filigree Krem-Blush Halus pada Panggung Krem Marmer Hangat */
        .blossom-pola-marmer {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cg fill='none' stroke='%23B89862' stroke-opacity='0.16' stroke-width='0.9'%3E%3Cpath d='M60 10L110 60L60 110L10 60Z'/%3E%3Ccircle cx='60' cy='60' r='16' stroke='%23C97A8F' stroke-opacity='0.16'/%3E%3Cpath d='M60 49Q66 56 60 63Q54 56 60 49Z' stroke='%23648266' stroke-opacity='0.16'/%3E%3Ccircle cx='60' cy='60' r='2' fill='%23C4A56D' fill-opacity='0.28' stroke='none'/%3E%3Ccircle cx='0' cy='0' r='9' stroke-opacity='0.10'/%3E%3Ccircle cx='120' cy='0' r='9' stroke-opacity='0.10'/%3E%3Ccircle cx='0' cy='120' r='9' stroke-opacity='0.10'/%3E%3Ccircle cx='120' cy='120' r='9' stroke-opacity='0.10'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 120px 120px;
            background-repeat: repeat;
        }

        .blossom-tombol-blush {
            background: linear-gradient(135deg, #D28397 0%, #BC6B81 56%, #A5586D 100%);
            color: #FFFFFF;
            border: 1px solid rgba(244, 224, 200, 0.72);
            box-shadow: 0 12px 24px -12px rgba(165, 88, 109, 0.48);
        }

        .blossom-tombol-blush:hover {
            filter: brightness(1.05);
        }

        .blossom-tombol-sage {
            background: linear-gradient(135deg, #749476 0%, #5D7C60 56%, #4B674E 100%);
            color: #FFFFFF;
            border: 1px solid rgba(235, 224, 198, 0.72);
            box-shadow: 0 12px 24px -12px rgba(75, 103, 78, 0.44);
        }

        .blossom-tombol-sage:hover {
            filter: brightness(1.05);
        }

        .blossom-tombol-pearl {
            background: linear-gradient(135deg, #FFFFFF 0%, #FCF9F4 55%, #F5ECE3 100%);
            color: #4A3F38;
            border: 1px solid rgba(206, 180, 134, 0.90);
            box-shadow: 0 10px 22px -10px rgba(74, 63, 56, 0.24);
        }

        .blossom-tombol-pearl:hover {
            filter: brightness(0.99);
        }

        .blossom-tombol-kilau::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 42%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.50), transparent);
            transform: translate3d(-140%, 0, 0) skewX(-20deg);
            animation: blossomTombolKilau 5.8s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes blossomTombolKilau {
            0%, 30% {
                transform: translate3d(-140%, 0, 0) skewX(-20deg);
            }
            62%, 100% {
                transform: translate3d(260%, 0, 0) skewX(-20deg);
            }
        }

        @keyframes blossomSampulMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 16px, 0) scale(0.985);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        .blossom-masuk-1 {
            animation: blossomSampulMasuk 0.72s cubic-bezier(0.22, 1, 0.36, 1) 0.06s both;
        }

        .blossom-masuk-2 {
            animation: blossomSampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.18s both;
        }

        .blossom-masuk-3 {
            animation: blossomSampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.32s both;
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
            box-shadow: 0 26px 52px -12px rgba(74, 63, 56, 0.22);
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

        .blossom-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        html.desktop-triptych [data-kolom-undangan] .blossom-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .blossom-hero-layar-penuh {
            height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
            min-height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
        }

        .diorama-kamera-3d.blossom-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        .blossom-video-teks {
            will-change: opacity, transform;
        }

        .blossom-hero-kartu {
            transform: translate3d(0, 34px, 0) scale(0.985);
            transition: transform 0.96s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .blossom-hero-kartu.blossom-hero-terbuka {
            transform: translate3d(0, 0, 0) scale(1);
        }

        .blossom-hero-stagger-1,
        .blossom-hero-stagger-2,
        .blossom-hero-stagger-3 {
            transform: translate3d(0, 18px, 0);
            transition: transform 0.88s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .blossom-hero-stagger-2 {
            transition-delay: 0.12s;
        }

        .blossom-hero-stagger-3 {
            transition-delay: 0.22s;
        }

        .blossom-hero-terbuka .blossom-hero-stagger-1,
        .blossom-hero-terbuka .blossom-hero-stagger-2,
        .blossom-hero-terbuka .blossom-hero-stagger-3 {
            transform: translate3d(0, 0, 0);
        }

        [data-layout-cerita="blossom"] .alur-titik.is-terlewati {
            background: linear-gradient(180deg, #D28397 0%, #B8687E 100%);
            color: #FFFFFF;
            border-color: #F5E6C8;
            transform: scale(1.12);
            box-shadow: 0 0 0 6px rgba(201, 122, 143, 0.24), 0 10px 22px -6px rgba(74, 63, 56, 0.24);
        }

        [data-layout-cerita="blossom"] .alur-kartu.is-aktif-alur {
            border-color: rgba(201, 122, 143, 0.68);
            box-shadow: 0 24px 48px -16px rgba(74, 63, 56, 0.18), 0 0 0 1px rgba(210, 184, 135, 0.85);
            transform: translate3d(0, -3px, 0);
        }

        [data-layout-cerita="blossom"] .alur-akhir.is-terlewati {
            transform: scale(1.1);
            box-shadow: 0 0 0 8px rgba(201, 122, 143, 0.24), 0 12px 24px -6px rgba(74, 63, 56, 0.24);
        }

        @media (prefers-reduced-motion: reduce) {
            .tirai-fade-halus.tirai-gulir-atas,
            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka,
            .blossom-video-teks,
            .blossom-hero-kartu,
            .blossom-hero-stagger-1,
            .blossom-hero-stagger-2,
            .blossom-hero-stagger-3,
            .blossom-masuk-1,
            .blossom-masuk-2,
            .blossom-masuk-3,
            .blossom-tombol-kilau::after {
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
    class="bg-[#F3ECE4] text-[#4A3F38] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.blossom-floral.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_64px_rgba(74,63,56,0.16)] lg:border-x border-[#D2B887]/65 bg-[#FAF6F0]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-[#4A3F38]/10">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#648266] via-[#C97A8F] to-[#D2B887]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#FAF6F0]">
                <div data-latar-zoom class="relative w-full h-full overflow-hidden">
                    <img src="{{ empty($urlFotoLatarCustom) ? $asetBlossom['latarHeroPolos'] : $urlFotoLatar }}" alt=""
                        decoding="async" class="w-full h-full object-cover object-center">
                </div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.blossom-floral.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="blossom-floral"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.blossom-floral.partials._hero-dan-pembuka')
                @include('tema.blossom-floral.partials._konten-utama')
                @include('tema.blossom-floral.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.blossom-floral.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

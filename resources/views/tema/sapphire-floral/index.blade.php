@php
    $jalurVideoSapphireWebm = public_path('aset-tema/sapphire-floral/hero-video.webm');
    $jalurVideoSapphire = public_path('aset-tema/sapphire-floral/hero-video.mp4');
    $asetSapphire = [
        'latar' => asset('aset-tema/sapphire-floral/latar-utama.webp?v=1'),
        'latarHeroPolos' => asset('aset-tema/sapphire-floral/latar-hero-polos.webp?v=1'),
        'mahkota' => asset('aset-tema/sapphire-floral/mahkota-sapphire.webp?v=3'),
        'garland' => asset('aset-tema/sapphire-floral/garland-sapphire.webp?v=3'),
        'bingkaiSampul' => asset('aset-tema/sapphire-floral/bingkai-sapphire-sampul.webp?v=3'),
        'bingkaiMempelai' => asset('aset-tema/sapphire-floral/bingkai-sapphire-mempelai.webp?v=3'),
        'sudut' => asset('aset-tema/sapphire-floral/bunga-sudut-sapphire.webp?v=3'),
        'bungaPenutup' => asset('aset-tema/sapphire-floral/bunga-penutup-sapphire.webp?v=3'),
        'aksenMawar' => asset('aset-tema/sapphire-floral/mawar-aksen-sapphire.webp?v=3'),
        'heroPoster' => asset('aset-tema/sapphire-floral/hero-poster.webp?v=1'),
        'videoHeroWebm' => file_exists($jalurVideoSapphireWebm)
            ? asset('aset-tema/sapphire-floral/hero-video.webm?v=1')
            : null,
        'videoHero' => file_exists($jalurVideoSapphire)
            ? asset('aset-tema/sapphire-floral/hero-video.mp4?v=1')
            : null,
    ];

    $dataTema = \App\Support\DataTemaUndangan::siapkan(
        $undangan,
        $modeDemo ?? false,
        $modePratinjau ?? false,
        'eksklusif',
        $asetSapphire['latar'],
    );
    extract($dataTema, EXTR_SKIP);
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&display=swap" rel="stylesheet">
    <style>
        .sapphire-serif {
            font-family: 'Playfair Display', Georgia, serif;
        }

        /* Pola Toile de Jouy Berlian Porselen Biru Halus pada Latar Terang */
        .sapphire-kertas-porselen {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cg fill='none' stroke='%234A7199' stroke-opacity='0.14' stroke-width='0.9'%3E%3Cpath d='M60 4L116 60L60 116L4 60Z'/%3E%3Cpath d='M60 22L98 60L60 98L22 60Z' stroke='%237EA3C2' stroke-opacity='0.14'/%3E%3Cpath d='M60 44C64 54 66 56 76 60C66 64 64 66 60 76C56 66 54 64 44 60C54 56 56 54 60 44Z' stroke='%233A6799' stroke-opacity='0.15'/%3E%3Ccircle cx='60' cy='60' r='2' fill='%23C9B282' fill-opacity='0.26' stroke='none'/%3E%3Ccircle cx='0' cy='0' r='8' stroke-opacity='0.1'/%3E%3Ccircle cx='120' cy='0' r='8' stroke-opacity='0.1'/%3E%3Ccircle cx='0' cy='120' r='8' stroke-opacity='0.1'/%3E%3Ccircle cx='120' cy='120' r='8' stroke-opacity='0.1'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 120px 120px;
            background-repeat: repeat;
        }

        /* Pola Filigree Porselen Perak-Gading pada Latar Royal Sapphire Gelap */
        .sapphire-pola-gelap {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cg fill='none' stroke='%23D6E4EF' stroke-opacity='0.10' stroke-width='0.9'%3E%3Cpath d='M60 4L116 60L60 116L4 60Z'/%3E%3Cpath d='M60 24L96 60L60 96L24 60Z' stroke='%23EDE3CC' stroke-opacity='0.09'/%3E%3Cpath d='M60 46C63 55 65 57 74 60C65 63 63 65 60 74C57 65 55 63 46 60C55 57 57 55 60 46Z' stroke='%23B7CFE2' stroke-opacity='0.13'/%3E%3Ccircle cx='60' cy='60' r='1.8' fill='%23EDE3CC' fill-opacity='0.2' stroke='none'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 120px 120px;
            background-repeat: repeat;
        }

        .sapphire-tombol-royal {
            background: linear-gradient(135deg, #2E5278 0%, #1E3752 58%, #132436 100%);
            color: #F6F9FB;
            border: 1px solid rgba(214, 228, 239, 0.54);
            box-shadow: 0 12px 26px -12px rgba(17, 33, 51, 0.56);
        }

        .sapphire-tombol-royal:hover {
            filter: brightness(1.08);
        }

        .sapphire-tombol-pearl {
            background: linear-gradient(135deg, #FFFFFF 0%, #F6F9FB 55%, #E4EEF5 100%);
            color: #1E3752;
            border: 1px solid rgba(183, 207, 226, 0.8);
            box-shadow: 0 12px 24px -10px rgba(17, 33, 51, 0.36);
        }

        .sapphire-tombol-pearl:hover {
            filter: brightness(1.02);
        }

        .sapphire-tombol-kilau::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 42%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.52), transparent);
            transform: translate3d(-140%, 0, 0) skewX(-20deg);
            animation: sapphireTombolKilau 5.8s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes sapphireTombolKilau {
            0%, 30% {
                transform: translate3d(-140%, 0, 0) skewX(-20deg);
            }
            62%, 100% {
                transform: translate3d(260%, 0, 0) skewX(-20deg);
            }
        }

        @keyframes sapphireSampulMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 16px, 0) scale(0.985);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        .sapphire-masuk-1 {
            animation: sapphireSampulMasuk 0.72s cubic-bezier(0.22, 1, 0.36, 1) 0.06s both;
        }

        .sapphire-masuk-2 {
            animation: sapphireSampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.18s both;
        }

        .sapphire-masuk-3 {
            animation: sapphireSampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.32s both;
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
            box-shadow: 0 26px 52px -12px rgba(17, 33, 51, 0.45);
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

        .sapphire-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        html.desktop-triptych [data-kolom-undangan] .sapphire-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .sapphire-hero-layar-penuh {
            height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
            min-height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
        }

        .diorama-kamera-3d.sapphire-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        .sapphire-video-teks {
            will-change: opacity, transform;
        }

        .sapphire-hero-kartu {
            transform: translate3d(0, 34px, 0) scale(0.985);
            transition: transform 0.96s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .sapphire-hero-kartu.sapphire-hero-terbuka {
            transform: translate3d(0, 0, 0) scale(1);
        }

        .sapphire-hero-stagger-1,
        .sapphire-hero-stagger-2,
        .sapphire-hero-stagger-3 {
            transform: translate3d(0, 18px, 0);
            transition: transform 0.88s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .sapphire-hero-stagger-2 {
            transition-delay: 0.12s;
        }

        .sapphire-hero-stagger-3 {
            transition-delay: 0.22s;
        }

        .sapphire-hero-terbuka .sapphire-hero-stagger-1,
        .sapphire-hero-terbuka .sapphire-hero-stagger-2,
        .sapphire-hero-terbuka .sapphire-hero-stagger-3 {
            transform: translate3d(0, 0, 0);
        }

        [data-layout-cerita="sapphire"] .alur-titik.is-terlewati {
            background: linear-gradient(180deg, #2E5278 0%, #162A40 100%);
            color: #F6F9FB;
            border-color: #D6E4EF;
            transform: scale(1.12);
            box-shadow: 0 0 0 6px rgba(58, 103, 153, 0.24), 0 10px 22px -6px rgba(22, 42, 64, 0.45);
        }

        [data-layout-cerita="sapphire"] .alur-kartu.is-aktif-alur {
            border-color: rgba(58, 103, 153, 0.82);
            box-shadow: 0 24px 48px -16px rgba(22, 42, 64, 0.28), 0 0 0 1px rgba(214, 228, 239, 0.72);
            transform: translate3d(0, -3px, 0);
        }

        [data-layout-cerita="sapphire"] .alur-akhir.is-terlewati {
            transform: scale(1.1);
            box-shadow: 0 0 0 8px rgba(58, 103, 153, 0.24), 0 12px 24px -6px rgba(22, 42, 64, 0.48);
        }

        @media (prefers-reduced-motion: reduce) {
            .tirai-fade-halus.tirai-gulir-atas,
            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka,
            .sapphire-video-teks,
            .sapphire-hero-kartu,
            .sapphire-hero-stagger-1,
            .sapphire-hero-stagger-2,
            .sapphire-hero-stagger-3,
            .sapphire-masuk-1,
            .sapphire-masuk-2,
            .sapphire-masuk-3,
            .sapphire-tombol-kilau::after {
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
    class="bg-[#E5EEF4] text-[#1E3752] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.sapphire-floral.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_64px_rgba(30,55,82,0.24)] lg:border-x border-[#B7CFE2]/55 bg-[#F6F9FB]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-black/10">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#1E3752] via-[#3A6799] to-[#D5C39C]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#F6F9FB]">
                <div data-latar-zoom class="relative w-full h-full overflow-hidden">
                    <img src="{{ empty($urlFotoLatarCustom) ? $asetSapphire['latarHeroPolos'] : $urlFotoLatar }}" alt=""
                        decoding="async" class="w-full h-full object-cover object-center">
                </div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.sapphire-floral.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="sapphire-floral"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.sapphire-floral.partials._hero-dan-pembuka')
                @include('tema.sapphire-floral.partials._konten-utama')
                @include('tema.sapphire-floral.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.sapphire-floral.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

@php
    $jalurVideoAzureWebm = public_path('aset-tema/azure-floral/hero-video.webm');
    $jalurVideoAzure = public_path('aset-tema/azure-floral/hero-video.mp4');
    $asetAzure = [
        'latar' => asset('aset-tema/azure-floral/latar-utama.webp?v=1'),
        'latarHeroPolos' => asset('aset-tema/azure-floral/latar-hero-polos.webp?v=1'),
        'mahkota' => asset('aset-tema/azure-floral/mahkota-azure.webp?v=1'),
        'garland' => asset('aset-tema/azure-floral/garland-azure.webp?v=1'),
        'bingkaiSampul' => asset('aset-tema/azure-floral/bingkai-azure-sampul.webp?v=1'),
        'bingkaiMempelai' => asset('aset-tema/azure-floral/bingkai-azure-mempelai.webp?v=1'),
        'sudut' => asset('aset-tema/azure-floral/bunga-sudut-azure.webp?v=1'),
        'bungaPenutup' => asset('aset-tema/azure-floral/bunga-penutup-azure.webp?v=1'),
        'merak' => asset('aset-tema/azure-floral/merak-azure.webp?v=1'),
        'heroPoster' => asset('aset-tema/azure-floral/hero-poster.webp?v=1'),
        'videoHeroWebm' => file_exists($jalurVideoAzureWebm)
            ? asset('aset-tema/azure-floral/hero-video.webm?v=1')
            : null,
        'videoHero' => file_exists($jalurVideoAzure)
            ? asset('aset-tema/azure-floral/hero-video.mp4?v=1')
            : null,
    ];

    $dataTema = \App\Support\DataTemaUndangan::siapkan(
        $undangan,
        $modeDemo ?? false,
        $modePratinjau ?? false,
        'eksklusif',
        $asetAzure['latar'],
    );
    extract($dataTema, EXTR_SKIP);
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Infant:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&display=swap" rel="stylesheet">
    <style>
        .azure-serif {
            font-family: 'Cormorant Infant', Georgia, serif;
        }

        /* Pola Kisi Gotik Quatrefoil & Kelopak Hydrangea Halus pada Latar Porselen Embun */
        .azure-kertas-embun {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cg fill='none' stroke='%237A6BA8' stroke-opacity='0.14' stroke-width='0.9'%3E%3Cpath d='M60 8Q76 44 112 60Q76 76 60 112Q44 76 8 60Q44 44 60 8Z'/%3E%3Ccircle cx='60' cy='46' r='10' stroke='%23B0A4D4' stroke-opacity='0.16'/%3E%3Ccircle cx='60' cy='74' r='10' stroke='%23B0A4D4' stroke-opacity='0.16'/%3E%3Ccircle cx='46' cy='60' r='10' stroke='%23B0A4D4' stroke-opacity='0.16'/%3E%3Ccircle cx='74' cy='60' r='10' stroke='%23B0A4D4' stroke-opacity='0.16'/%3E%3Ccircle cx='60' cy='60' r='2.2' fill='%23C98CA8' fill-opacity='0.22' stroke='none'/%3E%3Cpath d='M0 0L12 12M120 0L108 12M0 120L12 108M120 120L108 108' stroke='%239486C2' stroke-opacity='0.12'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 120px 120px;
            background-repeat: repeat;
        }

        /* Pola Filigree Perak-Periwinkle pada Latar Twilight Sapphire Gelap */
        .azure-pola-gelap {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cg fill='none' stroke='%23D6CFE8' stroke-opacity='0.11' stroke-width='0.9'%3E%3Cpath d='M60 8Q76 44 112 60Q76 76 60 112Q44 76 8 60Q44 44 60 8Z'/%3E%3Ccircle cx='60' cy='48' r='9' stroke='%23E6B8CE' stroke-opacity='0.11'/%3E%3Ccircle cx='60' cy='72' r='9' stroke='%23E6B8CE' stroke-opacity='0.11'/%3E%3Ccircle cx='48' cy='60' r='9' stroke='%23E6B8CE' stroke-opacity='0.11'/%3E%3Ccircle cx='72' cy='60' r='9' stroke='%23E6B8CE' stroke-opacity='0.11'/%3E%3Ccircle cx='60' cy='60' r='1.8' fill='%23E5DAC0' fill-opacity='0.2' stroke='none'/%3E%3Ccircle cx='0' cy='0' r='10' stroke-opacity='0.08'/%3E%3Ccircle cx='120' cy='0' r='10' stroke-opacity='0.08'/%3E%3Ccircle cx='0' cy='120' r='10' stroke-opacity='0.08'/%3E%3Ccircle cx='120' cy='120' r='10' stroke-opacity='0.08'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 120px 120px;
            background-repeat: repeat;
        }

        .azure-tombol-sapphire {
            background: linear-gradient(135deg, #5C5192 0%, #3E376B 58%, #2A244A 100%);
            color: #F8F6FB;
            border: 1px solid rgba(214, 207, 232, 0.52);
            box-shadow: 0 12px 26px -12px rgba(35, 30, 62, 0.56);
        }

        .azure-tombol-sapphire:hover {
            filter: brightness(1.08);
        }

        .azure-tombol-pearl {
            background: linear-gradient(135deg, #FFFFFF 0%, #F8F6FB 55%, #ECE7F6 100%);
            color: #352F5C;
            border: 1px solid rgba(196, 188, 222, 0.78);
            box-shadow: 0 12px 24px -10px rgba(30, 25, 54, 0.36);
        }

        .azure-tombol-pearl:hover {
            filter: brightness(1.02);
        }

        .azure-tombol-kilau::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 42%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.52), transparent);
            transform: translate3d(-140%, 0, 0) skewX(-20deg);
            animation: azureTombolKilau 5.8s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes azureTombolKilau {
            0%, 30% {
                transform: translate3d(-140%, 0, 0) skewX(-20deg);
            }
            62%, 100% {
                transform: translate3d(260%, 0, 0) skewX(-20deg);
            }
        }

        @keyframes azureSampulMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 16px, 0) scale(0.985);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        .azure-masuk-1 {
            animation: azureSampulMasuk 0.72s cubic-bezier(0.22, 1, 0.36, 1) 0.06s both;
        }

        .azure-masuk-2 {
            animation: azureSampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.18s both;
        }

        .azure-masuk-3 {
            animation: azureSampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.32s both;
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
            box-shadow: 0 26px 52px -12px rgba(35, 30, 62, 0.45);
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

        .azure-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        html.desktop-triptych [data-kolom-undangan] .azure-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .azure-hero-layar-penuh {
            height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
            min-height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
        }

        .diorama-kamera-3d.azure-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        .azure-video-teks {
            will-change: opacity, transform;
        }

        .azure-hero-kartu {
            transform: translate3d(0, 34px, 0) scale(0.985);
            transition: transform 0.96s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .azure-hero-kartu.azure-hero-terbuka {
            transform: translate3d(0, 0, 0) scale(1);
        }

        .azure-hero-stagger-1,
        .azure-hero-stagger-2,
        .azure-hero-stagger-3 {
            transform: translate3d(0, 18px, 0);
            transition: transform 0.88s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .azure-hero-stagger-2 {
            transition-delay: 0.12s;
        }

        .azure-hero-stagger-3 {
            transition-delay: 0.22s;
        }

        .azure-hero-terbuka .azure-hero-stagger-1,
        .azure-hero-terbuka .azure-hero-stagger-2,
        .azure-hero-terbuka .azure-hero-stagger-3 {
            transform: translate3d(0, 0, 0);
        }

        [data-layout-cerita="azure"] .alur-titik.is-terlewati {
            background: linear-gradient(180deg, #5A5090 0%, #302A54 100%);
            color: #F8F6FB;
            border-color: #D8D1EC;
            transform: scale(1.12);
            box-shadow: 0 0 0 6px rgba(107, 94, 153, 0.24), 0 10px 22px -6px rgba(46, 40, 78, 0.45);
        }

        [data-layout-cerita="azure"] .alur-kartu.is-aktif-alur {
            border-color: rgba(107, 94, 153, 0.82);
            box-shadow: 0 24px 48px -16px rgba(46, 40, 78, 0.26), 0 0 0 1px rgba(196, 188, 222, 0.72);
            transform: translate3d(0, -3px, 0);
        }

        [data-layout-cerita="azure"] .alur-akhir.is-terlewati {
            transform: scale(1.1);
            box-shadow: 0 0 0 8px rgba(107, 94, 153, 0.24), 0 12px 24px -6px rgba(46, 40, 78, 0.48);
        }

        @media (prefers-reduced-motion: reduce) {
            .tirai-fade-halus.tirai-gulir-atas,
            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka,
            .azure-video-teks,
            .azure-hero-kartu,
            .azure-hero-stagger-1,
            .azure-hero-stagger-2,
            .azure-hero-stagger-3,
            .azure-masuk-1,
            .azure-masuk-2,
            .azure-masuk-3,
            .azure-tombol-kilau::after {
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
    class="bg-[#EEE9F6] text-[#352F5C] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.azure-floral.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_64px_rgba(52,46,87,0.24)] lg:border-x border-[#CBC3E4]/55 bg-[#F8F6FB]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-black/10">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#3C3568] via-[#8577B5] to-[#E8B8CF]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#F8F6FB]">
                <div data-latar-zoom class="relative w-full h-full overflow-hidden">
                    <img src="{{ empty($urlFotoLatarCustom) ? $asetAzure['latarHeroPolos'] : $urlFotoLatar }}" alt=""
                        decoding="async" class="w-full h-full object-cover object-center">
                </div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.azure-floral.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="azure-floral"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.azure-floral.partials._hero-dan-pembuka')
                @include('tema.azure-floral.partials._konten-utama')
                @include('tema.azure-floral.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.azure-floral.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

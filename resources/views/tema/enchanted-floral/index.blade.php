@php
    $jalurVideoEnchantedWebm = public_path('aset-tema/enchanted-floral/enchanted-floral-motion-hero.webm');
    $jalurVideoEnchanted = public_path('aset-tema/enchanted-floral/enchanted-floral-motion-hero.mp4');
    $asetEnchanted = [
        'latar' => asset('aset-tema/enchanted-floral/latar-utama.webp?v=1'),
        'sudut' => asset('aset-tema/enchanted-floral/ornamen-sudut.webp?v=1'),
        'bingkaiMempelai' => asset('aset-tema/enchanted-floral/bingkai-enchanted-mempelai.webp?v=1'),
        'bungaPenutup' => asset('aset-tema/enchanted-floral/bunga-depan-penutup.webp?v=1'),
        'garland' => asset('aset-tema/enchanted-floral/garland-enchanted.webp?v=1'),
        'kanopi' => asset('aset-tema/enchanted-floral/daun-kanopi.webp?v=1'),
        'mahkota' => asset('aset-tema/enchanted-floral/mahkota-enchanted.webp?v=2'),
        'heroPoster' => asset('aset-tema/enchanted-floral/hero-poster.webp?v=1'),
        'latarHeroPolos' => asset('aset-tema/enchanted-floral/latar-hero-polos.webp?v=1'),
        'videoHeroWebm' => file_exists($jalurVideoEnchantedWebm)
            ? asset('aset-tema/enchanted-floral/enchanted-floral-motion-hero.webm?v=1')
            : null,
        'videoHero' => file_exists($jalurVideoEnchanted)
            ? asset('aset-tema/enchanted-floral/enchanted-floral-motion-hero.mp4?v=1')
            : null,
    ];

    $dataTema = \App\Support\DataTemaUndangan::siapkan(
        $undangan,
        $modeDemo ?? false,
        $modePratinjau ?? false,
        'eksklusif',
        $asetEnchanted['latar'],
    );
    extract($dataTema, EXTR_SKIP);
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&display=swap" rel="stylesheet">
    <style>
        .enchanted-serif {
            font-family: 'Cormorant Garamond', Georgia, serif;
        }

        .enchanted-kertas-embun {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='112' height='112' viewBox='0 0 112 112'%3E%3Cg fill='none' stroke='%236B9489' stroke-opacity='0.17' stroke-width='0.9'%3E%3Cpath d='M0 56Q28 18 56 56Q84 94 112 56'/%3E%3Cpath d='M0 56Q28 94 56 56Q84 18 112 56'/%3E%3Cpath d='M56 0Q18 28 56 56Q94 84 56 112' stroke='%23BFA97E' stroke-opacity='0.14'/%3E%3Cpath d='M56 0Q94 28 56 56Q18 84 56 112' stroke='%23BFA97E' stroke-opacity='0.14'/%3E%3C/g%3E%3Cg fill='none' stroke='%23C95A82' stroke-opacity='0.14' stroke-width='0.8'%3E%3Cpath d='M56 46L61 56L56 66L51 56Z'/%3E%3Cpath d='M46 56L56 51L66 56L56 61Z'/%3E%3Ccircle cx='56' cy='56' r='1.9' fill='%23BFA97E' fill-opacity='0.22' stroke='none'/%3E%3Ccircle cx='28' cy='28' r='1.5' fill='%236B9489' fill-opacity='0.17' stroke='none'/%3E%3Ccircle cx='84' cy='28' r='1.5' fill='%236B9489' fill-opacity='0.17' stroke='none'/%3E%3Ccircle cx='28' cy='84' r='1.5' fill='%236B9489' fill-opacity='0.17' stroke='none'/%3E%3Ccircle cx='84' cy='84' r='1.5' fill='%236B9489' fill-opacity='0.17' stroke='none'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 112px 112px;
            background-repeat: repeat;
        }

        .enchanted-pola-gelap {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='112' height='112' viewBox='0 0 112 112'%3E%3Cg fill='none' stroke='%23E7DBBC' stroke-opacity='0.11' stroke-width='0.9'%3E%3Cpath d='M0 56Q28 18 56 56Q84 94 112 56'/%3E%3Cpath d='M0 56Q28 94 56 56Q84 18 112 56'/%3E%3Cpath d='M56 0Q18 28 56 56Q94 84 56 112' stroke-opacity='0.08'/%3E%3Cpath d='M56 0Q94 28 56 56Q18 84 56 112' stroke-opacity='0.08'/%3E%3Cpath d='M56 47L60 56L56 65L52 56Z' stroke='%23F2A6C0' stroke-opacity='0.14'/%3E%3Ccircle cx='56' cy='56' r='1.7' fill='%23E7DBBC' fill-opacity='0.17' stroke='none'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 112px 112px;
            background-repeat: repeat;
        }

        .enchanted-tombol-jade {
            background: linear-gradient(135deg, #2B5751 0%, #1F413D 58%, #16302D 100%);
            color: #F5FAF7;
            border: 1px solid rgba(223, 204, 164, 0.45);
            box-shadow: 0 12px 26px -12px rgba(22, 48, 45, 0.52);
        }

        .enchanted-tombol-jade:hover {
            filter: brightness(1.06);
        }

        .enchanted-tombol-hibiscus {
            background: linear-gradient(135deg, #D2658C 0%, #B74B72 58%, #98395C 100%);
            color: #FFF8FA;
            border: 1px solid rgba(248, 218, 229, 0.5);
            box-shadow: 0 12px 26px -12px rgba(152, 57, 92, 0.46);
        }

        .enchanted-tombol-hibiscus:hover {
            filter: brightness(1.06);
        }

        .enchanted-tombol-ivory {
            background: linear-gradient(135deg, #FFFFFF 0%, #F5FAF7 55%, #E7F1EC 100%);
            color: #1B3733;
            border: 1px solid rgba(198, 179, 137, 0.65);
            box-shadow: 0 12px 24px -10px rgba(20, 44, 40, 0.28);
        }

        .enchanted-tombol-ivory:hover {
            filter: brightness(1.02);
        }

        .enchanted-tombol-kilau::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 42%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.44), transparent);
            transform: translate3d(-140%, 0, 0) skewX(-20deg);
            animation: enchantedTombolKilau 5.8s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes enchantedTombolKilau {
            0%, 30% {
                transform: translate3d(-140%, 0, 0) skewX(-20deg);
            }
            62%, 100% {
                transform: translate3d(260%, 0, 0) skewX(-20deg);
            }
        }

        @keyframes enchantedSampulMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 16px, 0) scale(0.985);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        .enchanted-masuk-1 {
            animation: enchantedSampulMasuk 0.72s cubic-bezier(0.22, 1, 0.36, 1) 0.06s both;
        }

        .enchanted-masuk-2 {
            animation: enchantedSampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.18s both;
        }

        .enchanted-masuk-3 {
            animation: enchantedSampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.32s both;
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
            box-shadow: 0 26px 52px -12px rgba(20, 44, 40, 0.36);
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

        .enchanted-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        html.desktop-triptych [data-kolom-undangan] .enchanted-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .enchanted-hero-layar-penuh {
            height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
            min-height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
        }

        .diorama-kamera-3d.enchanted-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        .enchanted-video-teks {
            will-change: opacity, transform;
        }

        .enchanted-hero-kartu {
            transform: translate3d(0, 34px, 0) scale(0.985);
            transition: transform 0.96s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .enchanted-hero-kartu.enchanted-hero-terbuka {
            transform: translate3d(0, 0, 0) scale(1);
        }

        .enchanted-hero-stagger-1,
        .enchanted-hero-stagger-2,
        .enchanted-hero-stagger-3 {
            transform: translate3d(0, 18px, 0);
            transition: transform 0.88s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .enchanted-hero-stagger-2 {
            transition-delay: 0.12s;
        }

        .enchanted-hero-stagger-3 {
            transition-delay: 0.22s;
        }

        .enchanted-hero-terbuka .enchanted-hero-stagger-1,
        .enchanted-hero-terbuka .enchanted-hero-stagger-2,
        .enchanted-hero-terbuka .enchanted-hero-stagger-3 {
            transform: translate3d(0, 0, 0);
        }

        [data-layout-cerita="enchanted"] .alur-titik.is-terlewati {
            background: linear-gradient(180deg, #2B5751 0%, #173430 100%);
            color: #F5FAF7;
            border-color: #DFCCA4;
            transform: scale(1.12);
            box-shadow: 0 0 0 6px rgba(201, 90, 130, 0.22), 0 10px 22px -6px rgba(20, 45, 42, 0.45);
        }

        [data-layout-cerita="enchanted"] .alur-kartu.is-aktif-alur {
            border-color: rgba(201, 90, 130, 0.72);
            box-shadow: 0 24px 48px -16px rgba(20, 45, 42, 0.28), 0 0 0 1px rgba(223, 204, 164, 0.55);
            transform: translate3d(0, -3px, 0);
        }

        [data-layout-cerita="enchanted"] .alur-akhir.is-terlewati {
            transform: scale(1.1);
            box-shadow: 0 0 0 8px rgba(201, 90, 130, 0.24), 0 12px 24px -6px rgba(20, 45, 42, 0.48);
        }

        @media (prefers-reduced-motion: reduce) {
            .tirai-fade-halus.tirai-gulir-atas,
            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka,
            .enchanted-video-teks,
            .enchanted-hero-kartu,
            .enchanted-hero-stagger-1,
            .enchanted-hero-stagger-2,
            .enchanted-hero-stagger-3,
            .enchanted-masuk-1,
            .enchanted-masuk-2,
            .enchanted-masuk-3,
            .enchanted-tombol-kilau::after {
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
    class="bg-[#E1ECE7] text-[#1B3733] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.enchanted-floral.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_64px_rgba(24,52,48,0.24)] lg:border-x border-[#C6B389]/45 bg-[#F5FAF7]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-black/10">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#2A5751] via-[#C95A82] to-[#7398C4]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#F5FAF7]">
                <div data-latar-zoom class="relative w-full h-full overflow-hidden">
                    <img src="{{ empty($urlFotoLatarCustom) ? $asetEnchanted['latarHeroPolos'] : $urlFotoLatar }}" alt=""
                        decoding="async" class="w-full h-full object-cover object-center">
                </div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.enchanted-floral.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="enchanted-floral"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.enchanted-floral.partials._hero-dan-pembuka')
                @include('tema.enchanted-floral.partials._konten-utama')
                @include('tema.enchanted-floral.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.enchanted-floral.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

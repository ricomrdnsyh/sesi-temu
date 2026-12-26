@php
    $asetNila = [
        'latarNila' => asset('aset-tema/jawa-nila/latar-nila.webp?v=1'),
        'gebyokNila' => asset('aset-tema/jawa-nila/gebyok-nila.webp?v=1'),
        'heroPoster' => asset('aset-tema/jawa-nila/hero-poster.webp?v=3'),
        'heroAkhirHd' => asset('aset-tema/jawa-nila/hero-akhir-hd.webp?v=1'),
        'gunungan' => asset('aset-tema/jawa-nila/gunungan-nila.webp?v=1'),
        'bungaSudut' => asset('aset-tema/jawa-nila/bunga-sudut-nila.webp?v=1'),
        'ukiranPembatas' => asset('aset-tema/jawa-nila/ukiran-nila-pembatas.webp?v=1'),
        'sudutEmas' => asset('aset-tema/jawa-nila/sudut-ukiran-nila.webp?v=1'),
        'lisNila' => asset('aset-tema/jawa-nila/lis-nila.webp?v=1'),
        'batikLatar' => asset('aset-tema/jawa-nila/batik-nila-bg.webp?v=1'),
        'batikTerang' => asset('aset-tema/jawa-nila/batik-nila-terang.webp?v=1'),
        'mahkotaGebyok' => asset('aset-tema/jawa-nila/mahkota-gebyok-nila.webp?v=1'),
        'anggrekBawah' => asset('aset-tema/jawa-nila/anggrek-bawah-nila.webp?v=2'),
        'jogloToile' => asset('aset-tema/jawa-nila/joglo-toile-nila.webp?v=1'),
        'videoHeroWebm' => file_exists(public_path('aset-tema/jawa-nila/jawa-nila-motion-hero.webm'))
            ? asset('aset-tema/jawa-nila/jawa-nila-motion-hero.webm?v=2')
            : null,
        'videoHeroMp4' => file_exists(public_path('aset-tema/jawa-nila/jawa-nila-motion-hero.mp4'))
            ? asset('aset-tema/jawa-nila/jawa-nila-motion-hero.mp4?v=3')
            : null,
    ];

    extract(
        \App\Support\DataTemaUndangan::siapkan(
            $undangan,
            (bool) ($modeDemo ?? false),
            (bool) ($modePratinjau ?? false),
            'eksklusif',
            $asetNila['latarNila'],
        ),
    );
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <style>
        .nila-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        .nila-hero-layar-penuh.dengan-bar-demo {
            height: calc(100svh - 3.5rem);
            height: calc(100dvh - 3.5rem);
        }

        html.desktop-triptych [data-kolom-undangan] .nila-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .nila-hero-layar-penuh {
            height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
            min-height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
        }

        .nila-kawung-pola {
            background-image: url('{{ $asetNila['batikLatar'] }}');
            background-size: 240px auto;
            background-repeat: repeat;
        }

        .nila-kawung-terang {
            background-image: url('{{ $asetNila['batikTerang'] }}');
            background-size: 240px auto;
            background-repeat: repeat;
        }

        .tirai-fade-halus.tirai-gulir-atas {
            opacity: 1;
            transform: translate3d(0, 0, 0);
            visibility: visible;
            transition:
                transform 2.2s cubic-bezier(0.42, 0, 0.22, 1),
                visibility 0s linear 0s;
            will-change: transform;
            backface-visibility: hidden;
        }

        .tirai-fade-halus.tirai-gulir-atas>div {
            box-shadow: 0 28px 56px -10px rgba(19, 33, 51, 0.68);
        }

        .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka {
            opacity: 1;
            transform: translate3d(0, -105%, 0);
            visibility: hidden;
            transition:
                transform 2.2s cubic-bezier(0.42, 0, 0.22, 1),
                visibility 0s linear 2.24s;
        }

        .tirai-fade-halus.tirai-terbuka *,
        .tirai-fade-halus.tirai-terbuka *::before,
        .tirai-fade-halus.tirai-terbuka *::after {
            animation-play-state: paused !important;
        }

        @keyframes nilaSampulMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 16px, 0) scale(0.98);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes nilaTombolKilau {

            0%,
            25% {
                transform: translate3d(-140%, 0, 0) skewX(-20deg);
            }

            60%,
            100% {
                transform: translate3d(260%, 0, 0) skewX(-20deg);
            }
        }

        .nila-masuk-1 {
            animation: nilaSampulMasuk 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.08s both;
        }

        .nila-masuk-2 {
            animation: nilaSampulMasuk 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.22s both;
        }

        .nila-masuk-3 {
            animation: nilaSampulMasuk 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.38s both;
        }

        @keyframes nilaPendarPorselen {

            0%,
            100% {
                opacity: 0.72;
                transform: scale(0.98);
            }

            50% {
                opacity: 1;
                transform: scale(1.03);
            }
        }

        .nila-pendar-porselen {
            animation: nilaPendarPorselen 7.2s ease-in-out infinite;
            will-change: opacity, transform;
        }

        @keyframes nilaAnggrekAyun {

            0%,
            100% {
                transform: translate3d(0, 0, 0) rotate(-0.5deg) scale(1);
            }

            50% {
                transform: translate3d(0, -2px, 0) rotate(0.5deg) scale(1.012);
            }
        }

        .nila-anggrek-ayun {
            transform-origin: center bottom;
            animation: nilaAnggrekAyun 7.6s ease-in-out infinite;
            will-change: transform;
        }

        @media (prefers-reduced-motion: reduce) {
            .nila-anggrek-ayun {
                animation: none !important;
            }
        }

        .nila-tombol-kilau::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 42%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.45), transparent);
            pointer-events: none;
            animation: nilaTombolKilau 4.6s ease-in-out infinite;
        }

        .nila-tombol-utama {
            background: linear-gradient(135deg, #2D4766 0%, #1D2F47 56%, #142236 100%);
            color: #F6F9FC;
            border: 1px solid rgba(217, 167, 174, 0.72);
            box-shadow: 0 12px 24px -8px rgba(19, 33, 51, 0.52);
        }

        .nila-tombol-utama:hover {
            filter: brightness(1.08);
        }

        .nila-tombol-porselen {
            background: linear-gradient(135deg, #FFFFFF 0%, #EAF2F8 52%, #DCE7F2 100%);
            color: #1D2F47;
            border: 1px solid rgba(217, 167, 174, 0.85);
            box-shadow: 0 12px 26px -8px rgba(13, 24, 38, 0.52);
        }

        .nila-tombol-porselen:hover {
            filter: brightness(1.03);
        }

        .diorama-kamera-3d.nila-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        main[data-panggung-3d]>section:not([data-diorama-3d]):not([data-layout-cerita]) {
            contain: layout style;
        }

        [data-layout-cerita="nila"] .alur-titik.is-terlewati {
            background: linear-gradient(180deg, #2D4766 0%, #142236 100%);
            color: #F6F9FC;
            border-color: #D9A7AE;
            transform: scale(1.12);
            box-shadow: 0 0 0 6px rgba(217, 167, 174, 0.28), 0 10px 22px -6px rgba(20, 34, 54, 0.45);
        }

        [data-layout-cerita="nila"] .alur-kartu.is-aktif-alur {
            border-color: rgba(217, 167, 174, 0.92);
            box-shadow: 0 24px 48px -16px rgba(20, 34, 54, 0.28), 0 0 0 1px rgba(217, 167, 174, 0.55);
            transform: translate3d(0, -3px, 0);
        }

        [data-layout-cerita="nila"] .alur-akhir.is-terlewati {
            transform: scale(1.1);
            box-shadow: 0 0 0 8px rgba(217, 167, 174, 0.28), 0 12px 24px -6px rgba(20, 34, 54, 0.45);
        }

        @media (prefers-reduced-motion: reduce) {

            .tirai-fade-halus.tirai-gulir-atas,
            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka {
                transition: none !important;
                transform: none !important;
            }

            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka {
                opacity: 0;
            }

            .nila-masuk-1,
            .nila-masuk-2,
            .nila-masuk-3,
            .nila-pendar-porselen,
            .nila-tombol-kilau::after {
                animation: none !important;
                opacity: 1;
            }
        }
    </style>
</head>

<body x-data="temaUndangan()" :class="undanganTerbuka ? 'overflow-x-hidden' : 'overflow-hidden h-screen'"
    class="bg-[#152438] text-[#1D2F47] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.jawa-nila.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_70px_rgba(13,24,38,0.55)] lg:border-x border-[#8DA2BC]/40 bg-[#EAF1F7]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-[#1D2F47]/20">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#2A415E] via-[#8DA2BC] to-[#D9A7AE]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#EAF1F7]">
                <div data-latar-zoom class="relative w-full h-full overflow-hidden">
                    <img src="{{ $urlFotoLatar }}" alt="" decoding="async"
                        class="w-full h-full object-cover object-center">
                </div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.jawa-nila.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="jawa"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.jawa-nila.partials._hero-diorama')
                @include('tema.jawa-nila.partials._konten-utama')
                @include('tema.jawa-nila.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.jawa-nila.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

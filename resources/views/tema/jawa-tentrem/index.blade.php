@php
    $asetTentrem = [
        'latarTentrem' => asset('aset-tema/jawa-tentrem/latar-tentrem.webp?v=1'),
        'heroPoster' => asset('aset-tema/jawa-tentrem/hero-poster.webp?v=1'),
        'heroAkhirHd' => asset('aset-tema/jawa-tentrem/hero-akhir-hd.webp?v=1'),
        'gunungan' => asset('aset-tema/jawa-tentrem/gunungan-tentrem.webp?v=1'),
        'bungaSudut' => asset('aset-tema/jawa-tentrem/bunga-sudut-tentrem.webp?v=1'),
        'bungaBawah' => asset('aset-tema/jawa-tentrem/bunga-bawah-tentrem.webp?v=1'),
        'jogloUkir' => asset('aset-tema/jawa-tentrem/joglo-ukir-tentrem.webp?v=1'),
        'ukiranPembatas' => asset('aset-tema/jawa-tentrem/ukiran-pembatas-tentrem.webp?v=1'),
        'sudutUkiran' => asset('aset-tema/jawa-tentrem/sudut-ukiran-tentrem.webp?v=1'),
        'lisTentrem' => asset('aset-tema/jawa-tentrem/lis-tentrem.webp?v=1'),
        'batikGelap' => asset('aset-tema/jawa-tentrem/batik-tentrem-gelap.webp?v=1'),
        'batikTerang' => asset('aset-tema/jawa-tentrem/batik-tentrem-terang.webp?v=1'),
        'videoHeroWebm' => file_exists(public_path('aset-tema/jawa-tentrem/jawa-tentrem-motion-hero.webm'))
            ? asset('aset-tema/jawa-tentrem/jawa-tentrem-motion-hero.webm?v=1')
            : null,
        'videoHeroMp4' => file_exists(public_path('aset-tema/jawa-tentrem/jawa-tentrem-motion-hero.mp4'))
            ? asset('aset-tema/jawa-tentrem/jawa-tentrem-motion-hero.mp4?v=1')
            : null,
    ];

    extract(
        \App\Support\DataTemaUndangan::siapkan(
            $undangan,
            (bool) ($modeDemo ?? false),
            (bool) ($modePratinjau ?? false),
            'eksklusif',
            $asetTentrem['latarTentrem'],
        ),
    );
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <style>
        .tentrem-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        .tentrem-hero-layar-penuh.dengan-bar-demo {
            height: calc(100svh - 3.5rem);
            height: calc(100dvh - 3.5rem);
        }

        html.desktop-triptych [data-kolom-undangan] .tentrem-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .tentrem-hero-layar-penuh {
            height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
            min-height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
        }

        .tentrem-batik-gelap {
            background-image: url('{{ $asetTentrem['batikGelap'] }}');
            background-size: 240px auto;
            background-repeat: repeat;
        }

        .tentrem-batik-terang {
            background-image: url('{{ $asetTentrem['batikTerang'] }}');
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
            box-shadow: 0 28px 56px -10px rgba(24, 34, 20, 0.72);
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

        @keyframes tentremSampulMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 16px, 0) scale(0.98);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes tentremTombolKilau {

            0%,
            25% {
                transform: translate3d(-140%, 0, 0) skewX(-20deg);
            }

            60%,
            100% {
                transform: translate3d(260%, 0, 0) skewX(-20deg);
            }
        }

        .tentrem-masuk-1 {
            animation: tentremSampulMasuk 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.08s both;
        }

        .tentrem-masuk-2 {
            animation: tentremSampulMasuk 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.22s both;
        }

        .tentrem-masuk-3 {
            animation: tentremSampulMasuk 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.38s both;
        }

        @keyframes tentremPendarBotani {

            0%,
            100% {
                opacity: 0.74;
                transform: scale(0.985);
            }

            50% {
                opacity: 1;
                transform: scale(1.025);
            }
        }

        .tentrem-pendar-botani {
            animation: tentremPendarBotani 7.6s ease-in-out infinite;
            will-change: opacity, transform;
        }

        @keyframes tentremBungaAyun {

            0%,
            100% {
                transform: translate3d(0, 0, 0) rotate(-0.45deg) scale(1);
            }

            50% {
                transform: translate3d(0, -2px, 0) rotate(0.45deg) scale(1.012);
            }
        }

        .tentrem-bunga-ayun {
            transform-origin: center bottom;
            animation: tentremBungaAyun 7.8s ease-in-out infinite;
            will-change: transform;
        }

        .tentrem-tombol-kilau::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 42%;
            background: linear-gradient(90deg, transparent, rgba(255, 248, 236, 0.36), transparent);
            pointer-events: none;
            animation: tentremTombolKilau 4.8s ease-in-out infinite;
        }

        .tentrem-tombol-crimson {
            background: linear-gradient(135deg, #8B2330 0%, #731A24 56%, #561119 100%);
            color: #FAF4E6;
            border: 1px solid rgba(217, 184, 128, 0.72);
            box-shadow: 0 12px 26px -8px rgba(42, 12, 16, 0.56);
        }

        .tentrem-tombol-crimson:hover {
            filter: brightness(1.08);
        }

        .tentrem-tombol-parchment {
            background: linear-gradient(135deg, #FFFDF8 0%, #F7EFE0 52%, #EDE0C8 100%);
            color: #2B3925;
            border: 1px solid rgba(122, 29, 38, 0.65);
            box-shadow: 0 12px 26px -8px rgba(18, 28, 15, 0.48);
        }

        .tentrem-tombol-parchment:hover {
            filter: brightness(1.03);
        }

        .tentrem-tombol-forest {
            background: linear-gradient(135deg, #35472E 0%, #263520 56%, #1B2717 100%);
            color: #FAF4E6;
            border: 1px solid rgba(185, 141, 79, 0.72);
            box-shadow: 0 12px 24px -8px rgba(24, 36, 20, 0.5);
        }

        .tentrem-tombol-forest:hover {
            filter: brightness(1.08);
        }

        .diorama-kamera-3d.tentrem-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        main[data-panggung-3d]>section:not([data-diorama-3d]):not([data-layout-cerita]) {
            contain: layout style;
        }

        /* Animasi interaktif alur scroll Our Love Story Jawa Tentrem */
        .tentrem-alur-titik {
            transition: transform 0.38s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.35s ease, color 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
        }

        .tentrem-alur-titik.is-terlewati {
            background: linear-gradient(145deg, #9B2836 0%, #731A24 55%, #521018 100%);
            color: #FAF4E6;
            border-color: #E6CDA2;
            transform: scale(1.12);
            box-shadow: 0 0 0 5px rgba(122, 29, 38, 0.18), 0 10px 22px -6px rgba(82, 16, 24, 0.55);
        }

        .tentrem-alur-akhir {
            transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.4s ease, border-color 0.4s ease, box-shadow 0.4s ease, color 0.4s ease;
        }

        .tentrem-alur-akhir.is-terlewati {
            background: linear-gradient(145deg, #8B2330 0%, #63151E 100%);
            color: #FAF4E6;
            border-color: #E6CDA2;
            transform: scale(1.08);
            box-shadow: 0 0 0 7px rgba(185, 141, 79, 0.24), 0 14px 28px -8px rgba(82, 16, 24, 0.52);
        }

        .tentrem-alur-kartu {
            transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.45s ease, border-color 0.4s ease;
        }

        .tentrem-alur-kartu.is-aktif-alur {
            transform: translateY(-3px);
            box-shadow: 0 26px 52px -16px rgba(122, 29, 38, 0.34), 0 0 0 2px rgba(185, 141, 79, 0.55);
        }

        @keyframes tentremPenandaDenyut {
            0%, 100% {
                transform: scale(0.92);
                opacity: 0.72;
            }
            50% {
                transform: scale(1.48);
                opacity: 0.18;
            }
        }

        .tentrem-penanda-cincin {
            animation: tentremPenandaDenyut 2.1s ease-in-out infinite;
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

            .tentrem-masuk-1,
            .tentrem-masuk-2,
            .tentrem-masuk-3,
            .tentrem-pendar-botani,
            .tentrem-bunga-ayun,
            .tentrem-tombol-kilau::after {
                animation: none !important;
                opacity: 1;
            }
        }
    </style>
</head>

<body x-data="temaUndangan()" :class="undanganTerbuka ? 'overflow-x-hidden' : 'overflow-hidden h-screen'"
    class="bg-[#1D2919] text-[#283323] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.jawa-tentrem.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_70px_rgba(14,22,12,0.62)] lg:border-x border-[#B98D4F]/35 bg-[#F6EFE1]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-[#283323]/20">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#2E3D28] via-[#B98D4F] to-[#7A1D26]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#F6EFE1]">
                <div data-latar-zoom class="relative w-full h-full overflow-hidden">
                    <img src="{{ $urlFotoLatar }}" alt="" decoding="async"
                        class="w-full h-full object-cover object-center opacity-55">
                </div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.jawa-tentrem.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="jawa"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.jawa-tentrem.partials._hero-diorama')
                @include('tema.jawa-tentrem.partials._konten-utama')
                @include('tema.jawa-tentrem.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.jawa-tentrem.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

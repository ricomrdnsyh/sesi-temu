@php
    $asetBetawi = [
        'latarRumah' => asset('aset-tema/adat-betawi/latar-rumah-kebaya.webp?v=1'),
        'heroPoster' => asset('aset-tema/adat-betawi/hero-poster.webp?v=2'),
        'heroAkhirHd' => asset('aset-tema/adat-betawi/hero-akhir-hd.webp?v=1'),
        'gigiBalang' => asset('aset-tema/adat-betawi/gigi-balang-betawi.webp?v=2'),
        'batikPucuk' => asset('aset-tema/adat-betawi/batik-pucuk-rebung.webp?v=2'),
        'kembangKelapa' => asset('aset-tema/adat-betawi/kembang-kelapa-crest.webp?v=2'),
        'ornamenSudut' => asset('aset-tema/adat-betawi/ornamen-sudut-betawi.webp?v=2'),
        'ukiranPembatas' => asset('aset-tema/adat-betawi/ukiran-betawi-pembatas.webp?v=1'),
        'videoHeroWebm' => file_exists(public_path('aset-tema/adat-betawi/adat-betawi-motion-hero.webm'))
            ? asset('aset-tema/adat-betawi/adat-betawi-motion-hero.webm?v=1')
            : null,
        'videoHeroMp4' => file_exists(public_path('aset-tema/adat-betawi/adat-betawi-motion-hero.mp4'))
            ? asset('aset-tema/adat-betawi/adat-betawi-motion-hero.mp4?v=2')
            : null,
    ];

    extract(
        \App\Support\DataTemaUndangan::siapkan(
            $undangan,
            (bool) ($modeDemo ?? false),
            (bool) ($modePratinjau ?? false),
            'eksklusif',
            $asetBetawi['latarRumah'],
        ),
    );
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <style>
        .betawi-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        .betawi-hero-layar-penuh.dengan-bar-demo {
            height: calc(100svh - 3.5rem);
            height: calc(100dvh - 3.5rem);
        }

        html.desktop-triptych [data-kolom-undangan] .betawi-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .betawi-hero-layar-penuh {
            height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
            min-height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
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
            box-shadow: 0 28px 56px -10px rgba(74, 26, 9, 0.58);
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

        @keyframes betawiSampulMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 16px, 0) scale(0.98);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes betawiTombolKilau {

            0%,
            25% {
                transform: translate3d(-140%, 0, 0) skewX(-20deg);
            }

            60%,
            100% {
                transform: translate3d(260%, 0, 0) skewX(-20deg);
            }
        }

        .betawi-masuk-1 {
            animation: betawiSampulMasuk 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.08s both;
        }

        .betawi-masuk-2 {
            animation: betawiSampulMasuk 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.22s both;
        }

        .betawi-masuk-3 {
            animation: betawiSampulMasuk 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.38s both;
        }

        .betawi-tombol-kilau::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 42%;
            background: linear-gradient(90deg, transparent, rgba(255, 250, 232, 0.55), transparent);
            pointer-events: none;
            animation: betawiTombolKilau 4.6s ease-in-out infinite;
        }

        @keyframes betawiPendarEmas {

            0%,
            100% {
                opacity: 0.78;
                transform: scale(0.98);
            }

            50% {
                opacity: 1;
                transform: scale(1.03);
            }
        }

        .betawi-pendar-emas {
            animation: betawiPendarEmas 7.2s ease-in-out infinite;
            will-change: opacity, transform;
        }

        .betawi-tombol-emas {
            background: linear-gradient(135deg, #F5D984 0%, #DAA638 56%, #BA811E 100%);
            color: #4E1C0A;
            border: 1px solid rgba(255, 248, 224, 0.75);
            box-shadow: 0 10px 24px -8px rgba(118, 45, 18, 0.42);
        }

        .betawi-tombol-emas:hover {
            filter: brightness(1.06);
        }

        .betawi-bingkai-oktagon {
            clip-path: polygon(12% 0%, 88% 0%, 100% 10%, 100% 90%, 88% 100%, 12% 100%, 0% 90%, 0% 10%);
        }

        .diorama-kamera-3d.betawi-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        .betawi-video-teks {
            transition:
                opacity 1.15s cubic-bezier(0.22, 1, 0.36, 1),
                transform 1.15s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }

        main[data-panggung-3d]>section:not([data-diorama-3d]):not([data-layout-cerita]) {
            contain: layout style;
        }

        [data-layout-cerita="betawi"] .alur-titik.is-terlewati {
            background: linear-gradient(180deg, #B54B22 0%, #6E2710 100%);
            color: #FFF6DC;
            border-color: #F5D984;
            transform: scale(1.12);
            box-shadow: 0 0 0 6px rgba(218, 166, 56, 0.28), 0 10px 22px -6px rgba(92, 35, 13, 0.42);
        }

        [data-layout-cerita="betawi"] .alur-kartu.is-aktif-alur {
            border-color: rgba(218, 166, 56, 0.92);
            box-shadow: 0 24px 48px -16px rgba(92, 35, 13, 0.24), 0 0 0 1px rgba(44, 122, 79, 0.45);
            transform: translate3d(0, -3px, 0);
        }

        [data-layout-cerita="betawi"] .alur-akhir.is-terlewati {
            transform: scale(1.1);
            box-shadow: 0 0 0 8px rgba(218, 166, 56, 0.28), 0 12px 24px -6px rgba(92, 35, 13, 0.42);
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

            .betawi-masuk-1,
            .betawi-masuk-2,
            .betawi-masuk-3,
            .betawi-pendar-emas,
            .betawi-tombol-kilau::after {
                animation: none !important;
                opacity: 1;
            }
        }
    </style>
</head>

<body x-data="temaUndangan()" :class="undanganTerbuka ? 'overflow-x-hidden' : 'overflow-hidden h-screen'"
    class="bg-[#5C230D] text-[#4E1C0A] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.adat-betawi.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_70px_rgba(48,16,5,0.52)] lg:border-x border-[#DAA638]/45 bg-[#FCF8EE]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-black/20">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#C94558] via-[#DAA638] to-[#2C7A4F]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#FCF8EE]">
                <div data-latar-zoom class="relative w-full h-full overflow-hidden">
                    <img src="{{ $urlFotoLatar }}" alt="" decoding="async"
                        class="w-full h-full object-cover object-center">
                </div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.adat-betawi.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="jawa"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.adat-betawi.partials._hero-diorama')
                @include('tema.adat-betawi.partials._konten-utama')
                @include('tema.adat-betawi.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.adat-betawi.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

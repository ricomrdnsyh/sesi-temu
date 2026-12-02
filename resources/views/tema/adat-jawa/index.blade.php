@php
    $asetJawa = [
        'latarKeraton' => asset('aset-tema/adat-jawa/latar-keraton.webp?v=2'),
        'heroPoster' => asset('aset-tema/adat-jawa/hero-poster.webp'),
        'latarHutan' => asset('aset-tema/adat-jawa/latar-hutan-jawa.webp'),
        'pendopo' => asset('aset-tema/adat-jawa/pendopo-joglo.webp'),
        'gununganBuka' => asset('aset-tema/adat-jawa/gunungan-pembuka.webp'),
        'bingkaiUkiran' => asset('aset-tema/adat-jawa/bingkai-ukiran.webp'),
        'janur' => asset('aset-tema/adat-jawa/janur-kuning.webp'),
        'sayapWayang' => asset('aset-tema/adat-jawa/sayap-wayang.webp'),
        'bungaDepan' => asset('aset-tema/adat-jawa/bunga-depan.webp'),
        'bungaLili' => asset('aset-tema/adat-jawa/bunga-lili.webp'),
        'kawungAtas' => asset('aset-tema/adat-jawa/motif-kawung-atas.webp'),
        'kawungBawah' => asset('aset-tema/adat-jawa/motif-kawung-bawah.webp'),
        'gununganKecil' => asset('aset-tema/adat-jawa/ornamen-gunungan.webp'),
        'videoHero' => file_exists(public_path('aset-tema/adat-jawa/jawa-motion-hero.mp4'))
            ? asset('aset-tema/adat-jawa/jawa-motion-hero.mp4?v=2')
            : null,
    ];

    extract(\App\Support\DataTemaUndangan::siapkan(
        $undangan,
        (bool) ($modeDemo ?? false),
        (bool) ($modePratinjau ?? false),
        'premium',
        $asetJawa['latarKeraton']
    ));
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <style>
        .jawa-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        .jawa-hero-layar-penuh.dengan-bar-demo {
            height: calc(100svh - 3.5rem);
            height: calc(100dvh - 3.5rem);
        }

        html.desktop-triptych [data-kolom-undangan] .jawa-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .jawa-hero-layar-penuh {
            height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
            min-height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
        }

        .tirai-fade-halus.tirai-gulir-atas {
            opacity: 1;
            transform: translate3d(0, 0, 0);
            visibility: visible;
            transition:
                transform 2.35s cubic-bezier(0.42, 0, 0.22, 1),
                visibility 0s linear 0s;
            will-change: transform;
            backface-visibility: hidden;
        }

        .tirai-fade-halus.tirai-gulir-atas>div {
            box-shadow: 0 28px 56px -10px rgba(24, 12, 6, 0.65);
        }

        .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka {
            opacity: 1;
            transform: translate3d(0, -105%, 0);
            visibility: hidden;
            transition:
                transform 2.35s cubic-bezier(0.42, 0, 0.22, 1),
                visibility 0s linear 2.38s;
        }

        .tirai-fade-halus.tirai-terbuka *,
        .tirai-fade-halus.tirai-terbuka *::before,
        .tirai-fade-halus.tirai-terbuka *::after {
            animation-play-state: paused !important;
        }

        .jawa-mask-kawung-atas {
            -webkit-mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.9) 18%, rgba(0, 0, 0, 0.25) 68%, transparent 100%);
            mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.9) 18%, rgba(0, 0, 0, 0.25) 68%, transparent 100%);
        }

        .jawa-mask-kawung-bawah {
            -webkit-mask-image: linear-gradient(0deg, rgba(0, 0, 0, 0.9) 18%, rgba(0, 0, 0, 0.25) 68%, transparent 100%);
            mask-image: linear-gradient(0deg, rgba(0, 0, 0, 0.9) 18%, rgba(0, 0, 0, 0.25) 68%, transparent 100%);
        }

        @keyframes jawaSampulMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 16px, 0) scale(0.98);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes jawaSayapSampul {

            0%,
            100% {
                transform: rotate(3deg) translate3d(0, 0, 0);
            }

            50% {
                transform: rotate(-4deg) translate3d(3px, -5px, 0);
            }
        }

        @keyframes jawaSinarKeraton {

            0%,
            100% {
                opacity: 0.14;
                transform: translate3d(-10%, 0, 0) rotate(-18deg);
            }

            50% {
                opacity: 0.34;
                transform: translate3d(12%, 0, 0) rotate(-14deg);
            }
        }

        @keyframes jawaTombolKilau {

            0%,
            25% {
                transform: translate3d(-140%, 0, 0) skewX(-20deg);
            }

            60%,
            100% {
                transform: translate3d(260%, 0, 0) skewX(-20deg);
            }
        }

        @keyframes jawaGarisCahaya {

            0%,
            100% {
                opacity: 0.55;
                transform: scaleX(0.92);
            }

            50% {
                opacity: 1;
                transform: scaleX(1);
            }
        }

        .jawa-masuk-1 {
            animation: jawaSampulMasuk 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.08s both;
        }

        .jawa-masuk-2 {
            animation: jawaSampulMasuk 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.22s both;
        }

        .jawa-masuk-3 {
            animation: jawaSampulMasuk 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.38s both;
        }

        @keyframes jawaAyunHalus {

            0%,
            100% {
                transform: rotate(-2.2deg) translate3d(0, 0, 0);
            }

            50% {
                transform: rotate(2.2deg) translate3d(0, -3px, 0);
            }
        }

        .jawa-ayun-halus {
            transform-origin: bottom center;
            animation: jawaAyunHalus 7.5s ease-in-out infinite;
            will-change: transform;
        }

        .jawa-sayap-sampul {
            transform-origin: 22% 78%;
            animation: jawaSayapSampul 7.2s ease-in-out infinite;
            will-change: transform;
        }

        .jawa-sinar-keraton {
            animation: jawaSinarKeraton 10.5s ease-in-out infinite;
            will-change: transform, opacity;
        }

        .jawa-garis-cahaya {
            animation: jawaGarisCahaya 5.5s ease-in-out infinite;
            will-change: transform, opacity;
        }

        .jawa-tombol-kilau::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 42%;
            background: linear-gradient(90deg, transparent, rgba(255, 250, 232, 0.48), transparent);
            pointer-events: none;
            animation: jawaTombolKilau 4.6s ease-in-out infinite;
        }

        .diorama-kamera-3d.jawa-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        .jawa-video-teks {
            transition:
                opacity 1.15s cubic-bezier(0.22, 1, 0.36, 1),
                transform 1.15s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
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

            .jawa-masuk-1,
            .jawa-masuk-2,
            .jawa-masuk-3,
            .jawa-ayun-halus,
            .jawa-sayap-sampul,
            .jawa-sinar-keraton,
            .jawa-garis-cahaya,
            .jawa-tombol-kilau::after {
                animation: none !important;
                opacity: 1;
            }
        }
    </style>
</head>

<body x-data="temaUndangan()" :class="undanganTerbuka ? 'overflow-x-hidden' : 'overflow-hidden h-screen'"
    class="bg-[#2B180F] text-[#332012] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.adat-jawa.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_70px_rgba(0,0,0,0.5)] lg:border-x border-[#D7BB83]/40 bg-[#472A1C]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-black/20">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#8E6B23] via-[#D7BB83] to-[#F3E5AB]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#DFCBB6]">
                <div data-latar-zoom class="relative w-full h-full overflow-hidden">
                    <img src="{{ $urlFotoLatar }}" alt=""
                        class="w-full h-full object-cover object-center">
                    <div class="absolute inset-0 bg-gradient-to-b from-[#B58F6A]/18 via-[#C8A684]/12 to-[#8C6643]/22"></div>
                </div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.adat-jawa.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="jawa"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.adat-jawa.partials._hero-diorama')
                @include('tema.adat-jawa.partials._konten-utama')
                @include('tema.adat-jawa.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.adat-jawa.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

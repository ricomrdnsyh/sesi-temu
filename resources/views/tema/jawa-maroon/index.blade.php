@php
    $asetMaroon = [
        'latarPendopo' => asset('aset-tema/jawa-maroon/latar-pendopo-maroon.webp?v=1'),
        'heroPoster' => asset('aset-tema/jawa-maroon/hero-poster.webp?v=2'),
        'heroAkhirHd' => asset('aset-tema/jawa-maroon/hero-akhir-hd.webp?v=1'),
        'gunungan' => asset('aset-tema/jawa-maroon/gunungan-maroon.webp?v=2'),
        'anggrekSudut' => asset('aset-tema/jawa-maroon/anggrek-sudut-maroon.webp?v=2'),
        'truntumMaroon' => asset('aset-tema/jawa-maroon/truntum-maroon.webp?v=2'),
        'batikLatar' => asset('aset-tema/jawa-maroon/batik-maroon-bg.webp?v=2'),
        'wayangKiri' => asset('aset-tema/jawa-maroon/wayang-kiri-maroon.webp?v=1'),
        'wayangKanan' => asset('aset-tema/jawa-maroon/wayang-kanan-maroon.webp?v=1'),
        'ukiranPembatas' => asset('aset-tema/jawa-maroon/ukiran-maroon-pembatas.webp?v=1'),
        'sudutEmas' => asset('aset-tema/jawa-maroon/sudut-ukiran-maroon.webp?v=1'),
        'videoHeroWebm' => file_exists(public_path('aset-tema/jawa-maroon/jawa-maroon-motion-hero.webm'))
            ? asset('aset-tema/jawa-maroon/jawa-maroon-motion-hero.webm?v=1')
            : null,
        'videoHeroMp4' => file_exists(public_path('aset-tema/jawa-maroon/jawa-maroon-motion-hero.mp4'))
            ? asset('aset-tema/jawa-maroon/jawa-maroon-motion-hero.mp4?v=2')
            : null,
    ];

    extract(
        \App\Support\DataTemaUndangan::siapkan(
            $undangan,
            (bool) ($modeDemo ?? false),
            (bool) ($modePratinjau ?? false),
            'eksklusif',
            $asetMaroon['latarPendopo'],
        ),
    );
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <style>
        .maroon-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        .maroon-hero-layar-penuh.dengan-bar-demo {
            height: calc(100svh - 3.5rem);
            height: calc(100dvh - 3.5rem);
        }

        html.desktop-triptych [data-kolom-undangan] .maroon-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .maroon-hero-layar-penuh {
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
            box-shadow: 0 28px 56px -10px rgba(26, 5, 11, 0.68);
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

        @keyframes maroonSampulMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 16px, 0) scale(0.98);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes maroonTombolKilau {

            0%,
            25% {
                transform: translate3d(-140%, 0, 0) skewX(-20deg);
            }

            60%,
            100% {
                transform: translate3d(260%, 0, 0) skewX(-20deg);
            }
        }

        .maroon-masuk-1 {
            animation: maroonSampulMasuk 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.08s both;
        }

        .maroon-masuk-2 {
            animation: maroonSampulMasuk 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.22s both;
        }

        .maroon-masuk-3 {
            animation: maroonSampulMasuk 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.38s both;
        }

        @keyframes maroonPendarEmas {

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

        .maroon-pendar-emas {
            animation: maroonPendarEmas 7.2s ease-in-out infinite;
            will-change: opacity, transform;
        }

        .maroon-tombol-kilau::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 42%;
            background: linear-gradient(90deg, transparent, rgba(255, 250, 236, 0.48), transparent);
            pointer-events: none;
            animation: maroonTombolKilau 4.6s ease-in-out infinite;
        }

        .maroon-tombol-emas {
            background: linear-gradient(135deg, #F4DFAA 0%, #CFA654 55%, #B58735 100%);
            color: #2A0812;
            border: 1px solid rgba(255, 245, 214, 0.65);
            box-shadow: 0 10px 24px -8px rgba(42, 8, 18, 0.45);
        }

        .maroon-tombol-emas:hover {
            filter: brightness(1.06);
        }

        .diorama-kamera-3d.maroon-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        .maroon-video-teks {
            transition:
                opacity 1.15s cubic-bezier(0.22, 1, 0.36, 1),
                transform 1.15s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }

        main[data-panggung-3d]>section:not([data-diorama-3d]):not([data-layout-cerita]) {
            contain: layout style;
        }

        /* Laras Kisah Keraton Maroon (scroll-driven central gold pillar) */
        [data-layout-cerita="maroon"] [data-pilar-mahkota] {
            transition: background-color 0.35s ease, border-color 0.35s ease, color 0.35s ease, transform 0.35s ease, box-shadow 0.35s ease;
        }

        [data-layout-cerita="maroon"] [data-pilar-mahkota].is-menyala {
            background: linear-gradient(135deg, #6D1D32 0%, #380C18 100%);
            border-color: #E5C57B;
            color: #FFF4D2;
            transform: scale(1.1);
            box-shadow: 0 0 0 4px rgba(229, 197, 123, 0.32), 0 8px 18px -4px rgba(56, 12, 24, 0.45);
        }

        [data-layout-cerita="maroon"] [data-pilar-kartu] {
            transition: border-color 0.4s ease, box-shadow 0.4s ease, transform 0.4s ease;
        }

        [data-layout-cerita="maroon"] [data-pilar-kartu].is-menyala {
            border-color: rgba(207, 166, 84, 0.9);
        }

        [data-layout-cerita="maroon"] [data-pilar-kartu].is-aktif-pilar {
            box-shadow: 0 22px 46px -14px rgba(56, 12, 24, 0.42), 0 0 0 1px rgba(229, 197, 123, 0.55);
            transform: translateY(-2px);
        }

        [data-layout-cerita="maroon"] [data-pilar-akhir] {
            transition: transform 0.4s ease, box-shadow 0.4s ease, background-color 0.4s ease;
        }

        [data-layout-cerita="maroon"] [data-pilar-akhir].is-menyala {
            transform: scale(1.08);
            box-shadow: 0 0 0 5px rgba(229, 197, 123, 0.35), 0 12px 24px -6px rgba(56, 12, 24, 0.5);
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

            .maroon-masuk-1,
            .maroon-masuk-2,
            .maroon-masuk-3,
            .maroon-pendar-emas,
            .maroon-tombol-kilau::after {
                animation: none !important;
                opacity: 1;
            }
        }
    </style>
</head>

<body x-data="temaUndangan()" :class="undanganTerbuka ? 'overflow-x-hidden' : 'overflow-hidden h-screen'"
    class="bg-[#260710] text-[#2E0B14] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.jawa-maroon.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_70px_rgba(0,0,0,0.55)] lg:border-x border-[#E5C57B]/35 bg-[#380C18]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-black/25">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#8C6323] via-[#E5C57B] to-[#F6E6B8]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#ECE3DA]">
                <div data-latar-zoom class="relative w-full h-full overflow-hidden">
                    <img src="{{ $urlFotoLatar }}" alt="" decoding="async"
                        class="w-full h-full object-cover object-center">
                    <div class="absolute inset-0 bg-gradient-to-b from-[#FCF7F1]/46 via-[#E5D5CA]/30 to-[#380C18]/40">
                    </div>
                </div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.jawa-maroon.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="jawa"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.jawa-maroon.partials._hero-diorama')
                @include('tema.jawa-maroon.partials._konten-utama')
                @include('tema.jawa-maroon.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.jawa-maroon.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

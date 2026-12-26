@php
    $asetPusaka = [
        'latarPusaka' => asset('aset-tema/jawa-pusaka/latar-pusaka.webp?v=1'),
        'heroPoster' => asset('aset-tema/jawa-pusaka/hero-poster.webp?v=2'),
        'heroAkhirHd' => asset('aset-tema/jawa-pusaka/hero-akhir-hd.webp?v=1'),
        'gunungan' => asset('aset-tema/jawa-pusaka/gunungan-pusaka.webp?v=2'),
        'mawarSudut' => asset('aset-tema/jawa-pusaka/mawar-sudut-pusaka.webp?v=1'),
        'bungaBawah' => asset('aset-tema/jawa-pusaka/bunga-bawah-pusaka.webp?v=1'),
        'lisPusaka' => asset('aset-tema/jawa-pusaka/lis-pusaka.webp?v=1'),
        'batikLatar' => asset('aset-tema/jawa-pusaka/batik-pusaka-bg.webp?v=1'),
        'wayangKiri' => asset('aset-tema/jawa-pusaka/wayang-kiri-pusaka.webp?v=2'),
        'wayangKanan' => asset('aset-tema/jawa-pusaka/wayang-kanan-pusaka.webp?v=2'),
        'ukiranPembatas' => asset('aset-tema/jawa-pusaka/ukiran-pusaka-pembatas.webp?v=1'),
        'sudutEmas' => asset('aset-tema/jawa-pusaka/sudut-ukiran-emas.webp?v=1'),
        'videoHeroWebm' => file_exists(public_path('aset-tema/jawa-pusaka/jawa-pusaka-motion-hero.webm'))
            ? asset('aset-tema/jawa-pusaka/jawa-pusaka-motion-hero.webm?v=1')
            : null,
        'videoHeroMp4' => file_exists(public_path('aset-tema/jawa-pusaka/jawa-pusaka-motion-hero.mp4'))
            ? asset('aset-tema/jawa-pusaka/jawa-pusaka-motion-hero.mp4?v=2')
            : null,
    ];

    extract(
        \App\Support\DataTemaUndangan::siapkan(
            $undangan,
            (bool) ($modeDemo ?? false),
            (bool) ($modePratinjau ?? false),
            'eksklusif',
            $asetPusaka['latarPusaka'],
        ),
    );
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <style>
        .pusaka-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        .pusaka-hero-layar-penuh.dengan-bar-demo {
            height: calc(100svh - 3.5rem);
            height: calc(100dvh - 3.5rem);
        }

        html.desktop-triptych [data-kolom-undangan] .pusaka-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .pusaka-hero-layar-penuh {
            height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
            min-height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
        }

        .pusaka-kawung-pola {
            background-image: url('{{ $asetPusaka['batikLatar'] }}');
            background-size: 240px auto;
            background-repeat: repeat;
        }

        .pusaka-bevel-luar {
            clip-path: polygon(22px 0, calc(100% - 22px) 0, 100% 22px, 100% calc(100% - 22px), calc(100% - 22px) 100%, 22px 100%, 0 calc(100% - 22px), 0 22px);
        }

        .pusaka-bevel-matte {
            clip-path: polygon(21px 0, calc(100% - 21px) 0, 100% 21px, 100% calc(100% - 21px), calc(100% - 21px) 100%, 21px 100%, 0 calc(100% - 21px), 0 21px);
        }

        .pusaka-bevel-dalam {
            clip-path: polygon(16px 0, calc(100% - 16px) 0, 100% 16px, 100% calc(100% - 16px), calc(100% - 16px) 100%, 16px 100%, 0 calc(100% - 16px), 0 16px);
        }

        .pusaka-bevel-foto {
            clip-path: polygon(15px 0, calc(100% - 15px) 0, 100% 15px, 100% calc(100% - 15px), calc(100% - 15px) 100%, 15px 100%, 0 calc(100% - 15px), 0 15px);
        }

        .pusaka-kartu-bevel {
            clip-path: polygon(16px 0, calc(100% - 16px) 0, 100% 16px, 100% calc(100% - 16px), calc(100% - 16px) 100%, 16px 100%, 0 calc(100% - 16px), 0 16px);
        }

        .pusaka-kartu-bevel-isi {
            clip-path: polygon(15px 0, calc(100% - 15px) 0, 100% 15px, 100% calc(100% - 15px), calc(100% - 15px) 100%, 15px 100%, 0 calc(100% - 15px), 0 15px);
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
            box-shadow: 0 28px 56px -10px rgba(8, 8, 10, 0.72);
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

        @keyframes pusakaSampulMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 16px, 0) scale(0.98);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes pusakaTombolKilau {

            0%,
            25% {
                transform: translate3d(-140%, 0, 0) skewX(-20deg);
            }

            60%,
            100% {
                transform: translate3d(260%, 0, 0) skewX(-20deg);
            }
        }

        .pusaka-masuk-1 {
            animation: pusakaSampulMasuk 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.08s both;
        }

        .pusaka-masuk-2 {
            animation: pusakaSampulMasuk 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.22s both;
        }

        .pusaka-masuk-3 {
            animation: pusakaSampulMasuk 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.38s both;
        }

        @keyframes pusakaPendarEmas {

            0%,
            100% {
                opacity: 0.75;
                transform: scale(0.98);
            }

            50% {
                opacity: 1;
                transform: scale(1.03);
            }
        }

        .pusaka-pendar-emas {
            animation: pusakaPendarEmas 7.2s ease-in-out infinite;
            will-change: opacity, transform;
        }

        .pusaka-tombol-kilau::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 42%;
            background: linear-gradient(90deg, transparent, rgba(255, 250, 232, 0.52), transparent);
            pointer-events: none;
            animation: pusakaTombolKilau 4.6s ease-in-out infinite;
        }

        .pusaka-tombol-emas {
            background: linear-gradient(135deg, #F5E3A8 0%, #D4AF37 54%, #AE8625 100%);
            color: #141416;
            border: 1px solid rgba(255, 246, 214, 0.68);
            box-shadow: 0 10px 24px -8px rgba(10, 10, 12, 0.55);
        }

        .pusaka-tombol-emas:hover {
            filter: brightness(1.06);
        }

        .diorama-kamera-3d.pusaka-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        .pusaka-video-teks {
            transition:
                opacity 1.15s cubic-bezier(0.22, 1, 0.36, 1),
                transform 1.15s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }

        main[data-panggung-3d]>section:not([data-diorama-3d]):not([data-layout-cerita]) {
            contain: layout style;
        }

        [data-layout-cerita="pusaka"] .alur-titik.is-terlewati {
            background: linear-gradient(180deg, #D4AF37 0%, #9E7B21 100%);
            color: #141416;
            border-color: #F6E9BC;
            transform: scale(1.12);
            box-shadow: 0 0 0 6px rgba(212, 175, 55, 0.26), 0 10px 24px -6px rgba(0, 0, 0, 0.65);
        }

        [data-layout-cerita="pusaka"] .alur-kartu.is-aktif-alur {
            border-color: transparent;
            box-shadow: none;
            filter: drop-shadow(0 22px 34px rgba(212, 175, 55, 0.22));
            transform: translate3d(0, -3px, 0);
        }

        [data-layout-cerita="pusaka"] .alur-akhir.is-terlewati {
            transform: scale(1.1);
            box-shadow: 0 0 0 8px rgba(212, 175, 55, 0.26), 0 12px 24px -6px rgba(0, 0, 0, 0.65);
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

            .pusaka-masuk-1,
            .pusaka-masuk-2,
            .pusaka-masuk-3,
            .pusaka-pendar-emas,
            .pusaka-tombol-kilau::after {
                animation: none !important;
                opacity: 1;
            }
        }
    </style>
</head>

<body x-data="temaUndangan()" :class="undanganTerbuka ? 'overflow-x-hidden' : 'overflow-hidden h-screen'"
    class="bg-[#111113] text-[#1A1A1E] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.jawa-pusaka.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_70px_rgba(0,0,0,0.6)] lg:border-x border-[#D4AF37]/35 bg-[#141416]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-black/30">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#8E6F24] via-[#D4AF37] to-[#F6E9BC]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#141416]">
                <div data-latar-zoom class="relative w-full h-full overflow-hidden">
                    <img src="{{ $urlFotoLatar }}" alt="" decoding="async"
                        class="w-full h-full object-cover object-center">
                </div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.jawa-pusaka.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="jawa"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.jawa-pusaka.partials._hero-diorama')
                @include('tema.jawa-pusaka.partials._konten-utama')
                @include('tema.jawa-pusaka.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.jawa-pusaka.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

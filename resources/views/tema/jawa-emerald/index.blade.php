@php
    $asetEmerald = [
        'latarGerbang' => asset('aset-tema/jawa-emerald/latar-gerbang.webp'),
        'latarLembah' => asset('aset-tema/jawa-emerald/latar-lembah.webp?v=3'),
        'heroPoster' => asset('aset-tema/jawa-emerald/hero-poster.webp?v=4'),
        'heroAkhirHd' => asset('aset-tema/jawa-emerald/hero-akhir-hd.webp?v=1'),
        'gununganEmas' => asset('aset-tema/jawa-emerald/gunungan-emas.webp?v=3'),
        'kawungEmerald' => asset('aset-tema/jawa-emerald/kawung-emerald.webp'),
        'anggrekSudut' => asset('aset-tema/jawa-emerald/anggrek-sudut.webp?v=3'),
        'bungaDepan' => asset('aset-tema/jawa-emerald/bunga-anggrek-depan.webp?v=3'),
        'wayangKiri' => asset('aset-tema/jawa-emerald/wayang-kiri-emerald.webp?v=1'),
        'wayangKanan' => asset('aset-tema/jawa-emerald/wayang-kanan-emerald.webp?v=1'),
        'ukiranPembatas' => asset('aset-tema/jawa-emerald/ukiran-emerald-pembatas.webp?v=1'),
        'mahkotaGebyok' => asset('aset-tema/jawa-emerald/mahkota-gebyok-emerald.webp?v=1'),
        'sudutEmas' => asset('aset-tema/jawa-emerald/sudut-ukiran-emerald.webp?v=1'),
        'videoHeroWebm' => file_exists(public_path('aset-tema/jawa-emerald/jawa-emerald-motion-hero.webm'))
            ? asset('aset-tema/jawa-emerald/jawa-emerald-motion-hero.webm?v=3')
            : null,
        'videoHeroMp4' => file_exists(public_path('aset-tema/jawa-emerald/jawa-emerald-motion-hero.mp4'))
            ? asset('aset-tema/jawa-emerald/jawa-emerald-motion-hero.mp4?v=4')
            : null,
    ];

    extract(\App\Support\DataTemaUndangan::siapkan(
        $undangan,
        (bool) ($modeDemo ?? false),
        (bool) ($modePratinjau ?? false),
        'eksklusif',
        $asetEmerald['latarLembah']
    ));
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <style>
        .emerald-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        .emerald-hero-layar-penuh.dengan-bar-demo {
            height: calc(100svh - 3.5rem);
            height: calc(100dvh - 3.5rem);
        }

        html.desktop-triptych [data-kolom-undangan] .emerald-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .emerald-hero-layar-penuh {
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
            box-shadow: 0 28px 56px -10px rgba(6, 22, 17, 0.72);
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

        .emerald-tombol-emas {
            background: linear-gradient(135deg, #F0DC9E 0%, #CCA54E 55%, #E8CF8E 100%);
            color: #09211A;
            border: 1px solid rgba(255, 246, 214, 0.68);
            box-shadow: 0 12px 26px -8px rgba(7, 26, 20, 0.5);
        }

        .emerald-tombol-emas:hover {
            filter: brightness(1.06);
        }

        @keyframes emeraldSampulMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 16px, 0) scale(0.98);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes emeraldAyunHalus {
            0%,
            100% {
                transform: rotate(-1.8deg) translate3d(0, 0, 0);
            }

            50% {
                transform: rotate(1.8deg) translate3d(0, -3px, 0);
            }
        }

        @keyframes emeraldTombolKilau {
            0%,
            25% {
                transform: translate3d(-140%, 0, 0) skewX(-20deg);
            }

            60%,
            100% {
                transform: translate3d(260%, 0, 0) skewX(-20deg);
            }
        }

        .emerald-masuk-1 {
            animation: emeraldSampulMasuk 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.08s both;
        }

        .emerald-masuk-2 {
            animation: emeraldSampulMasuk 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.22s both;
        }

        .emerald-masuk-3 {
            animation: emeraldSampulMasuk 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.38s both;
        }

        @keyframes emeraldPendarEmas {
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

        .emerald-pendar-emas {
            animation: emeraldPendarEmas 7.2s ease-in-out infinite;
            will-change: opacity, transform;
        }

        .emerald-ayun-halus {
            transform-origin: bottom center;
            animation: emeraldAyunHalus 7.8s ease-in-out infinite;
            will-change: transform;
        }

        .emerald-tombol-kilau::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 42%;
            background: linear-gradient(90deg, transparent, rgba(255, 250, 232, 0.55), transparent);
            pointer-events: none;
            animation: emeraldTombolKilau 4.6s ease-in-out infinite;
        }

        .diorama-kamera-3d.emerald-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        .emerald-video-teks {
            transition:
                opacity 1.15s cubic-bezier(0.22, 1, 0.36, 1),
                transform 1.15s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }

        [data-layout-cerita="emerald"] .alur-titik.is-terlewati {
            background: linear-gradient(180deg, #164436 0%, #0C2B22 100%);
            color: #F2E2B2;
            border-color: #D4B46A;
            transform: scale(1.12);
            box-shadow: 0 0 0 6px rgba(212, 180, 106, 0.28), 0 10px 20px -6px rgba(7, 26, 20, 0.55);
        }

        [data-layout-cerita="emerald"] .alur-kartu.is-aktif-alur {
            border-color: rgba(212, 180, 106, 0.95);
            box-shadow: 0 24px 48px -16px rgba(7, 26, 20, 0.36), 0 0 0 1px rgba(212, 180, 106, 0.45);
            transform: translate3d(0, -3px, 0);
        }

        [data-layout-cerita="emerald"] .alur-akhir.is-terlewati {
            transform: scale(1.1);
            box-shadow: 0 0 0 8px rgba(212, 180, 106, 0.28), 0 12px 24px -6px rgba(7, 26, 20, 0.55);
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

            .emerald-masuk-1,
            .emerald-masuk-2,
            .emerald-masuk-3,
            .emerald-ayun-halus,
            .emerald-pendar-emas,
            .emerald-tombol-kilau::after {
                animation: none !important;
                opacity: 1;
            }
        }
    </style>
</head>

<body x-data="temaUndangan()" :class="undanganTerbuka ? 'overflow-x-hidden' : 'overflow-hidden h-screen'"
    class="bg-[#071D17] text-[#102E25] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.jawa-emerald.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_70px_rgba(0,0,0,0.55)] lg:border-x border-[#D4B46A]/40 bg-[#0C2B22]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-black/25">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#8E6D28] via-[#D4B46A] to-[#F2E2B2]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#ECE6D6]">
                <div data-latar-zoom class="relative w-full h-full overflow-hidden">
                    <img src="{{ $urlFotoLatar }}" alt=""
                        class="w-full h-full object-cover object-center">
                    <div class="absolute inset-0 bg-gradient-to-b from-[#FAF6EC]/55 via-[#ECE6D6]/40 to-[#163B2F]/38"></div>
                </div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.jawa-emerald.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="jawa"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.jawa-emerald.partials._hero-diorama')
                @include('tema.jawa-emerald.partials._konten-utama')
                @include('tema.jawa-emerald.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.jawa-emerald.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

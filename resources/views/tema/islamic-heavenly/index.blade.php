@php
    $jalurVideoCelestialWebm = public_path('aset-tema/islamic-heavenly/islamic-heavenly-motion-hero.webm');
    $jalurVideoCelestial = public_path('aset-tema/islamic-heavenly/islamic-heavenly-motion-hero.mp4');
    $asetCelestial = [
        'latar' => asset('aset-tema/islamic-heavenly/latar-utama.webp'),
        'latarHeroPolos' => asset('aset-tema/islamic-heavenly/latar-hero-polos.webp?v=1'),
        'mihrab' => asset('aset-tema/islamic-heavenly/gerbang-mihrab.webp'),
        'lentera' => asset('aset-tema/islamic-heavenly/lentera-fanous.webp'),
        'sabit' => asset('aset-tema/islamic-heavenly/ornamen-sabit.webp'),
        'bungaPenutup' => asset('aset-tema/islamic-heavenly/bunga-teratai-penutup.webp'),
        'heroPoster' => asset('aset-tema/islamic-heavenly/hero-poster.webp'),
        'videoHeroWebm' => file_exists($jalurVideoCelestialWebm) ? asset('aset-tema/islamic-heavenly/islamic-heavenly-motion-hero.webm?v=1') : null,
        'videoHero' => file_exists($jalurVideoCelestial) ? asset('aset-tema/islamic-heavenly/islamic-heavenly-motion-hero.mp4?v=2') : null,
    ];

    $dataTema = \App\Support\DataTemaUndangan::siapkan(
        $undangan,
        $modeDemo ?? false,
        $modePratinjau ?? false,
        'eksklusif',
        $asetCelestial['latar'],
    );
    extract($dataTema, EXTR_SKIP);
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        @keyframes celestialMihrabMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 22px, 0) scale(0.95);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes celestialLenteraAyun {
            0%,
            100% {
                transform: translate3d(0, 0, 0) rotate(-2.8deg);
            }

            50% {
                transform: translate3d(0, 4px, 0) rotate(2.8deg);
            }
        }

        @keyframes celestialLenteraAyunBalik {
            0%,
            100% {
                transform: translate3d(0, 0, 0) scaleX(-1) rotate(-2.6deg);
            }

            50% {
                transform: translate3d(0, 4px, 0) scaleX(-1) rotate(2.6deg);
            }
        }

        .celestial-mihrab-masuk {
            animation: celestialMihrabMasuk 1.2s cubic-bezier(0.16, 1, 0.3, 1) 0.12s both;
            will-change: transform, opacity;
        }

        .celestial-lentera-kiri {
            transform-origin: top center;
            animation: celestialLenteraAyun 6.2s ease-in-out infinite;
            will-change: transform;
        }

        .celestial-lentera-kanan {
            transform-origin: top center;
            animation: celestialLenteraAyunBalik 6.8s ease-in-out infinite;
            will-change: transform;
        }

        .celestial-tombol-emas {
            background: linear-gradient(135deg, #F3E5AB 0%, #D9B664 52%, #B8903D 100%);
            color: #091322;
            box-shadow: 0 12px 26px -10px rgba(217, 182, 100, 0.58);
        }

        .celestial-tombol-emas:hover {
            filter: brightness(1.07);
        }

        .celestial-tombol-safir {
            background: linear-gradient(135deg, #18304F 0%, #102036 55%, #091322 100%);
            color: #F3E5AB;
            border: 1px solid rgba(217, 182, 100, 0.6);
            box-shadow: 0 10px 24px -10px rgba(4, 10, 19, 0.72);
        }

        .celestial-tombol-safir:hover {
            filter: brightness(1.12);
        }

        .celestial-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        html.desktop-triptych [data-kolom-undangan] .celestial-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .celestial-hero-layar-penuh {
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

        .tirai-fade-halus.tirai-gulir-atas > div {
            box-shadow: 0 28px 56px -12px rgba(4, 10, 19, 0.8);
        }

        .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka {
            opacity: 1;
            transform: translate3d(0, -105%, 0);
            visibility: hidden;
            transition:
                transform 2.35s cubic-bezier(0.42, 0, 0.22, 1),
                visibility 0s linear 2.38s;
        }

        .diorama-kamera-3d.celestial-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        .celestial-video-teks {
            transition:
                opacity 1.15s cubic-bezier(0.22, 1, 0.36, 1),
                transform 1.15s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }

        .celestial-pola-bintang {
            background-image:
                radial-gradient(rgba(243, 229, 171, 0.22) 1px, transparent 1px),
                radial-gradient(rgba(217, 182, 100, 0.12) 1px, transparent 1px);
            background-size: 32px 32px, 22px 22px;
            background-position: 0 0, 11px 15px;
        }

        @media (prefers-reduced-motion: reduce) {
            .celestial-mihrab-masuk,
            .celestial-lentera-kiri,
            .celestial-lentera-kanan {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
            }

            .tirai-fade-halus.tirai-gulir-atas,
            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka,
            .celestial-video-teks {
                transition: none !important;
                transform: none !important;
            }

            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka {
                opacity: 0;
            }
        }
    </style>
</head>

<body x-data="temaUndangan()" :class="undanganTerbuka ? 'overflow-x-hidden' : 'overflow-hidden h-screen'"
    class="bg-[#060D18] text-[#E6EEF8] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.islamic-heavenly.partials._panggung-desktop')

        <div
            data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_70px_rgba(0,0,0,0.62)] lg:border-x border-[#D9B664]/40 bg-[#091322]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-black/45">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#B8903D] via-[#F3E5AB] to-[#D9B664]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#091322]">
                <div data-latar-zoom class="relative w-full h-full overflow-hidden">
                    <img src="{{ empty($urlFotoLatarCustom) ? $asetCelestial['latarHeroPolos'] : $urlFotoLatar }}" alt=""
                        decoding="async" class="w-full h-full object-cover object-center">
                </div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.islamic-heavenly.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="islamic-heavenly" class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.islamic-heavenly.partials._hero-dan-pembuka')
                @include('tema.islamic-heavenly.partials._konten-utama')
                @include('tema.islamic-heavenly.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.islamic-heavenly.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

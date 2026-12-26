@php
    $asetMelayu = [
        'latarMelayu' => asset('aset-tema/melayu-serumpun/latar-melayu.webp?v=2'),
        'heroPoster' => asset('aset-tema/melayu-serumpun/hero-poster.webp?v=1'),
        'heroAkhirHd' => asset('aset-tema/melayu-serumpun/hero-akhir-hd.webp?v=1'),
        'rumahCrest' => asset('aset-tema/melayu-serumpun/rumah-melayu-crest.webp?v=2'),
        'bungaSudut' => asset('aset-tema/melayu-serumpun/bunga-sudut-melayu.webp?v=1'),
        'bungaBawah' => asset('aset-tema/melayu-serumpun/bunga-bawah-melayu.webp?v=1'),
        'siluetRumah' => asset('aset-tema/melayu-serumpun/siluet-rumah-melayu.webp?v=1'),
        'ukiranPembatas' => asset('aset-tema/melayu-serumpun/ukiran-melayu-pembatas.webp?v=1'),
        'sudutUkiran' => asset('aset-tema/melayu-serumpun/sudut-ukiran-melayu.webp?v=1'),
        'lisMelayu' => asset('aset-tema/melayu-serumpun/lis-melayu.webp?v=1'),
        'songketGelap' => asset('aset-tema/melayu-serumpun/songket-melayu-gelap.webp?v=1'),
        'songketTerang' => asset('aset-tema/melayu-serumpun/songket-melayu-terang.webp?v=1'),
        'videoHeroWebm' => file_exists(public_path('aset-tema/melayu-serumpun/melayu-serumpun-motion-hero.webm'))
            ? asset('aset-tema/melayu-serumpun/melayu-serumpun-motion-hero.webm?v=1')
            : null,
        'videoHeroMp4' => file_exists(public_path('aset-tema/melayu-serumpun/melayu-serumpun-motion-hero.mp4'))
            ? asset('aset-tema/melayu-serumpun/melayu-serumpun-motion-hero.mp4?v=1')
            : null,
    ];

    extract(
        \App\Support\DataTemaUndangan::siapkan(
            $undangan,
            (bool) ($modeDemo ?? false),
            (bool) ($modePratinjau ?? false),
            'eksklusif',
            $asetMelayu['latarMelayu'],
        ),
    );
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400;1,500;1,600&display=swap" rel="stylesheet">
    <style>
        .melayu-pantun {
            font-family: 'Cormorant Garamond', Georgia, serif;
        }

        .melayu-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        .melayu-hero-layar-penuh.dengan-bar-demo {
            height: calc(100svh - 3.5rem);
            height: calc(100dvh - 3.5rem);
        }

        html.desktop-triptych [data-kolom-undangan] .melayu-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .melayu-hero-layar-penuh {
            height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
            min-height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
        }

        .melayu-songket-gelap {
            background-image: url('{{ $asetMelayu['songketGelap'] }}');
            background-size: 250px auto;
            background-repeat: repeat;
        }

        .melayu-songket-terang {
            background-image: url('{{ $asetMelayu['songketTerang'] }}');
            background-size: 250px auto;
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
            box-shadow: 0 28px 56px -10px rgba(34, 8, 5, 0.8);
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

        @keyframes melayuSampulMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 18px, 0) scale(0.98);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes melayuTombolKilau {
            0%,
            25% {
                transform: translate3d(-140%, 0, 0) skewX(-20deg);
            }

            60%,
            100% {
                transform: translate3d(260%, 0, 0) skewX(-20deg);
            }
        }

        @keyframes melayuPendarAura {
            0%,
            100% {
                opacity: 0.74;
                transform: scale(0.985);
            }

            50% {
                opacity: 1;
                transform: scale(1.03);
            }
        }

        .melayu-masuk-1 {
            animation: melayuSampulMasuk 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.08s both;
        }

        .melayu-masuk-2 {
            animation: melayuSampulMasuk 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.22s both;
        }

        .melayu-masuk-3 {
            animation: melayuSampulMasuk 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.38s both;
        }

        .melayu-pendar-aura {
            animation: melayuPendarAura 7.4s ease-in-out infinite;
            will-change: opacity, transform;
        }

        .melayu-tombol-kilau::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 42%;
            background: linear-gradient(90deg, transparent, rgba(255, 250, 236, 0.48), transparent);
            pointer-events: none;
            animation: melayuTombolKilau 4.8s ease-in-out infinite;
        }

        .melayu-tombol-diraja {
            background: linear-gradient(135deg, #F6E099 0%, #D9A73E 52%, #B27E21 100%);
            color: #380D07;
            border: 1px solid rgba(255, 246, 214, 0.84);
            box-shadow: 0 12px 26px -8px rgba(32, 8, 5, 0.62);
        }

        .melayu-tombol-diraja:hover {
            filter: brightness(1.06);
        }

        .melayu-tombol-marun {
            background: linear-gradient(135deg, #84281B 0%, #631B11 56%, #451009 100%);
            color: #FCF8F0;
            border: 1px solid rgba(240, 207, 123, 0.78);
            box-shadow: 0 12px 24px -8px rgba(45, 11, 7, 0.52);
        }

        .melayu-tombol-marun:hover {
            filter: brightness(1.09);
        }

        .melayu-tombol-serumpun {
            background: linear-gradient(135deg, #2E5F45 0%, #214733 56%, #163223 100%);
            color: #FCF8F0;
            border: 1px solid rgba(240, 207, 123, 0.72);
            box-shadow: 0 10px 22px -8px rgba(18, 42, 29, 0.48);
        }

        .melayu-tombol-serumpun:hover {
            filter: brightness(1.08);
        }

        .diorama-kamera-3d.melayu-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        main[data-panggung-3d]>section:not([data-diorama-3d]):not([data-layout-cerita]) {
            contain: layout style;
        }

        [data-layout-cerita="melayu-serumpun"] .alur-titik.is-terlewati {
            background: linear-gradient(180deg, #84281B 0%, #451009 100%);
            color: #F6E099;
            border-color: #F0CF7B;
            transform: scale(1.12);
            box-shadow: 0 0 0 6px rgba(240, 207, 123, 0.28), 0 10px 22px -6px rgba(20, 44, 30, 0.55);
        }

        [data-layout-cerita="melayu-serumpun"] .alur-kartu.is-aktif-alur {
            border-color: rgba(240, 207, 123, 0.92);
            box-shadow: 0 24px 48px -16px rgba(14, 34, 23, 0.48), 0 0 0 1px rgba(240, 207, 123, 0.68);
            transform: translate3d(0, -3px, 0);
        }

        [data-layout-cerita="melayu-serumpun"] .alur-akhir.is-terlewati {
            transform: scale(1.1);
            box-shadow: 0 0 0 8px rgba(240, 207, 123, 0.28), 0 12px 24px -6px rgba(14, 34, 23, 0.55);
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

            .melayu-masuk-1,
            .melayu-masuk-2,
            .melayu-masuk-3,
            .melayu-pendar-aura,
            .melayu-tombol-kilau::after {
                animation: none !important;
                opacity: 1;
            }
        }
    </style>
</head>

<body x-data="temaUndangan()" :class="undanganTerbuka ? 'overflow-x-hidden' : 'overflow-hidden h-screen'"
    class="bg-[#3E0F09] text-[#4A1710] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.melayu-serumpun.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_72px_rgba(28,7,4,0.68)] lg:border-x border-[#F0CF7B]/35 bg-[#FCF8F0]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-[#3E0F09]/20">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#6E1F14] via-[#E8BE5E] to-[#234B36]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#FCF8F0]">
                <div data-latar-zoom class="relative w-full h-full overflow-hidden">
                    <img src="{{ $urlFotoLatar }}" alt="" decoding="async"
                        class="w-full h-full object-cover object-center">
                </div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.melayu-serumpun.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="jawa"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.melayu-serumpun.partials._hero-diorama')
                @include('tema.melayu-serumpun.partials._konten-utama')
                @include('tema.melayu-serumpun.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.melayu-serumpun.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

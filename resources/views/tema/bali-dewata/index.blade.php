@php
    $asetBali = [
        'latarBali' => asset('aset-tema/bali-dewata/latar-bali.webp?v=2'),
        'heroPoster' => asset('aset-tema/bali-dewata/hero-poster.webp?v=1'),
        'heroAkhirHd' => asset('aset-tema/bali-dewata/hero-akhir-hd.webp?v=1'),
        'puraMeru' => asset('aset-tema/bali-dewata/pura-meru-bali.webp?v=2'),
        'anggrekSudut' => asset('aset-tema/bali-dewata/anggrek-sudut-bali.webp?v=4'),
        'anggrekBawah' => asset('aset-tema/bali-dewata/anggrek-bawah-bali.webp?v=4'),
        'candiUkir' => asset('aset-tema/bali-dewata/candi-ukir-bali.webp?v=2'),
        'ukiranPembatas' => asset('aset-tema/bali-dewata/ukiran-pembatas-bali.webp?v=5'),
        'sudutUkiran' => asset('aset-tema/bali-dewata/sudut-ukiran-bali.webp?v=4'),
        'lisBali' => asset('aset-tema/bali-dewata/lis-bali.webp?v=4'),
        'songketGelap' => asset('aset-tema/bali-dewata/songket-bali-gelap.webp?v=3'),
        'songketTerang' => asset('aset-tema/bali-dewata/songket-bali-terang.webp?v=3'),
        'videoHeroWebm' => file_exists(public_path('aset-tema/bali-dewata/bali-dewata-motion-hero.webm'))
            ? asset('aset-tema/bali-dewata/bali-dewata-motion-hero.webm?v=1')
            : null,
        'videoHeroMp4' => file_exists(public_path('aset-tema/bali-dewata/bali-dewata-motion-hero.mp4'))
            ? asset('aset-tema/bali-dewata/bali-dewata-motion-hero.mp4?v=1')
            : null,
    ];

    extract(
        \App\Support\DataTemaUndangan::siapkan(
            $undangan,
            (bool) ($modeDemo ?? false),
            (bool) ($modePratinjau ?? false),
            'eksklusif',
            $asetBali['latarBali'],
        ),
    );
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400;1,500;1,600&display=swap" rel="stylesheet">
    <style>
        .bali-sloka {
            font-family: 'Cormorant Garamond', Georgia, serif;
        }
        .bali-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        .bali-hero-layar-penuh.dengan-bar-demo {
            height: calc(100svh - 3.5rem);
            height: calc(100dvh - 3.5rem);
        }

        html.desktop-triptych [data-kolom-undangan] .bali-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .bali-hero-layar-penuh {
            height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
            min-height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
        }

        .bali-songket-gelap {
            background-image: url('{{ $asetBali['songketGelap'] }}');
            background-size: 260px auto;
            background-repeat: repeat;
        }

        .bali-songket-terang {
            background-image: url('{{ $asetBali['songketTerang'] }}');
            background-size: 260px auto;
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
            box-shadow: 0 28px 56px -10px rgba(24, 10, 22, 0.78);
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

        @keyframes baliSampulMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 18px, 0) scale(0.98);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes baliTombolKilau {
            0%,
            25% {
                transform: translate3d(-140%, 0, 0) skewX(-20deg);
            }

            60%,
            100% {
                transform: translate3d(260%, 0, 0) skewX(-20deg);
            }
        }

        @keyframes baliPendarAura {
            0%,
            100% {
                opacity: 0.72;
                transform: scale(0.985);
            }

            50% {
                opacity: 1;
                transform: scale(1.03);
            }
        }

        .bali-masuk-1 {
            animation: baliSampulMasuk 0.75s cubic-bezier(0.22, 1, 0.36, 1) 0.08s both;
        }

        .bali-masuk-2 {
            animation: baliSampulMasuk 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.22s both;
        }

        .bali-masuk-3 {
            animation: baliSampulMasuk 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.38s both;
        }

        .bali-pendar-aura {
            animation: baliPendarAura 7.4s ease-in-out infinite;
            will-change: opacity, transform;
        }

        .bali-tombol-kilau::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 42%;
            background: linear-gradient(90deg, transparent, rgba(255, 250, 238, 0.44), transparent);
            pointer-events: none;
            animation: baliTombolKilau 4.8s ease-in-out infinite;
        }

        .bali-tombol-prada {
            background: linear-gradient(135deg, #F3DE9D 0%, #D4AF37 52%, #AD8324 100%);
            color: #240F1F;
            border: 1px solid rgba(255, 245, 214, 0.82);
            box-shadow: 0 12px 26px -8px rgba(18, 6, 16, 0.62);
        }

        .bali-tombol-prada:hover {
            filter: brightness(1.06);
        }

        .bali-tombol-plum {
            background: linear-gradient(135deg, #5C3252 0%, #3E1F36 56%, #291224 100%);
            color: #FBF6FA;
            border: 1px solid rgba(232, 206, 130, 0.75);
            box-shadow: 0 12px 24px -8px rgba(34, 14, 30, 0.52);
        }

        .bali-tombol-plum:hover {
            filter: brightness(1.1);
        }

        .bali-tombol-mutiara {
            background: linear-gradient(135deg, #FFFDFC 0%, #F7EDF5 56%, #EAD8E7 100%);
            color: #3A1C33;
            border: 1px solid rgba(201, 160, 67, 0.78);
            box-shadow: 0 10px 22px -8px rgba(34, 14, 30, 0.36);
        }

        .bali-tombol-mutiara:hover {
            filter: brightness(1.03);
        }

        .diorama-kamera-3d.bali-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        main[data-panggung-3d]>section:not([data-diorama-3d]):not([data-layout-cerita]) {
            contain: layout style;
        }

        [data-layout-cerita="bali-dewata"] .alur-titik.is-terlewati {
            background: linear-gradient(180deg, #5C3252 0%, #291224 100%);
            color: #F3DE9D;
            border-color: #E8CE82;
            transform: scale(1.12);
            box-shadow: 0 0 0 6px rgba(232, 206, 130, 0.28), 0 10px 22px -6px rgba(34, 14, 30, 0.46);
        }

        [data-layout-cerita="bali-dewata"] .alur-kartu.is-aktif-alur {
            border-color: rgba(201, 160, 67, 0.92);
            box-shadow: 0 24px 48px -16px rgba(34, 14, 30, 0.28), 0 0 0 1px rgba(232, 206, 130, 0.65);
            transform: translate3d(0, -3px, 0);
        }

        [data-layout-cerita="bali-dewata"] .alur-akhir.is-terlewati {
            transform: scale(1.1);
            box-shadow: 0 0 0 8px rgba(232, 206, 130, 0.28), 0 12px 24px -6px rgba(34, 14, 30, 0.46);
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

            .bali-masuk-1,
            .bali-masuk-2,
            .bali-masuk-3,
            .bali-pendar-aura,
            .bali-tombol-kilau::after {
                animation: none !important;
                opacity: 1;
            }
        }
    </style>
</head>

<body x-data="temaUndangan()" :class="undanganTerbuka ? 'overflow-x-hidden' : 'overflow-hidden h-screen'"
    class="bg-[#2B1526] text-[#3A1C33] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.bali-dewata.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_72px_rgba(18,7,16,0.68)] lg:border-x border-[#E8CE82]/35 bg-[#FAF3F8]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-[#2B1526]/20">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#5C3450] via-[#E8CE82] to-[#9B5A88]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#FAF3F8]">
                <div data-latar-zoom class="relative w-full h-full overflow-hidden">
                    <img src="{{ $urlFotoLatar }}" alt="" decoding="async"
                        class="w-full h-full object-cover object-center">
                </div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.bali-dewata.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="jawa"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.bali-dewata.partials._hero-diorama')
                @include('tema.bali-dewata.partials._konten-utama')
                @include('tema.bali-dewata.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.bali-dewata.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

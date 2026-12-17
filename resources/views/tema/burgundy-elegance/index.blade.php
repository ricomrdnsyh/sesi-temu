@php
    $asetBurgundy = [
        'latar' => asset('aset-tema/burgundy-elegance/latar-utama.webp'),
        'crest' => asset('aset-tema/burgundy-elegance/ornamen-crest.webp'),
    ];

    $dataTema = \App\Support\DataTemaUndangan::siapkan(
        $undangan,
        $modeDemo ?? false,
        $modePratinjau ?? false,
        'eksklusif',
        $asetBurgundy['latar'],
    );
    extract($dataTema, EXTR_SKIP);
    $angkaRomawi = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">
    <style>
        @keyframes burgundyTiraiMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 26px, 0) scale(0.97);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes burgundyHeroLensa {
            0% {
                transform: scale(1.16);
                filter: brightness(0.76);
            }

            100% {
                transform: scale(1.02);
                filter: brightness(1);
            }
        }

        @keyframes burgundyFadeNaik {
            0% {
                opacity: 0;
                transform: translate3d(0, 20px, 0);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        @keyframes burgundyCrestMekar {
            0% {
                opacity: 0;
                transform: scale(0.84) translate3d(0, -10px, 0);
            }

            100% {
                opacity: 1;
                transform: scale(1) translate3d(0, 0, 0);
            }
        }

        @keyframes burgundyPitaNaik {
            0% {
                opacity: 0;
                transform: translate3d(0, 125%, 0);
            }

            28% {
                opacity: 0.92;
            }

            76% {
                opacity: 0.52;
            }

            100% {
                opacity: 0;
                transform: translate3d(0, -135%, 0);
            }
        }

        .burgundy-tirai-masuk-1 {
            animation: burgundyTiraiMasuk 0.92s cubic-bezier(0.16, 1, 0.3, 1) 0.1s both;
        }

        .burgundy-tirai-masuk-2 {
            animation: burgundyTiraiMasuk 0.98s cubic-bezier(0.16, 1, 0.3, 1) 0.26s both;
        }

        .burgundy-hero-lensa-masuk {
            animation: burgundyHeroLensa 1.85s cubic-bezier(0.16, 1, 0.3, 1) 0.4s both;
            will-change: transform, filter;
        }

        .burgundy-crest-masuk {
            animation: burgundyCrestMekar 1.15s cubic-bezier(0.16, 1, 0.3, 1) 0.72s both;
            will-change: transform, opacity;
        }

        .burgundy-hero-baris-1 {
            animation: burgundyFadeNaik 0.9s cubic-bezier(0.16, 1, 0.3, 1) 0.95s both;
        }

        .burgundy-hero-baris-2 {
            animation: burgundyFadeNaik 0.95s cubic-bezier(0.16, 1, 0.3, 1) 1.12s both;
        }

        .burgundy-hero-baris-3 {
            animation: burgundyFadeNaik 0.95s cubic-bezier(0.16, 1, 0.3, 1) 1.3s both;
        }

        .burgundy-hero-bawah {
            animation: burgundyFadeNaik 1s cubic-bezier(0.22, 1.16, 0.36, 1) 1.46s both;
        }

        .burgundy-pita-cahaya-aktif {
            animation: burgundyPitaNaik 1.15s cubic-bezier(0.76, 0, 0.24, 1) 0.04s both;
            will-change: transform, opacity;
        }

        .burgundy-font-judul {
            font-family: var(--font-tema-judul, 'Cormorant Garamond', Georgia, serif);
        }

        .burgundy-tombol-emas {
            background: linear-gradient(135deg, #C49B56 0%, #F5E6C4 48%, #C49B56 100%);
            color: #24080F;
            box-shadow: 0 12px 26px -10px rgba(230, 200, 140, 0.52);
        }

        .burgundy-tombol-emas:hover {
            filter: brightness(1.07);
        }

        .burgundy-tombol-velvet {
            background: linear-gradient(135deg, #6A1D30 0%, #4A1220 55%, #2D0912 100%);
            color: #FBF6F0;
            border: 1px solid rgba(230, 200, 140, 0.55);
            box-shadow: 0 12px 26px -10px rgba(38, 9, 16, 0.58);
        }

        .burgundy-tombol-velvet:hover {
            filter: brightness(1.1);
        }

        main[data-sinema-gsap="burgundy-elegance"] {
            transform: none !important;
            perspective: none !important;
            transform-style: flat !important;
            overflow: visible !important;
        }

        .burgundy-kartu-tumpuk {
            border-top-left-radius: 1.85rem;
            border-top-right-radius: 1.85rem;
            border-top: 1px solid rgba(230, 200, 140, 0.48);
            box-shadow: 0 -24px 52px -12px rgba(20, 4, 8, 0.72);
            will-change: transform;
        }

        .tirai-fade-halus.tirai-gulir-atas {
            opacity: 1;
            clip-path: inset(0% 0% 0% 0% round 0 0 0% 0%);
            transform: translate3d(0, 0, 0) scale(1);
            filter: brightness(1);
            visibility: visible;
            transition:
                clip-path 1.35s cubic-bezier(0.62, 0, 0.25, 1),
                transform 1.45s cubic-bezier(0.22, 1, 0.36, 1),
                filter 0.9s ease,
                opacity 0.38s ease 1.02s,
                visibility 0s linear 0s;
            will-change: clip-path, transform, opacity;
            backface-visibility: hidden;
        }

        .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka {
            opacity: 0;
            clip-path: inset(0% 0% 100% 0% round 0 0 46% 46%);
            transform: translate3d(0, -3.5%, 0) scale(1.04);
            filter: brightness(1.14);
            visibility: hidden;
            transition:
                clip-path 1.35s cubic-bezier(0.62, 0, 0.25, 1),
                transform 1.45s cubic-bezier(0.22, 1, 0.36, 1),
                filter 0.9s ease,
                opacity 0.38s ease 1.02s,
                visibility 0s linear 1.45s;
        }

        .burgundy-isi-sampul {
            transition:
                opacity 0.38s cubic-bezier(0.22, 1, 0.36, 1),
                transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .tirai-terbuka .burgundy-isi-sampul {
            opacity: 0;
            transform: translate3d(0, -18px, 0) scale(0.97);
        }

        @media (prefers-reduced-motion: reduce) {
            .burgundy-tirai-masuk-1,
            .burgundy-tirai-masuk-2,
            .burgundy-hero-lensa-masuk,
            .burgundy-crest-masuk,
            .burgundy-hero-baris-1,
            .burgundy-hero-baris-2,
            .burgundy-hero-baris-3,
            .burgundy-hero-bawah,
            .burgundy-pita-cahaya-aktif {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
                filter: none !important;
            }

            .burgundy-pita-cahaya-aktif {
                display: none !important;
            }

            .tirai-fade-halus.tirai-gulir-atas,
            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka {
                transition: none !important;
                clip-path: none !important;
                transform: none !important;
                filter: none !important;
            }

            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka {
                opacity: 0;
            }
        }
    </style>
</head>

<body x-data="temaUndangan()" :class="undanganTerbuka ? 'overflow-x-hidden' : 'overflow-hidden h-screen'"
    class="bg-[#1D070C] text-[#FBF6F0] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.burgundy-elegance.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_70px_rgba(18,3,7,0.72)] lg:border-x border-[#E6C88C]/40 bg-[#260910]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-[#1A050A]/60">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#C49B56] via-[#F5E6C4] to-[#E6C88C]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#1D070C]">
                <img src="{{ $urlFotoLatar }}" alt=""
                    class="w-full h-full object-cover object-center opacity-28">
                <div class="absolute inset-0 bg-gradient-to-b from-[#260910]/82 via-[#2B0A13]/68 to-[#1D070C]/92"></div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.burgundy-elegance.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="burgundy-elegance"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.burgundy-elegance.partials._hero-dan-pembuka')
                @include('tema.burgundy-elegance.partials._konten-utama')
                @include('tema.burgundy-elegance.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.burgundy-elegance.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.navigasi-elegan', ['varian' => 'burgundy', 'tanpaFoto' => $tanpaFoto])
    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

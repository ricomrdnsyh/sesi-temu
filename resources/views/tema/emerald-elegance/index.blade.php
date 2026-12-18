@php
    $asetEmerald = [
        'latar' => asset('aset-tema/emerald-elegance/latar-utama.webp'),
        'crest' => asset('aset-tema/emerald-elegance/ornamen-crest.webp'),
    ];

    $dataTema = \App\Support\DataTemaUndangan::siapkan(
        $undangan,
        $modeDemo ?? false,
        $modePratinjau ?? false,
        'eksklusif',
        $asetEmerald['latar'],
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
        @keyframes emeraldTiraiMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 26px, 0) scale(0.97);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes emeraldHeroLensa {
            0% {
                transform: scale(1.16);
                filter: brightness(0.75);
            }

            100% {
                transform: scale(1.02);
                filter: brightness(1);
            }
        }

        @keyframes emeraldFadeNaik {
            0% {
                opacity: 0;
                transform: translate3d(0, 20px, 0);
            }

            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        @keyframes emeraldCrestMekar {
            0% {
                opacity: 0;
                transform: scale(0.84) translate3d(0, -10px, 0);
            }

            100% {
                opacity: 1;
                transform: scale(1) translate3d(0, 0, 0);
            }
        }

        @keyframes emeraldPitaNaik {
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

        .emerald-tirai-masuk-1 {
            animation: emeraldTiraiMasuk 0.92s cubic-bezier(0.16, 1, 0.3, 1) 0.1s both;
        }

        .emerald-tirai-masuk-2 {
            animation: emeraldTiraiMasuk 0.98s cubic-bezier(0.16, 1, 0.3, 1) 0.26s both;
        }

        .emerald-hero-lensa-masuk {
            animation: emeraldHeroLensa 1.85s cubic-bezier(0.16, 1, 0.3, 1) 0.4s both;
            will-change: transform, filter;
        }

        .emerald-crest-masuk {
            animation: emeraldCrestMekar 1.15s cubic-bezier(0.16, 1, 0.3, 1) 0.72s both;
            will-change: transform, opacity;
        }

        .emerald-hero-baris-2 {
            animation: emeraldFadeNaik 0.95s cubic-bezier(0.16, 1, 0.3, 1) 1.08s both;
        }

        .emerald-hero-baris-3 {
            animation: emeraldFadeNaik 0.95s cubic-bezier(0.16, 1, 0.3, 1) 1.26s both;
        }

        .emerald-hero-bawah {
            animation: emeraldFadeNaik 1s cubic-bezier(0.22, 1.16, 0.36, 1) 1.44s both;
        }

        .emerald-pita-cahaya-aktif {
            animation: emeraldPitaNaik 1.15s cubic-bezier(0.76, 0, 0.24, 1) 0.04s both;
            will-change: transform, opacity;
        }

        .emerald-font-judul {
            font-family: var(--font-tema-judul, 'Cormorant Garamond', Georgia, serif);
        }

        .emerald-okta-potret {
            clip-path: polygon(14% 0%, 86% 0%, 100% 10.5%, 100% 89.5%, 86% 100%, 14% 100%, 0% 89.5%, 0% 10.5%);
        }

        .emerald-okta-lencana {
            clip-path: polygon(28% 0%, 72% 0%, 100% 28%, 100% 72%, 72% 100%, 28% 100%, 0% 72%, 0% 28%);
        }

        .emerald-tombol-emas {
            background: linear-gradient(135deg, #C29E52 0%, #F7E8C3 48%, #C29E52 100%);
            color: #071D17;
            box-shadow: 0 12px 26px -10px rgba(229, 201, 139, 0.56);
        }

        .emerald-tombol-emas:hover {
            filter: brightness(1.06);
        }

        .emerald-tombol-zamrud {
            background: linear-gradient(135deg, #1B4E3F 0%, #0E3127 55%, #071D17 100%);
            color: #F4E4BC;
            border: 1px solid rgba(229, 201, 139, 0.62);
            box-shadow: 0 12px 26px -10px rgba(4, 16, 12, 0.78);
        }

        .emerald-tombol-zamrud:hover {
            filter: brightness(1.12);
        }

        main[data-sinema-gsap="emerald-elegance"] {
            transform: none !important;
            perspective: none !important;
            transform-style: flat !important;
            overflow: visible !important;
        }

        .emerald-kartu-tumpuk {
            border-top-left-radius: 1.85rem;
            border-top-right-radius: 1.85rem;
            border-top: 1px solid rgba(229, 201, 139, 0.45);
            box-shadow: 0 -24px 52px -12px rgba(3, 14, 11, 0.86);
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

        .emerald-isi-sampul {
            transition:
                opacity 0.38s cubic-bezier(0.22, 1, 0.36, 1),
                transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .tirai-terbuka .emerald-isi-sampul {
            opacity: 0;
            transform: translate3d(0, -18px, 0) scale(0.97);
        }

        @media (prefers-reduced-motion: reduce) {
            .emerald-tirai-masuk-1,
            .emerald-tirai-masuk-2,
            .emerald-hero-lensa-masuk,
            .emerald-crest-masuk,
            .emerald-hero-baris-2,
            .emerald-hero-baris-3,
            .emerald-hero-bawah,
            .emerald-pita-cahaya-aktif {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
                filter: none !important;
            }

            .emerald-pita-cahaya-aktif {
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
    class="bg-[#071D17] text-[#F6F8F5] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.emerald-elegance.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_70px_rgba(3,14,11,0.78)] lg:border-x border-[#E5C98B]/35 bg-[#0B2A22]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-[#051510]/65">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#B89348] via-[#F4E4BC] to-[#E5C98B]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#071D17]">
                <img src="{{ $urlFotoLatar }}" alt=""
                    class="w-full h-full object-cover object-center opacity-28">
                <div class="absolute inset-0 bg-gradient-to-b from-[#0B2A22]/84 via-[#0E3228]/68 to-[#071D17]/94"></div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.emerald-elegance.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="emerald-elegance"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.emerald-elegance.partials._hero-dan-pembuka')
                @include('tema.emerald-elegance.partials._konten-utama')
                @include('tema.emerald-elegance.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.emerald-elegance.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.navigasi-elegan', ['varian' => 'emerald', 'tanpaFoto' => $tanpaFoto])
    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

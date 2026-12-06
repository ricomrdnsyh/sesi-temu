@php
    $jalurVideoRusticWebm = public_path('aset-tema/rustic-floral/rustic-floral-motion-hero.webm');
    $jalurVideoRustic = public_path('aset-tema/rustic-floral/rustic-floral-motion-hero.mp4');
    $asetRustic = [
        'latar' => asset('aset-tema/rustic-floral/latar-utama.webp?v=2'),
        'sudut' => asset('aset-tema/rustic-floral/ornamen-sudut.webp?v=2'),
        'bingkaiMempelai' => asset('aset-tema/rustic-floral/bingkai-bunga-mempelai.webp?v=2'),
        'bungaPenutup' => asset('aset-tema/rustic-floral/bunga-depan-penutup.webp?v=2'),
        'garland' => asset('aset-tema/rustic-floral/garland-bunga-rustic.webp?v=1'),
        'heroPoster' => asset('aset-tema/rustic-floral/hero-poster.webp'),
        'videoHeroWebm' => file_exists($jalurVideoRusticWebm)
            ? asset('aset-tema/rustic-floral/rustic-floral-motion-hero.webm?v=1')
            : null,
        'videoHero' => file_exists($jalurVideoRustic)
            ? asset('aset-tema/rustic-floral/rustic-floral-motion-hero.mp4?v=2')
            : null,
    ];

    $dataTema = \App\Support\DataTemaUndangan::siapkan(
        $undangan,
        $modeDemo ?? false,
        $modePratinjau ?? false,
        'basic',
        $asetRustic['latar'],
    );
    extract($dataTema, EXTR_SKIP);
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <style>
        .rustic-tombol-sage {
            background: linear-gradient(135deg, #4B6358 0%, #3A4D44 60%, #2F4037 100%);
            color: #FDFBF7;
            box-shadow: 0 10px 20px -10px rgba(75, 99, 88, 0.55);
        }

        .rustic-tombol-sage:hover {
            filter: brightness(1.07);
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
            box-shadow: 0 26px 52px -12px rgba(20, 32, 26, 0.45);
        }

        .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka {
            opacity: 1;
            transform: translate3d(0, -105%, 0);
            visibility: hidden;
            transition:
                transform 2.35s cubic-bezier(0.42, 0, 0.22, 1),
                visibility 0s linear 2.38s;
        }

        .rustic-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        html.desktop-triptych [data-kolom-undangan] .rustic-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .rustic-hero-layar-penuh {
            height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
            min-height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
        }

        .diorama-kamera-3d.rustic-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        .rustic-video-teks {
            transition:
                opacity 1.15s cubic-bezier(0.22, 1, 0.36, 1),
                transform 1.15s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }

        .rustic-hero-kartu {
            transform: translate3d(0, 38px, 0) scale(0.985);
            transition: transform 0.98s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .rustic-hero-kartu.rustic-hero-terbuka {
            transform: translate3d(0, 0, 0) scale(1);
        }

        .rustic-hero-stagger-1,
        .rustic-hero-stagger-2,
        .rustic-hero-stagger-3 {
            transform: translate3d(0, 20px, 0);
            transition: transform 0.9s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .rustic-hero-stagger-2 {
            transition-delay: 0.12s;
        }

        .rustic-hero-stagger-3 {
            transition-delay: 0.22s;
        }

        .rustic-hero-terbuka .rustic-hero-stagger-1,
        .rustic-hero-terbuka .rustic-hero-stagger-2,
        .rustic-hero-terbuka .rustic-hero-stagger-3 {
            transform: translate3d(0, 0, 0);
        }

        @media (prefers-reduced-motion: reduce) {

            .tirai-fade-halus.tirai-gulir-atas,
            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka,
            .rustic-video-teks,
            .rustic-hero-kartu,
            .rustic-hero-stagger-1,
            .rustic-hero-stagger-2,
            .rustic-hero-stagger-3 {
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
    class="bg-[#EFE6DA] text-[#1F2937] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.rustic-floral.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_70px_rgba(0,0,0,0.45)] lg:border-x border-[#BFA15F]/45 bg-[#FDFBF7]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-black/15">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#4B6358] via-[#BFA15F] to-[#B86B4B]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#FDFBF7]">
                <img src="{{ $urlFotoLatar }}" alt=""
                    class="w-full h-full object-cover object-center opacity-30">
                <div class="absolute inset-0 bg-gradient-to-b from-[#FDFBF7]/72 via-[#FDFBF7]/45 to-[#F4ECE1]/78"></div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.rustic-floral.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="rustic-floral"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.rustic-floral.partials._hero-dan-pembuka')
                @include('tema.rustic-floral.partials._konten-utama')
                @include('tema.rustic-floral.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.rustic-floral.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

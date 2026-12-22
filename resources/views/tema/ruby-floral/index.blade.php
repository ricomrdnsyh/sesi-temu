@php
    $jalurVideoRubyWebm = public_path('aset-tema/ruby-floral/hero-video.webm');
    $jalurVideoRuby = public_path('aset-tema/ruby-floral/hero-video.mp4');
    $asetRuby = [
        'latar' => asset('aset-tema/ruby-floral/latar-utama.webp?v=1'),
        'latarHeroPolos' => asset('aset-tema/ruby-floral/latar-hero-polos.webp?v=2'),
        'mahkota' => asset('aset-tema/ruby-floral/mahkota-ruby.webp?v=1'),
        'garland' => asset('aset-tema/ruby-floral/garland-ruby.webp?v=1'),
        'bingkaiSampul' => asset('aset-tema/ruby-floral/bingkai-ruby-sampul.webp?v=1'),
        'bingkaiMempelai' => asset('aset-tema/ruby-floral/bingkai-ruby-mempelai.webp?v=1'),
        'sudut' => asset('aset-tema/ruby-floral/bunga-sudut-ruby.webp?v=1'),
        'bungaPenutup' => asset('aset-tema/ruby-floral/bunga-penutup-ruby.webp?v=1'),
        'merak' => asset('aset-tema/ruby-floral/merak-ruby.webp?v=1'),
        'bungaAksen' => asset('aset-tema/ruby-floral/bunga-aksen-ruby.webp?v=1'),
        'heroPoster' => asset('aset-tema/ruby-floral/hero-poster.webp?v=1'),
        'videoHeroWebm' => file_exists($jalurVideoRubyWebm)
            ? asset('aset-tema/ruby-floral/hero-video.webm?v=1')
            : null,
        'videoHero' => file_exists($jalurVideoRuby)
            ? asset('aset-tema/ruby-floral/hero-video.mp4?v=1')
            : null,
    ];

    $dataTema = \App\Support\DataTemaUndangan::siapkan(
        $undangan,
        $modeDemo ?? false,
        $modePratinjau ?? false,
        'eksklusif',
        $asetRuby['latar'],
    );
    extract($dataTema, EXTR_SKIP);
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    @include('komponen-undangan.meta-opengraph')
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    <style>
        .ruby-serif {
            font-family: 'Playfair Display', Georgia, serif;
        }

        /* Pola Kisi Medali Ruby-Blush & Kelopak Halus pada Latar Blush Ivory Cerah */
        .ruby-kertas-blush {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cg fill='none' stroke='%238B1E3B' stroke-opacity='0.10' stroke-width='0.9'%3E%3Cpath d='M60 10L110 60L60 110L10 60Z'/%3E%3Ccircle cx='60' cy='60' r='16' stroke='%23C79F5B' stroke-opacity='0.16'/%3E%3Cpath d='M60 48Q67 56 60 64Q53 56 60 48Z' stroke='%238B1E3B' stroke-opacity='0.14'/%3E%3Ccircle cx='60' cy='60' r='2.2' fill='%23C79F5B' fill-opacity='0.24' stroke='none'/%3E%3Ccircle cx='0' cy='0' r='9' stroke-opacity='0.08'/%3E%3Ccircle cx='120' cy='0' r='9' stroke-opacity='0.08'/%3E%3Ccircle cx='0' cy='120' r='9' stroke-opacity='0.08'/%3E%3Ccircle cx='120' cy='120' r='9' stroke-opacity='0.08'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 120px 120px;
            background-repeat: repeat;
        }

        /* Pola Filigree Champagne-Rose pada Latar Royal Ruby-Burgundy */
        .ruby-pola-gelap {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'%3E%3Cg fill='none' stroke='%23F3DFB4' stroke-opacity='0.13' stroke-width='0.9'%3E%3Cpath d='M60 10L110 60L60 110L10 60Z'/%3E%3Ccircle cx='60' cy='60' r='16' stroke='%23F5C6D4' stroke-opacity='0.12'/%3E%3Cpath d='M60 49Q66 56 60 63Q54 56 60 49Z' stroke='%23F3DFB4' stroke-opacity='0.16'/%3E%3Ccircle cx='60' cy='60' r='2' fill='%23F3DFB4' fill-opacity='0.22' stroke='none'/%3E%3Ccircle cx='0' cy='0' r='9' stroke-opacity='0.08'/%3E%3Ccircle cx='120' cy='0' r='9' stroke-opacity='0.08'/%3E%3Ccircle cx='0' cy='120' r='9' stroke-opacity='0.08'/%3E%3Ccircle cx='120' cy='120' r='9' stroke-opacity='0.08'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 120px 120px;
            background-repeat: repeat;
        }

        .ruby-tombol-velvet {
            background: linear-gradient(135deg, #8B1E3B 0%, #661329 56%, #450B1A 100%);
            color: #FFF8FA;
            border: 1px solid rgba(243, 223, 180, 0.56);
            box-shadow: 0 12px 26px -12px rgba(69, 11, 26, 0.58);
        }

        .ruby-tombol-velvet:hover {
            filter: brightness(1.08);
        }

        .ruby-tombol-pearl {
            background: linear-gradient(135deg, #FFFFFF 0%, #FFF8FA 55%, #F9E5EC 100%);
            color: #5C1124;
            border: 1px solid rgba(223, 194, 141, 0.85);
            box-shadow: 0 12px 24px -10px rgba(45, 7, 17, 0.45);
        }

        .ruby-tombol-pearl:hover {
            filter: brightness(1.02);
        }

        .ruby-tombol-kilau::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 42%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.54), transparent);
            transform: translate3d(-140%, 0, 0) skewX(-20deg);
            animation: rubyTombolKilau 5.8s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes rubyTombolKilau {
            0%, 30% {
                transform: translate3d(-140%, 0, 0) skewX(-20deg);
            }
            62%, 100% {
                transform: translate3d(260%, 0, 0) skewX(-20deg);
            }
        }

        @keyframes rubySampulMasuk {
            0% {
                opacity: 0;
                transform: translate3d(0, 16px, 0) scale(0.985);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        .ruby-masuk-1 {
            animation: rubySampulMasuk 0.72s cubic-bezier(0.22, 1, 0.36, 1) 0.06s both;
        }

        .ruby-masuk-2 {
            animation: rubySampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.18s both;
        }

        .ruby-masuk-3 {
            animation: rubySampulMasuk 0.82s cubic-bezier(0.22, 1, 0.36, 1) 0.32s both;
        }

        .tirai-fade-halus.tirai-gulir-atas {
            opacity: 1;
            transform: translate3d(0, 0, 0);
            visibility: visible;
            transition:
                transform 2.25s cubic-bezier(0.42, 0, 0.22, 1),
                visibility 0s linear 0s;
            will-change: transform;
            backface-visibility: hidden;
        }

        .tirai-fade-halus.tirai-gulir-atas>div {
            box-shadow: 0 26px 52px -12px rgba(45, 7, 17, 0.56);
        }

        .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka {
            opacity: 1;
            transform: translate3d(0, -105%, 0);
            visibility: hidden;
            transition:
                transform 2.25s cubic-bezier(0.42, 0, 0.22, 1),
                visibility 0s linear 2.28s;
        }

        .tirai-fade-halus.tirai-terbuka *,
        .tirai-fade-halus.tirai-terbuka *::before,
        .tirai-fade-halus.tirai-terbuka *::after {
            animation-play-state: paused !important;
        }

        .ruby-hero-layar-penuh {
            height: 100svh;
            height: 100dvh;
            min-height: 520px;
        }

        html.desktop-triptych [data-kolom-undangan] .ruby-hero-layar-penuh,
        html.tablet-stage [data-kolom-undangan] .ruby-hero-layar-penuh {
            height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
            min-height: var(--tinggi-tirai-dalam-inv, 100dvh) !important;
        }

        .diorama-kamera-3d.ruby-kamera-video-aktif {
            animation: none !important;
            transform-style: flat !important;
            transform: none !important;
        }

        .ruby-video-teks {
            will-change: opacity, transform;
        }

        .ruby-hero-kartu {
            transform: translate3d(0, 34px, 0) scale(0.985);
            transition: transform 0.96s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .ruby-hero-kartu.ruby-hero-terbuka {
            transform: translate3d(0, 0, 0) scale(1);
        }

        .ruby-hero-stagger-1,
        .ruby-hero-stagger-2,
        .ruby-hero-stagger-3 {
            transform: translate3d(0, 18px, 0);
            transition: transform 0.88s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .ruby-hero-stagger-2 {
            transition-delay: 0.12s;
        }

        .ruby-hero-stagger-3 {
            transition-delay: 0.22s;
        }

        .ruby-hero-terbuka .ruby-hero-stagger-1,
        .ruby-hero-terbuka .ruby-hero-stagger-2,
        .ruby-hero-terbuka .ruby-hero-stagger-3 {
            transform: translate3d(0, 0, 0);
        }

        [data-layout-cerita="ruby"] .alur-titik.is-terlewati {
            background: linear-gradient(180deg, #8B1E3B 0%, #520D1F 100%);
            color: #FFF8FA;
            border-color: #F3DFB4;
            transform: scale(1.12);
            box-shadow: 0 0 0 6px rgba(139, 30, 59, 0.22), 0 10px 22px -6px rgba(69, 11, 26, 0.45);
        }

        [data-layout-cerita="ruby"] .alur-kartu.is-aktif-alur {
            border-color: rgba(139, 30, 59, 0.72);
            box-shadow: 0 24px 48px -16px rgba(74, 18, 33, 0.26), 0 0 0 1px rgba(243, 223, 180, 0.82);
            transform: translate3d(0, -3px, 0);
        }

        [data-layout-cerita="ruby"] .alur-akhir.is-terlewati {
            transform: scale(1.1);
            box-shadow: 0 0 0 8px rgba(139, 30, 59, 0.22), 0 12px 24px -6px rgba(69, 11, 26, 0.48);
        }

        @media (prefers-reduced-motion: reduce) {
            .tirai-fade-halus.tirai-gulir-atas,
            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka,
            .ruby-video-teks,
            .ruby-hero-kartu,
            .ruby-hero-stagger-1,
            .ruby-hero-stagger-2,
            .ruby-hero-stagger-3,
            .ruby-masuk-1,
            .ruby-masuk-2,
            .ruby-masuk-3,
            .ruby-tombol-kilau::after {
                transition: none !important;
                animation: none !important;
                transform: none !important;
            }

            .tirai-fade-halus.tirai-gulir-atas.tirai-terbuka {
                opacity: 0;
            }
        }
    </style>
</head>

<body x-data="temaUndangan()" :class="undanganTerbuka ? 'overflow-x-hidden' : 'overflow-hidden h-screen'"
    class="bg-[#F4E3E8] text-[#4A1221] antialiased relative">
    @include('komponen-undangan.bar-pratinjau-demo')

    <div data-tata-letak-tema class="min-h-screen w-full lg:flex">
        @include('tema.ruby-floral.partials._panggung-desktop')

        <div data-kolom-undangan
            class="w-full lg:w-[460px] xl:w-[490px] shrink-0 min-h-screen relative overflow-x-clip shadow-[0_0_64px_rgba(74,18,33,0.26)] lg:border-x border-[#DFC28D]/65 bg-[#FCF6F8]">
            <div data-progres-undangan aria-hidden="true" x-show="undanganTerbuka" x-cloak
                class="fixed top-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-[60] h-[3px] bg-black/10">
                <div class="h-full transition-all duration-150 bg-gradient-to-r from-[#5C1124] via-[#A62B4C] to-[#DFC28D]"
                    :style="'width: ' + scrollPersen + '%'"></div>
            </div>

            <div data-latar-undangan aria-hidden="true"
                class="pointer-events-none fixed inset-y-0 inset-x-0 mx-auto w-full lg:w-[460px] xl:w-[490px] z-0 overflow-hidden bg-[#FCF6F8]">
                <div data-latar-zoom class="relative w-full h-full overflow-hidden">
                    <img src="{{ empty($urlFotoLatarCustom) ? $asetRuby['latarHeroPolos'] : $urlFotoLatar }}" alt=""
                        decoding="async" class="w-full h-full object-cover object-center">
                </div>
            </div>

            @include('komponen-undangan.intro-pembuka')

            @include('tema.ruby-floral.partials._sampul')

            <main data-panggung-3d data-sinema-gsap="ruby-floral"
                class="panggung-3d relative z-10 {{ $tampilBarDemo ? 'pt-14' : '' }}">
                @include('tema.ruby-floral.partials._hero-dan-pembuka')
                @include('tema.ruby-floral.partials._konten-utama')
                @include('tema.ruby-floral.partials._penutup-dan-rsvp')
            </main>
        </div>

        @include('tema.ruby-floral.partials._panggung-desktop-kanan')
    </div>

    @include('komponen-undangan.kontrol-sinema')
    @include('komponen-undangan.pemutar-musik')
    @include('komponen-undangan.modal-galeri')
    @include('komponen-undangan.skrip-tema')
</body>

</html>

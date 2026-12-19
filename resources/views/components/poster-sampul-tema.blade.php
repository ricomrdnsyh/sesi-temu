@props(['tema'])

@php
    $poster = $tema->infoPoster();
    $demo = \App\Support\KatalogKontenDemo::untukTema($tema);

    $priaPanggilan = $demo['pria']['panggilan'] ?? 'Dimas';
    $wanitaPanggilan = $demo['wanita']['panggilan'] ?? 'Rani';
    $wanitaLengkap = $demo['wanita']['lengkap'] ?? $wanitaPanggilan;
    $wanitaAyah = $demo['wanita']['ayah'] ?? 'Keluarga Mempelai';
    $wanitaIbu = $demo['wanita']['ibu'] ?? null;
    $instagramWanita = $demo['sosial_media']['instagram_wanita'] ?? null;

    $adalahAdatJawa = in_array($tema->slug, ['jawa-kedaton', 'adat-jawa'], true);
    $adalahJawaEmerald = $tema->slug === 'jawa-emerald';
    $adalahJawaMaroon = $tema->slug === 'jawa-maroon';
    $adalahJawaPusaka = $tema->slug === 'jawa-pusaka';
    $adalahJawaNila = $tema->slug === 'jawa-nila';
    $adalahJawaTentrem = $tema->slug === 'jawa-tentrem';
    $adalahAdatBetawi = $tema->slug === 'adat-betawi';
    $adalahSundaHeritage = in_array($tema->slug, ['sunda-kancana', 'sunda-heritage'], true);
    $adalahBaliDewata = $tema->slug === 'bali-dewata';
    $adalahMelayuSerumpun = $tema->slug === 'melayu-serumpun';
    $adalahIslamiSyari = $tema->slug === 'islami-syari';
    $adalahIslamicHeavenly = $tema->slug === 'islamic-heavenly';
    $adalahClassicFloral = $tema->slug === 'classic-floral';
    $adalahEnchantedFloral = $tema->slug === 'enchanted-floral';
    $adalahRoseFloral = $tema->slug === 'rose-floral';
    $adalahAzureFloral = $tema->slug === 'azure-floral';
    $adalahSapphireFloral = $tema->slug === 'sapphire-floral';
    $adalahVintageFloral = $tema->slug === 'vintage-floral';
    $adalahGoldenFloral = $tema->slug === 'golden-floral';
    $adalahEditorialMonokrom = $tema->slug === 'editorial-monokrom';
    $adalahLuxuryNoir = $tema->slug === 'luxury-noir';
    $adalahRoyalIvory = $tema->slug === 'royal-ivory';
    $adalahBurgundyElegance = $tema->slug === 'burgundy-elegance';
    $adalahMidnightElegance = $tema->slug === 'midnight-elegance';
    $adalahEmeraldElegance = $tema->slug === 'emerald-elegance';
    $adalahPearlElegance = $tema->slug === 'pearl-elegance';

    $relatifLatarTema = "aset-tema/{$tema->slug}/latar-utama.webp";
    $gambarLatarTemaUrl = is_file(public_path($relatifLatarTema))
        ? asset($relatifLatarTema)
        : $tema->urlGambarPratinjau();

    $fotoSampulRelatif = $demo['foto_sampul'] ?? 'aset-demo/sampul-classic-floral.webp';
    $fotoCoupleUrl =
        \App\Support\MediaPublik::url($fotoSampulRelatif) ??
        ($gambarLatarTemaUrl ?: asset('aset-demo/mempelai-wanita.webp'));
    $fotoWanitaUrl = \App\Support\MediaPublik::url($demo['foto_wanita'] ?? $fotoSampulRelatif) ?? $fotoCoupleUrl;

    $asetPosterJawa = $adalahAdatJawa
        ? [
            'gunungan' => asset('aset-tema/adat-jawa/gunungan-sogan.webp?v=4'),
            'heroPoster' => asset('aset-tema/adat-jawa/hero-poster.webp?v=4'),
            'joglo' => asset('aset-tema/adat-jawa/latar-joglo-sogan.webp?v=4'),
            'daunSudut' => asset('aset-tema/adat-jawa/daun-sudut-emas.webp?v=4'),
            'bungaDepan' => asset('aset-tema/adat-jawa/bunga-depan-sogan.webp?v=4'),
        ]
        : [];

    $asetPosterEmerald = $adalahJawaEmerald
        ? [
            'gunungan' => asset('aset-tema/jawa-emerald/gunungan-emas.webp'),
            'heroPoster' => asset('aset-tema/jawa-emerald/hero-poster.webp'),
            'lembah' => asset('aset-tema/jawa-emerald/latar-lembah.webp'),
            'anggrekSudut' => asset('aset-tema/jawa-emerald/anggrek-sudut.webp'),
        ]
        : [];

    $asetPosterMaroon = $adalahJawaMaroon
        ? [
            'gunungan' => asset('aset-tema/jawa-maroon/gunungan-maroon.webp?v=2'),
            'heroPoster' => asset('aset-tema/jawa-maroon/hero-poster.webp?v=1'),
            'pendopo' => asset('aset-tema/jawa-maroon/latar-pendopo-maroon.webp?v=1'),
            'anggrekSudut' => asset('aset-tema/jawa-maroon/anggrek-sudut-maroon.webp?v=2'),
        ]
        : [];

    $asetPosterPusaka = $adalahJawaPusaka
        ? [
            'gunungan' => asset('aset-tema/jawa-pusaka/gunungan-pusaka.webp?v=2'),
            'heroPoster' => asset('aset-tema/jawa-pusaka/hero-poster.webp?v=1'),
            'latar' => asset('aset-tema/jawa-pusaka/latar-pusaka.webp?v=1'),
            'mawarSudut' => asset('aset-tema/jawa-pusaka/mawar-sudut-pusaka.webp?v=1'),
        ]
        : [];

    $asetPosterNila = $adalahJawaNila
        ? [
            'gunungan' => asset('aset-tema/jawa-nila/gunungan-nila.webp?v=1'),
            'heroPoster' => asset('aset-tema/jawa-nila/hero-poster.webp?v=1'),
            'latar' => asset('aset-tema/jawa-nila/latar-nila.webp?v=1'),
            'bungaSudut' => asset('aset-tema/jawa-nila/bunga-sudut-nila.webp?v=1'),
        ]
        : [];

    $asetPosterTentrem = $adalahJawaTentrem
        ? [
            'gunungan' => asset('aset-tema/jawa-tentrem/gunungan-tentrem.webp?v=1'),
            'heroPoster' => asset('aset-tema/jawa-tentrem/hero-poster.webp?v=1'),
            'latar' => asset('aset-tema/jawa-tentrem/latar-tentrem.webp?v=2'),
            'bungaSudut' => asset('aset-tema/jawa-tentrem/bunga-sudut-tentrem.webp?v=1'),
        ]
        : [];

    $asetPosterBetawi = $adalahAdatBetawi
        ? [
            'crest' => asset('aset-tema/adat-betawi/kembang-kelapa-crest.webp?v=2'),
            'heroPoster' => asset('aset-tema/adat-betawi/hero-poster.webp?v=1'),
            'rumah' => asset('aset-tema/adat-betawi/latar-rumah-kebaya.webp?v=1'),
            'gigiBalang' => asset('aset-tema/adat-betawi/gigi-balang-betawi.webp?v=2'),
        ]
        : [];

    $asetPosterSunda = $adalahSundaHeritage
        ? [
            'siger' => asset('aset-tema/sunda-heritage/ornamen-siger.webp'),
            'heroPoster' => asset('aset-tema/sunda-heritage/hero-poster.webp'),
            'bingkai' => asset('aset-tema/sunda-heritage/bingkai-priangan.webp'),
            'bungaDepan' => asset('aset-tema/sunda-heritage/bunga-depan-sunda.webp'),
        ]
        : [];

    $asetPosterBali = $adalahBaliDewata
        ? [
            'meru' => asset('aset-tema/bali-dewata/pura-meru-bali.webp?v=2'),
            'heroPoster' => asset('aset-tema/bali-dewata/hero-poster.webp?v=1'),
            'latar' => asset('aset-tema/bali-dewata/latar-bali.webp?v=2'),
            'anggrekSudut' => asset('aset-tema/bali-dewata/anggrek-sudut-bali.webp?v=4'),
            'songketGelap' => asset('aset-tema/bali-dewata/songket-bali-gelap.webp?v=3'),
            'ukiranPembatas' => asset('aset-tema/bali-dewata/ukiran-pembatas-bali.webp?v=5'),
            'lisBali' => asset('aset-tema/bali-dewata/lis-bali.webp?v=4'),
        ]
        : [];

    $asetPosterMelayu = $adalahMelayuSerumpun
        ? [
            'crest' => asset('aset-tema/melayu-serumpun/rumah-melayu-crest.webp?v=2'),
            'heroPoster' => asset('aset-tema/melayu-serumpun/hero-poster.webp?v=1'),
            'latar' => asset('aset-tema/melayu-serumpun/latar-melayu.webp?v=2'),
            'bungaSudut' => asset('aset-tema/melayu-serumpun/bunga-sudut-melayu.webp?v=1'),
            'songketGelap' => asset('aset-tema/melayu-serumpun/songket-melayu-gelap.webp?v=1'),
            'ukiranPembatas' => asset('aset-tema/melayu-serumpun/ukiran-melayu-pembatas.webp?v=1'),
            'lisMelayu' => asset('aset-tema/melayu-serumpun/lis-melayu.webp?v=1'),
        ]
        : [];

    $asetPosterSyari = $adalahIslamiSyari
        ? [
            'arabesque' => asset('aset-tema/islami-syari/ornamen-arabesque.webp'),
            'heroPoster' => asset('aset-tema/islami-syari/hero-poster.webp'),
        ]
        : [];

    $asetPosterHeavenly = $adalahIslamicHeavenly
        ? [
            'sabit' => asset('aset-tema/islamic-heavenly/ornamen-sabit.webp'),
            'heroPoster' => asset('aset-tema/islamic-heavenly/hero-poster.webp'),
        ]
        : [];

    $asetPosterClassic = $adalahClassicFloral
        ? [
            'garland' => asset('aset-tema/classic-floral/garland-bunga-klasik.webp?v=1'),
            'bingkaiMempelai' => asset('aset-tema/classic-floral/bingkai-bunga-mempelai.webp?v=1'),
            'mahkota' => asset('aset-tema/classic-floral/mahkota-klasik.webp?v=1'),
            'wisteria' => asset('aset-tema/classic-floral/wisteria-gantung.webp?v=1'),
            'heroPoster' => asset('aset-tema/classic-floral/hero-poster.webp?v=1'),
        ]
        : [];

    $asetPosterEnchanted = $adalahEnchantedFloral
        ? [
            'mahkota' => asset('aset-tema/enchanted-floral/mahkota-enchanted.webp?v=2'),
            'garland' => asset('aset-tema/enchanted-floral/garland-enchanted.webp?v=1'),
            'bingkaiMempelai' => asset('aset-tema/enchanted-floral/bingkai-enchanted-mempelai.webp?v=1'),
            'kanopi' => asset('aset-tema/enchanted-floral/daun-kanopi.webp?v=1'),
            'heroPoster' => asset('aset-tema/enchanted-floral/hero-poster.webp?v=1'),
        ]
        : [];

    $asetPosterRose = $adalahRoseFloral
        ? [
            'mahkota' => asset('aset-tema/rose-floral/mahkota-rose.webp?v=1'),
            'heroPoster' => asset('aset-tema/rose-floral/hero-poster.webp?v=1'),
        ]
        : [];

    $asetPosterAzure = $adalahAzureFloral
        ? [
            'mahkota' => asset('aset-tema/azure-floral/mahkota-azure.webp?v=1'),
            'heroPoster' => asset('aset-tema/azure-floral/hero-poster.webp?v=1'),
        ]
        : [];

    $asetPosterSapphire = $adalahSapphireFloral
        ? [
            'mahkota' => asset('aset-tema/sapphire-floral/mahkota-sapphire.webp?v=2'),
            'heroPoster' => asset('aset-tema/sapphire-floral/hero-poster.webp?v=1'),
        ]
        : [];

    $asetPosterVintage = $adalahVintageFloral
        ? [
            'mahkota' => asset('aset-tema/vintage-floral/mahkota-vintage.webp?v=1'),
            'heroPoster' => asset('aset-tema/vintage-floral/hero-poster.webp?v=1'),
        ]
        : [];

    $asetPosterGolden = $adalahGoldenFloral
        ? [
            'mahkota' => asset('aset-tema/golden-floral/mahkota-golden.webp?v=1'),
            'heroPoster' => asset('aset-tema/golden-floral/hero-poster.webp?v=1'),
        ]
        : [];

    $asetPosterEditorial = $adalahEditorialMonokrom
        ? [
            'latar' => asset('aset-tema/editorial-monokrom/latar-utama.webp'),
            'bingkai' => asset('aset-tema/editorial-monokrom/ornamen-bingkai.webp'),
        ]
        : [];

    $asetPosterNoir = $adalahLuxuryNoir
        ? [
            'latar' => asset('aset-tema/luxury-noir/latar-utama.webp'),
            'bingkai' => asset('aset-tema/luxury-noir/bingkai-artdeco.webp'),
            'emas' => asset('aset-tema/luxury-noir/ornamen-emas.webp'),
        ]
        : [];

    $asetPosterRoyal = $adalahRoyalIvory
        ? [
            'latar' => asset('aset-tema/royal-ivory/latar-utama.webp'),
            'katedral' => asset('aset-tema/royal-ivory/ornamen-katedral.webp'),
        ]
        : [];

    $asetPosterBurgundy = $adalahBurgundyElegance
        ? [
            'latar' => asset('aset-tema/burgundy-elegance/latar-utama.webp'),
            'crest' => asset('aset-tema/burgundy-elegance/ornamen-crest.webp'),
        ]
        : [];

    $asetPosterMidnight = $adalahMidnightElegance
        ? [
            'latar' => asset('aset-tema/midnight-elegance/latar-utama.webp'),
            'crest' => asset('aset-tema/midnight-elegance/ornamen-crest.webp'),
        ]
        : [];

    $asetPosterEmeraldElegance = $adalahEmeraldElegance
        ? [
            'latar' => asset('aset-tema/emerald-elegance/latar-utama.webp'),
            'crest' => asset('aset-tema/emerald-elegance/ornamen-crest.webp'),
        ]
        : [];

    $asetPosterPearlElegance = $adalahPearlElegance
        ? [
            'latar' => asset('aset-tema/pearl-elegance/latar-utama.webp'),
            'crest' => asset('aset-tema/pearl-elegance/ornamen-crest.webp'),
        ]
        : [];

    $adalahEditorial = !empty($poster['editorial']);
    $adalahIslami = !empty($poster['islami']);
    $judulAtas = mb_strtoupper($tema->nama_tema);
    $ukuranJudul = mb_strlen($tema->nama_tema) > 19 ? '4.4cqw' : '4.9cqw';

    $warnaTitanium = match (true) {
        $adalahRoyalIvory,
        $adalahClassicFloral,
        $adalahEnchantedFloral,
        $adalahRoseFloral,
        $adalahAzureFloral,
        $adalahSapphireFloral,
        $adalahVintageFloral,
        $adalahGoldenFloral,
        $adalahAdatJawa,
        $adalahJawaEmerald,
        $adalahJawaMaroon,
        $adalahJawaTentrem,
        $adalahAdatBetawi,
        $adalahSundaHeritage,
        $adalahBaliDewata,
        $adalahMelayuSerumpun
            => 'desert',
        $adalahEditorialMonokrom, $adalahIslamiSyari, $adalahPearlElegance => 'natural',
        default => 'black',
    };

    $statusHeroGelap =
        $adalahClassicFloral ||
        $adalahEnchantedFloral ||
        $adalahRoseFloral ||
        $adalahAzureFloral ||
        $adalahSapphireFloral ||
        $adalahVintageFloral ||
        $adalahGoldenFloral ||
        $adalahRoyalIvory ||
        $adalahPearlElegance ||
        $adalahJawaMaroon ||
        $adalahJawaNila ||
        $adalahJawaTentrem ||
        $adalahAdatBetawi ||
        $adalahMelayuSerumpun ||
        (!$adalahAdatJawa &&
            !$adalahJawaEmerald &&
            !$adalahJawaPusaka &&
            !$adalahSundaHeritage &&
            !$adalahBaliDewata &&
            !$adalahMelayuSerumpun &&
            !$adalahIslamiSyari &&
            !$adalahIslamicHeavenly &&
            !$adalahEditorialMonokrom &&
            !$adalahLuxuryNoir &&
            !$adalahBurgundyElegance &&
            !$adalahMidnightElegance &&
            !$adalahEmeraldElegance &&
            empty($poster['gelap']));
    $homeHeroGelap = $adalahClassicFloral || $adalahEnchantedFloral || $adalahRoseFloral || $adalahAzureFloral || $adalahSapphireFloral || $adalahVintageFloral || $adalahGoldenFloral || $adalahPearlElegance;

    $statusInteriorGelap =
        $adalahEditorialMonokrom ||
        $adalahPearlElegance ||
        (!$adalahLuxuryNoir &&
            !$adalahRoyalIvory &&
            !$adalahBurgundyElegance &&
            !$adalahMidnightElegance &&
            !$adalahEmeraldElegance &&
            !$adalahIslamiSyari &&
            !$adalahIslamicHeavenly &&
            !$adalahClassicFloral &&
            !$adalahEnchantedFloral &&
            !$adalahRoseFloral &&
            !$adalahAzureFloral &&
            !$adalahSapphireFloral &&
            !$adalahVintageFloral &&
            !$adalahGoldenFloral &&
            !$adalahAdatJawa &&
            !$adalahJawaEmerald &&
            !$adalahJawaMaroon &&
            !$adalahJawaPusaka &&
            !$adalahJawaNila &&
            !$adalahJawaTentrem &&
            !$adalahAdatBetawi &&
            !$adalahSundaHeritage &&
            !$adalahBaliDewata &&
            !$adalahMelayuSerumpun &&
            empty($poster['gelap']));
    $homeInteriorGelap =
        !$adalahLuxuryNoir &&
        !$adalahRoyalIvory &&
        !$adalahBurgundyElegance &&
        !$adalahMidnightElegance &&
        !$adalahEmeraldElegance &&
        !$adalahEditorialMonokrom &&
        !$adalahIslamiSyari &&
        !$adalahIslamicHeavenly &&
        !$adalahClassicFloral &&
        !$adalahEnchantedFloral &&
        !$adalahRoseFloral &&
        !$adalahAzureFloral &&
        !$adalahSapphireFloral &&
        !$adalahVintageFloral &&
        !$adalahGoldenFloral &&
        !$adalahAdatJawa &&
        !$adalahJawaEmerald &&
        !$adalahJawaMaroon &&
        !$adalahJawaPusaka &&
        !$adalahJawaNila &&
        !$adalahJawaTentrem &&
        !$adalahAdatBetawi &&
        !$adalahSundaHeritage &&
        !$adalahBaliDewata &&
        !$adalahMelayuSerumpun &&
        empty($poster['gelap']);

    $posisiIphoneKiri = 'left: 10.6cqw; bottom: 5.1cqw; width: 37.8cqw; height: 75.8cqw;';
    $posisiIphoneKanan = 'right: 10.6cqw; bottom: 10.4cqw; width: 36.2cqw; height: 72.6cqw;';
@endphp

<div data-mockup-iphone="2" class="relative w-full aspect-square overflow-hidden select-none"
    style="container-type: inline-size; background: {{ $poster['latar_css'] }};">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
        style="background: radial-gradient(circle at 50% 48%, {{ $adalahEditorialMonokrom ? 'rgba(255,255,255,0.16)' : 'rgba(243,229,171,0.18)' }} 0%, {{ $adalahEditorialMonokrom ? 'rgba(255,255,255,0.03)' : 'rgba(243,229,171,0.03)' }} 45%, transparent 72%);">
    </div>

    <div class="absolute inset-x-0 bottom-0 border-t border-black/5"
        style="height: 21.5%; background-color: {{ $poster['lantai_hex'] }};"></div>

    <div aria-hidden="true" class="pointer-events-none absolute"
        style="left: 7.5cqw; bottom: 3.1cqw; width: 44cqw; height: 4.4cqw; background: radial-gradient(ellipse at center, rgba(0, 0, 0, 0.34) 0%, rgba(0, 0, 0, 0) 72%);">
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute"
        style="right: 8cqw; bottom: 8.4cqw; width: 41.5cqw; height: 4cqw; background: radial-gradient(ellipse at center, rgba(0, 0, 0, 0.24) 0%, rgba(0, 0, 0, 0) 72%);">
    </div>

    @if ($tema->adaDiskon())
        <div class="pointer-events-none absolute top-0 left-0 z-30 h-[30cqw] w-[30cqw] overflow-hidden">
            <div class="absolute bg-rose-600 text-white text-center font-bold shadow-md"
                style="top: 5.5cqw; left: -9.5cqw; width: 35cqw; transform: rotate(-45deg); padding: 1.05cqw 0; font-size: 2.75cqw; letter-spacing: 0.02em;">
                {{ $tema->labelBadgeDiskon() }}
            </div>
        </div>
    @endif

    <div class="relative z-10 text-center" style="padding: 3.1cqw 8cqw 0;">
        <p class="font-script leading-none drop-shadow-xs"
            style="font-size: 4.15cqw; color: {{ $adalahEditorialMonokrom ? 'rgba(255,255,255,0.92)' : '#F5E4BE' }};">
            SesiTemu.
        </p>
        <p class="font-serif-poster font-semibold uppercase text-white truncate drop-shadow-xs"
            style="margin-top: 0.38cqw; font-size: {{ $ukuranJudul }}; line-height: 1.12; letter-spacing: 0.09em;">
            {{ $judulAtas }}
        </p>
        <div class="mx-auto flex items-center justify-center gap-[1.1cqw]" style="margin-top: 0.85cqw;"
            aria-hidden="true">
            <span
                style="height: 0.14cqw; width: 8.2cqw; background: linear-gradient(90deg, transparent, {{ $adalahEditorialMonokrom ? 'rgba(255,255,255,0.72)' : 'rgba(231,200,125,0.72)' }});"></span>
            <span
                style="width: 0.6cqw; height: 0.6cqw; {{ $adalahEditorialMonokrom ? '' : 'transform: rotate(45deg);' }} background: {{ $adalahEditorialMonokrom ? '#FFFFFF' : '#E7C87D' }};"></span>
            <span
                style="height: 0.14cqw; width: 8.2cqw; background: linear-gradient(270deg, transparent, {{ $adalahEditorialMonokrom ? 'rgba(255,255,255,0.72)' : 'rgba(231,200,125,0.72)' }});"></span>
        </div>
    </div>

    <div class="absolute inset-x-0 bottom-0 z-10" style="height: 84cqw;">
        <x-mockup-iphone peran="hero" :titanium="$warnaTitanium" :status-gelap="$statusHeroGelap" :home-gelap="$homeHeroGelap" :posisi-style="$posisiIphoneKiri"
            z-class="z-20" bayangan="0 2.4cqw 4.8cqw rgba(0,0,0,0.46)">
            @if ($adalahLuxuryNoir)
                <div class="relative w-full h-full overflow-hidden flex flex-col justify-between text-center"
                    style="background: #09090D; color: #F5EFE6; padding: 5.4cqw 2.6cqw 3.4cqw;">
                    <img src="{{ $asetPosterNoir['latar'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                        style="background: linear-gradient(180deg, rgba(9,9,13,0.82) 0%, rgba(9,9,13,0.42) 48%, rgba(6,6,9,0.92) 100%);">
                    </div>
                    <img src="{{ $asetPosterNoir['bingkai'] }}" alt="" aria-hidden="true" loading="lazy"
                        class="pointer-events-none absolute inset-0 w-full h-full object-contain opacity-92 z-10"
                        style="padding: 1.6cqw 0.75cqw 1.2cqw;">

                    <div class="relative z-20 my-auto" style="padding: 2.2cqw 1.2cqw 0;">
                        <img src="{{ $asetPosterNoir['emas'] }}" alt="" aria-hidden="true" loading="lazy"
                            class="mx-auto" style="width: 3.6cqw;">
                        <p class="uppercase font-bold leading-none"
                            style="margin-top: 0.85cqw; font-size: 0.86cqw; letter-spacing: 0.24em; color: #D4AF37;">
                            The Grand Celebration
                        </p>
                        <p class="font-serif-poster uppercase font-bold leading-[1.06] text-white drop-shadow"
                            style="margin-top: 1.1cqw; font-size: 3.55cqw; letter-spacing: 0.08em;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.8cqw]" style="margin: 0.35cqw 0;">
                            <span style="height: 0.13cqw; width: 2.6cqw; background: rgba(212,175,55,0.78);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.85cqw; color: #F3E5AB;">&amp;</span>
                            <span style="height: 0.13cqw; width: 2.6cqw; background: rgba(212,175,55,0.78);"></span>
                        </div>
                        <p class="font-serif-poster uppercase font-bold leading-[1.06] text-white drop-shadow"
                            style="font-size: 3.55cqw; letter-spacing: 0.08em;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-semibold leading-none"
                            style="margin-top: 1.35cqw; font-size: 1.05cqw; letter-spacing: 0.22em; color: #F3E5AB;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>

                    <div class="relative z-20 flex justify-center">
                        <span class="font-serif-poster font-bold uppercase flex items-center justify-center"
                            style="width: 4.4cqw; height: 4.4cqw; border-radius: 9999px; border: 0.15cqw dashed rgba(212,175,55,0.82); background: rgba(9,9,13,0.78); font-size: 1.05cqw; letter-spacing: 0.08em; color: #F3E5AB;">
                            {{ mb_substr($priaPanggilan, 0, 1) }}&amp;{{ mb_substr($wanitaPanggilan, 0, 1) }}
                        </span>
                    </div>
                </div>
            @elseif ($adalahRoyalIvory)
                <div class="relative w-full h-full overflow-hidden flex flex-col justify-between text-center"
                    style="background: #F6EFE4; color: #3B2E25; padding: 5.2cqw 2.4cqw 3.4cqw;">
                    <img src="{{ $asetPosterRoyal['latar'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                        style="background: linear-gradient(180deg, rgba(251,247,240,0.92) 0%, rgba(250,245,237,0.68) 54%, rgba(62,47,36,0.72) 100%);">
                    </div>

                    <div aria-hidden="true" class="pointer-events-none absolute z-10"
                        style="inset: 3.4cqw 1.4cqw 2.1cqw 1.4cqw; border-radius: 999px 999px 2.1cqw 2.1cqw; border: 0.16cqw solid rgba(158,123,79,0.72);">
                    </div>

                    <div aria-hidden="true"
                        class="pointer-events-none absolute inset-0 z-10 flex items-center justify-center font-serif-poster font-bold select-none"
                        style="font-size: 13.5cqw; letter-spacing: 0.08em; color: rgba(158,123,79,0.1); padding-bottom: 4cqw;">
                        {{ mb_substr($priaPanggilan, 0, 1) }}{{ mb_substr($wanitaPanggilan, 0, 1) }}
                    </div>

                    <div class="relative z-20 my-auto" style="padding: 1.6cqw 1.2cqw 0;">
                        <img src="{{ $asetPosterRoyal['katedral'] }}" alt="" aria-hidden="true" loading="lazy"
                            class="mx-auto" style="width: 3.7cqw;">
                        <p class="uppercase font-bold leading-none"
                            style="margin-top: 0.85cqw; font-size: 0.86cqw; letter-spacing: 0.24em; color: #7B603F;">
                            The Royal Wedding
                        </p>
                        <p class="font-serif-poster font-bold leading-[1.06]"
                            style="margin-top: 1.05cqw; font-size: 3.85cqw; color: #3B2E25;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.8cqw]" style="margin: 0.25cqw 0;">
                            <span style="height: 0.14cqw; width: 2.6cqw; background: rgba(158,123,79,0.78);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.9cqw; color: #9E7B4F;">&amp;</span>
                            <span style="height: 0.14cqw; width: 2.6cqw; background: rgba(158,123,79,0.78);"></span>
                        </div>
                        <p class="font-serif-poster font-bold leading-[1.06]"
                            style="font-size: 3.85cqw; color: #3B2E25;">
                            {{ $wanitaPanggilan }}
                        </p>

                        <div class="mx-auto"
                            style="margin-top: 1.4cqw; width: 14cqw; height: 0.12cqw; background: linear-gradient(90deg, transparent, rgba(158,123,79,0.72), transparent);">
                        </div>
                        <p class="uppercase font-bold leading-none"
                            style="margin-top: 1cqw; font-size: 1.04cqw; letter-spacing: 0.22em; color: #58432B;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>

                    <div class="relative z-20 flex justify-center">
                        <span class="font-serif-poster font-bold uppercase flex items-center justify-center shadow-md"
                            style="width: 4.5cqw; height: 4.5cqw; border-radius: 9999px; background: radial-gradient(circle at 32% 30%, #B99462 0%, #8E6D43 68%, #6D5231 100%); border: 0.18cqw solid #E5C99B; font-size: 1.05cqw; letter-spacing: 0.08em; color: #FAF6EE;">
                            {{ mb_substr($priaPanggilan, 0, 1) }}&amp;{{ mb_substr($wanitaPanggilan, 0, 1) }}
                        </span>
                    </div>
                </div>
            @elseif ($adalahBurgundyElegance)
                <div class="relative w-full h-full overflow-hidden flex flex-col justify-between text-center"
                    style="background: #1D070C; color: #FBF6F0; padding: 5.2cqw 2.4cqw 3.4cqw;">
                    <img src="{{ $asetPosterBurgundy['latar'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                        style="background: linear-gradient(180deg, rgba(29,7,12,0.88) 0%, rgba(56,15,26,0.52) 45%, rgba(29,7,12,0.94) 100%);">
                    </div>

                    <div aria-hidden="true" class="pointer-events-none absolute z-10"
                        style="inset: 3.4cqw 1.4cqw 2.1cqw 1.4cqw; border-radius: 2.1cqw; border: 0.15cqw solid rgba(230,200,140,0.58);">
                    </div>

                    <div class="relative z-20 my-auto" style="padding: 1.4cqw 1cqw 0;">
                        <img src="{{ $asetPosterBurgundy['crest'] }}" alt="" aria-hidden="true" loading="lazy"
                            class="mx-auto object-contain" style="width: 6.4cqw;">
                        <p class="uppercase font-bold leading-none"
                            style="margin-top: 0.7cqw; font-size: 0.84cqw; letter-spacing: 0.28em; color: #E6C88C;">
                            The Velvet Gala
                        </p>
                        <p class="font-serif-poster font-bold leading-[1.06] text-white drop-shadow"
                            style="margin-top: 1cqw; font-size: 3.8cqw;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.8cqw]" style="margin: 0.25cqw 0;">
                            <span style="height: 0.14cqw; width: 2.6cqw; background: rgba(230,200,140,0.82);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.9cqw; color: #E6C88C;">&amp;</span>
                            <span style="height: 0.14cqw; width: 2.6cqw; background: rgba(230,200,140,0.82);"></span>
                        </div>
                        <p class="font-serif-poster font-bold leading-[1.06] text-white drop-shadow"
                            style="font-size: 3.8cqw;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-semibold leading-none"
                            style="margin-top: 1.25cqw; font-size: 1.02cqw; letter-spacing: 0.22em; color: #F5E6C4;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>

                    <div class="relative z-20 flex justify-center">
                        <span class="font-serif-poster font-bold uppercase flex items-center justify-center shadow-md"
                            style="width: 4.5cqw; height: 4.5cqw; border-radius: 9999px; background: radial-gradient(circle at 32% 30%, #6A1D30 0%, #4A1220 68%, #260910 100%); border: 0.16cqw solid #E6C88C; font-size: 1.04cqw; letter-spacing: 0.08em; color: #F5E6C4;">
                            {{ mb_substr($priaPanggilan, 0, 1) }}&amp;{{ mb_substr($wanitaPanggilan, 0, 1) }}
                        </span>
                    </div>
                </div>
            @elseif ($adalahMidnightElegance)
                <div class="relative w-full h-full overflow-hidden flex flex-col justify-between text-center"
                    style="background: #060D1C; color: #F2F6FC; padding: 5.2cqw 2.4cqw 3.4cqw;">
                    <img src="{{ $asetPosterMidnight['latar'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                        style="background: linear-gradient(180deg, rgba(6,13,28,0.88) 0%, rgba(16,32,64,0.52) 45%, rgba(6,13,28,0.94) 100%);">
                    </div>

                    <div aria-hidden="true" class="pointer-events-none absolute z-10"
                        style="inset: 3.4cqw 1.4cqw 2.1cqw 1.4cqw; border-radius: 2.1cqw; border: 0.15cqw solid rgba(220,230,245,0.58);">
                    </div>

                    <div class="relative z-20 my-auto" style="padding: 1.4cqw 1cqw 0;">
                        <img src="{{ $asetPosterMidnight['crest'] }}" alt="" aria-hidden="true" loading="lazy"
                            class="mx-auto object-contain" style="width: 6.4cqw;">
                        <p class="uppercase font-bold leading-none"
                            style="margin-top: 0.7cqw; font-size: 0.84cqw; letter-spacing: 0.28em; color: #DCE6F5;">
                            The Starlight Gala
                        </p>
                        <p class="font-serif-poster font-bold leading-[1.06] text-white drop-shadow"
                            style="margin-top: 1cqw; font-size: 3.8cqw;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.8cqw]" style="margin: 0.25cqw 0;">
                            <span style="height: 0.14cqw; width: 2.6cqw; background: rgba(220,230,245,0.82);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.9cqw; color: #E2D3B3;">&amp;</span>
                            <span style="height: 0.14cqw; width: 2.6cqw; background: rgba(220,230,245,0.82);"></span>
                        </div>
                        <p class="font-serif-poster font-bold leading-[1.06] text-white drop-shadow"
                            style="font-size: 3.8cqw;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-semibold leading-none"
                            style="margin-top: 1.25cqw; font-size: 1.02cqw; letter-spacing: 0.22em; color: #E2D3B3;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>

                    <div class="relative z-20 flex justify-center">
                        <span class="font-serif-poster font-bold uppercase flex items-center justify-center shadow-md"
                            style="width: 4.5cqw; height: 4.5cqw; border-radius: 9999px; background: radial-gradient(circle at 32% 30%, #243E70 0%, #132445 68%, #060D1C 100%); border: 0.16cqw solid #DCE6F5; font-size: 1.04cqw; letter-spacing: 0.08em; color: #F2F6FC;">
                            {{ mb_substr($priaPanggilan, 0, 1) }}&amp;{{ mb_substr($wanitaPanggilan, 0, 1) }}
                        </span>
                    </div>
                </div>
            @elseif ($adalahEmeraldElegance)
                <div class="relative w-full h-full overflow-hidden flex flex-col justify-between text-center"
                    style="background: #071D17; color: #F6F8F5; padding: 5.2cqw 2.4cqw 3.4cqw;">
                    <img src="{{ $asetPosterEmeraldElegance['latar'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                        style="background: linear-gradient(180deg, rgba(7,29,23,0.88) 0%, rgba(16,52,41,0.52) 45%, rgba(7,29,23,0.94) 100%);">
                    </div>

                    <div aria-hidden="true" class="pointer-events-none absolute z-10"
                        style="inset: 3.4cqw 1.4cqw 2.1cqw 1.4cqw; border-radius: 2.1cqw; border: 0.15cqw solid rgba(229,201,139,0.58);">
                    </div>

                    <div class="relative z-20 my-auto" style="padding: 1.4cqw 1cqw 0;">
                        <img src="{{ $asetPosterEmeraldElegance['crest'] }}" alt="" aria-hidden="true" loading="lazy"
                            class="mx-auto object-contain" style="width: 6.4cqw;">
                        <p class="uppercase font-bold leading-none"
                            style="margin-top: 0.7cqw; font-size: 0.82cqw; letter-spacing: 0.25em; color: #E5C98B;">
                            The Emerald Conservatory
                        </p>
                        <p class="font-serif-poster font-bold leading-[1.06] text-white drop-shadow"
                            style="margin-top: 1cqw; font-size: 3.8cqw;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.8cqw]" style="margin: 0.25cqw 0;">
                            <span style="height: 0.14cqw; width: 2.6cqw; background: rgba(229,201,139,0.82);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.9cqw; color: #E5C98B;">&amp;</span>
                            <span style="height: 0.14cqw; width: 2.6cqw; background: rgba(229,201,139,0.82);"></span>
                        </div>
                        <p class="font-serif-poster font-bold leading-[1.06] text-white drop-shadow"
                            style="font-size: 3.8cqw;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-semibold leading-none"
                            style="margin-top: 1.25cqw; font-size: 1.02cqw; letter-spacing: 0.22em; color: #F4E4BC;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>

                    <div class="relative z-20 flex justify-center">
                        <span class="font-serif-poster font-bold uppercase flex items-center justify-center shadow-md"
                            style="width: 4.5cqw; height: 4.5cqw; border-radius: 9999px; background: radial-gradient(circle at 32% 30%, #1F5B4A 0%, #103429 68%, #071D17 100%); border: 0.16cqw solid #E5C98B; font-size: 1.04cqw; letter-spacing: 0.08em; color: #F4E4BC;">
                            {{ mb_substr($priaPanggilan, 0, 1) }}&amp;{{ mb_substr($wanitaPanggilan, 0, 1) }}
                        </span>
                    </div>
                </div>
            @elseif ($adalahPearlElegance)
                <div class="relative w-full h-full overflow-hidden flex flex-col justify-between text-center"
                    style="background: #F4F7FB; color: #1E2530; padding: 5.2cqw 2.4cqw 3.4cqw;">
                    <img src="{{ $asetPosterPearlElegance['latar'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                        style="background: linear-gradient(180deg, rgba(255,255,255,0.88) 0%, rgba(244,247,251,0.58) 46%, rgba(238,242,247,0.92) 100%);">
                    </div>

                    <div aria-hidden="true" class="pointer-events-none absolute z-10"
                        style="inset: 3.4cqw 1.4cqw 2.1cqw 1.4cqw; border-radius: 2.1cqw; border: 0.15cqw solid rgba(141,153,171,0.58);">
                    </div>

                    <div class="relative z-20 my-auto" style="padding: 1.4cqw 1cqw 0;">
                        <div class="mx-auto flex items-center justify-center rounded-full shadow-md"
                            style="width: 6.8cqw; height: 6.8cqw; background: linear-gradient(180deg, #2B3444 0%, #161B24 100%); border: 0.16cqw solid #C7D0DC;">
                            <img src="{{ $asetPosterPearlElegance['crest'] }}" alt="" aria-hidden="true" loading="lazy"
                                class="object-contain" style="width: 5.8cqw;">
                        </div>
                        <p class="uppercase font-bold leading-none"
                            style="margin-top: 0.7cqw; font-size: 0.84cqw; letter-spacing: 0.28em; color: #556173;">
                            The Pearl Atelier
                        </p>
                        <p class="font-serif-poster font-bold leading-[1.06]"
                            style="margin-top: 1cqw; font-size: 3.6cqw; color: #161B24;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.8cqw]" style="margin: 0.25cqw 0;">
                            <span style="height: 0.14cqw; width: 2.6cqw; background: rgba(141,153,171,0.85);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.9cqw; color: #556173;">&amp;</span>
                            <span style="height: 0.14cqw; width: 2.6cqw; background: rgba(141,153,171,0.85);"></span>
                        </div>
                        <p class="font-serif-poster font-bold leading-[1.06]"
                            style="font-size: 3.35cqw; color: #161B24;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-semibold leading-none"
                            style="margin-top: 1.25cqw; font-size: 1.02cqw; letter-spacing: 0.22em; color: #3F4A5C;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>

                    <div class="relative z-20 flex justify-center">
                        <span class="font-serif-poster font-bold uppercase flex items-center justify-center shadow-md"
                            style="width: 4.5cqw; height: 4.5cqw; border-radius: 9999px; background: radial-gradient(circle at 32% 30%, #FFFFFF 0%, #EEF2F7 62%, #B8C4D4 100%); border: 0.16cqw solid #8D99AB; font-size: 1.04cqw; letter-spacing: 0.08em; color: #1E2530;">
                            {{ mb_substr($priaPanggilan, 0, 1) }}&amp;{{ mb_substr($wanitaPanggilan, 0, 1) }}
                        </span>
                    </div>
                </div>
            @elseif ($adalahEditorialMonokrom)
                <div class="relative w-full h-full overflow-hidden flex flex-col justify-between text-left"
                    style="background: #0E0E11; color: #FAF9F6; padding: 5.2cqw 2.6cqw 3.2cqw;">
                    <img src="{{ $asetPosterEditorial['latar'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center grayscale contrast-[1.12]">
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                        style="background: linear-gradient(180deg, rgba(12,12,15,0.82) 0%, rgba(12,12,15,0.3) 38%, rgba(12,12,15,0.46) 66%, rgba(10,10,13,0.94) 100%);">
                    </div>

                    <div aria-hidden="true" class="pointer-events-none absolute z-10"
                        style="inset: 4.1cqw 1.4cqw 2.1cqw 1.4cqw; border: 0.12cqw solid rgba(255,255,255,0.22);">
                        <span class="absolute -top-px -left-px"
                            style="width: 1.25cqw; height: 1.25cqw; border-top: 0.22cqw solid #FFFFFF; border-left: 0.22cqw solid #FFFFFF;"></span>
                        <span class="absolute -top-px -right-px"
                            style="width: 1.25cqw; height: 1.25cqw; border-top: 0.22cqw solid #FFFFFF; border-right: 0.22cqw solid #FFFFFF;"></span>
                        <span class="absolute -bottom-px -left-px"
                            style="width: 1.25cqw; height: 1.25cqw; border-bottom: 0.22cqw solid #FFFFFF; border-left: 0.22cqw solid #FFFFFF;"></span>
                        <span class="absolute -bottom-px -right-px"
                            style="width: 1.25cqw; height: 1.25cqw; border-bottom: 0.22cqw solid #FFFFFF; border-right: 0.22cqw solid #FFFFFF;"></span>
                    </div>

                    <div class="relative z-20 space-y-[0.65cqw]" style="padding: 0 0.45cqw;">
                        <div class="flex items-center justify-between uppercase font-bold leading-none"
                            style="font-size: 0.72cqw; letter-spacing: 0.16em; color: rgba(255,255,255,0.84); padding-bottom: 0.7cqw; border-bottom: 0.12cqw solid rgba(255,255,255,0.28);">
                            <span>NO. 01 &middot; {{ $poster['tanggal_pendek'] }}</span>
                            <span
                                style="border: 0.12cqw solid rgba(255,255,255,0.52); padding: 0.24cqw 0.55cqw; background: rgba(0,0,0,0.48);">35MM B&amp;W</span>
                        </div>
                        <p class="uppercase font-semibold leading-none"
                            style="padding-top: 0.3cqw; font-size: 0.76cqw; letter-spacing: 0.24em; color: rgba(255,255,255,0.78);">
                            We Are Getting Married!
                        </p>
                    </div>

                    <div class="relative z-20 my-auto" style="padding: 0 0.45cqw;">
                        <p class="font-serif-poster uppercase font-bold leading-[0.95] text-white drop-shadow"
                            style="font-size: 4.35cqw; letter-spacing: 0.05em;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center" style="margin: 0.65cqw 0; gap: 0.75cqw;">
                            <span style="height: 0.13cqw; width: 3.1cqw; background: rgba(255,255,255,0.65);"></span>
                            <span class="uppercase font-bold leading-none"
                                style="font-size: 0.74cqw; letter-spacing: 0.2em; color: rgba(255,255,255,0.84);">&amp;</span>
                            <span style="height: 0.13cqw; width: 3.1cqw; background: rgba(255,255,255,0.65);"></span>
                        </div>
                        <p class="font-serif-poster uppercase font-bold leading-[0.95] text-white drop-shadow"
                            style="padding-left: 2cqw; font-size: 4.35cqw; letter-spacing: 0.05em;">
                            {{ $wanitaPanggilan }}
                        </p>
                    </div>

                    <div class="relative z-20 flex items-end justify-between"
                        style="padding: 0.75cqw 0.45cqw 0; border-top: 0.12cqw solid rgba(255,255,255,0.28);">
                        <div>
                            <p class="uppercase font-bold leading-none"
                                style="font-size: 0.62cqw; letter-spacing: 0.22em; color: rgba(255,255,255,0.62);">
                                SAVE THE DATE</p>
                            <p class="uppercase font-bold leading-none text-white"
                                style="margin-top: 0.35cqw; font-size: 0.84cqw; letter-spacing: 0.18em;">
                                {{ $poster['tanggal_pendek'] }}</p>
                        </div>
                        <span class="font-serif-poster font-bold uppercase leading-none text-white"
                            style="font-size: 1.2cqw; letter-spacing: 0.12em; border: 0.14cqw solid rgba(255,255,255,0.56); background: rgba(0,0,0,0.58); padding: 0.48cqw 0.7cqw;">
                            {{ mb_substr($priaPanggilan, 0, 1) }}{{ mb_substr($wanitaPanggilan, 0, 1) }}
                        </span>
                    </div>
                </div>
            @elseif ($adalahClassicFloral)
                <div class="relative w-full h-full overflow-hidden text-center" style="background: #F6F3EC;">
                    <img src="{{ $asetPosterClassic['heroPoster'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div class="absolute z-20 flex flex-col items-center justify-center text-center"
                        style="inset: 16% 12% 26% 12%;">
                        <img src="{{ $asetPosterClassic['mahkota'] }}" alt="" aria-hidden="true"
                            loading="lazy" class="mx-auto" style="width: 7.4cqw; margin-bottom: 0.45cqw;">
                        <p class="uppercase font-bold leading-none"
                            style="font-size: 0.94cqw; letter-spacing: 0.24em; color: #3D5242;">
                            The Wedding Of
                        </p>
                        <p class="font-serif-poster font-bold leading-[1.06]"
                            style="margin-top: 0.95cqw; font-size: 3.8cqw; color: #233027;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.85cqw]" style="margin: 0.25cqw 0;">
                            <span style="height: 0.15cqw; width: 2.7cqw; background: rgba(185,158,103,0.88);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 3.05cqw; color: #A95F73;">&amp;</span>
                            <span style="height: 0.15cqw; width: 2.7cqw; background: rgba(185,158,103,0.88);"></span>
                        </div>
                        <p class="font-serif-poster font-bold leading-[1.06]"
                            style="font-size: 3.8cqw; color: #233027;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-bold leading-none"
                            style="margin-top: 1.25cqw; font-size: 1.1cqw; letter-spacing: 0.24em; color: #3D5242;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>
                </div>
            @elseif ($adalahEnchantedFloral)
                <div class="relative w-full h-full overflow-hidden text-center" style="background: #F4F9F6;">
                    <img src="{{ $asetPosterEnchanted['heroPoster'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div class="absolute z-20 flex flex-col items-center justify-center text-center"
                        style="inset: 17% 15% 26% 15%;">
                        <img src="{{ $asetPosterEnchanted['mahkota'] }}" alt="" aria-hidden="true"
                            loading="lazy" class="mx-auto" style="width: 9.2cqw; margin-bottom: 0.45cqw;">
                        <p class="uppercase font-bold leading-none"
                            style="font-size: 0.92cqw; letter-spacing: 0.24em; color: #2E5B54;">
                            The Wedding Of
                        </p>
                        <p class="font-serif-poster font-bold leading-[1.06]"
                            style="margin-top: 0.9cqw; font-size: 3.65cqw; color: #1B3733;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.85cqw]" style="margin: 0.25cqw 0;">
                            <span style="height: 0.15cqw; width: 2.5cqw; background: rgba(198,179,137,0.88);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.95cqw; color: #C95A82;">&amp;</span>
                            <span style="height: 0.15cqw; width: 2.5cqw; background: rgba(198,179,137,0.88);"></span>
                        </div>
                        <p class="font-serif-poster font-bold leading-[1.06]"
                            style="font-size: 3.65cqw; color: #1B3733;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-bold leading-none"
                            style="margin-top: 1.2cqw; font-size: 1.06cqw; letter-spacing: 0.22em; color: #2E5B54;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>
                </div>
            @elseif ($adalahRoseFloral)
                <div class="relative w-full h-full overflow-hidden text-center" style="background: #FBF3F5;">
                    <img src="{{ $asetPosterRose['heroPoster'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div class="absolute z-20 flex flex-col items-center justify-center text-center"
                        style="inset: 17% 15% 26% 15%;">
                        <img src="{{ $asetPosterRose['mahkota'] }}" alt="" aria-hidden="true"
                            loading="lazy" class="mx-auto" style="width: 9.2cqw; margin-bottom: 0.45cqw;">
                        <p class="uppercase font-bold leading-none"
                            style="font-size: 0.92cqw; letter-spacing: 0.24em; color: #8E3C59;">
                            The Wedding Of
                        </p>
                        <p class="font-serif-poster font-bold leading-[1.06]"
                            style="margin-top: 0.9cqw; font-size: 3.65cqw; color: #431D2C;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.85cqw]" style="margin: 0.25cqw 0;">
                            <span style="height: 0.15cqw; width: 2.5cqw; background: rgba(216,185,130,0.92);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.95cqw; color: #B84A6D;">&amp;</span>
                            <span style="height: 0.15cqw; width: 2.5cqw; background: rgba(216,185,130,0.92);"></span>
                        </div>
                        <p class="font-serif-poster font-bold leading-[1.06]"
                            style="font-size: 3.65cqw; color: #431D2C;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-bold leading-none"
                            style="margin-top: 1.2cqw; font-size: 1.06cqw; letter-spacing: 0.22em; color: #562437;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>
                </div>
            @elseif ($adalahAzureFloral)
                <div class="relative w-full h-full overflow-hidden text-center" style="background: #F8F6FB;">
                    <img src="{{ $asetPosterAzure['heroPoster'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div class="absolute z-20 flex flex-col items-center justify-center text-center"
                        style="inset: 19% 16% 29% 16%;">
                        <img src="{{ $asetPosterAzure['mahkota'] }}" alt="" aria-hidden="true"
                            loading="lazy" class="mx-auto" style="width: 8.8cqw; margin-bottom: 0.45cqw;">
                        <p class="uppercase font-bold leading-none"
                            style="font-size: 0.92cqw; letter-spacing: 0.24em; color: #7365A3;">
                            The Wedding Of
                        </p>
                        <p class="font-serif-poster font-bold leading-[1.06]"
                            style="margin-top: 0.85cqw; font-size: 3.55cqw; color: #352F5C;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.85cqw]" style="margin: 0.25cqw 0;">
                            <span style="height: 0.15cqw; width: 2.5cqw; background: rgba(184,176,212,0.92);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.9cqw; color: #7365A3;">&amp;</span>
                            <span style="height: 0.15cqw; width: 2.5cqw; background: rgba(184,176,212,0.92);"></span>
                        </div>
                        <p class="font-serif-poster font-bold leading-[1.06]"
                            style="font-size: 3.55cqw; color: #352F5C;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-bold leading-none"
                            style="margin-top: 1.15cqw; font-size: 1.04cqw; letter-spacing: 0.22em; color: #4A427C;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>
                </div>
            @elseif ($adalahSapphireFloral)
                <div class="relative w-full h-full overflow-hidden text-center" style="background: #F6F9FB;">
                    <img src="{{ $asetPosterSapphire['heroPoster'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div class="absolute z-20 flex flex-col items-center justify-center text-center"
                        style="inset: 17% 17% 36% 17%;">
                        <img src="{{ $asetPosterSapphire['mahkota'] }}" alt="" aria-hidden="true"
                            loading="lazy" class="mx-auto" style="width: 8.8cqw; margin-bottom: 0.4cqw;">
                        <p class="uppercase font-bold leading-none"
                            style="font-size: 0.92cqw; letter-spacing: 0.24em; color: #3A6799;">
                            The Wedding Of
                        </p>
                        <p class="font-serif-poster font-bold leading-[1.06]"
                            style="margin-top: 0.8cqw; font-size: 3.45cqw; color: #1E3752;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.85cqw]" style="margin: 0.25cqw 0;">
                            <span style="height: 0.15cqw; width: 2.5cqw; background: rgba(140,174,202,0.92);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.85cqw; color: #3A6799;">&amp;</span>
                            <span style="height: 0.15cqw; width: 2.5cqw; background: rgba(140,174,202,0.92);"></span>
                        </div>
                        <p class="font-serif-poster font-bold leading-[1.06]"
                            style="font-size: 3.45cqw; color: #1E3752;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-bold leading-none"
                            style="margin-top: 1.1cqw; font-size: 1.02cqw; letter-spacing: 0.22em; color: #274666;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>
                </div>
            @elseif ($adalahVintageFloral)
                <div class="relative w-full h-full overflow-hidden text-center" style="background: #FAF6F0;">
                    <img src="{{ $asetPosterVintage['heroPoster'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div class="absolute z-20 flex flex-col items-center justify-center text-center"
                        style="inset: 17% 14% 28% 14%;">
                        <img src="{{ $asetPosterVintage['mahkota'] }}" alt="" aria-hidden="true"
                            loading="lazy" class="mx-auto" style="width: 9.2cqw; margin-bottom: 0.45cqw;">
                        <p class="uppercase font-bold leading-none"
                            style="font-size: 0.92cqw; letter-spacing: 0.24em; color: #C67342;">
                            The Wedding Of
                        </p>
                        <p class="font-serif-poster font-bold leading-[1.06]"
                            style="margin-top: 0.8cqw; font-size: 3.45cqw; color: #4E372A;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.85cqw]" style="margin: 0.25cqw 0;">
                            <span style="height: 0.15cqw; width: 2.5cqw; background: rgba(180,152,148,0.92);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.85cqw; color: #C67342;">&amp;</span>
                            <span style="height: 0.15cqw; width: 2.5cqw; background: rgba(180,152,148,0.92);"></span>
                        </div>
                        <p class="font-serif-poster font-bold leading-[1.06]"
                            style="font-size: 3.45cqw; color: #4E372A;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-bold leading-none"
                            style="margin-top: 1.1cqw; font-size: 1.02cqw; letter-spacing: 0.22em; color: #6E4E3B;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>
                </div>
            @elseif ($adalahGoldenFloral)
                <div class="relative w-full h-full overflow-hidden text-center" style="background: #FFF9E4;">
                    <img src="{{ $asetPosterGolden['heroPoster'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div class="absolute z-20 flex flex-col items-center justify-center text-center"
                        style="inset: 22% 14% 28% 14%;">
                        <img src="{{ $asetPosterGolden['mahkota'] }}" alt="" aria-hidden="true"
                            loading="lazy" class="mx-auto" style="width: 9.2cqw; margin-bottom: 0.45cqw;">
                        <p class="uppercase font-bold leading-none"
                            style="font-size: 0.92cqw; letter-spacing: 0.24em; color: #C7870E;">
                            The Wedding Of
                        </p>
                        <p class="font-serif-poster font-bold leading-[1.06]"
                            style="margin-top: 0.8cqw; font-size: 3.45cqw; color: #5C3B07;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.85cqw]" style="margin: 0.25cqw 0;">
                            <span style="height: 0.15cqw; width: 2.5cqw; background: rgba(217,155,28,0.92);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.85cqw; color: #C7870E;">&amp;</span>
                            <span style="height: 0.15cqw; width: 2.5cqw; background: rgba(217,155,28,0.92);"></span>
                        </div>
                        <p class="font-serif-poster font-bold leading-[1.06]"
                            style="font-size: 3.45cqw; color: #5C3B07;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-bold leading-none"
                            style="margin-top: 1.1cqw; font-size: 1.02cqw; letter-spacing: 0.22em; color: #875705;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>
                </div>
            @elseif ($adalahAdatJawa)
                <div class="relative w-full h-full overflow-hidden text-center" style="background: #3B2316;">
                    <img src="{{ $asetPosterJawa['heroPoster'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div class="absolute z-20 flex flex-col items-center justify-center text-center"
                        style="inset: 20% 17% 44% 17%;">
                        <p class="font-script leading-none drop-shadow-xs"
                            style="font-size: 2.75cqw; color: #FFF8EC;">
                            The Wedding of
                        </p>
                        <p class="font-serif-poster font-bold uppercase leading-[1.08] drop-shadow-xs"
                            style="margin-top: 1.05cqw; font-size: 3.65cqw; letter-spacing: 0.09em; color: #F3E5AB;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.85cqw]" style="margin: 0.3cqw 0;">
                            <span style="height: 0.15cqw; width: 2.7cqw; background: rgba(215,187,131,0.78);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.9cqw; color: #E6C987;">&amp;</span>
                            <span style="height: 0.15cqw; width: 2.7cqw; background: rgba(215,187,131,0.78);"></span>
                        </div>
                        <p class="font-serif-poster font-bold uppercase leading-[1.08] drop-shadow-xs"
                            style="font-size: 3.65cqw; letter-spacing: 0.09em; color: #F3E5AB;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-semibold leading-none drop-shadow-xs"
                            style="margin-top: 1.45cqw; font-size: 1.15cqw; letter-spacing: 0.24em; color: #FFFAF5;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>
                </div>
            @elseif ($adalahJawaEmerald)
                <div class="relative w-full h-full overflow-hidden text-center" style="background: #0C2B22;">
                    <img src="{{ $asetPosterEmerald['heroPoster'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div class="absolute z-20 flex flex-col items-center justify-center text-center"
                        style="inset: 19% 15% 36% 15%;">
                        <p class="font-script leading-none drop-shadow-xs"
                            style="font-size: 2.75cqw; color: #FAF6EC;">
                            The Wedding of
                        </p>
                        <p class="font-serif-poster font-bold uppercase leading-[1.08] drop-shadow-xs"
                            style="margin-top: 1.05cqw; font-size: 3.65cqw; letter-spacing: 0.09em; color: #F2E2B2;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.85cqw]" style="margin: 0.3cqw 0;">
                            <span style="height: 0.15cqw; width: 2.7cqw; background: rgba(212,180,106,0.8);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.9cqw; color: #E5C987;">&amp;</span>
                            <span style="height: 0.15cqw; width: 2.7cqw; background: rgba(212,180,106,0.8);"></span>
                        </div>
                        <p class="font-serif-poster font-bold uppercase leading-[1.08] drop-shadow-xs"
                            style="font-size: 3.65cqw; letter-spacing: 0.09em; color: #F2E2B2;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-semibold leading-none drop-shadow-xs"
                            style="margin-top: 1.45cqw; font-size: 1.15cqw; letter-spacing: 0.24em; color: #FAF6EC;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>
                </div>
            @elseif ($adalahJawaMaroon)
                <div class="relative w-full h-full overflow-hidden text-center" style="background: #380C18;">
                    <img src="{{ $asetPosterMaroon['heroPoster'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div class="absolute z-20 flex flex-col items-center justify-center text-center"
                        style="inset: 16% 17% 47% 17%; filter: drop-shadow(0 2px 8px rgba(255,250,244,0.92));">
                        <p class="font-script leading-none" style="font-size: 2.75cqw; color: #7D2339;">
                            The Wedding of
                        </p>
                        <p class="font-serif-poster font-bold uppercase leading-[1.06]"
                            style="margin-top: 1.0cqw; font-size: 3.65cqw; letter-spacing: 0.09em; color: #4A1120;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.85cqw]" style="margin: 0.3cqw 0;">
                            <span style="height: 0.15cqw; width: 2.7cqw; background: rgba(140,99,35,0.8);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.9cqw; color: #8C6323;">&amp;</span>
                            <span style="height: 0.15cqw; width: 2.7cqw; background: rgba(140,99,35,0.8);"></span>
                        </div>
                        <p class="font-serif-poster font-bold uppercase leading-[1.06]"
                            style="font-size: 3.65cqw; letter-spacing: 0.09em; color: #4A1120;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-semibold leading-none"
                            style="margin-top: 1.3cqw; padding: 0.32cqw 1.1cqw; border-radius: 9999px; background: rgba(74,17,32,0.88); font-size: 1.05cqw; letter-spacing: 0.22em; color: #FCF7F1;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>
                </div>
            @elseif ($adalahJawaPusaka)
                <div class="relative w-full h-full overflow-hidden text-center" style="background: #141416;">
                    <img src="{{ $asetPosterPusaka['heroPoster'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div class="absolute z-20 flex flex-col items-center justify-center text-center"
                        style="inset: 20% 18% 34% 18%; filter: drop-shadow(0 2px 10px rgba(0,0,0,0.9));">
                        <p class="font-script leading-none" style="font-size: 2.7cqw; color: #E8D08B;">
                            The Wedding of
                        </p>
                        <p class="font-serif-poster font-bold uppercase leading-[1.06]"
                            style="margin-top: 1.0cqw; font-size: 3.6cqw; letter-spacing: 0.09em; color: #FAF8F2;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.85cqw]" style="margin: 0.3cqw 0;">
                            <span style="height: 0.15cqw; width: 2.7cqw; background: rgba(212,175,55,0.8);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.85cqw; color: #E8D08B;">&amp;</span>
                            <span style="height: 0.15cqw; width: 2.7cqw; background: rgba(212,175,55,0.8);"></span>
                        </div>
                        <p class="font-serif-poster font-bold uppercase leading-[1.06]"
                            style="font-size: 3.6cqw; letter-spacing: 0.09em; color: #FAF8F2;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-semibold leading-none"
                            style="margin-top: 1.3cqw; padding: 0.32cqw 1.1cqw; border-radius: 9999px; background: rgba(17,17,19,0.82); border: 0.15cqw solid rgba(212,175,55,0.75); font-size: 1.05cqw; letter-spacing: 0.22em; color: #F6E9BC;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>
                </div>
            @elseif ($adalahJawaNila)
                <div class="relative w-full h-full overflow-hidden text-center" style="background: #E6EFF6;">
                    <img src="{{ $asetPosterNila['heroPoster'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div class="absolute z-20 flex flex-col items-center justify-center text-center"
                        style="inset: 17% 17% 28% 17%; filter: drop-shadow(0 1px 6px rgba(255,255,255,0.92));">
                        <p class="font-script leading-none" style="font-size: 2.7cqw; color: #B8727E;">
                            The Wedding of
                        </p>
                        <p class="font-serif-poster font-bold uppercase leading-[1.06]"
                            style="margin-top: 1.0cqw; font-size: 3.6cqw; letter-spacing: 0.09em; color: #1D2F47;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.85cqw]" style="margin: 0.3cqw 0;">
                            <span style="height: 0.15cqw; width: 2.7cqw; background: rgba(110,132,163,0.75);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.85cqw; color: #B8727E;">&amp;</span>
                            <span style="height: 0.15cqw; width: 2.7cqw; background: rgba(110,132,163,0.75);"></span>
                        </div>
                        <p class="font-serif-poster font-bold uppercase leading-[1.06]"
                            style="font-size: 3.6cqw; letter-spacing: 0.09em; color: #1D2F47;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-semibold leading-none"
                            style="margin-top: 1.3cqw; padding: 0.32cqw 1.1cqw; border-radius: 9999px; background: rgba(29,47,71,0.88); border: 0.15cqw solid rgba(217,167,174,0.8); font-size: 1.05cqw; letter-spacing: 0.22em; color: #F6F9FC;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>
                </div>
            @elseif ($adalahJawaTentrem)
                <div class="relative w-full h-full overflow-hidden text-center" style="background: #F4ECDC;">
                    <img src="{{ $asetPosterTentrem['heroPoster'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div class="absolute z-20 flex flex-col items-center justify-center text-center"
                        style="inset: 19% 17% 22% 17%; filter: drop-shadow(0 1px 6px rgba(250,244,230,0.92));">
                        <p class="font-script leading-none" style="font-size: 2.7cqw; color: #7A1D26;">
                            The Wedding of
                        </p>
                        <p class="font-serif-poster font-bold uppercase leading-[1.06]"
                            style="margin-top: 1.0cqw; font-size: 3.6cqw; letter-spacing: 0.09em; color: #24321F;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.85cqw]" style="margin: 0.3cqw 0;">
                            <span style="height: 0.15cqw; width: 2.7cqw; background: rgba(140,117,88,0.8);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.85cqw; color: #7A1D26;">&amp;</span>
                            <span style="height: 0.15cqw; width: 2.7cqw; background: rgba(140,117,88,0.8);"></span>
                        </div>
                        <p class="font-serif-poster font-bold uppercase leading-[1.06]"
                            style="font-size: 3.6cqw; letter-spacing: 0.09em; color: #24321F;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-semibold leading-none"
                            style="margin-top: 1.3cqw; padding: 0.32cqw 1.1cqw; border-radius: 9999px; background: rgba(122,29,38,0.92); border: 0.15cqw solid rgba(230,205,162,0.85); font-size: 1.05cqw; letter-spacing: 0.22em; color: #FAF4E6;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>
                </div>
            @elseif ($adalahBaliDewata)
                <div class="relative w-full h-full overflow-hidden text-center" style="background: #3A1C33;">
                    <img src="{{ $asetPosterBali['heroPoster'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div class="absolute z-20 flex flex-col items-center justify-center text-center"
                        style="inset: 16% 18% 36% 18%; filter: drop-shadow(0 2px 10px rgba(28,11,24,0.88));">
                        <p class="font-script leading-none" style="font-size: 2.75cqw; color: #F0DA96;">
                            The Wedding of
                        </p>
                        <p class="font-serif-poster font-bold uppercase leading-[1.06]"
                            style="margin-top: 0.9cqw; font-size: 3.6cqw; letter-spacing: 0.1em; color: #FFFBF5;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.85cqw]" style="margin: 0.25cqw 0;">
                            <span style="height: 0.15cqw; width: 2.7cqw; background: rgba(232,206,130,0.85);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.85cqw; color: #F0DA96;">&amp;</span>
                            <span style="height: 0.15cqw; width: 2.7cqw; background: rgba(232,206,130,0.85);"></span>
                        </div>
                        <p class="font-serif-poster font-bold uppercase leading-[1.06]"
                            style="font-size: 3.6cqw; letter-spacing: 0.1em; color: #FFFBF5;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-semibold leading-none"
                            style="margin-top: 1.25cqw; padding: 0.32cqw 1.1cqw; border-radius: 9999px; background: rgba(43,21,38,0.86); border: 0.15cqw solid rgba(232,206,130,0.82); font-size: 1.02cqw; letter-spacing: 0.22em; color: #F0DA96;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>
                </div>
            @elseif ($adalahMelayuSerumpun)
                <div class="relative w-full h-full overflow-hidden text-center" style="background: #F6EFE2;">
                    <img src="{{ $asetPosterMelayu['heroPoster'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div class="absolute z-20 flex flex-col items-center justify-center text-center"
                        style="inset: 15% 17% 39% 17%; filter: drop-shadow(0 2px 8px rgba(255,252,246,0.94));">
                        <p class="uppercase font-bold leading-none"
                            style="font-size: 1.02cqw; letter-spacing: 0.24em; color: #234B36;">
                            Adat Melayu
                        </p>
                        <p class="font-serif-poster font-bold uppercase leading-[1.06]"
                            style="margin-top: 0.95cqw; font-size: 3.55cqw; letter-spacing: 0.09em; color: #5E1910;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.85cqw]" style="margin: 0.28cqw 0;">
                            <span style="height: 0.15cqw; width: 2.7cqw; background: rgba(201,150,46,0.92);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.9cqw; color: #B88628;">&amp;</span>
                            <span style="height: 0.15cqw; width: 2.7cqw; background: rgba(201,150,46,0.92);"></span>
                        </div>
                        <p class="font-serif-poster font-bold uppercase leading-[1.06]"
                            style="font-size: 3.55cqw; letter-spacing: 0.09em; color: #5E1910;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-semibold leading-none"
                            style="margin-top: 1.25cqw; padding: 0.32cqw 1.1cqw; border-radius: 9999px; background: #6E1F14; border: 0.14cqw solid rgba(240,207,123,0.85); font-size: 1.02cqw; letter-spacing: 0.22em; color: #F5DC93;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>
                </div>
            @elseif ($adalahAdatBetawi)
                <div class="relative w-full h-full overflow-hidden text-center" style="background: #762D12;">
                    <img src="{{ $asetPosterBetawi['heroPoster'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div class="absolute z-20 flex flex-col items-center justify-center text-center"
                        style="inset: 19% 17% 38% 17%; filter: drop-shadow(0 2px 8px rgba(255,255,255,0.92));">
                        <p class="uppercase font-bold leading-none"
                            style="font-size: 1.05cqw; letter-spacing: 0.24em; color: #C94558;">
                            Adat Betawi
                        </p>
                        <p class="font-serif-poster font-bold uppercase leading-[1.06]"
                            style="margin-top: 1.0cqw; font-size: 3.65cqw; letter-spacing: 0.09em; color: #762D12;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.85cqw]" style="margin: 0.3cqw 0;">
                            <span style="height: 0.15cqw; width: 2.7cqw; background: rgba(218,166,56,0.95);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.9cqw; color: #2C7A4F;">&amp;</span>
                            <span style="height: 0.15cqw; width: 2.7cqw; background: rgba(218,166,56,0.95);"></span>
                        </div>
                        <p class="font-serif-poster font-bold uppercase leading-[1.06]"
                            style="font-size: 3.65cqw; letter-spacing: 0.09em; color: #762D12;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-semibold leading-none"
                            style="margin-top: 1.3cqw; padding: 0.32cqw 1.1cqw; border-radius: 9999px; background: #8F3B19; font-size: 1.05cqw; letter-spacing: 0.22em; color: #F5D984;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>
                </div>
            @elseif ($adalahSundaHeritage)
                <div class="relative w-full h-full overflow-hidden text-center" style="background: #3B1414;">
                    <img src="{{ $asetPosterSunda['heroPoster'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div class="absolute z-20 flex flex-col items-center justify-center text-center"
                        style="inset: 20% 15% 37% 15%;">
                        <p class="uppercase font-bold leading-none drop-shadow-xs"
                            style="font-size: 1.05cqw; letter-spacing: 0.22em; color: #F3E5AB;">
                            Wilujeng Sumping
                        </p>
                        <p class="font-serif-poster font-bold uppercase leading-[1.08] drop-shadow-xs"
                            style="margin-top: 1.1cqw; font-size: 3.65cqw; letter-spacing: 0.08em; color: #FFFDF8;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.85cqw]" style="margin: 0.3cqw 0;">
                            <span style="height: 0.15cqw; width: 2.7cqw; background: rgba(231,200,125,0.78);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.9cqw; color: #E7C87D;">&amp;</span>
                            <span style="height: 0.15cqw; width: 2.7cqw; background: rgba(231,200,125,0.78);"></span>
                        </div>
                        <p class="font-serif-poster font-bold uppercase leading-[1.08] drop-shadow-xs"
                            style="font-size: 3.65cqw; letter-spacing: 0.08em; color: #FFFDF8;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-semibold leading-none drop-shadow-xs"
                            style="margin-top: 1.45cqw; font-size: 1.15cqw; letter-spacing: 0.24em; color: #F3E5AB;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>
                </div>
            @elseif ($adalahIslamiSyari)
                <div class="relative w-full h-full overflow-hidden text-center" style="background: #0E3A36;">
                    <img src="{{ $asetPosterSyari['heroPoster'] }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-center">
                    <div class="absolute z-20 flex flex-col items-center justify-center text-center"
                        style="inset: 19% 18% 49% 18%;">
                        <p class="leading-none drop-shadow-xs" style="font-size: 1.7cqw; color: #F3E5AB;">
                            بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ
                        </p>
                        <p class="uppercase font-bold leading-none drop-shadow-xs"
                            style="margin-top: 0.78cqw; font-size: 0.94cqw; letter-spacing: 0.22em; color: #E6D19C;">
                            Walimatul Ursy
                        </p>
                        <p class="font-serif-poster font-bold uppercase leading-[1.06] drop-shadow-xs"
                            style="margin-top: 0.9cqw; font-size: 3.15cqw; letter-spacing: 0.08em; color: #FFFDF8;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.75cqw]" style="margin: 0.22cqw 0;">
                            <span style="height: 0.15cqw; width: 2.3cqw; background: rgba(230,209,156,0.78);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.55cqw; color: #E6D19C;">&amp;</span>
                            <span style="height: 0.15cqw; width: 2.3cqw; background: rgba(230,209,156,0.78);"></span>
                        </div>
                        <p class="font-serif-poster font-bold uppercase leading-[1.06] drop-shadow-xs"
                            style="font-size: 3.15cqw; letter-spacing: 0.08em; color: #FFFDF8;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-semibold leading-none drop-shadow-xs"
                            style="margin-top: 1cqw; font-size: 1.06cqw; letter-spacing: 0.22em; color: #F3E5AB;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>
                </div>
            @elseif ($adalahIslamicHeavenly)
                <div class="relative w-full h-full overflow-hidden text-center" style="background: #091322;">
                    <img src="{{ $asetPosterHeavenly['heroPoster'] }}" alt="{{ $tema->nama_tema }}"
                        loading="lazy" class="absolute inset-0 w-full h-full object-cover object-center">
                    <div class="absolute z-20 flex flex-col items-center justify-center text-center"
                        style="inset: 20% 24% 46% 24%;">
                        <p class="leading-none drop-shadow-xs" style="font-size: 1.55cqw; color: #F3E5AB;">
                            بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ
                        </p>
                        <p class="uppercase font-bold leading-none drop-shadow-xs"
                            style="margin-top: 0.72cqw; font-size: 0.88cqw; letter-spacing: 0.2em; color: #D9B664;">
                            Walimatul Ursy
                        </p>
                        <p class="font-serif-poster font-bold uppercase leading-[1.06] drop-shadow-xs"
                            style="margin-top: 0.85cqw; font-size: 2.8cqw; letter-spacing: 0.07em; color: #FFFDF8;">
                            {{ $priaPanggilan }}
                        </p>
                        <div class="flex items-center justify-center gap-[0.7cqw]" style="margin: 0.2cqw 0;">
                            <span style="height: 0.14cqw; width: 2.1cqw; background: rgba(217,182,100,0.78);"></span>
                            <span class="font-script leading-none"
                                style="font-size: 2.4cqw; color: #E7C87D;">&amp;</span>
                            <span style="height: 0.14cqw; width: 2.1cqw; background: rgba(217,182,100,0.78);"></span>
                        </div>
                        <p class="font-serif-poster font-bold uppercase leading-[1.06] drop-shadow-xs"
                            style="font-size: 2.8cqw; letter-spacing: 0.07em; color: #FFFDF8;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-semibold leading-none drop-shadow-xs"
                            style="margin-top: 0.95cqw; font-size: 1cqw; letter-spacing: 0.2em; color: #F3E5AB;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>
                </div>
            @else
                <div class="relative w-full h-full overflow-hidden flex flex-col items-center justify-center text-center"
                    style="background: {{ $poster['layar_kiri_bg'] }}; padding: 5.5cqw 2.6cqw 3.4cqw;">
                    @if ($gambarLatarTemaUrl)
                        <img src="{{ $gambarLatarTemaUrl }}" alt="{{ $tema->nama_tema }}" loading="lazy"
                            class="absolute inset-0 w-full h-full object-cover object-center {{ $adalahEditorial ? 'grayscale' : '' }}">
                    @endif
                    <div class="absolute inset-0" style="background: {{ $poster['tengah_scrim'] }};"></div>

                    <div class="relative z-10 w-full" style="color: {{ $poster['tengah_teks'] }};">
                        @if ($adalahIslami)
                            <p class="leading-none opacity-90"
                                style="font-size: 1.9cqw; color: {{ $poster['tengah_aksen'] }}; margin-bottom: 1.2cqw;">
                                بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ
                            </p>
                        @else
                            <div class="mx-auto rounded-full"
                                style="width: 3.8cqw; height: 0.28cqw; background-color: {{ $poster['tengah_aksen'] }}; margin-bottom: 1.4cqw; opacity: 0.8;">
                            </div>
                        @endif

                        <p class="uppercase font-semibold leading-none"
                            style="font-size: 1.15cqw; letter-spacing: 0.18em; color: {{ $poster['tengah_aksen'] }};">
                            {{ $poster['tagline'] }}
                        </p>
                        <p class="font-serif-poster font-bold leading-[1.08]"
                            style="margin-top: 1.3cqw; font-size: 3.95cqw;">
                            {{ $priaPanggilan }}
                        </p>
                        <p class="font-script leading-none"
                            style="margin: 0.35cqw 0; font-size: 3.05cqw; color: {{ $poster['tengah_aksen'] }};">
                            &amp;
                        </p>
                        <p class="font-serif-poster font-bold leading-[1.08]" style="font-size: 3.95cqw;">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="uppercase font-semibold leading-none opacity-85"
                            style="margin-top: 1.8cqw; font-size: 1.2cqw; letter-spacing: 0.22em;">
                            {{ $poster['tanggal_pendek'] }}
                        </p>
                    </div>
                </div>
            @endif
        </x-mockup-iphone>

        <x-mockup-iphone peran="interior" :titanium="$warnaTitanium" :status-gelap="$statusInteriorGelap" :home-gelap="$homeInteriorGelap" :posisi-style="$posisiIphoneKanan"
            z-class="z-10" bayangan="0 2cqw 4cqw rgba(0,0,0,0.36)">
            @if ($adalahEditorialMonokrom)
                <div class="relative w-full h-full overflow-hidden flex flex-col justify-between text-left"
                    style="background-color: #FAF9F6; color: #18181B; padding: 5cqw 2cqw 2.8cqw;">
                    <div class="relative z-10 w-full">
                        <div class="flex items-center justify-between uppercase font-bold leading-none"
                            style="font-size: 0.68cqw; letter-spacing: 0.2em; color: #18181B; padding-bottom: 0.65cqw; border-bottom: 0.15cqw solid #18181B;">
                            <span>01 / DOSSIER</span>
                            <span>THE COUPLE</span>
                        </div>
                        <p class="font-serif-poster uppercase font-bold leading-tight"
                            style="margin-top: 0.75cqw; font-size: 2.05cqw; letter-spacing: 0.05em; color: #18181B;">
                            The Bride
                        </p>
                    </div>

                    <div class="relative z-10 w-full flex flex-col justify-between text-center"
                        style="margin-top: 1cqw; flex: 1; background-color: #141417; color: #FAF9F6; border: 0.16cqw solid #18181B; box-shadow: -0.45cqw 0.45cqw 0 0 #71717A; padding: 1.3cqw 1.25cqw 1.4cqw;">
                        <div class="flex items-center justify-between"
                            style="padding-bottom: 0.65cqw; border-bottom: 0.11cqw solid rgba(255,255,255,0.18);">
                            <img src="{{ $asetPosterEditorial['bingkai'] }}" alt="" aria-hidden="true"
                                loading="lazy" class="invert opacity-85" style="width: 2.15cqw;">
                            <span class="uppercase font-bold leading-none"
                                style="font-size: 0.66cqw; letter-spacing: 0.2em; color: rgba(250,249,246,0.75);">
                                02 / THE BRIDE
                            </span>
                        </div>

                        <div class="mx-auto overflow-hidden bg-black"
                            style="margin-top: 0.95cqw; width: 18.8cqw; height: 25.5cqw; border: 0.16cqw solid rgba(255,255,255,0.58); padding: 0.34cqw;">
                            <img src="{{ $fotoWanitaUrl }}" alt="{{ $wanitaLengkap }}" loading="lazy"
                                class="w-full h-full object-cover object-top grayscale contrast-[1.08]">
                        </div>

                        <div class="w-full" style="margin-top: 0.9cqw;">
                            <p class="font-serif-poster uppercase font-bold leading-none text-white"
                                style="font-size: 2.65cqw; letter-spacing: 0.08em;">
                                {{ $wanitaPanggilan }}
                            </p>
                            <p class="font-semibold truncate w-full leading-tight"
                                style="margin-top: 0.4cqw; font-size: 1cqw; color: rgba(250,249,246,0.92);">
                                {{ $wanitaLengkap }}
                            </p>
                            <div class="inline-flex items-center justify-center uppercase font-bold"
                                style="margin-top: 0.8cqw; padding: 0.34cqw 1.05cqw; font-size: 0.68cqw; letter-spacing: 0.16em; border: 0.12cqw solid rgba(255,255,255,0.52); color: #FAF9F6;">
                                Save The Date &middot; {{ $poster['tanggal_pendek'] }}
                            </div>
                        </div>
                    </div>
                </div>
            @elseif (
                $adalahClassicFloral ||
                    $adalahEnchantedFloral ||
                    $adalahRoseFloral ||
                    $adalahAzureFloral ||
                    $adalahSapphireFloral ||
                    $adalahVintageFloral ||
                    $adalahGoldenFloral ||
                    $adalahAdatJawa ||
                    $adalahJawaEmerald ||
                    $adalahJawaMaroon ||
                    $adalahJawaPusaka ||
                    $adalahJawaNila ||
                    $adalahJawaTentrem ||
                    $adalahBaliDewata ||
                    $adalahMelayuSerumpun ||
                    $adalahAdatBetawi ||
                    $adalahSundaHeritage ||
                    $adalahIslamiSyari ||
                    $adalahIslamicHeavenly ||
                    $adalahLuxuryNoir ||
                    $adalahRoyalIvory ||
                    $adalahBurgundyElegance ||
                    $adalahMidnightElegance ||
                    $adalahEmeraldElegance ||
                    $adalahPearlElegance)
                @php
                    $folderSampulMockup = match (true) {
                        $adalahClassicFloral => 'classic-floral',
                        $adalahEnchantedFloral => 'enchanted-floral',
                        $adalahRoseFloral => 'rose-floral',
                        $adalahAzureFloral => 'azure-floral',
                        $adalahSapphireFloral => 'sapphire-floral',
                        $adalahVintageFloral => 'vintage-floral',
                        $adalahGoldenFloral => 'golden-floral',
                        $adalahAdatJawa => 'adat-jawa',
                        $adalahJawaEmerald => 'jawa-emerald',
                        $adalahJawaMaroon => 'jawa-maroon',
                        $adalahJawaPusaka => 'jawa-pusaka',
                        $adalahJawaNila => 'jawa-nila',
                        $adalahJawaTentrem => 'jawa-tentrem',
                        $adalahBaliDewata => 'bali-dewata',
                        $adalahMelayuSerumpun => 'melayu-serumpun',
                        $adalahAdatBetawi => 'adat-betawi',
                        $adalahIslamiSyari => 'islami-syari',
                        $adalahIslamicHeavenly => 'islamic-heavenly',
                        $adalahLuxuryNoir => 'luxury-noir',
                        $adalahRoyalIvory => 'royal-ivory',
                        $adalahBurgundyElegance => 'burgundy-elegance',
                        $adalahMidnightElegance => 'midnight-elegance',
                        $adalahEmeraldElegance => 'emerald-elegance',
                        $adalahPearlElegance => 'pearl-elegance',
                        default => 'sunda-heritage',
                    };
                    $versiSampulMockup = $adalahSapphireFloral ? '2' : '1';
                    $urlSampulMockup = asset("aset-tema/{$folderSampulMockup}/sampul-mockup.webp?v={$versiSampulMockup}");
                @endphp

                {{-- Tangkapan layar asli sampul depan tema (100% identik dengan _sampul.blade.php) --}}
                <div class="relative w-full h-full overflow-hidden bg-[#141416]">
                    <img src="{{ $urlSampulMockup }}" alt="Sampul {{ $tema->nama_tema }}" loading="lazy"
                        decoding="async" class="w-full h-full object-cover object-top">
                </div>
            @else
                <div class="relative w-full h-full overflow-hidden flex flex-col items-center justify-between text-center"
                    style="background-color: {{ $poster['kanan_bg'] }}; color: {{ $poster['kanan_teks'] }}; padding: 5.2cqw 2cqw 3cqw;">
                    @if ($gambarLatarTemaUrl)
                        <img src="{{ $gambarLatarTemaUrl }}" alt="" aria-hidden="true" loading="lazy"
                            class="pointer-events-none absolute inset-0 w-full h-full object-cover {{ $poster['gelap'] ? 'opacity-20' : 'opacity-12' }} {{ $adalahEditorial ? 'grayscale' : '' }}">
                    @endif

                    <div class="relative z-10 w-full">
                        <p class="{{ $adalahEditorial ? 'font-serif-poster uppercase tracking-[0.14em] font-semibold' : 'font-script' }} leading-[1.12]"
                            style="font-size: {{ $adalahEditorial ? '2.1cqw' : '3.15cqw' }};">
                            We Are<br>Getting Married!
                        </p>
                    </div>

                    <div class="relative z-10 overflow-hidden shadow-md"
                        style="width: 19cqw; height: 27cqw; border-radius: {{ $adalahEditorial ? '0.6cqw' : '999px' }}; border: 0.34cqw solid {{ $poster['tengah_aksen'] }};">
                        <img src="{{ $fotoCoupleUrl }}"
                            alt="Pasangan {{ $priaPanggilan }} &amp; {{ $wanitaPanggilan }}" loading="lazy"
                            class="w-full h-full object-cover object-top {{ $adalahEditorial ? 'grayscale' : '' }}">
                    </div>

                    <div class="relative z-10 w-full">
                        <p class="font-script leading-none"
                            style="font-size: 3.15cqw; color: {{ $poster['tengah_aksen'] }};">
                            {{ $wanitaPanggilan }}
                        </p>
                        <p class="font-bold truncate leading-tight" style="margin-top: 0.35cqw; font-size: 1.35cqw;">
                            {{ $wanitaLengkap }}
                        </p>
                        <div class="inline-flex items-center justify-center uppercase font-bold"
                            style="margin-top: 0.7cqw; padding: 0.34cqw 1.2cqw; font-size: 0.74cqw; letter-spacing: 0.14em; border-radius: 9999px; border: 0.13cqw solid {{ $poster['tengah_aksen'] }}88;">
                            Save The Date &middot; {{ $poster['tanggal_pendek'] }}
                        </div>
                    </div>
                </div>
            @endif
        </x-mockup-iphone>
    </div>
</div>

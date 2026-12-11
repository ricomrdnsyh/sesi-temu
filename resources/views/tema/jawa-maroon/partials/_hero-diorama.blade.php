@php
    $pakaiVideoHeroMaroon = empty($urlFotoLatarCustom) && (! empty($asetMaroon['videoHeroWebm']) || ! empty($asetMaroon['videoHeroMp4']));
@endphp

<section
    data-diorama-3d="{{ $tierAktif }}"
    class="maroon-hero-layar-penuh {{ $tampilBarDemo ? 'dengan-bar-demo' : '' }} relative w-full overflow-hidden diorama-panggung-3d bg-[#380C18]"
>
    <div
        class="relative w-full h-full diorama-kamera-3d"
        @if ($pakaiVideoHeroMaroon)
            :class="!videoHeroGagal ? 'maroon-kamera-video-aktif' : ''"
        @endif
    >
        {{-- Fallback statis ringan (aktif saat latar custom, gagal muat video, atau mode hemat data/2G) --}}
        <div
            class="absolute inset-0 w-full h-full {{ $pakaiVideoHeroMaroon ? 'z-0' : 'z-10' }}"
            @if ($pakaiVideoHeroMaroon)
                x-show="videoHeroGagal"
                x-cloak
            @endif
        >
            <img
                src="{{ $urlFotoLatarCustom ?: $asetMaroon['heroPoster'] }}"
                alt="Latar Panggung Jawa Maroon Agung"
                @if ($pakaiVideoHeroMaroon) loading="lazy" decoding="async" @endif
                class="w-full h-full object-cover object-center"
            >
            @if (!empty($urlFotoLatarCustom))
                <div
                    aria-hidden="true"
                    class="pointer-events-none absolute inset-x-[13%] top-[14%] bottom-[28%] rounded-[50%] border border-[#E5C57B]/65 bg-[#380C18]/74 shadow-[inset_0_0_40px_rgba(229,197,123,0.22)]"
                ></div>
            @endif
        </div>

        @if ($pakaiVideoHeroMaroon)
            <video
                x-ref="heroVideo"
                x-show="!videoHeroGagal"
                data-start-at="0"
                data-motion-lead="950"
                data-playback-rate="1.15"
                data-reveal-at="11.5"
                data-settled-at="16.5"
                data-respect-save-data="1"
                data-lazy-video="1"
                muted
                playsinline
                webkit-playsinline
                disablepictureinpicture
                disableremoteplayback
                preload="metadata"
                x-on:timeupdate="pantauVideoHero($event)"
                x-on:ended="selesaiVideoHero()"
                x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;"
                style="transform: translateZ(0);"
                class="absolute inset-0 z-10 w-full h-full object-cover object-center bg-[#380C18] pointer-events-none select-none"
            >
                @if (!empty($asetMaroon['videoHeroMp4']))
                    <source src="{{ $asetMaroon['videoHeroMp4'] }}" type="video/mp4">
                @endif
                @if (!empty($asetMaroon['videoHeroWebm']))
                    <source
                        src="{{ $asetMaroon['videoHeroWebm'] }}"
                        type="video/webm"
                        x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;"
                    >
                @endif
            </video>
            @if (!empty($asetMaroon['heroAkhirHd']))
                <img
                    src="{{ $asetMaroon['heroAkhirHd'] }}"
                    alt=""
                    aria-hidden="true"
                    x-show="videoHeroSelesai && !videoHeroGagal"
                    x-transition.opacity.duration.500ms
                    x-cloak
                    decoding="async"
                    class="absolute inset-0 z-[11] w-full h-full object-cover object-center pointer-events-none select-none"
                >
            @endif
        @endif

        {{-- Blok teks pasangan presisi di ruang langit Kawung krem-cerah di atas atap Joglo Maroon --}}
        <div
            class="absolute inset-x-[17%] top-[16%] bottom-[47%] z-20 flex flex-col items-center justify-center text-center px-3 adat-hero-teks"
            style="{{ empty($urlFotoLatarCustom) ? '--adat-pendar: rgba(255, 250, 244, 0.44); --adat-kilau: rgba(255, 240, 198, 0.48);' : '--adat-pendar: rgba(229, 197, 123, 0.24); --adat-kilau: rgba(246, 230, 184, 0.36);' }}"
            :class="({{ $pakaiVideoHeroMaroon ? 'undanganTerbuka && (teksHeroTampil || videoHeroGagal)' : 'undanganTerbuka' }}) ? ('adat-hero-teks-aktif' + ({{ $pakaiVideoHeroMaroon ? 'videoHeroGagal' : 'true' }} ? ' adat-hero-teks-jeda' : '')) : 'adat-hero-teks-diam'"
        >
            <div aria-hidden="true" class="pointer-events-none absolute -inset-x-6 -inset-y-4 rounded-[999px] adat-hero-pendar"></div>
            @if (empty($urlFotoLatarCustom))
                <div class="relative z-10 space-y-1.5 drop-shadow-[0_2px_12px_rgba(255,250,244,0.92)]">
                    <p class="font-serif italic font-semibold text-base sm:text-lg tracking-[0.08em] text-[#7D2339] leading-tight adat-hero-eyebrow">
                        The Wedding of
                    </p>

                    <h2 class="relative font-serif text-[2.05rem] sm:text-[2.45rem] font-bold uppercase tracking-[0.11em] leading-[1.04] text-[#4A1120]">
                        <span aria-hidden="true" class="pointer-events-none absolute -inset-x-6 -inset-y-3 z-10 overflow-hidden adat-hero-kilau-wadah">
                            <span class="block h-full w-1/2 adat-hero-kilau-sapu"></span>
                        </span>
                        <span class="block adat-hero-nama-pria">{{ $undangan->nama_panggilan_pria }}</span>
                        <span class="my-0.5 flex items-center justify-center gap-2.5">
                            <span aria-hidden="true" class="h-px w-7 bg-[#8C6323]/80 adat-hero-garis-kiri"></span>
                            <span class="font-kaligrafi normal-case text-2xl text-[#8C6323] leading-none adat-hero-amp">&amp;</span>
                            <span aria-hidden="true" class="h-px w-7 bg-[#8C6323]/80 adat-hero-garis-kanan"></span>
                        </span>
                        <span class="block adat-hero-nama-wanita">{{ $undangan->nama_panggilan_wanita }}</span>
                    </h2>

                    <div class="pt-1.5 flex flex-col items-center gap-1 adat-hero-info">
                        <p class="inline-flex items-center rounded-full bg-[#4A1120]/88 border border-[#E5C57B]/75 px-3.5 py-0.5 text-[10px] font-semibold tracking-[0.28em] text-[#FCF7F1] shadow-sm">
                            {{ $tanggalTitik }}
                        </p>
                        <p class="text-[10px] font-semibold tracking-[0.16em] text-[#5D1729]">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>

                    <div aria-hidden="true" class="pt-1.5 flex flex-col items-center gap-1 adat-hero-gulir">
                        <div class="w-4 h-7 rounded-full border-[1.5px] border-[#4A1120]/75 bg-[#FCF7F1]/45 flex justify-center pt-1.5">
                            <span class="w-1 h-1.5 rounded-full bg-[#4A1120] animasi-gulir-roda"></span>
                        </div>
                    </div>
                </div>
            @else
                <div class="relative z-10 space-y-1.5 drop-shadow-[0_3px_14px_rgba(24,4,9,0.82)]">
                    <p class="font-serif italic font-medium text-lg sm:text-xl tracking-[0.06em] text-[#FCF7F1] leading-tight adat-hero-eyebrow">
                        The Wedding of
                    </p>
                    <h2 class="relative font-serif text-[2rem] sm:text-[2.4rem] font-semibold uppercase tracking-[0.12em] leading-[1.06] text-[#F6E6B8]">
                        <span aria-hidden="true" class="pointer-events-none absolute -inset-x-6 -inset-y-3 z-10 overflow-hidden adat-hero-kilau-wadah">
                            <span class="block h-full w-1/2 adat-hero-kilau-sapu"></span>
                        </span>
                        <span class="block adat-hero-nama-pria">{{ $undangan->nama_panggilan_pria }}</span>
                        <span class="my-0.5 flex items-center justify-center gap-2.5">
                            <span aria-hidden="true" class="h-px w-7 bg-[#E5C57B]/80 adat-hero-garis-kiri"></span>
                            <span class="font-kaligrafi normal-case text-2xl text-[#E5C57B] leading-none adat-hero-amp">&amp;</span>
                            <span aria-hidden="true" class="h-px w-7 bg-[#E5C57B]/80 adat-hero-garis-kanan"></span>
                        </span>
                        <span class="block adat-hero-nama-wanita">{{ $undangan->nama_panggilan_wanita }}</span>
                    </h2>
                    <div class="space-y-1 pt-1.5 adat-hero-info">
                        <p class="text-[11px] font-semibold tracking-[0.34em] text-[#FCF7F1]">
                            {{ $tanggalTitik }}
                        </p>
                        <p class="text-[10.5px] font-medium tracking-[0.16em] text-[#F6E6B8]/95">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>
                </div>
            @endif
        </div>

        @if ($pakaiVideoHeroMaroon)
            <button
                type="button"
                x-show="undanganTerbuka && videoHeroSelesai && !videoHeroGagal"
                x-cloak
                x-transition.opacity.duration.400ms
                @click="putarUlangVideoHero()"
                title="Putar ulang animasi pembuka"
                aria-label="Putar ulang animasi pembuka"
                class="absolute bottom-5 left-4 z-30 inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#260710]/78 backdrop-blur-md border border-[#E5C57B]/65 text-[#F6E6B8] shadow-md hover:bg-[#4A1120] active:scale-95 transition cursor-pointer"
            >
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
                    <path d="M3 3v5h5"/>
                </svg>
            </button>
        @endif

        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 bottom-0 h-14 z-20"
            style="background: linear-gradient(180deg, transparent 0%, rgba(56,12,24,0.52) 55%, #380C18 100%);"
        ></div>
    </div>
</section>

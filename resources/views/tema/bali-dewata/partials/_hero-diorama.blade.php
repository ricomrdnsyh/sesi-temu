@php
    $pakaiVideoHeroBali = empty($urlFotoLatarCustom) && (! empty($asetBali['videoHeroWebm']) || ! empty($asetBali['videoHeroMp4']));
@endphp

<section
    data-diorama-3d="{{ $tierAktif }}"
    class="bali-hero-layar-penuh {{ $tampilBarDemo ? 'dengan-bar-demo' : '' }} relative w-full overflow-hidden diorama-panggung-3d bg-[#3A1C33]"
>
    <div
        class="relative w-full h-full diorama-kamera-3d"
        @if ($pakaiVideoHeroBali)
            :class="!videoHeroGagal ? 'bali-kamera-video-aktif' : ''"
        @endif
    >
        {{-- Fallback statis ringan (aktif saat latar custom, gagal muat video, atau mode hemat data/2G) --}}
        <div
            class="absolute inset-0 w-full h-full {{ $pakaiVideoHeroBali ? 'z-0' : 'z-10' }}"
            @if ($pakaiVideoHeroBali)
                x-show="videoHeroGagal"
                x-cloak
            @endif
        >
            <img
                src="{{ $urlFotoLatarCustom ?: $asetBali['heroPoster'] }}"
                alt="Latar Panggung Bali Dewata"
                @if ($pakaiVideoHeroBali) loading="lazy" decoding="async" @endif
                class="w-full h-full object-cover object-center"
            >
            @if (!empty($urlFotoLatarCustom))
                <div
                    aria-hidden="true"
                    class="pointer-events-none absolute inset-x-[15%] top-[15%] bottom-[34%] rounded-t-[6rem] rounded-b-[2rem] border-2 border-[#E8CE82]/85 bg-[#2B1526]/74 backdrop-blur-sm shadow-[inset_0_0_32px_rgba(14,5,12,0.4)]"
                ></div>
            @endif
        </div>

        @if ($pakaiVideoHeroBali)
            <video
                x-ref="heroVideo"
                x-show="!videoHeroGagal"
                data-start-at="0"
                data-motion-lead="850"
                data-playback-rate="1.28"
                data-reveal-at="14.2"
                data-settled-at="17.2"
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
                class="absolute inset-0 z-10 w-full h-full object-cover object-center bg-[#3A1C33] pointer-events-none select-none"
            >
                @if (!empty($asetBali['videoHeroMp4']))
                    <source src="{{ $asetBali['videoHeroMp4'] }}" type="video/mp4">
                @endif
                @if (!empty($asetBali['videoHeroWebm']))
                    <source
                        src="{{ $asetBali['videoHeroWebm'] }}"
                        type="video/webm"
                        x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;"
                    >
                @endif
            </video>
            @if (!empty($asetBali['heroAkhirHd']))
                <img
                    src="{{ $asetBali['heroAkhirHd'] }}"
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

        {{-- Blok teks pasangan presisi di dalam bingkai ukiran emas Patra Bali (video settled frame) --}}
        <div
            class="absolute inset-x-[19%] top-[16.5%] bottom-[36%] z-20 flex flex-col items-center justify-center text-center px-3 adat-hero-teks"
            style="--adat-pendar: rgba(43, 21, 38, 0.56); --adat-kilau: rgba(232, 206, 130, 0.44);"
            :class="({{ $pakaiVideoHeroBali ? 'undanganTerbuka && (teksHeroTampil || videoHeroGagal)' : 'undanganTerbuka' }}) ? ('adat-hero-teks-aktif' + ({{ $pakaiVideoHeroBali ? 'videoHeroGagal' : 'true' }} ? ' adat-hero-teks-jeda' : '')) : 'adat-hero-teks-diam'"
        >
            <div aria-hidden="true" class="pointer-events-none absolute -inset-x-4 -inset-y-3 rounded-[2rem] adat-hero-pendar"></div>
            <div class="relative z-10 space-y-2 drop-shadow-[0_3px_14px_rgba(22,8,19,0.92)]">
                <div class="space-y-1 adat-hero-eyebrow">
                    <div aria-hidden="true" class="flex items-center justify-center gap-2">
                        <span class="h-px w-6 bg-gradient-to-r from-transparent to-[#F0DA96]/90"></span>
                        <span class="w-1.5 h-1.5 rotate-45 bg-[#F0DA96]"></span>
                        <span class="h-px w-6 bg-gradient-to-l from-transparent to-[#F0DA96]/90"></span>
                    </div>

                    <p class="font-kaligrafi text-[1.45rem] sm:text-[1.7rem] tracking-[0.02em] text-[#F0DA96] leading-tight">
                        The Wedding of
                    </p>
                </div>

                <h2 class="relative font-serif text-[2rem] sm:text-[2.3rem] font-semibold uppercase tracking-[0.12em] leading-[1.06] text-[#FFFBF5]">
                    <span aria-hidden="true" class="pointer-events-none absolute -inset-x-6 -inset-y-3 z-10 overflow-hidden adat-hero-kilau-wadah">
                        <span class="block h-full w-1/2 adat-hero-kilau-sapu"></span>
                    </span>
                    <span class="block adat-hero-nama-pria">{{ $undangan->nama_panggilan_pria }}</span>
                    <span class="my-0.5 flex items-center justify-center gap-2.5">
                        <span aria-hidden="true" class="h-px w-7 bg-[#E8CE82]/85 adat-hero-garis-kiri"></span>
                        <span class="font-kaligrafi normal-case tracking-normal text-2xl sm:text-[1.85rem] text-[#F0DA96] leading-none adat-hero-amp">&amp;</span>
                        <span aria-hidden="true" class="h-px w-7 bg-[#E8CE82]/85 adat-hero-garis-kanan"></span>
                    </span>
                    <span class="block adat-hero-nama-wanita">{{ $undangan->nama_panggilan_wanita }}</span>
                </h2>

                <div class="pt-1.5 flex flex-col items-center gap-1.5 adat-hero-info">
                    <p class="inline-flex items-center rounded-full bg-[#2B1526]/86 border border-[#E8CE82]/85 px-3.5 py-0.5 text-[10px] font-semibold tracking-[0.26em] text-[#F0DA96] shadow-md">
                        {{ $tanggalTitik }}
                    </p>
                    <p class="text-[10px] font-semibold tracking-[0.18em] text-[#FBF6FA]/95">
                        {{ $hashtagPasangan }}
                    </p>
                </div>

                <div aria-hidden="true" class="pt-1.5 flex flex-col items-center gap-1 adat-hero-gulir">
                    <div class="w-4 h-7 rounded-full border-[1.5px] border-[#F0DA96]/85 bg-[#2B1526]/55 flex justify-center pt-1.5">
                        <span class="w-1 h-1.5 rounded-full bg-[#F0DA96] animasi-gulir-roda"></span>
                    </div>
                </div>
            </div>
        </div>

        @if ($pakaiVideoHeroBali)
            <button
                type="button"
                x-show="undanganTerbuka && videoHeroSelesai && !videoHeroGagal"
                x-cloak
                x-transition.opacity.duration.400ms
                @click="putarUlangVideoHero()"
                title="Putar ulang animasi pembuka"
                aria-label="Putar ulang animasi pembuka"
                class="absolute bottom-5 left-4 z-30 inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#2B1526]/88 backdrop-blur-md border border-[#E8CE82]/80 text-[#F0DA96] shadow-md hover:bg-[#5C3450] active:scale-95 transition cursor-pointer"
            >
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
                    <path d="M3 3v5h5"/>
                </svg>
            </button>
        @endif

        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 bottom-0 h-16 z-20"
            style="background: linear-gradient(180deg, transparent 0%, rgba(250,243,248,0.68) 58%, #FAF3F8 100%);"
        ></div>
    </div>
</section>

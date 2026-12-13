@php
    $pakaiVideoHeroMelayu = empty($urlFotoLatarCustom) && (! empty($asetMelayu['videoHeroWebm']) || ! empty($asetMelayu['videoHeroMp4']));
@endphp

<section
    data-diorama-3d="{{ $tierAktif }}"
    class="melayu-hero-layar-penuh {{ $tampilBarDemo ? 'dengan-bar-demo' : '' }} relative w-full overflow-hidden diorama-panggung-3d bg-[#F6EFE2]"
>
    <div
        class="relative w-full h-full diorama-kamera-3d"
        @if ($pakaiVideoHeroMelayu)
            :class="!videoHeroGagal ? 'melayu-kamera-video-aktif' : ''"
        @endif
    >
        {{-- Fallback statis ringan (aktif saat latar custom, gagal muat video, atau mode hemat data/2G) --}}
        <div
            class="absolute inset-0 w-full h-full {{ $pakaiVideoHeroMelayu ? 'z-0' : 'z-10' }}"
            @if ($pakaiVideoHeroMelayu)
                x-show="videoHeroGagal"
                x-cloak
            @endif
        >
            <img
                src="{{ $urlFotoLatarCustom ?: $asetMelayu['heroPoster'] }}"
                alt="Latar Panggung Melayu Serumpun"
                @if ($pakaiVideoHeroMelayu) loading="lazy" decoding="async" @endif
                class="w-full h-full object-cover object-center"
            >
            @if (!empty($urlFotoLatarCustom))
                <div
                    aria-hidden="true"
                    class="pointer-events-none absolute inset-x-[15%] top-[14%] bottom-[38%] rounded-[2rem] border-2 border-[#D9A73E]/85 bg-[#FCF8F0]/86 backdrop-blur-sm shadow-[inset_0_0_32px_rgba(84,22,13,0.12)]"
                ></div>
            @endif
        </div>

        @if ($pakaiVideoHeroMelayu)
            <video
                x-ref="heroVideo"
                x-show="!videoHeroGagal"
                data-start-at="0"
                data-motion-lead="850"
                data-playback-rate="1.25"
                data-reveal-at="14.2"
                data-settled-at="17.6"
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
                class="absolute inset-0 z-10 w-full h-full object-cover object-center bg-[#F6EFE2] pointer-events-none select-none"
            >
                @if (!empty($asetMelayu['videoHeroMp4']))
                    <source src="{{ $asetMelayu['videoHeroMp4'] }}" type="video/mp4">
                @endif
                @if (!empty($asetMelayu['videoHeroWebm']))
                    <source
                        src="{{ $asetMelayu['videoHeroWebm'] }}"
                        type="video/webm"
                        x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;"
                    >
                @endif
            </video>
            @if (!empty($asetMelayu['heroAkhirHd']))
                <img
                    src="{{ $asetMelayu['heroAkhirHd'] }}"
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

        {{-- Blok teks pasangan presisi di dalam bingkai lengkung Balai Melayu putih-emas (settled frame video) --}}
        <div
            class="absolute inset-x-[17%] top-[14%] bottom-[38.5%] z-20 flex flex-col items-center justify-center text-center px-3 adat-hero-teks"
            style="--adat-pendar: rgba(252, 248, 240, 0.56); --adat-kilau: rgba(217, 167, 62, 0.36);"
            :class="({{ $pakaiVideoHeroMelayu ? 'undanganTerbuka && (teksHeroTampil || videoHeroGagal)' : 'undanganTerbuka' }}) ? ('adat-hero-teks-aktif' + ({{ $pakaiVideoHeroMelayu ? 'videoHeroGagal' : 'true' }} ? ' adat-hero-teks-jeda' : '')) : 'adat-hero-teks-diam'"
        >
            <div aria-hidden="true" class="pointer-events-none absolute -inset-x-4 -inset-y-3 rounded-[2rem] adat-hero-pendar"></div>
            <div class="relative z-10 space-y-2 drop-shadow-[0_2px_10px_rgba(255,253,248,0.92)]">
                <div class="space-y-1 adat-hero-eyebrow">
                    <div aria-hidden="true" class="flex items-center justify-center gap-2">
                        <span class="h-px w-6 bg-gradient-to-r from-transparent to-[#C9962E]/90"></span>
                        <span class="w-1.5 h-1.5 rotate-45 bg-[#234B36]"></span>
                        <span class="h-px w-6 bg-gradient-to-l from-transparent to-[#C9962E]/90"></span>
                    </div>

                    <p class="font-serif italic font-semibold text-[15px] sm:text-[17px] tracking-[0.06em] text-[#234B36] leading-tight">
                        The Wedding of
                    </p>
                </div>

                <h2 class="relative font-serif text-[2.05rem] sm:text-[2.38rem] font-bold uppercase tracking-[0.09em] leading-[1.06] text-[#5E1910]">
                    <span aria-hidden="true" class="pointer-events-none absolute -inset-x-6 -inset-y-3 z-10 overflow-hidden adat-hero-kilau-wadah">
                        <span class="block h-full w-1/2 adat-hero-kilau-sapu"></span>
                    </span>
                    <span class="block adat-hero-nama-pria">{{ $undangan->nama_panggilan_pria }}</span>
                    <span class="my-0.5 flex items-center justify-center gap-2.5">
                        <span aria-hidden="true" class="h-px w-7 bg-[#C9962E]/90 adat-hero-garis-kiri"></span>
                        <span class="font-kaligrafi normal-case tracking-normal text-2xl sm:text-[1.85rem] text-[#B88628] leading-none adat-hero-amp">&amp;</span>
                        <span aria-hidden="true" class="h-px w-7 bg-[#C9962E]/90 adat-hero-garis-kanan"></span>
                    </span>
                    <span class="block adat-hero-nama-wanita">{{ $undangan->nama_panggilan_wanita }}</span>
                </h2>

                <div class="pt-1 flex flex-col items-center gap-1.5 adat-hero-info">
                    <p class="inline-flex items-center rounded-full bg-[#6E1F14] border border-[#F0CF7B]/90 px-3.5 py-0.5 text-[10px] font-semibold tracking-[0.26em] text-[#F5DC93] shadow-sm">
                        {{ $tanggalTitik }}
                    </p>
                    <p class="text-[10px] font-semibold tracking-[0.18em] text-[#5E1910]/88">
                        {{ $hashtagPasangan }}
                    </p>
                </div>

                <div aria-hidden="true" class="pt-1 flex flex-col items-center gap-1 adat-hero-gulir">
                    <div class="w-4 h-7 rounded-full border-[1.5px] border-[#6E1F14]/75 bg-[#FCF8F0]/75 flex justify-center pt-1.5">
                        <span class="w-1 h-1.5 rounded-full bg-[#6E1F14] animasi-gulir-roda"></span>
                    </div>
                </div>
            </div>
        </div>

        @if ($pakaiVideoHeroMelayu)
            <button
                type="button"
                x-show="undanganTerbuka && videoHeroSelesai && !videoHeroGagal"
                x-cloak
                x-transition.opacity.duration.400ms
                @click="putarUlangVideoHero()"
                title="Putar ulang animasi pembuka"
                aria-label="Putar ulang animasi pembuka"
                class="absolute bottom-5 left-4 z-30 inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#54160D]/88 backdrop-blur-md border border-[#F0CF7B]/85 text-[#F5DC93] shadow-md hover:bg-[#6E1F14] active:scale-95 transition cursor-pointer"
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
            style="background: linear-gradient(180deg, transparent 0%, rgba(252,248,240,0.72) 58%, #FCF8F0 100%);"
        ></div>
    </div>
</section>

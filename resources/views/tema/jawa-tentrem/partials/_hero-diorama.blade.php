@php
    $pakaiVideoHeroTentrem = empty($urlFotoLatarCustom) && (! empty($asetTentrem['videoHeroWebm']) || ! empty($asetTentrem['videoHeroMp4']));
@endphp

<section
    data-diorama-3d="{{ $tierAktif }}"
    class="tentrem-hero-layar-penuh {{ $tampilBarDemo ? 'dengan-bar-demo' : '' }} relative w-full overflow-hidden diorama-panggung-3d bg-[#F4ECDC]"
>
    <div
        class="relative w-full h-full diorama-kamera-3d"
        @if ($pakaiVideoHeroTentrem)
            :class="!videoHeroGagal ? 'tentrem-kamera-video-aktif' : ''"
        @endif
    >
        {{-- Fallback statis ringan (aktif saat latar custom, gagal muat video, atau mode hemat data/2G) --}}
        <div
            class="absolute inset-0 w-full h-full {{ $pakaiVideoHeroTentrem ? 'z-0' : 'z-10' }}"
            @if ($pakaiVideoHeroTentrem)
                x-show="videoHeroGagal"
                x-cloak
            @endif
        >
            <img
                src="{{ $urlFotoLatarCustom ?: $asetTentrem['heroPoster'] }}"
                alt="Latar Panggung Jawa Tentrem"
                @if ($pakaiVideoHeroTentrem) loading="lazy" decoding="async" @endif
                class="w-full h-full object-cover object-center"
            >
            @if (!empty($urlFotoLatarCustom))
                <div
                    aria-hidden="true"
                    class="pointer-events-none absolute inset-x-[13%] top-[14%] bottom-[17%] rounded-[2rem] border-2 border-[#7A1D26]/85 bg-[#FAF4E6]/86 backdrop-blur-sm shadow-[inset_0_0_32px_rgba(40,51,35,0.12)]"
                ></div>
            @endif
        </div>

        @if ($pakaiVideoHeroTentrem)
            <video
                x-ref="heroVideo"
                x-show="!videoHeroGagal"
                data-start-at="0"
                data-motion-lead="900"
                data-playback-rate="1.15"
                data-reveal-at="7.2"
                data-settled-at="10.2"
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
                class="absolute inset-0 z-10 w-full h-full object-cover object-center bg-[#F4ECDC] pointer-events-none select-none"
            >
                @if (!empty($asetTentrem['videoHeroMp4']))
                    <source src="{{ $asetTentrem['videoHeroMp4'] }}" type="video/mp4">
                @endif
                @if (!empty($asetTentrem['videoHeroWebm']))
                    <source
                        src="{{ $asetTentrem['videoHeroWebm'] }}"
                        type="video/webm"
                        x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;"
                    >
                @endif
            </video>
            @if (!empty($asetTentrem['heroAkhirHd']))
                <img
                    src="{{ $asetTentrem['heroAkhirHd'] }}"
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

        {{-- Blok teks pasangan presisi di dalam bingkai kartus gading bergaris crimson video Jawa Tentrem --}}
        <div
            class="absolute inset-x-[17%] top-[19%] bottom-[21%] z-20 flex flex-col items-center justify-center text-center px-3 adat-hero-teks"
            style="--adat-pendar: rgba(250, 244, 230, 0.52); --adat-kilau: rgba(185, 141, 79, 0.36);"
            :class="({{ $pakaiVideoHeroTentrem ? 'undanganTerbuka && (teksHeroTampil || videoHeroGagal)' : 'undanganTerbuka' }}) ? ('adat-hero-teks-aktif' + ({{ $pakaiVideoHeroTentrem ? 'videoHeroGagal' : 'true' }} ? ' adat-hero-teks-jeda' : '')) : 'adat-hero-teks-diam'"
        >
            <div aria-hidden="true" class="pointer-events-none absolute -inset-x-4 -inset-y-3 rounded-[2rem] adat-hero-pendar"></div>
            <div class="relative z-10 space-y-2 drop-shadow-[0_2px_10px_rgba(250,244,230,0.92)]">
                <div class="space-y-1.5 adat-hero-eyebrow">
                    <div aria-hidden="true" class="flex items-center justify-center gap-2">
                        <span class="h-px w-6 bg-gradient-to-r from-transparent to-[#7A1D26]/80"></span>
                        <span class="w-1.5 h-1.5 rotate-45 bg-[#7A1D26]"></span>
                        <span class="h-px w-6 bg-gradient-to-l from-transparent to-[#7A1D26]/80"></span>
                    </div>

                    <p class="font-serif italic font-semibold text-base sm:text-lg tracking-[0.06em] text-[#7A1D26] leading-tight">
                        The Wedding of
                    </p>
                </div>

                <h2 class="relative font-serif text-[2.05rem] sm:text-[2.4rem] font-bold uppercase tracking-[0.1em] leading-[1.06] text-[#24321F]">
                    <span aria-hidden="true" class="pointer-events-none absolute -inset-x-6 -inset-y-3 z-10 overflow-hidden adat-hero-kilau-wadah">
                        <span class="block h-full w-1/2 adat-hero-kilau-sapu"></span>
                    </span>
                    <span class="block adat-hero-nama-pria">{{ $undangan->nama_panggilan_pria }}</span>
                    <span class="my-0.5 flex items-center justify-center gap-2.5">
                        <span aria-hidden="true" class="h-px w-7 bg-[#8C7558]/85 adat-hero-garis-kiri"></span>
                        <span class="font-kaligrafi normal-case text-2xl sm:text-[1.75rem] text-[#7A1D26] leading-none adat-hero-amp">&amp;</span>
                        <span aria-hidden="true" class="h-px w-7 bg-[#8C7558]/85 adat-hero-garis-kanan"></span>
                    </span>
                    <span class="block adat-hero-nama-wanita">{{ $undangan->nama_panggilan_wanita }}</span>
                </h2>

                <div class="pt-1.5 flex flex-col items-center gap-1.5 adat-hero-info">
                    <p class="inline-flex items-center rounded-full bg-[#7A1D26]/92 border border-[#E6CDA2]/85 px-3.5 py-0.5 text-[10px] font-semibold tracking-[0.26em] text-[#FAF4E6] shadow-sm">
                        {{ $tanggalTitik }}
                    </p>
                    <p class="text-[10px] font-semibold tracking-[0.18em] text-[#3B4C33]">
                        {{ $hashtagPasangan }}
                    </p>
                </div>

                <div aria-hidden="true" class="pt-2 flex flex-col items-center gap-1 adat-hero-gulir">
                    <div class="w-4 h-7 rounded-full border-[1.5px] border-[#3B4C33]/75 bg-[#FAF4E6]/75 flex justify-center pt-1.5">
                        <span class="w-1 h-1.5 rounded-full bg-[#7A1D26] animasi-gulir-roda"></span>
                    </div>
                </div>
            </div>
        </div>

        @if ($pakaiVideoHeroTentrem)
            <button
                type="button"
                x-show="undanganTerbuka && videoHeroSelesai && !videoHeroGagal"
                x-cloak
                x-transition.opacity.duration.400ms
                @click="putarUlangVideoHero()"
                title="Putar ulang animasi pembuka"
                aria-label="Putar ulang animasi pembuka"
                class="absolute bottom-5 left-4 z-30 inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#24321F]/88 backdrop-blur-md border border-[#E6CDA2]/80 text-[#FAF4E6] shadow-md hover:bg-[#7A1D26] active:scale-95 transition cursor-pointer"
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
            style="background: linear-gradient(180deg, transparent 0%, rgba(247,241,227,0.68) 55%, #F7F1E3 100%);"
        ></div>
    </div>
</section>

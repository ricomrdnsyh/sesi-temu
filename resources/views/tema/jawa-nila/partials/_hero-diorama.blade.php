@php
    $pakaiVideoHeroNila = empty($urlFotoLatarCustom) && (! empty($asetNila['videoHeroWebm']) || ! empty($asetNila['videoHeroMp4']));
@endphp

<section
    data-diorama-3d="{{ $tierAktif }}"
    class="nila-hero-layar-penuh {{ $tampilBarDemo ? 'dengan-bar-demo' : '' }} relative w-full overflow-hidden diorama-panggung-3d bg-[#E6EFF6]"
>
    <div
        class="relative w-full h-full diorama-kamera-3d"
        @if ($pakaiVideoHeroNila)
            :class="!videoHeroGagal ? 'nila-kamera-video-aktif' : ''"
        @endif
    >
        {{-- Fallback statis ringan (aktif saat latar custom, gagal muat video, atau mode hemat data/2G) --}}
        <div
            class="absolute inset-0 w-full h-full {{ $pakaiVideoHeroNila ? 'z-0' : 'z-10' }}"
            @if ($pakaiVideoHeroNila)
                x-show="videoHeroGagal"
                x-cloak
            @endif
        >
            <img
                src="{{ $urlFotoLatarCustom ?: $asetNila['heroPoster'] }}"
                alt="Latar Panggung Jawa Nila"
                @if ($pakaiVideoHeroNila) loading="lazy" decoding="async" @endif
                class="w-full h-full object-cover object-center"
            >
            @if (!empty($urlFotoLatarCustom))
                <div
                    aria-hidden="true"
                    class="pointer-events-none absolute inset-x-[14%] top-[14%] bottom-[22%] rounded-[2.5rem] border-2 border-[#7C92B0]/85 bg-[#F6F9FC]/84 backdrop-blur-sm shadow-[inset_0_0_32px_rgba(29,47,71,0.12)]"
                ></div>
            @endif
        </div>

        @if ($pakaiVideoHeroNila)
            <video
                x-ref="heroVideo"
                x-show="!videoHeroGagal"
                data-start-at="0"
                data-motion-lead="900"
                data-playback-rate="1.15"
                data-reveal-at="8.2"
                data-settled-at="11.5"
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
                class="absolute inset-0 z-10 w-full h-full object-cover object-center bg-[#DCE7F2] pointer-events-none select-none"
            >
                @if (!empty($asetNila['videoHeroMp4']))
                    <source src="{{ $asetNila['videoHeroMp4'] }}" type="video/mp4">
                @endif
                @if (!empty($asetNila['videoHeroWebm']))
                    <source
                        src="{{ $asetNila['videoHeroWebm'] }}"
                        type="video/webm"
                        x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;"
                    >
                @endif
            </video>
            @if (!empty($asetNila['heroAkhirHd']))
                <img
                    src="{{ $asetNila['heroAkhirHd'] }}"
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

        {{-- Blok teks pasangan presisi di dalam bingkai porselen bercahaya video Jawa Nila --}}
        <div
            class="absolute inset-x-[17%] top-[17%] bottom-[27%] z-20 flex flex-col items-center justify-center text-center px-3 adat-hero-teks"
            style="--adat-pendar: rgba(255, 255, 255, 0.45); --adat-kilau: rgba(217, 167, 174, 0.35);"
            :class="({{ $pakaiVideoHeroNila ? 'undanganTerbuka && (teksHeroTampil || videoHeroGagal)' : 'undanganTerbuka' }}) ? ('adat-hero-teks-aktif' + ({{ $pakaiVideoHeroNila ? 'videoHeroGagal' : 'true' }} ? ' adat-hero-teks-jeda' : '')) : 'adat-hero-teks-diam'"
        >
            <div aria-hidden="true" class="pointer-events-none absolute -inset-x-4 -inset-y-3 rounded-[2rem] adat-hero-pendar"></div>
            <div class="relative z-10 space-y-2 drop-shadow-[0_2px_10px_rgba(255,255,255,0.9)]">
                <div class="space-y-1.5 adat-hero-eyebrow">
                    <div aria-hidden="true" class="flex items-center justify-center gap-2">
                        <span class="h-px w-6 bg-gradient-to-r from-transparent to-[#7C92B0]"></span>
                        <span class="w-1.5 h-1.5 rotate-45 bg-[#C4838E]"></span>
                        <span class="h-px w-6 bg-gradient-to-l from-transparent to-[#7C92B0]"></span>
                    </div>

                    <p class="font-serif italic font-semibold text-base sm:text-lg tracking-[0.08em] text-[#B36B78] leading-tight">
                        The Wedding of
                    </p>
                </div>

                <h2 class="relative font-serif text-[2.05rem] sm:text-[2.45rem] font-bold uppercase tracking-[0.11em] leading-[1.06] text-[#1D2F47]">
                    <span aria-hidden="true" class="pointer-events-none absolute -inset-x-6 -inset-y-3 z-10 overflow-hidden adat-hero-kilau-wadah">
                        <span class="block h-full w-1/2 adat-hero-kilau-sapu"></span>
                    </span>
                    <span class="block adat-hero-nama-pria">{{ $undangan->nama_panggilan_pria }}</span>
                    <span class="my-0.5 flex items-center justify-center gap-2.5">
                        <span aria-hidden="true" class="h-px w-7 bg-[#7C92B0]/80 adat-hero-garis-kiri"></span>
                        <span class="font-kaligrafi normal-case text-2xl sm:text-[1.7rem] text-[#B36B78] leading-none adat-hero-amp">&amp;</span>
                        <span aria-hidden="true" class="h-px w-7 bg-[#7C92B0]/80 adat-hero-garis-kanan"></span>
                    </span>
                    <span class="block adat-hero-nama-wanita">{{ $undangan->nama_panggilan_wanita }}</span>
                </h2>

                <div class="pt-1.5 flex flex-col items-center gap-1.5 adat-hero-info">
                    <p class="inline-flex items-center rounded-full bg-[#1D2F47]/90 border border-[#D9A7AE]/80 px-3.5 py-0.5 text-[10px] font-semibold tracking-[0.28em] text-[#F6F9FC] shadow-sm">
                        {{ $tanggalTitik }}
                    </p>
                    <p class="text-[10px] font-semibold tracking-[0.18em] text-[#2A415E]">
                        {{ $hashtagPasangan }}
                    </p>
                </div>

                <div aria-hidden="true" class="pt-2 flex flex-col items-center gap-1 adat-hero-gulir">
                    <div class="w-4 h-7 rounded-full border-[1.5px] border-[#2A415E]/70 bg-white/60 flex justify-center pt-1.5">
                        <span class="w-1 h-1.5 rounded-full bg-[#B36B78] animasi-gulir-roda"></span>
                    </div>
                </div>
            </div>
        </div>

        @if ($pakaiVideoHeroNila)
            <button
                type="button"
                x-show="undanganTerbuka && videoHeroSelesai && !videoHeroGagal"
                x-cloak
                x-transition.opacity.duration.400ms
                @click="putarUlangVideoHero()"
                title="Putar ulang animasi pembuka"
                aria-label="Putar ulang animasi pembuka"
                class="absolute bottom-5 left-4 z-30 inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#1D2F47]/85 backdrop-blur-md border border-[#E4BFC5]/80 text-[#F6F9FC] shadow-md hover:bg-[#2A415E] active:scale-95 transition cursor-pointer"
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
            style="background: linear-gradient(180deg, transparent 0%, rgba(234,241,247,0.62) 55%, #EAF1F7 100%);"
        ></div>
    </div>
</section>

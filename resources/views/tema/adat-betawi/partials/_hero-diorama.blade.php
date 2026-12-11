@php
    $pakaiVideoHeroBetawi = empty($urlFotoLatarCustom) && (! empty($asetBetawi['videoHeroWebm']) || ! empty($asetBetawi['videoHeroMp4']));
@endphp

<section
    data-diorama-3d="{{ $tierAktif }}"
    class="betawi-hero-layar-penuh {{ $tampilBarDemo ? 'dengan-bar-demo' : '' }} relative w-full overflow-hidden diorama-panggung-3d bg-[#F4E9D3]"
>
    <div
        class="relative w-full h-full diorama-kamera-3d"
        @if ($pakaiVideoHeroBetawi)
            :class="!videoHeroGagal ? 'betawi-kamera-video-aktif' : ''"
        @endif
    >
        {{-- Fallback statis ringan (aktif saat latar custom, gagal muat video, atau mode hemat data/2G) --}}
        <div
            class="absolute inset-0 w-full h-full {{ $pakaiVideoHeroBetawi ? 'z-0' : 'z-10' }}"
            @if ($pakaiVideoHeroBetawi)
                x-show="videoHeroGagal"
                x-cloak
            @endif
        >
            <img
                src="{{ $urlFotoLatarCustom ?: $asetBetawi['heroPoster'] }}"
                alt="Latar Panggung Adat Betawi Kebaya"
                @if ($pakaiVideoHeroBetawi) loading="lazy" decoding="async" @endif
                class="w-full h-full object-cover object-center"
            >
            @if (!empty($urlFotoLatarCustom))
                <div
                    aria-hidden="true"
                    class="pointer-events-none absolute inset-x-[13%] top-[15%] bottom-[30%] rounded-[2rem] border border-[#DAA638]/70 bg-[#6E2C12]/78 shadow-[inset_0_0_40px_rgba(245,217,132,0.22)]"
                ></div>
            @endif
        </div>

        @if ($pakaiVideoHeroBetawi)
            <video
                x-ref="heroVideo"
                x-show="!videoHeroGagal"
                data-start-at="0"
                data-motion-lead="900"
                data-playback-rate="1.2"
                data-reveal-at="15.2"
                data-settled-at="18.6"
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
                class="absolute inset-0 z-10 w-full h-full object-cover object-center bg-[#F4E9D3] pointer-events-none select-none"
            >
                @if (!empty($asetBetawi['videoHeroMp4']))
                    <source src="{{ $asetBetawi['videoHeroMp4'] }}" type="video/mp4">
                @endif
                @if (!empty($asetBetawi['videoHeroWebm']))
                    <source
                        src="{{ $asetBetawi['videoHeroWebm'] }}"
                        type="video/webm"
                        x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;"
                    >
                @endif
            </video>
            @if (!empty($asetBetawi['heroAkhirHd']))
                <img
                    src="{{ $asetBetawi['heroAkhirHd'] }}"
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

        {{-- Blok teks pasangan presisi di dalam bingkai lengkung berundak putih-emas di atas Rumah Kebaya --}}
        <div
            class="absolute inset-x-[17%] top-[19%] bottom-[38%] z-20 flex flex-col items-center justify-center text-center px-3 adat-hero-teks"
            style="{{ empty($urlFotoLatarCustom) ? '--adat-pendar: rgba(255, 252, 242, 0.48); --adat-kilau: rgba(255, 242, 194, 0.5);' : '--adat-pendar: rgba(245, 217, 132, 0.24); --adat-kilau: rgba(255, 244, 200, 0.36);' }}"
            :class="({{ $pakaiVideoHeroBetawi ? 'undanganTerbuka && (teksHeroTampil || videoHeroGagal)' : 'undanganTerbuka' }}) ? ('adat-hero-teks-aktif' + ({{ $pakaiVideoHeroBetawi ? 'videoHeroGagal' : 'true' }} ? ' adat-hero-teks-jeda' : '')) : 'adat-hero-teks-diam'"
        >
            <div aria-hidden="true" class="pointer-events-none absolute -inset-x-6 -inset-y-4 rounded-[999px] adat-hero-pendar"></div>
            @if (empty($urlFotoLatarCustom))
                <div class="relative z-10 space-y-1.5 drop-shadow-[0_2px_10px_rgba(255,255,255,0.92)]">
                    <p class="font-serif italic font-semibold text-base sm:text-lg tracking-[0.06em] text-[#2C7A4F] leading-tight adat-hero-eyebrow">
                        The Wedding of
                    </p>

                    <h2 class="relative font-serif text-[2.05rem] sm:text-[2.45rem] font-bold uppercase tracking-[0.1em] leading-[1.04] text-[#762D12]">
                        <span aria-hidden="true" class="pointer-events-none absolute -inset-x-6 -inset-y-3 z-10 overflow-hidden adat-hero-kilau-wadah">
                            <span class="block h-full w-1/2 adat-hero-kilau-sapu"></span>
                        </span>
                        <span class="block adat-hero-nama-pria">{{ $undangan->nama_panggilan_pria }}</span>
                        <span class="my-0.5 flex items-center justify-center gap-2.5">
                            <span aria-hidden="true" class="h-px w-7 bg-[#DAA638] adat-hero-garis-kiri"></span>
                            <span class="font-kaligrafi normal-case text-2xl text-[#2C7A4F] leading-none adat-hero-amp">&amp;</span>
                            <span aria-hidden="true" class="h-px w-7 bg-[#DAA638] adat-hero-garis-kanan"></span>
                        </span>
                        <span class="block adat-hero-nama-wanita">{{ $undangan->nama_panggilan_wanita }}</span>
                    </h2>

                    <div class="pt-1.5 flex flex-col items-center gap-1 adat-hero-info">
                        <p class="inline-flex items-center rounded-full bg-[#8F3B19] border border-[#F5D984]/85 px-3.5 py-0.5 text-[10px] font-semibold tracking-[0.28em] text-[#F5D984] shadow-sm">
                            {{ $tanggalTitik }}
                        </p>
                        <p class="text-[10px] font-semibold tracking-[0.16em] text-[#762D12]/85">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>

                    <div aria-hidden="true" class="pt-1.5 flex flex-col items-center gap-1 adat-hero-gulir">
                        <div class="w-4 h-7 rounded-full border-[1.5px] border-[#8F3B19]/75 bg-white/60 flex justify-center pt-1.5">
                            <span class="w-1 h-1.5 rounded-full bg-[#C94558] animasi-gulir-roda"></span>
                        </div>
                    </div>
                </div>
            @else
                <div class="relative z-10 space-y-1.5 drop-shadow-[0_3px_14px_rgba(56,19,6,0.85)]">
                    <p class="font-serif italic font-medium text-lg sm:text-xl tracking-[0.06em] text-[#FCF8EE] leading-tight adat-hero-eyebrow">
                        The Wedding of
                    </p>
                    <h2 class="relative font-serif text-[2rem] sm:text-[2.4rem] font-semibold uppercase tracking-[0.12em] leading-[1.06] text-[#F5D984]">
                        <span aria-hidden="true" class="pointer-events-none absolute -inset-x-6 -inset-y-3 z-10 overflow-hidden adat-hero-kilau-wadah">
                            <span class="block h-full w-1/2 adat-hero-kilau-sapu"></span>
                        </span>
                        <span class="block adat-hero-nama-pria">{{ $undangan->nama_panggilan_pria }}</span>
                        <span class="my-0.5 flex items-center justify-center gap-2.5">
                            <span aria-hidden="true" class="h-px w-7 bg-[#DAA638]/80 adat-hero-garis-kiri"></span>
                            <span class="font-kaligrafi normal-case text-2xl text-[#DAA638] leading-none adat-hero-amp">&amp;</span>
                            <span aria-hidden="true" class="h-px w-7 bg-[#DAA638]/80 adat-hero-garis-kanan"></span>
                        </span>
                        <span class="block adat-hero-nama-wanita">{{ $undangan->nama_panggilan_wanita }}</span>
                    </h2>
                    <div class="space-y-1 pt-1.5 adat-hero-info">
                        <p class="text-[11px] font-semibold tracking-[0.34em] text-[#FCF8EE]">
                            {{ $tanggalTitik }}
                        </p>
                        <p class="text-[10.5px] font-medium tracking-[0.16em] text-[#F5D984]/95">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>
                </div>
            @endif
        </div>

        @if ($pakaiVideoHeroBetawi)
            <button
                type="button"
                x-show="undanganTerbuka && videoHeroSelesai && !videoHeroGagal"
                x-cloak
                x-transition.opacity.duration.400ms
                @click="putarUlangVideoHero()"
                title="Putar ulang animasi pembuka"
                aria-label="Putar ulang animasi pembuka"
                class="absolute bottom-5 left-4 z-30 inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#762D12]/82 backdrop-blur-md border border-[#F5D984]/75 text-[#F5D984] shadow-md hover:bg-[#9E441A] active:scale-95 transition cursor-pointer"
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
            style="background: linear-gradient(180deg, transparent 0%, rgba(74,27,9,0.52) 55%, #4A1B09 100%);"
        ></div>
    </div>
</section>

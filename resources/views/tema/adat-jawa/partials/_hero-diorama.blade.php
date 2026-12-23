@php
    $pakaiVideoHeroJawa =
        empty($urlFotoLatarCustom) && (!empty($asetJawa['videoHeroWebm']) || !empty($asetJawa['videoHeroMp4']));
@endphp

<section data-diorama-3d="{{ $tierAktif }}"
    class="jawa-hero-layar-penuh {{ $tampilBarDemo ? 'dengan-bar-demo' : '' }} relative w-full overflow-hidden diorama-panggung-3d bg-[#3B2316]">
    <div class="relative w-full h-full diorama-kamera-3d"
        @if ($pakaiVideoHeroJawa) :class="!videoHeroGagal ? 'jawa-kamera-video-aktif' : ''" @endif>
        {{-- Fallback statis ringan (aktif saat latar custom, gagal muat video, atau mode hemat data/2G) --}}
        <div class="absolute inset-0 w-full h-full {{ $pakaiVideoHeroJawa ? 'z-0' : 'z-10' }}"
            @if ($pakaiVideoHeroJawa) x-show="videoHeroGagal"
                x-cloak @endif>
            <img src="{{ $urlFotoLatarCustom ?: $asetJawa['heroPoster'] }}" alt="Latar Panggung Adat Jawa Keraton"
                @if ($pakaiVideoHeroJawa) loading="lazy" decoding="async" @endif
                class="w-full h-full object-cover object-center">
            @if (!empty($urlFotoLatarCustom))
                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-x-[13%] top-[14%] bottom-[24%] rounded-[50%] border border-[#D7BB83]/65 bg-[#472A1C]/72 shadow-[inset_0_0_40px_rgba(215,187,131,0.22)]">
                </div>
            @endif
        </div>

        @if ($pakaiVideoHeroJawa)
            <video x-ref="heroVideo" x-show="!videoHeroGagal" data-start-at="0" data-motion-lead="950"
                data-playback-rate="1.2" data-reveal-at="16.4" data-settled-at="19.2" data-respect-save-data="1"
                data-lazy-video="1" muted playsinline webkit-playsinline disablepictureinpicture disableremoteplayback
                preload="metadata" x-on:timeupdate="pantauVideoHero($event)" x-on:ended="selesaiVideoHero()"
                x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;"
                style="transform: translateZ(0);"
                class="absolute inset-0 z-10 w-full h-full object-cover object-center bg-[#3B2316] pointer-events-none select-none">
                @if (!empty($asetJawa['videoHeroMp4']))
                    <source src="{{ $asetJawa['videoHeroMp4'] }}" type="video/mp4">
                @endif
                @if (!empty($asetJawa['videoHeroWebm']))
                    <source src="{{ $asetJawa['videoHeroWebm'] }}" type="video/webm"
                        x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;">
                @endif
            </video>
            @if (!empty($asetJawa['heroAkhirHd']))
                <img src="{{ $asetJawa['heroAkhirHd'] }}" alt="" aria-hidden="true"
                    x-show="videoHeroSelesai && !videoHeroGagal" x-transition.opacity.duration.500ms x-cloak
                    decoding="async"
                    class="absolute inset-0 z-[11] w-full h-full object-cover object-center pointer-events-none select-none">
            @endif
        @endif

        {{-- Blok teks pasangan presisi di dalam bingkai ukiran emas sogan di atas atap Joglo --}}
        <div class="absolute inset-x-[18%] top-[20%] bottom-[42%] z-20 flex flex-col items-center justify-center text-center px-3 adat-hero-teks"
            style="--adat-pendar: rgba(230, 201, 135, 0.24); --adat-kilau: rgba(255, 246, 214, 0.34);"
            :class="({{ $pakaiVideoHeroJawa ? 'undanganTerbuka && (teksHeroTampil || videoHeroGagal)' : 'undanganTerbuka' }}) ?
            ('adat-hero-teks-aktif' + ({{ $pakaiVideoHeroJawa ? 'videoHeroGagal' : 'true' }} ? ' adat-hero-teks-jeda' :
                '')) : 'adat-hero-teks-diam'">
            <div aria-hidden="true"
                class="pointer-events-none absolute -inset-x-6 -inset-y-4 rounded-[999px] adat-hero-pendar"></div>
            <div class="relative z-10 space-y-1.5 drop-shadow-[0_3px_14px_rgba(32,18,10,0.78)]">
                <p
                    class="font-serif italic font-medium text-lg sm:text-xl tracking-[0.06em] text-[#FFF8EC] leading-tight adat-hero-eyebrow">
                    The Wedding of
                </p>

                <h2
                    class="relative font-serif text-[2rem] sm:text-[2.4rem] font-semibold uppercase tracking-[0.12em] leading-[1.06] text-[#F3E5AB]">
                    <span aria-hidden="true"
                        class="pointer-events-none absolute -inset-x-6 -inset-y-3 z-10 overflow-hidden adat-hero-kilau-wadah">
                        <span class="block h-full w-1/2 adat-hero-kilau-sapu"></span>
                    </span>
                    <span class="block adat-hero-nama-pria">{{ $undangan->nama_panggilan_pria }}</span>
                    <span class="my-0.5 flex items-center justify-center gap-2.5">
                        <span aria-hidden="true" class="h-px w-7 bg-[#D7BB83]/80 adat-hero-garis-kiri"></span>
                        <span
                            class="font-kaligrafi normal-case text-2xl text-[#E6C987] leading-none adat-hero-amp">&amp;</span>
                        <span aria-hidden="true" class="h-px w-7 bg-[#D7BB83]/80 adat-hero-garis-kanan"></span>
                    </span>
                    <span class="block adat-hero-nama-wanita">{{ $undangan->nama_panggilan_wanita }}</span>
                </h2>

                <div class="space-y-1 pt-1.5 adat-hero-info">
                    <p class="text-[11px] font-semibold tracking-[0.34em] text-[#FFFAF5]">
                        {{ $tanggalTitik }}
                    </p>
                    <p class="text-[10.5px] font-medium tracking-[0.16em] text-[#F3E5AB]/95">
                        {{ $hashtagPasangan }}
                    </p>
                </div>

                <div aria-hidden="true" class="pt-2.5 flex flex-col items-center gap-1 adat-hero-gulir">
                    <div class="w-4 h-7 rounded-full border-[1.5px] border-[#F3E5AB]/85 flex justify-center pt-1.5">
                        <span class="w-1 h-1.5 rounded-full bg-[#F3E5AB] animasi-gulir-roda"></span>
                    </div>
                </div>
            </div>
        </div>

        @if ($pakaiVideoHeroJawa)
            <button type="button" x-show="undanganTerbuka && videoHeroSelesai && !videoHeroGagal" x-cloak
                x-transition.opacity.duration.400ms @click="putarUlangVideoHero()" title="Putar ulang animasi pembuka"
                aria-label="Putar ulang animasi pembuka"
                class="absolute bottom-5 left-4 z-30 inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#2B180F]/75 backdrop-blur-md border border-[#D7BB83]/60 text-[#F3E5AB] shadow-md hover:bg-[#472A1C] active:scale-95 transition cursor-pointer">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                    <path d="M3 3v5h5" />
                </svg>
            </button>
        @endif

        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-16 z-20"
            style="background: linear-gradient(180deg, transparent 0%, rgba(62,34,21,0.52) 55%, #3E2215 100%);"></div>
    </div>
</section>

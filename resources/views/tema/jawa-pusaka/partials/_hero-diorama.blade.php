@php
    $pakaiVideoHeroPusaka = empty($urlFotoLatarCustom) && (! empty($asetPusaka['videoHeroWebm']) || ! empty($asetPusaka['videoHeroMp4']));
@endphp

<section
    data-diorama-3d="{{ $tierAktif }}"
    class="pusaka-hero-layar-penuh {{ $tampilBarDemo ? 'dengan-bar-demo' : '' }} relative w-full overflow-hidden diorama-panggung-3d bg-[#141416]"
>
    <div
        class="relative w-full h-full diorama-kamera-3d"
        @if ($pakaiVideoHeroPusaka)
            :class="!videoHeroGagal ? 'pusaka-kamera-video-aktif' : ''"
        @endif
    >
        {{-- Fallback statis ringan (aktif saat latar custom, gagal muat video, atau mode hemat data/2G) --}}
        <div
            class="absolute inset-0 w-full h-full {{ $pakaiVideoHeroPusaka ? 'z-0' : 'z-10' }}"
            @if ($pakaiVideoHeroPusaka)
                x-show="videoHeroGagal"
                x-cloak
            @endif
        >
            <img
                src="{{ $urlFotoLatarCustom ?: $asetPusaka['heroPoster'] }}"
                alt="Latar Panggung Jawa Pusaka"
                @if ($pakaiVideoHeroPusaka) loading="lazy" decoding="async" @endif
                class="w-full h-full object-cover object-center"
            >
            @if (!empty($urlFotoLatarCustom))
                <div
                    aria-hidden="true"
                    class="pointer-events-none absolute inset-x-[15%] top-[15%] bottom-[22%] rounded-full border border-[#D4AF37]/75 bg-[#111113]/76 shadow-[inset_0_0_44px_rgba(212,175,55,0.22)]"
                ></div>
            @endif
        </div>

        @if ($pakaiVideoHeroPusaka)
            <video
                x-ref="heroVideo"
                x-show="!videoHeroGagal"
                data-start-at="0"
                data-motion-lead="900"
                data-playback-rate="1.15"
                data-reveal-at="9.2"
                data-settled-at="14.5"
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
                class="absolute inset-0 z-10 w-full h-full object-cover object-center bg-[#141416] pointer-events-none select-none"
            >
                @if (!empty($asetPusaka['videoHeroWebm']))
                    <source src="{{ $asetPusaka['videoHeroWebm'] }}" type="video/webm">
                @endif
                @if (!empty($asetPusaka['videoHeroMp4']))
                    <source
                        src="{{ $asetPusaka['videoHeroMp4'] }}"
                        type="video/mp4"
                        x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;"
                    >
                @endif
            </video>
        @endif

        {{-- Blok teks pasangan presisi di dalam bingkai oval gelap berbingkai emas video Jawa Pusaka --}}
        <div
            class="absolute inset-x-[18%] top-[20%] bottom-[31%] z-20 flex flex-col items-center justify-center text-center px-3 pusaka-video-teks"
            :class="({{ $pakaiVideoHeroPusaka ? 'teksHeroTampil' : 'undanganTerbuka' }}) ? 'opacity-100 scale-100 translate-y-0' : 'opacity-0 scale-95 translate-y-3 pointer-events-none'"
        >
            <div class="space-y-2 drop-shadow-[0_4px_18px_rgba(0,0,0,0.88)]">
                <div aria-hidden="true" class="flex items-center justify-center gap-2">
                    <span class="h-px w-6 bg-gradient-to-r from-transparent to-[#D4AF37]/85"></span>
                    <span class="w-1.5 h-1.5 rotate-45 bg-[#E8D08B]"></span>
                    <span class="h-px w-6 bg-gradient-to-l from-transparent to-[#D4AF37]/85"></span>
                </div>

                <p class="font-serif italic font-medium text-base sm:text-lg tracking-[0.08em] text-[#E8D08B] leading-tight">
                    The Wedding of
                </p>

                <h2 class="font-serif text-[2.05rem] sm:text-[2.45rem] font-bold uppercase tracking-[0.11em] leading-[1.05] text-[#FAF8F2]">
                    <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                    <span class="my-0.5 flex items-center justify-center gap-2.5">
                        <span aria-hidden="true" class="h-px w-7 bg-[#D4AF37]/80"></span>
                        <span class="font-kaligrafi normal-case text-2xl sm:text-[1.7rem] text-[#E8D08B] leading-none">&amp;</span>
                        <span aria-hidden="true" class="h-px w-7 bg-[#D4AF37]/80"></span>
                    </span>
                    <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                </h2>

                <div class="pt-1.5 flex flex-col items-center gap-1.5">
                    <p class="inline-flex items-center rounded-full bg-[#111113]/78 border border-[#D4AF37]/75 px-3.5 py-0.5 text-[10px] font-semibold tracking-[0.28em] text-[#F6E9BC] shadow-sm">
                        {{ $tanggalTitik }}
                    </p>
                    <p class="text-[10px] font-medium tracking-[0.18em] text-[#E8D08B]/92">
                        {{ $hashtagPasangan }}
                    </p>
                </div>

                <div aria-hidden="true" class="pt-2 flex flex-col items-center gap-1">
                    <div class="w-4 h-7 rounded-full border-[1.5px] border-[#E8D08B]/75 bg-[#111113]/45 flex justify-center pt-1.5">
                        <span class="w-1 h-1.5 rounded-full bg-[#E8D08B] animasi-gulir-roda"></span>
                    </div>
                </div>
            </div>
        </div>

        @if ($pakaiVideoHeroPusaka)
            <button
                type="button"
                x-show="undanganTerbuka && videoHeroSelesai && !videoHeroGagal"
                x-cloak
                x-transition.opacity.duration.400ms
                @click="putarUlangVideoHero()"
                title="Putar ulang animasi pembuka"
                aria-label="Putar ulang animasi pembuka"
                class="absolute bottom-5 left-4 z-30 inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#111113]/82 backdrop-blur-md border border-[#D4AF37]/70 text-[#F6E9BC] shadow-md hover:bg-[#232328] active:scale-95 transition cursor-pointer"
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
            style="background: linear-gradient(180deg, transparent 0%, rgba(17,17,19,0.58) 55%, #141416 100%);"
        ></div>
    </div>
</section>

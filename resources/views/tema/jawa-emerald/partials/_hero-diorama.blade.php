@php
    $pakaiVideoHeroEmerald = empty($urlFotoLatarCustom) && (! empty($asetEmerald['videoHeroWebm']) || ! empty($asetEmerald['videoHeroMp4']));
@endphp

<section
    data-diorama-3d="{{ $tierAktif }}"
    class="emerald-hero-layar-penuh {{ $tampilBarDemo ? 'dengan-bar-demo' : '' }} relative w-full overflow-hidden diorama-panggung-3d bg-[#0C2B22]"
>
    <div
        class="relative w-full h-full diorama-kamera-3d"
        @if ($pakaiVideoHeroEmerald)
            :class="!videoHeroGagal ? 'emerald-kamera-video-aktif' : ''"
        @endif
    >
        {{-- Fallback statis ringan (aktif saat latar custom, gagal muat video, atau mode hemat data/2G) --}}
        <div
            class="absolute inset-0 w-full h-full {{ $pakaiVideoHeroEmerald ? 'z-0' : 'z-10' }}"
            @if ($pakaiVideoHeroEmerald)
                x-show="videoHeroGagal"
                x-cloak
            @endif
        >
            <img
                src="{{ $urlFotoLatarCustom ?: $asetEmerald['heroPoster'] }}"
                alt="Latar Panggung Jawa Emerald Wayang"
                @if ($pakaiVideoHeroEmerald) loading="lazy" decoding="async" @endif
                class="w-full h-full object-cover object-center"
            >
            @if (!empty($urlFotoLatarCustom))
                <div
                    aria-hidden="true"
                    class="pointer-events-none absolute inset-x-[13%] top-[14%] bottom-[22%] rounded-[50%] border border-[#D4B46A]/65 bg-[#0C2B22]/70 backdrop-blur-[2px] shadow-[inset_0_0_42px_rgba(212,180,106,0.22)]"
                ></div>
            @endif
        </div>

        @if ($pakaiVideoHeroEmerald)
            <video
                x-ref="heroVideo"
                x-show="!videoHeroGagal"
                data-start-at="0"
                data-motion-lead="950"
                data-reveal-at="11.8"
                data-settled-at="14.2"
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
                class="absolute inset-0 z-10 w-full h-full object-cover object-center bg-[#0C2B22] pointer-events-none select-none"
            >
                @if (!empty($asetEmerald['videoHeroMp4']))
                    <source src="{{ $asetEmerald['videoHeroMp4'] }}" type="video/mp4">
                @endif
                @if (!empty($asetEmerald['videoHeroWebm']))
                    <source
                        src="{{ $asetEmerald['videoHeroWebm'] }}"
                        type="video/webm"
                        x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;"
                    >
                @endif
            </video>
            @if (!empty($asetEmerald['heroAkhirHd']))
                <img
                    src="{{ $asetEmerald['heroAkhirHd'] }}"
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

        {{-- Blok teks pasangan presisi di area langit berbintang dalam bingkai oval zamrud --}}
        <div
            class="absolute inset-x-[17%] top-[20%] bottom-[36%] z-20 flex flex-col items-center justify-center text-center px-3 adat-hero-teks"
            style="--adat-pendar: rgba(212, 180, 106, 0.22); --adat-kilau: rgba(242, 226, 178, 0.34);"
            :class="({{ $pakaiVideoHeroEmerald ? 'undanganTerbuka && (teksHeroTampil || videoHeroGagal)' : 'undanganTerbuka' }}) ? ('adat-hero-teks-aktif' + ({{ $pakaiVideoHeroEmerald ? 'videoHeroGagal' : 'true' }} ? ' adat-hero-teks-jeda' : '')) : 'adat-hero-teks-diam'"
        >
            <div aria-hidden="true" class="pointer-events-none absolute -inset-x-6 -inset-y-4 rounded-[999px] adat-hero-pendar"></div>
            <div class="relative z-10 space-y-1.5 drop-shadow-[0_3px_16px_rgba(6,24,18,0.85)]">
                <p class="font-serif italic font-medium text-lg sm:text-xl tracking-[0.06em] text-[#FAF6EC] leading-tight adat-hero-eyebrow">
                    The Wedding of
                </p>

                <h2 class="relative font-serif text-[2rem] sm:text-[2.45rem] font-semibold uppercase tracking-[0.12em] leading-[1.06] text-[#F2E2B2]">
                    <span aria-hidden="true" class="pointer-events-none absolute -inset-x-6 -inset-y-3 z-10 overflow-hidden adat-hero-kilau-wadah">
                        <span class="block h-full w-1/2 adat-hero-kilau-sapu"></span>
                    </span>
                    <span class="block adat-hero-nama-pria">{{ $undangan->nama_panggilan_pria }}</span>
                    <span class="my-0.5 flex items-center justify-center gap-2.5">
                        <span aria-hidden="true" class="h-px w-7 bg-[#D4B46A]/80 adat-hero-garis-kiri"></span>
                        <span class="font-kaligrafi normal-case text-2xl text-[#E5C987] leading-none adat-hero-amp">&amp;</span>
                        <span aria-hidden="true" class="h-px w-7 bg-[#D4B46A]/80 adat-hero-garis-kanan"></span>
                    </span>
                    <span class="block adat-hero-nama-wanita">{{ $undangan->nama_panggilan_wanita }}</span>
                </h2>

                <div class="space-y-1 pt-1.5 adat-hero-info">
                    <p class="text-[11px] font-semibold tracking-[0.34em] text-[#FAF6EC]">
                        {{ $tanggalTitik }}
                    </p>
                    <p class="text-[10.5px] font-medium tracking-[0.16em] text-[#F2E2B2]/95">
                        {{ $hashtagPasangan }}
                    </p>
                </div>

                <div aria-hidden="true" class="pt-3 flex flex-col items-center gap-1 adat-hero-gulir">
                    <div class="w-4 h-7 rounded-full border-[1.5px] border-[#F2E2B2]/85 flex justify-center pt-1.5">
                        <span class="w-1 h-1.5 rounded-full bg-[#F2E2B2] animasi-gulir-roda"></span>
                    </div>
                </div>
            </div>
        </div>

        @if ($pakaiVideoHeroEmerald)
            <button
                type="button"
                x-show="undanganTerbuka && videoHeroSelesai && !videoHeroGagal"
                x-cloak
                x-transition.opacity.duration.400ms
                @click="putarUlangVideoHero()"
                title="Putar ulang animasi pembuka"
                aria-label="Putar ulang animasi pembuka"
                class="absolute bottom-5 left-4 z-30 inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#081F18]/80 backdrop-blur-md border border-[#D4B46A]/65 text-[#F2E2B2] shadow-md hover:bg-[#0C2B22] active:scale-95 transition cursor-pointer"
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
            style="background: linear-gradient(180deg, transparent 0%, rgba(12,43,34,0.52) 55%, #0C2B22 100%);"
        ></div>
    </div>
</section>

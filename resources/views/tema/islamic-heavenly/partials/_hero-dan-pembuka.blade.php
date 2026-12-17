@php
    $pakaiVideoHeroCelestial =
        (!empty($asetCelestial['videoHeroWebm']) || !empty($asetCelestial['videoHero'])) && empty($urlFotoLatarCustom);
@endphp

<section data-diorama-3d="{{ $tierAktif }}" data-cinema-duration="3800" data-autoscroll-delay="6200"
    class="celestial-hero-layar-penuh relative w-full overflow-hidden diorama-panggung-3d bg-[#091322]">
    <div class="relative w-full h-full diorama-kamera-3d"
        @if ($pakaiVideoHeroCelestial) :class="!videoHeroGagal ? 'celestial-kamera-video-aktif' : ''" @endif>
        <div class="absolute inset-0 w-full h-full px-3.5 py-4 flex items-stretch {{ $pakaiVideoHeroCelestial ? 'z-0' : 'z-10' }}"
            @if ($pakaiVideoHeroCelestial) x-show="videoHeroGagal"
                x-cloak @endif>
            <div
                class="relative w-full h-full rounded-t-[10.5rem] rounded-b-3xl border-2 border-[#D9B664]/65 overflow-hidden shadow-2xl bg-[#0B1728] flex flex-col justify-between">
                <div class="absolute inset-0 pointer-events-none">
                    <img src="{{ $urlFotoLatar }}" alt="Islamic Heavenly"
                        @if ($pakaiVideoHeroCelestial) loading="lazy" decoding="async" @endif
                        class="w-full h-full object-cover object-center">
                    <div class="absolute inset-0 bg-gradient-to-b from-[#091322]/72 via-[#0E1B2A]/35 to-[#060D18]/92">
                    </div>
                </div>

                <div class="pointer-events-none absolute inset-x-1 top-2 bottom-2 flex items-center justify-center z-10"
                    :class="undanganTerbuka ? 'celestial-mihrab-masuk' : 'opacity-0'">
                    <img src="{{ $asetCelestial['mihrab'] }}" alt=""
                        @if ($pakaiVideoHeroCelestial) loading="lazy" decoding="async" @endif
                        class="w-full h-full object-contain opacity-95">
                </div>

                <img src="{{ $asetCelestial['lentera'] }}" alt=""
                    @if ($pakaiVideoHeroCelestial) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -top-2 left-1 w-20 sm:w-24 z-20 opacity-95 celestial-lentera-kiri">
                <img src="{{ $asetCelestial['lentera'] }}" alt=""
                    @if ($pakaiVideoHeroCelestial) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -top-2 right-1 w-20 sm:w-24 z-20 opacity-95 celestial-lentera-kanan">

                @include('komponen-undangan.lapisan-motion', [
                    'efekMotion' => 'bintang',
                    'konteks' => 'utama',
                ])

                <div
                    class="relative z-20 flex-1 flex flex-col justify-between px-11 pt-6 pb-6 text-center text-[#E6EEF8]">
                    <div class="space-y-1">
                        <p class="text-base text-[#F3E5AB]" style="font-family: 'Amiri', serif;">
                            بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ
                        </p>
                        <p class="text-[9px] font-semibold uppercase tracking-[0.22em] text-[#D9B664]">
                            Assalamu&rsquo;alaikum Warahmatullahi Wabarakatuh
                        </p>
                    </div>

                    <div class="my-auto pt-16 pb-2 space-y-2">
                        <p class="text-[10px] uppercase tracking-[0.28em] text-[#F3E5AB]/90">
                            Walimatul Ursy
                        </p>
                        <h2 class="font-serif text-4xl sm:text-[2.65rem] font-bold leading-[1.08] text-white">
                            {{ $undangan->nama_panggilan_pria }}
                            <span class="block font-kaligrafi text-3xl font-normal text-[#D9B664] my-0.5">&amp;</span>
                            {{ $undangan->nama_panggilan_wanita }}
                        </h2>
                        <p class="pt-1 text-xs font-semibold uppercase tracking-[0.3em] text-[#F3E5AB]">
                            {{ $tanggalTitik }}
                        </p>
                        <p class="text-[10px] tracking-[0.16em] text-[#D9B664]">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>

                    <div class="pt-4 space-y-3">
                        <div class="mx-auto w-14 h-14 relative flex items-center justify-center">
                            <span
                                class="absolute inset-0 rounded-full border border-dashed border-[#D9B664]/70 animasi-orbit"></span>
                            <img src="{{ $asetCelestial['sabit'] }}" alt=""
                                class="h-10 w-auto opacity-95 animasi-ayun-3d">
                        </div>
                        <svg aria-hidden="true" viewBox="0 0 360 56" class="w-full max-w-[280px] mx-auto opacity-85">
                            <path
                                d="M0 54 H360 M36 54 V34 L42 20 L48 34 V54 M312 54 V34 L318 20 L324 34 V54 M96 54 C96 34 118 28 128 20 C138 28 160 34 160 54 M200 54 C200 34 222 28 232 20 C242 28 264 34 264 54 M134 54 C134 26 164 18 180 6 C196 18 226 26 226 54"
                                fill="rgba(19,36,56,0.75)" stroke="#D9B664" stroke-width="1.3" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        @if ($pakaiVideoHeroCelestial)
            <video x-ref="heroVideo" x-show="!videoHeroGagal" data-start-at="0" data-playback-rate="1.05"
                data-reveal-at="16.8" data-settled-at="19.8" data-respect-save-data="1" data-lazy-video="1" muted
                playsinline webkit-playsinline disablepictureinpicture disableremoteplayback preload="metadata"
                x-on:timeupdate="pantauVideoHero($event)" x-on:ended="selesaiVideoHero()"
                x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;"
                style="transform: translateZ(0);"
                class="absolute inset-0 z-10 w-full h-full object-cover object-center bg-[#091322] pointer-events-none select-none">
                @if (!empty($asetCelestial['videoHero']))
                    <source src="{{ $asetCelestial['videoHero'] }}" type="video/mp4">
                @endif
                @if (!empty($asetCelestial['videoHeroWebm']))
                    <source src="{{ $asetCelestial['videoHeroWebm'] }}" type="video/webm"
                        x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;">
                @endif
            </video>

            <div x-show="!videoHeroGagal"
                class="absolute inset-x-[27.5%] top-[19.5%] bottom-[47%] z-20 flex flex-col items-center justify-center text-center px-2 celestial-video-teks"
                :class="teksHeroTampil ? 'opacity-100 scale-100 translate-y-0' :
                    'opacity-0 scale-95 translate-y-3 pointer-events-none'">
                <div class="w-full space-y-1 drop-shadow-[0_3px_14px_rgba(4,10,19,0.85)]">
                    <p class="text-[#F3E5AB] leading-tight"
                        style="font-family: 'Amiri', serif; font-size: clamp(0.8rem, 3vw, 1rem);">
                        بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ
                    </p>
                    <p class="text-[8px] font-bold uppercase tracking-[0.3em] text-[#D9B664]">
                        Walimatul Ursy
                    </p>

                    <h2 class="font-serif font-bold uppercase tracking-[0.07em] leading-[1.04] text-[#FFFDF8] pt-1"
                        style="font-size: clamp(1.38rem, 5.8vw, 1.95rem);">
                        <span class="block truncate">{{ $undangan->nama_panggilan_pria }}</span>
                        <span class="my-0.5 flex items-center justify-center gap-2">
                            <span aria-hidden="true" class="h-px w-4 bg-[#D9B664]/75"></span>
                            <span
                                class="font-kaligrafi normal-case font-normal text-2xl sm:text-[1.65rem] text-[#E7C87D] leading-none">&amp;</span>
                            <span aria-hidden="true" class="h-px w-4 bg-[#D9B664]/75"></span>
                        </span>
                        <span class="block truncate">{{ $undangan->nama_panggilan_wanita }}</span>
                    </h2>

                    <div class="pt-1 space-y-0.5">
                        <p class="text-[10px] font-semibold tracking-[0.28em] text-[#F3E5AB]">
                            {{ $tanggalTitik }}
                        </p>
                        <p class="text-[9px] font-medium tracking-[0.12em] text-[#E6EEF8]/88 truncate">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>

                    <div aria-hidden="true" class="pt-1.5 flex justify-center">
                        <div class="w-3.5 h-6 rounded-full border-[1.5px] border-[#F3E5AB]/80 flex justify-center pt-1">
                            <span class="w-1 h-1.5 rounded-full bg-[#F3E5AB] animasi-gulir-roda"></span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($pakaiVideoHeroCelestial)
            <button type="button" x-show="undanganTerbuka && videoHeroSelesai" x-cloak
                x-transition.opacity.duration.400ms @click="putarUlangVideoHero()" title="Putar ulang animasi pembuka"
                aria-label="Putar ulang animasi pembuka"
                class="absolute bottom-5 left-4 z-50 inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#091322]/80 backdrop-blur-md border border-[#D9B664]/65 text-[#F3E5AB] shadow-md hover:bg-[#132438] active:scale-95 transition cursor-pointer">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                    <path d="M3 3v5h5" />
                </svg>
            </button>
        @endif

        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-14 z-40"
            style="background: linear-gradient(180deg, transparent 0%, rgba(9,19,34,0.62) 56%, #091322 100%);"></div>
    </div>
</section>

@if ($undangan->fiturAktif('ayat_pembuka'))
    <section data-section-pembuka="celestial"
        class="relative bg-[#091322] bg-gradient-to-b from-[#091322] via-[#0B172A] to-[#0A1526] shadow-[0_-2px_0_0_#091322] celestial-pola-bintang pt-10 pb-0 overflow-hidden">
        {{-- Siluet Langit Malam Masjid + Lentera Fanous Gantung Kiri & Kanan --}}
        <img src="{{ $asetCelestial['latarHeroPolos'] }}" alt="" aria-hidden="true" loading="lazy"
            decoding="async"
            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.16] mix-blend-screen">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 82% 52% at 50% 34%, rgba(217,182,100,0.18) 0%, rgba(19,36,56,0.08) 50%, rgba(6,13,24,0.74) 100%);">
        </div>
        <img src="{{ $asetCelestial['lentera'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute -top-2 -left-1 w-16 sm:w-18 opacity-92 celestial-lentera-kiri z-10">
        <img src="{{ $asetCelestial['lentera'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute -top-2 -right-1 w-16 sm:w-18 opacity-92 celestial-lentera-kanan z-10">

        <div class="relative z-10 max-w-md mx-auto px-4 sm:px-5 pb-6 space-y-6">
            {{-- Salam Pembuka Celestial --}}
            <div class="text-center space-y-1.5 px-8">
                <img src="{{ $asetCelestial['sabit'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun"
                    class="h-9 w-auto mx-auto opacity-95 drop-shadow-[0_0_14px_rgba(243,229,171,0.52)]">
                <p data-gsap="turun" class="text-[1.4rem] sm:text-[1.6rem] text-[#F5E6B8] drop-shadow-[0_2px_10px_rgba(0,0,0,0.7)]"
                    style="font-family: 'Amiri', serif;">
                    بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ
                </p>
                <p data-gsap="teks" class="text-[9px] sm:text-[9.5px] font-semibold uppercase tracking-[0.22em] text-[#D9B664]">
                    Assalamu&rsquo;alaikum Warahmatullahi Wabarakatuh
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.05"
                    class="flex items-center justify-center gap-2.5 pt-0.5">
                    <span aria-hidden="true"
                        class="h-px w-9 bg-gradient-to-r from-transparent to-[#D9B664]/75"></span>
                    <span aria-hidden="true" class="text-[9px] text-[#F3E5AB]">&#10022;</span>
                    <p class="text-[9.5px] font-semibold uppercase tracking-[0.34em] text-[#E6EEF8]/88">
                        Walimatul Ursy
                    </p>
                    <span aria-hidden="true" class="text-[9px] text-[#F3E5AB]">&#10022;</span>
                    <span aria-hidden="true"
                        class="h-px w-9 bg-gradient-to-l from-transparent to-[#D9B664]/75"></span>
                </div>
            </div>

            {{-- Plakat Kubah Malam Utsmani: Spandrel Bintang + Potret Lengkung Tegak + Siluet Kubah Masjid + Kalam Doa --}}
            <div
                class="relative rounded-[2rem] bg-gradient-to-b from-[#132642]/92 via-[#0C192E]/95 to-[#07101E]/98 border border-[#D9B664]/65 shadow-[0_28px_58px_-16px_rgba(0,0,0,0.9)] overflow-hidden kartu-3d">
                <span aria-hidden="true"
                    class="pointer-events-none absolute inset-2 rounded-[1.55rem] border border-[#D9B664]/28 z-10"></span>

                {{-- Ukiran Spandrel Bintang Celestial di Sudut Atas Kartu --}}
                <svg aria-hidden="true" viewBox="0 0 88 88"
                    class="pointer-events-none absolute top-2 left-2 w-16 h-16 text-[#E5C474]/58 z-10" fill="none"
                    stroke="currentColor" stroke-width="1.15">
                    <path d="M2 72 V14 Q2 2 14 2 H72" />
                    <path d="M10 56 C14 30 30 14 56 10" stroke-dasharray="2 3" />
                    <path d="M20 12 L22 18 L28 20 L22 22 L20 28 L18 22 L12 20 L18 18 Z" fill="currentColor" stroke="none" opacity="0.85" />
                </svg>
                <svg aria-hidden="true" viewBox="0 0 88 88"
                    class="pointer-events-none absolute top-2 right-2 w-16 h-16 text-[#E5C474]/58 -scale-x-100 z-10" fill="none"
                    stroke="currentColor" stroke-width="1.15">
                    <path d="M2 72 V14 Q2 2 14 2 H72" />
                    <path d="M10 56 C14 30 30 14 56 10" stroke-dasharray="2 3" />
                    <path d="M20 12 L22 18 L28 20 L22 22 L20 28 L18 22 L12 20 L18 18 Z" fill="currentColor" stroke="none" opacity="0.85" />
                </svg>

                @if ($urlFotoPembuka)
                    <div data-gsap="potret" class="relative px-4 sm:px-5 pt-6 pb-0">
                        {{-- Finial Sabit Emas di Puncak Kubah --}}
                        <div class="relative z-20 -mb-4 flex justify-center">
                            <span
                                class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#091322] border border-[#E5C474]/85 text-[#F3E5AB] shadow-[0_6px_16px_rgba(0,0,0,0.85)]">
                                <svg aria-hidden="true" viewBox="0 0 24 24" class="w-4 h-4" fill="currentColor">
                                    <path d="M14.7 3.2a8.4 8.4 0 1 0 6.1 14.1 7.1 7.1 0 0 1-9.3-9.3 8.3 8.3 0 0 1 3.2-4.8Z" />
                                    <path d="M18.4 5.2l.55 1.45 1.45.55-1.45.55-.55 1.45-.55-1.45-1.45-.55 1.45-.55.55-1.45Z" />
                                </svg>
                            </span>
                        </div>

                        {{-- Kubah Potret Malam Tegak Berbingkai Emas --}}
                        <div
                            class="relative p-[2.5px] rounded-t-[10.5rem] rounded-b-[1.45rem] bg-gradient-to-b from-[#F5E6B8] via-[#D9B664] to-[#7D5E26] shadow-[0_18px_38px_-10px_rgba(0,0,0,0.85)]">
                            <div
                                class="relative overflow-hidden rounded-t-[10.2rem] rounded-b-[1.3rem] aspect-[4/4.05] bg-[#081220]">
                                <img src="{{ $urlFotoPembuka }}"
                                    alt="Foto Pembuka {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                    loading="lazy" decoding="async" class="w-full h-full object-cover object-[50%_20%]">
                                <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-20"
                                    style="background: linear-gradient(180deg, transparent 0%, rgba(6,14,27,0.9) 100%);">
                                </div>
                                <div
                                    class="absolute inset-x-4 bottom-3 flex items-center justify-between text-[9.5px] font-medium uppercase tracking-[0.22em] text-[#F3E5AB]/92">
                                    <span>{{ $undangan->nama_panggilan_pria }} &amp;
                                        {{ $undangan->nama_panggilan_wanita }}</span>
                                    <span class="text-[#D9B664]">{{ $tanggalTitik }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Segel Monogram Celestial dengan Cincin Orbit Bintang --}}
                <div class="relative z-20 {{ $urlFotoPembuka ? '-mt-5' : 'pt-8' }} flex items-center justify-center gap-3 px-6">
                    <span data-gsap="garis" aria-hidden="true"
                        class="h-px flex-1 max-w-[58px] bg-gradient-to-r from-transparent to-[#D9B664]/75"></span>
                    <div data-gsap="mekar"
                        class="inline-flex items-center gap-2.5 rounded-full border border-[#E5C474]/80 bg-gradient-to-b from-[#132642] to-[#081220] px-5.5 py-2 shadow-[0_12px_26px_-6px_rgba(0,0,0,0.9)] ring-2 ring-[#091322]">
                        <span data-gsap="kiri"
                            class="fx-slide-left font-serif text-xl font-semibold text-[#F5E6B8] leading-none">{{ $undangan->inisialPria() }}</span>
                        <span class="font-kaligrafi text-xl text-[#D9B664] leading-none">&amp;</span>
                        <span data-gsap="kanan"
                            class="fx-slide-right font-serif text-xl font-semibold text-[#F5E6B8] leading-none">{{ $undangan->inisialWanita() }}</span>
                    </div>
                    <span data-gsap="garis" aria-hidden="true"
                        class="h-px flex-1 max-w-[58px] bg-gradient-to-l from-transparent to-[#D9B664]/75"></span>
                </div>

                @if ($undangan->kutipan_ayat)
                    <blockquote class="relative z-20 px-6 sm:px-7 pt-3.5 pb-7 text-center space-y-3">
                        <div data-gsap="turun"
                            class="inline-flex items-center gap-2 text-[9.5px] font-bold uppercase tracking-[0.32em] text-[#D9B664]">
                            <svg aria-hidden="true" viewBox="0 0 16 16" class="h-2.5 w-2.5 text-[#F3E5AB]"
                                fill="currentColor">
                                <path d="M8 0.5L9.7 6.3L15.5 8L9.7 9.7L8 15.5L6.3 9.7L0.5 8L6.3 6.3L8 0.5Z" />
                            </svg>
                            <span>Kalam &amp; Cahaya Doa</span>
                            <svg aria-hidden="true" viewBox="0 0 16 16" class="h-2.5 w-2.5 text-[#F3E5AB]"
                                fill="currentColor">
                                <path d="M8 0.5L9.7 6.3L15.5 8L9.7 9.7L8 15.5L6.3 9.7L0.5 8L6.3 6.3L8 0.5Z" />
                            </svg>
                        </div>

                        <p data-gsap="naik" data-gsap-delay="0.06"
                            class="font-serif italic text-[14px] sm:text-[15px] leading-[1.8] text-[#F4F7FC]/94">
                            &ldquo;{{ $undangan->kutipan_ayat }}&rdquo;
                        </p>

                        {{-- Siluet Kubah Masjid Filigree Pemisah Halus --}}
                        <svg aria-hidden="true" viewBox="0 0 240 24" class="w-44 mx-auto opacity-70 pt-0.5" fill="none">
                            <path
                                d="M4 21 H92 C96 14 108 10 120 3 C132 10 144 14 148 21 H236"
                                stroke="#D9B664" stroke-width="1.1" stroke-linecap="round" />
                            <circle cx="120" cy="14" r="2" fill="#F3E5AB" />
                        </svg>

                        <div data-gsap="mekar" data-gsap-delay="0.08">
                            <span
                                class="inline-flex items-center gap-2 rounded-full border border-[#D9B664]/45 bg-[#07101E]/75 px-4 py-1 text-[10px] font-medium tracking-[0.2em] text-[#E5C474]/92">
                                <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F3E5AB]"></span>
                                <span>{{ $hashtagPasangan }}</span>
                                <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F3E5AB]"></span>
                            </span>
                        </div>
                    </blockquote>
                @endif
            </div>
        </div>

        {{-- Perbatasan Siluet Kubah Masjid & Menara Kembar Bercahaya Emas Membuka Seksi Mempelai --}}
        <div aria-hidden="true" class="relative z-20 w-full leading-none -mb-px mt-1">
            <svg viewBox="0 0 460 88" preserveAspectRatio="none" class="block w-full h-[64px] sm:h-[74px]">
                <path
                    d="M 0,88 L 0,68
                       C 22,68 34,54 46,54 C 58,54 70,68 88,68
                       L 94,68 L 94,38 L 99,24 L 104,38 L 104,64
                       C 122,64 134,48 150,48 C 166,48 176,60 186,60
                       C 198,38 214,26 230,12 C 246,26 262,38 274,60
                       C 284,60 294,48 310,48 C 326,48 338,64 356,64
                       L 356,38 L 361,24 L 366,38 L 366,68 L 372,68
                       C 390,68 402,54 414,54 C 426,54 438,68 460,68
                       L 460,88 Z"
                    fill="#D9B664" fill-opacity="0.14" />

                <path
                    d="M 0,90 L 0,76
                       C 28,76 48,66 68,66 C 84,66 96,74 110,74
                       C 122,58 136,52 150,52 C 164,52 174,60 182,66
                       C 192,44 210,32 230,18 C 250,32 268,44 278,66
                       C 286,60 296,52 310,52 C 324,52 338,58 350,74
                       C 364,74 376,66 392,66 C 412,66 432,76 460,76
                       L 460,90 Z"
                    fill="#091322" />

                <path
                    d="M 0,76
                       C 28,76 48,66 68,66 C 84,66 96,74 110,74
                       C 122,58 136,52 150,52 C 164,52 174,60 182,66
                       C 192,44 210,32 230,18 C 250,32 268,44 278,66
                       C 286,60 296,52 310,52 C 324,52 338,58 350,74
                       C 364,74 376,66 392,66 C 412,66 432,76 460,76"
                    fill="none" stroke="#D9B664" stroke-width="1.5" stroke-opacity="0.72" stroke-linecap="round" />

                <line x1="230" y1="6" x2="230" y2="18" stroke="#F3E5AB" stroke-width="1.35" stroke-linecap="round" />
                <circle cx="230" cy="11.5" r="2.1" fill="#F3E5AB" />
                <path d="M 227.2,5.6 A 3.4,3.4 0 1 0 232.8,5.6 A 2.6,2.6 0 1 1 227.2,5.6 Z" fill="#F5E6B8" />
                <line x1="150" y1="44" x2="150" y2="52" stroke="#D9B664" stroke-width="1.15" stroke-linecap="round" />
                <circle cx="150" cy="44" r="1.4" fill="#F3E5AB" />
                <line x1="310" y1="44" x2="310" y2="52" stroke="#D9B664" stroke-width="1.15" stroke-linecap="round" />
                <circle cx="310" cy="44" r="1.4" fill="#F3E5AB" />
            </svg>
        </div>
    </section>
@endif

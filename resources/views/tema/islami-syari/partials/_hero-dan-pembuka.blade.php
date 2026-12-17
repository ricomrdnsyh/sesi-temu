@php
    $pakaiVideoHeroSyari =
        (!empty($asetSyari['videoHeroWebm']) || !empty($asetSyari['videoHero'])) && empty($urlFotoLatarCustom);
@endphp

<section data-diorama-3d="{{ $tierAktif }}" data-cinema-duration="3800" data-autoscroll-delay="6200"
    :class="undanganTerbuka ? 'syari-hero-terbuka' : ''"
    class="syari-hero-layar-penuh relative w-full overflow-hidden diorama-panggung-3d bg-[#0E3A36]">
    <div class="relative w-full h-full diorama-kamera-3d"
        @if ($pakaiVideoHeroSyari) :class="!videoHeroGagal ? 'syari-kamera-video-aktif' : ''" @endif>
        <div class="absolute inset-0 w-full h-full flex flex-col justify-between {{ $pakaiVideoHeroSyari ? 'z-0' : 'z-10' }}"
            @if ($pakaiVideoHeroSyari) x-show="videoHeroGagal"
                x-cloak @endif>
            <div class="absolute inset-0 pointer-events-none">
                <img src="{{ $urlFotoLatar }}" alt="Islami Syar'i"
                    @if ($pakaiVideoHeroSyari) loading="lazy" decoding="async" @endif
                    class="w-full h-full object-cover object-center"
                    :class="undanganTerbuka ? 'diorama-latar-basic' : ''">
                <div aria-hidden="true" class="absolute inset-0"
                    style="background: linear-gradient(180deg, rgba(11,45,42,0.92) 0%, rgba(14,58,54,0.68) 28%, rgba(247,251,248,0.52) 55%, rgba(247,251,248,0.78) 78%, rgba(14,58,54,0.95) 100%);">
                </div>
            </div>

            <div aria-hidden="true"
                class="pointer-events-none absolute inset-3 rounded-t-[10.5rem] rounded-b-3xl border border-[#E6D19C]/55 z-10">
            </div>

            @include('komponen-undangan.lapisan-motion', [
                'efekMotion' => 'zaitun-kilau',
                'konteks' => 'utama',
            ])

            <div class="syari-hero-stagger-1 relative z-20 px-7 pt-10 sm:pt-12 text-center text-[#F7FBF8] space-y-1.5">
                <div class="relative mx-auto flex h-14 w-14 items-center justify-center">
                    <span aria-hidden="true"
                        class="absolute inset-1 rotate-45 border border-[#E6D19C]/65 bg-[#0A2B28]/55"></span>
                    <img src="{{ $asetSyari['arabesque'] }}" alt=""
                        class="relative z-10 w-10 opacity-95 animasi-ayun-3d">
                </div>
                <p class="pt-1 text-lg sm:text-xl text-[#F3E5AB] drop-shadow" style="font-family: 'Amiri', serif;">
                    بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ
                </p>
                <p class="text-[9.5px] font-bold uppercase tracking-[0.26em] text-[#E6D19C]">
                    Assalamu&rsquo;alaikum Warahmatullahi Wabarakatuh
                </p>
                <p class="text-[10px] font-medium uppercase tracking-[0.34em] text-white/80">
                    Walimatul Ursy
                </p>
            </div>

            <div class="syari-hero-stagger-2 relative z-20 px-6 my-auto py-4">
                <div
                    class="relative mx-auto max-w-[340px] rounded-3xl bg-[#F8FCF9]/94 backdrop-blur-md border-2 border-[#C5A059]/75 px-6 py-6 text-center shadow-[0_22px_50px_-14px_rgba(11,45,42,0.45)]">
                    <span aria-hidden="true"
                        class="pointer-events-none absolute top-2.5 left-2.5 h-3 w-3 border-t-2 border-l-2 border-[#C5A059]"></span>
                    <span aria-hidden="true"
                        class="pointer-events-none absolute top-2.5 right-2.5 h-3 w-3 border-t-2 border-r-2 border-[#C5A059]"></span>
                    <span aria-hidden="true"
                        class="pointer-events-none absolute bottom-2.5 left-2.5 h-3 w-3 border-b-2 border-l-2 border-[#C5A059]"></span>
                    <span aria-hidden="true"
                        class="pointer-events-none absolute bottom-2.5 right-2.5 h-3 w-3 border-b-2 border-r-2 border-[#C5A059]"></span>

                    <p class="text-[9.5px] font-bold uppercase tracking-[0.36em] text-[#9E7D40]">
                        Walimatul Ursy
                    </p>
                    <h2 class="mt-2 font-serif text-[2.75rem] sm:text-[3.1rem] font-bold leading-[1.04] text-[#0E3A36]">
                        <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                        <span class="my-1 flex items-center justify-center gap-3">
                            <span aria-hidden="true"
                                class="h-px w-10 bg-gradient-to-r from-transparent to-[#C5A059]"></span>
                            <span class="font-kaligrafi text-4xl font-normal text-[#B99348] leading-none">&amp;</span>
                            <span aria-hidden="true"
                                class="h-px w-10 bg-gradient-to-l from-transparent to-[#C5A059]"></span>
                        </span>
                        <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                    </h2>
                    <p class="mt-3 text-[10.5px] font-semibold uppercase tracking-[0.24em] text-[#16524C]">
                        {{ $tanggalLengkap }}
                    </p>
                </div>
            </div>

            <div class="syari-hero-stagger-3 relative z-20 px-6 pb-7 sm:pb-8 text-center text-[#F7FBF8] space-y-3">
                <div
                    class="mx-auto max-w-[320px] grid grid-cols-3 items-center divide-x divide-[#C5A059]/45 rounded-2xl bg-[#0A2B28]/75 backdrop-blur-md border border-[#C5A059]/45 py-2.5 px-2 shadow-lg">
                    <div>
                        <p class="text-[9px] uppercase tracking-[0.22em] text-[#E6D19C]/80">Tanggal</p>
                        <p class="font-serif text-sm font-bold text-white">{{ $tanggalTitik }}</p>
                    </div>
                    <div class="col-span-2 px-2">
                        <p class="text-[9px] uppercase tracking-[0.22em] text-[#E6D19C]/80">Momen Bahagia</p>
                        <p class="text-[11px] font-semibold tracking-[0.14em] text-[#F3E5AB] truncate">
                            {{ $hashtagPasangan }}</p>
                    </div>
                </div>
            </div>
        </div>

        @if ($pakaiVideoHeroSyari)
            <video x-ref="heroVideo" x-show="!videoHeroGagal" data-start-at="0.15" data-playback-rate="1.2"
                data-reveal-at="20.2" data-settled-at="22.8" data-respect-save-data="1" data-lazy-video="1" muted
                playsinline webkit-playsinline disablepictureinpicture disableremoteplayback preload="metadata"
                x-on:timeupdate="pantauVideoHero($event)" x-on:ended="selesaiVideoHero()"
                x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;"
                style="transform: translateZ(0);"
                class="absolute inset-0 z-10 w-full h-full object-cover object-center bg-[#0E3A36] pointer-events-none select-none">
                @if (!empty($asetSyari['videoHero']))
                    <source src="{{ $asetSyari['videoHero'] }}" type="video/mp4">
                @endif
                @if (!empty($asetSyari['videoHeroWebm']))
                    <source src="{{ $asetSyari['videoHeroWebm'] }}" type="video/webm"
                        x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;">
                @endif
            </video>

            <div x-show="!videoHeroGagal"
                class="absolute inset-x-[22%] top-[18%] bottom-[50.5%] z-20 flex flex-col items-center justify-center text-center px-2 syari-video-teks"
                :class="teksHeroTampil ? 'opacity-100 scale-100 translate-y-0' :
                    'opacity-0 scale-95 translate-y-3 pointer-events-none'">
                <div class="w-full space-y-1 drop-shadow-[0_3px_14px_rgba(6,24,22,0.78)]">
                    <p class="text-[#F3E5AB] leading-tight"
                        style="font-family: 'Amiri', serif; font-size: clamp(0.85rem, 3.3vw, 1.05rem);">
                        بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ
                    </p>
                    <p class="text-[8.5px] font-bold uppercase tracking-[0.34em] text-[#E6D19C]">
                        Walimatul Ursy
                    </p>

                    <h2 class="font-serif font-bold uppercase tracking-[0.08em] leading-[1.04] text-[#FFFDF8] pt-1"
                        style="font-size: clamp(1.5rem, 6.4vw, 2.1rem);">
                        <span class="block truncate">{{ $undangan->nama_panggilan_pria }}</span>
                        <span class="my-0.5 flex items-center justify-center gap-2">
                            <span aria-hidden="true" class="h-px w-5 bg-[#E6D19C]/70"></span>
                            <span
                                class="font-kaligrafi normal-case font-normal text-2xl sm:text-[1.75rem] text-[#E6D19C] leading-none">&amp;</span>
                            <span aria-hidden="true" class="h-px w-5 bg-[#E6D19C]/70"></span>
                        </span>
                        <span class="block truncate">{{ $undangan->nama_panggilan_wanita }}</span>
                    </h2>

                    <div class="pt-1 space-y-0.5">
                        <p class="text-[10.5px] font-semibold tracking-[0.3em] text-[#F3E5AB]">
                            {{ $tanggalTitik }}
                        </p>
                        <p class="text-[9.5px] font-medium tracking-[0.14em] text-[#F7FBF8]/90 truncate">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>

                    <div aria-hidden="true" class="pt-1 flex justify-center">
                        <div class="w-3.5 h-6 rounded-full border-[1.5px] border-[#F3E5AB]/80 flex justify-center pt-1">
                            <span class="w-1 h-1.5 rounded-full bg-[#F3E5AB] animasi-gulir-roda"></span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($pakaiVideoHeroSyari)
            <button type="button" x-show="undanganTerbuka && videoHeroSelesai" x-cloak
                x-transition.opacity.duration.400ms @click="putarUlangVideoHero()" title="Putar ulang animasi pembuka"
                aria-label="Putar ulang animasi pembuka"
                class="absolute bottom-5 left-4 z-50 inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#0A2B28]/80 backdrop-blur-md border border-[#E6D19C]/65 text-[#F3E5AB] shadow-md hover:bg-[#16524C] active:scale-95 transition cursor-pointer">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                    <path d="M3 3v5h5" />
                </svg>
            </button>
        @endif

        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-14 z-40"
            style="background: linear-gradient(180deg, transparent 0%, rgba(14,58,54,0.55) 56%, #0E3A36 100%);"></div>
    </div>
</section>

@if ($undangan->fiturAktif('ayat_pembuka'))
    <section data-section-pembuka="mihrab"
        class="relative bg-gradient-to-b from-[#0E3A36] via-[#0B2F2B] to-[#08221F] shadow-[0_-2px_0_0_#0E3A36] text-[#F7FBF8] pt-10 pb-0 overflow-hidden">
        {{-- Siluet Paviliun Andalusia + Kisi Geometris Islami + Pendar Cahaya Hangat --}}
        <img src="{{ $asetSyari['latarHeroPolos'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.14] mix-blend-luminosity">
        <svg aria-hidden="true"
            class="pointer-events-none absolute inset-0 h-full w-full opacity-[0.075] text-[#E6D19C]">
            <defs>
                <pattern id="syari-prelude-lattice" width="40" height="40" patternUnits="userSpaceOnUse">
                    <path d="M20 0 L40 20 L20 40 L0 20 Z M20 7 L33 20 L20 33 L7 20 Z" fill="none" stroke="currentColor" stroke-width="0.65" />
                    <circle cx="20" cy="20" r="1.4" fill="currentColor" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#syari-prelude-lattice)" />
        </svg>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 84% 56% at 50% 38%, rgba(230,209,156,0.22) 0%, rgba(14,58,54,0.06) 52%, rgba(6,24,22,0.62) 100%);">
        </div>

        {{-- Lentera Fanous Kuningan Berpendar di Kiri & Kanan Atas --}}
        <svg aria-hidden="true" viewBox="0 0 48 124"
            class="pointer-events-none absolute top-0 left-1.5 sm:left-3 w-10 text-[#E6D19C]/90 ayun-kiri z-10 drop-shadow-[0_0_12px_rgba(243,229,171,0.4)]"
            fill="none" stroke="currentColor" stroke-width="1.25">
            <line x1="24" y1="0" x2="24" y2="34" />
            <circle cx="24" cy="36" r="2.5" />
            <path d="M16 44 Q24 34 32 44 L36 68 Q24 80 12 68 Z" fill="currentColor" fill-opacity="0.18" />
            <path d="M18 48 Q24 41 30 48 L31 64 Q24 72 17 64 Z" stroke-opacity="0.7" />
            <circle cx="24" cy="57" r="4" fill="#FFF4CC" stroke="none" opacity="0.92" />
            <path d="M24 78 L24 94" />
            <path d="M24 94 L27.5 102 L24 110 L20.5 102 Z" fill="currentColor" stroke="none" />
        </svg>
        <svg aria-hidden="true" viewBox="0 0 48 124"
            class="pointer-events-none absolute top-0 right-1.5 sm:right-3 w-10 text-[#E6D19C]/90 ayun-kanan z-10 drop-shadow-[0_0_12px_rgba(243,229,171,0.4)]"
            fill="none" stroke="currentColor" stroke-width="1.25">
            <line x1="24" y1="0" x2="24" y2="26" />
            <circle cx="24" cy="28" r="2.5" />
            <path d="M16 36 Q24 26 32 36 L36 60 Q24 72 12 60 Z" fill="currentColor" fill-opacity="0.18" />
            <path d="M18 40 Q24 33 30 40 L31 56 Q24 64 17 56 Z" stroke-opacity="0.7" />
            <circle cx="24" cy="49" r="4" fill="#FFF4CC" stroke="none" opacity="0.92" />
            <path d="M24 70 L24 86" />
            <path d="M24 86 L27.5 94 L24 102 L20.5 94 Z" fill="currentColor" stroke="none" />
        </svg>

        <div class="relative z-10 max-w-md mx-auto px-4 sm:px-5 pb-6 text-center space-y-6">
            {{-- Salam Pembuka Andalusia --}}
            <div class="space-y-1.5 px-7">
                <p data-gsap="turun" class="text-[1.4rem] sm:text-[1.6rem] text-[#F5E6B8] drop-shadow-[0_2px_10px_rgba(4,16,14,0.65)]"
                    style="font-family: 'Amiri', serif;">
                    بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ
                </p>
                <p data-gsap="teks" class="text-[9px] sm:text-[9.5px] font-bold uppercase tracking-[0.22em] text-[#E6D19C]">
                    Assalamu&rsquo;alaikum Warahmatullahi Wabarakatuh
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.05" class="flex items-center justify-center gap-2.5 pt-0.5">
                    <span aria-hidden="true" class="h-px w-9 bg-gradient-to-r from-transparent to-[#E6D19C]/80"></span>
                    <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#E6D19C]"></span>
                    <p class="text-[9.5px] font-semibold uppercase tracking-[0.34em] text-[#F7FBF8]/88">
                        Walimatul Ursy
                    </p>
                    <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#E6D19C]"></span>
                    <span aria-hidden="true" class="h-px w-9 bg-gradient-to-l from-transparent to-[#E6D19C]/80"></span>
                </div>
            </div>

            {{-- Plakat Mihrab Andalusia Berbingkai Ukiran Spandrel Emas + Kubah Potret Tegak + Kalam & Doa --}}
            <div
                class="relative rounded-[2rem] bg-gradient-to-b from-[#144B45]/92 via-[#0E3833]/94 to-[#08221F]/98 border-2 border-[#C5A059]/85 shadow-[0_28px_58px_-16px_rgba(4,16,14,0.88)] overflow-hidden kartu-3d">
                {{-- Bingkai Dalam & Ukiran Spandrel Arabesque di Sudut Atas --}}
                <span aria-hidden="true"
                    class="pointer-events-none absolute inset-2 rounded-[1.55rem] border border-[#E6D19C]/35 z-10"></span>
                <svg aria-hidden="true" viewBox="0 0 88 88"
                    class="pointer-events-none absolute top-2 left-2 w-16 h-16 text-[#E6D19C]/55 z-10" fill="none"
                    stroke="currentColor" stroke-width="1.15">
                    <path d="M2 74 V14 Q2 2 14 2 H74" />
                    <path d="M8 62 C10 34 34 10 62 8" stroke-dasharray="2.5 2.5" />
                    <path d="M12 40 C16 24 24 16 40 12 C28 19 19 28 12 40 Z" fill="currentColor" fill-opacity="0.18" />
                    <circle cx="14" cy="14" r="3" fill="currentColor" stroke="none" opacity="0.8" />
                </svg>
                <svg aria-hidden="true" viewBox="0 0 88 88"
                    class="pointer-events-none absolute top-2 right-2 w-16 h-16 text-[#E6D19C]/55 -scale-x-100 z-10" fill="none"
                    stroke="currentColor" stroke-width="1.15">
                    <path d="M2 74 V14 Q2 2 14 2 H74" />
                    <path d="M8 62 C10 34 34 10 62 8" stroke-dasharray="2.5 2.5" />
                    <path d="M12 40 C16 24 24 16 40 12 C28 19 19 28 12 40 Z" fill="currentColor" fill-opacity="0.18" />
                    <circle cx="14" cy="14" r="3" fill="currentColor" stroke="none" opacity="0.8" />
                </svg>

                @if ($urlFotoPembuka)
                    <div data-gsap="potret" class="relative px-4 sm:px-5 pt-6 pb-0">
                        {{-- Mahkota Permata Arabesque di Puncak Lengkungan Mihrab --}}
                        <div class="relative z-20 -mb-5 flex justify-center">
                            <span
                                class="inline-flex items-center justify-center rounded-full bg-[#0E3A36] border border-[#E6D19C]/85 p-1.5 shadow-[0_8px_18px_rgba(4,16,14,0.75)]">
                                <img src="{{ $asetSyari['arabesque'] }}" alt="" aria-hidden="true" loading="lazy"
                                    decoding="async" class="w-9">
                            </span>
                        </div>

                        {{-- Kubah Mihrab Tegak Berbingkai Ganda Emas --}}
                        <div
                            class="relative p-[3px] rounded-t-[10.5rem] rounded-b-[1.5rem] bg-gradient-to-b from-[#F5E6B8] via-[#C5A059] to-[#8A6A2E] shadow-[0_18px_36px_-10px_rgba(4,16,14,0.82)]">
                            <div
                                class="relative overflow-hidden rounded-t-[10.2rem] rounded-b-[1.3rem] aspect-[4/4.05] bg-[#071E1C]">
                                <img src="{{ $urlFotoPembuka }}"
                                    alt="Foto Pembuka {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                    loading="lazy" decoding="async" class="w-full h-full object-cover object-[50%_18%]">
                                <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-16"
                                    style="background: linear-gradient(180deg, transparent 0%, rgba(8,34,31,0.78) 100%);">
                                </div>
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute inset-2 rounded-t-[9.7rem] rounded-b-[1rem] border border-[#F5E6B8]/40"></span>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Segel Monogram Rub el Hizb (Bintang Delapan Islami) di Pertemuan Mihrab & Ayat --}}
                <div class="relative z-20 {{ $urlFotoPembuka ? '-mt-8' : 'pt-8' }} flex items-center justify-center gap-3 px-6">
                    <span data-gsap="garis" aria-hidden="true"
                        class="h-px flex-1 max-w-[58px] bg-gradient-to-r from-transparent to-[#E6D19C]/80"></span>
                    <div data-gsap="mekar" class="relative h-[4.4rem] w-[4.4rem] flex items-center justify-center">
                        <span aria-hidden="true"
                            class="absolute inset-1.5 bg-gradient-to-br from-[#16544D] to-[#08221F] border-[1.5px] border-[#E6D19C] shadow-[0_12px_24px_rgba(4,16,14,0.8)]"></span>
                        <span aria-hidden="true"
                            class="absolute inset-1.5 rotate-45 bg-gradient-to-br from-[#16544D] to-[#08221F] border-[1.5px] border-[#E6D19C] shadow-[0_12px_24px_rgba(4,16,14,0.8)]"></span>
                        <span aria-hidden="true" class="absolute inset-3 border border-[#F5E6B8]/35"></span>
                        <div class="relative z-10 flex items-baseline gap-0.5 text-[#F5E6B8]">
                            <span data-gsap="kiri"
                                class="fx-slide-left font-serif text-xl font-bold">{{ $undangan->inisialPria() }}</span>
                            <span class="font-kaligrafi text-lg text-[#E6D19C]">&amp;</span>
                            <span data-gsap="kanan"
                                class="fx-slide-right font-serif text-xl font-bold">{{ $undangan->inisialWanita() }}</span>
                        </div>
                    </div>
                    <span data-gsap="garis" aria-hidden="true"
                        class="h-px flex-1 max-w-[58px] bg-gradient-to-l from-transparent to-[#E6D19C]/80"></span>
                </div>

                @if ($undangan->kutipan_ayat)
                    <blockquote class="relative z-20 px-6 sm:px-7 pt-3 pb-7 space-y-3">
                        <div data-gsap="teks" class="flex items-center justify-center gap-2">
                            <span aria-hidden="true" class="h-px w-6 bg-gradient-to-r from-transparent to-[#E6D19C]/70"></span>
                            <p class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#E6D19C]">
                                Kalam &amp; Doa
                            </p>
                            <span aria-hidden="true" class="h-px w-6 bg-gradient-to-l from-transparent to-[#E6D19C]/70"></span>
                        </div>

                        <p data-gsap="naik" data-gsap-delay="0.06"
                            class="font-serif italic text-[14px] sm:text-[15px] leading-[1.78] text-[#F7FBF8]/95">
                            &ldquo;{{ $undangan->kutipan_ayat }}&rdquo;
                        </p>

                        <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-1">
                            <span
                                class="inline-flex items-center gap-2 rounded-full border border-[#E6D19C]/45 bg-[#08221F]/70 px-4 py-1 text-[10px] font-medium tracking-[0.2em] text-[#F3E5AB]/92">
                                <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E6D19C]"></span>
                                <span>{{ $hashtagPasangan }}</span>
                                <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E6D19C]"></span>
                            </span>
                        </div>
                    </blockquote>
                @endif
            </div>
        </div>

        {{-- Perbatasan Siluet Kubah Masjid & Menara Kembar Membuka Seksi Mempelai (#F7FBF8) --}}
        <div aria-hidden="true" class="relative z-20 w-full leading-none -mb-px mt-1">
            <svg viewBox="0 0 460 88" preserveAspectRatio="none" class="block w-full h-[64px] sm:h-[74px]">
                {{-- Lapisan Siluet Kubah & Menara Kembar Halus di Belakang untuk Kedalaman --}}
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
                    fill="#E6D19C" fill-opacity="0.16" />

                {{-- Siluet Kubah Utama Masjid + Kubah Pengapit (#F7FBF8 Menyatu ke Seksi Mempelai) --}}
                <path
                    d="M 0,90 L 0,76
                       C 28,76 48,66 68,66 C 84,66 96,74 110,74
                       C 122,58 136,52 150,52 C 164,52 174,60 182,66
                       C 192,44 210,32 230,18 C 250,32 268,44 278,66
                       C 286,60 296,52 310,52 C 324,52 338,58 350,74
                       C 364,74 376,66 392,66 C 412,66 432,76 460,76
                       L 460,90 Z"
                    fill="#F7FBF8" />

                {{-- Garis Emas Filigree Mengikuti Lekuk Kubah Masjid + Finial Hilal di Puncak --}}
                <path
                    d="M 0,76
                       C 28,76 48,66 68,66 C 84,66 96,74 110,74
                       C 122,58 136,52 150,52 C 164,52 174,60 182,66
                       C 192,44 210,32 230,18 C 250,32 268,44 278,66
                       C 286,60 296,52 310,52 C 324,52 338,58 350,74
                       C 364,74 376,66 392,66 C 412,66 432,76 460,76"
                    fill="none" stroke="#D4B56E" stroke-width="1.65" stroke-linecap="round" />

                {{-- Finial Puncak Kubah Utama & Kubah Samping --}}
                <line x1="230" y1="6" x2="230" y2="18" stroke="#E6D19C" stroke-width="1.4" stroke-linecap="round" />
                <circle cx="230" cy="11.5" r="2.2" fill="#E6D19C" />
                <path d="M 227.2,5.6 A 3.4,3.4 0 1 0 232.8,5.6 A 2.6,2.6 0 1 1 227.2,5.6 Z" fill="#F5E6B8" />
                <line x1="150" y1="44" x2="150" y2="52" stroke="#D4B56E" stroke-width="1.15" stroke-linecap="round" />
                <circle cx="150" cy="44" r="1.5" fill="#E6D19C" />
                <line x1="310" y1="44" x2="310" y2="52" stroke="#D4B56E" stroke-width="1.15" stroke-linecap="round" />
                <circle cx="310" cy="44" r="1.5" fill="#E6D19C" />
            </svg>
        </div>
    </section>
@endif

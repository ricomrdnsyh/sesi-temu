<div data-kartu-tumpuk class="bg-[#EEF2F7] pb-20">
    <section data-diorama-3d="{{ $tierAktif }}" data-hero-clean-motion="pearl"
        class="relative min-h-[96dvh] px-3.5 py-4 flex items-stretch overflow-hidden bg-[#EEF2F7]">
        <div
            class="relative w-full min-h-[calc(96dvh-2rem)] rounded-[1.6rem] border border-[#B8C4D4] overflow-hidden shadow-[0_24px_56px_-18px_rgba(30,37,48,0.22)]"
            style="background: radial-gradient(ellipse 92% 76% at 50% 30%, #FFFFFF 0%, #F4F7FB 54%, #E3EAF3 100%);">
            <div class="relative w-full h-full flex flex-col justify-between diorama-kamera-3d">
                {{-- Latar Clean Satin Pearl + Optional Custom Photo Only --}}
                <div class="absolute inset-0 pointer-events-none overflow-hidden">
                    @if (!empty($urlFotoLatarCustom))
                        <img src="{{ $urlFotoLatarCustom }}" alt="Pearl Elegance"
                            :class="undanganTerbuka ? 'pearl-hero-lensa-masuk' : 'scale-110'"
                            class="w-full h-full object-cover object-center opacity-22">
                    @endif
                    {{-- Ultra-fine cotton-pearl paper micro texture --}}
                    <div aria-hidden="true" class="absolute inset-0 opacity-[0.28]"
                        style="background-image: radial-gradient(rgba(141,153,171,0.34) 0.55px, transparent 0.55px); background-size: 22px 22px;">
                    </div>
                    {{-- Breathing Iridescent Pearl Aurora Spotlights --}}
                    <div aria-hidden="true" class="pearl-aurora-1 absolute -top-24 left-1/2 -translate-x-1/2 w-[26rem] h-[26rem] rounded-full blur-3xl"
                        style="background: radial-gradient(circle, rgba(255,255,255,0.95) 0%, rgba(212,222,237,0.45) 50%, transparent 74%);">
                    </div>
                    <div aria-hidden="true" class="pearl-aurora-2 absolute -bottom-24 right-[-4rem] w-[24rem] h-[24rem] rounded-full blur-3xl"
                        style="background: radial-gradient(circle, rgba(226,219,210,0.42) 0%, rgba(199,211,227,0.30) 52%, transparent 75%);">
                    </div>
                </div>

                {{-- Sculptural Pearl Gallery Arch & Orbiting Halo SVG --}}
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 flex items-center justify-center z-0 overflow-hidden">
                    <svg viewBox="0 0 360 660" class="w-[90%] h-[92%] max-w-[360px]" fill="none">
                        <path
                            d="M28 630 V190 C28 96 96 30 180 30 C264 30 332 96 332 190 V630 Z"
                            stroke="#9AA8BC"
                            stroke-width="1"
                            stroke-opacity="0.55"
                            class="pearl-arch-garis"
                        />
                        <path
                            d="M42 618 V192 C42 108 104 46 180 46 C256 46 318 108 318 192 V618 Z"
                            stroke="#C7D0DC"
                            stroke-width="0.9"
                            stroke-dasharray="3 8"
                            stroke-opacity="0.7"
                        />
                    </svg>
                    <svg viewBox="0 0 340 340" class="absolute w-[22rem] h-[22rem] opacity-[0.26] animasi-orbit" style="animation-duration: 68s;">
                        <circle cx="170" cy="170" r="154" fill="none" stroke="#8D99AB" stroke-width="0.7" stroke-dasharray="2 12"/>
                        <circle cx="170" cy="16" r="2.5" fill="#8D99AB"/>
                        <circle cx="170" cy="324" r="2.5" fill="#8D99AB"/>
                    </svg>
                </div>

                {{-- Soft Diagonal Iridescent Pearl Sheen Sweep --}}
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden z-[15]">
                    <div class="pearl-foil-sweep absolute -top-1/2 -left-1/3 w-40 h-[220%]"
                        style="background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.08) 25%, rgba(255,255,255,0.72) 50%, rgba(210,221,236,0.18) 68%, transparent 100%);">
                    </div>
                </div>

                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-2.5 rounded-[1.2rem] border border-[#8D99AB]/42 z-10">
                    <span class="pearl-orb pearl-orb-kilap absolute top-2 left-2 h-2 w-2 rounded-full"></span>
                    <span class="pearl-orb pearl-orb-kilap absolute top-2 right-2 h-2 w-2 rounded-full" style="animation-delay: 1s;"></span>
                    <span class="pearl-orb pearl-orb-kilap absolute bottom-2 left-2 h-2 w-2 rounded-full" style="animation-delay: 2s;"></span>
                    <span class="pearl-orb pearl-orb-kilap absolute bottom-2 right-2 h-2 w-2 rounded-full" style="animation-delay: 3s;"></span>
                </div>

                {{-- Top Corner White Orchid & Pearl Bouquets --}}
                <img
                    src="{{ $asetPearl['sudutMutiara'] }}"
                    alt=""
                    aria-hidden="true"
                    :class="undanganTerbuka ? 'pearl-sudut-kiri' : 'opacity-0'"
                    class="pointer-events-none absolute -top-2 -left-2 w-36 sm:w-40 z-[18] drop-shadow-[0_10px_18px_rgba(30,37,48,0.12)]"
                >
                <img
                    src="{{ $asetPearl['sudutMutiara'] }}"
                    alt=""
                    aria-hidden="true"
                    :class="undanganTerbuka ? 'pearl-sudut-kanan' : 'opacity-0'"
                    class="pointer-events-none absolute -top-2 -right-2 w-36 sm:w-40 z-[18] drop-shadow-[0_10px_18px_rgba(30,37,48,0.12)]"
                >

                {{-- Luminous Pearl & Silver Filigree Bow Arch Garland --}}
                <div
                    aria-hidden="true"
                    class="pointer-events-none absolute top-[9.5%] inset-x-1 z-[19] flex justify-center"
                    :class="undanganTerbuka ? 'pearl-tirai-masuk' : 'opacity-0'"
                >
                    <img
                        src="{{ $asetPearl['tiraiMutiara'] }}"
                        alt=""
                        class="w-[96%] h-auto object-contain drop-shadow-[0_8px_16px_rgba(30,37,48,0.12)]"
                    >
                </div>

                {{-- Bottom White Phalaenopsis Orchid, Garden Rose & Pearl Swag --}}
                <div
                    aria-hidden="true"
                    class="pointer-events-none absolute -bottom-2 inset-x-[-7%] z-[24] flex justify-center"
                    :class="undanganTerbuka ? 'pearl-bunga-masuk' : 'opacity-0'"
                >
                    <img
                        src="{{ $asetPearl['floralBawah'] }}"
                        alt=""
                        class="w-[114%] max-w-none h-auto object-contain pearl-bunga-nafas drop-shadow-[0_-8px_20px_rgba(30,37,48,0.12)]"
                    >
                </div>

                @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'mutiara-cahaya', 'konteks' => 'utama'])

                <div
                    class="relative z-20 flex-1 flex flex-col justify-between px-8 pt-9 pb-34 text-center text-[#1E2530]">
                    <div :class="undanganTerbuka ? 'pearl-crest-masuk' : 'opacity-0'"
                        class="flex flex-col items-center space-y-2">
                        <div class="relative w-22 h-22 flex items-center justify-center">
                            <span aria-hidden="true" class="absolute inset-0 rounded-full border border-dashed border-[#8D99AB]/65 animasi-orbit" style="animation-duration: 36s;"></span>
                            <span aria-hidden="true" class="absolute inset-1 rounded-full border border-[#B8C4D4]/75 animasi-orbit-balik" style="animation-duration: 48s;"></span>
                            <div class="relative w-[4.5rem] h-[4.5rem] rounded-full bg-gradient-to-b from-[#2B3444] to-[#161B24] border-2 border-[#DCE3ED] ring-4 ring-white/90 shadow-[0_12px_26px_-10px_rgba(30,37,48,0.42)] flex items-center justify-center">
                                <img src="{{ $asetPearl['crest'] }}" alt="" aria-hidden="true"
                                    class="w-16 h-16 object-contain opacity-95 animasi-ayun-3d">
                                <span
                                    class="absolute pearl-font-judul text-[11px] font-semibold tracking-widest text-white">
                                    {{ $undangan->inisialPria() }}&amp;{{ $undangan->inisialWanita() }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="my-auto pt-8 pb-2 space-y-2.5">
                        <p :class="undanganTerbuka ? 'pearl-hero-baris-2' : 'opacity-0'"
                            class="text-[10px] sm:text-[10.5px] font-bold uppercase tracking-[0.36em] text-[#556173]">
                            The Wedding Of
                        </p>
                        <h2 :class="undanganTerbuka ? 'pearl-hero-baris-2' : 'opacity-0'"
                            class="pearl-font-judul text-[2.65rem] sm:text-[3.05rem] font-normal tracking-[0.04em] leading-[1.06] text-[#161B24] drop-shadow-[0_2px_12px_rgba(255,255,255,0.98)]">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="my-1.5 flex items-center justify-center gap-3.5" aria-hidden="true">
                                <span class="h-px w-10 bg-gradient-to-r from-transparent to-[#8D99AB]"></span>
                                <span
                                    class="font-kaligrafi font-normal text-[2.25rem] text-[#556173] leading-none">&amp;</span>
                                <span class="h-px w-10 bg-gradient-to-l from-transparent to-[#8D99AB]"></span>
                            </span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h2>

                        <div :class="undanganTerbuka ? 'pearl-hero-baris-3' : 'opacity-0'" class="pt-1.5 space-y-1.5">
                            <div class="inline-flex items-center gap-2 rounded-full border border-[#B8C4D4]/80 bg-white/88 backdrop-blur-xs px-3.5 py-1 shadow-xs">
                                <span aria-hidden="true" class="w-1.5 h-1.5 rounded-full pearl-orb"></span>
                                <p class="text-[10px] sm:text-[10.5px] font-bold uppercase tracking-[0.22em] text-[#2D3646] whitespace-nowrap">
                                    {{ $tanggalLengkap }}
                                </p>
                                <span aria-hidden="true" class="w-1.5 h-1.5 rounded-full pearl-orb"></span>
                            </div>
                            <p class="text-[10px] font-medium tracking-[0.22em] text-[#556173]">
                                {{ $hashtagPasangan }}
                            </p>
                        </div>

                        <div :class="undanganTerbuka ? 'pearl-hero-bawah' : 'opacity-0'" class="pt-4">
                            <div aria-hidden="true"
                                class="mx-auto w-5 h-8 rounded-full border border-[#556173]/65 bg-white/85 flex justify-center pt-1.5 shadow-2xs">
                                <span class="w-1 h-1.5 rounded-full bg-[#1E2530] animasi-gulir-roda"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="py-2.5 bg-[#1E2530] border-y border-[#C7D0DC]/45 overflow-hidden">
        <div
            class="animasi-marquee flex items-center gap-6 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E4E9F0]">
            @for ($i = 0; $i < 4; $i++)
                <span>Pearl Elegance</span>
                <span>&#10022;</span>
                <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                <span>&#10022;</span>
                <span>{{ $tanggalTitik }}</span>
                <span>&#10022;</span>
                <span>{{ $hashtagPasangan }}</span>
                <span>&#10022;</span>
            @endfor
        </div>
    </div>
</div>

@if ($undangan->fiturAktif('ayat_pembuka'))
    <section data-kartu-tumpuk data-section-pembuka="pearl"
        class="pearl-kartu-tumpuk relative bg-[#EEF2F7] px-4 pt-8 pb-24 overflow-hidden text-[#1E2530]">
        <div
            class="relative max-w-md mx-auto rounded-[1.8rem] bg-gradient-to-b from-[#FFFFFF] via-[#F9FBFD] to-[#EEF2F8] border border-[#C7D0DC] shadow-[0_24px_48px_-20px_rgba(30,37,48,0.18)] overflow-hidden px-6 pt-6 pb-9 text-center space-y-5">
            <span aria-hidden="true"
                class="pointer-events-none absolute inset-2.5 rounded-[1.35rem] border border-[#DCE3ED]"></span>

            <img src="{{ $asetPearl['sudutMutiara'] }}" alt="" aria-hidden="true"
                class="pointer-events-none absolute -top-2 -left-2 w-22 opacity-42">
            <img src="{{ $asetPearl['sudutMutiara'] }}" alt="" aria-hidden="true"
                class="pointer-events-none absolute -top-2 -right-2 w-22 -scale-x-100 opacity-42">

            <div class="relative z-10 grid grid-cols-3 items-center max-w-[186px] mx-auto pt-1">
                <span data-gsap="kiri"
                    class="fx-slide-left pearl-font-judul text-[2.2rem] font-normal leading-none text-[#161B24]">
                    {{ $undangan->inisialPria() }}
                </span>
                <span data-gsap="mekar" data-gsap-delay="0.06"
                    class="font-kaligrafi text-[1.75rem] text-[#66758B]">&amp;</span>
                <span data-gsap="kanan" data-gsap-delay="0.08"
                    class="fx-slide-right pearl-font-judul text-[2.2rem] font-normal leading-none text-[#161B24]">
                    {{ $undangan->inisialWanita() }}
                </span>
            </div>

            {{-- Parisian Gallery Passepartout Mat Portrait (4:5) with 3D Pearl Corner Studs --}}
            @if ($urlFotoPembuka)
                <div data-gsap="potret" data-gsap-delay="0.1" class="relative z-10 mx-auto w-full max-w-[244px] sm:max-w-[258px]">
                    <div
                        class="relative rounded-2xl border border-[#B8C4D4]/85 bg-white p-2.5 pb-4 shadow-[0_22px_42px_-18px_rgba(30,37,48,0.24)]">
                        <span aria-hidden="true" class="pearl-orb pointer-events-none absolute top-1.5 left-1.5 h-2 w-2 rounded-full"></span>
                        <span aria-hidden="true" class="pearl-orb pointer-events-none absolute top-1.5 right-1.5 h-2 w-2 rounded-full"></span>
                        <span aria-hidden="true" class="pearl-orb pointer-events-none absolute bottom-1.5 left-1.5 h-2 w-2 rounded-full"></span>
                        <span aria-hidden="true" class="pearl-orb pointer-events-none absolute bottom-1.5 right-1.5 h-2 w-2 rounded-full"></span>

                        <div class="overflow-hidden rounded-xl border border-[#DCE3ED]">
                            <img src="{{ $urlFotoPembuka }}"
                                alt="Foto Pembuka {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                class="w-full aspect-[4/5] object-cover object-top">
                        </div>

                        <div class="pt-2.5 flex items-center justify-center gap-2">
                            <span aria-hidden="true" class="h-px w-6 bg-[#C7D0DC]"></span>
                            <span class="pearl-font-judul text-[9.5px] uppercase tracking-[0.28em] text-[#556173]">
                                {{ $tanggalTitik }}
                            </span>
                            <span aria-hidden="true" class="h-px w-6 bg-[#C7D0DC]"></span>
                        </div>
                    </div>
                </div>
            @endif

            @if ($undangan->kutipan_ayat)
                <blockquote data-gsap="naik" data-gsap-delay="0.06" class="relative z-10 px-2 space-y-2.5">
                    <div class="flex items-center justify-center gap-3 px-8" aria-hidden="true">
                        <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#8D99AB]"></span>
                        <span class="pearl-orb h-2 w-2 rounded-full"></span>
                        <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#8D99AB]"></span>
                    </div>
                    <p class="italic text-xs sm:text-sm text-[#3F4A5C] leading-relaxed">
                        &ldquo;{{ $undangan->kutipan_ayat }}&rdquo;
                    </p>
                </blockquote>
            @endif
        </div>
    </section>
@endif

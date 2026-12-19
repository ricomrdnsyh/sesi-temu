<div data-kartu-tumpuk class="bg-[#EFE7DA] pb-20">
    <section data-diorama-3d="{{ $tierAktif }}" data-hero-royal-letterpress
        class="relative min-h-[96dvh] px-3 py-3.5 flex items-stretch overflow-hidden bg-[#EFE7DA]">
        <div class="relative w-full min-h-[calc(96dvh-1.75rem)] rounded-t-[10.5rem] rounded-b-3xl border border-[#9E7B4F]/48 ring-1 ring-[#FBF8F3]/85 overflow-hidden shadow-[0_24px_54px_-18px_rgba(59,46,37,0.34)]"
            style="background: radial-gradient(ellipse 92% 76% at 50% 30%, #FFFFFF 0%, #FBF8F3 52%, #EFE6D6 100%);">
            <div class="relative w-full h-full flex flex-col justify-between diorama-kamera-3d">
                {{-- Latar Clean Champagne Ivory + Optional Custom Photo Only --}}
                <div class="absolute inset-0 pointer-events-none overflow-hidden">
                    @if (!empty($urlFotoLatarCustom))
                        <img src="{{ $urlFotoLatarCustom }}" alt="Royal Ivory"
                            :class="undanganTerbuka ? 'royal-hero-lensa-masuk' : 'scale-110'"
                            class="w-full h-full object-cover object-center opacity-22">
                    @endif
                    <div aria-hidden="true" class="absolute inset-0 opacity-[0.26]"
                        style="background-image: radial-gradient(rgba(158,123,79,0.38) 0.55px, transparent 0.55px); background-size: 22px 22px;">
                    </div>
                    <div aria-hidden="true"
                        class="royal-aurora-1 absolute -top-24 left-1/2 -translate-x-1/2 w-[26rem] h-[26rem] rounded-full blur-3xl"
                        style="background: radial-gradient(circle, rgba(255,255,255,0.92) 0%, rgba(229,201,155,0.32) 50%, transparent 74%);">
                    </div>
                    <div aria-hidden="true"
                        class="royal-aurora-2 absolute -bottom-24 right-[-4rem] w-[24rem] h-[24rem] rounded-full blur-3xl"
                        style="background: radial-gradient(circle, rgba(229,201,155,0.36) 0%, rgba(196,164,116,0.18) 52%, transparent 75%);">
                    </div>
                </div>

                {{-- Orbiting Antique-Gold Cathedral Halo, Sunburst & Filigree Sparkle Pendants --}}
                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-0 flex items-center justify-center z-[8] overflow-hidden">
                    <div class="royal-sinar-nafas absolute -top-6 left-1/2 -translate-x-1/2 w-80 h-72"
                        style="background: conic-gradient(from 155deg at 50% 8%, transparent 0deg, rgba(197,155,67,0.16) 14deg, transparent 28deg, rgba(212,175,55,0.12) 42deg, transparent 54deg, rgba(197,155,67,0.15) 68deg, transparent 84deg);">
                    </div>
                    <svg viewBox="0 0 360 360"
                        class="absolute w-[22.5rem] h-[22.5rem] opacity-[0.34] animasi-orbit"
                        style="animation-duration: 64s;">
                        <circle cx="180" cy="180" r="162" fill="none" stroke="#9E7B4F" stroke-width="0.85"
                            stroke-dasharray="3 10" />
                        <polygon points="180,14 183.5,18 180,22 176.5,18" fill="#B88F4A" />
                        <polygon points="180,338 183.5,342 180,346 176.5,342" fill="#B88F4A" />
                        <polygon points="14,180 18,176.5 22,180 18,183.5" fill="#C59B43" />
                        <polygon points="338,180 342,176.5 346,180 342,183.5" fill="#C59B43" />
                    </svg>
                    <svg viewBox="0 0 280 280"
                        class="absolute w-[17.5rem] h-[17.5rem] opacity-[0.26] animasi-orbit-balik"
                        style="animation-duration: 48s;">
                        <circle cx="140" cy="140" r="126" fill="none" stroke="#C59B43" stroke-width="0.7"
                            stroke-dasharray="1.5 8" />
                        <circle cx="140" cy="14" r="2.2" fill="#9E7B4F" />
                        <circle cx="140" cy="266" r="2.2" fill="#9E7B4F" />
                    </svg>
                </div>

                {{-- Delicate Swaying Champagne-Gold Diamond Filaments & Twinkling Arch Stars --}}
                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-x-0 top-0 h-[44%] z-[17] overflow-hidden">
                    <svg viewBox="0 0 360 300" class="w-full h-full" fill="none" preserveAspectRatio="xMidYMin slice">
                        <defs>
                            <linearGradient id="royalFilamenGrad" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#9E7B4F" stop-opacity="0.08" />
                                <stop offset="45%" stop-color="#C59B43" stop-opacity="0.65" />
                                <stop offset="100%" stop-color="#9E7B4F" stop-opacity="0.88" />
                            </linearGradient>
                        </defs>
                        <g class="royal-juntai-ayun" style="animation-delay: 0.4s;">
                            <line x1="48" y1="92" x2="48" y2="188" stroke="url(#royalFilamenGrad)"
                                stroke-width="0.75" />
                            <polygon points="48,186 51.5,192 48,198 44.5,192" fill="#B88F4A"
                                class="royal-bintang-kelip" style="animation-delay: 0.3s;" />
                        </g>
                        <g class="royal-juntai-ayun" style="animation-delay: 2.1s;">
                            <line x1="312" y1="92" x2="312" y2="188" stroke="url(#royalFilamenGrad)"
                                stroke-width="0.75" />
                            <polygon points="312,186 315.5,192 312,198 308.5,192" fill="#B88F4A"
                                class="royal-bintang-kelip" style="animation-delay: 1.5s;" />
                        </g>
                        <path d="M88 156 L89.8 161.2 L95 163 L89.8 164.8 L88 170 L86.2 164.8 L81 163 L86.2 161.2 Z"
                            fill="#C59B43" class="royal-bintang-kelip" style="animation-delay: 0.9s;" />
                        <path d="M272 156 L273.8 161.2 L279 163 L273.8 164.8 L272 170 L270.2 164.8 L265 163 L270.2 161.2 Z"
                            fill="#C59B43" class="royal-bintang-kelip" style="animation-delay: 2.2s;" />
                    </svg>
                </div>

                <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden z-[15]">
                    <div class="royal-foil-sweep absolute -top-1/2 -left-1/3 w-44 h-[220%]"
                        style="background: linear-gradient(90deg, transparent 0%, rgba(212,175,55,0.08) 24%, rgba(229,201,155,0.40) 50%, rgba(196,155,88,0.16) 72%, transparent 100%);">
                    </div>
                </div>

                <div aria-hidden="true" :class="undanganTerbuka ? 'royal-arch-masuk' : 'opacity-0'"
                    class="pointer-events-none absolute inset-2.5 rounded-t-[9.9rem] rounded-b-[1.35rem] border border-[#9E7B4F]/36 z-10">
                </div>

                {{-- Champagne Satin Ribbon Bow & Antique Gold Filigree Top Garland --}}
                <div aria-hidden="true"
                    class="pointer-events-none absolute top-[2.8%] inset-x-3.5 z-[19] flex justify-center"
                    :class="undanganTerbuka ? 'royal-tirai-masuk' : 'opacity-0'">
                    <img src="{{ $asetRoyal['tiraiGading'] }}" alt=""
                        class="w-full h-auto object-contain royal-tirai-ayun drop-shadow-[0_6px_14px_rgba(59,46,37,0.13)]">
                </div>

                {{-- Bottom Ivory English Garden Roses & Gilded Eucalyptus Swag --}}
                <div aria-hidden="true"
                    class="pointer-events-none absolute -bottom-2 inset-x-[-7%] z-[24] flex justify-center"
                    :class="undanganTerbuka ? 'royal-bunga-masuk' : 'opacity-0'">
                    <img src="{{ $asetRoyal['floralBawah'] }}" alt=""
                        class="w-[114%] max-w-none h-auto object-contain royal-bunga-nafas drop-shadow-[0_-8px_20px_rgba(59,46,37,0.14)]">
                </div>

                @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'katedral-cahaya', 'konteks' => 'utama'])

                <div
                    class="relative z-20 flex-1 flex flex-col justify-between items-center px-7 pt-9 pb-34 text-center text-[#3B2E25]">
                    <div :class="undanganTerbuka ? 'royal-hero-baris-1' : 'opacity-0'"
                        class="flex flex-col items-center">
                        <div class="relative w-21 h-21 flex items-center justify-center">
                            <span aria-hidden="true"
                                class="absolute inset-0 rounded-full border border-dashed border-[#9E7B4F]/65 animasi-orbit"
                                style="animation-duration: 34s;"></span>
                            <span aria-hidden="true"
                                class="absolute inset-1 rounded-full border border-[#C59B43]/50 animasi-orbit-balik"
                                style="animation-duration: 48s;"></span>
                            <div :class="undanganTerbuka ? 'royal-hero-segel' : 'opacity-0'"
                                class="relative flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#B8945F] via-[#8E6C42] to-[#5C4327] border-2 border-[#FAF6EE] shadow-[0_12px_24px_-8px_rgba(59,46,37,0.52)] ring-4 ring-white/80">
                                <span class="font-serif text-sm font-bold tracking-widest text-[#FAF6EE]">
                                    {{ $undangan->inisialPria() }}&amp;{{ $undangan->inisialWanita() }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="relative my-auto pt-8 pb-2 w-full max-w-[296px] flex flex-col items-center space-y-3">
                        <span aria-hidden="true" :class="undanganTerbuka ? 'royal-watermark-masuk' : 'opacity-0'"
                            class="pointer-events-none select-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-[62%] font-serif text-[6.5rem] sm:text-[7.2rem] font-bold tracking-[0.06em] text-[#9E7B4F]/[0.1] leading-none whitespace-nowrap">
                            {{ $undangan->inisialPria() }}{{ $undangan->inisialWanita() }}
                        </span>

                        <p :class="undanganTerbuka ? 'royal-hero-baris-1' : 'opacity-0'"
                            class="relative z-10 text-[10px] sm:text-[10.5px] font-bold uppercase tracking-[0.36em] text-[#7B603F]">
                            The Wedding Of
                        </p>

                        <div :class="undanganTerbuka ? 'royal-hero-baris-2' : 'opacity-0'"
                            class="relative z-10 space-y-1">
                            <h2
                                class="font-serif text-[3.05rem] sm:text-[3.4rem] font-bold leading-[0.98] tracking-[0.02em] text-[#2C2119] drop-shadow-[0_1px_0_rgba(255,255,255,0.95)]">
                                <span :class="undanganTerbuka ? 'royal-nama-atas' : 'opacity-0'"
                                    class="block">{{ $undangan->nama_panggilan_pria }}</span>
                                <span :class="undanganTerbuka ? 'royal-nama-tengah' : 'opacity-0'"
                                    class="my-1.5 flex items-center justify-center gap-3.5" aria-hidden="true">
                                    <span class="h-px w-10 bg-gradient-to-r from-transparent to-[#9E7B4F]/70"></span>
                                    <span
                                        class="font-kaligrafi font-normal text-[2.35rem] text-[#9E7B4F] leading-none">&amp;</span>
                                    <span class="h-px w-10 bg-gradient-to-l from-transparent to-[#9E7B4F]/70"></span>
                                </span>
                                <span :class="undanganTerbuka ? 'royal-nama-bawah' : 'opacity-0'"
                                    class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                            </h2>
                        </div>

                        <div :class="undanganTerbuka ? 'royal-hero-kameo' : 'opacity-0'"
                            class="relative z-10 pt-1.5 space-y-1.5">
                            <div
                                class="inline-flex items-center gap-2 rounded-full border border-[#9E7B4F]/45 bg-white/86 backdrop-blur-xs px-3.5 py-1 shadow-xs">
                                <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#9E7B4F]"></span>
                                <p
                                    class="font-serif text-[11px] sm:text-xs font-semibold uppercase tracking-[0.16em] text-[#58432B] whitespace-nowrap">
                                    {{ $tanggalLengkap }}
                                </p>
                                <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#9E7B4F]"></span>
                            </div>
                            <p class="text-[10px] font-semibold tracking-[0.2em] text-[#7B603F]">
                                {{ $hashtagPasangan }}
                            </p>
                        </div>

                        <div :class="undanganTerbuka ? 'royal-hero-bawah' : 'opacity-0'" class="relative z-10 pt-4">
                            <div aria-hidden="true"
                                class="mx-auto w-5 h-8 rounded-full border border-[#7B603F]/65 bg-white/85 flex justify-center pt-1.5 shadow-2xs">
                                <span class="w-1 h-1.5 rounded-full bg-[#58432B] animasi-gulir-roda"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="py-2.5 bg-[#58432B] border-y border-[#E5C99B]/40 overflow-hidden">
        <div
            class="animasi-marquee flex items-center gap-6 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E5C99B]">
            @for ($i = 0; $i < 4; $i++)
                <span>The Royal Wedding</span>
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
    <section data-kartu-tumpuk data-section-pembuka="katedral"
        class="royal-kartu-tumpuk relative bg-[#EFE7DA] px-4 pt-8 pb-24 overflow-hidden">
        <div
            class="relative max-w-md mx-auto rounded-[1.8rem] bg-gradient-to-b from-[#FFFFFF] via-[#FBF8F3] to-[#F4ECDF] border border-[#9E7B4F]/50 p-2 shadow-[0_22px_48px_-18px_rgba(59,46,37,0.28)] overflow-hidden">
            <img src="{{ $asetRoyal['sudutGading'] }}" alt="" aria-hidden="true"
                class="pointer-events-none absolute -top-2 -left-2 w-22 opacity-48">
            <img src="{{ $asetRoyal['sudutGading'] }}" alt="" aria-hidden="true"
                class="pointer-events-none absolute -top-2 -right-2 w-22 -scale-x-100 opacity-48">

            <div
                class="relative z-10 rounded-[1.35rem] border border-[#9E7B4F]/32 px-5 pt-6 pb-7 text-center space-y-5">
                <div class="grid grid-cols-3 items-center max-w-[186px] mx-auto">
                    <span data-gsap="kiri"
                        class="fx-slide-left font-serif text-[2.25rem] font-bold leading-none text-[#58432B]">
                        {{ $undangan->inisialPria() }}
                    </span>
                    <span data-gsap="mekar" data-gsap-delay="0.06"
                        class="font-kaligrafi text-[1.75rem] text-[#9E7B4F]">&amp;</span>
                    <span data-gsap="kanan" data-gsap-delay="0.08"
                        class="fx-slide-right font-serif text-[2.25rem] font-bold leading-none text-[#58432B]">
                        {{ $undangan->inisialWanita() }}
                    </span>
                </div>

                {{-- Cathedral Arch Cameo Portrait Frame (4:5) with Wax-Seal Accent --}}
                @if ($urlFotoPembuka)
                    <div data-gsap="potret" data-gsap-delay="0.1"
                        class="relative mx-auto w-full max-w-[238px] sm:max-w-[250px] pb-3">
                        <div
                            class="p-1.5 rounded-t-[9rem] rounded-b-2xl border-2 border-[#9E7B4F]/60 bg-white shadow-[0_18px_36px_-14px_rgba(59,46,37,0.34)]">
                            <div
                                class="overflow-hidden rounded-t-[8.5rem] rounded-b-xl aspect-[4/5] border border-[#E5C99B]/55">
                                <img src="{{ $urlFotoPembuka }}"
                                    alt="Foto Pembuka {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                    class="w-full h-full object-cover object-top">
                            </div>
                        </div>
                        <div aria-hidden="true"
                            class="absolute bottom-0 left-1/2 -translate-x-1/2 flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-[#B8945F] via-[#8E6C42] to-[#5C4327] border-2 border-[#FAF6EE] shadow-md">
                            <span class="font-serif text-[9px] font-bold tracking-wider text-[#FAF6EE]">
                                {{ $undangan->inisialPria() }}&amp;{{ $undangan->inisialWanita() }}
                            </span>
                        </div>
                    </div>
                @endif

                @if ($undangan->kutipan_ayat)
                    <blockquote data-gsap="naik" data-gsap-delay="0.06" class="px-2 space-y-2.5">
                        <div class="flex items-center justify-center gap-3 px-8" aria-hidden="true">
                            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#9E7B4F]/60"></span>
                            <span class="text-[10px] text-[#9E7B4F]">&#10022;</span>
                            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#9E7B4F]/60"></span>
                        </div>
                        <p class="font-serif italic text-[0.95rem] sm:text-base text-[#3B2E25]/88 leading-relaxed">
                            &ldquo;{{ $undangan->kutipan_ayat }}&rdquo;
                        </p>
                    </blockquote>
                @endif
            </div>
        </div>
    </section>
@endif

<div data-kartu-tumpuk class="bg-[#060D1C] pb-20">
    <section data-diorama-3d="{{ $tierAktif }}"
        class="relative min-h-[96dvh] px-3.5 py-4 flex items-stretch overflow-hidden bg-[#060D1C]">
        <div
            class="relative w-full min-h-[calc(96dvh-2rem)] rounded-[1.6rem] border border-[#C5D4EA]/55 overflow-hidden shadow-2xl"
            style="background: radial-gradient(ellipse 92% 74% at 50% 34%, #162B54 0%, #0B1730 52%, #050B18 100%);">
            <div class="relative w-full h-full flex flex-col justify-between diorama-kamera-3d">
                {{-- Latar Clean Starlight Sapphire + Optional Custom Photo Only --}}
                <div class="absolute inset-0 pointer-events-none overflow-hidden">
                    @if (!empty($urlFotoLatarCustom))
                        <img src="{{ $urlFotoLatarCustom }}" alt="Midnight Elegance"
                            :class="undanganTerbuka ? 'midnight-hero-lensa-masuk' : 'scale-110'"
                            class="w-full h-full object-cover object-center opacity-28">
                    @endif
                    <div aria-hidden="true" class="absolute inset-0 opacity-[0.06]"
                        style="background-image: radial-gradient(rgba(197,212,234,0.92) 0.55px, transparent 0.55px); background-size: 22px 22px;">
                    </div>
                    <div aria-hidden="true" class="midnight-aurora-1 absolute -top-24 left-1/2 -translate-x-1/2 w-[26rem] h-[26rem] rounded-full blur-3xl"
                        style="background: radial-gradient(circle, rgba(164,194,238,0.22) 0%, rgba(44,78,138,0.14) 48%, transparent 72%);">
                    </div>
                    <div aria-hidden="true" class="midnight-aurora-2 absolute -bottom-24 left-1/2 -translate-x-1/2 w-[24rem] h-[24rem] rounded-full blur-3xl"
                        style="background: radial-gradient(circle, rgba(226,211,179,0.16) 0%, rgba(36,64,118,0.1) 52%, transparent 75%);">
                    </div>
                </div>

                <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden z-[15]">
                    <div class="midnight-foil-sweep absolute -top-1/2 -left-1/3 w-36 h-[220%]"
                        style="background: linear-gradient(90deg, transparent 0%, rgba(242,246,252,0.03) 26%, rgba(220,232,250,0.18) 50%, rgba(242,246,252,0.03) 74%, transparent 100%);">
                    </div>
                </div>

                {{-- Subtle Celestial Astrolabe & Constellation Backdrop --}}
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 flex items-center justify-center z-0 overflow-hidden">
                    <svg viewBox="0 0 380 380" class="w-[25rem] h-[25rem] opacity-[0.22] animasi-orbit" style="animation-duration: 76s;">
                        <circle cx="190" cy="190" r="172" fill="none" stroke="#C5D4EA" stroke-width="0.65" stroke-dasharray="2 10"/>
                        <circle cx="190" cy="190" r="146" fill="none" stroke="#E2D3B3" stroke-width="0.55" opacity="0.65"/>
                        <ellipse cx="190" cy="190" rx="164" ry="86" transform="rotate(-24 190 190)" fill="none" stroke="#C5D4EA" stroke-width="0.55" opacity="0.55"/>
                    </svg>
                    <svg viewBox="0 0 380 680" class="absolute inset-0 w-full h-full opacity-75" fill="none">
                        <g stroke="#C5D4EA" stroke-width="0.45" stroke-dasharray="2 5" opacity="0.32">
                            <path d="M56 196 L112 248 L88 308"/>
                            <path d="M324 210 L272 256 L296 318"/>
                            <path d="M68 486 L118 452 L152 496"/>
                            <path d="M312 478 L266 446 L236 492"/>
                        </g>
                        <g fill="#F2F6FC">
                            <path d="M56 191 L57.5 194.5 L61 196 L57.5 197.5 L56 201 L54.5 197.5 L51 196 L54.5 194.5 Z" class="midnight-bintang-kelip"/>
                            <path d="M324 205 L325.5 208.5 L329 210 L325.5 211.5 L324 215 L322.5 211.5 L319 210 L322.5 208.5 Z" class="midnight-bintang-kelip" style="animation-delay: 1.1s;"/>
                            <path d="M88 304 L89.2 306.8 L92 308 L89.2 309.2 L88 312 L86.8 309.2 L84 308 L86.8 306.8 Z" fill="#E2D3B3" class="midnight-bintang-kelip" style="animation-delay: 2.2s;"/>
                            <path d="M296 314 L297.2 316.8 L300 318 L297.2 319.2 L296 322 L294.8 319.2 L292 318 L294.8 316.8 Z" fill="#E2D3B3" class="midnight-bintang-kelip" style="animation-delay: 0.6s;"/>
                            <path d="M68 482 L69.2 484.8 L72 486 L69.2 487.2 L68 490 L66.8 487.2 L64 486 L66.8 484.8 Z" class="midnight-bintang-kelip" style="animation-delay: 1.7s;"/>
                            <path d="M312 474 L313.2 476.8 L316 478 L313.2 479.2 L312 482 L310.8 479.2 L308 478 L310.8 476.8 Z" class="midnight-bintang-kelip" style="animation-delay: 2.8s;"/>
                            <circle cx="112" cy="248" r="1.4" fill="#DCE6F5" opacity="0.7"/>
                            <circle cx="272" cy="256" r="1.4" fill="#DCE6F5" opacity="0.7"/>
                        </g>
                    </svg>
                </div>

                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-2.5 rounded-[1.2rem] border border-[#C5D4EA]/36 z-10">
                </div>

                {{-- Top-Left & Top-Right Platinum Silver & Sapphire Rose Corners --}}
                <img src="{{ $asetMidnight['sudut'] }}" alt="" aria-hidden="true"
                    :class="undanganTerbuka ? 'midnight-sudut-kiri' : 'opacity-0'"
                    class="pointer-events-none absolute top-0 left-0 w-32 sm:w-36 z-[21] drop-shadow-[0_10px_22px_rgba(3,8,18,0.65)]">
                <img src="{{ $asetMidnight['sudut'] }}" alt="" aria-hidden="true"
                    :class="undanganTerbuka ? 'midnight-sudut-kanan' : 'opacity-0'"
                    class="pointer-events-none absolute top-0 right-0 w-32 sm:w-36 z-[21] drop-shadow-[0_10px_22px_rgba(3,8,18,0.65)]">

                {{-- Sculpted Starlight Crescent & Hanging Diamond-Star Pendants (Unique Midnight Signature) --}}
                <div aria-hidden="true"
                    class="pointer-events-none absolute top-0 inset-x-0 flex justify-center z-[19]"
                    :class="undanganTerbuka ? 'midnight-tirai-masuk' : 'opacity-0'">
                    <svg viewBox="0 0 360 198" class="w-full max-w-[360px] h-auto" fill="none">
                        <defs>
                            <linearGradient id="midStarGrad" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#F2F6FC"/>
                                <stop offset="48%" stop-color="#C5D4EA"/>
                                <stop offset="100%" stop-color="#E2D3B3"/>
                            </linearGradient>
                            <linearGradient id="midLineGrad" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#E2D3B3" stop-opacity="0.72"/>
                                <stop offset="100%" stop-color="#C5D4EA" stop-opacity="0.1"/>
                            </linearGradient>
                        </defs>
                        {{-- Graceful deep celestial cradle arc beneath the medallion --}}
                        <path d="M58 0 Q180 196 302 0" stroke="url(#midStarGrad)" stroke-width="0.9" stroke-opacity="0.46"/>
                        <path d="M74 0 Q180 176 286 0" stroke="#C5D4EA" stroke-width="0.6" stroke-dasharray="2 7" stroke-opacity="0.45"/>
                        {{-- Vertical hanging starlight drop chains flanking the crest --}}
                        <g class="midnight-juntai-ayun" style="animation-delay: 0.2s;">
                            <line x1="112" y1="0" x2="112" y2="74" stroke="url(#midLineGrad)" stroke-width="0.75"/>
                            <circle cx="112" cy="36" r="1.4" fill="#F2F6FC" opacity="0.85"/>
                            <path d="M112 66 L114.8 73.2 L122 76 L114.8 78.8 L112 86 L109.2 78.8 L102 76 L109.2 73.2 Z" fill="url(#midStarGrad)" class="midnight-bintang-kelip"/>
                        </g>
                        <g class="midnight-juntai-ayun" style="animation-delay: 1.4s;">
                            <line x1="248" y1="0" x2="248" y2="74" stroke="url(#midLineGrad)" stroke-width="0.75"/>
                            <circle cx="248" cy="36" r="1.4" fill="#F2F6FC" opacity="0.85"/>
                            <path d="M248 66 L250.8 73.2 L258 76 L250.8 78.8 L248 86 L245.2 78.8 L238 76 L245.2 73.2 Z" fill="url(#midStarGrad)" class="midnight-bintang-kelip" style="animation-delay: 1.3s;"/>
                        </g>
                        <g class="midnight-juntai-ayun" style="animation-delay: 2.3s;">
                            <line x1="88" y1="0" x2="88" y2="118" stroke="url(#midLineGrad)" stroke-width="0.65" opacity="0.75"/>
                            <polygon points="88,116 92,123 88,130 84,123" fill="#E2D3B3" opacity="0.88" class="midnight-bintang-kelip" style="animation-delay: 0.7s;"/>
                        </g>
                        <g class="midnight-juntai-ayun" style="animation-delay: 0.8s;">
                            <line x1="272" y1="0" x2="272" y2="118" stroke="url(#midLineGrad)" stroke-width="0.65" opacity="0.75"/>
                            <polygon points="272,116 276,123 272,130 268,123" fill="#E2D3B3" opacity="0.88" class="midnight-bintang-kelip" style="animation-delay: 2.1s;"/>
                        </g>
                        {{-- Soft cradling crescent moon beneath crest --}}
                        <path d="M138 140 A48 48 0 0 0 222 140 A52 40 0 0 1 138 140 Z" fill="url(#midStarGrad)" opacity="0.88"/>
                        {{-- Bottom starlight jewel drop under crescent --}}
                        <line x1="180" y1="158" x2="180" y2="176" stroke="#E2D3B3" stroke-width="0.8" opacity="0.8"/>
                        <path d="M180 172 L182.2 178.8 L189 181 L182.2 183.2 L180 190 L177.8 183.2 L171 181 L177.8 178.8 Z" fill="#F2F6FC" class="midnight-bintang-kelip" style="animation-delay: 0.9s;"/>
                    </svg>
                </div>

                {{-- Bottom Twilight Sapphire & Moonlight Silver Rose Swag --}}
                <div aria-hidden="true"
                    class="pointer-events-none absolute -bottom-2 inset-x-[-7%] z-[24] flex justify-center"
                    :class="undanganTerbuka ? 'midnight-bunga-masuk' : 'opacity-0'">
                    <img src="{{ $asetMidnight['floralBawah'] }}" alt=""
                        class="w-[114%] max-w-none h-auto object-contain midnight-bunga-nafas drop-shadow-[0_-10px_28px_rgba(3,8,18,0.72)]">
                </div>

                @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'bintang-malam', 'konteks' => 'utama'])

                <div
                    class="relative z-20 flex-1 flex flex-col justify-between px-8 pt-12 pb-34 text-center text-[#F2F6FC]">
                    <div :class="undanganTerbuka ? 'midnight-crest-masuk' : 'opacity-0'"
                        class="flex flex-col items-center">
                        <div class="relative w-28 h-28 flex items-center justify-center">
                            <span aria-hidden="true" class="absolute inset-0 rounded-full border border-dashed border-[#C5D4EA]/45 animasi-orbit" style="animation-duration: 42s;"></span>
                            <div class="relative w-24 h-24 flex items-center justify-center rounded-full bg-gradient-to-b from-[#13264B]/95 to-[#081226]/95 border border-[#C5D4EA]/65 ring-4 ring-[#0B1730]/80 shadow-[0_14px_30px_-8px_rgba(0,0,0,0.72)]">
                                <img src="{{ $asetMidnight['crest'] }}" alt="" aria-hidden="true"
                                    class="w-21 h-21 object-contain opacity-95 animasi-ayun-3d">
                                <span
                                    class="absolute midnight-font-judul text-xs font-bold tracking-widest text-[#F2F6FC]">
                                    {{ $undangan->inisialPria() }}&amp;{{ $undangan->inisialWanita() }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="my-auto pt-14 pb-2 space-y-2.5">
                        <p :class="undanganTerbuka ? 'midnight-hero-baris-2' : 'opacity-0'"
                            class="text-[10px] sm:text-[10.5px] font-semibold uppercase tracking-[0.36em] text-[#C5D4EA]">
                            The Wedding Of
                        </p>
                        <h2 :class="undanganTerbuka ? 'midnight-hero-baris-2' : 'opacity-0'"
                            class="midnight-font-judul text-[2.75rem] sm:text-[3.2rem] font-bold tracking-[0.03em] leading-[1.04] text-white drop-shadow-[0_6px_22px_rgba(0,0,0,0.62)]">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="my-1.5 flex items-center justify-center gap-3.5" aria-hidden="true">
                                <span class="h-px w-10 bg-gradient-to-r from-transparent to-[#C5D4EA]/85"></span>
                                <span
                                    class="font-kaligrafi font-normal text-[2.25rem] text-[#E2D3B3] leading-none">&amp;</span>
                                <span class="h-px w-10 bg-gradient-to-l from-transparent to-[#C5D4EA]/85"></span>
                            </span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h2>

                        <div :class="undanganTerbuka ? 'midnight-hero-baris-3' : 'opacity-0'" class="pt-1.5 space-y-1.5">
                            <div class="inline-flex items-center gap-2 rounded-full border border-[#C5D4EA]/55 bg-[#060D1C]/72 backdrop-blur-xs px-3.5 py-1 shadow-xs">
                                <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#E2D3B3]"></span>
                                <p class="text-[10.5px] sm:text-xs font-semibold uppercase tracking-[0.22em] text-[#DCE6F5] whitespace-nowrap">
                                    {{ $tanggalLengkap }}
                                </p>
                                <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#E2D3B3]"></span>
                            </div>
                            <p class="text-[10px] tracking-[0.22em] text-[#E2D3B3]">
                                {{ $hashtagPasangan }}
                            </p>
                        </div>

                        <div :class="undanganTerbuka ? 'midnight-hero-bawah' : 'opacity-0'" class="pt-4">
                            <div aria-hidden="true"
                                class="mx-auto w-5 h-8 rounded-full border border-[#C5D4EA]/70 bg-[#060D1C]/55 flex justify-center pt-1.5">
                                <span class="w-1 h-1.5 rounded-full bg-[#F2F6FC] animasi-gulir-roda"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="py-2.5 bg-[#101E3A] border-y border-[#C5D4EA]/40 overflow-hidden">
        <div
            class="animasi-marquee flex items-center gap-6 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#DCE6F5]">
            @for ($i = 0; $i < 4; $i++)
                <span>Midnight Elegance</span>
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
    <section data-kartu-tumpuk data-section-pembuka="starlight"
        class="midnight-kartu-tumpuk relative bg-[#091326] px-4 pt-8 pb-24 overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 86% 58% at 50% 24%, rgba(25, 48, 92, 0.56) 0%, rgba(9, 19, 38, 0.94) 64%, #050B18 100%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.06]"
            style="background-image: radial-gradient(rgba(197,212,234,0.92) 0.55px, transparent 0.55px); background-size: 22px 22px;">
        </div>

        <div
            class="relative z-10 max-w-md mx-auto rounded-[1.8rem] bg-gradient-to-b from-[#132548] via-[#0E1C36] to-[#081123] border border-[#C5D4EA]/48 shadow-[0_24px_54px_-18px_rgba(3,8,18,0.9)] overflow-hidden px-6 pt-6 pb-9 text-center space-y-5">
            <span aria-hidden="true"
                class="pointer-events-none absolute inset-2.5 rounded-[1.35rem] border border-[#C5D4EA]/22"></span>
            <span aria-hidden="true" class="pointer-events-none absolute top-4 left-4 text-[9px] text-[#E2D3B3]/75">&#10022;</span>
            <span aria-hidden="true" class="pointer-events-none absolute top-4 right-4 text-[9px] text-[#E2D3B3]/75">&#10022;</span>
            <span aria-hidden="true" class="pointer-events-none absolute bottom-4 left-4 text-[9px] text-[#E2D3B3]/75">&#10022;</span>
            <span aria-hidden="true" class="pointer-events-none absolute bottom-4 right-4 text-[9px] text-[#E2D3B3]/75">&#10022;</span>

            <div class="relative z-10 grid grid-cols-3 items-center max-w-[186px] mx-auto pt-1">
                <span data-gsap="kiri"
                    class="fx-slide-left midnight-font-judul text-[2.2rem] font-bold leading-none text-[#F2F6FC]">
                    {{ $undangan->inisialPria() }}
                </span>
                <span data-gsap="mekar" data-gsap-delay="0.06"
                    class="font-kaligrafi text-[1.75rem] text-[#E2D3B3]">&amp;</span>
                <span data-gsap="kanan" data-gsap-delay="0.08"
                    class="fx-slide-right midnight-font-judul text-[2.2rem] font-bold leading-none text-[#F2F6FC]">
                    {{ $undangan->inisialWanita() }}
                </span>
            </div>

            {{-- Celestial Starlight Pill-Capsule Portrait Frame (4:5) --}}
            @if ($urlFotoPembuka)
                <div data-gsap="potret" data-gsap-delay="0.1" class="relative z-10 mx-auto w-full max-w-[234px] sm:max-w-[248px] p-2.5">
                    <span aria-hidden="true" class="pointer-events-none absolute inset-0 rounded-full border border-dashed border-[#C5D4EA]/45"></span>
                    <span aria-hidden="true" class="pointer-events-none absolute -top-1.5 left-1/2 -translate-x-1/2 text-[11px] leading-none text-[#E2D3B3]">&#10022;</span>
                    <span aria-hidden="true" class="pointer-events-none absolute -bottom-1.5 left-1/2 -translate-x-1/2 text-[11px] leading-none text-[#E2D3B3]">&#10022;</span>
                    <span aria-hidden="true" class="pointer-events-none absolute top-1/2 -left-1.5 -translate-y-1/2 text-[10px] leading-none text-[#C5D4EA]">&#10022;</span>
                    <span aria-hidden="true" class="pointer-events-none absolute top-1/2 -right-1.5 -translate-y-1/2 text-[10px] leading-none text-[#C5D4EA]">&#10022;</span>

                    <div class="rounded-full border border-[#C5D4EA]/70 bg-gradient-to-b from-[#1A325F] via-[#0B1730] to-[#060D1C] p-1.5 shadow-[0_18px_40px_-14px_rgba(3,8,18,0.92)]">
                        <div class="overflow-hidden rounded-full border border-[#E2D3B3]/35 aspect-[4/5]">
                            <img src="{{ $urlFotoPembuka }}"
                                alt="Foto Pembuka {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                class="w-full h-full object-cover object-top">
                        </div>
                    </div>
                </div>
            @endif

            @if ($undangan->kutipan_ayat)
                <blockquote data-gsap="naik" data-gsap-delay="0.06" class="relative z-10 px-2 space-y-2.5">
                    <div class="flex items-center justify-center gap-3 px-8" aria-hidden="true">
                        <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C5D4EA]/60"></span>
                        <span class="text-[10px] text-[#E2D3B3]">&#10022;</span>
                        <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C5D4EA]/60"></span>
                    </div>
                    <p class="midnight-font-judul italic text-[0.96rem] sm:text-base text-[#DCE6F5]/92 leading-relaxed">
                        &ldquo;{{ $undangan->kutipan_ayat }}&rdquo;
                    </p>
                </blockquote>
            @endif
        </div>
    </section>
@endif

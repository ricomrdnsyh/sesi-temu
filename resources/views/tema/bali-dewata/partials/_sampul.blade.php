<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
>
    <div class="relative w-full h-full flex flex-col justify-between overflow-hidden bg-gradient-to-b from-[#2E1529] via-[#412039] to-[#200E1D]">
        {{-- Latar Toile Pura Bali & Tenun Songket Plum --}}
        <img
            src="{{ $asetBali['latarBali'] }}"
            alt=""
            aria-hidden="true"
            @if (!$pakaiFotoSampul) fetchpriority="high" decoding="sync" @else decoding="async" @endif
            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center {{ $pakaiFotoSampul ? 'opacity-[0.18]' : 'opacity-32 animasi-nafas' }}"
        >
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-[2] opacity-[0.16] bali-songket-gelap"
            style="-webkit-mask-image: radial-gradient(ellipse 72% 62% at 50% 48%, rgba(0,0,0,0.08) 0%, rgba(0,0,0,0.88) 76%, rgba(0,0,0,1) 100%); mask-image: radial-gradient(ellipse 72% 62% at 50% 48%, rgba(0,0,0,0.08) 0%, rgba(0,0,0,0.88) 76%, rgba(0,0,0,1) 100%);"
        ></div>

        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-[3] bali-pendar-aura"
            style="background: radial-gradient(ellipse 74% 50% at 50% 46%, rgba(232,206,130,0.18) 0%, rgba(155,90,136,0.16) 46%, rgba(24,10,22,0.78) 100%);"
        ></div>

        {{-- Semburat Anggrek & Kamboja Bali di Sudut Atas + Ukiran Prada Emas di Bawah --}}
        <img
            src="{{ $asetBali['anggrekSudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-2 -left-1 w-24 sm:w-28 opacity-85 z-[6]"
        >
        <img
            src="{{ $asetBali['anggrekSudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-2 -right-1 w-24 sm:w-28 -scale-x-100 opacity-85 z-[6]"
        >
        <img
            src="{{ $asetBali['sudutUkiran'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute bottom-3 left-3 w-16 sm:w-20 -scale-y-100 opacity-55 z-[6]"
        >
        <img
            src="{{ $asetBali['sudutUkiran'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute bottom-3 right-3 w-16 sm:w-20 -scale-x-100 -scale-y-100 opacity-55 z-[6]"
        >

        {{-- Lis Songket Prada Bali di Tepi Atas & Bawah --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 top-0 h-2.5 opacity-90 z-[7]"
            style="background-image: url('{{ $asetBali['lisBali'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;"
        ></div>
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 bottom-0 h-2.5 opacity-90 z-[7]"
            style="background-image: url('{{ $asetBali['lisBali'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;"
        ></div>

        {{-- Bingkai Kubah Kori Agung Tipis di Sekeliling Sampul --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-3.5 inset-y-4 z-[12]">
            <div class="absolute inset-0 rounded-t-[4.5rem] rounded-b-[1.2rem] border border-[#E8CE82]/45"></div>
            <div class="absolute inset-[5px] rounded-t-[4.2rem] rounded-b-[0.95rem] border border-[#D7B2DD]/30"></div>
        </div>

        {{-- ClipPath Gerbang Kori Agung / Lotus Ogee Arch Khas Bali --}}
        <svg aria-hidden="true" class="absolute w-0 h-0 overflow-hidden pointer-events-none" focusable="false">
            <defs>
                <clipPath id="bali-kori-arch-clip" clipPathUnits="objectBoundingBox">
                    <path d="M 0.50,0.015 C 0.62,0.08 0.88,0.14 0.96,0.34 L 0.96,0.92 C 0.96,0.965 0.92,0.985 0.87,0.985 L 0.13,0.985 C 0.08,0.985 0.04,0.965 0.04,0.92 L 0.04,0.34 C 0.12,0.14 0.38,0.08 0.50,0.015 Z" />
                </clipPath>
            </defs>
        </svg>

        @if ($pakaiFotoSampul)
            <header class="relative z-20 shrink-0 flex flex-col items-center px-7 {{ $tampilBarDemo ? 'pt-5 sm:pt-6' : 'pt-6 sm:pt-7' }} pb-1 text-center text-[#FBF6FA] bali-masuk-1">
                <div class="flex items-center justify-center gap-2">
                    <img
                        src="{{ $asetBali['puraMeru'] }}"
                        alt=""
                        aria-hidden="true"
                        decoding="async"
                        class="w-24 sm:w-28 opacity-95 drop-shadow-[0_4px_12px_rgba(14,5,12,0.85)] animasi-ayun-3d"
                    >
                </div>

                <p class="mt-1.5 text-[8.5px] sm:text-[9px] font-semibold uppercase tracking-[0.34em] text-[#E8CE82]">
                    {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                </p>

                <h1 class="mt-1 flex flex-wrap items-baseline justify-center gap-x-2 text-[#FFFBF5] drop-shadow-[0_4px_18px_rgba(14,5,12,0.88)]">
                    <span class="font-serif font-semibold uppercase text-[1.75rem] sm:text-[2rem] tracking-[0.1em] leading-[1.08]">
                        {{ $undangan->nama_panggilan_pria }}
                    </span>
                    <span class="font-kaligrafi font-normal text-[2rem] sm:text-[2.3rem] text-[#E8CE82] leading-none">
                        &amp;
                    </span>
                    <span class="font-serif font-semibold uppercase text-[1.75rem] sm:text-[2rem] tracking-[0.1em] leading-[1.08]">
                        {{ $undangan->nama_panggilan_wanita }}
                    </span>
                </h1>

                <p class="mt-1 inline-flex items-center gap-2 text-[8.5px] sm:text-[9px] font-medium uppercase tracking-[0.26em] text-[#F1DFEE]">
                    <span class="w-1 h-1 rotate-45 bg-[#E8CE82]"></span>
                    <span>{{ $tanggalLengkap }}</span>
                    <span class="w-1 h-1 rotate-45 bg-[#E8CE82]"></span>
                </p>
            </header>

            {{-- Bingkai Portal Gerbang Kori Agung Berpuncak Teratai (Berbeda dari Kartus Bertakik Tema Lain) --}}
            <div class="relative z-20 flex-1 min-h-0 w-full flex items-center justify-center px-6 pt-0 pb-6 [container-type:size] bali-masuk-2">
                <div
                    class="relative mx-auto flex items-center justify-center"
                    style="width: min(67cqw, 244px, calc(89cqh * 0.72)); aspect-ratio: 244 / 338;"
                >
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -inset-4 rounded-t-[8rem] rounded-b-[2rem] bali-pendar-aura"
                        style="background: radial-gradient(ellipse at center, rgba(232,206,130,0.28) 0%, rgba(155,90,136,0.18) 54%, transparent 74%);"
                    ></div>

                    {{-- Garis Lengkung Kori Agung Ganda Prada Emas --}}
                    <svg aria-hidden="true" viewBox="0 0 260 360" preserveAspectRatio="none"
                        class="pointer-events-none absolute -inset-2 w-[calc(100%+16px)] h-[calc(100%+16px)] z-20 drop-shadow-[0_10px_24px_rgba(14,5,12,0.68)]">
                        <path d="M 130,6 C 162,28 228,50 248,122 L 248,332 C 248,348 238,354 224,354 L 36,354 C 22,354 12,348 12,332 L 12,122 C 32,50 98,28 130,6 Z"
                            fill="none" stroke="#F0DA96" stroke-width="2.4" />
                        <path d="M 130,15 C 159,35 220,56 240,124 L 240,327 C 240,340 232,346 220,346 L 40,346 C 28,346 20,340 20,327 L 20,124 C 40,56 101,35 130,15 Z"
                            fill="none" stroke="#C9A043" stroke-width="1.2" stroke-dasharray="4 3" />
                        <polygon points="130,1 136,8 130,15 124,8" fill="#F0DA96" />
                    </svg>

                    <div class="relative w-full h-full bg-[#241020] shadow-[0_24px_48px_rgba(12,4,10,0.82)]"
                        style="-webkit-clip-path: url(#bali-kori-arch-clip); clip-path: url(#bali-kori-arch-clip);">
                        <img
                            src="{{ $urlFotoSampul }}"
                            alt="Foto Sampul {{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                            fetchpriority="high"
                            decoding="sync"
                            class="w-full h-full object-cover object-[50%_20%] animasi-nafas"
                        >
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-[#200E1D]/76 via-[#200E1D]/18 to-transparent"
                        ></div>
                    </div>

                    {{-- Medali Berlian Prada Monogram di Dasar Gerbang --}}
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -bottom-3 left-1/2 -translate-x-1/2 z-30 flex items-center justify-center px-4 py-1 rounded-full bg-gradient-to-r from-[#3A1C33] via-[#582B4C] to-[#3A1C33] border border-[#F0DA96] ring-2 ring-[#241020] shadow-[0_8px_18px_rgba(12,4,10,0.75)]"
                    >
                        <span class="font-serif text-[10px] font-bold tracking-[0.16em] text-[#F0DA96] leading-none whitespace-nowrap">
                            {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-sm text-[#FFFBF5] mx-[3px]">&amp;</span>{{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="relative z-20 shrink-0 px-7 pt-0 pb-14 sm:pb-16 text-center text-[#FBF6FA]">
                <div class="bali-masuk-3 space-y-2.5">
                    {{-- Plakat Lontar Tamu Bernuansa Plum Translusen & Berlian Sudut Prada Emas --}}
                    <div class="relative mx-auto max-w-[274px] rounded-2xl border border-[#E8CE82]/65 bg-[#200E1D]/78 backdrop-blur-sm px-5 py-2 text-[#FBF6FA] shadow-[0_14px_28px_-10px_rgba(10,3,9,0.85)]">
                        <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E8CE82]"></span>
                        <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E8CE82]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E8CE82]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E8CE82]"></span>
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[8px] font-medium uppercase tracking-[0.26em] text-[#E8CE82]">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="mt-0.5 font-serif text-[1.24rem] sm:text-[1.35rem] font-semibold text-[#FFFBF5] leading-snug">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <div class="pt-0.5">
                        <button
                            type="button"
                            @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                            @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                            @click="bukaUndangan()"
                            class="bali-tombol-prada bali-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full ring-1 ring-[#F0DA96]/65 ring-offset-2 ring-offset-[#241020] px-8 py-2.5 text-[10.5px] sm:text-[11px] font-bold uppercase tracking-[0.22em] active:scale-[0.98] transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5 shrink-0 text-[#2B1526]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                        </button>
                    </div>

                    <p class="text-[8.5px] italic text-[#F1DFEE]/80 tracking-wide max-w-[235px] mx-auto leading-snug">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @else
            <div class="relative z-20 flex-1 flex flex-col items-center justify-center px-8 pt-8 pb-24 text-center text-[#FBF6FA]">
                <div class="w-full max-w-[300px] space-y-5">
                    <div class="bali-masuk-1 space-y-2">
                        <img
                            src="{{ $asetBali['puraMeru'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="w-32 sm:w-36 mx-auto opacity-95 drop-shadow-[0_6px_16px_rgba(12,4,10,0.85)] animasi-ayun-3d"
                        >
                        <p class="pt-1 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E8CE82]">
                            {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                        </p>
                        <h1 class="font-serif text-[2.2rem] sm:text-[2.5rem] font-semibold uppercase tracking-[0.1em] leading-[1.08] text-[#FFFBF5] pt-0.5">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="block font-kaligrafi normal-case tracking-normal font-normal text-3xl text-[#E8CE82] my-0.5">&amp;</span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h1>
                        <img
                            src="{{ $asetBali['ukiranPembatas'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="mx-auto w-36 opacity-85"
                        >
                        <p class="text-[10px] font-medium uppercase tracking-[0.26em] text-[#F1DFEE]">
                            {{ $tanggalLengkap }}
                        </p>
                    </div>

                    <div class="bali-masuk-2 pt-1">
                        <div class="relative mx-auto max-w-[274px] rounded-2xl border border-[#E8CE82]/65 bg-[#200E1D]/78 backdrop-blur-sm px-5 py-2 text-[#FBF6FA]">
                            <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E8CE82]"></span>
                            <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E8CE82]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E8CE82]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E8CE82]"></span>
                            <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                            <p class="text-[8px] font-medium uppercase tracking-[0.26em] text-[#E8CE82]">
                                {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                            </p>
                            <p class="mt-0.5 font-serif text-[1.24rem] sm:text-[1.35rem] font-semibold text-[#FFFBF5] leading-snug">
                                {{ $namaTamu }}
                            </p>
                        </div>
                    </div>

                    <div class="bali-masuk-3 space-y-2.5 pt-1">
                        <div>
                            <button
                                type="button"
                                @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                                @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                                @click="bukaUndangan()"
                                class="bali-tombol-prada bali-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-8 py-2.5 text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] active:scale-[0.98] transition cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 shrink-0 text-[#2B1526]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                                <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                            </button>
                        </div>

                        <p class="text-[9.5px] italic text-[#F1DFEE]/80 max-w-[235px] mx-auto leading-relaxed">
                            {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

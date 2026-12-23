{{-- Sampul Palembang Ampera: Gading Songket Terang + Lis Tumpal Emas, Kartus Palembang & Rumah Limas --}}
<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
    aria-label="Sampul Undangan"
>
    <div class="relative w-full h-full flex flex-col justify-between overflow-hidden bg-gradient-to-b from-[#FDFBF6] via-[#FAF3E6] to-[#EFE2CC]">
        {{-- Latar Rumah Limas & Jembatan Ampera Samar + Tenun Songket Gading Halus --}}
        <img
            src="{{ $urlFotoLatar }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.16] scale-[1.03]"
        >
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-[2] opacity-85 palembang-songket-terang"
            style="-webkit-mask-image: radial-gradient(ellipse 76% 64% at 50% 48%, rgba(0,0,0,0.12) 0%, rgba(0,0,0,0.88) 74%, rgba(0,0,0,1) 100%); mask-image: radial-gradient(ellipse 76% 64% at 50% 48%, rgba(0,0,0,0.12) 0%, rgba(0,0,0,0.88) 74%, rgba(0,0,0,1) 100%);"
        ></div>
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-[3]"
            style="background: radial-gradient(ellipse 80% 54% at 50% 45%, rgba(255,253,248,0.88) 0%, rgba(250,243,230,0.74) 50%, rgba(236,221,196,0.92) 100%);"
        ></div>

        {{-- Lis Rumbai Tumpal Pucuk Rebung Songket Emas di Tepi Atas & Bawah --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[22px] z-[8] palembang-lis-tumpal"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-[22px] z-[8] palembang-lis-tumpal-bawah"></div>

        {{-- Bingkai Kartus Songket Emas Tipis di Sekeliling Sampul --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-3.5 inset-y-5 z-[9]">
            <div class="w-full h-full rounded-[1.5rem] border border-[#C89B3C]/78 relative">
                <div class="absolute inset-[5px] rounded-[1.2rem] border border-[#D6AE54]/44"></div>
                <span class="absolute top-2.5 left-2.5 w-2 h-2 rotate-45 border border-[#C89B3C] bg-[#FAF3E6]"></span>
                <span class="absolute top-2.5 right-2.5 w-2 h-2 rotate-45 border border-[#C89B3C] bg-[#FAF3E6]"></span>
                <span class="absolute bottom-2.5 left-2.5 w-2 h-2 rotate-45 border border-[#C89B3C] bg-[#FAF3E6]"></span>
                <span class="absolute bottom-2.5 right-2.5 w-2 h-2 rotate-45 border border-[#C89B3C] bg-[#FAF3E6]"></span>
            </div>
        </div>

        {{-- Siluet Rumah Limas Palembang Halus di Dasar Sampul --}}
        <img
            src="{{ $asetPalembang['limas'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute -bottom-1 left-1/2 -translate-x-1/2 z-[6] w-68 opacity-[0.14]"
        >

        {{-- ClipPath Kartus Kubah Berundak Khas Palembang (Selaras Bingkai Emas pada Video Hero) --}}
        <svg aria-hidden="true" class="absolute w-0 h-0 overflow-hidden pointer-events-none" focusable="false">
            <defs>
                <clipPath id="palembang-kartus-clip" clipPathUnits="objectBoundingBox">
                    <path d="M 0.30,0.03 L 0.70,0.03 C 0.72,0.09 0.79,0.12 0.86,0.12 C 0.87,0.17 0.92,0.20 0.96,0.21 L 0.96,0.88 C 0.96,0.95 0.91,0.985 0.84,0.985 L 0.16,0.985 C 0.09,0.985 0.04,0.95 0.04,0.88 L 0.04,0.21 C 0.08,0.20 0.13,0.17 0.14,0.12 C 0.21,0.12 0.28,0.09 0.30,0.03 Z" />
                </clipPath>
            </defs>
        </svg>

        @if (!$tanpaFoto)
            <div class="relative z-20 flex-1 min-h-0 flex flex-col justify-between">
                {{-- Header Mahkota Aesan Gede & Nama Mempelai --}}
                <div class="relative z-20 shrink-0 px-7 {{ $tampilBarDemo ? 'pt-8 sm:pt-9' : 'pt-9 sm:pt-10' }} pb-1 text-center text-[#4A121C]">
                    <div class="palembang-masuk-1 flex flex-col items-center space-y-1">
                        <img
                            src="{{ $asetPalembang['mahkota'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="w-32 sm:w-36 opacity-98 drop-shadow-[0_2px_8px_rgba(74,18,28,0.14)]"
                        >

                        <div class="flex items-center justify-center gap-2 pt-0.5">
                            <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#C89B3C]/90"></span>
                            <p class="text-[8.5px] sm:text-[9px] font-bold uppercase tracking-[0.36em] text-[#8B1D2C]">
                                {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
                            </p>
                            <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#C89B3C]/90"></span>
                        </div>

                        <h1 class="pt-0.5 flex flex-wrap items-baseline justify-center gap-x-2 text-[#4A121C] drop-shadow-[0_2px_10px_rgba(255,253,248,0.9)]">
                            <span class="palembang-serif font-semibold text-[2rem] sm:text-[2.3rem] tracking-[0.05em] leading-[1.05]">
                                {{ $undangan->nama_panggilan_pria }}
                            </span>
                            <span class="font-kaligrafi font-normal text-[2.25rem] sm:text-[2.55rem] text-[#C89B3C] leading-none">
                                &amp;
                            </span>
                            <span class="palembang-serif font-semibold text-[2rem] sm:text-[2.3rem] tracking-[0.05em] leading-[1.05]">
                                {{ $undangan->nama_panggilan_wanita }}
                            </span>
                        </h1>

                        <div class="flex items-center justify-center gap-2 pt-0.5">
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#C89B3C]"></span>
                            <p class="text-[9px] sm:text-[9.5px] font-semibold uppercase tracking-[0.26em] text-[#6E4A45]">
                                {{ $tanggalLengkap }}
                            </p>
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#C89B3C]"></span>
                        </div>
                    </div>
                </div>

                {{-- Bingkai Kartus Palembang Ganda Emas Diraja (Tengah) --}}
                <div class="relative z-20 flex-1 min-h-0 flex items-center justify-center px-6 pt-0 pb-6 [container-type:size]">
                    <div
                        class="palembang-masuk-2 relative mx-auto flex items-center justify-center"
                        style="width: min(72cqw, 258px, calc(91cqh * 0.73)); aspect-ratio: 250 / 342;"
                    >
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute -inset-4 rounded-[2.5rem]"
                            style="background: radial-gradient(ellipse at center, rgba(255,253,248,0.92) 0%, rgba(226,188,108,0.34) 54%, transparent 74%);"
                        ></div>

                        {{-- Garis Kartus Palembang Ganda Emas Berundak --}}
                        <svg aria-hidden="true" viewBox="0 0 260 360" preserveAspectRatio="none"
                            class="pointer-events-none absolute -inset-2 w-[calc(100%+16px)] h-[calc(100%+16px)] z-20 drop-shadow-[0_10px_20px_rgba(74,18,28,0.20)]">
                            <path d="M 78,12 L 182,12 C 187,32 205,43 224,43 C 226,61 239,72 249,76 L 249,317 C 249,341 236,354 218,354 L 42,354 C 24,354 11,341 11,317 L 11,76 C 21,72 34,61 36,43 C 55,43 73,32 78,12 Z"
                                fill="none" stroke="#C89B3C" stroke-width="2.6" />
                            <path d="M 84,21 L 176,21 C 181,38 198,50 215,51 C 218,67 230,78 240,82 L 240,312 C 240,333 229,345 213,345 L 47,345 C 31,345 20,333 20,312 L 20,82 C 30,78 42,67 45,51 C 62,50 79,38 84,21 Z"
                                fill="none" stroke="#8B1D2C" stroke-opacity="0.55" stroke-width="1.15" stroke-dasharray="4 3" />
                            <polygon points="130,3 137,11 130,19 123,11" fill="#8B1D2C" stroke="#E8C56E" stroke-width="1.2" />
                        </svg>

                        <div class="relative w-full h-full bg-[#EFE4D4] shadow-[0_22px_42px_-12px_rgba(74,18,28,0.32)]"
                            style="-webkit-clip-path: url(#palembang-kartus-clip); clip-path: url(#palembang-kartus-clip);">
                            <img
                                src="{{ $urlFotoSampul }}"
                                alt="Sampul {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                fetchpriority="high"
                                decoding="sync"
                                class="w-full h-full object-cover object-[50%_18%] animasi-nafas"
                            >
                            <div
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-x-0 bottom-0 h-14 bg-gradient-to-t from-[#4A121C]/52 via-[#4A121C]/10 to-transparent"
                            ></div>
                        </div>

                        {{-- Medali Monogram Songket Marun & Emas di Dasar Kartus --}}
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute -bottom-3 left-1/2 -translate-x-1/2 z-30 flex items-center justify-center px-4 py-1 rounded-full bg-gradient-to-r from-[#5E101D] via-[#7A1626] to-[#5E101D] border border-[#E8C56E] ring-2 ring-[#FAF3E6] shadow-[0_8px_18px_rgba(74,18,28,0.28)]"
                        >
                            <span class="palembang-serif text-[10px] font-bold tracking-[0.16em] text-[#F8E3A0] leading-none whitespace-nowrap">
                                {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-sm text-[#FFFBF0] mx-[3px]">&amp;</span>{{ $undangan->inisialWanita() }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Watikah Tamu Gading & Tombol Buka Undangan Marun Songket --}}
                <div class="relative z-20 shrink-0 px-7 pt-0 pb-14 sm:pb-16 text-center text-[#4A121C]">
                    <div class="palembang-masuk-3 space-y-2.5">
                        <div class="relative mx-auto max-w-[274px] rounded-2xl border border-[#C89B3C]/85 bg-white/90 backdrop-blur-sm px-5 py-2 shadow-[0_12px_26px_-12px_rgba(74,18,28,0.22)]">
                            <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#C89B3C]"></span>
                            <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#C89B3C]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#C89B3C]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#C89B3C]"></span>
                            <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                            <p class="text-[8px] font-medium uppercase tracking-[0.26em] text-[#A67C2E]">
                                {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                            </p>
                            <p class="mt-0.5 palembang-serif text-[1.24rem] sm:text-[1.35rem] font-semibold text-[#4A121C] leading-snug truncate">
                                {{ $namaTamu }}
                            </p>
                        </div>

                        <div class="pt-0.5">
                            <button
                                type="button"
                                @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                                @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                                @click="bukaUndangan()"
                                class="palembang-tombol-marun palembang-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2.5 min-w-[224px] rounded-full ring-1 ring-[#C89B3C]/70 ring-offset-2 ring-offset-[#FAF3E6] px-8 py-2.5 text-[11px] font-bold uppercase tracking-[0.22em] transition active:scale-95 cursor-pointer"
                            >
                                <svg class="w-4 h-4 shrink-0 text-[#F8E3A0]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2" />
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                </svg>
                                <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                            </button>
                        </div>

                        <p class="text-[9px] italic text-[#6E4A45] leading-snug">
                            {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                        </p>
                    </div>
                </div>
            </div>
        @else
            {{-- Mode Tanpa Foto (?tf=1): Rumah Limas + Gading Songket Terang --}}
            <div class="relative z-20 flex-1 flex flex-col items-center justify-between px-7 py-10 text-center text-[#4A121C]">
                <div class="palembang-masuk-1 space-y-2 pt-3">
                    <img src="{{ $asetPalembang['limas'] }}" alt="" aria-hidden="true" decoding="async"
                        class="w-36 mx-auto opacity-95 drop-shadow-[0_6px_14px_rgba(74,18,28,0.18)]">
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.42em] text-[#8B1D2C]">
                        {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
                    </p>
                </div>

                <div class="palembang-masuk-2 space-y-3 my-auto">
                    <h1 class="palembang-serif text-4xl sm:text-[2.75rem] font-semibold tracking-[0.06em] leading-tight text-[#4A121C]">
                        <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                        <span class="block font-kaligrafi font-normal text-4xl text-[#C89B3C] my-0.5">&amp;</span>
                        <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                    </h1>

                    <img src="{{ $asetPalembang['mahkota'] }}" alt="" aria-hidden="true" decoding="async"
                        class="w-36 mx-auto opacity-95">

                    <p class="text-[10.5px] font-semibold uppercase tracking-[0.28em] text-[#6E4A45]">
                        {{ $tanggalLengkap }}
                    </p>
                </div>

                <div class="palembang-masuk-3 w-full space-y-3 pb-8">
                    <div class="relative mx-auto max-w-[274px] rounded-2xl border border-[#C89B3C]/85 bg-white/90 backdrop-blur-sm px-5 py-2 shadow-md">
                        <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#C89B3C]"></span>
                        <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#C89B3C]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#C89B3C]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#C89B3C]"></span>
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[8px] font-medium uppercase tracking-[0.26em] text-[#A67C2E]">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="mt-0.5 palembang-serif text-[1.24rem] sm:text-[1.35rem] font-semibold text-[#4A121C] leading-snug truncate">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <button
                        type="button"
                        @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                        @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                        @click="bukaUndangan()"
                        class="palembang-tombol-marun palembang-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2.5 min-w-[224px] rounded-full px-8 py-2.5 text-[11px] font-bold uppercase tracking-[0.22em] transition active:scale-95 cursor-pointer"
                    >
                        <svg class="w-4 h-4 shrink-0 text-[#F8E3A0]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="20" height="16" x="2" y="4" rx="2" />
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                        </svg>
                        <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                    </button>

                    <p class="text-[9px] italic text-[#6E4A45] leading-snug">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @endif
    </div>
</section>

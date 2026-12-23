{{-- Sampul Dayak Borneo: Kayu Ulin Gelap & Ukiran Emas Kalalawit, Kartus Berundak & Rumah Betang --}}
<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
    aria-label="Sampul Undangan"
>
    <div class="relative w-full h-full flex flex-col justify-between overflow-hidden bg-gradient-to-b from-[#1D1713] via-[#271F18] to-[#130F0C]">
        {{-- Latar Rumah Betang & Hutan Kalimantan Samar + Motif Manik Halus --}}
        <img
            src="{{ $urlFotoLatar }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.12] scale-[1.03]"
        >
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-[2] opacity-85 dayak-manik-gelap"
            style="-webkit-mask-image: radial-gradient(ellipse 76% 64% at 50% 48%, rgba(0,0,0,0.18) 0%, rgba(0,0,0,0.90) 74%, rgba(0,0,0,1) 100%); mask-image: radial-gradient(ellipse 76% 64% at 50% 48%, rgba(0,0,0,0.18) 0%, rgba(0,0,0,0.90) 74%, rgba(0,0,0,1) 100%);"
        ></div>
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-[3]"
            style="background: radial-gradient(ellipse 80% 54% at 50% 44%, rgba(223,184,94,0.16) 0%, rgba(32,74,56,0.20) 48%, rgba(14,10,8,0.88) 100%);"
        ></div>

        {{-- Lis Ukiran Kalalawit & Talawang Emas di Tepi Atas & Bawah --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[22px] z-[8] dayak-lis-kalalawit"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-[22px] z-[8] dayak-lis-kalalawit-bawah"></div>

        {{-- Ornamen Sudut Ukiran Aso & Bulu Enggang --}}
        <img
            src="{{ $asetDayak['sudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-4 left-2 z-[9] w-24 sm:w-26 opacity-90 drop-shadow-[0_4px_12px_rgba(8,6,4,0.75)]"
        >
        <img
            src="{{ $asetDayak['sudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-4 right-2 z-[9] w-24 sm:w-26 opacity-90 -scale-x-100 drop-shadow-[0_4px_12px_rgba(8,6,4,0.75)]"
        >

        {{-- Bingkai Tipis Emas di Sekeliling Sampul --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-3.5 inset-y-5 z-[7]">
            <div class="w-full h-full rounded-[1.5rem] border border-[#DFB85E]/55 relative">
                <div class="absolute inset-[5px] rounded-[1.2rem] border border-[#C69738]/28"></div>
                <span class="absolute bottom-2.5 left-2.5 w-2 h-2 rotate-45 border border-[#DFB85E] bg-[#1D1713]"></span>
                <span class="absolute bottom-2.5 right-2.5 w-2 h-2 rotate-45 border border-[#DFB85E] bg-[#1D1713]"></span>
            </div>
        </div>

        {{-- Siluet Rumah Betang Halus di Dasar Sampul --}}
        <img
            src="{{ $asetDayak['betang'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute -bottom-1 left-1/2 -translate-x-1/2 z-[6] w-72 opacity-[0.14]"
        >

        {{-- ClipPath Kartus Berundak Khas Video Hero Dayak Borneo --}}
        <svg aria-hidden="true" class="absolute w-0 h-0 overflow-hidden pointer-events-none" focusable="false">
            <defs>
                <clipPath id="dayak-kartus-clip" clipPathUnits="objectBoundingBox">
                    <path d="M 0.30,0.03 L 0.70,0.03 C 0.72,0.09 0.79,0.12 0.86,0.12 C 0.87,0.17 0.92,0.20 0.96,0.21 L 0.96,0.88 C 0.96,0.95 0.91,0.985 0.84,0.985 L 0.16,0.985 C 0.09,0.985 0.04,0.95 0.04,0.88 L 0.04,0.21 C 0.08,0.20 0.13,0.17 0.14,0.12 C 0.21,0.12 0.28,0.09 0.30,0.03 Z" />
                </clipPath>
            </defs>
        </svg>

        @if (!$tanpaFoto)
            <div class="relative z-20 flex-1 min-h-0 flex flex-col justify-between">
                {{-- Header Lambang Talawang & Nama Mempelai --}}
                <div class="relative z-20 shrink-0 px-7 {{ $tampilBarDemo ? 'pt-8 sm:pt-9' : 'pt-9 sm:pt-10' }} pb-1 text-center text-[#FBF5E8]">
                    <div class="dayak-masuk-1 flex flex-col items-center space-y-1">
                        <img
                            src="{{ $asetDayak['mahkota'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="w-32 sm:w-36 opacity-98 drop-shadow-[0_4px_12px_rgba(8,6,4,0.8)]"
                        >

                        <div class="flex items-center justify-center gap-2 pt-0.5">
                            <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#DFB85E]/90"></span>
                            <p class="text-[8.5px] sm:text-[9px] font-bold uppercase tracking-[0.36em] text-[#F3DC96]">
                                {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
                            </p>
                            <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#DFB85E]/90"></span>
                        </div>

                        <h1 class="pt-0.5 flex flex-wrap items-baseline justify-center gap-x-2 text-[#FFFBF0] drop-shadow-[0_4px_14px_rgba(8,6,4,0.85)]">
                            <span class="dayak-serif font-semibold text-[2rem] sm:text-[2.3rem] tracking-[0.05em] leading-[1.05]">
                                {{ $undangan->nama_panggilan_pria }}
                            </span>
                            <span class="font-kaligrafi font-normal text-[2.25rem] sm:text-[2.55rem] text-[#DFB85E] leading-none">
                                &amp;
                            </span>
                            <span class="dayak-serif font-semibold text-[2rem] sm:text-[2.3rem] tracking-[0.05em] leading-[1.05]">
                                {{ $undangan->nama_panggilan_wanita }}
                            </span>
                        </h1>

                        <div class="flex items-center justify-center gap-2 pt-0.5">
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#DFB85E]"></span>
                            <p class="text-[9px] sm:text-[9.5px] font-semibold uppercase tracking-[0.26em] text-[#E8D9BE]">
                                {{ $tanggalLengkap }}
                            </p>
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#DFB85E]"></span>
                        </div>
                    </div>
                </div>

                {{-- Bingkai Kartus Emas Berundak & Foto Mempelai --}}
                <div class="relative z-20 flex-1 min-h-0 flex items-center justify-center px-6 pt-0 pb-6 [container-type:size]">
                    <div
                        class="dayak-masuk-2 relative mx-auto flex items-center justify-center"
                        style="width: min(72cqw, 258px, calc(91cqh * 0.73)); aspect-ratio: 250 / 342;"
                    >
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute -inset-4 rounded-[2.5rem]"
                            style="background: radial-gradient(ellipse at center, rgba(223,184,94,0.24) 0%, rgba(158,42,43,0.12) 52%, transparent 74%);"
                        ></div>

                        <svg aria-hidden="true" viewBox="0 0 260 360" preserveAspectRatio="none"
                            class="pointer-events-none absolute -inset-2 w-[calc(100%+16px)] h-[calc(100%+16px)] z-20 drop-shadow-[0_12px_24px_rgba(8,6,4,0.65)]">
                            <path d="M 78,12 L 182,12 C 187,32 205,43 224,43 C 226,61 239,72 249,76 L 249,317 C 249,341 236,354 218,354 L 42,354 C 24,354 11,341 11,317 L 11,76 C 21,72 34,61 36,43 C 55,43 73,32 78,12 Z"
                                fill="none" stroke="#DFB85E" stroke-width="2.6" />
                            <path d="M 84,21 L 176,21 C 181,38 198,50 215,51 C 218,67 230,78 240,82 L 240,312 C 240,333 229,345 213,345 L 47,345 C 31,345 20,333 20,312 L 20,82 C 30,78 42,67 45,51 C 62,50 79,38 84,21 Z"
                                fill="none" stroke="#F3DC96" stroke-opacity="0.55" stroke-width="1.15" stroke-dasharray="4 3" />
                            <polygon points="130,3 137,11 130,19 123,11" fill="#9E2A2B" stroke="#F3DC96" stroke-width="1.2" />
                        </svg>

                        <div class="relative w-full h-full bg-[#140F0C] shadow-[0_22px_42px_-12px_rgba(8,6,4,0.75)]"
                            style="-webkit-clip-path: url(#dayak-kartus-clip); clip-path: url(#dayak-kartus-clip);">
                            <img
                                src="{{ $urlFotoSampul }}"
                                alt="Sampul {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                fetchpriority="high"
                                decoding="sync"
                                class="w-full h-full object-cover object-[50%_18%] animasi-nafas"
                            >
                            <div
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-x-0 bottom-0 h-14 bg-gradient-to-t from-[#140F0C]/62 via-[#140F0C]/16 to-transparent"
                            ></div>
                        </div>

                        {{-- Medali Monogram Crimson-Ebony & Emas di Dasar Kartus --}}
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute -bottom-3 left-1/2 -translate-x-1/2 z-30 flex items-center justify-center px-4 py-1 rounded-full bg-gradient-to-r from-[#8F2324] via-[#5E1617] to-[#231A14] border border-[#F3DC96] ring-2 ring-[#1D1713] shadow-[0_8px_18px_rgba(8,6,4,0.65)]"
                        >
                            <span class="dayak-serif text-[10px] font-bold tracking-[0.16em] text-[#F5DE98] leading-none whitespace-nowrap">
                                {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-sm text-[#FFFBF0] mx-[3px]">&amp;</span>{{ $undangan->inisialWanita() }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Kartu Tamu Gelap & Tombol Buka Undangan Emas Talawang --}}
                <div class="relative z-20 shrink-0 px-7 pt-0 pb-14 sm:pb-16 text-center text-[#FBF5E8]">
                    <div class="dayak-masuk-3 space-y-2.5">
                        <div class="relative mx-auto max-w-[274px] rounded-2xl border border-[#DFB85E]/78 bg-[#140F0C]/82 backdrop-blur-sm px-5 py-2 shadow-[0_14px_28px_-12px_rgba(8,6,4,0.72)]">
                            <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#DFB85E]"></span>
                            <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#DFB85E]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#DFB85E]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#DFB85E]"></span>
                            <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                            <p class="text-[8px] font-medium uppercase tracking-[0.26em] text-[#F3DC96]">
                                {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                            </p>
                            <p class="mt-0.5 dayak-serif text-[1.24rem] sm:text-[1.35rem] font-semibold text-[#FFFBF0] leading-snug truncate">
                                {{ $namaTamu }}
                            </p>
                        </div>

                        <div class="pt-0.5">
                            <button
                                type="button"
                                @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                                @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                                @click="bukaUndangan()"
                                class="dayak-tombol-emas dayak-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2.5 min-w-[224px] rounded-full ring-1 ring-[#F3DC96]/70 ring-offset-2 ring-offset-[#191410] px-8 py-2.5 text-[11px] font-bold uppercase tracking-[0.22em] transition active:scale-95 cursor-pointer"
                            >
                                <svg class="w-4 h-4 shrink-0 text-[#1F1711]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2" />
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                </svg>
                                <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                            </button>
                        </div>

                        <p class="text-[9px] italic text-[#E8D9BE]/80 leading-snug">
                            {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                        </p>
                    </div>
                </div>
            </div>
        @else
            {{-- Mode Tanpa Foto (?tf=1): Rumah Betang + Kayu Ulin Gelap --}}
            <div class="relative z-20 flex-1 flex flex-col items-center justify-between px-7 py-10 text-center text-[#FBF5E8]">
                <div class="dayak-masuk-1 space-y-2 pt-3">
                    <img src="{{ $asetDayak['betang'] }}" alt="" aria-hidden="true" decoding="async"
                        class="w-42 mx-auto opacity-96 drop-shadow-[0_6px_16px_rgba(8,6,4,0.82)]">
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.42em] text-[#F3DC96]">
                        {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
                    </p>
                </div>

                <div class="dayak-masuk-2 space-y-3 my-auto">
                    <h1 class="dayak-serif text-4xl sm:text-[2.75rem] font-semibold tracking-[0.06em] leading-tight text-[#FFFBF0] drop-shadow-[0_4px_14px_rgba(8,6,4,0.85)]">
                        <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                        <span class="block font-kaligrafi font-normal text-4xl text-[#DFB85E] my-0.5">&amp;</span>
                        <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                    </h1>

                    <img src="{{ $asetDayak['mahkota'] }}" alt="" aria-hidden="true" decoding="async"
                        class="w-36 mx-auto opacity-96 drop-shadow-[0_4px_12px_rgba(8,6,4,0.8)]">

                    <p class="text-[10.5px] font-semibold uppercase tracking-[0.28em] text-[#E8D9BE]">
                        {{ $tanggalLengkap }}
                    </p>
                </div>

                <div class="dayak-masuk-3 w-full space-y-3 pb-8">
                    <div class="relative mx-auto max-w-[274px] rounded-2xl border border-[#DFB85E]/78 bg-[#140F0C]/82 backdrop-blur-sm px-5 py-2 shadow-md">
                        <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#DFB85E]"></span>
                        <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#DFB85E]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#DFB85E]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#DFB85E]"></span>
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[8px] font-medium uppercase tracking-[0.26em] text-[#F3DC96]">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="mt-0.5 dayak-serif text-[1.24rem] sm:text-[1.35rem] font-semibold text-[#FFFBF0] leading-snug truncate">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <button
                        type="button"
                        @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                        @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                        @click="bukaUndangan()"
                        class="dayak-tombol-emas dayak-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2.5 min-w-[224px] rounded-full px-8 py-2.5 text-[11px] font-bold uppercase tracking-[0.22em] transition active:scale-95 cursor-pointer"
                    >
                        <svg class="w-4 h-4 shrink-0 text-[#1F1711]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="20" height="16" x="2" y="4" rx="2" />
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                        </svg>
                        <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                    </button>

                    <p class="text-[9px] italic text-[#E8D9BE]/80 leading-snug">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @endif
    </div>
</section>

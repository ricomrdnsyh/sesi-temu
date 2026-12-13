<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
>
    <div class="relative w-full h-full flex flex-col justify-between overflow-hidden bg-gradient-to-b from-[#23311E] via-[#2B3B25] to-[#1A2516]">
        {{-- Latar Toile Sepia & Pola Kawung Botani Halus --}}
        <img
            src="{{ $asetTentrem['latarTentrem'] }}"
            alt=""
            aria-hidden="true"
            @if (!$pakaiFotoSampul) fetchpriority="high" decoding="sync" @else decoding="async" @endif
            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center {{ $pakaiFotoSampul ? 'opacity-[0.20]' : 'opacity-36 animasi-nafas' }}"
        >
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-[2] opacity-[0.12] tentrem-batik-gelap"
            style="-webkit-mask-image: radial-gradient(ellipse 68% 58% at 50% 48%, rgba(0,0,0,0.08) 0%, rgba(0,0,0,0.88) 76%, rgba(0,0,0,1) 100%); mask-image: radial-gradient(ellipse 68% 58% at 50% 48%, rgba(0,0,0,0.08) 0%, rgba(0,0,0,0.88) 76%, rgba(0,0,0,1) 100%);"
        ></div>

        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-[3] tentrem-pendar-botani"
            style="background: radial-gradient(ellipse 72% 48% at 50% 48%, rgba(223,201,166,0.18) 0%, rgba(122,29,38,0.12) 48%, rgba(18,26,15,0.72) 100%);"
        ></div>

        {{-- Aksen Bunga Crimson-Ivory Botani di Sudut Atas & Ukiran Sepia di Sudut Bawah --}}
        <img
            src="{{ $asetTentrem['bungaSudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-2 -left-1 w-24 sm:w-28 opacity-85 z-[6]"
        >
        <img
            src="{{ $asetTentrem['bungaSudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-2 -right-1 w-24 sm:w-28 -scale-x-100 opacity-85 z-[6]"
        >
        <img
            src="{{ $asetTentrem['sudutUkiran'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute bottom-3 left-3 w-16 sm:w-20 -scale-y-100 opacity-35 z-[6]"
        >
        <img
            src="{{ $asetTentrem['sudutUkiran'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute bottom-3 right-3 w-16 sm:w-20 -scale-x-100 -scale-y-100 opacity-35 z-[6]"
        >

        {{-- Lis Tipis Jawa Tentrem di Tepi Atas & Bawah --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 top-0 h-2.5 opacity-80 z-[7] border-b border-[#DFC9A6]/45"
            style="background-image: url('{{ $asetTentrem['lisTentrem'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;"
        ></div>
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 bottom-0 h-2.5 opacity-80 z-[7] border-t border-[#DFC9A6]/45"
            style="background-image: url('{{ $asetTentrem['lisTentrem'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;"
        ></div>

        {{-- Bingkai Manuskrip Ganda (Gading & Garis Halus Crimson) --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-3.5 inset-y-4 z-[12]">
            <div class="absolute inset-0 rounded-[1.15rem] border border-[#DFC9A6]/42"></div>
            <div class="absolute inset-[5px] rounded-[0.9rem] border border-[#9E2A36]/55"></div>
        </div>

        {{-- ClipPath Kartus Bertakik (Selaras Siluet Bingkai Video Java-Serenity) --}}
        <svg aria-hidden="true" class="absolute w-0 h-0 overflow-hidden pointer-events-none" focusable="false">
            <defs>
                <clipPath id="tentrem-sampul-clip" clipPathUnits="objectBoundingBox">
                    <path d="M 0.14,0.08 L 0.14,0.12 L 0.04,0.12 L 0.04,0.88 L 0.14,0.88 L 0.14,0.92 Q 0.5,1.0 0.86,0.92 L 0.86,0.88 L 0.96,0.88 L 0.96,0.12 L 0.86,0.12 L 0.86,0.08 Q 0.5,0.0 0.14,0.08 Z" />
                </clipPath>
            </defs>
        </svg>

        @if ($pakaiFotoSampul)
            <header class="relative z-20 shrink-0 flex flex-col items-center px-7 {{ $tampilBarDemo ? 'pt-6 sm:pt-7' : 'pt-7 sm:pt-8' }} pb-1 text-center text-[#FAF4E6] tentrem-masuk-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#DFC9A6]/80"></span>
                    <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#A8323E]"></span>
                    <img
                        src="{{ $asetTentrem['gunungan'] }}"
                        alt=""
                        aria-hidden="true"
                        decoding="async"
                        class="w-7 sm:w-8 opacity-95 drop-shadow-[0_4px_12px_rgba(12,18,10,0.85)] animasi-ayun-3d"
                    >
                    <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#A8323E]"></span>
                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#DFC9A6]/80"></span>
                </div>

                <p class="mt-1.5 text-[8.5px] sm:text-[9px] font-semibold uppercase tracking-[0.38em] text-[#E3C698]">
                    {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                </p>

                <h1 class="mt-0.5 flex flex-wrap items-baseline justify-center gap-x-2 text-[#FFFDF7] drop-shadow-[0_4px_18px_rgba(12,18,10,0.85)]">
                    <span class="font-kaligrafi font-normal text-[2.25rem] sm:text-[2.55rem] tracking-[0.01em] leading-[1.08]">
                        {{ $undangan->nama_panggilan_pria }}
                    </span>
                    <span class="font-serif italic font-semibold text-[1.65rem] sm:text-[1.9rem] text-[#D68468] leading-none">
                        &amp;
                    </span>
                    <span class="font-kaligrafi font-normal text-[2.25rem] sm:text-[2.55rem] tracking-[0.01em] leading-[1.08]">
                        {{ $undangan->nama_panggilan_wanita }}
                    </span>
                </h1>

                <p class="mt-1 inline-flex items-center gap-2 text-[8.5px] sm:text-[9px] font-medium uppercase tracking-[0.28em] text-[#EFE5D1]">
                    <span class="w-1 h-1 rotate-45 bg-[#D68468]"></span>
                    <span>{{ $tanggalLengkap }}</span>
                    <span class="w-1 h-1 rotate-45 bg-[#D68468]"></span>
                </p>
            </header>

            {{-- Bingkai Potret Kartus Bertakik (Notched Botanical Cameo) --}}
            <div class="relative z-20 flex-1 min-h-0 w-full flex items-center justify-center px-6 pt-0 pb-6 [container-type:size] tentrem-masuk-2">
                <div
                    class="relative mx-auto flex items-center justify-center"
                    style="width: min(68cqw, 248px, calc(90cqh * 0.72)); aspect-ratio: 248 / 344;"
                >
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -inset-4 rounded-[2.5rem] tentrem-pendar-botani"
                        style="background: radial-gradient(ellipse at center, rgba(223,201,166,0.26) 0%, rgba(122,29,38,0.15) 52%, transparent 74%);"
                    ></div>

                    {{-- Garis Ganda Kartus Bertakik Gading & Crimson --}}
                    <svg aria-hidden="true" viewBox="0 0 260 360" preserveAspectRatio="none"
                        class="pointer-events-none absolute -inset-2 w-[calc(100%+16px)] h-[calc(100%+16px)] z-20 drop-shadow-[0_10px_24px_rgba(12,18,10,0.6)]">
                        <path d="M 38,30 L 38,44 L 12,44 L 12,316 L 38,316 L 38,330 Q 130,356 222,330 L 222,316 L 248,316 L 248,44 L 222,44 L 222,30 Q 130,4 38,30 Z"
                            fill="none" stroke="#F4EBD7" stroke-width="2.2" />
                        <path d="M 44,37 L 44,50 L 19,50 L 19,310 L 44,310 L 44,323 Q 130,348 216,323 L 216,310 L 241,310 L 241,50 L 216,50 L 216,37 Q 130,12 44,37 Z"
                            fill="none" stroke="#9E2A36" stroke-width="1.35" />
                    </svg>

                    <div class="relative w-full h-full bg-[#1C2718] shadow-[0_24px_46px_rgba(10,16,8,0.78)]"
                        style="-webkit-clip-path: url(#tentrem-sampul-clip); clip-path: url(#tentrem-sampul-clip);">
                        <img
                            src="{{ $urlFotoSampul }}"
                            alt="Foto Sampul {{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                            fetchpriority="high"
                            decoding="sync"
                            class="w-full h-full object-cover object-[50%_18%] animasi-nafas"
                        >
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-[#182214]/72 via-[#182214]/15 to-transparent"
                        ></div>
                    </div>

                    {{-- Segel Lilin Crimson Monogram di Dasar Bingkai --}}
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -bottom-2 left-1/2 -translate-x-1/2 z-30 flex items-center justify-center px-3.5 py-1 rounded-full bg-gradient-to-b from-[#8B2330] to-[#63151E] border border-[#E6CDA2] ring-2 ring-[#1D2919] shadow-[0_8px_18px_rgba(12,18,10,0.72)]"
                    >
                        <span class="font-serif text-[10px] font-bold tracking-[0.14em] text-[#FAF4E6] leading-none whitespace-nowrap">
                            {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#E6CDA2] mx-[2px]">&amp;</span>{{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="relative z-20 shrink-0 px-7 pt-0 pb-14 sm:pb-16 text-center text-[#FAF4E6]">
                <div class="tentrem-masuk-3 space-y-2.5">
                    {{-- Kartu Sapaan Tamu Bergaya Kertas Perkamen Gading --}}
                    <div class="relative mx-auto max-w-[278px] rounded-xl border border-[#DFC9A6]/85 bg-[#FAF4E6]/95 px-5 py-2.5 text-[#253320] shadow-[0_14px_28px_-10px_rgba(10,16,8,0.82)]">
                        <span aria-hidden="true" class="pointer-events-none absolute inset-[3px] rounded-lg border border-[#7A1D26]/45"></span>
                        <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#7A1D26]"></span>
                        <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#7A1D26]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#7A1D26]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#7A1D26]"></span>
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="relative z-10 text-[8px] font-bold uppercase tracking-[0.26em] text-[#7A1D26]">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="relative z-10 mt-0.5 font-serif text-[1.22rem] sm:text-[1.32rem] font-bold text-[#22301D] leading-snug">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <div class="pt-0.5">
                        <button
                            type="button"
                            @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                            @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                            @click="bukaUndangan()"
                            class="tentrem-tombol-crimson tentrem-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full ring-1 ring-[#DFC9A6]/55 ring-offset-2 ring-offset-[#1C2818] px-8 py-2.5 text-[10.5px] sm:text-[11px] font-bold uppercase tracking-[0.22em] active:scale-[0.98] transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5 shrink-0 text-[#E6CDA2]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                        </button>
                    </div>

                    <p class="text-[8.5px] italic text-[#EFE5D1]/80 tracking-wide max-w-[235px] mx-auto leading-snug">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @else
            <div class="relative z-20 flex-1 flex flex-col items-center justify-center px-8 pt-8 pb-24 text-center text-[#FAF4E6]">
                <div class="w-full max-w-[300px] space-y-5">
                    <div class="tentrem-masuk-1 space-y-1.5">
                        <img
                            src="{{ $asetTentrem['gunungan'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="w-12 sm:w-14 mx-auto opacity-95 drop-shadow-[0_4px_14px_rgba(12,18,10,0.82)] animasi-ayun-3d"
                        >
                        <p class="pt-1 font-serif italic font-medium text-[1.2rem] sm:text-[1.35rem] tracking-[0.06em] leading-none text-[#E3C698]">
                            {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                        </p>
                        <h1 class="font-serif text-[2.35rem] sm:text-[2.65rem] font-semibold tracking-[0.04em] leading-[1.06] text-[#FFFDF7] pt-0.5">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="block font-kaligrafi font-normal text-2xl text-[#D68468] my-0.5">&amp;</span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h1>
                        <div aria-hidden="true" class="mx-auto my-2 h-px w-12 bg-gradient-to-r from-transparent via-[#E3C698]/80 to-transparent"></div>
                        <p class="text-[10px] font-medium uppercase tracking-[0.26em] text-[#EFE5D1]">
                            {{ $tanggalLengkap }}
                        </p>
                    </div>

                    <div class="tentrem-masuk-2 pt-1">
                        <div class="relative mx-auto max-w-[274px] rounded-xl border border-[#DFC9A6]/85 bg-[#FAF4E6]/95 px-5 py-2.5 text-[#253320]">
                            <span aria-hidden="true" class="pointer-events-none absolute inset-[3px] rounded-lg border border-[#7A1D26]/45"></span>
                            <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                            <p class="relative z-10 text-[8px] font-bold uppercase tracking-[0.26em] text-[#7A1D26]">
                                {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                            </p>
                            <p class="relative z-10 mt-0.5 font-serif text-[1.22rem] sm:text-[1.32rem] font-bold text-[#22301D] leading-snug">
                                {{ $namaTamu }}
                            </p>
                        </div>
                    </div>

                    <div class="tentrem-masuk-3 space-y-2.5 pt-1">
                        <div>
                            <button
                                type="button"
                                @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                                @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                                @click="bukaUndangan()"
                                class="tentrem-tombol-crimson tentrem-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-8 py-2.5 text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] active:scale-[0.98] transition cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 shrink-0 text-[#E6CDA2]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                                <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                            </button>
                        </div>

                        <p class="text-[9.5px] italic text-[#EFE5D1]/80 max-w-[235px] mx-auto leading-relaxed">
                            {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

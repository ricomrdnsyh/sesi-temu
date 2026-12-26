{{-- Sampul Golden Floral: Beludru Kuning Emas Madu + Bingkai Oval Emas Mawar Matahari --}}
<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
    aria-label="Sampul Undangan"
>
    <div class="relative w-full h-full flex flex-col justify-between overflow-hidden bg-gradient-to-b from-[#F7E8BA] via-[#EED68E] to-[#E2C26A]">
        {{-- Latar Istana Pegunungan Keemasan & Vignette Soft Butter-Yellow Rose --}}
        <img
            src="{{ $urlFotoLatar }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-22 scale-[1.03]"
        >
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-[3]"
            style="background: radial-gradient(ellipse 78% 48% at 50% 47%, rgba(255,253,245,0.52) 0%, rgba(242,220,152,0.22) 48%, rgba(214,179,92,0.34) 100%);"
        ></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-75 golden-pola-gelap z-[4]"></div>

        {{-- Bingkai Lengkung Emas Halus --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-3.5 sm:inset-4 z-[6]">
            <div class="w-full h-full rounded-t-[13rem] rounded-b-[1.9rem] border border-[#B88B28]/55 relative">
                <div class="absolute inset-[5px] rounded-t-[12.6rem] rounded-b-[1.55rem] border border-[#FFFDF5]/65"></div>
                <span class="absolute -top-[5px] left-1/2 -translate-x-1/2 w-2.5 h-2.5 rotate-45 border border-[#B88B28] bg-[#FFFDF6]"></span>
                <span class="absolute bottom-3 left-3 w-1.5 h-1.5 rotate-45 bg-[#B88B28]/80"></span>
                <span class="absolute bottom-3 right-3 w-1.5 h-1.5 rotate-45 bg-[#B88B28]/80"></span>
            </div>
        </div>

        {{-- Bunga Sudut Mawar Kuning Emas --}}
        <img
            src="{{ $asetGolden['sudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute -top-1 -left-1 z-10 w-24 sm:w-28 opacity-92 drop-shadow-[0_4px_10px_rgba(122,88,20,0.22)]"
        >
        <img
            src="{{ $asetGolden['sudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute -top-1 -right-1 z-10 w-24 sm:w-28 -scale-x-100 opacity-92 drop-shadow-[0_4px_10px_rgba(122,88,20,0.22)]"
        >

        {{-- Buket Mawar Keemasan Bawah Halus --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-10 overflow-hidden">
            <img
                src="{{ $asetGolden['bungaPenutup'] }}"
                alt=""
                decoding="async"
                class="w-[106%] max-w-none -ml-[3%] opacity-52 translate-y-2 drop-shadow-[0_-6px_16px_rgba(122,88,20,0.22)]"
            >
        </div>

        @if (!$tanpaFoto)
            <div class="relative z-20 flex-1 min-h-0 flex flex-col justify-between">
                {{-- Header Nama Mempelai --}}
                <div class="relative z-20 shrink-0 px-7 pt-7 sm:pt-8 text-center text-[#4E3912]">
                    <div class="golden-masuk-1 flex flex-col items-center space-y-1.5">
                        <div class="flex items-center justify-center gap-2.5 pb-0.5">
                            <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#9A7120]/75"></span>
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#BA8D2A]"></span>
                            <img
                                src="{{ $asetGolden['mahkota'] }}"
                                alt=""
                                aria-hidden="true"
                                decoding="async"
                                class="w-24 sm:w-26 opacity-95 drop-shadow-[0_4px_10px_rgba(122,88,20,0.2)]"
                            >
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#BA8D2A]"></span>
                            <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#9A7120]/75"></span>
                        </div>

                        <p class="text-[9px] font-bold uppercase tracking-[0.4em] text-[#7A5716]">
                            {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
                        </p>

                        <h1 class="font-kaligrafi text-[2.45rem] sm:text-[2.85rem] font-normal tracking-[0.02em] leading-[1.04] text-[#4A350E] drop-shadow-[0_2px_10px_rgba(255,253,245,0.85)]">
                            {{ $undangan->nama_panggilan_pria }}
                            <span class="golden-serif italic text-[1.75rem] sm:text-[2.05rem] text-[#9A7120] mx-0.5">&amp;</span>
                            {{ $undangan->nama_panggilan_wanita }}
                        </h1>

                        <div class="flex items-center justify-center gap-2.5 pt-0.5">
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#BA8D2A]"></span>
                            <p class="text-[9.5px] sm:text-[10px] font-semibold uppercase tracking-[0.26em] text-[#664A15]">
                                {{ $tanggalLengkap }}
                            </p>
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#BA8D2A]"></span>
                        </div>
                    </div>
                </div>

                {{-- Cameo Oval Emas Mawar Matahari (Tengah) --}}
                <div class="relative z-20 flex-1 min-h-0 flex items-center justify-center px-6 py-0.5">
                    <div
                        class="golden-masuk-2 relative w-full max-w-[292px] sm:max-w-[322px] max-h-[49vh] aspect-[3/4]"
                        style="max-width: min(322px, 36.75vh);"
                    >
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute -inset-4 rounded-full"
                            style="background: radial-gradient(ellipse at center, rgba(227,211,180,0.42) 0%, rgba(254,253,251,0.14) 52%, transparent 74%);"
                        ></div>

                        <div
                            class="absolute inset-0 overflow-hidden bg-[#413625] shadow-[0_22px_44px_-10px_rgba(59,49,33,0.82)]"
                            style="clip-path: ellipse(31.5% 34% at 50% 50%); -webkit-clip-path: ellipse(31.5% 34% at 50% 50%);"
                        >
                            <div class="absolute inset-x-[17%] top-[15%] bottom-[15%] overflow-hidden">
                                <img
                                    src="{{ $urlFotoSampul }}"
                                    alt="Sampul {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                    fetchpriority="high"
                                    decoding="sync"
                                    class="w-full h-full object-cover object-[50%_20%] animasi-nafas"
                                >
                            </div>
                            <div
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-x-0 bottom-[14%] h-20 bg-gradient-to-t from-[#413625]/68 via-[#413625]/16 to-transparent"
                            ></div>
                        </div>

                        <img
                            src="{{ $asetGolden['bingkaiSampul'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="pointer-events-none relative z-10 w-full h-full object-contain drop-shadow-[0_14px_26px_rgba(59,49,33,0.62)]"
                        >

                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute bottom-[6%] left-1/2 -translate-x-1/2 z-30 flex items-center justify-center px-3.5 py-1 rounded-full bg-[#FEFDFB] border border-[#B89D6D]/90 ring-2 ring-[#5D4F36] shadow-[0_8px_18px_rgba(59,49,33,0.7)]"
                        >
                            <span class="golden-serif text-[10px] font-bold tracking-[0.14em] text-[#4D412C] leading-none whitespace-nowrap">
                                {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#AF8C4E] text-sm mx-[2px]">&amp;</span>{{ $undangan->inisialWanita() }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Kotak Tamu & Tombol Buka Undangan --}}
                <div class="relative z-20 shrink-0 px-7 pt-0 pb-16 sm:pb-[4.5rem] text-center text-[#4E3912]">
                    <div class="golden-masuk-3 space-y-2.5">
                        <div class="relative mx-auto max-w-[278px] min-h-[64px] flex flex-col justify-center rounded-2xl border border-[#CFA84C]/75 bg-[#FFFDF6]/90 backdrop-blur-sm px-5 py-2.5 shadow-[0_12px_26px_-10px_rgba(122,88,20,0.26)]">
                            <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#BA8D2A]"></span>
                            <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#BA8D2A]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#BA8D2A]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#BA8D2A]"></span>
                            <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                            <p class="text-[8px] font-semibold uppercase tracking-[0.26em] text-[#8E671C]">
                                {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                            </p>
                            <p class="golden-serif text-[1.18rem] sm:text-[1.32rem] font-semibold tracking-tight text-[#4A350E] leading-tight mt-0.5 truncate">
                                {{ $namaTamu }}
                            </p>
                        </div>

                        <div class="pt-0.5">
                            <button
                                type="button"
                                @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                                @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                                @click="bukaUndangan()"
                                class="golden-tombol-emas golden-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2.5 min-w-[222px] rounded-full px-8 py-3 text-[11px] font-bold uppercase tracking-[0.22em] transition active:scale-95 cursor-pointer"
                            >
                                <svg class="w-4 h-4 shrink-0 text-[#FFF4CC]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2" />
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                </svg>
                                <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                            </button>
                        </div>

                        <p class="text-[9.5px] italic text-[#5C4312]/85 leading-snug">
                            {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                        </p>
                    </div>
                </div>
            </div>
        @else
            {{-- Mode Tanpa Foto (?tf=1) --}}
            <div class="relative z-20 flex-1 flex flex-col items-center justify-between px-7 py-10 text-center text-[#4E3912]">
                <div class="golden-masuk-1 space-y-2 pt-3">
                    <img src="{{ $asetGolden['mahkota'] }}" alt="" aria-hidden="true" decoding="async"
                        class="w-36 mx-auto opacity-95 drop-shadow-[0_4px_10px_rgba(122,88,20,0.22)]">
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.42em] text-[#7A5716]">
                        {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
                    </p>
                </div>

                <div class="golden-masuk-2 space-y-3 my-auto">
                    <div class="relative mx-auto flex h-32 w-32 items-center justify-center rounded-full border border-[#CFA84C]/80 bg-[#FFFDF6]/88 shadow-lg">
                        <span aria-hidden="true" class="absolute inset-2 rounded-full border border-dashed border-[#BA8D2A]/55"></span>
                        <span class="golden-serif text-3xl font-bold tracking-wider text-[#4A350E]">
                            {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#BA8D2A] font-normal mx-1">&amp;</span>{{ $undangan->inisialWanita() }}
                        </span>
                    </div>

                    <h1 class="font-kaligrafi text-5xl sm:text-[3.4rem] leading-tight text-[#4A350E] drop-shadow-[0_2px_10px_rgba(255,253,245,0.85)]">
                        {{ $undangan->nama_panggilan_pria }}
                        <span class="golden-serif italic text-3xl text-[#9A7120] mx-1">&amp;</span>
                        {{ $undangan->nama_panggilan_wanita }}
                    </h1>

                    <p class="text-[10.5px] font-semibold uppercase tracking-[0.28em] text-[#664A15]">
                        {{ $tanggalLengkap }}
                    </p>
                </div>

                <div class="golden-masuk-3 w-full space-y-3 pb-10">
                    <div class="relative mx-auto max-w-[278px] min-h-[64px] flex flex-col justify-center rounded-2xl border border-[#CFA84C]/75 bg-[#FFFDF6]/90 backdrop-blur-sm px-5 py-2.5 shadow-md">
                        <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#BA8D2A]"></span>
                        <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#BA8D2A]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#BA8D2A]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#BA8D2A]"></span>
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[8px] font-semibold uppercase tracking-[0.26em] text-[#8E671C]">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="golden-serif text-[1.18rem] sm:text-[1.32rem] font-semibold tracking-tight text-[#4A350E] leading-tight mt-0.5 truncate">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <button
                        type="button"
                        @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                        @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                        @click="bukaUndangan()"
                        class="golden-tombol-emas golden-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2.5 min-w-[222px] rounded-full px-8 py-3 text-[11px] font-bold uppercase tracking-[0.22em] transition active:scale-95 cursor-pointer"
                    >
                        <svg class="w-4 h-4 shrink-0 text-[#FFF4CC]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="20" height="16" x="2" y="4" rx="2" />
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                        </svg>
                        <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                    </button>

                    <p class="text-[9.5px] italic text-[#5C4312]/85 leading-snug">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @endif
    </div>
</section>

<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
>
    <div class="relative w-full h-full flex flex-col justify-between overflow-hidden bg-gradient-to-b from-[#1D2F47] via-[#263C57] to-[#152438]">
        {{-- Ukiran Gebyok Nila & Kawung Porselen Halus di Latar Sampul --}}
        <img
            src="{{ $pakaiFotoSampul ? $asetNila['gebyokNila'] : $asetNila['latarNila'] }}"
            alt=""
            aria-hidden="true"
            @if (!$pakaiFotoSampul) fetchpriority="high" decoding="sync" @else decoding="async" @endif
            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center {{ $pakaiFotoSampul ? 'opacity-[0.22]' : 'opacity-45 animasi-nafas' }}"
        >
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-[2] opacity-[0.22] nila-kawung-pola"
            style="-webkit-mask-image: radial-gradient(ellipse 68% 58% at 50% 48%, rgba(0,0,0,0.08) 0%, rgba(0,0,0,0.88) 76%, rgba(0,0,0,1) 100%); mask-image: radial-gradient(ellipse 68% 58% at 50% 48%, rgba(0,0,0,0.08) 0%, rgba(0,0,0,0.88) 76%, rgba(0,0,0,1) 100%);"
        ></div>

        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-[3] nila-pendar-porselen"
            style="background: radial-gradient(ellipse 72% 48% at 50% 48%, rgba(217,167,174,0.22) 0%, rgba(141,162,188,0.16) 46%, rgba(19,33,51,0.68) 100%);"
        ></div>

        {{-- Aksen Bunga Nila-Blush di Sudut Atas & Bawah --}}
        <img
            src="{{ $asetNila['bungaSudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-2 -left-1 w-24 sm:w-28 opacity-75 z-[6]"
        >
        <img
            src="{{ $asetNila['bungaSudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-2 -right-1 w-24 sm:w-28 -scale-x-100 opacity-75 z-[6]"
        >
        <img
            src="{{ $asetNila['sudutEmas'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute bottom-3 left-3 w-16 sm:w-20 -scale-y-100 opacity-35 z-[6]"
        >
        <img
            src="{{ $asetNila['sudutEmas'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute bottom-3 right-3 w-16 sm:w-20 -scale-x-100 -scale-y-100 opacity-35 z-[6]"
        >

        {{-- Lis Tipis Porselen Nila di Tepi Atas & Bawah --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 top-0 h-2.5 opacity-75 z-[7] border-b border-[#B8C7D9]/40"
            style="background-image: url('{{ $asetNila['lisNila'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;"
        ></div>
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 bottom-0 h-2.5 opacity-75 z-[7] border-t border-[#B8C7D9]/40"
            style="background-image: url('{{ $asetNila['lisNila'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;"
        ></div>

        {{-- Bingkai Porselen Ganda dengan Aksen Titik Blush --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-3.5 inset-y-4 z-[12]">
            <div class="absolute inset-0 rounded-[1.5rem] border border-[#B8C7D9]/45"></div>
            <div class="absolute inset-[5px] rounded-[1.25rem] border border-[#E4BFC5]/25"></div>
        </div>

        @if ($pakaiFotoSampul)
            <header class="relative z-20 shrink-0 flex flex-col items-center px-7 {{ $tampilBarDemo ? 'pt-6 sm:pt-7' : 'pt-7 sm:pt-8' }} pb-1 text-center text-[#F6F9FC] nila-masuk-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#D9A7AE]/80"></span>
                    <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#E4BFC5]"></span>
                    <img
                        src="{{ $asetNila['gunungan'] }}"
                        alt=""
                        aria-hidden="true"
                        decoding="async"
                        class="w-7 sm:w-8 opacity-95 drop-shadow-[0_4px_12px_rgba(13,24,38,0.85)] animasi-ayun-3d"
                    >
                    <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#E4BFC5]"></span>
                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#D9A7AE]/80"></span>
                </div>

                <p class="mt-1.5 text-[8.5px] sm:text-[9px] font-semibold uppercase tracking-[0.38em] text-[#E4BFC5]">
                    {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                </p>

                <h1 class="mt-0.5 flex flex-wrap items-baseline justify-center gap-x-2 text-[#FFFFFF] drop-shadow-[0_4px_18px_rgba(13,24,38,0.85)]">
                    <span class="font-kaligrafi font-normal text-[2.2rem] sm:text-[2.5rem] tracking-[0.01em] leading-[1.1]">
                        {{ $undangan->nama_panggilan_pria }}
                    </span>
                    <span class="font-serif italic font-semibold text-[1.75rem] sm:text-[2rem] text-[#E4BFC5] leading-none">
                        &amp;
                    </span>
                    <span class="font-kaligrafi font-normal text-[2.2rem] sm:text-[2.5rem] tracking-[0.01em] leading-[1.1]">
                        {{ $undangan->nama_panggilan_wanita }}
                    </span>
                </h1>

                <p class="mt-1 inline-flex items-center gap-2 text-[8.5px] sm:text-[9px] font-medium uppercase tracking-[0.28em] text-[#DCE7F2]">
                    <span class="w-1 h-1 rotate-45 bg-[#D9A7AE]"></span>
                    <span>{{ $tanggalLengkap }}</span>
                    <span class="w-1 h-1 rotate-45 bg-[#D9A7AE]"></span>
                </p>
            </header>

            {{-- Bingkai Potret Medali Porselen Nila (Arch-Notched Porcelain Cameo) --}}
            <div class="relative z-20 flex-1 min-h-0 w-full flex items-center justify-center px-6 pt-0 pb-6 [container-type:size] nila-masuk-2">
                <div
                    class="relative mx-auto flex items-center justify-center"
                    style="width: min(68cqw, 244px, calc(90cqh * 0.72)); aspect-ratio: 244 / 338;"
                >
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -inset-4 rounded-t-[10rem] rounded-b-[2.5rem] nila-pendar-porselen"
                        style="background: radial-gradient(ellipse at center, rgba(228,191,197,0.26) 0%, rgba(184,203,224,0.16) 52%, transparent 74%);"
                    ></div>

                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -inset-[7px] rounded-t-[9.5rem] rounded-b-[2.3rem] border border-[#DCE7F2]/55"
                    >
                        <span class="absolute -top-[3px] left-1/2 -translate-x-1/2 w-1.5 h-1.5 rotate-45 bg-[#E4BFC5]"></span>
                        <span class="absolute top-1/2 -left-[3px] -translate-y-1/2 w-1.5 h-1.5 rotate-45 bg-[#B8C7D9]"></span>
                        <span class="absolute top-1/2 -right-[3px] -translate-y-1/2 w-1.5 h-1.5 rotate-45 bg-[#B8C7D9]"></span>
                    </div>

                    <div class="relative w-full h-full rounded-t-[9rem] rounded-b-[1.9rem] overflow-hidden border-[2px] border-[#F4F8FB]/90 bg-[#152438] shadow-[0_22px_44px_rgba(13,24,38,0.75)]">
                        <img
                            src="{{ $urlFotoSampul }}"
                            alt="Foto Sampul {{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                            fetchpriority="high"
                            decoding="sync"
                            class="w-full h-full object-cover object-[50%_20%] animasi-nafas"
                        >
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-[#152438]/75 via-[#152438]/18 to-transparent"
                        ></div>
                        <span
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-[5px] rounded-t-[8.6rem] rounded-b-[1.55rem] border border-[#E4BFC5]/40"
                        ></span>
                    </div>

                    {{-- Medali Monogram Porselen di Dasar Bingkai --}}
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -bottom-2.5 left-1/2 -translate-x-1/2 z-30 flex items-center justify-center px-3.5 py-1 rounded-full bg-[#F6F9FC] border border-[#8DA2BC] ring-2 ring-[#1D2F47] shadow-[0_6px_16px_rgba(13,24,38,0.65)]"
                    >
                        <span class="font-serif text-[10px] font-bold tracking-[0.12em] text-[#1D2F47] leading-none whitespace-nowrap">
                            {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#B36B78] mx-[2px]">&amp;</span>{{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="relative z-20 shrink-0 px-7 pt-0 pb-14 sm:pb-16 text-center text-[#F6F9FC]">
                <div class="nila-masuk-3 space-y-2.5">
                    <div class="relative mx-auto max-w-[274px] rounded-2xl border border-[#DCE7F2]/40 bg-[#142336]/78 backdrop-blur-sm px-5 py-2 shadow-[0_10px_24px_-10px_rgba(10,18,30,0.8)]">
                        <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E4BFC5]"></span>
                        <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E4BFC5]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E4BFC5]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E4BFC5]"></span>
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[8px] font-medium uppercase tracking-[0.26em] text-[#E4BFC5]">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="mt-0.5 font-serif text-[1.24rem] sm:text-[1.35rem] font-semibold text-[#FFFFFF] leading-snug">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <div class="pt-0.5">
                        <button
                            type="button"
                            @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                            @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                            @click="bukaUndangan()"
                            class="nila-tombol-porselen nila-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full ring-1 ring-[#E4BFC5]/50 ring-offset-2 ring-offset-[#152438] px-8 py-2.5 text-[10.5px] sm:text-[11px] font-bold uppercase tracking-[0.22em] active:scale-[0.98] transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5 shrink-0 text-[#B36B78]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                        </button>
                    </div>

                    <p class="text-[8.5px] italic text-[#DCE7F2]/80 tracking-wide max-w-[235px] mx-auto leading-snug">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @else
            <div class="relative z-20 flex-1 flex flex-col items-center justify-center px-8 pt-8 pb-24 text-center text-[#F6F9FC]">
                <div class="w-full max-w-[300px] space-y-5">
                    <div class="nila-masuk-1 space-y-1.5">
                        <img
                            src="{{ $asetNila['gunungan'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="w-12 sm:w-14 mx-auto opacity-95 drop-shadow-[0_4px_14px_rgba(13,24,38,0.82)] animasi-ayun-3d"
                        >
                        <p class="pt-1 font-serif italic font-medium text-[1.25rem] sm:text-[1.4rem] tracking-[0.06em] leading-none text-[#E4BFC5]">
                            {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                        </p>
                        <h1 class="font-serif text-[2.35rem] sm:text-[2.65rem] font-semibold tracking-[0.04em] leading-[1.06] text-white pt-0.5">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="block font-kaligrafi font-normal text-2xl text-[#E4BFC5] my-0.5">&amp;</span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h1>
                        <div aria-hidden="true" class="mx-auto my-2 h-px w-12 bg-gradient-to-r from-transparent via-[#E4BFC5]/80 to-transparent"></div>
                        <p class="text-[10px] font-medium uppercase tracking-[0.26em] text-[#DCE7F2]">
                            {{ $tanggalLengkap }}
                        </p>
                    </div>

                    <div class="nila-masuk-2 pt-1">
                        <div class="relative mx-auto max-w-[274px] rounded-2xl border border-[#DCE7F2]/40 bg-[#142336]/78 px-5 py-2">
                            <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                            <p class="text-[8px] font-medium uppercase tracking-[0.26em] text-[#E4BFC5]">
                                {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                            </p>
                            <p class="mt-0.5 font-serif text-[1.24rem] sm:text-[1.35rem] font-semibold text-white leading-snug">
                                {{ $namaTamu }}
                            </p>
                        </div>
                    </div>

                    <div class="nila-masuk-3 space-y-2.5 pt-1">
                        <div>
                            <button
                                type="button"
                                @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                                @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                                @click="bukaUndangan()"
                                class="nila-tombol-porselen nila-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-8 py-2.5 text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] active:scale-[0.98] transition cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 shrink-0 text-[#B36B78]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                                <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                            </button>
                        </div>

                        <p class="text-[9.5px] italic text-[#DCE7F2]/80 max-w-[235px] mx-auto leading-relaxed">
                            {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

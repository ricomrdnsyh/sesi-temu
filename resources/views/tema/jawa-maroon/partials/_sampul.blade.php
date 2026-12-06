<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
>
    <div class="relative w-full h-full flex flex-col justify-between overflow-hidden bg-[#22060D]">
        <img
            src="{{ $pakaiFotoSampul ? $urlFotoSampul : $asetMaroon['latarPendopo'] }}"
            alt="{{ $pakaiFotoSampul ? "Foto Sampul {$undangan->nama_panggilan_pria} & {$undangan->nama_panggilan_wanita}" : 'Sampul Jawa Maroon Agung' }}"
            fetchpriority="high"
            decoding="sync"
            class="absolute inset-0 w-full h-full object-cover {{ $pakaiFotoSampul ? 'object-top scale-[1.02] animasi-nafas' : 'object-center animasi-nafas' }}"
        >

        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0"
            style="background: {{ $pakaiFotoSampul
                ? 'linear-gradient(180deg, rgba(34,6,13,0.58) 0%, rgba(34,6,13,0.14) 18%, rgba(34,6,13,0.0) 34%, rgba(34,6,13,0.0) 50%, rgba(44,10,20,0.66) 66%, rgba(34,6,13,0.92) 82%, rgba(24,4,9,0.98) 100%)'
                : 'linear-gradient(180deg, rgba(56,12,24,0.74) 0%, rgba(74,17,32,0.56) 38%, rgba(56,12,24,0.68) 70%, rgba(30,6,12,0.90) 100%)' }};"
        ></div>

        {{-- Bingkai lengkung keraton prada emas --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-3.5 rounded-t-[10rem] rounded-b-[1.5rem] border {{ $pakaiFotoSampul ? 'border-[#E5C57B]/38' : 'border-[#F6E6B8]/40' }} z-10"
        ></div>
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-[18px] rounded-t-[9.6rem] rounded-b-[1.25rem] border {{ $pakaiFotoSampul ? 'border-[#F6E6B8]/18' : 'border-[#E5C57B]/22' }} z-10"
        ></div>

        {{-- Anggrek putih & daun marun emas di sudut atas --}}
        <img
            src="{{ $asetMaroon['anggrekSudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-0 left-0 w-24 sm:w-28 opacity-85 z-[13]"
        >
        <img
            src="{{ $asetMaroon['anggrekSudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-0 right-0 w-24 sm:w-28 -scale-x-100 opacity-85 z-[13]"
        >

        @if (!$pakaiFotoSampul)
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 z-[10]"
                style="background: radial-gradient(ellipse 76% 50% at 50% 44%, rgba(34,6,13,0.44) 0%, transparent 100%);"
            ></div>
            <img
                src="{{ $asetMaroon['anggrekSudut'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute bottom-0 left-0 w-28 sm:w-32 -scale-y-100 opacity-80 z-[13]"
            >
            <img
                src="{{ $asetMaroon['anggrekSudut'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute bottom-0 right-0 w-28 sm:w-32 -scale-x-100 -scale-y-100 opacity-80 z-[13]"
            >
        @endif

        <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden z-[12] opacity-50">
            @foreach ([
                ['bottom: 24%; left: 11%;', 'w-1 h-1', '0.4s'],
                ['bottom: 36%; right: 12%;', 'w-1.5 h-1.5', '1.6s'],
                ['bottom: 54%; left: 13%;', 'w-1 h-1', '2.5s'],
                ['bottom: 48%; right: 13%;', 'w-1 h-1', '0.9s'],
            ] as [$posisi, $ukuran, $jeda])
                <span
                    class="absolute rounded-full {{ $ukuran }} bg-[#F6E6B8]/85 shadow-[0_0_8px_rgba(229,197,123,0.75)] animasi-debu-emas"
                    style="{{ $posisi }} animation-delay: {{ $jeda }};"
                ></span>
            @endforeach
        </div>

        @if ($pakaiFotoSampul)
            <header class="relative z-20 shrink-0 px-7 {{ $tampilBarDemo ? 'pt-5 sm:pt-6' : 'pt-6 sm:pt-7' }} text-center maroon-masuk-1">
                <img
                    src="{{ $asetMaroon['gunungan'] }}"
                    alt=""
                    aria-hidden="true"
                    decoding="async"
                    class="w-9 sm:w-10 mx-auto opacity-95 drop-shadow-[0_4px_12px_rgba(0,0,0,0.75)] animasi-ayun-3d"
                >
                <p class="mt-1.5 text-[8.5px] font-semibold uppercase tracking-[0.38em] text-[#F6E6B8]/92 drop-shadow">
                    Pawiwahan Agung
                </p>
            </header>

            <div class="flex-1 min-h-0"></div>

            <div class="relative z-20 shrink-0 px-7 pb-7 sm:pb-8 text-center text-[#FCF7F1]">
                <div class="maroon-masuk-2 space-y-1">
                    <p class="font-serif italic font-medium text-[1.2rem] sm:text-[1.35rem] tracking-[0.06em] leading-none text-[#F2DA9B] drop-shadow-[0_2px_10px_rgba(0,0,0,0.75)]">
                        {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                    </p>
                    <h1 class="font-serif text-[2.45rem] sm:text-[2.75rem] font-semibold tracking-[0.03em] leading-[1.06] text-[#FCF7F1] drop-shadow-[0_4px_18px_rgba(0,0,0,0.8)]">
                        {{ $undangan->nama_panggilan_pria }}
                        <span class="font-kaligrafi font-normal text-[#E5C57B] mx-1">&amp;</span>
                        {{ $undangan->nama_panggilan_wanita }}
                    </h1>
                    <p class="pt-0.5 text-[9.5px] sm:text-[10px] font-medium uppercase tracking-[0.28em] text-[#F6E6B8]/88 drop-shadow">
                        {{ $tanggalLengkap }}
                    </p>
                </div>

                <div aria-hidden="true" class="mx-auto my-3.5 h-px w-14 bg-gradient-to-r from-transparent via-[#E5C57B]/65 to-transparent"></div>

                <div class="maroon-masuk-3 space-y-2.5">
                    <div class="space-y-0.5">
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[9px] font-medium uppercase tracking-[0.24em] text-[#E5C57B]/85">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="font-serif text-[1.28rem] sm:text-[1.38rem] font-semibold text-[#FCF7F1] leading-snug drop-shadow">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <div class="pt-0.5">
                        <button
                            type="button"
                            @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                            @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                            @click="bukaUndangan()"
                            class="maroon-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#C89D4A] via-[#EDD18A] to-[#C89D4A] border border-[#FFF5D6]/60 px-8 py-2.5 text-[11px] sm:text-xs font-semibold uppercase tracking-[0.2em] text-[#2A0812] shadow-[0_12px_28px_-6px_rgba(229,197,123,0.45)] hover:brightness-105 active:scale-[0.98] transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                        </button>
                    </div>

                    <p class="text-[9.5px] italic text-white/65 tracking-wide max-w-[240px] mx-auto leading-snug">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @else
            <div class="relative z-20 flex-1 flex flex-col items-center justify-center px-8 pt-10 pb-28 text-center text-[#FCF7F1]">
                <div class="w-full max-w-[300px] space-y-5">
                    <div class="maroon-masuk-1 space-y-1.5">
                        <img
                            src="{{ $asetMaroon['gunungan'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="w-11 sm:w-12 mx-auto opacity-95 drop-shadow-[0_4px_12px_rgba(24,4,9,0.78)] animasi-ayun-3d"
                        >
                        <p class="pt-1 font-serif italic font-medium text-[1.25rem] sm:text-[1.4rem] tracking-[0.06em] leading-none text-[#F6E6B8] drop-shadow-[0_2px_10px_rgba(24,4,9,0.75)]">
                            {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                        </p>
                        <h1 class="font-serif text-[2.35rem] sm:text-[2.65rem] font-semibold tracking-[0.04em] leading-[1.06] text-[#FCF7F1] drop-shadow-[0_4px_16px_rgba(24,4,9,0.82)] pt-0.5">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="block font-kaligrafi font-normal text-2xl text-[#E5C57B] my-0.5">&amp;</span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h1>
                        <div aria-hidden="true" class="mx-auto my-2 h-px w-12 bg-gradient-to-r from-transparent via-[#F6E6B8]/70 to-transparent"></div>
                        <p class="text-[10px] font-medium uppercase tracking-[0.26em] text-[#FCF2DC]/92 drop-shadow">
                            {{ $tanggalLengkap }}
                        </p>
                    </div>

                    <div class="maroon-masuk-2 space-y-1 pt-1">
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[9.5px] font-medium tracking-[0.14em] text-[#F2DA9B]/90 leading-relaxed drop-shadow">
                            @if ($undangan->teksKustom('sampul_sapaan') !== '')
                                {{ $undangan->teksKustom('sampul_sapaan') }}
                            @else
                                Kepada Yth.<br>
                                Bapak/Ibu/Saudara/i
                            @endif
                        </p>
                        <p class="font-serif text-[1.32rem] sm:text-[1.42rem] font-bold text-[#FCF7F1] leading-snug pt-0.5 drop-shadow-[0_2px_12px_rgba(24,4,9,0.85)]">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <div class="maroon-masuk-3 space-y-2.5 pt-1">
                        <div>
                            <button
                                type="button"
                                @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                                @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                                @click="bukaUndangan()"
                                class="maroon-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#C89D4A] via-[#EDD18A] to-[#C89D4A] border border-[#FFF5D6]/60 px-8 py-2.5 text-[11px] sm:text-xs font-semibold uppercase tracking-[0.2em] text-[#2A0812] shadow-[0_14px_30px_-8px_rgba(0,0,0,0.75)] hover:brightness-105 active:scale-[0.98] transition cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                                <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                            </button>
                        </div>

                        <p class="text-[9.5px] italic text-[#FCF7F1]/78 max-w-[235px] mx-auto leading-relaxed drop-shadow">
                            {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

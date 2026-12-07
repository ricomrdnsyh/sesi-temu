<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
>
    <div class="relative w-full h-full flex flex-col justify-between overflow-hidden bg-[#6E2C12]">
        <img
            src="{{ $pakaiFotoSampul ? $urlFotoSampul : $asetBetawi['latarRumah'] }}"
            alt="{{ $pakaiFotoSampul ? "Foto Sampul {$undangan->nama_panggilan_pria} & {$undangan->nama_panggilan_wanita}" : 'Sampul Adat Betawi Kebaya' }}"
            fetchpriority="high"
            decoding="sync"
            class="absolute inset-0 w-full h-full object-cover {{ $pakaiFotoSampul ? 'object-[50%_20%] scale-[1.02] animasi-nafas' : 'object-center animasi-nafas' }}"
        >

        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0"
            style="background: {{ $pakaiFotoSampul
                ? 'linear-gradient(180deg, rgba(110,44,18,0.68) 0%, rgba(110,44,18,0.22) 22%, rgba(252,248,238,0.06) 40%, rgba(110,44,18,0.28) 56%, rgba(92,35,13,0.82) 72%, rgba(74,26,9,0.95) 88%, rgba(56,19,6,0.98) 100%)'
                : 'linear-gradient(180deg, rgba(110,44,18,0.78) 0%, rgba(143,59,25,0.62) 42%, rgba(110,44,18,0.78) 76%, rgba(69,24,8,0.95) 100%)' }};"
        ></div>

        {{-- Lis Ukiran Gigi Balang Emas-Terakota di tepi atas sampul --}}
        <img
            src="{{ $asetBetawi['gigiBalang'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-0 inset-x-0 w-full h-11 sm:h-12 object-cover object-top opacity-95 z-[14]"
        >

        {{-- Bingkai arsitektur lengkung berundak emas Betawi --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-3.5 top-8 rounded-t-[2.25rem] rounded-b-[1.5rem] border {{ $pakaiFotoSampul ? 'border-[#F5D984]/45' : 'border-[#F5D984]/48' }} z-10"
        ></div>

        @if (!$pakaiFotoSampul)
            <img
                src="{{ $asetBetawi['ornamenSudut'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute bottom-3 left-3 w-24 sm:w-28 -scale-y-100 opacity-80 z-[13]"
            >
            <img
                src="{{ $asetBetawi['ornamenSudut'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute bottom-3 right-3 w-24 sm:w-28 -scale-x-100 -scale-y-100 opacity-80 z-[13]"
            >
        @endif

        <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden z-[12] opacity-60">
            @foreach ([
                ['bottom: 24%; left: 11%;', 'w-1 h-1', '0.4s'],
                ['bottom: 38%; right: 12%;', 'w-1.5 h-1.5', '1.6s'],
                ['bottom: 56%; left: 13%;', 'w-1 h-1', '2.4s'],
                ['bottom: 48%; right: 13%;', 'w-1 h-1', '0.9s'],
            ] as [$posisi, $ukuran, $jeda])
                <span
                    class="absolute rounded-full {{ $ukuran }} bg-[#F5D984]/90 shadow-[0_0_8px_rgba(218,166,56,0.85)] animasi-debu-emas"
                    style="{{ $posisi }} animation-delay: {{ $jeda }};"
                ></span>
            @endforeach
        </div>

        @if ($pakaiFotoSampul)
            <header class="relative z-20 shrink-0 px-7 {{ $tampilBarDemo ? 'pt-10 sm:pt-11' : 'pt-11 sm:pt-12' }} text-center betawi-masuk-1">
                <img
                    src="{{ $asetBetawi['kembangKelapa'] }}"
                    alt=""
                    aria-hidden="true"
                    decoding="async"
                    class="w-24 sm:w-26 mx-auto opacity-95 drop-shadow-[0_4px_12px_rgba(56,19,6,0.68)]"
                >
                <p class="mt-1 text-[8.5px] font-bold uppercase tracking-[0.36em] text-[#F5D984] drop-shadow">
                    Palang Pintu &bull; Adat Betawi
                </p>
            </header>

            <div class="flex-1 min-h-0"></div>

            <div class="relative z-20 shrink-0 px-7 pb-7 sm:pb-8 text-center text-[#FCF8EE]">
                <div class="betawi-masuk-2 space-y-1">
                    <p class="font-serif italic font-medium text-[1.15rem] sm:text-[1.28rem] tracking-[0.06em] leading-none text-[#F5D984] drop-shadow-[0_2px_10px_rgba(48,16,5,0.75)]">
                        {{ $undangan->teksKustom('sampul_judul', 'Pernikahan Adat Betawi') }}
                    </p>
                    <h1 class="font-serif text-[2.45rem] sm:text-[2.75rem] font-semibold tracking-[0.03em] leading-[1.06] text-[#FCF8EE] drop-shadow-[0_4px_18px_rgba(48,16,5,0.82)]">
                        {{ $undangan->nama_panggilan_pria }}
                        <span class="font-kaligrafi font-normal text-[#F5D984] mx-1">&amp;</span>
                        {{ $undangan->nama_panggilan_wanita }}
                    </h1>
                    <p class="pt-0.5 text-[9.5px] sm:text-[10px] font-medium uppercase tracking-[0.28em] text-[#F5D984]/92 drop-shadow">
                        {{ $tanggalLengkap }}
                    </p>
                </div>

                <div aria-hidden="true" class="mx-auto my-3.5 h-px w-14 bg-gradient-to-r from-transparent via-[#DAA638]/75 to-transparent"></div>

                <div class="betawi-masuk-3 space-y-2.5">
                    <div class="space-y-0.5">
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[9px] font-medium uppercase tracking-[0.24em] text-[#F5D984]/90">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="font-serif text-[1.28rem] sm:text-[1.38rem] font-semibold text-[#FCF8EE] leading-snug drop-shadow">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <div class="pt-0.5">
                        <button
                            type="button"
                            @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                            @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                            @click="bukaUndangan()"
                            class="betawi-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#C88E26] via-[#F5D984] to-[#C88E26] border border-[#FFF8DC]/75 px-8 py-2.5 text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-[#4E1C0A] shadow-[0_12px_28px_-6px_rgba(218,166,56,0.5)] hover:brightness-105 active:scale-[0.98] transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                        </button>
                    </div>

                    <p class="text-[9.5px] italic text-white/70 tracking-wide max-w-[240px] mx-auto leading-snug">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @else
            <div class="relative z-20 flex-1 flex flex-col items-center justify-center px-8 pt-14 pb-20 text-center text-[#FCF8EE]">
                <div class="w-full max-w-[300px] space-y-5">
                    <div class="betawi-masuk-1 space-y-1.5">
                        <img
                            src="{{ $asetBetawi['kembangKelapa'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="w-26 mx-auto opacity-95 drop-shadow-[0_4px_12px_rgba(56,19,6,0.75)]"
                        >
                        <p class="pt-1 font-serif italic font-medium text-[1.15rem] sm:text-[1.3rem] tracking-[0.06em] leading-none text-[#F5D984] drop-shadow">
                            {{ $undangan->teksKustom('sampul_judul', 'Pernikahan Adat Betawi') }}
                        </p>
                        <h1 class="font-serif text-[2.35rem] sm:text-[2.65rem] font-semibold tracking-[0.04em] leading-[1.06] text-[#FCF8EE] drop-shadow-[0_4px_16px_rgba(56,19,6,0.82)] pt-0.5">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="block font-kaligrafi font-normal text-2xl text-[#F5D984] my-0.5">&amp;</span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h1>
                        <div aria-hidden="true" class="mx-auto my-2 h-px w-12 bg-gradient-to-r from-transparent via-[#F5D984]/80 to-transparent"></div>
                        <p class="text-[10px] font-medium uppercase tracking-[0.26em] text-[#F5D984]/92 drop-shadow">
                            {{ $tanggalLengkap }}
                        </p>
                    </div>

                    <div class="betawi-masuk-2 space-y-1 pt-1">
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[9.5px] font-medium tracking-[0.14em] text-[#F5D984]/90 leading-relaxed drop-shadow">
                            @if ($undangan->teksKustom('sampul_sapaan') !== '')
                                {{ $undangan->teksKustom('sampul_sapaan') }}
                            @else
                                Kepada Yth.<br>
                                Bapak/Ibu/Saudara/i
                            @endif
                        </p>
                        <p class="font-serif text-[1.32rem] sm:text-[1.42rem] font-bold text-[#FCF8EE] leading-snug pt-0.5 drop-shadow">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <div class="betawi-masuk-3 space-y-2.5 pt-1">
                        <div>
                            <button
                                type="button"
                                @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                                @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                                @click="bukaUndangan()"
                                class="betawi-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#C88E26] via-[#F5D984] to-[#C88E26] border border-[#FFF8DC]/75 px-8 py-2.5 text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-[#4E1C0A] shadow-[0_14px_30px_-8px_rgba(48,16,5,0.75)] hover:brightness-105 active:scale-[0.98] transition cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                                <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                            </button>
                        </div>

                        <p class="text-[9.5px] italic text-[#FCF8EE]/78 max-w-[235px] mx-auto leading-relaxed drop-shadow">
                            {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

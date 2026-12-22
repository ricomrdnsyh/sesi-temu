{{-- Sampul Ruby Floral: Beludru Ruby-Burgundy + Bingkai Oval Emas Peony Marun & Anggrek Blush --}}
<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
    aria-label="Sampul Undangan"
>
    <div class="relative w-full h-full flex flex-col justify-between overflow-hidden bg-gradient-to-b from-[#69142A] via-[#4D0D1E] to-[#2B0610]">
        {{-- Latar Istana Taman Ruby & Vignette Velvet Burgundy --}}
        <img
            src="{{ $urlFotoLatar }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-20 mix-blend-luminosity scale-[1.03]"
        >
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-[3]"
            style="background: radial-gradient(ellipse 78% 48% at 50% 47%, rgba(245,198,212,0.22) 0%, rgba(125,27,53,0.24) 44%, rgba(38,5,14,0.86) 100%);"
        ></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 ruby-pola-gelap z-[4]"></div>

        {{-- Bingkai Lengkung Champagne Emas Halus --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-3.5 sm:inset-4 z-[6]">
            <div class="w-full h-full rounded-t-[13rem] rounded-b-[1.9rem] border border-[#F3DFB4]/55 relative">
                <div class="absolute inset-[5px] rounded-t-[12.6rem] rounded-b-[1.55rem] border border-[#FFF8FA]/18"></div>
                <span class="absolute -top-[5px] left-1/2 -translate-x-1/2 w-2.5 h-2.5 rotate-45 border border-[#F3DFB4] bg-[#4D0D1E]"></span>
                <span class="absolute bottom-3 left-3 w-1.5 h-1.5 rotate-45 bg-[#F3DFB4]/88"></span>
                <span class="absolute bottom-3 right-3 w-1.5 h-1.5 rotate-45 bg-[#F3DFB4]/88"></span>
            </div>
        </div>

        {{-- Bunga Sudut Peony Ruby & Anggrek Blush --}}
        <img
            src="{{ $asetRuby['sudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute -top-1 -left-1 z-10 w-24 sm:w-28 opacity-88 drop-shadow-[0_4px_12px_rgba(32,4,12,0.62)]"
        >
        <img
            src="{{ $asetRuby['sudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute -top-1 -right-1 z-10 w-24 sm:w-28 -scale-x-100 opacity-88 drop-shadow-[0_4px_12px_rgba(32,4,12,0.62)]"
        >

        {{-- Buket Peony Ruby & Anggrek Bawah Halus --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-10 overflow-hidden">
            <img
                src="{{ $asetRuby['bungaPenutup'] }}"
                alt=""
                decoding="async"
                class="w-[106%] max-w-none -ml-[3%] opacity-40 translate-y-2 drop-shadow-[0_-10px_22px_rgba(32,4,12,0.72)]"
            >
        </div>

        @if (!$tanpaFoto)
            <div class="relative z-20 flex-1 min-h-0 flex flex-col justify-between">
                {{-- Header Nama Mempelai --}}
                <div class="relative z-20 shrink-0 px-7 pt-7 sm:pt-8 text-center text-[#FFF8FA]">
                    <div class="ruby-masuk-1 flex flex-col items-center space-y-1.5">
                        <div class="flex items-center justify-center gap-2.5 pb-0.5">
                            <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#F3DFB4]/88"></span>
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#F3DFB4]"></span>
                            <img
                                src="{{ $asetRuby['mahkota'] }}"
                                alt=""
                                aria-hidden="true"
                                decoding="async"
                                class="w-26 sm:w-28 opacity-95 drop-shadow-[0_4px_10px_rgba(32,4,12,0.62)]"
                            >
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#F3DFB4]"></span>
                            <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#F3DFB4]/88"></span>
                        </div>

                        <p class="text-[9px] font-bold uppercase tracking-[0.4em] text-[#F3DFB4]">
                            {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
                        </p>

                        <h1 class="font-kaligrafi text-[2.45rem] sm:text-[2.85rem] font-normal tracking-[0.02em] leading-[1.04] text-white drop-shadow-[0_4px_14px_rgba(32,4,12,0.78)]">
                            {{ $undangan->nama_panggilan_pria }}
                            <span class="ruby-serif italic text-[1.75rem] sm:text-[2.05rem] text-[#F3DFB4] mx-0.5">&amp;</span>
                            {{ $undangan->nama_panggilan_wanita }}
                        </h1>

                        <div class="flex items-center justify-center gap-2.5 pt-0.5">
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#F3DFB4]"></span>
                            <p class="text-[9.5px] sm:text-[10px] font-semibold uppercase tracking-[0.26em] text-[#FCE6EE]">
                                {{ $tanggalLengkap }}
                            </p>
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#F3DFB4]"></span>
                        </div>
                    </div>
                </div>

                {{-- Cameo Oval Champagne Emas & Peony Ruby (Tengah) --}}
                <div class="relative z-20 flex-1 min-h-0 flex items-center justify-center px-6 py-0.5">
                    <div
                        class="ruby-masuk-2 relative w-full max-w-[292px] sm:max-w-[322px] max-h-[49vh] aspect-[3/4]"
                        style="max-width: min(322px, 36.75vh);"
                    >
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute -inset-4 rounded-full"
                            style="background: radial-gradient(ellipse at center, rgba(245,198,212,0.34) 0%, rgba(243,223,180,0.14) 52%, transparent 74%);"
                        ></div>

                        <div
                            class="absolute inset-0 overflow-hidden bg-[#3B0917] shadow-[0_22px_44px_-10px_rgba(24,3,9,0.86)]"
                            style="clip-path: ellipse(36% 38% at 50% 50%); -webkit-clip-path: ellipse(36% 38% at 50% 50%);"
                        >
                            <div class="absolute inset-x-[12%] top-[10%] bottom-[10%] overflow-hidden">
                                <img
                                    src="{{ $urlFotoSampul }}"
                                    alt="Sampul {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                    fetchpriority="high"
                                    decoding="sync"
                                    class="w-full h-full object-cover object-[50%_28%] animasi-nafas"
                                >
                            </div>
                            <div
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-x-0 bottom-[10%] h-20 bg-gradient-to-t from-[#3B0917]/68 via-[#3B0917]/16 to-transparent"
                            ></div>
                        </div>

                        <img
                            src="{{ $asetRuby['bingkaiSampul'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="pointer-events-none relative z-10 w-full h-full object-contain drop-shadow-[0_14px_26px_rgba(24,3,9,0.68)]"
                        >

                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute bottom-[5%] left-1/2 -translate-x-1/2 z-30 flex items-center justify-center px-3.5 py-1 rounded-full bg-[#FFF8FA] border border-[#DFC28D]/90 ring-2 ring-[#5C1124] shadow-[0_8px_18px_rgba(24,3,9,0.74)]"
                        >
                            <span class="ruby-serif text-[10px] font-bold tracking-[0.14em] text-[#5C1124] leading-none whitespace-nowrap">
                                {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#9E2A48] text-sm mx-[2px]">&amp;</span>{{ $undangan->inisialWanita() }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Kotak Tamu & Tombol Buka Undangan --}}
                <div class="relative z-20 shrink-0 px-7 pt-0 pb-16 sm:pb-[4.5rem] text-center text-[#FFF8FA]">
                    <div class="ruby-masuk-3 space-y-2.5">
                        <div class="relative mx-auto max-w-[278px] min-h-[64px] flex flex-col justify-center rounded-2xl border border-[#F3DFB4]/58 bg-[#360815]/82 backdrop-blur-sm px-5 py-2.5 shadow-[0_12px_26px_-10px_rgba(24,3,9,0.85)]">
                            <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#F3DFB4]"></span>
                            <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#F3DFB4]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#F3DFB4]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#F3DFB4]"></span>
                            <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                            <p class="text-[8px] font-semibold uppercase tracking-[0.26em] text-[#F3DFB4]">
                                {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                            </p>
                            <p class="ruby-serif text-[1.18rem] sm:text-[1.32rem] font-semibold tracking-tight text-white leading-tight mt-0.5 truncate">
                                {{ $namaTamu }}
                            </p>
                        </div>

                        <div class="pt-0.5">
                            <button
                                type="button"
                                @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                                @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                                @click="bukaUndangan()"
                                class="ruby-tombol-pearl ruby-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2.5 min-w-[222px] rounded-full px-8 py-3 text-[11px] font-bold uppercase tracking-[0.22em] transition active:scale-95 cursor-pointer"
                            >
                                <svg class="w-4 h-4 shrink-0 text-[#8B1E3B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2" />
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                </svg>
                                <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                            </button>
                        </div>

                        <p class="text-[9.5px] italic text-[#FCE6EE]/82 leading-snug">
                            {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                        </p>
                    </div>
                </div>
            </div>
        @else
            {{-- Mode Tanpa Foto (?tf=1) --}}
            <div class="relative z-20 flex-1 flex flex-col items-center justify-between px-7 py-10 text-center text-[#FFF8FA]">
                <div class="ruby-masuk-1 space-y-2 pt-3">
                    <img src="{{ $asetRuby['mahkota'] }}" alt="" aria-hidden="true" decoding="async"
                        class="w-38 mx-auto opacity-95 drop-shadow-[0_6px_14px_rgba(24,3,9,0.65)]">
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.42em] text-[#F3DFB4]">
                        {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
                    </p>
                </div>

                <div class="ruby-masuk-2 space-y-3 my-auto">
                    <div class="relative mx-auto flex h-32 w-32 items-center justify-center rounded-full border border-[#F3DFB4]/68 bg-[#360815]/75 shadow-xl">
                        <span aria-hidden="true" class="absolute inset-2 rounded-full border border-dashed border-[#F3DFB4]/48"></span>
                        <span class="ruby-serif text-3xl font-bold tracking-wider text-[#FFF8FA]">
                            {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#F3DFB4] font-normal mx-1">&amp;</span>{{ $undangan->inisialWanita() }}
                        </span>
                    </div>

                    <h1 class="font-kaligrafi text-5xl sm:text-[3.4rem] leading-tight text-white drop-shadow-md">
                        {{ $undangan->nama_panggilan_pria }}
                        <span class="ruby-serif italic text-3xl text-[#F3DFB4] mx-1">&amp;</span>
                        {{ $undangan->nama_panggilan_wanita }}
                    </h1>

                    <p class="text-[10.5px] font-semibold uppercase tracking-[0.28em] text-[#FCE6EE]">
                        {{ $tanggalLengkap }}
                    </p>
                </div>

                <div class="ruby-masuk-3 w-full space-y-3 pb-10">
                    <div class="relative mx-auto max-w-[278px] min-h-[64px] flex flex-col justify-center rounded-2xl border border-[#F3DFB4]/58 bg-[#360815]/82 backdrop-blur-sm px-5 py-2.5 shadow-lg">
                        <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#F3DFB4]"></span>
                        <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#F3DFB4]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#F3DFB4]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#F3DFB4]"></span>
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[8px] font-semibold uppercase tracking-[0.26em] text-[#F3DFB4]">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="ruby-serif text-[1.18rem] sm:text-[1.32rem] font-semibold tracking-tight text-white leading-tight mt-0.5 truncate">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <button
                        type="button"
                        @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                        @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                        @click="bukaUndangan()"
                        class="ruby-tombol-pearl ruby-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2.5 min-w-[222px] rounded-full px-8 py-3 text-[11px] font-bold uppercase tracking-[0.22em] transition active:scale-95 cursor-pointer"
                    >
                        <svg class="w-4 h-4 shrink-0 text-[#8B1E3B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="20" height="16" x="2" y="4" rx="2" />
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                        </svg>
                        <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                    </button>

                    <p class="text-[9.5px] italic text-[#FCE6EE]/82 leading-snug">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @endif
    </div>
</section>

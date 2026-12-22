{{-- Sampul Blossom Floral: Putih Gading & Marmer Cerah + Bingkai Oval Emas Mawar Putih & Peony Blush --}}
<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
    aria-label="Sampul Undangan"
>
    <div class="relative w-full h-full flex flex-col justify-between overflow-hidden bg-gradient-to-b from-[#FFFFFF] via-[#FAF5EE] to-[#F0E6DC]">
        {{-- Latar Konservatori Putih Halus & Cahaya Pagi --}}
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
            style="background: radial-gradient(ellipse 82% 54% at 50% 45%, rgba(255,255,255,0.88) 0%, rgba(250,245,238,0.74) 50%, rgba(240,230,220,0.92) 100%);"
        ></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-75 blossom-kertas-ivory z-[4]"></div>

        {{-- Bingkai Lengkung Champagne Emas Halus --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-3.5 sm:inset-4 z-[6]">
            <div class="w-full h-full rounded-t-[13rem] rounded-b-[1.9rem] border border-[#C9AE7E]/72 relative">
                <div class="absolute inset-[5px] rounded-t-[12.6rem] rounded-b-[1.55rem] border border-[#D2B887]/40"></div>
                <span class="absolute -top-[5px] left-1/2 -translate-x-1/2 w-2.5 h-2.5 rotate-45 border border-[#C4A56D] bg-[#FAF5EE]"></span>
                <span class="absolute bottom-3 left-3 w-1.5 h-1.5 rotate-45 bg-[#C4A56D]/88"></span>
                <span class="absolute bottom-3 right-3 w-1.5 h-1.5 rotate-45 bg-[#C4A56D]/88"></span>
            </div>
        </div>

        {{-- Bunga Sudut Mawar Putih, Lili & Peony Blush --}}
        <img
            src="{{ $asetBlossom['sudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute -top-1 -left-1 z-10 w-24 sm:w-28 opacity-95 drop-shadow-[0_4px_10px_rgba(74,63,56,0.16)]"
        >
        <img
            src="{{ $asetBlossom['sudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute -top-1 -right-1 z-10 w-24 sm:w-28 -scale-x-100 opacity-95 drop-shadow-[0_4px_10px_rgba(74,63,56,0.16)]"
        >

        {{-- Taman Mawar Putih, Lili & Kupu-Kupu Pastel Bawah --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-10 overflow-hidden">
            <img
                src="{{ $asetBlossom['bungaPenutup'] }}"
                alt=""
                decoding="async"
                class="w-[106%] max-w-none -ml-[3%] opacity-58 translate-y-2 drop-shadow-[0_-6px_14px_rgba(74,63,56,0.12)]"
            >
        </div>

        @if (!$tanpaFoto)
            <div class="relative z-20 flex-1 min-h-0 flex flex-col justify-between">
                {{-- Header Nama Mempelai --}}
                <div class="relative z-20 shrink-0 px-7 pt-7 sm:pt-8 text-center text-[#4A3F38]">
                    <div class="blossom-masuk-1 flex flex-col items-center space-y-1.5">
                        <div class="flex items-center justify-center gap-2.5 pb-0.5">
                            <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C4A56D]/88"></span>
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#C97A8F]"></span>
                            <img
                                src="{{ $asetBlossom['mahkota'] }}"
                                alt=""
                                aria-hidden="true"
                                decoding="async"
                                class="w-28 sm:w-32 opacity-96 drop-shadow-[0_2px_6px_rgba(74,63,56,0.12)]"
                            >
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#C97A8F]"></span>
                            <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C4A56D]/88"></span>
                        </div>

                        <p class="text-[9px] font-bold uppercase tracking-[0.4em] text-[#648266]">
                            {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
                        </p>

                        <h1 class="font-kaligrafi text-[2.45rem] sm:text-[2.85rem] font-normal tracking-[0.02em] leading-[1.04] text-[#4A3F38] drop-shadow-[0_2px_10px_rgba(255,255,255,0.9)]">
                            {{ $undangan->nama_panggilan_pria }}
                            <span class="blossom-serif italic text-[1.75rem] sm:text-[2.05rem] text-[#C97A8F] mx-0.5">&amp;</span>
                            {{ $undangan->nama_panggilan_wanita }}
                        </h1>

                        <div class="flex items-center justify-center gap-2.5 pt-0.5">
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#C4A56D]"></span>
                            <p class="text-[9.5px] sm:text-[10px] font-semibold uppercase tracking-[0.26em] text-[#73645B]">
                                {{ $tanggalLengkap }}
                            </p>
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#C4A56D]"></span>
                        </div>
                    </div>
                </div>

                {{-- Cameo Oval Champagne Emas & Bunga Mawar Putih / Peony Blush (Tengah) --}}
                <div class="relative z-20 flex-1 min-h-0 flex items-center justify-center px-6 py-0.5">
                    <div
                        class="blossom-masuk-2 relative w-full max-w-[292px] sm:max-w-[322px] max-h-[49vh] aspect-[3/4]"
                        style="max-width: min(322px, 36.75vh);"
                    >
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute -inset-4 rounded-full"
                            style="background: radial-gradient(ellipse at center, rgba(255,255,255,0.88) 0%, rgba(242,216,223,0.34) 52%, transparent 74%);"
                        ></div>

                        <div
                            class="absolute inset-0 overflow-hidden bg-[#EDE4DA] shadow-[0_20px_40px_-14px_rgba(74,63,56,0.28)]"
                            style="clip-path: ellipse(31.5% 32.5% at 50% 50%); -webkit-clip-path: ellipse(31.5% 32.5% at 50% 50%);"
                        >
                            <div class="absolute inset-x-[17%] top-[15%] bottom-[15%] overflow-hidden">
                                <img
                                    src="{{ $urlFotoSampul }}"
                                    alt="Sampul {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                    fetchpriority="high"
                                    decoding="sync"
                                    class="w-full h-full object-cover object-[50%_22%] animasi-nafas"
                                >
                            </div>
                            <div
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-x-0 bottom-[15%] h-14 bg-gradient-to-t from-[#4A3F38]/28 via-transparent to-transparent"
                            ></div>
                        </div>

                        <img
                            src="{{ $asetBlossom['bingkaiSampul'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="pointer-events-none relative z-10 w-full h-full object-contain drop-shadow-[0_10px_20px_rgba(74,63,56,0.18)]"
                        >

                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute bottom-[10%] left-1/2 -translate-x-1/2 z-30 flex items-center justify-center px-3.5 py-1 rounded-full bg-white border border-[#D2B887]/95 ring-2 ring-[#FAF5EE] shadow-[0_6px_14px_rgba(74,63,56,0.18)]"
                        >
                            <span class="blossom-serif text-[10px] font-bold tracking-[0.14em] text-[#4A3F38] leading-none whitespace-nowrap">
                                {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#C97A8F] text-sm mx-[2px]">&amp;</span>{{ $undangan->inisialWanita() }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Kotak Tamu & Tombol Buka Undangan --}}
                <div class="relative z-20 shrink-0 px-7 pt-0 pb-16 sm:pb-[4.5rem] text-center text-[#4A3F38]">
                    <div class="blossom-masuk-3 space-y-2.5">
                        <div class="relative mx-auto max-w-[278px] min-h-[64px] flex flex-col justify-center rounded-2xl border border-[#D2B887]/82 bg-white/88 backdrop-blur-sm px-5 py-2.5 shadow-[0_12px_26px_-12px_rgba(74,63,56,0.22)]">
                            <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#C4A56D]"></span>
                            <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#C4A56D]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#C4A56D]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#C4A56D]"></span>
                            <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                            <p class="text-[8px] font-semibold uppercase tracking-[0.26em] text-[#648266]">
                                {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                            </p>
                            <p class="blossom-serif text-[1.18rem] sm:text-[1.32rem] font-semibold tracking-tight text-[#4A3F38] leading-tight mt-0.5 truncate">
                                {{ $namaTamu }}
                            </p>
                        </div>

                        <div class="pt-0.5">
                            <button
                                type="button"
                                @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                                @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                                @click="bukaUndangan()"
                                class="blossom-tombol-blush blossom-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2.5 min-w-[222px] rounded-full px-8 py-3 text-[11px] font-bold uppercase tracking-[0.22em] transition active:scale-95 cursor-pointer"
                            >
                                <svg class="w-4 h-4 shrink-0 text-[#FFF4EC]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2" />
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                </svg>
                                <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                            </button>
                        </div>

                        <p class="text-[9.5px] italic text-[#73645B] leading-snug">
                            {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                        </p>
                    </div>
                </div>
            </div>
        @else
            {{-- Mode Tanpa Foto (?tf=1) --}}
            <div class="relative z-20 flex-1 flex flex-col items-center justify-between px-7 py-10 text-center text-[#4A3F38]">
                <div class="blossom-masuk-1 space-y-2 pt-3">
                    <img src="{{ $asetBlossom['mahkota'] }}" alt="" aria-hidden="true" decoding="async"
                        class="w-38 mx-auto opacity-95 drop-shadow-[0_2px_8px_rgba(74,63,56,0.12)]">
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.42em] text-[#648266]">
                        {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
                    </p>
                </div>

                <div class="blossom-masuk-2 space-y-3 my-auto">
                    <div class="relative mx-auto flex h-32 w-32 items-center justify-center rounded-full border border-[#D2B887]/85 bg-white/90 shadow-lg">
                        <span aria-hidden="true" class="absolute inset-2 rounded-full border border-dashed border-[#C4A56D]/60"></span>
                        <span class="blossom-serif text-3xl font-bold tracking-wider text-[#4A3F38]">
                            {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#C97A8F] font-normal mx-1">&amp;</span>{{ $undangan->inisialWanita() }}
                        </span>
                    </div>

                    <h1 class="font-kaligrafi text-5xl sm:text-[3.4rem] leading-tight text-[#4A3F38]">
                        {{ $undangan->nama_panggilan_pria }}
                        <span class="blossom-serif italic text-3xl text-[#C97A8F] mx-1">&amp;</span>
                        {{ $undangan->nama_panggilan_wanita }}
                    </h1>

                    <p class="text-[10.5px] font-semibold uppercase tracking-[0.28em] text-[#73645B]">
                        {{ $tanggalLengkap }}
                    </p>
                </div>

                <div class="blossom-masuk-3 w-full space-y-3 pb-10">
                    <div class="relative mx-auto max-w-[278px] min-h-[64px] flex flex-col justify-center rounded-2xl border border-[#D2B887]/82 bg-white/88 backdrop-blur-sm px-5 py-2.5 shadow-md">
                        <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#C4A56D]"></span>
                        <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#C4A56D]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#C4A56D]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#C4A56D]"></span>
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[8px] font-semibold uppercase tracking-[0.26em] text-[#648266]">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="blossom-serif text-[1.18rem] sm:text-[1.32rem] font-semibold tracking-tight text-[#4A3F38] leading-tight mt-0.5 truncate">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <button
                        type="button"
                        @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                        @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                        @click="bukaUndangan()"
                        class="blossom-tombol-blush blossom-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2.5 min-w-[222px] rounded-full px-8 py-3 text-[11px] font-bold uppercase tracking-[0.22em] transition active:scale-95 cursor-pointer"
                    >
                        <svg class="w-4 h-4 shrink-0 text-[#FFF4EC]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="20" height="16" x="2" y="4" rx="2" />
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                        </svg>
                        <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                    </button>

                    <p class="text-[9.5px] italic text-[#73645B] leading-snug">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @endif
    </div>
</section>

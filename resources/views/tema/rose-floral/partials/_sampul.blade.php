<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
>
    {{-- Sampul Istana Mawar Rose Floral: Kanvas Velvet Rosewood, Pola Damask Mawar, Kartus Emas Bertakik & Kupu-Kupu --}}
    <div class="relative w-full h-full flex flex-col justify-between overflow-hidden bg-gradient-to-b from-[#A34E6D] via-[#B66180] to-[#7A2D4B]">
        {{-- Siluet Halus Istana Mawar --}}
        <img
            src="{{ $urlFotoLatar }}"
            alt=""
            aria-hidden="true"
            @if (!$pakaiFotoSampul) fetchpriority="high" decoding="sync" @else decoding="async" @endif
            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center {{ $pakaiFotoSampul ? 'opacity-[0.16] mix-blend-luminosity scale-[1.03]' : 'opacity-32 animasi-nafas' }}"
        >

        {{-- Pendar Hangat Blush-Champagne di Balik Kartus Potret --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-[3]"
            style="background: radial-gradient(ellipse 76% 48% at 50% 47%, rgba(240,182,200,0.28) 0%, rgba(223,204,164,0.16) 44%, rgba(112,37,65,0.72) 100%);"
        ></div>

        {{-- Pola Damask Medali Mawar Halus --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-80 rose-pola-gelap z-[4]"
        ></div>

        {{-- Ranting Sakura & Mawar Mini di Sudut Luar Atas --}}
        <img
            src="{{ $asetRose['sudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-1.5 left-1.5 w-20 sm:w-22 opacity-52 z-[7]"
        >
        <img
            src="{{ $asetRose['sudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-1.5 right-1.5 w-20 sm:w-22 -scale-x-100 opacity-52 z-[7]"
        >

        {{-- Rangkaian Peony, Hollyhock & Mawar di Tepi Paling Bawah Sampul --}}
        <img
            src="{{ $asetRose['bungaPenutup'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute -bottom-2 inset-x-0 w-full {{ $pakaiFotoSampul ? 'opacity-42' : 'opacity-72' }} z-[6]"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 56%, rgba(0,0,0,0.95) 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 56%, rgba(0,0,0,0.95) 100%);"
        >
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 bottom-0 h-32 z-[7]"
            style="background: radial-gradient(ellipse 74% 88% at 50% 100%, rgba(112,37,65,0.84) 0%, rgba(122,45,75,0.42) 54%, transparent 100%);"
        ></div>

        {{-- Bingkai Luar Kubah Ganda Champagne-Blush --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-3.5 sm:inset-4 rounded-t-[13rem] rounded-b-[1.9rem] border border-[#DFCCA4]/55 z-[12]"
        >
            <div class="absolute inset-[5px] rounded-t-[12.6rem] rounded-b-[1.55rem] border border-[#F0B6C8]/28"></div>
            <span class="absolute -top-[5px] left-1/2 -translate-x-1/2 w-2.5 h-2.5 rotate-45 bg-[#A34E6D] border border-[#F4E6C8]"></span>
            <span class="absolute bottom-3 left-3 w-1.5 h-1.5 rotate-45 bg-[#DFCCA4]/85"></span>
            <span class="absolute bottom-3 right-3 w-1.5 h-1.5 rotate-45 bg-[#DFCCA4]/85"></span>
        </div>

        @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'kelopak', 'konteks' => 'sampul'])

        @if ($pakaiFotoSampul)
            {{-- Header Regal Mahkota Istana Mawar di Atas Potret --}}
            <header class="relative z-20 shrink-0 px-7 pt-7 sm:pt-8 pb-1 text-center text-[#FBF3F5]">
                <div class="rose-masuk-1 flex flex-col items-center space-y-1.5">
                    <div class="flex items-center justify-center gap-2.5 pb-0.5">
                        <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#DFCCA4]/85"></span>
                        <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#F0B6C8]"></span>
                        <img
                            src="{{ $asetRose['mahkota'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="w-24 sm:w-26 opacity-95 drop-shadow-[0_4px_12px_rgba(110,36,64,0.75)] animasi-ayun-3d"
                        >
                        <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#F0B6C8]"></span>
                        <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#DFCCA4]/85"></span>
                    </div>

                    <p class="text-[9px] font-bold uppercase tracking-[0.4em] text-[#F0B6C8]">
                        {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
                    </p>

                    <h1 class="font-kaligrafi text-[2.45rem] sm:text-[2.85rem] font-normal tracking-[0.02em] leading-[1.04] text-white drop-shadow-[0_4px_14px_rgba(110,36,64,0.8)]">
                        {{ $undangan->nama_panggilan_pria }}
                        <span class="rose-serif italic text-[1.75rem] sm:text-[2.05rem] text-[#DFCCA4] mx-0.5">&amp;</span>
                        {{ $undangan->nama_panggilan_wanita }}
                    </h1>

                    <div class="flex items-center justify-center gap-2.5 pt-0.5">
                        <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#F0B6C8]"></span>
                        <p class="text-[9.5px] sm:text-[10px] font-semibold uppercase tracking-[0.26em] text-[#F4E6C8]">
                            {{ $tanggalLengkap }}
                        </p>
                        <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#F0B6C8]"></span>
                    </div>
                </div>
            </header>

            {{-- Potret Mempelai di Dalam Kartus Emas Bertakik Rose Floral + Segel Monogram --}}
            <div class="relative z-20 flex-1 min-h-0 w-full flex items-center justify-center px-3 pt-0 pb-2 [container-type:size] rose-masuk-2">
                <div
                    class="relative mx-auto flex items-center justify-center"
                    style="width: min(88cqw, 316px, calc(99cqh * 0.78)); aspect-ratio: 720 / 960;"
                >
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -inset-4 rounded-full"
                        style="background: radial-gradient(ellipse at center, rgba(244,230,200,0.34) 0%, rgba(240,182,200,0.16) 52%, transparent 74%);"
                    ></div>

                    {{-- Foto Oval Presisi di Dalam Lubang Kartus Bertakik --}}
                    <div class="absolute inset-x-[18.8%] top-[16.8%] bottom-[16.8%] rounded-[999px] overflow-hidden bg-[#752946] shadow-[0_22px_44px_-10px_rgba(105,33,60,0.88)]">
                        <img
                            src="{{ $urlFotoSampul }}"
                            alt="Sampul {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                            fetchpriority="high"
                            decoding="sync"
                            class="w-full h-full object-cover object-[50%_18%] animasi-nafas"
                        >
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-x-0 bottom-0 h-14 bg-gradient-to-t from-[#752946]/68 via-[#752946]/16 to-transparent"
                        ></div>
                    </div>

                    {{-- Bingkai Kartus Emas Bertakik, Peony & Kupu-Kupu Asli --}}
                    <img
                        src="{{ $asetRose['bingkaiSampul'] }}"
                        alt=""
                        aria-hidden="true"
                        decoding="async"
                        class="pointer-events-none relative z-10 w-full h-full object-contain drop-shadow-[0_14px_26px_rgba(105,33,60,0.68)]"
                    >

                    {{-- Segel Monogram Mutiara di Dasar Kartus --}}
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute bottom-[6%] left-1/2 -translate-x-1/2 z-30 flex items-center justify-center px-3.5 py-1 rounded-full bg-[#FBF3F5] border border-[#D8B982] ring-2 ring-[#843452] shadow-[0_8px_18px_rgba(105,33,60,0.75)]"
                    >
                        <span class="font-serif text-[10px] font-bold tracking-[0.14em] text-[#923E5D] leading-none whitespace-nowrap">
                            {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#C95880] mx-[2px]">&amp;</span>{{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Blok Plakat Tamu Frosted Rosewood & Tombol Pearl Kilau --}}
            <div class="relative z-20 shrink-0 px-7 pt-0 pb-16 sm:pb-[4.5rem] text-center text-[#FBF3F5]">
                <div class="rose-masuk-3 space-y-2.5">
                    <div class="relative mx-auto max-w-[278px] min-h-[64px] flex flex-col justify-center rounded-2xl border border-[#DFCCA4]/55 bg-[#752946]/80 backdrop-blur-sm px-5 py-2.5 shadow-[0_12px_26px_-10px_rgba(102,32,58,0.85)]">
                        <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#F0B6C8]"></span>
                        <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#F0B6C8]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#F0B6C8]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#F0B6C8]"></span>
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[8px] font-semibold uppercase tracking-[0.26em] text-[#F0B6C8]">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="rose-serif text-[1.4rem] sm:text-[1.55rem] font-bold tracking-tight text-white leading-tight mt-0.5 truncate">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <div class="pt-0.5">
                        <button
                            type="button"
                            @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                            @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                            @click="bukaUndangan()"
                            class="rose-tombol-pearl rose-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2.5 min-w-[222px] rounded-full px-8 py-3 text-[11px] font-bold uppercase tracking-[0.22em] transition active:scale-95 cursor-pointer"
                        >
                            <svg class="w-4 h-4 shrink-0 text-[#C95880]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                        </button>
                    </div>

                    <p class="text-[9.5px] italic text-[#F4E6C8]/82 leading-snug">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @else
            <div class="relative z-20 flex-1 flex flex-col items-center justify-center px-8 pt-8 pb-24 text-center text-[#FBF3F5]">
                <div class="w-full max-w-[300px] space-y-5">
                    <div class="rose-masuk-1 space-y-1.5">
                        <img
                            src="{{ $asetRose['mahkota'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="w-30 sm:w-32 mx-auto opacity-95 drop-shadow-[0_4px_14px_rgba(105,33,60,0.82)] animasi-ayun-3d"
                        >
                        <p class="pt-1 text-[9.5px] font-semibold uppercase tracking-[0.38em] text-[#F0B6C8]">
                            {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
                        </p>
                        <h1 class="rose-serif text-[2.65rem] sm:text-5xl font-semibold tracking-[0.02em] leading-[1.04] text-white drop-shadow-[0_4px_16px_rgba(105,33,60,0.82)] pt-0.5">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="block font-kaligrafi font-normal text-3xl text-[#F0B6C8] my-0.5">&amp;</span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h1>
                        <img
                            src="{{ $asetRose['garland'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="mx-auto w-34 opacity-95 drop-shadow"
                        >
                        <p class="text-[10px] font-medium uppercase tracking-[0.26em] text-[#F4E6C8]">
                            {{ $tanggalLengkap }}
                        </p>
                    </div>

                    <div class="rose-masuk-2 pt-1">
                        <div class="relative mx-auto max-w-[278px] min-h-[64px] flex flex-col justify-center rounded-2xl border border-[#DFCCA4]/55 bg-[#752946]/80 backdrop-blur-sm px-5 py-2.5">
                            <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#F0B6C8]"></span>
                            <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#F0B6C8]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#F0B6C8]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#F0B6C8]"></span>
                            <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                            <p class="text-[8px] font-semibold uppercase tracking-[0.26em] text-[#F0B6C8]">
                                {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                            </p>
                            <p class="rose-serif text-[1.4rem] sm:text-[1.55rem] font-bold tracking-tight text-white leading-tight mt-0.5 truncate">
                                {{ $namaTamu }}
                            </p>
                        </div>
                    </div>

                    <div class="rose-masuk-3 space-y-2.5 pt-1">
                        <div>
                            <button
                                type="button"
                                @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                                @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                                @click="bukaUndangan()"
                                class="rose-tombol-pearl rose-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2.5 min-w-[222px] rounded-full px-8 py-3 text-[11px] font-bold uppercase tracking-[0.22em] transition active:scale-95 cursor-pointer"
                            >
                                <svg class="w-4 h-4 shrink-0 text-[#C95880]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                                <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                            </button>
                        </div>

                        <p class="text-[9.5px] italic text-[#F4E6C8]/82 leading-snug">
                            {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
>
    {{-- Sampul Taman Air Mancur Sapphire Floral: Kanvas Royal Sapphire-Slate, Filigree Toile, Kartus Mawar Biru & Mawar Gading --}}
    <div class="relative w-full h-full flex flex-col justify-between overflow-hidden bg-gradient-to-b from-[#1B324A] via-[#274666] to-[#112133]">
        {{-- Siluet Halus Pelataran Air Mancur Toile --}}
        <img
            src="{{ $urlFotoLatar }}"
            alt=""
            aria-hidden="true"
            @if (!$pakaiFotoSampul) fetchpriority="high" decoding="sync" @else decoding="async" @endif
            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center {{ $pakaiFotoSampul ? 'opacity-[0.17] mix-blend-luminosity scale-[1.03]' : 'opacity-32 animasi-nafas' }}"
        >

        {{-- Pendar Porselen Biru & Gading Hangat di Balik Kartus Potret --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-[3]"
            style="background: radial-gradient(ellipse 76% 48% at 50% 47%, rgba(183,207,226,0.28) 0%, rgba(237,227,204,0.14) 44%, rgba(13,26,40,0.74) 100%);"
        ></div>

        {{-- Pola Filigree Toile Porselen Halus --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-80 sapphire-pola-gelap z-[4]"
        ></div>

        {{-- Ranting Mawar Biru & Toile di Sudut Luar Atas --}}
        <img
            src="{{ $asetSapphire['sudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-1.5 left-1.5 w-20 sm:w-22 opacity-58 z-[7]"
        >
        <img
            src="{{ $asetSapphire['sudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-1.5 right-1.5 w-20 sm:w-22 -scale-x-100 opacity-58 z-[7]"
        >

        {{-- Rangkaian Mawar Biru Safir & Mawar Gading di Tepi Paling Bawah Sampul --}}
        <img
            src="{{ $asetSapphire['bungaPenutup'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute -bottom-2 inset-x-0 w-full {{ $pakaiFotoSampul ? 'opacity-48' : 'opacity-76' }} z-[6]"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.48) 54%, rgba(0,0,0,0.96) 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.48) 54%, rgba(0,0,0,0.96) 100%);"
        >
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 bottom-0 h-32 z-[7]"
            style="background: radial-gradient(ellipse 74% 88% at 50% 100%, rgba(14,27,42,0.86) 0%, rgba(22,42,64,0.44) 54%, transparent 100%);"
        ></div>

        {{-- Bingkai Luar Kubah Barok Ganda Perak-Gading --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-3 sm:inset-3.5 rounded-t-[10rem] rounded-b-[1.5rem] border border-[#D6E4EF]/52 z-[12]"
        >
            <div class="absolute inset-[5px] rounded-t-[9.6rem] rounded-b-[1.2rem] border border-[#EDE3CC]/30"></div>
            <span class="absolute -top-[3.5px] left-1/2 -translate-x-1/2 w-2 h-2 rotate-45 bg-[#1B324A] border border-[#EDE3CC]"></span>
            <span class="absolute bottom-3 left-3 w-1.5 h-1.5 rotate-45 bg-[#D6E4EF]/80"></span>
            <span class="absolute bottom-3 right-3 w-1.5 h-1.5 rotate-45 bg-[#D6E4EF]/80"></span>
        </div>

        @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'kelopak', 'konteks' => 'sampul'])

        @if ($pakaiFotoSampul)
            {{-- Header Regal Mahkota Barok Sapphire di Atas Potret --}}
            <header class="relative z-20 shrink-0 flex flex-col items-center px-8 {{ $tampilBarDemo ? 'pt-7 sm:pt-8' : 'pt-8 sm:pt-9' }} pb-1 text-center text-[#F6F9FB] sapphire-masuk-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#D6E4EF]/80"></span>
                    <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#EDE3CC]"></span>
                    <img
                        src="{{ $asetSapphire['mahkota'] }}"
                        alt=""
                        aria-hidden="true"
                        decoding="async"
                        class="w-26 sm:w-28 opacity-95 drop-shadow-[0_4px_12px_rgba(11,22,36,0.75)] animasi-ayun-3d"
                    >
                    <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#EDE3CC]"></span>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#D6E4EF]/80"></span>
                </div>

                <p class="mt-1.5 text-[8.5px] sm:text-[9px] font-semibold uppercase tracking-[0.38em] text-[#B7CFE2]">
                    {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
                </p>

                <h1 class="mt-0.5 flex flex-wrap items-baseline justify-center gap-x-2 text-white drop-shadow-[0_4px_18px_rgba(11,22,36,0.82)]">
                    <span class="font-kaligrafi font-normal text-[2.25rem] sm:text-[2.55rem] tracking-[0.01em] leading-[1.08]">
                        {{ $undangan->nama_panggilan_pria }}
                    </span>
                    <span class="sapphire-serif italic font-semibold text-[1.75rem] sm:text-[2rem] text-[#EDE3CC] leading-none">
                        &amp;
                    </span>
                    <span class="font-kaligrafi font-normal text-[2.25rem] sm:text-[2.55rem] tracking-[0.01em] leading-[1.08]">
                        {{ $undangan->nama_panggilan_wanita }}
                    </span>
                </h1>

                <p class="mt-1 inline-flex items-center gap-2 text-[8.5px] sm:text-[9px] font-medium uppercase tracking-[0.28em] text-[#E4EEF5]/92">
                    <span class="w-1 h-1 rotate-45 bg-[#EDE3CC]"></span>
                    <span>{{ $tanggalLengkap }}</span>
                    <span class="w-1 h-1 rotate-45 bg-[#EDE3CC]"></span>
                </p>
            </header>

            {{-- Potret Mempelai di Dalam Kartus Porselen Bertakik Sapphire + Segel Monogram --}}
            <div class="relative z-20 flex-1 min-h-0 w-full flex items-center justify-center px-3 pt-0 pb-2 [container-type:size] sapphire-masuk-2">
                <div
                    class="relative mx-auto flex items-center justify-center"
                    style="width: min(88cqw, 316px, calc(99cqh * 0.78)); aspect-ratio: 720 / 960;"
                >
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -inset-4 rounded-full"
                        style="background: radial-gradient(ellipse at center, rgba(214,228,239,0.34) 0%, rgba(237,227,204,0.16) 52%, transparent 74%);"
                    ></div>

                    {{-- ClipPath Responsif Mengikuti Siluet Kartus Porselen Barok (Skala 0.945 di Tengah Molding) --}}
                    <svg aria-hidden="true" width="0" height="0" class="absolute pointer-events-none">
                        <defs>
                            <clipPath id="sapphireSampulCartoucheClip" clipPathUnits="objectBoundingBox">
                                <path d="M 0.500 0.149 C 0.639 0.149 0.720 0.208 0.760 0.266 C 0.823 0.289 0.839 0.350 0.805 0.409 C 0.760 0.484 0.760 0.516 0.805 0.591 C 0.839 0.650 0.823 0.711 0.760 0.734 C 0.720 0.792 0.639 0.851 0.500 0.851 C 0.361 0.851 0.280 0.792 0.240 0.734 C 0.177 0.711 0.161 0.650 0.195 0.591 C 0.240 0.516 0.240 0.484 0.195 0.409 C 0.161 0.350 0.177 0.289 0.240 0.266 C 0.280 0.208 0.361 0.149 0.500 0.149 Z" />
                            </clipPath>
                        </defs>
                    </svg>

                    {{-- Foto Presisi di Dalam Lubang Kartus Porselen Barok --}}
                    <div
                        class="absolute inset-0 overflow-hidden bg-[#132436] shadow-[0_22px_44px_-10px_rgba(11,22,36,0.88)]"
                        style="clip-path: url(#sapphireSampulCartoucheClip); -webkit-clip-path: url(#sapphireSampulCartoucheClip);"
                    >
                        <img
                            src="{{ $urlFotoSampul }}"
                            alt="Sampul {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                            fetchpriority="high"
                            decoding="sync"
                            class="w-full h-full object-cover object-[50%_22%] animasi-nafas"
                        >
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-x-0 bottom-[13%] h-20 bg-gradient-to-t from-[#132436]/72 via-[#132436]/18 to-transparent"
                        ></div>
                    </div>

                    {{-- Bingkai Kartus Porselen Biru-Perak & Mawar Kobalt Asli --}}
                    <img
                        src="{{ $asetSapphire['bingkaiSampul'] }}"
                        alt=""
                        aria-hidden="true"
                        decoding="async"
                        class="pointer-events-none relative z-10 w-full h-full object-contain drop-shadow-[0_14px_26px_rgba(11,22,36,0.68)]"
                    >

                    {{-- Segel Monogram Mutiara di Dasar Kartus --}}
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute bottom-[6%] left-1/2 -translate-x-1/2 z-30 flex items-center justify-center px-3.5 py-1 rounded-full bg-[#F6F9FB] border border-[#9BB9D2] ring-2 ring-[#162A40] shadow-[0_8px_18px_rgba(11,22,36,0.75)]"
                    >
                        <span class="font-serif text-[10px] font-bold tracking-[0.14em] text-[#1E3752] leading-none whitespace-nowrap">
                            {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#3A6799] mx-[2px]">&amp;</span>{{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Blok Plakat Tamu Frosted Sapphire & Tombol Pearl Kilau --}}
            <div class="relative z-20 shrink-0 px-7 pt-0 pb-16 sm:pb-[4.5rem] text-center text-[#F6F9FB]">
                <div class="sapphire-masuk-3 space-y-2.5">
                    <div class="relative mx-auto max-w-[278px] rounded-2xl border border-[#D6E4EF]/48 bg-[#122336]/82 backdrop-blur-sm px-5 py-2.5 shadow-[0_12px_26px_-10px_rgba(9,18,28,0.85)]">
                        <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#EDE3CC]"></span>
                        <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#EDE3CC]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#EDE3CC]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#EDE3CC]"></span>
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[8px] font-semibold uppercase tracking-[0.26em] text-[#B7CFE2]">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="mt-0.5 sapphire-serif text-[1.32rem] sm:text-[1.44rem] font-semibold text-white leading-snug drop-shadow-[0_2px_10px_rgba(9,18,28,0.75)]">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <div class="pt-0.5">
                        <button
                            type="button"
                            @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                            @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                            @click="bukaUndangan()"
                            class="sapphire-tombol-pearl sapphire-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full ring-1 ring-[#D6E4EF]/58 ring-offset-2 ring-offset-[#112133] px-8 py-2.5 text-[10.5px] sm:text-[11px] font-bold uppercase tracking-[0.22em] active:scale-[0.98] transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5 shrink-0 text-[#3A6799]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                        </button>
                    </div>

                    <p class="text-[8.5px] italic text-[#E4EEF5]/82 tracking-wide max-w-[235px] mx-auto leading-snug drop-shadow-[0_1px_6px_rgba(9,18,28,0.85)]">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @else
            <div class="relative z-20 flex-1 flex flex-col items-center justify-center px-8 pt-8 pb-24 text-center text-[#F6F9FB]">
                <div class="w-full max-w-[300px] space-y-5">
                    <div class="sapphire-masuk-1 space-y-1.5">
                        <img
                            src="{{ $asetSapphire['mahkota'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="w-30 sm:w-32 mx-auto opacity-95 drop-shadow-[0_4px_14px_rgba(11,22,36,0.82)] animasi-ayun-3d"
                        >
                        <p class="pt-1 text-[9.5px] font-semibold uppercase tracking-[0.38em] text-[#B7CFE2]">
                            {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
                        </p>
                        <h1 class="sapphire-serif text-[2.65rem] sm:text-5xl font-semibold tracking-[0.02em] leading-[1.04] text-white drop-shadow-[0_4px_16px_rgba(11,22,36,0.82)] pt-0.5">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="block font-kaligrafi font-normal text-3xl text-[#EDE3CC] my-0.5">&amp;</span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h1>
                        <img
                            src="{{ $asetSapphire['garland'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="mx-auto w-34 opacity-95 drop-shadow"
                        >
                        <p class="text-[10px] font-medium uppercase tracking-[0.26em] text-[#E4EEF5]">
                            {{ $tanggalLengkap }}
                        </p>
                    </div>

                    <div class="sapphire-masuk-2 pt-1">
                        <div class="relative mx-auto max-w-[274px] rounded-2xl border border-[#D6E4EF]/48 bg-[#122336]/82 backdrop-blur-sm px-5 py-2.5">
                            <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#EDE3CC]"></span>
                            <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#EDE3CC]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#EDE3CC]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#EDE3CC]"></span>
                            <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                            <p class="text-[8px] font-semibold uppercase tracking-[0.26em] text-[#B7CFE2]">
                                {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                            </p>
                            <p class="mt-0.5 sapphire-serif text-[1.32rem] sm:text-[1.44rem] font-semibold text-white leading-snug">
                                {{ $namaTamu }}
                            </p>
                        </div>
                    </div>

                    <div class="sapphire-masuk-3 space-y-2.5 pt-1">
                        <div>
                            <button
                                type="button"
                                @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                                @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                                @click="bukaUndangan()"
                                class="sapphire-tombol-pearl sapphire-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full ring-1 ring-[#D6E4EF]/58 ring-offset-2 ring-offset-[#112133] px-8 py-2.5 text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] active:scale-[0.98] transition cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 shrink-0 text-[#3A6799]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                                <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                            </button>
                        </div>

                        <p class="text-[9px] italic text-[#E4EEF5]/80 max-w-[235px] mx-auto leading-relaxed">
                            {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

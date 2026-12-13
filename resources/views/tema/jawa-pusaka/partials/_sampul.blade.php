<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
>
    <div class="relative w-full h-full flex flex-col justify-between overflow-hidden {{ $pakaiFotoSampul ? 'bg-gradient-to-b from-[#111113] via-[#1C1C20] to-[#0D0D0F]' : 'bg-[#121215]' }}">
        @if ($pakaiFotoSampul)
            {{-- Sketsa monokrom pegunungan & pendopo Joglo halus di latar belakang --}}
            <img
                src="{{ $asetPusaka['latarPusaka'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.16] grayscale"
            >
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 z-[2] opacity-[0.28] pusaka-kawung-pola"
                style="-webkit-mask-image: radial-gradient(ellipse 64% 56% at 50% 47%, rgba(0,0,0,0.08) 0%, rgba(0,0,0,0.88) 76%, rgba(0,0,0,1) 100%); mask-image: radial-gradient(ellipse 64% 56% at 50% 47%, rgba(0,0,0,0.08) 0%, rgba(0,0,0,0.88) 76%, rgba(0,0,0,1) 100%);"
            ></div>

            {{-- Pendar cahaya emas pusaka di balik bingkai kapsul --}}
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 z-[3] pusaka-pendar-emas"
                style="background: radial-gradient(ellipse 72% 48% at 50% 48%, rgba(212,175,55,0.22) 0%, rgba(36,36,42,0.18) 46%, rgba(10,10,12,0.6) 100%);"
            ></div>

            {{-- Mawar sudut atas & rangkaian mawar hitam-putih kupu-kupu di tepi bawah --}}
            <img
                src="{{ $asetPusaka['mawarSudut'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute top-2 -left-1 w-24 sm:w-28 opacity-72 z-[6]"
            >
            <img
                src="{{ $asetPusaka['mawarSudut'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute top-2 -right-1 w-24 sm:w-28 -scale-x-100 opacity-72 z-[6]"
            >
            <img
                src="{{ $asetPusaka['bungaBawah'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute bottom-1 inset-x-0 w-full opacity-52 z-[6]"
            >

            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 bottom-0 h-36 z-[6]"
                style="background: radial-gradient(ellipse 74% 88% at 50% 100%, rgba(10,10,12,0.92) 0%, rgba(17,17,19,0.48) 54%, transparent 100%);"
            ></div>

            {{-- Lis tipis Batik Truntum-Kawung simetris di tepi atas & bawah --}}
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 top-0 h-2.5 opacity-75 z-[7] border-b border-[#D4AF37]/38"
                style="background-image: url('{{ $asetPusaka['lisPusaka'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;"
            ></div>
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 bottom-0 h-2.5 opacity-75 z-[7] border-t border-[#D4AF37]/38"
                style="background-image: url('{{ $asetPusaka['lisPusaka'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;"
            ></div>

            {{-- Bingkai luar bertakik simetris emas pusaka --}}
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-3 sm:inset-x-3.5 inset-y-4 sm:inset-y-4.5 z-[12]"
            >
                <div class="absolute inset-0 border border-[#D4AF37]/42"></div>
                <div class="absolute inset-[4px] border border-[#F6E9BC]/16"></div>
                <span class="absolute -top-[3px] -left-[3px] w-1.5 h-1.5 rotate-45 bg-[#D4AF37]"></span>
                <span class="absolute -top-[3px] -right-[3px] w-1.5 h-1.5 rotate-45 bg-[#D4AF37]"></span>
                <span class="absolute -bottom-[3px] -left-[3px] w-1.5 h-1.5 rotate-45 bg-[#D4AF37]"></span>
                <span class="absolute -bottom-[3px] -right-[3px] w-1.5 h-1.5 rotate-45 bg-[#D4AF37]"></span>
                <span class="absolute top-1/2 -left-[3.5px] -translate-y-1/2 w-2 h-2 rotate-45 bg-[#141416] border border-[#D4AF37]"></span>
                <span class="absolute top-1/2 -right-[3.5px] -translate-y-1/2 w-2 h-2 rotate-45 bg-[#141416] border border-[#D4AF37]"></span>
            </div>
        @else
            <img
                src="{{ $asetPusaka['latarPusaka'] }}"
                alt="Sampul Jawa Pusaka"
                fetchpriority="high"
                decoding="sync"
                class="absolute inset-0 w-full h-full object-cover object-center grayscale animasi-nafas"
            >

            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0"
                style="background: linear-gradient(180deg, rgba(17,17,19,0.78) 0%, rgba(24,24,28,0.62) 40%, rgba(17,17,19,0.72) 72%, rgba(10,10,12,0.94) 100%);"
            ></div>

            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-3.5 rounded-t-[10rem] rounded-b-[1.5rem] border border-[#E8D08B]/45 z-10"
            ></div>
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-[18px] rounded-t-[9.6rem] rounded-b-[1.25rem] border border-[#D4AF37]/24 z-10"
            ></div>
        @endif

        @if (!$pakaiFotoSampul)
            <img
                src="{{ $asetPusaka['mawarSudut'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute top-0 left-0 w-24 sm:w-28 opacity-85 z-[13]"
            >
            <img
                src="{{ $asetPusaka['mawarSudut'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute top-0 right-0 w-24 sm:w-28 -scale-x-100 opacity-85 z-[13]"
            >
            <img
                src="{{ $asetPusaka['bungaBawah'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute bottom-0 inset-x-0 w-full opacity-82 z-[13]"
            >
        @endif

        <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden z-[13] {{ $pakaiFotoSampul ? 'opacity-55' : 'opacity-50' }}">
            @foreach ([
                ['bottom: 22%; left: 10%;', 'w-1 h-1', '0.4s'],
                ['bottom: 38%; right: 10%;', 'w-1.5 h-1.5', '1.6s'],
                ['bottom: 62%; left: 11%;', 'w-1 h-1', '2.5s'],
                ['top: 28%; right: 12%;', 'w-1 h-1', '1.1s'],
            ] as [$posisi, $ukuran, $jeda])
                <span
                    class="absolute rounded-full {{ $ukuran }} bg-[#F6E9BC]/88 shadow-[0_0_8px_rgba(212,175,55,0.82)] animasi-debu-emas"
                    style="{{ $posisi }} animation-delay: {{ $jeda }};"
                ></span>
            @endforeach
        </div>

        @if ($pakaiFotoSampul)
            {{-- Header Jawa Pusaka: Gunungan Emas, tajuk & nama mempelai --}}
            <header class="relative z-20 shrink-0 flex flex-col items-center px-7 {{ $tampilBarDemo ? 'pt-6 sm:pt-7' : 'pt-7 sm:pt-8' }} pb-1 text-center text-[#F5F3EC] pusaka-masuk-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#D4AF37]/80"></span>
                    <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#F6E9BC]/90"></span>
                    <img
                        src="{{ $asetPusaka['gunungan'] }}"
                        alt=""
                        aria-hidden="true"
                        decoding="async"
                        class="w-7 sm:w-8 opacity-95 drop-shadow-[0_4px_12px_rgba(0,0,0,0.85)] animasi-ayun-3d"
                    >
                    <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#F6E9BC]/90"></span>
                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#D4AF37]/80"></span>
                </div>

                <p class="mt-1.5 text-[8.5px] sm:text-[9px] font-semibold uppercase tracking-[0.38em] text-[#E8D08B]/92">
                    {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                </p>

                <h1 class="mt-0.5 flex flex-wrap items-baseline justify-center gap-x-2 text-[#FAF8F2] drop-shadow-[0_4px_18px_rgba(0,0,0,0.88)]">
                    <span class="font-kaligrafi font-normal text-[2.2rem] sm:text-[2.5rem] tracking-[0.01em] leading-[1.1]">
                        {{ $undangan->nama_panggilan_pria }}
                    </span>
                    <span class="font-serif italic font-semibold text-[1.75rem] sm:text-[2rem] text-[#D4AF37] leading-none">
                        &amp;
                    </span>
                    <span class="font-kaligrafi font-normal text-[2.2rem] sm:text-[2.5rem] tracking-[0.01em] leading-[1.1]">
                        {{ $undangan->nama_panggilan_wanita }}
                    </span>
                </h1>

                <p class="mt-1 inline-flex items-center gap-2 text-[8.5px] sm:text-[9px] font-medium uppercase tracking-[0.28em] text-[#E8D08B]/85">
                    <span class="w-1 h-1 rotate-45 bg-[#D4AF37]"></span>
                    <span>{{ $tanggalLengkap }}</span>
                    <span class="w-1 h-1 rotate-45 bg-[#D4AF37]"></span>
                </p>
            </header>

            {{-- Potret Mempelai dalam Bingkai Kapsul Emas Minimalis (selaras garis bingkai oval video Jawa Pusaka) --}}
            <div class="relative z-20 flex-1 min-h-0 w-full flex items-center justify-center px-6 pt-0 pb-6 [container-type:size] pusaka-masuk-2">
                <div
                    class="relative mx-auto flex items-center justify-center"
                    style="width: min(68cqw, 244px, calc(90cqh * 0.72)); aspect-ratio: 244 / 338;"
                >
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -inset-4 rounded-full pusaka-pendar-emas"
                        style="background: radial-gradient(ellipse at center, rgba(212,175,55,0.20) 0%, rgba(28,28,32,0.14) 52%, transparent 74%);"
                    ></div>

                    {{-- Garis luar tipis emas dengan 4 titik intan kardinal --}}
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -inset-[7px] rounded-full border border-[#D4AF37]/38"
                    >
                        <span class="absolute -top-[3px] left-1/2 -translate-x-1/2 w-1.5 h-1.5 rotate-45 bg-[#E8D08B]"></span>
                        <span class="absolute top-1/2 -left-[3px] -translate-y-1/2 w-1.5 h-1.5 rotate-45 bg-[#D4AF37]/80"></span>
                        <span class="absolute top-1/2 -right-[3px] -translate-y-1/2 w-1.5 h-1.5 rotate-45 bg-[#D4AF37]/80"></span>
                    </div>

                    {{-- Foto mempelai terbingkai kapsul garis emas tipis tajam --}}
                    <div class="relative w-full h-full rounded-full overflow-hidden border-[1.5px] border-[#D4AF37]/90 bg-[#141416] shadow-[0_22px_44px_rgba(0,0,0,0.82)]">
                        <img
                            src="{{ $urlFotoSampul }}"
                            alt="Foto Sampul {{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                            fetchpriority="high"
                            decoding="sync"
                            class="w-full h-full object-cover object-[50%_20%] animasi-nafas"
                        >
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-0 shadow-[inset_0_0_24px_rgba(10,10,12,0.45)]"
                        ></div>
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-[#111113]/72 via-[#111113]/18 to-transparent"
                        ></div>
                        <span
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-[5px] rounded-full border border-[#F6E9BC]/28"
                        ></span>
                    </div>

                    {{-- Medali monogram tipis di dasar kapsul --}}
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -bottom-2.5 left-1/2 -translate-x-1/2 z-30 flex items-center justify-center px-3 py-1 rounded-full bg-[#141416] border border-[#D4AF37]/85 ring-2 ring-[#111113] shadow-[0_6px_16px_rgba(0,0,0,0.85)]"
                    >
                        <span class="font-serif text-[10px] font-semibold tracking-[0.12em] text-[#F6E9BC] leading-none whitespace-nowrap">
                            {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#D4AF37] mx-[2px]">&amp;</span>{{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Blok Plakat Tamu Obsidian & Tombol Emas Pusaka --}}
            <div class="relative z-20 shrink-0 px-7 pt-0 pb-14 sm:pb-16 text-center text-[#F5F3EC]">
                <div class="pusaka-masuk-3 space-y-2.5">
                    <div class="relative mx-auto max-w-[274px] rounded-xl border border-[#D4AF37]/38 bg-[#0E0E10]/72 px-5 py-2 shadow-[0_10px_24px_-10px_rgba(0,0,0,0.8)]">
                        <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#D4AF37]/80"></span>
                        <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#D4AF37]/80"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#D4AF37]/80"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#D4AF37]/80"></span>
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[8px] font-medium uppercase tracking-[0.26em] text-[#E8D08B]/90">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="mt-0.5 font-serif text-[1.24rem] sm:text-[1.35rem] font-semibold text-[#FAF8F2] leading-snug drop-shadow-[0_2px_10px_rgba(0,0,0,0.82)]">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <div class="pt-0.5">
                        <button
                            type="button"
                            @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                            @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                            @click="bukaUndangan()"
                            class="pusaka-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#B8902C] via-[#F2DC96] to-[#C89F38] border border-[#FFF7DA]/75 ring-1 ring-[#D4AF37]/40 ring-offset-2 ring-offset-[#111113] px-8 py-2.5 text-[10.5px] sm:text-[11px] font-bold uppercase tracking-[0.22em] text-[#141416] shadow-[0_14px_30px_-8px_rgba(212,175,55,0.45)] hover:brightness-105 active:scale-[0.98] transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                        </button>
                    </div>

                    <p class="text-[8.5px] italic text-[#F5F3EC]/72 tracking-wide max-w-[235px] mx-auto leading-snug drop-shadow-[0_1px_6px_rgba(0,0,0,0.88)]">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @else
            <div class="relative z-20 flex-1 flex flex-col items-center justify-center px-8 pt-8 pb-28 text-center text-[#F5F3EC]">
                <div class="w-full max-w-[300px] space-y-5">
                    <div class="pusaka-masuk-1 space-y-1.5">
                        <img
                            src="{{ $asetPusaka['gunungan'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="w-12 sm:w-14 mx-auto opacity-95 drop-shadow-[0_4px_14px_rgba(0,0,0,0.82)] animasi-ayun-3d"
                        >
                        <p class="pt-1 font-serif italic font-medium text-[1.25rem] sm:text-[1.4rem] tracking-[0.06em] leading-none text-[#E8D08B] drop-shadow-[0_2px_10px_rgba(0,0,0,0.8)]">
                            {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                        </p>
                        <h1 class="font-serif text-[2.35rem] sm:text-[2.65rem] font-semibold tracking-[0.04em] leading-[1.06] text-[#FAF8F2] drop-shadow-[0_4px_16px_rgba(0,0,0,0.86)] pt-0.5">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="block font-kaligrafi font-normal text-2xl text-[#D4AF37] my-0.5">&amp;</span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h1>
                        <div aria-hidden="true" class="mx-auto my-2 h-px w-12 bg-gradient-to-r from-transparent via-[#E8D08B]/75 to-transparent"></div>
                        <p class="text-[10px] font-medium uppercase tracking-[0.26em] text-[#F6E9BC]/92 drop-shadow">
                            {{ $tanggalLengkap }}
                        </p>
                    </div>

                    <div class="pusaka-masuk-2 pt-1">
                        <div class="relative mx-auto max-w-[274px] rounded-xl border border-[#D4AF37]/38 bg-[#0E0E10]/72 px-5 py-2 shadow-[0_10px_24px_-10px_rgba(0,0,0,0.8)]">
                            <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#D4AF37]/80"></span>
                            <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#D4AF37]/80"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#D4AF37]/80"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#D4AF37]/80"></span>
                            <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                            <p class="text-[8px] font-medium uppercase tracking-[0.26em] text-[#E8D08B]/90">
                                {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                            </p>
                            <p class="mt-0.5 font-serif text-[1.24rem] sm:text-[1.35rem] font-semibold text-[#FAF8F2] leading-snug drop-shadow-[0_2px_10px_rgba(0,0,0,0.82)]">
                                {{ $namaTamu }}
                            </p>
                        </div>
                    </div>

                    <div class="pusaka-masuk-3 space-y-2.5 pt-1">
                        <div>
                            <button
                                type="button"
                                @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                                @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                                @click="bukaUndangan()"
                                class="pusaka-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#C89F38] via-[#F2DC96] to-[#C89F38] border border-[#FFF6D6]/65 px-8 py-2.5 text-[11px] sm:text-xs font-semibold uppercase tracking-[0.2em] text-[#141416] shadow-[0_14px_30px_-8px_rgba(0,0,0,0.8)] hover:brightness-105 active:scale-[0.98] transition cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                                <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                            </button>
                        </div>

                        <p class="text-[9.5px] italic text-[#F5F3EC]/78 max-w-[235px] mx-auto leading-relaxed drop-shadow">
                            {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

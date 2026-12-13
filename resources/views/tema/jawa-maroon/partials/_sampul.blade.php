<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
>
    <div class="relative w-full h-full flex flex-col justify-between overflow-hidden {{ $pakaiFotoSampul ? 'bg-gradient-to-b from-[#260710] via-[#3A0C19] to-[#1A040A]' : 'bg-[#22060D]' }}">
        @if ($pakaiFotoSampul)
            {{-- Siluet lembut pendopo & tenunan Batik Truntum Marun di tepian kanvas --}}
            <img
                src="{{ $asetMaroon['latarPendopo'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.11] mix-blend-luminosity"
            >
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 z-[2] opacity-[0.08]"
                style="background-image: url('{{ $asetMaroon['batikLatar'] }}'); background-size: 210px auto; background-repeat: repeat; -webkit-mask-image: radial-gradient(ellipse 62% 54% at 50% 47%, rgba(0,0,0,0.12) 0%, rgba(0,0,0,0.88) 76%, rgba(0,0,0,1) 100%); mask-image: radial-gradient(ellipse 62% 54% at 50% 47%, rgba(0,0,0,0.12) 0%, rgba(0,0,0,0.88) 76%, rgba(0,0,0,1) 100%);"
            ></div>

            {{-- Pendar cahaya emas hangat di balik bingkai cermin keraton --}}
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 z-[3] maroon-pendar-emas"
                style="background: radial-gradient(ellipse 74% 48% at 50% 48%, rgba(229,197,123,0.25) 0%, rgba(114,22,48,0.18) 46%, rgba(24,4,9,0.5) 100%);"
            ></div>

            {{-- Anggrek putih & daun marun emas halus di keempat sudut --}}
            <img
                src="{{ $asetMaroon['anggrekSudut'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute top-2 -left-1 w-22 sm:w-24 opacity-68 z-[6]"
            >
            <img
                src="{{ $asetMaroon['anggrekSudut'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute top-2 -right-1 w-22 sm:w-24 -scale-x-100 opacity-68 z-[6]"
            >
            <img
                src="{{ $asetMaroon['anggrekSudut'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute bottom-2 -left-1 w-22 sm:w-24 -scale-y-100 opacity-42 z-[6]"
            >
            <img
                src="{{ $asetMaroon['anggrekSudut'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute bottom-2 -right-1 w-22 sm:w-24 -scale-x-100 -scale-y-100 opacity-42 z-[6]"
            >
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 bottom-0 h-36 z-[6]"
                style="background: radial-gradient(ellipse 74% 88% at 50% 100%, rgba(24,4,9,0.9) 0%, rgba(34,6,13,0.46) 54%, transparent 100%);"
            ></div>

            {{-- Lis tipis Batik Truntum simetris di tepi atas & bawah --}}
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 top-0 h-2.5 opacity-68 z-[7] border-b border-[#E5C57B]/35"
                style="background-image: url('{{ $asetMaroon['truntumMaroon'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;"
            ></div>
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 bottom-0 h-2.5 opacity-68 z-[7] border-t border-[#E5C57B]/35"
                style="background-image: url('{{ $asetMaroon['truntumMaroon'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;"
            ></div>

            {{-- Bingkai luar bertakik simetris dengan wajik tengah di sisi kiri-kanan --}}
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-3 sm:inset-x-3.5 inset-y-4 sm:inset-y-4.5 z-[12]"
            >
                <div class="absolute inset-0 border border-[#E5C57B]/40"></div>
                <div class="absolute inset-[4px] border border-[#F6E6B8]/16"></div>
                <span class="absolute -top-[3px] -left-[3px] w-1.5 h-1.5 rotate-45 bg-[#E5C57B]"></span>
                <span class="absolute -top-[3px] -right-[3px] w-1.5 h-1.5 rotate-45 bg-[#E5C57B]"></span>
                <span class="absolute -bottom-[3px] -left-[3px] w-1.5 h-1.5 rotate-45 bg-[#E5C57B]"></span>
                <span class="absolute -bottom-[3px] -right-[3px] w-1.5 h-1.5 rotate-45 bg-[#E5C57B]"></span>
                <span class="absolute top-1/2 -left-[3.5px] -translate-y-1/2 w-2 h-2 rotate-45 bg-[#2A0712] border border-[#E5C57B]"></span>
                <span class="absolute top-1/2 -right-[3.5px] -translate-y-1/2 w-2 h-2 rotate-45 bg-[#2A0712] border border-[#E5C57B]"></span>
            </div>
        @else
            <img
                src="{{ $asetMaroon['latarPendopo'] }}"
                alt="Sampul Jawa Kusuma"
                fetchpriority="high"
                decoding="sync"
                class="absolute inset-0 w-full h-full object-cover object-center animasi-nafas"
            >

            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0"
                style="background: linear-gradient(180deg, rgba(56,12,24,0.74) 0%, rgba(74,17,32,0.56) 38%, rgba(56,12,24,0.68) 70%, rgba(30,6,12,0.92) 100%);"
            ></div>

            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-3.5 rounded-t-[10rem] rounded-b-[1.5rem] border border-[#F6E6B8]/40 z-10"
            ></div>
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-[18px] rounded-t-[9.6rem] rounded-b-[1.25rem] border border-[#E5C57B]/22 z-10"
            ></div>
        @endif

        @if (!$pakaiFotoSampul)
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

        <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden z-[13] {{ $pakaiFotoSampul ? 'opacity-55' : 'opacity-50' }}">
            @foreach ([
                ['bottom: 22%; left: 10%;', 'w-1 h-1', '0.4s'],
                ['bottom: 38%; right: 10%;', 'w-1.5 h-1.5', '1.6s'],
                ['bottom: 62%; left: 11%;', 'w-1 h-1', '2.5s'],
                ['top: 28%; right: 12%;', 'w-1 h-1', '1.1s'],
            ] as [$posisi, $ukuran, $jeda])
                <span
                    class="absolute rounded-full {{ $ukuran }} bg-[#F6E6B8]/88 shadow-[0_0_8px_rgba(229,197,123,0.78)] animasi-debu-emas"
                    style="{{ $posisi }} animation-delay: {{ $jeda }};"
                ></span>
            @endforeach
        </div>

        @if ($pakaiFotoSampul)
            {{-- Header Kusuma: Crest Gunungan Marun, tajuk & nama mempelai --}}
            <header class="relative z-20 shrink-0 flex flex-col items-center px-7 {{ $tampilBarDemo ? 'pt-6 sm:pt-7' : 'pt-7 sm:pt-8' }} pb-1 text-center text-[#FCF7F1] maroon-masuk-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#E5C57B]/78"></span>
                    <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#F6E6B8]/90"></span>
                    <img
                        src="{{ $asetMaroon['gunungan'] }}"
                        alt=""
                        aria-hidden="true"
                        decoding="async"
                        class="w-7 sm:w-8 opacity-95 drop-shadow-[0_4px_12px_rgba(24,4,9,0.78)] animasi-ayun-3d"
                    >
                    <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#F6E6B8]/90"></span>
                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#E5C57B]/78"></span>
                </div>

                <p class="mt-1.5 text-[8.5px] sm:text-[9px] font-semibold uppercase tracking-[0.38em] text-[#F2DA9B]/92">
                    {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                </p>

                <h1 class="mt-0.5 flex flex-wrap items-baseline justify-center gap-x-2 text-[#FFFBF6] drop-shadow-[0_4px_18px_rgba(24,4,9,0.82)]">
                    <span class="font-kaligrafi font-normal text-[2.2rem] sm:text-[2.5rem] tracking-[0.01em] leading-[1.1]">
                        {{ $undangan->nama_panggilan_pria }}
                    </span>
                    <span class="font-serif italic font-semibold text-[1.75rem] sm:text-[2rem] text-[#E5C57B] leading-none">
                        &amp;
                    </span>
                    <span class="font-kaligrafi font-normal text-[2.2rem] sm:text-[2.5rem] tracking-[0.01em] leading-[1.1]">
                        {{ $undangan->nama_panggilan_wanita }}
                    </span>
                </h1>

                <p class="mt-1 inline-flex items-center gap-2 text-[8.5px] sm:text-[9px] font-medium uppercase tracking-[0.28em] text-[#F6E6B8]/82">
                    <span class="w-1 h-1 rotate-45 bg-[#E5C57B]"></span>
                    <span>{{ $tanggalLengkap }}</span>
                    <span class="w-1 h-1 rotate-45 bg-[#E5C57B]"></span>
                </p>
            </header>

            {{-- Potret Mempelai di dalam Bingkai Cermin Keraton Sudut Cekung & Roset Truntum --}}
            <div class="relative z-20 flex-1 min-h-0 w-full flex items-center justify-center px-6 pt-0 pb-6 [container-type:size] maroon-masuk-2">
                <div
                    class="relative mx-auto flex items-center justify-center"
                    style="width: min(76cqw, 260px, calc(88cqh * 0.789)); aspect-ratio: 300 / 380;"
                >
                    {{-- Pendar hangat emas di belakang bingkai cermin --}}
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -inset-4 rounded-3xl maroon-pendar-emas"
                        style="background: radial-gradient(ellipse at center, rgba(237,209,138,0.34) 0%, rgba(120,24,52,0.18) 52%, transparent 74%);"
                    ></div>

                    {{-- Definisi clipPath Bingkai Cermin Keraton sudut cekung simetris --}}
                    <svg aria-hidden="true" width="0" height="0" class="absolute">
                        <defs>
                            <clipPath id="maroonCerminClip" clipPathUnits="objectBoundingBox">
                                <path d="M 0.1467 0.0579 L 0.8533 0.0579 C 0.8533 0.0957, 0.8921 0.1263, 0.94 0.1263 L 0.94 0.8737 C 0.8921 0.8737, 0.8533 0.9043, 0.8533 0.9421 L 0.1467 0.9421 C 0.1467 0.9043, 0.1079 0.8737, 0.06 0.8737 L 0.06 0.1263 C 0.1079 0.1263, 0.1467 0.0957, 0.1467 0.0579 Z" />
                            </clipPath>
                        </defs>
                    </svg>

                    {{-- Foto mempelai di dalam cermin sudut cekung --}}
                    <div
                        class="relative w-full h-full bg-[#22060D] drop-shadow-[0_22px_40px_rgba(24,4,9,0.88)]"
                        style="clip-path: url(#maroonCerminClip); -webkit-clip-path: url(#maroonCerminClip);"
                    >
                        <img
                            src="{{ $urlFotoSampul }}"
                            alt="Foto Sampul {{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                            fetchpriority="high"
                            decoding="sync"
                            class="w-full h-full object-cover object-[50%_40%] animasi-nafas"
                        >
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-0 shadow-[inset_0_0_24px_rgba(24,4,9,0.42)]"
                        ></div>
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-x-0 bottom-0 h-14 bg-gradient-to-t from-[#22060D]/70 via-[#22060D]/16 to-transparent"
                        ></div>
                    </div>

                    {{-- Bingkai vektor Cermin Keraton Prada Emas dengan 4 roset Truntum di tiap sudut cekung --}}
                    <svg
                        aria-hidden="true"
                        viewBox="0 0 300 380"
                        fill="none"
                        class="pointer-events-none absolute inset-0 z-10 w-full h-full drop-shadow-[0_6px_16px_rgba(24,4,9,0.65)]"
                    >
                        <defs>
                            <linearGradient id="maroonCerminPrada" x1="20" y1="14" x2="280" y2="366" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#FAF0C8" />
                                <stop offset="35%" stop-color="#E5C57B" />
                                <stop offset="68%" stop-color="#9A6D25" />
                                <stop offset="100%" stop-color="#F6E6B8" />
                            </linearGradient>
                        </defs>

                        {{-- Garis bingkai luar sejajar sudut cekung --}}
                        <path
                            d="M 38 13 L 262 13 C 262 29, 275 41, 291 41 L 291 339 C 275 339, 262 351, 262 367 L 38 367 C 38 351, 25 339, 9 339 L 9 41 C 25 41, 38 29, 38 13 Z"
                            stroke="url(#maroonCerminPrada)"
                            stroke-width="1.15"
                            stroke-opacity="0.62"
                        />

                        {{-- Bingkai utama cermin emas metalik --}}
                        <path
                            d="M 44 22 L 256 22 C 256 36.36, 267.64 48, 282 48 L 282 332 C 267.64 332, 256 343.64, 256 358 L 44 358 C 44 343.64, 32.36 332, 18 332 L 18 48 C 32.36 48, 44 36.36, 44 22 Z"
                            stroke="url(#maroonCerminPrada)"
                            stroke-width="3.6"
                        />
                        <path
                            d="M 47 26 L 253 26 C 253 39, 264 50, 278 50 L 278 330 C 264 330, 253 341, 253 354 L 47 354 C 47 341, 36 330, 22 330 L 22 50 C 36 50, 47 39, 47 26 Z"
                            stroke="#22060D"
                            stroke-width="1.1"
                            stroke-opacity="0.72"
                        />

                        {{-- Empat bunga roset Truntum di tiap relung sudut cekung --}}
                        @foreach ([
                            [22, 25],
                            [278, 25],
                            [22, 355],
                            [278, 355],
                        ] as [$cx, $cy])
                            <g transform="translate({{ $cx }}, {{ $cy }})">
                                <polygon points="0,-6.5 2.2,-2.2 6.5,0 2.2,2.2 0,6.5 -2.2,2.2 -6.5,0 -2.2,-2.2" fill="#E5C57B" fill-opacity="0.92" />
                                <circle cx="0" cy="0" r="1.7" fill="#2A0712" />
                            </g>
                        @endforeach

                        {{-- Finial bawah cermin --}}
                        <polygon points="150,361 155,367 150,373 145,367" fill="#2A0712" stroke="#F6E6B8" stroke-width="1.15" />
                    </svg>

                    {{-- Medali bulat monogram memahkotai puncak bingkai cermin --}}
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -top-2 left-1/2 -translate-x-1/2 z-30 flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-b from-[#551526] to-[#24060E] border-[1.5px] border-[#E5C57B] ring-2 ring-[#260710]/90 shadow-[0_8px_18px_rgba(24,4,9,0.85)]"
                    >
                        <span class="font-serif text-[10.5px] font-semibold tracking-[0.05em] text-[#F6E6B8] leading-none whitespace-nowrap">
                            {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#E5C57B] mx-[1px]">&amp;</span>{{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Blok Plakat Tamu Beludru & Tombol Prada Emas --}}
            <div class="relative z-20 shrink-0 px-7 pt-0 pb-14 sm:pb-16 text-center text-[#FCF7F1]">
                <div class="maroon-masuk-3 space-y-2.5">
                    <div class="relative mx-auto max-w-[274px] rounded-xl border border-[#E5C57B]/35 bg-[#1B040A]/62 px-5 py-2 shadow-[0_10px_24px_-10px_rgba(14,2,6,0.75)]">
                        <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E5C57B]/75"></span>
                        <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E5C57B]/75"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E5C57B]/75"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E5C57B]/75"></span>
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[8px] font-medium uppercase tracking-[0.26em] text-[#E5C57B]/88">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="mt-0.5 font-serif text-[1.24rem] sm:text-[1.35rem] font-semibold text-[#FFFDF9] leading-snug drop-shadow-[0_2px_10px_rgba(24,4,9,0.78)]">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <div class="pt-0.5">
                        <button
                            type="button"
                            @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                            @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                            @click="bukaUndangan()"
                            class="maroon-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#C09441] via-[#F0D692] to-[#C89D4A] border border-[#FFF6D8]/75 ring-1 ring-[#E5C57B]/38 ring-offset-2 ring-offset-[#1E050B] px-8 py-2.5 text-[10.5px] sm:text-[11px] font-bold uppercase tracking-[0.22em] text-[#2A0812] shadow-[0_14px_30px_-8px_rgba(229,197,123,0.48)] hover:brightness-105 active:scale-[0.98] transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                        </button>
                    </div>

                    <p class="text-[8.5px] italic text-[#FCF7F1]/74 tracking-wide max-w-[235px] mx-auto leading-snug drop-shadow-[0_1px_6px_rgba(24,4,9,0.85)]">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @else
            <div class="relative z-20 flex-1 flex flex-col items-center justify-center px-8 pt-8 pb-28 text-center text-[#FCF7F1]">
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

                    <div class="maroon-masuk-2 pt-1">
                        <div class="relative mx-auto max-w-[274px] rounded-xl border border-[#E5C57B]/35 bg-[#1B040A]/62 px-5 py-2 shadow-[0_10px_24px_-10px_rgba(14,2,6,0.75)]">
                            <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E5C57B]/75"></span>
                            <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E5C57B]/75"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E5C57B]/75"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E5C57B]/75"></span>
                            <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                            <p class="text-[8px] font-medium uppercase tracking-[0.26em] text-[#E5C57B]/88">
                                {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                            </p>
                            <p class="mt-0.5 font-serif text-[1.24rem] sm:text-[1.35rem] font-semibold text-[#FFFDF9] leading-snug drop-shadow-[0_2px_10px_rgba(24,4,9,0.78)]">
                                {{ $namaTamu }}
                            </p>
                        </div>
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

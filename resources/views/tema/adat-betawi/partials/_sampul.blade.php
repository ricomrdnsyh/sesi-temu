@php
    $polaPucukRebungBetawi = rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="84" height="84" viewBox="0 0 84 84" fill="none"><path d="M42 6 L66 42 L42 78 L18 42 Z" stroke="#F5D984" stroke-width="0.8" stroke-opacity="0.48"/><path d="M21 38 L42 10 L63 38 Z" stroke="#DAA638" stroke-width="0.9" stroke-opacity="0.65"/><path d="M28 36 L42 17 L56 36 Z" stroke="#F5D984" stroke-width="0.65" stroke-opacity="0.45"/><path d="M21 46 L42 74 L63 46 Z" stroke="#DAA638" stroke-width="0.9" stroke-opacity="0.65"/><path d="M28 48 L42 67 L56 48 Z" stroke="#F5D984" stroke-width="0.65" stroke-opacity="0.45"/><circle cx="42" cy="42" r="2.2" fill="#F5D984" fill-opacity="0.55"/><circle cx="0" cy="42" r="1.4" fill="#DAA638" fill-opacity="0.45"/><circle cx="84" cy="42" r="1.4" fill="#DAA638" fill-opacity="0.45"/></svg>');
    $lisPucukRebungBawah = rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="28" height="12" viewBox="0 0 28 12" fill="none"><path d="M0 12 L14 2 L28 12" stroke="#F5D984" stroke-width="1" stroke-opacity="0.72" fill="#DAA638" fill-opacity="0.16"/><circle cx="14" cy="7.5" r="1.3" fill="#F5D984" fill-opacity="0.85"/></svg>');
@endphp

<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
>
    <div class="relative w-full h-full flex flex-col justify-between overflow-hidden {{ $pakaiFotoSampul ? 'bg-gradient-to-b from-[#4C1C0A] via-[#64250E] to-[#301005]' : 'bg-[#6E2C12]' }}">
        @if ($pakaiFotoSampul)
            {{-- Siluet lembut Rumah Kebaya & tenunan Pucuk Rebung emas di tepian kanvas terakota --}}
            <img
                src="{{ $asetBetawi['latarRumah'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.11] mix-blend-luminosity"
            >
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 z-[2] opacity-[0.24]"
                style="background-image: url(&quot;data:image/svg+xml,{{ $polaPucukRebungBetawi }}&quot;); background-size: 84px 84px; background-repeat: repeat; -webkit-mask-image: radial-gradient(ellipse 62% 54% at 50% 48%, rgba(0,0,0,0.12) 0%, rgba(0,0,0,0.88) 76%, rgba(0,0,0,1) 100%); mask-image: radial-gradient(ellipse 62% 54% at 50% 48%, rgba(0,0,0,0.12) 0%, rgba(0,0,0,0.88) 76%, rgba(0,0,0,1) 100%);"
            ></div>

            {{-- Pendar cahaya emas hangat di belakang jendela oktagon Betawi --}}
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 z-[3] betawi-pendar-emas"
                style="background: radial-gradient(ellipse 74% 48% at 50% 48%, rgba(245,217,132,0.28) 0%, rgba(196,130,36,0.12) 45%, rgba(44,15,5,0.48) 100%);"
            ></div>

            {{-- Ornamen sudut Kembang Kelapa lembut di sudut kiri & kanan bawah --}}
            <img
                src="{{ $asetBetawi['ornamenSudut'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute bottom-3 left-3 w-20 sm:w-22 -scale-y-100 opacity-58 z-[6]"
            >
            <img
                src="{{ $asetBetawi['ornamenSudut'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute bottom-3 right-3 w-20 sm:w-22 -scale-x-100 -scale-y-100 opacity-58 z-[6]"
            >
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 bottom-0 h-32 z-[6]"
                style="background: radial-gradient(ellipse 72% 88% at 50% 100%, rgba(44,15,5,0.86) 0%, rgba(56,19,6,0.42) 54%, transparent 100%);"
            ></div>

            {{-- Lis segitiga Pucuk Rebung emas di tepi paling bawah --}}
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 bottom-0 h-3 z-[7] opacity-80"
                style="background-image: url(&quot;data:image/svg+xml,{{ $lisPucukRebungBawah }}&quot;); background-repeat: repeat-x; background-position: bottom center; background-size: 28px 12px;"
            ></div>
        @else
            <img
                src="{{ $asetBetawi['latarRumah'] }}"
                alt="Sampul Betawi Kembang"
                fetchpriority="high"
                decoding="sync"
                class="absolute inset-0 w-full h-full object-cover object-center animasi-nafas"
            >

            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0"
                style="background: linear-gradient(180deg, rgba(110,44,18,0.78) 0%, rgba(143,59,25,0.62) 42%, rgba(110,44,18,0.78) 76%, rgba(69,24,8,0.95) 100%);"
            ></div>
        @endif

        {{-- Lis Ukiran Gigi Balang Emas-Terakota khas Rumah Kebaya di tepi atas sampul --}}
        <img
            src="{{ $asetBetawi['gigiBalang'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-0 inset-x-0 w-full h-8 sm:h-9 object-cover object-top opacity-95 z-[14] drop-shadow-[0_4px_10px_rgba(44,15,5,0.55)]"
        >

        {{-- Bingkai luar tegas bersudut bevel khas arsitektur Rumah Kebaya tepat di bawah Gigi Balang --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-x-3 sm:inset-x-3.5 top-10 sm:top-11 bottom-3.5 sm:bottom-4 z-[12]"
        >
            <div class="absolute inset-0 border border-[#F5D984]/46" style="clip-path: polygon(14px 0, calc(100% - 14px) 0, 100% 14px, 100% calc(100% - 14px), calc(100% - 14px) 100%, 14px 100%, 0 calc(100% - 14px), 0 14px);"></div>
            <div class="absolute inset-[5px] border border-[#F5D984]/20"></div>
            <span class="absolute top-1 left-1 w-2 h-2 rotate-45 bg-[#C94558] border border-[#F5D984]"></span>
            <span class="absolute top-1 right-1 w-2 h-2 rotate-45 bg-[#2C7A4F] border border-[#F5D984]"></span>
            <span class="absolute bottom-1 left-1 w-2 h-2 rotate-45 bg-[#2C7A4F] border border-[#F5D984]"></span>
            <span class="absolute bottom-1 right-1 w-2 h-2 rotate-45 bg-[#C94558] border border-[#F5D984]"></span>
        </div>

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

        <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden z-[13] {{ $pakaiFotoSampul ? 'opacity-55' : 'opacity-60' }}">
            @foreach ([
                ['bottom: 22%; left: 10%;', 'w-1 h-1', '0.4s'],
                ['bottom: 38%; right: 10%;', 'w-1.5 h-1.5', '1.6s'],
                ['bottom: 60%; left: 11%;', 'w-1 h-1', '2.4s'],
                ['top: 30%; right: 12%;', 'w-1 h-1', '0.9s'],
            ] as [$posisi, $ukuran, $jeda])
                <span
                    class="absolute rounded-full {{ $ukuran }} bg-[#F5D984]/90 shadow-[0_0_8px_rgba(218,166,56,0.85)] animasi-debu-emas"
                    style="{{ $posisi }} animation-delay: {{ $jeda }};"
                ></span>
            @endforeach
        </div>

        @if ($pakaiFotoSampul)
            {{-- Header Betawi: Crest Kembang Kelapa, tajuk & nama mempelai --}}
            <header class="relative z-20 shrink-0 flex flex-col items-center px-7 {{ $tampilBarDemo ? 'pt-11 sm:pt-12' : 'pt-12 sm:pt-13' }} pb-1 text-center text-[#FCF8EE] betawi-masuk-1">
                <img
                    src="{{ $asetBetawi['kembangKelapa'] }}"
                    alt=""
                    aria-hidden="true"
                    decoding="async"
                    class="w-20 sm:w-22 mx-auto opacity-95 drop-shadow-[0_4px_12px_rgba(44,15,5,0.72)]"
                >

                <p class="mt-0.5 text-[8px] sm:text-[8.5px] font-bold uppercase tracking-[0.34em] text-[#F5D984]/94">
                    {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                </p>

                <h1 class="mt-0.5 flex flex-wrap items-baseline justify-center gap-x-2 text-[#FFFBF4] drop-shadow-[0_4px_18px_rgba(44,15,5,0.82)]">
                    <span class="font-kaligrafi font-normal text-[2.2rem] sm:text-[2.5rem] tracking-[0.01em] leading-[1.1]">
                        {{ $undangan->nama_panggilan_pria }}
                    </span>
                    <span
                        class="italic font-normal text-[1.7rem] sm:text-[1.95rem] text-[#F5D984] leading-none px-0.5"
                        style="font-family: 'Marcellus', Georgia, serif;"
                    >
                        &amp;
                    </span>
                    <span class="font-kaligrafi font-normal text-[2.2rem] sm:text-[2.5rem] tracking-[0.01em] leading-[1.1]">
                        {{ $undangan->nama_panggilan_wanita }}
                    </span>
                </h1>

                <p class="mt-1 inline-flex items-center gap-2 text-[8.5px] sm:text-[9px] font-medium uppercase tracking-[0.28em] text-[#F5D984]/86">
                    <span class="w-1 h-1 rotate-45 bg-[#F5D984]"></span>
                    <span>{{ $tanggalLengkap }}</span>
                    <span class="w-1 h-1 rotate-45 bg-[#F5D984]"></span>
                </p>
            </header>

            {{-- Potret Mempelai di dalam Jendela Oktagon Bevel Rumah Kebaya --}}
            <div class="relative z-20 flex-1 min-h-0 w-full flex items-center justify-center px-6 pt-0 pb-6 [container-type:size] betawi-masuk-2">
                <div
                    class="relative mx-auto flex items-center justify-center"
                    style="width: min(76cqw, 260px, calc(88cqh * 0.789)); aspect-ratio: 300 / 380;"
                >
                    {{-- Pendar hangat emas di belakang bingkai oktagon --}}
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -inset-4 rounded-3xl betawi-pendar-emas"
                        style="background: radial-gradient(ellipse at center, rgba(245,217,132,0.38) 0%, rgba(218,166,56,0.14) 52%, transparent 74%);"
                    ></div>

                    {{-- Definisi clipPath Oktagon Bevel Betawi --}}
                    <svg aria-hidden="true" width="0" height="0" class="absolute">
                        <defs>
                            <clipPath id="betawiOktagonClip" clipPathUnits="objectBoundingBox">
                                <path d="M 0.1867 0.0579 L 0.8133 0.0579 L 0.94 0.1579 L 0.94 0.8421 L 0.8133 0.9421 L 0.1867 0.9421 L 0.06 0.8421 L 0.06 0.1579 Z" />
                            </clipPath>
                        </defs>
                    </svg>

                    {{-- Foto mempelai di dalam bingkai oktagon 8 sisi --}}
                    <div
                        class="relative w-full h-full bg-[#3B1508] drop-shadow-[0_22px_40px_rgba(44,15,5,0.88)]"
                        style="clip-path: url(#betawiOktagonClip); -webkit-clip-path: url(#betawiOktagonClip);"
                    >
                        <img
                            src="{{ $urlFotoSampul }}"
                            alt="Foto Sampul {{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                            fetchpriority="high"
                            decoding="sync"
                            class="w-full h-full object-cover object-[50%_30%] animasi-nafas"
                        >
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-0 shadow-[inset_0_0_24px_rgba(44,15,5,0.36)]"
                        ></div>
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-x-0 bottom-0 h-14 bg-gradient-to-t from-[#3B1508]/74 via-[#3B1508]/20 to-transparent"
                        ></div>
                    </div>

                    {{-- Bingkai vektor Oktagon Emas Betawi + permata warna merah-hijau Gigi Balang di 4 sudut bevel --}}
                    <svg
                        aria-hidden="true"
                        viewBox="0 0 300 380"
                        fill="none"
                        class="pointer-events-none absolute inset-0 z-10 w-full h-full drop-shadow-[0_6px_16px_rgba(44,15,5,0.65)]"
                    >
                        <defs>
                            <linearGradient id="betawiOktagonPrada" x1="20" y1="14" x2="280" y2="366" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#FFF2C2" />
                                <stop offset="35%" stop-color="#DAA638" />
                                <stop offset="68%" stop-color="#9E6814" />
                                <stop offset="100%" stop-color="#F5D984" />
                            </linearGradient>
                        </defs>

                        {{-- Garis luar sejajar oktagon --}}
                        <path
                            d="M 52 13 L 248 13 L 291 56 L 291 324 L 248 367 L 52 367 L 9 324 L 9 56 Z"
                            stroke="url(#betawiOktagonPrada)"
                            stroke-width="1.2"
                            stroke-opacity="0.65"
                        />

                        {{-- Bingkai utama oktagon emas metalik --}}
                        <path
                            d="M 56 22 L 244 22 L 282 60 L 282 320 L 244 358 L 56 358 L 18 320 L 18 60 Z"
                            stroke="url(#betawiOktagonPrada)"
                            stroke-width="3.6"
                        />
                        <path
                            d="M 58.5 26 L 241.5 26 L 278 62.5 L 278 317.5 L 241.5 354 L 58.5 354 L 22 317.5 L 22 62.5 Z"
                            stroke="#3B1508"
                            stroke-width="1.1"
                            stroke-opacity="0.72"
                        />

                        {{-- Mahkota belah ketupat merah-emas di puncak bingkai --}}
                        <polygon points="150,5 156,13 150,21 144,13" fill="#C94558" stroke="#FFF2C2" stroke-width="1.2" />
                        <circle cx="150" cy="13" r="1.7" fill="#FFF2C2" />

                        {{-- Empat permata bevel (merah & hijau khas Gigi Balang Betawi) --}}
                        <polygon points="30.5,29 36,34.5 30.5,40 25,34.5" fill="#2C7A4F" stroke="#F5D984" stroke-width="1.15" />
                        <polygon points="269.5,29 275,34.5 269.5,40 264,34.5" fill="#C94558" stroke="#F5D984" stroke-width="1.15" />
                        <polygon points="30.5,340 36,345.5 30.5,351 25,345.5" fill="#C94558" stroke="#F5D984" stroke-width="1.15" />
                        <polygon points="269.5,340 275,345.5 269.5,351 264,345.5" fill="#2C7A4F" stroke="#F5D984" stroke-width="1.15" />
                    </svg>

                    {{-- Segel Belah Ketupat (Diamond) monogram inisial mempelai di dasar oktagon --}}
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -bottom-2.5 left-1/2 -translate-x-1/2 z-30 flex items-center justify-center w-9 h-9 rotate-45 rounded-[4px] bg-gradient-to-br from-[#8E2B22] via-[#6E2C12] to-[#3B1407] border-[1.5px] border-[#F5D984] ring-2 ring-[#3B1407]/90 shadow-[0_8px_18px_rgba(44,15,5,0.85)]"
                    >
                        <span
                            class="-rotate-45 text-[10px] font-normal tracking-[0.04em] text-[#FFF2C2] leading-none whitespace-nowrap"
                            style="font-family: 'Marcellus', Georgia, serif;"
                        >{{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#F5D984] mx-[1px]">&amp;</span>{{ $undangan->inisialWanita() }}</span>
                    </div>
                </div>
            </div>

            {{-- Blok Plakat Tamu & Tombol Emas Betawi --}}
            <div class="relative z-20 shrink-0 px-7 pt-0 pb-14 sm:pb-16 text-center text-[#FCF8EE]">
                <div class="betawi-masuk-3 space-y-2.5">
                    <div class="relative mx-auto max-w-[274px] rounded-xl border border-[#F5D984]/38 bg-[#2E0F05]/62 px-5 py-2 shadow-[0_10px_24px_-10px_rgba(32,10,3,0.75)]">
                        <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#F5D984]/80"></span>
                        <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#F5D984]/80"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#F5D984]/80"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#F5D984]/80"></span>
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[8px] font-medium uppercase tracking-[0.26em] text-[#F5D984]/90">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p
                            class="mt-0.5 text-[1.22rem] sm:text-[1.32rem] font-normal tracking-[0.02em] text-[#FFFDF8] leading-snug drop-shadow-[0_2px_10px_rgba(44,15,5,0.75)]"
                            style="font-family: 'Marcellus', Georgia, serif;"
                        >
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <div class="pt-0.5">
                        <button
                            type="button"
                            @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                            @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                            @click="bukaUndangan()"
                            class="betawi-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#C88E26] via-[#F5D984] to-[#C88E26] border border-[#FFF8DC]/78 ring-1 ring-[#F5D984]/40 ring-offset-2 ring-offset-[#341206] px-8 py-2.5 text-[10.5px] sm:text-[11px] font-bold uppercase tracking-[0.22em] text-[#4E1C0A] shadow-[0_14px_30px_-8px_rgba(218,166,56,0.52)] hover:brightness-105 active:scale-[0.98] transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                        </button>
                    </div>

                    <p class="text-[8.5px] italic text-[#FCF8EE]/76 tracking-wide max-w-[235px] mx-auto leading-snug pt-0.5 drop-shadow-[0_1px_6px_rgba(44,15,5,0.85)]">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @else
            <div class="relative z-20 flex-1 flex flex-col items-center justify-center px-8 pt-10 pb-24 text-center text-[#FCF8EE]">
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
                            {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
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

                    <div class="betawi-masuk-2 pt-1">
                        <div class="relative mx-auto max-w-[274px] rounded-xl border border-[#F5D984]/38 bg-[#2E0F05]/62 px-5 py-2 shadow-[0_10px_24px_-10px_rgba(32,10,3,0.75)]">
                            <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#F5D984]/80"></span>
                            <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#F5D984]/80"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#F5D984]/80"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#F5D984]/80"></span>
                            <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                            <p class="text-[8px] font-medium uppercase tracking-[0.26em] text-[#F5D984]/90">
                                {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                            </p>
                            <p
                                class="mt-0.5 text-[1.22rem] sm:text-[1.32rem] font-normal tracking-[0.02em] text-[#FFFDF8] leading-snug drop-shadow-[0_2px_10px_rgba(44,15,5,0.75)]"
                                style="font-family: 'Marcellus', Georgia, serif;"
                            >
                                {{ $namaTamu }}
                            </p>
                        </div>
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

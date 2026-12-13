@php
    $polaKawungEmerald = rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 80 80" fill="none"><g stroke="#D4B46A" stroke-width="0.85" stroke-opacity="0.62"><ellipse cx="40" cy="22" rx="10" ry="18"/><ellipse cx="40" cy="58" rx="10" ry="18"/><ellipse cx="22" cy="40" rx="18" ry="10"/><ellipse cx="58" cy="40" rx="18" ry="10"/></g><g fill="#F2E2B2" fill-opacity="0.65"><circle cx="40" cy="22" r="1.4"/><circle cx="40" cy="58" r="1.4"/><circle cx="22" cy="40" r="1.4"/><circle cx="58" cy="40" r="1.4"/><polygon points="40,36 44,40 40,44 36,40"/><polygon points="0,0 4,0 0,4"/><polygon points="80,0 76,0 80,4"/><polygon points="0,80 4,80 0,76"/><polygon points="80,80 76,80 80,76"/></g></svg>');
@endphp

<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
>
    <div class="relative w-full h-full flex flex-col justify-between overflow-hidden {{ $pakaiFotoSampul ? 'bg-gradient-to-b from-[#061C16] via-[#0B2B21] to-[#041410]' : 'bg-[#071D17]' }}">
        @if ($pakaiFotoSampul)
            {{-- Siluet lembut gerbang keraton & tenunan Batik Kawung Zamrud mulus --}}
            <img
                src="{{ $asetEmerald['latarGerbang'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.11] mix-blend-luminosity"
            >
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 z-[2] opacity-[0.22]"
                style="background-image: url(&quot;data:image/svg+xml,{{ $polaKawungEmerald }}&quot;); background-size: 76px 76px; background-repeat: repeat; -webkit-mask-image: radial-gradient(ellipse 64% 56% at 50% 42%, rgba(0,0,0,0.12) 0%, rgba(0,0,0,0.88) 76%, rgba(0,0,0,1) 100%); mask-image: radial-gradient(ellipse 64% 56% at 50% 42%, rgba(0,0,0,0.12) 0%, rgba(0,0,0,0.88) 76%, rgba(0,0,0,1) 100%);"
            ></div>

            {{-- Pendar cahaya keemasan hangat di balik kubah lancip Gunungan --}}
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 z-[3] emerald-pendar-emas"
                style="background: radial-gradient(ellipse 74% 46% at 50% 38%, rgba(212,180,106,0.26) 0%, rgba(16,82,62,0.16) 46%, rgba(4,20,16,0.52) 100%);"
            ></div>

            {{-- Ranting anggrek putih & daun emas di kedua sudut atas --}}
            <img
                src="{{ $asetEmerald['anggrekSudut'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute -top-1 -left-1 w-24 sm:w-28 opacity-78 z-[6]"
            >
            <img
                src="{{ $asetEmerald['anggrekSudut'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute -top-1 -right-1 w-24 sm:w-28 -scale-x-100 opacity-78 z-[6]"
            >

            {{-- Rangkaian bunga anggrek putih & pakis zamrud membingkai sudut bawah sampul --}}
            <img
                src="{{ $asetEmerald['bungaDepan'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute -bottom-3 inset-x-0 w-full opacity-[0.34] z-[6]"
                style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.68) 48%, rgba(0,0,0,0.95) 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.68) 48%, rgba(0,0,0,0.95) 100%);"
            >
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 bottom-0 h-40 z-[6]"
                style="background: radial-gradient(ellipse 78% 88% at 50% 100%, rgba(4,18,14,0.92) 0%, rgba(6,24,18,0.52) 56%, transparent 100%);"
            ></div>

            {{-- Lis tipis Batik Kawung Zamrud di tepi bawah --}}
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 bottom-0 h-2.5 opacity-65 z-[7] border-t border-[#D4B46A]/35"
                style="background-image: url('{{ $asetEmerald['kawungEmerald'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;"
            ></div>

            {{-- Bingkai luar Gerbang Kubah Pandawa (lengkung tinggi + dasar tegas) --}}
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-3 sm:inset-3.5 rounded-t-[10.5rem] rounded-b-[1.35rem] border border-[#D4B46A]/45 z-[12]"
            >
                <div class="absolute inset-[5px] rounded-t-[10.1rem] rounded-b-[1.05rem] border border-[#F2E2B2]/18"></div>
                <span class="absolute -top-[3.5px] left-1/2 -translate-x-1/2 w-2 h-2 rotate-45 bg-[#061C16] border border-[#F2E2B2]"></span>
            </div>
        @else
            <img
                src="{{ $asetEmerald['latarLembah'] }}"
                alt="Sampul Jawa Pandawa"
                fetchpriority="high"
                decoding="sync"
                class="absolute inset-0 w-full h-full object-cover object-center animasi-nafas"
            >

            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0"
                style="background: linear-gradient(180deg, rgba(7,26,20,0.72) 0%, rgba(12,43,34,0.52) 42%, rgba(9,32,25,0.68) 72%, rgba(5,18,14,0.92) 100%);"
            ></div>

            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-3.5 rounded-t-[10rem] rounded-b-[1.6rem] border border-[#F2E2B2]/40 z-10"
            ></div>
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-[18px] rounded-t-[9.6rem] rounded-b-[1.3rem] border border-[#D4B46A]/22 z-10"
            ></div>
        @endif

        @if (!$pakaiFotoSampul)
            <img
                src="{{ $asetEmerald['anggrekSudut'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute top-0 left-0 w-24 sm:w-28 opacity-85 z-[13]"
            >
            <img
                src="{{ $asetEmerald['anggrekSudut'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute top-0 right-0 w-24 sm:w-28 -scale-x-100 opacity-85 z-[13]"
            >
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 z-[10]"
                style="background: radial-gradient(ellipse 76% 52% at 50% 45%, rgba(6,22,17,0.38) 0%, transparent 100%);"
            ></div>
            <img
                src="{{ $asetEmerald['bungaDepan'] }}"
                alt=""
                aria-hidden="true"
                decoding="async"
                class="pointer-events-none absolute -bottom-1 inset-x-0 w-full opacity-95 z-[13]"
            >
        @endif

        <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden z-[13] {{ $pakaiFotoSampul ? 'opacity-55' : 'opacity-60' }}">
            @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'wayang-flora', 'konteks' => 'sampul'])

            @foreach ([
                ['bottom: 22%; left: 10%;', 'w-1 h-1', '0.4s'],
                ['bottom: 38%; right: 10%;', 'w-1.5 h-1.5', '1.6s'],
                ['bottom: 62%; left: 11%;', 'w-1 h-1', '2.5s'],
                ['top: 28%; right: 12%;', 'w-1 h-1', '1.1s'],
            ] as [$posisi, $ukuran, $jeda])
                <span
                    class="absolute rounded-full {{ $ukuran }} bg-[#F2E2B2]/90 shadow-[0_0_8px_rgba(212,180,106,0.85)] animasi-debu-emas"
                    style="{{ $posisi }} animation-delay: {{ $jeda }};"
                ></span>
            @endforeach
        </div>

        @if ($pakaiFotoSampul)
            {{-- Header Pandawa: Gunungan Emas, tajuk & nama mempelai di atas kubah lancip --}}
            <header class="relative z-20 shrink-0 flex flex-col items-center px-8 {{ $tampilBarDemo ? 'pt-6 sm:pt-7' : 'pt-7 sm:pt-8' }} pb-1 text-center text-[#FAF6EC] emerald-masuk-1">
                <img
                    src="{{ $asetEmerald['gununganEmas'] }}"
                    alt=""
                    aria-hidden="true"
                    decoding="async"
                    class="w-7 sm:w-8 opacity-95 drop-shadow-[0_4px_12px_rgba(4,16,12,0.78)] emerald-ayun-halus"
                >

                <p class="mt-1.5 text-[8.5px] sm:text-[9px] font-semibold uppercase tracking-[0.38em] text-[#F2E2B2]/92">
                    {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                </p>

                <h1 class="mt-0.5 flex flex-wrap items-baseline justify-center gap-x-2 text-[#FFFDF7] drop-shadow-[0_4px_18px_rgba(4,16,12,0.82)]">
                    <span class="font-kaligrafi font-normal text-[2.2rem] sm:text-[2.5rem] tracking-[0.01em] leading-[1.1]">
                        {{ $undangan->nama_panggilan_pria }}
                    </span>
                    <span class="font-serif italic font-semibold text-[1.75rem] sm:text-[2rem] text-[#E5C987] leading-none">
                        &amp;
                    </span>
                    <span class="font-kaligrafi font-normal text-[2.2rem] sm:text-[2.5rem] tracking-[0.01em] leading-[1.1]">
                        {{ $undangan->nama_panggilan_wanita }}
                    </span>
                </h1>

                <p class="mt-1 inline-flex items-center gap-2 text-[8.5px] sm:text-[9px] font-medium uppercase tracking-[0.28em] text-[#F2E2B2]/82">
                    <span class="w-1 h-1 rotate-45 bg-[#D4B46A]"></span>
                    <span>{{ $tanggalLengkap }}</span>
                    <span class="w-1 h-1 rotate-45 bg-[#D4B46A]"></span>
                </p>
            </header>

            {{-- Potret Mempelai di dalam Bingkai Kubah Lancip Gunungan (Ogival Arch) --}}
            <div class="relative z-20 flex-1 min-h-0 w-full flex items-center justify-center px-6 pt-0 pb-6 [container-type:size] emerald-masuk-2">
                <div
                    class="relative mx-auto flex items-center justify-center"
                    style="width: min(76cqw, 260px, calc(88cqh * 0.789)); aspect-ratio: 300 / 380;"
                >
                    {{-- Pendar hangat emas di belakang kubah lancip --}}
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -inset-4 rounded-[50%] emerald-pendar-emas"
                        style="background: radial-gradient(ellipse at center, rgba(229,201,135,0.36) 0%, rgba(16,90,68,0.16) 52%, transparent 74%);"
                    ></div>

                    {{-- Definisi clipPath Kubah Lancip Gunungan --}}
                    <svg aria-hidden="true" width="0" height="0" class="absolute">
                        <defs>
                            <clipPath id="emeraldOgivalClip" clipPathUnits="objectBoundingBox">
                                <path d="M 0.5 0.0632 C 0.66 0.1526, 0.9467 0.2474, 0.9467 0.4211 L 0.9467 0.9053 Q 0.9467 0.9579, 0.88 0.9579 L 0.12 0.9579 Q 0.0533 0.9579, 0.0533 0.9053 L 0.0533 0.4211 C 0.0533 0.2474, 0.34 0.1526, 0.5 0.0632 Z" />
                            </clipPath>
                        </defs>
                    </svg>

                    {{-- Foto mempelai terpotong rapi mengikuti kubah lancip --}}
                    <div
                        class="relative w-full h-full bg-[#061A14] drop-shadow-[0_22px_40px_rgba(4,16,12,0.88)]"
                        style="clip-path: url(#emeraldOgivalClip); -webkit-clip-path: url(#emeraldOgivalClip);"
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
                            class="pointer-events-none absolute inset-0 shadow-[inset_0_0_26px_rgba(4,16,12,0.42)]"
                        ></div>
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-[#061A14]/78 via-[#061A14]/22 to-transparent"
                        ></div>
                    </div>

                    {{-- Bingkai vektor ganda Kubah Lancip Prada Emas + finial teratai di puncak --}}
                    <svg
                        aria-hidden="true"
                        viewBox="0 0 300 380"
                        fill="none"
                        class="pointer-events-none absolute inset-0 z-10 w-full h-full drop-shadow-[0_6px_16px_rgba(4,16,12,0.65)]"
                    >
                        <defs>
                            <linearGradient id="emeraldOgivalPrada" x1="30" y1="12" x2="270" y2="372" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#FAF0C8" />
                                <stop offset="35%" stop-color="#D4B46A" />
                                <stop offset="68%" stop-color="#9A742B" />
                                <stop offset="100%" stop-color="#F2E2B2" />
                            </linearGradient>
                        </defs>

                        {{-- Garis luar sejajar tipis --}}
                        <path
                            d="M 150 11 C 204 49, 294 88, 294 160 L 294 348 Q 294 374, 268 374 L 32 374 Q 6 374, 6 348 L 6 160 C 6 88, 96 49, 150 11 Z"
                            stroke="url(#emeraldOgivalPrada)"
                            stroke-width="1.15"
                            stroke-opacity="0.62"
                        />

                        {{-- Bingkai utama kubah lancip emas metalik --}}
                        <path
                            d="M 150 24 C 198 58, 284 94, 284 160 L 284 344 Q 284 364, 264 364 L 36 364 Q 16 364, 16 344 L 16 160 C 16 94, 102 58, 150 24 Z"
                            stroke="url(#emeraldOgivalPrada)"
                            stroke-width="3.6"
                        />
                        <path
                            d="M 150 28 C 196 61, 280 96, 280 160 L 280 343 Q 280 360, 263 360 L 37 360 Q 20 360, 20 343 L 20 160 C 20 96, 104 61, 150 28 Z"
                            stroke="#061A14"
                            stroke-width="1.1"
                            stroke-opacity="0.7"
                        />

                        {{-- Permata wajik puncak & bahu kubah --}}
                        <polygon points="150,4 155.5,11 150,18 144.5,11" fill="#071D17" stroke="#FAF0C8" stroke-width="1.2" />
                        <circle cx="150" cy="11" r="1.5" fill="#FAF0C8" />
                        <polygon points="6,155 10.5,160 6,165 1.5,160" fill="#071D17" stroke="#F2E2B2" stroke-width="1.1" />
                        <polygon points="294,155 298.5,160 294,165 289.5,160" fill="#071D17" stroke="#F2E2B2" stroke-width="1.1" />
                    </svg>

                    {{-- Segel Wajik (Diamond Crest) inisial mempelai di dasar kubah --}}
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -bottom-2.5 left-1/2 -translate-x-1/2 z-30 flex items-center justify-center w-9 h-9 rotate-45 rounded-[4px] bg-gradient-to-br from-[#124234] to-[#061A14] border-[1.5px] border-[#E5C987] ring-2 ring-[#061A14]/90 shadow-[0_8px_18px_rgba(4,16,12,0.85)]"
                    >
                        <span class="-rotate-45 font-serif text-[10px] font-semibold tracking-[0.04em] text-[#F2E2B2] leading-none whitespace-nowrap">
                            {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#D4B46A] mx-[1px]">&amp;</span>{{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Blok Plakat Tamu Zamrud & Tombol Prada Emas --}}
            <div class="relative z-20 shrink-0 px-7 pt-0 pb-14 sm:pb-16 text-center text-[#FAF6EC]">
                <div class="emerald-masuk-3 space-y-2.5">
                    <div class="relative mx-auto max-w-[274px] rounded-xl border border-[#D4B46A]/36 bg-[#04140F]/62 px-5 py-2 shadow-[0_10px_24px_-10px_rgba(2,12,9,0.75)]">
                        <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#D4B46A]/78"></span>
                        <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#D4B46A]/78"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#D4B46A]/78"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#D4B46A]/78"></span>
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[8px] font-medium uppercase tracking-[0.26em] text-[#E5C987]/88">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="mt-0.5 font-serif text-[1.24rem] sm:text-[1.35rem] font-semibold text-[#FFFDF7] leading-snug drop-shadow-[0_2px_10px_rgba(4,16,12,0.78)]">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <div class="pt-0.5">
                        <button
                            type="button"
                            @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                            @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                            @click="bukaUndangan()"
                            class="emerald-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#C29A45] via-[#F2DC9B] to-[#C8A14B] border border-[#FFF6D6]/75 ring-1 ring-[#D4B46A]/40 ring-offset-2 ring-offset-[#061A14] px-8 py-2.5 text-[10.5px] sm:text-[11px] font-bold uppercase tracking-[0.22em] text-[#09211A] shadow-[0_14px_30px_-8px_rgba(212,180,106,0.48)] hover:brightness-105 active:scale-[0.98] transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                        </button>
                    </div>

                    <p class="text-[8.5px] italic text-[#FAF6EC]/74 tracking-wide max-w-[235px] mx-auto leading-snug drop-shadow-[0_1px_6px_rgba(4,16,12,0.85)]">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @else
            <div class="relative z-20 flex-1 flex flex-col items-center justify-center px-8 pt-8 pb-28 text-center text-[#FAF6EC]">
                <div class="w-full max-w-[300px] space-y-5">
                    <div class="emerald-masuk-1 space-y-1.5">
                        <img
                            src="{{ $asetEmerald['gununganEmas'] }}"
                            alt=""
                            aria-hidden="true"
                            class="w-11 sm:w-12 mx-auto opacity-95 drop-shadow-[0_4px_14px_rgba(5,18,14,0.85)] animasi-ayun-3d"
                        >
                        <p class="pt-1 font-serif italic font-medium text-[1.25rem] sm:text-[1.4rem] tracking-[0.06em] leading-none text-[#F2E2B2] drop-shadow-[0_2px_10px_rgba(5,18,14,0.8)]">
                            {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                        </p>
                        <h1 class="font-serif text-[2.35rem] sm:text-[2.65rem] font-semibold tracking-[0.04em] leading-[1.06] text-[#FAF6EC] drop-shadow-[0_4px_16px_rgba(5,18,14,0.85)] pt-0.5">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="block font-kaligrafi font-normal text-2xl text-[#E5C987] my-0.5">&amp;</span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h1>
                        <div aria-hidden="true" class="mx-auto my-2 h-px w-12 bg-gradient-to-r from-transparent via-[#F2E2B2]/75 to-transparent"></div>
                        <p class="text-[10px] font-medium uppercase tracking-[0.26em] text-[#FAF6EC]/92 drop-shadow">
                            {{ $tanggalLengkap }}
                        </p>
                    </div>

                    <div class="emerald-masuk-2 pt-1">
                        <div class="relative mx-auto max-w-[274px] rounded-xl border border-[#D4B46A]/36 bg-[#04140F]/62 px-5 py-2 shadow-[0_10px_24px_-10px_rgba(2,12,9,0.75)]">
                            <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#D4B46A]/78"></span>
                            <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#D4B46A]/78"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#D4B46A]/78"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#D4B46A]/78"></span>
                            <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                            <p class="text-[8px] font-medium uppercase tracking-[0.26em] text-[#E5C987]/88">
                                {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                            </p>
                            <p class="mt-0.5 font-serif text-[1.24rem] sm:text-[1.35rem] font-semibold text-[#FFFDF7] leading-snug drop-shadow-[0_2px_10px_rgba(4,16,12,0.78)]">
                                {{ $namaTamu }}
                            </p>
                        </div>
                    </div>

                    <div class="emerald-masuk-3 space-y-2.5 pt-1">
                        <div>
                            <button
                                type="button"
                                @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                                @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                                @click="bukaUndangan()"
                                class="emerald-tombol-emas emerald-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-8 py-2.5 text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] active:scale-[0.98] transition cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                                <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                            </button>
                        </div>

                        <p class="text-[9.5px] italic text-[#FAF6EC]/80 max-w-[235px] mx-auto leading-relaxed drop-shadow">
                            {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
>
    {{-- Sampul Konservatori Taman Klasik: Kanvas Deep Sage Kaya Dimensi, Kubah Ganda, Bingkai Bunga Mempelai & Segel Monogram --}}
    <div class="relative w-full h-full flex flex-col justify-between overflow-hidden bg-gradient-to-b from-[#2B3D30] via-[#344A3A] to-[#1F2E24]">
        {{-- Siluet Halus Latar Taman Marmer Klasik --}}
        <img
            src="{{ $urlFotoLatar }}"
            alt=""
            aria-hidden="true"
            @if (!$pakaiFotoSampul) fetchpriority="high" decoding="sync" @else decoding="async" @endif
            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center {{ $pakaiFotoSampul ? 'opacity-[0.18] mix-blend-luminosity scale-[1.03]' : 'opacity-35 animasi-nafas' }}"
        >

        {{-- Pendar Cahaya Champagne & Blush Hangat di Balik Potret --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-[3]"
            style="background: radial-gradient(ellipse 74% 48% at 50% 47%, rgba(235,206,216,0.24) 0%, rgba(223,204,164,0.14) 44%, rgba(20,32,24,0.68) 100%);"
        ></div>

        {{-- Pola Damask Botani Halus pada Kanvas Deep Sage --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-75 classic-pola-gelap z-[4]"
        ></div>

        {{-- Ornamen Bunga Sudut Halus (Tepi Luar Saja Agar Teks Atas Bersih & Terbaca Tajam) --}}
        <img
            src="{{ $asetClassic['sudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-2 left-2 w-16 sm:w-20 opacity-45 z-[7]"
        >
        <img
            src="{{ $asetClassic['sudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-2 right-2 w-16 sm:w-20 -scale-x-100 opacity-45 z-[7]"
        >

        {{-- Rangkaian Mawar, Lily & Hydrangea Lembut di Tepi Paling Bawah Sampul --}}
        <img
            src="{{ $asetClassic['bungaPenutup'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute -bottom-2 inset-x-0 w-full {{ $pakaiFotoSampul ? 'opacity-40' : 'opacity-72' }} z-[6]"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 56%, rgba(0,0,0,0.95) 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 56%, rgba(0,0,0,0.95) 100%);"
        >
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 bottom-0 h-32 z-[7]"
            style="background: radial-gradient(ellipse 74% 88% at 50% 100%, rgba(20,32,24,0.82) 0%, rgba(26,40,30,0.40) 54%, transparent 100%);"
        ></div>

        {{-- Bingkai Luar Kubah Lengkung Ganda Champagne & Blush --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-3 sm:inset-3.5 rounded-t-[10rem] rounded-b-[1.5rem] border border-[#DFCCA4]/50 z-[12]"
        >
            <div class="absolute inset-[5px] rounded-t-[9.6rem] rounded-b-[1.2rem] border border-[#E6BBC9]/25"></div>
            <span class="absolute -top-[3.5px] left-1/2 -translate-x-1/2 w-2 h-2 rotate-45 bg-[#2B3D30] border border-[#EFE5CE]"></span>
            <span class="absolute bottom-3 left-3 w-1.5 h-1.5 rotate-45 bg-[#DFCCA4]/80"></span>
            <span class="absolute bottom-3 right-3 w-1.5 h-1.5 rotate-45 bg-[#DFCCA4]/80"></span>
        </div>

        @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'kelopak', 'konteks' => 'sampul'])

        @if ($pakaiFotoSampul)
            {{-- Header Regal Botani Bersih di Atas Potret --}}
            <header class="relative z-20 shrink-0 flex flex-col items-center px-8 {{ $tampilBarDemo ? 'pt-7 sm:pt-8' : 'pt-8 sm:pt-9' }} pb-1 text-center text-[#FBF9F5] classic-masuk-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-9 bg-gradient-to-r from-transparent to-[#DFCCA4]/80"></span>
                    <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#E6BBC9]"></span>
                    <img
                        src="{{ $asetClassic['mahkota'] }}"
                        alt=""
                        aria-hidden="true"
                        decoding="async"
                        class="w-22 sm:w-24 opacity-95 drop-shadow-[0_4px_12px_rgba(14,24,17,0.75)] animasi-ayun-3d"
                    >
                    <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#E6BBC9]"></span>
                    <span aria-hidden="true" class="h-px w-9 bg-gradient-to-l from-transparent to-[#DFCCA4]/80"></span>
                </div>

                <p class="mt-1.5 text-[8.5px] sm:text-[9px] font-semibold uppercase tracking-[0.38em] text-[#E6BBC9]">
                    {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
                </p>

                <h1 class="mt-0.5 flex flex-wrap items-baseline justify-center gap-x-2 text-white drop-shadow-[0_4px_18px_rgba(14,24,17,0.82)]">
                    <span class="font-kaligrafi font-normal text-[2.25rem] sm:text-[2.55rem] tracking-[0.01em] leading-[1.08]">
                        {{ $undangan->nama_panggilan_pria }}
                    </span>
                    <span class="classic-serif-halus italic font-semibold text-[1.75rem] sm:text-[2rem] text-[#DFCCA4] leading-none">
                        &amp;
                    </span>
                    <span class="font-kaligrafi font-normal text-[2.25rem] sm:text-[2.55rem] tracking-[0.01em] leading-[1.08]">
                        {{ $undangan->nama_panggilan_wanita }}
                    </span>
                </h1>

                <p class="mt-1 inline-flex items-center gap-2 text-[8.5px] sm:text-[9px] font-medium uppercase tracking-[0.28em] text-[#EFE5CE]/90">
                    <span class="w-1 h-1 rotate-45 bg-[#E6BBC9]"></span>
                    <span>{{ $tanggalLengkap }}</span>
                    <span class="w-1 h-1 rotate-45 bg-[#E6BBC9]"></span>
                </p>
            </header>

            {{-- Potret Mempelai di Dalam Bingkai Lengkung Bunga Classic Floral + Segel Monogram --}}
            <div class="relative z-20 flex-1 min-h-0 w-full flex items-center justify-center px-4 pt-0 pb-2 [container-type:size] classic-masuk-2">
                <div
                    class="relative mx-auto flex items-center justify-center"
                    style="width: min(86cqw, 306px, calc(98cqh * 0.81)); aspect-ratio: 780 / 960;"
                >
                    {{-- Pendar Hangat Champagne-Blush di Belakang Bingkai --}}
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -inset-4 rounded-t-[10rem] rounded-b-[2.5rem]"
                        style="background: radial-gradient(ellipse at center, rgba(239,229,206,0.34) 0%, rgba(230,187,201,0.14) 52%, transparent 74%);"
                    ></div>

                    <img
                        src="{{ $asetClassic['kupu'] }}"
                        alt=""
                        aria-hidden="true"
                        decoding="async"
                        class="pointer-events-none absolute top-4 -right-2 w-9 sm:w-10 z-30 opacity-92 drop-shadow animasi-melayang"
                    >

                    {{-- Foto Lengkung Presisi di Dalam Slot Bingkai Bunga --}}
                    <div class="absolute inset-x-[12.5%] top-[8.5%] bottom-[11.5%] rounded-t-[10rem] rounded-b-[1.35rem] overflow-hidden bg-[#1D2B21] shadow-[0_22px_44px_-10px_rgba(12,22,15,0.85)]">
                        <img
                            src="{{ $urlFotoSampul }}"
                            alt="Sampul {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                            fetchpriority="high"
                            decoding="sync"
                            class="w-full h-full object-cover object-[50%_18%] animasi-nafas"
                        >
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-x-0 bottom-0 h-14 bg-gradient-to-t from-[#1B2920]/70 via-[#1B2920]/15 to-transparent"
                        ></div>
                    </div>

                    {{-- Bingkai Lengkung Emas & Bunga Cat Air Asli --}}
                    <img
                        src="{{ $asetClassic['bingkaiMempelai'] }}"
                        alt=""
                        aria-hidden="true"
                        decoding="async"
                        class="pointer-events-none relative z-10 w-full h-full object-contain drop-shadow-[0_14px_26px_rgba(12,22,15,0.65)]"
                    >

                    {{-- Medali Segel Monogram di Dasar Bingkai --}}
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -bottom-1 left-1/2 -translate-x-1/2 z-30 flex items-center justify-center px-3.5 py-1 rounded-full bg-[#FBF9F5] border border-[#C8B07E] ring-2 ring-[#243529] shadow-[0_8px_18px_rgba(12,22,15,0.72)]"
                    >
                        <span class="font-serif text-[10px] font-bold tracking-[0.14em] text-[#28392D] leading-none whitespace-nowrap">
                            {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#B36D82] mx-[2px]">&amp;</span>{{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Blok Plakat Tamu Frosted Botani & Tombol Ivory Kilau (Terangkat Rapi Seperti Tema Adat) --}}
            <div class="relative z-20 shrink-0 px-7 pt-0 pb-16 sm:pb-[4.5rem] text-center text-[#FBF9F5]">
                <div class="classic-masuk-3 space-y-2.5">
                    <div class="relative mx-auto max-w-[278px] rounded-2xl border border-[#DFCCA4]/45 bg-[#1B2A20]/76 backdrop-blur-sm px-5 py-2.5 shadow-[0_12px_26px_-10px_rgba(10,18,12,0.82)]">
                        <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E6BBC9]"></span>
                        <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E6BBC9]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E6BBC9]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E6BBC9]"></span>
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[8px] font-semibold uppercase tracking-[0.26em] text-[#E6BBC9]">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="mt-0.5 classic-serif-halus text-[1.32rem] sm:text-[1.44rem] font-semibold text-white leading-snug drop-shadow-[0_2px_10px_rgba(12,22,15,0.75)]">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <div class="pt-0.5">
                        <button
                            type="button"
                            @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                            @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                            @click="bukaUndangan()"
                            class="classic-tombol-ivory classic-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full ring-1 ring-[#DFCCA4]/55 ring-offset-2 ring-offset-[#1F2E24] px-8 py-2.5 text-[10.5px] sm:text-[11px] font-bold uppercase tracking-[0.22em] active:scale-[0.98] transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5 shrink-0 text-[#B36D82]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                        </button>
                    </div>

                    <p class="text-[8.5px] italic text-[#EFE5CE]/80 tracking-wide max-w-[235px] mx-auto leading-snug drop-shadow-[0_1px_6px_rgba(12,22,15,0.85)]">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @else
            <div class="relative z-20 flex-1 flex flex-col items-center justify-center px-8 pt-8 pb-24 text-center text-[#FBF9F5]">
                <div class="w-full max-w-[300px] space-y-5">
                    <div class="classic-masuk-1 space-y-1.5">
                        <img
                            src="{{ $asetClassic['mahkota'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="w-26 sm:w-28 mx-auto opacity-95 drop-shadow-[0_4px_14px_rgba(12,22,15,0.8)] animasi-ayun-3d"
                        >
                        <p class="pt-1 text-[9.5px] font-semibold uppercase tracking-[0.38em] text-[#E6BBC9]">
                            {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
                        </p>
                        <h1 class="classic-serif-halus text-[2.65rem] sm:text-5xl font-semibold tracking-[0.02em] leading-[1.04] text-white drop-shadow-[0_4px_16px_rgba(12,22,15,0.82)] pt-0.5">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="block font-kaligrafi font-normal text-3xl text-[#E6BBC9] my-0.5">&amp;</span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h1>
                        <img
                            src="{{ $asetClassic['garland'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="mx-auto w-34 opacity-95 drop-shadow"
                        >
                        <p class="text-[10px] font-medium uppercase tracking-[0.26em] text-[#EFE5CE]">
                            {{ $tanggalLengkap }}
                        </p>
                    </div>

                    <div class="classic-masuk-2 pt-1">
                        <div class="relative mx-auto max-w-[274px] rounded-2xl border border-[#DFCCA4]/45 bg-[#1B2A20]/76 backdrop-blur-sm px-5 py-2.5">
                            <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E6BBC9]"></span>
                            <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E6BBC9]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E6BBC9]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E6BBC9]"></span>
                            <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                            <p class="text-[8px] font-semibold uppercase tracking-[0.26em] text-[#E6BBC9]">
                                {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                            </p>
                            <p class="mt-0.5 classic-serif-halus text-[1.32rem] sm:text-[1.44rem] font-semibold text-white leading-snug">
                                {{ $namaTamu }}
                            </p>
                        </div>
                    </div>

                    <div class="classic-masuk-3 space-y-2.5 pt-1">
                        <div>
                            <button
                                type="button"
                                @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                                @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                                @click="bukaUndangan()"
                                class="classic-tombol-ivory classic-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full ring-1 ring-[#DFCCA4]/55 ring-offset-2 ring-offset-[#1F2E24] px-8 py-2.5 text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] active:scale-[0.98] transition cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 shrink-0 text-[#B36D82]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                                <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                            </button>
                        </div>

                        <p class="text-[9px] italic text-[#EFE5CE]/80 max-w-[235px] mx-auto leading-relaxed">
                            {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

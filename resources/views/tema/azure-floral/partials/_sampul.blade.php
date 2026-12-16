<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
>
    {{-- Sampul Kastil Dongeng Azure Floral: Kanvas Twilight Sapphire, Filigree Quatrefoil, Kartus Mutiara & Merak Perak Kembar --}}
    <div class="relative w-full h-full flex flex-col justify-between overflow-hidden bg-gradient-to-b from-[#3A3364] via-[#4C437E] to-[#231E3E]">
        {{-- Siluet Halus Kastil Azure --}}
        <img
            src="{{ $urlFotoLatar }}"
            alt=""
            aria-hidden="true"
            @if (!$pakaiFotoSampul) fetchpriority="high" decoding="sync" @else decoding="async" @endif
            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center {{ $pakaiFotoSampul ? 'opacity-[0.17] mix-blend-luminosity scale-[1.03]' : 'opacity-32 animasi-nafas' }}"
        >

        {{-- Pendar Cahaya Bulan Periwinkle-Sakura di Balik Kartus Potret --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-[3]"
            style="background: radial-gradient(ellipse 76% 48% at 50% 47%, rgba(204,196,230,0.28) 0%, rgba(230,184,206,0.14) 44%, rgba(29,24,52,0.74) 100%);"
        ></div>

        {{-- Pola Filigree Quatrefoil Perak Halus --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-80 azure-pola-gelap z-[4]"
        ></div>

        {{-- Ranting Sakura & Hydrangea Mini di Sudut Luar Atas --}}
        <img
            src="{{ $asetAzure['sudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-1.5 left-1.5 w-20 sm:w-22 opacity-52 z-[7]"
        >
        <img
            src="{{ $asetAzure['sudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-1.5 right-1.5 w-20 sm:w-22 -scale-x-100 opacity-52 z-[7]"
        >

        {{-- Merak Perak-Periwinkle Kembar Mengapit Tepi Bawah Sampul (Selaras dengan Video Hero) --}}
        <img
            src="{{ $asetAzure['merak'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute bottom-10 -left-3 w-18 sm:w-20 opacity-42 z-[8] drop-shadow-[0_6px_14px_rgba(24,19,46,0.65)]"
        >
        <img
            src="{{ $asetAzure['merak'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute bottom-10 -right-3 w-18 sm:w-20 -scale-x-100 opacity-42 z-[8] drop-shadow-[0_6px_14px_rgba(24,19,46,0.65)]"
        >

        {{-- Rangkaian Hydrangea Biru, Dahlia Berry & Peony di Tepi Paling Bawah Sampul --}}
        <img
            src="{{ $asetAzure['bungaPenutup'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute -bottom-2 inset-x-0 w-full {{ $pakaiFotoSampul ? 'opacity-42' : 'opacity-72' }} z-[6]"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 56%, rgba(0,0,0,0.95) 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 56%, rgba(0,0,0,0.95) 100%);"
        >
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 bottom-0 h-32 z-[7]"
            style="background: radial-gradient(ellipse 74% 88% at 50% 100%, rgba(30,25,54,0.86) 0%, rgba(44,38,76,0.44) 54%, transparent 100%);"
        ></div>

        {{-- Bingkai Luar Kubah Gotik Ganda Perak-Sakura --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-3.5 sm:inset-4 rounded-t-[13rem] rounded-b-[1.9rem] border border-[#D8D1EC]/55 z-[12]"
        >
            <div class="absolute inset-[5px] rounded-t-[12.6rem] rounded-b-[1.55rem] border border-[#E8B8CF]/28"></div>
            <span class="absolute -top-[5px] left-1/2 -translate-x-1/2 w-2.5 h-2.5 rotate-45 bg-[#3A3364] border border-[#F0EBF8]"></span>
            <span class="absolute bottom-3 left-3 w-1.5 h-1.5 rotate-45 bg-[#D8D1EC]/85"></span>
            <span class="absolute bottom-3 right-3 w-1.5 h-1.5 rotate-45 bg-[#D8D1EC]/85"></span>
        </div>

        @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'kelopak', 'konteks' => 'sampul'])

        @if ($pakaiFotoSampul)
            {{-- Header Regal Mahkota Kastil Azure di Atas Potret --}}
            <header class="relative z-20 shrink-0 px-7 pt-7 sm:pt-8 pb-1 text-center text-[#F8F6FB]">
                <div class="azure-masuk-1 flex flex-col items-center space-y-1.5">
                    <div class="flex items-center justify-center gap-2.5 pb-0.5">
                        <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#D8D1EC]/85"></span>
                        <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#E8B8CF]"></span>
                        <img
                            src="{{ $asetAzure['mahkota'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="w-24 sm:w-26 opacity-95 drop-shadow-[0_4px_12px_rgba(25,20,48,0.75)] animasi-ayun-3d"
                        >
                        <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#E8B8CF]"></span>
                        <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#D8D1EC]/85"></span>
                    </div>

                    <p class="text-[9px] font-bold uppercase tracking-[0.4em] text-[#CFC7E8]">
                        {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
                    </p>

                    <h1 class="font-kaligrafi text-[2.45rem] sm:text-[2.85rem] font-normal tracking-[0.02em] leading-[1.04] text-white drop-shadow-[0_4px_14px_rgba(25,20,48,0.8)]">
                        {{ $undangan->nama_panggilan_pria }}
                        <span class="azure-serif italic text-[1.75rem] sm:text-[2.05rem] text-[#E8B8CF] mx-0.5">&amp;</span>
                        {{ $undangan->nama_panggilan_wanita }}
                    </h1>

                    <div class="flex items-center justify-center gap-2.5 pt-0.5">
                        <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#E8B8CF]"></span>
                        <p class="text-[9.5px] sm:text-[10px] font-semibold uppercase tracking-[0.26em] text-[#EAE4F6]">
                            {{ $tanggalLengkap }}
                        </p>
                        <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#E8B8CF]"></span>
                    </div>
                </div>
            </header>

            {{-- Potret Mempelai di Dalam Kartus Mutiara Azure Floral + Segel Monogram --}}
            <div class="relative z-20 flex-1 min-h-0 w-full flex items-center justify-center px-3 pt-0 pb-2 [container-type:size] azure-masuk-2">
                <div
                    class="relative mx-auto flex items-center justify-center"
                    style="width: min(88cqw, 316px, calc(99cqh * 0.78)); aspect-ratio: 720 / 960;"
                >
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -inset-4 rounded-full"
                        style="background: radial-gradient(ellipse at center, rgba(220,212,240,0.34) 0%, rgba(230,184,206,0.16) 52%, transparent 74%);"
                    ></div>

                    {{-- Foto Presisi di Dalam Lubang Kartus Mutiara (L=24.2% R=24.3% T=20.5% B=20.6%) --}}
                    <div class="absolute inset-x-[22.8%] top-[19.2%] bottom-[19.2%] rounded-[44%_44%_26%_26%/36%_36%_18%_18%] overflow-hidden bg-[#2B254D] shadow-[0_22px_44px_-10px_rgba(24,19,46,0.88)]">
                        <img
                            src="{{ $urlFotoSampul }}"
                            alt="Sampul {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                            fetchpriority="high"
                            decoding="sync"
                            class="w-full h-full object-cover object-[50%_18%] animasi-nafas"
                        >
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-x-0 bottom-0 h-14 bg-gradient-to-t from-[#2B254D]/68 via-[#2B254D]/16 to-transparent"
                        ></div>
                    </div>

                    {{-- Bingkai Kartus Mutiara Perak, Hydrangea Biru & Dahlia Berry Asli --}}
                    <img
                        src="{{ $asetAzure['bingkaiSampul'] }}"
                        alt=""
                        aria-hidden="true"
                        decoding="async"
                        class="pointer-events-none relative z-10 w-full h-full object-contain drop-shadow-[0_14px_26px_rgba(24,19,46,0.68)]"
                    >

                    {{-- Segel Monogram Mutiara di Dasar Kartus --}}
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute bottom-[7%] left-1/2 -translate-x-1/2 z-30 flex items-center justify-center px-3.5 py-1 rounded-full bg-[#F8F6FB] border border-[#BCB2DC] ring-2 ring-[#2E2852] shadow-[0_8px_18px_rgba(24,19,46,0.75)]"
                    >
                        <span class="font-serif text-[10px] font-bold tracking-[0.14em] text-[#352F5C] leading-none whitespace-nowrap">
                            {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#7365A3] mx-[2px]">&amp;</span>{{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Blok Plakat Tamu Frosted Sapphire & Tombol Pearl Kilau --}}
            <div class="relative z-20 shrink-0 px-7 pt-0 pb-16 sm:pb-[4.5rem] text-center text-[#F8F6FB]">
                <div class="azure-masuk-3 space-y-2.5">
                    <div class="relative mx-auto max-w-[278px] min-h-[64px] flex flex-col justify-center rounded-2xl border border-[#D8D1EC]/55 bg-[#282247]/80 backdrop-blur-sm px-5 py-2.5 shadow-[0_12px_26px_-10px_rgba(22,18,43,0.85)]">
                        <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E8B8CF]"></span>
                        <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E8B8CF]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E8B8CF]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E8B8CF]"></span>
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[8px] font-semibold uppercase tracking-[0.26em] text-[#CFC7E8]">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="azure-serif text-[1.4rem] sm:text-[1.55rem] font-bold tracking-tight text-white leading-tight mt-0.5 truncate">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <div class="pt-0.5">
                        <button
                            type="button"
                            @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                            @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                            @click="bukaUndangan()"
                            class="azure-tombol-pearl azure-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2.5 min-w-[222px] rounded-full px-8 py-3 text-[11px] font-bold uppercase tracking-[0.22em] transition active:scale-95 cursor-pointer"
                        >
                            <svg class="w-4 h-4 shrink-0 text-[#7365A3]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                        </button>
                    </div>

                    <p class="text-[9.5px] italic text-[#EAE4F6]/82 leading-snug">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @else
            <div class="relative z-20 flex-1 flex flex-col items-center justify-center px-8 pt-8 pb-24 text-center text-[#F8F6FB]">
                <div class="w-full max-w-[300px] space-y-5">
                    <div class="azure-masuk-1 space-y-1.5">
                        <img
                            src="{{ $asetAzure['mahkota'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="w-30 sm:w-32 mx-auto opacity-95 drop-shadow-[0_4px_14px_rgba(24,19,46,0.82)] animasi-ayun-3d"
                        >
                        <p class="pt-1 text-[9.5px] font-semibold uppercase tracking-[0.38em] text-[#CFC7E8]">
                            {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
                        </p>
                        <h1 class="azure-serif text-[2.65rem] sm:text-5xl font-semibold tracking-[0.02em] leading-[1.04] text-white drop-shadow-[0_4px_16px_rgba(24,19,46,0.82)] pt-0.5">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="block font-kaligrafi font-normal text-3xl text-[#E8B8CF] my-0.5">&amp;</span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h1>
                        <img
                            src="{{ $asetAzure['garland'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="mx-auto w-34 opacity-95 drop-shadow"
                        >
                        <p class="text-[10px] font-medium uppercase tracking-[0.26em] text-[#EAE4F6]">
                            {{ $tanggalLengkap }}
                        </p>
                    </div>

                    <div class="azure-masuk-2 pt-1">
                        <div class="relative mx-auto max-w-[278px] min-h-[64px] flex flex-col justify-center rounded-2xl border border-[#D8D1EC]/55 bg-[#282247]/80 backdrop-blur-sm px-5 py-2.5">
                            <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E8B8CF]"></span>
                            <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E8B8CF]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E8B8CF]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E8B8CF]"></span>
                            <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                            <p class="text-[8px] font-semibold uppercase tracking-[0.26em] text-[#CFC7E8]">
                                {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                            </p>
                            <p class="azure-serif text-[1.4rem] sm:text-[1.55rem] font-bold tracking-tight text-white leading-tight mt-0.5 truncate">
                                {{ $namaTamu }}
                            </p>
                        </div>
                    </div>

                    <div class="azure-masuk-3 space-y-2.5 pt-1">
                        <div>
                            <button
                                type="button"
                                @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                                @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                                @click="bukaUndangan()"
                                class="azure-tombol-pearl azure-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2.5 min-w-[222px] rounded-full px-8 py-3 text-[11px] font-bold uppercase tracking-[0.22em] transition active:scale-95 cursor-pointer"
                            >
                                <svg class="w-4 h-4 shrink-0 text-[#7365A3]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                                <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                            </button>
                        </div>

                        <p class="text-[9.5px] italic text-[#EAE4F6]/82 leading-snug">
                            {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

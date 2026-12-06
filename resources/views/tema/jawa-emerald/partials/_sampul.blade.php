<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
>
    <div class="relative w-full h-full flex flex-col justify-between overflow-hidden bg-[#071D17]">
        <img
            src="{{ $pakaiFotoSampul ? $urlFotoSampul : $asetEmerald['latarGerbang'] }}"
            alt="{{ $pakaiFotoSampul ? "Foto Sampul {$undangan->nama_panggilan_pria} & {$undangan->nama_panggilan_wanita}" : 'Sampul Jawa Emerald Wayang' }}"
            fetchpriority="high"
            decoding="sync"
            class="absolute inset-0 w-full h-full object-cover {{ $pakaiFotoSampul ? 'object-top scale-[1.02] animasi-nafas' : 'object-center animasi-nafas' }}"
        >

        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0"
            style="background: {{ $pakaiFotoSampul
                ? 'linear-gradient(180deg, rgba(6,22,17,0.72) 0%, rgba(6,22,17,0.28) 18%, rgba(6,22,17,0.02) 36%, rgba(6,22,17,0.02) 52%, rgba(7,25,19,0.72) 68%, rgba(6,22,17,0.94) 84%, rgba(4,16,12,0.99) 100%)'
                : 'linear-gradient(180deg, rgba(7,26,20,0.76) 0%, rgba(12,43,34,0.62) 42%, rgba(9,32,25,0.72) 72%, rgba(5,18,14,0.90) 100%)' }};"
        ></div>

        {{-- Bingkai lengkung kubah keraton zamrud-emas --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-3.5 rounded-t-[10rem] rounded-b-[1.6rem] border {{ $pakaiFotoSampul ? 'border-[#D4B46A]/45' : 'border-[#F2E2B2]/40' }} z-10"
        ></div>
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-[18px] rounded-t-[9.6rem] rounded-b-[1.3rem] border {{ $pakaiFotoSampul ? 'border-[#F2E2B2]/18' : 'border-[#D4B46A]/22' }} z-10"
        ></div>

        {{-- Ranting anggrek putih & daun emas asli dari video hero di sudut atas --}}
        <img
            src="{{ $asetEmerald['anggrekSudut'] }}"
            alt=""
            aria-hidden="true"
            class="pointer-events-none absolute top-0 left-0 w-24 sm:w-28 opacity-85 z-[13]"
        >
        <img
            src="{{ $asetEmerald['anggrekSudut'] }}"
            alt=""
            aria-hidden="true"
            class="pointer-events-none absolute top-0 right-0 w-24 sm:w-28 -scale-x-100 opacity-85 z-[13]"
        >

        @if (!$pakaiFotoSampul)
            <div
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 z-[10]"
                style="background: radial-gradient(ellipse 76% 52% at 50% 45%, rgba(6,22,17,0.52) 0%, transparent 100%);"
            ></div>
            <img
                src="{{ $asetEmerald['bungaDepan'] }}"
                alt=""
                aria-hidden="true"
                class="pointer-events-none absolute -bottom-1 inset-x-0 w-full opacity-95 z-[13]"
            >
        @endif

        <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden z-[12] opacity-60">
            @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'wayang-flora', 'konteks' => 'sampul'])

            @foreach ([
                ['bottom: 24%; left: 10%;', 'w-1 h-1', '0.4s'],
                ['bottom: 36%; right: 11%;', 'w-1.5 h-1.5', '1.6s'],
                ['bottom: 54%; left: 12%;', 'w-1 h-1', '2.5s'],
                ['bottom: 48%; right: 13%;', 'w-1 h-1', '0.9s'],
            ] as [$posisi, $ukuran, $jeda])
                <span
                    class="absolute rounded-full {{ $ukuran }} bg-[#F2E2B2]/90 shadow-[0_0_8px_rgba(212,180,106,0.85)] animasi-debu-emas"
                    style="{{ $posisi }} animation-delay: {{ $jeda }};"
                ></span>
            @endforeach
        </div>

        @if ($pakaiFotoSampul)
            <header class="relative z-20 shrink-0 px-8 {{ $tampilBarDemo ? 'pt-6 sm:pt-7' : 'pt-7 sm:pt-8' }} text-center emerald-masuk-1">
                <img
                    src="{{ $asetEmerald['gununganEmas'] }}"
                    alt=""
                    aria-hidden="true"
                    class="w-9 sm:w-10 mx-auto opacity-95 drop-shadow-[0_4px_14px_rgba(0,0,0,0.75)] animasi-ayun-3d"
                >
                <p class="mt-2 text-[9px] font-semibold uppercase tracking-[0.38em] text-[#F2E2B2] drop-shadow-[0_2px_8px_rgba(0,0,0,0.85)]">
                    Pawiwahan Ageng
                </p>
            </header>

            <div class="flex-1 min-h-0"></div>

            <div class="relative z-20 shrink-0 px-7 pb-8 sm:pb-9 text-center text-[#FAF6EC]">
                <div class="emerald-masuk-2 space-y-1">
                    <p class="font-serif italic font-medium text-[1.15rem] sm:text-[1.3rem] tracking-[0.06em] leading-none text-[#F2E2B2] drop-shadow-[0_2px_10px_rgba(0,0,0,0.85)]">
                        {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                    </p>
                    <h1 class="font-serif text-[2.45rem] sm:text-[2.75rem] font-semibold tracking-[0.03em] leading-[1.06] text-[#FAF6EC] drop-shadow-[0_4px_18px_rgba(0,0,0,0.85)]">
                        {{ $undangan->nama_panggilan_pria }}
                        <span class="font-kaligrafi font-normal text-[#E5C987] mx-1">&amp;</span>
                        {{ $undangan->nama_panggilan_wanita }}
                    </h1>
                    <p class="pt-0.5 text-[9.5px] sm:text-[10px] font-medium uppercase tracking-[0.28em] text-[#F2E2B2]/92 drop-shadow-[0_2px_8px_rgba(0,0,0,0.8)]">
                        {{ $tanggalLengkap }}
                    </p>
                </div>

                <div aria-hidden="true" class="mx-auto my-3.5 flex items-center justify-center gap-2.5 max-w-[140px]">
                    <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#D4B46A]/80"></span>
                    <span class="w-1.5 h-1.5 rotate-45 bg-[#F2E2B2]"></span>
                    <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#D4B46A]/80"></span>
                </div>

                <div class="emerald-masuk-3 space-y-2.5">
                    <div class="space-y-0.5">
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[9px] font-medium uppercase tracking-[0.24em] text-[#E5C987]">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="font-serif text-[1.28rem] sm:text-[1.4rem] font-semibold text-[#FFFDF7] leading-snug drop-shadow-[0_2px_12px_rgba(0,0,0,0.85)]">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <div class="pt-1">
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

                    <p class="text-[9.5px] italic text-[#FAF6EC]/72 tracking-wide max-w-[240px] mx-auto leading-snug">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @else
            <div class="relative z-20 flex-1 flex flex-col items-center justify-center px-8 pt-10 pb-28 text-center text-[#FAF6EC]">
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

                    <div class="emerald-masuk-2 space-y-1 pt-1">
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[9.5px] font-medium tracking-[0.14em] text-[#E5C987] leading-relaxed drop-shadow">
                            @if ($undangan->teksKustom('sampul_sapaan') !== '')
                                {{ $undangan->teksKustom('sampul_sapaan') }}
                            @else
                                Kepada Yth.<br>
                                Bapak/Ibu/Saudara/i
                            @endif
                        </p>
                        <p class="font-serif text-[1.32rem] sm:text-[1.42rem] font-bold text-[#FAF6EC] leading-snug pt-0.5 drop-shadow-[0_2px_12px_rgba(5,18,14,0.85)]">
                            {{ $namaTamu }}
                        </p>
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

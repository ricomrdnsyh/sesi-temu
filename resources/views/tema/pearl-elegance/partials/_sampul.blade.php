<div
    data-selendang-transisi="pearl"
    aria-hidden="true"
    :class="undanganTerbuka ? 'pearl-pita-cahaya-aktif' : 'opacity-0'"
    class="pointer-events-none fixed inset-x-0 bottom-0 mx-auto w-full lg:w-[460px] xl:w-[490px] h-44 z-[45]"
    style="background: linear-gradient(180deg, rgba(255,255,255,0) 0%, rgba(236,241,248,0.68) 48%, rgba(199,208,220,0.34) 72%, rgba(247,249,252,0) 100%);"
></div>

<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
>
    <div class="relative w-full h-full flex flex-col items-center justify-between overflow-hidden bg-[#F4F7FB]">
        <img
            src="{{ $pakaiFotoSampul ? $urlFotoSampul : $urlFotoLatar }}"
            alt="Sampul {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
            fetchpriority="high"
            decoding="sync"
            class="absolute inset-0 w-full h-full object-cover {{ $pakaiFotoSampul ? 'object-top scale-[1.03] animasi-nafas' : 'object-center scale-105 opacity-42 animasi-nafas' }}"
        >

        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0"
            style="background: {{ $pakaiFotoSampul
                ? 'linear-gradient(180deg, rgba(248,250,253,0.92) 0%, rgba(248,250,253,0.64) 22%, rgba(248,250,253,0.06) 44%, rgba(244,247,251,0.52) 69%, rgba(244,247,251,0.94) 86%, #EEF2F7 100%)'
                : 'linear-gradient(180deg, rgba(255,255,255,0.92) 0%, rgba(244,247,251,0.74) 48%, rgba(235,240,247,0.96) 100%)' }};"
        ></div>

        <div aria-hidden="true" class="pointer-events-none absolute inset-3.5 z-10 rounded-2xl border border-[#8D99AB]/48">
            <span class="absolute -top-px -left-px h-5 w-5 rounded-tl-2xl border-t-2 border-l-2 border-[#1E2530]"></span>
            <span class="absolute -top-px -right-px h-5 w-5 rounded-tr-2xl border-t-2 border-r-2 border-[#1E2530]"></span>
            <span class="absolute -bottom-px -left-px h-5 w-5 rounded-bl-2xl border-b-2 border-l-2 border-[#1E2530]"></span>
            <span class="absolute -bottom-px -right-px h-5 w-5 rounded-br-2xl border-b-2 border-r-2 border-[#1E2530]"></span>
        </div>

        @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'emas-lembut', 'konteks' => 'sampul'])

        @if ($pakaiFotoSampul)
            <div class="pearl-isi-sampul pearl-tirai-masuk-1 relative z-20 w-full px-8 pt-9 sm:pt-11 text-center space-y-2 text-[#1E2530]">
                <div class="mx-auto inline-flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-b from-[#2B3444] to-[#161B24] border border-[#C7D0DC] shadow-md">
                    <img src="{{ $asetPearl['crest'] }}" alt="" aria-hidden="true" class="w-9 h-9 object-contain opacity-95">
                </div>
                <p class="text-[9.5px] font-bold uppercase tracking-[0.38em] text-[#556173]">
                    {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                </p>
                <h1 class="pearl-font-judul text-[2.15rem] sm:text-[2.45rem] font-normal tracking-[0.04em] leading-[1.08] text-[#161B24] drop-shadow-[0_2px_10px_rgba(255,255,255,0.9)]">
                    {{ $undangan->nama_panggilan_pria }}
                    <span class="font-kaligrafi text-3xl sm:text-4xl font-normal text-[#66758B] mx-0.5">&amp;</span>
                    {{ $undangan->nama_panggilan_wanita }}
                </h1>
                <div class="flex items-center justify-center gap-3 pt-0.5">
                    <span class="h-px w-8 bg-gradient-to-r from-transparent to-[#8D99AB]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.28em] text-[#3F4A5C]">
                        {{ $tanggalTitik }}
                    </p>
                    <span class="h-px w-8 bg-gradient-to-l from-transparent to-[#8D99AB]"></span>
                </div>
            </div>

            <div class="flex-1 min-h-0" aria-hidden="true"></div>

            <div class="pearl-isi-sampul pearl-tirai-masuk-2 relative z-20 w-full px-8 pb-9 sm:pb-10 text-center space-y-4">
                <div class="space-y-3">
                    <div class="relative mx-auto w-full max-w-[300px] rounded-xl border border-[#8D99AB]/65 bg-white/88 backdrop-blur-md px-5 py-3 shadow-[0_14px_30px_-14px_rgba(30,37,48,0.28)] space-y-1">
                        <span aria-hidden="true" class="pearl-orb pointer-events-none absolute top-1.5 left-1.5 h-2 w-2 rounded-full"></span>
                        <span aria-hidden="true" class="pearl-orb pointer-events-none absolute top-1.5 right-1.5 h-2 w-2 rounded-full"></span>
                        <span aria-hidden="true" class="pearl-orb pointer-events-none absolute bottom-1.5 left-1.5 h-2 w-2 rounded-full"></span>
                        <span aria-hidden="true" class="pearl-orb pointer-events-none absolute bottom-1.5 right-1.5 h-2 w-2 rounded-full"></span>
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[10px] font-medium tracking-[0.06em] text-[#556173] whitespace-nowrap">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="pearl-font-judul text-xl sm:text-2xl font-normal text-[#161B24] leading-snug">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="bukaUndangan()"
                        class="pearl-tombol-slate inline-flex items-center justify-center gap-2.5 rounded-full px-8 py-3 text-xs font-bold uppercase tracking-[0.22em] transition active:scale-95 cursor-pointer"
                    >
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="20" height="16" x="2" y="4" rx="2"/>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                        </svg>
                        <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                    </button>
                </div>

                <p class="text-[10px] italic text-[#556173] leading-relaxed max-w-[260px] mx-auto">
                    {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                </p>
            </div>
        @else
            <div class="pearl-isi-sampul pearl-tirai-masuk-1 relative z-20 flex-1 w-full flex flex-col items-center justify-center px-7 py-10 text-center text-[#1E2530]">
                <div class="kartu-3d relative w-full max-w-[330px] rounded-2xl bg-white/94 backdrop-blur-md border border-[#B8C4D4] px-7 py-9 shadow-[0_28px_64px_-18px_rgba(30,37,48,0.22)] space-y-5">
                    <span aria-hidden="true" class="pointer-events-none absolute inset-2.5 rounded-xl border border-[#DCE3ED]"></span>

                    <div class="relative z-10 mx-auto w-24 h-24 rounded-full bg-gradient-to-b from-[#2B3444] to-[#161B24] border border-[#C7D0DC] shadow-lg flex items-center justify-center">
                        <img src="{{ $asetPearl['crest'] }}" alt="" aria-hidden="true" class="w-22 h-22 object-contain opacity-95">
                        <span class="absolute pearl-font-judul text-base font-semibold tracking-widest text-white">
                            {{ $undangan->inisialPria() }}&amp;{{ $undangan->inisialWanita() }}
                        </span>
                    </div>

                    <div class="relative z-10 space-y-1.5">
                        <p class="text-[9.5px] font-bold uppercase tracking-[0.38em] text-[#556173]">
                            {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                        </p>
                        <h1 class="pearl-font-judul text-3xl sm:text-[2.15rem] font-normal tracking-[0.04em] leading-tight text-[#161B24]">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="font-kaligrafi text-3xl font-normal text-[#66758B] my-0.5 inline-block">&amp;</span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h1>
                        <p class="text-[10.5px] font-semibold uppercase tracking-[0.28em] text-[#3F4A5C] pt-1">
                            {{ $tanggalLengkap }}
                        </p>
                    </div>

                    <div class="relative z-10 pt-2 space-y-3.5">
                        <div class="relative rounded-xl border border-[#B8C4D4] bg-[#F7F9FC] px-4 py-3 space-y-1">
                            <span aria-hidden="true" class="pearl-orb pointer-events-none absolute top-1.5 left-1.5 h-2 w-2 rounded-full"></span>
                            <span aria-hidden="true" class="pearl-orb pointer-events-none absolute top-1.5 right-1.5 h-2 w-2 rounded-full"></span>
                            <span aria-hidden="true" class="pearl-orb pointer-events-none absolute bottom-1.5 left-1.5 h-2 w-2 rounded-full"></span>
                            <span aria-hidden="true" class="pearl-orb pointer-events-none absolute bottom-1.5 right-1.5 h-2 w-2 rounded-full"></span>
                            <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                            <p class="text-[9.5px] font-medium tracking-[0.05em] text-[#556173] whitespace-nowrap">
                                {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                            </p>
                            <p class="pearl-font-judul text-xl font-normal text-[#161B24] leading-snug">
                                {{ $namaTamu }}
                            </p>
                        </div>

                        <button
                            type="button"
                            @click="bukaUndangan()"
                            class="pearl-tombol-slate w-full inline-flex items-center justify-center gap-2 rounded-full px-6 py-3 text-xs font-bold uppercase tracking-[0.2em] transition active:scale-95 cursor-pointer"
                        >
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                        </button>
                    </div>

                    <p class="relative z-10 text-[9.5px] italic text-[#556173]/85 leading-relaxed">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @endif
    </div>
</section>

<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
>
    {{-- Sampul Konservatori Vintage Floral: Beludru Sepia Hangat, Kartus Tembaga Bertakik, Peoni Mauve & Poppy Aprikot --}}
    <div class="relative w-full h-full flex flex-col justify-between overflow-hidden bg-gradient-to-b from-[#4C3528] via-[#3B281E] to-[#261912]">
        <img
            src="{{ $urlFotoLatar }}"
            alt=""
            aria-hidden="true"
            @if (!$pakaiFotoSampul) fetchpriority="high" decoding="sync" @else decoding="async" @endif
            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center {{ $pakaiFotoSampul ? 'opacity-[0.18] mix-blend-luminosity scale-[1.03]' : 'opacity-32 animasi-nafas' }}"
        >

        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-[3]"
            style="background: radial-gradient(ellipse 76% 48% at 50% 47%, rgba(229,180,138,0.24) 0%, rgba(180,152,148,0.14) 44%, rgba(36,23,16,0.78) 100%);"
        ></div>

        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-75 vintage-pola-gelap z-[4]"
        ></div>

        <img
            src="{{ $asetVintage['sudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-1.5 left-1.5 w-20 sm:w-22 opacity-60 z-[7]"
        >
        <img
            src="{{ $asetVintage['sudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-1.5 right-1.5 w-20 sm:w-22 -scale-x-100 opacity-60 z-[7]"
        >

        {{-- Taman Peoni, Poppy Aprikot & Anggrek Putih di Dasar Sampul --}}
        <img
            src="{{ $asetVintage['bungaPenutup'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute -bottom-2 inset-x-0 w-full {{ $pakaiFotoSampul ? 'opacity-52' : 'opacity-78' }} z-[6]"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.48) 54%, rgba(0,0,0,0.96) 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.48) 54%, rgba(0,0,0,0.96) 100%);"
        >
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 bottom-0 h-32 z-[7]"
            style="background: radial-gradient(ellipse 74% 88% at 50% 100%, rgba(36,23,16,0.88) 0%, rgba(56,37,27,0.46) 54%, transparent 100%);"
        ></div>

        {{-- Bingkai Kubah Konservatori Ganda Tembaga-Krem --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-3 sm:inset-3.5 rounded-t-[10rem] rounded-b-[1.5rem] border border-[#E5B48A]/50 z-[12]"
        >
            <div class="absolute inset-[5px] rounded-t-[9.6rem] rounded-b-[1.2rem] border border-[#FAF6F0]/26"></div>
            <span class="absolute -top-[3.5px] left-1/2 -translate-x-1/2 w-2 h-2 rotate-45 bg-[#4C3528] border border-[#E5B48A]"></span>
            <span class="absolute bottom-3 left-3 w-1.5 h-1.5 rotate-45 bg-[#E5B48A]/80"></span>
            <span class="absolute bottom-3 right-3 w-1.5 h-1.5 rotate-45 bg-[#E5B48A]/80"></span>
        </div>

        @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'kelopak', 'konteks' => 'sampul'])

        @if ($pakaiFotoSampul)
            <header class="relative z-20 shrink-0 flex flex-col items-center px-8 {{ $tampilBarDemo ? 'pt-7 sm:pt-8' : 'pt-8 sm:pt-9' }} pb-1 text-center text-[#FAF6F0] vintage-masuk-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#E5B48A]/80"></span>
                    <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#E5B48A]"></span>
                    <img
                        src="{{ $asetVintage['mahkota'] }}"
                        alt=""
                        aria-hidden="true"
                        decoding="async"
                        class="w-26 sm:w-28 opacity-95 drop-shadow-[0_4px_12px_rgba(24,14,9,0.75)] animasi-ayun-3d"
                    >
                    <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#E5B48A]"></span>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#E5B48A]/80"></span>
                </div>

                <p class="mt-1.5 text-[8.5px] sm:text-[9px] font-semibold uppercase tracking-[0.38em] text-[#E5B48A]">
                    {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
                </p>

                <h1 class="mt-0.5 flex flex-wrap items-baseline justify-center gap-x-2 text-white drop-shadow-[0_4px_18px_rgba(24,14,9,0.82)]">
                    <span class="font-kaligrafi font-normal text-[2.3rem] sm:text-[2.6rem] tracking-[0.01em] leading-[1.08]">
                        {{ $undangan->nama_panggilan_pria }}
                    </span>
                    <span class="vintage-serif italic font-normal text-[1.65rem] sm:text-[1.9rem] text-[#E5B48A] leading-none">
                        &amp;
                    </span>
                    <span class="font-kaligrafi font-normal text-[2.3rem] sm:text-[2.6rem] tracking-[0.01em] leading-[1.08]">
                        {{ $undangan->nama_panggilan_wanita }}
                    </span>
                </h1>

                <p class="mt-1 inline-flex items-center gap-2 text-[8.5px] sm:text-[9px] font-medium uppercase tracking-[0.26em] text-[#F5EAE0]/92">
                    <span class="w-1 h-1 rotate-45 bg-[#E5B48A]"></span>
                    <span>{{ $tanggalLengkap }}</span>
                    <span class="w-1 h-1 rotate-45 bg-[#E5B48A]"></span>
                </p>
            </header>

            {{-- Potret Mempelai di Dalam Kartus Konservatori Sepia + Segel Monogram --}}
            <div class="relative z-20 flex-1 min-h-0 w-full flex items-center justify-center px-3 pt-0 pb-2 [container-type:size] vintage-masuk-2">
                <div
                    class="relative mx-auto flex items-center justify-center"
                    style="width: min(88cqw, 316px, calc(99cqh * 0.78)); aspect-ratio: 720 / 960;"
                >
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -inset-4 rounded-full"
                        style="background: radial-gradient(ellipse at center, rgba(229,180,138,0.34) 0%, rgba(250,246,240,0.14) 52%, transparent 74%);"
                    ></div>

                    <svg aria-hidden="true" width="0" height="0" class="absolute pointer-events-none">
                        <defs>
                            <clipPath id="vintageSampulCartoucheClip" clipPathUnits="objectBoundingBox">
                                <path d="M 0.500 0.144 C 0.645 0.144 0.722 0.199 0.761 0.260 C 0.825 0.284 0.838 0.347 0.806 0.409 C 0.769 0.484 0.769 0.516 0.806 0.591 C 0.838 0.653 0.825 0.716 0.761 0.740 C 0.722 0.801 0.645 0.856 0.500 0.856 C 0.355 0.856 0.278 0.801 0.239 0.740 C 0.175 0.716 0.162 0.653 0.194 0.591 C 0.231 0.516 0.231 0.484 0.194 0.409 C 0.162 0.347 0.175 0.284 0.239 0.260 C 0.278 0.199 0.355 0.144 0.500 0.144 Z" />
                            </clipPath>
                        </defs>
                    </svg>

                    <div
                        class="absolute inset-0 overflow-hidden bg-[#2B1C14] shadow-[0_22px_44px_-10px_rgba(24,14,9,0.88)]"
                        style="clip-path: url(#vintageSampulCartoucheClip); -webkit-clip-path: url(#vintageSampulCartoucheClip);"
                    >
                        <div class="absolute inset-x-[14%] top-[13.5%] bottom-[13.5%] overflow-hidden">
                            <img
                                src="{{ $urlFotoSampul }}"
                                alt="Sampul {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                fetchpriority="high"
                                decoding="sync"
                                class="w-full h-full object-cover object-[50%_14%] animasi-nafas"
                            >
                        </div>
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-x-0 bottom-[13%] h-20 bg-gradient-to-t from-[#2B1C14]/70 via-[#2B1C14]/18 to-transparent"
                        ></div>
                    </div>

                    <img
                        src="{{ $asetVintage['bingkaiSampul'] }}"
                        alt=""
                        aria-hidden="true"
                        decoding="async"
                        class="pointer-events-none relative z-10 w-full h-full object-contain drop-shadow-[0_14px_26px_rgba(24,14,9,0.68)]"
                    >

                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute bottom-[6%] left-1/2 -translate-x-1/2 z-30 flex items-center justify-center px-3.5 py-1 rounded-full bg-[#FAF6F0] border border-[#C67342]/75 ring-2 ring-[#3B281E] shadow-[0_8px_18px_rgba(24,14,9,0.75)]"
                    >
                        <span class="vintage-serif text-[10px] font-bold tracking-[0.14em] text-[#4E372A] leading-none whitespace-nowrap">
                            {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#C67342] text-sm mx-[2px]">&amp;</span>{{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="relative z-20 shrink-0 px-7 pt-0 pb-16 sm:pb-[4.5rem] text-center text-[#FAF6F0]">
                <div class="vintage-masuk-3 space-y-2.5">
                    <div class="relative mx-auto max-w-[278px] rounded-2xl border border-[#E5B48A]/52 bg-[#2B1C14]/82 backdrop-blur-sm px-5 py-2.5 shadow-[0_12px_26px_-10px_rgba(20,12,8,0.85)]">
                        <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E5B48A]"></span>
                        <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E5B48A]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E5B48A]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E5B48A]"></span>
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[8px] font-semibold uppercase tracking-[0.26em] text-[#E5B48A]">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="mt-0.5 vintage-serif text-[1.26rem] sm:text-[1.38rem] font-bold text-white leading-snug drop-shadow-[0_2px_10px_rgba(20,12,8,0.75)]">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <div class="pt-0.5">
                        <button
                            type="button"
                            @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                            @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                            @click="bukaUndangan()"
                            class="vintage-tombol-perkamen vintage-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full ring-1 ring-[#E5B48A]/62 ring-offset-2 ring-offset-[#261912] px-8 py-2.5 text-[10.5px] sm:text-[11px] font-bold uppercase tracking-[0.22em] active:scale-[0.98] transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5 shrink-0 text-[#C67342]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                        </button>
                    </div>

                    <p class="text-[8.5px] italic text-[#F2E5D6]/82 tracking-wide max-w-[235px] mx-auto leading-snug drop-shadow-[0_1px_6px_rgba(20,12,8,0.85)]">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @else
            <div class="relative z-20 flex-1 flex flex-col items-center justify-center px-8 pt-8 pb-24 text-center text-[#FAF6F0]">
                <div class="w-full max-w-[300px] space-y-5">
                    <div class="vintage-masuk-1 space-y-1.5">
                        <img
                            src="{{ $asetVintage['mahkota'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="w-30 sm:w-32 mx-auto opacity-95 drop-shadow-[0_4px_14px_rgba(20,12,8,0.82)] animasi-ayun-3d"
                        >
                        <p class="pt-1 text-[9.5px] font-semibold uppercase tracking-[0.38em] text-[#E5B48A]">
                            {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
                        </p>
                        <h1 class="vintage-serif text-[2.55rem] sm:text-[2.95rem] font-bold tracking-[0.02em] leading-[1.06] text-white drop-shadow-[0_4px_16px_rgba(20,12,8,0.82)] pt-0.5">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="block font-kaligrafi font-normal text-3xl text-[#E5B48A] my-0.5">&amp;</span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h1>
                        <img
                            src="{{ $asetVintage['garland'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="mx-auto w-34 opacity-95 drop-shadow"
                        >
                        <p class="text-[10px] font-medium uppercase tracking-[0.26em] text-[#F2E5D6]">
                            {{ $tanggalLengkap }}
                        </p>
                    </div>

                    <div class="vintage-masuk-2 pt-1">
                        <div class="relative mx-auto max-w-[274px] rounded-2xl border border-[#E5B48A]/52 bg-[#2B1C14]/82 backdrop-blur-sm px-5 py-2.5">
                            <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E5B48A]"></span>
                            <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E5B48A]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E5B48A]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E5B48A]"></span>
                            <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                            <p class="text-[8px] font-semibold uppercase tracking-[0.26em] text-[#E5B48A]">
                                {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                            </p>
                            <p class="mt-0.5 vintage-serif text-[1.26rem] sm:text-[1.38rem] font-bold text-white leading-snug">
                                {{ $namaTamu }}
                            </p>
                        </div>
                    </div>

                    <div class="vintage-masuk-3 space-y-2.5 pt-1">
                        <div>
                            <button
                                type="button"
                                @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                                @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                                @click="bukaUndangan()"
                                class="vintage-tombol-perkamen vintage-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full ring-1 ring-[#E5B48A]/62 ring-offset-2 ring-offset-[#261912] px-8 py-2.5 text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] active:scale-[0.98] transition cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 shrink-0 text-[#C67342]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                                <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                            </button>
                        </div>

                        <p class="text-[9px] italic text-[#F2E5D6]/80 max-w-[235px] mx-auto leading-relaxed">
                            {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

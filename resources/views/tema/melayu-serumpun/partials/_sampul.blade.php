<section
    data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;"
    :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''"
>
    <div class="relative w-full h-full flex flex-col justify-between overflow-hidden bg-gradient-to-b from-[#49130C] via-[#621B11] to-[#320B06]">
        {{-- Latar Sketsa Sungai Melayu & Tenun Songket Marun Diraja --}}
        <img
            src="{{ $asetMelayu['latarMelayu'] }}"
            alt=""
            aria-hidden="true"
            @if (!$pakaiFotoSampul) fetchpriority="high" decoding="sync" @else decoding="async" @endif
            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center {{ $pakaiFotoSampul ? 'opacity-[0.15]' : 'opacity-28 animasi-nafas' }}"
        >
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-[2] opacity-[0.18] melayu-songket-gelap"
            style="-webkit-mask-image: radial-gradient(ellipse 74% 62% at 50% 48%, rgba(0,0,0,0.08) 0%, rgba(0,0,0,0.9) 76%, rgba(0,0,0,1) 100%); mask-image: radial-gradient(ellipse 74% 62% at 50% 48%, rgba(0,0,0,0.08) 0%, rgba(0,0,0,0.9) 76%, rgba(0,0,0,1) 100%);"
        ></div>

        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-[3] melayu-pendar-aura"
            style="background: radial-gradient(ellipse 76% 52% at 50% 45%, rgba(240,207,123,0.22) 0%, rgba(164,58,34,0.16) 46%, rgba(36,8,5,0.8) 100%);"
        ></div>

        {{-- Semburat Bunga Raya & Melati Melayu di Sudut Atas + Ukiran Awan Larat di Sudut Bawah --}}
        <img
            src="{{ $asetMelayu['bungaSudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-2 -left-1 w-24 sm:w-28 opacity-90 z-[6]"
        >
        <img
            src="{{ $asetMelayu['bungaSudut'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute top-2 -right-1 w-24 sm:w-28 -scale-x-100 opacity-90 z-[6]"
        >
        <img
            src="{{ $asetMelayu['sudutUkiran'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute bottom-3 left-3 w-16 sm:w-20 -scale-y-100 opacity-60 z-[6]"
        >
        <img
            src="{{ $asetMelayu['sudutUkiran'] }}"
            alt=""
            aria-hidden="true"
            decoding="async"
            class="pointer-events-none absolute bottom-3 right-3 w-16 sm:w-20 -scale-x-100 -scale-y-100 opacity-60 z-[6]"
        >

        {{-- Lis Tenun Songket Pucuk Rebung di Tepi Atas & Bawah --}}
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 top-0 h-3 opacity-95 z-[7]"
            style="background-image: url('{{ $asetMelayu['lisMelayu'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;"
        ></div>
        <div
            aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 bottom-0 h-3 opacity-95 z-[7]"
            style="background-image: url('{{ $asetMelayu['lisMelayu'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;"
        ></div>

        {{-- Bingkai Lengkung Balai Melayu Tipis di Sekeliling Sampul --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-3.5 inset-y-4 z-[12]">
            <div class="absolute inset-0 rounded-[1.6rem] border border-[#F0CF7B]/48"></div>
            <div class="absolute inset-[5px] rounded-[1.35rem] border border-[#D9A73E]/28"></div>
        </div>

        {{-- ClipPath Lengkung Balai Melayu Berlekuk (Serupa Bingkai Video Motion Melayu) --}}
        <svg aria-hidden="true" class="absolute w-0 h-0 overflow-hidden pointer-events-none" focusable="false">
            <defs>
                <clipPath id="melayu-balai-arch-clip" clipPathUnits="objectBoundingBox">
                    <path d="M 0.24,0.03 C 0.34,0.01 0.66,0.01 0.76,0.03 C 0.80,0.11 0.88,0.16 0.96,0.19 L 0.96,0.88 C 0.96,0.95 0.91,0.985 0.84,0.985 L 0.16,0.985 C 0.09,0.985 0.04,0.95 0.04,0.88 L 0.04,0.19 C 0.12,0.16 0.20,0.11 0.24,0.03 Z" />
                </clipPath>
            </defs>
        </svg>

        @if ($pakaiFotoSampul)
            <header class="relative z-20 shrink-0 flex flex-col items-center px-7 {{ $tampilBarDemo ? 'pt-5 sm:pt-6' : 'pt-6 sm:pt-7' }} pb-1 text-center text-[#FCF8F0] melayu-masuk-1">
                <div class="flex items-center justify-center">
                    <img
                        src="{{ $asetMelayu['rumahCrest'] }}"
                        alt=""
                        aria-hidden="true"
                        decoding="async"
                        class="w-28 sm:w-32 opacity-95 drop-shadow-[0_4px_12px_rgba(24,5,3,0.85)] animasi-ayun-3d"
                    >
                </div>

                <p class="mt-1 text-[8.5px] sm:text-[9px] font-semibold uppercase tracking-[0.34em] text-[#F0CF7B]">
                    {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                </p>

                <h1 class="mt-1 flex flex-wrap items-baseline justify-center gap-x-2 text-[#FFFDF8] drop-shadow-[0_4px_18px_rgba(24,5,3,0.88)]">
                    <span class="font-serif font-semibold text-[1.85rem] sm:text-[2.1rem] tracking-[0.06em] leading-[1.06]">
                        {{ $undangan->nama_panggilan_pria }}
                    </span>
                    <span class="font-kaligrafi font-normal text-[2.1rem] sm:text-[2.35rem] text-[#F0CF7B] leading-none">
                        &amp;
                    </span>
                    <span class="font-serif font-semibold text-[1.85rem] sm:text-[2.1rem] tracking-[0.06em] leading-[1.06]">
                        {{ $undangan->nama_panggilan_wanita }}
                    </span>
                </h1>

                <p class="mt-1 inline-flex items-center gap-2 text-[8.5px] sm:text-[9px] font-medium uppercase tracking-[0.26em] text-[#F5E6D0]">
                    <span class="w-1 h-1 rotate-45 bg-[#F0CF7B]"></span>
                    <span>{{ $tanggalLengkap }}</span>
                    <span class="w-1 h-1 rotate-45 bg-[#F0CF7B]"></span>
                </p>
            </header>

            {{-- Bingkai Lengkung Balai Melayu Berlekuk Ganda Emas Diraja --}}
            <div class="relative z-20 flex-1 min-h-0 w-full flex items-center justify-center px-6 pt-0 pb-6 [container-type:size] melayu-masuk-2">
                <div
                    class="relative mx-auto flex items-center justify-center"
                    style="width: min(67cqw, 246px, calc(89cqh * 0.72)); aspect-ratio: 246 / 338;"
                >
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -inset-4 rounded-[2.5rem] melayu-pendar-aura"
                        style="background: radial-gradient(ellipse at center, rgba(240,207,123,0.3) 0%, rgba(180,68,36,0.18) 54%, transparent 74%);"
                    ></div>

                    {{-- Garis Lengkung Balai Melayu Ganda Emas --}}
                    <svg aria-hidden="true" viewBox="0 0 260 360" preserveAspectRatio="none"
                        class="pointer-events-none absolute -inset-2 w-[calc(100%+16px)] h-[calc(100%+16px)] z-20 drop-shadow-[0_10px_24px_rgba(24,5,3,0.7)]">
                        <path d="M 62,11 C 88,3 172,3 198,11 C 208,38 228,56 249,68 L 249,318 C 249,342 236,354 218,354 L 42,354 C 24,354 11,342 11,318 L 11,68 C 32,56 52,38 62,11 Z"
                            fill="none" stroke="#F5DC93" stroke-width="2.4" />
                        <path d="M 68,20 C 92,12 168,12 192,20 C 201,44 220,61 240,73 L 240,313 C 240,334 229,345 213,345 L 47,345 C 31,345 20,334 20,313 L 20,73 C 40,61 59,44 68,20 Z"
                            fill="none" stroke="#D9A73E" stroke-width="1.2" stroke-dasharray="4 3" />
                        <polygon points="130,2 136,9 130,16 124,9" fill="#F5DC93" />
                    </svg>

                    <div class="relative w-full h-full bg-[#380D07] shadow-[0_24px_48px_rgba(22,4,2,0.82)]"
                        style="-webkit-clip-path: url(#melayu-balai-arch-clip); clip-path: url(#melayu-balai-arch-clip);">
                        <img
                            src="{{ $urlFotoSampul }}"
                            alt="Foto Sampul {{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                            fetchpriority="high"
                            decoding="sync"
                            class="w-full h-full object-cover object-[50%_20%] animasi-nafas"
                        >
                        <div
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-[#320B06]/78 via-[#320B06]/18 to-transparent"
                        ></div>
                    </div>

                    {{-- Medali Monogram Hijau Serumpun & Emas di Dasar Lengkung --}}
                    <div
                        aria-hidden="true"
                        class="pointer-events-none absolute -bottom-3 left-1/2 -translate-x-1/2 z-30 flex items-center justify-center px-4 py-1 rounded-full bg-gradient-to-r from-[#1A3B2A] via-[#234B36] to-[#1A3B2A] border border-[#F5DC93] ring-2 ring-[#380D07] shadow-[0_8px_18px_rgba(20,4,2,0.75)]"
                    >
                        <span class="font-serif text-[10px] font-bold tracking-[0.16em] text-[#F5DC93] leading-none whitespace-nowrap">
                            {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-sm text-[#FFFDF8] mx-[3px]">&amp;</span>{{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="relative z-20 shrink-0 px-7 pt-0 pb-14 sm:pb-16 text-center text-[#FCF8F0]">
                <div class="melayu-masuk-3 space-y-2.5">
                    {{-- Watikah Tamu Gading-Marun Berbingkai Emas & Berlian Sudut --}}
                    <div class="relative mx-auto max-w-[274px] rounded-2xl border border-[#F0CF7B]/70 bg-[#2E0A05]/82 backdrop-blur-sm px-5 py-2 text-[#FCF8F0] shadow-[0_14px_28px_-10px_rgba(18,4,2,0.85)]">
                        <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#F0CF7B]"></span>
                        <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#F0CF7B]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#F0CF7B]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#F0CF7B]"></span>
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[8px] font-medium uppercase tracking-[0.26em] text-[#F0CF7B]">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="mt-0.5 font-serif text-[1.24rem] sm:text-[1.35rem] font-semibold text-[#FFFDF8] leading-snug">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <div class="pt-0.5">
                        <button
                            type="button"
                            @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                            @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                            @click="bukaUndangan()"
                            class="melayu-tombol-diraja melayu-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full ring-1 ring-[#F5DC93]/70 ring-offset-2 ring-offset-[#380D07] px-8 py-2.5 text-[10.5px] sm:text-[11px] font-bold uppercase tracking-[0.22em] active:scale-[0.98] transition cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5 shrink-0 text-[#380D07]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="16" x="2" y="4" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                        </button>
                    </div>

                    <p class="text-[8.5px] italic text-[#F5E6D0]/82 tracking-wide max-w-[235px] mx-auto leading-snug">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @else
            <div class="relative z-20 flex-1 flex flex-col items-center justify-center px-8 pt-8 pb-24 text-center text-[#FCF8F0]">
                <div class="w-full max-w-[300px] space-y-5">
                    <div class="melayu-masuk-1 space-y-2">
                        <img
                            src="{{ $asetMelayu['rumahCrest'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="w-36 sm:w-40 mx-auto opacity-95 drop-shadow-[0_6px_16px_rgba(24,5,3,0.85)] animasi-ayun-3d"
                        >
                        <p class="pt-1 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#F0CF7B]">
                            {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                        </p>
                        <h1 class="font-serif text-[2.25rem] sm:text-[2.55rem] font-semibold tracking-[0.06em] leading-[1.08] text-[#FFFDF8] pt-0.5">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="block font-kaligrafi font-normal text-3xl text-[#F0CF7B] my-0.5">&amp;</span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h1>
                        <img
                            src="{{ $asetMelayu['ukiranPembatas'] }}"
                            alt=""
                            aria-hidden="true"
                            decoding="async"
                            class="mx-auto w-36 opacity-90"
                        >
                        <p class="text-[10px] font-medium uppercase tracking-[0.26em] text-[#F5E6D0]">
                            {{ $tanggalLengkap }}
                        </p>
                    </div>

                    <div class="melayu-masuk-2 pt-1">
                        <div class="relative mx-auto max-w-[274px] rounded-2xl border border-[#F0CF7B]/70 bg-[#2E0A05]/82 backdrop-blur-sm px-5 py-2 text-[#FCF8F0]">
                            <span aria-hidden="true" class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#F0CF7B]"></span>
                            <span aria-hidden="true" class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#F0CF7B]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#F0CF7B]"></span>
                            <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#F0CF7B]"></span>
                            <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                            <p class="text-[8px] font-medium uppercase tracking-[0.26em] text-[#F0CF7B]">
                                {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                            </p>
                            <p class="mt-0.5 font-serif text-[1.24rem] sm:text-[1.35rem] font-semibold text-[#FFFDF8] leading-snug">
                                {{ $namaTamu }}
                            </p>
                        </div>
                    </div>

                    <div class="melayu-masuk-3 space-y-2.5 pt-1">
                        <div>
                            <button
                                type="button"
                                @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                                @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                                @click="bukaUndangan()"
                                class="melayu-tombol-diraja melayu-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-8 py-2.5 text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] active:scale-[0.98] transition cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 shrink-0 text-[#380D07]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                                <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                            </button>
                        </div>

                        <p class="text-[9.5px] italic text-[#F5E6D0]/82 max-w-[235px] mx-auto leading-relaxed">
                            {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

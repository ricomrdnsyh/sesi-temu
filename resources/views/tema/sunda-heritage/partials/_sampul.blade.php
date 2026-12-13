@php
    $polaMegaMendungSunda = rawurlencode(
        '<svg xmlns="http://www.w3.org/2000/svg" width="120" height="64" viewBox="0 0 120 64" fill="none"><path d="M6 34 C14 22 28 22 34 30 C40 16 56 14 66 24 C74 14 90 16 96 28 C102 22 112 24 116 34 C108 42 96 42 90 36 C82 46 66 48 56 38 C46 48 30 46 22 36 C16 42 10 40 6 34 Z" stroke="#E7C87D" stroke-width="0.9" stroke-opacity="0.65"/><path d="M20 33 C26 27 36 27 40 32 C46 23 58 22 65 29 C72 22 84 24 89 32 C84 37 74 38 68 33 C60 40 48 40 42 33 C36 38 26 37 20 33 Z" stroke="#F3E5AB" stroke-width="0.65" stroke-opacity="0.45"/><circle cx="60" cy="8" r="1.1" fill="#E7C87D" fill-opacity="0.45"/><circle cx="0" cy="56" r="1.1" fill="#E7C87D" fill-opacity="0.45"/><circle cx="120" cy="56" r="1.1" fill="#E7C87D" fill-opacity="0.45"/></svg>',
    );
@endphp

<section data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;" :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''">
    <div
        class="relative w-full h-full flex flex-col justify-between overflow-hidden {{ $pakaiFotoSampul ? 'bg-gradient-to-b from-[#3A1012] via-[#4C1719] to-[#22080A]' : 'bg-[#2C090B]' }}">
        @if ($pakaiFotoSampul)
            {{-- Siluet lembut Gapura Priangan & tenunan motif Mega Mendung emas di tepian kanvas marun --}}
            <img src="{{ $asetSunda['gapura'] }}" alt="" aria-hidden="true" decoding="async"
                class="pointer-events-none absolute inset-0 w-full h-full object-cover object-top opacity-[0.12] mix-blend-luminosity scale-[1.03]">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[2] opacity-[0.22]"
                style="background-image: url(&quot;data:image/svg+xml,{{ $polaMegaMendungSunda }}&quot;); background-size: 112px 60px; background-repeat: repeat; -webkit-mask-image: radial-gradient(ellipse 62% 54% at 50% 47%, rgba(0,0,0,0.12) 0%, rgba(0,0,0,0.88) 76%, rgba(0,0,0,1) 100%); mask-image: radial-gradient(ellipse 62% 54% at 50% 47%, rgba(0,0,0,0.12) 0%, rgba(0,0,0,0.88) 76%, rgba(0,0,0,1) 100%);">
            </div>

            {{-- Pendar cahaya kancana hangat di belakang bingkai medali Priangan --}}
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3] sunda-pendar-emas"
                style="background: radial-gradient(ellipse 74% 48% at 50% 47%, rgba(235,202,126,0.28) 0%, rgba(182,126,52,0.12) 44%, rgba(30,7,8,0.46) 100%);">
            </div>

            {{-- Ronce Melati Priangan menjuntai halus mengapit kubah lengkung atas --}}
            <svg aria-hidden="true" viewBox="0 0 64 176"
                class="pointer-events-none absolute top-4 left-4 sm:left-5 w-10 sm:w-11 opacity-85 z-[11] sunda-sampul-melati-kiri drop-shadow-[0_4px_10px_rgba(24,6,6,0.6)]"
                fill="none">
                <path d="M18 0 C16 44 22 92 17 148" stroke="#E7C87D" stroke-width="1" stroke-opacity="0.85" />
                <path d="M36 0 C38 30 33 64 36 104" stroke="#E7C87D" stroke-width="0.85" stroke-opacity="0.65" />
                <g fill="#FFFDF8" stroke="#C59B43" stroke-width="0.55">
                    <circle cx="18" cy="18" r="3.6" />
                    <circle cx="17" cy="36" r="3.3" />
                    <circle cx="19" cy="54" r="3.7" />
                    <circle cx="18" cy="72" r="3.3" />
                    <circle cx="19" cy="90" r="3.6" />
                    <circle cx="18" cy="108" r="3.2" />
                    <circle cx="17" cy="126" r="3.4" />
                    <circle cx="36" cy="22" r="3" />
                    <circle cx="35" cy="40" r="2.8" />
                    <circle cx="36" cy="58" r="3" />
                    <circle cx="35" cy="76" r="2.8" />
                </g>
                <path d="M13 142 L17 162 L21 142 Z" fill="#E7C87D" />
                <path d="M33 98 L36 113 L39 98 Z" fill="#E7C87D" fill-opacity="0.85" />
            </svg>
            <svg aria-hidden="true" viewBox="0 0 64 176"
                class="pointer-events-none absolute top-4 right-4 sm:right-5 w-10 sm:w-11 opacity-85 z-[11] sunda-sampul-melati-kanan drop-shadow-[0_4px_10px_rgba(24,6,6,0.6)]"
                fill="none">
                <path d="M18 0 C16 44 22 92 17 148" stroke="#E7C87D" stroke-width="1" stroke-opacity="0.85" />
                <path d="M36 0 C38 30 33 64 36 104" stroke="#E7C87D" stroke-width="0.85" stroke-opacity="0.65" />
                <g fill="#FFFDF8" stroke="#C59B43" stroke-width="0.55">
                    <circle cx="18" cy="18" r="3.6" />
                    <circle cx="17" cy="36" r="3.3" />
                    <circle cx="19" cy="54" r="3.7" />
                    <circle cx="18" cy="72" r="3.3" />
                    <circle cx="19" cy="90" r="3.6" />
                    <circle cx="18" cy="108" r="3.2" />
                    <circle cx="17" cy="126" r="3.4" />
                    <circle cx="36" cy="22" r="3" />
                    <circle cx="35" cy="40" r="2.8" />
                    <circle cx="36" cy="58" r="3" />
                    <circle cx="35" cy="76" r="2.8" />
                </g>
                <path d="M13 142 L17 162 L21 142 Z" fill="#E7C87D" />
                <path d="M33 98 L36 113 L39 98 Z" fill="#E7C87D" fill-opacity="0.85" />
            </svg>

            {{-- Rangkaian mawar marun & anggrek putih Priangan membingkai dasar sampul --}}
            <img src="{{ $asetSunda['bungaDepan'] }}" alt="" aria-hidden="true" decoding="async"
                class="pointer-events-none absolute -bottom-3 inset-x-0 w-full opacity-[0.44] z-[6]"
                style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.68) 46%, rgba(0,0,0,0.96) 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.68) 46%, rgba(0,0,0,0.96) 100%);">
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-36 z-[6]"
                style="background: radial-gradient(ellipse 74% 88% at 50% 100%, rgba(30,7,8,0.88) 0%, rgba(36,10,12,0.48) 54%, transparent 100%);">
            </div>

            {{-- Bingkai luar Kubah Lengkung Priangan ganda (khas Sunda, berbeda dari bingkai persegi) --}}
            <div aria-hidden="true"
                class="pointer-events-none absolute inset-3 sm:inset-3.5 rounded-t-[10rem] rounded-b-[1.5rem] border border-[#E7C87D]/48 z-[12]">
                <div class="absolute inset-[5px] rounded-t-[9.6rem] rounded-b-[1.2rem] border border-[#E7C87D]/20">
                </div>
                <span
                    class="absolute -top-[3.5px] left-1/2 -translate-x-1/2 w-2 h-2 rotate-45 bg-[#3A1012] border border-[#F3E5AB]"></span>
                <span class="absolute bottom-3 left-3 w-1.5 h-1.5 rotate-45 bg-[#E7C87D]/80"></span>
                <span class="absolute bottom-3 right-3 w-1.5 h-1.5 rotate-45 bg-[#E7C87D]/80"></span>
            </div>
        @else
            <img src="{{ $urlFotoLatar }}" alt="Sampul Sunda Kancana" fetchpriority="high" decoding="sync"
                class="absolute inset-0 w-full h-full object-cover object-center animasi-nafas">

            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                style="background: linear-gradient(180deg, rgba(42,11,13,0.68) 0%, rgba(62,20,22,0.44) 42%, rgba(44,13,15,0.60) 72%, rgba(24,6,7,0.92) 100%);">
            </div>

            {{-- Tenunan Mega Mendung emas halus di bagian langit atas sampul --}}
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[48%] z-[6] opacity-[0.24]"
                style="background-image: url(&quot;data:image/svg+xml,{{ $polaMegaMendungSunda }}&quot;); background-size: 112px 60px; background-repeat: repeat; -webkit-mask-image: linear-gradient(180deg, rgba(0,0,0,0.95) 0%, rgba(0,0,0,0.5) 56%, transparent 100%); mask-image: linear-gradient(180deg, rgba(0,0,0,0.95) 0%, rgba(0,0,0,0.5) 56%, transparent 100%);">
            </div>

            <div aria-hidden="true"
                class="pointer-events-none absolute inset-3 sm:inset-3.5 rounded-t-[10rem] rounded-b-[1.5rem] border border-[#E7C87D]/48 z-[10]">
                <div class="absolute inset-[5px] rounded-t-[9.6rem] rounded-b-[1.2rem] border border-[#E7C87D]/20">
                </div>
                <span
                    class="absolute -top-[3.5px] left-1/2 -translate-x-1/2 w-2 h-2 rotate-45 bg-[#3A1012] border border-[#F3E5AB]"></span>

                {{-- Mahkota Ukiran Lengkung Kancana di puncak kubah sampul --}}
                <svg viewBox="0 0 160 28" fill="none"
                    class="absolute top-3 left-1/2 -translate-x-1/2 w-36 sm:w-40 text-[#E7C87D]/82">
                    <path d="M12 24 C34 22 52 12 80 5 C108 12 126 22 148 24" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" />
                    <path d="M32 25 C50 22 62 15 80 11 C98 15 110 22 128 25" stroke="#F3E5AB" stroke-width="0.75" stroke-opacity="0.65" stroke-linecap="round" />
                    <polygon points="80,1 84.5,5.5 80,10 75.5,5.5" fill="#F3E5AB" />
                    <circle cx="12" cy="24" r="1.6" fill="currentColor" />
                    <circle cx="148" cy="24" r="1.6" fill="currentColor" />
                </svg>
            </div>

            {{-- Ronce Melati Priangan menjuntai di sudut kiri & kanan atas --}}
            <svg aria-hidden="true" viewBox="0 0 64 176"
                class="pointer-events-none absolute top-4 left-4 sm:left-5 w-9 sm:w-10 opacity-90 z-[13] sunda-sampul-melati-kiri drop-shadow-[0_4px_10px_rgba(24,6,6,0.6)]"
                fill="none">
                <path d="M18 0 C16 44 22 92 17 148" stroke="#E7C87D" stroke-width="1" stroke-opacity="0.85" />
                <path d="M36 0 C38 30 33 64 36 104" stroke="#E7C87D" stroke-width="0.85" stroke-opacity="0.65" />
                <g fill="#FFFDF8" stroke="#C59B43" stroke-width="0.55">
                    <circle cx="18" cy="18" r="3.6" /><circle cx="17" cy="36" r="3.3" /><circle cx="19" cy="54" r="3.7" /><circle cx="18" cy="72" r="3.3" /><circle cx="19" cy="90" r="3.6" /><circle cx="18" cy="108" r="3.2" /><circle cx="17" cy="126" r="3.4" />
                    <circle cx="36" cy="22" r="3" /><circle cx="35" cy="40" r="2.8" /><circle cx="36" cy="58" r="3" /><circle cx="35" cy="76" r="2.8" />
                </g>
                <path d="M13 142 L17 162 L21 142 Z" fill="#E7C87D" />
                <path d="M33 98 L36 113 L39 98 Z" fill="#E7C87D" fill-opacity="0.85" />
            </svg>
            <svg aria-hidden="true" viewBox="0 0 64 176"
                class="pointer-events-none absolute top-4 right-4 sm:right-5 w-9 sm:w-10 opacity-90 z-[13] sunda-sampul-melati-kanan drop-shadow-[0_4px_10px_rgba(24,6,6,0.6)]"
                fill="none">
                <path d="M18 0 C16 44 22 92 17 148" stroke="#E7C87D" stroke-width="1" stroke-opacity="0.85" />
                <path d="M36 0 C38 30 33 64 36 104" stroke="#E7C87D" stroke-width="0.85" stroke-opacity="0.65" />
                <g fill="#FFFDF8" stroke="#C59B43" stroke-width="0.55">
                    <circle cx="18" cy="18" r="3.6" /><circle cx="17" cy="36" r="3.3" /><circle cx="19" cy="54" r="3.7" /><circle cx="18" cy="72" r="3.3" /><circle cx="19" cy="90" r="3.6" /><circle cx="18" cy="108" r="3.2" /><circle cx="17" cy="126" r="3.4" />
                    <circle cx="36" cy="22" r="3" /><circle cx="35" cy="40" r="2.8" /><circle cx="36" cy="58" r="3" /><circle cx="35" cy="76" r="2.8" />
                </g>
                <path d="M13 142 L17 162 L21 142 Z" fill="#E7C87D" />
                <path d="M33 98 L36 113 L39 98 Z" fill="#E7C87D" fill-opacity="0.85" />
            </svg>

            <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[10]"
                style="background: radial-gradient(ellipse 74% 48% at 50% 44%, rgba(30,7,8,0.36) 0%, transparent 100%);">
            </div>

            <img src="{{ $asetSunda['bungaDepan'] }}" alt="" aria-hidden="true" decoding="async"
                class="pointer-events-none absolute -bottom-2 inset-x-0 w-full opacity-90 drop-shadow-[0_-8px_18px_rgba(24,6,6,0.55)] z-[13]">
        @endif

        @include('komponen-undangan.lapisan-motion', [
            'efekMotion' => 'melati-burung',
            'konteks' => 'sampul',
        ])

        @if ($pakaiFotoSampul)
            {{-- Header Priangan di bawah puncak lengkung kubah --}}
            <header
                class="relative z-20 shrink-0 flex flex-col items-center px-8 {{ $tampilBarDemo ? 'pt-6 sm:pt-7' : 'pt-7 sm:pt-8' }} pb-1 text-center text-[#FFFBF4] sunda-sampul-masuk-1">
                <img src="{{ $asetSunda['siger'] }}" alt="" aria-hidden="true" decoding="async"
                    class="w-12 sm:w-13 opacity-95 drop-shadow-[0_5px_14px_rgba(24,6,6,0.78)] animasi-ayun-3d">

                <p class="mt-1 text-[8px] sm:text-[8.5px] font-semibold uppercase tracking-[0.34em] text-[#F3E5AB]/92">
                    {{ $undangan->teksKustom('sampul_judul', 'Sampurasun • Walimatul Ursy') }}
                </p>

                <h1
                    class="mt-0.5 flex flex-wrap items-baseline justify-center gap-x-2 text-[#FFFBF4] drop-shadow-[0_4px_18px_rgba(24,6,6,0.82)]">
                    <span
                        class="font-kaligrafi font-normal text-[2.2rem] sm:text-[2.5rem] tracking-[0.01em] leading-[1.1]">
                        {{ $undangan->nama_panggilan_pria }}
                    </span>
                    <span class="italic font-normal text-[1.7rem] sm:text-[1.95rem] text-[#E7C87D] leading-none px-0.5"
                        style="font-family: 'Marcellus', Georgia, serif;">
                        &amp;
                    </span>
                    <span
                        class="font-kaligrafi font-normal text-[2.2rem] sm:text-[2.5rem] tracking-[0.01em] leading-[1.1]">
                        {{ $undangan->nama_panggilan_wanita }}
                    </span>
                </h1>

                <p
                    class="mt-1 inline-flex items-center gap-2 text-[8.5px] sm:text-[9px] font-medium uppercase tracking-[0.28em] text-[#F3E5AB]/84">
                    <span class="w-1 h-1 rotate-45 bg-[#E7C87D]"></span>
                    <span>{{ $tanggalLengkap }}</span>
                    <span class="w-1 h-1 rotate-45 bg-[#E7C87D]"></span>
                </p>
            </header>

            {{-- Potret Mempelai di dalam Bingkai Oval Ukiran Priangan & Mega Mendung Asli --}}
            <div
                class="relative z-20 flex-1 min-h-0 w-full flex items-center justify-center px-6 pt-0 pb-6 [container-type:size] sunda-sampul-masuk-2">
                <div class="relative mx-auto flex items-center justify-center"
                    style="width: min(78cqw, 268px, calc(92cqh * 0.748)); aspect-ratio: 780 / 1043;">
                    {{-- Pendar hangat emas di belakang bingkai ukiran Priangan --}}
                    <div aria-hidden="true"
                        class="pointer-events-none absolute -inset-4 rounded-[50%] sunda-pendar-emas"
                        style="background: radial-gradient(ellipse at center, rgba(235,202,126,0.4) 0%, rgba(197,155,67,0.12) 54%, transparent 74%);">
                    </div>

                    {{-- Potret oval presisi di dalam bingkai ukiran Priangan --}}
                    <div
                        class="absolute inset-x-[13.5%] inset-y-[8.5%] rounded-[50%] overflow-hidden bg-[#290B0C] shadow-[0_24px_48px_-10px_rgba(20,5,5,0.88)]">
                        <img src="{{ $urlFotoSampul }}"
                            alt="Sampul {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                            fetchpriority="high" decoding="sync"
                            class="w-full h-full object-cover object-[50%_22%] animasi-nafas">
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-0 rounded-[50%] shadow-[inset_0_0_24px_rgba(32,9,10,0.42)]">
                        </div>
                    </div>

                    {{-- Bingkai ukiran emas Priangan dengan 4 awan Mega Mendung --}}
                    <img src="{{ $asetSunda['bingkaiPriangan'] }}" alt="" aria-hidden="true"
                        decoding="async"
                        class="pointer-events-none relative z-10 w-full h-full object-contain drop-shadow-[0_14px_26px_rgba(20,5,5,0.72)]">

                    {{-- Medali bulat segel inisial mempelai di dasar bingkai ukiran --}}
                    <div aria-hidden="true"
                        class="pointer-events-none absolute -bottom-2.5 left-1/2 -translate-x-1/2 z-30 flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-b from-[#5A1B1E] to-[#280A0B] border-[1.5px] border-[#E7C87D] ring-2 ring-[#3A1012]/90 shadow-[0_8px_18px_rgba(20,5,5,0.85)]">
                        <span class="text-[10px] font-normal tracking-[0.06em] text-[#F5DFAA] leading-none"
                            style="font-family: 'Marcellus', Georgia, serif;">{{ $undangan->inisialPria() }}<span
                                class="font-kaligrafi text-[#E7C87D] mx-[1px]">&amp;</span>{{ $undangan->inisialWanita() }}</span>
                    </div>
                </div>
            </div>

            {{-- Blok Plakat Tamu & Tombol Kancana Emas --}}
            <div class="relative z-20 shrink-0 px-7 pt-0 pb-14 sm:pb-16 text-center text-[#FAF4E8]">
                <div class="sunda-sampul-masuk-3 space-y-2.5">
                    <div
                        class="relative mx-auto max-w-[274px] rounded-xl border border-[#E7C87D]/36 bg-[#240809]/62 px-5 py-2 shadow-[0_10px_24px_-10px_rgba(20,5,5,0.75)]">
                        <span aria-hidden="true"
                            class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E7C87D]/78"></span>
                        <span aria-hidden="true"
                            class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E7C87D]/78"></span>
                        <span aria-hidden="true"
                            class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E7C87D]/78"></span>
                        <span aria-hidden="true"
                            class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E7C87D]/78"></span>
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[8px] font-medium uppercase tracking-[0.26em] text-[#E7C87D]/88">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p class="mt-0.5 text-[1.22rem] sm:text-[1.32rem] font-normal tracking-[0.02em] text-[#FFFDF8] leading-snug drop-shadow-[0_2px_10px_rgba(24,6,6,0.75)]"
                            style="font-family: 'Marcellus', Georgia, serif;">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <div class="pt-0.5">
                        <button type="button" @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                            @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                            @click="bukaUndangan()"
                            class="sunda-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#BE9239] via-[#F2DC9B] to-[#C69A42] border border-[#FFF7D8]/75 ring-1 ring-[#E7C87D]/38 ring-offset-2 ring-offset-[#24090A] px-8 py-2.5 text-[10.5px] sm:text-[11px] font-bold uppercase tracking-[0.22em] text-[#381112] shadow-[0_14px_30px_-8px_rgba(231,200,125,0.48)] hover:brightness-105 active:scale-[0.98] transition cursor-pointer">
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                            <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                        </button>
                    </div>

                    <p
                        class="text-[8.5px] italic text-[#FAF4E8]/74 tracking-wide max-w-[235px] mx-auto leading-snug pt-0.5 drop-shadow-[0_1px_6px_rgba(24,6,6,0.85)]">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @else
            <div
                class="relative z-20 flex-1 flex flex-col items-center justify-center px-8 pt-8 pb-28 text-center text-[#FAF4E8]">
                <div class="w-full max-w-[300px] space-y-5">
                    <div class="sunda-sampul-masuk-1 space-y-1.5">
                        <img src="{{ $asetSunda['siger'] }}" alt="" aria-hidden="true" decoding="async"
                            class="w-12 sm:w-13 mx-auto opacity-95 drop-shadow-[0_4px_14px_rgba(20,5,5,0.85)] animasi-ayun-3d">
                        <p
                            class="pt-1 font-serif italic font-medium text-[1.2rem] sm:text-[1.35rem] tracking-[0.06em] leading-none text-[#F3E5AB] drop-shadow-[0_2px_10px_rgba(20,5,5,0.8)]">
                            {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
                        </p>
                        <h1
                            class="font-serif text-[2.35rem] sm:text-[2.65rem] font-semibold tracking-[0.04em] leading-[1.06] text-[#FAF4E8] drop-shadow-[0_4px_16px_rgba(20,5,5,0.85)] pt-0.5">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="block font-kaligrafi font-normal text-2xl text-[#E7C87D] my-0.5">&amp;</span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h1>
                        <div aria-hidden="true"
                            class="mx-auto my-2 h-px w-12 bg-gradient-to-r from-transparent via-[#F3E5AB]/75 to-transparent">
                        </div>
                        <p class="text-[10px] font-medium uppercase tracking-[0.26em] text-[#FAF4E8]/92 drop-shadow">
                            {{ $tanggalLengkap }}
                        </p>
                    </div>

                    <div class="sunda-sampul-masuk-2 pt-1">
                        <div
                            class="relative mx-auto max-w-[274px] rounded-xl border border-[#E7C87D]/36 bg-[#240809]/62 px-5 py-2 shadow-[0_10px_24px_-10px_rgba(20,5,5,0.75)]">
                            <span aria-hidden="true"
                                class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E7C87D]/78"></span>
                            <span aria-hidden="true"
                                class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E7C87D]/78"></span>
                            <span aria-hidden="true"
                                class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E7C87D]/78"></span>
                            <span aria-hidden="true"
                                class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E7C87D]/78"></span>
                            <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                            <p class="text-[8px] font-medium uppercase tracking-[0.26em] text-[#E7C87D]/88">
                                {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                            </p>
                            <p class="mt-0.5 text-[1.22rem] sm:text-[1.32rem] font-normal tracking-[0.02em] text-[#FFFDF8] leading-snug drop-shadow-[0_2px_10px_rgba(24,6,6,0.75)]"
                                style="font-family: 'Marcellus', Georgia, serif;">
                                {{ $namaTamu }}
                            </p>
                        </div>
                    </div>

                    <div class="sunda-sampul-masuk-3 pt-1 space-y-2.5">
                        <div>
                            <button type="button" @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                                @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                                @click="bukaUndangan()"
                                class="sunda-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#BE9239] via-[#F2DC9B] to-[#C69A42] border border-[#FFF7D8]/75 px-8 py-2.5 text-[10.5px] sm:text-[11px] font-bold uppercase tracking-[0.22em] text-[#381112] shadow-[0_14px_30px_-8px_rgba(0,0,0,0.75)] hover:brightness-105 active:scale-[0.98] transition cursor-pointer">
                                <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2" />
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                </svg>
                                <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                            </button>
                        </div>

                        <p
                            class="text-[8.5px] italic text-[#FAF4E8]/74 tracking-wide max-w-[235px] mx-auto leading-snug drop-shadow-[0_1px_6px_rgba(24,6,6,0.85)]">
                            {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

<section data-transisi-sampul="fade-halus"
    class="tirai-fade-halus tirai-gulir-atas fixed inset-0 mx-auto h-dvh w-full lg:w-[460px] xl:w-[490px] z-40 {{ $tampilBarDemo ? 'pt-28 sm:pt-20 lg:pt-14' : '' }}"
    style="height: 100dvh;" :class="undanganTerbuka ? 'tirai-terbuka pointer-events-none' : ''">
    <div
        class="relative w-full h-full flex flex-col justify-between overflow-hidden {{ $pakaiFotoSampul ? 'bg-gradient-to-b from-[#1E0F08] via-[#2B160C] to-[#120804]' : 'bg-[#1D0F08]' }}">
        @if ($pakaiFotoSampul)
            {{-- Siluet lembut pendopo Joglo & Batik Kawung Sogan menyelimuti tepian kanvas Keraton --}}
            <img src="{{ $asetJawa['latarJoglo'] }}" alt="" aria-hidden="true" decoding="async"
                class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.11] mix-blend-luminosity">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[2] opacity-[0.22]"
                style="background-image: url('{{ $asetJawa['batikLatar'] }}'); background-size: 220px auto; background-repeat: repeat; -webkit-mask-image: radial-gradient(ellipse 62% 54% at 50% 47%, rgba(0,0,0,0.14) 0%, rgba(0,0,0,0.88) 76%, rgba(0,0,0,1) 100%); mask-image: radial-gradient(ellipse 62% 54% at 50% 47%, rgba(0,0,0,0.14) 0%, rgba(0,0,0,0.88) 76%, rgba(0,0,0,1) 100%);">
            </div>

            {{-- Pendar cahaya teplok hangat di balik gapura potret --}}
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3] jawa-pendar-emas"
                style="background: radial-gradient(ellipse 74% 48% at 50% 47%, rgba(226,186,104,0.26) 0%, rgba(168,118,46,0.10) 44%, rgba(18,8,4,0.45) 100%);">
            </div>

            {{-- Ranting daun emas halus di kedua sudut atas --}}
            <img src="{{ $asetJawa['daunSudut'] }}" alt="" aria-hidden="true" decoding="async"
                class="pointer-events-none absolute -top-1 -left-1 w-24 sm:w-28 opacity-55 z-[6]">
            <img src="{{ $asetJawa['daunSudut'] }}" alt="" aria-hidden="true" decoding="async"
                class="pointer-events-none absolute -top-1 -right-1 w-24 sm:w-28 -scale-x-100 opacity-55 z-[6]">

            {{-- Rangkaian bunga melati & mawar sogan halus membingkai sudut bawah sampul --}}
            <img src="{{ $asetJawa['bungaDepan'] }}" alt="" aria-hidden="true" decoding="async"
                class="pointer-events-none absolute -bottom-3 inset-x-0 w-full opacity-[0.34] z-[6]"
                style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.68) 48%, rgba(0,0,0,0.95) 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.68) 48%, rgba(0,0,0,0.95) 100%);">
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-32 z-[6]"
                style="background: radial-gradient(ellipse 72% 85% at 50% 100%, rgba(16,7,3,0.86) 0%, rgba(18,8,4,0.42) 55%, transparent 100%);">
            </div>

            {{-- Lis tipis Batik Kawung Sogan di tepi bawah sebagai aksen khas Kedaton --}}
            <div aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 bottom-0 h-2.5 opacity-60 z-[7] border-t border-[#E6C987]/30"
                style="background-image: url('{{ $asetJawa['kawungSogan'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
            </div>
        @else
            <img src="{{ $asetJawa['latarJoglo'] }}" alt="Sampul Jawa Kedaton" fetchpriority="high" decoding="sync"
                class="absolute inset-0 w-full h-full object-cover object-center animasi-nafas">

            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                style="background: linear-gradient(180deg, rgba(36,19,11,0.72) 0%, rgba(48,27,16,0.54) 40%, rgba(34,18,10,0.68) 72%, rgba(20,10,5,0.94) 100%);">
            </div>

            {{-- Lapisan Batik Kawung Sogan halus di zona bawah untuk mode tanpa foto --}}
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-[48%] z-[6] opacity-[0.14]"
                style="background-image: url('{{ $asetJawa['batikLatar'] }}'); background-size: 250px auto; background-repeat: repeat; -webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 42%, rgba(0,0,0,0.94) 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 42%, rgba(0,0,0,0.94) 100%);">
            </div>
        @endif

        {{-- Bingkai ganda prada emas proporsional dengan ukiran sudut Keraton --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-3 sm:inset-3.5 z-[12]">
            <div class="absolute inset-0 rounded-[1.15rem] border border-[#E6C987]/38"></div>
            <div class="absolute inset-[5px] rounded-[0.88rem] border border-[#E6C987]/18"></div>

            @foreach (['-top-[1px] -left-[1px]', '-top-[1px] -right-[1px] -scale-x-100', '-bottom-[1px] -left-[1px] -scale-y-100', '-bottom-[1px] -right-[1px] -scale-x-100 -scale-y-100'] as $posisiSudut)
                <svg class="absolute {{ $posisiSudut }} w-7 h-7 text-[#E8CA83]/85" viewBox="0 0 32 32" fill="none">
                    <path d="M 2 22 L 2 8 C 2 4.5 4.5 2 8 2 L 22 2" stroke="currentColor" stroke-width="1.35"
                        stroke-linecap="round" />
                    <path d="M 6 16 L 6 10 C 6 7.8 7.8 6 10 6 L 16 6" stroke="currentColor" stroke-width="0.85"
                        stroke-opacity="0.7" stroke-linecap="round" />
                    <polygon points="9.5,7.2 11.8,9.5 9.5,11.8 7.2,9.5" fill="currentColor" />
                </svg>
            @endforeach
        </div>

        @if (!$pakaiFotoSampul)
            <img src="{{ $asetJawa['daunSudut'] }}" alt="" aria-hidden="true" decoding="async"
                class="pointer-events-none absolute top-0 left-0 w-20 sm:w-24 opacity-45 z-[13]">
            <img src="{{ $asetJawa['daunSudut'] }}" alt="" aria-hidden="true" decoding="async"
                class="pointer-events-none absolute top-0 right-0 w-20 sm:w-24 -scale-x-100 opacity-45 z-[13]">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[10]"
                style="background: radial-gradient(ellipse 76% 50% at 50% 44%, rgba(24,12,6,0.40) 0%, transparent 100%);">
            </div>
            <img src="{{ $asetJawa['bungaDepan'] }}" alt="" aria-hidden="true" decoding="async"
                class="pointer-events-none absolute -bottom-1 inset-x-0 w-full opacity-88 z-[13]">
        @endif

        {{-- Partikel debu emas halus --}}
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 overflow-hidden z-[13] {{ $pakaiFotoSampul ? 'opacity-55' : 'opacity-35' }}">
            @foreach ([['bottom: 22%; left: 10%;', 'w-1 h-1', '0.4s'], ['bottom: 38%; right: 10%;', 'w-1.5 h-1.5', '1.6s'], ['bottom: 62%; left: 11%;', 'w-1 h-1', '2.5s'], ['top: 28%; right: 12%;', 'w-1 h-1', '1.1s']] as [$posisi, $ukuran, $jeda])
                <span
                    class="absolute rounded-full {{ $ukuran }} bg-[#F3E5AB]/90 shadow-[0_0_8px_rgba(215,187,131,0.75)] animasi-debu-emas"
                    style="{{ $posisi }} animation-delay: {{ $jeda }};"></span>
            @endforeach
        </div>

        @if ($pakaiFotoSampul)
            {{-- Header Keraton: Crest Gunungan tunggal, tajuk & nama mempelai keemasan --}}
            <header
                class="relative z-20 shrink-0 flex flex-col items-center px-7 {{ $tampilBarDemo ? 'pt-5 sm:pt-6' : 'pt-6 sm:pt-7' }} pb-1 text-center text-[#FFFBF4] jawa-masuk-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#E6C987]/75"></span>
                    <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#F3E5AB]/90"></span>
                    <img src="{{ $asetJawa['gunungan'] }}" alt="" aria-hidden="true" decoding="async"
                        class="w-7 sm:w-8 opacity-95 drop-shadow-[0_4px_12px_rgba(10,4,2,0.75)] jawa-ayun-halus">
                    <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#F3E5AB]/90"></span>
                    <span aria-hidden="true"
                        class="h-px w-10 bg-gradient-to-l from-transparent to-[#E6C987]/75"></span>
                </div>

                <p
                    class="mt-1.5 text-[8.5px] sm:text-[9px] font-semibold uppercase tracking-[0.38em] text-[#E6C987]/92">
                    {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                </p>

                <h1
                    class="mt-0.5 flex flex-wrap items-baseline justify-center gap-x-2 text-[#FFFBF2] drop-shadow-[0_4px_18px_rgba(10,4,2,0.78)]">
                    <span
                        class="font-kaligrafi font-normal text-[2.2rem] sm:text-[2.5rem] tracking-[0.01em] leading-[1.1]">
                        {{ $undangan->nama_panggilan_pria }}
                    </span>
                    <span
                        class="font-serif italic font-semibold text-[1.75rem] sm:text-[2rem] text-[#E8CA83] leading-none">
                        &amp;
                    </span>
                    <span
                        class="font-kaligrafi font-normal text-[2.2rem] sm:text-[2.5rem] tracking-[0.01em] leading-[1.1]">
                        {{ $undangan->nama_panggilan_wanita }}
                    </span>
                </h1>

                <p
                    class="mt-1 inline-flex items-center gap-2 text-[8.5px] sm:text-[9px] font-medium uppercase tracking-[0.28em] text-[#F3E5AB]/82">
                    <span class="w-1 h-1 rotate-45 bg-[#D7BB83]"></span>
                    <span>{{ $tanggalLengkap }}</span>
                    <span class="w-1 h-1 rotate-45 bg-[#D7BB83]"></span>
                </p>
            </header>

            {{-- Potret Mempelai di dalam Gapura Lengkung Keraton Prada Emas --}}
            <div
                class="relative z-20 flex-1 min-h-0 w-full flex items-center justify-center px-6 pt-0 pb-6 [container-type:size] jawa-masuk-2">
                <div class="relative mx-auto flex items-center justify-center"
                    style="width: min(76cqw, 260px, calc(90cqh * 0.74)); aspect-ratio: 3 / 4.05;">
                    {{-- Pendar hangat emas di belakang lengkung gapura --}}
                    <div aria-hidden="true"
                        class="pointer-events-none absolute -inset-5 rounded-t-[150px] rounded-b-[2rem] jawa-pendar-emas"
                        style="background: radial-gradient(ellipse at center, rgba(232,202,131,0.38) 0%, rgba(196,150,68,0.11) 52%, transparent 74%);">
                    </div>

                    {{-- Garis lengkung luar prada emas + mahkota wajik di puncak --}}
                    <div aria-hidden="true"
                        class="pointer-events-none absolute -inset-[7px] rounded-t-[137px] rounded-b-[1.5rem] border border-[#E6C987]/50">
                        <svg class="absolute -top-[11px] left-1/2 -translate-x-1/2 w-12 h-5 text-[#F3E5AB] drop-shadow-[0_2px_6px_rgba(12,5,2,0.75)]"
                            viewBox="0 0 64 24" fill="none">
                            <path d="M 6 19 C 16 14 24 12 32 4 C 40 12 48 14 58 19" stroke="currentColor"
                                stroke-width="1.2" stroke-linecap="round" stroke-opacity="0.85" />
                            <polygon points="32,3 36.5,8.5 32,14 27.5,8.5" fill="#2A150B" stroke="currentColor"
                                stroke-width="1.2" />
                            <circle cx="32" cy="8.5" r="1.4" fill="currentColor" />
                        </svg>
                        <span
                            class="absolute top-[42%] -left-[3.5px] w-1.5 h-1.5 rotate-45 bg-[#2A150B] border border-[#F3E5AB]/85"></span>
                        <span
                            class="absolute top-[42%] -right-[3.5px] w-1.5 h-1.5 rotate-45 bg-[#2A150B] border border-[#F3E5AB]/85"></span>
                    </div>

                    {{-- Bingkai utama gapura logam prada emas dengan bingkai dalam sogan --}}
                    <div
                        class="relative w-full h-full rounded-t-[130px] rounded-b-[1.15rem] p-[2.5px] bg-gradient-to-b from-[#FAF0C8] via-[#CFA44E] to-[#8C6120] shadow-[0_24px_48px_-10px_rgba(0,0,0,0.86),0_0_28px_-6px_rgba(218,178,96,0.3)]">
                        <div class="w-full h-full rounded-t-[127.5px] rounded-b-[1rem] bg-[#1A0B05] p-[3px]">
                            <div
                                class="relative w-full h-full rounded-t-[124.5px] rounded-b-[0.82rem] overflow-hidden ring-1 ring-[#F3E5AB]/30">
                                <img src="{{ $urlFotoSampul }}"
                                    alt="Foto Sampul {{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                                    fetchpriority="high" decoding="sync"
                                    class="w-full h-full object-cover object-[50%_18%] animasi-nafas">
                                <div aria-hidden="true"
                                    class="pointer-events-none absolute inset-0 shadow-[inset_0_0_24px_rgba(18,8,3,0.38)]">
                                </div>
                                <div aria-hidden="true"
                                    class="pointer-events-none absolute inset-x-0 bottom-0 h-14 bg-gradient-to-t from-[#1A0B05]/72 via-[#1A0B05]/18 to-transparent">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Segel monogram inisial mempelai di dasar gapura --}}
                    <div aria-hidden="true"
                        class="pointer-events-none absolute -bottom-3.5 left-1/2 -translate-x-1/2 z-30 inline-flex items-center gap-1.5 rounded-full bg-gradient-to-b from-[#331A0E] to-[#1A0B05] border border-[#E6C987]/80 px-3.5 py-1 shadow-[0_8px_18px_rgba(0,0,0,0.78)]">
                        <span
                            class="font-serif text-[11px] font-semibold tracking-[0.14em] text-[#F5DFAA] leading-none">
                            {{ $undangan->inisialPria() }}
                        </span>
                        <span class="font-kaligrafi text-[11px] text-[#D7BB83] leading-none">&amp;</span>
                        <span
                            class="font-serif text-[11px] font-semibold tracking-[0.14em] text-[#F5DFAA] leading-none">
                            {{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Blok Plakat Tamu & Tombol Prada Emas --}}
            <div class="relative z-20 shrink-0 px-7 pt-0 pb-14 sm:pb-16 text-center text-[#FFFBF4]">
                <div class="jawa-masuk-3 space-y-2.5">
                    <div
                        class="relative mx-auto max-w-[274px] rounded-xl border border-[#E6C987]/35 bg-[#160A04]/62 px-5 py-2 shadow-[0_10px_24px_-10px_rgba(12,5,2,0.75)]">
                        <span aria-hidden="true"
                            class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E6C987]/75"></span>
                        <span aria-hidden="true"
                            class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E6C987]/75"></span>
                        <span aria-hidden="true"
                            class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E6C987]/75"></span>
                        <span aria-hidden="true"
                            class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E6C987]/75"></span>
                        <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                        <p class="text-[8px] font-medium uppercase tracking-[0.26em] text-[#E6C987]/86">
                            {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                        </p>
                        <p
                            class="mt-0.5 font-serif text-[1.24rem] sm:text-[1.35rem] font-semibold text-[#FFFDF7] leading-snug drop-shadow-[0_2px_10px_rgba(0,0,0,0.72)]">
                            {{ $namaTamu }}
                        </p>
                    </div>

                    <div class="pt-0.5">
                        <button type="button" @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                            @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                            @click="bukaUndangan()"
                            class="jawa-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#B88934] via-[#F2DA96] to-[#C2933C] border border-[#FFF7D6]/75 ring-1 ring-[#E6C987]/35 ring-offset-2 ring-offset-[#170A04] px-8 py-2.5 text-[10.5px] sm:text-[11px] font-bold uppercase tracking-[0.22em] text-[#221006] shadow-[0_14px_30px_-8px_rgba(218,178,96,0.5)] hover:brightness-105 active:scale-[0.98] transition cursor-pointer">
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
                        class="text-[8.5px] italic text-[#F3E5AB]/72 tracking-wide max-w-[235px] mx-auto leading-snug pt-0.5 drop-shadow-[0_1px_6px_rgba(12,5,2,0.85)]">
                        {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                    </p>
                </div>
            </div>
        @else
            <div
                class="relative z-20 flex-1 flex flex-col items-center justify-center px-8 pt-8 pb-28 text-center text-[#FFFBF4]">
                <div class="w-full max-w-[290px] space-y-4">
                    <div class="jawa-masuk-1 space-y-1.5">
                        <div class="inline-flex items-center justify-center gap-2.5">
                            <span class="h-px w-8 bg-gradient-to-r from-transparent to-[#E5C98B]/55"></span>
                            <img src="{{ $asetJawa['gunungan'] }}" alt="" aria-hidden="true"
                                decoding="async"
                                class="w-9 sm:w-10 opacity-95 drop-shadow-[0_4px_12px_rgba(18,9,4,0.75)] jawa-ayun-halus">
                            <span class="h-px w-8 bg-gradient-to-l from-transparent to-[#E5C98B]/55"></span>
                        </div>
                        <p class="pt-0.5 text-[9.5px] font-semibold uppercase tracking-[0.34em] text-[#E5C98B]/88">
                            {{ $undangan->teksKustom('sampul_judul', 'The Wedding of') }}
                        </p>
                        <h1
                            class="font-serif text-[2.25rem] sm:text-[2.55rem] font-medium tracking-[0.03em] leading-[1.06] text-[#FFFBF4] drop-shadow-[0_4px_16px_rgba(18,9,4,0.82)] pt-0.5">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="block font-kaligrafi font-normal text-2xl text-[#E5C98B] my-0.5">&amp;</span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h1>
                        <p class="pt-1 text-[9.5px] font-medium uppercase tracking-[0.28em] text-[#FFF4DC]/78">
                            {{ $tanggalLengkap }}
                        </p>
                    </div>

                    {{-- Pemisah ornamen bunga Kawung minimalis khas Jawa --}}
                    <div aria-hidden="true"
                        class="jawa-masuk-2 mx-auto max-w-[220px] flex items-center justify-center gap-2.5">
                        <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#E5C98B]/45"></span>
                        <svg class="w-3.5 h-3.5 shrink-0 text-[#E5C98B]/85" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.35">
                            <ellipse cx="12" cy="6.5" rx="2.3" ry="4.2" />
                            <ellipse cx="12" cy="17.5" rx="2.3" ry="4.2" />
                            <ellipse cx="6.5" cy="12" rx="4.2" ry="2.3" />
                            <ellipse cx="17.5" cy="12" rx="4.2" ry="2.3" />
                            <circle cx="12" cy="12" r="1.4" fill="currentColor" stroke="none" />
                        </svg>
                        <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#E5C98B]/45"></span>
                    </div>

                    <div class="jawa-masuk-2">
                        <div
                            class="relative mx-auto max-w-[274px] rounded-xl border border-[#E6C987]/35 bg-[#160A04]/62 px-5 py-2 shadow-[0_10px_24px_-10px_rgba(12,5,2,0.75)]">
                            <span aria-hidden="true"
                                class="absolute top-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E6C987]/75"></span>
                            <span aria-hidden="true"
                                class="absolute top-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E6C987]/75"></span>
                            <span aria-hidden="true"
                                class="absolute bottom-1.5 left-1.5 w-1 h-1 rotate-45 bg-[#E6C987]/75"></span>
                            <span aria-hidden="true"
                                class="absolute bottom-1.5 right-1.5 w-1 h-1 rotate-45 bg-[#E6C987]/75"></span>
                            <span class="sr-only">Kepada Yth. {{ $namaTamu }}</span>
                            <p class="text-[8px] font-medium uppercase tracking-[0.26em] text-[#E6C987]/86">
                                {{ $undangan->teksKustom('sampul_sapaan', 'Kepada Yth. Bapak/Ibu/Saudara/i') }}
                            </p>
                            <p
                                class="mt-0.5 font-serif text-[1.24rem] sm:text-[1.35rem] font-semibold text-[#FFFDF7] leading-snug drop-shadow-[0_2px_10px_rgba(0,0,0,0.72)]">
                                {{ $namaTamu }}
                            </p>
                        </div>
                    </div>

                    <div class="jawa-masuk-3 space-y-2.5 pt-1">
                        <div>
                            <button type="button" @pointerenter.once="panaskanVideoHero && panaskanVideoHero()"
                                @touchstart.once.passive="panaskanVideoHero && panaskanVideoHero()"
                                @click="bukaUndangan()"
                                class="jawa-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#B88934] via-[#F2DA96] to-[#C2933C] border border-[#FFF7D6]/70 px-8 py-2.5 text-[10.5px] sm:text-[11px] font-bold uppercase tracking-[0.22em] text-[#221006] shadow-[0_12px_26px_-8px_rgba(0,0,0,0.72)] hover:brightness-105 active:scale-[0.98] transition cursor-pointer">
                                <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="16" x="2" y="4" rx="2" />
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                </svg>
                                <span>{{ $undangan->teksKustom('sampul_tombol', 'Buka Undangan') }}</span>
                            </button>
                        </div>

                        <p class="text-[9px] italic text-[#FFF7E2]/58 max-w-[225px] mx-auto leading-relaxed">
                            {{ $undangan->teksKustom('sampul_catatan', 'Mohon maaf apabila ada kesalahan penulisan nama/gelar') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

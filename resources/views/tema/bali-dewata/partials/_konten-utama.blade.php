@if ($undangan->fiturAktif('ayat_pembuka'))
    @php
        $teksKutipanMentah = trim((string) ($undangan->kutipan_ayat ?? ''));
        $isiKutipanAyat = $teksKutipanMentah;
        $sumberKutipanAyat = null;

        if ($teksKutipanMentah !== '' && preg_match('/^(.*?)\s*\(([^()]{3,60})\)\s*$/us', $teksKutipanMentah, $cocokAyat)) {
            $isiKutipanAyat = trim($cocokAyat[1]);
            $sumberKutipanAyat = trim($cocokAyat[2]);
        }

        $isiKutipanAyat = trim($isiKutipanAyat, " \t\n\r\0\x0B\"'\u{201C}\u{201D}");
        $adaFotoPembuka = !$tanpaFoto && !empty($urlFotoPembuka);
    @endphp

    {{-- Ayat / Sloka Pembuka: Paviliun Kori Agung Dwirupa (Kubah Plum-Songket + Garland Anggrek Kamboja + Prasasti Lontar Mutiara) --}}
    <section data-section-pembuka="bali-dewata"
        class="relative bg-gradient-to-b from-[#FAF3F8] via-[#F2E4EE] to-[#E8D2E3] text-[#3A1C33] px-4 sm:px-5 pt-7 pb-16 overflow-hidden">
        {{-- Lapisan Latar Ilustrasi Pura Ulun Danu & Air Terjun Bali --}}
        <img src="{{ $asetBali['latarBali'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-top opacity-32"
            style="-webkit-mask-image: linear-gradient(180deg, rgba(0,0,0,0.92) 0%, rgba(0,0,0,0.28) 48%, rgba(0,0,0,0.72) 100%); mask-image: linear-gradient(180deg, rgba(0,0,0,0.92) 0%, rgba(0,0,0,0.28) 48%, rgba(0,0,0,0.72) 100%);">

        {{-- Lapisan Pattern Damask Patra Punggel & Padma Bali --}}
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-[0.38] bali-songket-terang"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%);">
        </div>

        {{-- Pendar hangat prada-mutiara di balik paviliun agar kartu terasa berdimensi --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-16 h-[420px]"
            style="background: radial-gradient(ellipse 76% 58% at 50% 42%, rgba(243,222,157,0.34) 0%, rgba(255,253,249,0.24) 44%, transparent 76%);">
        </div>

        <div aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 top-0 h-2.5 opacity-95 z-10 border-b border-[#C9A043]/40"
            style="background-image: url('{{ $asetBali['lisBali'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
        </div>

        {{-- Semburat Kamboja & Anggrek Bali Memeluk Sudut Atas Seksi --}}
        <img src="{{ $asetBali['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-3 -left-2 w-28 sm:w-32 opacity-90 drop-shadow-[0_6px_14px_rgba(58,28,51,0.14)]">
        <img src="{{ $asetBali['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-3 -right-2 w-28 sm:w-32 -scale-x-100 opacity-90 drop-shadow-[0_6px_14px_rgba(58,28,51,0.14)]">

        <div class="relative z-10 mx-auto max-w-[392px]">
            {{-- Mahkota Ukir Pura Ulun Danu Meru & Salam Suci Om Swastyastu --}}
            <div data-gsap="turun" class="flex flex-col items-center gap-2 pb-4 text-center">
                <div class="relative flex items-center justify-center">
                    <span aria-hidden="true"
                        class="pointer-events-none absolute h-20 w-36 rounded-full"
                        style="background: radial-gradient(circle, rgba(255,250,235,0.85) 0%, rgba(240,218,150,0.24) 55%, transparent 76%);"></span>
                    <img src="{{ $asetBali['puraMeru'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="relative z-10 w-32 sm:w-36 drop-shadow-[0_10px_20px_rgba(58,28,51,0.24)] animasi-ayun-3d">
                </div>

                <div class="flex items-center justify-center gap-2.5 w-full max-w-[290px]">
                    <span aria-hidden="true" class="h-px flex-1 bg-gradient-to-r from-transparent via-[#C9A043]/80 to-[#C9A043]"></span>
                    <div class="inline-flex items-center justify-center gap-2 rounded-full border border-[#C9A043]/80 bg-gradient-to-r from-[#FFFDF9] via-[#FDF5E2] to-[#FFFDF9] px-4 py-1 shadow-[0_6px_16px_-6px_rgba(58,28,51,0.28)]">
                        <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#C9A043]"></span>
                        <p class="font-serif text-[10px] font-bold uppercase tracking-[0.34em] text-[#4A223D] leading-none">
                            Om Swastyastu
                        </p>
                        <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#C9A043]"></span>
                    </div>
                    <span aria-hidden="true" class="h-px flex-1 bg-gradient-to-l from-transparent via-[#C9A043]/80 to-[#C9A043]"></span>
                </div>
            </div>

            {{-- Puncak Atap Kori Agung Berundak Menyatu di Puncak Lengkung Kartu --}}
            <div data-gsap="turun" data-gsap-delay="0.06" aria-hidden="true"
                class="relative z-20 mx-auto w-32 sm:w-36 -mb-3 pointer-events-none drop-shadow-[0_4px_10px_rgba(43,21,38,0.34)]">
                <svg viewBox="0 0 220 34" preserveAspectRatio="none" class="block w-full h-6">
                    <path d="M 14,33 Q 110,22 206,33 L 192,22 L 162,22 L 148,14 L 128,14 L 110,2 L 92,14 L 72,14 L 58,22 L 28,22 Z"
                        fill="#3B1B34" />
                    <path d="M 14,32 L 28,22 L 58,22 L 72,14 L 92,14 L 110,2 L 128,14 L 148,14 L 162,22 L 192,22 L 206,32"
                        fill="none" stroke="#F0DA96" stroke-width="2.2" stroke-linejoin="miter" stroke-linecap="round" />
                    <path d="M 42,25 L 66,25 L 78,18 L 96,18 L 110,8 L 124,18 L 142,18 L 154,25 L 178,25"
                        fill="none" stroke="#C9A043" stroke-width="1" opacity="0.85" />
                    <polygon points="110,12 115,17 110,22 105,17" fill="#F5E09D" />
                </svg>
            </div>

            {{-- Kartu Paviliun Dwirupa: Bingkai Prada Emas + Kubah Potret Plum-Songket + Garland Anggrek + Prasasti Lontar Mutiara --}}
            <article data-gsap="kartu"
                class="relative rounded-t-[9rem] rounded-b-[1.85rem] p-[3px] bg-gradient-to-b from-[#F5E09D] via-[#C9A043] to-[#986F1F] shadow-[0_30px_64px_-16px_rgba(36,15,31,0.52)] kartu-3d">
                <div class="relative rounded-t-[8.8rem] rounded-b-[1.68rem] bg-[#2D1428] p-[4px]">
                    <div class="relative rounded-t-[8.5rem] rounded-b-[1.45rem] border border-[#F0DA96]/55 overflow-hidden bg-[#FFFDF9]">
                        {{-- Bagian Atas Kartu: Kubah Potret Plum-Songket Diapit Pilar Berundak Candi Bentar & Rangkaian Anggrek-Kamboja --}}
                        <div class="relative bg-gradient-to-b from-[#45203D] via-[#34172E] to-[#230E1F] px-3 sm:px-4 pt-3.5 {{ $adaFotoPembuka ? 'pb-7' : 'pb-8' }} overflow-hidden">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.24] bali-songket-gelap"></div>
                            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-56"
                                style="background: radial-gradient(ellipse 82% 62% at 50% 24%, rgba(243,222,157,0.22) 0%, transparent 72%);">
                            </div>

                            @if ($adaFotoPembuka)
                                <div class="relative z-10 flex items-stretch gap-2">
                                    {{-- Pilar Berundak Kiri Khas Candi Bentar (Tampil di Mobile & Desktop) --}}
                                    <div aria-hidden="true"
                                        class="flex w-2.5 sm:w-3 shrink-0 flex-col items-center justify-end gap-1.5 pb-4 pt-14">
                                        <span class="w-1.5 h-1.5 rotate-45 bg-[#F3DE9D] shadow-[0_0_6px_rgba(243,222,157,0.75)]"></span>
                                        <span class="w-px flex-1 bg-gradient-to-b from-[#F3DE9D]/90 via-[#C9A043]/60 to-[#C9A043]/15"></span>
                                        <span class="w-2 h-2 rounded-[2px] border border-[#F3DE9D]/85 bg-[#5C3450]"></span>
                                        <span class="w-1 h-1 rounded-full bg-[#E8CE82]/80"></span>
                                    </div>

                                    {{-- Bingkai Lengkung Kori Agung Ganda Berlapis Prada Emas --}}
                                    <div data-gsap="potret"
                                        class="relative flex-1 rounded-t-[7.6rem] rounded-b-[1.35rem] p-[2.5px] bg-gradient-to-b from-[#FFF1BE] via-[#D4AF37] to-[#986F1F] shadow-[0_18px_36px_-10px_rgba(10,3,9,0.85)]">
                                        <div class="relative overflow-hidden rounded-t-[7.45rem] rounded-b-[1.2rem] bg-[#1D0B1A]">
                                            <img src="{{ $urlFotoPembuka }}"
                                                alt="{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                                data-gsap-scrub="foto" loading="lazy" decoding="async"
                                                class="w-full aspect-[4/3.45] object-cover object-[50%_18%]">
                                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                                style="background: linear-gradient(180deg, rgba(35,14,31,0.12) 0%, rgba(35,14,31,0) 46%, rgba(35,14,31,0.58) 100%);">
                                            </div>
                                            <span aria-hidden="true"
                                                class="pointer-events-none absolute inset-[5px] rounded-t-[7.1rem] rounded-b-[0.95rem] border border-[#FFF8E6]/30"></span>
                                        </div>
                                    </div>

                                    {{-- Pilar Berundak Kanan Khas Candi Bentar --}}
                                    <div aria-hidden="true"
                                        class="flex w-2.5 sm:w-3 shrink-0 flex-col items-center justify-end gap-1.5 pb-4 pt-14">
                                        <span class="w-1.5 h-1.5 rotate-45 bg-[#F3DE9D] shadow-[0_0_6px_rgba(243,222,157,0.75)]"></span>
                                        <span class="w-px flex-1 bg-gradient-to-b from-[#F3DE9D]/90 via-[#C9A043]/60 to-[#C9A043]/15"></span>
                                        <span class="w-2 h-2 rounded-[2px] border border-[#F3DE9D]/85 bg-[#5C3450]"></span>
                                        <span class="w-1 h-1 rounded-full bg-[#E8CE82]/80"></span>
                                    </div>
                                </div>

                                {{-- Rangkaian Anggrek Ungu, Kamboja & Daun Emas Memeluk Kaki Bingkai Potret --}}
                                <div aria-hidden="true"
                                    class="pointer-events-none absolute -bottom-2 inset-x-0 z-20 flex justify-center">
                                    <img src="{{ $asetBali['anggrekBawah'] }}" alt="" loading="lazy" decoding="async"
                                        class="w-[94%] max-w-[332px] drop-shadow-[0_6px_14px_rgba(14,5,13,0.62)]">
                                </div>
                            @else
                                {{-- Mode Tanpa Foto: Medali Monogram Keraton Bali di Tengah Kubah Songket --}}
                                <div data-gsap="mekar" class="relative z-10 flex items-center justify-center gap-4 pt-6 pb-4">
                                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#F0DA96]/80"></span>
                                    <div class="relative flex h-28 w-28 items-center justify-center rounded-full p-[2.5px] bg-gradient-to-b from-[#FFF1BE] via-[#D4AF37] to-[#986F1F] shadow-[0_14px_30px_rgba(10,3,9,0.68)]">
                                        <div class="relative flex h-full w-full flex-col items-center justify-center rounded-full border border-[#F0DA96]/45 bg-gradient-to-b from-[#4E2545] via-[#34172E] to-[#210D1D] text-[#FFFBF5]">
                                            <span class="text-[8px] font-bold uppercase tracking-[0.28em] text-[#F0DA96]/85">The Wedding</span>
                                            <div class="mt-0.5 inline-flex items-baseline gap-1 font-serif text-2xl font-semibold tracking-[0.12em] leading-none">
                                                <span data-gsap="kiri">{{ $undangan->inisialPria() }}</span>
                                                <span class="font-kaligrafi text-2xl font-normal text-[#F0DA96]">&amp;</span>
                                                <span data-gsap="kanan">{{ $undangan->inisialWanita() }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#F0DA96]/80"></span>
                                </div>

                                <div aria-hidden="true"
                                    class="pointer-events-none absolute -bottom-3 inset-x-0 z-20 flex justify-center">
                                    <img src="{{ $asetBali['anggrekBawah'] }}" alt="" loading="lazy" decoding="async"
                                        class="w-[88%] max-w-[300px] opacity-90 drop-shadow-[0_4px_12px_rgba(14,5,13,0.58)]">
                                </div>
                            @endif
                        </div>

                        {{-- Pita Tenun Songket Prada Pembatas Kubah Potret & Prasasti Lontar --}}
                        <div aria-hidden="true"
                            class="relative z-20 h-3.5 w-full border-y border-[#E8CE82]/85 shadow-[0_2px_8px_rgba(36,15,31,0.32)]"
                            style="background-image: url('{{ $asetBali['lisBali'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
                        </div>

                        {{-- Segel Medali Monogram & Tanggal Bertumpu Anggun di Ambang Songket --}}
                        <div class="relative z-30 -mt-5 flex justify-center">
                            <div class="inline-flex rounded-full p-[1.5px] bg-gradient-to-r from-[#C9A043] via-[#FFF1BE] to-[#C9A043] shadow-[0_10px_24px_-4px_rgba(32,12,28,0.58)]">
                                <div class="inline-flex items-center gap-2.5 rounded-full bg-gradient-to-r from-[#2B1226] via-[#48213F] to-[#2B1226] px-4 py-1.5">
                                    @if ($adaFotoPembuka)
                                        <span data-gsap="kiri"
                                            class="inline-flex items-baseline gap-1 font-serif text-[13px] font-semibold tracking-[0.14em] leading-none text-[#FFFBF5]">
                                            <span>{{ $undangan->inisialPria() }}</span>
                                            <span class="font-kaligrafi text-base font-normal text-[#F0DA96]">&amp;</span>
                                            <span>{{ $undangan->inisialWanita() }}</span>
                                        </span>
                                        <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F0DA96]"></span>
                                    @else
                                        <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F0DA96]"></span>
                                    @endif
                                    <span data-gsap="kanan"
                                        class="text-[9.5px] font-semibold uppercase tracking-[0.22em] text-[#F5E09D] tabular-nums leading-none">
                                        {{ $tanggalTitik }}
                                    </span>
                                    @if (!$adaFotoPembuka)
                                        <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F0DA96]"></span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Bagian Bawah Kartu: Prasasti Lontar Mutiara Berhias Siluet Pura & Ukiran Patra Emas --}}
                        @if ($isiKutipanAyat !== '')
                            <div class="relative z-10 -mt-3.5 bg-gradient-to-b from-[#FFFDF9] via-[#FBF3F8] to-[#F3E5F0] px-5 sm:px-6 pt-7 pb-6 text-center text-[#3A1C33] overflow-hidden">
                                <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.28] bali-songket-terang"></div>

                                {{-- Siluet Cat Air Pura Ulun Danu Samar di Dasar Prasasti --}}
                                <img src="{{ $asetBali['candiUkir'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="pointer-events-none absolute inset-x-0 bottom-0 mx-auto w-[92%] opacity-[0.14] mix-blend-multiply"
                                    style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 45%, rgba(0,0,0,1) 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 45%, rgba(0,0,0,1) 100%);">

                                {{-- Ukiran Sudut Patra Emas di Empat Penjuru Prasasti --}}
                                <img src="{{ $asetBali['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="pointer-events-none absolute top-2 left-2 w-9 opacity-45">
                                <img src="{{ $asetBali['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="pointer-events-none absolute top-2 right-2 w-9 -scale-x-100 opacity-45">
                                <img src="{{ $asetBali['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="pointer-events-none absolute bottom-1.5 left-1.5 w-13 -scale-y-100 opacity-75">
                                <img src="{{ $asetBali['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="pointer-events-none absolute bottom-1.5 right-1.5 w-13 -scale-x-100 -scale-y-100 opacity-75">

                                <div data-gsap="mekar" aria-hidden="true" class="relative z-10 flex items-center justify-center gap-3 pb-2">
                                    <span class="h-px w-10 bg-gradient-to-r from-transparent to-[#C9A043]/85"></span>
                                    <span class="bali-sloka text-[2.3rem] leading-[0.45] text-[#B68928] pt-2 select-none">&ldquo;</span>
                                    <span class="h-px w-10 bg-gradient-to-l from-transparent to-[#C9A043]/85"></span>
                                </div>

                                <div class="relative z-10 px-3 py-1">
                                    <span aria-hidden="true"
                                        class="pointer-events-none absolute left-0 top-1 bottom-1 w-px bg-gradient-to-b from-transparent via-[#C9A043]/55 to-transparent"></span>
                                    <span aria-hidden="true"
                                        class="pointer-events-none absolute right-0 top-1 bottom-1 w-px bg-gradient-to-b from-transparent via-[#C9A043]/55 to-transparent"></span>

                                    <blockquote data-gsap="teks" data-gsap-delay="0.06"
                                        class="bali-sloka italic text-[16.5px] sm:text-[17.5px] font-semibold leading-[1.78] tracking-[0.01em] text-[#3B1B34] max-w-[306px] mx-auto">
                                        {{ $isiKutipanAyat }}
                                    </blockquote>
                                </div>

                                <div data-gsap="garis" class="relative z-10 flex flex-col items-center gap-3 pt-4">
                                    <span class="inline-flex items-center gap-2 rounded-full border border-[#C9A043]/85 bg-gradient-to-r from-[#3A1A33] via-[#4D2444] to-[#3A1A33] px-4 py-1 text-[9.5px] font-bold uppercase tracking-[0.26em] text-[#F5E09D] shadow-[0_6px_16px_-4px_rgba(58,28,51,0.38)]">
                                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F5E09D]"></span>
                                        <span>{{ $sumberKutipanAyat ?: $undangan->teksKustom('label_ayat_pembuka', 'Sloka & Restu Suci') }}</span>
                                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F5E09D]"></span>
                                    </span>

                                    <img src="{{ $asetBali['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                        class="w-40 sm:w-44 opacity-95 drop-shadow-[0_3px_6px_rgba(74,34,61,0.22)]">
                                </div>
                            </div>
                        @endif

                        {{-- Pita Lis Songket Penutup Dasar Paviliun --}}
                        <div aria-hidden="true" class="relative z-10 h-2.5 w-full border-t border-[#C9A043]/70 opacity-95"
                            style="background-image: url('{{ $asetBali['lisBali'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
                        </div>
                    </div>
                </div>
            </article>
        </div>

        {{-- Transisi Undag Pura Bertingkat Khas Arsitektur Bali menuju Panggung Mempelai Plum --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-20 leading-none">
            <svg viewBox="0 0 480 34" preserveAspectRatio="none" class="block w-full h-7 sm:h-8">
                <path d="M0 34 L0 24 L130 24 L154 14 L208 14 L240 3 L272 14 L326 14 L350 24 L480 24 L480 34 Z" fill="#2E1529" />
                <path d="M0 24 L130 24 L154 14 L208 14 L240 3 L272 14 L326 14 L350 24 L480 24" fill="none" stroke="#E8CE82" stroke-width="1.8" />
                <path d="M0 20 L126 20 L150 10 L206 10 L240 -1 L274 10 L330 10 L354 20 L480 20" fill="none" stroke="#C9A043" stroke-width="0.8" opacity="0.6" />
            </svg>
        </div>
    </section>
@endif

{{-- Mempelai: Gapura Candi Bentar 3D Terbuka Khas Bali + Potret Lengkung Kori & Prasasti Ungu Muda --}}
<section data-layout-mempelai="bali-dewata"
    class="relative -mt-px pt-12 sm:pt-14 pb-16 sm:pb-20 px-4 sm:px-5 text-[#FBF6FA] overflow-hidden bg-gradient-to-b from-[#2E1529] via-[#3B1D34] to-[#241020]">
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-0 z-0 opacity-[0.18] bali-songket-gelap"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%);">
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-8 h-72"
        style="background: radial-gradient(ellipse 76% 56% at 50% 42%, rgba(232,206,130,0.16) 0%, rgba(155,90,136,0.14) 50%, transparent 76%);">
    </div>

    <div data-gsap="kiri" data-gsap-delay="0.08" aria-hidden="true"
        class="pointer-events-none absolute top-2 -left-1 z-0 w-24 sm:w-28">
        <img src="{{ $asetBali['anggrekSudut'] }}" alt="" loading="lazy" decoding="async" class="w-full opacity-75">
    </div>
    <div data-gsap="kanan" data-gsap-delay="0.08" aria-hidden="true"
        class="pointer-events-none absolute top-2 -right-1 z-0 w-24 sm:w-28">
        <img src="{{ $asetBali['anggrekSudut'] }}" alt="" loading="lazy" decoding="async" class="w-full -scale-x-100 opacity-75">
    </div>

    <div class="relative z-10 mx-auto max-w-[412px] space-y-5">
        <div class="text-center space-y-2.5 px-2">
            <div data-gsap="turun" class="inline-flex items-center gap-2 rounded-full border border-[#E8CE82]/60 bg-[#220F1E]/80 px-3.5 py-1 shadow-sm">
                <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#E8CE82]"></span>
                <p class="text-[9px] font-bold uppercase tracking-[0.32em] text-[#F0DA96]">
                    The Bride &amp; Groom
                </p>
                <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#E8CE82]"></span>
            </div>

            <h2 data-gsap="naik"
                class="font-kaligrafi pt-1 text-[2.45rem] sm:text-[2.7rem] leading-[1.18] tracking-[0.01em] text-[#FFFBF5]">
                {{ $undangan->teksKustom('judul_mempelai', 'The Wedding of') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.08" class="text-[11.5px] sm:text-xs text-[#EFE0ED]/90 leading-relaxed max-w-[324px] mx-auto">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Atas Asung Kertha Wara Nugraha Ida Sang Hyang Widhi Wasa / Tuhan Yang Maha Esa, kami bermaksud mengundang Bapak/Ibu/Saudara/i pada upacara pernikahan putra-putri kami:') }}
            </p>
            <div data-gsap="garis" aria-hidden="true" class="flex justify-center pt-1.5">
                <img src="{{ $asetBali['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                    class="w-40 opacity-95 drop-shadow-[0_4px_10px_rgba(10,3,9,0.55)]">
            </div>
        </div>

        @php
            $daftarMempelaiBali = [
                [
                    'nomor' => '01',
                    'peran' => 'Mempelai Pria',
                    'labelInggris' => 'The Groom',
                    'labelOrtu' => $undangan->teksKustom('label_pria', 'Putra Pertama dari'),
                    'panggilan' => $undangan->nama_panggilan_pria,
                    'lengkap' => $undangan->nama_lengkap_pria,
                    'ayah' => $undangan->nama_ayah_pria,
                    'ibu' => $undangan->nama_ibu_pria,
                    'foto' => $undangan->urlFotoPria(),
                    'inisial' => $undangan->inisialPria(),
                    'instagram' => $instagramPria,
                    'arah' => 'kiri',
                    'fotoKiri' => true,
                ],
                [
                    'nomor' => '02',
                    'peran' => 'Mempelai Wanita',
                    'labelInggris' => 'The Bride',
                    'labelOrtu' => $undangan->teksKustom('label_wanita', 'Putri Kedua dari'),
                    'panggilan' => $undangan->nama_panggilan_wanita,
                    'lengkap' => $undangan->nama_lengkap_wanita,
                    'ayah' => $undangan->nama_ayah_wanita,
                    'ibu' => $undangan->nama_ibu_wanita,
                    'foto' => $undangan->urlFotoWanita(),
                    'inisial' => $undangan->inisialWanita(),
                    'instagram' => $instagramWanita,
                    'arah' => 'kanan',
                    'fotoKiri' => false,
                ],
            ];
        @endphp

        <div class="pt-2 space-y-2">
            @foreach ($daftarMempelaiBali as $m)
                {{-- Gapura Candi Bentar 3D Terbuka Khas Bali + Potret Lengkung Kori + Prasasti Ungu Muda --}}
                <article class="group relative flex flex-col items-center">
                    {{-- Pendar Cahaya Prada Emas di Balik Gapura --}}
                    <div aria-hidden="true" class="pointer-events-none absolute -top-2 inset-x-4 h-56 rounded-full"
                        style="background: radial-gradient(circle at 50% 45%, rgba(240,218,150,0.26) 0%, rgba(196,136,184,0.14) 48%, transparent 74%);">
                    </div>

                    {{-- Mahkota Atap Kori Agung Berundak di Atas Gapura --}}
                    <div data-gsap="turun" aria-hidden="true" class="relative z-10 w-[268px] sm:w-[286px] -mb-2 pointer-events-none drop-shadow-[0_6px_14px_rgba(8,2,7,0.6)]">
                        <svg viewBox="0 0 280 28" preserveAspectRatio="none" class="block w-full h-6 sm:h-7">
                            <path d="M 10,27 L 10,21 L 46,21 L 60,14 L 106,14 L 122,7 L 140,2 L 158,7 L 174,14 L 220,14 L 234,21 L 270,21 L 270,27"
                                fill="none" stroke="#F0DA96" stroke-width="2" stroke-linejoin="miter" />
                            <path d="M 28,25 L 54,25 L 68,18 L 112,18 L 126,12 L 140,7 L 154,12 L 168,18 L 212,18 L 226,25 L 252,25"
                                fill="none" stroke="#C9A043" stroke-width="0.95" opacity="0.78" />
                            <polygon points="140,12 144.5,16.5 140,21 135.5,16.5" fill="#F0DA96" />
                        </svg>
                    </div>

                    {{-- Panggung 3D Gapura Candi Bentar: Sayap Candi Kiri-Kanan Membuka 3D Mengapit Potret --}}
                    <div class="relative z-10 flex items-end justify-center pt-1 pb-2" style="perspective: 760px;">
                        {{-- Rangkaian Anggrek Bali di Balik Kaki Gapura Kiri & Kanan --}}
                        <img src="{{ $asetBali['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                            class="pointer-events-none absolute bottom-1 -left-5 z-0 w-20 opacity-80 -scale-y-100">
                        <img src="{{ $asetBali['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                            class="pointer-events-none absolute bottom-1 -right-5 z-0 w-20 opacity-80 -scale-x-100 -scale-y-100">

                        {{-- Sayap Kiri Candi Bentar Berundak 3D --}}
                        <div aria-hidden="true" data-gsap="jendela-kiri" data-gsap-delay="0.08"
                            class="relative z-10 w-[52px] sm:w-[58px] h-[222px] sm:h-[236px] mb-1 -mr-1.5 drop-shadow-[-6px_12px_18px_rgba(8,2,7,0.68)]"
                            style="transform: rotateY(38deg); transform-origin: right center;">
                            <svg viewBox="0 0 60 220" preserveAspectRatio="none" class="w-full h-full">
                                <defs>
                                    <linearGradient id="candiWingL-{{ $m['nomor'] }}" x1="0" y1="0" x2="1" y2="1">
                                        <stop offset="0%" stop-color="#582A4D" />
                                        <stop offset="55%" stop-color="#3A1B33" />
                                        <stop offset="100%" stop-color="#220E1E" />
                                    </linearGradient>
                                </defs>
                                <path d="M 58,218 L 4,218 L 4,188 L 12,188 L 12,158 L 20,158 L 20,126 L 28,126 L 28,94 L 36,94 L 36,62 L 44,62 L 44,32 L 52,10 L 58,10 Z"
                                    fill="url(#candiWingL-{{ $m['nomor'] }})" stroke="#E8CE82" stroke-width="2" stroke-linejoin="miter" />
                                <path d="M 10,204 L 54,204 M 18,173 L 54,173 M 26,142 L 54,142 M 34,110 L 54,110 M 42,78 L 54,78 M 48,46 L 54,46"
                                    stroke="#F0DA96" stroke-width="1.2" opacity="0.72" />
                                <path d="M 52,18 L 52,212" stroke="#C9A043" stroke-width="1.1" opacity="0.55" />
                                <polygon points="36,188 40,192 36,196 32,192" fill="#F0DA96" opacity="0.9" />
                                <polygon points="40,126 44,130 40,134 36,130" fill="#F0DA96" opacity="0.9" />
                                <polygon points="46,62 49,65 46,68 43,65" fill="#F0DA96" opacity="0.9" />
                            </svg>
                        </div>

                        {{-- Portal Lengkung Kori Utama Potret Mempelai --}}
                        <div data-gsap="potret" class="relative z-20 flex flex-col items-center">
                            <div class="relative w-[198px] sm:w-[212px] aspect-[4/4.65] rounded-t-[6.5rem] rounded-b-xl p-[3.5px] bg-gradient-to-b from-[#FFF1BD] via-[#D4AF37] to-[#8F6A1E] shadow-[0_22px_46px_-10px_rgba(8,2,7,0.86)]">
                                <div class="relative w-full h-full rounded-t-[6.3rem] rounded-b-[10px] p-[3px] bg-[#241020]">
                                    <div class="relative w-full h-full rounded-t-[6.1rem] rounded-b-[7px] overflow-hidden bg-[#1D0B19]">
                                        @if (!$tanpaFoto && $m['foto'])
                                            <div data-gsap-scrub="foto" class="w-full h-full">
                                                <img src="{{ $m['foto'] }}" alt="{{ $m['lengkap'] }}" loading="lazy"
                                                    decoding="async"
                                                    class="w-full h-full object-cover object-[50%_12%] group-hover:scale-[1.05] transition duration-700">
                                            </div>
                                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                                style="background: linear-gradient(180deg, rgba(24,9,21,0.04) 0%, rgba(24,9,21,0) 68%, rgba(24,9,21,0.36) 100%);">
                                            </div>
                                        @else
                                            <div class="relative w-full h-full flex flex-col items-center justify-center gap-1.5 bg-gradient-to-b from-[#492340] via-[#35182F] to-[#220E1E] text-[#FFFBF5]">
                                                <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.22] bali-songket-gelap"></div>
                                                <span class="relative z-10 text-[8.5px] font-bold uppercase tracking-[0.28em] text-[#F0DA96]">
                                                    {{ $m['labelInggris'] }}
                                                </span>
                                                <span class="relative z-10 font-serif text-6xl font-semibold leading-none text-[#FFFBF5] drop-shadow-md">
                                                    {{ $m['inisial'] }}
                                                </span>
                                            </div>
                                        @endif
                                        <div aria-hidden="true"
                                            class="pointer-events-none absolute inset-0 rounded-t-[6.1rem] rounded-b-[7px] ring-1 ring-inset ring-[#F0DA96]/45">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Sayap Kanan Candi Bentar Berundak 3D (Simetris Cermin) --}}
                        <div aria-hidden="true" data-gsap="jendela-kanan" data-gsap-delay="0.08"
                            class="relative z-10 w-[52px] sm:w-[58px] h-[222px] sm:h-[236px] mb-1 -ml-1.5 drop-shadow-[6px_12px_18px_rgba(8,2,7,0.68)]"
                            style="transform: rotateY(-38deg); transform-origin: left center;">
                            <svg viewBox="0 0 60 220" preserveAspectRatio="none" class="w-full h-full -scale-x-100">
                                <defs>
                                    <linearGradient id="candiWingR-{{ $m['nomor'] }}" x1="0" y1="0" x2="1" y2="1">
                                        <stop offset="0%" stop-color="#582A4D" />
                                        <stop offset="55%" stop-color="#3A1B33" />
                                        <stop offset="100%" stop-color="#220E1E" />
                                    </linearGradient>
                                </defs>
                                <path d="M 58,218 L 4,218 L 4,188 L 12,188 L 12,158 L 20,158 L 20,126 L 28,126 L 28,94 L 36,94 L 36,62 L 44,62 L 44,32 L 52,10 L 58,10 Z"
                                    fill="url(#candiWingR-{{ $m['nomor'] }})" stroke="#E8CE82" stroke-width="2" stroke-linejoin="miter" />
                                <path d="M 10,204 L 54,204 M 18,173 L 54,173 M 26,142 L 54,142 M 34,110 L 54,110 M 42,78 L 54,78 M 48,46 L 54,46"
                                    stroke="#F0DA96" stroke-width="1.2" opacity="0.72" />
                                <path d="M 52,18 L 52,212" stroke="#C9A043" stroke-width="1.1" opacity="0.55" />
                                <polygon points="36,188 40,192 36,196 32,192" fill="#F0DA96" opacity="0.9" />
                                <polygon points="40,126 44,130 40,134 36,130" fill="#F0DA96" opacity="0.9" />
                                <polygon points="46,62 49,65 46,68 43,65" fill="#F0DA96" opacity="0.9" />
                            </svg>
                        </div>
                    </div>

                    {{-- Ambang Undag Candi Prada Emas & Tenun Songket Penopang Gapura --}}
                    <div class="relative z-20 -mt-2.5 w-[94%] max-w-[336px] flex flex-col items-center">
                        <div aria-hidden="true"
                            class="w-full h-3 rounded-full border border-[#F0DA96]/85 bg-gradient-to-r from-[#2D1328] via-[#C9A043] to-[#2D1328] shadow-[0_8px_18px_rgba(8,2,7,0.72)] overflow-hidden">
                            <div class="w-full h-full opacity-80"
                                style="background-image: url('{{ $asetBali['lisBali'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
                            </div>
                        </div>

                        <span data-gsap="mekar"
                            class="relative z-30 -mt-2.5 inline-flex items-center gap-1.5 rounded-full border border-[#F0DA96] bg-gradient-to-r from-[#261021] via-[#4A2240] to-[#261021] px-4 py-1 text-[8.5px] font-bold uppercase tracking-[0.28em] text-[#F0DA96] shadow-[0_8px_18px_rgba(8,2,7,0.75)]">
                            <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F0DA96]"></span>
                            <span>{{ $m['peran'] }}</span>
                            <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F0DA96]"></span>
                        </span>
                    </div>

                    {{-- Prasasti Nama Ungu Muda (Lilac Anggrek Bali) & Prada Emas di Bawah Ambang Candi --}}
                    <div data-gsap="naik"
                        class="relative z-10 -mt-3 w-full max-w-[366px] rounded-b-3xl rounded-t-xl border-2 border-[#C9A043] bg-gradient-to-b from-[#F5E8F5] via-[#EAD5EB] to-[#DEC2E2] text-[#3A1C33] shadow-[0_24px_50px_-14px_rgba(8,2,7,0.8)] overflow-hidden">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.32] bali-songket-terang"></div>
                        <span aria-hidden="true" class="pointer-events-none absolute inset-[5px] rounded-b-[1.2rem] rounded-t-lg border border-[#B08328]/45"></span>
                        <img src="{{ $asetBali['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                            class="pointer-events-none absolute bottom-2 left-2 w-10 -scale-y-100 opacity-75">
                        <img src="{{ $asetBali['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                            class="pointer-events-none absolute bottom-2 right-2 w-10 -scale-x-100 -scale-y-100 opacity-75">

                        <div class="relative z-10 pt-6 pb-5 px-5 text-center space-y-2">
                            <p class="font-kaligrafi text-[3rem] sm:text-[3.3rem] leading-[0.86] text-[#43193B]">
                                {{ $m['panggilan'] }}
                            </p>

                            <h3 class="bali-sloka text-[1.2rem] sm:text-[1.28rem] font-semibold tracking-[0.015em] text-[#2A1025] leading-snug">
                                {{ $m['lengkap'] }}
                            </h3>

                            <div aria-hidden="true" class="flex justify-center py-0.5">
                                <img src="{{ $asetBali['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                                    class="w-28 opacity-95">
                            </div>

                            @if ($m['ayah'] || $m['ibu'])
                                <div class="space-y-0.5">
                                    <p class="text-[8.5px] font-bold uppercase tracking-[0.26em] text-[#855E17]">
                                        {{ $m['labelOrtu'] }}
                                    </p>
                                    <p class="text-xs font-medium text-[#4A2343] leading-snug">
                                        {{ $m['ayah'] }} &amp; {{ $m['ibu'] }}
                                    </p>
                                </div>
                            @endif

                            @if ($m['instagram'] !== '')
                                <div class="pt-1.5">
                                    <a href="https://instagram.com/{{ $m['instagram'] }}" target="_blank" rel="noopener"
                                        class="bali-tombol-plum inline-flex items-center gap-1.5 rounded-full px-4 py-1.5 text-[10.5px] font-semibold tracking-wide active:scale-95 transition">
                                        <svg class="w-3 h-3 text-[#F0DA96]" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                            <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                                        </svg>
                                        <span>{{ '@' . ltrim($m['instagram'], '@') }}</span>
                                    </a>
                                </div>
                            @endif
                        </div>

                        <div aria-hidden="true" class="relative z-10 h-1.5 w-full opacity-95"
                            style="background-image: url('{{ $asetBali['lisBali'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
                        </div>
                    </div>
                </article>

                @if ($loop->first)
                    {{-- Pemisah Kaligrafi Emas Anggun di Antara Kedua Gapura Mempelai --}}
                    <div class="relative flex items-center justify-center py-5" aria-hidden="true">
                        <div class="relative z-10 flex items-center justify-center gap-3.5 w-full">
                            <span data-gsap="garis" class="h-px flex-1 max-w-[96px] bg-gradient-to-r from-transparent via-[#C9A043]/80 to-[#F0DA96]"></span>
                            <span class="h-1.5 w-1.5 rotate-45 bg-[#E8CE82]"></span>
                            <span data-gsap="mekar" class="font-kaligrafi text-[2.95rem] leading-[0.8] text-[#F0DA96] drop-shadow-[0_4px_14px_rgba(10,3,9,0.85)] select-none">&amp;</span>
                            <span class="h-1.5 w-1.5 rotate-45 bg-[#E8CE82]"></span>
                            <span data-gsap="garis" class="h-px flex-1 max-w-[96px] bg-gradient-to-l from-transparent via-[#C9A043]/80 to-[#F0DA96]"></span>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    <div data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
        class="relative -mt-px h-80 sm:h-[22rem] w-full overflow-hidden bg-[#241020]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Momen Bahagia {{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                loading="lazy" decoding="async"
                class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-[50%_24%]"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, #241020 0%, rgba(36,16,32,0.48) 14%, rgba(36,16,32,0) 30%, rgba(36,16,32,0) 70%, rgba(250,243,248,0.68) 88%, #FAF3F8 100%);">
        </div>
    </div>
@endif

@php
    $adaTerasTerangTengah = ($undangan->fiturAktif('hitung_mundur') && $acaraPertama && $isoTarget)
        || ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty());
@endphp

@if ($adaTerasTerangTengah)
    {{-- Teras Mutiara-Lilac Berkesinambungan: Save The Date & Rangkaian Pawiwahan dalam Satu Hamparan Damask Utuh --}}
    <div class="relative -mt-px bg-gradient-to-b from-[#FAF3F8] via-[#F6EAF3] to-[#EFE0EC] overflow-hidden">
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-0 opacity-[0.30] bali-songket-terang"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 5%, rgba(0,0,0,0.92) 95%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 5%, rgba(0,0,0,0.92) 95%, transparent 100%);">
        </div>

        @if ($fotoGaleriSlideshow->isEmpty())
            <div aria-hidden="true" class="pointer-events-none relative z-10 h-2.5 w-full opacity-95"
                style="background-image: url('{{ $asetBali['lisBali'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
            </div>
        @endif

        @if ($undangan->fiturAktif('hitung_mundur') && $acaraPertama && $isoTarget)
            {{-- Save The Date: Empat Pilar Kubah Kori Agung Plum-Emas di Atas Teras Mutiara-Lilac --}}
            <section data-layout-countdown="bali-dewata" x-data="{
                targetMs: new Date(@js($isoTarget)).getTime(),
                hari: '00',
                jam: '00',
                menit: '00',
                detik: '00',
                perbarui() {
                    const selisih = Math.max(0, this.targetMs - Date.now());
                    this.hari = String(Math.floor(selisih / 86400000)).padStart(2, '0');
                    this.jam = String(Math.floor((selisih % 86400000) / 3600000)).padStart(2, '0');
                    this.menit = String(Math.floor((selisih % 3600000) / 60000)).padStart(2, '0');
                    this.detik = String(Math.floor((selisih % 60000) / 1000)).padStart(2, '0');
                },
                init() {
                    this.perbarui();
                    setInterval(() => this.perbarui(), 1000);
                }
            }"
                class="relative z-10 text-[#3A1C33] px-6 pt-10 pb-8 text-center">
                <div class="relative z-10 max-w-md mx-auto space-y-5">
                    <img src="{{ $asetBali['puraMeru'] }}" alt="" data-gsap="turun" loading="lazy"
                        decoding="async" class="w-32 sm:w-36 mx-auto drop-shadow-[0_6px_14px_rgba(43,21,38,0.24)] animasi-ayun-3d">

                    <div data-gsap="naik" class="space-y-1">
                        <div class="flex items-center justify-center gap-2.5">
                            <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C9A043]"></span>
                            <p class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#8F6A1E]">
                                Menuju Hari Bahagia
                            </p>
                            <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C9A043]"></span>
                        </div>
                        <h2 class="font-kaligrafi text-[2.55rem] sm:text-[2.8rem] tracking-[0.01em] text-[#3A1C33] leading-tight">
                            {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}
                        </h2>
                    </div>

                    {{-- 4 Pilar Lengkung Kori Agung Plum dengan Angka Prada Emas --}}
                    <div class="grid grid-cols-4 gap-2 sm:gap-2.5 pt-1 panggung-3d">
                        @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                            <div data-gsap="mekar" data-gsap-delay="{{ number_format($loop->index * 0.07, 2, '.', '') }}"
                                class="relative rounded-t-[2.4rem] rounded-b-xl bg-gradient-to-b from-[#4C2543] via-[#3A1C33] to-[#261122] border-2 border-[#C9A043] p-1 shadow-[0_18px_34px_-14px_rgba(43,21,38,0.52)]">
                                <div class="relative rounded-t-[2rem] rounded-b-lg border border-[#F0DA96]/40 py-4 px-1">
                                    <span aria-hidden="true" class="mx-auto mb-1.5 block w-1.5 h-1.5 rotate-45 bg-[#F0DA96]"></span>
                                    <div class="font-serif text-2xl sm:text-[1.8rem] font-semibold leading-none text-[#FFFBF5] tabular-nums"
                                        x-text="{{ $var }}"
                                        x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                                        00</div>
                                    <span aria-hidden="true" class="mx-auto my-1.5 block h-px w-5 bg-[#E8CE82]/65"></span>
                                    <div class="text-[8.5px] uppercase tracking-[0.2em] font-bold text-[#F0DA96]">
                                        {{ $label }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <p data-gsap="teks" class="text-xs text-[#54324C] max-w-xs mx-auto leading-relaxed pt-1">
                        {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Merupakan suatu kehormatan dan kebahagiaan bagi kami sekeluarga apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.') }}
                    </p>

                    @if ($googleCalUrl)
                        <div data-gsap="mekar" data-gsap-delay="0.06" class="pt-1">
                            <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                                class="bali-tombol-plum inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs sm:text-sm font-semibold transition">
                                <svg class="w-4 h-4 text-[#F0DA96]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="18" height="18" x="3" y="4" rx="2" />
                                    <line x1="16" x2="16" y1="2" y2="6" />
                                    <line x1="8" x2="8" y1="2" y2="6" />
                                    <line x1="3" x2="21" y1="10" y2="10" />
                                </svg>
                                <span>Simpan ke Kalender</span>
                            </a>
                        </div>
                    @endif
                </div>
            </section>
        @endif

        @if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
            {{-- Rangkaian Acara: Model Paviliun Bale Agung Vertikal dengan Kubah Plum & Segel Tanggal Oktagonal Emas --}}
            <section data-layout-acara="bali-dewata"
                class="relative z-10 px-5 pt-2 pb-12 text-[#3A1C33]">
                {{-- Jembatan Ornamen Prada Pemisah Halus di Atas Hamparan Damask Utuh --}}
                <div data-gsap="garis" aria-hidden="true" class="mx-auto max-w-[300px] flex items-center justify-center gap-2.5 pb-7">
                    <span class="h-px flex-1 bg-gradient-to-r from-transparent via-[#C9A043]/75 to-[#C9A043]"></span>
                    <span class="h-1.5 w-1.5 rotate-45 bg-[#C9A043]/70"></span>
                    <span class="h-2.5 w-2.5 rotate-45 border border-[#C9A043] bg-[#3A1C33]"></span>
                    <span class="h-1.5 w-1.5 rotate-45 bg-[#C9A043]/70"></span>
                    <span class="h-px flex-1 bg-gradient-to-l from-transparent via-[#C9A043]/75 to-[#C9A043]"></span>
                </div>

                <div class="relative z-10 mx-auto max-w-[404px] space-y-8">
                    <div class="text-center space-y-2">
                        <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                            <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C9A043]"></span>
                            <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#8F6A1E]">
                                Waktu &amp; Tempat
                            </p>
                            <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C9A043]"></span>
                        </div>
                        <h2 data-gsap="naik"
                            class="font-kaligrafi text-[2.5rem] sm:text-[2.75rem] tracking-[0.01em] text-[#3A1C33] leading-tight">
                            {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}
                        </h2>
                        <div data-gsap="garis" aria-hidden="true" class="flex justify-center">
                            <img src="{{ $asetBali['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async" class="w-40 opacity-90">
                        </div>
                    </div>

                    <div class="space-y-9">
                        @foreach ($undangan->daftarAcara as $acara)
                            @php
                                $nomorAcara = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                                $hariAcara = $acara->tanggal_acara->locale('id')->translatedFormat('l');
                                $tanggalAngka = $acara->tanggal_acara->format('d');
                                $bulanAcara = $acara->tanggal_acara->locale('id')->translatedFormat('F');
                                $tahunAcara = $acara->tanggal_acara->format('Y');
                                $rentangWaktu = substr($acara->waktu_mulai, 0, 5) . ' – ' . ($acara->waktu_selesai ? substr($acara->waktu_selesai, 0, 5) : 'Selesai');
                            @endphp

                            {{-- Paviliun Kori Agung Berundak Khas Pura Bali + Segel Tanggal Oktagonal Dewata Nawa Sanga --}}
                            <article data-gsap="kartu" class="relative">
                                {{-- Mahkota Atap Pura Berundak (Kori Agung / Meru Pediment) --}}
                                <div aria-hidden="true" class="relative z-10 mx-auto w-[92%] -mb-px leading-none drop-shadow-[0_-4px_10px_rgba(43,21,38,0.16)]">
                                    <svg viewBox="0 0 360 38" preserveAspectRatio="none" class="block w-full h-[34px] sm:h-[38px]">
                                        <path d="M 8,38 L 8,30 L 42,30 L 56,21 L 108,21 L 126,12 L 166,12 L 180,2 L 194,12 L 234,12 L 252,21 L 304,21 L 318,30 L 352,30 L 352,38 Z"
                                            fill="#43203B" />
                                        <path d="M 8,38 L 8,30 L 42,30 L 56,21 L 108,21 L 126,12 L 166,12 L 180,2 L 194,12 L 234,12 L 252,21 L 304,21 L 318,30 L 352,30 L 352,38"
                                            fill="none" stroke="#C9A043" stroke-width="2.2" stroke-linejoin="miter" />
                                        <path d="M 24,35 L 48,35 L 62,26 L 114,26 L 132,17 L 170,17 L 180,9 L 190,17 L 228,17 L 246,26 L 298,26 L 312,35 L 336,35"
                                            fill="none" stroke="#F0DA96" stroke-width="0.9" opacity="0.65" />
                                        <polygon points="180,14 185,19 180,24 175,19" fill="#F0DA96" />
                                    </svg>
                                </div>

                                {{-- Badan Utama Paviliun Berbingkai Prada & Pilar Candi Bentar --}}
                                <div class="relative rounded-2xl border-2 kartu-3d border-[#C9A043] bg-gradient-to-b from-[#FFFDFC] via-[#FCF6FA] to-[#F5E8F2] text-[#3A1C33] shadow-[0_26px_52px_-16px_rgba(43,21,38,0.34)] overflow-hidden">
                                    {{-- Tajuk Kanopi Royal Plum Berukir Patra & Anggrek Bali --}}
                                    <div class="relative bg-gradient-to-b from-[#43203B] via-[#371930] to-[#291224] px-6 pt-4 pb-5 text-center text-[#FBF6FA] overflow-hidden">
                                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.22] bali-songket-gelap"></div>
                                        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-24"
                                            style="background: radial-gradient(ellipse 75% 60% at 50% 0%, rgba(240,218,150,0.18) 0%, transparent 72%);">
                                        </div>
                                        <img src="{{ $asetBali['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                            class="pointer-events-none absolute top-0 left-0 w-16 opacity-60">
                                        <img src="{{ $asetBali['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                            class="pointer-events-none absolute top-0 right-0 w-16 -scale-x-100 opacity-60">

                                        <div class="relative z-10 space-y-1">
                                            <div class="flex items-center justify-center gap-2">
                                                <span aria-hidden="true" class="h-px w-6 bg-gradient-to-r from-transparent to-[#F0DA96]/80"></span>
                                                <span class="text-[8.5px] font-bold uppercase tracking-[0.32em] text-[#F0DA96]">
                                                    Rangkaian {{ $nomorAcara }}
                                                </span>
                                                <span aria-hidden="true" class="h-px w-6 bg-gradient-to-l from-transparent to-[#F0DA96]/80"></span>
                                            </div>
                                            <h3 data-gsap="naik"
                                                class="bali-sloka text-[1.52rem] sm:text-[1.68rem] font-semibold tracking-[0.02em] text-[#FFFBF5] leading-snug">
                                                {{ $acara->nama_acara }}
                                            </h3>
                                        </div>

                                        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-2 opacity-95"
                                            style="background-image: url('{{ $asetBali['lisBali'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
                                        </div>
                                    </div>

                                    {{-- Pita Kalender Bali 3 Kolom + Segel Tanggal Oktagonal Dewata Nawa Sanga --}}
                                    <div class="relative z-10 border-b border-[#C9A043]/45 bg-[#F6E9F3]/85 px-4 py-3.5">
                                        <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-2.5">
                                            {{-- Kolom Kiri: Hari & Jam --}}
                                            <div data-gsap="kiri" class="text-center space-y-1">
                                                <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-[#8F6A1E]">
                                                    {{ $hariAcara }}
                                                </p>
                                                <span aria-hidden="true" class="block mx-auto h-px w-10 bg-[#C9A043]/55"></span>
                                                <p class="text-[10.5px] font-semibold leading-tight tabular-nums text-[#3A1C33]">
                                                    {{ $rentangWaktu }}
                                                    <span class="block text-[9px] font-bold uppercase tracking-[0.18em] text-[#6D4764]">
                                                        {{ $acara->zona_waktu }}
                                                    </span>
                                                </p>
                                            </div>

                                            {{-- Tengah: Segel Oktagonal 8 Penjuru Dewata Nawa Sanga --}}
                                            <div data-gsap="mekar" class="relative flex items-center justify-center">
                                                <div class="w-[70px] h-[70px] p-[2.5px] bg-gradient-to-br from-[#F0DA96] via-[#C9A043] to-[#8F6A1E] shadow-[0_10px_22px_-6px_rgba(28,10,24,0.48)]"
                                                    style="clip-path: polygon(30% 0%, 70% 0%, 100% 30%, 100% 70%, 70% 100%, 30% 100%, 0% 70%, 0% 30%);">
                                                    <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-b from-[#492340] via-[#371930] to-[#241020] text-[#FFFBF5]"
                                                        style="clip-path: polygon(30% 0%, 70% 0%, 100% 30%, 100% 70%, 70% 100%, 30% 100%, 0% 70%, 0% 30%);">
                                                        <span aria-hidden="true" class="w-1 h-1 rotate-45 mb-0.5 bg-[#F0DA96]"></span>
                                                        <span class="font-serif text-[1.85rem] font-bold leading-none tabular-nums">
                                                            {{ $tanggalAngka }}
                                                        </span>
                                                        <span aria-hidden="true" class="w-1 h-1 rotate-45 mt-1 bg-[#F0DA96]"></span>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Kolom Kanan: Bulan & Tahun --}}
                                            <div data-gsap="kanan" class="text-center space-y-1">
                                                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#8F6A1E]">
                                                    {{ $bulanAcara }}
                                                </p>
                                                <span aria-hidden="true" class="block mx-auto h-px w-10 bg-[#C9A043]/55"></span>
                                                <p class="font-serif text-[1.05rem] font-bold tracking-[0.18em] leading-tight tabular-nums text-[#3A1C33]">
                                                    {{ $tahunAcara }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Ruang Lokasi & Petunjuk Arah Berpilar Samping Candi Bentar --}}
                                    <div class="relative px-7 pt-5 pb-6 text-center space-y-3.5 overflow-hidden">
                                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.24] bali-songket-terang"></div>
                                        <img src="{{ $asetBali['candiUkir'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                            class="pointer-events-none absolute bottom-1 left-1/2 -translate-x-1/2 w-52 opacity-[0.08]">

                                        {{-- Pilar Samping Kiri & Kanan --}}
                                        <span aria-hidden="true" class="pointer-events-none absolute inset-y-3 left-2.5 w-px bg-gradient-to-b from-transparent via-[#C9A043]/50 to-transparent"></span>
                                        <span aria-hidden="true" class="pointer-events-none absolute inset-y-3 right-2.5 w-px bg-gradient-to-b from-transparent via-[#C9A043]/50 to-transparent"></span>

                                        {{-- Ukiran Sudut Patra Punggel Emas --}}
                                        <img src="{{ $asetBali['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                            class="pointer-events-none absolute bottom-1.5 left-1.5 w-10 -scale-y-100 opacity-70">
                                        <img src="{{ $asetBali['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                            class="pointer-events-none absolute bottom-1.5 right-1.5 w-10 -scale-x-100 -scale-y-100 opacity-70">

                                        <div class="relative z-10 space-y-1">
                                            <div class="inline-flex items-center justify-center gap-1.5 text-[8.5px] font-bold uppercase tracking-[0.28em] text-[#8F6A1E]">
                                                <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                                </svg>
                                                <span>Lokasi Acara</span>
                                            </div>
                                            <p data-gsap="naik"
                                                class="bali-sloka text-[1.24rem] sm:text-[1.32rem] font-semibold leading-snug text-[#2E1428]">
                                                {{ $acara->nama_tempat }}
                                            </p>
                                            <p data-gsap="teks" data-gsap-delay="0.06"
                                                class="text-xs leading-relaxed max-w-[274px] mx-auto text-[#5B3B53]">
                                                {{ $acara->alamat_lengkap }}
                                            </p>
                                        </div>

                                        @if ($acara->link_maps)
                                            <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-1">
                                                <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                                    class="bali-tombol-plum text-[#FFFBF5] inline-flex w-full items-center justify-center gap-2 rounded-full px-5 py-2.5 text-xs font-semibold tracking-wide transition active:scale-[0.98]">
                                                    <svg class="w-3.5 h-3.5 shrink-0 text-[#F0DA96]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                                    </svg>
                                                    <span>Buka Google Maps</span>
                                                </a>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Alas Lis Tenun Songket Bali --}}
                                    <div aria-hidden="true" class="h-2 w-full opacity-95"
                                        style="background-image: url('{{ $asetBali['lisBali'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <div aria-hidden="true" class="pointer-events-none relative z-10 h-2.5 w-full opacity-95"
            style="background-image: url('{{ $asetBali['lisBali'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
        </div>
    </div>
@endif

@if ($adaDressCode || (!empty($live['aktif']) && !empty($live['link'])))
    {{-- Tanpa latar solid agar foto latar paralaks Bali tampil alami di balik kartu Dress Code & Live Streaming --}}
    <section class="relative z-10 py-12 px-5 space-y-6">
        @if ($adaDressCode)
            {{-- Paviliun Palet Kain Songket dengan Swatch Berlian 45 Derajat --}}
            <div data-section-dress-code="bali-dewata" data-gsap="kartu"
                class="relative rounded-3xl border-2 border-[#C9A043]/85 bg-[#FFFDFC]/94 backdrop-blur-[2px] px-6 py-9 text-center text-[#3A1C33] shadow-[0_22px_48px_-14px_rgba(18,7,16,0.52)] space-y-4 overflow-hidden kartu-3d">
                <span aria-hidden="true" class="pointer-events-none absolute inset-[5px] rounded-[1.2rem] border border-[#C9A043]/40"></span>
                <img src="{{ $asetBali['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 left-2 w-12 opacity-75">
                <img src="{{ $asetBali['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 right-2 w-12 -scale-x-100 opacity-75">

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.3rem] sm:text-[2.5rem] text-[#3A1C33] leading-tight">
                    Dress Code
                </h2>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 text-xs sm:text-sm text-[#54324C] leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="relative z-10 flex items-center justify-center gap-5 pt-3 pb-1">
                        @foreach ($dressCodeWarna as $hexWarna)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                class="inline-flex items-center justify-center">
                                <span title="{{ $hexWarna }}"
                                    class="block h-10 w-10 rotate-45 rounded-lg ring-2 ring-[#FFFDFC] shadow-[0_6px_14px_rgba(43,21,38,0.28)] border border-[#C9A043]/80"
                                    style="background-color: {{ $hexWarna }};"></span>
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="relative overflow-hidden rounded-3xl border-2 border-[#E8CE82]/85 bg-gradient-to-b from-[#3E1F36]/95 to-[#261122]/96 backdrop-blur-[2px] px-6 py-9 text-center text-[#FBF6FA] shadow-[0_24px_50px_-14px_rgba(14,5,12,0.68)] space-y-3 kartu-3d">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.07] bali-songket-gelap"></div>
                <span aria-hidden="true" class="pointer-events-none absolute inset-[5px] rounded-[1.2rem] border border-[#E8CE82]/35"></span>
                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.3rem] sm:text-[2.5rem] text-[#FFFBF5] leading-tight">
                    Live Streaming
                </h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="relative z-10 text-xs sm:text-sm text-[#F1DFEE]/90 leading-relaxed max-w-xs mx-auto">
                    Bagi keluarga dan sahabat yang berhalangan hadir secara langsung, silakan turut menyaksikan momen suci kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-2">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="bali-tombol-prada inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-semibold tracking-wide transition">
                        <svg class="w-4 h-4 text-[#2B1526]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m16 13 5.223 3.482a.5.5 0 0 0 .777-.416V7.87a.5.5 0 0 0-.752-.432L16 10.5" />
                            <rect x="2" y="6" width="14" height="12" rx="2" />
                        </svg>
                        <span>Gabung Live Streaming</span>
                    </a>
                </div>
            </div>
        @endif
    </section>
@endif

{{-- Our Love Story: Lontar Dwirupa Bali (Folio Terbelah Bergantian Kiri-Kanan dengan Bingkai Lengkung Kori Agung & Segel Oktagonal) --}}
@if ($undangan->fiturAktif('cerita_cinta') && !empty($ceritaList))
    @php
        $romawiBab = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $totalBabCerita = count($ceritaList);
    @endphp
    <section
        data-layout-cerita="bali-dewata"
        class="relative py-14 px-4 sm:px-5 text-[#3A1C33] overflow-hidden bg-gradient-to-b from-[#FAF3F8] via-[#F2E3EE] to-[#EAD7E6]"
    >
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 top-0 h-2.5 opacity-95 z-10 border-b border-[#C9A043]/40"
            style="background-image: url('{{ $asetBali['lisBali'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
        </div>

        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-[0.34] bali-songket-terang"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 10%, rgba(0,0,0,0.92) 90%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 10%, rgba(0,0,0,0.92) 90%, transparent 100%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-24 h-80"
            style="background: radial-gradient(ellipse 75% 58% at 50% 45%, rgba(243,222,157,0.28) 0%, transparent 74%);">
        </div>
        <div data-gsap="kiri" aria-hidden="true" class="pointer-events-none absolute top-3 -left-2 z-0 w-26 sm:w-28 opacity-85">
            <img src="{{ $asetBali['anggrekSudut'] }}" alt="" loading="lazy" decoding="async" class="w-full">
        </div>
        <div data-gsap="kanan" aria-hidden="true" class="pointer-events-none absolute top-3 -right-2 z-0 w-26 sm:w-28 opacity-85">
            <img src="{{ $asetBali['anggrekSudut'] }}" alt="" loading="lazy" decoding="async" class="w-full -scale-x-100">
        </div>

        <div class="relative z-10 mx-auto max-w-[404px] space-y-6">
            {{-- Tajuk Kronik Lontar Dwirupa --}}
            <div data-scroll-scrub class="text-center space-y-1.5">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C9A043]"></span>
                    <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#C9A043]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#8F6A1E]">
                        {{ $undangan->teksKustom('judul_cerita', 'Kisah Cinta Kami') }}
                    </p>
                    <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#C9A043]"></span>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C9A043]"></span>
                </div>
                <h2 class="font-kaligrafi text-[2.65rem] sm:text-[2.9rem] leading-tight text-[#3A1C33]">
                    {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                </h2>
                <div data-gsap="garis" aria-hidden="true" class="flex justify-center pt-0.5">
                    <img src="{{ $asetBali['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async" class="w-40 opacity-95">
                </div>
                @if ($totalBabCerita > 1)
                    <p class="pt-1 text-[9.5px] font-semibold uppercase tracking-[0.28em] text-[#6E4764]">
                        {{ $totalBabCerita }} Babak Perjalanan Kasih
                    </p>
                @endif
            </div>

            {{-- Rangkaian Kartu Folio Terbelah Bergantian (Royal Plum-Songket & Lontar Mutiara) --}}
            <div class="relative">
                @foreach ($ceritaList as $idx => $cerita)
                    @php
                        $urlFotoBab = !$tanpaFoto && !empty($cerita['foto'])
                            ? \App\Support\MediaPublik::url((string) $cerita['foto'])
                            : null;
                        $angkaRomawi = $romawiBab[$idx] ?? (string) ($idx + 1);
                        $ganjil = $idx % 2 === 0;
                        $temaGelap = $ganjil;
                        $keteranganModal = trim(($cerita['judul'] ?? 'Kisah Cinta') . (!empty($cerita['tanggal']) ? ' — ' . $cerita['tanggal'] : ''));
                    @endphp

                    <article data-gsap="{{ $ganjil ? 'kiri' : 'kanan' }}"
                        class="relative rounded-[1.6rem] p-[2px] bg-gradient-to-br from-[#F5E09D] via-[#C9A043] to-[#986F1F] shadow-[0_22px_48px_-14px_rgba(38,16,33,0.40)] kartu-3d">
                        <div class="relative rounded-[1.48rem] overflow-hidden {{ $temaGelap
                            ? 'bg-gradient-to-br from-[#431F3B] via-[#32162C] to-[#210D1D] text-[#FFFBF5]'
                            : 'bg-gradient-to-br from-[#FFFDF9] via-[#FCF4F9] to-[#F3E4EF] text-[#3A1C33]' }}">
                            {{-- Tekstur Brokat Songket & Siluet Angka Romawi Samar --}}
                            <div aria-hidden="true"
                                class="pointer-events-none absolute inset-0 {{ $temaGelap ? 'opacity-[0.11] bali-songket-gelap' : 'opacity-[0.26] bali-songket-terang' }}">
                            </div>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute -bottom-3 {{ $ganjil ? 'right-3' : 'left-3' }} font-serif text-[5.4rem] font-bold leading-none select-none {{ $temaGelap ? 'text-[#F5E09D]/[0.07]' : 'text-[#8F6A1E]/[0.08]' }}">
                                {{ $angkaRomawi }}
                            </span>
                            {{-- Ukiran Sudut Patra Emas di Sudut Bawah Sisi Naskah --}}
                            <img src="{{ $asetBali['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                class="pointer-events-none absolute bottom-2 {{ $ganjil ? 'right-1.5 -scale-x-100 -scale-y-100' : 'left-1.5 -scale-y-100' }} w-9 {{ $temaGelap ? 'opacity-50' : 'opacity-45' }}">

                            @if ($urlFotoBab)
                                {{-- Tata Letak Split-Folio: Potret Lengkung Kori Agung + Naskah Lontar --}}
                                <div class="relative z-10 grid items-stretch gap-3.5 p-3 sm:p-3.5 {{ $ganjil ? 'grid-cols-[120px_1fr] sm:grid-cols-[136px_1fr]' : 'grid-cols-[1fr_120px] sm:grid-cols-[1fr_136px]' }}">
                                    {{-- Kolom Potret Lengkung Kori Agung (Klik untuk Zoom Galeri) --}}
                                    <div class="relative flex flex-col justify-center pb-2.5 {{ $ganjil ? 'order-1' : 'order-2' }}">
                                        <button type="button"
                                            @click="bukaGaleri(@js($urlFotoBab), @js($keteranganModal))"
                                            data-gsap="potret"
                                            aria-label="Lihat foto {{ $cerita['judul'] ?? 'Kisah Cinta' }}"
                                            class="group relative block w-full h-full min-h-[168px] rounded-t-full rounded-b-xl p-[2px] bg-gradient-to-b from-[#FFF1BE] via-[#D4AF37] to-[#986F1F] shadow-[0_12px_24px_-8px_rgba(14,5,13,0.58)] cursor-pointer text-left">
                                            <div class="relative w-full h-full overflow-hidden rounded-t-full rounded-b-[10px] bg-[#1D0B1A]">
                                                <img src="{{ $urlFotoBab }}" alt="{{ $cerita['judul'] ?? 'Cerita Cinta' }}"
                                                    loading="lazy" decoding="async"
                                                    class="w-full h-full aspect-[3/4.2] object-cover object-[50%_20%] group-hover:scale-105 transition duration-700">
                                                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                                    style="background: linear-gradient(180deg, rgba(28,11,25,0.08) 0%, rgba(28,11,25,0) 52%, rgba(28,11,25,0.48) 100%);">
                                                </div>
                                                <span aria-hidden="true"
                                                    class="pointer-events-none absolute inset-[4px] rounded-t-full rounded-b-[7px] ring-1 ring-inset ring-[#FFF8E6]/30"></span>
                                            </div>
                                        </button>

                                        {{-- Segel Oktagonal Dewata Nomor Bab di Kaki Lengkung --}}
                                        <div aria-hidden="true"
                                            class="pointer-events-none absolute bottom-0 left-1/2 -translate-x-1/2 z-20 h-7 w-7 p-[1.5px] bg-gradient-to-br from-[#FFF1BE] via-[#C9A043] to-[#8F6A1E] shadow-[0_6px_12px_rgba(14,5,13,0.52)]"
                                            style="clip-path: polygon(30% 0%, 70% 0%, 100% 30%, 100% 70%, 70% 100%, 30% 100%, 0% 70%, 0% 30%);">
                                            <div class="flex h-full w-full items-center justify-center font-serif text-[10px] font-bold tracking-wider {{ $temaGelap ? 'bg-[#2B1226] text-[#F5E09D]' : 'bg-[#3A1C33] text-[#F5E09D]' }}"
                                                style="clip-path: polygon(30% 0%, 70% 0%, 100% 30%, 100% 70%, 70% 100%, 30% 100%, 0% 70%, 0% 30%);">
                                                {{ $angkaRomawi }}
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Kolom Naskah Lontar Cerita --}}
                                    <div class="relative z-10 flex flex-col justify-center py-1.5 text-left space-y-2 {{ $ganjil ? 'order-2 pr-1' : 'order-1 pl-1.5' }}">
                                        <div class="inline-flex items-center gap-1.5 flex-wrap">
                                            <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 {{ $temaGelap ? 'bg-[#F5E09D]' : 'bg-[#C9A043]' }}"></span>
                                            <span class="text-[8.5px] font-bold uppercase tracking-[0.22em] {{ $temaGelap ? 'text-[#F5E09D]' : 'text-[#8F6A1E]' }}">
                                                Bab {{ $angkaRomawi }}@if (!empty($cerita['tanggal'])) &bull; {{ $cerita['tanggal'] }} @endif
                                            </span>
                                        </div>

                                        <h3 class="bali-sloka text-[1.34rem] sm:text-[1.46rem] font-semibold leading-[1.16] {{ $temaGelap ? 'text-[#FFFBF5]' : 'text-[#3A1C33]' }}">
                                            {{ $cerita['judul'] ?? '' }}
                                        </h3>

                                        <div aria-hidden="true" class="flex items-center gap-1.5 pt-0.5">
                                            <span class="h-px w-10 {{ $temaGelap ? 'bg-gradient-to-r from-[#F0DA96]/85 to-transparent' : 'bg-gradient-to-r from-[#C9A043]/85 to-transparent' }}"></span>
                                            <span class="h-1 w-1 rotate-45 {{ $temaGelap ? 'bg-[#F0DA96]/70' : 'bg-[#C9A043]/70' }}"></span>
                                        </div>

                                        <p class="text-[12px] sm:text-[12.5px] leading-[1.68] {{ $temaGelap ? 'text-[#F3E5F0]/90' : 'text-[#4D2D46]/92' }}">
                                            {{ $cerita['cerita'] ?? '' }}
                                        </p>
                                    </div>
                                </div>
                            @else
                                {{-- Mode Tanpa Foto: Split-Folio Medali Oktagonal Dewata + Naskah Lontar --}}
                                <div class="relative z-10 grid items-center gap-3.5 px-4 py-5 {{ $ganjil ? 'grid-cols-[68px_1fr]' : 'grid-cols-[1fr_68px]' }}">
                                    <div class="flex flex-col items-center justify-center gap-2 {{ $ganjil ? 'order-1' : 'order-2' }}">
                                        <span aria-hidden="true" class="h-5 w-px {{ $temaGelap ? 'bg-gradient-to-b from-transparent to-[#F0DA96]/70' : 'bg-gradient-to-b from-transparent to-[#C9A043]/70' }}"></span>
                                        <div class="h-14 w-14 p-[2px] bg-gradient-to-br from-[#FFF1BE] via-[#C9A043] to-[#8F6A1E] shadow-[0_8px_18px_-4px_rgba(14,5,13,0.45)]"
                                            style="clip-path: polygon(30% 0%, 70% 0%, 100% 30%, 100% 70%, 70% 100%, 30% 100%, 0% 70%, 0% 30%);">
                                            <div class="flex h-full w-full flex-col items-center justify-center {{ $temaGelap ? 'bg-[#281123] text-[#F5E09D]' : 'bg-[#3A1C33] text-[#F5E09D]' }}"
                                                style="clip-path: polygon(30% 0%, 70% 0%, 100% 30%, 100% 70%, 70% 100%, 30% 100%, 0% 70%, 0% 30%);">
                                                <span class="text-[7px] font-bold uppercase tracking-[0.2em] opacity-80 leading-none">Bab</span>
                                                <span class="font-serif text-lg font-bold leading-tight">{{ $angkaRomawi }}</span>
                                            </div>
                                        </div>
                                        <span aria-hidden="true" class="h-5 w-px {{ $temaGelap ? 'bg-gradient-to-t from-transparent to-[#F0DA96]/70' : 'bg-gradient-to-t from-transparent to-[#C9A043]/70' }}"></span>
                                    </div>

                                    <div class="relative z-10 text-left space-y-1.5 {{ $ganjil ? 'order-2' : 'order-1' }}">
                                        @if (!empty($cerita['tanggal']))
                                            <div class="inline-flex items-center gap-1.5">
                                                <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 {{ $temaGelap ? 'bg-[#F5E09D]' : 'bg-[#C9A043]' }}"></span>
                                                <span class="text-[9px] font-bold uppercase tracking-[0.22em] {{ $temaGelap ? 'text-[#F5E09D]' : 'text-[#8F6A1E]' }}">
                                                    {{ $cerita['tanggal'] }}
                                                </span>
                                            </div>
                                        @endif
                                        <h3 class="bali-sloka text-[1.4rem] sm:text-[1.52rem] font-semibold leading-snug {{ $temaGelap ? 'text-[#FFFBF5]' : 'text-[#3A1C33]' }}">
                                            {{ $cerita['judul'] ?? '' }}
                                        </h3>
                                        <p class="text-[12.5px] sm:text-[13px] leading-[1.7] {{ $temaGelap ? 'text-[#F3E5F0]/90' : 'text-[#4D2D46]/92' }}">
                                            {{ $cerita['cerita'] ?? '' }}
                                        </p>
                                    </div>
                                </div>
                            @endif

                            {{-- Lis Tenun Songket Halus Penutup Setiap Lembar Bab --}}
                            <div aria-hidden="true" class="h-1.5 w-full opacity-90 border-t {{ $temaGelap ? 'border-[#E8CE82]/45' : 'border-[#C9A043]/55' }}"
                                style="background-image: url('{{ $asetBali['lisBali'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
                            </div>
                        </div>
                    </article>

                    @if (!$loop->last)
                        {{-- Benang Sutra Emas & Permata Penghubung Antar Bab --}}
                        <div aria-hidden="true" class="flex flex-col items-center justify-center py-0.5">
                            <span class="h-3.5 w-px bg-gradient-to-b from-[#C9A043] to-[#C9A043]/60"></span>
                            <span class="h-2.5 w-2.5 rotate-45 border-[1.5px] border-[#C9A043] bg-gradient-to-br from-[#FFFDF9] to-[#F5E09D] shadow-[0_0_10px_rgba(201,160,67,0.55)]"></span>
                            <span class="h-3.5 w-px bg-gradient-to-b from-[#C9A043]/60 to-[#C9A043]"></span>
                        </div>
                    @endif
                @endforeach
            </div>

            {{-- Penutup Rangkaian Anggrek & Kamboja Menyegel Kisah --}}
            <div data-gsap="mekar" class="flex flex-col items-center gap-2 pt-1 text-center">
                <img src="{{ $asetBali['anggrekBawah'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-48 sm:w-52 opacity-90 drop-shadow-[0_6px_14px_rgba(58,28,51,0.18)]">
                <div class="inline-flex items-center gap-2">
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#C9A043]"></span>
                    <p class="bali-sloka italic text-[14px] font-medium text-[#5A3250]">
                        Menuju babak baru yang abadi
                    </p>
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#C9A043]"></span>
                </div>
            </div>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    {{-- Galeri Pawiwahan: Panggung Plum Gelap + Foto Utama Lengkung Kori Agung + Grid Prada Emas --}}
    <section data-layout-galeri="bali-dewata" class="relative bg-gradient-to-b from-[#2B1526] via-[#34182E] to-[#23101F] py-14 px-5 text-[#FBF6FA] overflow-hidden">
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 top-0 h-2.5 opacity-95 z-20"
            style="background-image: url('{{ $asetBali['lisBali'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
        </div>
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 bottom-0 h-2.5 opacity-95 z-20"
            style="background-image: url('{{ $asetBali['lisBali'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
        </div>
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-[0.14] bali-songket-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 14%, rgba(0,0,0,0.92) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 14%, rgba(0,0,0,0.92) 86%, transparent 100%);">
        </div>

        <div data-scroll-scrub class="relative z-10 text-center mb-6 overflow-hidden space-y-2">
            <div data-gsap="kiri">
                <h2 class="scroll-scrub-kiri font-kaligrafi text-[2.5rem] sm:text-[2.75rem] tracking-[0.01em] text-[#FFFBF5] leading-tight">
                    {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}
                </h2>
            </div>
            <div data-gsap="kanan" data-gsap-delay="0.06">
                <div class="scroll-scrub-kanan flex items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E8CE82]">
                    <span class="h-px w-10 bg-[#E8CE82]/55"></span>
                    <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                    <span class="h-px w-10 bg-[#E8CE82]/55"></span>
                </div>
            </div>
        </div>

        <div class="relative z-10 mx-auto max-w-[404px] grid grid-cols-2 items-stretch gap-3">
            @foreach ($undangan->daftarGaleri as $galeri)
                @php
                    $slotGaleri = $loop->index % 10;
                    $terakhirGaleri = $loop->last;
                    $kelasTile = match ($slotGaleri) {
                        0 => 'col-span-2 aspect-[16/10] rounded-t-[5.5rem] rounded-b-2xl',
                        5 => 'col-span-2 aspect-[16/10] rounded-2xl',
                        1, 6 => $terakhirGaleri ? 'col-span-2 aspect-[16/10] rounded-2xl' : 'col-span-1 aspect-[3/4] rounded-2xl',
                        2, 7 => 'col-span-1 aspect-[3/4] rounded-2xl',
                        3 => $terakhirGaleri ? 'col-span-2 aspect-[16/10] rounded-2xl' : 'col-span-1 aspect-square rounded-2xl',
                        4 => 'col-span-1 aspect-square rounded-2xl',
                        8 => $terakhirGaleri ? 'col-span-2 aspect-[16/10] rounded-2xl' : 'col-span-1 aspect-[4/5] rounded-2xl',
                        default => 'col-span-1 aspect-[4/5] rounded-2xl',
                    };
                    $posisiFokus = in_array($slotGaleri, [4], true) ? 'object-center' : 'object-[50%_20%]';
                @endphp
                <button type="button" @click="bukaGaleri(@js($galeri->urlFoto()), @js($galeri->keterangan))"
                    data-gsap="potret" data-gsap-delay="{{ number_format(($loop->index % 2) * 0.08, 2, '.', '') }}"
                    class="group relative overflow-hidden border-[2px] border-[#E8CE82]/75 bg-[#1F0D1B] shadow-xl cursor-pointer kartu-3d {{ $kelasTile }}">
                    <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri Foto' }}"
                        loading="lazy" decoding="async"
                        class="w-full h-full object-cover {{ $posisiFokus }} group-hover:scale-105 transition duration-700">
                    @if ($galeri->keterangan)
                        <span
                            class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#200E1D]/92 via-[#200E1D]/48 to-transparent px-3 py-2 text-left text-[10.5px] font-medium text-[#FBF6FA] opacity-0 group-hover:opacity-100 transition duration-300">
                            {{ $galeri->keterangan }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>

        <div data-gsap="garis"
            class="relative z-10 mt-7 flex flex-col items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E8CE82]/90">
            <img src="{{ $asetBali['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="w-44 sm:w-52 opacity-95">
        </div>
    </section>
@endif

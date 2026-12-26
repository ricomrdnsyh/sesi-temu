@if ($undangan->fiturAktif('ayat_pembuka'))
    @php
        $teksKutipanMentah = trim((string) ($undangan->kutipan_ayat ?? ''));
        $isiKutipanAyat = $teksKutipanMentah;
        $sumberKutipanAyat = null;

        if (
            $teksKutipanMentah !== '' &&
            preg_match('/^(.*?)\s*\(([^()]{3,60})\)\s*$/us', $teksKutipanMentah, $cocokAyat)
        ) {
            $isiKutipanAyat = trim($cocokAyat[1]);
            $sumberKutipanAyat = trim($cocokAyat[2]);
        }

        $isiKutipanAyat = trim($isiKutipanAyat, " \t\n\r\0\x0B\"'\u{201C}\u{201D}");
        $adaFotoPembuka = !$tanpaFoto && !empty($urlFotoPembuka);
    @endphp

    {{-- Ayat Pembuka: Panggung Sogan Keraton Editorial & Transisi Lengkung Kubah ke Mempelai --}}
    <section data-section-pembuka="keraton"
        class="relative -mt-px bg-gradient-to-b from-[#3E2215] via-[#341C11] to-[#26130A] shadow-[0_-2px_0_0_#3E2215] text-[#FFFBF4] px-5 pt-10 pb-16 overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.075]"
            style="background-image: url('{{ $asetJawa['batikLatar'] }}'); background-size: 320px auto; background-repeat: repeat; -webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 16%, rgba(0,0,0,0.95) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 16%, rgba(0,0,0,0.95) 84%, transparent 100%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-8 h-80"
            style="background: radial-gradient(ellipse 76% 58% at 50% 40%, rgba(230,201,135,0.16) 0%, rgba(163,118,52,0.08) 48%, transparent 74%);">
        </div>
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 top-0 h-2.5 opacity-60 border-b border-[#D7BB83]/35"
            style="background-image: url('{{ $asetJawa['kawungSogan'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
        </div>

        {{-- Aksen Daun Emas & Ukiran Sudut Keraton --}}
        <img src="{{ $asetJawa['daunSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -left-1 w-24 sm:w-28 opacity-45">
        <img src="{{ $asetJawa['daunSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -right-1 w-24 sm:w-28 -scale-x-100 opacity-45">

        <div class="relative z-10 mx-auto max-w-[392px]">
            {{-- Mahkota Gunungan Keraton sebagai Pembuka Visual --}}
            <div data-gsap="turun" aria-hidden="true" class="flex items-center justify-center gap-3 pb-5">
                <span class="h-px w-12 bg-gradient-to-r from-transparent via-[#D7BB83]/65 to-[#E6C987]/45"></span>
                <span class="h-1.5 w-1.5 rotate-45 bg-[#E6C987]"></span>
                <img src="{{ $asetJawa['gunungan'] }}" alt="" loading="lazy" decoding="async"
                    class="w-11 sm:w-12 opacity-95 drop-shadow-[0_6px_16px_rgba(14,7,3,0.72)] animasi-ayun-3d">
                <span class="h-1.5 w-1.5 rotate-45 bg-[#E6C987]"></span>
                <span class="h-px w-12 bg-gradient-to-l from-transparent via-[#D7BB83]/65 to-[#E6C987]/45"></span>
            </div>

            {{-- Bingkai Potret Gapura Keraton Prada Emas --}}
            @if ($adaFotoPembuka)
                <div data-gsap="potret" class="relative mx-auto max-w-[340px]">
                    <figure
                        class="relative rounded-t-[8.75rem] rounded-b-[1.5rem] p-[2px] bg-gradient-to-b from-[#F5E6B8] via-[#CFA44E] to-[#8C6120] shadow-[0_28px_54px_-16px_rgba(10,5,2,0.88)] kartu-3d">
                        <div
                            class="relative overflow-hidden rounded-t-[8.6rem] rounded-b-[1.38rem] bg-[#1D0F08] p-2 pb-3">
                            <div
                                class="relative overflow-hidden rounded-t-[8.1rem] rounded-b-[1rem] bg-[#2B180F] ring-1 ring-[#F3E5AB]/30">
                                <img src="{{ $urlFotoPembuka }}"
                                    alt="{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                    data-gsap-scrub="foto" loading="lazy" decoding="async"
                                    class="w-full aspect-[4/4.2] object-cover object-top">
                                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                    style="background: linear-gradient(180deg, rgba(24,12,6,0.06) 0%, rgba(24,12,6,0) 60%, rgba(24,12,6,0.48) 100%);">
                                </div>
                            </div>

                            <figcaption
                                class="relative z-10 pt-3 px-3 flex items-center justify-between gap-3 text-[#F3E5AB]">
                                <span data-gsap="kiri"
                                    class="inline-flex items-baseline gap-1 font-serif text-[13px] font-bold tracking-[0.16em] leading-none">
                                    <span>{{ $undangan->inisialPria() }}</span>
                                    <span class="font-kaligrafi text-lg font-normal text-[#E6C987]">&amp;</span>
                                    <span>{{ $undangan->inisialWanita() }}</span>
                                </span>

                                <span aria-hidden="true" class="flex-1 flex items-center gap-1.5">
                                    <span class="h-px flex-1 bg-gradient-to-r from-[#D7BB83]/35 to-[#E6C987]/70"></span>
                                    <span class="h-1.5 w-1.5 rotate-45 bg-[#E6C987]"></span>
                                    <span class="h-px flex-1 bg-gradient-to-l from-[#D7BB83]/35 to-[#E6C987]/70"></span>
                                </span>

                                <span data-gsap="kanan"
                                    class="text-[9.5px] font-bold uppercase tracking-[0.22em] text-[#F3E5AB]/85 tabular-nums leading-none">
                                    {{ $tanggalTitik }}
                                </span>
                            </figcaption>
                        </div>
                    </figure>
                </div>
            @else
                <div data-gsap="mekar" class="flex items-center justify-center gap-3 pb-1">
                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#D7BB83]/70"></span>
                    <div
                        class="inline-flex items-center gap-2.5 rounded-full border border-[#D7BB83]/65 bg-[#1D0F08]/80 px-5 py-1.5 shadow-md">
                        <span data-gsap="kiri"
                            class="font-serif text-lg font-bold tracking-[0.14em] text-[#FFFBF4] leading-none">
                            {{ $undangan->inisialPria() }}
                        </span>
                        <span aria-hidden="true"
                            class="font-kaligrafi text-xl text-[#E6C987] leading-none pt-0.5">&amp;</span>
                        <span data-gsap="kanan"
                            class="font-serif text-lg font-bold tracking-[0.14em] text-[#FFFBF4] leading-none">
                            {{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#D7BB83]/70"></span>
                </div>
            @endif

            {{-- Blok Kutipan Editorial di Atas Panggung Sogan Keraton --}}
            @if ($isiKutipanAyat !== '')
                <div class="relative {{ $adaFotoPembuka ? 'pt-7' : 'pt-6' }} px-3 text-center">
                    <div data-gsap="mekar" aria-hidden="true" class="flex items-center justify-center gap-3 pb-2">
                        <span
                            class="h-px w-12 bg-gradient-to-r from-transparent via-[#D7BB83]/55 to-[#E6C987]/85"></span>
                        <span
                            class="font-serif text-[2.4rem] leading-[0.6] text-[#E6C987] pt-2 select-none">&ldquo;</span>
                        <span
                            class="h-px w-12 bg-gradient-to-l from-transparent via-[#D7BB83]/55 to-[#E6C987]/85"></span>
                    </div>

                    <div class="relative px-4 py-2">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute left-0 top-1 bottom-1 w-px bg-gradient-to-b from-transparent via-[#D7BB83]/45 to-transparent"></span>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute right-0 top-1 bottom-1 w-px bg-gradient-to-b from-transparent via-[#D7BB83]/45 to-transparent"></span>

                        <blockquote data-gsap="teks" data-gsap-delay="0.06"
                            class="font-serif italic text-[14px] sm:text-[15px] leading-[1.9] tracking-[0.01em] text-[#FFF8EC]/95 max-w-[324px] mx-auto">
                            {{ $isiKutipanAyat }}
                        </blockquote>
                    </div>

                    <div data-gsap="garis" class="flex flex-col items-center gap-3 pt-4">
                        <div class="inline-flex items-center gap-2.5">
                            <span aria-hidden="true"
                                class="h-px w-7 bg-gradient-to-r from-transparent to-[#D7BB83]/75"></span>
                            <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#E6C987]"></span>
                            <p class="text-[9.5px] font-bold uppercase tracking-[0.28em] text-[#F3E5AB]">
                                {{ $sumberKutipanAyat ?: $undangan->teksKustom('label_ayat_pembuka', 'Doa & Ikatan Suci') }}
                            </p>
                            <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#E6C987]"></span>
                            <span aria-hidden="true"
                                class="h-px w-7 bg-gradient-to-l from-transparent to-[#D7BB83]/75"></span>
                        </div>

                        <img src="{{ $asetJawa['ukiranPembatas'] }}" alt="" aria-hidden="true"
                            loading="lazy" decoding="async"
                            class="w-44 sm:w-48 opacity-90 drop-shadow-[0_4px_12px_rgba(10,5,2,0.65)]">
                    </div>
                </div>
            @endif
        </div>

        {{-- Transisi Lengkung Kubah Keraton Prada Emas Menyatu ke Panggung Mempelai Gading --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-20 leading-none">
            <svg viewBox="0 0 480 38" preserveAspectRatio="none" class="block w-full h-8 sm:h-9">
                <path d="M0 38 L0 28 Q120 28 180 15 Q240 2 300 15 Q360 28 480 28 L480 38 Z" fill="#FAF3E8" />
                <path d="M0 28 Q120 28 180 15 Q240 2 300 15 Q360 28 480 28" fill="none" stroke="#C69D4F"
                    stroke-width="1.8" />
                <path d="M0 23 Q120 23 180 10 Q240 -2 300 10 Q360 23 480 23" fill="none" stroke="#F3E5AB"
                    stroke-width="0.9" opacity="0.65" />
            </svg>
        </div>
    </section>
@endif

{{-- Mempelai: Panggung Gading Keraton & Dua Plakat Potret Kanopi Sogan Prada Emas --}}
<section data-layout-mempelai="keraton"
    class="relative -mt-px bg-[#FAF3E8] pt-10 pb-16 px-5 text-[#2B180F] overflow-hidden">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.045]"
        style="background-image: url('{{ $asetJawa['batikLatar'] }}'); background-size: 320px auto; background-repeat: repeat; -webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%);">
    </div>
    <img src="{{ $asetJawa['daunSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-0 left-0 w-24 opacity-50">
    <img src="{{ $asetJawa['daunSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-0 right-0 w-24 -scale-x-100 opacity-50">

    <div class="relative z-10 mx-auto max-w-[404px] space-y-9">
        <div class="text-center space-y-2.5 px-2">
            <div data-gsap="turun">
                <img src="{{ $asetJawa['gunungan'] }}" alt="" loading="lazy" decoding="async"
                    class="w-11 mx-auto drop-shadow-[0_4px_10px_rgba(43,24,15,0.22)] animasi-ayun-3d">
            </div>

            <div data-gsap="turun" data-gsap-delay="0.04" class="flex items-center justify-center gap-2.5 pt-0.5">
                <span aria-hidden="true" class="h-px w-9 bg-gradient-to-r from-transparent to-[#C5A467]"></span>
                <p class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#8C6823]">
                    The Bride &amp; Groom
                </p>
                <span aria-hidden="true" class="h-px w-9 bg-gradient-to-l from-transparent to-[#C5A467]"></span>
            </div>

            <h2 data-gsap="naik"
                class="font-kaligrafi text-[2.25rem] sm:text-[2.45rem] leading-[1.14] tracking-[0.01em] text-[#472A1C]">
                {{ $undangan->teksKustom('judul_mempelai', 'We Are Getting Married!') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.08"
                class="text-xs text-[#472A1C]/82 leading-relaxed max-w-[310px] mx-auto">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan upacara pernikahan putra-putri kami:') }}
            </p>
        </div>

        @php
            $daftarMempelaiKeraton = [
                [
                    'nomor' => 'I',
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
                    'arah' => 'kiri',
                ],
                [
                    'nomor' => 'II',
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
                    'arah' => 'kanan',
                ],
            ];
        @endphp

        @foreach ($daftarMempelaiKeraton as $m)
            <article data-gsap="kartu"
                class="group relative rounded-[1.75rem] border border-[#D7BB83]/85 bg-[#FFFAF5] shadow-[0_24px_52px_-20px_rgba(43,24,15,0.32)] overflow-hidden kartu-3d">
                {{-- Header Prasasti Sogan Tipis di Puncak Kartu --}}
                <div
                    class="relative z-20 flex items-center justify-between px-5 py-2.5 bg-gradient-to-r from-[#381F13] via-[#472A1C] to-[#321B10] border-b border-[#D7BB83]/45 overflow-hidden">
                    <img src="{{ $asetJawa['kawungSogan'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async"
                        class="pointer-events-none absolute inset-0 w-full h-full object-cover opacity-[0.12]">
                    <div class="relative z-10 flex items-center gap-2">
                        <span class="font-serif text-[11px] font-semibold text-[#F3E5AB]">{{ $m['nomor'] }}</span>
                        <span aria-hidden="true" class="h-3 w-px bg-[#D7BB83]/45"></span>
                        <span class="text-[9px] font-semibold uppercase tracking-[0.3em] text-[#FFFBF4]/88">
                            {{ $m['labelInggris'] }}
                        </span>
                    </div>
                    <div class="relative z-10 flex items-center gap-1.5">
                        <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#E6C987]"></span>
                        <span class="text-[9px] font-bold uppercase tracking-[0.24em] text-[#F3E5AB]">
                            {{ $m['peran'] }}
                        </span>
                    </div>
                </div>

                {{-- Panggung Potret Kanopi Sogan & Alas Gading Keraton --}}
                <div class="relative pt-8 pb-5 px-5">
                    {{-- Kanopi Atas Sogan Joglo-Batik --}}
                    <div aria-hidden="true"
                        class="pointer-events-none absolute inset-x-0 top-0 h-[56%] bg-gradient-to-b from-[#3E2215] via-[#472A1C] to-[#2B180F] overflow-hidden">
                        <img src="{{ $asetJawa['latarJoglo'] }}" alt="" loading="lazy" decoding="async"
                            class="absolute inset-0 w-full h-full object-cover object-bottom opacity-[0.18]">
                        <div class="absolute inset-0 opacity-[0.09]"
                            style="background-image: url('{{ $asetJawa['batikLatar'] }}'); background-size: 260px auto; background-repeat: repeat;">
                        </div>
                        <div class="absolute inset-0"
                            style="background: radial-gradient(ellipse 74% 62% at 50% 45%, rgba(230,201,135,0.22) 0%, transparent 72%);">
                        </div>
                        {{-- Transisi Lengkung Halus Menuju Alas Gading --}}
                        <svg viewBox="0 0 400 32" preserveAspectRatio="none"
                            class="absolute inset-x-0 bottom-0 w-full h-7 block">
                            <path d="M0 32 L0 22 Q200 -4 400 22 L400 32 Z" fill="#FFFAF5" />
                            <path d="M0 22 Q200 -4 400 22" fill="none" stroke="#D7BB83" stroke-width="1.4"
                                opacity="0.8" />
                        </svg>
                    </div>

                    {{-- Bingkai Medali Oval Ukiran Keraton Prada Emas + Mahkota Gunungan + Ronce Melati + Bunga Sogan --}}
                    <div
                        class="relative z-10 mx-auto w-[236px] sm:w-[252px] aspect-[3/3.95] flex items-center justify-center">
                        <div data-gsap="potret" class="relative w-full h-full flex items-center justify-center">
                            {{-- Pendar hangat emas lembut di belakang bingkai --}}
                            <div aria-hidden="true"
                                class="pointer-events-none absolute inset-4 rounded-[50%] opacity-65"
                                style="background: radial-gradient(ellipse at center, rgba(230,201,135,0.38) 0%, rgba(215,187,131,0) 72%);">
                            </div>

                            {{-- Mahkota Gunungan Wayang di puncak lengkung --}}
                            <div class="pointer-events-none absolute -top-5 inset-x-0 flex justify-center z-30">
                                <div data-gsap="turun" data-gsap-delay="0.06">
                                    <img src="{{ $asetJawa['gunungan'] }}" alt="" aria-hidden="true"
                                        loading="lazy" decoding="async"
                                        class="w-10 sm:w-11 drop-shadow-[0_4px_10px_rgba(14,7,3,0.55)]">
                                </div>
                            </div>

                            {{-- Potret Mempelai Oval --}}
                            <div
                                class="absolute inset-x-[14%] inset-y-[10%] rounded-[50%] overflow-hidden bg-[#472A1C] shadow-[0_18px_34px_-10px_rgba(43,24,15,0.5)]">
                                @if (!$tanpaFoto && $m['foto'])
                                    <div data-gsap-scrub="foto" class="w-full h-full">
                                        <img src="{{ $m['foto'] }}" alt="{{ $m['lengkap'] }}" loading="lazy"
                                            decoding="async"
                                            class="w-full h-full object-cover object-top scale-[1.03] group-hover:scale-[1.07] transition duration-700">
                                    </div>
                                    <div aria-hidden="true"
                                        class="pointer-events-none absolute inset-0 rounded-[50%] shadow-[inset_0_0_24px_rgba(43,24,15,0.28)]">
                                    </div>
                                @else
                                    <div
                                        class="w-full h-full flex flex-col items-center justify-center gap-1.5 bg-gradient-to-b from-[#5D3927] via-[#472A1C] to-[#2B180F] text-[#F3E5AB]">
                                        <span
                                            class="text-[8.5px] uppercase tracking-[0.28em] text-[#D7BB83]/90">Mempelai</span>
                                        <span
                                            class="font-serif text-5xl font-semibold leading-none">{{ $m['inisial'] }}</span>
                                    </div>
                                @endif
                            </div>

                            {{-- Bingkai Vektor Ukiran Keraton Sogan Prada Emas + Ronce Melati --}}
                            <svg aria-hidden="true" viewBox="0 0 300 400" fill="none"
                                class="pointer-events-none relative z-20 w-full h-full drop-shadow-[0_6px_14px_rgba(43,24,15,0.3)]">
                                <defs>
                                    <linearGradient id="soganPrada{{ $loop->index }}" x1="20" y1="15"
                                        x2="280" y2="385" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#F5E2AC" />
                                        <stop offset="32%" stop-color="#CFA654" />
                                        <stop offset="68%" stop-color="#9A6F2B" />
                                        <stop offset="100%" stop-color="#EBD197" />
                                    </linearGradient>
                                </defs>

                                <ellipse cx="150" cy="200" rx="121" ry="169"
                                    stroke="url(#soganPrada{{ $loop->index }})" stroke-width="1.2"
                                    stroke-dasharray="3 5" opacity="0.78" />
                                <ellipse cx="150" cy="200" rx="113" ry="162"
                                    stroke="url(#soganPrada{{ $loop->index }})" stroke-width="2.6" />
                                <ellipse cx="150" cy="200" rx="106" ry="155"
                                    stroke="#5A3724" stroke-width="0.9" opacity="0.55" />

                                <path d="M37 142 C18 160 16 182 28 200 C16 218 18 240 37 258"
                                    stroke="url(#soganPrada{{ $loop->index }})" stroke-width="2.1"
                                    stroke-linecap="round" />
                                <path d="M40 162 C25 174 24 189 33 200 C24 211 25 226 40 238" stroke="#6E4427"
                                    stroke-width="1.25" stroke-linecap="round" opacity="0.82" />
                                <path d="M27 200 C14 195 10 183 18 175 C23 171 29 175 27 183"
                                    stroke="url(#soganPrada{{ $loop->index }})" stroke-width="1.5"
                                    stroke-linecap="round" />
                                <path d="M27 200 C14 205 10 217 18 225 C23 229 29 225 27 217"
                                    stroke="url(#soganPrada{{ $loop->index }})" stroke-width="1.5"
                                    stroke-linecap="round" />
                                <polygon points="26,193 33,200 26,207 19,200" fill="#472A1C" stroke="#EBD197"
                                    stroke-width="1.3" />

                                <path d="M263 142 C282 160 284 182 272 200 C284 218 282 240 263 258"
                                    stroke="url(#soganPrada{{ $loop->index }})" stroke-width="2.1"
                                    stroke-linecap="round" />
                                <path d="M260 162 C275 174 276 189 267 200 C276 211 275 226 260 238" stroke="#6E4427"
                                    stroke-width="1.25" stroke-linecap="round" opacity="0.82" />
                                <path d="M273 200 C286 195 290 183 282 175 C277 171 271 175 273 183"
                                    stroke="url(#soganPrada{{ $loop->index }})" stroke-width="1.5"
                                    stroke-linecap="round" />
                                <path d="M273 200 C286 205 290 217 282 225 C277 229 271 225 273 217"
                                    stroke="url(#soganPrada{{ $loop->index }})" stroke-width="1.5"
                                    stroke-linecap="round" />
                                <polygon points="274,193 281,200 274,207 267,200" fill="#472A1C" stroke="#EBD197"
                                    stroke-width="1.3" />

                                <path d="M108 42 C125 25 138 22 150 29 C162 22 175 25 192 42"
                                    stroke="url(#soganPrada{{ $loop->index }})" stroke-width="2"
                                    stroke-linecap="round" />
                                <path d="M122 44 C133 34 142 32 150 36 C158 32 167 34 178 44" stroke="#6E4427"
                                    stroke-width="1.1" stroke-linecap="round" opacity="0.75" />
                                <circle cx="104" cy="46" r="2.7" fill="#EBD197" />
                                <circle cx="196" cy="46" r="2.7" fill="#EBD197" />

                                <g opacity="0.92">
                                    <path d="M62 84 C50 104 45 124 46 142" stroke="#EBD197" stroke-width="1"
                                        stroke-linecap="round" />
                                    <circle cx="57" cy="96" r="2.6" fill="#FFFDF8" stroke="#C69D4F"
                                        stroke-width="0.8" />
                                    <circle cx="51" cy="110" r="2.5" fill="#FFFDF8" stroke="#C69D4F"
                                        stroke-width="0.8" />
                                    <circle cx="47" cy="124" r="2.4" fill="#FFFDF8" stroke="#C69D4F"
                                        stroke-width="0.8" />
                                    <path d="M44 136 L46 145 L49 136 Z" fill="#EBD197" />

                                    <path d="M238 84 C250 104 255 124 254 142" stroke="#EBD197" stroke-width="1"
                                        stroke-linecap="round" />
                                    <circle cx="243" cy="96" r="2.6" fill="#FFFDF8" stroke="#C69D4F"
                                        stroke-width="0.8" />
                                    <circle cx="249" cy="110" r="2.5" fill="#FFFDF8" stroke="#C69D4F"
                                        stroke-width="0.8" />
                                    <circle cx="253" cy="124" r="2.4" fill="#FFFDF8" stroke="#C69D4F"
                                        stroke-width="0.8" />
                                    <path d="M251 136 L254 145 L256 136 Z" fill="#EBD197" />
                                </g>

                                <path d="M114 358 C129 371 141 374 150 368 C159 374 171 371 186 358"
                                    stroke="url(#soganPrada{{ $loop->index }})" stroke-width="1.8"
                                    stroke-linecap="round" />
                                <polygon points="150,356 157,363 150,370 143,363" fill="#472A1C" stroke="#EBD197"
                                    stroke-width="1.2" />
                            </svg>
                        </div>

                        {{-- Karangan bunga mawar & melati sogan mekar halus memeluk dasar bingkai oval --}}
                        <div data-gsap="bunga-mekar" data-gsap-delay="0.14" aria-hidden="true"
                            class="pointer-events-none absolute -bottom-3 -inset-x-[7%] w-[114%] max-w-none z-30 origin-bottom">
                            <img src="{{ $asetJawa['bungaDepan'] }}" alt="" loading="lazy" decoding="async"
                                class="block w-full drop-shadow-[0_6px_12px_rgba(43,24,15,0.22)]">
                        </div>
                    </div>
                </div>

                {{-- Bagian Nama & Silsilah Mempelai --}}
                <div class="relative z-10 px-6 pt-1 pb-7 text-center space-y-2">
                    <p data-gsap="{{ $m['arah'] }}"
                        class="font-kaligrafi text-[2.35rem] sm:text-[2.55rem] text-[#472A1C] leading-[1.08]">
                        {{ $m['panggilan'] }}
                    </p>
                    <h3 data-gsap="teks" data-gsap-delay="0.06"
                        class="font-serif text-[1.08rem] sm:text-xl font-bold text-[#2B180F] leading-snug">
                        {{ $m['lengkap'] }}
                    </h3>

                    <div aria-hidden="true" class="flex justify-center pt-0.5">
                        <img src="{{ $asetJawa['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                            class="w-32 sm:w-36 opacity-80">
                    </div>

                    @if ($m['ayah'] || $m['ibu'])
                        <p data-gsap="teks" data-gsap-delay="0.10"
                            class="text-xs text-[#472A1C]/82 leading-relaxed pt-0.5">
                            <span
                                class="block text-[9.5px] font-bold uppercase tracking-[0.22em] text-[#8C6823] mb-0.5">
                                {{ $m['labelOrtu'] }}
                            </span>
                            {{ $m['ayah'] }} &amp; {{ $m['ibu'] }}
                        </p>
                    @endif

                    @if ($m['instagram'] !== '')
                        <div data-gsap="mekar" data-gsap-delay="0.12" class="pt-2">
                            <a href="https://instagram.com/{{ $m['instagram'] }}" target="_blank" rel="noopener"
                                class="jawa-tombol-emas inline-flex items-center gap-1.5 rounded-full px-4 py-1.5 text-[11px] font-medium transition">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                    <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                                </svg>
                                <span>{{ $m['instagram'] }}</span>
                            </a>
                        </div>
                    @endif
                </div>
            </article>

            @if ($loop->first)
                <div class="flex items-center justify-center gap-4 py-1" aria-hidden="true">
                    <span data-gsap="garis"
                        class="h-px flex-1 max-w-[92px] bg-gradient-to-r from-transparent via-[#C5A467]/85 to-[#8C6823]"></span>
                    <div data-gsap="mekar" class="relative w-12 h-12 flex items-center justify-center">
                        <span
                            class="absolute -inset-1 rounded-full border border-dashed border-[#C5A467]/80 animasi-orbit"></span>
                        <div
                            class="w-10 h-10 rounded-full bg-gradient-to-b from-[#5A3523] to-[#3B2114] border-2 border-[#D7BB83] shadow-md flex items-center justify-center">
                            <span class="font-kaligrafi text-2xl text-[#F3E5AB] leading-none pt-0.5">&amp;</span>
                        </div>
                    </div>
                    <span data-gsap="garis"
                        class="h-px flex-1 max-w-[92px] bg-gradient-to-l from-transparent via-[#C5A467]/85 to-[#8C6823]"></span>
                </div>
            @endif
        @endforeach
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    <div data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
        class="relative h-80 sm:h-[22rem] w-full overflow-hidden bg-[#472A1C]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Momen Bahagia {{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                loading="lazy" decoding="async"
                class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-[50%_40%]"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, rgba(250,243,232,0.86) 0%, rgba(250,243,232,0.22) 12%, rgba(71,42,28,0) 24%, rgba(71,42,28,0) 74%, rgba(71,42,28,0.58) 89%, #472A1C 100%);">
        </div>
    </div>
@endif

@if ($undangan->fiturAktif('hitung_mundur') && $acaraPertama && $isoTarget)
    <section data-layout-countdown="keraton" x-data="{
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
        class="relative -mt-px bg-[#472A1C] shadow-[0_0_0_2px_#472A1C] text-[#FFFAF5] px-6 pt-12 pb-16 text-center overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.05]"
            style="background-image: url('{{ $asetJawa['batikLatar'] }}'); background-size: 320px auto; background-repeat: repeat; -webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 22%, rgba(0,0,0,0.9) 78%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 22%, rgba(0,0,0,0.9) 78%, transparent 100%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 74% 56% at 50% 48%, rgba(230,201,135,0.12) 0%, transparent 74%);">
        </div>

        <div class="relative z-10 max-w-md mx-auto space-y-5">
            <img src="{{ $asetJawa['gunungan'] }}" alt="" data-gsap="turun" loading="lazy"
                decoding="async" class="w-14 mx-auto drop-shadow-lg">

            <div data-gsap="naik" class="space-y-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true"
                        class="h-px w-7 bg-gradient-to-r from-transparent to-[#D7BB83]/80"></span>
                    <p class="text-[9.5px] font-semibold uppercase tracking-[0.34em] text-[#E6C987]">
                        Menuju Hari Bahagia
                    </p>
                    <span aria-hidden="true"
                        class="h-px w-7 bg-gradient-to-l from-transparent to-[#D7BB83]/80"></span>
                </div>
                <h2
                    class="font-kaligrafi text-[2.25rem] sm:text-[2.5rem] tracking-[0.02em] text-[#FFFBF4] leading-tight">
                    {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}</h2>
            </div>

            {{-- Empat Kapsul Prada Emas-Sogan Sebaris Khas Jawa Kedaton --}}
            <div class="grid grid-cols-4 gap-2 sm:gap-3 pt-1.5 panggung-3d">
                @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                    <div data-gsap="mekar" data-gsap-delay="{{ number_format($loop->index * 0.07, 2, '.', '') }}"
                        class="relative rounded-full border-2 border-[#D7BB83]/85 bg-gradient-to-b from-[#5A3523] via-[#3A2116] to-[#24120A] py-4 px-1 shadow-[0_16px_30px_-10px_rgba(18,9,4,0.78)]">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-1 rounded-full border border-[#F3E5AB]/30"></span>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -top-1 left-1/2 -translate-x-1/2 h-2 w-2 rotate-45 bg-[#E6C987] border border-[#2B180F]"></span>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -bottom-1 left-1/2 -translate-x-1/2 h-2 w-2 rotate-45 bg-[#E6C987] border border-[#2B180F]"></span>

                        <div class="relative z-10 font-serif text-2xl sm:text-[1.8rem] font-bold leading-none text-[#FFF8EC] tabular-nums drop-shadow-[0_2px_8px_rgba(0,0,0,0.45)]"
                            x-text="{{ $var }}"
                            x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                            00</div>
                        <span aria-hidden="true"
                            class="relative z-10 mx-auto my-1.5 block h-px w-6 bg-gradient-to-r from-transparent via-[#D7BB83]/80 to-transparent"></span>
                        <div class="relative z-10 text-[8.5px] uppercase tracking-[0.22em] font-bold text-[#F3E5AB]">
                            {{ $label }}</div>
                    </div>
                @endforeach
            </div>

            <p data-gsap="teks" class="text-xs text-[#FFFAF5]/85 max-w-xs mx-auto leading-relaxed pt-1">
                {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Merupakan kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.') }}
            </p>

            @if ($googleCalUrl)
                <div data-gsap="mekar" data-gsap-delay="0.06" class="pt-1">
                    <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                        class="jawa-tombol-emas inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs sm:text-sm font-medium transition">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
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

        @if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
            {{-- Transisi Lengkung Kubah Joglo / Gunungan Ogee Emas ke Panggung Acara Gading --}}
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-20 leading-none">
                <svg viewBox="0 0 480 42" preserveAspectRatio="none" class="block w-full h-9 sm:h-10">
                    <path d="M0 42 L0 32 C96 32 156 26 204 12 C222 6 232 4 240 4 C248 4 258 6 276 12 C324 26 384 32 480 32 L480 42 Z"
                        fill="#FAF3E8" />
                    <path d="M0 32 C96 32 156 26 204 12 C222 6 232 4 240 4 C248 4 258 6 276 12 C324 26 384 32 480 32"
                        fill="none" stroke="#C69D4F" stroke-width="1.8" />
                    <path d="M0 27 C96 27 156 21 204 8 C222 2 232 0.5 240 0.5 C248 0.5 258 2 276 8 C324 21 384 27 480 27"
                        fill="none" stroke="#F3E5AB" stroke-width="0.85" opacity="0.6" />
                    <polygon points="240,1 245,6 240,11 235,6" fill="#472A1C" stroke="#F3E5AB" stroke-width="1.2" />
                </svg>
            </div>
        @endif
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    {{-- Rangkaian Acara: Paviliun Joglo Keraton Mataram di Atas Panggung Gading Sogan --}}
    <section data-layout-acara="keraton"
        class="relative -mt-px bg-gradient-to-b from-[#FAF3E8] via-[#F5EBD9] to-[#EFE1C9] border-b border-[#D7BB83]/55 px-5 pt-9 pb-16 space-y-8 overflow-hidden text-[#2B180F]">
        <svg aria-hidden="true" class="pointer-events-none absolute inset-0 w-full h-full opacity-[0.08]"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 10%, rgba(0,0,0,0.92) 90%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 10%, rgba(0,0,0,0.92) 90%, transparent 100%);">
            <defs>
                <pattern id="sogan-acara-kawung" width="52" height="52" patternUnits="userSpaceOnUse">
                    <path d="M26 0 L52 26 L26 52 L0 26 Z" fill="none" stroke="#9C7634" stroke-width="0.6" opacity="0.55" />
                    <ellipse cx="26" cy="14" rx="5.5" ry="11" fill="none" stroke="#7A4E28" stroke-width="0.95" />
                    <ellipse cx="26" cy="38" rx="5.5" ry="11" fill="none" stroke="#7A4E28" stroke-width="0.95" />
                    <ellipse cx="14" cy="26" rx="11" ry="5.5" fill="none" stroke="#7A4E28" stroke-width="0.95" />
                    <ellipse cx="38" cy="26" rx="11" ry="5.5" fill="none" stroke="#7A4E28" stroke-width="0.95" />
                    <circle cx="26" cy="26" r="2.2" fill="#9C7634" />
                    <circle cx="0" cy="0" r="2" fill="#9C7634" opacity="0.7" />
                    <circle cx="52" cy="0" r="2" fill="#9C7634" opacity="0.7" />
                    <circle cx="0" cy="52" r="2" fill="#9C7634" opacity="0.7" />
                    <circle cx="52" cy="52" r="2" fill="#9C7634" opacity="0.7" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#sogan-acara-kawung)" />
        </svg>
        <img src="{{ $asetJawa['daunSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-0 left-0 w-20 opacity-45">
        <img src="{{ $asetJawa['daunSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-0 right-0 w-20 -scale-x-100 opacity-45">

        <div class="relative z-10 text-center space-y-2">
            <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C5A467]"></span>
                <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#8C6823]">
                    Waktu &amp; Tempat
                </p>
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C5A467]"></span>
            </div>
            <h2 data-gsap="naik"
                class="font-kaligrafi text-[2.25rem] sm:text-[2.5rem] tracking-[0.02em] text-[#472A1C] leading-tight">
                {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}
            </h2>
            <div data-gsap="garis" aria-hidden="true" class="flex justify-center">
                <img src="{{ $asetJawa['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                    class="w-36 sm:w-40 opacity-85">
            </div>
        </div>

        <div class="relative z-10 mx-auto max-w-[404px] space-y-9">
            @php
                $romawiAcara = ['I', 'II', 'III', 'IV', 'V', 'VI'];
            @endphp

            @foreach ($undangan->daftarAcara as $acara)
                @php
                    $labelRomawi = $romawiAcara[$loop->index] ?? (string) $loop->iteration;
                    $bulanSingkat = $acara->tanggal_acara->locale('id')->translatedFormat('F');
                @endphp

                <article data-gsap="kartu" class="relative pt-5 drop-shadow-[0_18px_30px_rgba(43,24,15,0.24)]">
                    {{-- Mahkota Gunungan Bertengger di Puncak Bubungan Joglo --}}
                    <div data-gsap="turun" class="relative z-30 -mb-4 flex justify-center">
                        <img src="{{ $asetJawa['gunungan'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="w-10 sm:w-11 drop-shadow-[0_6px_12px_rgba(14,7,3,0.75)] animasi-ayun-3d">
                    </div>

                    {{-- Atap Trapesium Joglo Sogan Berlis Prada Emas --}}
                    <div class="relative z-20 leading-none">
                        <svg aria-hidden="true" viewBox="0 0 400 58" preserveAspectRatio="none"
                            class="block w-full h-14 sm:h-[60px]">
                            <defs>
                                <linearGradient id="jogloRoof{{ $loop->index }}" x1="0" y1="0"
                                    x2="0" y2="58" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#2A150C" />
                                    <stop offset="55%" stop-color="#3E2215" />
                                    <stop offset="100%" stop-color="#28140B" />
                                </linearGradient>
                            </defs>
                            {{-- Siluet Atap Limasan-Joglo Bertingkat --}}
                            <path d="M 4,58 L 36,28 L 128,28 L 166,6 L 234,6 L 272,28 L 364,28 L 396,58 Z"
                                fill="url(#jogloRoof{{ $loop->index }})" stroke="#D7BB83" stroke-width="1.6" />
                            <path d="M 18,54 L 44,33 L 132,33 L 169,11 L 231,11 L 268,33 L 356,33 L 382,54"
                                fill="none" stroke="#F3E5AB" stroke-width="0.8" opacity="0.45" />
                            <line x1="2" y1="57" x2="398" y2="57" stroke="#E6C987"
                                stroke-width="2" />
                        </svg>

                        {{-- Label Prosesi di Fasia Atap Joglo --}}
                        <div
                            class="pointer-events-none absolute inset-x-0 bottom-2 flex items-center justify-center gap-2">
                            <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E6C987]"></span>
                            <span class="text-[9px] font-bold uppercase tracking-[0.34em] text-[#F3E5AB]">
                                Prosesi {{ $labelRomawi }}
                            </span>
                            <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E6C987]"></span>
                        </div>
                    </div>

                    {{-- Badan Serambi Pendopo Gading Ber-Pilar Soko Guru --}}
                    <div
                        class="relative z-10 mx-1 border-x-[2px] border-[#D7BB83]/85 bg-[#FFFBF4] text-[#2B180F] overflow-hidden">
                        {{-- Latar Samar Joglo Sogan + Veil Gading --}}
                        <img src="{{ $asetJawa['latarJoglo'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-bottom opacity-[0.22]">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                            style="background: linear-gradient(180deg, rgba(255,251,244,0.92) 0%, rgba(255,250,245,0.74) 55%, rgba(246,237,224,0.88) 100%);">
                        </div>

                        {{-- Garis Pilar Soko Guru Vertikal Kiri & Kanan --}}
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-y-0 left-2.5 w-px bg-gradient-to-b from-[#C5A467]/75 via-[#C5A467]/30 to-[#C5A467]/75"></span>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-y-0 right-2.5 w-px bg-gradient-to-b from-[#C5A467]/75 via-[#C5A467]/30 to-[#C5A467]/75"></span>

                        {{-- Ornamen Daun Sudut Emas Halus di Kaki Serambi --}}
                        <img src="{{ $asetJawa['daunSudut'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute bottom-0 left-0 w-18 -scale-y-100 opacity-35">
                        <img src="{{ $asetJawa['daunSudut'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute bottom-0 right-0 w-18 -scale-x-100 -scale-y-100 opacity-35">

                        <div class="relative z-10 px-6 pt-6 pb-6 text-center space-y-5">
                            {{-- Judul Acara Kaligrafi Sogan Pekat --}}
                            <h3 data-gsap="mekar" data-gsap-delay="0.05"
                                class="font-kaligrafi text-[2.15rem] sm:text-[2.35rem] leading-[1.15] text-[#3A2014]">
                                {{ $acara->nama_acara }}
                            </h3>

                            {{-- Papan Prasasti Waktu 3-Kolom Simetris (Tanggal | Hari | Pukul) --}}
                            <div
                                class="grid grid-cols-[1fr_auto_1fr] items-center gap-2.5 rounded-xl border-y border-[#C5A467]/70 bg-[#F6EDE2]/80 px-3 py-3.5">
                                <div data-gsap="kiri" class="text-center leading-tight">
                                    <p
                                        class="font-serif text-[1.95rem] sm:text-[2.15rem] font-bold leading-none text-[#472A1C] tabular-nums">
                                        {{ $acara->tanggal_acara->format('d') }}
                                    </p>
                                    <p class="mt-1 text-[9.5px] font-bold uppercase tracking-[0.14em] text-[#6E4427]">
                                        {{ $bulanSingkat }} {{ $acara->tanggal_acara->format('Y') }}
                                    </p>
                                </div>

                                <div data-gsap="mekar" class="flex flex-col items-center justify-center px-1">
                                    <span
                                        class="rounded-full bg-[#472A1C] border border-[#D7BB83]/80 px-2.5 py-1 text-[8.5px] font-bold uppercase tracking-[0.22em] text-[#F3E5AB] shadow-sm">
                                        {{ $acara->tanggal_acara->locale('id')->translatedFormat('l') }}
                                    </span>
                                </div>

                                <div data-gsap="kanan" class="text-center leading-tight">
                                    <p class="text-[8.5px] font-bold uppercase tracking-[0.22em] text-[#8C6823]">
                                        Pukul
                                    </p>
                                    <p class="mt-1 text-[12px] sm:text-[13px] font-bold text-[#2B180F] tabular-nums">
                                        {{ substr($acara->waktu_mulai, 0, 5) }}
                                        @if ($acara->waktu_selesai)
                                            &ndash; {{ substr($acara->waktu_selesai, 0, 5) }}
                                        @else
                                            &ndash; Selesai
                                        @endif
                                    </p>
                                    <p
                                        class="mt-0.5 text-[9.5px] font-semibold uppercase tracking-[0.18em] text-[#8C6823]">
                                        {{ $acara->zona_waktu }}
                                    </p>
                                </div>
                            </div>

                            {{-- Blok Lokasi Pendopo --}}
                            <div class="space-y-1.5 pt-0.5">
                                <div data-gsap="garis" class="flex items-center justify-center gap-2 text-[#8C6823]">
                                    <span aria-hidden="true"
                                        class="h-px w-7 bg-gradient-to-r from-transparent to-[#C5A467]"></span>
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor"
                                        aria-hidden="true">
                                        <path
                                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                    </svg>
                                    <span aria-hidden="true"
                                        class="h-px w-7 bg-gradient-to-l from-transparent to-[#C5A467]"></span>
                                </div>
                                <p data-gsap="naik"
                                    class="font-serif text-[1.06rem] sm:text-[1.12rem] font-bold text-[#2B180F] leading-snug">
                                    {{ $acara->nama_tempat }}
                                </p>
                                <p data-gsap="teks" data-gsap-delay="0.06"
                                    class="text-xs text-[#472A1C]/82 leading-relaxed max-w-[270px] mx-auto">
                                    {{ $acara->alamat_lengkap }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Umpak / Pelataran Sogan Pekat di Dasar Kartu + Tombol Google Maps --}}
                    <div
                        class="relative z-20 rounded-b-2xl border-2 border-[#D7BB83]/85 bg-gradient-to-r from-[#28140B] via-[#3E2215] to-[#28140B] px-5 py-3.5 text-center shadow-inner overflow-hidden">
                        <img src="{{ $asetJawa['kawungSogan'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.16]">

                        @if ($acara->link_maps)
                            <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10">
                                <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                    class="jawa-tombol-emas inline-flex items-center gap-2 rounded-full px-6 py-2 text-xs font-semibold tracking-wide shadow-md transition active:scale-95">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"
                                        aria-hidden="true">
                                        <path
                                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                    </svg>
                                    <span>Buka Google Maps</span>
                                </a>
                            </div>
                        @else
                            <div aria-hidden="true" class="relative z-10 flex items-center justify-center gap-2 py-1">
                                <span class="h-px w-10 bg-[#D7BB83]/50"></span>
                                <span class="h-1.5 w-1.5 rotate-45 bg-[#E6C987]"></span>
                                <span class="h-px w-10 bg-[#D7BB83]/50"></span>
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        @if (
            !$adaDressCode &&
                (empty($live['aktif']) || empty($live['link'])) &&
                $undangan->fiturAktif('cerita_cinta') &&
                !empty($ceritaList))
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-20 leading-none">
                <svg viewBox="0 0 480 38" preserveAspectRatio="none" class="block w-full h-8 sm:h-9">
                    <path d="M0 38 L0 28 Q120 28 180 15 Q240 2 300 15 Q360 28 480 28 L480 38 Z" fill="#FAF3E8" />
                    <path d="M0 28 Q120 28 180 15 Q240 2 300 15 Q360 28 480 28" fill="none" stroke="#C69D4F"
                        stroke-width="1.8" />
                    <path d="M0 23 Q120 23 180 10 Q240 -2 300 10 Q360 23 480 23" fill="none" stroke="#F3E5AB"
                        stroke-width="0.9" opacity="0.65" />
                </svg>
            </div>
        @endif
    </section>
@endif

@if ($adaDressCode || (!empty($live['aktif']) && !empty($live['link'])))
    <section class="relative py-12 px-5 space-y-6">
            @if ($adaDressCode)
                <div data-section-dress-code="keraton" data-gsap="kartu"
                    class="relative rounded-[22px] border-[3px] border-[#D7BB83] bg-[#FFFAF5]/94 px-6 py-9 text-center text-[#2B180F] shadow-xl space-y-4 overflow-hidden kartu-3d">
                    <div aria-hidden="true" data-gsap="bunga-sudut-kiri"
                        class="pointer-events-none absolute top-0 left-0 w-18">
                        <img src="{{ $asetJawa['daunSudut'] }}" alt="" loading="lazy" decoding="async"
                            class="w-full opacity-50">
                    </div>
                    <div aria-hidden="true" data-gsap="bunga-sudut-kanan"
                        class="pointer-events-none absolute top-0 right-0 w-18">
                        <img src="{{ $asetJawa['daunSudut'] }}" alt="" loading="lazy" decoding="async"
                            class="w-full -scale-x-100 opacity-50">
                    </div>
                    <h2 data-gsap="naik"
                        class="relative z-10 font-kaligrafi text-[1.9rem] sm:text-[2.1rem] tracking-[0.01em] text-[#472A1C] leading-tight">
                        Dress Code</h2>
                    @if ($dressCodeCatatan !== '')
                        <p data-gsap="teks" data-gsap-delay="0.06"
                            class="relative z-10 text-xs sm:text-sm text-[#472A1C]/85 leading-relaxed max-w-xs mx-auto">
                            {{ $dressCodeCatatan }}
                        </p>
                    @endif
                    @if (!empty($dressCodeWarna))
                        <div class="relative z-10 flex items-center justify-center gap-3.5 pt-2">
                            @foreach ($dressCodeWarna as $hexWarna)
                                <span data-gsap="mekar"
                                    data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                    title="{{ $hexWarna }}"
                                    class="h-11 w-11 rounded-full ring-2 ring-white shadow-[0_6px_14px_rgba(43,24,15,0.24)] border border-[#D7BB83]/45"
                                    style="background-color: {{ $hexWarna }};"></span>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            @if (!empty($live['aktif']) && !empty($live['link']))
                <div data-gsap="kartu"
                    class="rounded-[22px] border-[3px] border-[#D7BB83] bg-[#FFFAF5]/94 px-6 py-9 text-center text-[#2B180F] shadow-xl space-y-3 kartu-3d">
                    <h2 data-gsap="naik"
                        class="font-kaligrafi text-[1.9rem] sm:text-[2.1rem] tracking-[0.01em] text-[#472A1C] leading-tight">
                        Live Streaming</h2>
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="text-xs sm:text-sm text-[#472A1C]/85 leading-relaxed max-w-xs mx-auto">
                        Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                        {{ $live['platform'] ?? 'Online' }}.
                    </p>
                    <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-2">
                        <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                            class="jawa-tombol-emas inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-medium transition">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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

@if ($undangan->fiturAktif('cerita_cinta') && !empty($ceritaList))
    @php
        $romawiBab = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $totalBabCerita = count($ceritaList);
    @endphp
    <section data-layout-cerita="keraton"
        class="relative bg-[#FAF3E8] border-t border-[#D7BB83]/50 pt-12 pb-16 px-4 sm:px-5 overflow-x-clip">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="absolute inset-0 opacity-[0.045]"
                style="background-image: url('{{ $asetJawa['batikLatar'] }}'); background-size: 320px auto; background-repeat: repeat; -webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%);">
            </div>
            <img src="{{ $asetJawa['daunSudut'] }}" alt="" loading="lazy" decoding="async"
                class="absolute top-0 left-0 w-24 opacity-45">
            <img src="{{ $asetJawa['daunSudut'] }}" alt="" loading="lazy" decoding="async"
                class="absolute top-0 right-0 w-24 -scale-x-100 opacity-45">
        </div>

        <div class="relative z-10 max-w-[404px] mx-auto">
            {{-- Tajuk Serat Kisah Keraton --}}
            <div data-scroll-scrub class="text-center mb-6 overflow-hidden space-y-2 py-1">
                <div data-gsap="turun">
                    <img src="{{ $asetJawa['gunungan'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async"
                        class="w-11 mx-auto drop-shadow-[0_4px_10px_rgba(43,24,15,0.22)] animasi-ayun-3d">
                </div>
                <div data-gsap="kiri">
                    <div class="scroll-scrub-kiri flex items-center justify-center gap-2.5">
                        <span aria-hidden="true"
                            class="h-px w-8 bg-gradient-to-r from-transparent to-[#C5A467]"></span>
                        <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#8C6823]">
                            {{ $undangan->teksKustom('judul_cerita', 'Our Love Story') }}
                        </p>
                        <span aria-hidden="true"
                            class="h-px w-8 bg-gradient-to-l from-transparent to-[#C5A467]"></span>
                    </div>
                </div>
                <div data-gsap="kanan" data-gsap-delay="0.06">
                    <h2
                        class="scroll-scrub-kanan font-kaligrafi text-[2.35rem] sm:text-[2.6rem] leading-tight text-[#472A1C]">
                        {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                    </h2>
                </div>
                <div data-gsap="garis" aria-hidden="true" class="flex justify-center">
                    <img src="{{ $asetJawa['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                        class="w-36 sm:w-40 opacity-80">
                </div>
                <p data-gsap="teks" data-gsap-delay="0.08"
                    class="text-[10px] font-semibold tracking-[0.22em] uppercase text-[#6D472D]">
                    Gulir untuk menyibak setiap lembar kisah
                </p>
            </div>

            {{-- Alur Garis Emas-Sogan Mengular Mengikuti Scroll --}}
            <div data-alur-cerita class="relative pt-2 pb-4">
                <svg data-alur-svg aria-hidden="true" preserveAspectRatio="none"
                    class="pointer-events-none absolute inset-0 w-full h-full z-0 overflow-visible">
                    <defs>
                        <linearGradient id="keratonAlurGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#E6C987" />
                            <stop offset="38%" stop-color="#8C6823" />
                            <stop offset="72%" stop-color="#472A1C" />
                            <stop offset="100%" stop-color="#C69D4F" />
                        </linearGradient>
                    </defs>
                    <path data-alur-jejak fill="none" stroke="#C5A467" stroke-opacity="0.45" stroke-width="2"
                        stroke-dasharray="4 6" stroke-linecap="round" />
                    <path data-alur-pendar fill="none" stroke="#E6C987" stroke-opacity="0.5" stroke-width="7"
                        stroke-linecap="round" />
                    <path data-alur-garis fill="none" stroke="url(#keratonAlurGrad)" stroke-width="2.75"
                        stroke-linecap="round" />
                </svg>

                <div data-alur-penanda aria-hidden="true"
                    class="pointer-events-none absolute top-0 left-0 z-30 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300">
                    <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#E6C987]/75"></span>
                    <span
                        class="relative h-3 w-3 rotate-45 rounded-[2px] bg-[#FFF8E8] border-2 border-[#472A1C] shadow-[0_0_16px_rgba(230,201,135,0.95)]"></span>
                </div>

                <div class="relative z-10 flex justify-center mb-10">
                    <span data-alur-mulai aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#472A1C] border-2 border-[#E6C987] shadow-[0_0_0_5px_rgba(215,187,131,0.28)]">
                        <span class="h-1.5 w-1.5 rotate-45 bg-[#FFFBF4]"></span>
                    </span>
                </div>

                <div class="relative z-10 space-y-12">
                    @foreach ($ceritaList as $idx => $cerita)
                        @php
                            $urlFotoBab =
                                !$tanpaFoto && !empty($cerita['foto'])
                                    ? \App\Support\MediaPublik::url((string) $cerita['foto'])
                                    : null;
                            $angkaRomawi = $romawiBab[$idx] ?? (string) ($idx + 1);
                            $sisiKiri = $idx % 2 === 0;
                        @endphp

                        <div data-alur-bab class="relative {{ $sisiKiri ? 'pl-11 sm:pl-12' : 'pr-11 sm:pr-12' }}">
                            <div data-alur-titik aria-hidden="true"
                                class="alur-titik absolute top-11 {{ $sisiKiri ? 'left-0' : 'right-0' }} z-20 flex h-8 w-8 items-center justify-center rounded-full bg-[#FFFAF5] border-2 border-[#C5A467] font-serif text-[10.5px] font-bold text-[#472A1C] shadow-md">
                                {{ $angkaRomawi }}
                            </div>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-[59px] {{ $sisiKiri ? 'left-8 bg-gradient-to-r' : 'right-8 bg-gradient-to-l' }} z-10 h-[1.5px] w-3.5 sm:w-4 from-[#C5A467] to-[#C5A467]/30"></span>

                            {{-- Lembar Serat Keraton Sogan (Kepala Sogan Kawung + Badan Gading Ber-Joglo Samar) --}}
                            <article data-alur-kartu
                                class="alur-kartu group relative rounded-t-[1.75rem] rounded-b-[1.35rem] border-2 border-[#D7BB83]/90 bg-[#FFFAF5] shadow-[0_18px_38px_-14px_rgba(43,24,15,0.22)] overflow-hidden kartu-3d">
                                <div
                                    class="relative bg-gradient-to-r from-[#381F13] via-[#472A1C] to-[#321B10] px-4 py-2.5 border-b border-[#D7BB83]/75 flex items-center justify-between gap-2 overflow-hidden">
                                    <img src="{{ $asetJawa['kawungSogan'] }}" alt="" aria-hidden="true"
                                        loading="lazy" decoding="async"
                                        class="pointer-events-none absolute inset-0 w-full h-full object-cover opacity-[0.12]">
                                    <span class="relative z-10 text-[9.5px] font-bold uppercase tracking-[0.24em] text-[#F3E5AB]">
                                        Bab {{ $angkaRomawi }}
                                    </span>
                                    @if (!empty($cerita['tanggal']))
                                        <span
                                            class="relative z-10 rounded-full bg-[#FFFAF5]/12 border border-[#E8CA83]/60 px-2.5 py-0.5 text-[9px] font-semibold tracking-wider text-[#FFF3D1]">
                                            {{ $cerita['tanggal'] }}
                                        </span>
                                    @endif
                                </div>

                                <div class="relative overflow-hidden">
                                    <img src="{{ $asetJawa['latarJoglo'] }}" alt="" aria-hidden="true"
                                        loading="lazy" decoding="async"
                                        class="pointer-events-none absolute inset-0 w-full h-full object-cover object-bottom opacity-[0.14]">
                                    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                        style="background: linear-gradient(180deg, rgba(255,250,245,0.90) 0%, rgba(255,250,245,0.78) 55%, rgba(246,237,222,0.88) 100%);">
                                    </div>
                                    <img src="{{ $asetJawa['daunSudut'] }}" alt="" aria-hidden="true"
                                        loading="lazy" decoding="async"
                                        class="pointer-events-none absolute bottom-0 {{ $sisiKiri ? 'right-0 -scale-x-100' : 'left-0' }} w-16 -scale-y-100 opacity-35 z-10">

                                    <div class="relative z-10 p-4 sm:p-5 space-y-3.5">
                                        @if ($urlFotoBab)
                                            <div data-gsap="potret"
                                                class="relative overflow-hidden rounded-xl border border-[#D7BB83]/75 bg-[#2B180F] shadow-sm">
                                                <div data-gsap-scrub="foto" class="w-full">
                                                    <img src="{{ $urlFotoBab }}"
                                                        alt="{{ $cerita['judul'] ?? 'Cerita Cinta' }}" loading="lazy"
                                                        decoding="async"
                                                        class="w-full aspect-[16/10] object-cover object-[50%_22%] group-hover:scale-105 transition duration-700">
                                                </div>
                                            </div>
                                        @endif

                                        <div class="{{ $sisiKiri ? 'text-left' : 'text-right' }} space-y-2">
                                            <h3
                                                class="font-serif text-[1.12rem] sm:text-lg font-bold text-[#2B180F] leading-snug">
                                                {{ $cerita['judul'] ?? '' }}
                                            </h3>
                                            <div aria-hidden="true"
                                                class="h-[1.5px] w-12 {{ $sisiKiri ? 'bg-gradient-to-r from-[#C5A467] to-transparent' : 'ml-auto bg-gradient-to-l from-[#C5A467] to-transparent' }}">
                                            </div>
                                            <p class="text-xs sm:text-[13px] text-[#472A1C]/90 leading-relaxed">
                                                {{ $cerita['cerita'] ?? '' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="relative z-10 mt-10 flex flex-col items-center gap-2">
                    <div data-alur-akhir aria-hidden="true"
                        class="alur-akhir flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-b from-[#5A3523] to-[#2B180F] border-2 border-[#D7BB83] text-[#F3E5AB] shadow-md">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                    <p
                        class="rounded-full bg-[#FFFAF5] border border-[#D7BB83]/70 px-3.5 py-0.5 text-[9.5px] font-bold uppercase tracking-[0.26em] text-[#472A1C] shadow-xs">
                        Menuju Hari Bahagia
                    </p>
                </div>
            </div>
        </div>

        @if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-20 leading-none">
                <svg viewBox="0 0 480 38" preserveAspectRatio="none" class="block w-full h-8 sm:h-9">
                    <path d="M0 38 L0 28 Q120 28 180 15 Q240 2 300 15 Q360 28 480 28 L480 38 Z" fill="#472A1C" />
                    <path d="M0 28 Q120 28 180 15 Q240 2 300 15 Q360 28 480 28" fill="none" stroke="#C69D4F"
                        stroke-width="1.8" />
                    <path d="M0 23 Q120 23 180 10 Q240 -2 300 10 Q360 23 480 23" fill="none" stroke="#D7BB83"
                        stroke-width="0.9" opacity="0.55" />
                </svg>
            </div>
        @endif
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    <section data-layout-galeri="keraton"
        class="relative -mt-px bg-[#472A1C] shadow-[0_0_0_2px_#472A1C] py-14 px-5 text-white overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.05]"
            style="background-image: url('{{ $asetJawa['batikLatar'] }}'); background-size: 320px auto; background-repeat: repeat; -webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 16%, rgba(0,0,0,0.9) 84%, transparent 100%);">
        </div>
        <div class="relative z-10">
            <div data-scroll-scrub class="text-center mb-6 overflow-hidden space-y-2">
                <div data-gsap="kiri">
                    <h2
                        class="scroll-scrub-kiri font-kaligrafi text-[2.2rem] sm:text-[2.45rem] tracking-[0.02em] text-[#FFFBF4] leading-tight">
                        {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}</h2>
                </div>
                <div data-gsap="kanan" data-gsap-delay="0.06">
                    <div
                        class="scroll-scrub-kanan flex items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#D7BB83]">
                        <span class="h-px w-10 bg-[#D7BB83]/60"></span>
                        <span>{{ $undangan->nama_panggilan_pria }} &amp;
                            {{ $undangan->nama_panggilan_wanita }}</span>
                        <span class="h-px w-10 bg-[#D7BB83]/60"></span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-12 items-stretch gap-3">
                @foreach ($undangan->daftarGaleri as $galeri)
                    @php
                        $kelasTile = \App\Support\DataTemaUndangan::kelasGridGaleri(
                            $loop->index,
                            $loop->count,
                            'keraton',
                        );
                    @endphp
                    <button type="button"
                        @click="bukaGaleri(@js($galeri->urlFoto()), @js($galeri->keterangan))"
                        data-gsap="potret"
                        data-gsap-delay="{{ number_format(($loop->index % 3) * 0.06, 2, '.', '') }}"
                        class="group relative overflow-hidden border border-[#D7BB83]/55 bg-[#2B180F] shadow-xl cursor-pointer kartu-3d {{ $kelasTile }}">
                        <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri Foto' }}"
                            loading="lazy" decoding="async"
                            class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                        @if ($galeri->keterangan)
                            <span
                                class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#2B180F]/90 via-[#2B180F]/35 to-transparent px-3 py-2 text-left text-[10.5px] font-medium text-[#F5E9D6] opacity-0 group-hover:opacity-100 transition duration-300">
                                {{ $galeri->keterangan }}
                            </span>
                        @endif
                    </button>
                @endforeach
            </div>

            <div data-gsap="garis"
                class="mt-7 flex flex-col items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#D7BB83]/85">
                <div class="flex items-center justify-center gap-3">
                    <span class="h-px w-10 bg-[#D7BB83]/50"></span>
                    <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                    <span class="h-px w-10 bg-[#D7BB83]/50"></span>
                </div>
                <img src="{{ $asetJawa['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="w-44 sm:w-52 opacity-80">
            </div>
        </div>
    </section>
@endif

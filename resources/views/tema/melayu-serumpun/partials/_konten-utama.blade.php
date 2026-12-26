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

    {{-- Ayat Pembuka: Warkah Balai Seri Melayu (Bingkai Selembayung Emas + Jendela Panorama + Prasasti Watikah Gading) --}}
    <section data-section-pembuka="melayu-serumpun"
        class="relative bg-gradient-to-b from-[#FCF8F0] via-[#F6EFE2] to-[#EFE4D0] text-[#4A1710] px-4 sm:px-5 pt-7 pb-16 overflow-hidden">
        {{-- Lapisan Latar Sketsa Sungai & Pohon Melayu --}}
        <img src="{{ $asetMelayu['latarMelayu'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-top opacity-34"
            style="-webkit-mask-image: linear-gradient(180deg, rgba(0,0,0,0.92) 0%, rgba(0,0,0,0.28) 48%, rgba(0,0,0,0.72) 100%); mask-image: linear-gradient(180deg, rgba(0,0,0,0.92) 0%, rgba(0,0,0,0.28) 48%, rgba(0,0,0,0.72) 100%);">

        {{-- Lapisan Pattern Songket Pucuk Rebung Terang --}}
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-[0.38] melayu-songket-terang"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%);">
        </div>

        <div aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 top-0 h-2.5 opacity-95 z-10 border-b border-[#D4A23E]/45"
            style="background-image: url('{{ $asetMelayu['lisMelayu'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
        </div>

        {{-- Semburat Bunga Raya & Melati Melayu di Sudut Atas --}}
        <img src="{{ $asetMelayu['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-3 -left-2 w-28 sm:w-32 opacity-92 drop-shadow-[0_6px_14px_rgba(84,22,13,0.14)]">
        <img src="{{ $asetMelayu['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-3 -right-2 w-28 sm:w-32 -scale-x-100 opacity-92 drop-shadow-[0_6px_14px_rgba(84,22,13,0.14)]">

        <div class="relative z-10 mx-auto max-w-[396px]">
            {{-- Mahkota Rumah Selaso Jatuh Kembar & Salam Melayu --}}
            <div data-gsap="turun" class="flex flex-col items-center gap-2 pb-4 text-center">
                <div class="relative flex items-center justify-center">
                    <span aria-hidden="true"
                        class="pointer-events-none absolute h-20 w-40 rounded-full"
                        style="background: radial-gradient(circle, rgba(255,250,235,0.88) 0%, rgba(240,207,123,0.28) 56%, transparent 78%);"></span>
                    <img src="{{ $asetMelayu['rumahCrest'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="relative z-10 w-36 sm:w-40 drop-shadow-[0_10px_20px_rgba(84,22,13,0.22)] animasi-ayun-3d">
                </div>

                <div class="flex items-center justify-center gap-2.5 w-full max-w-[310px]">
                    <span aria-hidden="true" class="h-px flex-1 bg-gradient-to-r from-transparent via-[#D4A23E]/85 to-[#D4A23E]"></span>
                    <div class="inline-flex items-center justify-center gap-2 rounded-full border border-[#D4A23E]/85 bg-gradient-to-r from-[#1A3B2A] via-[#234B36] to-[#1A3B2A] px-4 py-1 shadow-[0_6px_16px_-6px_rgba(24,58,41,0.38)]">
                        <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F5DC93]"></span>
                        <p class="font-serif text-[9.5px] font-bold uppercase tracking-[0.26em] text-[#FCF8F0] leading-none">
                            Assalamu&rsquo;alaikum Wr. Wb.
                        </p>
                        <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F5DC93]"></span>
                    </div>
                    <span aria-hidden="true" class="h-px flex-1 bg-gradient-to-l from-transparent via-[#D4A23E]/85 to-[#D4A23E]"></span>
                </div>
            </div>

            {{-- Mahkota Atap Selembayung Melayu Bersilang di Puncak Warkah --}}
            <div data-gsap="turun" data-gsap-delay="0.06" aria-hidden="true"
                class="relative z-20 mx-auto w-44 sm:w-48 -mb-2.5 pointer-events-none drop-shadow-[0_4px_10px_rgba(68,17,10,0.34)]">
                <svg viewBox="0 0 260 44" preserveAspectRatio="none" class="block w-full h-8">
                    {{-- Bilah Silang Selembayung Emas Khas Riau --}}
                    <path d="M 114,4 L 130,22 L 146,4" fill="none" stroke="#F5DC93" stroke-width="3.2" stroke-linecap="round" />
                    <path d="M 118,2 L 130,17 L 142,2" fill="none" stroke="#B88628" stroke-width="1.4" stroke-linecap="round" />
                    {{-- Badan Bumbung Limas Marun-Emas --}}
                    <path d="M 16,43 L 130,14 L 244,43 Z" fill="#5E1910" stroke="#F0CF7B" stroke-width="2" stroke-linejoin="round" />
                    <path d="M 46,41 L 130,21 L 214,41" fill="none" stroke="#D9A73E" stroke-width="1.1" opacity="0.85" />
                    <polygon points="130,25 135,30 130,35 125,30" fill="#F5DC93" />
                </svg>
            </div>

            {{-- Kartu Warkah Balai Melayu: Bentuk Persegi Berlekuk Sudut (Berbeda dari Kubah Penuh Bali) --}}
            <article data-gsap="kartu"
                class="relative rounded-[1.75rem] p-[3px] bg-gradient-to-b from-[#F5DC93] via-[#D4A23E] to-[#9B6E1B] shadow-[0_30px_64px_-16px_rgba(54,14,9,0.45)] kartu-3d">
                <div class="relative rounded-[1.58rem] bg-[#4A130C] p-[4px]">
                    <div class="relative rounded-[1.35rem] border border-[#F5DC93]/55 overflow-hidden bg-[#FFFDF8]">
                        {{-- Bagian Atas Kartu: Jendela Panorama 16:10 Balai Melayu + Rangkaian Bunga Raya --}}
                        <div class="relative bg-gradient-to-b from-[#661D13] via-[#51150D] to-[#3B0E08] px-3.5 sm:px-4 pt-4 {{ $adaFotoPembuka ? 'pb-7' : 'pb-8' }} overflow-hidden">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.22] melayu-songket-gelap"></div>
                            <img src="{{ $asetMelayu['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                class="pointer-events-none absolute top-1.5 left-1.5 w-11 opacity-65">
                            <img src="{{ $asetMelayu['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                class="pointer-events-none absolute top-1.5 right-1.5 w-11 -scale-x-100 opacity-65">

                            @if ($adaFotoPembuka)
                                <div data-gsap="potret"
                                    class="relative z-10 rounded-2xl p-[2.5px] bg-gradient-to-br from-[#FFF2C2] via-[#D9A73E] to-[#9B6E1B] shadow-[0_16px_34px_-10px_rgba(24,5,3,0.85)]">
                                    <div class="relative overflow-hidden rounded-[14px] bg-[#2D0905]">
                                        <img src="{{ $urlFotoPembuka }}"
                                            alt="{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                            data-gsap-scrub="foto" loading="lazy" decoding="async"
                                            class="w-full aspect-[16/10] object-cover object-[50%_22%]">
                                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                            style="background: linear-gradient(180deg, rgba(45,9,5,0.08) 0%, rgba(45,9,5,0) 48%, rgba(45,9,5,0.52) 100%);">
                                        </div>
                                        <span aria-hidden="true"
                                            class="pointer-events-none absolute inset-[5px] rounded-[10px] border border-[#FFF8E6]/35"></span>
                                    </div>
                                </div>

                                {{-- Rangkaian Bunga Raya & Melati Memeluk Dasar Bingkai Panorama --}}
                                <div aria-hidden="true"
                                    class="pointer-events-none absolute -bottom-2 inset-x-0 z-20 flex justify-center">
                                    <img src="{{ $asetMelayu['bungaBawah'] }}" alt="" loading="lazy" decoding="async"
                                        class="w-[90%] max-w-[318px] drop-shadow-[0_6px_14px_rgba(24,5,3,0.62)]">
                                </div>
                            @else
                                {{-- Mode Tanpa Foto: Medali Monogram Balai Melayu --}}
                                <div data-gsap="mekar" class="relative z-10 flex items-center justify-center gap-4 pt-5 pb-4">
                                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#F5DC93]/80"></span>
                                    <div class="relative flex h-28 w-28 items-center justify-center rounded-full p-[2.5px] bg-gradient-to-b from-[#FFF2C2] via-[#D9A73E] to-[#9B6E1B] shadow-[0_14px_30px_rgba(24,5,3,0.68)]">
                                        <div class="relative flex h-full w-full flex-col items-center justify-center rounded-full border border-[#F5DC93]/45 bg-gradient-to-b from-[#6E1F14] via-[#51150D] to-[#380D07] text-[#FFFDF8]">
                                            <span class="text-[7.5px] font-bold uppercase tracking-[0.26em] text-[#F5DC93]/90">Walimatul Ursy</span>
                                            <div class="mt-0.5 inline-flex items-baseline gap-1 font-serif text-2xl font-semibold tracking-[0.1em] leading-none">
                                                <span data-gsap="kiri">{{ $undangan->inisialPria() }}</span>
                                                <span class="font-kaligrafi text-2xl font-normal text-[#F5DC93]">&amp;</span>
                                                <span data-gsap="kanan">{{ $undangan->inisialWanita() }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#F5DC93]/80"></span>
                                </div>

                                <div aria-hidden="true"
                                    class="pointer-events-none absolute -bottom-3 inset-x-0 z-20 flex justify-center">
                                    <img src="{{ $asetMelayu['bungaBawah'] }}" alt="" loading="lazy" decoding="async"
                                        class="w-[84%] max-w-[290px] opacity-90 drop-shadow-[0_4px_12px_rgba(24,5,3,0.58)]">
                                </div>
                            @endif
                        </div>

                        {{-- Pita Tenun Songket Pucuk Rebung Pembatas --}}
                        <div aria-hidden="true"
                            class="relative z-20 h-3.5 w-full border-y border-[#F0CF7B]/85 shadow-[0_2px_8px_rgba(54,14,9,0.32)]"
                            style="background-image: url('{{ $asetMelayu['lisMelayu'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
                        </div>

                        {{-- Segel Hijau Serumpun & Emas di Ambang Songket --}}
                        <div class="relative z-30 -mt-5 flex justify-center">
                            <div class="inline-flex rounded-full p-[1.5px] bg-gradient-to-r from-[#D4A23E] via-[#FFF2C2] to-[#D4A23E] shadow-[0_10px_24px_-4px_rgba(24,5,3,0.52)]">
                                <div class="inline-flex items-center gap-2.5 rounded-full bg-gradient-to-r from-[#183827] via-[#234B36] to-[#183827] px-4 py-1.5">
                                    @if ($adaFotoPembuka)
                                        <span data-gsap="kiri"
                                            class="inline-flex items-baseline gap-1 font-serif text-[13px] font-semibold tracking-[0.14em] leading-none text-[#FFFDF8]">
                                            <span>{{ $undangan->inisialPria() }}</span>
                                            <span class="font-kaligrafi text-base font-normal text-[#F5DC93]">&amp;</span>
                                            <span>{{ $undangan->inisialWanita() }}</span>
                                        </span>
                                        <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F5DC93]"></span>
                                    @else
                                        <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F5DC93]"></span>
                                    @endif
                                    <span data-gsap="kanan"
                                        class="text-[9.5px] font-semibold uppercase tracking-[0.22em] text-[#F5DC93] tabular-nums leading-none">
                                        {{ $tanggalTitik }}
                                    </span>
                                    @if (!$adaFotoPembuka)
                                        <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F5DC93]"></span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Bagian Bawah Kartu: Prasasti Warkah Gading Berhias Siluet Rumah Melayu --}}
                        @if ($isiKutipanAyat !== '')
                            <div class="relative z-10 -mt-3.5 bg-gradient-to-b from-[#FFFDF8] via-[#FAF4E8] to-[#F3E9D6] px-5 sm:px-6 pt-7 pb-6 text-center text-[#4A1710] overflow-hidden">
                                <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.28] melayu-songket-terang"></div>

                                {{-- Siluet Etching Rumah Adat Melayu Samar di Dasar Warkah --}}
                                <img src="{{ $asetMelayu['siluetRumah'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="pointer-events-none absolute inset-x-0 bottom-0 mx-auto w-[96%] opacity-[0.16] mix-blend-multiply"
                                    style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 45%, rgba(0,0,0,1) 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 45%, rgba(0,0,0,1) 100%);">

                                <img src="{{ $asetMelayu['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="pointer-events-none absolute bottom-1.5 left-1.5 w-12 -scale-y-100 opacity-70">
                                <img src="{{ $asetMelayu['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="pointer-events-none absolute bottom-1.5 right-1.5 w-12 -scale-x-100 -scale-y-100 opacity-70">

                                <p data-gsap="mekar" class="relative z-10 text-xl sm:text-2xl text-[#6E1F14] pb-1.5" style="font-family: 'Amiri', serif;" dir="rtl">
                                    بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ
                                </p>

                                <div class="relative z-10 px-3 py-1">
                                    <span aria-hidden="true"
                                        class="pointer-events-none absolute left-0 top-1 bottom-1 w-px bg-gradient-to-b from-transparent via-[#D4A23E]/60 to-transparent"></span>
                                    <span aria-hidden="true"
                                        class="pointer-events-none absolute right-0 top-1 bottom-1 w-px bg-gradient-to-b from-transparent via-[#D4A23E]/60 to-transparent"></span>

                                    <blockquote data-gsap="teks" data-gsap-delay="0.06"
                                        class="melayu-pantun italic text-[16px] sm:text-[17px] font-semibold leading-[1.78] tracking-[0.01em] text-[#4A1710] max-w-[308px] mx-auto">
                                        &ldquo;{{ $isiKutipanAyat }}&rdquo;
                                    </blockquote>
                                </div>

                                <div data-gsap="garis" class="relative z-10 flex flex-col items-center gap-3 pt-4">
                                    <span class="inline-flex items-center gap-2 rounded-full border border-[#D4A23E]/85 bg-gradient-to-r from-[#54160D] via-[#6E1F14] to-[#54160D] px-4 py-1 text-[9.5px] font-bold uppercase tracking-[0.26em] text-[#F5DC93] shadow-[0_6px_16px_-4px_rgba(84,22,13,0.38)]">
                                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F5DC93]"></span>
                                        <span>{{ $sumberKutipanAyat ?: $undangan->teksKustom('label_ayat_pembuka', 'Firman & Doa Restu') }}</span>
                                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F5DC93]"></span>
                                    </span>

                                    <img src="{{ $asetMelayu['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                        class="w-40 sm:w-44 opacity-95 drop-shadow-[0_3px_6px_rgba(84,22,13,0.2)]">
                                </div>
                            </div>
                        @endif

                        {{-- Pita Lis Songket Penutup Dasar Warkah --}}
                        <div aria-hidden="true" class="relative z-10 h-2.5 w-full border-t border-[#D4A23E]/70 opacity-95"
                            style="background-image: url('{{ $asetMelayu['lisMelayu'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
                        </div>
                    </div>
                </div>
            </article>
        </div>

        {{-- Transisi Bumbung Limas Selembayung menuju Panggung Mempelai Marun Diraja --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-20 leading-none">
            <svg viewBox="0 0 480 34" preserveAspectRatio="none" class="block w-full h-7 sm:h-8">
                <path d="M0 34 L0 26 Q140 26 240 4 Q340 26 480 26 L480 34 Z" fill="#4A130C" />
                <path d="M0 26 Q140 26 240 4 Q340 26 480 26" fill="none" stroke="#F0CF7B" stroke-width="1.8" />
                <path d="M0 22 Q140 22 240 0 Q340 22 480 22" fill="none" stroke="#D4A23E" stroke-width="0.9" opacity="0.65" />
            </svg>
        </div>
    </section>
@endif

{{-- Mempelai: Singgasana Tingkap Melayu (Model Kartu Editorial Berbingkai Tingkap Kisi-Kisi & Watikah Gading) --}}
<section data-layout-mempelai="melayu-serumpun"
    class="relative z-[6] -mt-px pt-12 sm:pt-14 pb-16 sm:pb-20 px-4 sm:px-5 text-[#FCF8F0] overflow-hidden bg-gradient-to-b from-[#4A130C] via-[#5C180F] to-[#3A0E08]">
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-0 z-0 opacity-[0.18] melayu-songket-gelap"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%);">
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-8 h-72"
        style="background: radial-gradient(ellipse 76% 56% at 50% 42%, rgba(240,207,123,0.18) 0%, rgba(180,68,36,0.14) 50%, transparent 76%);">
    </div>

    <div data-gsap="kiri" data-gsap-delay="0.08" aria-hidden="true"
        class="pointer-events-none absolute top-2 -left-1 z-0 w-24 sm:w-28">
        <img src="{{ $asetMelayu['bungaSudut'] }}" alt="" loading="lazy" decoding="async" class="w-full opacity-80">
    </div>
    <div data-gsap="kanan" data-gsap-delay="0.08" aria-hidden="true"
        class="pointer-events-none absolute top-2 -right-1 z-0 w-24 sm:w-28">
        <img src="{{ $asetMelayu['bungaSudut'] }}" alt="" loading="lazy" decoding="async" class="w-full -scale-x-100 opacity-80">
    </div>

    <div class="relative z-10 mx-auto max-w-[408px] space-y-6">
        <div class="text-center space-y-2.5 px-2">
            <div data-gsap="turun" class="inline-flex items-center gap-2 rounded-full border border-[#F0CF7B]/65 bg-[#234B36]/85 px-3.5 py-1 shadow-sm">
                <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F5DC93]"></span>
                <p class="text-[9px] font-bold uppercase tracking-[0.32em] text-[#F5DC93]">
                    Raja &amp; Ratu Sehari
                </p>
                <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F5DC93]"></span>
            </div>

            <h2 data-gsap="naik"
                class="font-kaligrafi pt-1 text-[2.45rem] sm:text-[2.75rem] leading-[1.16] tracking-[0.01em] text-[#FFFDF8]">
                {{ $undangan->teksKustom('judul_mempelai', 'Walimatul Ursy') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.08" class="text-[11.5px] sm:text-xs text-[#F5E6D0]/92 leading-relaxed max-w-[328px] mx-auto">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Allah SWT, serta menjunjung adat bersendi syarak, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri akad nikah dan majlis bersanding putra-putri kami:') }}
            </p>
            <div data-gsap="garis" aria-hidden="true" class="flex justify-center pt-1">
                <img src="{{ $asetMelayu['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                    class="w-40 opacity-95 drop-shadow-[0_4px_10px_rgba(24,5,3,0.55)]">
            </div>
        </div>

        @php
            $daftarMempelaiMelayu = [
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
                ],
            ];
        @endphp

        {{-- ClipPath Lengkung Balai Melayu Berlekuk khusus Potret Mempelai --}}
        <svg aria-hidden="true" class="absolute w-0 h-0 overflow-hidden pointer-events-none" focusable="false">
            <defs>
                <clipPath id="melayu-tingkap-arch-clip" clipPathUnits="objectBoundingBox">
                    <path d="M 0.24,0.03 C 0.34,0.01 0.66,0.01 0.76,0.03 C 0.80,0.11 0.88,0.16 0.96,0.19 L 0.96,0.90 C 0.96,0.96 0.91,0.99 0.85,0.99 L 0.15,0.99 C 0.09,0.99 0.04,0.96 0.04,0.90 L 0.04,0.19 C 0.12,0.16 0.20,0.11 0.24,0.03 Z" />
                </clipPath>
            </defs>
        </svg>

        <div class="pt-2 space-y-5">
            @foreach ($daftarMempelaiMelayu as $m)
                @php $adalahPria = $loop->first; @endphp

                {{-- Model Pelaminan & Tingkap Selembayung Melayu: Bumbung Tebar Layar + Daun Tingkap 3D + Lengkung Balai + Bunga Raya --}}
                <article data-gsap="{{ $m['arah'] }}" class="group relative flex flex-col items-center">
                    {{-- Bumbung Atap Selembayung & Tebar Layar Berukir Lebah Bergantung Penuh --}}
                    <div data-gsap="turun" aria-hidden="true"
                        class="relative z-20 w-[96%] -mb-2 pointer-events-none drop-shadow-[0_10px_18px_rgba(20,4,2,0.72)]">
                        <svg viewBox="0 0 380 76" preserveAspectRatio="none" class="block w-full h-[64px] sm:h-[70px]">
                            <defs>
                                <linearGradient id="atapMelayuGrad-{{ $m['nomor'] }}" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#8A2A1B" />
                                    <stop offset="58%" stop-color="#61190F" />
                                    <stop offset="100%" stop-color="#3E0E08" />
                                </linearGradient>
                                <linearGradient id="emasSelembayung-{{ $m['nomor'] }}" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0%" stop-color="#FFF2C2" />
                                    <stop offset="50%" stop-color="#E5B64C" />
                                    <stop offset="100%" stop-color="#A8741B" />
                                </linearGradient>
                            </defs>

                            {{-- Bilah Silang Selembayung Emas Khas Melayu Riau --}}
                            <path d="M 160,6 C 166,12 174,20 190,34 C 206,20 214,12 220,6"
                                fill="none" stroke="url(#emasSelembayung-{{ $m['nomor'] }})" stroke-width="5.2" stroke-linecap="round" />
                            <path d="M 164,4 C 170,10 177,17 190,29 C 203,17 210,10 216,4"
                                fill="none" stroke="#FFF6D6" stroke-width="1.4" stroke-linecap="round" opacity="0.88" />
                            <circle cx="158" cy="5" r="2.8" fill="#F5DC93" />
                            <circle cx="222" cy="5" r="2.8" fill="#F5DC93" />

                            {{-- Badan Segitiga Tebar Layar & Bumbung Limas --}}
                            <path d="M 8,66 Q 92,56 190,22 Q 288,56 372,66 L 366,73 L 14,73 Z"
                                fill="url(#atapMelayuGrad-{{ $m['nomor'] }})" stroke="url(#emasSelembayung-{{ $m['nomor'] }})" stroke-width="2.4" stroke-linejoin="round" />

                            {{-- Bingkai Dalam Tebar Layar Berukir --}}
                            <path d="M 48,62 Q 118,52 190,30 Q 262,52 332,62"
                                fill="none" stroke="#F5DC93" stroke-width="1.15" opacity="0.82" />
                            <path d="M 118,58 Q 154,50 190,37 Q 226,50 262,58"
                                fill="none" stroke="#D9A73E" stroke-width="1" opacity="0.72" />

                            {{-- Motif Bunga Cengkih & Sulur Awan Larat Tengah Tebar Layar --}}
                            <polygon points="190,41 198,49 190,57 182,49" fill="url(#emasSelembayung-{{ $m['nomor'] }})" />
                            <polygon points="190,45 194,49 190,53 186,49" fill="#234B36" />
                            <circle cx="170" cy="52" r="2.3" fill="#F5DC93" opacity="0.9" />
                            <circle cx="210" cy="52" r="2.3" fill="#F5DC93" opacity="0.9" />
                            <circle cx="150" cy="56" r="1.8" fill="#D9A73E" opacity="0.85" />
                            <circle cx="230" cy="56" r="1.8" fill="#D9A73E" opacity="0.85" />

                            {{-- Papan Cantik / Lebah Bergantung (Renda Ukiran Tepi Bumbung Melayu) --}}
                            <path d="M 14,73 Q 24,79 34,73 Q 44,79 54,73 Q 64,79 74,73 Q 84,79 94,73 Q 104,79 114,73 Q 124,79 134,73 Q 144,79 154,73 Q 164,79 174,73 Q 184,79 194,73 Q 204,79 214,73 Q 224,79 234,73 Q 244,79 254,73 Q 264,79 274,73 Q 284,79 294,73 Q 304,79 314,73 Q 324,79 334,73 Q 344,79 354,73 Q 360,77 366,73"
                                fill="#4E140B" stroke="#F5DC93" stroke-width="1.35" />
                        </svg>
                    </div>

                    {{-- Badan Utama Pelaminan Melayu: Bingkai Emas Ganda + Panggung Tingkap 3D + Watikah Gading --}}
                    <div class="relative z-10 w-full rounded-b-[1.9rem] rounded-t-xl p-[3px] bg-gradient-to-b from-[#FFF2C2] via-[#D9A73E] to-[#966818] shadow-[0_28px_58px_-14px_rgba(18,4,2,0.85)] kartu-3d">
                        <div class="relative rounded-b-[1.72rem] rounded-t-[10px] overflow-hidden bg-[#FFFDF8]">
                            {{-- Bagian Atas: Panggung Pelaminan Songket Gelap + Daun Tingkap Berukir 3D + Potret Lengkung Balai --}}
                            <div class="relative px-3 sm:px-4 pt-6 pb-8 overflow-hidden {{ $adalahPria ? 'bg-gradient-to-b from-[#1B3D2B] via-[#173324] to-[#2B120C]' : 'bg-gradient-to-b from-[#661C12] via-[#4E140C] to-[#340B06]' }}">
                                {{-- Tekstur Songket Pucuk Rebung & Pendar Cahaya Diraja --}}
                                <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.22] melayu-songket-gelap"></div>
                                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                    style="background: radial-gradient(ellipse 72% 62% at 50% 42%, rgba(245,220,147,0.22) 0%, rgba(217,167,62,0.08) 46%, transparent 76%);">
                                </div>

                                {{-- Tirai Sudut Ukiran Awan Larat --}}
                                <img src="{{ $asetMelayu['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="pointer-events-none absolute top-2 left-2 w-12 opacity-70">
                                <img src="{{ $asetMelayu['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="pointer-events-none absolute top-2 right-2 w-12 -scale-x-100 opacity-70">

                                {{-- Panggung 3D Daun Tingkap Kayu Melayu Terbuka Mengapit Potret Lengkung Balai --}}
                                <div class="relative z-10 flex items-center justify-center" style="perspective: 760px;">
                                    {{-- Daun Tingkap Kayu Berukir Melayu Kiri (Membuka 3D) --}}
                                    <div aria-hidden="true" data-gsap="jendela-kiri" data-gsap-delay="0.08"
                                        class="relative z-10 w-[44px] sm:w-[54px] h-[214px] sm:h-[234px] -mr-2 drop-shadow-[-6px_10px_16px_rgba(16,4,2,0.7)]"
                                        style="transform: rotateY(34deg); transform-origin: right center;">
                                        <svg viewBox="0 0 56 220" preserveAspectRatio="none" class="w-full h-full">
                                            <defs>
                                                <linearGradient id="tingkapL-{{ $m['nomor'] }}" x1="0" y1="0" x2="1" y2="1">
                                                    <stop offset="0%" stop-color="#7E2618" />
                                                    <stop offset="55%" stop-color="#58170E" />
                                                    <stop offset="100%" stop-color="#380C06" />
                                                </linearGradient>
                                            </defs>
                                            <rect x="3" y="4" width="50" height="212" rx="4"
                                                fill="url(#tingkapL-{{ $m['nomor'] }})" stroke="#F5DC93" stroke-width="2" />
                                            <rect x="8" y="10" width="40" height="200" rx="2"
                                                fill="none" stroke="#D9A73E" stroke-width="1" opacity="0.82" />
                                            {{-- Kisi-Kisi Panel Atas & Bawah Khas Tingkap Rumah Melayu --}}
                                            <rect x="12" y="16" width="32" height="58" rx="2" fill="#2B0905" fill-opacity="0.55" stroke="#F0CF7B" stroke-width="1" />
                                            <path d="M 28,22 L 38,45 L 28,68 L 18,45 Z" fill="none" stroke="#F5DC93" stroke-width="1.2" />
                                            <circle cx="28" cy="45" r="3" fill="#F5DC93" />
                                            {{-- Kisi Jalusi Tengah --}}
                                            <path d="M 13,86 L 43,86 M 13,95 L 43,95 M 13,104 L 43,104 M 13,113 L 43,113 M 13,122 L 43,122 M 13,131 L 43,131"
                                                stroke="#F0CF7B" stroke-width="1.35" opacity="0.82" />
                                            {{-- Panel Ukiran Bawah --}}
                                            <rect x="12" y="144" width="32" height="58" rx="2" fill="#2B0905" fill-opacity="0.55" stroke="#F0CF7B" stroke-width="1" />
                                            <path d="M 28,150 L 38,173 L 28,196 L 18,173 Z" fill="none" stroke="#F5DC93" stroke-width="1.2" />
                                            <circle cx="28" cy="173" r="3" fill="#F5DC93" />
                                        </svg>
                                    </div>

                                    {{-- Bingkai Utama Lengkung Balai Melayu Berlekuk Ganda --}}
                                    <div data-gsap="potret" class="relative z-20 w-[198px] sm:w-[216px] aspect-[3/3.95] flex items-center justify-center">
                                        {{-- Garis Lengkung Balai Melayu Ganda Emas --}}
                                        <svg aria-hidden="true" viewBox="0 0 260 340" preserveAspectRatio="none"
                                            class="pointer-events-none absolute -inset-1.5 w-[calc(100%+12px)] h-[calc(100%+12px)] z-30 drop-shadow-[0_10px_24px_rgba(16,4,2,0.72)]">
                                            <path d="M 62,10 C 88,3 172,3 198,10 C 208,36 228,53 249,64 L 249,306 C 249,326 236,336 218,336 L 42,336 C 24,336 11,326 11,306 L 11,64 C 32,53 52,36 62,10 Z"
                                                fill="none" stroke="#FFF2C2" stroke-width="2.6" />
                                            <path d="M 68,18 C 92,11 168,11 192,18 C 201,42 220,58 240,69 L 240,301 C 240,318 229,327 213,327 L 47,327 C 31,327 20,318 20,301 L 20,69 C 40,58 59,42 68,18 Z"
                                                fill="none" stroke="#D9A73E" stroke-width="1.25" stroke-dasharray="4 3" />
                                            <polygon points="130,2 136,9 130,16 124,9" fill="#FFF2C2" />
                                        </svg>

                                        <div class="relative w-full h-full bg-[#2E0A05] shadow-[0_22px_44px_rgba(12,3,2,0.85)]"
                                            style="-webkit-clip-path: url(#melayu-tingkap-arch-clip); clip-path: url(#melayu-tingkap-arch-clip);">
                                            @if (!$tanpaFoto && $m['foto'])
                                                <div data-gsap-scrub="foto" class="w-full h-full">
                                                    <img src="{{ $m['foto'] }}" alt="{{ $m['lengkap'] }}" loading="lazy"
                                                        decoding="async"
                                                        class="w-full h-full object-cover object-[50%_14%] group-hover:scale-[1.05] transition duration-700">
                                                </div>
                                                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                                    style="background: linear-gradient(180deg, rgba(36,8,5,0.06) 0%, rgba(36,8,5,0) 64%, rgba(36,8,5,0.48) 100%);">
                                                </div>
                                            @else
                                                <div class="relative w-full h-full flex flex-col items-center justify-center gap-1.5 bg-gradient-to-b from-[#6E1F14] via-[#54160D] to-[#380D07] text-[#FFFDF8]">
                                                    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.24] melayu-songket-gelap"></div>
                                                    <span class="relative z-10 text-[8.5px] font-bold uppercase tracking-[0.28em] text-[#F5DC93]">
                                                        {{ $m['labelInggris'] }}
                                                    </span>
                                                    <span class="relative z-10 font-serif text-6xl font-semibold leading-none text-[#FFFDF8] drop-shadow-md">
                                                        {{ $m['inisial'] }}
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Daun Tingkap Kayu Berukir Melayu Kanan (Membuka 3D Cermin) --}}
                                    <div aria-hidden="true" data-gsap="jendela-kanan" data-gsap-delay="0.08"
                                        class="relative z-10 w-[44px] sm:w-[54px] h-[214px] sm:h-[234px] -ml-2 drop-shadow-[6px_10px_16px_rgba(16,4,2,0.7)]"
                                        style="transform: rotateY(-34deg); transform-origin: left center;">
                                        <svg viewBox="0 0 56 220" preserveAspectRatio="none" class="w-full h-full -scale-x-100">
                                            <defs>
                                                <linearGradient id="tingkapR-{{ $m['nomor'] }}" x1="0" y1="0" x2="1" y2="1">
                                                    <stop offset="0%" stop-color="#7E2618" />
                                                    <stop offset="55%" stop-color="#58170E" />
                                                    <stop offset="100%" stop-color="#380C06" />
                                                </linearGradient>
                                            </defs>
                                            <rect x="3" y="4" width="50" height="212" rx="4"
                                                fill="url(#tingkapR-{{ $m['nomor'] }})" stroke="#F5DC93" stroke-width="2" />
                                            <rect x="8" y="10" width="40" height="200" rx="2"
                                                fill="none" stroke="#D9A73E" stroke-width="1" opacity="0.82" />
                                            <rect x="12" y="16" width="32" height="58" rx="2" fill="#2B0905" fill-opacity="0.55" stroke="#F0CF7B" stroke-width="1" />
                                            <path d="M 28,22 L 38,45 L 28,68 L 18,45 Z" fill="none" stroke="#F5DC93" stroke-width="1.2" />
                                            <circle cx="28" cy="45" r="3" fill="#F5DC93" />
                                            <path d="M 13,86 L 43,86 M 13,95 L 43,95 M 13,104 L 43,104 M 13,113 L 43,113 M 13,122 L 43,122 M 13,131 L 43,131"
                                                stroke="#F0CF7B" stroke-width="1.35" opacity="0.82" />
                                            <rect x="12" y="144" width="32" height="58" rx="2" fill="#2B0905" fill-opacity="0.55" stroke="#F0CF7B" stroke-width="1" />
                                            <path d="M 28,150 L 38,173 L 28,196 L 18,173 Z" fill="none" stroke="#F5DC93" stroke-width="1.2" />
                                            <circle cx="28" cy="173" r="3" fill="#F5DC93" />
                                        </svg>
                                    </div>
                                </div>

                                {{-- Rangkaian Bunga Raya & Melati Melayu Memeluk Dasar Tingkap --}}
                                <div aria-hidden="true"
                                    class="pointer-events-none absolute -bottom-2.5 inset-x-0 z-30 flex justify-center">
                                    <img src="{{ $asetMelayu['bungaBawah'] }}" alt="" loading="lazy" decoding="async"
                                        class="w-[92%] max-w-[324px] opacity-95 drop-shadow-[0_6px_14px_rgba(16,4,2,0.68)]">
                                </div>
                            </div>

                            {{-- Pita Tenun Songket Pucuk Rebung Pembatas Pelaminan & Watikah Nama --}}
                            <div aria-hidden="true"
                                class="relative z-20 h-3 w-full border-y border-[#F5DC93]/85 shadow-[0_2px_8px_rgba(36,8,5,0.35)]"
                                style="background-image: url('{{ $asetMelayu['lisMelayu'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
                            </div>

                            {{-- Lencana Diraja Peran Mempelai di Tengah Pita Songket --}}
                            <div class="relative z-30 -mt-4 flex justify-center">
                                <span data-gsap="mekar"
                                    class="inline-flex items-center gap-2 whitespace-nowrap rounded-full border border-[#F5DC93] px-5 py-1 text-[8.5px] font-bold uppercase tracking-[0.28em] text-[#F5DC93] shadow-[0_10px_20px_-4px_rgba(20,4,2,0.58)] {{ $adalahPria ? 'bg-gradient-to-r from-[#183827] via-[#234B36] to-[#183827]' : 'bg-gradient-to-r from-[#54160D] via-[#762215] to-[#54160D]' }}">
                                    <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F5DC93]"></span>
                                    <span>{{ $m['peran'] }}</span>
                                    <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F5DC93]"></span>
                                </span>
                            </div>

                            {{-- Bagian Bawah: Watikah Identitas & Nasab Mempelai Berlatar Gading Songket + Siluet Rumah Melayu --}}
                            <div class="relative z-10 -mt-3 bg-gradient-to-b from-[#FFFDF8] via-[#FAF3E6] to-[#F2E5CF] px-6 pt-7 pb-6 text-center text-[#4A1710] overflow-hidden">
                                <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.30] melayu-songket-terang"></div>
                                <img src="{{ $asetMelayu['siluetRumah'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="pointer-events-none absolute inset-x-0 bottom-0 mx-auto w-[88%] opacity-[0.12] mix-blend-multiply"
                                    style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 55%, rgba(0,0,0,1) 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 55%, rgba(0,0,0,1) 100%);">

                                {{-- Garis Pilar Samping & Ukiran Sudut Bawah --}}
                                <span aria-hidden="true" class="pointer-events-none absolute inset-y-4 left-2.5 w-px bg-gradient-to-b from-transparent via-[#D4A23E]/60 to-transparent"></span>
                                <span aria-hidden="true" class="pointer-events-none absolute inset-y-4 right-2.5 w-px bg-gradient-to-b from-transparent via-[#D4A23E]/60 to-transparent"></span>
                                <img src="{{ $asetMelayu['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="pointer-events-none absolute bottom-1.5 left-1.5 w-11 -scale-y-100 opacity-75">
                                <img src="{{ $asetMelayu['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="pointer-events-none absolute bottom-1.5 right-1.5 w-11 -scale-x-100 -scale-y-100 opacity-75">

                                <div class="relative z-10 space-y-2">
                                    <p class="font-kaligrafi text-[3.1rem] sm:text-[3.4rem] leading-[0.86] text-[#6E1F14] drop-shadow-[0_2px_4px_rgba(110,31,20,0.1)]">
                                        {{ $m['panggilan'] }}
                                    </p>

                                    <h3 class="font-serif text-[1.18rem] sm:text-[1.28rem] font-bold tracking-[0.015em] text-[#3E0F09] leading-snug">
                                        {{ $m['lengkap'] }}
                                    </h3>

                                    <div aria-hidden="true" class="flex justify-center py-0.5">
                                        <img src="{{ $asetMelayu['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                                            class="w-36 opacity-95">
                                    </div>

                                    @if ($m['ayah'] || $m['ibu'])
                                        <div class="space-y-0.5">
                                            <p class="text-[8.5px] font-bold uppercase tracking-[0.26em] text-[#234B36]">
                                                {{ $m['labelOrtu'] }}
                                            </p>
                                            <p class="text-xs font-medium text-[#5A2D24] leading-snug">
                                                {{ $m['ayah'] }} &amp; {{ $m['ibu'] }}
                                            </p>
                                        </div>
                                    @endif

                                    @if ($m['instagram'] !== '')
                                        <div class="pt-2">
                                            <a href="https://instagram.com/{{ $m['instagram'] }}" target="_blank" rel="noopener"
                                                class="{{ $adalahPria ? 'melayu-tombol-serumpun' : 'melayu-tombol-marun' }} inline-flex items-center gap-1.5 rounded-full px-4 py-1.5 text-[10.5px] font-semibold tracking-wide active:scale-95 transition">
                                                <svg class="w-3 h-3 text-[#F5DC93]" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round" aria-hidden="true">
                                                    <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                                    <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                                                </svg>
                                                <span>{{ ltrim($m['instagram'], '@') }}</span>
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Lis Pucuk Rebung Penutup Dasar Kartu --}}
                            <div aria-hidden="true" class="relative z-10 h-2 w-full opacity-95"
                                style="background-image: url('{{ $asetMelayu['lisMelayu'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
                            </div>
                        </div>
                    </div>
                </article>

                @if ($loop->first)
                    {{-- Medali Berlian Pucuk Rebung & di Antara Kedua Pelaminan Mempelai --}}
                    <div class="relative flex items-center justify-center py-3" aria-hidden="true">
                        <div class="relative z-10 flex items-center justify-center gap-3.5 w-full">
                            <span data-gsap="garis" class="h-px flex-1 max-w-[96px] bg-gradient-to-r from-transparent via-[#D4A23E]/85 to-[#F5DC93]"></span>
                            <span data-gsap="mekar" class="relative flex h-12 w-12 items-center justify-center rounded-full border-2 border-[#F5DC93]/90 bg-gradient-to-b from-[#234B36] to-[#163223] shadow-[0_8px_20px_rgba(16,4,2,0.58)]">
                                <span class="font-kaligrafi text-[2.2rem] leading-none text-[#F5DC93] pt-1 select-none">&amp;</span>
                            </span>
                            <span data-gsap="garis" class="h-px flex-1 max-w-[96px] bg-gradient-to-l from-transparent via-[#D4A23E]/85 to-[#F5DC93]"></span>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    <div x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
        class="relative z-[5] -mt-[2px] -mb-[2px] h-80 sm:h-[22rem] w-full overflow-hidden bg-[#3A0E08]">
        <div data-gsap="potret" class="absolute inset-0 w-full h-full">
            @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
                <img src="{{ $urlSlide }}"
                    alt="Momen Bahagia {{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                    loading="lazy" decoding="async"
                    class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-[50%_24%]"
                    :class="kelasSlide({{ $idxSlide }})">
            @endforeach
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 -bottom-px z-[3]"
            style="background: linear-gradient(180deg, rgba(84,22,13,0) 0%, rgba(84,22,13,0) 64%, {{ ($undangan->fiturAktif('hitung_mundur') && $acaraPertama && $isoTarget) ? 'rgba(84,22,13,0.52) 80%, rgba(84,22,13,0.9) 92%, #54160D 100%' : 'rgba(252,248,240,0.45) 80%, rgba(252,248,240,0.88) 92%, #FCF8F0 100%' }}); transform: translateZ(0);">
        </div>
    </div>
@endif

@if ($undangan->fiturAktif('hitung_mundur') && $acaraPertama && $isoTarget)
    {{-- Save The Date: Panggung Marun Diraja Melayu Bertransisi 5-Lengkok Renda Melayu ke Aturcara Majlis --}}
    <section data-layout-countdown="melayu-serumpun" x-data="{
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
        class="relative z-[6] -mt-[2px] bg-gradient-to-b from-[#54160D] via-[#451109] to-[#340B06] text-[#FCF8F0] px-6 pt-10 {{ ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty()) ? 'pb-16' : 'pb-12' }} text-center overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.14]"
            style="background-image: url('{{ $asetMelayu['songketGelap'] }}'); background-size: 260px auto; background-repeat: repeat; -webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 18%, rgba(0,0,0,0.9) 82%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 18%, rgba(0,0,0,0.9) 82%, transparent 100%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 76% 58% at 50% 45%, rgba(245,220,147,0.16) 0%, transparent 72%);">
        </div>

        <div class="relative z-10 max-w-md mx-auto space-y-5">
            <img src="{{ $asetMelayu['rumahCrest'] }}" alt="" data-gsap="turun" loading="lazy"
                decoding="async" class="w-36 sm:w-40 mx-auto drop-shadow-[0_8px_18px_rgba(20,5,3,0.62)] animasi-ayun-3d">

            <div data-gsap="naik" class="space-y-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#F0CF7B]"></span>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#F5DC93]">
                        Menanti Hari Bahagia
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#F0CF7B]"></span>
                </div>
                <h2 class="font-kaligrafi text-[2.55rem] sm:text-[2.85rem] tracking-[0.01em] text-[#FFFDF8] leading-tight">
                    {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}
                </h2>
            </div>

            {{-- 4 Panel Lentera Balai Melayu (Marun Diraja & Hijau Serumpun Berbingkai Emas) --}}
            <div class="grid grid-cols-4 gap-2 sm:gap-2.5 pt-1 panggung-3d">
                @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                    @php $adalahGenap = $loop->iteration % 2 === 0; @endphp
                    <div data-gsap="mekar" data-gsap-delay="{{ number_format($loop->index * 0.07, 2, '.', '') }}"
                        class="relative rounded-2xl p-[2px] bg-gradient-to-b from-[#F5DC93] via-[#D4A23E] to-[#9B6E1B] shadow-[0_16px_30px_-12px_rgba(20,5,3,0.68)]">
                        <div class="relative rounded-[14px] {{ $adalahGenap ? 'bg-gradient-to-b from-[#2A5940] via-[#214733] to-[#163223]' : 'bg-gradient-to-b from-[#772216] via-[#5B180F] to-[#411009]' }} py-4 px-1">
                            <span aria-hidden="true" class="pointer-events-none absolute inset-[4px] rounded-[10px] border border-[#F5DC93]/35"></span>
                            <span aria-hidden="true" class="mx-auto mb-1.5 block w-1.5 h-1.5 rotate-45 bg-[#F5DC93]"></span>
                            <div class="font-serif text-2xl sm:text-[1.8rem] font-bold leading-none text-[#FFFDF8] tabular-nums"
                                x-text="{{ $var }}"
                                x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                                00</div>
                            <span aria-hidden="true" class="mx-auto my-1.5 block h-px w-5 bg-[#F0CF7B]/70"></span>
                            <div class="text-[8.5px] uppercase tracking-[0.2em] font-bold text-[#F5DC93]">
                                {{ $label }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <p data-gsap="teks" class="text-xs text-[#FCF8F0]/86 max-w-xs mx-auto leading-relaxed pt-1">
                {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Merupakan suatu kehormatan dan kebahagiaan bagi kami sekeluarga apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.') }}
            </p>

            @if ($googleCalUrl)
                <div data-gsap="mekar" data-gsap-delay="0.06" class="pt-1">
                    <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                        class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#E6C067] via-[#F5DC93] to-[#D4A23E] border border-[#FFF4CE] px-7 py-2.5 text-xs sm:text-sm font-semibold text-[#3C1009] shadow-[0_12px_24px_-8px_rgba(20,5,3,0.72)] hover:brightness-105 active:scale-95 transition">
                        <svg class="w-4 h-4 text-[#54160D]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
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
            {{-- Transisi 5-Lengkok Renda Tebar Layar Melayu (Scalloped Canopy Emas & Zamrud) ke Teras Lontar Gading --}}
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-20 leading-none">
                <svg viewBox="0 0 480 46" preserveAspectRatio="none" class="block w-full h-10 sm:h-11">
                    <path d="M0 46 L0 34 Q48 12 96 30 Q144 10 192 26 Q240 4 288 26 Q336 10 384 30 Q432 12 480 34 L480 46 Z"
                        fill="#FCF8F0" />
                    <path d="M0 34 Q48 12 96 30 Q144 10 192 26 Q240 4 288 26 Q336 10 384 30 Q432 12 480 34"
                        fill="none" stroke="#D4A23E" stroke-width="1.9" />
                    <path d="M0 29 Q48 7 96 25 Q144 5 192 21 Q240 -1 288 21 Q336 5 384 25 Q432 7 480 29"
                        fill="none" stroke="#F5DC93" stroke-width="0.85" opacity="0.6" />
                    <polygon points="96,26 100,30 96,34 92,30" fill="#234B36" stroke="#F5DC93" stroke-width="1" />
                    <polygon points="192,22 196,26 192,30 188,26" fill="#234B36" stroke="#F5DC93" stroke-width="1" />
                    <polygon points="240,10 245,15.5 240,21 235,15.5" fill="#54160D" stroke="#F5DC93" stroke-width="1.2" />
                    <polygon points="288,22 292,26 288,30 284,26" fill="#234B36" stroke="#F5DC93" stroke-width="1" />
                    <polygon points="384,26 388,30 384,34 380,30" fill="#234B36" stroke="#F5DC93" stroke-width="1" />
                </svg>
            </div>
        @endif
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    {{-- Teras Lontar Gading Serumpun: Aturcara Majlis --}}
    <div class="relative z-[6] -mt-[2px] bg-gradient-to-b from-[#FCF8F0] via-[#F7F0E2] to-[#EFE4D0] overflow-hidden">
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-0 opacity-[0.30] melayu-songket-terang"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 5%, rgba(0,0,0,0.92) 95%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 5%, rgba(0,0,0,0.92) 95%, transparent 100%);">
        </div>

        @if ($fotoGaleriSlideshow->isEmpty() && !($undangan->fiturAktif('hitung_mundur') && $acaraPertama && $isoTarget))
            <div aria-hidden="true" class="pointer-events-none relative z-10 h-2.5 w-full opacity-95"
                style="background-image: url('{{ $asetMelayu['lisMelayu'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
            </div>
        @endif

        {{-- Aturcara Majlis: Model Watikah Split-Pillar (Pilar Tanggal Hijau Serumpun di Kiri + Rincian Majlis di Kanan) --}}
        <section data-layout-acara="melayu-serumpun"
            class="relative z-10 px-5 pt-9 pb-12 text-[#4A1710]">

                <div class="relative z-10 mx-auto max-w-[404px] space-y-8">
                    <div class="text-center space-y-2">
                        <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                            <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#D4A23E]"></span>
                            <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#234B36]">
                                Waktu &amp; Tempat
                            </p>
                            <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#D4A23E]"></span>
                        </div>
                        <h2 data-gsap="naik"
                            class="font-kaligrafi text-[2.5rem] sm:text-[2.8rem] tracking-[0.01em] text-[#54160D] leading-tight">
                            {{ $undangan->teksKustom('judul_acara', 'Aturcara Majlis') }}
                        </h2>
                        <div data-gsap="garis" aria-hidden="true" class="flex justify-center">
                            <img src="{{ $asetMelayu['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async" class="w-40 opacity-92">
                        </div>
                    </div>

                    <div class="space-y-8">
                        @foreach ($undangan->daftarAcara as $acara)
                            @php
                                $nomorAcara = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                                $hariAcara = $acara->tanggal_acara->locale('id')->translatedFormat('l');
                                $tanggalAngka = $acara->tanggal_acara->format('d');
                                $bulanAcara = $acara->tanggal_acara->locale('id')->translatedFormat('F');
                                $tahunAcara = $acara->tanggal_acara->format('Y');
                                $rentangWaktu = substr($acara->waktu_mulai, 0, 5) . ' – ' . ($acara->waktu_selesai ? substr($acara->waktu_selesai, 0, 5) : 'Selesai');
                            @endphp

                            {{-- Watikah Majlis Melayu: Atap Selembayung + Split Pillar Tanggal & Lokasi --}}
                            <article data-gsap="kartu" class="relative">
                                {{-- Mahkota Selembayung Emas di Puncak Kartu Majlis --}}
                                <div aria-hidden="true" class="relative z-10 mx-auto w-[86%] -mb-px leading-none drop-shadow-[0_-4px_10px_rgba(68,17,10,0.16)]">
                                    <svg viewBox="0 0 360 36" preserveAspectRatio="none" class="block w-full h-[32px]">
                                        <path d="M 164,2 L 180,18 L 196,2" fill="none" stroke="#D4A23E" stroke-width="2.6" stroke-linecap="round" />
                                        <path d="M 12,36 L 180,12 L 348,36 Z" fill="#5E1910" stroke="#D4A23E" stroke-width="2" stroke-linejoin="round" />
                                        <path d="M 52,34 L 180,17 L 308,34" fill="none" stroke="#F5DC93" stroke-width="1" opacity="0.7" />
                                        <polygon points="180,21 185,26 180,31 175,26" fill="#F5DC93" />
                                    </svg>
                                </div>

                                <div class="relative rounded-2xl border-2 kartu-3d border-[#D4A23E] bg-[#FFFDF8] text-[#4A1710] shadow-[0_24px_48px_-14px_rgba(68,17,10,0.32)] overflow-hidden">
                                    {{-- Tajuk Kanopi Marun Diraja --}}
                                    <div class="relative bg-gradient-to-r from-[#54160D] via-[#6E1F14] to-[#54160D] px-5 pt-3.5 pb-4 text-center text-[#FCF8F0] overflow-hidden">
                                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.2] melayu-songket-gelap"></div>
                                        <div class="relative z-10 space-y-0.5">
                                            <p class="text-[8.5px] font-bold uppercase tracking-[0.32em] text-[#F5DC93]">
                                                Majlis {{ $nomorAcara }}
                                            </p>
                                            <h3 data-gsap="naik"
                                                class="font-serif text-[1.42rem] sm:text-[1.56rem] font-bold tracking-[0.02em] text-[#FFFDF8] leading-snug">
                                                {{ $acara->nama_acara }}
                                            </h3>
                                        </div>
                                        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-2 opacity-95"
                                            style="background-image: url('{{ $asetMelayu['lisMelayu'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
                                        </div>
                                    </div>

                                    {{-- Badan Split-Pillar: Pilar Tanggal Vertikal di Kiri + Informasi Waktu & Lokasi di Kanan --}}
                                    <div class="relative grid grid-cols-[108px_1fr] sm:grid-cols-[118px_1fr]">
                                        {{-- Pilar Tanggal Kiri (Hijau Serumpun Konsisten di Semua Kartu Majlis) --}}
                                        <div data-gsap="kiri"
                                            class="relative flex flex-col items-center justify-center px-3 py-6 text-center text-[#FCF8F0] border-r-2 border-[#D4A23E]/80 bg-gradient-to-b from-[#27543C] via-[#1E422F] to-[#153022] overflow-hidden">
                                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.16] melayu-songket-gelap"></div>
                                            <div class="relative z-10 space-y-1.5">
                                                <p class="text-[9px] font-bold uppercase tracking-[0.22em] text-[#F5DC93]">
                                                    {{ $hariAcara }}
                                                </p>
                                                <span aria-hidden="true" class="mx-auto block h-px w-8 bg-[#F5DC93]/60"></span>
                                                <p class="font-serif text-[2.45rem] sm:text-[2.65rem] font-bold leading-none tabular-nums text-[#FFFDF8] drop-shadow">
                                                    {{ $tanggalAngka }}
                                                </p>
                                                <span aria-hidden="true" class="mx-auto block h-px w-8 bg-[#F5DC93]/60"></span>
                                                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#F5DC93]">
                                                    {{ $bulanAcara }}
                                                </p>
                                                <p class="font-serif text-xs font-semibold tracking-[0.2em] text-[#FCF8F0]/90 tabular-nums">
                                                    {{ $tahunAcara }}
                                                </p>
                                            </div>
                                        </div>

                                        {{-- Panel Rincian Waktu & Lokasi Kanan --}}
                                        <div class="relative px-4 sm:px-5 py-5 text-left flex flex-col justify-between space-y-4 bg-gradient-to-br from-[#FFFDF8] via-[#FAF4E8] to-[#F4EAD8] overflow-hidden">
                                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.22] melayu-songket-terang"></div>
                                            <img src="{{ $asetMelayu['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                                class="pointer-events-none absolute bottom-1.5 right-1.5 w-9 -scale-x-100 -scale-y-100 opacity-55">

                                            <div class="relative z-10 space-y-3">
                                                {{-- Pukul / Jam --}}
                                                <div class="inline-flex items-center gap-1.5 rounded-full border border-[#D4A23E]/70 bg-[#FFFDF8] px-3 py-1 shadow-xs">
                                                    <svg class="w-3 h-3 shrink-0 text-[#234B36]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <circle cx="12" cy="12" r="10"/>
                                                        <polyline points="12 6 12 12 16 14"/>
                                                    </svg>
                                                    <span class="text-[10.5px] font-bold tabular-nums text-[#54160D]">
                                                        {{ $rentangWaktu }} {{ $acara->zona_waktu }}
                                                    </span>
                                                </div>

                                                {{-- Lokasi --}}
                                                <div class="space-y-1">
                                                    <p class="text-[8.5px] font-bold uppercase tracking-[0.26em] text-[#234B36]">
                                                        Lokasi Majlis
                                                    </p>
                                                    <p data-gsap="naik"
                                                        class="font-serif text-[1.12rem] sm:text-[1.2rem] font-bold leading-snug text-[#3E0F09]">
                                                        {{ $acara->nama_tempat }}
                                                    </p>
                                                    <p data-gsap="teks" data-gsap-delay="0.06"
                                                        class="text-[11.5px] leading-relaxed text-[#5A2D24]">
                                                        {{ $acara->alamat_lengkap }}
                                                    </p>
                                                </div>
                                            </div>

                                            @if ($acara->link_maps)
                                                <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-1">
                                                    <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                                        class="melayu-tombol-marun text-[#FFFDF8] inline-flex w-full items-center justify-center gap-1.5 rounded-full px-4 py-2 text-[11px] font-semibold tracking-wide transition active:scale-[0.98]">
                                                        <svg class="w-3.5 h-3.5 shrink-0 text-[#F5DC93]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                                        </svg>
                                                        <span>Buka Google Maps</span>
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Alas Lis Songket Pucuk Rebung --}}
                                    <div aria-hidden="true" class="h-2 w-full opacity-95"
                                        style="background-image: url('{{ $asetMelayu['lisMelayu'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

        <div aria-hidden="true" class="pointer-events-none relative z-10 h-2.5 w-full opacity-95"
            style="background-image: url('{{ $asetMelayu['lisMelayu'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
        </div>
    </div>
@endif

@if ($adaDressCode || (!empty($live['aktif']) && !empty($live['link'])))
    {{-- Tanpa latar solid agar latar sketsa Melayu tampil alami di balik kartu Dress Code & Live Streaming --}}
    <section class="relative z-10 py-12 px-5 space-y-6">
        @if ($adaDressCode)
            <div data-section-dress-code="melayu-serumpun" data-gsap="kartu"
                class="relative rounded-3xl border-2 border-[#D4A23E]/85 bg-[#FFFDF8]/95 backdrop-blur-[2px] px-6 py-9 text-center text-[#4A1710] shadow-[0_22px_48px_-14px_rgba(36,8,5,0.52)] space-y-4 overflow-hidden kartu-3d">
                <span aria-hidden="true" class="pointer-events-none absolute inset-[5px] rounded-[1.2rem] border border-[#D4A23E]/40"></span>
                <img src="{{ $asetMelayu['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 left-2 w-12 opacity-75">
                <img src="{{ $asetMelayu['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 right-2 w-12 -scale-x-100 opacity-75">

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.35rem] sm:text-[2.55rem] text-[#54160D] leading-tight">
                    Dress Code
                </h2>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 text-xs sm:text-sm text-[#5A2D24] leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="relative z-10 flex items-center justify-center gap-4 pt-3 pb-1">
                        @foreach ($dressCodeWarna as $hexWarna)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                class="inline-flex items-center justify-center rounded-full p-[3px] border border-[#D4A23E]/85 bg-[#FFFDF8] shadow-[0_6px_14px_rgba(68,17,10,0.22)]">
                                <span title="{{ $hexWarna }}"
                                    class="block h-10 w-10 rounded-full border border-[#54160D]/15"
                                    style="background-color: {{ $hexWarna }};"></span>
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="relative overflow-hidden rounded-3xl border-2 border-[#F0CF7B]/85 bg-gradient-to-b from-[#5E1910]/96 to-[#3B0E08]/96 backdrop-blur-[2px] px-6 py-9 text-center text-[#FCF8F0] shadow-[0_24px_50px_-14px_rgba(24,5,3,0.68)] space-y-3 kartu-3d">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.12] melayu-songket-gelap"></div>
                <span aria-hidden="true" class="pointer-events-none absolute inset-[5px] rounded-[1.2rem] border border-[#F0CF7B]/35"></span>
                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.35rem] sm:text-[2.55rem] text-[#FFFDF8] leading-tight">
                    Live Streaming
                </h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="relative z-10 text-xs sm:text-sm text-[#F5E6D0]/92 leading-relaxed max-w-xs mx-auto">
                    Bagi keluarga dan handai taulan yang berhalangan hadir secara langsung, silakan turut menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-2">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="melayu-tombol-diraja inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-bold tracking-wide transition">
                        <svg class="w-4 h-4 text-[#380D07]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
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

{{-- Hikayat Cinta Serumpun: Model Lembaran Editorial Bertindih di Atas Panggung Hijau Serumpun Diraja --}}
@if ($undangan->fiturAktif('cerita_cinta') && !empty($ceritaList))
    @php
        $romawiHikayat = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $totalBabCerita = count($ceritaList);
    @endphp
    <section
        data-layout-cerita="melayu-serumpun"
        class="relative py-16 px-4 sm:px-5 text-[#FCF8F0] overflow-hidden bg-gradient-to-b from-[#173626] via-[#1E4430] to-[#132C1F]"
    >
        {{-- Pita Tenun Songket Pucuk Rebung Atas --}}
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 top-0 h-2.5 opacity-95 z-20 border-b border-[#F5DC93]/45"
            style="background-image: url('{{ $asetMelayu['lisMelayu'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
        </div>

        {{-- Lapisan Tenun Songket & Pendar Cahaya Kuning Diraja --}}
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-[0.16] melayu-songket-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 14%, rgba(0,0,0,0.92) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 14%, rgba(0,0,0,0.92) 86%, transparent 100%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-16 h-96"
            style="background: radial-gradient(ellipse 78% 60% at 50% 38%, rgba(245,220,147,0.18) 0%, rgba(217,167,62,0.06) 52%, transparent 78%);">
        </div>

        {{-- Semburat Bunga Raya & Melati Melayu di Sudut Atas --}}
        <div data-gsap="kiri" aria-hidden="true" class="pointer-events-none absolute top-3 -left-2 z-10 w-24 sm:w-28 opacity-85">
            <img src="{{ $asetMelayu['bungaSudut'] }}" alt="" loading="lazy" decoding="async" class="w-full">
        </div>
        <div data-gsap="kanan" aria-hidden="true" class="pointer-events-none absolute top-3 -right-2 z-10 w-24 sm:w-28 opacity-85">
            <img src="{{ $asetMelayu['bungaSudut'] }}" alt="" loading="lazy" decoding="async" class="w-full -scale-x-100">
        </div>

        <div class="relative z-20 mx-auto max-w-[404px] space-y-10">
            {{-- Tajuk Hikayat Cinta Serumpun --}}
            <div data-scroll-scrub class="text-center space-y-2">
                <div data-gsap="turun">
                    <img src="{{ $asetMelayu['rumahCrest'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="w-32 sm:w-36 mx-auto opacity-95 drop-shadow-[0_6px_16px_rgba(10,24,16,0.75)] animasi-ayun-3d">
                </div>
                <div class="flex items-center justify-center gap-2.5 pt-1">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#F5DC93]/85"></span>
                    <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F5DC93]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.32em] text-[#F5DC93]">
                        {{ $undangan->teksKustom('judul_cerita', 'Hikayat Cinta Serumpun') }}
                    </p>
                    <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F5DC93]"></span>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#F5DC93]/85"></span>
                </div>
                <h2 class="font-kaligrafi text-[2.75rem] sm:text-[3rem] leading-[1.08] text-[#FFFDF8] drop-shadow-[0_4px_14px_rgba(10,24,16,0.7)]">
                    {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                </h2>
                <div data-gsap="garis" aria-hidden="true" class="flex justify-center pt-0.5">
                    <img src="{{ $asetMelayu['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async" class="w-40 opacity-95">
                </div>
            </div>

            {{-- Alur Garis Emas Diraja Mengular dengan Watikah Hikayat Serumpun --}}
            <div data-alur-cerita class="relative pt-2 pb-4">
                <svg data-alur-svg aria-hidden="true" preserveAspectRatio="none"
                    class="pointer-events-none absolute inset-0 w-full h-full z-0 overflow-visible">
                    <defs>
                        <linearGradient id="melayuAlurGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#FFF2C2" />
                            <stop offset="38%" stop-color="#D9A73E" />
                            <stop offset="72%" stop-color="#F5DC93" />
                            <stop offset="100%" stop-color="#D4A23E" />
                        </linearGradient>
                    </defs>
                    <path data-alur-jejak fill="none" stroke="#F5DC93" stroke-opacity="0.34" stroke-width="2"
                        stroke-dasharray="4 6" stroke-linecap="round" />
                    <path data-alur-pendar fill="none" stroke="#D9A73E" stroke-opacity="0.38" stroke-width="7"
                        stroke-linecap="round" />
                    <path data-alur-garis fill="none" stroke="url(#melayuAlurGrad)" stroke-width="2.75"
                        stroke-linecap="round" />
                </svg>

                <div data-alur-penanda aria-hidden="true"
                    class="pointer-events-none absolute top-0 left-0 z-30 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300">
                    <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#F5DC93]/75"></span>
                    <span
                        class="relative h-3 w-3 rotate-45 rounded-[2px] bg-[#173626] border-2 border-[#FFF2C2] shadow-[0_0_16px_rgba(245,220,147,0.95)]"></span>
                </div>

                <div class="relative z-10 flex justify-center mb-10">
                    <span data-alur-mulai aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#54160D] border-2 border-[#F5DC93] shadow-[0_0_0_5px_rgba(245,220,147,0.24)]">
                        <span class="h-1.5 w-1.5 rotate-45 bg-[#FFFDF8]"></span>
                    </span>
                </div>

                <div class="relative z-10 space-y-12">
                    @foreach ($ceritaList as $idx => $cerita)
                        @php
                            $urlFotoBab = !$tanpaFoto && !empty($cerita['foto'])
                                ? \App\Support\MediaPublik::url((string) $cerita['foto'])
                                : null;
                            $angkaRomawi = $romawiHikayat[$idx] ?? (string) ($idx + 1);
                            $ganjil = $idx % 2 === 0;
                            $plakatMarun = !$ganjil;
                            $keteranganModal = trim(($cerita['judul'] ?? 'Hikayat Cinta') . (!empty($cerita['tanggal']) ? ' — ' . $cerita['tanggal'] : ''));
                        @endphp

                        <div data-alur-bab class="relative {{ $ganjil ? 'pl-11 sm:pl-12' : 'pr-11 sm:pr-12' }}">
                            <div data-alur-titik aria-hidden="true"
                                class="alur-titik absolute top-11 {{ $ganjil ? 'left-0' : 'right-0' }} z-20 flex h-8 w-8 items-center justify-center rounded-full bg-[#173626] border-2 border-[#F5DC93] font-serif text-[10.5px] font-bold text-[#F5DC93] shadow-md">
                                {{ $angkaRomawi }}
                            </div>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-[59px] {{ $ganjil ? 'left-8 bg-gradient-to-r' : 'right-8 bg-gradient-to-l' }} z-10 h-[1.5px] w-3.5 sm:w-4 from-[#F5DC93]/85 to-[#F5DC93]/25"></span>

                            {{-- Watikah Hikayat Serumpun (Pucuk Rebung Top Lis + Balai Arch Photo + Dwirupa Gading/Marun) --}}
                            <article data-alur-kartu
                                class="alur-kartu group relative rounded-[1.55rem] p-[2px] bg-gradient-to-br from-[#FFF2C2] via-[#D9A73E] to-[#966818] shadow-[0_22px_46px_-14px_rgba(8,20,13,0.72)] kartu-3d">
                                <div class="relative rounded-[1.42rem] overflow-hidden {{ $plakatMarun
                                    ? 'bg-gradient-to-br from-[#6B1E14] via-[#54160D] to-[#3B0E08] text-[#FFFDF8]'
                                    : 'bg-gradient-to-br from-[#FFFDF8] via-[#FAF3E6] to-[#F1E4CD] text-[#4A1710]' }}">
                                    <div aria-hidden="true"
                                        class="pointer-events-none absolute inset-0 {{ $plakatMarun ? 'opacity-[0.16] melayu-songket-gelap' : 'opacity-[0.24] melayu-songket-terang' }}">
                                    </div>
                                    <div aria-hidden="true" class="relative z-10 h-2 w-full opacity-95"
                                        style="background-image: url('{{ $asetMelayu['lisMelayu'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
                                    </div>
                                    <img src="{{ $asetMelayu['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                        class="pointer-events-none absolute bottom-1.5 {{ $ganjil ? 'right-1.5 -scale-x-100 -scale-y-100' : 'left-1.5 -scale-y-100' }} w-9 {{ $plakatMarun ? 'opacity-60' : 'opacity-65' }}">

                                    @if ($urlFotoBab)
                                        <div data-gsap="potret" class="relative z-10 px-3 pt-3">
                                            <button type="button"
                                                @click="bukaGaleri(@js($urlFotoBab), @js($keteranganModal))"
                                                aria-label="Lihat foto {{ $cerita['judul'] ?? 'Hikayat Cinta' }}"
                                                class="block w-full rounded-t-[3.5rem] rounded-b-xl p-[2px] bg-gradient-to-b from-[#FFF2C2] via-[#D9A73E] to-[#966818] shadow-md cursor-pointer text-left">
                                                <div class="relative overflow-hidden rounded-t-[3.35rem] rounded-b-[10px] bg-[#10261A]">
                                                    <div data-gsap-scrub="foto" class="w-full">
                                                        <img src="{{ $urlFotoBab }}" alt="{{ $cerita['judul'] ?? 'Hikayat Cinta' }}"
                                                            loading="lazy" decoding="async"
                                                            class="w-full aspect-[16/10] object-cover object-[50%_20%] group-hover:scale-[1.05] transition duration-700">
                                                    </div>
                                                </div>
                                            </button>
                                        </div>
                                    @endif

                                    <div class="relative z-10 px-4 sm:px-5 pt-3.5 pb-4.5 {{ $ganjil ? 'text-left' : 'text-right' }} space-y-2">
                                        <div class="flex items-center gap-2 {{ $ganjil ? 'justify-start' : 'justify-end' }}">
                                            <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[8.5px] font-bold uppercase tracking-[0.2em] shadow-xs {{ $plakatMarun
                                                ? 'bg-[#234B36] border-[#F5DC93]/80 text-[#F5DC93]'
                                                : 'bg-[#6E1F14] border-[#D4A23E]/85 text-[#F5DC93]' }}">
                                                <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F5DC93]"></span>
                                                <span>{{ !empty($cerita['tanggal']) ? $cerita['tanggal'] : 'Babak ' . $angkaRomawi }}</span>
                                            </span>
                                        </div>
                                        <h3 class="font-serif text-[1.16rem] sm:text-lg font-bold leading-snug {{ $plakatMarun ? 'text-[#FFFDF8]' : 'text-[#54160D]' }}">
                                            {{ $cerita['judul'] ?? '' }}
                                        </h3>
                                        <p class="text-[12px] sm:text-[13px] leading-[1.72] {{ $plakatMarun ? 'text-[#F5E6D0]/92' : 'text-[#4E2319]' }}">
                                            {{ $cerita['cerita'] ?? '' }}
                                        </p>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                {{-- Penutup Rangkaian Bunga Raya & Pantun Melayu --}}
                <div class="relative z-10 mt-10 flex flex-col items-center gap-2.5 text-center">
                    <div data-alur-akhir aria-hidden="true"
                        class="alur-akhir flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-b from-[#6E1F14] to-[#411009] border-2 border-[#F5DC93] text-[#F5DC93] shadow-md">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                    <img src="{{ $asetMelayu['bungaBawah'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="w-48 sm:w-52 opacity-95 drop-shadow-[0_10px_18px_rgba(8,20,13,0.65)]">
                    <div class="inline-flex items-center gap-2.5">
                        <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#F5DC93]/80"></span>
                        <p class="melayu-pantun italic text-[15.5px] font-medium text-[#F5DC93]">
                            Serumpun kasih sepanjang masa
                        </p>
                        <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#F5DC93]/80"></span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    {{-- Galeri Pelaminan Serumpun: Panggung Marun Diraja + Foto Utama Lengkung Balai Melayu + Grid Songket Emas --}}
    <section data-layout-galeri="melayu-serumpun" class="relative bg-gradient-to-b from-[#44110A] via-[#54160D] to-[#380D07] py-14 px-5 text-[#FCF8F0] overflow-hidden">
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 top-0 h-2.5 opacity-95 z-20"
            style="background-image: url('{{ $asetMelayu['lisMelayu'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
        </div>
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 bottom-0 h-2.5 opacity-95 z-20"
            style="background-image: url('{{ $asetMelayu['lisMelayu'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
        </div>
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-[0.15] melayu-songket-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 14%, rgba(0,0,0,0.92) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 14%, rgba(0,0,0,0.92) 86%, transparent 100%);">
        </div>

        <div data-scroll-scrub class="relative z-10 text-center mb-6 overflow-hidden space-y-2">
            <div data-gsap="kiri">
                <h2 class="scroll-scrub-kiri font-kaligrafi text-[2.5rem] sm:text-[2.8rem] tracking-[0.01em] text-[#FFFDF8] leading-tight">
                    {{ $undangan->teksKustom('judul_galeri', 'Galeri Pelaminan') }}
                </h2>
            </div>
            <div data-gsap="kanan" data-gsap-delay="0.06">
                <div class="scroll-scrub-kanan flex items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#F0CF7B]">
                    <span class="h-px w-10 bg-[#F0CF7B]/60"></span>
                    <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                    <span class="h-px w-10 bg-[#F0CF7B]/60"></span>
                </div>
            </div>
        </div>

        <div class="relative z-10 mx-auto max-w-[404px] grid grid-cols-2 items-stretch gap-3">
            @foreach ($undangan->daftarGaleri as $galeri)
                @php
                    $slotGaleri = $loop->index % 10;
                    $terakhirGaleri = $loop->last;
                    $kelasTile = match ($slotGaleri) {
                        0 => 'col-span-2 aspect-[16/10] rounded-t-[4.5rem] rounded-b-2xl',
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
                    class="group relative overflow-hidden border-[2px] border-[#F0CF7B]/78 bg-[#2E0A05] shadow-xl cursor-pointer kartu-3d {{ $kelasTile }}">
                    <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri Foto' }}"
                        loading="lazy" decoding="async"
                        class="w-full h-full object-cover {{ $posisiFokus }} group-hover:scale-105 transition duration-700">
                    @if ($galeri->keterangan)
                        <span
                            class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#2E0A05]/92 via-[#2E0A05]/48 to-transparent px-3 py-2 text-left text-[10.5px] font-medium text-[#FCF8F0] opacity-0 group-hover:opacity-100 transition duration-300">
                            {{ $galeri->keterangan }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>

        <div data-gsap="garis"
            class="relative z-10 mt-7 flex flex-col items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#F0CF7B]/90">
            <img src="{{ $asetMelayu['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="w-44 sm:w-52 opacity-95">
        </div>
    </section>
@endif

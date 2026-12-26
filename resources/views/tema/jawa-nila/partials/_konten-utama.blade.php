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

    {{-- Ayat Pembuka: Panggung Beludru Nila, Mahkota Gunungan, Bingkai Galeri Porselen & Kutipan Editorial --}}
    <section data-section-pembuka="nila"
        class="relative bg-gradient-to-b from-[#17283D] via-[#1F3550] to-[#17293E] text-[#F6F9FC] px-5 pt-9 pb-16 overflow-hidden">
        {{-- Pola Kawung Perak-Nila, Tekstur Gebyok Samar & Pendar Purnama Blush --}}
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-[0.13] nila-kawung-pola"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%);">
        </div>
        <img src="{{ $asetNila['gebyokNila'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute inset-0 w-full h-full object-cover opacity-[0.09]">
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-10 h-80"
            style="background: radial-gradient(ellipse 76% 56% at 50% 42%, rgba(217,167,174,0.22) 0%, rgba(141,162,188,0.13) 48%, transparent 74%);">
        </div>
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 top-0 h-2.5 opacity-75 border-b border-[#B8C7D9]/40"
            style="background-image: url('{{ $asetNila['lisNila'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
        </div>

        {{-- Aksen Mawar Nila-Blush Mengintip Lembut di Sudut Atas --}}
        <img src="{{ $asetNila['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 left-0 w-24 sm:w-28 opacity-45">
        <img src="{{ $asetNila['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 right-0 w-24 sm:w-28 -scale-x-100 opacity-45">

        <div class="relative z-10 mx-auto max-w-[392px]">
            {{-- Mahkota Gunungan Perak-Nila sebagai Pembuka Visual (Tanpa Pengulangan Teks Nama) --}}
            <div data-gsap="turun" aria-hidden="true" class="flex items-center justify-center gap-3 pb-5">
                <span class="h-px w-12 bg-gradient-to-r from-transparent via-[#E4BFC5]/60 to-[#DCE7F2]/40"></span>
                <span class="h-1.5 w-1.5 rotate-45 bg-[#E4BFC5]/90"></span>
                <img src="{{ $asetNila['gunungan'] }}" alt="" loading="lazy" decoding="async"
                    class="w-10 sm:w-11 opacity-95 drop-shadow-[0_6px_16px_rgba(6,13,24,0.65)] animasi-ayun-3d">
                <span class="h-1.5 w-1.5 rotate-45 bg-[#E4BFC5]/90"></span>
                <span class="h-px w-12 bg-gradient-to-l from-transparent via-[#E4BFC5]/60 to-[#DCE7F2]/40"></span>
            </div>

            {{-- Card Foto: Bingkai Galeri Porselen Berlapis (Offset Double Frame + Mat Editorial) --}}
            @if ($adaFotoPembuka)
                <div data-gsap="potret" class="relative mx-auto max-w-[356px] px-2.5 py-2.5">
                    {{-- Lapisan Garis Bingkai Offset Perak-Porselen & Blush di Belakang Foto --}}
                    <div aria-hidden="true"
                        class="pointer-events-none absolute top-0 left-0 right-5 bottom-5 rounded-[1.5rem] border border-[#DCE7F2]/35">
                        <span class="absolute -top-[3px] left-6 h-1.5 w-1.5 rotate-45 bg-[#DCE7F2]/80"></span>
                    </div>
                    <div aria-hidden="true"
                        class="pointer-events-none absolute top-5 left-5 right-0 bottom-0 rounded-[1.5rem] border border-[#E4BFC5]/55">
                        <span class="absolute -bottom-[3px] right-6 h-1.5 w-1.5 rotate-45 bg-[#E4BFC5]"></span>
                    </div>

                    {{-- Kartu Passe-Partout Porselen --}}
                    <figure
                        class="relative z-10 rounded-[1.45rem] border border-white/90 bg-gradient-to-b from-[#FFFFFF] via-[#FAFDFE] to-[#EEF4FA] p-2.5 pb-3.5 shadow-[0_28px_56px_-16px_rgba(4,10,20,0.88)] kartu-3d">
                        <div class="relative overflow-hidden rounded-[1.05rem] bg-[#16263A] ring-1 ring-[#1D2F47]/10">
                            <img src="{{ $urlFotoPembuka }}"
                                alt="{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                data-gsap-scrub="foto" loading="lazy" decoding="async"
                                class="w-full aspect-[16/10.5] object-cover object-[50%_20%]">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                style="background: linear-gradient(180deg, rgba(25,43,64,0.04) 0%, rgba(25,43,64,0) 62%, rgba(25,43,64,0.28) 100%);">
                            </div>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute inset-2 rounded-[0.75rem] border border-white/45"></span>
                        </div>

                        {{-- Pita Keterangan Editorial di Bawah Mat Porselen --}}
                        <figcaption class="pt-3 px-1.5 flex items-center justify-between gap-3 text-[#1D2F47]">
                            <span data-gsap="kiri"
                                class="inline-flex items-baseline gap-1 font-serif text-[13px] font-bold tracking-[0.16em] leading-none">
                                <span>{{ $undangan->inisialPria() }}</span>
                                <span class="font-kaligrafi text-base font-normal text-[#B36B78]">&amp;</span>
                                <span>{{ $undangan->inisialWanita() }}</span>
                            </span>

                            <span aria-hidden="true" class="flex-1 flex items-center gap-1.5">
                                <span class="h-px flex-1 bg-gradient-to-r from-[#8DA2BC]/60 to-[#D9A7AE]/75"></span>
                                <span class="h-1.5 w-1.5 rotate-45 bg-[#C4838E]"></span>
                                <span class="h-px flex-1 bg-gradient-to-l from-[#8DA2BC]/60 to-[#D9A7AE]/75"></span>
                            </span>

                            <span data-gsap="kanan"
                                class="text-[9.5px] font-bold uppercase tracking-[0.22em] text-[#465E7C] tabular-nums leading-none">
                                {{ $tanggalTitik }}
                            </span>
                        </figcaption>
                    </figure>
                </div>
            @else
                {{-- Segel Monogram Ringkas Saat Mode Tanpa Foto --}}
                <div data-gsap="mekar" class="flex items-center justify-center gap-3 pb-1">
                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#E4BFC5]/70"></span>
                    <div
                        class="inline-flex items-center gap-2.5 rounded-full border border-[#E4BFC5]/65 bg-[#152438]/75 px-5 py-1.5 shadow-[0_10px_24px_-8px_rgba(4,10,20,0.75)]">
                        <span data-gsap="kiri" class="font-serif text-lg font-bold tracking-[0.14em] text-white leading-none">
                            {{ $undangan->inisialPria() }}
                        </span>
                        <span aria-hidden="true" class="font-kaligrafi text-lg text-[#E4BFC5] leading-none pt-0.5">&amp;</span>
                        <span data-gsap="kanan" class="font-serif text-lg font-bold tracking-[0.14em] text-white leading-none">
                            {{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#E4BFC5]/70"></span>
                </div>
            @endif

            {{-- Blok Kata-Kata & Ayat Editorial Terbuka di Atas Beludru Nila --}}
            @if ($isiKutipanAyat !== '')
                <div class="relative {{ $adaFotoPembuka ? 'pt-7' : 'pt-6' }} px-4 text-center">
                    {{-- Aksen Tanda Petik Blush dengan Garis Halus --}}
                    <div data-gsap="mekar" aria-hidden="true" class="flex items-center justify-center gap-3 pb-2">
                        <span class="h-px w-12 bg-gradient-to-r from-transparent via-[#E4BFC5]/55 to-[#E4BFC5]/80"></span>
                        <span class="font-serif text-[2.45rem] leading-[0.6] text-[#E4BFC5] pt-2 select-none">&ldquo;</span>
                        <span class="h-px w-12 bg-gradient-to-l from-transparent via-[#E4BFC5]/55 to-[#E4BFC5]/80"></span>
                    </div>

                    {{-- Isi Ayat dengan Bingkai Garis Vertikal Halus Kiri-Kanan --}}
                    <div class="relative px-4 py-1.5">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute left-0 top-2 bottom-2 w-px bg-gradient-to-b from-transparent via-[#E4BFC5]/40 to-transparent"></span>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute right-0 top-2 bottom-2 w-px bg-gradient-to-b from-transparent via-[#E4BFC5]/40 to-transparent"></span>

                        <blockquote data-gsap="teks" data-gsap-delay="0.06"
                            class="font-serif italic text-[14.5px] sm:text-[15.5px] leading-[1.9] tracking-[0.01em] text-[#F4F8FC]/95 max-w-[322px] mx-auto">
                            {{ $isiKutipanAyat }}
                        </blockquote>
                    </div>

                    {{-- Sumber Ayat & Ukiran Filigree Penutup --}}
                    <div data-gsap="garis" class="flex flex-col items-center gap-3 pt-4">
                        <div class="inline-flex items-center gap-2.5">
                            <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#E4BFC5]/75"></span>
                            <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#E4BFC5]"></span>
                            <p class="text-[9.5px] font-bold uppercase tracking-[0.28em] text-[#E4BFC5]">
                                {{ $sumberKutipanAyat ?: $undangan->teksKustom('label_ayat_pembuka', 'Doa & Ikatan Suci') }}
                            </p>
                            <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#E4BFC5]"></span>
                            <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#E4BFC5]/75"></span>
                        </div>

                        <img src="{{ $asetNila['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                            class="w-40 sm:w-44 opacity-90 drop-shadow-[0_4px_12px_rgba(6,13,24,0.55)]">
                    </div>
                </div>
            @endif
        </div>

        {{-- Transisi Lengkung Kubah Halus Menyambung ke Panggung Terang Mempelai --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-20 leading-none">
            <svg viewBox="0 0 480 34" preserveAspectRatio="none" class="block w-full h-7 sm:h-8">
                <path d="M0 34 L0 26 Q120 26 180 14 Q240 2 300 14 Q360 26 480 26 L480 34 Z" fill="#E3EDF6" />
                <path d="M0 26 Q120 26 180 14 Q240 2 300 14 Q360 26 480 26" fill="none" stroke="#D9A7AE"
                    stroke-width="1.5" />
                <path d="M0 22 Q120 22 180 10 Q240 -2 300 10 Q360 22 480 22" fill="none" stroke="#B8C7D9"
                    stroke-width="0.7" opacity="0.55" />
            </svg>
        </div>
    </section>
@endif

{{-- Mempelai: Panggung Kartus Porselen Toile de Jouy & Bunga Nila-Blush --}}
<section data-layout-mempelai="nila"
    class="relative -mt-px pt-0 pb-16 px-5 text-[#1D2F47] overflow-hidden"
    style="background: linear-gradient(180deg, #E3EDF6 0%, rgba(235,242,249,0.72) 14%, rgba(244,248,252,0.56) 52%, rgba(220,231,242,0.78) 90%, #DCE7F2 100%);">
    {{-- SVG ClipPath Kartus Porselen Bertakik (selaras dengan bingkai video hero Jawa Nila) --}}
    <svg aria-hidden="true" class="absolute w-0 h-0 overflow-hidden pointer-events-none" focusable="false">
        <defs>
            <clipPath id="nila-kartus-clip" clipPathUnits="objectBoundingBox">
                <path d="M 0.5,0.015 C 0.66,0.015 0.77,0.055 0.83,0.115 C 0.86,0.145 0.91,0.165 0.94,0.225 C 0.96,0.265 0.945,0.34 0.945,0.41 C 0.945,0.46 0.985,0.5 0.985,0.5 C 0.985,0.5 0.945,0.54 0.945,0.59 C 0.945,0.66 0.96,0.735 0.94,0.775 C 0.91,0.835 0.86,0.855 0.83,0.885 C 0.77,0.945 0.66,0.985 0.5,0.985 C 0.34,0.985 0.23,0.945 0.17,0.885 C 0.14,0.855 0.09,0.835 0.06,0.775 C 0.04,0.735 0.055,0.66 0.055,0.59 C 0.055,0.54 0.015,0.5 0.015,0.5 C 0.015,0.5 0.055,0.46 0.055,0.41 C 0.055,0.34 0.04,0.265 0.06,0.225 C 0.09,0.165 0.14,0.145 0.17,0.115 C 0.23,0.055 0.34,0.015 0.5,0.015 Z" />
            </clipPath>
        </defs>
    </svg>

    {{-- Pola Batik Kawung Pesisiran Biru-Putih Memudar Mulus dari Tepi Atas --}}
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-0 z-0 opacity-[0.18] nila-kawung-terang"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%);">
    </div>

    {{-- Aksen Mawar Cat Air Nila-Blush Organik di Sudut Kiri-Kanan (Masuk Halus saat Scroll) --}}
    <div data-gsap="kiri" data-gsap-delay="0.1" aria-hidden="true"
        class="pointer-events-none absolute top-2 left-0 z-0 w-24 sm:w-28">
        <img src="{{ $asetNila['bungaSudut'] }}" alt="" loading="lazy" decoding="async"
            class="w-full opacity-40">
    </div>
    <div data-gsap="kanan" data-gsap-delay="0.1" aria-hidden="true"
        class="pointer-events-none absolute top-2 right-0 z-0 w-24 sm:w-28">
        <img src="{{ $asetNila['bungaSudut'] }}" alt="" loading="lazy" decoding="async"
            class="w-full -scale-x-100 opacity-40">
    </div>

    <div class="relative z-10 mx-auto max-w-[404px] pt-8 space-y-7">
        <div class="text-center space-y-2.5 px-2">
            <div data-gsap="turun">
                <img src="{{ $asetNila['gunungan'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-10 mx-auto opacity-90 drop-shadow-xs animasi-ayun-3d">
            </div>
            <div data-gsap="turun" class="inline-flex items-center gap-2 rounded-full border border-[#8DA2BC]/65 bg-white/90 px-4 py-1 shadow-xs">
                <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#C4838E]"></span>
                <p class="text-[9.5px] font-bold uppercase tracking-[0.32em] text-[#2A415E]">
                    The Bride &amp; Groom
                </p>
                <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#C4838E]"></span>
            </div>

            <h2 data-gsap="naik"
                class="font-kaligrafi text-[2.4rem] sm:text-[2.6rem] leading-[1.12] tracking-[0.01em] text-[#1D2F47]">
                {{ $undangan->teksKustom('judul_mempelai', 'We Are Getting Married!') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.08" class="text-xs text-[#31455E] leading-relaxed max-w-[312px] mx-auto">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan upacara pernikahan putra-putri kami:') }}
            </p>
            <div data-gsap="garis" aria-hidden="true" class="flex justify-center pt-1">
                <img src="{{ $asetNila['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                    class="w-36 opacity-75">
            </div>
        </div>

        @php
            $daftarMempelaiNila = [
                [
                    'nomor' => '01',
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
                    'nomor' => '02',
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

        @foreach ($daftarMempelaiNila as $m)
            <article data-gsap="kartu"
                class="group relative rounded-[2.25rem] border border-[#8DA2BC]/80 bg-white/95 p-2 text-[#1D2F47] shadow-[0_24px_54px_-20px_rgba(29,47,71,0.24)] kartu-3d">
                <div
                    class="relative rounded-[1.75rem] border border-[#D9A7AE]/65 bg-gradient-to-b from-white via-[#FAFDFE] to-[#F0F5FA] overflow-hidden">
                    {{-- Aksen Ukiran Sudut Perak-Nila Ringan di Bagian Atas Kartu --}}
                    <div data-gsap="mekar" data-gsap-delay="0.14" aria-hidden="true"
                        class="pointer-events-none absolute top-2.5 left-2.5 w-11">
                        <img src="{{ $asetNila['sudutEmas'] }}" alt="" loading="lazy" decoding="async"
                            class="w-full opacity-45">
                    </div>
                    <div data-gsap="mekar" data-gsap-delay="0.14" aria-hidden="true"
                        class="pointer-events-none absolute top-2.5 right-2.5 w-11">
                        <img src="{{ $asetNila['sudutEmas'] }}" alt="" loading="lazy" decoding="async"
                            class="w-full -scale-x-100 opacity-45">
                    </div>

                    {{-- Pita Label Atas Bersih & Seimbang --}}
                    <div class="relative z-10 pt-5 pb-3 flex flex-col items-center">
                        <span
                            class="inline-flex items-center gap-2 rounded-full bg-[#EAF1F7]/90 border border-[#8DA2BC]/55 px-3.5 py-1 text-[8.5px] font-bold uppercase tracking-[0.26em] text-[#2A415E]">
                            <span class="text-[#B36B78]">{{ $m['nomor'] }}</span>
                            <span aria-hidden="true" class="h-1 w-1 rounded-full bg-[#C4838E]"></span>
                            <span>{{ $m['labelInggris'] }} &middot; {{ $m['peran'] }}</span>
                        </span>
                    </div>

                    {{-- Potret Kartus Porselen Bertakik dengan Karangan Anggrek Blush-Nila --}}
                    <div class="relative z-10 px-6 pt-2 pb-2 flex justify-center">
                        <div class="relative w-[244px] sm:w-[258px] aspect-[3/3.8]">
                            <div data-gsap="potret" class="relative w-full h-full">
                                {{-- Garis Bingkai Ganda Kartus Porselen (SVG Identik Video Hero) --}}
                                <svg aria-hidden="true" viewBox="0 0 300 380" preserveAspectRatio="none"
                                    class="pointer-events-none absolute -inset-2.5 w-[calc(100%+20px)] h-[calc(100%+20px)] z-20 drop-shadow-[0_6px_14px_rgba(29,47,71,0.16)]">
                                    <path d="M 150,6 C 198,6 231,21 249,44 C 258,55 273,63 282,86 C 288,101 283,129 283,156 C 283,175 295,190 295,190 C 295,190 283,205 283,224 C 283,251 288,279 282,294 C 273,317 258,325 249,336 C 231,359 198,374 150,374 C 102,374 69,359 51,336 C 42,325 27,317 18,294 C 12,279 17,251 17,224 C 17,205 5,190 5,190 C 5,190 17,175 17,156 C 17,129 12,101 18,86 C 27,63 42,55 51,44 C 69,21 102,6 150,6 Z"
                                        fill="none" stroke="#7E95B3" stroke-width="2.2" />
                                    <path d="M 150,15 C 193,15 223,29 240,50 C 248,60 262,67 270,88 C 276,102 271,129 271,155 C 271,173 283,190 283,190 C 283,190 271,207 271,225 C 271,251 276,278 270,292 C 262,313 248,320 240,330 C 223,351 193,365 150,365 C 107,365 77,351 60,330 C 52,320 38,313 30,292 C 24,278 29,251 29,225 C 29,207 17,190 17,190 C 17,190 29,173 29,155 C 29,129 24,102 30,88 C 38,67 52,60 60,50 C 77,29 107,15 150,15 Z"
                                        fill="none" stroke="#D9A7AE" stroke-width="1.25" stroke-dasharray="4 3" />
                                </svg>

                                {{-- Isi Foto di Dalam ClipPath Kartus --}}
                                <div class="relative w-full h-full bg-[#DCE7F2] shadow-[0_18px_36px_-14px_rgba(29,47,71,0.38)]"
                                    style="-webkit-clip-path: url(#nila-kartus-clip); clip-path: url(#nila-kartus-clip);">
                                    @if (!$tanpaFoto && $m['foto'])
                                        <div data-gsap-scrub="foto" class="w-full h-full">
                                            <img src="{{ $m['foto'] }}" alt="{{ $m['lengkap'] }}" loading="lazy"
                                                decoding="async"
                                                class="w-full h-full object-cover object-[50%_14%] scale-[1.03] group-hover:scale-[1.07] transition duration-700">
                                        </div>
                                    @else
                                        <div
                                            class="relative w-full h-full flex flex-col items-center justify-center gap-2 bg-gradient-to-b from-[#2D4766] via-[#1D2F47] to-[#132133] text-[#F6F9FC]">
                                            <span class="text-[9px] font-semibold uppercase tracking-[0.3em] text-[#E4BFC5]">
                                                {{ $m['labelInggris'] }}
                                            </span>
                                            <span class="font-serif text-6xl font-semibold leading-none">
                                                {{ $m['inisial'] }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Karangan Anggrek Blush & Delphinium Nila Mekar Halus dari Bawah (Terpisah dari Transform Potret) --}}
                            <div data-gsap="bunga-mekar" data-gsap-delay="0.12" aria-hidden="true"
                                class="pointer-events-none absolute -bottom-7 -inset-x-7 z-30 w-[calc(100%+56px)] max-w-none origin-bottom">
                                <img src="{{ $asetNila['anggrekBawah'] }}" alt="" loading="lazy" decoding="async"
                                    class="block w-full nila-anggrek-ayun drop-shadow-[0_6px_12px_rgba(29,47,71,0.16)]">
                            </div>
                        </div>
                    </div>

                    {{-- Biodata Porselen Editorial --}}
                    <div data-gsap="{{ $m['arah'] }}" class="relative z-30 px-5 pt-9 pb-7 text-center space-y-3">
                        <div class="space-y-1">
                            <p class="font-kaligrafi text-[2.75rem] sm:text-[3rem] text-[#1D2F47] leading-[1.04]">
                                {{ $m['panggilan'] }}
                            </p>
                            <h3 class="font-serif text-[1.02rem] sm:text-[1.08rem] font-bold text-[#2A415E] leading-snug">
                                {{ $m['lengkap'] }}
                            </h3>
                        </div>

                        @if ($m['ayah'] || $m['ibu'])
                            <div class="mx-auto max-w-[304px] rounded-2xl bg-white/90 border border-[#8DA2BC]/45 px-4 py-3 shadow-xs space-y-1">
                                <p class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#B36B78]">
                                    {{ $m['labelOrtu'] }}
                                </p>
                                <p class="text-[11.5px] sm:text-xs font-medium text-[#2A415E] leading-relaxed">
                                    {{ $m['ayah'] }} &amp; {{ $m['ibu'] }}
                                </p>
                            </div>
                        @endif

                        @if ($m['instagram'] !== '')
                            <div class="pt-0.5">
                                <a href="https://instagram.com/{{ $m['instagram'] }}" target="_blank" rel="noopener"
                                    class="inline-flex items-center gap-1.5 rounded-full bg-[#1D2F47] border border-[#D9A7AE]/75 px-4 py-1.5 text-[11px] font-medium text-[#F6F9FC] shadow-sm hover:bg-[#152438] active:scale-95 transition">
                                    <svg class="w-3.5 h-3.5 text-[#E4BFC5]" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                        <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                                    </svg>
                                    <span>{{ $m['instagram'] }}</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </article>

            @if ($loop->first)
                <div class="relative flex items-center justify-center py-3" aria-hidden="true">
                    <img src="{{ $asetNila['jogloToile'] }}" alt="" loading="lazy" decoding="async"
                        class="pointer-events-none absolute w-56 opacity-[0.14]">
                    <div class="relative z-10 flex items-center justify-center gap-3.5 w-full">
                        <span data-gsap="garis" class="h-px flex-1 max-w-[96px] bg-gradient-to-r from-transparent via-[#8DA2BC] to-[#C4838E]"></span>
                        <div data-gsap="mekar" class="relative flex items-center justify-center w-12 h-12 rounded-full bg-white border border-[#8DA2BC]/80 ring-4 ring-[#D9A7AE]/25 shadow-md">
                            <span class="font-kaligrafi text-2xl text-[#1D2F47] leading-none pt-0.5">&amp;</span>
                        </div>
                        <span data-gsap="garis" class="h-px flex-1 max-w-[96px] bg-gradient-to-l from-transparent via-[#8DA2BC] to-[#C4838E]"></span>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    @php
        $bawahSlideshowGelap = ($undangan->fiturAktif('hitung_mundur') && $acaraPertama && $isoTarget)
            || ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty());
    @endphp
    <div data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
        class="relative h-80 sm:h-[22rem] w-full overflow-hidden bg-[#DCE7F2]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Momen Bahagia {{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                loading="lazy" decoding="async"
                class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-[50%_26%]"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: {{ $bawahSlideshowGelap
                ? 'linear-gradient(180deg, #DCE7F2 0%, rgba(220,231,242,0.42) 11%, rgba(27,46,69,0) 24%, rgba(27,46,69,0) 72%, rgba(27,46,69,0.58) 88%, #1B2E45 100%)'
                : 'linear-gradient(180deg, #DCE7F2 0%, rgba(220,231,242,0.42) 11%, rgba(29,47,71,0) 24%, rgba(29,47,71,0) 74%, rgba(234,241,247,0.52) 89%, #EAF1F7 100%)' }};">
        </div>
    </div>
@endif

@if ($undangan->fiturAktif('hitung_mundur') && $acaraPertama && $isoTarget)
    {{-- Save The Date: Empat Ubin Keramik Porselen di Atas Panggung Biru Nila Tua (Menyambung ke Rangkaian Acara) --}}
    <section data-layout-countdown="nila" x-data="{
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
        class="relative -mt-px bg-[#1B2E45] shadow-[0_0_0_2px_#1B2E45] text-[#F6F9FC] px-6 pt-12 pb-16 text-center overflow-hidden">
        {{-- Pola Kawung Nila Gelap & Pendar Blush-Perak Halus --}}
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-0 opacity-[0.12] nila-kawung-pola"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 18%, rgba(0,0,0,0.92) 82%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 18%, rgba(0,0,0,0.92) 82%, transparent 100%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
            style="background: radial-gradient(ellipse 76% 58% at 50% 48%, rgba(217,167,174,0.16) 0%, rgba(141,162,188,0.09) 48%, transparent 74%);">
        </div>

        <div class="relative z-10 max-w-md mx-auto space-y-5">
            <img src="{{ $asetNila['gunungan'] }}" alt="" data-gsap="turun" loading="lazy"
                decoding="async" class="w-12 mx-auto drop-shadow-[0_6px_14px_rgba(6,13,24,0.6)] animasi-ayun-3d">

            <div data-gsap="naik" class="space-y-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#E4BFC5]/80"></span>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#E4BFC5]">
                        Menuju Hari Bahagia
                    </p>
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#E4BFC5]/80"></span>
                </div>
                <h2 class="font-kaligrafi text-[2.25rem] sm:text-[2.5rem] tracking-[0.02em] text-white drop-shadow-[0_4px_14px_rgba(6,13,24,0.55)] leading-tight">
                    {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}</h2>
            </div>

            {{-- 4 Ubin Porselen Keraton dengan Stud Intan Blush --}}
            <div class="grid grid-cols-4 gap-2 sm:gap-2.5 pt-1 panggung-3d">
                @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                    <div data-gsap="mekar" data-gsap-delay="{{ number_format($loop->index * 0.07, 2, '.', '') }}"
                        class="relative rounded-2xl bg-white border-2 border-[#B8C7D9]/85 p-1 shadow-[0_18px_36px_-14px_rgba(4,10,20,0.75)]">
                        <div class="relative rounded-xl border border-[#D9A7AE]/70 bg-gradient-to-b from-[#FAFDFE] to-[#EEF4F9] py-3.5 px-1">
                            <span aria-hidden="true" class="absolute top-1 left-1 w-1 h-1 rotate-45 bg-[#C4838E]"></span>
                            <span aria-hidden="true" class="absolute top-1 right-1 w-1 h-1 rotate-45 bg-[#C4838E]"></span>
                            <div class="font-serif text-2xl sm:text-[1.85rem] font-bold leading-none text-[#1D2F47] tabular-nums"
                                x-text="{{ $var }}"
                                x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                                00</div>
                            <span aria-hidden="true" class="mx-auto my-1.5 block h-px w-5 bg-[#8DA2BC]/70"></span>
                            <div class="text-[8.5px] uppercase tracking-[0.22em] font-bold text-[#B36B78]">
                                {{ $label }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <p data-gsap="teks" class="text-xs text-[#DCE7F2]/90 max-w-xs mx-auto leading-relaxed pt-1">
                {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Merupakan kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.') }}
            </p>

            @if ($googleCalUrl)
                <div data-gsap="mekar" data-gsap-delay="0.06" class="pt-1">
                    <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                        class="nila-tombol-porselen inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs sm:text-sm font-semibold transition">
                        <svg class="w-4 h-4 text-[#B36B78]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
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
            {{-- Transisi Kubah Porselen Nila (Busur Parabola Halus Berlis Blush-Rose & Perak) --}}
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-20 leading-none">
                <svg viewBox="0 0 480 42" preserveAspectRatio="none" class="block w-full h-9 sm:h-10">
                    <path d="M0 42 L0 36 Q240 -6 480 36 L480 42 Z" fill="#F7FAFD" />
                    <path d="M0 36 Q240 -6 480 36" fill="none" stroke="#D9A7AE" stroke-width="1.9" />
                    <path d="M0 31 Q240 -10 480 31" fill="none" stroke="#B8C7D9" stroke-width="0.9" opacity="0.65" />
                    <circle cx="152" cy="18" r="2.2" fill="#E4BFC5" />
                    <circle cx="240" cy="15" r="3" fill="#1B2E45" stroke="#E4BFC5" stroke-width="1.3" />
                    <circle cx="328" cy="18" r="2.2" fill="#E4BFC5" />
                </svg>
            </div>
        @endif
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    {{-- Rangkaian Acara: Kartu Lengkung Kubah Porselen di Atas Panggung Porselen Nila Cerah --}}
    <section data-layout-acara="nila"
        class="relative -mt-px bg-gradient-to-b from-[#F7FAFD] via-[#F0F6FB] to-[#E6EFF7] border-b border-[#8DA2BC]/55 px-5 pt-9 pb-16 overflow-hidden text-[#1D2F47]">
        <svg aria-hidden="true" class="pointer-events-none absolute inset-0 w-full h-full opacity-[0.08]"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 10%, rgba(0,0,0,0.92) 90%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 10%, rgba(0,0,0,0.92) 90%, transparent 100%);">
            <defs>
                <pattern id="nila-acara-kawung" width="52" height="52" patternUnits="userSpaceOnUse">
                    <path d="M26 0 L52 26 L26 52 L0 26 Z" fill="none" stroke="#5E7A9E" stroke-width="0.6" opacity="0.55" />
                    <circle cx="26" cy="26" r="14.5" fill="none" stroke="#2B466B" stroke-width="0.9" />
                    <circle cx="0" cy="0" r="14.5" fill="none" stroke="#2B466B" stroke-width="0.8" />
                    <circle cx="52" cy="0" r="14.5" fill="none" stroke="#2B466B" stroke-width="0.8" />
                    <circle cx="0" cy="52" r="14.5" fill="none" stroke="#2B466B" stroke-width="0.8" />
                    <circle cx="52" cy="52" r="14.5" fill="none" stroke="#2B466B" stroke-width="0.8" />
                    <circle cx="26" cy="26" r="2.4" fill="#B36B78" opacity="0.65" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#nila-acara-kawung)" />
        </svg>
        <img src="{{ $asetNila['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-0 left-0 w-24 opacity-45">
        <img src="{{ $asetNila['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-0 right-0 w-24 -scale-x-100 opacity-45">

        <div class="relative z-10 mx-auto max-w-[404px] space-y-8">
            <div class="text-center space-y-2">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C98D98]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#8A5160]">
                        Waktu &amp; Tempat
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C98D98]"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.3rem] sm:text-[2.5rem] tracking-[0.02em] text-[#1B2E45] leading-tight">
                    {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}
                </h2>
                <div data-gsap="garis" aria-hidden="true" class="flex justify-center">
                    <img src="{{ $asetNila['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                        class="w-36 sm:w-40 opacity-85">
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
                    @endphp

                    <article data-gsap="kartu"
                        class="relative rounded-t-[9.5rem] rounded-b-[1.85rem] border-2 border-[#8DA2BC]/85 bg-white p-2 text-[#1D2F47] shadow-[0_20px_44px_-16px_rgba(27,46,69,0.22)] overflow-hidden kartu-3d">
                        {{-- Bingkai Dalam Ganda Dua-Nada: Kubah Beludru Nila Gelap + Badan Porselen Cerah --}}
                        <div
                            class="relative rounded-t-[9rem] rounded-b-[1.45rem] border border-[#D9A7AE]/75 bg-gradient-to-b from-[#FAFDFE] via-[#F5F9FD] to-[#ECF3F9] text-center overflow-hidden">
                            {{-- Kubah Atas Beludru Nila Gelap dengan Ukiran Gebyok & Kaligrafi Putih --}}
                            <div
                                class="relative bg-gradient-to-b from-[#2E486B] via-[#1F344F] to-[#16273C] px-6 pt-10 pb-14 text-white overflow-hidden">
                                <img src="{{ $asetNila['mahkotaGebyok'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="pointer-events-none absolute inset-x-0 top-0 w-full h-36 object-cover object-top opacity-25 mix-blend-screen">
                                <div aria-hidden="true"
                                    class="pointer-events-none absolute inset-0 opacity-[0.14] nila-kawung-pola"></div>
                                <div aria-hidden="true"
                                    class="pointer-events-none absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-[#E4BFC5]/80 to-transparent">
                                </div>

                                <div class="relative z-10 space-y-2.5">
                                    <div data-gsap="turun" class="flex justify-center">
                                        <span
                                            class="inline-flex items-center gap-2 rounded-full bg-white/10 backdrop-blur-xs border border-[#E4BFC5]/65 px-4 py-1 text-[9px] font-bold uppercase tracking-[0.28em] text-[#F6E2E6]">
                                            <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#E4BFC5]"></span>
                                            <span>Acara {{ $nomorAcara }}</span>
                                            <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#E4BFC5]"></span>
                                        </span>
                                    </div>

                                    <h3 data-gsap="mekar"
                                        class="font-kaligrafi text-[2.25rem] sm:text-[2.45rem] leading-[1.14] text-white drop-shadow-[0_3px_12px_rgba(8,15,26,0.55)] px-1">
                                        {{ $acara->nama_acara }}
                                    </h3>
                                </div>
                            </div>

                            {{-- Jembatan Penanggalan 3D (Menjembatani Kubah Nila & Badan Porselen) --}}
                            <div data-gsap="naik" class="relative z-20 -mt-9 px-4">
                                <div
                                    class="mx-auto max-w-[316px] rounded-2xl bg-white border-2 border-[#D9A7AE]/85 px-3 py-2.5 shadow-[0_16px_32px_-12px_rgba(19,33,51,0.34)]">
                                    <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-2">
                                        <div class="border-y border-[#8DA2BC]/45 py-1.5 text-center">
                                            <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-[#1D2F47]">
                                                {{ $hariAcara }}
                                            </p>
                                        </div>

                                        <div
                                            class="flex flex-col items-center justify-center rounded-xl bg-gradient-to-b from-[#2A4261] to-[#17283E] border border-[#D9A7AE]/80 px-4 py-2 shadow-inner">
                                            <span
                                                class="font-serif text-3xl sm:text-4xl font-bold leading-none text-white tabular-nums">
                                                {{ $tanggalAngka }}
                                            </span>
                                        </div>

                                        <div class="border-y border-[#8DA2BC]/45 py-1.5 text-center">
                                            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#1D2F47] leading-tight">
                                                {{ $bulanAcara }}
                                            </p>
                                            <p class="text-[9.5px] font-bold tracking-[0.22em] text-[#B36B78] mt-0.5 tabular-nums">
                                                {{ $tahunAcara }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Badan Porselen Cerah: Jam, Siluet Joglo, Lokasi & Maps --}}
                            <div class="relative px-5 sm:px-6 pt-5 pb-7 space-y-4 overflow-hidden">
                                <div aria-hidden="true"
                                    class="pointer-events-none absolute inset-x-0 bottom-12 flex justify-center">
                                    <img src="{{ $asetNila['jogloToile'] }}" alt="" loading="lazy" decoding="async"
                                        class="w-full max-w-[300px] opacity-[0.14]">
                                </div>
                                <img src="{{ $asetNila['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="pointer-events-none absolute bottom-2 left-2 w-10 -scale-y-100 opacity-40">
                                <img src="{{ $asetNila['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="pointer-events-none absolute bottom-2 right-2 w-10 -scale-x-100 -scale-y-100 opacity-40">

                                {{-- Kapsul Waktu Acara --}}
                                <div data-gsap="turun" class="relative z-10 flex justify-center">
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full bg-[#EAF1F7] border border-[#8DA2BC]/65 px-4 py-1 text-[11px] font-bold text-[#1D2F47] shadow-xs">
                                        <svg class="w-3.5 h-3.5 text-[#B36B78] shrink-0" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="10" />
                                            <polyline points="12 6 12 12 16 14" />
                                        </svg>
                                        <span>
                                            {{ substr($acara->waktu_mulai, 0, 5) }}
                                            @if ($acara->waktu_selesai)
                                                &ndash; {{ substr($acara->waktu_selesai, 0, 5) }}
                                            @else
                                                &ndash; Selesai
                                            @endif
                                            {{ $acara->zona_waktu }}
                                        </span>
                                    </span>
                                </div>

                                {{-- Ukiran Filigree Pemisah --}}
                                <div data-gsap="garis" aria-hidden="true" class="relative z-10 flex justify-center">
                                    <img src="{{ $asetNila['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                                        class="w-36 opacity-80">
                                </div>

                                {{-- Lokasi & Alamat --}}
                                <div class="relative z-10 space-y-1.5 px-1">
                                    <div class="flex justify-center text-[#B36B78]">
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                        </svg>
                                    </div>
                                    <p data-gsap="naik"
                                        class="font-serif text-[1.06rem] sm:text-[1.12rem] font-bold text-[#1D2F47] leading-snug">
                                        {{ $acara->nama_tempat }}
                                    </p>
                                    <p data-gsap="teks" data-gsap-delay="0.06"
                                        class="text-xs text-[#31455E] leading-relaxed max-w-[290px] mx-auto">
                                        {{ $acara->alamat_lengkap }}
                                    </p>
                                </div>

                                @if ($acara->link_maps)
                                    <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-1.5">
                                        <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                            class="nila-tombol-utama inline-flex w-full items-center justify-center gap-2 rounded-full px-5 py-2.5 text-xs font-semibold tracking-wide ring-1 ring-[#D9A7AE]/65 shadow-[0_12px_24px_-10px_rgba(29,47,71,0.55)] transition active:scale-[0.98]">
                                            <svg class="w-3.5 h-3.5 text-[#E4BFC5]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                            </svg>
                                            <span>Buka Google Maps</span>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif

@if ($adaDressCode || (!empty($live['aktif']) && !empty($live['link'])))
    <section class="relative py-12 px-5 space-y-6">
        @if ($adaDressCode)
            <div data-section-dress-code="nila" data-gsap="kartu"
                class="relative rounded-[22px] border-[3px] border-[#8DA2BC] bg-[#FAFDFE]/96 px-6 py-9 text-center text-[#1D2F47] shadow-xl space-y-4 overflow-hidden kartu-3d">
                <img src="{{ $asetNila['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-0 left-0 w-18 opacity-55">
                <img src="{{ $asetNila['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-0 right-0 w-18 -scale-x-100 opacity-55">
                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[1.95rem] sm:text-[2.15rem] text-[#1D2F47] leading-tight">
                    Dress Code</h2>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 text-xs sm:text-sm text-[#31455E] leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="relative z-10 flex items-center justify-center gap-3.5 pt-2">
                        @foreach ($dressCodeWarna as $hexWarna)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                title="{{ $hexWarna }}"
                                class="h-11 w-11 rounded-full ring-2 ring-white shadow-[0_6px_14px_rgba(29,47,71,0.24)] border border-[#8DA2BC]/60"
                                style="background-color: {{ $hexWarna }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="relative overflow-hidden rounded-[22px] border-[3px] border-[#8DA2BC] bg-[#FAFDFE]/96 px-6 py-9 text-center text-[#1D2F47] shadow-xl space-y-3 kartu-3d">
                <img src="{{ $asetNila['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 left-2 w-12 opacity-45">
                <img src="{{ $asetNila['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 right-2 w-12 -scale-x-100 opacity-45">
                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[1.95rem] sm:text-[2.15rem] text-[#1D2F47] leading-tight">
                    Live Streaming</h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="relative z-10 text-xs sm:text-sm text-[#31455E] leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-2">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="nila-tombol-utama inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-semibold transition">
                        <svg class="w-4 h-4 text-[#E4BFC5]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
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

{{-- Our Love Story: Editorial Lookbook Bergeser dengan Plakat Nila & Porselen Saling Bertumpang (Magazine Spread) --}}
@if ($undangan->fiturAktif('cerita_cinta') && !empty($ceritaList))
    @php
        $romawiBab = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $totalBabCerita = count($ceritaList);
    @endphp
    <section
        data-layout-cerita="nila"
        class="relative py-16 px-5 text-[#1D2F47] overflow-hidden"
        style="background: linear-gradient(180deg, rgba(232,241,248,0.68) 0%, rgba(244,248,252,0.50) 48%, rgba(220,232,244,0.72) 100%);"
    >
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 top-0 h-2.5 opacity-65 border-b border-[#8DA2BC]/45"
            style="background-image: url('{{ $asetNila['lisNila'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
        </div>

        {{-- Pola Batik Kawung Pesisiran & Mawar Cat Air Sudut --}}
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-[0.20] nila-kawung-terang"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%);">
        </div>
        <div data-gsap="kiri" aria-hidden="true" class="pointer-events-none absolute top-3 left-0 z-0 w-24 opacity-45">
            <img src="{{ $asetNila['bungaSudut'] }}" alt="" loading="lazy" decoding="async" class="w-full">
        </div>
        <div data-gsap="kanan" aria-hidden="true" class="pointer-events-none absolute top-3 right-0 z-0 w-24 opacity-45">
            <img src="{{ $asetNila['bungaSudut'] }}" alt="" loading="lazy" decoding="async" class="w-full -scale-x-100">
        </div>
        <div data-gsap="kiri" aria-hidden="true" class="pointer-events-none absolute bottom-0 left-0 z-0 w-24 opacity-45">
            <img src="{{ $asetNila['bungaSudut'] }}" alt="" loading="lazy" decoding="async" class="w-full -scale-y-100">
        </div>
        <div data-gsap="kanan" aria-hidden="true" class="pointer-events-none absolute bottom-0 right-0 z-0 w-24 opacity-45">
            <img src="{{ $asetNila['bungaSudut'] }}" alt="" loading="lazy" decoding="async" class="w-full -scale-x-100 -scale-y-100">
        </div>

        <div class="relative z-10 mx-auto max-w-[404px] space-y-10">
            {{-- Tajuk Editorial Majalah --}}
            <div data-scroll-scrub class="text-center space-y-2">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#8DA2BC]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#B36B78]">
                        {{ $undangan->teksKustom('judul_cerita', 'Our Love Story') }}
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#8DA2BC]"></span>
                </div>
                <h2 class="font-kaligrafi text-[2.55rem] sm:text-[2.8rem] leading-tight text-[#1D2F47]">
                    {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                </h2>
                <div data-gsap="garis" aria-hidden="true" class="flex justify-center pt-0.5">
                    <img src="{{ $asetNila['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                        class="w-36 opacity-75">
                </div>
            </div>

            {{-- Alur Garis Porselen-Blush Mengular dengan Kartu Dwirupa Nila & Porselen --}}
            <div data-alur-cerita class="relative pt-2 pb-4">
                <svg data-alur-svg aria-hidden="true" preserveAspectRatio="none"
                    class="pointer-events-none absolute inset-0 w-full h-full z-0 overflow-visible">
                    <defs>
                        <linearGradient id="nilaAlurGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#E4BFC5" />
                            <stop offset="38%" stop-color="#B36B78" />
                            <stop offset="72%" stop-color="#1B2E45" />
                            <stop offset="100%" stop-color="#8DA2BC" />
                        </linearGradient>
                    </defs>
                    <path data-alur-jejak fill="none" stroke="#8DA2BC" stroke-opacity="0.48" stroke-width="2"
                        stroke-dasharray="4 6" stroke-linecap="round" />
                    <path data-alur-pendar fill="none" stroke="#E4BFC5" stroke-opacity="0.58" stroke-width="7"
                        stroke-linecap="round" />
                    <path data-alur-garis fill="none" stroke="url(#nilaAlurGrad)" stroke-width="2.75"
                        stroke-linecap="round" />
                </svg>

                <div data-alur-penanda aria-hidden="true"
                    class="pointer-events-none absolute top-0 left-0 z-30 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300">
                    <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#E4BFC5]/80"></span>
                    <span
                        class="relative h-3 w-3 rotate-45 rounded-[2px] bg-[#FAFDFE] border-2 border-[#1B2E45] shadow-[0_0_16px_rgba(179,107,120,0.85)]"></span>
                </div>

                <div class="relative z-10 flex justify-center mb-10">
                    <span data-alur-mulai aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#1B2E45] border-2 border-[#E4BFC5] shadow-[0_0_0_5px_rgba(141,162,188,0.28)]">
                        <span class="h-1.5 w-1.5 rotate-45 bg-[#FAFDFE]"></span>
                    </span>
                </div>

                <div class="relative z-10 space-y-12">
                    @foreach ($ceritaList as $idx => $cerita)
                        @php
                            $urlFotoBab = !$tanpaFoto && !empty($cerita['foto'])
                                ? \App\Support\MediaPublik::url((string) $cerita['foto'])
                                : null;
                            $nomorDuaDigit = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                            $angkaRomawi = $romawiBab[$idx] ?? (string) ($idx + 1);
                            $ganjil = $idx % 2 === 0;
                        @endphp

                        <div data-alur-bab class="relative {{ $ganjil ? 'pl-11 sm:pl-12' : 'pr-11 sm:pr-12' }}">
                            <div data-alur-titik aria-hidden="true"
                                class="alur-titik absolute top-11 {{ $ganjil ? 'left-0' : 'right-0' }} z-20 flex h-8 w-8 items-center justify-center rounded-full bg-[#FAFDFE] border-2 border-[#8DA2BC] font-serif text-[10.5px] font-bold text-[#1B2E45] shadow-md">
                                {{ $angkaRomawi }}
                            </div>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-[59px] {{ $ganjil ? 'left-8 bg-gradient-to-r' : 'right-8 bg-gradient-to-l' }} z-10 h-[1.5px] w-3.5 sm:w-4 from-[#B36B78]/85 to-[#8DA2BC]/30"></span>

                            {{-- Kartu Porselen Dwirupa Nila (Ganjil: Nila Gelap Blush | Genap: Porselen Putih) --}}
                            <article data-alur-kartu
                                class="alur-kartu group relative rounded-[1.5rem] overflow-hidden shadow-[0_20px_44px_-16px_rgba(19,33,51,0.34)] kartu-3d {{ $ganjil
                                    ? 'bg-gradient-to-br from-[#233955] via-[#1B2E46] to-[#142336] text-[#F6F9FC] border border-[#D9A7AE]/70'
                                    : 'bg-white/98 text-[#1D2F47] border-2 border-[#8DA2BC]/80' }}">
                                @if ($urlFotoBab)
                                    <div data-gsap="potret" class="relative p-2.5 pb-0">
                                        <div class="relative overflow-hidden rounded-[1.1rem] border {{ $ganjil ? 'border-[#E4BFC5]/55 bg-[#112033]' : 'border-[#8DA2BC]/60 bg-[#1D2F47]' }}">
                                            <div data-gsap-scrub="foto" class="w-full">
                                                <img src="{{ $urlFotoBab }}" alt="{{ $cerita['judul'] ?? 'Cerita Cinta' }}"
                                                    loading="lazy" decoding="async"
                                                    class="w-full aspect-[16/10] object-cover object-[50%_22%] group-hover:scale-[1.04] transition duration-700">
                                            </div>
                                            <span
                                                class="absolute top-2.5 {{ $ganjil ? 'left-2.5' : 'right-2.5' }} inline-flex items-center gap-1.5 rounded-full bg-[#152438]/78 backdrop-blur-md border border-[#E4BFC5]/65 px-2.5 py-0.5 text-[8.5px] font-bold uppercase tracking-[0.22em] text-[#F6F9FC]">
                                                <span class="h-1 w-1 rotate-45 bg-[#E4BFC5]"></span>
                                                <span>Chapter {{ $nomorDuaDigit }}</span>
                                            </span>
                                        </div>
                                    </div>
                                @endif

                                <div class="relative px-4 sm:px-5 py-4 {{ $ganjil ? 'text-left' : 'text-right' }} space-y-2 overflow-hidden">
                                    <img src="{{ $asetNila['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                        class="pointer-events-none absolute bottom-1.5 {{ $ganjil ? 'right-1.5 -scale-x-100 -scale-y-100 opacity-30' : 'left-1.5 -scale-y-100 opacity-35' }} w-10">
                                    <span aria-hidden="true"
                                        class="pointer-events-none select-none absolute -top-1 {{ $ganjil ? 'right-3 text-white/[0.07]' : 'left-3 text-[#8DA2BC]/18' }} font-serif text-5xl font-bold leading-none">
                                        {{ $angkaRomawi }}
                                    </span>

                                    <div class="relative z-10 space-y-2">
                                        @if (!empty($cerita['tanggal']))
                                            <div class="inline-flex items-center gap-2 {{ $ganjil ? '' : 'flex-row-reverse' }}">
                                                <span aria-hidden="true"
                                                    class="h-px w-5 {{ $ganjil ? 'bg-[#E4BFC5]' : 'bg-[#B36B78]' }}"></span>
                                                <p class="text-[9px] font-bold uppercase tracking-[0.24em] {{ $ganjil ? 'text-[#E4BFC5]' : 'text-[#B36B78]' }}">
                                                    {{ $cerita['tanggal'] }}
                                                </p>
                                            </div>
                                        @endif

                                        <h3 class="font-serif text-[1.12rem] sm:text-lg font-bold leading-snug {{ $ganjil ? 'text-white' : 'text-[#1D2F47]' }}">
                                            {{ $cerita['judul'] ?? '' }}
                                        </h3>
                                        <p class="text-xs sm:text-[13px] leading-[1.74] {{ $ganjil ? 'text-[#DCE7F2]/90' : 'text-[#31455E]' }}">
                                            {{ $cerita['cerita'] ?? '' }}
                                        </p>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="relative z-10 mt-10 flex flex-col items-center gap-2">
                    <div data-alur-akhir aria-hidden="true"
                        class="alur-akhir flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-b from-[#2E486B] to-[#16273C] border-2 border-[#E4BFC5] text-[#F6F9FC] shadow-md">
                        <svg class="w-4 h-4 text-[#E4BFC5]" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.28em] text-[#31455E]">
                        Menuju Hari Bahagia
                    </p>
                </div>
            </div>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    <section data-layout-galeri="nila" class="relative bg-[#1B2D44]/96 py-14 px-5 text-white overflow-hidden">
        <div data-scroll-scrub class="text-center mb-6 overflow-hidden space-y-2">
            <div data-gsap="kiri">
                <h2 class="scroll-scrub-kiri font-kaligrafi text-[2.2rem] sm:text-[2.45rem] tracking-[0.02em] text-white leading-tight">
                    {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}</h2>
            </div>
            <div data-gsap="kanan" data-gsap-delay="0.06">
                <div class="scroll-scrub-kanan flex items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E4BFC5]">
                    <span class="h-px w-10 bg-[#B8C7D9]/60"></span>
                    <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                    <span class="h-px w-10 bg-[#B8C7D9]/60"></span>
                </div>
            </div>
        </div>

        <div class="mx-auto max-w-[404px] grid grid-cols-2 items-stretch gap-3">
            @foreach ($undangan->daftarGaleri as $galeri)
                @php
                    $slotGaleri = $loop->index % 10;
                    $terakhirGaleri = $loop->last;
                    $kelasTile = match ($slotGaleri) {
                        0, 5 => 'col-span-2 aspect-[16/10] rounded-2xl',
                        1, 6 => $terakhirGaleri ? 'col-span-2 aspect-[16/10] rounded-2xl' : 'col-span-1 aspect-[3/4] rounded-2xl',
                        2, 7 => 'col-span-1 aspect-[3/4] rounded-2xl',
                        3 => $terakhirGaleri ? 'col-span-2 aspect-[16/10] rounded-2xl' : 'col-span-1 aspect-square rounded-2xl',
                        4 => 'col-span-1 aspect-square rounded-2xl',
                        8 => $terakhirGaleri ? 'col-span-2 aspect-[16/10] rounded-2xl' : 'col-span-1 aspect-[4/5] rounded-2xl',
                        default => 'col-span-1 aspect-[4/5] rounded-2xl',
                    };
                    $posisiFokus = in_array($slotGaleri, [3], true) ? 'object-center' : 'object-[50%_22%]';
                @endphp
                <button type="button" @click="bukaGaleri(@js($galeri->urlFoto()), @js($galeri->keterangan))"
                    data-gsap="potret" data-gsap-delay="{{ number_format(($loop->index % 2) * 0.08, 2, '.', '') }}"
                    class="group relative overflow-hidden border border-[#B8C7D9]/65 bg-[#152438] shadow-xl cursor-pointer kartu-3d {{ $kelasTile }}">
                    <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri Foto' }}"
                        loading="lazy" decoding="async"
                        class="w-full h-full object-cover {{ $posisiFokus }} group-hover:scale-105 transition duration-700">
                    @if ($galeri->keterangan)
                        <span
                            class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#152438]/92 via-[#152438]/40 to-transparent px-3 py-2 text-left text-[10.5px] font-medium text-[#F6F9FC] opacity-0 group-hover:opacity-100 transition duration-300">
                            {{ $galeri->keterangan }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>

        <div data-gsap="garis"
            class="mt-7 flex flex-col items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E4BFC5]/88">
            <div class="flex items-center justify-center gap-3">
                <span class="h-px w-10 bg-[#B8C7D9]/50"></span>
                <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                <span class="h-px w-10 bg-[#B8C7D9]/50"></span>
            </div>
            <img src="{{ $asetNila['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="w-44 sm:w-52 opacity-80">
        </div>
    </section>
@endif

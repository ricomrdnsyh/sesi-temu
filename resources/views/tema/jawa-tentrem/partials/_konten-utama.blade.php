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

    {{-- Ayat Pembuka: Panggung Hutan Botani Tentrem, Pelat Buku Perkamen & Transisi Kubah ke Mempelai --}}
    <section data-section-pembuka="tentrem"
        class="relative bg-gradient-to-b from-[#212F1C] via-[#263620] to-[#1B2717] text-[#FAF4E6] px-5 pt-10 pb-16 overflow-hidden">
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-[0.10] tentrem-batik-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-10 h-80"
            style="background: radial-gradient(ellipse 76% 56% at 50% 42%, rgba(223,201,166,0.16) 0%, rgba(122,29,38,0.12) 48%, transparent 74%);">
        </div>
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 top-0 h-2.5 opacity-85 border-b border-[#DFC9A6]/45"
            style="background-image: url('{{ $asetTentrem['lisTentrem'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
        </div>

        {{-- Aksen Bunga Crimson-Ivory Botani Mengintip Lembut di Sudut Atas --}}
        <img src="{{ $asetTentrem['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -left-1 w-24 sm:w-28 opacity-65">
        <img src="{{ $asetTentrem['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -right-1 w-24 sm:w-28 -scale-x-100 opacity-65">

        <div class="relative z-10 mx-auto max-w-[392px]">
            {{-- Mahkota Gunungan Botani sebagai Pembuka Visual --}}
            <div data-gsap="turun" aria-hidden="true" class="flex items-center justify-center gap-3 pb-5">
                <span class="h-px w-12 bg-gradient-to-r from-transparent via-[#DFC9A6]/65 to-[#E3C698]/45"></span>
                <span class="h-1.5 w-1.5 rotate-45 bg-[#D68468]"></span>
                <img src="{{ $asetTentrem['gunungan'] }}" alt="" loading="lazy" decoding="async"
                    class="w-11 sm:w-12 opacity-95 drop-shadow-[0_6px_16px_rgba(8,14,7,0.68)] animasi-ayun-3d">
                <span class="h-1.5 w-1.5 rotate-45 bg-[#D68468]"></span>
                <span class="h-px w-12 bg-gradient-to-l from-transparent via-[#DFC9A6]/65 to-[#E3C698]/45"></span>
            </div>

            {{-- Bingkai Foto Bergaya Pelat Buku Botani Klasik (Herbarium Bookplate) --}}
            @if ($adaFotoPembuka)
                <div data-gsap="potret" class="relative mx-auto max-w-[360px]">
                    <figure
                        class="relative rounded-xl border-2 border-[#DFC9A6]/90 bg-[#FFFDF8] p-2.5 pb-3.5 shadow-[0_28px_54px_-16px_rgba(6,10,5,0.85)] kartu-3d">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-[5px] rounded-lg border border-[#7A1D26]/55"></span>
                        <span aria-hidden="true" class="absolute top-1.5 left-1.5 h-2 w-2 border-t-2 border-l-2 border-[#7A1D26]"></span>
                        <span aria-hidden="true" class="absolute top-1.5 right-1.5 h-2 w-2 border-t-2 border-r-2 border-[#7A1D26]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 h-2 w-2 border-b-2 border-l-2 border-[#7A1D26]"></span>
                        <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 h-2 w-2 border-b-2 border-r-2 border-[#7A1D26]"></span>

                        <div class="relative overflow-hidden rounded-md bg-[#1C2718] ring-1 ring-[#283323]/15">
                            <img src="{{ $urlFotoPembuka }}"
                                alt="{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                data-gsap-scrub="foto" loading="lazy" decoding="async"
                                class="w-full aspect-[16/10.5] object-cover object-[50%_22%]">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                style="background: linear-gradient(180deg, rgba(24,34,20,0.04) 0%, rgba(24,34,20,0) 64%, rgba(24,34,20,0.26) 100%);">
                            </div>
                        </div>

                        <figcaption class="relative z-10 pt-3 px-2 flex items-center justify-between gap-3 text-[#283323]">
                            <span data-gsap="kiri"
                                class="inline-flex items-baseline gap-1 font-serif text-[13px] font-bold tracking-[0.16em] leading-none">
                                <span>{{ $undangan->inisialPria() }}</span>
                                <span class="font-kaligrafi text-lg font-normal text-[#7A1D26]">&amp;</span>
                                <span>{{ $undangan->inisialWanita() }}</span>
                            </span>

                            <span aria-hidden="true" class="flex-1 flex items-center gap-1.5">
                                <span class="h-px flex-1 bg-gradient-to-r from-[#8C7558]/50 to-[#7A1D26]/65"></span>
                                <span class="h-1.5 w-1.5 rotate-45 bg-[#7A1D26]"></span>
                                <span class="h-px flex-1 bg-gradient-to-l from-[#8C7558]/50 to-[#7A1D26]/65"></span>
                            </span>

                            <span data-gsap="kanan"
                                class="text-[9.5px] font-bold uppercase tracking-[0.22em] text-[#5C4A38] tabular-nums leading-none">
                                {{ $tanggalTitik }}
                            </span>
                        </figcaption>
                    </figure>
                </div>
            @else
                <div data-gsap="mekar" class="flex items-center justify-center gap-3 pb-1">
                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#DFC9A6]/70"></span>
                    <div
                        class="inline-flex items-center gap-2.5 rounded-full border border-[#DFC9A6]/65 bg-[#182315]/80 px-5 py-1.5 shadow-md">
                        <span data-gsap="kiri" class="font-serif text-lg font-bold tracking-[0.14em] text-[#FFFDF7] leading-none">
                            {{ $undangan->inisialPria() }}
                        </span>
                        <span aria-hidden="true" class="font-kaligrafi text-xl text-[#D68468] leading-none pt-0.5">&amp;</span>
                        <span data-gsap="kanan" class="font-serif text-lg font-bold tracking-[0.14em] text-[#FFFDF7] leading-none">
                            {{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#DFC9A6]/70"></span>
                </div>
            @endif

            {{-- Blok Kutipan Editorial di Atas Panggung Hutan Tentrem --}}
            @if ($isiKutipanAyat !== '')
                <div class="relative {{ $adaFotoPembuka ? 'pt-7' : 'pt-6' }} px-3 text-center">
                    <div data-gsap="mekar" aria-hidden="true" class="flex items-center justify-center gap-3 pb-2">
                        <span class="h-px w-12 bg-gradient-to-r from-transparent via-[#DFC9A6]/55 to-[#E3C698]/85"></span>
                        <span class="font-serif text-[2.4rem] leading-[0.6] text-[#E3C698] pt-2 select-none">&ldquo;</span>
                        <span class="h-px w-12 bg-gradient-to-l from-transparent via-[#DFC9A6]/55 to-[#E3C698]/85"></span>
                    </div>

                    <div class="relative px-4 py-2">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute left-0 top-1 bottom-1 w-px bg-gradient-to-b from-transparent via-[#DFC9A6]/45 to-transparent"></span>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute right-0 top-1 bottom-1 w-px bg-gradient-to-b from-transparent via-[#DFC9A6]/45 to-transparent"></span>

                        <blockquote data-gsap="teks" data-gsap-delay="0.06"
                            class="font-serif italic text-[14px] sm:text-[15px] leading-[1.9] tracking-[0.01em] text-[#FAF4E6]/95 max-w-[324px] mx-auto">
                            {{ $isiKutipanAyat }}
                        </blockquote>
                    </div>

                    <div data-gsap="garis" class="flex flex-col items-center gap-3 pt-4">
                        <div class="inline-flex items-center gap-2.5">
                            <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#DFC9A6]/75"></span>
                            <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#D68468]"></span>
                            <p class="text-[9.5px] font-bold uppercase tracking-[0.28em] text-[#E3C698]">
                                {{ $sumberKutipanAyat ?: $undangan->teksKustom('label_ayat_pembuka', 'Doa & Ikatan Suci') }}
                            </p>
                            <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#D68468]"></span>
                            <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#DFC9A6]/75"></span>
                        </div>

                        <img src="{{ $asetTentrem['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                            class="w-44 sm:w-48 opacity-90 brightness-125 drop-shadow-[0_4px_12px_rgba(6,10,5,0.6)]">
                    </div>
                </div>
            @endif
        </div>

        {{-- Transisi Lengkung Kubah Halus Memisahkan Ayat Pembuka (Gelap) ke Panggung Mempelai (Perkamen Terang) --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-20 leading-none">
            <svg viewBox="0 0 480 38" preserveAspectRatio="none" class="block w-full h-8 sm:h-9">
                <path d="M0 38 L0 28 Q120 28 180 15 Q240 2 300 15 Q360 28 480 28 L480 38 Z" fill="#F5EDE0" />
                <path d="M0 28 Q120 28 180 15 Q240 2 300 15 Q360 28 480 28" fill="none" stroke="#7A1D26"
                    stroke-width="1.8" />
                <path d="M0 23 Q120 23 180 10 Q240 -2 300 10 Q360 23 480 23" fill="none" stroke="#DFC9A6"
                    stroke-width="0.9" opacity="0.72" />
            </svg>
        </div>
    </section>
@endif

{{-- Mempelai: Panggung Folio Perkamen & Kartus Bertakik Crimson (Terpisah Jelas dari Seksi Atas) --}}
<section data-layout-mempelai="tentrem"
    class="relative -mt-px pt-2 pb-16 px-5 text-[#283323] overflow-hidden"
    style="background: linear-gradient(180deg, #F5EDE0 0%, rgba(246,239,225,0.92) 18%, rgba(247,241,227,0.82) 54%, rgba(235,224,203,0.92) 92%, #E8DBC3 100%);">
    {{-- SVG ClipPath Kartus Bertakik Simetris Presisi (Sejajar Penuh dengan SVG Bingkai) --}}
    <svg aria-hidden="true" class="absolute w-0 h-0 overflow-hidden pointer-events-none" focusable="false">
        <defs>
            <clipPath id="tentrem-kartus-clip" clipPathUnits="objectBoundingBox">
                <path d="M 0.16,0.084 L 0.16,0.132 L 0.06,0.132 L 0.06,0.868 L 0.16,0.868 L 0.16,0.916 Q 0.5,0.985 0.84,0.916 L 0.84,0.868 L 0.94,0.868 L 0.94,0.132 L 0.84,0.132 L 0.84,0.084 Q 0.5,0.015 0.16,0.084 Z" />
            </clipPath>
        </defs>
    </svg>

    {{-- Pola Batik Kawung Terang Memudar Halus --}}
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-0 z-0 opacity-[0.12] tentrem-batik-terang"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 16%, rgba(0,0,0,0.95) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 16%, rgba(0,0,0,0.95) 86%, transparent 100%);">
    </div>

    {{-- Aksen Bunga Botani Sudut Atas Kiri-Kanan Mempertegas Awal Seksi Mempelai --}}
    <div data-gsap="kiri" data-gsap-delay="0.08" aria-hidden="true"
        class="pointer-events-none absolute top-2 -left-1 z-0 w-24 sm:w-28">
        <img src="{{ $asetTentrem['bungaSudut'] }}" alt="" loading="lazy" decoding="async"
            class="w-full opacity-65">
    </div>
    <div data-gsap="kanan" data-gsap-delay="0.08" aria-hidden="true"
        class="pointer-events-none absolute top-2 -right-1 z-0 w-24 sm:w-28">
        <img src="{{ $asetTentrem['bungaSudut'] }}" alt="" loading="lazy" decoding="async"
            class="w-full -scale-x-100 opacity-65">
    </div>

    <div class="relative z-10 mx-auto max-w-[404px] pt-8 space-y-7">
        <div class="text-center space-y-2.5 px-2">
            <div data-gsap="turun">
                <img src="{{ $asetTentrem['gunungan'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-10 mx-auto opacity-95 drop-shadow-xs animasi-ayun-3d">
            </div>
            <div data-gsap="turun" class="inline-flex items-center gap-2 rounded-full border border-[#7A1D26]/55 bg-[#FFFDF8]/92 px-4 py-1 shadow-xs">
                <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#7A1D26]"></span>
                <p class="text-[9.5px] font-bold uppercase tracking-[0.32em] text-[#3B4C33]">
                    The Bride &amp; Groom
                </p>
                <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#7A1D26]"></span>
            </div>

            <h2 data-gsap="naik"
                class="font-kaligrafi text-[2.45rem] sm:text-[2.7rem] leading-[1.12] tracking-[0.01em] text-[#24321F]">
                {{ $undangan->teksKustom('judul_mempelai', 'We Are Getting Married!') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.08" class="text-xs text-[#4B5842] leading-relaxed max-w-[316px] mx-auto">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan upacara pernikahan putra-putri kami:') }}
            </p>
            <div data-gsap="garis" aria-hidden="true" class="flex justify-center pt-1">
                <img src="{{ $asetTentrem['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                    class="w-40 opacity-85">
            </div>
        </div>

        @php
            $daftarMempelaiTentrem = [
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

        @foreach ($daftarMempelaiTentrem as $m)
            <article data-gsap="kartu"
                class="group relative rounded-t-[10.5rem] rounded-b-[1.85rem] border-2 border-[#7A1D26]/80 bg-[#FCF8EE] p-1.5 text-[#283323] shadow-[0_28px_58px_-18px_rgba(24,36,20,0.36)] kartu-3d">
                <div
                    class="relative rounded-t-[10rem] rounded-b-[1.45rem] border border-[#B98D4F]/75 bg-gradient-to-b from-[#FCF8EE] via-[#F8F1E2] to-[#EFE4CE] overflow-hidden">

                    {{-- Kanopi Atas: Kubah Hutan Botani Gelap + Toile Sepia + Pendar Hangat --}}
                    <div
                        class="relative bg-gradient-to-b from-[#1F2D1B] via-[#273822] to-[#1C2818] pt-8 pb-32 px-5 text-center overflow-hidden">
                        <img src="{{ $asetTentrem['latarTentrem'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-top opacity-[0.14]">
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-0 opacity-[0.11] tentrem-batik-gelap"></div>
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                            style="background: radial-gradient(ellipse 74% 62% at 50% 62%, rgba(230,205,162,0.22) 0%, rgba(122,29,38,0.12) 48%, transparent 78%);">
                        </div>

                        {{-- Semburat Bunga Botani Simetris di Bahu Kubah --}}
                        <img src="{{ $asetTentrem['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                            class="pointer-events-none absolute top-10 -left-5 w-24 opacity-45">
                        <img src="{{ $asetTentrem['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                            class="pointer-events-none absolute top-10 -right-5 w-24 -scale-x-100 opacity-45">

                        {{-- Mahkota Label Mempelai di Puncak Kubah --}}
                        <div class="relative z-10 flex flex-col items-center space-y-2">
                            <div class="flex items-center justify-center gap-2" aria-hidden="true">
                                <span class="h-px w-6 bg-gradient-to-r from-transparent to-[#DFC9A6]/80"></span>
                                <span class="h-1.5 w-1.5 rotate-45 bg-[#D68468]"></span>
                                <span class="h-px w-6 bg-gradient-to-l from-transparent to-[#DFC9A6]/80"></span>
                            </div>
                            <span
                                class="inline-flex items-center gap-2 rounded-full bg-[#7A1D26]/90 border border-[#E6CDA2]/80 px-4 py-1 text-[8.5px] font-bold uppercase tracking-[0.26em] text-[#FAF4E6] shadow-[0_6px_16px_rgba(8,14,7,0.45)]">
                                <span class="text-[#E6CDA2]">{{ $m['nomor'] }}</span>
                                <span aria-hidden="true" class="h-1 w-1 rounded-full bg-[#E6CDA2]"></span>
                                <span>{{ $m['labelInggris'] }} &middot; {{ $m['peran'] }}</span>
                            </span>
                        </div>

                        {{-- Garis Molding Ganda Pemisah Kanopi Gelap & Pedestal Perkamen --}}
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-x-0 bottom-0 h-1.5 border-t border-[#E6CDA2]/70 bg-gradient-to-r from-[#5E141C] via-[#8B2330] to-[#5E141C]">
                        </div>
                    </div>

                    {{-- Potret Kartus Bertakik Simetris Menjembatani Kanopi Gelap & Pedestal Perkamen --}}
                    <div class="relative z-20 -mt-28 px-5 flex justify-center">
                        <div class="relative w-[258px] sm:w-[272px] aspect-[300/380]">
                            {{-- Halo Perkamen Halus di Belakang Kartus agar Kontras Tajam dengan Kanopi Gelap --}}
                            <div aria-hidden="true"
                                class="pointer-events-none absolute -inset-1.5 rounded-[2.6rem] bg-gradient-to-b from-[#FAF4E6]/18 via-transparent to-transparent blur-[2px]">
                            </div>

                            <div data-gsap="potret" class="relative w-full h-full">
                                {{-- Garis Bingkai Ganda Kartus Bertakik Simetris (inset-0, rata 4 sisi) --}}
                                <svg aria-hidden="true" viewBox="0 0 300 380" preserveAspectRatio="none"
                                    class="pointer-events-none absolute inset-0 w-full h-full z-20 drop-shadow-[0_12px_24px_rgba(16,24,14,0.34)]">
                                    <path d="M 38,24 L 38,42 L 8,42 L 8,338 L 38,338 L 38,356 Q 150,378 262,356 L 262,338 L 292,338 L 292,42 L 262,42 L 262,24 Q 150,2 38,24 Z"
                                        fill="none" stroke="#E6CDA2" stroke-width="5.2" />
                                    <path d="M 38,24 L 38,42 L 8,42 L 8,338 L 38,338 L 38,356 Q 150,378 262,356 L 262,338 L 292,338 L 292,42 L 262,42 L 262,24 Q 150,2 38,24 Z"
                                        fill="none" stroke="#7A1D26" stroke-width="2.4" />
                                    <path d="M 45,30 L 45,47 L 15,47 L 15,333 L 45,333 L 45,350 Q 150,371 255,350 L 255,333 L 285,333 L 285,47 L 255,47 L 255,30 Q 150,9 45,30 Z"
                                        fill="none" stroke="#B98D4F" stroke-width="1.25" stroke-dasharray="4 3" />
                                </svg>

                                {{-- Isi Foto Simetris di Dalam ClipPath Kartus Bertakik --}}
                                <div class="relative w-full h-full bg-[#E8DBC3] shadow-[0_20px_38px_-14px_rgba(18,28,15,0.42)]"
                                    style="-webkit-clip-path: url(#tentrem-kartus-clip); clip-path: url(#tentrem-kartus-clip);">
                                    @if (!$tanpaFoto && $m['foto'])
                                        <div class="w-full h-full">
                                            <img src="{{ $m['foto'] }}" alt="{{ $m['lengkap'] }}" loading="lazy"
                                                decoding="async"
                                                class="w-full h-full object-cover object-center group-hover:scale-[1.03] transition duration-700">
                                        </div>
                                    @else
                                        <div
                                            class="relative w-full h-full flex flex-col items-center justify-center gap-2 bg-gradient-to-b from-[#2F4028] via-[#22301D] to-[#172213] text-[#FAF4E6]">
                                            <span class="text-[9px] font-semibold uppercase tracking-[0.3em] text-[#E3C698]">
                                                {{ $m['labelInggris'] }}
                                            </span>
                                            <span class="font-serif text-6xl font-semibold leading-none">
                                                {{ $m['inisial'] }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Karangan Bunga Mawar Crimson, Aprikot & Magnolia Simetris Memeluk Dasar Kartus --}}
                            <div data-gsap="bunga-mekar" data-gsap-delay="0.12" aria-hidden="true"
                                class="pointer-events-none absolute -bottom-7 -inset-x-6 z-30 w-[calc(100%+48px)] max-w-none origin-bottom">
                                <img src="{{ $asetTentrem['bungaBawah'] }}" alt="" loading="lazy" decoding="async"
                                    class="block w-full drop-shadow-[0_10px_16px_rgba(24,36,20,0.24)]">
                            </div>
                        </div>
                    </div>

                    {{-- Pedestal Biodata Editorial Perkamen (Tanpa Kotak Putih Kaku + Watermark Joglo Sepia) --}}
                    <div data-gsap="{{ $m['arah'] }}" class="relative z-10 px-6 pt-9 pb-8 text-center space-y-3.5 overflow-hidden">
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-x-0 bottom-5 flex justify-center">
                            <img src="{{ $asetTentrem['jogloUkir'] }}" alt="" loading="lazy" decoding="async"
                                class="w-56 opacity-[0.09]">
                        </div>
                        <img src="{{ $asetTentrem['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                            class="pointer-events-none absolute bottom-3 left-2.5 w-11 -scale-y-100 opacity-55">
                        <img src="{{ $asetTentrem['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                            class="pointer-events-none absolute bottom-3 right-2.5 w-11 -scale-x-100 -scale-y-100 opacity-55">

                        <div class="relative z-10 space-y-1">
                            <p class="font-kaligrafi text-[2.95rem] sm:text-[3.2rem] text-[#7A1D26] leading-[1.02] drop-shadow-[0_1px_0_rgba(255,253,248,0.9)]">
                                {{ $m['panggilan'] }}
                            </p>
                            <div class="flex items-center justify-center gap-2 py-0.5" aria-hidden="true">
                                <span class="h-px w-8 bg-gradient-to-r from-transparent to-[#B98D4F]"></span>
                                <span class="h-1.5 w-1.5 rotate-45 bg-[#7A1D26]"></span>
                                <span class="h-px w-8 bg-gradient-to-l from-transparent to-[#B98D4F]"></span>
                            </div>
                            <h3 class="font-serif text-[1.04rem] sm:text-[1.1rem] font-bold text-[#24321F] leading-snug pt-0.5">
                                {{ $m['lengkap'] }}
                            </h3>
                        </div>

                        @if ($m['ayah'] || $m['ibu'])
                            <div class="relative z-10 mx-auto max-w-[290px] border-y border-[#7A1D26]/28 py-2.5 px-2 space-y-1">
                                <p class="text-[8.5px] font-bold uppercase tracking-[0.28em] text-[#7A1D26]">
                                    {{ $m['labelOrtu'] }}
                                </p>
                                <p class="text-[12px] sm:text-[12.5px] font-medium text-[#3B4C33] leading-relaxed">
                                    {{ $m['ayah'] }} &amp; {{ $m['ibu'] }}
                                </p>
                            </div>
                        @endif

                        @if ($m['instagram'] !== '')
                            <div class="relative z-10 pt-1">
                                <a href="https://instagram.com/{{ $m['instagram'] }}" target="_blank" rel="noopener"
                                    class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#263621] via-[#212F1C] to-[#263621] border border-[#E6CDA2]/80 px-5 py-1.5 text-[11px] font-semibold tracking-wide text-[#FAF4E6] shadow-[0_8px_18px_-6px_rgba(24,36,20,0.48)] hover:from-[#8B2330] hover:via-[#7A1D26] hover:to-[#63151E] active:scale-95 transition">
                                    <svg class="w-3.5 h-3.5 text-[#E6CDA2]" viewBox="0 0 24 24" fill="none"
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

                    {{-- Pita Lis Batik Tipis Penutup Bawah Kartu --}}
                    <div aria-hidden="true"
                        class="pointer-events-none h-2 w-full opacity-80 border-t border-[#7A1D26]/40"
                        style="background-image: url('{{ $asetTentrem['lisTentrem'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
                    </div>
                </div>
            </article>

            @if ($loop->first)
                <div class="relative flex items-center justify-center py-10" aria-hidden="true">
                    <img src="{{ $asetTentrem['jogloUkir'] }}" alt="" loading="lazy" decoding="async"
                        class="pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-52 opacity-30">
                    <div class="relative z-10 flex items-center justify-center gap-3.5 w-full">
                        <span data-gsap="garis" class="h-px flex-1 max-w-[96px] bg-gradient-to-r from-transparent via-[#8C7558] to-[#7A1D26]"></span>
                        <div data-gsap="mekar" class="relative flex items-center justify-center w-12 h-12 rounded-full bg-gradient-to-b from-[#8B2330] to-[#63151E] border-2 border-[#E6CDA2] ring-4 ring-[#7A1D26]/18 shadow-md">
                            <span class="font-kaligrafi text-2xl text-[#FAF4E6] leading-none">&amp;</span>
                        </div>
                        <span data-gsap="garis" class="h-px flex-1 max-w-[96px] bg-gradient-to-l from-transparent via-[#8C7558] to-[#7A1D26]"></span>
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
        class="relative h-80 sm:h-[22rem] w-full overflow-hidden bg-[#E8DBC3]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Momen Bahagia {{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                loading="lazy" decoding="async"
                class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-[50%_24%]"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: {{ $bawahSlideshowGelap
                ? 'linear-gradient(180deg, #E8DBC3 0%, rgba(232,219,195,0.44) 11%, rgba(33,47,28,0) 24%, rgba(33,47,28,0) 72%, rgba(33,47,28,0.62) 88%, #212F1C 100%)'
                : 'linear-gradient(180deg, #E8DBC3 0%, rgba(232,219,195,0.44) 11%, rgba(33,47,28,0) 24%, rgba(33,47,28,0) 74%, rgba(246,239,225,0.56) 89%, #F6EFE1 100%)' }};">
        </div>
    </div>
@endif

@if ($undangan->fiturAktif('hitung_mundur') && $acaraPertama && $isoTarget)
    {{-- Save The Date: Empat Plakat Perkamen Bertakik Crimson di Atas Panggung Hijau Hutan Tentrem --}}
    <section data-layout-countdown="tentrem" x-data="{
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
        class="relative -mt-px bg-[#212F1C] shadow-[0_0_0_2px_#212F1C] text-[#FAF4E6] px-6 pt-12 pb-16 text-center overflow-hidden">
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 z-0 opacity-[0.10] tentrem-batik-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 18%, rgba(0,0,0,0.92) 82%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 18%, rgba(0,0,0,0.92) 82%, transparent 100%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
            style="background: radial-gradient(ellipse 76% 58% at 50% 48%, rgba(223,201,166,0.14) 0%, rgba(122,29,38,0.10) 48%, transparent 74%);">
        </div>

        <div class="relative z-10 max-w-md mx-auto space-y-5">
            <img src="{{ $asetTentrem['gunungan'] }}" alt="" data-gsap="turun" loading="lazy"
                decoding="async" class="w-12 mx-auto drop-shadow-[0_6px_14px_rgba(8,14,7,0.65)] animasi-ayun-3d">

            <div data-gsap="naik" class="space-y-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#DFC9A6]/80"></span>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#E3C698]">
                        Menuju Hari Bahagia
                    </p>
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#DFC9A6]/80"></span>
                </div>
                <h2 class="font-kaligrafi text-[2.3rem] sm:text-[2.55rem] tracking-[0.02em] text-[#FFFDF7] drop-shadow-[0_4px_14px_rgba(8,14,7,0.55)] leading-tight">
                    {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}</h2>
            </div>

            {{-- 4 Plakat Perkamen Gading dengan Garis Dalam Crimson --}}
            <div class="grid grid-cols-4 gap-2 sm:gap-2.5 pt-1 panggung-3d">
                @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                    <div data-gsap="mekar" data-gsap-delay="{{ number_format($loop->index * 0.07, 2, '.', '') }}"
                        class="relative rounded-xl bg-[#FAF4E6] border-2 border-[#DFC9A6] p-1 shadow-[0_18px_36px_-14px_rgba(8,14,7,0.75)]">
                        <div class="relative rounded-lg border border-[#7A1D26]/65 bg-gradient-to-b from-[#FFFDF8] to-[#F3E9D6] py-3.5 px-1">
                            <span aria-hidden="true" class="absolute top-1 left-1 w-1 h-1 rotate-45 bg-[#7A1D26]"></span>
                            <span aria-hidden="true" class="absolute top-1 right-1 w-1 h-1 rotate-45 bg-[#7A1D26]"></span>
                            <div class="font-serif text-2xl sm:text-[1.85rem] font-bold leading-none text-[#22301D] tabular-nums"
                                x-text="{{ $var }}"
                                x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                                00</div>
                            <span aria-hidden="true" class="mx-auto my-1.5 block h-px w-5 bg-[#B98D4F]/80"></span>
                            <div class="text-[8.5px] uppercase tracking-[0.22em] font-bold text-[#7A1D26]">
                                {{ $label }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <p data-gsap="teks" class="text-xs text-[#EFE5D1]/90 max-w-xs mx-auto leading-relaxed pt-1">
                {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Merupakan kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.') }}
            </p>

            @if ($googleCalUrl)
                <div data-gsap="mekar" data-gsap-delay="0.06" class="pt-1">
                    <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                        class="tentrem-tombol-parchment inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs sm:text-sm font-semibold transition">
                        <svg class="w-4 h-4 text-[#7A1D26]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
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
            {{-- Transisi Lengkung Kanopi Botani Kembar Berlis Crimson & Emas Perkamen --}}
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-20 leading-none">
                <svg viewBox="0 0 480 44" preserveAspectRatio="none" class="block w-full h-9 sm:h-10">
                    <path d="M0 44 L0 26 C68 6 142 6 196 24 C222 32 258 32 284 24 C338 6 412 6 480 26 L480 44 Z"
                        fill="#F7F0E3" />
                    <path d="M0 26 C68 6 142 6 196 24 C222 32 258 32 284 24 C338 6 412 6 480 26"
                        fill="none" stroke="#7A1D26" stroke-width="1.9" />
                    <path d="M0 21 C68 1 142 1 196 19 C222 27 258 27 284 19 C338 1 412 1 480 21"
                        fill="none" stroke="#DFC9A6" stroke-width="0.95" opacity="0.72" />
                    <polygon points="240,22 245,27.5 240,33 235,27.5" fill="#7A1D26" stroke="#DFC9A6" stroke-width="1.2" />
                </svg>
            </div>
        @endif
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    {{-- Rangkaian Acara: Kartu Folio Almanak Jawa di Atas Panggung Perkamen Tentrem --}}
    <section data-layout-acara="tentrem"
        class="relative -mt-px bg-gradient-to-b from-[#F7F0E3] via-[#F3E9D7] to-[#EBDEC6] border-b border-[#B98D4F]/55 px-5 pt-9 pb-16 overflow-hidden text-[#283323]">
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-[0.12] tentrem-batik-terang"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 10%, rgba(0,0,0,0.92) 90%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 10%, rgba(0,0,0,0.92) 90%, transparent 100%);">
        </div>
        <svg aria-hidden="true" class="pointer-events-none absolute inset-0 w-full h-full opacity-[0.06]"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 10%, rgba(0,0,0,0.92) 90%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 10%, rgba(0,0,0,0.92) 90%, transparent 100%);">
            <defs>
                <pattern id="tentrem-acara-ceplok" width="54" height="54" patternUnits="userSpaceOnUse">
                    <path d="M27 0 L54 27 L27 54 L0 27 Z" fill="none" stroke="#8C6D3F" stroke-width="0.65" opacity="0.6" />
                    <ellipse cx="27" cy="15" rx="4.5" ry="10" fill="none" stroke="#3F5238" stroke-width="0.9" />
                    <ellipse cx="27" cy="39" rx="4.5" ry="10" fill="none" stroke="#3F5238" stroke-width="0.9" />
                    <ellipse cx="15" cy="27" rx="10" ry="4.5" fill="none" stroke="#3F5238" stroke-width="0.9" />
                    <ellipse cx="39" cy="27" rx="10" ry="4.5" fill="none" stroke="#3F5238" stroke-width="0.9" />
                    <circle cx="27" cy="27" r="2.2" fill="#7A1D26" opacity="0.65" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#tentrem-acara-ceplok)" />
        </svg>
        <img src="{{ $asetTentrem['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-0 left-0 w-24 opacity-50">
        <img src="{{ $asetTentrem['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-0 right-0 w-24 -scale-x-100 opacity-50">

        <div class="relative z-10 mx-auto max-w-[404px] space-y-8">
            <div class="text-center space-y-2">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#7A1D26]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#7A1D26]">
                        Waktu &amp; Tempat
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#7A1D26]"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.35rem] sm:text-[2.55rem] tracking-[0.02em] text-[#24321F] leading-tight">
                    {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}
                </h2>
                <div data-gsap="garis" aria-hidden="true" class="flex justify-center">
                    <img src="{{ $asetTentrem['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                        class="w-36 sm:w-40 opacity-85">
                </div>
            </div>

            <div class="space-y-7">
                @foreach ($undangan->daftarAcara as $acara)
                    @php
                        $nomorAcara = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                        $hariAcara = $acara->tanggal_acara->locale('id')->translatedFormat('l');
                        $tanggalAngka = $acara->tanggal_acara->format('d');
                        $bulanAcara = $acara->tanggal_acara->locale('id')->translatedFormat('F');
                        $tahunAcara = $acara->tanggal_acara->format('Y');
                    @endphp

                    {{-- Kartu Undangan Keepsake Ticket Dua-Kolom dengan Takik Setengah Lingkaran --}}
                    <article data-gsap="kartu" class="relative">
                        <div
                            class="relative flex items-stretch rounded-2xl border-2 border-[#7A1D26]/45 bg-[#FFFDF8] text-[#283323] shadow-[0_20px_42px_-16px_rgba(33,47,28,0.22)] overflow-hidden">

                            {{-- Kolom Kiri: Pilar Tanggal Beludru Crimson (Keepsake Date Stub) --}}
                            <div
                                class="relative w-[104px] sm:w-[114px] shrink-0 bg-gradient-to-b from-[#8B2330] via-[#731A24] to-[#521018] text-[#FAF4E6] px-2.5 py-5 flex flex-col items-center justify-between text-center overflow-hidden">
                                <div aria-hidden="true"
                                    class="pointer-events-none absolute inset-0 opacity-[0.08] tentrem-batik-gelap mix-blend-multiply">
                                </div>
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute inset-[5px] rounded-xl border border-[#E6CDA2]/40"></span>

                                {{-- Lencana Nomor Acara --}}
                                <div class="relative z-10 flex flex-col items-center gap-1">
                                    <span class="text-[8px] font-bold uppercase tracking-[0.26em] text-[#E6CDA2]/90">
                                        Acara
                                    </span>
                                    <span
                                        class="inline-flex h-6 min-w-6 items-center justify-center rounded-full border border-[#E6CDA2]/75 bg-[#4D0F16]/65 px-2 font-serif text-[10px] font-bold tracking-[0.12em] text-[#FAF4E6]">
                                        {{ $nomorAcara }}
                                    </span>
                                </div>

                                {{-- Blok Tanggal Besar Vertikal --}}
                                <div data-gsap="mekar" class="relative z-10 my-3 space-y-1">
                                    <p class="text-[9px] font-bold uppercase tracking-[0.22em] text-[#E6CDA2]">
                                        {{ $hariAcara }}
                                    </p>
                                    <div class="flex items-center justify-center gap-1.5" aria-hidden="true">
                                        <span class="h-px w-4 bg-[#E6CDA2]/55"></span>
                                        <span class="h-1 w-1 rotate-45 bg-[#E6CDA2]"></span>
                                        <span class="h-px w-4 bg-[#E6CDA2]/55"></span>
                                    </div>
                                    <p class="font-serif text-[2.65rem] sm:text-[2.95rem] font-bold leading-[0.95] text-[#FFFDF7] tabular-nums drop-shadow-[0_3px_10px_rgba(32,6,10,0.55)]">
                                        {{ $tanggalAngka }}
                                    </p>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#FAF4E6] leading-tight pt-0.5">
                                        {{ $bulanAcara }}
                                    </p>
                                    <p class="text-[9.5px] font-semibold tracking-[0.26em] text-[#E6CDA2] tabular-nums">
                                        {{ $tahunAcara }}
                                    </p>
                                </div>

                                {{-- Ornamen Gunungan Mini di Dasar Pilar --}}
                                <div class="relative z-10 pt-1" aria-hidden="true">
                                    <img src="{{ $asetTentrem['gunungan'] }}" alt="" loading="lazy" decoding="async"
                                        class="w-7 mx-auto opacity-85 brightness-125 drop-shadow">
                                </div>
                            </div>

                            {{-- Garis Perforasi Tiket Vertikal --}}
                            <div aria-hidden="true"
                                class="relative w-0 border-l-[1.5px] border-dashed border-[#B98D4F]/80 z-20 shrink-0">
                            </div>

                            {{-- Kolom Kanan: Folio Perkamen Detail Acara, Lokasi & Maps --}}
                            <div
                                class="relative flex-1 min-w-0 bg-gradient-to-br from-[#FFFDF8] via-[#FAF4E6] to-[#F1E6D0] px-4 sm:px-5 pt-5 pb-5 text-left flex flex-col justify-between gap-3.5 overflow-hidden">
                                {{-- Pita Lis Tipis di Tepi Atas Folio --}}
                                <div aria-hidden="true"
                                    class="pointer-events-none absolute inset-x-0 top-0 h-1.5 opacity-85"
                                    style="background-image: url('{{ $asetTentrem['lisTentrem'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
                                </div>

                                {{-- Mawar Botani Mengintip di Sudut Kanan Atas & Sketsa Joglo di Bawah --}}
                                <img src="{{ $asetTentrem['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="pointer-events-none absolute top-1 -right-1 w-16 sm:w-20 -scale-x-100 opacity-70">
                                <img src="{{ $asetTentrem['jogloUkir'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="pointer-events-none absolute -bottom-2 -right-3 w-40 opacity-[0.13]">

                                {{-- Tajuk Nama Acara & Waktu --}}
                                <div class="relative z-10 space-y-2 pr-6">
                                    <p data-gsap="turun"
                                        class="text-[8.5px] font-bold uppercase tracking-[0.28em] text-[#7A1D26]">
                                        Rangkaian {{ $nomorAcara }}
                                    </p>
                                    <h3 data-gsap="naik"
                                        class="font-kaligrafi text-[1.85rem] sm:text-[2.05rem] leading-[1.1] text-[#24321F]">
                                        {{ $acara->nama_acara }}
                                    </h3>

                                    <div data-gsap="turun" class="pt-0.5">
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-[#EFE5D1]/95 border border-[#B98D4F]/75 px-3 py-0.5 text-[10.5px] font-bold text-[#24321F] shadow-2xs">
                                            <svg class="w-3 h-3 text-[#7A1D26] shrink-0" viewBox="0 0 24 24" fill="none"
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
                                </div>

                                {{-- Pemisah Tipis Crimson-Emas --}}
                                <div aria-hidden="true" class="relative z-10 flex items-center gap-1.5">
                                    <span class="h-1.5 w-1.5 rotate-45 bg-[#7A1D26]"></span>
                                    <span class="h-px flex-1 bg-gradient-to-r from-[#7A1D26]/45 via-[#B98D4F]/45 to-transparent"></span>
                                </div>

                                {{-- Lokasi & Alamat --}}
                                <div class="relative z-10 space-y-1">
                                    <div class="flex items-start gap-1.5">
                                        <svg class="w-4 h-4 text-[#7A1D26] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                        </svg>
                                        <p data-gsap="naik"
                                            class="font-serif text-[0.98rem] sm:text-[1.04rem] font-bold text-[#24321F] leading-snug">
                                            {{ $acara->nama_tempat }}
                                        </p>
                                    </div>
                                    <p data-gsap="teks" data-gsap-delay="0.06"
                                        class="text-[11.5px] text-[#4B5842] leading-relaxed pl-5.5">
                                        {{ $acara->alamat_lengkap }}
                                    </p>
                                </div>

                                @if ($acara->link_maps)
                                    <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-1">
                                        <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                            class="tentrem-tombol-forest inline-flex w-full items-center justify-center gap-1.5 rounded-full px-4 py-2 text-[11px] font-semibold tracking-wide transition hover:brightness-110 active:scale-[0.98]">
                                            <svg class="w-3.5 h-3.5 text-[#E6CDA2] shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                            </svg>
                                            <span>Buka Google Maps</span>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Takik Setengah Lingkaran Atas & Bawah pada Sambungan Perforasi Tiket --}}
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -top-2.5 left-[96px] sm:left-[106px] z-30 h-5 w-5 rounded-full bg-[#F4ECDC] border-b-2 border-[#7A1D26]/45"></span>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -bottom-2.5 left-[96px] sm:left-[106px] z-30 h-5 w-5 rounded-full bg-[#EFE3CE] border-t-2 border-[#7A1D26]/45"></span>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif

@if ($adaDressCode || (!empty($live['aktif']) && !empty($live['link'])))
    <section class="relative py-12 px-5 space-y-6">
        @if ($adaDressCode)
            <div data-section-dress-code="tentrem" data-gsap="kartu"
                class="relative rounded-2xl border-2 border-[#7A1D26]/75 bg-[#FCF8EE]/96 px-6 py-9 text-center text-[#283323] shadow-xl space-y-4 overflow-hidden kartu-3d">
                <span aria-hidden="true" class="pointer-events-none absolute inset-[5px] rounded-xl border border-[#B98D4F]/55"></span>
                <img src="{{ $asetTentrem['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-0 left-0 w-18 opacity-75">
                <img src="{{ $asetTentrem['bungaSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-0 right-0 w-18 -scale-x-100 opacity-75">
                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.05rem] sm:text-[2.25rem] text-[#24321F] leading-tight">
                    Dress Code</h2>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 text-xs sm:text-sm text-[#4B5842] leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="relative z-10 flex items-center justify-center gap-3.5 pt-2">
                        @foreach ($dressCodeWarna as $hexWarna)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                title="{{ $hexWarna }}"
                                class="h-11 w-11 rounded-full ring-2 ring-[#FFFDF8] shadow-[0_6px_14px_rgba(36,50,31,0.24)] border border-[#7A1D26]/45"
                                style="background-color: {{ $hexWarna }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="relative overflow-hidden rounded-2xl border-2 border-[#7A1D26]/75 bg-[#FCF8EE]/96 px-6 py-9 text-center text-[#283323] shadow-xl space-y-3 kartu-3d">
                <span aria-hidden="true" class="pointer-events-none absolute inset-[5px] rounded-xl border border-[#B98D4F]/55"></span>
                <img src="{{ $asetTentrem['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 left-2 w-12 opacity-65">
                <img src="{{ $asetTentrem['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-2 right-2 w-12 -scale-x-100 opacity-65">
                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.05rem] sm:text-[2.25rem] text-[#24321F] leading-tight">
                    Live Streaming</h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="relative z-10 text-xs sm:text-sm text-[#4B5842] leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-2">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="tentrem-tombol-forest inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-semibold transition">
                        <svg class="w-4 h-4 text-[#E6CDA2]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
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

{{-- Our Love Story: Alur Pita Crimson Mengular Mengikuti Scroll + Folio Botani Dua-Nada Bergantian --}}
@if ($undangan->fiturAktif('cerita_cinta') && !empty($ceritaList))
    @php
        $romawiBab = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
    @endphp
    <section
        data-layout-cerita="tentrem"
        class="relative py-16 px-5 text-[#283323] overflow-hidden"
        style="background: linear-gradient(180deg, rgba(244,236,220,0.90) 0%, rgba(247,241,227,0.82) 50%, rgba(235,224,203,0.92) 100%);"
    >
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 top-0 h-2.5 opacity-80 border-b border-[#7A1D26]/35"
            style="background-image: url('{{ $asetTentrem['lisTentrem'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
        </div>

        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-[0.12] tentrem-batik-terang"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%);">
        </div>
        <div data-gsap="kiri" aria-hidden="true" class="pointer-events-none absolute top-3 -left-1 z-0 w-24 opacity-70">
            <img src="{{ $asetTentrem['bungaSudut'] }}" alt="" loading="lazy" decoding="async" class="w-full">
        </div>
        <div data-gsap="kanan" aria-hidden="true" class="pointer-events-none absolute top-3 -right-1 z-0 w-24 opacity-70">
            <img src="{{ $asetTentrem['bungaSudut'] }}" alt="" loading="lazy" decoding="async" class="w-full -scale-x-100">
        </div>

        <div class="relative z-10 mx-auto max-w-[404px] space-y-6">
            {{-- Tajuk Cerita Cinta --}}
            <div data-scroll-scrub class="text-center space-y-2">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#7A1D26]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#7A1D26]">
                        {{ $undangan->teksKustom('judul_cerita', 'Our Love Story') }}
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#7A1D26]"></span>
                </div>
                <h2 class="font-kaligrafi text-[2.6rem] sm:text-[2.85rem] leading-tight text-[#24321F]">
                    {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                </h2>
                <div data-gsap="garis" aria-hidden="true" class="flex justify-center pt-0.5">
                    <img src="{{ $asetTentrem['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                        class="w-40 opacity-85">
                </div>
            </div>

            {{-- Wadah Alur Scroll Mengular (Digerakkan Langsung oleh GSAP ScrollTrigger di sinema-scroll.js) --}}
            <div data-alur-cerita class="relative pt-2 pb-4">
                {{-- Jalur SVG Mengular Crimson & Emas Antik --}}
                <svg data-alur-svg aria-hidden="true" preserveAspectRatio="none"
                    class="pointer-events-none absolute inset-0 w-full h-full z-0 overflow-visible">
                    <defs>
                        <linearGradient id="alurTentremCrimson" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#B98D4F" />
                            <stop offset="28%" stop-color="#8B2330" />
                            <stop offset="68%" stop-color="#24321F" />
                            <stop offset="100%" stop-color="#7A1D26" />
                        </linearGradient>
                    </defs>
                    <path data-alur-jejak fill="none" stroke="#8C7558" stroke-opacity="0.34" stroke-width="1.8"
                        stroke-dasharray="4 6" stroke-linecap="round" />
                    <path data-alur-pendar fill="none" stroke="#B98D4F" stroke-opacity="0.38" stroke-width="7.5"
                        stroke-linecap="round" />
                    <path data-alur-garis fill="none" stroke="url(#alurTentremCrimson)" stroke-width="2.8"
                        stroke-linecap="round" />
                </svg>

                {{-- Pin Mawar Crimson Berpendar yang Berjalan Mengikuti Scroll --}}
                <div data-alur-penanda aria-hidden="true"
                    class="pointer-events-none absolute top-0 left-0 z-30 -translate-x-1/2 -translate-y-1/2 flex h-6 w-6 items-center justify-center opacity-0 transition-opacity duration-300">
                    <span class="tentrem-penanda-cincin absolute inset-0 rounded-full bg-[#B98D4F]/70"></span>
                    <span
                        class="relative h-3.5 w-3.5 rounded-full bg-gradient-to-b from-[#9B2836] to-[#63151E] border-2 border-[#FAF4E6] shadow-[0_0_16px_rgba(122,29,38,0.85)]"></span>
                </div>

                {{-- Simpul Awal: Mahkota Gunungan Mini --}}
                <div class="relative z-10 flex justify-center mb-10">
                    <span data-alur-mulai aria-hidden="true"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-[#FFFDF8] border-2 border-[#7A1D26] shadow-[0_0_0_5px_rgba(185,141,79,0.22)]">
                        <img src="{{ $asetTentrem['gunungan'] }}" alt="" loading="lazy" decoding="async"
                            class="w-5 opacity-95">
                    </span>
                </div>

                {{-- Daftar Bab Cerita Bergantian Kiri-Kanan dengan Kontras Perkamen & Hutan Botani --}}
                <div class="relative z-10 space-y-12">
                    @foreach ($ceritaList as $idx => $cerita)
                        @php
                            $urlFotoBab = !$tanpaFoto && !empty($cerita['foto'])
                                ? \App\Support\MediaPublik::url((string) $cerita['foto'])
                                : null;
                            $nomorDuaDigit = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                            $angkaRomawi = $romawiBab[$idx] ?? (string) ($idx + 1);
                            $sisiKiri = $idx % 2 === 0;
                            $kartuGelap = !$sisiKiri;
                        @endphp

                        <div data-alur-bab class="relative {{ $sisiKiri ? 'pl-11 sm:pl-12' : 'pr-11 sm:pr-12' }}">
                            {{-- Segel Lilin Romawi di Sepanjang Jalur Scroll --}}
                            <div data-alur-titik aria-hidden="true"
                                class="tentrem-alur-titik absolute top-11 {{ $sisiKiri ? 'left-0' : 'right-0' }} z-20 flex h-8 w-8 items-center justify-center rounded-full bg-[#FFFDF8] border-2 border-[#7A1D26]/80 font-serif text-[11px] font-bold text-[#7A1D26] shadow-md">
                                {{ $angkaRomawi }}
                            </div>
                            {{-- Cabang Penghubung Halus dari Segel ke Kartu --}}
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-[59px] {{ $sisiKiri ? 'left-8 bg-gradient-to-r' : 'right-8 bg-gradient-to-l' }} z-10 h-[1.5px] w-3.5 sm:w-4 from-[#7A1D26]/80 to-[#B98D4F]/35"></span>

                            {{-- Kartu Folio Botani Dua-Nada (Ganjil: Perkamen Crimson | Genap: Hutan Botani Emas) --}}
                            <article data-alur-kartu
                                class="tentrem-alur-kartu group relative overflow-hidden rounded-2xl p-1.5 kartu-3d {{ $kartuGelap
                                    ? 'border-2 border-[#B98D4F]/80 bg-gradient-to-b from-[#253520] via-[#1F2D1B] to-[#162113] text-[#FAF4E6] shadow-[0_22px_48px_-16px_rgba(14,22,12,0.58)]'
                                    : 'border-2 border-[#7A1D26]/80 bg-[#FCF8EE] text-[#283323] shadow-[0_22px_48px_-16px_rgba(36,50,31,0.28)]' }}">
                                <div
                                    class="relative rounded-xl overflow-hidden {{ $kartuGelap
                                        ? 'border border-[#E6CDA2]/45 bg-gradient-to-b from-[#24341F] to-[#172214]'
                                        : 'border border-[#B98D4F]/65 bg-gradient-to-b from-[#FFFDF8] via-[#FAF4E6] to-[#F3E9D6]' }}">

                                    @if ($kartuGelap)
                                        <div aria-hidden="true"
                                            class="pointer-events-none absolute inset-0 opacity-[0.10] tentrem-batik-gelap"></div>
                                    @endif

                                    {{-- Strip Kepala Kartu Pos dengan Tanggal & Stempel Bab --}}
                                    <div
                                        class="relative z-10 flex items-center justify-between gap-2 px-4 py-2.5 border-b {{ $kartuGelap
                                            ? 'border-[#E6CDA2]/30 bg-[#182415]/60'
                                            : 'border-[#7A1D26]/20 bg-[#F3E9D6]/65' }}">
                                        <span
                                            class="inline-flex items-center gap-1.5 text-[8.5px] font-bold uppercase tracking-[0.26em] {{ $kartuGelap ? 'text-[#E6CDA2]' : 'text-[#7A1D26]' }}">
                                            <span aria-hidden="true"
                                                class="h-1.5 w-1.5 rotate-45 {{ $kartuGelap ? 'bg-[#D68468]' : 'bg-[#7A1D26]' }}"></span>
                                            <span>Chapter {{ $nomorDuaDigit }}</span>
                                        </span>

                                        @if (!empty($cerita['tanggal']))
                                            <span
                                                class="rounded-full px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.16em] {{ $kartuGelap
                                                    ? 'bg-[#7A1D26]/90 border border-[#E6CDA2]/70 text-[#FAF4E6]'
                                                    : 'bg-[#24321F] border border-[#DFC9A6]/70 text-[#FAF4E6]' }}">
                                                {{ $cerita['tanggal'] }}
                                            </span>
                                        @endif
                                    </div>

                                    @if ($urlFotoBab)
                                        {{-- Pelat Foto Kartu Pos Berbingkai Ganda di Dalam Folio --}}
                                        <div data-gsap="potret" class="relative z-10 p-2.5 pb-0">
                                            <div
                                                class="relative overflow-hidden rounded-lg border {{ $kartuGelap ? 'border-[#E6CDA2]/60 bg-[#131C11]' : 'border-[#7A1D26]/55 bg-[#24321F]' }} shadow-sm">
                                                <div data-gsap-scrub="foto" class="w-full">
                                                    <img src="{{ $urlFotoBab }}" alt="{{ $cerita['judul'] ?? 'Cerita Cinta' }}"
                                                        loading="lazy" decoding="async"
                                                        class="w-full aspect-[16/10] object-cover object-[50%_22%] group-hover:scale-[1.04] transition duration-700">
                                                </div>
                                                <span aria-hidden="true"
                                                    class="pointer-events-none absolute inset-1.5 rounded border border-[#FAF4E6]/40"></span>
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Badan Narasi Surat Cinta + Watermark Joglo & Sudut Ukiran --}}
                                    <div class="relative z-10 px-4 pt-3.5 pb-4.5 text-left space-y-2 overflow-hidden">
                                        @if (!$kartuGelap)
                                            <img src="{{ $asetTentrem['jogloUkir'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                                class="pointer-events-none absolute -bottom-2 -right-3 w-36 opacity-[0.10]">
                                        @endif
                                        <img src="{{ $asetTentrem['sudutUkiran'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                            class="pointer-events-none absolute bottom-1.5 right-1.5 w-9 -scale-x-100 -scale-y-100 {{ $kartuGelap ? 'opacity-30 brightness-150' : 'opacity-45' }}">

                                        <span aria-hidden="true"
                                            class="pointer-events-none select-none absolute top-0 right-3 font-serif text-5xl font-bold leading-none {{ $kartuGelap ? 'text-[#E6CDA2]/[0.09]' : 'text-[#B98D4F]/18' }}">
                                            {{ $angkaRomawi }}
                                        </span>

                                        <h3 data-gsap="naik"
                                            class="relative z-10 font-serif text-[1.12rem] sm:text-[1.18rem] font-bold leading-snug pr-8 {{ $kartuGelap ? 'text-[#FFFDF7]' : 'text-[#24321F]' }}">
                                            {{ $cerita['judul'] ?? '' }}
                                        </h3>

                                        <div aria-hidden="true" class="relative z-10 flex items-center gap-1.5">
                                            <span class="h-px w-8 {{ $kartuGelap ? 'bg-[#E6CDA2]/70' : 'bg-[#7A1D26]/65' }}"></span>
                                            <span class="h-1 w-1 rotate-45 {{ $kartuGelap ? 'bg-[#D68468]' : 'bg-[#B98D4F]' }}"></span>
                                        </div>

                                        <p data-gsap="teks" data-gsap-delay="0.06"
                                            class="relative z-10 text-xs sm:text-[12.5px] leading-[1.8] {{ $kartuGelap ? 'text-[#EFE5D1]/90' : 'text-[#43513B]' }}">
                                            {{ $cerita['cerita'] ?? '' }}
                                        </p>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                {{-- Simpul Akhir: Segel Monogram Pasangan (Menyala Crimson-Emas Saat Alur Scroll Sampai Bawah) --}}
                <div class="relative z-10 flex justify-center mt-10">
                    <div data-alur-akhir
                        class="tentrem-alur-akhir inline-flex items-center gap-2 rounded-full border-2 border-[#7A1D26]/75 bg-[#FFFDF8] px-4 py-1.5 text-[#24321F] shadow-md">
                        <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#B98D4F]"></span>
                        <span class="font-serif text-xs font-bold tracking-[0.16em]">
                            {{ $undangan->inisialPria() }} <span class="font-kaligrafi text-sm font-normal text-[#D68468]">&amp;</span> {{ $undangan->inisialWanita() }}
                        </span>
                        <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#B98D4F]"></span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    <section data-layout-galeri="tentrem" class="relative bg-[#1E2B19] py-14 px-5 text-[#FAF4E6] overflow-hidden">
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-[0.09] tentrem-batik-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 14%, rgba(0,0,0,0.92) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 14%, rgba(0,0,0,0.92) 86%, transparent 100%);">
        </div>

        <div data-scroll-scrub class="relative z-10 text-center mb-6 overflow-hidden space-y-2">
            <div data-gsap="kiri">
                <h2 class="scroll-scrub-kiri font-kaligrafi text-[2.25rem] sm:text-[2.5rem] tracking-[0.02em] text-[#FFFDF7] leading-tight">
                    {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}</h2>
            </div>
            <div data-gsap="kanan" data-gsap-delay="0.06">
                <div class="scroll-scrub-kanan flex items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E3C698]">
                    <span class="h-px w-10 bg-[#DFC9A6]/55"></span>
                    <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                    <span class="h-px w-10 bg-[#DFC9A6]/55"></span>
                </div>
            </div>
        </div>

        <div class="relative z-10 mx-auto max-w-[404px] grid grid-cols-2 items-stretch gap-3">
            @foreach ($undangan->daftarGaleri as $galeri)
                @php
                    $slotGaleri = $loop->index % 10;
                    $terakhirGaleri = $loop->last;
                    $kelasTile = match ($slotGaleri) {
                        0, 5 => 'col-span-2 aspect-[16/10] rounded-xl',
                        1, 6 => $terakhirGaleri ? 'col-span-2 aspect-[16/10] rounded-xl' : 'col-span-1 aspect-[3/4] rounded-xl',
                        2, 7 => 'col-span-1 aspect-[3/4] rounded-xl',
                        3 => $terakhirGaleri ? 'col-span-2 aspect-[16/10] rounded-xl' : 'col-span-1 aspect-square rounded-xl',
                        4 => 'col-span-1 aspect-square rounded-xl',
                        8 => $terakhirGaleri ? 'col-span-2 aspect-[16/10] rounded-xl' : 'col-span-1 aspect-[4/5] rounded-xl',
                        default => 'col-span-1 aspect-[4/5] rounded-xl',
                    };
                    $posisiFokus = in_array($slotGaleri, [3], true) ? 'object-center' : 'object-[50%_22%]';
                @endphp
                <button type="button" @click="bukaGaleri(@js($galeri->urlFoto()), @js($galeri->keterangan))"
                    data-gsap="potret" data-gsap-delay="{{ number_format(($loop->index % 2) * 0.08, 2, '.', '') }}"
                    class="group relative overflow-hidden border-[2px] border-[#DFC9A6]/75 bg-[#162013] shadow-xl cursor-pointer kartu-3d {{ $kelasTile }}">
                    <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri Foto' }}"
                        loading="lazy" decoding="async"
                        class="w-full h-full object-cover {{ $posisiFokus }} group-hover:scale-105 transition duration-700">
                    @if ($galeri->keterangan)
                        <span
                            class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#162013]/92 via-[#162013]/45 to-transparent px-3 py-2 text-left text-[10.5px] font-medium text-[#FAF4E6] opacity-0 group-hover:opacity-100 transition duration-300">
                            {{ $galeri->keterangan }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>

        <div data-gsap="garis"
            class="relative z-10 mt-7 flex flex-col items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E3C698]/90">
            <div class="flex items-center justify-center gap-3">
                <span class="h-px w-10 bg-[#DFC9A6]/50"></span>
                <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                <span class="h-px w-10 bg-[#DFC9A6]/50"></span>
            </div>
            <img src="{{ $asetTentrem['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="w-44 sm:w-52 opacity-90 brightness-125">
        </div>
    </section>
@endif

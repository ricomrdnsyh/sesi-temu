@if ($undangan->fiturAktif('ayat_pembuka'))
    {{-- Ayat Pembuka: Kanvas Sinema Beveled & Prasasti Pull-Quote Pusaka --}}
    <section data-section-pembuka="pusaka"
        class="relative bg-gradient-to-b from-[#111113] via-[#17171B] to-[#121215] shadow-[0_-2px_0_0_#111113] text-[#F5F3EC] px-5 pt-11 pb-16 overflow-hidden">
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-[0.11] pusaka-kawung-pola"
            style="-webkit-mask-image: radial-gradient(ellipse 88% 78% at 50% 45%, rgba(0,0,0,0.95) 0%, transparent 100%); mask-image: radial-gradient(ellipse 88% 78% at 50% 45%, rgba(0,0,0,0.95) 0%, transparent 100%);">
        </div>

        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-6 h-72 opacity-45"
            style="background: radial-gradient(ellipse 72% 58% at 50% 38%, rgba(212,175,55,0.16) 0%, transparent 72%);">
        </div>

        {{-- Aksen Ukiran Emas Sudut Atas & Mawar Halus di Sudut Bawah Latar Obsidian --}}
        <img src="{{ $asetPusaka['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy"
            decoding="async"
            class="pointer-events-none absolute top-2 left-2 w-16 sm:w-20 opacity-40">
        <img src="{{ $asetPusaka['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy"
            decoding="async"
            class="pointer-events-none absolute top-2 right-2 w-16 sm:w-20 -scale-x-100 opacity-40">
        <img src="{{ $asetPusaka['mawarSudut'] }}" alt="" aria-hidden="true" loading="lazy"
            decoding="async"
            class="pointer-events-none absolute bottom-4 left-0 w-24 sm:w-28 -scale-y-100 opacity-[0.26]">
        <img src="{{ $asetPusaka['mawarSudut'] }}" alt="" aria-hidden="true" loading="lazy"
            decoding="async"
            class="pointer-events-none absolute bottom-4 right-0 w-24 sm:w-28 -scale-x-100 -scale-y-100 opacity-[0.26]">

        <div class="relative z-10 mx-auto max-w-[404px]">
            {{-- Tajuk Editorial Minimalis di Puncak --}}
            <div data-gsap="turun" class="flex items-center justify-between gap-3 px-1 pb-4">
                <div class="flex items-center gap-2">
                    <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#D4AF37]"></span>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#E8D08B]">
                        The Wedding Of
                    </p>
                </div>
                <span aria-hidden="true"
                    class="h-px flex-1 bg-gradient-to-r from-[#D4AF37]/55 via-[#D4AF37]/20 to-transparent"></span>
                <span class="font-serif text-[11px] tracking-[0.22em] text-[#F5F3EC]/70 uppercase">
                    {{ $undangan->inisialPria() }} &middot; {{ $undangan->inisialWanita() }}
                </span>
            </div>

            {{-- Bingkai Foto Pembuka Potongan Sudut (Beveled Heritage Frame, Rasio ~8:7) --}}
            @if (!$tanpaFoto && !empty($urlFotoPembuka))
                <div data-gsap="potret" class="relative z-10 drop-shadow-[0_24px_38px_rgba(0,0,0,0.72)]">
                    <div
                        class="pusaka-kartu-bevel bg-gradient-to-br from-[#F3DF9E] via-[#C9A23F] to-[#8E6F24] p-[1.5px]">
                        <div class="pusaka-kartu-bevel-isi relative overflow-hidden bg-[#111113]">
                            <img src="{{ $urlFotoPembuka }}"
                                alt="{{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                                data-gsap-scrub="foto" loading="lazy" decoding="async"
                                class="w-full aspect-[4/3.5] object-cover object-[50%_20%]">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                style="background: linear-gradient(180deg, rgba(14,14,16,0.28) 0%, rgba(14,14,16,0) 36%, rgba(14,14,16,0.62) 100%);">
                            </div>

                            {{-- Nama Pasangan Halus di Kaki Foto --}}
                            <div class="absolute inset-x-0 bottom-5 z-10 px-4 text-center">
                                <p
                                    class="font-kaligrafi text-[1.65rem] sm:text-[1.85rem] leading-none text-[#FAF8F2] drop-shadow-[0_2px_10px_rgba(0,0,0,0.85)]">
                                    {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Segel Monogram Wajik Ganda sebagai Penghubung Foto & Prasasti Ayat --}}
            <div data-gsap="mekar"
                class="relative z-20 {{ !$tanpaFoto && !empty($urlFotoPembuka) ? '-mt-5 mb-2' : 'mt-1 mb-5' }} flex items-center justify-center">
                <div
                    class="inline-flex items-center gap-3 px-4 py-1.5 bg-[#111113] border border-[#D4AF37]/75 shadow-[0_12px_26px_-8px_rgba(0,0,0,0.85)]">
                    <span data-gsap="kiri"
                        class="fx-slide-left font-serif text-lg sm:text-xl font-semibold tracking-[0.14em] text-[#FAF8F2]">
                        {{ $undangan->inisialPria() }}
                    </span>
                    <span aria-hidden="true"
                        class="inline-flex h-5 w-5 rotate-45 items-center justify-center border border-[#E8D08B] bg-gradient-to-br from-[#2B2B32] to-[#141416]">
                        <span class="-rotate-45 font-kaligrafi text-xs text-[#F6E9BC] leading-none">&amp;</span>
                    </span>
                    <span data-gsap="kanan"
                        class="fx-slide-right font-serif text-lg sm:text-xl font-semibold tracking-[0.14em] text-[#FAF8F2]">
                        {{ $undangan->inisialWanita() }}
                    </span>
                </div>
            </div>

            {{-- Prasasti Kutipan Ayat Bergaya Editorial Pull-Quote Rata Kiri --}}
            @if ($undangan->kutipan_ayat)
                <div class="relative z-10 {{ !$tanpaFoto && !empty($urlFotoPembuka) ? '-mt-4 pt-2' : '' }}">
                    <div
                        class="pusaka-kartu-bevel bg-gradient-to-b from-[#D4AF37]/55 via-[#D4AF37]/25 to-[#D4AF37]/55 p-[1px]">
                        <div
                            class="pusaka-kartu-bevel-isi relative bg-gradient-to-b from-[#1D1D22] via-[#17171B] to-[#131317] px-5 sm:px-6 {{ !$tanpaFoto && !empty($urlFotoPembuka) ? 'pt-8' : 'pt-6' }} pb-6 text-left overflow-hidden">
                            <div aria-hidden="true"
                                class="pointer-events-none absolute inset-0 opacity-[0.07] pusaka-kawung-pola">
                            </div>

                            <div class="relative z-10 flex items-stretch gap-4">
                                {{-- Garis Aksen Vertikal Prada Emas di Kiri --}}
                                <div aria-hidden="true" class="flex flex-col items-center shrink-0 pt-1">
                                    <span class="h-2 w-2 rotate-45 bg-[#D4AF37]"></span>
                                    <span
                                        class="mt-2 w-[2px] flex-1 bg-gradient-to-b from-[#D4AF37] via-[#C9A23F]/45 to-transparent"></span>
                                </div>

                                <div class="min-w-0 space-y-3.5">
                                    <blockquote data-gsap="teks" data-gsap-delay="0.06"
                                        class="font-serif text-[14.5px] sm:text-[15.5px] leading-[1.82] tracking-[0.01em] text-[#F5F3EC]/92">
                                        &ldquo;{{ $undangan->kutipan_ayat }}&rdquo;
                                    </blockquote>

                                    <div data-gsap="garis"
                                        class="flex items-center justify-between gap-3 pt-2.5 border-t border-[#D4AF37]/25">
                                        <span class="text-[9px] font-bold uppercase tracking-[0.28em] text-[#E8D08B]">
                                            Doa &amp; Ikatan Suci
                                        </span>
                                        <img src="{{ $asetPusaka['gunungan'] }}" alt="" aria-hidden="true"
                                            loading="lazy" decoding="async"
                                            class="w-5 opacity-80">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Ornamen Ukiran Emas Pengunci Bawah --}}
            <div aria-hidden="true" data-gsap="naik" class="relative z-10 pt-5 pb-1 flex flex-col items-center gap-2">
                <span class="h-3.5 w-px bg-gradient-to-b from-[#D4AF37]/80 to-[#D4AF37]/20"></span>
                <img src="{{ $asetPusaka['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                    class="w-56 sm:w-64 opacity-90 drop-shadow-[0_4px_12px_rgba(0,0,0,0.65)]">
            </div>
        </div>

        {{-- Transisi Ambang Gapura Beveled Emas Menyatu ke Seksi Mempelai Alabaster --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-20 leading-none">
            <svg viewBox="0 0 480 34" preserveAspectRatio="none" class="block w-full h-7 sm:h-8">
                <path d="M0 34 L0 26 L168 26 L194 10 L286 10 L312 26 L480 26 L480 34 Z" fill="#F4F3EE" />
                <path d="M0 26 L168 26 L194 10 L286 10 L312 26 L480 26" fill="none" stroke="#D4AF37"
                    stroke-width="1.6" />
                <path d="M0 22 L166 22 L192 6 L288 6 L314 22 L480 22" fill="none" stroke="#F6E9BC"
                    stroke-width="0.7" opacity="0.45" />
                <polygon points="240,4 246,10 240,16 234,10" fill="#141416" stroke="#E8D08B" stroke-width="1.3" />
            </svg>
        </div>
    </section>
@endif

{{-- Mempelai: Plakat Galeri Pusaka (Split-Backdrop Obsidian/Alabaster & Bingkai Potongan Sudut Prada Emas) --}}
<section data-layout-mempelai="pusaka"
    class="relative bg-[#F4F3EE] pt-10 pb-16 px-5 text-[#1A1A1E] overflow-hidden">
    <div aria-hidden="true"
        class="pointer-events-none absolute inset-0 opacity-[0.045] pusaka-kawung-pola"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%);">
    </div>
    <img src="{{ $asetPusaka['mawarSudut'] }}" alt="" aria-hidden="true" loading="lazy"
        decoding="async" class="pointer-events-none absolute top-0 left-0 w-24 opacity-45">
    <img src="{{ $asetPusaka['mawarSudut'] }}" alt="" aria-hidden="true" loading="lazy"
        decoding="async" class="pointer-events-none absolute top-0 right-0 w-24 -scale-x-100 opacity-45">

    <div class="relative z-10 mx-auto max-w-[404px] space-y-9">
        <div class="text-center space-y-2.5 px-2">
            <div data-gsap="turun">
                <img src="{{ $asetPusaka['gunungan'] }}" alt="" loading="lazy" decoding="async"
                    class="w-11 mx-auto drop-shadow-[0_4px_10px_rgba(17,17,19,0.22)] animasi-ayun-3d">
            </div>

            <div data-gsap="turun" data-gsap-delay="0.04" class="flex items-center justify-center gap-2.5 pt-0.5">
                <span aria-hidden="true" class="h-px w-9 bg-gradient-to-r from-transparent to-[#C9A23F]"></span>
                <p class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#8E6F24]">
                    The Bride &amp; Groom
                </p>
                <span aria-hidden="true" class="h-px w-9 bg-gradient-to-l from-transparent to-[#C9A23F]"></span>
            </div>

            <h2 data-gsap="naik"
                class="font-kaligrafi text-[2.25rem] sm:text-[2.45rem] leading-[1.14] tracking-[0.01em] text-[#18181B]">
                {{ $undangan->teksKustom('judul_mempelai', 'We Are Getting Married!') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.08" class="text-xs text-[#3A3A42] leading-relaxed max-w-[310px] mx-auto">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan upacara pernikahan putra-putri kami:') }}
            </p>
        </div>

        @php
            $daftarMempelaiPusaka = [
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

        @foreach ($daftarMempelaiPusaka as $m)
            <article data-gsap="kartu"
                class="group relative rounded-[1.75rem] border border-[#C9A23F]/65 bg-[#FAF9F5] shadow-[0_24px_52px_-20px_rgba(14,14,16,0.34)] overflow-hidden">
                {{-- Header Prasasti Obsidian Tipis di Puncak Kartu --}}
                <div
                    class="relative z-20 flex items-center justify-between px-5 py-2.5 bg-[#141416] border-b border-[#D4AF37]/40">
                    <div class="flex items-center gap-2">
                        <span class="font-serif text-[11px] font-semibold text-[#E8D08B]">{{ $m['nomor'] }}</span>
                        <span aria-hidden="true" class="h-3 w-px bg-[#D4AF37]/45"></span>
                        <span class="text-[9px] font-semibold uppercase tracking-[0.3em] text-[#F5F3EC]/85">
                            {{ $m['labelInggris'] }}
                        </span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#D4AF37]"></span>
                        <span class="text-[9px] font-bold uppercase tracking-[0.24em] text-[#E8D08B]">
                            {{ $m['peran'] }}
                        </span>
                    </div>
                </div>

                {{-- Panggung Potret Split-Backdrop (Kanopi Obsidian Joglo-Kawung & Alas Alabaster) --}}
                <div class="relative pt-7 pb-6 px-5">
                    {{-- Kanopi Atas Obsidian dengan Sketsa Pendopo Joglo, Batik Kawung & Pendar Emas --}}
                    <div aria-hidden="true"
                        class="pointer-events-none absolute inset-x-0 top-0 h-[55%] bg-gradient-to-b from-[#151518] via-[#1B1B20] to-[#131316] overflow-hidden">
                        <img src="{{ $asetPusaka['latarPusaka'] }}" alt="" loading="lazy" decoding="async"
                            class="absolute inset-0 w-full h-full object-cover object-bottom grayscale opacity-[0.18]">
                        <div class="absolute inset-0 opacity-[0.11] pusaka-kawung-pola"></div>
                        <div class="absolute inset-0 opacity-75"
                            style="background: radial-gradient(ellipse 74% 85% at 50% 45%, rgba(212,175,55,0.22) 0%, transparent 72%);">
                        </div>
                        {{-- Watermark Monogram Halus di Latar Gelap --}}
                        <span
                            class="absolute -bottom-6 {{ $loop->first ? '-left-3' : '-right-3' }} font-serif text-[8.5rem] font-bold leading-none text-[#F6E9BC]/[0.05] select-none">
                            {{ $m['inisial'] }}
                        </span>
                        <div class="absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-[#C9A23F]/20 via-[#D4AF37]/80 to-[#C9A23F]/20">
                        </div>
                    </div>

                    {{-- Bingkai Potret Kubah Gapura Pusaka + Rangkaian Mawar Monokrom & Kupu Emas --}}
                    <div data-gsap="potret"
                        class="relative z-10 mx-auto w-[238px] sm:w-[254px]">
                        {{-- Permata Wajik Halus di Puncak Kubah Gapura --}}
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -top-2 left-1/2 -translate-x-1/2 z-30 flex h-4 w-4 rotate-45 items-center justify-center bg-[#141416] border border-[#E8D08B] shadow-[0_4px_10px_rgba(0,0,0,0.6)]">
                            <span class="h-1.5 w-1.5 bg-[#E8D08B]"></span>
                        </span>

                        {{-- Bingkai Kubah Lengkung Obsidian-Prada Emas Ramping & Modern --}}
                        <div
                            class="relative rounded-t-[8rem] rounded-b-[1.35rem] bg-gradient-to-b from-[#F3DF9E] via-[#C9A23F] to-[#8E6F24] p-[1.5px] shadow-[0_22px_44px_-14px_rgba(12,12,15,0.48)]">
                            <div class="rounded-t-[7.9rem] rounded-b-[1.25rem] bg-[#141416] p-[5px]">
                                <div
                                    class="relative aspect-[4/4.95] rounded-t-[7.6rem] rounded-b-[1rem] overflow-hidden bg-[#18181B]">
                                    @if (!$tanpaFoto && $m['foto'])
                                        <div data-gsap-scrub="foto" class="w-full h-full">
                                            <img src="{{ $m['foto'] }}" alt="{{ $m['lengkap'] }}" loading="lazy"
                                                decoding="async"
                                                class="w-full h-full object-cover object-[50%_15%] scale-[1.02] group-hover:scale-[1.06] transition duration-700">
                                        </div>
                                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                            style="background: linear-gradient(180deg, rgba(14,14,16,0.12) 0%, rgba(14,14,16,0) 44%, rgba(14,14,16,0.30) 100%);">
                                        </div>
                                    @else
                                        <div
                                            class="relative w-full h-full flex flex-col items-center justify-center gap-2.5 bg-gradient-to-b from-[#26262C] via-[#19191D] to-[#111113] text-[#F6E9BC]">
                                            <div aria-hidden="true"
                                                class="pointer-events-none absolute inset-0 opacity-[0.14] pusaka-kawung-pola">
                                            </div>
                                            <span
                                                class="relative z-10 text-[9px] font-semibold uppercase tracking-[0.34em] text-[#D4AF37]">
                                                {{ $m['labelInggris'] }}
                                            </span>
                                            <span
                                                class="relative z-10 font-serif text-6xl font-semibold leading-none">
                                                {{ $m['inisial'] }}
                                            </span>
                                            <span aria-hidden="true"
                                                class="relative z-10 h-px w-12 bg-gradient-to-r from-transparent via-[#D4AF37]/80 to-transparent"></span>
                                        </div>
                                    @endif

                                    {{-- Garis Prada Emas Halus di Dalam Kubah --}}
                                    <span aria-hidden="true"
                                        class="pointer-events-none absolute inset-2 rounded-t-[7.2rem] rounded-b-[0.75rem] border border-[#F6E9BC]/40"></span>
                                </div>
                            </div>
                        </div>

                        {{-- Rangkaian Mawar Monokrom, Lili Putih & Kupu Emas Memeluk Alas Bingkai --}}
                        <div data-gsap="bunga-mekar" data-gsap-delay="0.10" aria-hidden="true"
                            class="pointer-events-none absolute -bottom-5 -inset-x-6 z-30 w-[calc(100%+48px)] max-w-none origin-bottom">
                            <img src="{{ $asetPusaka['bungaBawah'] }}" alt="" loading="lazy" decoding="async"
                                class="block w-full drop-shadow-[0_6px_12px_rgba(14,14,16,0.22)]">
                        </div>
                    </div>
                </div>

                {{-- Prasasti Biodata Mempelai (Bersih & Lapang Tanpa Menutupi Foto) --}}
                <div data-gsap="{{ $m['arah'] }}" class="relative px-6 pt-4 pb-7 text-center space-y-2.5">
                    <div class="space-y-1">
                        <p
                            class="font-kaligrafi text-[2.6rem] sm:text-[2.85rem] text-[#141416] leading-[1.06] pt-0.5">
                            {{ $m['panggilan'] }}
                        </p>
                        <h3 class="font-serif text-[1.04rem] sm:text-[1.1rem] font-bold tracking-[0.01em] text-[#1F1F24] leading-snug">
                            {{ $m['lengkap'] }}
                        </h3>
                    </div>

                    @if ($m['ayah'] || $m['ibu'])
                        <div
                            class="mx-auto max-w-[320px] rounded-xl bg-[#F2EFE7]/90 border border-[#C9A23F]/38 px-4 py-3 space-y-1">
                            <div class="flex items-center justify-center gap-2">
                                <span aria-hidden="true" class="h-px w-5 bg-[#C9A23F]/65"></span>
                                <span class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#8E6F24]">
                                    {{ $m['labelOrtu'] }}
                                </span>
                                <span aria-hidden="true" class="h-px w-5 bg-[#C9A23F]/65"></span>
                            </div>
                            <p class="text-[11.5px] sm:text-xs font-medium text-[#2E2E35] leading-relaxed">
                                {{ $m['ayah'] }} &amp; {{ $m['ibu'] }}
                            </p>
                        </div>
                    @endif

                    @if ($m['instagram'] !== '')
                        <div class="pt-1">
                            <a href="https://instagram.com/{{ $m['instagram'] }}" target="_blank" rel="noopener"
                                class="inline-flex items-center gap-1.5 rounded-full bg-[#161619] border border-[#D4AF37]/65 px-4 py-1.5 text-[11px] font-medium text-[#F6E9BC] shadow-[0_8px_20px_-8px_rgba(14,14,16,0.55)] hover:bg-[#0D0D0F] active:scale-95 transition">
                                <svg class="w-3.5 h-3.5 text-[#E8D08B]" viewBox="0 0 24 24" fill="none"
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

                {{-- Garis Aksen Prada Emas di Dasar Kartu --}}
                <div aria-hidden="true"
                    class="h-[3px] w-full bg-gradient-to-r from-[#161619] via-[#D4AF37] to-[#161619]"></div>
            </article>

            @if ($loop->first)
                <div class="flex items-center justify-center gap-4 py-1" aria-hidden="true">
                    <span data-gsap="garis"
                        class="h-px flex-1 max-w-[96px] bg-gradient-to-r from-transparent via-[#C9A23F] to-[#18181B]/70"></span>
                    <div data-gsap="mekar" class="relative flex items-center justify-center w-12 h-12">
                        <span class="absolute inset-1 rotate-45 rounded-[6px] border border-[#C9A23F]/80"></span>
                        <span
                            class="absolute inset-2 rotate-45 rounded-[4px] bg-gradient-to-br from-[#2B2B31] to-[#141416] border border-[#F6E9BC]/70 shadow-md"></span>
                        <span
                            class="relative z-10 font-kaligrafi text-2xl text-[#F6E9BC] leading-none pt-0.5">&amp;</span>
                    </div>
                    <span data-gsap="garis"
                        class="h-px flex-1 max-w-[96px] bg-gradient-to-l from-transparent via-[#C9A23F] to-[#18181B]/70"></span>
                </div>
            @endif
        @endforeach
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    <div data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
        class="relative h-80 sm:h-[22rem] w-full overflow-hidden bg-[#18181B]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Momen Bahagia {{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                loading="lazy" decoding="async"
                class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-[50%_40%]"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, rgba(244,243,238,0.55) 0%, rgba(244,243,238,0.14) 10%, rgba(24,24,27,0) 22%, rgba(24,24,27,0) 74%, rgba(24,24,27,0.58) 89%, #18181B 100%);">
        </div>
    </div>
@endif

@if ($undangan->fiturAktif('hitung_mundur') && $acaraPertama && $isoTarget)
    <section data-layout-countdown="pusaka" x-data="{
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
        class="relative -mt-px bg-[#18181B] shadow-[0_0_0_2px_#18181B] text-[#F5F3EC] px-6 pt-12 pb-16 text-center overflow-hidden">
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-[0.12] pusaka-kawung-pola"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 22%, rgba(0,0,0,0.9) 78%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 22%, rgba(0,0,0,0.9) 78%, transparent 100%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 74% 56% at 50% 48%, rgba(212,175,55,0.12) 0%, transparent 74%);">
        </div>

        <div class="relative z-10 max-w-md mx-auto space-y-5">
            <img src="{{ $asetPusaka['gunungan'] }}" alt="" data-gsap="turun" loading="lazy"
                decoding="async" class="w-14 mx-auto drop-shadow-lg">

            <div data-gsap="naik" class="space-y-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#D4B46A]/80"></span>
                    <p class="text-[9.5px] font-semibold uppercase tracking-[0.34em] text-[#D4B46A]">
                        Menuju Hari Bahagia
                    </p>
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#D4B46A]/80"></span>
                </div>
                <h2
                    class="font-kaligrafi text-[2.25rem] sm:text-[2.5rem] tracking-[0.02em] text-[#FAF8F2] leading-tight">
                    {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}</h2>
            </div>

            {{-- Prasasti Bevel Obsidian-Emas Tunggal Khas Jawa Pusaka --}}
            <div data-gsap="kartu" class="pusaka-kartu-bevel bg-gradient-to-br from-[#F3DF9E] via-[#C9A23F] to-[#8E6F24] p-[1.5px] shadow-[0_22px_48px_-14px_rgba(0,0,0,0.82)] panggung-3d">
                <div class="pusaka-kartu-bevel-isi relative bg-[#121215] overflow-hidden">
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.14] pusaka-kawung-pola"></div>
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                        style="background: radial-gradient(ellipse 75% 65% at 50% 60%, rgba(212,175,55,0.16) 0%, transparent 72%);">
                    </div>

                    <div class="relative z-10 flex items-center justify-center gap-2.5 border-b border-[#D4AF37]/35 bg-[#18181D]/90 px-4 py-2">
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#D4AF37]"></span>
                        <span class="text-[9.5px] font-bold uppercase tracking-[0.28em] text-[#E8D08B]">
                            {{ $acaraPertama->tanggal_acara->locale('id')->translatedFormat('d F Y') }}
                        </span>
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#D4AF37]"></span>
                    </div>

                    <div class="relative z-10 grid grid-cols-4 divide-x divide-[#D4AF37]/25 py-5 px-2">
                        @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                            <div data-gsap="mekar" data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                class="flex flex-col items-center px-1">
                                <div class="font-serif text-[1.8rem] sm:text-[2.15rem] font-bold leading-none text-[#FAF8F2] tabular-nums drop-shadow-[0_2px_10px_rgba(212,175,55,0.22)]"
                                    x-text="{{ $var }}"
                                    x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                                    00</div>
                                <span aria-hidden="true" class="my-2 h-1 w-1 rotate-45 bg-[#D4AF37]/80"></span>
                                <div class="text-[9px] uppercase tracking-[0.22em] font-semibold text-[#E8D08B]">
                                    {{ $label }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <p data-gsap="teks" class="text-xs text-[#F5F3EC]/84 max-w-xs mx-auto leading-relaxed pt-1">
                {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Merupakan kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.') }}
            </p>

            @if ($googleCalUrl)
                <div data-gsap="mekar" data-gsap-delay="0.06" class="pt-1">
                    <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                        class="pusaka-tombol-emas inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs sm:text-sm font-semibold transition">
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
            {{-- Transisi Gapura Beveled Oktagonal Pusaka Emas ke Panggung Alabaster --}}
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-20 leading-none">
                <svg viewBox="0 0 480 40" preserveAspectRatio="none" class="block w-full h-9 sm:h-10">
                    <path d="M0 40 L0 30 L124 30 L164 10 L316 10 L356 30 L480 30 L480 40 Z" fill="#F5F4EF" />
                    <path d="M0 30 L124 30 L164 10 L316 10 L356 30 L480 30" fill="none" stroke="#D4AF37"
                        stroke-width="1.8" />
                    <path d="M0 25 L122 25 L162 5 L318 5 L358 25 L480 25" fill="none" stroke="#F6E9BC"
                        stroke-width="0.8" opacity="0.55" />
                    <polygon points="240,4 246,10 240,16 234,10" fill="#18181B" stroke="#E8D08B" stroke-width="1.3" />
                </svg>
            </div>
        @endif
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    {{-- Rangkaian Acara: Serat Ulem Keraton di Atas Panggung Alabaster Pusaka --}}
    <section data-layout-acara="pusaka"
        class="relative -mt-px bg-gradient-to-b from-[#F5F4EF] via-[#EFECE3] to-[#E8E4D8] border-b border-[#C9A23F]/50 px-5 pt-9 pb-16 overflow-hidden text-[#1A1A1E]">
        <svg aria-hidden="true" class="pointer-events-none absolute inset-0 w-full h-full opacity-[0.08]"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 10%, rgba(0,0,0,0.92) 90%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 10%, rgba(0,0,0,0.92) 90%, transparent 100%);">
            <defs>
                <pattern id="pusaka-acara-kawung" width="52" height="52" patternUnits="userSpaceOnUse">
                    <path d="M26 0 L52 26 L26 52 L0 26 Z" fill="none" stroke="#8E6F24" stroke-width="0.65" opacity="0.6" />
                    <rect x="16" y="16" width="20" height="20" transform="rotate(45 26 26)" fill="none" stroke="#3F3F46" stroke-width="0.9" />
                    <circle cx="26" cy="26" r="3" fill="none" stroke="#8E6F24" stroke-width="0.9" />
                    <circle cx="26" cy="11" r="1.6" fill="#8E6F24" opacity="0.65" />
                    <circle cx="26" cy="41" r="1.6" fill="#8E6F24" opacity="0.65" />
                    <circle cx="11" cy="26" r="1.6" fill="#8E6F24" opacity="0.65" />
                    <circle cx="41" cy="26" r="1.6" fill="#8E6F24" opacity="0.65" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#pusaka-acara-kawung)" />
        </svg>
        <img src="{{ $asetPusaka['mawarSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-0 left-0 w-24 opacity-40">
        <img src="{{ $asetPusaka['mawarSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-0 right-0 w-24 -scale-x-100 opacity-40">

        <div class="relative z-10 mx-auto max-w-[408px] space-y-7">
            <div class="text-center space-y-2">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C9A23F]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#8E6F24]">
                        Waktu &amp; Tempat
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C9A23F]"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.25rem] sm:text-[2.5rem] tracking-[0.02em] text-[#18181B] leading-tight">
                    {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}
                </h2>
                <div data-gsap="garis" aria-hidden="true" class="flex justify-center">
                    <img src="{{ $asetPusaka['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                        class="w-36 sm:w-40 opacity-85">
                </div>
            </div>

            <div>
                @foreach ($undangan->daftarAcara as $acara)
                    @php
                        $nomorAcara = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                    @endphp

                    <article data-gsap="kartu" class="relative drop-shadow-[0_18px_30px_rgba(20,20,24,0.20)]">
                        <div
                            class="pusaka-kartu-bevel bg-gradient-to-br from-[#F3DF9E] via-[#C9A23F] to-[#8E6F24] p-[1.5px]">
                            <div class="pusaka-kartu-bevel-isi flex items-stretch bg-[#FAF9F5] overflow-hidden">
                                {{-- Pilar Tanggal Vertikal Obsidian-Emas (Sisi Kiri) --}}
                                <div
                                    class="relative w-[88px] sm:w-[98px] shrink-0 bg-gradient-to-b from-[#1E1E24] via-[#151519] to-[#0E0E11] px-2 py-5 flex flex-col items-center justify-between text-center text-[#FAF8F2] border-r border-[#D4AF37]/65 overflow-hidden">
                                    <div aria-hidden="true"
                                        class="pointer-events-none absolute inset-0 opacity-[0.14] pusaka-kawung-pola">
                                    </div>
                                    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                        style="background: radial-gradient(circle at 50% 45%, rgba(212,175,55,0.16) 0%, transparent 72%);">
                                    </div>

                                    {{-- Nomor Urut Acara --}}
                                    <div data-gsap="turun" class="relative z-10 flex flex-col items-center gap-1">
                                        <span class="text-[8.5px] font-bold uppercase tracking-[0.26em] text-[#D4AF37]">
                                            ACARA
                                        </span>
                                        <span
                                            class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-[#D4AF37]/70 bg-[#141416] font-serif text-[11px] font-bold text-[#F6E9BC]">
                                            {{ $nomorAcara }}
                                        </span>
                                    </div>

                                    {{-- Blok Tanggal Vertikal --}}
                                    <div data-gsap="kiri" class="relative z-10 my-4 flex flex-col items-center">
                                        <span
                                            class="text-[9px] font-semibold uppercase tracking-[0.22em] text-[#E8D08B]">
                                            {{ $acara->tanggal_acara->locale('id')->translatedFormat('l') }}
                                        </span>
                                        <span
                                            class="my-1 font-serif text-[2.45rem] sm:text-[2.7rem] font-bold leading-none text-[#FAF8F2] tabular-nums drop-shadow-[0_2px_10px_rgba(212,175,55,0.28)]">
                                            {{ $acara->tanggal_acara->format('d') }}
                                        </span>
                                        <span
                                            class="text-[9.5px] font-bold uppercase tracking-[0.14em] text-[#F6E9BC] leading-tight">
                                            {{ $acara->tanggal_acara->locale('id')->translatedFormat('F') }}
                                        </span>
                                        <span
                                            class="mt-0.5 text-[10px] font-semibold tracking-[0.24em] text-[#C9A23F]">
                                            {{ $acara->tanggal_acara->format('Y') }}
                                        </span>
                                    </div>

                                    {{-- Ornamen Kunci Bawah Pilar --}}
                                    <div aria-hidden="true" class="relative z-10 flex flex-col items-center gap-1.5">
                                        <span class="h-5 w-px bg-gradient-to-b from-[#D4AF37]/75 to-transparent"></span>
                                        <span class="h-2 w-2 rotate-45 border border-[#E8D08B] bg-[#D4AF37]/30"></span>
                                    </div>
                                </div>

                                {{-- Lembar Rincian Alabaster Rata-Kiri (Sisi Kanan) --}}
                                <div
                                    class="relative flex-1 min-w-0 px-4 sm:px-5 py-5 text-left text-[#1A1A1E] flex flex-col justify-between gap-4 overflow-hidden">
                                    <img src="{{ $asetPusaka['latarPusaka'] }}" alt="" aria-hidden="true"
                                        loading="lazy" decoding="async"
                                        class="pointer-events-none absolute inset-0 w-full h-full object-cover object-bottom opacity-[0.13] grayscale">
                                    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                        style="background: linear-gradient(180deg, rgba(250,249,245,0.92) 0%, rgba(250,249,245,0.78) 55%, rgba(242,239,231,0.9) 100%);">
                                    </div>
                                    <img src="{{ $asetPusaka['mawarSudut'] }}" alt="" aria-hidden="true"
                                        loading="lazy" decoding="async"
                                        class="pointer-events-none absolute bottom-0 right-0 w-18 -scale-x-100 -scale-y-100 opacity-35">

                                    <div class="relative z-10 space-y-3">
                                        {{-- Pill Jam Pelaksanaan --}}
                                        <div data-gsap="kanan" class="flex flex-wrap items-center gap-1.5">
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full bg-[#161619]/[0.06] border border-[#C9A23F]/50 px-2.5 py-1 text-[10px] font-bold tracking-[0.06em] text-[#1A1A1E]">
                                                <svg class="w-3 h-3 text-[#8E6F24] shrink-0" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-width="2.2"
                                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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

                                        {{-- Judul Acara --}}
                                        <h3 data-gsap="mekar" data-gsap-delay="0.05"
                                            class="font-kaligrafi text-[1.75rem] sm:text-[1.95rem] leading-[1.15] text-[#141416]">
                                            {{ $acara->nama_acara }}
                                        </h3>

                                        {{-- Garis Pemisah Filigree Kiri --}}
                                        <div data-gsap="garis" aria-hidden="true" class="flex items-center gap-2">
                                            <span class="h-1.5 w-1.5 rotate-45 bg-[#C9A23F]"></span>
                                            <span
                                                class="h-px flex-1 bg-gradient-to-r from-[#C9A23F]/75 via-[#C9A23F]/25 to-transparent"></span>
                                        </div>

                                        {{-- Lokasi & Alamat --}}
                                        <div class="flex items-start gap-2.5 pt-0.5">
                                            <span aria-hidden="true"
                                                class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-[#161619] text-[#E8D08B] border border-[#D4AF37]/50">
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                                                    <path
                                                        d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                                </svg>
                                            </span>
                                            <div class="min-w-0 space-y-1">
                                                <p data-gsap="naik"
                                                    class="font-serif text-[0.98rem] sm:text-[1.04rem] font-bold text-[#141416] leading-snug">
                                                    {{ $acara->nama_tempat }}
                                                </p>
                                                <p data-gsap="teks" data-gsap-delay="0.06"
                                                    class="text-[11.5px] text-[#3A3A42] leading-relaxed">
                                                    {{ $acara->alamat_lengkap }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Tombol Google Maps --}}
                                    @if ($acara->link_maps)
                                        <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-1">
                                            <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                                class="inline-flex w-full items-center justify-between gap-2 rounded-xl bg-[#161619] border border-[#D4AF37]/70 px-3.5 py-2.5 text-[11px] font-semibold tracking-wide text-[#F6E9BC] shadow-[0_10px_22px_-10px_rgba(14,14,16,0.6)] hover:bg-[#0D0D0F] active:scale-[0.98] transition">
                                                <span class="inline-flex items-center gap-1.5">
                                                    <svg class="w-3.5 h-3.5 text-[#D4AF37]" viewBox="0 0 24 24"
                                                        fill="currentColor" aria-hidden="true">
                                                        <path
                                                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                                    </svg>
                                                    <span>Buka Google Maps</span>
                                                </span>
                                                <svg class="w-3.5 h-3.5 text-[#E8D08B]" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-width="2.2"
                                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M5 12h14" />
                                                    <path d="m12 5 7 7-7 7" />
                                                </svg>
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>

                    {{-- Jalur Penghubung Prosesi Antar Acara (Sejajar Pilar Tanggal Kiri) --}}
                    @if (!$loop->last)
                        <div aria-hidden="true" class="flex items-center pl-[44px] sm:pl-[49px] py-1">
                            <div class="flex flex-col items-center">
                                <span class="h-3.5 w-px bg-gradient-to-b from-[#D4AF37]/80 to-[#D4AF37]/30"></span>
                                <span class="h-2 w-2 rotate-45 border border-[#E8D08B] bg-[#18181B]"></span>
                                <span class="h-3.5 w-px bg-gradient-to-b from-[#D4AF37]/30 to-[#D4AF37]/80"></span>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
@endif

@if ($adaDressCode || (!empty($live['aktif']) && !empty($live['link'])))
    <section class="relative py-12 px-5 space-y-6">
        @if ($adaDressCode)
            <div data-section-dress-code="pusaka" data-gsap="kartu"
                class="relative rounded-[22px] border-[3px] border-[#C9A23F] bg-[#F8F7F4]/95 px-6 py-9 text-center text-[#1A1A1E] shadow-xl space-y-4 overflow-hidden kartu-3d">
                <div aria-hidden="true" data-gsap="bunga-sudut-kiri" class="pointer-events-none absolute top-0 left-0 w-18">
                    <img src="{{ $asetPusaka['mawarSudut'] }}" alt="" loading="lazy" decoding="async"
                        class="w-full opacity-50">
                </div>
                <div aria-hidden="true" data-gsap="bunga-sudut-kanan" class="pointer-events-none absolute top-0 right-0 w-18">
                    <img src="{{ $asetPusaka['mawarSudut'] }}" alt="" loading="lazy" decoding="async"
                        class="w-full -scale-x-100 opacity-50">
                </div>
                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[1.9rem] sm:text-[2.1rem] tracking-[0.01em] text-[#18181B] leading-tight">
                    Dress Code</h2>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 text-xs sm:text-sm text-[#3A3A42] leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="relative z-10 flex items-center justify-center gap-3.5 pt-2">
                        @foreach ($dressCodeWarna as $hexWarna)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                title="{{ $hexWarna }}"
                                class="h-11 w-11 rounded-full ring-2 ring-white shadow-[0_6px_14px_rgba(14,14,16,0.24)] border border-[#C9A23F]/50"
                                style="background-color: {{ $hexWarna }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="rounded-[22px] border-[3px] border-[#C9A23F] bg-[#F8F7F4]/95 px-6 py-9 text-center text-[#1A1A1E] shadow-xl space-y-3 kartu-3d">
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[1.9rem] sm:text-[2.1rem] tracking-[0.01em] text-[#18181B] leading-tight">
                    Live Streaming</h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="text-xs sm:text-sm text-[#3A3A42] leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-2">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="pusaka-tombol-emas inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-semibold transition">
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

{{-- Our Love Story: Alur Kitab Pusaka (Scroll-Driven Path + Plakat Beveled Prada Emas) --}}
@if ($undangan->fiturAktif('cerita_cinta') && !empty($ceritaList))
    @php
        $romawiBab = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
    @endphp
    <section
        data-layout-cerita="pusaka"
        class="relative bg-gradient-to-b from-[#141416] via-[#1B1B20] to-[#121215] py-14 px-4 sm:px-5 text-[#F5F3EC] overflow-hidden"
    >
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-[0.12] pusaka-kawung-pola"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 18%, rgba(0,0,0,0.92) 82%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 18%, rgba(0,0,0,0.92) 82%, transparent 100%);">
        </div>
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 top-0 h-2.5 opacity-65 border-b border-[#D4AF37]/35"
            style="background-image: url('{{ $asetPusaka['lisPusaka'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
        </div>
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-x-0 bottom-0 h-2.5 opacity-65 border-t border-[#D4AF37]/35"
            style="background-image: url('{{ $asetPusaka['lisPusaka'] }}'); background-repeat: repeat-x; background-position: center; background-size: auto 100%;">
        </div>

        <div class="relative z-10 max-w-[404px] mx-auto">
            {{-- Tajuk Kitab Pusaka --}}
            <div data-scroll-scrub class="text-center mb-6 overflow-hidden space-y-2 py-1">
                <div data-gsap="turun">
                    <img src="{{ $asetPusaka['gunungan'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" class="w-11 mx-auto drop-shadow-[0_6px_14px_rgba(0,0,0,0.65)] animasi-ayun-3d">
                </div>
                <div data-gsap="kiri">
                    <div class="scroll-scrub-kiri flex items-center justify-center gap-2.5">
                        <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#D4AF37]/80"></span>
                        <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#E8D08B]">
                            {{ $undangan->teksKustom('judul_cerita', 'Our Love Story') }}
                        </p>
                        <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#D4AF37]/80"></span>
                    </div>
                </div>
                <div data-gsap="kanan" data-gsap-delay="0.06">
                    <h2 class="scroll-scrub-kanan font-kaligrafi text-[2.35rem] sm:text-[2.6rem] leading-tight text-[#FAF8F2]">
                        {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                    </h2>
                </div>
            </div>

            {{-- Alur Garis Prada Emas Mengular di Atas Kanvas Obsidian --}}
            <div data-alur-cerita class="relative pt-2 pb-4">
                <svg data-alur-svg aria-hidden="true" preserveAspectRatio="none"
                    class="pointer-events-none absolute inset-0 w-full h-full z-0 overflow-visible">
                    <defs>
                        <linearGradient id="pusakaAlurGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#FFF2BE" />
                            <stop offset="38%" stop-color="#D4AF37" />
                            <stop offset="72%" stop-color="#9A7828" />
                            <stop offset="100%" stop-color="#F6E9BC" />
                        </linearGradient>
                    </defs>
                    <path data-alur-jejak fill="none" stroke="#D4AF37" stroke-opacity="0.34" stroke-width="2"
                        stroke-dasharray="4 6" stroke-linecap="round" />
                    <path data-alur-pendar fill="none" stroke="#D4AF37" stroke-opacity="0.38" stroke-width="7"
                        stroke-linecap="round" />
                    <path data-alur-garis fill="none" stroke="url(#pusakaAlurGrad)" stroke-width="2.75"
                        stroke-linecap="round" />
                </svg>

                <div data-alur-penanda aria-hidden="true"
                    class="pointer-events-none absolute top-0 left-0 z-30 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300">
                    <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#D4AF37]/75"></span>
                    <span
                        class="relative h-3 w-3 rotate-45 rounded-[2px] bg-[#141416] border-2 border-[#F6E9BC] shadow-[0_0_16px_rgba(212,175,55,0.95)]"></span>
                </div>

                <div class="relative z-10 flex justify-center mb-10">
                    <span data-alur-mulai aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#141416] border-2 border-[#D4AF37] shadow-[0_0_0_5px_rgba(212,175,55,0.24)]">
                        <span class="h-1.5 w-1.5 rotate-45 bg-[#F6E9BC]"></span>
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
                            $nomorUrut = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                            $sisiKiri = $idx % 2 === 0;
                        @endphp

                        <div data-alur-bab class="relative {{ $sisiKiri ? 'pl-11 sm:pl-12' : 'pr-11 sm:pr-12' }}">
                            <div data-alur-titik aria-hidden="true"
                                class="alur-titik absolute top-11 {{ $sisiKiri ? 'left-0' : 'right-0' }} z-20 flex h-8 w-8 items-center justify-center rounded-full bg-[#18181B] border-2 border-[#D4AF37]/80 font-serif text-[10.5px] font-bold text-[#F6E9BC] shadow-md">
                                {{ $angkaRomawi }}
                            </div>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-[59px] {{ $sisiKiri ? 'left-8 bg-gradient-to-r' : 'right-8 bg-gradient-to-l' }} z-10 h-[1.5px] w-3.5 sm:w-4 from-[#D4AF37]/85 to-[#D4AF37]/25"></span>

                            {{-- Plakat Beveled Kitab Pusaka (Sudut Terpotong Oktagonal Emas) --}}
                            <article data-alur-kartu
                                class="alur-kartu group relative drop-shadow-[0_22px_36px_rgba(0,0,0,0.68)] transition-transform duration-300">
                                <div class="pusaka-kartu-bevel bg-gradient-to-br from-[#F3DF9E] via-[#C9A23F] to-[#8E6F24] p-[1.5px]">
                                    <div class="pusaka-kartu-bevel-isi bg-[#F8F7F4] text-[#1A1A1E] overflow-hidden">
                                        @if ($urlFotoBab)
                                            <div data-gsap="potret" class="relative overflow-hidden bg-[#111113] border-b-2 border-[#D4AF37]/80">
                                                <div data-gsap-scrub="foto" class="w-full">
                                                    <img src="{{ $urlFotoBab }}" alt="{{ $cerita['judul'] ?? 'Cerita Cinta' }}"
                                                        loading="lazy" decoding="async"
                                                        class="w-full aspect-[16/10] object-cover object-[50%_22%] group-hover:scale-105 transition duration-700">
                                                </div>
                                                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                                    style="background: linear-gradient(180deg, rgba(17,17,19,0.22) 0%, rgba(17,17,19,0) 45%, rgba(17,17,19,0.52) 100%);">
                                                </div>
                                                <span
                                                    class="absolute top-2.5 {{ $sisiKiri ? 'left-2.5' : 'right-2.5' }} inline-flex items-center gap-1.5 rounded-full bg-[#111113]/85 backdrop-blur-sm border border-[#D4AF37]/75 px-2.5 py-0.5 text-[9px] font-serif font-bold tracking-[0.2em] text-[#F6E9BC]">
                                                    <span class="h-1 w-1 rotate-45 bg-[#D4AF37]"></span>
                                                    <span>BAB {{ $angkaRomawi }}</span>
                                                </span>
                                                @if (!empty($cerita['tanggal']))
                                                    <span
                                                        class="absolute bottom-2.5 {{ $sisiKiri ? 'right-2.5' : 'left-2.5' }} rounded-full bg-[#F8F7F4]/92 backdrop-blur-sm border border-[#C9A23F]/75 px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.14em] text-[#18181B]">
                                                        {{ $cerita['tanggal'] }}
                                                    </span>
                                                @endif
                                            </div>
                                        @else
                                            <div class="relative flex items-center justify-between px-4 py-2.5 bg-gradient-to-r from-[#232329] via-[#18181B] to-[#111113] border-b-2 border-[#D4AF37]/75">
                                                <span class="inline-flex items-center gap-1.5 text-[9.5px] font-serif font-bold tracking-[0.22em] text-[#F6E9BC]">
                                                    <span class="h-1.5 w-1.5 rotate-45 bg-[#D4AF37]"></span>
                                                    <span>BAB {{ $angkaRomawi }}</span>
                                                </span>
                                                @if (!empty($cerita['tanggal']))
                                                    <span class="text-[9px] font-semibold uppercase tracking-[0.16em] text-[#E8D08B]">
                                                        {{ $cerita['tanggal'] }}
                                                    </span>
                                                @endif
                                            </div>
                                        @endif

                                        <div class="relative px-4 sm:px-5 py-4 {{ $sisiKiri ? 'text-left' : 'text-right' }} overflow-hidden">
                                            <span aria-hidden="true"
                                                class="pointer-events-none absolute -top-1 {{ $sisiKiri ? 'right-3' : 'left-3' }} font-serif text-5xl font-bold text-[#18181B]/[0.06] leading-none select-none">
                                                {{ $nomorUrut }}
                                            </span>
                                            <div class="relative z-10 space-y-2">
                                                <h3 class="font-serif text-[1.12rem] sm:text-lg font-bold text-[#18181B] leading-snug">
                                                    {{ $cerita['judul'] ?? '' }}
                                                </h3>
                                                <div aria-hidden="true" class="flex items-center gap-2 {{ $sisiKiri ? 'justify-start' : 'justify-end' }}">
                                                    <span class="h-1.5 w-1.5 rotate-45 bg-[#8E6F24]"></span>
                                                    <span class="h-px w-14 bg-gradient-to-r from-[#C9A23F] to-transparent {{ $sisiKiri ? '' : 'order-first rotate-180' }}"></span>
                                                </div>
                                                <p class="text-xs sm:text-[13px] text-[#3A3A42] leading-[1.72]">
                                                    {{ $cerita['cerita'] ?? '' }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="relative z-10 mt-10 flex flex-col items-center gap-2">
                    <div data-alur-akhir aria-hidden="true"
                        class="alur-akhir flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-b from-[#2B2B32] to-[#111113] border-2 border-[#D4AF37] text-[#F6E9BC] shadow-md">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.28em] text-[#E8D08B]">
                        Menuju Hari Bahagia
                    </p>
                </div>
            </div>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    <section data-layout-galeri="pusaka" class="relative bg-[#141416]/96 py-14 px-5 text-white overflow-hidden">
        <div data-scroll-scrub class="text-center mb-6 overflow-hidden space-y-2">
            <div data-gsap="kiri">
                <h2
                    class="scroll-scrub-kiri font-kaligrafi text-[2.2rem] sm:text-[2.45rem] tracking-[0.02em] text-[#FAF8F2] leading-tight">
                    {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}</h2>
            </div>
            <div data-gsap="kanan" data-gsap-delay="0.06">
                <div
                    class="scroll-scrub-kanan flex items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E8D08B]">
                    <span class="h-px w-10 bg-[#D4AF37]/60"></span>
                    <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                    <span class="h-px w-10 bg-[#D4AF37]/60"></span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 items-stretch gap-3">
            @foreach ($undangan->daftarGaleri as $galeri)
                @php
                    $kelasTile = \App\Support\DataTemaUndangan::kelasGridGaleri($loop->index, $loop->count, 'keraton');
                @endphp
                <button type="button" @click="bukaGaleri(@js($galeri->urlFoto()), @js($galeri->keterangan))"
                    data-gsap="potret" data-gsap-delay="{{ number_format(($loop->index % 3) * 0.06, 2, '.', '') }}"
                    class="group relative overflow-hidden border border-[#D4AF37]/55 bg-[#111113] shadow-xl cursor-pointer kartu-3d {{ $kelasTile }}">
                    <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri Foto' }}"
                        loading="lazy" decoding="async"
                        class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                    @if ($galeri->keterangan)
                        <span
                            class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#111113]/92 via-[#111113]/38 to-transparent px-3 py-2 text-left text-[10.5px] font-medium text-[#FAF8F2] opacity-0 group-hover:opacity-100 transition duration-300">
                            {{ $galeri->keterangan }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>

        <div data-gsap="garis"
            class="mt-7 flex flex-col items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E8D08B]/85">
            <div class="flex items-center justify-center gap-3">
                <span class="h-px w-10 bg-[#D4AF37]/50"></span>
                <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                <span class="h-px w-10 bg-[#D4AF37]/50"></span>
            </div>
            <img src="{{ $asetPusaka['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="w-44 sm:w-52 opacity-80">
        </div>
    </section>
@endif

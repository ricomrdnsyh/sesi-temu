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

                {{-- Panggung Potret Split-Backdrop (50% Atas Obsidian Kawung, 50% Bawah Alabaster) --}}
                <div class="relative pt-6 pb-4 px-5">
                    {{-- Latar Atas Obsidian dengan Tekstur Kawung & Pendar Emas --}}
                    <div aria-hidden="true"
                        class="pointer-events-none absolute inset-x-0 top-0 h-[52%] bg-gradient-to-b from-[#161619] via-[#1C1C21] to-[#141416] overflow-hidden">
                        <div class="absolute inset-0 opacity-[0.13] pusaka-kawung-pola"></div>
                        <div class="absolute inset-0 opacity-65"
                            style="background: radial-gradient(ellipse 72% 85% at 50% 42%, rgba(212,175,55,0.18) 0%, transparent 72%);">
                        </div>
                        {{-- Watermark Monogram Halus di Latar Gelap --}}
                        <span
                            class="absolute -bottom-6 {{ $loop->first ? '-left-3' : '-right-3' }} font-serif text-[8.5rem] font-bold leading-none text-[#F6E9BC]/[0.05] select-none">
                            {{ $m['inisial'] }}
                        </span>
                        <div class="absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-[#C9A23F]/20 via-[#D4AF37]/75 to-[#C9A23F]/20">
                        </div>
                    </div>

                    {{-- Garis Siku Tipis di Tepi Bawah Zona Alabaster --}}
                    <span aria-hidden="true"
                        class="pointer-events-none absolute left-4 top-[55%] h-5 w-5 border-b border-l border-[#C9A23F]/40"></span>
                    <span aria-hidden="true"
                        class="pointer-events-none absolute right-4 top-[55%] h-5 w-5 border-b border-r border-[#C9A23F]/40"></span>

                    {{-- Bingkai Potret Potongan Sudut Oktagonal (Chamfered Heritage Frame, Rasio 5:6) --}}
                    <div data-gsap="potret"
                        class="relative z-10 mx-auto w-[236px] sm:w-[252px] drop-shadow-[0_20px_30px_rgba(14,14,16,0.34)]">
                        {{-- Pin Wajik Emas Pengunci Puncak & Alas Bingkai --}}
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -top-1.5 left-1/2 -translate-x-1/2 z-30 w-3 h-3 rotate-45 bg-[#141416] border border-[#E8D08B] shadow-sm"></span>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -bottom-1.5 left-1/2 -translate-x-1/2 z-30 w-3 h-3 rotate-45 bg-[#141416] border border-[#E8D08B] shadow-sm"></span>

                        <div
                            class="pusaka-bevel-luar bg-gradient-to-br from-[#F3DF9E] via-[#C9A23F] to-[#8E6F24] p-[1.5px]">
                            <div class="pusaka-bevel-matte bg-[#161619] p-[6px]">
                                <div
                                    class="pusaka-bevel-dalam bg-gradient-to-b from-[#E8D08B]/75 via-[#C9A23F]/45 to-[#E8D08B]/75 p-[1px]">
                                    <div
                                        class="pusaka-bevel-foto relative aspect-[4/4.8] overflow-hidden bg-[#18181B]">
                                        @if (!$tanpaFoto && $m['foto'])
                                            <div data-gsap-scrub="foto" class="w-full h-full">
                                                <img src="{{ $m['foto'] }}" alt="{{ $m['lengkap'] }}" loading="lazy"
                                                    decoding="async"
                                                    class="w-full h-full object-cover object-[50%_15%] scale-[1.02] group-hover:scale-[1.06] transition duration-700">
                                            </div>
                                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                                style="background: linear-gradient(180deg, rgba(14,14,16,0.12) 0%, rgba(14,14,16,0) 42%, rgba(14,14,16,0.28) 100%);">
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
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Prasasti Biodata Mempelai (Bersih & Lapang Tanpa Menutupi Foto) --}}
                <div data-gsap="{{ $m['arah'] }}" class="relative px-6 pt-2 pb-7 text-center space-y-2.5">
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
    <div data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })" class="relative h-72 w-full overflow-hidden bg-[#18181B]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Momen Bahagia {{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                loading="lazy" decoding="async"
                class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-top"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, rgba(234,232,225,0.22) 0%, rgba(24,24,27,0.48) 55%, #18181B 100%);">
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
        class="relative -mt-px bg-[#18181B] shadow-[0_0_0_2px_#18181B] text-[#F5F3EC] px-6 py-12 text-center overflow-hidden">
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-[0.12] pusaka-kawung-pola"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 22%, rgba(0,0,0,0.9) 78%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 22%, rgba(0,0,0,0.9) 78%, transparent 100%);">
        </div>
        <img src="{{ $asetPusaka['wayangKiri'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-0 -left-2 w-20 sm:w-24 opacity-[0.20]"
            style="-webkit-mask-image: linear-gradient(180deg, rgba(0,0,0,1) 65%, transparent 100%); mask-image: linear-gradient(180deg, rgba(0,0,0,1) 65%, transparent 100%);">
        <img src="{{ $asetPusaka['wayangKanan'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-0 -right-2 w-20 sm:w-24 opacity-[0.20]"
            style="-webkit-mask-image: linear-gradient(180deg, rgba(0,0,0,1) 65%, transparent 100%); mask-image: linear-gradient(180deg, rgba(0,0,0,1) 65%, transparent 100%);">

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
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    {{-- Rangkaian Acara: Serat Ulem Keraton (Kartu Beveled Dual-Kolom dengan Pilar Tanggal Obsidian-Emas) --}}
    <section data-layout-acara="pusaka"
        class="relative bg-[#18181B] shadow-[0_0_0_2px_#18181B] px-5 pt-4 pb-16 overflow-hidden">
        <div aria-hidden="true"
            class="pointer-events-none absolute inset-0 opacity-[0.10] pusaka-kawung-pola"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 14%, rgba(0,0,0,0.9) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.9) 14%, rgba(0,0,0,0.9) 86%, transparent 100%);">
        </div>

        <div class="relative z-10 mx-auto max-w-[408px] space-y-7">
            <div class="text-center space-y-2">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#D4AF37]/80"></span>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E8D08B]">
                        Waktu &amp; Tempat
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#D4AF37]/80"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.2rem] sm:text-[2.45rem] tracking-[0.02em] text-[#FAF8F2] leading-tight">
                    {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}
                </h2>
            </div>

            <div>
                @foreach ($undangan->daftarAcara as $acara)
                    @php
                        $nomorAcara = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                    @endphp

                    <article data-gsap="kartu" class="relative drop-shadow-[0_22px_36px_rgba(0,0,0,0.62)]">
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

{{-- Our Love Story: Gulungan Kitab Pusaka (Horizontal Touch-Snap Folio Carousel) --}}
@if ($undangan->fiturAktif('cerita_cinta') && !empty($ceritaList))
    @php
        $romawiBab = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $totalBabCerita = count($ceritaList);
    @endphp
    <section
        data-layout-cerita="pusaka"
        x-data="{
            babAktif: 0,
            totalBab: {{ $totalBabCerita }},
            pusatkanTab(idx) {
                const tab = this.$refs.daftarTabBab?.children?.[idx];
                tab?.scrollIntoView({ inline: 'center', block: 'nearest', behavior: 'smooth' });
            },
            keBab(idx) {
                const target = Math.max(0, Math.min(this.totalBab - 1, idx));
                this.babAktif = target;
                this.pusatkanTab(target);
                const rel = this.$refs.relCerita;
                const kartu = rel?.children?.[target];
                if (rel && kartu) {
                    const offset = kartu.offsetLeft - (rel.clientWidth - kartu.clientWidth) / 2;
                    rel.scrollTo({ left: Math.max(0, offset), behavior: 'smooth' });
                }
            },
            pantauGulir() {
                const rel = this.$refs.relCerita;
                if (!rel || !rel.children.length) return;
                const tengah = rel.scrollLeft + rel.clientWidth / 2;
                let terdekat = 0;
                let jarakMin = Infinity;
                Array.from(rel.children).forEach((el, i) => {
                    const pusatEl = el.offsetLeft + el.clientWidth / 2;
                    const jarak = Math.abs(tengah - pusatEl);
                    if (jarak < jarakMin) {
                        jarakMin = jarak;
                        terdekat = i;
                    }
                });
                if (this.babAktif !== terdekat) {
                    this.babAktif = terdekat;
                    this.pusatkanTab(terdekat);
                }
            },
        }"
        class="relative bg-gradient-to-b from-[#141416] via-[#1B1B20] to-[#121215] py-14 text-[#F5F3EC] overflow-hidden"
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

        <div class="relative z-10">
            {{-- Tajuk Kitab Pusaka --}}
            <div data-scroll-scrub class="text-center mb-6 px-5 overflow-hidden space-y-2 py-1">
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

            {{-- Pilihan Lompat Cepat Bab (1 baris gulir horizontal, aman hingga 12 bab) --}}
            @if ($totalBabCerita > 1)
                <div data-gsap="turun" class="mb-5 px-4">
                    <div
                        x-ref="daftarTabBab"
                        class="no-scrollbar mx-auto w-max max-w-full flex items-center flex-nowrap gap-2 overflow-x-auto scroll-smooth px-1 py-0.5"
                    >
                        @foreach ($ceritaList as $idxPil => $ceritaPil)
                            <button
                                type="button"
                                @click="keBab({{ $idxPil }})"
                                :class="babAktif === {{ $idxPil }}
                                    ? 'bg-gradient-to-r from-[#F5E3A8] to-[#D4AF37] text-[#141416] border-[#FFF6D8] shadow-[0_6px_16px_-4px_rgba(212,175,55,0.55)]'
                                    : 'bg-[#111113]/75 text-[#E8D08B]/85 border-[#D4AF37]/40 hover:border-[#D4AF37]'"
                                class="shrink-0 inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-[10px] font-bold uppercase tracking-[0.2em] whitespace-nowrap transition cursor-pointer"
                            >
                                <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-current"></span>
                                <span>Bab {{ $romawiBab[$idxPil] ?? ($idxPil + 1) }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Rel Horizontal Snap Carousel Lembar Folio Pusaka --}}
            <div
                x-ref="relCerita"
                data-gsap="kartu"
                @scroll.debounce.40ms="pantauGulir()"
                class="no-scrollbar flex items-start gap-3.5 overflow-x-auto snap-x snap-mandatory scroll-smooth px-[7%] pb-3 pt-1"
            >
                @foreach ($ceritaList as $idx => $cerita)
                    @php
                        $urlFotoBab =
                            !$tanpaFoto && !empty($cerita['foto'])
                                ? \App\Support\MediaPublik::url((string) $cerita['foto'])
                                : null;
                        $angkaRomawi = $romawiBab[$idx] ?? (string) ($idx + 1);
                        $nomorUrut = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                    @endphp

                    <article
                        @click="if (babAktif !== {{ $idx }}) keBab({{ $idx }})"
                        :class="babAktif === {{ $idx }}
                            ? 'opacity-100 scale-100 border-[#D4AF37] shadow-[0_24px_48px_-14px_rgba(0,0,0,0.85),0_0_0_1px_rgba(246,233,188,0.28)]'
                            : 'opacity-72 scale-[0.96] border-[#D4AF37]/40 cursor-pointer'"
                        class="w-[86%] shrink-0 snap-center flex flex-col rounded-[24px] border-[1.5px] bg-[#F8F7F4] text-[#1A1A1E] overflow-hidden transition-all duration-300"
                    >
                        @if ($urlFotoBab)
                            <div class="relative overflow-hidden bg-[#111113] border-b-2 border-[#D4AF37]/80">
                                <img src="{{ $urlFotoBab }}" alt="{{ $cerita['judul'] ?? 'Cerita Cinta' }}"
                                    loading="lazy" decoding="async"
                                    class="w-full aspect-[16/10] object-cover object-[50%_22%]">
                                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                    style="background: linear-gradient(180deg, rgba(17,17,19,0.28) 0%, rgba(17,17,19,0) 45%, rgba(17,17,19,0.52) 100%);">
                                </div>
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute inset-2 rounded-[14px] border border-[#F6E9BC]/35"></span>
                                <span
                                    class="absolute top-3 left-3 inline-flex items-center gap-1.5 rounded-full bg-[#111113]/85 backdrop-blur-sm border border-[#D4AF37]/75 px-3 py-0.5 text-[9.5px] font-serif font-bold tracking-[0.2em] text-[#F6E9BC]">
                                    <span class="h-1 w-1 rotate-45 bg-[#D4AF37]"></span>
                                    <span>BAB {{ $angkaRomawi }}</span>
                                </span>
                                @if (!empty($cerita['tanggal']))
                                    <span
                                        class="absolute bottom-3 right-3 rounded-full bg-[#F8F7F4]/92 backdrop-blur-sm border border-[#C9A23F]/75 px-2.5 py-0.5 text-[9.5px] font-bold uppercase tracking-[0.14em] text-[#18181B]">
                                        {{ $cerita['tanggal'] }}
                                    </span>
                                @endif
                            </div>
                        @else
                            <div class="relative flex items-center justify-between px-5 py-3 bg-gradient-to-r from-[#232329] via-[#18181B] to-[#111113] border-b-2 border-[#D4AF37]/75">
                                <span class="inline-flex items-center gap-1.5 text-[10px] font-serif font-bold tracking-[0.22em] text-[#F6E9BC]">
                                    <span class="h-1.5 w-1.5 rotate-45 bg-[#D4AF37]"></span>
                                    <span>BAB {{ $angkaRomawi }}</span>
                                </span>
                                @if (!empty($cerita['tanggal']))
                                    <span class="text-[9.5px] font-semibold uppercase tracking-[0.16em] text-[#E8D08B]">
                                        {{ $cerita['tanggal'] }}
                                    </span>
                                @endif
                            </div>
                        @endif

                        <div class="relative flex-1 px-5 py-5 text-left overflow-hidden flex flex-col justify-between">
                            <span aria-hidden="true"
                                class="pointer-events-none absolute -top-2 right-3 font-serif text-6xl font-bold text-[#18181B]/[0.05] leading-none select-none">
                                {{ $nomorUrut }}
                            </span>
                            <img src="{{ $asetPusaka['mawarSudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute bottom-0 right-0 w-16 -scale-x-100 -scale-y-100 opacity-30">

                            <div class="relative z-10 space-y-2.5">
                                <h3 class="font-serif text-[1.18rem] sm:text-xl font-bold text-[#18181B] leading-snug pr-8">
                                    {{ $cerita['judul'] ?? '' }}
                                </h3>

                                <div aria-hidden="true" class="flex items-center gap-2 max-w-[96px]">
                                    <span class="h-1.5 w-1.5 rotate-45 bg-[#8E6F24]"></span>
                                    <span class="h-px flex-1 bg-gradient-to-r from-[#C9A23F] to-transparent"></span>
                                </div>

                                <p class="text-xs sm:text-[13.5px] text-[#3A3A42] leading-[1.72]">
                                    {{ $cerita['cerita'] ?? '' }}
                                </p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Panel Kontrol Navigasi & Progres Emas --}}
            @if ($totalBabCerita > 1)
                <div data-gsap="naik" class="mt-4 px-6 max-w-[404px] mx-auto flex items-center justify-between gap-4">
                    <div class="flex items-center gap-2.5 flex-1">
                        <span class="font-serif text-xs font-bold tracking-[0.18em] text-[#F6E9BC] tabular-nums"
                            x-text="String(babAktif + 1).padStart(2, '0') + ' / ' + String(totalBab).padStart(2, '0')">
                            01 / {{ str_pad((string) $totalBabCerita, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <div class="h-[2px] flex-1 rounded-full bg-[#D4AF37]/25 overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-[#C9A23F] to-[#F6E9BC] transition-all duration-300"
                                :style="'width: ' + (((babAktif + 1) / totalBab) * 100) + '%'"></div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            @click="keBab(babAktif - 1)"
                            :disabled="babAktif === 0"
                            aria-label="Bab sebelumnya"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-[#D4AF37]/65 bg-[#111113]/85 text-[#F6E9BC] hover:bg-[#D4AF37] hover:text-[#141416] disabled:opacity-35 disabled:hover:bg-[#111113]/85 disabled:hover:text-[#F6E9BC] transition cursor-pointer"
                        >
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m15 18-6-6 6-6" />
                            </svg>
                        </button>
                        <button
                            type="button"
                            @click="keBab(babAktif + 1)"
                            :disabled="babAktif >= totalBab - 1"
                            aria-label="Bab berikutnya"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-[#D4AF37]/65 bg-[#111113]/85 text-[#F6E9BC] hover:bg-[#D4AF37] hover:text-[#141416] disabled:opacity-35 disabled:hover:bg-[#111113]/85 disabled:hover:text-[#F6E9BC] transition cursor-pointer"
                        >
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m9 18 6-6-6-6" />
                            </svg>
                        </button>
                    </div>
                </div>
                <p class="mt-2.5 text-center text-[9.5px] uppercase tracking-[0.26em] text-[#E8D08B]/65">
                    Geser kartu untuk membaca bab berikutnya
                </p>
            @endif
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

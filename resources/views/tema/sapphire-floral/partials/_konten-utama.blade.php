{{-- Mempelai: Konservatori Porselen Biru dengan Kartu Folio Pelataran Royal Sapphire & Bingkai Lengkung Barok --}}
<section data-layout-mempelai="sapphire"
    class="relative z-20 -mt-px overflow-x-clip bg-gradient-to-b from-[#EEF4F8] via-[#F6F9FB] to-[#E5EEF4] text-[#1E3752]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-75 sapphire-kertas-porselen"></div>

    <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-1 -left-2 w-24 opacity-52 z-10">
    <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-1 -right-2 w-24 -scale-x-100 opacity-52 z-10">

    <div class="relative z-20 max-w-md mx-auto px-4 sm:px-5 pt-4 pb-14 space-y-8">
        <div class="text-center space-y-2 px-2">
            <div data-gsap="turun">
                <img src="{{ $asetSapphire['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-36 mx-auto opacity-95 drop-shadow-xs">
            </div>
            <p data-gsap="mekar" class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#3A6799]">The Couple</p>
            <h2 data-gsap="naik" class="sapphire-serif text-[2.2rem] sm:text-[2.45rem] font-semibold text-[#1E3752] leading-tight">
                {{ $undangan->teksKustom('judul_mempelai', 'Mempelai Berbahagia') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs text-[#3B5570] max-w-xs mx-auto leading-relaxed">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan pernikahan putra-putri kami:') }}
            </p>
        </div>

        @php
            $daftarMempelaiSapphire = [
                [
                    'nomor' => '01',
                    'pria' => true,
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
                ],
                [
                    'nomor' => '02',
                    'pria' => false,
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
                ],
            ];
        @endphp

        {{-- Kartu Mempelai: Kanopi Potret Lengkung Porselen & Garland Mawar Biru di Atas Beludru Royal Sapphire --}}
        <div class="space-y-8">
            @foreach ($daftarMempelaiSapphire as $m)
                @php
                    $adalahPria = $m['pria'];
                    $adaFotoMempelai = !$tanpaFoto && !empty($m['foto']);
                @endphp
                <article
                    class="group relative rounded-[2.25rem] overflow-hidden kartu-3d bg-gradient-to-b from-[#172E48] via-[#152B43] to-[#0E1E30] text-[#F6F9FB] border border-[#C6D9E9]/65 shadow-[0_30px_60px_-20px_rgba(14,30,48,0.52)]">

                    {{-- Panggung Potret Full-Bleed di Paruh Atas Kartu dengan Lengkung U Elegan di Dasar --}}
                    <div data-gsap="potret" class="relative w-full aspect-[4/4.35] overflow-hidden bg-[#132436]">
                        @if ($adaFotoMempelai)
                            <img src="{{ $m['foto'] }}" alt="{{ $m['lengkap'] }}" loading="lazy" decoding="async"
                                class="w-full h-full object-cover object-[50%_18%] group-hover:scale-105 transition duration-700">
                        @else
                            <div
                                class="relative w-full h-full flex flex-col items-center justify-center gap-2 bg-gradient-to-b from-[#2B4E73] via-[#1B344F] to-[#132436] text-[#F6F9FB] pb-8">
                                <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-65 sapphire-pola-gelap"></div>
                                <img src="{{ $asetSapphire['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                                    decoding="async" class="relative z-10 w-36 opacity-90">
                                <span class="relative z-10 text-[9.5px] uppercase tracking-[0.34em] text-[#EDE3CC]">{{ $m['labelInggris'] }}</span>
                                <span class="relative z-10 font-serif text-7xl font-bold leading-none text-white/95">{{ $m['inisial'] }}</span>
                            </div>
                        @endif

                        {{-- Vignette Halus Tepi Atas Agar Lencana Peran Terbaca Lembut --}}
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-[#0E1E30]/58 via-[#0E1E30]/18 to-transparent z-10">
                        </div>

                        {{-- Garis Bingkai Dalam Halus Mengikuti Sudut Atas Kartu --}}
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-x-3 top-3 bottom-6 rounded-t-[1.6rem] border-t border-x border-[#EDE3CC]/42 z-10">
                        </div>

                        {{-- Lencana Peran Minimalis di Sudut Atas (Bergantian Kiri / Kanan) --}}
                        <div data-gsap="turun"
                            class="absolute top-5 inset-x-5 z-20 flex items-center {{ $adalahPria ? 'justify-between' : 'justify-between flex-row-reverse' }}">
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full border border-[#EDE3CC]/60 bg-[#0F2033]/68 backdrop-blur-md px-3.5 py-1 text-[8.5px] font-bold uppercase tracking-[0.26em] text-[#F6F9FB] shadow-sm">
                                <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#EDE3CC]"></span>
                                <span>{{ $m['peran'] }}</span>
                            </span>
                            <span class="sapphire-serif italic text-xs tracking-[0.18em] text-[#F3EAD4]/90 drop-shadow-sm">
                                {{ $m['nomor'] }}
                            </span>
                        </div>

                        {{-- Lengkung U Halus Berlapis Garis Champagne Memeluk Dasar Potret (Tanpa Garis Patah) --}}
                        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 -bottom-px z-20 leading-none">
                            <svg viewBox="0 0 460 72" preserveAspectRatio="none" class="block w-full h-14 sm:h-16">
                                <path d="M -2,4 Q 230,118 462,4 L 462,74 L -2,74 Z" fill="#172E48" />
                                <path d="M -2,4 Q 230,118 462,4" fill="none" stroke="#DFCFA9" stroke-opacity="0.72"
                                    stroke-width="1.6" />
                            </svg>
                        </div>
                    </div>

                    {{-- Rangkaian Garland Mawar Biru & Gading Watercolor Memeluk Penuh Lengkung Potret --}}
                    <div class="relative z-30 -mt-[5.65rem] sm:-mt-[6.15rem] px-0 pointer-events-none">
                        <img src="{{ $asetSapphire['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="w-[104%] -ml-[2%] max-w-none drop-shadow-[0_12px_20px_rgba(9,18,28,0.52)]">
                    </div>

                    {{-- Tubuh Biodata Beludru Royal Sapphire: Puitis, Lega, Bersih Tanpa Kotak Tumpuk --}}
                    <div class="relative z-20 px-6 sm:px-7 pt-1.5 pb-8 text-center space-y-2.5">
                        {{-- Pola Filigree Toile Perak Halus Memudar Mulus dari Bawah Garland --}}
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-60 sapphire-pola-gelap z-0"
                            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 26%, rgba(0,0,0,1) 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 26%, rgba(0,0,0,1) 100%);"></div>
                        {{-- Ranting Mawar Biru Halus di Kedua Sudut Bawah --}}
                        <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                            class="pointer-events-none absolute -bottom-1 -left-1 w-20 -scale-y-100 opacity-32 z-0">
                        <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                            class="pointer-events-none absolute -bottom-1 -right-1 w-20 -scale-x-100 -scale-y-100 opacity-32 z-0">

                        {{-- Pendar Porselen Halus di Belakang Nama --}}
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
                            style="background: radial-gradient(ellipse 72% 62% at 50% 30%, rgba(183,207,226,0.14) 0%, transparent 72%);">
                        </div>

                        <div data-gsap="mekar" class="relative z-10 flex items-center justify-center gap-2.5">
                            <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#DFCFA9]/75"></span>
                            <span class="text-[9px] font-bold uppercase tracking-[0.36em] text-[#E6D6B0]">
                                {{ $m['labelInggris'] }}
                            </span>
                            <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#DFCFA9]/75"></span>
                        </div>

                        <h3 data-gsap="naik"
                            class="relative z-10 font-kaligrafi text-[3.65rem] sm:text-[3.95rem] leading-[0.98] text-white drop-shadow-[0_4px_16px_rgba(8,16,26,0.72)]">
                            {{ $m['panggilan'] }}
                        </h3>

                        <p data-gsap="teks" data-gsap-delay="0.05"
                            class="relative z-10 sapphire-serif text-[1.12rem] sm:text-[1.18rem] font-semibold leading-snug text-[#E2EEF7]">
                            {{ $m['lengkap'] }}
                        </p>

                        <div data-gsap="garis" aria-hidden="true"
                            class="relative z-10 flex items-center justify-center gap-2.5 py-1">
                            <span class="h-px w-12 bg-gradient-to-r from-transparent to-[#B7CFE2]/60"></span>
                            <span class="h-1.5 w-1.5 rotate-45 bg-[#DFCFA9]"></span>
                            <span class="h-px w-12 bg-gradient-to-l from-transparent to-[#B7CFE2]/60"></span>
                        </div>

                        <div data-gsap="teks" data-gsap-delay="0.08"
                            class="relative z-10 mx-auto max-w-[270px] space-y-1">
                            <p class="sapphire-serif italic text-[12px] tracking-wide text-[#E6D6B0]">
                                {{ $m['labelOrtu'] }}
                            </p>
                            <p class="text-[12.5px] font-medium leading-relaxed text-[#F6F9FB]/92">
                                {{ $m['ayah'] }}@if ($m['ibu']) &amp; {{ $m['ibu'] }}@endif
                            </p>
                        </div>

                        @if ($m['instagram'])
                            <div data-gsap="mekar" data-gsap-delay="0.10" class="relative z-10 pt-2.5">
                                <a href="https://instagram.com/{{ $m['instagram'] }}" target="_blank" rel="noopener"
                                    class="group/ig inline-flex items-center gap-1.5 rounded-full border border-[#DFCFA9]/80 bg-gradient-to-r from-[#FFFFFF] to-[#E8F1F8] px-5 py-1.5 text-[11px] font-semibold text-[#152B43] shadow-[0_8px_20px_-8px_rgba(8,16,26,0.72)] transition active:scale-95 hover:from-[#3A6799] hover:to-[#2B527D] hover:border-[#D6E4EF] hover:text-white">
                                    <svg class="w-3.5 h-3.5 shrink-0 transition-colors text-[#3A6799] group-hover/ig:text-[#EDE3CC]"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                        <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                                    </svg>
                                    <span>{{ ltrim($m['instagram'], '@') }}</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </article>

                @if ($loop->first)
                    <div class="flex items-center justify-center gap-4 py-1" aria-hidden="true">
                        <span data-gsap="garis" class="h-px w-16 bg-gradient-to-r from-transparent to-[#9BB9D2]/80"></span>
                        <div data-gsap="mekar"
                            class="relative flex h-12 w-12 items-center justify-center rounded-full bg-white border border-[#9BB9D2]/75 shadow-sm ring-4 ring-[#E5EEF4]">
                            <span class="absolute inset-1 rounded-full border border-dashed border-[#9BB9D2]/65"></span>
                            <span class="font-kaligrafi text-3xl text-[#3A6799] leading-none pt-0.5">&amp;</span>
                        </div>
                        <span data-gsap="garis" class="h-px w-16 bg-gradient-to-l from-transparent to-[#9BB9D2]/80"></span>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    <div data-slideshow-sapphire data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
        class="relative h-76 sm:h-84 w-full overflow-hidden bg-[#1E3752]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Potret Pelataran Sapphire {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                decoding="async" class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-[50%_22%]"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach

        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, rgba(229,238,244,0.52) 0%, rgba(30,55,82,0) 24%, rgba(30,55,82,0.46) 62%, #1E3752 100%);">
        </div>
    </div>
@endif

@if ($undangan->fiturAktif('hitung_mundur') && $isoTarget)
    {{-- Save The Date: Transisi Mulus ke Royal Sapphire-Slate --}}
    <section data-layout-countdown="sapphire" x-data="{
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
        class="relative -mt-px bg-gradient-to-b from-[#1E3752] via-[#182E45] to-[#112133] shadow-[0_-2px_0_0_#1E3752] text-[#F6F9FB] {{ $fotoGaleriSlideshow->isNotEmpty() ? 'pt-3' : 'pt-12' }} text-center overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 76% 54% at 50% 42%, rgba(183,207,226,0.16) 0%, rgba(237,227,204,0.08) 46%, transparent 74%);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 sapphire-pola-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%);"></div>

        <div class="relative z-10 max-w-md mx-auto px-5 pb-10 space-y-5">
            <img src="{{ $asetSapphire['mahkota'] }}" alt="" data-gsap="turun" loading="lazy"
                decoding="async" class="w-40 sm:w-44 mx-auto opacity-95 drop-shadow-[0_6px_14px_rgba(9,18,28,0.52)] animasi-ayun-3d">

            <div data-gsap="naik" class="space-y-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#D6E4EF]/80"></span>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#EDE3CC]">
                        Menuju Hari Bahagia
                    </p>
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#D6E4EF]/80"></span>
                </div>
                <h2 class="font-kaligrafi text-[2.35rem] sm:text-[2.65rem] tracking-[0.02em] text-white drop-shadow-xs leading-tight">
                    {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}
                </h2>
            </div>

            <div class="grid grid-cols-4 gap-2.5 sm:gap-3 pt-1">
                @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                    <div data-gsap="mekar" data-gsap-delay="{{ number_format($loop->index * 0.07, 2, '.', '') }}"
                        class="relative rounded-t-[1.75rem] rounded-b-[1.05rem] bg-white/[0.11] backdrop-blur-md border border-[#D6E4EF]/45 py-4 px-1 shadow-[0_14px_28px_-10px_rgba(9,18,28,0.52)] overflow-hidden">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-x-3 top-0 h-px bg-gradient-to-r from-transparent via-white/55 to-transparent"></span>
                        <div class="sapphire-serif text-[1.9rem] sm:text-[2.15rem] font-semibold leading-none text-white tabular-nums drop-shadow-xs"
                            x-text="{{ $var }}"
                            x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                            00</div>
                        <div class="mt-1.5 text-[8.5px] uppercase tracking-[0.2em] font-semibold text-[#EDE3CC]">
                            {{ $label }}</div>
                    </div>
                @endforeach
            </div>

            <p data-gsap="teks" class="text-xs text-[#E4EEF5]/90 max-w-xs mx-auto leading-relaxed pt-1">
                {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Merupakan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir pada hari istimewa kami:') }}
            </p>

            @if ($googleCalUrl)
                <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-1">
                    <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                        class="sapphire-tombol-pearl sapphire-tombol-kilau relative overflow-hidden inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs sm:text-sm font-semibold transition active:scale-95">
                        <svg class="w-4 h-4 text-[#3A6799]" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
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

        {{-- Lengkungan Halus Membuka Rangkaian Acara (#F6F9FB) Tanpa Garis --}}
        <div aria-hidden="true" class="relative z-10 w-full leading-none -mb-px">
            <svg viewBox="0 0 460 38" preserveAspectRatio="none" class="block w-full h-7 sm:h-9">
                <path d="M -2,44 L -2,32 Q 230,-6 462,32 L 462,44 Z" fill="#F6F9FB" />
            </svg>
        </div>
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    {{-- Rangkaian Acara: Kartu Plakat Pelataran Royal Sapphire Seragam --}}
    <section data-layout-acara="sapphire" data-acara-pelataran-sapphire
        class="relative z-20 -mt-px bg-gradient-to-b from-[#F6F9FB] via-[#EDF3F8] to-[#E5EEF4] px-4 sm:px-5 pt-10 pb-14 text-[#1E3752] overflow-x-clip">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 sapphire-kertas-porselen"></div>

        <div class="relative z-10 max-w-md mx-auto space-y-8">
            <div class="text-center space-y-2">
                <img src="{{ $asetSapphire['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun" class="w-36 mx-auto pb-0.5">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#9BB9D2]"></span>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.34em] text-[#3A6799]">
                        Waktu &amp; Tempat
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#9BB9D2]"></span>
                </div>
                <h2 data-gsap="naik" class="font-kaligrafi text-[2.4rem] sm:text-[2.65rem] tracking-[0.02em] text-[#1E3752] leading-tight">
                    {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}
                </h2>
            </div>

            <div class="space-y-7">
                @foreach ($undangan->daftarAcara as $acara)
                    @php
                        $nomorAcara = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                        $tanggalAcaraObj = $acara->tanggal_acara;
                        $hariAcara = $tanggalAcaraObj?->locale('id')->translatedFormat('l') ?? '';
                        $angkaTanggal = $tanggalAcaraObj?->format('d') ?? '--';
                        $bulanAcara = $tanggalAcaraObj?->locale('id')->translatedFormat('F') ?? '';
                        $tahunAcara = $tanggalAcaraObj?->format('Y') ?? '';
                        $rentangJam =
                            substr((string) $acara->waktu_mulai, 0, 5) .
                            ($acara->waktu_selesai ? ' – ' . substr((string) $acara->waktu_selesai, 0, 5) : ' – Selesai');
                        $zonaWaktu = $acara->zona_waktu ?: 'WIB';
                    @endphp

                    {{-- Kartu Undangan Gala Pass Bertakik Tiket: Kubah Royal Sapphire + Ribbon Jadwal + Plakat Porselen --}}
                    <article data-gsap="{{ $loop->odd ? 'kiri' : 'kanan' }}"
                        class="relative rounded-[1.85rem] border border-[#9BB9D2]/85 bg-[#FCFBF7] shadow-[0_26px_54px_-18px_rgba(16,33,52,0.34)] overflow-hidden kartu-3d">

                        {{-- Bagian Atas: Kubah Beludru Royal Sapphire dengan Tajuk Acara & Mahkota Watercolor --}}
                        <div
                            class="relative bg-gradient-to-br from-[#234263] via-[#18304B] to-[#102236] px-6 pt-5 pb-12 text-[#F6F9FB] overflow-hidden">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-55 sapphire-pola-gelap"></div>
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                style="background: radial-gradient(ellipse 74% 58% at 50% 24%, rgba(214,228,239,0.18) 0%, transparent 68%);">
                            </div>

                            <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async" class="pointer-events-none absolute -top-1 -left-1 w-18 opacity-42">
                            <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async" class="pointer-events-none absolute -top-1 -right-1 w-18 -scale-x-100 opacity-42">

                            {{-- Baris Tajuk Editorial: Nomor Acara & Nama Hari --}}
                            <div class="relative z-10 flex items-center justify-between border-b border-[#D6E4EF]/18 pb-2.5">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full border border-[#DFCFA9]/55 bg-white/[0.08] px-3 py-0.5 text-[8.5px] font-bold uppercase tracking-[0.26em] text-[#EDE3CC]">
                                    <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#EDE3CC]"></span>
                                    <span>Acara {{ $nomorAcara }}</span>
                                </span>
                                @if ($hariAcara !== '')
                                    <span class="sapphire-serif italic text-[13px] tracking-wide text-[#D6E4EF]">
                                        {{ $hariAcara }}
                                    </span>
                                @endif
                            </div>

                            {{-- Mahkota Watercolor & Judul Kaligrafi Acara --}}
                            <div class="relative z-10 pt-3 text-center space-y-1">
                                <img src="{{ $asetSapphire['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                                    decoding="async" class="w-26 mx-auto opacity-95 drop-shadow-xs">
                                <h3 class="font-kaligrafi text-[2.95rem] sm:text-[3.2rem] leading-[1.04] text-white drop-shadow-[0_4px_14px_rgba(8,16,26,0.65)]">
                                    {{ $acara->nama_acara }}
                                </h3>
                            </div>
                        </div>

                        {{-- Pinggang Takik Tiket Ganda + Ribbon Jadwal Tanggal & Waktu Mengambang --}}
                        <div class="relative z-20 -mt-7 px-4 sm:px-5">
                            {{-- Takik Setengah Lingkaran Kiri & Kanan Menyerupai Gala Pass --}}
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-[22px] -left-3.5 h-7 w-7 rounded-full bg-[#EDF3F8] border border-[#9BB9D2]/85 shadow-inner z-10"></span>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-[22px] -right-3.5 h-7 w-7 rounded-full bg-[#EDF3F8] border border-[#9BB9D2]/85 shadow-inner z-10"></span>
                            <div aria-hidden="true"
                                class="pointer-events-none absolute inset-x-3 top-[35px] border-t border-dashed border-[#C9B282]/55 z-0"></div>

                            <div data-gsap="mekar"
                                class="relative z-20 mx-auto rounded-2xl bg-white border border-[#DFCFA9]/90 px-4 py-3 shadow-[0_12px_26px_-10px_rgba(16,33,52,0.28)] grid grid-cols-[1fr_auto_1fr] items-center gap-3">
                                {{-- Kolom Tanggal: Angka Besar + Bulan & Tahun --}}
                                <div class="flex items-center justify-center gap-2.5">
                                    <span
                                        class="sapphire-serif text-[2.15rem] sm:text-[2.3rem] font-bold leading-none tabular-nums text-[#18304B]">
                                        {{ $angkaTanggal }}
                                    </span>
                                    <div class="text-left leading-tight space-y-0.5">
                                        <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#2C5582]">
                                            {{ $bulanAcara }}
                                        </p>
                                        <p class="text-[9.5px] font-semibold tracking-[0.2em] text-[#8A7146]">
                                            {{ $tahunAcara }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Garis Pemisah Vertikal Champagne --}}
                                <span aria-hidden="true"
                                    class="h-8 w-px bg-gradient-to-b from-transparent via-[#C9B282]/80 to-transparent"></span>

                                {{-- Kolom Waktu: Ikon Jam + Rentang Jam + Zona --}}
                                <div class="text-center leading-tight space-y-0.5">
                                    <div class="inline-flex items-center justify-center gap-1 text-[#8A7146]">
                                        <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9" />
                                            <path d="M12 7v5l3 2" />
                                        </svg>
                                        <span class="text-[8.5px] font-bold uppercase tracking-[0.22em]">Pukul</span>
                                    </div>
                                    <p class="text-[11.5px] sm:text-xs font-bold tabular-nums whitespace-nowrap text-[#18304B]">
                                        {{ $rentangJam }}
                                    </p>
                                    <p class="text-[9px] font-bold uppercase tracking-[0.22em] text-[#3A6799]">
                                        {{ $zonaWaktu }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Bagian Bawah: Plakat Lokasi Porselen Gading Terang + Tombol Royal Sapphire --}}
                        <div
                            class="relative bg-gradient-to-b from-[#FCFBF7] via-[#F7FAFC] to-[#EDF3F8] px-6 pt-5 pb-7 text-center text-[#1E3752] overflow-hidden">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-60 sapphire-kertas-porselen"></div>
                            <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async" class="pointer-events-none absolute -bottom-1.5 -left-1.5 w-16 -scale-y-100 opacity-32">
                            <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async" class="pointer-events-none absolute -bottom-1.5 -right-1.5 w-16 -scale-x-100 -scale-y-100 opacity-32">

                            <div class="relative z-10 space-y-3">
                                <div class="space-y-1.5">
                                    <div
                                        class="mx-auto flex h-8 w-8 items-center justify-center rounded-full bg-[#EBF2F8] border border-[#C6D9E9] text-[#2B537E] shadow-xs">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                        </svg>
                                    </div>
                                    <p class="sapphire-serif text-[1.24rem] font-bold leading-snug text-[#172E48]">
                                        {{ $acara->nama_tempat }}
                                    </p>
                                    <p class="text-xs leading-relaxed max-w-[272px] mx-auto text-[#3E5C7A]">
                                        {{ $acara->alamat_lengkap }}
                                    </p>
                                </div>

                                @if ($acara->link_maps)
                                    <div class="pt-1">
                                        <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                            class="sapphire-tombol-royal sapphire-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-7 py-2.5 text-[11px] font-bold uppercase tracking-[0.16em] transition active:scale-95">
                                            <svg class="w-3.5 h-3.5 shrink-0 text-[#EDE3CC]"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"
                                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                                <circle cx="12" cy="10" r="3" />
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
    <section class="relative z-10 py-12 px-5 space-y-6">
        @if ($adaDressCode)
            <div data-section-dress-code="sapphire" data-gsap="kartu"
                class="relative max-w-md mx-auto rounded-[1.75rem] border-[2px] border-[#9BB9D2]/75 bg-[#F6F9FB] px-6 py-9 text-center text-[#1E3752] shadow-xl space-y-4 overflow-hidden kartu-3d">
                <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -left-1 w-18 opacity-55">
                <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -right-1 w-18 -scale-x-100 opacity-55">

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.25rem] sm:text-[2.45rem] text-[#1E3752] leading-tight">
                    Dress Code</h2>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 text-xs sm:text-sm text-[#3B5570] leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="relative z-10 flex items-center justify-center gap-3.5 pt-2">
                        @foreach ($dressCodeWarna as $hex)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                title="{{ $hex }}"
                                class="h-11 w-11 rounded-full ring-2 ring-white shadow-[0_6px_14px_rgba(30,55,82,0.22)] border border-[#9BB9D2]/65"
                                style="background-color: {{ $hex }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="relative max-w-md mx-auto overflow-hidden rounded-[1.75rem] border-[2px] border-[#9BB9D2]/75 bg-[#F6F9FB] px-6 py-9 text-center text-[#1E3752] shadow-xl space-y-3 kartu-3d">
                <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -left-1 w-16 opacity-48">
                <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -right-1 w-16 -scale-x-100 opacity-48">

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.25rem] sm:text-[2.45rem] text-[#1E3752] leading-tight">
                    Live Streaming</h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="relative z-10 text-xs sm:text-sm text-[#3B5570] leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-2">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="sapphire-tombol-royal inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-semibold transition active:scale-95">
                        <svg class="w-4 h-4 text-[#D6E4EF] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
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
    {{-- Cerita Cinta: Alur Scroll Berkelok Kiri-Kanan + Kartu Surat Gading Berpita Royal Sapphire (Ringkas 4:3) --}}
    <section data-layout-cerita="sapphire" data-cerita-sapphire-floral
        class="relative bg-gradient-to-b from-[#EDF4F8] via-[#F6F9FB] to-[#E5EEF4] px-4 sm:px-5 py-16 text-[#1E3752] overflow-hidden border-t border-[#9BB9D2]/42">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-75 sapphire-kertas-porselen"></div>
        <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -left-2 w-24 opacity-48">
        <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -right-2 w-24 -scale-x-100 opacity-48">
        <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-1 -left-2 w-24 -scale-y-100 opacity-38">
        <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-1 -right-2 w-24 -scale-x-100 -scale-y-100 opacity-38">

        <div class="relative z-10 max-w-[412px] mx-auto space-y-8">
            <div data-scroll-scrub class="text-center space-y-1.5 relative">
                <img src="{{ $asetSapphire['aksenMawar'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-1 right-2 w-10 opacity-85 animasi-melayang">
                <img src="{{ $asetSapphire['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun" class="w-36 mx-auto pb-0.5">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#9BB9D2]"></span>
                    <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#3A6799]">
                        Kisah Kami
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#9BB9D2]"></span>
                </div>
                <h2 data-gsap="naik" class="font-kaligrafi text-[2.85rem] sm:text-[3.1rem] text-[#1E3752] leading-tight">
                    {{ $undangan->teksKustom('judul_cerita', 'Cerita Cinta') }}
                </h2>
                <p data-gsap="teks" data-gsap-delay="0.06" class="text-xs text-[#3B5570] max-w-xs mx-auto leading-relaxed">
                    Lembaran perjalanan singkat yang merangkai pertemuan kami hingga melangkah ke pelaminan.
                </p>
            </div>

            {{-- Jalur SVG Scroll Berjalan Berkelok Kiri-Kanan Nuansa Sapphire-Gading --}}
            <div data-alur-cerita class="relative pt-1 pb-3">
                <svg data-alur-svg aria-hidden="true" preserveAspectRatio="none"
                    class="pointer-events-none absolute inset-0 w-full h-full z-0 overflow-visible">
                    <defs>
                        <linearGradient id="alurSapphireFloral" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#9BB9D2" />
                            <stop offset="32%" stop-color="#3A6799" />
                            <stop offset="68%" stop-color="#1E3752" />
                            <stop offset="100%" stop-color="#C9B282" />
                        </linearGradient>
                    </defs>
                    <path data-alur-jejak fill="none" stroke="#9BB9D2" stroke-opacity="0.48" stroke-width="2"
                        stroke-dasharray="4 6" stroke-linecap="round" />
                    <path data-alur-pendar fill="none" stroke="#B7CFE2" stroke-opacity="0.58" stroke-width="7"
                        stroke-linecap="round" />
                    <path data-alur-garis fill="none" stroke="url(#alurSapphireFloral)" stroke-width="2.75"
                        stroke-linecap="round" />
                </svg>

                {{-- Penanda Cahaya Berlian Safir Mengikuti Guliran Layar --}}
                <div data-alur-penanda aria-hidden="true"
                    class="pointer-events-none absolute top-0 left-0 z-30 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300">
                    <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#B7CFE2]/85"></span>
                    <span
                        class="relative h-3 w-3 rotate-45 rounded-[2px] bg-[#F6F9FB] border-2 border-[#3A6799] shadow-[0_0_16px_rgba(58,103,153,0.9)]"></span>
                </div>

                {{-- Titik Awal Alur di Tengah Atas --}}
                <div class="relative z-10 flex justify-center mb-9">
                    <span data-alur-mulai aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#1E3752] border-2 border-[#D6E4EF] shadow-[0_0_0_5px_rgba(155,185,210,0.3)]">
                        <span class="h-1.5 w-1.5 rotate-45 bg-[#EDE3CC]"></span>
                    </span>
                </div>

                @php
                    $romawiSapphire = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
                @endphp

                {{-- Daftar Bab: Kartu Surat Gading Berpita Royal Sapphire Ringkas 4:3 Bergantian Kiri & Kanan --}}
                <div class="relative z-10 space-y-10">
                    @foreach ($ceritaList as $idx => $cerita)
                        @php
                            $fotoCeritaUrl = !$tanpaFoto ? \App\Support\MediaPublik::url($cerita['foto'] ?? null) : null;
                            $keteranganModal = trim(($cerita['judul'] ?? 'Cerita Cinta') . (!empty($cerita['tanggal']) ? ' — ' . $cerita['tanggal'] : ''));
                            $angkaRomawi = $romawiSapphire[$idx] ?? (string) ($idx + 1);
                            $sisiKiri = $idx % 2 === 0;
                        @endphp

                        <div data-alur-bab class="relative {{ $sisiKiri ? 'pl-11 sm:pl-12' : 'pr-11 sm:pr-12' }}">
                            {{-- Medali Romawi Bercincin Ganda Bergantian Kiri & Kanan --}}
                            <div data-alur-titik aria-hidden="true"
                                class="alur-titik absolute top-11 {{ $sisiKiri ? 'left-0' : 'right-0' }} z-20 flex h-9 w-9 items-center justify-center rounded-full bg-[#FFFFFF] border-2 border-[#6D93B8] ring-2 ring-[#EDF4F8] text-[11px] font-serif font-bold text-[#1E3752] shadow-md">
                                <span class="pointer-events-none absolute inset-[2px] rounded-full border border-dashed border-[#9BB9D2]/70"></span>
                                <span class="relative z-10">{{ $angkaRomawi }}</span>
                            </div>
                            {{-- Cabang Perak Menghubungkan Medali ke Kartu --}}
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-[61px] {{ $sisiKiri ? 'left-9 bg-gradient-to-r' : 'right-9 bg-gradient-to-l' }} z-10 h-[1.5px] w-2.5 sm:w-3.5 from-[#6D93B8] to-[#D6E4EF]/60"></span>

                            <article data-alur-kartu
                                class="alur-kartu group relative rounded-[1.6rem] bg-[#FBF9F4] text-[#1E3752] border-[1.5px] border-[#9BB9D2]/80 shadow-[0_22px_44px_-16px_rgba(30,55,82,0.22)] overflow-hidden kartu-3d">
                                {{-- Pita Header Royal Sapphire Berbingkai Gading --}}
                                <div
                                    class="flex items-center justify-between gap-2 bg-gradient-to-r from-[#274666] via-[#1E3752] to-[#15283C] px-4 py-2.5 text-[#F6F9FB] border-b border-[#EDE3CC]/45">
                                    <span class="inline-flex items-center gap-1.5 text-[9px] font-bold uppercase tracking-[0.26em] text-[#EDE3CC]">
                                        <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#B7CFE2]"></span>
                                        <span>Chapter {{ $angkaRomawi }}</span>
                                    </span>
                                    @if (!empty($cerita['tanggal']))
                                        <span
                                            class="rounded-full bg-[#FBF9F4]/95 border border-[#D6E4EF] px-2.5 py-0.5 text-[8.5px] font-bold uppercase tracking-wider text-[#1E3752]">
                                            {{ $cerita['tanggal'] }}
                                        </span>
                                    @endif
                                </div>

                                @if ($fotoCeritaUrl)
                                    {{-- Potret Surat Klasik Rasio 4:3 di Dalam Bingkai Gading --}}
                                    <div class="p-3 pb-0">
                                        <button type="button"
                                            @click="bukaGaleri(@js($fotoCeritaUrl), @js($keteranganModal))"
                                            aria-label="Lihat foto {{ $cerita['judul'] ?? 'Cerita Cinta' }}"
                                            data-gsap="potret"
                                            class="relative block w-full aspect-[4/3] rounded-[1rem] overflow-hidden bg-[#162A40] border border-[#D5C39C]/75 cursor-pointer text-left shadow-xs">
                                            <div data-gsap-scrub="foto" class="relative w-full h-full">
                                                <img src="{{ $fotoCeritaUrl }}" alt="{{ $cerita['judul'] ?? 'Cerita Cinta' }}"
                                                    loading="lazy" decoding="async"
                                                    class="w-full h-full object-cover object-[50%_22%] group-hover:scale-105 transition duration-700">
                                            </div>
                                            <span aria-hidden="true"
                                                class="pointer-events-none absolute inset-1.5 rounded-[0.75rem] border border-white/50"></span>
                                        </button>
                                    </div>
                                @endif

                                {{-- Panel Narasi Kertas Gading Klasik --}}
                                <div class="relative z-10 px-5 pt-4 pb-5 text-center space-y-2 overflow-hidden">
                                    <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                        decoding="async"
                                        class="pointer-events-none absolute -bottom-2 -left-2 w-12 -scale-y-100 opacity-32">
                                    <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                        decoding="async"
                                        class="pointer-events-none absolute -bottom-2 -right-2 w-12 -scale-x-100 -scale-y-100 opacity-32">

                                    <h3 data-gsap="{{ $sisiKiri ? 'kiri' : 'kanan' }}"
                                        class="relative z-10 sapphire-serif text-[1.28rem] sm:text-[1.38rem] font-bold text-[#1E3752] leading-snug">
                                        {{ $cerita['judul'] ?? '' }}
                                    </h3>

                                    <div data-gsap="garis" aria-hidden="true" class="relative z-10 flex items-center justify-center gap-2.5">
                                        <span class="h-px w-9 bg-gradient-to-r from-transparent to-[#7EA3C2]/80"></span>
                                        <span class="w-1.5 h-1.5 rotate-45 bg-[#C9B282]"></span>
                                        <span class="h-px w-9 bg-gradient-to-l from-transparent to-[#7EA3C2]/80"></span>
                                    </div>

                                    <p data-gsap="teks" data-gsap-delay="0.06"
                                        class="relative z-10 text-xs text-[#3B5570] leading-[1.72] max-w-[265px] mx-auto">
                                        {{ $cerita['cerita'] ?? '' }}
                                    </p>

                                    <div aria-hidden="true" class="relative z-10 pt-0.5 flex justify-center">
                                        <img src="{{ $asetSapphire['garland'] }}" alt="" loading="lazy" decoding="async"
                                            class="w-20 opacity-85">
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                {{-- Simpul Akhir Alur di Tengah Bawah --}}
                <div class="relative z-10 mt-9 flex flex-col items-center gap-2">
                    <div data-alur-akhir aria-hidden="true"
                        class="alur-akhir flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-b from-[#2E5278] to-[#162A40] border-2 border-[#D6E4EF] text-[#F6F9FB] shadow-md">
                        <svg class="w-4 h-4 text-[#EDE3CC]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/92 border border-[#9BB9D2]/65 px-3.5 py-1 shadow-2xs">
                        <span class="text-[9.5px] font-bold uppercase tracking-[0.24em] text-[#1E3752]">
                            Menuju Hari Bahagia
                        </span>
                        <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#C9B282]"></span>
                        <span class="font-serif text-[10px] font-bold tracking-[0.14em] text-[#3A6799]">
                            {{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    {{-- Galeri: Latar Royal Sapphire-Slate Gelap Kontras dengan 10 Foto Proporsi Potret Lega (Setara Tema Adat) --}}
    <section data-layout-galeri="sapphire" data-galeri-kolase-sapphire
        class="relative bg-gradient-to-b from-[#192E45] via-[#233F5D] to-[#112133] px-4 sm:px-5 py-16 text-[#F6F9FB] overflow-hidden border-y border-[#9BB9D2]/32">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 75% 48% at 50% 0%, rgba(214,228,239,0.12) 0%, transparent 65%), radial-gradient(ellipse 65% 45% at 50% 100%, rgba(237,227,204,0.10) 0%, transparent 68%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 sapphire-pola-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%);"></div>
        <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -left-2 w-24 opacity-28">
        <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -right-2 w-24 -scale-x-100 opacity-28">
        <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-1 -left-2 w-24 -scale-y-100 opacity-22">
        <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-1 -right-2 w-24 -scale-x-100 -scale-y-100 opacity-22">

        <div class="relative z-10 max-w-md mx-auto space-y-7">
            <div data-scroll-scrub class="text-center overflow-hidden space-y-2">
                <img src="{{ $asetSapphire['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun" class="w-36 mx-auto opacity-95 drop-shadow-[0_4px_12px_rgba(9,18,28,0.42)]">
                <div data-gsap="kiri">
                    <h2 class="scroll-scrub-kiri font-kaligrafi text-[2.45rem] sm:text-[2.7rem] tracking-[0.02em] text-[#F6F9FB] leading-tight">
                        {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}
                    </h2>
                </div>
                <div data-gsap="kanan" data-gsap-delay="0.06">
                    <div class="scroll-scrub-kanan flex items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#EDE3CC]">
                        <span class="h-px w-10 bg-[#D6E4EF]/55"></span>
                        <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                        <span class="h-px w-10 bg-[#D6E4EF]/55"></span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 items-stretch gap-2.5 sm:gap-3">
                @foreach ($undangan->daftarGaleri as $foto)
                    @php
                        $urlFotoGaleri = $foto->urlFoto();
                        $indeksGaleri = $loop->index;
                        $slotGaleri = $indeksGaleri % 10;
                        $terakhirGaleri = $loop->last;
                        $kelasKolom = match ($slotGaleri) {
                            0, 5 => 'col-span-2 aspect-[16/10] rounded-xl',
                            1, 6 => $terakhirGaleri ? 'col-span-2 aspect-[16/10] rounded-xl' : 'col-span-1 aspect-[3/4] rounded-xl',
                            2, 7 => 'col-span-1 aspect-[3/4] rounded-xl',
                            3 => $terakhirGaleri ? 'col-span-2 aspect-[16/10] rounded-xl' : 'col-span-1 aspect-[4/5] rounded-xl',
                            4 => 'col-span-1 aspect-[4/5] rounded-xl',
                            8 => $terakhirGaleri ? 'col-span-2 aspect-[16/10] rounded-xl' : 'col-span-1 aspect-[3/4] rounded-xl',
                            default => 'col-span-1 aspect-[3/4] rounded-xl',
                        };
                    @endphp
                    @if ($urlFotoGaleri)
                        <button type="button"
                            @click="bukaGaleri(@js($urlFotoGaleri), @js($foto->keterangan ?? 'Momen Bahagia'))"
                            data-gsap="potret"
                            data-gsap-delay="{{ number_format(($indeksGaleri % 2) * 0.07, 2, '.', '') }}"
                            class="group relative block w-full overflow-hidden bg-[#112133] border border-[#E4EEF5]/30 shadow-[0_16px_32px_-16px_rgba(9,18,28,0.65)] cursor-pointer kartu-3d {{ $kelasKolom }}">
                            <img src="{{ $urlFotoGaleri }}"
                                alt="{{ $foto->keterangan ?: 'Galeri ' . $undangan->nama_panggilan_pria . ' & ' . $undangan->nama_panggilan_wanita }}"
                                loading="lazy" decoding="async"
                                class="block w-full h-full object-cover object-[50%_20%] group-hover:scale-105 transition duration-700">
                            @if ($foto->keterangan)
                                <span
                                    class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#112133]/88 via-[#112133]/32 to-transparent px-3 pt-7 pb-2.5 text-left text-[10.5px] font-medium text-[#F6F9FB] opacity-0 group-hover:opacity-100 transition duration-300">
                                    {{ $foto->keterangan }}
                                </span>
                            @endif
                        </button>
                    @endif
                @endforeach
            </div>

            <div data-gsap="garis"
                class="flex flex-col items-center justify-center gap-2.5 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#EDE3CC]/88">
                <div class="flex items-center justify-center gap-3">
                    <span class="h-px w-10 bg-[#D6E4EF]/45"></span>
                    <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                    <span class="h-px w-10 bg-[#D6E4EF]/45"></span>
                </div>
                <img src="{{ $asetSapphire['garland'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-36 opacity-88">
            </div>
        </div>
    </section>
@endif

{{-- Mempelai: Herbarium Konservatori Sepia dengan Kartu Bingkai Ganda Perkamen & Potret Lengkung Victoria --}}
<section data-layout-mempelai="vintage"
    class="relative z-20 -mt-px overflow-x-clip bg-gradient-to-b from-[#F3EAE0] via-[#FAF6F0] to-[#ECE1D3] text-[#4E372A]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-75 vintage-kertas-perkamen"></div>

    <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-1 -left-2 w-24 opacity-52 z-10">
    <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-1 -right-2 w-24 -scale-x-100 opacity-52 z-10">

    <div class="relative z-20 max-w-md mx-auto px-4 sm:px-5 pt-4 pb-14 space-y-8">
        <div class="text-center space-y-2 px-2">
            <div data-gsap="turun">
                <img src="{{ $asetVintage['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-36 mx-auto opacity-95 drop-shadow-xs">
            </div>
            <p data-gsap="mekar" class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#C67342]">The Couple</p>
            <h2 data-gsap="naik" class="vintage-serif text-[2rem] sm:text-[2.25rem] font-bold text-[#4E372A] leading-tight">
                {{ $undangan->teksKustom('judul_mempelai', 'Mempelai Berbahagia') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs text-[#6E5343] max-w-xs mx-auto leading-relaxed">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan pernikahan putra-putri kami:') }}
            </p>
        </div>

        @php
            $daftarMempelaiVintage = [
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

        {{-- Kartu Mempelai Eksklusif Vintage Floral: Bingkai Mat Herbarium Espresso-Sepia + Lembar Perkamen + Pita Kaki Beludru --}}
        <div class="space-y-8">
            @foreach ($daftarMempelaiVintage as $m)
                @php
                    $adalahPria = $m['pria'];
                    $adaFotoMempelai = !$tanpaFoto && !empty($m['foto']);
                @endphp
                <article
                    class="group relative rounded-[2.1rem] bg-gradient-to-b from-[#533A2C] via-[#412D22] to-[#2F2018] p-3 border border-[#DFC4A6]/75 shadow-[0_30px_58px_-20px_rgba(52,34,24,0.48)] overflow-hidden kartu-3d">
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-55 vintage-pola-gelap"></div>

                    {{-- Lembar Perkamen Herbarium di Dalam Bingkai Espresso-Sepia --}}
                    <div
                        class="relative z-10 rounded-[1.5rem] bg-gradient-to-b from-[#FFFDF9] via-[#FAF6F0] to-[#F1E7DA] border border-[#DFC4A6]/80 px-4 sm:px-5 pt-5 pb-6 text-center text-[#4E372A] overflow-hidden">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-62 vintage-kertas-perkamen"></div>

                        {{-- Kupu-Kupu Sepia Melayang di Sudut Atas Lembar --}}
                        <img src="{{ $asetVintage['kupu'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                            class="pointer-events-none absolute top-4 {{ $adalahPria ? 'right-4' : 'left-4 -scale-x-100' }} w-10 opacity-82 z-20 animasi-melayang">

                        {{-- Tajuk Herbarium Mini --}}
                        <div data-gsap="turun" class="relative z-20 flex items-center justify-center gap-2 pb-1">
                            <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#C9AE94]"></span>
                            <span class="text-[9px] font-bold uppercase tracking-[0.34em] text-[#C67342]">
                                {{ $m['nomor'] }} &middot; {{ $m['labelInggris'] }}
                            </span>
                            <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#C9AE94]"></span>
                        </div>

                        {{-- Panggung Bingkai Lengkung Victoria Lebar (Bukaan 70%: L=15% R=15% T=11.5% B=11.4%) --}}
                        <div data-gsap="potret"
                            class="relative z-20 mx-auto my-1 w-[294px] sm:w-[314px] max-w-full aspect-[720/960] flex items-center justify-center">
                            <div
                                class="absolute inset-x-[13.6%] top-[10.4%] bottom-[10.4%] rounded-t-[10rem] rounded-b-[0.55rem] overflow-hidden bg-[#3B281E] shadow-[0_14px_28px_-10px_rgba(52,34,24,0.42)]">
                                @if ($adaFotoMempelai)
                                    <img src="{{ $m['foto'] }}" alt="{{ $m['lengkap'] }}" loading="lazy" decoding="async"
                                        class="w-full h-full object-cover object-[50%_18%] group-hover:scale-105 transition duration-700">
                                @else
                                    <div
                                        class="w-full h-full flex flex-col items-center justify-center gap-1 bg-gradient-to-b from-[#6E4E3B] via-[#4E372A] to-[#322219] text-[#FAF6F0]">
                                        <span class="text-[8.5px] uppercase tracking-[0.28em] text-[#E5B48A]">{{ $m['labelInggris'] }}</span>
                                        <span class="vintage-serif text-6xl font-bold leading-none">{{ $m['inisial'] }}</span>
                                    </div>
                                @endif
                            </div>

                            <img src="{{ $asetVintage['bingkaiMempelai'] }}" alt="" aria-hidden="true"
                                loading="lazy" decoding="async"
                                class="pointer-events-none relative z-10 w-full h-full object-contain {{ $adalahPria ? '' : '-scale-x-100' }} drop-shadow-[0_10px_18px_rgba(52,34,24,0.22)]">
                        </div>

                        {{-- Biodata Tipografi Herbarium Bersih --}}
                        <div class="relative z-20 -mt-1 space-y-2 px-1">
                            <h3 data-gsap="naik"
                                class="font-kaligrafi text-[3.55rem] sm:text-[3.85rem] leading-[0.98] text-[#4E372A]">
                                {{ $m['panggilan'] }}
                            </h3>

                            <p data-gsap="teks" data-gsap-delay="0.05"
                                class="vintage-serif text-[1rem] sm:text-[1.08rem] font-bold leading-snug text-[#7A5641]">
                                {{ $m['lengkap'] }}
                            </p>

                            <div data-gsap="garis" aria-hidden="true" class="flex items-center justify-center gap-2.5 py-0.5">
                                <span class="h-px w-11 bg-gradient-to-r from-transparent to-[#C9AE94]"></span>
                                <span class="h-1.5 w-1.5 rotate-45 bg-[#C67342]"></span>
                                <span class="h-px w-11 bg-gradient-to-l from-transparent to-[#C9AE94]"></span>
                            </div>

                            <div data-gsap="teks" data-gsap-delay="0.08" class="space-y-0.5">
                                <p class="vintage-serif italic text-[11.5px] text-[#687857]">
                                    {{ $m['labelOrtu'] }}
                                </p>
                                <p class="text-[12.5px] font-medium leading-relaxed text-[#4E372A]">
                                    {{ $m['ayah'] }}@if ($m['ibu']) &amp; {{ $m['ibu'] }}@endif
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Pita Kaki Beludru Espresso-Sepia: Peran & Tombol Instagram Terpadu --}}
                    <div
                        class="relative z-20 flex items-center justify-between gap-2 px-3 pt-3 pb-1 text-[#FAF6F0] {{ $adalahPria ? 'flex-row' : 'flex-row-reverse' }}">
                        <span
                            class="inline-flex items-center gap-1.5 text-[9px] font-bold uppercase tracking-[0.26em] text-[#E5B48A]">
                            <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#E5B48A]"></span>
                            <span>{{ $m['peran'] }}</span>
                        </span>

                        @if ($m['instagram'])
                            <a href="https://instagram.com/{{ $m['instagram'] }}" target="_blank" rel="noopener"
                                class="group/ig inline-flex items-center gap-1.5 rounded-full border border-[#E5B48A]/80 bg-gradient-to-r from-[#FFFDF9] to-[#F3E8DB] px-4 py-1.5 text-[11px] font-semibold text-[#4E372A] shadow-sm transition active:scale-95 hover:from-[#C67342] hover:to-[#A85D31] hover:border-[#FAF6F0] hover:text-white">
                                <svg class="w-3.5 h-3.5 shrink-0 transition-colors text-[#C67342] group-hover/ig:text-[#FAF6F0]"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                    <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                                </svg>
                                <span>{{ '@' . ltrim($m['instagram'], '@') }}</span>
                            </a>
                        @endif
                    </div>
                </article>

                @if ($loop->first)
                    <div class="flex items-center justify-center gap-4 py-1" aria-hidden="true">
                        <span data-gsap="garis" class="h-px w-16 bg-gradient-to-r from-transparent to-[#C9AE94]"></span>
                        <div data-gsap="mekar"
                            class="relative flex h-12 w-12 items-center justify-center rounded-full bg-[#FFFDF9] border border-[#C9AE94] shadow-sm ring-4 ring-[#F3EAE0]">
                            <span class="absolute inset-1 rounded-full border border-dashed border-[#C67342]/55"></span>
                            <span class="font-kaligrafi text-3xl text-[#C67342] leading-none pt-0.5">&amp;</span>
                        </div>
                        <span data-gsap="garis" class="h-px w-16 bg-gradient-to-l from-transparent to-[#C9AE94]"></span>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    <div data-slideshow-vintage data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
        class="relative h-76 sm:h-84 w-full overflow-hidden bg-[#3E2B20]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Potret Konservatori {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                decoding="async" class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-[50%_22%]"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach

        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, rgba(236,225,211,0.54) 0%, rgba(62,43,32,0) 24%, rgba(62,43,32,0.48) 62%, #3E2B20 100%);">
        </div>
    </div>
@endif

@if ($undangan->fiturAktif('hitung_mundur') && $isoTarget)
    {{-- Save The Date: Transisi Mulus ke Espresso-Sepia Konservatori --}}
    <section data-layout-countdown="vintage" x-data="{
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
        class="relative -mt-px bg-gradient-to-b from-[#3E2B20] via-[#34231A] to-[#261912] shadow-[0_-2px_0_0_#3E2B20] text-[#FAF6F0] {{ $fotoGaleriSlideshow->isNotEmpty() ? 'pt-3' : 'pt-12' }} text-center overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 76% 54% at 50% 42%, rgba(229,180,138,0.16) 0%, rgba(180,152,148,0.08) 46%, transparent 74%);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 vintage-pola-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%);"></div>

        <div class="relative z-10 max-w-md mx-auto px-5 pb-10 space-y-5">
            <img src="{{ $asetVintage['mahkota'] }}" alt="" data-gsap="turun" loading="lazy"
                decoding="async" class="w-40 sm:w-44 mx-auto opacity-95 drop-shadow-[0_6px_14px_rgba(20,12,8,0.52)] animasi-ayun-3d">

            <div data-gsap="naik" class="space-y-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#E5B48A]/80"></span>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#E5B48A]">
                        Menuju Hari Bahagia
                    </p>
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#E5B48A]/80"></span>
                </div>
                <h2 class="font-kaligrafi text-[2.45rem] sm:text-[2.75rem] tracking-[0.02em] text-white drop-shadow-xs leading-tight">
                    {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}
                </h2>
            </div>

            <div class="grid grid-cols-4 gap-2.5 sm:gap-3 pt-1">
                @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                    <div data-gsap="mekar" data-gsap-delay="{{ number_format($loop->index * 0.07, 2, '.', '') }}"
                        class="relative rounded-t-[1.75rem] rounded-b-[1.05rem] bg-white/[0.10] backdrop-blur-md border border-[#E5B48A]/48 py-4 px-1 shadow-[0_14px_28px_-10px_rgba(20,12,8,0.52)] overflow-hidden">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-x-3 top-0 h-px bg-gradient-to-r from-transparent via-[#FAF6F0]/55 to-transparent"></span>
                        <div class="vintage-serif text-[1.75rem] sm:text-[2rem] font-bold leading-none text-white tabular-nums drop-shadow-xs"
                            x-text="{{ $var }}"
                            x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                            00</div>
                        <div class="mt-1.5 text-[8.5px] uppercase tracking-[0.2em] font-semibold text-[#E5B48A]">
                            {{ $label }}</div>
                    </div>
                @endforeach
            </div>

            <p data-gsap="teks" class="text-xs text-[#F2E5D6]/90 max-w-xs mx-auto leading-relaxed pt-1">
                {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Merupakan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir pada hari istimewa kami:') }}
            </p>

            @if ($googleCalUrl)
                <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-1">
                    <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                        class="vintage-tombol-perkamen vintage-tombol-kilau relative overflow-hidden inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs sm:text-sm font-semibold transition active:scale-95">
                        <svg class="w-4 h-4 text-[#C67342]" viewBox="0 0 24 24" fill="none"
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

        {{-- Lengkungan Halus Membuka Rangkaian Acara (#FAF6F0) Tanpa Garis --}}
        <div aria-hidden="true" class="relative z-10 w-full leading-none -mb-px">
            <svg viewBox="0 0 460 38" preserveAspectRatio="none" class="block w-full h-7 sm:h-9">
                <path d="M -2,44 L -2,32 Q 230,-6 462,32 L 462,44 Z" fill="#FAF6F0" />
            </svg>
        </div>
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    {{-- Rangkaian Acara: Kartu Ledger Konservatori Perkamen dengan Stempel Kalender Sepia & Garland --}}
    <section data-layout-acara="vintage" data-acara-konservatori-vintage
        class="relative z-20 -mt-px bg-gradient-to-b from-[#FAF6F0] via-[#F4ECE1] to-[#ECE0D1] px-4 sm:px-5 pt-10 pb-14 text-[#4E372A] overflow-x-clip">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 vintage-kertas-perkamen"></div>

        <div class="relative z-10 max-w-md mx-auto space-y-8">
            <div class="text-center space-y-2">
                <img src="{{ $asetVintage['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun" class="w-36 mx-auto pb-0.5">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C9AE94]"></span>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.34em] text-[#C67342]">
                        Waktu &amp; Tempat
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C9AE94]"></span>
                </div>
                <h2 data-gsap="naik" class="font-kaligrafi text-[2.55rem] sm:text-[2.85rem] tracking-[0.02em] text-[#4E372A] leading-tight">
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

                    {{-- Kartu Acara Eksklusif Vintage Floral: Lembaran Herbarium Berbingkai Garis Ganda + Blok Stempel Tanggal Zaitun-Sepia --}}
                    <article data-gsap="{{ $loop->odd ? 'kiri' : 'kanan' }}"
                        class="relative rounded-[2rem] border border-[#C9AE94]/90 bg-gradient-to-b from-[#FFFDF9] via-[#FAF6F0] to-[#F1E6D8] shadow-[0_26px_52px_-20px_rgba(62,43,32,0.30)] overflow-hidden kartu-3d">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-62 vintage-kertas-perkamen"></div>
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-2.5 rounded-[1.5rem] border border-[#C9AE94]/55"></div>

                        {{-- Pita Atas Mahkota Konservatori Espresso-Sepia Berujung Lengkung Halus --}}
                        <div
                            class="relative bg-gradient-to-r from-[#583E2F] via-[#473125] to-[#583E2F] px-6 pt-5 pb-6 text-center text-[#FAF6F0] overflow-hidden">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-50 vintage-pola-gelap"></div>
                            <img src="{{ $asetVintage['kupu'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                class="pointer-events-none absolute top-3 right-4 w-9 opacity-75">
                            <p class="relative z-10 text-[9px] font-bold uppercase tracking-[0.34em] text-[#E5B48A]">
                                &diams; Acara {{ $nomorAcara }} &diams;
                            </p>
                            <h3 class="relative z-10 mt-1 font-kaligrafi text-[2.85rem] sm:text-[3.1rem] leading-[1.06] text-white drop-shadow-xs">
                                {{ $acara->nama_acara }}
                            </h3>
                        </div>

                        {{-- Garland Bunga Vintage Menggantung Tepat di Bawah Pita Atas --}}
                        <div class="relative z-20 -mt-5 px-4 pointer-events-none">
                            <img src="{{ $asetVintage['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async" class="w-40 mx-auto drop-shadow-xs">
                        </div>

                        <div class="relative z-10 px-6 sm:px-7 pt-2 pb-7 text-center space-y-5">
                            {{-- Blok Stempel Tanggal & Jam Bergaya Herbarium Dua Panel --}}
                            <div data-gsap="mekar"
                                class="grid grid-cols-2 gap-3 text-center">
                                <div
                                    class="rounded-2xl border border-[#C9AE94]/70 bg-white/85 px-3 py-3.5 shadow-2xs space-y-0.5">
                                    <p class="text-[8.5px] font-bold uppercase tracking-[0.24em] text-[#C67342]">
                                        {{ $hariAcara }}
                                    </p>
                                    <p class="vintage-serif text-[2rem] font-bold leading-none text-[#4E372A] tabular-nums py-0.5">
                                        {{ $angkaTanggal }}
                                    </p>
                                    <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-[#6E5343]">
                                        {{ $bulanAcara }} {{ $tahunAcara }}
                                    </p>
                                </div>

                                <div
                                    class="rounded-2xl border border-[#687857]/45 bg-[#687857]/[0.08] px-3 py-3.5 flex flex-col items-center justify-center space-y-1">
                                    <svg class="w-4 h-4 text-[#687857]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 7v5l3 2" />
                                    </svg>
                                    <p class="text-[12px] font-bold tabular-nums whitespace-nowrap text-[#4E372A]">
                                        {{ $rentangJam }}
                                    </p>
                                    <p class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#687857]">
                                        {{ $zonaWaktu }}
                                    </p>
                                </div>
                            </div>

                            {{-- Lokasi: Hanya Ikon Pin + Nama Tempat & Alamat --}}
                            <div class="space-y-1.5">
                                <div
                                    class="mx-auto flex h-8 w-8 items-center justify-center rounded-full bg-[#4E372A]/[0.08] border border-[#C9AE94]/75 text-[#C67342]">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                    </svg>
                                </div>
                                <p class="vintage-serif text-[1.12rem] sm:text-[1.18rem] font-bold leading-snug text-[#4E372A]">
                                    {{ $acara->nama_tempat }}
                                </p>
                                <p class="text-xs leading-relaxed max-w-[270px] mx-auto text-[#6E5343]">
                                    {{ $acara->alamat_lengkap }}
                                </p>
                            </div>

                            @if ($acara->link_maps)
                                <div class="pt-0.5">
                                    <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                        class="vintage-tombol-sepia vintage-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-7 py-2.5 text-[11px] font-bold uppercase tracking-[0.16em] transition active:scale-95">
                                        <svg class="w-3.5 h-3.5 shrink-0 text-[#E5B48A]"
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
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif

@if ($adaDressCode || (!empty($live['aktif']) && !empty($live['link'])))
    <section class="relative z-10 py-12 px-5 space-y-6">
        @if ($adaDressCode)
            <div data-section-dress-code="vintage" data-gsap="kartu"
                class="relative max-w-md mx-auto rounded-[1.75rem] border-[1.5px] border-[#C9AE94]/85 bg-[#FAF6F0] px-6 py-9 text-center text-[#4E372A] shadow-xl space-y-4 overflow-hidden kartu-3d">
                <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -left-1 w-18 opacity-55">
                <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -right-1 w-18 -scale-x-100 opacity-55">

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.35rem] sm:text-[2.55rem] text-[#4E372A] leading-tight">
                    Dress Code</h2>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 text-xs sm:text-sm text-[#6E5343] leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="relative z-10 flex items-center justify-center gap-3 pt-2">
                        @foreach ($dressCodeWarna as $hex)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                title="{{ $hex }}"
                                class="h-10 w-10 rounded-full ring-2 ring-white shadow-[0_6px_14px_rgba(78,55,42,0.22)] border border-[#C9AE94]/70"
                                style="background-color: {{ $hex }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="relative max-w-md mx-auto overflow-hidden rounded-[1.75rem] border-[1.5px] border-[#C9AE94]/85 bg-[#FAF6F0] px-6 py-9 text-center text-[#4E372A] shadow-xl space-y-3 kartu-3d">
                <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -left-1 w-16 opacity-48">
                <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -right-1 w-16 -scale-x-100 opacity-48">

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.35rem] sm:text-[2.55rem] text-[#4E372A] leading-tight">
                    Live Streaming</h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="relative z-10 text-xs sm:text-sm text-[#6E5343] leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-2">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="vintage-tombol-sepia inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-semibold transition active:scale-95">
                        <svg class="w-4 h-4 text-[#E5B48A] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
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
    {{-- Cerita Cinta: Alur Scroll Berjalan Berkelok Kiri-Kanan + Kartu Pos Vintage Herbarium 4:3 --}}
    <section data-layout-cerita="vintage" data-cerita-vintage-floral
        class="relative bg-gradient-to-b from-[#F5EDE2] via-[#FAF6F0] to-[#ECE0D1] px-4 sm:px-5 py-16 text-[#4E372A] overflow-hidden border-t border-[#C9AE94]/50">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-75 vintage-kertas-perkamen"></div>
        <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -left-2 w-24 opacity-48">
        <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -right-2 w-24 -scale-x-100 opacity-48">
        <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-1 -left-2 w-24 -scale-y-100 opacity-38">
        <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-1 -right-2 w-24 -scale-x-100 -scale-y-100 opacity-38">

        <div class="relative z-10 max-w-[412px] mx-auto space-y-8">
            <div data-scroll-scrub class="text-center space-y-1.5 relative">
                <img src="{{ $asetVintage['kupu'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-1 right-2 w-10 opacity-85 animasi-melayang">
                <img src="{{ $asetVintage['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun" class="w-36 mx-auto pb-0.5">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C9AE94]"></span>
                    <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#C67342]">
                        Kisah Kami
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C9AE94]"></span>
                </div>
                <h2 data-gsap="naik" class="font-kaligrafi text-[2.95rem] sm:text-[3.2rem] text-[#4E372A] leading-tight">
                    {{ $undangan->teksKustom('judul_cerita', 'Cerita Cinta') }}
                </h2>
                <p data-gsap="teks" data-gsap-delay="0.06" class="text-xs text-[#6E5343] max-w-xs mx-auto leading-relaxed">
                    Lembaran perjalanan singkat yang merangkai pertemuan kami hingga melangkah ke pelaminan.
                </p>
            </div>

            {{-- Jalur SVG Scroll Berjalan Berkelok Kiri-Kanan Nuansa Aprikot-Sepia-Zaitun --}}
            <div data-alur-cerita class="relative pt-1 pb-3">
                <svg data-alur-svg aria-hidden="true" preserveAspectRatio="none"
                    class="pointer-events-none absolute inset-0 w-full h-full z-0 overflow-visible">
                    <defs>
                        <linearGradient id="alurVintageFloral" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#D5BCA7" />
                            <stop offset="35%" stop-color="#C67342" />
                            <stop offset="70%" stop-color="#5B4031" />
                            <stop offset="100%" stop-color="#687857" />
                        </linearGradient>
                    </defs>
                    <path data-alur-jejak fill="none" stroke="#C9AE94" stroke-opacity="0.52" stroke-width="2"
                        stroke-dasharray="4 6" stroke-linecap="round" />
                    <path data-alur-pendar fill="none" stroke="#E5B48A" stroke-opacity="0.56" stroke-width="7"
                        stroke-linecap="round" />
                    <path data-alur-garis fill="none" stroke="url(#alurVintageFloral)" stroke-width="2.75"
                        stroke-linecap="round" />
                </svg>

                <div data-alur-penanda aria-hidden="true"
                    class="pointer-events-none absolute top-0 left-0 z-30 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300">
                    <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#E5B48A]/85"></span>
                    <span
                        class="relative h-3 w-3 rotate-45 rounded-[2px] bg-[#FAF6F0] border-2 border-[#C67342] shadow-[0_0_16px_rgba(198,115,66,0.9)]"></span>
                </div>

                <div class="relative z-10 flex justify-center mb-9">
                    <span data-alur-mulai aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#4E372A] border-2 border-[#E5B48A] shadow-[0_0_0_5px_rgba(201,174,148,0.34)]">
                        <span class="h-1.5 w-1.5 rotate-45 bg-[#FAF6F0]"></span>
                    </span>
                </div>

                @php
                    $romawiVintage = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
                @endphp

                <div class="relative z-10 space-y-10">
                    @foreach ($ceritaList as $idx => $cerita)
                        @php
                            $fotoCeritaUrl = !$tanpaFoto ? \App\Support\MediaPublik::url($cerita['foto'] ?? null) : null;
                            $keteranganModal = trim(($cerita['judul'] ?? 'Cerita Cinta') . (!empty($cerita['tanggal']) ? ' — ' . $cerita['tanggal'] : ''));
                            $angkaRomawi = $romawiVintage[$idx] ?? (string) ($idx + 1);
                            $sisiKiri = $idx % 2 === 0;
                        @endphp

                        <div data-alur-bab class="relative {{ $sisiKiri ? 'pl-11 sm:pl-12' : 'pr-11 sm:pr-12' }}">
                            <div data-alur-titik aria-hidden="true"
                                class="alur-titik absolute top-11 {{ $sisiKiri ? 'left-0' : 'right-0' }} z-20 flex h-9 w-9 items-center justify-center rounded-full bg-[#FFFDF9] border-2 border-[#C67342] ring-2 ring-[#F5EDE2] text-[11px] vintage-serif font-bold text-[#4E372A] shadow-md">
                                <span class="pointer-events-none absolute inset-[2px] rounded-full border border-dashed border-[#C9AE94]"></span>
                                <span class="relative z-10">{{ $angkaRomawi }}</span>
                            </div>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-[61px] {{ $sisiKiri ? 'left-9 bg-gradient-to-r' : 'right-9 bg-gradient-to-l' }} z-10 h-[1.5px] w-2.5 sm:w-3.5 from-[#C67342] to-[#DFC4A6]/60"></span>

                            <article data-alur-kartu
                                class="alur-kartu group relative rounded-[1.55rem] bg-[#FFFDF9] text-[#4E372A] border border-[#C9AE94]/85 shadow-[0_22px_44px_-16px_rgba(78,55,42,0.22)] overflow-hidden kartu-3d">
                                <div
                                    class="flex items-center justify-between gap-2 bg-gradient-to-r from-[#5B4031] via-[#4A3327] to-[#3B281E] px-4 py-2.5 text-[#FAF6F0] border-b border-[#E5B48A]/45">
                                    <span class="inline-flex items-center gap-1.5 text-[9px] font-bold uppercase tracking-[0.26em] text-[#E5B48A]">
                                        <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#FAF6F0]"></span>
                                        <span>Bab {{ $angkaRomawi }}</span>
                                    </span>
                                    @if (!empty($cerita['tanggal']))
                                        <span
                                            class="rounded-full bg-[#FAF6F0]/95 border border-[#E5B48A] px-2.5 py-0.5 text-[8.5px] font-bold uppercase tracking-wider text-[#4E372A]">
                                            {{ $cerita['tanggal'] }}
                                        </span>
                                    @endif
                                </div>

                                @if ($fotoCeritaUrl)
                                    <div class="p-3 pb-0">
                                        <button type="button"
                                            @click="bukaGaleri(@js($fotoCeritaUrl), @js($keteranganModal))"
                                            aria-label="Lihat foto {{ $cerita['judul'] ?? 'Cerita Cinta' }}"
                                            data-gsap="potret"
                                            class="relative block w-full aspect-[4/3] rounded-[1rem] overflow-hidden bg-[#3B281E] border border-[#C9AE94]/75 cursor-pointer text-left shadow-xs">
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

                                <div class="relative z-10 px-5 pt-4 pb-5 text-center space-y-2 overflow-hidden">
                                    <h3 data-gsap="{{ $sisiKiri ? 'kiri' : 'kanan' }}"
                                        class="relative z-10 vintage-serif text-[1.15rem] sm:text-[1.22rem] font-bold text-[#4E372A] leading-snug">
                                        {{ $cerita['judul'] ?? '' }}
                                    </h3>

                                    <div data-gsap="garis" aria-hidden="true" class="relative z-10 flex items-center justify-center gap-2.5">
                                        <span class="h-px w-9 bg-gradient-to-r from-transparent to-[#C9AE94]"></span>
                                        <span class="w-1.5 h-1.5 rotate-45 bg-[#C67342]"></span>
                                        <span class="h-px w-9 bg-gradient-to-l from-transparent to-[#C9AE94]"></span>
                                    </div>

                                    <p data-gsap="teks" data-gsap-delay="0.06"
                                        class="relative z-10 text-xs text-[#6E5343] leading-[1.72] max-w-[265px] mx-auto">
                                        {{ $cerita['cerita'] ?? '' }}
                                    </p>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="relative z-10 mt-9 flex flex-col items-center gap-2">
                    <div data-alur-akhir aria-hidden="true"
                        class="alur-akhir flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-b from-[#6E4E3B] to-[#3B281E] border-2 border-[#E5B48A] text-[#FAF6F0] shadow-md">
                        <svg class="w-4 h-4 text-[#E5B48A]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/92 border border-[#C9AE94]/70 px-3.5 py-1 shadow-2xs">
                        <span class="text-[9.5px] font-bold uppercase tracking-[0.24em] text-[#4E372A]">
                            Menuju Hari Bahagia
                        </span>
                        <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#C67342]"></span>
                        <span class="vintage-serif text-[10px] font-bold tracking-[0.14em] text-[#C67342]">
                            {{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    {{-- Galeri: Latar Espresso-Sepia Gelap Kontras Kuat dengan 10 Foto Potret Lega --}}
    <section data-layout-galeri="vintage" data-galeri-kolase-vintage
        class="relative bg-gradient-to-b from-[#3E2B20] via-[#4C3427] to-[#2B1C14] px-4 sm:px-5 py-16 text-[#FAF6F0] overflow-hidden border-y border-[#E5B48A]/35">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 75% 48% at 50% 0%, rgba(229,180,138,0.14) 0%, transparent 65%), radial-gradient(ellipse 65% 45% at 50% 100%, rgba(180,152,148,0.12) 0%, transparent 68%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 vintage-pola-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%);"></div>
        <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -left-2 w-24 opacity-28">
        <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -right-2 w-24 -scale-x-100 opacity-28">

        <div class="relative z-10 max-w-md mx-auto space-y-7">
            <div data-scroll-scrub class="text-center overflow-hidden space-y-2">
                <img src="{{ $asetVintage['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun" class="w-36 mx-auto opacity-95 drop-shadow-[0_4px_12px_rgba(20,12,8,0.42)]">
                <div data-gsap="kiri">
                    <h2 class="scroll-scrub-kiri font-kaligrafi text-[2.55rem] sm:text-[2.85rem] tracking-[0.02em] text-[#FAF6F0] leading-tight">
                        {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}
                    </h2>
                </div>
                <div data-gsap="kanan" data-gsap-delay="0.06">
                    <div class="scroll-scrub-kanan flex items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E5B48A]">
                        <span class="h-px w-10 bg-[#E5B48A]/55"></span>
                        <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                        <span class="h-px w-10 bg-[#E5B48A]/55"></span>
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
                    <button type="button"
                        @click="bukaGaleri(@js($urlFotoGaleri), @js($foto->keterangan ?? ''))"
                        data-gsap="galeri" data-gsap-delay="{{ number_format(($loop->index % 4) * 0.05, 2, '.', '') }}"
                        class="group relative overflow-hidden border border-[#E5B48A]/45 bg-[#2B1C14] shadow-[0_14px_28px_-12px_rgba(14,8,5,0.65)] cursor-pointer text-left {{ $kelasKolom }}">
                        <img src="{{ $urlFotoGaleri }}"
                            alt="{{ $foto->keterangan ?: 'Galeri ' . $undangan->nama_panggilan_pria . ' & ' . $undangan->nama_panggilan_wanita }}"
                            loading="lazy" decoding="async"
                            class="w-full h-full object-cover object-[50%_20%] group-hover:scale-105 transition duration-700">
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#261912]/48 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-300">
                        </div>
                    </button>
                @endforeach
            </div>
        </div>
    </section>
@endif

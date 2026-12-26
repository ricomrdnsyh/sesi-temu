{{-- Mempelai: Panggung Putih Gading Hangat dengan Kubah Lengkungan dari Kanopi Hijau Pembuka & Wisteria Menggantung --}}
@php
    $warnaKubahAtasMempelai = $undangan->fiturAktif('ayat_pembuka') ? '#4A5E2F' : '#FBF9F5';
@endphp
<section data-layout-mempelai="klasik"
    class="relative -mt-px overflow-hidden bg-gradient-to-b from-[#FBF9F5] via-[#F7F3EA] to-[#F3EEE4] text-[#435529]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-55 classic-kertas-halus"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
        style="background: radial-gradient(ellipse 80% 42% at 50% 18%, rgba(235,214,225,0.22) 0%, rgba(223,204,164,0.12) 48%, transparent 78%);"></div>

    {{-- Kanopi Wisteria Menggantung Tepat di Balik Masker Kubah Sehingga Menjuntai Mengikuti Lengkung --}}
    <img src="{{ $asetClassic['wisteria'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-1 inset-x-0 w-full opacity-82 z-10">

    {{-- Masker Kubah Terbalik Menyambung Mulus dari Bagian Pembuka Hijau Tanpa Garis Subpixel --}}
    <div aria-hidden="true" class="pointer-events-none relative z-20 -mt-[2px] w-full leading-none bg-transparent">
        <div class="h-[3px] w-full" style="background-color: {{ $warnaKubahAtasMempelai }};"></div>
        <svg viewBox="0 0 460 60" preserveAspectRatio="none" class="block -mt-px w-full h-12 sm:h-14">
            <path d="M -2,-2 L 462,-2 L 462,54 Q 230,-6 -2,54 Z" fill="{{ $warnaKubahAtasMempelai }}" />
            <path d="M 0,54 Q 230,-6 460,54" fill="none" stroke="#C8B07E" stroke-width="1.5" opacity="0.82" />
            <path d="M 26,56 Q 230,6 434,56" fill="none" stroke="#B36D82" stroke-width="0.7" stroke-dasharray="3 4" opacity="0.48" />
        </svg>
    </div>

    <div class="relative z-20 max-w-md mx-auto px-4 sm:px-5 pt-7 pb-14 space-y-8">
        <div class="text-center space-y-2 px-2">
            <div data-gsap="turun">
                <img src="{{ $asetClassic['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-24 mx-auto opacity-92 drop-shadow-xs">
            </div>
            <p data-gsap="mekar" class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#9E596E]">The Couple</p>
            <h2 data-gsap="naik" class="classic-serif-halus text-[2.25rem] sm:text-[2.5rem] font-semibold text-[#3E4F26] leading-tight">
                {{ $undangan->teksKustom('judul_mempelai', 'Mempelai Berbahagia') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs text-[#657A46] max-w-xs mx-auto leading-relaxed">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan pernikahan putra-putri kami:') }}
            </p>
        </div>

        @php
            $daftarMempelaiClassic = [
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
                    'cermin' => false,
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
                    'cermin' => true,
                ],
            ];
        @endphp

        <div class="space-y-6">
            @foreach ($daftarMempelaiClassic as $m)
                {{-- Kartu Folio Konservatori Marmer & Hijau Zaitun (Unik Classic Floral) --}}
                <article
                    class="group relative rounded-[2rem] bg-gradient-to-b from-[#FFFDF9] via-[#FAF7F0] to-[#F3EEE2] border-[1.5px] border-[#C8B07E]/80 shadow-[0_26px_54px_-20px_rgba(74,94,46,0.32)] overflow-hidden kartu-3d">
                    {{-- Tekstur Kertas Damask Halus + Bingkai Filigree Emas Ganda di Dalam Kartu --}}
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-45 classic-kertas-halus"></div>
                    <div aria-hidden="true"
                        class="pointer-events-none absolute inset-2.5 z-20 rounded-[1.5rem] border border-[#C8B07E]/45">
                        <span class="absolute -top-[3px] left-1/2 -translate-x-1/2 h-1.5 w-1.5 rotate-45 bg-[#C8B07E]"></span>
                        <span class="absolute -bottom-[3px] left-1/2 -translate-x-1/2 h-1.5 w-1.5 rotate-45 bg-[#C8B07E]"></span>
                    </div>

                    {{-- Tajuk Editorial Folio Atas: Nomor Peran + Segel Inisial Zaitun --}}
                    <div class="relative z-20 flex items-center justify-between gap-3 px-6 pt-5 pb-3.5">
                        <div class="flex items-center gap-2">
                            <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#B36D82]"></span>
                            <span class="text-[9.5px] font-bold uppercase tracking-[0.28em] text-[#5B6F3E]">
                                {{ $m['nomor'] }} &middot; {{ $m['labelInggris'] }}
                            </span>
                        </div>
                        <span aria-hidden="true" class="h-px flex-1 bg-gradient-to-r from-[#C8B07E]/65 to-[#C8B07E]/25"></span>
                        <span
                            class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-gradient-to-br from-[#6B804C] to-[#4A5D2E] border border-[#EDE0C2] text-[11px] classic-serif-halus font-bold text-[#FBF9F5] shadow-xs">
                            {{ $m['inisial'] }}
                        </span>
                    </div>

                    {{-- Panggung Potret Taman Marmer & Kanopi Zaitun Terbingkai --}}
                    <div class="relative z-10 mx-4 rounded-[1.5rem] bg-gradient-to-b from-[#4E6231] via-[#607541] to-[#4A5D2E] border border-[#C8B07E]/75 pt-5 pb-7 px-4 overflow-hidden shadow-[inset_0_1px_0_rgba(255,253,249,0.28),0_16px_30px_-14px_rgba(68,86,45,0.45)]">
                        <img src="{{ $asetClassic['latarHeroPolos'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.18] mix-blend-luminosity scale-105">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-45 classic-pola-gelap"></div>
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                            style="background: radial-gradient(ellipse 72% 62% at 50% 48%, rgba(255,249,235,0.24) 0%, transparent 72%);">
                        </div>
                        <img src="{{ $asetClassic['wisteria'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute -top-1 inset-x-0 w-full opacity-35 {{ $m['cermin'] ? '-scale-x-100' : '' }}">
                        <img src="{{ $asetClassic['kupu'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute top-4 {{ $m['cermin'] ? 'left-3.5' : 'right-3.5 -scale-x-100' }} w-8 opacity-92 z-20 animasi-melayang">

                        {{-- Bingkai Lengkung Emas & Bunga Cat Air Classic Floral --}}
                        <div data-gsap="potret"
                            class="relative z-10 mx-auto w-[228px] sm:w-[244px] aspect-[780/960] flex items-center justify-center">
                            <div
                                class="absolute inset-x-[12.5%] top-[8.5%] bottom-[11.5%] rounded-t-[10rem] rounded-b-[1.35rem] overflow-hidden bg-[#EAE6DC] shadow-[0_18px_36px_-10px_rgba(46,59,28,0.52)]">
                                @if (!$tanpaFoto && $m['foto'])
                                    <img src="{{ $m['foto'] }}" alt="{{ $m['lengkap'] }}" loading="lazy"
                                        decoding="async"
                                        class="w-full h-full object-cover object-top scale-[1.02] group-hover:scale-[1.06] transition duration-700">
                                @else
                                    <div
                                        class="w-full h-full flex flex-col items-center justify-center gap-1 bg-gradient-to-b from-[#6D824E] via-[#586D3A] to-[#415328] text-[#FBF9F5]">
                                        <span class="text-[9px] uppercase tracking-[0.28em] text-[#EDE0C2]">{{ $m['labelInggris'] }}</span>
                                        <span class="font-serif text-6xl font-bold leading-none">{{ $m['inisial'] }}</span>
                                    </div>
                                @endif
                            </div>

                            <img src="{{ $asetClassic['bingkaiMempelai'] }}" alt="" aria-hidden="true"
                                loading="lazy" decoding="async"
                                class="pointer-events-none relative z-10 w-full h-full object-contain {{ $m['cermin'] ? '-scale-x-100' : '' }} drop-shadow-[0_12px_22px_rgba(46,59,28,0.34)]">
                        </div>
                    </div>

                    {{-- Lencana Peran Zaitun-Emas Melayang Menjembatani Panggung Foto & Biodata --}}
                    <div data-gsap="mekar" class="relative z-30 -mt-4 flex justify-center">
                        <span
                            class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#4E6231] via-[#627743] to-[#4E6231] border-2 border-[#FFFDF9] ring-1 ring-[#C8B07E]/80 px-5 py-1 text-[9.5px] font-bold uppercase tracking-[0.24em] text-[#FBF9F5] shadow-[0_10px_20px_-6px_rgba(68,86,45,0.48)]">
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#EDE0C2]"></span>
                            <span>{{ $m['peran'] }}</span>
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#EDE0C2]"></span>
                        </span>
                    </div>

                    {{-- Lembar Biodata Editorial Beraksen Bunga Sudut --}}
                    <div class="relative z-10 px-6 pt-4 pb-7 text-center space-y-3.5 overflow-hidden">
                        <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute -bottom-2 -left-2 w-16 -scale-y-100 opacity-38">
                        <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute -bottom-2 -right-2 w-16 -scale-x-100 -scale-y-100 opacity-38">

                        <div class="relative z-10 space-y-1">
                            <h3 data-gsap="{{ $m['cermin'] ? 'kanan' : 'kiri' }}"
                                class="font-kaligrafi text-[3.15rem] sm:text-[3.45rem] text-[#3F5127] leading-[0.98]">
                                {{ $m['panggilan'] }}
                            </h3>

                            <div class="flex items-center justify-center gap-2.5 py-0.5" aria-hidden="true">
                                <span class="h-px w-10 bg-gradient-to-r from-transparent to-[#C8B07E]"></span>
                                <span class="w-1.5 h-1.5 rotate-45 bg-[#B36D82]"></span>
                                <span class="h-px w-10 bg-gradient-to-l from-transparent to-[#C8B07E]"></span>
                            </div>

                            <p data-gsap="teks" data-gsap-delay="0.06"
                                class="classic-serif-halus text-[1.18rem] sm:text-[1.26rem] font-bold text-[#46582B]">
                                {{ $m['lengkap'] }}
                            </p>
                        </div>

                        @if ($m['ayah'] || $m['ibu'])
                            <div data-gsap="teks" data-gsap-delay="0.09"
                                class="relative z-10 mx-auto max-w-[288px] rounded-2xl bg-[#F2F6EC]/90 border border-[#C8B07E]/55 px-4 py-3 space-y-1 shadow-2xs">
                                <p class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#A85F75]">
                                    {{ $m['labelOrtu'] }}
                                </p>
                                <p class="text-xs font-semibold text-[#4E6231] leading-relaxed">
                                    {{ $m['ayah'] }} &amp; {{ $m['ibu'] }}
                                </p>
                            </div>
                        @endif

                        @if ($m['instagram'] !== '')
                            <div data-gsap="mekar" data-gsap-delay="0.10" class="relative z-10 pt-0.5">
                                <a href="https://instagram.com/{{ $m['instagram'] }}" target="_blank" rel="noopener"
                                    class="group/ig inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#5B6F3E] via-[#667B46] to-[#4E6231] border border-[#DFCCA4]/75 px-5 py-1.5 text-[11px] font-semibold text-[#FBF9F5] shadow-[0_8px_18px_-6px_rgba(68,86,45,0.45)] hover:brightness-106 transition active:scale-95">
                                    <svg class="w-3.5 h-3.5 text-[#F2E5C6] shrink-0" viewBox="0 0 24 24" fill="none"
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
                </article>

                @if ($loop->first)
                    <div class="flex items-center justify-center gap-4 py-1" aria-hidden="true">
                        <span data-gsap="garis" class="h-px w-16 bg-gradient-to-r from-transparent to-[#C8B07E]/80"></span>
                        <div data-gsap="mekar" class="relative flex h-12 w-12 items-center justify-center rounded-full bg-white border border-[#C8B07E]/65 shadow-sm ring-4 ring-[#F3EEE4]">
                            <span class="absolute inset-1 rounded-full border border-dashed border-[#C8B07E]/55"></span>
                            <span class="font-kaligrafi text-3xl text-[#B36D82] leading-none pt-0.5">&amp;</span>
                        </div>
                        <span data-gsap="garis" class="h-px w-16 bg-gradient-to-l from-transparent to-[#C8B07E]/80"></span>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    <div data-slideshow-classic data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
        class="relative h-76 sm:h-84 w-full overflow-hidden bg-[#5C713D]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Potret Taman {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                decoding="async" class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-[50%_22%]"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach

        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, rgba(243,238,228,0.72) 0%, rgba(243,238,228,0) 24%, rgba(92,113,61,0.44) 62%, #5C713D 100%);">
        </div>
    </div>
@endif

@if ($undangan->fiturAktif('hitung_mundur') && $isoTarget)
    {{-- Save The Date: Transisi Mulus Tanpa Sambungan dari Foto Slideshow ke Kanopi Hijau Botani --}}
    <section data-layout-countdown="klasik" x-data="{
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
        class="relative -mt-px bg-gradient-to-b from-[#5C713D] via-[#4F6332] to-[#44562A] shadow-[0_-2px_0_0_#5C713D] text-[#FBF9F5] {{ $fotoGaleriSlideshow->isNotEmpty() ? 'pt-3' : 'pt-12' }} text-center overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 76% 54% at 50% 42%, rgba(235,214,225,0.13) 0%, rgba(223,204,164,0.06) 44%, transparent 74%);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 classic-pola-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%);"></div>

        <div class="relative z-10 max-w-md mx-auto px-5 pb-10 space-y-5">
            <img src="{{ $asetClassic['mahkota'] }}" alt="" data-gsap="turun" loading="lazy"
                decoding="async" class="w-24 mx-auto opacity-92 drop-shadow-[0_6px_14px_rgba(55,70,33,0.45)] animasi-ayun-3d">

            <div data-gsap="naik" class="space-y-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#DFCCA4]/80"></span>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#DFCCA4]">
                        Menuju Hari Bahagia
                    </p>
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#DFCCA4]/80"></span>
                </div>
                <h2 class="font-kaligrafi text-[2.35rem] sm:text-[2.65rem] tracking-[0.02em] text-white drop-shadow-xs leading-tight">
                    {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}
                </h2>
            </div>

            {{-- 4 Plakat Lengkung Kaca Embun Botani --}}
            <div class="grid grid-cols-4 gap-2.5 sm:gap-3 pt-1">
                @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                    <div data-gsap="mekar" data-gsap-delay="{{ number_format($loop->index * 0.07, 2, '.', '') }}"
                        class="relative rounded-t-[1.75rem] rounded-b-[1.05rem] bg-white/[0.11] backdrop-blur-md border border-[#DFCCA4]/42 py-4 px-1 shadow-[0_14px_28px_-10px_rgba(55,70,33,0.45)] overflow-hidden">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-x-3 top-0 h-px bg-gradient-to-r from-transparent via-white/55 to-transparent"></span>
                        <div class="classic-serif-halus text-[2rem] sm:text-[2.25rem] font-semibold leading-none text-white tabular-nums drop-shadow-xs"
                            x-text="{{ $var }}"
                            x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                            00</div>
                        <div class="mt-1.5 text-[8.5px] uppercase tracking-[0.2em] font-semibold text-[#EFE0C1]">
                            {{ $label }}</div>
                    </div>
                @endforeach
            </div>

            <p data-gsap="teks" class="text-xs text-[#E8E2D4]/90 max-w-xs mx-auto leading-relaxed pt-1">
                {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Merupakan kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.') }}
            </p>

            @if ($googleCalUrl)
                <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-1">
                    <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                        class="classic-tombol-ivory classic-tombol-kilau relative overflow-hidden inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs sm:text-sm font-semibold transition active:scale-95">
                        <svg class="w-4 h-4 text-[#B36D82]" viewBox="0 0 24 24" fill="none"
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

        {{-- Lengkungan Halus Membuka Seksi Rangkaian Acara (#FBF9F5) Tanpa Garis Subpixel --}}
        <div aria-hidden="true" class="relative z-10 w-full leading-none -mb-px">
            <svg viewBox="0 0 460 38" preserveAspectRatio="none" class="block w-full h-7 sm:h-9">
                <path d="M 0,40 L 0,32 Q 230,-6 460,32 L 460,40 Z" fill="#FBF9F5" />
                <path d="M 0,32 Q 230,-6 460,32" fill="none" stroke="#DFCCA4" stroke-width="1.2" opacity="0.55" />
            </svg>
        </div>
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    {{-- Rangkaian Acara: Kartu Paviliun Lengkung Botani (Sage & Dusty Rose Canopy + Medali Tanggal Mengapung) --}}
    <section data-layout-acara="klasik" data-acara-paviliun-classic
        class="relative -mt-px bg-gradient-to-b from-[#FBF9F5] via-[#F6F4EE] to-[#EFF3EE] px-4 sm:px-5 pt-10 pb-14 text-[#435529] overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 classic-kertas-halus"></div>

        <div class="relative z-10 max-w-md mx-auto space-y-8">
            <div class="text-center space-y-2">
                <img src="{{ $asetClassic['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun" class="w-36 mx-auto pb-0.5">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C8B07E]"></span>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.34em] text-[#B36D82]">
                        Waktu &amp; Tempat
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C8B07E]"></span>
                </div>
                <h2 data-gsap="naik" class="font-kaligrafi text-[2.4rem] sm:text-[2.65rem] tracking-[0.02em] text-[#435529] leading-tight">
                    {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}
                </h2>
            </div>

            <div class="space-y-7">
                @foreach ($undangan->daftarAcara as $acara)
                    @php
                        $adalahGenap = $loop->even;
                        $nomorAcara = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                        $hariAcara = $acara->tanggal_acara->locale('id')->translatedFormat('l');
                        $tanggalAngka = $acara->tanggal_acara->format('d');
                        $bulanPendek = $acara->tanggal_acara->locale('id')->translatedFormat('M Y');
                        $rentangWaktu = \Illuminate\Support\Str::substr($acara->waktu_mulai, 0, 5) . ' – ' . ($acara->waktu_selesai ? \Illuminate\Support\Str::substr($acara->waktu_selesai, 0, 5) : 'Selesai');
                    @endphp

                    <article data-gsap="kartu"
                        class="relative rounded-[1.95rem] bg-[#FFFDF9] border border-[#C8B07E]/72 shadow-[0_24px_50px_-20px_rgba(68,86,42,0.32)] overflow-hidden kartu-3d">
                        {{-- Tekstur Kertas Damask & Bingkai Garis Emas Tipis di Dalam Kartu --}}
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-45 classic-kertas-halus"></div>
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-2 rounded-[1.48rem] border border-[#C8B07E]/42 z-10">
                        </div>

                        {{-- Tajuk Paviliun Zaitun Berbingkai di Dalam Margin Kartu (Inset Conservatory Header) --}}
                        <div class="relative m-2.5 mb-0 rounded-t-[1.35rem] rounded-b-[1.15rem] px-5 pt-6 pb-11 text-center text-[#FBF9F5] overflow-hidden bg-gradient-to-b from-[#667B46] via-[#566A38] to-[#435529] shadow-[inset_0_1px_0_rgba(255,250,240,0.28)]">
                            {{-- Siluet Halus Kaca Paviliun + Pola Filigree + Kanopi Wisteria --}}
                            <img src="{{ $asetClassic['latarHeroPolos'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.18] mix-blend-luminosity scale-105">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-55 classic-pola-gelap"></div>
                            <img src="{{ $asetClassic['wisteria'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute -top-2 -left-2 w-24 opacity-58 drop-shadow-xs">
                            <img src="{{ $asetClassic['wisteria'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute -top-2 -right-2 w-24 -scale-x-100 opacity-58 drop-shadow-xs">
                            <div aria-hidden="true"
                                class="pointer-events-none absolute inset-2 rounded-[1rem] border border-[#EDE0C2]/32">
                            </div>
                            <img src="{{ $asetClassic['kupu'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute top-5 {{ $adalahGenap ? 'left-5' : 'right-5 -scale-x-100' }} w-7 opacity-88 animasi-melayang">

                            <div class="relative z-10 space-y-1">
                                <img src="{{ $asetClassic['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                                    decoding="async"
                                    class="w-20 mx-auto opacity-92 drop-shadow-[0_4px_10px_rgba(38,50,22,0.45)]">
                                <div class="flex items-center justify-center gap-2">
                                    <span aria-hidden="true" class="h-px w-6 bg-gradient-to-r from-transparent to-[#EDE0C2]/80"></span>
                                    <span class="text-[9px] font-bold uppercase tracking-[0.32em] text-[#F2E5C6]">
                                        Acara {{ $nomorAcara }}
                                    </span>
                                    <span aria-hidden="true" class="h-px w-6 bg-gradient-to-l from-transparent to-[#EDE0C2]/80"></span>
                                </div>

                                <h3 data-gsap="naik"
                                    class="font-kaligrafi text-[2.65rem] sm:text-[2.95rem] leading-[1.06] text-white drop-shadow-[0_4px_14px_rgba(34,46,18,0.5)] pt-0.5">
                                    {{ $acara->nama_acara }}
                                </h3>
                            </div>
                        </div>

                        {{-- Plakat Kalender Botani 3-Kolom (Hari | Medali Tanggal Zaitun | Bulan Tahun) + Pita Jam --}}
                        <div data-gsap="mekar" class="relative z-20 -mt-7 px-5">
                            <div class="relative rounded-2xl bg-[#FFFDF9] border border-[#C8B07E]/75 px-4 py-3 shadow-[0_14px_28px_-12px_rgba(68,86,42,0.3)] ring-4 ring-[#FFFDF9]/90">
                                <span aria-hidden="true" class="absolute top-1.5 left-1.5 h-1.5 w-1.5 rotate-45 bg-[#C8B07E]/80"></span>
                                <span aria-hidden="true" class="absolute top-1.5 right-1.5 h-1.5 w-1.5 rotate-45 bg-[#C8B07E]/80"></span>
                                <span aria-hidden="true" class="absolute bottom-1.5 left-1.5 h-1.5 w-1.5 rotate-45 bg-[#B36D82]/70"></span>
                                <span aria-hidden="true" class="absolute bottom-1.5 right-1.5 h-1.5 w-1.5 rotate-45 bg-[#B36D82]/70"></span>

                                <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-3">
                                    <div class="border-y border-[#C8B07E]/55 py-1.5 text-center">
                                        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-[#A85F75] whitespace-nowrap">
                                            {{ $hariAcara }}
                                        </p>
                                    </div>

                                    <div class="flex h-13 w-13 items-center justify-center rounded-2xl bg-gradient-to-b from-[#667B46] via-[#576B39] to-[#435529] border border-[#DFCCA4] shadow-[0_8px_18px_-6px_rgba(68,86,42,0.55)] ring-2 ring-[#F2F6EC]">
                                        <span class="classic-serif-halus text-[1.95rem] font-bold leading-none tabular-nums text-white drop-shadow-xs">
                                            {{ $tanggalAngka }}
                                        </span>
                                    </div>

                                    <div class="border-y border-[#C8B07E]/55 py-1.5 text-center">
                                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#4E6231] whitespace-nowrap">
                                            {{ $bulanPendek }}
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-2.5 flex justify-center">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#F2F6EC] border border-[#C8B07E]/55 px-4 py-1 text-[11px] font-semibold text-[#4E6231] whitespace-nowrap">
                                        <svg class="w-3.5 h-3.5 text-[#6D824E] shrink-0" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="10" />
                                            <polyline points="12 6 12 12 16 14" />
                                        </svg>
                                        <span class="tabular-nums">{{ $rentangWaktu }} {{ $acara->zona_waktu }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Lokasi & Tombol Google Maps di Atas Kertas Damask --}}
                        <div class="relative px-6 pt-5 pb-7 text-center space-y-4 overflow-hidden">
                            <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute -bottom-1.5 -left-1.5 w-18 -scale-y-100 opacity-58">
                            <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute -bottom-1.5 -right-1.5 w-18 -scale-x-100 -scale-y-100 opacity-58">

                            <div class="relative z-10 space-y-1.5">
                                <div class="flex justify-center">
                                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#F2F6EC] border border-[#C8B07E]/60 text-[#5B6F3E] shadow-2xs">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                        </svg>
                                    </span>
                                </div>
                                <p data-gsap="naik" class="classic-serif-halus text-[1.35rem] font-bold text-[#435529] leading-snug">
                                    {{ $acara->nama_tempat }}
                                </p>
                                <p data-gsap="teks" data-gsap-delay="0.06"
                                    class="text-xs text-[#6B7F4E] leading-relaxed max-w-[270px] mx-auto">
                                    {{ $acara->alamat_lengkap }}
                                </p>
                            </div>

                            @if ($acara->link_maps)
                                <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-0.5">
                                    <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                        class="classic-tombol-botani classic-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-7 py-2.5 text-xs font-bold uppercase tracking-wider transition active:scale-95">
                                        <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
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
            <div data-section-dress-code="klasik" data-gsap="kartu"
                class="relative max-w-md mx-auto rounded-[1.75rem] border-[2px] border-[#C8B07E]/75 bg-[#FBF9F5] px-6 py-9 text-center text-[#435529] shadow-xl space-y-4 overflow-hidden kartu-3d">
                <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -left-1 w-18 opacity-55">
                <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -right-1 w-18 -scale-x-100 opacity-55">

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.25rem] sm:text-[2.45rem] text-[#435529] leading-tight">
                    Dress Code</h2>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 text-xs sm:text-sm text-[#627646] leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="relative z-10 flex items-center justify-center gap-3.5 pt-2">
                        @foreach ($dressCodeWarna as $hex)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                title="{{ $hex }}"
                                class="h-11 w-11 rounded-full ring-2 ring-white shadow-[0_6px_14px_rgba(74,94,46,0.2)] border border-[#C8B07E]/50"
                                style="background-color: {{ $hex }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="relative max-w-md mx-auto overflow-hidden rounded-[1.75rem] border-[2px] border-[#C8B07E]/75 bg-[#FBF9F5] px-6 py-9 text-center text-[#435529] shadow-xl space-y-3 kartu-3d">
                <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -left-1 w-16 opacity-45">
                <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -right-1 w-16 -scale-x-100 opacity-45">

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.25rem] sm:text-[2.45rem] text-[#435529] leading-tight">
                    Live Streaming</h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="relative z-10 text-xs sm:text-sm text-[#627646] leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-2">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="classic-tombol-botani inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-semibold transition active:scale-95">
                        <svg class="w-4 h-4 text-[#EDE0C2] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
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
    @endphp
    {{-- Cerita Cinta: Editorial Botanical Lookbook Spread --}}
    <section data-layout-cerita="klasik" data-cerita-herbarium-classic
        class="relative bg-gradient-to-b from-[#FBF9F5] via-[#F7F3F7] to-[#F2F5F0] py-16 px-4 sm:px-5 text-[#435529] overflow-hidden border-t border-[#C8B07E]/30">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-75 classic-kertas-halus"></div>
        <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -left-2 w-24 opacity-45">
        <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -right-2 w-24 -scale-x-100 opacity-45">
        <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-1 -left-2 w-24 -scale-y-100 opacity-35">
        <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-1 -right-2 w-24 -scale-x-100 -scale-y-100 opacity-35">
        <img src="{{ $asetClassic['kupu'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-14 right-5 w-9 opacity-80 animasi-melayang">

        <div class="relative z-10 max-w-[404px] mx-auto space-y-10">
            {{-- Tajuk Editorial Botani --}}
            <div data-scroll-scrub class="text-center space-y-1.5">
                <img src="{{ $asetClassic['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun" class="w-36 mx-auto pb-0.5">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C8B07E]"></span>
                    <p class="scroll-scrub-kiri text-[10px] font-bold uppercase tracking-[0.34em] text-[#B36D82]">
                        Kisah Kami
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C8B07E]"></span>
                </div>
                <h2 class="scroll-scrub-kanan font-kaligrafi text-[2.85rem] sm:text-[3.1rem] leading-tight text-[#435529]">
                    {{ $undangan->teksKustom('judul_cerita', 'Cerita Cinta') }}
                </h2>
                <p data-gsap="teks" data-gsap-delay="0.06" class="text-xs text-[#6F8450] max-w-xs mx-auto leading-relaxed">
                    Lembaran perjalanan singkat yang merangkai pertemuan kami hingga melangkah ke pelaminan.
                </p>
            </div>

            {{-- Alur Scroll Berjalan Interaktif Mengelilingi Lookbook Spread --}}
            <div data-alur-cerita class="relative pt-2 pb-4">
                <svg data-alur-svg aria-hidden="true" preserveAspectRatio="none"
                    class="pointer-events-none absolute inset-0 w-full h-full z-0 overflow-visible">
                    <defs>
                        <linearGradient id="alurClassicFloral" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#DFCCA4" />
                            <stop offset="35%" stop-color="#5F7440" />
                            <stop offset="70%" stop-color="#B36D82" />
                            <stop offset="100%" stop-color="#DFCCA4" />
                        </linearGradient>
                    </defs>
                    <path data-alur-jejak fill="none" stroke="#C8B07E" stroke-opacity="0.42" stroke-width="2"
                        stroke-dasharray="5 7" stroke-linecap="round" />
                    <path data-alur-pendar fill="none" stroke="#E6BBC9" stroke-opacity="0.48" stroke-width="7"
                        stroke-linecap="round" />
                    <path data-alur-garis fill="none" stroke="url(#alurClassicFloral)" stroke-width="2.75"
                        stroke-linecap="round" />
                </svg>

                {{-- Penanda Cahaya Berlian Mengikuti Guliran Layar --}}
                <div data-alur-penanda aria-hidden="true"
                    class="pointer-events-none absolute top-0 left-0 z-30 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300">
                    <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#E6BBC9]/78"></span>
                    <span
                        class="relative h-3 w-3 rotate-45 rounded-[2px] bg-[#FBF9F5] border-2 border-[#B36D82] shadow-[0_0_16px_rgba(179,109,130,0.85)]"></span>
                </div>

                {{-- Titik Awal Alur --}}
                <div class="relative z-10 flex justify-center mb-9">
                    <span data-alur-mulai aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#495C2D] border-2 border-[#DFCCA4] shadow-[0_0_0_5px_rgba(200,176,126,0.24)]">
                        <span class="h-1.5 w-1.5 rotate-45 bg-[#E6BBC9]"></span>
                    </span>
                </div>

                <div class="relative z-10 space-y-11">
                    @foreach ($ceritaList as $idx => $cerita)
                        @php
                            $urlFotoBab = !$tanpaFoto && !empty($cerita['foto'])
                                ? \App\Support\MediaPublik::url((string) $cerita['foto'])
                                : null;
                            $keteranganModal = trim(($cerita['judul'] ?? 'Cerita Cinta') . (!empty($cerita['tanggal']) ? ' — ' . $cerita['tanggal'] : ''));
                            $nomorDuaDigit = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                            $angkaRomawi = $romawiBab[$idx] ?? (string) ($idx + 1);
                            $ganjil = $idx % 2 === 0;
                        @endphp

                        <div data-alur-bab class="relative {{ $ganjil ? 'pl-11 sm:pl-12' : 'pr-11 sm:pr-12' }}">
                            {{-- Simpul Nomor Bab pada Rel Berkelok --}}
                            <div data-alur-titik aria-hidden="true"
                                class="alur-titik absolute top-11 {{ $ganjil ? 'left-0' : 'right-0' }} z-20 flex h-8 w-8 items-center justify-center rounded-full bg-white border-2 border-[#C8B07E]/85 text-[10.5px] font-serif font-bold text-[#495C2D] shadow-md">
                                {{ $nomorDuaDigit }}
                            </div>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-[59px] {{ $ganjil ? 'left-8 bg-gradient-to-r' : 'right-8 bg-gradient-to-l' }} z-10 h-[1.5px] w-3 sm:w-4 from-[#C8B07E]/85 to-[#C8B07E]/25"></span>

                            <article data-alur-kartu class="alur-kartu relative z-10 transition duration-500">
                                @if ($urlFotoBab)
                                    {{-- Foto Lookbook Bergeser Kiri/Kanan --}}
                                    <div data-gsap="potret" class="relative {{ $ganjil ? 'mr-3.5' : 'ml-3.5' }}">
                                        <button type="button"
                                            @click="bukaGaleri(@js($urlFotoBab), @js($keteranganModal))"
                                            aria-label="Lihat foto {{ $cerita['judul'] ?? 'Cerita Cinta' }}"
                                            class="group relative block w-full overflow-hidden rounded-[1.45rem] border-2 border-white bg-[#435529] shadow-[0_22px_46px_-18px_rgba(74,94,46,0.38)] cursor-pointer text-left">
                                            <img src="{{ $urlFotoBab }}" alt="{{ $cerita['judul'] ?? 'Cerita Cinta' }}"
                                                loading="lazy" decoding="async"
                                                class="w-full aspect-[16/10] object-cover object-center group-hover:scale-[1.04] transition duration-700">
                                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                                style="background: linear-gradient(180deg, rgba(66,84,41,0.20) 0%, rgba(66,84,41,0) 42%, rgba(66,84,41,0.42) 100%);">
                                            </div>
                                            <span aria-hidden="true"
                                                class="pointer-events-none absolute inset-2 rounded-[1.02rem] border border-white/40"></span>

                                            <span
                                                class="absolute top-3 {{ $ganjil ? 'left-3' : 'right-3' }} inline-flex items-center gap-1.5 rounded-full bg-[#3F5026]/75 backdrop-blur-md border border-[#EDE0C2]/65 px-3 py-1 text-[9px] font-bold uppercase tracking-[0.22em] text-[#FBF9F5]">
                                                <span class="h-1.5 w-1.5 rotate-45 bg-[#E6C0CC]"></span>
                                                <span>Chapter {{ $nomorDuaDigit }}</span>
                                            </span>
                                        </button>
                                    </div>
                                @endif

                                {{-- Plakat Cerita Editorial Tumpang-Tindih (Eucalyptus-Sage pada Ganjil, Porselen Gading pada Genap) --}}
                                <div data-gsap="{{ $ganjil ? 'kanan' : 'kiri' }}" data-gsap-delay="0.08"
                                    class="relative z-20 {{ $urlFotoBab ? '-mt-9' : '' }} {{ $ganjil ? 'ml-3.5' : 'mr-3.5' }}">
                                    <div
                                        class="relative rounded-[1.45rem] p-5 overflow-hidden kartu-3d {{ $ganjil
                                            ? 'bg-gradient-to-br from-[#5F7440] via-[#506433] to-[#415328] text-[#FBF9F5] border border-[#DFCCA4]/60 shadow-[0_24px_50px_-18px_rgba(70,89,44,0.44)]'
                                            : 'bg-gradient-to-br from-white via-[#FBF9F5] to-[#FAF1F5] text-[#435529] border-[1.5px] border-[#C8B07E]/65 shadow-[0_22px_46px_-18px_rgba(79,99,50,0.18)]' }}">
                                        <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                            decoding="async"
                                            class="pointer-events-none absolute bottom-1 {{ $ganjil ? 'right-1 -scale-x-100 -scale-y-100 opacity-22' : 'left-1 -scale-y-100 opacity-32' }} w-14">

                                        <span aria-hidden="true"
                                            class="pointer-events-none select-none absolute -top-2 right-4 classic-serif-halus text-6xl font-bold leading-none {{ $ganjil ? 'text-white/[0.08]' : 'text-[#C8B07E]/22' }}">
                                            {{ $angkaRomawi }}
                                        </span>

                                        <div class="relative z-10 text-left space-y-1.5">
                                            @if (!empty($cerita['tanggal']))
                                                <div class="inline-flex items-center gap-2">
                                                    <span aria-hidden="true"
                                                        class="h-px w-5 {{ $ganjil ? 'bg-[#EDE0C2]' : 'bg-[#B36D82]' }}"></span>
                                                    <p
                                                        class="text-[9.5px] font-bold uppercase tracking-[0.24em] {{ $ganjil ? 'text-[#EDE0C2]' : 'text-[#B36D82]' }}">
                                                        {{ $cerita['tanggal'] }}
                                                    </p>
                                                </div>
                                            @endif

                                            <h3
                                                class="classic-serif-halus text-[1.38rem] sm:text-[1.46rem] font-bold leading-snug {{ $ganjil ? 'text-white' : 'text-[#435529]' }}">
                                                {{ $cerita['judul'] ?? '' }}
                                            </h3>

                                            <p
                                                class="text-xs sm:text-[13px] leading-[1.76] {{ $ganjil ? 'text-[#EFF4EE]/92' : 'text-[#627646]' }}">
                                                {{ $cerita['cerita'] ?? '' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                {{-- Simpul Akhir Alur Menuju Hari Bahagia --}}
                <div class="relative z-10 mt-10 flex flex-col items-center gap-2">
                    <div data-alur-akhir aria-hidden="true"
                        class="alur-akhir flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-b from-[#647945] to-[#415328] border-2 border-[#DFCCA4] text-[#FBF9F5] shadow-md">
                        <svg class="w-4 h-4 text-[#E6BBC9]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.28em] text-[#5A6F3C]">
                        Menuju Hari Bahagia
                    </p>
                </div>
            </div>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    {{-- Galeri Momen: Latar Hijau Konservatori Gelap Kontras dengan Bingkai Foto Tipis --}}
    <section data-layout-galeri="klasik" data-galeri-kolase-classic
        class="relative bg-gradient-to-b from-[#46582B] via-[#526535] to-[#415328] py-16 px-4 sm:px-5 text-[#FBF9F5] overflow-hidden border-y border-[#C8B07E]/30">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 75% 48% at 50% 0%, rgba(237,224,194,0.12) 0%, transparent 65%), radial-gradient(ellipse 65% 45% at 50% 100%, rgba(214,173,190,0.09) 0%, transparent 68%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 classic-pola-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%);"></div>
        <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -left-2 w-24 opacity-25">
        <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -right-2 w-24 -scale-x-100 opacity-25">
        <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-1 -left-2 w-24 -scale-y-100 opacity-20">
        <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-1 -right-2 w-24 -scale-x-100 -scale-y-100 opacity-20">

        <div data-scroll-scrub class="relative z-10 text-center mb-7 overflow-hidden space-y-2">
            <img src="{{ $asetClassic['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                decoding="async" data-gsap="turun" class="w-32 mx-auto pb-0.5 drop-shadow-[0_4px_12px_rgba(54,69,33,0.35)]">
            <div data-gsap="kiri">
                <h2 class="scroll-scrub-kiri font-kaligrafi text-[2.45rem] sm:text-[2.7rem] tracking-[0.02em] text-[#FBF9F5] leading-tight">
                    {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}
                </h2>
            </div>
            <div data-gsap="kanan" data-gsap-delay="0.06">
                <div class="scroll-scrub-kanan flex items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#EDE0C2]">
                    <span class="h-px w-10 bg-[#EDE0C2]/55"></span>
                    <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                    <span class="h-px w-10 bg-[#EDE0C2]/55"></span>
                </div>
            </div>
        </div>

        <div class="relative z-10 max-w-md mx-auto grid grid-cols-2 items-stretch gap-2.5 sm:gap-3">
            @foreach ($undangan->daftarGaleri as $galeri)
                @php
                    $slotGaleri = $loop->index % 10;
                    $terakhirGaleri = $loop->last;
                    $kelasTile = match ($slotGaleri) {
                        0, 5 => 'col-span-2 aspect-[16/10] rounded-xl',
                        1, 6 => $terakhirGaleri ? 'col-span-2 aspect-[16/10] rounded-xl' : 'col-span-1 aspect-[3/4] rounded-xl',
                        2, 7 => 'col-span-1 aspect-[3/4] rounded-xl',
                        3 => $terakhirGaleri ? 'col-span-2 aspect-[16/10] rounded-xl' : 'col-span-1 aspect-[4/5] rounded-xl',
                        4 => 'col-span-1 aspect-[4/5] rounded-xl',
                        8 => $terakhirGaleri ? 'col-span-2 aspect-[16/10] rounded-xl' : 'col-span-1 aspect-[3/4] rounded-xl',
                        default => 'col-span-1 aspect-[3/4] rounded-xl',
                    };
                @endphp
                <button type="button" @click="bukaGaleri(@js($galeri->urlFoto()), @js($galeri->keterangan))"
                    data-gsap="potret" data-gsap-delay="{{ number_format(($loop->index % 2) * 0.07, 2, '.', '') }}"
                    class="group relative block w-full overflow-hidden bg-[#384822] border border-[#EDE0C2]/30 shadow-[0_16px_32px_-16px_rgba(50,64,30,0.58)] cursor-pointer kartu-3d {{ $kelasTile }}">
                    <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri' }}" loading="lazy"
                        decoding="async"
                        class="block w-full h-full object-cover object-[50%_20%] group-hover:scale-105 transition duration-700">
                    @if ($galeri->keterangan)
                        <span
                            class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#35451F]/85 via-[#35451F]/30 to-transparent px-3 py-2 text-left text-[10.5px] font-medium text-[#FBF9F5] opacity-0 group-hover:opacity-100 transition duration-300">
                            {{ $galeri->keterangan }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>

        <div data-gsap="garis"
            class="relative z-10 mt-7 flex flex-col items-center justify-center gap-2.5 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#EDE0C2]/88">
            <div class="flex items-center justify-center gap-3">
                <span class="h-px w-10 bg-[#EDE0C2]/45"></span>
                <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                <span class="h-px w-10 bg-[#EDE0C2]/45"></span>
            </div>
            <img src="{{ $asetClassic['garland'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="w-36 opacity-85">
        </div>
    </section>
@endif

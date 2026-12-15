{{-- Mempelai: Conservatory Eucalyptus-Sage Chapter dengan Wisteria Mengikuti Lengkung Kubah & Kartu Lengkung Botani --}}
<section data-layout-mempelai="klasik"
    class="relative -mt-px overflow-hidden bg-gradient-to-b from-[#E3ECE2] via-[#EBF1EA] to-[#DFE8DE] text-[#28392D]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-75 classic-kertas-halus"></div>

    {{-- Kanopi Wisteria Menggantung Tepat di Balik Masker Kubah Sehingga Menjuntai Mengikuti Lengkung --}}
    <img src="{{ $asetClassic['wisteria'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-1 inset-x-0 w-full opacity-72 z-10">

    {{-- Masker Kubah Terbalik (#FBF9F5) yang Memotong Rapi Tepi Atas Wisteria Mengikuti Garis Lengkungan --}}
    <div aria-hidden="true" class="pointer-events-none relative z-20 w-full leading-none">
        <svg viewBox="0 0 460 60" preserveAspectRatio="none" class="block w-full h-12 sm:h-14">
            <path d="M 0,0 L 460,0 L 460,54 Q 230,-6 0,54 Z" fill="#FBF9F5" />
            <path d="M 0,54 Q 230,-6 460,54" fill="none" stroke="#C8B07E" stroke-width="1.4" opacity="0.72" />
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
            <h2 data-gsap="naik" class="classic-serif-halus text-[2.25rem] sm:text-[2.5rem] font-semibold text-[#243529] leading-tight">
                {{ $undangan->teksKustom('judul_mempelai', 'Mempelai Berbahagia') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs text-[#445A4A] max-w-xs mx-auto leading-relaxed">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan pernikahan putra-putri kami:') }}
            </p>
        </div>

        @php
            $daftarMempelaiClassic = [
                [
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
                    'stageAtas' => 'bg-gradient-to-b from-[#334739] via-[#425A49] to-[#55705D]',
                    'haloRgba' => 'rgba(255, 249, 238, 0.24)',
                    'pillKelas' => 'bg-gradient-to-r from-[#3A5040] via-[#4C6653] to-[#3A5040] text-[#FBF9F5] border-[#EDE0C2]/80',
                    'dotKelas' => 'bg-[#EDE0C2]',
                    'ortuBg' => 'bg-[#F5F8F4] border-[#C8B07E]/30',
                    'gradasiInisial' => 'from-[#526C58] via-[#415847] to-[#2E4133]',
                ],
                [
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
                    'stageAtas' => 'bg-gradient-to-b from-[#EEDAE5] via-[#F6E9F0] to-[#FDF7FA]',
                    'haloRgba' => 'rgba(255, 255, 255, 0.76)',
                    'pillKelas' => 'bg-gradient-to-r from-[#8E4C62] via-[#AF687E] to-[#8E4C62] text-[#FBF9F5] border-[#F6DCE5]/85',
                    'dotKelas' => 'bg-[#F6DCE5]',
                    'ortuBg' => 'bg-[#FCF6F9] border-[#DFC6D1]/45',
                    'gradasiInisial' => 'from-[#9A5E73] via-[#7F4A5D] to-[#623647]',
                ],
            ];
        @endphp

        <div class="space-y-6">
            @foreach ($daftarMempelaiClassic as $m)
                <article
                    class="group relative rounded-t-[10.5rem] rounded-b-[2rem] bg-white border border-[#C8B07E]/58 shadow-[0_26px_54px_-20px_rgba(36,53,41,0.28)] overflow-hidden kartu-3d">
                    {{-- Panggung Lengkung Konservatori Atas Berwarna Pastel Lembut --}}
                    <div class="relative {{ $m['stageAtas'] }} pt-8 pb-7 px-5 overflow-hidden">
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-x-3 top-3 bottom-0 rounded-t-[9.6rem] border-t border-x border-[#C8B07E]/42">
                        </div>
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                            style="background: radial-gradient(ellipse 68% 62% at 50% 48%, {{ $m['haloRgba'] }} 0%, transparent 72%);">
                        </div>
                        <img src="{{ $asetClassic['wisteria'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute -top-1 inset-x-0 w-full opacity-35 {{ $m['cermin'] ? '-scale-x-100' : '' }}">
                        <img src="{{ $asetClassic['kupu'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute top-14 {{ $m['cermin'] ? 'left-5' : 'right-5 -scale-x-100' }} w-8 opacity-90 z-20 animasi-melayang">

                        {{-- Potret Bingkai Lengkung Bunga Klasik --}}
                        <div data-gsap="potret"
                            class="relative z-10 mx-auto w-[244px] sm:w-[262px] aspect-[780/960] flex items-center justify-center">
                            <div
                                class="absolute inset-x-[12.5%] top-[8.5%] bottom-[11.5%] rounded-t-[10rem] rounded-b-[1.35rem] overflow-hidden bg-[#EAE6DC] shadow-[0_16px_32px_-8px_rgba(36,53,41,0.26)]">
                                @if (!$tanpaFoto && $m['foto'])
                                    <img src="{{ $m['foto'] }}" alt="{{ $m['lengkap'] }}" loading="lazy"
                                        decoding="async"
                                        class="w-full h-full object-cover object-top scale-[1.03] group-hover:scale-[1.07] transition duration-700">
                                @else
                                    <div
                                        class="w-full h-full flex flex-col items-center justify-center gap-1 bg-gradient-to-b {{ $m['gradasiInisial'] }} text-[#FBF9F5]">
                                        <span class="text-[9px] uppercase tracking-[0.28em] text-[#EDE0C2]">{{ $m['labelInggris'] }}</span>
                                        <span class="font-serif text-6xl font-bold leading-none">{{ $m['inisial'] }}</span>
                                    </div>
                                @endif
                            </div>

                            <img src="{{ $asetClassic['bingkaiMempelai'] }}" alt="" aria-hidden="true"
                                loading="lazy" decoding="async"
                                class="pointer-events-none relative z-10 w-full h-full object-contain {{ $m['cermin'] ? '-scale-x-100' : '' }} drop-shadow-[0_12px_22px_rgba(36,53,41,0.16)]">
                        </div>

                        {{-- Lengkungan Halus Pemisah Panggung Potret ke Lembar Biodata Putih --}}
                        <svg aria-hidden="true" viewBox="0 0 420 26" preserveAspectRatio="none"
                            class="pointer-events-none absolute -bottom-px inset-x-0 w-full h-5 sm:h-6 z-20">
                            <path d="M 0,26 L 0,20 Q 210,-4 420,20 L 420,26 Z" fill="#FFFFFF" />
                            <path d="M 0,20 Q 210,-4 420,20" fill="none" stroke="#C8B07E" stroke-width="1.2" opacity="0.55" />
                        </svg>
                    </div>

                    {{-- Lencana Peran Mengapung di Pertemuan Lengkungan --}}
                    <div data-gsap="mekar" class="relative z-30 -mt-3.5 flex justify-center">
                        <span
                            class="inline-flex items-center gap-2 rounded-full border px-4 py-1 text-[9.5px] font-bold uppercase tracking-[0.24em] shadow-[0_8px_18px_-6px_rgba(36,53,41,0.36)] {{ $m['pillKelas'] }}">
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 {{ $m['dotKelas'] }}"></span>
                            <span>{{ $m['peran'] }}</span>
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 {{ $m['dotKelas'] }}"></span>
                        </span>
                    </div>

                    {{-- Lembar Biodata Porselen Putih dengan Aksen Sudut Halus --}}
                    <div class="relative z-10 bg-white px-6 pt-4 pb-7 text-center space-y-3 overflow-hidden">
                        <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute -bottom-2 -left-2 w-14 -scale-y-100 opacity-32">
                        <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute -bottom-2 -right-2 w-14 -scale-x-100 -scale-y-100 opacity-32">

                        <div class="relative z-10 space-y-1">
                            <h3 data-gsap="{{ $m['cermin'] ? 'kanan' : 'kiri' }}"
                                class="font-kaligrafi text-[3.2rem] sm:text-[3.5rem] text-[#28392D] leading-[0.98]">
                                {{ $m['panggilan'] }}
                            </h3>

                            <div class="flex items-center justify-center gap-2.5 py-0.5" aria-hidden="true">
                                <span class="h-px w-10 bg-gradient-to-r from-transparent to-[#C8B07E]/70"></span>
                                <span class="w-1.5 h-1.5 rounded-full bg-[#B36D82]"></span>
                                <span class="h-px w-10 bg-gradient-to-l from-transparent to-[#C8B07E]/70"></span>
                            </div>

                            <p data-gsap="teks" data-gsap-delay="0.06"
                                class="classic-serif-halus text-[1.18rem] sm:text-[1.26rem] font-bold text-[#28392D]">
                                {{ $m['lengkap'] }}
                            </p>
                        </div>

                        @if ($m['ayah'] || $m['ibu'])
                            <div data-gsap="teks" data-gsap-delay="0.09"
                                class="relative z-10 mx-auto max-w-[280px] rounded-2xl border px-4 py-2.5 space-y-0.5 {{ $m['ortuBg'] }}">
                                <p class="text-[9px] font-bold uppercase tracking-[0.24em] text-[#A85F75]">
                                    {{ $m['labelOrtu'] }}
                                </p>
                                <p class="text-xs font-medium text-[#3F5445] leading-relaxed">
                                    {{ $m['ayah'] }} &amp; {{ $m['ibu'] }}
                                </p>
                            </div>
                        @endif

                        @if ($m['instagram'] !== '')
                            <div data-gsap="mekar" data-gsap-delay="0.10" class="relative z-10 pt-1">
                                <a href="https://instagram.com/{{ $m['instagram'] }}" target="_blank" rel="noopener"
                                    class="group/ig inline-flex items-center gap-1.5 rounded-full bg-[#FBF9F5] border border-[#C8B07E]/55 px-4 py-1.5 text-[11px] font-semibold text-[#354B3C] shadow-2xs hover:bg-[#3E5544] hover:text-[#FBF9F5] hover:border-[#3E5544] transition active:scale-95">
                                    <svg class="w-3.5 h-3.5 text-[#B36D82] group-hover/ig:text-[#F2E5C6] transition-colors shrink-0" viewBox="0 0 24 24" fill="none"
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
                </article>

                @if ($loop->first)
                    <div class="flex items-center justify-center gap-4 py-1" aria-hidden="true">
                        <span data-gsap="garis" class="h-px w-16 bg-gradient-to-r from-transparent to-[#C8B07E]/80"></span>
                        <div data-gsap="mekar" class="relative flex h-12 w-12 items-center justify-center rounded-full bg-white border border-[#C8B07E]/65 shadow-sm ring-4 ring-[#E3ECE2]">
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
        class="relative h-76 sm:h-84 w-full overflow-hidden bg-[#3B5041]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Potret Taman {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                decoding="async" class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-[50%_22%]"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach

        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, rgba(223,232,222,0.52) 0%, rgba(59,80,65,0) 24%, rgba(59,80,65,0.44) 62%, #3D5343 100%);">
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
        class="relative -mt-px bg-gradient-to-b from-[#3D5343] via-[#334739] to-[#293B2E] shadow-[0_-2px_0_0_#3D5343] text-[#FBF9F5] {{ $fotoGaleriSlideshow->isNotEmpty() ? 'pt-3' : 'pt-12' }} text-center overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 76% 54% at 50% 42%, rgba(235,214,225,0.13) 0%, rgba(223,204,164,0.06) 44%, transparent 74%);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 classic-pola-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%);"></div>

        <div class="relative z-10 max-w-md mx-auto px-5 pb-10 space-y-5">
            <img src="{{ $asetClassic['mahkota'] }}" alt="" data-gsap="turun" loading="lazy"
                decoding="async" class="w-24 mx-auto opacity-92 drop-shadow-[0_6px_14px_rgba(14,26,18,0.45)] animasi-ayun-3d">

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
                        class="relative rounded-t-[1.75rem] rounded-b-[1.05rem] bg-white/[0.11] backdrop-blur-md border border-[#DFCCA4]/42 py-4 px-1 shadow-[0_14px_28px_-10px_rgba(14,26,18,0.45)] overflow-hidden">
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
        class="relative -mt-px bg-gradient-to-b from-[#FBF9F5] via-[#F6F4EE] to-[#EFF3EE] px-4 sm:px-5 pt-10 pb-14 text-[#28392D] overflow-hidden">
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
                <h2 data-gsap="naik" class="font-kaligrafi text-[2.4rem] sm:text-[2.65rem] tracking-[0.02em] text-[#28392D] leading-tight">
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
                        $bulanTahun = $acara->tanggal_acara->locale('id')->translatedFormat('F Y');
                        $rentangWaktu = \Illuminate\Support\Str::substr($acara->waktu_mulai, 0, 5) . ' – ' . ($acara->waktu_selesai ? \Illuminate\Support\Str::substr($acara->waktu_selesai, 0, 5) : 'Selesai');
                    @endphp

                    <article data-gsap="kartu"
                        class="relative rounded-t-[5.5rem] rounded-b-[2rem] bg-white border border-[#C8B07E]/58 shadow-[0_26px_54px_-20px_rgba(36,53,41,0.26)] overflow-hidden kartu-3d">
                        {{-- Kanopi Lengkung Paviliun Eucalyptus Sage --}}
                        <div class="relative px-6 pt-8 pb-12 text-center text-[#FBF9F5] overflow-hidden bg-gradient-to-b from-[#405846] via-[#364B3C] to-[#2B3D30]">
                            <div aria-hidden="true"
                                class="pointer-events-none absolute inset-x-3 top-3 bottom-0 rounded-t-[4.9rem] border-t border-x border-[#EDE0C2]/32">
                            </div>
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                style="background: radial-gradient(ellipse 74% 66% at 50% 42%, rgba(255,248,236,0.16) 0%, transparent 72%);">
                            </div>
                            <img src="{{ $asetClassic['kupu'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute top-6 {{ $adalahGenap ? 'left-5' : 'right-5 -scale-x-100' }} w-7 opacity-80 animasi-melayang">

                            <div class="relative z-10 space-y-1.5">
                                <span class="inline-flex items-center gap-2 rounded-full bg-white/12 backdrop-blur-xs border border-[#EDE0C2]/40 px-3.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.28em] text-[#F2E5C6]">
                                    <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#EDE0C2]"></span>
                                    <span>Acara {{ $nomorAcara }}</span>
                                    <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#EDE0C2]"></span>
                                </span>

                                <h3 data-gsap="naik"
                                    class="font-kaligrafi text-[2.75rem] sm:text-[3.05rem] leading-[1.06] text-white drop-shadow-xs">
                                    {{ $acara->nama_acara }}
                                </h3>
                            </div>

                            {{-- Lengkungan Halus Membuka Tubuh Kartu Putih --}}
                            <svg aria-hidden="true" viewBox="0 0 420 26" preserveAspectRatio="none"
                                class="pointer-events-none absolute -bottom-0.5 inset-x-0 w-full h-5 sm:h-6 z-20">
                                <path d="M 0,28 L 0,20 Q 210,-4 420,20 L 420,28 Z" fill="#FFFFFF" />
                                <path d="M 0,20 Q 210,-4 420,20" fill="none" stroke="#DFCCA4" stroke-width="1.3" opacity="0.7" />
                            </svg>
                        </div>

                        {{-- Medali Tanggal Mengapung di Pertemuan Kanopi & Tubuh Kartu --}}
                        <div data-gsap="mekar" class="relative z-30 -mt-7 flex justify-center px-4">
                            <div class="inline-flex items-center gap-3.5 rounded-full bg-white border border-[#C8B07E]/68 px-5 py-2 shadow-[0_12px_26px_-10px_rgba(36,53,41,0.3)] ring-4 ring-white/90">
                                <span class="classic-serif-halus text-[2.2rem] font-bold leading-none tabular-nums text-[#354B3C]">
                                    {{ $tanggalAngka }}
                                </span>
                                <span aria-hidden="true" class="h-7 w-px bg-[#C8B07E]/55"></span>
                                <div class="text-left leading-tight">
                                    <p class="text-[9.5px] font-bold uppercase tracking-[0.22em] text-[#4E6854]">
                                        {{ $hariAcara }}
                                    </p>
                                    <p class="classic-serif-halus text-[1.05rem] font-bold text-[#28392D]">
                                        {{ $bulanTahun }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Waktu, Lokasi & Tombol Maps --}}
                        <div class="relative px-6 pt-4 pb-7 text-center space-y-4 overflow-hidden">
                            <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute -bottom-2 -left-2 w-14 -scale-y-100 opacity-32">
                            <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute -bottom-2 -right-2 w-14 -scale-x-100 -scale-y-100 opacity-32">

                            {{-- Pil Jam Satu Baris Rapi (Tanpa Wrap WIB) --}}
                            <div class="relative z-10 flex justify-center">
                                <span class="inline-flex items-center gap-1.5 rounded-full border px-4 py-1 text-[11px] font-semibold whitespace-nowrap bg-[#F3F8F2] border-[#C5D8C4] text-[#35503C]">
                                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="10" />
                                        <polyline points="12 6 12 12 16 14" />
                                    </svg>
                                    <span class="tabular-nums">{{ $rentangWaktu }} {{ $acara->zona_waktu }}</span>
                                </span>
                            </div>

                            <div class="relative z-10 mx-auto max-w-[230px] border-t border-dashed border-[#C8B07E]/50" aria-hidden="true"></div>

                            <div class="relative z-10 space-y-1.5">
                                <div class="flex justify-center text-[#4E6854]">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                    </svg>
                                </div>
                                <p data-gsap="naik" class="classic-serif-halus text-[1.32rem] font-bold text-[#28392D] leading-snug">
                                    {{ $acara->nama_tempat }}
                                </p>
                                <p data-gsap="teks" data-gsap-delay="0.06"
                                    class="text-xs text-[#54695A] leading-relaxed max-w-[274px] mx-auto">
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
                class="relative max-w-md mx-auto rounded-[1.75rem] border-[2px] border-[#C8B07E]/75 bg-[#FBF9F5] px-6 py-9 text-center text-[#28392D] shadow-xl space-y-4 overflow-hidden kartu-3d">
                <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -left-1 w-18 opacity-55">
                <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -right-1 w-18 -scale-x-100 opacity-55">

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.25rem] sm:text-[2.45rem] text-[#28392D] leading-tight">
                    Dress Code</h2>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 text-xs sm:text-sm text-[#4F6354] leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="relative z-10 flex items-center justify-center gap-3.5 pt-2">
                        @foreach ($dressCodeWarna as $hex)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                title="{{ $hex }}"
                                class="h-11 w-11 rounded-full ring-2 ring-white shadow-[0_6px_14px_rgba(36,53,41,0.2)] border border-[#C8B07E]/50"
                                style="background-color: {{ $hex }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="relative max-w-md mx-auto overflow-hidden rounded-[1.75rem] border-[2px] border-[#C8B07E]/75 bg-[#FBF9F5] px-6 py-9 text-center text-[#28392D] shadow-xl space-y-3 kartu-3d">
                <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -left-1 w-16 opacity-45">
                <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -right-1 w-16 -scale-x-100 opacity-45">

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.25rem] sm:text-[2.45rem] text-[#28392D] leading-tight">
                    Live Streaming</h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="relative z-10 text-xs sm:text-sm text-[#4F6354] leading-relaxed max-w-xs mx-auto">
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
        class="relative bg-gradient-to-b from-[#FBF9F5] via-[#F7F3F7] to-[#F2F5F0] py-16 px-4 sm:px-5 text-[#28392D] overflow-hidden border-t border-[#C8B07E]/30">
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
                <h2 class="scroll-scrub-kanan font-kaligrafi text-[2.85rem] sm:text-[3.1rem] leading-tight text-[#28392D]">
                    {{ $undangan->teksKustom('judul_cerita', 'Cerita Cinta') }}
                </h2>
                <p data-gsap="teks" data-gsap-delay="0.06" class="text-xs text-[#54695A] max-w-xs mx-auto leading-relaxed">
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
                            <stop offset="35%" stop-color="#3F5645" />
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
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#2E4234] border-2 border-[#DFCCA4] shadow-[0_0_0_5px_rgba(200,176,126,0.24)]">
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
                                class="alur-titik absolute top-11 {{ $ganjil ? 'left-0' : 'right-0' }} z-20 flex h-8 w-8 items-center justify-center rounded-full bg-white border-2 border-[#C8B07E]/85 text-[10.5px] font-serif font-bold text-[#2E4234] shadow-md">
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
                                            class="group relative block w-full overflow-hidden rounded-[1.45rem] border-2 border-white bg-[#28392D] shadow-[0_22px_46px_-18px_rgba(36,53,41,0.38)] cursor-pointer text-left">
                                            <img src="{{ $urlFotoBab }}" alt="{{ $cerita['judul'] ?? 'Cerita Cinta' }}"
                                                loading="lazy" decoding="async"
                                                class="w-full aspect-[16/10] object-cover object-center group-hover:scale-[1.04] transition duration-700">
                                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                                style="background: linear-gradient(180deg, rgba(28,42,32,0.20) 0%, rgba(28,42,32,0) 42%, rgba(28,42,32,0.42) 100%);">
                                            </div>
                                            <span aria-hidden="true"
                                                class="pointer-events-none absolute inset-2 rounded-[1.02rem] border border-white/40"></span>

                                            <span
                                                class="absolute top-3 {{ $ganjil ? 'left-3' : 'right-3' }} inline-flex items-center gap-1.5 rounded-full bg-[#243629]/75 backdrop-blur-md border border-[#EDE0C2]/65 px-3 py-1 text-[9px] font-bold uppercase tracking-[0.22em] text-[#FBF9F5]">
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
                                            ? 'bg-gradient-to-br from-[#3F5645] via-[#344839] to-[#26372B] text-[#FBF9F5] border border-[#DFCCA4]/60 shadow-[0_24px_50px_-18px_rgba(32,48,37,0.44)]'
                                            : 'bg-gradient-to-br from-white via-[#FBF9F5] to-[#FAF1F5] text-[#28392D] border-[1.5px] border-[#C8B07E]/65 shadow-[0_22px_46px_-18px_rgba(40,57,45,0.18)]' }}">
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
                                                class="classic-serif-halus text-[1.38rem] sm:text-[1.46rem] font-bold leading-snug {{ $ganjil ? 'text-white' : 'text-[#28392D]' }}">
                                                {{ $cerita['judul'] ?? '' }}
                                            </h3>

                                            <p
                                                class="text-xs sm:text-[13px] leading-[1.76] {{ $ganjil ? 'text-[#EFF4EE]/92' : 'text-[#4F6354]' }}">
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
                        class="alur-akhir flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-b from-[#435B4A] to-[#26372B] border-2 border-[#DFCCA4] text-[#FBF9F5] shadow-md">
                        <svg class="w-4 h-4 text-[#E6BBC9]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.28em] text-[#3B5241]">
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
        class="relative bg-gradient-to-b from-[#2B3E31] via-[#344A3B] to-[#26372C] py-16 px-4 sm:px-5 text-[#FBF9F5] overflow-hidden border-y border-[#C8B07E]/30">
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
                decoding="async" data-gsap="turun" class="w-32 mx-auto pb-0.5 drop-shadow-[0_4px_12px_rgba(14,24,17,0.35)]">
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
                    class="group relative block w-full overflow-hidden bg-[#1D2B22] border border-[#EDE0C2]/30 shadow-[0_16px_32px_-16px_rgba(10,18,13,0.58)] cursor-pointer kartu-3d {{ $kelasTile }}">
                    <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri' }}" loading="lazy"
                        decoding="async"
                        class="block w-full h-full object-cover object-[50%_20%] group-hover:scale-105 transition duration-700">
                    @if ($galeri->keterangan)
                        <span
                            class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#1B281F]/85 via-[#1B281F]/30 to-transparent px-3 py-2 text-left text-[10.5px] font-medium text-[#FBF9F5] opacity-0 group-hover:opacity-100 transition duration-300">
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

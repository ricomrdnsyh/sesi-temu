{{-- Mempelai: Babak Misty Celadon Conservatory dengan Kanopi Daun Mengikuti Lengkung Kubah & Kartu Lengkung Kaca --}}
<section data-layout-mempelai="enchanted"
    class="relative -mt-px overflow-hidden bg-gradient-to-b from-[#DCECE5] via-[#E7F2ED] to-[#D6E7E0] text-[#3F6050]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-75 enchanted-kertas-embun"></div>

    {{-- Kanopi Daun Celadon Tepat di Balik Masker Kubah Sehingga Menjuntai Mengikuti Lengkung --}}
    <img src="{{ $asetEnchanted['kanopi'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-1 inset-x-0 w-full opacity-72 z-10">

    {{-- Masker Kubah Terbalik (#446555) yang Menyambung Halus dari Ayat Pembuka Peacock-Jade & Memotong Rapi Kanopi --}}
    <div aria-hidden="true" class="pointer-events-none relative z-20 -mt-px w-full leading-none">
        <svg viewBox="0 0 460 60" preserveAspectRatio="none" class="block w-full h-12 sm:h-14">
            <path d="M 0,-2 L 460,-2 L 460,54 Q 230,-6 0,54 Z" fill="#446555" />
            <path d="M 0,54 Q 230,-6 460,54" fill="none" stroke="#DFCCA4" stroke-width="1.5" opacity="0.78" />
            <path d="M 26,56 Q 230,6 434,56" fill="none" stroke="#F2A6C0" stroke-width="0.75" stroke-dasharray="3 4" opacity="0.55" />
        </svg>
    </div>

    <div class="relative z-20 max-w-md mx-auto px-4 sm:px-5 pt-7 pb-14 space-y-8">
        <div class="text-center space-y-2 px-2">
            <div data-gsap="turun">
                <img src="{{ $asetEnchanted['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-36 mx-auto opacity-95 drop-shadow-xs">
            </div>
            <p data-gsap="mekar" class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#B84C74]">The Couple</p>
            <h2 data-gsap="naik" class="enchanted-serif text-[2.25rem] sm:text-[2.5rem] font-semibold text-[#476858] leading-tight">
                {{ $undangan->teksKustom('judul_mempelai', 'Mempelai Berbahagia') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs text-[#5B7C6B] max-w-xs mx-auto leading-relaxed">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan pernikahan putra-putri kami:') }}
            </p>
        </div>

        @php
            $daftarMempelaiEnchanted = [
                [
                    'nomor' => '01',
                    'gelap' => true,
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
                    'gradasiInisial' => 'from-[#6B8D7C] via-[#577968] to-[#3C5C4C]',
                ],
                [
                    'nomor' => '02',
                    'gelap' => false,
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
                    'gradasiInisial' => 'from-[#C95A82] via-[#A94268] to-[#822E4E]',
                ],
            ];
        @endphp

        {{-- Kartu Mempelai: Editorial Portrait Folio Full-Bleed Bergantian (Peacock-Jade Gelap & Mutiara Hibiscus) --}}
        <div class="space-y-6">
            @foreach ($daftarMempelaiEnchanted as $m)
                @php
                    $adalahGelap = $m['gelap'];
                    $adaFotoMempelai = !$tanpaFoto && !empty($m['foto']);
                @endphp
                <article
                    class="group relative rounded-[1.85rem] overflow-hidden kartu-3d {{ $adalahGelap
                        ? 'bg-[#3C5C4C] border border-[#DFCCA4]/60 shadow-[0_28px_56px_-18px_rgba(55,86,71,0.48)]'
                        : 'bg-white border border-[#C6B389]/65 shadow-[0_26px_52px_-18px_rgba(72,106,89,0.26)]' }}">
                    {{-- Panggung Potret Full-Bleed Editorial --}}
                    <div data-gsap="potret"
                        class="relative w-full {{ $adaFotoMempelai ? 'aspect-[4/4.35]' : 'aspect-[4/3]' }} overflow-hidden {{ $adalahGelap ? 'bg-[#3C5C4C]' : 'bg-[#F8EBF0]' }}">
                        @if ($adaFotoMempelai)
                            <img src="{{ $m['foto'] }}" alt="{{ $m['lengkap'] }}" loading="lazy" decoding="async"
                                class="w-full h-full object-cover object-[50%_18%] scale-[1.01] group-hover:scale-[1.05] transition duration-700">
                        @else
                            <div
                                class="w-full h-full flex flex-col items-center justify-center gap-1.5 bg-gradient-to-br {{ $m['gradasiInisial'] }} text-[#F5FAF7]">
                                <span class="text-[9.5px] uppercase tracking-[0.3em] text-[#DFCCA4]">{{ $m['labelInggris'] }}</span>
                                <span class="font-serif text-7xl font-bold leading-none">{{ $m['inisial'] }}</span>
                            </div>
                        @endif

                        {{-- Garis Bingkai Kaca Tipis di Dalam Potret --}}
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-2.5 rounded-[1.35rem] border {{ $adalahGelap ? 'border-white/30' : 'border-white/50' }} z-10">
                        </div>

                        {{-- Ornamen Hibiscus Sudut Atas Berseberangan --}}
                        <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute -top-2 {{ $adalahGelap ? '-right-2 -scale-x-100' : '-left-2' }} w-24 opacity-75 z-10 drop-shadow-xs">

                        {{-- Lencana Peran Kaca di Sudut Atas --}}
                        <div data-gsap="mekar"
                            class="absolute top-4 {{ $adalahGelap ? 'left-4' : 'right-4' }} z-20">
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full backdrop-blur-md border px-3.5 py-1 text-[9.5px] font-bold uppercase tracking-[0.22em] shadow-sm {{ $adalahGelap
                                    ? 'bg-[#3C5C4C]/78 border-[#DFCCA4]/65 text-[#F5FAF7]'
                                    : 'bg-[#9E3D62]/82 border-[#F8DCE6]/75 text-white' }}">
                                <span aria-hidden="true"
                                    class="h-1.5 w-1.5 rotate-45 {{ $adalahGelap ? 'bg-[#F2A6C0]' : 'bg-[#F8DCE6]' }}"></span>
                                <span>{{ $m['peran'] }}</span>
                            </span>
                        </div>

                        {{-- Label Vertikal Editorial di Tepi Samping --}}
                        <span aria-hidden="true"
                            class="pointer-events-none absolute top-1/2 -translate-y-1/2 {{ $adalahGelap ? 'right-4 text-[#F5FAF7]/85' : 'left-4 text-[#3F6050]/75 rotate-180' }} z-20 text-[8.5px] font-bold uppercase tracking-[0.34em] select-none drop-shadow-xs"
                            style="writing-mode: vertical-rl;">
                            {{ $m['nomor'] }} &middot; {{ $m['labelInggris'] }}
                        </span>

                        {{-- Gradasi Kabut Bawah Menyatu ke Bagian Biodata --}}
                        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-36 z-10"
                            style="background: {{ $adalahGelap
                                ? 'linear-gradient(180deg, transparent 0%, rgba(65,98,82,0.58) 54%, #3C5C4C 100%)'
                                : 'linear-gradient(180deg, transparent 0%, rgba(255,250,252,0.68) 54%, #FFFFFF 100%)' }};">
                        </div>

                        {{-- Nama Panggilan Kaligrafi Mengapung di Tepi Bawah Potret --}}
                        <div
                            class="absolute inset-x-6 bottom-1.5 z-20 {{ $adalahGelap ? 'text-left' : 'text-right' }}">
                            <h3 data-gsap="{{ $adalahGelap ? 'kiri' : 'kanan' }}"
                                class="font-kaligrafi text-[3.25rem] sm:text-[3.55rem] leading-[0.96] {{ $adalahGelap
                                    ? 'text-white drop-shadow-[0_4px_16px_rgba(48,78,63,0.72)]'
                                    : 'text-[#476858] drop-shadow-[0_2px_12px_rgba(255,255,255,0.92)]' }}">
                                {{ $m['panggilan'] }}
                            </h3>
                        </div>
                    </div>

                    {{-- Panel Biodata Editorial Bawah (Peacock-Jade Gelap pada Pria, Mutiara Hibiscus pada Wanita) --}}
                    <div
                        class="relative z-20 px-6 pt-2 pb-6 space-y-3.5 overflow-hidden {{ $adalahGelap
                            ? 'bg-gradient-to-br from-[#3C5C4C] via-[#4F7160] to-[#345343] text-[#F5FAF7] text-left'
                            : 'bg-gradient-to-br from-[#FFFFFF] via-[#FFF9FB] to-[#F7E9EF] text-[#3F6050] text-right' }}">
                        <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute -bottom-2 {{ $adalahGelap ? '-right-2 -scale-x-100 -scale-y-100 opacity-22' : '-left-2 -scale-y-100 opacity-32' }} w-18">

                        <div class="relative z-10 space-y-1">
                            <div class="flex items-center gap-2 {{ $adalahGelap ? 'justify-start' : 'justify-end' }}">
                                <span aria-hidden="true"
                                    class="h-px w-8 {{ $adalahGelap ? 'bg-[#DFCCA4]/70' : 'bg-[#C95A82]/65' }}"></span>
                                <span aria-hidden="true"
                                    class="h-1.5 w-1.5 rotate-45 {{ $adalahGelap ? 'bg-[#F2A6C0]' : 'bg-[#C6B389]' }}"></span>
                            </div>
                            <p data-gsap="teks" data-gsap-delay="0.06"
                                class="enchanted-serif text-[1.22rem] sm:text-[1.3rem] font-bold leading-snug {{ $adalahGelap ? 'text-[#F2E5C6]' : 'text-[#3F6050]' }}">
                                {{ $m['lengkap'] }}
                            </p>
                        </div>

                        @if ($m['ayah'] || $m['ibu'])
                            <div data-gsap="teks" data-gsap-delay="0.09"
                                class="relative z-10 {{ $adalahGelap
                                    ? 'border-l-2 border-[#F2A6C0]/75 pl-3.5'
                                    : 'border-r-2 border-[#C95A82]/75 pr-3.5' }} space-y-0.5">
                                <p
                                    class="text-[9.5px] font-bold uppercase tracking-[0.24em] {{ $adalahGelap ? 'text-[#F2A6C0]' : 'text-[#C95A82]' }}">
                                    {{ $m['labelOrtu'] }}
                                </p>
                                <p
                                    class="text-xs font-medium leading-relaxed {{ $adalahGelap ? 'text-[#DCECE6]/92' : 'text-[#5B7C6B]' }}">
                                    {{ $m['ayah'] }} &amp; {{ $m['ibu'] }}
                                </p>
                            </div>
                        @endif

                        @if ($m['instagram'] !== '')
                            <div data-gsap="mekar" data-gsap-delay="0.10"
                                class="relative z-10 pt-0.5 flex {{ $adalahGelap ? 'justify-start' : 'justify-end' }}">
                                <a href="https://instagram.com/{{ $m['instagram'] }}" target="_blank" rel="noopener"
                                    class="group/ig inline-flex items-center gap-1.5 rounded-full border px-4 py-1.5 text-[11px] font-semibold transition active:scale-95 {{ $adalahGelap
                                        ? 'bg-white/10 border-[#DFCCA4]/45 text-[#F5FAF7] hover:bg-[#DFCCA4] hover:text-[#3C5C4C] hover:border-[#DFCCA4]'
                                        : 'bg-white border-[#C6B389]/60 text-[#3F6050] shadow-2xs hover:bg-[#3F6050] hover:text-[#F5FAF7] hover:border-[#3F6050]' }}">
                                    <svg class="w-3.5 h-3.5 shrink-0 transition-colors {{ $adalahGelap ? 'text-[#F2A6C0] group-hover/ig:text-[#3C5C4C]' : 'text-[#C95A82] group-hover/ig:text-[#F2A6C0]' }}"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                        <span data-gsap="garis" class="h-px w-16 bg-gradient-to-r from-transparent to-[#C6B389]/80"></span>
                        <div data-gsap="mekar" class="relative flex h-12 w-12 items-center justify-center rounded-full bg-white border border-[#C6B389]/65 shadow-sm ring-4 ring-[#DCECE5]">
                            <span class="absolute inset-1 rounded-full border border-dashed border-[#C6B389]/55"></span>
                            <span class="font-kaligrafi text-3xl text-[#C95A82] leading-none pt-0.5">&amp;</span>
                        </div>
                        <span data-gsap="garis" class="h-px w-16 bg-gradient-to-l from-transparent to-[#C6B389]/80"></span>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    <div data-slideshow-enchanted data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
        class="relative h-76 sm:h-84 w-full overflow-hidden bg-[#567867]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Potret Taman {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                decoding="async" class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-[50%_22%]"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach

        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, rgba(214,231,224,0.52) 0%, rgba(83,117,100,0) 24%, rgba(83,117,100,0.44) 62%, #567867 100%);">
        </div>
    </div>
@endif

@if ($undangan->fiturAktif('hitung_mundur') && $isoTarget)
    {{-- Save The Date: Transisi Mulus Tanpa Sambungan dari Slideshow ke Kanopi Peacock-Jade --}}
    <section data-layout-countdown="enchanted" x-data="{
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
        class="relative -mt-px bg-gradient-to-b from-[#567867] via-[#4C6E5D] to-[#385848] shadow-[0_-2px_0_0_#567867] text-[#F5FAF7] {{ $fotoGaleriSlideshow->isNotEmpty() ? 'pt-3' : 'pt-12' }} text-center overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 76% 54% at 50% 42%, rgba(232,158,183,0.14) 0%, rgba(162,206,191,0.08) 46%, transparent 74%);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 enchanted-pola-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%);"></div>

        <div class="relative z-10 max-w-md mx-auto px-5 pb-10 space-y-5">
            <img src="{{ $asetEnchanted['mahkota'] }}" alt="" data-gsap="turun" loading="lazy"
                decoding="async" class="w-40 sm:w-44 mx-auto opacity-95 drop-shadow-[0_6px_14px_rgba(48,78,63,0.48)] animasi-ayun-3d">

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

            {{-- 4 Plakat Lengkung Kaca Embun Peacock-Jade --}}
            <div class="grid grid-cols-4 gap-2.5 sm:gap-3 pt-1">
                @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                    <div data-gsap="mekar" data-gsap-delay="{{ number_format($loop->index * 0.07, 2, '.', '') }}"
                        class="relative rounded-t-[1.75rem] rounded-b-[1.05rem] bg-white/[0.11] backdrop-blur-md border border-[#DFCCA4]/42 py-4 px-1 shadow-[0_14px_28px_-10px_rgba(48,78,63,0.48)] overflow-hidden">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-x-3 top-0 h-px bg-gradient-to-r from-transparent via-white/55 to-transparent"></span>
                        <div class="enchanted-serif text-[2rem] sm:text-[2.25rem] font-semibold leading-none text-white tabular-nums drop-shadow-xs"
                            x-text="{{ $var }}"
                            x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                            00</div>
                        <div class="mt-1.5 text-[8.5px] uppercase tracking-[0.2em] font-semibold text-[#F1D9B5]">
                            {{ $label }}</div>
                    </div>
                @endforeach
            </div>

            <p data-gsap="teks" class="text-xs text-[#E6F2EC]/90 max-w-xs mx-auto leading-relaxed pt-1">
                {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Merupakan kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.') }}
            </p>

            @if ($googleCalUrl)
                <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-1">
                    <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                        class="enchanted-tombol-ivory enchanted-tombol-kilau relative overflow-hidden inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs sm:text-sm font-semibold transition active:scale-95">
                        <svg class="w-4 h-4 text-[#C95A82]" viewBox="0 0 24 24" fill="none"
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

        {{-- Lengkungan Halus Membuka Seksi Rangkaian Acara (#F5FAF7) Tanpa Garis Subpixel --}}
        <div aria-hidden="true" class="relative z-10 w-full leading-none -mb-px">
            <svg viewBox="0 0 460 38" preserveAspectRatio="none" class="block w-full h-7 sm:h-9">
                <path d="M 0,40 L 0,32 Q 230,-6 460,32 L 460,40 Z" fill="#F5FAF7" />
                <path d="M 0,32 Q 230,-6 460,32" fill="none" stroke="#DFCCA4" stroke-width="1.2" opacity="0.55" />
            </svg>
        </div>
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    {{-- Rangkaian Acara: Kartu Paviliun Lengkung Kaca (Peacock-Jade & Hibiscus Canopy + Medali Tanggal Mengapung) --}}
    <section data-layout-acara="enchanted" data-acara-paviliun-enchanted
        class="relative -mt-px bg-gradient-to-b from-[#F5FAF7] via-[#F0F7F3] to-[#EBF3EE] px-4 sm:px-5 pt-10 pb-14 text-[#3F6050] overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 enchanted-kertas-embun"></div>

        <div class="relative z-10 max-w-md mx-auto space-y-8">
            <div class="text-center space-y-2">
                <img src="{{ $asetEnchanted['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun" class="w-36 mx-auto pb-0.5">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C6B389]"></span>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.34em] text-[#C95A82]">
                        Waktu &amp; Tempat
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C6B389]"></span>
                </div>
                <h2 data-gsap="naik" class="font-kaligrafi text-[2.4rem] sm:text-[2.65rem] tracking-[0.02em] text-[#3F6050] leading-tight">
                    {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}
                </h2>
            </div>

            <div class="space-y-6">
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

                    {{-- Kartu Undangan Stationery Paviliun Kaca Peacock-Jade Bergaris Emas --}}
                    <article data-gsap="{{ $loop->odd ? 'kiri' : 'kanan' }}"
                        class="relative rounded-[2rem] border shadow-[0_26px_54px_-20px_rgba(58,90,74,0.36)] overflow-hidden kartu-3d bg-gradient-to-b from-[#527463] via-[#466757] to-[#355444] text-[#F5FAF7] border-[#DFCCA4]/65">
                        {{-- Bingkai Garis Ganda Arsitektural di Dalam Kartu --}}
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-2.5 rounded-[1.5rem] border border-[#DFCCA4]/32">
                        </div>

                        {{-- Pendar Cahaya Lembut & Ornamen Botani --}}
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                            style="background: radial-gradient(ellipse 76% 48% at 50% 18%, rgba(231,219,188,0.16) 0%, transparent 66%), radial-gradient(ellipse 68% 42% at 50% 92%, rgba(242,166,192,0.10) 0%, transparent 68%);">
                        </div>
                        <img src="{{ $asetEnchanted['kanopi'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute -top-2 inset-x-0 w-full opacity-22">
                        <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute -bottom-2 -left-2 w-18 -scale-y-100 opacity-28">
                        <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute -bottom-2 -right-2 w-18 -scale-x-100 -scale-y-100 opacity-28">

                        <div class="relative z-10 px-6 sm:px-7 py-8 text-center space-y-5">
                            {{-- Mahkota & Judul Kaligrafi Acara --}}
                            <div class="space-y-1.5">
                                <img src="{{ $asetEnchanted['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                                    decoding="async" class="w-32 mx-auto opacity-95 drop-shadow-xs">

                                <div class="flex items-center justify-center gap-2 pt-0.5">
                                    <span aria-hidden="true" class="h-px w-6 bg-[#DFCCA4]/65"></span>
                                    <span class="text-[9.5px] font-bold uppercase tracking-[0.3em] text-[#F2A6C0]">
                                        Acara {{ $nomorAcara }}
                                    </span>
                                    <span aria-hidden="true" class="h-px w-6 bg-[#DFCCA4]/65"></span>
                                </div>

                                <h3 class="font-kaligrafi text-[2.75rem] sm:text-[3.05rem] leading-[1.06] text-white drop-shadow-xs">
                                    {{ $acara->nama_acara }}
                                </h3>
                            </div>

                            {{-- Pita Kalender 3 Kolom Simetris Bergaris Emas --}}
                            <div data-gsap="mekar"
                                class="grid grid-cols-[1fr_auto_1fr] items-center gap-2.5 border-y py-3.5 px-1 border-[#DFCCA4]/40 bg-white/[0.04]">
                                {{-- Kolom Kiri: Hari, Bulan & Tahun --}}
                                <div class="text-center leading-tight space-y-0.5">
                                    <p class="text-[9px] font-bold uppercase tracking-[0.22em] text-[#F2A6C0]">
                                        {{ $hariAcara }}
                                    </p>
                                    <p class="enchanted-serif text-[1.05rem] font-bold text-white">
                                        {{ $bulanAcara }}
                                    </p>
                                    <p class="text-[10px] font-semibold tracking-[0.2em] text-[#DFCCA4]/85">
                                        {{ $tahunAcara }}
                                    </p>
                                </div>

                                {{-- Kolom Tengah: Angka Tanggal Besar --}}
                                <div class="px-3.5 py-0.5 border-x border-[#DFCCA4]/45">
                                    <span
                                        class="block enchanted-serif text-[3rem] sm:text-[3.2rem] font-bold leading-none tabular-nums text-[#F2E5C6]">
                                        {{ $angkaTanggal }}
                                    </span>
                                </div>

                                {{-- Kolom Kanan: Waktu Pelaksanaan --}}
                                <div class="text-center leading-tight space-y-0.5">
                                    <p class="text-[9px] font-bold uppercase tracking-[0.22em] text-[#F2A6C0]">
                                        Pukul
                                    </p>
                                    <p class="text-[11.5px] sm:text-xs font-bold tabular-nums whitespace-nowrap text-white">
                                        {{ $rentangJam }}
                                    </p>
                                    <p class="text-[9.5px] font-semibold uppercase tracking-[0.22em] text-[#DFCCA4]/85">
                                        {{ $zonaWaktu }}
                                    </p>
                                </div>
                            </div>

                            {{-- Detail Tempat Acara --}}
                            <div class="space-y-1.5 pt-0.5">
                                <div class="flex justify-center text-[#F2A6C0]">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                    </svg>
                                </div>
                                <p class="enchanted-serif text-[1.35rem] font-bold leading-snug text-white">
                                    {{ $acara->nama_tempat }}
                                </p>
                                <p class="text-xs leading-relaxed max-w-[274px] mx-auto text-[#DCECE6]/88">
                                    {{ $acara->alamat_lengkap }}
                                </p>
                            </div>

                            {{-- Tombol Buka Google Maps Konsisten --}}
                            @if ($acara->link_maps)
                                <div class="pt-1">
                                    <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                        class="enchanted-tombol-ivory enchanted-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-7 py-2.5 text-[11px] font-bold uppercase tracking-[0.16em] transition active:scale-95">
                                        <svg class="w-3.5 h-3.5 shrink-0 text-[#C95A82]"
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
            <div data-section-dress-code="enchanted" data-gsap="kartu"
                class="relative max-w-md mx-auto rounded-[1.75rem] border-[2px] border-[#C6B389]/75 bg-[#F7FBF9] px-6 py-9 text-center text-[#3F6050] shadow-xl space-y-4 overflow-hidden kartu-3d">
                <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -left-1 w-18 opacity-55">
                <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -right-1 w-18 -scale-x-100 opacity-55">

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.25rem] sm:text-[2.45rem] text-[#3F6050] leading-tight">
                    Dress Code</h2>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 text-xs sm:text-sm text-[#5B7C6B] leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="relative z-10 flex items-center justify-center gap-3.5 pt-2">
                        @foreach ($dressCodeWarna as $hex)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                title="{{ $hex }}"
                                class="h-11 w-11 rounded-full ring-2 ring-white shadow-[0_6px_14px_rgba(72,106,89,0.2)] border border-[#C6B389]/50"
                                style="background-color: {{ $hex }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="relative max-w-md mx-auto overflow-hidden rounded-[1.75rem] border-[2px] border-[#C6B389]/75 bg-[#F7FBF9] px-6 py-9 text-center text-[#3F6050] shadow-xl space-y-3 kartu-3d">
                <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -left-1 w-16 opacity-45">
                <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -right-1 w-16 -scale-x-100 opacity-45">

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.25rem] sm:text-[2.45rem] text-[#3F6050] leading-tight">
                    Live Streaming</h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="relative z-10 text-xs sm:text-sm text-[#5B7C6B] leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-2">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="enchanted-tombol-jade inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-semibold transition active:scale-95">
                        <svg class="w-4 h-4 text-[#DFCCA4] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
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
    {{-- Cerita Cinta: Alur Sulur Scroll Berjalan (SVG Menggambar & Penanda Cahaya Mengikuti Guliran) --}}
    <section data-layout-cerita="enchanted" data-cerita-herbarium-enchanted
        class="relative bg-gradient-to-b from-[#EDF5F1] via-[#F7FBF9] to-[#E5F0EB] px-4 sm:px-5 py-16 text-[#3F6050] overflow-hidden border-t border-[#C6B389]/35">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-75 enchanted-kertas-embun"></div>
        <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -left-2 w-24 opacity-45">
        <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -right-2 w-24 -scale-x-100 opacity-45">
        <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-1 -left-2 w-24 -scale-y-100 opacity-35">
        <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-1 -right-2 w-24 -scale-x-100 -scale-y-100 opacity-35">

        <div class="relative z-10 max-w-[404px] mx-auto space-y-9">
            <div data-scroll-scrub class="text-center space-y-1.5">
                <img src="{{ $asetEnchanted['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun" class="w-36 mx-auto pb-0.5">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C6B389]"></span>
                    <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#C95A82]">
                        Kisah Kami
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C6B389]"></span>
                </div>
                <h2 data-gsap="naik" class="font-kaligrafi text-[2.85rem] sm:text-[3.1rem] text-[#3F6050] leading-tight">
                    {{ $undangan->teksKustom('judul_cerita', 'Cerita Cinta') }}
                </h2>
                <p data-gsap="teks" data-gsap-delay="0.06" class="text-xs text-[#5B7C6B] max-w-xs mx-auto leading-relaxed">
                    Lembaran perjalanan singkat yang merangkai pertemuan kami hingga melangkah ke pelaminan.
                </p>
            </div>

            {{-- Alur Scroll Berjalan Interaktif --}}
            <div data-alur-cerita class="relative pt-2 pb-4">
                <svg data-alur-svg aria-hidden="true" preserveAspectRatio="none"
                    class="pointer-events-none absolute inset-0 w-full h-full z-0 overflow-visible">
                    <defs>
                        <linearGradient id="alurEnchantedFloral" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#DFCCA4" />
                            <stop offset="35%" stop-color="#6B8D7C" />
                            <stop offset="70%" stop-color="#C95A82" />
                            <stop offset="100%" stop-color="#DFCCA4" />
                        </linearGradient>
                    </defs>
                    <path data-alur-jejak fill="none" stroke="#C6B389" stroke-opacity="0.38" stroke-width="2"
                        stroke-dasharray="5 7" stroke-linecap="round" />
                    <path data-alur-pendar fill="none" stroke="#F2A6C0" stroke-opacity="0.42" stroke-width="7"
                        stroke-linecap="round" />
                    <path data-alur-garis fill="none" stroke="url(#alurEnchantedFloral)" stroke-width="2.75"
                        stroke-linecap="round" />
                </svg>

                {{-- Penanda Cahaya Berlian Mengikuti Guliran Layar --}}
                <div data-alur-penanda aria-hidden="true"
                    class="pointer-events-none absolute top-0 left-0 z-30 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300">
                    <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#F2A6C0]/75"></span>
                    <span
                        class="relative h-3 w-3 rotate-45 rounded-[2px] bg-[#FFF8FA] border-2 border-[#C95A82] shadow-[0_0_16px_rgba(201,90,130,0.85)]"></span>
                </div>

                {{-- Titik Awal Alur --}}
                <div class="relative z-10 flex justify-center mb-10">
                    <span data-alur-mulai aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#577968] border-2 border-[#DFCCA4] shadow-[0_0_0_5px_rgba(198,179,137,0.22)]">
                        <span class="h-1.5 w-1.5 rotate-45 bg-[#F2A6C0]"></span>
                    </span>
                </div>

                {{-- Daftar Bab Bergantian Kiri & Kanan Mengikuti Jalur Sulur --}}
                <div class="relative z-10 space-y-11">
                    @foreach ($ceritaList as $idx => $cerita)
                        @php
                            $fotoCeritaUrl = !$tanpaFoto ? \App\Support\MediaPublik::url($cerita['foto'] ?? null) : null;
                            $keteranganModal = trim(($cerita['judul'] ?? 'Cerita Cinta') . (!empty($cerita['tanggal']) ? ' — ' . $cerita['tanggal'] : ''));
                            $nomorBab = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                            $sisiKiri = $idx % 2 === 0;
                        @endphp

                        <div data-alur-bab class="relative {{ $sisiKiri ? 'pl-11 sm:pl-12' : 'pr-11 sm:pr-12' }}">
                            {{-- Simpul Nomor Bab di Jalur --}}
                            <div data-alur-titik aria-hidden="true"
                                class="alur-titik absolute top-10 {{ $sisiKiri ? 'left-0' : 'right-0' }} z-20 flex h-8 w-8 items-center justify-center rounded-full bg-white border-2 border-[#C6B389]/80 text-[10.5px] font-serif font-bold text-[#577968] shadow-md">
                                {{ $nomorBab }}
                            </div>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-[55px] {{ $sisiKiri ? 'left-8 bg-gradient-to-r' : 'right-8 bg-gradient-to-l' }} z-10 h-[1.5px] w-3 sm:w-4 from-[#C6B389]/85 to-[#C6B389]/25"></span>

                            <article data-alur-kartu
                                class="alur-kartu group relative rounded-[1.65rem] bg-white border border-[#C6B389]/58 shadow-[0_18px_40px_-16px_rgba(65,98,82,0.18)] overflow-hidden kartu-3d">
                                @if ($fotoCeritaUrl)
                                    <button type="button"
                                        @click="bukaGaleri(@js($fotoCeritaUrl), @js($keteranganModal))"
                                        aria-label="Lihat foto {{ $cerita['judul'] ?? 'Cerita Cinta' }}"
                                        data-gsap="potret"
                                        class="relative block w-full overflow-hidden bg-[#446555] border-b border-[#C6B389]/45 cursor-pointer text-left">
                                        <div data-gsap-scrub="foto" class="w-full">
                                            <img src="{{ $fotoCeritaUrl }}" alt="{{ $cerita['judul'] ?? 'Cerita Cinta' }}"
                                                loading="lazy" decoding="async"
                                                class="w-full aspect-[16/10] object-cover object-[50%_22%] group-hover:scale-105 transition duration-700">
                                        </div>
                                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                            style="background: linear-gradient(180deg, rgba(65,98,82,0.12) 0%, transparent 45%, rgba(65,98,82,0.68) 100%);">
                                        </div>

                                        @if (!empty($cerita['tanggal']))
                                            <span
                                                class="absolute top-3 {{ $sisiKiri ? 'right-3' : 'left-3' }} rounded-full bg-[#F5FAF7]/92 backdrop-blur-sm border border-[#C6B389]/65 px-2.5 py-0.5 text-[9.5px] font-bold uppercase tracking-wider text-[#3F6050] shadow-xs">
                                                {{ $cerita['tanggal'] }}
                                            </span>
                                        @endif

                                        <span
                                            class="absolute bottom-2.5 {{ $sisiKiri ? 'left-3' : 'right-3' }} inline-flex items-center gap-1.5 rounded-full bg-[#446555]/82 backdrop-blur-sm border border-[#DFCCA4]/60 px-2.5 py-0.5 text-[9.5px] font-bold uppercase tracking-[0.2em] text-[#F2E5C6]">
                                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#F2A6C0]"></span>
                                            <span>Bab {{ $idx + 1 }}</span>
                                        </span>
                                    </button>
                                @else
                                    <div
                                        class="relative flex items-center justify-between gap-2 bg-gradient-to-r from-[#5E806F] via-[#517362] to-[#3C5C4C] px-5 py-3 border-b border-[#DFCCA4]/50">
                                        <span
                                            class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[0.24em] text-[#F2E5C6]">
                                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#F2A6C0]"></span>
                                            <span>Bab {{ $idx + 1 }}</span>
                                        </span>
                                        @if (!empty($cerita['tanggal']))
                                            <span
                                                class="rounded-full border border-[#DFCCA4]/55 bg-[#335142]/70 px-2.5 py-0.5 text-[9.5px] font-semibold text-[#F5FAF7]">
                                                {{ $cerita['tanggal'] }}
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                <div
                                    class="relative px-5 pt-4 pb-5 {{ $sisiKiri ? 'text-left' : 'text-right' }} space-y-2 overflow-hidden">
                                    <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                        decoding="async"
                                        class="pointer-events-none absolute -bottom-2 {{ $sisiKiri ? '-right-2 -scale-x-100 -scale-y-100' : '-left-2 -scale-y-100' }} w-14 opacity-28">

                                    <h3 data-gsap="{{ $sisiKiri ? 'kiri' : 'kanan' }}"
                                        class="relative z-10 enchanted-serif text-[1.35rem] sm:text-[1.45rem] font-bold text-[#3F6050] leading-snug">
                                        {{ $cerita['judul'] ?? '' }}
                                    </h3>

                                    <div data-gsap="garis" aria-hidden="true"
                                        class="relative z-10 h-[1.5px] w-12 {{ $sisiKiri ? 'bg-gradient-to-r from-[#C95A82] to-transparent' : 'ml-auto bg-gradient-to-l from-[#C95A82] to-transparent' }}">
                                    </div>

                                    <p data-gsap="teks" data-gsap-delay="0.06"
                                        class="relative z-10 text-xs sm:text-[13px] text-[#5B7C6B] leading-[1.78]">
                                        {{ $cerita['cerita'] ?? '' }}
                                    </p>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                {{-- Simpul Akhir Alur Menuju Hari Bahagia --}}
                <div class="relative z-10 mt-10 flex flex-col items-center gap-2">
                    <div data-alur-akhir aria-hidden="true"
                        class="alur-akhir flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-b from-[#6B8D7C] to-[#426353] border-2 border-[#DFCCA4] text-[#F5FAF7] shadow-md">
                        <svg class="w-4 h-4 text-[#F2A6C0]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.28em] text-[#6E907F]">
                        Menuju Hari Bahagia
                    </p>
                </div>
            </div>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    {{-- Galeri: Latar Peacock-Jade Gelap Kontras dengan Bingkai Foto Tipis --}}
    <section data-layout-galeri="enchanted" data-galeri-kolase-enchanted
        class="relative bg-gradient-to-b from-[#4B6D5C] via-[#5B7D6C] to-[#3E5E4E] px-4 sm:px-5 py-16 text-[#F5FAF7] overflow-hidden border-y border-[#C6B389]/30">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 75% 48% at 50% 0%, rgba(231,219,188,0.11) 0%, transparent 65%), radial-gradient(ellipse 65% 45% at 50% 100%, rgba(242,166,192,0.09) 0%, transparent 68%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 enchanted-pola-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%);"></div>
        <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -left-2 w-24 opacity-25">
        <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -right-2 w-24 -scale-x-100 opacity-25">
        <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-1 -left-2 w-24 -scale-y-100 opacity-20">
        <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-1 -right-2 w-24 -scale-x-100 -scale-y-100 opacity-20">

        <div class="relative z-10 max-w-md mx-auto space-y-7">
            <div data-scroll-scrub class="text-center overflow-hidden space-y-2">
                <img src="{{ $asetEnchanted['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun" class="w-36 mx-auto opacity-95 drop-shadow-[0_4px_12px_rgba(50,80,65,0.35)]">
                <div data-gsap="kiri">
                    <h2 class="scroll-scrub-kiri font-kaligrafi text-[2.45rem] sm:text-[2.7rem] tracking-[0.02em] text-[#F5FAF7] leading-tight">
                        {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}
                    </h2>
                </div>
                <div data-gsap="kanan" data-gsap-delay="0.06">
                    <div class="scroll-scrub-kanan flex items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E7DBBC]">
                        <span class="h-px w-10 bg-[#E7DBBC]/55"></span>
                        <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                        <span class="h-px w-10 bg-[#E7DBBC]/55"></span>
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
                            class="group relative block w-full overflow-hidden bg-[#325041] border border-[#E7DBBC]/30 shadow-[0_16px_32px_-16px_rgba(46,76,61,0.58)] cursor-pointer kartu-3d {{ $kelasKolom }}">
                            <img src="{{ $urlFotoGaleri }}"
                                alt="{{ $foto->keterangan ?: 'Galeri ' . $undangan->nama_panggilan_pria . ' & ' . $undangan->nama_panggilan_wanita }}"
                                loading="lazy" decoding="async"
                                class="block w-full h-full object-cover object-[50%_20%] group-hover:scale-105 transition duration-700">
                            @if ($foto->keterangan)
                                <span
                                    class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#325041]/85 via-[#325041]/30 to-transparent px-3 pt-7 pb-2.5 text-left text-[10.5px] font-medium text-[#F5FAF7] opacity-0 group-hover:opacity-100 transition duration-300">
                                    {{ $foto->keterangan }}
                                </span>
                            @endif
                        </button>
                    @endif
                @endforeach
            </div>

            <div data-gsap="garis"
                class="flex flex-col items-center justify-center gap-2.5 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E7DBBC]/88">
                <div class="flex items-center justify-center gap-3">
                    <span class="h-px w-10 bg-[#E7DBBC]/45"></span>
                    <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                    <span class="h-px w-10 bg-[#E7DBBC]/45"></span>
                </div>
                <img src="{{ $asetEnchanted['garland'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-36 opacity-85">
            </div>
        </div>
    </section>
@endif

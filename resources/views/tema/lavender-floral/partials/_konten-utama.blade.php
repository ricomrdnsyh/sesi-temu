{{-- Mempelai: Editorial Terbuka dengan Medali Oval Wisteria & Anggrek Ungu pada Panggung Ivory-Lilac --}}
<section data-layout-mempelai="lavender"
    class="relative -mt-px bg-gradient-to-b from-[#FDFBFE] via-[#FAF5FC] to-[#F1E7F6] px-4 sm:px-5 pt-10 pb-14 text-[#3B2046] overflow-hidden">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 lavender-kertas-ivory"></div>

    <div class="relative z-10 max-w-md mx-auto space-y-8">
        <div class="text-center space-y-2">
            <img src="{{ $asetLavender['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                data-gsap="turun" class="w-40 mx-auto opacity-95">
            <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C4A56D]"></span>
                <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#7E438E]">
                    The Couple
                </p>
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C4A56D]"></span>
            </div>
            <h2 data-gsap="naik"
                class="lavender-serif text-[2rem] sm:text-[2.25rem] font-bold text-[#3B2046] leading-tight">
                {{ $undangan->teksKustom('judul_mempelai', 'Mempelai Berbahagia') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs leading-relaxed text-[#6B5175] max-w-xs mx-auto">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan pernikahan putra-putri kami:') }}
            </p>
        </div>

        @php
            $daftarMempelaiLavender = [
                [
                    'pria' => true,
                    'eyebrow' => '01 · The Groom',
                    'peran' => 'Mempelai Pria',
                    'labelOrtu' => $undangan->teksKustom('label_pria', 'Putra Pertama dari'),
                    'nama_panggilan' => $undangan->nama_panggilan_pria,
                    'nama_lengkap' => $undangan->nama_lengkap_pria,
                    'ayah' => $undangan->nama_ayah_pria,
                    'ibu' => $undangan->nama_ibu_pria,
                    'foto' => $undangan->urlFotoPria(),
                    'inisial' => $undangan->inisialPria(),
                    'instagram' => $instagramPria,
                ],
                [
                    'pria' => false,
                    'eyebrow' => '02 · The Bride',
                    'peran' => 'Mempelai Wanita',
                    'labelOrtu' => $undangan->teksKustom('label_wanita', 'Putri Kedua dari'),
                    'nama_panggilan' => $undangan->nama_panggilan_wanita,
                    'nama_lengkap' => $undangan->nama_lengkap_wanita,
                    'ayah' => $undangan->nama_ayah_wanita,
                    'ibu' => $undangan->nama_ibu_wanita,
                    'foto' => $undangan->urlFotoWanita(),
                    'inisial' => $undangan->inisialWanita(),
                    'instagram' => $instagramWanita,
                ],
            ];
        @endphp

        <div class="space-y-11 pt-4">
            @foreach ($daftarMempelaiLavender as $m)
                @php
                    $adalahPria = $m['pria'];
                    $eyebrowInggris = $m['eyebrow'];
                    $labelPeran = $m['peran'];
                    $labelOrangTua = $m['labelOrtu'];
                    $inisial = $m['inisial'];
                    $adaFotoMempelai = !$tanpaFoto && !empty($m['foto']);
                @endphp

                <article data-gsap="{{ $adalahPria ? 'kiri' : 'kanan' }}"
                    class="relative mx-auto max-w-[360px] pt-3">
                    {{-- Lembaran Belakang Sutra Lilac Miring Halus untuk Kedalaman Kartu Undangan --}}
                    <div aria-hidden="true"
                        class="pointer-events-none absolute inset-x-1.5 top-4 bottom-0.5 rounded-[2.2rem] bg-gradient-to-br from-[#EAD8F2] via-[#F2E6F8] to-[#E6D4ED] border border-[#D2B887]/70 shadow-[0_20px_44px_-18px_rgba(92,50,112,0.22)] {{ $adalahPria ? 'rotate-[2.1deg]' : '-rotate-[2.1deg]' }}">
                    </div>

                    {{-- Kartu Utama Folio Mutiara-Lilac Cerah --}}
                    <div
                        class="relative z-10 rounded-[2.2rem] border-[1.5px] border-[#D2B887]/92 bg-gradient-to-b from-[#FFFFFF] via-[#FEFAFF] to-[#F7ECFB] text-center text-[#3B2046] shadow-[0_26px_54px_-20px_rgba(92,50,112,0.22)] kartu-3d">
                        {{-- Lapisan Latar Terpotong Rapi di Dalam Sudut Kartu --}}
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 rounded-[2.15rem] overflow-hidden">
                            <div class="absolute inset-0 opacity-50 lavender-kertas-ivory"></div>
                            <div class="absolute inset-0"
                                style="background: radial-gradient(ellipse 84% 52% at 50% 24%, rgba(255,255,255,0.92) 0%, rgba(242,226,249,0.34) 58%, transparent 82%);">
                            </div>

                            {{-- Garis Bingkai Dalam Emas + Pin Berlian di Keempat Sudut --}}
                            <div class="absolute inset-3 rounded-[1.6rem] border border-[#D2B887]/52"></div>
                            <span class="absolute top-3 left-3 h-3.5 w-3.5 border-t-[1.5px] border-l-[1.5px] border-[#C4A56D]/85 rounded-tl-md"></span>
                            <span class="absolute top-3 right-3 h-3.5 w-3.5 border-t-[1.5px] border-r-[1.5px] border-[#C4A56D]/85 rounded-tr-md"></span>
                            <span class="absolute bottom-3 left-3 h-3.5 w-3.5 border-b-[1.5px] border-l-[1.5px] border-[#C4A56D]/85 rounded-bl-md"></span>
                            <span class="absolute bottom-3 right-3 h-3.5 w-3.5 border-b-[1.5px] border-r-[1.5px] border-[#C4A56D]/85 rounded-br-md"></span>

                            {{-- Kelopak Wisteria Halus di Sudut Atas & Mekar Lembut di Dasar Kartu --}}
                            <img src="{{ $asetLavender['sudut'] }}" alt="" loading="lazy" decoding="async"
                                class="absolute -top-1 -left-1 w-20 opacity-68">
                            <img src="{{ $asetLavender['sudut'] }}" alt="" loading="lazy" decoding="async"
                                class="absolute -top-1 -right-1 w-20 -scale-x-100 opacity-68">
                            <img src="{{ $asetLavender['bungaPenutup'] }}" alt="" loading="lazy" decoding="async"
                                class="absolute -bottom-4 left-1/2 -translate-x-1/2 w-[114%] max-w-none opacity-32"
                                style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.82) 55%, rgba(0,0,0,1) 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.82) 55%, rgba(0,0,0,1) 100%);">
                        </div>

                        {{-- Lencana Nomor Peran Mengapung Tepat di Tepi Atas Kartu --}}
                        <div class="relative z-30 -mt-3.5 flex justify-center">
                            <span
                                class="inline-flex items-center justify-center gap-2 rounded-full bg-white border-[1.5px] border-[#D2B887]/90 px-4.5 py-1 text-[9px] font-bold uppercase tracking-[0.3em] text-[#7E438E] shadow-[0_8px_18px_-6px_rgba(92,50,112,0.22)]">
                                <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#C4A56D]"></span>
                                <span>{{ $eyebrowInggris }}</span>
                                <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#C4A56D]"></span>
                            </span>
                        </div>

                        {{-- Bingkai Oval Floral Andalan (Menonjol 3D Bebas Melampaui Tepi Kartu) --}}
                        <div class="relative z-20 pt-2">
                            @if ($adaFotoMempelai)
                                <div data-gsap="potret" class="relative -my-4 left-1/2 -translate-x-1/2 w-[356px] sm:w-[376px] max-w-[calc(100%+2.5rem)] aspect-[3/4]">
                                    {{-- Pendar Lilac & Champagne Lembut di Belakang Bingkai --}}
                                    <div
                                        aria-hidden="true"
                                        class="pointer-events-none absolute -inset-4 rounded-full"
                                        style="background: radial-gradient(ellipse 68% 64% at 50% 50%, rgba(226,196,238,0.42) 0%, rgba(212,188,148,0.18) 48%, transparent 74%);"
                                    ></div>

                                    {{-- Garis Oval Emas Tipis Miring Sebagai Aksen Kedalaman Editorial --}}
                                    <div
                                        aria-hidden="true"
                                        class="pointer-events-none absolute inset-x-[16%] inset-y-[14%] rounded-full border border-[#C9AE7E]/55 {{ $adalahPria ? 'rotate-[4deg]' : '-rotate-[4deg]' }}"
                                    ></div>

                                    <div
                                        class="absolute inset-0 overflow-hidden bg-[#EDE3F2] shadow-[0_22px_44px_-18px_rgba(59,32,70,0.24)]"
                                        style="clip-path: ellipse(30.6% 31.6% at 50% 51%); -webkit-clip-path: ellipse(30.6% 31.6% at 50% 51%);"
                                    >
                                        <div class="absolute inset-x-[18%] top-[17%] bottom-[16%] overflow-hidden">
                                            <img
                                                src="{{ $m['foto'] }}"
                                                alt="{{ $m['nama_lengkap'] }}"
                                                loading="lazy"
                                                decoding="async"
                                                class="w-full h-full object-cover object-[50%_18%] transition duration-700"
                                            >
                                        </div>
                                        <div
                                            aria-hidden="true"
                                            class="pointer-events-none absolute inset-x-0 bottom-[16%] h-14 bg-gradient-to-t from-[#3B2046]/20 via-transparent to-transparent"
                                        ></div>
                                    </div>

                                    <img
                                        src="{{ $asetLavender['bingkaiMempelai'] }}"
                                        alt=""
                                        aria-hidden="true"
                                        loading="lazy"
                                        decoding="async"
                                        class="pointer-events-none relative z-10 w-full h-full object-contain drop-shadow-[0_14px_24px_rgba(59,32,70,0.18)]"
                                    >
                                </div>
                            @else
                                <div class="relative mx-auto my-6 flex h-28 w-28 items-center justify-center rounded-full border-2 border-[#D2B887] bg-white/95 text-[#3B2046] shadow-[0_16px_32px_-12px_rgba(59,32,70,0.2)]">
                                    <span aria-hidden="true" class="absolute inset-2 rounded-full border border-dashed border-[#8A4E99]/60"></span>
                                    <span class="lavender-serif text-4xl font-bold">{{ $inisial }}</span>
                                </div>
                            @endif
                        </div>

                        {{-- Bagian Biodata Cerah & Lembut di Bawah Bingkai --}}
                        <div class="relative z-20 px-6 sm:px-7 pt-1 pb-8 space-y-3.5">
                            <div class="flex justify-center">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full bg-[#F4E7FA]/90 border border-[#D2B887]/80 px-4 py-1 text-[8.5px] font-bold uppercase tracking-[0.26em] text-[#7E438E] shadow-2xs">
                                    <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#C4A56D]"></span>
                                    <span>{{ $labelPeran }}</span>
                                    <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#C4A56D]"></span>
                                </span>
                            </div>

                            <div class="space-y-1">
                                <h3 class="font-kaligrafi text-[3.25rem] sm:text-[3.55rem] leading-[1.04] text-[#3B2046] drop-shadow-[0_2px_10px_rgba(255,255,255,0.9)]">
                                    {{ $m['nama_panggilan'] }}
                                </h3>
                                <p class="lavender-serif text-[1.08rem] sm:text-[1.16rem] font-bold leading-snug text-[#6E3B7D]">
                                    {{ $m['nama_lengkap'] }}
                                </p>
                            </div>

                            <img src="{{ $asetLavender['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                class="w-30 mx-auto opacity-92">

                            {{-- Plakat Mutiara Orang Tua --}}
                            <div class="mx-auto max-w-[280px] rounded-2xl bg-white/82 backdrop-blur-xs border border-[#D2B887]/65 px-4 py-2.5 shadow-[0_8px_20px_-12px_rgba(92,50,112,0.18)] space-y-0.5 text-xs leading-relaxed">
                                <p class="text-[8.5px] font-bold uppercase tracking-[0.26em] text-[#8A4E99]">
                                    {{ $labelOrangTua }}
                                </p>
                                <p class="font-semibold text-[#3B2046]">
                                    {{ $m['ayah'] }} &amp; {{ $m['ibu'] }}
                                </p>
                            </div>

                            @if (!empty($m['instagram']))
                                <div class="pt-1">
                                    <a href="https://instagram.com/{{ ltrim($m['instagram'], '@') }}" target="_blank" rel="noopener"
                                        class="lavender-tombol-ungu lavender-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-1.5 rounded-full px-5.5 py-2 text-[11px] font-semibold shadow-sm transition duration-200 active:scale-95">
                                        <svg class="w-3.5 h-3.5 shrink-0 text-[#F8EDFC]" viewBox="0 0 24 24" fill="none"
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
                </article>

                @if ($loop->first)
                    <div class="relative flex items-center justify-center gap-4 py-2" aria-hidden="true">
                        <span data-gsap="garis" class="h-px w-20 bg-gradient-to-r from-transparent to-[#C4A56D]/85"></span>
                        <div data-gsap="mekar"
                            class="relative flex h-13 w-13 items-center justify-center rounded-full bg-white border border-[#D2B887]/90 shadow-[0_10px_22px_-8px_rgba(59,32,70,0.22)] ring-4 ring-[#FAF5FC]">
                            <span class="absolute inset-1 rounded-full border border-dashed border-[#8A4E99]/60"></span>
                            <span class="font-kaligrafi text-3xl text-[#8A4E99] leading-none pt-0.5">&amp;</span>
                        </div>
                        <span data-gsap="garis" class="h-px w-20 bg-gradient-to-l from-transparent to-[#C4A56D]/85"></span>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    <div data-slideshow-lavender data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
        class="relative h-76 sm:h-84 w-full overflow-hidden bg-[#F5EDF9]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Potret Taman Lavender {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                decoding="async" class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-[50%_24%]"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach

        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, rgba(245,237,249,0) 0%, rgba(245,237,249,0) 46%, rgba(245,237,249,0.58) 76%, #F5EDF9 100%);">
        </div>
    </div>
@endif

@if ($undangan->fiturAktif('hitung_mundur') && $isoTarget)
    {{-- Save The Date: Panggung Ivory-Lilac Cerah & Kotak Hitung Mundur Putih Mutiara --}}
    <section data-layout-countdown="lavender" x-data="{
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
        class="relative -mt-px bg-gradient-to-b from-[#F5EDF9] via-[#EFE4F5] to-[#E8DAF0] shadow-[0_-2px_0_0_#F5EDF9] text-[#3B2046] {{ $fotoGaleriSlideshow->isNotEmpty() ? 'pt-3' : 'pt-12' }} text-center overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 76% 54% at 50% 42%, rgba(255,253,255,0.72) 0%, rgba(232,208,242,0.34) 48%, transparent 74%);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 lavender-pola-marmer"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%);"></div>

        <div class="relative z-10 max-w-md mx-auto px-5 pb-10 space-y-5">
            <img src="{{ $asetLavender['mahkota'] }}" alt="" data-gsap="turun" loading="lazy"
                decoding="async" class="w-44 sm:w-48 mx-auto opacity-95 drop-shadow-[0_2px_8px_rgba(59,32,70,0.14)] animasi-ayun-3d">

            <div data-gsap="naik" class="space-y-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#C4A56D]/85"></span>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#7E438E]">
                        Menuju Hari Bahagia
                    </p>
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#C4A56D]/85"></span>
                </div>
                <h2 class="font-kaligrafi text-[2.45rem] sm:text-[2.75rem] tracking-[0.02em] text-[#3B2046] leading-tight">
                    {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}
                </h2>
            </div>

            <div class="grid grid-cols-4 gap-2.5 sm:gap-3 pt-1">
                @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                    <div data-gsap="mekar" data-gsap-delay="{{ number_format($loop->index * 0.07, 2, '.', '') }}"
                        class="relative rounded-2xl bg-white/92 backdrop-blur-md border border-[#D2B887]/78 py-4 px-1 shadow-[0_12px_24px_-12px_rgba(59,32,70,0.18)] overflow-hidden">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-x-3 top-0 h-[1.5px] bg-gradient-to-r from-transparent via-[#8A4E99]/80 to-transparent"></span>
                        <div class="lavender-serif text-[1.95rem] sm:text-[2.2rem] font-bold leading-none text-[#3B2046] tabular-nums"
                            x-text="{{ $var }}"
                            x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                            00</div>
                        <div class="mt-1.5 text-[8.5px] uppercase tracking-[0.2em] font-semibold text-[#8A4E99]">
                            {{ $label }}</div>
                    </div>
                @endforeach
            </div>

            <p data-gsap="teks" class="text-xs text-[#6B5175] max-w-xs mx-auto leading-relaxed pt-1">
                {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Dengan penuh rasa syukur, kami mengundang Bapak/Ibu/Saudara/i untuk merayakan hari bahagia kami pada:') }}
            </p>

            @if ($googleCalUrl)
                <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-1">
                    <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                        class="lavender-tombol-ungu lavender-tombol-kilau relative overflow-hidden inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs sm:text-sm font-semibold transition active:scale-95">
                        <svg class="w-4 h-4 text-[#F8EDFC]" viewBox="0 0 24 24" fill="none"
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

        {{-- Lengkungan Halus Membuka Rangkaian Acara (#FDFBFE) --}}
        <div aria-hidden="true" class="relative z-10 w-full leading-none -mb-px">
            <svg viewBox="0 0 460 38" preserveAspectRatio="none" class="block w-full h-7 sm:h-9">
                <path d="M 0,40 L 0,32 Q 230,-6 460,32 L 460,40 Z" fill="#FDFBFE" />
            </svg>
        </div>
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    {{-- Rangkaian Acara: Kartu Surat Undangan Berlapis Miring Tipis (Layered Fine-Art Stationery) --}}
    <section data-layout-acara="lavender" data-acara-lavender-garden
        class="relative -mt-px bg-gradient-to-b from-[#FDFBFE] via-[#FAF5FC] to-[#F1E7F6] px-4 sm:px-5 pt-10 pb-14 text-[#3B2046] overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 lavender-kertas-ivory"></div>

        <div class="relative z-10 max-w-md mx-auto space-y-8">
            <div class="text-center space-y-2">
                <img src="{{ $asetLavender['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun" class="w-44 mx-auto pb-0.5">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C4A56D]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#7E438E]">
                        Waktu &amp; Tempat
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C4A56D]"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.45rem] sm:text-[2.75rem] tracking-[0.02em] text-[#3B2046] leading-tight">
                    {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}
                </h2>
            </div>

            <div class="space-y-11 pt-2">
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

                    {{-- Kartu Surat Undangan Berlapis Miring Tipis (Layered Fine-Art Stationery) --}}
                    <div data-gsap="{{ $loop->odd ? 'kiri' : 'kanan' }}" class="relative mx-auto px-2 pt-4 pb-2">
                        {{-- Lembar Kertas Belakang Miring (Lilac-Champagne & Mist Pastel) --}}
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-x-3 top-5 bottom-2 rounded-[1.5rem] border border-[#D2B887]/75 shadow-[0_18px_36px_-16px_rgba(59,32,70,0.18)] {{ $loop->odd ? '-rotate-[2.4deg] bg-gradient-to-br from-[#EDDDF4] via-[#F2E9F2] to-[#EFE6D8]' : 'rotate-[2.4deg] bg-gradient-to-br from-[#EFE6D8] via-[#F2E9F2] to-[#EDDDF4]' }}">
                            <span class="absolute inset-2.5 rounded-[1.1rem] border border-dashed border-white/75"></span>
                        </div>

                        {{-- Ornamen Bunga Sudut Lengkung Organik di Sudut Kartu Surat --}}
                        <img src="{{ $asetLavender['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                            class="pointer-events-none absolute top-2 {{ $loop->odd ? 'right-1 -scale-x-100' : 'left-1' }} z-30 w-22 opacity-92 drop-shadow-[0_4px_10px_rgba(59,32,70,0.14)]">

                        {{-- Segel Lilin Mutiara Nomor Acara di Puncak Surat --}}
                        <div aria-hidden="true"
                            class="pointer-events-none absolute top-0 left-1/2 -translate-x-1/2 z-30 flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-br from-[#FFFDFE] via-[#F9F2FB] to-[#EBDDF0] border-[1.5px] border-[#C9AE7E] shadow-[0_8px_18px_-4px_rgba(59,32,70,0.24)]">
                            <span class="absolute inset-[3px] rounded-full border border-dashed border-[#8A4E99]/65"></span>
                            <span class="lavender-serif text-xs font-bold tracking-[0.08em] text-[#3B2046]">{{ $nomorAcara }}</span>
                        </div>

                        {{-- Lembar Surat Utama Putih Kapas (Letterpress Stationery) --}}
                        <article
                            class="relative z-20 rounded-[1.45rem] border-[1.5px] border-[#D2B887]/90 bg-[#FFFFFF] text-[#3B2046] shadow-[0_24px_48px_-20px_rgba(59,32,70,0.22)] overflow-hidden kartu-3d {{ $loop->odd ? 'rotate-[0.6deg]' : '-rotate-[0.6deg]' }}">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-45 lavender-kertas-ivory"></div>
                            {{-- Bingkai Letterpress Ganda dengan Aksen Sudut --}}
                            <div aria-hidden="true"
                                class="pointer-events-none absolute inset-2.5 rounded-[1.05rem] border border-[#D2B887]/62">
                                <span class="absolute -top-[3px] -left-[3px] h-1.5 w-1.5 rotate-45 bg-[#C4A56D]"></span>
                                <span class="absolute -top-[3px] -right-[3px] h-1.5 w-1.5 rotate-45 bg-[#C4A56D]"></span>
                                <span class="absolute -bottom-[3px] -left-[3px] h-1.5 w-1.5 rotate-45 bg-[#C4A56D]"></span>
                                <span class="absolute -bottom-[3px] -right-[3px] h-1.5 w-1.5 rotate-45 bg-[#C4A56D]"></span>
                            </div>

                            <img src="{{ $asetLavender['bungaPenutup'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute -bottom-4 left-1/2 -translate-x-1/2 w-[112%] max-w-none opacity-36"
                                style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.82) 52%, rgba(0,0,0,1) 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.82) 52%, rgba(0,0,0,1) 100%);">

                            <div class="relative z-10 px-6 sm:px-7 pt-9 pb-8 text-center space-y-5">
                                <div class="space-y-1.5">
                                    <p class="text-[9px] font-bold uppercase tracking-[0.34em] text-[#7E438E]">
                                        Rangkaian Acara {{ $nomorAcara }}
                                    </p>
                                    <h3 class="font-kaligrafi text-[2.7rem] sm:text-[3rem] leading-[1.06] text-[#3B2046]">
                                        {{ $acara->nama_acara }}
                                    </h3>
                                    <img src="{{ $asetLavender['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                                        decoding="async" class="w-32 mx-auto opacity-92 pt-0.5">
                                </div>

                                {{-- Tipografi Tanggal & Waktu Gaya Surat Undangan Klasik --}}
                                <div data-gsap="mekar"
                                    class="py-3.5 border-y border-[#D2B887]/65 grid grid-cols-[1fr_auto_1fr] items-center gap-2">
                                    <div class="text-center space-y-0.5 pr-2">
                                        <p class="text-[8px] font-bold uppercase tracking-[0.24em] text-[#7E438E]">Hari</p>
                                        <p class="lavender-serif text-[13.5px] font-bold text-[#3B2046] uppercase tracking-[0.06em]">
                                            {{ $hariAcara }}
                                        </p>
                                        <p class="text-[9.5px] font-semibold tracking-[0.18em] text-[#8A4E99] uppercase">
                                            {{ $bulanAcara }}
                                        </p>
                                    </div>

                                    <div class="px-4 border-x border-[#D2B887]/65 flex flex-col items-center justify-center">
                                        <span class="lavender-serif text-[2.35rem] sm:text-[2.6rem] font-bold leading-none text-[#3B2046]"
                                            style="font-variant-numeric: lining-nums tabular-nums;">
                                            {{ $angkaTanggal }}
                                        </span>
                                        <span class="mt-0.5 text-[9.5px] font-bold tracking-[0.26em] text-[#C4A56D]">
                                            {{ $tahunAcara }}
                                        </span>
                                    </div>

                                    <div class="text-center space-y-0.5 pl-2">
                                        <p class="text-[8px] font-bold uppercase tracking-[0.24em] text-[#7E438E]">Pukul</p>
                                        <p class="text-[11.5px] sm:text-xs font-bold tabular-nums text-[#3B2046] whitespace-nowrap">
                                            {{ $rentangJam }}
                                        </p>
                                        <p class="text-[9.5px] font-semibold tracking-[0.18em] text-[#8A4E99] uppercase">
                                            {{ $zonaWaktu }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Lokasi & Tombol Peta --}}
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-center gap-1.5 text-[#8A4E99]">
                                        <span aria-hidden="true" class="h-px w-6 bg-gradient-to-r from-transparent to-[#D2B887]"></span>
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                        </svg>
                                        <span aria-hidden="true" class="h-px w-6 bg-gradient-to-l from-transparent to-[#D2B887]"></span>
                                    </div>
                                    <p class="lavender-serif text-[1.22rem] sm:text-[1.32rem] font-bold leading-snug text-[#3B2046]">
                                        {{ $acara->nama_tempat }}
                                    </p>
                                    <p class="text-xs leading-relaxed max-w-[260px] mx-auto text-[#6B5175]">
                                        {{ $acara->alamat_lengkap }}
                                    </p>
                                </div>

                                @if ($acara->link_maps)
                                    <div class="pt-0.5">
                                        <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                            class="lavender-tombol-ungu lavender-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-7 py-2.5 text-[11px] font-bold uppercase tracking-[0.16em] transition active:scale-95">
                                            <svg class="w-3.5 h-3.5 shrink-0 text-[#F8EDFC]"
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
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

@if ($adaDressCode || (!empty($live['aktif']) && !empty($live['link'])))
    <section class="relative z-10 py-12 px-5 space-y-6">
        @if ($adaDressCode)
            <div data-section-dress-code="lavender" data-gsap="kartu"
                class="relative max-w-md mx-auto rounded-[1.85rem] border-[1.5px] border-[#D2B887]/88 bg-gradient-to-b from-[#FFFFFF] to-[#F9F2FB] px-6 py-9 text-center text-[#3B2046] shadow-[0_24px_48px_-20px_rgba(59,32,70,0.20)] space-y-4 overflow-hidden kartu-3d">
                <img src="{{ $asetLavender['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -left-1 w-18 opacity-72">
                <img src="{{ $asetLavender['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -right-1 w-18 -scale-x-100 opacity-72">

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.35rem] sm:text-[2.55rem] text-[#3B2046] leading-tight">
                    Dress Code</h2>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 text-xs sm:text-sm text-[#6B5175] leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="relative z-10 flex items-center justify-center gap-3.5 pt-2">
                        @foreach ($dressCodeWarna as $hex)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                title="{{ $hex }}"
                                class="h-11 w-11 rounded-full ring-2 ring-white shadow-[0_6px_14px_rgba(59,32,70,0.18)] border border-[#D2B887]/75"
                                style="background-color: {{ $hex }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="relative max-w-md mx-auto overflow-hidden rounded-[1.85rem] border-[1.5px] border-[#D2B887]/88 bg-gradient-to-b from-[#FFFFFF] to-[#F9F2FB] px-6 py-9 text-center text-[#3B2046] shadow-[0_24px_48px_-20px_rgba(59,32,70,0.20)] space-y-3 kartu-3d">
                <img src="{{ $asetLavender['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -left-1 w-16 opacity-68">
                <img src="{{ $asetLavender['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -right-1 w-16 -scale-x-100 opacity-68">

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.35rem] sm:text-[2.55rem] text-[#3B2046] leading-tight">
                    Live Streaming</h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="relative z-10 text-xs sm:text-sm text-[#6B5175] leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-2">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="lavender-tombol-ungu inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-semibold transition active:scale-95">
                        <svg class="w-4 h-4 text-[#F8EDFC] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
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
    {{-- Cerita Cinta: Alur Garis Lavender-Champagne Berjalan Mengikuti Guliran --}}
    <section data-layout-cerita="lavender" data-cerita-lavender-floral
        class="relative bg-gradient-to-b from-[#FDFBFE] via-[#FAF5FC] to-[#F1E7F6] px-4 sm:px-5 pt-14 pb-16 text-[#3B2046] overflow-hidden border-t border-[#D2B887]/75">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 lavender-kertas-ivory"></div>

        <div class="relative z-10 max-w-md mx-auto">
            <div class="text-center space-y-2 pb-7">
                <img src="{{ $asetLavender['garland'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    data-gsap="turun" class="w-42 mx-auto opacity-95">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C4A56D]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#7E438E]">
                        Kisah Kami
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C4A56D]"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.45rem] sm:text-[2.75rem] text-[#3B2046] leading-tight">
                    {{ $undangan->teksKustom('judul_cerita', 'Cerita Cinta') }}
                </h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="text-xs leading-relaxed text-[#6B5175] max-w-xs mx-auto">
                    Jejak kisah kasih yang merangkai pertemuan kami hingga melangkah menuju mahligai pernikahan.
                </p>
            </div>

            <div data-alur-cerita class="relative pt-1 pb-3">
                <svg data-alur-svg aria-hidden="true" preserveAspectRatio="none"
                    class="pointer-events-none absolute inset-0 w-full h-full overflow-visible z-0">
                    <defs>
                        <linearGradient id="lavenderAlurGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#D2B887" />
                            <stop offset="40%" stop-color="#9A5DA8" />
                            <stop offset="75%" stop-color="#6B397A" />
                            <stop offset="100%" stop-color="#C4A56D" />
                        </linearGradient>
                    </defs>
                    <path data-alur-jejak fill="none" stroke="#D2B887" stroke-opacity="0.7" stroke-width="2"
                        stroke-dasharray="4 6" stroke-linecap="round" />
                    <path data-alur-pendar fill="none" stroke="#ECDDF5" stroke-opacity="0.75" stroke-width="7"
                        stroke-linecap="round" />
                    <path data-alur-garis fill="none" stroke="url(#lavenderAlurGrad)" stroke-width="2.75"
                        stroke-linecap="round" />
                </svg>

                <div data-alur-penanda aria-hidden="true"
                    class="pointer-events-none absolute top-0 left-0 z-30 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300">
                    <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#ECDDF5]/90"></span>
                    <span
                        class="relative h-3 w-3 rotate-45 rounded-[2px] bg-white border-2 border-[#8A4E99] shadow-[0_0_16px_rgba(138,78,153,0.82)]"></span>
                </div>

                <div class="relative z-10 flex justify-center mb-9">
                    <span data-alur-mulai aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#8A4E99] border-2 border-white shadow-[0_0_0_5px_rgba(236,221,245,0.68)]">
                        <span class="h-1.5 w-1.5 rotate-45 bg-white"></span>
                    </span>
                </div>

                @php
                    $romawiLavender = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
                @endphp

                <div class="relative z-10 space-y-10">
                    @foreach ($ceritaList as $idx => $bab)
                        @php
                            $sisiKiri = $idx % 2 === 0;
                            $romawi = $romawiLavender[$idx] ?? (string) ($idx + 1);
                            $urlFotoBab = !$tanpaFoto ? \App\Support\MediaPublik::url($bab['foto'] ?? null) : null;
                            $keteranganModal = trim(($bab['judul'] ?? 'Cerita Cinta') . (!empty($bab['tanggal']) ? ' — ' . $bab['tanggal'] : ''));
                        @endphp

                        <div data-alur-bab
                            class="relative flex items-center {{ $sisiKiri ? 'pl-11 pr-1' : 'pr-11 pl-1' }}">
                            <div data-alur-titik aria-hidden="true"
                                class="alur-titik absolute top-11 {{ $sisiKiri ? 'left-0' : 'right-0' }} z-20 flex h-9 w-9 items-center justify-center rounded-full bg-white border-2 border-[#8A4E99] ring-2 ring-[#FAF5FC] text-[#3B2046] lavender-serif text-xs font-bold shadow-md transition-all duration-500">
                                <span aria-hidden="true" class="pointer-events-none absolute inset-[2px] rounded-full border border-dashed border-[#C4A56D]/65"></span>
                                <span class="relative z-10">{{ $romawi }}</span>
                            </div>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-[61px] {{ $sisiKiri ? 'left-9 bg-gradient-to-r' : 'right-9 bg-gradient-to-l' }} z-10 h-[1.5px] w-2.5 from-[#8A4E99] to-[#D2B887]/60"></span>

                            <div class="relative w-full">
                                <div aria-hidden="true"
                                    class="pointer-events-none absolute inset-0 rounded-[1.5rem] bg-gradient-to-br from-[#F1E2F6]/85 via-[#EFE5F0]/68 to-[#EAE2D6]/60 border border-[#D2B887]/60 {{ $sisiKiri ? 'rotate-[1.8deg] translate-x-[3px] translate-y-[4px]' : '-rotate-[1.8deg] -translate-x-[3px] translate-y-[4px]' }}"></div>

                                <article data-alur-kartu
                                    class="alur-kartu group relative w-full rounded-[1.5rem] border-[1.5px] border-[#D2B887]/88 bg-white shadow-[0_18px_36px_-16px_rgba(59,32,70,0.16)] overflow-hidden transition-all duration-500">
                                    @if ($urlFotoBab)
                                        <button type="button"
                                            @click="bukaGaleri(@js($urlFotoBab), @js($keteranganModal))"
                                            aria-label="Lihat foto {{ $bab['judul'] ?? 'Cerita Cinta' }}"
                                            class="relative block w-full aspect-[16/10] overflow-hidden bg-[#EDE3F2] cursor-pointer text-left">
                                            <img src="{{ $urlFotoBab }}" alt="{{ $bab['judul'] ?? 'Cerita Cinta' }}"
                                                loading="lazy" decoding="async"
                                                class="w-full h-full object-cover object-[50%_26%] group-hover:scale-105 transition duration-700">
                                            <span aria-hidden="true"
                                                class="pointer-events-none absolute inset-2 rounded-[0.95rem] border border-white/65"></span>
                                        </button>
                                    @else
                                        <div aria-hidden="true"
                                            class="h-2.5 w-full bg-gradient-to-r from-[#643074] via-[#D2B887] to-[#9A5DA8]"></div>
                                    @endif

                                    <div class="relative z-20 {{ $urlFotoBab ? '-mt-4' : 'pt-4' }} px-4 sm:px-5 flex {{ $sisiKiri ? 'justify-start' : 'justify-end' }}">
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#9A5DA8] via-[#7E438E] to-[#643074] px-3.5 py-1 text-[9.5px] font-bold uppercase tracking-[0.18em] text-white border-[1.5px] border-white shadow-[0_6px_14px_-4px_rgba(100,48,116,0.38)]">
                                            <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F8EDFC]"></span>
                                            <span>{{ !empty($bab['tanggal']) ? $bab['tanggal'] : 'Bab ' . $romawi }}</span>
                                        </span>
                                    </div>

                                    <div class="relative px-4 sm:px-5 pt-3 pb-5 text-left space-y-2.5 overflow-hidden">
                                        <span aria-hidden="true"
                                            class="pointer-events-none select-none absolute -bottom-3 right-3 lavender-serif text-[4.5rem] font-bold leading-none text-[#D2B887]/26">
                                            {{ $romawi }}
                                        </span>
                                        <img src="{{ $asetLavender['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                            class="pointer-events-none absolute -bottom-1 -right-1 w-14 rotate-180 opacity-40">

                                        <div class="relative z-10 flex items-center gap-2.5">
                                            <span class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#7E438E]">
                                                Bab {{ $romawi }}
                                            </span>
                                            <span aria-hidden="true" class="h-px flex-1 bg-gradient-to-r from-[#D2B887] to-transparent"></span>
                                        </div>

                                        <h3 class="relative z-10 lavender-serif text-[1.18rem] sm:text-[1.28rem] font-bold text-[#3B2046] leading-snug">
                                            {{ $bab['judul'] ?? '' }}
                                        </h3>

                                        <p class="relative z-10 border-l-[2.5px] border-[#8A4E99] pl-3 text-xs leading-[1.7] text-[#6B5175]">
                                            {{ $bab['cerita'] ?? '' }}
                                        </p>
                                    </div>
                                </article>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="relative z-10 flex justify-center mt-9">
                    <div data-alur-akhir aria-hidden="true"
                        class="alur-akhir flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-[#9A5DA8] to-[#6B397A] border-2 border-white text-white shadow-md transition-all duration-500">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    {{-- Galeri 10 Foto: Panggung Ivory-Lilac Cerah & Bingkai Foto Putih Mutiara --}}
    <section data-layout-galeri="lavender"
        class="relative bg-gradient-to-b from-[#F5EDF9] via-[#EFE4F5] to-[#E8DAF0] px-4 sm:px-5 pt-14 pb-16 text-[#3B2046] overflow-hidden border-t border-[#D2B887]/75">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-68 lavender-pola-marmer"></div>
        <img src="{{ $asetLavender['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute -top-1 -left-1 w-24 opacity-76">
        <img src="{{ $asetLavender['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute -top-1 -right-1 w-24 -scale-x-100 opacity-76">

        <div class="relative z-10 max-w-md mx-auto space-y-7">
            <div class="text-center space-y-2">
                <img src="{{ $asetLavender['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    data-gsap="turun" class="w-40 mx-auto opacity-95">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C4A56D]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#7E438E]">
                        Our Moments
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C4A56D]"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.45rem] sm:text-[2.75rem] text-[#3B2046] leading-tight">
                    {{ $undangan->teksKustom('judul_galeri', 'Galeri Bahagia') }}
                </h2>
            </div>

            @php
                $daftarFotoGaleri = $undangan->daftarGaleri->values();
            @endphp

            <div class="grid grid-cols-2 gap-3">
                @foreach ($daftarFotoGaleri as $idx => $foto)
                    @php
                        $urlFoto = $foto->urlFoto();
                        $keteranganFoto = $foto->keterangan ?: 'Momen Bahagia ' . ($idx + 1);
                        $adalahFotoUtama = $idx === 0 || $idx === 9;
                    @endphp
                    <button type="button"
                        @click="bukaGaleri(@js($urlFoto), @js($keteranganFoto))"
                        data-gsap="potret" data-gsap-delay="{{ number_format(($idx % 4) * 0.05, 2, '.', '') }}"
                        class="group relative overflow-hidden rounded-2xl border-2 border-white ring-1 ring-[#D2B887]/75 bg-white shadow-[0_14px_28px_-12px_rgba(59,32,70,0.22)] cursor-pointer text-left {{ $adalahFotoUtama ? 'col-span-2 aspect-[16/10]' : 'aspect-[3/4]' }}">
                        <img
                            src="{{ $urlFoto }}"
                            alt="{{ $keteranganFoto }}"
                            loading="lazy"
                            decoding="async"
                            class="w-full h-full object-cover object-[50%_24%] transition duration-700 group-hover:scale-105"
                        >
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#3B2046]/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-1.5 rounded-xl border border-white/55"></span>
                    </button>
                @endforeach
            </div>
        </div>
    </section>
@endif

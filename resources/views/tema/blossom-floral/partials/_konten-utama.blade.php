{{-- Mempelai: Medali Oval Mawar Putih & Peony Blush pada Panggung Putih Gading & Krem Marmer --}}
<section data-layout-mempelai="blossom"
    class="relative -mt-px bg-gradient-to-b from-[#FDFBF8] via-[#FAF6F0] to-[#F4ECE3] px-4 sm:px-5 pt-10 pb-14 text-[#4A3F38] overflow-hidden">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 blossom-kertas-ivory"></div>

    <div class="relative z-10 max-w-md mx-auto space-y-8">
        <div class="text-center space-y-2">
            <img src="{{ $asetBlossom['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                data-gsap="turun" class="w-40 mx-auto opacity-95">
            <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C4A56D]"></span>
                <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#648266]">
                    The Couple
                </p>
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C4A56D]"></span>
            </div>
            <h2 data-gsap="naik"
                class="blossom-serif text-[2rem] sm:text-[2.25rem] font-bold text-[#4A3F38] leading-tight">
                {{ $undangan->teksKustom('judul_mempelai', 'Mempelai Berbahagia') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs leading-relaxed text-[#73645B] max-w-xs mx-auto">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan pernikahan putra-putri kami:') }}
            </p>
        </div>

        @php
            $daftarMempelaiBlossom = [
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

        <div class="space-y-10 pt-2">
            @foreach ($daftarMempelaiBlossom as $m)
                @php
                    $adalahPria = $m['pria'];
                    $eyebrowInggris = $m['eyebrow'];
                    $labelPeran = $m['peran'];
                    $labelOrangTua = $m['labelOrtu'];
                    $inisial = $m['inisial'];
                    $adaFotoMempelai = !$tanpaFoto && !empty($m['foto']);
                @endphp

                <article data-gsap="{{ $adalahPria ? 'kiri' : 'kanan' }}"
                    class="relative text-center text-[#4A3F38] px-2">
                    {{-- Label Peran Editorial Mengapung --}}
                    <div class="flex items-center justify-center gap-2.5 mb-2">
                        <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C4A56D]/85"></span>
                        <span class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#648266]">
                            {{ $eyebrowInggris }}
                        </span>
                        <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C4A56D]/85"></span>
                    </div>

                    @if ($adaFotoMempelai)
                        {{-- Bingkai Oval Floral Diperbesar Mengapung Bebas Tanpa Kotak Kaku --}}
                        <div data-gsap="potret" class="relative -my-6 left-1/2 -translate-x-1/2 w-[388px] sm:w-[412px] max-w-[calc(100%+3.25rem)] aspect-[3/4]">
                            {{-- Pendar Blush & Champagne Lembut di Belakang Bingkai --}}
                            <div
                                aria-hidden="true"
                                class="pointer-events-none absolute -inset-4 rounded-full"
                                style="background: radial-gradient(ellipse 68% 64% at 50% 50%, rgba(242,208,218,0.44) 0%, rgba(212,188,148,0.22) 48%, transparent 74%);"
                            ></div>

                            {{-- Garis Oval Emas Tipis Miring Sebagai Aksen Kedalaman Editorial --}}
                            <div
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-x-[16%] inset-y-[14%] rounded-full border border-[#C9AE7E]/55 {{ $adalahPria ? 'rotate-[4deg]' : '-rotate-[4deg]' }}"
                            ></div>

                            <div
                                class="absolute inset-0 overflow-hidden bg-[#EFE6DC] shadow-[0_24px_46px_-18px_rgba(74,63,56,0.26)]"
                                style="clip-path: ellipse(31.5% 32.5% at 50% 50%); -webkit-clip-path: ellipse(31.5% 32.5% at 50% 50%);"
                            >
                                <div class="absolute inset-x-[17%] top-[15%] bottom-[15%] overflow-hidden">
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
                                    class="pointer-events-none absolute inset-x-0 bottom-[15%] h-14 bg-gradient-to-t from-[#4A3F38]/22 via-transparent to-transparent"
                                ></div>
                            </div>

                            <img
                                src="{{ $asetBlossom['bingkaiMempelai'] }}"
                                alt=""
                                aria-hidden="true"
                                loading="lazy"
                                decoding="async"
                                class="pointer-events-none relative z-10 w-full h-full object-contain drop-shadow-[0_14px_24px_rgba(74,63,56,0.18)]"
                            >

                            {{-- Lencana Peran Mutiara di Ujung Bawah Oval --}}
                            <div class="absolute bottom-[10%] left-1/2 -translate-x-1/2 z-20">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full bg-white/96 backdrop-blur-xs border border-[#D2B887]/90 px-4 py-1 text-[9px] font-bold uppercase tracking-[0.26em] text-[#B5657B] shadow-[0_8px_18px_-6px_rgba(74,63,56,0.20)] whitespace-nowrap">
                                    <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#C4A56D]"></span>
                                    <span>{{ $labelPeran }}</span>
                                    <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#C4A56D]"></span>
                                </span>
                            </div>
                        </div>
                    @else
                        <div class="relative mx-auto my-4 flex h-28 w-28 items-center justify-center rounded-full border-2 border-[#D2B887] bg-white/95 text-[#4A3F38] shadow-[0_16px_32px_-12px_rgba(74,63,56,0.2)]">
                            <span aria-hidden="true" class="absolute inset-2 rounded-full border border-dashed border-[#C97A8F]/60"></span>
                            <span class="blossom-serif text-4xl font-bold">{{ $inisial }}</span>
                        </div>
                    @endif

                    {{-- Tipografi Editorial Terbuka Langsung di Bawah Bingkai --}}
                    <div class="relative z-10 -mt-3 px-4 space-y-2.5">
                        <div class="space-y-1">
                            <h3 class="font-kaligrafi text-[3.35rem] sm:text-[3.65rem] leading-[1.04] text-[#4A3F38] drop-shadow-[0_2px_10px_rgba(255,255,255,0.85)]">
                                {{ $m['nama_panggilan'] }}
                            </h3>
                            <p class="blossom-serif text-[1.1rem] sm:text-[1.18rem] font-bold leading-snug text-[#5B775E]">
                                {{ $m['nama_lengkap'] }}
                            </p>
                        </div>

                        <img src="{{ $asetBlossom['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                            class="w-30 mx-auto opacity-90">

                        <div class="space-y-0.5 text-xs leading-relaxed">
                            <p class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#B5657B]">
                                {{ $labelOrangTua }}
                            </p>
                            <p class="font-semibold text-[#4A3F38] max-w-[270px] mx-auto">
                                {{ $m['ayah'] }} &amp; {{ $m['ibu'] }}
                            </p>
                        </div>

                        @if (!empty($m['instagram']))
                            <div class="pt-1.5">
                                <a href="https://instagram.com/{{ ltrim($m['instagram'], '@') }}" target="_blank" rel="noopener"
                                    class="blossom-tombol-blush blossom-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-1.5 rounded-full px-5 py-2 text-[11px] font-semibold shadow-sm transition duration-200 active:scale-95">
                                    <svg class="w-3.5 h-3.5 shrink-0 text-[#FFF4EC]" viewBox="0 0 24 24" fill="none"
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
                    <div class="relative flex items-center justify-center gap-4 py-2" aria-hidden="true">
                        <span data-gsap="garis" class="h-px w-20 bg-gradient-to-r from-transparent to-[#C4A56D]/85"></span>
                        <div data-gsap="mekar"
                            class="relative flex h-13 w-13 items-center justify-center rounded-full bg-white border border-[#D2B887]/90 shadow-[0_10px_22px_-8px_rgba(74,63,56,0.22)] ring-4 ring-[#FAF6F0]">
                            <span class="absolute inset-1 rounded-full border border-dashed border-[#C97A8F]/60"></span>
                            <span class="font-kaligrafi text-3xl text-[#C97A8F] leading-none pt-0.5">&amp;</span>
                        </div>
                        <span data-gsap="garis" class="h-px w-20 bg-gradient-to-l from-transparent to-[#C4A56D]/85"></span>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    <div data-slideshow-blossom data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
        class="relative h-76 sm:h-84 w-full overflow-hidden bg-[#F5EFE7]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Potret Taman Blossom {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                decoding="async" class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-[50%_24%]"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach

        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, rgba(245,239,231,0) 0%, rgba(245,239,231,0) 46%, rgba(245,239,231,0.58) 76%, #F5EFE7 100%);">
        </div>
    </div>
@endif

@if ($undangan->fiturAktif('hitung_mundur') && $isoTarget)
    {{-- Save The Date: Panggung Krem Marmer Cerah & Kotak Hitung Mundur Putih Mutiara --}}
    <section data-layout-countdown="blossom" x-data="{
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
        class="relative -mt-px bg-gradient-to-b from-[#F5EFE7] via-[#F2E9E1] to-[#EDE2D8] shadow-[0_-2px_0_0_#F5EFE7] text-[#4A3F38] {{ $fotoGaleriSlideshow->isNotEmpty() ? 'pt-3' : 'pt-12' }} text-center overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 76% 54% at 50% 42%, rgba(255,255,255,0.72) 0%, rgba(246,232,237,0.34) 48%, transparent 74%);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 blossom-pola-marmer"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%);"></div>

        <div class="relative z-10 max-w-md mx-auto px-5 pb-10 space-y-5">
            <img src="{{ $asetBlossom['mahkota'] }}" alt="" data-gsap="turun" loading="lazy"
                decoding="async" class="w-44 sm:w-48 mx-auto opacity-95 drop-shadow-[0_2px_8px_rgba(74,63,56,0.12)] animasi-ayun-3d">

            <div data-gsap="naik" class="space-y-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#C4A56D]/85"></span>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#648266]">
                        Menuju Hari Bahagia
                    </p>
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#C4A56D]/85"></span>
                </div>
                <h2 class="font-kaligrafi text-[2.45rem] sm:text-[2.75rem] tracking-[0.02em] text-[#4A3F38] leading-tight">
                    {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}
                </h2>
            </div>

            <div class="grid grid-cols-4 gap-2.5 sm:gap-3 pt-1">
                @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                    <div data-gsap="mekar" data-gsap-delay="{{ number_format($loop->index * 0.07, 2, '.', '') }}"
                        class="relative rounded-2xl bg-white/92 backdrop-blur-md border border-[#D2B887]/78 py-4 px-1 shadow-[0_12px_24px_-12px_rgba(74,63,56,0.18)] overflow-hidden">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-x-3 top-0 h-[1.5px] bg-gradient-to-r from-transparent via-[#C97A8F]/80 to-transparent"></span>
                        <div class="blossom-serif text-[1.95rem] sm:text-[2.2rem] font-bold leading-none text-[#4A3F38] tabular-nums"
                            x-text="{{ $var }}"
                            x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                            00</div>
                        <div class="mt-1.5 text-[8.5px] uppercase tracking-[0.2em] font-semibold text-[#C97A8F]">
                            {{ $label }}</div>
                    </div>
                @endforeach
            </div>

            <p data-gsap="teks" class="text-xs text-[#73645B] max-w-xs mx-auto leading-relaxed pt-1">
                {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Dengan penuh rasa syukur, kami mengundang Bapak/Ibu/Saudara/i untuk merayakan hari bahagia kami pada:') }}
            </p>

            @if ($googleCalUrl)
                <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-1">
                    <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                        class="blossom-tombol-blush blossom-tombol-kilau relative overflow-hidden inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs sm:text-sm font-semibold transition active:scale-95">
                        <svg class="w-4 h-4 text-[#FFF4EC]" viewBox="0 0 24 24" fill="none"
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

        {{-- Lengkungan Halus Membuka Rangkaian Acara (#FDFBF8) --}}
        <div aria-hidden="true" class="relative z-10 w-full leading-none -mb-px">
            <svg viewBox="0 0 460 38" preserveAspectRatio="none" class="block w-full h-7 sm:h-9">
                <path d="M 0,40 L 0,32 Q 230,-6 460,32 L 460,40 Z" fill="#FDFBF8" />
            </svg>
        </div>
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    {{-- Rangkaian Acara: Blossom White Garden Twin-Tile Suite (Pastel Blush Date Tile + Botanical Sage Time Tile) --}}
    <section data-layout-acara="blossom" data-acara-blossom-garden
        class="relative -mt-px bg-gradient-to-b from-[#FDFBF8] via-[#FAF6F0] to-[#F4ECE3] px-4 sm:px-5 pt-10 pb-14 text-[#4A3F38] overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 blossom-kertas-ivory"></div>

        <div class="relative z-10 max-w-md mx-auto space-y-8">
            <div class="text-center space-y-2">
                <img src="{{ $asetBlossom['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun" class="w-44 mx-auto pb-0.5">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C4A56D]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#648266]">
                        Waktu &amp; Tempat
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C4A56D]"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.45rem] sm:text-[2.75rem] tracking-[0.02em] text-[#4A3F38] leading-tight">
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
                        {{-- Lembar Kertas Belakang Miring (Blush-Champagne & Sage Pastel) --}}
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-x-3 top-5 bottom-2 rounded-[1.5rem] border border-[#D2B887]/75 shadow-[0_18px_36px_-16px_rgba(74,63,56,0.18)] {{ $loop->odd ? '-rotate-[2.4deg] bg-gradient-to-br from-[#F5E0E7] via-[#F2E6DA] to-[#E2ECE1]' : 'rotate-[2.4deg] bg-gradient-to-br from-[#E2ECE1] via-[#F2E6DA] to-[#F5E0E7]' }}">
                            <span class="absolute inset-2.5 rounded-[1.1rem] border border-dashed border-white/75"></span>
                        </div>

                        {{-- Ornamen Bunga Sudut Lengkung Organik di Sudut Kartu Surat --}}
                        <img src="{{ $asetBlossom['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                            class="pointer-events-none absolute top-2 {{ $loop->odd ? 'right-1 -scale-x-100' : 'left-1' }} z-30 w-22 opacity-92 drop-shadow-[0_4px_10px_rgba(74,63,56,0.14)]">

                        {{-- Segel Lilin Mutiara Nomor Acara di Puncak Surat --}}
                        <div aria-hidden="true"
                            class="pointer-events-none absolute top-0 left-1/2 -translate-x-1/2 z-30 flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-br from-[#FFFDF9] via-[#FAF3E8] to-[#EFE0CC] border-[1.5px] border-[#C9AE7E] shadow-[0_8px_18px_-4px_rgba(74,63,56,0.24)]">
                            <span class="absolute inset-[3px] rounded-full border border-dashed border-[#C97A8F]/65"></span>
                            <span class="blossom-serif text-xs font-bold tracking-[0.08em] text-[#4A3F38]">{{ $nomorAcara }}</span>
                        </div>

                        {{-- Lembar Surat Utama Putih Kapas (Letterpress Stationery) --}}
                        <article
                            class="relative z-20 rounded-[1.45rem] border-[1.5px] border-[#D2B887]/90 bg-[#FFFFFF] text-[#4A3F38] shadow-[0_24px_48px_-20px_rgba(74,63,56,0.22)] overflow-hidden kartu-3d {{ $loop->odd ? 'rotate-[0.6deg]' : '-rotate-[0.6deg]' }}">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-45 blossom-kertas-ivory"></div>
                            {{-- Bingkai Letterpress Ganda dengan Aksen Sudut --}}
                            <div aria-hidden="true"
                                class="pointer-events-none absolute inset-2.5 rounded-[1.05rem] border border-[#D2B887]/62">
                                <span class="absolute -top-[3px] -left-[3px] h-1.5 w-1.5 rotate-45 bg-[#C4A56D]"></span>
                                <span class="absolute -top-[3px] -right-[3px] h-1.5 w-1.5 rotate-45 bg-[#C4A56D]"></span>
                                <span class="absolute -bottom-[3px] -left-[3px] h-1.5 w-1.5 rotate-45 bg-[#C4A56D]"></span>
                                <span class="absolute -bottom-[3px] -right-[3px] h-1.5 w-1.5 rotate-45 bg-[#C4A56D]"></span>
                            </div>

                            <img src="{{ $asetBlossom['bungaPenutup'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute -bottom-4 left-1/2 -translate-x-1/2 w-[112%] max-w-none opacity-36"
                                style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.82) 52%, rgba(0,0,0,1) 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.82) 52%, rgba(0,0,0,1) 100%);">

                            <div class="relative z-10 px-6 sm:px-7 pt-9 pb-8 text-center space-y-5">
                                <div class="space-y-1.5">
                                    <p class="text-[9px] font-bold uppercase tracking-[0.34em] text-[#648266]">
                                        Rangkaian Acara {{ $nomorAcara }}
                                    </p>
                                    <h3 class="font-kaligrafi text-[2.7rem] sm:text-[3rem] leading-[1.06] text-[#4A3F38]">
                                        {{ $acara->nama_acara }}
                                    </h3>
                                    <img src="{{ $asetBlossom['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                                        decoding="async" class="w-32 mx-auto opacity-92 pt-0.5">
                                </div>

                                {{-- Tipografi Tanggal & Waktu Gaya Surat Undangan Klasik (Tanpa Blok Berat) --}}
                                <div data-gsap="mekar"
                                    class="py-3.5 border-y border-[#D2B887]/65 grid grid-cols-[1fr_auto_1fr] items-center gap-2">
                                    <div class="text-center space-y-0.5 pr-2">
                                        <p class="text-[8px] font-bold uppercase tracking-[0.24em] text-[#648266]">Hari</p>
                                        <p class="blossom-serif text-[13.5px] font-bold text-[#4A3F38] uppercase tracking-[0.06em]">
                                            {{ $hariAcara }}
                                        </p>
                                        <p class="text-[9.5px] font-semibold tracking-[0.18em] text-[#C97A8F] uppercase">
                                            {{ $bulanAcara }}
                                        </p>
                                    </div>

                                    <div class="px-4 border-x border-[#D2B887]/65 flex flex-col items-center justify-center">
                                        <span class="blossom-serif text-[2.35rem] sm:text-[2.6rem] font-bold leading-none text-[#4A3F38]"
                                            style="font-variant-numeric: lining-nums tabular-nums;">
                                            {{ $angkaTanggal }}
                                        </span>
                                        <span class="mt-0.5 text-[9.5px] font-bold tracking-[0.26em] text-[#C4A56D]">
                                            {{ $tahunAcara }}
                                        </span>
                                    </div>

                                    <div class="text-center space-y-0.5 pl-2">
                                        <p class="text-[8px] font-bold uppercase tracking-[0.24em] text-[#648266]">Pukul</p>
                                        <p class="text-[11.5px] sm:text-xs font-bold tabular-nums text-[#4A3F38] whitespace-nowrap">
                                            {{ $rentangJam }}
                                        </p>
                                        <p class="text-[9.5px] font-semibold tracking-[0.18em] text-[#C97A8F] uppercase">
                                            {{ $zonaWaktu }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Lokasi & Tombol Peta --}}
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-center gap-1.5 text-[#C97A8F]">
                                        <span aria-hidden="true" class="h-px w-6 bg-gradient-to-r from-transparent to-[#D2B887]"></span>
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                        </svg>
                                        <span aria-hidden="true" class="h-px w-6 bg-gradient-to-l from-transparent to-[#D2B887]"></span>
                                    </div>
                                    <p class="blossom-serif text-[1.22rem] sm:text-[1.32rem] font-bold leading-snug text-[#4A3F38]">
                                        {{ $acara->nama_tempat }}
                                    </p>
                                    <p class="text-xs leading-relaxed max-w-[260px] mx-auto text-[#73645B]">
                                        {{ $acara->alamat_lengkap }}
                                    </p>
                                </div>

                                @if ($acara->link_maps)
                                    <div class="pt-0.5">
                                        <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                            class="blossom-tombol-blush blossom-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-7 py-2.5 text-[11px] font-bold uppercase tracking-[0.16em] transition active:scale-95">
                                            <svg class="w-3.5 h-3.5 shrink-0 text-[#FFF4EC]"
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
            <div data-section-dress-code="blossom" data-gsap="kartu"
                class="relative max-w-md mx-auto rounded-[1.85rem] border-[1.5px] border-[#D2B887]/88 bg-gradient-to-b from-[#FFFFFF] to-[#FAF4EC] px-6 py-9 text-center text-[#4A3F38] shadow-[0_24px_48px_-20px_rgba(74,63,56,0.20)] space-y-4 overflow-hidden kartu-3d">
                <img src="{{ $asetBlossom['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -left-1 w-18 opacity-72">
                <img src="{{ $asetBlossom['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -right-1 w-18 -scale-x-100 opacity-72">

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.35rem] sm:text-[2.55rem] text-[#4A3F38] leading-tight">
                    Dress Code</h2>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 text-xs sm:text-sm text-[#73645B] leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="relative z-10 flex items-center justify-center gap-3.5 pt-2">
                        @foreach ($dressCodeWarna as $hex)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                title="{{ $hex }}"
                                class="h-11 w-11 rounded-full ring-2 ring-white shadow-[0_6px_14px_rgba(74,63,56,0.18)] border border-[#D2B887]/75"
                                style="background-color: {{ $hex }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="relative max-w-md mx-auto overflow-hidden rounded-[1.85rem] border-[1.5px] border-[#D2B887]/88 bg-gradient-to-b from-[#FFFFFF] to-[#FAF4EC] px-6 py-9 text-center text-[#4A3F38] shadow-[0_24px_48px_-20px_rgba(74,63,56,0.20)] space-y-3 kartu-3d">
                <img src="{{ $asetBlossom['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -left-1 w-16 opacity-68">
                <img src="{{ $asetBlossom['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -right-1 w-16 -scale-x-100 opacity-68">

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.35rem] sm:text-[2.55rem] text-[#4A3F38] leading-tight">
                    Live Streaming</h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="relative z-10 text-xs sm:text-sm text-[#73645B] leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-2">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="blossom-tombol-blush inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-semibold transition active:scale-95">
                        <svg class="w-4 h-4 text-[#FFF4EC] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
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
    {{-- Cerita Cinta: Alur Garis Blossom-Sage Berjalan Mengikuti Guliran --}}
    <section data-layout-cerita="blossom" data-cerita-blossom-floral
        class="relative bg-gradient-to-b from-[#FDFBF8] via-[#FAF6F0] to-[#F3EBE2] px-4 sm:px-5 pt-14 pb-16 text-[#4A3F38] overflow-hidden border-t border-[#D2B887]/75">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 blossom-kertas-ivory"></div>

        <div class="relative z-10 max-w-md mx-auto">
            <div class="text-center space-y-2 pb-7">
                <img src="{{ $asetBlossom['garland'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    data-gsap="turun" class="w-42 mx-auto opacity-95">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C4A56D]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#648266]">
                        Kisah Kami
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C4A56D]"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.45rem] sm:text-[2.75rem] text-[#4A3F38] leading-tight">
                    {{ $undangan->teksKustom('judul_cerita', 'Cerita Cinta') }}
                </h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="text-xs leading-relaxed text-[#73645B] max-w-xs mx-auto">
                    Jejak kisah kasih yang merangkai pertemuan kami hingga melangkah menuju mahligai pernikahan.
                </p>
            </div>

            <div data-alur-cerita class="relative pt-1 pb-3">
                <svg data-alur-svg aria-hidden="true" preserveAspectRatio="none"
                    class="pointer-events-none absolute inset-0 w-full h-full overflow-visible z-0">
                    <defs>
                        <linearGradient id="blossomAlurGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#D2B887" />
                            <stop offset="40%" stop-color="#C97A8F" />
                            <stop offset="75%" stop-color="#648266" />
                            <stop offset="100%" stop-color="#C4A56D" />
                        </linearGradient>
                    </defs>
                    <path data-alur-jejak fill="none" stroke="#D2B887" stroke-opacity="0.7" stroke-width="2"
                        stroke-dasharray="4 6" stroke-linecap="round" />
                    <path data-alur-pendar fill="none" stroke="#F6DCE4" stroke-opacity="0.75" stroke-width="7"
                        stroke-linecap="round" />
                    <path data-alur-garis fill="none" stroke="url(#blossomAlurGrad)" stroke-width="2.75"
                        stroke-linecap="round" />
                </svg>

                <div data-alur-penanda aria-hidden="true"
                    class="pointer-events-none absolute top-0 left-0 z-30 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300">
                    <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#F6DCE4]/90"></span>
                    <span
                        class="relative h-3 w-3 rotate-45 rounded-[2px] bg-white border-2 border-[#C97A8F] shadow-[0_0_16px_rgba(201,122,143,0.82)]"></span>
                </div>

                <div class="relative z-10 flex justify-center mb-9">
                    <span data-alur-mulai aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#C97A8F] border-2 border-white shadow-[0_0_0_5px_rgba(246,220,228,0.65)]">
                        <span class="h-1.5 w-1.5 rotate-45 bg-white"></span>
                    </span>
                </div>

                @php
                    $romawiBlossom = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
                @endphp

                <div class="relative z-10 space-y-10">
                    @foreach ($ceritaList as $idx => $bab)
                        @php
                            $sisiKiri = $idx % 2 === 0;
                            $romawi = $romawiBlossom[$idx] ?? (string) ($idx + 1);
                            $urlFotoBab = !$tanpaFoto ? \App\Support\MediaPublik::url($bab['foto'] ?? null) : null;
                            $keteranganModal = trim(($bab['judul'] ?? 'Cerita Cinta') . (!empty($bab['tanggal']) ? ' — ' . $bab['tanggal'] : ''));
                        @endphp

                        <div data-alur-bab
                            class="relative flex items-center {{ $sisiKiri ? 'pl-11 pr-1' : 'pr-11 pl-1' }}">
                            <div data-alur-titik aria-hidden="true"
                                class="alur-titik absolute top-11 {{ $sisiKiri ? 'left-0' : 'right-0' }} z-20 flex h-9 w-9 items-center justify-center rounded-full bg-white border-2 border-[#C97A8F] ring-2 ring-[#FAF6F0] text-[#4A3F38] blossom-serif text-xs font-bold shadow-md transition-all duration-500">
                                <span aria-hidden="true" class="pointer-events-none absolute inset-[2px] rounded-full border border-dashed border-[#C4A56D]/65"></span>
                                <span class="relative z-10">{{ $romawi }}</span>
                            </div>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-[61px] {{ $sisiKiri ? 'left-9 bg-gradient-to-r' : 'right-9 bg-gradient-to-l' }} z-10 h-[1.5px] w-2.5 from-[#C97A8F] to-[#D2B887]/60"></span>

                            <div class="relative w-full">
                                <div aria-hidden="true"
                                    class="pointer-events-none absolute inset-0 rounded-[1.5rem] bg-gradient-to-br from-[#F3E2D2]/85 via-[#EED6DD]/68 to-[#D8E2D6]/60 border border-[#D2B887]/60 {{ $sisiKiri ? 'rotate-[1.8deg] translate-x-[3px] translate-y-[4px]' : '-rotate-[1.8deg] -translate-x-[3px] translate-y-[4px]' }}"></div>

                                <article data-alur-kartu
                                    class="alur-kartu group relative w-full rounded-[1.5rem] border-[1.5px] border-[#D2B887]/88 bg-white shadow-[0_18px_36px_-16px_rgba(74,63,56,0.16)] overflow-hidden transition-all duration-500">
                                    @if ($urlFotoBab)
                                        <button type="button"
                                            @click="bukaGaleri(@js($urlFotoBab), @js($keteranganModal))"
                                            aria-label="Lihat foto {{ $bab['judul'] ?? 'Cerita Cinta' }}"
                                            class="relative block w-full aspect-[16/10] overflow-hidden bg-[#EDE4DA] cursor-pointer text-left">
                                            <img src="{{ $urlFotoBab }}" alt="{{ $bab['judul'] ?? 'Cerita Cinta' }}"
                                                loading="lazy" decoding="async"
                                                class="w-full h-full object-cover object-[50%_26%] group-hover:scale-105 transition duration-700">
                                            <span aria-hidden="true"
                                                class="pointer-events-none absolute inset-2 rounded-[0.95rem] border border-white/65"></span>
                                        </button>
                                    @else
                                        <div aria-hidden="true"
                                            class="h-2.5 w-full bg-gradient-to-r from-[#648266] via-[#D2B887] to-[#C97A8F]"></div>
                                    @endif

                                    <div class="relative z-20 {{ $urlFotoBab ? '-mt-4' : 'pt-4' }} px-4 sm:px-5 flex {{ $sisiKiri ? 'justify-start' : 'justify-end' }}">
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#D28397] via-[#BC6B81] to-[#A5586D] px-3.5 py-1 text-[9.5px] font-bold uppercase tracking-[0.18em] text-white border-[1.5px] border-white shadow-[0_6px_14px_-4px_rgba(165,88,109,0.38)]">
                                            <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#FFF4EC]"></span>
                                            <span>{{ !empty($bab['tanggal']) ? $bab['tanggal'] : 'Bab ' . $romawi }}</span>
                                        </span>
                                    </div>

                                    <div class="relative px-4 sm:px-5 pt-3 pb-5 text-left space-y-2.5 overflow-hidden">
                                        <span aria-hidden="true"
                                            class="pointer-events-none select-none absolute -bottom-3 right-3 blossom-serif text-[4.5rem] font-bold leading-none text-[#D2B887]/26">
                                            {{ $romawi }}
                                        </span>
                                        <img src="{{ $asetBlossom['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                            class="pointer-events-none absolute -bottom-1 -right-1 w-14 rotate-180 opacity-40">

                                        <div class="relative z-10 flex items-center gap-2.5">
                                            <span class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#648266]">
                                                Bab {{ $romawi }}
                                            </span>
                                            <span aria-hidden="true" class="h-px flex-1 bg-gradient-to-r from-[#D2B887] to-transparent"></span>
                                        </div>

                                        <h3 class="relative z-10 blossom-serif text-[1.18rem] sm:text-[1.28rem] font-bold text-[#4A3F38] leading-snug">
                                            {{ $bab['judul'] ?? '' }}
                                        </h3>

                                        <p class="relative z-10 border-l-[2.5px] border-[#C97A8F] pl-3 text-xs leading-[1.7] text-[#73645B]">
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
                        class="alur-akhir flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-[#D28397] to-[#B5657B] border-2 border-white text-white shadow-md transition-all duration-500">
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
    {{-- Galeri 10 Foto: Panggung Krem Marmer Cerah & Bingkai Foto Putih Mutiara --}}
    <section data-layout-galeri="blossom"
        class="relative bg-gradient-to-b from-[#F5EFE7] via-[#F1E8DF] to-[#EBE0D5] px-4 sm:px-5 pt-14 pb-16 text-[#4A3F38] overflow-hidden border-t border-[#D2B887]/75">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-68 blossom-pola-marmer"></div>
        <img src="{{ $asetBlossom['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute -top-1 -left-1 w-24 opacity-76">
        <img src="{{ $asetBlossom['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute -top-1 -right-1 w-24 -scale-x-100 opacity-76">

        <div class="relative z-10 max-w-md mx-auto space-y-7">
            <div class="text-center space-y-2">
                <img src="{{ $asetBlossom['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    data-gsap="turun" class="w-40 mx-auto opacity-95">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C4A56D]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#648266]">
                        Our Moments
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C4A56D]"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.45rem] sm:text-[2.75rem] text-[#4A3F38] leading-tight">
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
                        class="group relative overflow-hidden rounded-2xl border-2 border-white ring-1 ring-[#D2B887]/75 bg-white shadow-[0_14px_28px_-12px_rgba(74,63,56,0.22)] cursor-pointer text-left {{ $adalahFotoUtama ? 'col-span-2 aspect-[16/10]' : 'aspect-[3/4]' }}">
                        <img
                            src="{{ $urlFoto }}"
                            alt="{{ $keteranganFoto }}"
                            loading="lazy"
                            decoding="async"
                            class="w-full h-full object-cover object-[50%_24%] transition duration-700 group-hover:scale-105"
                        >
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#4A3F38]/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-1.5 rounded-xl border border-white/55"></span>
                    </button>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- Mempelai: Editorial Terbuka dengan Medali Oval Ukiran Emas Songket pada Panggung Gading Songket --}}
<section data-layout-mempelai="palembang"
    class="relative -mt-px bg-gradient-to-b from-[#FBF6EC] via-[#F7EFE0] to-[#EFE2CC] px-4 sm:px-5 pt-10 pb-14 text-[#4A121C] overflow-hidden">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-82 palembang-songket-terang"></div>

    <div class="relative z-10 max-w-md mx-auto space-y-8">
        <div class="text-center space-y-2">
            <img src="{{ $asetPalembang['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                data-gsap="turun" class="w-44 mx-auto opacity-98">
            <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C89B3C]"></span>
                <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#8B1D2C]">
                    The Couple
                </p>
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C89B3C]"></span>
            </div>
            <h2 data-gsap="naik"
                class="palembang-serif text-[2rem] sm:text-[2.25rem] font-bold text-[#4A121C] leading-tight">
                {{ $undangan->teksKustom('judul_mempelai', 'Mempelai Berbahagia') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs leading-relaxed text-[#6E4A45] max-w-xs mx-auto">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan pernikahan putra-putri kami:') }}
            </p>
        </div>

        @php
            $daftarMempelaiPalembang = [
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
            @foreach ($daftarMempelaiPalembang as $m)
                @php
                    $adalahPria = $m['pria'];
                    $eyebrowInggris = $m['eyebrow'];
                    $labelPeran = $m['peran'];
                    $labelOrangTua = $m['labelOrtu'];
                    $inisial = $m['inisial'];
                    $adaFotoMempelai = !$tanpaFoto && !empty($m['foto']);
                @endphp

                <article data-gsap="{{ $adalahPria ? 'kiri' : 'kanan' }}"
                    class="relative text-center text-[#4A121C] px-2">
                    {{-- Label Peran Editorial Mengapung --}}
                    <div class="flex items-center justify-center gap-2.5 mb-2">
                        <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C89B3C]/90"></span>
                        <span class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#8B1D2C]">
                            {{ $eyebrowInggris }}
                        </span>
                        <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C89B3C]/90"></span>
                    </div>

                    @if ($adaFotoMempelai)
                        {{-- Bingkai Oval Emas Songket Mengapung Bebas Tanpa Kotak Kaku --}}
                        <div data-gsap="potret" class="relative mx-auto w-full max-w-[310px] sm:max-w-[328px] aspect-[3/4]">
                            {{-- Pendar Emas Songket & Marun Palembang di Belakang Bingkai --}}
                            <div
                                aria-hidden="true"
                                class="pointer-events-none absolute -inset-5 rounded-full"
                                style="background: radial-gradient(ellipse 68% 64% at 50% 50%, rgba(216,168,68,0.34) 0%, rgba(139,29,44,0.16) 48%, transparent 74%);"
                            ></div>

                            {{-- Garis Oval Emas Tipis Miring Sebagai Aksen Kedalaman Editorial --}}
                            <div
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-x-[17%] inset-y-[16%] rounded-full border border-[#C89B3C]/65 {{ $adalahPria ? 'rotate-[4deg]' : '-rotate-[4deg]' }}"
                            ></div>

                            <div
                                class="absolute inset-0 overflow-hidden bg-[#3B0811] shadow-[0_24px_46px_-18px_rgba(74,18,28,0.32)]"
                                style="clip-path: ellipse(28.8% 28.2% at 50% 50%); -webkit-clip-path: ellipse(28.8% 28.2% at 50% 50%);"
                            >
                                <div class="absolute inset-x-[20.5%] top-[21%] bottom-[21%] overflow-hidden">
                                    <img
                                        src="{{ $m['foto'] }}"
                                        alt="{{ $m['nama_lengkap'] }}"
                                        loading="lazy"
                                        decoding="async"
                                        class="w-full h-full object-cover object-[50%_14%] transition duration-700"
                                    >
                                </div>
                                <div
                                    aria-hidden="true"
                                    class="pointer-events-none absolute inset-x-0 bottom-[21%] h-12 bg-gradient-to-t from-[#3B0811]/30 via-transparent to-transparent"
                                ></div>
                            </div>

                            <img
                                src="{{ $asetPalembang['bingkaiMempelai'] }}"
                                alt=""
                                aria-hidden="true"
                                loading="lazy"
                                decoding="async"
                                class="pointer-events-none relative z-10 w-full h-full object-contain drop-shadow-[0_14px_24px_rgba(74,18,28,0.22)]"
                            >

                            {{-- Lencana Peran Beludru Marun & Emas Songket di Bawah Ujung Tumpal --}}
                            <div class="absolute bottom-[1%] left-1/2 -translate-x-1/2 z-20">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#5E101D] via-[#7A1626] to-[#5E101D] border border-[#E8C56E] px-4 py-1 text-[8.5px] font-bold uppercase tracking-[0.26em] text-[#F8E3A0] shadow-[0_8px_18px_-6px_rgba(59,8,17,0.45)] whitespace-nowrap">
                                    <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F4DC94]"></span>
                                    <span>{{ $labelPeran }}</span>
                                    <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F4DC94]"></span>
                                </span>
                            </div>
                        </div>
                    @else
                        <div class="relative mx-auto my-4 flex h-28 w-28 items-center justify-center rounded-full border-2 border-[#C89B3C] bg-[#4A0B15] text-[#F8E3A0] shadow-[0_16px_32px_-12px_rgba(74,18,28,0.32)]">
                            <span aria-hidden="true" class="absolute inset-2 rounded-full border border-dashed border-[#E8C56E]/70"></span>
                            <span class="palembang-serif text-4xl font-bold">{{ $inisial }}</span>
                        </div>
                    @endif

                    {{-- Tipografi Editorial Terbuka Langsung di Bawah Bingkai --}}
                    <div class="relative z-10 mt-1.5 px-4 space-y-2.5">
                        <div class="space-y-1">
                            <h3 class="font-kaligrafi text-[3.35rem] sm:text-[3.65rem] leading-[1.04] text-[#4A121C] drop-shadow-[0_2px_10px_rgba(255,253,248,0.85)]">
                                {{ $m['nama_panggilan'] }}
                            </h3>
                            <p class="palembang-serif text-[1.1rem] sm:text-[1.18rem] font-bold leading-snug text-[#8B1D2C]">
                                {{ $m['nama_lengkap'] }}
                            </p>
                        </div>

                        <img src="{{ $asetPalembang['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                            class="w-34 mx-auto opacity-95">

                        <div class="space-y-0.5 text-xs leading-relaxed">
                            <p class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#A67C2E]">
                                {{ $labelOrangTua }}
                            </p>
                            <p class="font-semibold text-[#4A121C] max-w-[270px] mx-auto">
                                {{ $m['ayah'] }} &amp; {{ $m['ibu'] }}
                            </p>
                        </div>

                        @if (!empty($m['instagram']))
                            <div class="pt-1.5">
                                <a href="https://instagram.com/{{ ltrim($m['instagram'], '@') }}" target="_blank" rel="noopener"
                                    class="palembang-tombol-marun palembang-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-1.5 rounded-full px-5 py-2 text-[11px] font-semibold shadow-sm transition duration-200 active:scale-95">
                                    <svg class="w-3.5 h-3.5 shrink-0 text-[#F8E3A0]" viewBox="0 0 24 24" fill="none"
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
                    <div class="relative flex items-center justify-center gap-4 py-2" aria-hidden="true">
                        <span data-gsap="garis" class="h-px w-20 bg-gradient-to-r from-transparent to-[#C89B3C]/90"></span>
                        <div data-gsap="mekar"
                            class="relative flex h-13 w-13 items-center justify-center rounded-full bg-gradient-to-br from-[#6B1221] to-[#3B0811] border border-[#E8C56E] shadow-[0_10px_22px_-8px_rgba(74,18,28,0.34)] ring-4 ring-[#FBF6EC]">
                            <span class="absolute inset-1 rounded-full border border-dashed border-[#F4DC94]/70"></span>
                            <span class="font-kaligrafi text-3xl text-[#F8E3A0] leading-none pt-0.5">&amp;</span>
                        </div>
                        <span data-gsap="garis" class="h-px w-20 bg-gradient-to-l from-transparent to-[#C89B3C]/90"></span>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    <div data-slideshow-palembang data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
        class="relative h-76 sm:h-84 w-full overflow-hidden bg-[#4A0B15]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Potret Adat Palembang {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                decoding="async" class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-[50%_20%]"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach

        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, rgba(74,11,21,0) 0%, rgba(74,11,21,0) 46%, rgba(74,11,21,0.62) 78%, #4A0B15 100%);">
        </div>
    </div>
@endif

@if ($undangan->fiturAktif('hitung_mundur') && $isoTarget)
    {{-- Save The Date: Panggung Beludru Marun Songket Emas & Rumah Limas --}}
    <section data-layout-countdown="palembang" x-data="{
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
        class="relative -mt-px bg-gradient-to-b from-[#4A0B15] via-[#5E101D] to-[#380710] shadow-[0_-2px_0_0_#4A0B15] text-[#FFF8E8] {{ $fotoGaleriSlideshow->isNotEmpty() ? 'pt-3' : 'pt-12' }} text-center overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 76% 54% at 50% 42%, rgba(244,220,148,0.18) 0%, rgba(139,29,44,0.16) 48%, transparent 74%);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-80 palembang-songket-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 18%, rgba(0,0,0,0.92) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 18%, rgba(0,0,0,0.92) 84%, transparent 100%);"></div>

        <div class="relative z-10 max-w-md mx-auto px-5 pb-11 space-y-5">
            <img src="{{ $asetPalembang['limas'] }}" alt="" data-gsap="turun" loading="lazy"
                decoding="async" class="w-34 sm:w-38 mx-auto opacity-96 drop-shadow-[0_6px_14px_rgba(16,2,4,0.75)] animasi-ayun-3d">

            <div data-gsap="naik" class="space-y-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#F4DC94]/85"></span>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#F4DC94]">
                        Menuju Hari Bahagia
                    </p>
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#F4DC94]/85"></span>
                </div>
                <h2 class="font-kaligrafi text-[2.45rem] sm:text-[2.75rem] tracking-[0.02em] text-[#FFFBF0] leading-tight">
                    {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}
                </h2>
            </div>

            <div class="grid grid-cols-4 gap-2.5 sm:gap-3 pt-1">
                @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                    <div data-gsap="mekar" data-gsap-delay="{{ number_format($loop->index * 0.07, 2, '.', '') }}"
                        class="relative rounded-2xl bg-[#2A050B]/85 backdrop-blur-md border border-[#E8C56E]/78 py-4 px-1 shadow-[0_12px_24px_-12px_rgba(16,2,4,0.72)] overflow-hidden">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-x-3 top-0 h-[1.5px] bg-gradient-to-r from-transparent via-[#F4DC94]/90 to-transparent"></span>
                        <div class="palembang-serif text-[1.95rem] sm:text-[2.2rem] font-bold leading-none text-[#F8E3A0] tabular-nums"
                            x-text="{{ $var }}"
                            x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                            00</div>
                        <div class="mt-1.5 text-[8.5px] uppercase tracking-[0.2em] font-semibold text-[#F5E6C8]">
                            {{ $label }}</div>
                    </div>
                @endforeach
            </div>

            <p data-gsap="teks" class="text-xs text-[#F5E6C8]/90 max-w-xs mx-auto leading-relaxed pt-1">
                {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Dengan penuh rasa syukur, kami mengundang Bapak/Ibu/Saudara/i untuk merayakan hari bahagia kami pada:') }}
            </p>

            @if ($googleCalUrl)
                <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-1">
                    <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                        class="palembang-tombol-diraja palembang-tombol-kilau relative overflow-hidden inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs sm:text-sm font-bold transition active:scale-95">
                        <svg class="w-4 h-4 text-[#360710]" viewBox="0 0 24 24" fill="none"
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

        {{-- Lis Tumpal Lengkung Emas Mengikuti Busur Transisi Membuka Rangkaian Acara (#FBF6EC) --}}
        <div aria-hidden="true" class="relative z-10 w-full leading-none -mb-px">
            <svg viewBox="0 0 460 62" preserveAspectRatio="none" class="block w-full h-14 sm:h-16">
                @for ($ti = 0; $ti < 13; $ti++)
                    @php
                        $t = 0.038 + ($ti / 12) * 0.924;
                        $tx = 460 * $t;
                        $ty = 58 - 104 * $t * (1 - $t);
                        $tang = rad2deg(atan2(-104 * (1 - 2 * $t), 460));
                    @endphp
                    <g transform="translate({{ number_format($tx, 2, '.', '') }}, {{ number_format($ty, 2, '.', '') }}) rotate({{ number_format($tang, 2, '.', '') }})">
                        <path d="M -14,0.5 L 0,-15 L 14,0.5 Z" fill="#D6A43D" fill-opacity="0.92" />
                        <path d="M -8.5,0.5 L 0,-9.5 L 8.5,0.5 Z" fill="#380710" fill-opacity="0.88" />
                        <polygon points="0,-7.6 2.6,-4.6 0,-1.6 -2.6,-4.6" fill="#F7E3A4" />
                        <circle cx="0" cy="-16.5" r="1.25" fill="#F7E3A4" />
                    </g>
                @endfor
                <path d="M 0,64 L 0,58 Q 230,6 460,58 L 460,64 Z" fill="#FBF6EC" />
                <path d="M 0,58 Q 230,6 460,58" fill="none" stroke="#E8C56E" stroke-width="2.6" />
                <path d="M 0,54.5 Q 230,2.5 460,54.5" fill="none" stroke="#F6E2A2" stroke-opacity="0.55" stroke-width="1" />
            </svg>
        </div>
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    {{-- Rangkaian Acara: Kartu Watikah Surat Berlapis Sampul Tenun Songket Marun Emas --}}
    <section data-layout-acara="palembang" data-acara-palembang-ampera
        class="relative -mt-px bg-gradient-to-b from-[#FBF6EC] via-[#F6EDE0] to-[#EFE2CC] px-4 sm:px-5 pt-10 pb-14 text-[#4A121C] overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-82 palembang-songket-terang"></div>

        <div class="relative z-10 max-w-md mx-auto space-y-8">
            <div class="text-center space-y-2">
                <img src="{{ $asetPalembang['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun" class="w-46 mx-auto pb-0.5">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C89B3C]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#8B1D2C]">
                        Waktu &amp; Tempat
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C89B3C]"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.45rem] sm:text-[2.75rem] tracking-[0.02em] text-[#4A121C] leading-tight">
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

                    {{-- Kartu Watikah Undangan Berlapis Sampul Tenun Songket Marun Emas --}}
                    <div data-gsap="{{ $loop->odd ? 'kiri' : 'kanan' }}" class="relative mx-auto px-2 pt-4 pb-2">
                        {{-- Lembar Sampul Belakang Miring: Beludru Marun Tenun Songket Emas --}}
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-x-3 top-5 bottom-2 rounded-[1.5rem] bg-gradient-to-br from-[#6B1221] via-[#4F0C17] to-[#34060E] border border-[#E8C56E]/85 shadow-[0_20px_38px_-16px_rgba(48,6,13,0.45)] overflow-hidden {{ $loop->odd ? '-rotate-[2.4deg]' : 'rotate-[2.4deg]' }}">
                            <div class="absolute inset-0 opacity-75 palembang-songket-gelap"></div>
                            <span class="absolute inset-2.5 rounded-[1.1rem] border border-dashed border-[#F4DC94]/55"></span>
                        </div>

                        {{-- Segel Lilin Beludru Marun & Emas Nomor Acara di Puncak Watikah --}}
                        <div aria-hidden="true"
                            class="pointer-events-none absolute top-0 left-1/2 -translate-x-1/2 z-30 flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-br from-[#7A1626] via-[#590E1B] to-[#380710] border-[1.5px] border-[#F4DC94] shadow-[0_8px_18px_-4px_rgba(48,6,13,0.48)]">
                            <span class="absolute inset-[3px] rounded-full border border-dashed border-[#F8E3A0]/70"></span>
                            <span class="palembang-serif text-xs font-bold tracking-[0.08em] text-[#F8E3A0]">{{ $nomorAcara }}</span>
                        </div>

                        {{-- Lembar Surat Utama Gading Kapas Berlis Tumpal Songket (Letterpress Stationery) --}}
                        <article
                            class="relative z-20 rounded-[1.45rem] border-[1.5px] border-[#C89B3C]/95 bg-[#FFFDF9] text-[#4A121C] shadow-[0_24px_48px_-20px_rgba(59,8,17,0.32)] overflow-hidden kartu-3d {{ $loop->odd ? 'rotate-[0.6deg]' : '-rotate-[0.6deg]' }}">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-55 palembang-songket-terang"></div>

                            {{-- Lis Tumpal Pucuk Rebung Emas di Atas & Bawah Kartu Watikah --}}
                            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[16px] opacity-88 palembang-lis-tumpal" style="background-size: 30px 16px;"></div>
                            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-[16px] opacity-88 palembang-lis-tumpal-bawah" style="background-size: 30px 16px;"></div>

                            {{-- Bingkai Letterpress Ganda dengan Aksen Sudut Berlian Emas --}}
                            <div aria-hidden="true"
                                class="pointer-events-none absolute inset-3 rounded-[1rem] border border-[#C89B3C]/65">
                                <span class="absolute -top-[3px] -left-[3px] h-1.5 w-1.5 rotate-45 bg-[#8B1D2C]"></span>
                                <span class="absolute -top-[3px] -right-[3px] h-1.5 w-1.5 rotate-45 bg-[#8B1D2C]"></span>
                                <span class="absolute -bottom-[3px] -left-[3px] h-1.5 w-1.5 rotate-45 bg-[#8B1D2C]"></span>
                                <span class="absolute -bottom-[3px] -right-[3px] h-1.5 w-1.5 rotate-45 bg-[#8B1D2C]"></span>
                            </div>

                            {{-- Watermark Rumah Limas Palembang Halus di Dasar Kartu --}}
                            <img src="{{ $asetPalembang['limas'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute -bottom-3 left-1/2 -translate-x-1/2 w-56 opacity-[0.12]">

                            <div class="relative z-10 px-6 sm:px-7 pt-10 pb-9 text-center space-y-5">
                                <div class="space-y-1.5">
                                    <p class="text-[9px] font-bold uppercase tracking-[0.34em] text-[#A67C2E]">
                                        Rangkaian Acara {{ $nomorAcara }}
                                    </p>
                                    <h3 class="font-kaligrafi text-[2.7rem] sm:text-[3rem] leading-[1.06] text-[#4A121C]">
                                        {{ $acara->nama_acara }}
                                    </h3>
                                    <img src="{{ $asetPalembang['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                                        decoding="async" class="w-36 mx-auto opacity-96 pt-0.5">
                                </div>

                                {{-- Tipografi Tanggal & Waktu Gaya Watikah Klasik --}}
                                <div data-gsap="mekar"
                                    class="py-3.5 border-y border-[#C89B3C]/70 grid grid-cols-[1fr_auto_1fr] items-center gap-2">
                                    <div class="text-center space-y-0.5 pr-2">
                                        <p class="text-[8px] font-bold uppercase tracking-[0.24em] text-[#A67C2E]">Hari</p>
                                        <p class="palembang-serif text-[13.5px] font-bold text-[#4A121C] uppercase tracking-[0.06em]">
                                            {{ $hariAcara }}
                                        </p>
                                        <p class="text-[9.5px] font-semibold tracking-[0.18em] text-[#8B1D2C] uppercase">
                                            {{ $bulanAcara }}
                                        </p>
                                    </div>

                                    <div class="px-4 border-x border-[#C89B3C]/70 flex flex-col items-center justify-center">
                                        <span class="palembang-serif text-[2.35rem] sm:text-[2.6rem] font-bold leading-none text-[#4A121C]"
                                            style="font-variant-numeric: lining-nums tabular-nums;">
                                            {{ $angkaTanggal }}
                                        </span>
                                        <span class="mt-0.5 text-[9.5px] font-bold tracking-[0.26em] text-[#A67C2E]">
                                            {{ $tahunAcara }}
                                        </span>
                                    </div>

                                    <div class="text-center space-y-0.5 pl-2">
                                        <p class="text-[8px] font-bold uppercase tracking-[0.24em] text-[#A67C2E]">Pukul</p>
                                        <p class="text-[11.5px] sm:text-xs font-bold tabular-nums text-[#4A121C] whitespace-nowrap">
                                            {{ $rentangJam }}
                                        </p>
                                        <p class="text-[9.5px] font-semibold tracking-[0.18em] text-[#8B1D2C] uppercase">
                                            {{ $zonaWaktu }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Lokasi & Tombol Peta --}}
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-center gap-1.5 text-[#8B1D2C]">
                                        <span aria-hidden="true" class="h-px w-6 bg-gradient-to-r from-transparent to-[#C89B3C]"></span>
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                        </svg>
                                        <span aria-hidden="true" class="h-px w-6 bg-gradient-to-l from-transparent to-[#C89B3C]"></span>
                                    </div>
                                    <p class="palembang-serif text-[1.22rem] sm:text-[1.32rem] font-bold leading-snug text-[#4A121C]">
                                        {{ $acara->nama_tempat }}
                                    </p>
                                    <p class="text-xs leading-relaxed max-w-[260px] mx-auto text-[#6E4A45]">
                                        {{ $acara->alamat_lengkap }}
                                    </p>
                                </div>

                                @if ($acara->link_maps)
                                    <div class="pt-0.5">
                                        <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                            class="palembang-tombol-marun palembang-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-7 py-2.5 text-[11px] font-bold uppercase tracking-[0.16em] transition active:scale-95">
                                            <svg class="w-3.5 h-3.5 shrink-0 text-[#F8E3A0]"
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
            <div data-section-dress-code="palembang" data-gsap="kartu"
                class="relative max-w-md mx-auto rounded-[1.85rem] border-[1.5px] border-[#C89B3C]/90 bg-gradient-to-b from-[#FFFDF9] to-[#F7EFE0] px-6 py-9 text-center text-[#4A121C] shadow-[0_24px_48px_-20px_rgba(48,6,13,0.30)] space-y-4 overflow-hidden kartu-3d">
                <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[16px] opacity-85 palembang-lis-tumpal" style="background-size: 30px 16px;"></div>

                <h2 data-gsap="naik"
                    class="relative z-10 pt-1 font-kaligrafi text-[2.35rem] sm:text-[2.55rem] text-[#4A121C] leading-tight">
                    Dress Code</h2>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 text-xs sm:text-sm text-[#6E4A45] leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="relative z-10 flex items-center justify-center gap-3.5 pt-2">
                        @foreach ($dressCodeWarna as $hex)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                title="{{ $hex }}"
                                class="h-11 w-11 rounded-full ring-2 ring-white shadow-[0_6px_14px_rgba(74,18,28,0.22)] border border-[#C89B3C]/85"
                                style="background-color: {{ $hex }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="relative max-w-md mx-auto overflow-hidden rounded-[1.85rem] border-[1.5px] border-[#C89B3C]/90 bg-gradient-to-b from-[#FFFDF9] to-[#F7EFE0] px-6 py-9 text-center text-[#4A121C] shadow-[0_24px_48px_-20px_rgba(48,6,13,0.30)] space-y-3 kartu-3d">
                <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[16px] opacity-85 palembang-lis-tumpal" style="background-size: 30px 16px;"></div>

                <h2 data-gsap="naik"
                    class="relative z-10 pt-1 font-kaligrafi text-[2.35rem] sm:text-[2.55rem] text-[#4A121C] leading-tight">
                    Live Streaming</h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="relative z-10 text-xs sm:text-sm text-[#6E4A45] leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-2">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="palembang-tombol-marun inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-semibold transition active:scale-95">
                        <svg class="w-4 h-4 text-[#F8E3A0] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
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
    {{-- Cerita Cinta: Alur Garis Songket Emas-Marun pada Panggung Gading Songket --}}
    <section data-layout-cerita="palembang" data-cerita-palembang-ampera
        class="relative bg-gradient-to-b from-[#FBF6EC] via-[#F6EDE0] to-[#EFE2CC] px-4 sm:px-5 pt-14 pb-16 text-[#4A121C] overflow-hidden border-t border-[#C89B3C]/78">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-82 palembang-songket-terang"></div>

        <div class="relative z-10 max-w-md mx-auto">
            <div class="text-center space-y-2 pb-7">
                <img src="{{ $asetPalembang['garland'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    data-gsap="turun" class="w-46 mx-auto opacity-96">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C89B3C]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#8B1D2C]">
                        Kisah Kami
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C89B3C]"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.45rem] sm:text-[2.75rem] text-[#4A121C] leading-tight">
                    {{ $undangan->teksKustom('judul_cerita', 'Cerita Cinta') }}
                </h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="text-xs leading-relaxed text-[#6E4A45] max-w-xs mx-auto">
                    Jejak kisah kasih yang merangkai pertemuan kami hingga melangkah menuju mahligai pernikahan.
                </p>
            </div>

            <div data-alur-cerita class="relative pt-1 pb-3">
                <svg data-alur-svg aria-hidden="true" preserveAspectRatio="none"
                    class="pointer-events-none absolute inset-0 w-full h-full overflow-visible z-0">
                    <defs>
                        <linearGradient id="palembangAlurGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#D6AE54" />
                            <stop offset="40%" stop-color="#8B1D2C" />
                            <stop offset="75%" stop-color="#5B0F1A" />
                            <stop offset="100%" stop-color="#C89B3C" />
                        </linearGradient>
                    </defs>
                    <path data-alur-jejak fill="none" stroke="#C89B3C" stroke-opacity="0.72" stroke-width="2"
                        stroke-dasharray="4 6" stroke-linecap="round" />
                    <path data-alur-pendar fill="none" stroke="#F4DFC0" stroke-opacity="0.78" stroke-width="7"
                        stroke-linecap="round" />
                    <path data-alur-garis fill="none" stroke="url(#palembangAlurGrad)" stroke-width="2.75"
                        stroke-linecap="round" />
                </svg>

                <div data-alur-penanda aria-hidden="true"
                    class="pointer-events-none absolute top-0 left-0 z-30 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300">
                    <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#F4DFC0]/90"></span>
                    <span
                        class="relative h-3 w-3 rotate-45 rounded-[2px] bg-[#5B0F1A] border-2 border-[#E8C56E] shadow-[0_0_16px_rgba(200,155,60,0.85)]"></span>
                </div>

                <div class="relative z-10 flex justify-center mb-9">
                    <span data-alur-mulai aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#6B1120] border-2 border-[#F4DC94] shadow-[0_0_0_5px_rgba(232,197,110,0.45)]">
                        <span class="h-1.5 w-1.5 rotate-45 bg-[#F8E3A0]"></span>
                    </span>
                </div>

                @php
                    $romawiPalembang = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
                @endphp

                <div class="relative z-10 space-y-10">
                    @foreach ($ceritaList as $idx => $bab)
                        @php
                            $sisiKiri = $idx % 2 === 0;
                            $romawi = $romawiPalembang[$idx] ?? (string) ($idx + 1);
                            $urlFotoBab = !$tanpaFoto ? \App\Support\MediaPublik::url($bab['foto'] ?? null) : null;
                            $keteranganModal = trim(($bab['judul'] ?? 'Cerita Cinta') . (!empty($bab['tanggal']) ? ' — ' . $bab['tanggal'] : ''));
                        @endphp

                        <div data-alur-bab
                            class="relative flex items-center {{ $sisiKiri ? 'pl-11 pr-1' : 'pr-11 pl-1' }}">
                            <div data-alur-titik aria-hidden="true"
                                class="alur-titik absolute top-11 {{ $sisiKiri ? 'left-0' : 'right-0' }} z-20 flex h-9 w-9 items-center justify-center rounded-full bg-[#FFFDF9] border-2 border-[#8B1D2C] ring-2 ring-[#FBF6EC] text-[#4A121C] palembang-serif text-xs font-bold shadow-md transition-all duration-500">
                                <span aria-hidden="true" class="pointer-events-none absolute inset-[2px] rounded-full border border-dashed border-[#C89B3C]/70"></span>
                                <span class="relative z-10">{{ $romawi }}</span>
                            </div>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-[61px] {{ $sisiKiri ? 'left-9 bg-gradient-to-r' : 'right-9 bg-gradient-to-l' }} z-10 h-[1.5px] w-2.5 from-[#8B1D2C] to-[#C89B3C]/65"></span>

                            <div class="relative w-full">
                                <div aria-hidden="true"
                                    class="pointer-events-none absolute inset-0 rounded-[1.5rem] bg-gradient-to-br from-[#6B1221] via-[#4F0C17] to-[#34060E] border border-[#E8C56E]/75 {{ $sisiKiri ? 'rotate-[1.8deg] translate-x-[3px] translate-y-[4px]' : '-rotate-[1.8deg] -translate-x-[3px] translate-y-[4px]' }}"></div>

                                <article data-alur-kartu
                                    class="alur-kartu group relative w-full rounded-[1.5rem] border-[1.5px] border-[#C89B3C]/92 bg-[#FFFDF9] shadow-[0_18px_36px_-16px_rgba(74,18,28,0.22)] overflow-hidden transition-all duration-500">
                                    @if ($urlFotoBab)
                                        <button type="button"
                                            @click="bukaGaleri(@js($urlFotoBab), @js($keteranganModal))"
                                            aria-label="Lihat foto {{ $bab['judul'] ?? 'Cerita Cinta' }}"
                                            class="relative block w-full aspect-[16/10] overflow-hidden bg-[#3B0811] cursor-pointer text-left">
                                            <img src="{{ $urlFotoBab }}" alt="{{ $bab['judul'] ?? 'Cerita Cinta' }}"
                                                loading="lazy" decoding="async"
                                                class="w-full h-full object-cover object-[50%_20%] group-hover:scale-105 transition duration-700">
                                            <span aria-hidden="true"
                                                class="pointer-events-none absolute inset-2 rounded-[0.95rem] border border-[#F4DC94]/65"></span>
                                        </button>
                                    @else
                                        <div aria-hidden="true" class="h-3.5 w-full palembang-lis-tumpal" style="background-size: 28px 14px;"></div>
                                    @endif

                                    <div class="relative z-20 {{ $urlFotoBab ? '-mt-4' : 'pt-4' }} px-4 sm:px-5 flex {{ $sisiKiri ? 'justify-start' : 'justify-end' }}">
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#8F1B2B] via-[#6B1120] to-[#4B0A15] px-3.5 py-1 text-[9.5px] font-bold uppercase tracking-[0.18em] text-[#F8E3A0] border-[1.5px] border-[#E8C56E] shadow-[0_6px_14px_-4px_rgba(75,10,21,0.45)]">
                                            <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F8E3A0]"></span>
                                            <span>{{ !empty($bab['tanggal']) ? $bab['tanggal'] : 'Bab ' . $romawi }}</span>
                                        </span>
                                    </div>

                                    <div class="relative px-4 sm:px-5 pt-3 pb-5 text-left space-y-2.5 overflow-hidden">
                                        <span aria-hidden="true"
                                            class="pointer-events-none select-none absolute -bottom-3 right-3 palembang-serif text-[4.5rem] font-bold leading-none text-[#C89B3C]/22">
                                            {{ $romawi }}
                                        </span>

                                        <div class="relative z-10 flex items-center gap-2.5">
                                            <span class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#A67C2E]">
                                                Bab {{ $romawi }}
                                            </span>
                                            <span aria-hidden="true" class="h-px flex-1 bg-gradient-to-r from-[#C89B3C] to-transparent"></span>
                                        </div>

                                        <h3 class="relative z-10 palembang-serif text-[1.18rem] sm:text-[1.28rem] font-bold text-[#4A121C] leading-snug">
                                            {{ $bab['judul'] ?? '' }}
                                        </h3>

                                        <p class="relative z-10 border-l-[2.5px] border-[#8B1D2C] pl-3 text-xs leading-[1.7] text-[#6E4A45]">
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
                        class="alur-akhir flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-[#8F1B2B] to-[#4B0A15] border-2 border-[#E8C56E] text-[#F8E3A0] shadow-md transition-all duration-500">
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
    {{-- Galeri 10 Foto: Panggung Beludru Marun Songket Emas & Bingkai Foto Emas Diraja --}}
    <section data-layout-galeri="palembang"
        class="relative bg-gradient-to-b from-[#4A0B15] via-[#5E101D] to-[#36070F] px-4 sm:px-5 pt-14 pb-16 text-[#FFF8E8] overflow-hidden border-y border-[#E8C56E]/60">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-82 palembang-songket-gelap"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[22px] z-10 palembang-lis-tumpal"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-[22px] z-10 palembang-lis-tumpal-bawah"></div>

        <div class="relative z-10 max-w-md mx-auto space-y-7 pt-2">
            <div class="text-center space-y-2">
                <img src="{{ $asetPalembang['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    data-gsap="turun" class="w-44 mx-auto opacity-96 drop-shadow-[0_4px_12px_rgba(16,2,4,0.75)]">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#F4DC94]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#F4DC94]">
                        Our Moments
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#F4DC94]"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.45rem] sm:text-[2.75rem] text-[#FFFBF0] leading-tight">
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
                        class="group relative overflow-hidden rounded-2xl border-[1.5px] border-[#E8C56E]/85 ring-1 ring-[#32060D] bg-[#2A050B] shadow-[0_14px_28px_-12px_rgba(16,2,4,0.68)] cursor-pointer text-left {{ $adalahFotoUtama ? 'col-span-2 aspect-[16/10]' : 'aspect-[3/4]' }}">
                        <img
                            src="{{ $urlFoto }}"
                            alt="{{ $keteranganFoto }}"
                            loading="lazy"
                            decoding="async"
                            class="w-full h-full object-cover object-[50%_20%] transition duration-700 group-hover:scale-105"
                        >
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#32060D]/55 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-1.5 rounded-xl border border-[#F4DC94]/45"></span>
                    </button>
                @endforeach
            </div>
        </div>
    </section>
@endif

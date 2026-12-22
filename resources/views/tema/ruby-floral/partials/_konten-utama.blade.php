{{-- Mempelai: Medali Lengkung Peony Ruby + Plakat Nama Blush Ivory & Champagne Gold --}}
<section data-layout-mempelai="ruby"
    class="relative -mt-px bg-gradient-to-b from-[#FCF6F8] via-[#F9ECF0] to-[#F4DEE6] px-4 sm:px-5 pt-10 pb-14 text-[#4A1221] overflow-hidden">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-68 ruby-kertas-blush"></div>

    <div class="relative z-10 max-w-md mx-auto space-y-8">
        <div class="text-center space-y-2">
            <img src="{{ $asetRuby['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                data-gsap="turun" class="w-38 mx-auto opacity-95">
            <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C79F5B]"></span>
                <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#8B1E3B]">
                    The Couple
                </p>
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C79F5B]"></span>
            </div>
            <h2 data-gsap="naik"
                class="ruby-serif text-[2rem] sm:text-[2.25rem] font-bold text-[#4A1221] leading-tight">
                {{ $undangan->teksKustom('judul_mempelai', 'Mempelai Berbahagia') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs leading-relaxed text-[#6E3847] max-w-xs mx-auto">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan pernikahan putra-putri kami:') }}
            </p>
        </div>

        @php
            $daftarMempelaiRuby = [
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

        <div class="space-y-6">
            @foreach ($daftarMempelaiRuby as $m)
                @php
                    $adalahPria = $m['pria'];
                    $eyebrowInggris = $m['eyebrow'];
                    $labelPeran = $m['peran'];
                    $labelOrangTua = $m['labelOrtu'];
                    $inisial = $m['inisial'];
                    $adaFotoMempelai = !$tanpaFoto && !empty($m['foto']);
                @endphp

                <article data-gsap="{{ $adalahPria ? 'kiri' : 'kanan' }}"
                    class="relative rounded-[2rem] border-[1.5px] border-[#DFC28D]/88 bg-gradient-to-b from-[#FFFFFF] via-[#FFF9FB] to-[#F7E5EC] shadow-[0_28px_56px_-20px_rgba(74,18,33,0.28)] overflow-hidden kartu-3d">
                    @if ($adaFotoMempelai)
                        <div class="relative w-full overflow-hidden bg-gradient-to-b from-[#69142A] via-[#4D0D1E] to-[#2B0610] px-5 pt-5 pb-6 border-b border-[#DFC28D]/75">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-60 ruby-pola-gelap"></div>
                            <div
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-0"
                                style="background: radial-gradient(ellipse 74% 58% at 50% 54%, rgba(245,198,212,0.22) 0%, rgba(125,27,53,0.18) 46%, rgba(38,5,14,0.68) 100%);"
                            ></div>

                            <div aria-hidden="true"
                                class="pointer-events-none absolute inset-3 rounded-t-[1.45rem] rounded-b-[1rem] border border-[#F3DFB4]/45 z-10">
                            </div>

                            <img src="{{ $asetRuby['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                class="pointer-events-none absolute -top-1 -left-1 z-20 w-20 opacity-88 drop-shadow-[0_4px_10px_rgba(32,4,12,0.52)]">
                            <img src="{{ $asetRuby['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                class="pointer-events-none absolute -top-1 -right-1 z-20 w-20 -scale-x-100 opacity-88 drop-shadow-[0_4px_10px_rgba(32,4,12,0.52)]">

                            <div class="relative z-20 flex justify-center mb-1">
                                <span
                                    class="inline-flex items-center gap-2 rounded-full bg-[#360815]/82 backdrop-blur-md border border-[#F3DFB4]/70 px-4 py-1 text-[9px] font-bold uppercase tracking-[0.28em] text-[#F3DFB4] shadow-md">
                                    <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F3DFB4]"></span>
                                    <span>{{ $eyebrowInggris }}</span>
                                    <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F3DFB4]"></span>
                                </span>
                            </div>

                            {{-- Cameo Oval Champagne Emas & Peony Ruby (Sama Seperti Sampul) --}}
                            <div data-gsap="potret" class="relative z-20 mx-auto w-full max-w-[278px] sm:max-w-[292px] aspect-[3/4]">
                                <div
                                    aria-hidden="true"
                                    class="pointer-events-none absolute -inset-3 rounded-full"
                                    style="background: radial-gradient(ellipse at center, rgba(245,198,212,0.30) 0%, rgba(243,223,180,0.14) 52%, transparent 74%);"
                                ></div>

                                <div
                                    class="absolute inset-0 overflow-hidden bg-[#3B0917] shadow-[0_22px_44px_-10px_rgba(24,3,9,0.86)]"
                                    style="clip-path: ellipse(36% 38% at 50% 50%); -webkit-clip-path: ellipse(36% 38% at 50% 50%);"
                                >
                                    <div class="absolute inset-x-[12%] top-[10%] bottom-[10%] overflow-hidden">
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
                                        class="pointer-events-none absolute inset-x-0 bottom-[10%] h-16 bg-gradient-to-t from-[#3B0917]/58 via-[#3B0917]/12 to-transparent"
                                    ></div>
                                </div>

                                <img
                                    src="{{ $asetRuby['bingkaiMempelai'] }}"
                                    alt=""
                                    aria-hidden="true"
                                    loading="lazy"
                                    decoding="async"
                                    class="pointer-events-none relative z-10 w-full h-full object-contain drop-shadow-[0_14px_26px_rgba(24,3,9,0.68)]"
                                >
                            </div>
                        </div>
                    @else
                        <div class="relative bg-gradient-to-b from-[#69142A] via-[#4D0D1E] to-[#360815] px-6 pt-8 pb-7 text-center text-[#FFF8FA] overflow-hidden space-y-3">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-50 ruby-pola-gelap"></div>
                            <span class="relative z-10 inline-flex items-center gap-2 rounded-full bg-white/12 border border-[#F3DFB4]/65 px-3.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.28em] text-[#F3DFB4]">
                                {{ $eyebrowInggris }}
                            </span>
                            <div class="relative z-10 mx-auto flex h-24 w-24 items-center justify-center rounded-full border-2 border-[#F3DFB4] bg-[#360815]/80 text-[#F3DFB4] shadow-lg">
                                <span class="ruby-serif text-4xl font-bold">{{ $inisial }}</span>
                            </div>
                        </div>
                    @endif

                    <div class="relative z-20 -mt-4 flex justify-center">
                        <div class="rounded-full bg-[#FFF9FB] border border-[#DFC28D]/85 px-4 py-1 shadow-[0_8px_18px_-6px_rgba(74,18,33,0.28)]">
                            <img src="{{ $asetRuby['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                class="w-26 mx-auto opacity-95">
                        </div>
                    </div>

                    <div class="relative z-10 px-6 sm:px-7 pt-3.5 pb-8 text-center text-[#4A1221] overflow-hidden space-y-3">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-48 ruby-kertas-blush"></div>
                        <img src="{{ $asetRuby['bungaPenutup'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute -bottom-5 left-1/2 -translate-x-1/2 w-[112%] max-w-none opacity-24"
                            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.82) 55%, rgba(0,0,0,1) 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.82) 55%, rgba(0,0,0,1) 100%);">

                        <div class="relative z-10 space-y-1">
                            <p class="text-[9.5px] font-bold uppercase tracking-[0.32em] text-[#9E2A48]">
                                {{ $labelPeran }}
                            </p>
                            <h3 class="font-kaligrafi text-[3rem] sm:text-[3.3rem] leading-[1.06] text-[#4A1221]">
                                {{ $m['nama_panggilan'] }}
                            </h3>
                            <p class="ruby-serif text-[1.08rem] sm:text-[1.15rem] font-bold leading-snug text-[#6E1830] pt-0.5">
                                {{ $m['nama_lengkap'] }}
                            </p>

                            <div aria-hidden="true" class="flex items-center justify-center gap-2.5 px-12 pt-1.5">
                                <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C79F5B]/80"></span>
                                <span class="h-1.5 w-1.5 rotate-45 bg-[#9E2A48]"></span>
                                <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C79F5B]/80"></span>
                            </div>
                        </div>

                        <div class="relative z-10 space-y-0.5 text-xs leading-relaxed">
                            <p class="text-[9px] font-bold uppercase tracking-[0.24em] text-[#8B1E3B]">
                                {{ $labelOrangTua }}
                            </p>
                            <p class="font-semibold text-[#4A1221]">
                                {{ $m['ayah'] }} &amp; {{ $m['ibu'] }}
                            </p>
                        </div>

                        @if (!empty($m['instagram']))
                            <div class="relative z-10 pt-1">
                                <a href="https://instagram.com/{{ ltrim($m['instagram'], '@') }}" target="_blank" rel="noopener"
                                    class="ruby-tombol-velvet ruby-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-1.5 rounded-full px-5 py-2 text-[11px] font-semibold shadow-sm transition duration-200 active:scale-95">
                                    <svg class="w-3.5 h-3.5 shrink-0 text-[#F3DFB4]" viewBox="0 0 24 24" fill="none"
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
                        <span data-gsap="garis" class="h-px w-16 bg-gradient-to-r from-transparent to-[#C79F5B]/85"></span>
                        <div data-gsap="mekar"
                            class="relative flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-[#8B1E3B] to-[#520D1F] border border-[#F3DFB4]/85 shadow-md ring-4 ring-[#F4DEE6]">
                            <span class="absolute inset-1 rounded-full border border-dashed border-[#F3DFB4]/65"></span>
                            <span class="font-kaligrafi text-3xl text-[#FFF8FA] leading-none pt-0.5">&amp;</span>
                        </div>
                        <span data-gsap="garis" class="h-px w-16 bg-gradient-to-l from-transparent to-[#C79F5B]/85"></span>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    <div data-slideshow-ruby data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
        class="relative h-76 sm:h-84 w-full overflow-hidden bg-[#5C1124]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Potret Taman Ruby {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                decoding="async" class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-[50%_24%]"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach

        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, rgba(92,17,36,0) 0%, rgba(92,17,36,0) 46%, rgba(92,17,36,0.48) 72%, #5C1124 100%);">
        </div>
    </div>
@endif

@if ($undangan->fiturAktif('hitung_mundur') && $isoTarget)
    {{-- Save The Date: Transisi Mulus ke Royal Ruby Velvet --}}
    <section data-layout-countdown="ruby" x-data="{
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
        class="relative -mt-px bg-gradient-to-b from-[#5C1124] via-[#4D0D1E] to-[#360815] shadow-[0_-2px_0_0_#5C1124] text-[#FFF8FA] {{ $fotoGaleriSlideshow->isNotEmpty() ? 'pt-3' : 'pt-12' }} text-center overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 76% 54% at 50% 42%, rgba(245,198,212,0.20) 0%, rgba(139,30,59,0.12) 48%, transparent 74%);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-68 ruby-pola-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%);"></div>

        <div class="relative z-10 max-w-md mx-auto px-5 pb-10 space-y-5">
            <img src="{{ $asetRuby['mahkota'] }}" alt="" data-gsap="turun" loading="lazy"
                decoding="async" class="w-42 sm:w-46 mx-auto opacity-95 drop-shadow-[0_6px_14px_rgba(24,3,9,0.52)] animasi-ayun-3d">

            <div data-gsap="naik" class="space-y-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#F3DFB4]/85"></span>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#F3DFB4]">
                        Menuju Hari Bahagia
                    </p>
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#F3DFB4]/85"></span>
                </div>
                <h2 class="font-kaligrafi text-[2.45rem] sm:text-[2.75rem] tracking-[0.02em] text-white drop-shadow-xs leading-tight">
                    {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}
                </h2>
            </div>

            <div class="grid grid-cols-4 gap-2.5 sm:gap-3 pt-1">
                @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                    <div data-gsap="mekar" data-gsap-delay="{{ number_format($loop->index * 0.07, 2, '.', '') }}"
                        class="relative rounded-2xl bg-white/[0.11] backdrop-blur-md border border-[#F3DFB4]/52 py-4 px-1 shadow-[0_14px_28px_-10px_rgba(24,3,9,0.54)] overflow-hidden">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-x-3 top-0 h-[1.5px] bg-gradient-to-r from-transparent via-[#F3DFB4] to-transparent"></span>
                        <div class="ruby-serif text-[1.95rem] sm:text-[2.2rem] font-bold leading-none text-white tabular-nums drop-shadow-xs"
                            x-text="{{ $var }}"
                            x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                            00</div>
                        <div class="mt-1.5 text-[8.5px] uppercase tracking-[0.2em] font-semibold text-[#F3DFB4]">
                            {{ $label }}</div>
                    </div>
                @endforeach
            </div>

            <p data-gsap="teks" class="text-xs text-[#FCE6EE]/92 max-w-xs mx-auto leading-relaxed pt-1">
                {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Dengan penuh rasa syukur, kami mengundang Bapak/Ibu/Saudara/i untuk merayakan hari bahagia kami pada:') }}
            </p>

            @if ($googleCalUrl)
                <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-1">
                    <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                        class="ruby-tombol-pearl ruby-tombol-kilau relative overflow-hidden inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs sm:text-sm font-semibold transition active:scale-95">
                        <svg class="w-4 h-4 text-[#8B1E3B]" viewBox="0 0 24 24" fill="none"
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

        {{-- Lengkungan Halus Membuka Rangkaian Acara (#FCF6F8) --}}
        <div aria-hidden="true" class="relative z-10 w-full leading-none -mb-px">
            <svg viewBox="0 0 460 38" preserveAspectRatio="none" class="block w-full h-7 sm:h-9">
                <path d="M 0,40 L 0,32 Q 230,-6 460,32 L 460,40 Z" fill="#FCF6F8" />
            </svg>
        </div>
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    {{-- Rangkaian Acara: Royal Ruby Twin-Tile Suite (Ruby Velvet Date Tile + Rose-Gold Time Tile) --}}
    <section data-layout-acara="ruby" data-acara-ruby-palace
        class="relative -mt-px bg-gradient-to-b from-[#FCF6F8] via-[#F8E9EE] to-[#F3DBE3] px-4 sm:px-5 pt-10 pb-14 text-[#4A1221] overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-68 ruby-kertas-blush"></div>

        <div class="relative z-10 max-w-md mx-auto space-y-8">
            <div class="text-center space-y-2">
                <img src="{{ $asetRuby['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun" class="w-42 mx-auto pb-0.5">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C79F5B]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#8B1E3B]">
                        Waktu &amp; Tempat
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C79F5B]"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.45rem] sm:text-[2.75rem] tracking-[0.02em] text-[#4A1221] leading-tight">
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

                    <article data-gsap="{{ $loop->odd ? 'kiri' : 'kanan' }}"
                        class="relative rounded-[1.9rem] border-[1.5px] border-[#DFC28D]/90 bg-gradient-to-b from-[#FFFFFF] via-[#FFF9FB] to-[#F7E5EC] text-[#4A1221] shadow-[0_26px_54px_-20px_rgba(74,18,33,0.28)] overflow-hidden kartu-3d">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-45 ruby-kertas-blush"></div>
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-2.5 rounded-[1.45rem] border border-[#DFC28D]/55">
                        </div>

                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-[#5C1124] via-[#DFC28D] to-[#5C1124]"></div>
                        <img src="{{ $asetRuby['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" class="pointer-events-none absolute -top-1 -left-1 w-20 opacity-82">
                        <img src="{{ $asetRuby['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" class="pointer-events-none absolute -top-1 -right-1 w-20 -scale-x-100 opacity-82">

                        <img src="{{ $asetRuby['bungaPenutup'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute -bottom-5 left-1/2 -translate-x-1/2 w-[112%] max-w-none opacity-26"
                            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.8) 55%, rgba(0,0,0,1) 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.8) 55%, rgba(0,0,0,1) 100%);">

                        <div class="relative z-10 px-6 sm:px-7 pt-8 pb-8 text-center space-y-5">
                            <div class="space-y-1.5">
                                <img src="{{ $asetRuby['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                                    decoding="async" class="w-34 mx-auto opacity-95 drop-shadow-xs">

                                <div class="inline-flex items-center gap-2 rounded-full bg-[#8B1E3B]/10 border border-[#DFC28D]/80 px-3.5 py-0.5">
                                    <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#8B1E3B]"></span>
                                    <span class="text-[9px] font-bold uppercase tracking-[0.28em] text-[#7D1B35]">
                                        Acara {{ $nomorAcara }}
                                    </span>
                                    <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#8B1E3B]"></span>
                                </div>

                                <h3 class="font-kaligrafi text-[2.55rem] sm:text-[2.85rem] leading-[1.08] text-[#4A1221] pt-0.5">
                                    {{ $acara->nama_acara }}
                                </h3>
                            </div>

                            <div data-gsap="mekar" class="grid grid-cols-2 gap-3">
                                {{-- Kotak Kiri: Deep Ruby Velvet (Tanggal) --}}
                                <div
                                    class="relative rounded-2xl border border-[#F3DFB4]/68 bg-gradient-to-br from-[#7D1B35] via-[#5C1124] to-[#3B0917] px-3 py-4 text-[#FFF8FA] shadow-[0_14px_26px_-12px_rgba(59,9,23,0.56)] overflow-hidden space-y-1">
                                    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-35 ruby-pola-gelap"></div>
                                    <div class="relative z-10 flex items-center justify-center gap-1 text-[8.5px] font-bold uppercase tracking-[0.2em] text-[#F3DFB4]">
                                        <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect width="18" height="18" x="3" y="4" rx="2" />
                                            <line x1="16" x2="16" y1="2" y2="6" />
                                            <line x1="8" x2="8" y1="2" y2="6" />
                                            <line x1="3" x2="21" y1="10" y2="10" />
                                        </svg>
                                        <span>{{ $hariAcara }}</span>
                                    </div>
                                    <p class="relative z-10 ruby-serif text-[1.45rem] sm:text-[1.55rem] font-bold leading-tight text-white"
                                        style="font-variant-numeric: lining-nums tabular-nums;">
                                        {{ $angkaTanggal }} {{ $bulanAcara }}
                                    </p>
                                    <p class="relative z-10 text-[9.5px] font-semibold tracking-[0.24em] text-[#F3DFB4]">
                                        {{ $tahunAcara }}
                                    </p>
                                </div>

                                {{-- Kotak Kanan: Champagne Rose-Gold (Waktu) --}}
                                <div
                                    class="relative rounded-2xl border border-[#F3DFB4]/85 bg-gradient-to-br from-[#C79F5B] via-[#A97E3D] to-[#876028] px-3 py-4 text-[#FFFDF9] shadow-[0_14px_26px_-12px_rgba(135,96,40,0.48)] overflow-hidden space-y-1 flex flex-col justify-center">
                                    <span aria-hidden="true"
                                        class="pointer-events-none absolute inset-x-4 top-0 h-px bg-gradient-to-r from-transparent via-white/80 to-transparent"></span>
                                    <div class="relative z-10 flex items-center justify-center gap-1 text-[8.5px] font-bold uppercase tracking-[0.2em] text-[#FFF6E5]">
                                        <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9" />
                                            <polyline points="12 7 12 12 15.5 14" />
                                        </svg>
                                        <span>Pukul</span>
                                    </div>
                                    <p class="relative z-10 text-[12.5px] sm:text-[13px] font-bold tabular-nums whitespace-nowrap text-white py-0.5 drop-shadow-2xs">
                                        {{ $rentangJam }}
                                    </p>
                                    <p class="relative z-10 text-[9.5px] font-semibold uppercase tracking-[0.24em] text-[#FFF6E5]">
                                        {{ $zonaWaktu }}
                                    </p>
                                </div>
                            </div>

                            <div class="space-y-1.5 pt-1">
                                <div class="flex justify-center">
                                    <span
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-white/95 border border-[#DFC28D]/85 text-[#8B1E3B] shadow-xs">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                        </svg>
                                    </span>
                                </div>
                                <p class="ruby-serif text-[1.28rem] sm:text-[1.35rem] font-bold leading-snug text-[#4A1221] pt-0.5">
                                    {{ $acara->nama_tempat }}
                                </p>
                                <p class="text-xs leading-relaxed max-w-[268px] mx-auto text-[#6E3847]">
                                    {{ $acara->alamat_lengkap }}
                                </p>
                            </div>

                            @if ($acara->link_maps)
                                <div class="pt-1">
                                    <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                        class="ruby-tombol-velvet ruby-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-7 py-2.5 text-[11px] font-bold uppercase tracking-[0.16em] transition active:scale-95">
                                        <svg class="w-3.5 h-3.5 shrink-0 text-[#F3DFB4]"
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
            <div data-section-dress-code="ruby" data-gsap="kartu"
                class="relative max-w-md mx-auto rounded-[1.85rem] border-[1.5px] border-[#DFC28D]/88 bg-gradient-to-b from-[#FFF9FB] to-[#F7E5EC] px-6 py-9 text-center text-[#4A1221] shadow-[0_24px_48px_-20px_rgba(74,18,33,0.28)] space-y-4 overflow-hidden kartu-3d">
                <img src="{{ $asetRuby['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -left-1 w-18 opacity-62">
                <img src="{{ $asetRuby['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -right-1 w-18 -scale-x-100 opacity-62">

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.35rem] sm:text-[2.55rem] text-[#4A1221] leading-tight">
                    Dress Code</h2>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 text-xs sm:text-sm text-[#6E3847] leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="relative z-10 flex items-center justify-center gap-3.5 pt-2">
                        @foreach ($dressCodeWarna as $hex)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                title="{{ $hex }}"
                                class="h-11 w-11 rounded-full ring-2 ring-white shadow-[0_6px_14px_rgba(74,18,33,0.22)] border border-[#DFC28D]/75"
                                style="background-color: {{ $hex }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="relative max-w-md mx-auto overflow-hidden rounded-[1.85rem] border-[1.5px] border-[#DFC28D]/88 bg-gradient-to-b from-[#FFF9FB] to-[#F7E5EC] px-6 py-9 text-center text-[#4A1221] shadow-[0_24px_48px_-20px_rgba(74,18,33,0.28)] space-y-3 kartu-3d">
                <img src="{{ $asetRuby['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -left-1 w-16 opacity-58">
                <img src="{{ $asetRuby['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -right-1 w-16 -scale-x-100 opacity-58">

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.35rem] sm:text-[2.55rem] text-[#4A1221] leading-tight">
                    Live Streaming</h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="relative z-10 text-xs sm:text-sm text-[#6E3847] leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-2">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="ruby-tombol-velvet inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-semibold transition active:scale-95">
                        <svg class="w-4 h-4 text-[#F3DFB4] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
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
    {{-- Cerita Cinta: Alur Garis Ruby-Gold Berjalan Mengikuti Guliran --}}
    <section data-layout-cerita="ruby" data-cerita-ruby-floral
        class="relative bg-gradient-to-b from-[#FFF9FB] via-[#F9ECF0] to-[#F3DBE3] px-4 sm:px-5 pt-14 pb-16 text-[#4A1221] overflow-hidden border-t border-[#DFC28D]/75">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-68 ruby-kertas-blush"></div>

        <div class="relative z-10 max-w-md mx-auto">
            <div class="text-center space-y-2 pb-7">
                <img src="{{ $asetRuby['garland'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    data-gsap="turun" class="w-40 mx-auto opacity-95">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C79F5B]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#8B1E3B]">
                        Kisah Kami
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C79F5B]"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.45rem] sm:text-[2.75rem] text-[#4A1221] leading-tight">
                    {{ $undangan->teksKustom('judul_cerita', 'Cerita Cinta') }}
                </h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="text-xs leading-relaxed text-[#6E3847] max-w-xs mx-auto">
                    Jejak kisah kasih yang merangkai pertemuan kami hingga melangkah menuju mahligai pernikahan.
                </p>
            </div>

            <div data-alur-cerita class="relative pt-1 pb-3">
                <svg data-alur-svg aria-hidden="true" preserveAspectRatio="none"
                    class="pointer-events-none absolute inset-0 w-full h-full overflow-visible z-0">
                    <defs>
                        <linearGradient id="rubyAlurGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#DFC28D" />
                            <stop offset="40%" stop-color="#9E2A48" />
                            <stop offset="75%" stop-color="#5C1124" />
                            <stop offset="100%" stop-color="#C79F5B" />
                        </linearGradient>
                    </defs>
                    <path data-alur-jejak fill="none" stroke="#DFC28D" stroke-opacity="0.7" stroke-width="2"
                        stroke-dasharray="4 6" stroke-linecap="round" />
                    <path data-alur-pendar fill="none" stroke="#F5C6D4" stroke-opacity="0.65" stroke-width="7"
                        stroke-linecap="round" />
                    <path data-alur-garis fill="none" stroke="url(#rubyAlurGrad)" stroke-width="2.75"
                        stroke-linecap="round" />
                </svg>

                <div data-alur-penanda aria-hidden="true"
                    class="pointer-events-none absolute top-0 left-0 z-30 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300">
                    <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#F5C6D4]/90"></span>
                    <span
                        class="relative h-3 w-3 rotate-45 rounded-[2px] bg-[#FFF8FA] border-2 border-[#8B1E3B] shadow-[0_0_16px_rgba(139,30,59,0.85)]"></span>
                </div>

                <div class="relative z-10 flex justify-center mb-9">
                    <span data-alur-mulai aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#69142A] border-2 border-[#F3DFB4] shadow-[0_0_0_5px_rgba(245,198,212,0.5)]">
                        <span class="h-1.5 w-1.5 rotate-45 bg-[#FFF8FA]"></span>
                    </span>
                </div>

                @php
                    $romawiRuby = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
                @endphp

                <div class="relative z-10 space-y-10">
                    @foreach ($ceritaList as $idx => $bab)
                        @php
                            $sisiKiri = $idx % 2 === 0;
                            $romawi = $romawiRuby[$idx] ?? (string) ($idx + 1);
                            $urlFotoBab = !$tanpaFoto ? \App\Support\MediaPublik::url($bab['foto'] ?? null) : null;
                            $keteranganModal = trim(($bab['judul'] ?? 'Cerita Cinta') . (!empty($bab['tanggal']) ? ' — ' . $bab['tanggal'] : ''));
                        @endphp

                        <div data-alur-bab
                            class="relative flex items-center {{ $sisiKiri ? 'pl-11 pr-1' : 'pr-11 pl-1' }}">
                            <div data-alur-titik aria-hidden="true"
                                class="alur-titik absolute top-11 {{ $sisiKiri ? 'left-0' : 'right-0' }} z-20 flex h-9 w-9 items-center justify-center rounded-full bg-[#FFF9FB] border-2 border-[#8B1E3B] ring-2 ring-[#F9ECF0] text-[#4A1221] ruby-serif text-xs font-bold shadow-md transition-all duration-500">
                                <span aria-hidden="true" class="pointer-events-none absolute inset-[2px] rounded-full border border-dashed border-[#C79F5B]/65"></span>
                                <span class="relative z-10">{{ $romawi }}</span>
                            </div>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-[61px] {{ $sisiKiri ? 'left-9 bg-gradient-to-r' : 'right-9 bg-gradient-to-l' }} z-10 h-[1.5px] w-2.5 from-[#8B1E3B] to-[#DFC28D]/60"></span>

                            <div class="relative w-full">
                                <div aria-hidden="true"
                                    class="pointer-events-none absolute inset-0 rounded-[1.5rem] bg-gradient-to-br from-[#F3DFB4]/85 via-[#DFC28D]/68 to-[#9E2A48]/50 border border-[#DFC28D]/60 {{ $sisiKiri ? 'rotate-[1.8deg] translate-x-[3px] translate-y-[4px]' : '-rotate-[1.8deg] -translate-x-[3px] translate-y-[4px]' }}"></div>

                                <article data-alur-kartu
                                    class="alur-kartu group relative w-full rounded-[1.5rem] border-[1.5px] border-[#DFC28D]/90 bg-[#FFFBFD] shadow-[0_18px_36px_-16px_rgba(74,18,33,0.24)] overflow-hidden transition-all duration-500">
                                    @if ($urlFotoBab)
                                        <button type="button"
                                            @click="bukaGaleri(@js($urlFotoBab), @js($keteranganModal))"
                                            aria-label="Lihat foto {{ $bab['judul'] ?? 'Cerita Cinta' }}"
                                            class="relative block w-full aspect-[16/10] overflow-hidden bg-[#5C1124] cursor-pointer text-left">
                                            <img src="{{ $urlFotoBab }}" alt="{{ $bab['judul'] ?? 'Cerita Cinta' }}"
                                                loading="lazy" decoding="async"
                                                class="w-full h-full object-cover object-[50%_26%] group-hover:scale-105 transition duration-700">
                                            <span aria-hidden="true"
                                                class="pointer-events-none absolute inset-2 rounded-[0.95rem] border border-[#FFF8FA]/60"></span>
                                        </button>
                                    @else
                                        <div aria-hidden="true"
                                            class="h-2.5 w-full bg-gradient-to-r from-[#5C1124] via-[#DFC28D] to-[#7D1B35]"></div>
                                    @endif

                                    <div class="relative z-20 {{ $urlFotoBab ? '-mt-4' : 'pt-4' }} px-4 sm:px-5 flex {{ $sisiKiri ? 'justify-start' : 'justify-end' }}">
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#8B1E3B] via-[#69142A] to-[#4A0D1D] px-3.5 py-1 text-[9.5px] font-bold uppercase tracking-[0.18em] text-[#FFF8FA] border-[1.5px] border-[#FFFBFD] shadow-[0_6px_14px_-4px_rgba(74,18,33,0.45)]">
                                            <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F3DFB4]"></span>
                                            <span>{{ !empty($bab['tanggal']) ? $bab['tanggal'] : 'Bab ' . $romawi }}</span>
                                        </span>
                                    </div>

                                    <div class="relative px-4 sm:px-5 pt-3 pb-5 text-left space-y-2.5 overflow-hidden">
                                        <span aria-hidden="true"
                                            class="pointer-events-none select-none absolute -bottom-3 right-3 ruby-serif text-[4.5rem] font-bold leading-none text-[#DFC28D]/24">
                                            {{ $romawi }}
                                        </span>
                                        <img src="{{ $asetRuby['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                            class="pointer-events-none absolute -bottom-1 -right-1 w-14 rotate-180 opacity-32">

                                        <div class="relative z-10 flex items-center gap-2.5">
                                            <span class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#8B1E3B]">
                                                Bab {{ $romawi }}
                                            </span>
                                            <span aria-hidden="true" class="h-px flex-1 bg-gradient-to-r from-[#DFC28D] to-transparent"></span>
                                        </div>

                                        <h3 class="relative z-10 ruby-serif text-[1.18rem] sm:text-[1.28rem] font-bold text-[#4A1221] leading-snug">
                                            {{ $bab['judul'] ?? '' }}
                                        </h3>

                                        <p class="relative z-10 border-l-[2.5px] border-[#9E2A48] pl-3 text-xs leading-[1.7] text-[#6E3847]">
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
                        class="alur-akhir flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-[#9E2A48] to-[#5C1124] border-2 border-[#FFF8FA] text-white shadow-md transition-all duration-500">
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
    {{-- Galeri 10 Foto: Panggung Gelap Royal Ruby-Burgundy --}}
    <section data-layout-galeri="ruby"
        class="relative bg-gradient-to-b from-[#5C1124] via-[#4A0D1D] to-[#320712] px-4 sm:px-5 pt-14 pb-16 text-[#FFF8FA] overflow-hidden border-t border-[#F3DFB4]/50">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-62 ruby-pola-gelap"></div>
        <img src="{{ $asetRuby['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute -top-1 -left-1 w-24 opacity-50">
        <img src="{{ $asetRuby['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute -top-1 -right-1 w-24 -scale-x-100 opacity-50">

        <div class="relative z-10 max-w-md mx-auto space-y-7">
            <div class="text-center space-y-2">
                <img src="{{ $asetRuby['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    data-gsap="turun" class="w-36 mx-auto opacity-95">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#F3DFB4]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#F3DFB4]">
                        Our Moments
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#F3DFB4]"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.45rem] sm:text-[2.75rem] text-white leading-tight">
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
                        class="group relative overflow-hidden rounded-2xl border border-[#F3DFB4]/45 bg-[#360815] shadow-[0_16px_32px_-12px_rgba(20,3,8,0.72)] cursor-pointer text-left {{ $adalahFotoUtama ? 'col-span-2 aspect-[16/10]' : 'aspect-[3/4]' }}">
                        <img
                            src="{{ $urlFoto }}"
                            alt="{{ $keteranganFoto }}"
                            loading="lazy"
                            decoding="async"
                            class="w-full h-full object-cover object-[50%_24%] transition duration-700 group-hover:scale-105"
                        >
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#320712]/65 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-1.5 rounded-xl border border-[#FFF8FA]/28"></span>
                    </button>
                @endforeach
            </div>
        </div>
    </section>
@endif

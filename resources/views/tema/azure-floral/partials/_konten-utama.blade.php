{{-- Mempelai: Konservatori Porselen Embun dengan Kartu Folio Kastil Twilight Sapphire & Bingkai Lengkung Gotik --}}
<section data-layout-mempelai="azure"
    class="relative z-20 -mt-px overflow-x-clip bg-gradient-to-b from-[#F1EDF8] via-[#F8F6FB] to-[#EAE5F4] text-[#352F5C]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-75 azure-kertas-embun"></div>

    <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-1 -left-2 w-24 opacity-50 z-10">
    <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-1 -right-2 w-24 -scale-x-100 opacity-50 z-10">

    <div class="relative z-20 max-w-md mx-auto px-4 sm:px-5 pt-4 pb-14 space-y-8">
        <div class="text-center space-y-2 px-2">
            <div data-gsap="turun">
                <img src="{{ $asetAzure['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-36 mx-auto opacity-95 drop-shadow-xs">
            </div>
            <p data-gsap="mekar" class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#7365A3]">The Couple</p>
            <h2 data-gsap="naik" class="azure-serif text-[2.25rem] sm:text-[2.5rem] font-semibold text-[#352F5C] leading-tight">
                {{ $undangan->teksKustom('judul_mempelai', 'Mempelai Berbahagia') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs text-[#564D78] max-w-xs mx-auto leading-relaxed">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan pernikahan putra-putri kami:') }}
            </p>
        </div>

        @php
            $daftarMempelaiAzure = [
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

        {{-- Kartu Mempelai: Royal Castle Folio Twilight Sapphire Seragam dengan Bingkai Lengkung Gotik Perak --}}
        <div class="space-y-7">
            @foreach ($daftarMempelaiAzure as $m)
                @php
                    $adalahPria = $m['pria'];
                    $adaFotoMempelai = !$tanpaFoto && !empty($m['foto']);
                @endphp
                <article
                    class="group relative rounded-[2rem] overflow-hidden kartu-3d bg-gradient-to-b from-[#49417A] via-[#36305E] to-[#282247] text-[#F8F6FB] border border-[#D8D1EC]/65 shadow-[0_28px_56px_-18px_rgba(35,30,62,0.52)]">
                    {{-- Pola Filigree Perak Halus & Pendar Cahaya Bulan di Balik Lengkung Gotik --}}
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-65 azure-pola-gelap"></div>
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                        style="background: radial-gradient(ellipse 76% 46% at 50% 34%, rgba(214,207,232,0.22) 0%, rgba(230,184,206,0.10) 52%, transparent 78%);">
                    </div>

                    {{-- Bingkai Garis Ganda Perak dengan Berlian di Puncak & Dasar --}}
                    <div aria-hidden="true"
                        class="pointer-events-none absolute inset-2.5 rounded-[1.5rem] border border-[#D8D1EC]/38 z-10">
                        <span class="absolute -top-[3px] left-1/2 -translate-x-1/2 w-1.5 h-1.5 rotate-45 bg-[#E8B8CF]"></span>
                        <span class="absolute -bottom-[3px] left-1/2 -translate-x-1/2 w-1.5 h-1.5 rotate-45 bg-[#D8D1EC]"></span>
                    </div>

                    {{-- Ranting Sakura & Hydrangea di 4 Sudut Kartu --}}
                    <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="pointer-events-none absolute top-1 left-1 w-20 opacity-36 z-10">
                    <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="pointer-events-none absolute top-1 right-1 w-20 -scale-x-100 opacity-36 z-10">
                    <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="pointer-events-none absolute -bottom-1 -left-1 w-18 -scale-y-100 opacity-26 z-10">
                    <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="pointer-events-none absolute -bottom-1 -right-1 w-18 -scale-x-100 -scale-y-100 opacity-26 z-10">

                    <div class="relative z-20 px-4 sm:px-5 pt-6 pb-7 text-center">
                        {{-- Tajuk Editorial Mini Kastil di Puncak Kartu --}}
                        <div data-gsap="turun" class="flex items-center justify-center gap-2.5 pb-1">
                            <span aria-hidden="true"
                                class="h-px w-8 bg-gradient-to-r from-transparent to-[#D8D1EC]/75"></span>
                            <span class="text-[9px] font-bold uppercase tracking-[0.34em] text-[#EAE4F6]/92">
                                {{ $m['nomor'] }} &middot; {{ $m['labelInggris'] }}
                            </span>
                            <span aria-hidden="true"
                                class="h-px w-8 bg-gradient-to-l from-transparent to-[#D8D1EC]/75"></span>
                        </div>

                        {{-- Panggung Bingkai Lengkung Gotik Perak Diperbesar sebagai Pusat Perhatian --}}
                        <div data-gsap="potret"
                            class="relative mx-auto -my-1 w-[316px] sm:w-[334px] max-w-full aspect-[720/960] flex items-center justify-center">
                            {{-- Halo Lengkung Halus Mengikuti Siluet Gotik --}}
                            <div aria-hidden="true"
                                class="pointer-events-none absolute inset-x-[18%] top-[10%] bottom-[10%] rounded-t-[10rem] rounded-b-[1.2rem] bg-[#1D1835]/46 ring-1 ring-[#D8D1EC]/26">
                            </div>

                            {{-- Merak Perak-Periwinkle Bertengger di Sisi Bingkai --}}
                            <img src="{{ $asetAzure['merak'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                class="pointer-events-none absolute top-[14%] {{ $adalahPria ? 'right-[4%]' : 'left-[4%] -scale-x-100' }} z-30 w-12 sm:w-13 opacity-92 drop-shadow-[0_6px_12px_rgba(22,18,43,0.52)] animasi-melayang">

                            {{-- Slot Potret Lengkung Gotik Presisi (L=28.5% R=28.6% T=21.4% B=16.2%) --}}
                            <div
                                class="absolute inset-x-[27.2%] top-[20.2%] bottom-[13.6%] rounded-t-[10rem] rounded-b-[0.2rem] overflow-hidden bg-[#282247] shadow-[0_18px_36px_-10px_rgba(20,16,40,0.62)]">
                                @if ($adaFotoMempelai)
                                    <img src="{{ $m['foto'] }}" alt="{{ $m['lengkap'] }}" loading="lazy" decoding="async"
                                        class="w-full h-full object-cover object-[50%_18%] group-hover:scale-105 transition duration-700">
                                @else
                                    <div
                                        class="w-full h-full flex flex-col items-center justify-center gap-1 bg-gradient-to-b from-[#534A87] via-[#1C2F52] to-[#282247] text-[#F8F6FB]">
                                        <span class="text-[8.5px] uppercase tracking-[0.28em] text-[#D8D1EC]">{{ $m['labelInggris'] }}</span>
                                        <span class="font-serif text-6xl font-bold leading-none">{{ $m['inisial'] }}</span>
                                    </div>
                                @endif
                            </div>

                            {{-- Bingkai Lengkung Gotik Perak, Hydrangea Biru & Mawar Sakura Asli --}}
                            <img src="{{ $asetAzure['bingkaiMempelai'] }}" alt="" aria-hidden="true"
                                loading="lazy" decoding="async"
                                class="pointer-events-none relative z-10 w-full h-full object-contain {{ $adalahPria ? '' : '-scale-x-100' }} drop-shadow-[0_14px_24px_rgba(20,16,40,0.44)]">
                        </div>

                        {{-- Pita Peran & Biodata Terpahat --}}
                        <div class="relative z-20 -mt-2 px-2 space-y-2.5">
                            <span aria-hidden="true"
                                class="pointer-events-none absolute -top-2 left-1/2 -translate-x-1/2 font-serif text-[5.4rem] font-bold leading-none select-none text-[#D8D1EC]/[0.07]">
                                {{ $m['inisial'] }}
                            </span>

                            <div data-gsap="mekar" class="relative z-10 flex justify-center">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full border px-4 py-1 text-[9.5px] font-bold uppercase tracking-[0.24em] shadow-sm bg-[#251F42]/90 border-[#D8D1EC]/70 text-[#EAE4F6]">
                                    <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#E8B8CF]"></span>
                                    <span>{{ $m['peran'] }}</span>
                                    <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#E8B8CF]"></span>
                                </span>
                            </div>

                            <h3 data-gsap="naik"
                                class="relative z-10 font-kaligrafi text-[3.35rem] sm:text-[3.6rem] leading-[1.02] text-white drop-shadow-[0_4px_14px_rgba(20,16,40,0.68)]">
                                {{ $m['panggilan'] }}
                            </h3>

                            <p data-gsap="teks" data-gsap-delay="0.05"
                                class="relative z-10 azure-serif text-[1.16rem] sm:text-[1.24rem] font-bold leading-snug text-[#EAE4F6]">
                                {{ $m['lengkap'] }}
                            </p>

                            <div data-gsap="garis" aria-hidden="true" class="relative z-10 flex items-center justify-center gap-2.5 py-0.5">
                                <span class="h-px w-12 bg-gradient-to-r from-transparent to-[#D8D1EC]/75"></span>
                                <span class="w-1.5 h-1.5 rotate-45 bg-[#E8B8CF]"></span>
                                <span class="h-px w-12 bg-gradient-to-l from-transparent to-[#D8D1EC]/75"></span>
                            </div>

                            <div data-gsap="teks" data-gsap-delay="0.08"
                                class="relative z-10 mx-auto max-w-[286px] rounded-2xl border px-4 py-3 space-y-0.5 bg-[#211B3C]/68 border-[#D8D1EC]/35 backdrop-blur-xs">
                                <p class="text-[9px] font-bold uppercase tracking-[0.24em] text-[#E8B8CF]">
                                    {{ $m['labelOrtu'] }}
                                </p>
                                <p class="text-xs font-medium leading-relaxed text-[#F8F6FB]/92">
                                    {{ $m['ayah'] }}@if ($m['ibu']) &amp; {{ $m['ibu'] }}@endif
                                </p>
                            </div>

                            @if ($m['instagram'])
                                <div data-gsap="mekar" data-gsap-delay="0.10" class="relative z-10 pt-1.5">
                                    <a href="https://instagram.com/{{ $m['instagram'] }}" target="_blank" rel="noopener"
                                        class="group/ig inline-flex items-center gap-1.5 rounded-full border px-4.5 py-1.5 text-[11px] font-semibold transition active:scale-95 bg-[#F8F6FB] border-[#D8D1EC] text-[#352F5C] shadow-sm hover:bg-[#D8D1EC] hover:text-[#231E3E]">
                                        <svg class="w-3.5 h-3.5 shrink-0 transition-colors text-[#7365A3] group-hover/ig:text-[#231E3E]"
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
                    </div>
                </article>

                @if ($loop->first)
                    <div class="flex items-center justify-center gap-4 py-1" aria-hidden="true">
                        <span data-gsap="garis" class="h-px w-16 bg-gradient-to-r from-transparent to-[#BCB2DC]/80"></span>
                        <div data-gsap="mekar"
                            class="relative flex h-12 w-12 items-center justify-center rounded-full bg-white border border-[#BCB2DC]/75 shadow-sm ring-4 ring-[#EEE9F6]">
                            <span class="absolute inset-1 rounded-full border border-dashed border-[#BCB2DC]/65"></span>
                            <span class="font-kaligrafi text-3xl text-[#7365A3] leading-none pt-0.5">&amp;</span>
                        </div>
                        <span data-gsap="garis" class="h-px w-16 bg-gradient-to-l from-transparent to-[#BCB2DC]/80"></span>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    <div data-slideshow-azure data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
        class="relative h-76 sm:h-84 w-full overflow-hidden bg-[#352F5C]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Potret Kastil Azure {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                decoding="async" class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-[50%_22%]"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach

        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, rgba(232,226,242,0.52) 0%, rgba(52,46,87,0) 24%, rgba(52,46,87,0.46) 62%, #352F5C 100%);">
        </div>
    </div>
@endif

@if ($undangan->fiturAktif('hitung_mundur') && $isoTarget)
    {{-- Save The Date: Transisi Mulus ke Twilight Sapphire --}}
    <section data-layout-countdown="azure" x-data="{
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
        class="relative -mt-px bg-gradient-to-b from-[#352F5C] via-[#2D2750] to-[#231E3E] shadow-[0_-2px_0_0_#352F5C] text-[#F8F6FB] {{ $fotoGaleriSlideshow->isNotEmpty() ? 'pt-3' : 'pt-12' }} text-center overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 76% 54% at 50% 42%, rgba(204,196,230,0.16) 0%, rgba(230,184,206,0.08) 46%, transparent 74%);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 azure-pola-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%);"></div>

        <div class="relative z-10 max-w-md mx-auto px-5 pb-10 space-y-5">
            <img src="{{ $asetAzure['mahkota'] }}" alt="" data-gsap="turun" loading="lazy"
                decoding="async" class="w-40 sm:w-44 mx-auto opacity-95 drop-shadow-[0_6px_14px_rgba(22,18,43,0.52)] animasi-ayun-3d">

            <div data-gsap="naik" class="space-y-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#D8D1EC]/80"></span>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#D8D1EC]">
                        Menuju Hari Bahagia
                    </p>
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#D8D1EC]/80"></span>
                </div>
                <h2 class="font-kaligrafi text-[2.35rem] sm:text-[2.65rem] tracking-[0.02em] text-white drop-shadow-xs leading-tight">
                    {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}
                </h2>
            </div>

            <div class="grid grid-cols-4 gap-2.5 sm:gap-3 pt-1">
                @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                    <div data-gsap="mekar" data-gsap-delay="{{ number_format($loop->index * 0.07, 2, '.', '') }}"
                        class="relative rounded-t-[1.75rem] rounded-b-[1.05rem] bg-white/[0.11] backdrop-blur-md border border-[#D8D1EC]/45 py-4 px-1 shadow-[0_14px_28px_-10px_rgba(22,18,43,0.52)] overflow-hidden">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-x-3 top-0 h-px bg-gradient-to-r from-transparent via-white/55 to-transparent"></span>
                        <div class="azure-serif text-[2rem] sm:text-[2.25rem] font-semibold leading-none text-white tabular-nums drop-shadow-xs"
                            x-text="{{ $var }}"
                            x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                            00</div>
                        <div class="mt-1.5 text-[8.5px] uppercase tracking-[0.2em] font-semibold text-[#EAE4F6]">
                            {{ $label }}</div>
                    </div>
                @endforeach
            </div>

            <p data-gsap="teks" class="text-xs text-[#EAE4F6]/90 max-w-xs mx-auto leading-relaxed pt-1">
                {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Dengan penuh sukacita, kami mengundang Bapak/Ibu/Saudara/i untuk berbagi kebahagiaan di hari pernikahan kami:') }}
            </p>

            @if ($googleCalUrl)
                <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-1">
                    <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                        class="azure-tombol-pearl azure-tombol-kilau relative overflow-hidden inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs sm:text-sm font-semibold transition active:scale-95">
                        <svg class="w-4 h-4 text-[#7365A3]" viewBox="0 0 24 24" fill="none"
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

        {{-- Lengkungan Halus Membuka Rangkaian Acara (#F8F6FB) --}}
        <div aria-hidden="true" class="relative z-10 w-full leading-none -mb-px">
            <svg viewBox="0 0 460 38" preserveAspectRatio="none" class="block w-full h-7 sm:h-9">
                <path d="M -2,44 L -2,32 Q 230,-6 462,32 L 462,44 Z" fill="#F8F6FB" />
            </svg>
        </div>
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    {{-- Rangkaian Acara: Kartu Plakat Kastil Twilight Sapphire Seragam --}}
    <section data-layout-acara="azure" data-acara-kastil-azure
        class="relative z-20 -mt-px bg-gradient-to-b from-[#F8F6FB] via-[#F3EFF9] to-[#ECE7F6] px-4 sm:px-5 pt-10 pb-14 text-[#352F5C] overflow-x-clip">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 azure-kertas-embun"></div>

        <div class="relative z-10 max-w-md mx-auto space-y-8">
            <div class="text-center space-y-2">
                <img src="{{ $asetAzure['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun" class="w-36 mx-auto pb-0.5">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#BCB2DC]"></span>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.34em] text-[#7365A3]">
                        Waktu &amp; Tempat
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#BCB2DC]"></span>
                </div>
                <h2 data-gsap="naik" class="font-kaligrafi text-[2.4rem] sm:text-[2.65rem] tracking-[0.02em] text-[#352F5C] leading-tight">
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

                    <article data-gsap="{{ $loop->odd ? 'kiri' : 'kanan' }}"
                        class="relative rounded-[2rem] p-3 sm:p-3.5 border border-[#D8D1EC]/75 bg-gradient-to-b from-[#4E4484] via-[#3A3268] to-[#272148] shadow-[0_26px_54px_-20px_rgba(35,30,62,0.44)] overflow-hidden kartu-3d">
                        {{-- Latar Kastil Twilight Halus pada Bingkai Luar Velvet --}}
                        <img src="{{ $asetAzure['latarHeroPolos'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-24">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-45 azure-pola-gelap"></div>
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                            style="background: radial-gradient(ellipse 80% 45% at 50% 8%, rgba(232,184,207,0.2) 0%, transparent 66%);">
                        </div>

                        {{-- Bunga Hydrangea & Mawar di Sudut Spandrel Atas Bingkai Gelap --}}
                        <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" class="pointer-events-none absolute -top-1 -left-1 z-20 w-24 opacity-92 drop-shadow-[0_4px_10px_rgba(24,18,48,0.45)]">
                        <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" class="pointer-events-none absolute -top-1 -right-1 z-20 w-24 -scale-x-100 opacity-92 drop-shadow-[0_4px_10px_rgba(24,18,48,0.45)]">

                        {{-- Jendela Lengkung Porselen Embun di Dalam Bingkai Velvet --}}
                        <div
                            class="relative z-10 rounded-t-[9.25rem] rounded-b-[1.45rem] border border-[#D8D1EC]/90 bg-gradient-to-b from-[#FFFFFF] via-[#FAF8FE] to-[#EFE9F9] px-5 sm:px-6 pt-9 pb-8 text-center text-[#352F5C] shadow-[inset_0_1px_0_rgba(255,255,255,0.9),0_14px_30px_-14px_rgba(20,15,44,0.5)] overflow-hidden">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-50 azure-kertas-embun"></div>
                            <div aria-hidden="true"
                                class="pointer-events-none absolute inset-2 rounded-t-[8.75rem] rounded-b-[1.05rem] border border-[#C6BCE3]/50">
                            </div>

                            {{-- Mekar Hydrangea Lembut di Dasar Jendela --}}
                            <img src="{{ $asetAzure['bungaPenutup'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute -bottom-5 left-1/2 -translate-x-1/2 w-[114%] max-w-none opacity-24"
                                style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.8) 55%, rgba(0,0,0,1) 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.8) 55%, rgba(0,0,0,1) 100%);">

                            <div class="relative z-10 space-y-5">
                                {{-- Mahkota & Judul Acara --}}
                                <div class="space-y-1.5">
                                    <img src="{{ $asetAzure['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                                        decoding="async" class="w-26 mx-auto opacity-95 drop-shadow-xs">

                                    <div class="flex items-center justify-center gap-2 pt-0.5">
                                        <span aria-hidden="true" class="h-px w-6 bg-gradient-to-r from-transparent to-[#B6A9D9]"></span>
                                        <span class="text-[9px] font-bold uppercase tracking-[0.3em] text-[#9A5D86]">
                                            Acara {{ $nomorAcara }}
                                        </span>
                                        <span aria-hidden="true" class="h-px w-6 bg-gradient-to-l from-transparent to-[#B6A9D9]"></span>
                                    </div>

                                    <h3 class="font-kaligrafi text-[2.45rem] sm:text-[2.7rem] leading-[1.08] text-[#352F5C] px-2">
                                        {{ $acara->nama_acara }}
                                    </h3>
                                </div>

                                {{-- Plakat Permata Jadwal Twilight-Violet --}}
                                <div data-gsap="mekar"
                                    class="relative mx-auto rounded-2xl border border-[#D8D1EC]/65 bg-gradient-to-br from-[#4D4382] via-[#3A3267] to-[#2B244E] px-4 py-3.5 text-[#F8F6FB] shadow-[0_14px_28px_-12px_rgba(38,31,72,0.52)] overflow-hidden">
                                    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-35 azure-pola-gelap"></div>
                                    <span aria-hidden="true"
                                        class="pointer-events-none absolute inset-x-6 top-0 h-px bg-gradient-to-r from-transparent via-[#E8B8CF]/80 to-transparent"></span>

                                    <div class="relative z-10 space-y-2">
                                        {{-- Baris Hari & Tanggal Penuh --}}
                                        <div class="flex items-center justify-center gap-2.5 flex-wrap">
                                            <span class="text-[9.5px] font-bold uppercase tracking-[0.22em] text-[#F0C2D8]">
                                                {{ $hariAcara }}
                                            </span>
                                            <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#D8D1EC]"></span>
                                            <span class="azure-serif text-[1.45rem] font-bold leading-none text-white"
                                                style="font-variant-numeric: lining-nums tabular-nums;">
                                                {{ $angkaTanggal }}
                                            </span>
                                            <span class="azure-serif text-[1.05rem] font-semibold tracking-[0.04em] text-[#EFEAF8]">
                                                {{ $bulanAcara }} {{ $tahunAcara }}
                                            </span>
                                        </div>

                                        {{-- Garis Pembatas Halus --}}
                                        <div aria-hidden="true" class="flex items-center justify-center gap-2">
                                            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#D8D1EC]/42"></span>
                                            <span class="h-1 w-1 rotate-45 bg-[#E8B8CF]/90"></span>
                                            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#D8D1EC]/42"></span>
                                        </div>

                                        {{-- Baris Pukul --}}
                                        <div class="inline-flex items-center justify-center gap-1.5 text-[11.5px] font-bold tabular-nums text-white">
                                            <svg class="w-3.5 h-3.5 shrink-0 text-[#E8B8CF]" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="12" cy="12" r="9" />
                                                <polyline points="12 7 12 12 15.5 14" />
                                            </svg>
                                            <span>{{ $rentangJam }}</span>
                                            <span class="text-[9.5px] font-semibold uppercase tracking-[0.18em] text-[#D8D1EC]">
                                                {{ $zonaWaktu }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Lokasi & Alamat --}}
                                <div class="space-y-1.5 pt-0.5">
                                    <div class="flex justify-center">
                                        <span
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-white/95 border border-[#C6BCE3]/75 text-[#9A5D86] shadow-xs">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                            </svg>
                                        </span>
                                    </div>
                                    <p class="azure-serif text-[1.32rem] font-bold leading-snug text-[#352F5C] pt-0.5">
                                        {{ $acara->nama_tempat }}
                                    </p>
                                    <p class="text-xs leading-relaxed max-w-[260px] mx-auto text-[#564D78]">
                                        {{ $acara->alamat_lengkap }}
                                    </p>
                                </div>

                                @if ($acara->link_maps)
                                    <div class="pt-1">
                                        <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                            class="azure-tombol-sapphire azure-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-7 py-2.5 text-[11px] font-bold uppercase tracking-[0.16em] transition active:scale-95">
                                            <svg class="w-3.5 h-3.5 shrink-0 text-[#E8B8CF]"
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
            <div data-section-dress-code="azure" data-gsap="kartu"
                class="relative max-w-md mx-auto rounded-[1.75rem] border-[2px] border-[#BCB2DC]/75 bg-[#F8F6FB] px-6 py-9 text-center text-[#352F5C] shadow-xl space-y-4 overflow-hidden kartu-3d">
                <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -left-1 w-18 opacity-55">
                <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -right-1 w-18 -scale-x-100 opacity-55">

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.25rem] sm:text-[2.45rem] text-[#352F5C] leading-tight">
                    Dress Code</h2>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 text-xs sm:text-sm text-[#564D78] leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="relative z-10 flex items-center justify-center gap-3.5 pt-2">
                        @foreach ($dressCodeWarna as $hex)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                title="{{ $hex }}"
                                class="h-11 w-11 rounded-full ring-2 ring-white shadow-[0_6px_14px_rgba(52,46,87,0.22)] border border-[#BCB2DC]/65"
                                style="background-color: {{ $hex }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="relative max-w-md mx-auto overflow-hidden rounded-[1.75rem] border-[2px] border-[#BCB2DC]/75 bg-[#F8F6FB] px-6 py-9 text-center text-[#352F5C] shadow-xl space-y-3 kartu-3d">
                <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -left-1 w-16 opacity-48">
                <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -right-1 w-16 -scale-x-100 opacity-48">

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.25rem] sm:text-[2.45rem] text-[#352F5C] leading-tight">
                    Live Streaming</h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="relative z-10 text-xs sm:text-sm text-[#564D78] leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-2">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="azure-tombol-sapphire inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-semibold transition active:scale-95">
                        <svg class="w-4 h-4 text-[#D8D1EC] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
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
    {{-- Cerita Cinta: Alur Scroll Berkelok Kiri-Kanan + Kartu Buku Porselen Embun Berbingkai Safir (Ringkas 4:3) --}}
    <section data-layout-cerita="azure" data-cerita-azure-floral
        class="relative bg-gradient-to-b from-[#F5F1FA] via-[#F9F7FC] to-[#EDE8F6] px-4 sm:px-5 py-16 text-[#352F5C] overflow-hidden border-t border-[#BCB2DC]/42">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-75 azure-kertas-embun"></div>
        <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -left-2 w-24 opacity-48">
        <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -right-2 w-24 -scale-x-100 opacity-48">
        <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-1 -left-2 w-24 -scale-y-100 opacity-38">
        <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-1 -right-2 w-24 -scale-x-100 -scale-y-100 opacity-38">

        <div class="relative z-10 max-w-[412px] mx-auto space-y-8">
            <div data-scroll-scrub class="text-center space-y-1.5 relative">
                <img src="{{ $asetAzure['merak'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-0 right-2 w-11 opacity-80 animasi-melayang">
                <img src="{{ $asetAzure['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun" class="w-36 mx-auto pb-0.5">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#BCB2DC]"></span>
                    <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#7365A3]">
                        Kisah Kami
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#BCB2DC]"></span>
                </div>
                <h2 data-gsap="naik" class="font-kaligrafi text-[2.85rem] sm:text-[3.1rem] text-[#352F5C] leading-tight">
                    {{ $undangan->teksKustom('judul_cerita', 'Cerita Cinta') }}
                </h2>
                <p data-gsap="teks" data-gsap-delay="0.06" class="text-xs text-[#564D78] max-w-xs mx-auto leading-relaxed">
                    Lembaran perjalanan singkat yang merangkai pertemuan kami hingga melangkah ke pelaminan.
                </p>
            </div>

            {{-- Jalur SVG Scroll Berjalan Berkelok Kiri-Kanan Nuansa Safir-Periwinkle-Sakura --}}
            <div data-alur-cerita class="relative pt-1 pb-3">
                <svg data-alur-svg aria-hidden="true" preserveAspectRatio="none"
                    class="pointer-events-none absolute inset-0 w-full h-full z-0 overflow-visible">
                    <defs>
                        <linearGradient id="alurAzureFloral" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#BCB2DC" />
                            <stop offset="32%" stop-color="#7365A3" />
                            <stop offset="68%" stop-color="#3C3568" />
                            <stop offset="100%" stop-color="#B36188" />
                        </linearGradient>
                    </defs>
                    <path data-alur-jejak fill="none" stroke="#BCB2DC" stroke-opacity="0.48" stroke-width="2"
                        stroke-dasharray="4 6" stroke-linecap="round" />
                    <path data-alur-pendar fill="none" stroke="#CFC7E8" stroke-opacity="0.58" stroke-width="7"
                        stroke-linecap="round" />
                    <path data-alur-garis fill="none" stroke="url(#alurAzureFloral)" stroke-width="2.75"
                        stroke-linecap="round" />
                </svg>

                {{-- Penanda Cahaya Berlian Safir Mengikuti Guliran Layar --}}
                <div data-alur-penanda aria-hidden="true"
                    class="pointer-events-none absolute top-0 left-0 z-30 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300">
                    <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#CFC7E8]/85"></span>
                    <span
                        class="relative h-3 w-3 rotate-45 rounded-[2px] bg-[#F8F6FB] border-2 border-[#7365A3] shadow-[0_0_16px_rgba(107,94,153,0.9)]"></span>
                </div>

                {{-- Titik Awal Alur di Tengah Atas --}}
                <div class="relative z-10 flex justify-center mb-9">
                    <span data-alur-mulai aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#3C3568] border-2 border-[#D8D1EC] shadow-[0_0_0_5px_rgba(184,176,212,0.3)]">
                        <span class="h-1.5 w-1.5 rotate-45 bg-[#E8B8CF]"></span>
                    </span>
                </div>

                @php
                    $romawiAzure = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
                @endphp

                {{-- Daftar Bab: Kartu Porselen Embun Ringkas 4:3 Bergantian Kiri & Kanan --}}
                <div class="relative z-10 space-y-10">
                    @foreach ($ceritaList as $idx => $cerita)
                        @php
                            $fotoCeritaUrl = !$tanpaFoto ? \App\Support\MediaPublik::url($cerita['foto'] ?? null) : null;
                            $keteranganModal = trim(($cerita['judul'] ?? 'Cerita Cinta') . (!empty($cerita['tanggal']) ? ' — ' . $cerita['tanggal'] : ''));
                            $angkaRomawi = $romawiAzure[$idx] ?? (string) ($idx + 1);
                            $sisiKiri = $idx % 2 === 0;
                        @endphp

                        <div data-alur-bab class="relative {{ $sisiKiri ? 'pl-11 sm:pl-12' : 'pr-11 sm:pr-12' }}">
                            {{-- Medali Romawi Bercincin Ganda Bergantian Kiri & Kanan --}}
                            <div data-alur-titik aria-hidden="true"
                                class="alur-titik absolute top-11 {{ $sisiKiri ? 'left-0' : 'right-0' }} z-20 flex h-9 w-9 items-center justify-center rounded-full bg-[#FFFFFF] border-2 border-[#9E92C9] ring-2 ring-[#F5F1FA] text-[11px] font-serif font-bold text-[#352F5C] shadow-md">
                                <span class="pointer-events-none absolute inset-[2px] rounded-full border border-dashed border-[#BCB2DC]/70"></span>
                                <span class="relative z-10">{{ $angkaRomawi }}</span>
                            </div>
                            {{-- Cabang Perak Menghubungkan Medali ke Kartu --}}
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-[61px] {{ $sisiKiri ? 'left-9 bg-gradient-to-r' : 'right-9 bg-gradient-to-l' }} z-10 h-[1.5px] w-2.5 sm:w-3.5 from-[#9E92C9] to-[#D8D1EC]/60"></span>

                            <article data-alur-kartu
                                class="alur-kartu group relative rounded-[1.75rem] bg-gradient-to-b from-[#FFFFFF] via-[#FAF9FD] to-[#F4F0FA] text-[#352F5C] border-[1.5px] border-[#BCB2DC]/75 shadow-[0_22px_44px_-16px_rgba(52,46,87,0.22)] overflow-hidden kartu-3d">
                                {{-- Pita Safir Tipis di Puncak Kartu --}}
                                <div aria-hidden="true"
                                    class="h-1.5 w-full bg-gradient-to-r from-[#3C3568] via-[#8577B5] to-[#E8B8CF]"></div>

                                @if ($fotoCeritaUrl)
                                    {{-- Potret Porselen Ringkas 4:3 dengan Bingkai Lengkung Lembut --}}
                                    <div class="p-2.5 pb-0">
                                        <button type="button"
                                            @click="bukaGaleri(@js($fotoCeritaUrl), @js($keteranganModal))"
                                            aria-label="Lihat foto {{ $cerita['judul'] ?? 'Cerita Cinta' }}"
                                            data-gsap="potret"
                                            class="relative block w-full aspect-[4/3] rounded-[1.25rem] overflow-hidden bg-[#352F5C] border border-[#D8D1EC]/80 cursor-pointer text-left">
                                            <div data-gsap-scrub="foto" class="relative w-full h-full">
                                                <img src="{{ $fotoCeritaUrl }}" alt="{{ $cerita['judul'] ?? 'Cerita Cinta' }}"
                                                    loading="lazy" decoding="async"
                                                    class="w-full h-full object-cover object-[50%_22%] group-hover:scale-105 transition duration-700">
                                            </div>
                                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                                style="background: linear-gradient(180deg, rgba(35,30,62,0.36) 0%, transparent 32%, transparent 66%, rgba(35,30,62,0.42) 100%);">
                                            </div>
                                            <span aria-hidden="true"
                                                class="pointer-events-none absolute inset-1.5 rounded-[0.95rem] border border-white/45"></span>

                                            {{-- Lencana Bab & Tanggal Mengapung di Tepi Atas Foto --}}
                                            <div class="pointer-events-none absolute inset-x-2.5 top-2.5 z-10 flex items-center justify-between gap-2">
                                                <span
                                                    class="inline-flex items-center gap-1.5 rounded-full bg-[#352F5C]/85 backdrop-blur-md border border-[#D8D1EC]/65 px-2.5 py-0.5 text-[8.5px] font-bold uppercase tracking-[0.22em] text-[#F8F6FB] shadow-sm">
                                                    <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#E8B8CF]"></span>
                                                    <span>Chapter {{ $angkaRomawi }}</span>
                                                </span>
                                                @if (!empty($cerita['tanggal']))
                                                    <span
                                                        class="rounded-full bg-[#FFFFFF]/95 backdrop-blur-md border border-[#BCB2DC]/80 px-2.5 py-0.5 text-[8.5px] font-bold uppercase tracking-wider text-[#352F5C] shadow-sm">
                                                        {{ $cerita['tanggal'] }}
                                                    </span>
                                                @endif
                                            </div>
                                        </button>
                                    </div>
                                @else
                                    <div
                                        class="flex items-center justify-between gap-2 bg-[#3C3568] px-5 py-2.5 text-[#F8F6FB]">
                                        <span class="inline-flex items-center gap-1.5 text-[9px] font-bold uppercase tracking-[0.26em] text-[#EAE4F6]">
                                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#E8B8CF]"></span>
                                            <span>Chapter {{ $angkaRomawi }}</span>
                                        </span>
                                        @if (!empty($cerita['tanggal']))
                                            <span
                                                class="rounded-full bg-white/95 border border-[#D8D1EC] px-2.5 py-0.5 text-[8.5px] font-bold uppercase tracking-wider text-[#352F5C]">
                                                {{ $cerita['tanggal'] }}
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                {{-- Panel Narasi Porselen Terang Bersih & Kontras Tinggi --}}
                                <div class="relative z-10 px-5 pt-4 pb-5 text-center space-y-2 overflow-hidden">
                                    <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                        decoding="async"
                                        class="pointer-events-none absolute -bottom-2 -left-2 w-12 -scale-y-100 opacity-32">
                                    <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                        decoding="async"
                                        class="pointer-events-none absolute -bottom-2 -right-2 w-12 -scale-x-100 -scale-y-100 opacity-32">

                                    <h3 data-gsap="{{ $sisiKiri ? 'kiri' : 'kanan' }}"
                                        class="relative z-10 azure-serif text-[1.35rem] sm:text-[1.45rem] font-bold text-[#352F5C] leading-snug">
                                        {{ $cerita['judul'] ?? '' }}
                                    </h3>

                                    <div data-gsap="garis" aria-hidden="true" class="relative z-10 flex items-center justify-center gap-2.5">
                                        <span class="h-px w-9 bg-gradient-to-r from-transparent to-[#9E92C9]/80"></span>
                                        <span class="w-1.5 h-1.5 rotate-45 bg-[#B36188]"></span>
                                        <span class="h-px w-9 bg-gradient-to-l from-transparent to-[#9E92C9]/80"></span>
                                    </div>

                                    <p data-gsap="teks" data-gsap-delay="0.06"
                                        class="relative z-10 text-xs text-[#564D78] leading-[1.72] max-w-[265px] mx-auto">
                                        {{ $cerita['cerita'] ?? '' }}
                                    </p>

                                    <div aria-hidden="true" class="relative z-10 pt-0.5 flex justify-center">
                                        <img src="{{ $asetAzure['garland'] }}" alt="" loading="lazy" decoding="async"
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
                        class="alur-akhir flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-b from-[#554B8A] to-[#2E2852] border-2 border-[#D8D1EC] text-[#F8F6FB] shadow-md">
                        <svg class="w-4 h-4 text-[#E8B8CF]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/92 border border-[#BCB2DC]/65 px-3.5 py-1 shadow-2xs">
                        <span class="text-[9.5px] font-bold uppercase tracking-[0.24em] text-[#3C3568]">
                            Menuju Hari Bahagia
                        </span>
                        <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#B36188]"></span>
                        <span class="font-serif text-[10px] font-bold tracking-[0.14em] text-[#7365A3]">
                            {{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    {{-- Galeri: Latar Twilight Sapphire Gelap Kontras dengan 10 Foto Proporsi Potret Lega (Setara Tema Adat) --}}
    <section data-layout-galeri="azure" data-galeri-kolase-azure
        class="relative bg-gradient-to-b from-[#322C56] via-[#443C73] to-[#231E3E] px-4 sm:px-5 py-16 text-[#F8F6FB] overflow-hidden border-y border-[#BCB2DC]/32">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 75% 48% at 50% 0%, rgba(214,207,232,0.12) 0%, transparent 65%), radial-gradient(ellipse 65% 45% at 50% 100%, rgba(230,184,206,0.10) 0%, transparent 68%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 azure-pola-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%);"></div>
        <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -left-2 w-24 opacity-28">
        <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -right-2 w-24 -scale-x-100 opacity-28">
        <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-1 -left-2 w-24 -scale-y-100 opacity-22">
        <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-1 -right-2 w-24 -scale-x-100 -scale-y-100 opacity-22">

        <div class="relative z-10 max-w-md mx-auto space-y-7">
            <div data-scroll-scrub class="text-center overflow-hidden space-y-2">
                <img src="{{ $asetAzure['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun" class="w-36 mx-auto opacity-95 drop-shadow-[0_4px_12px_rgba(22,18,43,0.42)]">
                <div data-gsap="kiri">
                    <h2 class="scroll-scrub-kiri font-kaligrafi text-[2.45rem] sm:text-[2.7rem] tracking-[0.02em] text-[#F8F6FB] leading-tight">
                        {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}
                    </h2>
                </div>
                <div data-gsap="kanan" data-gsap-delay="0.06">
                    <div class="scroll-scrub-kanan flex items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#EAE4F6]">
                        <span class="h-px w-10 bg-[#D8D1EC]/55"></span>
                        <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                        <span class="h-px w-10 bg-[#D8D1EC]/55"></span>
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
                            class="group relative block w-full overflow-hidden bg-[#231E3E] border border-[#EAE4F6]/30 shadow-[0_16px_32px_-16px_rgba(20,16,40,0.65)] cursor-pointer kartu-3d {{ $kelasKolom }}">
                            <img src="{{ $urlFotoGaleri }}"
                                alt="{{ $foto->keterangan ?: 'Galeri ' . $undangan->nama_panggilan_pria . ' & ' . $undangan->nama_panggilan_wanita }}"
                                loading="lazy" decoding="async"
                                class="block w-full h-full object-cover object-[50%_20%] group-hover:scale-105 transition duration-700">
                            @if ($foto->keterangan)
                                <span
                                    class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#231E3E]/88 via-[#231E3E]/32 to-transparent px-3 pt-7 pb-2.5 text-left text-[10.5px] font-medium text-[#F8F6FB] opacity-0 group-hover:opacity-100 transition duration-300">
                                    {{ $foto->keterangan }}
                                </span>
                            @endif
                        </button>
                    @endif
                @endforeach
            </div>

            <div data-gsap="garis"
                class="flex flex-col items-center justify-center gap-2.5 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#EAE4F6]/88">
                <div class="flex items-center justify-center gap-3">
                    <span class="h-px w-10 bg-[#D8D1EC]/45"></span>
                    <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                    <span class="h-px w-10 bg-[#D8D1EC]/45"></span>
                </div>
                <img src="{{ $asetAzure['garland'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-36 opacity-88">
            </div>
        </div>
    </section>
@endif

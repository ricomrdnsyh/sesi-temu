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

        {{-- Kartu Mempelai: Royal Gothic Gallery Card (Bingkai Luar Porselen-Perak + Relung Kaca Twilight Sapphire + Pedimen Gotik) --}}
        <div class="space-y-8">
            @foreach ($daftarMempelaiAzure as $m)
                @php
                    $adalahPria = $m['pria'];
                    $adaFotoMempelai = !$tanpaFoto && !empty($m['foto']);
                @endphp
                <article
                    class="group relative pt-4">
                    {{-- Pedimen Mahkota Gotik Runcing di Puncak Kartu --}}
                    <div aria-hidden="true" class="relative z-20 mx-auto w-[78%] -mb-px leading-none">
                        <svg viewBox="0 0 320 34" preserveAspectRatio="none" class="block w-full h-8">
                            <path d="M 0,34 C 58,32 118,14 160,2 C 202,14 262,32 320,34 Z" fill="#322C56" />
                            <path d="M 4,34 C 60,31 119,14 160,3 C 201,14 260,31 316,34" fill="none" stroke="#D8D1EC" stroke-width="1.3" opacity="0.9" />
                        </svg>
                        <div class="absolute inset-x-0 bottom-1 flex justify-center">
                            <span class="text-[8.5px] font-bold uppercase tracking-[0.34em] text-[#EAE4F6]">
                                {{ $m['nomor'] }} &middot; {{ $m['labelInggris'] }}
                            </span>
                        </div>
                    </div>

                    {{-- Badan Kartu Porselen-Perak Berbingkai Ganda --}}
                    <div
                        class="relative rounded-[1.85rem] bg-gradient-to-b from-[#FCFBFD] via-[#F7F3FB] to-[#ECE6F6] border-[1.5px] border-[#B8AED8]/90 shadow-[0_28px_58px_-18px_rgba(35,30,62,0.34)] text-[#352F5C] kartu-3d">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 rounded-[1.85rem] overflow-hidden">
                            <div class="absolute inset-0 opacity-45 azure-kertas-embun"></div>
                            <img src="{{ $asetAzure['sudut'] }}" alt="" loading="lazy" decoding="async"
                                class="absolute -bottom-2 -left-2 w-18 -scale-y-100 opacity-38">
                            <img src="{{ $asetAzure['sudut'] }}" alt="" loading="lazy" decoding="async"
                                class="absolute -bottom-2 -right-2 w-18 -scale-x-100 -scale-y-100 opacity-38">
                        </div>

                        {{-- Sudut Siku Filigree Perak di 4 Penjuru Kartu --}}
                        <span aria-hidden="true" class="pointer-events-none absolute top-2.5 left-2.5 h-4 w-4 border-t-[1.5px] border-l-[1.5px] border-[#9486C2]/70 rounded-tl-lg z-20"></span>
                        <span aria-hidden="true" class="pointer-events-none absolute top-2.5 right-2.5 h-4 w-4 border-t-[1.5px] border-r-[1.5px] border-[#9486C2]/70 rounded-tr-lg z-20"></span>
                        <span aria-hidden="true" class="pointer-events-none absolute bottom-2.5 left-2.5 h-4 w-4 border-b-[1.5px] border-l-[1.5px] border-[#9486C2]/70 rounded-bl-lg z-20"></span>
                        <span aria-hidden="true" class="pointer-events-none absolute bottom-2.5 right-2.5 h-4 w-4 border-b-[1.5px] border-r-[1.5px] border-[#9486C2]/70 rounded-br-lg z-20"></span>

                        {{-- Panggung Atas Inset: Relung Kaca Twilight Sapphire untuk Bingkai Gotik Perak --}}
                        <div class="relative z-10 p-3.5 sm:p-4 pb-0">
                            <div
                                class="relative rounded-[1.4rem] bg-gradient-to-b from-[#3E376C] via-[#2F2954] to-[#221D40] border border-[#D8D1EC]/65 pt-4 pb-7 px-3 overflow-hidden shadow-[inset_0_1px_0_rgba(248,246,251,0.22),0_18px_36px_-14px_rgba(32,27,64,0.58)]">
                                <img src="{{ $asetAzure['latarHeroPolos'] }}" alt="" aria-hidden="true" loading="lazy"
                                    decoding="async"
                                    class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.14] mix-blend-luminosity scale-105">
                                <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-65 azure-pola-gelap"></div>
                                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                    style="background: radial-gradient(ellipse 76% 58% at 50% 46%, rgba(214,207,232,0.24) 0%, rgba(230,184,206,0.10) 52%, transparent 78%);">
                                </div>

                                {{-- Ranting Bunga Sudut Halus di Dalam Relung --}}
                                <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="pointer-events-none absolute -top-1 -left-1 w-18 opacity-36 z-10">
                                <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="pointer-events-none absolute -top-1 -right-1 w-18 -scale-x-100 opacity-36 z-10">

                                {{-- Panggung Bingkai Lengkung Gotik Perak (Tetap Dipertahankan & Menonjol) --}}
                                <div data-gsap="potret"
                                    class="relative z-20 mx-auto -my-1 w-[294px] sm:w-[310px] max-w-full aspect-[720/960] flex items-center justify-center">
                                    {{-- Halo Lengkung Halus Mengikuti Siluet Gotik --}}
                                    <div aria-hidden="true"
                                        class="pointer-events-none absolute inset-x-[18%] top-[10%] bottom-[10%] rounded-t-[10rem] rounded-b-[1.2rem] bg-[#181430]/50 ring-1 ring-[#D8D1EC]/28">
                                    </div>

                                    {{-- Merak Perak-Periwinkle Bertengger di Sisi Bingkai --}}
                                    <img src="{{ $asetAzure['merak'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                        class="pointer-events-none absolute top-[13%] {{ $adalahPria ? 'right-[3%]' : 'left-[3%] -scale-x-100' }} z-30 w-12 sm:w-13 opacity-95 drop-shadow-[0_6px_12px_rgba(22,18,43,0.58)] animasi-melayang">

                                    {{-- Slot Potret Lengkung Gotik Presisi --}}
                                    <div
                                        class="absolute inset-x-[27.2%] top-[20.2%] bottom-[13.6%] rounded-t-[10rem] rounded-b-[0.2rem] overflow-hidden bg-[#282247] shadow-[0_18px_36px_-10px_rgba(20,16,40,0.65)]">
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
                                        class="pointer-events-none relative z-10 w-full h-full object-contain {{ $adalahPria ? '' : '-scale-x-100' }} drop-shadow-[0_14px_26px_rgba(16,12,34,0.48)]">
                                </div>
                            </div>
                        </div>

                        {{-- Lencana Peran Sapphire-Perak Melayang Menjembatani Relung Gelap & Biodata Porselen --}}
                        <div data-gsap="mekar" class="relative z-30 -mt-4 flex justify-center">
                            <span
                                class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#2D2752] via-[#4B4280] to-[#2D2752] border-2 border-[#FCFBFD] ring-1 ring-[#B8AED8] px-5 py-1 text-[9.5px] font-bold uppercase tracking-[0.24em] text-[#F8F6FB] shadow-[0_10px_22px_-6px_rgba(32,27,64,0.48)]">
                                <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#E8B8CF]"></span>
                                <span>{{ $m['peran'] }}</span>
                                <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#E8B8CF]"></span>
                            </span>
                        </div>

                        {{-- Panel Biodata Porselen Bawah --}}
                        <div class="relative z-20 px-6 pt-3.5 pb-7 text-center space-y-2.5">
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-0 left-1/2 -translate-x-1/2 font-serif text-[5.4rem] font-bold leading-none select-none text-[#7365A3]/[0.06]">
                                {{ $m['inisial'] }}
                            </span>

                            <h3 data-gsap="naik"
                                class="relative z-10 font-kaligrafi text-[3.35rem] sm:text-[3.6rem] leading-[1.02] text-[#302A54]">
                                {{ $m['panggilan'] }}
                            </h3>

                            <p data-gsap="teks" data-gsap-delay="0.05"
                                class="relative z-10 azure-serif text-[1.18rem] sm:text-[1.26rem] font-bold leading-snug text-[#5B518D]">
                                {{ $m['lengkap'] }}
                            </p>

                            <div data-gsap="garis" aria-hidden="true" class="relative z-10 flex items-center justify-center gap-2.5 py-0.5">
                                <span class="h-px w-12 bg-gradient-to-r from-transparent to-[#B8AED8]"></span>
                                <span class="w-1.5 h-1.5 rotate-45 bg-[#C98CA8]"></span>
                                <span class="h-px w-12 bg-gradient-to-l from-transparent to-[#B8AED8]"></span>
                            </div>

                            <div data-gsap="teks" data-gsap-delay="0.08"
                                class="relative z-10 mx-auto max-w-[286px] rounded-2xl bg-white/88 border border-[#C6BBE2]/75 px-4 py-3 space-y-0.5 shadow-2xs">
                                <p class="text-[9px] font-bold uppercase tracking-[0.24em] text-[#9E5678]">
                                    {{ $m['labelOrtu'] }}
                                </p>
                                <p class="text-xs font-medium leading-relaxed text-[#463F70]">
                                    {{ $m['ayah'] }}@if ($m['ibu']) &amp; {{ $m['ibu'] }}@endif
                                </p>
                            </div>

                            @if ($m['instagram'])
                                <div data-gsap="mekar" data-gsap-delay="0.10" class="relative z-10 pt-1.5">
                                    <a href="https://instagram.com/{{ $m['instagram'] }}" target="_blank" rel="noopener"
                                        class="azure-tombol-sapphire group/ig inline-flex items-center gap-1.5 rounded-full px-5 py-1.5 text-[11px] font-semibold transition active:scale-95">
                                        <svg class="w-3.5 h-3.5 shrink-0 text-[#E8B8CF]"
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

                    {{-- Kartu Undangan Royal Castle Ticket: Kanopi Twilight Sapphire Atas + Takik Tiket + Kalender 3 Kolom Porselen --}}
                    <article data-gsap="{{ $loop->odd ? 'kiri' : 'kanan' }}"
                        class="group relative rounded-[1.9rem] border-[1.5px] border-[#BEB4DF]/90 bg-[#FCFBFD] shadow-[0_28px_56px_-20px_rgba(35,30,62,0.34)] overflow-hidden kartu-3d">
                        {{-- Bagian Atas: Kanopi Kastil Twilight Sapphire dengan Judul Acara Putih Bercahaya --}}
                        <div
                            class="relative bg-gradient-to-b from-[#453D78] via-[#342D5E] to-[#262048] px-5 pt-6 pb-8 text-center text-[#F8F6FB] overflow-hidden">
                            <img src="{{ $asetAzure['latarHeroPolos'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.20] mix-blend-luminosity scale-105">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-55 azure-pola-gelap"></div>
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                style="background: radial-gradient(ellipse 80% 62% at 50% 42%, rgba(232,184,207,0.20) 0%, transparent 72%);">
                            </div>

                            {{-- Bunga Hydrangea di Kedua Sudut Atas Kanopi --}}
                            <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async" class="pointer-events-none absolute -top-1 -left-1 w-22 opacity-80 drop-shadow-xs">
                            <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async" class="pointer-events-none absolute -top-1 -right-1 w-22 -scale-x-100 opacity-80 drop-shadow-xs">

                            <div class="relative z-10 space-y-1.5">
                                <img src="{{ $asetAzure['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                                    decoding="async" class="w-24 mx-auto opacity-95 drop-shadow-[0_4px_10px_rgba(18,14,38,0.55)]">

                                <div class="flex items-center justify-center gap-2 pt-0.5">
                                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#D8D1EC]/80"></span>
                                    <span class="text-[9px] font-bold uppercase tracking-[0.34em] text-[#F0C2D8]">
                                        Acara {{ $nomorAcara }}
                                    </span>
                                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#D8D1EC]/80"></span>
                                </div>

                                <h3 class="font-kaligrafi text-[2.55rem] sm:text-[2.8rem] leading-[1.08] text-white drop-shadow-[0_4px_14px_rgba(16,12,34,0.58)] px-2">
                                    {{ $acara->nama_acara }}
                                </h3>
                            </div>
                        </div>

                        {{-- Garis Perforasi Tiket Kerajaan dengan Takik Cekung Kiri & Kanan --}}
                        <div class="relative z-20 h-0 flex items-center justify-between" aria-hidden="true">
                            <span class="-ml-3 h-6 w-6 rounded-full bg-[#F3EFF9] border border-[#BEB4DF]/90 shadow-inner"></span>
                            <span class="flex-1 mx-2 border-t border-dashed border-[#B8AED8]/75"></span>
                            <span class="-mr-3 h-6 w-6 rounded-full bg-[#F3EFF9] border border-[#BEB4DF]/90 shadow-inner"></span>
                        </div>

                        {{-- Bagian Bawah: Lembar Porselen Embun dengan Medali Kalender 3 Kolom & Lokasi --}}
                        <div
                            class="relative bg-gradient-to-b from-[#FCFBFD] via-[#F9F6FD] to-[#EFE9F9] px-5 sm:px-6 pt-7 pb-7 text-center text-[#352F5C] overflow-hidden">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-45 azure-kertas-embun"></div>
                            <img src="{{ $asetAzure['bungaPenutup'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute -bottom-5 left-1/2 -translate-x-1/2 w-[114%] max-w-none opacity-22"
                                style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.8) 55%, rgba(0,0,0,1) 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.8) 55%, rgba(0,0,0,1) 100%);">

                            <div class="relative z-10 space-y-5">
                                {{-- Susunan Kalender 3 Kolom Bergaya Royal Keepsake --}}
                                <div data-gsap="mekar" class="grid grid-cols-[1fr_auto_1fr] items-center gap-3 px-1">
                                    <div class="border-y border-[#C9C0E5]/85 py-2 text-center">
                                        <p class="text-[8.5px] font-bold uppercase tracking-[0.24em] text-[#9A5D86]">Hari</p>
                                        <p class="azure-serif text-[1.08rem] font-bold text-[#352F5C] leading-tight mt-0.5">
                                            {{ $hariAcara }}
                                        </p>
                                    </div>

                                    {{-- Medali Tanggal Tengah Twilight Sapphire --}}
                                    <div
                                        class="relative flex h-18 w-18 flex-col items-center justify-center rounded-2xl bg-gradient-to-b from-[#453D78] via-[#342D5E] to-[#262048] border-[1.5px] border-[#D8D1EC] text-white shadow-[0_14px_26px_-10px_rgba(35,30,62,0.58)]">
                                        <span aria-hidden="true" class="absolute inset-1 rounded-xl border border-white/25"></span>
                                        <span class="azure-serif text-[2rem] font-bold leading-none tabular-nums"
                                            style="font-variant-numeric: lining-nums tabular-nums;">
                                            {{ $angkaTanggal }}
                                        </span>
                                    </div>

                                    <div class="border-y border-[#C9C0E5]/85 py-2 text-center">
                                        <p class="text-[8.5px] font-bold uppercase tracking-[0.24em] text-[#9A5D86]">{{ $tahunAcara }}</p>
                                        <p class="azure-serif text-[1.08rem] font-bold text-[#352F5C] leading-tight mt-0.5">
                                            {{ $bulanAcara }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Pill Pukul Pelaksanaan --}}
                                <div class="flex justify-center">
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full bg-[#352F5C]/[0.07] border border-[#C6BCE3]/85 px-4 py-1 text-[11px] font-bold tabular-nums text-[#352F5C]">
                                        <svg class="w-3.5 h-3.5 shrink-0 text-[#9A5D86]" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9" />
                                            <polyline points="12 7 12 12 15.5 14" />
                                        </svg>
                                        <span>{{ $rentangJam }} {{ $zonaWaktu }}</span>
                                    </span>
                                </div>

                                {{-- Pembatas Tipis Berlian --}}
                                <div aria-hidden="true" class="flex items-center justify-center gap-2.5 px-8">
                                    <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C6BCE3]"></span>
                                    <span class="h-1.5 w-1.5 rotate-45 bg-[#C98CA8]"></span>
                                    <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C6BCE3]"></span>
                                </div>

                                {{-- Lokasi & Alamat --}}
                                <div class="space-y-1">
                                    <p class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#9A5D86]">
                                        Lokasi Acara
                                    </p>
                                    <p class="azure-serif text-[1.32rem] font-bold leading-snug text-[#352F5C]">
                                        {{ $acara->nama_tempat }}
                                    </p>
                                    <p class="text-xs leading-relaxed max-w-[265px] mx-auto text-[#564D78]">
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

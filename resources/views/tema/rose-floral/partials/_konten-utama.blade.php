{{-- Mempelai: Konservatori Blush-Rose dengan Kartu Cameo Lengkung Prancis Kontras --}}
<section data-layout-mempelai="rose"
    class="relative -mt-px overflow-hidden bg-gradient-to-b from-[#F7E8EE] via-[#FBF3F5] to-[#F2DFE6] text-[#833553]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-75 rose-kertas-blush"></div>

    {{-- Masker Kubah Terbalik (#8C3957) yang Menyambung Halus dari Ayat Pembuka Velvet Rosewood --}}
    <div aria-hidden="true" class="pointer-events-none relative z-20 -mt-px w-full leading-none">
        <svg viewBox="0 0 460 60" preserveAspectRatio="none" class="block w-full h-12 sm:h-14">
            <path d="M 0,-2 L 460,-2 L 460,54 Q 230,-6 0,54 Z" fill="#8C3957" />
            <path d="M 0,54 Q 230,-6 460,54" fill="none" stroke="#DFCCA4" stroke-width="1.5" opacity="0.8" />
            <path d="M 26,56 Q 230,6 434,56" fill="none" stroke="#F0B6C8" stroke-width="0.75" stroke-dasharray="3 4" opacity="0.58" />
        </svg>
    </div>

    <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-10 -left-2 w-24 opacity-50 z-10">
    <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-10 -right-2 w-24 -scale-x-100 opacity-50 z-10">

    <div class="relative z-20 max-w-md mx-auto px-4 sm:px-5 pt-7 pb-14 space-y-8">
        <div class="text-center space-y-2 px-2">
            <div data-gsap="turun">
                <img src="{{ $asetRose['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-36 mx-auto opacity-95 drop-shadow-xs">
            </div>
            <p data-gsap="mekar" class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#C95880]">The Couple</p>
            <h2 data-gsap="naik" class="rose-serif text-[2.25rem] sm:text-[2.5rem] font-semibold text-[#833553] leading-tight">
                {{ $undangan->teksKustom('judul_mempelai', 'Mempelai Berbahagia') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs text-[#844860] max-w-xs mx-auto leading-relaxed">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan pernikahan putra-putri kami:') }}
            </p>
        </div>

        @php
            $daftarMempelaiRose = [
                [
                    'nomor' => '01',
                    'pria' => true,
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
                ],
                [
                    'nomor' => '02',
                    'pria' => false,
                    'gelap' => true,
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

        {{-- Kartu Mempelai: Château Couture Folio Bergantian (Velvet Rosewood Gelap & Blush-Pearl Mutiara) dengan Bingkai Cameo Diperbesar --}}
        <div class="space-y-7">
            @foreach ($daftarMempelaiRose as $m)
                @php
                    $adalahPria = $m['pria'];
                    $adalahGelap = $m['gelap'];
                    $adaFotoMempelai = !$tanpaFoto && !empty($m['foto']);
                @endphp
                <article
                    class="group relative rounded-[2rem] overflow-hidden kartu-3d {{ $adalahGelap
                        ? 'bg-gradient-to-b from-[#B66180] via-[#A14C6B] to-[#873A58] text-[#FBF3F5] border border-[#DFCCA4]/65 shadow-[0_28px_56px_-18px_rgba(125,47,77,0.44)]'
                        : 'bg-gradient-to-b from-[#FFFFFF] via-[#FDF6F8] to-[#F6E6EC] text-[#833553] border border-[#D8B982]/72 shadow-[0_26px_52px_-18px_rgba(131,53,83,0.26)]' }}">
                    {{-- Pola Damask Halus & Pendar Cahaya di Balik Bingkai --}}
                    <div aria-hidden="true"
                        class="pointer-events-none absolute inset-0 {{ $adalahGelap ? 'opacity-65 rose-pola-gelap' : 'opacity-60 rose-kertas-blush' }}">
                    </div>
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                        style="background: {{ $adalahGelap
                            ? 'radial-gradient(ellipse 76% 46% at 50% 34%, rgba(244,230,200,0.22) 0%, rgba(240,182,200,0.10) 52%, transparent 78%)'
                            : 'radial-gradient(ellipse 78% 48% at 50% 34%, rgba(240,182,200,0.26) 0%, rgba(223,204,164,0.12) 54%, transparent 80%)' }};">
                    </div>

                    {{-- Bingkai Garis Ganda Château Emas dengan Berlian di 4 Sudut --}}
                    <div aria-hidden="true"
                        class="pointer-events-none absolute inset-2.5 rounded-[1.5rem] border {{ $adalahGelap ? 'border-[#DFCCA4]/38' : 'border-[#D8B982]/55' }} z-10">
                        <span class="absolute -top-[3px] left-1/2 -translate-x-1/2 w-1.5 h-1.5 rotate-45 {{ $adalahGelap ? 'bg-[#F0B6C8]' : 'bg-[#C95880]' }}"></span>
                        <span class="absolute -bottom-[3px] left-1/2 -translate-x-1/2 w-1.5 h-1.5 rotate-45 {{ $adalahGelap ? 'bg-[#DFCCA4]' : 'bg-[#D8B982]' }}"></span>
                    </div>

                    {{-- Ranting Sakura & Mawar di 4 Sudut Kartu --}}
                    <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="pointer-events-none absolute top-1 left-1 w-20 {{ $adalahGelap ? 'opacity-36' : 'opacity-46' }} z-10">
                    <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="pointer-events-none absolute top-1 right-1 w-20 -scale-x-100 {{ $adalahGelap ? 'opacity-36' : 'opacity-46' }} z-10">
                    <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="pointer-events-none absolute -bottom-1 -left-1 w-18 -scale-y-100 {{ $adalahGelap ? 'opacity-26' : 'opacity-36' }} z-10">
                    <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="pointer-events-none absolute -bottom-1 -right-1 w-18 -scale-x-100 -scale-y-100 {{ $adalahGelap ? 'opacity-26' : 'opacity-36' }} z-10">

                    <div class="relative z-20 px-4 sm:px-5 pt-6 pb-7 text-center">
                        {{-- Tajuk Editorial Mini Château di Puncak Kartu --}}
                        <div data-gsap="turun" class="flex items-center justify-center gap-2.5 pb-1">
                            <span aria-hidden="true"
                                class="h-px w-8 {{ $adalahGelap ? 'bg-gradient-to-r from-transparent to-[#DFCCA4]/75' : 'bg-gradient-to-r from-transparent to-[#D8B982]' }}"></span>
                            <span
                                class="text-[9px] font-bold uppercase tracking-[0.34em] {{ $adalahGelap ? 'text-[#F4E6C8]/92' : 'text-[#B84B73]' }}">
                                {{ $m['nomor'] }} &middot; {{ $m['labelInggris'] }}
                            </span>
                            <span aria-hidden="true"
                                class="h-px w-8 {{ $adalahGelap ? 'bg-gradient-to-l from-transparent to-[#DFCCA4]/75' : 'bg-gradient-to-l from-transparent to-[#D8B982]' }}"></span>
                        </div>

                        {{-- Panggung Bingkai Cameo Lengkung Prancis Diperbesar sebagai Pusat Perhatian --}}
                        <div data-gsap="potret"
                            class="relative mx-auto -my-2 w-[316px] sm:w-[334px] max-w-full aspect-[720/960] flex items-center justify-center">
                            {{-- Halo Lengkung Halus Mengikuti Siluet Cameo --}}
                            <div aria-hidden="true"
                                class="pointer-events-none absolute inset-x-[17%] top-[12%] bottom-[12%] rounded-t-[10rem] rounded-b-[1.2rem] {{ $adalahGelap
                                    ? 'bg-[#69203A]/45 ring-1 ring-[#DFCCA4]/25'
                                    : 'bg-[#EAD0DA]/38 ring-1 ring-[#D8B982]/35' }}">
                            </div>

                            {{-- Kupu-Kupu Mawar Melayang di Tepi Bingkai --}}
                            <img src="{{ $asetRose['kupu'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                class="pointer-events-none absolute top-[14%] {{ $adalahPria ? 'right-[7%]' : 'left-[7%] -scale-x-100' }} z-30 w-10 sm:w-11 opacity-95 drop-shadow-[0_6px_12px_rgba(105,33,60,0.42)] animasi-melayang">

                            {{-- Slot Potret Lengkung Presisi --}}
                            <div
                                class="absolute inset-x-[24.8%] top-[19.0%] bottom-[19.2%] rounded-t-[10rem] rounded-b-[0.35rem] overflow-hidden {{ $adalahGelap ? 'bg-[#6F2440]' : 'bg-[#F5E4EB]' }} shadow-[0_18px_36px_-10px_rgba(102,32,58,0.58)]">
                                @if ($adaFotoMempelai)
                                    <img src="{{ $m['foto'] }}" alt="{{ $m['lengkap'] }}" loading="lazy" decoding="async"
                                        class="w-full h-full object-cover object-[50%_18%] group-hover:scale-105 transition duration-700">
                                @else
                                    <div
                                        class="w-full h-full flex flex-col items-center justify-center gap-1 {{ $adalahGelap
                                            ? 'bg-gradient-to-b from-[#AB5574] via-[#8A3755] to-[#702541] text-[#FBF3F5]'
                                            : 'bg-gradient-to-b from-[#F5E3EA] via-[#EBD0DC] to-[#DFB9CA] text-[#923E5D]' }}">
                                        <span class="text-[8.5px] uppercase tracking-[0.28em] {{ $adalahGelap ? 'text-[#DFCCA4]' : 'text-[#B84B73]' }}">{{ $m['labelInggris'] }}</span>
                                        <span class="font-serif text-6xl font-bold leading-none">{{ $m['inisial'] }}</span>
                                    </div>
                                @endif
                            </div>

                            {{-- Bingkai Cameo Emas & Bunga Peony Asli --}}
                            <img src="{{ $asetRose['bingkaiMempelai'] }}" alt="" aria-hidden="true"
                                loading="lazy" decoding="async"
                                class="pointer-events-none relative z-10 w-full h-full object-contain {{ $adalahPria ? '' : '-scale-x-100' }} drop-shadow-[0_14px_24px_rgba(102,32,58,0.36)]">
                        </div>

                        {{-- Pita Peran & Biodata Terpahat --}}
                        <div class="relative z-20 -mt-3 px-2 space-y-2.5">
                            {{-- Watermark Inisial Halus di Belakang Nama --}}
                            <span aria-hidden="true"
                                class="pointer-events-none absolute -top-2 left-1/2 -translate-x-1/2 font-serif text-[5.4rem] font-bold leading-none select-none {{ $adalahGelap ? 'text-[#DFCCA4]/[0.07]' : 'text-[#C95880]/[0.06]' }}">
                                {{ $m['inisial'] }}
                            </span>

                            <div data-gsap="mekar" class="relative z-10 flex justify-center">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full border px-4 py-1 text-[9.5px] font-bold uppercase tracking-[0.24em] shadow-sm {{ $adalahGelap
                                        ? 'bg-[#702541]/90 border-[#DFCCA4]/70 text-[#F4E6C8]'
                                        : 'bg-[#A34E6D] border-[#DFCCA4]/75 text-[#FBF3F5]' }}">
                                    <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F0B6C8]"></span>
                                    <span>{{ $m['peran'] }}</span>
                                    <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#F0B6C8]"></span>
                                </span>
                            </div>

                            <h3 data-gsap="naik"
                                class="relative z-10 font-kaligrafi text-[3.35rem] sm:text-[3.6rem] leading-[1.02] {{ $adalahGelap
                                    ? 'text-white drop-shadow-[0_4px_14px_rgba(110,36,64,0.52)]'
                                    : 'text-[#923E5D]' }}">
                                {{ $m['panggilan'] }}
                            </h3>

                            <p data-gsap="teks" data-gsap-delay="0.05"
                                class="relative z-10 rose-serif text-[1.16rem] sm:text-[1.24rem] font-bold leading-snug {{ $adalahGelap ? 'text-[#F4E6C8]' : 'text-[#BC6886]' }}">
                                {{ $m['lengkap'] }}
                            </p>

                            <div data-gsap="garis" aria-hidden="true" class="relative z-10 flex items-center justify-center gap-2.5 py-0.5">
                                <span class="h-px w-12 {{ $adalahGelap ? 'bg-gradient-to-r from-transparent to-[#DFCCA4]/75' : 'bg-gradient-to-r from-transparent to-[#D8B982]' }}"></span>
                                <span class="w-1.5 h-1.5 rotate-45 {{ $adalahGelap ? 'bg-[#F0B6C8]' : 'bg-[#C95880]' }}"></span>
                                <span class="h-px w-12 {{ $adalahGelap ? 'bg-gradient-to-l from-transparent to-[#DFCCA4]/75' : 'bg-gradient-to-l from-transparent to-[#D8B982]' }}"></span>
                            </div>

                            <div data-gsap="teks" data-gsap-delay="0.08"
                                class="relative z-10 mx-auto max-w-[286px] rounded-2xl border px-4 py-3 space-y-0.5 {{ $adalahGelap
                                    ? 'bg-[#6F2440]/65 border-[#DFCCA4]/35 backdrop-blur-xs'
                                    : 'bg-white/90 border-[#D8B982]/50 shadow-2xs' }}">
                                <p class="text-[9px] font-bold uppercase tracking-[0.24em] {{ $adalahGelap ? 'text-[#F0B6C8]' : 'text-[#C95880]' }}">
                                    {{ $m['labelOrtu'] }}
                                </p>
                                <p class="text-xs font-medium leading-relaxed {{ $adalahGelap ? 'text-[#FBF3F5]/92' : 'text-[#7A3D55]' }}">
                                    {{ $m['ayah'] }}@if ($m['ibu']) &amp; {{ $m['ibu'] }}@endif
                                </p>
                            </div>

                            @if ($m['instagram'])
                                <div data-gsap="mekar" data-gsap-delay="0.10" class="relative z-10 pt-1.5">
                                    <a href="https://instagram.com/{{ $m['instagram'] }}" target="_blank" rel="noopener"
                                        class="group/ig inline-flex items-center gap-1.5 rounded-full border px-4.5 py-1.5 text-[11px] font-semibold transition active:scale-95 {{ $adalahGelap
                                            ? 'bg-[#FBF3F5] border-[#DFCCA4] text-[#923E5D] shadow-sm hover:bg-[#DFCCA4] hover:text-[#702541]'
                                            : 'bg-[#923E5D] border-[#D8B982]/75 text-[#FBF3F5] shadow-sm hover:bg-[#B86382]' }}">
                                        <svg class="w-3.5 h-3.5 shrink-0 transition-colors {{ $adalahGelap ? 'text-[#C95880] group-hover/ig:text-[#702541]' : 'text-[#F0B6C8] group-hover/ig:text-white' }}"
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
                        <span data-gsap="garis" class="h-px w-16 bg-gradient-to-r from-transparent to-[#D8B982]/80"></span>
                        <div data-gsap="mekar"
                            class="relative flex h-12 w-12 items-center justify-center rounded-full bg-white border border-[#D8B982]/70 shadow-sm ring-4 ring-[#F4E1E8]">
                            <span class="absolute inset-1 rounded-full border border-dashed border-[#D8B982]/60"></span>
                            <span class="font-kaligrafi text-3xl text-[#C95880] leading-none pt-0.5">&amp;</span>
                        </div>
                        <span data-gsap="garis" class="h-px w-16 bg-gradient-to-l from-transparent to-[#D8B982]/80"></span>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    <div data-slideshow-rose data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
        class="relative h-76 sm:h-84 w-full overflow-hidden bg-[#923E5D]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Potret Taman Mawar {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                decoding="async" class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-[50%_22%]"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach

        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, rgba(242,223,230,0.52) 0%, rgba(131,53,83,0) 24%, rgba(131,53,83,0.46) 62%, #923E5D 100%);">
        </div>
    </div>
@endif

@if ($undangan->fiturAktif('hitung_mundur') && $isoTarget)
    {{-- Save The Date: Transisi Mulus ke Velvet Rosewood --}}
    <section data-layout-countdown="rose" x-data="{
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
        class="relative -mt-px bg-gradient-to-b from-[#923E5D] via-[#833351] to-[#752946] shadow-[0_-2px_0_0_#923E5D] text-[#FBF3F5] {{ $fotoGaleriSlideshow->isNotEmpty() ? 'pt-3' : 'pt-12' }} text-center overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 76% 54% at 50% 42%, rgba(240,182,200,0.16) 0%, rgba(223,204,164,0.08) 46%, transparent 74%);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 rose-pola-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%);"></div>

        <div class="relative z-10 max-w-md mx-auto px-5 pb-10 space-y-5">
            <img src="{{ $asetRose['mahkota'] }}" alt="" data-gsap="turun" loading="lazy"
                decoding="async" class="w-40 sm:w-44 mx-auto opacity-95 drop-shadow-[0_6px_14px_rgba(102,32,58,0.48)] animasi-ayun-3d">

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

            <div class="grid grid-cols-4 gap-2.5 sm:gap-3 pt-1">
                @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                    <div data-gsap="mekar" data-gsap-delay="{{ number_format($loop->index * 0.07, 2, '.', '') }}"
                        class="relative rounded-t-[1.75rem] rounded-b-[1.05rem] bg-white/[0.11] backdrop-blur-md border border-[#DFCCA4]/45 py-4 px-1 shadow-[0_14px_28px_-10px_rgba(102,32,58,0.52)] overflow-hidden">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-x-3 top-0 h-px bg-gradient-to-r from-transparent via-white/55 to-transparent"></span>
                        <div class="rose-serif text-[2rem] sm:text-[2.25rem] font-semibold leading-none text-white tabular-nums drop-shadow-xs"
                            x-text="{{ $var }}"
                            x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                            00</div>
                        <div class="mt-1.5 text-[8.5px] uppercase tracking-[0.2em] font-semibold text-[#F4E6C8]">
                            {{ $label }}</div>
                    </div>
                @endforeach
            </div>

            <p data-gsap="teks" class="text-xs text-[#F5E4EB]/90 max-w-xs mx-auto leading-relaxed pt-1">
                {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Dengan penuh rasa syukur, kami mengundang Bapak/Ibu/Saudara/i untuk merayakan hari bahagia kami pada:') }}
            </p>

            @if ($googleCalUrl)
                <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-1">
                    <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                        class="rose-tombol-pearl rose-tombol-kilau relative overflow-hidden inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs sm:text-sm font-semibold transition active:scale-95">
                        <svg class="w-4 h-4 text-[#C95880]" viewBox="0 0 24 24" fill="none"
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

        {{-- Lengkungan Halus Membuka Rangkaian Acara (#FBF3F5) --}}
        <div aria-hidden="true" class="relative z-10 w-full leading-none -mb-px">
            <svg viewBox="0 0 460 38" preserveAspectRatio="none" class="block w-full h-7 sm:h-9">
                <path d="M 0,40 L 0,32 Q 230,-6 460,32 L 460,40 Z" fill="#FBF3F5" />
                <path d="M 0,32 Q 230,-6 460,32" fill="none" stroke="#DFCCA4" stroke-width="1.2" opacity="0.58" />
            </svg>
        </div>
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    {{-- Rangkaian Acara: Kartu Stationery Istana Mawar Velvet Rosewood Seragam --}}
    <section data-layout-acara="rose" data-acara-chateau-rose
        class="relative -mt-px bg-gradient-to-b from-[#FBF3F5] via-[#F7E9EE] to-[#F3E1E8] px-4 sm:px-5 pt-10 pb-14 text-[#833553] overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 rose-kertas-blush"></div>

        <div class="relative z-10 max-w-md mx-auto space-y-8">
            <div class="text-center space-y-2">
                <img src="{{ $asetRose['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun" class="w-36 mx-auto pb-0.5">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#D8B982]"></span>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.34em] text-[#C95880]">
                        Waktu &amp; Tempat
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#D8B982]"></span>
                </div>
                <h2 data-gsap="naik" class="font-kaligrafi text-[2.4rem] sm:text-[2.65rem] tracking-[0.02em] text-[#833553] leading-tight">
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
                        class="relative rounded-[1.85rem] border border-[#D8B982]/85 bg-gradient-to-b from-[#FFFDFD] via-[#FCF3F6] to-[#F5E4EB] text-[#833553] shadow-[0_26px_54px_-20px_rgba(126,50,79,0.36)] overflow-hidden kartu-3d">
                        {{-- Tekstur Kertas Damask Blush Halus di Badan Kartu --}}
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-55 rose-kertas-blush"></div>
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-2 z-20 rounded-[1.42rem] border border-[#D8B982]/42">
                        </div>

                        {{-- Panggung Atas Taman Kastil Mawar dengan Vignette Velvet Rosewood --}}
                        <div class="relative overflow-hidden px-6 sm:px-7 pt-7 pb-13 text-center text-[#FBF3F5]">
                            <img src="{{ $asetRose['latarHeroPolos'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center scale-105 opacity-42">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                style="background: linear-gradient(180deg, rgba(182,97,128,0.84) 0%, rgba(161,76,107,0.78) 48%, rgba(131,53,83,0.92) 100%);">
                            </div>
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                style="background: radial-gradient(ellipse 74% 58% at 50% 34%, rgba(244,230,200,0.2) 0%, transparent 68%);">
                            </div>

                            {{-- Bunga Sudut Tajam & Mewah --}}
                            <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async" class="pointer-events-none absolute -top-1 -left-1 w-20 opacity-75 drop-shadow-sm">
                            <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async" class="pointer-events-none absolute -top-1 -right-1 w-20 -scale-x-100 opacity-75 drop-shadow-sm">

                            <div class="relative z-10 space-y-2">
                                <img src="{{ $asetRose['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                                    decoding="async" class="w-28 mx-auto opacity-95 drop-shadow-[0_4px_12px_rgba(110,36,64,0.42)]">

                                <div class="inline-flex items-center gap-2 rounded-full bg-white/[0.1] backdrop-blur-xs border border-[#DFCCA4]/48 px-3.5 py-0.5">
                                    <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#DFCCA4]"></span>
                                    <span class="text-[9px] font-bold uppercase tracking-[0.28em] text-[#F6E6CA]">
                                        Acara {{ $nomorAcara }}
                                    </span>
                                    <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#DFCCA4]"></span>
                                </div>

                                <h3 class="font-kaligrafi text-[2.55rem] sm:text-[2.85rem] leading-[1.08] text-white drop-shadow-[0_4px_14px_rgba(110,36,64,0.42)] pt-0.5">
                                    {{ $acara->nama_acara }}
                                </h3>
                            </div>

                            {{-- Aksen Garis Emas Halus di Dasar Panggung --}}
                            <div aria-hidden="true"
                                class="pointer-events-none absolute inset-x-0 bottom-0 h-[2px] bg-gradient-to-r from-transparent via-[#DFCCA4]/80 to-transparent">
                            </div>
                        </div>

                        {{-- Plakat Jadwal Melayang Dua Ruang Berbingkai Champagne Gold --}}
                        <div class="relative z-20 -mt-8 px-4 sm:px-5">
                            <div data-gsap="mekar"
                                class="relative grid grid-cols-[1.12fr_auto_0.95fr] items-center gap-2.5 rounded-2xl border border-[#D8B982]/85 bg-gradient-to-b from-[#FFFFFF] to-[#FDF5F8] px-3.5 py-3 shadow-[0_16px_32px_-12px_rgba(126,50,79,0.3)]">
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute inset-x-6 top-0 h-[1.5px] bg-gradient-to-r from-transparent via-[#E5C896] to-transparent"></span>

                                {{-- Ruang Tanggal --}}
                                <div class="flex items-center gap-2.5 text-left">
                                    <div
                                        class="flex h-12 w-12 shrink-0 flex-col items-center justify-center rounded-xl bg-gradient-to-br from-[#BE6A88] via-[#9A4564] to-[#792C4A] border border-[#DFCCA4]/70 text-[#F6E8CC] shadow-sm">
                                        <span class="rose-serif text-[1.7rem] font-bold leading-none"
                                            style="font-variant-numeric: lining-nums tabular-nums;">
                                            {{ $angkaTanggal }}
                                        </span>
                                    </div>
                                    <div class="min-w-0 leading-tight space-y-0.5">
                                        <p class="text-[8.5px] font-bold uppercase tracking-[0.2em] text-[#C95880]">
                                            {{ $hariAcara }}
                                        </p>
                                        <p class="rose-serif text-[1.06rem] font-bold text-[#833553] leading-tight">
                                            {{ $bulanAcara }}
                                        </p>
                                        <p class="text-[9.5px] font-semibold tracking-[0.16em] text-[#965B73]">
                                            {{ $tahunAcara }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Pemisah Vertikal Champagne --}}
                                <div aria-hidden="true" class="flex flex-col items-center gap-1 py-1">
                                    <span class="h-4 w-px bg-gradient-to-b from-transparent to-[#D8B982]/85"></span>
                                    <span class="h-1.5 w-1.5 rotate-45 bg-[#D8B982]"></span>
                                    <span class="h-4 w-px bg-gradient-to-t from-transparent to-[#D8B982]/85"></span>
                                </div>

                                {{-- Ruang Waktu --}}
                                <div class="text-center leading-tight space-y-0.5">
                                    <p class="inline-flex items-center justify-center gap-1 text-[8.5px] font-bold uppercase tracking-[0.2em] text-[#C95880]">
                                        <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9" />
                                            <polyline points="12 7 12 12 15 14" />
                                        </svg>
                                        <span>Pukul</span>
                                    </p>
                                    <p class="text-[11px] sm:text-[11.5px] font-bold tabular-nums whitespace-nowrap text-[#833553]">
                                        {{ $rentangJam }}
                                    </p>
                                    <p class="text-[9px] font-semibold uppercase tracking-[0.2em] text-[#965B73]">
                                        {{ $zonaWaktu }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Badan Lokasi Letterpress Blush-Silk + Mekar Mawar Dasar --}}
                        <div class="relative z-10 px-6 sm:px-7 pt-6 pb-8 text-center space-y-4 overflow-hidden">
                            <img src="{{ $asetRose['bungaPenutup'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute -bottom-5 left-1/2 -translate-x-1/2 w-[112%] max-w-none opacity-22"
                                style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.8) 55%, rgba(0,0,0,1) 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.8) 55%, rgba(0,0,0,1) 100%);">

                            <div class="relative z-10 space-y-1.5">
                                <div class="flex justify-center">
                                    <span
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-white/90 border border-[#D8B982]/70 text-[#C95880] shadow-xs">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                        </svg>
                                    </span>
                                </div>
                                <p class="rose-serif text-[1.35rem] font-bold leading-snug text-[#833553] pt-0.5">
                                    {{ $acara->nama_tempat }}
                                </p>
                                <p class="text-xs leading-relaxed max-w-[270px] mx-auto text-[#7C435A]">
                                    {{ $acara->alamat_lengkap }}
                                </p>
                            </div>

                            @if ($acara->link_maps)
                                <div class="relative z-10 pt-1">
                                    <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                        class="rose-tombol-velvet rose-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-7 py-2.5 text-[11px] font-bold uppercase tracking-[0.16em] transition active:scale-95">
                                        <svg class="w-3.5 h-3.5 shrink-0 text-[#DFCCA4]"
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
            <div data-section-dress-code="rose" data-gsap="kartu"
                class="relative max-w-md mx-auto rounded-[1.75rem] border-[2px] border-[#D8B982]/75 bg-[#FBF3F5] px-6 py-9 text-center text-[#833553] shadow-xl space-y-4 overflow-hidden kartu-3d">
                <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -left-1 w-18 opacity-55">
                <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -right-1 w-18 -scale-x-100 opacity-55">

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.25rem] sm:text-[2.45rem] text-[#833553] leading-tight">
                    Dress Code</h2>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 text-xs sm:text-sm text-[#844860] leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="relative z-10 flex items-center justify-center gap-3.5 pt-2">
                        @foreach ($dressCodeWarna as $hex)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                title="{{ $hex }}"
                                class="h-11 w-11 rounded-full ring-2 ring-white shadow-[0_6px_14px_rgba(131,53,83,0.22)] border border-[#D8B982]/55"
                                style="background-color: {{ $hex }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="relative max-w-md mx-auto overflow-hidden rounded-[1.75rem] border-[2px] border-[#D8B982]/75 bg-[#FBF3F5] px-6 py-9 text-center text-[#833553] shadow-xl space-y-3 kartu-3d">
                <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -left-1 w-16 opacity-48">
                <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-1 -right-1 w-16 -scale-x-100 opacity-48">

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.25rem] sm:text-[2.45rem] text-[#833553] leading-tight">
                    Live Streaming</h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="relative z-10 text-xs sm:text-sm text-[#844860] leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-2">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="rose-tombol-velvet inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-semibold transition active:scale-95">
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
    {{-- Cerita Cinta: Kronik Segel Lilin Vertikal Scroll Berjalan + Kartu Buku Kisah Velvet Rosewood & Potret Kubah Samping --}}
    <section data-layout-cerita="rose" data-cerita-rose-floral
        class="relative bg-gradient-to-b from-[#FAF0F3] via-[#FBF5F7] to-[#F3E1E8] px-4 sm:px-5 py-16 text-[#833553] overflow-hidden border-t border-[#D8B982]/38">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-75 rose-kertas-blush"></div>
        <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -left-2 w-24 opacity-48">
        <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -right-2 w-24 -scale-x-100 opacity-48">
        <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-1 -left-2 w-24 -scale-y-100 opacity-38">
        <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-1 -right-2 w-24 -scale-x-100 -scale-y-100 opacity-38">

        <div class="relative z-10 max-w-[412px] mx-auto space-y-8">
            <div data-scroll-scrub class="text-center space-y-1.5 relative">
                <img src="{{ $asetRose['kupu'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute top-1 right-4 w-9 opacity-85 animasi-melayang">
                <img src="{{ $asetRose['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun" class="w-36 mx-auto pb-0.5">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#D8B982]"></span>
                    <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#C95880]">
                        Kisah Kami
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#D8B982]"></span>
                </div>
                <h2 data-gsap="naik" class="font-kaligrafi text-[2.85rem] sm:text-[3.1rem] text-[#833553] leading-tight">
                    {{ $undangan->teksKustom('judul_cerita', 'Cerita Cinta') }}
                </h2>
                <p data-gsap="teks" data-gsap-delay="0.06" class="text-xs text-[#844860] max-w-xs mx-auto leading-relaxed">
                    Lembaran perjalanan singkat yang merangkai pertemuan kami hingga melangkah ke pelaminan.
                </p>
            </div>

            {{-- Rel Vertikal Emas Mawar Scroll Berjalan di Tepi Kiri dengan Medali Segel Romawi --}}
            <div data-alur-cerita class="relative pt-1 pb-3">
                <svg data-alur-svg aria-hidden="true" preserveAspectRatio="none"
                    class="pointer-events-none absolute inset-0 w-full h-full z-0 overflow-visible">
                    <defs>
                        <linearGradient id="alurRoseFloral" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#DFCCA4" />
                            <stop offset="32%" stop-color="#C95880" />
                            <stop offset="68%" stop-color="#AE5877" />
                            <stop offset="100%" stop-color="#DFCCA4" />
                        </linearGradient>
                    </defs>
                    <path data-alur-jejak fill="none" stroke="#D8B982" stroke-opacity="0.45" stroke-width="2"
                        stroke-dasharray="4 6" stroke-linecap="round" />
                    <path data-alur-pendar fill="none" stroke="#F0B6C8" stroke-opacity="0.52" stroke-width="7"
                        stroke-linecap="round" />
                    <path data-alur-garis fill="none" stroke="url(#alurRoseFloral)" stroke-width="2.75"
                        stroke-linecap="round" />
                </svg>

                {{-- Penanda Cahaya Berlian Mengikuti Guliran Layar --}}
                <div data-alur-penanda aria-hidden="true"
                    class="pointer-events-none absolute top-0 left-0 z-30 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300">
                    <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#F0B6C8]/80"></span>
                    <span
                        class="relative h-3 w-3 rotate-45 rounded-[2px] bg-[#FFF8FA] border-2 border-[#C95880] shadow-[0_0_16px_rgba(184,74,109,0.9)]"></span>
                </div>

                {{-- Titik Awal Alur di Tengah Atas (Mengalir Berkelok Kiri-Kanan) --}}
                <div class="relative z-10 flex justify-center mb-9">
                    <span data-alur-mulai aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#9E4968] border-2 border-[#DFCCA4] shadow-[0_0_0_5px_rgba(216,185,130,0.26)]">
                        <span class="h-1.5 w-1.5 rotate-45 bg-[#F0B6C8]"></span>
                    </span>
                </div>

                @php
                    $romawiRose = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
                @endphp

                {{-- Daftar Bab: Kartu Poster Editorial 4:3 Velvet Rosewood Bergantian Kiri & Kanan Mengikuti Jalur Scroll Berkelok --}}
                <div class="relative z-10 space-y-10">
                    @foreach ($ceritaList as $idx => $cerita)
                        @php
                            $fotoCeritaUrl = !$tanpaFoto ? \App\Support\MediaPublik::url($cerita['foto'] ?? null) : null;
                            $keteranganModal = trim(($cerita['judul'] ?? 'Cerita Cinta') . (!empty($cerita['tanggal']) ? ' — ' . $cerita['tanggal'] : ''));
                            $angkaRomawi = $romawiRose[$idx] ?? (string) ($idx + 1);
                            $sisiKiri = $idx % 2 === 0;
                        @endphp

                        <div data-alur-bab class="relative {{ $sisiKiri ? 'pl-11 sm:pl-12' : 'pr-11 sm:pr-12' }}">
                            {{-- Segel Lilin Romawi Bercincin Ganda Bergantian Kiri & Kanan --}}
                            <div data-alur-titik aria-hidden="true"
                                class="alur-titik absolute top-11 {{ $sisiKiri ? 'left-0' : 'right-0' }} z-20 flex h-9 w-9 items-center justify-center rounded-full bg-[#FBF3F5] border-2 border-[#D8B982] ring-2 ring-[#FAF0F3] text-[11px] font-serif font-bold text-[#9E4968] shadow-md">
                                <span class="pointer-events-none absolute inset-[2px] rounded-full border border-dashed border-[#DFCCA4]/65"></span>
                                <span class="relative z-10">{{ $angkaRomawi }}</span>
                            </div>
                            {{-- Cabang Emas Menghubungkan Segel ke Kartu --}}
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-[61px] {{ $sisiKiri ? 'left-9 bg-gradient-to-r' : 'right-9 bg-gradient-to-l' }} z-10 h-[1.5px] w-2.5 sm:w-3.5 from-[#D8B982] to-[#DFCCA4]/55"></span>

                            <article data-alur-kartu
                                class="alur-kartu group relative rounded-[1.75rem] bg-[#964362] text-[#FBF3F5] border-[1.5px] border-[#DFCCA4]/70 shadow-[0_24px_48px_-16px_rgba(125,47,77,0.44)] overflow-hidden kartu-3d">
                                @if ($fotoCeritaUrl)
                                    {{-- Potret Editorial Ringkas Rasio 4:3 dengan Lencana Mengapung & Gradasi Velvet --}}
                                    <button type="button"
                                        @click="bukaGaleri(@js($fotoCeritaUrl), @js($keteranganModal))"
                                        aria-label="Lihat foto {{ $cerita['judul'] ?? 'Cerita Cinta' }}"
                                        data-gsap="potret"
                                        class="relative block w-full aspect-[4/3] overflow-hidden bg-[#6F2440] cursor-pointer text-left">
                                        <div data-gsap-scrub="foto" class="relative w-full h-full">
                                            <img src="{{ $fotoCeritaUrl }}" alt="{{ $cerita['judul'] ?? 'Cerita Cinta' }}"
                                                loading="lazy" decoding="async"
                                                class="w-full h-full object-cover object-[50%_22%] group-hover:scale-105 transition duration-700">
                                        </div>

                                        {{-- Gradasi Atas Halus & Gradasi Velvet Rosewood Menyatu ke Panel Cerita --}}
                                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                            style="background: linear-gradient(180deg, rgba(150,67,98,0.34) 0%, transparent 28%, transparent 52%, rgba(150,67,98,0.82) 84%, #964362 100%);">
                                        </div>

                                        {{-- Bingkai Garis Emas Tipis di Dalam Potret --}}
                                        <div aria-hidden="true"
                                            class="pointer-events-none absolute inset-2 rounded-[1.25rem] border border-[#F4E6C8]/45">
                                        </div>

                                        {{-- Ranting Sakura & Kupu-Kupu Halus di Sudut Potret --}}
                                        <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                            decoding="async"
                                            class="pointer-events-none absolute -top-1 {{ $sisiKiri ? '-right-1 -scale-x-100' : '-left-1' }} w-18 opacity-72 drop-shadow-xs">
                                        @if ($loop->first)
                                            <img src="{{ $asetRose['kupu'] }}" alt="" aria-hidden="true" loading="lazy"
                                                decoding="async"
                                                class="pointer-events-none absolute top-10 right-3.5 w-8 opacity-95 drop-shadow-md animasi-melayang">
                                        @endif

                                        {{-- Lencana Bab & Tanggal Mengapung di Tepi Atas --}}
                                        <div class="pointer-events-none absolute inset-x-3.5 top-3.5 z-10 flex items-center justify-between gap-2">
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full bg-[#742845]/80 backdrop-blur-md border border-[#DFCCA4]/65 px-2.5 py-0.5 text-[8.5px] font-bold uppercase tracking-[0.22em] text-[#F4E6C8] shadow-sm">
                                                <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#F0B6C8]"></span>
                                                <span>Chapter {{ $angkaRomawi }}</span>
                                            </span>
                                            @if (!empty($cerita['tanggal']))
                                                <span
                                                    class="rounded-full bg-[#FBF3F5]/94 backdrop-blur-md border border-[#DFCCA4]/75 px-2.5 py-0.5 text-[8.5px] font-bold uppercase tracking-wider text-[#923E5D] shadow-sm">
                                                    {{ $cerita['tanggal'] }}
                                                </span>
                                            @endif
                                        </div>
                                    </button>
                                @else
                                    <div
                                        class="relative flex items-center justify-between gap-2 bg-gradient-to-r from-[#AE5877] via-[#974261] to-[#7D2F4D] px-5 py-3 border-b border-[#DFCCA4]/35">
                                        <span class="inline-flex items-center gap-1.5 text-[9px] font-bold uppercase tracking-[0.26em] text-[#F4E6C8]">
                                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#F0B6C8]"></span>
                                            <span>Chapter {{ $angkaRomawi }}</span>
                                        </span>
                                        @if (!empty($cerita['tanggal']))
                                            <span
                                                class="rounded-full bg-[#FBF3F5] border border-[#DFCCA4]/70 px-2.5 py-0.5 text-[8.5px] font-bold uppercase tracking-wider text-[#923E5D]">
                                                {{ $cerita['tanggal'] }}
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                {{-- Panel Narasi Velvet Rosewood Ringkas di Dasar Potret --}}
                                <div class="relative z-10 {{ $fotoCeritaUrl ? '-mt-6 pt-1' : 'pt-4' }} px-5 pb-5 text-center space-y-2 overflow-hidden">
                                    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-45 rose-pola-gelap"></div>
                                    <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                        decoding="async"
                                        class="pointer-events-none absolute -bottom-2 -left-2 w-12 -scale-y-100 opacity-24">
                                    <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                        decoding="async"
                                        class="pointer-events-none absolute -bottom-2 -right-2 w-12 -scale-x-100 -scale-y-100 opacity-24">

                                    <h3 data-gsap="{{ $sisiKiri ? 'kiri' : 'kanan' }}"
                                        class="relative z-10 rose-serif text-[1.35rem] sm:text-[1.45rem] font-bold text-white leading-snug drop-shadow-[0_2px_10px_rgba(110,36,64,0.5)]">
                                        {{ $cerita['judul'] ?? '' }}
                                    </h3>

                                    <div data-gsap="garis" aria-hidden="true" class="relative z-10 flex items-center justify-center gap-2.5">
                                        <span class="h-px w-9 bg-gradient-to-r from-transparent to-[#DFCCA4]/80"></span>
                                        <span class="w-1.5 h-1.5 rotate-45 bg-[#F0B6C8]"></span>
                                        <span class="h-px w-9 bg-gradient-to-l from-transparent to-[#DFCCA4]/80"></span>
                                    </div>

                                    <p data-gsap="teks" data-gsap-delay="0.06"
                                        class="relative z-10 text-xs text-[#F5E4EB]/92 leading-[1.72] max-w-[265px] mx-auto">
                                        {{ $cerita['cerita'] ?? '' }}
                                    </p>

                                    <div aria-hidden="true" class="relative z-10 pt-0.5 flex justify-center">
                                        <img src="{{ $asetRose['garland'] }}" alt="" loading="lazy" decoding="async"
                                            class="w-20 opacity-80">
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                {{-- Simpul Akhir Alur di Tengah Bawah --}}
                <div class="relative z-10 mt-9 flex flex-col items-center gap-2">
                    <div data-alur-akhir aria-hidden="true"
                        class="alur-akhir flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-b from-[#C06D8B] to-[#853553] border-2 border-[#DFCCA4] text-[#FBF3F5] shadow-md">
                        <svg class="w-4 h-4 text-[#F0B6C8]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/88 border border-[#D8B982]/60 px-3.5 py-1 shadow-2xs">
                        <span class="text-[9.5px] font-bold uppercase tracking-[0.24em] text-[#A85271]">
                            Menuju Hari Bahagia
                        </span>
                        <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#C95880]"></span>
                        <span class="font-serif text-[10px] font-bold tracking-[0.14em] text-[#C95880]">
                            {{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    {{-- Galeri: Latar Velvet Rosewood Gelap Kontras dengan Bingkai Foto Tipis --}}
    <section data-layout-galeri="rose" data-galeri-kolase-rose
        class="relative bg-gradient-to-b from-[#8A3755] via-[#9C4766] to-[#762A47] px-4 sm:px-5 py-16 text-[#FBF3F5] overflow-hidden border-y border-[#D8B982]/32">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 75% 48% at 50% 0%, rgba(244,230,200,0.12) 0%, transparent 65%), radial-gradient(ellipse 65% 45% at 50% 100%, rgba(240,182,200,0.10) 0%, transparent 68%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 rose-pola-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 14%, rgba(0,0,0,0.95) 86%, transparent 100%);"></div>
        <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -left-2 w-24 opacity-28">
        <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-2 -right-2 w-24 -scale-x-100 opacity-28">
        <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-1 -left-2 w-24 -scale-y-100 opacity-22">
        <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute bottom-1 -right-2 w-24 -scale-x-100 -scale-y-100 opacity-22">

        <div class="relative z-10 max-w-md mx-auto space-y-7">
            <div data-scroll-scrub class="text-center overflow-hidden space-y-2">
                <img src="{{ $asetRose['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun" class="w-36 mx-auto opacity-95 drop-shadow-[0_4px_12px_rgba(102,32,58,0.4)]">
                <div data-gsap="kiri">
                    <h2 class="scroll-scrub-kiri font-kaligrafi text-[2.45rem] sm:text-[2.7rem] tracking-[0.02em] text-[#FBF3F5] leading-tight">
                        {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}
                    </h2>
                </div>
                <div data-gsap="kanan" data-gsap-delay="0.06">
                    <div class="scroll-scrub-kanan flex items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#F4E6C8]">
                        <span class="h-px w-10 bg-[#F4E6C8]/55"></span>
                        <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                        <span class="h-px w-10 bg-[#F4E6C8]/55"></span>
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
                            class="group relative block w-full overflow-hidden bg-[#8A3755] border border-[#F4E6C8]/35 shadow-[0_16px_32px_-16px_rgba(110,36,64,0.46)] cursor-pointer kartu-3d {{ $kelasKolom }}">
                            <img src="{{ $urlFotoGaleri }}"
                                alt="{{ $foto->keterangan ?: 'Galeri ' . $undangan->nama_panggilan_pria . ' & ' . $undangan->nama_panggilan_wanita }}"
                                loading="lazy" decoding="async"
                                class="block w-full h-full object-cover object-[50%_20%] group-hover:scale-105 transition duration-700">
                            @if ($foto->keterangan)
                                <span
                                    class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#6D233E]/85 via-[#6D233E]/30 to-transparent px-3 pt-7 pb-2.5 text-left text-[10.5px] font-medium text-[#FBF3F5] opacity-0 group-hover:opacity-100 transition duration-300">
                                    {{ $foto->keterangan }}
                                </span>
                            @endif
                        </button>
                    @endif
                @endforeach
            </div>

            <div data-gsap="garis"
                class="flex flex-col items-center justify-center gap-2.5 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#F4E6C8]/88">
                <div class="flex items-center justify-center gap-3">
                    <span class="h-px w-10 bg-[#F4E6C8]/45"></span>
                    <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                    <span class="h-px w-10 bg-[#F4E6C8]/45"></span>
                </div>
                <img src="{{ $asetRose['garland'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="w-36 opacity-88">
            </div>
        </div>
    </section>
@endif

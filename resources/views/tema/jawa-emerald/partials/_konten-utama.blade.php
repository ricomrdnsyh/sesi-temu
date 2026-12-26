@if ($undangan->fiturAktif('ayat_pembuka'))
    <section data-section-pembuka="emerald"
        class="relative bg-[#0C2B22] shadow-[0_0_0_2px_#0C2B22] text-[#102E25] overflow-hidden">
        <div aria-hidden="true" data-gsap="turun" class="pointer-events-none w-full overflow-hidden">
            <img src="{{ $asetEmerald['kawungEmerald'] }}" alt="" loading="lazy" decoding="async"
                class="w-full h-14 sm:h-16 object-cover object-center opacity-35">
        </div>

        <div class="relative z-10 px-5 py-6">
            <div
                class="relative rounded-t-[3.5rem] rounded-b-[1.75rem] bg-[#FAF6EC] shadow-2xl overflow-hidden border-2 border-[#D4B46A]/70 kartu-3d">
                <img src="{{ $asetEmerald['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="pointer-events-none absolute top-0 left-0 w-20 opacity-70 z-10">
                <img src="{{ $asetEmerald['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="pointer-events-none absolute top-0 right-0 w-20 -scale-x-100 opacity-70 z-10">

                @if (!$tanpaFoto && !empty($urlFotoPembuka))
                    <div data-gsap="potret" class="relative z-10 px-4 pt-5">
                        <div class="overflow-hidden rounded-t-[8.5rem] rounded-b-2xl border-2 border-[#D4B46A]/75 shadow-lg">
                            <img src="{{ $urlFotoPembuka }}"
                                alt="{{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                                data-gsap-scrub="foto" loading="lazy" decoding="async"
                                class="w-full aspect-[4/4.2] object-cover object-top">
                        </div>
                    </div>
                @endif

                <div class="relative z-10 px-6 py-8 text-center space-y-5">
                    <div class="grid grid-cols-3 items-center max-w-[185px] mx-auto text-[#0C2B22]">
                        <span data-gsap="kiri"
                            class="fx-slide-left font-serif text-4xl sm:text-5xl font-semibold tracking-wider">
                            {{ $undangan->inisialPria() }}
                        </span>
                        <span data-gsap="mekar" data-gsap-delay="0.08"
                            class="font-kaligrafi text-3xl text-[#A8853D]">&amp;</span>
                        <span data-gsap="kanan"
                            class="fx-slide-right font-serif text-4xl sm:text-5xl font-semibold tracking-wider">
                            {{ $undangan->inisialWanita() }}
                        </span>
                    </div>

                    <div data-gsap="garis" aria-hidden="true" class="flex justify-center">
                        <img src="{{ $asetEmerald['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                            class="w-44 sm:w-52 opacity-85">
                    </div>

                    @if ($undangan->kutipan_ayat)
                        <blockquote data-gsap="teks" data-gsap-delay="0.08"
                            class="font-serif text-[15px] sm:text-base leading-relaxed text-[#14372C]">
                            &ldquo;{{ $undangan->kutipan_ayat }}&rdquo;
                        </blockquote>
                    @endif
                </div>
            </div>
        </div>

        <div aria-hidden="true" data-gsap="naik" class="pointer-events-none w-full overflow-hidden">
            <img src="{{ $asetEmerald['kawungEmerald'] }}" alt="" loading="lazy" decoding="async"
                class="w-full h-14 sm:h-16 object-cover object-center opacity-35">
        </div>
    </section>
@endif

{{-- Profil Mempelai: Paviliun Gebyok Pandawa (Kanopi Ukiran Gebyok Zamrud-Emas & Plakat Gading Keraton) --}}
<section data-layout-mempelai="emerald"
    class="relative py-14 px-5 overflow-hidden backdrop-blur-[2px]"
    style="background: linear-gradient(180deg, rgba(250,246,236,0.90) 0%, rgba(250,246,236,0.82) 52%, rgba(250,246,236,0.88) 100%);">
    <img src="{{ $asetEmerald['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-1 left-0 w-20 sm:w-24 opacity-40">
    <img src="{{ $asetEmerald['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-1 right-0 w-20 sm:w-24 -scale-x-100 opacity-40">

    <div class="relative z-10 mx-auto max-w-[404px] space-y-9 text-center">
        {{-- Tajuk Pembuka Mempelai Terbuka (Tanpa Kotak Kartu) --}}
        <div class="px-2 space-y-2.5">
            <div data-gsap="turun">
                <img src="{{ $asetEmerald['gununganEmas'] }}" alt="" loading="lazy" decoding="async"
                    class="w-11 mx-auto drop-shadow-[0_4px_10px_rgba(12,43,34,0.25)] animasi-ayun-3d">
            </div>

            <div data-gsap="turun" data-gsap-delay="0.04" class="flex items-center justify-center gap-2.5 pt-0.5">
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#B89242]"></span>
                <p class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#8A6922]">
                    The Bride &amp; Groom
                </p>
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#B89242]"></span>
            </div>

            <h2 data-gsap="naik"
                class="font-kaligrafi text-[2.35rem] sm:text-[2.6rem] leading-[1.12] text-[#0C2B22]">
                {{ $undangan->teksKustom('judul_mempelai', 'We Are Getting Married!') }}
            </h2>

            <p data-gsap="teks" data-gsap-delay="0.08"
                class="mx-auto max-w-[305px] text-xs text-[#143B2F]/85 leading-relaxed">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan upacara pernikahan putra-putri kami:') }}
            </p>

            <div data-gsap="garis" aria-hidden="true" class="pt-1 flex justify-center">
                <img src="{{ $asetEmerald['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                    class="w-36 sm:w-40 opacity-85">
            </div>
        </div>

        @php
            $daftarMempelaiEmerald = [
                [
                    'nomor' => '01',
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
                    'arah' => 'kiri',
                ],
                [
                    'nomor' => '02',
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
                    'arah' => 'kanan',
                ],
            ];
        @endphp

        <div class="space-y-8">
            @foreach ($daftarMempelaiEmerald as $m)
                {{-- Kartu Paviliun Gebyok Pandawa: Kanopi Ukiran Gebyok Zamrud + Plakat Gading --}}
                <article data-gsap="kartu"
                    class="group relative rounded-[2rem] border-2 border-[#D4B46A]/85 bg-[#FAF6EC] text-[#0C2B22] shadow-[0_26px_54px_-16px_rgba(4,16,12,0.48)] overflow-hidden kartu-3d">

                    {{-- Bagian Atas: Panggung Gebyok Zamrud Gelap --}}
                    <div class="relative bg-[#0C2B22] pt-20 sm:pt-24 pb-8 px-5 overflow-hidden">
                        {{-- Kanopi Ukiran Gebyok Kudus-Surakarta (Zamrud & Emas Prada) --}}
                        <img src="{{ $asetEmerald['mahkotaGebyok'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute inset-x-0 top-0 w-full h-auto object-cover object-top z-10"
                            style="-webkit-mask-image: linear-gradient(180deg, #000 58%, transparent 100%); mask-image: linear-gradient(180deg, #000 58%, transparent 100%);">

                        {{-- Pendar Emas Lembut di Balik Potret --}}
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
                            style="background: radial-gradient(ellipse 72% 62% at 50% 62%, rgba(212,180,106,0.22) 0%, transparent 72%);">
                        </div>

                        {{-- Potret Kubah Lengkung Ramping Tepat di Bawah Lengkung Gebyok --}}
                        <div data-gsap="potret" class="relative z-20 mx-auto w-[224px] sm:w-[242px]">
                            <div
                                class="rounded-t-[7.5rem] rounded-b-[1.35rem] bg-gradient-to-b from-[#F2E2B2] via-[#D4B46A] to-[#9E7A30] p-[2px] shadow-[0_20px_40px_-12px_rgba(3,12,9,0.85)]">
                                <div class="rounded-t-[7.35rem] rounded-b-[1.22rem] bg-[#081F18] p-[4px]">
                                    <div
                                        class="relative aspect-[4/4.85] rounded-t-[7.1rem] rounded-b-[1rem] overflow-hidden bg-[#081F18]">
                                        @if (!$tanpaFoto && $m['foto'])
                                            <div data-gsap-scrub="foto" class="w-full h-full">
                                                <img src="{{ $m['foto'] }}" alt="{{ $m['lengkap'] }}" loading="lazy"
                                                    decoding="async"
                                                    class="w-full h-full object-cover object-[50%_14%] scale-[1.02] group-hover:scale-[1.06] transition duration-700">
                                            </div>
                                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                                style="background: linear-gradient(180deg, rgba(6,22,17,0.12) 0%, rgba(6,22,17,0) 42%, rgba(6,22,17,0.28) 100%);">
                                            </div>
                                        @else
                                            <div
                                                class="w-full h-full flex flex-col items-center justify-center gap-2 bg-gradient-to-b from-[#1A4B3C] via-[#0C2B22] to-[#071D17] text-[#F2E2B2]">
                                                <span
                                                    class="text-[9px] font-semibold uppercase tracking-[0.34em] text-[#D4B46A]/90">{{ $m['labelInggris'] }}</span>
                                                <span
                                                    class="font-serif text-7xl font-bold leading-none drop-shadow">{{ $m['inisial'] }}</span>
                                                <span aria-hidden="true" class="h-px w-12 bg-[#D4B46A]/65 mt-1"></span>
                                            </div>
                                        @endif

                                        <span aria-hidden="true"
                                            class="pointer-events-none absolute inset-2 rounded-t-[6.6rem] rounded-b-[0.75rem] border border-[#F2E2B2]/38"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Garis Molding Prada Emas Pemisah Panggung Gebyok & Plakat Gading --}}
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-x-0 bottom-0 h-[3px] bg-gradient-to-r from-[#0C2B22] via-[#E5C987] to-[#0C2B22] z-20">
                        </div>
                    </div>

                    {{-- Lencana Peran Mengapung di Pertemuan Panggung Gebyok & Plakat Gading --}}
                    <div data-gsap="mekar" class="relative z-30 -mt-3.5 flex justify-center">
                        <span
                            class="inline-flex items-center gap-2 rounded-full bg-[#0C2B22] border border-[#E5C987]/90 px-4 py-1 text-[9px] font-bold uppercase tracking-[0.26em] text-[#F2E2B2] shadow-[0_8px_18px_-6px_rgba(4,16,12,0.75)]">
                            <span class="text-[#D4B46A]">{{ $m['nomor'] }}</span>
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#E5C987]"></span>
                            <span>{{ $m['peran'] }}</span>
                        </span>
                    </div>

                    {{-- Bagian Bawah: Plakat Biodata Gading Keraton --}}
                    <div data-gsap="{{ $m['arah'] }}"
                        class="relative bg-gradient-to-b from-[#FAF6EC] to-[#F2E8D5] px-6 pt-4 pb-7 text-center overflow-hidden">
                        <img src="{{ $asetEmerald['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute bottom-1.5 left-1.5 w-12 -scale-y-100 opacity-30">
                        <img src="{{ $asetEmerald['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute bottom-1.5 right-1.5 w-12 -scale-x-100 -scale-y-100 opacity-30">

                        <div class="relative z-10 space-y-2">
                            <h3 class="font-kaligrafi text-[2.7rem] sm:text-[2.95rem] leading-[1.06] text-[#0C2B22]">
                                {{ $m['panggilan'] }}
                            </h3>

                            <p class="font-serif text-[14.5px] sm:text-[15.5px] font-bold tracking-[0.01em] text-[#143B2F] leading-snug">
                                {{ $m['lengkap'] }}
                            </p>

                            <div aria-hidden="true" class="flex justify-center pt-0.5">
                                <img src="{{ $asetEmerald['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                                    class="w-32 sm:w-36 opacity-80">
                            </div>

                            @if ($m['ayah'] || $m['ibu'])
                                <div class="pt-1 space-y-0.5">
                                    <p class="text-[9.5px] font-bold uppercase tracking-[0.26em] text-[#8A6922]">
                                        {{ $m['labelOrtu'] }}
                                    </p>
                                    <p class="text-xs sm:text-[13px] text-[#143B2F]/88 leading-relaxed max-w-[290px] mx-auto">
                                        {{ $m['ayah'] }} &amp; {{ $m['ibu'] }}
                                    </p>
                                </div>
                            @endif

                            @if ($m['instagram'] !== '')
                                <div class="pt-2">
                                    <a href="https://instagram.com/{{ $m['instagram'] }}" target="_blank" rel="noopener"
                                        class="inline-flex items-center gap-1.5 rounded-full bg-[#0C2B22] border border-[#D4B46A]/80 px-4 py-1.5 text-[11px] font-semibold tracking-wide text-[#F2E2B2] shadow-sm hover:bg-[#143B2F] active:scale-95 transition">
                                        <svg class="w-3.5 h-3.5 text-[#D4B46A] shrink-0" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.1" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                            <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                                        </svg>
                                        <span>{{ $m['instagram'] }}</span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </article>

                @if ($loop->first)
                    <div class="flex items-center justify-center gap-3.5 py-1" aria-hidden="true">
                        <span data-gsap="garis"
                            class="h-px flex-1 max-w-[92px] bg-gradient-to-r from-transparent via-[#B89242] to-[#0C2B22]/75"></span>
                        <div data-gsap="mekar" class="relative w-12 h-12 flex items-center justify-center">
                            <span
                                class="absolute -inset-1 rounded-full border border-dashed border-[#D4B46A]/85 animasi-orbit"></span>
                            <div
                                class="w-10 h-10 rounded-full bg-gradient-to-b from-[#174638] to-[#081F18] border-[1.5px] border-[#D4B46A] shadow-[0_10px_24px_-6px_rgba(4,16,12,0.65)] flex items-center justify-center">
                                <span class="font-kaligrafi text-2xl text-[#F2E2B2] leading-none pt-0.5">&amp;</span>
                            </div>
                        </div>
                        <span data-gsap="garis"
                            class="h-px flex-1 max-w-[92px] bg-gradient-to-l from-transparent via-[#B89242] to-[#0C2B22]/75"></span>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    <div data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
        class="relative h-80 sm:h-[22rem] w-full overflow-hidden bg-[#0C2B22]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Momen Bahagia {{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                decoding="async" class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-[50%_40%]"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, rgba(12,43,34,0) 0%, rgba(12,43,34,0) 72%, rgba(12,43,34,0.58) 88%, #0C2B22 100%);">
        </div>
    </div>
@endif

@if ($undangan->fiturAktif('hitung_mundur') && $acaraPertama && $isoTarget)
    <section data-layout-countdown="emerald" x-data="{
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
        class="relative -mt-px bg-[#0C2B22] shadow-[0_0_0_2px_#0C2B22] text-[#FAF6EC] px-6 pt-10 pb-16 text-center overflow-hidden">
        <img src="{{ $asetEmerald['latarGerbang'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute inset-0 w-full h-full object-cover opacity-[0.045]"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 26%, rgba(0,0,0,0.85) 74%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 26%, rgba(0,0,0,0.85) 74%, transparent 100%);">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 74% 56% at 50% 48%, rgba(212,180,106,0.12) 0%, transparent 74%);">
        </div>

        <div class="relative z-10 max-w-md mx-auto space-y-5">
            <img src="{{ $asetEmerald['gununganEmas'] }}" alt="" data-gsap="turun"
                class="w-13 mx-auto drop-shadow-lg">

            <div data-gsap="naik" class="space-y-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#D4B46A]/80"></span>
                    <p class="text-[9.5px] font-semibold uppercase tracking-[0.34em] text-[#D4B46A]">
                        Menghitung Hari Bahagia
                    </p>
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#D4B46A]/80"></span>
                </div>
                <h2
                    class="font-kaligrafi text-[2.25rem] sm:text-[2.5rem] tracking-[0.02em] text-[#FAF6EC] leading-tight">
                    {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}</h2>
            </div>

            {{-- Empat Kubah Lancip Zamrud-Emas Khas Pandawa --}}
            <div class="grid grid-cols-4 gap-2 sm:gap-2.5 pt-2 panggung-3d">
                @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                    <div data-gsap="mekar" data-gsap-delay="{{ number_format($loop->index * 0.07, 2, '.', '') }}"
                        class="relative rounded-t-[999px] rounded-b-xl bg-gradient-to-b from-[#174C3C] via-[#0F3328] to-[#081F18] text-[#FAF6EC] pt-6 pb-3.5 px-1 shadow-[0_14px_28px_-10px_rgba(3,12,9,0.78)] border border-[#D4B46A]/85">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -top-1.5 left-1/2 -translate-x-1/2 h-2.5 w-2.5 rotate-45 bg-[#0C2B22] border border-[#F2E2B2]"></span>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-1 rounded-t-[999px] rounded-b-lg border border-dashed border-[#F2E2B2]/28"></span>

                        <div class="relative z-10 font-serif text-2xl sm:text-[1.85rem] font-bold leading-none text-[#FAF6EC] tabular-nums"
                            x-text="{{ $var }}"
                            x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                            00</div>
                        <span aria-hidden="true" class="relative z-10 mx-auto my-1.5 block h-1 w-1 rotate-45 bg-[#D4B46A]"></span>
                        <div class="relative z-10 text-[9px] uppercase tracking-[0.2em] font-semibold text-[#E5C987]">
                            {{ $label }}</div>
                    </div>
                @endforeach
            </div>

            <p data-gsap="teks" class="text-xs text-[#FAF6EC]/85 max-w-xs mx-auto leading-relaxed pt-1">
                {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Merupakan kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.') }}
            </p>

            @if ($googleCalUrl)
                <div data-gsap="mekar" data-gsap-delay="0.06" class="pt-1">
                    <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                        class="emerald-tombol-emas inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs sm:text-sm font-semibold transition">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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

        @if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
            {{-- Transisi Tiga Lengkung Teratai Pandawa (Triple-Scallop Lotus Arch) Emas ke Panggung Gading --}}
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-20 leading-none">
                <svg viewBox="0 0 480 44" preserveAspectRatio="none" class="block w-full h-9 sm:h-10">
                    <path d="M0 44 L0 32 Q60 12 120 30 Q240 0 360 30 Q420 12 480 32 L480 44 Z" fill="#FAF6EC" />
                    <path d="M0 32 Q60 12 120 30 Q240 0 360 30 Q420 12 480 32" fill="none" stroke="#D4B46A"
                        stroke-width="1.9" />
                    <path d="M0 27 Q60 7 120 25 Q240 -4 360 25 Q420 7 480 27" fill="none" stroke="#F2E2B2"
                        stroke-width="0.85" opacity="0.6" />
                    <circle cx="120" cy="28" r="2.6" fill="#0C2B22" stroke="#F2E2B2" stroke-width="1.2" />
                    <polygon points="240,8 245,14 240,20 235,14" fill="#0C2B22" stroke="#F2E2B2" stroke-width="1.2" />
                    <circle cx="360" cy="28" r="2.6" fill="#0C2B22" stroke="#F2E2B2" stroke-width="1.2" />
                </svg>
            </div>
        @endif
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    <section data-layout-acara="emerald"
        class="relative -mt-px bg-gradient-to-b from-[#FAF6EC] via-[#F4EEE0] to-[#ECE4D0] border-b border-[#D4B46A]/55 px-5 pt-9 pb-16 space-y-7 overflow-hidden text-[#102E25]">
        <svg aria-hidden="true" class="pointer-events-none absolute inset-0 w-full h-full opacity-[0.08]"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 10%, rgba(0,0,0,0.92) 90%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 10%, rgba(0,0,0,0.92) 90%, transparent 100%);">
            <defs>
                <pattern id="emerald-acara-kawung" width="52" height="52" patternUnits="userSpaceOnUse">
                    <path d="M26 0 L52 26 L26 52 L0 26 Z" fill="none" stroke="#8C6D2E" stroke-width="0.6" opacity="0.5" />
                    <circle cx="26" cy="26" r="15" fill="none" stroke="#1E5241" stroke-width="0.95" />
                    <circle cx="0" cy="0" r="15" fill="none" stroke="#1E5241" stroke-width="0.85" />
                    <circle cx="52" cy="0" r="15" fill="none" stroke="#1E5241" stroke-width="0.85" />
                    <circle cx="0" cy="52" r="15" fill="none" stroke="#1E5241" stroke-width="0.85" />
                    <circle cx="52" cy="52" r="15" fill="none" stroke="#1E5241" stroke-width="0.85" />
                    <polygon points="26,22 30,26 26,30 22,26" fill="#9C7A33" opacity="0.7" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#emerald-acara-kawung)" />
        </svg>
        <img src="{{ $asetEmerald['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-0 left-0 w-24 opacity-45">
        <img src="{{ $asetEmerald['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-0 right-0 w-24 -scale-x-100 opacity-45">

        <div class="relative z-10 text-center space-y-2">
            <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#D4B46A]"></span>
                <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#8C6D2E]">
                    Waktu &amp; Tempat
                </p>
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#D4B46A]"></span>
            </div>
            <h2 data-gsap="naik"
                class="font-kaligrafi text-[2.25rem] sm:text-[2.5rem] tracking-[0.02em] text-[#0C2B22] leading-tight">
                {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}
            </h2>
            <div data-gsap="garis" aria-hidden="true" class="flex justify-center">
                <img src="{{ $asetEmerald['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                    class="w-36 sm:w-40 opacity-85">
            </div>
        </div>

        <div class="relative z-10 space-y-8 max-w-[404px] mx-auto">
            @foreach ($undangan->daftarAcara as $acara)
                @php
                    $nomorAcara = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                @endphp

                <article data-gsap="kartu"
                    class="relative rounded-t-[11rem] rounded-b-[2rem] border-2 border-[#C8A456] bg-[#FFFDF8] shadow-[0_20px_44px_-16px_rgba(12,43,34,0.22)] overflow-hidden kartu-3d">
                    {{-- Latar samar lembah Joglo + veil gading transparan lembut --}}
                    <img src="{{ $asetEmerald['latarLembah'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async"
                        class="pointer-events-none absolute inset-0 w-full h-full object-cover object-bottom opacity-[0.26]">
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                        style="background: linear-gradient(180deg, rgba(250,246,236,0.78) 0%, rgba(250,246,236,0.64) 55%, rgba(242,235,217,0.76) 100%);">
                    </div>

                    {{-- Garis bingkai ganda kubah prada emas --}}
                    <div aria-hidden="true"
                        class="pointer-events-none absolute inset-2.5 rounded-t-[10.3rem] rounded-b-[1.45rem] border border-[#D4B46A]/55 z-10">
                    </div>

                    {{-- Ranting anggrek lembut di kedua sudut bawah --}}
                    <img src="{{ $asetEmerald['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async"
                        class="pointer-events-none absolute bottom-0 left-0 w-24 -scale-y-100 opacity-55 z-10">
                    <img src="{{ $asetEmerald['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async"
                        class="pointer-events-none absolute bottom-0 right-0 w-24 -scale-x-100 -scale-y-100 opacity-55 z-10">

                    {{-- Puncak Kubah: Finial Sulur Emas, Pill Nomor Acara, & Judul Kaligrafi --}}
                    <div class="relative z-20 px-7 pt-11 pb-6 text-center space-y-2.5">
                        <svg aria-hidden="true" viewBox="0 0 120 26" fill="none"
                            class="w-24 mx-auto text-[#B89242] opacity-90">
                            <path d="M12 18 C28 18 38 6 60 6 C82 6 92 18 108 18" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" />
                            <path d="M28 21 C42 21 48 13 60 13 C72 13 78 21 92 21" stroke="currentColor" stroke-width="0.9" opacity="0.65" stroke-linecap="round" />
                            <polygon points="60,2 65,7 60,12 55,7" fill="#0C2B22" stroke="#D4B46A" stroke-width="1.2" />
                            <circle cx="12" cy="18" r="2" fill="currentColor" />
                            <circle cx="108" cy="18" r="2" fill="currentColor" />
                        </svg>

                        <div data-gsap="turun">
                            <span
                                class="inline-flex items-center gap-2 rounded-full border border-[#D4B46A]/75 bg-[#0C2B22] px-4 py-1 text-[9.5px] font-semibold uppercase tracking-[0.28em] text-[#F2E2B2] shadow-sm">
                                <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#D4B46A]"></span>
                                <span>Acara {{ $nomorAcara }}</span>
                                <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#D4B46A]"></span>
                            </span>
                        </div>

                        <h3 data-gsap="mekar" data-gsap-delay="0.06"
                            class="font-kaligrafi text-[2.15rem] sm:text-[2.35rem] leading-[1.14] text-[#0C2B22] pt-1">
                            {{ $acara->nama_acara }}
                        </h3>
                    </div>

                    {{-- Pita Medali Tanggal & Waktu Deep Emerald (Gaya Tiket Serat Ulem) --}}
                    <div class="relative z-20 mx-3.5 rounded-2xl bg-gradient-to-r from-[#081F18] via-[#10352A] to-[#081F18] border border-[#D4B46A]/75 px-3.5 py-4 text-[#FAF6EC] shadow-[0_12px_28px_-10px_rgba(7,26,20,0.65)]">
                        {{-- Takik tiket setengah lingkaran kiri & kanan --}}
                        <span aria-hidden="true"
                            class="pointer-events-none absolute top-1/2 -left-2.5 -translate-y-1/2 h-5 w-5 rounded-full bg-[#FAF6EC] border-r border-[#D4B46A]/75"></span>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute top-1/2 -right-2.5 -translate-y-1/2 h-5 w-5 rounded-full bg-[#FAF6EC] border-l border-[#D4B46A]/75"></span>

                        <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-2.5 px-2">
                            {{-- Kiri: Hari & Bulan Tahun --}}
                            <div data-gsap="kiri" class="text-right pr-1 leading-tight space-y-0.5">
                                <p class="text-[9.5px] font-bold uppercase tracking-[0.22em] text-[#D4B46A]">
                                    {{ $acara->tanggal_acara->locale('id')->translatedFormat('l') }}
                                </p>
                                <p class="font-serif text-xs sm:text-[13px] font-semibold uppercase tracking-[0.1em] text-[#FAF6EC]">
                                    {{ $acara->tanggal_acara->locale('id')->translatedFormat('F') }}
                                </p>
                                <p class="text-[10.5px] font-semibold tracking-[0.22em] text-[#F2E2B2]/85">
                                    {{ $acara->tanggal_acara->format('Y') }}
                                </p>
                            </div>

                            {{-- Tengah: Stempel Lingkaran Tanggal --}}
                            <div data-gsap="mekar" class="relative flex items-center justify-center">
                                <span aria-hidden="true"
                                    class="absolute -inset-1 rounded-full border border-dashed border-[#D4B46A]/70"></span>
                                <div
                                    class="h-14 w-14 sm:h-15 sm:w-15 rounded-full bg-gradient-to-b from-[#FFFDF7] to-[#EFE6D2] border-2 border-[#D4B46A] shadow-[0_6px_16px_rgba(0,0,0,0.45)] flex items-center justify-center">
                                    <span class="font-serif text-[1.95rem] sm:text-[2.1rem] font-bold leading-none text-[#0C2B22]">
                                        {{ $acara->tanggal_acara->format('d') }}
                                    </span>
                                </div>
                            </div>

                            {{-- Kanan: Waktu & Zona --}}
                            <div data-gsap="kanan" class="text-left pl-1 leading-tight space-y-0.5">
                                <p class="text-[9.5px] font-bold uppercase tracking-[0.22em] text-[#D4B46A]">
                                    Pukul
                                </p>
                                <p class="text-xs sm:text-[13px] font-bold text-[#FAF6EC] whitespace-nowrap">
                                    {{ substr($acara->waktu_mulai, 0, 5) }}
                                    @if ($acara->waktu_selesai)
                                        &ndash; {{ substr($acara->waktu_selesai, 0, 5) }}
                                    @else
                                        &ndash; Selesai
                                    @endif
                                </p>
                                <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-[#F2E2B2]/85">
                                    {{ $acara->zona_waktu }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Lokasi & Tombol Google Maps --}}
                    <div class="relative z-20 px-6 pt-6 pb-9 text-center text-[#102E25] space-y-4">
                        <div class="space-y-1.5">
                            <div data-gsap="turun"
                                class="mx-auto inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#0C2B22] border border-[#D4B46A] text-[#F2E2B2] shadow-sm"
                                aria-hidden="true">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                </svg>
                            </div>
                            <p data-gsap="naik"
                                class="font-serif text-[1.08rem] sm:text-lg font-bold text-[#09211A] leading-snug pt-1">
                                {{ $acara->nama_tempat }}
                            </p>
                            <p data-gsap="teks" data-gsap-delay="0.06"
                                class="text-xs text-[#234A3E]/85 leading-relaxed max-w-[270px] mx-auto">
                                {{ $acara->alamat_lengkap }}
                            </p>
                        </div>

                        @if ($acara->link_maps)
                            <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-0.5">
                                <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                    class="inline-flex items-center gap-2 rounded-full bg-[#0C2B22] border border-[#D4B46A]/85 px-6 py-2.5 text-xs font-semibold tracking-wide text-[#F2E2B2] shadow-[0_10px_22px_-8px_rgba(7,26,20,0.55)] hover:bg-[#144033] transition active:scale-95">
                                    <svg class="w-3.5 h-3.5 text-[#D4B46A]" viewBox="0 0 24 24" fill="currentColor"
                                        aria-hidden="true">
                                        <path
                                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                    </svg>
                                    <span>Buka Google Maps</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endif

@if ($adaDressCode || (!empty($live['aktif']) && !empty($live['link'])))
    <section class="relative py-12 px-5 space-y-6">
        @if ($adaDressCode)
            <div data-section-dress-code="emerald" data-gsap="kartu"
                class="relative rounded-[22px] border-[3px] border-[#D4B46A] bg-[#FAF6EC]/95 px-6 py-9 text-center text-[#102E25] shadow-xl space-y-4 overflow-hidden kartu-3d">
                <div aria-hidden="true" data-gsap="bunga-sudut-kiri" class="pointer-events-none absolute top-0 left-0 w-18">
                    <img src="{{ $asetEmerald['anggrekSudut'] }}" alt="" loading="lazy" decoding="async"
                        class="w-full opacity-55">
                </div>
                <div aria-hidden="true" data-gsap="bunga-sudut-kanan" class="pointer-events-none absolute top-0 right-0 w-18">
                    <img src="{{ $asetEmerald['anggrekSudut'] }}" alt="" loading="lazy" decoding="async"
                        class="w-full -scale-x-100 opacity-55">
                </div>
                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[1.9rem] sm:text-[2.1rem] tracking-[0.01em] text-[#0C2B22] leading-tight">
                    Dress Code</h2>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 text-xs sm:text-sm text-[#234A3E]/85 leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="relative z-10 flex items-center justify-center gap-3.5 pt-2">
                        @foreach ($dressCodeWarna as $hexWarna)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                title="{{ $hexWarna }}"
                                class="h-11 w-11 rounded-full ring-2 ring-white shadow-[0_6px_14px_rgba(12,43,34,0.24)] border border-[#D4B46A]/65"
                                style="background-color: {{ $hexWarna }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="relative rounded-[22px] border-[3px] border-[#D4B46A] bg-[#FAF6EC]/95 px-6 py-9 text-center text-[#102E25] shadow-xl space-y-3 overflow-hidden kartu-3d">
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[1.9rem] sm:text-[2.1rem] tracking-[0.01em] text-[#0C2B22] leading-tight">
                    Live Streaming</h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="text-xs sm:text-sm text-[#234A3E]/85 leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-2">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="emerald-tombol-emas inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-semibold transition">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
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

{{-- Our Love Story: alur cerita scroll-driven SVG emas interaktif (seperti tema flagship lain) --}}
@if ($undangan->fiturAktif('cerita_cinta') && !empty($ceritaList))
    <section data-layout-cerita="emerald"
        class="relative bg-[#FAF6EC] border-t border-[#D4B46A]/55 px-4 pt-14 pb-20 overflow-hidden">
        <svg aria-hidden="true" class="pointer-events-none absolute inset-0 w-full h-full opacity-[0.075]"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 14%, rgba(0,0,0,0.92) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 14%, rgba(0,0,0,0.92) 86%, transparent 100%);">
            <defs>
                <pattern id="emerald-cerita-kawung" width="48" height="48" patternUnits="userSpaceOnUse">
                    <circle cx="24" cy="24" r="14" fill="none" stroke="#8C6D2E" stroke-width="0.65" />
                    <circle cx="0" cy="0" r="14" fill="none" stroke="#8C6D2E" stroke-width="0.55" />
                    <circle cx="48" cy="0" r="14" fill="none" stroke="#8C6D2E" stroke-width="0.55" />
                    <circle cx="0" cy="48" r="14" fill="none" stroke="#8C6D2E" stroke-width="0.55" />
                    <circle cx="48" cy="48" r="14" fill="none" stroke="#8C6D2E" stroke-width="0.55" />
                    <circle cx="24" cy="24" r="2.2" fill="#8C6D2E" opacity="0.6" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#emerald-cerita-kawung)" />
        </svg>
        <img src="{{ $asetEmerald['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-0 left-0 w-24 opacity-45">
        <img src="{{ $asetEmerald['anggrekSudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-0 right-0 w-24 -scale-x-100 opacity-45">

        <div class="relative z-10 max-w-md mx-auto">
            <div data-scroll-scrub class="text-center mb-6 overflow-hidden space-y-2 py-1">
                <div data-gsap="turun">
                    <img src="{{ $asetEmerald['gununganEmas'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" class="w-12 mx-auto opacity-95 drop-shadow-sm animasi-ayun-3d">
                </div>
                <div data-gsap="kiri">
                    <div class="scroll-scrub-kiri flex items-center justify-center gap-2.5">
                        <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#D4B46A]"></span>
                        <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#8C6D2E]">
                            {{ $undangan->teksKustom('judul_cerita', 'Our Love Story') }}
                        </p>
                        <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#D4B46A]"></span>
                    </div>
                </div>
                <div data-gsap="kanan" data-gsap-delay="0.06">
                    <h2 class="scroll-scrub-kanan font-kaligrafi text-[2.4rem] sm:text-[2.65rem] leading-tight text-[#0C2B22]">
                        {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                    </h2>
                </div>
                <div data-gsap="garis" aria-hidden="true" class="flex justify-center">
                    <img src="{{ $asetEmerald['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                        class="w-36 sm:w-40 opacity-80">
                </div>
            </div>

            <div data-alur-cerita class="relative pt-2 pb-4">
                <svg data-alur-svg aria-hidden="true" preserveAspectRatio="none"
                    class="pointer-events-none absolute inset-0 w-full h-full z-0 overflow-visible">
                    <defs>
                        <linearGradient id="alurEmasEmerald" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#F2E2B2" />
                            <stop offset="35%" stop-color="#D4B46A" />
                            <stop offset="70%" stop-color="#0C2B22" />
                            <stop offset="100%" stop-color="#D4B46A" />
                        </linearGradient>
                    </defs>
                    <path data-alur-jejak fill="none" stroke="#0C2B22" stroke-opacity="0.28" stroke-width="2"
                        stroke-dasharray="5 7" stroke-linecap="round" />
                    <path data-alur-pendar fill="none" stroke="#D4B46A" stroke-opacity="0.45" stroke-width="7"
                        stroke-linecap="round" />
                    <path data-alur-garis fill="none" stroke="url(#alurEmasEmerald)" stroke-width="2.75"
                        stroke-linecap="round" />
                </svg>

                <div data-alur-penanda aria-hidden="true"
                    class="pointer-events-none absolute top-0 left-0 z-30 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300">
                    <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#D4B46A]/75"></span>
                    <span
                        class="relative h-3 w-3 rotate-45 rounded-[2px] bg-[#FAF6EC] border-2 border-[#0C2B22] shadow-[0_0_16px_rgba(212,180,106,0.95)]"></span>
                </div>

                <div class="relative z-10 flex justify-center mb-10">
                    <span data-alur-mulai aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#0C2B22] border-2 border-[#D4B46A] shadow-[0_0_0_5px_rgba(212,180,106,0.28)]">
                        <span class="h-1.5 w-1.5 rotate-45 bg-[#FAF6EC]"></span>
                    </span>
                </div>

                <div class="relative z-10 space-y-12">
                    @foreach ($ceritaList as $idx => $cerita)
                        @php
                            $urlFotoBab =
                                !$tanpaFoto && !empty($cerita['foto'])
                                    ? \App\Support\MediaPublik::url((string) $cerita['foto'])
                                    : null;
                            $nomorBab = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                            $sisiKiri = $idx % 2 === 0;
                        @endphp

                        <div data-alur-bab class="relative {{ $sisiKiri ? 'pl-11 sm:pl-12' : 'pr-11 sm:pr-12' }}">
                            <div data-alur-titik aria-hidden="true"
                                class="alur-titik absolute top-10 {{ $sisiKiri ? 'left-0' : 'right-0' }} z-20 flex h-8 w-8 items-center justify-center rounded-full bg-[#FAF6EC] border-2 border-[#D4B46A] text-[10.5px] font-serif font-bold text-[#0C2B22] shadow-md">
                                {{ $nomorBab }}
                            </div>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-[55px] {{ $sisiKiri ? 'left-8 bg-gradient-to-r' : 'right-8 bg-gradient-to-l' }} z-10 h-[1.5px] w-3 sm:w-4 from-[#D4B46A]/85 to-[#D4B46A]/25"></span>

                            <article data-alur-kartu
                                class="alur-kartu group relative rounded-[1.75rem] bg-[#FAF6EC]/95 border border-[#D4B46A]/75 shadow-[0_18px_40px_-14px_rgba(7,26,20,0.28)] overflow-hidden kartu-3d">
                                @if ($urlFotoBab)
                                    <div data-gsap="potret"
                                        class="relative overflow-hidden bg-[#0C2B22] border-b border-[#D4B46A]/60">
                                        <div data-gsap-scrub="foto" class="w-full">
                                            <img src="{{ $urlFotoBab }}"
                                                alt="{{ $cerita['judul'] ?? 'Cerita Cinta' }}" loading="lazy"
                                                decoding="async"
                                                class="w-full aspect-[16/10] object-cover object-[50%_22%] group-hover:scale-105 transition duration-700">
                                        </div>
                                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                            style="background: linear-gradient(180deg, rgba(7,26,20,0.12) 0%, rgba(7,26,20,0) 42%, rgba(12,43,34,0.72) 100%);">
                                        </div>

                                        @if (!empty($cerita['tanggal']))
                                            <span
                                                class="absolute top-3 {{ $sisiKiri ? 'right-3.5' : 'left-3.5' }} rounded-full bg-[#FAF6EC]/94 backdrop-blur-sm border border-[#D4B46A]/70 px-2.5 py-0.5 text-[9.5px] font-bold tracking-wide text-[#0C2B22] shadow-sm">
                                                {{ $cerita['tanggal'] }}
                                            </span>
                                        @endif

                                        <span
                                            class="absolute bottom-2.5 {{ $sisiKiri ? 'left-3.5' : 'right-3.5' }} inline-flex items-center gap-1.5 rounded-full bg-[#0C2B22]/85 backdrop-blur-sm border border-[#D4B46A]/70 px-2.5 py-0.5 text-[9.5px] font-bold uppercase tracking-[0.2em] text-[#F2E2B2]">
                                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#D4B46A]"></span>
                                            <span>Bab {{ $idx + 1 }}</span>
                                        </span>
                                    </div>
                                @else
                                    <div
                                        class="relative flex items-center justify-between gap-2 bg-gradient-to-r from-[#133D31] via-[#0C2B22] to-[#081F18] px-5 py-3 border-b border-[#D4B46A]/70">
                                        <span data-gsap="kiri"
                                            class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[0.24em] text-[#F2E2B2]">
                                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#D4B46A]"></span>
                                            <span>Bab {{ $idx + 1 }}</span>
                                        </span>
                                        @if (!empty($cerita['tanggal']))
                                            <span data-gsap="kanan"
                                                class="rounded-full border border-[#D4B46A]/65 bg-[#071D17]/75 px-2.5 py-0.5 text-[9.5px] font-semibold text-[#F2E2B2]">
                                                {{ $cerita['tanggal'] }}
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                <div
                                    class="relative px-5 pt-5 pb-6 {{ $sisiKiri ? 'text-left' : 'text-right' }} space-y-2.5 text-[#102E25]">
                                    <span aria-hidden="true"
                                        class="pointer-events-none absolute bottom-2.5 {{ $sisiKiri ? 'right-2.5 border-b border-r rounded-br-sm' : 'left-2.5 border-b border-l rounded-bl-sm' }} h-3.5 w-3.5 border-[#D4B46A]/65"></span>

                                    <h3 data-gsap="{{ $sisiKiri ? 'kiri' : 'kanan' }}"
                                        class="font-serif text-[1.15rem] sm:text-xl font-bold text-[#0C2B22] leading-snug">
                                        {{ $cerita['judul'] ?? '' }}
                                    </h3>

                                    <div data-gsap="garis" aria-hidden="true"
                                        class="h-[1.5px] w-12 {{ $sisiKiri ? 'bg-gradient-to-r from-[#D4B46A] to-transparent' : 'ml-auto bg-gradient-to-l from-[#D4B46A] to-transparent' }}">
                                    </div>

                                    <p data-gsap="teks" data-gsap-delay="0.06"
                                        class="text-xs sm:text-[13.5px] text-[#1F4438]/88 leading-relaxed">
                                        {{ $cerita['cerita'] ?? '' }}
                                    </p>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="relative z-10 mt-10 flex flex-col items-center gap-2">
                    <div data-alur-akhir aria-hidden="true"
                        class="alur-akhir flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-b from-[#164235] to-[#081F18] border-2 border-[#D4B46A] text-[#FAF6EC] shadow-md">
                        <svg class="w-4 h-4 text-[#F2E2B2]" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                    <p class="rounded-full bg-[#FAF6EC] border border-[#D4B46A]/65 px-3 py-0.5 text-[9.5px] font-bold uppercase tracking-[0.28em] text-[#0C2B22]">
                        Menuju Hari Bahagia
                    </p>
                </div>
            </div>
        </div>

        @if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-20 leading-none">
                <svg viewBox="0 0 480 38" preserveAspectRatio="none" class="block w-full h-8 sm:h-9">
                    <path d="M0 38 L0 28 Q120 28 180 15 Q240 2 300 15 Q360 28 480 28 L480 38 Z" fill="#0C2B22" />
                    <path d="M0 28 Q120 28 180 15 Q240 2 300 15 Q360 28 480 28" fill="none" stroke="#D4B46A"
                        stroke-width="1.8" />
                    <path d="M0 23 Q120 23 180 10 Q240 -2 300 10 Q360 23 480 23" fill="none" stroke="#F2E2B2"
                        stroke-width="0.9" opacity="0.55" />
                </svg>
            </div>
        @endif
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    <section data-layout-galeri="emerald" class="relative -mt-px bg-[#0C2B22] shadow-[0_0_0_2px_#0C2B22] py-14 px-5 text-white overflow-hidden">
        <div data-scroll-scrub class="text-center mb-6 overflow-hidden space-y-2">
            <div data-gsap="kiri">
                <h2
                    class="scroll-scrub-kiri font-kaligrafi text-[2.2rem] sm:text-[2.45rem] tracking-[0.02em] text-[#FAF6EC] leading-tight">
                    {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}</h2>
            </div>
            <div data-gsap="kanan" data-gsap-delay="0.06">
                <div
                    class="scroll-scrub-kanan flex items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#D4B46A]">
                    <span class="h-px w-10 bg-[#D4B46A]/60"></span>
                    <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                    <span class="h-px w-10 bg-[#D4B46A]/60"></span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 items-stretch gap-3">
            @foreach ($undangan->daftarGaleri as $galeri)
                @php
                    $kelasTile = \App\Support\DataTemaUndangan::kelasGridGaleri($loop->index, $loop->count, 'keraton');
                @endphp
                <button type="button" @click="bukaGaleri(@js($galeri->urlFoto()), @js($galeri->keterangan))"
                    data-gsap="potret" data-gsap-delay="{{ number_format(($loop->index % 3) * 0.06, 2, '.', '') }}"
                    class="group relative overflow-hidden border border-[#D4B46A]/60 bg-[#071D17] shadow-xl cursor-pointer kartu-3d {{ $kelasTile }}">
                    <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri Foto' }}"
                        loading="lazy" decoding="async"
                        class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                    @if ($galeri->keterangan)
                        <span
                            class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#071D17]/92 via-[#071D17]/40 to-transparent px-3 py-2 text-left text-[10.5px] font-medium text-[#FAF6EC] opacity-0 group-hover:opacity-100 transition duration-300">
                            {{ $galeri->keterangan }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>

        <div data-gsap="garis"
            class="mt-7 flex flex-col items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#D4B46A]/85">
            <div class="flex items-center justify-center gap-3">
                <span class="h-px w-10 bg-[#D4B46A]/50"></span>
                <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                <span class="h-px w-10 bg-[#D4B46A]/50"></span>
            </div>
            <img src="{{ $asetEmerald['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="w-44 sm:w-52 opacity-80">
        </div>
    </section>
@endif

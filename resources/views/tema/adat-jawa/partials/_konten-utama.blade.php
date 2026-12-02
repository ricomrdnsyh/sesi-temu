@if ($undangan->fiturAktif('ayat_pembuka'))
    <section data-section-pembuka="keraton"
        class="relative bg-[#472A1C] shadow-[0_0_0_2px_#472A1C] text-[#2B180F] overflow-hidden">
        <img src="{{ $asetJawa['kawungAtas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            data-gsap="turun" class="pointer-events-none w-full h-16 sm:h-20 object-cover object-bottom opacity-80">

        <div class="relative z-10 px-6 py-4">
            <div
                class="relative rounded-[22px] bg-[#FFFAF5] shadow-2xl overflow-hidden border border-[#D7BB83]/50 kartu-3d">
                <img src="{{ $urlFotoLatar }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute inset-0 w-full h-full object-cover opacity-15">

                @if (!$tanpaFoto && !empty($urlFotoPembuka))
                    <div data-gsap="potret" class="relative z-10 overflow-hidden">
                        <img src="{{ $urlFotoPembuka }}"
                            alt="{{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                            loading="lazy" decoding="async"
                            class="w-full aspect-[4/4.2] object-cover object-top shadow-md">
                    </div>
                @endif

                <div class="relative z-10 px-6 py-9 text-center space-y-5">
                    <div class="grid grid-cols-3 items-center max-w-[185px] mx-auto text-[#472A1C]">
                        <span data-gsap="kiri"
                            class="fx-slide-left font-serif text-4xl sm:text-5xl font-semibold tracking-wider">
                            {{ $undangan->inisialPria() }}
                        </span>
                        <span data-gsap="mekar" data-gsap-delay="0.08"
                            class="font-kaligrafi text-3xl text-[#A38C5E]">&amp;</span>
                        <span data-gsap="kanan"
                            class="fx-slide-right font-serif text-4xl sm:text-5xl font-semibold tracking-wider">
                            {{ $undangan->inisialWanita() }}
                        </span>
                    </div>

                    <div data-gsap="garis" aria-hidden="true"
                        class="mx-auto h-px w-20 bg-gradient-to-r from-transparent via-[#C5A467]/75 to-transparent">
                    </div>

                    @if ($undangan->kutipan_ayat)
                        <blockquote data-gsap="teks" data-gsap-delay="0.08"
                            class="font-serif text-[15px] sm:text-base leading-relaxed text-[#2B180F]">
                            &ldquo;{{ $undangan->kutipan_ayat }}&rdquo;
                        </blockquote>
                    @endif
                </div>
            </div>
        </div>

        <img src="{{ $asetJawa['kawungBawah'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            data-gsap="naik" class="pointer-events-none w-full h-16 sm:h-20 object-cover object-top opacity-80">
    </section>
@endif

<section data-layout-mempelai="keraton" class="relative py-14 px-5 overflow-hidden">
    <div
        class="relative mx-auto max-w-[395px] rounded-[500px] border-[4px] border-[#D7BB83] bg-[#FFFAF5]/95 px-6 pt-16 pb-20 text-center text-[#2B180F] shadow-2xl overflow-hidden kartu-3d">
        <div class="relative z-10 space-y-6">
            <div data-gsap="turun">
                <img src="{{ $asetJawa['gununganKecil'] }}" alt="" loading="lazy" decoding="async"
                    class="w-12 mx-auto drop-shadow-sm animasi-ayun-3d">
            </div>

            <div class="space-y-2.5">
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[1.95rem] sm:text-[2.15rem] leading-[1.18] tracking-[0.01em] text-[#472A1C]">
                    {{ $undangan->teksKustom('judul_mempelai', 'We Are Getting Married!') }}
                </h2>
                <p data-gsap="teks" data-gsap-delay="0.08" class="text-xs text-[#472A1C]/80 leading-relaxed px-3">
                    {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan upacara pernikahan putra-putri kami:') }}
                </p>
            </div>

            <div class="space-y-3 pt-3">
                <div class="relative mx-auto w-[180px] sm:w-[192px] py-2">
                    <div data-gsap="kiri"
                        class="pointer-events-none absolute top-[6%] -left-9 w-[90px] sm:w-[96px] z-0">
                        <span class="block w-full -scale-x-100">
                            <img src="{{ $asetJawa['sayapWayang'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="w-full opacity-95 drop-shadow-[0_6px_12px_rgba(71,42,28,0.16)] jawa-ayun-halus">
                        </span>
                    </div>

                    <div data-gsap="potret" class="relative z-10 w-full">
                        <div aria-hidden="true"
                            class="pointer-events-none absolute -inset-[6px] rounded-[500px] border border-[#D7BB83]/50">
                        </div>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -top-[9px] left-1/2 -translate-x-1/2 w-1.5 h-1.5 rotate-45 bg-[#C5A467] z-20"></span>

                        @if (!$tanpaFoto && $undangan->urlFotoWanita())
                            <div
                                class="relative w-full h-[264px] sm:h-[282px] rounded-[500px] overflow-hidden border-[2.5px] border-[#D7BB83] bg-[#472A1C] shadow-[0_14px_28px_-8px_rgba(71,42,28,0.32)]">
                                <img src="{{ $undangan->urlFotoWanita() }}" alt="{{ $undangan->nama_lengkap_wanita }}"
                                    loading="lazy" decoding="async" class="w-full h-full object-cover object-top">
                                <div aria-hidden="true"
                                    class="pointer-events-none absolute inset-0 rounded-[500px] shadow-[inset_0_0_16px_rgba(43,24,15,0.2)]">
                                </div>
                            </div>
                        @else
                            <div
                                class="relative w-full h-[230px] sm:h-[246px] rounded-[500px] border-[2.5px] border-[#D7BB83] bg-gradient-to-b from-[#5D3927] via-[#472A1C] to-[#2B180F] text-[#F3E5AB] flex flex-col items-center justify-center gap-1 shadow-[0_14px_28px_-8px_rgba(71,42,28,0.32)]">
                                <span class="text-[8.5px] uppercase tracking-[0.28em] text-[#D7BB83]/90">Mempelai</span>
                                <span
                                    class="font-serif text-5xl font-semibold leading-none">{{ $undangan->inisialWanita() }}</span>
                            </div>
                        @endif
                    </div>

                    <div data-gsap="kiri" data-gsap-delay="0.06"
                        class="pointer-events-none absolute bottom-[6%] -left-6 w-[56px] sm:w-[60px] z-20">
                        <span class="block w-full -scale-x-100">
                            <img src="{{ $asetJawa['bungaLili'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async" class="w-full opacity-85 drop-shadow-sm jawa-ayun-halus">
                        </span>
                    </div>
                    <div data-gsap="kanan" data-gsap-delay="0.08"
                        class="pointer-events-none absolute -bottom-2 -right-7 w-[88px] sm:w-[94px] z-20">
                        <img src="{{ $asetJawa['bungaLili'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" class="w-full drop-shadow-md jawa-ayun-halus">
                    </div>
                </div>

                <div class="pt-3 space-y-1">
                    <p data-gsap="naik"
                        class="font-kaligrafi text-[2.15rem] sm:text-[2.35rem] text-[#472A1C] leading-tight">
                        {{ $undangan->nama_panggilan_wanita }}</p>
                    <h3 data-gsap="teks" data-gsap-delay="0.06" class="font-serif text-xl font-bold text-[#2B180F]">
                        {{ $undangan->nama_lengkap_wanita }}</h3>
                    @if ($undangan->nama_ayah_wanita || $undangan->nama_ibu_wanita)
                        <p data-gsap="teks" data-gsap-delay="0.10"
                            class="text-xs text-[#472A1C]/80 leading-relaxed pt-0.5">
                            {{ $undangan->teksKustom('label_wanita', 'Putri dari') }}<br>
                            {{ $undangan->nama_ayah_wanita }} &amp; {{ $undangan->nama_ibu_wanita }}
                        </p>
                    @endif
                    @if ($instagramWanita !== '')
                        <div data-gsap="mekar" data-gsap-delay="0.12" class="pt-2">
                            <a href="https://instagram.com/{{ $instagramWanita }}" target="_blank" rel="noopener"
                                class="jawa-tombol-emas inline-flex items-center gap-1.5 rounded-full px-4 py-1.5 text-[11px] font-medium transition">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                    <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                                </svg>
                                <span>{{ $instagramWanita }}</span>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <div class="flex items-center justify-center gap-3 py-1" aria-hidden="true">
                <span data-gsap="garis" class="h-px w-10 bg-gradient-to-r from-transparent to-[#C5A467]/70"></span>
                <span data-gsap="mekar" class="font-kaligrafi text-4xl text-[#8C6823] leading-none">&amp;</span>
                <span data-gsap="garis" class="h-px w-10 bg-gradient-to-l from-transparent to-[#C5A467]/70"></span>
            </div>

            <div class="space-y-3 pb-2">
                <div class="relative mx-auto w-[180px] sm:w-[192px] py-2">
                    <div data-gsap="kanan"
                        class="pointer-events-none absolute top-[6%] -right-9 w-[90px] sm:w-[96px] z-0">
                        <img src="{{ $asetJawa['sayapWayang'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="w-full opacity-95 drop-shadow-[0_6px_12px_rgba(71,42,28,0.16)] jawa-ayun-halus">
                    </div>

                    <div data-gsap="potret" class="relative z-10 w-full">
                        <div aria-hidden="true"
                            class="pointer-events-none absolute -inset-[6px] rounded-[500px] border border-[#D7BB83]/50">
                        </div>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -top-[9px] left-1/2 -translate-x-1/2 w-1.5 h-1.5 rotate-45 bg-[#C5A467] z-20"></span>

                        @if (!$tanpaFoto && $undangan->urlFotoPria())
                            <div
                                class="relative w-full h-[264px] sm:h-[282px] rounded-[500px] overflow-hidden border-[2.5px] border-[#D7BB83] bg-[#472A1C] shadow-[0_14px_28px_-8px_rgba(71,42,28,0.32)]">
                                <img src="{{ $undangan->urlFotoPria() }}" alt="{{ $undangan->nama_lengkap_pria }}"
                                    loading="lazy" decoding="async" class="w-full h-full object-cover object-top">
                                <div aria-hidden="true"
                                    class="pointer-events-none absolute inset-0 rounded-[500px] shadow-[inset_0_0_16px_rgba(43,24,15,0.2)]">
                                </div>
                            </div>
                        @else
                            <div
                                class="relative w-full h-[230px] sm:h-[246px] rounded-[500px] border-[2.5px] border-[#D7BB83] bg-gradient-to-b from-[#5D3927] via-[#472A1C] to-[#2B180F] text-[#F3E5AB] flex flex-col items-center justify-center gap-1 shadow-[0_14px_28px_-8px_rgba(71,42,28,0.32)]">
                                <span
                                    class="text-[8.5px] uppercase tracking-[0.28em] text-[#D7BB83]/90">Mempelai</span>
                                <span
                                    class="font-serif text-5xl font-semibold leading-none">{{ $undangan->inisialPria() }}</span>
                            </div>
                        @endif
                    </div>

                    <div data-gsap="kanan" data-gsap-delay="0.06"
                        class="pointer-events-none absolute bottom-[6%] -right-6 w-[56px] sm:w-[60px] z-20">
                        <img src="{{ $asetJawa['bungaLili'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" class="w-full opacity-85 drop-shadow-sm jawa-ayun-halus">
                    </div>
                    <div data-gsap="kiri" data-gsap-delay="0.08"
                        class="pointer-events-none absolute -bottom-2 -left-7 w-[88px] sm:w-[94px] z-20">
                        <span class="block w-full -scale-x-100">
                            <img src="{{ $asetJawa['bungaLili'] }}" alt="" aria-hidden="true"
                                loading="lazy" decoding="async" class="w-full drop-shadow-md jawa-ayun-halus">
                        </span>
                    </div>
                </div>

                <div class="pt-3 space-y-1">
                    <p data-gsap="naik"
                        class="font-kaligrafi text-[2.15rem] sm:text-[2.35rem] text-[#472A1C] leading-tight">
                        {{ $undangan->nama_panggilan_pria }}</p>
                    <h3 data-gsap="teks" data-gsap-delay="0.06" class="font-serif text-xl font-bold text-[#2B180F]">
                        {{ $undangan->nama_lengkap_pria }}</h3>
                    @if ($undangan->nama_ayah_pria || $undangan->nama_ibu_pria)
                        <p data-gsap="teks" data-gsap-delay="0.10"
                            class="text-xs text-[#472A1C]/80 leading-relaxed pt-0.5">
                            {{ $undangan->teksKustom('label_pria', 'Putra dari') }}<br>
                            {{ $undangan->nama_ayah_pria }} &amp; {{ $undangan->nama_ibu_pria }}
                        </p>
                    @endif
                    @if ($instagramPria !== '')
                        <div data-gsap="mekar" data-gsap-delay="0.12" class="pt-2">
                            <a href="https://instagram.com/{{ $instagramPria }}" target="_blank" rel="noopener"
                                class="jawa-tombol-emas inline-flex items-center gap-1.5 rounded-full px-4 py-1.5 text-[11px] font-medium transition">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                    <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                                </svg>
                                <span>{{ $instagramPria }}</span>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    <div data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })" class="relative h-72 w-full overflow-hidden bg-[#472A1C]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Momen Bahagia {{ $undangan->nama_panggilan_pria }} & {{ $undangan->nama_panggilan_wanita }}"
                decoding="async" class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-top"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, rgba(222,202,180,0.22) 0%, rgba(71,42,28,0.45) 55%, #472A1C 100%);">
        </div>
    </div>
@endif

@if ($undangan->fiturAktif('hitung_mundur') && $acaraPertama && $isoTarget)
    <section data-layout-countdown="keraton" x-data="{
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
        class="relative bg-[#472A1C] shadow-[0_0_0_2px_#472A1C] text-[#FFFAF5] px-6 py-12 text-center overflow-hidden">
        <div class="max-w-md mx-auto space-y-5">
            <img src="{{ $asetJawa['gununganKecil'] }}" alt="" data-gsap="turun"
                class="w-14 mx-auto drop-shadow-lg">

            <div data-gsap="naik" class="space-y-1">
                <h2
                    class="font-kaligrafi text-[2.25rem] sm:text-[2.5rem] tracking-[0.02em] text-[#FFFBF4] leading-tight">
                    {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}</h2>
            </div>

            <div class="grid grid-cols-4 gap-2.5 pt-1 panggung-3d">
                @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                    <div data-gsap="mekar" data-gsap-delay="{{ number_format($loop->index * 0.07, 2, '.', '') }}"
                        class="rounded-2xl bg-[#D7BB83] text-[#2B180F] py-3.5 px-1.5 shadow-lg border border-[#F3E5AB]/55">
                        <div class="font-serif text-2xl sm:text-3xl font-bold leading-none"
                            x-text="{{ $var }}"
                            x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                            00</div>
                        <div class="mt-1.5 text-[10px] uppercase tracking-wider font-semibold text-[#472A1C]">
                            {{ $label }}</div>
                    </div>
                @endforeach
            </div>

            <p data-gsap="teks" class="text-xs text-[#FFFAF5]/85 max-w-xs mx-auto leading-relaxed pt-1">
                {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Merupakan kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.') }}
            </p>

            @if ($googleCalUrl)
                <div data-gsap="mekar" data-gsap-delay="0.06" class="pt-1">
                    <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                        class="jawa-tombol-emas inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs sm:text-sm font-medium transition">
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
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    <section data-layout-acara="keraton"
        class="relative bg-[#472A1C] shadow-[0_0_0_2px_#472A1C] px-5 pt-4 pb-16 space-y-7 overflow-hidden">
        <div class="text-center space-y-2">
            <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#D7BB83]/80"></span>
                <p class="text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E6C987]">
                    Waktu &amp; Tempat
                </p>
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#D7BB83]/80"></span>
            </div>
            <h2 data-gsap="naik"
                class="font-kaligrafi text-[2.2rem] sm:text-[2.45rem] tracking-[0.02em] text-[#FFFBF4] leading-tight">
                {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}
            </h2>
        </div>

        <div class="space-y-6">
            @foreach ($undangan->daftarAcara as $acara)
                @php
                    $nomorAcara = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                @endphp

                <article
                    class="relative rounded-[26px] border border-[#D7BB83]/70 bg-[#FFFAF5] shadow-[0_22px_50px_-14px_rgba(18,9,4,0.68)] overflow-hidden kartu-3d">
                    <div
                        class="relative bg-gradient-to-b from-[#3A2014] via-[#472A1C] to-[#2E190F] px-6 pt-6 pb-7 text-center text-[#FFFBF4] border-b-2 border-[#D7BB83]/80 overflow-hidden">
                        <img src="{{ $asetJawa['kawungAtas'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async"
                            class="pointer-events-none absolute inset-x-0 top-0 w-full h-14 object-cover object-bottom opacity-20">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute top-3 left-3 h-3.5 w-3.5 border-t border-l border-[#E6C987]/60 rounded-tl-sm"></span>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute top-3 right-3 h-3.5 w-3.5 border-t border-r border-[#E6C987]/60 rounded-tr-sm"></span>

                        <div class="relative z-10 space-y-1.5">
                            <p data-gsap="turun"
                                class="inline-flex items-center gap-2 text-[9.5px] font-semibold uppercase tracking-[0.3em] text-[#E6C987]">
                                <span>Acara {{ $nomorAcara }}</span>
                                <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#D7BB83]"></span>
                                <span>{{ $acara->tanggal_acara->locale('id')->translatedFormat('l') }}</span>
                            </p>
                            <h3 data-gsap="mekar" data-gsap-delay="0.06"
                                class="font-kaligrafi text-[1.95rem] sm:text-[2.15rem] leading-[1.18] tracking-[0.01em] text-[#FFFBF4] drop-shadow-[0_2px_10px_rgba(18,9,4,0.45)]">
                                {{ $acara->nama_acara }}
                            </h3>
                        </div>
                    </div>

                    <div class="relative px-5 sm:px-6 pt-7 pb-8 text-center text-[#2B180F] space-y-5">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -top-3 left-1/2 -translate-x-1/2 inline-flex h-6 w-6 items-center justify-center rounded-full bg-[#FFFAF5] border border-[#D7BB83] shadow-sm">
                            <span class="h-2 w-2 rotate-45 bg-[#B89242]"></span>
                        </span>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute bottom-3 left-3 h-3.5 w-3.5 border-b border-l border-[#D7BB83]/55 rounded-bl-sm"></span>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute bottom-3 right-3 h-3.5 w-3.5 border-b border-r border-[#D7BB83]/55 rounded-br-sm"></span>

                        <div class="rounded-2xl bg-[#F6EDE2]/80 border border-[#D7BB83]/50 px-4 py-4">
                            <div class="flex items-center justify-center gap-4 sm:gap-5">
                                <div data-gsap="kiri" class="flex items-center gap-2.5 text-left">
                                    <span
                                        class="font-serif text-[2.6rem] sm:text-[2.8rem] font-bold leading-none text-[#472A1C]">
                                        {{ $acara->tanggal_acara->format('d') }}
                                    </span>
                                    <div class="leading-tight">
                                        <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#2B180F]">
                                            {{ $acara->tanggal_acara->locale('id')->translatedFormat('F') }}
                                        </p>
                                        <p class="text-[11px] font-semibold tracking-[0.2em] text-[#8C6823] mt-0.5">
                                            {{ $acara->tanggal_acara->format('Y') }}
                                        </p>
                                    </div>
                                </div>

                                <span data-gsap="mekar" aria-hidden="true"
                                    class="h-11 w-px bg-gradient-to-b from-transparent via-[#C5A467]/75 to-transparent"></span>

                                <div data-gsap="kanan" class="text-left leading-tight">
                                    <p class="text-[9.5px] font-bold uppercase tracking-[0.24em] text-[#8C6823]">
                                        Pukul
                                    </p>
                                    <p class="mt-1 text-xs sm:text-[13px] font-bold text-[#2B180F]">
                                        {{ substr($acara->waktu_mulai, 0, 5) }}
                                        @if ($acara->waktu_selesai)
                                            &ndash; {{ substr($acara->waktu_selesai, 0, 5) }}
                                        @else
                                            &ndash; Selesai
                                        @endif
                                    </p>
                                    <p
                                        class="text-[10px] font-semibold uppercase tracking-[0.18em] text-[#8C6823] mt-0.5">
                                        {{ $acara->zona_waktu }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div data-gsap="garis" class="flex items-center justify-center gap-2.5 px-8"
                            aria-hidden="true">
                            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#D7BB83]/70"></span>
                            <span class="w-1.5 h-1.5 rotate-45 bg-[#C5A467]"></span>
                            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#D7BB83]/70"></span>
                        </div>

                        <div class="space-y-1.5">
                            <div data-gsap="turun"
                                class="mx-auto inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#472A1C]/[0.07] border border-[#D7BB83]/60 text-[#8C6823]"
                                aria-hidden="true">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                </svg>
                            </div>
                            <p data-gsap="naik"
                                class="font-serif text-[1.06rem] sm:text-lg font-bold text-[#2B180F] leading-snug pt-0.5">
                                {{ $acara->nama_tempat }}
                            </p>
                            <p data-gsap="teks" data-gsap-delay="0.06"
                                class="text-xs text-[#472A1C]/80 leading-relaxed max-w-[275px] mx-auto">
                                {{ $acara->alamat_lengkap }}
                            </p>
                        </div>

                        @if ($acara->link_maps)
                            <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-1">
                                <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                    class="jawa-tombol-emas inline-flex items-center gap-1.5 rounded-full px-6 py-2.5 text-xs font-semibold tracking-wide shadow-md transition active:scale-95">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"
                                        aria-hidden="true">
                                        <path
                                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                    </svg>
                                    <span>Google Maps</span>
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
            <div data-section-dress-code="keraton"
                class="rounded-[22px] border-[3px] border-[#D7BB83] bg-[#FFFAF5]/92 px-6 py-9 text-center text-[#2B180F] shadow-xl space-y-4 kartu-3d">
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[1.9rem] sm:text-[2.1rem] tracking-[0.01em] text-[#472A1C] leading-tight">
                    Dress Code</h2>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="text-xs sm:text-sm text-[#472A1C]/85 leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="flex items-center justify-center gap-3.5 pt-2">
                        @foreach ($dressCodeWarna as $hexWarna)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                title="{{ $hexWarna }}"
                                class="h-11 w-11 rounded-full ring-2 ring-white shadow-[0_6px_14px_rgba(43,24,15,0.24)] border border-[#D7BB83]/45"
                                style="background-color: {{ $hexWarna }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div
                class="rounded-[22px] border-[3px] border-[#D7BB83] bg-[#FFFAF5]/92 px-6 py-9 text-center text-[#2B180F] shadow-xl space-y-3 kartu-3d">
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[1.9rem] sm:text-[2.1rem] tracking-[0.01em] text-[#472A1C] leading-tight">
                    Live Streaming</h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="text-xs sm:text-sm text-[#472A1C]/85 leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-2">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="jawa-tombol-emas inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-medium transition">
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

@if ($undangan->fiturAktif('cerita_cinta') && !empty($ceritaList))
    <section data-layout-cerita="keraton" class="relative py-12 px-5 overflow-hidden">
        <div
            class="relative mx-auto max-w-[395px] rounded-[500px] border-[4px] border-[#D7BB83] bg-[#FFFAF5]/95 px-9 pt-16 pb-28 text-center text-[#2B180F] shadow-2xl space-y-7 overflow-hidden kartu-3d">
            <div aria-hidden="true"
                class="pointer-events-none absolute inset-2.5 rounded-[500px] border border-[#D7BB83]/55"></div>
            <div data-scroll-scrub class="relative z-10 space-y-1.5 overflow-hidden">
                <img src="{{ $asetJawa['gununganKecil'] }}" alt="" data-gsap="turun" class="w-14 mx-auto">
                <div data-gsap="kiri">
                    <h2
                        class="scroll-scrub-kanan font-serif text-sm font-bold uppercase tracking-[0.34em] text-[#472A1C] pt-1">
                        {{ $undangan->teksKustom('judul_cerita', 'Our Love Story') }}
                    </h2>
                </div>
                <div data-gsap="kanan" data-gsap-delay="0.06">
                    <p
                        class="scroll-scrub-kiri font-serif text-xl font-bold uppercase tracking-[0.14em] text-[#8C6823]">
                        {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                    </p>
                </div>
            </div>

            <div class="space-y-7">
                @foreach ($ceritaList as $cerita)
                    @php
                        $urlFotoBab =
                            !$tanpaFoto && !empty($cerita['foto'])
                                ? \App\Support\MediaPublik::url((string) $cerita['foto'])
                                : null;
                    @endphp
                    <article class="space-y-2.5 border-t border-[#D7BB83]/45 pt-6 first:border-t-0 first:pt-0">
                        @if ($urlFotoBab)
                            <div data-gsap="potret"
                                class="mx-auto w-full max-w-[260px] overflow-hidden rounded-2xl border-[3px] border-white shadow-lg">
                                <img src="{{ $urlFotoBab }}" alt="{{ $cerita['judul'] ?? 'Cerita Cinta' }}"
                                    loading="lazy" decoding="async"
                                    class="w-full aspect-[4/3] object-cover object-center">
                            </div>
                        @endif
                        <h3 data-gsap="{{ $loop->even ? 'kanan' : 'kiri' }}"
                            class="font-serif text-base font-bold uppercase tracking-[0.12em] text-[#472A1C] pt-1">
                            {{ $cerita['judul'] ?? '' }}
                        </h3>
                        @if (!empty($cerita['tanggal']))
                            <p data-gsap="mekar" data-gsap-delay="0.06"
                                class="inline-block rounded-full bg-[#472A1C] px-3 py-0.5 text-[10px] font-semibold uppercase tracking-widest text-[#F3E5AB]">
                                {{ $cerita['tanggal'] }}
                            </p>
                        @endif
                        <p data-gsap="teks" data-gsap-delay="0.09"
                            class="text-xs sm:text-sm text-[#472A1C]/85 leading-relaxed">
                            {{ $cerita['cerita'] ?? '' }}
                        </p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    <section data-layout-galeri="keraton" class="relative bg-[#472A1C]/92 py-14 px-5 text-white overflow-hidden">
        <div data-scroll-scrub class="text-center mb-6 overflow-hidden space-y-2">
            <div data-gsap="kiri">
                <h2
                    class="scroll-scrub-kiri font-kaligrafi text-[2.2rem] sm:text-[2.45rem] tracking-[0.02em] text-[#FFFBF4] leading-tight">
                    {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}</h2>
            </div>
            <div data-gsap="kanan" data-gsap-delay="0.06">
                <div
                    class="scroll-scrub-kanan flex items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#D7BB83]">
                    <span class="h-px w-10 bg-[#D7BB83]/60"></span>
                    <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                    <span class="h-px w-10 bg-[#D7BB83]/60"></span>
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
                    class="group relative overflow-hidden border border-[#D7BB83]/55 bg-[#2B180F] shadow-xl cursor-pointer kartu-3d {{ $kelasTile }}">
                    <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri Foto' }}"
                        loading="lazy" decoding="async"
                        class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                    @if ($galeri->keterangan)
                        <span
                            class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#2B180F]/90 via-[#2B180F]/35 to-transparent px-3 py-2 text-left text-[10.5px] font-medium text-[#F5E9D6] opacity-0 group-hover:opacity-100 transition duration-300">
                            {{ $galeri->keterangan }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>

        <div data-gsap="garis"
            class="mt-7 flex items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#D7BB83]/85">
            <span class="h-px w-10 bg-[#D7BB83]/50"></span>
            <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
            <span class="h-px w-10 bg-[#D7BB83]/50"></span>
        </div>
    </section>
@endif

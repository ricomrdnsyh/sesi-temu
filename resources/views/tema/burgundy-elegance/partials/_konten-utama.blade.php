<section id="elegan-mempelai" data-kartu-tumpuk data-layout-mempelai="velvet"
    class="burgundy-kartu-tumpuk relative bg-gradient-to-b from-[#2B0A13] via-[#21070E] to-[#2B0A13] px-4 pt-14 pb-28 overflow-hidden">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
        style="background: radial-gradient(ellipse 75% 42% at 50% 14%, rgba(230,200,140,0.12) 0%, transparent 72%);">
    </div>

    <div class="relative z-10 max-w-md mx-auto space-y-7">
        <div class="text-center space-y-2 px-2">
            <img data-gsap="turun" src="{{ $asetBurgundy['crest'] }}" alt="" aria-hidden="true" loading="lazy"
                decoding="async" class="w-12 h-12 mx-auto object-contain opacity-95 animasi-ayun-3d">
            <p data-gsap="mekar" class="text-[10px] font-semibold uppercase tracking-[0.38em] text-[#E6C88C]">Calon
                Mempelai</p>
            <h2 data-gsap="naik"
                class="burgundy-font-judul text-3xl sm:text-[2.15rem] font-bold tracking-wide text-white">
                {{ $undangan->teksKustom('judul_mempelai', 'Mempelai Berbahagia') }}</h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs sm:text-[13px] text-[#FBF6F0]/80 max-w-xs mx-auto leading-relaxed">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan pernikahan putra-putri kami:') }}
            </p>
        </div>

        <article
            class="group relative rounded-[1.75rem] bg-gradient-to-b from-[#FFFDFB] via-[#FAF3EA] to-[#F2E5D7] border border-[#E6C88C]/75 shadow-[0_28px_56px_-18px_rgba(12,2,5,0.85)] overflow-hidden kartu-3d efek-shimmer-kartu">
            <div
                class="relative bg-gradient-to-b from-[#5B1728] via-[#410F1C] to-[#2B0A13] px-5 pt-5 pb-16 text-center overflow-hidden">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                    style="background: radial-gradient(ellipse 75% 70% at 50% 0%, rgba(245,230,196,0.22) 0%, transparent 72%);">
                </div>
                <div class="relative z-10 flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#E6C88C]/80"></span>
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full border border-[#E6C88C]/50 bg-[#1D070C]/55 px-3.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.28em] text-[#F5E6C4]">
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E6C88C]"></span>
                        <span>Mempelai Pria</span>
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E6C88C]"></span>
                    </span>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#E6C88C]/80"></span>
                </div>
            </div>

            <div class="relative z-20 -mt-12 px-5">
                @if (!$tanpaFoto && $undangan->urlFotoPria())
                    <div data-gsap="potret"
                        class="relative mx-auto w-full max-w-[260px] rounded-2xl bg-gradient-to-b from-[#E6C88C] via-[#C49B56] to-[#8C6834] p-[2.5px] shadow-[0_18px_36px_-14px_rgba(38,9,16,0.6)]">
                        <div class="relative aspect-[3/3.6] w-full overflow-hidden rounded-[13px] bg-[#260910]">
                            <img src="{{ $undangan->urlFotoPria() }}" alt="{{ $undangan->nama_lengkap_pria }}"
                                loading="lazy" decoding="async"
                                class="w-full h-full object-cover object-top scale-[1.01] group-hover:scale-[1.05] transition duration-700">
                            <span aria-hidden="true"
                                class="pointer-events-none absolute inset-2 rounded-xl border border-[#F5E6C4]/45"></span>
                        </div>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -top-1.5 -left-1.5 h-3.5 w-3.5 rotate-45 border border-[#F5E6C4] bg-[#4A1220]"></span>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -top-1.5 -right-1.5 h-3.5 w-3.5 rotate-45 border border-[#F5E6C4] bg-[#4A1220]"></span>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -bottom-1.5 -left-1.5 h-3.5 w-3.5 rotate-45 border border-[#F5E6C4] bg-[#4A1220]"></span>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -bottom-1.5 -right-1.5 h-3.5 w-3.5 rotate-45 border border-[#F5E6C4] bg-[#4A1220]"></span>
                    </div>
                @else
                    <div data-gsap="mekar"
                        class="relative mx-auto w-32 h-32 rounded-2xl bg-gradient-to-br from-[#5B1728] via-[#3E101C] to-[#260910] border-2 border-[#E6C88C]/80 shadow-xl flex items-center justify-center">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-2 rounded-xl border border-dashed border-[#F5E6C4]/45"></span>
                        <span class="burgundy-font-judul text-4xl font-bold text-[#F5E6C4]">
                            {{ $undangan->inisialPria() }}
                        </span>
                    </div>
                @endif
            </div>

            <div class="relative px-6 pt-5 pb-7 text-center space-y-3 text-[#2A0E16]">
                <div class="space-y-0.5">
                    <h3 data-gsap="kiri" data-gsap-delay="0.06"
                        class="font-kaligrafi text-[3.1rem] sm:text-[3.35rem] text-[#3B0F1A] leading-[1.08]">
                        {{ $undangan->nama_panggilan_pria }}
                    </h3>
                    <p data-gsap="teks" data-gsap-delay="0.09"
                        class="burgundy-font-judul text-lg font-bold text-[#2A0E16] tracking-wide">
                        {{ $undangan->nama_lengkap_pria }}
                    </p>
                </div>

                @if ($undangan->nama_ayah_pria || $undangan->nama_ibu_pria)
                    <div data-gsap="naik" data-gsap-delay="0.08"
                        class="rounded-2xl bg-white/82 border border-[#C49B56]/45 px-4 py-3 shadow-2xs space-y-1">
                        <p class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#7A2136]">
                            {{ $undangan->teksKustom('label_pria', 'Putra Pertama dari') }}
                        </p>
                        <div class="flex items-center justify-center gap-2 px-10" aria-hidden="true">
                            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C49B56]/70"></span>
                            <span class="h-1 w-1 rotate-45 bg-[#6F1F33]"></span>
                            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C49B56]/70"></span>
                        </div>
                        <p class="text-xs sm:text-[13px] font-medium text-[#2A0E16]/85 leading-relaxed">
                            {{ $undangan->nama_ayah_pria }} &amp; {{ $undangan->nama_ibu_pria }}
                        </p>
                    </div>
                @endif

                @if ($instagramPria !== '')
                    <div data-gsap="mekar" data-gsap-delay="0.12" class="pt-1">
                        <a href="https://instagram.com/{{ $instagramPria }}" target="_blank" rel="noopener"
                            class="burgundy-tombol-velvet inline-flex items-center gap-2 rounded-full px-5 py-2 text-[11px] font-semibold tracking-wide transition active:scale-95">
                            <svg class="w-3.5 h-3.5 shrink-0 text-[#E6C88C]" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                            </svg>
                            <span>{{ '@' . ltrim($instagramPria, '@') }}</span>
                        </a>
                    </div>
                @endif
            </div>
        </article>

        <div class="flex items-center justify-center gap-4 px-6" aria-hidden="true">
            <span data-gsap="garis" class="h-px flex-1 bg-gradient-to-r from-transparent to-[#E6C88C]/80"></span>
            <span data-gsap="mekar" class="relative w-11 h-11 flex items-center justify-center">
                <span
                    class="absolute inset-0 rotate-45 rounded-md border border-[#E6C88C]/75 bg-[#4A1220] shadow-lg"></span>
                <span class="relative font-kaligrafi text-2xl text-[#F5E6C4] leading-none">&amp;</span>
            </span>
            <span data-gsap="garis" class="h-px flex-1 bg-gradient-to-l from-transparent to-[#E6C88C]/80"></span>
        </div>

        <article
            class="group relative rounded-[1.75rem] bg-gradient-to-b from-[#FFFDFB] via-[#FAF3EA] to-[#F2E5D7] border border-[#E6C88C]/75 shadow-[0_28px_56px_-18px_rgba(12,2,5,0.85)] overflow-hidden kartu-3d efek-shimmer-kartu">
            <div
                class="relative bg-gradient-to-b from-[#5B1728] via-[#410F1C] to-[#2B0A13] px-5 pt-5 pb-16 text-center overflow-hidden">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                    style="background: radial-gradient(ellipse 75% 70% at 50% 0%, rgba(245,230,196,0.22) 0%, transparent 72%);">
                </div>
                <div class="relative z-10 flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#E6C88C]/80"></span>
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full border border-[#E6C88C]/50 bg-[#1D070C]/55 px-3.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.28em] text-[#F5E6C4]">
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E6C88C]"></span>
                        <span>Mempelai Wanita</span>
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E6C88C]"></span>
                    </span>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#E6C88C]/80"></span>
                </div>
            </div>

            <div class="relative z-20 -mt-12 px-5">
                @if (!$tanpaFoto && $undangan->urlFotoWanita())
                    <div data-gsap="potret"
                        class="relative mx-auto w-full max-w-[260px] rounded-2xl bg-gradient-to-b from-[#E6C88C] via-[#C49B56] to-[#8C6834] p-[2.5px] shadow-[0_18px_36px_-14px_rgba(38,9,16,0.6)]">
                        <div class="relative aspect-[3/3.6] w-full overflow-hidden rounded-[13px] bg-[#260910]">
                            <img src="{{ $undangan->urlFotoWanita() }}" alt="{{ $undangan->nama_lengkap_wanita }}"
                                loading="lazy" decoding="async"
                                class="w-full h-full object-cover object-top scale-[1.01] group-hover:scale-[1.05] transition duration-700">
                            <span aria-hidden="true"
                                class="pointer-events-none absolute inset-2 rounded-xl border border-[#F5E6C4]/45"></span>
                        </div>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -top-1.5 -left-1.5 h-3.5 w-3.5 rotate-45 border border-[#F5E6C4] bg-[#4A1220]"></span>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -top-1.5 -right-1.5 h-3.5 w-3.5 rotate-45 border border-[#F5E6C4] bg-[#4A1220]"></span>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -bottom-1.5 -left-1.5 h-3.5 w-3.5 rotate-45 border border-[#F5E6C4] bg-[#4A1220]"></span>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -bottom-1.5 -right-1.5 h-3.5 w-3.5 rotate-45 border border-[#F5E6C4] bg-[#4A1220]"></span>
                    </div>
                @else
                    <div data-gsap="mekar"
                        class="relative mx-auto w-32 h-32 rounded-2xl bg-gradient-to-br from-[#5B1728] via-[#3E101C] to-[#260910] border-2 border-[#E6C88C]/80 shadow-xl flex items-center justify-center">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-2 rounded-xl border border-dashed border-[#F5E6C4]/45"></span>
                        <span class="burgundy-font-judul text-4xl font-bold text-[#F5E6C4]">
                            {{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                @endif
            </div>

            <div class="relative px-6 pt-5 pb-7 text-center space-y-3 text-[#2A0E16]">
                <div class="space-y-0.5">
                    <h3 data-gsap="kanan" data-gsap-delay="0.06"
                        class="font-kaligrafi text-[3.1rem] sm:text-[3.35rem] text-[#3B0F1A] leading-[1.08]">
                        {{ $undangan->nama_panggilan_wanita }}
                    </h3>
                    <p data-gsap="teks" data-gsap-delay="0.09"
                        class="burgundy-font-judul text-lg font-bold text-[#2A0E16] tracking-wide">
                        {{ $undangan->nama_lengkap_wanita }}
                    </p>
                </div>

                @if ($undangan->nama_ayah_wanita || $undangan->nama_ibu_wanita)
                    <div data-gsap="naik" data-gsap-delay="0.08"
                        class="rounded-2xl bg-white/82 border border-[#C49B56]/45 px-4 py-3 shadow-2xs space-y-1">
                        <p class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#7A2136]">
                            {{ $undangan->teksKustom('label_wanita', 'Putri Kedua dari') }}
                        </p>
                        <div class="flex items-center justify-center gap-2 px-10" aria-hidden="true">
                            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C49B56]/70"></span>
                            <span class="h-1 w-1 rotate-45 bg-[#6F1F33]"></span>
                            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C49B56]/70"></span>
                        </div>
                        <p class="text-xs sm:text-[13px] font-medium text-[#2A0E16]/85 leading-relaxed">
                            {{ $undangan->nama_ayah_wanita }} &amp; {{ $undangan->nama_ibu_wanita }}
                        </p>
                    </div>
                @endif

                @if ($instagramWanita !== '')
                    <div data-gsap="mekar" data-gsap-delay="0.12" class="pt-1">
                        <a href="https://instagram.com/{{ $instagramWanita }}" target="_blank" rel="noopener"
                            class="burgundy-tombol-velvet inline-flex items-center gap-2 rounded-full px-5 py-2 text-[11px] font-semibold tracking-wide transition active:scale-95">
                            <svg class="w-3.5 h-3.5 shrink-0 text-[#E6C88C]" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                            </svg>
                            <span>{{ '@' . ltrim($instagramWanita, '@') }}</span>
                        </a>
                    </div>
                @endif
            </div>
        </article>
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty() || ($undangan->fiturAktif('hitung_mundur') && $isoTarget))
    <div id="elegan-tanggal" data-kartu-tumpuk class="burgundy-kartu-tumpuk bg-[#380E19] overflow-hidden">
        @if ($fotoGaleriSlideshow->isNotEmpty())
            <div data-slideshow-burgundy data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
                class="relative h-68 sm:h-76 w-full overflow-hidden bg-[#1D070C]">
                @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
                    <img src="{{ $urlSlide }}"
                        alt="Momen Bahagia {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                        decoding="async"
                        class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-top"
                        :class="kelasSlide({{ $idxSlide }})">
                @endforeach
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
                    style="background: linear-gradient(180deg, rgba(43,10,19,0.72) 0%, rgba(43,10,19,0.12) 36%, rgba(56,14,25,0.42) 70%, #380E19 100%);">
                </div>
            </div>
        @endif

        @if ($undangan->fiturAktif('hitung_mundur') && $isoTarget)
            <section data-layout-countdown="velvet" x-data="{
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
                class="relative bg-gradient-to-b from-[#380E19] via-[#2C0A13] to-[#20070D] shadow-[0_-2px_0_0_#380E19] px-5 pt-13 pb-28 text-center border-b border-[#E6C88C]/30 overflow-hidden">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                    style="background: radial-gradient(ellipse 72% 52% at 50% 42%, rgba(230,200,140,0.14) 0%, transparent 72%);">
                </div>

                <div class="relative z-10 max-w-md mx-auto space-y-5">
                    <div class="space-y-1.5">
                        <img src="{{ $asetBurgundy['crest'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" data-gsap="turun" class="w-11 h-11 mx-auto object-contain opacity-95">
                        <p data-gsap="turun"
                            class="text-[10px] font-semibold uppercase tracking-[0.38em] text-[#E6C88C]">
                            Menuju Hari Bahagia</p>
                        <h2 data-gsap="naik" data-gsap-delay="0.06"
                            class="burgundy-font-judul text-3xl sm:text-4xl font-bold tracking-wide text-[#F5E6C4]">
                            {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}</h2>
                        <p data-gsap="teks" data-gsap-delay="0.08"
                            class="text-[11px] font-medium uppercase tracking-[0.22em] text-[#FBF6F0]/80">
                            {{ $tanggalLengkap }}
                        </p>
                    </div>

                    <div class="grid grid-cols-4 gap-2.5 pt-1 panggung-3d">
                        @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                            <div data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                class="relative rounded-xl bg-[#4A1322]/90 border border-[#E6C88C]/60 py-4 px-1 shadow-xl overflow-hidden">
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute inset-x-3 top-0 h-px bg-gradient-to-r from-transparent via-[#F5E6C4]/75 to-transparent"></span>
                                <div class="burgundy-font-judul text-3xl sm:text-[2.1rem] font-bold text-[#F5E6C4] leading-none tabular-nums"
                                    x-text="{{ $var }}"
                                    x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                                    00</div>
                                <div class="mt-2 text-[9px] uppercase tracking-[0.22em] font-semibold text-[#E6C88C]">
                                    {{ $label }}</div>
                            </div>
                        @endforeach
                    </div>

                    <p data-gsap="teks" class="text-xs text-[#FBF6F0]/80 max-w-xs mx-auto leading-relaxed">
                        {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.') }}
                    </p>

                    @if ($googleCalUrl)
                        <div data-gsap="mekar" data-gsap-delay="0.10" class="pt-1">
                            <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                                class="burgundy-tombol-emas inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs font-bold uppercase tracking-[0.18em] transition active:scale-95">
                                <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <rect width="18" height="18" x="3" y="4" rx="2" />
                                    <path d="M16 2v4M8 2v4M3 10h18" />
                                </svg>
                                <span>Simpan ke Kalender</span>
                            </a>
                        </div>
                    @endif
                </div>
            </section>
        @endif
    </div>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    <section id="elegan-acara" data-kartu-tumpuk data-layout-acara="velvet"
        class="burgundy-kartu-tumpuk relative bg-[#F7EFE6] px-4 pt-14 pb-28 overflow-hidden text-[#2A0E16]">
        <div class="max-w-md mx-auto space-y-6">
            <div class="text-center space-y-1.5">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#7A2136]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#7A2136]">Waktu &amp; Tempat</p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#7A2136]"></span>
                </div>
                <h2 data-gsap="naik" data-gsap-delay="0.06"
                    class="burgundy-font-judul text-3xl sm:text-[2.2rem] font-bold text-[#2A0E16]">
                    {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}</h2>
                <p data-gsap="teks" data-gsap-delay="0.08"
                    class="text-xs text-[#2A0E16]/76 max-w-xs mx-auto leading-relaxed">
                    Dengan penuh suka cita, kami mengundang Bapak/Ibu/Saudara/i pada rangkaian acara pernikahan kami:
                </p>
            </div>

            <div class="space-y-6">
                @foreach ($undangan->daftarAcara as $acara)
                    @php
                        $nomorProsesi = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                        $hariProsesi = $acara->tanggal_acara->locale('id')->translatedFormat('l');
                        $bulanProsesi = $acara->tanggal_acara->locale('id')->translatedFormat('F');
                        $waktuSelesaiTeks = $acara->waktu_selesai
                            ? \Illuminate\Support\Str::substr($acara->waktu_selesai, 0, 5)
                            : 'Selesai';
                    @endphp
                    <article
                        class="relative rounded-[1.75rem] bg-gradient-to-b from-[#FFFDFB] via-[#FAF3EA] to-[#F2E5D7] border border-[#C49B56]/65 shadow-[0_24px_48px_-20px_rgba(42,10,19,0.28)] overflow-hidden kartu-3d">
                        <div
                            class="relative bg-gradient-to-r from-[#3B0F1A] via-[#5A1728] to-[#3B0F1A] px-5 pt-6 pb-8 text-center text-[#FBF6F0] border-b border-[#E6C88C]/60 overflow-hidden">
                            <span aria-hidden="true"
                                class="pointer-events-none select-none absolute -right-1 -top-2 burgundy-font-judul text-[5.5rem] font-bold leading-none text-[#F5E6C4]/[0.07]">
                                {{ $nomorProsesi }}
                            </span>
                            <div class="relative z-10 space-y-1.5">
                                <div data-gsap="turun" class="flex justify-center">
                                    <span
                                        class="inline-flex items-center gap-2 rounded-full border border-[#E6C88C]/50 bg-[#1D070C]/50 px-3.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.28em] text-[#F5E6C4]">
                                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E6C88C]"></span>
                                        <span>Acara {{ $nomorProsesi }} &bull; {{ $hariProsesi }}</span>
                                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E6C88C]"></span>
                                    </span>
                                </div>
                                <h3 data-gsap="mekar" data-gsap-delay="0.05"
                                    class="burgundy-font-judul text-[1.7rem] sm:text-[1.85rem] font-bold text-white leading-tight">
                                    {{ $acara->nama_acara }}
                                </h3>
                            </div>
                        </div>

                        <div data-gsap="mekar" class="relative z-20 -mt-5 flex justify-center">
                            <div
                                class="flex h-10 w-10 rotate-45 items-center justify-center rounded-md bg-gradient-to-br from-[#F5E6C4] via-[#E6C88C] to-[#C49B56] border-2 border-[#FFFDFB] ring-2 ring-[#5A1728]/45 shadow-md">
                                <span
                                    class="-rotate-45 burgundy-font-judul text-xs font-bold tracking-wider text-[#260910]">
                                    {{ $nomorProsesi }}
                                </span>
                            </div>
                        </div>

                        <div class="px-5 pt-4 pb-6 text-center space-y-4">
                            <div data-gsap="naik" data-gsap-delay="0.08"
                                class="rounded-2xl bg-white/88 border border-[#C49B56]/45 px-3.5 py-3.5 shadow-2xs">
                                <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-2.5">
                                    <div class="flex items-center justify-center gap-2 text-left min-w-0">
                                        <span
                                            class="burgundy-font-judul text-[2.35rem] font-bold leading-none text-[#5A1728] tabular-nums shrink-0">
                                            {{ $acara->tanggal_acara->format('d') }}
                                        </span>
                                        <div class="leading-tight min-w-0">
                                            <p
                                                class="text-[10.5px] font-bold uppercase tracking-[0.12em] text-[#2A0E16] truncate">
                                                {{ $bulanProsesi }}
                                            </p>
                                            <p class="text-[11px] font-semibold tracking-[0.14em] text-[#7A2136]">
                                                {{ $acara->tanggal_acara->format('Y') }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex flex-col items-center gap-1 py-0.5" aria-hidden="true">
                                        <span class="h-3.5 w-px bg-gradient-to-b from-transparent to-[#C49B56]"></span>
                                        <span class="h-1.5 w-1.5 rotate-45 bg-[#6F1F33]"></span>
                                        <span class="h-3.5 w-px bg-gradient-to-t from-transparent to-[#C49B56]"></span>
                                    </div>

                                    <div class="text-center leading-tight space-y-0.5 min-w-0">
                                        <p
                                            class="inline-flex items-center justify-center gap-1 text-[9px] font-bold uppercase tracking-[0.22em] text-[#7A2136]">
                                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="12" cy="12" r="9" />
                                                <path d="M12 7v5l3 2" />
                                            </svg>
                                            <span>Pukul</span>
                                        </p>
                                        <p class="text-[11.5px] sm:text-xs font-bold text-[#2A0E16] whitespace-nowrap">
                                            {{ \Illuminate\Support\Str::substr($acara->waktu_mulai, 0, 5) }} &ndash;
                                            {{ $waktuSelesaiTeks }}
                                            <span class="font-semibold text-[#7A2136]">{{ $acara->zona_waktu }}</span>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-1.5 px-1">
                                <div data-gsap="turun" class="flex justify-center">
                                    <span
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#5A1728]/10 border border-[#C49B56]/65 text-[#5A1728]">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"
                                            aria-hidden="true">
                                            <path
                                                d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                        </svg>
                                    </span>
                                </div>
                                <p data-gsap="kiri" data-gsap-delay="0.11"
                                    class="burgundy-font-judul text-lg font-bold text-[#2A0E16] leading-snug">
                                    {{ $acara->nama_tempat }}
                                </p>
                                <p data-gsap="teks" data-gsap-delay="0.13"
                                    class="text-xs text-[#2A0E16]/76 leading-relaxed max-w-xs mx-auto">
                                    {{ $acara->alamat_lengkap }}
                                </p>
                            </div>

                            @if ($acara->link_maps)
                                <div data-gsap="mekar" data-gsap-delay="0.15" class="pt-1">
                                    <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                        class="burgundy-tombol-velvet inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-[11px] font-bold uppercase tracking-[0.16em] transition active:scale-95">
                                        <svg class="w-3.5 h-3.5 shrink-0 text-[#E6C88C]" viewBox="0 0 24 24"
                                            fill="currentColor" aria-hidden="true">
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
        </div>
    </section>
@endif

@if ($adaDressCode || (!empty($live['aktif']) && !empty($live['link'])))
    <section data-kartu-tumpuk
        class="burgundy-kartu-tumpuk relative bg-[#260910] px-4 pt-12 pb-28 space-y-5 overflow-hidden">
        @if ($adaDressCode)
            <div data-section-dress-code="velvet"
                class="max-w-md mx-auto rounded-2xl bg-gradient-to-b from-[#3E101C] to-[#2B0A13] border border-[#E6C88C]/55 p-6 text-center space-y-3.5 shadow-xl kartu-3d">
                <h3 data-gsap="naik" class="burgundy-font-judul text-3xl font-bold text-[#F5E6C4]">Dress Code</h3>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="text-xs sm:text-sm text-[#FBF6F0]/84 leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}</p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="flex flex-wrap items-center justify-center gap-3.5 pt-1">
                        @foreach ($dressCodeWarna as $hex)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.05, 2, '.', '') }}"
                                title="{{ $hex }}"
                                class="h-11 w-11 rounded-full ring-2 ring-[#F5E6C4]/80 border border-[#E6C88C]/65 shadow-md"
                                style="background-color: {{ $hex }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div
                class="max-w-md mx-auto rounded-2xl bg-gradient-to-b from-[#3E101C] to-[#2B0A13] border border-[#E6C88C]/55 p-6 text-center space-y-3 shadow-xl kartu-3d efek-shimmer-kartu">
                <h3 data-gsap="naik" data-gsap-delay="0.05"
                    class="burgundy-font-judul text-3xl font-bold text-[#F5E6C4]">Live Streaming</h3>
                <p data-gsap="teks" data-gsap-delay="0.09"
                    class="text-xs sm:text-sm text-[#FBF6F0]/84 leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.12" class="pt-1">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="burgundy-tombol-emas inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-[0.18em] transition active:scale-95">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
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
    <section data-kartu-tumpuk data-layout-cerita="velvet"
        class="burgundy-kartu-tumpuk relative bg-[#FBF6F0] px-4 pt-13 pb-28 overflow-hidden text-[#2A0E16]">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 80% 48% at 50% 42%, rgba(196,155,86,0.14) 0%, transparent 72%);">
        </div>

        <div class="relative z-10 max-w-md mx-auto">
            <div data-scroll-scrub class="text-center mb-8 py-1 space-y-2">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5" aria-hidden="true">
                    <span class="h-px w-8 bg-gradient-to-r from-transparent to-[#7A2136]/75"></span>
                    <span
                        class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-[#7A2136]/55 bg-white text-[10px] text-[#7A2136] shadow-xs">&#9830;</span>
                    <span class="h-px w-8 bg-gradient-to-l from-transparent to-[#7A2136]/75"></span>
                </div>
                <div data-gsap="kiri">
                    <div class="scroll-scrub-kiri flex items-center justify-center gap-2.5">
                        <span aria-hidden="true"
                            class="h-px w-8 bg-gradient-to-r from-transparent to-[#7A2136]/75"></span>
                        <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#7A2136]">Kisah Kami</p>
                        <span aria-hidden="true"
                            class="h-px w-8 bg-gradient-to-l from-transparent to-[#7A2136]/75"></span>
                    </div>
                </div>
                <div data-gsap="kanan" data-gsap-delay="0.06">
                    <h2
                        class="scroll-scrub-kanan font-kaligrafi text-[2.7rem] sm:text-[3rem] leading-tight text-[#3B0F1A]">
                        {{ $undangan->teksKustom('judul_cerita', 'Cerita Cinta') }}</h2>
                </div>
                <p data-gsap="teks" data-gsap-delay="0.09"
                    class="text-xs text-[#5A2D39]/85 max-w-xs mx-auto leading-relaxed">
                    Lembaran perjalanan singkat yang merangkai pertemuan kami hingga melangkah ke pelaminan.
                </p>
            </div>

            <div data-pilar-mihrab class="relative pt-1 pb-2">
                <div data-pilar-rel aria-hidden="true"
                    class="pointer-events-none absolute top-9 bottom-16 left-1/2 -translate-x-1/2 w-6 z-0 flex justify-center">
                    <span
                        class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[7px] border-x border-[#7A2136]/20"></span>
                    <span
                        class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[1.5px] bg-[#7A2136]/22 rounded-full"></span>
                    <span data-pilar-isi
                        class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[2.5px] origin-top rounded-full bg-gradient-to-b from-[#E6C88C] via-[#8F2940] to-[#4A1220] shadow-[0_0_12px_rgba(122,33,54,0.52)]"
                        style="transform: scaleY(0);"></span>
                    <div data-pilar-cahaya
                        class="absolute left-1/2 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300"
                        style="top: 0%;">
                        <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#C49B56]/65"></span>
                        <span
                            class="relative h-2.5 w-2.5 rotate-45 bg-[#FFFDFB] border-2 border-[#6F1F33] shadow-[0_0_12px_rgba(122,33,54,0.8)]"></span>
                    </div>
                </div>

                <div class="relative z-10 flex flex-col items-center gap-3 mb-12">
                    <p
                        class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#5A1728] via-[#410F1C] to-[#5A1728] border border-[#E6C88C]/55 px-4 py-1 text-[9px] font-bold uppercase tracking-[0.28em] text-[#F5E6C4] shadow-xs">
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E6C88C]"></span>
                        <span>Awal Kisah Kami</span>
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E6C88C]"></span>
                    </p>
                    <span aria-hidden="true"
                        class="inline-flex h-4 w-4 rotate-45 items-center justify-center bg-[#5A1728] border-2 border-[#FBF6F0] shadow-[0_0_0_4px_rgba(122,33,54,0.2)]">
                        <span class="h-1.5 w-1.5 bg-[#F5E6C4]"></span>
                    </span>
                </div>

                <div class="relative z-10 space-y-14">
                    @foreach ($ceritaList as $idx => $cerita)
                        @php
                            $urlFotoBab =
                                !$tanpaFoto && !empty($cerita['foto'])
                                    ? \App\Support\MediaPublik::url((string) $cerita['foto'])
                                    : null;
                            $labelRomawi = $angkaRomawi[$idx] ?? (string) ($idx + 1);
                        @endphp

                        <div data-pilar-bab class="relative">
                            <div data-pilar-mahkota aria-hidden="true"
                                class="pilar-burgundy-segel absolute -top-5 left-1/2 -translate-x-1/2 z-20 flex h-10 w-10 rotate-45 items-center justify-center rounded-md bg-[#FAF3EA] border-2 border-[#7A2136]/75 burgundy-font-judul text-xs font-bold text-[#5A1728] ring-4 ring-[#FBF6F0] shadow-md">
                                <span class="-rotate-45 relative">{{ $labelRomawi }}</span>
                            </div>

                            <article data-pilar-kartu data-gsap="naik"
                                class="pilar-burgundy-kartu group relative rounded-[1.65rem] bg-gradient-to-b from-[#FFFDFB] via-[#FAF3EA] to-[#F2E5D7] border border-[#C49B56]/60 shadow-[0_22px_46px_-18px_rgba(42,10,19,0.28)] overflow-hidden kartu-3d">
                                <div
                                    class="relative flex items-center justify-between gap-2 bg-gradient-to-r from-[#3B0F1A] via-[#5A1728] to-[#3B0F1A] px-5 pt-6 pb-3 text-[#FBF6F0] border-b border-[#E6C88C]/50">
                                    <span
                                        class="inline-flex items-center gap-1.5 text-[9.5px] font-bold uppercase tracking-[0.26em] text-[#F5E6C4]">
                                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E6C88C]"></span>
                                        <span>Bab {{ $labelRomawi }}</span>
                                    </span>
                                    @if (!empty($cerita['tanggal']))
                                        <span
                                            class="rounded-full border border-[#E6C88C]/45 bg-[#1D070C]/45 px-3 py-0.5 text-[9.5px] font-semibold tracking-wider text-[#FBF6F0]">
                                            {{ $cerita['tanggal'] }}
                                        </span>
                                    @endif
                                </div>

                                @if ($urlFotoBab)
                                    <div class="relative z-10 p-3 pb-0">
                                        <button type="button"
                                            @click="bukaGaleri(@js($urlFotoBab), @js($cerita['judul'] ?? 'Cerita Cinta'))"
                                            class="relative block w-full overflow-hidden rounded-2xl aspect-[16/10] bg-[#260910] border-2 border-[#C49B56]/60 shadow-sm cursor-pointer">
                                            <img src="{{ $urlFotoBab }}"
                                                alt="{{ $cerita['judul'] ?? 'Cerita Cinta' }}" loading="lazy"
                                                decoding="async"
                                                class="pilar-potret-img w-full h-full object-cover object-center">
                                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                                style="background: linear-gradient(180deg, rgba(42,10,19,0.08) 0%, transparent 45%, rgba(42,10,19,0.34) 100%);">
                                            </div>
                                            <span aria-hidden="true"
                                                class="pointer-events-none absolute inset-1.5 rounded-xl border border-[#F5E6C4]/40"></span>
                                        </button>
                                    </div>
                                @endif

                                <div
                                    class="relative z-10 px-6 {{ $urlFotoBab ? 'pt-4 pb-6' : 'py-6' }} text-center space-y-2.5 overflow-hidden">
                                    <h3
                                        class="burgundy-font-judul text-[1.45rem] sm:text-[1.55rem] font-bold text-[#2A0E16] leading-snug">
                                        {{ $cerita['judul'] ?? '' }}
                                    </h3>

                                    <div class="flex items-center justify-center gap-2.5 px-10" aria-hidden="true">
                                        <span
                                            class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C49B56]/80"></span>
                                        <span class="h-1.5 w-1.5 rotate-45 bg-[#6F1F33]"></span>
                                        <span
                                            class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C49B56]/80"></span>
                                    </div>

                                    <p
                                        class="text-xs sm:text-[13.5px] text-[#2A0E16]/82 leading-[1.78] max-w-xs mx-auto">
                                        {{ $cerita['cerita'] ?? '' }}
                                    </p>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="relative z-10 mt-12 flex flex-col items-center gap-2.5 text-center">
                    <div data-pilar-akhir aria-hidden="true"
                        class="pilar-burgundy-akhir flex h-11 w-11 items-center justify-center rounded-full bg-[#FAF3EA] border-2 border-[#7A2136]/80 text-[#6F1F33] ring-4 ring-[#FBF6F0] shadow-md">
                        <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                    <div class="space-y-0.5">
                        <p class="burgundy-font-judul text-xs font-bold uppercase tracking-[0.28em] text-[#4A1220]">
                            Menuju Hari Bahagia
                        </p>
                        <p class="text-[11px] text-[#6F1F33]/80">
                            Awal perjalanan hidup bersama
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    <section id="elegan-galeri" data-kartu-tumpuk data-layout-galeri="velvet" data-galeri-reel-elegan="burgundy"
        x-data="{
            modeGrid: false,
            indeksReel: 0,
            totalFoto: {{ $undangan->daftarGaleri->count() }},
            geserReel(arah) {
                const el = this.$refs.jalurReelBurgundy;
                if (!el) return;
                const lebarKartu = el.firstElementChild ? el.firstElementChild.offsetWidth + 14 : 280;
                el.scrollBy({ left: arah * lebarKartu, behavior: 'smooth' });
            },
            perbaruiIndeksReel() {
                const el = this.$refs.jalurReelBurgundy;
                if (!el || !el.firstElementChild) return;
                const lebar = el.firstElementChild.offsetWidth + 14;
                this.indeksReel = Math.min(this.totalFoto - 1, Math.max(0, Math.round(el.scrollLeft / Math.max(1, lebar))));
            }
        }"
        class="burgundy-kartu-tumpuk relative bg-[#260910] px-4 pt-13 pb-28 overflow-hidden">
        <div class="max-w-md mx-auto mb-6 flex items-end justify-between gap-3">
            <div class="text-left min-w-0">
                <h2 data-gsap="naik"
                    class="burgundy-font-judul text-3xl sm:text-[2.2rem] font-bold tracking-wide text-white">
                    {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}</h2>
                <p data-gsap="teks" data-gsap-delay="0.05"
                    class="mt-0.5 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E6C88C]">
                    {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</p>
            </div>

            <button type="button" @click="modeGrid = !modeGrid; window.SesiTemuSinema?.refresh(100)"
                class="shrink-0 rounded-full border border-[#E6C88C]/50 bg-[#3B0F1A] px-3.5 py-1.5 text-[10px] font-bold uppercase tracking-[0.16em] text-[#F5E6C4] hover:bg-[#E6C88C] hover:text-[#260910] transition cursor-pointer"
                x-text="modeGrid ? 'Mode Geser' : 'Lihat Semua'">Lihat Semua</button>
        </div>

        <div x-show="!modeGrid" class="max-w-md mx-auto space-y-4">
            <div x-ref="jalurReelBurgundy" @scroll.passive="perbaruiIndeksReel()" data-horizontal-editorial
                class="flex items-stretch gap-3 overflow-x-auto snap-x snap-mandatory no-scrollbar pb-1 cursor-grab">
                @foreach ($undangan->daftarGaleri as $galeri)
                    <button type="button"
                        @click="bukaGaleri(@js($galeri->urlFoto()), @js($galeri->keterangan))"
                        class="group relative w-[78%] sm:w-[74%] shrink-0 snap-center aspect-[4/5] overflow-hidden rounded-xl border border-[#E6C88C]/40 bg-[#1D070C] shadow-xl cursor-pointer">
                        <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri' }}"
                            loading="lazy" decoding="async"
                            class="block w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#1D070C]/85 via-transparent to-transparent">
                        </div>
                        <span
                            class="pointer-events-none absolute top-3 left-3 rounded-full bg-[#260910]/78 backdrop-blur-xs border border-[#E6C88C]/45 px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.22em] text-[#F5E6C4]">
                            {{ sprintf('%02d', $loop->iteration) }} / {{ sprintf('%02d', $loop->count) }}
                        </span>
                        @if ($galeri->keterangan)
                            <span
                                class="pointer-events-none absolute inset-x-0 bottom-0 p-3.5 text-left font-serif text-xs sm:text-sm font-medium text-[#FBF6F0] truncate">
                                {{ $galeri->keterangan }}
                            </span>
                        @endif
                    </button>
                @endforeach
            </div>

            <div class="flex items-center justify-between gap-3 pt-1">
                <button type="button" @click="geserReel(-1)" aria-label="Foto sebelumnya"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#E6C88C]/50 bg-[#3B0F1A] text-[#F5E6C4] hover:bg-[#E6C88C] hover:text-[#260910] transition cursor-pointer">&larr;</button>
                <div class="flex-1 h-1 rounded-full bg-white/12 overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-[#C49B56] via-[#F5E6C4] to-[#E6C88C] transition-all duration-300"
                        :style="'width: ' + (((indeksReel + 1) / Math.max(1, totalFoto)) * 100) + '%'"></div>
                </div>
                <button type="button" @click="geserReel(1)" aria-label="Foto berikutnya"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#E6C88C]/50 bg-[#3B0F1A] text-[#F5E6C4] hover:bg-[#E6C88C] hover:text-[#260910] transition cursor-pointer">&rarr;</button>
            </div>
        </div>

        <div x-show="modeGrid" x-cloak x-transition.opacity.duration.250ms
            class="max-w-md mx-auto grid grid-cols-2 items-stretch gap-2.5">
            @foreach ($undangan->daftarGaleri as $galeri)
                @php
                    $kelasTile = \App\Support\DataTemaUndangan::kelasGridGaleri($loop->index, $loop->count, 'artdeco');
                @endphp
                <button type="button" @click="bukaGaleri(@js($galeri->urlFoto()), @js($galeri->keterangan))"
                    class="group relative block w-full overflow-hidden rounded-xl border border-[#E6C88C]/35 bg-[#1D070C] shadow-md cursor-pointer kartu-3d {{ $kelasTile }}">
                    <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri' }}" loading="lazy"
                        decoding="async"
                        class="block w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                    @if ($galeri->keterangan)
                        <span
                            class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#1D070C]/88 via-[#1D070C]/35 to-transparent px-3 py-2 text-left text-[10.5px] font-medium text-[#F5E6C4] opacity-0 group-hover:opacity-100 transition duration-300">
                            {{ $galeri->keterangan }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>
    </section>
@endif

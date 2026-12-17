<section id="elegan-mempelai" data-kartu-tumpuk data-layout-mempelai="katedral"
    class="royal-kartu-tumpuk relative bg-[#FBF8F3] px-4 pt-14 pb-28 overflow-hidden">
    <div class="max-w-md mx-auto space-y-7">
        <div class="text-center space-y-2 px-2">
            <img data-gsap="turun" src="{{ $asetRoyal['katedral'] }}" alt="" aria-hidden="true" loading="lazy"
                decoding="async" class="w-11 mx-auto opacity-95 animasi-ayun-3d">
            <p data-gsap="turun" data-gsap-delay="0.04"
                class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#9E7B4F]">Calon Mempelai</p>
            <h2 data-gsap="naik" data-gsap-delay="0.07" class="font-serif text-3xl font-bold text-[#3B2E25]">
                {{ $undangan->teksKustom('judul_mempelai', 'Mempelai Berbahagia') }}</h2>
            <p data-gsap="teks" data-gsap-delay="0.10"
                class="text-xs sm:text-[13px] text-[#3B2E25]/76 max-w-xs mx-auto leading-relaxed">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan pernikahan putra-putri kami:') }}
            </p>
        </div>

        <article
            class="group relative rounded-t-[10.5rem] rounded-b-[1.75rem] bg-gradient-to-b from-[#FFFDF9] via-[#FAF4EA] to-[#F3E9D8] border border-[#9E7B4F]/60 shadow-[0_26px_54px_-22px_rgba(59,46,37,0.34)] overflow-hidden kartu-3d">
            <span aria-hidden="true"
                class="pointer-events-none absolute inset-2 rounded-t-[9.9rem] rounded-b-[1.35rem] border border-[#9E7B4F]/25 z-10"></span>

            <div class="relative p-3 pb-0">
                @if (!$tanpaFoto && $undangan->urlFotoPria())
                    <div data-gsap="potret"
                        class="relative w-full aspect-[4/4.6] rounded-t-[9.6rem] rounded-b-2xl border-2 border-[#C5A46D]/75 bg-[#EFE7DA] shadow-[0_14px_30px_-14px_rgba(59,46,37,0.42)] overflow-hidden">
                        <img src="{{ $undangan->urlFotoPria() }}" alt="{{ $undangan->nama_lengkap_pria }}"
                            loading="lazy" decoding="async"
                            class="w-full h-full object-cover object-top scale-[1.01] group-hover:scale-[1.05] transition duration-700">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                            style="background: linear-gradient(180deg, rgba(59,46,37,0.14) 0%, transparent 26%, transparent 68%, rgba(44,33,25,0.42) 100%);">
                        </div>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-2 rounded-t-[9rem] rounded-b-xl border border-[#FAF6EE]/45"></span>
                    </div>
                @else
                    <div data-gsap="mekar"
                        class="relative w-full py-12 rounded-t-[9.6rem] rounded-b-2xl bg-gradient-to-b from-[#6E5436] via-[#58432B] to-[#3B2E25] border-2 border-[#C5A46D]/70 shadow-inner flex flex-col items-center justify-center gap-2 overflow-hidden">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-2.5 rounded-t-[8.9rem] rounded-b-xl border border-dashed border-[#E5C99B]/40"></span>
                        <span class="relative font-serif text-5xl font-bold text-[#FAF6EE] tracking-widest drop-shadow">
                            {{ $undangan->inisialPria() }}
                        </span>
                    </div>
                @endif
            </div>

            <div class="relative z-20 -mt-6 flex items-center justify-center gap-3 px-8">
                <span aria-hidden="true"
                    class="h-px flex-1 bg-gradient-to-r from-transparent via-[#9E7B4F]/60 to-[#9E7B4F]"></span>
                <div data-gsap="mekar"
                    class="relative flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#B8945F] via-[#7B603F] to-[#4A3722] border-2 border-[#FAF6EE] ring-2 ring-[#C5A46D]/50 shadow-[0_10px_22px_-6px_rgba(59,46,37,0.55)]">
                    <span aria-hidden="true"
                        class="pointer-events-none absolute inset-[3px] rounded-full border border-dashed border-[#F3E5AB]/60"></span>
                    <span class="relative font-serif text-sm font-bold tracking-wider text-[#FAF6EE]">
                        {{ $undangan->inisialPria() }}
                    </span>
                </div>
                <span aria-hidden="true"
                    class="h-px flex-1 bg-gradient-to-l from-transparent via-[#9E7B4F]/60 to-[#9E7B4F]"></span>
            </div>

            <div class="relative px-6 pt-3.5 pb-7 text-center space-y-3 overflow-hidden">
                <span aria-hidden="true"
                    class="pointer-events-none select-none absolute top-3 left-1/2 -translate-x-1/2 font-serif text-[6.5rem] font-bold leading-none text-[#9E7B4F]/[0.06]">
                    {{ $undangan->inisialPria() }}
                </span>

                <div data-gsap="turun" class="relative z-10">
                    <span
                        class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#6E5436] via-[#58432B] to-[#6E5436] border border-[#E5C99B]/55 px-4 py-1 text-[9px] font-bold uppercase tracking-[0.28em] text-[#FAF6EE] shadow-xs">
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E5C99B]"></span>
                        <span>Mempelai Pria</span>
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E5C99B]"></span>
                    </span>
                </div>

                <div class="relative z-10 space-y-0.5">
                    <h3 data-gsap="kiri" data-gsap-delay="0.06"
                        class="font-kaligrafi text-[3.1rem] sm:text-[3.35rem] text-[#2C2119] leading-[1.08]">
                        {{ $undangan->nama_panggilan_pria }}
                    </h3>
                    <p data-gsap="teks" data-gsap-delay="0.09"
                        class="font-serif text-[15.5px] sm:text-base font-bold text-[#4A3724] tracking-wide">
                        {{ $undangan->nama_lengkap_pria }}
                    </p>
                </div>

                @if ($undangan->nama_ayah_pria || $undangan->nama_ibu_pria)
                    <div data-gsap="naik" data-gsap-delay="0.08"
                        class="relative z-10 rounded-2xl bg-white/78 border border-[#C5A46D]/45 px-4 py-3 shadow-2xs space-y-1">
                        <p class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#9E7B4F]">
                            {{ $undangan->teksKustom('label_pria', 'Putra Pertama dari') }}
                        </p>
                        <div class="flex items-center justify-center gap-2 px-10" aria-hidden="true">
                            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C5A46D]/65"></span>
                            <span class="h-1 w-1 rotate-45 bg-[#9E7B4F]"></span>
                            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C5A46D]/65"></span>
                        </div>
                        <p class="text-xs sm:text-[13px] font-medium text-[#3B2E25]/85 leading-relaxed">
                            {{ $undangan->nama_ayah_pria }} &amp; {{ $undangan->nama_ibu_pria }}
                        </p>
                    </div>
                @endif

                @if ($instagramPria !== '')
                    <div data-gsap="mekar" data-gsap-delay="0.12" class="relative z-10 pt-1">
                        <a href="https://instagram.com/{{ $instagramPria }}" target="_blank" rel="noopener"
                            class="royal-tombol inline-flex items-center gap-2 rounded-full px-5 py-2 text-[11px] font-semibold tracking-wide transition active:scale-95">
                            <svg class="w-3.5 h-3.5 shrink-0 text-[#E5C99B]" viewBox="0 0 24 24" fill="none"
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

        <div class="flex items-center justify-center gap-3.5 px-6" aria-hidden="true">
            <span data-gsap="garis"
                class="h-px flex-1 bg-gradient-to-r from-transparent via-[#C5A46D] to-[#9E7B4F]"></span>
            <span class="h-1.5 w-1.5 rotate-45 bg-[#9E7B4F]/75"></span>
            <div data-gsap="mekar" data-gsap-delay="0.06">
                <span
                    class="w-12 h-12 rounded-full bg-gradient-to-br from-[#B8945F] via-[#8E6C42] to-[#58432B] text-[#FAF6EE] border-2 border-[#FAF6EE] ring-1 ring-[#9E7B4F]/55 shadow-md flex items-center justify-center font-kaligrafi text-[1.75rem] animasi-segel">&amp;</span>
            </div>
            <span class="h-1.5 w-1.5 rotate-45 bg-[#9E7B4F]/75"></span>
            <span data-gsap="garis"
                class="h-px flex-1 bg-gradient-to-l from-transparent via-[#C5A46D] to-[#9E7B4F]"></span>
        </div>

        <article
            class="group relative rounded-t-[10.5rem] rounded-b-[1.75rem] bg-gradient-to-b from-[#FFFDF9] via-[#FAF4EA] to-[#F3E9D8] border border-[#9E7B4F]/60 shadow-[0_26px_54px_-22px_rgba(59,46,37,0.34)] overflow-hidden kartu-3d">
            <span aria-hidden="true"
                class="pointer-events-none absolute inset-2 rounded-t-[9.9rem] rounded-b-[1.35rem] border border-[#9E7B4F]/25 z-10"></span>

            <div class="relative p-3 pb-0">
                @if (!$tanpaFoto && $undangan->urlFotoWanita())
                    <div data-gsap="potret"
                        class="relative w-full aspect-[4/4.6] rounded-t-[9.6rem] rounded-b-2xl border-2 border-[#C5A46D]/75 bg-[#EFE7DA] shadow-[0_14px_30px_-14px_rgba(59,46,37,0.42)] overflow-hidden">
                        <img src="{{ $undangan->urlFotoWanita() }}" alt="{{ $undangan->nama_lengkap_wanita }}"
                            loading="lazy" decoding="async"
                            class="w-full h-full object-cover object-top scale-[1.01] group-hover:scale-[1.05] transition duration-700">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                            style="background: linear-gradient(180deg, rgba(59,46,37,0.14) 0%, transparent 26%, transparent 68%, rgba(44,33,25,0.42) 100%);">
                        </div>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-2 rounded-t-[9rem] rounded-b-xl border border-[#FAF6EE]/45"></span>
                    </div>
                @else
                    <div data-gsap="mekar"
                        class="relative w-full py-12 rounded-t-[9.6rem] rounded-b-2xl bg-gradient-to-b from-[#6E5436] via-[#58432B] to-[#3B2E25] border-2 border-[#C5A46D]/70 shadow-inner flex flex-col items-center justify-center gap-2 overflow-hidden">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-2.5 rounded-t-[8.9rem] rounded-b-xl border border-dashed border-[#E5C99B]/40"></span>
                        <span
                            class="relative font-serif text-5xl font-bold text-[#FAF6EE] tracking-widest drop-shadow">
                            {{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                @endif
            </div>

            <div class="relative z-20 -mt-6 flex items-center justify-center gap-3 px-8">
                <span aria-hidden="true"
                    class="h-px flex-1 bg-gradient-to-r from-transparent via-[#9E7B4F]/60 to-[#9E7B4F]"></span>
                <div data-gsap="mekar"
                    class="relative flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-[#B8945F] via-[#7B603F] to-[#4A3722] border-2 border-[#FAF6EE] ring-2 ring-[#C5A46D]/50 shadow-[0_10px_22px_-6px_rgba(59,46,37,0.55)]">
                    <span aria-hidden="true"
                        class="pointer-events-none absolute inset-[3px] rounded-full border border-dashed border-[#F3E5AB]/60"></span>
                    <span class="relative font-serif text-sm font-bold tracking-wider text-[#FAF6EE]">
                        {{ $undangan->inisialWanita() }}
                    </span>
                </div>
                <span aria-hidden="true"
                    class="h-px flex-1 bg-gradient-to-l from-transparent via-[#9E7B4F]/60 to-[#9E7B4F]"></span>
            </div>

            <div class="relative px-6 pt-3.5 pb-7 text-center space-y-3 overflow-hidden">
                <span aria-hidden="true"
                    class="pointer-events-none select-none absolute top-3 left-1/2 -translate-x-1/2 font-serif text-[6.5rem] font-bold leading-none text-[#9E7B4F]/[0.06]">
                    {{ $undangan->inisialWanita() }}
                </span>

                <div data-gsap="turun" class="relative z-10">
                    <span
                        class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#6E5436] via-[#58432B] to-[#6E5436] border border-[#E5C99B]/55 px-4 py-1 text-[9px] font-bold uppercase tracking-[0.28em] text-[#FAF6EE] shadow-xs">
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E5C99B]"></span>
                        <span>Mempelai Wanita</span>
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E5C99B]"></span>
                    </span>
                </div>

                <div class="relative z-10 space-y-0.5">
                    <h3 data-gsap="kanan" data-gsap-delay="0.06"
                        class="font-kaligrafi text-[3.1rem] sm:text-[3.35rem] text-[#2C2119] leading-[1.08]">
                        {{ $undangan->nama_panggilan_wanita }}
                    </h3>
                    <p data-gsap="teks" data-gsap-delay="0.09"
                        class="font-serif text-[15.5px] sm:text-base font-bold text-[#4A3724] tracking-wide">
                        {{ $undangan->nama_lengkap_wanita }}
                    </p>
                </div>

                @if ($undangan->nama_ayah_wanita || $undangan->nama_ibu_wanita)
                    <div data-gsap="naik" data-gsap-delay="0.08"
                        class="relative z-10 rounded-2xl bg-white/78 border border-[#C5A46D]/45 px-4 py-3 shadow-2xs space-y-1">
                        <p class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#9E7B4F]">
                            {{ $undangan->teksKustom('label_wanita', 'Putri Kedua dari') }}
                        </p>
                        <div class="flex items-center justify-center gap-2 px-10" aria-hidden="true">
                            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C5A46D]/65"></span>
                            <span class="h-1 w-1 rotate-45 bg-[#9E7B4F]"></span>
                            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C5A46D]/65"></span>
                        </div>
                        <p class="text-xs sm:text-[13px] font-medium text-[#3B2E25]/85 leading-relaxed">
                            {{ $undangan->nama_ayah_wanita }} &amp; {{ $undangan->nama_ibu_wanita }}
                        </p>
                    </div>
                @endif

                @if ($instagramWanita !== '')
                    <div data-gsap="mekar" data-gsap-delay="0.12" class="relative z-10 pt-1">
                        <a href="https://instagram.com/{{ $instagramWanita }}" target="_blank" rel="noopener"
                            class="royal-tombol inline-flex items-center gap-2 rounded-full px-5 py-2 text-[11px] font-semibold tracking-wide transition active:scale-95">
                            <svg class="w-3.5 h-3.5 shrink-0 text-[#E5C99B]" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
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
    <div id="elegan-tanggal" data-kartu-tumpuk class="royal-kartu-tumpuk bg-[#7B603F] overflow-hidden">
        @if ($fotoGaleriSlideshow->isNotEmpty())
            <div data-slideshow-royal data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
                class="relative h-68 sm:h-76 w-full overflow-hidden bg-[#58432B]">
                @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
                    <img src="{{ $urlSlide }}"
                        alt="Momen Bahagia {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                        decoding="async"
                        class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-top"
                        :class="kelasSlide({{ $idxSlide }})">
                @endforeach
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
                    style="background: linear-gradient(180deg, rgba(251,248,243,0.42) 0%, rgba(123,96,63,0.28) 46%, #7B603F 100%);">
                </div>
            </div>
        @endif

        @if ($undangan->fiturAktif('hitung_mundur') && $isoTarget)
            <section data-layout-countdown="katedral" x-data="{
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
                class="relative bg-gradient-to-b from-[#7B603F] via-[#684F33] to-[#58432B] shadow-[0_-2px_0_0_#7B603F] text-[#FAF6EE] px-5 pt-13 pb-28 text-center overflow-hidden">
                <div class="max-w-md mx-auto space-y-5">
                    <div class="space-y-1.5">
                        <img src="{{ $asetRoyal['katedral'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" data-gsap="turun" class="w-11 mx-auto opacity-95 drop-shadow">
                        <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#E5C99B]">
                            Menuju Hari Bahagia</p>
                        <h2 data-gsap="naik" data-gsap-delay="0.06"
                            class="font-serif text-3xl sm:text-4xl font-bold text-white">
                            {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}</h2>
                        <p data-gsap="teks" data-gsap-delay="0.08" class="text-xs font-medium text-[#FAF6EE]/85">
                            {{ $tanggalLengkap }}
                        </p>
                    </div>

                    <div class="grid grid-cols-4 gap-2.5 pt-1 panggung-3d">
                        @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                            <div data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                class="rounded-2xl bg-[#FBF8F3] text-[#3B2E25] border border-[#E5C99B] py-3.5 px-1 shadow-lg">
                                <div class="font-serif text-2xl sm:text-3xl font-bold leading-none text-[#58432B] tabular-nums"
                                    x-text="{{ $var }}"
                                    x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                                    00</div>
                                <div class="mt-1.5 text-[9px] uppercase tracking-widest font-bold text-[#9E7B4F]">
                                    {{ $label }}</div>
                            </div>
                        @endforeach
                    </div>

                    <p data-gsap="teks" class="text-xs text-[#FAF6EE]/85 max-w-xs mx-auto leading-relaxed">
                        {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.') }}
                    </p>

                    @if ($googleCalUrl)
                        <div data-gsap="mekar" data-gsap-delay="0.10" class="pt-1">
                            <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                                class="royal-tombol-gading inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs font-bold uppercase tracking-wider transition active:scale-95">
                                <svg class="w-3.5 h-3.5 shrink-0 text-[#7B603F]" viewBox="0 0 24 24" fill="none"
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
    <section id="elegan-acara" data-kartu-tumpuk data-layout-acara="katedral"
        class="royal-kartu-tumpuk relative bg-[#FBF8F3] px-4 pt-14 pb-28 overflow-hidden">
        <div class="max-w-md mx-auto space-y-6">
            <div class="text-center space-y-1.5">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#9E7B4F]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#9E7B4F]">Waktu &amp; Tempat</p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#9E7B4F]"></span>
                </div>
                <h2 data-gsap="naik" data-gsap-delay="0.06" class="font-serif text-3xl font-bold text-[#3B2E25]">
                    {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}</h2>
                <p data-gsap="teks" data-gsap-delay="0.08"
                    class="text-xs text-[#3B2E25]/74 max-w-xs mx-auto leading-relaxed">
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
                        class="relative rounded-[1.75rem] bg-gradient-to-b from-[#FFFDF9] via-[#FAF4EA] to-[#F3E9D8] border border-[#9E7B4F]/60 shadow-[0_24px_48px_-20px_rgba(59,46,37,0.3)] overflow-hidden kartu-3d">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-2 rounded-[1.35rem] border border-[#9E7B4F]/24 z-10"></span>

                        <div
                            class="relative bg-gradient-to-b from-[#6E5436] via-[#58432B] to-[#3B2E25] px-5 pt-6 pb-9 text-center text-[#FAF6EE] overflow-hidden">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                style="background: radial-gradient(ellipse 72% 70% at 50% 0%, rgba(229,201,155,0.24) 0%, transparent 72%);">
                            </div>
                            <span aria-hidden="true"
                                class="pointer-events-none select-none absolute -right-2 -top-3 font-serif text-[5.25rem] font-bold leading-none text-[#FAF6EE]/[0.06]">
                                {{ $nomorProsesi }}
                            </span>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute inset-x-3 top-2.5 h-[calc(100%-0.5rem)] rounded-t-[1.15rem] border-t border-x border-[#E5C99B]/30"></span>

                            <div class="relative z-10 space-y-2">
                                <div data-gsap="turun" class="flex justify-center">
                                    <span
                                        class="inline-flex items-center gap-2 rounded-full border border-[#E5C99B]/45 bg-[#FAF6EE]/10 backdrop-blur-xs px-3.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.28em] text-[#F3E5AB]">
                                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E5C99B]"></span>
                                        <span>Acara {{ $nomorProsesi }} &bull; {{ $hariProsesi }}</span>
                                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E5C99B]"></span>
                                    </span>
                                </div>
                                <h3 data-gsap="mekar" data-gsap-delay="0.05"
                                    class="font-serif text-[1.45rem] sm:text-2xl font-bold text-white leading-snug drop-shadow-xs">
                                    {{ $acara->nama_acara }}
                                </h3>
                            </div>

                            <svg aria-hidden="true" viewBox="0 0 400 22" preserveAspectRatio="none"
                                class="pointer-events-none absolute inset-x-0 bottom-0 w-full h-[18px]">
                                <path d="M0,22 Q200,0 400,22 L400,22 L0,22 Z" fill="#FCF9F3" />
                                <path d="M0,21 Q200,-1 400,21" fill="none" stroke="#C5A46D" stroke-opacity="0.55"
                                    stroke-width="1.2" />
                            </svg>
                        </div>

                        <div class="relative z-20 -mt-5 flex items-center justify-center">
                            <div data-gsap="mekar"
                                class="relative flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-[#B8945F] via-[#7B603F] to-[#4A3722] border-2 border-[#FAF6EE] ring-2 ring-[#C5A46D]/50 shadow-[0_8px_18px_-6px_rgba(59,46,37,0.55)]">
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute inset-[2.5px] rounded-full border border-dashed border-[#F3E5AB]/60"></span>
                                <span class="relative font-serif text-[11px] font-bold tracking-wider text-[#FAF6EE]">
                                    {{ $nomorProsesi }}
                                </span>
                            </div>
                        </div>

                        <div class="relative z-10 px-5 pt-4 pb-6 text-center space-y-4">
                            <div data-gsap="naik" data-gsap-delay="0.08"
                                class="rounded-2xl bg-white/85 border border-[#C5A46D]/45 px-3.5 py-3.5 shadow-2xs">
                                <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-2.5">
                                    <div class="flex items-center justify-center gap-2 text-left min-w-0">
                                        <span
                                            class="font-serif text-[2.2rem] font-bold leading-none text-[#58432B] tabular-nums shrink-0">
                                            {{ $acara->tanggal_acara->format('d') }}
                                        </span>
                                        <div class="leading-tight min-w-0">
                                            <p
                                                class="text-[10.5px] font-bold uppercase tracking-[0.12em] text-[#3B2E25] truncate">
                                                {{ $bulanProsesi }}
                                            </p>
                                            <p class="text-[11px] font-semibold tracking-[0.14em] text-[#9E7B4F]">
                                                {{ $acara->tanggal_acara->format('Y') }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex flex-col items-center gap-1 py-0.5" aria-hidden="true">
                                        <span class="h-3.5 w-px bg-gradient-to-b from-transparent to-[#C5A46D]"></span>
                                        <span class="h-1.5 w-1.5 rotate-45 bg-[#9E7B4F]"></span>
                                        <span class="h-3.5 w-px bg-gradient-to-t from-transparent to-[#C5A46D]"></span>
                                    </div>

                                    <div class="text-center leading-tight space-y-0.5 min-w-0">
                                        <p
                                            class="inline-flex items-center justify-center gap-1 text-[9px] font-bold uppercase tracking-[0.22em] text-[#9E7B4F]">
                                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="12" cy="12" r="9" />
                                                <path d="M12 7v5l3 2" />
                                            </svg>
                                            <span>Pukul</span>
                                        </p>
                                        <p class="text-[11.5px] sm:text-xs font-bold text-[#3B2E25] whitespace-nowrap">
                                            {{ \Illuminate\Support\Str::substr($acara->waktu_mulai, 0, 5) }} &ndash;
                                            {{ $waktuSelesaiTeks }}
                                            <span class="font-semibold text-[#7B603F]">{{ $acara->zona_waktu }}</span>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-1.5 px-1">
                                <div data-gsap="turun" class="flex justify-center">
                                    <span
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#EFE7DA] border border-[#C5A46D]/60 text-[#7B603F] shadow-2xs">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"
                                            aria-hidden="true">
                                            <path
                                                d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                        </svg>
                                    </span>
                                </div>
                                <p data-gsap="kiri" data-gsap-delay="0.11"
                                    class="font-serif text-[16.5px] sm:text-[17px] font-bold text-[#2C2119] leading-snug">
                                    {{ $acara->nama_tempat }}
                                </p>
                                <p data-gsap="teks" data-gsap-delay="0.13"
                                    class="text-xs text-[#3B2E25]/76 leading-relaxed max-w-xs mx-auto">
                                    {{ $acara->alamat_lengkap }}
                                </p>
                            </div>

                            @if ($acara->link_maps)
                                <div data-gsap="mekar" data-gsap-delay="0.15" class="pt-1">
                                    <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                        class="royal-tombol inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-[11px] font-bold uppercase tracking-[0.16em] ring-1 ring-[#E5C99B]/45 transition active:scale-95">
                                        <svg class="w-3.5 h-3.5 shrink-0 text-[#E5C99B]" viewBox="0 0 24 24"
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
        class="royal-kartu-tumpuk relative bg-[#EFE7DA] px-4 pt-11 pb-28 space-y-5 overflow-hidden">
        @if ($adaDressCode)
            <div data-section-dress-code="katedral"
                class="max-w-md mx-auto rounded-3xl bg-[#FBF8F3] border border-[#9E7B4F]/50 p-6 text-center space-y-3.5 shadow-md kartu-3d">
                <h3 data-gsap="naik"
                    class="font-kaligrafi text-[2.35rem] sm:text-[2.55rem] text-[#3B2E25] leading-tight">
                    Dress Code</h3>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="text-xs sm:text-sm text-[#3B2E25]/82 leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}</p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="flex flex-wrap items-center justify-center gap-3.5 pt-1">
                        @foreach ($dressCodeWarna as $hex)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.05, 2, '.', '') }}"
                                title="{{ $hex }}"
                                class="h-11 w-11 rounded-full ring-2 ring-white border border-[#9E7B4F]/60 shadow-sm"
                                style="background-color: {{ $hex }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div
                class="max-w-md mx-auto rounded-3xl bg-white border border-[#9E7B4F]/50 p-6 text-center space-y-3 shadow-md kartu-3d">
                <h3 data-gsap="naik" data-gsap-delay="0.05"
                    class="font-kaligrafi text-[2.35rem] sm:text-[2.55rem] text-[#3B2E25] leading-tight">Live
                    Streaming</h3>
                <p data-gsap="teks" data-gsap-delay="0.09"
                    class="text-xs sm:text-sm text-[#3B2E25]/80 leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.12" class="pt-1">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="royal-tombol inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-wider transition active:scale-95">
                        <svg class="w-4 h-4 shrink-0 text-[#E5C99B]" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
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
    <section data-kartu-tumpuk data-layout-cerita="katedral"
        class="royal-kartu-tumpuk relative bg-[#FBF8F3] px-4 pt-13 pb-28 overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 80% 48% at 50% 44%, rgba(198,167,125,0.14) 0%, transparent 72%);">
        </div>

        <div class="relative z-10 max-w-md mx-auto">
            <div data-scroll-scrub class="text-center mb-8 overflow-hidden py-1 space-y-2">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5" aria-hidden="true">
                    <span class="h-px w-8 bg-gradient-to-r from-transparent to-[#9E7B4F]/75"></span>
                    <span
                        class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-[#9E7B4F]/55 bg-white text-[10px] font-serif text-[#9E7B4F] shadow-xs">&#10022;</span>
                    <span class="h-px w-8 bg-gradient-to-l from-transparent to-[#9E7B4F]/75"></span>
                </div>
                <div data-gsap="kiri">
                    <div class="scroll-scrub-kiri flex items-center justify-center gap-2.5">
                        <span aria-hidden="true"
                            class="h-px w-8 bg-gradient-to-r from-transparent to-[#9E7B4F]/75"></span>
                        <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#9E7B4F]">Kisah Kami</p>
                        <span aria-hidden="true"
                            class="h-px w-8 bg-gradient-to-l from-transparent to-[#9E7B4F]/75"></span>
                    </div>
                </div>
                <div data-gsap="kanan" data-gsap-delay="0.06">
                    <h2
                        class="scroll-scrub-kanan font-kaligrafi text-[2.65rem] sm:text-[2.95rem] leading-tight text-[#3B2E25]">
                        {{ $undangan->teksKustom('judul_cerita', 'Cerita Cinta') }}</h2>
                </div>
                <p data-gsap="teks" data-gsap-delay="0.09"
                    class="text-xs text-[#6E5947]/85 max-w-xs mx-auto leading-relaxed">
                    Lembaran perjalanan singkat yang merangkai pertemuan kami hingga melangkah ke pelaminan.
                </p>
            </div>

            <div data-pilar-mihrab class="relative pt-1 pb-2">
                <div data-pilar-rel aria-hidden="true"
                    class="pointer-events-none absolute top-9 bottom-16 left-1/2 -translate-x-1/2 w-6 z-0 flex justify-center">
                    <span
                        class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[7px] border-x border-[#9E7B4F]/22"></span>
                    <span
                        class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[1.5px] bg-[#9E7B4F]/24 rounded-full"></span>
                    <span data-pilar-isi
                        class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[2.5px] origin-top rounded-full bg-gradient-to-b from-[#DFC7A5] via-[#9E7B4F] to-[#58432B] shadow-[0_0_12px_rgba(158,123,79,0.58)]"
                        style="transform: scaleY(0);"></span>
                    <div data-pilar-cahaya
                        class="absolute left-1/2 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300"
                        style="top: 0%;">
                        <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#C6A77D]/65"></span>
                        <span
                            class="relative h-2.5 w-2.5 rounded-full bg-[#FFFDF9] border-2 border-[#7B603F] shadow-[0_0_12px_rgba(158,123,79,0.85)]"></span>
                    </div>
                </div>

                <div class="relative z-10 flex flex-col items-center gap-3 mb-12">
                    <p
                        class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#6E5436] via-[#58432B] to-[#6E5436] border border-[#E5C99B]/55 px-4 py-1 text-[9px] font-bold uppercase tracking-[0.28em] text-[#FAF6EE] shadow-xs">
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E5C99B]"></span>
                        <span>Awal Kisah Kami</span>
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E5C99B]"></span>
                    </p>
                    <span aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#7B603F] border-2 border-[#FAF6EE] shadow-[0_0_0_4px_rgba(158,123,79,0.2)]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#FAF6EE]"></span>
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
                                class="pilar-ivory-segel absolute -top-5 left-1/2 -translate-x-1/2 z-20 flex h-10 w-10 items-center justify-center rounded-full bg-[#FAF6EE] border-2 border-[#9E7B4F]/80 font-serif text-xs font-bold text-[#6E5436] ring-4 ring-[#FBF8F3] shadow-md">
                                <span
                                    class="pointer-events-none absolute inset-[3px] rounded-full border border-dashed border-current opacity-50"></span>
                                <span class="relative">{{ $labelRomawi }}</span>
                            </div>

                            <article data-pilar-kartu data-gsap="naik"
                                class="pilar-ivory-kartu group relative rounded-[1.65rem] bg-gradient-to-b from-[#FFFDF9] via-[#FAF4EA] to-[#F3E9D8] border border-[#9E7B4F]/60 shadow-[0_22px_46px_-18px_rgba(59,46,37,0.28)] overflow-hidden kartu-3d">
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute inset-2 rounded-[1.25rem] border border-[#9E7B4F]/22 z-10"></span>

                                <div
                                    class="relative flex items-center justify-between gap-2 bg-gradient-to-r from-[#58432B] via-[#6E5436] to-[#58432B] px-5 pt-6 pb-3 text-[#FAF6EE] border-b border-[#E5C99B]/45">
                                    <span
                                        class="inline-flex items-center gap-1.5 text-[9.5px] font-bold uppercase tracking-[0.26em] text-[#F3E5AB]">
                                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E5C99B]"></span>
                                        <span>Bab {{ $labelRomawi }}</span>
                                    </span>
                                    @if (!empty($cerita['tanggal']))
                                        <span
                                            class="rounded-full border border-[#E5C99B]/45 bg-[#FAF6EE]/10 px-3 py-0.5 text-[9.5px] font-semibold tracking-wider text-[#FAF6EE]">
                                            {{ $cerita['tanggal'] }}
                                        </span>
                                    @endif
                                </div>

                                @if ($urlFotoBab)
                                    <div class="relative z-10 p-3 pb-0">
                                        <button type="button"
                                            @click="bukaGaleri(@js($urlFotoBab), @js($cerita['judul'] ?? 'Cerita Cinta'))"
                                            class="relative block w-full overflow-hidden rounded-2xl aspect-[16/10] bg-[#EFE7DA] border-2 border-[#C5A46D]/60 shadow-sm cursor-pointer">
                                            <img src="{{ $urlFotoBab }}"
                                                alt="{{ $cerita['judul'] ?? 'Cerita Cinta' }}" loading="lazy"
                                                decoding="async"
                                                class="pilar-potret-img w-full h-full object-cover object-center">
                                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                                style="background: linear-gradient(180deg, rgba(59,46,37,0.08) 0%, transparent 45%, rgba(44,33,25,0.34) 100%);">
                                            </div>
                                            <span aria-hidden="true"
                                                class="pointer-events-none absolute inset-1.5 rounded-xl border border-[#FAF6EE]/40"></span>
                                        </button>
                                    </div>
                                @endif

                                <div
                                    class="relative z-10 px-6 {{ $urlFotoBab ? 'pt-4 pb-6' : 'py-6' }} text-center space-y-2.5 overflow-hidden">
                                    <span aria-hidden="true"
                                        class="pointer-events-none select-none absolute top-2 left-1/2 -translate-x-1/2 font-serif text-[5.5rem] font-bold leading-none text-[#9E7B4F]/[0.06]">
                                        {{ $labelRomawi }}
                                    </span>

                                    <h3
                                        class="relative font-serif text-xl sm:text-[1.32rem] font-bold text-[#2C2119] leading-snug">
                                        {{ $cerita['judul'] ?? '' }}
                                    </h3>

                                    <div class="relative flex items-center justify-center gap-2.5 px-10"
                                        aria-hidden="true">
                                        <span
                                            class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C5A46D]/80"></span>
                                        <span class="h-1.5 w-1.5 rotate-45 bg-[#9E7B4F]"></span>
                                        <span
                                            class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C5A46D]/80"></span>
                                    </div>

                                    <p
                                        class="relative text-xs sm:text-[13.5px] text-[#3B2E25]/82 leading-[1.78] max-w-xs mx-auto">
                                        {{ $cerita['cerita'] ?? '' }}
                                    </p>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="relative z-10 mt-12 flex flex-col items-center gap-2.5 text-center">
                    <div data-pilar-akhir aria-hidden="true"
                        class="pilar-ivory-akhir flex h-11 w-11 items-center justify-center rounded-full bg-[#FAF6EE] border-2 border-[#9E7B4F]/80 text-[#7B603F] ring-4 ring-[#FBF8F3] shadow-md">
                        <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                    <div class="space-y-0.5">
                        <p class="font-serif text-[11px] font-bold uppercase tracking-[0.3em] text-[#58432B]">
                            Menuju Hari Bahagia
                        </p>
                        <p class="text-[11px] text-[#7B603F]/80">
                            Awal perjalanan hidup bersama
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    <section id="elegan-galeri" data-kartu-tumpuk data-layout-galeri="katedral" data-galeri-reel-elegan="ivory"
        x-data="{
            modeGrid: false,
            indeksReel: 0,
            totalFoto: {{ $undangan->daftarGaleri->count() }},
            geserReel(arah) {
                const el = this.$refs.jalurReelRoyal;
                if (!el) return;
                const lebarKartu = el.firstElementChild ? el.firstElementChild.offsetWidth + 14 : 280;
                el.scrollBy({ left: arah * lebarKartu, behavior: 'smooth' });
            },
            perbaruiIndeksReel() {
                const el = this.$refs.jalurReelRoyal;
                if (!el || !el.firstElementChild) return;
                const lebar = el.firstElementChild.offsetWidth + 14;
                this.indeksReel = Math.min(this.totalFoto - 1, Math.max(0, Math.round(el.scrollLeft / Math.max(1, lebar))));
            }
        }" class="royal-kartu-tumpuk relative bg-[#EFE7DA] px-4 pt-13 pb-28 overflow-hidden">
        <div class="max-w-md mx-auto mb-6 flex items-end justify-between gap-3">
            <div class="text-left min-w-0">
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.55rem] sm:text-[2.85rem] text-[#3B2E25] leading-tight">
                    {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}</h2>
                <p data-gsap="teks" data-gsap-delay="0.05"
                    class="mt-0.5 text-[10px] font-bold uppercase tracking-[0.34em] text-[#9E7B4F]">
                    {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</p>
            </div>

            <button type="button" @click="modeGrid = !modeGrid; window.SesiTemuSinema?.refresh(100)"
                class="shrink-0 rounded-full border border-[#9E7B4F]/45 bg-[#FBF8F3] px-3.5 py-1.5 text-[10px] font-bold uppercase tracking-[0.14em] text-[#58432B] hover:bg-[#9E7B4F] hover:text-white transition cursor-pointer"
                x-text="modeGrid ? 'Mode Geser' : 'Lihat Semua'">Lihat Semua</button>
        </div>

        <div x-show="!modeGrid" class="max-w-md mx-auto space-y-4">
            <div x-ref="jalurReelRoyal" @scroll.passive="perbaruiIndeksReel()" data-horizontal-editorial
                class="flex items-stretch gap-3 overflow-x-auto snap-x snap-mandatory no-scrollbar pb-1 cursor-grab">
                @foreach ($undangan->daftarGaleri as $galeri)
                    <button type="button"
                        @click="bukaGaleri(@js($galeri->urlFoto()), @js($galeri->keterangan))"
                        class="group relative w-[78%] sm:w-[74%] shrink-0 snap-center aspect-[4/5] overflow-hidden rounded-xl border border-[#9E7B4F]/30 bg-[#E5DBC9] shadow-md cursor-pointer">
                        <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri' }}"
                            loading="lazy" decoding="async"
                            class="block w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#2B211A]/80 via-transparent to-transparent">
                        </div>
                        <span
                            class="pointer-events-none absolute top-3 left-3 rounded-full bg-[#FBF8F3]/90 border border-[#9E7B4F]/35 px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.2em] text-[#58432B]">
                            {{ sprintf('%02d', $loop->iteration) }} / {{ sprintf('%02d', $loop->count) }}
                        </span>
                        @if ($galeri->keterangan)
                            <span
                                class="pointer-events-none absolute inset-x-0 bottom-0 px-3.5 py-3 text-left font-serif text-xs font-medium text-[#FAF6EE] truncate">
                                {{ $galeri->keterangan }}
                            </span>
                        @endif
                    </button>
                @endforeach
            </div>

            <div class="flex items-center justify-between gap-3 pt-1">
                <button type="button" @click="geserReel(-1)" aria-label="Foto sebelumnya"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#9E7B4F]/45 bg-[#FBF8F3] text-[#58432B] hover:bg-[#9E7B4F] hover:text-white transition cursor-pointer">&larr;</button>
                <div class="flex-1 h-1 rounded-full bg-[#9E7B4F]/20 overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-[#9E7B4F] to-[#58432B] transition-all duration-300"
                        :style="'width: ' + (((indeksReel + 1) / Math.max(1, totalFoto)) * 100) + '%'"></div>
                </div>
                <button type="button" @click="geserReel(1)" aria-label="Foto berikutnya"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#9E7B4F]/45 bg-[#FBF8F3] text-[#58432B] hover:bg-[#9E7B4F] hover:text-white transition cursor-pointer">&rarr;</button>
            </div>
        </div>

        @php
            $totalGaleriRoyal = $undangan->daftarGaleri->count();
        @endphp
        <div x-show="modeGrid" x-cloak x-transition.opacity.duration.250ms
            class="max-w-md mx-auto grid grid-cols-12 gap-2.5">
            @foreach ($undangan->daftarGaleri as $galeri)
                @php
                    $pola = $loop->index % 5;
                    $sisa = $totalGaleriRoyal - $loop->index;
                    $kelasTile = match (true) {
                        $pola === 0 => 'col-span-12 aspect-[16/10]',
                        $sisa === 1 && ($pola === 1 || $pola === 3) => 'col-span-12 aspect-[16/10]',
                        $pola === 1 => 'col-span-7 h-48 sm:h-56',
                        $pola === 2 => 'col-span-5 h-48 sm:h-56',
                        $pola === 3 => 'col-span-5 h-48 sm:h-56',
                        default => 'col-span-7 h-48 sm:h-56',
                    };
                @endphp
                <button type="button" @click="bukaGaleri(@js($galeri->urlFoto()), @js($galeri->keterangan))"
                    class="group relative block w-full overflow-hidden rounded-xl border border-[#9E7B4F]/30 bg-[#E5DBC9] shadow-sm cursor-pointer kartu-3d {{ $kelasTile }}">
                    <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri' }}" loading="lazy"
                        decoding="async"
                        class="block w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                    @if ($galeri->keterangan)
                        <span
                            class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#2B211A]/85 via-[#2B211A]/30 to-transparent px-3 py-2 text-left text-[10.5px] font-medium text-[#FAF6EE] opacity-0 group-hover:opacity-100 transition duration-300">
                            {{ $galeri->keterangan }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>
    </section>
@endif

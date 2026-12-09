<section id="elegan-mempelai" data-kartu-tumpuk data-layout-mempelai="katedral"
    class="royal-kartu-tumpuk relative bg-[#FBF8F3] px-4 py-14 overflow-hidden">
    <div class="max-w-md mx-auto space-y-7">
        <div class="text-center space-y-2 px-2">
            <img data-gsap="turun" src="{{ $asetRoyal['katedral'] }}" alt="" aria-hidden="true" loading="lazy"
                decoding="async" class="w-11 mx-auto opacity-95 animasi-ayun-3d">
            <p data-gsap="turun" data-gsap-delay="0.04"
                class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#9E7B4F]">Royal Couple</p>
            <h2 data-gsap="naik" data-gsap-delay="0.07" class="font-serif text-3xl font-bold text-[#3B2E25]">
                {{ $undangan->teksKustom('judul_mempelai', 'Mempelai Berbahagia') }}</h2>
            <p data-gsap="teks" data-gsap-delay="0.10"
                class="text-xs sm:text-[13px] text-[#3B2E25]/76 max-w-xs mx-auto leading-relaxed">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan pernikahan putra-putri kami:') }}
            </p>
        </div>

        <article class="group rounded-3xl bg-white border border-[#9E7B4F]/55 p-2 shadow-xl kartu-3d">
            <div class="rounded-[1.25rem] border border-dashed border-[#9E7B4F]/45 px-5 py-7 text-center space-y-3">
                @if (!$tanpaFoto && $undangan->urlFotoPria())
                    <div data-gsap="potret"
                        class="mx-auto w-48 sm:w-52 aspect-[4/4.8] p-1.5 rounded-t-[8rem] rounded-b-2xl border-2 border-[#9E7B4F]/65 bg-[#FBF8F3] shadow-md overflow-hidden">
                        <img src="{{ $undangan->urlFotoPria() }}" alt="{{ $undangan->nama_lengkap_pria }}"
                            loading="lazy" decoding="async"
                            class="w-full h-full rounded-t-[7.5rem] rounded-b-xl object-cover object-top group-hover:scale-105 transition duration-700">
                    </div>
                @else
                    <div data-gsap="mekar"
                        class="mx-auto w-24 h-28 rounded-t-full rounded-b-2xl bg-[#EFE7DA] border-2 border-[#9E7B4F] flex items-center justify-center font-serif text-3xl font-bold text-[#58432B] shadow-inner">
                        {{ $undangan->inisialPria() }}
                    </div>
                @endif

                <div data-gsap="turun" class="pt-1">
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-[#EFE7DA]/85 border border-[#9E7B4F]/45 px-3.5 py-0.5 text-[9.5px] font-bold uppercase tracking-[0.26em] text-[#7B603F]">
                        Mempelai Pria
                    </span>
                </div>

                <h3 data-gsap="kiri" data-gsap-delay="0.06"
                    class="font-kaligrafi text-[2.85rem] sm:text-5xl text-[#3B2E25] leading-tight">
                    {{ $undangan->nama_panggilan_pria }}
                </h3>
                <p data-gsap="teks" data-gsap-delay="0.09" class="font-serif text-base font-bold text-[#3B2E25]">
                    {{ $undangan->nama_lengkap_pria }}
                </p>

                @if ($undangan->nama_ayah_pria || $undangan->nama_ibu_pria)
                    <div class="pt-1 space-y-1">
                        <div data-gsap="garis" class="flex items-center justify-center gap-2.5 px-10"
                            aria-hidden="true">
                            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#9E7B4F]/55"></span>
                            <span class="w-1 h-1 rounded-full bg-[#9E7B4F]"></span>
                            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#9E7B4F]/55"></span>
                        </div>
                        <p data-gsap="teks"
                            class="text-[9.5px] font-bold uppercase tracking-[0.24em] text-[#9E7B4F] pt-0.5">
                            {{ $undangan->teksKustom('label_pria', 'Putra Pertama dari') }}</p>
                        <p data-gsap="teks" data-gsap-delay="0.06"
                            class="text-xs sm:text-[13px] text-[#3B2E25]/78 leading-relaxed max-w-xs mx-auto">
                            {{ $undangan->nama_ayah_pria }} &amp; {{ $undangan->nama_ibu_pria }}
                        </p>
                    </div>
                @endif

                @if ($instagramPria !== '')
                    <div data-gsap="mekar" data-gsap-delay="0.12" class="pt-1.5">
                        <a href="https://instagram.com/{{ $instagramPria }}" target="_blank" rel="noopener"
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#9E7B4F]/55 bg-[#FBF8F3] px-4 py-1.5 text-[11px] font-semibold text-[#58432B] hover:bg-[#9E7B4F] hover:text-white transition active:scale-95">
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                            </svg>
                            <span>{{ $instagramPria }}</span>
                        </a>
                    </div>
                @endif
            </div>
        </article>

        <div class="flex items-center justify-center gap-4 px-6" aria-hidden="true">
            <span data-gsap="garis" class="h-px flex-1 bg-gradient-to-r from-transparent to-[#9E7B4F]"></span>
            <div data-gsap="mekar" data-gsap-delay="0.06">
                <span
                    class="w-11 h-11 rounded-full bg-[#9E7B4F] text-[#FAF6EE] border-2 border-[#E5C99B] shadow-md flex items-center justify-center font-kaligrafi text-2xl animasi-segel">&amp;</span>
            </div>
            <span data-gsap="garis" class="h-px flex-1 bg-gradient-to-l from-transparent to-[#9E7B4F]"></span>
        </div>

        <article class="group rounded-3xl bg-white border border-[#9E7B4F]/55 p-2 shadow-xl kartu-3d">
            <div class="rounded-[1.25rem] border border-dashed border-[#9E7B4F]/45 px-5 py-7 text-center space-y-3">
                @if (!$tanpaFoto && $undangan->urlFotoWanita())
                    <div data-gsap="potret"
                        class="mx-auto w-48 sm:w-52 aspect-[4/4.8] p-1.5 rounded-t-[8rem] rounded-b-2xl border-2 border-[#9E7B4F]/65 bg-[#FBF8F3] shadow-md overflow-hidden">
                        <img src="{{ $undangan->urlFotoWanita() }}" alt="{{ $undangan->nama_lengkap_wanita }}"
                            loading="lazy" decoding="async"
                            class="w-full h-full rounded-t-[7.5rem] rounded-b-xl object-cover object-top group-hover:scale-105 transition duration-700">
                    </div>
                @else
                    <div data-gsap="mekar"
                        class="mx-auto w-24 h-28 rounded-t-full rounded-b-2xl bg-[#EFE7DA] border-2 border-[#9E7B4F] flex items-center justify-center font-serif text-3xl font-bold text-[#58432B] shadow-inner">
                        {{ $undangan->inisialWanita() }}
                    </div>
                @endif

                <div data-gsap="turun" class="pt-1">
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-[#EFE7DA]/85 border border-[#9E7B4F]/45 px-3.5 py-0.5 text-[9.5px] font-bold uppercase tracking-[0.26em] text-[#7B603F]">
                        Mempelai Wanita
                    </span>
                </div>

                <h3 data-gsap="kanan" data-gsap-delay="0.06"
                    class="font-kaligrafi text-[2.85rem] sm:text-5xl text-[#3B2E25] leading-tight">
                    {{ $undangan->nama_panggilan_wanita }}
                </h3>
                <p data-gsap="teks" data-gsap-delay="0.09" class="font-serif text-base font-bold text-[#3B2E25]">
                    {{ $undangan->nama_lengkap_wanita }}
                </p>

                @if ($undangan->nama_ayah_wanita || $undangan->nama_ibu_wanita)
                    <div class="pt-1 space-y-1">
                        <div data-gsap="garis" class="flex items-center justify-center gap-2.5 px-10"
                            aria-hidden="true">
                            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#9E7B4F]/55"></span>
                            <span class="w-1 h-1 rounded-full bg-[#9E7B4F]"></span>
                            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#9E7B4F]/55"></span>
                        </div>
                        <p data-gsap="teks"
                            class="text-[9.5px] font-bold uppercase tracking-[0.24em] text-[#9E7B4F] pt-0.5">
                            {{ $undangan->teksKustom('label_wanita', 'Putri Kedua dari') }}</p>
                        <p data-gsap="teks" data-gsap-delay="0.06"
                            class="text-xs sm:text-[13px] text-[#3B2E25]/78 leading-relaxed max-w-xs mx-auto">
                            {{ $undangan->nama_ayah_wanita }} &amp; {{ $undangan->nama_ibu_wanita }}
                        </p>
                    </div>
                @endif

                @if ($instagramWanita !== '')
                    <div data-gsap="mekar" data-gsap-delay="0.12" class="pt-1.5">
                        <a href="https://instagram.com/{{ $instagramWanita }}" target="_blank" rel="noopener"
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#9E7B4F]/55 bg-[#FBF8F3] px-4 py-1.5 text-[11px] font-semibold text-[#58432B] hover:bg-[#9E7B4F] hover:text-white transition active:scale-95">
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                            </svg>
                            <span>{{ $instagramWanita }}</span>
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
                class="relative bg-gradient-to-b from-[#7B603F] via-[#684F33] to-[#58432B] shadow-[0_-2px_0_0_#7B603F] text-[#FAF6EE] px-5 py-13 text-center overflow-hidden">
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
        class="royal-kartu-tumpuk relative bg-[#FBF8F3] px-4 py-14 overflow-hidden">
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

            <div class="space-y-5">
                @foreach ($undangan->daftarAcara as $acara)
                    @php
                        $nomorProsesi = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                    @endphp
                    <article class="rounded-3xl bg-white border border-[#9E7B4F]/55 p-2 shadow-xl kartu-3d">
                        <div
                            class="rounded-[1.25rem] border border-dashed border-[#9E7B4F]/45 overflow-hidden text-center">
                            <div
                                class="bg-gradient-to-b from-[#6E5436] to-[#58432B] px-5 py-5 text-[#FAF6EE] border-b border-[#E5C99B]/55 space-y-1">
                                <p data-gsap="turun"
                                    class="text-[9.5px] font-bold uppercase tracking-[0.3em] text-[#E5C99B]">
                                    Prosesi {{ $nomorProsesi }} &bull;
                                    {{ $acara->tanggal_acara->locale('id')->translatedFormat('l') }}
                                </p>
                                <h3 data-gsap="mekar" data-gsap-delay="0.05"
                                    class="font-serif text-2xl font-bold text-white leading-snug">
                                    {{ $acara->nama_acara }}
                                </h3>
                            </div>

                            <div class="px-5 py-6 space-y-4">
                                <div data-gsap="naik" data-gsap-delay="0.08"
                                    class="border-y-2 border-double border-[#9E7B4F]/40 py-3 space-y-0.5">
                                    <p class="font-serif text-xl font-bold text-[#58432B]">
                                        {{ $acara->tanggal_acara->locale('id')->translatedFormat('d F Y') }}
                                    </p>
                                    <p class="text-xs font-semibold text-[#9E7B4F]">
                                        Pukul {{ \Illuminate\Support\Str::substr($acara->waktu_mulai, 0, 5) }}
                                        @if ($acara->waktu_selesai)
                                            &ndash; {{ \Illuminate\Support\Str::substr($acara->waktu_selesai, 0, 5) }}
                                        @else
                                            &ndash; Selesai
                                        @endif
                                        {{ $acara->zona_waktu }}
                                    </p>
                                </div>

                                <div class="space-y-1">
                                    <p data-gsap="kiri" data-gsap-delay="0.11"
                                        class="font-serif text-base font-bold text-[#3B2E25] leading-snug">
                                        {{ $acara->nama_tempat }}
                                    </p>
                                    <p data-gsap="teks" data-gsap-delay="0.13"
                                        class="text-xs text-[#3B2E25]/75 leading-relaxed max-w-xs mx-auto">
                                        {{ $acara->alamat_lengkap }}
                                    </p>
                                </div>

                                @if ($acara->link_maps)
                                    <div data-gsap="mekar" data-gsap-delay="0.15" class="pt-1">
                                        <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                            class="royal-tombol inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-wider transition active:scale-95">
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
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif

@if ($adaDressCode || (!empty($live['aktif']) && !empty($live['link'])))
    <section data-kartu-tumpuk class="royal-kartu-tumpuk relative bg-[#EFE7DA] px-4 py-11 space-y-5 overflow-hidden">
        @if ($adaDressCode)
            <div data-section-dress-code="katedral"
                class="max-w-md mx-auto rounded-3xl bg-[#FBF8F3] border border-[#9E7B4F]/50 p-6 text-center space-y-3.5 shadow-md kartu-3d">
                <div class="space-y-1">
                    <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#9E7B4F]">
                        Panduan Kehadiran</p>
                    <h3 data-gsap="naik" class="font-serif text-2xl font-bold text-[#3B2E25]">Dress Code</h3>
                </div>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="text-xs sm:text-sm text-[#3B2E25]/82 leading-relaxed">{{ $dressCodeCatatan }}</p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="flex flex-wrap items-center justify-center gap-3.5 pt-1">
                        @foreach ($dressCodeWarna as $hex)
                            <div data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.05, 2, '.', '') }}"
                                class="flex flex-col items-center gap-1">
                                <span class="h-9 w-9 rounded-full border-2 border-[#9E7B4F] shadow-sm"
                                    style="background-color: {{ $hex }};"></span>
                                <span class="text-[9px] font-mono text-[#58432B]">{{ $hex }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div
                class="max-w-md mx-auto rounded-3xl bg-white border border-[#9E7B4F]/50 p-6 text-center space-y-3 shadow-md kartu-3d">
                <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#9E7B4F]">Siaran
                    Langsung</p>
                <h3 data-gsap="naik" data-gsap-delay="0.05" class="font-serif text-2xl font-bold text-[#3B2E25]">Live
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
        class="royal-kartu-tumpuk relative bg-[#FBF8F3] px-4 py-13 overflow-hidden">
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
                    <p class="scroll-scrub-kiri text-[10px] font-bold uppercase tracking-[0.36em] text-[#9E7B4F]">Kisah
                        Perjalanan Kami</p>
                </div>
                <div data-gsap="kanan" data-gsap-delay="0.06">
                    <h2 class="scroll-scrub-kanan font-serif text-3xl font-bold text-[#3B2E25]">
                        {{ $undangan->teksKustom('judul_cerita', 'Cerita Cinta') }}</h2>
                </div>
                <p data-gsap="teks" data-gsap-delay="0.09"
                    class="text-xs text-[#6E5947]/80 max-w-[285px] mx-auto leading-relaxed">
                    Setiap bab kisah terukir lembut menuju janji suci di pelaminan.
                </p>
            </div>

            <div data-pilar-mihrab class="relative pt-1 pb-2">
                <div data-pilar-rel aria-hidden="true"
                    class="pointer-events-none absolute top-3 bottom-12 left-1/2 -translate-x-1/2 w-5 z-0 flex justify-center">
                    <span
                        class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[1.5px] bg-[#9E7B4F]/22 rounded-full"></span>
                    <span data-pilar-isi
                        class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[2.5px] origin-top rounded-full bg-gradient-to-b from-[#DFC7A5] via-[#9E7B4F] to-[#6D4E2B] shadow-[0_0_12px_rgba(158,123,79,0.55)]"
                        style="transform: scaleY(0);"></span>
                    <div data-pilar-cahaya
                        class="absolute left-1/2 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300"
                        style="top: 0%;">
                        <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#C6A77D]/65"></span>
                        <span
                            class="relative h-2.5 w-2.5 rounded-full bg-[#FFFDF9] border-2 border-[#9E7B4F] shadow-[0_0_12px_rgba(158,123,79,0.85)]"></span>
                    </div>
                </div>

                <div class="relative z-10 flex justify-center mb-11">
                    <span aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#9E7B4F] border-2 border-[#EFE4D4] shadow-[0_0_0_5px_rgba(158,123,79,0.16)]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#FDFBF7]"></span>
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
                                class="pilar-ivory-segel absolute -top-4 left-1/2 -translate-x-1/2 z-20 flex h-9 w-9 items-center justify-center rounded-full bg-[#FAF6EE] border-2 border-[#9E7B4F]/70 font-serif text-xs font-bold text-[#7B603F] ring-4 ring-[#FBF8F3] shadow-sm">
                                <span
                                    class="pointer-events-none absolute inset-[3px] rounded-full border border-dashed border-current opacity-45"></span>
                                <span class="relative">{{ $labelRomawi }}</span>
                            </div>

                            <article data-pilar-kartu data-gsap="naik"
                                class="pilar-ivory-kartu relative rounded-t-[8.5rem] rounded-b-[1.6rem] bg-white border border-[#C6A77D]/55 shadow-[0_18px_40px_-20px_rgba(59,46,37,0.2)] overflow-hidden kartu-3d">
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute inset-2 rounded-t-[7.9rem] rounded-b-[1.2rem] border border-[#9E7B4F]/22 z-10"></span>

                                @if ($urlFotoBab)
                                    <div class="relative p-3 pb-0">
                                        <div
                                            class="relative overflow-hidden rounded-t-[7.75rem] rounded-b-xl aspect-[16/11] bg-[#EFE7DA] border border-[#C6A77D]/40">
                                            <img src="{{ $urlFotoBab }}"
                                                alt="{{ $cerita['judul'] ?? 'Cerita Cinta' }}" loading="lazy"
                                                decoding="async"
                                                class="pilar-potret-img w-full h-full object-cover object-center">
                                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                                style="background: linear-gradient(180deg, rgba(59,46,37,0.06) 0%, transparent 52%, rgba(59,46,37,0.36) 100%);">
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div
                                        class="relative mx-3 mt-3 rounded-t-[7.75rem] rounded-b-xl bg-gradient-to-b from-[#F5EFE5] via-[#FAF6EE] to-white border border-[#C6A77D]/35 pt-8 pb-4 text-center">
                                        <span
                                            class="font-serif text-2xl font-bold text-[#9E7B4F]/55 tracking-widest">{{ $labelRomawi }}</span>
                                    </div>
                                @endif

                                <div class="relative z-10 px-6 pt-4 pb-6 text-center space-y-2.5">
                                    @if (!empty($cerita['tanggal']))
                                        <div class="flex justify-center">
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full bg-[#F5EFE5] border border-[#C6A77D]/55 px-3 py-0.5 text-[10px] font-semibold tracking-wider text-[#7B603F]">
                                                <span aria-hidden="true"
                                                    class="h-1 w-1 rounded-full bg-[#9E7B4F]"></span>
                                                <span>{{ $cerita['tanggal'] }}</span>
                                            </span>
                                        </div>
                                    @endif

                                    <h3
                                        class="font-serif text-xl sm:text-[1.32rem] font-bold text-[#3B2E25] leading-snug">
                                        {{ $cerita['judul'] ?? '' }}
                                    </h3>

                                    <div class="flex items-center justify-center gap-2 px-10" aria-hidden="true">
                                        <span
                                            class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C6A77D]/70"></span>
                                        <span class="h-1.5 w-1.5 rotate-45 bg-[#9E7B4F]"></span>
                                        <span
                                            class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C6A77D]/70"></span>
                                    </div>

                                    <p
                                        class="text-xs sm:text-[13.5px] text-[#3B2E25]/80 leading-[1.78] max-w-xs mx-auto">
                                        {{ $cerita['cerita'] ?? '' }}
                                    </p>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="relative z-10 mt-11 flex flex-col items-center gap-2">
                    <div data-pilar-akhir aria-hidden="true"
                        class="pilar-ivory-akhir flex h-10 w-10 items-center justify-center rounded-full bg-[#FAF6EE] border-2 border-[#9E7B4F]/75 text-[#8F6A3F] ring-4 ring-[#FBF8F3] shadow-sm">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.3em] text-[#9E7B4F]">
                        Menuju Hari Bahagia
                    </p>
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
        }" class="royal-kartu-tumpuk relative bg-[#EFE7DA] px-4 py-13 overflow-hidden">
        <div class="max-w-md mx-auto mb-6 flex items-end justify-between gap-3">
            <div class="text-left min-w-0">
                <p data-gsap="turun" class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#9E7B4F]">Momen
                    Berharga</p>
                <h2 data-gsap="naik" data-gsap-delay="0.06"
                    class="mt-1 font-serif text-3xl font-bold text-[#3B2E25]">
                    {{ $undangan->teksKustom('judul_galeri', 'Galeri Kebahagiaan') }}</h2>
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

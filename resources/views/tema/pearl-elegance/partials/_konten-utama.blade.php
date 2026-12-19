<section id="elegan-mempelai" data-kartu-tumpuk data-layout-mempelai="pearl"
    class="pearl-kartu-tumpuk relative bg-[#EBF0F7] px-4 pt-14 pb-28 overflow-hidden text-[#1E2530]">
    <div class="max-w-md mx-auto space-y-7">
        <div class="text-center space-y-2 px-2">
            <div data-gsap="turun"
                class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#1E2530] border border-[#C7D0DC] shadow-md">
                <img src="{{ $asetPearl['crest'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="w-9 h-9 object-contain opacity-95 animasi-ayun-3d">
            </div>
            <p data-gsap="mekar" class="text-[10px] font-bold uppercase tracking-[0.38em] text-[#556173]">Calon
                Mempelai</p>
            <h2 data-gsap="naik"
                class="pearl-font-judul text-3xl sm:text-[2.15rem] font-normal tracking-wide text-[#161B24]">
                {{ $undangan->teksKustom('judul_mempelai', 'Mempelai Berbahagia') }}</h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs sm:text-[13px] text-[#3F4A5C]/85 max-w-xs mx-auto leading-relaxed">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan pernikahan putra-putri kami:') }}
            </p>
        </div>

        <article
            class="group relative rounded-[2rem] bg-gradient-to-b from-[#FFFFFF] via-[#FAFBFD] to-[#F1F5FA] border border-[#C2CDD9] px-6 pt-7 pb-8 text-center text-[#1E2530] shadow-[0_26px_52px_-20px_rgba(30,37,48,0.22)] overflow-hidden kartu-3d efek-shimmer-kartu">
            <span aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-[#DCE3ED] via-[#2D3646] to-[#DCE3ED]"></span>
            <span aria-hidden="true"
                class="pointer-events-none absolute inset-3 rounded-[1.5rem] border border-[#DCE3ED]"></span>

            <div class="relative z-10 space-y-4">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="pearl-orb h-2 w-2 rounded-full"></span>
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full border border-[#B8C4D4] bg-[#F4F7FB] px-4 py-0.5 text-[9px] font-bold uppercase tracking-[0.28em] text-[#2D3646]">
                        Mempelai Pria
                    </span>
                    <span aria-hidden="true" class="pearl-orb h-2 w-2 rounded-full"></span>
                </div>

                @if (!$tanpaFoto && $undangan->urlFotoPria())
                    <div data-gsap="potret" class="relative mx-auto w-56 sm:w-60 pt-1 pb-2">
                        <div
                            class="relative aspect-[3/3.8] w-full rounded-t-[10rem] rounded-b-[1.5rem] bg-gradient-to-b from-[#C7D0DC] via-[#FFFFFF] to-[#9AA8BC] p-[3px] shadow-[0_18px_36px_-14px_rgba(30,37,48,0.32)]">
                            <div
                                class="relative w-full h-full overflow-hidden rounded-t-[9.8rem] rounded-b-[1.35rem] bg-white p-[4px]">
                                <div class="relative w-full h-full overflow-hidden rounded-t-[9.5rem] rounded-b-[1.1rem] bg-[#EEF2F7]">
                                    <img src="{{ $undangan->urlFotoPria() }}" alt="{{ $undangan->nama_lengkap_pria }}"
                                        loading="lazy" decoding="async"
                                        class="w-full h-full object-cover object-top scale-[1.01] group-hover:scale-[1.06] transition duration-700">
                                </div>
                            </div>
                        </div>
                        <div aria-hidden="true" class="relative z-20 -mt-3.5 flex items-center justify-center gap-1.5">
                            <span class="pearl-orb h-2.5 w-2.5 rounded-full"></span>
                            <span
                                class="pearl-orb flex h-7 w-7 items-center justify-center rounded-full border border-[#8D99AB]/60 pearl-font-judul text-[10px] font-bold text-[#1E2530]">
                                {{ $undangan->inisialPria() }}
                            </span>
                            <span class="pearl-orb h-2.5 w-2.5 rounded-full"></span>
                        </div>
                    </div>
                @else
                    <div data-gsap="mekar"
                        class="relative mx-auto w-28 h-36 rounded-t-[5rem] rounded-b-2xl bg-[#EEF2F7] border-2 border-[#B8C4D4] flex items-center justify-center shadow-inner">
                        <span class="pearl-font-judul text-4xl font-normal text-[#1E2530]">
                            {{ $undangan->inisialPria() }}
                        </span>
                    </div>
                @endif

                <div class="space-y-0.5">
                    <h3 data-gsap="kiri" data-gsap-delay="0.06"
                        class="font-kaligrafi text-[3.1rem] sm:text-[3.35rem] text-[#161B24] leading-[1.08]">
                        {{ $undangan->nama_panggilan_pria }}
                    </h3>
                    <p data-gsap="teks" data-gsap-delay="0.09"
                        class="pearl-font-judul text-base sm:text-[17px] font-normal text-[#2D3646] tracking-wide">
                        {{ $undangan->nama_lengkap_pria }}
                    </p>
                </div>

                @if ($undangan->nama_ayah_pria || $undangan->nama_ibu_pria)
                    <div data-gsap="naik" data-gsap-delay="0.08"
                        class="rounded-2xl bg-[#F4F7FB] border border-[#D4DDE8] px-4 py-3 space-y-1">
                        <p class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#556173]">
                            {{ $undangan->teksKustom('label_pria', 'Putra Pertama dari') }}
                        </p>
                        <div class="flex items-center justify-center gap-2 px-10" aria-hidden="true">
                            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#9AA8BC]"></span>
                            <span class="pearl-orb h-2 w-2 rounded-full"></span>
                            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#9AA8BC]"></span>
                        </div>
                        <p class="text-xs sm:text-[13px] text-[#2D3646] leading-relaxed">
                            {{ $undangan->nama_ayah_pria }} &amp; {{ $undangan->nama_ibu_pria }}
                        </p>
                    </div>
                @endif

                @if ($instagramPria !== '')
                    <div data-gsap="mekar" data-gsap-delay="0.12" class="pt-1">
                        <a href="https://instagram.com/{{ $instagramPria }}" target="_blank" rel="noopener"
                            class="pearl-tombol-slate inline-flex items-center gap-2 rounded-full px-5 py-2 text-[11px] font-bold tracking-wide transition active:scale-95">
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
            <span data-gsap="garis" class="h-px flex-1 bg-gradient-to-r from-transparent to-[#8D99AB]"></span>
            <div data-gsap="mekar" data-gsap-delay="0.06">
                <span
                    class="pearl-orb w-11 h-11 rounded-full text-[#1E2530] border border-[#9AA8BC] flex items-center justify-center font-kaligrafi text-2xl animasi-segel">&amp;</span>
            </div>
            <span data-gsap="garis" class="h-px flex-1 bg-gradient-to-l from-transparent to-[#8D99AB]"></span>
        </div>

        <article
            class="group relative rounded-[2rem] bg-gradient-to-b from-[#FFFFFF] via-[#FAFBFD] to-[#F1F5FA] border border-[#C2CDD9] px-6 pt-7 pb-8 text-center text-[#1E2530] shadow-[0_26px_52px_-20px_rgba(30,37,48,0.22)] overflow-hidden kartu-3d efek-shimmer-kartu">
            <span aria-hidden="true"
                class="pointer-events-none absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-[#DCE3ED] via-[#2D3646] to-[#DCE3ED]"></span>
            <span aria-hidden="true"
                class="pointer-events-none absolute inset-3 rounded-[1.5rem] border border-[#DCE3ED]"></span>

            <div class="relative z-10 space-y-4">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="pearl-orb h-2 w-2 rounded-full"></span>
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full border border-[#B8C4D4] bg-[#F4F7FB] px-4 py-0.5 text-[9px] font-bold uppercase tracking-[0.28em] text-[#2D3646]">
                        Mempelai Wanita
                    </span>
                    <span aria-hidden="true" class="pearl-orb h-2 w-2 rounded-full"></span>
                </div>

                @if (!$tanpaFoto && $undangan->urlFotoWanita())
                    <div data-gsap="potret" class="relative mx-auto w-56 sm:w-60 pt-1 pb-2">
                        <div
                            class="relative aspect-[3/3.8] w-full rounded-t-[10rem] rounded-b-[1.5rem] bg-gradient-to-b from-[#C7D0DC] via-[#FFFFFF] to-[#9AA8BC] p-[3px] shadow-[0_18px_36px_-14px_rgba(30,37,48,0.32)]">
                            <div
                                class="relative w-full h-full overflow-hidden rounded-t-[9.8rem] rounded-b-[1.35rem] bg-white p-[4px]">
                                <div class="relative w-full h-full overflow-hidden rounded-t-[9.5rem] rounded-b-[1.1rem] bg-[#EEF2F7]">
                                    <img src="{{ $undangan->urlFotoWanita() }}" alt="{{ $undangan->nama_lengkap_wanita }}"
                                        loading="lazy" decoding="async"
                                        class="w-full h-full object-cover object-top scale-[1.01] group-hover:scale-[1.06] transition duration-700">
                                </div>
                            </div>
                        </div>
                        <div aria-hidden="true" class="relative z-20 -mt-3.5 flex items-center justify-center gap-1.5">
                            <span class="pearl-orb h-2.5 w-2.5 rounded-full"></span>
                            <span
                                class="pearl-orb flex h-7 w-7 items-center justify-center rounded-full border border-[#8D99AB]/60 pearl-font-judul text-[10px] font-bold text-[#1E2530]">
                                {{ $undangan->inisialWanita() }}
                            </span>
                            <span class="pearl-orb h-2.5 w-2.5 rounded-full"></span>
                        </div>
                    </div>
                @else
                    <div data-gsap="mekar"
                        class="relative mx-auto w-28 h-36 rounded-t-[5rem] rounded-b-2xl bg-[#EEF2F7] border-2 border-[#B8C4D4] flex items-center justify-center shadow-inner">
                        <span class="pearl-font-judul text-4xl font-normal text-[#1E2530]">
                            {{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                @endif

                <div class="space-y-0.5">
                    <h3 data-gsap="kanan" data-gsap-delay="0.06"
                        class="font-kaligrafi text-[3.1rem] sm:text-[3.35rem] text-[#161B24] leading-[1.08]">
                        {{ $undangan->nama_panggilan_wanita }}
                    </h3>
                    <p data-gsap="teks" data-gsap-delay="0.09"
                        class="pearl-font-judul text-base sm:text-[17px] font-normal text-[#2D3646] tracking-wide">
                        {{ $undangan->nama_lengkap_wanita }}
                    </p>
                </div>

                @if ($undangan->nama_ayah_wanita || $undangan->nama_ibu_wanita)
                    <div data-gsap="naik" data-gsap-delay="0.08"
                        class="rounded-2xl bg-[#F4F7FB] border border-[#D4DDE8] px-4 py-3 space-y-1">
                        <p class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#556173]">
                            {{ $undangan->teksKustom('label_wanita', 'Putri Kedua dari') }}
                        </p>
                        <div class="flex items-center justify-center gap-2 px-10" aria-hidden="true">
                            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#9AA8BC]"></span>
                            <span class="pearl-orb h-2 w-2 rounded-full"></span>
                            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#9AA8BC]"></span>
                        </div>
                        <p class="text-xs sm:text-[13px] text-[#2D3646] leading-relaxed">
                            {{ $undangan->nama_ayah_wanita }} &amp; {{ $undangan->nama_ibu_wanita }}
                        </p>
                    </div>
                @endif

                @if ($instagramWanita !== '')
                    <div data-gsap="mekar" data-gsap-delay="0.12" class="pt-1">
                        <a href="https://instagram.com/{{ $instagramWanita }}" target="_blank" rel="noopener"
                            class="pearl-tombol-slate inline-flex items-center gap-2 rounded-full px-5 py-2 text-[11px] font-bold tracking-wide transition active:scale-95">
                            <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
    <div id="elegan-tanggal" data-kartu-tumpuk class="pearl-kartu-tumpuk bg-[#1E2530] overflow-hidden">
        @if ($fotoGaleriSlideshow->isNotEmpty())
            <div data-slideshow-pearl data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
                class="relative h-68 sm:h-76 w-full overflow-hidden bg-[#141922]">
                @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
                    <img src="{{ $urlSlide }}"
                        alt="Momen Bahagia {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                        decoding="async"
                        class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-top"
                        :class="kelasSlide({{ $idxSlide }})">
                @endforeach
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
                    style="background: linear-gradient(180deg, rgba(30,37,48,0.62) 0%, rgba(30,37,48,0.12) 38%, rgba(30,37,48,0.48) 70%, #1E2530 100%);">
                </div>
            </div>
        @endif

        @if ($undangan->fiturAktif('hitung_mundur') && $isoTarget)
            <section data-layout-countdown="pearl" x-data="{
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
                class="relative bg-gradient-to-b from-[#1E2530] via-[#19202A] to-[#131820] shadow-[0_-2px_0_0_#1E2530] px-5 pt-13 pb-28 text-center text-[#F7F9FC] border-b border-[#C7D0DC]/28 overflow-hidden">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                    style="background: radial-gradient(ellipse 72% 52% at 50% 42%, rgba(220,227,237,0.12) 0%, transparent 72%);">
                </div>

                <div class="relative z-10 max-w-md mx-auto space-y-5">
                    <div class="space-y-1.5">
                        <img src="{{ $asetPearl['crest'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" data-gsap="turun" class="w-11 h-11 mx-auto object-contain opacity-95">
                        <p data-gsap="turun"
                            class="text-[10px] font-semibold uppercase tracking-[0.38em] text-[#C7D0DC]">
                            Menuju Hari Bahagia</p>
                        <h2 data-gsap="naik" data-gsap-delay="0.06"
                            class="pearl-font-judul text-3xl sm:text-4xl font-normal tracking-wide text-white">
                            {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}</h2>
                        <p data-gsap="teks" data-gsap-delay="0.08"
                            class="text-[11px] font-medium uppercase tracking-[0.22em] text-[#DCE3ED]/85">
                            {{ $tanggalLengkap }}
                        </p>
                    </div>

                    <div class="grid grid-cols-4 gap-2.5 pt-1 panggung-3d">
                        @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                            <div data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                class="relative rounded-xl bg-white/8 border border-[#C7D0DC]/42 py-4 px-1 shadow-xl overflow-hidden backdrop-blur-xs">
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute inset-x-3 top-0 h-px bg-gradient-to-r from-transparent via-white/80 to-transparent"></span>
                                <div class="pearl-font-judul text-2xl sm:text-3xl font-normal text-white leading-none tabular-nums"
                                    x-text="{{ $var }}"
                                    x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                                    00</div>
                                <div class="mt-2 text-[9px] uppercase tracking-[0.22em] font-semibold text-[#C7D0DC]">
                                    {{ $label }}</div>
                            </div>
                        @endforeach
                    </div>

                    <p data-gsap="teks" class="text-xs text-[#DCE3ED]/82 max-w-xs mx-auto leading-relaxed">
                        {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.') }}
                    </p>

                    @if ($googleCalUrl)
                        <div data-gsap="mekar" data-gsap-delay="0.10" class="pt-1">
                            <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                                class="pearl-tombol-perak inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs font-bold uppercase tracking-[0.18em] transition active:scale-95">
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
    <section id="elegan-acara" data-kartu-tumpuk data-layout-acara="pearl"
        class="pearl-kartu-tumpuk relative bg-[#F7F9FC] px-4 pt-14 pb-28 overflow-hidden text-[#1E2530]">
        <div class="max-w-md mx-auto space-y-6">
            <div class="text-center space-y-1.5">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#8D99AB]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#556173]">Waktu &amp; Tempat</p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#8D99AB]"></span>
                </div>
                <h2 data-gsap="naik" data-gsap-delay="0.06"
                    class="pearl-font-judul text-3xl sm:text-[2.15rem] font-normal text-[#161B24]">
                    {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}</h2>
                <p data-gsap="teks" data-gsap-delay="0.08"
                    class="text-xs text-[#3F4A5C]/82 max-w-xs mx-auto leading-relaxed">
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
                        class="relative rounded-[1.75rem] bg-white border border-[#C2CDD9] shadow-[0_24px_48px_-20px_rgba(30,37,48,0.18)] overflow-hidden kartu-3d">
                        <div class="relative px-5 pt-6 pb-5 text-center border-b border-[#DCE3ED] bg-gradient-to-b from-[#F4F7FB] to-[#FFFFFF]">
                            <div data-gsap="turun" class="flex items-center justify-center gap-2.5 mb-2.5">
                                <span aria-hidden="true" class="h-px w-7 bg-[#B8C4D4]"></span>
                                <span
                                    class="pearl-orb inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#9AA8BC] pearl-font-judul text-[11px] font-bold text-[#1E2530]">
                                    {{ $nomorProsesi }}
                                </span>
                                <span aria-hidden="true" class="h-px w-7 bg-[#B8C4D4]"></span>
                            </div>
                            <p class="text-[9.5px] font-bold uppercase tracking-[0.3em] text-[#556173]">
                                Acara {{ $nomorProsesi }} &bull; {{ $hariProsesi }}
                            </p>
                            <h3 data-gsap="mekar" data-gsap-delay="0.05"
                                class="mt-1 pearl-font-judul text-[1.5rem] sm:text-2xl font-normal text-[#161B24] leading-tight">
                                {{ $acara->nama_acara }}
                            </h3>
                        </div>

                        <div class="px-5 pt-5 pb-6 text-center space-y-4">
                            <div data-gsap="naik" data-gsap-delay="0.08"
                                class="rounded-2xl bg-[#1E2530] text-[#F7F9FC] border border-[#3F4A5C] px-4 py-3.5 shadow-md">
                                <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-2.5">
                                    <div class="flex items-center justify-center gap-2 text-left min-w-0">
                                        <span
                                            class="pearl-font-judul text-[2.25rem] font-normal leading-none text-white tabular-nums shrink-0">
                                            {{ $acara->tanggal_acara->format('d') }}
                                        </span>
                                        <div class="leading-tight min-w-0">
                                            <p
                                                class="text-[10.5px] font-bold uppercase tracking-[0.12em] text-white truncate">
                                                {{ $bulanProsesi }}
                                            </p>
                                            <p class="text-[11px] font-semibold tracking-[0.14em] text-[#C7D0DC]">
                                                {{ $acara->tanggal_acara->format('Y') }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex flex-col items-center gap-1 py-0.5" aria-hidden="true">
                                        <span class="h-3.5 w-px bg-gradient-to-b from-transparent to-[#8D99AB]"></span>
                                        <span class="pearl-orb h-2 w-2 rounded-full"></span>
                                        <span class="h-3.5 w-px bg-gradient-to-t from-transparent to-[#8D99AB]"></span>
                                    </div>

                                    <div class="text-center leading-tight space-y-0.5 min-w-0">
                                        <p
                                            class="inline-flex items-center justify-center gap-1 text-[9px] font-bold uppercase tracking-[0.22em] text-[#C7D0DC]">
                                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="12" cy="12" r="9" />
                                                <path d="M12 7v5l3 2" />
                                            </svg>
                                            <span>Pukul</span>
                                        </p>
                                        <p class="text-[11.5px] sm:text-xs font-bold text-white whitespace-nowrap">
                                            {{ \Illuminate\Support\Str::substr($acara->waktu_mulai, 0, 5) }} &ndash;
                                            {{ $waktuSelesaiTeks }}
                                            <span class="font-semibold text-[#C7D0DC]">{{ $acara->zona_waktu }}</span>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-1.5 px-1">
                                <div data-gsap="turun" class="flex justify-center">
                                    <span
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#EEF2F7] border border-[#C2CDD9] text-[#1E2530]">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"
                                            aria-hidden="true">
                                            <path
                                                d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                        </svg>
                                    </span>
                                </div>
                                <p data-gsap="kiri" data-gsap-delay="0.11"
                                    class="pearl-font-judul text-base sm:text-[17px] font-normal text-[#161B24] leading-snug">
                                    {{ $acara->nama_tempat }}
                                </p>
                                <p data-gsap="teks" data-gsap-delay="0.13"
                                    class="text-xs text-[#3F4A5C]/82 leading-relaxed max-w-xs mx-auto">
                                    {{ $acara->alamat_lengkap }}
                                </p>
                            </div>

                            @if ($acara->link_maps)
                                <div data-gsap="mekar" data-gsap-delay="0.15" class="pt-1">
                                    <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                        class="pearl-tombol-slate inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-[11px] font-bold uppercase tracking-[0.16em] transition active:scale-95">
                                        <svg class="w-3.5 h-3.5 shrink-0 text-[#DCE3ED]" viewBox="0 0 24 24"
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
        class="pearl-kartu-tumpuk relative bg-[#1E2530] px-4 pt-12 pb-28 space-y-5 overflow-hidden text-[#F7F9FC]">
        @if ($adaDressCode)
            <div data-section-dress-code="pearl"
                class="max-w-md mx-auto rounded-2xl bg-gradient-to-b from-[#2A3343] to-[#19202A] border border-[#C7D0DC]/38 p-6 text-center space-y-3.5 shadow-xl kartu-3d">
                <h3 data-gsap="naik" class="pearl-font-judul text-2xl sm:text-3xl font-normal text-white">Dress
                    Code</h3>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="text-xs sm:text-sm text-[#DCE3ED]/86 leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}</p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="flex flex-wrap items-center justify-center gap-3.5 pt-1">
                        @foreach ($dressCodeWarna as $hex)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.05, 2, '.', '') }}"
                                title="{{ $hex }}"
                                class="h-11 w-11 rounded-full ring-2 ring-white/80 border border-[#C7D0DC]/65 shadow-md"
                                style="background-color: {{ $hex }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div
                class="max-w-md mx-auto rounded-2xl bg-gradient-to-b from-[#2A3343] to-[#19202A] border border-[#C7D0DC]/38 p-6 text-center space-y-3 shadow-xl kartu-3d efek-shimmer-kartu">
                <h3 data-gsap="naik" data-gsap-delay="0.05"
                    class="pearl-font-judul text-2xl sm:text-3xl font-normal text-white">Live Streaming</h3>
                <p data-gsap="teks" data-gsap-delay="0.09"
                    class="text-xs sm:text-sm text-[#DCE3ED]/86 leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.12" class="pt-1">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="pearl-tombol-perak inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-[0.18em] transition active:scale-95">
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
    <section data-kartu-tumpuk data-layout-cerita="pearl"
        class="pearl-kartu-tumpuk relative bg-[#EBF0F7] px-4 pt-13 pb-28 overflow-hidden text-[#1E2530]">
        <div class="relative z-10 max-w-md mx-auto">
            <div data-scroll-scrub class="text-center mb-8 py-1 space-y-2">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5" aria-hidden="true">
                    <span class="h-px w-8 bg-gradient-to-r from-transparent to-[#8D99AB]"></span>
                    <span class="pearl-orb inline-flex h-5 w-5 rounded-full border border-[#9AA8BC]"></span>
                    <span class="h-px w-8 bg-gradient-to-l from-transparent to-[#8D99AB]"></span>
                </div>
                <div data-gsap="kiri">
                    <div class="scroll-scrub-kiri flex items-center justify-center gap-2.5">
                        <span aria-hidden="true"
                            class="h-px w-8 bg-gradient-to-r from-transparent to-[#8D99AB]"></span>
                        <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#556173]">Kisah Kami</p>
                        <span aria-hidden="true"
                            class="h-px w-8 bg-gradient-to-l from-transparent to-[#8D99AB]"></span>
                    </div>
                </div>
                <div data-gsap="kanan" data-gsap-delay="0.06">
                    <h2
                        class="scroll-scrub-kanan pearl-font-judul text-3xl sm:text-4xl font-normal tracking-wide text-[#161B24]">
                        {{ $undangan->teksKustom('judul_cerita', 'Cerita Cinta') }}</h2>
                </div>
                <p data-gsap="teks" data-gsap-delay="0.09"
                    class="text-xs text-[#3F4A5C]/82 max-w-xs mx-auto leading-relaxed">
                    Lembaran perjalanan singkat yang merangkai pertemuan kami hingga melangkah ke pelaminan.
                </p>
            </div>

            <div data-pilar-mihrab class="relative pt-1 pb-2">
                <div data-pilar-rel aria-hidden="true"
                    class="pointer-events-none absolute top-9 bottom-16 left-1/2 -translate-x-1/2 w-6 z-0 flex justify-center">
                    <span
                        class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[7px] border-x border-[#9AA8BC]/40"></span>
                    <span
                        class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[1.5px] bg-[#9AA8BC]/45 rounded-full"></span>
                    <span data-pilar-isi
                        class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[2.5px] origin-top rounded-full bg-gradient-to-b from-[#1E2530] via-[#475569] to-[#8D99AB] shadow-[0_0_10px_rgba(30,37,48,0.35)]"
                        style="transform: scaleY(0);"></span>
                    <div data-pilar-cahaya
                        class="absolute left-1/2 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300"
                        style="top: 0%;">
                        <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#8D99AB]/60"></span>
                        <span
                            class="pearl-orb relative h-3 w-3 rounded-full border-2 border-[#1E2530]"></span>
                    </div>
                </div>

                <div class="relative z-10 flex flex-col items-center gap-3 mb-12">
                    <p
                        class="inline-flex items-center gap-2 rounded-full bg-white border border-[#B8C4D4] px-4 py-1 text-[9px] font-bold uppercase tracking-[0.28em] text-[#2D3646] shadow-xs">
                        <span aria-hidden="true" class="pearl-orb h-2 w-2 rounded-full"></span>
                        <span>Awal Kisah Kami</span>
                        <span aria-hidden="true" class="pearl-orb h-2 w-2 rounded-full"></span>
                    </p>
                    <span aria-hidden="true"
                        class="pearl-orb inline-flex h-4 w-4 items-center justify-center rounded-full border-2 border-[#1E2530]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#1E2530]"></span>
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
                                class="pilar-pearl-segel pearl-orb absolute -top-5 left-1/2 -translate-x-1/2 z-20 flex h-10 w-10 items-center justify-center rounded-full border-2 border-[#8D99AB] pearl-font-judul text-xs font-bold text-[#1E2530] ring-4 ring-[#EBF0F7]">
                                <span class="relative">{{ $labelRomawi }}</span>
                            </div>

                            <article data-pilar-kartu data-gsap="naik"
                                class="pilar-pearl-kartu group relative rounded-[1.6rem] bg-white border border-[#C2CDD9] shadow-[0_22px_44px_-18px_rgba(30,37,48,0.18)] overflow-hidden kartu-3d">
                                <div
                                    class="relative flex items-center justify-between gap-2 bg-[#F4F7FB] px-5 pt-6 pb-3 border-b border-[#DCE3ED]">
                                    <span
                                        class="inline-flex items-center gap-1.5 text-[9.5px] font-bold uppercase tracking-[0.26em] text-[#556173]">
                                        <span aria-hidden="true" class="pearl-orb h-2 w-2 rounded-full"></span>
                                        <span>Bab {{ $labelRomawi }}</span>
                                    </span>
                                    @if (!empty($cerita['tanggal']))
                                        <span
                                            class="rounded-full border border-[#B8C4D4] bg-white px-3 py-0.5 text-[9.5px] font-semibold tracking-wider text-[#2D3646]">
                                            {{ $cerita['tanggal'] }}
                                        </span>
                                    @endif
                                </div>

                                @if ($urlFotoBab)
                                    <div class="relative z-10 p-3 pb-0">
                                        <button type="button"
                                            @click="bukaGaleri(@js($urlFotoBab), @js($cerita['judul'] ?? 'Cerita Cinta'))"
                                            class="relative block w-full overflow-hidden rounded-xl aspect-[16/10] bg-[#EEF2F7] border border-[#D4DDE8] shadow-xs cursor-pointer">
                                            <img src="{{ $urlFotoBab }}"
                                                alt="{{ $cerita['judul'] ?? 'Cerita Cinta' }}" loading="lazy"
                                                decoding="async"
                                                class="pilar-potret-img w-full h-full object-cover object-center">
                                        </button>
                                    </div>
                                @endif

                                <div
                                    class="relative z-10 px-6 {{ $urlFotoBab ? 'pt-4 pb-6' : 'py-6' }} text-center space-y-2.5">
                                    <h3
                                        class="pearl-font-judul text-xl sm:text-[1.32rem] font-normal text-[#161B24] leading-snug">
                                        {{ $cerita['judul'] ?? '' }}
                                    </h3>

                                    <div class="flex items-center justify-center gap-2.5 px-10" aria-hidden="true">
                                        <span
                                            class="h-px flex-1 bg-gradient-to-r from-transparent to-[#B8C4D4]"></span>
                                        <span class="pearl-orb h-2 w-2 rounded-full"></span>
                                        <span
                                            class="h-px flex-1 bg-gradient-to-l from-transparent to-[#B8C4D4]"></span>
                                    </div>

                                    <p
                                        class="text-xs sm:text-[13.5px] text-[#3F4A5C] leading-[1.78] max-w-xs mx-auto">
                                        {{ $cerita['cerita'] ?? '' }}
                                    </p>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="relative z-10 mt-12 flex flex-col items-center gap-2.5 text-center">
                    <div data-pilar-akhir aria-hidden="true"
                        class="pilar-pearl-akhir pearl-orb flex h-11 w-11 items-center justify-center rounded-full border-2 border-[#8D99AB] text-[#1E2530] ring-4 ring-[#EBF0F7]">
                        <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                    <div class="space-y-0.5">
                        <p class="pearl-font-judul text-xs font-bold uppercase tracking-[0.28em] text-[#1E2530]">
                            Menuju Hari Bahagia
                        </p>
                        <p class="text-[11px] text-[#556173]">
                            Awal perjalanan hidup bersama
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    <section id="elegan-galeri" data-kartu-tumpuk data-layout-galeri="pearl" data-galeri-reel-elegan="pearl"
        x-data="{
            modeGrid: false,
            indeksReel: 0,
            totalFoto: {{ $undangan->daftarGaleri->count() }},
            geserReel(arah) {
                const el = this.$refs.jalurReelPearl;
                if (!el) return;
                const lebarKartu = el.firstElementChild ? el.firstElementChild.offsetWidth + 14 : 280;
                el.scrollBy({ left: arah * lebarKartu, behavior: 'smooth' });
            },
            perbaruiIndeksReel() {
                const el = this.$refs.jalurReelPearl;
                if (!el || !el.firstElementChild) return;
                const lebar = el.firstElementChild.offsetWidth + 14;
                this.indeksReel = Math.min(this.totalFoto - 1, Math.max(0, Math.round(el.scrollLeft / Math.max(1, lebar))));
            }
        }"
        class="pearl-kartu-tumpuk relative bg-[#FFFFFF] px-4 pt-13 pb-28 overflow-hidden text-[#1E2530]">
        <div class="max-w-md mx-auto mb-6 flex items-end justify-between gap-3">
            <div class="text-left min-w-0">
                <h2 data-gsap="naik"
                    class="pearl-font-judul text-3xl sm:text-[2.15rem] font-normal tracking-wide text-[#161B24]">
                    {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}</h2>
                <p data-gsap="teks" data-gsap-delay="0.05"
                    class="mt-0.5 text-[10px] font-bold uppercase tracking-[0.34em] text-[#556173]">
                    {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</p>
            </div>

            <button type="button" @click="modeGrid = !modeGrid; window.SesiTemuSinema?.refresh(100)"
                class="shrink-0 rounded-full border border-[#8D99AB] bg-[#F7F9FC] px-3.5 py-1.5 text-[10px] font-bold uppercase tracking-[0.16em] text-[#1E2530] hover:bg-[#1E2530] hover:text-white transition cursor-pointer"
                x-text="modeGrid ? 'Mode Geser' : 'Lihat Semua'">Lihat Semua</button>
        </div>

        <div x-show="!modeGrid" class="max-w-md mx-auto space-y-4">
            <div x-ref="jalurReelPearl" @scroll.passive="perbaruiIndeksReel()" data-horizontal-editorial
                class="flex items-stretch gap-3 overflow-x-auto snap-x snap-mandatory no-scrollbar pb-1 cursor-grab">
                @foreach ($undangan->daftarGaleri as $galeri)
                    <button type="button"
                        @click="bukaGaleri(@js($galeri->urlFoto()), @js($galeri->keterangan))"
                        class="group relative w-[78%] sm:w-[74%] shrink-0 snap-center aspect-[4/5] overflow-hidden rounded-xl border border-[#C2CDD9] bg-[#EEF2F7] shadow-lg cursor-pointer">
                        <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri' }}"
                            loading="lazy" decoding="async"
                            class="block w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#161B24]/82 via-transparent to-transparent">
                        </div>
                        <span
                            class="pointer-events-none absolute top-3 left-3 rounded-full bg-white/88 backdrop-blur-xs border border-[#C7D0DC] px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.22em] text-[#1E2530]">
                            {{ sprintf('%02d', $loop->iteration) }} / {{ sprintf('%02d', $loop->count) }}
                        </span>
                        @if ($galeri->keterangan)
                            <span
                                class="pointer-events-none absolute inset-x-0 bottom-0 p-3.5 text-left font-serif text-xs sm:text-sm font-medium text-white truncate">
                                {{ $galeri->keterangan }}
                            </span>
                        @endif
                    </button>
                @endforeach
            </div>

            <div class="flex items-center justify-between gap-3 pt-1">
                <button type="button" @click="geserReel(-1)" aria-label="Foto sebelumnya"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#8D99AB] bg-[#F7F9FC] text-[#1E2530] hover:bg-[#1E2530] hover:text-white transition cursor-pointer">&larr;</button>
                <div class="flex-1 h-1 rounded-full bg-[#1E2530]/15 overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-[#556173] to-[#1E2530] transition-all duration-300"
                        :style="'width: ' + (((indeksReel + 1) / Math.max(1, totalFoto)) * 100) + '%'"></div>
                </div>
                <button type="button" @click="geserReel(1)" aria-label="Foto berikutnya"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#8D99AB] bg-[#F7F9FC] text-[#1E2530] hover:bg-[#1E2530] hover:text-white transition cursor-pointer">&rarr;</button>
            </div>
        </div>

        <div x-show="modeGrid" x-cloak x-transition.opacity.duration.250ms
            class="max-w-md mx-auto grid grid-cols-2 items-stretch gap-2.5">
            @foreach ($undangan->daftarGaleri as $galeri)
                @php
                    $kelasTile = \App\Support\DataTemaUndangan::kelasGridGaleri($loop->index, $loop->count, 'artdeco');
                @endphp
                <button type="button" @click="bukaGaleri(@js($galeri->urlFoto()), @js($galeri->keterangan))"
                    class="group relative block w-full overflow-hidden rounded-xl border border-[#C2CDD9] bg-[#EEF2F7] shadow-md cursor-pointer kartu-3d {{ $kelasTile }}">
                    <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri' }}" loading="lazy"
                        decoding="async"
                        class="block w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                    @if ($galeri->keterangan)
                        <span
                            class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#161B24]/88 via-[#161B24]/35 to-transparent px-3 py-2 text-left text-[10.5px] font-medium text-white opacity-0 group-hover:opacity-100 transition duration-300">
                            {{ $galeri->keterangan }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>
    </section>
@endif

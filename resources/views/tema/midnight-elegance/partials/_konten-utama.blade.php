<section id="elegan-mempelai" data-kartu-tumpuk data-layout-mempelai="starlight"
    class="midnight-kartu-tumpuk relative bg-[#F4F7FB] px-4 pt-14 pb-28 overflow-hidden text-[#0B172E]">
    <div class="max-w-md mx-auto space-y-7">
        <div class="text-center space-y-2 px-2">
            <div data-gsap="turun"
                class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#0D1B36] border border-[#C5D4EA]/60 shadow-md">
                <img src="{{ $asetMidnight['crest'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="w-9 h-9 object-contain opacity-95 animasi-ayun-3d">
            </div>
            <p data-gsap="mekar" class="text-[10px] font-bold uppercase tracking-[0.38em] text-[#284578]">Calon
                Mempelai</p>
            <h2 data-gsap="naik"
                class="midnight-font-judul text-3xl sm:text-[2.15rem] font-bold tracking-wide text-[#0B172E]">
                {{ $undangan->teksKustom('judul_mempelai', 'Mempelai Berbahagia') }}</h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs sm:text-[13px] text-[#2A3B59]/80 max-w-xs mx-auto leading-relaxed">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan pernikahan putra-putri kami:') }}
            </p>
        </div>

        <article
            class="group relative rounded-[2rem] bg-gradient-to-b from-[#15284D] via-[#0D1B36] to-[#081224] border border-[#C5D4EA]/55 px-6 pt-7 pb-8 text-center text-[#F2F6FC] shadow-[0_28px_56px_-18px_rgba(6,13,28,0.58)] overflow-hidden kartu-3d efek-shimmer-kartu">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                style="background: radial-gradient(ellipse 75% 44% at 50% 16%, rgba(220,230,245,0.18) 0%, transparent 72%);">
            </div>
            <span aria-hidden="true"
                class="pointer-events-none absolute inset-2.5 rounded-[1.55rem] border border-[#C5D4EA]/22"></span>

            <div class="relative z-10 space-y-4">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C5D4EA]/75"></span>
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full border border-[#C5D4EA]/45 bg-[#060D1C]/65 px-3.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.28em] text-[#DCE6F5]">
                        <span aria-hidden="true" class="text-[9px] text-[#E2D3B3]">&#10022;</span>
                        <span>Mempelai Pria</span>
                        <span aria-hidden="true" class="text-[9px] text-[#E2D3B3]">&#10022;</span>
                    </span>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C5D4EA]/75"></span>
                </div>

                @if (!$tanpaFoto && $undangan->urlFotoPria())
                    <div data-gsap="potret" class="relative mx-auto w-52 sm:w-56 pt-1">
                        <div
                            class="relative aspect-[3/3.85] w-full rounded-[999px] bg-gradient-to-b from-[#F2F6FC] via-[#C5D4EA] to-[#6D88B3] p-[2.5px] shadow-[0_18px_38px_-14px_rgba(3,8,18,0.85)]">
                            <div class="relative w-full h-full overflow-hidden rounded-[999px] bg-[#060D1C]">
                                <img src="{{ $undangan->urlFotoPria() }}" alt="{{ $undangan->nama_lengkap_pria }}"
                                    loading="lazy" decoding="async"
                                    class="w-full h-full object-cover object-top scale-[1.01] group-hover:scale-[1.06] transition duration-700">
                            </div>
                        </div>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -inset-2 rounded-[999px] border border-dashed border-[#C5D4EA]/40"></span>
                    </div>
                @else
                    <div data-gsap="mekar"
                        class="relative mx-auto w-28 h-36 rounded-[999px] bg-[#0A1428] border-2 border-[#C5D4EA]/75 flex items-center justify-center shadow-inner">
                        <span class="midnight-font-judul text-4xl font-bold text-[#F2F6FC]">
                            {{ $undangan->inisialPria() }}
                        </span>
                    </div>
                @endif

                <div class="pt-1 space-y-0.5">
                    <h3 data-gsap="kiri" data-gsap-delay="0.06"
                        class="font-kaligrafi text-[3.1rem] sm:text-[3.35rem] text-white leading-[1.08] drop-shadow">
                        {{ $undangan->nama_panggilan_pria }}
                    </h3>
                    <p data-gsap="teks" data-gsap-delay="0.09"
                        class="midnight-font-judul text-base sm:text-[17px] font-semibold text-[#DCE6F5] tracking-wide">
                        {{ $undangan->nama_lengkap_pria }}
                    </p>
                </div>

                @if ($undangan->nama_ayah_pria || $undangan->nama_ibu_pria)
                    <div data-gsap="naik" data-gsap-delay="0.08"
                        class="rounded-2xl bg-[#071022]/65 border border-[#C5D4EA]/30 px-4 py-3 space-y-1">
                        <p class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#E2D3B3]">
                            {{ $undangan->teksKustom('label_pria', 'Putra Pertama dari') }}
                        </p>
                        <div class="flex items-center justify-center gap-2 px-10" aria-hidden="true">
                            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C5D4EA]/55"></span>
                            <span class="text-[8px] text-[#E2D3B3]">&#10022;</span>
                            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C5D4EA]/55"></span>
                        </div>
                        <p class="text-xs sm:text-[13px] text-[#DCE6F5]/86 leading-relaxed">
                            {{ $undangan->nama_ayah_pria }} &amp; {{ $undangan->nama_ibu_pria }}
                        </p>
                    </div>
                @endif

                @if ($instagramPria !== '')
                    <div data-gsap="mekar" data-gsap-delay="0.12" class="pt-1">
                        <a href="https://instagram.com/{{ $instagramPria }}" target="_blank" rel="noopener"
                            class="midnight-tombol-platinum inline-flex items-center gap-2 rounded-full px-5 py-2 text-[11px] font-bold tracking-wide transition active:scale-95">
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
            <span data-gsap="garis" class="h-px flex-1 bg-gradient-to-r from-transparent to-[#1B3463]/70"></span>
            <div data-gsap="mekar" data-gsap-delay="0.06">
                <span
                    class="w-11 h-11 rounded-full bg-gradient-to-br from-[#1C3563] via-[#102040] to-[#071022] text-[#F2F6FC] border-2 border-[#C5D4EA] shadow-md flex items-center justify-center font-kaligrafi text-2xl animasi-segel">&amp;</span>
            </div>
            <span data-gsap="garis" class="h-px flex-1 bg-gradient-to-l from-transparent to-[#1B3463]/70"></span>
        </div>

        <article
            class="group relative rounded-[2rem] bg-gradient-to-b from-[#15284D] via-[#0D1B36] to-[#081224] border border-[#C5D4EA]/55 px-6 pt-7 pb-8 text-center text-[#F2F6FC] shadow-[0_28px_56px_-18px_rgba(6,13,28,0.58)] overflow-hidden kartu-3d efek-shimmer-kartu">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                style="background: radial-gradient(ellipse 75% 44% at 50% 16%, rgba(220,230,245,0.18) 0%, transparent 72%);">
            </div>
            <span aria-hidden="true"
                class="pointer-events-none absolute inset-2.5 rounded-[1.55rem] border border-[#C5D4EA]/22"></span>

            <div class="relative z-10 space-y-4">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C5D4EA]/75"></span>
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full border border-[#C5D4EA]/45 bg-[#060D1C]/65 px-3.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.28em] text-[#DCE6F5]">
                        <span aria-hidden="true" class="text-[9px] text-[#E2D3B3]">&#10022;</span>
                        <span>Mempelai Wanita</span>
                        <span aria-hidden="true" class="text-[9px] text-[#E2D3B3]">&#10022;</span>
                    </span>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C5D4EA]/75"></span>
                </div>

                @if (!$tanpaFoto && $undangan->urlFotoWanita())
                    <div data-gsap="potret" class="relative mx-auto w-52 sm:w-56 pt-1">
                        <div
                            class="relative aspect-[3/3.85] w-full rounded-[999px] bg-gradient-to-b from-[#F2F6FC] via-[#C5D4EA] to-[#6D88B3] p-[2.5px] shadow-[0_18px_38px_-14px_rgba(3,8,18,0.85)]">
                            <div class="relative w-full h-full overflow-hidden rounded-[999px] bg-[#060D1C]">
                                <img src="{{ $undangan->urlFotoWanita() }}" alt="{{ $undangan->nama_lengkap_wanita }}"
                                    loading="lazy" decoding="async"
                                    class="w-full h-full object-cover object-top scale-[1.01] group-hover:scale-[1.06] transition duration-700">
                            </div>
                        </div>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -inset-2 rounded-[999px] border border-dashed border-[#C5D4EA]/40"></span>
                    </div>
                @else
                    <div data-gsap="mekar"
                        class="relative mx-auto w-28 h-36 rounded-[999px] bg-[#0A1428] border-2 border-[#C5D4EA]/75 flex items-center justify-center shadow-inner">
                        <span class="midnight-font-judul text-4xl font-bold text-[#F2F6FC]">
                            {{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                @endif

                <div class="pt-1 space-y-0.5">
                    <h3 data-gsap="kanan" data-gsap-delay="0.06"
                        class="font-kaligrafi text-[3.1rem] sm:text-[3.35rem] text-white leading-[1.08] drop-shadow">
                        {{ $undangan->nama_panggilan_wanita }}
                    </h3>
                    <p data-gsap="teks" data-gsap-delay="0.09"
                        class="midnight-font-judul text-base sm:text-[17px] font-semibold text-[#DCE6F5] tracking-wide">
                        {{ $undangan->nama_lengkap_wanita }}
                    </p>
                </div>

                @if ($undangan->nama_ayah_wanita || $undangan->nama_ibu_wanita)
                    <div data-gsap="naik" data-gsap-delay="0.08"
                        class="rounded-2xl bg-[#071022]/65 border border-[#C5D4EA]/30 px-4 py-3 space-y-1">
                        <p class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#E2D3B3]">
                            {{ $undangan->teksKustom('label_wanita', 'Putri Kedua dari') }}
                        </p>
                        <div class="flex items-center justify-center gap-2 px-10" aria-hidden="true">
                            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C5D4EA]/55"></span>
                            <span class="text-[8px] text-[#E2D3B3]">&#10022;</span>
                            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C5D4EA]/55"></span>
                        </div>
                        <p class="text-xs sm:text-[13px] text-[#DCE6F5]/86 leading-relaxed">
                            {{ $undangan->nama_ayah_wanita }} &amp; {{ $undangan->nama_ibu_wanita }}
                        </p>
                    </div>
                @endif

                @if ($instagramWanita !== '')
                    <div data-gsap="mekar" data-gsap-delay="0.12" class="pt-1">
                        <a href="https://instagram.com/{{ $instagramWanita }}" target="_blank" rel="noopener"
                            class="midnight-tombol-platinum inline-flex items-center gap-2 rounded-full px-5 py-2 text-[11px] font-bold tracking-wide transition active:scale-95">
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
    <div id="elegan-tanggal" data-kartu-tumpuk class="midnight-kartu-tumpuk bg-[#0E1D3A] overflow-hidden">
        @if ($fotoGaleriSlideshow->isNotEmpty())
            <div data-slideshow-midnight data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
                class="relative h-68 sm:h-76 w-full overflow-hidden bg-[#060D1C]">
                @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
                    <img src="{{ $urlSlide }}"
                        alt="Momen Bahagia {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                        decoding="async"
                        class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-top"
                        :class="kelasSlide({{ $idxSlide }})">
                @endforeach
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
                    style="background: linear-gradient(180deg, rgba(14,29,58,0.72) 0%, rgba(14,29,58,0.12) 36%, rgba(14,29,58,0.44) 70%, #0E1D3A 100%);">
                </div>
            </div>
        @endif

        @if ($undangan->fiturAktif('hitung_mundur') && $isoTarget)
            <section data-layout-countdown="starlight" x-data="{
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
                class="relative bg-gradient-to-b from-[#0E1D3A] via-[#0A152C] to-[#071022] shadow-[0_-2px_0_0_#0E1D3A] px-5 pt-13 pb-28 text-center border-b border-[#C5D4EA]/28 overflow-hidden">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                    style="background: radial-gradient(ellipse 72% 52% at 50% 42%, rgba(197,212,234,0.14) 0%, transparent 72%);">
                </div>

                <div class="relative z-10 max-w-md mx-auto space-y-5">
                    <div class="space-y-1.5">
                        <img src="{{ $asetMidnight['crest'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" data-gsap="turun" class="w-11 h-11 mx-auto object-contain opacity-95">
                        <p data-gsap="turun"
                            class="text-[10px] font-semibold uppercase tracking-[0.38em] text-[#C5D4EA]">
                            Menuju Hari Bahagia</p>
                        <h2 data-gsap="naik" data-gsap-delay="0.06"
                            class="midnight-font-judul text-3xl sm:text-4xl font-bold tracking-wide text-white">
                            {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}</h2>
                        <p data-gsap="teks" data-gsap-delay="0.08"
                            class="text-[11px] font-medium uppercase tracking-[0.22em] text-[#DCE6F5]/82">
                            {{ $tanggalLengkap }}
                        </p>
                    </div>

                    <div class="grid grid-cols-4 gap-2.5 pt-1 panggung-3d">
                        @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                            <div data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                class="relative rounded-xl bg-[#15284D]/88 border border-[#C5D4EA]/55 py-4 px-1 shadow-xl overflow-hidden">
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute inset-x-3 top-0 h-px bg-gradient-to-r from-transparent via-[#F2F6FC]/80 to-transparent"></span>
                                <div class="midnight-font-judul text-2xl sm:text-3xl font-bold text-[#F2F6FC] leading-none tabular-nums"
                                    x-text="{{ $var }}"
                                    x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                                    00</div>
                                <div class="mt-2 text-[9px] uppercase tracking-[0.22em] font-semibold text-[#E2D3B3]">
                                    {{ $label }}</div>
                            </div>
                        @endforeach
                    </div>

                    <p data-gsap="teks" class="text-xs text-[#DCE6F5]/80 max-w-xs mx-auto leading-relaxed">
                        {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.') }}
                    </p>

                    @if ($googleCalUrl)
                        <div data-gsap="mekar" data-gsap-delay="0.10" class="pt-1">
                            <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                                class="midnight-tombol-platinum inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs font-bold uppercase tracking-[0.18em] transition active:scale-95">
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
    <section id="elegan-acara" data-kartu-tumpuk data-layout-acara="starlight"
        class="midnight-kartu-tumpuk relative bg-[#F4F7FB] px-4 pt-14 pb-28 overflow-hidden text-[#0B172E]">
        <div class="max-w-md mx-auto space-y-6">
            <div class="text-center space-y-1.5">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#284578]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#284578]">Waktu &amp; Tempat</p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#284578]"></span>
                </div>
                <h2 data-gsap="naik" data-gsap-delay="0.06"
                    class="midnight-font-judul text-3xl sm:text-[2.15rem] font-bold text-[#0B172E]">
                    {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}</h2>
                <p data-gsap="teks" data-gsap-delay="0.08"
                    class="text-xs text-[#2A3B59]/78 max-w-xs mx-auto leading-relaxed">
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
                        class="relative rounded-[1.75rem] bg-white border border-[#9EB5D6]/70 shadow-[0_24px_48px_-20px_rgba(11,23,46,0.26)] overflow-hidden kartu-3d">
                        <div
                            class="relative bg-gradient-to-r from-[#0A152C] via-[#172C54] to-[#0A152C] px-5 pt-6 pb-8 text-center text-[#F2F6FC] border-b border-[#C5D4EA]/45 overflow-hidden">
                            <span aria-hidden="true"
                                class="pointer-events-none select-none absolute -right-1 -top-2 midnight-font-judul text-[5rem] font-bold leading-none text-[#F2F6FC]/[0.06]">
                                {{ $nomorProsesi }}
                            </span>
                            <div class="relative z-10 space-y-1.5">
                                <div data-gsap="turun" class="flex justify-center">
                                    <span
                                        class="inline-flex items-center gap-2 rounded-full border border-[#C5D4EA]/45 bg-[#060D1C]/50 px-3.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.28em] text-[#DCE6F5]">
                                        <span aria-hidden="true" class="text-[8px] text-[#E2D3B3]">&#10022;</span>
                                        <span>Acara {{ $nomorProsesi }} &bull; {{ $hariProsesi }}</span>
                                        <span aria-hidden="true" class="text-[8px] text-[#E2D3B3]">&#10022;</span>
                                    </span>
                                </div>
                                <h3 data-gsap="mekar" data-gsap-delay="0.05"
                                    class="midnight-font-judul text-[1.5rem] sm:text-2xl font-bold text-white leading-tight">
                                    {{ $acara->nama_acara }}
                                </h3>
                            </div>
                        </div>

                        <div data-gsap="mekar" class="relative z-20 -mt-5 flex justify-center">
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-[#F4F8FF] via-[#DCE6F5] to-[#A6BDD9] border-2 border-white ring-2 ring-[#172C54]/45 shadow-md">
                                <span class="midnight-font-judul text-xs font-bold tracking-wider text-[#0B172E]">
                                    {{ $nomorProsesi }}
                                </span>
                            </div>
                        </div>

                        <div class="px-5 pt-4 pb-6 text-center space-y-4">
                            <div data-gsap="naik" data-gsap-delay="0.08"
                                class="rounded-2xl bg-[#F4F7FB] border border-[#C5D4EA]/75 px-3.5 py-3.5">
                                <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-2.5">
                                    <div class="flex items-center justify-center gap-2 text-left min-w-0">
                                        <span
                                            class="midnight-font-judul text-[2.2rem] font-bold leading-none text-[#13284F] tabular-nums shrink-0">
                                            {{ $acara->tanggal_acara->format('d') }}
                                        </span>
                                        <div class="leading-tight min-w-0">
                                            <p
                                                class="text-[10.5px] font-bold uppercase tracking-[0.12em] text-[#0B172E] truncate">
                                                {{ $bulanProsesi }}
                                            </p>
                                            <p class="text-[11px] font-semibold tracking-[0.14em] text-[#284578]">
                                                {{ $acara->tanggal_acara->format('Y') }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex flex-col items-center gap-1 py-0.5" aria-hidden="true">
                                        <span class="h-3.5 w-px bg-gradient-to-b from-transparent to-[#9EB5D6]"></span>
                                        <span class="text-[8px] text-[#284578]">&#10022;</span>
                                        <span class="h-3.5 w-px bg-gradient-to-t from-transparent to-[#9EB5D6]"></span>
                                    </div>

                                    <div class="text-center leading-tight space-y-0.5 min-w-0">
                                        <p
                                            class="inline-flex items-center justify-center gap-1 text-[9px] font-bold uppercase tracking-[0.22em] text-[#284578]">
                                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="12" cy="12" r="9" />
                                                <path d="M12 7v5l3 2" />
                                            </svg>
                                            <span>Pukul</span>
                                        </p>
                                        <p class="text-[11.5px] sm:text-xs font-bold text-[#0B172E] whitespace-nowrap">
                                            {{ \Illuminate\Support\Str::substr($acara->waktu_mulai, 0, 5) }} &ndash;
                                            {{ $waktuSelesaiTeks }}
                                            <span class="font-semibold text-[#284578]">{{ $acara->zona_waktu }}</span>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-1.5 px-1">
                                <div data-gsap="turun" class="flex justify-center">
                                    <span
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#13284F]/10 border border-[#9EB5D6]/80 text-[#13284F]">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"
                                            aria-hidden="true">
                                            <path
                                                d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                        </svg>
                                    </span>
                                </div>
                                <p data-gsap="kiri" data-gsap-delay="0.11"
                                    class="midnight-font-judul text-base sm:text-[17px] font-bold text-[#0B172E] leading-snug">
                                    {{ $acara->nama_tempat }}
                                </p>
                                <p data-gsap="teks" data-gsap-delay="0.13"
                                    class="text-xs text-[#2A3B59]/78 leading-relaxed max-w-xs mx-auto">
                                    {{ $acara->alamat_lengkap }}
                                </p>
                            </div>

                            @if ($acara->link_maps)
                                <div data-gsap="mekar" data-gsap-delay="0.15" class="pt-1">
                                    <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                        class="midnight-tombol-navy inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-[11px] font-bold uppercase tracking-[0.16em] transition active:scale-95">
                                        <svg class="w-3.5 h-3.5 shrink-0 text-[#DCE6F5]" viewBox="0 0 24 24"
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
        class="midnight-kartu-tumpuk relative bg-[#081224] px-4 pt-12 pb-28 space-y-5 overflow-hidden">
        @if ($adaDressCode)
            <div data-section-dress-code="starlight"
                class="max-w-md mx-auto rounded-2xl bg-gradient-to-b from-[#132445] to-[#0B162C] border border-[#C5D4EA]/45 p-6 text-center space-y-3.5 shadow-xl kartu-3d">
                <h3 data-gsap="naik" class="midnight-font-judul text-2xl sm:text-3xl font-bold text-[#F2F6FC]">Dress
                    Code</h3>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="text-xs sm:text-sm text-[#DCE6F5]/84 leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}</p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="flex flex-wrap items-center justify-center gap-3.5 pt-1">
                        @foreach ($dressCodeWarna as $hex)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.05, 2, '.', '') }}"
                                title="{{ $hex }}"
                                class="h-11 w-11 rounded-full ring-2 ring-[#F2F6FC]/80 border border-[#C5D4EA]/65 shadow-md"
                                style="background-color: {{ $hex }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div
                class="max-w-md mx-auto rounded-2xl bg-gradient-to-b from-[#132445] to-[#0B162C] border border-[#C5D4EA]/45 p-6 text-center space-y-3 shadow-xl kartu-3d efek-shimmer-kartu">
                <h3 data-gsap="naik" data-gsap-delay="0.05"
                    class="midnight-font-judul text-2xl sm:text-3xl font-bold text-[#F2F6FC]">Live Streaming</h3>
                <p data-gsap="teks" data-gsap-delay="0.09"
                    class="text-xs sm:text-sm text-[#DCE6F5]/84 leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.12" class="pt-1">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="midnight-tombol-platinum inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-[0.18em] transition active:scale-95">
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
    <section data-kartu-tumpuk data-layout-cerita="starlight"
        class="midnight-kartu-tumpuk relative bg-[#0B162C] px-4 pt-13 pb-28 overflow-hidden text-[#F2F6FC]">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 80% 48% at 50% 42%, rgba(197,212,234,0.10) 0%, transparent 72%);">
        </div>

        <div class="relative z-10 max-w-md mx-auto">
            <div data-scroll-scrub class="text-center mb-8 py-1 space-y-2">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5" aria-hidden="true">
                    <span class="h-px w-8 bg-gradient-to-r from-transparent to-[#C5D4EA]/75"></span>
                    <span
                        class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-[#C5D4EA]/55 bg-[#132445] text-[10px] text-[#E2D3B3] shadow-xs">&#10022;</span>
                    <span class="h-px w-8 bg-gradient-to-l from-transparent to-[#C5D4EA]/75"></span>
                </div>
                <div data-gsap="kiri">
                    <div class="scroll-scrub-kiri flex items-center justify-center gap-2.5">
                        <span aria-hidden="true"
                            class="h-px w-8 bg-gradient-to-r from-transparent to-[#C5D4EA]/75"></span>
                        <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#C5D4EA]">Kisah Kami</p>
                        <span aria-hidden="true"
                            class="h-px w-8 bg-gradient-to-l from-transparent to-[#C5D4EA]/75"></span>
                    </div>
                </div>
                <div data-gsap="kanan" data-gsap-delay="0.06">
                    <h2
                        class="scroll-scrub-kanan midnight-font-judul text-3xl sm:text-4xl font-bold tracking-wide text-white">
                        {{ $undangan->teksKustom('judul_cerita', 'Cerita Cinta') }}</h2>
                </div>
                <p data-gsap="teks" data-gsap-delay="0.09"
                    class="text-xs text-[#DCE6F5]/78 max-w-xs mx-auto leading-relaxed">
                    Lembaran perjalanan singkat yang merangkai pertemuan kami hingga melangkah ke pelaminan.
                </p>
            </div>

            <div data-pilar-mihrab class="relative pt-1 pb-2">
                <div data-pilar-rel aria-hidden="true"
                    class="pointer-events-none absolute top-9 bottom-16 left-1/2 -translate-x-1/2 w-6 z-0 flex justify-center">
                    <span
                        class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[7px] border-x border-[#C5D4EA]/22"></span>
                    <span
                        class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[1.5px] bg-[#C5D4EA]/24 rounded-full"></span>
                    <span data-pilar-isi
                        class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[2.5px] origin-top rounded-full bg-gradient-to-b from-[#FFFFFF] via-[#C5D4EA] to-[#6E8BB8] shadow-[0_0_14px_rgba(220,230,245,0.82)]"
                        style="transform: scaleY(0);"></span>
                    <div data-pilar-cahaya
                        class="absolute left-1/2 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300"
                        style="top: 0%;">
                        <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#DCE6F5]/70"></span>
                        <span
                            class="relative h-2.5 w-2.5 rounded-full bg-white border-2 border-[#8EA8CE] shadow-[0_0_14px_rgba(242,246,252,0.95)]"></span>
                    </div>
                </div>

                <div class="relative z-10 flex flex-col items-center gap-3 mb-12">
                    <p
                        class="inline-flex items-center gap-2 rounded-full bg-[#132445] border border-[#C5D4EA]/50 px-4 py-1 text-[9px] font-bold uppercase tracking-[0.28em] text-[#F2F6FC] shadow-xs">
                        <span aria-hidden="true" class="text-[8px] text-[#E2D3B3]">&#10022;</span>
                        <span>Awal Kisah Kami</span>
                        <span aria-hidden="true" class="text-[8px] text-[#E2D3B3]">&#10022;</span>
                    </p>
                    <span aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#C5D4EA] border-2 border-[#0B162C] shadow-[0_0_0_4px_rgba(197,212,234,0.22)]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#071022]"></span>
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
                                class="pilar-midnight-segel absolute -top-5 left-1/2 -translate-x-1/2 z-20 flex h-10 w-10 items-center justify-center rounded-full bg-[#132445] border-2 border-[#C5D4EA]/80 midnight-font-judul text-xs font-bold text-[#F2F6FC] ring-4 ring-[#0B162C] shadow-md">
                                <span
                                    class="pointer-events-none absolute inset-[3px] rounded-full border border-dashed border-current opacity-45"></span>
                                <span class="relative">{{ $labelRomawi }}</span>
                            </div>

                            <article data-pilar-kartu data-gsap="naik"
                                class="pilar-midnight-kartu group relative rounded-[1.6rem] bg-gradient-to-b from-[#15284D] via-[#0F1E3A] to-[#081224] border border-[#C5D4EA]/40 shadow-[0_24px_48px_-18px_rgba(3,8,18,0.88)] overflow-hidden kartu-3d">
                                <div
                                    class="relative flex items-center justify-between gap-2 bg-[#071022]/75 px-5 pt-6 pb-3 border-b border-[#C5D4EA]/28">
                                    <span
                                        class="inline-flex items-center gap-1.5 text-[9.5px] font-bold uppercase tracking-[0.26em] text-[#C5D4EA]">
                                        <span aria-hidden="true" class="text-[8px] text-[#E2D3B3]">&#10022;</span>
                                        <span>Bab {{ $labelRomawi }}</span>
                                    </span>
                                    @if (!empty($cerita['tanggal']))
                                        <span
                                            class="rounded-full border border-[#C5D4EA]/40 bg-[#132445]/80 px-3 py-0.5 text-[9.5px] font-semibold tracking-wider text-[#F2F6FC]">
                                            {{ $cerita['tanggal'] }}
                                        </span>
                                    @endif
                                </div>

                                @if ($urlFotoBab)
                                    <div class="relative z-10 p-3 pb-0">
                                        <button type="button"
                                            @click="bukaGaleri(@js($urlFotoBab), @js($cerita['judul'] ?? 'Cerita Cinta'))"
                                            class="relative block w-full overflow-hidden rounded-xl aspect-[16/10] bg-[#060D1C] border border-[#C5D4EA]/45 shadow-sm cursor-pointer">
                                            <img src="{{ $urlFotoBab }}"
                                                alt="{{ $cerita['judul'] ?? 'Cerita Cinta' }}" loading="lazy"
                                                decoding="async"
                                                class="pilar-potret-img w-full h-full object-cover object-center">
                                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                                style="background: linear-gradient(180deg, rgba(6,13,28,0.10) 0%, transparent 45%, rgba(6,13,28,0.42) 100%);">
                                            </div>
                                        </button>
                                    </div>
                                @endif

                                <div
                                    class="relative z-10 px-6 {{ $urlFotoBab ? 'pt-4 pb-6' : 'py-6' }} text-center space-y-2.5">
                                    <h3
                                        class="midnight-font-judul text-xl sm:text-[1.32rem] font-bold text-white leading-snug">
                                        {{ $cerita['judul'] ?? '' }}
                                    </h3>

                                    <div class="flex items-center justify-center gap-2.5 px-10" aria-hidden="true">
                                        <span
                                            class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C5D4EA]/65"></span>
                                        <span class="text-[9px] text-[#E2D3B3]">&#10022;</span>
                                        <span
                                            class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C5D4EA]/65"></span>
                                    </div>

                                    <p
                                        class="text-xs sm:text-[13.5px] text-[#DCE6F5]/82 leading-[1.78] max-w-xs mx-auto">
                                        {{ $cerita['cerita'] ?? '' }}
                                    </p>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="relative z-10 mt-12 flex flex-col items-center gap-2.5 text-center">
                    <div data-pilar-akhir aria-hidden="true"
                        class="pilar-midnight-akhir flex h-11 w-11 items-center justify-center rounded-full bg-[#132445] border-2 border-[#C5D4EA]/80 text-[#F2F6FC] ring-4 ring-[#0B162C] shadow-md">
                        <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                    <div class="space-y-0.5">
                        <p class="midnight-font-judul text-xs font-bold uppercase tracking-[0.28em] text-[#F2F6FC]">
                            Menuju Hari Bahagia
                        </p>
                        <p class="text-[11px] text-[#C5D4EA]/75">
                            Awal perjalanan hidup bersama
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    <section id="elegan-galeri" data-kartu-tumpuk data-layout-galeri="starlight" data-galeri-reel-elegan="midnight"
        x-data="{
            modeGrid: false,
            indeksReel: 0,
            totalFoto: {{ $undangan->daftarGaleri->count() }},
            geserReel(arah) {
                const el = this.$refs.jalurReelMidnight;
                if (!el) return;
                const lebarKartu = el.firstElementChild ? el.firstElementChild.offsetWidth + 14 : 280;
                el.scrollBy({ left: arah * lebarKartu, behavior: 'smooth' });
            },
            perbaruiIndeksReel() {
                const el = this.$refs.jalurReelMidnight;
                if (!el || !el.firstElementChild) return;
                const lebar = el.firstElementChild.offsetWidth + 14;
                this.indeksReel = Math.min(this.totalFoto - 1, Math.max(0, Math.round(el.scrollLeft / Math.max(1, lebar))));
            }
        }"
        class="midnight-kartu-tumpuk relative bg-[#F4F7FB] px-4 pt-13 pb-28 overflow-hidden text-[#0B172E]">
        <div class="max-w-md mx-auto mb-6 flex items-end justify-between gap-3">
            <div class="text-left min-w-0">
                <h2 data-gsap="naik"
                    class="midnight-font-judul text-3xl sm:text-[2.15rem] font-bold tracking-wide text-[#0B172E]">
                    {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}</h2>
                <p data-gsap="teks" data-gsap-delay="0.05"
                    class="mt-0.5 text-[10px] font-bold uppercase tracking-[0.34em] text-[#284578]">
                    {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</p>
            </div>

            <button type="button" @click="modeGrid = !modeGrid; window.SesiTemuSinema?.refresh(100)"
                class="shrink-0 rounded-full border border-[#284578]/45 bg-white px-3.5 py-1.5 text-[10px] font-bold uppercase tracking-[0.16em] text-[#13284F] hover:bg-[#13284F] hover:text-white transition cursor-pointer"
                x-text="modeGrid ? 'Mode Geser' : 'Lihat Semua'">Lihat Semua</button>
        </div>

        <div x-show="!modeGrid" class="max-w-md mx-auto space-y-4">
            <div x-ref="jalurReelMidnight" @scroll.passive="perbaruiIndeksReel()" data-horizontal-editorial
                class="flex items-stretch gap-3 overflow-x-auto snap-x snap-mandatory no-scrollbar pb-1 cursor-grab">
                @foreach ($undangan->daftarGaleri as $galeri)
                    <button type="button"
                        @click="bukaGaleri(@js($galeri->urlFoto()), @js($galeri->keterangan))"
                        class="group relative w-[78%] sm:w-[74%] shrink-0 snap-center aspect-[4/5] overflow-hidden rounded-xl border border-[#9EB5D6]/65 bg-[#0A1428] shadow-lg cursor-pointer">
                        <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri' }}"
                            loading="lazy" decoding="async"
                            class="block w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#060D1C]/85 via-transparent to-transparent">
                        </div>
                        <span
                            class="pointer-events-none absolute top-3 left-3 rounded-full bg-[#0A1428]/78 backdrop-blur-xs border border-[#C5D4EA]/45 px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.22em] text-[#F2F6FC]">
                            {{ sprintf('%02d', $loop->iteration) }} / {{ sprintf('%02d', $loop->count) }}
                        </span>
                        @if ($galeri->keterangan)
                            <span
                                class="pointer-events-none absolute inset-x-0 bottom-0 p-3.5 text-left font-serif text-xs sm:text-sm font-medium text-[#F2F6FC] truncate">
                                {{ $galeri->keterangan }}
                            </span>
                        @endif
                    </button>
                @endforeach
            </div>

            <div class="flex items-center justify-between gap-3 pt-1">
                <button type="button" @click="geserReel(-1)" aria-label="Foto sebelumnya"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#284578]/45 bg-white text-[#13284F] hover:bg-[#13284F] hover:text-white transition cursor-pointer">&larr;</button>
                <div class="flex-1 h-1 rounded-full bg-[#13284F]/15 overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-[#284578] to-[#0B172E] transition-all duration-300"
                        :style="'width: ' + (((indeksReel + 1) / Math.max(1, totalFoto)) * 100) + '%'"></div>
                </div>
                <button type="button" @click="geserReel(1)" aria-label="Foto berikutnya"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#284578]/45 bg-white text-[#13284F] hover:bg-[#13284F] hover:text-white transition cursor-pointer">&rarr;</button>
            </div>
        </div>

        <div x-show="modeGrid" x-cloak x-transition.opacity.duration.250ms
            class="max-w-md mx-auto grid grid-cols-2 items-stretch gap-2.5">
            @foreach ($undangan->daftarGaleri as $galeri)
                @php
                    $kelasTile = \App\Support\DataTemaUndangan::kelasGridGaleri($loop->index, $loop->count, 'artdeco');
                @endphp
                <button type="button" @click="bukaGaleri(@js($galeri->urlFoto()), @js($galeri->keterangan))"
                    class="group relative block w-full overflow-hidden rounded-xl border border-[#9EB5D6]/60 bg-[#0A1428] shadow-md cursor-pointer kartu-3d {{ $kelasTile }}">
                    <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri' }}" loading="lazy"
                        decoding="async"
                        class="block w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                    @if ($galeri->keterangan)
                        <span
                            class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#060D1C]/88 via-[#060D1C]/35 to-transparent px-3 py-2 text-left text-[10.5px] font-medium text-[#F2F6FC] opacity-0 group-hover:opacity-100 transition duration-300">
                            {{ $galeri->keterangan }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>
    </section>
@endif

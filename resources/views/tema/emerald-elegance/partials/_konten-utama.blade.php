<section id="elegan-mempelai" data-kartu-tumpuk data-layout-mempelai="emerald"
    class="emerald-kartu-tumpuk relative bg-[#F4F7F4] px-4 pt-14 pb-28 overflow-hidden text-[#0B2A22]">
    <div class="max-w-md mx-auto space-y-7">
        <div class="text-center space-y-2 px-2">
            <div data-gsap="turun"
                class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#0B2A22] border border-[#E5C98B]/65 shadow-md">
                <img src="{{ $asetEmerald['crest'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" class="w-9 h-9 object-contain opacity-95 animasi-ayun-3d">
            </div>
            <p data-gsap="mekar" class="text-[10px] font-bold uppercase tracking-[0.38em] text-[#1D5646]">Calon
                Mempelai</p>
            <h2 data-gsap="naik"
                class="emerald-font-judul text-3xl sm:text-[2.25rem] font-bold tracking-wide text-[#0B2A22]">
                {{ $undangan->teksKustom('judul_mempelai', 'Mempelai Berbahagia') }}</h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs sm:text-[13px] text-[#2F4D44]/82 max-w-xs mx-auto leading-relaxed">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan pernikahan putra-putri kami:') }}
            </p>
        </div>

        <article
            class="group relative rounded-[1.85rem] bg-gradient-to-b from-[#133F33] via-[#0C2E25] to-[#071D17] border border-[#E5C98B]/55 px-6 pt-7 pb-8 text-center text-[#F6F8F5] shadow-[0_28px_56px_-18px_rgba(7,29,23,0.58)] overflow-hidden kartu-3d efek-shimmer-kartu">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                style="background: radial-gradient(ellipse 75% 44% at 50% 16%, rgba(229,201,139,0.18) 0%, transparent 72%);">
            </div>
            <span aria-hidden="true"
                class="pointer-events-none absolute inset-2.5 rounded-[1.4rem] border border-[#E5C98B]/24"></span>

            <div class="relative z-10 space-y-4">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#E5C98B]/75"></span>
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full border border-[#E5C98B]/48 bg-[#061914]/65 px-3.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.28em] text-[#F4E4BC]">
                        <span aria-hidden="true" class="text-[9px] text-[#E5C98B]">&#10022;</span>
                        <span>Mempelai Pria</span>
                        <span aria-hidden="true" class="text-[9px] text-[#E5C98B]">&#10022;</span>
                    </span>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#E5C98B]/75"></span>
                </div>

                @if (!$tanpaFoto && $undangan->urlFotoPria())
                    <div data-gsap="potret" class="relative mx-auto w-56 sm:w-60 pt-1 pb-2">
                        <div
                            class="emerald-okta-potret relative aspect-[3/3.75] w-full bg-gradient-to-b from-[#F7E8C3] via-[#E5C98B] to-[#9B7732] p-[3px] shadow-[0_20px_40px_-14px_rgba(3,14,11,0.88)]">
                            <div class="emerald-okta-potret relative w-full h-full overflow-hidden bg-[#071D17] p-[4px]">
                                <div class="emerald-okta-potret relative w-full h-full overflow-hidden bg-[#071D17]">
                                    <img src="{{ $undangan->urlFotoPria() }}" alt="{{ $undangan->nama_lengkap_pria }}"
                                        loading="lazy" decoding="async"
                                        class="w-full h-full object-cover object-top scale-[1.01] group-hover:scale-[1.06] transition duration-700">
                                </div>
                            </div>
                        </div>
                        <div aria-hidden="true" class="relative z-20 -mt-4 flex justify-center">
                            <span
                                class="emerald-okta-lencana flex h-8 w-8 items-center justify-center bg-gradient-to-br from-[#F7E8C3] via-[#E5C98B] to-[#B89348] text-[10px] font-bold text-[#071D17] shadow-md">
                                {{ $undangan->inisialPria() }}
                            </span>
                        </div>
                    </div>
                @else
                    <div data-gsap="mekar"
                        class="emerald-okta-potret relative mx-auto w-28 h-36 bg-[#0A261E] border-2 border-[#E5C98B]/75 flex items-center justify-center shadow-inner">
                        <span class="emerald-font-judul text-4xl font-bold text-[#F4E4BC]">
                            {{ $undangan->inisialPria() }}
                        </span>
                    </div>
                @endif

                <div class="space-y-0.5">
                    <h3 data-gsap="kiri" data-gsap-delay="0.06"
                        class="font-kaligrafi text-[3.1rem] sm:text-[3.35rem] text-white leading-[1.08] drop-shadow">
                        {{ $undangan->nama_panggilan_pria }}
                    </h3>
                    <p data-gsap="teks" data-gsap-delay="0.09"
                        class="emerald-font-judul text-base sm:text-[18px] font-semibold text-[#F4E4BC] tracking-wide">
                        {{ $undangan->nama_lengkap_pria }}
                    </p>
                </div>

                @if ($undangan->nama_ayah_pria || $undangan->nama_ibu_pria)
                    <div data-gsap="naik" data-gsap-delay="0.08"
                        class="rounded-2xl bg-[#071D17]/68 border border-[#E5C98B]/32 px-4 py-3 space-y-1">
                        <p class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#E5C98B]">
                            {{ $undangan->teksKustom('label_pria', 'Putra Pertama dari') }}
                        </p>
                        <div class="flex items-center justify-center gap-2 px-10" aria-hidden="true">
                            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#E5C98B]/55"></span>
                            <span class="text-[8px] text-[#E5C98B]">&#10022;</span>
                            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#E5C98B]/55"></span>
                        </div>
                        <p class="text-xs sm:text-[13px] text-[#E7F0EB]/88 leading-relaxed">
                            {{ $undangan->nama_ayah_pria }} &amp; {{ $undangan->nama_ibu_pria }}
                        </p>
                    </div>
                @endif

                @if ($instagramPria !== '')
                    <div data-gsap="mekar" data-gsap-delay="0.12" class="pt-1">
                        <a href="https://instagram.com/{{ $instagramPria }}" target="_blank" rel="noopener"
                            class="emerald-tombol-emas inline-flex items-center gap-2 rounded-full px-5 py-2 text-[11px] font-bold tracking-wide transition active:scale-95">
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
            <span data-gsap="garis" class="h-px flex-1 bg-gradient-to-r from-transparent to-[#1D5646]/70"></span>
            <div data-gsap="mekar" data-gsap-delay="0.06">
                <span
                    class="emerald-okta-lencana w-11 h-11 bg-gradient-to-br from-[#1B4E3F] via-[#0E3127] to-[#071D17] text-[#F4E4BC] shadow-md flex items-center justify-center font-kaligrafi text-2xl animasi-segel">&amp;</span>
            </div>
            <span data-gsap="garis" class="h-px flex-1 bg-gradient-to-l from-transparent to-[#1D5646]/70"></span>
        </div>

        <article
            class="group relative rounded-[1.85rem] bg-gradient-to-b from-[#133F33] via-[#0C2E25] to-[#071D17] border border-[#E5C98B]/55 px-6 pt-7 pb-8 text-center text-[#F6F8F5] shadow-[0_28px_56px_-18px_rgba(7,29,23,0.58)] overflow-hidden kartu-3d efek-shimmer-kartu">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                style="background: radial-gradient(ellipse 75% 44% at 50% 16%, rgba(229,201,139,0.18) 0%, transparent 72%);">
            </div>
            <span aria-hidden="true"
                class="pointer-events-none absolute inset-2.5 rounded-[1.4rem] border border-[#E5C98B]/24"></span>

            <div class="relative z-10 space-y-4">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#E5C98B]/75"></span>
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full border border-[#E5C98B]/48 bg-[#061914]/65 px-3.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.28em] text-[#F4E4BC]">
                        <span aria-hidden="true" class="text-[9px] text-[#E5C98B]">&#10022;</span>
                        <span>Mempelai Wanita</span>
                        <span aria-hidden="true" class="text-[9px] text-[#E5C98B]">&#10022;</span>
                    </span>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#E5C98B]/75"></span>
                </div>

                @if (!$tanpaFoto && $undangan->urlFotoWanita())
                    <div data-gsap="potret" class="relative mx-auto w-56 sm:w-60 pt-1 pb-2">
                        <div
                            class="emerald-okta-potret relative aspect-[3/3.75] w-full bg-gradient-to-b from-[#F7E8C3] via-[#E5C98B] to-[#9B7732] p-[3px] shadow-[0_20px_40px_-14px_rgba(3,14,11,0.88)]">
                            <div class="emerald-okta-potret relative w-full h-full overflow-hidden bg-[#071D17] p-[4px]">
                                <div class="emerald-okta-potret relative w-full h-full overflow-hidden bg-[#071D17]">
                                    <img src="{{ $undangan->urlFotoWanita() }}" alt="{{ $undangan->nama_lengkap_wanita }}"
                                        loading="lazy" decoding="async"
                                        class="w-full h-full object-cover object-top scale-[1.01] group-hover:scale-[1.06] transition duration-700">
                                </div>
                            </div>
                        </div>
                        <div aria-hidden="true" class="relative z-20 -mt-4 flex justify-center">
                            <span
                                class="emerald-okta-lencana flex h-8 w-8 items-center justify-center bg-gradient-to-br from-[#F7E8C3] via-[#E5C98B] to-[#B89348] text-[10px] font-bold text-[#071D17] shadow-md">
                                {{ $undangan->inisialWanita() }}
                            </span>
                        </div>
                    </div>
                @else
                    <div data-gsap="mekar"
                        class="emerald-okta-potret relative mx-auto w-28 h-36 bg-[#0A261E] border-2 border-[#E5C98B]/75 flex items-center justify-center shadow-inner">
                        <span class="emerald-font-judul text-4xl font-bold text-[#F4E4BC]">
                            {{ $undangan->inisialWanita() }}
                        </span>
                    </div>
                @endif

                <div class="space-y-0.5">
                    <h3 data-gsap="kanan" data-gsap-delay="0.06"
                        class="font-kaligrafi text-[3.1rem] sm:text-[3.35rem] text-white leading-[1.08] drop-shadow">
                        {{ $undangan->nama_panggilan_wanita }}
                    </h3>
                    <p data-gsap="teks" data-gsap-delay="0.09"
                        class="emerald-font-judul text-base sm:text-[18px] font-semibold text-[#F4E4BC] tracking-wide">
                        {{ $undangan->nama_lengkap_wanita }}
                    </p>
                </div>

                @if ($undangan->nama_ayah_wanita || $undangan->nama_ibu_wanita)
                    <div data-gsap="naik" data-gsap-delay="0.08"
                        class="rounded-2xl bg-[#071D17]/68 border border-[#E5C98B]/32 px-4 py-3 space-y-1">
                        <p class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#E5C98B]">
                            {{ $undangan->teksKustom('label_wanita', 'Putri Kedua dari') }}
                        </p>
                        <div class="flex items-center justify-center gap-2 px-10" aria-hidden="true">
                            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#E5C98B]/55"></span>
                            <span class="text-[8px] text-[#E5C98B]">&#10022;</span>
                            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#E5C98B]/55"></span>
                        </div>
                        <p class="text-xs sm:text-[13px] text-[#E7F0EB]/88 leading-relaxed">
                            {{ $undangan->nama_ayah_wanita }} &amp; {{ $undangan->nama_ibu_wanita }}
                        </p>
                    </div>
                @endif

                @if ($instagramWanita !== '')
                    <div data-gsap="mekar" data-gsap-delay="0.12" class="pt-1">
                        <a href="https://instagram.com/{{ $instagramWanita }}" target="_blank" rel="noopener"
                            class="emerald-tombol-emas inline-flex items-center gap-2 rounded-full px-5 py-2 text-[11px] font-bold tracking-wide transition active:scale-95">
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
    <div id="elegan-tanggal" data-kartu-tumpuk class="emerald-kartu-tumpuk bg-[#0E3127] overflow-hidden">
        @if ($fotoGaleriSlideshow->isNotEmpty())
            <div data-slideshow-emerald data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
                class="relative h-68 sm:h-76 w-full overflow-hidden bg-[#071D17]">
                @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
                    <img src="{{ $urlSlide }}"
                        alt="Momen Bahagia {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                        decoding="async"
                        class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-top"
                        :class="kelasSlide({{ $idxSlide }})">
                @endforeach
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
                    style="background: linear-gradient(180deg, rgba(14,49,39,0.72) 0%, rgba(14,49,39,0.12) 36%, rgba(14,49,39,0.44) 70%, #0E3127 100%);">
                </div>
            </div>
        @endif

        @if ($undangan->fiturAktif('hitung_mundur') && $isoTarget)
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
                class="relative bg-gradient-to-b from-[#0E3127] via-[#0B2A22] to-[#071D17] shadow-[0_-2px_0_0_#0E3127] px-5 pt-13 pb-28 text-center border-b border-[#E5C98B]/28 overflow-hidden">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                    style="background: radial-gradient(ellipse 72% 52% at 50% 42%, rgba(229,201,139,0.14) 0%, transparent 72%);">
                </div>

                <div class="relative z-10 max-w-md mx-auto space-y-5">
                    <div class="space-y-1.5">
                        <img src="{{ $asetEmerald['crest'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" data-gsap="turun" class="w-11 h-11 mx-auto object-contain opacity-95">
                        <p data-gsap="turun"
                            class="text-[10px] font-semibold uppercase tracking-[0.38em] text-[#E5C98B]">
                            Menuju Hari Bahagia</p>
                        <h2 data-gsap="naik" data-gsap-delay="0.06"
                            class="emerald-font-judul text-3xl sm:text-4xl font-bold tracking-wide text-white">
                            {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}</h2>
                        <p data-gsap="teks" data-gsap-delay="0.08"
                            class="text-[11px] font-medium uppercase tracking-[0.22em] text-[#F4E4BC]/84">
                            {{ $tanggalLengkap }}
                        </p>
                    </div>

                    <div class="grid grid-cols-4 gap-2.5 pt-1 panggung-3d">
                        @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                            <div data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                class="relative rounded-xl bg-[#133F33]/88 border border-[#E5C98B]/55 py-4 px-1 shadow-xl overflow-hidden">
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute inset-x-3 top-0 h-px bg-gradient-to-r from-transparent via-[#F7E8C3]/85 to-transparent"></span>
                                <div class="emerald-font-judul text-2xl sm:text-3xl font-bold text-[#F4E4BC] leading-none tabular-nums"
                                    x-text="{{ $var }}"
                                    x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                                    00</div>
                                <div class="mt-2 text-[9px] uppercase tracking-[0.22em] font-semibold text-[#E5C98B]">
                                    {{ $label }}</div>
                            </div>
                        @endforeach
                    </div>

                    <p data-gsap="teks" class="text-xs text-[#E7F0EB]/82 max-w-xs mx-auto leading-relaxed">
                        {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.') }}
                    </p>

                    @if ($googleCalUrl)
                        <div data-gsap="mekar" data-gsap-delay="0.10" class="pt-1">
                            <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                                class="emerald-tombol-emas inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs font-bold uppercase tracking-[0.18em] transition active:scale-95">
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
    <section id="elegan-acara" data-kartu-tumpuk data-layout-acara="emerald"
        class="emerald-kartu-tumpuk relative bg-[#F4F7F4] px-4 pt-14 pb-28 overflow-hidden text-[#0B2A22]">
        <div class="max-w-md mx-auto space-y-6">
            <div class="text-center space-y-1.5">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#1D5646]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#1D5646]">Waktu &amp; Tempat</p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#1D5646]"></span>
                </div>
                <h2 data-gsap="naik" data-gsap-delay="0.06"
                    class="emerald-font-judul text-3xl sm:text-[2.25rem] font-bold text-[#0B2A22]">
                    {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}</h2>
                <p data-gsap="teks" data-gsap-delay="0.08"
                    class="text-xs text-[#2F4D44]/80 max-w-xs mx-auto leading-relaxed">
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
                        class="relative rounded-[1.85rem] bg-white border border-[#B89348]/45 shadow-[0_24px_48px_-20px_rgba(11,42,34,0.24)] overflow-hidden kartu-3d">
                        <div
                            class="relative bg-gradient-to-b from-[#071D17] via-[#0F352A] to-[#154537] px-5 pt-6 pb-9 text-center text-[#F6F8F5] rounded-b-[2rem] border-b-2 border-[#E5C98B]/75 overflow-hidden">
                            <span aria-hidden="true"
                                class="pointer-events-none select-none absolute -left-1 -bottom-3 emerald-font-judul text-[5.2rem] font-bold leading-none text-[#E5C98B]/[0.08]">
                                {{ $nomorProsesi }}
                            </span>
                            <div class="relative z-10 space-y-1.5">
                                <div data-gsap="turun" class="flex justify-center">
                                    <span
                                        class="inline-flex items-center gap-2 rounded-full border border-[#E5C98B]/50 bg-[#061914]/55 px-3.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.28em] text-[#F4E4BC]">
                                        <span aria-hidden="true" class="text-[8px] text-[#E5C98B]">&#10022;</span>
                                        <span>Acara {{ $nomorProsesi }} &bull; {{ $hariProsesi }}</span>
                                        <span aria-hidden="true" class="text-[8px] text-[#E5C98B]">&#10022;</span>
                                    </span>
                                </div>
                                <h3 data-gsap="mekar" data-gsap-delay="0.05"
                                    class="emerald-font-judul text-[1.6rem] sm:text-[1.7rem] font-bold text-white leading-tight">
                                    {{ $acara->nama_acara }}
                                </h3>
                            </div>
                        </div>

                        <div data-gsap="mekar" class="relative z-20 -mt-5 flex justify-center">
                            <div
                                class="emerald-okta-lencana flex h-11 w-11 items-center justify-center bg-gradient-to-br from-[#F7E8C3] via-[#E5C98B] to-[#B89348] p-[2px] shadow-md">
                                <div
                                    class="emerald-okta-lencana flex h-full w-full items-center justify-center bg-[#0B2A22]">
                                    <span class="emerald-font-judul text-xs font-bold tracking-wider text-[#F4E4BC]">
                                        {{ $nomorProsesi }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="px-5 pt-4 pb-6 text-center space-y-4">
                            <div data-gsap="naik" data-gsap-delay="0.08"
                                class="rounded-2xl bg-[#F4F7F4] border border-[#C7AE76]/55 px-3.5 py-3.5">
                                <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-2.5">
                                    <div class="flex items-center justify-center gap-2 text-left min-w-0">
                                        <span
                                            class="emerald-font-judul text-[2.35rem] font-bold leading-none text-[#0F352A] tabular-nums shrink-0">
                                            {{ $acara->tanggal_acara->format('d') }}
                                        </span>
                                        <div class="leading-tight min-w-0">
                                            <p
                                                class="text-[10.5px] font-bold uppercase tracking-[0.12em] text-[#0B2A22] truncate">
                                                {{ $bulanProsesi }}
                                            </p>
                                            <p class="text-[11px] font-semibold tracking-[0.14em] text-[#9A7530]">
                                                {{ $acara->tanggal_acara->format('Y') }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex flex-col items-center gap-1 py-0.5" aria-hidden="true">
                                        <span class="h-3.5 w-px bg-gradient-to-b from-transparent to-[#C7AE76]"></span>
                                        <span class="text-[8px] text-[#9A7530]">&#10022;</span>
                                        <span class="h-3.5 w-px bg-gradient-to-t from-transparent to-[#C7AE76]"></span>
                                    </div>

                                    <div class="text-center leading-tight space-y-0.5 min-w-0">
                                        <p
                                            class="inline-flex items-center justify-center gap-1 text-[9px] font-bold uppercase tracking-[0.22em] text-[#9A7530]">
                                            <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="12" cy="12" r="9" />
                                                <path d="M12 7v5l3 2" />
                                            </svg>
                                            <span>Pukul</span>
                                        </p>
                                        <p class="text-[11.5px] sm:text-xs font-bold text-[#0B2A22] whitespace-nowrap">
                                            {{ \Illuminate\Support\Str::substr($acara->waktu_mulai, 0, 5) }} &ndash;
                                            {{ $waktuSelesaiTeks }}
                                            <span class="font-semibold text-[#1D5646]">{{ $acara->zona_waktu }}</span>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-1.5 px-1">
                                <div data-gsap="turun" class="flex justify-center">
                                    <span
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#0F352A]/10 border border-[#C7AE76]/70 text-[#0F352A]">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"
                                            aria-hidden="true">
                                            <path
                                                d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                        </svg>
                                    </span>
                                </div>
                                <p data-gsap="kiri" data-gsap-delay="0.11"
                                    class="emerald-font-judul text-lg sm:text-[19px] font-bold text-[#0B2A22] leading-snug">
                                    {{ $acara->nama_tempat }}
                                </p>
                                <p data-gsap="teks" data-gsap-delay="0.13"
                                    class="text-xs text-[#2F4D44]/80 leading-relaxed max-w-xs mx-auto">
                                    {{ $acara->alamat_lengkap }}
                                </p>
                            </div>

                            @if ($acara->link_maps)
                                <div data-gsap="mekar" data-gsap-delay="0.15" class="pt-1">
                                    <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                        class="emerald-tombol-zamrud inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-[11px] font-bold uppercase tracking-[0.16em] transition active:scale-95">
                                        <svg class="w-3.5 h-3.5 shrink-0 text-[#E5C98B]" viewBox="0 0 24 24"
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
        class="emerald-kartu-tumpuk relative bg-[#071D17] px-4 pt-12 pb-28 space-y-5 overflow-hidden">
        @if ($adaDressCode)
            <div data-section-dress-code="emerald"
                class="max-w-md mx-auto rounded-2xl bg-gradient-to-b from-[#133F33] to-[#0B2A22] border border-[#E5C98B]/45 p-6 text-center space-y-3.5 shadow-xl kartu-3d">
                <h3 data-gsap="naik" class="emerald-font-judul text-2xl sm:text-3xl font-bold text-[#F4E4BC]">Dress
                    Code</h3>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="text-xs sm:text-sm text-[#E7F0EB]/86 leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}</p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="flex flex-wrap items-center justify-center gap-3.5 pt-1">
                        @foreach ($dressCodeWarna as $hex)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.05, 2, '.', '') }}"
                                title="{{ $hex }}"
                                class="h-11 w-11 rounded-full ring-2 ring-[#F4E4BC]/80 border border-[#E5C98B]/65 shadow-md"
                                style="background-color: {{ $hex }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div
                class="max-w-md mx-auto rounded-2xl bg-gradient-to-b from-[#133F33] to-[#0B2A22] border border-[#E5C98B]/45 p-6 text-center space-y-3 shadow-xl kartu-3d efek-shimmer-kartu">
                <h3 data-gsap="naik" data-gsap-delay="0.05"
                    class="emerald-font-judul text-2xl sm:text-3xl font-bold text-[#F4E4BC]">Live Streaming</h3>
                <p data-gsap="teks" data-gsap-delay="0.09"
                    class="text-xs sm:text-sm text-[#E7F0EB]/86 leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.12" class="pt-1">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="emerald-tombol-emas inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-bold uppercase tracking-[0.18em] transition active:scale-95">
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
    <section data-kartu-tumpuk data-layout-cerita="emerald"
        class="emerald-kartu-tumpuk relative bg-[#0B2A22] px-4 pt-13 pb-28 overflow-hidden text-[#F6F8F5]">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 80% 48% at 50% 42%, rgba(229,201,139,0.10) 0%, transparent 72%);">
        </div>

        <div class="relative z-10 max-w-md mx-auto">
            <div data-scroll-scrub class="text-center mb-8 py-1 space-y-2">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5" aria-hidden="true">
                    <span class="h-px w-8 bg-gradient-to-r from-transparent to-[#E5C98B]/75"></span>
                    <span
                        class="emerald-okta-lencana inline-flex h-6 w-6 items-center justify-center bg-[#133F33] text-[10px] text-[#E5C98B] shadow-xs">&#10022;</span>
                    <span class="h-px w-8 bg-gradient-to-l from-transparent to-[#E5C98B]/75"></span>
                </div>
                <div data-gsap="kiri">
                    <div class="scroll-scrub-kiri flex items-center justify-center gap-2.5">
                        <span aria-hidden="true"
                            class="h-px w-8 bg-gradient-to-r from-transparent to-[#E5C98B]/75"></span>
                        <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#E5C98B]">Kisah Kami</p>
                        <span aria-hidden="true"
                            class="h-px w-8 bg-gradient-to-l from-transparent to-[#E5C98B]/75"></span>
                    </div>
                </div>
                <div data-gsap="kanan" data-gsap-delay="0.06">
                    <h2
                        class="scroll-scrub-kanan emerald-font-judul text-3xl sm:text-4xl font-bold tracking-wide text-white">
                        {{ $undangan->teksKustom('judul_cerita', 'Cerita Cinta') }}</h2>
                </div>
                <p data-gsap="teks" data-gsap-delay="0.09"
                    class="text-xs text-[#E7F0EB]/80 max-w-xs mx-auto leading-relaxed">
                    Lembaran perjalanan singkat yang merangkai pertemuan kami hingga melangkah ke pelaminan.
                </p>
            </div>

            <div data-pilar-mihrab class="relative pt-1 pb-2">
                <div data-pilar-rel aria-hidden="true"
                    class="pointer-events-none absolute top-9 bottom-16 left-1/2 -translate-x-1/2 w-6 z-0 flex justify-center">
                    <span
                        class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[7px] border-x border-[#E5C98B]/24"></span>
                    <span
                        class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[1.5px] bg-[#E5C98B]/26 rounded-full"></span>
                    <span data-pilar-isi
                        class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[2.5px] origin-top rounded-full bg-gradient-to-b from-[#FFF8E6] via-[#E5C98B] to-[#9B7732] shadow-[0_0_14px_rgba(229,201,139,0.82)]"
                        style="transform: scaleY(0);"></span>
                    <div data-pilar-cahaya
                        class="absolute left-1/2 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300"
                        style="top: 0%;">
                        <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#E5C98B]/70"></span>
                        <span
                            class="relative h-2.5 w-2.5 rounded-full bg-[#FFF8E6] border-2 border-[#B89348] shadow-[0_0_14px_rgba(247,232,195,0.95)]"></span>
                    </div>
                </div>

                <div class="relative z-10 flex flex-col items-center gap-3 mb-12">
                    <p
                        class="inline-flex items-center gap-2 rounded-full bg-[#133F33] border border-[#E5C98B]/52 px-4 py-1 text-[9px] font-bold uppercase tracking-[0.28em] text-[#F4E4BC] shadow-xs">
                        <span aria-hidden="true" class="text-[8px] text-[#E5C98B]">&#10022;</span>
                        <span>Awal Kisah Kami</span>
                        <span aria-hidden="true" class="text-[8px] text-[#E5C98B]">&#10022;</span>
                    </p>
                    <span aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#E5C98B] border-2 border-[#0B2A22] shadow-[0_0_0_4px_rgba(229,201,139,0.22)]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#071D17]"></span>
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
                                class="pilar-emerald-segel emerald-okta-lencana absolute -top-5 left-1/2 -translate-x-1/2 z-20 flex h-11 w-11 items-center justify-center bg-[#133F33] border border-[#E5C98B]/85 emerald-font-judul text-xs font-bold text-[#F4E4BC] shadow-md">
                                <span class="relative">{{ $labelRomawi }}</span>
                            </div>

                            <article data-pilar-kartu data-gsap="naik"
                                class="pilar-emerald-kartu group relative rounded-[1.6rem] bg-gradient-to-b from-[#143F33] via-[#0E3127] to-[#081F18] border border-[#E5C98B]/42 shadow-[0_24px_48px_-18px_rgba(3,14,11,0.88)] overflow-hidden kartu-3d">
                                <div
                                    class="relative flex items-center justify-between gap-2 bg-[#071D17]/75 px-5 pt-7 pb-3 border-b border-[#E5C98B]/28">
                                    <span
                                        class="inline-flex items-center gap-1.5 text-[9.5px] font-bold uppercase tracking-[0.26em] text-[#E5C98B]">
                                        <span aria-hidden="true" class="text-[8px] text-[#E5C98B]">&#10022;</span>
                                        <span>Bab {{ $labelRomawi }}</span>
                                    </span>
                                    @if (!empty($cerita['tanggal']))
                                        <span
                                            class="rounded-full border border-[#E5C98B]/42 bg-[#133F33]/80 px-3 py-0.5 text-[9.5px] font-semibold tracking-wider text-[#F4E4BC]">
                                            {{ $cerita['tanggal'] }}
                                        </span>
                                    @endif
                                </div>

                                @if ($urlFotoBab)
                                    <div class="relative z-10 p-3 pb-0">
                                        <button type="button"
                                            @click="bukaGaleri(@js($urlFotoBab), @js($cerita['judul'] ?? 'Cerita Cinta'))"
                                            class="relative block w-full overflow-hidden rounded-xl aspect-[16/10] bg-[#071D17] border border-[#E5C98B]/48 shadow-sm cursor-pointer">
                                            <img src="{{ $urlFotoBab }}"
                                                alt="{{ $cerita['judul'] ?? 'Cerita Cinta' }}" loading="lazy"
                                                decoding="async"
                                                class="pilar-potret-img w-full h-full object-cover object-center">
                                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                                style="background: linear-gradient(180deg, rgba(7,29,23,0.10) 0%, transparent 45%, rgba(7,29,23,0.42) 100%);">
                                            </div>
                                        </button>
                                    </div>
                                @endif

                                <div
                                    class="relative z-10 px-6 {{ $urlFotoBab ? 'pt-4 pb-6' : 'py-6' }} text-center space-y-2.5">
                                    <h3
                                        class="emerald-font-judul text-xl sm:text-[1.4rem] font-bold text-white leading-snug">
                                        {{ $cerita['judul'] ?? '' }}
                                    </h3>

                                    <div class="flex items-center justify-center gap-2.5 px-10" aria-hidden="true">
                                        <span
                                            class="h-px flex-1 bg-gradient-to-r from-transparent to-[#E5C98B]/65"></span>
                                        <span class="text-[9px] text-[#E5C98B]">&#10022;</span>
                                        <span
                                            class="h-px flex-1 bg-gradient-to-l from-transparent to-[#E5C98B]/65"></span>
                                    </div>

                                    <p
                                        class="text-xs sm:text-[13.5px] text-[#E7F0EB]/84 leading-[1.78] max-w-xs mx-auto">
                                        {{ $cerita['cerita'] ?? '' }}
                                    </p>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="relative z-10 mt-12 flex flex-col items-center gap-2.5 text-center">
                    <div data-pilar-akhir aria-hidden="true"
                        class="pilar-emerald-akhir emerald-okta-lencana flex h-11 w-11 items-center justify-center bg-[#133F33] border border-[#E5C98B]/80 text-[#F4E4BC] shadow-md">
                        <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                    <div class="space-y-0.5">
                        <p class="emerald-font-judul text-xs font-bold uppercase tracking-[0.28em] text-[#F4E4BC]">
                            Menuju Hari Bahagia
                        </p>
                        <p class="text-[11px] text-[#E5C98B]/78">
                            Awal perjalanan hidup bersama
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    <section id="elegan-galeri" data-kartu-tumpuk data-layout-galeri="emerald" data-galeri-reel-elegan="emerald"
        x-data="{
            modeGrid: false,
            indeksReel: 0,
            totalFoto: {{ $undangan->daftarGaleri->count() }},
            geserReel(arah) {
                const el = this.$refs.jalurReelEmerald;
                if (!el) return;
                const lebarKartu = el.firstElementChild ? el.firstElementChild.offsetWidth + 14 : 280;
                el.scrollBy({ left: arah * lebarKartu, behavior: 'smooth' });
            },
            perbaruiIndeksReel() {
                const el = this.$refs.jalurReelEmerald;
                if (!el || !el.firstElementChild) return;
                const lebar = el.firstElementChild.offsetWidth + 14;
                this.indeksReel = Math.min(this.totalFoto - 1, Math.max(0, Math.round(el.scrollLeft / Math.max(1, lebar))));
            }
        }"
        class="emerald-kartu-tumpuk relative bg-[#F4F7F4] px-4 pt-13 pb-28 overflow-hidden text-[#0B2A22]">
        <div class="max-w-md mx-auto mb-6 flex items-end justify-between gap-3">
            <div class="text-left min-w-0">
                <h2 data-gsap="naik"
                    class="emerald-font-judul text-3xl sm:text-[2.25rem] font-bold tracking-wide text-[#0B2A22]">
                    {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}</h2>
                <p data-gsap="teks" data-gsap-delay="0.05"
                    class="mt-0.5 text-[10px] font-bold uppercase tracking-[0.34em] text-[#1D5646]">
                    {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</p>
            </div>

            <button type="button" @click="modeGrid = !modeGrid; window.SesiTemuSinema?.refresh(100)"
                class="shrink-0 rounded-full border border-[#1D5646]/45 bg-white px-3.5 py-1.5 text-[10px] font-bold uppercase tracking-[0.16em] text-[#0B2A22] hover:bg-[#0B2A22] hover:text-[#F4E4BC] transition cursor-pointer"
                x-text="modeGrid ? 'Mode Geser' : 'Lihat Semua'">Lihat Semua</button>
        </div>

        <div x-show="!modeGrid" class="max-w-md mx-auto space-y-4">
            <div x-ref="jalurReelEmerald" @scroll.passive="perbaruiIndeksReel()" data-horizontal-editorial
                class="flex items-stretch gap-3 overflow-x-auto snap-x snap-mandatory no-scrollbar pb-1 cursor-grab">
                @foreach ($undangan->daftarGaleri as $galeri)
                    <button type="button"
                        @click="bukaGaleri(@js($galeri->urlFoto()), @js($galeri->keterangan))"
                        class="group relative w-[78%] sm:w-[74%] shrink-0 snap-center aspect-[4/5] overflow-hidden rounded-xl border border-[#C7AE76]/65 bg-[#0B2A22] shadow-lg cursor-pointer">
                        <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri' }}"
                            loading="lazy" decoding="async"
                            class="block w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#071D17]/85 via-transparent to-transparent">
                        </div>
                        <span
                            class="pointer-events-none absolute top-3 left-3 rounded-full bg-[#071D17]/78 backdrop-blur-xs border border-[#E5C98B]/50 px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.22em] text-[#F4E4BC]">
                            {{ sprintf('%02d', $loop->iteration) }} / {{ sprintf('%02d', $loop->count) }}
                        </span>
                        @if ($galeri->keterangan)
                            <span
                                class="pointer-events-none absolute inset-x-0 bottom-0 p-3.5 text-left font-serif text-xs sm:text-sm font-medium text-[#F6F8F5] truncate">
                                {{ $galeri->keterangan }}
                            </span>
                        @endif
                    </button>
                @endforeach
            </div>

            <div class="flex items-center justify-between gap-3 pt-1">
                <button type="button" @click="geserReel(-1)" aria-label="Foto sebelumnya"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#1D5646]/45 bg-white text-[#0B2A22] hover:bg-[#0B2A22] hover:text-[#F4E4BC] transition cursor-pointer">&larr;</button>
                <div class="flex-1 h-1 rounded-full bg-[#0B2A22]/15 overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-[#1D5646] to-[#0B2A22] transition-all duration-300"
                        :style="'width: ' + (((indeksReel + 1) / Math.max(1, totalFoto)) * 100) + '%'"></div>
                </div>
                <button type="button" @click="geserReel(1)" aria-label="Foto berikutnya"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-[#1D5646]/45 bg-white text-[#0B2A22] hover:bg-[#0B2A22] hover:text-[#F4E4BC] transition cursor-pointer">&rarr;</button>
            </div>
        </div>

        <div x-show="modeGrid" x-cloak x-transition.opacity.duration.250ms
            class="max-w-md mx-auto grid grid-cols-2 items-stretch gap-2.5">
            @foreach ($undangan->daftarGaleri as $galeri)
                @php
                    $kelasTile = \App\Support\DataTemaUndangan::kelasGridGaleri($loop->index, $loop->count, 'artdeco');
                @endphp
                <button type="button" @click="bukaGaleri(@js($galeri->urlFoto()), @js($galeri->keterangan))"
                    class="group relative block w-full overflow-hidden rounded-xl border border-[#C7AE76]/60 bg-[#0B2A22] shadow-md cursor-pointer kartu-3d {{ $kelasTile }}">
                    <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri' }}" loading="lazy"
                        decoding="async"
                        class="block w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                    @if ($galeri->keterangan)
                        <span
                            class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#071D17]/88 via-[#071D17]/35 to-transparent px-3 py-2 text-left text-[10.5px] font-medium text-[#F6F8F5] opacity-0 group-hover:opacity-100 transition duration-300">
                            {{ $galeri->keterangan }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>
    </section>
@endif

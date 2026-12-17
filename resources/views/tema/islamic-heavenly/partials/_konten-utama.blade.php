<section data-layout-mempelai="celestial"
    class="relative -mt-px bg-[#091322] bg-gradient-to-b from-[#0A1526] via-[#091322] to-[#08101E] celestial-pola-bintang px-5 pt-6 pb-14 overflow-hidden">
    <div class="relative z-10 max-w-md mx-auto space-y-8">
        <div class="text-center space-y-2.5 px-2">
            <div data-gsap="turun" class="inline-flex items-center justify-center gap-2.5">
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#D9B664]/70"></span>
                <svg aria-hidden="true" viewBox="0 0 20 20" class="w-4 h-4 text-[#F3E5AB]" fill="currentColor">
                    <path d="M10 1l2.1 6.9L19 10l-6.9 2.1L10 19l-2.1-6.9L1 10l6.9-2.1L10 1z" />
                </svg>
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#D9B664]/70"></span>
            </div>
            <p data-gsap="mekar" class="text-[9.5px] font-bold uppercase tracking-[0.36em] text-[#D9B664]">
                Bismillahirrahmanirrahim
            </p>
            <h2 data-gsap="naik" class="font-serif text-[2rem] sm:text-[2.2rem] font-semibold leading-tight text-white">
                {{ $undangan->teksKustom('judul_mempelai', 'Mempelai Berbahagia') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs sm:text-[13px] text-[#E6EEF8]/76 max-w-xs mx-auto leading-relaxed">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan akad nikah & walimatul ursy putra-putri kami:') }}
            </p>
        </div>

        @php
            $daftarMempelaiCelestial = [
                [
                    'nomor' => '01',
                    'gelarArab' => "Al-\u{2018}Aris",
                    'peran' => 'Mempelai Pria',
                    'foto' => !$tanpaFoto ? $undangan->urlFotoPria() : null,
                    'inisial' => $undangan->inisialPria(),
                    'panggilan' => $undangan->nama_panggilan_pria,
                    'lengkap' => $undangan->nama_lengkap_pria,
                    'labelOrtu' => $undangan->teksKustom('label_pria', 'Putra Pertama dari'),
                    'ayah' => $undangan->nama_ayah_pria,
                    'ibu' => $undangan->nama_ibu_pria,
                    'instagram' => $instagramPria,
                    'gsapNama' => 'kiri',
                ],
                [
                    'nomor' => '02',
                    'gelarArab' => "Al-\u{2018}Arus",
                    'peran' => 'Mempelai Wanita',
                    'foto' => !$tanpaFoto ? $undangan->urlFotoWanita() : null,
                    'inisial' => $undangan->inisialWanita(),
                    'panggilan' => $undangan->nama_panggilan_wanita,
                    'lengkap' => $undangan->nama_lengkap_wanita,
                    'labelOrtu' => $undangan->teksKustom('label_wanita', 'Putri Kedua dari'),
                    'ayah' => $undangan->nama_ayah_wanita,
                    'ibu' => $undangan->nama_ibu_wanita,
                    'instagram' => $instagramWanita,
                    'gsapNama' => 'kanan',
                ],
            ];
        @endphp

        @foreach ($daftarMempelaiCelestial as $m)
            <article
                class="group relative rounded-[2rem] bg-gradient-to-b from-[#132642] via-[#0C192E] to-[#07101E] border border-[#D9B664]/70 shadow-[0_28px_58px_-16px_rgba(0,0,0,0.9)] overflow-hidden kartu-3d">
                {{-- Siluet Langit Malam Masjid + Pendar Cahaya Emas + Bingkai Filigree Dalam --}}
                <img src="{{ $asetCelestial['latarHeroPolos'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async"
                    class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.14] mix-blend-screen scale-105">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                    style="background: radial-gradient(ellipse 80% 48% at 50% 34%, rgba(217,182,100,0.2) 0%, rgba(19,36,56,0.06) 52%, rgba(6,13,24,0.72) 100%);">
                </div>
                <span aria-hidden="true"
                    class="pointer-events-none absolute inset-2 rounded-[1.55rem] border border-[#D9B664]/30 z-10"></span>

                {{-- Ukiran Spandrel Bintang Celestial di Sudut Atas & Bawah --}}
                <svg aria-hidden="true" viewBox="0 0 72 72"
                    class="pointer-events-none absolute top-2 left-2 w-13 h-13 text-[#E5C474]/58 z-10" fill="none"
                    stroke="currentColor" stroke-width="1.15">
                    <path d="M2 58 V12 Q2 2 12 2 H58" />
                    <path d="M9 44 C12 24 24 12 44 9" stroke-dasharray="2 3" />
                </svg>
                <svg aria-hidden="true" viewBox="0 0 72 72"
                    class="pointer-events-none absolute top-2 right-2 w-13 h-13 text-[#E5C474]/58 -scale-x-100 z-10"
                    fill="none" stroke="currentColor" stroke-width="1.15">
                    <path d="M2 58 V12 Q2 2 12 2 H58" />
                    <path d="M9 44 C12 24 24 12 44 9" stroke-dasharray="2 3" />
                </svg>
                <svg aria-hidden="true" viewBox="0 0 40 40"
                    class="pointer-events-none absolute bottom-3 left-3 w-7 h-7 text-[#D9B664]/55 z-10" fill="none"
                    stroke="currentColor" stroke-width="1.15">
                    <path d="M2 16 V34 Q2 38 6 38 H24 M6 28 Q12 28 12 34" />
                </svg>
                <svg aria-hidden="true" viewBox="0 0 40 40"
                    class="pointer-events-none absolute bottom-3 right-3 w-7 h-7 text-[#D9B664]/55 -scale-x-100 z-10"
                    fill="none" stroke="currentColor" stroke-width="1.15">
                    <path d="M2 16 V34 Q2 38 6 38 H24 M6 28 Q12 28 12 34" />
                </svg>

                {{-- Lentera Fanous Emas Asli Menggantung di Kiri & Kanan Atas --}}
                <img src="{{ $asetCelestial['lentera'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async"
                    class="pointer-events-none absolute -top-1 left-0.5 w-12 sm:w-13 opacity-92 celestial-lentera-kiri z-20 drop-shadow-[0_6px_14px_rgba(0,0,0,0.65)]">
                <img src="{{ $asetCelestial['lentera'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async"
                    class="pointer-events-none absolute -top-1 right-0.5 w-12 sm:w-13 opacity-92 celestial-lentera-kanan z-20 drop-shadow-[0_6px_14px_rgba(0,0,0,0.65)]">

                <div class="relative z-20 px-6 pt-6 pb-7 text-center">
                    {{-- Tajuk Nomor & Gelar Islami --}}
                    <div class="mb-4 flex items-center justify-center gap-2">
                        <span aria-hidden="true" class="h-px w-6 bg-gradient-to-r from-transparent to-[#D9B664]/80"></span>
                        <span aria-hidden="true" class="text-[8px] text-[#F3E5AB]">&#10022;</span>
                        <span class="text-[8.5px] font-bold uppercase tracking-[0.34em] text-[#F3E5AB]/92">
                            {{ $m['nomor'] }} &middot; {{ $m['gelarArab'] }}
                        </span>
                        <span aria-hidden="true" class="text-[8px] text-[#F3E5AB]">&#10022;</span>
                        <span aria-hidden="true" class="h-px w-6 bg-gradient-to-l from-transparent to-[#D9B664]/80"></span>
                    </div>

                    {{-- Kubah Mihrab Malam Tegak Berbingkai Emas + Finial Sabit & Bintang --}}
                    <div data-gsap="potret" class="relative mx-auto flex flex-col items-center">
                        @if ($m['foto'])
                            <div class="relative">
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute -inset-2.5 rounded-t-[10rem] rounded-b-[1.7rem] border border-dashed border-[#D9B664]/42"></span>

                                {{-- Finial Bulan Sabit Emas di Puncak Kubah --}}
                                <div class="relative z-20 -mb-4 flex justify-center">
                                    <span
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#091322] border border-[#E5C474]/85 text-[#F3E5AB] shadow-[0_6px_16px_rgba(0,0,0,0.85)]">
                                        <svg aria-hidden="true" viewBox="0 0 24 24" class="w-4 h-4" fill="currentColor">
                                            <path
                                                d="M14.7 3.2a8.4 8.4 0 1 0 6.1 14.1 7.1 7.1 0 0 1-9.3-9.3 8.3 8.3 0 0 1 3.2-4.8Z" />
                                            <path
                                                d="M18.4 5.2l.55 1.45 1.45.55-1.45.55-.55 1.45-.55-1.45-1.45-.55 1.45-.55.55-1.45Z" />
                                        </svg>
                                    </span>
                                </div>

                                <div
                                    class="p-[3px] rounded-t-[9.5rem] rounded-b-[1.45rem] bg-gradient-to-b from-[#F5E6B8] via-[#D9B664] to-[#7D5E26] shadow-[0_22px_42px_-10px_rgba(0,0,0,0.88)]">
                                    <div
                                        class="relative w-54 sm:w-58 aspect-[4/4.65] rounded-t-[9.2rem] rounded-b-[1.25rem] overflow-hidden bg-[#081220]">
                                        <img src="{{ $m['foto'] }}" alt="{{ $m['lengkap'] }}" loading="lazy"
                                            decoding="async"
                                            class="w-full h-full object-cover object-top scale-[1.01] group-hover:scale-[1.05] transition duration-700">
                                        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-14"
                                            style="background: linear-gradient(180deg, transparent 0%, rgba(7,16,30,0.68) 100%);">
                                        </div>
                                        <span aria-hidden="true"
                                            class="pointer-events-none absolute inset-1.5 rounded-t-[8.8rem] rounded-b-[1rem] border border-[#F5E6B8]/38"></span>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="relative h-32 w-32 my-3 flex items-center justify-center">
                                <span aria-hidden="true"
                                    class="absolute inset-0 rounded-full border border-dashed border-[#D9B664]/65 animasi-orbit"></span>
                                <span aria-hidden="true"
                                    class="absolute inset-2.5 rounded-full bg-gradient-to-b from-[#162C4A] to-[#081220] border border-[#E5C474]/75 shadow-lg"></span>
                                <div class="relative z-10 text-center">
                                    <span
                                        class="block text-[8px] uppercase tracking-[0.28em] text-[#D9B664]">{{ $m['gelarArab'] }}</span>
                                    <span
                                        class="font-serif text-4xl font-bold text-[#F5E6B8] leading-none">{{ $m['inisial'] }}</span>
                                </div>
                            </div>
                        @endif

                        {{-- Lencana Emas Peran Mempelai Mengapung di Dasar Kubah --}}
                        <div data-gsap="mekar" class="relative z-30 {{ $m['foto'] ? '-mt-4' : 'mt-3' }} flex items-center justify-center gap-2.5 w-full">
                            <span aria-hidden="true"
                                class="h-px w-8 bg-gradient-to-r from-transparent to-[#D9B664]/75"></span>
                            <span
                                class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#CFA756] via-[#F2DC9B] to-[#CFA756] px-4.5 py-1 text-[10px] font-bold uppercase tracking-[0.26em] text-[#091322] border border-[#FFF7DC]/80 ring-2 ring-[#0C192E] shadow-[0_10px_22px_-6px_rgba(0,0,0,0.85)] whitespace-nowrap">
                                <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#091322]"></span>
                                <span>{{ $m['peran'] }}</span>
                                <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#091322]"></span>
                            </span>
                            <span aria-hidden="true"
                                class="h-px w-8 bg-gradient-to-l from-transparent to-[#D9B664]/75"></span>
                        </div>
                    </div>

                    {{-- Biodata Mempelai Terpusat Bergaya Celestial --}}
                    <div class="pt-4 space-y-2.5">
                        <div class="space-y-1">
                            <h3 data-gsap="{{ $m['gsapNama'] }}"
                                class="font-kaligrafi text-[2.95rem] sm:text-[3.2rem] leading-[1.04] text-[#F5E6B8] drop-shadow-[0_4px_14px_rgba(0,0,0,0.65)]">
                                {{ $m['panggilan'] }}
                            </h3>
                            <p data-gsap="teks" data-gsap-delay="0.06"
                                class="font-serif text-[1.02rem] sm:text-[1.1rem] font-semibold tracking-wide text-white">
                                {{ $m['lengkap'] }}
                            </p>
                        </div>

                        @if ($m['ayah'] || $m['ibu'])
                            <div data-gsap="teks" data-gsap-delay="0.08"
                                class="relative mx-auto max-w-[292px] rounded-2xl bg-[#07101E]/78 border border-[#D9B664]/45 px-4 py-3 space-y-1 shadow-inner">
                                <span aria-hidden="true"
                                    class="absolute top-1.5 left-1.5 h-1 w-1 rotate-45 bg-[#E5C474]/85"></span>
                                <span aria-hidden="true"
                                    class="absolute top-1.5 right-1.5 h-1 w-1 rotate-45 bg-[#E5C474]/85"></span>
                                <span aria-hidden="true"
                                    class="absolute bottom-1.5 left-1.5 h-1 w-1 rotate-45 bg-[#E5C474]/85"></span>
                                <span aria-hidden="true"
                                    class="absolute bottom-1.5 right-1.5 h-1 w-1 rotate-45 bg-[#E5C474]/85"></span>
                                <p class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#D9B664]">
                                    {{ $m['labelOrtu'] }}
                                </p>
                                <p class="text-xs sm:text-[13px] text-[#E6EEF8]/88 leading-relaxed">
                                    {{ $m['ayah'] }} &amp; {{ $m['ibu'] }}
                                </p>
                            </div>
                        @endif

                        @if ($m['instagram'] !== '')
                            <div data-gsap="mekar" data-gsap-delay="0.10" class="pt-1">
                                <a href="https://instagram.com/{{ $m['instagram'] }}" target="_blank" rel="noopener"
                                    class="celestial-tombol-safir inline-flex items-center gap-2 rounded-full px-5 py-1.5 text-[11px] font-semibold tracking-wide transition active:scale-95">
                                    <svg class="w-3.5 h-3.5 text-[#F3E5AB] shrink-0" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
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
                <div class="flex items-center justify-center gap-4 px-4 py-1" aria-hidden="true">
                    <span data-gsap="garis"
                        class="h-px flex-1 max-w-[82px] bg-gradient-to-r from-transparent via-[#D9B664]/55 to-[#D9B664]/90"></span>
                    <div data-gsap="mekar" class="relative flex h-14 w-14 items-center justify-center">
                        <span
                            class="absolute inset-0 rounded-full border border-dashed border-[#D9B664]/70 animasi-orbit"></span>
                        <span
                            class="absolute inset-1.5 rounded-full bg-gradient-to-b from-[#152B4A] to-[#081220] border border-[#E5C474]/80 shadow-[0_0_18px_rgba(217,182,100,0.3)]"></span>
                        <span class="relative z-10 font-kaligrafi text-3xl text-[#F5E6B8] leading-none pt-0.5">&amp;</span>
                    </div>
                    <span data-gsap="garis"
                        class="h-px flex-1 max-w-[82px] bg-gradient-to-l from-transparent via-[#D9B664]/55 to-[#D9B664]/90"></span>
                </div>
            @endif
        @endforeach




    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    <div data-slideshow-heavenly data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
        class="relative h-64 sm:h-72 w-full overflow-hidden bg-[#060E1B]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Momen Bahagia {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                decoding="async" class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-top"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, rgba(8,16,30,0.82) 0%, rgba(8,16,30,0.12) 34%, rgba(8,16,30,0.28) 68%, #07101E 100%);">
        </div>
    </div>
@endif

@if ($undangan->fiturAktif('hitung_mundur') && $isoTarget)
    <section data-layout-countdown="celestial" x-data="{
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
        class="relative bg-gradient-to-b from-[#07101E] via-[#091322] to-[#0B1728] shadow-[0_-2px_0_0_#07101E] pt-14 pb-0 text-center overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 70% 50% at 50% 42%, rgba(217,182,100,0.12) 0%, transparent 70%);">
        </div>

        <div class="relative z-10 max-w-md mx-auto px-5 pb-7 space-y-6">
            <div data-gsap="naik" class="space-y-1.5">
                <p class="text-[9.5px] font-bold uppercase tracking-[0.38em] text-[#D9B664]">Menuju Hari Bahagia</p>
                <h2 class="font-kaligrafi text-5xl text-white leading-tight">
                    {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}</h2>
                <p class="text-[10.5px] font-medium uppercase tracking-[0.26em] text-[#F3E5AB]/80 pt-0.5">
                    {{ $tanggalLengkap }}
                </p>
            </div>

            <div data-gsap="mekar"
                class="relative rounded-2xl bg-gradient-to-b from-[#13253E]/88 to-[#0B1729]/95 border border-[#D9B664]/45 px-2 py-5 shadow-[0_20px_44px_-16px_rgba(0,0,0,0.85)] overflow-hidden">
                <span aria-hidden="true"
                    class="pointer-events-none absolute inset-x-8 top-0 h-px bg-gradient-to-r from-transparent via-[#F3E5AB]/70 to-transparent"></span>

                <div class="grid grid-cols-4 divide-x divide-[#D9B664]/25">
                    @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                        <div class="px-1.5 py-1">
                            <div class="font-serif text-[1.75rem] sm:text-[2.05rem] font-semibold leading-none text-[#F3E5AB] tabular-nums"
                                x-text="{{ $var }}"
                                x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                                00</div>
                            <div class="mt-2 text-[8.5px] uppercase tracking-[0.24em] font-semibold text-[#E6EEF8]/65">
                                {{ $label }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <p data-gsap="teks" class="text-xs text-[#E6EEF8]/76 max-w-xs mx-auto leading-relaxed">
                {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Merupakan kehormatan dan keberkahan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.') }}
            </p>

            @if ($googleCalUrl)
                <div data-gsap="mekar" data-gsap-delay="0.08">
                    <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                        class="celestial-tombol-emas inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs font-semibold uppercase tracking-[0.16em] transition active:scale-95">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="18" height="18" x="3" y="4" rx="2" />
                            <path d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                        <span>Simpan ke Kalender</span>
                    </a>
                </div>
            @endif
        </div>

        {{-- Perbatasan Lengkungan Mihrab Celestial & Bintang Emas Membuka Rangkaian Acara --}}
        <div aria-hidden="true" class="relative z-20 w-full leading-none -mb-px mt-1">
            <svg viewBox="0 0 460 72" preserveAspectRatio="none" class="block w-full h-[54px] sm:h-[62px]">
                <path
                    d="M 0,72 L 0,56 C 42,56 64,40 96,40 C 128,40 148,54 176,54 C 194,32 212,20 230,8 C 248,20 266,32 284,54 C 312,54 332,40 364,40 C 396,40 418,56 460,56 L 460,72 Z"
                    fill="#D9B664" fill-opacity="0.14" />
                <path
                    d="M 0,74 L 0,62 C 36,62 56,50 88,50 C 120,50 144,60 172,58 C 190,40 210,28 230,15 C 250,28 270,40 288,58 C 316,60 340,50 372,50 C 404,50 424,62 460,62 L 460,74 Z"
                    fill="#091322" />
                <path
                    d="M 0,62 C 36,62 56,50 88,50 C 120,50 144,60 172,58 C 190,40 210,28 230,15 C 250,28 270,40 288,58 C 316,60 340,50 372,50 C 404,50 424,62 460,62"
                    fill="none" stroke="#D9B664" stroke-width="1.5" stroke-opacity="0.72" stroke-linecap="round" />
                <path d="M 230,4 L 232.1,9.5 L 237.5,11.5 L 232.1,13.5 L 230,19 L 227.9,13.5 L 222.5,11.5 L 227.9,9.5 Z"
                    fill="#F5E6B8" />
                <circle cx="88" cy="43" r="1.6" fill="#F3E5AB" opacity="0.85" />
                <circle cx="372" cy="43" r="1.6" fill="#F3E5AB" opacity="0.85" />
            </svg>
        </div>
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    <section data-layout-acara="celestial"
        class="relative -mt-px bg-[#091322] bg-gradient-to-b from-[#0B1728] via-[#091322] to-[#08101E] celestial-pola-bintang px-5 pt-6 pb-14 overflow-hidden">
        <div class="relative z-10 max-w-md mx-auto space-y-7">
            <div class="text-center space-y-2">
                <div data-gsap="mekar" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true"
                        class="h-px w-8 bg-gradient-to-r from-transparent to-[#D9B664]/70"></span>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.36em] text-[#D9B664]">InsyaAllah
                        Dilaksanakan Pada</p>
                    <span aria-hidden="true"
                        class="h-px w-8 bg-gradient-to-l from-transparent to-[#D9B664]/70"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-serif text-[2rem] sm:text-[2.15rem] font-semibold leading-tight text-white">
                    {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}
                </h2>
            </div>

            <div class="space-y-7">
                @foreach ($undangan->daftarAcara as $acara)
                    @php
                        $nomorAcara = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                    @endphp
                    <article
                        class="relative rounded-t-[6.6rem] rounded-b-[1.9rem] bg-gradient-to-b from-[#152B4A] via-[#0D1C33] to-[#07101E] border border-[#D9B664]/75 text-center shadow-[0_26px_56px_-18px_rgba(0,0,0,0.9)] overflow-hidden kartu-3d">
                        {{-- Tekstur Langit Masjid & Kisi Bintang Ottoman --}}
                        <img src="{{ $asetCelestial['latarHeroPolos'] }}" alt="" aria-hidden="true"
                            class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center opacity-[0.16] mix-blend-screen">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                            style="background: radial-gradient(ellipse 76% 48% at 50% 6%, rgba(243,229,171,0.18) 0%, rgba(13,28,51,0.22) 52%, rgba(7,16,30,0.78) 100%);">
                        </div>
                        <svg aria-hidden="true" viewBox="0 0 360 440" preserveAspectRatio="none"
                            class="pointer-events-none absolute inset-0 h-full w-full text-[#F3E5AB] opacity-[0.07]">
                            <defs>
                                <pattern id="celestialAcaraLattice-{{ $loop->iteration }}" width="44"
                                    height="44" patternUnits="userSpaceOnUse">
                                    <path d="M22 0 L44 22 L22 44 L0 22 Z" fill="none" stroke="currentColor"
                                        stroke-width="0.65" />
                                    <circle cx="22" cy="22" r="2.6" fill="none" stroke="currentColor"
                                        stroke-width="0.55" />
                                </pattern>
                            </defs>
                            <rect width="360" height="440"
                                fill="url(#celestialAcaraLattice-{{ $loop->iteration }})" />
                        </svg>

                        {{-- Bingkai Mihrab Emas Bagian Dalam --}}
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-2 rounded-t-[6rem] rounded-b-[1.45rem] border border-[#D9B664]/35"></span>

                        {{-- Sepasang Lentera Fanous Gantung Kiri & Kanan --}}
                        <img src="{{ $asetCelestial['lentera'] }}" alt="" aria-hidden="true"
                            class="pointer-events-none absolute top-2 left-10 sm:left-12 w-11 sm:w-12 opacity-90 drop-shadow-[0_6px_14px_rgba(243,229,171,0.38)] celestial-lentera-ayun">
                        <img src="{{ $asetCelestial['lentera'] }}" alt="" aria-hidden="true"
                            class="pointer-events-none absolute top-0.5 right-10 sm:right-12 w-10 sm:w-11 opacity-85 drop-shadow-[0_6px_14px_rgba(243,229,171,0.34)] celestial-lentera-ayun"
                            style="animation-delay: 1.5s;">

                        {{-- Kepala Mihrab: Sabit, Nomor Acara & Judul --}}
                        <div class="relative z-10 pt-8 pb-4 px-5 space-y-2.5">
                            <div data-gsap="turun"
                                class="mx-auto inline-flex h-11 w-11 items-center justify-center rounded-full bg-[#091527]/90 border border-[#E5C474]/75 shadow-[0_0_22px_rgba(217,182,100,0.28)]">
                                <svg class="w-5 h-5 text-[#F3E5AB]" viewBox="0 0 24 24" fill="currentColor"
                                    aria-hidden="true">
                                    <path
                                        d="M14.8 3.2A8.6 8.6 0 1 0 20.8 17a7.1 7.1 0 0 1-6-13.8Zm2.9 3.6.7 1.7 1.8.2-1.4 1.2.4 1.8-1.5-.9-1.5.9.4-1.8-1.4-1.2 1.8-.2.7-1.7Z" />
                                </svg>
                            </div>

                            <div data-gsap="teks" class="flex items-center justify-center gap-2">
                                <span class="h-px w-6 bg-gradient-to-r from-transparent to-[#D9B664]/80"></span>
                                <span
                                    class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#E5C474]">
                                    &#10022; Acara {{ $nomorAcara }} &#10022;
                                </span>
                                <span class="h-px w-6 bg-gradient-to-l from-transparent to-[#D9B664]/80"></span>
                            </div>

                            <h3 data-gsap="mekar" data-gsap-delay="0.06"
                                class="font-serif text-[1.48rem] sm:text-[1.7rem] font-semibold leading-snug text-white px-4 drop-shadow-[0_2px_12px_rgba(0,0,0,0.6)]">
                                {{ $acara->nama_acara }}
                            </h3>

                            {{-- Filigri Kubah Masjid Emas --}}
                            <svg aria-hidden="true" viewBox="0 0 220 20"
                                class="mx-auto w-44 text-[#E5C474]/85 pt-0.5" fill="none">
                                <line x1="8" y1="13" x2="78" y2="13" stroke="currentColor"
                                    stroke-opacity="0.45" stroke-width="0.9" />
                                <line x1="142" y1="13" x2="212" y2="13" stroke="currentColor"
                                    stroke-opacity="0.45" stroke-width="0.9" />
                                <path d="M84 15 Q98 15 110 3 Q122 15 136 15" stroke="currentColor"
                                    stroke-width="1.25" />
                                <path d="M96 15 Q104 14 110 8 Q116 14 124 15" stroke="currentColor"
                                    stroke-opacity="0.55" stroke-width="0.9" />
                                <circle cx="110" cy="13" r="2" fill="#F3E5AB" />
                                <rect x="77" y="11.2" width="3.6" height="3.6" transform="rotate(45 78.8 13)"
                                    fill="currentColor" />
                                <rect x="139.4" y="11.2" width="3.6" height="3.6"
                                    transform="rotate(45 141.2 13)" fill="currentColor" />
                            </svg>
                        </div>

                        {{-- Plakat Tanggal & Waktu Langit Malam --}}
                        <div class="relative z-10 px-4 sm:px-5">
                            <div
                                class="relative rounded-2xl bg-[#07101E]/82 backdrop-blur-sm border border-[#D9B664]/48 px-3.5 py-3.5 shadow-[inset_0_1px_0_rgba(243,229,171,0.14)]">
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute top-1.5 left-1.5 h-1.5 w-1.5 rotate-45 bg-[#D9B664]/70"></span>
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute top-1.5 right-1.5 h-1.5 w-1.5 rotate-45 bg-[#D9B664]/70"></span>
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute bottom-1.5 left-1.5 h-1.5 w-1.5 rotate-45 bg-[#D9B664]/70"></span>
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute bottom-1.5 right-1.5 h-1.5 w-1.5 rotate-45 bg-[#D9B664]/70"></span>

                                <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-2">
                                    <div data-gsap="kiri" class="border-r border-[#D9B664]/30 pr-2 space-y-0.5">
                                        <p class="text-[8.5px] font-bold uppercase tracking-[0.26em] text-[#D9B664]">
                                            Hari
                                        </p>
                                        <p
                                            class="font-serif text-sm sm:text-[15px] font-semibold text-white whitespace-nowrap">
                                            {{ $acara->tanggal_acara->locale('id')->translatedFormat('l') }}
                                        </p>
                                    </div>

                                    <div data-gsap="mekar" data-gsap-delay="0.05"
                                        class="px-1.5 flex items-center justify-center">
                                        <div
                                            class="relative h-12 w-12 rounded-full bg-gradient-to-b from-[#1B355B] to-[#091527] border border-[#E5C474]/85 ring-4 ring-[#D9B664]/15 flex items-center justify-center shadow-[0_0_18px_rgba(217,182,100,0.22)]">
                                            <span
                                                class="font-serif text-[1.4rem] font-bold text-[#F3E5AB] leading-none tabular-nums">
                                                {{ $acara->tanggal_acara->format('d') }}
                                            </span>
                                        </div>
                                    </div>

                                    <div data-gsap="kanan" class="border-l border-[#D9B664]/30 pl-2 space-y-0.5">
                                        <p class="text-[8.5px] font-bold uppercase tracking-[0.26em] text-[#D9B664]">
                                            Bulan
                                        </p>
                                        <p
                                            class="font-serif text-sm sm:text-[15px] font-semibold uppercase text-white whitespace-nowrap">
                                            {{ $acara->tanggal_acara->locale('id')->translatedFormat('M Y') }}
                                        </p>
                                    </div>
                                </div>

                                <div data-gsap="naik" data-gsap-delay="0.06"
                                    class="mt-3 pt-2.5 border-t border-dashed border-[#D9B664]/35 flex justify-center">
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full bg-[#D9B664]/14 border border-[#D9B664]/45 px-3.5 py-1 text-[11px] font-semibold tracking-[0.04em] text-[#F3E5AB] whitespace-nowrap">
                                        <svg class="w-3.5 h-3.5 text-[#E5C474] shrink-0" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="1.9"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9" />
                                            <path d="M12 7v5l3 2" />
                                        </svg>
                                        <span>
                                            {{ \Illuminate\Support\Str::substr($acara->waktu_mulai, 0, 5) }}
                                            @if ($acara->waktu_selesai)
                                                &ndash;
                                                {{ \Illuminate\Support\Str::substr($acara->waktu_selesai, 0, 5) }}
                                            @else
                                                &ndash; Selesai
                                            @endif
                                            {{ $acara->zona_waktu }}
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Lokasi & Tombol Peta --}}
                        <div class="relative z-10 px-5 pt-4 pb-6 space-y-2.5">
                            <svg aria-hidden="true" viewBox="0 0 40 40"
                                class="pointer-events-none absolute bottom-3 left-3.5 w-7 h-7 text-[#D9B664]/45"
                                fill="none" stroke="currentColor" stroke-width="1.2">
                                <path d="M4 22 V36 H18" />
                                <path d="M8 28 Q8 32 12 32" />
                                <circle cx="4" cy="36" r="1.6" fill="currentColor" stroke="none" />
                            </svg>
                            <svg aria-hidden="true" viewBox="0 0 40 40"
                                class="pointer-events-none absolute bottom-3 right-3.5 w-7 h-7 text-[#D9B664]/45"
                                fill="none" stroke="currentColor" stroke-width="1.2">
                                <path d="M36 22 V36 H22" />
                                <path d="M32 28 Q32 32 28 32" />
                                <circle cx="36" cy="36" r="1.6" fill="currentColor" stroke="none" />
                            </svg>

                            <div data-gsap="turun" class="flex justify-center">
                                <span
                                    class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#D9B664]/14 border border-[#D9B664]/50 text-[#F3E5AB]">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path
                                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                    </svg>
                                </span>
                            </div>

                            <p data-gsap="naik"
                                class="font-serif text-[1.06rem] sm:text-[1.14rem] font-semibold text-white leading-snug px-2">
                                {{ $acara->nama_tempat }}
                            </p>
                            <p data-gsap="teks" data-gsap-delay="0.06"
                                class="text-xs sm:text-[13px] text-[#E6EEF8]/75 leading-relaxed max-w-[285px] mx-auto">
                                {{ $acara->alamat_lengkap }}
                            </p>

                            @if ($acara->link_maps)
                                <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-2">
                                    <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                        class="celestial-tombol-emas inline-flex items-center justify-center gap-2 rounded-full px-6 py-2.5 text-[11px] font-bold uppercase tracking-[0.15em] transition active:scale-95">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"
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
        </div>
    </section>
@endif

@if ($adaDressCode || (!empty($live['aktif']) && !empty($live['link'])))
    <section class="relative z-10 py-12 px-5 space-y-6">
        @if ($adaDressCode)
            <div data-section-dress-code="celestial" data-gsap="kartu"
                class="relative max-w-md mx-auto rounded-[1.75rem] bg-[#0B172A]/88 backdrop-blur-md border border-[#D9B664]/50 px-6 py-9 text-center space-y-4 shadow-[0_24px_50px_-16px_rgba(2,6,14,0.85)] overflow-hidden kartu-3d">
                <span aria-hidden="true"
                    class="pointer-events-none absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-transparent via-[#E5C474]/80 to-transparent"></span>

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.35rem] sm:text-[2.55rem] text-[#F3E5AB] leading-tight">
                    Dress Code</h2>

                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 text-xs sm:text-sm text-[#E6EEF8]/85 leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif

                @if (!empty($dressCodeWarna))
                    <div class="relative z-10 flex items-center justify-center gap-3.5 pt-2">
                        @foreach ($dressCodeWarna as $hex)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                title="{{ $hex }}"
                                class="h-11 w-11 rounded-full ring-2 ring-[#F3E5AB]/75 shadow-[0_8px_18px_rgba(0,0,0,0.5)] border border-[#D9B664]/60"
                                style="background-color: {{ $hex }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="relative max-w-md mx-auto rounded-[1.75rem] bg-[#0B172A]/88 backdrop-blur-md border border-[#D9B664]/50 px-6 py-9 text-center space-y-3 shadow-[0_24px_50px_-16px_rgba(2,6,14,0.85)] overflow-hidden kartu-3d">
                <span aria-hidden="true"
                    class="pointer-events-none absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-transparent via-[#E5C474]/80 to-transparent"></span>

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.35rem] sm:text-[2.55rem] text-[#F3E5AB] leading-tight">
                    Live Streaming</h2>

                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="relative z-10 text-xs sm:text-sm text-[#E6EEF8]/85 leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>

                <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-2">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="celestial-tombol-emas inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-semibold tracking-wide transition active:scale-95">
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
    {{-- Perbatasan Kubah Masjid Ottoman: Latar Hero -> Cerita Cinta --}}
    <div aria-hidden="true" class="relative z-10 -mb-px w-full overflow-hidden leading-none pointer-events-none">
        <svg viewBox="0 0 420 58" preserveAspectRatio="none" class="block h-12 sm:h-14 w-full">
            <path
                d="M0 58 L0 44 Q42 44 64 29 Q86 44 128 42 Q168 38 210 9 Q252 38 292 42 Q334 44 356 29 Q378 44 420 44 L420 58 Z"
                fill="#08101E" />
            <path
                d="M0 44 Q42 44 64 29 Q86 44 128 42 Q168 38 210 9 Q252 38 292 42 Q334 44 356 29 Q378 44 420 44"
                fill="none" stroke="#E5C474" stroke-opacity="0.88" stroke-width="1.6" />
            <path d="M164 41 Q188 34 210 16 Q232 34 256 41" fill="none" stroke="#E5C474" stroke-opacity="0.38"
                stroke-width="1" />
            <line x1="210" y1="2.5" x2="210" y2="9" stroke="#F3E5AB" stroke-width="1.3" />
            <circle cx="210" cy="4.5" r="2.2" fill="#F3E5AB" stroke="#08101E" stroke-width="0.7" />
            <circle cx="64" cy="25" r="1.6" fill="#E5C474" />
            <circle cx="356" cy="25" r="1.6" fill="#E5C474" />
        </svg>
    </div>

    <section data-layout-cerita="celestial"
        class="relative bg-[#08101E] celestial-pola-bintang px-4 sm:px-5 pt-5 pb-14 overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 68% 18% at 50% 13%, rgba(217,182,100,0.14) 0%, transparent 68%), radial-gradient(ellipse 75% 48% at 50% 52%, rgba(217,182,100,0.08) 0%, transparent 72%);">
        </div>
        <img src="{{ $asetCelestial['lentera'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-0 left-3 w-10 opacity-75 drop-shadow-[0_6px_14px_rgba(243,229,171,0.3)] celestial-lentera-ayun">
        <img src="{{ $asetCelestial['lentera'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute -top-1 right-3 w-9 opacity-70 drop-shadow-[0_6px_14px_rgba(243,229,171,0.28)] celestial-lentera-ayun"
            style="animation-delay: 1.5s;">

        <div class="relative z-10 max-w-md mx-auto">
            <div data-scroll-scrub class="text-center mb-8 overflow-hidden py-1 space-y-2">
                <div data-gsap="turun" class="flex items-center justify-center gap-3" aria-hidden="true">
                    <span class="h-px w-10 bg-gradient-to-r from-transparent to-[#D9B664]/75"></span>
                    <span
                        class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#0E1E36] border border-[#E5C474]/70 text-[#F3E5AB] shadow-[0_0_20px_rgba(217,182,100,0.3)]">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M14.8 3.2A8.6 8.6 0 1 0 20.8 17a7.1 7.1 0 0 1-6-13.8Zm2.9 3.6.7 1.7 1.8.2-1.4 1.2.4 1.8-1.5-.9-1.5.9.4-1.8-1.4-1.2 1.8-.2.7-1.7Z" />
                        </svg>
                    </span>
                    <span class="h-px w-10 bg-gradient-to-l from-transparent to-[#D9B664]/75"></span>
                </div>
                <div data-gsap="kiri">
                    <div class="scroll-scrub-kiri flex items-center justify-center gap-2.5">
                        <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#D9B664]/75"></span>
                        <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#D9B664]">
                            Kisah Kami</p>
                        <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#D9B664]/75"></span>
                    </div>
                </div>
                <div data-gsap="kanan" data-gsap-delay="0.06">
                    <h2 class="scroll-scrub-kanan font-kaligrafi text-[2.65rem] sm:text-[2.95rem] leading-tight text-[#F3E5AB]">
                        {{ $undangan->teksKustom('judul_cerita', 'Cerita Cinta') }}</h2>
                </div>
                <p data-gsap="teks" data-gsap-delay="0.09"
                    class="text-xs text-[#E6EEF8]/75 max-w-xs mx-auto leading-relaxed">
                    Lembaran perjalanan singkat yang merangkai pertemuan kami hingga melangkah ke pelaminan.
                </p>
            </div>

            <div data-pilar-mihrab class="relative pt-1 pb-2">
                <div data-pilar-rel aria-hidden="true"
                    class="pointer-events-none absolute top-3 bottom-4 left-4 -translate-x-1/2 w-5 z-10 flex justify-center">
                    <span
                        class="absolute inset-y-0 left-1/2 -translate-x-1/2 border-l border-dashed border-[#D9B664]/35"></span>
                    <span data-pilar-isi
                        class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[2.5px] origin-top rounded-full bg-gradient-to-b from-[#FFF3C4] via-[#D9B664] to-[#9E7227] shadow-[0_0_14px_rgba(243,229,171,0.85)]"
                        style="transform: scaleY(0);"></span>
                    <div data-pilar-cahaya
                        class="absolute left-1/2 -translate-x-1/2 -translate-y-1/2 z-30 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300"
                        style="top: 0%;">
                        <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#F3E5AB]/75"></span>
                        <svg class="relative h-3.5 w-3.5 text-[#FFFDF2] drop-shadow-[0_0_8px_rgba(255,243,196,0.95)]"
                            viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2L14.4 9.6L22 12L14.4 14.4L12 22L9.6 14.4L2 12L9.6 9.6L12 2Z" />
                        </svg>
                    </div>
                </div>

                <div class="relative z-20 mb-7 pl-11 sm:pl-12 flex items-center min-h-6">
                    <span aria-hidden="true"
                        class="absolute left-4 -translate-x-1/2 top-1/2 -translate-y-1/2 inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#091322] border border-[#F3E5AB] shadow-[0_0_14px_rgba(243,229,171,0.65)]">
                        <span class="h-1.5 w-1.5 rotate-45 bg-[#F3E5AB]"></span>
                    </span>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.3em] text-[#D9B664]/85">
                        Awal Konstelasi Kisah
                    </p>
                </div>

                <div class="relative z-20 space-y-8">
                    @foreach ($ceritaList as $idx => $cerita)
                        @php
                            $urlFotoBab =
                                !$tanpaFoto && !empty($cerita['foto'])
                                    ? \App\Support\MediaPublik::url((string) $cerita['foto'])
                                    : null;
                            $nomorBab = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                        @endphp

                        <div data-pilar-bab class="relative pl-11 sm:pl-12">
                            <div data-pilar-mahkota aria-hidden="true"
                                class="pilar-celestial-orb absolute top-6 left-0 z-20 flex h-8 w-8 items-center justify-center rounded-full bg-[#091322] border border-[#D9B664]/65 text-[10px] font-serif font-bold text-[#F3E5AB] shadow-[0_0_16px_rgba(217,182,100,0.3)]">
                                {{ $nomorBab }}
                            </div>
                            <span aria-hidden="true"
                                class="pilar-celestial-sinar pointer-events-none absolute top-[39px] left-8 z-10 h-[1.5px] w-3.5 sm:w-4 bg-gradient-to-r from-[#F3E5AB] to-[#D9B664]/20"></span>

                            <article data-pilar-kartu data-gsap="kanan"
                                class="pilar-celestial-kartu group relative rounded-[1.55rem] bg-gradient-to-b from-[#11223B]/95 via-[#0C192E]/95 to-[#091322]/98 border border-[#D9B664]/35 overflow-hidden shadow-[0_20px_44px_-18px_rgba(0,0,0,0.85)] kartu-3d">
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute inset-x-8 top-0 h-px bg-gradient-to-r from-transparent via-[#F3E5AB]/55 to-transparent z-10"></span>

                                @if ($urlFotoBab)
                                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-[#081220]">
                                        <img src="{{ $urlFotoBab }}"
                                            alt="{{ $cerita['judul'] ?? 'Kisah Pertemuan' }}" loading="lazy"
                                            decoding="async"
                                            class="pilar-potret-img w-full h-full object-cover object-top">
                                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                            style="background: linear-gradient(180deg, rgba(8,16,30,0.14) 0%, rgba(8,16,30,0.04) 40%, rgba(12,25,46,0.94) 100%);">
                                        </div>

                                        @if (!empty($cerita['tanggal']))
                                            <span
                                                class="absolute top-3 right-3 inline-flex items-center gap-1.5 rounded-full bg-[#081220]/82 backdrop-blur-md border border-[#D9B664]/50 px-2.5 py-0.5 text-[9.5px] font-semibold tracking-wider text-[#F3E5AB] shadow-sm">
                                                <span aria-hidden="true" class="text-[8px] text-[#D9B664]">&#10022;</span>
                                                <span>{{ $cerita['tanggal'] }}</span>
                                            </span>
                                        @endif

                                        <span
                                            class="absolute bottom-2.5 left-4 inline-flex items-center gap-1.5 rounded-full bg-[#091322]/80 backdrop-blur-sm border border-[#D9B664]/45 px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.22em] text-[#F3E5AB]">
                                            <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F3E5AB]"></span>
                                            <span>Fase {{ $nomorBab }}</span>
                                        </span>
                                    </div>
                                @else
                                    <div
                                        class="flex items-center justify-between gap-2 bg-[#081220]/85 border-b border-[#D9B664]/28 px-5 py-3">
                                        <span
                                            class="inline-flex items-center gap-1.5 text-[9.5px] font-bold uppercase tracking-[0.24em] text-[#D9B664]">
                                            <span aria-hidden="true" class="text-[8px]">&#10022;</span>
                                            <span>Fase {{ $nomorBab }}</span>
                                        </span>
                                        @if (!empty($cerita['tanggal']))
                                            <span
                                                class="rounded-full border border-[#D9B664]/45 bg-[#0F2038] px-2.5 py-0.5 text-[9.5px] font-semibold text-[#F3E5AB]">
                                                {{ $cerita['tanggal'] }}
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                <div class="relative px-5 {{ $urlFotoBab ? 'pt-3.5 pb-5' : 'py-5' }} text-left space-y-2">
                                    <span aria-hidden="true"
                                        class="pointer-events-none absolute bottom-2.5 right-3 text-[9px] text-[#D9B664]/45">&#10022;</span>

                                    <h3
                                        class="font-serif text-[1.12rem] sm:text-[1.22rem] font-semibold text-[#F3E5AB] leading-snug">
                                        {{ $cerita['judul'] ?? '' }}
                                    </h3>

                                    <div class="flex items-center gap-2" aria-hidden="true">
                                        <span class="text-[8px] text-[#D9B664]">&#10022;</span>
                                        <span
                                            class="h-px w-14 bg-gradient-to-r from-[#D9B664]/75 to-transparent"></span>
                                    </div>

                                    <p class="text-xs sm:text-[13px] text-[#E6EEF8]/82 leading-[1.76]">
                                        {{ $cerita['cerita'] ?? '' }}
                                    </p>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="relative z-20 mt-8 pl-11 sm:pl-12 flex items-center min-h-9">
                    <div data-pilar-akhir aria-hidden="true"
                        class="pilar-celestial-akhir absolute left-0 top-1/2 -translate-y-1/2 flex h-8 w-8 items-center justify-center rounded-full bg-[#091322] border border-[#E6D19C]/75 text-[#F3E5AB] shadow-[0_0_16px_rgba(217,182,100,0.32)]">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.28em] text-[#F3E5AB]">
                            Menuju Ikatan Suci
                        </p>
                        <p class="text-[11px] text-[#E6EEF8]/65">
                            Di bawah naungan rahmat dan ridha-Nya
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    @php
        $daftarFotoGaleri = $undangan->daftarGaleri->values();
        $totalGaleri = $daftarFotoGaleri->count();
        $barisGaleriCelestial = [];

        if ($totalGaleri === 1) {
            $barisGaleriCelestial[] = ['tipe' => 'sorotan', 'nomor' => 1, 'items' => [$daftarFotoGaleri[0]]];
        } elseif ($totalGaleri === 2) {
            $barisGaleriCelestial[] = [
                'tipe' => 'pasang',
                'rasio' => 'aspect-[4/5]',
                'items' => [$daftarFotoGaleri[0], $daftarFotoGaleri[1]],
            ];
        } elseif ($totalGaleri === 4) {
            $barisGaleriCelestial[] = [
                'tipe' => 'pasang',
                'rasio' => 'aspect-[4/5]',
                'items' => [$daftarFotoGaleri[0], $daftarFotoGaleri[1]],
            ];
            $barisGaleriCelestial[] = [
                'tipe' => 'pasang',
                'rasio' => 'aspect-[4/5]',
                'items' => [$daftarFotoGaleri[2], $daftarFotoGaleri[3]],
            ];
        } else {
            $barisGaleriCelestial[] = ['tipe' => 'sorotan', 'nomor' => 1, 'items' => [$daftarFotoGaleri[0]]];
            $sisaGaleri = $daftarFotoGaleri->slice(1)->values();

            if ($sisaGaleri->count() % 2 === 1) {
                $jumlahPasang = intdiv($sisaGaleri->count() - 1, 2);
                $pasangAwal = (int) ceil($jumlahPasang / 2);
                $indeksTengah = $pasangAwal * 2;
                $idxPasang = 0;

                for ($i = 0; $i < $indeksTengah; $i += 2) {
                    $barisGaleriCelestial[] = [
                        'tipe' => 'pasang',
                        'rasio' => $idxPasang % 2 === 0 ? 'aspect-[4/5]' : 'aspect-square',
                        'items' => [$sisaGaleri[$i], $sisaGaleri[$i + 1]],
                    ];
                    $idxPasang++;
                }

                $barisGaleriCelestial[] = [
                    'tipe' => 'sorotan',
                    'nomor' => $indeksTengah + 2,
                    'items' => [$sisaGaleri[$indeksTengah]],
                ];

                $sisaPasangAkhir = intdiv($sisaGaleri->count() - ($indeksTengah + 1), 2);
                for ($k = 0; $k < $sisaPasangAkhir; $k++) {
                    $pos = $indeksTengah + 1 + $k * 2;
                    $adalahTerakhir = $k === $sisaPasangAkhir - 1;
                    $barisGaleriCelestial[] = [
                        'tipe' => 'pasang',
                        'rasio' => $adalahTerakhir
                            ? 'aspect-[4/5]'
                            : (($sisaPasangAkhir - 1 - $k) % 2 === 1
                                ? 'aspect-square'
                                : 'aspect-[4/5]'),
                        'items' => [$sisaGaleri[$pos], $sisaGaleri[$pos + 1]],
                    ];
                }
            } else {
                $totalPasang = intdiv($sisaGaleri->count(), 2);
                for ($k = 0; $k < $totalPasang; $k++) {
                    $pos = $k * 2;
                    $adalahTerakhir = $k === $totalPasang - 1;
                    $barisGaleriCelestial[] = [
                        'tipe' => 'pasang',
                        'rasio' => $adalahTerakhir
                            ? 'aspect-[4/5]'
                            : (($totalPasang - 1 - $k) % 2 === 1
                                ? 'aspect-square'
                                : 'aspect-[4/5]'),
                        'items' => [$sisaGaleri[$pos], $sisaGaleri[$pos + 1]],
                    ];
                }
            }
        }
    @endphp

    {{-- Perbatasan Kubah Mihrab Ottoman: Cerita Cinta -> Our Gallery --}}
    <div aria-hidden="true"
        class="relative z-10 -mt-px -mb-px w-full bg-[#08101E] overflow-hidden leading-none pointer-events-none">
        <svg viewBox="0 0 420 56" preserveAspectRatio="none" class="block h-12 sm:h-14 w-full">
            <path
                d="M0 56 L0 42 Q40 42 62 28 Q84 42 126 40 Q168 36 210 9 Q252 36 294 40 Q336 42 358 28 Q380 42 420 42 L420 56 Z"
                fill="#07101E" />
            <path
                d="M0 42 Q40 42 62 28 Q84 42 126 40 Q168 36 210 9 Q252 36 294 40 Q336 42 358 28 Q380 42 420 42"
                fill="none" stroke="#E5C474" stroke-opacity="0.88" stroke-width="1.6" />
            <path d="M166 39 Q188 32 210 16 Q232 32 254 39" fill="none" stroke="#E5C474" stroke-opacity="0.4"
                stroke-width="1" />
            <line x1="210" y1="2.5" x2="210" y2="9" stroke="#F3E5AB" stroke-width="1.3" />
            <circle cx="210" cy="4.5" r="2.2" fill="#F3E5AB" stroke="#07101E" stroke-width="0.7" />
            <circle cx="62" cy="24" r="1.6" fill="#E5C474" />
            <circle cx="358" cy="24" r="1.6" fill="#E5C474" />
        </svg>
    </div>

    <section data-layout-galeri="celestial" data-galeri-kolase-heavenly
        class="relative bg-[#07101E] celestial-pola-bintang pt-5 pb-14 px-5 text-white overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 68% 18% at 50% 13%, rgba(217,182,100,0.15) 0%, transparent 68%);">
        </div>
        <img src="{{ $asetCelestial['lentera'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-0 left-3 w-11 opacity-85 drop-shadow-[0_6px_14px_rgba(243,229,171,0.34)] celestial-lentera-ayun">
        <img src="{{ $asetCelestial['lentera'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute -top-1 right-3 w-10 opacity-80 drop-shadow-[0_6px_14px_rgba(243,229,171,0.3)] celestial-lentera-ayun"
            style="animation-delay: 1.5s;">

        <div data-scroll-scrub class="relative z-10 text-center mb-8 overflow-hidden space-y-2">
            <div data-gsap="turun" class="flex items-center justify-center gap-3" aria-hidden="true">
                <span class="h-px w-10 bg-gradient-to-r from-transparent to-[#D9B664]/75"></span>
                <span
                    class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#0E1E36] border border-[#E5C474]/70 text-[#F3E5AB] shadow-[0_0_20px_rgba(217,182,100,0.3)]">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M14.8 3.2A8.6 8.6 0 1 0 20.8 17a7.1 7.1 0 0 1-6-13.8Zm2.9 3.6.7 1.7 1.8.2-1.4 1.2.4 1.8-1.5-.9-1.5.9.4-1.8-1.4-1.2 1.8-.2.7-1.7Z" />
                    </svg>
                </span>
                <span class="h-px w-10 bg-gradient-to-l from-transparent to-[#D9B664]/75"></span>
            </div>
            <div data-gsap="kiri">
                <h2
                    class="scroll-scrub-kiri font-kaligrafi text-[2.65rem] sm:text-[2.95rem] tracking-[0.02em] text-[#F3E5AB] leading-tight drop-shadow-[0_2px_14px_rgba(243,229,171,0.22)]">
                    {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}</h2>
            </div>
            <div data-gsap="kanan" data-gsap-delay="0.06">
                <div
                    class="scroll-scrub-kanan flex items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#D9B664]">
                    <span class="h-px w-10 bg-[#D9B664]/50"></span>
                    <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                    <span class="h-px w-10 bg-[#D9B664]/50"></span>
                </div>
            </div>
        </div>

        <div class="max-w-md mx-auto space-y-3">
            @foreach ($barisGaleriCelestial as $baris)
                @if ($baris['tipe'] === 'sorotan')
                    @php $g = $baris['items'][0]; @endphp
                    <button type="button"
                        @click="bukaGaleri(@js($g->urlFoto()), @js($g->keterangan))"
                        data-gsap="potret"
                        class="group relative block w-full overflow-hidden rounded-2xl border border-[#D9B664]/45 bg-[#0C192C] shadow-[0_22px_46px_-18px_rgba(0,0,0,0.85)] cursor-pointer aspect-[16/10]">
                        <img src="{{ $g->urlFoto() }}" alt="{{ $g->keterangan ?? 'Galeri' }}" loading="lazy"
                            decoding="async"
                            class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-20"
                            style="background: linear-gradient(180deg, transparent 0%, rgba(6,13,24,0.88) 100%);">
                        </div>
                        <div
                            class="pointer-events-none absolute inset-x-3.5 bottom-2.5 flex items-center justify-between gap-2">
                            <span class="text-left text-[10.5px] font-medium text-[#F3E5AB] truncate">
                                {{ $g->keterangan ?: 'Momen Bahagia' }}
                            </span>
                            <span class="shrink-0 text-[9px] font-mono tracking-widest text-[#D9B664]/90">
                                {{ str_pad((string) $baris['nomor'], 2, '0', STR_PAD_LEFT) }} /
                                {{ str_pad((string) $totalGaleri, 2, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>
                    </button>
                @else
                    <div class="grid grid-cols-2 gap-3">
                        @foreach ($baris['items'] as $idxItem => $g)
                            <button type="button"
                                @click="bukaGaleri(@js($g->urlFoto()), @js($g->keterangan))"
                                data-gsap="potret" data-gsap-delay="{{ $idxItem === 1 ? '0.06' : '0' }}"
                                class="group relative block w-full overflow-hidden rounded-xl border border-[#D9B664]/30 bg-[#0C192C] shadow-lg cursor-pointer {{ $baris['rasio'] }}">
                                <img src="{{ $g->urlFoto() }}" alt="{{ $g->keterangan ?? 'Galeri' }}"
                                    loading="lazy" decoding="async"
                                    class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                                @if ($g->keterangan)
                                    <span
                                        class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#060D18]/90 via-[#060D18]/45 to-transparent px-2.5 py-2 text-left text-[10px] font-medium text-[#F3E5AB] opacity-0 group-hover:opacity-100 transition duration-300">
                                        {{ $g->keterangan }}
                                    </span>
                                @endif
                            </button>
                        @endforeach
                    </div>
                @endif
            @endforeach
        </div>

        <div data-gsap="garis"
            class="mt-8 flex items-center justify-center gap-3 text-[10px] font-medium uppercase tracking-[0.34em] text-[#D9B664]/80">
            <span class="h-px w-8 bg-[#D9B664]/40"></span>
            <span>{{ $hashtagPasangan }}</span>
            <span class="h-px w-8 bg-[#D9B664]/40"></span>
        </div>
    </section>
@endif

{{-- Mempelai: Editorial Terbuka dengan Medali Oval Ukiran Emas & Bulu Enggang pada Panggung Gading Borneo --}}
<section data-layout-mempelai="dayak"
    class="relative -mt-px bg-gradient-to-b from-[#FCF9F2] via-[#F6EFE2] to-[#EDE2CE] px-4 sm:px-5 pt-10 pb-14 text-[#261C16] overflow-hidden">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-85 dayak-manik-terang"></div>

    <div class="relative z-10 max-w-md mx-auto space-y-8">
        <div class="text-center space-y-2">
            <img src="{{ $asetDayak['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                data-gsap="turun" class="w-44 mx-auto opacity-98">
            <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C69738]"></span>
                <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#8F2324]">
                    The Couple
                </p>
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C69738]"></span>
            </div>
            <h2 data-gsap="naik"
                class="dayak-serif text-[2rem] sm:text-[2.25rem] font-bold text-[#261C16] leading-tight">
                {{ $undangan->teksKustom('judul_mempelai', 'Mempelai Berbahagia') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs leading-relaxed text-[#5F4D40] max-w-xs mx-auto">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan pernikahan putra-putri kami:') }}
            </p>
        </div>

        @php
            $daftarMempelaiDayak = [
                [
                    'pria' => true,
                    'eyebrow' => '01 · The Groom',
                    'peran' => 'Mempelai Pria',
                    'labelOrtu' => $undangan->teksKustom('label_pria', 'Putra Pertama dari'),
                    'nama_panggilan' => $undangan->nama_panggilan_pria,
                    'nama_lengkap' => $undangan->nama_lengkap_pria,
                    'ayah' => $undangan->nama_ayah_pria,
                    'ibu' => $undangan->nama_ibu_pria,
                    'foto' => $undangan->urlFotoPria(),
                    'inisial' => $undangan->inisialPria(),
                    'instagram' => $instagramPria,
                ],
                [
                    'pria' => false,
                    'eyebrow' => '02 · The Bride',
                    'peran' => 'Mempelai Wanita',
                    'labelOrtu' => $undangan->teksKustom('label_wanita', 'Putri Kedua dari'),
                    'nama_panggilan' => $undangan->nama_panggilan_wanita,
                    'nama_lengkap' => $undangan->nama_lengkap_wanita,
                    'ayah' => $undangan->nama_ayah_wanita,
                    'ibu' => $undangan->nama_ibu_wanita,
                    'foto' => $undangan->urlFotoWanita(),
                    'inisial' => $undangan->inisialWanita(),
                    'instagram' => $instagramWanita,
                ],
            ];
        @endphp

        <div class="space-y-9 pt-2">
            @foreach ($daftarMempelaiDayak as $m)
                @php
                    $adalahPria = $m['pria'];
                    $eyebrowInggris = $m['eyebrow'];
                    $labelPeran = $m['peran'];
                    $labelOrangTua = $m['labelOrtu'];
                    $inisial = $m['inisial'];
                    $adaFotoMempelai = !$tanpaFoto && !empty($m['foto']);
                @endphp

                {{-- Kartu Mempelai Adat Dayak Borneo: Kanopi Kayu Ulin Gelap & Papan Nama Gading Emas --}}
                <div data-gsap="{{ $adalahPria ? 'kiri' : 'kanan' }}" class="relative mx-auto px-1.5 pt-2 pb-1">
                    {{-- Lapisan Bayangan Miring Ebony-Emas di Belakang Kartu --}}
                    <div aria-hidden="true"
                        class="pointer-events-none absolute inset-x-3 top-4 bottom-0 rounded-[2rem] bg-gradient-to-br from-[#2B221B] via-[#1D1713] to-[#120E0B] border border-[#DFB85E]/75 shadow-[0_22px_40px_-18px_rgba(16,12,8,0.45)] {{ $adalahPria ? '-rotate-[1.8deg]' : 'rotate-[1.8deg]' }}">
                    </div>

                    <article
                        class="relative z-10 rounded-[2rem] border-[1.5px] border-[#C69738]/92 bg-[#FFFDF9] text-center text-[#261C16] shadow-[0_24px_50px_-20px_rgba(24,18,13,0.34)] overflow-hidden kartu-3d">
                        {{-- Bagian Atas: Kanopi Kayu Ulin Gelap + Ukiran Kalalawit & Bingkai Cameo Emas Besar --}}
                        <div class="relative bg-gradient-to-b from-[#1D1713] via-[#271F18] to-[#18130F] px-2 pt-5 pb-7 overflow-hidden">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-80 dayak-manik-gelap"></div>
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                style="background: radial-gradient(ellipse 78% 66% at 50% 50%, rgba(223,184,94,0.22) 0%, rgba(32,74,56,0.18) 52%, transparent 78%);"></div>
                            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[16px] opacity-90 dayak-lis-kalalawit" style="background-size: 36px 16px;"></div>

                            {{-- Ornamen Sudut Ukiran Aso & Bulu Enggang --}}
                            <img src="{{ $asetDayak['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                class="pointer-events-none absolute top-3 left-1.5 z-10 w-16 opacity-85 drop-shadow-[0_4px_10px_rgba(8,6,4,0.75)]">
                            <img src="{{ $asetDayak['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                class="pointer-events-none absolute top-3 right-1.5 z-10 w-16 opacity-85 -scale-x-100 drop-shadow-[0_4px_10px_rgba(8,6,4,0.75)]">

                            {{-- Label Peran di Puncak Kanopi --}}
                            <div class="relative z-20 flex items-center justify-center gap-2 pt-1.5 mb-2">
                                <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#DFB85E]/90"></span>
                                <span class="text-[9px] font-bold uppercase tracking-[0.34em] text-[#F3DC96]">
                                    {{ $eyebrowInggris }}
                                </span>
                                <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#DFB85E]/90"></span>
                            </div>

                            @if ($adaFotoMempelai)
                                {{-- Bingkai Oval Ukiran Dayak & Bulu Enggang Diperbesar Penuh --}}
                                <div data-gsap="potret" class="relative z-20 mx-auto w-full max-w-[330px] aspect-[602/711]">
                                    <div
                                        aria-hidden="true"
                                        class="pointer-events-none absolute -inset-3 rounded-full"
                                        style="background: radial-gradient(ellipse 68% 64% at 50% 54%, rgba(223,184,94,0.30) 0%, rgba(158,42,43,0.12) 48%, transparent 74%);"
                                    ></div>

                                    <div
                                        class="absolute inset-0 overflow-hidden bg-[#140F0C] shadow-[0_22px_40px_-14px_rgba(8,6,4,0.85)]"
                                        style="clip-path: ellipse(32.2% 35.2% at 50.75% 54.7%); -webkit-clip-path: ellipse(32.2% 35.2% at 50.75% 54.7%);"
                                    >
                                        <div class="absolute overflow-hidden" style="left: 18%; right: 16.5%; top: 19%; bottom: 9.5%;">
                                            <img
                                                src="{{ $m['foto'] }}"
                                                alt="{{ $m['nama_lengkap'] }}"
                                                loading="lazy"
                                                decoding="async"
                                                class="w-full h-full object-cover object-[50%_18%] transition duration-700"
                                            >
                                        </div>
                                        <div
                                            aria-hidden="true"
                                            class="pointer-events-none absolute inset-x-0 bottom-[9.5%] h-14 bg-gradient-to-t from-[#140F0C]/38 via-transparent to-transparent"
                                        ></div>
                                    </div>

                                    <img
                                        src="{{ $asetDayak['bingkaiMempelai'] }}"
                                        alt=""
                                        aria-hidden="true"
                                        loading="lazy"
                                        decoding="async"
                                        class="pointer-events-none relative z-10 w-full h-full object-contain drop-shadow-[0_14px_24px_rgba(8,6,4,0.72)]"
                                    >
                                </div>
                            @else
                                <div class="relative z-20 mx-auto my-6 flex h-28 w-28 items-center justify-center rounded-full border-2 border-[#DFB85E] bg-[#140F0C] text-[#F5DE98] shadow-[0_16px_32px_-12px_rgba(8,6,4,0.65)]">
                                    <span aria-hidden="true" class="absolute inset-2 rounded-full border border-dashed border-[#DFB85E]/70"></span>
                                    <span class="dayak-serif text-4xl font-bold">{{ $inisial }}</span>
                                </div>
                            @endif

                            {{-- Busur Lengkung Emas Transisi ke Papan Nama Gading --}}
                            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 leading-none z-20 -mb-px">
                                <svg viewBox="0 0 400 32" preserveAspectRatio="none" class="block w-full h-7">
                                    <path d="M 0,34 L 0,28 Q 200,2 400,28 L 400,34 Z" fill="#FFFDF9" />
                                    <path d="M 0,28 Q 200,2 400,28" fill="none" stroke="#DFB85E" stroke-width="2.2" />
                                </svg>
                            </div>
                        </div>

                        {{-- Lencana Peran Crimson-Emas Mengapung di Pertemuan Kubah --}}
                        <div class="relative z-30 -mt-4 flex justify-center">
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#8F2324] via-[#5E1617] to-[#231A14] border-[1.5px] border-[#DFB85E] ring-2 ring-[#FFFDF9] px-4 py-1 text-[8.5px] font-bold uppercase tracking-[0.26em] text-[#F5DE98] shadow-[0_8px_18px_-6px_rgba(24,18,13,0.45)] whitespace-nowrap">
                                <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F3DC96]"></span>
                                <span>{{ $labelPeran }}</span>
                                <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F3DC96]"></span>
                            </span>
                        </div>

                        {{-- Bagian Bawah: Papan Nama Gading Borneo & Detail Keluarga --}}
                        <div class="relative px-5 pt-4 pb-8 space-y-2.5 overflow-hidden">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-50 dayak-manik-terang"></div>
                            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-[14px] opacity-85 dayak-lis-kalalawit-bawah" style="background-size: 34px 14px;"></div>

                            <div class="relative z-10 space-y-1">
                                <h3 class="font-kaligrafi text-[3.2rem] sm:text-[3.5rem] leading-[1.04] text-[#261C16]">
                                    {{ $m['nama_panggilan'] }}
                                </h3>
                                <p class="dayak-serif text-[1.08rem] sm:text-[1.16rem] font-bold leading-snug text-[#8F2324]">
                                    {{ $m['nama_lengkap'] }}
                                </p>
                            </div>

                            <img src="{{ $asetDayak['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                class="relative z-10 w-34 mx-auto opacity-95">

                            <div class="relative z-10 space-y-0.5 text-xs leading-relaxed">
                                <p class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#9A742B]">
                                    {{ $labelOrangTua }}
                                </p>
                                <p class="font-semibold text-[#261C16] max-w-[260px] mx-auto">
                                    {{ $m['ayah'] }} &amp; {{ $m['ibu'] }}
                                </p>
                            </div>

                            @if (!empty($m['instagram']))
                                <div class="relative z-10 pt-2 pb-1">
                                    <a href="https://instagram.com/{{ ltrim($m['instagram'], '@') }}" target="_blank" rel="noopener"
                                        class="dayak-tombol-ulin dayak-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-1.5 rounded-full px-5 py-2 text-[11px] font-semibold shadow-sm transition duration-200 active:scale-95">
                                        <svg class="w-3.5 h-3.5 shrink-0 text-[#F5DE98]" viewBox="0 0 24 24" fill="none"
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
                    </article>
                </div>

                @if ($loop->first)
                    <div class="relative flex items-center justify-center gap-4 py-1" aria-hidden="true">
                        <span data-gsap="garis" class="h-px w-20 bg-gradient-to-r from-transparent to-[#C69738]/90"></span>
                        <div data-gsap="mekar"
                            class="relative flex h-13 w-13 items-center justify-center rounded-full bg-gradient-to-br from-[#8F2324] to-[#231A14] border border-[#DFB85E] shadow-[0_10px_22px_-8px_rgba(24,18,13,0.34)] ring-4 ring-[#FCF9F2]">
                            <span class="absolute inset-1 rounded-full border border-dashed border-[#F3DC96]/70"></span>
                            <span class="font-kaligrafi text-3xl text-[#F5DE98] leading-none pt-0.5">&amp;</span>
                        </div>
                        <span data-gsap="garis" class="h-px w-20 bg-gradient-to-l from-transparent to-[#C69738]/90"></span>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    <div data-slideshow-dayak data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
        class="relative h-76 sm:h-84 w-full overflow-hidden bg-[#1D1713]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Potret {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                decoding="async" class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-[50%_20%]"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach

        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, rgba(29,23,19,0) 0%, rgba(29,23,19,0) 46%, rgba(29,23,19,0.65) 78%, #1D1713 100%);">
        </div>
    </div>
@endif

@if ($undangan->fiturAktif('hitung_mundur') && $isoTarget)
    {{-- Save The Date: Panggung Kayu Ulin Gelap + Rumah Betang & Hitung Mundur Emas --}}
    <section data-layout-countdown="dayak" x-data="{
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
        class="relative -mt-px bg-gradient-to-b from-[#1D1713] via-[#271F18] to-[#15100D] shadow-[0_-2px_0_0_#1D1713] text-[#FBF5E8] {{ $fotoGaleriSlideshow->isNotEmpty() ? 'pt-3' : 'pt-12' }} text-center overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 76% 54% at 50% 42%, rgba(223,184,94,0.16) 0%, rgba(32,74,56,0.22) 48%, transparent 74%);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-80 dayak-manik-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 18%, rgba(0,0,0,0.92) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 18%, rgba(0,0,0,0.92) 84%, transparent 100%);"></div>

        <div class="relative z-10 max-w-md mx-auto px-5 pb-11 space-y-5">
            <img src="{{ $asetDayak['betang'] }}" alt="" data-gsap="turun" loading="lazy"
                decoding="async" class="w-40 sm:w-44 mx-auto opacity-96 drop-shadow-[0_6px_16px_rgba(8,6,4,0.82)] animasi-ayun-3d">

            <div data-gsap="naik" class="space-y-1">
                <div class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-r from-transparent to-[#F3DC96]/85"></span>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#F3DC96]">
                        Menuju Hari Bahagia
                    </p>
                    <span aria-hidden="true" class="h-px w-7 bg-gradient-to-l from-transparent to-[#F3DC96]/85"></span>
                </div>
                <h2 class="font-kaligrafi text-[2.45rem] sm:text-[2.75rem] tracking-[0.02em] text-[#FFFBF0] leading-tight">
                    {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}
                </h2>
            </div>

            <div class="grid grid-cols-4 gap-2.5 sm:gap-3 pt-1">
                @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                    <div data-gsap="mekar" data-gsap-delay="{{ number_format($loop->index * 0.07, 2, '.', '') }}"
                        class="relative rounded-2xl bg-[#140F0C]/88 backdrop-blur-md border border-[#DFB85E]/78 py-4 px-1 shadow-[0_12px_24px_-12px_rgba(8,6,4,0.75)] overflow-hidden">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-x-3 top-0 h-[1.5px] bg-gradient-to-r from-transparent via-[#F3DC96]/90 to-transparent"></span>
                        <div class="dayak-serif text-[1.95rem] sm:text-[2.2rem] font-bold leading-none text-[#F5DE98] tabular-nums"
                            x-text="{{ $var }}"
                            x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                            00</div>
                        <div class="mt-1.5 text-[8.5px] uppercase tracking-[0.2em] font-semibold text-[#E8D9BE]">
                            {{ $label }}</div>
                    </div>
                @endforeach
            </div>

            <p data-gsap="teks" class="text-xs text-[#E8D9BE]/90 max-w-xs mx-auto leading-relaxed pt-1">
                {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Dengan penuh rasa syukur, kami mengundang Bapak/Ibu/Saudara/i untuk merayakan hari bahagia kami pada:') }}
            </p>

            @if ($googleCalUrl)
                <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-1">
                    <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                        class="dayak-tombol-emas dayak-tombol-kilau relative overflow-hidden inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs sm:text-sm font-bold transition active:scale-95">
                        <svg class="w-4 h-4 text-[#1F1711]" viewBox="0 0 24 24" fill="none"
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

        {{-- Lis Perisai Talawang Lengkung Emas Mengikuti Busur Transisi Membuka Rangkaian Acara (#FCF9F2) --}}
        <div aria-hidden="true" class="relative z-10 w-full leading-none -mb-px">
            <svg viewBox="0 0 460 62" preserveAspectRatio="none" class="block w-full h-14 sm:h-16">
                @for ($ti = 0; $ti < 13; $ti++)
                    @php
                        $t = 0.038 + ($ti / 12) * 0.924;
                        $tx = 460 * $t;
                        $ty = 58 - 104 * $t * (1 - $t);
                        $tang = rad2deg(atan2(-104 * (1 - 2 * $t), 460));
                    @endphp
                    <g transform="translate({{ number_format($tx, 2, '.', '') }}, {{ number_format($ty, 2, '.', '') }}) rotate({{ number_format($tang, 2, '.', '') }})">
                        <path d="M -11,0.5 L -11,-5.5 L 0,-15 L 11,-5.5 L 11,0.5 Z" fill="#C69738" fill-opacity="0.92" />
                        <path d="M -6.5,0.5 L -6.5,-4 L 0,-10 L 6.5,-4 L 6.5,0.5 Z" fill="#15100D" fill-opacity="0.92" />
                        <polygon points="0,-7.5 2.5,-4.5 0,-1.5 -2.5,-4.5" fill="#9E2A2B" />
                        <circle cx="0" cy="-16.8" r="1.2" fill="#F3DC96" />
                    </g>
                @endfor
                <path d="M 0,64 L 0,58 Q 230,6 460,58 L 460,64 Z" fill="#FCF9F2" />
                <path d="M 0,58 Q 230,6 460,58" fill="none" stroke="#DFB85E" stroke-width="2.6" />
                <path d="M 0,54.5 Q 230,2.5 460,54.5" fill="none" stroke="#F3DC96" stroke-opacity="0.55" stroke-width="1" />
            </svg>
        </div>
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    {{-- Rangkaian Acara: Kartu Undangan Berlapis Sampul Kayu Ulin & Ukiran Emas --}}
    <section data-layout-acara="dayak" data-acara-dayak-borneo
        class="relative -mt-px bg-gradient-to-b from-[#FCF9F2] via-[#F6EFE2] to-[#EDE2CE] px-4 sm:px-5 pt-10 pb-14 text-[#261C16] overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-85 dayak-manik-terang"></div>

        <div class="relative z-10 max-w-md mx-auto space-y-8">
            <div class="text-center space-y-2">
                <img src="{{ $asetDayak['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="turun" class="w-48 mx-auto pb-0.5">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C69738]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#8F2324]">
                        Waktu &amp; Tempat
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C69738]"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.45rem] sm:text-[2.75rem] tracking-[0.02em] text-[#261C16] leading-tight">
                    {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}
                </h2>
            </div>

            <div class="space-y-11 pt-2">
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
                        $zonaWaktu = $acara->zona_waktu ?: 'WITA';
                    @endphp

                    <div data-gsap="{{ $loop->odd ? 'kiri' : 'kanan' }}" class="relative mx-auto px-2 pt-4 pb-2">
                        {{-- Lembar Sampul Belakang Miring: Ebony Kayu Ulin & Manik Emas --}}
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-x-3 top-5 bottom-2 rounded-[1.5rem] bg-gradient-to-br from-[#2B221B] via-[#1D1713] to-[#130F0C] border border-[#DFB85E]/85 shadow-[0_20px_38px_-16px_rgba(16,12,8,0.48)] overflow-hidden {{ $loop->odd ? '-rotate-[2.4deg]' : 'rotate-[2.4deg]' }}">
                            <div class="absolute inset-0 opacity-75 dayak-manik-gelap"></div>
                            <span class="absolute inset-2.5 rounded-[1.1rem] border border-dashed border-[#F3DC96]/55"></span>
                        </div>

                        {{-- Segel Nomor Acara Ebony-Crimson & Emas --}}
                        <div aria-hidden="true"
                            class="pointer-events-none absolute top-0 left-1/2 -translate-x-1/2 z-30 flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-br from-[#8F2324] via-[#4A1715] to-[#1D1713] border-[1.5px] border-[#F3DC96] shadow-[0_8px_18px_-4px_rgba(16,12,8,0.5)]">
                            <span class="absolute inset-[3px] rounded-full border border-dashed border-[#F5DE98]/70"></span>
                            <span class="dayak-serif text-xs font-bold tracking-[0.08em] text-[#F5DE98]">{{ $nomorAcara }}</span>
                        </div>

                        {{-- Lembar Surat Utama Gading Borneo Berlis Kalalawit Emas --}}
                        <article
                            class="relative z-20 rounded-[1.45rem] border-[1.5px] border-[#C69738]/95 bg-[#FFFDF9] text-[#261C16] shadow-[0_24px_48px_-20px_rgba(24,18,13,0.32)] overflow-hidden kartu-3d {{ $loop->odd ? 'rotate-[0.6deg]' : '-rotate-[0.6deg]' }}">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-55 dayak-manik-terang"></div>

                            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[16px] opacity-88 dayak-lis-kalalawit" style="background-size: 36px 16px;"></div>
                            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-[16px] opacity-88 dayak-lis-kalalawit-bawah" style="background-size: 36px 16px;"></div>

                            <div aria-hidden="true"
                                class="pointer-events-none absolute inset-3 rounded-[1rem] border border-[#C69738]/65">
                                <span class="absolute -top-[3px] -left-[3px] h-1.5 w-1.5 rotate-45 bg-[#8F2324]"></span>
                                <span class="absolute -top-[3px] -right-[3px] h-1.5 w-1.5 rotate-45 bg-[#8F2324]"></span>
                                <span class="absolute -bottom-[3px] -left-[3px] h-1.5 w-1.5 rotate-45 bg-[#8F2324]"></span>
                                <span class="absolute -bottom-[3px] -right-[3px] h-1.5 w-1.5 rotate-45 bg-[#8F2324]"></span>
                            </div>

                            <img src="{{ $asetDayak['betang'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute -bottom-3 left-1/2 -translate-x-1/2 w-58 opacity-[0.11]">

                            <div class="relative z-10 px-6 sm:px-7 pt-10 pb-9 text-center space-y-5">
                                <div class="space-y-1.5">
                                    <p class="text-[9px] font-bold uppercase tracking-[0.34em] text-[#9A742B]">
                                        Rangkaian Acara {{ $nomorAcara }}
                                    </p>
                                    <h3 class="font-kaligrafi text-[2.7rem] sm:text-[3rem] leading-[1.06] text-[#261C16]">
                                        {{ $acara->nama_acara }}
                                    </h3>
                                    <img src="{{ $asetDayak['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                                        decoding="async" class="w-36 mx-auto opacity-96 pt-0.5">
                                </div>

                                <div data-gsap="mekar"
                                    class="py-3.5 border-y border-[#C69738]/70 grid grid-cols-[1fr_auto_1fr] items-center gap-2">
                                    <div class="text-center space-y-0.5 pr-2">
                                        <p class="text-[8px] font-bold uppercase tracking-[0.24em] text-[#9A742B]">Hari</p>
                                        <p class="dayak-serif text-[13.5px] font-bold text-[#261C16] uppercase tracking-[0.06em]">
                                            {{ $hariAcara }}
                                        </p>
                                        <p class="text-[9.5px] font-semibold tracking-[0.18em] text-[#8F2324] uppercase">
                                            {{ $bulanAcara }}
                                        </p>
                                    </div>

                                    <div class="px-4 border-x border-[#C69738]/70 flex flex-col items-center justify-center">
                                        <span class="dayak-serif text-[2.35rem] sm:text-[2.6rem] font-bold leading-none text-[#261C16]"
                                            style="font-variant-numeric: lining-nums tabular-nums;">
                                            {{ $angkaTanggal }}
                                        </span>
                                        <span class="mt-0.5 text-[9.5px] font-bold tracking-[0.26em] text-[#9A742B]">
                                            {{ $tahunAcara }}
                                        </span>
                                    </div>

                                    <div class="text-center space-y-0.5 pl-2">
                                        <p class="text-[8px] font-bold uppercase tracking-[0.24em] text-[#9A742B]">Pukul</p>
                                        <p class="text-[11.5px] sm:text-xs font-bold tabular-nums text-[#261C16] whitespace-nowrap">
                                            {{ $rentangJam }}
                                        </p>
                                        <p class="text-[9.5px] font-semibold tracking-[0.18em] text-[#8F2324] uppercase">
                                            {{ $zonaWaktu }}
                                        </p>
                                    </div>
                                </div>

                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-center gap-1.5 text-[#8F2324]">
                                        <span aria-hidden="true" class="h-px w-6 bg-gradient-to-r from-transparent to-[#C69738]"></span>
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                        </svg>
                                        <span aria-hidden="true" class="h-px w-6 bg-gradient-to-l from-transparent to-[#C69738]"></span>
                                    </div>
                                    <p class="dayak-serif text-[1.22rem] sm:text-[1.32rem] font-bold leading-snug text-[#261C16]">
                                        {{ $acara->nama_tempat }}
                                    </p>
                                    <p class="text-xs leading-relaxed max-w-[260px] mx-auto text-[#5F4D40]">
                                        {{ $acara->alamat_lengkap }}
                                    </p>
                                </div>

                                @if ($acara->link_maps)
                                    <div class="pt-0.5">
                                        <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                            class="dayak-tombol-ulin dayak-tombol-kilau relative overflow-hidden inline-flex items-center justify-center gap-2 rounded-full px-7 py-2.5 text-[11px] font-bold uppercase tracking-[0.16em] transition active:scale-95">
                                            <svg class="w-3.5 h-3.5 shrink-0 text-[#F5DE98]"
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
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

@if ($adaDressCode || (!empty($live['aktif']) && !empty($live['link'])))
    <section class="relative z-10 py-12 px-5 space-y-6">
        @if ($adaDressCode)
            <div data-section-dress-code="dayak" data-gsap="kartu"
                class="relative max-w-md mx-auto rounded-[1.85rem] border-[1.5px] border-[#C69738]/90 bg-gradient-to-b from-[#FFFDF9] to-[#F6EFE2] px-6 py-9 text-center text-[#261C16] shadow-[0_24px_48px_-20px_rgba(16,12,8,0.34)] space-y-4 overflow-hidden kartu-3d">
                <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[16px] opacity-88 dayak-lis-kalalawit" style="background-size: 36px 16px;"></div>

                <h2 data-gsap="naik"
                    class="relative z-10 pt-1 font-kaligrafi text-[2.35rem] sm:text-[2.55rem] text-[#261C16] leading-tight">
                    Dress Code</h2>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 text-xs sm:text-sm text-[#5F4D40] leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="relative z-10 flex items-center justify-center gap-3.5 pt-2">
                        @foreach ($dressCodeWarna as $hex)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                title="{{ $hex }}"
                                class="h-11 w-11 rounded-full ring-2 ring-white shadow-[0_6px_14px_rgba(24,18,13,0.22)] border border-[#C69738]/85"
                                style="background-color: {{ $hex }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="relative max-w-md mx-auto overflow-hidden rounded-[1.85rem] border-[1.5px] border-[#C69738]/90 bg-gradient-to-b from-[#FFFDF9] to-[#F6EFE2] px-6 py-9 text-center text-[#261C16] shadow-[0_24px_48px_-20px_rgba(16,12,8,0.34)] space-y-3 kartu-3d">
                <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[16px] opacity-88 dayak-lis-kalalawit" style="background-size: 36px 16px;"></div>

                <h2 data-gsap="naik"
                    class="relative z-10 pt-1 font-kaligrafi text-[2.35rem] sm:text-[2.55rem] text-[#261C16] leading-tight">
                    Live Streaming</h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="relative z-10 text-xs sm:text-sm text-[#5F4D40] leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-2">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="dayak-tombol-ulin inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-semibold transition active:scale-95">
                        <svg class="w-4 h-4 text-[#F5DE98] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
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
    {{-- Cerita Cinta: Alur Garis Ukiran Emas-Crimson pada Panggung Gading Borneo --}}
    <section data-layout-cerita="dayak" data-cerita-dayak-borneo
        class="relative bg-gradient-to-b from-[#FCF9F2] via-[#F6EFE2] to-[#EDE2CE] px-4 sm:px-5 pt-14 pb-16 text-[#261C16] overflow-hidden border-t border-[#C69738]/78">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-85 dayak-manik-terang"></div>

        <div class="relative z-10 max-w-md mx-auto">
            <div class="text-center space-y-2 pb-7">
                <img src="{{ $asetDayak['garland'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    data-gsap="turun" class="w-48 mx-auto opacity-96">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C69738]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#8F2324]">
                        Kisah Kami
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C69738]"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.45rem] sm:text-[2.75rem] text-[#261C16] leading-tight">
                    {{ $undangan->teksKustom('judul_cerita', 'Cerita Cinta') }}
                </h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="text-xs leading-relaxed text-[#5F4D40] max-w-xs mx-auto">
                    Jejak kisah kasih yang merangkai pertemuan kami hingga melangkah menuju mahligai pernikahan.
                </p>
            </div>

            <div data-alur-cerita class="relative pt-1 pb-3">
                <svg data-alur-svg aria-hidden="true" preserveAspectRatio="none"
                    class="pointer-events-none absolute inset-0 w-full h-full overflow-visible z-0">
                    <defs>
                        <linearGradient id="dayakAlurGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#DFB85E" />
                            <stop offset="40%" stop-color="#8F2324" />
                            <stop offset="75%" stop-color="#231A14" />
                            <stop offset="100%" stop-color="#C69738" />
                        </linearGradient>
                    </defs>
                    <path data-alur-jejak fill="none" stroke="#C69738" stroke-opacity="0.72" stroke-width="2"
                        stroke-dasharray="4 6" stroke-linecap="round" />
                    <path data-alur-pendar fill="none" stroke="#F0DFB8" stroke-opacity="0.78" stroke-width="7"
                        stroke-linecap="round" />
                    <path data-alur-garis fill="none" stroke="url(#dayakAlurGrad)" stroke-width="2.75"
                        stroke-linecap="round" />
                </svg>

                <div data-alur-penanda aria-hidden="true"
                    class="pointer-events-none absolute top-0 left-0 z-30 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300">
                    <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#F0DFB8]/90"></span>
                    <span
                        class="relative h-3 w-3 rotate-45 rounded-[2px] bg-[#231A14] border-2 border-[#DFB85E] shadow-[0_0_16px_rgba(198,151,56,0.85)]"></span>
                </div>

                <div class="relative z-10 flex justify-center mb-9">
                    <span data-alur-mulai aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#231A14] border-2 border-[#F3DC96] shadow-[0_0_0_5px_rgba(223,184,94,0.45)]">
                        <span class="h-1.5 w-1.5 rotate-45 bg-[#F5DE98]"></span>
                    </span>
                </div>

                @php
                    $romawiDayak = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
                @endphp

                <div class="relative z-10 space-y-10">
                    @foreach ($ceritaList as $idx => $bab)
                        @php
                            $sisiKiri = $idx % 2 === 0;
                            $romawi = $romawiDayak[$idx] ?? (string) ($idx + 1);
                            $urlFotoBab = !$tanpaFoto ? \App\Support\MediaPublik::url($bab['foto'] ?? null) : null;
                            $keteranganModal = trim(($bab['judul'] ?? 'Cerita Cinta') . (!empty($bab['tanggal']) ? ' — ' . $bab['tanggal'] : ''));
                        @endphp

                        <div data-alur-bab
                            class="relative flex items-center {{ $sisiKiri ? 'pl-11 pr-1' : 'pr-11 pl-1' }}">
                            <div data-alur-titik aria-hidden="true"
                                class="alur-titik absolute top-11 {{ $sisiKiri ? 'left-0' : 'right-0' }} z-20 flex h-9 w-9 items-center justify-center rounded-full bg-[#FFFDF9] border-2 border-[#8F2324] ring-2 ring-[#FCF9F2] text-[#261C16] dayak-serif text-xs font-bold shadow-md transition-all duration-500">
                                <span aria-hidden="true" class="pointer-events-none absolute inset-[2px] rounded-full border border-dashed border-[#C69738]/70"></span>
                                <span class="relative z-10">{{ $romawi }}</span>
                            </div>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-[61px] {{ $sisiKiri ? 'left-9 bg-gradient-to-r' : 'right-9 bg-gradient-to-l' }} z-10 h-[1.5px] w-2.5 from-[#8F2324] to-[#C69738]/65"></span>

                            <div class="relative w-full">
                                <div aria-hidden="true"
                                    class="pointer-events-none absolute inset-0 rounded-[1.5rem] bg-gradient-to-br from-[#2B221B] via-[#1D1713] to-[#130F0C] border border-[#DFB85E]/75 {{ $sisiKiri ? 'rotate-[1.8deg] translate-x-[3px] translate-y-[4px]' : '-rotate-[1.8deg] -translate-x-[3px] translate-y-[4px]' }}"></div>

                                <article data-alur-kartu
                                    class="alur-kartu group relative w-full rounded-[1.5rem] border-[1.5px] border-[#C69738]/92 bg-[#FFFDF9] shadow-[0_18px_36px_-16px_rgba(24,18,13,0.22)] overflow-hidden transition-all duration-500">
                                    @if ($urlFotoBab)
                                        <button type="button"
                                            @click="bukaGaleri(@js($urlFotoBab), @js($keteranganModal))"
                                            aria-label="Lihat foto {{ $bab['judul'] ?? 'Cerita Cinta' }}"
                                            class="relative block w-full aspect-[16/10] overflow-hidden bg-[#1D1713] cursor-pointer text-left">
                                            <img src="{{ $urlFotoBab }}" alt="{{ $bab['judul'] ?? 'Cerita Cinta' }}"
                                                loading="lazy" decoding="async"
                                                class="w-full h-full object-cover object-[50%_20%] group-hover:scale-105 transition duration-700">
                                            <span aria-hidden="true"
                                                class="pointer-events-none absolute inset-2 rounded-[0.95rem] border border-[#F3DC96]/65"></span>
                                        </button>
                                    @else
                                        <div aria-hidden="true" class="h-3.5 w-full dayak-lis-kalalawit" style="background-size: 32px 14px;"></div>
                                    @endif

                                    <div class="relative z-20 {{ $urlFotoBab ? '-mt-4' : 'pt-4' }} px-4 sm:px-5 flex {{ $sisiKiri ? 'justify-start' : 'justify-end' }}">
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#33271E] via-[#231A14] to-[#16110D] px-3.5 py-1 text-[9.5px] font-bold uppercase tracking-[0.18em] text-[#F5DE98] border-[1.5px] border-[#DFB85E] shadow-[0_6px_14px_-4px_rgba(16,12,8,0.48)]">
                                            <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#C69738]"></span>
                                            <span>{{ !empty($bab['tanggal']) ? $bab['tanggal'] : 'Bab ' . $romawi }}</span>
                                        </span>
                                    </div>

                                    <div class="relative px-4 sm:px-5 pt-3 pb-5 text-left space-y-2.5 overflow-hidden">
                                        <span aria-hidden="true"
                                            class="pointer-events-none select-none absolute -bottom-3 right-3 dayak-serif text-[4.5rem] font-bold leading-none text-[#C69738]/22">
                                            {{ $romawi }}
                                        </span>

                                        <div class="relative z-10 flex items-center gap-2.5">
                                            <span class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#9A742B]">
                                                Bab {{ $romawi }}
                                            </span>
                                            <span aria-hidden="true" class="h-px flex-1 bg-gradient-to-r from-[#C69738] to-transparent"></span>
                                        </div>

                                        <h3 class="relative z-10 dayak-serif text-[1.18rem] sm:text-[1.28rem] font-bold text-[#261C16] leading-snug">
                                            {{ $bab['judul'] ?? '' }}
                                        </h3>

                                        <p class="relative z-10 border-l-[2.5px] border-[#8F2324] pl-3 text-xs leading-[1.7] text-[#5F4D40]">
                                            {{ $bab['cerita'] ?? '' }}
                                        </p>
                                    </div>
                                </article>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="relative z-10 flex justify-center mt-9">
                    <div data-alur-akhir aria-hidden="true"
                        class="alur-akhir flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-[#8F2324] to-[#231A14] border-2 border-[#DFB85E] text-[#F5DE98] shadow-md transition-all duration-500">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    {{-- Galeri Foto: Panggung Kayu Ulin Gelap & Bingkai Emas --}}
    <section data-layout-galeri="dayak"
        class="relative bg-gradient-to-b from-[#1D1713] via-[#271F18] to-[#14100D] px-4 sm:px-5 pt-14 pb-16 text-[#FBF5E8] overflow-hidden border-y border-[#DFB85E]/60">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-82 dayak-manik-gelap"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[22px] z-10 dayak-lis-kalalawit"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-[22px] z-10 dayak-lis-kalalawit-bawah"></div>

        <div class="relative z-10 max-w-md mx-auto space-y-7 pt-2">
            <div class="text-center space-y-2">
                <img src="{{ $asetDayak['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    data-gsap="turun" class="w-44 mx-auto opacity-96 drop-shadow-[0_4px_12px_rgba(8,6,4,0.8)]">
                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#F3DC96]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#F3DC96]">
                        Our Moments
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#F3DC96]"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.45rem] sm:text-[2.75rem] text-[#FFFBF0] leading-tight">
                    {{ $undangan->teksKustom('judul_galeri', 'Galeri Bahagia') }}
                </h2>
            </div>

            @php
                $daftarFotoGaleri = $undangan->daftarGaleri->values();
            @endphp

            <div class="grid grid-cols-2 gap-3">
                @foreach ($daftarFotoGaleri as $idx => $foto)
                    @php
                        $urlFoto = $foto->urlFoto();
                        $keteranganFoto = $foto->keterangan ?: 'Momen Bahagia ' . ($idx + 1);
                        $adalahFotoUtama = $idx === 0 || $idx === 9;
                    @endphp
                    <button type="button"
                        @click="bukaGaleri(@js($urlFoto), @js($keteranganFoto))"
                        data-gsap="potret" data-gsap-delay="{{ number_format(($idx % 4) * 0.05, 2, '.', '') }}"
                        class="group relative overflow-hidden rounded-2xl border-[1.5px] border-[#DFB85E]/85 ring-1 ring-[#14100D] bg-[#140F0C] shadow-[0_14px_28px_-12px_rgba(8,6,4,0.72)] cursor-pointer text-left {{ $adalahFotoUtama ? 'col-span-2 aspect-[16/10]' : 'aspect-[3/4]' }}">
                        <img
                            src="{{ $urlFoto }}"
                            alt="{{ $keteranganFoto }}"
                            loading="lazy"
                            decoding="async"
                            class="w-full h-full object-cover object-[50%_20%] transition duration-700 group-hover:scale-105"
                        >
                        <div aria-hidden="true"
                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#14100D]/55 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-1.5 rounded-xl border border-[#F3DC96]/45"></span>
                    </button>
                @endforeach
            </div>
        </div>
    </section>
@endif

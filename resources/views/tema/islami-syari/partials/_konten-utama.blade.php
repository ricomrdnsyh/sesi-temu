<section data-layout-mempelai="mihrab" class="relative -mt-px bg-[#F7FBF8] syari-pola-zellige px-4 pt-6 pb-14 overflow-hidden">
    <div class="max-w-md mx-auto space-y-7">
        <div class="text-center space-y-2 px-2">
            <div data-gsap="turun">
                <img src="{{ $asetSyari['arabesque'] }}" alt="" loading="lazy" decoding="async"
                    class="w-14 mx-auto drop-shadow-[0_6px_14px_rgba(14,58,54,0.22)] animasi-ayun-3d">
            </div>
            <div data-gsap="mekar" class="flex items-center justify-center gap-2.5 pt-0.5">
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C5A059]"></span>
                <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#C5A059]"></span>
                <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#9E7D40]">
                    Bismillahirrahmanirrahim
                </p>
                <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#C5A059]"></span>
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C5A059]"></span>
            </div>
            <h2 data-gsap="naik" class="font-serif text-[2rem] sm:text-[2.2rem] font-bold leading-tight text-[#0E3A36]">
                {{ $undangan->teksKustom('judul_mempelai', 'Mempelai Berbahagia') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs sm:text-[13px] text-[#0E3A36]/78 max-w-xs mx-auto leading-relaxed">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan akad nikah & walimatul ursy putra-putri kami:') }}
            </p>
            <svg data-gsap="garis" viewBox="0 0 260 22" class="w-32 mx-auto pt-1 opacity-80" aria-hidden="true">
                <path d="M10 16 H96 Q130 2 164 16 H250" fill="none" stroke="#C5A059" stroke-width="1.6"
                    stroke-linecap="round" />
                <circle cx="130" cy="11" r="2.2" fill="#0E3A36" />
            </svg>
        </div>

        @php
            $daftarMempelaiSyari = [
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

        @foreach ($daftarMempelaiSyari as $m)
            <article
                class="group relative rounded-[2rem] bg-[#FCFEFD] border-2 border-[#C5A059]/80 shadow-[0_26px_54px_-18px_rgba(10,42,38,0.34)] overflow-hidden kartu-3d">
                {{-- Garis Bingkai Dalam Kartu --}}
                <span aria-hidden="true"
                    class="pointer-events-none absolute inset-2 rounded-[1.55rem] border border-[#C5A059]/35 z-10"></span>

                {{-- Panggung Mihrab Andalusia Berbingkai di Dalam Margin Kartu --}}
                <div
                    class="relative m-2.5 mb-0 rounded-t-[1.45rem] rounded-b-[1.15rem] bg-gradient-to-b from-[#16544D] via-[#0E3A36] to-[#08221F] px-5 pt-5 pb-12 overflow-hidden shadow-[inset_0_1px_0_rgba(245,230,184,0.28)]">
                    {{-- Siluet Halus Paviliun Andalusia + Kisi Geometris Islami + Pendar Emas --}}
                    <img src="{{ $asetSyari['latarHeroPolos'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async"
                        class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-[0.14] mix-blend-luminosity scale-105">
                    <svg aria-hidden="true"
                        class="pointer-events-none absolute inset-0 h-full w-full opacity-[0.075] text-[#E6D19C]">
                        <defs>
                            <pattern id="syari-card-lattice-{{ $m['nomor'] }}" width="34" height="34"
                                patternUnits="userSpaceOnUse">
                                <path d="M17 0 L34 17 L17 34 L0 17 Z" fill="none" stroke="currentColor"
                                    stroke-width="0.65" />
                                <circle cx="17" cy="17" r="1.2" fill="currentColor" />
                            </pattern>
                        </defs>
                        <rect width="100%" height="100%" fill="url(#syari-card-lattice-{{ $m['nomor'] }})" />
                    </svg>
                    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                        style="background: radial-gradient(ellipse 78% 64% at 50% 48%, rgba(243,229,171,0.24) 0%, rgba(14,58,54,0.06) 52%, rgba(6,24,22,0.58) 100%);">
                    </div>

                    {{-- Ukiran Spandrel Arabesque di Sudut Atas Panggung --}}
                    <svg aria-hidden="true" viewBox="0 0 72 72"
                        class="pointer-events-none absolute top-2 left-2 w-13 h-13 text-[#E6D19C]/55 z-10" fill="none"
                        stroke="currentColor" stroke-width="1.15">
                        <path d="M2 58 V12 Q2 2 12 2 H58" />
                        <path d="M8 46 C10 24 24 10 46 8" stroke-dasharray="2.2 2.2" />
                        <circle cx="12" cy="12" r="2.4" fill="currentColor" stroke="none" opacity="0.82" />
                    </svg>
                    <svg aria-hidden="true" viewBox="0 0 72 72"
                        class="pointer-events-none absolute top-2 right-2 w-13 h-13 text-[#E6D19C]/55 -scale-x-100 z-10"
                        fill="none" stroke="currentColor" stroke-width="1.15">
                        <path d="M2 58 V12 Q2 2 12 2 H58" />
                        <path d="M8 46 C10 24 24 10 46 8" stroke-dasharray="2.2 2.2" />
                        <circle cx="12" cy="12" r="2.4" fill="currentColor" stroke="none" opacity="0.82" />
                    </svg>

                    {{-- Lentera Fanous Kuningan Berpendar di Kiri & Kanan --}}
                    <svg aria-hidden="true" viewBox="0 0 44 112"
                        class="pointer-events-none absolute top-0 left-2 w-8.5 text-[#E6D19C]/88 ayun-kiri z-10 drop-shadow-[0_0_10px_rgba(243,229,171,0.38)]"
                        fill="none" stroke="currentColor" stroke-width="1.2">
                        <line x1="22" y1="0" x2="22" y2="32" />
                        <circle cx="22" cy="34" r="2.2" />
                        <path d="M15 41 Q22 33 29 41 L32 62 Q22 72 12 62 Z" fill="currentColor" fill-opacity="0.18" />
                        <circle cx="22" cy="52" r="3.4" fill="#FFF4CC" stroke="none" opacity="0.92" />
                        <path d="M22 70 L22 84" />
                        <path d="M22 84 L25 91 L22 98 L19 91 Z" fill="currentColor" stroke="none" />
                    </svg>
                    <svg aria-hidden="true" viewBox="0 0 44 112"
                        class="pointer-events-none absolute top-0 right-2 w-8.5 text-[#E6D19C]/88 ayun-kanan z-10 drop-shadow-[0_0_10px_rgba(243,229,171,0.38)]"
                        fill="none" stroke="currentColor" stroke-width="1.2">
                        <line x1="22" y1="0" x2="22" y2="25" />
                        <circle cx="22" cy="27" r="2.2" />
                        <path d="M15 34 Q22 26 29 34 L32 55 Q22 65 12 55 Z" fill="currentColor" fill-opacity="0.18" />
                        <circle cx="22" cy="45" r="3.4" fill="#FFF4CC" stroke="none" opacity="0.92" />
                        <path d="M22 63 L22 77" />
                        <path d="M22 77 L25 84 L22 91 L19 84 Z" fill="currentColor" stroke="none" />
                    </svg>

                    {{-- Tajuk Nomor & Gelar Islami Ringkas di Atas Kubah Foto --}}
                    <div class="relative z-10 mb-3 flex items-center justify-center gap-2">
                        <span aria-hidden="true" class="h-px w-6 bg-gradient-to-r from-transparent to-[#E6D19C]/80"></span>
                        <span class="text-[8.5px] font-bold uppercase tracking-[0.34em] text-[#F3E5AB]/92">
                            {{ $m['nomor'] }} &middot; {{ $m['gelarArab'] }}
                        </span>
                        <span aria-hidden="true" class="h-px w-6 bg-gradient-to-l from-transparent to-[#E6D19C]/80"></span>
                    </div>

                    {{-- Kubah Mihrab Potret Berbingkai Ganda Emas + Mahkota Permata Arabesque --}}
                    <div data-gsap="potret" class="relative z-10 mx-auto flex items-center justify-center">
                        @if ($m['foto'])
                            <div class="relative">
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute -inset-2 rounded-t-[9.5rem] rounded-b-[1.55rem] border border-dashed border-[#E6D19C]/45"></span>
                                <div class="relative z-20 -mb-4 flex justify-center">
                                    <span
                                        class="inline-flex items-center justify-center rounded-full bg-[#0E3A36] border border-[#E6D19C]/85 p-1 shadow-[0_6px_14px_rgba(4,16,14,0.72)]">
                                        <img src="{{ $asetSyari['arabesque'] }}" alt="" aria-hidden="true"
                                            loading="lazy" decoding="async" class="w-7">
                                    </span>
                                </div>
                                <div
                                    class="p-[3.5px] rounded-t-[9rem] rounded-b-[1.35rem] bg-gradient-to-b from-[#F5E7B2] via-[#C5A059] to-[#8C6D32] shadow-[0_20px_38px_rgba(4,16,14,0.68)]">
                                    <div
                                        class="relative w-50 sm:w-54 aspect-[4/4.6] rounded-t-[8.7rem] rounded-b-[1.1rem] overflow-hidden bg-[#08221F]">
                                        <img src="{{ $m['foto'] }}" alt="{{ $m['lengkap'] }}" loading="lazy"
                                            decoding="async"
                                            class="w-full h-full object-cover object-top scale-[1.02] group-hover:scale-[1.06] transition duration-700">
                                        <span aria-hidden="true"
                                            class="pointer-events-none absolute inset-1.5 rounded-t-[8.3rem] rounded-b-[0.9rem] border border-[#F5E7B2]/38"></span>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="relative h-36 w-36 my-3 flex items-center justify-center">
                                <span aria-hidden="true"
                                    class="absolute inset-2 bg-gradient-to-br from-[#17564F] to-[#08221F] border-2 border-[#C5A059] shadow-lg"></span>
                                <span aria-hidden="true"
                                    class="absolute inset-2 rotate-45 bg-gradient-to-br from-[#17564F] to-[#08221F] border-2 border-[#C5A059] shadow-lg"></span>
                                <span aria-hidden="true" class="absolute inset-4 border border-[#E6D19C]/35"></span>
                                <div class="relative z-10 text-center">
                                    <span
                                        class="block text-[8px] uppercase tracking-[0.28em] text-[#E6D19C]/80">{{ $m['gelarArab'] }}</span>
                                    <span
                                        class="font-serif text-5xl font-bold text-[#F3E5AB] leading-none">{{ $m['inisial'] }}</span>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Lengkung Kubah Masjid Halus di Dasar Panggung Zamrud --}}
                    <svg aria-hidden="true" viewBox="0 0 420 30" preserveAspectRatio="none"
                        class="pointer-events-none absolute -bottom-px inset-x-0 w-full h-6 z-20">
                        <path
                            d="M 0,32 L 0,24 C 95,24 148,14 210,3 C 272,14 325,24 420,24 L 420,32 Z"
                            fill="#FCFEFD" />
                        <path
                            d="M 0,24 C 95,24 148,14 210,3 C 272,14 325,24 420,24"
                            fill="none" stroke="#C5A059" stroke-width="1.35" opacity="0.82" />
                    </svg>
                </div>

                {{-- Lencana Peran Mengapung di Puncak Lengkung Kubah --}}
                <div data-gsap="mekar" class="relative z-30 -mt-5 flex justify-center">
                    <span
                        class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#EFE0B4] via-[#D4B56E] to-[#EFE0B4] px-4.5 py-1 text-[10px] font-bold uppercase tracking-[0.26em] text-[#092623] border-2 border-[#FCFEFD] ring-1 ring-[#C5A059]/75 shadow-[0_10px_22px_-6px_rgba(14,58,54,0.48)]">
                        <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#0E3A36]"></span>
                        <span>{{ $m['peran'] }}</span>
                        <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#0E3A36]"></span>
                    </span>
                </div>

                {{-- Biodata Mempelai di Dalam Ruang Gading Berbingkai Arabesque --}}
                <div class="relative px-6 pt-4 pb-7 text-center space-y-2.5">
                    <svg aria-hidden="true" viewBox="0 0 40 40"
                        class="pointer-events-none absolute bottom-3 left-3 w-7 h-7 text-[#C5A059]/65" fill="none"
                        stroke="currentColor" stroke-width="1.2">
                        <path d="M2 16 V34 Q2 38 6 38 H24 M6 28 Q12 28 12 34" />
                    </svg>
                    <svg aria-hidden="true" viewBox="0 0 40 40"
                        class="pointer-events-none absolute bottom-3 right-3 w-7 h-7 text-[#C5A059]/65 -scale-x-100"
                        fill="none" stroke="currentColor" stroke-width="1.2">
                        <path d="M2 16 V34 Q2 38 6 38 H24 M6 28 Q12 28 12 34" />
                    </svg>

                    <div class="space-y-1">
                        <h3 data-gsap="{{ $m['gsapNama'] }}"
                            class="font-kaligrafi text-[2.85rem] sm:text-[3.1rem] leading-[1.06] text-[#0E3A36]">
                            {{ $m['panggilan'] }}
                        </h3>
                        <p data-gsap="teks" data-gsap-delay="0.06"
                            class="font-serif text-[1.02rem] sm:text-[1.1rem] font-bold tracking-wide text-[#16524C]">
                            {{ $m['lengkap'] }}
                        </p>
                    </div>

                    @if ($m['ayah'] || $m['ibu'])
                        <div data-gsap="teks" data-gsap-delay="0.08"
                            class="relative mx-auto max-w-[292px] rounded-2xl bg-[#EEF6F1]/88 border border-[#C5A059]/55 px-4 py-3 space-y-1 shadow-2xs">
                            <span aria-hidden="true"
                                class="absolute top-1.5 left-1.5 h-1 w-1 rotate-45 bg-[#C5A059]/80"></span>
                            <span aria-hidden="true"
                                class="absolute top-1.5 right-1.5 h-1 w-1 rotate-45 bg-[#C5A059]/80"></span>
                            <span aria-hidden="true"
                                class="absolute bottom-1.5 left-1.5 h-1 w-1 rotate-45 bg-[#C5A059]/80"></span>
                            <span aria-hidden="true"
                                class="absolute bottom-1.5 right-1.5 h-1 w-1 rotate-45 bg-[#C5A059]/80"></span>
                            <p class="text-[9px] font-bold uppercase tracking-[0.26em] text-[#9E7D40]">
                                {{ $m['labelOrtu'] }}
                            </p>
                            <p class="text-xs sm:text-[13px] font-semibold text-[#0E3A36]/88 leading-relaxed">
                                {{ $m['ayah'] }} &amp; {{ $m['ibu'] }}
                            </p>
                        </div>
                    @endif

                    @if ($m['instagram'] !== '')
                        <div data-gsap="mekar" data-gsap-delay="0.10" class="pt-1">
                            <a href="https://instagram.com/{{ $m['instagram'] }}" target="_blank" rel="noopener"
                                class="syari-tombol inline-flex items-center gap-2 rounded-full px-5 py-1.5 text-[11px] font-semibold tracking-wide transition active:scale-95">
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
            </article>

            @if ($loop->first)
                <div class="flex items-center justify-center gap-4 py-1" aria-hidden="true">
                    <span data-gsap="garis"
                        class="h-px flex-1 max-w-[82px] bg-gradient-to-r from-transparent via-[#C5A059]/70 to-[#C5A059]"></span>
                    <div data-gsap="mekar" class="relative h-14 w-14 flex items-center justify-center">
                        <span
                            class="absolute inset-1.5 border border-[#C5A059] bg-gradient-to-br from-[#16524C] to-[#0A2B28] shadow-md"></span>
                        <span
                            class="absolute inset-1.5 rotate-45 border border-[#C5A059] bg-gradient-to-br from-[#16524C] to-[#0A2B28] shadow-md"></span>
                        <span class="relative z-10 font-kaligrafi text-3xl text-[#F3E5AB] leading-none pt-0.5">&amp;</span>
                    </div>
                    <span data-gsap="garis"
                        class="h-px flex-1 max-w-[82px] bg-gradient-to-l from-transparent via-[#C5A059]/70 to-[#C5A059]"></span>
                </div>
            @endif
        @endforeach
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    <div data-slideshow-syari data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
        class="relative h-64 sm:h-72 w-full overflow-hidden bg-[#0E3A36]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Momen Bahagia {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                decoding="async" class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-top"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, rgba(247,251,248,0.36) 0%, rgba(14,58,54,0.44) 55%, #0E3A36 100%);">
        </div>
    </div>
@endif

@if ($undangan->fiturAktif('hitung_mundur') && $isoTarget)
    <section data-layout-countdown="mihrab" x-data="{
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
        class="relative bg-gradient-to-b from-[#0E3A36] to-[#0A2B28] shadow-[0_-2px_0_0_#0E3A36] text-[#F7FBF8] pt-12 pb-0 text-center overflow-hidden">
        <div class="relative z-10 max-w-md mx-auto px-6 pb-7 space-y-5">
            <img src="{{ $asetSyari['arabesque'] }}" alt="" loading="lazy" decoding="async"
                data-gsap="turun" class="w-12 mx-auto drop-shadow-lg">

            <div data-gsap="naik" class="space-y-1">
                <p class="text-[10px] font-bold uppercase tracking-[0.36em] text-[#E6D19C]">Menuju Hari Bahagia</p>
                <h2 class="font-kaligrafi text-5xl text-white leading-tight">
                    {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}</h2>
            </div>

            <div class="grid grid-cols-4 gap-2.5 pt-1 panggung-3d">
                @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                    <div data-gsap="mekar" data-gsap-delay="{{ number_format($loop->index * 0.07, 2, '.', '') }}"
                        class="rounded-t-full rounded-b-2xl bg-gradient-to-b from-[#F5E6BC] via-[#E5C982] to-[#CFA858] text-[#092623] border border-[#FFF8E4]/75 pt-5 pb-3.5 px-1 shadow-lg">
                        <div class="font-serif text-2xl sm:text-[1.75rem] font-bold leading-none"
                            x-text="{{ $var }}"
                            x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                            00</div>
                        <div class="mt-2 text-[9px] uppercase tracking-[0.2em] font-bold text-[#0E3A36]/85">
                            {{ $label }}</div>
                    </div>
                @endforeach
            </div>

            <p data-gsap="teks" class="text-xs text-[#F7FBF8]/82 max-w-xs mx-auto leading-relaxed pt-1">
                {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Merupakan kehormatan dan keberkahan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.') }}
            </p>

            @if ($googleCalUrl)
                <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-1">
                    <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                        class="syari-tombol-emas inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs sm:text-sm font-bold uppercase tracking-wider transition active:scale-95">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="18" height="18" x="3" y="4" rx="2" />
                            <path d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                        <span>Simpan ke Kalender</span>
                    </a>
                </div>
            @endif
        </div>

        {{-- Perbatasan Lengkungan Mihrab Andalusia & Kubah Pengapit Membuka Rangkaian Acara (#F7FBF8) --}}
        <div aria-hidden="true" class="relative z-20 w-full leading-none -mb-px mt-1">
            <svg viewBox="0 0 460 72" preserveAspectRatio="none" class="block w-full h-[54px] sm:h-[62px]">
                <path
                    d="M 0,72 L 0,56 C 42,56 64,40 96,40 C 128,40 148,54 176,54 C 194,32 212,20 230,8 C 248,20 266,32 284,54 C 312,54 332,40 364,40 C 396,40 418,56 460,56 L 460,72 Z"
                    fill="#E6D19C" fill-opacity="0.16" />
                <path
                    d="M 0,74 L 0,62 C 36,62 56,50 88,50 C 120,50 144,60 172,58 C 190,40 210,28 230,15 C 250,28 270,40 288,58 C 316,60 340,50 372,50 C 404,50 424,62 460,62 L 460,74 Z"
                    fill="#F7FBF8" />
                <path
                    d="M 0,62 C 36,62 56,50 88,50 C 120,50 144,60 172,58 C 190,40 210,28 230,15 C 250,28 270,40 288,58 C 316,60 340,50 372,50 C 404,50 424,62 460,62"
                    fill="none" stroke="#D4B56E" stroke-width="1.65" stroke-linecap="round" />
                <path d="M 230,5 L 233.2,9.8 L 230,14.6 L 226.8,9.8 Z" fill="#F5E6B8" />
                <circle cx="88" cy="43" r="1.8" fill="#E6D19C" />
                <circle cx="372" cy="43" r="1.8" fill="#E6D19C" />
            </svg>
        </div>
    </section>
@endif

@if ($undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty())
    <section data-layout-acara="mihrab" class="relative -mt-px bg-[#F7FBF8] syari-pola-zellige px-4 pt-6 pb-14 overflow-hidden">
        <div class="max-w-md mx-auto space-y-7">
            <div class="text-center space-y-2">
                <img src="{{ $asetSyari['arabesque'] }}" alt="" loading="lazy" decoding="async"
                    data-gsap="turun" class="w-11 mx-auto opacity-95">
                <div data-gsap="mekar" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C5A059]"></span>
                    <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#9E7D40]">InsyaAllah Dilaksanakan
                        Pada</p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C5A059]"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-serif text-[2rem] sm:text-[2.15rem] font-bold leading-tight text-[#0E3A36]">
                    {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}
                </h2>
            </div>

            <div class="space-y-7">
                @foreach ($undangan->daftarAcara as $acara)
                    @php
                        $nomorAcara = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                    @endphp
                    <article
                        class="relative rounded-t-[6.8rem] rounded-b-[1.9rem] bg-[#FCFEFD] border-2 border-[#C5A059]/80 text-center text-[#0E3A36] shadow-[0_24px_54px_-20px_rgba(14,58,54,0.28)] overflow-hidden kartu-3d">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-1.5 rounded-t-[6.3rem] rounded-b-[1.5rem] border border-[#C5A059]/30"></span>

                        {{-- Kanopi Mihrab Zamrud & Lentera Andalus --}}
                        <div
                            class="relative m-2.5 mb-0 rounded-t-[6.1rem] rounded-b-[1.35rem] bg-gradient-to-b from-[#16544D] via-[#0E3A36] to-[#08221F] border-b border-[#E6D19C]/45 pt-7 pb-11 px-5 text-white overflow-hidden">
                            <img src="{{ $asetSyari['latarHeroPolos'] }}" alt="" aria-hidden="true"
                                class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center opacity-[0.15]">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                style="background: radial-gradient(ellipse 76% 62% at 50% 8%, rgba(243,229,171,0.22) 0%, rgba(14,58,54,0.12) 52%, rgba(6,24,22,0.5) 100%);">
                            </div>

                            {{-- Kisi Geometri Islami Halus --}}
                            <svg aria-hidden="true" viewBox="0 0 360 190" preserveAspectRatio="none"
                                class="pointer-events-none absolute inset-0 h-full w-full text-[#F3E5AB] opacity-[0.13]">
                                <defs>
                                    <pattern id="syariAcaraLattice-{{ $loop->iteration }}" width="40"
                                        height="40" patternUnits="userSpaceOnUse">
                                        <path d="M20 0 L40 20 L20 40 L0 20 Z" fill="none" stroke="currentColor"
                                            stroke-width="0.65" />
                                        <circle cx="20" cy="20" r="3" fill="none" stroke="currentColor"
                                            stroke-width="0.55" />
                                    </pattern>
                                </defs>
                                <rect width="360" height="190"
                                    fill="url(#syariAcaraLattice-{{ $loop->iteration }})" />
                            </svg>

                            <span aria-hidden="true"
                                class="pointer-events-none absolute inset-2 rounded-t-[5.6rem] rounded-b-[1rem] border border-[#E6D19C]/35"></span>

                            {{-- Lentera Fanous Gantung Kiri & Kanan --}}
                            <svg aria-hidden="true" viewBox="0 0 36 88"
                                class="pointer-events-none absolute top-0 left-12 sm:left-14 w-6 text-[#F3E5AB]/90 syari-lentera-ayun"
                                fill="none" stroke="currentColor" stroke-width="1.2">
                                <line x1="18" y1="0" x2="18" y2="26" />
                                <path d="M13 28 L18 23 L23 28" />
                                <path d="M11.5 34 Q18 28 24.5 34 L25.5 49 Q18 57 10.5 49 Z" fill="currentColor"
                                    fill-opacity="0.2" />
                                <circle cx="18" cy="42" r="2.2" fill="#F3E5AB" stroke="none" />
                                <path d="M18 56 L18 67" />
                                <circle cx="18" cy="69" r="1.4" fill="#F3E5AB" stroke="none" />
                            </svg>
                            <svg aria-hidden="true" viewBox="0 0 36 88"
                                class="pointer-events-none absolute top-0 right-12 sm:right-14 w-6 text-[#F3E5AB]/90 syari-lentera-ayun"
                                style="animation-delay: 1.4s;" fill="none" stroke="currentColor" stroke-width="1.2">
                                <line x1="18" y1="0" x2="18" y2="20" />
                                <path d="M13 22 L18 17 L23 22" />
                                <path d="M11.5 28 Q18 22 24.5 28 L25.5 43 Q18 51 10.5 43 Z" fill="currentColor"
                                    fill-opacity="0.2" />
                                <circle cx="18" cy="36" r="2.2" fill="#F3E5AB" stroke="none" />
                                <path d="M18 50 L18 60" />
                                <circle cx="18" cy="62" r="1.4" fill="#F3E5AB" stroke="none" />
                            </svg>

                            <div class="relative z-10 space-y-2">
                                {{-- Lencana Kubah Rub el Hizb --}}
                                <div data-gsap="turun"
                                    class="relative mx-auto h-12 w-12 flex items-center justify-center">
                                    <span aria-hidden="true"
                                        class="absolute inset-1 bg-[#092421] border border-[#E6D19C]/90 shadow-[0_6px_16px_rgba(0,0,0,0.35)]"></span>
                                    <span aria-hidden="true"
                                        class="absolute inset-1 rotate-45 bg-[#092421] border border-[#E6D19C]/90"></span>
                                    <svg class="relative z-10 w-5 h-5 text-[#F3E5AB]" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.65"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 2.8c2.2 2.6 5.2 4.4 5.2 7.8V20H6.8v-9.4C6.8 7.2 9.8 5.4 12 2.8Z" />
                                        <path d="M9.8 20v-4.2a2.2 2.2 0 0 1 4.4 0V20" />
                                        <path d="M4 20h16" />
                                    </svg>
                                </div>

                                <div data-gsap="teks" class="flex items-center justify-center gap-2 pt-0.5">
                                    <span class="h-px w-6 bg-gradient-to-r from-transparent to-[#E6D19C]/80"></span>
                                    <p class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#F3E5AB]">
                                        Acara {{ $nomorAcara }}
                                    </p>
                                    <span class="h-px w-6 bg-gradient-to-l from-transparent to-[#E6D19C]/80"></span>
                                </div>

                                <h3 data-gsap="mekar" data-gsap-delay="0.06"
                                    class="font-serif text-[1.48rem] sm:text-[1.68rem] font-bold leading-snug text-white px-2 drop-shadow-[0_2px_10px_rgba(0,0,0,0.45)]">
                                    {{ $acara->nama_acara }}
                                </h3>
                            </div>
                        </div>

                        {{-- Plakat Tanggal Rub el Hizb Mengambang --}}
                        <div class="relative z-20 -mt-6 px-4 sm:px-5">
                            <div
                                class="relative rounded-2xl bg-[#FCFEFD] border border-[#C5A059]/75 px-3.5 py-3.5 shadow-[0_14px_30px_-14px_rgba(14,58,54,0.24)]">
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute top-1.5 left-1.5 h-1.5 w-1.5 rotate-45 bg-[#C5A059]/70"></span>
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute top-1.5 right-1.5 h-1.5 w-1.5 rotate-45 bg-[#C5A059]/70"></span>
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute bottom-1.5 left-1.5 h-1.5 w-1.5 rotate-45 bg-[#C5A059]/70"></span>
                                <span aria-hidden="true"
                                    class="pointer-events-none absolute bottom-1.5 right-1.5 h-1.5 w-1.5 rotate-45 bg-[#C5A059]/70"></span>

                                <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-2">
                                    <div data-gsap="kiri" class="border-r border-[#C5A059]/35 pr-2 space-y-0.5">
                                        <p class="text-[8.5px] font-bold uppercase tracking-[0.26em] text-[#9E7D40]">
                                            Hari
                                        </p>
                                        <p
                                            class="font-serif text-sm sm:text-[15px] font-bold text-[#0E3A36] whitespace-nowrap">
                                            {{ $acara->tanggal_acara->locale('id')->translatedFormat('l') }}
                                        </p>
                                    </div>

                                    <div data-gsap="mekar" data-gsap-delay="0.05"
                                        class="px-1.5 flex items-center justify-center">
                                        <div class="relative h-12 w-12 flex items-center justify-center">
                                            <span aria-hidden="true"
                                                class="absolute inset-0.5 rounded-[3px] bg-[#0E3A36] border border-[#C5A059]"></span>
                                            <span aria-hidden="true"
                                                class="absolute inset-0.5 rotate-45 rounded-[3px] bg-[#0E3A36] border border-[#C5A059] shadow-sm"></span>
                                            <span
                                                class="relative z-10 font-serif text-[1.35rem] font-bold text-[#F3E5AB] leading-none tabular-nums">
                                                {{ $acara->tanggal_acara->format('d') }}
                                            </span>
                                        </div>
                                    </div>

                                    <div data-gsap="kanan" class="border-l border-[#C5A059]/35 pl-2 space-y-0.5">
                                        <p class="text-[8.5px] font-bold uppercase tracking-[0.26em] text-[#9E7D40]">
                                            Bulan
                                        </p>
                                        <p
                                            class="font-serif text-sm sm:text-[15px] font-bold uppercase text-[#0E3A36] whitespace-nowrap">
                                            {{ $acara->tanggal_acara->locale('id')->translatedFormat('M Y') }}
                                        </p>
                                    </div>
                                </div>

                                <div data-gsap="naik" data-gsap-delay="0.06"
                                    class="mt-3 pt-2.5 border-t border-dashed border-[#C5A059]/45 flex justify-center">
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-full bg-[#EEF6F1] border border-[#C5A059]/50 px-3.5 py-1 text-[11px] font-bold tracking-[0.04em] text-[#0E3A36] whitespace-nowrap">
                                        <svg class="w-3.5 h-3.5 text-[#9E7D40] shrink-0" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2"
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
                        <div class="relative px-5 pt-4 pb-6 space-y-2.5">
                            <svg aria-hidden="true" viewBox="0 0 40 40"
                                class="pointer-events-none absolute bottom-3 left-3.5 w-7 h-7 text-[#C5A059]/45"
                                fill="none" stroke="currentColor" stroke-width="1.2">
                                <path d="M4 22 V36 H18" />
                                <path d="M8 28 Q8 32 12 32" />
                                <circle cx="4" cy="36" r="1.6" fill="currentColor" stroke="none" />
                            </svg>
                            <svg aria-hidden="true" viewBox="0 0 40 40"
                                class="pointer-events-none absolute bottom-3 right-3.5 w-7 h-7 text-[#C5A059]/45"
                                fill="none" stroke="currentColor" stroke-width="1.2">
                                <path d="M36 22 V36 H22" />
                                <path d="M32 28 Q32 32 28 32" />
                                <circle cx="36" cy="36" r="1.6" fill="currentColor" stroke="none" />
                            </svg>

                            <div data-gsap="turun" class="flex justify-center">
                                <span
                                    class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#EEF6F1] border border-[#C5A059]/60 text-[#0E3A36] shadow-xs">
                                    <svg class="w-4 h-4 text-[#9E7D40]" viewBox="0 0 24 24" fill="currentColor"
                                        aria-hidden="true">
                                        <path
                                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                    </svg>
                                </span>
                            </div>

                            <p data-gsap="naik"
                                class="font-serif text-[1.06rem] sm:text-[1.14rem] font-bold text-[#0E3A36] leading-snug px-2">
                                {{ $acara->nama_tempat }}
                            </p>
                            <p data-gsap="teks" data-gsap-delay="0.06"
                                class="text-xs sm:text-[13px] text-[#0E3A36]/75 leading-relaxed max-w-[285px] mx-auto">
                                {{ $acara->alamat_lengkap }}
                            </p>

                            @if ($acara->link_maps)
                                <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-2">
                                    <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                        class="syari-tombol-emas inline-flex items-center gap-2 rounded-full border border-[#B99348]/70 px-6 py-2.5 text-[11px] font-bold uppercase tracking-[0.14em] transition active:scale-95">
                                        <svg class="w-3.5 h-3.5 text-[#092623]" viewBox="0 0 24 24"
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
    <section class="relative z-10 py-12 px-5 space-y-6">
        @if ($adaDressCode)
            <div data-section-dress-code="mihrab" data-gsap="kartu"
                class="relative max-w-md mx-auto rounded-[1.75rem] border-2 border-[#C5A059]/75 bg-[#F8FCF9]/96 backdrop-blur-xs px-6 py-9 text-center text-[#0E3A36] shadow-[0_24px_50px_-18px_rgba(8,34,31,0.42)] space-y-4 overflow-hidden kartu-3d">
                <span aria-hidden="true"
                    class="pointer-events-none absolute top-3 left-3 h-3.5 w-3.5 border-t border-l border-[#C5A059]/70"></span>
                <span aria-hidden="true"
                    class="pointer-events-none absolute top-3 right-3 h-3.5 w-3.5 border-t border-r border-[#C5A059]/70"></span>
                <span aria-hidden="true"
                    class="pointer-events-none absolute bottom-3 left-3 h-3.5 w-3.5 border-b border-l border-[#C5A059]/70"></span>
                <span aria-hidden="true"
                    class="pointer-events-none absolute bottom-3 right-3 h-3.5 w-3.5 border-b border-r border-[#C5A059]/70"></span>

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.35rem] sm:text-[2.55rem] text-[#0E3A36] leading-tight">
                    Dress Code</h2>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 text-xs sm:text-sm text-[#0E3A36]/80 leading-relaxed max-w-xs mx-auto">
                        {{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="relative z-10 flex items-center justify-center gap-3.5 pt-2">
                        @foreach ($dressCodeWarna as $hex)
                            <span data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}"
                                title="{{ $hex }}"
                                class="h-11 w-11 rounded-full ring-2 ring-white shadow-[0_6px_14px_rgba(14,58,54,0.22)] border border-[#C5A059]/60"
                                style="background-color: {{ $hex }};"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="relative max-w-md mx-auto overflow-hidden rounded-[1.75rem] border-2 border-[#C5A059]/75 bg-[#F8FCF9]/96 backdrop-blur-xs px-6 py-9 text-center text-[#0E3A36] shadow-[0_24px_50px_-18px_rgba(8,34,31,0.42)] space-y-3 kartu-3d">
                <span aria-hidden="true"
                    class="pointer-events-none absolute top-3 left-3 h-3.5 w-3.5 border-t border-l border-[#C5A059]/70"></span>
                <span aria-hidden="true"
                    class="pointer-events-none absolute top-3 right-3 h-3.5 w-3.5 border-t border-r border-[#C5A059]/70"></span>
                <span aria-hidden="true"
                    class="pointer-events-none absolute bottom-3 left-3 h-3.5 w-3.5 border-b border-l border-[#C5A059]/70"></span>
                <span aria-hidden="true"
                    class="pointer-events-none absolute bottom-3 right-3 h-3.5 w-3.5 border-b border-r border-[#C5A059]/70"></span>

                <h2 data-gsap="naik"
                    class="relative z-10 font-kaligrafi text-[2.35rem] sm:text-[2.55rem] text-[#0E3A36] leading-tight">
                    Live Streaming</h2>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="relative z-10 text-xs sm:text-sm text-[#0E3A36]/80 leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.08" class="relative z-10 pt-2">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="syari-tombol inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-semibold tracking-wide transition active:scale-95">
                        <svg class="w-4 h-4 shrink-0 text-[#E6D19C]" viewBox="0 0 24 24" fill="none"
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
    {{-- Perbatasan Kubah Masjid Andalus: Latar Hero -> Cerita Cinta --}}
    <div aria-hidden="true" class="relative z-10 -mb-px w-full overflow-hidden leading-none pointer-events-none">
        <svg viewBox="0 0 420 58" preserveAspectRatio="none" class="block h-12 sm:h-14 w-full">
            <path
                d="M0 58 L0 44 Q42 44 64 29 Q86 44 128 42 Q168 38 210 9 Q252 38 292 42 Q334 44 356 29 Q378 44 420 44 L420 58 Z"
                fill="#F7FBF8" />
            <path
                d="M0 44 Q42 44 64 29 Q86 44 128 42 Q168 38 210 9 Q252 38 292 42 Q334 44 356 29 Q378 44 420 44"
                fill="none" stroke="#C5A059" stroke-opacity="0.88" stroke-width="1.6" />
            <path d="M164 41 Q188 34 210 16 Q232 34 256 41" fill="none" stroke="#C5A059" stroke-opacity="0.38"
                stroke-width="1" />
            <line x1="210" y1="2.5" x2="210" y2="9" stroke="#C5A059" stroke-width="1.3" />
            <circle cx="210" cy="4.5" r="2.2" fill="#E6D19C" stroke="#9E7D40" stroke-width="0.9" />
            <circle cx="64" cy="25" r="1.6" fill="#C5A059" />
            <circle cx="356" cy="25" r="1.6" fill="#C5A059" />
        </svg>
    </div>

    <section data-layout-cerita="mihrab" class="relative bg-[#F7FBF8] syari-pola-zellige px-4 pt-5 pb-14 overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 80% 48% at 50% 45%, rgba(197,160,89,0.11) 0%, transparent 72%);">
        </div>
        <svg aria-hidden="true" viewBox="0 0 48 48"
            class="pointer-events-none absolute top-3 left-3 w-8 h-8 text-[#C5A059]/55" fill="none"
            stroke="currentColor" stroke-width="1.2">
            <path d="M4 26 V4 H26" />
            <path d="M9 18 Q9 9 18 9" />
            <circle cx="4" cy="4" r="1.8" fill="currentColor" stroke="none" />
        </svg>
        <svg aria-hidden="true" viewBox="0 0 48 48"
            class="pointer-events-none absolute top-3 right-3 w-8 h-8 text-[#C5A059]/55" fill="none"
            stroke="currentColor" stroke-width="1.2">
            <path d="M44 26 V4 H22" />
            <path d="M39 18 Q39 9 30 9" />
            <circle cx="44" cy="4" r="1.8" fill="currentColor" stroke="none" />
        </svg>

        <div class="relative z-10 max-w-md mx-auto">
            <div data-scroll-scrub class="text-center mb-7 overflow-hidden py-1 space-y-2">
                <div data-gsap="turun" class="flex items-center justify-center gap-3" aria-hidden="true">
                    <span class="h-px w-10 bg-gradient-to-r from-transparent to-[#C5A059]/80"></span>
                    <img src="{{ $asetSyari['arabesque'] }}" alt="" loading="lazy" decoding="async"
                        class="w-10 h-10 object-contain drop-shadow-xs">
                    <span class="h-px w-10 bg-gradient-to-l from-transparent to-[#C5A059]/80"></span>
                </div>
                <div data-gsap="kiri">
                    <div class="scroll-scrub-kiri flex items-center justify-center gap-2.5">
                        <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C5A059]"></span>
                        <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#9E7D40]">
                            Kisah Kami</p>
                        <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C5A059]"></span>
                    </div>
                </div>
                <div data-gsap="kanan" data-gsap-delay="0.06">
                    <h2 class="scroll-scrub-kanan font-kaligrafi text-[2.65rem] sm:text-[2.95rem] leading-tight text-[#0E3A36]">
                        {{ $undangan->teksKustom('judul_cerita', 'Cerita Cinta') }}</h2>
                </div>
                <p data-gsap="teks" data-gsap-delay="0.09"
                    class="text-xs text-[#0E3A36]/75 max-w-xs mx-auto leading-relaxed">
                    Lembaran perjalanan singkat yang merangkai pertemuan kami hingga melangkah ke pelaminan.
                </p>
            </div>

            <div data-pilar-mihrab class="relative pt-1 pb-4">
                <div data-pilar-rel aria-hidden="true"
                    class="pointer-events-none absolute top-3 bottom-12 left-1/2 -translate-x-1/2 w-5 z-0 flex justify-center">
                    <span
                        class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[5px] border-x border-[#C5A059]/35"></span>
                    <span
                        class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[2px] bg-[#C5A059]/22 rounded-full"></span>
                    <span data-pilar-isi
                        class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-[3px] origin-top rounded-full bg-gradient-to-b from-[#E6D19C] via-[#C5A059] to-[#0E3A36] shadow-[0_0_12px_rgba(197,160,89,0.75)]"
                        style="transform: scaleY(0);"></span>
                    <div data-pilar-cahaya
                        class="absolute left-1/2 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300"
                        style="top: 0%;">
                        <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#E6D19C]/75"></span>
                        <span
                            class="relative h-2.5 w-2.5 rotate-45 bg-[#FFFDF5] border-2 border-[#B99348] shadow-[0_0_14px_rgba(230,209,156,0.95)]"></span>
                    </div>
                </div>

                <div class="relative z-10 flex justify-center mb-12">
                    <span aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#0E3A36] border-2 border-[#E6D19C] shadow-[0_0_0_5px_rgba(197,160,89,0.22)]">
                        <span class="h-1.5 w-1.5 rotate-45 bg-[#F7FBF8]"></span>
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
                            $fotoDiKiri = $idx % 2 === 0;
                            $keteranganModal = trim(
                                ($cerita['judul'] ?? 'Cerita Cinta') .
                                    (!empty($cerita['tanggal']) ? ' — ' . $cerita['tanggal'] : ''),
                            );
                        @endphp

                        <div data-pilar-bab class="relative">
                            {{-- Mahkota Rub el Hizb Bernomor di Puncak Kartu (Mengikuti Progres Scroll) --}}
                            <div data-pilar-mahkota aria-hidden="true"
                                class="pilar-mahkota absolute -top-4 left-1/2 -translate-x-1/2 z-30 flex h-9 w-9 items-center justify-center">
                                <span
                                    class="pilar-mahkota-bintang absolute inset-1 bg-[#FCFEFD] border-[1.5px] border-[#C5A059]/90 shadow-sm"></span>
                                <span
                                    class="pilar-mahkota-bintang pilar-mahkota-bintang-2 absolute inset-1 rotate-45 bg-[#FCFEFD] border-[1.5px] border-[#C5A059]/90"></span>
                                <span
                                    class="pilar-mahkota-angka relative z-10 font-serif text-[10.5px] font-bold text-[#0E3A36] transition-colors duration-300">
                                    {{ $nomorBab }}
                                </span>
                            </div>

                            <article data-pilar-kartu data-gsap="{{ $fotoDiKiri ? 'kiri' : 'kanan' }}"
                                class="pilar-kartu relative rounded-t-[2.15rem] rounded-b-[1.75rem] bg-[#FCFEFD] border-2 border-[#C5A059]/80 shadow-[0_22px_48px_-18px_rgba(14,58,54,0.28)] overflow-hidden kartu-3d">
                                {{-- Pita Kepala Manuskrip Zamrud-Emas --}}
                                <div
                                    class="relative bg-gradient-to-r from-[#0A2926] via-[#134A44] to-[#0A2926] px-4 pt-6 pb-3 border-b border-[#E6D19C]/45 overflow-hidden">
                                    <svg aria-hidden="true" viewBox="0 0 360 64" preserveAspectRatio="none"
                                        class="pointer-events-none absolute inset-0 h-full w-full text-[#F3E5AB] opacity-[0.11]">
                                        <defs>
                                            <pattern id="syariCeritaLattice-{{ $loop->iteration }}" width="32"
                                                height="32" patternUnits="userSpaceOnUse">
                                                <path d="M16 0 L32 16 L16 32 L0 16 Z" fill="none"
                                                    stroke="currentColor" stroke-width="0.65" />
                                                <circle cx="16" cy="16" r="2.2" fill="none"
                                                    stroke="currentColor" stroke-width="0.55" />
                                            </pattern>
                                        </defs>
                                        <rect width="360" height="64"
                                            fill="url(#syariCeritaLattice-{{ $loop->iteration }})" />
                                    </svg>

                                    <div class="relative z-10 flex items-center justify-between gap-2">
                                        <span
                                            class="inline-flex items-center gap-1.5 text-[9.5px] font-bold uppercase tracking-[0.26em] text-[#F3E5AB]">
                                            <span aria-hidden="true" class="h-1.5 w-1.5 rotate-45 bg-[#E6D19C]"></span>
                                            <span>Fase {{ $nomorBab }}</span>
                                        </span>
                                        @if (!empty($cerita['tanggal']))
                                            <span
                                                class="inline-flex items-center rounded-full bg-[#FCFEFD]/12 backdrop-blur-xs border border-[#E6D19C]/55 px-2.5 py-0.5 text-[9.5px] font-semibold tracking-wider text-[#FFF8E3]">
                                                {{ $cerita['tanggal'] }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                @if ($urlFotoBab)
                                    {{-- Bingkai Potret Lengkung Mihrab di Atas Panggung Zamrud --}}
                                    <div
                                        class="relative bg-gradient-to-b from-[#0E3A36] via-[#0B2E2B] to-[#08221F] px-3.5 pt-3.5 pb-6 overflow-hidden">
                                        <button type="button"
                                            @click="bukaGaleri(@js($urlFotoBab), @js($keteranganModal))"
                                            aria-label="Lihat foto {{ $cerita['judul'] ?? 'Cerita Cinta' }}"
                                            class="group relative block w-full overflow-hidden rounded-t-[2.4rem] rounded-b-xl border-[1.5px] border-[#E6D19C]/80 bg-[#08221F] shadow-[0_14px_30px_-10px_rgba(4,18,16,0.75)] cursor-pointer text-left">
                                            <div class="relative aspect-[16/10] w-full overflow-hidden">
                                                <img src="{{ $urlFotoBab }}"
                                                    alt="{{ $cerita['judul'] ?? 'Kisah Pertemuan' }}" loading="lazy"
                                                    decoding="async"
                                                    class="pilar-potret-img w-full h-full object-cover object-[50%_24%] group-hover:scale-105 transition duration-700">
                                                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                                    style="background: linear-gradient(180deg, rgba(8,34,31,0.12) 0%, transparent 45%, rgba(8,34,31,0.42) 100%);">
                                                </div>
                                                <span aria-hidden="true"
                                                    class="pointer-events-none absolute inset-1.5 rounded-t-[2rem] rounded-b-[9px] border border-[#FFF8E3]/40"></span>
                                            </div>
                                        </button>

                                        {{-- Transisi Kubah Masjid Bawah ke Lembaran Gading --}}
                                        <svg aria-hidden="true" viewBox="0 0 360 24" preserveAspectRatio="none"
                                            class="pointer-events-none absolute inset-x-0 bottom-0 h-5 w-full">
                                            <path
                                                d="M0 24 L0 14 Q64 18 124 12 Q156 8 180 2 Q204 8 236 12 Q296 18 360 14 L360 24 Z"
                                                fill="#FCFEFD" />
                                            <path
                                                d="M0 14 Q64 18 124 12 Q156 8 180 2 Q204 8 236 12 Q296 18 360 14"
                                                fill="none" stroke="#E6D19C" stroke-opacity="0.75"
                                                stroke-width="1.25" />
                                        </svg>
                                    </div>
                                @endif

                                {{-- Lembaran Narasi Gading Berbingkai Siku Filigri Emas --}}
                                <div class="relative bg-[#FCFEFD] px-5 pt-3.5 pb-5 text-center space-y-2.5 overflow-hidden">
                                    <span aria-hidden="true"
                                        class="pointer-events-none select-none absolute -bottom-2 right-4 font-serif text-[4.25rem] font-bold leading-none text-[#C5A059]/12">
                                        {{ $nomorBab }}
                                    </span>
                                    <svg aria-hidden="true" viewBox="0 0 40 40"
                                        class="pointer-events-none absolute bottom-2.5 left-2.5 w-6 h-6 text-[#C5A059]/55"
                                        fill="none" stroke="currentColor" stroke-width="1.2">
                                        <path d="M4 22 V36 H18" />
                                        <path d="M8 28 Q8 32 12 32" />
                                        <circle cx="4" cy="36" r="1.5" fill="currentColor" stroke="none" />
                                    </svg>
                                    <svg aria-hidden="true" viewBox="0 0 40 40"
                                        class="pointer-events-none absolute bottom-2.5 right-2.5 w-6 h-6 text-[#C5A059]/55"
                                        fill="none" stroke="currentColor" stroke-width="1.2">
                                        <path d="M36 22 V36 H22" />
                                        <path d="M32 28 Q32 32 28 32" />
                                        <circle cx="36" cy="36" r="1.5" fill="currentColor" stroke="none" />
                                    </svg>

                                    <h3
                                        class="relative z-10 font-serif text-[1.22rem] sm:text-[1.32rem] font-bold text-[#0E3A36] leading-snug px-2">
                                        {{ $cerita['judul'] ?? '' }}
                                    </h3>

                                    <div class="relative z-10 flex items-center justify-center gap-2 px-10"
                                        aria-hidden="true">
                                        <span
                                            class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C5A059]/75"></span>
                                        <span class="h-1.5 w-1.5 rotate-45 bg-[#C5A059]"></span>
                                        <span
                                            class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C5A059]/75"></span>
                                    </div>

                                    <p
                                        class="relative z-10 text-xs sm:text-[13px] text-[#0E3A36]/82 leading-[1.74] max-w-[295px] mx-auto">
                                        {{ $cerita['cerita'] ?? '' }}
                                    </p>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="relative z-10 mt-12 flex flex-col items-center gap-2">
                    <div data-pilar-akhir aria-hidden="true"
                        class="pilar-akhir flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-b from-[#16564F] to-[#0A2E2B] border-2 border-[#E6D19C] text-[#F7FBF8] shadow-md">
                        <svg class="w-4 h-4 text-[#E6D19C]" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 2.25l2.38 3.68 4.35-.53-1.46 4.13 3.23 2.97-3.23 2.97 1.46 4.13-4.35-.53L12 22.75l-2.38-3.68-4.35.53 1.46-4.13L3.5 12.5l3.23-2.97-1.46-4.13 4.35.53L12 2.25z" />
                        </svg>
                    </div>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.28em] text-[#9E7D40]">
                        InsyaAllah Menuju Akad
                    </p>
                </div>
            </div>
        </div>
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    @php
        $daftarFotoGaleri = $undangan->daftarGaleri->values();
        $jumlahFotoGaleri = $daftarFotoGaleri->count();
        $blokGaleriSyari = [];
        $cursorGaleri = 0;

        if ($jumlahFotoGaleri === 2) {
            $blokGaleriSyari[] = ['tipe' => 'pair-kiri', 'items' => [$daftarFotoGaleri[0], $daftarFotoGaleri[1]]];
            $cursorGaleri = 2;
        } else {
            $blokGaleriSyari[] = ['tipe' => 'lebar', 'items' => [$daftarFotoGaleri[0]]];
            $cursorGaleri = 1;
            $polaGaleri = ['trio-kiri', 'pair-kiri', 'trio-kanan', 'pair-kanan'];
            $idxPola = 0;

            while ($cursorGaleri < $jumlahFotoGaleri) {
                $sisaGaleri = $jumlahFotoGaleri - $cursorGaleri;
                $tipeSaatIni = $polaGaleri[$idxPola % count($polaGaleri)];

                if ($sisaGaleri === 1) {
                    $blokGaleriSyari[] = ['tipe' => 'lebar', 'items' => [$daftarFotoGaleri[$cursorGaleri]]];
                    $cursorGaleri += 1;
                } elseif ($sisaGaleri === 2) {
                    $blokGaleriSyari[] = [
                        'tipe' => $idxPola % 2 === 0 ? 'pair-kiri' : 'pair-kanan',
                        'items' => [$daftarFotoGaleri[$cursorGaleri], $daftarFotoGaleri[$cursorGaleri + 1]],
                    ];
                    $cursorGaleri += 2;
                } elseif (in_array($tipeSaatIni, ['trio-kiri', 'trio-kanan'], true) && $sisaGaleri >= 3) {
                    $blokGaleriSyari[] = [
                        'tipe' => $tipeSaatIni,
                        'items' => [
                            $daftarFotoGaleri[$cursorGaleri],
                            $daftarFotoGaleri[$cursorGaleri + 1],
                            $daftarFotoGaleri[$cursorGaleri + 2],
                        ],
                    ];
                    $cursorGaleri += 3;
                } else {
                    $blokGaleriSyari[] = [
                        'tipe' => $tipeSaatIni,
                        'items' => [$daftarFotoGaleri[$cursorGaleri], $daftarFotoGaleri[$cursorGaleri + 1]],
                    ];
                    $cursorGaleri += 2;
                }

                $idxPola++;
            }
        }
    @endphp

    {{-- Perbatasan Kubah Mihrab Andalus: Cerita Cinta -> Our Gallery --}}
    <div aria-hidden="true"
        class="relative z-10 -mt-px -mb-px w-full bg-[#F7FBF8] overflow-hidden leading-none pointer-events-none">
        <svg viewBox="0 0 420 56" preserveAspectRatio="none" class="block h-12 sm:h-14 w-full">
            <path
                d="M0 56 L0 42 Q40 42 62 28 Q84 42 126 40 Q168 36 210 9 Q252 36 294 40 Q336 42 358 28 Q380 42 420 42 L420 56 Z"
                fill="#08221F" />
            <path
                d="M0 42 Q40 42 62 28 Q84 42 126 40 Q168 36 210 9 Q252 36 294 40 Q336 42 358 28 Q380 42 420 42"
                fill="none" stroke="#E6D19C" stroke-opacity="0.88" stroke-width="1.6" />
            <path d="M166 39 Q188 32 210 16 Q232 32 254 39" fill="none" stroke="#E6D19C" stroke-opacity="0.4"
                stroke-width="1" />
            <line x1="210" y1="2.5" x2="210" y2="9" stroke="#E6D19C" stroke-width="1.3" />
            <circle cx="210" cy="4.5" r="2.2" fill="#F3E5AB" stroke="#08221F" stroke-width="0.75" />
            <circle cx="62" cy="24" r="1.6" fill="#C5A059" />
            <circle cx="358" cy="24" r="1.6" fill="#C5A059" />
        </svg>
    </div>

    <section data-layout-galeri="mihrab" data-galeri-kolase-syari
        class="relative bg-[#08221F] pt-5 pb-14 px-5 text-white overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 68% 18% at 50% 13%, rgba(230,209,156,0.14) 0%, transparent 68%);">
        </div>
        <svg aria-hidden="true" viewBox="0 0 36 82"
            class="pointer-events-none absolute top-0 left-5 w-6 text-[#F3E5AB]/70 syari-lentera-ayun"
            fill="none" stroke="currentColor" stroke-width="1.15">
            <line x1="18" y1="0" x2="18" y2="24" />
            <path d="M12 30 Q18 24 24 30 L25 44 Q18 51 11 44 Z" fill="currentColor" fill-opacity="0.16" />
            <circle cx="18" cy="38" r="2" fill="#F3E5AB" stroke="none" />
            <path d="M18 50 L18 60" />
        </svg>
        <svg aria-hidden="true" viewBox="0 0 36 82"
            class="pointer-events-none absolute top-0 right-5 w-6 text-[#F3E5AB]/70 syari-lentera-ayun"
            style="animation-delay: 1.4s;" fill="none" stroke="currentColor" stroke-width="1.15">
            <line x1="18" y1="0" x2="18" y2="18" />
            <path d="M12 24 Q18 18 24 24 L25 38 Q18 45 11 38 Z" fill="currentColor" fill-opacity="0.16" />
            <circle cx="18" cy="32" r="2" fill="#F3E5AB" stroke="none" />
            <path d="M18 44 L18 54" />
        </svg>

        <div data-scroll-scrub class="relative z-10 text-center mb-7 overflow-hidden space-y-2">
            <div data-gsap="turun" class="flex items-center justify-center gap-3" aria-hidden="true">
                <span class="h-px w-10 bg-gradient-to-r from-transparent to-[#E6D19C]/75"></span>
                <img src="{{ $asetSyari['arabesque'] }}" alt="" loading="lazy" decoding="async"
                    class="w-10 h-10 object-contain drop-shadow-[0_4px_12px_rgba(0,0,0,0.45)]">
                <span class="h-px w-10 bg-gradient-to-l from-transparent to-[#E6D19C]/75"></span>
            </div>
            <div data-gsap="kiri">
                <h2 class="scroll-scrub-kiri font-kaligrafi text-[2.65rem] sm:text-[2.95rem] tracking-[0.02em] text-white leading-tight">
                    {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}</h2>
            </div>
            <div data-gsap="kanan" data-gsap-delay="0.06">
                <div
                    class="scroll-scrub-kanan flex items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E6D19C]">
                    <span class="h-px w-10 bg-[#E6D19C]/55"></span>
                    <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                    <span class="h-px w-10 bg-[#E6D19C]/55"></span>
                </div>
            </div>
        </div>

        <div class="max-w-md mx-auto space-y-2.5">
            @foreach ($blokGaleriSyari as $blok)
                @if ($blok['tipe'] === 'lebar')
                    @php $g = $blok['items'][0]; @endphp
                    <button type="button"
                        @click="bukaGaleri(@js($g->urlFoto()), @js($g->keterangan))"
                        data-gsap="potret"
                        class="group relative block w-full overflow-hidden rounded-2xl border border-[#C5A059]/55 bg-[#0E3A36] p-1 shadow-xl cursor-pointer kartu-3d aspect-[16/10]">
                        <div class="relative w-full h-full overflow-hidden rounded-[0.8rem]">
                            <img src="{{ $g->urlFoto() }}" alt="{{ $g->keterangan ?? 'Galeri' }}" loading="lazy"
                                decoding="async"
                                class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                            @if ($g->keterangan)
                                <span
                                    class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#071E1C]/90 via-[#071E1C]/40 to-transparent px-3 py-2 text-left text-[10.5px] font-medium text-[#F3E5AB] opacity-0 group-hover:opacity-100 transition duration-300">
                                    {{ $g->keterangan }}
                                </span>
                            @endif
                        </div>
                    </button>
                @elseif ($blok['tipe'] === 'trio-kiri')
                    @php [$gTinggi, $gAtas, $gBawah] = $blok['items']; @endphp
                    <div class="grid grid-cols-2 items-stretch gap-2.5">
                        <button type="button"
                            @click="bukaGaleri(@js($gTinggi->urlFoto()), @js($gTinggi->keterangan))"
                            data-gsap="potret"
                            class="group relative w-full h-full min-h-[240px] overflow-hidden rounded-2xl border border-[#C5A059]/55 bg-[#0E3A36] p-1 shadow-lg cursor-pointer kartu-3d">
                            <div class="relative w-full h-full overflow-hidden rounded-[0.8rem]">
                                <img src="{{ $gTinggi->urlFoto() }}" alt="{{ $gTinggi->keterangan ?? 'Galeri' }}"
                                    loading="lazy" decoding="async"
                                    class="absolute inset-0 w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                                @if ($gTinggi->keterangan)
                                    <span
                                        class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#071E1C]/90 via-[#071E1C]/40 to-transparent px-2.5 py-2 text-left text-[10px] font-medium text-[#F3E5AB] opacity-0 group-hover:opacity-100 transition duration-300">
                                        {{ $gTinggi->keterangan }}
                                    </span>
                                @endif
                            </div>
                        </button>

                        <div class="flex flex-col gap-2.5">
                            @foreach ([$gAtas, $gBawah] as $idxSub => $gSub)
                                <button type="button"
                                    @click="bukaGaleri(@js($gSub->urlFoto()), @js($gSub->keterangan))"
                                    data-gsap="potret"
                                    data-gsap-delay="{{ number_format(($idxSub + 1) * 0.06, 2, '.', '') }}"
                                    class="group relative block w-full overflow-hidden rounded-2xl border border-[#C5A059]/55 bg-[#0E3A36] p-1 shadow-lg cursor-pointer kartu-3d aspect-[5/4]">
                                    <div class="relative w-full h-full overflow-hidden rounded-[0.8rem]">
                                        <img src="{{ $gSub->urlFoto() }}" alt="{{ $gSub->keterangan ?? 'Galeri' }}"
                                            loading="lazy" decoding="async"
                                            class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                                        @if ($gSub->keterangan)
                                            <span
                                                class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#071E1C]/90 via-[#071E1C]/40 to-transparent px-2.5 py-1.5 text-left text-[10px] font-medium text-[#F3E5AB] opacity-0 group-hover:opacity-100 transition duration-300">
                                                {{ $gSub->keterangan }}
                                            </span>
                                        @endif
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @elseif ($blok['tipe'] === 'trio-kanan')
                    @php [$gAtas, $gBawah, $gTinggi] = $blok['items']; @endphp
                    <div class="grid grid-cols-2 items-stretch gap-2.5">
                        <div class="flex flex-col gap-2.5">
                            @foreach ([$gAtas, $gBawah] as $idxSub => $gSub)
                                <button type="button"
                                    @click="bukaGaleri(@js($gSub->urlFoto()), @js($gSub->keterangan))"
                                    data-gsap="potret"
                                    data-gsap-delay="{{ number_format($idxSub * 0.06, 2, '.', '') }}"
                                    class="group relative block w-full overflow-hidden rounded-2xl border border-[#C5A059]/55 bg-[#0E3A36] p-1 shadow-lg cursor-pointer kartu-3d aspect-[5/4]">
                                    <div class="relative w-full h-full overflow-hidden rounded-[0.8rem]">
                                        <img src="{{ $gSub->urlFoto() }}" alt="{{ $gSub->keterangan ?? 'Galeri' }}"
                                            loading="lazy" decoding="async"
                                            class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                                        @if ($gSub->keterangan)
                                            <span
                                                class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#071E1C]/90 via-[#071E1C]/40 to-transparent px-2.5 py-1.5 text-left text-[10px] font-medium text-[#F3E5AB] opacity-0 group-hover:opacity-100 transition duration-300">
                                                {{ $gSub->keterangan }}
                                            </span>
                                        @endif
                                    </div>
                                </button>
                            @endforeach
                        </div>

                        <button type="button"
                            @click="bukaGaleri(@js($gTinggi->urlFoto()), @js($gTinggi->keterangan))"
                            data-gsap="potret" data-gsap-delay="0.08"
                            class="group relative w-full h-full min-h-[240px] overflow-hidden rounded-2xl border border-[#C5A059]/55 bg-[#0E3A36] p-1 shadow-lg cursor-pointer kartu-3d">
                            <div class="relative w-full h-full overflow-hidden rounded-[0.8rem]">
                                <img src="{{ $gTinggi->urlFoto() }}" alt="{{ $gTinggi->keterangan ?? 'Galeri' }}"
                                    loading="lazy" decoding="async"
                                    class="absolute inset-0 w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                                @if ($gTinggi->keterangan)
                                    <span
                                        class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#071E1C]/90 via-[#071E1C]/40 to-transparent px-2.5 py-2 text-left text-[10px] font-medium text-[#F3E5AB] opacity-0 group-hover:opacity-100 transition duration-300">
                                        {{ $gTinggi->keterangan }}
                                    </span>
                                @endif
                            </div>
                        </button>
                    </div>
                @elseif ($blok['tipe'] === 'pair-kiri')
                    @php [$gLebar, $gRamping] = $blok['items']; @endphp
                    <div class="grid grid-cols-12 items-stretch gap-2.5">
                        <button type="button"
                            @click="bukaGaleri(@js($gLebar->urlFoto()), @js($gLebar->keterangan))"
                            data-gsap="potret"
                            class="col-span-7 group relative overflow-hidden rounded-2xl border border-[#C5A059]/55 bg-[#0E3A36] p-1 shadow-lg cursor-pointer kartu-3d aspect-[4/3]">
                            <div class="relative w-full h-full overflow-hidden rounded-[0.8rem]">
                                <img src="{{ $gLebar->urlFoto() }}" alt="{{ $gLebar->keterangan ?? 'Galeri' }}"
                                    loading="lazy" decoding="async"
                                    class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                                @if ($gLebar->keterangan)
                                    <span
                                        class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#071E1C]/90 via-[#071E1C]/40 to-transparent px-2.5 py-1.5 text-left text-[10px] font-medium text-[#F3E5AB] opacity-0 group-hover:opacity-100 transition duration-300">
                                        {{ $gLebar->keterangan }}
                                    </span>
                                @endif
                            </div>
                        </button>

                        <button type="button"
                            @click="bukaGaleri(@js($gRamping->urlFoto()), @js($gRamping->keterangan))"
                            data-gsap="potret" data-gsap-delay="0.06"
                            class="col-span-5 group relative h-full min-h-[156px] overflow-hidden rounded-2xl border border-[#C5A059]/55 bg-[#0E3A36] p-1 shadow-lg cursor-pointer kartu-3d">
                            <div class="relative w-full h-full overflow-hidden rounded-[0.8rem]">
                                <img src="{{ $gRamping->urlFoto() }}"
                                    alt="{{ $gRamping->keterangan ?? 'Galeri' }}" loading="lazy" decoding="async"
                                    class="absolute inset-0 w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                                @if ($gRamping->keterangan)
                                    <span
                                        class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#071E1C]/90 via-[#071E1C]/40 to-transparent px-2.5 py-1.5 text-left text-[10px] font-medium text-[#F3E5AB] opacity-0 group-hover:opacity-100 transition duration-300">
                                        {{ $gRamping->keterangan }}
                                    </span>
                                @endif
                            </div>
                        </button>
                    </div>
                @else
                    @php [$gRamping, $gLebar] = $blok['items']; @endphp
                    <div class="grid grid-cols-12 items-stretch gap-2.5">
                        <button type="button"
                            @click="bukaGaleri(@js($gRamping->urlFoto()), @js($gRamping->keterangan))"
                            data-gsap="potret"
                            class="col-span-5 group relative h-full min-h-[156px] overflow-hidden rounded-2xl border border-[#C5A059]/55 bg-[#0E3A36] p-1 shadow-lg cursor-pointer kartu-3d">
                            <div class="relative w-full h-full overflow-hidden rounded-[0.8rem]">
                                <img src="{{ $gRamping->urlFoto() }}"
                                    alt="{{ $gRamping->keterangan ?? 'Galeri' }}" loading="lazy" decoding="async"
                                    class="absolute inset-0 w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                                @if ($gRamping->keterangan)
                                    <span
                                        class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#071E1C]/90 via-[#071E1C]/40 to-transparent px-2.5 py-1.5 text-left text-[10px] font-medium text-[#F3E5AB] opacity-0 group-hover:opacity-100 transition duration-300">
                                        {{ $gRamping->keterangan }}
                                    </span>
                                @endif
                            </div>
                        </button>

                        <button type="button"
                            @click="bukaGaleri(@js($gLebar->urlFoto()), @js($gLebar->keterangan))"
                            data-gsap="potret" data-gsap-delay="0.06"
                            class="col-span-7 group relative overflow-hidden rounded-2xl border border-[#C5A059]/55 bg-[#0E3A36] p-1 shadow-lg cursor-pointer kartu-3d aspect-[4/3]">
                            <div class="relative w-full h-full overflow-hidden rounded-[0.8rem]">
                                <img src="{{ $gLebar->urlFoto() }}" alt="{{ $gLebar->keterangan ?? 'Galeri' }}"
                                    loading="lazy" decoding="async"
                                    class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                                @if ($gLebar->keterangan)
                                    <span
                                        class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#071E1C]/90 via-[#071E1C]/40 to-transparent px-2.5 py-1.5 text-left text-[10px] font-medium text-[#F3E5AB] opacity-0 group-hover:opacity-100 transition duration-300">
                                        {{ $gLebar->keterangan }}
                                    </span>
                                @endif
                            </div>
                        </button>
                    </div>
                @endif
            @endforeach
        </div>

        <div data-gsap="garis"
            class="mt-7 flex items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E6D19C]/85">
            <span class="h-px w-10 bg-[#E6D19C]/45"></span>
            <span>{{ $hashtagPasangan }}</span>
            <span class="h-px w-10 bg-[#E6D19C]/45"></span>
        </div>
    </section>
@endif

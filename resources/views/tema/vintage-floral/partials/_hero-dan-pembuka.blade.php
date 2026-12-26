@php
    $pakaiVideoHeroVintage =
        (!empty($asetVintage['videoHeroWebm']) || !empty($asetVintage['videoHero'])) && empty($urlFotoLatarCustom);
@endphp

<section data-diorama-3d="eksklusif" data-cinema-duration="3800" data-autoscroll-delay="6200"
    class="vintage-hero-layar-penuh relative w-full overflow-hidden diorama-panggung-3d bg-[#FAF6F0]">
    <div class="relative w-full h-full diorama-kamera-3d"
        @if ($pakaiVideoHeroVintage) :class="!videoHeroGagal ? 'vintage-kamera-video-aktif' : ''" @endif>
        {{-- Fallback Statis Apabila Video Hero Tidak Tersedia --}}
        <div class="absolute inset-0 w-full h-full flex flex-col px-3.5 py-3.5 sm:px-4 sm:py-4 bg-gradient-to-b from-[#FAF6F0] via-[#F4ECE2] to-[#EBE0D2] {{ $pakaiVideoHeroVintage ? 'z-0' : 'z-10' }}"
            @if ($pakaiVideoHeroVintage) x-show="videoHeroGagal" x-cloak @endif>
            <div class="vintage-hero-kartu relative flex-1 flex flex-col justify-between w-full rounded-t-[10.5rem] rounded-b-[2rem] border border-[#C9AE94]/70 overflow-hidden shadow-[0_24px_60px_-18px_rgba(78,55,42,0.24)] bg-[#FAF6F0]"
                :class="undanganTerbuka ? 'vintage-hero-terbuka' : ''">
                <div class="absolute inset-0 pointer-events-none">
                    <img src="{{ $urlFotoLatar }}" alt="Vintage Floral"
                        @if ($pakaiVideoHeroVintage) loading="lazy" decoding="async" @endif
                        class="w-full h-full object-cover object-center"
                        :class="undanganTerbuka ? 'diorama-latar-eksklusif' : ''">
                    <div aria-hidden="true" class="absolute inset-0"
                        style="background: radial-gradient(ellipse 80% 56% at 50% 46%, rgba(250,246,240,0.92) 0%, rgba(250,246,240,0.74) 48%, rgba(250,246,240,0.22) 78%, transparent 100%);">
                    </div>
                </div>

                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-3 rounded-t-[9.75rem] rounded-b-[1.45rem] border border-[#C9AE94]/65 z-10">
                </div>

                <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true"
                    @if ($pakaiVideoHeroVintage) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -top-1 -left-1 w-22 sm:w-26 opacity-88 z-20 animasi-ayun-3d">
                <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true"
                    @if ($pakaiVideoHeroVintage) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -top-1 -right-1 w-22 sm:w-26 opacity-88 z-20 -scale-x-100 animasi-ayun-3d-balik">
                <img src="{{ $asetVintage['bungaPenutup'] }}" alt="" aria-hidden="true"
                    @if ($pakaiVideoHeroVintage) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -bottom-1 inset-x-0 w-full opacity-88 z-20">

                @include('komponen-undangan.lapisan-motion', [
                    'efekMotion' => 'kelopak',
                    'konteks' => 'utama',
                ])

                <div
                    class="relative z-20 flex-1 flex flex-col justify-between px-7 pt-18 sm:pt-22 pb-10 text-center">
                    <div class="vintage-hero-stagger-1 space-y-1.5">
                        <img src="{{ $asetVintage['mahkota'] }}" alt="" aria-hidden="true"
                            @if ($pakaiVideoHeroVintage) loading="lazy" decoding="async" @endif
                            class="w-30 sm:w-34 mx-auto drop-shadow-xs">
                        <p class="text-[10.5px] font-bold uppercase tracking-[0.36em] text-[#C67342]">
                            The Wedding Of
                        </p>
                    </div>

                    <div class="vintage-hero-stagger-2 my-auto py-5 space-y-4">
                        <h2
                            class="vintage-serif text-[2.85rem] sm:text-[3.25rem] font-bold leading-[1.05] tracking-tight text-[#4E372A] drop-shadow-[0_2px_16px_rgba(250,246,240,0.96)]">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="my-1.5 flex items-center justify-center gap-3">
                                <span aria-hidden="true"
                                    class="h-px w-10 bg-gradient-to-r from-transparent to-[#C9AE94]/90"></span>
                                <span
                                    class="font-kaligrafi text-4xl sm:text-[2.75rem] font-normal text-[#C67342] leading-none">&amp;</span>
                                <span aria-hidden="true"
                                    class="h-px w-10 bg-gradient-to-l from-transparent to-[#C9AE94]/90"></span>
                            </span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h2>

                        <div
                            class="inline-flex items-center gap-1.5 rounded-full bg-white/92 backdrop-blur-xs border border-[#C9AE94]/70 px-3 py-1 shadow-xs max-w-full">
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#C67342] shrink-0"></span>
                            <p class="text-[9px] sm:text-[10px] font-semibold uppercase tracking-[0.12em] text-[#4E372A] whitespace-nowrap">
                                {{ $tanggalLengkap }}</p>
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#C67342] shrink-0"></span>
                        </div>
                    </div>

                    <div class="vintage-hero-stagger-3">
                        <p class="text-[10.5px] font-semibold tracking-[0.14em] text-[#7A5B47]">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if ($pakaiVideoHeroVintage)
            <video x-ref="heroVideo" x-show="!videoHeroGagal" data-start-at="0" data-motion-lead="850"
                data-playback-rate="1" data-reveal-at="12.8" data-settled-at="14.5" data-respect-save-data="1"
                data-lazy-video="1" muted playsinline webkit-playsinline disablepictureinpicture disableremoteplayback
                preload="metadata" x-on:timeupdate="pantauVideoHero($event)" x-on:ended="selesaiVideoHero()"
                x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;"
                style="transform: scale(1.01);"
                class="absolute inset-0 z-10 w-full h-full object-cover object-center bg-[#FAF6F0] pointer-events-none select-none">
                @if (!empty($asetVintage['videoHero']))
                    <source src="{{ $asetVintage['videoHero'] }}" type="video/mp4">
                @endif
                @if (!empty($asetVintage['videoHeroWebm']))
                    <source src="{{ $asetVintage['videoHeroWebm'] }}" type="video/webm"
                        x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;">
                @endif
            </video>

            {{-- Teks Hero Bersih di Dalam Bingkai Kartus Sepia Konservatori dengan Koreografi Masuk Halus --}}
            <div x-show="!videoHeroGagal"
                class="absolute inset-x-[11%] top-[16%] bottom-[25%] z-20 flex flex-col items-center justify-center text-center px-2 vintage-video-teks adat-hero-teks"
                style="--adat-pendar: rgba(250, 246, 240, 0.84); --adat-kilau: rgba(229, 180, 138, 0.45);"
                :class="(undanganTerbuka && teksHeroTampil) ? 'adat-hero-teks-aktif' : 'adat-hero-teks-diam'">
                <div aria-hidden="true"
                    class="pointer-events-none absolute -inset-2 rounded-[3rem] adat-hero-pendar">
                </div>

                <div class="relative z-10 w-full space-y-2.5 drop-shadow-[0_2px_14px_rgba(250,246,240,0.96)]">
                    <div class="space-y-1 adat-hero-eyebrow">
                        <img src="{{ $asetVintage['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" class="w-28 sm:w-32 mx-auto opacity-95">
                        <p class="text-[10px] sm:text-[10.5px] font-bold uppercase tracking-[0.36em] text-[#C67342]">
                            The Wedding Of
                        </p>
                    </div>

                    <h2 class="relative vintage-serif font-bold leading-[1.06] tracking-tight text-[#4E372A]"
                        style="font-size: clamp(2.35rem, 9.6vw, 3.05rem);">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -inset-x-6 -inset-y-3 z-10 overflow-hidden adat-hero-kilau-wadah">
                            <span class="block h-full w-1/2 adat-hero-kilau-sapu"></span>
                        </span>
                        <span class="block truncate adat-hero-nama-pria">{{ $undangan->nama_panggilan_pria }}</span>
                        <span class="my-1 flex items-center justify-center gap-3.5">
                            <span aria-hidden="true"
                                class="h-px w-9 bg-gradient-to-r from-transparent to-[#C9AE94] adat-hero-garis-kiri"></span>
                            <span
                                class="font-kaligrafi font-normal text-[2.3rem] sm:text-[2.7rem] text-[#C67342] leading-none adat-hero-amp">&amp;</span>
                            <span aria-hidden="true"
                                class="h-px w-9 bg-gradient-to-l from-transparent to-[#C9AE94] adat-hero-garis-kanan"></span>
                        </span>
                        <span class="block truncate adat-hero-nama-wanita">{{ $undangan->nama_panggilan_wanita }}</span>
                    </h2>

                    <div class="pt-0.5 space-y-1.5 adat-hero-info">
                        <div
                            class="inline-flex items-center gap-1.5 rounded-full bg-[#FAF6F0]/94 backdrop-blur-xs border border-[#C9AE94]/75 px-3 py-1 shadow-xs max-w-full">
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#C67342] shrink-0"></span>
                            <p
                                class="text-[9px] sm:text-[10px] font-semibold uppercase tracking-[0.12em] text-[#4E372A] whitespace-nowrap">
                                {{ $tanggalLengkap }}
                            </p>
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#C67342] shrink-0"></span>
                        </div>

                        <p class="text-[10px] sm:text-[11px] font-semibold tracking-[0.12em] text-[#7A5B47]">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>

                    <div aria-hidden="true" class="pt-1 flex justify-center adat-hero-gulir">
                        <div
                            class="w-4 h-7 rounded-full border-[1.5px] border-[#8B6752]/65 flex justify-center pt-1.5">
                            <span class="w-1 h-1.5 rounded-full bg-[#C67342] animasi-gulir-roda"></span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($pakaiVideoHeroVintage)
            <button type="button" x-show="undanganTerbuka && videoHeroSelesai" x-cloak
                x-transition.opacity.duration.400ms @click="putarUlangVideoHero()" title="Putar ulang animasi pembuka"
                aria-label="Putar ulang animasi pembuka"
                class="absolute bottom-7 left-4 z-50 inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#4E372A]/88 backdrop-blur-md border border-[#E5B48A]/65 text-[#FAF6F0] shadow-md hover:bg-[#6E4E3B] active:scale-95 transition cursor-pointer">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                    <path d="M3 3v5h5" />
                </svg>
            </button>
        @endif

        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-28 z-40"
            style="background: linear-gradient(180deg, transparent 0%, rgba(61,41,30,0.34) 42%, rgba(61,41,30,0.84) 78%, #3D291E 100%);"></div>
    </div>
</section>

@if ($undangan->fiturAktif('ayat_pembuka'))
    @php
        $teksKutipanMentah = trim((string) ($undangan->kutipan_ayat ?? ''));
        $isiKutipanAyat = $teksKutipanMentah;
        $sumberKutipanAyat = null;

        if ($teksKutipanMentah !== '' && preg_match('/^(.*?)\s*\(([^()]{3,60})\)\s*$/us', $teksKutipanMentah, $cocokAyat)) {
            $isiKutipanAyat = trim($cocokAyat[1]);
            $sumberKutipanAyat = trim($cocokAyat[2]);
        }

        $isiKutipanAyat = trim($isiKutipanAyat, " \t\n\r\0\x0B\"'\u{201C}\u{201D}");
        $adaFotoPembuka = !$tanpaFoto && !empty($urlFotoPembuka);
    @endphp

    {{-- Ayat Pembuka: Lembaran Herbarium Perkamen Berkubah Konservatori di Atas Latar Espresso-Sepia --}}
    <section data-section-pembuka="vintage"
        class="relative -mt-px bg-gradient-to-b from-[#3D291E] via-[#4C3427] to-[#3B271D] text-[#FAF6F0] pt-9 pb-0 overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 overflow-hidden"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 20%, rgba(0,0,0,0.85) 80%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 20%, rgba(0,0,0,0.85) 80%, transparent 100%);">
            <img src="{{ $asetVintage['latar'] }}" alt="" loading="lazy" decoding="async"
                class="w-full h-full object-cover object-center opacity-[0.14] mix-blend-luminosity">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
            style="background: radial-gradient(ellipse 72% 46% at 50% 24%, rgba(229,180,138,0.16) 0%, transparent 66%), radial-gradient(ellipse 68% 42% at 50% 82%, rgba(180,152,148,0.14) 0%, transparent 68%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 opacity-68 vintage-pola-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%);"></div>

        <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute -top-1 -left-2 w-26 sm:w-30 opacity-44 z-10">
        <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute -top-1 -right-2 w-26 sm:w-30 -scale-x-100 opacity-44 z-10">

        <div class="relative z-20 max-w-[396px] mx-auto px-5 pb-12">
            {{-- Tajuk Mahkota Herbarium & Eyebrow --}}
            <div data-gsap="turun" class="flex flex-col items-center gap-2 pb-6">
                <div class="flex items-center justify-center gap-3">
                    <span aria-hidden="true" class="h-px w-9 bg-gradient-to-r from-transparent to-[#E5B48A]/80"></span>
                    <img src="{{ $asetVintage['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" class="w-34 sm:w-38 opacity-95 drop-shadow-[0_6px_14px_rgba(24,14,9,0.55)]">
                    <span aria-hidden="true" class="h-px w-9 bg-gradient-to-l from-transparent to-[#E5B48A]/80"></span>
                </div>
                <p class="text-[9.5px] font-bold uppercase tracking-[0.38em] text-[#E5B48A]">
                    Love &amp; Blessing
                </p>
            </div>

            {{-- Gaya Heirloom Scrapbook: Cetakan Potret Vintage (4:5) Berpita Vellum + Surat Perkamen Bersegel Lilin --}}
            <div class="relative">
                @if ($adaFotoPembuka)
                    <div data-gsap="potret" class="relative z-30 mx-auto max-w-[268px] sm:max-w-[282px] {{ $isiKutipanAyat !== '' ? '-mb-5' : '' }}">
                        {{-- Pita Washi Vellum Halus Menyemat Puncak Foto --}}
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -top-2.5 left-1/2 -translate-x-1/2 z-40 h-5 w-20 -rotate-[2deg] bg-[#E5B48A]/45 backdrop-blur-xs border border-[#FAF6F0]/45 shadow-xs"></span>

                        {{-- Kupu-Kupu Sepia & Bunga Kering di Sudut Berlawanan --}}
                        <img src="{{ $asetVintage['kupu'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                            class="pointer-events-none absolute -top-4 -right-5 w-12 sm:w-14 z-40 opacity-95 drop-shadow-[0_6px_12px_rgba(24,14,9,0.52)] animasi-melayang">
                        <img src="{{ $asetVintage['aksenBunga'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                            class="pointer-events-none absolute bottom-5 -left-6 w-16 sm:w-18 z-40 drop-shadow-[0_8px_14px_rgba(24,14,9,0.45)]">

                        {{-- Kartu Cetakan Potret Matte Arsip Sedikit Miring --}}
                        <div
                            class="relative -rotate-[1.6deg] rounded-[0.85rem] bg-gradient-to-b from-[#FFFDF9] via-[#FAF5EC] to-[#F3E9DB] p-2.5 pb-5 border border-[#DFC4A6]/90 shadow-[0_26px_52px_-16px_rgba(16,9,5,0.85)] kartu-3d">
                            {{-- Slot Foto Potret Rasio 4:5 dengan 4 Siku Album Tembaga Presisi --}}
                            <div class="relative">
                                <span aria-hidden="true" class="pointer-events-none absolute -top-1 -left-1 z-20 h-3.5 w-3.5 border-t-2 border-l-2 border-[#C67342]/85 rounded-tl-[2px]"></span>
                                <span aria-hidden="true" class="pointer-events-none absolute -top-1 -right-1 z-20 h-3.5 w-3.5 border-t-2 border-r-2 border-[#C67342]/85 rounded-tr-[2px]"></span>
                                <span aria-hidden="true" class="pointer-events-none absolute -bottom-1 -left-1 z-20 h-3.5 w-3.5 border-b-2 border-l-2 border-[#C67342]/85 rounded-bl-[2px]"></span>
                                <span aria-hidden="true" class="pointer-events-none absolute -bottom-1 -right-1 z-20 h-3.5 w-3.5 border-b-2 border-r-2 border-[#C67342]/85 rounded-br-[2px]"></span>

                                <div class="relative overflow-hidden rounded-[0.45rem] aspect-[4/5] bg-[#3B281E]">
                                    <img src="{{ $urlFotoPembuka }}"
                                        alt="Foto Pembuka {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                        data-gsap-scrub="foto" loading="lazy" decoding="async"
                                        class="w-full h-full object-cover object-[50%_18%]">
                                    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                        style="background: linear-gradient(180deg, rgba(59,40,30,0.06) 0%, transparent 56%, rgba(59,40,30,0.28) 100%);">
                                    </div>
                                </div>
                            </div>

                            {{-- Catatan Kaligrafi Tulis Tangan di Kaki Foto Polaroid --}}
                            <div class="pt-3 text-center">
                                <p class="font-kaligrafi text-[1.65rem] leading-none text-[#4E372A]">
                                    {{ $undangan->nama_panggilan_pria }}
                                    <span class="text-[#C67342] mx-0.5">&amp;</span>
                                    {{ $undangan->nama_panggilan_wanita }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($isiKutipanAyat !== '')
                    {{-- Segel Lilin Monogram Utuh di Lapisan Teratas Mengunci Pertemuan Foto & Surat --}}
                    <div data-gsap="mekar" data-gsap-delay="0.10" class="relative z-40 {{ $adaFotoPembuka ? '-mb-6' : '-mb-6' }} flex justify-center">
                        <div
                            class="relative flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-[#687857] via-[#4E5C40] to-[#36412C] border-2 border-[#E5B48A] ring-4 ring-[#FAF5EC] shadow-[0_12px_24px_-6px_rgba(20,12,8,0.72)]">
                            <span aria-hidden="true" class="absolute inset-1 rounded-full border border-dashed border-[#FAF6F0]/45"></span>
                            <span class="inline-flex items-baseline gap-0.5 vintage-serif text-[10.5px] font-bold text-[#FAF6F0] leading-none">
                                <span>{{ $undangan->inisialPria() }}</span>
                                <span class="font-kaligrafi text-xs font-normal text-[#E5B48A]">&amp;</span>
                                <span>{{ $undangan->inisialWanita() }}</span>
                            </span>
                        </div>
                    </div>

                    {{-- Surat Perkamen Letterpress Bersegel Lilin Zaitun-Tembaga --}}
                    <div data-gsap="naik" data-gsap-delay="0.06" class="relative z-20">
                        <div
                            class="relative rounded-[1.5rem] bg-gradient-to-b from-[#FAF5EC] via-[#F6EEE1] to-[#ECE0CE] border border-[#DFC4A6]/95 pt-11 pb-8 px-6 sm:px-7 text-center text-[#4E372A] shadow-[0_30px_60px_-18px_rgba(20,12,8,0.82)] overflow-hidden">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-58 vintage-kertas-perkamen"></div>
                            <div aria-hidden="true"
                                class="pointer-events-none absolute inset-2.5 rounded-[1.1rem] border border-[#C9AE94]/55">
                                <span class="absolute top-2 left-2 h-1.5 w-1.5 rotate-45 bg-[#C67342]/75"></span>
                                <span class="absolute top-2 right-2 h-1.5 w-1.5 rotate-45 bg-[#C67342]/75"></span>
                                <span class="absolute bottom-2 left-2 h-1.5 w-1.5 rotate-45 bg-[#687857]/75"></span>
                                <span class="absolute bottom-2 right-2 h-1.5 w-1.5 rotate-45 bg-[#687857]/75"></span>
                            </div>

                            <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                                class="pointer-events-none absolute -bottom-2 -right-2 w-18 -scale-x-100 -scale-y-100 opacity-36">

                            <div class="relative z-10 space-y-3.5">
                                <img src="{{ $asetVintage['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                                    decoding="async" class="w-30 mx-auto opacity-92">

                                <blockquote data-gsap="teks" data-gsap-delay="0.08"
                                    class="vintage-serif italic text-[13.5px] sm:text-[14.5px] leading-[1.92] text-[#4E372A]">
                                    &ldquo;{{ $isiKutipanAyat }}&rdquo;
                                </blockquote>

                                {{-- Prangko Sumber Ayat Bergaya Arsip Vintage --}}
                                <div class="pt-1.5 flex items-center justify-center gap-3">
                                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C9AE94]"></span>
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-md bg-[#FFFDF9]/90 border border-dashed border-[#C67342]/70 px-3.5 py-1 text-[9.5px] font-bold uppercase tracking-[0.24em] text-[#B45E2D] shadow-2xs">
                                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#687857]"></span>
                                        <span>{{ $sumberKutipanAyat ?: 'Kalam & Doa' }}</span>
                                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#687857]"></span>
                                    </span>
                                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C9AE94]"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Lengkungan Halus Membuka Mempelai (#F3EAE0) Langsung di Dalam Ayat Pembuka Tanpa Garis Sambungan --}}
        <div aria-hidden="true" class="pointer-events-none relative z-20 w-full leading-none -mb-px">
            <svg viewBox="0 0 460 56" preserveAspectRatio="none" class="block w-full h-11 sm:h-13">
                <path d="M -2,60 L -2,48 Q 230,-8 462,48 L 462,60 Z" fill="#F3EAE0" />
            </svg>
        </div>
    </section>
@endif

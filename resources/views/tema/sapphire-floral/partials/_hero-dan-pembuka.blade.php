@php
    $pakaiVideoHeroSapphire =
        (!empty($asetSapphire['videoHeroWebm']) || !empty($asetSapphire['videoHero'])) && empty($urlFotoLatarCustom);
@endphp

<section data-diorama-3d="eksklusif" data-cinema-duration="3800" data-autoscroll-delay="6200"
    class="sapphire-hero-layar-penuh relative w-full overflow-hidden diorama-panggung-3d bg-[#F6F9FB]">
    <div class="relative w-full h-full diorama-kamera-3d"
        @if ($pakaiVideoHeroSapphire) :class="!videoHeroGagal ? 'sapphire-kamera-video-aktif' : ''" @endif>
        {{-- Fallback Statis Apabila Video Hero Tidak Tersedia --}}
        <div class="absolute inset-0 w-full h-full flex flex-col px-3.5 py-3.5 sm:px-4 sm:py-4 bg-gradient-to-b from-[#F6F9FB] via-[#EDF3F8] to-[#DFEAF2] {{ $pakaiVideoHeroSapphire ? 'z-0' : 'z-10' }}"
            @if ($pakaiVideoHeroSapphire) x-show="videoHeroGagal" x-cloak @endif>
            <div class="sapphire-hero-kartu relative flex-1 flex flex-col justify-between w-full rounded-t-[10.5rem] rounded-b-[2rem] border border-[#9BB9D2]/65 overflow-hidden shadow-[0_24px_60px_-18px_rgba(30,55,82,0.24)] bg-[#F6F9FB]"
                :class="undanganTerbuka ? 'sapphire-hero-terbuka' : ''">
                <div class="absolute inset-0 pointer-events-none">
                    <img src="{{ $urlFotoLatar }}" alt="Sapphire Floral"
                        @if ($pakaiVideoHeroSapphire) loading="lazy" decoding="async" @endif
                        class="w-full h-full object-cover object-center"
                        :class="undanganTerbuka ? 'diorama-latar-eksklusif' : ''">
                    <div aria-hidden="true" class="absolute inset-0"
                        style="background: radial-gradient(ellipse 80% 56% at 50% 46%, rgba(246,249,251,0.92) 0%, rgba(246,249,251,0.72) 48%, rgba(246,249,251,0.22) 78%, transparent 100%);">
                    </div>
                </div>

                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-3 rounded-t-[9.75rem] rounded-b-[1.45rem] border border-[#9BB9D2]/60 z-10">
                </div>

                <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true"
                    @if ($pakaiVideoHeroSapphire) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -top-1 -left-1 w-22 sm:w-26 opacity-85 z-20 animasi-ayun-3d">
                <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true"
                    @if ($pakaiVideoHeroSapphire) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -top-1 -right-1 w-22 sm:w-26 opacity-85 z-20 -scale-x-100 animasi-ayun-3d-balik">
                <img src="{{ $asetSapphire['bungaPenutup'] }}" alt="" aria-hidden="true"
                    @if ($pakaiVideoHeroSapphire) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -bottom-1 inset-x-0 w-full opacity-85 z-20">

                @include('komponen-undangan.lapisan-motion', [
                    'efekMotion' => 'kelopak',
                    'konteks' => 'utama',
                ])

                <div
                    class="relative z-20 flex-1 flex flex-col justify-between px-7 pt-18 sm:pt-22 pb-10 text-center">
                    <div class="sapphire-hero-stagger-1 space-y-1.5">
                        <img src="{{ $asetSapphire['mahkota'] }}" alt="" aria-hidden="true"
                            @if ($pakaiVideoHeroSapphire) loading="lazy" decoding="async" @endif
                            class="w-30 sm:w-34 mx-auto drop-shadow-xs">
                        <p class="text-[10.5px] font-bold uppercase tracking-[0.36em] text-[#3A6799]">
                            The Wedding Of
                        </p>
                    </div>

                    <div class="sapphire-hero-stagger-2 my-auto py-5 space-y-4">
                        <h2
                            class="font-serif text-[3.1rem] sm:text-[3.5rem] font-bold leading-[1.02] tracking-tight text-[#1E3752] drop-shadow-[0_2px_16px_rgba(246,249,251,0.96)]">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="my-1.5 flex items-center justify-center gap-3">
                                <span aria-hidden="true"
                                    class="h-px w-10 bg-gradient-to-r from-transparent to-[#9BB9D2]/90"></span>
                                <span
                                    class="font-kaligrafi text-4xl sm:text-[2.75rem] font-normal text-[#3A6799] leading-none">&amp;</span>
                                <span aria-hidden="true"
                                    class="h-px w-10 bg-gradient-to-l from-transparent to-[#9BB9D2]/90"></span>
                            </span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h2>

                        <div
                            class="inline-flex items-center gap-1.5 rounded-full bg-white/92 backdrop-blur-xs border border-[#9BB9D2]/60 px-3 py-1 shadow-xs max-w-full">
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#C9B282] shrink-0"></span>
                            <p class="text-[9px] sm:text-[10px] font-semibold uppercase tracking-[0.12em] text-[#274666] whitespace-nowrap">
                                {{ $tanggalLengkap }}</p>
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#C9B282] shrink-0"></span>
                        </div>
                    </div>

                    <div class="sapphire-hero-stagger-3">
                        <p class="text-[11px] font-semibold tracking-[0.18em] text-[#3A6799]">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if ($pakaiVideoHeroSapphire)
            <video x-ref="heroVideo" x-show="!videoHeroGagal" data-start-at="0" data-motion-lead="850"
                data-playback-rate="1" data-reveal-at="13.5" data-settled-at="16.2" data-respect-save-data="1"
                data-lazy-video="1" muted playsinline webkit-playsinline disablepictureinpicture disableremoteplayback
                preload="metadata" x-on:timeupdate="pantauVideoHero($event)" x-on:ended="selesaiVideoHero()"
                x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;"
                style="transform: scale(1.01);"
                class="absolute inset-0 z-10 w-full h-full object-cover object-center bg-[#F6F9FB] pointer-events-none select-none">
                @if (!empty($asetSapphire['videoHero']))
                    <source src="{{ $asetSapphire['videoHero'] }}" type="video/mp4">
                @endif
                @if (!empty($asetSapphire['videoHeroWebm']))
                    <source src="{{ $asetSapphire['videoHeroWebm'] }}" type="video/webm"
                        x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;">
                @endif
            </video>

            {{-- Teks Hero Bersih di Dalam Bingkai Kartus Porselen Bertakik dengan Koreografi Masuk Halus --}}
            <div x-show="!videoHeroGagal"
                class="absolute inset-x-[11%] top-[16%] bottom-[34%] z-20 flex flex-col items-center justify-center text-center px-2 sapphire-video-teks adat-hero-teks"
                style="--adat-pendar: rgba(246, 249, 251, 0.80); --adat-kilau: rgba(183, 207, 226, 0.45);"
                :class="(undanganTerbuka && teksHeroTampil) ? 'adat-hero-teks-aktif' : 'adat-hero-teks-diam'">
                <div aria-hidden="true"
                    class="pointer-events-none absolute -inset-2 rounded-[3rem] adat-hero-pendar">
                </div>

                <div class="relative z-10 w-full space-y-2.5 drop-shadow-[0_2px_14px_rgba(246,249,251,0.96)]">
                    <div class="space-y-1 adat-hero-eyebrow">
                        <img src="{{ $asetSapphire['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" class="w-28 sm:w-32 mx-auto opacity-95">
                        <p class="text-[10.5px] sm:text-[11px] font-bold uppercase tracking-[0.36em] text-[#3A6799]">
                            The Wedding Of
                        </p>
                    </div>

                    <h2 class="relative font-serif font-bold leading-[1.03] tracking-tight text-[#1E3752]"
                        style="font-size: clamp(2.5rem, 10.2vw, 3.25rem);">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -inset-x-6 -inset-y-3 z-10 overflow-hidden adat-hero-kilau-wadah">
                            <span class="block h-full w-1/2 adat-hero-kilau-sapu"></span>
                        </span>
                        <span class="block truncate adat-hero-nama-pria">{{ $undangan->nama_panggilan_pria }}</span>
                        <span class="my-1 flex items-center justify-center gap-3.5">
                            <span aria-hidden="true"
                                class="h-px w-9 bg-gradient-to-r from-transparent to-[#9BB9D2] adat-hero-garis-kiri"></span>
                            <span
                                class="font-kaligrafi font-normal text-[2.3rem] sm:text-[2.7rem] text-[#3A6799] leading-none adat-hero-amp">&amp;</span>
                            <span aria-hidden="true"
                                class="h-px w-9 bg-gradient-to-l from-transparent to-[#9BB9D2] adat-hero-garis-kanan"></span>
                        </span>
                        <span class="block truncate adat-hero-nama-wanita">{{ $undangan->nama_panggilan_wanita }}</span>
                    </h2>

                    <div class="pt-0.5 space-y-1.5 adat-hero-info">
                        <div
                            class="inline-flex items-center gap-1.5 rounded-full bg-[#F6F9FB]/94 backdrop-blur-xs border border-[#9BB9D2]/65 px-3 py-1 shadow-xs max-w-full">
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#C9B282] shrink-0"></span>
                            <p
                                class="text-[9px] sm:text-[10px] font-semibold uppercase tracking-[0.12em] text-[#274666] whitespace-nowrap">
                                {{ $tanggalLengkap }}
                            </p>
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#C9B282] shrink-0"></span>
                        </div>

                        <p class="text-[10px] sm:text-[11px] font-semibold tracking-[0.12em] text-[#3A6799]">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>

                    <div aria-hidden="true" class="pt-1 flex justify-center adat-hero-gulir">
                        <div
                            class="w-4 h-7 rounded-full border-[1.5px] border-[#3A6799]/60 flex justify-center pt-1.5">
                            <span class="w-1 h-1.5 rounded-full bg-[#3A6799] animasi-gulir-roda"></span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($pakaiVideoHeroSapphire)
            <button type="button" x-show="undanganTerbuka && videoHeroSelesai" x-cloak
                x-transition.opacity.duration.400ms @click="putarUlangVideoHero()" title="Putar ulang animasi pembuka"
                aria-label="Putar ulang animasi pembuka"
                class="absolute bottom-7 left-4 z-50 inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#1E3752]/88 backdrop-blur-md border border-[#D6E4EF]/65 text-[#F6F9FB] shadow-md hover:bg-[#274666] active:scale-95 transition cursor-pointer">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                    <path d="M3 3v5h5" />
                </svg>
            </button>
        @endif

        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-28 z-40"
            style="background: linear-gradient(180deg, transparent 0%, rgba(25,46,69,0.34) 42%, rgba(25,46,69,0.84) 78%, #192E45 100%);"></div>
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

    {{-- Ayat Pembuka: Ruang Pelataran Royal Sapphire-Slate dengan Lengkungan Bawah Menyatu Tanpa Garis --}}
    <section data-section-pembuka="sapphire"
        class="relative -mt-px bg-gradient-to-b from-[#192E45] via-[#233F5D] to-[#192E45] text-[#F6F9FB] pt-9 pb-0 overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 overflow-hidden"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 20%, rgba(0,0,0,0.85) 80%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 20%, rgba(0,0,0,0.85) 80%, transparent 100%);">
            <img src="{{ $asetSapphire['latar'] }}" alt="" loading="lazy" decoding="async"
                class="w-full h-full object-cover object-center opacity-[0.14] mix-blend-luminosity">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
            style="background: radial-gradient(ellipse 72% 46% at 50% 24%, rgba(214,228,239,0.16) 0%, transparent 66%), radial-gradient(ellipse 68% 42% at 50% 82%, rgba(237,227,204,0.14) 0%, transparent 68%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 opacity-70 sapphire-pola-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%);"></div>

        <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute -top-1 -left-2 w-26 sm:w-30 opacity-44 z-10">
        <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute -top-1 -right-2 w-26 sm:w-30 -scale-x-100 opacity-44 z-10">

        <div class="relative z-20 max-w-[396px] mx-auto px-5 pb-12">
            {{-- Tajuk Mahkota Watercolor & Eyebrow Love & Blessing --}}
            <div data-gsap="turun" class="flex flex-col items-center gap-2 pb-7">
                <div class="flex items-center justify-center gap-3">
                    <span aria-hidden="true" class="h-px w-9 bg-gradient-to-r from-transparent to-[#DFCFA9]/75"></span>
                    <img src="{{ $asetSapphire['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" class="w-34 sm:w-38 opacity-95 drop-shadow-[0_6px_14px_rgba(9,18,28,0.55)]">
                    <span aria-hidden="true" class="h-px w-9 bg-gradient-to-l from-transparent to-[#DFCFA9]/75"></span>
                </div>
                <p class="text-[9.5px] font-bold uppercase tracking-[0.38em] text-[#E6D6B0]">
                    Love &amp; Blessing
                </p>
            </div>

            {{-- Komposisi Editorial Terbuka: Lengkung Potret Bersih Beraksen Garis Emas Miring + Kutipan Langsung di Latar Safir --}}
            @if ($adaFotoPembuka)
                <div data-gsap="potret" class="relative z-20 mx-auto max-w-[266px] sm:max-w-[280px] mb-9">
                    {{-- Pendar Cahaya Lembut di Belakang Potret --}}
                    <div aria-hidden="true" class="pointer-events-none absolute -inset-5 rounded-full"
                        style="background: radial-gradient(ellipse 70% 68% at 50% 48%, rgba(223,207,169,0.22) 0%, rgba(140,184,226,0.12) 48%, transparent 74%);">
                    </div>

                    {{-- Garis Lengkung Emas Tipis Miring di Belakang Foto (Aksen Kedalaman Editorial) --}}
                    <div aria-hidden="true"
                        class="pointer-events-none absolute -inset-1.5 rounded-t-[10.5rem] rounded-b-[1.5rem] border border-[#DFCFA9]/50 rotate-[2.6deg]">
                    </div>

                    {{-- Kupu-Kupu Biru Safir Melayang di Sudut Kanan Atas --}}
                    <img src="{{ $asetSapphire['aksenMawar'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async"
                        class="pointer-events-none absolute -top-3 -right-5 z-30 w-13 sm:w-14 opacity-95 drop-shadow-[0_8px_14px_rgba(6,14,24,0.58)] animasi-melayang">

                    {{-- Ranting Lili Putih & Peony Biru Memeluk Sudut Kiri Bawah --}}
                    <img src="{{ $asetSapphire['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async"
                        class="pointer-events-none absolute -bottom-5 -left-6 z-30 w-24 -scale-y-100 opacity-95 drop-shadow-[0_8px_16px_rgba(6,14,24,0.48)]">

                    {{-- Potret Lengkung Bersih Rasio 4:5 Berbingkai Emas Tipis --}}
                    <div
                        class="relative rounded-t-[10rem] rounded-b-[1.35rem] p-[5px] bg-gradient-to-b from-[#EDE3CC]/90 via-[#DFCFA9]/65 to-[#8FB2D1]/70 shadow-[0_28px_56px_-16px_rgba(5,12,22,0.88)] kartu-3d">
                        <div class="relative overflow-hidden rounded-t-[9.65rem] rounded-b-[1.05rem] aspect-[4/5] bg-[#132436]">
                            <img src="{{ $urlFotoPembuka }}"
                                alt="Foto Pembuka {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                data-gsap-scrub="foto" loading="lazy" decoding="async"
                                class="w-full h-full object-cover object-[50%_18%]">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                style="background: linear-gradient(180deg, transparent 58%, rgba(16,34,54,0.42) 100%);">
                            </div>
                        </div>
                    </div>

                    {{-- Segel Monogram D & C Mengunci Tepi Bawah Lengkung Potret --}}
                    <div data-gsap="mekar" class="relative z-30 -mt-5 flex justify-center">
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#13273E] via-[#224266] to-[#13273E] border border-[#DFCFA9]/85 ring-4 ring-[#1C344E] px-4 py-1 text-[10.5px] font-serif font-bold tracking-[0.2em] text-[#F6F9FB] shadow-[0_10px_20px_-4px_rgba(5,12,22,0.82)]">
                            <span>{{ $undangan->inisialPria() }}</span>
                            <span class="font-kaligrafi text-sm font-normal text-[#E6D6B0] leading-none">&amp;</span>
                            <span>{{ $undangan->inisialWanita() }}</span>
                        </span>
                    </div>
                </div>
            @endif

            @if ($isiKutipanAyat !== '')
                {{-- Tipografi Kutipan Terbuka Langsung di Atas Latar Safir (Tanpa Kotak Card) --}}
                <div data-gsap="naik" data-gsap-delay="0.06" class="relative z-20 px-3 text-center space-y-4">
                    <span aria-hidden="true"
                        class="block font-serif text-4xl leading-[0.45] text-[#DFCFA9]/45 select-none">&ldquo;</span>

                    <blockquote data-gsap="teks" data-gsap-delay="0.08"
                        class="sapphire-serif italic text-[16.5px] sm:text-[17.5px] font-medium leading-[1.9] text-[#F7F3EA]/96 drop-shadow-[0_2px_10px_rgba(6,14,24,0.45)]">
                        {{ $isiKutipanAyat }}
                    </blockquote>

                    {{-- Sumber Ayat dengan Garis Emas Simetris --}}
                    <div class="pt-1 flex items-center justify-center gap-3">
                        <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#DFCFA9]/75"></span>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/[0.08] border border-[#DFCFA9]/45 px-4 py-1 text-[9.5px] font-bold uppercase tracking-[0.28em] text-[#E6D6B0]">
                            {{ $sumberKutipanAyat ?: 'Kalam & Doa' }}
                        </span>
                        <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#DFCFA9]/75"></span>
                    </div>
                </div>
            @endif
        </div>

        {{-- Lengkungan Halus Membuka Mempelai (#EEF4F8) Langsung di Dalam Ayat Pembuka Tanpa Garis Sambungan --}}
        <div aria-hidden="true" class="pointer-events-none relative z-20 w-full leading-none -mb-px">
            <svg viewBox="0 0 460 56" preserveAspectRatio="none" class="block w-full h-11 sm:h-13">
                <path d="M -2,60 L -2,48 Q 230,-8 462,48 L 462,60 Z" fill="#EEF4F8" />
            </svg>
        </div>
    </section>
@endif

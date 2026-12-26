@php
    $pakaiVideoHeroAzure =
        (!empty($asetAzure['videoHeroWebm']) || !empty($asetAzure['videoHero'])) && empty($urlFotoLatarCustom);
@endphp

<section data-diorama-3d="eksklusif" data-cinema-duration="3800" data-autoscroll-delay="6200"
    class="azure-hero-layar-penuh relative w-full overflow-hidden diorama-panggung-3d bg-[#F8F6FB]">
    <div class="relative w-full h-full diorama-kamera-3d"
        @if ($pakaiVideoHeroAzure) :class="!videoHeroGagal ? 'azure-kamera-video-aktif' : ''" @endif>
        {{-- Fallback Statis Apabila Video Hero Tidak Tersedia --}}
        <div class="absolute inset-0 w-full h-full flex flex-col px-3.5 py-3.5 sm:px-4 sm:py-4 bg-gradient-to-b from-[#F8F6FB] via-[#F2EEF9] to-[#E5DFF2] {{ $pakaiVideoHeroAzure ? 'z-0' : 'z-10' }}"
            @if ($pakaiVideoHeroAzure) x-show="videoHeroGagal" x-cloak @endif>
            <div class="azure-hero-kartu relative flex-1 flex flex-col justify-between w-full rounded-t-[10.5rem] rounded-b-[2rem] border border-[#BCB2DC]/65 overflow-hidden shadow-[0_24px_60px_-18px_rgba(52,46,87,0.24)] bg-[#F8F6FB]"
                :class="undanganTerbuka ? 'azure-hero-terbuka' : ''">
                <div class="absolute inset-0 pointer-events-none">
                    <img src="{{ $urlFotoLatar }}" alt="Azure Floral"
                        @if ($pakaiVideoHeroAzure) loading="lazy" decoding="async" @endif
                        class="w-full h-full object-cover object-center"
                        :class="undanganTerbuka ? 'diorama-latar-eksklusif' : ''">
                    <div aria-hidden="true" class="absolute inset-0"
                        style="background: radial-gradient(ellipse 80% 56% at 50% 46%, rgba(247,245,250,0.92) 0%, rgba(247,245,250,0.72) 48%, rgba(247,245,250,0.22) 78%, transparent 100%);">
                    </div>
                </div>

                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-3 rounded-t-[9.75rem] rounded-b-[1.45rem] border border-[#BCB2DC]/60 z-10">
                </div>

                <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true"
                    @if ($pakaiVideoHeroAzure) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -top-1 -left-1 w-22 sm:w-26 opacity-85 z-20 animasi-ayun-3d">
                <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true"
                    @if ($pakaiVideoHeroAzure) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -top-1 -right-1 w-22 sm:w-26 opacity-85 z-20 -scale-x-100 animasi-ayun-3d-balik">
                <img src="{{ $asetAzure['bungaPenutup'] }}" alt="" aria-hidden="true"
                    @if ($pakaiVideoHeroAzure) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -bottom-1 inset-x-0 w-full opacity-85 z-20">

                @include('komponen-undangan.lapisan-motion', [
                    'efekMotion' => 'kelopak',
                    'konteks' => 'utama',
                ])

                <div
                    class="relative z-20 flex-1 flex flex-col justify-between px-7 pt-18 sm:pt-22 pb-10 text-center">
                    <div class="azure-hero-stagger-1 space-y-1.5">
                        <img src="{{ $asetAzure['mahkota'] }}" alt="" aria-hidden="true"
                            @if ($pakaiVideoHeroAzure) loading="lazy" decoding="async" @endif
                            class="w-30 sm:w-34 mx-auto drop-shadow-xs">
                        <p class="text-[10.5px] font-bold uppercase tracking-[0.36em] text-[#7365A3]">
                            The Wedding Of
                        </p>
                    </div>

                    <div class="azure-hero-stagger-2 my-auto py-5 space-y-4">
                        <h2
                            class="font-serif text-[3.1rem] sm:text-[3.5rem] font-bold leading-[1.02] tracking-tight text-[#352F5C] drop-shadow-[0_2px_16px_rgba(247,245,250,0.96)]">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="my-1.5 flex items-center justify-center gap-3">
                                <span aria-hidden="true"
                                    class="h-px w-10 bg-gradient-to-r from-transparent to-[#BCB2DC]/90"></span>
                                <span
                                    class="font-kaligrafi text-4xl sm:text-[2.75rem] font-normal text-[#7365A3] leading-none">&amp;</span>
                                <span aria-hidden="true"
                                    class="h-px w-10 bg-gradient-to-l from-transparent to-[#BCB2DC]/90"></span>
                            </span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h2>

                        <div
                            class="inline-flex items-center gap-2.5 rounded-full bg-white/92 backdrop-blur-xs border border-[#BCB2DC]/60 px-4 py-1.5 shadow-xs">
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#B36188]"></span>
                            <p class="text-[10.5px] font-semibold uppercase tracking-[0.22em] text-[#443C72]">
                                {{ $tanggalLengkap }}</p>
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#B36188]"></span>
                        </div>
                    </div>

                    <div class="azure-hero-stagger-3">
                        <p class="text-[11px] font-semibold tracking-[0.18em] text-[#7365A3]">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if ($pakaiVideoHeroAzure)
            <video x-ref="heroVideo" x-show="!videoHeroGagal" data-start-at="0" data-motion-lead="850"
                data-playback-rate="1" data-reveal-at="9.2" data-settled-at="11.8" data-respect-save-data="1"
                data-lazy-video="1" muted playsinline webkit-playsinline disablepictureinpicture disableremoteplayback
                preload="metadata" x-on:timeupdate="pantauVideoHero($event)" x-on:ended="selesaiVideoHero()"
                x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;"
                style="transform: scale(1.01);"
                class="absolute inset-0 z-10 w-full h-full object-cover object-center bg-[#F8F6FB] pointer-events-none select-none">
                @if (!empty($asetAzure['videoHero']))
                    <source src="{{ $asetAzure['videoHero'] }}" type="video/mp4">
                @endif
                @if (!empty($asetAzure['videoHeroWebm']))
                    <source src="{{ $asetAzure['videoHeroWebm'] }}" type="video/webm"
                        x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;">
                @endif
            </video>

            {{-- Teks Hero Bersih di Dalam Bingkai Kartus Mutiara Kastil dengan Koreografi Masuk Halus --}}
            <div x-show="!videoHeroGagal"
                class="absolute inset-x-[15%] top-[18%] bottom-[28%] z-20 flex flex-col items-center justify-center text-center px-3 azure-video-teks adat-hero-teks"
                style="--adat-pendar: rgba(247, 245, 250, 0.80); --adat-kilau: rgba(204, 196, 230, 0.45);"
                :class="(undanganTerbuka && teksHeroTampil) ? 'adat-hero-teks-aktif' : 'adat-hero-teks-diam'">
                <div aria-hidden="true"
                    class="pointer-events-none absolute -inset-2 rounded-[3rem] adat-hero-pendar">
                </div>

                <div class="relative z-10 w-full space-y-2.5 drop-shadow-[0_2px_14px_rgba(247,245,250,0.96)]">
                    <div class="space-y-1 adat-hero-eyebrow">
                        <img src="{{ $asetAzure['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" class="w-28 sm:w-32 mx-auto opacity-95">
                        <p class="text-[10.5px] sm:text-[11px] font-bold uppercase tracking-[0.36em] text-[#7365A3]">
                            The Wedding Of
                        </p>
                    </div>

                    <h2 class="relative font-serif font-bold leading-[1.03] tracking-tight text-[#352F5C]"
                        style="font-size: clamp(2.55rem, 10.4vw, 3.3rem);">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -inset-x-6 -inset-y-3 z-10 overflow-hidden adat-hero-kilau-wadah">
                            <span class="block h-full w-1/2 adat-hero-kilau-sapu"></span>
                        </span>
                        <span class="block truncate adat-hero-nama-pria">{{ $undangan->nama_panggilan_pria }}</span>
                        <span class="my-1 flex items-center justify-center gap-3.5">
                            <span aria-hidden="true"
                                class="h-px w-9 bg-gradient-to-r from-transparent to-[#BCB2DC] adat-hero-garis-kiri"></span>
                            <span
                                class="font-kaligrafi font-normal text-[2.35rem] sm:text-[2.75rem] text-[#7365A3] leading-none adat-hero-amp">&amp;</span>
                            <span aria-hidden="true"
                                class="h-px w-9 bg-gradient-to-l from-transparent to-[#BCB2DC] adat-hero-garis-kanan"></span>
                        </span>
                        <span class="block truncate adat-hero-nama-wanita">{{ $undangan->nama_panggilan_wanita }}</span>
                    </h2>

                    <div class="pt-0.5 space-y-1.5 adat-hero-info">
                        <div
                            class="inline-flex items-center gap-2 rounded-full bg-[#F8F6FB]/94 backdrop-blur-xs border border-[#BCB2DC]/65 px-4 py-1.5 shadow-xs max-w-full">
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#B36188] shrink-0"></span>
                            <p
                                class="text-[10.5px] sm:text-[11px] font-semibold uppercase tracking-[0.18em] text-[#443C72] truncate">
                                {{ $tanggalLengkap }}
                            </p>
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#B36188] shrink-0"></span>
                        </div>

                        <p class="text-[11px] sm:text-xs font-semibold tracking-[0.16em] text-[#7365A3] truncate">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>

                    <div aria-hidden="true" class="pt-1 flex justify-center adat-hero-gulir">
                        <div
                            class="w-4 h-7 rounded-full border-[1.5px] border-[#7365A3]/60 flex justify-center pt-1.5">
                            <span class="w-1 h-1.5 rounded-full bg-[#7365A3] animasi-gulir-roda"></span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($pakaiVideoHeroAzure)
            <button type="button" x-show="undanganTerbuka && videoHeroSelesai" x-cloak
                x-transition.opacity.duration.400ms @click="putarUlangVideoHero()" title="Putar ulang animasi pembuka"
                aria-label="Putar ulang animasi pembuka"
                class="absolute bottom-7 left-4 z-50 inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#373160]/88 backdrop-blur-md border border-[#D8D1EC]/65 text-[#F8F6FB] shadow-md hover:bg-[#504782] active:scale-95 transition cursor-pointer">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                    <path d="M3 3v5h5" />
                </svg>
            </button>
        @endif

        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-28 z-40"
            style="background: linear-gradient(180deg, transparent 0%, rgba(46,40,78,0.34) 42%, rgba(46,40,78,0.84) 78%, #322C56 100%);"></div>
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

    {{-- Ayat Pembuka: Ruang Kastil Twilight Sapphire dengan Kubah Gotik & Merak Perak --}}
    <section data-section-pembuka="azure"
        class="relative -mt-px bg-gradient-to-b from-[#322C56] via-[#443C73] to-[#322C56] text-[#F8F6FB] pt-9 pb-0 overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 overflow-hidden"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 20%, rgba(0,0,0,0.85) 80%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 20%, rgba(0,0,0,0.85) 80%, transparent 100%);">
            <img src="{{ $asetAzure['latar'] }}" alt="" loading="lazy" decoding="async"
                class="w-full h-full object-cover object-center opacity-[0.14] mix-blend-luminosity">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
            style="background: radial-gradient(ellipse 72% 46% at 50% 24%, rgba(214,207,232,0.16) 0%, transparent 66%), radial-gradient(ellipse 68% 42% at 50% 82%, rgba(230,184,206,0.14) 0%, transparent 68%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 opacity-70 azure-pola-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%);"></div>

        <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute -top-1 -left-2 w-26 sm:w-30 opacity-44 z-10">
        <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute -top-1 -right-2 w-26 sm:w-30 -scale-x-100 opacity-44 z-10">

        <div class="relative z-20 max-w-[392px] mx-auto px-5 pb-12">
            {{-- Mahkota Perak & Label Babak --}}
            <div data-gsap="turun" class="flex flex-col items-center gap-2 pb-6">
                <div class="flex items-center justify-center gap-3">
                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#D8D1EC]/75"></span>
                    <img src="{{ $asetAzure['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" class="w-32 sm:w-36 opacity-95 drop-shadow-[0_6px_14px_rgba(22,18,43,0.55)]">
                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#D8D1EC]/75"></span>
                </div>
                <p class="text-[9.5px] font-bold uppercase tracking-[0.36em] text-[#D8D1EC]/92">
                    Love &amp; Blessing
                </p>
            </div>

            {{-- Lembar Folio Porselen Kastil Azure: Potret Vertikal Berbingkai Perak di Atas, Kutipan Letterpress di Bawah --}}
            <article data-gsap="naik"
                class="relative rounded-[2rem] bg-gradient-to-b from-[#FCFBFD] via-[#F7F3FB] to-[#EDE7F6] border-[1.5px] border-[#D8D1EC]/85 shadow-[0_28px_60px_-18px_rgba(18,14,38,0.82)] text-[#352F5C] overflow-visible kartu-3d">
                {{-- Bingkai Filigree Dalam Porselen --}}
                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-2.5 rounded-[1.5rem] border border-[#B0A4D4]/45">
                    <span class="absolute -top-[3px] left-1/2 -translate-x-1/2 h-1.5 w-1.5 rotate-45 bg-[#9486C2]"></span>
                    <span class="absolute -bottom-[3px] left-1/2 -translate-x-1/2 h-1.5 w-1.5 rotate-45 bg-[#9486C2]"></span>
                </div>
                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-0 rounded-[2rem] opacity-40 azure-kertas-embun overflow-hidden"></div>

                {{-- Segel Monogram Perak-Sapphire Mengapung di Puncak Kartu --}}
                <div data-gsap="mekar" class="relative z-30 -mt-4 flex justify-center">
                    <span
                        class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#322C56] via-[#4C437E] to-[#322C56] border-2 border-[#FCFBFD] ring-1 ring-[#B8AED8] px-4.5 py-1 text-[10.5px] font-serif font-bold tracking-[0.22em] text-[#F8F6FB] shadow-[0_10px_22px_-6px_rgba(22,18,43,0.62)]">
                        <span>{{ $undangan->inisialPria() }}</span>
                        <span class="font-kaligrafi text-sm font-normal text-[#E8B8CF] leading-none">&amp;</span>
                        <span>{{ $undangan->inisialWanita() }}</span>
                    </span>
                </div>

                {{-- Bagian Atas Kartu: Bingkai Potret Vertikal (4:5) & Merak Perak --}}
                @if ($adaFotoPembuka)
                    <div data-gsap="potret" class="relative z-20 px-6 sm:px-7 pt-6 pb-2">
                        <div class="relative mx-auto max-w-[264px]">
                            {{-- Merak Perak Bertengger di Sudut Kanan Atas Bingkai Potret --}}
                            <img src="{{ $asetAzure['merak'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute -top-5 -right-5 z-30 w-13 sm:w-14 opacity-95 drop-shadow-[0_6px_12px_rgba(32,27,64,0.36)] animasi-melayang">

                            {{-- Bunga Hydrangea Sudut Kiri Bawah Bingkai Potret --}}
                            <img src="{{ $asetAzure['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                                decoding="async"
                                class="pointer-events-none absolute -bottom-3.5 -left-4 z-30 w-16 -scale-y-100 opacity-88 drop-shadow-xs">

                            <div
                                class="relative overflow-hidden rounded-[1.45rem] bg-[#282247] p-1.5 border border-[#B8AED8]/80 shadow-[0_20px_40px_-14px_rgba(35,30,62,0.52)]">
                                <div class="relative overflow-hidden rounded-[1.1rem] aspect-[4/5] bg-[#1D1835]">
                                    <img src="{{ $urlFotoPembuka }}"
                                        alt="Foto Pembuka {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                        data-gsap-scrub="foto" loading="lazy" decoding="async"
                                        class="w-full h-full object-cover object-[50%_20%]">
                                    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                        style="background: linear-gradient(180deg, rgba(35,30,62,0.06) 0%, transparent 56%, rgba(35,30,62,0.62) 100%);">
                                    </div>
                                    <span aria-hidden="true"
                                        class="pointer-events-none absolute inset-2 rounded-[0.82rem] border border-white/35"></span>

                                    {{-- Pita Nama Pasangan Halus di Dasar Potret --}}
                                    <div class="absolute inset-x-0 bottom-3 z-10 text-center">
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-[#282247]/74 backdrop-blur-sm border border-[#D8D1EC]/48 px-3.5 py-0.5 text-[10px] font-medium tracking-[0.16em] text-[#F8F6FB]">
                                            <span>{{ $undangan->nama_panggilan_pria }}</span>
                                            <span class="font-kaligrafi text-sm text-[#E8B8CF] leading-none">&amp;</span>
                                            <span>{{ $undangan->nama_panggilan_wanita }}</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="relative z-20 px-6 pt-5 pb-1 text-center">
                        <p class="font-kaligrafi text-3xl text-[#3E376B] leading-tight">
                            {{ $undangan->nama_panggilan_pria }} <span class="text-[#B86B8E]">&amp;</span> {{ $undangan->nama_panggilan_wanita }}
                        </p>
                    </div>
                @endif

                {{-- Pembatas Garland Bunga Azure --}}
                <div class="relative z-20 flex items-center justify-center px-6 pt-3 pb-1">
                    <img src="{{ $asetAzure['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" class="w-34 opacity-92 drop-shadow-2xs">
                </div>

                {{-- Bagian Bawah Kartu: Kutipan Ayat Editorial Letterpress --}}
                <div class="relative z-20 px-6 sm:px-7 pt-2 pb-7 text-center space-y-3.5">
                    @if ($isiKutipanAyat !== '')
                        <blockquote data-gsap="teks" data-gsap-delay="0.06"
                            class="azure-serif italic text-[16px] sm:text-[17px] font-medium leading-[1.82] text-[#352F5C]">
                            &ldquo;{{ $isiKutipanAyat }}&rdquo;
                        </blockquote>

                        <div class="flex items-center justify-center gap-2.5 pt-0.5">
                            <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#B0A4D4]"></span>
                            <span
                                class="rounded-full bg-[#352F5C]/[0.07] border border-[#C98CA8]/45 px-3.5 py-0.5 text-[9.5px] font-bold uppercase tracking-[0.24em] text-[#9E5678]">
                                {{ $sumberKutipanAyat ?: 'Kalam & Doa' }}
                            </span>
                            <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#B0A4D4]"></span>
                        </div>
                    @endif
                </div>
            </article>
        </div>

        {{-- Lengkungan Halus Membuka Mempelai (#F1EDF8) Langsung di Dalam Ayat Pembuka Tanpa Garis Sambungan --}}
        <div aria-hidden="true" class="pointer-events-none relative z-20 w-full leading-none -mb-px">
            <svg viewBox="0 0 460 56" preserveAspectRatio="none" class="block w-full h-11 sm:h-13">
                <path d="M -2,60 L -2,48 Q 230,-8 462,48 L 462,60 Z" fill="#F1EDF8" />
            </svg>
        </div>
    </section>
@endif

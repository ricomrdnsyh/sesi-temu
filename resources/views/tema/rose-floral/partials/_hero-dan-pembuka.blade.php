@php
    $pakaiVideoHeroRose =
        (!empty($asetRose['videoHeroWebm']) || !empty($asetRose['videoHero'])) && empty($urlFotoLatarCustom);
@endphp

<section data-diorama-3d="eksklusif" data-cinema-duration="3800" data-autoscroll-delay="6200"
    class="rose-hero-layar-penuh relative w-full overflow-hidden diorama-panggung-3d bg-[#FBF3F5]">
    <div class="relative w-full h-full diorama-kamera-3d"
        @if ($pakaiVideoHeroRose) :class="!videoHeroGagal ? 'rose-kamera-video-aktif' : ''" @endif>
        {{-- Fallback Statis Apabila Video Hero Tidak Tersedia --}}
        <div class="absolute inset-0 w-full h-full flex flex-col px-3.5 py-3.5 sm:px-4 sm:py-4 bg-gradient-to-b from-[#FBF3F5] via-[#F6E8ED] to-[#EED9E1] {{ $pakaiVideoHeroRose ? 'z-0' : 'z-10' }}"
            @if ($pakaiVideoHeroRose) x-show="videoHeroGagal" x-cloak @endif>
            <div class="rose-hero-kartu relative flex-1 flex flex-col justify-between w-full rounded-t-[10.5rem] rounded-b-[2rem] border border-[#D8B982]/60 overflow-hidden shadow-[0_24px_60px_-18px_rgba(131,53,83,0.24)] bg-[#FBF3F5]"
                :class="undanganTerbuka ? 'rose-hero-terbuka' : ''">
                <div class="absolute inset-0 pointer-events-none">
                    <img src="{{ $urlFotoLatar }}" alt="Rose Floral"
                        @if ($pakaiVideoHeroRose) loading="lazy" decoding="async" @endif
                        class="w-full h-full object-cover object-center"
                        :class="undanganTerbuka ? 'diorama-latar-eksklusif' : ''">
                    <div aria-hidden="true" class="absolute inset-0"
                        style="background: radial-gradient(ellipse 80% 56% at 50% 46%, rgba(251,243,245,0.92) 0%, rgba(251,243,245,0.72) 48%, rgba(251,243,245,0.22) 78%, transparent 100%);">
                    </div>
                </div>

                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-3 rounded-t-[9.75rem] rounded-b-[1.45rem] border border-[#D8B982]/60 z-10">
                </div>

                <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true"
                    @if ($pakaiVideoHeroRose) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -top-1 -left-1 w-22 sm:w-26 opacity-85 z-20 animasi-ayun-3d">
                <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true"
                    @if ($pakaiVideoHeroRose) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -top-1 -right-1 w-22 sm:w-26 opacity-85 z-20 -scale-x-100 animasi-ayun-3d-balik">
                <img src="{{ $asetRose['bungaPenutup'] }}" alt="" aria-hidden="true"
                    @if ($pakaiVideoHeroRose) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -bottom-1 inset-x-0 w-full opacity-85 z-20">

                @include('komponen-undangan.lapisan-motion', [
                    'efekMotion' => 'kelopak',
                    'konteks' => 'utama',
                ])

                <div
                    class="relative z-20 flex-1 flex flex-col justify-between px-7 pt-18 sm:pt-22 pb-10 text-center">
                    <div class="rose-hero-stagger-1 space-y-1.5">
                        <img src="{{ $asetRose['mahkota'] }}" alt="" aria-hidden="true"
                            @if ($pakaiVideoHeroRose) loading="lazy" decoding="async" @endif
                            class="w-30 sm:w-34 mx-auto drop-shadow-xs">
                        <p class="text-[10.5px] font-bold uppercase tracking-[0.36em] text-[#AE476D]">
                            The Wedding Of
                        </p>
                    </div>

                    <div class="rose-hero-stagger-2 my-auto py-5 space-y-4">
                        <h2
                            class="font-serif text-[3.1rem] sm:text-[3.5rem] font-bold leading-[1.02] tracking-tight text-[#923E5D] drop-shadow-[0_2px_16px_rgba(251,243,245,0.96)]">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="my-1.5 flex items-center justify-center gap-3">
                                <span aria-hidden="true"
                                    class="h-px w-10 bg-gradient-to-r from-transparent to-[#D8B982]/85"></span>
                                <span
                                    class="font-kaligrafi text-4xl sm:text-[2.75rem] font-normal text-[#C95880] leading-none">&amp;</span>
                                <span aria-hidden="true"
                                    class="h-px w-10 bg-gradient-to-l from-transparent to-[#D8B982]/85"></span>
                            </span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h2>

                        <div
                            class="inline-flex items-center gap-2.5 rounded-full bg-white/92 backdrop-blur-xs border border-[#D8B982]/55 px-4 py-1.5 shadow-xs">
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#C95880]"></span>
                            <p class="text-[10.5px] font-semibold uppercase tracking-[0.22em] text-[#AD5776]">
                                {{ $tanggalLengkap }}</p>
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#C95880]"></span>
                        </div>
                    </div>

                    <div class="rose-hero-stagger-3">
                        <p class="text-[11px] font-semibold tracking-[0.18em] text-[#C95880]">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if ($pakaiVideoHeroRose)
            <video x-ref="heroVideo" x-show="!videoHeroGagal" data-start-at="0" data-motion-lead="850"
                data-playback-rate="1" data-reveal-at="8.2" data-settled-at="10.8" data-respect-save-data="1"
                data-lazy-video="1" muted playsinline webkit-playsinline disablepictureinpicture disableremoteplayback
                preload="metadata" x-on:timeupdate="pantauVideoHero($event)" x-on:ended="selesaiVideoHero()"
                x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;"
                style="transform: scale(1.01);"
                class="absolute inset-0 z-10 w-full h-full object-cover object-center bg-[#FBF3F5] pointer-events-none select-none">
                @if (!empty($asetRose['videoHero']))
                    <source src="{{ $asetRose['videoHero'] }}" type="video/mp4">
                @endif
                @if (!empty($asetRose['videoHeroWebm']))
                    <source src="{{ $asetRose['videoHeroWebm'] }}" type="video/webm"
                        x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;">
                @endif
            </video>

            {{-- Teks Hero Bersih di Dalam Bingkai Emas Bertakik dengan Koreografi Masuk Halus --}}
            <div x-show="!videoHeroGagal"
                class="absolute inset-x-[15%] top-[16%] bottom-[26%] z-20 flex flex-col items-center justify-center text-center px-3 rose-video-teks adat-hero-teks"
                style="--adat-pendar: rgba(252, 245, 247, 0.78); --adat-kilau: rgba(240, 182, 200, 0.42);"
                :class="(undanganTerbuka && teksHeroTampil) ? 'adat-hero-teks-aktif' : 'adat-hero-teks-diam'">
                <div aria-hidden="true"
                    class="pointer-events-none absolute -inset-2 rounded-[3rem] adat-hero-pendar">
                </div>

                <div class="relative z-10 w-full space-y-3 drop-shadow-[0_2px_14px_rgba(252,245,247,0.96)]">
                    <div class="space-y-1.5 adat-hero-eyebrow">
                        <img src="{{ $asetRose['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" class="w-30 sm:w-34 mx-auto opacity-95">
                        <p class="text-[10.5px] sm:text-[11px] font-bold uppercase tracking-[0.36em] text-[#AE476D]">
                            The Wedding Of
                        </p>
                    </div>

                    <h2 class="relative font-serif font-bold leading-[1.03] tracking-tight text-[#923E5D]"
                        style="font-size: clamp(2.6rem, 10.6vw, 3.35rem);">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -inset-x-6 -inset-y-3 z-10 overflow-hidden adat-hero-kilau-wadah">
                            <span class="block h-full w-1/2 adat-hero-kilau-sapu"></span>
                        </span>
                        <span class="block truncate adat-hero-nama-pria">{{ $undangan->nama_panggilan_pria }}</span>
                        <span class="my-1.5 flex items-center justify-center gap-3.5">
                            <span aria-hidden="true"
                                class="h-px w-9 bg-gradient-to-r from-transparent to-[#D8B982] adat-hero-garis-kiri"></span>
                            <span
                                class="font-kaligrafi font-normal text-[2.4rem] sm:text-[2.85rem] text-[#C95880] leading-none adat-hero-amp">&amp;</span>
                            <span aria-hidden="true"
                                class="h-px w-9 bg-gradient-to-l from-transparent to-[#D8B982] adat-hero-garis-kanan"></span>
                        </span>
                        <span class="block truncate adat-hero-nama-wanita">{{ $undangan->nama_panggilan_wanita }}</span>
                    </h2>

                    <div class="pt-0.5 space-y-2 adat-hero-info">
                        <div
                            class="inline-flex items-center gap-2 rounded-full bg-[#FBF3F5]/94 backdrop-blur-xs border border-[#D8B982]/60 px-4 py-1.5 shadow-xs max-w-full">
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#C95880] shrink-0"></span>
                            <p
                                class="text-[10.5px] sm:text-[11px] font-semibold uppercase tracking-[0.18em] text-[#A85271] truncate">
                                {{ $tanggalLengkap }}
                            </p>
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#C95880] shrink-0"></span>
                        </div>

                        <p class="text-[11px] sm:text-xs font-semibold tracking-[0.16em] text-[#C95880] truncate">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>

                    <div aria-hidden="true" class="pt-1 flex justify-center adat-hero-gulir">
                        <div
                            class="w-4 h-7 rounded-full border-[1.5px] border-[#AE476D]/60 flex justify-center pt-1.5">
                            <span class="w-1 h-1.5 rounded-full bg-[#C95880] animasi-gulir-roda"></span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($pakaiVideoHeroRose)
            <button type="button" x-show="undanganTerbuka && videoHeroSelesai" x-cloak
                x-transition.opacity.duration.400ms @click="putarUlangVideoHero()" title="Putar ulang animasi pembuka"
                aria-label="Putar ulang animasi pembuka"
                class="absolute bottom-7 left-4 z-50 inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#9E4968]/88 backdrop-blur-md border border-[#DFCCA4]/65 text-[#FBF3F5] shadow-md hover:bg-[#B86382] active:scale-95 transition cursor-pointer">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                    <path d="M3 3v5h5" />
                </svg>
            </button>
        @endif

        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-28 z-40"
            style="background: linear-gradient(180deg, transparent 0%, rgba(140,57,87,0.34) 42%, rgba(140,57,87,0.84) 78%, #8C3957 100%);"></div>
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

    {{-- Ayat Pembuka: Ruang Istana Velvet Rosewood dengan Medali Kubah & Kupu-Kupu Mawar --}}
    <section data-section-pembuka="rose"
        class="relative -mt-px bg-gradient-to-b from-[#8C3957] via-[#A14C6B] to-[#8C3957] text-[#FBF3F5] px-5 pt-9 pb-14 overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 overflow-hidden"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 20%, rgba(0,0,0,0.85) 80%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 20%, rgba(0,0,0,0.85) 80%, transparent 100%);">
            <img src="{{ $asetRose['latar'] }}" alt="" loading="lazy" decoding="async"
                class="w-full h-full object-cover object-center opacity-[0.14] mix-blend-luminosity">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
            style="background: radial-gradient(ellipse 72% 46% at 50% 24%, rgba(244,230,200,0.16) 0%, transparent 66%), radial-gradient(ellipse 68% 42% at 50% 82%, rgba(240,182,200,0.14) 0%, transparent 68%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 opacity-70 rose-pola-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%);"></div>

        <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute -top-1 -left-2 w-26 sm:w-30 opacity-44 z-10">
        <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute -top-1 -right-2 w-26 sm:w-30 -scale-x-100 opacity-44 z-10">

        <div class="relative z-20 max-w-[392px] mx-auto">
            <div data-gsap="turun" class="flex flex-col items-center gap-2 pb-6">
                <div class="flex items-center justify-center gap-3">
                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#DFCCA4]/75"></span>
                    <img src="{{ $asetRose['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" class="w-32 sm:w-36 opacity-95 drop-shadow-[0_6px_14px_rgba(105,33,60,0.55)]">
                    <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#DFCCA4]/75"></span>
                </div>
                <p class="text-[9.5px] font-bold uppercase tracking-[0.36em] text-[#F4E6C8]/92">
                    Love &amp; Blessing
                </p>
            </div>

            @if ($adaFotoPembuka)
                <div data-gsap="potret" class="relative mx-auto max-w-[332px] px-2">
                    {{-- Kupu-Kupu Mawar Melayang di Sudut Kanan Atas Kubah --}}
                    <img src="{{ $asetRose['kupu'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="pointer-events-none absolute -top-4 -right-2 z-30 w-12 sm:w-14 opacity-95 drop-shadow-[0_8px_16px_rgba(105,33,60,0.55)] animasi-melayang">

                    {{-- Bingkai Kubah Istana Mawar Ganda --}}
                    <div
                        class="relative overflow-hidden rounded-t-[9rem] rounded-b-[1.6rem] border-[1.5px] border-[#DFCCA4]/65 bg-[#752946] p-1.5 shadow-[0_26px_54px_-16px_rgba(102,32,58,0.82)] kartu-3d">
                        <div class="relative overflow-hidden rounded-t-[8.4rem] rounded-b-[1.25rem] aspect-[4/3.35] bg-[#6B223C]">
                            <img src="{{ $urlFotoPembuka }}"
                                alt="Foto Pembuka {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                data-gsap-scrub="foto" loading="lazy" decoding="async"
                                class="w-full h-full object-cover object-[50%_22%]">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                style="background: linear-gradient(180deg, rgba(125,47,77,0.08) 0%, transparent 48%, rgba(125,47,77,0.44) 100%);">
                            </div>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute inset-2 rounded-t-[7.8rem] rounded-b-[0.95rem] border border-[#F4E6C8]/35"></span>
                        </div>
                    </div>

                    <img src="{{ $asetRose['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async"
                        class="pointer-events-none absolute -bottom-5 -left-4 z-30 w-20 -scale-y-100 opacity-85 drop-shadow-[0_8px_14px_rgba(102,32,58,0.45)]">
                </div>
            @else
                <div data-gsap="mekar" class="pb-4 flex justify-center">
                    <div
                        class="relative flex h-22 w-22 items-center justify-center rounded-full bg-[#752946]/90 border border-[#DFCCA4]/70 shadow-[0_14px_30px_-10px_rgba(102,32,58,0.68)]">
                        <span aria-hidden="true" class="absolute inset-1.5 rounded-full border border-dashed border-[#F0B6C8]/48"></span>
                        <div class="inline-flex items-baseline gap-1 font-serif text-xl font-bold text-[#FBF3F5]">
                            <span>{{ $undangan->inisialPria() }}</span>
                            <span class="font-kaligrafi text-xl font-normal text-[#F0B6C8]">&amp;</span>
                            <span>{{ $undangan->inisialWanita() }}</span>
                        </div>
                    </div>
                </div>
            @endif

            @if ($isiKutipanAyat !== '')
                <div data-gsap="naik" data-gsap-delay="0.06"
                    class="relative z-20 {{ $adaFotoPembuka ? '-mt-7 mx-2' : 'mt-2' }}">
                    <div
                        class="relative rounded-[1.75rem] bg-[#8E3B59]/92 backdrop-blur-md border border-[#DFCCA4]/58 px-6 pt-7 pb-8 text-center shadow-[0_24px_48px_-16px_rgba(110,36,64,0.55)] overflow-hidden space-y-4">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#F0B6C8]/75 to-transparent"></div>

                        <img src="{{ $asetRose['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" class="relative z-10 w-34 mx-auto opacity-95 drop-shadow-[0_4px_10px_rgba(110,36,64,0.4)]">

                        <blockquote data-gsap="teks" data-gsap-delay="0.08"
                            class="relative z-10 rose-serif italic text-[16px] sm:text-[17.5px] font-medium leading-[1.86] text-[#FBF3F5]/95">
                            &ldquo;{{ $isiKutipanAyat }}&rdquo;
                        </blockquote>

                        {{-- Sumber Ayat Tersusun Tengah dengan Garis Emas Simetris --}}
                        <div class="relative z-10 pt-1 flex items-center justify-center gap-3">
                            <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#DFCCA4]/70"></span>
                            <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[0.28em] text-[#F0B6C8]">
                                <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#DFCCA4]"></span>
                                <span>{{ $sumberKutipanAyat ?: 'Kalam & Doa' }}</span>
                                <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#DFCCA4]"></span>
                            </span>
                            <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#DFCCA4]/70"></span>
                        </div>
                    </div>

                    {{-- Segel Monogram A & M Mengapung Rapi di Tepi Bawah Plakat --}}
                    <div data-gsap="mekar" data-gsap-delay="0.10" class="relative z-30 -mt-3.5 flex justify-center">
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#A34E6D] via-[#B86382] to-[#A34E6D] border border-[#DFCCA4]/75 ring-2 ring-[#8C3957] px-4 py-1 text-[10.5px] font-serif font-bold tracking-[0.2em] text-[#FBF3F5] shadow-[0_8px_18px_-4px_rgba(110,36,64,0.52)]">
                            <span>{{ $undangan->inisialPria() }}</span>
                            <span class="font-kaligrafi text-sm font-normal text-[#F0B6C8] leading-none">&amp;</span>
                            <span>{{ $undangan->inisialWanita() }}</span>
                        </span>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endif

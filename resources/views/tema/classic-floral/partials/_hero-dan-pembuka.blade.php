@php
    $pakaiVideoHeroClassic =
        (!empty($asetClassic['videoHeroWebm']) || !empty($asetClassic['videoHero'])) && empty($urlFotoLatarCustom);
@endphp

<section data-diorama-3d="basic" data-cinema-duration="3800" data-autoscroll-delay="6200"
    class="classic-hero-layar-penuh relative w-full overflow-hidden diorama-panggung-3d bg-[#F6F3EC]">
    <div class="relative w-full h-full diorama-kamera-3d"
        @if ($pakaiVideoHeroClassic) :class="!videoHeroGagal ? 'classic-kamera-video-aktif' : ''" @endif>
        {{-- Fallback Statis Apabila Video Hero Tidak Tersedia --}}
        <div class="absolute inset-0 w-full h-full flex flex-col px-3.5 py-3.5 sm:px-4 sm:py-4 bg-gradient-to-b from-[#FBF9F5] via-[#F4F2EC] to-[#ECEAE2] {{ $pakaiVideoHeroClassic ? 'z-0' : 'z-10' }}"
            @if ($pakaiVideoHeroClassic) x-show="videoHeroGagal"
                x-cloak @endif>
            <div class="classic-hero-kartu relative flex-1 flex flex-col justify-between w-full rounded-t-[10.5rem] rounded-b-[2rem] border border-[#C8B07E]/60 overflow-hidden shadow-[0_24px_60px_-18px_rgba(40,57,45,0.24)] bg-[#FBF9F5]"
                :class="undanganTerbuka ? 'classic-hero-terbuka' : ''">
                <div class="absolute inset-0 pointer-events-none">
                    <img src="{{ $urlFotoLatar }}" alt="Classic Floral"
                        @if ($pakaiVideoHeroClassic) loading="lazy" decoding="async" @endif
                        class="w-full h-full object-cover object-center"
                        :class="undanganTerbuka ? 'diorama-latar-basic' : ''">
                    <div aria-hidden="true" class="absolute inset-0"
                        style="background: radial-gradient(ellipse 80% 56% at 50% 46%, rgba(251,249,245,0.92) 0%, rgba(251,249,245,0.72) 48%, rgba(251,249,245,0.22) 78%, transparent 100%);">
                    </div>
                </div>

                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-3 rounded-t-[9.75rem] rounded-b-[1.45rem] border border-[#C8B07E]/60 z-10">
                </div>

                <img src="{{ $asetClassic['wisteria'] }}" alt="" aria-hidden="true"
                    @if ($pakaiVideoHeroClassic) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -top-1 inset-x-0 w-full opacity-85 z-20">
                <img src="{{ $asetClassic['sudut'] }}" alt=""
                    @if ($pakaiVideoHeroClassic) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -top-2 -left-2 w-20 sm:w-24 opacity-85 z-20 animasi-ayun-3d">
                <img src="{{ $asetClassic['sudut'] }}" alt=""
                    @if ($pakaiVideoHeroClassic) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -top-2 -right-2 w-20 sm:w-24 opacity-85 z-20 -scale-x-100 animasi-ayun-3d-balik">
                <img src="{{ $asetClassic['kupu'] }}" alt="" aria-hidden="true"
                    @if ($pakaiVideoHeroClassic) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute top-28 right-6 w-9 sm:w-10 opacity-85 z-20 animasi-melayang">

                @include('komponen-undangan.lapisan-motion', [
                    'efekMotion' => 'kelopak',
                    'konteks' => 'utama',
                ])

                <div
                    class="relative z-20 flex-1 flex flex-col justify-between px-7 pt-18 sm:pt-22 pb-8 text-center">
                    <div class="classic-hero-stagger-1 space-y-1.5">
                        <img src="{{ $asetClassic['mahkota'] }}" alt="" aria-hidden="true"
                            @if ($pakaiVideoHeroClassic) loading="lazy" decoding="async" @endif
                            class="w-24 sm:w-28 mx-auto drop-shadow-xs">
                        <p class="text-[10.5px] font-bold uppercase tracking-[0.36em] text-[#4E6854]">
                            The Wedding Of
                        </p>
                    </div>

                    <div class="classic-hero-stagger-2 my-auto py-5 space-y-4">
                        <h2
                            class="font-serif text-[3.15rem] sm:text-[3.55rem] font-bold leading-[1.02] tracking-tight text-[#28392D] drop-shadow-[0_2px_16px_rgba(251,249,245,0.95)]">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="my-1.5 flex items-center justify-center gap-3">
                                <span aria-hidden="true"
                                    class="h-px w-10 bg-gradient-to-r from-transparent to-[#C8B07E]/85"></span>
                                <span
                                    class="font-kaligrafi text-4xl sm:text-[2.75rem] font-normal text-[#B36D82] leading-none">&amp;</span>
                                <span aria-hidden="true"
                                    class="h-px w-10 bg-gradient-to-l from-transparent to-[#C8B07E]/85"></span>
                            </span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h2>

                        <div
                            class="inline-flex items-center gap-2.5 rounded-full bg-white/88 backdrop-blur-xs border border-[#C8B07E]/50 px-4 py-1.5 shadow-xs">
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#B36D82]"></span>
                            <p class="text-[10.5px] font-semibold uppercase tracking-[0.22em] text-[#35483A]">
                                {{ $tanggalLengkap }}</p>
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#B36D82]"></span>
                        </div>
                    </div>

                    <div class="classic-hero-stagger-3">
                        <p class="text-[11px] font-semibold tracking-[0.18em] text-[#8A6F99]">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if ($pakaiVideoHeroClassic)
            <video x-ref="heroVideo" x-show="!videoHeroGagal" data-start-at="0" data-motion-lead="850"
                data-playback-rate="1" data-reveal-at="10.8" data-settled-at="15.0" data-respect-save-data="1"
                data-lazy-video="1" muted playsinline webkit-playsinline disablepictureinpicture disableremoteplayback
                preload="metadata" x-on:timeupdate="pantauVideoHero($event)" x-on:ended="selesaiVideoHero()"
                x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;"
                style="transform: scale(1.01);"
                class="absolute inset-0 z-10 w-full h-full object-cover object-center bg-[#F6F3EC] pointer-events-none select-none">
                @if (!empty($asetClassic['videoHero']))
                    <source src="{{ $asetClassic['videoHero'] }}" type="video/mp4">
                @endif
                @if (!empty($asetClassic['videoHeroWebm']))
                    <source src="{{ $asetClassic['videoHeroWebm'] }}" type="video/webm"
                        x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;">
                @endif
            </video>

            {{-- Teks Hero Ringkas & Bersih dengan Koreografi Masuk Bertahap Halus Seperti Tema Adat --}}
            <div x-show="!videoHeroGagal"
                class="absolute inset-x-[11.5%] top-[16%] bottom-[26%] z-20 flex flex-col items-center justify-center text-center px-3 classic-video-teks adat-hero-teks"
                style="--adat-pendar: rgba(251, 249, 245, 0.72); --adat-kilau: rgba(230, 192, 204, 0.42);"
                :class="(undanganTerbuka && teksHeroTampil) ? 'adat-hero-teks-aktif' : 'adat-hero-teks-diam'">
                <div aria-hidden="true"
                    class="pointer-events-none absolute -inset-3 rounded-t-[10rem] rounded-b-3xl adat-hero-pendar">
                </div>

                <div class="relative z-10 w-full space-y-3.5 drop-shadow-[0_2px_14px_rgba(251,249,245,0.96)]">
                    <div class="space-y-1.5 adat-hero-eyebrow">
                        <img src="{{ $asetClassic['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" class="w-24 sm:w-28 mx-auto opacity-92">
                        <p class="text-[10.5px] sm:text-[11px] font-bold uppercase tracking-[0.36em] text-[#4E6854]">
                            The Wedding Of
                        </p>
                    </div>

                    <h2 class="relative font-serif font-bold leading-[1.03] tracking-tight text-[#28392D]"
                        style="font-size: clamp(2.8rem, 11.4vw, 3.5rem);">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -inset-x-6 -inset-y-3 z-10 overflow-hidden adat-hero-kilau-wadah">
                            <span class="block h-full w-1/2 adat-hero-kilau-sapu"></span>
                        </span>
                        <span class="block truncate adat-hero-nama-pria">{{ $undangan->nama_panggilan_pria }}</span>
                        <span class="my-1.5 flex items-center justify-center gap-3.5">
                            <span aria-hidden="true"
                                class="h-px w-10 bg-gradient-to-r from-transparent to-[#C8B07E] adat-hero-garis-kiri"></span>
                            <span
                                class="font-kaligrafi font-normal text-[2.45rem] sm:text-[2.95rem] text-[#B36D82] leading-none adat-hero-amp">&amp;</span>
                            <span aria-hidden="true"
                                class="h-px w-10 bg-gradient-to-l from-transparent to-[#C8B07E] adat-hero-garis-kanan"></span>
                        </span>
                        <span class="block truncate adat-hero-nama-wanita">{{ $undangan->nama_panggilan_wanita }}</span>
                    </h2>

                    <div class="pt-0.5 space-y-2 adat-hero-info">
                        <div
                            class="inline-flex items-center gap-2 rounded-full bg-[#FBF9F5]/92 backdrop-blur-xs border border-[#C8B07E]/55 px-4 py-1.5 shadow-xs max-w-full">
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#8A6F99] shrink-0"></span>
                            <p
                                class="text-[10.5px] sm:text-[11px] font-semibold uppercase tracking-[0.18em] text-[#35483A] truncate">
                                {{ $tanggalLengkap }}
                            </p>
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#8A6F99] shrink-0"></span>
                        </div>

                        <p class="text-[11px] sm:text-xs font-semibold tracking-[0.16em] text-[#B36D82] truncate">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>

                    <div aria-hidden="true" class="pt-1 flex justify-center adat-hero-gulir">
                        <div
                            class="w-4 h-7 rounded-full border-[1.5px] border-[#4E6854]/60 flex justify-center pt-1.5">
                            <span class="w-1 h-1.5 rounded-full bg-[#B36D82] animasi-gulir-roda"></span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($pakaiVideoHeroClassic)
            <button type="button" x-show="undanganTerbuka && videoHeroSelesai" x-cloak
                x-transition.opacity.duration.400ms @click="putarUlangVideoHero()" title="Putar ulang animasi pembuka"
                aria-label="Putar ulang animasi pembuka"
                class="absolute bottom-7 left-4 z-50 inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#3E5544]/84 backdrop-blur-md border border-[#EDE0C2]/65 text-[#FBF9F5] shadow-md hover:bg-[#4E6854] active:scale-95 transition cursor-pointer">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                    <path d="M3 3v5h5" />
                </svg>
            </button>
        @endif

        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-28 z-40"
            style="background: linear-gradient(180deg, transparent 0%, rgba(251,249,245,0.34) 42%, rgba(251,249,245,0.84) 78%, #FBF9F5 100%);"></div>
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

    {{-- Ayat Pembuka: Kelanjutan Taman Marmer & Bunga Hydrangea-Mawar dari Hero --}}
    <section data-section-pembuka="klasik"
        class="relative -mt-px bg-[#FBF9F5] text-[#28392D] px-5 pt-7 pb-14 overflow-hidden">
        {{-- Latar Arsitektur Taman Marmer yang Melanjutkan Tangga & Kolonade Hero --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 overflow-hidden"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.88) 18%, rgba(0,0,0,0.85) 82%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.88) 18%, rgba(0,0,0,0.85) 82%, transparent 100%);">
            <img src="{{ $asetClassic['latar'] }}" alt="" loading="lazy" decoding="async"
                class="w-full h-full object-cover object-top opacity-62">
            <div class="absolute inset-0"
                style="background: radial-gradient(ellipse 74% 68% at 50% 48%, rgba(251,249,245,0.90) 0%, rgba(251,249,245,0.62) 56%, rgba(251,249,245,0.16) 100%);">
            </div>
        </div>

        {{-- Kabut Gading Penyambung Atas & Bawah --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-16 z-0"
            style="background: linear-gradient(180deg, #FBF9F5 0%, rgba(251,249,245,0.65) 48%, transparent 100%);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-16 z-0"
            style="background: linear-gradient(0deg, #FBF9F5 0%, rgba(251,249,245,0.68) 50%, transparent 100%);"></div>

        {{-- Rangkaian Mawar, Lily, Hydrangea & Wisteria Sudut Atas yang Menjalar Halus dari Dasar Hero --}}
        <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute -top-3 -left-3 w-32 sm:w-36 opacity-80 z-10"
            style="-webkit-mask-image: linear-gradient(180deg, rgba(0,0,0,0.22) 0%, rgba(0,0,0,0.95) 28%, #000 100%); mask-image: linear-gradient(180deg, rgba(0,0,0,0.22) 0%, rgba(0,0,0,0.95) 28%, #000 100%);">
        <img src="{{ $asetClassic['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute -top-3 -right-3 w-32 sm:w-36 -scale-x-100 opacity-80 z-10"
            style="-webkit-mask-image: linear-gradient(180deg, rgba(0,0,0,0.22) 0%, rgba(0,0,0,0.95) 28%, #000 100%); mask-image: linear-gradient(180deg, rgba(0,0,0,0.22) 0%, rgba(0,0,0,0.95) 28%, #000 100%);">

        <div class="relative z-20 max-w-[380px] mx-auto text-center space-y-6">
            {{-- Cameo Oval Potret Pembuka / Monogram Medali --}}
            @if ($adaFotoPembuka)
                <div data-gsap="potret" class="relative mx-auto w-[224px] sm:w-[240px] pt-2">
                    <img src="{{ $asetClassic['kupu'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="pointer-events-none absolute top-4 -right-4 w-9 z-20 opacity-90 animasi-melayang">

                    <div class="relative rounded-[999px] bg-white/95 p-2 shadow-[0_22px_44px_-18px_rgba(40,57,45,0.24)] ring-1 ring-[#C8B07E]/55">
                        <div class="overflow-hidden rounded-[999px] aspect-[4/5] bg-[#EAE6DC] ring-1 ring-[#C8B07E]/25">
                            <img src="{{ $urlFotoPembuka }}"
                                alt="Foto Pembuka {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                data-gsap-scrub="foto" loading="lazy" decoding="async"
                                class="w-full h-full object-cover object-[50%_18%]">
                        </div>
                    </div>

                    <div class="relative z-30 -mt-4 inline-flex items-center gap-2 rounded-full bg-white/96 border border-[#C8B07E]/55 px-4 py-1 shadow-sm">
                        <span class="font-serif text-xs font-bold tracking-[0.14em] text-[#28392D]">{{ $undangan->inisialPria() }}</span>
                        <span class="font-kaligrafi text-base text-[#B36D82] leading-none">&amp;</span>
                        <span class="font-serif text-xs font-bold tracking-[0.14em] text-[#28392D]">{{ $undangan->inisialWanita() }}</span>
                    </div>
                </div>
            @else
                <div data-gsap="mekar" class="pt-3 flex flex-col items-center gap-2">
                    <div class="relative flex h-24 w-24 items-center justify-center rounded-full bg-white/95 border border-[#C8B07E]/60 shadow-[0_14px_30px_-12px_rgba(40,57,45,0.2)]">
                        <span aria-hidden="true" class="absolute inset-1.5 rounded-full border border-dashed border-[#C8B07E]/50"></span>
                        <div class="inline-flex items-baseline gap-1 font-serif text-2xl font-bold text-[#28392D]">
                            <span>{{ $undangan->inisialPria() }}</span>
                            <span class="font-kaligrafi text-2xl font-normal text-[#B36D82]">&amp;</span>
                            <span>{{ $undangan->inisialWanita() }}</span>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Lembar Kutipan Letterpress Berbingkai Halus --}}
            @if ($isiKutipanAyat !== '')
                <div data-gsap="naik"
                    class="relative rounded-[2.2rem] bg-white/90 backdrop-blur-sm border border-[#C8B07E]/45 px-6 sm:px-7 py-7 shadow-[0_20px_44px_-20px_rgba(40,57,45,0.18)] overflow-hidden space-y-3.5">
                    <span aria-hidden="true"
                        class="pointer-events-none absolute inset-2 rounded-[1.75rem] border border-[#C8B07E]/22"></span>
                    <span aria-hidden="true"
                        class="pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 font-serif text-[7rem] leading-none text-[#4E6854]/[0.038] select-none">
                        {{ $undangan->inisialPria() }}{{ $undangan->inisialWanita() }}
                    </span>

                    <img src="{{ $asetClassic['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" class="relative z-10 w-30 mx-auto opacity-92">

                    <blockquote data-gsap="teks" data-gsap-delay="0.06"
                        class="relative z-10 classic-serif-halus italic text-[16.5px] sm:text-[17.5px] font-medium leading-[1.82] text-[#2F4235] px-1">
                        &ldquo;{{ $isiKutipanAyat }}&rdquo;
                    </blockquote>

                    <div class="relative z-10 flex items-center justify-center gap-2.5 pt-1">
                        <span aria-hidden="true" class="h-px w-8 bg-[#C8B07E]/60"></span>
                        <span class="rounded-full bg-[#F5EEF3] border border-[#DFC6D1] px-3.5 py-0.5 text-[9.5px] font-bold uppercase tracking-[0.22em] text-[#965469]">
                            {{ $sumberKutipanAyat ?: 'Kalam & Doa' }}
                        </span>
                        <span aria-hidden="true" class="h-px w-8 bg-[#C8B07E]/60"></span>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endif

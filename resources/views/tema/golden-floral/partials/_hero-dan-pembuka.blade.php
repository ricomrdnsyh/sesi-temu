@php
    $pakaiVideoHeroGolden =
        (!empty($asetGolden['videoHeroWebm']) || !empty($asetGolden['videoHero'])) && empty($urlFotoLatarCustom);
@endphp

<section data-diorama-3d="eksklusif" data-cinema-duration="3800" data-autoscroll-delay="6200"
    class="golden-hero-layar-penuh relative w-full overflow-hidden diorama-panggung-3d bg-[#FFF9E4]">
    <div class="relative w-full h-full diorama-kamera-3d"
        @if ($pakaiVideoHeroGolden) :class="!videoHeroGagal ? 'golden-kamera-video-aktif' : ''" @endif>
        {{-- Fallback Statis Apabila Video Hero Tidak Tersedia --}}
        <div class="absolute inset-0 w-full h-full flex flex-col px-3.5 py-3.5 sm:px-4 sm:py-4 bg-gradient-to-b from-[#FFFDF2] via-[#FFF7D6] to-[#FCEBB5] {{ $pakaiVideoHeroGolden ? 'z-0' : 'z-10' }}"
            @if ($pakaiVideoHeroGolden) x-show="videoHeroGagal" x-cloak @endif>
            <div class="golden-hero-kartu relative flex-1 flex flex-col justify-between w-full rounded-t-[10.5rem] rounded-b-[2rem] border border-[#E8C15A]/80 overflow-hidden shadow-[0_24px_60px_-18px_rgba(110,71,6,0.24)] bg-[#FFFDF2]"
                :class="undanganTerbuka ? 'golden-hero-terbuka' : ''">
                <div class="absolute inset-0 pointer-events-none">
                    <img src="{{ $urlFotoLatar }}" alt="Golden Floral"
                        @if ($pakaiVideoHeroGolden) loading="lazy" decoding="async" @endif
                        class="w-full h-full object-cover object-center"
                        :class="undanganTerbuka ? 'diorama-latar-eksklusif' : ''">
                    <div aria-hidden="true" class="absolute inset-0"
                        style="background: radial-gradient(ellipse 80% 56% at 50% 46%, rgba(255,253,242,0.92) 0%, rgba(255,247,214,0.74) 48%, rgba(255,247,214,0.22) 78%, transparent 100%);">
                    </div>
                </div>

                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-3 rounded-t-[9.75rem] rounded-b-[1.45rem] border border-[#E8C15A]/70 z-10">
                </div>

                <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true"
                    @if ($pakaiVideoHeroGolden) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -top-1 -left-1 w-22 sm:w-26 opacity-88 z-20 animasi-ayun-3d">
                <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true"
                    @if ($pakaiVideoHeroGolden) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -top-1 -right-1 w-22 sm:w-26 opacity-88 z-20 -scale-x-100 animasi-ayun-3d-balik">
                <img src="{{ $asetGolden['bungaPenutup'] }}" alt="" aria-hidden="true"
                    @if ($pakaiVideoHeroGolden) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -bottom-1 inset-x-0 w-full opacity-88 z-20">

                @include('komponen-undangan.lapisan-motion', [
                    'efekMotion' => 'kelopak',
                    'konteks' => 'utama',
                ])

                <div
                    class="relative z-20 flex-1 flex flex-col justify-between px-7 pt-18 sm:pt-22 pb-10 text-center">
                    <div class="golden-hero-stagger-1 space-y-1.5">
                        <img src="{{ $asetGolden['mahkota'] }}" alt="" aria-hidden="true"
                            @if ($pakaiVideoHeroGolden) loading="lazy" decoding="async" @endif
                            class="w-30 sm:w-34 mx-auto drop-shadow-xs">
                        <p class="text-[10.5px] font-bold uppercase tracking-[0.36em] text-[#B87B0E]">
                            The Wedding Of
                        </p>
                    </div>

                    <div class="golden-hero-stagger-2 my-auto py-5 space-y-4">
                        <h2
                            class="golden-serif text-[2.85rem] sm:text-[3.25rem] font-bold leading-[1.05] tracking-tight text-[#5C3B07] drop-shadow-[0_2px_16px_rgba(255,253,242,0.96)]">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="my-1.5 flex items-center justify-center gap-3">
                                <span aria-hidden="true"
                                    class="h-px w-10 bg-gradient-to-r from-transparent to-[#D99B1C]/90"></span>
                                <span
                                    class="font-kaligrafi text-4xl sm:text-[2.75rem] font-normal text-[#C7870E] leading-none">&amp;</span>
                                <span aria-hidden="true"
                                    class="h-px w-10 bg-gradient-to-l from-transparent to-[#D99B1C]/90"></span>
                            </span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h2>

                        <div
                            class="inline-flex items-center gap-1.5 rounded-full bg-white/94 backdrop-blur-xs border border-[#E8C15A]/80 px-3 py-1 shadow-xs max-w-full">
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#C7870E] shrink-0"></span>
                            <p class="text-[9px] sm:text-[10px] font-semibold uppercase tracking-[0.12em] text-[#5C3B07] whitespace-nowrap">
                                {{ $tanggalLengkap }}</p>
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#C7870E] shrink-0"></span>
                        </div>
                    </div>

                    <div class="golden-hero-stagger-3">
                        <p class="text-[10.5px] font-semibold tracking-[0.14em] text-[#8F5E0A]">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if ($pakaiVideoHeroGolden)
            <video x-ref="heroVideo" x-show="!videoHeroGagal" data-start-at="0" data-motion-lead="850"
                data-playback-rate="1" data-reveal-at="11.2" data-settled-at="13.2" data-respect-save-data="1"
                data-lazy-video="1" muted playsinline webkit-playsinline disablepictureinpicture disableremoteplayback
                preload="metadata" x-on:timeupdate="pantauVideoHero($event)" x-on:ended="selesaiVideoHero()"
                x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;"
                style="transform: scale(1.01);"
                class="absolute inset-0 z-10 w-full h-full object-cover object-center bg-[#FFF9E4] pointer-events-none select-none">
                @if (!empty($asetGolden['videoHero']))
                    <source src="{{ $asetGolden['videoHero'] }}" type="video/mp4">
                @endif
                @if (!empty($asetGolden['videoHeroWebm']))
                    <source src="{{ $asetGolden['videoHeroWebm'] }}" type="video/webm"
                        x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;">
                @endif
            </video>

            {{-- Teks Hero Bersih di Dalam Bingkai Oval Emas Video dengan Koreografi Masuk Halus --}}
            <div x-show="!videoHeroGagal"
                class="absolute inset-x-[12%] top-[22%] bottom-[25%] z-20 flex flex-col items-center justify-center text-center px-2 golden-video-teks adat-hero-teks"
                style="--adat-pendar: rgba(255, 252, 238, 0.86); --adat-kilau: rgba(246, 201, 69, 0.48);"
                :class="(undanganTerbuka && teksHeroTampil) ? 'adat-hero-teks-aktif' : 'adat-hero-teks-diam'">
                <div aria-hidden="true"
                    class="pointer-events-none absolute -inset-2 rounded-[3rem] adat-hero-pendar">
                </div>

                <div class="relative z-10 w-full space-y-2.5 drop-shadow-[0_2px_14px_rgba(255,253,242,0.96)]">
                    <div class="space-y-1 adat-hero-eyebrow">
                        <img src="{{ $asetGolden['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" class="w-26 sm:w-30 mx-auto opacity-95">
                        <p class="text-[10px] sm:text-[10.5px] font-bold uppercase tracking-[0.36em] text-[#B87B0E]">
                            The Wedding Of
                        </p>
                    </div>

                    <h2 class="relative golden-serif font-bold leading-[1.06] tracking-tight text-[#5C3B07]"
                        style="font-size: clamp(2.3rem, 9.4vw, 3rem);">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -inset-x-6 -inset-y-3 z-10 overflow-hidden adat-hero-kilau-wadah">
                            <span class="block h-full w-1/2 adat-hero-kilau-sapu"></span>
                        </span>
                        <span class="block truncate adat-hero-nama-pria">{{ $undangan->nama_panggilan_pria }}</span>
                        <span class="my-1 flex items-center justify-center gap-3.5">
                            <span aria-hidden="true"
                                class="h-px w-9 bg-gradient-to-r from-transparent to-[#D99B1C] adat-hero-garis-kiri"></span>
                            <span
                                class="font-kaligrafi font-normal text-[2.3rem] sm:text-[2.7rem] text-[#C7870E] leading-none adat-hero-amp">&amp;</span>
                            <span aria-hidden="true"
                                class="h-px w-9 bg-gradient-to-l from-transparent to-[#D99B1C] adat-hero-garis-kanan"></span>
                        </span>
                        <span class="block truncate adat-hero-nama-wanita">{{ $undangan->nama_panggilan_wanita }}</span>
                    </h2>

                    <div class="pt-0.5 space-y-1.5 adat-hero-info">
                        <div
                            class="inline-flex items-center gap-1.5 rounded-full bg-[#FFFDF2]/94 backdrop-blur-xs border border-[#E8C15A]/80 px-3 py-1 shadow-xs max-w-full">
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#C7870E] shrink-0"></span>
                            <p
                                class="text-[9px] sm:text-[10px] font-semibold uppercase tracking-[0.12em] text-[#5C3B07] whitespace-nowrap">
                                {{ $tanggalLengkap }}
                            </p>
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#C7870E] shrink-0"></span>
                        </div>

                        <p class="text-[10px] sm:text-[11px] font-semibold tracking-[0.12em] text-[#8F5E0A]">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>

                    <div aria-hidden="true" class="pt-1 flex justify-center adat-hero-gulir">
                        <div
                            class="w-4 h-7 rounded-full border-[1.5px] border-[#9C680D]/65 flex justify-center pt-1.5">
                            <span class="w-1 h-1.5 rounded-full bg-[#C7870E] animasi-gulir-roda"></span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($pakaiVideoHeroGolden)
            <button type="button" x-show="undanganTerbuka && videoHeroSelesai" x-cloak
                x-transition.opacity.duration.400ms @click="putarUlangVideoHero()" title="Putar ulang animasi pembuka"
                aria-label="Putar ulang animasi pembuka"
                class="absolute bottom-7 left-4 z-50 inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#875705]/90 backdrop-blur-md border border-[#FFE27A]/75 text-[#FFFDF5] shadow-md hover:bg-[#A8720F] active:scale-95 transition cursor-pointer">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                    <path d="M3 3v5h5" />
                </svg>
            </button>
        @endif

        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-36 z-40"
            style="background: linear-gradient(180deg, transparent 0%, rgba(135,87,5,0.22) 32%, rgba(135,87,5,0.72) 68%, rgba(135,87,5,0.96) 90%, #875705 100%);"></div>
    </div>
</section>

{{-- Ayat Pembuka: Panggung Kuning Emas Madu + Kolase Foto Berlapis Emas & Plakat Ayat Kaca Beludru --}}
@if ($undangan->fiturAktif('ayat_pembuka'))
    @php
        $teksKutipanMentah = trim((string) ($undangan->kutipan_ayat ?: 'Dan di antara tanda-tanda kebesaran-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang. (QS. Ar-Rum: 21)'));
        $isiKutipan = $teksKutipanMentah;
        $sumberKutipan = '';
        if ($teksKutipanMentah !== '' && preg_match('/^(.*?)\s*\(([^()]{3,60})\)\s*$/us', $teksKutipanMentah, $cocokAyat)) {
            $isiKutipan = trim($cocokAyat[1]);
            $sumberKutipan = trim($cocokAyat[2]);
        }
        $isiKutipan = trim($isiKutipan, " \t\n\r\0\x0B\"'\u{201C}\u{201D}");
        $adaFotoPembuka = !$tanpaFoto && !empty($urlFotoPembuka);
    @endphp
<section data-layout-pembuka="golden"
    class="relative -mt-px bg-gradient-to-b from-[#875705] via-[#9C680D] to-[#724804] shadow-[0_-2px_0_0_#875705] text-[#FFFDF5] pt-10 pb-0 overflow-hidden">
    {{-- Latar Ukiran & Pola Filigree dengan Mask Gradasi Atas-Bawah agar Transisi dari Hero Mulus Tanpa Garis --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 overflow-hidden"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 22%, rgba(0,0,0,0.85) 82%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 22%, rgba(0,0,0,0.85) 82%, transparent 100%);">
        <img src="{{ $asetGolden['latar'] }}" alt="" loading="lazy" decoding="async"
            class="w-full h-full object-cover object-center opacity-[0.12] mix-blend-luminosity">
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 opacity-65 golden-pola-gelap"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 20%, rgba(0,0,0,0.95) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 20%, rgba(0,0,0,0.95) 84%, transparent 100%);"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
        style="background: radial-gradient(ellipse 80% 50% at 50% 38%, rgba(255,226,122,0.30) 0%, rgba(217,155,28,0.10) 48%, transparent 74%);">
    </div>

    <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-2 -left-1 w-24 opacity-52 z-10">
    <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-2 -right-1 w-24 -scale-x-100 opacity-52 z-10">

    <div class="relative z-10 max-w-md mx-auto px-5 pb-13 text-center space-y-7">
        {{-- Tajuk Atas --}}
        <div class="space-y-1.5">
            <img src="{{ $asetGolden['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                data-gsap="turun" class="w-34 mx-auto opacity-95 drop-shadow-[0_6px_14px_rgba(74,46,4,0.55)]">
            <div data-gsap="mekar" class="flex items-center justify-center gap-2.5">
                <span aria-hidden="true" class="h-px w-9 bg-gradient-to-r from-transparent to-[#FFE27A]/90"></span>
                <p class="text-[9.5px] font-bold uppercase tracking-[0.38em] text-[#FFE27A]">
                    Love &amp; Blessing
                </p>
                <span aria-hidden="true" class="h-px w-9 bg-gradient-to-l from-transparent to-[#FFE27A]/90"></span>
            </div>
        </div>

        {{-- Kolase Foto Berlapis Emas (Double-Mat Angled Keepsake) --}}
        @if ($adaFotoPembuka)
            <div data-gsap="potret" class="relative mx-auto max-w-[300px] pt-2 pb-3">
                {{-- Lembaran Belakang Foil Emas Miring Berlawanan --}}
                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-x-2 top-3 bottom-3 -rotate-[4deg] rounded-[1.5rem] bg-gradient-to-br from-[#FFE899] via-[#E5B028] to-[#A8720F] border border-[#FFF6D6]/75 shadow-[0_18px_36px_-14px_rgba(62,38,3,0.65)]">
                    <span class="absolute inset-2 rounded-[1.1rem] border border-dashed border-[#FFFDF5]/55"></span>
                </div>

                {{-- Bingkai Depan Buttercream Miring Halus --}}
                <div
                    class="relative z-10 rotate-[2deg] rounded-[1.5rem] bg-gradient-to-b from-[#FFFFFF] via-[#FFFDF2] to-[#FCEEC2] p-2.5 pb-4 border border-[#FFE27A]/90 shadow-[0_26px_48px_-14px_rgba(58,36,3,0.78)] kartu-3d">
                    <div class="relative overflow-hidden rounded-[1.05rem] aspect-[4/3] bg-[#5E3C05]">
                        <img
                            src="{{ $urlFotoPembuka }}"
                            alt="Potret Pembuka {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                            loading="lazy"
                            decoding="async"
                            class="w-full h-full object-cover object-[50%_30%]"
                        >
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                            style="background: linear-gradient(180deg, rgba(94,60,5,0.04) 0%, rgba(94,60,5,0.22) 100%);"></div>
                        <span aria-hidden="true" class="pointer-events-none absolute inset-1.5 rounded-[0.8rem] border border-[#FFFDF5]/55"></span>
                    </div>

                    <p class="mt-2.5 golden-serif italic text-[11px] font-semibold tracking-[0.06em] text-[#875705]">
                        {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                    </p>
                </div>

                {{-- Aksen Mawar & Kupu-Kupu Emas di Sudut Kanan Atas --}}
                <img src="{{ $asetGolden['bungaAksen'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-4 -right-5 z-20 w-20 drop-shadow-[0_10px_18px_rgba(58,36,3,0.58)] animasi-melayang">

                {{-- Stempel Monogram Emas Bulat di Sudut Kiri Bawah --}}
                <div aria-hidden="true"
                    class="pointer-events-none absolute -bottom-1 -left-3 z-20 flex h-13 w-13 items-center justify-center rounded-full bg-gradient-to-br from-[#B87B0E] via-[#8C5B08] to-[#5E3C05] border-2 border-[#FFE899] shadow-[0_10px_20px_rgba(58,36,3,0.68)]">
                    <span class="absolute inset-[3px] rounded-full border border-dashed border-[#FFE899]/65"></span>
                    <span class="golden-serif text-[11px] font-bold tracking-[0.06em] text-[#FFFDF5]">
                        {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#FFE27A] text-sm font-normal mx-[1px]">&amp;</span>{{ $undangan->inisialWanita() }}
                    </span>
                </div>
            </div>
        @endif

        {{-- Plakat Ayat Kaca Beludru Emas dengan Siku Ornamen & Tanda Kutip Emas --}}
        <div data-gsap="naik"
            class="relative mx-auto max-w-[356px] rounded-[1.85rem] border border-[#FFE27A]/58 bg-[#573603]/46 backdrop-blur-md px-6 sm:px-7 py-7 shadow-[0_24px_48px_-18px_rgba(54,33,2,0.65)] overflow-hidden">
            {{-- Siku Emas Halus di Keempat Sudut --}}
            <span aria-hidden="true" class="pointer-events-none absolute top-3 left-3 h-4 w-4 border-t-[1.5px] border-l-[1.5px] border-[#FFE27A]/80 rounded-tl-md"></span>
            <span aria-hidden="true" class="pointer-events-none absolute top-3 right-3 h-4 w-4 border-t-[1.5px] border-r-[1.5px] border-[#FFE27A]/80 rounded-tr-md"></span>
            <span aria-hidden="true" class="pointer-events-none absolute bottom-3 left-3 h-4 w-4 border-b-[1.5px] border-l-[1.5px] border-[#FFE27A]/80 rounded-bl-md"></span>
            <span aria-hidden="true" class="pointer-events-none absolute bottom-3 right-3 h-4 w-4 border-b-[1.5px] border-r-[1.5px] border-[#FFE27A]/80 rounded-br-md"></span>
            <span aria-hidden="true"
                class="pointer-events-none absolute inset-x-10 top-0 h-px bg-gradient-to-r from-transparent via-[#FFE899]/90 to-transparent"></span>

            <div class="relative z-10 space-y-4">
                <div aria-hidden="true" class="flex items-center justify-center gap-3">
                    <span class="h-px w-10 bg-gradient-to-r from-transparent to-[#FFE27A]/70"></span>
                    <span class="golden-serif text-[2.5rem] leading-[0.65] text-[#FFE27A]/90 select-none pt-3">&ldquo;</span>
                    <span class="h-px w-10 bg-gradient-to-l from-transparent to-[#FFE27A]/70"></span>
                </div>

                <blockquote class="golden-serif italic text-[13.5px] sm:text-[14.5px] leading-[1.9] text-[#FFFDF5]/95">
                    {{ $isiKutipan }}
                </blockquote>

                @if ($sumberKutipan !== '')
                    <div class="pt-1">
                        <span
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-[#FFFDF5]/12 border border-[#FFE27A]/65 px-4 py-1 text-[9.5px] font-bold uppercase tracking-[0.26em] text-[#FFE899]">
                            <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#FFE27A]"></span>
                            <span>{{ $sumberKutipan }}</span>
                            <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#FFE27A]"></span>
                        </span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Lengkung Transisi Halus (Tanpa Garis Lurus) Membuka Seksi Mempelai (#FFF9E4) --}}
    <div aria-hidden="true" class="relative z-10 w-full leading-none -mb-px">
        <svg viewBox="0 0 460 40" preserveAspectRatio="none" class="block w-full h-8 sm:h-10">
            <path d="M 0,42 L 0,34 Q 230,-6 460,34 L 460,42 Z" fill="#FFF9E4" />
        </svg>
    </div>
</section>
@endif

@php
    $pakaiVideoHeroLavender =
        (!empty($asetLavender['videoHeroWebm']) || !empty($asetLavender['videoHero'])) && empty($urlFotoLatarCustom);
@endphp

<section data-diorama-3d="eksklusif" data-cinema-duration="3800" data-autoscroll-delay="6200"
    class="lavender-hero-layar-penuh relative w-full overflow-hidden diorama-panggung-3d bg-[#FAF5FC]">
    <div class="relative w-full h-full diorama-kamera-3d"
        @if ($pakaiVideoHeroLavender) :class="!videoHeroGagal ? 'lavender-kamera-video-aktif' : ''" @endif>
        {{-- Fallback Statis Apabila Video Hero Tidak Tersedia --}}
        <div class="absolute inset-0 w-full h-full flex flex-col px-3.5 py-3.5 sm:px-4 sm:py-4 bg-gradient-to-b from-[#FDFBFE] via-[#FAF5FC] to-[#EFE4F4] {{ $pakaiVideoHeroLavender ? 'z-0' : 'z-10' }}"
            @if ($pakaiVideoHeroLavender) x-show="videoHeroGagal" x-cloak @endif>
            <div class="lavender-hero-kartu relative flex-1 flex flex-col justify-between w-full rounded-t-[10.5rem] rounded-b-[2rem] border border-[#D2B887]/82 overflow-hidden shadow-[0_24px_60px_-18px_rgba(59,32,70,0.18)] bg-[#FFFFFF]"
                :class="undanganTerbuka ? 'lavender-hero-terbuka' : ''">
                <div class="absolute inset-0 pointer-events-none">
                    <img src="{{ $urlFotoLatar }}" alt="Lavender Floral"
                        @if ($pakaiVideoHeroLavender) loading="lazy" decoding="async" @endif
                        class="w-full h-full object-cover object-center"
                        :class="undanganTerbuka ? 'diorama-latar-eksklusif' : ''">
                    <div aria-hidden="true" class="absolute inset-0"
                        style="background: radial-gradient(ellipse 80% 56% at 50% 42%, rgba(255,253,255,0.92) 0%, rgba(250,245,252,0.72) 48%, rgba(250,245,252,0.20) 78%, transparent 100%);">
                    </div>
                </div>

                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-3 rounded-t-[9.75rem] rounded-b-[1.45rem] border border-[#D2B887]/72 z-10">
                </div>

                <img src="{{ $asetLavender['sudut'] }}" alt="" aria-hidden="true"
                    @if ($pakaiVideoHeroLavender) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -top-1 -left-1 w-22 sm:w-26 opacity-92 z-20 animasi-ayun-3d">
                <img src="{{ $asetLavender['sudut'] }}" alt="" aria-hidden="true"
                    @if ($pakaiVideoHeroLavender) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -top-1 -right-1 w-22 sm:w-26 opacity-92 z-20 -scale-x-100 animasi-ayun-3d-balik">
                <img src="{{ $asetLavender['bungaPenutup'] }}" alt="" aria-hidden="true"
                    @if ($pakaiVideoHeroLavender) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -bottom-1 inset-x-0 w-full opacity-92 z-20">

                @include('komponen-undangan.lapisan-motion', [
                    'efekMotion' => 'kelopak',
                    'konteks' => 'utama',
                ])

                <div
                    class="relative z-20 flex-1 flex flex-col justify-between px-7 pt-18 sm:pt-22 pb-10 text-center">
                    <div class="lavender-hero-stagger-1 space-y-1.5">
                        <img src="{{ $asetLavender['mahkota'] }}" alt="" aria-hidden="true"
                            @if ($pakaiVideoHeroLavender) loading="lazy" decoding="async" @endif
                            class="w-36 sm:w-40 mx-auto drop-shadow-xs">
                        <p class="text-[10.5px] font-bold uppercase tracking-[0.36em] text-[#7E438E]">
                            The Wedding Of
                        </p>
                    </div>

                    <div class="lavender-hero-stagger-2 my-auto py-5 space-y-4">
                        <h2
                            class="lavender-serif text-[2.85rem] sm:text-[3.25rem] font-bold leading-[1.05] tracking-tight text-[#3B2046] drop-shadow-[0_2px_16px_rgba(255,255,255,0.96)]">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="my-1.5 flex items-center justify-center gap-3">
                                <span aria-hidden="true"
                                    class="h-px w-10 bg-gradient-to-r from-transparent to-[#C4A56D]/90"></span>
                                <span
                                    class="font-kaligrafi text-4xl sm:text-[2.75rem] font-normal text-[#8A4E99] leading-none">&amp;</span>
                                <span aria-hidden="true"
                                    class="h-px w-10 bg-gradient-to-l from-transparent to-[#C4A56D]/90"></span>
                            </span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h2>

                        <div
                            class="inline-flex items-center gap-1.5 rounded-full bg-white/95 backdrop-blur-xs border border-[#D2B887]/85 px-3 py-1 shadow-xs max-w-full">
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#8A4E99] shrink-0"></span>
                            <p class="text-[9px] sm:text-[10px] font-semibold uppercase tracking-[0.12em] text-[#3B2046] whitespace-nowrap">
                                {{ $tanggalLengkap }}</p>
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#8A4E99] shrink-0"></span>
                        </div>
                    </div>

                    <div class="lavender-hero-stagger-3">
                        <p class="text-[10.5px] font-semibold tracking-[0.14em] text-[#7E438E]">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if ($pakaiVideoHeroLavender)
            <video x-ref="heroVideo" x-show="!videoHeroGagal" data-start-at="0" data-motion-lead="850"
                data-playback-rate="1" data-reveal-at="7.2" data-settled-at="9.2" data-respect-save-data="1"
                data-lazy-video="1" muted playsinline webkit-playsinline disablepictureinpicture disableremoteplayback
                preload="metadata" x-on:timeupdate="pantauVideoHero($event)" x-on:ended="selesaiVideoHero()"
                x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;"
                style="transform: scale(1.01);"
                class="absolute inset-0 z-10 w-full h-full object-cover object-center bg-[#FAF5FC] pointer-events-none select-none">
                @if (!empty($asetLavender['videoHero']))
                    <source src="{{ $asetLavender['videoHero'] }}" type="video/mp4">
                @endif
                @if (!empty($asetLavender['videoHeroWebm']))
                    <source src="{{ $asetLavender['videoHeroWebm'] }}" type="video/webm"
                        x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;">
                @endif
            </video>

            {{-- Teks Hero Bersih di Langit Krem Bercahaya Di Atas Air Mancur Taman Wisteria --}}
            <div x-show="!videoHeroGagal"
                class="absolute inset-x-[13%] top-[19%] bottom-[37%] z-20 flex flex-col items-center justify-center text-center px-2 lavender-video-teks adat-hero-teks"
                style="--adat-pendar: rgba(255, 253, 255, 0.88); --adat-kilau: rgba(210, 184, 135, 0.45);"
                :class="(undanganTerbuka && teksHeroTampil) ? 'adat-hero-teks-aktif' : 'adat-hero-teks-diam'">
                <div aria-hidden="true"
                    class="pointer-events-none absolute -inset-2 rounded-[3rem] adat-hero-pendar">
                </div>

                <div class="relative z-10 w-full space-y-2 drop-shadow-[0_2px_14px_rgba(255,253,255,0.96)]">
                    <div class="space-y-1 adat-hero-eyebrow">
                        <img src="{{ $asetLavender['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" class="w-32 sm:w-36 mx-auto opacity-95">
                        <p class="text-[10px] sm:text-[10.5px] font-bold uppercase tracking-[0.36em] text-[#7E438E]">
                            The Wedding Of
                        </p>
                    </div>

                    <h2 class="relative lavender-serif font-bold leading-[1.06] tracking-tight text-[#3B2046]"
                        style="font-size: clamp(2.25rem, 9.2vw, 2.95rem);">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -inset-x-6 -inset-y-3 z-10 overflow-hidden adat-hero-kilau-wadah">
                            <span class="block h-full w-1/2 adat-hero-kilau-sapu"></span>
                        </span>
                        <span class="block truncate adat-hero-nama-pria">{{ $undangan->nama_panggilan_pria }}</span>
                        <span class="my-1 flex items-center justify-center gap-3.5">
                            <span aria-hidden="true"
                                class="h-px w-9 bg-gradient-to-r from-transparent to-[#C4A56D] adat-hero-garis-kiri"></span>
                            <span
                                class="font-kaligrafi font-normal text-[2.25rem] sm:text-[2.65rem] text-[#8A4E99] leading-none adat-hero-amp">&amp;</span>
                            <span aria-hidden="true"
                                class="h-px w-9 bg-gradient-to-l from-transparent to-[#C4A56D] adat-hero-garis-kanan"></span>
                        </span>
                        <span class="block truncate adat-hero-nama-wanita">{{ $undangan->nama_panggilan_wanita }}</span>
                    </h2>

                    <div class="pt-0.5 space-y-1.5 adat-hero-info">
                        <div
                            class="inline-flex items-center gap-1.5 rounded-full bg-white/95 backdrop-blur-xs border border-[#D2B887]/85 px-3 py-1 shadow-xs max-w-full">
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#8A4E99] shrink-0"></span>
                            <p
                                class="text-[9px] sm:text-[10px] font-semibold uppercase tracking-[0.12em] text-[#3B2046] whitespace-nowrap">
                                {{ $tanggalLengkap }}
                            </p>
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#8A4E99] shrink-0"></span>
                        </div>

                        <p class="text-[10px] sm:text-[11px] font-semibold tracking-[0.12em] text-[#7E438E]">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>

                    <div aria-hidden="true" class="pt-1 flex justify-center adat-hero-gulir">
                        <div
                            class="w-4 h-7 rounded-full border-[1.5px] border-[#7E438E]/65 flex justify-center pt-1.5">
                            <span class="w-1 h-1.5 rounded-full bg-[#8A4E99] animasi-gulir-roda"></span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($pakaiVideoHeroLavender)
            <button type="button" x-show="undanganTerbuka && videoHeroSelesai" x-cloak
                x-transition.opacity.duration.400ms @click="putarUlangVideoHero()" title="Putar ulang animasi pembuka"
                aria-label="Putar ulang animasi pembuka"
                class="absolute bottom-7 left-4 z-50 inline-flex h-8 w-8 items-center justify-center rounded-full bg-white/92 backdrop-blur-md border border-[#D2B887]/85 text-[#3B2046] shadow-md hover:bg-[#FAF5FC] active:scale-95 transition cursor-pointer">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                    <path d="M3 3v5h5" />
                </svg>
            </button>
        @endif

        {{-- Transisi Kabut Putih Lilac Mulus dari Video Hero ke Ayat Pembuka --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-36 z-40"
            style="background: linear-gradient(180deg, transparent 0%, rgba(250,245,252,0.34) 34%, rgba(250,245,252,0.84) 72%, rgba(250,245,252,0.97) 90%, #FAF5FC 100%);"></div>
    </div>
</section>

{{-- Ayat Pembuka: Panggung Ivory-Lilac Cerah + Kolase Foto & Plakat Ayat Putih Mutiara --}}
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
<section data-layout-pembuka="lavender"
    class="relative -mt-px bg-gradient-to-b from-[#FAF5FC] via-[#F5ECF9] to-[#EDE1F3] shadow-[0_-2px_0_0_#FAF5FC] text-[#3B2046] pt-10 pb-0 overflow-hidden">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 overflow-hidden"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 22%, rgba(0,0,0,0.85) 82%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 22%, rgba(0,0,0,0.85) 82%, transparent 100%);">
        <img src="{{ $asetLavender['latar'] }}" alt="" loading="lazy" decoding="async"
            class="w-full h-full object-cover object-center opacity-[0.12]">
    </div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 opacity-70 lavender-pola-marmer"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 20%, rgba(0,0,0,0.95) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 20%, rgba(0,0,0,0.95) 84%, transparent 100%);"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
        style="background: radial-gradient(ellipse 80% 50% at 50% 38%, rgba(255,253,255,0.74) 0%, rgba(232,208,242,0.36) 48%, transparent 74%);">
    </div>

    <img src="{{ $asetLavender['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-2 -left-1 w-24 opacity-78 z-10">
    <img src="{{ $asetLavender['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-2 -right-1 w-24 -scale-x-100 opacity-78 z-10">

    <div class="relative z-10 max-w-md mx-auto px-5 pb-14 text-center space-y-8">
        {{-- Tajuk Atas --}}
        <div class="space-y-1.5">
            <img src="{{ $asetLavender['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                data-gsap="turun" class="w-40 mx-auto opacity-95 drop-shadow-[0_2px_8px_rgba(59,32,70,0.14)]">
            <div data-gsap="mekar" class="flex items-center justify-center gap-2.5">
                <span aria-hidden="true" class="h-px w-9 bg-gradient-to-r from-transparent to-[#C4A56D]/88"></span>
                <p class="text-[9.5px] font-bold uppercase tracking-[0.38em] text-[#7E438E]">
                    Love &amp; Blessing
                </p>
                <span aria-hidden="true" class="h-px w-9 bg-gradient-to-l from-transparent to-[#C4A56D]/88"></span>
            </div>
        </div>

        {{-- Potret Kapsul Potret 3:4 Mutiara-Emas Dibuai Rangkaian Anggrek & Mawar Wisteria --}}
        @if ($adaFotoPembuka)
            <div data-gsap="potret" class="relative mx-auto max-w-[266px] sm:max-w-[284px] pt-2 pb-5">
                {{-- Halo Cahaya Lilac & Mutiara Lembut --}}
                <div aria-hidden="true"
                    class="pointer-events-none absolute -inset-6 rounded-full"
                    style="background: radial-gradient(ellipse 68% 66% at 50% 50%, rgba(255,253,255,0.88) 0%, rgba(226,196,238,0.42) 48%, transparent 74%);">
                </div>

                {{-- Cincin Garis Emas Miring Halus untuk Kedalaman Editorial --}}
                <div aria-hidden="true"
                    class="pointer-events-none absolute -inset-2 rounded-full border border-[#C9AE7E]/65 rotate-[3.5deg]">
                </div>
                <div aria-hidden="true"
                    class="pointer-events-none absolute -inset-2 rounded-full border border-[#B889C6]/45 -rotate-[3.5deg]">
                </div>

                {{-- Bingkai Kapsul Potret Mutiara --}}
                <div
                    class="relative z-10 rounded-full bg-gradient-to-b from-white via-[#FDF9FF] to-[#F5EAF9] p-2.5 border-[1.5px] border-[#D2B887]/92 shadow-[0_26px_54px_-18px_rgba(74,34,90,0.24)] kartu-3d">
                    <div class="relative overflow-hidden rounded-full aspect-[3/4] bg-[#EDE3F2]">
                        <img
                            src="{{ $urlFotoPembuka }}"
                            alt="Potret Pembuka {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                            loading="lazy"
                            decoding="async"
                            class="w-full h-full object-cover object-[50%_20%]"
                        >
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                            style="background: linear-gradient(180deg, rgba(59,32,70,0.02) 0%, rgba(59,32,70,0) 68%, rgba(59,32,70,0.14) 100%);"></div>
                        <span aria-hidden="true"
                            class="pointer-events-none absolute inset-2 rounded-full border border-white/70"></span>
                    </div>
                </div>

                {{-- Ranting Wisteria & Bunga Menggantung di Bahu Kanan Atas --}}
                <img src="{{ $asetLavender['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -top-2 -right-4 z-20 w-22 -scale-x-100 opacity-95 drop-shadow-[0_6px_14px_rgba(59,32,70,0.16)] animasi-melayang">

                {{-- Rangkaian Anggrek & Mawar Wisteria Memeluk Lengkung Bawah Kapsul --}}
                <img src="{{ $asetLavender['garland'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute -bottom-3 left-1/2 -translate-x-1/2 z-20 w-[118%] max-w-none drop-shadow-[0_10px_18px_rgba(59,32,70,0.18)]">
            </div>
        @endif

        {{-- Tipografi Ayat Terbuka Bergaya Editorial Prancis (Cerah, Ringan, Tanpa Kotak Kaku) --}}
        <div data-gsap="naik" class="relative mx-auto max-w-[336px] px-2 pt-1 space-y-4">
            <div aria-hidden="true" class="pointer-events-none absolute -inset-x-6 -inset-y-4 -z-10"
                style="background: radial-gradient(ellipse 80% 72% at 50% 50%, rgba(255,253,255,0.72) 0%, rgba(250,245,252,0.32) 55%, transparent 80%);">
            </div>

            <div class="flex items-center justify-center gap-3">
                <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#C4A56D]/85"></span>
                <span class="lavender-serif text-[12px] font-bold tracking-[0.22em] text-[#7E438E]">
                    {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#B58C52] text-base font-normal mx-1">&amp;</span>{{ $undangan->inisialWanita() }}
                </span>
                <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#C4A56D]/85"></span>
            </div>

            <blockquote class="lavender-serif italic text-[14px] sm:text-[15px] leading-[1.95] text-[#3B2046]">
                &ldquo;{{ $isiKutipan }}&rdquo;
            </blockquote>

            @if ($sumberKutipan !== '')
                <div class="pt-1">
                    <span
                        class="inline-flex items-center justify-center gap-2 rounded-full bg-white/92 backdrop-blur-xs border border-[#D2B887]/85 px-4.5 py-1.5 text-[9.5px] font-bold uppercase tracking-[0.26em] text-[#7E438E] shadow-[0_8px_20px_-8px_rgba(59,32,70,0.16)]">
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#C4A56D]"></span>
                        <span>{{ $sumberKutipan }}</span>
                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#C4A56D]"></span>
                    </span>
                </div>
            @endif
        </div>
    </div>

    {{-- Lengkung Transisi Halus Membuka Seksi Mempelai (#FDFBFE) --}}
    <div aria-hidden="true" class="relative z-10 w-full leading-none -mb-px">
        <svg viewBox="0 0 460 40" preserveAspectRatio="none" class="block w-full h-8 sm:h-10">
            <path d="M 0,42 L 0,34 Q 230,-6 460,34 L 460,42 Z" fill="#FDFBFE" />
        </svg>
    </div>
</section>
@endif

@php
    $pakaiVideoHeroPalembang =
        (!empty($asetPalembang['videoHeroWebm']) || !empty($asetPalembang['videoHero'])) && empty($urlFotoLatarCustom);
@endphp

<section data-diorama-3d="eksklusif" data-cinema-duration="3800" data-autoscroll-delay="6200"
    class="palembang-hero-layar-penuh relative w-full overflow-hidden diorama-panggung-3d bg-[#4B0B16]">
    <div class="relative w-full h-full diorama-kamera-3d"
        @if ($pakaiVideoHeroPalembang) :class="!videoHeroGagal ? 'palembang-kamera-video-aktif' : ''" @endif>
        {{-- Fallback Statis Apabila Video Hero Tidak Tersedia --}}
        <div class="absolute inset-0 w-full h-full flex flex-col px-3.5 py-3.5 sm:px-4 sm:py-4 bg-gradient-to-b from-[#4A0B15] via-[#661220] to-[#32060D] {{ $pakaiVideoHeroPalembang ? 'z-0' : 'z-10' }}"
            @if ($pakaiVideoHeroPalembang) x-show="videoHeroGagal" x-cloak @endif>
            <div class="palembang-hero-kartu relative flex-1 flex flex-col justify-between w-full rounded-t-[10.5rem] rounded-b-[2rem] border border-[#E8C56E]/85 overflow-hidden shadow-[0_24px_60px_-18px_rgba(24,3,7,0.45)] bg-[#FAF4E8]"
                :class="undanganTerbuka ? 'palembang-hero-terbuka' : ''">
                <div class="absolute inset-0 pointer-events-none">
                    <img src="{{ $urlFotoLatar }}" alt="Palembang Ampera"
                        @if ($pakaiVideoHeroPalembang) loading="lazy" decoding="async" @endif
                        class="w-full h-full object-cover object-center"
                        :class="undanganTerbuka ? 'diorama-latar-eksklusif' : ''">
                    <div aria-hidden="true" class="absolute inset-0"
                        style="background: radial-gradient(ellipse 80% 56% at 50% 42%, rgba(255,253,248,0.92) 0%, rgba(250,244,232,0.72) 48%, rgba(250,244,232,0.20) 78%, transparent 100%);">
                    </div>
                </div>

                <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[22px] z-20 palembang-lis-tumpal"></div>

                @include('komponen-undangan.lapisan-motion', [
                    'efekMotion' => 'kelopak',
                    'konteks' => 'utama',
                ])

                <div
                    class="relative z-20 flex-1 flex flex-col justify-between px-7 pt-18 sm:pt-22 pb-10 text-center">
                    <div class="palembang-hero-stagger-1 space-y-1.5">
                        <img src="{{ $asetPalembang['mahkota'] }}" alt="" aria-hidden="true"
                            @if ($pakaiVideoHeroPalembang) loading="lazy" decoding="async" @endif
                            class="w-36 sm:w-40 mx-auto drop-shadow-xs">
                        <p class="text-[10.5px] font-bold uppercase tracking-[0.36em] text-[#8B1D2C]">
                            The Wedding Of
                        </p>
                    </div>

                    <div class="palembang-hero-stagger-2 my-auto py-5 space-y-4">
                        <h2
                            class="palembang-serif text-[2.85rem] sm:text-[3.25rem] font-bold leading-[1.05] tracking-tight text-[#4A121C] drop-shadow-[0_2px_16px_rgba(255,253,248,0.96)]">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="my-1.5 flex items-center justify-center gap-3">
                                <span aria-hidden="true"
                                    class="h-px w-10 bg-gradient-to-r from-transparent to-[#C89B3C]/90"></span>
                                <span
                                    class="font-kaligrafi text-4xl sm:text-[2.75rem] font-normal text-[#8B1D2C] leading-none">&amp;</span>
                                <span aria-hidden="true"
                                    class="h-px w-10 bg-gradient-to-l from-transparent to-[#C89B3C]/90"></span>
                            </span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h2>

                        <div
                            class="inline-flex items-center gap-1.5 rounded-full bg-[#4A0B15] border border-[#E8C56E]/85 px-3.5 py-1 shadow-xs max-w-full">
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#F4DC94] shrink-0"></span>
                            <p class="text-[9px] sm:text-[10px] font-semibold uppercase tracking-[0.14em] text-[#FFF8E8] whitespace-nowrap">
                                {{ $tanggalLengkap }}</p>
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#F4DC94] shrink-0"></span>
                        </div>
                    </div>

                    <div class="palembang-hero-stagger-3">
                        <p class="text-[10.5px] font-semibold tracking-[0.14em] text-[#8B1D2C]">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if ($pakaiVideoHeroPalembang)
            <video x-ref="heroVideo" x-show="!videoHeroGagal" data-start-at="0" data-motion-lead="850"
                data-playback-rate="1" data-reveal-at="15.2" data-settled-at="17.2" data-respect-save-data="1"
                data-lazy-video="1" muted playsinline webkit-playsinline disablepictureinpicture disableremoteplayback
                preload="metadata" x-on:timeupdate="pantauVideoHero($event)" x-on:ended="selesaiVideoHero()"
                x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;"
                style="transform: scale(1.01);"
                class="absolute inset-0 z-10 w-full h-full object-cover object-center bg-[#FAF4E8] pointer-events-none select-none">
                @if (!empty($asetPalembang['videoHero']))
                    <source src="{{ $asetPalembang['videoHero'] }}" type="video/mp4">
                @endif
                @if (!empty($asetPalembang['videoHeroWebm']))
                    <source src="{{ $asetPalembang['videoHeroWebm'] }}" type="video/webm"
                        x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;">
                @endif
            </video>

            {{-- Teks Hero Bersih di Dalam Bingkai Kartus Emas Di Atas Rumah Limas & Jembatan Ampera --}}
            <div x-show="!videoHeroGagal"
                class="absolute inset-x-[15%] top-[15%] bottom-[38%] z-20 flex flex-col items-center justify-center text-center px-2 palembang-video-teks adat-hero-teks"
                style="--adat-pendar: rgba(255, 253, 248, 0.88); --adat-kilau: rgba(200, 155, 60, 0.48);"
                :class="(undanganTerbuka && teksHeroTampil) ? 'adat-hero-teks-aktif' : 'adat-hero-teks-diam'">
                <div aria-hidden="true"
                    class="pointer-events-none absolute -inset-2 rounded-[3rem] adat-hero-pendar">
                </div>

                <div class="relative z-10 w-full space-y-2 drop-shadow-[0_2px_14px_rgba(255,253,248,0.96)]">
                    <div class="space-y-1 adat-hero-eyebrow">
                        <img src="{{ $asetPalembang['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" class="w-32 sm:w-36 mx-auto opacity-95">
                        <p class="text-[10px] sm:text-[10.5px] font-bold uppercase tracking-[0.36em] text-[#8B1D2C]">
                            The Wedding Of
                        </p>
                    </div>

                    <h2 class="relative palembang-serif font-bold leading-[1.06] tracking-tight text-[#4A121C]"
                        style="font-size: clamp(2.2rem, 9vw, 2.9rem);">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -inset-x-6 -inset-y-3 z-10 overflow-hidden adat-hero-kilau-wadah">
                            <span class="block h-full w-1/2 adat-hero-kilau-sapu"></span>
                        </span>
                        <span class="block truncate adat-hero-nama-pria">{{ $undangan->nama_panggilan_pria }}</span>
                        <span class="my-1 flex items-center justify-center gap-3.5">
                            <span aria-hidden="true"
                                class="h-px w-9 bg-gradient-to-r from-transparent to-[#C89B3C] adat-hero-garis-kiri"></span>
                            <span
                                class="font-kaligrafi font-normal text-[2.2rem] sm:text-[2.6rem] text-[#8B1D2C] leading-none adat-hero-amp">&amp;</span>
                            <span aria-hidden="true"
                                class="h-px w-9 bg-gradient-to-l from-transparent to-[#C89B3C] adat-hero-garis-kanan"></span>
                        </span>
                        <span class="block truncate adat-hero-nama-wanita">{{ $undangan->nama_panggilan_wanita }}</span>
                    </h2>

                    <div class="pt-0.5 space-y-1.5 adat-hero-info">
                        <div
                            class="inline-flex items-center gap-1.5 rounded-full bg-[#4A0B15] border border-[#E8C56E]/88 px-3.5 py-1 shadow-xs max-w-full">
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#F4DC94] shrink-0"></span>
                            <p
                                class="text-[9px] sm:text-[10px] font-semibold uppercase tracking-[0.14em] text-[#FFF8E8] whitespace-nowrap">
                                {{ $tanggalLengkap }}
                            </p>
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#F4DC94] shrink-0"></span>
                        </div>

                        <p class="text-[10px] sm:text-[11px] font-semibold tracking-[0.12em] text-[#8B1D2C]">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>

                    <div aria-hidden="true" class="pt-1 flex justify-center adat-hero-gulir">
                        <div
                            class="w-4 h-7 rounded-full border-[1.5px] border-[#8B1D2C]/65 flex justify-center pt-1.5">
                            <span class="w-1 h-1.5 rounded-full bg-[#C89B3C] animasi-gulir-roda"></span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($pakaiVideoHeroPalembang)
            <button type="button" x-show="undanganTerbuka && videoHeroSelesai" x-cloak
                x-transition.opacity.duration.400ms @click="putarUlangVideoHero()" title="Putar ulang animasi pembuka"
                aria-label="Putar ulang animasi pembuka"
                class="absolute bottom-7 left-4 z-50 inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#4A0B15]/92 backdrop-blur-md border border-[#E8C56E]/85 text-[#F8E3A0] shadow-md hover:bg-[#5E101D] active:scale-95 transition cursor-pointer">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                    <path d="M3 3v5h5" />
                </svg>
            </button>
        @endif

        {{-- Transisi Beludru Marun Palembang Mulus dari Bawah Video Hero ke Ayat Pembuka --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-32 z-40"
            style="background: linear-gradient(180deg, transparent 0%, rgba(74,11,21,0.34) 38%, rgba(74,11,21,0.86) 76%, #4A0B15 100%);"></div>
    </div>
</section>

{{-- Ayat Pembuka: Panggung Beludru Marun Songket Emas + Rumah Limas & Watikah Ayat --}}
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
<section data-layout-pembuka="palembang"
    class="relative -mt-px bg-gradient-to-b from-[#4A0B15] via-[#5E101D] to-[#3B0811] shadow-[0_-2px_0_0_#4A0B15] text-[#FFF8E8] pt-10 pb-0 overflow-hidden">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 opacity-80 palembang-songket-gelap"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 18%, rgba(0,0,0,0.92) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 18%, rgba(0,0,0,0.92) 84%, transparent 100%);"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
        style="background: radial-gradient(ellipse 80% 50% at 50% 38%, rgba(244,220,148,0.18) 0%, rgba(139,29,44,0.16) 48%, transparent 74%);">
    </div>

    {{-- Lis Rumbai Tumpal Songket Emas di Puncak Seksi --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[22px] z-10 palembang-lis-tumpal"></div>

    <div class="relative z-10 max-w-md mx-auto px-5 pt-3 pb-13 text-center space-y-7">
        <div class="space-y-1.5">
            <img src="{{ $asetPalembang['limas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                data-gsap="turun" class="w-32 mx-auto opacity-95 drop-shadow-[0_6px_14px_rgba(20,3,6,0.75)]">
            <div data-gsap="mekar" class="flex items-center justify-center gap-2.5">
                <span aria-hidden="true" class="h-px w-9 bg-gradient-to-r from-transparent to-[#F4DC94]/88"></span>
                <p class="text-[9.5px] font-bold uppercase tracking-[0.36em] text-[#F4DC94]">
                    Love &amp; Blessing
                </p>
                <span aria-hidden="true" class="h-px w-9 bg-gradient-to-l from-transparent to-[#F4DC94]/88"></span>
            </div>
        </div>

        @if ($adaFotoPembuka)
            <div data-gsap="potret" class="relative mx-auto max-w-[300px] pt-2 pb-3">
                {{-- Lembar Songket Emas Miring di Belakang Potret --}}
                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-x-2 top-3 bottom-3 -rotate-[4deg] rounded-[1.45rem] bg-gradient-to-br from-[#D6A43D] via-[#B58120] to-[#7D5312] border border-[#F8E3A0]/80 shadow-[0_18px_36px_-14px_rgba(16,2,4,0.65)]">
                    <span class="absolute inset-2 rounded-[1.05rem] border border-dashed border-[#FFF8E8]/65"></span>
                </div>

                <div
                    class="relative z-10 rotate-[2deg] rounded-[1.45rem] bg-[#FDF9F0] p-2.5 pb-4 border-[1.5px] border-[#E8C56E] shadow-[0_24px_44px_-16px_rgba(16,2,4,0.72)] kartu-3d">
                    <div class="relative overflow-hidden rounded-[1.0rem] aspect-[4/3] bg-[#3B0811]">
                        <img
                            src="{{ $urlFotoPembuka }}"
                            alt="Potret Pembuka {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                            loading="lazy"
                            decoding="async"
                            class="w-full h-full object-cover object-[50%_20%]"
                        >
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                            style="background: linear-gradient(180deg, rgba(42,5,11,0.02) 0%, rgba(42,5,11,0.22) 100%);"></div>
                        <span aria-hidden="true" class="pointer-events-none absolute inset-1.5 rounded-[0.75rem] border border-[#F4DC94]/65"></span>
                    </div>

                    <p class="mt-2.5 palembang-serif italic text-[11px] font-semibold tracking-[0.06em] text-[#4A121C]">
                        {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                    </p>
                </div>

                <div aria-hidden="true"
                    class="pointer-events-none absolute -bottom-1 -left-3 z-20 flex h-13 w-13 items-center justify-center rounded-full bg-gradient-to-br from-[#6B1221] to-[#3B0811] border-2 border-[#F4DC94] shadow-[0_8px_18px_rgba(16,2,4,0.65)]">
                    <span class="absolute inset-[3px] rounded-full border border-dashed border-[#E8C56E]/70"></span>
                    <span class="palembang-serif text-[11px] font-bold tracking-[0.06em] text-[#F8E3A0]">
                        {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#FFFBF0] text-sm font-normal mx-[1px]">&amp;</span>{{ $undangan->inisialWanita() }}
                    </span>
                </div>
            </div>
        @endif

        <div data-gsap="naik"
            class="relative mx-auto max-w-[356px] rounded-[1.65rem] border border-[#E8C56E]/75 bg-[#2A050B]/80 backdrop-blur-md px-6 sm:px-7 py-7 shadow-[0_22px_44px_-18px_rgba(16,2,4,0.75)] overflow-hidden">
            <span aria-hidden="true" class="pointer-events-none absolute top-3 left-3 h-4 w-4 border-t-[1.5px] border-l-[1.5px] border-[#F4DC94]/85 rounded-tl-md"></span>
            <span aria-hidden="true" class="pointer-events-none absolute top-3 right-3 h-4 w-4 border-t-[1.5px] border-r-[1.5px] border-[#F4DC94]/85 rounded-tr-md"></span>
            <span aria-hidden="true" class="pointer-events-none absolute bottom-3 left-3 h-4 w-4 border-b-[1.5px] border-l-[1.5px] border-[#F4DC94]/85 rounded-bl-md"></span>
            <span aria-hidden="true" class="pointer-events-none absolute bottom-3 right-3 h-4 w-4 border-b-[1.5px] border-r-[1.5px] border-[#F4DC94]/85 rounded-br-md"></span>
            <span aria-hidden="true"
                class="pointer-events-none absolute inset-x-10 top-0 h-px bg-gradient-to-r from-transparent via-[#F4DC94]/90 to-transparent"></span>

            <div class="relative z-10 space-y-4">
                <div aria-hidden="true" class="flex items-center justify-center gap-3">
                    <span class="h-px w-10 bg-gradient-to-r from-transparent to-[#E8C56E]/78"></span>
                    <span class="palembang-serif text-[2.5rem] leading-[0.65] text-[#F4DC94] select-none pt-3">&ldquo;</span>
                    <span class="h-px w-10 bg-gradient-to-l from-transparent to-[#E8C56E]/78"></span>
                </div>

                <blockquote class="palembang-serif italic text-[13.5px] sm:text-[14.5px] leading-[1.9] text-[#FFF8E8]">
                    {{ $isiKutipan }}
                </blockquote>

                @if ($sumberKutipan !== '')
                    <div class="pt-1">
                        <span
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-[#4A0B15] border border-[#E8C56E]/80 px-4 py-1 text-[9.5px] font-bold uppercase tracking-[0.26em] text-[#F8E3A0]">
                            <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F4DC94]"></span>
                            <span>{{ $sumberKutipan }}</span>
                            <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#F4DC94]"></span>
                        </span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Lis Tumpal Lengkung Emas Mengikuti Busur Transisi Membuka Mempelai (#FBF6EC) --}}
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
                    <path d="M -14,0.5 L 0,-15 L 14,0.5 Z" fill="#D6A43D" fill-opacity="0.92" />
                    <path d="M -8.5,0.5 L 0,-9.5 L 8.5,0.5 Z" fill="#3B0811" fill-opacity="0.88" />
                    <polygon points="0,-7.6 2.6,-4.6 0,-1.6 -2.6,-4.6" fill="#F7E3A4" />
                    <circle cx="0" cy="-16.5" r="1.25" fill="#F7E3A4" />
                </g>
            @endfor
            <path d="M 0,64 L 0,58 Q 230,6 460,58 L 460,64 Z" fill="#FBF6EC" />
            <path d="M 0,58 Q 230,6 460,58" fill="none" stroke="#E8C56E" stroke-width="2.6" />
            <path d="M 0,54.5 Q 230,2.5 460,54.5" fill="none" stroke="#F6E2A2" stroke-opacity="0.55" stroke-width="1" />
        </svg>
    </div>
</section>
@endif

@php
    $pakaiVideoHeroDayak =
        (!empty($asetDayak['videoHeroWebm']) || !empty($asetDayak['videoHero'])) && empty($urlFotoLatarCustom);
@endphp

<section data-diorama-3d="eksklusif" data-cinema-duration="3800" data-autoscroll-delay="6200"
    class="dayak-hero-layar-penuh relative w-full overflow-hidden diorama-panggung-3d bg-[#1D1713]">
    <div class="relative w-full h-full diorama-kamera-3d"
        @if ($pakaiVideoHeroDayak) :class="!videoHeroGagal ? 'dayak-kamera-video-aktif' : ''" @endif>
        {{-- Fallback Statis Apabila Video Hero Tidak Tersedia --}}
        <div class="absolute inset-0 w-full h-full flex flex-col px-3.5 py-3.5 sm:px-4 sm:py-4 bg-gradient-to-b from-[#1D1713] via-[#2A2018] to-[#14100D] {{ $pakaiVideoHeroDayak ? 'z-0' : 'z-10' }}"
            @if ($pakaiVideoHeroDayak) x-show="videoHeroGagal" x-cloak @endif>
            <div class="dayak-hero-kartu relative flex-1 flex flex-col justify-between w-full rounded-t-[10.5rem] rounded-b-[2rem] border border-[#DFB85E]/85 overflow-hidden shadow-[0_24px_60px_-18px_rgba(12,9,6,0.5)] bg-[#F7F1E5]"
                :class="undanganTerbuka ? 'dayak-hero-terbuka' : ''">
                <div class="absolute inset-0 pointer-events-none">
                    <img src="{{ $urlFotoLatar }}" alt="Dayak Borneo"
                        @if ($pakaiVideoHeroDayak) loading="lazy" decoding="async" @endif
                        class="w-full h-full object-cover object-center"
                        :class="undanganTerbuka ? 'diorama-latar-eksklusif' : ''">
                    <div aria-hidden="true" class="absolute inset-0"
                        style="background: radial-gradient(ellipse 80% 56% at 50% 42%, rgba(255,253,248,0.92) 0%, rgba(247,241,229,0.72) 48%, rgba(247,241,229,0.18) 78%, transparent 100%);">
                    </div>
                </div>

                <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[22px] z-20 dayak-lis-kalalawit"></div>

                @include('komponen-undangan.lapisan-motion', [
                    'efekMotion' => 'kelopak',
                    'konteks' => 'utama',
                ])

                <div class="relative z-20 flex-1 flex flex-col justify-between px-7 pt-18 sm:pt-22 pb-10 text-center">
                    <div class="dayak-hero-stagger-1 space-y-1.5">
                        <img src="{{ $asetDayak['mahkota'] }}" alt="" aria-hidden="true"
                            @if ($pakaiVideoHeroDayak) loading="lazy" decoding="async" @endif
                            class="w-36 sm:w-40 mx-auto drop-shadow-xs">
                        <p class="text-[10.5px] font-bold uppercase tracking-[0.36em] text-[#8F2324]">
                            The Wedding Of
                        </p>
                    </div>

                    <div class="dayak-hero-stagger-2 my-auto py-5 space-y-4">
                        <h2
                            class="dayak-serif text-[2.85rem] sm:text-[3.25rem] font-bold leading-[1.05] tracking-tight text-[#261C16] drop-shadow-[0_2px_16px_rgba(255,253,248,0.96)]">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="my-1.5 flex items-center justify-center gap-3">
                                <span aria-hidden="true"
                                    class="h-px w-10 bg-gradient-to-r from-transparent to-[#C69738]/90"></span>
                                <span
                                    class="font-kaligrafi text-4xl sm:text-[2.75rem] font-normal text-[#8F2324] leading-none">&amp;</span>
                                <span aria-hidden="true"
                                    class="h-px w-10 bg-gradient-to-l from-transparent to-[#C69738]/90"></span>
                            </span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h2>

                        <div
                            class="inline-flex items-center gap-1.5 rounded-full bg-[#231A14] border border-[#DFB85E]/85 px-3.5 py-1 shadow-xs max-w-full">
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#F3DC96] shrink-0"></span>
                            <p class="text-[9px] sm:text-[10px] font-semibold uppercase tracking-[0.14em] text-[#FBF5E8] whitespace-nowrap">
                                {{ $tanggalLengkap }}</p>
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#F3DC96] shrink-0"></span>
                        </div>
                    </div>

                    <div class="dayak-hero-stagger-3">
                        <p class="text-[10.5px] font-semibold tracking-[0.14em] text-[#8F2324]">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if ($pakaiVideoHeroDayak)
            <video x-ref="heroVideo" x-show="!videoHeroGagal" data-start-at="0" data-motion-lead="850"
                data-playback-rate="1" data-reveal-at="14.8" data-settled-at="16.8" data-respect-save-data="1"
                data-lazy-video="1" muted playsinline webkit-playsinline disablepictureinpicture disableremoteplayback
                preload="metadata" x-on:timeupdate="pantauVideoHero($event)" x-on:ended="selesaiVideoHero()"
                x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;"
                style="transform: scale(1.01);"
                class="absolute inset-0 z-10 w-full h-full object-cover object-center bg-[#F7F1E5] pointer-events-none select-none">
                @if (!empty($asetDayak['videoHero']))
                    <source src="{{ $asetDayak['videoHero'] }}" type="video/mp4">
                @endif
                @if (!empty($asetDayak['videoHeroWebm']))
                    <source src="{{ $asetDayak['videoHeroWebm'] }}" type="video/webm"
                        x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;">
                @endif
            </video>

            {{-- Teks Hero Bersih di Dalam Bingkai Kartus Emas Berundak Di Atas Rumah Betang & Talawang --}}
            <div x-show="!videoHeroGagal"
                class="absolute inset-x-[15%] top-[14%] bottom-[41%] z-20 flex flex-col items-center justify-center text-center px-2 dayak-video-teks adat-hero-teks"
                style="--adat-pendar: rgba(255, 253, 248, 0.88); --adat-kilau: rgba(198, 151, 56, 0.48);"
                :class="(undanganTerbuka && teksHeroTampil) ? 'adat-hero-teks-aktif' : 'adat-hero-teks-diam'">
                <div aria-hidden="true"
                    class="pointer-events-none absolute -inset-2 rounded-[3rem] adat-hero-pendar">
                </div>

                <div class="relative z-10 w-full space-y-2 drop-shadow-[0_2px_14px_rgba(255,253,248,0.96)]">
                    <div class="space-y-1 adat-hero-eyebrow">
                        <img src="{{ $asetDayak['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" class="w-32 sm:w-36 mx-auto opacity-95">
                        <p class="text-[10px] sm:text-[10.5px] font-bold uppercase tracking-[0.36em] text-[#8F2324]">
                            The Wedding Of
                        </p>
                    </div>

                    <h2 class="relative dayak-serif font-bold leading-[1.06] tracking-tight text-[#261C16]"
                        style="font-size: clamp(2.15rem, 8.8vw, 2.85rem);">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -inset-x-6 -inset-y-3 z-10 overflow-hidden adat-hero-kilau-wadah">
                            <span class="block h-full w-1/2 adat-hero-kilau-sapu"></span>
                        </span>
                        <span class="block truncate adat-hero-nama-pria">{{ $undangan->nama_panggilan_pria }}</span>
                        <span class="my-1 flex items-center justify-center gap-3.5">
                            <span aria-hidden="true"
                                class="h-px w-9 bg-gradient-to-r from-transparent to-[#C69738] adat-hero-garis-kiri"></span>
                            <span
                                class="font-kaligrafi font-normal text-[2.2rem] sm:text-[2.6rem] text-[#8F2324] leading-none adat-hero-amp">&amp;</span>
                            <span aria-hidden="true"
                                class="h-px w-9 bg-gradient-to-l from-transparent to-[#C69738] adat-hero-garis-kanan"></span>
                        </span>
                        <span class="block truncate adat-hero-nama-wanita">{{ $undangan->nama_panggilan_wanita }}</span>
                    </h2>

                    <div class="pt-0.5 space-y-1.5 adat-hero-info">
                        <div
                            class="inline-flex items-center gap-1.5 rounded-full bg-[#231A14] border border-[#DFB85E]/88 px-3.5 py-1 shadow-xs max-w-full">
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#F3DC96] shrink-0"></span>
                            <p
                                class="text-[9px] sm:text-[10px] font-semibold uppercase tracking-[0.14em] text-[#FBF5E8] whitespace-nowrap">
                                {{ $tanggalLengkap }}
                            </p>
                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#F3DC96] shrink-0"></span>
                        </div>

                        <p class="text-[10px] sm:text-[11px] font-semibold tracking-[0.12em] text-[#8F2324]">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>

                    <div aria-hidden="true" class="pt-1 flex justify-center adat-hero-gulir">
                        <div
                            class="w-4 h-7 rounded-full border-[1.5px] border-[#8F2324]/65 flex justify-center pt-1.5">
                            <span class="w-1 h-1.5 rounded-full bg-[#C69738] animasi-gulir-roda"></span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($pakaiVideoHeroDayak)
            <button type="button" x-show="undanganTerbuka && videoHeroSelesai" x-cloak
                x-transition.opacity.duration.400ms @click="putarUlangVideoHero()" title="Putar ulang animasi pembuka"
                aria-label="Putar ulang animasi pembuka"
                class="absolute bottom-7 left-4 z-50 inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#1D1713]/92 backdrop-blur-md border border-[#DFB85E]/85 text-[#F5DE98] shadow-md hover:bg-[#2E241C] active:scale-95 transition cursor-pointer">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                    <path d="M3 3v5h5" />
                </svg>
            </button>
        @endif

        {{-- Transisi Kayu Ulin Gelap Mulus dari Bawah Video Hero ke Ayat Pembuka --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-32 z-40"
            style="background: linear-gradient(180deg, transparent 0%, rgba(29,23,19,0.38) 38%, rgba(29,23,19,0.88) 76%, #1D1713 100%);"></div>
    </div>
</section>

{{-- Ayat Pembuka: Panggung Kayu Ulin Ebony & Ukiran Emas + Rumah Betang & Kutipan --}}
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
<section data-layout-pembuka="dayak"
    class="relative -mt-px bg-gradient-to-b from-[#1D1713] via-[#271F18] to-[#16110E] shadow-[0_-2px_0_0_#1D1713] text-[#FBF5E8] pt-10 pb-0 overflow-hidden">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 opacity-80 dayak-manik-gelap"
        style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 18%, rgba(0,0,0,0.92) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 18%, rgba(0,0,0,0.92) 84%, transparent 100%);"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
        style="background: radial-gradient(ellipse 80% 50% at 50% 38%, rgba(223,184,94,0.16) 0%, rgba(32,74,56,0.22) 48%, transparent 74%);">
    </div>

    {{-- Lis Kalalawit & Talawang Emas di Puncak Seksi --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[22px] z-10 dayak-lis-kalalawit"></div>

    <div class="relative z-10 max-w-md mx-auto px-5 pt-3 pb-13 text-center space-y-6">
        <div class="space-y-1.5">
            <img src="{{ $asetDayak['betang'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                data-gsap="turun" class="w-40 mx-auto opacity-96 drop-shadow-[0_6px_16px_rgba(8,6,4,0.82)]">
            <div data-gsap="mekar" class="flex items-center justify-center gap-2.5">
                <span aria-hidden="true" class="h-px w-9 bg-gradient-to-r from-transparent to-[#F3DC96]/88"></span>
                <p class="text-[9.5px] font-bold uppercase tracking-[0.36em] text-[#F3DC96]">
                    Love &amp; Blessing
                </p>
                <span aria-hidden="true" class="h-px w-9 bg-gradient-to-l from-transparent to-[#F3DC96]/88"></span>
            </div>
        </div>

        {{-- Komposisi Editorial Menyatu: Potret Kubah Potret (3:4) + Kartu Kutipan Gading Borneo Bertumpuk --}}
        <div class="relative mx-auto max-w-[336px] pt-2">
            {{-- Pendar Hangat Emas & Hutan Borneo di Belakang Komposisi --}}
            <div aria-hidden="true"
                class="pointer-events-none absolute -inset-x-4 top-2 bottom-8 rounded-[3rem]"
                style="background: radial-gradient(ellipse 78% 58% at 50% 38%, rgba(223,184,94,0.22) 0%, rgba(158,42,43,0.12) 48%, transparent 78%);">
            </div>

            @if ($adaFotoPembuka)
                <div data-gsap="potret" class="relative mx-auto max-w-[292px] pt-3">
                    {{-- Mahkota Talawang Emas Bertengger di Puncak Kubah Potret --}}
                    <img src="{{ $asetDayak['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                        class="pointer-events-none absolute -top-2 left-1/2 -translate-x-1/2 z-30 w-36 drop-shadow-[0_4px_12px_rgba(6,4,2,0.88)]">

                    {{-- Garis Halo Emas Tipis di Luar Potret --}}
                    <div aria-hidden="true"
                        class="pointer-events-none absolute -inset-[6px] top-[6px] rounded-t-[8.75rem] rounded-b-[1.9rem] border border-[#DFB85E]/42">
                    </div>

                    {{-- Bingkai Potret 3:4 Kubah ramping Berlis Emas Halus --}}
                    <div
                        class="relative z-10 rounded-t-[8.4rem] rounded-b-[1.6rem] p-[3px] bg-gradient-to-b from-[#F3DC96] via-[#C69738] to-[#8F2324]/80 shadow-[0_28px_56px_-18px_rgba(6,4,2,0.9)]">
                        <div class="relative overflow-hidden rounded-t-[8.2rem] rounded-b-[1.4rem] aspect-[3/4] bg-[#140F0C]">
                            <img
                                src="{{ $urlFotoPembuka }}"
                                alt="Potret Pembuka {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                loading="lazy"
                                decoding="async"
                                class="w-full h-full object-cover object-[50%_16%]"
                            >
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                style="background: linear-gradient(180deg, rgba(20,15,12,0.16) 0%, rgba(20,15,12,0) 24%, rgba(20,15,12,0) 58%, rgba(20,15,12,0.72) 100%);"></div>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute inset-2 rounded-t-[7.7rem] rounded-b-[1.05rem] border border-[#F3DC96]/48"></span>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Kartu Kutipan Gading Borneo Terang yang Bertumpuk Halus Menyatukan Potret & Ayat --}}
            <div data-gsap="naik"
                class="relative z-20 {{ $adaFotoPembuka ? '-mt-9' : '' }} mx-auto rounded-[1.85rem] border-[1.5px] border-[#DFB85E]/95 bg-gradient-to-b from-[#FFFDF9] via-[#FAF4E8] to-[#F1E6D2] px-6 sm:px-7 {{ $adaFotoPembuka ? 'pt-9' : 'pt-7' }} pb-7 text-[#261C16] shadow-[0_26px_52px_-18px_rgba(6,4,2,0.88)] overflow-visible kartu-3d">
                {{-- Segel Monogram Crimson-Emas Jembatan Potret & Kutipan --}}
                <div aria-hidden="true"
                    class="pointer-events-none absolute -top-5 left-1/2 -translate-x-1/2 z-30 flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-br from-[#9E2A2B] via-[#661818] to-[#231A14] border-2 border-[#F3DC96] ring-4 ring-[#FFFDF9] shadow-[0_10px_20px_-4px_rgba(8,6,4,0.55)]">
                    <span class="dayak-serif text-[10.5px] font-bold tracking-[0.06em] text-[#F5DE98] leading-none">
                        {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#FFFBF0] text-sm font-normal mx-[1px]">&amp;</span>{{ $undangan->inisialWanita() }}
                    </span>
                </div>

                {{-- Motif Manik Gading Halus & Bingkai Sudut Berlian Crimson-Emas --}}
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 rounded-[1.85rem] overflow-hidden">
                    <div class="absolute inset-0 opacity-65 dayak-manik-terang"></div>
                    <div class="absolute inset-x-0 bottom-0 h-[14px] opacity-85 dayak-lis-kalalawit-bawah" style="background-size: 34px 14px;"></div>
                </div>

                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-2.5 rounded-[1.35rem] border border-[#C69738]/55">
                    <span class="absolute -top-[3px] -left-[3px] h-1.5 w-1.5 rotate-45 bg-[#8F2324]"></span>
                    <span class="absolute -top-[3px] -right-[3px] h-1.5 w-1.5 rotate-45 bg-[#8F2324]"></span>
                    <span class="absolute -bottom-[3px] -left-[3px] h-1.5 w-1.5 rotate-45 bg-[#8F2324]"></span>
                    <span class="absolute -bottom-[3px] -right-[3px] h-1.5 w-1.5 rotate-45 bg-[#8F2324]"></span>
                </div>

                <div class="relative z-10 space-y-3">
                    <p class="dayak-serif italic text-[11.5px] font-semibold tracking-[0.08em] text-[#8F2324]">
                        {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                    </p>

                    <div aria-hidden="true" class="flex items-center justify-center gap-3">
                        <span class="h-px w-9 bg-gradient-to-r from-transparent to-[#C69738]/85"></span>
                        <span class="dayak-serif text-[2rem] leading-[0.65] text-[#C69738] select-none pt-2">&ldquo;</span>
                        <span class="h-px w-9 bg-gradient-to-l from-transparent to-[#C69738]/85"></span>
                    </div>

                    <blockquote class="dayak-serif italic text-[13.5px] sm:text-[14.5px] leading-[1.85] text-[#261C16]">
                        {{ $isiKutipan }}
                    </blockquote>

                    @if ($sumberKutipan !== '')
                        <div class="pt-0.5">
                            <span
                                class="inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#2B211A] via-[#1D1713] to-[#2B211A] border border-[#DFB85E]/85 px-4 py-1 text-[9px] font-bold uppercase tracking-[0.26em] text-[#F5DE98] shadow-xs">
                                <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#9E2A2B]"></span>
                                <span>{{ $sumberKutipan }}</span>
                                <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#9E2A2B]"></span>
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Rangkaian Garland Bulu Enggang & Bunga Borneo Memeluk Dasar Kartu --}}
            <img src="{{ $asetDayak['garland'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                class="pointer-events-none relative z-30 -mt-3.5 w-52 mx-auto opacity-96 drop-shadow-[0_6px_14px_rgba(6,4,2,0.75)]">
        </div>
    </div>

    {{-- Lis Perisai Talawang Lengkung Emas Mengikuti Busur Transisi Membuka Mempelai (#FCF9F2) --}}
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
                    <path d="M -6.5,0.5 L -6.5,-4 L 0,-10 L 6.5,-4 L 6.5,0.5 Z" fill="#16110E" fill-opacity="0.92" />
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

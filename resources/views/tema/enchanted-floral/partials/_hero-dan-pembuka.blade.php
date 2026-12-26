@php
    $pakaiVideoHeroEnchanted =
        (!empty($asetEnchanted['videoHeroWebm']) || !empty($asetEnchanted['videoHero'])) && empty($urlFotoLatarCustom);
@endphp

<section data-diorama-3d="eksklusif" data-cinema-duration="3800" data-autoscroll-delay="6200"
    class="enchanted-hero-layar-penuh relative w-full overflow-hidden diorama-panggung-3d bg-[#F4F9F6]">
    <div class="relative w-full h-full diorama-kamera-3d"
        @if ($pakaiVideoHeroEnchanted) :class="!videoHeroGagal ? 'enchanted-kamera-video-aktif' : ''" @endif>
        {{-- Fallback Statis Apabila Video Hero Tidak Tersedia --}}
        <div class="absolute inset-0 w-full h-full flex flex-col px-3.5 py-3.5 sm:px-4 sm:py-4 bg-gradient-to-b from-[#F4F9F6] via-[#EBF3EE] to-[#E2EEE8] {{ $pakaiVideoHeroEnchanted ? 'z-0' : 'z-10' }}"
            @if ($pakaiVideoHeroEnchanted) x-show="videoHeroGagal"
                x-cloak @endif>
            <div class="enchanted-hero-kartu relative flex-1 flex flex-col justify-between w-full rounded-t-[10.5rem] rounded-b-[2rem] border border-[#C6B389]/60 overflow-hidden shadow-[0_24px_60px_-18px_rgba(72,106,89,0.24)] bg-[#F5FAF7]"
                :class="undanganTerbuka ? 'enchanted-hero-terbuka' : ''">
                <div class="absolute inset-0 pointer-events-none">
                    <img src="{{ $urlFotoLatar }}" alt="Enchanted Floral"
                        @if ($pakaiVideoHeroEnchanted) loading="lazy" decoding="async" @endif
                        class="w-full h-full object-cover object-center"
                        :class="undanganTerbuka ? 'diorama-latar-eksklusif' : ''">
                    <div aria-hidden="true" class="absolute inset-0"
                        style="background: radial-gradient(ellipse 80% 56% at 50% 46%, rgba(245,250,247,0.92) 0%, rgba(245,250,247,0.72) 48%, rgba(245,250,247,0.20) 78%, transparent 100%);">
                    </div>
                </div>

                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-3 rounded-t-[9.75rem] rounded-b-[1.45rem] border border-[#C6B389]/60 z-10">
                </div>

                <img src="{{ $asetEnchanted['kanopi'] }}" alt="" aria-hidden="true"
                    @if ($pakaiVideoHeroEnchanted) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -top-1 inset-x-0 w-full opacity-85 z-20">
                <img src="{{ $asetEnchanted['sudut'] }}" alt=""
                    @if ($pakaiVideoHeroEnchanted) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -top-2 -left-2 w-20 sm:w-24 opacity-85 z-20 animasi-ayun-3d">
                <img src="{{ $asetEnchanted['sudut'] }}" alt=""
                    @if ($pakaiVideoHeroEnchanted) loading="lazy" decoding="async" @endif
                    class="pointer-events-none absolute -top-2 -right-2 w-20 sm:w-24 opacity-85 z-20 -scale-x-100 animasi-ayun-3d-balik">

                @include('komponen-undangan.lapisan-motion', [
                    'efekMotion' => 'kunang-kelopak',
                    'konteks' => 'utama',
                ])

                <div
                    class="relative z-20 flex-1 flex flex-col justify-between px-7 pt-18 sm:pt-22 pb-8 text-center">
                    <div class="enchanted-hero-stagger-1 space-y-1.5">
                        <img src="{{ $asetEnchanted['mahkota'] }}" alt="" aria-hidden="true"
                            @if ($pakaiVideoHeroEnchanted) loading="lazy" decoding="async" @endif
                            class="w-28 sm:w-32 mx-auto drop-shadow-xs">
                        <p class="text-[10.5px] font-bold uppercase tracking-[0.36em] text-[#6E907F]">
                            The Wedding Of
                        </p>
                    </div>

                    <div class="enchanted-hero-stagger-2 my-auto py-5 space-y-4">
                        <h2
                            class="font-serif text-[3.1rem] sm:text-[3.5rem] font-bold leading-[1.02] tracking-tight text-[#3F6050] drop-shadow-[0_2px_16px_rgba(245,250,247,0.96)]">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="my-1.5 flex items-center justify-center gap-3">
                                <span aria-hidden="true"
                                    class="h-px w-10 bg-gradient-to-r from-transparent to-[#C6B389]/85"></span>
                                <span
                                    class="font-kaligrafi text-4xl sm:text-[2.75rem] font-normal text-[#C95A82] leading-none">&amp;</span>
                                <span aria-hidden="true"
                                    class="h-px w-10 bg-gradient-to-l from-transparent to-[#C6B389]/85"></span>
                            </span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h2>

                        <div
                            class="inline-flex items-center gap-2.5 rounded-full bg-white/90 backdrop-blur-xs border border-[#C6B389]/55 px-4 py-1.5 shadow-xs">
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#C95A82]"></span>
                            <p class="text-[10.5px] font-semibold uppercase tracking-[0.22em] text-[#608271]">
                                {{ $tanggalLengkap }}</p>
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#C95A82]"></span>
                        </div>
                    </div>

                    <div class="enchanted-hero-stagger-3">
                        <p class="text-[11px] font-semibold tracking-[0.18em] text-[#7398C4]">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if ($pakaiVideoHeroEnchanted)
            <video x-ref="heroVideo" x-show="!videoHeroGagal" data-start-at="0" data-motion-lead="850"
                data-playback-rate="1" data-reveal-at="9.8" data-settled-at="12.5" data-respect-save-data="1"
                data-lazy-video="1" muted playsinline webkit-playsinline disablepictureinpicture disableremoteplayback
                preload="metadata" x-on:timeupdate="pantauVideoHero($event)" x-on:ended="selesaiVideoHero()"
                x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;"
                style="transform: scale(1.01);"
                class="absolute inset-0 z-10 w-full h-full object-cover object-center bg-[#F4F9F6] pointer-events-none select-none">
                @if (!empty($asetEnchanted['videoHero']))
                    <source src="{{ $asetEnchanted['videoHero'] }}" type="video/mp4">
                @endif
                @if (!empty($asetEnchanted['videoHeroWebm']))
                    <source src="{{ $asetEnchanted['videoHeroWebm'] }}" type="video/webm"
                        x-on:error="videoHeroGagal = true; teksHeroTampil = true; videoHeroSedangIntro = false;">
                @endif
            </video>

            {{-- Teks Hero Bersih dengan Koreografi Masuk Bertahap Halus Seperti Tema Adat --}}
            <div x-show="!videoHeroGagal"
                class="absolute inset-x-[14%] top-[16.5%] bottom-[26%] z-20 flex flex-col items-center justify-center text-center px-3 enchanted-video-teks adat-hero-teks"
                style="--adat-pendar: rgba(248, 252, 250, 0.72); --adat-kilau: rgba(242, 166, 192, 0.38);"
                :class="(undanganTerbuka && teksHeroTampil) ? 'adat-hero-teks-aktif' : 'adat-hero-teks-diam'">
                <div aria-hidden="true"
                    class="pointer-events-none absolute -inset-2 rounded-[3rem] adat-hero-pendar">
                </div>

                <div class="relative z-10 w-full space-y-3 drop-shadow-[0_2px_14px_rgba(248,252,250,0.96)]">
                    <div class="space-y-1.5 adat-hero-eyebrow">
                        <img src="{{ $asetEnchanted['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" class="w-28 sm:w-32 mx-auto opacity-95">
                        <p class="text-[10.5px] sm:text-[11px] font-bold uppercase tracking-[0.36em] text-[#6E907F]">
                            The Wedding Of
                        </p>
                    </div>

                    <h2 class="relative font-serif font-bold leading-[1.03] tracking-tight text-[#3F6050]"
                        style="font-size: clamp(2.6rem, 10.6vw, 3.35rem);">
                        <span aria-hidden="true"
                            class="pointer-events-none absolute -inset-x-6 -inset-y-3 z-10 overflow-hidden adat-hero-kilau-wadah">
                            <span class="block h-full w-1/2 adat-hero-kilau-sapu"></span>
                        </span>
                        <span class="block truncate adat-hero-nama-pria">{{ $undangan->nama_panggilan_pria }}</span>
                        <span class="my-1.5 flex items-center justify-center gap-3.5">
                            <span aria-hidden="true"
                                class="h-px w-9 bg-gradient-to-r from-transparent to-[#C6B389] adat-hero-garis-kiri"></span>
                            <span
                                class="font-kaligrafi font-normal text-[2.4rem] sm:text-[2.85rem] text-[#C95A82] leading-none adat-hero-amp">&amp;</span>
                            <span aria-hidden="true"
                                class="h-px w-9 bg-gradient-to-l from-transparent to-[#C6B389] adat-hero-garis-kanan"></span>
                        </span>
                        <span class="block truncate adat-hero-nama-wanita">{{ $undangan->nama_panggilan_wanita }}</span>
                    </h2>

                    <div class="pt-0.5 space-y-2 adat-hero-info">
                        <div
                            class="inline-flex items-center gap-2 rounded-full bg-[#F7FBF9]/92 backdrop-blur-xs border border-[#C6B389]/55 px-4 py-1.5 shadow-xs max-w-full">
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#7398C4] shrink-0"></span>
                            <p
                                class="text-[10.5px] sm:text-[11px] font-semibold uppercase tracking-[0.18em] text-[#608271] truncate">
                                {{ $tanggalLengkap }}
                            </p>
                            <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#7398C4] shrink-0"></span>
                        </div>

                        <p class="text-[11px] sm:text-xs font-semibold tracking-[0.16em] text-[#C95A82] truncate">
                            {{ $hashtagPasangan }}
                        </p>
                    </div>

                    <div aria-hidden="true" class="pt-1 flex justify-center adat-hero-gulir">
                        <div
                            class="w-4 h-7 rounded-full border-[1.5px] border-[#6E907F]/60 flex justify-center pt-1.5">
                            <span class="w-1 h-1.5 rounded-full bg-[#C95A82] animasi-gulir-roda"></span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($pakaiVideoHeroEnchanted)
            <button type="button" x-show="undanganTerbuka && videoHeroSelesai" x-cloak
                x-transition.opacity.duration.400ms @click="putarUlangVideoHero()" title="Putar ulang animasi pembuka"
                aria-label="Putar ulang animasi pembuka"
                class="absolute bottom-7 left-4 z-50 inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#577968]/86 backdrop-blur-md border border-[#DFCCA4]/65 text-[#F5FAF7] shadow-md hover:bg-[#6B8D7C] active:scale-95 transition cursor-pointer">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                    <path d="M3 3v5h5" />
                </svg>
            </button>
        @endif

        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-28 z-40"
            style="background: linear-gradient(180deg, transparent 0%, rgba(70,104,87,0.34) 42%, rgba(70,104,87,0.84) 78%, #446555 100%);"></div>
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

    {{-- Ayat Pembuka: Paviliun Kaca Peacock-Jade dengan Bingkai Kaca Arsitektural & Plakat Kaca Embun --}}
    <section data-section-pembuka="enchanted"
        class="relative -mt-px bg-gradient-to-b from-[#446555] via-[#557766] to-[#446555] text-[#F5FAF7] px-5 pt-9 pb-14 overflow-hidden">
        {{-- Kabut Latar Taman Paviliun Kaca & Pendar Cahaya Hibiscus --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 overflow-hidden"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 20%, rgba(0,0,0,0.85) 80%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.85) 20%, rgba(0,0,0,0.85) 80%, transparent 100%);">
            <img src="{{ $asetEnchanted['latar'] }}" alt="" loading="lazy" decoding="async"
                class="w-full h-full object-cover object-center opacity-[0.16] mix-blend-luminosity">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0"
            style="background: radial-gradient(ellipse 72% 46% at 50% 24%, rgba(231,219,188,0.16) 0%, transparent 66%), radial-gradient(ellipse 68% 42% at 50% 82%, rgba(242,166,192,0.12) 0%, transparent 68%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 opacity-65 enchanted-pola-gelap"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.95) 84%, transparent 100%);"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-14 z-10"
            style="background: linear-gradient(0deg, #446555 0%, rgba(68,101,85,0.68) 48%, transparent 100%);"></div>

        {{-- Rangkaian Hibiscus Lembut di Sudut Atas --}}
        <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute -top-2 -left-3 w-28 sm:w-32 opacity-42 z-10">
        <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute -top-2 -right-3 w-28 sm:w-32 -scale-x-100 opacity-42 z-10">

        <div class="relative z-20 max-w-[392px] mx-auto">
            {{-- Mahkota Paviliun Kaca sebagai Pembuka Babak --}}
            <div data-gsap="turun" class="flex flex-col items-center gap-2 pb-6">
                <div class="flex items-center justify-center gap-3">
                    <span aria-hidden="true" class="h-px w-11 bg-gradient-to-r from-transparent to-[#DFCCA4]/70"></span>
                    <img src="{{ $asetEnchanted['mahkota'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" class="w-32 sm:w-36 opacity-95 drop-shadow-[0_6px_14px_rgba(48,78,63,0.55)]">
                    <span aria-hidden="true" class="h-px w-11 bg-gradient-to-l from-transparent to-[#DFCCA4]/70"></span>
                </div>
                <p class="text-[9.5px] font-bold uppercase tracking-[0.36em] text-[#E7DBBC]/90">
                    The Sacred Vow
                </p>
            </div>

            {{-- Bingkai Kaca Konservatori Persegi Lanskap dengan Siku Emas & Segel Monogram Melayang --}}
            @if ($adaFotoPembuka)
                <div data-gsap="potret" class="relative mx-auto max-w-[360px] px-1">
                    {{-- Siku Bingkai Emas Arsitektural di 4 Sudut Luar --}}
                    <span aria-hidden="true"
                        class="pointer-events-none absolute -top-2 -left-1 w-6 h-6 border-t-[1.5px] border-l-[1.5px] border-[#DFCCA4]/75 rounded-tl-xl"></span>
                    <span aria-hidden="true"
                        class="pointer-events-none absolute -top-2 -right-1 w-6 h-6 border-t-[1.5px] border-r-[1.5px] border-[#DFCCA4]/75 rounded-tr-xl"></span>
                    <span aria-hidden="true"
                        class="pointer-events-none absolute -bottom-2 -left-1 w-6 h-6 border-b-[1.5px] border-l-[1.5px] border-[#F2A6C0]/65 rounded-bl-xl"></span>
                    <span aria-hidden="true"
                        class="pointer-events-none absolute -bottom-2 -right-1 w-6 h-6 border-b-[1.5px] border-r-[1.5px] border-[#F2A6C0]/65 rounded-br-xl"></span>

                    {{-- Segel Monogram Bulat Kaca di Sudut Kanan Atas --}}
                    <div
                        class="absolute -top-3.5 right-3 z-30 flex h-12 w-12 items-center justify-center rounded-full bg-[#3D5D4D]/92 backdrop-blur-md border border-[#DFCCA4]/75 shadow-[0_10px_24px_-6px_rgba(45,74,60,0.75)]">
                        <span class="font-serif text-[11px] font-bold tracking-[0.06em] text-[#F5FAF7]">
                            {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-sm font-normal text-[#F2A6C0] mx-0.5">&amp;</span>{{ $undangan->inisialWanita() }}
                        </span>
                    </div>

                    {{-- Panel Kaca Foto Utama --}}
                    <div
                        class="relative overflow-hidden rounded-[1.45rem] border border-[#DFCCA4]/55 bg-[#345343] p-1.5 shadow-[0_26px_54px_-16px_rgba(45,74,60,0.78)] kartu-3d">
                        <div class="relative overflow-hidden rounded-[1.12rem] aspect-[16/11] bg-[#304E3F]">
                            <img src="{{ $urlFotoPembuka }}"
                                alt="Foto Pembuka {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                data-gsap-scrub="foto" loading="lazy" decoding="async"
                                class="w-full h-full object-cover object-[50%_20%]">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                style="background: linear-gradient(180deg, rgba(57,89,73,0.10) 0%, transparent 48%, rgba(57,89,73,0.46) 100%);">
                            </div>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute inset-2 rounded-[0.82rem] border border-white/30"></span>
                        </div>
                    </div>

                    {{-- Bunga Hibiscus Mengintip di Sudut Kiri Bawah Foto --}}
                    <img src="{{ $asetEnchanted['sudut'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async"
                        class="pointer-events-none absolute -bottom-5 -left-4 z-30 w-20 -scale-y-100 opacity-85 drop-shadow-[0_8px_14px_rgba(45,74,60,0.45)]">
                </div>
            @else
                <div data-gsap="mekar" class="pb-4 flex justify-center">
                    <div
                        class="relative flex h-22 w-22 items-center justify-center rounded-full bg-[#395949]/90 border border-[#DFCCA4]/70 shadow-[0_14px_30px_-10px_rgba(45,74,60,0.65)]">
                        <span aria-hidden="true" class="absolute inset-1.5 rounded-full border border-dashed border-[#F2A6C0]/45"></span>
                        <div class="inline-flex items-baseline gap-1 font-serif text-xl font-bold text-[#F5FAF7]">
                            <span>{{ $undangan->inisialPria() }}</span>
                            <span class="font-kaligrafi text-xl font-normal text-[#F2A6C0]">&amp;</span>
                            <span>{{ $undangan->inisialWanita() }}</span>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Plakat Kaca Embun Gelap Tumpang-Tindih dengan Tipografi Mutiara --}}
            @if ($isiKutipanAyat !== '')
                <div data-gsap="naik" data-gsap-delay="0.06"
                    class="relative z-20 {{ $adaFotoPembuka ? '-mt-7 mx-2' : 'mt-2' }} rounded-[1.6rem] bg-[#335142]/88 backdrop-blur-md border border-[#DFCCA4]/45 px-6 pt-7 pb-6 text-center shadow-[0_24px_48px_-16px_rgba(43,72,58,0.72)] overflow-hidden space-y-4">
                    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#F2A6C0]/70 to-transparent"></div>

                    <img src="{{ $asetEnchanted['garland'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" class="relative z-10 w-32 mx-auto opacity-95 drop-shadow-[0_4px_10px_rgba(43,72,58,0.45)]">

                    <blockquote data-gsap="teks" data-gsap-delay="0.08"
                        class="relative z-10 enchanted-serif italic text-[16px] sm:text-[17.5px] font-medium leading-[1.86] text-[#F5FAF7]/95">
                        &ldquo;{{ $isiKutipanAyat }}&rdquo;
                    </blockquote>

                    {{-- Pita Meta Editorial 3 Bagian di Bawah Kutipan --}}
                    <div class="relative z-10 pt-2 border-t border-[#DFCCA4]/25 flex items-center justify-between gap-2 text-[9.5px] font-bold uppercase tracking-[0.22em]">
                        <span class="text-[#E7DBBC]/85">
                            {{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-[#F2A6C0]">
                            <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#DFCCA4]"></span>
                            <span>{{ $sumberKutipanAyat ?: 'Kalam & Doa' }}</span>
                            <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#DFCCA4]"></span>
                        </span>
                        <span class="text-[#D4E6DF]/80 tabular-nums">
                            {{ $tanggalTitik }}
                        </span>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endif

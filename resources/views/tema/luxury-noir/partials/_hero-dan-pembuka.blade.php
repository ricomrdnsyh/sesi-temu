<div data-kartu-tumpuk class="bg-[#09090D] pb-20">
    <section data-diorama-3d="{{ $tierAktif }}" data-hero-clean-motion="noir"
        class="relative min-h-[96dvh] px-3.5 py-4 flex items-stretch overflow-hidden bg-[#09090D]">
        <div class="relative w-full min-h-[calc(96dvh-2rem)] rounded-2xl border border-[#D4AF37]/55 overflow-hidden shadow-[0_28px_64px_-18px_rgba(0,0,0,0.9)]"
            style="background: radial-gradient(ellipse 90% 70% at 50% 34%, #1A1722 0%, #0E0D14 54%, #060609 100%);">
            <div class="relative w-full h-full flex flex-col justify-between diorama-kamera-3d">
                {{-- Latar Clean Velvet + Optional Custom Photo Only --}}
                <div class="absolute inset-0 pointer-events-none overflow-hidden">
                    @if (!empty($urlFotoLatarCustom))
                        <img src="{{ $urlFotoLatarCustom }}" alt="Luxury Noir"
                            :class="undanganTerbuka ? 'noir-hero-lensa-masuk' : 'scale-110'"
                            class="w-full h-full object-cover object-center opacity-28">
                    @endif
                    {{-- Fine luxury paper/silk texture grid --}}
                    <div aria-hidden="true" class="absolute inset-0 opacity-[0.045]"
                        style="background-image: radial-gradient(rgba(243,229,171,0.9) 0.55px, transparent 0.55px); background-size: 20px 20px;">
                    </div>
                    {{-- Breathing Ambient Spotlights --}}
                    <div aria-hidden="true"
                        class="noir-aurora-1 absolute -top-24 left-1/2 -translate-x-1/2 w-[26rem] h-[26rem] rounded-full blur-3xl"
                        style="background: radial-gradient(circle, rgba(212,175,55,0.20) 0%, rgba(212,175,55,0.05) 48%, transparent 72%);">
                    </div>
                    <div aria-hidden="true"
                        class="noir-aurora-2 absolute -bottom-24 left-1/2 -translate-x-1/2 w-[24rem] h-[24rem] rounded-full blur-3xl"
                        style="background: radial-gradient(circle, rgba(243,229,171,0.14) 0%, rgba(160,120,40,0.04) 52%, transparent 75%);">
                    </div>
                </div>

                {{-- Architectural Art Deco Concentric Sunburst Rings (Slow Orbit) --}}
                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-0 flex items-center justify-center z-0 overflow-hidden">
                    <svg viewBox="0 0 420 420" class="w-[34rem] h-[34rem] opacity-[0.14] animasi-orbit"
                        style="animation-duration: 72s;">
                        <circle cx="210" cy="210" r="196" fill="none" stroke="#D4AF37" stroke-width="0.7"
                            stroke-dasharray="2 10" />
                        <circle cx="210" cy="210" r="168" fill="none" stroke="#F3E5AB"
                            stroke-width="0.6" />
                        <g stroke="#D4AF37" stroke-width="0.5" opacity="0.7">
                            <line x1="210" y1="6" x2="210" y2="30" />
                            <line x1="210" y1="390" x2="210" y2="414" />
                            <line x1="6" y1="210" x2="30" y2="210" />
                            <line x1="390" y1="210" x2="414" y2="210" />
                            <line x1="66" y1="66" x2="84" y2="84" />
                            <line x1="354" y1="66" x2="336" y2="84" />
                            <line x1="66" y1="354" x2="84" y2="336" />
                            <line x1="354" y1="354" x2="336" y2="336" />
                        </g>
                    </svg>
                    <svg viewBox="0 0 360 360" class="absolute w-[23rem] h-[23rem] opacity-[0.16] animasi-orbit-balik"
                        style="animation-duration: 54s;">
                        <circle cx="180" cy="180" r="168" fill="none" stroke="#D4AF37" stroke-width="0.6"
                            stroke-dasharray="6 14" />
                        <rect x="64" y="64" width="232" height="232" transform="rotate(45 180 180)" fill="none"
                            stroke="#F3E5AB" stroke-width="0.55" opacity="0.65" />
                    </svg>
                </div>

                {{-- Subtle Diagonal Hot-Foil Sheen Sweep --}}
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden z-[15]">
                    <div class="noir-foil-sweep absolute -top-1/2 -left-1/3 w-36 h-[220%]"
                        style="background: linear-gradient(90deg, transparent 0%, rgba(243,229,171,0.03) 26%, rgba(243,229,171,0.16) 50%, rgba(243,229,171,0.03) 74%, transparent 100%);">
                    </div>
                </div>

                {{-- Top-Left & Top-Right Art Deco Floral Corners with Beaded Tassels --}}
                <img src="{{ $asetNoir['sudutEmas'] }}" alt="" aria-hidden="true"
                    :class="undanganTerbuka ? 'noir-sudut-kiri' : 'opacity-0'"
                    class="pointer-events-none absolute top-0 left-0 w-36 sm:w-40 z-[22] drop-shadow-[0_10px_22px_rgba(0,0,0,0.65)]">
                <img src="{{ $asetNoir['sudutEmas'] }}" alt="" aria-hidden="true"
                    :class="undanganTerbuka ? 'noir-sudut-kanan' : 'opacity-0'"
                    class="pointer-events-none absolute top-0 right-0 w-36 sm:w-40 z-[22] drop-shadow-[0_10px_22px_rgba(0,0,0,0.65)]">

                {{-- Opulent Crystal & Antique Gold Art Deco Chandelier --}}
                <div aria-hidden="true"
                    class="pointer-events-none absolute -top-2 left-1/2 w-36 sm:w-40 z-[23] noir-chandelier-ayun">
                    <img src="{{ $asetNoir['chandelier'] }}" alt=""
                        :class="undanganTerbuka ? 'noir-chandelier-turun' : 'opacity-0'"
                        class="w-full h-auto object-contain drop-shadow-[0_16px_28px_rgba(0,0,0,0.72)]">
                </div>

                {{-- Bottom Ivory Champagne Roses & Gilded Eucalyptus Swag --}}
                <div aria-hidden="true"
                    class="pointer-events-none absolute -bottom-2 inset-x-[-7%] z-[24] flex justify-center"
                    :class="undanganTerbuka ? 'noir-bunga-masuk' : 'opacity-0'">
                    <img src="{{ $asetNoir['floralBawah'] }}" alt=""
                        class="w-[114%] max-w-none h-auto object-contain noir-bunga-nafas drop-shadow-[0_-10px_28px_rgba(0,0,0,0.65)]">
                </div>

                <div class="pointer-events-none absolute inset-x-2 top-8 bottom-14 flex items-center justify-center z-10"
                    :class="undanganTerbuka ? 'noir-deco-masuk' : 'opacity-0'">
                    <img src="{{ $asetNoir['bingkai'] }}" alt=""
                        class="w-full h-full object-contain opacity-88">
                </div>

                @include('komponen-undangan.lapisan-motion', [
                    'efekMotion' => 'debu-emas',
                    'konteks' => 'utama',
                ])

                <div
                    class="relative z-20 flex-1 flex flex-col justify-between px-10 pt-44 pb-32 text-center text-[#F5EFE6]">
                    <div class="my-auto space-y-2.5">
                        <div :class="undanganTerbuka ? 'noir-hero-baris-1' : 'opacity-0'" class="space-y-1.5">
                            <p
                                class="text-[10px] sm:text-[10.5px] font-semibold uppercase tracking-[0.36em] text-[#D4AF37]">
                                The Wedding Of
                            </p>
                        </div>
                        <h2 :class="undanganTerbuka ? 'noir-hero-baris-2' : 'opacity-0'"
                            class="pt-1 noir-font-judul text-3xl sm:text-[2.45rem] font-bold tracking-wider leading-[1.12] text-white drop-shadow-[0_4px_18px_rgba(212,175,55,0.22)]">
                            <span :class="undanganTerbuka ? 'noir-nama-kiri' : 'opacity-0'"
                                class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span :class="undanganTerbuka ? 'noir-nama-dan' : 'opacity-0'"
                                class="inline-block font-kaligrafi text-3xl font-normal text-[#D4AF37] my-0.5">&amp;</span>
                            <span :class="undanganTerbuka ? 'noir-nama-kanan' : 'opacity-0'"
                                class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h2>
                        <div :class="undanganTerbuka ? 'noir-hero-baris-3' : 'opacity-0'" class="pt-1.5 space-y-1.5">
                            <div
                                class="inline-flex items-center gap-2 rounded-full border border-[#D4AF37]/55 bg-[#0E0D14]/72 backdrop-blur-xs px-4 py-1 shadow-xs">
                                <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#D4AF37]"></span>
                                <p class="text-[10.5px] font-semibold uppercase tracking-[0.3em] text-[#F3E5AB]">
                                    {{ $tanggalTitik }}
                                </p>
                                <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#D4AF37]"></span>
                            </div>
                            <p class="text-[10px] tracking-[0.18em] text-[#D4AF37]">
                                {{ $hashtagPasangan }}
                            </p>
                        </div>
                        <div :class="undanganTerbuka ? 'noir-hero-bawah' : 'opacity-0'" class="pt-5">
                            <div aria-hidden="true"
                                class="mx-auto w-5 h-8 rounded-full border border-[#D4AF37]/70 bg-[#0E0D14]/55 flex justify-center pt-1.5">
                                <span class="w-1 h-1.5 rounded-full bg-[#F3E5AB] animasi-gulir-roda"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="py-2.5 bg-[#121118] border-y border-[#D4AF37]/45 overflow-hidden">
        <div
            class="animasi-marquee flex items-center gap-6 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#F3E5AB]">
            @for ($i = 0; $i < 4; $i++)
                <span>The Grand Celebration</span>
                <span>&#9670;</span>
                <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                <span>&#9670;</span>
                <span>{{ $tanggalTitik }}</span>
                <span>&#9670;</span>
                <span>{{ $hashtagPasangan }}</span>
                <span>&#9670;</span>
            @endfor
        </div>
    </div>
</div>

@if ($undangan->fiturAktif('ayat_pembuka'))
<section
    data-kartu-tumpuk
    data-section-pembuka="artdeco"
    class="noir-kartu-tumpuk relative bg-[#0B0B0F] px-4 pt-8 pb-24 overflow-hidden"
>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
        style="background: radial-gradient(ellipse 86% 58% at 50% 24%, rgba(36, 31, 44, 0.55) 0%, rgba(11, 11, 15, 0.96) 66%, #07070A 100%);">
    </div>

    <div class="relative z-10 max-w-md mx-auto rounded-2xl bg-gradient-to-b from-[#17161E] via-[#111016] to-[#0B0A0F] border border-[#D4AF37]/55 px-6 pt-6 pb-9 text-center shadow-[0_24px_56px_-18px_rgba(0,0,0,0.92)] space-y-5 overflow-hidden efek-shimmer-kartu">
        {{-- Stepped Art Deco Double Corner Brackets --}}
        <span aria-hidden="true" class="pointer-events-none absolute inset-2.5 rounded-xl border border-[#D4AF37]/24"></span>
        <span aria-hidden="true" class="pointer-events-none absolute top-2 left-2 h-5 w-5 border-t-2 border-l-2 border-[#D4AF37]"></span>
        <span aria-hidden="true" class="pointer-events-none absolute top-2 right-2 h-5 w-5 border-t-2 border-r-2 border-[#D4AF37]"></span>
        <span aria-hidden="true" class="pointer-events-none absolute bottom-2 left-2 h-5 w-5 border-b-2 border-l-2 border-[#D4AF37]"></span>
        <span aria-hidden="true" class="pointer-events-none absolute bottom-2 right-2 h-5 w-5 border-b-2 border-r-2 border-[#D4AF37]"></span>

        <img src="{{ $asetNoir['sudutEmas'] }}" alt="" aria-hidden="true"
            class="pointer-events-none absolute -top-1 -left-1 w-20 opacity-32">
        <img src="{{ $asetNoir['sudutEmas'] }}" alt="" aria-hidden="true"
            class="pointer-events-none absolute -top-1 -right-1 w-20 -scale-x-100 opacity-32">

        <div class="relative z-10 grid grid-cols-3 items-center max-w-[186px] mx-auto pt-1">
            <span data-gsap="kiri" class="fx-slide-left noir-font-judul text-[2.2rem] font-bold leading-none text-[#F3E5AB]">
                {{ $undangan->inisialPria() }}
            </span>
            <span data-gsap="mekar" data-gsap-delay="0.06" class="font-kaligrafi text-[1.75rem] text-[#D4AF37]">&amp;</span>
            <span data-gsap="kanan" data-gsap-delay="0.08" class="fx-slide-right noir-font-judul text-[2.2rem] font-bold leading-none text-[#F3E5AB]">
                {{ $undangan->inisialWanita() }}
            </span>
        </div>

        {{-- Stepped Art Deco Gold Portrait Frame (4:5) --}}
        @if ($urlFotoPembuka)
            <div data-gsap="potret" data-gsap-delay="0.1" class="relative z-10 mx-auto w-full max-w-[238px] sm:max-w-[252px] p-2">
                <span aria-hidden="true" class="pointer-events-none absolute inset-0 border border-[#D4AF37]/42"></span>
                <span aria-hidden="true" class="pointer-events-none absolute -top-1 left-1/2 -translate-x-1/2 h-2 w-2 rotate-45 bg-[#D4AF37] shadow-[0_0_8px_rgba(212,175,55,0.75)]"></span>
                <span aria-hidden="true" class="pointer-events-none absolute -bottom-1 left-1/2 -translate-x-1/2 h-2 w-2 rotate-45 bg-[#D4AF37] shadow-[0_0_8px_rgba(212,175,55,0.75)]"></span>
                <span aria-hidden="true" class="pointer-events-none absolute top-1/2 -left-1 -translate-y-1/2 h-2 w-2 rotate-45 bg-[#D4AF37]"></span>
                <span aria-hidden="true" class="pointer-events-none absolute top-1/2 -right-1 -translate-y-1/2 h-2 w-2 rotate-45 bg-[#D4AF37]"></span>

                <div class="relative overflow-hidden border border-[#F3E5AB]/70 bg-black p-1 shadow-[0_18px_38px_-12px_rgba(0,0,0,0.88)]">
                    <img
                        src="{{ $urlFotoPembuka }}"
                        alt="Foto Pembuka {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                        class="w-full aspect-[4/5] object-cover object-top"
                    >
                    <div aria-hidden="true" class="pointer-events-none absolute inset-x-1 bottom-1 h-12 bg-gradient-to-t from-black/55 via-transparent to-transparent"></div>
                </div>
            </div>
        @endif

        @if ($undangan->kutipan_ayat)
            <blockquote data-gsap="naik" data-gsap-delay="0.06" class="relative z-10 px-2 space-y-3">
                <div class="flex items-center justify-center gap-3 px-8" aria-hidden="true">
                    <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#D4AF37]/65"></span>
                    <span class="h-1.5 w-1.5 rotate-45 bg-[#D4AF37]"></span>
                    <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#D4AF37]/65"></span>
                </div>
                <p class="italic text-xs sm:text-sm text-[#F5EFE6]/88 leading-relaxed">
                    &ldquo;{{ $undangan->kutipan_ayat }}&rdquo;
                </p>
            </blockquote>
        @endif
    </div>
</section>
@endif

<div data-kartu-tumpuk class="bg-[#071D17] pb-20">
    <section data-diorama-3d="{{ $tierAktif }}"
        class="relative min-h-[96dvh] px-3.5 py-4 flex items-stretch overflow-hidden bg-[#071D17]">
        <div
            class="relative w-full min-h-[calc(96dvh-2rem)] rounded-[1.6rem] border border-[#E5C98B]/55 overflow-hidden shadow-2xl"
            style="background: radial-gradient(ellipse 92% 74% at 50% 34%, #164839 0%, #0B2A22 52%, #051510 100%);">
            <div class="relative w-full h-full flex flex-col justify-between diorama-kamera-3d">
                {{-- Latar Clean Velvet Emerald + Optional Custom Photo Only --}}
                <div class="absolute inset-0 pointer-events-none overflow-hidden">
                    @if (!empty($urlFotoLatarCustom))
                        <img src="{{ $urlFotoLatarCustom }}" alt="Emerald Elegance"
                            :class="undanganTerbuka ? 'emerald-hero-lensa-masuk' : 'scale-110'"
                            class="w-full h-full object-cover object-center opacity-28">
                    @endif
                    <div aria-hidden="true" class="absolute inset-0 opacity-[0.055]"
                        style="background-image: radial-gradient(rgba(229,201,139,0.92) 0.55px, transparent 0.55px); background-size: 22px 22px;">
                    </div>
                    <div aria-hidden="true" class="emerald-aurora-1 absolute -top-24 left-1/2 -translate-x-1/2 w-[26rem] h-[26rem] rounded-full blur-3xl"
                        style="background: radial-gradient(circle, rgba(229,201,139,0.22) 0%, rgba(28,96,76,0.16) 48%, transparent 72%);">
                    </div>
                    <div aria-hidden="true" class="emerald-aurora-2 absolute -bottom-24 left-1/2 -translate-x-1/2 w-[24rem] h-[24rem] rounded-full blur-3xl"
                        style="background: radial-gradient(circle, rgba(244,228,188,0.14) 0%, rgba(16,66,52,0.12) 52%, transparent 75%);">
                    </div>
                </div>

                <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden z-[15]">
                    <div class="emerald-foil-sweep absolute -top-1/2 -left-1/3 w-36 h-[220%]"
                        style="background: linear-gradient(90deg, transparent 0%, rgba(244,228,188,0.03) 26%, rgba(244,228,188,0.18) 50%, rgba(244,228,188,0.03) 74%, transparent 100%);">
                    </div>
                </div>

                {{-- Subtle Emerald Geometric Conservatory Frame Behind Name --}}
                <div aria-hidden="true" class="pointer-events-none absolute inset-0 flex items-center justify-center z-0 overflow-hidden">
                    <svg viewBox="0 0 380 380" class="w-[24rem] h-[24rem] opacity-[0.16] animasi-orbit" style="animation-duration: 84s;">
                        <polygon points="116,18 264,18 362,116 362,264 264,362 116,362 18,264 18,116" fill="none" stroke="#E5C98B" stroke-width="0.7" stroke-dasharray="4 10"/>
                        <circle cx="190" cy="190" r="142" fill="none" stroke="#F4E4BC" stroke-width="0.55" opacity="0.65"/>
                    </svg>
                </div>

                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-2.5 rounded-[1.2rem] border border-[#E5C98B]/38 z-10">
                </div>

                {{-- Top-Left & Top-Right Emerald Foliage & Antique Gold Corners --}}
                <img src="{{ $asetEmerald['sudut'] }}" alt="" aria-hidden="true"
                    :class="undanganTerbuka ? 'emerald-sudut-kiri' : 'opacity-0'"
                    class="pointer-events-none absolute top-0 left-0 w-32 sm:w-36 z-[21] drop-shadow-[0_10px_22px_rgba(3,14,11,0.65)]">
                <img src="{{ $asetEmerald['sudut'] }}" alt="" aria-hidden="true"
                    :class="undanganTerbuka ? 'emerald-sudut-kanan' : 'opacity-0'"
                    class="pointer-events-none absolute top-0 right-0 w-32 sm:w-36 z-[21] drop-shadow-[0_10px_22px_rgba(3,14,11,0.65)]">

                {{-- Opulent Antique Gold & Emerald-Crystal Chandelier --}}
                <div aria-hidden="true"
                    class="pointer-events-none absolute -top-6 left-1/2 w-32 sm:w-36 z-[22] emerald-chandelier-ayun">
                    <img src="{{ $asetEmerald['chandelier'] }}" alt=""
                        :class="undanganTerbuka ? 'emerald-chandelier-turun' : 'opacity-0'"
                        class="w-full h-auto object-contain drop-shadow-[0_16px_28px_rgba(0,0,0,0.72)]">
                </div>

                {{-- Bottom Ivory Roses & Forest Emerald Botanical Swag --}}
                <div aria-hidden="true"
                    class="pointer-events-none absolute -bottom-2 inset-x-[-7%] z-[24] flex justify-center"
                    :class="undanganTerbuka ? 'emerald-bunga-masuk' : 'opacity-0'">
                    <img src="{{ $asetEmerald['floralBawah'] }}" alt=""
                        class="w-[114%] max-w-none h-auto object-contain emerald-bunga-nafas drop-shadow-[0_-10px_28px_rgba(3,14,11,0.72)]">
                </div>

                @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'emas-lembut', 'konteks' => 'utama'])

                <div
                    class="relative z-20 flex-1 flex flex-col justify-between px-8 pt-44 pb-36 text-center text-[#F6F8F5]">
                    <div class="my-auto space-y-2.5">
                        <p :class="undanganTerbuka ? 'emerald-hero-baris-2' : 'opacity-0'"
                            class="text-[10px] sm:text-[10.5px] font-semibold uppercase tracking-[0.36em] text-[#E5C98B]">
                            The Wedding Of
                        </p>
                        <h2 :class="undanganTerbuka ? 'emerald-hero-baris-2' : 'opacity-0'"
                            class="emerald-font-judul text-[2.85rem] sm:text-[3.3rem] font-bold tracking-[0.03em] leading-[1.04] text-white drop-shadow-[0_6px_22px_rgba(0,0,0,0.62)]">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="my-1.5 flex items-center justify-center gap-3.5" aria-hidden="true">
                                <span class="h-px w-10 bg-gradient-to-r from-transparent to-[#E5C98B]/85"></span>
                                <span
                                    class="font-kaligrafi font-normal text-[2.25rem] text-[#E5C98B] leading-none">&amp;</span>
                                <span class="h-px w-10 bg-gradient-to-l from-transparent to-[#E5C98B]/85"></span>
                            </span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h2>

                        <div :class="undanganTerbuka ? 'emerald-hero-baris-3' : 'opacity-0'" class="pt-1.5 space-y-1.5">
                            <div class="inline-flex items-center gap-2 rounded-full border border-[#E5C98B]/55 bg-[#071D17]/72 backdrop-blur-xs px-3.5 py-1 shadow-xs">
                                <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#E5C98B]"></span>
                                <p class="text-[10.5px] sm:text-xs font-semibold uppercase tracking-[0.22em] text-[#F4E4BC] whitespace-nowrap">
                                    {{ $tanggalLengkap }}
                                </p>
                                <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#E5C98B]"></span>
                            </div>
                            <p class="text-[10px] tracking-[0.22em] text-[#E5C98B]">
                                {{ $hashtagPasangan }}
                            </p>
                        </div>

                        <div :class="undanganTerbuka ? 'emerald-hero-bawah' : 'opacity-0'" class="pt-4">
                            <div aria-hidden="true"
                                class="mx-auto w-5 h-8 rounded-full border border-[#E5C98B]/72 bg-[#071D17]/55 flex justify-center pt-1.5">
                                <span class="w-1 h-1.5 rounded-full bg-[#F4E4BC] animasi-gulir-roda"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="py-2.5 bg-[#0E3127] border-y border-[#E5C98B]/40 overflow-hidden">
        <div
            class="animasi-marquee flex items-center gap-6 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#F4E4BC]">
            @for ($i = 0; $i < 4; $i++)
                <span>Emerald Elegance</span>
                <span>&#10022;</span>
                <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                <span>&#10022;</span>
                <span>{{ $tanggalTitik }}</span>
                <span>&#10022;</span>
                <span>{{ $hashtagPasangan }}</span>
                <span>&#10022;</span>
            @endfor
        </div>
    </div>
</div>

@if ($undangan->fiturAktif('ayat_pembuka'))
    <section data-kartu-tumpuk data-section-pembuka="emerald"
        class="emerald-kartu-tumpuk relative bg-[#09241D] px-4 pt-8 pb-24 overflow-hidden">
        {{-- Ambient Emerald Velvet Backdrop & Micro Texture --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 88% 60% at 50% 24%, rgba(26, 86, 68, 0.52) 0%, rgba(9, 36, 29, 0.94) 64%, #061914 100%);">
        </div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.055]"
            style="background-image: radial-gradient(rgba(229,201,139,0.92) 0.55px, transparent 0.55px); background-size: 22px 22px;">
        </div>

        <div
            class="relative z-10 w-full max-w-md mx-auto rounded-[1.75rem] bg-gradient-to-b from-[#134235] via-[#0D3026] to-[#071E18] border border-[#E5C98B]/52 shadow-[0_24px_54px_-18px_rgba(2,12,9,0.9)] overflow-hidden px-6 pt-6 pb-9 text-center space-y-5">
            {{-- Inner Recessed Gold Conservatory Border + Corner Diamonds --}}
            <span aria-hidden="true"
                class="pointer-events-none absolute inset-2.5 rounded-[1.3rem] border border-[#E5C98B]/26"></span>
            <span aria-hidden="true"
                class="pointer-events-none absolute top-4 left-4 text-[9px] leading-none text-[#E5C98B]/72">&#10022;</span>
            <span aria-hidden="true"
                class="pointer-events-none absolute top-4 right-4 text-[9px] leading-none text-[#E5C98B]/72">&#10022;</span>
            <span aria-hidden="true"
                class="pointer-events-none absolute bottom-4 left-4 text-[9px] leading-none text-[#E5C98B]/72">&#10022;</span>
            <span aria-hidden="true"
                class="pointer-events-none absolute bottom-4 right-4 text-[9px] leading-none text-[#E5C98B]/72">&#10022;</span>

            {{-- Subtle Botanical Gold-Emerald Corner Accents --}}
            <img src="{{ $asetEmerald['sudut'] }}" alt="" aria-hidden="true"
                class="pointer-events-none absolute -top-2 -left-2 w-20 opacity-40">
            <img src="{{ $asetEmerald['sudut'] }}" alt="" aria-hidden="true"
                class="pointer-events-none absolute -top-2 -right-2 w-20 -scale-x-100 opacity-40">

            {{-- Compact Regal Monogram Header --}}
            <div class="relative z-10 grid grid-cols-3 items-center w-full max-w-[186px] mx-auto pt-1">
                <span data-gsap="kiri"
                    class="fx-slide-left emerald-font-judul text-[2.25rem] font-bold leading-none text-[#F4E4BC] drop-shadow-[0_3px_10px_rgba(0,0,0,0.45)]">
                    {{ $undangan->inisialPria() }}
                </span>
                <span data-gsap="mekar" data-gsap-delay="0.06"
                    class="font-kaligrafi text-[1.75rem] text-[#E5C98B]">&amp;</span>
                <span data-gsap="kanan" data-gsap-delay="0.08"
                    class="fx-slide-right emerald-font-judul text-[2.25rem] font-bold leading-none text-[#F4E4BC] drop-shadow-[0_3px_10px_rgba(0,0,0,0.45)]">
                    {{ $undangan->inisialWanita() }}
                </span>
            </div>

            {{-- Portrait 4:5 Double-Bezel Conservatory Photo Showcase --}}
            @if ($urlFotoPembuka)
                <div data-gsap="potret" data-gsap-delay="0.1" class="relative z-10 mx-auto w-full max-w-[238px] sm:max-w-[252px]">
                    <div
                        class="relative rounded-[1.35rem] border border-[#E5C98B]/65 bg-gradient-to-b from-[#1A4E3F] via-[#0B2921] to-[#061813] p-1.5 shadow-[0_20px_42px_-14px_rgba(0,0,0,0.82)]">
                        <div class="relative overflow-hidden rounded-[1.02rem] border border-[#F4E4BC]/25">
                            <img src="{{ $urlFotoPembuka }}"
                                alt="Foto Pembuka {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                                class="w-full aspect-[4/5] object-cover object-top">
                            <div aria-hidden="true"
                                class="pointer-events-none absolute inset-x-0 bottom-0 h-14 bg-gradient-to-t from-[#071E18]/55 via-transparent to-transparent">
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Refined Compact Editorial Quote --}}
            @if ($undangan->kutipan_ayat)
                <blockquote data-gsap="naik" data-gsap-delay="0.08" class="relative z-10 px-2 space-y-3">
                    <div class="flex items-center justify-center gap-3 px-8" aria-hidden="true">
                        <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#E5C98B]/65"></span>
                        <span class="text-[10px] text-[#E5C98B]">&#10022;</span>
                        <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#E5C98B]/65"></span>
                    </div>
                    <p class="emerald-font-judul italic text-[0.98rem] sm:text-[1.04rem] text-[#F2EFE7]/92 leading-relaxed">
                        &ldquo;{{ $undangan->kutipan_ayat }}&rdquo;
                    </p>
                </blockquote>
            @endif
        </div>
    </section>
@endif

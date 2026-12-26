<section data-layout-mempelai="priangan" class="relative bg-white/45 px-4 py-14 overflow-hidden">
    <div class="max-w-md mx-auto space-y-7">
        <div class="text-center space-y-2 px-2">
            <div data-gsap="turun">
                <img src="{{ $asetSunda['siger'] }}" alt="" loading="lazy" decoding="async"
                    class="w-16 mx-auto drop-shadow-[0_6px_14px_rgba(90,30,30,0.28)] animasi-ayun-3d">
            </div>
            <div data-gsap="mekar" class="flex items-center justify-center gap-2.5 pt-0.5">
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C59B43]"></span>
                <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#C59B43]"></span>
                <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#8E6620]">
                    The Bride &amp; Groom
                </p>
                <span aria-hidden="true" class="w-1.5 h-1.5 rotate-45 bg-[#C59B43]"></span>
                <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C59B43]"></span>
            </div>
            <h2 data-gsap="naik" class="font-serif text-[2rem] sm:text-[2.2rem] font-bold leading-tight text-[#5A1E1E]">
                {{ $undangan->teksKustom('judul_mempelai', 'Mempelai Berbahagia') }}
            </h2>
            <p data-gsap="teks" data-gsap-delay="0.06"
                class="text-xs sm:text-[13px] text-[#4A2020]/80 max-w-xs mx-auto leading-relaxed">
                {{ $undangan->teksKustom('pengantar_mempelai', 'Kalayan nyuhunkeun rido sareng rahmat Gusti Nu Maha Suci, sim kuring nyanggakeun pangulem nikah:') }}
            </p>
            <svg data-gsap="garis" viewBox="0 0 280 24" class="w-36 mx-auto pt-1 opacity-80" aria-hidden="true">
                <path d="M12 18 C36 4 68 4 92 14 C112 2 168 2 188 14 C212 4 244 4 268 18" fill="none"
                    stroke="#C59B43" stroke-width="1.8" stroke-linecap="round" />
            </svg>
        </div>

        <article
            class="group relative rounded-[2rem] bg-[#FFFBF4] border-2 border-[#C59B43]/75 shadow-[0_24px_52px_-16px_rgba(74,23,23,0.34)] overflow-hidden kartu-3d">
            <div
                class="relative bg-gradient-to-b from-[#5F2222] via-[#4A1717] to-[#3B1414] px-5 pt-7 pb-11 overflow-hidden">
                <img src="{{ $asetSunda['gapura'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
                    class="pointer-events-none absolute inset-x-0 top-0 w-full h-full object-cover object-top opacity-[0.14] scale-105">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                    style="background: radial-gradient(circle at 50% 45%, rgba(231,200,125,0.24) 0%, rgba(90,30,30,0.08) 48%, rgba(43,14,14,0.62) 100%);">
                </div>

                <svg aria-hidden="true" viewBox="0 0 48 130"
                    class="pointer-events-none absolute top-0 left-3 w-8 opacity-80 ayun-kiri">
                    <path d="M16 0 C14 38 20 80 15 118" stroke="#E7C87D" stroke-width="1" fill="none" />
                    <g fill="#FFFDF8" stroke="#C59B43" stroke-width="0.5">
                        <circle cx="16" cy="18" r="3.4" />
                        <circle cx="15" cy="38" r="3.2" />
                        <circle cx="17" cy="58" r="3.6" />
                        <circle cx="16" cy="78" r="3.2" />
                        <circle cx="15" cy="98" r="3.4" />
                    </g>
                    <path d="M12 115 L15 127 L18 115 Z" fill="#E7C87D" />
                </svg>
                <svg aria-hidden="true" viewBox="0 0 48 130"
                    class="pointer-events-none absolute top-0 right-3 w-8 opacity-80 -scale-x-100 ayun-kanan">
                    <path d="M16 0 C14 38 20 80 15 118" stroke="#E7C87D" stroke-width="1" fill="none" />
                    <g fill="#FFFDF8" stroke="#C59B43" stroke-width="0.5">
                        <circle cx="16" cy="18" r="3.4" />
                        <circle cx="15" cy="38" r="3.2" />
                        <circle cx="17" cy="58" r="3.6" />
                        <circle cx="16" cy="78" r="3.2" />
                        <circle cx="15" cy="98" r="3.4" />
                    </g>
                    <path d="M12 115 L15 127 L18 115 Z" fill="#E7C87D" />
                </svg>

                <div data-gsap="potret"
                    class="relative z-10 mx-auto w-[220px] sm:w-[238px] aspect-[780/1043] flex items-center justify-center">
                    <div
                        class="absolute inset-x-[13.5%] inset-y-[8.5%] rounded-[50%] overflow-hidden bg-[#2E0E0E] shadow-[0_14px_30px_rgba(16,4,4,0.65)]">
                        @if (!$tanpaFoto && $undangan->urlFotoWanita())
                            <div data-gsap-scrub="foto" class="w-full h-full">
                                <img src="{{ $undangan->urlFotoWanita() }}" alt="{{ $undangan->nama_lengkap_wanita }}"
                                    loading="lazy" decoding="async"
                                    class="w-full h-full object-cover object-top scale-[1.03] group-hover:scale-[1.07] transition duration-700">
                            </div>
                            <div aria-hidden="true"
                                class="pointer-events-none absolute inset-0 rounded-[50%] shadow-[inset_0_0_24px_rgba(32,10,10,0.42)]">
                            </div>
                        @else
                            <div
                                class="w-full h-full flex flex-col items-center justify-center gap-1.5 bg-gradient-to-b from-[#6E2C2C] via-[#4E1A1A] to-[#320F0F] text-[#F3E5AB]">
                                <span class="text-[9px] uppercase tracking-[0.3em] text-[#E7C87D]/80">Panganten</span>
                                <span
                                    class="font-serif text-6xl font-bold leading-none drop-shadow">{{ $undangan->inisialWanita() }}</span>
                            </div>
                        @endif
                    </div>

                    <img src="{{ $asetSunda['bingkaiPriangan'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async"
                        class="pointer-events-none relative z-10 w-full h-full object-contain drop-shadow-[0_12px_24px_rgba(20,5,5,0.7)]">
                </div>

                <img src="{{ $asetSunda['bungaDepan'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="bunga-mekar"
                    class="pointer-events-none absolute -bottom-2 inset-x-0 w-full z-20 drop-shadow-[0_-6px_14px_rgba(24,6,6,0.45)]">
            </div>

            <div data-gsap="mekar" class="relative z-30 -mt-4 flex justify-center">
                <span
                    class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#DFC078] via-[#C59B43] to-[#DFC078] px-4 py-1 text-[10px] font-bold uppercase tracking-[0.26em] text-[#3B1414] border border-[#FFF7E2]/70 shadow-[0_8px_20px_-6px_rgba(59,20,20,0.55)]">
                    <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#5A1E1E]"></span>
                    <span>Panganten Istri</span>
                    <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#5A1E1E]"></span>
                </span>
            </div>

            <div class="relative px-6 pt-5 pb-7 text-center space-y-2">
                <span aria-hidden="true"
                    class="pointer-events-none absolute bottom-3 left-3 h-4 w-4 border-b border-l border-[#C59B43]/60 rounded-bl-md"></span>
                <span aria-hidden="true"
                    class="pointer-events-none absolute bottom-3 right-3 h-4 w-4 border-b border-r border-[#C59B43]/60 rounded-br-md"></span>

                <h3 data-gsap="kiri"
                    class="font-kaligrafi text-[2.85rem] sm:text-[3.1rem] leading-[1.06] text-[#5A1E1E]">
                    {{ $undangan->nama_panggilan_wanita }}
                </h3>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="font-serif text-base sm:text-[1.08rem] font-bold tracking-wide text-[#4A2020]">
                    {{ $undangan->nama_lengkap_wanita }}
                </p>

                @if ($undangan->nama_ayah_wanita || $undangan->nama_ibu_wanita)
                    <div class="pt-1.5 space-y-1">
                        <div data-gsap="garis" class="flex items-center justify-center gap-2.5 px-12"
                            aria-hidden="true">
                            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C59B43]/65"></span>
                            <span class="w-1 h-1 rotate-45 bg-[#C59B43]"></span>
                            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C59B43]/65"></span>
                        </div>
                        <p data-gsap="teks"
                            class="text-[10px] font-bold uppercase tracking-[0.24em] text-[#8E6620] pt-1">
                            {{ $undangan->teksKustom('label_wanita', 'Putri Kedua ti') }}
                        </p>
                        <p data-gsap="teks" data-gsap-delay="0.06"
                            class="text-xs sm:text-[13px] font-medium text-[#4A2020]/85 leading-relaxed max-w-xs mx-auto">
                            {{ $undangan->nama_ayah_wanita }} &amp; {{ $undangan->nama_ibu_wanita }}
                        </p>
                    </div>
                @endif

                @if ($instagramWanita !== '')
                    <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-2.5">
                        <a href="https://instagram.com/{{ $instagramWanita }}" target="_blank" rel="noopener"
                            class="sunda-tombol-marun inline-flex items-center gap-1.5 rounded-full px-4 py-1.5 text-[11px] font-semibold tracking-wide transition active:scale-95">
                            <svg class="w-3.5 h-3.5 text-[#E7C87D]" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                            </svg>
                            <span>{{ $instagramWanita }}</span>
                        </a>
                    </div>
                @endif
            </div>
        </article>

        <div class="flex items-center justify-center gap-4 py-1" aria-hidden="true">
            <span data-gsap="garis"
                class="h-px flex-1 max-w-[82px] bg-gradient-to-r from-transparent via-[#C59B43]/70 to-[#C59B43]"></span>
            <div data-gsap="mekar" class="relative w-14 h-14 flex items-center justify-center">
                <span
                    class="absolute -inset-1.5 rounded-full border border-dashed border-[#C59B43]/65 animasi-orbit"></span>
                <div
                    class="w-12 h-12 rounded-full bg-gradient-to-b from-[#6E2C2C] to-[#4A1717] border-2 border-[#E7C87D] shadow-[0_10px_24px_-6px_rgba(90,30,30,0.6)] flex items-center justify-center">
                    <span class="font-kaligrafi text-3xl text-[#F3E5AB] leading-none pt-0.5">&amp;</span>
                </div>
            </div>
            <span data-gsap="garis"
                class="h-px flex-1 max-w-[82px] bg-gradient-to-l from-transparent via-[#C59B43]/70 to-[#C59B43]"></span>
        </div>

        <article
            class="group relative rounded-[2rem] bg-[#FFFBF4] border-2 border-[#C59B43]/75 shadow-[0_24px_52px_-16px_rgba(74,23,23,0.34)] overflow-hidden kartu-3d">
            <div
                class="relative bg-gradient-to-b from-[#5F2222] via-[#4A1717] to-[#3B1414] px-5 pt-7 pb-11 overflow-hidden">
                <img src="{{ $asetSunda['gapura'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async"
                    class="pointer-events-none absolute inset-x-0 top-0 w-full h-full object-cover object-top opacity-[0.14] scale-105">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                    style="background: radial-gradient(circle at 50% 45%, rgba(231,200,125,0.24) 0%, rgba(90,30,30,0.08) 48%, rgba(43,14,14,0.62) 100%);">
                </div>

                <svg aria-hidden="true" viewBox="0 0 48 130"
                    class="pointer-events-none absolute top-0 left-3 w-8 opacity-80 ayun-kiri">
                    <path d="M16 0 C14 38 20 80 15 118" stroke="#E7C87D" stroke-width="1" fill="none" />
                    <g fill="#FFFDF8" stroke="#C59B43" stroke-width="0.5">
                        <circle cx="16" cy="18" r="3.4" />
                        <circle cx="15" cy="38" r="3.2" />
                        <circle cx="17" cy="58" r="3.6" />
                        <circle cx="16" cy="78" r="3.2" />
                        <circle cx="15" cy="98" r="3.4" />
                    </g>
                    <path d="M12 115 L15 127 L18 115 Z" fill="#E7C87D" />
                </svg>
                <svg aria-hidden="true" viewBox="0 0 48 130"
                    class="pointer-events-none absolute top-0 right-3 w-8 opacity-80 -scale-x-100 ayun-kanan">
                    <path d="M16 0 C14 38 20 80 15 118" stroke="#E7C87D" stroke-width="1" fill="none" />
                    <g fill="#FFFDF8" stroke="#C59B43" stroke-width="0.5">
                        <circle cx="16" cy="18" r="3.4" />
                        <circle cx="15" cy="38" r="3.2" />
                        <circle cx="17" cy="58" r="3.6" />
                        <circle cx="16" cy="78" r="3.2" />
                        <circle cx="15" cy="98" r="3.4" />
                    </g>
                    <path d="M12 115 L15 127 L18 115 Z" fill="#E7C87D" />
                </svg>

                <div data-gsap="potret"
                    class="relative z-10 mx-auto w-[220px] sm:w-[238px] aspect-[780/1043] flex items-center justify-center">
                    <div
                        class="absolute inset-x-[13.5%] inset-y-[8.5%] rounded-[50%] overflow-hidden bg-[#2E0E0E] shadow-[0_14px_30px_rgba(16,4,4,0.65)]">
                        @if (!$tanpaFoto && $undangan->urlFotoPria())
                            <div data-gsap-scrub="foto" class="w-full h-full">
                                <img src="{{ $undangan->urlFotoPria() }}" alt="{{ $undangan->nama_lengkap_pria }}"
                                    loading="lazy" decoding="async"
                                    class="w-full h-full object-cover object-top scale-[1.03] group-hover:scale-[1.07] transition duration-700">
                            </div>
                            <div aria-hidden="true"
                                class="pointer-events-none absolute inset-0 rounded-[50%] shadow-[inset_0_0_24px_rgba(32,10,10,0.42)]">
                            </div>
                        @else
                            <div
                                class="w-full h-full flex flex-col items-center justify-center gap-1.5 bg-gradient-to-b from-[#6E2C2C] via-[#4E1A1A] to-[#320F0F] text-[#F3E5AB]">
                                <span class="text-[9px] uppercase tracking-[0.3em] text-[#E7C87D]/80">Panganten</span>
                                <span
                                    class="font-serif text-6xl font-bold leading-none drop-shadow">{{ $undangan->inisialPria() }}</span>
                            </div>
                        @endif
                    </div>

                    <img src="{{ $asetSunda['bingkaiPriangan'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async"
                        class="pointer-events-none relative z-10 w-full h-full object-contain drop-shadow-[0_12px_24px_rgba(20,5,5,0.7)]">
                </div>

                <img src="{{ $asetSunda['bungaDepan'] }}" alt="" aria-hidden="true" loading="lazy"
                    decoding="async" data-gsap="bunga-mekar"
                    class="pointer-events-none absolute -bottom-2 inset-x-0 w-full z-20 drop-shadow-[0_-6px_14px_rgba(24,6,6,0.45)]">
            </div>

            <div data-gsap="mekar" class="relative z-30 -mt-4 flex justify-center">
                <span
                    class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-[#DFC078] via-[#C59B43] to-[#DFC078] px-4 py-1 text-[10px] font-bold uppercase tracking-[0.26em] text-[#3B1414] border border-[#FFF7E2]/70 shadow-[0_8px_20px_-6px_rgba(59,20,20,0.55)]">
                    <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#5A1E1E]"></span>
                    <span>Panganten Pameget</span>
                    <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#5A1E1E]"></span>
                </span>
            </div>

            <div class="relative px-6 pt-5 pb-7 text-center space-y-2">
                <span aria-hidden="true"
                    class="pointer-events-none absolute bottom-3 left-3 h-4 w-4 border-b border-l border-[#C59B43]/60 rounded-bl-md"></span>
                <span aria-hidden="true"
                    class="pointer-events-none absolute bottom-3 right-3 h-4 w-4 border-b border-r border-[#C59B43]/60 rounded-br-md"></span>

                <h3 data-gsap="kanan"
                    class="font-kaligrafi text-[2.85rem] sm:text-[3.1rem] leading-[1.06] text-[#5A1E1E]">
                    {{ $undangan->nama_panggilan_pria }}
                </h3>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="font-serif text-base sm:text-[1.08rem] font-bold tracking-wide text-[#4A2020]">
                    {{ $undangan->nama_lengkap_pria }}
                </p>

                @if ($undangan->nama_ayah_pria || $undangan->nama_ibu_pria)
                    <div class="pt-1.5 space-y-1">
                        <div data-gsap="garis" class="flex items-center justify-center gap-2.5 px-12"
                            aria-hidden="true">
                            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#C59B43]/65"></span>
                            <span class="w-1 h-1 rotate-45 bg-[#C59B43]"></span>
                            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#C59B43]/65"></span>
                        </div>
                        <p data-gsap="teks"
                            class="text-[10px] font-bold uppercase tracking-[0.24em] text-[#8E6620] pt-1">
                            {{ $undangan->teksKustom('label_pria', 'Putra Pertama ti') }}
                        </p>
                        <p data-gsap="teks" data-gsap-delay="0.06"
                            class="text-xs sm:text-[13px] font-medium text-[#4A2020]/85 leading-relaxed max-w-xs mx-auto">
                            {{ $undangan->nama_ayah_pria }} &amp; {{ $undangan->nama_ibu_pria }}
                        </p>
                    </div>
                @endif

                @if ($instagramPria !== '')
                    <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-2.5">
                        <a href="https://instagram.com/{{ $instagramPria }}" target="_blank" rel="noopener"
                            class="sunda-tombol-marun inline-flex items-center gap-1.5 rounded-full px-4 py-1.5 text-[11px] font-semibold tracking-wide transition active:scale-95">
                            <svg class="w-3.5 h-3.5 text-[#E7C87D]" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                            </svg>
                            <span>{{ $instagramPria }}</span>
                        </a>
                    </div>
                @endif
            </div>
        </article>
    </div>
</section>

@if ($fotoGaleriSlideshow->isNotEmpty())
    <div data-slideshow-sunda data-gsap="potret" x-data="slideshowGaleri({ jumlah: {{ $fotoGaleriSlideshow->count() }} })"
        class="relative h-72 w-full overflow-hidden bg-[#5A1E1E]">
        @foreach ($fotoGaleriSlideshow as $idxSlide => $urlSlide)
            <img src="{{ $urlSlide }}"
                alt="Momen Bahagia {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                decoding="async" class="slideshow-sinema-img absolute inset-0 w-full h-full object-cover object-top"
                :class="kelasSlide({{ $idxSlide }})">
        @endforeach
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-[3]"
            style="background: linear-gradient(180deg, rgba(250,244,232,0.34) 0%, rgba(90,30,30,0.42) 55%, #5A1E1E 100%);">
        </div>
    </div>
@endif

@php
    $tampilCountdownSunda = $undangan->fiturAktif('hitung_mundur') && $isoTarget;
    $tampilAcaraSunda = $undangan->fiturAktif('acara') && $undangan->daftarAcara->isNotEmpty();
@endphp

@if ($tampilCountdownSunda)
    {{-- Save The Date: Panggung Marun Kancana Bertransisi Lengkung Sayap Julang Ngapak ke Acara --}}
    <div
        class="relative -mt-px bg-gradient-to-b from-[#5A1E1E] via-[#4D1717] to-[#431313] shadow-[0_-2px_0_0_#5A1E1E] text-[#FAF4E8] overflow-hidden">
        <svg aria-hidden="true" class="pointer-events-none absolute inset-0 w-full h-full opacity-[0.075]"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.88) 12%, rgba(0,0,0,0.92) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.88) 12%, rgba(0,0,0,0.92) 86%, transparent 100%);">
            <defs>
                <pattern id="sunda-priangan-kawung" width="48" height="48" patternUnits="userSpaceOnUse">
                    <circle cx="24" cy="24" r="14" fill="none" stroke="#E7C87D"
                        stroke-width="0.65" />
                    <circle cx="0" cy="0" r="14" fill="none" stroke="#E7C87D"
                        stroke-width="0.55" />
                    <circle cx="48" cy="0" r="14" fill="none" stroke="#E7C87D"
                        stroke-width="0.55" />
                    <circle cx="0" cy="48" r="14" fill="none" stroke="#E7C87D"
                        stroke-width="0.55" />
                    <circle cx="48" cy="48" r="14" fill="none" stroke="#E7C87D"
                        stroke-width="0.55" />
                    <circle cx="24" cy="24" r="2.2" fill="#E7C87D" opacity="0.65" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#sunda-priangan-kawung)" />
        </svg>
        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
            style="background: radial-gradient(ellipse 80% 56% at 50% 44%, rgba(231,200,125,0.14) 0%, transparent 72%);">
        </div>

        <section data-layout-countdown="priangan" x-data="{
                targetMs: new Date(@js($isoTarget)).getTime(),
                hari: '00',
                jam: '00',
                menit: '00',
                detik: '00',
                perbarui() {
                    const selisih = Math.max(0, this.targetMs - Date.now());
                    this.hari = String(Math.floor(selisih / 86400000)).padStart(2, '0');
                    this.jam = String(Math.floor((selisih % 86400000) / 3600000)).padStart(2, '0');
                    this.menit = String(Math.floor((selisih % 3600000) / 60000)).padStart(2, '0');
                    this.detik = String(Math.floor((selisih % 60000) / 1000)).padStart(2, '0');
                },
                init() {
                    this.perbarui();
                    setInterval(() => this.perbarui(), 1000);
                }
            }"
                class="relative z-10 px-6 {{ $tampilAcaraSunda ? 'pt-12 pb-16' : 'py-12' }} text-center overflow-hidden">
                <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                    style="background: radial-gradient(ellipse 74% 56% at 50% 48%, rgba(231,200,125,0.12) 0%, transparent 74%);">
                </div>
                <div class="relative z-10 max-w-md mx-auto space-y-5">
                    <img src="{{ $asetSunda['siger'] }}" alt="" loading="lazy" decoding="async"
                        data-gsap="turun" class="w-14 mx-auto drop-shadow-lg">

                    <div data-gsap="naik" class="space-y-1">
                        <div class="flex items-center justify-center gap-2.5">
                            <span aria-hidden="true"
                                class="h-px w-7 bg-gradient-to-r from-transparent to-[#E7C87D]/80"></span>
                            <p class="text-[9.5px] font-semibold uppercase tracking-[0.34em] text-[#E7C87D]">
                                Ngitung Waktos Bagja
                            </p>
                            <span aria-hidden="true"
                                class="h-px w-7 bg-gradient-to-l from-transparent to-[#E7C87D]/80"></span>
                        </div>
                        <h2
                            class="font-kaligrafi text-[2.25rem] sm:text-[2.5rem] tracking-[0.02em] text-[#FAF4E8] leading-tight">
                            {{ $undangan->teksKustom('judul_hitung_mundur', 'Save The Date') }}</h2>
                    </div>

                    {{-- Ronce Medali Lingkaran Priangan Beruntai Garis Emas --}}
                    <div class="relative pt-2 panggung-3d">
                        <span aria-hidden="true" data-gsap="garis"
                            class="pointer-events-none absolute left-4 right-4 top-1/2 -translate-y-1/2 h-px bg-gradient-to-r from-transparent via-[#E7C87D]/65 to-transparent"></span>

                        <div class="relative z-10 grid grid-cols-4 gap-2 sm:gap-3">
                            @foreach (['hari' => 'Hari', 'jam' => 'Jam', 'menit' => 'Menit', 'detik' => 'Detik'] as $var => $label)
                                <div data-gsap="mekar"
                                    data-gsap-delay="{{ number_format($loop->index * 0.07, 2, '.', '') }}"
                                    class="relative aspect-square rounded-full bg-gradient-to-b from-[#6B2626] via-[#4A1717] to-[#320E0E] border-2 border-[#E7C87D]/90 shadow-[0_14px_28px_-10px_rgba(20,5,5,0.75)] flex flex-col items-center justify-center p-1">
                                    <span aria-hidden="true"
                                        class="pointer-events-none absolute inset-1 rounded-full border border-dashed border-[#F3E5AB]/40"></span>
                                    <span aria-hidden="true"
                                        class="pointer-events-none absolute -top-1 left-1/2 -translate-x-1/2 h-2 w-2 rotate-45 bg-[#E7C87D] border border-[#3B1414]"></span>

                                    <div class="relative z-10 font-serif text-xl sm:text-2xl font-bold leading-none text-[#FFFDF8] tabular-nums"
                                        x-text="{{ $var }}"
                                        x-effect="if ({{ $var }}) { $el.classList.remove('angka-flip-3d'); void $el.offsetWidth; $el.classList.add('angka-flip-3d'); }">
                                        00</div>
                                    <div
                                        class="relative z-10 mt-1 text-[8.5px] sm:text-[9px] uppercase tracking-[0.2em] font-semibold text-[#E7C87D]">
                                        {{ $label }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <p data-gsap="teks" class="text-xs text-[#FAF4E8]/85 max-w-xs mx-auto leading-relaxed pt-1">
                        {{ $undangan->teksKustom('pengantar_hitung_mundur', 'Merupakan kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.') }}
                    </p>

                    @if ($googleCalUrl)
                        <div data-gsap="mekar" data-gsap-delay="0.06" class="pt-1">
                            <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
                                class="sunda-tombol-emas inline-flex items-center gap-2 rounded-full px-7 py-2.5 text-xs sm:text-sm font-semibold transition">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <rect width="18" height="18" x="3" y="4" rx="2" />
                                    <line x1="16" x2="16" y1="2" y2="6" />
                                    <line x1="8" x2="8" y1="2" y2="6" />
                                    <line x1="3" x2="21" y1="10" y2="10" />
                                </svg>
                                <span>Simpan ke Kalender</span>
                            </a>
                        </div>
                    @endif
                </div>
            </section>

        @if ($tampilAcaraSunda)
            {{-- Transisi Sayap Julang Ngapak Cekung Lebar Berlis Emas Kancana --}}
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-20 leading-none">
                <svg viewBox="0 0 480 46" preserveAspectRatio="none" class="block w-full h-10 sm:h-11">
                    <path d="M0 46 L0 12 Q120 42 240 22 Q360 42 480 12 L480 46 Z" fill="#FAF4E8" />
                    <path d="M0 12 Q120 42 240 22 Q360 42 480 12" fill="none" stroke="#C59B43" stroke-width="2" />
                    <path d="M0 7 Q120 37 240 17 Q360 37 480 7" fill="none" stroke="#F3E5AB" stroke-width="0.9" opacity="0.6" />
                    <polygon points="240,14 246,20 240,26 234,20" fill="#5A1E1E" stroke="#F3E5AB" stroke-width="1.3" />
                </svg>
            </div>
        @endif
    </div>
@endif

@if ($tampilAcaraSunda)
    {{-- Rangkaian Acara: Paviliun Julang Ngapak di Atas Panggung Gading Priangan --}}
    <section data-layout-acara="priangan"
        class="relative -mt-px bg-gradient-to-b from-[#FAF4E8] via-[#F5ECDB] to-[#EDE1CA] border-b border-[#C59B43]/50 px-4 pt-9 pb-14 text-[#4A2020] overflow-hidden">
        <svg aria-hidden="true" class="pointer-events-none absolute inset-0 w-full h-full opacity-[0.08]"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 10%, rgba(0,0,0,0.92) 90%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 10%, rgba(0,0,0,0.92) 90%, transparent 100%);">
            <defs>
                <pattern id="sunda-acara-kawung" width="52" height="52" patternUnits="userSpaceOnUse">
                    <path d="M26 0 L52 26 L26 52 L0 26 Z" fill="none" stroke="#B58931" stroke-width="0.65" opacity="0.55" />
                    <circle cx="26" cy="26" r="15" fill="none" stroke="#9A6B22" stroke-width="0.95" />
                    <circle cx="0" cy="0" r="15" fill="none" stroke="#9A6B22" stroke-width="0.85" />
                    <circle cx="52" cy="0" r="15" fill="none" stroke="#9A6B22" stroke-width="0.85" />
                    <circle cx="0" cy="52" r="15" fill="none" stroke="#9A6B22" stroke-width="0.85" />
                    <circle cx="52" cy="52" r="15" fill="none" stroke="#9A6B22" stroke-width="0.85" />
                    <polygon points="26,22 30,26 26,30 22,26" fill="#8B3030" opacity="0.55" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#sunda-acara-kawung)" />
        </svg>
        <img src="{{ $asetSunda['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-3 left-3 w-16 opacity-40">
        <img src="{{ $asetSunda['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-3 right-3 w-16 -scale-x-100 opacity-40">

        <div class="relative z-10 max-w-[404px] mx-auto space-y-7">
            <div class="text-center space-y-2">
                @if (!$tampilCountdownSunda)
                    <div data-gsap="turun" class="flex justify-center">
                        <img src="{{ $asetSunda['siger'] }}" alt="" aria-hidden="true" loading="lazy"
                            decoding="async" class="w-16 drop-shadow-[0_6px_16px_rgba(74,23,23,0.22)]">
                    </div>
                @endif

                <div data-gsap="turun" class="flex items-center justify-center gap-2.5">
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-r from-transparent to-[#C59B43]"></span>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.34em] text-[#8E6620]">
                        Waktos &amp; Tempat
                    </p>
                    <span aria-hidden="true" class="h-px w-8 bg-gradient-to-l from-transparent to-[#C59B43]"></span>
                </div>
                <h2 data-gsap="naik"
                    class="font-kaligrafi text-[2.3rem] sm:text-[2.55rem] tracking-[0.02em] leading-tight text-[#5A1E1E]">
                    {{ $undangan->teksKustom('judul_acara', 'Rangkaian Acara') }}
                </h2>
                <div data-gsap="garis" aria-hidden="true" class="flex justify-center">
                    <img src="{{ $asetSunda['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                        class="w-36 sm:w-40 opacity-85">
                </div>
            </div>

                    <div class="space-y-8">
                        @foreach ($undangan->daftarAcara as $acara)
                            @php
                                $nomorProsesi = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                                $bulanAcara = $acara->tanggal_acara->locale('id')->translatedFormat('F');
                            @endphp

                            <article data-gsap="kartu"
                                class="relative pt-1 drop-shadow-[0_18px_30px_rgba(74,23,23,0.22)]">
                                {{-- Atap Julang Ngapak Khas Priangan Berlis Emas Kancana --}}
                                <div class="relative z-20 leading-none">
                                    <svg aria-hidden="true" viewBox="0 0 400 62" preserveAspectRatio="none"
                                        class="block w-full h-14 sm:h-[60px]">
                                        <defs>
                                            <linearGradient id="julangRoof{{ $loop->index }}" x1="0"
                                                y1="0" x2="0" y2="62"
                                                gradientUnits="userSpaceOnUse">
                                                <stop offset="0%" stop-color="#2D0C0C" />
                                                <stop offset="55%" stop-color="#4A1717" />
                                                <stop offset="100%" stop-color="#320D0D" />
                                            </linearGradient>
                                        </defs>
                                        {{-- Siluet Lengkung Sayap Julang Ngapak --}}
                                        <path d="M 4,60 C 66,53 130,36 200,8 C 270,36 334,53 396,60 Z"
                                            fill="url(#julangRoof{{ $loop->index }})" stroke="#E7C87D"
                                            stroke-width="1.6" />
                                        <path d="M 24,56 C 78,49 136,35 200,14 C 264,35 322,49 376,56" fill="none"
                                            stroke="#F3E5AB" stroke-width="0.8" opacity="0.45" />
                                        {{-- Mustaka Belah Ketupat Emas di Puncak Bubungan --}}
                                        <polygon points="200,2 206,8 200,14 194,8" fill="#E7C87D" stroke="#2D0C0C"
                                            stroke-width="1" />
                                        <line x1="2" y1="60" x2="398" y2="60"
                                            stroke="#E7C87D" stroke-width="2" />
                                    </svg>

                                    {{-- Label Prosesi di Fasia Atap Julang Ngapak --}}
                                    <div
                                        class="pointer-events-none absolute inset-x-0 bottom-2 flex items-center justify-center gap-2">
                                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E7C87D]"></span>
                                        <span class="text-[9px] font-bold uppercase tracking-[0.32em] text-[#F3E5AB]">
                                            Prosesi {{ $nomorProsesi }}
                                        </span>
                                        <span aria-hidden="true" class="h-1 w-1 rotate-45 bg-[#E7C87D]"></span>
                                    </div>
                                </div>

                                {{-- Badan Paviliun Gading Bersih Berbingkai Emas --}}
                                <div
                                    class="relative z-10 mx-1.5 rounded-b-[24px] border-x-2 border-b-2 border-[#E7C87D]/90 bg-[#FFFBF4] text-[#4A2020] overflow-hidden">
                                    {{-- Latar Samar Gapura + Veil Gading Bersih --}}
                                    <img src="{{ $asetSunda['gapura'] }}" alt="" aria-hidden="true"
                                        loading="lazy" decoding="async"
                                        class="pointer-events-none absolute inset-0 w-full h-full object-cover object-bottom opacity-[0.12]">
                                    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                        style="background: linear-gradient(180deg, rgba(255,251,244,0.93) 0%, rgba(255,250,244,0.78) 55%, rgba(248,239,224,0.92) 100%);">
                                    </div>

                                    {{-- Garis Pilar Tipis Kiri & Kanan --}}
                                    <span aria-hidden="true"
                                        class="pointer-events-none absolute inset-y-2 left-2.5 w-px bg-gradient-to-b from-[#C59B43]/60 via-[#C59B43]/20 to-[#C59B43]/60"></span>
                                    <span aria-hidden="true"
                                        class="pointer-events-none absolute inset-y-2 right-2.5 w-px bg-gradient-to-b from-[#C59B43]/60 via-[#C59B43]/20 to-[#C59B43]/60"></span>

                                    <div class="relative z-10 px-5 sm:px-6 pt-5 pb-6 text-center space-y-5">
                                        {{-- Judul Acara Kaligrafi Marun --}}
                                        <h3 data-gsap="mekar" data-gsap-delay="0.06"
                                            class="font-kaligrafi text-[2.2rem] sm:text-[2.45rem] leading-[1.14] text-[#5A1E1E]">
                                            {{ $acara->nama_acara }}
                                        </h3>

                                        {{-- Pita Medali Tanggal & Waktos (Gaya Tiket Kancana Bertakik Halus) --}}
                                        <div
                                            class="relative rounded-2xl bg-gradient-to-r from-[#4A1717] via-[#5E2020] to-[#4A1717] border border-[#E7C87D]/75 px-3 py-3.5 text-[#FAF4E8] shadow-[0_12px_26px_-10px_rgba(59,18,18,0.55)]">
                                            {{-- Takik Setengah Lingkaran Kiri & Kanan --}}
                                            <span aria-hidden="true"
                                                class="pointer-events-none absolute top-1/2 -left-2 -translate-y-1/2 h-4 w-4 rounded-full bg-[#FFFBF4] border-r border-[#E7C87D]/75"></span>
                                            <span aria-hidden="true"
                                                class="pointer-events-none absolute top-1/2 -right-2 -translate-y-1/2 h-4 w-4 rounded-full bg-[#FFFBF4] border-l border-[#E7C87D]/75"></span>

                                            <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-2.5 px-1.5">
                                                {{-- Kiri: Hari & Bulan Tahun --}}
                                                <div data-gsap="kiri" class="text-right leading-tight space-y-0.5">
                                                    <p
                                                        class="text-[8.5px] font-bold uppercase tracking-[0.22em] text-[#E7C87D]">
                                                        {{ $acara->tanggal_acara->locale('id')->translatedFormat('l') }}
                                                    </p>
                                                    <p
                                                        class="font-serif text-[11px] sm:text-xs font-semibold uppercase tracking-[0.1em] text-[#FAF4E8]">
                                                        {{ $bulanAcara }}
                                                    </p>
                                                    <p
                                                        class="text-[10px] font-semibold tracking-[0.2em] text-[#F3E5AB]/85">
                                                        {{ $acara->tanggal_acara->format('Y') }}
                                                    </p>
                                                </div>

                                                {{-- Tengah: Medali Angka Tanggal Gading-Emas --}}
                                                <div data-gsap="mekar"
                                                    class="flex h-13 w-13 shrink-0 items-center justify-center rounded-full bg-[#FFFBF4] border-2 border-[#E7C87D] text-[#5A1E1E] shadow-inner">
                                                    <span
                                                        class="font-serif text-[1.45rem] font-bold leading-none tabular-nums">
                                                        {{ $acara->tanggal_acara->format('d') }}
                                                    </span>
                                                </div>

                                                {{-- Kanan: Waktos & Zona Waktu --}}
                                                <div data-gsap="kanan" class="text-left leading-tight space-y-0.5">
                                                    <p
                                                        class="text-[8.5px] font-bold uppercase tracking-[0.22em] text-[#E7C87D]">
                                                        Waktos
                                                    </p>
                                                    <p
                                                        class="text-[11px] sm:text-xs font-bold text-[#FAF4E8] tabular-nums">
                                                        {{ \Illuminate\Support\Str::substr($acara->waktu_mulai, 0, 5) }}
                                                        @if ($acara->waktu_selesai)
                                                            &ndash;
                                                            {{ \Illuminate\Support\Str::substr($acara->waktu_selesai, 0, 5) }}
                                                        @else
                                                            &ndash; Selesai
                                                        @endif
                                                    </p>
                                                    <p
                                                        class="text-[9.5px] font-semibold uppercase tracking-[0.2em] text-[#F3E5AB]/85">
                                                        {{ $acara->zona_waktu }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Lokasi Clean --}}
                                        <div class="px-2 space-y-1.5">
                                            <div class="inline-flex items-center gap-1.5 text-[#8E6620]">
                                                <span
                                                    class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-[#FAF2E3] border border-[#C59B43]/50">
                                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24"
                                                        fill="currentColor" aria-hidden="true">
                                                        <path
                                                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                                    </svg>
                                                </span>
                                                <span
                                                    class="text-[9px] font-bold uppercase tracking-[0.24em]">Tempat</span>
                                            </div>
                                            <p data-gsap="naik"
                                                class="font-serif text-[1.06rem] sm:text-[1.12rem] font-bold text-[#5A1E1E] leading-snug">
                                                {{ $acara->nama_tempat }}
                                            </p>
                                            <p data-gsap="teks" data-gsap-delay="0.06"
                                                class="text-xs text-[#4A2020]/75 leading-relaxed max-w-[268px] mx-auto">
                                                {{ $acara->alamat_lengkap }}
                                            </p>
                                        </div>

                                        {{-- Tombol Maps Marun Kancana --}}
                                        @if ($acara->link_maps)
                                            <div data-gsap="mekar" data-gsap-delay="0.08" class="pt-0.5">
                                                <a href="{{ $acara->link_maps }}" target="_blank" rel="noopener"
                                                    class="sunda-tombol-marun inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-semibold tracking-wide transition active:scale-95 shadow-sm">
                                                    <svg class="w-3.5 h-3.5 shrink-0 text-[#E7C87D]"
                                                        viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                        <path
                                                            d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7Zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5Z" />
                                                    </svg>
                                                    <span>Buka Google Maps</span>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Umpak Plinth Emas Halus di Kaki Kartu --}}
                                <div aria-hidden="true"
                                    class="mx-8 h-2 rounded-b-xl bg-gradient-to-r from-[#381010] via-[#C59B43] to-[#381010] border-x border-b border-[#E7C87D]/65">
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
@endif

@if ($adaDressCode || (!empty($live['aktif']) && !empty($live['link'])))
    <section class="relative py-12 px-5 space-y-6">
        @if ($adaDressCode)
            <div data-section-dress-code="priangan" data-gsap="kartu"
                class="relative max-w-md mx-auto rounded-[22px] border-[3px] border-[#C59B43] bg-[#FFFBF4]/95 px-6 py-9 text-center text-[#4A2020] shadow-xl space-y-4 overflow-hidden kartu-3d">
                <div class="pointer-events-none absolute top-3 left-3 h-4 w-4 border-t border-l border-[#C59B43]/60">
                </div>
                <div class="pointer-events-none absolute top-3 right-3 h-4 w-4 border-t border-r border-[#C59B43]/60">
                </div>
                <div
                    class="pointer-events-none absolute bottom-3 left-3 h-4 w-4 border-b border-l border-[#C59B43]/60">
                </div>
                <div
                    class="pointer-events-none absolute bottom-3 right-3 h-4 w-4 border-b border-r border-[#C59B43]/60">
                </div>

                <h3 data-gsap="turun" class="relative font-kaligrafi text-[1.9rem] sm:text-[2.1rem] text-[#5A1E1E]">
                    Dress Code</h3>
                @if ($dressCodeCatatan !== '')
                    <p data-gsap="teks" data-gsap-delay="0.06"
                        class="relative text-xs sm:text-sm text-[#4A2020]/80 leading-relaxed">{{ $dressCodeCatatan }}
                    </p>
                @endif
                @if (!empty($dressCodeWarna))
                    <div class="relative flex flex-wrap items-center justify-center gap-3 pt-1">
                        @foreach ($dressCodeWarna as $hex)
                            <div data-gsap="mekar"
                                data-gsap-delay="{{ number_format($loop->index * 0.06, 2, '.', '') }}">
                                <span
                                    class="block h-11 w-11 rounded-full ring-2 ring-white shadow-[0_6px_14px_rgba(74,23,23,0.24)] border border-[#C59B43]/60"
                                    style="background-color: {{ $hex }};"
                                    title="{{ $hex }}"></span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($live['aktif']) && !empty($live['link']))
            <div data-gsap="kartu"
                class="relative max-w-md mx-auto rounded-[22px] border-[3px] border-[#C59B43] bg-[#FFFBF4]/95 px-6 py-9 text-center text-[#4A2020] shadow-xl space-y-3 overflow-hidden kartu-3d">
                <div class="pointer-events-none absolute top-3 left-3 h-4 w-4 border-t border-l border-[#C59B43]/60">
                </div>
                <div class="pointer-events-none absolute top-3 right-3 h-4 w-4 border-t border-r border-[#C59B43]/60">
                </div>
                <div
                    class="pointer-events-none absolute bottom-3 left-3 h-4 w-4 border-b border-l border-[#C59B43]/60">
                </div>
                <div
                    class="pointer-events-none absolute bottom-3 right-3 h-4 w-4 border-b border-r border-[#C59B43]/60">
                </div>

                <h3 data-gsap="turun" class="relative font-kaligrafi text-[1.9rem] sm:text-[2.1rem] text-[#5A1E1E]">
                    Live Streaming</h3>
                <p data-gsap="teks" data-gsap-delay="0.06"
                    class="relative text-xs sm:text-sm text-[#4A2020]/80 leading-relaxed max-w-xs mx-auto">
                    Bagi kerabat yang berhalangan hadir secara langsung, silakan menyaksikan momen bahagia kami via
                    {{ $live['platform'] ?? 'Online' }}.
                </p>
                <div data-gsap="mekar" data-gsap-delay="0.08" class="relative pt-1">
                    <a href="{{ $live['link'] }}" target="_blank" rel="noopener"
                        class="sunda-tombol-marun inline-flex items-center gap-2 rounded-full px-6 py-2.5 text-xs font-semibold tracking-wide transition active:scale-95">
                        <svg class="w-4 h-4 shrink-0 text-[#E7C87D]" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="m16 13 5.223 3.482a.5.5 0 0 0 .777-.416V7.87a.5.5 0 0 0-.752-.432L16 10.5" />
                            <rect x="2" y="6" width="14" height="12" rx="2" />
                        </svg>
                        <span>Gabung Live Streaming</span>
                    </a>
                </div>
            </div>
        @endif
    </section>
@endif

@if ($undangan->fiturAktif('cerita_cinta') && !empty($ceritaList))
    <section data-layout-cerita="priangan"
        class="relative bg-[#FAF4E8] border-t border-[#C59B43]/55 px-4 pt-14 pb-20 overflow-hidden">
        {{-- Tekstur Kawung Priangan Halus & Aksen Sudut Ukiran Emas --}}
        <svg aria-hidden="true" class="pointer-events-none absolute inset-0 w-full h-full opacity-[0.08]"
            style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 14%, rgba(0,0,0,0.92) 86%, transparent 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.92) 14%, rgba(0,0,0,0.92) 86%, transparent 100%);">
            <defs>
                <pattern id="sunda-cerita-kawung" width="48" height="48" patternUnits="userSpaceOnUse">
                    <circle cx="24" cy="24" r="14" fill="none" stroke="#B58931"
                        stroke-width="0.65" />
                    <circle cx="0" cy="0" r="14" fill="none" stroke="#B58931"
                        stroke-width="0.55" />
                    <circle cx="48" cy="0" r="14" fill="none" stroke="#B58931"
                        stroke-width="0.55" />
                    <circle cx="0" cy="48" r="14" fill="none" stroke="#B58931"
                        stroke-width="0.55" />
                    <circle cx="48" cy="48" r="14" fill="none" stroke="#B58931"
                        stroke-width="0.55" />
                    <circle cx="24" cy="24" r="2.2" fill="#B58931" opacity="0.6" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#sunda-cerita-kawung)" />
        </svg>
        <img src="{{ $asetSunda['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-3 left-3 w-16 sm:w-20 opacity-45">
        <img src="{{ $asetSunda['sudutEmas'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="pointer-events-none absolute top-3 right-3 w-16 sm:w-20 -scale-x-100 opacity-45">

        <div class="relative z-10 max-w-md mx-auto">
            <div data-scroll-scrub class="text-center mb-6 overflow-hidden space-y-2 py-1">
                <div data-gsap="turun">
                    <img src="{{ $asetSunda['siger'] }}" alt="" aria-hidden="true" loading="lazy"
                        decoding="async" class="w-12 mx-auto opacity-95 drop-shadow-sm animasi-ayun-3d">
                </div>
                <div data-gsap="kiri">
                    <div class="scroll-scrub-kiri flex items-center justify-center gap-2.5">
                        <span aria-hidden="true"
                            class="h-px w-8 bg-gradient-to-r from-transparent to-[#C59B43]"></span>
                        <p class="text-[10px] font-bold uppercase tracking-[0.34em] text-[#8E6620]">
                            {{ $undangan->teksKustom('judul_cerita', 'Lalakon Tresna') }}
                        </p>
                        <span aria-hidden="true"
                            class="h-px w-8 bg-gradient-to-l from-transparent to-[#C59B43]"></span>
                    </div>
                </div>
                <div data-gsap="kanan" data-gsap-delay="0.06">
                    <h2
                        class="scroll-scrub-kanan font-kaligrafi text-[2.35rem] sm:text-[2.6rem] leading-tight text-[#5A1E1E]">
                        {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}
                    </h2>
                </div>
                <div data-gsap="garis" aria-hidden="true" class="flex justify-center">
                    <img src="{{ $asetSunda['ukiranPembatas'] }}" alt="" loading="lazy" decoding="async"
                        class="w-36 sm:w-40 opacity-80">
                </div>
            </div>

            <div data-alur-cerita class="relative pt-2 pb-4">
                <svg data-alur-svg aria-hidden="true" preserveAspectRatio="none"
                    class="pointer-events-none absolute inset-0 w-full h-full z-0 overflow-visible">
                    <defs>
                        <linearGradient id="alurEmasSunda" x1="0%" y1="0%" x2="0%"
                            y2="100%">
                            <stop offset="0%" stop-color="#E7C87D" />
                            <stop offset="35%" stop-color="#C59B43" />
                            <stop offset="70%" stop-color="#8B3030" />
                            <stop offset="100%" stop-color="#C59B43" />
                        </linearGradient>
                    </defs>
                    <path data-alur-jejak fill="none" stroke="#C59B43" stroke-opacity="0.34" stroke-width="2"
                        stroke-dasharray="5 7" stroke-linecap="round" />
                    <path data-alur-pendar fill="none" stroke="#E7C87D" stroke-opacity="0.38" stroke-width="7"
                        stroke-linecap="round" />
                    <path data-alur-garis fill="none" stroke="url(#alurEmasSunda)" stroke-width="2.75"
                        stroke-linecap="round" />
                </svg>

                <div data-alur-penanda aria-hidden="true"
                    class="pointer-events-none absolute top-0 left-0 z-30 -translate-x-1/2 -translate-y-1/2 flex h-5 w-5 items-center justify-center opacity-0 transition-opacity duration-300">
                    <span class="alur-penanda-cincin absolute inset-0 rounded-full bg-[#E7C87D]/70"></span>
                    <span
                        class="relative h-3 w-3 rotate-45 rounded-[2px] bg-[#FFF8DF] border-2 border-[#B58931] shadow-[0_0_16px_rgba(231,200,125,0.95)]"></span>
                </div>

                <div class="relative z-10 flex justify-center mb-10">
                    <span data-alur-mulai aria-hidden="true"
                        class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#5A1E1E] border-2 border-[#E7C87D] shadow-[0_0_0_5px_rgba(197,155,67,0.2)]">
                        <span class="h-1.5 w-1.5 rotate-45 bg-[#FAF4E8]"></span>
                    </span>
                </div>

                <div class="relative z-10 space-y-12">
                    @foreach ($ceritaList as $idx => $cerita)
                        @php
                            $urlFotoBab =
                                !$tanpaFoto && !empty($cerita['foto'])
                                    ? \App\Support\MediaPublik::url((string) $cerita['foto'])
                                    : null;
                            $nomorBab = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                            $sisiKiri = $idx % 2 === 0;
                        @endphp

                        <div data-alur-bab class="relative {{ $sisiKiri ? 'pl-11 sm:pl-12' : 'pr-11 sm:pr-12' }}">
                            <div data-alur-titik aria-hidden="true"
                                class="alur-titik absolute top-10 {{ $sisiKiri ? 'left-0' : 'right-0' }} z-20 flex h-8 w-8 items-center justify-center rounded-full bg-[#FFFBF4] border-2 border-[#C59B43]/75 text-[10.5px] font-serif font-bold text-[#8E6620] shadow-md">
                                {{ $nomorBab }}
                            </div>
                            <span aria-hidden="true"
                                class="pointer-events-none absolute top-[55px] {{ $sisiKiri ? 'left-8 bg-gradient-to-r' : 'right-8 bg-gradient-to-l' }} z-10 h-[1.5px] w-3 sm:w-4 from-[#C59B43]/80 to-[#C59B43]/25"></span>

                            <article data-alur-kartu
                                class="alur-kartu group relative rounded-[1.75rem] bg-[#FFFBF4] border border-[#C59B43]/60 shadow-[0_16px_38px_-14px_rgba(74,23,23,0.18)] overflow-hidden kartu-3d">
                                @if ($urlFotoBab)
                                    <div data-gsap="potret"
                                        class="relative overflow-hidden bg-[#3B1414] border-b border-[#C59B43]/55">
                                        <div data-gsap-scrub="foto" class="w-full">
                                            <img src="{{ $urlFotoBab }}"
                                                alt="{{ $cerita['judul'] ?? 'Cerita Cinta' }}" loading="lazy"
                                                decoding="async"
                                                class="w-full aspect-[16/10] object-cover object-[50%_22%] group-hover:scale-105 transition duration-700">
                                        </div>
                                        <div aria-hidden="true" class="pointer-events-none absolute inset-0"
                                            style="background: linear-gradient(180deg, rgba(43,14,14,0.12) 0%, rgba(43,14,14,0) 42%, rgba(59,20,20,0.72) 100%);">
                                        </div>

                                        @if (!empty($cerita['tanggal']))
                                            <span
                                                class="absolute top-3 {{ $sisiKiri ? 'right-3.5' : 'left-3.5' }} rounded-full bg-[#FAF4E8]/92 backdrop-blur-sm border border-[#C59B43]/65 px-2.5 py-0.5 text-[9.5px] font-bold tracking-wide text-[#5A1E1E] shadow-sm">
                                                {{ $cerita['tanggal'] }}
                                            </span>
                                        @endif

                                        <span
                                            class="absolute bottom-2.5 {{ $sisiKiri ? 'left-3.5' : 'right-3.5' }} inline-flex items-center gap-1.5 rounded-full bg-[#3B1414]/80 backdrop-blur-sm border border-[#E7C87D]/60 px-2.5 py-0.5 text-[9.5px] font-bold uppercase tracking-[0.2em] text-[#F3E5AB]">
                                            <span aria-hidden="true" class="w-1 h-1 rotate-45 bg-[#E7C87D]"></span>
                                            <span>Bab {{ $idx + 1 }}</span>
                                        </span>
                                    </div>
                                @else
                                    <div
                                        class="relative flex items-center justify-between gap-2 bg-gradient-to-r from-[#602121] via-[#5A1E1E] to-[#4A1717] px-5 py-3 border-b border-[#C59B43]/65">
                                        <span data-gsap="kiri"
                                            class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[0.24em] text-[#E7C87D]">
                                            <span aria-hidden="true"
                                                class="w-1.5 h-1.5 rotate-45 bg-[#E7C87D]"></span>
                                            <span>Bab {{ $idx + 1 }}</span>
                                        </span>
                                        @if (!empty($cerita['tanggal']))
                                            <span data-gsap="kanan"
                                                class="rounded-full border border-[#E7C87D]/60 bg-[#3B1414]/70 px-2.5 py-0.5 text-[9.5px] font-semibold text-[#F3E5AB]">
                                                {{ $cerita['tanggal'] }}
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                <div
                                    class="relative px-5 pt-5 pb-6 {{ $sisiKiri ? 'text-left' : 'text-right' }} space-y-2.5">
                                    <span aria-hidden="true"
                                        class="pointer-events-none absolute bottom-2.5 {{ $sisiKiri ? 'right-2.5 border-b border-r rounded-br-sm' : 'left-2.5 border-b border-l rounded-bl-sm' }} h-3.5 w-3.5 border-[#C59B43]/55"></span>

                                    <h3 data-gsap="{{ $sisiKiri ? 'kiri' : 'kanan' }}"
                                        class="font-serif text-[1.15rem] sm:text-xl font-bold text-[#5A1E1E] leading-snug">
                                        {{ $cerita['judul'] ?? '' }}
                                    </h3>

                                    <div data-gsap="garis" aria-hidden="true"
                                        class="h-[1.5px] w-12 {{ $sisiKiri ? 'bg-gradient-to-r from-[#C59B43] to-transparent' : 'ml-auto bg-gradient-to-l from-[#C59B43] to-transparent' }}">
                                    </div>

                                    <p data-gsap="teks" data-gsap-delay="0.06"
                                        class="text-xs sm:text-[13.5px] text-[#4A2020]/82 leading-relaxed">
                                        {{ $cerita['cerita'] ?? '' }}
                                    </p>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="relative z-10 mt-10 flex flex-col items-center gap-2">
                    <div data-alur-akhir aria-hidden="true"
                        class="alur-akhir flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-b from-[#6E2C2C] to-[#4A1717] border-2 border-[#E7C87D] text-[#FAF4E8] shadow-md">
                        <svg class="w-4 h-4 text-[#E7C87D]" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </div>
                    <p class="text-[9.5px] font-bold uppercase tracking-[0.28em] text-[#8E6620]">
                        Menuju Hari Bahagia
                    </p>
                </div>
            </div>
        </div>

        @if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
            <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 z-20 leading-none">
                <svg viewBox="0 0 480 38" preserveAspectRatio="none" class="block w-full h-8 sm:h-9">
                    <path d="M0 38 L0 28 Q120 28 180 15 Q240 2 300 15 Q360 28 480 28 L480 38 Z" fill="#3B1414" />
                    <path d="M0 28 Q120 28 180 15 Q240 2 300 15 Q360 28 480 28" fill="none" stroke="#C59B43"
                        stroke-width="1.8" />
                    <path d="M0 23 Q120 23 180 10 Q240 -2 300 10 Q360 23 480 23" fill="none" stroke="#E7C87D"
                        stroke-width="0.9" opacity="0.55" />
                </svg>
            </div>
        @endif
    </section>
@endif

@if (!$tanpaFoto && $undangan->fiturAktif('galeri') && $undangan->daftarGaleri->isNotEmpty())
    <section data-layout-galeri="priangan"
        class="relative -mt-px bg-[#3B1414] shadow-[0_0_0_2px_#3B1414] py-14 px-5 text-white overflow-hidden">
        <div data-scroll-scrub class="text-center mb-6 overflow-hidden space-y-2">
            <div data-gsap="kiri">
                <h2 class="scroll-scrub-kiri font-kaligrafi text-5xl text-white leading-tight">
                    {{ $undangan->teksKustom('judul_galeri', 'Our Gallery') }}</h2>
            </div>
            <div data-gsap="kanan" data-gsap-delay="0.06">
                <div
                    class="scroll-scrub-kanan flex items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E7C87D]">
                    <span class="h-px w-10 bg-[#E7C87D]/60"></span>
                    <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                    <span class="h-px w-10 bg-[#E7C87D]/60"></span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 items-stretch gap-3">
            @foreach ($undangan->daftarGaleri as $galeri)
                @php
                    $kelasTile = \App\Support\DataTemaUndangan::kelasGridGaleri($loop->index, $loop->count, 'keraton');
                @endphp
                <button type="button" @click="bukaGaleri(@js($galeri->urlFoto()), @js($galeri->keterangan))"
                    data-gsap="potret" data-gsap-delay="{{ number_format(($loop->index % 3) * 0.06, 2, '.', '') }}"
                    class="group relative overflow-hidden border border-[#E7C87D]/55 bg-[#2B0E0E] shadow-xl cursor-pointer kartu-3d {{ $kelasTile }}">
                    <img src="{{ $galeri->urlFoto() }}" alt="{{ $galeri->keterangan ?? 'Galeri Foto' }}"
                        loading="lazy" decoding="async"
                        class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-700">
                    @if ($galeri->keterangan)
                        <span
                            class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#2B0E0E]/90 via-[#2B0E0E]/35 to-transparent px-3 py-2 text-left text-[10.5px] font-medium text-[#FAF4E8] opacity-0 group-hover:opacity-100 transition duration-300">
                            {{ $galeri->keterangan }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>

        <div data-gsap="garis"
            class="mt-7 flex flex-col items-center justify-center gap-3 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E7C87D]/85">
            <div class="flex items-center justify-center gap-3">
                <span class="h-px w-10 bg-[#E7C87D]/50"></span>
                <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                <span class="h-px w-10 bg-[#E7C87D]/50"></span>
            </div>
            <img src="{{ $asetSunda['ukiranPembatas'] }}" alt="" aria-hidden="true" loading="lazy"
                decoding="async" class="w-44 sm:w-52 opacity-80">
        </div>
    </section>
@endif

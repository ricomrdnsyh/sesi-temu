<div data-kartu-tumpuk class="bg-[#EEF2F7] pb-20">
    <section data-diorama-3d="{{ $tierAktif }}"
        class="relative min-h-[96dvh] px-3.5 py-4 flex items-stretch overflow-hidden bg-[#EEF2F7]">
        <div
            class="relative w-full min-h-[calc(96dvh-2rem)] rounded-[1.6rem] border border-[#B8C4D4] overflow-hidden shadow-[0_24px_56px_-18px_rgba(30,37,48,0.22)] bg-white">
            <div class="relative w-full h-full flex flex-col justify-between diorama-kamera-3d">
                <div class="absolute inset-0 pointer-events-none overflow-hidden">
                    <img src="{{ $urlFotoLatar }}" alt="Pearl Marble Ballroom"
                        :class="undanganTerbuka ? 'pearl-hero-lensa-masuk' : 'scale-110'"
                        class="w-full h-full object-cover object-center">
                    <div class="absolute inset-0"
                        style="background: linear-gradient(180deg, rgba(255,255,255,0.88) 0%, rgba(247,249,252,0.62) 44%, rgba(242,246,251,0.92) 100%);">
                    </div>
                </div>

                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-2.5 rounded-[1.2rem] border border-[#8D99AB]/48 z-10">
                    <span class="pearl-orb absolute top-2 left-2 h-2 w-2 rounded-full"></span>
                    <span class="pearl-orb absolute top-2 right-2 h-2 w-2 rounded-full"></span>
                    <span class="pearl-orb absolute bottom-2 left-2 h-2 w-2 rounded-full"></span>
                    <span class="pearl-orb absolute bottom-2 right-2 h-2 w-2 rounded-full"></span>
                </div>

                @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'emas-lembut', 'konteks' => 'utama'])

                <div
                    class="relative z-20 flex-1 flex flex-col justify-between px-8 pt-14 pb-18 text-center text-[#1E2530]">
                    <div :class="undanganTerbuka ? 'pearl-crest-masuk' : 'opacity-0'"
                        class="flex flex-col items-center space-y-2.5">
                        <div class="relative w-24 h-24 rounded-full bg-gradient-to-b from-[#2B3444] to-[#161B24] border-2 border-[#DCE3ED] ring-4 ring-white/80 shadow-[0_14px_30px_-10px_rgba(30,37,48,0.45)] flex items-center justify-center">
                            <img src="{{ $asetPearl['crest'] }}" alt="" aria-hidden="true"
                                class="w-22 h-22 object-contain opacity-95 animasi-ayun-3d">
                            <span
                                class="absolute pearl-font-judul text-sm font-semibold tracking-widest text-white">
                                {{ $undangan->inisialPria() }}&amp;{{ $undangan->inisialWanita() }}
                            </span>
                        </div>
                        <p class="text-[9.5px] font-bold uppercase tracking-[0.38em] text-[#556173]">
                            The Pearl Atelier
                        </p>
                        <p class="text-[10px] font-semibold uppercase tracking-[0.26em] text-[#3F4A5C]">
                            We Are Getting Married!
                        </p>
                    </div>

                    <div class="my-auto py-4 space-y-3">
                        <h2 :class="undanganTerbuka ? 'pearl-hero-baris-2' : 'opacity-0'"
                            class="pearl-font-judul text-[2.65rem] sm:text-[3.05rem] font-normal tracking-[0.04em] leading-[1.06] text-[#161B24] drop-shadow-[0_2px_12px_rgba(255,255,255,0.95)]">
                            <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                            <span class="my-1.5 flex items-center justify-center gap-3.5" aria-hidden="true">
                                <span class="h-px w-10 bg-gradient-to-r from-transparent to-[#8D99AB]"></span>
                                <span
                                    class="font-kaligrafi font-normal text-[2.25rem] text-[#556173] leading-none">&amp;</span>
                                <span class="h-px w-10 bg-gradient-to-l from-transparent to-[#8D99AB]"></span>
                            </span>
                            <span class="block">{{ $undangan->nama_panggilan_wanita }}</span>
                        </h2>

                        <div :class="undanganTerbuka ? 'pearl-hero-baris-3' : 'opacity-0'" class="pt-1 space-y-1">
                            <p class="text-xs font-bold uppercase tracking-[0.26em] text-[#2D3646]">
                                {{ $tanggalLengkap }}
                            </p>
                            <p class="text-[10px] font-medium tracking-[0.22em] text-[#556173]">
                                {{ $hashtagPasangan }}
                            </p>
                        </div>
                    </div>

                    <div :class="undanganTerbuka ? 'pearl-hero-bawah' : 'opacity-0'" class="pt-4 space-y-2.5">
                        <div aria-hidden="true"
                            class="mx-auto w-5 h-8 rounded-full border border-[#556173]/65 bg-white/60 flex justify-center pt-1.5">
                            <span class="w-1 h-1.5 rounded-full bg-[#1E2530] animasi-gulir-roda"></span>
                        </div>
                        <p class="text-[9px] font-bold uppercase tracking-[0.34em] text-[#556173]">
                            {{ $tanggalTitik }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="py-2.5 bg-[#1E2530] border-y border-[#C7D0DC]/45 overflow-hidden">
        <div
            class="animasi-marquee flex items-center gap-6 text-[10px] font-semibold uppercase tracking-[0.34em] text-[#E4E9F0]">
            @for ($i = 0; $i < 4; $i++)
                <span>Pearl Elegance</span>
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
    <section data-kartu-tumpuk data-section-pembuka="pearl"
        class="pearl-kartu-tumpuk relative bg-[#F7F9FC] px-4 pt-12 pb-28 overflow-hidden text-[#1E2530]">
        <div
            class="relative max-w-md mx-auto rounded-[1.6rem] bg-white border border-[#C7D0DC] shadow-[0_24px_48px_-20px_rgba(30,37,48,0.16)] overflow-hidden p-6 text-center space-y-5">
            <span aria-hidden="true"
                class="pointer-events-none absolute inset-2.5 rounded-[1.2rem] border border-[#E4E9F0]"></span>

            <div class="relative z-10 grid grid-cols-3 items-center max-w-[190px] mx-auto">
                <span data-gsap="kiri"
                    class="fx-slide-left pearl-font-judul text-4xl font-normal text-[#1E2530]">
                    {{ $undangan->inisialPria() }}
                </span>
                <span data-gsap="mekar" data-gsap-delay="0.06"
                    class="font-kaligrafi text-3xl text-[#66758B]">&amp;</span>
                <span data-gsap="kanan" data-gsap-delay="0.08"
                    class="fx-slide-right pearl-font-judul text-4xl font-normal text-[#1E2530]">
                    {{ $undangan->inisialWanita() }}
                </span>
            </div>

            @if ($urlFotoPembuka)
                <div data-gsap="potret" data-gsap-delay="0.1"
                    class="relative z-10 overflow-hidden rounded-xl border border-[#C7D0DC] bg-[#EEF2F7] p-1.5 shadow-md">
                    <img src="{{ $urlFotoPembuka }}"
                        alt="Foto Pembuka {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                        class="w-full aspect-[16/10] object-cover object-center rounded-lg">
                </div>
            @endif

            @if ($undangan->kutipan_ayat)
                <blockquote data-gsap="naik" data-gsap-delay="0.06" class="relative z-10 space-y-3">
                    <div class="flex items-center justify-center gap-3 px-10" aria-hidden="true">
                        <span class="h-px flex-1 bg-gradient-to-r from-transparent to-[#8D99AB]"></span>
                        <span class="pearl-orb h-2.5 w-2.5 rounded-full"></span>
                        <span class="h-px flex-1 bg-gradient-to-l from-transparent to-[#8D99AB]"></span>
                    </div>
                    <p class="italic text-xs sm:text-sm text-[#3F4A5C] leading-relaxed">
                        &ldquo;{{ $undangan->kutipan_ayat }}&rdquo;
                    </p>
                </blockquote>
            @endif
        </div>
    </section>
@endif

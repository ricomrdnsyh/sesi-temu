{{-- MODERN SEOUL ARCHITECTURAL STUDIO HERO: Distinct Sunlit Studio Interior Backdrop (Zero Photo Repeat from Cover!) --}}
<section data-diorama-3d="{{ $tierAktif }}" data-hero-modern="korean"
    class="relative min-h-[100dvh] flex flex-col justify-between bg-[#FDFBF7] text-[#262220] pt-16 overflow-hidden">

    {{-- Full-Bleed Sunlit Arched-Window Minimalist Studio Interior Backdrop (Completely Different from Cover!) --}}
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <img
            src="{{ !empty($urlFotoLatarCustom) ? $urlFotoLatarCustom : $asetKorean['latar'] }}"
            alt="Studio Korean Minimalist"
            :class="undanganTerbuka ? 'kr-foto-hero-masuk' : 'scale-108'"
            class="w-full h-full object-cover object-center"
        >
        {{-- Airy Luminous Milk-Cream Editorial Veil so Sunlit Arched Window & Calla Lilies Remain Softly Visible --}}
        <div aria-hidden="true" class="absolute inset-0"
            style="background: linear-gradient(180deg, rgba(253,251,247,0.84) 0%, rgba(253,251,247,0.52) 34%, rgba(253,251,247,0.44) 62%, rgba(253,251,247,0.92) 90%, #FDFBF7 100%);">
        </div>
        <div aria-hidden="true"
            class="kr-sun-drift absolute -top-16 -left-10 w-80 h-80 rounded-full blur-3xl"
            style="background: radial-gradient(circle, rgba(255,253,249,0.72) 0%, rgba(235,214,205,0.22) 55%, transparent 78%);">
        </div>
    </div>

    @include('komponen-undangan.lapisan-motion', ['efekMotion' => 'cahaya-pagi', 'konteks' => 'utama'])

    {{-- Top Subtle Hairline Frame Coordinates --}}
    <div :class="undanganTerbuka ? 'kr-reveal-1' : 'opacity-0'"
        class="relative z-20 px-7 pt-6">
        <div class="flex items-center justify-between text-[9px] font-medium uppercase tracking-[0.3em] text-[#7D6E68] border-b border-[#D8CBBF]/80 pb-3">
            <span>{{ $namaBulanId }} {{ $tahunKalender }}</span>
            <span>{{ $undangan->inisialPria() }} &middot; {{ $undangan->inisialWanita() }}</span>
        </div>
    </div>

    {{-- Center Pure Modern Korean Editorial Typography Stack (Canonical Hero Text Only!) --}}
    <div class="relative z-20 my-auto px-7 py-10 text-left max-w-md w-full mx-auto">
        {{-- Subtle Giant Translucent Date Watermark --}}
        <span aria-hidden="true"
            class="pointer-events-none select-none absolute -top-2 right-5 kr-serif text-[5.8rem] sm:text-[6.8rem] font-light leading-none tracking-tight text-[#262220]/[0.06] tabular-nums">
            {{ $angkaBulanDuaDigit }}.{{ $angkaHariDuaDigit }}
        </span>

        <div class="relative z-10 space-y-5">
            <p :class="undanganTerbuka ? 'kr-reveal-1' : 'opacity-0'"
                class="text-[10px] font-semibold uppercase tracking-[0.38em] text-[#7D6E68]">
                The Wedding Of
            </p>

            <h2 :class="undanganTerbuka ? 'kr-reveal-2' : 'opacity-0'"
                class="kr-serif text-[3.5rem] sm:text-[4rem] font-light tracking-[0.02em] leading-[0.96] text-[#262220]">
                <span class="block">{{ $undangan->nama_panggilan_pria }}</span>
                <span class="my-2 flex items-center gap-4" aria-hidden="true">
                    <span class="kr-line-grow h-px w-14 bg-[#C48F8F]"></span>
                    <span class="italic font-light text-[2.35rem] text-[#C48F8F] leading-none">&amp;</span>
                </span>
                <span class="block pl-8 sm:pl-12">{{ $undangan->nama_panggilan_wanita }}</span>
            </h2>

            <div :class="undanganTerbuka ? 'kr-reveal-3' : 'opacity-0'"
                class="pt-4 border-t border-[#D8CBBF]/85 space-y-1.5">
                <p class="text-[11px] font-semibold uppercase tracking-[0.26em] text-[#262220]">
                    {{ $tanggalLengkap }}
                </p>
                <p class="text-[10.5px] font-medium tracking-[0.2em] text-[#7D6E68]">
                    {{ $hashtagPasangan }}
                </p>
            </div>
        </div>
    </div>

    {{-- Bottom Minimalist Vertical Hairline Scroll Cue (Clear of Floating Audio Button!) --}}
    <div :class="undanganTerbuka ? 'kr-reveal-3' : 'opacity-0'"
        class="relative z-20 px-7 pb-8 flex items-center justify-between pr-20">
        <div class="flex items-center gap-3" aria-hidden="true">
            <span class="relative block h-9 w-px bg-[#D8CBBF] overflow-hidden">
                <span class="kr-scroll-track absolute inset-x-0 top-0 h-4 bg-[#262220]"></span>
            </span>
            <span class="text-[8.5px] font-semibold uppercase tracking-[0.32em] text-[#7D6E68]">
                Gulir ke bawah
            </span>
        </div>
    </div>
</section>

{{-- SEAMLESS EDITORIAL PRELUDE (PURE PAPER) --}}
@if ($undangan->fiturAktif('ayat_pembuka'))
    <section data-section-pembuka="korean"
        class="relative bg-[#FDFBF7] px-7 py-16 text-center border-t border-[#EAE2D8] text-[#262220]">
        <div class="max-w-sm mx-auto space-y-6">
            <div data-gsap="turun" class="flex items-center justify-center gap-3 text-[9px] font-semibold uppercase tracking-[0.34em] text-[#9B8D86]">
                <span>AYAT &amp; HARAPAN</span>
                <span class="h-1 w-1 rounded-full bg-[#C48F8F]"></span>
                <span>{{ $undangan->inisialPria() }} &amp; {{ $undangan->inisialWanita() }}</span>
            </div>

            @if ($undangan->kutipan_ayat)
                <blockquote data-gsap="naik" class="space-y-4">
                    <p class="kr-serif italic text-[1.22rem] sm:text-[1.32rem] font-light text-[#36302D] leading-[1.75]">
                        &ldquo;{{ $undangan->kutipan_ayat }}&rdquo;
                    </p>
                </blockquote>
            @endif

            @if ($urlFotoPembuka)
                <div data-gsap="potret" class="pt-2">
                    <div class="mx-auto w-full max-w-[270px] overflow-hidden bg-[#F2EBE3]">
                        <img src="{{ $urlFotoPembuka }}"
                            alt="Potret {{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}"
                            loading="lazy" decoding="async"
                            class="w-full aspect-[4/5] object-cover object-top">
                    </div>
                    <div class="mt-2.5 flex items-center justify-between max-w-[270px] mx-auto text-[8.5px] uppercase tracking-[0.24em] text-[#9B8D86]">
                        <span>{{ $tanggalTitik }}</span>
                        <span>{{ $undangan->nama_panggilan_pria }} &amp; {{ $undangan->nama_panggilan_wanita }}</span>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endif

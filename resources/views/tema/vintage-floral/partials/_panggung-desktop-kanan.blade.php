<aside data-panggung-desktop-kanan aria-label="Panel kanan Vintage Floral"
    class="hidden lg:flex flex-1 min-w-0 sticky top-0 h-screen overflow-hidden relative items-center justify-center bg-[#3A271D] text-[#FAF6F0]">
    <img src="{{ $urlFotoLatar }}" alt="" aria-hidden="true" decoding="async"
        class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-22 mix-blend-luminosity -scale-x-100 scale-[1.03]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
        style="background: radial-gradient(ellipse 74% 62% at 50% 48%, rgba(180,152,148,0.18) 0%, rgba(58,39,29,0.78) 64%, rgba(36,23,16,0.96) 100%);"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-65 vintage-pola-gelap"></div>

    <div aria-hidden="true" class="pointer-events-none absolute inset-6 rounded-[2.2rem] border border-[#E5B48A]/30">
        <div class="absolute inset-2 rounded-[1.8rem] border border-[#FAF6F0]/12"></div>
    </div>

    <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-4 right-4 w-32 -scale-x-100 opacity-48">
    <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute bottom-4 left-4 w-32 -scale-y-100 opacity-42">

    <div class="relative z-10 max-w-xs px-8 text-center space-y-5">
        <div
            class="mx-auto flex h-24 w-24 items-center justify-center rounded-full border border-[#E5B48A]/60 bg-[#2C1D15]/72 shadow-lg relative">
            <span aria-hidden="true" class="absolute inset-1.5 rounded-full border border-dashed border-[#E5B48A]/42"></span>
            <span class="vintage-serif text-2xl font-bold tracking-wider text-[#FAF6F0]">
                {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#E5B48A] font-normal mx-1">&amp;</span>{{ $undangan->inisialWanita() }}
            </span>
        </div>

        <p class="vintage-serif italic text-xs leading-relaxed text-[#F2E5D6]/85">
            &ldquo;Merangkai kenangan abadi di bawah teduh konservatori, tempat doa dan cinta bertemu dalam harmoni.&rdquo;
        </p>

        <img src="{{ $asetVintage['garland'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="w-36 mx-auto opacity-90">
    </div>
</aside>

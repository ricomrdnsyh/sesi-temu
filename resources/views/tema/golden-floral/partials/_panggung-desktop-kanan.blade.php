<aside data-panggung-desktop-kanan aria-label="Panel kanan Golden Floral"
    class="hidden lg:flex flex-1 min-w-0 sticky top-0 h-screen overflow-hidden relative items-center justify-center bg-gradient-to-b from-[#F6E8BC] via-[#EED691] to-[#E2C26B] text-[#4E3912]">
    <img src="{{ $urlFotoLatar }}" alt="" aria-hidden="true" decoding="async"
        class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-22 -scale-x-100 scale-[1.03]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
        style="background: radial-gradient(ellipse 74% 62% at 50% 48%, rgba(255,253,245,0.58) 0%, rgba(242,220,152,0.28) 62%, rgba(214,179,92,0.34) 100%);"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 golden-pola-gelap"></div>

    <div aria-hidden="true" class="pointer-events-none absolute inset-6 rounded-[2.2rem] border border-[#BA8D2A]/45">
        <div class="absolute inset-2 rounded-[1.8rem] border border-[#FFFDF6]/65"></div>
    </div>

    <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-4 right-4 w-32 -scale-x-100 opacity-82">
    <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute bottom-4 left-4 w-32 -scale-y-100 opacity-76">

    <div class="relative z-10 max-w-xs px-8 text-center space-y-5">
        <div
            class="mx-auto flex h-24 w-24 items-center justify-center rounded-full border border-[#CFA84C]/80 bg-[#FFFDF6]/88 shadow-md relative">
            <span aria-hidden="true" class="absolute inset-1.5 rounded-full border border-dashed border-[#BA8D2A]/55"></span>
            <span class="golden-serif text-2xl font-bold tracking-wider text-[#4A350E]">
                {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#BA8D2A] font-normal mx-1">&amp;</span>{{ $undangan->inisialWanita() }}
            </span>
        </div>

        <p class="golden-serif italic text-xs leading-relaxed text-[#5C4312]/92">
            &ldquo;Di bawah cahaya mentari pagi dan keharuman mawar kuning keemasan, dua hati menyatu dalam doa dan janji abadi.&rdquo;
        </p>

        <img src="{{ $asetGolden['garland'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="w-40 mx-auto opacity-95">
    </div>
</aside>

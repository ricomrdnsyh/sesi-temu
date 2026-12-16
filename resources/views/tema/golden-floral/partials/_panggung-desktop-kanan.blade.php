<aside data-panggung-desktop-kanan aria-label="Panel kanan Golden Floral"
    class="hidden lg:flex flex-1 min-w-0 sticky top-0 h-screen overflow-hidden relative items-center justify-center bg-[#7C5209] text-[#FFFDF5]">
    <img src="{{ $urlFotoLatar }}" alt="" aria-hidden="true" decoding="async"
        class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-24 mix-blend-luminosity -scale-x-100 scale-[1.03]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
        style="background: radial-gradient(ellipse 74% 62% at 50% 48%, rgba(255,226,122,0.24) 0%, rgba(138,91,10,0.82) 62%, rgba(86,54,4,0.96) 100%);"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-65 golden-pola-gelap"></div>

    <div aria-hidden="true" class="pointer-events-none absolute inset-6 rounded-[2.2rem] border border-[#FFE27A]/42">
        <div class="absolute inset-2 rounded-[1.8rem] border border-[#FFFDF5]/16"></div>
    </div>

    <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-4 right-4 w-32 -scale-x-100 opacity-58">
    <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute bottom-4 left-4 w-32 -scale-y-100 opacity-50">

    <div class="relative z-10 max-w-xs px-8 text-center space-y-5">
        <div
            class="mx-auto flex h-24 w-24 items-center justify-center rounded-full border border-[#FFE27A]/72 bg-[#5E3C05]/72 shadow-lg relative">
            <span aria-hidden="true" class="absolute inset-1.5 rounded-full border border-dashed border-[#FFE27A]/50"></span>
            <span class="golden-serif text-2xl font-bold tracking-wider text-[#FFFDF5]">
                {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#FFE27A] font-normal mx-1">&amp;</span>{{ $undangan->inisialWanita() }}
            </span>
        </div>

        <p class="golden-serif italic text-xs leading-relaxed text-[#FFF4CC]/92">
            &ldquo;Di bawah cahaya mentari pagi dan keharuman mawar kuning keemasan, dua hati menyatu dalam doa dan janji abadi.&rdquo;
        </p>

        <img src="{{ $asetGolden['garland'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="w-40 mx-auto opacity-95">
    </div>
</aside>

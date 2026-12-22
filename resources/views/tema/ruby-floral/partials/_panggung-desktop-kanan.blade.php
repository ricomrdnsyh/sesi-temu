<aside data-panggung-desktop-kanan aria-label="Panel kanan Ruby Floral"
    class="hidden lg:flex flex-1 min-w-0 sticky top-0 h-screen overflow-hidden relative items-center justify-center bg-[#4D0D1E] text-[#FFF8FA]">
    <img src="{{ $urlFotoLatar }}" alt="" aria-hidden="true" decoding="async"
        class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-22 mix-blend-luminosity -scale-x-100 scale-[1.03]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
        style="background: radial-gradient(ellipse 74% 62% at 50% 48%, rgba(245,198,212,0.20) 0%, rgba(92,17,36,0.84) 62%, rgba(43,6,16,0.96) 100%);"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-65 ruby-pola-gelap"></div>

    <div aria-hidden="true" class="pointer-events-none absolute inset-6 rounded-[2.2rem] border border-[#F3DFB4]/40">
        <div class="absolute inset-2 rounded-[1.8rem] border border-[#FFF8FA]/14"></div>
    </div>

    <img src="{{ $asetRuby['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-4 right-4 w-32 -scale-x-100 opacity-62">
    <img src="{{ $asetRuby['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute bottom-4 left-4 w-32 -scale-y-100 opacity-54">

    <div class="relative z-10 max-w-xs px-8 text-center space-y-5">
        <div
            class="mx-auto flex h-24 w-24 items-center justify-center rounded-full border border-[#F3DFB4]/68 bg-[#360815]/75 shadow-lg relative">
            <span aria-hidden="true" class="absolute inset-1.5 rounded-full border border-dashed border-[#F3DFB4]/48"></span>
            <span class="ruby-serif text-2xl font-bold tracking-wider text-[#FFF8FA]">
                {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#F3DFB4] font-normal mx-1">&amp;</span>{{ $undangan->inisialWanita() }}
            </span>
        </div>

        <p class="ruby-serif italic text-xs leading-relaxed text-[#FCE6EE]/92">
            &ldquo;Di bawah lengkung marmer istana dan keharuman peony ruby serta anggrek blush, dua hati menyatu dalam doa dan janji abadi.&rdquo;
        </p>

        <img src="{{ $asetRuby['garland'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="w-42 mx-auto opacity-95">
    </div>
</aside>

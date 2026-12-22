<aside data-panggung-desktop-kanan aria-label="Panel kanan Lavender Floral"
    class="hidden lg:flex flex-1 min-w-0 sticky top-0 h-screen overflow-hidden relative items-center justify-center bg-[#FAF5FC] text-[#3B2046]">
    <img src="{{ $urlFotoLatar }}" alt="" aria-hidden="true" decoding="async"
        class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-24 -scale-x-100 scale-[1.03]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
        style="background: radial-gradient(ellipse 74% 62% at 50% 48%, rgba(255,253,255,0.88) 0%, rgba(250,245,252,0.80) 62%, rgba(235,221,241,0.92) 100%);"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-72 lavender-kertas-ivory"></div>

    <div aria-hidden="true" class="pointer-events-none absolute inset-6 rounded-[2.2rem] border border-[#C9AE7E]/62">
        <div class="absolute inset-2 rounded-[1.8rem] border border-[#D2B887]/35"></div>
    </div>

    <img src="{{ $asetLavender['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-4 right-4 w-32 -scale-x-100 opacity-82">
    <img src="{{ $asetLavender['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute bottom-4 left-4 w-32 -scale-y-100 opacity-76">

    <div class="relative z-10 max-w-xs px-8 text-center space-y-5">
        <div
            class="mx-auto flex h-24 w-24 items-center justify-center rounded-full border border-[#D2B887]/85 bg-white/90 shadow-md relative">
            <span aria-hidden="true" class="absolute inset-1.5 rounded-full border border-dashed border-[#C4A56D]/55"></span>
            <span class="lavender-serif text-2xl font-bold tracking-wider text-[#3B2046]">
                {{ $undangan->inisialPria() }}<span class="font-kaligrafi text-[#8A4E99] font-normal mx-1">&amp;</span>{{ $undangan->inisialWanita() }}
            </span>
        </div>

        <p class="lavender-serif italic text-xs leading-relaxed text-[#6B5175]">
            &ldquo;Di bawah juntaian wisteria ungu dan cahaya pagi taman marmer yang tenang, dua hati merangkai janji sehidup semati.&rdquo;
        </p>

        <img src="{{ $asetLavender['garland'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="w-44 mx-auto opacity-95">
    </div>
</aside>

<aside data-panggung-desktop aria-label="Tampilan sampul Lavender Floral"
    class="hidden lg:flex flex-1 min-w-0 sticky top-0 h-screen overflow-hidden relative items-center justify-center bg-[#FAF5FC] text-[#3B2046]">
    <img src="{{ $urlFotoLatar }}" alt="" aria-hidden="true" decoding="async"
        class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-24 scale-[1.03]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
        style="background: radial-gradient(ellipse 74% 62% at 50% 48%, rgba(255,253,255,0.88) 0%, rgba(250,245,252,0.80) 62%, rgba(235,221,241,0.92) 100%);"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-72 lavender-kertas-ivory"></div>

    <div aria-hidden="true" class="pointer-events-none absolute inset-6 rounded-[2.2rem] border border-[#C9AE7E]/62">
        <div class="absolute inset-2 rounded-[1.8rem] border border-[#D2B887]/35"></div>
    </div>

    <img src="{{ $asetLavender['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-4 left-4 w-32 opacity-82">
    <img src="{{ $asetLavender['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute bottom-4 right-4 w-32 -scale-x-100 -scale-y-100 opacity-76">
    <img src="{{ $asetLavender['bungaAksen'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-20 right-14 w-18 opacity-88 animasi-melayang">

    <div class="relative z-10 max-w-sm px-8 text-center space-y-5">
        <img src="{{ $asetLavender['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="w-48 mx-auto opacity-95 drop-shadow-[0_2px_8px_rgba(59,32,70,0.14)]">

        <div class="space-y-1.5">
            <p class="text-[10px] font-bold uppercase tracking-[0.38em] text-[#7E438E]">
                {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
            </p>
            <h2 class="font-kaligrafi text-5xl xl:text-[3.5rem] text-[#3B2046] leading-tight drop-shadow-[0_2px_10px_rgba(255,255,255,0.9)]">
                {{ $undangan->nama_panggilan_pria }}
                <span class="lavender-serif italic text-3xl text-[#8A4E99] mx-1">&amp;</span>
                {{ $undangan->nama_panggilan_wanita }}
            </h2>
        </div>

        <div class="flex items-center justify-center gap-3">
            <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#C4A56D]/85"></span>
            <p class="text-[10.5px] font-semibold uppercase tracking-[0.26em] text-[#6B5175]">
                {{ $tanggalLengkap }}
            </p>
            <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#C4A56D]/85"></span>
        </div>

        <p class="text-[11px] tracking-[0.2em] text-[#7E438E]">{{ $hashtagPasangan }}</p>
    </div>
</aside>

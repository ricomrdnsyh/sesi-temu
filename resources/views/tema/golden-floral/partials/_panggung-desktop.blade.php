<aside data-panggung-desktop aria-label="Tampilan sampul Golden Floral"
    class="hidden lg:flex flex-1 min-w-0 sticky top-0 h-screen overflow-hidden relative items-center justify-center bg-gradient-to-b from-[#F6E8BC] via-[#EED691] to-[#E2C26B] text-[#4E3912]">
    <img src="{{ $urlFotoLatar }}" alt="" aria-hidden="true" decoding="async"
        class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-22 scale-[1.03]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
        style="background: radial-gradient(ellipse 74% 62% at 50% 48%, rgba(255,253,245,0.58) 0%, rgba(242,220,152,0.28) 62%, rgba(214,179,92,0.34) 100%);"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-70 golden-pola-gelap"></div>

    <div aria-hidden="true" class="pointer-events-none absolute inset-6 rounded-[2.2rem] border border-[#BA8D2A]/45">
        <div class="absolute inset-2 rounded-[1.8rem] border border-[#FFFDF6]/65"></div>
    </div>

    <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-4 left-4 w-32 opacity-82">
    <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute bottom-4 right-4 w-32 -scale-x-100 -scale-y-100 opacity-76">
    <img src="{{ $asetGolden['bungaAksen'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-20 right-14 w-16 opacity-90 animasi-melayang">

    <div class="relative z-10 max-w-sm px-8 text-center space-y-5">
        <img src="{{ $asetGolden['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="w-44 mx-auto opacity-95 drop-shadow-[0_4px_12px_rgba(122,88,20,0.22)]">

        <div class="space-y-1.5">
            <p class="text-[10px] font-bold uppercase tracking-[0.38em] text-[#7A5716]">
                {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
            </p>
            <h2 class="font-kaligrafi text-5xl xl:text-[3.5rem] text-[#4A350E] leading-tight drop-shadow-[0_2px_10px_rgba(255,253,245,0.85)]">
                {{ $undangan->nama_panggilan_pria }}
                <span class="golden-serif italic text-3xl text-[#9A7120] mx-1">&amp;</span>
                {{ $undangan->nama_panggilan_wanita }}
            </h2>
        </div>

        <div class="flex items-center justify-center gap-3">
            <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#9A7120]/75"></span>
            <p class="text-[10.5px] font-semibold uppercase tracking-[0.26em] text-[#664A15]">
                {{ $tanggalLengkap }}
            </p>
            <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#9A7120]/75"></span>
        </div>

        <p class="text-[11px] tracking-[0.2em] text-[#7A5716]">{{ $hashtagPasangan }}</p>
    </div>
</aside>

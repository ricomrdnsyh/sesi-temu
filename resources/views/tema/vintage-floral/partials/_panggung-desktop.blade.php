<aside data-panggung-desktop aria-label="Tampilan sampul Vintage Floral"
    class="hidden lg:flex flex-1 min-w-0 sticky top-0 h-screen overflow-hidden relative items-center justify-center bg-[#3A271D] text-[#FAF6F0]">
    <img src="{{ $urlFotoLatar }}" alt="" aria-hidden="true" decoding="async"
        class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-22 mix-blend-luminosity scale-[1.03]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
        style="background: radial-gradient(ellipse 74% 62% at 50% 48%, rgba(198,115,66,0.18) 0%, rgba(58,39,29,0.78) 64%, rgba(36,23,16,0.96) 100%);"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-65 vintage-pola-gelap"></div>

    <div aria-hidden="true" class="pointer-events-none absolute inset-6 rounded-[2.2rem] border border-[#E5B48A]/30">
        <div class="absolute inset-2 rounded-[1.8rem] border border-[#FAF6F0]/12"></div>
    </div>

    <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-4 left-4 w-32 opacity-48">
    <img src="{{ $asetVintage['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute bottom-4 right-4 w-32 -scale-x-100 -scale-y-100 opacity-42">
    <img src="{{ $asetVintage['kupu'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-20 right-14 w-14 opacity-75 animasi-melayang">

    <div class="relative z-10 max-w-sm px-8 text-center space-y-5">
        <img src="{{ $asetVintage['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="w-40 mx-auto opacity-95 drop-shadow-[0_8px_18px_rgba(24,14,9,0.6)]">

        <div class="space-y-1.5">
            <p class="text-[10px] font-bold uppercase tracking-[0.38em] text-[#E5B48A]">
                {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
            </p>
            <h2 class="font-kaligrafi text-5xl xl:text-[3.5rem] text-white leading-tight drop-shadow-[0_4px_16px_rgba(24,14,9,0.72)]">
                {{ $undangan->nama_panggilan_pria }}
                <span class="vintage-serif italic text-3xl text-[#E5B48A] mx-1">&amp;</span>
                {{ $undangan->nama_panggilan_wanita }}
            </h2>
        </div>

        <div class="flex items-center justify-center gap-3">
            <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#E5B48A]/80"></span>
            <p class="text-[10.5px] font-semibold uppercase tracking-[0.26em] text-[#F2E5D6]">
                {{ $tanggalLengkap }}
            </p>
            <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#E5B48A]/80"></span>
        </div>

        <p class="text-[11px] tracking-[0.2em] text-[#E5B48A]/90">{{ $hashtagPasangan }}</p>
    </div>
</aside>

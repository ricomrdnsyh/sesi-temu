<aside data-panggung-desktop aria-label="Tampilan sampul Golden Floral"
    class="hidden lg:flex flex-1 min-w-0 sticky top-0 h-screen overflow-hidden relative items-center justify-center bg-[#7C5209] text-[#FFFDF5]">
    <img src="{{ $urlFotoLatar }}" alt="" aria-hidden="true" decoding="async"
        class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center opacity-24 mix-blend-luminosity scale-[1.03]">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0"
        style="background: radial-gradient(ellipse 74% 62% at 50% 48%, rgba(246,201,69,0.28) 0%, rgba(138,91,10,0.82) 62%, rgba(86,54,4,0.96) 100%);"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-65 golden-pola-gelap"></div>

    <div aria-hidden="true" class="pointer-events-none absolute inset-6 rounded-[2.2rem] border border-[#FFE27A]/42">
        <div class="absolute inset-2 rounded-[1.8rem] border border-[#FFFDF5]/16"></div>
    </div>

    <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-4 left-4 w-32 opacity-58">
    <img src="{{ $asetGolden['sudut'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute bottom-4 right-4 w-32 -scale-x-100 -scale-y-100 opacity-50">
    <img src="{{ $asetGolden['bungaAksen'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
        class="pointer-events-none absolute top-20 right-14 w-16 opacity-85 animasi-melayang">

    <div class="relative z-10 max-w-sm px-8 text-center space-y-5">
        <img src="{{ $asetGolden['mahkota'] }}" alt="" aria-hidden="true" loading="lazy" decoding="async"
            class="w-44 mx-auto opacity-95 drop-shadow-[0_8px_18px_rgba(74,46,4,0.58)]">

        <div class="space-y-1.5">
            <p class="text-[10px] font-bold uppercase tracking-[0.38em] text-[#FFE27A]">
                {{ $undangan->teksKustom('sampul_judul', 'The Wedding Of') }}
            </p>
            <h2 class="font-kaligrafi text-5xl xl:text-[3.5rem] text-white leading-tight drop-shadow-[0_4px_16px_rgba(74,46,4,0.68)]">
                {{ $undangan->nama_panggilan_pria }}
                <span class="golden-serif italic text-3xl text-[#FFE27A] mx-1">&amp;</span>
                {{ $undangan->nama_panggilan_wanita }}
            </h2>
        </div>

        <div class="flex items-center justify-center gap-3">
            <span aria-hidden="true" class="h-px w-10 bg-gradient-to-r from-transparent to-[#FFE27A]/85"></span>
            <p class="text-[10.5px] font-semibold uppercase tracking-[0.26em] text-[#FFF4CC]">
                {{ $tanggalLengkap }}
            </p>
            <span aria-hidden="true" class="h-px w-10 bg-gradient-to-l from-transparent to-[#FFE27A]/85"></span>
        </div>

        <p class="text-[11px] tracking-[0.2em] text-[#FFE27A]/95">{{ $hashtagPasangan }}</p>
    </div>
</aside>
